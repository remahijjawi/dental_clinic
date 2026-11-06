<?php
namespace App\Http\Controllers;

use App\Models\Patient;

class DentalStudioController extends Controller
{
    /**
     * Display the patient's Dental Studio.
     */
    public function index(Patient $patient)
    {
        $user = auth()->user();
        $clinicId = $user->clinic_id;

        // Verify that the patient belongs to the authenticated clinic.
        abort_unless(
            $clinicId && (int) $patient->clinic_id === (int) $clinicId,
            404
        );

        // Doctors can only access patients assigned to their appointments.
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

        // Load only this patient's tooth records from the same clinic.
        $records = $patient->toothRecords()
            ->where('clinic_id', $clinicId)
            ->get()
            ->keyBy('tooth_number');

        return view('dental-studio.index', compact(
            'patient',
            'records'
        ));
    }
}
