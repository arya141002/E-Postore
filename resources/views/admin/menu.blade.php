@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">{{ $title }}</h4>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">Tambah Menu</button>
                    </div>
                  <div class="table-responsive">
                    <table class="table" id="tabelku">
                      <thead>
                        <tr>
                          <th>Label</th>
                          <th>Route Name</th>
                          <th>Icon</th>
                          <th>Order</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Menu Baru</h5>
                    <button type="button" class="btn-custom-close" data-dismiss="modal" aria-label="Close">
                        <i class="typcn typcn-times"></i>
                    </button>
                </div>
                <form id="formTambahMenu">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Label Menu</label>
                            <input type="text" id="label" name="label" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Route Name</label>
                            <input type="text" id="route_name" name="route_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Icon Class</label>
                            <select name="icon" id="iconSelect" class="form-control select2" style="width: 100%;">
                                <option value="">-- Pilih Icon --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Order</label>
                            <input type="number" id="order" name="order" class="form-control" value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="simpanMenu()">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Menu</h5>
                    <button type="button" class="btn-custom-close" data-dismiss="modal" aria-label="Close">
                        <i class="typcn typcn-times"></i>
                    </button>
                </div>
                <form id="formEditMenu">
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="form-group">
                            <label>Label Menu</label>
                            <input type="text" id="edit_label" name="label" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Route Name</label>
                            <input type="text" id="edit_route_name" name="route_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Icon Class</label>
                            <select name="icon" id="edit_iconSelect" class="form-control select2" style="width: 100%;">
                                <option value="">-- Pilih Icon --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Order</label>
                            <input type="number" id="edit_order" name="order" class="form-control" value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="simpanEditMenu()">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        let table;
        $(document).ready(function() {
            table = $('#tabelku').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('menus.data') }}",
                columns: [
                    { data: 'label', name: 'label' },
                    { data: 'route_name', name: 'route_name' },
                    { data: 'icon', name: 'icon',
                        render: function(data, type, row) {
                            return '<i class="' + data + '"></i>';
                        }
                     },
                    { data: 'order', name: 'order' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });

        $(document).ready(function() {
            const select = $('#iconSelect');
            let typcnIcons = [];

            // 1. Scan CSS (Jalankan sekali saja saat halaman siap)
            $.each(document.styleSheets, function(i, sheet) {
                try {
                    if (sheet.href && (sheet.href.includes('typcn') || sheet.href.includes('typicons'))) {
                        const rules = sheet.cssRules || sheet.rules;
                        $.each(rules, function(j, rule) {
                            if (rule.selectorText && rule.selectorText.startsWith('.typcn-')) {
                                let className = rule.selectorText.split(':')[0].split(',')[0].trim().replace('.', '');
                                typcnIcons.push('typcn ' + className);
                            }
                        });
                    }
                } catch (e) { }
            });

            typcnIcons = [...new Set(typcnIcons)].sort();
            typcnIcons.forEach(icon => {
                let cleanName = icon.replace('typcn typcn-', '');
                select.append(`<option value="${icon}">${cleanName}</option>`);
            });
          
            $('#modalTambah').on('hidden.bs.modal', function () {
                if (select.data('select2')) {
                    select.select2('destroy');
                }
            });
        });

        function simpanMenu() {
            let label = $('#label').val();
            let route_name = $('#route_name').val();
            let icon = $('#iconSelect').val();
            let order = $('#order').val();
            if (!label || !route_name || !icon || !order) {
                $('#label, #route_name, #iconSelect, #order').addClass('is-invalid');
                return;
            } else {
                $('#label, #route_name, #iconSelect, #order').removeClass('is-invalid');
            }
            $('#formTambahMenu button').prop('disabled', true);
            $.notify("Menyimpan menu...", "info");
            $.ajax({
                url: "{{ route('menus.store') }}",
                method: 'POST',
                data: {
                    label: label,
                    route_name: route_name,
                    icon: icon,
                    order: order,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#modalTambah').modal('hide');
                    $.notify("Menu berhasil disimpan", "success");
                    $('#formTambahMenu button').prop('disabled', false);
                    $('#formTambahMenu')[0].reset();
                    table.ajax.reload();
                },
                error: function(xhr) {
                    $.notify("Gagal menyimpan menu", "error");
                    $('#formTambahMenu button').prop('disabled', false);
                }
            });
        }

        $(document).ready(function() {
            const select = $('#edit_iconSelect');
            let typcnIcons = [];

            // 1. Scan CSS (Jalankan sekali saja saat halaman siap)
            $.each(document.styleSheets, function(i, sheet) {
                try {
                    if (sheet.href && (sheet.href.includes('typcn') || sheet.href.includes('typicons'))) {
                        const rules = sheet.cssRules || sheet.rules;
                        $.each(rules, function(j, rule) {
                            if (rule.selectorText && rule.selectorText.startsWith('.typcn-')) {
                                let className = rule.selectorText.split(':')[0].split(',')[0].trim().replace('.', '');
                                typcnIcons.push('typcn ' + className);
                            }
                        });
                    }
                } catch (e) { }
            });

            typcnIcons = [...new Set(typcnIcons)].sort();
            typcnIcons.forEach(icon => {
                let cleanName = icon.replace('typcn typcn-', '');
                select.append(`<option value="${icon}">${cleanName}</option>`);
            });
          
            $('#modalEdit').on('hidden.bs.modal', function () {
                if (select.data('select2')) {
                    select.select2('destroy');
                }
            });
        });

        function editMenu(id) {
            $.ajax({
                url: "{{ url('/menus') }}/" + id,
                method: 'GET',
                success: function(menu) {
                    $('#edit_id').val(menu.id);
                    $('#edit_label').val(menu.label);
                    $('#edit_route_name').val(menu.route_name);
                    $('#edit_iconSelect').val(menu.icon).trigger('change');
                    $('#edit_order').val(menu.order);
                    $('#modalEdit').data('id', id).modal('show');
                },
                error: function(xhr) {
                    $.notify("Gagal mengambil data menu", "error");
                }
            });
        }

        function simpanEditMenu() {
            let id = $('#edit_id').val();
            let label = $('#edit_label').val();
            let route_name = $('#edit_route_name').val();
            let icon = $('#edit_iconSelect').val();
            let order = $('#edit_order').val();
            if (!label || !route_name || !icon || !order) {
                $('#edit_label, #edit_route_name, #edit_iconSelect, #edit_order').addClass('is-invalid');
                return;
            } else {
                $('#edit_label, #edit_route_name, #edit_iconSelect, #edit_order').removeClass('is-invalid');
            }
            $('#formEditMenu button').prop('disabled', true);
            $.notify("Menyimpan perubahan menu...", "info");
            $.ajax({
                url: "{{ url('/menus') }}/" + id,
                method: 'POST',
                data: {
                    label: label,
                    route_name: route_name,
                    icon: icon,
                    order: order,
                    _token: '{{ csrf_token() }}',
                    _method: 'PUT'
                },
                success: function(response) {
                    $('#modalEdit').modal('hide');
                    $('formEditMenu button').prop('disabled', false);
                    $.notify("Menu berhasil diperbarui", "success");
                    $('#formEditMenu')[0].reset();
                    table.ajax.reload();
                },
                error: function(xhr) {
                    $.notify("Gagal memperbarui menu", "error");
                    $('#formEditMenu button').prop('disabled', false);
                }
            });
        }

        function deleteMenu(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data menu ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6', // Warna biru (Smart)
                cancelButtonColor: '#d33',    // Warna merah (Batal)
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true // Memposisikan tombol 'Batal' di kiri
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jalankan proses AJAX hapus di sini
                    $.ajax({
                        url: "{{ url('/menus') }}/" + id,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $.notify("Menu berhasil dihapus", "success");
                            table.ajax.reload(); // Refresh datatable kamu
                        },
                        error: function(xhr) {
                            $.notify("Gagal menghapus menu", "error");
                        }
                    });
                }
            });
        }
    </script>
@endsection