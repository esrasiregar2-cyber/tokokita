<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Laravel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #00c6ff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-custom {
            background: rgba(255,255,255,.15);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            width: 420px;
            color: white;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,.25);
        }

        .info{
            text-align:left;
            margin-top:20px;
        }

        .footer{
            margin-top:20px;
            font-size:13px;
            opacity:.8;
        }

        .btn-group{
            margin-top:30px;
        }
    </style>
</head>
<body>

<div class="card-custom">

    <h1>Selamat Datang 👋</h1>
    <h5>UNIVERSITAS METHODIST INDONESIA</h5>

    <div class="info">
        <p><strong>Nama :</strong> Esra Siregar</p>
        <p><strong>NPM :</strong> 224520021</p>
        <p><strong>Aplikasi :</strong> Laravel 12</p>
    </div>

    <div class="btn-group d-grid gap-2">

        <a href="{{ route('login') }}" class="btn btn-primary">
            Login
        </a>

       

    </div>

    <div class="footer">
        © 2026 - Tugas Pemrograman Web
    </div>

</div>

</body>
</html>