<?php 
include("admin/connection.php");
//$bom = [35948,35949,35950,35785,35866,35867];
//$bom =[34549];
$bom =[19115,34549];
foreach ($bom as $k=>$v){
    //echo $v;
    //echo "</br>";

    $isItPushed = "Select * from tbl_bom_push_log where bom_no= $v";
    $rs = odbc_exec($conn_db,$isItPushed);
    
    if ($rs && odbc_num_rows($rs) > 0) {

       $shop_order_no = "Select * from tbl_sample_info a, tbl_order b where a.sample_order_no = b.sample_order_no and a.bom_no=$v";
       $data = odbc_exec($conn_db,$shop_order_no);
       $shop_orders = [];
       $tqty = 0;
       while(odbc_fetch_row($data)){
        $shop_order_no = odbc_result($data,"shop_order_no");
        $orderQty = odbc_result($data,"totalQty");
        $tqty +=$orderQty;
        // $shipmentCheck = "Select * from IFS_SHIPMENT_LINE_OVW where order_no='$shop_order_no'";
        // echo $shipmentCheck ."</br>";
        // $shipmentChk = odbc_exec($conn_db,$shipmentCheck);
        // if ($shipmentChk && odbc_num_rows($shipmentChk) > 0)
        // {
        //     echo "Shipment is done. Mail not send </br>";
        // }
        // else{
        //    // echo "Shipment data unavailable & Mail will go</br>";
        //    echo "Shipment data unavailable & Mail will go</br>";
        //    echo $v . " is available in IFS<br>";
        //    echo "Send Notification TO ALL user only <br>";
        // }
        $shop_orders[] = $shop_order_no;

    }

    $shop_order_list = implode(";",$shop_orders);

    echo $shop_order_list ."</br>";
    echo $tqty."</br>";

    } else {
        echo $v . " is not available in IFS<br>";
        echo "Send Notification TO DL user only <br>";
    }

}

?>