
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f3f6;
            margin: 0;
            padding: 40px 15px;
            color: #333;
        }

        .container {
            max-width: 500px;
            margin: auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        h2 {
            text-align: center;
            color: #34495e;
        }

        .deskripsi {
            text-align: center;
            color: #888;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d5d9df;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            height: 85px;
            resize: vertical;
        }

        .radio-group label {
            display: inline-block;
            font-weight: normal;
            margin-right: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #526b85;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background-color: #40566e;
        }

        .pesan {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 6px;
            background-color: #e7f3e9;
            color: #28643a;
            font-size: 14px;
            .pesan {
    animation: hilang 5s forwards;
}

@keyframes hilang {
    0%, 70% {
        opacity: 1;
    }
    100% {
        opacity: 0;
        visibility: hidden;
    }
}
        }

        .gagal {
            background-color: #fbe8e8;
            color: #a12b2b;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Formulir Pendaftaran</h2>
    <p class="deskripsi">Pendaftaran Siswa Baru SMK Coding</p>

    <?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'sukses'): ?>
        <div class="pesan" id="pesan">Pendaftaran berhasil disimpan!</div>
    <?php elseif ($_GET['status'] == 'gagal'): ?>
        <div class="pesan gagal" id="pesan">Pendaftaran gagal. Silakan coba lagi.</div>
    <?php endif; ?>

    <script>
        // Hapus status dari URL agar tidak muncul lagi saat refresh
        window.history.replaceState({}, document.title, window.location.pathname);
    </script>
<?php endif; ?>

    <form action="proses-pendaftaran-2.php" method="POST">

        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama"
                   placeholder="Nama lengkap" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat"
                      placeholder="Masukkan alamat" required></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin:</label>

            <div class="radio-group">
                <label>
                    <input type="radio" name="jenis_kelamin"
                           value="laki-laki" required>
                    Laki-laki
                </label>

                <label>
                    <input type="radio" name="jenis_kelamin"
                           value="perempuan">
                    Perempuan
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="agama">Agama:</label>
            <select name="agama" id="agama" required>
                <option value="">Pilih Agama</option>
                <option>Islam</option>
                <option>Kristen</option>
                <option>Hindu</option>
                <option>Budha</option>
                <option>Atheis</option>
            </select>
        </div>

        <div class="form-group">
            <label for="sekolah_asal">Sekolah Asal:</label>
            <input type="text" id="sekolah_asal"
                   name="sekolah_asal"
                   placeholder="Nama sekolah" required>
        </div>

        <button type="submit" name="daftar" value="Daftar">
            Daftar Sekarang
        </button>

    </form>

</div>

</body>
</html>
