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

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('stock.opname.store') }}">
                                @csrf
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label for="opname_date">Tanggal Opname</label>
                                        <input type="datetime-local" name="opname_date" id="opname_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                                    </div>
                                    <div class="col-md-9">
                                        <label for="notes">Catatan Umum</label>
                                        <input type="text" name="notes" id="notes" class="form-control" placeholder="Catatan stock opname...">
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>SKU</th>
                                                <th>Nama Produk</th>
                                                <th>Stok Sistem</th>
                                                <th>Stok Fisik</th>
                                                <th>Selisih</th>
                                                <th>Catatan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($products as $index => $product)
                                                <tr>
                                                    <td>{{ $product->sku }}</td>
                                                    <td>{{ $product->name }}</td>
                                                    <td>
                                                        <span class="system-stock" data-index="{{ $index }}">{{ $product->stock }}</span>
                                                        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" min="0" class="form-control physical-stock"
                                                            data-index="{{ $index }}"
                                                            name="items[{{ $index }}][physical_stock]"
                                                            value="{{ $product->stock }}">
                                                    </td>
                                                    <td>
                                                        <span class="difference" id="difference_{{ $index }}">0</span>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control" name="items[{{ $index }}][notes]" placeholder="Opsional">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary">Simpan Stock Opname</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            $('.physical-stock').on('input', function() {
                const index = $(this).data('index');
                const physical = Number($(this).val() || 0);
                const system = Number($(`.system-stock[data-index="${index}"]`).text() || 0);
                const diff = physical - system;
                $(`#difference_${index}`).text(diff);
            });
        });
    </script>
@endsection
