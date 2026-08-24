<?php
include 'admin/connection.php';

$id = $_POST['sl'];
$sales_part = $_POST['sales_part'];
$construction_category = $_POST['construction_category'];
echo $sales_part;
echo $id;
echo $construction_category;

// $sql = "Insert into tbl_construction_category2 (sales_part, construction_category) values ('$sales_part', '$construction_category' ";

$sql = "Update tbl_construction_category set sales_part='$sales_part',construction_category = '$construction_category' where sl= $id";
$rs = odbc_exec($conn_db, $sql);

if ($rs) {
    header("Location:home.php?m=construction_list");

} else {
    echo 'Failed';
}
?>