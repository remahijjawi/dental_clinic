<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToothRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'patient_id',
        'tooth_number',
        'condition_status',
        'treatment_status',
        'treatment',
        'notes',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'patient_id' => 'integer',
        'tooth_number' => 'integer',
    ];

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
