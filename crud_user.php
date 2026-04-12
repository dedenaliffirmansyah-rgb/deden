<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Hanya Admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// --- 1. PROSES TAMBAH USER ---
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_panjang']);
    $telp = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Default role untuk user baru adalah 'user'
    $query = "INSERT INTO user (nama_panjang, no_telepon, alamat, password, role) 
              VALUES ('$nama', '$telp', '$alamat', '$pass', 'user')";
    mysqli_query($conn, $query);
    header("Location: crud_user.php");
}

// --- 2. PROSES HAPUS USER ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM user WHERE id_user='$id'");
    header("Location: crud_user.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User - Admin</title>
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
        h2 { color: #2c3e50; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; margin-top: 0; }
        
        /* Form Styling */
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #2ecc71; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #27ae60; }
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 30px; font-size: 14px; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        table th { background: #2ecc71; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>

<nav>
    <div class="logo">ADMIN PANEL</div>
    <div class="menu">
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="crud_user.php" class="active">Data User</a>
        <a href="crud_alat.php">Data Alat</a>
        <a href="crud_kategori.php">Kategori</a>
        <a href="crud_peminjaman.php">Peminjaman</a>
        <a href="crud_pengembalian.php">Pengembalian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Registrasi User Baru</h2>
        
        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap:</label>
                <input type="text" name="nama_panjang" placeholder="Masukkan nama peminjam" required>
            </div>
            <div class="form-group">
                <label>No. Telepon:</label>
                <input type="text" name="no_telepon" placeholder="Contoh: 08123456789" required>
            </div>
            <div class="form-group">
                <label>Alamat:</label>
                <input type="text" name="alamat" placeholder="Alamat lengkap" required>
            </div>
            <div class="form-group">
                <label>Password Akun:</label>
                <input type="password" name="password" placeholder="Buat password user" required>
            </div>
            <button type="submit" name="tambah" class="btn-save">DAFTARKAN USER</button>
        </form>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

        <h3>Daftar Pengguna Sistem</h3>
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama User</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th width="80">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $res = mysqli_query($conn, "SELECT * FROM user WHERE role='user' ORDER BY id_user DESC");
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                            <td>$no</td>
                            <td>$row[nama_panjang]</td>
                            <td>$row[no_telepon]</td>
                            <td>$row[alamat]</td>
                            <td>
                                <a href='?hapus=$row[id_user]' class='btn-delete' onclick=\"return confirm('Hapus user ini?')\">Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada user terdaftar.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>