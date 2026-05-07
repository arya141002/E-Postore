@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">{{ $title }}</h4>
                                <a href="{{ route('sales.print') }}" target="_blank" id="btnPrint" class="btn btn-primary">
                                    Cetak Laporan
                                </a>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label for="date_from">Tanggal Dari</label>
                                    <input type="date" id="date_from" class="form-control">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="date_to">Tanggal Sampai</label>
                                    <input type="date" id="date_to" class="form-control">
                                </div>
                                <div class="col-md-6 d-flex align-items-end mb-2">
                                    <button type="button" class="btn btn-info mr-2" id="btnFilter">Filter</button>
                                    <button type="button" class="btn btn-light" id="btnReset">Reset</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="tabelku">
                                    <thead>
                                        <tr>
                                            <th> No </th>
                                            <th> Nama Produk </th>
                                            <th> Jumlah </th>
                                            <th> Total Harga </th>
                                            <th> Tanggal Penjualan </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        let table;

        $(function() {
            table = $('#tabelku').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('sales.data') }}',
                    data: function(d) {
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'product_name', name: 'product_name' },
                    { data: 'quantity', name: 'quantity' },
                    { data: 'total_price', name: 'total_price' },
                    { data: 'sale_date', name: 'sale_date' },
                ],
                order: [[4, 'desc']],
            });

            $('#btnFilter').on('click', function() {
                table.ajax.reload();
                updatePrintUrl();
            });

            $('#btnReset').on('click', function() {
                $('#date_from').val('');
                $('#date_to').val('');
                table.ajax.reload();
                updatePrintUrl();
            });
        });

        function updatePrintUrl() {
            const dateFrom = $('#date_from').val();
            const dateTo = $('#date_to').val();
            const params = new URLSearchParams();

            if (dateFrom) {
                params.append('date_from', dateFrom);
            }

            if (dateTo) {
                params.append('date_to', dateTo);
            }

            const baseUrl = '{{ route('sales.print') }}';
            $('#btnPrint').attr('href', params.toString() ? `${baseUrl}?${params.toString()}` : baseUrl);
        }
    </script>
@endsection
