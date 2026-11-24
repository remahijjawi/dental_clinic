<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Patient;
use App\Models\ReceiptVoucher;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ReceiptController extends Controller
{
    /**
     * Display invoice payments and manual receipt vouchers.
     */
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        abort_unless($clinicId, 403);

        // Filters
        $search = trim($request->input('search', ''));
        $type = $request->input('type', 'all');
        $period = $request->input('period', 'month');

        if (!in_array($type, ['all', 'manual', 'payment'])) {
            $type = 'all';
        }

        if (!in_array($period, ['month', 'year', 'custom'])) {
            $period = 'month';
        }

        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $month = max(1, min(12, $month));
        $year = max(2000, min(2100, $year));

        // Determine selected date range
        if ($period === 'year') {
            $startDate = Carbon::create($year, 1, 1)->startOfDay();
            $endDate = Carbon::create($year, 12, 31)->endOfDay();
        } elseif ($period === 'custom') {
            $from = $request->input('from');
            $to = $request->input('to');

            $startDate = $from
                ? Carbon::parse($from)->startOfDay()
                : now()->startOfMonth();

            $endDate = $to
                ? Carbon::parse($to)->endOfDay()
                : now()->endOfDay();

            if ($startDate->gt($endDate)) {
                [$startDate, $endDate] = [$endDate, $startDate];
            }
        } else {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
        }

        /*
         * Invoice payments query
         */
        $paymentsQuery = Payment::with(['invoice.patient'])
            ->where('clinic_id', $clinicId);

        if ($type === 'manual') {
            $paymentsQuery->whereRaw('1 = 0');
        }

        if ($search !== '') {
            $paymentsQuery->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('invoice', function ($invoiceQuery) use ($search) {
                        $invoiceQuery
                            ->where('invoice_number', 'like', "%{$search}%")
                            ->orWhereHas('patient', function ($patientQuery) use ($search) {
                                $patientQuery
                                    ->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $paymentsQuery->whereBetween('payment_date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ]);

        $payments = $paymentsQuery->get();

        foreach ($payments as $payment) {
            $payment->source = 'payment';
            $payment->receipt_date = $payment->payment_date;
        }

        /*
         * Manual receipts query
         */
        $manualQuery = ReceiptVoucher::where('clinic_id', $clinicId);

        if ($type === 'payment') {
            $manualQuery->whereRaw('1 = 0');
        }

        if ($search !== '') {
            $manualQuery->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('person_name', 'like', "%{$search}%");
            });
        }

        $manualQuery->whereBetween('receipt_date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ]);

        $manualReceipts = $manualQuery->get();

        foreach ($manualReceipts as $receipt) {
            $receipt->source = 'manual';
        }

        /*
         * Combine and sort both sources
         */
        $allReceipts = $payments
            ->concat($manualReceipts)
            ->sortByDesc(function ($receipt) {
                return $receipt->receipt_date;
            })
            ->values();

        /*
         * Pagination
         */
        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $receipts = new LengthAwarePaginator(
            $allReceipts->forPage($currentPage, $perPage)->values(),
            $allReceipts->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        /*
         * Statistics
         * These statistics follow the selected type and date range.
         */
        $totalReceipts = $payments->count() + $manualReceipts->count();

        $totalAmount = (float) $payments->sum('amount')
            + (float) $manualReceipts->sum('amount');

        $manualTotal = (float) $manualReceipts->sum('amount');
        $manualCount = $manualReceipts->count();

        $paymentTotal = (float) $payments->sum('amount');
        $paymentCount = $payments->count();

        /*
         * Chart data
         */
        $chartLabels = [];
        $chartValues = [];

        if ($period === 'year') {
            // Annual chart: one value for each month
            for ($i = 1; $i <= 12; $i++) {
                $chartStart = Carbon::create($year, $i, 1)->startOfMonth();
                $chartEnd = $chartStart->copy()->endOfMonth();

                $paymentAmount = 0;
                $manualAmount = 0;

                if ($type !== 'manual') {
                    $paymentAmount = Payment::where('clinic_id', $clinicId)
                        ->whereBetween('payment_date', [
                            $chartStart->toDateString(),
                            $chartEnd->toDateString(),
                        ])
                        ->sum('amount');
                }

                if ($type !== 'payment') {
                    $manualAmount = ReceiptVoucher::where('clinic_id', $clinicId)
                        ->whereBetween('receipt_date', [
                            $chartStart->toDateString(),
                            $chartEnd->toDateString(),
                        ])
                        ->sum('amount');
                }

                $chartLabels[] = $chartStart->format('M');
                $chartValues[] = (float) $paymentAmount + (float) $manualAmount;
            }
        } else {
            // Monthly/custom chart: one value for each month in the selected range
            $chartStart = $startDate->copy()->startOfMonth();
            $chartEnd = $endDate->copy()->startOfMonth();

            while ($chartStart->lte($chartEnd)) {
                $monthStart = $chartStart->copy()->startOfMonth();
                $monthEnd = $chartStart->copy()->endOfMonth();

                $paymentAmount = 0;
                $manualAmount = 0;

                if ($type !== 'manual') {
                    $paymentAmount = Payment::where('clinic_id', $clinicId)
                        ->whereBetween('payment_date', [
                            $monthStart->toDateString(),
                            $monthEnd->toDateString(),
                        ])
                        ->sum('amount');
                }

                if ($type !== 'payment') {
                    $manualAmount = ReceiptVoucher::where('clinic_id', $clinicId)
                        ->whereBetween('receipt_date', [
                            $monthStart->toDateString(),
                            $monthEnd->toDateString(),
                        ])
                        ->sum('amount');
                }

                $chartLabels[] = $monthStart->format('M Y');
                $chartValues[] = (float) $paymentAmount + (float) $manualAmount;

                $chartStart->addMonth();
            }
        }

        return view('receipts.index', compact(
            'receipts',
            'totalReceipts',
            'totalAmount',
            'manualTotal',
            'manualCount',
            'paymentTotal',
            'paymentCount',
            'type',
            'period',
            'month',
            'year',
            'startDate',
            'endDate',
            'chartLabels',
            'chartValues'
        ));
    }

    /**
     * Show manual receipt creation form.
     */
    public function create()
    {
        $clinicId = auth()->user()->clinic_id;

        abort_unless($clinicId, 403);

        $patients = Patient::where('clinic_id', $clinicId)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('receipts.create', compact('patients'));
    }

    /**
     * Store a standalone manual receipt.
     */
    public function store(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        abort_unless($clinicId, 403);

        $validated = $request->validate([
            'patient_id' => [
                'nullable',
                'integer',
                Rule::exists('patients', 'id')
                    ->where('clinic_id', $clinicId),
            ],

            'person_name' => [
                'nullable',
                'required_without:patient_id',
                'string',
                'max:255',
            ],

            'amount' => ['required', 'numeric', 'gt:0'],

            'payment_method' => [
                'required',
                'in:cash,card,bank_transfer,cliq',
            ],

            'receipt_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated, $clinicId) {

            DB::table('clinics')
                ->where('id', $clinicId)
                ->lockForUpdate()
                ->first();

            $lastId = ReceiptVoucher::where('clinic_id', $clinicId)
                ->max('id') ?? 0;

            $receiptNumber = 'RV-' . str_pad(
                $lastId + 1,
                6,
                '0',
                STR_PAD_LEFT
            );

            $personName = $validated['person_name'] ?? null;
            $patientId = $validated['patient_id'] ?? null;

            if ($patientId) {
                $patient = Patient::where('clinic_id', $clinicId)
                    ->findOrFail($patientId);

                $personName = trim(
                    $patient->first_name . ' ' . $patient->last_name
                );
            }

            ReceiptVoucher::create([
                'clinic_id' => $clinicId,
                'patient_id' => $patientId,
                'receipt_number' => $receiptNumber,
                'person_name' => $personName,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'receipt_date' => $validated['receipt_date'],
            ]);
        });

        return redirect()
            ->route('receipts.index')
            ->with('success', 'Receipt voucher created successfully.');
    }

    /**
     * Show an invoice payment receipt.
     */
    public function show($id)
    {
        $payment = Payment::with(['invoice.patient', 'clinic'])
            ->where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);

        return view('receipts.show', compact('payment'));
    }

    /**
     * Print an invoice payment receipt.
     */
    public function print($id)
    {
        $payment = Payment::with(['invoice.patient', 'clinic'])
            ->where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);

        return view('receipts.print', compact('payment'));
    }

    /**
     * Show a manual receipt voucher.
     */
    public function manualShow($id)
    {
        $voucher = ReceiptVoucher::with('clinic')
            ->where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);

        return view('receipts.manual-show', compact('voucher'));
    }

    /**
     * Print a manual receipt voucher.
     */
    public function manualPrint($id)
    {
        $voucher = ReceiptVoucher::with('clinic')
            ->where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);

        return view('receipts.manual-print', compact('voucher'));
    }
}
