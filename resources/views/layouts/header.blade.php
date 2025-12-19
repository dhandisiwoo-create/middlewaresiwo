<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IRSYAD OKTARIAN RAMADHANDI</title>

  <!-- Font clean modern -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Raleway:wght@500;700&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
      background: #f9f9fb; /* soft background */
      color: #222;
    }

    header {
      text-align: center;
      padding: 50px 20px 30px;
      background: linear-gradient(135deg, #89f7fe, #66a6ff);
      color: #fff;
      border-bottom-left-radius: 30px;
      border-bottom-right-radius: 30px;
    }

    .logo {
      font-family: 'Raleway', sans-serif;
      font-size: 42px;
      font-weight: 700;
      margin-bottom: 8px;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      padding: 0;
      margin: 20px 0 0;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 28px;
    }

    nav ul li a {
      text-decoration: none;
      font-weight: 600;
      font-size: 17px;
      color: #fff;
      position: relative;
      transition: color .3s ease;
    }

    nav ul li a::after {
      content: '';
      display: block;
      width: 0;
      height: 2px;
      background: #fff;
      transition: width .3s;
      margin: 4px auto 0;
    }

    nav ul li a:hover::after {
      width: 100%;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <a href="{{ route('beranda') }}" style="color: inherit; text-decoration: none;">
        IRSYAD OKTARIAN RAMADHANDI
      </a>
    </div>

    <nav>
      <ul>
        <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
          <a href="{{ route('beranda') }}">Beranda</a>
        </li>

        <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
          <a href="{{ route('datadiri') }}">Data Diri</a>
        </li>

        <!-- FIX: ROUTE AKTIVITAS YANG BENAR -->
        <li class="{{ request()->routeIs('aktivitas.*') ? 'active' : '' }}">
          <a href="{{ route('aktivitas.index') }}">Aktivitas</a>
        </li>

        <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
          <a href="{{ route('kontak') }}">Kontak</a>
        </li>
      </ul>
    </nav>
  </header>

</body>
</html>
