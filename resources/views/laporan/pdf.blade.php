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
        <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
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
            @foreach($transaksis as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td>{{ $t->pelanggan->nama }}</td>
                    <td>{{ $t->paket->nama_paket }}</td>
                    <td>{{ $t->berat_kg }} kg</td>
                    <td>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ $t->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Halaman ini dicetak otomatis oleh sistem.
    </div>
</body>

</html>