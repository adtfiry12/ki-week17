<?php
include "../../system/koneksi.php";
/** @var PDO $db */

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['id']){
    $params= [
        'id' => $_POST['id'],
        'nama' => $_POST['nama'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'alamat' => $_POST['alamat'],
        'email' => $_POST['email']
    ];
    $sql = "UPDATE user SET nama=:nama, jenis_kelamin=:jenis_kelamin, alamat=:alamat, email=:email";
    if($_POST['password']){
        $sql .= ", password=:password";
        $params['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
    }
    $sql .=  " WHERE id=:id";

    $create = $db->prepare($sql)->execute($params);
}

header('location: ../../index.php?page=user/index');