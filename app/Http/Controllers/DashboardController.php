<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;

        abort_unless($clinicId, 403);

        $today = Carbon::today();

        // Selected calendar month
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2020,2100'],
            'selected_date' => ['nullable', 'date'],
        ]);

        $month = $validated['month'] ?? $today->month;
        $year = $validated['year'] ?? $today->year;

        $calendarMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $calendarMonthEnd = $calendarMonth->copy()->endOfMonth();

        // Base appointments query - clinic isolation
        $appointmentQuery = Appointment::query()
            ->where('clinic_id', $clinicId);

        // Doctors see only their own appointments
        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            if ($doctorId) {
                $appointmentQuery->where('doctor_id', $doctorId);
            } else {
                $appointmentQuery->whereRaw('1 = 0');
            }
        }

        // Patients query
        $patientQuery = Patient::query()
            ->where('clinic_id', $clinicId);

        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            if ($doctorId) {
                $patientQuery->whereHas('appointments', function ($query) use ($clinicId, $doctorId) {
                    $query->where('clinic_id', $clinicId)
                        ->where('doctor_id', $doctorId);
                });
            } else {
                $patientQuery->whereRaw('1 = 0');
            }
        }

        $totalPatients = (clone $patientQuery)->count();

        // Today's appointments
        $todayQuery = (clone $appointmentQuery)
            ->whereDate('appointment_date', $today);

        $todayAppointments = (clone $todayQuery)->count();

        $completedTodayAppointments = (clone $todayQuery)
            ->where('status', 'completed')
            ->count();

        $inClinicAppointments = (clone $todayQuery)
            ->where('status', 'in_clinic')
            ->count();

        $cancelledTodayAppointments = (clone $todayQuery)
            ->where('status', 'cancelled')
            ->count();

        $scheduledTodayAppointments = (clone $todayQuery)
            ->where('status', 'scheduled')
            ->count();

        // Today's appointment table
        $todayAppointmentsList = (clone $todayQuery)
            ->with(['patient', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        // Upcoming appointments
        $upcomingAppointments = (clone $appointmentQuery)
            ->with(['patient', 'doctor'])
            ->whereDate('appointment_date', '>=', $today)
            ->where('status', 'scheduled')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        // Monthly calendar appointments
        $calendarAppointments = (clone $appointmentQuery)
            ->with(['patient', 'doctor'])
            ->whereBetween('appointment_date', [
                $calendarMonth->toDateString(),
                $calendarMonthEnd->toDateString(),
            ])
            ->orderBy('appointment_time')
            ->get()
            ->groupBy(function ($appointment) {
                return Carbon::parse($appointment->appointment_date)->toDateString();
            });

        // Calendar grid: Sunday to Saturday
        $calendarStart = $calendarMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $calendarEnd = $calendarMonthEnd->copy()->endOfWeek(Carbon::SATURDAY);

        $calendarDays = [];

        $calendarDate = $calendarStart->copy();

        while ($calendarDate->lte($calendarEnd)) {
            $calendarDays[] = $calendarDate->copy();
            $calendarDate->addDay();
        }

        // Selected calendar day
        $selectedDate = isset($validated['selected_date'])
            ? Carbon::parse($validated['selected_date'])
            : $today->copy();

        if (
            $selectedDate->month !== $calendarMonth->month ||
            $selectedDate->year !== $calendarMonth->year
        ) {
            $selectedDate = $calendarMonth->copy();
        }

        $selectedDateAppointments = $calendarAppointments->get(
            $selectedDate->toDateString(),
            collect()
        );

        // Previous and next calendar months
        $previousMonth = $calendarMonth->copy()->subMonth();
        $nextMonth = $calendarMonth->copy()->addMonth();

        // Last 7 days chart
        $weeklyLabels = [];
        $weeklyAppointments = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);

            $weeklyLabels[] = $date->format('D d M');

            $weeklyAppointments[] = (clone $appointmentQuery)
                ->whereDate('appointment_date', $date)
                ->count();
        }

        return view('dashboard', compact(
            'totalPatients',
            'todayAppointments',
            'completedTodayAppointments',
            'inClinicAppointments',
            'cancelledTodayAppointments',
            'scheduledTodayAppointments',
            'todayAppointmentsList',
            'upcomingAppointments',
            'weeklyLabels',
            'weeklyAppointments',
            'calendarMonth',
            'calendarDays',
            'calendarAppointments',
            'selectedDate',
            'selectedDateAppointments',
            'previousMonth',
            'nextMonth'
        ));
    }
}
