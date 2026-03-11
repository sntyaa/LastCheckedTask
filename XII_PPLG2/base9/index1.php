<?php
function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL) {
            return 0;
        }else{
            return $_GET[$ata];
        }
    }else{
        return 0;
    }
}
?>

<html>
    <head>
        <title>Form</title>
    </head>
    <body>
        <h1>Angka 1 = </h1>
        <h1>Angka 2 = </h1>
        <h1>Hasil = </h1>
        <hr>
        <form action="" method="get">
            <label>Angka 1</label>
                <input type="number" name="angka1">
            <label  >Angka 2</label>
            <br>
            <input type="number" name="angka2">
            <br>
            <input type="submit" value="tambah">
        </form>
    </body>
</html>

<!-- bikin form , isi input ada 2
input 1: label angka 1
input 2: label angka 2
tambah input submit dgn value tambah -->