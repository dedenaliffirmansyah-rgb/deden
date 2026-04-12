<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin dan Petugas yang bisa masuk
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: index.php");
    exit;
}

// --- PROSES PERSETUJUAN ---
if (isset($_GET['id']) && isset($_GET['aksi']) && $_GET['aksi'] == 'setuju') {
    $id = $_GET['id'];

    // 1. Ambil detail peminjaman untuk mengurangi stok alat
    $cek_pinjam = mysqli_query($conn, "SELECT id_alat, jumlah_pinjam, status FROM peminjaman WHERE id_peminjaman = '$id'");
    $data_p = mysqli_fetch_assoc($cek_pinjam);

    // Cek jika statusnya memang belum 'pinjam' (mencegah double klik/stok minus)
    if ($data_p['status'] != 'pinjam' && $data_p['status'] != 'dikembalikan') {
        $id_alat = $data_p['id_alat'];
        $qty = $data_p['jumlah_pinjam'];

        // 2. Update status jadi 'pinjam'
        $update_status = mysqli_query($conn, "UPDATE peminjaman SET status = 'pinjam' WHERE id_peminjaman = '$id'");

        // 3. Kurangi stok di tabel alat
        mysqli_query($conn, "UPDATE alat SET stok = stok - $qty WHERE id_alat = '$id_alat'");

        echo "<script>alert('Peminjaman Berhasil Disetujui!'); window.location='persetujuan_peminjaman.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Persetujuan Peminjaman</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; }
        .container { padding: 30px 5%; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #3498db; color: white; }
        .btn-setuju { background: #2ecc71; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-size: 11px; }
        .bg-wait { background: #f39c12; }
        .bg-ok { background: #27ae60; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold;">PANEL PETUGAS/ADMIN</div>
    <div>
        <a href="dashboard_<?php echo $_SESSION['role']; ?>.php" style="color:white; text-decoration:none;">Dashboard</a>
        <a href="logout.php" style="color:#e74c3c; margin-left:15px; text-decoration:none;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Daftar Persetujuan Peminjaman</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Menampilkan data sesuai kolom di tabel peminjaman
                $sql = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY id_peminjaman DESC");
                while ($row = mysqli_fetch_assoc($sql)) {
                ?>
                <tr>
                    <td><?php echo $row['nama_peminjam']; ?></td>
                    <td><?php echo $row['nama_barang']; ?></td>
                    <td><?php echo $row['jumlah_pinjam']; ?></td>
                    <td>
                        <span class="badge <?php echo ($row['status'] == 'pinjam') ? 'bg-ok' : 'bg-wait'; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['status'] != 'pinjam' && $row['status'] != 'dikembalikan'): ?>
                            <a href="?aksi=setuju&id=<?php echo $row['id_peminjaman']; ?>" class="btn-setuju" onclick="return confirm('Setujui peminjaman ini?')">Setujui</a>
                        <?php else: ?>
                            <small>Sudah Selesai</small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>