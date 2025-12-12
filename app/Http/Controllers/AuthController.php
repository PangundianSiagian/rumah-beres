<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ==========================================
    // 1. HALAMAN PILIHAN (LANDING)
    // ==========================================
    public function loginSelection() {
        return view('auth.selection', ['title' => 'Login', 'action' => 'login']);
    }
    public function registerSelection() {
        return view('auth.selection', ['title' => 'Create An Account', 'action' => 'register']);
    }

    // ==========================================
    // 2. REGISTER CUSTOMER
    // ==========================================
    public function registerCustomerView() {
        return view('auth.register-customer');
    }

    public function registerCustomerStore(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // BEDANYA DISINI: Tidak auto-login, tapi lempar ke halaman Login
        return redirect('/login')->with('success', 'Registrasi Berhasil! Silakan Login.');
    }

    // ==========================================
    // 3. REGISTER TECHNICIAN (STEP 1)
    // ==========================================
    public function registerTechnicianView() {
        return view('auth.register-technician');
    }

    public function registerTechnicianStore(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        session(['technician_temp' => $request->all()]);
        return redirect('/register/technician/verification');
    }

    // ==========================================
    // 4. VERIFIKASI TECHNICIAN (STEP 2)
    // ==========================================
    public function technicianVerificationView() {
        if (!session('technician_temp')) return redirect('/register/technician');
        return view('auth.verification-technician');
    }

    public function technicianVerificationStore(Request $request) {
        $step1Data = session('technician_temp');
        if (!$step1Data) return redirect('/register/technician');

        $request->validate([
            'specialization' => 'required',
            'ktp_image' => 'required|image|max:2048',
            'atm_image' => 'required|image|max:2048',
            'address'   => 'required|string',
        ]);

        // Upload File
        $request->file('ktp_image')->store('documents', 'public');
        $request->file('atm_image')->store('documents', 'public');
        if ($request->hasFile('cert_image')) {
            $request->file('cert_image')->store('documents', 'public');
        }

        User::create([
            'name' => $step1Data['name'],
            'email' => $step1Data['email'],
            'password' => Hash::make($step1Data['password']),
            'role' => 'technician',
            'address' => $request->address,
            'bio' => 'Menunggu Verifikasi Admin', 
            'category_id' => 1, // Default sementara
        ]);

        session()->forget('technician_temp');

        // BEDANYA DISINI: Lempar ke halaman Login
        return redirect('/login')->with('success', 'Pendaftaran Teknisi Berhasil! Silakan Login.');
    }

    // ==========================================
    // 5. LOGIN SYSTEM (BARU)
    // ==========================================
    public function loginView() {
        return view('auth.login');
    }

    public function loginStore(Request $request) {
        // Validasi
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect sesuai Role (Bisa diatur nanti dashboardnya beda)
            return redirect()->intended('/')->with('success', 'Selamat Datang Kembali!');
        }

        // Kalau Gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}