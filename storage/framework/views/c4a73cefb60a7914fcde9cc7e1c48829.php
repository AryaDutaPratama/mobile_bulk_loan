

<?php $__env->startSection('content'); ?>
    <div class="login-bg">
        <!-- Floating Bubbles -->
        <span class="bubble"
            style="width: 80px; height: 80px; left: 8%; animation-duration: 18s; animation-delay: 0s;"></span>
        <span class="bubble"
            style="width: 120px; height: 120px; left: 22%; animation-duration: 25s; animation-delay: 2s;"></span>
        <span class="bubble"
            style="width: 60px; height: 60px; left: 38%; animation-duration: 15s; animation-delay: 5s;"></span>
        <span class="bubble"
            style="width: 90px; height: 90px; left: 52%; animation-duration: 22s; animation-delay: 1s;"></span>
        <span class="bubble"
            style="width: 140px; height: 140px; left: 68%; animation-duration: 28s; animation-delay: 7s;"></span>
        <span class="bubble"
            style="width: 75px; height: 75px; left: 86%; animation-duration: 19s; animation-delay: 3.5s;"></span>

        <div class="login-container">
            <!-- Left Side: Branding and Illustration -->
            <div class="login-left">
                <!-- Curve divider SVG -->
                <div class="curve-divider">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M 0,0 Q 80,35 30,65 T 0,100 Z" />
                    </svg>
                </div>

                <div class="brand-header">
                    <div class="brand-logo">
                        
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">PERPUSTAKAAN</span>
                        <span class="brand-subtitle">Kabupaten Karawang</span>
                    </div>
                </div>

                <div class="illustration-container">
                    <img src="<?php echo e(asset('images/logo_perpusda.png')); ?>" alt="Library Illustration" class="illustration-img">
                </div>

                <div class="brand-footer">
                    &copy; 2026 ABF Arya-Bayu-Fakhri.
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="login-right">
                <div class="login-form-wrapper">
                    <h2>Login Peminjam</h2>

                    <?php if(session('success')): ?>
                        <div id="success-alert"
                            style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; border: 1px solid #34d399;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="error-alert">
                            <span class="error-icon">⚠️</span>
                            <span class="error-msg"><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('user.login.process')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email" required
                                autocomplete="email">
                        </div>

                        <div class="input-group" style="position: relative;">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" placeholder="Masukkan Password" required
                                style="padding-right: 40px;">

                            <button type="button" id="togglePassword"
                                style="position: absolute; right: 12px; top: 40px; background: transparent; border: none; cursor: pointer; color: #94a3b8; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <!-- Ikon Mata (Terlihat) -->
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="30" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="btn-submit">LOGIN</button>
                    </form>

                    <div class="divider">atau</div>

                    

                    <div class="form-footer">
                        Belum punya akun? <a href="<?php echo e(route('user.register')); ?>">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
        <script>
            // Ambil elemen dari DOM
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            // SVG Paths untuk bentuk mata
            const svgEye =
                '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            const svgEyeSlash =
                '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

            // Tambahkan event listener saat tombol diklik
            togglePassword.addEventListener('click', function() {
                // Toggle tipe atribut input
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);

                if (type === 'text') {
                    eyeIcon.innerHTML = svgEyeSlash;
                    togglePassword.style.color = '#3b82f6'; // Berubah warna agar interaktif
                } else {
                    eyeIcon.innerHTML = svgEye;
                    togglePassword.style.color = '#94a3b8';
                }
            });

            // Menghilangkan notifikasi sukses otomatis
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.transition = 'opacity 0.5s ease';
                    successAlert.style.opacity = '0';
                    setTimeout(() => successAlert.remove(), 500);
                }, 5000); // Hilang dalam 5 detik
            }
        </script>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/frontend/user/auth/login.blade.php ENDPATH**/ ?>