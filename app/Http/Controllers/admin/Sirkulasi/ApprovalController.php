<?php

namespace App\Http\Controllers\Admin\Sirkulasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\LoanRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        // Hanya ambil pengajuan yang berstatus 'pending' dan memiliki dokumen surat pengajuan
        $requests = LoanRequest::with(['user', 'categories'])
            ->where('status', 'pending')
            ->whereNotNull('surat_pengajuan')
            ->latest()
            ->get();

        return view('backend.sirkulasi.approvals.index', compact('requests'));
    }

    public function step1($id)
    {
        $loan = LoanRequest::with(['categories', 'user'])
            ->findOrFail($id);

        return view('backend.sirkulasi.approvals.step1', compact('loan'));
    }

    public function step2(Request $request, $id)
    {
        //jika status permohonan bukan pending, redirect ke halaman index dengan pesan error
        $loan = LoanRequest::with('categories')->findOrFail($id);

        if ($loan->status !== 'pending') {
            return redirect()->route('sirkulasi.approvals.index')
                ->with('error', 'Status permohonan tidak valid');
        }

        $query = Book::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        // Hanya menampilkan buku yang memiliki jumlah tersedia lebih dari 0
        $query->whereRaw('(jumlah_total - jumlah_dipinjam) > 0');
        $books = $query->paginate(20);
        $categories = Category::all();

        $selectedBooks = session('approval_books_' . $id, []);

        return view('backend.sirkulasi.approvals.step2', compact('books', 'categories', 'id', 'loan'));
    }

    public function storeStep2(Request $request, $id)
    {
        $loan = LoanRequest::findOrFail($id);
        $booksWithQty = collect($request->books ?? [])->filter(fn($qty) => $qty > 0);

        if ($booksWithQty->isEmpty()) {
            return back()->with('error', 'Pilih minimal 1 buku');
        }

        // Hitung total kuantitas buku yang diinput admin
        $totalSelectedQty = $booksWithQty->sum();

        // VALIDASI: Total tidak boleh melebihi kuota pengajuan
        if ($totalSelectedQty > $loan->jumlah_buku) {
            return back()->with('error', "Total buku yang dipilih ($totalSelectedQty) melebihi batas pengajuan ({$loan->jumlah_buku} buku).");
        }

        // Simpan data buku yang dipilih ke session
        session(['approval_books_' . $id => $booksWithQty->toArray()]);
        return redirect()->route('sirkulasi.approvals.step3', $id);
    }

    public function step3($id)
    {
        $loan = LoanRequest::with(['user', 'categories'])->findOrFail($id);
        $booksWithQty = session('approval_books_' . $id);

        if (!$booksWithQty) return redirect()->route('sirkulasi.approvals.step2', $id);
        // Ambil data buku berdasarkan ID yang disimpan di session
        $books = Book::with('category')
            ->whereIn('book_id', array_keys($booksWithQty))
            ->get();

        return view('backend.sirkulasi.approvals.step3', compact('loan', 'books', 'booksWithQty', 'id'));
    }

    public function reject(Request $request, $id)
    {
        // Validasi agar admin wajib mengisi alasan
        $request->validate([
            'alasan_penolakan' => 'required|string'
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.'
        ]);

        // Update status permohonan menjadi ditolak dan simpan alasan penolakan
        $loanRequest = LoanRequest::findOrFail($id);

        $loanRequest->update([
            'status' => 'rejected',
            'alasan_penolakan' => $request->alasan_penolakan
        ]);

        return redirect()->route('sirkulasi.approvals.index')->with('success', 'Permohonan berhasil ditolak.');
    }

    public function store(Request $request, $id)
    {
        $request->validate(['bast_file' => 'required|file|mimes:pdf,jpg,jpeg,png']);
        $bookIds = session('approval_books_' . $id, []);

        if (empty($bookIds)) return back()->with('error', 'Data buku tidak ditemukan');

        DB::transaction(function () use ($request, $bookIds, $id) {
            // Simpan file BAST
            $path = $request->file('bast_file')->store('bast', 'public');
            $loanRequest = LoanRequest::findOrFail($id);

            $adminId = auth('admin')->id();

            $loan = Loan::create([
                'loan_request_id' => $loanRequest->loan_request_id,
                'tanggal_pinjam' => $loanRequest->tanggal_pinjam ?? now(),
                'tanggal_jatuh_tempo' => Carbon::parse($loanRequest->tanggal_pinjam)->addDays($loanRequest->durasi_peminjaman ?? 7),
                'status' => 'on_loan',
                'bast_admin' => $path,
                'admin_id' => $adminId
            ]);

            foreach ($bookIds as $bookId => $qty) {
                LoanItem::create([
                    'loan_id' => $loan->loan_id,
                    'book_id' => $bookId,
                    'qty' => $qty
                ]);
                Book::where('book_id', $bookId)->increment('jumlah_dipinjam', $qty);
            }

            $loanRequest->update([
                'status' => 'approved',
                'current_step' => 3,
                'approved_at' => now()
            ]);
        });

        session()->forget(['approval_books_' . $id]);
        return redirect()->route('sirkulasi.approvals.index')->with('success', 'Peminjaman aktif');
    }

    public function storeQuickBook(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:60',
            'category_id' => 'required|exists:categories,category_id'
        ]);

        $book = Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'category_id' => $request->category_id,
            'jumlah_total' => $request->jumlah_total,
            'jumlah_dipinjam' => 0,
        ]);

        // Load relasi kategori agar objek category tersedia di JSON
        $book->load('category');

        return response()->json(['success' => true, 'book' => $book]);
    }
}
