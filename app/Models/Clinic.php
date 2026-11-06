<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'logo',
        'is_active',
        'opening_time',
        'closing_time',
        'appointment_duration',
        'working_days',
        'break_start',
        'break_end',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'appointment_duration' => 'integer',
        'working_days' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function laboratories()
    {
        return $this->hasMany(Laboratory::class);
    }

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function labInvoices()
    {
        return $this->hasMany(LabInvoice::class);
    }
}
