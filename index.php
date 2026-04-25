<?php
//panggil koneksi database
    include "koneksi.php";
?>

<!doctype html>
<html lang="en">

  <head>
    <style>
.logout-section {
    text-align: center;
    margin-top: 50px;
}

.line {
    width: 200px;
    height: 2px;
    background: #ccc;
    margin: 20px auto;
}

.logout-icon {
    width: 70px;
    height: 70px;
    margin: 10px auto;
    background: #e6f0ff;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 30px;
    color: #0d6efd;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.btn-logout {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 25px;
    background: #dc3545;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.btn-logout:hover {
    background: #bb2d3b;
}
</style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <body>

    <div class="container">

        <div class="mt-3">
            <h3 class="text-center">Manajemen</h3>
            <h3 class="text-center">Data Mahasiswa</h3>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                Data Mahasiswa
            </div>
            <div class="card-body">

            <div class="card-body">

    <!-- MENU TAMBAHAN -->
    <a href="matakuliah.php" class="btn btn-info mb-3">Data Matakuliah</a>


                <!-- Button trigger modal -->
                <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    Tambah Data
                </button>

                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>

                    <?php
                    
                    //persiapan menampilkan date_add
                    $no = 1;
                    $tampil = mysqli_query($koneksi, "SELECT * FROM tmhs ORDER BY id_mhs DESC");
                    while ($data = mysqli_fetch_array($tampil)) :             
                    ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data["nim"] ?></td>
                        <td><?= $data["nama"] ?></td>
                        <td><?= $data["alamat"] ?></td>
                        <td><?= $data["prodi"] ?></td>
                        <td>
                            <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalUbah<?=$no ?>" >Ubah</a>
                            <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?=$no ?>" >Hapus</a>
                        </td>
                    </tr>

                    <!-- Awal Modal TOMBOL UBAH-->
                    <div class="modal fade" id="modalUbah<?=$no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fs-5" id="staticBackdropLabel">Form Data Mahasiswa</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="aksi_crud.php">
                                    <input type="hidden" name="id_mhs" value="<?=$data['id_mhs'] ?>">

                                <div class="modal-body">
                                    
                                        <div class="mb-3">
                                            <label class="form-label">NIM</label>
                                            <input type="text" class="form-control" name="tnim" value="<?=$data['nim'] ?>"
                                            placeholder="Masukkan NIM Anda!">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" name="tnama" value="<?=$data['nama'] ?>"
                                            placeholder="Masukkan Nama Lengkap Anda!">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Alamat</label>
                                            <textarea class="form-control" name="talamat" rows="3"><?=$data['alamat'] ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Prodi</label>
                                            <select class="form-select" name="tprodi">
                                                <option value="<?=$data['prodi'] ?>"><?=$data['nama'] ?></option>
                                                <option value="D3 - Manajemen Informatika">D3 - Manajemen Informatika</option>
                                                <option value="S1 - Sistem Informasi">S1 - Sistem Informasi</option>
                                                <option value="S1 - Teknik Informatika">S1 - Teknik Informatika</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" name="bubah">Ubah</button>
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Keluar</button>                       
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Akhir Ubah Modal -->


                    <!-- Awal Modal TOMBOL Hapus-->
                    <div class="modal fade" id="modalHapus<?=$no ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fs-5" id="staticBackdropLabel">Konfirmasi Hapus Data</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="aksi_crud.php">
                                    <input type="hidden" name="id_mhs" value="<?=$data['id_mhs'] ?>">

                                <div class="modal-body">
                                    
                                    <h5 class="text-center"> Apakah Anda Yakin Akan Menghapus Data Ini? <br>
                                    <span class="text-danger"><?= $data['nim']?> - <?=$data['nama']?> </span>
                                </h5>  
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" name="bhapus">Hapus</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Keluar</button>                       
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Akhir Ubah Modal -->



                    <?php endwhile; ?>
                </table>

                <!-- Awal Modal -->
                <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fs-5" id="staticBackdropLabel">Form Data Mahasiswa</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="aksi_crud.php">
                            <div class="modal-body">
                                
                                    <div class="mb-3">
                                        <label class="form-label">NIM</label>
                                        <input type="text" class="form-control" name="tnim" placeholder="Masukkan NIM Anda!">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="tnama" placeholder="Masukkan Nama Lengkap Anda!">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" name="talamat" rows="3"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Prodi</label>
                                        <select class="form-select" name="tprodi">
                                            <option value="D3 - Manajemen Informatika">D3 - Manajemen Informatika</option>
                                            <option value="S1 - Sistem Informasi">S1 - Sistem Informasi</option>
                                            <option value="S1 - Teknik Informatika">S1 - Teknik Informatika</option>
                                        </select>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" name="bsimpan">Simpan</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Keluar</button>                       
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal -->


            </div>
        </div>
                    
                    <!-- LOGOUT SECTION -->
            <div class="logout-section">
                <div class="line"></div>
                    <div class="logout-icon">
                        <i class="fas fa-sign-out-alt"></i>
                            </div>
                            <h3>Keluar dari sistem</h3>
                        <p>Klik tombol di bawah ini untuk logout</p>
                    <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        </div>

    

    






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>

</html>