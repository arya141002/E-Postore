<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }
        h2, p {
            margin: 0 0 12px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">
    <h2>{{ $title }}</h2>
    <p>
        Periode:
        @if($dateFrom || $dateTo)
            {{ $dateFrom ? $dateFrom->locale('id')->translatedFormat('d F Y') : '-' }} s/d {{ $dateTo ? $dateTo->locale('id')->translatedFormat('d F Y') : '-' }}
        @else
            Semua tanggal
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Tanggal Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $index => $sale)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sale->product_name }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td class="text-right">Rp {{ number_format((float) $sale->total_price, 0, ',', '.') }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Data penjualan tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
