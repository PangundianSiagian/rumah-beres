<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // 1. TAMPILKAN FORM BOOKING
    public function create($technician_id)
    {
        $technician = User::findOrFail($technician_id);
        $categories = Category::all(); // Untuk dropdown kategori

        return view('customer.booking-form', compact('technician', 'categories'));
    }

    // 2. PROSES SIMPAN BOOKING
   public function store(Request $request)
    {
        $request->validate([
            'technician_id' => 'required',
            'item_name' => 'required',
            'category_id' => 'required',
            'problem_description' => 'required',
        ]);

        // Simpan ke Database
        $booking = Booking::create([
            'customer_id' => Auth::id(),
            'technician_id' => $request->technician_id,
            'category_id' => $request->category_id,
            'item_type' => $request->item_name,
            'item_name' => $request->item_name,
            
            'problem_description' => $request->problem_description,
            
            // TAMBAHAN: Kita isi kolom description dengan data yang sama biar database gak marah
            'description' => $request->problem_description, 
            
            'status' => 'pending',
            'booking_date' => now(),
        ]);

        return redirect()->route('orders.show', $booking->id);
    }
}