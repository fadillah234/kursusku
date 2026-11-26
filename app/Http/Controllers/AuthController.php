<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // HALAMAN LOGIN
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var(
            $request->login,
            FILTER_VALIDATE_EMAIL
        ) ? 'email' : 'username';

        $credentials = [
            $loginField => $request->login,
            'password' => $request->password,
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(
                route('dashboard')
            )->with(
                'success',
                'Berhasil login! Selamat datang, ' . Auth::user()->name
            );
        }

        return back()
            ->withErrors([
                'login' => 'Username/Email atau password salah.',
            ])
            ->onlyInput('login');
    }

    // DASHBOARD
    public function dashboard()
    {
        $user = Auth::user();

        $stats = [
            'total_courses' => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'closed_courses' => Course::where('status', 'closed')->count(),
            'draft_courses' => Course::where('status', 'draft')->count(),
        ];

        return view('dashboard', compact('user', 'stats'));
    }

    // PROFIL SAYA
    public function profile()
    {
        $user = Auth::user();

        return view('profile', compact('user'));
    }

    // HALAMAN LUPA PASSWORD
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // PROSES LUPA PASSWORD
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar di database.',
        ]);

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $request->email,
        ])->with(
            'status',
            'Silakan masukkan password baru Anda.'
        );
    }

    // HALAMAN RESET PASSWORD
    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // PROSES RESET PASSWORD
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (
            !$record ||
            !Hash::check($request->token, $record->token)
        ) {
            return back()->withErrors([
                'email' => 'Token reset password tidak valid.',
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Pengguna tidak ditemukan.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->remember_token = Str::random(60);
        $user->save();

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah! Silakan login kembali.');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Anda berhasil logout.');
    }
}
