

<?php $__env->startSection('content'); ?>
    <?php
        $selectedBooks = session('approval_books_' . $loan->loan_request_id, []);
    ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?php echo e(route('sirkulasi.approvals.step1', $loan->loan_request_id)); ?>"
                class="text-decoration-none text-muted d-inline-flex align-items-center mb-2"
                style="font-size: 14px; font-weight: 500;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="me-1">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Step 1
            </a>
            <h1 class="h3 mb-1 text-dark" style="font-weight: 700; font-family: 'Plus Jakarta Sans', sans-serif;">Pilih Buku
                untuk Pemohon</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Cari, tambah, dan alokasikan buku sesuai kebutuhan
                permohonan</p>
        </div>
    </div>
    
    <div id="js-alert-container"></div>

    
    <div class="mb-4">
        <?php echo $__env->make('backend.components.stepper', ['currentStep' => 2], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="row g-4">
        
        <div class="col-12">

            
            <div class="card-form mb-4"
                style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9; padding: 25px;">
                <form method="GET" action="<?php echo e(route('sirkulasi.approvals.step2', $loan->loan_request_id)); ?>"
                    class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label" style="font-weight: 600; color: #475569; font-size: 13px;">Pencarian
                            Buku</label>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="Cari judul / penulis..." class="form-control"
                            style="border-radius: 12px; padding: 10px 14px; font-size: 14px;">
                    </div>

                    <div class="col-lg-3 col-md-4">
                        <label class="form-label" style="font-weight: 600; color: #475569; font-size: 13px;">Filter
                            Kategori</label>
                        <select name="category_id" class="form-select"
                            style="border-radius: 12px; padding: 10px 14px; font-size: 14px;">
                            <option value="">Semua Kategori</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->category_id); ?>"
                                    <?php echo e(request('category_id') == $cat->category_id ? 'selected' : ''); ?>>
                                    <?php echo e($cat->nama); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-lg-6 col-md-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center"
                            style="padding: 10px 20px; border-radius: 12px; font-weight: 600; background: var(--primary-purple); border: none;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2.5" class="me-1">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            Cari
                        </button>
                        <a href="<?php echo e(route('sirkulasi.approvals.step2', $loan->loan_request_id)); ?>"
                            class="btn btn-secondary d-inline-flex align-items-center"
                            style="padding: 10px 20px; border-radius: 12px; font-weight: 600;">
                            Reset
                        </a>
                        <button type="button" class="btn btn-success d-inline-flex align-items-center" id="openModalBtn"
                            style="padding: 10px 20px; border-radius: 12px; font-weight: 600;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2.5" class="me-1">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Tambah Buku Cepat
                        </button>
                    </div>
                </form>
            </div>

            
            <div class="card-form mb-4"
                style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 20px; border: 1px solid #bbf7d0; padding: 25px; box-shadow: var(--shadow-premium);">
                <div class="row align-items-center g-3">
                    <div class="col-md-7">
                        <div class="d-flex align-items-center">
                            <div
                                style="background: #ffffff; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #166534; margin-right: 15px; box-shadow: 0 4px 10px rgba(22, 101, 52, 0.05);">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1 text-dark"
                                    style="font-size: 16px; font-weight: 700; color: #14532d !important;">Keranjang
                                    Peminjaman</h5>
                                <p class="mb-0 text-muted"
                                    style="font-size: 13px; color: #166534 !important; opacity: 0.85;">
                                    Kategori Diminta: <strong><?php echo e($loan->categories->pluck('nama')->implode(', ')); ?></strong>
                                    &bull; Target: <strong><?php echo e($loan->jumlah_buku); ?> Buku</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <div
                            style="background: #ffffff; display: inline-block; padding: 12px 20px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); border: 1px solid rgba(22, 101, 52, 0.1);">
                            <div style="font-size: 15px; font-weight: 700; color: #14532d;">
                                <span id="textTotalJudul" style="font-size: 18px; color: var(--primary-purple);">0</span>
                                Judul Terpilih
                                (<span id="textTotalBuku" style="font-size: 18px; color: var(--primary-purple);">0</span>
                                / <?php echo e($loan->jumlah_buku); ?> Buku)
                            </div>
                            <div id="textKekurangan" style="font-weight: 800; font-size: 13px; margin-top: 4px;">
                                Menghitung kuota...
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-3"
                style="background: #ffffff; border-radius: 14px; border: 1px solid #f1f5f9;">
                <div class="text-muted" style="font-size: 13px; font-weight: 500;">
                    Gunakan tombol sakti untuk membantu Anda memilih buku secara otomatis
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-warning d-inline-flex align-items-center" id="btnAutoPilih"
                        style="color: #000; font-weight: 700; border-radius: 10px; font-size: 13.5px; border: 1px solid #d97706; padding: 8px 16px;">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                            stroke-width="2.5" class="me-1">
                            <path
                                d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41">
                            </path>
                        </svg>
                        Auto-Pilih Kategori
                    </button>
                    <button type="button" class="btn btn-outline-danger d-inline-flex align-items-center"
                        id="btnResetPilihan"
                        style="font-weight: 700; border-radius: 10px; font-size: 13.5px; padding: 8px 16px;">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                            stroke-width="2.5" class="me-1">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        Kosongkan Pilihan
                    </button>
                </div>
            </div>

            
            <div class="table-card"
                style="padding: 0; overflow: hidden; border-radius: 20px; border: 1px solid #e2e8f0; background: #ffffff;">
                <form id="formStep2Main" method="POST"
                    action="<?php echo e(route('sirkulasi.approvals.step2.store', $loan->loan_request_id)); ?>">
                    <?php echo csrf_field(); ?>

                    <div style="overflow-x: auto; max-width: 100%;">
                        <table class="table mb-0"
                            style="border-collapse: separate; border-spacing: 0; width: 100%; min-width: 800px;">
                            <thead>
                                <tr style="user-select: none; background: #f8fafc; font-size: 13px;">
                                    <th width="5%" class="text-center"
                                        style="border-bottom: 2px solid #e2e8f0; padding: 10px 8px;">Pilih</th>
                                    <th onclick="sortTable(1)" width="25%"
                                        style="cursor: pointer; position: relative; border-bottom: 2px solid #e2e8f0; padding: 10px 8px; text-align: left;">
                                        Judul <span id="icon-col-1"
                                            style="opacity: 0.3; margin-left: 5px; font-size: 11px;">↕️</span>
                                    </th>
                                    <th onclick="sortTable(2)" width="20%"
                                        style="cursor: pointer; position: relative; border-bottom: 2px solid #e2e8f0; padding: 10px 8px; text-align: left;">
                                        Penulis <span id="icon-col-2"
                                            style="opacity: 0.3; margin-left: 5px; font-size: 11px;">↕️</span>
                                    </th>
                                    <th onclick="sortTable(3)" width="20%"
                                        style="cursor: pointer; position: relative; border-bottom: 2px solid #e2e8f0; padding: 10px 8px; text-align: left;">
                                        Kategori <span id="icon-col-3"
                                            style="opacity: 0.3; margin-left: 5px; font-size: 11px;">↕️</span>
                                    </th>
                                    <th onclick="sortTable(4)" width="15%"
                                        style="cursor: pointer; text-align: center; position: relative; border-bottom: 2px solid #e2e8f0; padding: 10px 8px;">
                                        Stok Tersedia <span id="icon-col-4"
                                            style="opacity: 0.3; margin-left: 5px; font-size: 11px;">↕️</span>
                                    </th>
                                    <th width="15%" class="text-center"
                                        style="border-bottom: 2px solid #e2e8f0; padding: 10px 8px;">Jumlah Pinjam</th>
                                </tr>
                            </thead>
                            <tbody id="tabelBukuBody">
                                <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr style="font-size: 13px;">
                                        <td align="center"
                                            style="padding: 10px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: middle;">
                                            <input type="checkbox" name="book_ids[]" value="<?php echo e($book->book_id); ?>"
                                                <?php echo e(array_key_exists($book->book_id, $selectedBooks) ? 'checked' : ''); ?>

                                                style="width: 16px; height: 16px; border-radius: 4px; cursor: pointer; accent-color: var(--primary-purple);">
                                        </td>
                                        <td
                                            style="padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #1e293b; vertical-align: middle;">
                                            <?php echo e($book->judul); ?>

                                        </td>
                                        <td
                                            style="padding: 10px 8px; border-bottom: 1px solid #e2e8f0; color: #475569; vertical-align: middle;">
                                            <?php echo e($book->penulis); ?>

                                        </td>
                                        <td
                                            style="padding: 10px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: middle;">
                                            <span class="badge"
                                                style="background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 500; border: 1px solid #e2e8f0;">
                                                <?php echo e(optional($book->category)->nama); ?>

                                            </span>
                                        </td>
                                        <td align="center"
                                            style="padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #10b981; vertical-align: middle; font-size: 14px;">
                                            <?php echo e($book->jumlah_total - $book->jumlah_dipinjam); ?>

                                        </td>
                                        <td align="center"
                                            style="padding: 10px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: middle;">
                                            <input type="number" name="books[<?php echo e($book->book_id); ?>]"
                                                class="book-qty-input form-control text-center" min="0"
                                                max="<?php echo e($book->jumlah_total - $book->jumlah_dipinjam); ?>"
                                                value="<?php echo e($selectedBooks[$book->book_id] ?? 0); ?>"
                                                data-book-id="<?php echo e($book->book_id); ?>"
                                                data-category-id="<?php echo e($book->category_id); ?>"
                                                style="width: 70px; border-radius: 6px; font-weight: 700; padding: 4px; margin: 0 auto;">
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" align="center" style="padding: 30px; color: #6c757d;">
                                            Tidak ada buku yang sesuai pencarian atau stok sedang kosong.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    
                    <?php if($books->hasPages()): ?>
                        <div
                            style="padding: 15px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-top: 1px solid #f1f5f9; background: #fff;">
                            <div style="color: #64748b; font-size: 13px;">
                                Halaman <strong><?php echo e($books->currentPage()); ?></strong> dari
                                <strong><?php echo e($books->lastPage()); ?></strong>
                                (Total <strong><?php echo e($books->total()); ?></strong> Buku Tersedia)
                            </div>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <?php $__currentLoopData = $books->appends(request()->query())->linkCollection(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($link['active']): ?>
                                        <span
                                            style="padding: 6px 12px; background: var(--primary-purple); color: white; border: 1px solid var(--primary-purple); border-radius: 6px; font-weight: 600; font-size: 13px; box-shadow: 0 2px 4px rgba(0, 119, 182, 0.2);">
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
                                            onmouseover="this.style.background='#f1f5f9'"
                                            onmouseout="this.style.background='white'">
                                            <?php echo str_replace(['&laquo; Previous', 'Next &raquo;'], ['&laquo; Prev', 'Next &raquo;'], $link['label']); ?>

                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <div class="d-flex justify-content-between align-items-center p-4"
                        style="background: #faf8ff; border-top: 1px solid #e2e8f0;">
                        <a href="<?php echo e(route('sirkulasi.approvals.step1', $loan->loan_request_id)); ?>"
                            class="btn btn-secondary d-inline-flex align-items-center"
                            style="padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2.5" class="me-2">
                                <line x1="19" y1="12" x2="5" y2="12"></line>
                                <polyline points="12 19 5 12 12 5"></polyline>
                            </svg>
                            Kembali ke Step 1
                        </a>
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center"
                            style="padding: 12px 28px; border-radius: 12px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-purple)); border: none; box-shadow: 0 4px 14px rgba(0, 119, 182, 0.3);">
                            Lanjut ke Step 3: Rangkuman
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                stroke-width="2.5" class="ms-2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <style>
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
        }

        .custom-modal-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 24px;
            width: 480px;
            max-width: 90%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .custom-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 12px;
        }

        .custom-input {
            width: 100%;
            padding: 10px 14px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 14px;
            transition: 0.25s;
        }

        .custom-input:focus {
            border-color: var(--primary-purple);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
        }
    </style>

    <div id="myCustomModal" class="custom-modal-backdrop">
        <div class="custom-modal-box">
            <div class="custom-modal-header">
                <h3 style="margin:0; font-size: 18px; font-weight: 700; color: #0f172a;">Tambah Buku Cepat</h3>
                <button type="button" id="closeModalBtn"
                    style="background:none; border:none; font-size:24px; cursor:pointer; color: #94a3b8;">&times;</button>
            </div>

            <form id="formAjaxBukuCepat"
                action="<?php echo e(route('sirkulasi.approvals.quick_add_book', $loan->loan_request_id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div>
                    <label style="font-weight: 600; font-size: 13px; color: #475569;">Judul Buku</label>
                    <input type="text" name="judul" class="custom-input" placeholder="Masukkan judul buku..."
                        required>
                </div>
                <div>
                    <label style="font-weight: 600; font-size: 13px; color: #475569;">Penulis</label>
                    <input type="text" name="penulis" class="custom-input" placeholder="Masukkan nama penulis..."
                        required>
                </div>
                <div>
                    <label style="font-weight: 600; font-size: 13px; color: #475569;">Kategori/Tema</label>
                    <select name="category_id" class="custom-input" required
                        style="height: 42px; background-color: #fff;">
                        <option value="">-- Pilih Kategori --</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->category_id); ?>"><?php echo e($cat->nama); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label style="font-weight: 600; font-size: 13px; color: #475569;">Jumlah Stok (Total)</label>
                    <input type="number" name="jumlah_total" class="custom-input" min="1"
                        placeholder="Contoh: 10" required>
                </div>

                <div class="d-flex justify-content-end align-items-center mt-3 pt-3"
                    style="border-top: 1px solid #f1f5f9;">
                    <button type="button" class="btn btn-secondary" id="cancelModalBtn"
                        style="margin-right: 10px; border-radius: 10px; padding: 10px 18px; font-weight: 600;">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitModalBtn"
                        style="background: var(--primary-purple); border: none; border-radius: 10px; padding: 10px 20px; font-weight: 600;">Simpan
                        Buku</button>
                </div>
            </form>
        </div>
    </div>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data Setup
            const storageKey = 'approval_books_data_<?php echo e($loan->loan_request_id); ?>';

            // 1. Tarik dari Blade/Session ke JS, pastikan formatnya object
            const backendSelectedBooks = <?php echo json_encode(empty($selectedBooks) ? (object) [] : $selectedBooks); ?>;

            // 2. Tarik dari Local Storage
            let selectedBooks = JSON.parse(localStorage.getItem(storageKey)) || {};

            // 3. Timpa paksa jika ada data dari Backend (skenario kembali dari step 3)
            if (Object.keys(backendSelectedBooks).length > 0) {
                selectedBooks = backendSelectedBooks;
                localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
            }

            const targetBuku = <?php echo e($loan->jumlah_buku); ?>;
            const requestedCategoryIds = <?php echo json_encode($loan->categories->pluck('category_id')->toArray()); ?>;

            // DOM Elements
            const elJudul = document.getElementById('textTotalJudul');
            const elBuku = document.getElementById('textTotalBuku');
            const elKurang = document.getElementById('textKekurangan');
            const tabelBody = document.getElementById('tabelBukuBody');

            // ==========================================
            // 1. FUNGSI UPDATE COUNTER & UI
            // ==========================================
            function updateCounter() {
                let totalJudul = Object.keys(selectedBooks).length;
                let totalBuku = 0;
                for (let id in selectedBooks) {
                    totalBuku += parseInt(selectedBooks[id]) || 0;
                }
                let sisa = targetBuku - totalBuku;

                if (elJudul) elJudul.innerText = totalJudul;
                if (elBuku) elBuku.innerText = totalBuku;

                if (elKurang) {
                    if (sisa > 0) {
                        elKurang.innerHTML = `⚠️ Kurang: ${sisa} Buku (Klik Auto-Pilih!)`;
                        elKurang.style.color = '#d97706';
                    } else if (sisa < 0) {
                        elKurang.innerHTML = `❌ Kelebihan: ${Math.abs(sisa)} Buku!`;
                        elKurang.style.color = '#ef4444';
                    } else {
                        elKurang.innerHTML = `✅ Jumlah Pas Sesuai Permintaan!`;
                        elKurang.style.color = '#15803d';
                    }
                }
            }

            // ==========================================
            // 2. RESTORE DARI MEMORI LOCAL STORAGE
            // ==========================================
            function restoreState() {
                document.querySelectorAll('input[name="book_ids[]"]').forEach(cb => {
                    const bookId = cb.value;
                    const qtyInput = document.querySelector(`input[name="books[${bookId}]"]`);

                    if (selectedBooks[bookId] && parseInt(selectedBooks[bookId]) > 0) {
                        cb.checked = true;
                        if (qtyInput) qtyInput.value = selectedBooks[bookId];
                    } else {
                        cb.checked = false;
                        if (qtyInput) qtyInput.value = "0";
                    }
                });
                updateCounter();
            }
            restoreState();

            // ==========================================
            // 3. EVENT LISTENER MANUAL (Check & Input)
            // ==========================================
            tabelBody.addEventListener('change', function(e) {
                if (e.target.name === 'book_ids[]') {
                    const bookId = e.target.value;
                    const qtyInput = document.querySelector(`input[name="books[${bookId}]"]`);
                    if (e.target.checked) {
                        if (qtyInput && (qtyInput.value === "0" || qtyInput.value === "")) qtyInput.value =
                            "1";
                        selectedBooks[bookId] = qtyInput ? qtyInput.value : 1;
                    } else {
                        delete selectedBooks[bookId];
                        if (qtyInput) qtyInput.value = "0";
                    }
                    localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                    updateCounter();
                }
            });

            tabelBody.addEventListener('input', function(e) {
                if (e.target.name && e.target.name.startsWith('books[')) {
                    const match = e.target.name.match(/books\[(\d+)\]/);
                    if (match) {
                        const bookId = match[1];
                        const cb = document.querySelector(`input[name="book_ids[]"][value="${bookId}"]`);
                        if (parseInt(e.target.value) > 0) {
                            if (cb && !cb.checked) cb.checked = true;
                            selectedBooks[bookId] = e.target.value;
                        } else {
                            if (cb && cb.checked) cb.checked = false;
                            delete selectedBooks[bookId];
                        }
                        localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                        updateCounter();
                    }
                }
            });

            // ==========================================
            // 4. FITUR AUTO-PILIH CERDAS (ROUND-ROBIN / BAGI RATA)
            // ==========================================
            const btnAuto = document.getElementById('btnAutoPilih');
            if (btnAuto) {
                btnAuto.addEventListener('click', function() {
                    let currentTotal = 0;
                    for (let id in selectedBooks) {
                        currentTotal += parseInt(selectedBooks[id]) || 0;
                    }
                    let deficit = targetBuku - currentTotal;

                    if (deficit <= 0) {
                        alert('✅ Kuota buku sudah terpenuhi! Tidak perlu auto-pilih lagi.');
                        return;
                    }

                    let allInputs = Array.from(document.querySelectorAll('.book-qty-input'));

                    // Filter berdasarkan kategori yang diminta
                    let validInputs = allInputs;
                    if (requestedCategoryIds.length > 0) {
                        validInputs = allInputs.filter(input => {
                            let catId = parseInt(input.getAttribute('data-category-id'));
                            return requestedCategoryIds.includes(catId);
                        });
                    }

                    if (validInputs.length === 0) {
                        alert('⚠️ Tidak ada stok buku di layar ini yang sesuai dengan Kategori peminjam.');
                        return;
                    }

                    // Acak (Gacha mode) urutan bukunya terlebih dahulu
                    validInputs.sort(() => Math.random() - 0.5);

                    let addedCount = 0;
                    let keepLooping = true;

                    // MODE BAGI RATA: Putar terus array buku, ambil 1 per 1 sampai deficit habis
                    while (deficit > 0 && keepLooping) {
                        keepLooping = false;

                        for (let i = 0; i < validInputs.length; i++) {
                            if (deficit <= 0) break; // Langsung rem mendadak jika target terpenuhi

                            let input = validInputs[i];
                            const bookId = input.getAttribute('data-book-id');
                            const maxStock = parseInt(input.max) || 0;
                            const currentVal = parseInt(input.value) || 0;
                            const available = maxStock - currentVal;

                            if (available > 0) {
                                // AMBIL 1 SAJA DULU agar judul lain kebagian
                                input.value = currentVal + 1;
                                deficit -= 1;
                                addedCount += 1;
                                keepLooping = true; // Tandai bahwa stok di meja belum habis total

                                // Simpan ke keranjang & centang checkbox-nya
                                selectedBooks[bookId] = input.value;
                                const cb = document.querySelector(
                                    `input[name="book_ids[]"][value="${bookId}"]`);
                                if (cb) cb.checked = true;
                            }
                        }
                    }

                    // Simpan permanen ke memori browser & update UI
                    localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                    updateCounter();

                    if (deficit > 0) {
                        alert(
                            `Sistem membagikan ${addedCount} buku secara merata.\n\n⚠️ Stok buku Kategori tersebut di layar ini habis! Masih KURANG ${deficit} buku lagi.`
                        );
                    } else {
                        alert(
                            `🪄 Sistem berhasil membagikan ${addedCount} buku secara merata dengan variasi maksimal!\n\n✅ Target terpenuhi! Silakan klik Lanjut ke Step 3.`
                        );
                    }
                });
            }

            // FITUR KOSONGKAN SEMUA PILIHAN (RESET)
            // ==========================================
            const btnReset = document.getElementById('btnResetPilihan');
            if (btnReset) {
                btnReset.addEventListener('click', function() {
                    if (confirm(
                            'Yakin ingin mengosongkan semua buku yang sudah ada di Keranjang Peminjaman?'
                        )) {
                        // 1. Kosongkan memori variabel
                        selectedBooks = {};

                        // 2. Hapus memori di browser
                        localStorage.removeItem(storageKey);

                        // 3. Kembalikan semua input di layar ke angka 0 dan hilangkan centangnya
                        const allQtyInputs = document.querySelectorAll('.book-qty-input');
                        allQtyInputs.forEach(input => {
                            input.value = "0";
                            const bookId = input.getAttribute('data-book-id');
                            const cb = document.querySelector(
                                `input[name="book_ids[]"][value="${bookId}"]`);
                            if (cb) cb.checked = false;
                        });

                        // 4. Update tampilan counter indikator
                        updateCounter();
                    }
                });
            }

            // ==========================================
            // 5. SUBMIT FORM (Gabungkan dari localstorage)
            // ==========================================
            const mainForm = document.getElementById('formStep2Main');
            const alertContainer = document.getElementById('js-alert-container');

            function showCustomError(message) {
                alertContainer.innerHTML = `
                    <div style="background-color: #fde8e8; border: 1px solid #fbd5d5; color: #c81e1e; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px;">
                        <span style="font-weight: 700; font-size: 14px; margin-bottom: 8px; display: block;">Perhatian:</span>
                        <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                            <li>${message}</li>
                        </ul>
                    </div>
                `;

                // Gunakan setTimeout agar browser merender HTML baru terlebih dahulu
                // lalu paksa layar menggulir ke arah elemen alertContainer
                setTimeout(() => {
                    alertContainer.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }, 150);
            }
            if (mainForm) {
                mainForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alertContainer.innerHTML = ''; // Bersihkan alert sebelumnya jika ada

                    let currentTotal = 0;
                    for (let id in selectedBooks) {
                        currentTotal += parseInt(selectedBooks[id]) || 0;
                    }

                    // Validasi Frontend: Gunakan Custom Error, bukan alert()
                    if (currentTotal > targetBuku) {
                        showCustomError(
                            `Total buku yang dipilih (${currentTotal} buku) melebihi batas maksimal pengajuan (${targetBuku} buku).`
                        );
                        return false;
                    }

                    document.querySelectorAll('#tabelBukuBody input').forEach(el => el.disabled = true);
                    for (const [bookId, qty] of Object.entries(selectedBooks)) {
                        if (parseInt(qty) > 0) {
                            const hiddenCb = document.createElement('input');
                            hiddenCb.type = 'hidden';
                            hiddenCb.name = 'book_ids[]';
                            hiddenCb.value = bookId;
                            mainForm.appendChild(hiddenCb);

                            const hiddenQty = document.createElement('input');
                            hiddenQty.type = 'hidden';
                            hiddenQty.name = `books[${bookId}]`;
                            hiddenQty.value = qty;
                            mainForm.appendChild(hiddenQty);
                        }
                    }
                    localStorage.removeItem(storageKey);
                    mainForm.submit();
                });
            }

            // ==========================================
            // 6. QUICK ADD BUKU CEPAT (AJAX)
            // ==========================================
            const modal = document.getElementById('myCustomModal');
            const openBtn = document.getElementById('openModalBtn');
            const closeBtn = document.getElementById('closeModalBtn');
            const cancelBtn = document.getElementById('cancelModalBtn');
            const formQuickAdd = document.getElementById('formAjaxBukuCepat');

            if (openBtn) openBtn.addEventListener('click', e => {
                e.preventDefault();
                modal.style.display = 'flex';
            });

            function closeModal() {
                modal.style.display = 'none';
                formQuickAdd.reset();
            }
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

            if (formQuickAdd) {
                formQuickAdd.addEventListener('submit', function(e) {
                    e.preventDefault();
                    let url = this.getAttribute('action');
                    let formData = new FormData(this);
                    let submitBtn = document.getElementById('submitModalBtn');
                    let originalText = submitBtn.innerHTML;

                    submitBtn.innerHTML = 'Menyimpan...';
                    submitBtn.disabled = true;

                    fetch(url, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            }
                        })
                        .then(res => {
                            if (!res.ok) throw new Error('Network response was not ok');
                            return res.json();
                        })
                        .then(data => {
                            if (data.success) {
                                // 1. Ambil nama kategori dengan aman (Mencegah crash jika relasi kosong)
                                // Mengambil nama kategori dari relasi yang baru dimuat
                                let categoryName = (data.book.category && data.book.category.nama) ?
                                    data.book.category.nama : '-';

                                // 2. Pastikan mengambil ID yang benar (book_id)
                                let bookId = data.book.book_id || data.book.id;

                                let newRow = `
                                <tr style="background-color: #ffffff;">
                                    <td align="center" style="padding: 14px; border-bottom: 1px solid #e2e8f0;">
                                    <input type="checkbox" name="book_ids[]" value="${data.book.book_id}" checked style="width: 18px; height: 18px; border-radius: 4px; cursor: pointer; accent-color: var(--primary-purple);"></td>
                                    <td style="padding: 14px; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #1e293b;">${data.book.judul}</td>
                                    <td style="padding: 14px; border-bottom: 1px solid #e2e8f0; color: #475569;">${data.book.penulis}</td>
                                    <td style="padding: 14px; border-bottom: 1px solid #e2e8f0;">
                                    <span class="badge" style="background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 500; border: 1px solid #e2e8f0;">${categoryName}</span>
                                    </td>
                                    <td align="center" style="padding: 14px; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #10b981;">${data.book.jumlah_total}</td>
                                    <td align="center" style="padding: 14px; border-bottom: 1px solid #e2e8f0;">
                                    <input type="number" name="books[${data.book.book_id}]" class="book-qty-input form-control text-center" min="0" max="${data.book.jumlah_total}" value="1" data-book-id="${data.book.book_id}" data-category-id="${data.book.category_id}" style="width: 80px; border-radius: 8px; font-weight: 700; padding: 6px;">
                                    </td>
                                </tr>`;

                                tabelBody.insertAdjacentHTML('afterbegin', newRow);

                                selectedBooks[bookId] = "1";
                                localStorage.setItem(storageKey, JSON.stringify(selectedBooks));
                                updateCounter();

                                // Tutup modal hanya setelah semuanya berhasil di-render
                                closeModal();
                            } else {
                                alert('Gagal menyimpan: Cek kembali form isian buku.');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            alert('Sesi kedaluwarsa atau terjadi error. Pastikan Anda masih login.');
                        })
                        .finally(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        });
                });
            }
        });

        // ==========================================
        // FITUR SORTIR TABEL (A-Z & DIGITAL COUNTER)
        // ==========================================
        let currentSortColumn = -1;
        let isAscending = true;

        function sortTable(columnIndex) {
            const tableBody = document.getElementById("tabelBukuBody");
            const rows = Array.from(tableBody.querySelectorAll("tr"));

            if (currentSortColumn === columnIndex) {
                isAscending = !isAscending;
            } else {
                isAscending = true;
                currentSortColumn = columnIndex;
            }

            for (let i = 1; i <= 4; i++) {
                let icon = document.getElementById("icon-col-" + i);
                if (icon) {
                    icon.innerText = "↕️";
                    icon.style.opacity = "0.3";
                }
            }

            const activeIcon = document.getElementById("icon-col-" + columnIndex);
            if (activeIcon) {
                activeIcon.innerText = isAscending ? "🔼" : "🔽";
                activeIcon.style.opacity = "1";
            }

            rows.sort((rowA, rowB) => {
                let cellA = rowA.children[columnIndex].innerText.trim();
                let cellB = rowB.children[columnIndex].innerText.trim();

                if (columnIndex === 4) {
                    let numA = parseInt(cellA) || 0;
                    let numB = parseInt(cellB) || 0;
                    return isAscending ? numA - numB : numB - numA;
                }

                return isAscending ?
                    cellA.localeCompare(cellB, 'id', {
                        sensitivity: 'base'
                    }) :
                    cellB.localeCompare(cellA, 'id', {
                        sensitivity: 'base'
                    });
            });

            rows.forEach(row => tableBody.appendChild(row));
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/approvals/step2.blade.php ENDPATH**/ ?>