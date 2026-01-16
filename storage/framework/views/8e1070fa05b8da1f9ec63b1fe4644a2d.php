<!DOCTYPE html>
<html>

<head>
    <title>Laporan Bisnis</title>
    <style>
        body {
            font-family: sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .table th,
        .table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        .table th {
            background-color: #f0f0f0;
        }

        .total {
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: 0;
            font-size: 10px;
            width: 100%;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Transaksi LaundryKuy</h2>
        <p>Dicetak pada: <?php echo e(date('d-m-Y H:i')); ?></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($t->tanggal_masuk)->format('d/m/Y')); ?></td>
                    <td><?php echo e($t->pelanggan->nama); ?></td>
                    <td><?php echo e($t->paket->nama_paket); ?></td>
                    <td><?php echo e($t->berat_kg); ?> kg</td>
                    <td>Rp <?php echo e(number_format($t->total_bayar, 0, ',', '.')); ?></td>
                    <td><?php echo e($t->status); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="footer">
        Halaman ini dicetak otomatis oleh sistem.
    </div>
</body>

</html><?php /**PATH C:\Users\ASUS TUF\Documents\PaketLaundry\resources\views/laporan/pdf.blade.php ENDPATH**/ ?>