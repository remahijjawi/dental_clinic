<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcedureStep extends Model
{
    protected $fillable = [
        'procedure_id',
        'name',
        'price',
        'sort_order',
    ];

    protected $casts = [
        'procedure_id' => 'integer',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function procedure()
    {
        return $this->belongsTo(Procedure::class);
    }
}
