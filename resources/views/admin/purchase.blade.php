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
                                <table class="table table-striped table-bordered" id="tabelPurchase">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Invoice</th>
                                            <th>Produk</th>
                                            <th>Supplier</th>
                                            <th>Qty</th>
                                            <th>Harga Beli</th>
                                            <th>Total</th>
                                            <th>User</th>
                                            <th>Tanggal Purchase</th>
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
            table = $('#tabelPurchase').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('purchase.data') }}',
                    data: function(d) {
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'invoice_number', name: 'invoice_number' },
                    { data: 'product_name', name: 'product_name' },
                    { data: 'supplier_name', name: 'supplier_name' },
                    { data: 'quantity', name: 'quantity' },
                    { data: 'unit_price', name: 'unit_price' },
                    { data: 'total_price', name: 'total_price' },
                    { data: 'cashier_name', name: 'cashier_name' },
                    { data: 'purchase_date', name: 'purchase_date' },
                ],
                order: [[8, 'desc']],
            });

            $('#btnFilter').on('click', function() {
                table.ajax.reload();
            });

            $('#btnReset').on('click', function() {
                $('#date_from').val('');
                $('#date_to').val('');
                table.ajax.reload();
            });
        });
    </script>
@endsection
