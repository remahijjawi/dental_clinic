<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratory extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_id',
        'name',
        'contact_person',
        'phone',
        'email',
        'website',
        'address',
        'city',
        'location_url',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'is_active' => 'boolean',
    ];

    // Clinic Relationship
    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    // Laboratory Orders
    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    // Laboratory Invoices
    public function labInvoices()
    {
        return $this->hasManyThrough(
            LabInvoice::class,
            LabOrder::class,
            'laboratory_id',
            'lab_order_id',
            'id',
            'id'
        );
    }
}
