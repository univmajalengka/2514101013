
<?php

include("koneksi.php");

// cek apakah tombol daftar sudah diklik
if (isset($_POST['daftar'])) {

    // ambil data dari formulir
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah = $_POST['sekolah_asal'];

    // buat query
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama,
            $alamat,
            $jk,
            $agama,
            $sekolah
        );

        // jalankan query
        $query = mysqli_stmt_execute($stmt);

        // cek apakah penyimpanan berhasil
        if ($query) {

            header("Location: form-daftar.php?status=sukses");
            exit;

        } else {

            header("Location: form-daftar.php?status=gagal");
            exit;

        }

        mysqli_stmt_close($stmt);

    } else {

        die("Query gagal dibuat: " . mysqli_error($db));

    }

} else {

    die("Akses dilarang...");

}

?>
