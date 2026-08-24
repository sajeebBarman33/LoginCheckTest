<?php
//include("../home.php");
include("../admin/connection.php");

$bms=[35950,35951,35949];
foreach($bms as $k=>$v){
   echo $sql ="Select * from tbl_bom_push_log where bom_no = $v";
    $result = odbc_exec($conn_db,$sql);

    if(odbc_fetch_row($result)>0){
        echo "Mail will send";

    }
    else{
        echo "Not send and save any data";
    }
   // bulk_bom_change_email($v,$conn_db);
}
?>