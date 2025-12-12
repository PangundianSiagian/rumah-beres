<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan Detail Pesanan berdasarkan ID
    public function show($id)
    {
        // Cari booking milik user yang sedang login
        $order = Booking::with(['technician', 'customer'])->where('id', $id)->where('customer_id', Auth::id())->firstOrFail();

        return view('customer.order-detail', compact('order'));
    }
}