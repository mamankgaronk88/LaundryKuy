<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryKuy - Modern SaaS</title>

    <!-- Custom CSS (Vanilla) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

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
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('transaksi.index') }}"
                        class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                        Transaksi
                    </a>
                </li>
                @if(auth()->user()->role == 'owner')
                    <li>
                        <a href="{{ route('paket.index') }}"
                            class="nav-link {{ request()->routeIs('paket.*') ? 'active' : '' }}">
                            Data Paket
                        </a>
                    </li>
                @endif

                <!-- Logout (Styled as a Link for consistency, or button) -->
                <li>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-link" style="background:none; border:none; cursor:pointer;">
                            Logout
                        </button>
                    </form>
                </li>
                <li>
                    <a href="{{ route('pelanggan.index') }}"
                        class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                        Data Pelanggan
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content centered -->
    <main class="main-container">
        @yield('content')
    </main>

</body>

</html>