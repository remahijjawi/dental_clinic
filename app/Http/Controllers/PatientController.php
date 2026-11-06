<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    /**
     * Display patients belonging to the authenticated clinic.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Patient::where('clinic_id', $user->clinic_id);

        // Doctors can only see patients assigned to their appointments.
        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            if (!$doctorId) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereHas('appointments', function ($appointmentQuery) use ($doctorId, $user) {
                    $appointmentQuery
                        ->where('clinic_id', $user->clinic_id)
                        ->where('doctor_id', $doctorId);
                });
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('patient_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $patients = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a patient.
     */
    public function create()
    {
        $this->authorizePatientManagement();

        return view('patients.create');
    }

    /**
     * Store a newly created patient.
     */
    public function store(Request $request)
    {
        $this->authorizePatientManagement();

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
            'medical_history' => 'nullable|string|max:5000',
            'allergies' => 'nullable|string|max:5000',
            'notes' => 'nullable|string|max:5000',
        ]);

        $validated['clinic_id'] = auth()->user()->clinic_id;
        $validated['patient_number'] = 'PT-' . strtoupper(uniqid());
        $validated['is_active'] = true;

        $patient = Patient::create($validated);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient added successfully.');
    }

    /**
     * Display the specified patient.
     */
    public function show(Patient $patient)
    {
        $this->ensurePatientAccess($patient);

        $patient->load([
            'toolUsages.tool'
        ]);

        $tools = \App\Models\Tool::where('clinic_id', auth()->user()->clinic_id)
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('patients.show', compact('patient', 'tools'));
    }

    /**
     * Show the form for editing the specified patient.
     */
    public function edit(Patient $patient)
    {
        $this->authorizePatientManagement();
        $this->ensureClinicAccess($patient);

        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified patient.
     */
    public function update(Request $request, Patient $patient)
    {
        $this->authorizePatientManagement();
        $this->ensureClinicAccess($patient);

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
            'medical_history' => 'nullable|string|max:5000',
            'allergies' => 'nullable|string|max:5000',
            'notes' => 'nullable|string|max:5000',
            'is_active' => 'required|boolean',
        ]);

        $patient->update($validated);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient updated successfully.');
    }

    /**
     * Archive the specified patient using SoftDeletes.
     */
    public function destroy(Patient $patient)
    {
        $this->authorizePatientManagement();
        $this->ensureClinicAccess($patient);

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient archived successfully.');
    }

    /**
     * Allow only clinic owners, secretaries and admins to manage patients.
     */
    private function authorizePatientManagement(): void
    {
        abort_unless(
            in_array(auth()->user()->role, ['owner', 'secretary', 'admin']),
            403,
            'You are not authorized to manage patients.'
        );
    }

    /**
     * Ensure the patient belongs to the authenticated user's clinic.
     */
    private function ensureClinicAccess(Patient $patient): void
    {
        abort_unless(
            (int) $patient->clinic_id === (int) auth()->user()->clinic_id,
            403,
            'You cannot access patients from another clinic.'
        );
    }

    /**
     * Ensure the user is allowed to view this patient.
     */
    private function ensurePatientAccess(Patient $patient): void
    {
        $this->ensureClinicAccess($patient);

        $user = auth()->user();

        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            abort_unless(
                $doctorId && $patient->appointments()
                    ->where('clinic_id', $user->clinic_id)
                    ->where('doctor_id', $doctorId)
                    ->exists(),
                403,
                'You are not authorized to view this patient.'
            );
        }
    }
}
