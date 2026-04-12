<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin atau Petugas
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: index.php");
    exit;
}

// Ambil data peminjaman yang sudah selesai (dipinjam & dikembalikan)
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status != 'menunggu' ORDER BY tanggal_pinjam DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Alat</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; color: #333; }
        
        /* Navigasi Panel */
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 13px; }
        
        .container { padding: 30px 5%; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        
        /* Styling Tabel Laporan */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ccc; padding: 10px; text-align: left; font-size: 13px; }
        table th { background: #ecf0f1; color: #2c3e50; }
        
        .btn-print { background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        
        /* CSS Khusus Cetak */
        @media print {
            nav, .btn-print { display: none; } /* Hilangkan menu saat di-print */
            .card { box-shadow: none; border: none; padding: 0; }
            body { background: white; }
            table { width: 100%; border: 1px solid black; }
        }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold; color:#3498db;">PETUGAS PANEL</div>
    <div class="menu">
        <a href="dashboard_petugas.php">Dashboard</a>
        <a href="persetujuan_peminjaman.php">Persetujuan</a>
        <a href="pantau_pengembalian.php">Pengembalian</a>
        <a href="laporan_cetak.php" style="color:#3498db;">Cetak Laporan</a>
        <a href="logout.php" style="background:#e74c3c; padding:5px 10px; border-radius:4px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 5px;">LAPORAN PEMINJAMAN ALAT</h2>
        <p style="text-align: center; margin-top: 0; color: #7f8c8d;">Sistem Informasi Inventaris Lab - UKK Paket 4</p>
        
        <a href="#" class="btn-print" onclick="window.print()">Cetak Laporan (Print/PDF)</a>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Alat/Barang</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query)) { 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_peminjam']; ?></td>
                    <td><?php echo $row['nama_barang']; ?></td>
                    <td><?php echo $row['jumlah_pinjam']; ?></td>
                    <td><?php echo $row['tanggal_pinjam']; ?></td>
                    <td><?php echo ($row['tanggal_kembali'] == '0000-00-00') ? '-' : $row['tanggal_kembali']; ?></td>
                    <td style="font-weight: bold; color: <?php echo ($row['status'] == 'pinjam') ? '#e67e22' : '#27ae60'; ?>;">
                        <?php echo strtoupper($row['status']); ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        
        <div style="margin-top: 30px; text-align: right;">
            <p>Cimahi, <?php echo date('d F Y'); ?></p>
            <br><br>
            <p><b>( <?php echo $_SESSION['user']; ?> )</b><br>Petugas Inventaris</p>
        </div>
    </div>
</div>

</body>
</html>