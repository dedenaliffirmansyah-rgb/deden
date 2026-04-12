<?php
include 'koneksi.php';
session_start();

if (isset($_POST['id_alat'])) {
    $id_alat    = $_POST['id_alat'];
    $jumlah     = $_POST['jumlah'];
    $nama_user  = $_SESSION['user'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali']; // Menangkap tanggal kembali dari form

    // Ambil nama alat
    $cek_alat = mysqli_query($conn, "SELECT nama_alat FROM alat WHERE id_alat = '$id_alat'");
    $data_alat = mysqli_fetch_assoc($cek_alat);
    $nama_alat = $data_alat['nama_alat'];

    // Query INSERT sekarang menyertakan tanggal_kembali
    $query = "INSERT INTO peminjaman (id_alat, nama_peminjam, nama_barang, jumlah_pinjam, tanggal_pinjam, tanggal_kembali, status) 
              VALUES ('$id_alat', '$nama_user', '$nama_alat', '$jumlah', '$tgl_pinjam', '$tgl_kembali', 'menunggu')";
    
    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>alert('Berhasil diajukan!'); window.location='dashboard_user.php';</script>";
    } else {
        echo "Gagal Simpan: " . mysqli_error($conn);
    }
}
?>