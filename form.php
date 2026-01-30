<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Evaluasi IT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .container {
            width: 400px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
        }
        h2 {
            text-align: center;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        .kelas {
            margin-top: 10px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Evaluasi IT</h2>
    <form action="proses.php" method="POST">
        
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Kelas</label>
        <div class="kelas">
            <input type="checkbox" name="kelas[]" value="X"> Kelas X<br>
            <input type="checkbox" name="kelas[]" value="XI"> Kelas XI
        </div>

        <button type="submit">Kirim</button>
    </form>
</div>

</body>
</html>
