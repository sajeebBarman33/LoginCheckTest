<?php
$style_name = $_REQUEST["style_name"];
  
// Database connection
include "admin/connection.php";
  
if ($style_name !== "") {


    $sql = "Select * from tbl_style_basic_setup where style_name='$style_name'";

    $rs = odbc_exec($conn_db,$sql);

    while(odbc_fetch_row($rs)){
        $apex_sales_part= odbc_result($rs,"apex_sales_part");
        $cust_item_no = odbc_result($rs,"cust_item_no");
        $part_color = odbc_result($rs,"part_color");
		$last = odbc_result($rs,"Last");
		$ue24 = odbc_result($rs,"ue24");
		$ue25 = odbc_result($rs,"ue25");
		$ue26 = odbc_result($rs,"ue26");
		$ue27 = odbc_result($rs,"ue27");
		$ue28 = odbc_result($rs,"ue28");
		$ue29 = odbc_result($rs,"ue29");
		$ue30 = odbc_result($rs,"ue30");
		$ue31 = odbc_result($rs,"ue31");
		$ue32 = odbc_result($rs,"ue32");
		$ue33 = odbc_result($rs,"ue33");
		$ue34 = odbc_result($rs,"ue34");
		$ue35 = odbc_result($rs,"ue35");
		$ue36 = odbc_result($rs,"ue36");
		$ue37 = odbc_result($rs,"ue37");
		$ue38 = odbc_result($rs,"ue38");
		$ue39 = odbc_result($rs,"ue39");
		$ue40 = odbc_result($rs,"ue40");
		$ue41 = odbc_result($rs,"ue41");
		$ue42 = odbc_result($rs,"ue42");
		$ue43 = odbc_result($rs,"ue43");
		$ue44 = odbc_result($rs,"ue44");
		$ue45 = odbc_result($rs,"ue45");
		$ue46 = odbc_result($rs,"ue46");
		$ue47 = odbc_result($rs,"ue47");
		$ue48 = odbc_result($rs,"ue48");
		$pcb24 = odbc_result($rs,"pcb24");
		$pcb25 = odbc_result($rs,"pcb25");
		$pcb26 = odbc_result($rs,"pcb26");
		$pcb27 = odbc_result($rs,"pcb27");
		$pcb28 = odbc_result($rs,"pcb28");
		$pcb29 = odbc_result($rs,"pcb29");
		$pcb30 = odbc_result($rs,"pcb30");
		$pcb31 = odbc_result($rs,"pcb31");
		$pcb32 = odbc_result($rs,"pcb32");
		$pcb33 = odbc_result($rs,"pcb33");
		$pcb34 = odbc_result($rs,"pcb34");
		$pcb35 = odbc_result($rs,"pcb35");
		$pcb36 = odbc_result($rs,"pcb36");
		$pcb37 = odbc_result($rs,"pcb37");
		$pcb38 = odbc_result($rs,"pcb38");
		$pcb39 = odbc_result($rs,"pcb39");
		$pcb40 = odbc_result($rs,"pcb40");
		$pcb41 = odbc_result($rs,"pcb41");
		$pcb42 = odbc_result($rs,"pcb42");
		$pcb43 = odbc_result($rs,"pcb43");
		$pcb44 = odbc_result($rs,"pcb44");
		$pcb45 = odbc_result($rs,"pcb45");
		$pcb46 = odbc_result($rs,"pcb46");
		$pcb47 = odbc_result($rs,"pcb47");
		$pcb48 = odbc_result($rs,"pcb48");
		$price = odbc_result($rs,"price");
		
		
		
		

    }

      
}


  
// Store it in a array
//$result2 = array("$apex_sales_part","$cust_item_no","$part_color","$last","$ue24","$ue25","$ue26","$ue27");
// $result2 = array("$apex_sales_part,"$cust_item_no","$part_color","$last","$ue24","$ue25"); 

$result2 = array("$apex_sales_part","$cust_item_no","$part_color","$last","$ue24","$ue25","$ue26","$ue27","$ue28","$ue29","$ue30","$ue31","$ue32","$ue33","$ue34","$ue35","$ue36","$ue37","$ue38","$ue39","$ue40","$ue41","$ue42","$ue43","$ue44","$ue45","$ue46","$ue47","$ue48","$pcb24","$pcb25","$pcb26","$pcb27","$pcb28","$pcb29","$pcb30","$pcb31","$pcb32","$pcb33","$pcb34","$pcb35","$pcb36","$pcb37","$pcb38","$pcb39","$pcb40","$pcb41","$pcb42","$pcb43","$pcb44","$pcb45","$pcb46","$pcb47","$pcb48","$price"); //,"$ue31","$ue32","$ue33","$ue34","$ue35","$ue36","$ue37","$ue38","$ue39","$ue40","$ue41","$ue42","$ue43","$ue44","$ue45","$ue46","$ue47","$ue48");
// Send in JSON encoded form
$myJSON = json_encode($result2);
echo $myJSON;

?>