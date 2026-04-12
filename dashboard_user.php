<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$nama_user = $_SESSION['user'];

// Statistik Dashboard User
$total_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE nama_peminjam = '$nama_user' AND status = 'pinjam'"));
$menunggu     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE nama_peminjam = '$nama_user' AND status = 'menunggu'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; }
        nav { background: #3498db; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .container { padding: 30px 5%; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .grid-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .stat-box { background: white; padding: 20px; border-radius: 12px; text-align: center; border-bottom: 4px solid #3498db; }
        .stat-box h3 { margin: 0; color: #7f8c8d; font-size: 13px; }
        .stat-box p { font-size: 30px; font-weight: bold; color: #2c3e50; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold;">USER PANEL</div>
    <div class="menu">
        <a href="dashboard_user.php">Dashboard</a>
        <a href="daftar_alat_user.php">Daftar Alat</a>
        <a href="pengembalian_user.php">Mengembalikan Alat</a>
        <a href="logout.php" style="background:#e74c3c; padding:5px 10px; border-radius:4px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Selamat Datang, <?php echo $nama_user; ?>!</h2>
        <p>Gunakan menu di atas untuk memproses peminjaman alat lab.</p>
    </div>

    <div class="grid-stats">
        <div class="stat-box">
            <h3>Alat Sedang Dipinjam</h3>
            <p><?php echo $total_pinjam; ?></p>
        </div>
        <div class="stat-box">
            <h3>Menunggu Persetujuan</h3>
            <p><?php echo $menunggu; ?></p>
        </div>
    </div>
</div>

</body>
</html>