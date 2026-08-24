<?php

//DELETE JOBCARD
//author: Girish
//date: 25/04/2018
if (isset($_GET["token"]) && $_GET["token"] == 'JOB_CART_DELETE') {
  
    $txtOrderno   = $_GET["txtOrderno"];
     $txtoperation = $_GET["txtoperation"];
    $txtMaterial  = $_GET["txtMaterial"];

    require "../admin/connOracle.php";
    require "../admin/connection.php";
    
    //Delete jobcard 
   // $sql = 'BEGIN SP_JOBCARD_DELETE(:P_ORDER_NO,:P_OP_NO,:P_TYPE); END;';

   if($txtMaterial='1'){
    $jobCardDelete = "Delete from Jobcard where order_no='$txtOrderno' and op_no='$txtoperation'";
    odbc_exec($conn_db,$jobCardDelete);

    $jobCardSizeDelete = "Delete from JOBCARD_SIZE where order_no='$txtOrderno' and ID in (SELECT ID FROM JOBCARD WHERE order_no='$txtOrderno' and op_no='$txtoperation')";
	
    odbc_exec($conn_db,$jobCardSizeDelete);
    
    $jobCardPartsDelete = "DELETE FROM JOBCARD_PARTS WHERE order_no='$txtOrderno' and op_no='$txtoperation'";

    odbc_exec($conn_db,$jobCardPartsDelete);
   }
   else{
     $deleteJobCard = "DELETE FROM REPORTAPP.JOBCARD_PARTS  WHERE order_no='$txtOrderno' and op_no='$txtoperation'";
     odbc_exec($conn_db,$deleteJobCard);
   }
 
    
}

//data save event
if (isset($_POST["token"]) && $_POST["token"] == 'jobcard_entry_form_submit') {
    require_once('../admin/auth.php');
    require_once('../admin/connection.php');
    
    $material = '';
    
    require "../admin/connOracle.php";
    
    $radio_value1 = $_POST['radio1'];
    
    $radio_value2 = $_POST['radio'];
    
    //check and decide the option 1 or option 2 
    //save 2nd option for 107 and 03 part
    if (($radio_value1 == '107')) {
        
        //get sequence no from jobcard table
        
        $shop_order = $_POST['txtOrderno'];
        $shop_order = trim($shop_order);
        
        /* $sql = 'BEGIN SP_GET_SEQ(:P_ORDER_NO, :P_SEQ); END;'
        $stmt = oci_parse($Oconn,$sql);
        oci_bind_by_name($stmt,':P_ORDER_NO',$shop_order,32);
        oci_bind_by_name($stmt,':P_SEQ',$P_SEQ,32);
        $row=oci_execute($stmt);
        $next_seq = $row['P_SEQ'] + 1; */
        //using stored procedure end
        
        $query = " select count(*) SEQ  from JOBCARD_PARTS WHERE ORDER_NO='$shop_order'";
        
        $stid = odbc_exec($conn_db, $query);
        //oci_execute($stid);
        
        $row      = odbc_fetch_array($stid);
        $next_seq = $row['SEQ'] + 1;
        
      //  $sql = 'BEGIN SP_JOBCARD_PARTS_INSERT(:P_ORDER_NO,:P_SEQ,:P_COMPONENT_PART,:P_INFO,:P_OP); END;';
        
      //  $stmt = oci_parse($Oconn, $sql);

        
        
        //loop for all check item
        if (isset($_POST['shop_chk'])) {
            foreach ($_POST['shop_chk'] as $key => $val) {
                
                $P_ORDER_NO       = $shop_order;
                $P_SEQ            = $next_seq;
                $P_COMPONENT_PART = $_POST['material' . $val];
                $P_INFO           = $_POST['INFO_DES' . $val];
                $P_OP             = $_POST['radio1'];
                $entry_date       = date("Y-m-d");



                $jobCardInsertSql ="Insert into JOBCARD_PARTS values ('$P_ORDER_NO','$P_SEQ','$P_COMPONENT_PART','$P_INFO','$P_OP','$entry_date')";
                odbc_exec($conn_db,$jobCardInsertSql);
                //  Bind the input parameter
                // oci_bind_by_name($stmt, ':P_ORDER_NO', $P_ORDER_NO, 32);
                // oci_bind_by_name($stmt, ':P_SEQ', $P_SEQ, 32);
                // oci_bind_by_name($stmt, ':P_COMPONENT_PART', $P_COMPONENT_PART, 200);
                // oci_bind_by_name($stmt, ':P_INFO', $P_INFO, 32);
                // oci_bind_by_name($stmt, ':P_OP', $P_OP, 32);
                
                // oci_execute($stmt);
            }
            echo "Data save successfully";
            exit;
        }
        echo "Please select material from the list";
        exit;
    }
    
	elseif (($radio_value1 == '108') && ($radio_value2 == '04') || ($radio_value2 == '08') || ($radio_value2 == '05') || ($radio_value2 == '06') || ($radio_value2 == '03')) 
	{
        
        //get sequence no from jobcard table
        
        $shop_order = $_POST['txtOrderno'];
        $shop_order = trim($shop_order);
        
        /* $sql = 'BEGIN SP_GET_SEQ(:P_ORDER_NO, :P_SEQ); END;'
        $stmt = oci_parse($Oconn,$sql);
        oci_bind_by_name($stmt,':P_ORDER_NO',$shop_order,32);
        oci_bind_by_name($stmt,':P_SEQ',$P_SEQ,32);
        $row=oci_execute($stmt);
        $next_seq = $row['P_SEQ'] + 1; */
        //using stored procedure end
        
        $query = " select count(*) SEQ  from JOBCARD_PARTS WHERE ORDER_NO='$shop_order'";
        
        $stid = odbc_exec($Oconn, $query);
       // oci_execute($stid);
        
        $row      = odbc_fetch_array($stid);
        $next_seq = $row['SEQ'] + 1;
        
        //$sql = 'BEGIN SP_JOBCARD_PARTS_INSERT(:P_ORDER_NO,:P_SEQ,:P_COMPONENT_PART,:P_INFO,:P_OP); END;';
        
        //$stmt = oci_parse($Oconn, $sql);
        
        //loop for all check item
        if (isset($_POST['shop_chk'])) {
            foreach ($_POST['shop_chk'] as $key => $val) {
                
                $P_ORDER_NO       = $shop_order;
                $P_SEQ            = $next_seq;
                $P_COMPONENT_PART = $_POST['material' . $val];
                $P_INFO           = $_POST['INFO_DES' . $val];
                $P_OP             = $_POST['radio1'];



                $jobCardInsertSql ="Insert into JOBCARD_PARTS values ('$P_ORDER_NO','$P_SEQ','$P_COMPONENT_PART','$P_INFO','$P_OP')";
                odbc_exec($conn_db,$jobCardInsertSql);
                
                //  Bind the input parameter
                // oci_bind_by_name($stmt, ':P_ORDER_NO', $P_ORDER_NO, 32);
                // oci_bind_by_name($stmt, ':P_SEQ', $P_SEQ, 32);
                // oci_bind_by_name($stmt, ':P_COMPONENT_PART', $P_COMPONENT_PART, 200);
                // oci_bind_by_name($stmt, ':P_INFO', $P_INFO, 32);
                // oci_bind_by_name($stmt, ':P_OP', $P_OP, 32);
                
                // oci_execute($stmt);
            }
            echo "Data save successfully";
            exit;
        }
        echo "Please select material from the list";
        exit;
    }
    //save for option 2 for 108 and 03 part
    
    /* elseif  (($radio_value1=='108' ) && ($radio_value2=='03'))
    {
    
    //get sequence no from jobcard table
    $shop_order = $_POST['txtOrderno'];
    
    $query = " select nvl(count(*),0) SEQ  from REPORTAPP.JOBCARD_PARTS WHERE ORDER_NO='$shop_order'";
    
    $stid = oci_parse($Oconn, $query);
    oci_execute($stid);
    $row      = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS);
    $next_seq = $row['SEQ'] + 1;
    
    //Insert into jobcard_part table using procedure
    
    $sql = 'BEGIN SP_JOBCARD_PARTS_INSERT(:P_ORDER_NO,:P_SEQ,:P_COMPONENT_PART,:P_INFO,:P_OP); END;';
    
    $stmt = oci_parse($Oconn,$sql);
    
    //  Bind the input parameter
    oci_bind_by_name($stmt,':P_ORDER_NO',$P_ORDER_NO,32);
    oci_bind_by_name($stmt,':P_SEQ',$P_SEQ,32);
    oci_bind_by_name($stmt,':P_COMPONENT_PART',$P_COMPONENT_PART,32);
    oci_bind_by_name($stmt,':P_INFO',$P_INFO,32);
    oci_bind_by_name($stmt,':P_OP',$P_OP,32);
    
    
    //loop for all check item
    if(isset($_POST['shop_chk']))
    {
    foreach($_POST['shop_chk'] as $key=>$val){
    
    $P_ORDER_NO =$_POST['txtOrderno'];
    $P_SEQ = $next_seq ;
    $P_COMPONENT_PART = $_POST['material'.$val];
    $P_INFO = $_POST['INFO_DES'.$val];
    $P_OP = '108';
    
    oci_execute($stmt);
    }
    
    echo "Data save successfully";
    exit;
    }
    
    echo "Please select material from the list";
    exit;
    
    
    } */
    //end of item jobcard save
    
    
    
    //save option 1 for 101 to 106 part- Budget jobcard
	
	
    else {
        //get sequence no from jobcard table
        $shop_order = $_POST['txtOrderno'];
        
        $query = " select count(*) SEQ  from JOBCARD WHERE ORDER_NO='$shop_order'";
        
        $stid = odbc_exec($conn_db, $query);
       // oci_execute($stid);
        $row      = odbc_fetch_array($stid);
        $next_seq = $row['SEQ'] + 1;




        
        
        
        //Insert into jobcard table using procedure
//         $sql = 'BEGIN SP_JOBCARD_INSERT(:P_ORDER_NO, :P_SEQ,:P_CUSTOMER ,                                   :P_ARTICLE,:P_INFO_DESC,:P_OP_NO,:P_COMP_PART,:P_LOT_SIZE,:P_QTY_PER_ASS,:P_REQUIRED_QTY,:P_LESS_QTY,
// :P_TOTAL_REQ_QTY,:P_CREATE_DATE,:P_USER_ID); END;';
        
//         $stmt = oci_parse($Oconn, $sql);
        
//         //  Bind the input parameter
//         oci_bind_by_name($stmt, ':P_ORDER_NO', $P_ORDER_NO, 32);
//         oci_bind_by_name($stmt, ':P_CUSTOMER', $P_CUSTOMER, 32);
//         oci_bind_by_name($stmt, ':P_ARTICLE', $P_ARTICLE, 32);
//         oci_bind_by_name($stmt, ':P_INFO_DESC', $P_INFO_DESC, 32);
//         oci_bind_by_name($stmt, ':P_OP_NO', $P_OP_NO, 32);
//         oci_bind_by_name($stmt, ':P_COMP_PART', $P_COMP_PART, 32);
//         oci_bind_by_name($stmt, ':P_LOT_SIZE', $P_LOT_SIZE, 32);
//         oci_bind_by_name($stmt, ':P_QTY_PER_ASS', $P_QTY_PER_ASS, 32);
//         oci_bind_by_name($stmt, ':P_REQUIRED_QTY', $P_REQUIRED_QTY, 32);
//         oci_bind_by_name($stmt, ':P_LESS_QTY', $P_LESS_QTY, 32);
//         oci_bind_by_name($stmt, ':P_TOTAL_REQ_QTY', $P_TOTAL_REQ_QTY, 32);
//         oci_bind_by_name($stmt, ':P_CREATE_DATE', $P_CREATE_DATE, 32);
//         oci_bind_by_name($stmt, ':P_USER_ID', $P_USER_ID, 32);
//         oci_bind_by_name($stmt, ':P_SEQ', $P_SEQ, 32);
        
        
        // $jobcardSizeSeq = "select count(*) SEQ from jobcard where ORDER_NO='$shop_order' ";
        // $rslt = odbc_exec($conn_db,$jobcardSizeSeq);
        // $row      = odbc_fetch_array($stid);
        // $snext_seq = $row['sSEQ'] ;

        // Assign a value to the input 
        $P_ORDER_NO      = $_POST['txtOrderno']; // '1216-1-SS17';
        $P_CUSTOMER      = NULL;
        $P_ARTICLE       = $_POST['APEX_SALES_PART'];
        $P_INFO_DESC     = $_POST['INFO_DES'];
        //$P_OP_NO = $_POST["radio1"];
        $P_OP_NO         = $_POST['txtbox_checkBoxOP'];
        $P_COMP_PART     = $_POST['COMP_PART'];
        $P_LOT_SIZE      = intval($_POST['LOTSIZE']);
        $P_QTY_PER_ASS   = floatval($_POST['QTY_PER_ASSEMBLY']);
        $P_REQUIRED_QTY  = floatval($_POST['totalrequiredqty']);
        $P_LESS_QTY      = $_POST['less'];
        $P_TOTAL_REQ_QTY = floatval($_POST['grandtotal']);
        $P_CREATE_DATE   = date('Y-m-d');
        $P_USER_ID       = $_SESSION['SESS_MEMBER_ID'];
        $P_SEQ           = $next_seq;
        $P_LAST          = $_POST['LAST'];;
        
        if ($P_ARTICLE == null) {
            echo "Please enter data properly. Article Missing";
            return;
            
        }
        if ($P_OP_NO == null) {
            echo "Please enter data properly. Operation number missing";
            return;
            
        }

        $sql = "INSERT INTO JOBCARD values ('$P_ORDER_NO','$P_SEQ','$P_CUSTOMER','$P_ARTICLE','$P_INFO_DESC','$P_OP_NO','$P_COMP_PART','$P_LOT_SIZE',
        '$P_QTY_PER_ASS','$P_REQUIRED_QTY','$P_LESS_QTY',
       '$P_TOTAL_REQ_QTY','$P_CREATE_DATE','$P_USER_ID','$P_LAST' )";
        odbc_exec($conn_db, $sql);
        
        
        //Insert into jobcard_size table using procedure
        // $sql = 'BEGIN SP_JOBCARD_SIZE_INSERT( :P_ORDER_NO,:P_SEQ,:P_SHOE_SIZE ,:P_ORDER_QTY ,:P_BUDGET_QTY ,:P_REQUIRED_QTY); END;';
        
        // $stmt = oci_parse($Oconn, $sql);
        
        // //  Bind the input parameter
        // oci_bind_by_name($stmt, ':P_ORDER_NO', $P_ORDER_NO, 32);
        // oci_bind_by_name($stmt, ':P_SHOE_SIZE', $P_SHOE_SIZE, 32);
        // oci_bind_by_name($stmt, ':P_ORDER_QTY', $P_ORDER_QTY, 32);
        // oci_bind_by_name($stmt, ':P_BUDGET_QTY', $P_BUDGET_QTY, 32);
        // oci_bind_by_name($stmt, ':P_REQUIRED_QTY', $P_REQUIRED_QTY, 32);
        // oci_bind_by_name($stmt, ':P_SEQ', $P_SEQ, 32);
        
        
        if (isset($_POST['chk_box'])) {
            foreach ($_POST['chk_box'] as $key => $val) {
                
                // Assign a value to the input 
                $P_SHOE_SIZE    = $_POST['size_' . $val];
                $P_ORDER_QTY    = $_POST['orderqty_' . $val];
                $P_BUDGET_QTY   = $_POST['budgetqty_' . $val];
                $P_REQUIRED_QTY = $_POST['requiredqty_' . $val];
                
                if ($P_ORDER_QTY != 0) {
                  $insertSize = "Insert into JOBCARD_SIZE  values ('$P_ORDER_NO','$P_SEQ','$P_SHOE_SIZE','$P_ORDER_QTY','$P_BUDGET_QTY','$P_REQUIRED_QTY')";
                  odbc_exec($conn_db,$insertSize);
                }
                
                
            }
            
        }
        echo "Data save successfully";
        exit;
    }
}

