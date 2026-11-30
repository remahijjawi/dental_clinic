<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Procedure extends Model
{
    protected $fillable = [
        'clinic_id',
        'name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'clinic_id' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function steps()
    {
        return $this->hasMany(ProcedureStep::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Give a clinic a ready-to-use catalog the first time it is needed,
     * so every doctor can start right away. Prices are left empty for the
     * owner to fill in from Settings.
     */
    public static function ensureDefaultsFor(int $clinicId): void
    {
        if (static::where('clinic_id', $clinicId)->exists()) {
            return;
        }

        $ar = str_starts_with(app()->getLocale(), 'ar');

        $defaults = $ar ? [
            'حشوة' => ['إزالة التسوس ووضع الحشوة'],
            'علاج عصب' => ['فتح السن وتنظيف القنوات', 'تشكيل وتعقيم القنوات', 'حشو القنوات', 'الحشوة النهائية'],
            'تلبيسة (كراون)' => ['برد السن وأخذ الطبعة', 'تلبيسة مؤقتة', 'تجربة التلبيسة', 'تثبيت التلبيسة النهائية'],
            'زراعة' => ['عملية الزراعة', 'متابعة الالتئام', 'تركيب الدعامة وأخذ الطبعة', 'تركيب التاج النهائي'],
            'خلع' => ['الخلع'],
            'تنظيف وتلميع' => ['تنظيف الجير والتلميع'],
        ] : [
            'Filling' => ['Caries removal & filling'],
            'Root Canal' => ['Access & canal cleaning', 'Shaping & irrigation', 'Canal obturation', 'Final restoration'],
            'Crown' => ['Preparation & impression', 'Temporary crown', 'Try-in', 'Final cementation'],
            'Implant' => ['Implant surgery', 'Healing follow-up', 'Abutment & impression', 'Final crown'],
            'Extraction' => ['Extraction'],
            'Scaling & Polishing' => ['Scaling & polishing'],
        ];

        DB::transaction(function () use ($clinicId, $defaults) {
            $order = 0;

            foreach ($defaults as $name => $steps) {
                $procedure = static::create([
                    'clinic_id' => $clinicId,
                    'name' => $name,
                    'sort_order' => ++$order,
                    'is_active' => true,
                ]);

                foreach ($steps as $index => $stepName) {
                    $procedure->steps()->create([
                        'name' => $stepName,
                        'price' => null,
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });
    }
}
