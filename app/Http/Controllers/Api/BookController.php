<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan semua daftar buku beserta kategorinya
    public function index()
    {
        // Mengambil buku dengan relasi kategori
        $books = Book::with('category')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengambil data buku',
            'data' => $books
        ], 200);
    }

    // Menampilkan detail satu buku
    public function show($id)
    {
        $book = Book::with('category')->find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Buku tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail buku ditemukan',
            'data' => $book
        ], 200);
    }
}
