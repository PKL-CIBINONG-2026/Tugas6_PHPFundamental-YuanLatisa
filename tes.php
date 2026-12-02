<?php
$text = 'Pada suatu pagi yang cerah, seorang pemuda memutuskan untuk memulai perjalanan menuju sebuah desa terpencil yang terkenal dengan keindahan alamnya. Sepanjang perjalanan, ia melewati hutan lebat, sungai yang jernih, dan perbukitan hijau yang dipenuhi berbagai macam bunga berwarna-warni. Ia berharap perjalanan tersebut akan memberikan pengalaman baru dan pelajaran berharga yang bisa ia ceritakan kepada teman-temannya ketika kembali ke rumah nanti.';
if(strlen($text) > 200){
    $get = substr($text, 0, 200);
    $cut = substr($get, 0, strrpos($get, ' '));
    echo ($cut . "...\n");
}else{
    echo $text;
}

//bubble sort
$number = [7, 3, 1, 6, 4, 2, 5];
for($i = 0; $i < count($number); $i++){
    for($p = 0; $p < count($number) - $i - 1; $p++){
        if($number[$p] > $number[$p + 1]){
            $temp = $number[$p];
            $number[$p] = $number[$p + 1];
            $number[$p + 1] = $temp; 
        }
    }
}

print_r($number);
?>