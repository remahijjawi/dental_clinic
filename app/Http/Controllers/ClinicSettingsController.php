<?php
namespace App\Http\Controllers;

use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ClinicSettingsController extends Controller
{
    // Display clinic settings
    public function edit()
    {
        $clinic = Clinic::findOrFail(auth()->user()->clinic_id);

        return view('clinic-settings.edit', compact('clinic'));
    }

    // Update clinic settings
    public function update(Request $request)
    {
        $clinic = Clinic::findOrFail(auth()->user()->clinic_id);

        $validated = $request->validate([

            // General Clinic Information
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('clinics', 'email')->ignore($clinic->id),
            ],

            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Appointment Settings
            'opening_time' => [
                'required',
                'date_format:H:i',
            ],

            'closing_time' => [
                'required',
                'date_format:H:i',
                'after:opening_time',
            ],

            'appointment_duration' => [
                'required',
                'integer',
                Rule::in([15, 30, 45, 60]),
            ],

            'working_days' => [
                'required',
                'array',
                'min:1',
            ],

            'working_days.*' => [
                'required',
                'integer',
                Rule::in([1, 2, 3, 4, 5, 6, 7]),
            ],

            'break_start' => [
                'nullable',
                'required_with:break_end',
                'date_format:H:i',
                'after:opening_time',
                'before:closing_time',
            ],

            'break_end' => [
                'nullable',
                'required_with:break_start',
                'date_format:H:i',
                'after:break_start',
                'before:closing_time',
            ],

        ]);

        // Upload clinic logo
        if ($request->hasFile('logo')) {

            if (
                $clinic->logo &&
                Storage::disk('public')->exists($clinic->logo)
            ) {
                Storage::disk('public')->delete($clinic->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('clinic-logos', 'public');
        }

        // Update clinic information
        $clinic->update([

            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,

            'logo' => $validated['logo'] ?? $clinic->logo,

            // Appointment Settings
            'opening_time' => $validated['opening_time'],
            'closing_time' => $validated['closing_time'],

            'appointment_duration' => $validated['appointment_duration'],

            'working_days' => $validated['working_days'],

            'break_start' => $validated['break_start'] ?? null,
            'break_end' => $validated['break_end'] ?? null,

        ]);

        return redirect()
            ->route('clinic-settings.edit')
            ->with('success', 'Clinic settings updated successfully.');
    }
}
