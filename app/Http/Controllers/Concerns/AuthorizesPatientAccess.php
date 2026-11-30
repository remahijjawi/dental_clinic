<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Patient;

trait AuthorizesPatientAccess
{
    /**
     * Patient must belong to the user's clinic; doctors only see
     * patients they have appointments with.
     */
    protected function authorizePatient(Patient $patient): void
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;

        abort_unless(
            $clinicId && (int) $patient->clinic_id === (int) $clinicId,
            404
        );

        if ($user->role === 'doctor') {
            $doctorId = $user->doctor?->id;

            abort_unless(
                $doctorId && $patient->appointments()
                    ->where('clinic_id', $clinicId)
                    ->where('doctor_id', $doctorId)
                    ->exists(),
                403,
                'You are not authorized to access this patient.'
            );
        }
    }
}
