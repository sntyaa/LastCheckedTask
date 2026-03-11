<?php
// super global variabel

// Buat KKM kalau dibawah 78 = remed

// Jadi tampilannya
// Nama
// Lulus/tidak lulus nilainya = XX
function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "No Data";
    }
}
?>

<html>
    <head>
        <title>Cek nilai USK</title>
    </head>
    <body>
        <h1><?php echo cek_data('nama');?></h1>
        <h1><?php echo cek_data('nilai');?></h1>
        <hr>
        <form action="" method="get">
            <label>Nama</label>
            <input type="text" name="nama">
            <br>
            <label>Nilai</label>
            <input type="number" name="nilai">
            <br>
            <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html>


<!--<?php

// super global variabel

// Buat KKM kalau dibawah 78 = remed

// Jadi tampilannya
// Nama
// Lulus/tidak lulus nilainya = XX

// function cek_data($data){
//     if(isset($_GET[$data]) && $_GET[$data] != ""){
//         return $_GET[$data];
//     }else{
//         return "No Data";
//     }
// }

// function cek_nilai($data){
//     if(isset($_GET[$data])){
//         if($_GET[$data] < 78){
//             return "Tidak Lulus (Nilai = ".$_GET[$data].")";
//         }else{
//             return "Lulus (Nilai = ".$_GET[$data].")";
//         }
//     }else{
//         return "No Data";
//     }
// }

// ?>

<html>
    <head>
        <title>Cek nilai USK</title>
    </head>
    <body>
        <h1>Nama: <?php echo cek_data('nama');?></h1>
        <h1>Nilai: <?php echo cek_nilai('nilai');?></h1>
        <hr>
        <form action="" method="get">
            <label>Nama</label>
            <input type="text" name="nama">
            <br>
            <label>Nilai</label>
            <input type="number" name="nilai">
            <br>
            <input type="submit" value="Cek Nilai">
        </form>
    </body>
</html> -->