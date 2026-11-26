<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - KursusKu</title>
</head>
<body style="font-family:Arial;background:#eff6ff;padding:40px">

<div style="background:white;padding:30px;max-width:450px;margin:auto;border-radius:10px">

    <h2>Buat Password Baru</h2>

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $email) }}"
            required
            style="width:100%;padding:12px;margin:10px 0"
        >

        <label>Password Baru</label>

        <input
            type="password"
            name="password"
            minlength="8"
            required
            style="width:100%;padding:12px;margin:10px 0"
        >

        <label>Konfirmasi Password</label>

        <input
            type="password"
            name="password_confirmation"
            minlength="8"
            required
            style="width:100%;padding:12px;margin:10px 0"
        >

        <button type="submit">Simpan Password Baru</button>
    </form>

</div>

</body>
</html>
