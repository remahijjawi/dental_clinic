<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Settings: the clinic's treatment catalog (procedure -> steps -> optional price).
 * Changes here only affect treatments added from now on; existing patient
 * plans keep their own copy of the steps.
 */
class ProcedureController extends Controller
{
    public function index()
    {
        $clinicId = (int) auth()->user()->clinic_id;

        Procedure::ensureDefaultsFor($clinicId);

        $procedures = Procedure::where('clinic_id', $clinicId)
            ->with('steps')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('procedures.index', compact('procedures'));
    }

    public function store(Request $request)
    {
        $clinicId = (int) auth()->user()->clinic_id;

        $validated = $this->validateProcedure($request);

        DB::transaction(function () use ($clinicId, $validated) {
            $procedure = Procedure::create([
                'clinic_id' => $clinicId,
                'name' => $validated['name'],
                'sort_order' => (int) Procedure::where('clinic_id', $clinicId)->max('sort_order') + 1,
                'is_active' => true,
            ]);

            $this->syncSteps($procedure, $validated['steps']);
        });

        return redirect()
            ->route('procedures.index')
            ->with('success', $this->t('تمت إضافة الإجراء.', 'Procedure added.'));
    }

    public function update(Request $request, Procedure $procedure)
    {
        $this->authorizeProcedure($procedure);

        $validated = $this->validateProcedure($request);

        DB::transaction(function () use ($procedure, $validated) {
            $procedure->update([
                'name' => $validated['name'],
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);

            $this->syncSteps($procedure, $validated['steps']);
        });

        return redirect()
            ->route('procedures.index')
            ->with('success', $this->t('تم حفظ الإجراء.', 'Procedure saved.'));
    }

    public function destroy(Procedure $procedure)
    {
        $this->authorizeProcedure($procedure);

        // Patient plans keep their copied steps and name (procedure_id is nulled).
        $procedure->delete();

        return redirect()
            ->route('procedures.index')
            ->with('success', $this->t('تم حذف الإجراء.', 'Procedure deleted.'));
    }

    private function validateProcedure(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
            'steps' => ['nullable', 'array', 'max:30'],
            'steps.*.name' => ['nullable', 'string', 'max:150'],
            'steps.*.price' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ], [], [
            'steps.*.name' => $this->t('اسم الخطوة', 'step name'),
            'steps.*.price' => $this->t('سعر الخطوة', 'step price'),
        ]);

        // Drop empty rows left in the form.
        $validated['steps'] = collect($validated['steps'] ?? [])
            ->filter(fn ($step) => trim((string) ($step['name'] ?? '')) !== '')
            ->values()
            ->all();

        return $validated;
    }

    private function syncSteps(Procedure $procedure, array $steps): void
    {
        $procedure->steps()->delete();

        foreach ($steps as $index => $step) {
            $price = $step['price'] ?? null;

            $procedure->steps()->create([
                'name' => trim($step['name']),
                'price' => $price !== null && $price !== '' && (float) $price > 0 ? $price : null,
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function authorizeProcedure(Procedure $procedure): void
    {
        abort_unless(
            (int) $procedure->clinic_id === (int) auth()->user()->clinic_id,
            404
        );
    }

    private function t(string $ar, string $en): string
    {
        return str_starts_with(app()->getLocale(), 'ar') ? $ar : $en;
    }
}
