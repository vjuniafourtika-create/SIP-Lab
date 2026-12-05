<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIP-Lab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #dcecff, #f5f8ff);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(22, 75, 140, 0.15);
        }

        .login-header {
            background: linear-gradient(135deg, #164B8C, #287BC1);
            color: white;
            text-align: center;
            padding: 35px 25px;
        }

        .login-header h2 {
            font-weight: 800;
            margin-bottom: 8px;
        }

        .login-body {
            padding: 32px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #164B8C, #287BC1);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #123e73;
            color: white;
        }

        .login-footer {
            text-align: center;
            color: #7b8794;
            font-size: 13px;
            padding-bottom: 25px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-header">
            <div style="font-size: 45px; margin-bottom: 10px;">
                💻
            </div>

            <h2>SIP-Lab</h2>

            <p class="mb-0">
                Sistem Informasi Pengelolaan Laboratorium Komputer
            </p>
        </div>

        <div class="login-body">

            <h4 class="fw-bold text-center mb-2">
                Selamat Datang!
            </h4>

            <p class="text-muted text-center mb-4">
                Silakan login untuk melanjutkan.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Login
                </button>
            </form>

        </div>

        <div class="login-footer">
            © {{ date('Y') }} SIP-Lab
            <br>
            Sistem Pengelolaan Laboratorium Komputer
        </div>

    </div>

</body>
</html>
