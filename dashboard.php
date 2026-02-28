<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id_saya = $_SESSION['user_id'];

// 1. UPDATE TARGET
if (isset($_POST['update_target'])) {
    $target_baru = (int)$_POST['target_input'];
    mysqli_query($conn, "UPDATE users SET target = '$target_baru' WHERE id = '$id_saya'");
    header("Location: dashboard.php");
    exit;
}

// 2. DATA USER & TARGET
$user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT target FROM users WHERE id = '$id_saya'"));
$target = $user_data['target'] ?? 0;

// 3. FILTER BULAN
$bulan_pilihan = isset($_GET['bulan']) ? $_GET['bulan'] : 'all';
$tahun_ini = date('Y');

$where_clause = "WHERE user_id = '$id_saya'";
if ($bulan_pilihan != 'all') {
    $where_clause .= " AND MONTH(tanggal) = '$bulan_pilihan' AND YEAR(tanggal) = '$tahun_ini'";
}

// 4. QUERY RINGKASAN & TABEL
$sum_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(pemasukan) as t_masuk, SUM(pengeluaran) as t_keluar FROM transaksi $where_clause"));
$t_masuk = $sum_res['t_masuk'] ?? 0;
$t_keluar = $sum_res['t_keluar'] ?? 0;
$tabungan = $t_masuk - $t_keluar;

$tgl_sekarang = date('Y-m-d');
$hari_ini_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(pemasukan) as masuk FROM transaksi WHERE user_id = '$id_saya' AND tanggal = '$tgl_sekarang'"));
$pencapaian = $hari_ini_res['masuk'] ?? 0;
$sisa = $target - $pencapaian;

$query = mysqli_query($conn, "SELECT * FROM transaksi $where_clause ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ojol Finance</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
            color: #333;
            /* Biar gak ada scroll horizontal hantu di body */
            overflow-x: hidden;
        }

        /* Container utama: Kunci responsive ada di width: 100% dan max-width */
        .container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px;
            box-sizing: border-box;
            /* Wajib biar padding gak nambahin lebar */
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h2 {
            margin: 0;
            font-size: 1.6rem;
            color: #2c3e50;
        }

        .btn-tambah {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(39, 174, 96, 0.2);
        }

        /* Card Section */
        .card-container {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            width: 100%;
        }

        .card {
            padding: 20px;
            border-radius: 15px;
            flex: 1;
            min-width: 250px;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .bg-green {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
        }

        .bg-red {
            background: linear-gradient(135deg, #e74c3c, #ff7675);
        }

        .bg-blue {
            background: linear-gradient(135deg, #2980b9, #3498db);
        }

        .card strong {
            font-size: 1.4rem;
            display: block;
            margin-top: 5px;
        }

        /* Target Box */
        .target-box {
            background: white;
            border: 2px dashed #27ae60;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            width: 100%;
            box-sizing: border-box;
        }

        .target-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* --- TABLE WRAPPER FIX --- */
        .table-wrapper {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            width: 100%;
            /* Maksa wrapper ngikut lebar container */
            box-sizing: border-box;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        /* KHUSUS TAMPILAN MOBILE (HP) */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
                /* Lebih mepet dikit di HP biar lega */
            }

            header {
                justify-content: center;
                text-align: center;
            }

            .card {
                min-width: 100%;
                /* Card jadi full lebar */
                margin-bottom: 5px;
            }

            thead {
                display: none;
            }

            tr {
                display: block;
                border-bottom: 8px solid #f4f7f6;
                padding: 10px 0;
                width: 100%;
            }

            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 12px 15px;
                box-sizing: border-box;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #888;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h2>Ojol Finance</h2>
            <div>
                <a href="tambah_data.php" class="btn-tambah">+ Transaksi</a>
                <a href="logout.php" style="margin-left: 15px; color: #e74c3c; text-decoration: none; font-weight: bold;">Logout</a>
            </div>
        </header>

        <div class="card-container">
            <div class="card bg-green">
                <small>Total Pendapatan</small>
                <strong>Rp <?= number_format($t_masuk, 0, ',', '.'); ?></strong>
            </div>
            <div class="card bg-red">
                <small>Total Pengeluaran</small>
                <strong>Rp <?= number_format($t_keluar, 0, ',', '.'); ?></strong>
            </div>
            <div class="card bg-blue">
                <small>Saldo Bersih</small>
                <strong>Rp <?= number_format($tabungan, 0, ',', '.'); ?></strong>
            </div>
        </div>

        <div class="target-box">
            <form method="POST" class="target-form">
                <strong>Target Harian:</strong>
                <div>
                    Rp <input type="number" name="target_input" value="<?= $target; ?>">
                    <button type="submit" name="update_target">Simpan</button>
                </div>
            </form>
            <div style="font-size: 15px;">
                Pencapaian Hari Ini: <span style="font-weight: bold;">Rp <?= number_format($pencapaian, 0, ',', '.'); ?></span>
                <?php if ($target > 0): ?>
                    <span style="margin: 0 10px; color: #ccc;">|</span>
                    <?= ($sisa <= 0) ? "<span style='color:green; font-weight:bold;'>Target Gacor! 🔥</span>" : "<span style='color:#e67e22'>Kurang Rp " . number_format($sisa, 0, ',', '.') . " lagi</span>"; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="filter-section">
            <form method="GET">
                <label style="font-size: 14px; font-weight: bold;">Filter Histori:</label>
                <select name="bulan" onchange="this.form.submit()">
                    <option value="all">Semua Riwayat</option>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m; ?>" <?= ($bulan_pilihan == $m) ? 'selected' : ''; ?>><?= date('F', mktime(0, 0, 0, $m, 1)); ?></option>
                    <?php endfor; ?>
                </select>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Bersih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($query)) :
                        $bersih = $row['pemasukan'] - $row['pengeluaran'];
                    ?>
                        <tr>
                            <td data-label="Tanggal"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                            <td data-label="Pemasukan" style="color: #27ae60; font-weight: bold;">Rp <?= number_format($row['pemasukan'], 0, ',', '.'); ?></td>
                            <td data-label="Pengeluaran" style="color: #e74c3c;">Rp <?= number_format($row['pengeluaran'], 0, ',', '.'); ?></td>
                            <td data-label="Bersih"><strong>Rp <?= number_format($bersih, 0, ',', '.'); ?></strong></td>
                            <td data-label="Aksi">
                                <a href="hapus_data.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')" style="color: #e74c3c; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #e74c3c; padding: 5px 10px; border-radius: 5px;">HAPUS</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($query) == 0): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #999; padding: 30px;">Belum ada data transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>