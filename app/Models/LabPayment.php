<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'lab_invoice_id',
        'payment_number',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'lab_invoice_id' => 'integer',
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    // Clinic Relationship
    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    // Laboratory Invoice Relationship
    public function labInvoice()
    {
        return $this->belongsTo(LabInvoice::class);
    }
}
