<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Dashboard Peminjam'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/user.css')); ?>">
</head>

<body>

    <div class="user-wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- SIDEBAR -->
        <aside class="user-sidebar">
            <div class="logo">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="logo-icon">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span>PERPUSTAKAAN</span>
            </div>

            <ul class="menu">
                <li>
                    <a href="<?php echo e(route('user.dashboard')); ?>" class="<?php echo e(Route::is('user.dashboard') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-icon">
                            <rect x="3" y="3" width="7" height="9"></rect>
                            <rect x="14" y="3" width="7" height="5"></rect>
                            <rect x="14" y="12" width="7" height="9"></rect>
                            <rect x="3" y="16" width="7" height="5"></rect>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('user.loan_requests.index')); ?>"
                        class="<?php echo e(Route::is('user.loan_requests*') || Route::is('user.peminjaman*') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-icon">
                            <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"></path>
                        </svg>
                        <span>Ajukan Peminjaman</span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('user.profile.index')); ?>" class="<?php echo e(Route::is('user.profile.index') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-icon">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>Profil & Keamanan</span>
                    </a>
                </li>

                <li>
                    <form action="<?php echo e(route('user.logout')); ?>" method="POST" class="sidebar-logout-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-logout-btn">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-icon">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- CONTENT -->
        <main class="user-content">
            
            <header class="user-header">
                <div class="header-left" style="display: flex; align-items: center;">
                    <button class="menu-toggle" id="menuToggle">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <span class="header-greeting">
                        Halo, <strong style="color: var(--text-dark);"><?php echo e(auth()->check() ? auth()->user()->name : 'Peminjam'); ?></strong>
                        <span class="badge-role" style="background: rgba(0, 119, 182, 0.08); color: var(--primary-purple); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; margin-left: 8px; text-transform: uppercase;">
                            Peminjam
                        </span>
                    </span>
                </div>
                <div class="header-right">
                    <span class="user-email-badge" style="margin-bottom: 0;">
                        <?php echo e(auth()->check() ? auth()->user()->email : ''); ?>

                    </span>
                </div>
            </header>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

    </div>

    <?php echo $__env->yieldContent('scripts'); ?>

    <script>
        // Toggle Sidebar Mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.user-sidebar').classList.add('show-sidebar');
            document.getElementById('sidebarOverlay').classList.add('show');
        });

        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            document.querySelector('.user-sidebar').classList.remove('show-sidebar');
            this.classList.remove('show');
        });
    </script>
</body>

</html>
<?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/frontend/user/layouts/app.blade.php ENDPATH**/ ?>