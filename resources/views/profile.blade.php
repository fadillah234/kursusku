<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya - KursusKu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
        }
        header {
            background: #172554;
            color: white;
            padding: 20px;
        }
        header a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }
        .card {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<header>
    <strong>KursusKu</strong>
    <nav style="margin-top:15px">
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ url('/courses') }}">Daftar Course</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>
</header>

<div class="card">
    <h1>Profil Saya</h1>

    <hr>

    <p><strong>Nama:</strong> {{ $user->name }}</p>

    <p><strong>Username:</strong>
        {{ $user->username ?? '-' }}
    </p>

    <p><strong>Email:</strong> {{ $user->email }}</p>

    <p><strong>Tanggal Bergabung:</strong>
        {{ $user->created_at?->format('d-m-Y') }}
    </p>

    <br>

    <a href="{{ route('dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>
</div>

</body>
</html>
