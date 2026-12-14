<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
 
class SSOController extends Controller
{
    public function cpsuOneLogin(Request $request)
    {
        $email = Str::lower((string) $request->query('email'));
        $token = (string) $request->query('sso_token');
        $timestamp = (string) $request->query('timestamp');
        $secret = (string) config('services.cpsu_one.secret');
 
        // Validate parameters exist
        if ($email === '' || strlen($token) !== 64 || ! ctype_digit($timestamp) || $secret === '') {
            return redirect()->route('getLogin')
                ->with('error', 'Invalid SSO request. Missing parameters.');
        }
 
        // Verify the token was signed by CPSU ONE with DocTrack's secret
        if (! hash_equals(hash_hmac('sha256', $email.'|'.$timestamp, $secret), $token)) {
            Log::warning('cpsu-one-sso.rejected', ['ip' => $request->ip()]);
 
            return redirect()->route('getLogin')
                ->with('error', 'Invalid SSO token.');
        }
 
        // Token is valid for 60 seconds and can be used only once
        if (abs(time() - (int) $timestamp) > 60 || ! Cache::add('cpsu-one-sso:'.$token, true, now()->addMinutes(2))) {
            return redirect()->route('getLogin')
                ->with('error', 'SSO link expired. Please open DocTrack again from CPSU ONE.');
        }
 
        // Find user by email
        $user = User::where('email', $email)->first();
 
        if (! $user) {
            return redirect()->route('getLogin')
                ->with('error', 'Your email is not registered in DocTrack. Contact MIS Office.');
        }
 
        // Login the user
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
 
        // Redirect based on role
        return redirect()->route($user->role === 'Administrator' ? 'dashboard' : 'home')
            ->with('success', 'Logged in via CPSU ONE SSO!');
    }
}