<?php
$a = array("Akshara"=>10,"Nandhana"=>22,"Aparna"=>5,"Pournami"=>30);
echo "<h1>Array Before Sorting</h1><br>";
print_r($a);
echo"<br>";
asort($a);
echo "<br> <h1> Array after Ascending sorting</h1><br>";
print_r($a);
echo"<br>";
ksort($a);
echo "<br><h1>Array after descending sorting</h1><br>";
print_r($a);
