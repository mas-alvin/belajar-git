<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama_lengkap = $_POST['nama_lengkap'];
    $asal = $_POST['asal'];
    $tujuan = $_POST['tujuan'];
    $pesan = $_POST['pesan'];

    $query = mysqli_query($koneksi, "INSERT INTO `tamu` (nama_lengkap, asal, tujuan, pesan) VALUES ('$nama_lengkap', '$asal', '$tujuan', '$pesan')");

    if($query){
        echo "<script>
                alert('Berhasil tambah data');
                window.location.href = 'index.php';
            </script>";
    }else{
        echo "<script>alert('Data gagal ditambahkan')</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">Form Tambah Data</h4>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        
                        <div class="mb-3">
                            <label for="namaLengkap" class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" id="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="asal" class="form-label fw-bold">Asal</label>
                                <input name="asal" type="text"  class="form-control" id="asal" placeholder="Kota / daerah asal" required>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="tujuan" class="form-label fw-bold">Tujuan</label>
                                <select name="tujuan" id="tujuan">
                                    <option value="Belajar">Belajar</option>
                                    <option value="Riset">Riset</option>
                                    <option value="Penelitian">Penelitian</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="pesan" class="form-label fw-bold">Pesan</label>
                            <textarea name="pesan" class="form-control" id="pesan" rows="4" placeholder="Tulis pesan atau catatan di sini..." required></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                &larr; Kembali
                            </a>
                            <button type="submit" name="simpan" class="btn btn-success">
                                Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>