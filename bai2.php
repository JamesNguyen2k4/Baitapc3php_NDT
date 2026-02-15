<?php
function giaithua($n){
    if($n==0){
        return 1;
    }
    return $n * giaithua($n-1);
}
$n = 5;
echo "Giai Thua Của $n là: ".giaithua($n);
?>