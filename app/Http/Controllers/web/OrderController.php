<?php

namespace App\Http\Controllers; // Pastikan namespace sesuai lokasi file kamu

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Fungsi Menampilkan Detail Pesanan
    public function show($id)
    {
        $order = Booking::with(['technician', 'customer'])->where('id', $id)->where('customer_id', Auth::id())->firstOrFail();
        return view('customer.order-detail', compact('order'));
    }

    // ==========================================
    // TAMBAHKAN FUNGSI INI (YANG HILANG)
    // ==========================================
    public function track($id)
    {
        // 1. Ambil data order berdasarkan ID
        $order = Booking::with(['technician', 'customer'])->findOrFail($id);

        // 2. Tampilkan view tracking (peta)
        return view('customer.tracking', compact('order'));
    }
}