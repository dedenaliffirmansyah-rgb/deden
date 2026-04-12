<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin (Deden) yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// --- 1. PROSES PENGEMBALIAN ---
if (isset($_POST['proses_kembali'])) {
    $id_peminjaman = $_POST['id_peminjaman'];
    $tgl_aktual = date('Y-m-d');
    $kondisi = mysqli_real_escape_string($conn, $_POST['kondisi_alat']);
    $denda = $_POST['denda'];

    // Ambil data detail peminjaman untuk update stok
    $sql_cek = mysqli_query($conn, "SELECT id_alat, jumlah_pinjam FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
    $data_p = mysqli_fetch_assoc($sql_cek);
    $id_alat = $data_p['id_alat'];
    $qty = $data_p['jumlah_pinjam'];

    // A. Input ke tabel pengembalian
    $query_ins = "INSERT INTO pengembalian (id_peminjaman, tanggal_aktual, kondisi_alat, denda) 
                  VALUES ('$id_peminjaman', '$tgl_aktual', '$kondisi', '$denda')";
    
    if (mysqli_query($conn, $query_ins)) {
        // B. Update status di tabel peminjaman menjadi 'dikembalikan'
        mysqli_query($conn, "UPDATE peminjaman SET status = 'dikembalikan' WHERE id_peminjaman = '$id_peminjaman'");
        
        // C. Kembalikan stok ke tabel alat
        mysqli_query($conn, "UPDATE alat SET stok = stok + $qty WHERE id_alat = '$id_alat'");
        
        header("Location: crud_pengembalian.php?status=sukses");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian Alat - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        nav .menu a { color: white; text-decoration: none; margin-left: 15px; font-size: 13px; padding: 8px 12px; border-radius: 4px; }
        nav .menu a.active { background: #34495e; color: #3498db; font-weight: bold; }
        .container { padding: 30px 5%; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px; margin: 0 0 20px 0; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background: #e67e22; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #e67e22; color: white; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold;">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="crud_user.php">Data User</a>
        <a href="crud_alat.php">Data Alat</a>
        <a href="crud_kategori.php">Kategori</a>
        <a href="crud_peminjaman.php">Peminjaman</a>
        <a href="crud_pengembalian.php" class="active">Pengembalian</a>
        <a href="logout.php" style="background:#e74c3c;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Form Pengembalian</h2>
        <form method="POST">
            <label>Pilih Transaksi Aktif:</label>
            <select name="id_peminjaman" required>
                <option value="">-- Pilih Nama Peminjam & Barang --</option>
                <?php
                // Mengambil data peminjaman yang statusnya masih 'pinjam'
                $res_p = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status = 'pinjam'");
                while($p = mysqli_fetch_assoc($res_p)) {
                    echo "<option value='$p[id_peminjaman]'>$p[nama_peminjam] - $p[nama_barang] ($p[jumlah_pinjam] unit)</option>";
                }
                ?>
            </select>

            <label>Kondisi Barang:</label>
            <textarea name="kondisi_alat" rows="2" placeholder="Contoh: Baik, Lecet, atau Rusak" required></textarea>

            <label>Denda (Rp):</label>
            <input type="number" name="denda" value="0">

            <button type="submit" name="proses_kembali" class="btn-submit">KONFIRMASI PENGEMBALIAN</button>
        </form>
    </div>

    <div class="card">
        <h3>Riwayat Pengembalian Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Tgl Kembali</th>
                    <th>Kondisi</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Join antara tabel pengembalian dan peminjaman
                $sql_h = "SELECT p.nama_peminjam, p.nama_barang, k.tanggal_aktual, k.kondisi_alat, k.denda 
                          FROM pengembalian k 
                          JOIN peminjaman p ON k.id_peminjaman = p.id_peminjaman 
                          ORDER BY k.id_kembali DESC";
                $res_h = mysqli_query($conn, $sql_h);
                while($h = mysqli_fetch_assoc($res_h)) {
                    echo "<tr>
                        <td>$h[nama_peminjam]</td>
                        <td>$h[nama_barang]</td>
                        <td>$h[tanggal_aktual]</td>
                        <td>$h[kondisi_alat]</td>
                        <td>Rp ".number_format($h['denda'], 0, ',', '.')."</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>