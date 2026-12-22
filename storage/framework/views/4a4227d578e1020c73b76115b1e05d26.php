<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin Perpustakaan</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.x.x/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="admin-wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        
        <aside class="sidebar">
            <div class="logo">
                LAYANAN PINJAM PAKAI PERPUSTAKAAN
            </div>

            <ul class="menu">
                <li>
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                        class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <svg class="menu-icon" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                
                <li
                    class="has-dropdown <?php echo e(request()->routeIs('admin.books') || request()->routeIs('admin.categories') ? 'active' : ''); ?>">
                    <a href="#" class="dropdown-toggle">
                        <div style="display: flex; align-items: center;">
                            <svg class="menu-icon" width="20" height="20" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                            <span>Manajemen Buku</span>
                        </div>
                        <span class="arrow">▾</span>
                    </a>
                    <ul class="dropdown">
                        <li><a href="<?php echo e(route('admin.books')); ?>"
                                class="<?php echo e(request()->routeIs('admin.books') ? 'active' : ''); ?>">Data Buku</a></li>
                        <li><a href="<?php echo e(route('admin.categories')); ?>"
                                class="<?php echo e(request()->routeIs('admin.categories') ? 'active' : ''); ?>">Kategori Buku</a>
                        </li>
                    </ul>
                </li>

                
                <li class="has-dropdown <?php echo e(request()->routeIs('sirkulasi.*') ? 'active' : ''); ?>">
                    <a href="#" class="dropdown-toggle">
                        <div style="display: flex; align-items: center;">
                            <svg class="menu-icon" width="20" height="20" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            <span>Sirkulasi</span>
                        </div>
                        <span class="arrow">▾</span>
                    </a>
                    <ul class="dropdown">
                        <li>
                            <a href="<?php echo e(route('sirkulasi.approvals.index')); ?>"
                                class="<?php echo e(request()->routeIs('sirkulasi.approvals.*') ? 'active' : ''); ?>">
                                Verifikasi Permohonan
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('sirkulasi.returns.index')); ?>"
                                class="<?php echo e(request()->routeIs('sirkulasi.returns.index') || request()->routeIs('sirkulasi.returns.step*') ? 'active' : ''); ?>">
                                Peminjaman Aktif & Pengembalian
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('sirkulasi.returns.history')); ?>"
                                class="<?php echo e(request()->routeIs('sirkulasi.returns.history') ? 'active' : ''); ?>">
                                Riwayat Selesai & Laporan
                            </a>
                        </li>
                    </ul>
                </li>

                
                <?php if(auth('admin')->check() && auth('admin')->user()->role === 'super_admin'): ?>
                    <li>
                        <a href="<?php echo e(route('admin.management.index')); ?>"
                            class="<?php echo e(request()->routeIs('admin.management.*') ? 'active' : ''); ?>">
                            <svg class="menu-icon" width="20" height="20" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span>Manajemen Admin</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li>
                    <a href="<?php echo e(route('admin.akun_pengguna.index')); ?>"
                        class="sidebar-link <?php echo e(request()->routeIs('admin.akun_pengguna.*') ? 'active' : ''); ?>">
                        <svg class="menu-icon" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </a>
                </li>
                
                <li style="margin-top: 15px;">
                    <form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="sidebar-logout-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-logout-btn"
                            style="width: 100%; display: flex; align-items: center; justify-content: flex-start; background: transparent; border: none; color: #64748b; font-weight: 600; padding: 12px 15px; cursor: pointer; border-radius: 8px; transition: 0.3s; padding-left: 15px;">
                            <svg class="menu-icon" width="20" height="20" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24" style="margin-right: 10px;">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <main class="content">

            
            <header class="admin-header">
                <div class="header-left" style="display: flex; align-items: center;">
                    <button class="menu-toggle" id="menuToggle">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <span class="header-greeting">
                        Halo, <strong
                            style="color: var(--text-dark);"><?php echo e(auth('admin')->check() ? auth('admin')->user()->name : (auth()->check() ? auth()->user()->name : 'Admin')); ?></strong>
                        <span class="badge-role"
                            style="background: rgba(0, 119, 182, 0.08); color: var(--primary-purple); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; margin-left: 8px; text-transform: uppercase;">
                            <?php echo e(auth('admin')->check() ? auth('admin')->user()->role : (auth()->check() && auth()->user()->role ? auth()->user()->role : 'Admin')); ?>

                        </span>
                    </span>
                </div>
                <div class="header-right">

                    
                    <?php
                        $sekarang = \Carbon\Carbon::now();
                        $batasHampir = \Carbon\Carbon::now()->addDays(2); // Peringatan H-2

                        // 1. Permohonan Baru
                        $notifBaru = \App\Models\LoanRequest::where('status', 'pending')->get();

                        // 2. Hampir Jatuh Tempo
                        $notifHampir = \App\Models\Loan::with('loanRequest')
                            ->where('status', 'on_loan')
                            ->whereDate('tanggal_jatuh_tempo', '>=', $sekarang->toDateString())
                            ->whereDate('tanggal_jatuh_tempo', '<=', $batasHampir->toDateString())
                            ->get();

                        // 3. Terlambat
                        $notifTelat = \App\Models\Loan::with('loanRequest')
                            ->where('status', 'on_loan')
                            ->whereDate('tanggal_jatuh_tempo', '<', $sekarang->toDateString())
                            ->get();

                        $totalNotif = $notifBaru->count() + $notifHampir->count() + $notifTelat->count();
                    ?>

                    <style>
                        .notif-wrapper {
                            position: relative;
                            z-index: 1050;
                        }

                        .notif-btn {
                            background: #fff;
                            border: 1px solid #dee2e6;
                            padding: 8px 12px;
                            border-radius: 8px;
                            cursor: pointer;
                            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                            font-size: 18px;
                            position: relative;
                            color: #495057;
                            transition: 0.2s;
                        }

                        .notif-btn:hover {
                            background: #f8f9fa;
                            border-color: #c6c8ca;
                        }

                        .notif-badge {
                            position: absolute;
                            top: -5px;
                            right: -8px;
                            background: #dc3545;
                            color: white;
                            border-radius: 50%;
                            padding: 2px 6px;
                            font-size: 11px;
                            font-weight: bold;
                            border: 2px solid white;
                            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
                        }

                        .notif-dropdown {
                            display: none;
                            position: absolute;
                            right: 0;
                            top: 50px;
                            width: 340px;
                            background: white;
                            border: 1px solid #e9ecef;
                            border-radius: 10px;
                            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                            overflow: hidden;
                        }

                        .notif-header {
                            background: #f8f9fa;
                            padding: 12px 15px;
                            font-weight: 700;
                            border-bottom: 1px solid #e9ecef;
                            font-size: 14px;
                            color: #343a40;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        }

                        .notif-body {
                            max-height: 400px;
                            overflow-y: auto;
                            background: #fff;
                        }

                        .notif-item {
                            display: flex;
                            align-items: flex-start;
                            padding: 12px 15px;
                            border-bottom: 1px solid #f1f3f5;
                            text-decoration: none;
                            color: #495057;
                            transition: background 0.2s;
                        }

                        .notif-item:hover {
                            background: #f8f9fa;
                        }

                        .notif-icon {
                            flex-shrink: 0;
                            width: 36px;
                            height: 36px;
                            line-height: 36px;
                            text-align: center;
                            border-radius: 50%;
                            color: white;
                            margin-right: 12px;
                            font-size: 14px;
                        }

                        .notif-text {
                            flex-grow: 1;
                            font-size: 13px;
                            line-height: 1.4;
                        }

                        .notif-text strong {
                            display: block;
                            font-size: 13.5px;
                            color: #212529;
                            margin-bottom: 2px;
                        }

                        .show-notif {
                            display: block !important;
                        }

                        /* Custom Scrollbar */
                        .notif-body::-webkit-scrollbar {
                            width: 6px;
                        }

                        .notif-body::-webkit-scrollbar-track {
                            background: #f1f1f1;
                        }

                        .notif-body::-webkit-scrollbar-thumb {
                            background: #c1c1c1;
                            border-radius: 10px;
                        }

                        .notif-body::-webkit-scrollbar-thumb:hover {
                            background: #a8a8a8;
                        }
                    </style>

                    <div class="notif-wrapper">
                        <div class="notif-btn" id="notifBtn">
                            🔔
                            <?php if($totalNotif > 0): ?>
                                <span class="notif-badge"><?php echo e($totalNotif); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="notif-dropdown" id="notifDropdown">
                            <div class="notif-header">
                                <span>Pusat Notifikasi</span>
                                <span
                                    style="background: #e9ecef; padding: 2px 8px; border-radius: 12px; font-size: 11px;"><?php echo e($totalNotif); ?>

                                    Baru</span>
                            </div>
                            <div class="notif-body">

                                <?php if($totalNotif == 0): ?>
                                    <div
                                        style="padding: 30px 20px; text-align: center; color: #6c757d; font-size: 13px;">
                                        <div style="font-size: 30px; margin-bottom: 10px;">🎉</div>
                                        <strong>Semua Terkendali!</strong><br>
                                        Tidak ada tugas atau peringatan tertunda.
                                    </div>
                                <?php endif; ?>

                                
                                <?php $__currentLoopData = $notifTelat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $telat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('sirkulasi.returns.step1', $telat->loan_id)); ?>"
                                        class="notif-item">
                                        <span class="notif-icon" style="background: #dc3545;">⚠️</span>
                                        <div class="notif-text">
                                            <strong>TERLAMBAT:
                                                LOAN-<?php echo e(str_pad($telat->loan_id, 4, '0', STR_PAD_LEFT)); ?></strong>
                                            Peminjam: <?php echo e($telat->loanRequest->nama_lengkap); ?> <br>
                                            <span style="color: #dc3545; font-weight: bold; font-size: 11px;">Tenggat:
                                                <?php echo e(\Carbon\Carbon::parse($telat->tanggal_jatuh_tempo)->format('d M Y')); ?></span>
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <?php $__currentLoopData = $notifHampir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hampir): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('sirkulasi.returns.step1', $hampir->loan_id)); ?>"
                                        class="notif-item">
                                        <span class="notif-icon" style="background: #ffc107; color: #000;">⏳</span>
                                        <div class="notif-text">
                                            <strong>Segera Jatuh Tempo</strong>
                                            LOAN-<?php echo e(str_pad($hampir->loan_id, 4, '0', STR_PAD_LEFT)); ?>

                                            (<?php echo e($hampir->loanRequest->nama_lengkap); ?>)
                                            <br>
                                            <span style="color: #856404; font-size: 11px;">Tenggat:
                                                <?php echo e(\Carbon\Carbon::parse($hampir->tanggal_jatuh_tempo)->diffForHumans()); ?></span>
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <?php $__currentLoopData = $notifBaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('sirkulasi.approvals.step1', $baru->loan_request_id)); ?>"
                                        class="notif-item">
                                        <span class="notif-icon" style="background: #0d6efd;">📩</span>
                                        <div class="notif-text">
                                            <strong>Permohonan Baru</strong>
                                            <?php echo e($baru->nama_lengkap); ?> (<?php echo e($baru->nama_instansi ?: 'Individu'); ?>)
                                            mengajukan
                                            <?php echo e($baru->jumlah_buku); ?> buku.
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>
                        </div>
                    </div>

                    <script>
                        document.getElementById('notifBtn').addEventListener('click', function(e) {
                            e.stopPropagation();
                            document.getElementById('notifDropdown').classList.toggle('show-notif');
                        });

                        document.addEventListener('click', function(e) {
                            if (!document.getElementById('notifDropdown').contains(e.target)) {
                                document.getElementById('notifDropdown').classList.remove('show-notif');
                            }
                        });
                    </script>
                    

                </div>
            </header>

            
            <?php echo $__env->yieldContent('content'); ?>
        </main>

    </div>

    <script>
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                this.parentElement.classList.toggle('active');
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.x.x/dist/js/bootstrap.bundle.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Menangkap notifikasi sukses (Success)
            <?php if(session('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "<?php echo e(session('success')); ?>",
                    timer: 3000, // Otomatis hilang dalam 3 detik
                    showConfirmButton: false,
                    background: '#f0fdf4',
                    color: '#166534'
                });
            <?php endif; ?>

            // 2. Menangkap notifikasi error biasa (Error)
            <?php if(session('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Aksi Gagal!',
                    text: "<?php echo e(session('error')); ?>",
                    confirmButtonColor: '#dc2626'
                });
            <?php endif; ?>

            // 3. Menangkap error dari Form Validasi (Misal: Judul Duplikat)
            <?php if($errors->any()): ?>
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Valid!',
                    html: '<?php echo implode('<br>', $errors->all()); ?>',
                    confirmButtonColor: '#d97706'
                });
            <?php endif; ?>
        });

        // Toggle Sidebar Mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.add('show-sidebar');
            document.getElementById('sidebarOverlay').classList.add('show');
        });

        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.remove('show-sidebar');
            this.classList.remove('show');
        });
    </script>
</body>

</html>
<?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/layouts/admin.blade.php ENDPATH**/ ?>