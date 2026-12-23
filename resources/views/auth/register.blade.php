<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - SIRANA UIN STS Jambi</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="bg-login">
<div class="login-box" style="max-width: 500px;">
    <h2>Daftar Akun</h2>
    <p class="subtitle">UIN Sulthan Thaha Saifuddin Jambi</p>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama') }}" required autofocus>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" required>
            <small>Username digunakan untuk login ke sistem.</small>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label>NIM/NIK</label>
            <input type="text" name="nim" value="{{ old('nim') }}" required>
        </div>

        <div class="form-group">
            <label>Nomor Handphone</label>
            <input type="tel" name="no_hp" value="{{ old('no_hp') }}" required>
        </div>

        <div class="form-group">
            <label>Organisasi</label>
            <input type="text" name="organisasi" value="{{ old('organisasi') }}" required>
        </div>

        <div class="form-group">
            <label>Kartu Identitas (KTM/KTP) - PDF/JPG/PNG</label>
            <input type="file" name="kartu_identitas" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
        </div>

        <hr>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required minlength="5">
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required minlength="5">
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p class="login-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        <br><br>
        <a href="{{ route('home') }}">← Kembali ke Beranda</a>
    </p>
</div>
</body>
</html>