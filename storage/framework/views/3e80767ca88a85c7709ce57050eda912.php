<?php
    // $currentStep wajib dikirim dari controller
?>

<div class="stepper">
    <div class="step <?php echo e($currentStep > 1 ? 'completed' : ($currentStep == 1 ? 'active' : '')); ?>">
        <div class="circle">1</div>
        <span>Verifikasi Pengajuan</span>
    </div>

    <div class="line"></div>

    <div class="step <?php echo e($currentStep > 2 ? 'completed' : ($currentStep == 2 ? 'active' : '')); ?>">
        <div class="circle">2</div>
        <span>Pemilihan Buku</span>
    </div>

    <div class="line"></div>

    <div class="step <?php echo e($currentStep == 3 ? 'active' : ''); ?>">
        <div class="circle">3</div>
        <span>Rangkuman & BAST</span>
    </div>
</div><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/components/stepper.blade.php ENDPATH**/ ?>