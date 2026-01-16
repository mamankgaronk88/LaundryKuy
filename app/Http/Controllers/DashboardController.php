<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Summary Cards
        $todayTransactions = Transaksi::whereDate('created_at', Carbon::today())->count();
        $todayIncome = Transaksi::whereDate('created_at', Carbon::today())->sum('total_bayar');
        $totalCustomers = Pelanggan::count();

        // 2. Chart Data (7 Hari Terakhir)
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('d M'); // e.g. 16 Jan

            $income = Transaksi::whereDate('created_at', $date)->sum('total_bayar');
            $chartData[] = $income;
        }

        return view('dashboard', compact(
            'todayTransactions',
            'todayIncome',
            'totalCustomers',
            'chartLabels',
            'chartData'
        ));
    }
}
