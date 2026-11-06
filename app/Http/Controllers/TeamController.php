<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    // Display clinic employees
    public function index()
    {
        $team = User::where('clinic_id', auth()->user()->clinic_id)
            ->whereIn('role', ['doctor', 'secretary'])
            ->with('doctor')
            ->latest()
            ->get();

        return view('team.index', compact('team'));
    }

    // Add new employee
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:doctor,secretary',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($validated) {

            $clinicId = auth()->user()->clinic_id;

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
                'clinic_id' => $clinicId,
            ]);

            // Create a medical profile for doctors
            if ($user->role === 'doctor') {

                Doctor::create([
                    'user_id' => $user->id,
                    'clinic_id' => $clinicId,
                    'full_name' => $user->name,
                    'email' => $user->email,
                ]);
            }
        });

        return redirect()->route('team.index')
            ->with('success', 'Employee added successfully.');
    }

    // Show employee edit page
    public function edit(User $user)
    {
        $this->ensureEmployeeAccess($user);

        return view('team.edit', compact('user'));
    }

    // Update employee
    public function update(Request $request, User $user)
    {
        $this->ensureEmployeeAccess($user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => 'required|in:doctor,secretary',

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($validated, $user) {

            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            if ($user->role === 'doctor') {

                Doctor::updateOrCreate(
                    [
                        'user_id' => $user->id,
                    ],
                    [
                        'clinic_id' => $user->clinic_id,
                        'full_name' => $user->name,
                        'email' => $user->email,
                    ]
                );
            }
        });

        return redirect()->route('team.index')
            ->with('success', 'Employee updated successfully.');
    }

    // Activate or deactivate employee account
    public function toggleStatus(User $user)
    {
        $this->ensureEmployeeAccess($user);

        $user->is_active = !$user->is_active;
        $user->save();

        $message = $user->is_active
            ? 'Employee account activated successfully.'
            : 'Employee account deactivated successfully.';

        return redirect()->route('team.index')
            ->with('success', $message);
    }

    // Delete employee account and preserve medical profile
    public function destroy(User $user)
    {
        $this->ensureEmployeeAccess($user);

        DB::transaction(function () use ($user) {

            if ($user->role === 'doctor') {
                Doctor::where('user_id', $user->id)
                    ->update(['user_id' => null]);
            }

            $user->delete();
        });

        return redirect()->route('team.index')
            ->with('success', 'Employee deleted successfully.');
    }

    // Verify employee belongs to current clinic
    private function ensureEmployeeAccess(User $user)
    {
        abort_unless(
            (int) $user->clinic_id === (int) auth()->user()->clinic_id,
            404
        );

        abort_unless(
            in_array($user->role, ['doctor', 'secretary']),
            403
        );
    }
}
