<?php
include("admin/connection.php");
$sql = "Select * from PP_CUTTING_DIE";
$result = odbc_exec($conn_testlab,$sql);

while(odbc_fetch_row($result)>0){
    $apex_sales_part = odbc_result($result,"apex_sales_part");
    $last = odbc_result($result,"last");
    $acutual_delivery_date = odbc_result($result,"ACTUAL_KNIFE");
    $sample_cat_status = odbc_result($result,"sample_cat_status");
    $size_range = odbc_result($result,"size_range");

    echo $apex_sales_part ."<br>";
    // echo $last;
    // echo $acutual_delivery_date;
    // echo $sample_cat_status;
    // echo $size_range;
}


?>