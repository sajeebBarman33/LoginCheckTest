<?php
include('admin/connection.php');
//$date = $_POST['date'];
$e_code = $_POST["e_code"];
echo $e_code;
//$e_code = implode(glue, pieces)
$sql = "Update tbl_email_status_ib set e_status =2 where e_code in ($e_code) ";
//where entry_update>'$date'";
odbc_exec($conn_db, $sql);
//header("Location: change_management.php");


?>