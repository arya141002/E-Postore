@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-8 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">{{ $title }}</h4>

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

                            <form action="{{ route('system_management.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="app_name">Nama Aplikasi</label>
                                    <input type="text" class="form-control" id="app_name" name="app_name" value="{{ old('app_name', $setting->app_name) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="store_name">Nama Toko</label>
                                    <input type="text" class="form-control" id="store_name" name="store_name" value="{{ old('store_name', $setting->store_name) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email Toko</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $setting->email) }}">
                                </div>

                                <div class="form-group">
                                    <label for="phone">Telepon Toko</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $setting->phone) }}">
                                </div>

                                <div class="form-group">
                                    <label for="address">Alamat Toko</label>
                                    <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $setting->address) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="hidden" name="notification_enabled" value="0">
                                        <input class="form-check-input" type="checkbox" id="notification_enabled" name="notification_enabled" value="1"
                                            {{ old('notification_enabled', $setting->notification_enabled) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="notification_enabled">
                                            Aktifkan Notifikasi
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
