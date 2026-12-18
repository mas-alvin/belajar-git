<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, 
"SELECT tamu.*,
prodi.program_studi 
FROM tamu LEFT JOIN 
prodi ON tamu.prodi_id = prodi.id");

$data = [];

while($baris = mysqli_fetch_assoc($query)){
    $data[] = $baris;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengunjung</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">Daftar Data</h4>
            <a href="tambah.php" class="btn btn-primary">
                + Tambah Data Mahasiswa
            </a>
        </div>
        <span></span>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center" width="5%">No</th>
                            <th scope="col">Nama Lengkap</th>
                            <th scope="col">Program Studi</th>
                            <th scope="col">Asal</th>
                            <th scope="col">Tujuan</th>
                            <th scope="col">Pesan</th>
                            <th scope="col" class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($data as $dt) { ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td><?php echo $dt['nama_lengkap'] ?></td>
                            <td><?php echo $dt['program_studi'] ?></td>
                            <td><?php echo $dt['asal'] ?></td>
                            <td><?php echo $dt['tujuan'] ?></td>
                            <td><?php echo $dt['pesan'] ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo $dt['id'] ?>" class="btn btn-sm btn-warning text-white">Edit</a>
                                <a href="hapus.php?id=<?php echo $dt['id'] ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>