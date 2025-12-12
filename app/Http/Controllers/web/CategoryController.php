<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        // 1. Ambil semua kategori dari Database
        $categories = Category::all();

        // 2. Tampilkan ke view khusus customer (bukan view tabel admin yang lama)
        return view('customer.categories', compact('categories'));
    }
    
    public function show($slug)
    {
        // 1. Cari Kategori berdasarkan Slug (misal: 'cooling-air-treatment')
        $category = Category::where('slug', $slug)->firstOrFail();

        // 2. Ambil User yang role-nya 'technician' dan punya category_id yang sama
        // Pastikan di Model Category sudah ada relasi: public function technicians() { return $this->hasMany(User::class); }
        $technicians = $category->technicians()->where('role', 'technician')->get();

        return view('customer.category-details', compact('category', 'technicians'));
    }
}