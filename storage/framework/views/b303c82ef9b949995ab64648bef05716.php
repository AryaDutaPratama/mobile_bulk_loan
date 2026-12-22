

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

            <!-- Right Side: Register Form -->
            <div class="login-right">
                <div class="login-form-wrapper">
                    <h2>Daftar Akun</h2>

                    <?php if(session('error')): ?>
                        <div class="error-alert">
                            <span class="error-icon">⚠️</span>
                            <span class="error-msg"><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('user.register')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="input-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap"
                                value="<?php echo e(old('name')); ?>" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span
                                    style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="input-group">
                            <label for="instansi">Asal Instansi</label>
                            <input type="text" id="instansi" name="instansi" placeholder="Masukkan asal instansi"
                                value="<?php echo e(old('instansi')); ?>" required>
                            <?php $__errorArgs = ['instansi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span
                                    style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Masukkan email Anda"
                                value="<?php echo e(old('email')); ?>" required>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span
                                    style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="input-group" style="position: relative;">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" placeholder="Masukkan Password" required
                                style="padding-right: 40px;">

                            <button type="button" id="togglePassword"
                                style="position: absolute; right: 12px; top: 40px; background: transparent; border: none; cursor: pointer; color: #94a3b8; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="30" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span
                                    style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="input-group" style="position: relative;">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ketik ulang password" required style="padding-right: 40px;">

                            <button type="button" id="togglePasswordConfirm"
                                style="position: absolute; right: 12px; top: 40px; background: transparent; border: none; cursor: pointer; color: #94a3b8; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" width="30" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                            <span id="passwordMatchError"
                                style="font-size: 12px; margin-top: 4px; display: block;"></span>
                        </div>

                        <button type="submit" class="btn-submit">DAFTAR</button>
                    </form>

                    <div class="form-footer" style="margin-top: 25px;">
                        Sudah punya akun? <a href="<?php echo e(route('user.login')); ?>">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Ambil elemen dari DOM
        const password = document.querySelector('#password');
        const togglePassword = document.querySelector('#togglePassword');
        const eyeIcon = document.querySelector('#eyeIcon');

        const passwordConfirm = document.querySelector('#password_confirmation');
        const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm');
        const eyeIconConfirm = document.querySelector('#eyeIconConfirm');

        const passwordMatchError = document.querySelector('#passwordMatchError');
        const btnSubmit = document.querySelector('.btn-submit');

        // SVG Paths untuk bentuk mata
        const svgEye =
            '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
        const svgEyeSlash =
            '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

        // Fungsi untuk toggle tipe input
        function toggleVisibility(inputElement, iconElement, buttonElement) {
            const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
            inputElement.setAttribute('type', type);

            if (type === 'text') {
                iconElement.innerHTML = svgEyeSlash;
                buttonElement.style.color = '#3b82f6';
            } else {
                iconElement.innerHTML = svgEye;
                buttonElement.style.color = '#94a3b8';
            }
        }

        // Event listener untuk tombol mata
        togglePassword.addEventListener('click', () => toggleVisibility(password, eyeIcon, togglePassword));
        togglePasswordConfirm.addEventListener('click', () => toggleVisibility(passwordConfirm, eyeIconConfirm,
            togglePasswordConfirm));

        // Fungsi untuk mengecek kesamaan password secara real-time
        function checkPasswordMatch() {
            // Jangan tampilkan pesan error jika kolom konfirmasi masih kosong
            if (passwordConfirm.value === '') {
                passwordMatchError.textContent = '';
                btnSubmit.disabled = false;
                btnSubmit.style.opacity = '1';
                btnSubmit.style.cursor = 'pointer';
                return;
            }

            if (password.value !== passwordConfirm.value) {
                passwordMatchError.textContent = 'Password tidak sesuai';
                passwordMatchError.style.color = '#ef4444'; // Warna merah
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.5';
                btnSubmit.style.cursor = 'not-allowed';
            } else {
                passwordMatchError.textContent = 'Password sudah sesuai';
                passwordMatchError.style.color = '#10b981'; // Warna hijau
                btnSubmit.disabled = false;
                btnSubmit.style.opacity = '1';
                btnSubmit.style.cursor = 'pointer';
            }
        }

        // Jalankan pengecekan setiap kali pengguna mengetik di kedua kolom
        password.addEventListener('input', checkPasswordMatch);
        passwordConfirm.addEventListener('input', checkPasswordMatch);
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/frontend/user/auth/register.blade.php ENDPATH**/ ?>