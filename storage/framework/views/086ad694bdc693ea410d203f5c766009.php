

<?php $__env->startSection('content'); ?>
    <div class="header">
        <h1 class="page-title">Data Transaksi</h1>
        <a href="<?php echo e(route('transaksi.create')); ?>" class="btn btn-primary">
            + Buat Transaksi Baru
        </a>
    </div>

    <?php if(session('success')): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Masuk</th>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Berat (Kg)</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d M Y')); ?></td>
                            <td><?php echo e($transaksi->pelanggan->nama); ?></td>
                            <td><?php echo e($transaksi->paket->nama_paket); ?></td>
                            <td><?php echo e($transaksi->berat_kg); ?> kg</td>
                            <td style="font-weight: 600;">Rp <?php echo e(number_format($transaksi->total_bayar, 0, ',', '.')); ?></td>
                            <td>
                                <span class="badge badge-warning"><?php echo e($transaksi->status); ?></span>
                            </td>
                            <td>
                                <!-- Simple Action Logic (Could be expanded) -->
                                <form action="<?php echo e(route('transaksi.update', $transaksi->id)); ?>" method="POST"
                                    style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <!-- Basic toggle or separate form could be better, simplified here -->
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="btn"
                                        style="font-size: 0.8rem; background: #e0f2fe; color: #0284c7;">
                                        Tandai Selesai
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 2rem;">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS TUF\Documents\PaketLaundry\resources\views/transaksi/index.blade.php ENDPATH**/ ?>