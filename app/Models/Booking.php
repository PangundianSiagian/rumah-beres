<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // INI YANG HARUS DITAMBAHKAN
    protected $fillable = [
        'customer_id',
        'technician_id',
        'category_id',
        'item_type',
        'item_name',
        'problem_description',
        'status',
        'booking_date',
        'problem_description',
        'description'
    
    ];

    // Relasi ke User (Customer)
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Relasi ke User (Teknisi)
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // Relasi ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}