//data show event
//get information of order token=JOB_CART_SHOP_ORDER_INFO- for first option
if (isset($_GET["token"]) && $_GET["token"] == 'JOB_CART_SHOP_ORDER_INFO') {
    
    $txtOrderno   = $_GET["txtOrderno"];
    $txtoperation = $_GET["txtoperation"];
    $txtMaterial  = $_GET["txtMaterial"];
    
    require "../admin/connOracle.php";
    
    require "../admin/connection.php";
    $deleteIFSDataFromOMS = "Delete from tbl_jobcard_data_IFS";

    odbc_exec($conn_db,$deleteIFSDataFromOMS);
    $ifsData = "SELECT distinct so.ORDER_NO ORDER_NO,
    so.PART_NO,
    so.REVISED_QTY_DUE LOTSIZE,
    sma.PART_NO COMP_PART,
    sma.PRINT_UNIT uom,
    SUM(sma.QTY_PER_ASSEMBLY) QTY_PER_ASSEMBLY,
    ''   INFO_DES,
    SHOE_SIZE,
    QUANTITY Master_qty,
    sma." . '"CF$_CUSTOMER_NAME"' . " CUSTOMER_NAME,
    sma." . '"CF$_LAST_NAME"' . " LAST
FROM ifsapp.SHOP_ORD_cfv@prod so,
 ifsapp.SHOP_MATERIAL_ALLOC_cfv@prod sma,
 ifsapp.SHOP_ORD_SHOE_SIZE_DTL@prod sd
WHERE     so.order_no = sma.order_no
 AND sma.order_no = sd.order_no
 AND sma.release_no = sd.release_no
 AND sma.sequence_no = sd.sequence_no
 AND sma.order_no like nvl('$txtOrderno','%')
   and sma.PART_NO like nvl('$txtMaterial','%')  
 
 AND sma.OP_NO in ( $txtoperation )
 and so.state<>'Cancelled'
 
    GROUP BY 
     so.ORDER_NO ,
    so.PART_NO,
   so.REVISED_QTY_DUE ,
    sma.PART_NO ,
    sma.PRINT_UNIT ,
sma." . '"CF$_CUSTOMER_NAME"' . " ,
    sma." . '"CF$_LAST_NAME"' . ", 
    SHOE_SIZE,
    QUANTITY ";

    $result = odbc_exec($conn_ifs,$ifsData);

    while(odbc_fetch_row($result)){
            $order_no= odbc_result($result, "ORDER_NO");
            $part_no = odbc_result($result,"PART_NO");
            $lot_size = odbc_result($result,"LOTSIZE");
            $comp_part = odbc_result($result,"COMP_PART");
            $uom = odbc_result($result,"uom");
            $qty_per_assembly = odbc_result($result,"QTY_PER_ASSEMBLY");
            $info_des = odbc_result($result,"INFO_DES");
            $shoe_size = odbc_result($result,"SHOE_SIZE");
            $master_qty = odbc_result($result,"Master_qty");
            $cust_name = odbc_result($result,"CUSTOMER_NAME");
            $last = odbc_result($result,"LAST");

            $ifsDataInsertInOMS = "INSERT INTO tbl_jobcard_data_IFS values('$order_no','$part_no','$lot_size','$comp_part','$uom','$qty_per_assembly','$info_des','$shoe_size','$master_qty','$cust_name','$last')";
            odbc_exec($conn_db,$ifsDataInsertInOMS);
    }



          $query = "SELECT DISTINCT 
          A.ORDER_NO,
          A.PART_NO,
          A.LOT_SIZE,
          A.COMP_PART,
          A.UOM,
          QTY_PER_ASSEMBLY,
          A.INFO_DES,
          A.SHOE_SIZE,
          SUM (A.Master_qty - ISNULL(B.JOB_Card_Qty, 0)) QUANTITY,
          CASE 
              WHEN (ROUND(A.Master_qty, 0) - ROUND(ISNULL(B.JOB_Card_Qty, 0), 0)) > 0 
              THEN (QTY_PER_ASSEMBLY * (ROUND(A.Master_qty, 0) - ROUND(ISNULL(B.JOB_Card_Qty, 0), 0))) 
              ELSE 0 
          END TOTAL_QTY,
          A.CUST_NAME,
          A.LAST
      FROM tbl_jobcard_data_IFS A
      LEFT JOIN (
          SELECT 
              jo.ORDER_NO, 
              ISNULL(SHOE_SIZE, 0) SHOE_SIZE,
              ROUND(SUM(ISNULL(ORDER_QTY, 0)), 0) JOB_Card_Qty
          FROM JOBCARD jo
          JOIN JOBCARD_SIZE js ON jo.order_no = js.order_no AND jo.SEQ_NO = js.SEQ_NO
          WHERE 
              jo.order_no LIKE ISNULL('$txtOrderno', '%')
              AND JO.OP_NO like '$txtoperation'
          GROUP BY jo.ORDER_NO, SHOE_SIZE
      ) B ON A.ORDER_NO = B.ORDER_NO AND A.SHOE_SIZE = B.SHOE_SIZE
      WHERE A.ORDER_NO = '$txtOrderno'
      GROUP BY 
          A.ORDER_NO,
          A.SHOE_SIZE,
          A.PART_NO,
          A.LOT_SIZE,
          A.COMP_PART,
          A.UOM,
          A.QTY_PER_ASSEMBLY,
          A.INFO_DES,
          A.Master_qty,
          B.JOB_Card_Qty,
          A.CUST_NAME,
          A.LAST
      ORDER BY A.SHOE_SIZE";
  
    $stid = odbc_exec($conn_db, $query);
   // $x    = oci_execute($stid);
    $arr  = array();
    $x    = 0;
    
    while ($row = odbc_fetch_array($stid)) {
        $x++;
        
        if ($x == 1) {
            echo '<table class="table table-condensed">';
            echo '<tr>
                <th>Part</th><td><input type="hidden" name="APEX_SALES_PART" value="' . $row['PART_NO'] . '">' . $row['PART_NO'] . '</td>
                <th>Comp. Part</th><td><input type="hidden" name="COMP_PART" value="' . $row['COMP_PART'] . '">' . $row['COMP_PART'] . '</td>
                <th>Info</th><td><input type="hidden" name="INFO_DES" value="' . $row['INFO_DES'] . '">' . $row['INFO_DES'] . '</td>
                <th>Lot Size</th><td><input type="hidden" name="LOTSIZE" value="' . $row['LOTSIZE'] . '">' . $row['LOTSIZE'] . '</td>
                <th>Qty Per Ass.</th><td><input type="hidden" name="QTY_PER_ASSEMBLY" value="' . $row['QTY_PER_ASSEMBLY'] . '">' . $row['QTY_PER_ASSEMBLY'] . '</td>
                <th>Customer</th><td><input type="hidden" name="CUSTOMER_NAME" value="' . $row['CUSTOMER_NAME'] . '">' . $row['CUSTOMER_NAME'] . '</td>
                <th>Last</th><td><input type="hidden" name="LAST" value="' . $row['LAST'] . '">' . $row['LAST'] . '</td>
                
             </tr>';
            
            
            
            echo '</table>';
            echo '<table width="100%">';
            echo '<tr>
              <tr>
                <td> <input type="checkbox" name="btnCheckAll" id="btnCheckAll" >Select All</td>
                </tr>
                <tr>
                <th width="10%">Size</th>
                <th width="20%"  style="padding-left:10px;">Order Quantity</th>
                <th width="20%" style="padding-left:10px;">Budget</th>
                <th width="20%" style="padding-left:10px;">Required</th>
                
             </tr>';
            
        }
        
        
        echo '<tr>
        
        
                <td> <input type="checkbox" name="chk_box[]" class="qtychk" value="' . $x . '"><input type="hidden" name="size_' . $x . '" class="size" value="' . $row['SHOE_SIZE'] . '">' . $row['SHOE_SIZE'] . '</td>
                <td style="padding-left:10px;"><input type="text" class="form-control ordqty" name="orderqty_' . $x . '" value="' . $row['QUANTITY'] . '"></td>
                <td style="padding-left:10px;"><input type="hidden" class="form-control h_bdgqty" name="budgetqty_' . $x . '" value="' . round($row['QTY_PER_ASSEMBLY'], 3) . '"><input type="text" class="form-control bdgqty" name="budgetqty_' . $x . '" value="' . round($row['QTY_PER_ASSEMBLY'], 3) . '"></td>
                
                <td style="padding-left:10px;"><input type="text" class="form-control requiredqty" name="requiredqty_' . $x . '" value=" ' . round($row['TOTAL_QTY'], 3) . '"></td>
             </tr>';
        
        
    }
    
    
    echo '<tr><td></td><td></td><td>Total Required Quantity</td>
                <td><input type="text" class="form-control" name="totalrequiredqty" id="totalrequiredqty"></td>
             </tr>';
    echo '<tr><td></td><td></td><td>Grand Total</td>
                <td><input type="text" class="form-control" name="grandtotal" id="grandtotal"></td>
             </tr>';
    echo '</table>';
    
    
    
    exit;
    odbc_close($conn_db);
    
}



