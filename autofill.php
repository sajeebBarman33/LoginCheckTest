<?php
$po_ref_no = trim($_REQUEST["po_ref_no"]);
 
//echo $element;
// echo $element; 
// Database connection
include "admin/connection.php";
  
if ($po_ref_no !== "") {


    $sql = "Select * from tbl_style_basic_setup where cust_item_no='$po_ref_no'";

    $rs = odbc_exec($conn_db,$sql);

    while(odbc_fetch_row($rs)){
        $model_name = odbc_result($rs,"style_name");
    //    $UNIT_MEAS = odbc_result($rs,"UNIT_MEAS");
       

    }

      
}


  
// Store it in a array
$result2 = $model_name;
  
// Send in JSON encoded form
//$myJSON = json_encode($result2);
//echo $myJSON;
echo $result2;

?>