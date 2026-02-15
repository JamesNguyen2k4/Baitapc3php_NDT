<?php
//liet ke cac so fibonacci nho hon so n cho trước
function fibonacci($n){
    $a = 0;
    $b = 1;
    while($a < $n){
        echo $a." ";
        $temp = $a;
        $a = $b;
        $b = $temp + $b;
    }
}
$n = 100;
echo "Các số Fibonacci nhỏ hơn $n là: ";
fibonacci($n);
?>