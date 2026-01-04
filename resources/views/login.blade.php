<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
        }

        .login-box {
            width: 400px;
            margin: 80px auto;
            text-align: center;
            border: 1px solid #000;
            padding: 25px;
        }

        .login-box h3 {
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }

        .form-group label {
            width: 90px;
            text-align: left;
        }

        .form-group input {
            width: 180px;
            padding: 5px;
            border: 1px solid #000;
        }

        .btn-login {
            padding: 5px 20px;
            margin-top: 10px;
            border: 1px solid #000;
            background-color: #fff;
            cursor: pointer;
        }

        .register-link {
            margin-top: 20px;
            font-size: 14px;
        }

        .alert {
            margin-bottom: 15px;
            color: red;
        }
    </style>
</head>
<body>

<div class="login-box">

    <h3>Sistem Informasi Pemesanan Penginapan</h3>

    {{-- Pesan Error --}}
    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn-login">login</button>
    </form>

    <div class="register-link">
        Belum memiliki akun ? <a href="/register">Daftar sekarang</a>
    </div>

</div>

</body>
</html>