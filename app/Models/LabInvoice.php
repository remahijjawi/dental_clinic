<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'lab_order_id',
        'invoice_number',
        'issue_date',
        'due_date',
        'subtotal',
        'discount',
        'total',
        'paid_amount',
        'balance',
        'payment_type',
        'installments_count',
        'status',
        'notes',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'lab_order_id' => 'integer',
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'installments_count' => 'integer',
    ];

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class);
    }

    public function payments()
    {
        return $this->hasMany(LabPayment::class);
    }

    public function updatePaymentStatus()
    {
        $this->paid_amount = $this->payments()->sum('amount');

        $this->balance = max(
            0,
            (float) $this->total - (float) $this->paid_amount
        );

        if ($this->status !== 'cancelled') {
            if ($this->balance <= 0) {
                $this->status = 'paid';
            } elseif ($this->paid_amount > 0) {
                $this->status = 'partially_paid';
            } else {
                $this->status = 'unpaid';
            }
        }

        $this->save();
    }
}
