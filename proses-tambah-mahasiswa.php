<?php
// 1. Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. Cek apakah tombol submit ditekan
if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    // 3. Query Insert
    $sql = "INSERT INTO mahasiswa (nim, nama, jenis_kelamin, alamat, no_hp)
            VALUES ('$nim', '$nama', '$jenis_kelamin', '$alamat', '$no_hp')";

    // 4. Eksekusi Query
    if (mysqli_query($conn, $sql)) {
        // 5. Redirect kembali ke daftar mahasiswa
        header("Location: data-daftar-mahasiswa.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }

} else {
    echo "AKSES DENIED!";
}
?>
