<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// --- 1. PROSES TAMBAH ALAT ---
if (isset($_POST['tambah'])) {
    $nama_alat = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $merk = mysqli_real_escape_string($conn, $_POST['merk']);
    $stok = $_POST['stok'];
    
    $query = "INSERT INTO alat (nama_alat, merk, stok) VALUES ('$nama_alat', '$merk', '$stok')";
    mysqli_query($conn, $query);
    header("Location: crud_alat.php");
}

// --- 2. PROSES HAPUS ALAT ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$id'");
    header("Location: crud_alat.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Alat - Admin</title>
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
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-top: 0; }
        
        /* Form Styling */
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #3498db; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #2980b9; }
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #3498db; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>

<nav>
    <div class="logo">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="crud_user.php">Data User</a>
        <a href="crud_alat.php" class="active">Data Alat</a>
        <a href="crud_kategori.php">Kategori</a>
        <a href="crud_peminjaman.php">Peminjaman</a>
        <a href="crud_pengembalian.php">Pengembalian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Manajemen Inventaris Alat</h2>
        
        <form method="POST">
            <div class="form-group">
                <label>Nama Alat:</label>
                <input type="text" name="nama_alat" placeholder="Contoh: Kamera Canon EOS" required>
            </div>
            <div class="form-group">
                <label>Merk:</label>
                <input type="text" name="merk" placeholder="Contoh: Canon" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok:</label>
                <input type="number" name="stok" placeholder="Masukkan angka" required>
            </div>
            <button type="submit" name="tambah" class="btn-save">TAMBAH ALAT</button>
        </form>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Alat</th>
                    <th>Merk</th>
                    <th>Stok</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $res = mysqli_query($conn, "SELECT * FROM alat ORDER BY id_alat DESC");
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                            <td>$no</td>
                            <td>$row[nama_alat]</td>
                            <td>$row[merk]</td>
                            <td><b>$row[stok]</b> Unit</td>
                            <td>
                                <a href='?hapus=$row[id_alat]' class='btn-delete' onclick=\"return confirm('Hapus alat ini?')\">Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Data alat kosong.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>