//get information of order token=JOB_CART_SHOP_ORDER_INFO- for first option
if (isset($_GET["token"]) && $_GET["token"] == 'JOB_CART_SHOP_ORDER_INFO') {
    
    $txtOrderno   = $_GET["txtOrderno"];
    $txtoperation = $_GET["txtoperation"];
    $txtMaterial  = $_GET["txtMaterial"];
    
    require "../admin/connOracle.php";

    require "../admin/connection.php";


    $deleteIFSDataFromOMS = "Delete from tbl_jobcard_data_IFS";

    odbc_exec($conn_db,$deleteIFSDataFromOMS);

    $ifsData = "SELECT so.ORDER_NO ORDER_NO, so.PART_NO,so.REVISED_QTY_DUE LOTSIZE,sma.PART_NO COMP_PART,sma.PRINT_UNIT uom,sma.QTY_PER_ASSEMBLY,
                    (SELECT INFO_DESCRIPTION
                      FROM ifsapp.C_MANUF_INFO1
                      WHERE info1 = sma.INFO1)
                      INFO_DES, SHOE_SIZE,QUANTITY Master_qty,
                      sma." . '"CF$_CUSTOMER_NAME"' . " CUSTOMER_NAME,
                      sma." . '"CF$_LAST_NAME"' . " LAST
                FROM ifsapp.SHOP_ORD_cfv so,
                    ifsapp.SHOP_MATERIAL_ALLOC_cfv sma,
                    ifsapp.SHOP_ORD_SHOE_SIZE_DTL sd
                WHERE     so.order_no = sma.order_no
                    AND sma.order_no = sd.order_no
                    AND sma.release_no = sd.release_no
                    AND sma.sequence_no = sd.sequence_no
                    and so.state<>'Cancelled'
                    AND sma.order_no like nvl('$txtOrderno','%')
                    AND sma.OP_NO like nvl('$txtoperation','%')";


                    echo $ifsData;

    $result = odbc_exec($conn_ifs,$ifsData);

    while(odbc_fetch_row($result)){
            $order_no= odbc_result($result, "ORDER_NO");
            $part_no = odbc_result($result,"PART_NO");
            $lot_size = odbc_result($result,"LOTSIZE");
            $comp_part = odbc_result($result,"COMP_PART");
            $uom = odbc_result($result,"uom");
            $qty_per_assembly = odbc_result($result,"QTY_PER_ASSEMBLY");
            $info_des = odbc_result($result,"INFO_DES");
            $shoe_size = odbc_result($result,"SHOE_SIZE");
            $master_qty = odbc_result($result,"Master_qty");
            $cust_name = odbc_result($result,"CUSTOMER_NAME");
            $last = odbc_result($result,"LAST");

            $ifsDataInsertInOMS = "INSERT INTO tbl_jobcard_data_IFS values('$order_no','$part_no','$lot_size','$comp_part','$uom','$qty_per_assembly','$info_des','$shoe_size','$master_qty','$cust_name','$last')";
            odbc_exec($conn_db,$ifsDataInsertInOMS);
    }

  $query = " SELECT 
              A.ORDER_NO,
              A.PART_NO,
              A.LOT_SIZE,
              A.COMP_PART,
              A.UOM,
              CASE
                  WHEN (A.Master_qty - ISNULL(B.JOB_Card_Qty, 0)) > 0 THEN A.QTY_PER_ASSEMBLY
                  ELSE 0
              END AS QTY_PER_ASSEMBLY,
              A.INFO_DES,
              A.SHOE_SIZE,
              SUM(A.Master_qty - ISNULL(B.JOB_Card_Qty, 0)) AS QUANTITY,
              CASE
                  WHEN (A.Master_qty - ISNULL(B.JOB_Card_Qty, 0)) > 0 
                  THEN A.QTY_PER_ASSEMBLY * (A.Master_qty - ISNULL(B.JOB_Card_Qty, 0))
                  ELSE 0
              END AS TOTAL_QTY,
              A.CUST_NAME,
              A.LAST
            FROM tbl_jobcard_data_IFS A
            LEFT JOIN (
              SELECT 
                  jo.ORDER_NO, 
                  js.SHOE_SIZE,
                  SUM(ISNULL(js.ORDER_QTY, 0)) AS JOB_Card_Qty
              FROM JOBCARD jo
              JOIN JOBCARD_SIZE js 
                  ON jo.ORDER_NO = js.ORDER_NO AND jo.SEQ_NO = js.SEQ_NO
              WHERE jo.ORDER_NO LIKE ('$txtOrderno')
                AND jo.OP_NO LIKE ('$txtoperation')
              GROUP BY jo.ORDER_NO, js.SHOE_SIZE
            ) B 
              ON A.ORDER_NO = B.ORDER_NO AND A.SHOE_SIZE = B.SHOE_SIZE
            WHERE A.ORDER_NO LIKE '$txtOrderno'
            GROUP BY 
              A.ORDER_NO,
              A.SHOE_SIZE,
              A.PART_NO,
              A.LOT_SIZE,
              A.COMP_PART,
              A.UOM,
              A.QTY_PER_ASSEMBLY,
              A.INFO_DES,
              A.Master_qty,
              B.JOB_Card_Qty,
              A.CUST_NAME,
              A.LAST
            ORDER BY A.SHOE_SIZE";
    
//     $query = "SELECT A.ORDER_NO,A.PART_NO,A.LOTSIZE,A.COMP_PART,A.UOM,
//     case
//     when (A.Master_qty - NVL(B.JOB_Card_Qty,0))>0 then
//     QTY_PER_ASSEMBLY
//     else
//         0
//     end
//     QTY_PER_ASSEMBLY,

//     A.INFO_DES,
//     A.SHOE_SIZE,
//          SUM (A.Master_qty - NVL(B.JOB_Card_Qty,0))  QUANTITY,
//            CASE
//           WHEN (to_number(A.Master_qty) -to_number( NVL(B.JOB_Card_Qty,0))) > 0 THEN (QTY_PER_ASSEMBLY * to_number( (to_number(A.Master_qty) - to_number(NVL(B.JOB_Card_Qty,0)))))
//          ELSE 0 END TOTAL_QTY,
//             A.CUSTOMER_NAME,A.LAST
//     FROM (SELECT so.ORDER_NO ORDER_NO, so.PART_NO,so.REVISED_QTY_DUE LOTSIZE,sma.PART_NO COMP_PART,sma.PRINT_UNIT uom,sma.QTY_PER_ASSEMBLY,
//                  (SELECT INFO_DESCRIPTION
//                     FROM ifsapp.C_MANUF_INFO1@prod
//                    WHERE info1 = sma.INFO1)
//                     INFO_DES, SHOE_SIZE,QUANTITY Master_qty,
//                     sma." . '"CF$_CUSTOMER_NAME"' . " CUSTOMER_NAME,
//                     sma." . '"CF$_LAST_NAME"' . " LAST
//             FROM ifsapp.SHOP_ORD_cfv@prod so,
//                  ifsapp.SHOP_MATERIAL_ALLOC_cfv@prod sma,
//                  ifsapp.SHOP_ORD_SHOE_SIZE_DTL@prod sd
//            WHERE     so.order_no = sma.order_no
//                  AND sma.order_no = sd.order_no
//                  AND sma.release_no = sd.release_no
//                  AND sma.sequence_no = sd.sequence_no
//                  and so.state<>'Cancelled'
//                  AND sma.order_no like nvl('$txtOrderno','%')
//                  AND sma.OP_NO like nvl('$txtoperation','%')) A
//                  LEFT JOIN
//          (SELECT jo.ORDER_NO, NVL(SHOE_SIZE,0) SHOE_SIZE,
//            to_number( SUM (nvl(ORDER_QTY,0))) JOB_Card_Qty
//               FROM REPORTAPP.JOBCARD jo, REPORTAPP.JOBCARD_SIZE js
//              WHERE     jo.order_no = js.order_no
//                    AND jo.SEQ_NO = js.SEQ_NO
//                    AND jo.order_no like nvl('$txtOrderno','%')
//                    AND JO.OP_NO like nvl('$txtoperation','%')
//           GROUP BY jo.ORDER_NO, SHOE_SIZE) B ON A.ORDER_NO= B.ORDER_NO
//             AND A.SHOE_SIZE = B.SHOE_SIZE
// WHERE    
//          A.ORDER_NO like nvl('$txtOrderno','%')
//          GROUP BY A.ORDER_NO,
//          A.SHOE_SIZE,
//          A.ORDER_NO,A.PART_NO,A.LOTSIZE,A.COMP_PART,A.uom,A.QTY_PER_ASSEMBLY,A.INFO_DES,A.Master_qty,B.JOB_Card_Qty,A.CUSTOMER_NAME,A.LAST
//          ORDER BY   A.SHOE_SIZE
//         ";
    

    $stid = odbc_exec($conn_db,$query);
   // $x    = oci_execute($stid);
    $arr  = array();
    $x    = 0;
    
    while ($row = odbc_fetch_array($stid)) {
        $x++;
        
        
        if ($x == 1) {
            echo '<table class="table table-condensed">';
            echo '<tr>
                <th>Part</th><td><input type="hidden" name="APEX_SALES_PART" value="' . $row['PART_NO'] . '">' . $row['PART_NO'] . '</td>
                <th>Comp. Part</th><td><input type="hidden" name="COMP_PART" value="' . $row['COMP_PART'] . '">' . $row['COMP_PART'] . '</td>
                <th>Info</th><td><input type="hidden" name="INFO_DES" value="' . $row['INFO_DES'] . '">' . $row['INFO_DES'] . '</td>
                <th>Lot Size</th><td><input type="hidden" name="LOTSIZE" value="' . $row['LOT_SIZE'] . '">' . $row['LOT_SIZE'] . '</td>
                <th>Qty Per Assembly</th><td><input type="hidden" name="QTY_PER_ASSEMBLY" value="' . $row['QTY_PER_ASSEMBLY'] . '">' . $row['QTY_PER_ASSEMBLY'] . '</td>
                <th>Customer</th><td><input type="hidden" name="CUSTOMER_NAME" value="' . $row['CUST_NAME'] . '">' . $row['CUST_NAME'] . '</td>
                <th>Last</th><td><input type="hidden" name="LAST" value="' . $row['LAST'] . '">' . $row['LAST'] . '</td>
                
             </tr>';
            
            
            
            echo '</table>';
            echo '<table width="100%">';
            echo '<tr>
              <tr>
                <td> <input type="checkbox" name="btnCheckAll" id="btnCheckAll" >Select All</td>
                </tr>
                <tr>
                <th width="10%">Size</th>
                <th width="20%"  style="padding-left:10px;">Order Quantity</th>
                <th width="20%" style="padding-left:10px;">Budget</th>
                <th width="20%" style="padding-left:10px;">Required</th>
                
             </tr>';
        }
        
        
        echo '<tr>
        
        
                <td> <input type="checkbox" name="chk_box[]" class="qtychk" value="' . $x . '"><input type="hidden" name="size_' . $x . '" class="size" value="' . $row['SHOE_SIZE'] . '">' . $row['SHOE_SIZE'] . '</td>
                <td style="padding-left:10px;"><input type="text" class="form-control ordqty" name="orderqty_' . $x . '" value="' . $row['QUANTITY'] . '"></td>
                <td style="padding-left:10px;"><input type="hidden" class="form-control h_bdgqty" name="budgetqty_' . $x . '" value="' . round($row['QTY_PER_ASSEMBLY'], 3) . '"><input type="text" class="form-control bdgqty" name="budgetqty_' . $x . '" value="' . round($row['QTY_PER_ASSEMBLY'], 3) . '"></td>
                
                <td style="padding-left:10px;"><input type="text" class="form-control requiredqty" name="requiredqty_' . $x . '" value=" ' . round($row['TOTAL_QTY'], 3) . '"></td>
             </tr>';
        
        
    }
    echo '<tr><td></td><td></td><td>Total Required Quantity</td>
                <td><input type="text" class="form-control" name="totalrequiredqty" id="totalrequiredqty"></td>
             </tr>';
    echo '<tr><td></td><td></td><td>Grand Total</td>
                <td><input type="text" class="form-control" name="grandtotal" id="grandtotal"></td>
             </tr>';
    echo '</table>';
    
    exit;
    odbc_close($conn_db);
    
}

