@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-7 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">Profil Saya</h4>

                            @if (session('status') === 'profile-updated')
                                <div class="alert alert-success">Profil berhasil diperbarui.</div>
                            @endif

                            @if ($errors->updateProfileInformation->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->updateProfileInformation->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if ($errors->any() && !$errors->updateProfileInformation->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <div class="form-group">
                                    <label for="profile_photo">Foto Profil</label>
                                    <div class="mb-2">
                                        @if($user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto Profil" class="img-thumbnail" style="width: 96px; height: 96px; object-fit: cover;">
                                        @else
                                            <div class="border rounded d-flex align-items-center justify-content-center" style="width: 96px; height: 96px;">
                                                <i class="typcn typcn-user-outline" style="font-size: 36px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <input id="profile_photo" name="profile_photo" type="file" class="form-control" accept="image/*">
                                    <small class="text-muted">Maksimal 2MB (jpg, png, webp, dll).</small>
                                </div>

                                <div class="form-group">
                                    <label for="name">Nama</label>
                                    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input id="username" name="username" type="text" class="form-control" value="{{ old('username', $user->username) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}">
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Profil</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">Ubah Password</h4>

                            @if (session('status') === 'password-updated')
                                <div class="alert alert-success">Password berhasil diperbarui.</div>
                            @endif

                            @if ($errors->updatePassword->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->updatePassword->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="post" action="{{ route('password.update') }}">
                                @csrf
                                @method('put')

                                <div class="form-group">
                                    <label for="current_password">Password Saat Ini</label>
                                    <div class="input-group">
                                        <input id="current_password" name="current_password" type="password" class="form-control" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#current_password">Lihat</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password Baru</label>
                                    <div class="input-group">
                                        <input id="password" name="password" type="password" class="form-control" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">Lihat</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                                    <div class="input-group">
                                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation">Lihat</button>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-warning">Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function() {
            $('.toggle-password').on('click', function() {
                const target = $(this).data('target');
                const $input = $(target);
                const isPassword = $input.attr('type') === 'password';
                $input.attr('type', isPassword ? 'text' : 'password');
                $(this).text(isPassword ? 'Sembunyikan' : 'Lihat');
            });
        });
    </script>
@endsection
