<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $tanggal = date('Y-m-d'); // Tanggal otomatis hari ini
    $pemasukan = (int)$_POST['pemasukan'];
    $pengeluaran = (int)$_POST['pengeluaran'];

    // Query tanpa kolom keterangan
    $query = "INSERT INTO transaksi (user_id, tanggal, pemasukan, pengeluaran) 
              VALUES ('$user_id', '$tanggal', '$pemasukan', '$pengeluaran')";

    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Gagal menambah data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Narik - Ojol Finance</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
            color: #333;
        }

        .container {
            padding: 20px;
            max-width: 450px;
            margin: 0 auto;
            box-sizing: border-box;
        }

        .header {
            margin-bottom: 20px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.4rem;
        }

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 18px;
            /* Biar angkanya keliatan jelas */
            box-sizing: border-box;
            outline: none;
            background: #fff;
        }

        .readonly-input {
            background-color: #f9f9f9 !important;
            color: #999;
            border: 1px solid #eee !important;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h2>Input Hasil Narik</h2>
        </div>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label>Tanggal (Hari Ini)</label>
                    <input type="text" class="readonly-input" value="<?= date('d F Y'); ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Pemasukan (Rp)</label>
                    <input type="number" name="pemasukan" placeholder="0" required autofocus>
                </div>

                <div class="form-group">
                    <label>Pengeluaran (Rp)</label>
                    <input type="number" name="pengeluaran" value="0" required>
                </div>

                <button type="submit" name="submit" class="btn-submit">SIMPAN DATA</button>
            </form>
        </div>

        <a href="dashboard.php" class="btn-back">← Batal & Kembali</a>
    </div>

</body>

</html>