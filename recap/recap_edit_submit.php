<?php
include("admin/connection.php");
$id = $_POST['sl'];
$remarks = $_POST['remarks'];


// $sql = "Insert into tbl_construction_category2 (sales_part, construction_category) values ('$sales_part', '$construction_category' ";

$sql = "Update tbl_recap set remarks='$remarks' where sl= $id";
$rs = odbc_exec($conn_gsdb, $sql);

if ($rs) {
    header("Location:home.php?m=recap_search");

} else {
    echo 'Failed';
}
?>