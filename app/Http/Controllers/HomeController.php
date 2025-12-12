<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking; // <--- Jangan lupa panggil Model Booking

class HomeController extends Controller
{
    public function index()
    {
        // 1. Cek Login
        if (Auth::check()) {
            $user = Auth::user();

            // 2. Jika Customer -> Ke Dashboard Customer
            if ($user->role == 'user') {
                return view('customer.dashboard');
            }
            
            // 3. Jika Teknisi -> Ambil Data Pesanan & Ke Dashboard Teknisi
            if ($user->role == 'technician') {
                // Cari booking yang ditugaskan ke teknisi ini dan statusnya belum selesai
                $myOrders = Booking::where('technician_id', $user->id)
                                   ->whereIn('status', ['pending', 'process', 'accepted']) 
                                   ->orderBy('created_at', 'desc')
                                   ->get();

                return view('technician.dashboard', compact('myOrders'));
            }
        }

        // 4. Tamu -> Landing Page
        return view('landing');
    }
}