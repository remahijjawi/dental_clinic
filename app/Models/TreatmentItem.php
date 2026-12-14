<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreatmentItem extends Model
{
    protected $fillable = [
        'clinic_id',
        'patient_id',
        'tooth_number',
        'procedure_id',
        'procedure_name',
        'plan_order',
        'status',
        'notes',
        'created_by',
        'completed_at',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'patient_id' => 'integer',
        'tooth_number' => 'integer',
        'procedure_id' => 'integer',
        'plan_order' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function procedure()
    {
        return $this->belongsTo(Procedure::class);
    }

    public function steps()
    {
        return $this->hasMany(TreatmentStep::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Status follows the steps:
     * none done = planned (red), some = in progress (orange), all = completed (green).
     */
    public function refreshStatus(): void
    {
        $steps = $this->steps()->get();
        $total = $steps->count();
        $done = $steps->where('is_done', true)->count();

        if ($total > 0 && $done === $total) {
            $status = 'completed';
        } elseif ($done > 0) {
            $status = 'in_progress';
        } else {
            $status = 'planned';
        }

        $this->status = $status;
        // Completed on the date of its last step, so back-dated steps give a back-dated completion.
        $this->completed_at = $status === 'completed'
            ? ($steps->max('done_at') ?? now())
            : null;

        $this->save();
    }
}
