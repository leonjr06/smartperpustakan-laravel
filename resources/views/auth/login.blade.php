<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Smart Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            width: 100%;
            background: #ffffff;
            padding: 42px;
            border: 1px solid #e4ebe5;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(28, 59, 39, 0.08);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-logo img {
            width: 115px;
            height: 115px;
            object-fit: contain;
        }

        .login-card h2 {
            color: #17452f;
            font-size: 25px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 9px;
        }

        .login-description {
            color: #829087;
            font-size: 13px;
            text-align: center;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .login-card .form-group {
            margin-bottom: 21px;
        }

        .login-card label {
            display: block;
            margin-bottom: 9px;
            color: #34473a;
            font-size: 13px;
            font-weight: 650;
        }

        .login-card input {
            width: 100%;
            min-height: 51px;
            padding: 13px 15px;
            margin-bottom: 0;
            border: 1px solid #dfe7e0;
            border-radius: 10px;
            background: #fcfdfc;
            font-size: 14px;
        }

        .login-card input:focus {
            border-color: #528066;
            box-shadow: 0 0 0 4px rgba(50, 105, 70, 0.09);
            outline: none;
        }

        .login-card button {
            width: 100%;
            min-height: 52px;
            margin-top: 8px;
            background: #17452f;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            border-radius: 10px;
        }

        .login-card button:hover {
            background: #103522;
            transform: translateY(-2px);
        }

        .login-error {
            padding: 13px 15px;
            margin-bottom: 22px;
            border: 1px solid #f3d2d0;
            border-radius: 10px;
            background: #fff1f0;
            color: #b83d35;
            font-size: 13px;
        }

        .back-link {
            display: block;
            margin-top: 25px;
            text-align: center;
            color: #557765;
            font-size: 13px;
            font-weight: 600;
        }

        .back-link:hover {
            color: #103522;
        }

        .login-footer {
            text-align: center;
            color: #98a49b;
            font-size: 12px;
            margin-top: 22px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 23px;
            }

            .login-logo img {
                width: 95px;
                height: 95px;
            }

            .login-card h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-card">

            <div class="login-logo">
                <img src="{{ asset('images/smartlogo.jpg') }}" alt="Logo Smart Inovasi">
            </div>

            <h2>Smart Perpustakaan</h2>

            <p class="login-description">
                Selamat datang kembali.
                Silakan login untuk mengakses dashboard admin.
            </p>

            @if ($errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email Admin</label>
                    <input type="email" name="email" placeholder="Masukkan email admin" value="{{ old('email') }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit">
                    LOGIN ADMIN
                </button>
            </form>

            <a href="{{ route('attendance.index') }}" class="back-link">
                ← Kembali ke halaman absensi
            </a>

        </div>

        <div class="login-footer">
            © {{ date('Y') }} Smart Perpustakaan · Smart Inovasi
        </div>

    </div>

</body>

</html>