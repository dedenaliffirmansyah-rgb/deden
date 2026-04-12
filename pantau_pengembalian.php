<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin atau Petugas
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: index.php");
    exit;
}

// --- PROSES PENGEMBALIAN ---
if (isset($_GET['id']) && isset($_GET['aksi']) && $_GET['aksi'] == 'kembali') {
    $id = $_GET['id'];
    $tgl_sekarang = date('Y-m-d');

    // 1. Ambil data peminjaman untuk tahu ID Alat dan Jumlahnya
    $cek = mysqli_query($conn, "SELECT id_alat, jumlah_pinjam, status FROM peminjaman WHERE id_peminjaman = '$id'");
    $data = mysqli_fetch_assoc($cek);

    // Pastikan hanya yang statusnya 'pinjam' yang bisa dikembalikan
    if ($data['status'] == 'pinjam') {
        $id_alat = $data['id_alat'];
        $qty = $data['jumlah_pinjam'];

        // 2. Update status di tabel peminjaman
        $update = mysqli_query($conn, "UPDATE peminjaman SET 
                                       status = 'dikembalikan', 
                                       tanggal_kembali = '$tgl_sekarang' 
                                       WHERE id_peminjaman = '$id'");

        // 3. Tambahkan kembali stok ke tabel alat
        mysqli_query($conn, "UPDATE alat SET stok = stok + $qty WHERE id_alat = '$id_alat'");

        if ($update) {
            echo "<script>alert('Alat Berhasil Dikembalikan! Stok telah bertambah.'); window.location='pantau_pengembalian.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pantau Pengembalian - Petugas</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 13px; }
        .container { padding: 30px 5%; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #34495e; color: white; }
        .btn-kembali { background: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .badge-status { padding: 5px 10px; border-radius: 20px; font-size: 11px; color: white; font-weight: bold; }
        .bg-pinjam { background: #e67e22; }
        .bg-selesai { background: #27ae60; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold; color:#3498db;">PETUGAS PANEL</div>
    <div class="menu">
        <a href="dashboard_petugas.php">Dashboard</a>
        <a href="persetujuan_peminjaman.php">Persetujuan</a>
        <a href="pantau_pengembalian.php" style="color:#3498db;">Pengembalian</a>
        <a href="laporan_cetak.php">Cetak Laporan</a>
        <a href="logout.php" style="background:#e74c3c; padding:5px 10px; border-radius:4px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Monitoring Pengembalian Alat</h2>
        <p>Gunakan halaman ini untuk memproses alat yang telah dikembalikan oleh peminjam.</p>
        
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Nama Alat</th>
                    <th>Qty</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Tampilkan semua data yang sudah disetujui (pinjam) atau sudah kembali
                $sql = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status != 'menunggu' ORDER BY id_peminjaman DESC");
                while ($row = mysqli_fetch_assoc($sql)) {
                    $status = $row['status'];
                ?>
                <tr>
                    <td><?php echo $row['nama_peminjam']; ?></td>
                    <td><?php echo $row['nama_barang']; ?></td>
                    <td><?php echo $row['jumlah_pinjam']; ?></td>
                    <td><?php echo $row['tanggal_pinjam']; ?></td>
                    <td>
                        <span class="badge-status <?php echo ($status == 'pinjam') ? 'bg-pinjam' : 'bg-selesai'; ?>">
                            <?php echo strtoupper($status); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($status == 'pinjam'): ?>
                            <a href="?aksi=kembali&id=<?php echo $row['id_peminjaman']; ?>" class="btn-kembali" onclick="return confirm('Proses pengembalian alat ini?')">Proses Kembali</a>
                        <?php else: ?>
                            <small style="color:green;">Sudah Kembali pada <?php echo $row['tanggal_kembali']; ?></small>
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