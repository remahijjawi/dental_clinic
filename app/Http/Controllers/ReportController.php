<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        abort_unless($clinicId, 403, 'No clinic assigned to this account.');

        // Validate date filters
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $fromDate = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $toDate = $validated['to_date'] ?? now()->toDateString();

        // Invoice Statistics
        $invoiceQuery = Invoice::where('clinic_id', $clinicId)
            ->whereBetween('issue_date', [$fromDate, $toDate])
            ->where('status', '!=', 'cancelled');

        $totalInvoices = (clone $invoiceQuery)->count();

        $totalRevenue = (clone $invoiceQuery)->sum('total');

        // Payments Statistics
        $totalPaid = Payment::where('clinic_id', $clinicId)
            ->whereBetween('payment_date', [$fromDate, $toDate])
            ->sum('amount');

        $totalOutstanding = (clone $invoiceQuery)->sum('balance');

        // New Patients
        $newPatients = Patient::where('clinic_id', $clinicId)
            ->whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate])
            ->count();

        // Appointment Statistics
        // Correct column name: appointment_date
        $appointmentQuery = Appointment::where('clinic_id', $clinicId)
            ->whereBetween('appointment_date', [$fromDate, $toDate]);

        $totalAppointments = (clone $appointmentQuery)->count();

        $completedAppointments = (clone $appointmentQuery)
            ->where('status', 'completed')
            ->count();

        $cancelledAppointments = (clone $appointmentQuery)
            ->where('status', 'cancelled')
            ->count();

        $scheduledAppointments = (clone $appointmentQuery)
            ->where('status', 'scheduled')
            ->count();

        // Daily Payments Chart
        $dailyPayments = Payment::where('clinic_id', $clinicId)
            ->whereBetween('payment_date', [$fromDate, $toDate])
            ->select(
                'payment_date',
                DB::raw('SUM(amount) as daily_total')
            )
            ->groupBy('payment_date')
            ->orderBy('payment_date')
            ->get();

        $paymentLabels = $dailyPayments->map(function ($payment) {
            return $payment->payment_date->format('Y-m-d');
        });

        $paymentValues = $dailyPayments->map(function ($payment) {
            return (float) $payment->daily_total;
        });

        return view('reports.index', compact(
            'fromDate',
            'toDate',
            'totalInvoices',
            'totalRevenue',
            'totalPaid',
            'totalOutstanding',
            'newPatients',
            'totalAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'scheduledAppointments',
            'paymentLabels',
            'paymentValues'
        ));
    }
}
