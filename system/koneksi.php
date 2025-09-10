<?php

$address = "localhost";
$user = "root";
$pass = "";
$db = "kibe";

$db = new PDO("mysql:host={$address};dbname={$db}", $user , $pass);
if(!$db) {
    echo "gagal terhubung";
}