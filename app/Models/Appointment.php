<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'duration',
        'doctor_name',
        'treatment_type',
        'notes',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    // Clinic relationship
    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    // Patient relationship
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Doctor relationship
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}