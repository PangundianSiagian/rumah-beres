<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image'];

    // ==========================================
    // TAMBAHKAN INI (JEMBATAN KE TEKNISI)
    // ==========================================
    public function technicians()
    {
        // Satu Kategori bisa punya BANYAK Teknisi (User)
        return $this->hasMany(User::class);
    }
}