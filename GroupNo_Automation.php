
<?php 
include("admin/connection.php");
header('Content-Type: application/json');

$apex_sales_part = $_POST['apex_sales_part'];
$checkSalesPart = "
select * from tbl_order ord, tbl_serial_manage sm where   ord.ord_season + CONVERT(nvarchar(10), ord.ord_season_year) != sm.season + CONVERT(nvarchar(10), sm.season_year) and
ord.apex_sales_part='$apex_sales_part'";

$rs = odbc_exec($conn_db, $checkSalesPart);

$count = 0;
if ($rs) {
    while (odbc_fetch_array($rs)) {
        $count++;
        if ($count > 1) break; // no need to fetch more
    }
}

if ($count > 1) {
    echo json_encode(["group" => "Group 3"], JSON_UNESCAPED_UNICODE);
}
else{
    echo json_encode(["group" => "Group"], JSON_UNESCAPED_UNICODE);
}
// else echo nothing
?>


