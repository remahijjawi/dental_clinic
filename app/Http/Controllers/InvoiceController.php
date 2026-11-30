<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use App\Services\JoFotaraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $query = Invoice::with('patient')
            ->where('clinic_id', $clinicId);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($patientQuery) use ($search) {
                        $patientQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('patient_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::where('clinic_id', auth()->user()->clinic_id)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        return view('invoices.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $validated = $request->validate([
            'patient_id' => [
                'required',
                Rule::exists('patients', 'id')
                    ->where('clinic_id', $clinicId)
                    ->whereNull('deleted_at'),
            ],

            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',

            'subtotal' => 'required|numeric|min:0.01',
            'discount' => 'nullable|numeric|min:0',

            'payment_type' => [
                'required',
                Rule::in(['full', 'installments']),
            ],

            'payment_method' => [
                'required_if:payment_type,full',
                'nullable',
                Rule::in(['cash', 'card', 'bank_transfer', 'cliq']),
            ],

            'installments_count' => [
                'required_if:payment_type,installments',
                'nullable',
                'integer',
                'min:2',
                'max:120',
            ],

            'notes' => 'nullable|string|max:5000',
        ]);

        $subtotal = (float) $validated['subtotal'];
        $discount = (float) ($validated['discount'] ?? 0);

        if ($discount > $subtotal) {
            return back()->withInput()->withErrors([
                'discount' => 'Discount cannot exceed subtotal.',
            ]);
        }

        $total = round($subtotal - $discount, 2);

        $invoice = DB::transaction(function () use (
            $validated,
            $clinicId,
            $subtotal,
            $discount,
            $total
        ) {
            // Generate invoice number
            $lastInvoiceId = Invoice::where('clinic_id', $clinicId)
                ->lockForUpdate()
                ->max('id') ?? 0;

            $invoice = Invoice::create([
                'clinic_id' => $clinicId,
                'patient_id' => $validated['patient_id'],

                'invoice_number' => 'INV-' . str_pad(
                    $lastInvoiceId + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),

                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'] ?? null,

                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,

                'paid_amount' => 0,
                'balance' => $total,

                'payment_type' => $validated['payment_type'],

                'installments_count' =>
                    $validated['payment_type'] === 'installments'
                        ? $validated['installments_count']
                        : null,

                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Automatically register full payment
            if ($validated['payment_type'] === 'full') {

                $lastPaymentId = Payment::where('clinic_id', $clinicId)
                    ->lockForUpdate()
                    ->max('id') ?? 0;

                $paymentNumber = 'PAY-' . str_pad(
                    $lastPaymentId + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

                Payment::create([
                    'clinic_id' => $clinicId,
                    'invoice_id' => $invoice->id,
                    'payment_number' => $paymentNumber,
                    'amount' => $total,
                    'payment_date' => $validated['issue_date'],
                    'payment_method' => $validated['payment_method'],
                    'reference_number' => null,
                    'notes' => null,
                ]);

                $invoice->updatePaymentStatus();
            }

            return $invoice;
        });

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $this->ensureClinicAccess($invoice);

        $invoice->load(['patient', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $this->ensureClinicAccess($invoice);

        $this->ensureNotSubmittedToTax($invoice);

        abort_if(
            $invoice->payments()->exists(),
            403,
            'Invoices with payments cannot be edited.'
        );

        $patients = Patient::where('clinic_id', auth()->user()->clinic_id)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        return view('invoices.edit', compact('invoice', 'patients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->ensureClinicAccess($invoice);

        $this->ensureNotSubmittedToTax($invoice);

        abort_if(
            $invoice->payments()->exists(),
            403,
            'Invoices with payments cannot be edited.'
        );

        $validated = $request->validate([
            'patient_id' => [
                'required',
                Rule::exists('patients', 'id')
                    ->where('clinic_id', auth()->user()->clinic_id)
                    ->whereNull('deleted_at'),
            ],

            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',

            'subtotal' => 'required|numeric|min:0.01',
            'discount' => 'nullable|numeric|min:0',

            'notes' => 'nullable|string|max:5000',
        ]);

        $subtotal = (float) $validated['subtotal'];
        $discount = (float) ($validated['discount'] ?? 0);

        if ($discount > $subtotal) {
            return back()->withInput()->withErrors([
                'discount' => 'Discount cannot exceed subtotal.',
            ]);
        }

        $total = round($subtotal - $discount, 2);

        $invoice->update([
            'patient_id' => $validated['patient_id'],
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'] ?? null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'paid_amount' => 0,
            'balance' => $total,
            'status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $this->ensureClinicAccess($invoice);

        $this->ensureNotSubmittedToTax($invoice);

        abort_if(
            $invoice->payments()->exists(),
            403,
            'Invoices with payments cannot be deleted.'
        );

        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }

    // =========================================
    // Submit to Jordan tax system (JoFotara)
    // =========================================

    public function submitToTax(Invoice $invoice, JoFotaraService $jofotara)
    {
        $this->ensureClinicAccess($invoice);

        if ($invoice->status === 'cancelled') {
            return back()->with('error', 'Cancelled invoices cannot be submitted to the tax system.');
        }

        if ($invoice->isSubmittedToTax()) {
            return back()->with('success', 'Invoice was already submitted to the tax system.');
        }

        $result = $jofotara->submit($invoice);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    private function ensureNotSubmittedToTax(Invoice $invoice): void
    {
        abort_if(
            $invoice->isSubmittedToTax(),
            403,
            'Invoices submitted to the tax system cannot be changed.'
        );
    }

    private function ensureClinicAccess(Invoice $invoice): void
    {
        abort_unless(
            (int) $invoice->clinic_id === (int) auth()->user()->clinic_id,
            404
        );
    }
}
