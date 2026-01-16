

<?php $__env->startSection('content'); ?>
    <div class="header">
        <h1 class="page-title">Buat Transaksi Baru</h1>
    </div>

    <div class="card">
        <form action="<?php echo e(route('transaksi.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label class="form-label">Pilih Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php $__currentLoopData = $pelanggans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pelanggan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($pelanggan->id); ?>"><?php echo e($pelanggan->nama); ?> - <?php echo e($pelanggan->no_hp); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Pilih Paket Laundry</label>
                <select name="paket_id" class="form-select" required>
                    <option value="">-- Pilih Paket --</option>
                    <?php $__currentLoopData = $pakets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($paket->id); ?>">
                            <?php echo e($paket->nama_paket); ?> (Rp <?php echo e(number_format($paket->harga_per_kg)); ?> / kg)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Berat Laundry (Kg)</label>
                <input type="number" name="berat_kg" class="form-control" placeholder="Contoh: 3" min="1" step="0.1"
                    required>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                <a href="<?php echo e(route('transaksi.index')); ?>" class="btn"
                    style="background-color: #e2e8f0; margin-left: 1rem;">Batal</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS TUF\Documents\PaketLaundry\resources\views/transaksi/create.blade.php ENDPATH**/ ?>