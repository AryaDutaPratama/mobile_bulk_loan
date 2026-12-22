<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LoanRequestController extends Controller
{
    // Melihat riwayat pengajuan milik user yang sedang login
    public function index()
    {
        try {
            $loans = LoanRequest::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($loan) {
                    return [
                        'loan_request_id'   => $loan->loan_request_id,
                        'nama_lengkap'      => $loan->nama_lengkap,
                        'tanggal_pinjam'    => $loan->tanggal_pinjam ?? 'Belum ditentukan',
                        'jumlah_buku'       => $loan->jumlah_buku ?? 0,
                        'durasi_peminjaman' => $loan->durasi_peminjaman ?? 0,

                        // Kirim status yang murni dari database ('draft', 'pending', dll)
                        'status'            => $loan->status
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data'   => $loans
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    // Mengirim pengajuan pinjaman baru dari Android
    public function store(Request $request)
    {
        // Cek apakah ada file lama yang tersimpan dari draft
        $existingFile = $request->input('existing_file');

        // Jika sudah ada file lama, validasi surat_pengajuan menjadi opsional (nullable)
        $request->validate([
            'surat_pengajuan' => ($existingFile && $existingFile != "null" && $existingFile != "")
                ? 'nullable|mimes:pdf|max:2048'
                : 'required|mimes:pdf|max:2048',
        ], [
            'surat_pengajuan.required' => 'Dokumen surat pengajuan wajib diunggah.',
            'surat_pengajuan.mimes'    => 'Dokumen harus berupa file PDF.',
            'surat_pengajuan.max'      => 'Ukuran file tidak boleh melebihi 2MB.',
        ]);

        $draftId = $request->input('draft_id');

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $draftId, $existingFile) {
            $loan = $draftId
                ? \App\Models\LoanRequest::where('user_id', \Illuminate\Support\Facades\Auth::id())->findOrFail($draftId)
                : new \App\Models\LoanRequest();

            // Tentukan path file awal (menggunakan file lama)
            $filePath = $existingFile;

            // Jika user mengunggah file PDF yang BARU saat mengedit, ganti file lama
            if ($request->hasFile('surat_pengajuan')) {
                if ($loan->surat_pengajuan && \Illuminate\Support\Facades\Storage::disk('public')->exists($loan->surat_pengajuan)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($loan->surat_pengajuan);
                }
                $filePath = $request->file('surat_pengajuan')->store('surat_pengajuan', 'public');
            }

            $loan->fill([
                'user_id'          => \Illuminate\Support\Facades\Auth::id(),
                'nama_lengkap'     => $request->input('nama_lengkap'),
                'email_peminjam'   => $request->input('email_peminjam'),
                'no_identitas'     => $request->input('no_identitas'),
                'no_hp'            => $request->input('no_hp'),
                'jabatan_peminjam' => $request->input('jabatan_peminjam'),
                'nama_instansi'    => $request->input('nama_instansi'),
                'jenis_instansi'   => $request->input('jenis_instansi'),
                'alamat_instansi'  => $request->input('alamat_instansi'),
                'email_instansi'   => $request->input('email_instansi'),
                'telepon_instansi' => $request->input('telepon_instansi'),
                'tanggal_pinjam'   => $request->input('tanggal_pinjam'),
                'durasi_peminjaman' => (int) $request->input('durasi_peminjaman'),
                'jumlah_buku'      => (int) $request->input('jumlah_buku'),
                'surat_pengajuan'  => $filePath,
                'status'           => 'pending', // Status berubah menjadi pending (resmi diajukan)
                'current_step'     => 3,
            ]);

            $loan->save();

            if ($request->has('categories')) {
                $loan->categories()->sync($request->input('categories'));
            }
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan berhasil dikirim.'
        ], 200);
    }

    public function storeDraft(Request $request)
    {
        // Karena ini API, kita pastikan merespons dalam bentuk JSON
        try {
            $namaLengkap    = $request->input('nama_lengkap');
            $emailPeminjam  = $request->input('email_peminjam');

            DB::transaction(function () use ($request, $namaLengkap, $emailPeminjam) {
                $draftId = $request->input('draft_id');

                // Gunakan model \App\Models\LoanRequest
                $loan = $draftId
                    ? LoanRequest::where('user_id', Auth::id())->findOrFail($draftId)
                    : new LoanRequest();

                if ($request->hasFile('surat_pengajuan')) {
                    if ($loan->surat_pengajuan && Storage::disk('public')->exists($loan->surat_pengajuan)) {
                        Storage::disk('public')->delete($loan->surat_pengajuan);
                    }
                    $loan->surat_pengajuan = $request->file('surat_pengajuan')->store('surat_pengajuan', 'public');
                }

                $loan->fill([
                    'user_id'          => Auth::id(),
                    'nama_lengkap'     => $namaLengkap,
                    'email_peminjam'   => $emailPeminjam,
                    'no_identitas'     => $request->input('no_identitas') ?: null,
                    'no_hp'            => $request->input('no_hp') ?: null,
                    'jabatan_peminjam' => $request->input('jabatan_peminjam') ?: null,
                    'nama_instansi'    => $request->input('nama_instansi') ?: null,
                    'jenis_instansi'   => $request->input('jenis_instansi') ?: null,
                    'alamat_instansi'  => $request->input('alamat_instansi') ?: null,
                    'email_instansi'   => $request->input('email_instansi') ?: null,
                    'telepon_instansi' => $request->input('telepon_instansi') ?: null,
                    'tanggal_pinjam'   => $request->input('tanggal_pinjam') ?: null,
                    'durasi_peminjaman' => (int) $request->input('durasi_peminjaman', 0),
                    'jumlah_buku'      => (int) $request->input('jumlah_buku', 0),

                    // ====================================================
                    // TRICK TANPA UBAH DATABASE:
                    // Simpan sebagai pending, tapi tandai step-nya menjadi 0
                    // ====================================================
                    'status'           => 'draft',
                    'current_step'     => 3,
                ]);

                $loan->save();

                if ($request->has('categories')) {
                    $loan->categories()->sync($request->input('categories'));
                }
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'Draft berhasil disimpan.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan draft: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getLoanRequests()
    {
        $loans = LoanRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($loan) {
                // Jika statusnya pending tapi step 0, beri tahu Android bahwa ini adalah Draft
                $tampilkanStatus = ($loan->status == 'pending' && $loan->current_step == 0)
                    ? 'draft'
                    : $loan->status;

                return [
                    'loan_request_id'   => $loan->loan_request_id,
                    'nama_lengkap'      => $loan->nama_lengkap,
                    'tanggal_pinjam'    => $loan->tanggal_pinjam ?? 'Belum ditentukan',
                    'jumlah_buku'       => $loan->jumlah_buku ?? 0,
                    'durasi_peminjaman' => $loan->durasi_peminjaman ?? 0,
                    'status'            => $tampilkanStatus
                ];
            });

        return response()->json([
            'status' => 'success',
            'data'   => $loans
        ], 200);
    }

    // 1. Mengambil detail 1 data draft untuk diedit
    // public function show($id)
    // {
    //     try {
    //         $loanRequest = \App\Models\LoanRequest::with('categories')
    //             ->where('user_id', \Illuminate\Support\Facades\Auth::id())
    //             ->findOrFail($id);

    //         return response()->json([
    //             'status' => 'success',
    //             'data'   => $loanRequest
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'Data tidak ditemukan.'
    //         ], 404);
    //     }
    // }

    // 2. Menghapus data draft beserta file PDF-nya
    public function destroy($id)
    {
        try {
            $loanRequest = \App\Models\LoanRequest::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->findOrFail($id);

            // Hapus file surat pengajuan dari storage jika ada
            if ($loanRequest->surat_pengajuan && \Illuminate\Support\Facades\Storage::disk('public')->exists($loanRequest->surat_pengajuan)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($loanRequest->surat_pengajuan);
            }

            // Hapus record dari database
            $loanRequest->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Draft berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghapus draft: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function history()
    // {
    //     try {
    //         $userId = \Illuminate\Support\Facades\Auth::id();

    //         // Ambil data pengajuan milik user yang sudah diproses (punya record di tabel loans) atau yang ditolak
    //         $loanRequests = \App\Models\LoanRequest::with('loan')
    //             ->where('user_id', $userId)
    //             ->where(function ($query) {
    //                 $query->whereHas('loan') // Pengajuan yang sudah disetujui admin dan masuk tabel loans
    //                       ->orWhere('status', 'rejected'); // Pengajuan yang ditolak
    //             })
    //             ->latest()
    //             ->get()
    //             ->map(function ($item) {
    //                 // Tentukan status akhir: jika ada record di tabel loans, gunakan status dari loans
    //                 $statusAkhir = ($item->loan && $item->loan->status) ? $item->loan->status : $item->status;

    //                 return [
    //                     'loan_request_id'   => $item->loan_request_id,
    //                     'nama_lengkap'      => $item->nama_lengkap,
    //                     'tanggal_pinjam'    => $item->tanggal_pinjam ?? 'Belum ditentukan',
    //                     'jumlah_buku'       => (int) ($item->jumlah_buku ?? 0),
    //                     'durasi_peminjaman' => (int) ($item->durasi_peminjaman ?? 0),
    //                     'status'            => strtolower($statusAkhir) // Mengembalikan: on_loan, returned, atau rejected
    //                 ];
    //             });

    //         return response()->json([
    //             'status' => 'success',
    //             'data'   => $loanRequests
    //         ], 200);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'Gagal mengambil data riwayat: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function history()
    {
        try {
            $userId = Auth::id();

            // Ambil pengajuan peminjaman milik user beserta relasi loan-nya
            $loanRequests = LoanRequest::with('loan')
                ->where('user_id', $userId)
                ->where(function ($query) {
                    // Ambil yang sudah diproses admin (ada record di tabel loans) ATAU yang ditolak
                    $query->whereHas('loan')
                        ->orWhere('status', 'rejected');
                })
                ->latest()
                ->get()
                ->map(function ($item) {
                    // Tentukan status transaksi akhir:
                    // Jika data sudah masuk ke tabel loans admin, gunakan status dari tabel loans (on_loan/returned)
                    // Jika tidak ada di tabel loans (misal langsung ditolak), gunakan status dari loan_requests
                    $statusAkhir = ($item->loan && isset($item->loan->status))
                        ? $item->loan->status
                        : $item->status;

                    return [
                        'loan_request_id'   => $item->loan_request_id,
                        'nama_lengkap'      => $item->nama_lengkap ?? '',
                        'tanggal_pinjam'    => $item->tanggal_pinjam ?? 'Belum ditentukan',
                        'jumlah_buku'       => (int) ($item->jumlah_buku ?? 0),
                        'durasi_peminjaman' => (int) ($item->durasi_peminjaman ?? 0),
                        'status'            => strtolower((string) $statusAkhir)
                    ];
                });

            return response()->json([
                'status' => 'success',
                'data'   => $loanRequests
            ], 200);
        } catch (\Exception $e) {
            // Tangkap pesan error spesifik jika terjadi kendala database
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengambil data riwayat: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $loanRequest = LoanRequest::with(['categories', 'loan.items.book'])
                ->where('user_id', Auth::id())
                ->where('loan_request_id', $id)
                ->firstOrFail();

            return response()->json([
                'status' => 'success',
                'data'   => $loanRequest
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data tidak ditemukan atau akses ditolak'
            ], 404);
        }
    }
}
