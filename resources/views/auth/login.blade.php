
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - KursusKu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eff6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px #0002;
        }

        input:not([type=checkbox]) {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            padding: 11px;
            border: 0;
            background: #2563eb;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
        }

        .error { color: red; }
        .success { color: green; }

        a { color: #2563eb; }
    </style>
</head>
<body>

<div class="login-box">

    <h1>Login KursusKu</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label>Username atau Email</label>

        <input
            type="text"
            name="login"
            value="{{ old('login') }}"
            placeholder="Masukkan username/email"
            required
        >

        <label>Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="button" onclick="togglePassword()">
            Tampilkan Password
        </button>

        <br><br>

        <label>
            <input type="checkbox" name="remember" value="1">
            Ingat Saya
        </label>

        <br><br>

        <button type="submit" class="login-btn">
            Login
        </button>
    </form>

    <p>
        <a href="{{ route('password.request') }}">
            Lupa Password?
        </a>
    </p>

    <p>
        <a href="{{ url('/') }}">Kembali ke Beranda</a>
    </p>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');

    password.type =
        password.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
