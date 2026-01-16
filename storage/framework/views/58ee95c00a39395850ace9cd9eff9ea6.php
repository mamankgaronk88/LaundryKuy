

<?php $__env->startSection('content'); ?>
    <div class="header">
    <h1 class="page-title">Dashboard Overview</h1>
    <div style="display: flex; gap: 0.75rem;">
        <?php if(auth()->user()->role == 'owner'): ?>
            <a href="<?php echo e(route('laporan.pdf')); ?>" class="btn" style="background-color: #ef4444; color: white; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);">
                📄 Download PDF
            </a>
            <a href="<?php echo e(route('laporan.excel')); ?>" class="btn" style="background-color: #10b981; color: white; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);">
                📊 Download Excel
            </a>
        <?php endif; ?>
        <a href="<?php echo e(route('transaksi.create')); ?>" class="btn btn-primary">
            + Buat Transaksi Baru
        </a>
    </div>
</div>

    <!-- Summary Cards -->
    <div class="grid-3">
        <div class="card">
            <div class="card-header">Total Transaksi Hari Ini</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary-color);">
                <?php echo e($todayTransactions ?? 0); ?>

            </div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Order Masuk</div>
        </div>

        <div class="card">
            <div class="card-header">Pendapatan Hari Ini</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--success-color, #10b981);">
                Rp <?php echo e(number_format($todayIncome ?? 0, 0, ',', '.')); ?>

            </div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Rupiah</div>
        </div>

        <div class="card">
            <div class="card-header">Total Pelanggan</div>
            <div style="font-size: 2rem; font-weight: 700; color: #f59e0b;">
                <?php echo e($totalCustomers ?? 0); ?>

            </div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Terdaftar</div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card">
        <div class="card-header">
            Grafik Pendapatan (7 Hari Terakhir)
        </div>
        <div style="position: relative; height: 300px; width: 100%;">
            <canvas id="incomeChart"></canvas>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('incomeChart').getContext('2d');

            // Data Placeholder (Nanti diganti data dari Controller)
            const labels = <?php echo json_encode($chartLabels ?? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']); ?>;
            const data = <?php echo json_encode($chartData ?? [0, 0, 0, 0, 0, 0, 0]); ?>;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: data,
                        backgroundColor: '#3b82f6',
                        borderRadius: 6,
                        barThickness: 40
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS TUF\Documents\PaketLaundry\resources\views/dashboard.blade.php ENDPATH**/ ?>