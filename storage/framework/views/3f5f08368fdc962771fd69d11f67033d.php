

<?php $__env->startSection('content'); ?>
    <div class="header">
        <h1 class="page-title">Data Paket Laundry</h1>
        <a href="<?php echo e(route('paket.create')); ?>" class="btn btn-primary">
            + Tambah Paket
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
                        <th width="5%">No</th>
                        <th>Nama Paket</th>
                        <th>Harga / Kg</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pakets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td style="font-weight: 500;"><?php echo e($paket->nama_paket); ?></td>
                            <td>Rp <?php echo e(number_format($paket->harga_per_kg, 0, ',', '.')); ?></td>
                            <td>
                                <a href="<?php echo e(route('paket.edit', $paket->id)); ?>"
                                    style="color: #3b82f6; text-decoration: none; margin-right: 0.5rem;">
                                    Edit
                                </a>
                                <form action="<?php echo e(route('paket.destroy', $paket->id)); ?>" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" style="background:none; border:none; color: #ef4444; cursor:pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8; padding: 2rem;">
                                Belum ada data paket.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS TUF\Documents\PaketLaundry\resources\views/paket/index.blade.php ENDPATH**/ ?>