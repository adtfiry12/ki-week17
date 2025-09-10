<?php
include "../../system/koneksi.php";
/** @var PDO $db */

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_GET['id']){
    $db->prepare("DELETE FROM user WHERE id=:id")
    ->execute([
        'id' => $_GET['id'] 
    ]);
}

header('location: ../../index.php?page=user/index');