<?php

echo "Trang chủ <br/>";

// require __DIR__. '/train_php.php';

// include 'train_php.php';

$ban1 = "ban1";
$ban2 = "ban2";
$ban3 = "ban3";
$ban4 = "ban4";
$ban5 = "ban5";
$ban6 = "ban6";
$ban7 = "ban7";

$bienMang = array(
    'ban1' => 'Ban',
    'ban2' => 'Hương',
    'ban3' => 'Hưng',
    'ban4' => 'Vũ',
    'ban5' => 'Lĩnh'
);
// cách viết mới
$bienMang = [
    'ban1' => 'Ban',
    'ban2' => 'Hương',
    'ban3' => 'Hưng',
    'ban4' => 'Vũ',
    'ban5' => 'Lĩnh'
];

$bienMang['ban1'] = 'Bạn 1';

$bienMangOther = [];
$bienMangOther[] = "Phần tử số 1";
$bienMangOther[] = "Phần tử số 2";
$bienMangOther[] = "Phần tử số 3";
$bienMangOther[] = "Phần tử số 4";

$bienMangOther[0] = [
    'cột 1',
    'cột 2',
    'cột 3',
];

$bienMangOther[0] = [];
$bienMangOther[0][0] = [];
$bienMangOther[0][0][0] = "Chiều thứ 3";

$table = [];

for ($row_i = 1; $row_i <= 10; $row_i++) {
    for ($col_i = 1; $col_i <= 10; $col_i++) {
        $table[$row_i][$col_i] = "ô" . $row_i . "." . $col_i; 
    }
}

foreach ($table as $key => $value) {
    echo "Hùng" . $key . "<br/>";
    foreach ($value as $col => $value_cell) {
        echo "cột" . $col . ":" . $value_cell . "<br/>";
    }
}

/*
 * Kiểm tra phần tử trong mảng
 * table $table cod từ khóa 1=>10
 * cần kiểm tra mang $table có phần tử số 11 hay không
 * dùng từ khóa isset ()
 * */
$xx =  2;
if (isset($xx)) {
    echo "có tồn tại";
}else {
    echo "không tồn tại";
}

/*
 * Dùng vong lặp for tạo mảng 2 chiều chưa:
 * - Chiều 1 có ngày trong tuần
 * - Chiều thứ 2 là các buổi trong ngày.
 * 
 * sau đó xuất ra bẳng có 7 hàng, mỗi hàng 2 cột để hiển thị dữ liệu của mảng vừa rồi
 * */

// $bientoancuc = "bien ngoai ham";

// function lopHocNukeviet($lop1, $lop2) {
//     // code thực thi của hàm
//     $lop1 ++;
//     $lop2 ++;
   
//     $biencucbo = "bien 1";
    
//     global $bientoancuc; // sử dụng để gọi biến ngoài hàm
    
//     echo "Biến cục bộ :" . $biencucbo . "<br/>";
    
//     echo "Biến ngoại hàm :" . $bientoancuc . "<br/>";
    
//     return "Dữ liệu trả về";
// }

// $lop1 = 1;
// $lop2 = 2;

// lopHocNukeviet($lop1, $lop2);

// echo "" . $lop1 . "<br />";
// echo "" . $lop2 . "<br />";