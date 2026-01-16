<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryKuy - Modern SaaS</title>

    <!-- Custom CSS (Vanilla) -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <!-- Top Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="brand">
                <span>✨ LaundryKuy</span>
            </div>

            <ul class="nav-links">
                <li>
                    <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('transaksi.index')); ?>"
                        class="nav-link <?php echo e(request()->routeIs('transaksi.*') ? 'active' : ''); ?>">
                        Transaksi
                    </a>
                </li>
                <?php if(auth()->user()->role == 'owner'): ?>
                    <li>
                        <a href="<?php echo e(route('paket.index')); ?>"
                            class="nav-link <?php echo e(request()->routeIs('paket.*') ? 'active' : ''); ?>">
                            Data Paket
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Logout (Styled as a Link for consistency, or button) -->
                <li>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nav-link" style="background:none; border:none; cursor:pointer;">
                            Logout
                        </button>
                    </form>
                </li>
                <li>
                    <a href="<?php echo e(route('pelanggan.index')); ?>"
                        class="nav-link <?php echo e(request()->routeIs('pelanggan.*') ? 'active' : ''); ?>">
                        Data Pelanggan
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content centered -->
    <main class="main-container">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

</body>

</html><?php /**PATH C:\Users\ASUS TUF\Documents\PaketLaundry\resources\views/layouts/app.blade.php ENDPATH**/ ?>