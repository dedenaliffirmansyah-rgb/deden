<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin (Deden) yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas Sistem - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        
        /* Navigasi Utama (Konsisten dengan halaman lain) */
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        nav .logo { font-size: 20px; font-weight: bold; }
        nav .menu a { color: white; text-decoration: none; margin-left: 15px; font-size: 13px; padding: 8px 12px; border-radius: 4px; transition: 0.3s; }
        nav .menu a:hover { background: #34495e; color: #3498db; }
        .btn-logout { background: #e74c3c !important; }

        .container { padding: 40px 5%; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #95a5a6; padding-bottom: 10px; margin-top: 0; }
        
        /* Tabel Log */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 13px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #95a5a6; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        
        /* Badge Status */
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-weight: bold; font-size: 10px; }
        .bg-pinjam { background: #e67e22; }
        .bg-kembali { background: #2ecc71; }
    </style>
</head>
<body>

<nav>
    <div class="logo">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="crud_user.php">Data User</a>
        <a href="crud_alat.php">Data Alat</a>
        <a href="crud_kategori.php">Kategori</a>
        <a href="crud_peminjaman.php">Peminjaman</a>
        <a href="crud_pengembalian.php">Pengembalian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Log Aktivitas Peminjaman & Pengembalian</h2>
        <p>Berikut adalah seluruh riwayat transaksi yang tercatat dalam sistem.</p>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali (Rencana)</th>
                    <th>Tgl Kembali (Aktual)</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Query menggabungkan tabel peminjaman dengan pengembalian
                $query = "SELECT p.*, k.tanggal_aktual, k.denda 
                          FROM peminjaman p 
                          LEFT JOIN pengembalian k ON p.id_peminjaman = k.id_peminjaman 
                          ORDER BY p.id_peminjaman DESC";
                
                $result = mysqli_query($conn, $query);
                
                while ($row = mysqli_fetch_assoc($result)) {
                    $status_class = ($row['status'] == 'pinjam') ? 'bg-pinjam' : 'bg-kembali';
                    $tgl_aktual = ($row['tanggal_aktual']) ? $row['tanggal_aktual'] : '-';
                    $denda = ($row['denda']) ? "Rp " . number_format($row['denda'], 0, ',', '.') : "-";
                    
                    echo "<tr>
                        <td>$no</td>
                        <td>$row[nama_peminjam]</td>
                        <td>$row[nama_barang]</td>
                        <td>$row[jumlah_pinjam]</td>
                        <td>$row[tanggal_pinjam]</td>
                        <td>$row[tanggal_kembali]</td>
                        <td>$tgl_aktual</td>
                        <td><span class='badge $status_class'>" . strtoupper($row['status']) . "</span></td>
                        <td>$denda</td>
                    </tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>