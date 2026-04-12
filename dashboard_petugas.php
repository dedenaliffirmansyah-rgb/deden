<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: index.php");
    exit;
}

// Statistik Ringkas untuk Dashboard
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='menunggu'"));
$pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='pinjam'"));
$kembali_hari_ini = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='dikembalikan' AND tanggal_kembali = CURDATE()"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Petugas - Sistem Peminjaman</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        
        /* Navigasi Terbatas Petugas */
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .logo { font-size: 18px; font-weight: bold; color: #3498db; }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 13px; font-weight: 500; transition: 0.3s; }
        .menu a:hover { color: #3498db; }
        .menu a.active { color: #3498db; border-bottom: 2px solid #3498db; padding-bottom: 5px; }
        .btn-logout { background: #e74c3c; padding: 7px 15px; border-radius: 5px; }

        .container { padding: 40px 5%; }
        .welcome { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #3498db; }
        
        .grid-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .box { background: white; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .box h3 { margin: 0; font-size: 14px; color: #7f8c8d; text-transform: uppercase; }
        .box p { font-size: 30px; font-weight: bold; margin: 10px 0; color: #2c3e50; }
    </style>
</head>
<body>

<nav>
    <div class="logo">WORKER PANEL</div>
    <div class="menu">
        <a href="dashboard_petugas.php" class="active">Dashboard</a>
        <a href="persetujuan_peminjaman.php">Persetujuan</a>
        <a href="pantau_pengembalian.php">Pengembalian</a>
        <a href="laporan_cetak.php">Cetak Laporan</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="welcome">
        <h2>Selamat Datang, <?php echo $_SESSION['user']; ?></h2>
        <p>Anda login sebagai <b>Petugas</b>. Berikut adalah ringkasan aktivitas peminjaman hari ini.</p>
    </div>

    <div class="grid-info">
        <div class="box">
            <h3>Perlu Persetujuan</h3>
            <p><?php echo $menunggu; ?></p>
        </div>
        <div class="box">
            <h3>Alat Sedang Dipinjam</h3>
            <p><?php echo $pinjam; ?></p>
        </div>
        <div class="box">
            <h3>Kembali Hari Ini</h3>
            <p><?php echo $kembali_hari_ini; ?></p>
        </div>
    </div>
</div>

</body>
</html>