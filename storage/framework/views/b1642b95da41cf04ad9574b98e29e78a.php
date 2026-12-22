

<?php $__env->startSection('title', 'Dashboard Peminjam'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $activeLoans = auth()
            ->user()
            ->loanRequests()
            ->where('status', 'approved')
            ->whereHas('loan', function ($query) {
                $query->where('status', 'on_loan');
            })
            ->with('loan')
            ->get();
    ?>

    <div class="dashboard-header">
        <div class="header-left">
            <h1 class="welcome-title">Dashboard Utama</h1>
            <p class="welcome-subtitle">Selamat datang kembali di panel layanan sirkulasi Perpustakaan.</p>
        </div>
    </div>

    <?php if($activeLoans->count() > 0): ?>
        <div class="deadlines-container" style="margin-bottom: 25px; display: flex; flex-direction: column; gap: 15px;">
            <?php $__currentLoopData = $activeLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activeLoan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($activeLoan->loan && $activeLoan->loan->tanggal_jatuh_tempo): ?>
                    <div class="loan-deadline-card glass-card"
                        data-deadline="<?php echo e($activeLoan->loan->tanggal_jatuh_tempo); ?> 23:59:59"
                        data-id="countdown-<?php echo e($activeLoan->loan_id); ?>">
                        <div class="deadline-icon">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div class="deadline-details">
                            <div class="deadline-title">Peringatan Batas Waktu Pengembalian!</div>
                            <div class="deadline-text">
                                Peminjaman buku atas nama <strong><?php echo e($activeLoan->nama_lengkap); ?></strong> sedang aktif.
                                Harus dikembalikan paling lambat: <span
                                    class="deadline-date"><?php echo e(\Carbon\Carbon::parse($activeLoan->loan->tanggal_jatuh_tempo)->format('d M Y')); ?></span>
                            </div>
                            <div class="deadline-timer" id="countdown-<?php echo e($activeLoan->loan_id); ?>">
                                Sisa waktu: <strong class="timer-countdown">Menghitung...</strong>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <!-- STATS CARDS -->
    <div class="stats-grid">
        <div class="stat-card glass-card">
            <div class="stat-icon purple">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </div>
            <div class="stat-info">
                <h3>Total Pengajuan</h3>
                <p class="stat-number"><?php echo e(auth()->user()->loanRequests()->count()); ?></p>
            </div>
        </div>
        <div class="stat-card glass-card">
            <div class="stat-icon yellow">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
            <div class="stat-info">
                <h3>Menunggu Persetujuan</h3>
                <p class="stat-number"><?php echo e(auth()->user()->loanRequests()->where('status', 'pending')->count()); ?></p>
            </div>
        </div>
        <div class="stat-card glass-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div class="stat-info">
                <h3>Pengajuan Disetujui</h3>
                <p class="stat-number"><?php echo e(auth()->user()->loanRequests()->where('status', 'approved')->count()); ?></p>
            </div>
        </div>
    </div>

    <div class="main-dashboard-grid">
        <!-- WELCOME HERO -->
        <div class="welcome-hero-card glass-card">
            <div class="hero-content">
                <h2>Layanan Pinjam Pakai Buku</h2>
                <p>Website ini disediakan untuk memudahkan Anda mengajukan, memantau, dan melihat riwayat peminjaman buku
                    perpustakaan secara online, cepat, transparan, dan tertata.</p>
                <div class="hero-actions">
                    <a href="<?php echo e(route('user.loan_requests.index')); ?>" class="action-btn-primary">
                        Mulai Pengajuan
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            style="margin-left: 6px; vertical-align: middle;">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="hero-illustration">
                <div class="ill-circle"></div>
                <div class="ill-book">📖</div>
            </div>
        </div>

        <!-- INFO SECTION -->
        <div class="info-section-grid">
            <div class="info-content-card glass-card">
                <div class="info-header">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="info-header-icon">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <h2>Informasi Penting</h2>
                </div>

                <div class="info-body-grid">
                    <div class="info-card-text">
                        <h3>Contoh Surat Permohonan Peminjaman</h3>
                        <p>Sebelum mengajukan peminjaman buku, pemohon diwajibkan menyiapkan surat permohonan resmi dari
                            instansi terkait. Surat ini digunakan sebagai syarat administrasi utama pada tahap akhir
                            pengajuan.</p>

                        <div style="margin-bottom: 20px;">
                            <a href="<?php echo e(asset('images/surat permohonan pinjam.jpg')); ?>" target="_blank"
                                class="btn-primary"
                                style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Lihat / Unduh Contoh Surat
                            </a>
                        </div>

                        <div class="guideline-steps">
                            <h4>3 Langkah Mudah Pinjam Buku:</h4>
                            <ul>
                                <li>
                                    <span class="step-num">1</span>
                                    <span>Isi Formulir Data Diri & Instansi</span>
                                </li>
                                <li>
                                    <span class="step-num">2</span>
                                    <span>Tentukan Kategori & Jadwal Pinjam</span>
                                </li>
                                <li>
                                    <span class="step-num">3</span>
                                    <span>Upload Surat & Tunggu Verifikasi Admin</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="info-card-media">
                        <a href="<?php echo e(asset('images/surat permohonan pinjam.jpg')); ?>" target="_blank"
                            style="width: 100%; display: flex; justify-content: center; text-decoration: none;">
                            <div class="image-wrapper">
                                <img src="<?php echo e(asset('images/surat permohonan pinjam.jpg')); ?>"
                                    alt="Contoh Surat Permohonan">
                                <div class="image-overlay">
                                    <span>Klik untuk memperbesar 🔍</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const countdownElements = document.querySelectorAll('.loan-deadline-card');

                countdownElements.forEach(function(card) {
                    const deadlineStr = card.getAttribute('data-deadline');
                    const targetId = card.getAttribute('data-id');
                    const timerContainer = document.getElementById(targetId);

                    if (!deadlineStr || !timerContainer) return;

                    const deadlineTime = new Date(deadlineStr).getTime();

                    function updateCountdown() {
                        const now = new Date().getTime();
                        const difference = deadlineTime - now;

                        if (difference <= 0) {
                            timerContainer.innerHTML =
                                '<span style="color: #dc2626; font-weight: bold;">TENGGAT WAKTU TELAH HABIS! Harap segera kembalikan buku.</span>';
                            return;
                        }

                        const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((difference % (1000 * 60)) / 1000);

                        let countdownStr = 'Sisa waktu: ';
                        if (days > 0) {
                            countdownStr += `<strong class="time-num">${days}</strong> hari `;
                        }
                        countdownStr +=
                            `<strong class="time-num">${hours.toString().padStart(2, '0')}</strong> jam `;
                        countdownStr +=
                            `<strong class="time-num">${minutes.toString().padStart(2, '0')}</strong> menit `;
                        countdownStr +=
                            `<strong class="time-num">${seconds.toString().padStart(2, '0')}</strong> detik`;

                        timerContainer.innerHTML = countdownStr;
                    }

                    updateCountdown();
                    setInterval(updateCountdown, 1000);
                });
            });
        </script>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.user.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/frontend/user/dashboard.blade.php ENDPATH**/ ?>