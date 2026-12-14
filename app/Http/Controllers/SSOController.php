<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Single sign-on from CPSU KonekTa.
 *
 * KonekTa opens:  /sso/konekta?email=...&timestamp=...&sso_token=...
 *
 *   timestamp = current Unix time (seconds)
 *   sso_token = hash_hmac('sha256', strtolower(email) . '|' . timestamp, KONEKTA_SSO_SECRET)
 *
 * Both apps must have the SAME KONEKTA_SSO_SECRET in their .env.
 * A link is accepted only if it was signed with that secret, is at most
 * 2 minutes old, and has not been used before.
 */
class SSOController extends Controller
{
    /** How long (seconds) a signed link stays valid. */
    private const MAX_AGE = 120;

    public function konektaLogin(Request $request)
    {
        $email     = Str::lower(trim((string) $request->query('email')));
        $timestamp = (string) $request->query('timestamp');
        $token     = Str::lower((string) $request->query('sso_token'));
        $secret    = (string) config('services.konekta.sso_secret');

        if ($secret === '') {
            Log::error('sso.konekta: KONEKTA_SSO_SECRET is not set');

            return $this->fail('Single sign-on is not available right now. Please sign in with your email and password.');
        }

        if ($email === '' || !ctype_digit($timestamp) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
            return $this->fail('Invalid sign-in link. Please open DocTrack again from KonekTa.');
        }

        // ✅ The link must be signed by KonekTa with the shared secret
        $expected = hash_hmac('sha256', $email . '|' . $timestamp, $secret);

        if (!hash_equals($expected, $token)) {
            Log::warning('sso.konekta: rejected invalid signature', ['email' => $email, 'ip' => $request->ip()]);

            return $this->fail('Invalid sign-in link. Please open DocTrack again from KonekTa.');
        }

        // ✅ Short-lived and single use (a copied link cannot be replayed)
        if (abs(time() - (int) $timestamp) > self::MAX_AGE
            || !Cache::add('sso-konekta:' . $token, true, now()->addSeconds(self::MAX_AGE * 2))) {
            return $this->fail('This sign-in link has expired. Please open DocTrack again from KonekTa.');
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            return $this->fail('Your email is not registered in DocTrack. Please contact the MIS Office.');
        }

        // Same rule as the LoginAuth middleware: an account without a role cannot use DocTrack
        if (!$user->role) {
            return $this->fail('Your DocTrack account is not activated yet. Please contact the MIS Office.');
        }

        // Replace any session that is already open in this browser
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        Log::info('sso.konekta: login', ['user_id' => $user->id, 'ip' => $request->ip()]);

        return redirect()->route('dashboard')
            ->with('success', 'Signed in through KonekTa. Welcome, ' . $user->fname . '!');
    }

    private function fail(string $message)
    {
        return redirect()->route('getLogin')->with('error', $message);
    }
}
