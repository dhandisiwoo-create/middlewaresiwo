<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            text-align: center;
            padding: 2rem;
        }
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Selamat datang, {{ auth()->user()->name }}!</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="dashboard-header">
        <div class="container">
            <h1 class="display-4"><i class="fas fa-chart-line"></i> Dashboard Overview</h1>
            <p class="lead">Pantau aktivitas dan kelola sistem dengan mudah.</p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="card-title">Total Users</h5>
                        <h2 class="text-primary">2</h2>
                        <p class="card-text text-muted">Pengguna terdaftar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon text-success">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h5 class="card-title">Aktivitas</h5>
                        <h2 class="text-success">5</h2>
                        <p class="card-text text-muted">Total aktivitas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="stat-icon text-warning">
                            <i class="fas fa-cog"></i>
                        </div>
                        <h5 class="card-title">Pengaturan</h5>
                        <p class="card-text text-muted">Kelola sistem</p>
                        <a href="#" class="btn btn-warning btn-sm">Lihat</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-info-circle"></i> Informasi Sistem</h5>
                    </div>
                    <div class="card-body">
                        <p>Sistem manajemen aktivitas siap digunakan.</p>
                        <ul>
                            <li>Versi Laravel: 11.x</li>
                            <li>Database: MySQL</li>
                            <li>Status: Aktif</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-link"></i> Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('aktivitas.index') }}" class="btn btn-outline-primary btn-sm me-2 mb-2"><i class="fas fa-list"></i> Kelola Aktivitas</a>
                        <a href="{{ route('beranda') }}" class="btn btn-outline-secondary btn-sm me-2 mb-2"><i class="fas fa-home"></i> Beranda</a>
                        <a href="{{ route('kontak') }}" class="btn btn-outline-info btn-sm mb-2"><i class="fas fa-envelope"></i> Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>