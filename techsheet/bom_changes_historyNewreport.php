<?php 
include("../admin/connection.php");

$sql = "SELECT bom_no FROM tbl_BOM_CHANGES WHERE CHANGEDATE BETWEEN '2022-01-26' AND '2022-01-27'";
$sqls = odbc_exec($conn_db, $sql);

$bmsf = []; 
while (odbc_fetch_row($sqls)) {
    $bmsf[] = odbc_result($sqls, "bom_no");
}

$shop_order = [];

foreach ($bmsf as $item){
    $shop_order_per_bom = [];

    $query = "SELECT sample_order_no FROM tbl_sample_info WHERE bom_no = '$item'";
    $res = odbc_exec($conn_db, $query);

    while (odbc_fetch_row($res)) {
        $sample_order_no = odbc_result($res, "sample_order_no");

        $query2 = "SELECT shop_order_no FROM tbl_order WHERE sample_order_no = '$sample_order_no'";
        $res2 = odbc_exec($conn_db, $query2);

        while (odbc_fetch_row($res2)) {
            $shop_order_per_bom[] = odbc_result($res2, "shop_order_no");
        }
    }  
    $shop_order_string = implode(", ", $shop_order_per_bom);

   // echo "For BOM: " .$item. "<br>";
    //echo $shop_order_string . "<br><br>";
    echo $insertSql = "Insert tbl_BOM_CHANGES values ('$item','$shop_order_string')";
    echo "</br>";

}

?>
