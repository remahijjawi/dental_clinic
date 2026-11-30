<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'patient_id',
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
        'jofotara_status',
        'jofotara_uuid',
        'jofotara_qr',
        'jofotara_error',
        'jofotara_submitted_at',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'patient_id' => 'integer',
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'installments_count' => 'integer',
        'jofotara_submitted_at' => 'datetime',
    ];

    public function isSubmittedToTax(): bool
    {
        return $this->jofotara_status === 'submitted';
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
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
