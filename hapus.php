<?php
// 1. Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. Pastikan parameter nim dikirim
if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    // 3. Query hapus
    $sql = "DELETE FROM mahasiswa WHERE nim = '$nim'";

    // 4. Eksekusi
    if (mysqli_query($conn, $sql)) {
        // 5. Kembali ke halaman daftar
        header("Location: data-daftar-mahasiswa.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }

} else {
    echo "NIM tidak ditemukan!";
}
?>
