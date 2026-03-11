<?php

function angka1(){
    echo 17; //echo berfungsi untuk menampilkan
}

function angka2(){
    return 17; //return = menjadikan fungsi bernilai
}

function angka3($data){
    echo "<br>";
    echo "dataku = ", $data;
}

// $umur = var. variabel tempat simpan nilai
$umur = 17;
if (angka2() >= 17) {
    echo "Dapat KTP";
}else{
    echo "Tidak dapat KTP";
}

angka3("too cool");

?>