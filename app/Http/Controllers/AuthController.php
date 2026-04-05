<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use RuntimeException;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('all.login', [
            'setting' => Setting::first(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        $credentials = [
            'username' => $payload['username'],
            'password' => $payload['password'],
        ];

        $user = User::where('username', $credentials['username'])->first();
        if ($user) {
            $this->normalizeCorruptedBcryptHash($user);
        }

        try {
            $authenticated = Auth::attempt($credentials, $request->boolean('remember'));
        } catch (RuntimeException) {
            $authenticated = false;
        }

        if (! $authenticated) {
            return back()->withInput()->withErrors([
                'username' => 'Username atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        $loggedInUser = Auth::user();
        if ($loggedInUser && Schema::hasTable('activity_logs')) {
            ActivityLog::create([
                'user_id' => $loggedInUser->id,
                'name' => $loggedInUser->name,
                'ip_address' => $request->ip(),
                'latitude' => $payload['latitude'] ?? null,
                'longitude' => $payload['longitude'] ?? null,
                'logged_in_at' => now(),
            ]);
        }

        if ($loggedInUser) {
            ActivityLogger::log('auth.login', [
                'action_label' => 'Login',
                'module' => 'auth',
                'target_type' => 'user',
                'target_id' => $loggedInUser->id,
                'target_label' => $loggedInUser->username,
                'description' => "{$loggedInUser->name} login ke sistem.",
                'metadata' => [
                    'latitude' => $payload['latitude'] ?? null,
                    'longitude' => $payload['longitude'] ?? null,
                ],
            ], $request, $loggedInUser);
        }

        return redirect()->route('home')->with('success', 'Login berhasil.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $currentUser = auth()->user();
        if ($currentUser) {
            ActivityLogger::log('auth.logout', [
                'action_label' => 'Logout',
                'module' => 'auth',
                'target_type' => 'user',
                'target_id' => $currentUser->id,
                'target_label' => $currentUser->username,
                'description' => "{$currentUser->name} logout dari sistem.",
            ], $request, $currentUser);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }

    private function normalizeCorruptedBcryptHash(User $user): void
    {
        $password = (string) $user->password;

        if ($password === '') {
            return;
        }

        // Some imports may store escaped or concatenated bcrypt hashes.
        $normalized = str_replace('\\$', '$', $password);
        preg_match_all('/\$2y\$\d{2}\$[\.\/A-Za-z0-9]{53}/', $normalized, $matches);

        if (empty($matches[0])) {
            return;
        }

        $candidate = end($matches[0]);
        if ($candidate !== false && $candidate !== $password) {
            $user->forceFill(['password' => $candidate])->save();
        }
    }
}
