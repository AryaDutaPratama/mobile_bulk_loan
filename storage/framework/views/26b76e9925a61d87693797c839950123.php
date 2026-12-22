

<?php $__env->startSection('title', 'Detail Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <div>
            <h1>Detail Pengajuan Peminjaman</h1>
            <p class="subtitle">Informasi lengkap terkait permohonan sirkulasi Anda.</p>
        </div>
        <div>
            <span class="badge badge-<?php echo e($loanRequest->status); ?>">
                <?php echo e(strtoupper($loanRequest->status)); ?>

            </span>
        </div>
    </div>

    
    <?php if($loanRequest->status === 'rejected' && $loanRequest->alasan_penolakan): ?>
        <div
            style="background: rgba(220, 53, 69, 0.05); border: 1px solid rgba(220, 53, 69, 0.2); border-left: 4px solid #dc3545; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3
                style="font-size: 15px; font-weight: 800; color: #dc3545; margin-bottom: 8px; margin-top: 0; display: flex; align-items: center; gap: 6px;">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                Alasan Penolakan
            </h3>
            <p style="color: #495057; font-size: 14px; line-height: 1.5; margin: 0; padding-left: 24px;">
                <?php echo e($loanRequest->alasan_penolakan); ?>

            </p>
        </div>
    <?php endif; ?>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 30px;">

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 30px;">

            
            <div class="glass-card" style="padding: 25px;">
                <h3
                    style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid var(--primary-purple); padding-left: 10px;">
                    Data Peminjam
                </h3>

                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Nama Lengkap</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->nama_lengkap); ?></strong>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Email</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->email_peminjam); ?></strong>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">No. Identitas</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->no_identitas); ?></strong>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">No. HP / WA</span>
                        <strong style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->no_hp); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 5px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Jabatan</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->jabatan_peminjam ?? '-'); ?></strong>
                    </div>
                </div>
            </div>

            
            <div class="glass-card" style="padding: 25px;">
                <h3
                    style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid var(--primary-purple); padding-left: 10px;">
                    Data Instansi
                </h3>

                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Nama Instansi</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->nama_instansi); ?></strong>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Jenis Instansi</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->jenis_instansi); ?></strong>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Telepon</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->telepon_instansi ?? '-'); ?></strong>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(229, 231, 235, 0.8); padding-bottom: 10px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Email Instansi</span>
                        <strong
                            style="font-size: 13.5px; color: var(--text-dark);"><?php echo e($loanRequest->email_instansi ?? '-'); ?></strong>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px; padding-bottom: 5px;">
                        <span style="color: var(--text-muted); font-size: 13px; font-weight: 600;">Alamat Instansi</span>
                        <strong
                            style="font-size: 13px; color: var(--text-dark); line-height: 1.4;"><?php echo e($loanRequest->alamat_instansi); ?></strong>
                    </div>
                </div>
            </div>

            
            <div class="glass-card" style="padding: 25px; grid-column: 1 / -1;">
                <h3
                    style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid var(--primary-purple); padding-left: 10px;">
                    Detail Rencana Peminjaman Buku
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
                    <div
                        style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                        <span
                            style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal
                            Pengajuan</span>
                        <strong
                            style="font-size: 14.5px; color: var(--text-dark);"><?php echo e($loanRequest->created_at->format('d M Y')); ?></strong>
                    </div>
                    <div
                        style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                        <span
                            style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Rencana
                            Tanggal Pinjam</span>
                        <strong style="font-size: 14.5px; color: var(--text-dark);">
                            <?php echo e($loanRequest->tanggal_pinjam ? \Carbon\Carbon::parse($loanRequest->tanggal_pinjam)->format('d M Y') : '-'); ?>

                        </strong>
                    </div>
                    <div
                        style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                        <span
                            style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Jumlah
                            & Durasi</span>
                        <strong style="font-size: 14.5px; color: var(--text-dark);">
                            <?php echo e($loanRequest->jumlah_buku); ?> Buku (<?php echo e($loanRequest->durasi_peminjaman); ?> Hari)
                        </strong>
                    </div>
                    <div
                        style="display: flex; flex-direction: column; gap: 4px; background: rgba(255, 255, 255, 0.5); padding: 15px; border-radius: 12px; border: 1px solid rgba(229, 231, 235, 0.6);">
                        <span
                            style="color: var(--text-muted); font-size: 12px; font-weight: 600; text-transform: uppercase;">Tanggal
                            Harus Kembali</span>
                        <strong style="font-size: 14.5px; color: var(--text-dark);">
                            <?php if(optional($loanRequest->loan)->tanggal_jatuh_tempo): ?>
                                <?php echo e(\Carbon\Carbon::parse($loanRequest->loan->tanggal_jatuh_tempo)->format('d M Y')); ?>

                            <?php elseif($loanRequest->tanggal_pinjam && $loanRequest->durasi_peminjaman): ?>
                                <?php echo e(\Carbon\Carbon::parse($loanRequest->tanggal_pinjam)->addDays($loanRequest->durasi_peminjaman)->format('d M Y')); ?>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </strong>
                    </div>
                </div>

                <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 15px;">
                    <?php if($loanRequest->categories->count() > 0): ?>
                        <div>
                            <span
                                style="color: var(--text-muted); font-size: 13px; font-weight: 600; display: block; margin-bottom: 8px;">Tema
                                / Kategori Buku yang Dipilih:</span>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                <?php $__currentLoopData = $loanRequest->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        style="background: var(--light-lavender); color: var(--primary-purple); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 30px; border: 1px solid rgba(0, 119, 182, 0.15);">
                                        <?php echo e($cat->nama); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($loanRequest->status === 'approved' && $loanRequest->loan): ?>
                        <div class="glass-card" style="padding: 25px; margin-top: 25px;">
                            <h3
                                style="font-size: 16px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; border-left: 4px solid #10b981; padding-left: 10px;">
                                Buku yang Berhasil Dipinjam
                            </h3>

                            <table class="table" style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #e5e7eb;">
                                        <th
                                            style="padding: 10px; text-align: left; color: var(--text-muted); font-size: 13px;">
                                            No</th>
                                        <th
                                            style="padding: 10px; text-align: left; color: var(--text-muted); font-size: 13px;">
                                            Judul Buku</th>
                                        <th
                                            style="padding: 10px; text-align: center; color: var(--text-muted); font-size: 13px;">
                                            Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $loanRequest->loan->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr style="border-bottom: 1px solid #f3f4f6;">
                                            <td style="padding: 12px; font-size: 14px;"><?php echo e($loop->iteration); ?></td>
                                            <td style="padding: 12px; font-size: 14px; font-weight: 600;">
                                                <?php echo e($item->book->judul); ?></td>
                                            <td style="padding: 12px; font-size: 14px; text-align: center;">
                                                <?php echo e($item->qty); ?>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                    <?php if($loanRequest->surat_pengajuan): ?>
                        <div style="margin-top: 10px;">
                            <a href="<?php echo e(asset('storage/' . $loanRequest->surat_pengajuan)); ?>" target="_blank"
                                class="btn-detail" style="display: inline-flex; align-items: center; gap: 8px;">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                                Buka Surat Pengajuan (PDF)
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-actions"
                style="margin-top: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <a href="<?php echo e(route('user.loan_requests.index')); ?>" class="btn-secondary">
                    &larr; Kembali ke Daftar
                </a>

                <?php if($loanRequest->status === 'draft'): ?>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        
                        <form action="<?php echo e(route('user.loan_requests.destroy', $loanRequest->loan_request_id)); ?>"
                            method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus draft ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-outline-danger"
                                style="padding: 9px 16px; border-radius: 8px; border: 1px solid #dc3545; color: #dc3545; background: transparent; cursor: pointer;">
                                Hapus Draft
                            </button>
                        </form>

                        
                        <a href="<?php echo e(route('user.peminjaman.editDraft', $loanRequest->loan_request_id)); ?>"
                            class="btn btn-outline-primary"
                            style="padding: 9px 16px; border-radius: 8px; border: 1px solid var(--primary-purple); color: var(--primary-purple); text-decoration: none;">
                            Edit / Lanjutkan
                        </a>

                        
                        <form action="<?php echo e(route('user.peminjaman.submitDraft', $loanRequest->loan_request_id)); ?>"
                            method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin mengajukan permohonan ini secara resmi?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary"
                                style="padding: 9px 18px; border-radius: 8px; background: var(--primary-purple); color: white; border: none; cursor: pointer;">
                                Kirim Pengajuan
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>


    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/frontend/user/peminjaman/show.blade.php ENDPATH**/ ?>