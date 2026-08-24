<?php
date_default_timezone_set('Asia/Dhaka'); // CDT
ini_set("max_execution_time",86400);

$host="localhost"; // Host name
$username="root"; // Mysql username
$password="admin123"; // Mysql password
$db_name="project"; // Database name
$tbl_name="user_login"; // Table name

//mysql_connect("localhost", "root", "admin123")or die("cannot connect to server");
//mysql_select_db($db_name)or die("cannot select Database");

//$conn_db=odbc_connect('odbc_afldb','web','web123456');
$conn_db="";

//$conn_db=odbc_connect('odbc_afldb','web','123456');

$conn_db=odbc_connect('odbc_afldb','sa','sa217930');
$conn_gsdb="";
//$conn_gsdb=odbc_connect('odbc_gdsdb','sa','admin@123');
$conn_ifs="";
//$conn_ifs=odbc_connect('odbc_IFS','ifsapp','ifsapex');


/*
modified
SKB-16-01-2024
*/
$conn_ifs=odbc_connect('odbc_IFS','ifsdev','ifsapex');
//$conn_ifs=odbc_connect('odbc_IFS','ifsapp','ast2024');

//$conn_rpt_app=odbc_connect("report_app","reportapp","reportapp");
$conn_rpt_app="";
//$conn_rpt_app=odbc_connect("report_app","reportapp","reportapp");
//$conn_rpt_app=odbc_connect("report_app_test","reportapp","reportapptest");


//$conn_testlab = odbc_connect("testlab","testlab","testlab");
// $vat_db = "";
// $vat_db = odbc_connect('vatDB','sa','Apexfw@321#_');


$conn_omsdb="";

//$conn_db=odbc_connect('odbc_afldb','web','123456');

$conn_omsdb=odbc_connect('OMSLive','sa','admin@123');
?>
