<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Appointment;
use App\Models\ToothRecord;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'clinic_id',
        'patient_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'address',
        'medical_history',
        'allergies',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function toothRecords()
    {
        return $this->hasMany(ToothRecord::class);
    }

    public function toolUsages()
    {
        return $this->hasMany(ToolUsage::class);
    }

    public function treatmentItems()
    {
        return $this->hasMany(TreatmentItem::class);
    }

    // Laboratory Orders
    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }
}
