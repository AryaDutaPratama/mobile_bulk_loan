

<?php $__env->startSection('content'); ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?php echo e(route('sirkulasi.approvals.index')); ?>"
                class="text-decoration-none text-muted d-inline-flex align-items-center mb-2"
                style="font-size: 14px; font-weight: 500;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="me-1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg> Kembali ke Daftar
            </a>
            <h1 class="h3 mb-1 text-dark" style="font-weight: 700; font-family: 'Plus Jakarta Sans', sans-serif;">Verifikasi
                Permohonan</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Langkah awal memvalidasi identitas dan dokumen pemohon</p>
        </div>
    </div>

    
    <div class="mb-4">
        <?php echo $__env->make('backend.components.stepper', ['currentStep' => 1], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-7">
            
            <div class="card-form mb-4"
                style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 30px;">
                <div class="d-flex align-items-center mb-4">
                    <div
                        style="background: rgba(0, 119, 182, 0.08); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-purple); margin-right: 15px;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div>
                        <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Data Diri Pemohon</h4>
                        <p class="text-muted mb-0" style="font-size: 12px;">Informasi pribadi penanggung jawab peminjaman
                        </p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Nama
                                Lengkap</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->nama_lengkap); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">NIP / NIM / Kartu Anggota (No. Identitas)</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->no_identitas); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Nomor
                                HP / WhatsApp</span>
                            <span class="text-dark" style="font-size: 14px; font-weight: 600;"><?php echo e($loan->no_hp); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email
                                Aktif</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600; word-break: break-all;"><?php echo e($loan->email_peminjam); ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Jabatan
                                di Instansi</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->jabatan_peminjam ?? '-'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card-form"
                style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 30px;">
                <div class="d-flex align-items-center mb-4">
                    <div
                        style="background: rgba(0, 119, 182, 0.08); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-purple); margin-right: 15px;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                            <line x1="9" y1="22" x2="9" y2="16"></line>
                            <line x1="15" y1="22" x2="15" y2="16"></line>
                            <line x1="9" y1="16" x2="15" y2="16"></line>
                            <path
                                d="M8 6h2v2H8V6zm4 0h2v2h-2V6zm4 0h2v2h-2V6zm-8 4h2v2H8v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2zm-8 4h2v2H8v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Profil Instansi</h4>
                        <p class="text-muted mb-0" style="font-size: 12px;">Asal lembaga pemohon yang meminjam buku</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Nama
                                Instansi</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->nama_instansi); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Jenis
                                Instansi</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->jenis_instansi); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email
                                Instansi</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->email_instansi ?? '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Telepon
                                Instansi</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->telepon_instansi ?? '-'); ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Alamat
                                Instansi</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600; line-height: 1.5;"><?php echo e($loan->alamat_instansi); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-5">
            
            <div class="card-form mb-4"
                style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 30px;">
                <div class="d-flex align-items-center mb-4">
                    <div
                        style="background: rgba(0, 119, 182, 0.08); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-purple); margin-right: 15px;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Permintaan Buku</h4>
                        <p class="text-muted mb-0" style="font-size: 12px;">Rincian waktu dan tema buku yang diinginkan
                        </p>
                    </div>
                </div>

                <div class="p-3 mb-3"
                    style="background: rgba(0, 119, 182, 0.03); border: 1px solid rgba(0, 119, 182, 0.1); border-radius: 12px;">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah
                                Target</span>
                            <span
                                style="font-size: 20px; font-weight: 800; color: var(--primary-purple);"><?php echo e($loan->jumlah_buku); ?>

                                <span style="font-size: 14px; font-weight: 600; color: #4b5563;">Buku</span></span>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Durasi
                                Pinjam</span>
                            <span class="badge"
                                style="background: rgba(0, 119, 182, 0.1); color: var(--primary-purple); font-size: 14px; font-weight: 700; padding: 6px 12px; border-radius: 8px;"><?php echo e($loan->durasi_peminjaman); ?>

                                Hari</span>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal
                                Mulai Pinjam</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y')); ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tema
                                / Kategori Buku</span>
                            <div class="d-flex flex-wrap gap-2 mt-1">
                                <?php $__empty_1 = true; $__currentLoopData = $loan->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <span class="badge bg-secondary text-dark"
                                        style="font-size: 12px; font-weight: 600; padding: 6px 10px; border-radius: 6px; background: #e2e8f0 !important;"><?php echo e($category->nama); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <span class="text-muted" style="font-size: 13px;">Tidak ada kategori yang
                                        ditentukan</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card-form"
                style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 30px;">
                <div class="d-flex align-items-center mb-4">
                    <div
                        style="background: rgba(0, 119, 182, 0.08); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-purple); margin-right: 15px;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Surat Resmi Pengajuan</h4>
                        <p class="text-muted mb-0" style="font-size: 12px;">Dokumen PDF berstempel dan bertanda tangan</p>
                    </div>
                </div>

                <?php if($loan->surat_pengajuan): ?>
                    <div class="p-4 text-center"
                        style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 14px;">
                        <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#dc3545"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <path d="M12 18v-6M9 15l3 3 3-3"></path>
                        </svg>
                        <h5 class="text-dark mb-1" style="font-size: 14px; font-weight: bold;">Dokumen Tersedia (PDF)</h5>
                        <p class="text-muted mb-3" style="font-size: 11px;">Silakan buka untuk memverifikasi keabsahan
                            stempel instansi</p>

                        <a href="<?php echo e(asset('storage/' . $loan->surat_pengajuan)); ?>" target="_blank"
                            class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center"
                            style="padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 600;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            Lihat Surat Pengajuan
                        </a>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center"
                        style="background: #fff5f5; border: 1px dashed #feb2b2; border-radius: 14px;">
                        <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="#e53e3e"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                        </svg>
                        <h5 class="text-danger mb-1" style="font-size: 14px; font-weight: bold;">Dokumen Tidak Ditemukan
                        </h5>
                        <p class="text-muted mb-0" style="font-size: 11px;">Pemohon belum mengunggah dokumen surat resmi.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="d-flex justify-content-between align-items-center mt-5 p-4"
        style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9;">
        <form method="POST" action="<?php echo e(route('sirkulasi.approvals.reject', $loan->loan_request_id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <button class="btn btn-outline-danger d-inline-flex align-items-center"
                onclick="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')"
                style="padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; border-width: 2px;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                </svg>
                Tolak Pengajuan
            </button>
        </form>

        <a href="<?php echo e(route('sirkulasi.approvals.step2', $loan->loan_request_id)); ?>"
            class="btn btn-primary d-inline-flex align-items-center"
            style="padding: 12px 28px; border-radius: 12px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-purple)); border: none; box-shadow: 0 4px 14px rgba(0, 119, 182, 0.3);">
            Lanjut Pilih Buku
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ms-2">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/approvals/step1.blade.php ENDPATH**/ ?>