//non budget jobcard query
//item list search
if (isset($_GET["token"]) && $_GET["token"] == 'JOB_CART_SHOP_ORDER_LIST') {
    
    
    $txtOrderno   = $_GET["txtOrderno"];
    $txtoperation = $_GET["txtoperation"];
    $txtMaterial  = $_GET["txtMaterial"];
    
    require "../admin/connOracle.php";
    
    $query = "select 
              so.ORDER_NO,
              ifsapp.INVENTORY_PART_API.Get_Description(sma.contract, sma.PART_NO)  MATERIAL,
              sma.PRINT_UNIT UOM,
              sma.QTY_PER_ASSEMBLY,
              so.PART_NO,
              (select INFO_DESCRIPTION from 
                  ifsapp.C_MANUF_INFO1
                  where info1=sma.INFO1
                  ) INFO_DES,
                      sma." . '"CF$_CUSTOMER_NAME"' . " CUSTOMER_NAME,
              sma." . '"CF$_LAST_NAME"' . " LAST    
              from 
              ifsapp.SHOP_ORD_cfv so,
              ifsapp.SHOP_MATERIAL_ALLOC_CFV sma
              where 
              so.order_no= sma.order_no
              and so.release_no=sma.release_no
              and so.sequence_no=sma.sequence_no
              and so.state<>'Cancelled'
              and sma.order_no like nvl('$txtOrderno','%')
              and sma.OP_NO like nvl('$txtoperation','%')
              $txtMaterial
              order by   ifsapp.INVENTORY_PART_API.Get_Description(sma.contract, sma.PART_NO) ";
                  
  // echo $query;
	
    $stid = odbc_exec($conn_ifs, $query);
  //  oci_execute($stid);
    
    echo '<table class="table table-bordered">';
    echo "<tr><td><input type='checkbox' id='btnCheckAll2'>Select All</td>";
    $g = 0;
    while ($row = odbc_fetch_array($stid)) {
        $g++;
        
        
        echo "<tr><td><input type='checkbox' class='chk' name='shop_chk[]' value='" . $g . "'></td>";
        $j = 0;
        
        echo "<td ><input type='hidden' class='field_0' name='ORDER_NO" . $g . "' value='" . $row['ORDER_NO'] . "'>" . $row['ORDER_NO'] . "</td>";
        echo "<td ><input type='hidden' class='field_1' name='material" . $g . "' value='" . $row['MATERIAL'] . "'>" . $row['MATERIAL'] . "</td>";
        echo "<td ><input type='hidden' name='uom" . $g . "' class='field_2' value='" . $row['UOM'] . "'>" . $row['UOM'] . "</td>";
        echo "<td ><input type='hidden' class='field_3' name='QTY_PER_ASSEMBLY" . $g . "' value='" . $row['QTY_PER_ASSEMBLY'] . "'>" . $row['QTY_PER_ASSEMBLY'] . "</td>";
        
        echo "<td ><input type='hidden' class='field_4' name='PART_NO" . $g . "' value='" . $row['PART_NO'] . "'>" . $row['PART_NO'] . "</td>";
        echo "<td ><input type='hidden' class='field_5' name='INFO_DES" . $g . "' value='" . $row['INFO_DES'] . "'>" . $row['INFO_DES'] . "</td>";
        echo "<td ><input type='hidden' class='field_6' name='CUSTOMER_NAME" . $g . "' value='" . $row['CUSTOMER_NAME'] . "'>" . $row['CUSTOMER_NAME'] . "</td>";
        echo "<td ><input type='hidden' class='field_7' name='LAST" . $g . "' value='" . $row['LAST'] . "'>" . $row['LAST'] . "</td>";
        
        
        
        
        echo "</tr>";
    }
    echo '</table>';
    exit;
    odbc_close($conn_ifs);
    
}


