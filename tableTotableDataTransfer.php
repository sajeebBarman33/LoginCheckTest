<?php 
include("admin/connection.php");

$sql = "Select top 10 * from tbl_color_finishing order by sl";
$result = odbc_exec($con_gsdb,$sql);
while(odbc_fetch_row($result)){
    $color = odbc_result($result,"color");
    $color_finishing = odbc_result($result,"color_finishing");
    $entryBy = odbc_result($result,"entry_by");
    $entryDate = odbc_result($result,"entry_date");


    /* Insert into AFLDB Database */

    $insertSqsl = " Insert int tbl_color_finishing values ('$color','$color_finishing','$entryBy','$entryDate')";
    echo $insertSqsl ."\n";
}



?>