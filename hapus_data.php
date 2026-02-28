<?php
session_start();
include "config/db.php";

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$id_data = $_GET['id'];

// Tambahin pengecekan user_id biar gak asal hapus data orang lain
$sql = "DELETE FROM transaksi WHERE id = '$id_data' AND user_id = '$id_user'";
mysqli_query($conn, $sql);

// Perhatikan: TIDAK ADA SPASI sebelum titik dua
header("Location: dashboard.php");
exit;
