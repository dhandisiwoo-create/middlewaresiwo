<body>
    @include('layouts.header')

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #f0f4ff, #dfe9f3);
            color: #333;
            margin: 0;
            padding: 0;
        }

        h2 {
            margin-bottom: 10px;
            color: #2d3e50;
            font-weight: 600;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        label {
            text-align: left;
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
            color: #444;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: 0.2s ease;
        }

        input:focus,
        textarea:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        textarea {
            resize: none;
        }

        button {
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #357ab8;
            transform: scale(1.03);
        }

        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 25px;
            }
        }
    </style>

    <div class="container text-center">
        <h2>Hubungi Kami</h2>
        <p style="color: #666; margin-bottom: 25px;">
            Silakan isi form di bawah untuk mengirim pesan ke WhatsApp 📱
        </p>

        <form action="/kontak/kirim" method="GET">
            <div class="text-start">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="text-start">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan alamat email" required>
            </div>

            <div class="text-start">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required>
            </div>

            <div class="text-start">
                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pesan kamu di sini..." required></textarea>
            </div>

            <button type="submit">Kirim via WhatsApp</button>
        </form>

        <p class="footer-note">Kami akan segera membalas pesan kamu 💬</p>
    </div>

    @include('layouts.footer')
</body>
