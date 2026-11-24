<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ToothRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ToothRecordController extends Controller
{
    /**
     * Store or update a tooth record.
     */
    public function storeOrUpdate(Request $request, $patientId)
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;

        // Ensure the authenticated user belongs to a clinic.
        abort_unless(
            $clinicId,
            403,
            'Your account is not assigned to a clinic.'
        );

        // Find the patient only inside the authenticated clinic.
        $patient = Patient::where('clinic_id', $clinicId)
            ->findOrFail($patientId);

        // Doctors can only update records for their assigned patients.
        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            abort_unless(
                $doctorId && $patient->appointments()
                    ->where('clinic_id', $clinicId)
                    ->where('doctor_id', $doctorId)
                    ->exists(),
                403,
                'You are not authorized to update this patient.'
            );
        }

        $validated = $request->validate([

            'tooth_number' => [
                'required',
                'integer',
                Rule::in([
                    11, 12, 13, 14, 15, 16, 17, 18,
                    21, 22, 23, 24, 25, 26, 27, 28,
                    31, 32, 33, 34, 35, 36, 37, 38,
                    41, 42, 43, 44, 45, 46, 47, 48,
                ]),
            ],

            'condition_status' => [
                'required',
                Rule::in([
                    'Healthy',
                    'Caries',
                    'Filled',
                    'Root Canal',
                    'Crown',
                    'Implant',
                    'Missing',
                    'Extraction',
                    'Other',
                ]),
            ],

            'treatment_status' => [
                'nullable',
                Rule::in([
                    'Healthy',
                    'Requires Treatment',
                    'Treatment Planned',
                    'Treatment Completed',
                ]),
            ],

            'treatment' => [
                'nullable',
                Rule::in([
                    'Cleaning',
                    'Teeth Cleaning',
                    'Filling',
                    'Root Canal Treatment',
                    'Crown',
                    'Implant',
                    'Extraction',
                    'Scaling',
                    'Other',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);

        // Create or update the tooth record within this clinic and patient.
        $record = ToothRecord::updateOrCreate(
            [
                'clinic_id' => $clinicId,
                'patient_id' => $patient->id,
                'tooth_number' => $validated['tooth_number'],
            ],
            [
                'condition_status' => $validated['condition_status'],
                'treatment_status' => $validated['treatment_status'] ?? null,
                'treatment' => $validated['treatment'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Tooth record saved successfully.',
            'record' => $record,
        ]);
    }
}
