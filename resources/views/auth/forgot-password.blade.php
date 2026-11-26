<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - KursusKu</title>
</head>
<body style="font-family:Arial;background:#eff6ff;padding:40px">

<div style="background:white;padding:30px;max-width:450px;margin:auto;border-radius:10px">

    <h2>Lupa Password</h2>

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    @if(session('status'))
        <p style="color:green">{{ session('status') }}</p>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <label>Email terdaftar</label>

        <input
            type="email"
            name="email"
            required
            style="width:100%;padding:12px;margin:10px 0"
        >

        <button type="submit">Lanjut Reset Password</button>
    </form>

    <p><a href="{{ route('login') }}">Kembali ke Login</a></p>

</div>

</body>
</html>
