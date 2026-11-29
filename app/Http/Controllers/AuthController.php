<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\WelcomeUserNotification;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session(['last_login' => now()]);

            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('dashboard')
                    ->with('success', 'Selamat datang, Admin!');
            }

            return redirect()->route('home')
                ->with('success', 'Selamat datang, Pelanggan!');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:4', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'pelanggan',
        ]);

        $user->notify(new WelcomeUserNotification());

        return redirect()->route('login')
            ->with('status', 'Registrasi akun berhasil! Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'min:4', 'confirmed'],
        ], [
            'email.exists'       => 'Email tersebut tidak terdaftar di sistem.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min'       => 'Password baru minimal 4 karakter.',
        ]);

        $user = User::where('email', $validated['email'])->first();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')
            ->with('status', 'Password berhasil direset! Silakan masuk dengan password baru.');
    }
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
    ->with(['prompt' => 'select_account'])
    ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')
            ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
            ->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (! $user) {
                $user = User::create([
                    'name'     => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Pengguna Google',
                    'email'    => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(24)),
                    'role'     => 'pelanggan',
                ]);
            }

            Auth::login($user);

            if ($user->role === 'admin') {
                return redirect()->intended('/dashboard');
            }

            return redirect()->intended('/');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Gagal login menggunakan akun Google.');
        }
    }
}
