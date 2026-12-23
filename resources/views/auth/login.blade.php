<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIRANA UIN STS Jambi</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="bg-login">
<div class="login-box">
    <h2>Login Sistem Peminjaman</h2>
    <p class="subtitle">UIN Sulthan Thaha Saifuddin Jambi</p>

    @if (session('status'))
        <div class="alert alert-success" style="text-align:center; font-size:13px;">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Username atau Email</label>
        <input type="text" name="login" value="{{ old('login') }}" placeholder="Masukkan Username atau Email" required autofocus>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>

    <p class="login-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        <br><br>
        <a href="{{ route('home') }}">← Kembali ke Beranda</a>
    </p>
</div>
</body>
</html>