<?php
include "koneksi.php";

// SIMPAN
if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "INSERT INTO matakuliah (kode_mk, nama_mk, sks)
    VALUES ('$_POST[kode]', '$_POST[nama]', '$_POST[sks]')");

    header("Location: matakuliah.php");
}

// UPDATE
if(isset($_POST['ubah'])){
    mysqli_query($koneksi, "UPDATE matakuliah SET
        kode_mk='$_POST[kode]',
        nama_mk='$_POST[nama]',
        sks='$_POST[sks]'
        WHERE id_mk='$_POST[id]'");

    header("Location: matakuliah.php");
}

// HAPUS
if(isset($_POST['hapus'])){
    mysqli_query($koneksi, "DELETE FROM matakuliah WHERE id_mk='$_POST[id]'");
    header("Location: matakuliah.php");
}
?>