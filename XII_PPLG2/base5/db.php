<?php

$db = mysqli_connect(
    "localhost", // nama hosting
    "root", // username
    "", // password
    "xii_pplg2" // db name
);

// di laravel namanya die dump
// $a = 10;
// var_dump($db);

// connect_errno = ditanya sama servernya (error/tidak)
if($db->connect_errno == 0){
    return "Database Terkoneksi";
}else{
    return "Database tidak Terkoneksi";
}

?>