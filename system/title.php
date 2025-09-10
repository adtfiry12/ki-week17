<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'dasboard';

switch($page) {
    case 'dasboard';
        $title = "Home";
        break;
    case 'user/index';
        $title = "Tampil Data";
        break;
    case 'user/create';
        $title = "Tambah Data";
        break;
    case 'user/update';
        $title = "Edit Data";
        break;
}

?>