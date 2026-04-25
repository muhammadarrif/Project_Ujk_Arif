<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Matakuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">

    <!-- JUDUL -->
    <div class="mt-3">
        <h3 class="text-center">Manajemen</h3>
        <h3 class="text-center">Data Matakuliah</h3>
    </div>

    <!-- CARD -->
    <div class="card mt-3">
        <div class="card-header bg-primary text-white">
            Data Matakuliah
        </div>

        <div class="card-body">

            <!-- TOMBOL -->
            <div class="d-flex gap-2 mb-3">
                <a href="index.php" class="btn btn-secondary">← Kembali</a>

                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    Tambah Data
                </button>
            </div>

            <!-- TABEL -->
            <table class="table table-bordered table-striped table-hover">
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama MK</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM matakuliah");
                while($d = mysqli_fetch_array($data)) :
                ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['kode_mk'] ?></td>
                    <td><?= $d['nama_mk'] ?></td>
                    <td><?= $d['sks'] ?></td>
                    <td>
                        <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalUbah<?=$d['id_mk']?>">Ubah</a>
                        <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?=$d['id_mk']?>">Hapus</a>
                    </td>
                </tr>

                <!-- MODAL EDIT -->
                <div class="modal fade" id="modalUbah<?=$d['id_mk']?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Matakuliah</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form method="POST" action="aksi_matakuliah.php">
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?=$d['id_mk']?>">

                                    <input type="text" name="kode" value="<?=$d['kode_mk']?>" class="form-control mb-2">
                                    <input type="text" name="nama" value="<?=$d['nama_mk']?>" class="form-control mb-2">
                                    <input type="number" name="sks" value="<?=$d['sks']?>" class="form-control">
                                </div>

                                <div class="modal-footer">
                                    <button name="ubah" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <!-- MODAL HAPUS -->
                <div class="modal fade" id="modalHapus<?=$d['id_mk']?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Data</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form method="POST" action="aksi_matakuliah.php">
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?=$d['id_mk']?>">
                                    <p>Yakin hapus <b><?=$d['nama_mk']?></b> ?</p>
                                </div>

                                <div class="modal-footer">
                                    <button name="hapus" class="btn btn-danger">Hapus</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
            </table>

        </div>
    </div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form method="POST" action="aksi_matakuliah.php" class="modal-content">
            <div class="modal-header">
                <h5>Tambah Matakuliah</h5>
            </div>
            <div class="modal-body">
                <input type="text" name="kode" placeholder="Kode MK" class="form-control mb-2">
                <input type="text" name="nama" placeholder="Nama MK" class="form-control mb-2">
                <input type="number" name="sks" placeholder="SKS" class="form-control">
            </div>
            <div class="modal-footer">
                <button name="simpan" class="btn btn-success">Simpan</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>