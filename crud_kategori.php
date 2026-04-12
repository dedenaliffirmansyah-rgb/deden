<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// --- 1. PROSES TAMBAH KATEGORI ---
if (isset($_POST['tambah'])) {
    $nama_kat = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kat')");
    header("Location: crud_kategori.php");
}

// --- 2. PROSES HAPUS KATEGORI ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$id'");
    header("Location: crud_kategori.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        
        /* Navigasi Utama (Konsisten) */
        nav { background: #2c3e50; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        nav .logo { font-size: 20px; font-weight: bold; }
        nav .menu a { color: white; text-decoration: none; margin-left: 15px; font-size: 13px; padding: 8px 12px; border-radius: 4px; transition: 0.3s; }
        nav .menu a:hover { background: #34495e; color: #3498db; }
        nav .menu a.active { background: #34495e; color: #3498db; font-weight: bold; }
        .btn-logout { background: #e74c3c !important; }

        .container { padding: 40px 5%; max-width: 900px; margin: auto; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-top: 0; }
        
        /* Form & Tabel */
        input[type="text"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #2ecc71; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn-save:hover { background: #27ae60; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #3498db; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<nav>
    <div class="logo">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="crud_user.php">Data User</a>
        <a href="crud_alat.php">Data Alat</a>
        <a href="crud_kategori.php" class="active">Kategori</a>
        <a href="crud_peminjaman.php">Peminjaman</a>
        <a href="crud_pengembalian.php">Pengembalian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Manajemen Kategori Alat</h2>
        
        <form method="POST">
            <label>Tambah Kategori Baru:</label>
            <input type="text" name="nama_kategori" placeholder="Contoh: Elektronik, Pertukangan, Kayu..." required>
            <button type="submit" name="tambah" class="btn-save">Simpan Kategori</button>
        </form>

        <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

        <table>
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
                if (mysqli_num_rows($sql) > 0) {
                    while ($row = mysqli_fetch_assoc($sql)) {
                        echo "<tr>
                            <td>$no</td>
                            <td>$row[nama_kategori]</td>
                            <td>
                                <a href='?hapus=$row[id_kategori]' class='btn-delete' onclick=\"return confirm('Hapus kategori ini?')\">Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>Belum ada data kategori.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>