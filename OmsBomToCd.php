<?php 
include('admin/connection.php');
$sql = "select  * from tbl_BOM where bom_no=49792";
$res = odbc_exec($conn_omsdb,$sql);
//$bomNo=52744;
while(odbc_fetch_row($res)){
    $bomNo= odbc_result($res,"bom_no");
    $apex_sales_part = odbc_result($res,"apex_sales_part");
    $element = odbc_result($res,"element");
    $material = odbc_result($res,"material");
    $position = odbc_result($res,"position");
    $quantity = odbc_result($res,"quantity");
    echo $bomNo ."</br>";
    echo $apex_sales_part ."</br>";
    echo $element ."</br>";
    echo $material ."</br>";
    echo $position ."</br>";
    echo $quantity ."</br>";
    echo "</br>";
}
?>