if (isset($_GET["token"]) && $_GET["token"] == 'SHOE_SIZE') {
    
    $txtOrderno = $_GET["orderno"];
    
    require "../admin/connOracle.php";
    $query = "select 
    SHOE_SIZE from 
    ifsapp.SHOP_ORD_SHOE_SIZE_DTL
    where order_no='$txtOrderno'";
    
    $stid = odbc_exec($conn_ifs, $query);
   // oci_execute($stid);
    $varSizeList = '<option value="0">0</option>';
    $g           = 0;
    while ($row = odbc_fetch_array($stid)) {
        $g++;
        $varSizeList .= '<option value="' . $row['SHOE_SIZE'] . '">' . $row['SHOE_SIZE'] . '</option>';
    }
    echo $varSizeList;
    
    odbc_close($conn_ifs);
    
    exit;
    
}
function jobcard_entry_form()
{
?>
<form id="jobcard_entry_form">
<div class="sidebar">
  <input type="hidden" name="token" value="jobcard_entry_form_submit">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     <li>
        <a id="jobcard_entry_form_submit">
          <i class="fa fa-save fa-2x"></i>
        </a>
      </li>
      <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>JOB CARD
          </h4>
        </div>
      </div>    
      
      <div class="container-fluid"> 

        <div class="row">
        
            <div class="col-md-3">
              <div class="widget">
                <div class="widget-title">
                </div>
                <div class="padded">
                <table>
                <tr>
                      <td>
                        Order No
                      </td>
                      <td>
                        <input type="text"  class="form-control" name="txtOrderno" id="txtOrderno" autofocus >
                      </td>
                    </tr>                 
                    <tr>
                      <td>
                        Middle Size
                      </td>
                      <td>
                      <select class="form-control" name="txtMiddleSize" id="txtMiddleSize">
                      <option value="0">0</option>
                      </select>
                       
                      </td>
                    </tr>
                      <tr>
                      <td>
                        Less Budget
                      </td>
                      <td>
                        <input type="number"   class="form-control" name="less" id="less" value="0" >
                      </td>
                    </tr>
                    
             
                   
                    <tr>

                    
                      <td>
                      <input type="checkbox" name="radio1" id="radio_101" value="101" class="opCheckbox" checked="checked">101 <br>
                      </td>
                  <td>
                  <input type="checkbox" name="radio" id="part02" value="01-%" class="itemCheckbox"  checked="checked"> 01<br>
                  </td>
                     
                     </tr>
                     
                       
                    <tr>
                    
                      <td>
                      <input type="checkbox" name="radio1" id="radio_102" class="opCheckbox" value="102" >102 <br>
                      </td>
                      <td>
                        <input type="checkbox" name="radio" id="part02" class="itemCheckbox" value="02-%" > 02<br>
                      
                      </td>
                     </tr>
                     
                       
                    <tr>
                     
                      <td>
                      <input type="checkbox" name="radio1" id="radio_103" class="opCheckbox" value="103">103 <br>
                      </td>
                      <td>
                        <input type="checkbox" name="radio" id="part03" class="itemCheckbox" value="03" > 03<br>
                      
                      </td>
                     </tr>
                     
                       
                    <tr>
                   
                      <td>
                      <input type="checkbox" name="radio1" id="radio_104" class="opCheckbox" value="104"  >104 <br>
                      </td>
                     <td>
                        <input type="checkbox" name="radio" id="part04" class="itemCheckbox" value="04" > 04<br>
                      
                      </td>
                     </tr>
                     
                       
                    <tr>
                    
                      <td>
                      <input type="checkbox" name="radio1" id="radio_105" class="opCheckbox" value="105"  >105 <br>
                      </td>
                      <td>
                        <input type="checkbox" name="radio" id="part05" class="itemCheckbox" value="05" > 05<br>
                      
                      </td>
                     </tr>
                     
                       
                    <tr>
                   
                      <td>
                      <input type="checkbox" name="radio1" id="radio_106" class="opCheckbox" value="106"  >106 <br>
                      </td>
                     <td>
                        <input type="checkbox" name="radio" id="part06" class="itemCheckbox" value="06" > 06<br>
                      
                      </td>
                     </tr>
                    
                      <tr>
                       
                      <td>
                      <input type="checkbox" name="radio1" id="radio_107" class="opCheckbox2" value="107">107 <br>
                     
                        
                      </td> <td>
                        <input type="checkbox" name="radio" id="part08" class="itemCheckbox" value="08" > 08<br>
                      
                      </td>
                    </tr>
                    <tr>
                   
                    <td><input type="checkbox" name="radio1" id="radio_108" class="opCheckbox" value="108">108 <br>
                    </td>
                    </tr>
                       
                 <tr>
                    <td>
                     <input type="hidden" id="txtbox_checkBoxOP" name="txtbox_checkBoxOP" value="">
                     <input type="hidden" id="txtbox_checkBoxOP2" name="txtbox_checkBoxOP2" value="">
                    </td>
                    </tr>
                    <tr>
                    <td>&nbsp</td>
                    </tr>
                 <tr>
				 <td> <button type="button" class="btn pull-right" id="query_button_delete">Delete</button>
                 </td>
                 <td> <button type="button" class="btn pull-right" id="query_button_rpt">Report</button>
                 </td>
                 <td> <button type="button" class="btn pull-right" id="query_button">Query</button>
                 </td>
                 </tr>
                    </table> 
                 <br/>
                </div>
            </div>
            </div>

            <div class="col-md-8">
              <div class="widget">
            
                <div class="padded">
                <div class="detailing" id="detailing">
                </div>
                <div class="detailing" id="JOB_CART_SHOP_ORDER_LIST">
                </div>
                </div>
                </div>
            </div>
        </div> 
        </div>
                  
                 </div>
            </div>
            
        </div>
               
     
         
       
          <script>
          $("document").ready(function(){
              
              $("body").on("blur","#txtOrderno",function(){
                 var orderno=$.trim($(this).val());
                    $.ajax({
                        url:"include/function_jobcard.php",
                        data:{"token":"SHOE_SIZE","orderno":orderno},
                        beforeSend:function(){
                            $("#txtMiddleSize").html('<option value="0">0</option>');
                        },
                        success:function(result){
                            $("#txtMiddleSize").html(result);
                        }
                    })
              });
              
                    $("body").on("click","#btnCheckAll",function(){
                      
                        $('.qtychk').prop('checked', this.checked);
                        required_cal();
                      })
              
                 $("body").on("click","#btnCheckAll2",function(){
                      
                        $('.chk').prop('checked', this.checked);
                      })
              
              
              
              $("body").on("click","#jobcard_entry_form_submit",function(){
                  
                  if(parseFloat($("#grandtotal").val())<1)
                  {
                      alert("Sorry!! Required Quantity can be zero.");
                      return false;
                  } 
                  else if(($("#grandtotal").val())==""){
                      alert("Sorry!! Required Quantity can be null.");
                      return false;
                  }
                   else if($("#txtOrderno").val()==""){
                      alert("Sorry!! Enter order no.");
                      return false;
                  }
                  
                  else{
                      job_card_save();
                  }
                  
              })
              //save jobcard
              function job_card_save(){
                  
                  var form_data= $("#jobcard_entry_form");
                  console.log(form_data.serialize());
                  $.ajax({
                      url:"include/function_jobcard.php",
                      type:"POST",
                      data: form_data.serialize(),
                      beforeSend:function(){
                          $("#show_error_message").html("data pathaichi..");
                      },
                      success:function(data){
                         
                          $("#show_error_message").html(data);
                          
                          alert(data);
                          //get_size_wise_info();
                          
                      },
                      complete:function(){
                          //budget_calculation();
                          get_order_balance_info();
                      },
                      error:function(e){
                          console.log(e);
                      }
                      
                  })
              }
              
            $("#txtMiddleSize").on("change",function(){
                 
                    //alert("click hoice");
                    budget_calculation();
              })
              
              
            $("#part03").on("click",function(){
                 
                    $( "#txtMiddleSize" ).prop( "disabled", true );
                     
                    $( "#less" ).prop( "disabled", true );
              })
			  
			    $("#part04").on("click",function(){
                 
                    $( "#txtMiddleSize" ).prop( "disabled", true );
                     
                    $( "#less" ).prop( "disabled", true );
              })
			  
			    $("#part05").on("click",function(){
                 
                    $( "#txtMiddleSize" ).prop( "disabled", true );
                     
                    $( "#less" ).prop( "disabled", true );
              })
			  
			    $("#part06").on("click",function(){
                 
                    $( "#txtMiddleSize" ).prop( "disabled", true );
                     
                    $( "#less" ).prop( "disabled", true );
              })
			  
			    $("#part08").on("click",function(){
                 
                    $( "#txtMiddleSize" ).prop( "disabled", true );
                     
                    $( "#less" ).prop( "disabled", true );
              })
              
                $("#part02").on("click",function(){
                 $( "#txtMiddleSize" ).prop( "disabled", false );
                     
                    $( "#less" ).prop( "disabled", false );
              })
              
              
              
              //first button click
              
              $("#query_button").on("click",function(){
                  
                get_order_balance_info();
                                    

              })
              
			  //delete button
                $("#query_button_delete").on("click",function(){
					
					if (confirm('Are you sure you want to delete?')) {
						
						 delete_jobcard();
					} else {
						
						// Do nothing!
				}
				})
					
			//delete function
			function delete_jobcard()
			{
	
				var txtOrderno= $.trim($("#txtOrderno").val());
				
				var checkedVals = $('.opCheckbox:checkbox:checked').map(function() {
                                                    return this.value;
                                                        }).get();
                                          checkBoxOP=checkedVals.join(",");
										  
										  
				var checkedVals2 = $('.opCheckbox2:checkbox:checked').map(function() {
                                                    return this.value;
                                                        }).get();
                                          checkBoxOP2=checkedVals2.join(",");
										  
										  
            
              if (txtOrderno=="")
              {
                  alert("Enter order no");
                  return;
              }
			  
			  if(checkBoxOP=="108")
			  {
				  $.ajax({
                            
                                         //delete jobcard with order and op
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_DELETE","txtOrderno":txtOrderno, 
                                            "txtoperation":checkBoxOP,"txtMaterial":1},
                                            success:function(data){
											alert("Data Delete Successfully");	
											get_order_balance_info();
                                            }
                                        })
                    return; 
				  
			  }
			  
			  if(checkBoxOP!="")
			  {
				 
				  $.ajax({
                            
                                         //delete jobcard with order and op
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_DELETE","txtOrderno":txtOrderno, 
                                            "txtoperation":checkBoxOP,"txtMaterial":1},
                                            success:function(data){
											alert("Data Delete Successfully");	
											get_order_balance_info();
                                            }
                                        })
                    return; 
				  
			  }
			  
			 
			  
              else if(checkBoxOP2=="107")
              {
				  
				  // alert(checkBoxOP2+txtOrderno);
				      $.ajax({
                            
                                         //delete jobcard with order and op
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_DELETE","txtOrderno":txtOrderno, 
                                            "txtoperation":checkBoxOP2,"txtMaterial":'0'},
                                            success:function(data){
											alert("Data Delete Successfully");
											get_order_balance_info();
                                            }
                                        })
                    return;
                  
              }
			  else
			  {
				  alert("Select Operation no");
			  }

              }
			   
			  
			 
					
              
              
              //report show for job card start
                 $("#query_button_rpt").on("click",function(){
                  
                  var txtOrderno= $.trim($("#txtOrderno").val());
                  
                  var selValue = $('input[name=radio1]:checked').val(); 
                  var selValuePart = $('input[name=radio]:checked').val(); 
                  
            
                    if (txtOrderno=="")
                  {
                        alert("Please enter order no");
                        return;          
                  }
                  
                   if (txtOrderno!="" && selValue=="108" && selValuePart=="02-%" )
                  {
                   window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');       ;                         
                  }
				  else   if (txtOrderno!="" && selValue=="108" && selValuePart=="04" || selValuePart=="08"  || selValuePart=="03" || selValuePart=="05" || selValuePart=="06")
                  {
                   window.open('jobcard_item_pdf.php?order_no='+txtOrderno+'&op_no='+selValue, '_blank');      ;                         
                  }
                  else if (txtOrderno!="" && selValue=="107" )
                  {
                    window.open('jobcard_item_pdf.php?order_no='+txtOrderno+'&op_no='+selValue, '_blank');                         
                  }
				  
                  else
                  
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                        
                  }
                    
                  
                  
                  
                  /* else if (txtOrderno!="" && selValue=="101" && selValuePart=="02" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  
                        else if (txtOrderno!="" && selValue=="102" && selValuePart=="02" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  
                        else if (txtOrderno!="" && selValue=="103" && selValuePart=="02" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  
                        else if (txtOrderno!="" && selValue=="104" && selValuePart=="02" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  
                        else if (txtOrderno!="" && selValue=="105" && selValuePart=="02" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  
                        else if (txtOrderno!="" && selValue=="106" && selValuePart=="02" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                   else if (txtOrderno!="" && selValue=="101" && selValuePart=="03" )
                  {
                    alert("Invalid report choice");                     
                    return;
                  }
                  
                  else if (txtOrderno!="" && selValue=="108" && selValuePart=="03" )
                  {
                    window.open('jobcard_item_pdf.php?order_no='+txtOrderno+'&op_no='+selValue, '_blank');                         
                  }
                  
                   else if (txtOrderno!="" && selValue=="107" && selValuePart=="03" )
                  {
                    window.open('jobcard_item_pdf.php?order_no='+txtOrderno+'&op_no='+selValue, '_blank');                  
                  }
                  
                   else if (txtOrderno!="" && selValue=="108" )
                  {
                    window.open('jobcard_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  
                   else if (txtOrderno!="" && selValue=="107" && selValuePart=="03" )
                  {
                    window.open('jobcard_item_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                   else if (txtOrderno!="" && selValue=="107" && selValuePart=="02" )
                  {
                    alert("Invalid report choice");                     
                    return;                   
                  }
                    else if (txtOrderno!="" && selValue=="108" && selValuePart=="03" )
                  {
                    window.open('jobcard_item_pdf.php?order_no='+txtOrderno, '_blank');                      
                  }
                  else
                  {
                      alert("Invalid report choice");                     
                    return;  
                  } */
                  

              })
              
              //report show for job card end
              
              $("body").on("click","#shoprdermaterialchk",function(){
                 
                  get_size_wise_info();
              })
              
                function get_order_balance_info(){
                //query_button click event 
                
                
                //start checkboxop
                //operation check box
                var checkBoxOP="";
                var checkBoxItem="";
				
             /*    var inputElements = document.getElementsByClassName('opCheckbox');
                for(var i=0; inputElements[i]; ++i){
                if(inputElements[i].checked){
                checkBoxOP =inputElements[i].value+','+ checkBoxOP;}}
                var string=checkBoxOP;
                checkBoxOP=string.substring(checkBoxOP, string.length-1);  */
				
				var checkedVals = $('.opCheckbox:checkbox:checked').map(function() {
                                                    return this.value;
                                                        }).get();
                                          checkBoxOP=checkedVals.join(",");
										  
										  
                
                var textcontrol = document.getElementById("txtbox_checkBoxOP");
                textcontrol.value = checkBoxOP;
                console.log("txtbox_checkBoxOP="+txtbox_checkBoxOP.value);
                //end  checkboxop
                
                    
                
                //start checkboxop option 2
                //operation check box
                var checkBoxOP2="";
                var inputElements2 = document.getElementsByClassName('opCheckbox2');
                for(var i=0; inputElements2[i]; ++i){
                if(inputElements2[i].checked){
                checkBoxOP2 =inputElements2[i].value+','+ checkBoxOP2;}}
                var string=checkBoxOP2;
                checkBoxOP2=string.substring(checkBoxOP2, string.length-1); 
				
				
                var textcontrol2 = document.getElementById("txtbox_checkBoxOP2");
                textcontrol2.value = checkBoxOP2;
                console.log(checkBoxOP2);
                //end  checkboxop option 2
                


                //material check box
                var checkBoxItem = ""; 
                var inputElements = document.getElementsByClassName('itemCheckbox');
                for(var i=0; inputElements[i]; ++i){
                if(inputElements[i].checked){
                checkBoxItem =inputElements[i].value+','+ checkBoxItem;
                
                    }
                }
                var string=checkBoxItem;
                checkBoxItem=string.substring(checkBoxItem, string.length-1); 
                console.log(checkBoxItem);
                //alert(checkBoxItem);
			
				// Amar Moto
				var item_string="";
				$(".itemCheckbox").each(function(){
					if($(this).is(':checked')){
						var val=$(this).val();
						item_string+=" sma.PART_NO LIKE '"+val+"-%' OR";
					}
				})
				item_string=item_string.substring(0,item_string.length - 2);
				item_string=" AND ("+item_string+')';
				// End Amar Moto

                  
               // var txtOrderno1=$trim($("#txtOrderno").val());
                var txtOrderno1=$("#txtOrderno").val();
                
                var txtOrderno=$.trim(txtOrderno1);

                //var txtMaterial="%";
                var txtMaterial=checkBoxItem;
                
                var txtMiddleSize=$("#txtMiddleSize").val();
                var txtLessBudget=$("#txtLessBudget").val();
                
            
                var part02=$("#part02").val();
                var part03=$("#part03").val();
                //var txtoperation="101";    
                var txtoperation;
                
                if (txtOrderno =="")
                {
                    alert("Please Enter Order No");
                    return;
                    
                }
                
                 if (checkBoxItem =="")
                {
                    alert("Please select material");
                    return;
                    
                }
                
                 if ((checkBoxOP =="") && (checkBoxOP2==""))
                {
                    alert("Please select operation");
                    return;
                    
                }
                
                
                
                 if ((checkBoxOP !="") && (checkBoxItem=="02-%,01-%"))
                {
                    alert("01 and 02 material can not be merged.");
                    return;
                    
                }
                
                if ((checkBoxOP2 !="") && (checkBoxItem=="01-%") )
                {
                    alert("Invalid selection. 01 material only for budget wise jobcard");
                    return;
                    
                }
                
                if ((checkBoxOP2 !="") && (checkBoxItem=="02-%"))
                {
                    alert("Invalid selection. 02 material only for budget wise jobcard");
                    return;
                    
                }
                
                if ((checkBoxOP2 !="") && (checkBoxItem=="02-%,01-%"))
                {
                    alert("Invalid selection. 01 and 02 material only for budget wise jobcard");
                    return;
                    
                }
                
				
				
                if ((checkBoxOP !=null ) && checkBoxItem=='01-%')
                {
                    
                console.log('op:='+checkBoxOP+'  item: ='+checkBoxItem);

                $.ajax({
                            
                                         //dynamic operation nu and material item value pass. 
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, 
                                            "txtoperation":checkBoxOP,"txtMaterial":checkBoxItem},
                                            success:function(data){
                                              alert("1540");
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    //alert("click hoice");
                    return;
                }
                
                if ((checkBoxOP !=null ) && (checkBoxItem !=null) && checkBoxItem=='02-%')
                {
                    
                console.log('op:='+checkBoxOP+'  item: ='+checkBoxItem);

                $.ajax({
                            
                                         //dynamic operation nu and material item value pass. 
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, 
                                            "txtoperation":checkBoxOP,"txtMaterial":checkBoxItem},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    //alert("click hoice");
                    return;
                }
				
				  if ((checkBoxOP =="108" ) && (checkBoxItem =="04"))
                {
                    
                console.log('op:='+checkBoxOP+'  item: ='+checkBoxItem);

                $.ajax({
                            
                                        //non budget jobcard
                                    url:"include/function_jobcard.php",
                                    data:{"token":"JOB_CART_SHOP_ORDER_LIST","txtOrderno": txtOrderno, "txtoperation":checkBoxOP,"txtMaterial":item_string},
                                    success:function(data){
                                        $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                        $("body #JOB_CART_SHOP_ORDER_LIST").append(data);
                                        $("#detailing").html("");
                                        
                                    }          
                        })
                    
                    return;
                }
				
                
                if ((checkBoxOP =="108" ) && (checkBoxItem =="03"))
                {
                    
                console.log('op:='+checkBoxOP+'  item: ='+checkBoxItem);

                $.ajax({
                            
                                        //non budget jobcard
                                    url:"include/function_jobcard.php",
                                    data:{"token":"JOB_CART_SHOP_ORDER_LIST","txtOrderno": txtOrderno, "txtoperation":checkBoxOP,"txtMaterial":item_string},
                                    success:function(data){
                                        $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                        $("body #JOB_CART_SHOP_ORDER_LIST").append(data);
                                        $("#detailing").html("");
                                        
                                    }          
                        })
                    
                    return;
                }
                
		
				
				//item list jobcard operation 107 and item select dynamically. 
                if ((checkBoxOP2 !=null ) && (checkBoxItem !=null) && (checkBoxItem!='02-%') && (checkBoxItem!='01-%'))
                {
                    //alert("click hoice");
                
                    //console.log('op:='+checkBoxOP2+'  item: ='+checkBoxItem);
					//alert('op:='+checkBoxOP2+'  item: ='+checkBoxItem);
                    
					//alert(item_string);
                    
                
                        $.ajax({
                                    //non budget jobcard
                                    url:"include/function_jobcard.php",
                                    data:{"token":"JOB_CART_SHOP_ORDER_LIST","txtOrderno": txtOrderno, "txtoperation":checkBoxOP2,"txtMaterial":item_string},
								     
                                    success:function(data){
                                        $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                        $("body #JOB_CART_SHOP_ORDER_LIST").append(data);
                                        $("#detailing").html("");
                                        
                                    }                    
                                
                                        })
                    
                    return;
                    
                }
                else
                {
                    
                    alert("Select operation");
                }
                
                

               /*  if (($("#radio_107").is(':checked')) && ($("#part03").is(":checked"))  )
                {
                    txtoperation="107";
                    $.ajax({
                                    url:"include/function_jobcard.php",
                                    data:{"token":"JOB_CART_SHOP_ORDER_LIST","txtOrderno": txtOrderno, "txtoperation":"107","txtMaterial":" and (sma.PART_NO like '03-%'  OR  sma.PART_NO like '04-%' OR  sma.PART_NO like '05-%' OR  sma.PART_NO like '06-%' OR  sma.PART_NO like '08-%')"},
                                    success:function(data){
                                        $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                        $("body #JOB_CART_SHOP_ORDER_LIST").append(data);
                                        $("#detailing").html("");
                                    }                    
                                })
                    
                }

                
        
                 else if (($("#radio_108").is(':checked')) && (  $("#part02").is(':checked') ))
                     
                {
                    txtoperation="108";
                
                        $.ajax({
                                         //synthtic
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, 
                                            "txtoperation":"108","txtMaterial":"02-%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                    
                }
                
                //material 04 
                else if (($("#radio_108").is(':checked')) && (  $("#part04").is(':checked') ))
                     
                {
                    txtoperation="108";
                
                        $.ajax({
                                         //synthtic
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, 
                                            "txtoperation":"108","txtMaterial":"04-%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                    
                }
                
                //material 05 
                else if (($("#radio_108").is(':checked')) && (  $("#part05").is(':checked') ))
                     
                {
                    txtoperation="108";
                
                        $.ajax({
                                         //synthtic
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, 
                                            "txtoperation":"108","txtMaterial":"05-%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                    
                }
                
                 else if (($("#radio_108").is(':checked')) && (  $("#part03").is(':checked') ))
                     
                {
                    txtoperation="108";
            
                    $.ajax({
                                    url:"include/function_jobcard.php",
                                    data:{"token":"JOB_CART_SHOP_ORDER_LIST","txtOrderno": txtOrderno, "txtoperation":"108","txtMaterial":"%"},
                                    success:function(data){
                                        $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                        $("body #JOB_CART_SHOP_ORDER_LIST").append(data);
                                        $("#detailing").html("");
                                        
                                    }                    
                                })
                    
                    
                }
                

                else if ($("#radio_101_106").is(':checked') )
                {
                    txtoperation="101";
                        $.ajax({
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":"101","txtMaterial":"%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                }
                
                     else if ($("#radio_102").is(':checked') )
                {
                    txtoperation="101";
                        $.ajax({
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":"102","txtMaterial":"%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                }
                
                 else if ($("#radio_103").is(':checked') )
                {
                    txtoperation="101";
                        $.ajax({
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":"103","txtMaterial":"%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                }
                
                 else if ($("#radio_104").is(':checked') )
                {
                    txtoperation="101";
                        $.ajax({
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":"104","txtMaterial":"%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                }
                
                 else if ($("#radio_105").is(':checked') )
                {
                    txtoperation="101";
                        $.ajax({
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":"105","txtMaterial":"%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                }
                
                 else if ($("#radio_106").is(':checked') )
                {
                    txtoperation="101";
                        $.ajax({
                                            url:"include/function_jobcard.php",
                                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":"106","txtMaterial":"%"},
                                            success:function(data){
                                                $("#JOB_CART_SHOP_ORDER_LIST").html("");
                                                $("#detailing").html("");
                                                $("body #detailing").append(data);
                                                    budget_calculation();
                                            }
                                        })
                    
                }
                
                //select operation
                else
                {
                     alert("Please select operation number");
                     return;
                } */
                                        
                                        return false; 
                }
                                    
                              
              function get_size_wise_info(){
                
                  
                   var txtOrderno=$("#txtOrderno").val();
                  //var txtoperation=$("#txtoperation").val();
                  var txtoperation="107";

                  $(".chk").each(function(){
                      if ($(this).is(':checked')) {
                        var mate=$(this).closest("tr").find(".field_1").val();
                        
                        $.ajax({
                            url:"include/function_jobcard.php",
                            //data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":txtoperation,"txtMaterial":mate},
                            data:{"token":"JOB_CART_SHOP_ORDER_INFO","txtOrderno":txtOrderno, "txtoperation":txtoperation,"txtMaterial":"03-%"},
                            success:function(data){
                                $("#detailing").html("");
                                $("body #detailing").append(data);
                            }
                        })
                        
                        return false; 
                      }
                    });
              }
              
              
              $("body").on("click",".qtychk",function(){
                  requiredqty_calculation();
                 
              })
              
              function requiredqty_calculation(){
                  var total=0;
                    $(".qtychk").each(function(){
                         $(this).closest("tr").removeClass("alert alert-success");
                      if ($(this).is(':checked')) {
                        var reqty=$(this).closest("tr").find(".requiredqty").val();
                        total=round(total+ parseFloat(reqty),3);
                        $(this).closest("tr").addClass("alert alert-success");
                        
                      }
                    });
                    $("#totalrequiredqty").val(total);
                    //budget_calculation();
                    less_calculation();
                    
              }
              
              
              $("body").on("change",".ordqty",function(){
                  var ordqty=$(this).val();
                 // alert(ordqty);
                  var bdgqty=$(this).closest("tr").find(".bdgqty").val();
                  var totalrequiredqty=round(parseInt(ordqty)*parseFloat(bdgqty),2);
                 // alert(totalrequiredqty);
                  $(this).closest("tr").find(".requiredqty").val(totalrequiredqty);
                  requiredqty_calculation();
              })
              
              $("body").on("change","#less",function(){
                  budget_calculation();
                  less_calculation()
                   
              })
              
              function less_calculation(){
                  var less=parseFloat($("#less").val());
                  if(less>100){
                      alert("Sorry!! Value more then 100 is not allowed.");
                      $("#less").val(0);
                      less=0;
                  }
                  
                  var trqty=$("#totalrequiredqty").val();
                  //var lessval=round(parseFloat(trqty)-((parseFloat(less)/100)*parseFloat(trqty)),3);
				  var lessval=trqty;
                  
                  $("#grandtotal").val(lessval);
                  
              }
              
              $("body").on("click",".gender",function(){
                  budget_calculation();
              })
              
              //budget calculation for middle size
                    function budget_calculation(){

                    var midleSize=   $("#txtMiddleSize").val();
                    var lessPerc=    $("#less").val();
                    
                    console.log(lessPerc);
                     // alert(lessBudget);
                     var asize=[];
                        if(midleSize!=0){
                            
                            $(".size").each(function(){
                                 var size=parseFloat($(this).val());
                                    asize.push(size);
                            });
                            
                             asize.sort(function(a, b){return b - a});
                             
                             var middlesizeindex = asize.indexOf( parseFloat(midleSize))+1;
                             
                                 $(".size").each(function(){
                                 var size=parseFloat($(this).val());
                                
                                 var sizeindex = asize.indexOf(size)+1;
                                 var q=0;
                                
                                 q= middlesizeindex-parseFloat(sizeindex);
                                console.log("midleSize :"+middlesizeindex+"size: "+sizeindex+"diff:"+q); 
                                var budget=$(this).closest("tr").find(".h_bdgqty").val();  
                                
                                budget=parseFloat(budget);
                                if (lessPerc!=0 )
                                {
                                budget=budget-budget*lessPerc/100;    
                                }
                                
                                
                                budget=round(budget+(q*0.07),3);    
                                
                                console.log("size:"+size+" Diff:"+q+" BUdget:"+budget);
                                
                                $(this).closest("tr").find(".bdgqty").val(budget);
                                 
                            });
                             
                            
                        }
                        console.log(asize);
                                      
                required_cal();
              } 
              
              function required_cal(){
                   $(".ordqty").each(function(){
                        var ordqty=parseInt($(this).val());
                        var budget=$(this).closest("tr").find(".bdgqty").val();    
                        budget=round(parseFloat(budget)*ordqty,3);
                        $(this).closest("tr").find(".requiredqty").val(budget);
                    });
                    
                    requiredqty_calculation();  
              }
            
          })
          
            function round(value, decimals) {
            return Number(Math.round(value + 'e' + decimals) + 'e-' + decimals);
        }

          </script>                  

   </form>
          <?php
}


