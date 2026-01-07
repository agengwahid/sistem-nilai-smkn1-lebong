<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Nilai SMKN 1 Lebong</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(
                180deg,
                #f1f5f9 0%,
                #e2e8f0 100%
            );
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        .login-wrapper {
            width: 100%;
        }

        .login-card {
            max-width: 420px;
            margin: auto;
            border-radius: 16px;
            border: none;
            box-shadow: 0 25px 50px rgba(0,0,0,.12);
        }

        .login-header {
            text-align: center;
            padding: 32px 24px 16px;
        }

        .login-header img {
            height: 70px;
            margin-bottom: 10px;
        }

        .login-header h5 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .login-header small {
            color: #64748b;
        }

        .login-body {
            padding: 24px 32px 32px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
        }

        .form-control {
            height: 42px;
            border-radius: 10px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 .2rem rgba(37,99,235,.15);
            border-color: #2563eb;
        }

        .btn-login {
            height: 44px;
            border-radius: 10px;
            font-weight: 600;
            background-color: #2563eb;
            border: none;
        }

        .btn-login:hover {
            background-color: #1e40af;
        }

        .login-footer {
            text-align: center;
            font-size: 13px;
            color: #64748b;
            margin-top: 16px;
        }
    </style>
</head>
<body>

<div class="container login-wrapper">
    <div class="row justify-content-center">
        <div class="col-12">

            <div class="card login-card">
                
                {{-- HEADER --}}
                <div class="login-header">
                    <img src="{{ asset('images/logosmkn1lebong.png') }}" alt="Logo SMKN 1 Lebong">
                    <h5>Sistem Pengolahan Nilai</h5>
                    <small>SMKN 1 Lebong</small>
                </div>

                {{-- BODY --}}
                <div class="login-body">

                    {{-- ERROR --}}
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Username (NIP / NIS)
                            </label>
                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   placeholder="Masukkan username"
                                   required
                                   autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Password
                            </label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-login w-100">
                            Login
                        </button>
                    </form>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="login-footer">
                © {{ date('Y') }} Sistem Nilai SMKN 1 Lebong
            </div>

        </div>
    </div>
</div>

</body>
</html>
