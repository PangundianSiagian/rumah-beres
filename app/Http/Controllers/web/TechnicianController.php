<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function show($id)
    {
        // 1. Cari user dengan ID tersebut dan pastikan dia adalah teknisi
        $technician = User::where('id', $id)->where('role', 'technician')->firstOrFail();

        // 2. Tampilkan view profil
        return view('customer.technician-profile', compact('technician'));
    }
}   