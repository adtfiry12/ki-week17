<?php
include "../../system/koneksi.php";
/** @var PDO $db */

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $create = $db->prepare("INSERT INTO user VALUES (null, :nama, :jenis_kelamin, :alamat, :email, :password)");

    $create->execute([
        'nama' => $_POST['nama'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'alamat' => $_POST['alamat'],
        'email' => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_BCRYPT)
    ]);
}

header('location: ../../index.php?page=user/index');