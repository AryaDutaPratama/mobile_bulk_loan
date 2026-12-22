<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Mengambil semua daftar kategori untuk ditampilkan di Android
    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Berhasil mengambil data kategori',
            'data'    => $categories
        ], 200);
    }
}