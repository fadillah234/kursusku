<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - KursusKu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav {
            display: flex;
            gap: 18px;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px #00000010;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            color: #2563eb;
        }

        button {
            background: #dc2626;
            color: white;
            border: 0;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        .success {
            color: green;
            padding: 12px;
            background: #dcfce7;
            border-radius: 6px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

<header>
    <strong>KursusKu</strong>

    <nav>
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ url('/courses') }}">Daftar Course</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('profile') }}">Profil Saya</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
</header>

<div class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h1>Dashboard</h1>

        <h2>
            Selamat Datang, {{ $user->name }}!
        </h2>

        <p>Email: {{ $user->email }}</p>

        <p>
            Selamat datang di halaman dashboard KursusKu.
        </p>
    </div>

    <h2>Statistik Course</h2>

    <div class="stats">

        <div class="card">
            <p>Total Course</p>
            <div class="number">
                {{ $stats['total_courses'] }}
            </div>
        </div>

        <div class="card">
            <p>Course Open</p>
            <div class="number">
                {{ $stats['open_courses'] }}
            </div>
        </div>

        <div class="card">
            <p>Course Closed</p>
            <div class="number">
                {{ $stats['closed_courses'] }}
            </div>
        </div>

        <div class="card">
            <p>Course Draft</p>
            <div class="number">
                {{ $stats['draft_courses'] }}
            </div>
        </div>

    </div>

</div>

<footer>
    © 2026 KursusKu
</footer>

</body>
</html>
