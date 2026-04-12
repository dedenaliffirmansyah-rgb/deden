<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Alat</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; }
        nav { background: #3498db; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .menu a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .container { padding: 30px 5%; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        table th { background: #f8f9fa; color: #7f8c8d; font-size: 13px; }
        .btn-pinjam { background: #2ecc71; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight:bold;">USER PANEL</div>
    <div class="menu">
        <a href="dashboard_user.php">Dashboard</a>
        <a href="daftar_alat_user.php">Daftar Alat</a>
        <a href="pengembalian_user.php">Mengembalikan Alat</a>
        <a href="logout.php" style="background:#e74c3c; padding:5px 10px; border-radius:4px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2 style="margin-top:0;">Daftar Alat Tersedia</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM alat WHERE stok > 0");
                while($row = mysqli_fetch_assoc($sql)) {
                ?>
                <tr>
                    <td><b><?php echo $row['nama_alat']; ?></b></td>
                    <td><?php echo $row['stok']; ?> Unit</td>
                    <td>
                        <a href="form_pinjam.php?id=<?php echo $row['id_alat']; ?>" class="btn-pinjam">Ajukan Pinjam</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>