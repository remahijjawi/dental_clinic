<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreatmentStep extends Model
{
    protected $fillable = [
        'treatment_item_id',
        'name',
        'price',
        'sort_order',
        'is_done',
        'done_at',
        'done_by',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'treatment_item_id' => 'integer',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
        'is_done' => 'boolean',
        'is_paid' => 'boolean',
        'done_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(TreatmentItem::class, 'treatment_item_id');
    }

    public function doneBy()
    {
        return $this->belongsTo(User::class, 'done_by');
    }
}
