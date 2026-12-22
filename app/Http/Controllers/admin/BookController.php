<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BookImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // 1. Sesuaikan Join ke 'categories.category_id'
        $query = Book::select('books.*')
            ->leftJoin('categories', 'books.category_id', '=', 'categories.category_id')
            ->with('category');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('books.judul', 'like', '%' . $request->search . '%')
                    ->orWhere('books.penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category_id) {
            $query->where('books.category_id', $request->category_id);
        }

        $query->orderBy('categories.nama', 'asc')
            ->orderBy('books.judul', 'asc');

        $books = $query->paginate(10);
        $categories = Category::all();

        return view('backend.books.index', compact('books', 'categories'));
    }

    public function search(Request $request)
    {
        // 2. Sesuaikan Join ke 'categories.category_id'
        $query = Book::select('books.*')
            ->leftJoin('categories', 'books.category_id', '=', 'categories.category_id')
            ->with('category');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('books.judul', 'like', "%{$request->search}%")
                    ->orWhere('books.penulis', 'like', "%{$request->search}%")
                    ->orWhere('categories.nama', 'like', "%{$request->search}%");
            });
        }

        if ($request->category_id) {
            $query->where('books.category_id', $request->category_id);
        }

        $query->orderBy('categories.nama', 'asc')
            ->orderBy('books.judul', 'asc');

        $books = $query->paginate(10);

        return view('backend.books.partials.table', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('backend.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 3. Validasi category_id ke tabel categories kolom category_id
        $request->validate([
            'judul' => 'required|string|max:90',
            'penulis' => 'required|string|max:60',
            'category_id' => 'required|exists:categories,category_id',
            'jumlah_total' => 'required|integer|min:1',
        ]);

        $isDuplicate = Book::where('judul', $request->judul)
            ->where('penulis', $request->penulis)
            ->exists();

        if ($isDuplicate) {
            return back()->withInput()->withErrors([
                'judul' => 'Gagal! Buku dengan Judul "' . $request->judul . '" oleh Penulis "' . $request->penulis . '" sudah terdaftar.'
            ]);
        }

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'category_id' => $request->category_id,
            'jumlah_total' => $request->jumlah_total,
            'jumlah_dipinjam' => 0,
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $book)
    {
        return view('backend.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('backend.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        // 4. Validasi ke category_id
        $request->validate([
            'judul' => 'required|string|max:90',
            'penulis' => 'required|string|max:30',
            'category_id' => 'required|exists:categories,category_id',
            'jumlah_total' => 'required|integer|min:1',
        ]);

        // 5. Cek duplikat menggunakan book_id (Primary Key baru)
        $isDuplicate = Book::where('judul', $request->judul)
            ->where('penulis', $request->penulis)
            ->where('book_id', '!=', $book->book_id)
            ->exists();

        if ($isDuplicate) {
            return back()->withInput()->withErrors([
                'judul' => 'Gagal Edit! Kombinasi Judul "' . $request->judul . '" dan Penulis "' . $request->penulis . '" sudah digunakan oleh buku lain.'
            ]);
        }

        $book->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'category_id' => $request->category_id,
            'jumlah_total' => $request->jumlah_total,
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240', // Maks 10MB
        ], [
            'file_excel.required' => 'Pilih file Excel terlebih dahulu.',
            'file_excel.mimes'    => 'Format file harus berupa .xlsx, .xls, atau .csv.',
        ]);

        try {
            Excel::import(new BookImport, $request->file('file_excel'));

            return redirect()->back()->with('success', 'Data buku berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Template_Import_Data_Buku.csv"',
        ];

        // Sesuaikan header ini dengan kolom di model Book kamu
        $columns = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'category_id', 'stok'];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            // Contoh baris (opsional, agar pengguna tahu formatnya)
            fputcsv($file, ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', '2005', '1', '10']);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
