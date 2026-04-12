<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Pastikan hanya Admin yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Mengambil ringkasan data untuk statistik dashboard
$count_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));
$count_alat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM alat"));
$count_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='pinjam'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sistem Peminjaman</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; }
        
        /* Navigasi Utama */
        nav { background-color: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        nav .logo { font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        nav .menu a { color: white; text-decoration: none; margin-left: 15px; font-size: 13px; transition: 0.3s; padding: 5px 10px; border-radius: 4px; }
        nav .menu a:hover, nav .menu a.active { background: #34495e; color: #3498db; }
        .btn-logout { background-color: #e74c3c !important; color: white !important; }

        .container { padding: 40px 5%; }
        .welcome-msg { margin-bottom: 30px; }
        .welcome-msg h1 { margin: 0; color: #2c3e50; }

        /* Kartu Statistik */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 5px solid #3498db; }
        .stat-card h3 { margin: 0; color: #7f8c8d; font-size: 12px; text-transform: uppercase; }
        .stat-card .value { font-size: 24px; font-weight: bold; color: #2c3e50; margin-top: 5px; display: block; }

        /* Menu Utama (Grid) */
        .main-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; }
        .menu-item { background: white; color: #2c3e50; padding: 30px 20px; border-radius: 8px; text-align: center; text-decoration: none; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: 0.3s; border-bottom: 4px solid #ddd; }
        .menu-item:hover { transform: translateY(-5px); border-bottom: 4px solid #3498db; color: #3498db; }
        
        /* Warna khusus untuk membedakan menu */
        .menu-item.transaksi { border-bottom-color: #e67e22; }
        .menu-item.transaksi:hover { color: #e67e22; border-bottom-color: #e67e22; }
    </style>
</head>
<body>

<nav>
    <div class="logo">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard_admin.php" class="active">Dashboard</a>
        <a href="crud_user.php">Data User</a>
        <a href="crud_alat.php">Data Alat</a>
        <a href="crud_kategori.php">Kategori</a>
        <a href="crud_peminjaman.php">Peminjaman</a>
        <a href="crud_pengembalian.php">Pengembalian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="welcome-msg">
        <h1>Halo, <?php echo $_SESSION['user']; ?></h1>
        <p>Gunakan menu di bawah untuk mengelola data dan transaksi aplikasi.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total User</h3>
            <span class="value"><?php echo $count_user; ?></span>
        </div>
        <div class="stat-card" style="border-left-color: #2ecc71;">
            <h3>Total Alat</h3>
            <span class="value"><?php echo $count_alat; ?></span>
        </div>
        <div class="stat-card" style="border-left-color: #f39c12;">
            <h3>Status Pinjam</h3>
            <span class="value"><?php echo $count_pinjam; ?></span>
        </div>
    </div>

    <h3>Menu Manajemen Sistem</h3>
    <div class="main-menu">
        <a href="crud_user.php" class="menu-item">Master User</a>
        <a href="crud_alat.php" class="menu-item">Master Alat</a>
        <a href="crud_kategori.php" class="menu-item">Master Kategori</a>
        <a href="crud_peminjaman.php" class="menu-item transaksi">Transaksi Pinjam</a>
        <a href="crud_pengembalian.php" class="menu-item transaksi">Transaksi Kembali</a>
        <a href="log_aktivitas.php" class="menu-item" style="border-bottom-color:#95a5a6;">Log Aktivitas</a>
    </div>
</div>

</body>
</html>