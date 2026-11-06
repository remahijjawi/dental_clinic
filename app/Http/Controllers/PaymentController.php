<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        $clinicId = auth()->user()->clinic_id;

        // Validate payment data
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => [
                'required',
                'in:cash,card,bank_transfer,cliq',
            ],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use (
            $validated,
            $invoice,
            $clinicId
        ) {
            // Lock invoice to prevent simultaneous payment updates
            $lockedInvoice = Invoice::where('clinic_id', $clinicId)
                ->whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'payment' => 'Cannot add payment to a cancelled invoice.',
                ]);
            }

            if ($lockedInvoice->status === 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'This invoice is already fully paid.',
                ]);
            }

            // Calculate current balance
            $paidAmount = (float) $lockedInvoice->payments()->sum('amount');

            $balance = round(
                max(0, (float) $lockedInvoice->total - $paidAmount),
                2
            );

            $paymentAmount = round((float) $validated['amount'], 2);

            if ($paymentAmount > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount cannot exceed the remaining balance.',
                ]);
            }

            // Check installment limit
            if ($lockedInvoice->payment_type === 'installments') {

                $totalInstallments = (int) $lockedInvoice->installments_count;

                $recordedInstallments = $lockedInvoice->payments()->count();

                if ($recordedInstallments >= $totalInstallments) {
                    throw ValidationException::withMessages([
                        'amount' => 'All installments have already been recorded.',
                    ]);
                }

                $isLastInstallment =
                    ($recordedInstallments + 1) === $totalInstallments;

                // The final installment must settle the remaining balance
                if (
                    $isLastInstallment &&
                    abs($paymentAmount - $balance) > 0.009
                ) {
                    throw ValidationException::withMessages([
                        'amount' => 'The final installment must equal the remaining balance: '
                            . number_format($balance, 2),
                    ]);
                }
            }

            // Generate payment number
            $lastPaymentId = Payment::where('clinic_id', $clinicId)
                ->lockForUpdate()
                ->max('id') ?? 0;

            $paymentNumber = 'PAY-' . str_pad(
                $lastPaymentId + 1,
                6,
                '0',
                STR_PAD_LEFT
            );

            // Create payment
            Payment::create([
                'clinic_id' => $clinicId,
                'invoice_id' => $lockedInvoice->id,
                'payment_number' => $paymentNumber,
                'amount' => $paymentAmount,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Update paid amount, balance and invoice status
            $lockedInvoice->updatePaymentStatus();
        });

        return back()->with(
            'success',
            'Payment recorded successfully.'
        );
    }
}
