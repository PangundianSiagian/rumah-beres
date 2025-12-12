<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show($booking_id)
    {
        // Ambil data booking dan chat history-nya
        $booking = Booking::with(['technician', 'customer'])->findOrFail($booking_id);

        // Ambil pesan urut dari yang terlama ke terbaru
        $messages = Message::where('booking_id', $booking_id)->orderBy('created_at', 'asc')->get();

        return view('customer.chat', compact('booking', 'messages'));
    }

    public function store(Request $request, $booking_id)
    {
        // Simpan Pesan Baru
        Message::create([
            'booking_id' => $booking_id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'type' => 'text'
        ]);

        return back(); // Refresh halaman
    }

    public function videoCall($booking_id)
    {
        // Ambil data booking untuk menampilkan info teknisi
        $booking = Booking::with(['technician', 'customer'])->findOrFail($booking_id);
        
        return view('customer.video-call', compact('booking'));
    }
}