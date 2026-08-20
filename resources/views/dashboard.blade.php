<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">
</head>
<body class="p-4">
    <div class="container">
        <div class="card card-success card-outline mt-5">
            <div class="card-body text-center p-5">
                <h2>Selamat Datang di Halaman Dashboard! 🎉</h2>
                <p>Status: Kamu berhasil login.</p>
                <hr>
                <a href="{{ route('actionLogout') }}" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
