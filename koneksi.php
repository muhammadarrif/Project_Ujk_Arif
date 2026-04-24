<?php

    //koneksi database
    $serve = "localhost";
    $user = "root";
    $password = "";
    $database = "dbcrud_modal";

    //buat koneksi
    $koneksi = mysqli_connect($serve, $user, $password, $database) or die(mysqli_error($koneksi));