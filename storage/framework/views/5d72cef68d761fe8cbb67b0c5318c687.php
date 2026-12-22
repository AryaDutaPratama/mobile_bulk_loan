

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1>Peminjaman Buku</h1>
        <a href="<?php echo e(route('user.peminjaman.step1')); ?>" class="btn-primary">
            + Ajukan Peminjaman
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $loanRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($item->nama_lengkap ?? '-'); ?></td>

                            
                            <td>
                                <?php if(optional($item->loan)->tanggal_pinjam): ?>
                                    
                                    <?php echo e(\Carbon\Carbon::parse($item->loan->tanggal_pinjam)->format('d M Y')); ?>

                                <?php elseif($item->tanggal_pinjam): ?>
                                    
                                    <?php echo e(\Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y')); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            
                            <td>
                                <?php if(optional($item->loan)->tanggal_jatuh_tempo): ?>
                                    
                                    <?php echo e(\Carbon\Carbon::parse($item->loan->tanggal_jatuh_tempo)->format('d M Y')); ?>

                                <?php elseif($item->tanggal_pinjam && $item->durasi_peminjaman): ?>
                                    
                                    <?php echo e(\Carbon\Carbon::parse($item->tanggal_pinjam)->addDays($item->durasi_peminjaman)->format('d M Y')); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            
                            <td>
                                <?php
                                    $statusText = strtoupper($item->status);
                                    $statusClass = $item->status;

                                    if ($item->status === 'approved' && $item->loan) {
                                        if ($item->loan->status === 'on_loan') {
                                            $statusText = 'SEDANG DIPINJAM';
                                            $statusClass = 'on-loan';
                                        } elseif ($item->loan->status === 'returned') {
                                            $statusText = 'DIKEMBALIKAN';
                                            $statusClass = 'returned';
                                        }
                                    }
                                ?>

                                <span class="badge badge-<?php echo e($statusClass); ?>">
                                    <?php echo e($statusText); ?>

                                </span>

                                
                                <?php if($item->status === 'rejected' && $item->alasan_penolakan): ?>
                                    <div style="margin-top: 6px; max-width: 200px; white-space: normal;">
                                        <a href="<?php echo e(route('user.loan_requests.show', $item->loan_request_id)); ?>" style="text-decoration: none;">
                                            <small style="color: #dc3545; font-weight: 500; display: block; line-height: 1.3;">
                                                Catatan: <?php echo e(Str::limit($item->alasan_penolakan, 45)); ?> 
                                                <span style="text-decoration: underline; font-size: 11px;">(Lihat)</span>
                                            </small>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </td>

                            
                            
                            <td style="white-space: nowrap;">
                                <a href="<?php echo e(route('user.loan_requests.show', $item->loan_request_id)); ?>"
                                    class="btn-detail">
                                    Detail
                                </a>

                                
                                <?php if($item->status === 'pending'): ?>
                                    <form action="<?php echo e(route('user.loan_requests.destroy', $item->loan_request_id)); ?>"
                                        method="POST" style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" align="center" style="padding: 20px;">
                                Belum ada pengajuan peminjaman
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/frontend/user/peminjaman/index.blade.php ENDPATH**/ ?>