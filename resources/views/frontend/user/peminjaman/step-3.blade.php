@extends('frontend.user.layouts.app')

@section('title', 'Pengajuan Peminjaman - Langkah 3')

@section('content')

    <div class="page-header">
        <h1>Persetujuan & Unggah Dokumen</h1>
        <p class="subtitle">Unggah surat resmi permohonan peminjaman buku untuk menyelesaikan proses.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops! Ada beberapa kesalahan input:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('user.peminjaman.step3.store') }}" enctype="multipart/form-data"
        class="glass-card card-form" style="max-width: 800px; margin: 0 auto; padding: 30px; border-radius: 16px;">
        @csrf

        {{-- KOTAK RANGKUMAN PENGAJUAN (UPDATED: PLUS WAKTU & TENGGAT) --}}
        <div
            style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 25px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
            <h5
                style="margin-top: 0; margin-bottom: 15px; color: #0f172a; font-size: 16px; font-weight: 700; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="var(--primary-purple)"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                Rangkuman Data Pengajuan
            </h5>

            {{-- Menggunakan Grid 3 kolom agar tetap rapi saat ketambahan info tanggal --}}
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; font-size: 14px;">

                <div>
                    <span style="color: #64748b; font-size: 12px; display: block; margin-bottom: 2px;">Nama Peminjam</span>
                    <strong style="color: #1e293b;">{{ $step1['nama_lengkap'] ?? '-' }}</strong>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 12px; display: block; margin-bottom: 2px;">Asal Instansi</span>
                    <strong style="color: #1e293b;">{{ $step1['nama_instansi'] ?? 'Individu / Pribadi' }}</strong>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 12px; display: block; margin-bottom: 2px;">Target Jumlah
                        Buku</span>
                    <strong style="color: #0284c7; background: #e0f2fe; padding: 2px 8px; border-radius: 4px;">
                        {{ $step2['jumlah_buku'] ?? 0 }} Buku
                    </strong>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 12px; display: block; margin-bottom: 2px;">Kategori
                        Diminta</span>
                    <strong style="color: #1e293b;">
                        {{ $kategoriDipilih ?? '-' }}
                    </strong>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 12px; display: block; margin-bottom: 2px;">Tanggal Pinjam</span>
                    <strong style="color: #1e293b;">
                        {{ isset($step2['tanggal_pinjam']) ? \Carbon\Carbon::parse($step2['tanggal_pinjam'])->translatedFormat('d F Y') : '-' }}
                    </strong>
                </div>

                <div>
                    <span style="color: #64748b; font-size: 12px; display: block; margin-bottom: 2px;">Durasi
                        Peminjaman</span>
                    <strong style="color: #1e293b;">{{ $step2['durasi_peminjaman'] ?? 0 }} Hari</strong>
                </div>

            </div>
        </div>

        {{-- AREA UPLOAD SURAT --}}
        <div class="form-group" style="margin-bottom: 25px;">
            <label style="font-weight: 600; color: #1e293b;">Surat Pengajuan Resmi (Format PDF, Maks. 2MB) <span
                    style="color: red;">*</span></label>
            <div style="border: 2px dashed #cbd5e1; padding: 15px; border-radius: 10px; background: #faf8ff;">
                <input type="file" name="surat_pengajuan" accept="application/pdf" required style="width: 100%;">
            </div>
            {{-- Tampilkan indikator jika file sudah ada --}}
            @if (session('existing_surat_pengajuan'))
                <div class="alert alert-info"
                    style="margin-bottom: 10px; padding: 10px; background: #e9ecef; border-radius: 5px;">
                    📄 <strong>File Surat Terunggah:</strong>
                    <a href="{{ asset('storage/' . session('existing_surat_pengajuan')) }}" target="_blank">Lihat
                        Dokumen</a>
                    <br>
                    <small class="text-muted">*Biarkan kosong jika tidak ingin mengganti dokumen.</small>
                </div>
            @endif
            <small style="color: #64748b; display: block; margin-top: 8px;">
                <i class="fa fa-info-circle"></i> Pastikan surat bertanda tangan basah dan berstempel resmi dari instansi
                terkait.
            </small>
        </div>

        {{-- PERSETUJUAN --}}
        <div class="form-group"
            style="background: #f8fafc; padding: 15px; border-radius: 10px; border-left: 4px solid var(--primary-purple);">
            <label class="checkbox" style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; margin: 0;">
                <input type="checkbox" name="setuju_syarat" value="1" required
                    style="margin-top: 4px; accent-color: var(--primary-purple); width: 16px; height: 16px;">
                <span style="font-size: 14px; color: #334155; line-height: 1.5;">
                    Saya menjamin bahwa data yang saya masukkan adalah benar, dan menyetujui seluruh syarat dan ketentuan
                    peminjaman buku Perpustakaan Karawang secara bertanggung jawab.
                </span>
            </label>
        </div>

        {{-- NAVIGASI BUTTONS --}}
        <div class="form-actions"
            style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 20px;">
            {{-- SISI KIRI --}}
            <a href="{{ route('user.peminjaman.step2') }}" class="btn-secondary"
                style="padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                Kembali ke Step 2
            </a>

            {{-- SISI KANAN (Aksi Utama) --}}
            <div style="display: flex; gap: 12px; align-items: center;">
                {{-- Tombol Simpan Draft --}}
                <button type="submit" formaction="{{ route('user.peminjaman.storeDraft') }}" class="btn-third"
                    style="padding: 10px 24px; border-radius: 8px; background: var(--primary-white); border: 1px solid var(--primary-purple); color: var(--primary-purple); cursor: pointer;">
                    Simpan Draft
                </button>

                {{-- Tombol Kirim Pengajuan --}}
                <button type="submit" class="btn-primary"
                    style="padding: 10px 24px; border-radius: 8px; background: var(--primary-purple); color: white; border: none; cursor: pointer;">
                    Kirim Pengajuan
                </button>
            </div>
        </div>
    </form>

@endsection
