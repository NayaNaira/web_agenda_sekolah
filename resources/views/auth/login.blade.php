<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — E-Agenda Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
<form method="POST" action="{{ route('login.store') }}" class="card login">
    @csrf
    <h1>E-Agenda Sekolah</h1>
    <p class="muted">Masuk untuk mengelola data.</p>

    <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus>
        @error('username') <div class="err">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
    </div>
    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    <button class="btn primary block" type="submit">Masuk</button>
</form>
</body>
</html>
