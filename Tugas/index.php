<?php

include "mahasiswa.php";

$mahasiswa1 = new mahasiswa();
$mahasiswa1 ->setData("A11.2024.15647","Rizal Fahmi","Teknik Informatika");

$mahasiswa2 = new mahasiswa();
$mahasiswa2 ->setData("A12.2024.15635","libel","Sistem Informasi");

$mahasiswa3 = new mahasiswa();
$mahasiswa3 ->setData("A14.2024.1778","Najwa","DKV");

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();
?>