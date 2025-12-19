<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Portofolio</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            font-family: 'Outfit', sans-serif;
            background: #f9f9fb;
            color: #1d1d1f;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 100vh;
            padding: 0 8%;
            gap: 40px;
        }

        .hero-text {
            flex: 1;
        }

        .hero-text h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 1.1rem;
            font-weight: 400;
            color: #555;
            max-width: 500px;
            line-height: 1.6;
        }

       .hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 80vh; /* bisa dikurangi misal 75vh biar lebih rapet */
    padding: 20px 8%;  /* padding atas-bawah dikurangi */
    gap: 40px;
}


        .hero-img img {
            max-width: 100%;
            height: auto;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        @media (max-width: 900px) {
            .hero {
                flex-direction: column-reverse;
                text-align: center;
                padding: 40px 20px;
            }
            .hero-text h1 {
                font-size: 2.2rem;
            }
            .hero-text p {
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <section class="hero">
        <div class="hero-text">
            <h1>Halo, saya <span style="color:#0077ff">IRSYAD OKTARIAN RAMADHANDI</span></h1>
            <p>Saya senang mengeksplor hal baru dan membagikan perjalanan saya melalui karya sederhana yang bisa dinikmati siapa saja.</p>
        </div>
        <div class="hero-img">
    <img src="{{ asset('images/foto1.jpg') }}" alt="Foto Adji Pratama" style="max-width: 350px; height: auto; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.1);">
</div>


    </section>

    @include('layouts.footer')
</body>
</html>
