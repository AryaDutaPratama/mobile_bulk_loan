

<?php $__env->startSection('content'); ?>
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="margin: 0;">Riwayat & Laporan</h1>
            <p style="margin: 5px 0 0 0; color: #6c757d;">Daftar peminjaman selesai & fitur cetak laporan sirkulasi</p>
        </div>
        <div style="display: flex; gap: 10px;">
            
            <a href="<?php echo e(route('sirkulasi.returns.export_excel', request()->all())); ?>" class="btn btn-success"
                style="font-weight: bold; display: flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa fa-file-excel"></i> Export Excel
            </a>
            
            <button type="button" data-bs-toggle="modal" data-bs-target="#modalPilihanPdf" class="btn btn-danger"
                style="font-weight: bold; display: flex; align-items: center; gap: 8px; border: none;">
                <i class="fa fa-file-pdf"></i> Cetak Laporan PDF
            </button>
        </div>
    </div>

    
    <div class="card-form"
        style="margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef;">
        <form method="GET" action="<?php echo e(route('sirkulasi.returns.history')); ?>"
            style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">

            
            <div style="flex: 1; min-width: 250px;">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                    placeholder="Cari ID, Peminjam, Instansi, atau Nama Admin..." class="search-input"
                    style="width: 100%; margin: 0;">
            </div>

            
            <div>
                <select name="bulan" class="search-input" style="width: 160px; margin: 0;">
                    <option value="">-- Semua Bulan --</option>
                    <?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(str_pad($m, 2, '0', STR_PAD_LEFT)); ?>"
                            <?php echo e(request('bulan') == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : ''); ?>>
                            <?php echo e(\Carbon\Carbon::create()->month($m)->translatedFormat('F')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
            <div>
                <select name="tahun" class="search-input" style="width: 140px; margin: 0;">
                    <option value="">-- Semua Tahun --</option>
                    <?php $currentYear = date('Y'); ?>
                    <?php for($i = $currentYear; $i >= $currentYear - 3; $i--): ?>
                        <option value="<?php echo e($i); ?>" <?php echo e(request('tahun') == $i ? 'selected' : ''); ?>>
                            <?php echo e($i); ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-primary" style="margin: 0;"><i class="fa fa-filter"></i> Filter</button>
                <a href="<?php echo e(route('sirkulasi.returns.history')); ?>" class="btn-secondary" style="margin: 0;">Reset</a>
            </div>
        </form>
    </div>

    
    <div class="table-card">
        <table class="table" style="width: 100%;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th width="5%">No</th>
                    <th>ID Peminjaman</th>
                    <th>Nama Peminjam</th>
                    <th>Instansi</th>
                    <th style="text-align: center;">Total Buku</th>
                    <th>Tanggal Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        
                        <td align="center"><?php echo e($loans->firstItem() + $loop->index); ?></td>
                        <td><strong>LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></strong></td>
                        <td><?php echo e($loan->loanRequest->nama_lengkap ?? '-'); ?></td>
                        <td><?php echo e($loan->loanRequest->nama_instansi ?: 'Individu / Pribadi'); ?></td>
                        <td align="center">
                            <span
                                style="background: #e9ecef; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 13px;">
                                <?php echo e($loan->items->sum('qty')); ?>

                            </span>
                        </td>
                        <td><?php echo e(\Carbon\Carbon::parse($loan->tanggal_kembali ?? $loan->updated_at)->format('d M Y')); ?></td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?php echo e(route('sirkulasi.returns.show', $loan->loan_id)); ?>" class="btn-detail"
                                    style="padding: 5px 12px; background: #e0f2fe; color: #0369a1; text-decoration: none; border-radius: 4px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    Detail
                                </a>
                                <a target="_blank" href="<?php echo e(route('sirkulasi.returns.cetak_bukti', $loan->loan_id)); ?>"
                                    style="padding: 5px 12px; background: #fee2e2; color: #dc2626; border: 1px solid rgba(220, 38, 38, 0.15); text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"
                                    title="Cetak Bukti">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                        <path
                                            d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                        </path>
                                        <rect x="6" y="14" width="12" height="8"></rect>
                                    </svg>
                                    Cetak Bukti
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" align="center" style="padding: 30px; color: #6c757d;">
                            <i class="fa fa-folder-open" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                            Belum ada riwayat pengembalian untuk periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        
        <?php if($loans->hasPages()): ?>
            <div
                style="margin-top: 20px; padding: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-top: 1px solid #f1f5f9; background: #fff; border-radius: 0 0 8px 8px;">

                
                <div style="color: #64748b; font-size: 14px;">
                    Menampilkan <strong><?php echo e($loans->firstItem() ?? 0); ?></strong> hingga
                    <strong><?php echo e($loans->lastItem() ?? 0); ?></strong> dari <strong><?php echo e($loans->total()); ?></strong> riwayat
                    laporan
                </div>

                
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    
                    <?php $__currentLoopData = $loans->appends(request()->query())->linkCollection(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($link['active']): ?>
                            <span
                                style="padding: 6px 12px; background: #0284c7; color: white; border: 1px solid #0284c7; border-radius: 6px; font-weight: 600; font-size: 13px; box-shadow: 0 2px 4px rgba(2, 132, 199, 0.2);">
                                <?php echo str_replace(['&laquo; Previous', 'Next &raquo;'], ['&laquo; Prev', 'Next &raquo;'], $link['label']); ?>

                            </span>
                        <?php elseif($link['url'] === null): ?>
                            <span
                                style="padding: 6px 12px; background: #f8fafc; color: #94a3b8; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; cursor: not-allowed;">
                                <?php echo str_replace(['&laquo; Previous', 'Next &raquo;'], ['&laquo; Prev', 'Next &raquo;'], $link['label']); ?>

                            </span>
                        <?php else: ?>
                            <a href="<?php echo e($link['url']); ?>"
                                style="padding: 6px 12px; background: white; color: #475569; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 500; transition: all 0.2s ease;"
                                onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='white'">
                                <?php echo str_replace(['&laquo; Previous', 'Next &raquo;'], ['&laquo; Prev', 'Next &raquo;'], $link['label']); ?>

                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

            </div>
        <?php endif; ?>
    </div>
    
    <div class="modal fade" id="modalPilihanPdf" tabindex="-1" aria-labelledby="modalPilihanPdfLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content"
                style="border-radius: 16px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 20px 24px;">
                    <h5 class="modal-title" id="modalPilihanPdfLabel"
                        style="font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-print" style="color: #dc2626;"></i> Pilih Jenis Laporan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="padding: 30px 24px; text-align: center;">
                    <p style="color: #64748b; margin-bottom: 25px; font-size: 15px;">Silakan pilih dokumen laporan yang
                        ingin Anda cetak dalam format PDF. Filter pencarian akan otomatis diterapkan pada laporan.</p>

                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        
                        <a target="_blank" href="<?php echo e(route('sirkulasi.returns.cetak_pdf', request()->all())); ?>"
                            class="btn"
                            style="background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; padding: 14px; border-radius: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; transition: all 0.2s ease;"
                            onmouseover="this.style.background='#e0e7ff'" onmouseout="this.style.background='#eef2ff'">
                            <i class="fa fa-check-circle" style="font-size: 20px;"></i>
                            Cetak Laporan Peminjaman Selesai
                        </a>

                        
                        <a target="_blank" href="<?php echo e(route('sirkulasi.returns.cetak_pdf_penolakan', request()->all())); ?>"
                            class="btn"
                            style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 14px; border-radius: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; transition: all 0.2s ease;"
                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">
                            <i class="fa fa-ban" style="font-size: 20px;"></i>
                            Cetak Riwayat Penolakan
                        </a>
                    </div>
                </div>

                <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 16px 24px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">Batal</button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/returns/history.blade.php ENDPATH**/ ?>