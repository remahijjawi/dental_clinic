<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    // Display doctors belonging to the current clinic
    public function index()
    {
        $doctors = Doctor::where('clinic_id', auth()->user()->clinic_id)
            ->with('user')
            ->latest()
            ->paginate(12);

        return view('doctors.index', compact('doctors'));
    }

    // Show create form
    public function create()
    {
        return view('doctors.create');
    }

    // Save new doctor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'specialty' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $clinicId = auth()->user()->clinic_id;

        $user = null;

        if (!empty($validated['email'])) {
            $user = User::where('clinic_id', $clinicId)
                ->where('email', $validated['email'])
                ->where('role', 'doctor')
                ->first();

            if ($user && Doctor::where('user_id', $user->id)->exists()) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'email' => 'This doctor already has a medical profile.',
                    ]);
            }
        }

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store("doctors/{$clinicId}", 'public');
        }

        $validated['clinic_id'] = $clinicId;
        $validated['user_id'] = $user?->id;

        Doctor::create($validated);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    // Show doctor profile
    public function show(Doctor $doctor)
    {
        $this->ensureClinicAccess($doctor);

        $doctor->load('user');

        return view('doctors.show', compact('doctor'));
    }

    // Show edit form
    public function edit(Doctor $doctor)
    {
        $this->ensureClinicAccess($doctor);

        $doctor->load('user');

        return view('doctors.edit', compact('doctor'));
    }

    // Update doctor
    public function update(Request $request, Doctor $doctor)
    {
        $this->ensureClinicAccess($doctor);

        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'specialty' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {

            if ($doctor->photo) {
                Storage::disk('public')->delete($doctor->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store("doctors/{$doctor->clinic_id}", 'public');
        }

        DB::transaction(function () use ($doctor, $validated) {

            $doctor->update($validated);

            // Keep the linked account name and email synchronized
            if ($doctor->user) {
                $doctor->user->name = $doctor->full_name;

                if (!empty($doctor->email)) {
                    $doctor->user->email = $doctor->email;
                }

                $doctor->user->save();
            }
        });

        return redirect()->route('doctors.show', $doctor->id)
            ->with('success', 'Doctor updated successfully.');
    }

    // Delete doctor profile
    public function destroy(Doctor $doctor)
    {
        $this->ensureClinicAccess($doctor);

        if ($doctor->photo) {
            Storage::disk('public')->delete($doctor->photo);
        }

        // Delete the medical profile only.
        // The employee login account is preserved.
        $doctor->delete();

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor profile deleted successfully.');
    }

    // Verify doctor belongs to logged-in clinic
    private function ensureClinicAccess(Doctor $doctor)
    {
        abort_unless(
            (int) $doctor->clinic_id === (int) auth()->user()->clinic_id,
            404
        );
    }
}
