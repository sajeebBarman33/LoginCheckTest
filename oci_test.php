  <?php 
    require('admin/connection.php');
    require('include/function_common.php');


    $ifsSQL = "SELECT  IP.PART_NO, IP.DESCRIPTION, IP.UNIT_MEAS FROM ifsapp.inventory_part IP WHERE  CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') ";

    $ifs_rs2 = odbc_exec($conn_ifs, $ifsSQL);
   echo  $total = best_odbc_num_rows($ifs_rs2);

    ?>