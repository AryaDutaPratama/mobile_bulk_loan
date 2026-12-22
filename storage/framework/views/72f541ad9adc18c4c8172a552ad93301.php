

<?php $__env->startSection('content'); ?>
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="margin: 0;">Peminjaman Aktif</h1>
            <p style="margin: 5px 0 0 0; color: #6c757d;">Daftar peminjaman yang sedang berjalan</p>
        </div>
    </div>

    
    <div class="table-card"
        style="margin-bottom: 20px; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff;">
        <form method="GET" action="<?php echo e(route('sirkulasi.returns.index')); ?>" class="filter-form"
            style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 250px;">
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>"
                    placeholder="Cari ID Peminjaman, Nama, atau Instansi..." class="search-input"
                    style="width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: all 0.3s; box-sizing: border-box;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#9ca3af" stroke-width="2"
                    style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%);">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <button type="submit" class="btn-primary"
                style="border-radius: 10px; padding: 12px 24px; margin: 0;">Cari</button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('sirkulasi.returns.index')); ?>" class="btn-secondary"
                    style="border-radius: 10px; padding: 12px 20px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; margin: 0;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-card" style="border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; overflow-x: auto;">
        <table class="table" style="width: 100%; min-width: 900px; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th width="5%" style="padding: 12px 15px; text-align: center;">#</th>
                    <th width="10%" style="padding: 12px 15px;">ID Transaksi</th>
                    <th width="15%" style="padding: 12px 15px;">Instansi</th>
                    <th width="15%" style="padding: 12px 15px;">Peminjam</th>
                    <th width="10%" style="padding: 12px 15px; text-align: center;">Tgl Pinjam</th>
                    <th width="10%" style="padding: 12px 15px; text-align: center;">Jatuh Tempo</th>
                    <th width="10%" style="padding: 12px 15px; text-align: center;">Total Buku</th>
                    <th width="5%" style="padding: 12px 15px; text-align: center;">Status</th>
                    <th width="20%" style="padding: 12px 15px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;"
                        onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                        <td align="center" style="padding: 15px;"><?php echo e($index + 1); ?></td>

                        <td style="padding: 15px;">
                            <strong
                                style="color: var(--primary-purple);">LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></strong>
                        </td>

                        <td style="padding: 15px; color: #475569; font-size: 13.5px;">
                            <?php echo e($loan->loanRequest->nama_instansi ?: 'Individu / Pribadi'); ?>

                        </td>

                        <td style="padding: 15px;">
                            <span
                                style="font-weight: 600; color: #1e293b; font-size: 14px;"><?php echo e($loan->loanRequest->nama_lengkap); ?></span>
                        </td>

                        
                        <td align="center" style="padding: 15px; color: #64748b; font-size: 13px;">
                            <?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y')); ?>

                        </td>

                        
                        <td align="center" style="padding: 15px; font-size: 13px;">
                            <?php
                                // Mengecek apakah hari ini sudah melewati tanggal jatuh tempo (Dihitung mulai dari jam 00:00)
                                $isOverdue =
                                    \Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->startOfDay()->isPast() &&
                                    !\Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->isToday();
                            ?>

                            <strong style="<?php echo e($isOverdue ? 'color: #dc2626;' : 'color: #334155;'); ?>">
                                <?php echo e(\Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->format('d M Y')); ?>

                            </strong>

                            <?php if($isOverdue): ?>
                                <div style="margin-top: 4px;">
                                    <span
                                        style="background: #fee2e2; color: #dc2626; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Terlambat</span>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td align="center" style="padding: 15px;">
                            <span
                                style="background: #f1f5f9; color: #334155; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 13px;">
                                <?php echo e($loan->items->sum('qty')); ?> Buku
                            </span>
                        </td>

                        <td align="center" style="padding: 15px;">
                            <span class="badge on_loan"
                                style="background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                Aktif
                            </span>
                        </td>

                        <td align="center" style="padding: 15px;">
                            <div style="display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;">

                                
                                <?php if($loan->bast_admin): ?>
                                    <a href="<?php echo e(asset('storage/' . $loan->bast_admin)); ?>" target="_blank"
                                        class="btn-success"
                                        style="padding: 6px 10px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; text-decoration: none;">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <polyline points="10 9 9 9 8 9"></polyline>
                                        </svg>
                                        BAST
                                    </a>
                                <?php endif; ?>

                                
                                <a href="<?php echo e(route('sirkulasi.returns.cetak', $loan->loan_id)); ?>" target="_blank"
                                    class="btn-secondary"
                                    style="padding: 6px 10px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; text-decoration: none;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polygon points="6 9 6 2 18 2 18 9"></polygon>
                                        <path
                                            d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                        </path>
                                        <rect x="6" y="14" width="12" height="8"></rect>
                                    </svg>
                                    Cetak
                                </a>

                                
                                <a href="<?php echo e(route('sirkulasi.returns.step1', $loan->loan_id)); ?>" class="btn-primary"
                                    style="padding: 6px 10px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px; text-decoration: none;">
                                    Kembalikan
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" align="center" style="padding: 40px; color: #6c757d;">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#cbd5e1"
                                stroke-width="1.5" style="margin-bottom: 12px;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 8 12 12 14 14"></polyline>
                            </svg><br>
                            <span style="font-size: 14px; color: #94a3b8;">Tidak ada peminjaman aktif saat ini.</span>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/returns/index.blade.php ENDPATH**/ ?>