<?php
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

// Ambil NIM dari URL
$nim = $_GET['nim'];

// Ambil data mahasiswa berdasarkan NIM
$hasil = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="css.css">
    <!-- Fontawesome -->
    <script src="https://kit.fontawesome.com/1c256bdeea.js" crossorigin="anonymous"></script>
</head>
<body class="bg-light">
    <header class="fixed-top">
        <nav class="navbar navbar-expand navbar-dark bg-dark">
            <div class="container-fluid">
                <a href="index.php" class="navbar-brand fw-bold">DB MAHASISWA</a>
                <div class="collapse navbar-collapse">
                    <form action="data-daftar-mahasiswa.php" method="POST" class="col me-3">
                        <input type="text" name="keyword" id="search" class="form-control" placeholder="Search...">
                        <input type="submit" name="search" hidden>
                    </form>
                    <ul class="navbar-nav">
                        <li class="nav-item"><a href="login.php" class="btn btn-outline-light">Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <p class="m-2">Logged in as : Admin</p>
    </header>

    <main>
        <div class="content container d-flex justify-content-center align-items-center">
            <div class="row text-center mt-5">
                <h1>Ubah Data Mahasiswa</h1>
                <div class="card shadow p-3 text-start">
                    <form action="proses-ubah-mahasiswa.php" method="POST">
                        <fieldset>
                            <div class="my-2 d-none">
                                 <input type="number" name="nim" id="nim" class="form-control" value="<?= $data['nim']; ?>" required>
                            </div>
                            <div class="my-2">
                                <label for="nama" class="form-label">Nama :</label>
                                <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                            </div>
                            <div class="my-2">
                                <label class="form-label">Jenis Kelamin :</label><br>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="jenis_kelamin" value="Laki-laki"
                                    <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'checked' : '' ?>>
                                    <label for="laki-laki" class="form-check-label">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="jenis_kelamin" value="Perempuan"
                                    <?= $data['jenis_kelamin'] == 'Perempuan' ? 'checked' : '' ?>>
                                    <label for="perempuan" class="form-check-label">Perempuan</label>
                                </div>
                            </div>
                            <div class="my-2">
                                <label for="alamat" class="form-label">Alamat :</label>
                                <textarea type="text" name="alamat" id="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
                            </div>
                            <div class="my-2">
                                <label for="no_hp" class="form-label">No HP :</label>
                                <input type="number" name="no_hp" id="no_hp" class="form-control" value="<?= $data['no_hp']; ?>" required>
                            </div>
                            <input name="submit" type="submit" class="btn btn-dark form-control mt-2" value="Ubah">
                        </fieldset>
                    </form>   
                </div>
            </div>
        </div>
    </main>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>