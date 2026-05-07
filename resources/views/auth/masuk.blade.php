@extends('layouts.front')
@section('content')  
    <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo text-center">
                <img src="{{ asset('images/e-smart.png') }}" alt="logo">
              </div>
              <h6 class="font-weight-light">Sign in to continue.</h6>
              <form class="pt-3">
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="login" placeholder="Username atau Email">
                  <small id="login-error" class="text-danger"></small>
                </div>
                <div class="form-group">
                  <div class="input-group">
                    <input type="password" class="form-control form-control-lg" id="password" placeholder="Password">
                    <div class="input-group-append">
                      <button class="btn btn-outline-secondary d-flex align-items-center" type="button" id="togglePasswordBtn" aria-label="Toggle password visibility">
                        <span id="togglePasswordIcon" class="typcn typcn-eye-outline"></span>
                      </button>
                    </div>
                  </div>
                  <small id="password-error" class="text-danger"></small>
                </div>
                <div class="mt-3">
                  <a class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" id="button1" onclick="login()">SIGN IN</a>
                </div>
              </form>
            </div>
          </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');

            if (!toggleBtn || !passwordInput || !icon) return;

            toggleBtn.addEventListener('click', function() {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                icon.className = isHidden ? 'typcn typcn-eye' : 'typcn typcn-eye-outline';
            });
        });

        function login() {
            var loginInput = $('#login').val();
            var password = $('#password').val();
            if (loginInput == "" || password == "") {
                $.notify("Username/Email dan password tidak boleh kosong", "error");
                return false;
            }
            if (!validateLogin(loginInput)) {
                return false;
            }
            if (password.length < 8) {
                $('#password').addClass('is-invalid');
                $('#password-error').text('Password harus minimal 8 karakter');
                return false;
            } else {
                $('#password').removeClass('is-invalid');
                $('#password-error').text('');
            }
            $('#button1').prop('disabled', true).text('Logging in...');
            $.ajax({
                url: "{{ route('login') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    login: loginInput,
                    password: password
                },
                success: function(response) {
                    if (response.success) {
                        $.notify("Login berhasil! Redirecting...", "success");
                        setTimeout(function() {
                            window.location.href = "{{ route('dashboard') }}";
                        }, 1500);
                    } else {
                        $.notify(response.message, "error");
                    }
                },
                error: function(xhr) {
                    $.notify("Terjadi kesalahan saat login", "error");
                    $('#button1').prop('disabled', false).text('SIGN IN');
                }
            });
        }

        function validateLogin(loginInput) {
            // tidak boleh kosong
            if (loginInput === "") {
                $('#login').addClass('is-invalid');
                $('#login-error').text('Username/Email tidak boleh kosong');
                return false;
            }

            // tidak boleh ada spasi
            if (/\s/.test(loginInput)) {
                $('#login').addClass('is-invalid');
                $('#login-error').text('Username/Email tidak boleh mengandung spasi');
                return false;
            }

            // jika lolos semua
            $('#login').removeClass('is-invalid');
            $('#login-error').text('');
            return true;
        }
    </script>
@endsection
