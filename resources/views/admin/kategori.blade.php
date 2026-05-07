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
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">Tambah Kategori</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="tabelku">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Parent Kategori</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Kategori</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formTambahKategori">
                        <div class="form-group">
                            <label for="namaKategori">Nama Kategori</label>
                            <input type="text" class="form-control" id="namaKategori" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="parentKategori">Parent Kategori</label>
                            <select class="form-control" id="parentKategori" name="parent_id">
                                <option value="">Tidak Ada</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="deskripsiKategori">Deskripsi Kategori</label>
                            <textarea class="form-control" id="deskripsiKategori" name="description" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="slugKategori">Slug Kategori</label>
                            <input type="text" class="form-control" id="slugKategori" name="slug" required placeholder="Misal: makanan-minuman">
                        </div>
                        <div class="modal-footer">
                            <button id="button2" type="button" class="btn btn-primary" onclick="simpanKategori()">Simpan</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Kategori</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formEditKategori">
                        <input type="hidden" id="editIdKategori" name="id">
                        <div class="form-group">
                            <label for="editNamaKategori">Nama Kategori</label>
                            <input type="text" class="form-control" id="editNamaKategori" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="editParentKategori">Parent Kategori</label>
                            <select class="form-control" id="editParentKategori" name="parent_id">
                                <option value="">Tidak Ada</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editDeskripsiKategori">Deskripsi Kategori</label>
                            <textarea class="form-control" id="editDeskripsiKategori" name="description" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="editSlugKategori">Slug Kategori</label>
                            <input type="text" class="form-control" id="editSlugKategori" name="slug" required placeholder="Misal: makanan-minuman">
                        </div>
                        <div class="modal-footer">
                            <button id="buttonEdit" type="button" class="btn btn-primary" onclick="updateKategori()">Update</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let table;
        $(document).ready(function() {
            table = $('#tabelku').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('categories.data') }}',
                columns: [
                    { data: 'name', name: 'name' },
                    { data: 'parent_name', name: 'parent_name', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                language: {
                    emptyTable: "Data kategori belum tersedia",
                    zeroRecords: "Tidak ada data yang cocok",
                }
            });
        });

        function simpanKategori() {
            const data = {
                name: $('#namaKategori').val(),
                parent_id: $('#parentKategori').val(),
                description: $('#deskripsiKategori').val(),
                slug: $('#slugKategori').val(),
                _token: '{{ csrf_token() }}'
            };
            if (!data.name || !data.slug) {
                $.notify("Nama kategori dan slug wajib diisi", "error");
                return;
            }
            $('#button2').prop('disabled', true);
            $('#button2').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...');
            $.ajax({
                url: '{{ route('categories.store') }}',
                method: 'POST',
                data: data,
                success: function(response) {
                    $('#modalTambah').modal('hide');
                    table.ajax.reload();
                    $('#formTambahKategori')[0].reset();
                    $('#button2').prop('disabled', false);
                    $('#button2').html('Simpan');
                    $.notify("Kategori berhasil disimpan", "success");
                },
                error: function(xhr) {
                    let errorMessage = "Terjadi kesalahan saat menyimpan kategori.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    $('#formTambahKategori')[0].reset();
                    $('#button2').prop('disabled', false);
                    $('#button2').html('Simpan');
                    $.notify(errorMessage, "error");
                    $('#modalTambah').modal('hide');
                }
            });
        }

        function editCategory(id) {
            $.ajax({
                url: '/categories/' + id,
                method: 'GET',
                success: function(response) {
                    $('#editIdKategori').val(response.id);
                    $('#editNamaKategori').val(response.name);
                    $('#editParentKategori').val(response.parent_id);
                    $('#editDeskripsiKategori').val(response.description);
                    $('#editSlugKategori').val(response.slug);
                    $('#modalEdit').modal('show');
                },
                error: function() {
                    $.notify("Gagal mengambil data kategori", "error");
                }
            });
        }

        function updateKategori() {
            const id = $('#editIdKategori').val();
            const data = {
                name: $('#editNamaKategori').val(),
                parent_id: $('#editParentKategori').val(),
                description: $('#editDeskripsiKategori').val(),
                slug: $('#editSlugKategori').val(),
                _token: '{{ csrf_token() }}',
                _method: 'PUT'
            };
            if (!data.name || !data.slug) {
                $.notify("Nama kategori dan slug wajib diisi", "error");
                return;
            }
            $('#buttonEdit').prop('disabled', true);
            $('#buttonEdit').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...');
            $.ajax({
                url: '/categories/' + id,
                method: 'POST',
                data: data,
                success: function(response) {
                    $('#formEditKategori')[0].reset();
                    $('#modalEdit').modal('hide');
                    $('#buttonEdit').prop('disabled', false);
                    $('#buttonEdit').html('Update');
                    table.ajax.reload();
                    $.notify("Kategori berhasil diperbarui", "success");
                },
                error: function(xhr) {
                    $('#formEditKategori')[0].reset();
                    $('#buttonEdit').prop('disabled', false);
                    $('#buttonEdit').html('Update');
                    let errorMessage = "Terjadi kesalahan saat memperbarui kategori.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    $.notify(errorMessage, "error");
                    $('#modalEdit').modal('hide');
                }
            });
        }

        function deleteCategory(id) {
            swal.fire({
                title: "Apakah Anda yakin?",
                text: "Data kategori akan dihapus secara permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#3085d6', // Warna biru (Smart)
                cancelButtonColor: '#d33',    // Warna merah (Batal)
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }) .then((willDelete) => {
                if (willDelete) {
                    performDelete(id);
                }
            });
        }
        function performDelete(id) {
            $.ajax({
                url: '/categories/' + id,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    table.ajax.reload();
                    $.notify("Kategori berhasil dihapus", "success");
                },
                error: function() {
                    $.notify("Gagal menghapus kategori", "error");
                }
            });
        }
    </script>
@endsection