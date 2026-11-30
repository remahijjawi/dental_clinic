<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Clinic;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    // =========================================
    // Appointments List
    // =========================================

    public function index(Request $request)
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;
        $search = trim($request->input('search', ''));

        $query = Appointment::where('clinic_id', $clinicId)
            ->with(['patient', 'doctor']);

        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;
            $query->where('doctor_id', $doctorId ?? 0);
        }

        $appointments = $query
            ->when($search, function ($query) use ($search) {
                $query->whereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->whereRaw(
                        "CONCAT_WS(' ', first_name, last_name) LIKE ?",
                        ["%{$search}%"]
                    )->orWhere(
                        'patient_number',
                        'LIKE',
                        "%{$search}%"
                    );
                });
            })
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact(
            'appointments',
            'search'
        ));
    }


    // =========================================
    // Create Appointment
    // =========================================

    public function create()
    {
        $user = auth()->user();

        $patients = Patient::where('clinic_id', $user->clinic_id)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        $doctors = Doctor::where('clinic_id', $user->clinic_id)
            ->orderBy('full_name')
            ->get();

        $clinic = Clinic::findOrFail($user->clinic_id);

        return view('appointments.create', compact(
            'patients',
            'doctors',
            'clinic'
        ));
    }


    // =========================================
    // Store Appointment
    // =========================================

    public function store(Request $request)
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;

        $validated = $request->validate([

            'patient_type' => [
                'required',
                Rule::in(['existing', 'new']),
            ],

            'patient_id' => [
                'required_if:patient_type,existing',
                'nullable',
                'integer',
            ],

            'first_name' => [
                'required_if:patient_type,new',
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required_if:patient_type,new',
                'nullable',
                'string',
                'max:100',
            ],

            'phone' => [
                'required_if:patient_type,new',
                'nullable',
                'string',
                'max:30',
            ],

            'appointment_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'appointment_time' => [
                'required',
                'date_format:H:i',
            ],

            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where(function ($query) use ($clinicId) {
                    $query->where('clinic_id', $clinicId);
                }),
            ],

            'duration' => [
                'nullable',
                'integer',
                Rule::in([15, 30, 45, 60]),
            ],

            'treatment_type' => [
                'nullable',
                'string',
                'max:150',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in(['scheduled', 'completed', 'cancelled']),
            ],

        ]);

        // Doctors can only book for themselves.
        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            abort_unless($doctorId, 403);

            $validated['doctor_id'] = $doctorId;
        }

        $clinic = Clinic::findOrFail($clinicId);

        $duration = $validated['duration']
            ?? $clinic->appointment_duration
            ?? 30;

        DB::transaction(function () use (
            $validated,
            $clinicId,
            $duration,
            $clinic
        ) {

            if ($validated['patient_type'] === 'existing') {

                $patient = Patient::where('clinic_id', $clinicId)
                    ->where('is_active', true)
                    ->findOrFail($validated['patient_id']);
            } else {

                $patient = Patient::create([
                    'clinic_id' => $clinicId,
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'phone' => $validated['phone'],
                    'patient_number' => 'PT-' . strtoupper(uniqid()),
                    'is_active' => true,
                ]);
            }

            $doctor = Doctor::where('clinic_id', $clinicId)
                ->findOrFail($validated['doctor_id']);

            if ($validated['status'] !== 'cancelled') {
                $this->assertSlotAvailable(
                    $clinic,
                    $doctor->id,
                    $validated['appointment_date'],
                    $validated['appointment_time'],
                    $duration
                );
            }

            Appointment::create([
                'clinic_id' => $clinicId,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'duration' => $duration,
                'doctor_name' => $doctor->full_name,
                'treatment_type' => $validated['treatment_type'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('appointments.calendar', [
                'month' => Carbon::parse($validated['appointment_date'])->month,
                'year' => Carbon::parse($validated['appointment_date'])->year,
            ])
            ->with('success', 'Appointment created successfully.');
    }


    // =========================================
    // Available Appointment Slots
    // =========================================

    public function availableSlots(Request $request)
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;

        $validated = $request->validate([
            'appointment_date' => ['required', 'date'],
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where(
                    fn($query) => $query->where('clinic_id', $clinicId)
                ),
            ],
            'duration' => ['nullable', 'integer', Rule::in([15, 30, 45, 60])],
        ]);

        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            abort_unless(
                $doctorId && (int) $doctorId === (int) $validated['doctor_id'],
                403
            );
        }

        $clinic = Clinic::findOrFail($clinicId);

        $duration = (int) (
            $validated['duration']
            ?? $clinic->appointment_duration
            ?? 30
        );

        $interval = max(1, (int) ($clinic->appointment_duration ?? 30));

        $date = Carbon::parse($validated['appointment_date']);

        // Past dates have no new slots, but the request must succeed so the
        // edit screens can still keep an old appointment's original time.
        if ($date->lt(now()->startOfDay())) {
            return response()->json([
                'slots' => [],
                'message' => 'This date is in the past.',
            ]);
        }

        $workingDays = $clinic->working_days ?? [1, 2, 3, 4, 5];

        if (is_string($workingDays)) {
            $workingDays = json_decode($workingDays, true) ?? [];
        }

        if (!is_array($workingDays)) {
            $workingDays = [1, 2, 3, 4, 5];
        }

        $workingDays = array_map('intval', $workingDays);

        if (!in_array($date->dayOfWeekIso, $workingDays, true)) {
            return response()->json([
                'slots' => [],
                'message' => 'The clinic is closed on this day.',
            ]);
        }

        $openingTime = substr($clinic->opening_time ?? '09:00', 0, 5);
        $closingTime = substr($clinic->closing_time ?? '17:00', 0, 5);

        $start = Carbon::parse($date->toDateString() . ' ' . $openingTime);
        $closing = Carbon::parse($date->toDateString() . ' ' . $closingTime);

        $slots = [];

        while ($start->copy()->addMinutes($duration)->lte($closing)) {
            $time = $start->format('H:i');

            if ($this->isSlotAvailable(
                $clinic,
                $validated['doctor_id'],
                $validated['appointment_date'],
                $time,
                $duration
            )) {
                $slots[] = [
                    'value' => $time,
                    'label' => $start->format('h:i A'),
                ];
            }

            $start->addMinutes($interval);
        }

        return response()->json([
            'slots' => $slots,
            'message' => count($slots)
                ? null
                : 'No available appointments.',
        ]);
    }


    // =========================================
    // Show Appointment
    // =========================================

    public function show(Appointment $appointment)
    {
        $this->ensureAppointmentAccess($appointment);

        $appointment->load(['patient', 'doctor']);

        return view('appointments.show', compact('appointment'));
    }


    // =========================================
    // Edit Appointment
    // =========================================

    public function edit(Appointment $appointment)
    {
        $this->ensureAppointmentAccess($appointment);

        $user = auth()->user();

        $patients = Patient::where('clinic_id', $user->clinic_id)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        $doctors = Doctor::where('clinic_id', $user->clinic_id)
            ->orderBy('full_name')
            ->get();

        $clinic = Clinic::findOrFail($user->clinic_id);

        return view('appointments.edit', compact(
            'appointment',
            'patients',
            'doctors',
            'clinic'
        ));
    }


    // =========================================
    // Update Appointment
    // =========================================

    public function update(Request $request, Appointment $appointment)
    {
        $this->ensureAppointmentAccess($appointment);

        $user = auth()->user();
        $clinicId = $user->clinic_id;

        $validated = $request->validate([

            'patient_id' => [
                'required',
                'integer',
                Rule::exists('patients', 'id')->where(function ($query) use ($clinicId) {
                    $query->where('clinic_id', $clinicId)
                        ->where('is_active', true);
                }),
            ],

            'appointment_date' => [
                'required',
                'date',
                // Editing an existing appointment may keep its original
                // (possibly past) date. Only a changed date must be today or later.
                function ($attribute, $value, $fail) use ($appointment) {
                    $original = Carbon::parse($appointment->appointment_date)->toDateString();
                    $newDate = Carbon::parse($value)->toDateString();

                    if ($newDate !== $original && $newDate < now()->toDateString()) {
                        $fail('The appointment date must be today or a future date.');
                    }
                },
            ],

            'appointment_time' => [
                'required',
                'date_format:H:i',
            ],

            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where(function ($query) use ($clinicId) {
                    $query->where('clinic_id', $clinicId);
                }),
            ],

            'duration' => [
                'nullable',
                'integer',
                Rule::in([15, 30, 45, 60]),
            ],

            'treatment_type' => [
                'nullable',
                'string',
                'max:150',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in(['scheduled', 'in_clinic', 'completed', 'cancelled']),
            ],

        ]);

        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            abort_unless($doctorId, 403);

            $validated['doctor_id'] = $doctorId;
        }

        $clinic = Clinic::findOrFail($clinicId);

        $doctor = Doctor::where('clinic_id', $clinicId)
            ->findOrFail($validated['doctor_id']);

        $duration = $validated['duration']
            ?? $appointment->duration
            ?? $clinic->appointment_duration
            ?? 30;

        DB::transaction(function () use (
            $appointment,
            $validated,
            $clinic,
            $doctor,
            $duration
        ) {

            // Only re-check availability when the booking slot itself changed,
            // so status/notes edits on old appointments are always allowed.
            $slotChanged =
                Carbon::parse($appointment->appointment_date)->toDateString()
                    !== Carbon::parse($validated['appointment_date'])->toDateString()
                || substr((string) $appointment->appointment_time, 0, 5) !== $validated['appointment_time']
                || (int) $appointment->doctor_id !== (int) $doctor->id
                || (int) ($appointment->duration ?? 30) !== (int) $duration
                || ($appointment->status === 'cancelled' && $validated['status'] !== 'cancelled');

            if ($validated['status'] !== 'cancelled' && $slotChanged) {

                $this->assertSlotAvailable(
                    $clinic,
                    $doctor->id,
                    $validated['appointment_date'],
                    $validated['appointment_time'],
                    $duration,
                    $appointment->id
                );
            }

            $appointment->update([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $doctor->id,
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'duration' => $duration,
                'doctor_name' => $doctor->full_name,
                'treatment_type' => $validated['treatment_type'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('appointments.calendar', [
                'month' => Carbon::parse($validated['appointment_date'])->month,
                'year' => Carbon::parse($validated['appointment_date'])->year,
            ])
            ->with('success', 'Appointment updated successfully.');
    }


    // =========================================
    // Delete Appointment
    // =========================================

    public function destroy(Request $request, Appointment $appointment)
    {
        $this->ensureAppointmentAccess($appointment);

        $date = Carbon::parse($appointment->appointment_date);

        $appointment->delete();

        // Return to the calendar when the delete came from there,
        // otherwise go to the appointments list (the show page no longer exists).
        if ($request->input('redirect_to') === 'calendar') {
            return redirect()
                ->route('appointments.calendar', [
                    'month' => $date->month,
                    'year' => $date->year,
                ])
                ->with('success', 'Appointment deleted successfully.');
        }

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }


    // =========================================
    // Update Appointment Status
    // =========================================

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $this->ensureAppointmentAccess($appointment);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['scheduled', 'in_clinic', 'completed', 'cancelled']),
            ],
        ]);

        $appointment->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Appointment status updated successfully.');
    }


    // =========================================
    // Check Appointment Availability
    // =========================================

    private function assertSlotAvailable(
        Clinic $clinic,
        int $doctorId,
        string $date,
        string $time,
        int $duration,
        ?int $exceptAppointmentId = null
    ) {
        $appointmentDate = Carbon::parse($date);

        $workingDays = $clinic->working_days ?? [1, 2, 3, 4, 5];

        if (!in_array($appointmentDate->dayOfWeekIso, array_map('intval', $workingDays))) {
            throw ValidationException::withMessages([
                'appointment_date' => 'The clinic is closed on this day.',
            ]);
        }

        $openingTime = substr($clinic->opening_time ?? '09:00', 0, 5);
        $closingTime = substr($clinic->closing_time ?? '17:00', 0, 5);

        $slotStart = Carbon::parse($date . ' ' . $time);
        $slotEnd = $slotStart->copy()->addMinutes($duration);

        $opening = Carbon::parse($date . ' ' . $openingTime);
        $closing = Carbon::parse($date . ' ' . $closingTime);

        if ($slotStart->lt($opening) || $slotEnd->gt($closing)) {
            throw ValidationException::withMessages([
                'appointment_time' => 'The appointment is outside clinic working hours.',
            ]);
        }

        // Check break time.
        if ($clinic->break_start && $clinic->break_end) {

            $breakStart = Carbon::parse(
                $date . ' ' . substr($clinic->break_start, 0, 5)
            );

            $breakEnd = Carbon::parse(
                $date . ' ' . substr($clinic->break_end, 0, 5)
            );

            if ($slotStart->lt($breakEnd) && $slotEnd->gt($breakStart)) {
                throw ValidationException::withMessages([
                    'appointment_time' => 'This time overlaps with the clinic break.',
                ]);
            }
        }

        // Check appointments for the same doctor.
        $existingAppointments = Appointment::where('clinic_id', $clinic->id)
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->where('status', '!=', 'cancelled')
            ->when($exceptAppointmentId, function ($query) use ($exceptAppointmentId) {
                $query->where('id', '!=', $exceptAppointmentId);
            })
            ->get();

        foreach ($existingAppointments as $existing) {

            $existingStart = Carbon::parse(
                $date . ' ' . $existing->appointment_time
            );

            $existingEnd = $existingStart->copy()->addMinutes(
                $existing->duration ?? 30
            );

            if ($slotStart->lt($existingEnd) && $slotEnd->gt($existingStart)) {
                throw ValidationException::withMessages([
                    'appointment_time' => 'This doctor already has an appointment during this time.',
                ]);
            }
        }

        return true;
    }


    // =========================================
    // Check Slot Without Throwing Validation Error
    // =========================================

    private function isSlotAvailable(
        Clinic $clinic,
        int $doctorId,
        string $date,
        string $time,
        int $duration
    ): bool {

        try {
            $this->assertSlotAvailable(
                $clinic,
                $doctorId,
                $date,
                $time,
                $duration
            );

            return true;
        } catch (ValidationException $exception) {

            return false;
        }
    }


    // =========================================
    // Ensure Appointment Access
    // =========================================

    private function ensureAppointmentAccess(Appointment $appointment)
    {
        $user = auth()->user();

        abort_unless(
            (int) $appointment->clinic_id === (int) $user->clinic_id,
            404
        );

        if ($user->role === 'doctor') {

            $doctorId = $user->doctor?->id;

            abort_unless(
                $doctorId &&
                    (int) $appointment->doctor_id === (int) $doctorId,
                404
            );
        }
    }
}
