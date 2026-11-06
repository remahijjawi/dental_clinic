<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Clinic;

class InvoicePrintController extends Controller
{
    /**
     * Display a printable invoice.
     */
    public function show(Invoice $invoice)
    {
        $user = auth()->user();

        // Ensure the invoice belongs to the logged-in user's clinic
        abort_unless(
            $invoice->clinic_id == $user->clinic_id,
            404
        );

        // Get the clinic information
        $clinic = Clinic::findOrFail($user->clinic_id);

        // Load invoice relationships
        $invoice->load([
            'patient',
            'payments' => function ($query) {
                $query->orderBy('payment_date', 'asc');
            },
        ]);

        return view('invoices.print', compact(
            'invoice',
            'clinic'
        ));
    }
}
