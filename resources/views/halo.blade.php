<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengantar Laravel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Laravel App</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-body">
                <h1 class="text-primary">Halo, Selamat Datang di Laravel!</h1>
                <p class="lead">
                    Laravel adalah framework PHP modern yang memudahkan kita membangun aplikasi web.
                    Blade adalah template engine bawaan Laravel yang simpel, cepat, dan mudah digunakan.
                </p>

                <h3>Contoh Blade Dinamis:</h3>

<pre>
    Halo, {{ $nama ?? 'Nama Default' }}

    @if(!empty($status) && $status == true)
        Status aktif
    @else
        Status tidak aktif
    @endif
</pre>

                <p class="mt-3">Semoga betah belajar Laravel 🚀</p>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>&copy; {{ date('Y') }} Belajar Laravel Blade Template</p>
    </footer>

</body>
</html>
