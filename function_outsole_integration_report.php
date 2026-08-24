<?php   
include "/admin/connection.php";

$deleteSql = "Delete from tbl_outsole_integration_report";
$res = odbc_exec($conn_db,$deleteSql);
$sql = "select * from JOBCARD_OUTSOLE_IFS";
$rs = odbc_exec($conn_rpt_app,$sql);
date_default_timezone_set("Asia/Dhaka");
$date_time = date('Y-m-d H:i:s');
while(odbc_fetch_array($rs)){

    $shop_orders= odbc_result($rs,"LINK_ORDDER_NO");
 //echo   $outsole_shop_order = odbc_result($rs,"OUTSOLE_ORDER_NO");
    $fshop_order = explode(",",$shop_orders);
   // echo $fshop_order;
    foreach($fshop_order as $orders){
        $shop_order =  $orders ;
          $shop_order;
        $sql3 = "select distinct(outsole_order_no) OUTSOLE_ORDER_NO from JOBCARD_OUTSOLE_IFS  where LINK_ORDDER_NO like '$shop_order%'";
        $rs3 = odbc_exec($conn_rpt_app,$sql3);
         while(odbc_fetch_array($rs3)){
        $outsole_shop_order = odbc_result($rs3,"OUTSOLE_ORDER_NO");
        }

       

      //  $outsole_shop_order = "";
        $sql2 = "Select distinct(ARTICLE),LAST from JObCARD  where ORDER_NO ='$shop_order'";
       $rs2 = odbc_exec($conn_rpt_app,$sql2);
      
        while(odbc_fetch_array($rs2)){
        $sales_part = odbc_result($rs2,"ARTICLE");
          $last =  odbc_result($rs2,"LAST");
        $insert = "INSERT INTO tbl_outsole_integration_report (shop_order_no,part_no,last,outsole_shop_order_no,entry_date) values ('$shop_order','$sales_part','$last','$outsole_shop_order','$date_time')";
        odbc_exec($conn_db,$insert);
       }


    }
}


?>