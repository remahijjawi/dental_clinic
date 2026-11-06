<?php
namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\LabInvoice;
use App\Models\LabOrder;
use App\Models\LabPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LabInvoiceController extends Controller
{
    /**
     * Display laboratory invoices.
     */
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $query = LabInvoice::where('clinic_id', $clinicId)
            ->with(['labOrder.patient', 'labOrder.laboratory']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('labOrder', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest('issue_date')
            ->paginate(15)
            ->withQueryString();

        return view('lab-invoices.index', compact('invoices'));
    }

    /**
     * Show create invoice form.
     */
    public function create()
    {
        $clinicId = auth()->user()->clinic_id;

        $orders = LabOrder::where('clinic_id', $clinicId)
            ->whereDoesntHave('labInvoice')
            ->with(['patient', 'laboratory'])
            ->latest('order_date')
            ->get();

        return view('lab-invoices.create', compact('orders'));
    }

    /**
     * Create a laboratory invoice.
     */
    public function store(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $validated = $request->validate([
            'lab_order_id' => [
                'required',
                Rule::exists('lab_orders', 'id')
                    ->where('clinic_id', $clinicId),
            ],

            'issue_date' => ['required', 'date'],

            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:issue_date',
            ],

            'discount' => ['nullable', 'numeric', 'min:0'],

            'payment_type' => [
                'required',
                Rule::in(['full', 'installments']),
            ],

            'installments_count' => [
                'required_if:payment_type,installments',
                'nullable',
                'integer',
                'min:2',
                'max:120',
            ],

            'payment_method' => [
                'required_if:payment_type,full',
                'nullable',
                Rule::in(['cash', 'card', 'bank_transfer', 'cliq']),
            ],

            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated, $clinicId) {

            Clinic::whereKey($clinicId)
                ->lockForUpdate()
                ->firstOrFail();

            $order = LabOrder::where('clinic_id', $clinicId)
                ->whereKey($validated['lab_order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->labInvoice()->exists()) {
                throw ValidationException::withMessages([
                    'lab_order_id' => 'This laboratory order already has an invoice.',
                ]);
            }

            $subtotal = round((float) $order->price, 2);
            $discount = round((float) ($validated['discount'] ?? 0), 2);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Discount cannot exceed the order price.',
                ]);
            }

            $total = round($subtotal - $discount, 2);

            $lastId = LabInvoice::where('clinic_id', $clinicId)
                ->max('id');

            $invoiceNumber = 'LAB-INV-' . str_pad(
                ((int) $lastId) + 1,
                6,
                '0',
                STR_PAD_LEFT
            );

            $invoice = LabInvoice::create([
                'clinic_id' => $clinicId,
                'lab_order_id' => $order->id,
                'invoice_number' => $invoiceNumber,
                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid_amount' => 0,
                'balance' => $total,
                'payment_type' => $validated['payment_type'],
                'installments_count' => $validated['payment_type'] === 'installments'
                    ? $validated['installments_count']
                    : null,
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Full payment is recorded automatically.
            if ($validated['payment_type'] === 'full') {

                $paymentNumber = $this->generatePaymentNumber($clinicId);

                LabPayment::create([
                    'clinic_id' => $clinicId,
                    'lab_invoice_id' => $invoice->id,
                    'payment_number' => $paymentNumber,
                    'amount' => $total,
                    'payment_date' => $validated['issue_date'],
                    'payment_method' => $validated['payment_method'],
                    'reference_number' => null,
                    'notes' => null,
                ]);

                $invoice->updatePaymentStatus();
            }
        });

        return redirect()
            ->route('lab-invoices.index')
            ->with('success', 'Laboratory invoice created successfully.');
    }

    /**
     * Display invoice details.
     */
    public function show($id)
    {
        $invoice = $this->getClinicInvoice($id);

        $invoice->load([
            'labOrder.patient',
            'labOrder.laboratory',
            'payments',
        ]);

        return view('lab-invoices.show', compact('invoice'));
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $invoice = $this->getClinicInvoice($id);

        if ($invoice->payments()->exists()) {
            return redirect()
                ->route('lab-invoices.show', $invoice)
                ->with('error', 'Invoices with recorded payments cannot be edited.');
        }

        return view('lab-invoices.edit', compact('invoice'));
    }

    /**
     * Update invoice.
     */
    public function update(Request $request, $id)
    {
        $invoice = $this->getClinicInvoice($id);

        if ($invoice->payments()->exists()) {
            return redirect()
                ->route('lab-invoices.show', $invoice)
                ->with('error', 'Invoices with recorded payments cannot be edited.');
        }

        $validated = $request->validate([
            'issue_date' => ['required', 'date'],

            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:issue_date',
            ],

            'discount' => ['nullable', 'numeric', 'min:0'],

            'payment_type' => [
                'required',
                Rule::in(['full', 'installments']),
            ],

            'installments_count' => [
                'required_if:payment_type,installments',
                'nullable',
                'integer',
                'min:2',
                'max:120',
            ],

            'payment_method' => [
                'required_if:payment_type,full',
                'nullable',
                Rule::in(['cash', 'card', 'bank_transfer', 'cliq']),
            ],

            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated, $invoice) {

            $invoice = LabInvoice::where('clinic_id', auth()->user()->clinic_id)
                ->whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            $subtotal = (float) $invoice->subtotal;
            $discount = (float) ($validated['discount'] ?? 0);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Discount cannot exceed the order price.',
                ]);
            }

            $total = round($subtotal - $discount, 2);

            $invoice->update([
                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'] ?? null,
                'discount' => $discount,
                'total' => $total,
                'paid_amount' => 0,
                'balance' => $total,
                'payment_type' => $validated['payment_type'],
                'installments_count' => $validated['payment_type'] === 'installments'
                    ? $validated['installments_count']
                    : null,
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($validated['payment_type'] === 'full') {

                LabPayment::create([
                    'clinic_id' => $invoice->clinic_id,
                    'lab_invoice_id' => $invoice->id,
                    'payment_number' => $this->generatePaymentNumber($invoice->clinic_id),
                    'amount' => $total,
                    'payment_date' => $validated['issue_date'],
                    'payment_method' => $validated['payment_method'],
                ]);

                $invoice->updatePaymentStatus();
            }
        });

        return redirect()
            ->route('lab-invoices.show', $invoice)
            ->with('success', 'Laboratory invoice updated successfully.');
    }

    /**
     * Record an invoice payment or installment.
     */
    public function storePayment(Request $request, $labInvoice)
    {
        $clinicId = auth()->user()->clinic_id;

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_date' => ['required', 'date'],

            'payment_method' => [
                'required',
                Rule::in(['cash', 'card', 'bank_transfer', 'cliq']),
            ],

            'reference_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated, $clinicId, $labInvoice) {

            Clinic::whereKey($clinicId)
                ->lockForUpdate()
                ->firstOrFail();

            $invoice = LabInvoice::where('clinic_id', $clinicId)
                ->whereKey($labInvoice)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($invoice->status, ['cancelled', 'paid'])) {
                throw ValidationException::withMessages([
                    'amount' => 'This invoice cannot receive additional payments.',
                ]);
            }

            $paidAmount = (float) $invoice->payments()->sum('amount');
            $balance = round(max(0, (float) $invoice->total - $paidAmount), 2);
            $paymentAmount = round((float) $validated['amount'], 2);

            if ($paymentAmount > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the remaining balance.',
                ]);
            }

            if ($invoice->payment_type === 'installments') {

                $totalInstallments = (int) $invoice->installments_count;
                $recordedInstallments = $invoice->payments()->count();

                if ($recordedInstallments >= $totalInstallments) {
                    throw ValidationException::withMessages([
                        'amount' => 'All installments have already been recorded.',
                    ]);
                }

                $isLastInstallment = (
                    $recordedInstallments + 1 === $totalInstallments
                );

                if (
                    $isLastInstallment &&
                    abs($paymentAmount - $balance) > 0.009
                ) {
                    throw ValidationException::withMessages([
                        'amount' => 'The final installment must equal the remaining balance.',
                    ]);
                }
            }

            LabPayment::create([
                'clinic_id' => $clinicId,
                'lab_invoice_id' => $invoice->id,
                'payment_number' => $this->generatePaymentNumber($clinicId),
                'amount' => $paymentAmount,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $invoice->updatePaymentStatus();
        });

        return redirect()
            ->route('lab-invoices.show', $labInvoice)
            ->with('success', 'Laboratory payment recorded successfully.');
    }

    /**
     * Print laboratory invoice.
     */
    public function print($id)
    {
        $invoice = $this->getClinicInvoice($id);

        $invoice->load([
            'labOrder.patient',
            'labOrder.laboratory',
            'payments',
        ]);

        return view('lab-invoices.print', compact('invoice'));
    }

    /**
     * Delete invoice if it has no payments.
     */
    public function destroy($id)
    {
        $invoice = $this->getClinicInvoice($id);

        if ($invoice->payments()->exists()) {
            return redirect()
                ->route('lab-invoices.show', $invoice)
                ->with('error', 'This invoice cannot be deleted because it has recorded payments.');
        }

        $invoice->delete();

        return redirect()
            ->route('lab-invoices.index')
            ->with('success', 'Laboratory invoice deleted successfully.');
    }

    /**
     * Generate unique payment number for clinic.
     */
    private function generatePaymentNumber($clinicId)
    {
        $lastId = LabPayment::where('clinic_id', $clinicId)->max('id');

        return 'LAB-PAY-' . str_pad(
            ((int) $lastId) + 1,
            6,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Get invoice belonging to authenticated clinic.
     */
    private function getClinicInvoice($id)
    {
        return LabInvoice::where('clinic_id', auth()->user()->clinic_id)
            ->findOrFail($id);
    }
}
