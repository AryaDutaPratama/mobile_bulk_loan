<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use App\Models\Category;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class LoanRequestController extends Controller
{
    public function index()
    {
        $loanRequests = LoanRequest::with('loan')
            ->where('user_id', Auth::id())
            ->latest('loan_request_id')
            ->get();

        return view('frontend.user.peminjaman.index', compact('loanRequests'));
    }

    public function step1()
    {
        $step1 = session('step1_data', []);
        return view('frontend.user.peminjaman.step-1', compact('step1'));
    }

    public function storeStep1(Request $request)
    {

        $validated = $request->validate([
            'no_identitas'     => 'required|string|max:30',
            'no_hp'            => 'required|string|max:20',
            'jabatan_peminjam' => 'nullable|string|max:30',
            'nama_instansi'    => 'required|string|max:60',
            'jenis_instansi'   => 'required',
            'alamat_instansi'  => 'required',
            'email_instansi'   => 'nullable|email',
            'telepon_instansi' => 'nullable|string',
        ]);

        // Paksa isi nama dan email langsung dari data user yang sedang login demi keamanan
        $validated['nama_lengkap']   = Auth::user()->name;
        $validated['email_peminjam'] = Auth::user()->email;

        session(['step1_data' => $validated]);

        return redirect()->route('user.peminjaman.step2');
    }

    public function step2()
    {
        // Cegah akses langsung jika step 1 belum diisi
        if (!session()->has('step1_data')) {
            return redirect()->route('user.peminjaman.step1')
                ->with('error', 'Silakan isi data identitas terlebih dahulu.');
        }

        $step2 = session('step2_data', []);
        $categories = Category::all();

        return view('frontend.user.peminjaman.step-2', compact('categories', 'step2'));
    }

    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            // Tambahkan after_or_equal:today agar tidak bisa pilih tanggal kadaluarsa
            'tanggal_pinjam'    => 'required|date|after_or_equal:today',
            'durasi_peminjaman' => 'required|integer|min:1|max:182',
            'jumlah_buku'       => 'required|integer|min:1',
            'category_ids'      => 'required|array|min:1',
            'category_ids.*'    => 'exists:categories,category_id'
        ], [
            // Kustomisasi pesan error jika diperlukan
            'tanggal_pinjam.after_or_equal' => 'Tanggal rencana pinjam tidak boleh di masa lalu.',
            'category_ids.required'         => 'Minimal pilih satu tema/kategori buku.',
        ]);

        session(['step2_data' => $validated]);

        return redirect()->route('user.peminjaman.step3');
    }

    public function step3()
    {
        if (!session()->has('step1_data') || !session()->has('step2_data')) {
            return redirect()->route('user.peminjaman.step1')
                ->with('error', 'Tahapan tidak lengkap. Silakan ulangi dari awal.');
        }

        $step1 = session('step1_data');
        $step2 = session('step2_data');

        // Tahap 2: Terjemahkan ID kategori dari session menjadi teks nama kategori
        $kategoriDipilih = \App\Models\Category::whereIn('category_id', $step2['category_ids'])
            ->pluck('nama')
            ->implode(', ');

        return view('frontend.user.peminjaman.step-3', compact('step1', 'step2', 'kategoriDipilih'));
    }

    public function storeStep3(Request $request)
    {
        $hasExistingFile = session()->has('existing_surat_pengajuan');

        // Jika sudah ada file lama, upload file baru jadi optional (nullable)
        $request->validate([
            'surat_pengajuan' => $hasExistingFile ? 'nullable|mimes:pdf|max:2048' : 'required|mimes:pdf|max:2048',
            'setuju_syarat'   => 'required'
        ], [
            'surat_pengajuan.required' => 'Dokumen surat pengajuan wajib diunggah.',
            'surat_pengajuan.mimes'    => 'Dokumen yang diunggah harus berupa file PDF.',
            'surat_pengajuan.max'      => 'Ukuran file tidak boleh melebihi 2MB.',
        ]);

        $step1 = session('step1_data');
        $step2 = session('step2_data');
        $draftId = session('draft_id');
        $existingFilePath = session('existing_surat_pengajuan');

        if (!$step1 || !$step2) {
            return redirect()->route('user.peminjaman.step1')
                ->with('error', 'Sesi pengajuan tidak valid.');
        }

        DB::transaction(function () use ($request, $step1, $step2, $draftId, $existingFilePath) {
            $loan = $draftId
                ? LoanRequest::where('user_id', Auth::id())->findOrFail($draftId)
                : new LoanRequest();

            // Tentukan path file yang dipakai
            $filePath = $existingFilePath;

            // Jika user mengunggah file baru, hapus file lama dan simpan yang baru
            if ($request->hasFile('surat_pengajuan')) {
                if ($existingFilePath && Storage::disk('public')->exists($existingFilePath)) {
                    Storage::disk('public')->delete($existingFilePath);
                }
                $filePath = $request->file('surat_pengajuan')->store('surat_pengajuan', 'public');
            }

            $loan->fill([
                'user_id'          => Auth::id(),
                'nama_lengkap'     => $step1['nama_lengkap'],
                'email_peminjam'   => $step1['email_peminjam'],
                'no_identitas'     => $step1['no_identitas'],
                'no_hp'            => $step1['no_hp'],
                'jabatan_peminjam' => $step1['jabatan_peminjam'],
                'nama_instansi'    => $step1['nama_instansi'],
                'jenis_instansi'   => $step1['jenis_instansi'],
                'alamat_instansi'  => $step1['alamat_instansi'],
                'email_instansi'   => $step1['email_instansi'] ?? null,
                'telepon_instansi' => $step1['telepon_instansi'] ?? null,
                'tanggal_pinjam'    => $step2['tanggal_pinjam'],
                'durasi_peminjaman' => $step2['durasi_peminjaman'],
                'jumlah_buku'       => $step2['jumlah_buku'],
                'surat_pengajuan'  => $filePath,
                'status'           => 'pending',
                'current_step'     => 3,
            ]);

            $loan->save();
            $loan->categories()->sync($step2['category_ids']);
        });

        session()->forget(['step1_data', 'step2_data', 'draft_id', 'existing_surat_pengajuan']);

        return redirect()->route('user.loan_requests.index')
            ->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function show(LoanRequest $loanRequest)
    {
        $loanRequest->load(['loan.items.book', 'categories']);
        return view('frontend.user.peminjaman.show', compact('loanRequest'));
    }

    // public function destroy(LoanRequest $loanRequest)
    // {
    //     $loanRequest->delete();
    //     return redirect()->route('user.loan_requests.index')->with('success', 'Dihapus');
    // }



    public function storeDraft(Request $request)
    {
        $step1 = session('step1_data');
        $step2 = session('step2_data');
        $draftId = session('draft_id'); // Ambil draft_id dari session jika ada

        if (!$step1 || !$step2) {
            return redirect()->route('user.peminjaman.step1')
                ->with('error', 'Sesi pengajuan tidak valid untuk disimpan sebagai draft.');
        }

        DB::transaction(function () use ($request, $step1, $step2, $draftId) {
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
                'nama_lengkap'     => $step1['nama_lengkap'],
                'email_peminjam'   => $step1['email_peminjam'],
                'no_identitas'     => $step1['no_identitas'],
                'no_hp'            => $step1['no_hp'],
                'jabatan_peminjam' => $step1['jabatan_peminjam'],
                'nama_instansi'    => $step1['nama_instansi'],
                'jenis_instansi'   => $step1['jenis_instansi'],
                'alamat_instansi'  => $step1['alamat_instansi'],
                'email_instansi'   => $step1['email_instansi'] ?? null,
                'telepon_instansi' => $step1['telepon_instansi'] ?? null,
                'tanggal_pinjam'    => $step2['tanggal_pinjam'],
                'durasi_peminjaman' => $step2['durasi_peminjaman'],
                'jumlah_buku'       => $step2['jumlah_buku'],
                'status'           => 'draft',
                'current_step'     => 3,
            ]);

            $loan->save();
            $loan->categories()->sync($step2['category_ids']);
        });

        session()->forget(['step1_data', 'step2_data', 'draft_id']);

        return redirect()->route('user.loan_requests.index')
            ->with('success', 'Pengajuan berhasil disimpan sebagai Draft.');
    }

    // Method untuk memuat kembali draft ke sesi pengajuan
    // app/Http/Controllers/User/LoanRequestController.php

    public function editDraft($id)
    {
        $loanRequest = LoanRequest::with('categories')
            ->where('user_id', Auth::id())
            ->where('status', 'draft')
            ->findOrFail($id);

        // Simpan data ke session termasuk path file surat pengajuan yang sudah ada
        session([
            'step1_data' => [
                'nama_lengkap'    => $loanRequest->nama_lengkap,
                'email_peminjam'  => $loanRequest->email_peminjam,
                'no_identitas'    => $loanRequest->no_identitas,
                'no_hp'           => $loanRequest->no_hp,
                'jabatan_peminjam' => $loanRequest->jabatan_peminjam,
                'nama_instansi'   => $loanRequest->nama_instansi,
                'jenis_instansi'  => $loanRequest->jenis_instansi,
                'alamat_instansi' => $loanRequest->alamat_instansi,
                'email_instansi'  => $loanRequest->email_instansi,
                'telepon_instansi' => $loanRequest->telepon_instansi,
            ],
            'step2_data' => [
                'tanggal_pinjam'    => $loanRequest->tanggal_pinjam,
                'durasi_peminjaman' => $loanRequest->durasi_peminjaman,
                'jumlah_buku'       => $loanRequest->jumlah_buku,
                'category_ids'      => $loanRequest->categories->pluck('category_id')->toArray(),
            ],
            'existing_surat_pengajuan' => $loanRequest->surat_pengajuan, // Simpan path file lama
            'draft_id'                 => $loanRequest->loan_request_id
        ]);

        return redirect()->route('user.peminjaman.step3')
            ->with('info', 'Draft berhasil dimuat. Silakan lanjutkan pengajuan.');
    }



    // Method untuk submit langsung dari halaman detail draft
    public function submitDraft($id)
    {
        $loanRequest = LoanRequest::where('user_id', Auth::id())
            ->where('status', 'draft')
            ->findOrFail($id);

        // Validasi kelengkapan berkas sebelum submit resmi
        if (!$loanRequest->surat_pengajuan) {
            return redirect()->route('user.peminjaman.editDraft', $id)
                ->with('error', 'Silakan unggah Surat Pengajuan terlebih dahulu sebelum melakukan submit.');
        }

        // Ubah status draft menjadi pending
        $loanRequest->update([
            'status' => 'pending'
        ]);

        return redirect()->route('user.loan_requests.show', $id)
            ->with('success', 'Pengajuan peminjaman berhasil dikirim ke Admin.');
    }

    // Pastikan method destroy menghapus file storage jika ada
    public function destroy($id)
    {
        $loanRequest = LoanRequest::where('user_id', Auth::id())->findOrFail($id);

        if ($loanRequest->surat_pengajuan && Storage::disk('public')->exists($loanRequest->surat_pengajuan)) {
            Storage::disk('public')->delete($loanRequest->surat_pengajuan);
        }

        $loanRequest->delete();

        return redirect()->route('user.loan_requests.index')
            ->with('success', 'Data pengajuan/draft berhasil dihapus.');
    }
}
