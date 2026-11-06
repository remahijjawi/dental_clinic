<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Models\User;
use App\Models\Clinic;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        $selectedClinic = null;

        $clinicId = $request->cookie('preferred_clinic_id');

        if ($clinicId) {
            $selectedClinic = Clinic::where('is_active', true)
                ->find($clinicId);
        }

        return view('auth.login', compact('selectedClinic'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !$user->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'The email or password is incorrect, or the account is inactive.',
                ]);
        }

        $clinic = Clinic::where('is_active', true)
            ->find($user->clinic_id);

        if (!$clinic) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Your clinic is unavailable. Please contact the clinic owner.',
                ]);
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'The email or password is incorrect.',
                ]);
        }

        $authenticatedUser = Auth::user();

        if (
            !$authenticatedUser->is_active ||
            (int) $authenticatedUser->clinic_id !== (int) $clinic->id
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'You cannot access this clinic.',
                ]);
        }

        $request->session()->regenerate();

        Cookie::queue(cookie(
            'preferred_clinic_id',
            (string) $clinic->id,
            60 * 24 * 365,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax'
        ));

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
