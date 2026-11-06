<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Clinic;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentCalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user->clinic_id, 403, 'No clinic assigned to this account.');

        $clinic = Clinic::findOrFail($user->clinic_id);

        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12 || $year < 2000 || $year > 2100) {
            $month = now()->month;
            $year = now()->year;
        }

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Get appointments belonging to this clinic.
        $appointmentsQuery = Appointment::with([
            'patient',
            'doctor',
        ])
            ->where('clinic_id', $user->clinic_id)
            ->whereBetween('appointment_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);

        // Doctors can only see their own appointments.
        if ($user->role === 'doctor') {
            $doctor = $user->doctor;

            if (!$doctor) {
                $appointmentsQuery->whereRaw('1 = 0');
            } else {
                $appointmentsQuery->where('doctor_id', $doctor->id);
            }
        }

        $appointments = $appointmentsQuery
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $appointmentsByDate = $appointments->groupBy(function ($appointment) {
            return Carbon::parse($appointment->appointment_date)->format('Y-m-d');
        });

        // Active patients for the booking form.
        $patients = Patient::where('clinic_id', $user->clinic_id)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        // Doctors available in this clinic.
        $doctorsQuery = Doctor::where('clinic_id', $user->clinic_id)
            ->orderBy('full_name');

        if ($user->role === 'doctor') {
            $doctorsQuery->where('id', $user->doctor?->id ?? 0);
        }

        $doctors = $doctorsQuery->get();

        $daysInMonth = $startDate->daysInMonth;
        $firstDayOfWeek = $startDate->dayOfWeekIso - 1;

        $previousMonth = $startDate->copy()->subMonth();
        $nextMonth = $startDate->copy()->addMonth();

        return view('appointments.calendar', compact(
            'clinic',
            'patients',
            'doctors',
            'startDate',
            'endDate',
            'month',
            'year',
            'daysInMonth',
            'firstDayOfWeek',
            'appointments',
            'appointmentsByDate',
            'previousMonth',
            'nextMonth'
        ));
    }
}
