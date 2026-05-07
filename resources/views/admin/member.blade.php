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
                                <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">Tambah Member</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" id="tabelMember">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>ID Member</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Level</th>
                                            <th>Poin</th>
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
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Member</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <form id="formTambahMember">
                        @csrf
                        <div class="form-group">
                            <label>ID Member (No HP)</label>
                            <input type="text" class="form-control" id="id" required>
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" id="email">
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea class="form-control" id="address"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Level</label>
                            <select class="form-control" id="level">
                                <option value="regular">Regular</option>
                                <option value="silver">Silver</option>
                                <option value="gold">Gold</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Poin Awal</label>
                            <input type="number" min="0" class="form-control" id="points" value="0">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveMember()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Member</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <form id="formEditMember">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_id">
                        <div class="form-group">
                            <label>ID Member</label>
                            <input type="text" class="form-control" id="edit_member_id" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" id="edit_name" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" id="edit_email">
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea class="form-control" id="edit_address"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Level</label>
                            <select class="form-control" id="edit_level">
                                <option value="regular">Regular</option>
                                <option value="silver">Silver</option>
                                <option value="gold">Gold</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Poin</label>
                            <input type="number" min="0" class="form-control" id="edit_points">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="updateMember()">Update</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let table;

        $(function() {
            table = $('#tabelMember').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('member.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'level', name: 'level' },
                    { data: 'points', name: 'points' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
            });
        });

        function saveMember() {
            $.ajax({
                url: '{{ route('member.store') }}',
                method: 'POST',
                data: {
                    id: $('#id').val(),
                    name: $('#name').val(),
                    email: $('#email').val(),
                    address: $('#address').val(),
                    level: $('#level').val(),
                    points: $('#points').val(),
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    $('#modalTambah').modal('hide');
                    $('#formTambahMember')[0].reset();
                    table.ajax.reload();
                    $.notify('Member berhasil ditambahkan.', 'success');
                },
                error: function(xhr) {
                    $.notify(xhr.responseJSON?.message || 'Gagal menambah member.', 'error');
                }
            });
        }

        function editForm(url) {
            $.get(url)
                .done((response) => {
                    $('#edit_id').val(response.id);
                    $('#edit_member_id').val(response.id);
                    $('#edit_name').val(response.name);
                    $('#edit_email').val(response.email);
                    $('#edit_address').val(response.address);
                    $('#edit_level').val(response.level);
                    $('#edit_points').val(response.points);
                    $('#modalEdit').modal('show');
                });
        }

        function updateMember() {
            const id = $('#edit_id').val();
            $.ajax({
                url: `/member/${id}`,
                method: 'POST',
                data: {
                    name: $('#edit_name').val(),
                    email: $('#edit_email').val(),
                    address: $('#edit_address').val(),
                    level: $('#edit_level').val(),
                    points: $('#edit_points').val(),
                    _token: '{{ csrf_token() }}',
                    _method: 'PUT'
                },
                success: function() {
                    $('#modalEdit').modal('hide');
                    $('#formEditMember')[0].reset();
                    table.ajax.reload();
                    $.notify('Member berhasil diperbarui.', 'success');
                },
                error: function(xhr) {
                    $.notify(xhr.responseJSON?.message || 'Gagal update member.', 'error');
                }
            });
        }

        function deleteData(url) {
            swal.fire({
                title: 'Hapus member?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.post(url, {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                })
                .done(() => {
                    table.ajax.reload();
                    $.notify('Member berhasil dihapus.', 'success');
                })
                .fail((xhr) => {
                    $.notify(xhr.responseJSON?.message || 'Gagal menghapus member.', 'error');
                });
            });
        }
    </script>
@endsection
