<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    // 1. TAMPILKAN HALAMAN INPUT EMAIL
    public function showEmailForm()
    {
        return view('auth.forgot-password-email');
    }

    // PROSES KIRIM KODE KE EMAIL
    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Generate Kode 6 Angka Acak
        $code = rand(100000, 999999);

        // Simpan kode ke database user tersebut
        $user = User::where('email', $request->email)->first();
        $user->verification_code = $code;
        $user->save();

        // --- KIRIM EMAIL (Simulasi Log Dulu biar gampang tes) ---
        // Kalau settingan SMTP email kamu belum siap, kodenya akan muncul di file: storage/logs/laravel.log
        Log::info("Kode Reset Password untuk {$request->email} adalah: $code");

        // Simpan email di session biar gak perlu ketik ulang di halaman berikutnya
        session(['reset_email' => $request->email]);

        // Coba kirim email beneran (akan error kalau .env MAIL belum disetting, tapi gpp program jalan terus)
        try {
            Mail::raw("Kode verifikasi Anda adalah: $code", function ($message) use ($request) {
                $message->to($request->email)->subject('Kode Reset Password Rumah Beres');
            });
        } catch (\Exception $e) {
            // Abaikan error email, lanjut saja (karena kode ada di Log)
        }

        return redirect()->route('password.verify')->with('success', 'Kode verifikasi telah dikirim ke email!');
    }

    // 2. TAMPILKAN HALAMAN INPUT KODE
    public function showCodeForm()
    {
        // Pastikan ada email di session, kalau gak ada, balik ke awal
        if (!session('reset_email')) return redirect()->route('password.request');
        
        return view('auth.forgot-password-code');
    }

    // PROSES CEK KODE
    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required']);
        $email = session('reset_email');

        $user = User::where('email', $email)->where('verification_code', $request->code)->first();

        if (!$user) {
            return back()->withErrors(['code' => 'Kode verifikasi salah atau tidak cocok.']);
        }

        // Kode Benar! Kasih izin buat ganti password
        session(['allow_reset_password' => true]);
        
        return redirect()->route('password.reset');
    }

    // 3. TAMPILKAN HALAMAN GANTI PASSWORD
    public function showResetForm()
    {
        if (!session('allow_reset_password')) return redirect()->route('password.request');
        return view('auth.forgot-password-reset');
    }

    // PROSES SIMPAN PASSWORD BARU
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $email = session('reset_email');
        $user = User::where('email', $email)->first();

        // Update Password
        $user->password = Hash::make($request->password);
        $user->verification_code = null; // Hapus kodenya biar gak bisa dipake lagi
        $user->save();

        // Bersihkan Session
        session()->forget(['reset_email', 'allow_reset_password']);

        return redirect('/login')->with('success', 'Password berhasil diubah! Silakan login.');
    }
}