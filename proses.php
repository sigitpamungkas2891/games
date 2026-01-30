<?php
// Koneksi database
$host = "localhost";
$user = "root";        // sesuaikan
$pass = "";            // sesuaikan
$db   = "db_evaluasi_it";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .container {
            width: 420px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
            text-align: center;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">

<?php
// Proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    if (isset($_POST['kelas']) && !empty($_POST['kelas'])) {
        $kelas = $_POST['kelas'][0];
    } else {
        echo "<p>Kelas belum dipilih</p>";
        echo '<a href="form.php" class="btn">Kembali ke Form</a>';
        exit;
    }

    $query = "INSERT INTO siswa (nama, kelas) VALUES ('$nama', '$kelas')";

    if (mysqli_query($conn, $query)) {
        echo "<h2>Data Berhasil Disimpan</h2>";
        echo "<p>Nama: <strong>$nama</strong></p>";
        echo "<p>Kelas: <strong>$kelas</strong></p>";
    } else {
        echo "<p>Gagal menyimpan data</p>";
    }
}
?>

    <!-- Tombol kembali -->
    <a href="form.php" class="btn">Kembali ke Form</a>

</div>

</body>
</html>

<?php
mysqli_close($conn);
?>
