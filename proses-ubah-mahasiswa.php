<?php
// Koneksi
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses update
if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $sql = "UPDATE mahasiswa SET 
            nama = '$nama',
            jenis_kelamin = '$jenis_kelamin',
            alamat = '$alamat',
            no_hp = '$no_hp'
            WHERE nim = '$nim'";

    if (mysqli_query($conn, $sql)) {
        header("Location: data-daftar-mahasiswa.php");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>
