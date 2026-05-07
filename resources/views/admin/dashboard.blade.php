@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="card-title mb-1">Dashboard</h4>
                    <p class="mb-0 text-muted">Ringkasan operasional toko hari ini</p>
                </div>
                <div>
                    <a href="{{ route('point_of_sales') }}" class="btn btn-primary btn-sm">Buka POS</a>
                    <a href="{{ route('purchase') }}" class="btn btn-outline-primary btn-sm ml-2">Input Purchase</a>
                    <a href="{{ route('stock.opname') }}" class="btn btn-outline-secondary btn-sm ml-2">Stock Opname</a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Omzet Hari Ini</p>
                            <h4 class="mb-0">Rp {{ number_format($kpi['omzet_today'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Transaksi Hari Ini</p>
                            <h4 class="mb-0">{{ number_format($kpi['transactions_today'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Produk Terjual (Qty)</p>
                            <h4 class="mb-0">{{ number_format($kpi['items_sold_today'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted mb-1">Estimasi Laba Kotor</p>
                            <h4 class="mb-0">Rp {{ number_format($kpi['estimated_gross_profit_today'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Tren 7 Hari Terakhir</h5>
                            <div class="chart-box chart-box-main">
                                <canvas id="salesPurchaseChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Status Stok</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span>SKU Aktif</span>
                                <strong>{{ number_format($kpi['sku_active'], 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Stok Menipis</span>
                                <strong class="text-warning">{{ number_format($kpi['low_stock'], 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Stok Habis</span>
                                <strong class="text-danger">{{ number_format($kpi['out_of_stock'], 0, ',', '.') }}</strong>
                            </div>
                            <div class="chart-box chart-box-side">
                                <canvas id="stockFlowChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Top Produk 30 Hari</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Qty</th>
                                            <th>Omzet</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topProducts as $item)
                                            <tr>
                                                <td>{{ $item->product_name }}</td>
                                                <td>{{ number_format($item->sold_qty, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($item->sold_amount, 0, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">Belum ada data penjualan</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Transaksi Terbaru</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Kasir</th>
                                            <th>Metode</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentTransactions as $trx)
                                            <tr>
                                                <td>{{ $trx->invoice_number }}</td>
                                                <td>{{ $trx->cashier_name ?? '-' }}</td>
                                                <td>{{ strtoupper($trx->payment_method) }}</td>
                                                <td>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada transaksi</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Alert Stok Kritis</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SKU</th>
                                            <th>Nama Produk</th>
                                            <th>Stok Saat Ini</th>
                                            <th>Minimum Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($criticalStocks as $stock)
                                            <tr>
                                                <td>{{ $stock->sku }}</td>
                                                <td>{{ $stock->name }}</td>
                                                <td class="{{ $stock->stock <= 0 ? 'text-danger font-weight-bold' : 'text-warning font-weight-bold' }}">
                                                    {{ $stock->stock }}
                                                </td>
                                                <td>{{ $stock->minimum_stock }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Semua stok masih aman</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .chart-box {
            position: relative;
            width: 100%;
        }
        .chart-box-main {
            height: 260px;
        }
        .chart-box-side {
            height: 210px;
        }
    </style>

    <script>
        $(function() {
            const labels = @json($charts['labels']);
            const salesData = @json($charts['sales']);
            const purchaseData = @json($charts['purchases']);
            const stockInData = @json($charts['stock_in']);
            const stockOutData = @json($charts['stock_out']);

            new Chart(document.getElementById('salesPurchaseChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Penjualan',
                            data: salesData,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.12)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Pembelian',
                            data: purchaseData,
                            borderColor: '#0f766e',
                            backgroundColor: 'rgba(15, 118, 110, 0.12)',
                            fill: true,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            new Chart(document.getElementById('stockFlowChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Stok Masuk',
                            data: stockInData,
                            backgroundColor: '#16a34a'
                        },
                        {
                            label: 'Stok Keluar',
                            data: stockOutData,
                            backgroundColor: '#dc2626'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
@endsection