function generate_jobcard()
{
?>
   <div class="sidebar">
  <input type="hidden" name="token" value="jobcard_entry_form_submit">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
     <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>JOB CARD
          </h4>
        </div>
      </div>    
      
      <div class="container-fluid"> 
        <form method="POST" action="jobcard_pdf.php" target="_blank">
        <div class="row">
            <div class="col-md-4">
                <div class="widget">
                    <div class="widget-title">
                        CUTTING JOB CARD REPORT SEARCH FORM
                    </div>
                    <div class="padded">
                        <table>
                            <tr>
                            <th>ORDER NO</th><td><input type="text" class="form-control" name="order_no" REQUIRED></td>
                            </tr>
                            <tr>
                            <th>SEQ No</th><td><input type="text" class="form-control" name="seq_no"></td>
                            </tr>
                            <tr>
                            <th></th><td><button type="submit" class="btn">Generate</button</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </form>
      </div>
    </div>
</div>
     <?php
}
function generate_jobcard_Outsole()
{
?>
   <div class="sidebar">
  <input type="hidden" name="token" value="jobcard_entry_form_submit">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
     <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>OUTSOLE JOBCARD
          </h4>
        </div>
      </div>    
      
      <div class="container-fluid"> 
        <form method="POST" action="jobcard_pdf_outsole.php" target="_blank">
        <div class="row">
            <div class="col-md-4">
                <div class="widget">
                    <div class="widget-title">
                        OUTSOLE JOBCARD SEARCH FORM
                    </div>
                    <div class="padded">
                        <table>
                            <tr>
                            <th>ORDER NO</th><td><input type="text" class="form-control" name="order_no" REQUIRED></td>
                            </tr>
                            <tr>
                            <th></th><td><button type="submit" class="btn">Generate</button</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </form>
      </div>
    </div>
</div>
     <?php
}

