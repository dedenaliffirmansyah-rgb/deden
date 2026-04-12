<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya User
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$nama_user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengembalian - User</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; }
        
        /* Navigasi Konsisten */
        nav { background: #3498db; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; font-weight: 500; }
        
        .container { padding: 30px 5%; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        h2 { color: #2c3e50; margin-top: 0; }
        .info-pengembalian { background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border-left: 5px solid #ffeeba; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        table th { background: #f8f9fa; color: #7f8c8d; font-size: 13px; text-transform: uppercase; }
        
        .badge-pinjam { background: #e67e22; color: white; padding: 5px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .no-data { text-align: center; padding: 40px; color: #95a5a6; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold; font-size:18px;">USER PANEL</div>
    <div class="menu">
        <a href="dashboard_user.php">Dashboard</a>
        <a href="daftar_alat_user.php">Daftar Alat</a>
        <a href="pengembalian_user.php">Mengembalikan Alat</a>
        <a href="logout.php" style="background:#e74c3c; padding:5px 12px; border-radius:4px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Alat yang Masih Dipinjam</h2>
        
        <div class="info-pengembalian">
            <strong>Catatan:</strong> Silakan bawa alat yang dipinjam ke Lab dan temui petugas untuk memproses pengembalian secara resmi agar status Anda kembali bersih.
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Mengambil data peminjaman milik user login yang statusnya masih 'pinjam'
                $sql = mysqli_query($conn, "SELECT * FROM peminjaman WHERE nama_peminjam = '$nama_user' AND status = 'pinjam' ORDER BY tanggal_pinjam DESC");
                
                if (mysqli_num_rows($sql) > 0) {
                    while($row = mysqli_fetch_assoc($sql)) {
                ?>
                <tr>
                    <td><strong><?php echo $row['nama_barang']; ?></strong></td>
                    <td><?php echo $row['jumlah_pinjam']; ?> Unit</td>
                    <td><?php echo $row['tanggal_pinjam']; ?></td>
                    <td><?php echo $row['tanggal_kembali']; ?></td>
                    <td><span class="badge-pinjam">SEDANG DIPINJAM</span></td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='5' class='no-data'>Anda tidak memiliki tanggungan peminjaman alat saat ini.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>