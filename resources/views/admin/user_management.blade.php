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
                                <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">Tambah User</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" id="tabelUser">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Role</th>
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

    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formTambahUser">
                        @csrf
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" id="username" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" id="email">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select class="form-control" id="role" required>
                                <option value="cashier">Cashier</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" id="password" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveUser()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formEditUser">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_id">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" id="edit_name" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" id="edit_username" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" id="edit_email">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select class="form-control" id="edit_role" required>
                                <option value="cashier">Cashier</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Password Baru (opsional)</label>
                            <input type="password" class="form-control" id="edit_password">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="updateUser()">Update</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let table;

        $(function() {
            table = $('#tabelUser').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('user_management.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'username', name: 'username' },
                    { data: 'email', name: 'email' },
                    { data: 'role', name: 'role' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ],
                order: [[1, 'asc']],
            });
        });

        function saveUser() {
            $.ajax({
                url: '{{ route('user_management.store') }}',
                method: 'POST',
                data: {
                    name: $('#name').val(),
                    username: $('#username').val(),
                    email: $('#email').val(),
                    role: $('#role').val(),
                    password: $('#password').val(),
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    $('#modalTambah').modal('hide');
                    $('#formTambahUser')[0].reset();
                    table.ajax.reload();
                    $.notify('User berhasil ditambahkan.', 'success');
                },
                error: function(xhr) {
                    $.notify(xhr.responseJSON?.message || 'Gagal menambah user.', 'error');
                }
            });
        }

        function editForm(url) {
            $.get(url)
                .done((response) => {
                    $('#edit_id').val(response.id);
                    $('#edit_name').val(response.name);
                    $('#edit_username').val(response.username);
                    $('#edit_email').val(response.email);
                    $('#edit_role').val(response.role);
                    $('#edit_password').val('');
                    $('#modalEdit').modal('show');
                })
                .fail(() => {
                    $.notify('Tidak dapat menampilkan data.', 'error');
                });
        }

        function updateUser() {
            const id = $('#edit_id').val();
            $.ajax({
                url: `/user-management/${id}`,
                method: 'POST',
                data: {
                    name: $('#edit_name').val(),
                    username: $('#edit_username').val(),
                    email: $('#edit_email').val(),
                    role: $('#edit_role').val(),
                    password: $('#edit_password').val(),
                    _token: '{{ csrf_token() }}',
                    _method: 'PUT'
                },
                success: function() {
                    $('#modalEdit').modal('hide');
                    $('#formEditUser')[0].reset();
                    table.ajax.reload();
                    $.notify('User berhasil diperbarui.', 'success');
                },
                error: function(xhr) {
                    $.notify(xhr.responseJSON?.message || 'Gagal update user.', 'error');
                }
            });
        }

        function deleteData(url) {
            swal.fire({
                title: 'Hapus user?',
                text: 'Data user akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.post(url, {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                })
                .done(() => {
                    table.ajax.reload();
                    $.notify('User berhasil dihapus.', 'success');
                })
                .fail((xhr) => {
                    $.notify(xhr.responseJSON?.message || 'Gagal menghapus user.', 'error');
                });
            });
        }
    </script>
@endsection
