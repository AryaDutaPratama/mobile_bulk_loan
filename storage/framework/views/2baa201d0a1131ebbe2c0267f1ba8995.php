

<?php $__env->startSection('content'); ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?php echo e(route('sirkulasi.approvals.step2', $id)); ?>"
                class="text-decoration-none text-muted d-inline-flex align-items-center mb-2"
                style="font-size: 14px; font-weight: 500;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="me-1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Step 2
            </a>
            <h1 class="h3 mb-1 text-dark" style="font-weight: 700; font-family: 'Plus Jakarta Sans', sans-serif;">Rangkuman
                & Finalisasi</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Tinjau kembali rincian peminjaman dan upload BAST
                perpustakaan</p>
        </div>
    </div>

    
    <div id="js-alert-container"></div>

    
    <div class="mb-4">
        <?php echo $__env->make('backend.components.stepper', ['currentStep' => 3], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-6">
            
            <div class="card-form h-100"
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
                        <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Data Pemohon</h4>
                        <p class="text-muted mb-0" style="font-size: 12px;">Verifikasi identitas penanggung jawab peminjaman
                        </p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Nama
                                Pemohon</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e($loan->nama_lengkap); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email
                                Pemohon</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600; word-break: break-all;"><?php echo e($loan->email_peminjam); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Instansi</span>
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
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah
                                Buku Diminta</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 700; color: var(--primary-purple);"><?php echo e($loan->jumlah_buku); ?>

                                Buku</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                            <span class="text-muted d-block mb-1"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal
                                Mulai Pinjam</span>
                            <span class="text-dark"
                                style="font-size: 14px; font-weight: 600;"><?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            
            <form id="formFinalisasi" method="POST"
                action="<?php echo e(route('sirkulasi.approvals.final', $loan->loan_request_id)); ?>" enctype="multipart/form-data"
                class="card-form h-100"
                style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 30px; display: flex; flex-direction: column; justify-content: space-between;">
                <?php echo csrf_field(); ?>

                <div>
                    <div class="d-flex align-items-center mb-4">
                        <div
                            style="background: rgba(16, 185, 129, 0.08); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #10b981; margin-right: 15px;">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Finalisasi & BAST</h4>
                            <p class="text-muted mb-0" style="font-size: 12px;">Langkah akhir mengesahkan permohonan
                                peminjaman</p>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="bast_file"
                            style="font-weight: 600; display: block; margin-bottom: 12px; font-size: 14px; color: #334155;">
                            Upload BAST Peminjaman (Ditandatangani Pihak Perpustakaan)
                        </label>

                        <label for="bast_file"
                            style="border: 2px dashed #cbd5e1; padding: 25px; border-radius: 16px; background-color: #f8fafc; text-align: center; cursor: pointer; transition: all 0.3s; display: block;"
                            onmouseover="this.style.borderColor='var(--primary-purple)';"
                            onmouseout="this.style.borderColor='#cbd5e1';">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none"
                                stroke="var(--primary-purple)" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="mb-2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <input type="file" id="bast_file" name="bast_file" required accept=".pdf,.jpg,.jpeg,.png"
                                style="opacity: 0; position: absolute; z-index: -1;">
                            <span
                                style="display: block; cursor: pointer; font-size: 14px; font-weight: 700; color: var(--primary-purple); margin-bottom: 5px;">
                                Pilih file BAST atau seret ke sini
                            </span>

                            <span id="file-chosen"
                                style="display: block; font-size: 12px; color: #64748b; font-weight: 500;">
                                Format yang diizinkan: <strong>PDF, JPG, PNG</strong> (Maks. 5MB)
                            </span>
                        </label>
                    </div>
                </div>

                
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3"
                    style="border-top: 1px solid #f1f5f9;">
                    
                    <a href="<?php echo e(route('sirkulasi.approvals.step2', $loan->loan_request_id)); ?>"
                        class="btn btn-secondary d-inline-flex align-items-center"
                        style="padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px;">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                            stroke-width="2.5" class="me-2">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Kembali ke Step 2
                    </a>

                    <button type="submit" id="btnSubmitFinal" class="btn btn-success d-inline-flex align-items-center"
                        style="padding: 12px 28px; border-radius: 12px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg, #10b981, #059669); border: none; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">
                        Setujui & Aktifkan Peminjaman
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                            stroke-width="2.5" class="ms-2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card-form mt-4"
        style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 30px;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 g-3">
            <div class="d-flex align-items-center">
                <div
                    style="background: rgba(0, 119, 182, 0.08); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary-purple); margin-right: 15px;">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="mb-0 text-dark" style="font-size: 18px; font-weight: 700;">Rincian Buku yang Disetujui</h4>
                    <p class="text-muted mb-0" style="font-size: 12px;">Daftar buku terpilih beserta alokasi eksemplar</p>
                </div>
            </div>

            <div class="mt-2 mt-md-0"
                style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 8px 16px; border-radius: 10px; font-size: 14.5px; font-weight: 700; color: #065f46; display: inline-flex; align-items: center;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                    stroke-width="2.5" class="me-2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <?php echo e(count($booksWithQty)); ?> Judul (<?php echo e(array_sum($booksWithQty)); ?> Eksemplar)
            </div>
        </div>

        <div class="table-responsive" style="border-radius: 14px; border: 1px solid #e2e8f0;">
            <table class="table mb-0" style="border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th width="8%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 14px;">#
                        </th>
                        <th style="border-bottom: 2px solid #e2e8f0; padding: 14px; text-align: left;">Judul Buku</th>
                        <th style="border-bottom: 2px solid #e2e8f0; padding: 14px; text-align: left;">Penulis</th>
                        <th style="border-bottom: 2px solid #e2e8f0; padding: 14px; text-align: left;">Kategori</th>
                        <th width="20%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 14px;">
                            Jumlah Dipinjam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sortedBooks = $books
                            ->sortBy(function ($book) {
                                $kategori = $book->category ? $book->category->nama : 'ZZZ';
                                return $kategori . ' - ' . $book->judul;
                            })
                            ->values();
                    ?>

                    <?php $__currentLoopData = $sortedBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td align="center"
                                style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">
                                <?php echo e($index + 1); ?></td>
                            <td
                                style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #1e293b;">
                                <?php echo e($book->judul); ?></td>
                            <td style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0; color: #475569;">
                                <?php echo e($book->penulis); ?></td>
                            <td style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0;"><span class="badge"
                                    style="background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 500; border: 1px solid #e2e8f0;"><?php echo e(optional($book->category)->nama); ?></span>
                            </td>
                            <td align="center" style="padding: 12px 14px; border-bottom: 1px solid #e2e8f0;">
                                <span
                                    style="background-color: rgba(0, 119, 182, 0.08); color: var(--primary-purple); padding: 5px 14px; border-radius: 8px; font-weight: 800; font-size: 13.5px; border: 1px solid rgba(0, 119, 182, 0.1);">
                                    <?php echo e($booksWithQty[$book->book_id] ?? 0); ?> Buku
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #f8fafc; font-weight: 700; font-size: 14.5px;">
                        <td colspan="4" style="text-align: right; padding: 16px; color: #1e293b;">Total Keseluruhan :
                        </td>
                        <td align="center" style="padding: 16px; color: #059669; font-weight: 800;">
                            <?php echo e(array_sum($booksWithQty)); ?> Buku
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    
    <script>
        const fileInput = document.getElementById('bast_file');
        const formFinalisasi = document.getElementById('formFinalisasi');
        const btnSubmit = document.getElementById('btnSubmitFinal');
        const fileChosenText = document.getElementById('file-chosen');
        const alertContainer = document.getElementById('js-alert-container');

        // Fungsi render alert box modern
        function showCustomError(message) {
            alertContainer.innerHTML = `
                <div style="background-color: #fde8e8; border: 1px solid #fbd5d5; color: #c81e1e; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px;">
                    <span style="font-weight: 700; font-size: 14px; margin-bottom: 8px; display: block;">Perhatian:</span>
                    <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                        <li>${message}</li>
                    </ul>
                </div>
            `;

            setTimeout(() => {
                alertContainer.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }, 150);
        }

        // 1. Indikator Pemilihan File
        fileInput.addEventListener('change', function() {
            let fileName = this.files[0] ? this.files[0].name : "Tidak ada file terpilih";
            let size = this.files[0] ? (this.files[0].size / (1024 * 1024)).toFixed(2) + " MB" : "";

            if (this.files[0]) {
                fileChosenText.innerHTML = '📄 File terpilih: <strong style="color:var(--primary-purple);">' +
                    fileName + ' (' + size + ')</strong>';
            } else {
                fileChosenText.innerHTML = 'Format yang diizinkan: <strong>PDF, JPG, PNG</strong> (Maks. 5MB)';
            }
        });

        // 2. Validasi Ukuran File & Loading State saat Submit
        if (formFinalisasi) {
            formFinalisasi.addEventListener('submit', function(e) {
                alertContainer.innerHTML = ''; // Bersihkan alert sebelumnya

                // Cek ukuran file max 5MB (5 * 1024 * 1024 bytes)
                if (fileInput.files.length > 0) {
                    const fileSize = fileInput.files[0].size;
                    if (fileSize > 5242880) {
                        e.preventDefault();
                        showCustomError(
                            'Ukuran file BAST terlalu besar! Maksimal ukuran yang diizinkan adalah 5MB.');
                        return false;
                    }
                }

                // Ubah status tombol menjadi loading
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.7';
                btnSubmit.style.cursor = 'not-allowed';
                btnSubmit.innerHTML = `
                    Memproses Data...
                    <svg class="ms-2" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="2" x2="12" y2="6"></line>
                        <line x1="12" y1="18" x2="12" y2="22"></line>
                        <line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line>
                        <line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line>
                        <line x1="2" y1="12" x2="6" y2="12"></line>
                        <line x1="18" y1="12" x2="22" y2="12"></line>
                        <line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line>
                        <line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line>
                    </svg>
                `;
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/approvals/step3.blade.php ENDPATH**/ ?>