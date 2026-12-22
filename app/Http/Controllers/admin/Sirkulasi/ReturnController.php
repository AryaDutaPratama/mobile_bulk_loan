<?php

namespace App\Http\Controllers\Admin\Sirkulasi;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanRequest;
use App\Models\LoanItem;
use App\Models\ReturnModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        // Peminjaman aktif (on_loan) yang belum dikembalikan
        $search = $request->search;

        $loans = Loan::with([
            'loanRequest',
            'items'
        ])
            ->where('status', 'on_loan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    // 1. Pencarian normal ke kolom loan_id
                    $q->where('loan_id', 'like', "%{$search}%");

                    // 2. Pencarian Cerdas "LOAN-XXXX" (Menerjemahkan LOAN-0012 menjadi 12)
                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('loan_id', $numericId);
                    }

                    // 3. Pencarian Nama Peminjam & Instansi
                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            ->latest('loan_id') // Urutkan berdasarkan loan_id
            ->get();

        return view('backend.sirkulasi.returns.index', compact('loans', 'search'));
    }

    /* STEP 1 */
    public function step1(Loan $loan)
    {
        // Route Model Binding otomatis menggunakan 'loan_id' 
        // karena di Model Loan.php sudah diset $primaryKey = 'loan_id'

        // Pastikan memuat relasi yang dibutuhkan
        $loan->load(['loanRequest.user', 'items']);

        // Jika status bukan 'on_loan', kembalikan ke index
        if ($loan->status !== 'on_loan') {
            return redirect()->route('sirkulasi.returns.index')
                ->with('error', 'Peminjaman ini sudah selesai atau tidak aktif.');
        }

        return view('backend.sirkulasi.returns.step1', compact('loan'));
    }

    public function storeStep1(Request $request)
    {
        // Validasi harus merujuk ke kolom 'loan_id' di tabel 'loans'
        $request->validate([
            'loan_id' => 'required|exists:loans,loan_id'
        ]);

        session([
            'return.loan_id' => $request->loan_id
        ]);

        return redirect()->route('sirkulasi.returns.step2');
    }



    /* STEP 2 */
    public function step2(Request $request)
    {
        // Ambil ID loan dari query string atau session
        $loanId = $request->get('loan_id') ?? session('return.loan_id');

        // findOrFail otomatis menggunakan loan_id karena sudah diset di Model Loan
        $loan = Loan::with([
            'loanRequest.user',
            'items.book.category'
        ])->findOrFail($loanId);

        // Pastikan hanya loan yang berstatus 'on_loan' yang bisa diproses
        if ($loan->status !== 'on_loan') {
            return redirect()->route('sirkulasi.returns.index')
                ->with('error', 'Peminjaman ini sudah diproses pengembaliannya.');
        }

        return view('backend.sirkulasi.returns.step2', compact('loan'));
    }


    public function store(Request $request)
    {
        $loanId = $request->input('loan_id');
        $loan = Loan::with('items')->findOrFail($loanId);

        $returnsData = $request->input('returns', []);

        DB::transaction(function () use ($loan, $returnsData) {

            // 1. Loop setiap item buku yang dikembalikan
            foreach ($loan->items as $item) {
                $bookId = $item->book_id;

                // Ambil input jumlah kondisi dari form
                $qtyBaik = isset($returnsData[$bookId]['baik']) ? (int)$returnsData[$bookId]['baik'] : 0;
                $qtyRusak = isset($returnsData[$bookId]['rusak']) ? (int)$returnsData[$bookId]['rusak'] : 0;
                $qtyHilang = isset($returnsData[$bookId]['hilang']) ? (int)$returnsData[$bookId]['hilang'] : 0;

                $item->update([
                    'qty_baik'  => $qtyBaik,
                    'qty_rusak' => $qtyRusak,
                    'qty_hilang' => $qtyHilang,
                ]);

                // Update statistik di tabel Books menggunakan book_id
                $book = Book::findOrFail($bookId);

                // Kurangi jumlah_dipinjam sesuai total yang dipinjam awal
                $book->decrement('jumlah_dipinjam', $item->qty);

                // Jika buku hilang, kurangi jumlah_total buku di perpustakaan
                if ($qtyHilang > 0) {
                    $book->decrement('jumlah_total', $qtyHilang);
                }
            }

            // 2. Update status Loan menjadi 'returned'
            $loan->update([
                'status' => 'returned',
                'tanggal_kembali' => now()
            ]);
        });

        // Bersihkan session
        session()->forget('return.loan_id');

        return redirect()->route('sirkulasi.returns.history')
            ->with('success', 'Proses pengembalian buku berhasil diselesaikan dan stok telah diperbarui!');
    }

    public function history(Request $request)
    {
        $search = $request->search;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        // Gunakan guard yang tepat untuk mendapatkan admin
        $admin = auth('admin')->check() ? auth('admin')->user() : auth()->user();

        $loans = Loan::with(['loanRequest', 'items', 'admin'])
            ->where('status', 'returned')

            // 1. GEMBOK KEAMANAN: Pakai admin_id, bukan id
            ->when($admin && $admin->role !== 'super_admin', function ($query) use ($admin) {
                $query->where('admin_id', $admin->admin_id);
            })

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    // 2. Pencarian berdasarkan loan_id
                    $q->where('loan_id', 'like', "%{$search}%");

                    // 3. PENCARIAN CERDAS: admin_id di relasi admin
                    $q->orWhereHas('admin', function ($qAdmin) use ($search) {
                        $qAdmin->where('name', 'like', "%{$search}%");
                    });

                    // 4. Pencarian kode "LOAN-XXXX"
                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('loan_id', $numericId);
                    }

                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('updated_at', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('updated_at', $tahun);
            })
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        return view('backend.sirkulasi.returns.history', compact('loans', 'search', 'bulan', 'tahun'));
    }

    public function exportExcel(Request $request)
    {
        $search = $request->search;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        $admin = auth('admin')->check() ? auth('admin')->user() : auth()->user();

        // 1. Query menggunakan relasi dan filter admin_id yang baru
        $loans = Loan::with(['loanRequest', 'items.book', 'admin'])
            ->where('status', 'returned')

            // 2. GEMBOK KEAMANAN (Pakai admin_id)
            ->when($admin && $admin->role !== 'super_admin', function ($query) use ($admin) {
                $query->where('admin_id', $admin->admin_id);
            })

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // 3. PENCARIAN CERDAS (Menggunakan loan_id)
                    $q->where('loan_id', 'like', "%{$search}%");

                    $q->orWhereHas('admin', function ($qAdmin) use ($search) {
                        $qAdmin->where('name', 'like', "%{$search}%");
                    });

                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('loan_id', $numericId);
                    }

                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            ->when($bulan, fn($q) => $q->whereMonth('updated_at', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('updated_at', $tahun))
            ->orderBy('updated_at', 'desc')
            ->get();

        $fileName = 'Laporan_Pengembalian_Sirkulasi_' . date('Ymd_His') . '.csv';
        // tabel excel
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($loans) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

            $columns = ['No', 'ID Transaksi', 'Nama Peminjam', 'Instansi', 'Tanggal Pinjam', 'Tanggal Kembali', 'Admin Penyetuju', 'Total Buku', 'Rincian Buku'];
            fputcsv($file, $columns, ';');

            foreach ($loans as $index => $loan) {
                $rincianBuku = $loan->items->map(function ($item) {
                    return ($item->book->judul ?? 'Buku') . ' (' . $item->qty . ' buku)';
                })->implode(', ');

                $row = [
                    'No'              => $index + 1,
                    // Gunakan loan_id untuk format ID Transaksi
                    'ID Transaksi'    => 'LOAN-' . str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT),
                    'Nama Peminjam'   => $loan->loanRequest->nama_lengkap ?? '-',
                    'Instansi'        => $loan->loanRequest->nama_instansi ?: 'Individu / Pribadi',
                    'Tanggal Pinjam'  => \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('Y-m-d'),
                    'Tanggal Kembali' => \Carbon\Carbon::parse($loan->updated_at)->format('Y-m-d'),
                    'Admin Penyetuju' => $loan->admin ? $loan->admin->name : '-',
                    'Total Buku'      => $loan->items->sum('qty'),
                    'Rincian Buku'    => $rincianBuku,
                ];

                fputcsv($file, array_values($row), ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function cetakLaporan(Request $request)
    // Cetak seluruh laporan pengembalian buku dalam format PDF
    {
        $search = $request->search;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        $admin = auth('admin')->check() ? auth('admin')->user() : auth()->user();

        // 1. TAMBAH 'admin' di with()
        $loans = \App\Models\Loan::with(['loanRequest', 'items.book', 'admin'])
            ->where('status', 'returned')

            // 2. GEMBOK KEAMANAN (Pakai admin_id)
            ->when($admin && $admin->role !== 'super_admin', function ($query) use ($admin) {
                $query->where('admin_id', $admin->admin_id); // Gunakan admin_id
            })

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // 3. Pencarian menggunakan loan_id
                    $q->where('loan_id', 'like', "%{$search}%");

                    $q->orWhereHas('admin', function ($qAdmin) use ($search) {
                        $qAdmin->where('name', 'like', "%{$search}%");
                    });

                    if (stripos($search, 'LOAN-') !== false) {
                        $numericId = (int) str_ireplace('LOAN-', '', $search);
                        $q->orWhere('loan_id', $numericId); // Gunakan loan_id
                    }

                    $q->orWhereHas('loanRequest', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nama_instansi', 'like', "%{$search}%");
                    });
                });
            })
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('updated_at', $bulan);
            })
            ->when($tahun, function ($query) use ($tahun) {
                $query->whereYear('updated_at', $tahun);
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('backend.sirkulasi.returns.cetak-laporan', compact('loans', 'bulan', 'tahun'));
    }

    public function cetakPdfPenolakan(Request $request)
    {
        $query = LoanRequest::where('status', 'rejected');

        // Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nama_instansi', 'like', "%{$search}%")
                    ->orWhere('loan_request_id', 'like', "%{$search}%");
            });
        }

        // Filter Bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('updated_at', $request->bulan);
        }

        // Filter Tahun
        if ($request->filled('tahun')) {
            $query->whereYear('updated_at', $request->tahun);
        }

        // Ambil semua data tanpa paginasi untuk kebutuhan cetak laporan
        $rejectedRequests = $query->orderBy('updated_at', 'desc')->get();

        // Load view PDF (Asumsi menggunakan barryvdh/laravel-dompdf)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('backend.sirkulasi.returns.pdf_penolakan', compact('rejectedRequests'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Riwayat_Penolakan.pdf');
    }

    public function show(Loan $loan)
    {
        abort_if($loan->status !== 'returned', 404);

        $loan->load([
            'loanRequest',
            'items.book'
        ]);

        return view('backend.sirkulasi.returns.show', compact('loan'));
    }

    public function cetakDetail(Loan $loan)
    {
        //Cetak bukti peminjaman aktif
        // Load relasi yang dibutuhkan untuk kertas cetak
        // Pastikan relasi 'categories' di LoanRequest menggunakan 
        // belongsToMany dengan foreign key yang sesuai (loan_request_id, category_id)
        $loan->load([
            'loanRequest.user',
            'loanRequest.categories',
            'items.book.category'
        ]);

        return view('backend.sirkulasi.returns.cetak', compact('loan'));
    }

    /**
     * Cetak bukti pengembalian (Bukti Serah Terima)
     */
    public function cetakBukti(Loan $loan)
    {
        // cetak bukti serah terima hanya untuk peminjaman yang sudah dikembalikan
        // cetak riwayat per transaksi atau detail
        if ($loan->status !== 'returned') {
            return redirect()->route('sirkulasi.returns.index')
                ->with('error', 'Peminjaman ini belum dikembalikan, tidak dapat mencetak bukti.');
        }
        $loan->load([
            'loanRequest',
            'items.book.category'
        ]);

        return view('backend.sirkulasi.returns.cetak-bukti', compact('loan'));
    }
}
