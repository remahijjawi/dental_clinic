<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesPatientAccess;
use App\Models\Patient;
use App\Models\Procedure;

class DentalStudioController extends Controller
{
    use AuthorizesPatientAccess;

    /**
     * Display the patient's Dental Studio.
     */
    public function index(Patient $patient)
    {
        $this->authorizePatient($patient);

        $clinicId = (int) auth()->user()->clinic_id;

        Procedure::ensureDefaultsFor($clinicId);

        $procedures = Procedure::where('clinic_id', $clinicId)
            ->where('is_active', true)
            ->with('steps')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Procedure $procedure) => [
                'id' => $procedure->id,
                'name' => $procedure->name,
                'steps' => $procedure->steps->map(fn ($step) => [
                    'name' => $step->name,
                    'price' => $step->price !== null ? (float) $step->price : null,
                ])->values()->all(),
            ])
            ->values()
            ->all();

        $items = TreatmentPlanController::itemsPayload($patient);

        // Notes saved with the previous version of the chart (read-only).
        $legacyRecords = $patient->toothRecords()
            ->where('clinic_id', $clinicId)
            ->get(['tooth_number', 'condition_status', 'treatment', 'treatment_status', 'notes', 'updated_at'])
            ->keyBy('tooth_number');

        $canManageProcedures = in_array(auth()->user()->role, ['owner', 'admin'], true);

        return view('dental-studio.index', compact(
            'patient',
            'procedures',
            'items',
            'legacyRecords',
            'canManageProcedures'
        ));
    }
}
