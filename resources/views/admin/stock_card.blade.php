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
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="product_id">Produk</label>
                                    <select id="product_id" class="form-control">
                                        <option value="">Semua Produk</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="date_from">Tanggal Dari</label>
                                    <input type="date" id="date_from" class="form-control">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="date_to">Tanggal Sampai</label>
                                    <input type="date" id="date_to" class="form-control">
                                </div>
                                <div class="col-md-2 d-flex align-items-end mb-2">
                                    <button type="button" class="btn btn-info btn-block" id="btnFilter">Filter</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="tabelStockCard">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Produk</th>
                                            <th>Ref</th>
                                            <th>Tipe</th>
                                            <th>Arah</th>
                                            <th>Qty</th>
                                            <th>Stok Sebelum</th>
                                            <th>Stok Sesudah</th>
                                            <th>User</th>
                                            <th>Catatan</th>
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
            table = $('#tabelStockCard').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('stock.card.data') }}',
                    data: function(d) {
                        d.product_id = $('#product_id').val();
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'movement_date', name: 'movement_date' },
                    { data: 'product_name', name: 'product_name' },
                    { data: 'reference_number', name: 'reference_number' },
                    { data: 'source_type', name: 'source_type' },
                    { data: 'direction', name: 'direction' },
                    { data: 'quantity', name: 'quantity' },
                    { data: 'stock_before', name: 'stock_before' },
                    { data: 'stock_after', name: 'stock_after' },
                    { data: 'user_name', name: 'user_name' },
                    { data: 'notes', name: 'notes' },
                ],
                order: [[1, 'desc']]
            });

            $('#btnFilter').on('click', function() {
                table.ajax.reload();
            });
        });
    </script>
@endsection
