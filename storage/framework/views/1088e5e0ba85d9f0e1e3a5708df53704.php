

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="<?php echo e(route('sirkulasi.returns.index')); ?>" class="text-decoration-none text-muted d-inline-flex align-items-center mb-2 returns-back-link">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Sirkulasi
        </a>
        <h1 class="h3 mb-1 text-dark returns-title">Proses Pengembalian Buku</h1>
        <p class="text-muted mb-0 returns-subtitle">Langkah 1: Verifikasi kecocokan identitas peminjam</p>
    </div>
</div>


<div class="stepper mb-4">
    <div class="step active">
        <div class="circle">1</div>
        <span>Verifikasi Data</span>
    </div>
    <div class="line"></div>
    <div class="step">
        <div class="circle">2</div>
        <span>Cek Kondisi Buku</span>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-7">
        
        <div class="card-form mb-4 returns-card">
            <div class="d-flex align-items-center mb-4">
                <div class="returns-icon-wrapper">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
                <div>
                    <h4 class="mb-0 text-dark returns-card-title">Data Diri Pemohon</h4>
                    <p class="text-muted mb-0 returns-card-subtitle">Informasi pribadi penanggung jawab peminjaman</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="p-3 returns-info-box">
                        <span class="text-muted d-block mb-1 returns-info-label">Nama Lengkap</span>
                        <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->nama_lengkap ?? $loan->loanRequest->user->name); ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 returns-info-box">
                        <span class="text-muted d-block mb-1 returns-info-label">No. Identitas (NIK/KTP)</span>
                        <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->no_identitas ?? '-'); ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 returns-info-box">
                        <span class="text-muted d-block mb-1 returns-info-label">Nomor HP / WhatsApp</span>
                        <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->no_hp ?? '-'); ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 returns-info-box">
                        <span class="text-muted d-block mb-1 returns-info-label">Email Aktif</span>
                        <span class="text-dark returns-info-value-email"><?php echo e($loan->loanRequest->email_peminjam ?? $loan->loanRequest->user->email); ?></span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card-form returns-card">
            <div class="d-flex align-items-center mb-4">
                <div class="returns-icon-wrapper">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                        <line x1="9" y1="22" x2="9" y2="16"></line>
                        <line x1="15" y1="22" x2="15" y2="16"></line>
                        <line x1="9" y1="16" x2="15" y2="16"></line>
                        <path d="M8 6h2v2H8V6zm4 0h2v2h-2V6zm4 0h2v2h-2V6zm-8 4h2v2H8v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2zm-8 4h2v2H8v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="mb-0 text-dark returns-card-title">Profil Instansi</h4>
                    <p class="text-muted mb-0 returns-card-subtitle">Asal lembaga pemohon yang meminjam buku</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="p-3 returns-info-box">
                        <span class="text-muted d-block mb-1 returns-info-label">Nama Instansi</span>
                        <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->nama_instansi ?: 'Individu / Pribadi'); ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 returns-info-box">
                        <span class="text-muted d-block mb-1 returns-info-label">Jenis Instansi</span>
                        <span class="text-dark returns-info-value"><?php echo e($loan->loanRequest->jenis_instansi ?: '-'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-lg-5">
        <div class="card-form h-100 returns-card-sidebar">
            <div>
                <div class="d-flex align-items-center mb-4">
                    <div class="returns-icon-wrapper">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h4 class="mb-0 text-dark returns-card-title">Detail Peminjaman</h4>
                        <p class="text-muted mb-0 returns-card-subtitle">Informasi sirkulasi dan status keterlambatan</p>
                    </div>
                </div>

                
                <?php
                \Carbon\Carbon::setLocale('id');
                $jatuhTempo = \Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->startOfDay();
                $sekarang = \Carbon\Carbon::now()->startOfDay();
                $selisihHari = $sekarang->diffInDays($jatuhTempo, false);

                $badgeColor = '#10b981';
                $badgeBg = 'rgba(16, 185, 129, 0.08)';
                $badgeText = 'Aman (Sisa ' . intval($selisihHari) . ' Hari)';

                if ($selisihHari < 0) {
                    $badgeColor = '#ef4444';
                    $badgeBg = 'rgba(239, 68, 68, 0.08)';
                    $badgeText = 'Terlambat ' . abs(intval($selisihHari)) . ' Hari';
                } elseif ($selisihHari == 0) {
                    $badgeColor = '#f59e0b';
                    $badgeBg = 'rgba(245, 158, 11, 0.08)';
                    $badgeText = 'Jatuh Tempo Hari Ini';
                }
                ?>

                    <div class="row g-3">
                    <div class="col-12">
                        <div class="p-3 returns-info-box d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted d-block mb-1 returns-info-label">ID Transaksi</span>
                                <span class="text-dark returns-transaction-id">LOAN-<?php echo e(str_pad($loan->id, 4, '0', STR_PAD_LEFT)); ?></span>
                            </div>
                            <div style="background: <?php echo e($badgeBg); ?>; color: <?php echo e($badgeColor); ?>;" class="returns-badge-custom">
                                <?php if($selisihHari < 0): ?>
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                <?php elseif($selisihHari == 0): ?>
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                <?php else: ?>
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                <?php endif; ?>
                                <?php echo e($badgeText); ?>

                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Tanggal Pinjam</span>
                            <span class="text-dark returns-info-value"><?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('d M Y')); ?></span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 returns-info-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Tanggal Jatuh Tempo</span>
                            <span class="text-dark returns-info-value"><?php echo e($jatuhTempo->translatedFormat('d M Y')); ?></span>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 returns-highlight-box">
                            <span class="text-muted d-block mb-1 returns-info-label">Total Buku Dipinjam</span>
                            <span class="text-dark returns-highlight-value"><?php echo e($loan->items->sum('qty')); ?> <span class="returns-highlight-unit">Eksemplar</span></span>
                        </div>
                    </div>
            </div>
        </div>

        
        <div class="d-flex justify-content-between align-items-center p-4" style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; margin-top: 24px;">
            <a href="<?php echo e(route('sirkulasi.returns.index')); ?>" class="btn btn-secondary d-inline-flex align-items-center"
                style="display:inline-flex; align-items:center; gap:6px; background:rgba(0,119,182,0.06); color:var(--primary-purple); border:1px solid rgba(0,119,182,0.15); padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 14px; transition:all 0.3s; height:46px; box-sizing:border-box;"
                onmouseover="this.style.background='rgba(0,119,182,0.12)'; this.style.borderColor='var(--primary-purple)';"
                onmouseout="this.style.background='rgba(0,119,182,0.06)'; this.style.borderColor='rgba(0,119,182,0.15)';">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali
            </a>

            <form action="<?php echo e(route('sirkulasi.returns.step2')); ?>" method="GET" class="m-0">
                <input type="hidden" name="loan_id" value="<?php echo e($loan->loan_id); ?>">
                <button type="submit" class="btn btn-primary d-inline-flex align-items-center"
                    style="padding: 12px 28px; border-radius: 12px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-purple)); border: none; box-shadow: 0 4px 14px rgba(0, 119, 182, 0.3); color: white; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; height: 46px; box-sizing: border-box;">
                    Lanjut Cek Fisik Buku
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="ms-1">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>
        </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/returns/step1.blade.php ENDPATH**/ ?>