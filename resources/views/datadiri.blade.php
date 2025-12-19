<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Diri | Portofolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: #f5f7fa;
      color: #333;
    }

    .container {
      max-width: 950px;
      margin: 40px auto;
      padding: 10px 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 10px;
      font-size: 32px;
      color: #222;
    }

    .intro {
      text-align: center;
      margin-bottom: 20px;
      color: #555;
      font-size: 16px;
    }

    .profile-card {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      background: #fff;
      border-radius: 16px;
      padding: 25px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.06);
      gap: 25px;
    }

    .foto img {
      width: 140px; /* lebih compact */
      height: 140px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #eee;
    }

    .biodata {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px 20px; /* lebih rapat */
      min-width: 250px;
      max-width: 500px;
      align-items: start;
    }

    .biodata-item {
      display: flex;
      gap: 6px;
      font-size: 15px;
    }

    .biodata-label {
      font-weight: 600;
      color: #222;
      flex: 0 0 70px; /* label lebih pendek */
    }

    .biodata-value {
      color: #555;
      flex: 1;
    }

    @media (max-width: 900px) {
      .profile-card {
        flex-direction: column;
        align-items: center;
      }
      .biodata {
        grid-template-columns: 1fr;
        gap: 8px 0;
      }
    }
  </style>
</head>
<body>
  @include('layouts.header')

  <div class="container">
    <h1>Data Diri</h1>
    <p class="intro">Berikut adalah informasi singkat tentang saya:</p>

    <div class="profile-card">
      <div class="foto">
        <img src="{{ asset('images/foto2.jpg') }}" alt="Foto Adji Pratama">
      </div>

      <div class="biodata">
        <div class="biodata-item">
          <span class="biodata-label">Nama</span>
          <span class="biodata-value">Irsyad Oktarian Ramadhandi</span>
        </div>
        <div class="biodata-item">
          <span class="biodata-label">NIM</span>
          <span class="biodata-value">2023150009</span>
        </div>
        <div class="biodata-item">
          <span class="biodata-label">Umur</span>
          <span class="biodata-value">20 Tahun</span>
        </div>
        <div class="biodata-item">
          <span class="biodata-label">Alamat</span>
          <span class="biodata-value">Wonosobo, Jawa Tengah, Indonesia</span>
        </div>
        <div class="biodata-item">
          <span class="biodata-label">Email</span>
          <span class="biodata-value">supersiwoo@gmail.com</span>
        </div>
        <div class="biodata-item">
          <span class="biodata-label">No. HP</span>
          <span class="biodata-value">082323484025</span>
        </div>
      </div>
    </div>
  </div>

  @include('layouts.footer')
</body>
</html>
