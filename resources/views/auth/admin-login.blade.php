<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kost Ibu Lia</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <h2>KOST IBU LIA</h2>
        <p>Admin Dashboard (Pemilik / Penjaga)</p>

        @if(session('error'))
            <div class="login-error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <label>Username</label>
            <input type="text" name="username" placeholder="pemilik / penjaga" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            <button type="submit">LOGIN</button>
        </form>
        <p style="margin-top:15px;"><a href="{{ route('home') }}" style="color:#1769aa;text-decoration:none;">← Kembali ke Halaman Utama</a></p>
    </div>
</div>
</body>
</html>
