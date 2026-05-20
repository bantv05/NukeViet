<?php
/*
 * Dùng vong lặp for tạo mảng 2 chiều chưa:
 * - Chiều 1 có ngày trong tuần
 * - Chiều thứ 2 là các buổi trong ngày.
 *
 * sau đó xuất ra bẳng có 7 hàng, mỗi hàng 2 cột để hiển thị dữ liệu của mảng vừa rồi
 * */

$table = [
    'thu hai' => ['sang', 'chieu', 'toi'],
    'thu ba' => ['sang', 'chieu', 'toi'],
    'thu tu' => ['sang', 'chieu', 'toi'],
    'thu nam' => ['sang', 'chieu', 'toi'],
    'thu sau' => ['sang', 'chieu', 'toi'],
    'thu bay' => ['sang', 'chieu', 'toi'],
    'chu nhat' => ['sang', 'chieu', 'toi'],
];

echo "<table border='1'>";

foreach ($table as $day => $sessions) {
    
    echo "<tr>";
    
    // cột thứ
    echo "<td>" . $day . "</td>";
    
    // cột buổi
    echo "<td>";
    
    foreach ($sessions as $session) {
        echo $session . "<br>";
    }
    
    echo "</td>";
    
    echo "</tr>";
}

echo "</table>";