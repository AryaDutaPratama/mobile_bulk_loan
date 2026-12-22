

<?php $__env->startSection('content'); ?>
    
    <div class="d-flex flex-column mb-4">
        <div>
            <a href="<?php echo e(route('sirkulasi.returns.step1', $loan->loan_id)); ?>" class="text-decoration-none text-muted d-inline-flex align-items-center mb-2" style="font-size: 14px; font-weight: 500;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Step 1
            </a>
            <h1 class="h3 mb-1 text-dark" style="font-weight: 700; font-family: 'Plus Jakarta Sans', sans-serif;">Pengecekan Buku</h1>
            <p class="text-muted mb-0" style="font-size: 14px;">Langkah 2: Periksa kondisi fisik dan jumlah buku yang dikembalikan</p>
        </div>
    </div>

    
    <div class="stepper mb-4">
        <div class="step completed">
            <div class="circle">1</div>
            <span>Verifikasi Data</span>
        </div>
        <div class="line"></div>
        <div class="step active">
            <div class="circle">2</div>
            <span>Cek Kondisi Buku</span>
        </div>
    </div>

    
    <div id="validationBox" style="background-color: #fef2f2; padding: 20px 24px; border-radius: 16px; margin-bottom: 25px; border-left: 5px solid #ef4444; display: flex; align-items: center; justify-content: space-between; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.03);">
        <div>
            <h6 style="margin: 0; color: #991b1b; font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                Validasi Hitung Pengembalian
            </h6>
            <div id="validationMessage" style="color: #991b1b; font-size: 13.5px; margin-top: 6px; font-weight: 500; line-height: 1.5;">
                Silakan lengkapi data input kondisi buku di bawah ini.
            </div>
        </div>
    </div>

    
    <div class="card-form mb-4" style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: var(--shadow-premium);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="text-muted" style="font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">Peminjam & Instansi</span>
                <h5 class="mb-0 text-dark mt-1" style="font-weight: 700; font-size: 16px;">
                    <?php echo e($loan->loanRequest->nama_lengkap); ?> &bull; <span class="text-muted" style="font-weight: 500;"><?php echo e($loan->loanRequest->nama_instansi ?: 'Individu'); ?></span>
                </h5>
            </div>
            <div class="col-md-4 text-md-end mt-2 mt-md-0">
                <span class="badge" style="background: rgba(0, 119, 182, 0.08); color: var(--primary-purple); font-size: 14px; font-weight: 700; padding: 8px 16px; border-radius: 10px;">
                    ID Transaksi: LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?>

                </span>
            </div>
        </div>
    </div>

    
    <form id="formPengembalian" method="POST" action="<?php echo e(route('sirkulasi.returns.final')); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="loan_id" value="<?php echo e($loan->loan_id); ?>">

        <div class="table-card mb-4" style="padding: 0; overflow: hidden; border-radius: 20px; border: 1px solid #e2e8f0; background: #ffffff;">
            <table class="table mb-0" style="border-collapse: separate; border-spacing: 0; width:100%">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th width="5%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 16px;">#</th>
                        <th width="35%" style="border-bottom: 2px solid #e2e8f0; padding: 16px; text-align: left;">Judul Buku / Kategori</th>
                        <th width="12%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 16px; background: #f1f5f9; font-weight: 700;">Total Pinjam</th>
                        <th width="16%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 16px; color: #10b981; font-weight: 700;">Kondisi Baik</th>
                        <th width="16%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 16px; color: #f59e0b; font-weight: 700;">Kondisi Rusak</th>
                        <th width="16%" class="text-center" style="border-bottom: 2px solid #e2e8f0; padding: 16px; color: #ef4444; font-weight: 700;">Kondisi Hilang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sortedItems = $loan->items->sortBy(function ($item) {
                            $cat = $item->book->category ? $item->book->category->nama : 'ZZZ';
                            return $cat . ' - ' . $item->book->judul;
                        });
                    ?>

                    <?php $__currentLoopData = $sortedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="book-row" data-total-pinjam="<?php echo e($item->qty); ?>" data-judul="<?php echo e($item->book->judul); ?>">
                            <td align="center" style="padding: 16px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;"><?php echo e($loop->iteration); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid #e2e8f0;">
                                <strong style="color: #1e293b; font-size: 14.5px;"><?php echo e($item->book->judul); ?></strong><br>
                                <span class="badge mt-1" style="background: #f1f5f9; color: #475569; font-size: 11.5px; font-weight: 500; border: 1px solid #e2e8f0;">
                                    Kategori: <?php echo e(optional($item->book->category)->nama ?? '-'); ?>

                                </span>
                            </td>
                            <td align="center" style="padding: 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; font-weight: 800; font-size: 16px; color: #1e293b;">
                                <?php echo e($item->qty); ?>

                            </td>
                            
                            
                            <td align="center" style="padding: 16px; border-bottom: 1px solid #e2e8f0;">
                                <input type="number" name="returns[<?php echo e($item->book_id); ?>][baik]"
                                    class="form-control input-kondisi input-baik text-center" min="0" max="<?php echo e($item->qty); ?>"
                                    value="<?php echo e($item->qty); ?>"
                                    style="width: 80px; border-radius: 8px; font-weight: 700; border: 2px solid #10b981; padding: 6px; color: #0f766e; background-color: rgba(16, 185, 129, 0.02);">
                            </td>
                            
                            
                            <td align="center" style="padding: 16px; border-bottom: 1px solid #e2e8f0;">
                                <input type="number" name="returns[<?php echo e($item->book_id); ?>][rusak]"
                                    class="form-control input-kondisi input-rusak text-center" min="0" max="<?php echo e($item->qty); ?>"
                                    value="0"
                                    style="width: 80px; border-radius: 8px; font-weight: 700; border: 2px solid #f59e0b; padding: 6px; color: #b45309; background-color: rgba(245, 158, 11, 0.02);">
                            </td>
                            
                            
                            <td align="center" style="padding: 16px; border-bottom: 1px solid #e2e8f0;">
                                <input type="number" name="returns[<?php echo e($item->book_id); ?>][hilang]"
                                    class="form-control input-kondisi input-hilang text-center" min="0"
                                    max="<?php echo e($item->qty); ?>" value="0"
                                    style="width: 80px; border-radius: 8px; font-weight: 700; border: 2px solid #ef4444; padding: 6px; color: #b91c1c; background-color: rgba(239, 68, 68, 0.02);">
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        
        <div class="d-flex justify-content-between align-items-center p-4" style="background: #ffffff; border-radius: 20px; box-shadow: var(--shadow-premium); border: 1px solid #f1f5f9;">
            <a href="<?php echo e(route('sirkulasi.returns.step1', $loan->loan_id)); ?>" class="btn btn-secondary d-inline-flex align-items-center" style="padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; text-decoration: none;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Step 1
            </a>
            
            <button type="submit" id="btnSubmitSelesai" class="btn btn-success d-inline-flex align-items-center" style="padding: 12px 28px; border-radius: 12px; font-weight: 700; font-size: 14px; background: linear-gradient(135deg, #10b981, #059669); border: none; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">
                Selesaikan Pengembalian
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" class="ms-2"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </button>
        </div>
    </form>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.book-row');
            const validationBox = document.getElementById('validationBox');
            const validationMessage = document.getElementById('validationMessage');
            const btnSubmit = document.getElementById('btnSubmitSelesai');
 
            function checkValidation() {
                let errors = [];
 
                rows.forEach(row => {
                    const judul = row.getAttribute('data-judul');
                    const totalPinjam = parseInt(row.getAttribute('data-total-pinjam')) || 0;
 
                    const baik = parseInt(row.querySelector('.input-baik').value) || 0;
                    const rusak = parseInt(row.querySelector('.input-rusak').value) || 0;
                    const hilang = parseInt(row.querySelector('.input-hilang').value) || 0;
 
                    const totalInput = baik + rusak + hilang;
 
                    if (totalInput !== totalPinjam) {
                        errors.push(
                            `Buku <strong>"${judul}"</strong> tidak cocok! Total pinjam: ${totalPinjam}, tapi total input kondisi kamu: ${totalInput}.`
                            );
                    }
                });
 
                // Ganti warna kotak info & atur tombol submit berdasarkan hasil validasi
                if (errors.length > 0) {
                    validationBox.style.backgroundColor = '#fef2f2';
                    validationBox.style.borderColor = '#fee2e2';
                    validationBox.style.borderLeftColor = '#ef4444';
                    validationMessage.innerHTML = errors.join('<br>') + '<br><span style="font-weight:bold;color:#b91c1c;">⚠️ Catatan: Anda tetap dapat men-submit form ini untuk pengembalian manual.</span>';
                    validationMessage.style.color = '#991b1b';
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                    btnSubmit.style.cursor = 'pointer';
                } else {
                    validationBox.style.backgroundColor = '#f0fdf4';
                    validationBox.style.borderColor = '#bbf7d0';
                    validationBox.style.borderLeftColor = '#10b981';
                    validationMessage.innerHTML =
                        '✅ <strong>Semua jumlah buku cocok!</strong> Siap untuk memproses penyelesaian pengembalian.';
                    validationMessage.style.color = '#15803d';
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                    btnSubmit.style.cursor = 'pointer';
                }
            }
 
            // Jalankan fungsi check pas pertama kali dibuka & setiap kali admin ganti angka inputan
            checkValidation();
            document.querySelectorAll('.input-kondisi').forEach(input => {
                input.addEventListener('input', checkValidation);
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/sirkulasi/returns/step2.blade.php ENDPATH**/ ?>