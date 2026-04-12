<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// --- 1. PROSES TAMBAH PEMINJAMAN ---
if (isset($_POST['tambah_pinjam'])) {
    $nama_peminjam = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    $id_alat = $_POST['id_alat'];
    $tgl_pinjam = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $jumlah = $_POST['jumlah_pinjam'];
    
    // Ambil nama barang berdasarkan id_alat untuk disimpan ke kolom nama_barang
    $alat_query = mysqli_query($conn, "SELECT nama_alat FROM alat WHERE id_alat = '$id_alat'");
    $alat_data = mysqli_fetch_assoc($alat_query);
    $nama_barang = $alat_data['nama_alat'];

    $query = "INSERT INTO peminjaman (nama_peminjam, id_alat, tanggal_pinjam, tanggal_kembali, jumlah_pinjam, nama_barang, status) 
              VALUES ('$nama_peminjam', '$id_alat', '$tgl_pinjam', '$tgl_kembali', '$jumlah', '$nama_barang', 'pinjam')";
    
    if (mysqli_query($conn, $query)) {
        // Kurangi stok alat secara otomatis
        mysqli_query($conn, "UPDATE alat SET stok = stok - $jumlah WHERE id_alat = '$id_alat'");
        header("Location: crud_peminjaman.php");
    }
}

// --- 2. PROSES HAPUS DATA PEMINJAMAN ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_peminjaman = '$id'");
    header("Location: crud_peminjaman.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Peminjaman - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        
        /* Navigasi Utama (Konsisten) */
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        nav .logo { font-size: 20px; font-weight: bold; }
        nav .menu a { color: white; text-decoration: none; margin-left: 15px; font-size: 13px; padding: 8px 12px; border-radius: 4px; transition: 0.3s; }
        nav .menu a:hover { background: #34495e; color: #3498db; }
        nav .menu a.active { background: #34495e; color: #3498db; font-weight: bold; }
        .btn-logout { background: #e74c3c !important; }

        .container { padding: 40px 5%; max-width: 1000px; margin: auto; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px; margin-top: 0; }
        
        /* Form Styling */
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #e67e22; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #d35400; }
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 14px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #e67e22; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .status-badge { padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: bold; color: white; background: #f39c12; }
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
        <a href="crud_peminjaman.php" class="active">Peminjaman</a>
        <a href="crud_pengembalian.php">Pengembalian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Input Peminjaman Alat</h2>
        
        <form method="POST">
            <div class="form-group">
                <label>Nama Peminjam:</label>
                <input type="text" name="nama_peminjam" placeholder="Contoh: Budi Santoso" required>
            </div>
            
            <div class="form-group">
                <label>Pilih Alat:</label>
                <select name="id_alat" required>
                    <option value="">-- Pilih Alat Tersedia --</option>
                    <?php
                    $alat_res = mysqli_query($conn, "SELECT * FROM alat WHERE stok > 0");
                    while($a = mysqli_fetch_array($alat_res)){
                        echo "<option value='$a[id_alat]'>$a[nama_alat] (Tersedia: $a[stok])</option>";
                    }
                    ?>
                </select>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Tanggal Pinjam:</label>
                    <input type="date" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Batas Kembali:</label>
                    <input type="date" name="tanggal_kembali" required>
                </div>
            </div>

            <div class="form-group">
                <label>Jumlah Pinjam:</label>
                <input type="number" name="jumlah_pinjam" min="1" placeholder="Banyaknya unit" required>
            </div>

            <button type="submit" name="tambah_pinjam" class="btn-save">PROSES PINJAM</button>
        </form>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

        <h3>Riwayat Peminjaman Aktif</h3>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Tgl Pinjam</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY id_peminjaman DESC");
                while($row = mysqli_fetch_assoc($sql)){
                    $status_color = ($row['status'] == 'pinjam') ? '#f39c12' : '#2ecc71';
                    echo "<tr>
                        <td>$row[nama_peminjam]</td>
                        <td>$row[nama_barang]</td>
                        <td>$row[tanggal_pinjam]</td>
                        <td>$row[jumlah_pinjam] Unit</td>
                        <td><span class='status-badge' style='background:$status_color'>".strtoupper($row['status'])."</span></td>
                        <td>
                            <a href='?hapus=$row[id_peminjaman]' style='color:red; text-decoration:none; font-size:12px;' onclick=\"return confirm('Hapus data ini?')\">Hapus</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>