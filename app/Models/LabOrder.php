<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'patient_id',
        'laboratory_id',
        'order_number',
        'work_type',
        'order_date',
        'expected_delivery_date',
        'received_date',
        'price',
        'status',
        'notes',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'patient_id' => 'integer',
        'laboratory_id' => 'integer',
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
        'received_date' => 'date',
        'price' => 'decimal:2',
    ];

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function laboratory()
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function labInvoice()
    {
        return $this->hasOne(LabInvoice::class);
    }
}
