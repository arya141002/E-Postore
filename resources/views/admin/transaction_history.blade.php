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
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="tabelTransactionHistory">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Invoice</th>
                                        <th>Tanggal</th>
                                        <th>Kasir</th>
                                        <th>Member</th>
                                        <th>Metode</th>
                                        <th>Diskon Manual</th>
                                        <th>Diskon Poin</th>
                                        <th>Poin Dipakai</th>
                                        <th>Poin Didapat</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let table;

        $(function() {
            table = $('#tabelTransactionHistory').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('transaction_history.data') }}',
                    data: function(d) {
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'invoice_number', name: 'invoice_number' },
                    { data: 'sale_date', name: 'sale_date' },
                    { data: 'cashier_name', name: 'cashier_name' },
                    { data: 'member_name', name: 'member_name' },
                    { data: 'payment_method', name: 'payment_method' },
                    { data: 'manual_discount', name: 'manual_discount' },
                    { data: 'point_discount_amount', name: 'point_discount_amount' },
                    { data: 'points_redeemed', name: 'points_redeemed' },
                    { data: 'points_earned', name: 'points_earned' },
                    { data: 'total_amount', name: 'total_amount' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                order: [[2, 'desc']],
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