function generate_jobcard_Outsole_size()
{
?>
   <div class="sidebar">
  <input type="hidden" name="token" value="jobcard_entry_form_submit">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
     <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>OUTSOLE SIZE JOBCARD
          </h4>
        </div>
      </div>    
      
      <div class="container-fluid"> 
        <form method="POST" action="jobcard_pdf_outsole_size.php" target="_blank">
        <div class="row">
            <div class="col-md-4">
                <div class="widget">
                    <div class="widget-title">
                        OUTSOLE SIZE JOBCARD SEARCH FORM
                    </div>
                    <div class="padded">
                        <table>
                            <tr>
                            <th>ORDER NO</th><td><input type="text" class="form-control" name="order_no" REQUIRED></td>
                            </tr>
                            
                            <tr>
                            <th></th><td><button type="submit" class="btn">Generate</button</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </form>
      </div>
    </div>
</div>
 <?php
}
function generate_jobcard_insole()
{
?>
   
   <div class="sidebar">
  <input type="hidden" name="token" value="jobcard_entry_form_submit">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
     <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>JOBCARD INSOLE
          </h4>
        </div>
      </div>    
      
      <div class="container-fluid"> 
        <form method="POST" action="jobcard_insole_pdf.php" target="_blank">
        <div class="row">
            <div class="col-md-4">
                <div class="widget">
                    <div class="widget-title">
                        Insole JOB CARD SEARCH FORM
                    </div>
                    <div class="padded">
                        <table>
                            <tr>
                            <th>ORDER NO</th><td><input type="text" class="form-control" name="order_no" REQUIRED></td>
						
                            </tr>
								 <tr>
								 <th>Component Part</th>
								 <td>
                      <input type="text" name="insole_material" class="form-control"  > <br>
                      </td>
							</tr>
                            <tr><th></th>
								 <td>
                      <input type="radio" name="radio_insole" id="radio_201_insole" value="201" class="opCheckbox_insole" checked="checked">201 <br>
                      </td>
							</tr>
							 <tr><th></th>
								 <td>
                      <input type="radio" name="radio_insole" id="radio_202_insole" value="202" class="opCheckbox_insole" >202<br>
                      </td>
							</tr>
							 <tr><th></th>
								 <td>
                      <input type="radio" name="radio_insole" id="radio_203_insole" value="203" class="opCheckbox_insole" >203 <br>
                      </td>
							</tr>
								 <tr><th></th>
								 <td>
                      <input type="radio" name="radio_insole" id="radio_204_insole" value="204" class="opCheckbox_insole" >204 <br>
                      </td>
							</tr>
							
						<tr>
						<th></th>
						<th>&nbsp</th>
						</tr>
                            <tr>
                            <th></th><td><button type="submit" class="btn">Generate</button</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </form>
      </div>
    </div>
</div>
     <?php
}

function generate_jobcard_cutting_balance()
{
?>
   
   <div class="sidebar">
  <input type="hidden" name="token" value="jobcard_entry_form_submit">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
     <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>Cutting Balance Sheet
          </h4>
        </div>
      </div>    
      
      <div class="container-fluid"> 
        <form method="POST" action="jobcard_cutting_pdf.php" target="_blank">
        <div class="row">
            <div class="col-md-4">
                <div class="widget">
                    <div class="widget-title">
                       Cutting Balance Sheet
                    </div>
                    <div class="padded">
                        <table>
                            <tr>
                            <th>ORDER NO</th><td><input type="text" class="form-control" name="order_no" REQUIRED></td>
						
                            </tr>
								
                           
								
						<tr>
						<th></th>
						<th>&nbsp</th>
						</tr>
                            <tr>
                            <th></th><td><button type="submit" class="btn">Generate</button</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </form>
      </div>
    </div>
</div>
     <?php
}