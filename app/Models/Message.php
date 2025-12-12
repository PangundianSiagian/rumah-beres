<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // ==========================================
    // 1. DAFTAR KOLOM YANG BOLEH DIISI
    // ==========================================
    protected $fillable = [
        'booking_id', // ID Booking tempat chat ini berada
        'sender_id',  // ID Pengirim (Bisa Customer, Bisa Teknisi)
        'message',    // Isi pesan teks
        'type',       // Jenis pesan: 'text', 'call', 'payment', dll
    ];

    // ==========================================
    // 2. RELASI (HUBUNGAN ANTAR TABEL)
    // ==========================================

    // Pesan ini milik Booking yang mana?
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Pesan ini dikirim oleh User siapa?
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}