<?php

/*
 * ghi chú nhiều
 */
// Kieu chuoi
$ten = "Ban";

//Kieu du lieu
$tuoi = 20;

//Ghi chu
define('NV_ROOTDIR1', 1);
define('NV_ROOTDIR2', FALSE);
define('NV_ROOTDIR3', 'chuoi');
define("TEN_WEB", "Ban Store");

//in
echo TEN_WEB;
echo $tuoi;
//ép kiểu dữ liệu
$chuoi = '1';

$chuoi = (int) '1';
$chuoi = (string) 1;
$chuoi = (bool) '1';


//array
//float
//double


//câu điều kiện

if ($bien == '') {
    //đúng
}else {
    //sai
}


if ($bien == '1') {
    //đúng
}elseif ($bien == '2') {
    //sai
}else {
    //sai
}


//switch case

switch ($bien) {
    case 1: $bien1 = ''; //Thực hiện lệnh 1
    case 2: $bien2 = ''; //Thực hiện lệnh 2
    
    default: $bienz = '';
}


//for i

for ($i = 0; $i < 2; $i++) {
    //thực thi
    continue; //dùng để bỏ qua các lệnh phía sau và chạy vòng lặp mới
    
    break;// dừng vòng lặp
}


//while

while ($i) {
    //Trong khi điều kiện đúng thì thực hiện lệnh
    continue; //dùng để bỏ qua các lệnh phía sau và chạy vòng lặp mới
    
    break;// dừng vòng lặp
}

echo "nội dung xuất ra";
