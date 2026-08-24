<?php 
include("admin/connection.php");
$sql = "Select * from tbl_sample_invoice_head a
Left Outer Join tbl_invoice_main_details b on a.invoice_no=b.invoice_no order by invoice_no";

$data = odbc_exec($conn_db,$sql);

while(odbc_fetch_row($data)){
    $invoice_no = odbc_result($data,"invoice_no");
    $cust_name = odbc_result($data,"cust_name");
    $cust_address = odbc_result($data,"cust_address");
    $cust_address2 = odbc_result($data,"cust_address2");
    $cust_address3 = odbc_result($data,"cust_address3");
    $cust_company = odbc_result($data,"cust_company");
    $cust_contactNo = odbc_result($data,"cust_contactNo");
}


?>