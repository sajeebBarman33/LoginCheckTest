<?php

$array1=["abid","habib","jony","harun","monir"];
$array2=["abid","jony","harun","nazmul","moni"];

//$array3=array_diff_assoc($array2,$array1);
$array3=array_diff($array2,$array1);
$array4=array_diff($array1,$array2);

echo "<pre>";
print_r($array3);
echo "<pre>";

echo "<pre>";
print_r($array4);
echo "<pre>";
?>