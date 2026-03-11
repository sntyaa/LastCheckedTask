<?php
$db;

function db(){
    $koneksi = mysqli_connect(
        "localhost", // nama hosting
        "root", // username
        "root", // password
        "XII_PPLG_2" // db name
    );
    // apakah koneksinya error?
    if ($koneksi->connect_errno == 1){ // jika ya
        return $koneksi->connect_error; // kembalikan errornya
    }else{
        return $koneksi; // kembalikan nilai connect
    }
}

function tampil(){
    $query = "SELECT * FROM sayur"; //perintah
    $data = mysqli_query(db(), $query); //fungsi sql (perintah)
    return $data; //memberikan data
}

?>