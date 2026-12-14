<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesPatientAccess;
use App\Models\Patient;
use App\Models\Procedure;
use App\Models\TreatmentItem;
use App\Models\TreatmentStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * JSON API behind the Dental Studio popups.
 * Every action returns the patient's full, fresh plan so the page
 * always shows exactly what is stored.
 */
class TreatmentPlanController extends Controller
{
    use AuthorizesPatientAccess;

    public const TEETH = [
        11, 12, 13, 14, 15, 16, 17, 18,
        21, 22, 23, 24, 25, 26, 27, 28,
        31, 32, 33, 34, 35, 36, 37, 38,
        41, 42, 43, 44, 45, 46, 47, 48,
    ];

    // =========================================
    // Add diagnosis: teeth X, Y, Z need procedure P
    // =========================================

    public function store(Request $request, Patient $patient)
    {
        $this->authorizePatient($patient);

        $clinicId = (int) auth()->user()->clinic_id;

        $validated = $request->validate([
            'teeth' => ['array'],
            'teeth.*' => ['integer', Rule::in(self::TEETH)],
            'general' => ['boolean'],
            'procedure_id' => [
                'nullable',
                'integer',
                Rule::exists('procedures', 'id')->where('clinic_id', $clinicId),
            ],
            'custom_name' => ['nullable', 'string', 'max:150'],
            'custom_price' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $teeth = array_values(array_unique(array_map('intval', $validated['teeth'] ?? [])));
        sort($teeth);

        $general = (bool) ($validated['general'] ?? false);

        if (!$general && empty($teeth)) {
            throw ValidationException::withMessages([
                'teeth' => $this->t('اختر سناً واحداً على الأقل.', 'Choose at least one tooth.'),
            ]);
        }

        $customName = trim((string) ($validated['custom_name'] ?? ''));

        if (empty($validated['procedure_id']) && $customName === '') {
            throw ValidationException::withMessages([
                'procedure_id' => $this->t('اختر العلاج.', 'Choose a treatment.'),
            ]);
        }

        // Build the list of steps to copy onto each item.
        if (!empty($validated['procedure_id'])) {
            $procedure = Procedure::where('clinic_id', $clinicId)
                ->with('steps')
                ->findOrFail($validated['procedure_id']);

            $procedureName = $procedure->name;
            $procedureId = $procedure->id;

            $steps = $procedure->steps->map(fn ($step) => [
                'name' => $step->name,
                'price' => $step->price,
            ])->all();

            // A procedure without steps still needs one thing to tick.
            if (empty($steps)) {
                $steps = [['name' => $procedure->name, 'price' => null]];
            }
        } else {
            $procedureName = $customName;
            $procedureId = null;
            $price = $validated['custom_price'] ?? null;

            $steps = [[
                'name' => $customName,
                'price' => $price !== null && (float) $price > 0 ? $price : null,
            ]];
        }

        $targets = $general ? [null] : $teeth;

        $added = 0;
        $skipped = [];

        DB::transaction(function () use (
            $patient, $clinicId, $targets, $procedureId, $procedureName, $steps, $validated, &$added, &$skipped
        ) {
            $nextOrder = (int) TreatmentItem::where('clinic_id', $clinicId)
                ->where('patient_id', $patient->id)
                ->lockForUpdate()
                ->max('plan_order');

            foreach ($targets as $tooth) {
                // Avoid duplicates from double clicks: same tooth + same
                // treatment that is not finished yet.
                $exists = TreatmentItem::where('clinic_id', $clinicId)
                    ->where('patient_id', $patient->id)
                    ->where('tooth_number', $tooth)
                    ->where('procedure_name', $procedureName)
                    ->where('status', '!=', 'completed')
                    ->exists();

                if ($exists) {
                    $skipped[] = $tooth ?? 'general';
                    continue;
                }

                $item = TreatmentItem::create([
                    'clinic_id' => $clinicId,
                    'patient_id' => $patient->id,
                    'tooth_number' => $tooth,
                    'procedure_id' => $procedureId,
                    'procedure_name' => $procedureName,
                    'plan_order' => ++$nextOrder,
                    'status' => 'planned',
                    'notes' => $validated['notes'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                foreach ($steps as $index => $step) {
                    $item->steps()->create([
                        'name' => $step['name'],
                        'price' => $step['price'],
                        'sort_order' => $index + 1,
                    ]);
                }

                $added++;
            }
        });

        $message = $added > 0
            ? $this->t("تمت إضافة {$added} علاج للخطة.", "{$added} treatment(s) added to the plan.")
            : $this->t('هذا العلاج موجود مسبقاً لهذه الأسنان.', 'This treatment already exists for these teeth.');

        if ($added > 0 && $skipped) {
            $message .= ' ' . $this->t(
                'تم تجاهل الموجود مسبقاً: ' . implode(', ', $skipped),
                'Already in plan (skipped): ' . implode(', ', $skipped)
            );
        }

        return $this->respond($patient, $message, $added > 0);
    }

    // =========================================
    // Update notes of a plan item
    // =========================================

    public function update(Request $request, Patient $patient, TreatmentItem $item)
    {
        $this->authorizeItem($patient, $item);

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $item->update(['notes' => $validated['notes'] ?? null]);

        return $this->respond($patient, $this->t('تم حفظ الملاحظات.', 'Notes saved.'));
    }

    // =========================================
    // Remove a plan item
    // =========================================

    public function destroy(Patient $patient, TreatmentItem $item)
    {
        $this->authorizeItem($patient, $item);

        if ($item->steps()->where('is_paid', true)->exists()) {
            return $this->respond(
                $patient,
                $this->t(
                    'لا يمكن حذف علاج عليه دفعات. ألغِ علامة "مدفوع" أولاً.',
                    'This treatment has paid steps. Untick "Paid" first.'
                ),
                false,
                422
            );
        }

        DB::transaction(function () use ($item, $patient) {
            $item->delete();
            $this->normalizeOrder($patient);
        });

        return $this->respond($patient, $this->t('تم حذف العلاج من الخطة.', 'Treatment removed from the plan.'));
    }

    // =========================================
    // Move a plan item up / down
    // =========================================

    public function move(Request $request, Patient $patient, TreatmentItem $item)
    {
        $this->authorizeItem($patient, $item);

        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        DB::transaction(function () use ($patient, $item, $validated) {
            $items = $this->normalizeOrder($patient);

            $index = $items->search(fn ($row) => $row->id === $item->id);
            $swapWith = $validated['direction'] === 'up' ? $index - 1 : $index + 1;

            if ($index === false || $swapWith < 0 || $swapWith >= $items->count()) {
                return;
            }

            $current = $items[$index];
            $other = $items[$swapWith];

            [$current->plan_order, $other->plan_order] = [$other->plan_order, $current->plan_order];

            $current->save();
            $other->save();
        });

        return $this->respond($patient);
    }

    // =========================================
    // Tick a step: done / paid / price
    // =========================================

    public function updateStep(Request $request, Patient $patient, TreatmentStep $step)
    {
        $item = $step->item;

        abort_unless($item, 404);

        $this->authorizeItem($patient, $item);

        $validated = $request->validate([
            'is_done' => ['sometimes', 'boolean'],
            'done_at' => ['sometimes', 'nullable', 'date'],
            'is_paid' => ['sometimes', 'boolean'],
            'price' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:999999'],
        ]);

        DB::transaction(function () use ($step, $item, $validated) {

            if (array_key_exists('price', $validated)) {
                if ($step->is_paid) {
                    throw ValidationException::withMessages([
                        'price' => $this->t(
                            'لا يمكن تعديل سعر خطوة مدفوعة. ألغِ علامة "مدفوع" أولاً.',
                            'Cannot change the price of a paid step. Untick "Paid" first.'
                        ),
                    ]);
                }

                $price = $validated['price'];
                $step->price = $price !== null && (float) $price > 0 ? $price : null;
            }

            if (array_key_exists('is_done', $validated)) {
                $done = (bool) $validated['is_done'];

                if ($done !== $step->is_done) {
                    $step->is_done = $done;
                    $step->done_at = $done ? now() : null;
                    $step->done_by = $done ? auth()->id() : null;
                }
            }

            // Doctor-chosen date (defaults to today in the popup); only meaningful once done.
            if (!empty($validated['done_at']) && $step->is_done) {
                $step->done_at = \Carbon\Carbon::parse($validated['done_at'])->startOfDay();
            }

            if (array_key_exists('is_paid', $validated)) {
                $paid = (bool) $validated['is_paid'];

                if ($paid && !$step->price) {
                    throw ValidationException::withMessages([
                        'is_paid' => $this->t('هذه الخطوة بدون سعر.', 'This step has no price.'),
                    ]);
                }

                if ($paid !== $step->is_paid) {
                    $step->is_paid = $paid;
                    $step->paid_at = $paid ? now() : null;
                }
            }

            $step->save();

            $item->refreshStatus();
        });

        return $this->respond($patient);
    }

    // =========================================
    // Helpers
    // =========================================

    private function authorizeItem(Patient $patient, TreatmentItem $item): void
    {
        $this->authorizePatient($patient);

        abort_unless(
            (int) $item->patient_id === (int) $patient->id
                && (int) $item->clinic_id === (int) auth()->user()->clinic_id,
            404
        );
    }

    /**
     * Renumber plan items 1..n (keeps order stable and gap-free).
     */
    private function normalizeOrder(Patient $patient)
    {
        $items = TreatmentItem::where('clinic_id', auth()->user()->clinic_id)
            ->where('patient_id', $patient->id)
            ->orderBy('plan_order')
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->values();

        foreach ($items as $index => $row) {
            if ($row->plan_order !== $index + 1) {
                $row->plan_order = $index + 1;
                $row->save();
            }
        }

        return $items;
    }

    private function respond(Patient $patient, ?string $message = null, bool $success = true, int $status = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'items' => self::itemsPayload($patient),
        ], $status);
    }

    /**
     * Shape used by the Dental Studio page (initial render and every update).
     */
    public static function itemsPayload(Patient $patient): array
    {
        return TreatmentItem::where('clinic_id', $patient->clinic_id)
            ->where('patient_id', $patient->id)
            ->with(['steps.doneBy:id,name'])
            ->orderBy('plan_order')
            ->orderBy('id')
            ->get()
            ->map(fn (TreatmentItem $item) => [
                'id' => $item->id,
                'tooth' => $item->tooth_number,
                'procedure' => $item->procedure_name,
                'order' => $item->plan_order,
                'status' => $item->status,
                'notes' => $item->notes,
                'created_at' => $item->created_at?->format('Y-m-d'),
                'completed_at' => $item->completed_at?->format('Y-m-d'),
                'steps' => $item->steps->map(fn (TreatmentStep $step) => [
                    'id' => $step->id,
                    'name' => $step->name,
                    'price' => $step->price !== null ? (float) $step->price : null,
                    'is_done' => $step->is_done,
                    'done_at' => $step->done_at?->format('Y-m-d'),
                    'done_by' => $step->doneBy?->name,
                    'is_paid' => $step->is_paid,
                    'paid_at' => $step->paid_at?->format('Y-m-d'),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }

    private function t(string $ar, string $en): string
    {
        return str_starts_with(app()->getLocale(), 'ar') ? $ar : $en;
    }
}
