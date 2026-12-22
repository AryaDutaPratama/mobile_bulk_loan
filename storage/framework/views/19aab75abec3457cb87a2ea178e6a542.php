

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Verifikasi Permohonan</h1>
        <p>Daftar pengajuan peminjaman buku dari instansi maupun individu</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Tgl Pengajuan</th>
                    <th width="25%">Info Pemohon</th>
                    <th width="30%">Detail Permintaan</th>
                    <th width="10%">Dokumen Pengajuan</th>
                    <th width="15%" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td align="center"><?php echo e($loop->iteration); ?></td>

                        
                        <td>
                            <span
                                style="font-weight: 600;"><?php echo e(\Carbon\Carbon::parse($request->created_at)->format('d M Y')); ?></span><br>
                            <small style="color: #6c757d;"><?php echo e(\Carbon\Carbon::parse($request->created_at)->format('H:i')); ?>

                                WIB</small>
                        </td>

                        
                        <td>
                            <span
                                style="font-weight: 600; font-size: 15px;"><?php echo e($request->nama_lengkap ?? $request->user->name); ?></span><br>
                            <small style="color: #6c757d;">
                                <i class="fa fa-building" style="margin-right: 4px;"></i>
                                <?php echo e($request->nama_instansi ? $request->nama_instansi : 'Individu / Pribadi'); ?>

                            </small>
                        </td>

                        
                        <td>
                            <span style="font-weight: bold; color: #0d6efd; font-size: 14px;">
                                <?php echo e($request->jumlah_buku); ?> Buku
                            </span><br>
                            <small style="color: #6c757d;">
                                Tema: <?php echo e($request->categories->pluck('nama')->implode(', ')); ?>

                            </small>
                        </td>

                        
                        <td align="center">
                            <?php if($request->surat_pengajuan): ?>
                                <a href="<?php echo e(asset('storage/' . $request->surat_pengajuan)); ?>" target="_blank"
                                    class="btn-detail" style="text-decoration: none; display: inline-block;">
                                    Lihat PDF
                                </a>
                            <?php else: ?>
                                <span style="color: #dc3545; font-weight: bold;">-</span>
                            <?php endif; ?>
                        </td>

                        
                        <td class="action-cell" align="center">
                            <form action="<?php echo e(route('sirkulasi.approvals.step1', $request->loan_request_id)); ?>"
                                style="display:inline">
                                <button type="submit" class="btn-primary">Verifikasi</button>
                            </form>

                            <!-- Tombol Trigger Modal -->
                            <button type="button" class="btn-delete" data-bs-toggle="modal"
                                data-bs-target="#rejectModal<?php echo e($request->loan_request_id); ?>">
                                Tolak
                            </button>

                            <!-- Modal Penolakan -->
                            <div class="modal fade" id="rejectModal<?php echo e($request->loan_request_id); ?>" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg"
                                        style="text-align: left; border-radius: 16px;">

                                        <!-- Header Modal (Tanpa background warna) -->
                                         <div class="modal-header"
                                            style="border-radius: 12px 12px 0 0; border-bottom: none; padding: 1rem 1.5rem; background-color: var(--primary-purple); color: white;">
                                            <h5 class="modal-title fw-bold" style="font-size: 1.1rem;">
                                                <i class="fa fa-exclamation-circle" style="margin-right: 6px;"></i>
                                                Konfirmasi Penolakan
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <form action="<?php echo e(route('sirkulasi.approvals.reject', $request->loan_request_id)); ?>"
                                            method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <div class="modal-body px-4 pt-3 pb-2">
                                                <p class="text-muted mb-3" style="font-size: 14px;">
                                                    Anda akan menolak pengajuan dari
                                                    <strong><?php echo e($request->nama_lengkap ?? $request->user->name); ?></strong>.

                                                </p>

                                                <div class="form-group mb-0">
                                                    <label class="form-label" style="font-weight: 600; color: #495057;">
                                                        Pesan Penolakan *
                                                    </label>
                                                    <textarea name="alasan_penolakan" class="form-control bg-light" rows="10" required
                                                        style="border-radius: 12px; border: 1px solid #ced4da; padding: 12px; resize: none;"
                                                        placeholder="Tuliskan alasan penolakan..."></textarea>
                                                </div>
                                            </div>

                                            <!-- Footer Modal: Layout block untuk tombol full width atas-bawah -->
                                            <div class="modal-footer border-0 px-4 pb-4 pt-3" style="display: block;">
                                                <button type="submit" class="btn btn-light rounded-pill py-2 w-100 mb-2"
                                                    style="font-weight: 600; border: 1px solid #dee2e6; background-color: #dc3545; color: white;">
                                                    Kirim Penolakan
                                                </button>
                                                <button type="button" class="btn btn-light rounded-pill py-2 w-100 m-0"
                                                    data-bs-dismiss="modal"
                                                    style="font-weight: 600; border: 1px solid #dee2e6;">
                                                    Batal
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" align="center" style="padding: 30px; color: #6c757d;">
                            <i>Belum ada permohonan yang masuk saat ini.</i>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function handleReject(event, form) {
            event.preventDefault(); // Hentikan submit otomatis

            // Tampilkan popup input alasan
            let reason = prompt("Masukkan alasan penolakan untuk permohonan ini:");

            // Jika admin menekan batal atau escape
            if (reason === null) {
                return false;
            }

            // Jika admin mengosongkan teks
            if (reason.trim() === "") {
                alert("Alasan penolakan wajib diisi!");
                return false;
            }

            // Masukkan teks ke dalam input hidden dan submit form
            form.querySelector('.alasan-input').value = reason;
            form.submit();
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/approvals/index.blade.php ENDPATH**/ ?>