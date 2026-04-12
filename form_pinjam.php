<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_alat = $_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alat WHERE id_alat = '$id_alat'"));
} else {
    header("Location: dashboard_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Pengajuan Pinjam</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; }
        nav { background: #3498db; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .container { padding: 40px 5%; display: flex; justify-content: center; }
        .card-form { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 380px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; font-size: 13px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { background: #2ecc71; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .info { background: #e8f4fd; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold;">USER PANEL</div>
    <div class="menu">
        <a href="dashboard_user.php">Daftar Alat</a>
        <a href="pengembalian_user.php">Mengembalikan Alat</a>
        <a href="logout.php" style="background:#e74c3c; padding:5px 10px; border-radius:4px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card-form">
        <h3 style="margin-top:0;">Form Pengajuan Pinjam</h3>
        <div class="info">Alat: <b><?php echo $data['nama_alat']; ?></b></div>
        
        <form action="proses_pinjam.php" method="POST">
            <input type="hidden" name="id_alat" value="<?php echo $data['id_alat']; ?>">

            <label>Jumlah Pinjam</label>
            <input type="number" name="jumlah" min="1" max="<?php echo $data['stok']; ?>" required>

            <label>Tanggal Pinjam (Hari Ini)</label>
            <input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" readonly style="background:#f9f9f9;">

            <label>Rencana Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" required min="<?php echo date('Y-m-d'); ?>">

            <button type="submit" class="btn-submit">Kirim Pengajuan</button>
            <a href="dashboard_user.php" style="display:block; text-align:center; margin-top:15px; color:#7f8c8d; text-decoration:none; font-size:13px;">Batal</a>
        </form>
    </div>
</div>

</body>
</html>