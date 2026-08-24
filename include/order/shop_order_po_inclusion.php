    
<?php 


    if(session_id() == '') {
    session_start();
    }

    if(isset($_POST["token_key"]) && $_POST["token_key"]=="shop_order_po_inclusion_upload"){

    $file = $_FILES ['upload_file'];
    echo shop_order_po_inclusion_upload($file);

    exit;
    }



  if(isset($_GET["token"]) && $_GET["token"]=="get_po_line_release_status"){
      include "../../admin/connection.php";
      include "../../include/function_common.php";

      $pono=$_GET["po_no"];
      $part_no=$_GET["part_no"];

     $sql="SELECT ORDER_NO PO_NO,LINE_NO,RELEASE_NO, PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR ORDER_QTY 
                ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,
                REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID, ifsapp.SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) 
                supplier_name, 
                 POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE FROM ifsapp.PURCHASE_ORDER_LINE_PART pol 
                 WHERE pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND ORDER_NO='" . $pono . "' AND PART_NO='".$part_no."'";

            $r=odbc_exec($conn_ifs, $sql);

            $result["STATUS"]="Data not found";
            
            $rows=best_odbc_num_rows($r);
            $result["NUM_ROWS"]=$rows;
            $result["LINE_NO"]="";
            $result["RELEASE_NO"]="";

            if($rows>0){
                $result["STATUS"]="Data Available";
                $result["LINE_NO"]=odbc_result($r, "LINE_NO");
                $result["RELEASE_NO"]=odbc_result($r, "RELEASE_NO");
            }

            echo json_encode($result);
            return json_encode($result);
                    
        exit;
      }



  if(isset($_GET["token"]) && $_GET["token"]=="get_so_status"){
      include "../../admin/connection.php";
      include "../../include/function_common.php";

      $shop_order_no=$_GET["so_no"];
      $material=$_GET["part_no"];

    
         $sql_ifs="SELECT ORDER_NO shop_order_no,
                IFSAPP.Shop_Ord_API.Get_Part_No(ORDER_NO,RELEASE_NO,SEQUENCE_NO)  apex_sales_part,
                PART_NO material,
                IFSAPP.INVENTORY_PART_API.Get_Description(CONTRACT,PART_NO) materialdesc,
                IFSAPP.INVENTORY_PART_API.Get_Unit_Meas(CONTRACT,PART_NO) uom,
                 SUM(QTY_REQUIRED) so_required_qty,"
                .'"CF$_ORDER_QTY"'.
                "    totalQty  FROM 
                ifsapp.SHOP_MATERIAL_ALLOC_cfv  sma 
                where contract='UNIT1'
                AND ORDER_NO='$shop_order_no'
                AND PART_NO='$material'
                GROUP BY 
                ORDER_NO,RELEASE_NO,SEQUENCE_NO,PART_NO,contract, ".'"CF$_ORDER_QTY"';
            $r=odbc_exec($conn_ifs, $sql_ifs);


            $result["STATUS"]="Data not found";
            
            $rows=best_odbc_num_rows($r);
            $result["NUM_ROWS"]=$rows;
            $result["LINE_NO"]="";
            $result["RELEASE_NO"]="";
            $result["so_required_qty"]="";

            if($rows>0){
                $result["STATUS"]="Data Available";
                $result["so_required_qty"]=odbc_result($r, "so_required_qty");
              //  $result["RELEASE_NO"]=odbc_result($r, "RELEASE_NO");
            }

            echo json_encode($result);
            return json_encode($result);
                    
        exit;
      }


  if(isset($_GET["token"]) && $_GET["token"]=="po_line_shop_order_no_info"){

        include "../../admin/connection.php";

         $PO_NO=$_GET["PO_NO"];
         $LINE_NO=$_GET["LINE_NO"];
         $RELEASE_NO=$_GET["RELEASE_NO"];
            
          $sql="
            SELECT po.PO_NO, po.LINE_NO, po.RELEASE_NO, po.PART_NO, s.shop_order_no, s.apex_sales_part, s.totalQty, b.material, b.materialdesc, b.uom, po.allocated_qty, po.allocation_qty, po.balance_qty,
                    isnull(sum(s.totalQty*b.quantity),0) so_required_qty
                     from 
                    tbl_shop_order_po_inclusion po
                    left outer join  
                    view_im_order_with_sample s on po.shop_order_no=s.shop_order_no
                    left outer join tbl_bom b on s.bom_no =b.bom_no and b.material=po.part_no

                WHERE po.PO_NO='$PO_NO' AND po.LINE_NO=$LINE_NO AND po.RELEASE_NO=$RELEASE_NO
                    group by po.PO_NO, po.LINE_NO, po.RELEASE_NO, po.PART_NO, s.shop_order_no, s.apex_sales_part, s.totalQty, b.material, b.materialdesc, b.uom, po.allocated_qty, po.allocation_qty, po.balance_qty";

        $r=odbc_exec($conn_db, $sql);
        $data=array();
        $result=array();
        while (odbc_fetch_row($r)) {
            $data["PO_NO"]=odbc_result($r, "PO_NO");
            $data["LINE_NO"]=odbc_result($r, "LINE_NO");
            $data["RELEASE_NO"]=odbc_result($r, "RELEASE_NO");
            $data["PART_NO"]=odbc_result($r, "PART_NO");
            $data["shop_order_no"]=odbc_result($r, "shop_order_no");
            $data["apex_sales_part"]=odbc_result($r, "apex_sales_part");
            $data["totalQty"]=odbc_result($r, "totalQty");
            $data["material"]=odbc_result($r, "PART_NO");
            $data["materialdesc"]=odbc_result($r, "materialdesc");
            $data["uom"]=odbc_result($r, "uom");
            $data["so_required_qty"]=round(odbc_result($r, "so_required_qty"),2);
            $data["allocated_qty"]=round(odbc_result($r, "allocated_qty"),2);
            $data["allocation_qty"]=round(odbc_result($r, "allocation_qty"),2);
            $data["balance_qty"]=round(odbc_result($r, "balance_qty"),2);
        $result[] = $data;
        }
        

        echo  json_encode($result);
        
        return json_encode($result);

        exit;

    }

    if(isset($_GET["token"]) && $_GET["token"]=="shop_order_no_info"){

        include "../../admin/connection.php";
        include "../function_common.php";

            $shop_order_no=trim($_GET["shop_order_no"]);
            $material=trim($_GET["material"]);

         $sql_ifs="SELECT ORDER_NO shop_order_no,
                IFSAPP.Shop_Ord_API.Get_Part_No(ORDER_NO,RELEASE_NO,SEQUENCE_NO)  apex_sales_part,
                PART_NO material,
                IFSAPP.INVENTORY_PART_API.Get_Description(CONTRACT,PART_NO) materialdesc,
                IFSAPP.INVENTORY_PART_API.Get_Unit_Meas(CONTRACT,PART_NO) uom,
                 SUM(QTY_REQUIRED) so_required_qty,"
                .'"CF$_ORDER_QTY"'.
                "    totalQty  FROM 
                ifsapp.SHOP_MATERIAL_ALLOC_cfv  sma 
                where contract='UNIT1'
                AND ORDER_NO='$shop_order_no'
                AND PART_NO='$material'
                GROUP BY 
                ORDER_NO,RELEASE_NO,SEQUENCE_NO,PART_NO,contract, ".'"CF$_ORDER_QTY"';
            $r=odbc_exec($conn_ifs, $sql_ifs);

            
        /*   $sql="
           SELECT sb.shop_order_no, sb.apex_sales_part, sb.totalQty, sb.material, sb.materialdesc, sb.uom, sb.so_required_qty, isnull(sum(spi.allocation_qty),0) allocated_qty from (
           select s.shop_order_no, s.apex_sales_part, s.totalQty, b.material, b.materialdesc, b.uom,
        isnull(sum(s.totalQty*b.quantity),0) so_required_qty
         from view_im_order_with_sample s
        left outer join tbl_bom b on s.bom_no =b.bom_no and b.material='$material'
        where shop_order_no='$shop_order_no' 
        group by s.shop_order_no, s.apex_sales_part, s.totalQty, b.material, b.materialdesc, b.uom) sb 
        LEFT OUTER JOIN tbl_shop_order_po_inclusion spi ON sb.shop_order_no=spi.shop_order_no
        group by sb.shop_order_no, sb.apex_sales_part, sb.totalQty, sb.material, sb.materialdesc, sb.uom, sb.so_required_qty 
        ";
        $rs=odbc_exec($conn_db, $sql);*/

        $allocated_qty=ReturnFieldValue("tbl_shop_order_po_inclusion"," shop_order_no='$shop_order_no' AND PART_NO='$material'", " isnull(sum(allocation_qty),0) allocated_qty");

        
        $data=array();
        $result=array();
        if(odbc_result($r, "shop_order_no")){
            $data["shop_order_no"]=odbc_result($r, "shop_order_no");
            $data["apex_sales_part"]=odbc_result($r, "apex_sales_part");
            $data["totalQty"]=odbc_result($r, "totalQty");
            $data["material"]=odbc_result($r, "material");
            $data["materialdesc"]=odbc_result($r, "materialdesc");
            $data["uom"]=odbc_result($r, "uom");
            $data["so_required_qty"]=round(odbc_result($r, "so_required_qty"),2);
        //    $data["allocated_qty"]=round(odbc_result($r, "allocated_qty"),2);
            $data["allocated_qty"]=round($allocated_qty,2);
            }
        $result[] = $data;
        

        echo  json_encode($result);
        
        return json_encode($result);

        exit;

    }


    if(isset($_POST["token"]) && $_POST["token"]=="po_line_wise_shop_order_remove"){

        include "../../admin/connection.php";
        
        $Return = odbc_autocommit ( $conn_db, FALSE );

            $PO_NO=$_POST["PO_NO"];
            $LINE_NO=$_POST["LINE_NO"];
            $RELEASE_NO=$_POST["RELEASE_NO"];
            $PART_NO=$_POST["PART_NO"];
            $shop_order_no=$_POST["shop_order_no"];


        $qry="DELETE FROM tbl_shop_order_po_inclusion WHERE PO_NO='$PO_NO' AND LINE_NO=$LINE_NO AND RELEASE_NO=$RELEASE_NO AND shop_order_no='$shop_order_no'";

        odbc_exec($conn_db, $qry);


        if (! odbc_error ()) {
            odbc_commit ( $conn_db );
            echo 1;
        } else {
            odbc_rollback ( $conn_db );
            echo 0;
        }
        odbc_close ( $conn_db );

        exit;

    }



    if(isset($_POST["token"]) && $_POST["token"]=="po_line_wise_shop_order_add"){

        include "../../admin/connection.php";
        
        $Return = odbc_autocommit ( $conn_db, FALSE );

            $PO_NO=$_POST["PO_NO"];
            $LINE_NO=$_POST["LINE_NO"];
            $RELEASE_NO=$_POST["RELEASE_NO"];
            $PART_NO=$_POST["PART_NO"];


        $qry="DELETE FROM tbl_shop_order_po_inclusion WHERE PO_NO='$PO_NO' AND LINE_NO=$LINE_NO AND RELEASE_NO=$RELEASE_NO";

        odbc_exec($conn_db, $qry);

        if(isset($_POST["shop_order_no"])){
            $user_id=$_SESSION["SESS_MEMBER_ID"];
            $date=date("Y-m-d");
           
            
            

            $values="";
            foreach ($_POST["shop_order_no"] as $key => $shop_order_no) {
                
                $required_qty=$_POST["required_qty"][$key];
                $allocated_qty=$_POST["allocated_qty"][$key];
                $allocation_qty=$_POST["allocation_qty"][$key];
                $balance_qty=$_POST["balance_qty"][$key];

                $values.="('$PO_NO',$LINE_NO,$RELEASE_NO,'$PART_NO','$shop_order_no',$required_qty,$allocated_qty,$allocation_qty,$balance_qty,'$user_id','$date'), ";
            }

            $values=rtrim($values,", ");

            $qry="INSERT INTO tbl_shop_order_po_inclusion (PO_NO,LINE_NO,RELEASE_NO,PART_NO,SHOP_ORDER_NO, REQUIRED_QTY, ALLOCATED_QTY, ALLOCATION_QTY, BALANCE_QTY, USER_ID, ENTRY_DATE) VALUES ".$values;

            odbc_exec($conn_db, $qry);
        }

        if (! odbc_error ()) {
            odbc_commit ( $conn_db );
            echo 1;
        } else {
            odbc_rollback ( $conn_db );
            echo 0;
        }
        odbc_close ( $conn_db );

        exit;

    }



function po_search(){
?>
    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>PO Search</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php">
                                    <input type="hidden" name="sql" value="po_search_submit">
                            
                                    
                                <div class="widget">
                                    <div class="widget-title">
                                        PO Line Search
                                    </div>
                                    <div class="padded">
                                        <span class="label">PO NO</span>
                                        <input type="text" name="po_no" class="form-control">

                                    </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Search</button>
                                </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
}

function po_search_submit(){
    
    include "admin/connection.php";

    $user_id=$_SESSION["SESS_MEMBER_ID"];
    $po_no=$_POST["po_no"];
    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    $condition="";

    ?>
    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>PO Search</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php">
                                    <input type="hidden" name="sql" value="po_search_submit">
                            
                                    
                                <div class="widget">
                                    <div class="widget-title">
                                        PO Line Search
                                    </div>
                                    <div class="padded">
                                        <span class="label">PO NO</span>
                                        <input type="text" name="po_no" class="form-control">

                                    </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Search</button>
                                </div>
                                </div>
                                
                            </form>
                        </div>
                   
                        <div class="col-md-9">
                                    
                                <div class="widget">
                                   
                                        
                                                
                                        <?php
                                        
                                        /*  $sql="SELECT ifs_shipment_info.* FROM (SELECT " .
                                            " PRN.ORDER_NO PO_NO, PRN.LINE_NO, PRN.RELEASE_NO, PRN.RECEIPT_NO, PRN.VENDOR_NO SUPPLIER_ID, PRN.INV_QTY_ARRIVED INVENTORY_RECEIVED_QTY ,PRN.UNIT_MEAS INVENTORY_UOM , PRN.SHIPMENT_ID, " .
                                            " PRN.ARRIVAL_DATE DATE_OF_RECEIVING, PRN.PART_NO, PRN.DESCRIPTION PART_DESC, PRN.BUY_UNIT_MEAS INVOICE_UOM, PRN.CONV_FACTOR, PRN.QTY_ARRIVED INVOICE_QTY, " .
                                            " SUPPLIER_API.GET_VENDOR_NAME@PROD(PURCHASE_ORDER_API.GET_VENDOR_NO@PROD(PRN.ORDER_NO)) SUPPLIER_NAME, " .
                                            ' CASE WHEN POL.C_REV_SHIP_DEL_DATE  IS NULL  THEN POL.CF$_SUP_DEL_DATE ELSE POL.C_REV_SHIP_DEL_DATE END SUPPLIER_DELIVER_DATE, PS.COMMERCIAL_INV_NO, PS.BL_DATE, ' .
                                            "  trunc(pol.FBUY_UNIT_PRICE/pol.CONV_FACTOR ,4) UNIT_PRICE , PURCHASE_ORDER_API.Get_Currency_Code@PROD(PRN.ORDER_NO) CURRENCY_CODE " .
                                            " FROM PURCHASE_RECEIPT_NEW@PROD PRN, PURINV_SHIPMENTS@PROD PS, PURCHASE_ORDER_LINE_PART_CFV@PROD POL WHERE PRN.CONTRACT='UNIT1'  " .
                                          //  " AND UPPER(PRN.OBJSTATE)=upper('To be Received' ) " .
                                          //  " AND UPPER(PRN.OBJSTATE)=upper('Received' ) " .
                                            " AND PRN.SHIPMENT_ID=PS.SHIPMENT_ID AND POL.ORDER_NO=PRN.ORDER_NO AND POL.LINE_NO=PRN.LINE_NO AND POL.RELEASE_NO=PRN.RELEASE_NO " .
                                            " AND PRN.CONTRACT=POL.CONTRACT AND PS.CONTRACT=PRN.CONTRACT " .
                                            " AND PRN.ORDER_NO='" . $po_no . "' " . $condition . ") ifs_shipment_info".
                                            " WHERE ifs_shipment_info.LINE_NO>0";
                                        */
                                            $sql="SELECT ORDER_NO PO_NO,LINE_NO,RELEASE_NO, PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR ORDER_QTY 
                                            ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,
                                            REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID,SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) 
                                            supplier_name ,
                                            (   select NVL(SUM(QTY_ONHAND),0) QTY_ONHAND
                                                from 
                                                ifsapp.INVENTORY_PART_IN_STOCK
                                                where contract='UNIT1' 
                                                AND part_no=pol.PART_NO
                                                AND LOT_BATCH_NO LIKE  pol.ORDER_NO ||'-'||pol.LINE_NO||'%'
                                                GROUP BY part_no
                                            ) inventroy_stock,
                                             POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE
                                            from PURCHASE_ORDER_LINE_PART pol where pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND ORDER_NO in('" . $pono . "')";

                                        $r=odbc_exec($conn_ifs, $sql);

                                        $rows="";
                                        $SUPPLIER_NAME="";

                                        while (odbc_fetch_row($r)) {
                                            
                                            $SUPPLIER_NAME=odbc_result($r, "SUPPLIER_NAME");
                                            $PO_NO=odbc_result($r, "PO_NO");
                                            $LINE_NO=odbc_result($r, "LINE_NO");
                                            $RELEASE_NO=odbc_result($r, "RELEASE_NO");

                                            $STATE=odbc_result($r, "STATE");

                                            $ORDER_QTY=odbc_result($r, "ORDER_QTY");

                                            $inventroy_stock=odbc_result($r, "inventroy_stock");
                                            
                                            if($STATE=="Arrived" || $STATE=="Closed" || $STATE=="Received"){
                                                $inventroy_stock=$inventroy_stock;
                                            }else{
                                                $inventroy_stock=$ORDER_QTY;
                                            } 
                                                

                                            $UNIT_MEAS=odbc_result($r, "UNIT_MEAS");
                                            $BUY_QTY_DUE=odbc_result($r, "BUY_QTY_DUE");

                                            $color="";
                                            if(SeekRecord("tbl_shop_order_po_inclusion","PO_NO='$PO_NO' AND LINE_NO=$LINE_NO AND RELEASE_NO=$RELEASE_NO")==true){
                                                $color=' class="alert alert-success"';
                                            }
                                            
                                            $rows.= '<tr '.$color.'>
                                                    <td>'.odbc_result($r, "PO_NO").'</td>
                                                    <td>
                                                    '.odbc_result($r, "LINE_NO").'</td>
                                                    <td>'.odbc_result($r, "RELEASE_NO").'
                                                    </td>
                                                    <td>'.odbc_result($r, "PART_NO").'</td>
                                                    <td>'.odbc_result($r, "PART_DESC").'</td>
                                                    <td>'.odbc_result($r, "UNIT_MEAS").'</td>
                                                    <td>'.$ORDER_QTY.'</td>
                                                    <td>'.$inventroy_stock.'</td>
                                                    <td>
                                                    
                                                        <input type="hidden"  class="PO_ORD_QTY" value="'.$ORDER_QTY.'">
                                                        <input type="hidden"  class="INV_QTY" value="'.$inventroy_stock.'">

                                                        <input type="hidden"  class="PO_NO" value="'.odbc_result($r, "PO_NO").'">
                                                        <input type="hidden"  class="LINE_NO" value="'.odbc_result($r, "LINE_NO").'">
                                                        <input type="hidden"  class="RELEASE_NO" value="'.odbc_result($r, "RELEASE_NO").'">
                                                        <input type="hidden" name="PART_NO" class="PART_NO" value="'.odbc_result($r, "PART_NO").'">
                                                        <input type="hidden" name="PART_DESC" class="PART_DESC" value="'.odbc_result($r, "PART_DESC").'">
                                                        <button type="button" class="ass_shop_order">Shop Order</button>
                                                    
                                                    </td>


                                                    </tr>';
                                        }

                                       // odbc_result_all($r,'class="table table-bordered-table-condensed"');


                                    

                                        ?>
                                    <div class="widget-title">
                                    <h4>SUPPLIER :  <?php     echo $SUPPLIER_NAME; ?></h4>
                                    </div>
                                    <div class="padded">

                                            <table class="table table-bordered table-datatable" id="datatable-4">
                                            <thead>
                                                <tr>
                                                    <th>PO NO</th>
                                                    <th>LINE NO</th>
                                                    <th>RELEASE NO</th>
                                                    <th>PART NO</th>
                                                    <th>PART DESCRIPTION</th>
                                                    <th>PART UOM</th>
                                                    <th>ORDER QTY</th>
                                                    <th>STOCK QTY</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php echo $rows; ?>
                                            </tbody>
                                        </table>

                                    </div>
                               
                                </div>
                                
                        </div>
                    </div>
                </div>
            </div>
            <div style="display: none;" id="po_so_dialog">
                <!-- dialog start -->
            
        <div class="row-fluid">

            <div class="col-sm-12" style=" vertical-align: middle;">

                <div class="widget">
                    <form id="structure_search_form_submit">
                        <div id="check_loading" style="display: none;"><i class="fa fa-spinner fa-spin fa-2x"></i>Checking</div>

                        <input type="hidden" name="token" value="structure_search_form_submit">

                            <table class="table" id="shoporder">
                                            <thead>
                                                <tr>
                                                    <th>Shop Order No</th>
                                                    <th>Apex Sales Part</th>
                                                    <th>Shop Order Qty</th>
                                                    <th>Material</th>
                                                    <th>Required Qty</th>
                                                    <th>Allocated Qty</th>
                                                    <th>Allocation Qty</th>
                                                    <th>Balance Qty</th>
                                                    <th>UOM</th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th><input type="text" class="form-control" id="so_for_po"></th>
                                                    <th><input type="text" class="form-control" id="sales_part" disabled="disabled"></th>
                                                    <th><input type="text" class="form-control input-small" id="totalQty"  disabled="disabled"></th>
                                                    <th><input type="text" class="form-control" id="part_material"  disabled="disabled"></th>
                                                    <th><input type="text" class="form-control input-small " id="required_qty"  disabled="disabled"></th>
                                                    <th><input type="text" class="form-control input-small" id="allocated_qty" value="0"  disabled="disabled"></th>
                                                    <th><input type="text" class="form-control input-small" id="allocation_qty"  value="0" ></th>
                                                    <th><input type="text" class="form-control input-small" id="balance_qty"  value="0" disabled="disabled"></th>
                                                    <th><input type="text" class="form-control input-mini" id="uom"  disabled="disabled"></th>
                                                    <th><button type="button" class="btn btn-mini" id="add_btn"><i class="fa fa-plus"></i></button></th>
                                                </tr>
                                                
                                            </thead>
                                            <tbody>
                                            </tbody>
                                            <tfoot>
                                                <tr><th colspan="4"></th><th colspan="2"> Total Allocaiton </th><th id="ALLOCATION_SUM" style="text-align:  right;"></th><th colspan="3"></th></tr>
                                                <tr><th colspan="4"></th><th colspan="2"> PO Line Inv Quantity </th><th id="INV_QTY" style="text-align:  right;"></th><th colspan="3"></th></tr>
                                                <tr><th colspan="4"></th><th colspan="2"> PO Line Balance Quantity </th><th id="PO_BALANCE_QTY"  style="text-align:  right;"></th><th colspan="3"></th></tr>
                                            </tfoot>
                                        </table>


                    </form> 
                </div>

            </div>

        </div>
                <!-- dialog end-->
            </div>
        </div>
        <script>
            $("document").ready(function(){
                var material="";
                var PO_NO="";
                var LINE_NO="";
                var RELEASE_NO="";
                var RECEIPT_NO="";
                var PART_NO="";
                var PO_ORD_QTY=0;
                var ALLOCATION_SUM=0;
                var INV_QTY=0;


                
                $("body").on("click",".ass_shop_order",function(){

                    material=$(this).closest("tr").find(".PART_NO").val();
                    PART_NO=$(this).closest("tr").find(".PART_NO").val();
                    PO_NO=$(this).closest("tr").find(".PO_NO").val();
                    LINE_NO=$(this).closest("tr").find(".LINE_NO").val();
                    RELEASE_NO=$(this).closest("tr").find(".RELEASE_NO").val();
                    PART_DESC=$(this).closest("tr").find(".PART_DESC").val();
                    PO_ORD_QTY=$(this).closest("tr").find(".PO_ORD_QTY").val();
                    INV_QTY=$(this).closest("tr").find(".INV_QTY").val();


                    get_existing_data(PO_NO,LINE_NO,RELEASE_NO);


                    $("#po_so_dialog").dialog({
                        height: 500,
                        width:  "auto",
                        modal: true,
                        title: "Part :["+material+"] "+PART_DESC,
                        buttons:
                                {
                                    "Save": function () {

                                           var form_data=$("#shoporder :input").serialize();
                                           
                                            $.ajax({
                                                type:"POST",
                                                url:"include/order/shop_order_po_inclusion.php",
                                                data:form_data+"&token=po_line_wise_shop_order_add&PART_NO="+PART_NO+"&PO_NO="+PO_NO+"&LINE_NO="+LINE_NO+"&RELEASE_NO="+RELEASE_NO,
                                                success:function(data){
                                                   console.log(data);
                                                    alert("Save Successfully");

                                                    $("#po_so_dialog").dialog("close");
                                                   
                                                }
                                            })
                                        
                                        //

                                    }, Cancel: function () {

                                        $("#po_so_dialog").dialog("close");

                                    }
                                }
                    }); // dialog end
                }); // btn click end


            function get_existing_data(PO_NO,LINE_NO,RELEASE_NO){

               

                $.ajax({
                   url:"include/order/shop_order_po_inclusion.php",
                    data:{PO_NO:PO_NO, LINE_NO:LINE_NO, RELEASE_NO:RELEASE_NO,"token":"po_line_shop_order_no_info"},
                    beforeSend:function(){
                          $("#shoporder tbody").html("");// Remove existing Rows

                          $("#shoporder tbody").html('<tr><td class="text-center"><h2><i class="fa fa-spinner fa-spin"></i>Loading</h2></td></tr>');// Remove existing Rows


                    },
                    dataType:"JSON",
                    success:function(data){
                     
                            $("#shoporder tbody").html("");
                            $.each(data,function(key,i){
                                
                                var row='<tr>'
                                +'<td><input type="hidden" class="shop_or_no" name="shop_order_no[]" value="'+i.shop_order_no+'">'+i.shop_order_no
                                +'</td>'
                                +'<td><input type="hidden" class="form-control" name="apex_sales_part[]" value="'+i.apex_sales_part+'">'+i.apex_sales_part+'</td>'
                                +'<td><input type="hidden" class="form-control" name="totalQty[]" value="'+i.totalQty+'">'+i.totalQty+'</td>'
                                +'<td><input type="hidden" class="form-control" name="material[]" value="'+i.PART_NO+'">'+i.material+'</td>'
                                +'<td style="text-align:  right;"><input type="hidden" class="form-control" name="required_qty[]" value="'+i.so_required_qty+'">'+i.so_required_qty+'</td>'
                                +'<td style="text-align:  right;"><input type="hidden" class="form-control" name="allocated_qty[]" value="'+i.allocated_qty+'">'+i.allocated_qty+'</td>'
                                +'<td style="text-align:  right;"><input type="hidden" class="form-control allocation" name="allocation_qty[]" value="'+i.allocation_qty+'">'+i.allocation_qty+'</td>'
                                +'<td style="text-align:  right;"><input type="hidden" class="form-control" name="balance_qty[]" value="'+i.balance_qty+'">'+i.balance_qty+'</td>'
                                +'<td><input type="hidden" class="form-control" name="uom[]" value="'+i.uom+'">'+i.uom+'</td>'
                                +'<td><button type="button" class="btn btn-mini rmv"><i class="fa fa-times"></i></button></td>'
                                +'</tr>';

                                $("#shoporder tbody").append(row);


                            }) // end each loop

                       allocation_sum();
                    } // end success
                });// end ajax
            }

            function check_duplicate_shop_order(shop_order_no){

                $(".shop_or_no").each(function(i,j){
                    console.log($(this).val());
                    if($(this).val()==shop_order_no){
                         alert("Shop Order "+shop_order_no+" already exist. Please remove existing first.");
                        $("#so_for_po").val("").focus();
                         clear_field();
                    }
                });

            }

        $("body").on("blur","#so_for_po",function(){
            var shop_order=$(this).val();

            if(shop_order!=""){
                if($("#shoporder tbody").html()!=""){
                    check_duplicate_shop_order(shop_order);
                }

                $.ajax({
                    url:"include/order/shop_order_po_inclusion.php",
                    data:{token:"shop_order_no_info",shop_order_no:shop_order,material:material},
                    beforeSend:function(){
                       //  loading_show();
                       clear_field();
                       $("#check_loading").show();

                    },
                   dataType:"JSON",
                    success:function(result){
                        console.log(result);
                        var data=result[0];
                        $("#check_loading").hide();

                        if(data){

                           /* if(round((data.so_required_qty-data.allocated_qty),2)>0){

                                $("#sales_part").val(data.apex_sales_part);
                                $("#totalQty").val(data.totalQty);
                                $("#part_material").val(data.material);
                                $("#uom").val(data.uom);
                                $("#required_qty").val(data.so_required_qty);
                                $("#allocated_qty").val(data.allocated_qty);
                                $("#allocation_qty").val(round((data.so_required_qty-data.allocated_qty),2));
                                $("#balance_qty").val(0);    

                            }else if(data.material==null){

                                alert("Part "+PART_NO+" is not available in Shop Order "+shop_order);
                                $("#so_for_po").val("").focus();
                                 clear_field();
                            }
                            else{
                                alert("There is no balance qty for Shop Order "+shop_order);
                                $("#so_for_po").val("").focus();
                                 clear_field();
                            }*/

                             $("#sales_part").val(data.apex_sales_part);
                                $("#totalQty").val(data.totalQty);
                                $("#part_material").val(data.material);
                                $("#uom").val(data.uom);
                                $("#required_qty").val(data.so_required_qty);
                                $("#allocated_qty").val(data.allocated_qty);
                                $("#allocation_qty").val(round((data.so_required_qty-data.allocated_qty),2));
                                $("#balance_qty").val(0);    

                            

                        }

                       //  loading_hide(); 
                    }
                })
            }

            
        });


        $("body").on("change","#allocation_qty",function(){
           var so_required_qty= $("#required_qty").val();
           var allocated_qty= $("#allocated_qty").val();
           var allocation_qty= $("#allocation_qty").val();
            $("#balance_qty").val(round(so_required_qty-allocated_qty-allocation_qty,2));
        });


            $("body").on("click","#add_btn",function(){

                var shop_order      =$("#so_for_po").val();
                var apex_sales_part =$("#sales_part").val();
                var totalQty        =$("#totalQty").val();
                //var material        =$("#part_material").val();
                var uom             =$("#uom").val();
                var required_qty    =$("#required_qty").val();
                var allocation_qty  =$("#allocation_qty").val();
                var allocated_qty   =$("#allocated_qty").val();
                var balance_qty     =$("#balance_qty").val();



                if(shop_order==""){
                    alert("Please add Shop Order Properly");
                    return;
                }else{

                var row='<tr>'
                    +'<td><input type="hidden" class="shop_or_no" name="shop_order_no[]" value="'+shop_order+'">'+shop_order
                    +'<input type="hidden"  name="PO_NO[]" value="'+PO_NO+'">'
                    +'<input type="hidden"  name="LINE_NO[]" value="'+LINE_NO+'">'
                    +'<input type="hidden"  name="RELEASE_NO[]" value="'+RELEASE_NO+'">'
                    +'<input type="hidden"  name="PART_NO[]" value="'+PART_NO+'">'
                    +'</td>'
                    +'<td><input type="hidden" class="form-control" name="apex_sales_part[]" value="'+apex_sales_part+'">'+apex_sales_part+'</td>'
                    +'<td><input type="hidden" class="form-control" name="totalQty[]" value="'+totalQty+'">'+totalQty+'</td>'
                    +'<td><input type="hidden" class="form-control" name="material[]" value="'+PART_NO+'">'+PART_NO+'</td>'
                    +'<td style="text-align:right;"><input type="hidden" class="form-control" name="required_qty[]" value="'+round(required_qty,2)+'">'+round(required_qty,2)+'</td>'
                    +'<td style="text-align:right;"><input type="hidden" class="form-control" name="allocated_qty[]" value="'+round(allocated_qty,2)+'">'+round(allocated_qty,2)+'</td>'
                    +'<td style="text-align:right;"><input type="hidden" class="form-control allocation" name="allocation_qty[]" value="'+round(allocation_qty,2)+'">'+round(allocation_qty,2)+'</td>'
                    +'<td style="text-align:right;"><input type="hidden" class="form-control" name="balance_qty[]" value="'+round(balance_qty,2)+'">'+round(balance_qty,2)+'</td>'
                    +'<td><input type="hidden" class="form-control" name="uom[]" value="'+uom+'">'+uom+'</td>'
                    +'<td><button type="button" class="btn btn-mini rmv"><i class="fa fa-times"></i></button></td>'
                    +'</tr>';

                    $("#shoporder tbody").append(row);

                    clear_field();
                    $("#so_for_po").val("");

                    allocation_sum();
                }



        });

        $("body").on("click",".rmv",function(){
            var shop_order_no=$(this).closest("tr").find(".shop_or_no").val();
           
            var $this=$(this);
            if(confirm("Do you want to remove shop order "+shop_order_no)==true){
                $.ajax({
                        type:"POST",
                        url:"include/order/shop_order_po_inclusion.php",
                        data:"token=po_line_wise_shop_order_remove&PART_NO="+PART_NO+"&PO_NO="+PO_NO+"&LINE_NO="+LINE_NO+"&RELEASE_NO="+RELEASE_NO+"&shop_order_no="+shop_order_no,
                        success:function(data){
                            console.log(data);
                           $this.closest("tr").remove();

                           allocation_sum();
                        }
                    })   
            }
           
        })


        function allocation_sum(){
            ALLOCATION_SUM=0;
            $(".allocation").each(function(){
                ALLOCATION_SUM+=parseFloat($(this).val());
            });

            $("#ALLOCATION_SUM").html(round(ALLOCATION_SUM,2));
            $("#INV_QTY").html(round(INV_QTY,2));
            $("#PO_BALANCE_QTY").html(round(parseFloat(INV_QTY)-ALLOCATION_SUM,2));

        }

        function clear_field(){
            $("#sales_part").val("");
            $("#totalQty").val("0");
            $("#part_material").val("");
            $("#uom").val("");
            $("#required_qty").val("0");
            $("#allocated_qty").val("0");
            $("#allocation_qty").val("0");
            $("#balance_qty").val("0");
        }

    });

    function round(value, decimals) {
            return Number(Math.round(value + 'e' + decimals) + 'e-' + decimals);
        }

        </script>
<?php

}



function shop_order_po_visibility(){
    
    $user_id=$_SESSION["SESS_MEMBER_ID"];
    include "admin/connection.php";

    ?>


    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Shop Order Wise PO Search</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                    <input type="hidden" name="sql" value="shop_order_po_visibility_submit">
                            
                                    
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <span class="label">SHOP ORDER NO</span>
                                        <input type="text" name="shop_order_no" class="form-control" placeholder="1001-1-AW19,1001-2-AW19">


                                        <span class="label">PO NO</span>
                                        <input type="text" name="po_no" placeholder="A33794,A50956" class="form-control">

                                       
                                        <span class="label">DATE</span>
                                            <select name="date_field" class="input-small">
                                                <option value=""></option>
                                                <option value="cd_date">CD DATE</option>
                                                <option value="pd_date">PD DATE</option>
                                                <option value="rd_date">RD DATE</option>
                                            </select>
                                        
                                        <input type="text" name="date_from" class="form-control input-small datepicker"  placeholder="From">
                                        <input type="text" name="date_to" placeholder="To" class="form-control input-small datepicker">
                                        <span class="label">CUSTOMER</span>
                                        <SELECT name="cust_code" class="form-control">
                                            <option value="">All</option>
                                            <?php
                                             $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                        $rs = odbc_exec($conn_db, $sql);

                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $c_code = "";
                                        $c_name = "";

                                        while (odbc_fetch_row($rs)) {
                                            $sl = odbc_result($rs, "sl");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            
                                            $c_name.= '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_name;
                                        ?>
                                        </SELECT>



                                    </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Search</button>
                                </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php

}



function shop_order_po_visibility_submit(){

    
    $user_id=$_SESSION["SESS_MEMBER_ID"];
    include "admin/connection.php";

    ?>


    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Shop Order Wise PO Search</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                    <input type="hidden" name="sql" value="shop_order_po_visibility_submit">
                            
                                    
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <span class="label">SHOP ORDER NO</span>
                                        <input type="text" name="shop_order_no" class="form-control" placeholder="1001-1-AW19,1001-2-AW19">


                                        <span class="label">PO NO</span>
                                        <input type="text" name="po_no" placeholder="A33794,A50956" class="form-control">

                                       
                                        <span class="label">DATE</span>
                                            <select name="date_field" class="input-small">
                                                <option value=""></option>
                                                <option value="cd_date">CD DATE</option>
                                                <option value="pd_date">PD DATE</option>
                                                <option value="rd_date">RD DATE</option>
                                            </select>
                                        
                                        <input type="text" name="date_from" class="form-control input-small datepicker"  placeholder="From">
                                        <input type="text" name="date_to" placeholder="To" class="form-control input-small datepicker">
                                        <span class="label">CUSTOMER</span>
                                        <SELECT name="cust_code" class="form-control">
                                            <option value="">All</option>
                                            <?php
                                             $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                        $rs = odbc_exec($conn_db, $sql);

                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $c_code = "";
                                        $c_name = "";

                                        while (odbc_fetch_row($rs)) {
                                            $sl = odbc_result($rs, "sl");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            
                                            $c_name.= '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_name;
                                        ?>
                                        </SELECT>



                                    </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Search</button>
                                </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php

    $user_id=$_SESSION["SESS_MEMBER_ID"];
    $user=strtoupper($user_id);

    
    $condition="";

    $po_no=$_POST["po_no"];
    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    if($pono!="")
        $condition.=" AND si.PO_NO in('$pono')";


        $shop_order_no=$_POST["shop_order_no"];
        $soArray = explode(',', $shop_order_no);

        $shop_orders="";
        foreach ($soArray as $key => $value) {
            $shop_orders.=trim($value)."','";
        }

        $shop_orders=rtrim($shop_orders,"','");
        if($shop_orders!="")
            $condition.=" AND si.SHOP_ORDER_NO in('$shop_orders')";

        $date_field=$_POST["date_field"];
        $date_from=$_POST["date_from"];
        $date_to=$_POST["date_to"];

        if($date_field!="" && $date_from!='' && $date_to!=''){
            $condition.=" AND si.$date_field BETWEEN  TO_DATE('$date_from','yyyy-mm-dd') and  TO_DATE('$date_to','yyyy-mm-dd') ";
        }    
            
        

        $cust_code=$_POST["cust_code"];
        if($cust_code!=""){
            $cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name");
            $condition.=" AND upper(si.cust_name)=upper('$cust_name')";
        }    
            



        $query="SELECT * FROM SO_WISE_PO_VISIBILITY_IB si WHERE si.ID is not null $condition ";

        $file_name="Shop order with  PO status";


        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']=$file_name;
        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query;
        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";

        echo '<script> window.location.href="write_excel_conn.php";</script>';




}


function shop_order_po_visibility_submit_old0(){


    $user_id=$_SESSION["SESS_MEMBER_ID"];

    $user=strtoupper($user_id);
    
    $condition="";

    $po_no=$_POST["po_no"];


    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    if($pono!="")
        $condition.=" AND si.PO_NO in('$pono')";


    $shop_order_no=$_POST["shop_order_no"];
    $soArray = explode(',', $shop_order_no);

    $shop_orders="";
    foreach ($soArray as $key => $value) {
        $shop_orders.=trim($value)."','";
    }

    $shop_orders=rtrim($shop_orders,"','");
    if($shop_orders!="")
        $condition.=" AND si.SHOP_ORDER_NO in('$shop_orders')";

    $date_field=$_POST["date_field"];
    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    if($date_field!="" && $date_from!='' && $date_to!='')    
        $condition.=" AND o.$date_field BETWEEN  '$date_from' AND '$date_to' ";
    

    $cust_code=$_POST["cust_code"];
    if($cust_code!="")    
        $condition.=" AND o.cust_code='$cust_code'";

    include "admin/connection.php";

    $sql="SELECT 
             o.cust_code, o.cust_name, o.shop_order_no
            ,o.cd_date, o.pd_date, o.rd_date, o.totalQty
            ,si.po_no, si.line_no, si.release_no,si.part_no
            ,si.required_qty, si.allocated_qty
            ,si.allocation_qty
            balance_qty
             from
            tbl_shop_order_po_inclusion si
            left outer join  tbl_order o
            ON si.shop_order_no=o.shop_order_no
            where o.order_status=1 $condition";

    $r=odbc_exec($conn_db, $sql);

    $tbody="";

    $j=0;

    while (odbc_fetch_row($r)) {
        
        $po_no=odbc_result($r, "po_no");
        $line_no=odbc_result($r, "line_no");
        $part_no=odbc_result($r, "part_no");
        $release_no=odbc_result($r, "release_no");
        $cust_code=odbc_result($r, "cust_code");
        $cust_name=odbc_result($r, "cust_name");
        $shop_order_no=odbc_result($r, "shop_order_no");
        $cd_date=odbc_result($r, "cd_date");
        $pd_date=odbc_result($r, "pd_date");
        $rd_date=odbc_result($r, "rd_date");
        $totalQty=odbc_result($r, "totalQty");
        $shop_order_no=odbc_result($r, "shop_order_no");
        $required_qty=round(odbc_result($r, "required_qty"),2);
        $allocated_qty=round(odbc_result($r, "allocated_qty"),2);
     //   $allocation_qty=round(odbc_result($r, "allocation_qty"),2);
        $balance_qty=round(odbc_result($r, "balance_qty"),2);




        if($j==$c){
                $rows.=" SELECT 0,'$po_no','$line_no','$release_no','$part_no','$shop_order_no',$required_qty, $allocated_qty, $balance_qty, '$user' from dual ";
            } else{
                $rows.=" SELECT 0,'$po_no','$line_no','$release_no','$part_no','$shop_order_no',$required_qty, $allocated_qty, $balance_qty,'$user' from dual union all";
            }
      
       
   


    }



         $query="INSERT INTO OMS_shop_order_po_inclusion(SL,PO_NO,   LINE_NO,    RELEASE_NO,    PART_NO,    SHOP_ORDER_NO,required_qty,allocated_qty,balance_qty, USER_ID) "  .$rows;

        odbc_exec($conn_rpt_app, $query);


        

$qry_ifs=" SELECT po.ORDER_NO PO_NO,pol.PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY 
                ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID,SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) SUPPLIER_NAME ,
                (   select NVL(SUM(QTY_ONHAND),0) QTY_ONHAND
                    from     ifsapp.INVENTORY_PART_IN_STOCK
                    where contract='UNIT1' 
                    AND part_no=pol.PART_NO    AND LOT_BATCH_NO LIKE  pol.ORDER_NO ||'-'||pol.LINE_NO||'%'
                    GROUP BY part_no
                ) inventroy_stock,
                 POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE ,po.BALANCE_QTY, po.IN_FAC_DT_FOR_BALNS_QTY, po.IN_TRANSIT_QNTY, po.TENTATIVE_FACT_DLV_DATE
                from PURCHASE_ORDER_LINE_PART pol
                LEFT OUTER JOIN
                ifsapp.C_APEX_PO_VISIBILITY po ON po.ORDER_NO=pol.ORDER_NO  AND po.PART_NO=pol.PART_NO
                AND po.LINE_NO=pol.LINE_NO AND po.RELEASE_NO=pol.RELEASE_NO
                AND  po.ORDER_NO='$po_no' AND po.PART_NO='$part_no'
                
                where pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND pol.ORDER_NO='$po_no' AND pol.PART_NO='$part_no' AND pol.LINE_NO=$line_no AND pol.release_no=$release_no
                ";
            $rs=odbc_exec($conn_ifs, $qry_ifs);

            $SUPPLIER_NAME=odbc_result($rs, "SUPPLIER_NAME");
            $PO_QUANTITY=odbc_result($rs, "PO_QUANTITY");
            $BALANCE_QTY=odbc_result($rs, "BALANCE_QTY");
            $IN_FAC_DT_FOR_BALNS_QTY=odbc_result($rs, "IN_FAC_DT_FOR_BALNS_QTY");
            $TENTATIVE_FACT_DLV_DATE=odbc_result($rs, "TENTATIVE_FACT_DLV_DATE");
            $IN_TRANSIT_QNTY=odbc_result($rs, "IN_TRANSIT_QNTY");

            $SQL="SELECT  sum(issue_Qty) ISSUE_QTY ,   SO_STATUS, 
                    LISTAGG(CASE WHEN ROWNUM <=20000 THEN LOT_BATCH_NO ELSE NULL END,',') WITHIN GROUP (ORDER BY LOT_BATCH_NO) LOT_BATCH_NO  from 
                    (
                    select 
                      (CASE WHEN ITH.TRANSACTION_CODE='SOISS' THEN sum(ITH.QUANTITY) else 0  END  )
                    - (CASE WHEN ITH.TRANSACTION_CODE='UNISS' THEN sum(ITH.QUANTITY) else 0 END  ) issue_Qty,  ITH.PART_NO ,SO.STATE SO_STATUS,ITH.LOT_BATCH_NO
                     from INVENTORY_TRANSACTION_HIST2 ith ,SHOP_ORD so
                    where ITH.CONTRACT='UNIT1' and ITH.TRANSACTION_CODE in('SOISS','UNISS') and ITH.ORDER_NO='$shop_order_no'
                    and SO.ORDER_NO=ITH.ORDER_NO and ITH.PART_NO ='$part_no'
                    group by  ITH.PART_NO, ITH.TRANSACTION_CODE,SO.STATE,ITH.LOT_BATCH_NO
                    )  A group by PART_NO ,SO_STATUS";

            $rl=odbc_exec($conn_ifs, $SQL);


            $SO_STATUS=odbc_result($rl, "SO_STATUS");
            $ISSUE_QTY=odbc_result($rl, "ISSUE_QTY");
            $LOT_BATCH_NO=odbc_result($rl, "LOT_BATCH_NO");




                 $tbody.='<tr>
                        <td>'.$cust_name.'</td>
                        <td>'.$shop_order_no.'</td>
                        <td>'.$cd_date.'</td>
                        <td>'.$pd_date.'</td>
                        <td>'.$rd_date.'</td>
                        <td>'.$totalQty.'</td>
                        <td>'.$part_no.'</td>
                        
                        <td>'.$SUPPLIER_NAME.'</td>
                        <td>'.$po_no.'</td>
                        <td>'.$PO_QUANTITY.'</td>

                        <td>'.$required_qty.'</td>
                        <td>'.$allocated_qty.'</td>
                        <td>'.$balance_qty.'</td>
                        <td>'.$BALANCE_QTY.'</td>
                        <td>'.$IN_FAC_DT_FOR_BALNS_QTY.'</td>
                        <td>'.$IN_TRANSIT_QNTY.'</td>
                        <td>'.$TENTATIVE_FACT_DLV_DATE.'</td>
                        <td>'.$SO_STATUS.'</td>
                        <td>'.$ISSUE_QTY.'</td>
                        <td>'.$LOT_BATCH_NO.'</td>
                    </tr>';





    $table='<table class="table table-bordered table-condensed table-datatable" id="datatable-3"> ';
    $table.='<thead>
    <th>CUSTOMER </th>  <th>SHOP ORDER</th> <th>CD DATE</th>    <th>PD DATE</th>    <th>RD DATE</th>    <th>ORDER QTY</th>  <th>MATERIAL</th>   <th>SUPPLIER</th>   <th>PO NO</th>  <th>PO QTY</th> <th>REQUIRED QTY</th>    <th>ALLOCATED QTY</th> <th>SO BALANCE QTY</th>    <th>PO BALANCE QTY</th>    <th>IN FAC DT FOR BALNS QTY</th> <th>IN TRANSIT QNTY</th>   <th>TENTATIVE FACT DLV DATE</th> <th>SO_STATUS</th><th>ISSUE_QTY</th><th>LOT BATCH NO</th>
</thead>';

    $table.='<tbody>'.$tbody.'</tbody>';

    $table.='</table>';

?>
 <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Search Result</h4>
                </div>
                <div class="container">
                    <?php  echo $table; ?>
                </div>
            </div>
        </div>
<?php

   

}



function shop_order_po_visibility_submit_old(){


    $user_id=$_SESSION["SESS_MEMBER_ID"];
    
    $condition="";

    $po_no=$_POST["po_no"];


    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    if($pono!="")
        $condition.=" AND si.PO_NO in('$pono')";


    $shop_order_no=$_POST["shop_order_no"];
    $soArray = explode(',', $shop_order_no);

    $shop_orders="";
    foreach ($soArray as $key => $value) {
        $shop_orders.=trim($value)."','";
    }

    $shop_orders=rtrim($shop_orders,"','");
    if($shop_orders!="")
        $condition.=" AND si.SHOP_ORDER_NO in('$shop_orders')";

    $date_field=$_POST["date_field"];
    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    if($date_field!="" && $date_from!='' && $date_to!='')    
        $condition.=" AND o.$date_field BETWEEN  '$date_from' AND '$date_to' ";
    

    $cust_code=$_POST["cust_code"];
    if($cust_code!="")    
        $condition.=" AND o.cust_code='$cust_code'";

    include "admin/connection.php";

    $sql="SELECT 
             o.cust_code, o.cust_name, o.shop_order_no
            ,o.cd_date, o.pd_date, o.rd_date, o.totalQty
            ,si.po_no, si.line_no, si.release_no,si.part_no
            ,si.required_qty, si.allocated_qty
            ,si.allocation_qty
            balance_qty
             from
            tbl_shop_order_po_inclusion si
            left outer join  tbl_order o
            ON si.shop_order_no=o.shop_order_no
            where o.order_status=1 $condition";

    $r=odbc_exec($conn_db, $sql);

    $tbody="";

    while (odbc_fetch_row($r)) {
        
        $po_no=odbc_result($r, "po_no");
        $line_no=odbc_result($r, "line_no");
        $part_no=odbc_result($r, "part_no");
        $release_no=odbc_result($r, "release_no");
        $cust_code=odbc_result($r, "cust_code");
        $cust_name=odbc_result($r, "cust_name");
        $shop_order_no=odbc_result($r, "shop_order_no");
        $cd_date=odbc_result($r, "cd_date");
        $pd_date=odbc_result($r, "pd_date");
        $rd_date=odbc_result($r, "rd_date");
        $totalQty=odbc_result($r, "totalQty");
        $shop_order_no=odbc_result($r, "shop_order_no");
        $required_qty=round(odbc_result($r, "required_qty"),2);
        $allocated_qty=round(odbc_result($r, "allocated_qty"),2);
     //   $allocation_qty=round(odbc_result($r, "allocation_qty"),2);
        $balance_qty=round(odbc_result($r, "balance_qty"),2);
       

            $qry_ifs="SELECT 
                 SUPPLIER_NAME,   ORDER_NO,   PART_NO,
                   PART_DESCRIPTION,   PO_DATE,   EX_FACTORY_DATE_PER_PI,
                   REV_DELIVERY_DATE,   PURCH_UOM,   PO_QUANTITY,   BALANCE_QTY,
                   REV_SHP_MODE,   PRIMARY_SHIP_MODE,   IN_FAC_DT_FOR_BALNS_QTY,
                   INVOICE_NO,   IN_TRANSIT_QNTY,   ETD,   ETA_PORT,
                   TENTATIVE_FACT_DLV_DATE,   ACT_DEL_DATE_AT_FACT,   MOS_OF_IN_TRANSIT,
                 PI_Number , LC_NUMBER , LC_Date,Remarks,
                   USERID from ifsapp.C_APEX_PO_VISIBILITY WHERE ORDER_NO='$po_no' AND PART_NO='$part_no'";

            $qry_ifs="SELECT po.ORDER_NO PO_NO, pol.PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY 
                ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID,SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) SUPPLIER_NAME ,
                (   select NVL(SUM(QTY_ONHAND),0) QTY_ONHAND
                    from     ifsapp.INVENTORY_PART_IN_STOCK
                    where contract='UNIT1' 
                    AND part_no=pol.PART_NO    AND LOT_BATCH_NO LIKE  pol.ORDER_NO ||'-'||pol.LINE_NO||'%'
                    GROUP BY part_no
                ) inventroy_stock,
                 POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE ,po.BALANCE_QTY, po.IN_FAC_DT_FOR_BALNS_QTY,po.TENTATIVE_FACT_DLV_DATE
                from PURCHASE_ORDER_LINE_PART pol
                LEFT OUTER JOIN
                ifsapp.C_APEX_PO_VISIBILITY po ON po.ORDER_NO=pol.ORDER_NO  AND po.PART_NO=pol.PART_NO
                AND  po.ORDER_NO='$po_no' AND po.PART_NO='$part_no' AND po.LINE_NO=$line_no, AND po.RELEASE_NO=$release_no
                where pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND pol.ORDER_NO='$po_no' AND pol.PART_NO='$part_no'  AND pol.LINE_NO=$line_no, AND pol.RELEASE_NO=$release_no";


$qry_ifs=" SELECT po.ORDER_NO PO_NO,pol.PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY 
                ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID,SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) SUPPLIER_NAME ,
                (   select NVL(SUM(QTY_ONHAND),0) QTY_ONHAND
                    from     ifsapp.INVENTORY_PART_IN_STOCK
                    where contract='UNIT1' 
                    AND part_no=pol.PART_NO    AND LOT_BATCH_NO LIKE  pol.ORDER_NO ||'-'||pol.LINE_NO||'%'
                    GROUP BY part_no
                ) inventroy_stock,
                 POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE ,po.BALANCE_QTY, po.IN_FAC_DT_FOR_BALNS_QTY, po.IN_TRANSIT_QNTY, po.TENTATIVE_FACT_DLV_DATE
                from PURCHASE_ORDER_LINE_PART pol
                LEFT OUTER JOIN
                ifsapp.C_APEX_PO_VISIBILITY po ON po.ORDER_NO=pol.ORDER_NO  AND po.PART_NO=pol.PART_NO
                AND po.LINE_NO=pol.LINE_NO AND po.RELEASE_NO=pol.RELEASE_NO
                AND  po.ORDER_NO='$po_no' AND po.PART_NO='$part_no'
                
                where pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND pol.ORDER_NO='$po_no' AND pol.PART_NO='$part_no' AND pol.LINE_NO=$line_no AND pol.release_no=$release_no
                ";
            $rs=odbc_exec($conn_ifs, $qry_ifs);

            $SUPPLIER_NAME=odbc_result($rs, "SUPPLIER_NAME");
            $PO_QUANTITY=odbc_result($rs, "PO_QUANTITY");
            $BALANCE_QTY=odbc_result($rs, "BALANCE_QTY");
            $IN_FAC_DT_FOR_BALNS_QTY=odbc_result($rs, "IN_FAC_DT_FOR_BALNS_QTY");
            $TENTATIVE_FACT_DLV_DATE=odbc_result($rs, "TENTATIVE_FACT_DLV_DATE");
            $IN_TRANSIT_QNTY=odbc_result($rs, "IN_TRANSIT_QNTY");

            $SQL="SELECT  sum(issue_Qty) ISSUE_QTY ,   SO_STATUS, 
                    LISTAGG(CASE WHEN ROWNUM <=20000 THEN LOT_BATCH_NO ELSE NULL END,',') WITHIN GROUP (ORDER BY LOT_BATCH_NO) LOT_BATCH_NO  from 
                    (
                    select 
                      (CASE WHEN ITH.TRANSACTION_CODE='SOISS' THEN sum(ITH.QUANTITY) else 0  END  )
                    - (CASE WHEN ITH.TRANSACTION_CODE='UNISS' THEN sum(ITH.QUANTITY) else 0 END  ) issue_Qty,  ITH.PART_NO ,SO.STATE SO_STATUS,ITH.LOT_BATCH_NO
                     from INVENTORY_TRANSACTION_HIST2 ith ,SHOP_ORD so
                    where ITH.CONTRACT='UNIT1' and ITH.TRANSACTION_CODE in('SOISS','UNISS') and ITH.ORDER_NO='$shop_order_no'
                    and SO.ORDER_NO=ITH.ORDER_NO and ITH.PART_NO ='$part_no'
                    group by  ITH.PART_NO, ITH.TRANSACTION_CODE,SO.STATE,ITH.LOT_BATCH_NO
                    )  A group by PART_NO ,SO_STATUS";

            $rl=odbc_exec($conn_ifs, $SQL);


            $SO_STATUS=odbc_result($rl, "SO_STATUS");
            $ISSUE_QTY=odbc_result($rl, "ISSUE_QTY");
            $LOT_BATCH_NO=odbc_result($rl, "LOT_BATCH_NO");


            $tbody.='<tr>
                        <td>'.$cust_name.'</td>
                        <td>'.$shop_order_no.'</td>
                        <td>'.$cd_date.'</td>
                        <td>'.$pd_date.'</td>
                        <td>'.$rd_date.'</td>
                        <td>'.$totalQty.'</td>
                        <td>'.$part_no.'</td>
                        
                        <td>'.$SUPPLIER_NAME.'</td>
                        <td>'.$po_no.'</td>
                        <td>'.$PO_QUANTITY.'</td>

                        <td>'.$required_qty.'</td>
                        <td>'.$allocated_qty.'</td>
                        <td>'.$balance_qty.'</td>
                        <td>'.$BALANCE_QTY.'</td>
                        <td>'.$IN_FAC_DT_FOR_BALNS_QTY.'</td>
                        <td>'.$IN_TRANSIT_QNTY.'</td>
                        <td>'.$TENTATIVE_FACT_DLV_DATE.'</td>
                        <td>'.$SO_STATUS.'</td>
                        <td>'.$ISSUE_QTY.'</td>
                        <td>'.$LOT_BATCH_NO.'</td>
                    </tr>';





    }

    $table='<table class="table table-bordered table-condensed table-datatable" id="datatable-3"> ';
    $table.='<thead>
    <th>CUSTOMER </th>  <th>SHOP ORDER</th> <th>CD DATE</th>    <th>PD DATE</th>    <th>RD DATE</th>    <th>ORDER QTY</th>  <th>MATERIAL</th>   <th>SUPPLIER</th>   <th>PO NO</th>  <th>PO QTY</th> <th>REQUIRED QTY</th>    <th>ALLOCATED QTY</th> <th>SO BALANCE QTY</th>    <th>PO BALANCE QTY</th>    <th>IN FAC DT FOR BALNS QTY</th> <th>IN TRANSIT QNTY</th>   <th>TENTATIVE FACT DLV DATE</th> <th>SO_STATUS</th><th>ISSUE_QTY</th><th>LOT BATCH NO</th>
</thead>';

    $table.='<tbody>'.$tbody.'</tbody>';

    $table.='</table>';

?>
 <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Search Result</h4>
                </div>
                <div class="container">
                    <?php  echo $table; ?>
                </div>
            </div>
        </div>
<?php

   

}





function shop_order_major_material_po_visibility(){
$user_id=$_SESSION["SESS_MEMBER_ID"];
include "admin/connection.php";

    ?>


    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Shop Order Wise PO Search</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                    <input type="hidden" name="sql" value="shop_order_major_material_po_visibility_submit">
                            
                                    
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <span class="label">SHOP ORDER NO</span>
                                        <input type="text" name="shop_order_no" class="form-control" placeholder="1001-1-AW19,1001-2-AW19">


                                        <span class="label">PO NO</span>
                                        <input type="text" name="po_no" placeholder="A33794,A50956" class="form-control">

                                       
                                        <span class="label">DATE</span>
                                            <select name="date_field" class="input-small">
                                                <option value=""></option>
                                                <option value="cd_date">CD DATE</option>
                                                <option value="pd_date">PD DATE</option>
                                                <option value="rd_date">RD DATE</option>
                                            </select>
                                        
                                        <input type="text" name="date_from" class="form-control input-small datepicker"  placeholder="From">
                                        <input type="text" name="date_to" placeholder="To" class="form-control input-small datepicker">
                                        <span class="label">CUSTOMER</span>
                                        <SELECT name="cust_code" class="form-control">
                                            <option value="">All</option>
                                            <?php
                                             $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                        $rs = odbc_exec($conn_db, $sql);

                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $c_code = "";
                                        $c_name = "";

                                        while (odbc_fetch_row($rs)) {
                                            $sl = odbc_result($rs, "sl");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            
                                            $c_name.= '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_name;
                                        ?>
                                        </SELECT>



                                    </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Search</button>
                                </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php

}



function shop_order_major_material_po_visibility_submit_old(){


    $user_id=$_SESSION["SESS_MEMBER_ID"];
    
    $condition="";

    $po_no=$_POST["po_no"];


    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    if($pono!="")
        $condition.=" AND si.PO_NO in('$pono')";


    $shop_order_no=$_POST["shop_order_no"];
    $soArray = explode(',', $shop_order_no);

    $shop_orders="";
    foreach ($soArray as $key => $value) {
        $shop_orders.=trim($value)."','";
    }

    $shop_orders=rtrim($shop_orders,"','");
    if($shop_orders!="")
        $condition.=" AND si.SHOP_ORDER_NO in('$shop_orders')";

    $date_field=$_POST["date_field"];
    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    if($date_field!="" && $date_from!='' && $date_to!='')    
        $condition.=" AND o.$date_field BETWEEN  '$date_from' AND '$date_to' ";
    

    $cust_code=$_POST["cust_code"];
    if($cust_code!="")    
        $condition.=" AND o.cust_code='$cust_code'";

    include "admin/connection.php";

    $sql="SELECT 
             o.cust_code, o.cust_name, o.shop_order_no
            ,o.cd_date, o.pd_date, o.rd_date, o.totalQty
            ,si.po_no, si.line_no, si.release_no,si.part_no
            ,si.required_qty, si.allocated_qty
            ,si.allocation_qty
            balance_qty
             from
            tbl_shop_order_po_inclusion si
            left outer join  tbl_order o
            ON si.shop_order_no=o.shop_order_no
            where o.order_status=1 $condition";

    $r=odbc_exec($conn_db, $sql);

    $tbody="";

    while (odbc_fetch_row($r)) {
        
        $po_no=odbc_result($r, "po_no");
        $line_no=odbc_result($r, "line_no");
        $part_no=odbc_result($r, "part_no");
        $release_no=odbc_result($r, "release_no");
        $cust_code=odbc_result($r, "cust_code");
        $cust_name=odbc_result($r, "cust_name");
        $shop_order_no=odbc_result($r, "shop_order_no");
        $cd_date=odbc_result($r, "cd_date");
        $pd_date=odbc_result($r, "pd_date");
        $rd_date=odbc_result($r, "rd_date");
        $totalQty=odbc_result($r, "totalQty");
        $shop_order_no=odbc_result($r, "shop_order_no");
        $required_qty=round(odbc_result($r, "required_qty"),2);
        $allocated_qty=round(odbc_result($r, "allocated_qty"),2);
     //   $allocation_qty=round(odbc_result($r, "allocation_qty"),2);
        $balance_qty=round(odbc_result($r, "balance_qty"),2);
       

            $qry_ifs="SELECT 
                 SUPPLIER_NAME,   ORDER_NO,   PART_NO,
                   PART_DESCRIPTION,   PO_DATE,   EX_FACTORY_DATE_PER_PI,
                   REV_DELIVERY_DATE,   PURCH_UOM,   PO_QUANTITY,   BALANCE_QTY,
                   REV_SHP_MODE,   PRIMARY_SHIP_MODE,   IN_FAC_DT_FOR_BALNS_QTY,
                   INVOICE_NO,   IN_TRANSIT_QNTY,   ETD,   ETA_PORT,
                   TENTATIVE_FACT_DLV_DATE,   ACT_DEL_DATE_AT_FACT,   MOS_OF_IN_TRANSIT,
                 PI_Number , LC_NUMBER , LC_Date,Remarks,
                   USERID from ifsapp.C_APEX_PO_VISIBILITY WHERE ORDER_NO='$po_no' AND PART_NO='$part_no'";

            $qry_ifs="SELECT po.ORDER_NO PO_NO, pol.PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY 
                ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID,SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) SUPPLIER_NAME ,
                (   select NVL(SUM(QTY_ONHAND),0) QTY_ONHAND
                    from     ifsapp.INVENTORY_PART_IN_STOCK
                    where contract='UNIT1' 
                    AND part_no=pol.PART_NO    AND LOT_BATCH_NO LIKE  pol.ORDER_NO ||'-'||pol.LINE_NO||'%'
                    GROUP BY part_no
                ) inventroy_stock,
                 POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE ,po.BALANCE_QTY, po.IN_FAC_DT_FOR_BALNS_QTY,po.TENTATIVE_FACT_DLV_DATE
                from PURCHASE_ORDER_LINE_PART pol
                LEFT OUTER JOIN
                ifsapp.C_APEX_PO_VISIBILITY po ON po.ORDER_NO=pol.ORDER_NO  AND po.PART_NO=pol.PART_NO
                AND  po.ORDER_NO='$po_no' AND po.PART_NO='$part_no' AND po.LINE_NO=$line_no, AND po.RELEASE_NO=$release_no
                where pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND pol.ORDER_NO='$po_no' AND pol.PART_NO='$part_no'  AND pol.LINE_NO=$line_no, AND pol.RELEASE_NO=$release_no";


    $qry_ifs=" SELECT po.ORDER_NO PO_NO,pol.PART_NO,DESCRIPTION PART_DESC,BUY_QTY_DUE, BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY 
                ,BUY_UNIT_MEAS,CONTRACT, NOTE_ID, REQUISITION_NO,REQ_LINE,REQ_RELEASE,UNIT_MEAS,BUY_UNIT_PRICE,CURRENCY_RATE,VENDOR_NO Supplier_ID,SUPPLIER_INFO_API.GET_NAME(VENDOR_NO) SUPPLIER_NAME ,
                (   select NVL(SUM(QTY_ONHAND),0) QTY_ONHAND
                    from     ifsapp.INVENTORY_PART_IN_STOCK
                    where contract='UNIT1' 
                    AND part_no=pol.PART_NO    AND LOT_BATCH_NO LIKE  pol.ORDER_NO ||'-'||pol.LINE_NO||'%'
                    GROUP BY part_no
                ) inventroy_stock,
                 POL.CONV_FACTOR, POL.UNIT_MEAS, POL.STATE ,po.BALANCE_QTY, po.IN_FAC_DT_FOR_BALNS_QTY, po.IN_TRANSIT_QNTY, po.TENTATIVE_FACT_DLV_DATE
                from PURCHASE_ORDER_LINE_PART pol
                LEFT OUTER JOIN
                ifsapp.C_APEX_PO_VISIBILITY po ON po.ORDER_NO=pol.ORDER_NO  AND po.PART_NO=pol.PART_NO
                AND po.LINE_NO=pol.LINE_NO AND po.RELEASE_NO=pol.RELEASE_NO
                AND  po.ORDER_NO='$po_no' AND po.PART_NO='$part_no'
                
                where pol.CONTRACT  in ('UNIT1','ATL2') and POL.STATE <>'Cancelled' AND pol.ORDER_NO='$po_no' AND pol.PART_NO='$part_no' AND pol.LINE_NO=$line_no AND pol.release_no=$release_no
                ";
            $rs=odbc_exec($conn_ifs, $qry_ifs);

            $SUPPLIER_NAME=odbc_result($rs, "SUPPLIER_NAME");
            $PO_QUANTITY=odbc_result($rs, "PO_QUANTITY");
            $BALANCE_QTY=odbc_result($rs, "BALANCE_QTY");
            $IN_FAC_DT_FOR_BALNS_QTY=odbc_result($rs, "IN_FAC_DT_FOR_BALNS_QTY");
            $TENTATIVE_FACT_DLV_DATE=odbc_result($rs, "TENTATIVE_FACT_DLV_DATE");
            $IN_TRANSIT_QNTY=odbc_result($rs, "IN_TRANSIT_QNTY");

            $SQL="SELECT  sum(issue_Qty) ISSUE_QTY ,   SO_STATUS, 
                    LISTAGG(CASE WHEN ROWNUM <=20000 THEN LOT_BATCH_NO ELSE NULL END,',') WITHIN GROUP (ORDER BY LOT_BATCH_NO) LOT_BATCH_NO  from 
                    (
                    select 
                      (CASE WHEN ITH.TRANSACTION_CODE='SOISS' THEN sum(ITH.QUANTITY) else 0  END  )
                    - (CASE WHEN ITH.TRANSACTION_CODE='UNISS' THEN sum(ITH.QUANTITY) else 0 END  ) issue_Qty,  ITH.PART_NO ,SO.STATE SO_STATUS,ITH.LOT_BATCH_NO
                     from INVENTORY_TRANSACTION_HIST2 ith ,SHOP_ORD so
                    where ITH.CONTRACT='UNIT1' and ITH.TRANSACTION_CODE in('SOISS','UNISS') and ITH.ORDER_NO='$shop_order_no'
                    and SO.ORDER_NO=ITH.ORDER_NO and ITH.PART_NO ='$part_no'
                    group by  ITH.PART_NO, ITH.TRANSACTION_CODE,SO.STATE,ITH.LOT_BATCH_NO
                    )  A group by PART_NO ,SO_STATUS";

            $rl=odbc_exec($conn_ifs, $SQL);


            $SO_STATUS=odbc_result($rl, "SO_STATUS");
            $ISSUE_QTY=odbc_result($rl, "ISSUE_QTY");
            $LOT_BATCH_NO=odbc_result($rl, "LOT_BATCH_NO");


            $tbody.='<tr>
                        <td>'.$cust_name.'</td>
                        <td>'.$shop_order_no.'</td>
                        <td>'.$cd_date.'</td>
                        <td>'.$pd_date.'</td>
                        <td>'.$rd_date.'</td>
                        <td>'.$totalQty.'</td>
                        <td>'.$part_no.'</td>
                        
                        <td>'.$SUPPLIER_NAME.'</td>
                        <td>'.$po_no.'</td>
                        <td>'.$PO_QUANTITY.'</td>

                        <td>'.$required_qty.'</td>
                        <td>'.$allocated_qty.'</td>
                        <td>'.$balance_qty.'</td>
                        <td>'.$BALANCE_QTY.'</td>
                        <td>'.$IN_FAC_DT_FOR_BALNS_QTY.'</td>
                        <td>'.$IN_TRANSIT_QNTY.'</td>
                        <td>'.$TENTATIVE_FACT_DLV_DATE.'</td>
                        <td>'.$SO_STATUS.'</td>
                        <td>'.$ISSUE_QTY.'</td>
                        <td>'.$LOT_BATCH_NO.'</td>
                    </tr>';





    }

    $table='<table class="table table-bordered table-condensed table-datatable" id="datatable-3"> ';
    $table.='<thead>
    <th>CUSTOMER </th>  <th>SHOP ORDER</th> <th>CD DATE</th>    <th>PD DATE</th>    <th>RD DATE</th>    <th>ORDER QTY</th>  <th>MATERIAL</th>   <th>SUPPLIER</th>   <th>PO NO</th>  <th>PO QTY</th> <th>REQUIRED QTY</th>    <th>ALLOCATED QTY</th> <th>SO BALANCE QTY</th>    <th>PO BALANCE QTY</th>    <th>IN FAC DT FOR BALNS QTY</th> <th>IN TRANSIT QNTY</th>   <th>TENTATIVE FACT DLV DATE</th> <th>SO_STATUS</th><th>ISSUE_QTY</th><th>LOT BATCH NO</th>
    </thead>';

        $table.='<tbody>'.$tbody.'</tbody>';

        $table.='</table>';

    ?>
     <div class="sidebar">
                <ul>
                    <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                    <li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
                    <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                    <div id="load" class="table-responsive"></div>
                </ul>
            </div>
            
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <h4>Search Result</h4>
                    </div>
                    <div class="container">
                        <?php  echo $table; ?>
                    </div>
                </div>
            </div>
    <?php

   

}




function so_po_bulk_excel_upload(){

        ?>
<div class="sidebar">
    <ul>
        <li><a href="home.php?m=home"><img alt=""
                src="images/dashboard24x24.png" title="Dashboard"></a></li>
        <li><div style="color: #ACACAC; text-align: center;" id="loading">
                <img src="images/loading_transparent.gif" alt=""><br /> loading..
            </div></li>
    </ul>
</div>
<div class="main-area">
    <div class="table-content">
        <div class="headerbar">
            <h2></h2>
        </div>
        <div class="container-fluid">
            <div id="upload_form" style="display: none;">
                <div class="widget">
                    <form id="files" enctype="multipart/form-data" action="">
                        <input type="hidden" name="token" value="so_po_bulk_excel_upload" />
                        <input id="upload_file" type="file" name="upload_file" class=""
                            accept=".xls, .xlsx">
                        <img alt="" src="images/SO_PO_UPLOAD.PNG" class="img-thumbnail" style="width: 400px;"></form>
                    </form>

                </div>

            </div>
            <div class="row">
                <div class="col-md-12 table-responsive"
                    style="display: inline-block" id="uploaded_data">
                    <form method="POST" action="home_ib.php"
                        id="so_po_bulk_excel_upload_submit">
                        <input type="hidden" name="sql"
                            value="so_po_bulk_excel_upload_submit"> <input type="hidden"
                            name="user_from_id" value="<?php echo uniqid(); ?>" />

                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span class="btn" id="file_upload_dialog_open"><i
                                    class="fa fa-folder-open-o"></i></span>
                            
                            <?php
        $user_id = $_SESSION ["SESS_MEMBER_ID"];
        /*$r = odbc_exec ( $this->conn_db, "SELECT DISTINCT c.agent_responsible FROM tbl_customer c,tbl_customer_access a WHERE a.cust_code=c.cust_code and a.user_id='$user_id'" );
        $i=0;
        while ( odbc_fetch_row ( $r ) ) {
            echo '<input type="checkbox" name="agent_'.$i.'" value="' . odbc_result ( $r, "agent_responsible" ) . '"><span class="badge">' . odbc_result ( $r, 1 ) . '</span>';
        $i++;
        }*/
        ?>

                                    <button type="button" class="btn" id="data_validate">Velidate</button>
                                    <button class="btn" type="submit" id="upload_button" style="display: none;">Upload</button></span>

                            </div>
                            <div class="panel-body"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div></div>
<script type="text/javascript">
            $(function(){

                file_upload_dialog();

                
                $("#file_upload_dialog_open").on("click",function(){

                    file_upload_dialog();
                        
                    })

                
                function file_upload_dialog(){
                $("#upload_form").dialog({
                    modal: true,
                    height: "auto",
                    width: "auto",
                     buttons: [
                            {
                              text: "Ok",
                              icon: "fa fa-upload",
                              click: function() {
                                    file_upload ();
                              }
                            }
                          ] 
                        });
                }

                function file_upload (){
                    var f=$('#upload_file')[0].files[0];
                    if(f!=null){
                     var formData = new FormData();
                     formData.append('upload_file', $('#upload_file')[0].files[0]);
                     formData.append('token_key','shop_order_po_inclusion_upload');
                     
                    $.ajax({
                        url:"include/order/shop_order_po_inclusion.php",
                        type:"POST",
                        data:formData,
                        //async: false,
                         cache: false,
                            contentType: false,
                           processData: false,
                            beforeSend:function(){
                                $(".panel-body").html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Loading...</span>');
                                },
                        success:function(result){
                            
                            $(".panel-body").css("overflow-x","auto");
                            $(".panel-body").html(result);
                            }
                        ,complete:function(){
                            $("#upload_form").dialog( "close" );
                            }

                        })

                    }else{
                        alert("Choose file Please.");
                        }
                }


                $("#so_po_bulk_excel_upload_submit").submit(function (event) {

                    var r = confirm("Do you want to Update?");
                    if (r == true) {
                        //checked = $("input[type=checkbox]:checked").length;

                       /* if(!checked) {
                          alert("You must check at least one agent.");
                          event.preventDefault();
                          return false;
                        }else */

                        if($(".panel-body").html()==""){
                            alert("You must have to choose file for update.");
                          event.preventDefault();
                          return false;
                            }
                        
                    }

                });


                    
                });
        </script>

<?php
    }
    


    function shop_order_po_inclusion_upload($file) {
        
        $filename = $file ["tmp_name"];
        if (file_exists ( 'Classes/PHPExcel.php' )) {
            
            require_once 'Classes/PHPExcel.php';
        } else if(file_exists ( '../Classes/PHPExcel.php' )) {
            require_once '../Classes/PHPExcel.php';
        } else if(file_exists ( '../../Classes/PHPExcel.php' )) {
            require_once '../../Classes/PHPExcel.php';
        }
        $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3; /* here i added */
        $cacheEnabled = PHPExcel_Settings::setCacheStorageMethod ( $cacheMethod );
        if (! $cacheEnabled) {
            echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
        }
        $objPHPExcel = new PHPExcel ();
        $inputFileType = PHPExcel_IOFactory::identify ( $filename );
        $objReader = PHPExcel_IOFactory::createReader ( $inputFileType );
        $objReader->setReadDataOnly ( true );
        
        /**
         * Load $inputFileName to a PHPExcel Object *
         */
        $objPHPExcel = $objReader->load ( $filename );
        $total_sheets = $objPHPExcel->getSheetCount ();
        $allSheetName = $objPHPExcel->getSheetNames ();
        $objWorksheet = $objPHPExcel->setActiveSheetIndex ( 0 );
        $highestRow = $objWorksheet->getHighestRow ();
        $highestColumn = $objWorksheet->getHighestColumn ();
        $highestColumnIndex = PHPExcel_Cell::columnIndexFromString ( $highestColumn );
        for($row = 1; $row <= $highestRow; ++ $row) {
            for($col = 0; $col < $highestColumnIndex; ++ $col) {
                $value = $objWorksheet->getCellByColumnAndRow ( $col, $row )->getValue ();
                
                $arraydata [$row - 1] [$col] = $value;
            }
        }
          $i = 0;
        echo '
            PO Progress :<span id="po_progress"></span>
            <div class="progress" id="progress_po">
              <div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar"
              aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%" id="po_progress_bar">
                
              </div>
            </div>
            SO Progress :<span id="so_progress"></span>
             <div class="progress" id="progress_so">
              <div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar"
              aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%" id="so_progress_bar">
                
              </div>
            </div>';
            ?>
            <a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('loaded_data', 'po_so_part_validation')"></a>

                <table class="table table-condensed table-bordered table-datatable" id="loaded_data"> 
        <?php
        foreach ( $arraydata as $key => $value ) {
           
            if ($key == 0) {
                 echo '<thead><tr>';
                    echo '<th>PO NO</th>';
                    echo '<th>PART NO</th>';
                    echo '<th>SHOP ORDER NO</th>';
                    echo '<th>LINE NO</th>';
                    echo '<th>RELEASE NO</th>';
                    echo '<th>PO STATUS</th>';
                    echo '<th>SHOP ORDER STATUS</th>';
               
                echo '</tr></thead><tbody>';
            } else {
               

                 echo '<tr>
                        <td><input type="hidden" name="po_no[]" class="po_no" value="'.$value[0] .'">'.$value[0] .'</td>
                        <td><input type="hidden" name="part_no[]" class="part_no" value="'.$value[1] .'">'.$value[1] .'</td>
                        <td><input type="hidden" name="so_no[]" class="so_no" id="id_'.$i.'" value="'.$value[2] .'">'.$value[2] .'</td>
                        <td>
                        <input type="hidden" name="po_status[]" class="h_po_status">
                        <input type="hidden" name="so_status[]" class="h_so_status">
                        <input type="hidden" name="line_no[]" class="h_line_no">
                        <input type="hidden" name="release_no[]" class="h_release_no">
                        <input type="hidden" name="so_required_qty[]" class="h_so_required_qty">
                        <span class="line_no"></span>
                        </td>
                        <td><span class="release_no"></span></td>
                        <td class="po_status"></td>
                        <td class="so_status"></td>
                        </tr>';
                    }
                    
                    
                    $i++;
                }
            
         
        echo '<tbody></table>
        ';
        
    ?>
<script type="text/javascript">
            $(document).ready(function(){

                var total_row=0;
                var line_process=0;
                var so_line_process=0;
                var need_chk=0;
                var ok=0;
                var not_foud=0;
                var so_found=0;
                var so_not_found=0;





                $("body").on("click","#data_validate",function(){
                     total_row=0;
                     line_process=0;

                     need_chk=0;
                     ok=0;
                     not_foud=0;

                     so_found=0;
                     so_not_found=0;

                     so_line_process=0;
                    $(".so_no").each(function(){
                        var id=$(this).attr("id");
                        $(this).find(".po_status").html(id);
                        total_row++;
                    });
                    
                    if(total_row>500){
                        alert("Sorry, At a time more then 500 line is not allowed.");
                        return false;
                    }else{
                        $(".so_no").each(function(){
                        var id=$(this).attr("id");
                        $(this).find(".po_status").html(id);
                        get_po_status(id);
                        get_so_status(id);
                    });
                    }
    
                })
                

                function get_po_status(id){
                    var the=$("#"+id);
                 var so_no=the.val();
                 var part_no=the.closest("tr").find(".part_no").val();
                 var po_no=the.closest("tr").find(".po_no").val();
                
                 $.ajax({
                    url:"include/order/shop_order_po_inclusion.php",
                    data:{token:"get_po_line_release_status",po_no:po_no, part_no:part_no},
                    beforeSend:function(){
                        the.closest("tr").find(".po_status").html('<i class="fa fa-spinner fa-spin"></i>Checking.....');
                    },
                    dataType:"JSON",
                    success:function(data){
                        line_process++;

                        if(data.NUM_ROWS==0){
                         the.closest("tr").find(".po_status").html(" PART NOT FOUND IN PO").addClass("alert alert-danger");
                        not_foud++;
                        }else if(data.NUM_ROWS==1){
                        the.closest("tr").find(".po_status").html("OK").addClass("alert alert-success");
                        the.closest("tr").find(".h_line_no").val(data.LINE_NO);
                        the.closest("tr").find(".line_no").html(data.LINE_NO);
                        the.closest("tr").find(".h_release_no").val(data.RELEASE_NO);
                        the.closest("tr").find(".release_no").html(data.RELEASE_NO);

                        ok++;
                        }else{
                            need_chk++;
                        the.closest("tr").find(".po_status").html("Multipule Line").addClass("alert alert-warning");
                        }

                        var percent=Math.round((line_process/total_row)*100,2);

                        $("#po_progress").html(line_process+" out of "+total_row);

                        $('#po_progress_bar').css('width', percent+'%').attr('aria-valuenow', percent).html( percent+'%');   

                        if(line_process==total_row){

                            var ok_percent=(ok/total_row)*100;
                            var need_chk_percent=(need_chk/total_row)*100;
                            var not_foud_percent=(not_foud/total_row)*100;

                            $("#progress_po").html('<div class="progress-bar progress-bar-success" role="progressbar" style="width:'+ok_percent+'%"> Ok '+Math.round(ok_percent)+'%</div><div class="progress-bar progress-bar-warning" role="progressbar" style="width:'+need_chk_percent+'%">Need Check '+Math.round(need_chk_percent)+'%</div><div class="progress-bar progress-bar-danger" role="progressbar" style="width:'+not_foud_percent+'%">Not Found'+Math.round(not_foud_percent)+'%</div>');

                                $("#loaded_data").dataTable({ aLengthMenu: [
                                                [25, 50, 100, 200, -1],
                                                [25, 50, 100, 200, "All"]
                                            ],
                                            iDisplayLength: -1});


                                if(need_chk==0 && not_foud==0 && so_not_found==0){
                                    $("#upload_button").show();
                                }else{
                                    $("#upload_button").hide();
                                }

                        }

                    }
                 })   
                }



                function get_so_status(id){
                    var the=$("#"+id);
                 var so_no=the.val();
                 var part_no=the.closest("tr").find(".part_no").val();
                
                 $.ajax({
                    url:"include/order/shop_order_po_inclusion.php",
                    data:{token:"get_so_status",so_no:so_no, part_no:part_no},
                    beforeSend:function(){
                        the.closest("tr").find(".so_status").html('<i class="fa fa-spinner fa-spin"></i>Checking.....');
                    },
                    dataType:"JSON",
                    success:function(data){
                       so_line_process++;
                        if(data.NUM_ROWS==0){
                         the.closest("tr").find(".so_status").html(" PART NOT FOUND IN SHOP ORDER").addClass("alert alert-danger");
                        so_not_found++;
                        }else{
                        the.closest("tr").find(".so_status").html("OK").addClass("alert alert-success");
                        the.closest("tr").find(".h_so_required_qty").val(data.so_required_qty);
                        so_found++;
                        }
                        var so_percent=Math.round((so_line_process/total_row)*100,2);

                        $("#so_progress").html(so_line_process+" out of "+total_row);

                        $('#so_progress_bar').css('width', so_percent+'%').attr('aria-valuenow', so_percent).html( so_percent+'%');   



                        if(so_line_process==total_row){

                            var ok_percent=(so_found/total_row)*100;
                            var not_foud_percent=(so_not_found/total_row)*100;

                            $("#progress_so").html('<div class="progress-bar progress-bar-success" role="progressbar" style="width:'+ok_percent+'%">Part Found  in SO '+Math.round(ok_percent)+'%</div><div class="progress-bar progress-bar-danger" role="progressbar" style="width:'+not_foud_percent+'%">Part Not Found in SO '+Math.round(not_foud_percent)+'%</div>');



                                if(need_chk==0 && not_foud==0 && so_not_found==0){
                                    $("#upload_button").show();
                                }else{
                                    $("#upload_button").hide();
                                }

                        }


                    }
                 })   
                }

             //   $("#xls_submit").attr('disabled', true); 
            });
        </script>
<?php
    


}


function so_po_bulk_excel_upload_submit (){
    
        include "admin/connection.php";
        
        $Return = odbc_autocommit ( $conn_db, FALSE );

           

        if(isset($_POST["so_no"])){
            $user_id=$_SESSION["SESS_MEMBER_ID"];
            $date=date("Y-m-d");
            

            $values="";
            foreach ($_POST["so_no"] as $key => $shop_order_no) {
                $PO_NO=$_POST["po_no"][$key];
                $LINE_NO=$_POST["line_no"][$key];
                $RELEASE_NO=$_POST["release_no"][$key];
                $PART_NO=$_POST["part_no"][$key];
                $required_qty=$_POST["so_required_qty"][$key];
                $allocated_qty=$_POST["so_required_qty"][$key];
                $allocation_qty=0;
                $balance_qty=0;

                $qry="DELETE FROM tbl_shop_order_po_inclusion WHERE PO_NO='$PO_NO' AND LINE_NO=$LINE_NO AND RELEASE_NO=$RELEASE_NO AND shop_order_no='$shop_order_no'";

                odbc_exec($conn_db, $qry);

                $values="('$PO_NO',$LINE_NO,$RELEASE_NO,'$PART_NO','$shop_order_no',$required_qty,$allocated_qty,$allocation_qty,$balance_qty,'$user_id','$date') "; 

                $qry="INSERT INTO tbl_shop_order_po_inclusion (PO_NO,LINE_NO,RELEASE_NO,PART_NO,SHOP_ORDER_NO, REQUIRED_QTY, ALLOCATED_QTY, ALLOCATION_QTY, BALANCE_QTY, USER_ID, ENTRY_DATE) VALUES ".$values;

                odbc_exec($conn_db, $qry);
            }

           
        }

        if (! odbc_error ()) {
            odbc_commit ( $conn_db );
            echo "Successfully Uploaded";
        } else {
            odbc_rollback ( $conn_db );
            echo "Operation Fail";
        }
        odbc_close ( $conn_db );

    

}




function shop_order_major_material_po(){
    $user_id=$_SESSION["SESS_MEMBER_ID"];
include "admin/connection.php";

    ?>


    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Shop Order Major Material PO Search</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                    <input type="hidden" name="sql" value="shop_order_major_material_po_submit">
                            
                                    
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <span class="label">SHOP ORDER NO</span>
                                        <input type="text" name="shop_order_no" class="form-control" placeholder="1001-1-AW19,1001-2-AW19">


                                        <span class="label">PO NO</span>
                                        <input type="text" name="po_no" placeholder="A33794,A50956" class="form-control">

                                       
                                        <span class="label">DATE</span>
                                            <select name="date_field" class="input-small">
                                                <option value=""></option>
                                                <option value="pd_date">PD DATE</option>
                                            </select>
                                        
                                        <input type="text" name="date_from" class="form-control input-small datepicker"  placeholder="From">
                                        <input type="text" name="date_to" placeholder="To" class="form-control input-small datepicker">
                                        <span class="label">CUSTOMER</span>
                                        <SELECT name="cust_code" class="form-control">
                                            <option value="">All</option>
                                            <?php
                                             $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                        $rs = odbc_exec($conn_db, $sql);

                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $c_code = "";
                                        $c_name = "";

                                        while (odbc_fetch_row($rs)) {
                                            $sl = odbc_result($rs, "sl");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            
                                            $c_name.= '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_name;
                                        ?>
                                        </SELECT>

                                    </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Search</button>
                                </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php

}



function shop_order_major_material_po_submit(){

    shop_order_major_material_po();

    $user_id=$_SESSION["SESS_MEMBER_ID"];
    
    $condition="";

    $po_no=$_POST["po_no"];


    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    if($pono!="")
        $condition.=" AND si.PO_NO in('$pono')";

    $shop_order_no=$_POST["shop_order_no"];
    $soArray = explode(',', $shop_order_no);

    $shop_orders="";
    foreach ($soArray as $key => $value) {
        $shop_orders.=trim($value)."','";
    }

    $shop_orders=rtrim($shop_orders,"','");
    if($shop_orders!="")
        $condition.=" AND si.SHOP_ORDER_NO in('$shop_orders')";

    $date_field=$_POST["date_field"];
    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    if($date_field!="" && $date_from!='' && $date_to!='')    
        $condition.=" AND o.$date_field BETWEEN  '$date_from' AND '$date_to' ";
    

    $cust_code=$_POST["cust_code"];
    if($cust_code!="")    
        $condition.=" AND o.cust_code='$cust_code'";


    $query="SELECT 
             o.cust_code, o.cust_name, o.shop_order_no
            ,o.cd_date, o.pd_date, o.rd_date, o.totalQty
            ,b.ELEMENT
            ,b.MATERIAL
            ,si.po_no, si.line_no, si.release_no
            ,si.required_qty, si.allocated_qty
            ,si.allocation_qty
            balance_qty
             from
            
            view_im_order_with_sample o
            left outer join tbl_bom b on o.Bom_no=b.BOM_NO and b.ELEMENT_ID in(1,2,3,4,5,6,7,8,15,16,53)
            left outer join  tbl_shop_order_po_inclusion si
            ON si.shop_order_no=o.shop_order_no and b.MATERIAL=si.PART_NO
            where o.order_id is not null  $condition";


        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="Shop Order Major Material with PO inclustion";
        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query;
        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_db";

        echo '<script> window.location.href="write_excel_conn.php";</script>';



    }


function shop_order_major_material_po_submit_old(){

    echo "Report under maintenance";

    exit;

        include "admin/connection.php";

    $user_id=$_SESSION["SESS_MEMBER_ID"];
    $user=strtoupper($user_id);


    odbc_exec($conn_rpt_app, "DELETE FROM OMS_shop_order_po_inclusion where upper(USER_ID)='$user'");

    
    $condition="";

    $po_no=$_POST["po_no"];
    $myArray = explode(',', $po_no);

    $pono="";
    foreach ($myArray as $key => $value) {
        $pono.=trim($value)."','";
    }

    $pono=rtrim($pono,"','");

    if($pono!="")
        $condition.=" AND si.PO_NO in('$pono')";


        $shop_order_no=$_POST["shop_order_no"];
        $soArray = explode(',', $shop_order_no);

        $shop_orders="";
        foreach ($soArray as $key => $value) {
            $shop_orders.=trim($value)."','";
        }

        $shop_orders=rtrim($shop_orders,"','");
        if($shop_orders!="")
            $condition.=" AND si.SHOP_ORDER_NO in('$shop_orders')";

        $date_field=$_POST["date_field"];
        $date_from=$_POST["date_from"];
        $date_to=$_POST["date_to"];

        if($date_field!="" && $date_from!='' && $date_to!='')    
            $condition.=" AND o.$date_field BETWEEN  '$date_from' AND '$date_to' ";
        

        $cust_code=$_POST["cust_code"];
        if($cust_code!="")    
            $condition.=" AND o.cust_code='$cust_code'";

      $sql="SELECT 
                 o.cust_code, o.cust_name, o.shop_order_no
                ,o.cd_date, o.pd_date, o.rd_date, o.totalQty
                ,si.po_no, si.line_no, si.release_no,si.part_no
                ,si.required_qty, si.allocated_qty
                ,si.allocation_qty
                balance_qty
                 from
                tbl_shop_order_po_inclusion si
                left outer join  tbl_order o
                ON si.shop_order_no=o.shop_order_no
                where o.order_status=1 $condition";

        $r1=odbc_exec($conn_db, $sql);
        $r=odbc_exec($conn_db, $sql);

        $tbody="";

        $rows="";
        $c=best_odbc_num_rows($r1);


        $j=0;

        $table="";
        $tbody="";
        while (odbc_fetch_row($r)) {
            $j++;

            $po_no=odbc_result($r, "po_no");
            $line_no=odbc_result($r, "line_no");
            $part_no=odbc_result($r, "part_no");
            $release_no=odbc_result($r, "release_no");
            $cust_code=odbc_result($r, "cust_code");
            $cust_name=odbc_result($r, "cust_name");
            $shop_order_no=odbc_result($r, "shop_order_no");
            $cd_date=odbc_result($r, "cd_date");
            $pd_date=odbc_result($r, "pd_date");
            $rd_date=odbc_result($r, "rd_date");
            $totalQty=odbc_result($r, "totalQty");
            $shop_order_no=odbc_result($r, "shop_order_no");
            $required_qty=round(odbc_result($r, "required_qty"),2);
            $allocated_qty=round(odbc_result($r, "allocated_qty"),2);
         //   $allocation_qty=round(odbc_result($r, "allocation_qty"),2);
            $balance_qty=round(odbc_result($r, "balance_qty"),2);

            if($j==$c){
                $rows.=" SELECT 0,'$po_no','$line_no','$release_no','$part_no','$shop_order_no',$required_qty, $allocated_qty, $balance_qty, '$user' from dual ";
            } else{
                $rows.=" SELECT 0,'$po_no','$line_no','$release_no','$part_no','$shop_order_no',$required_qty, $allocated_qty, $balance_qty,'$user' from dual union all";
            }
            
            $tbody.='<tr>
                        <td>'.$cust_name.'</td>
                        <td>'.$shop_order_no.'</td>
                        <td>'.$cd_date.'</td>
                        <td>'.$pd_date.'</td>
                        <td>'.$part_no.'</td>
                        <td>'.$po_no.'</td>
                        <td>'.$totalQty.'</td>
                        <td>'.$required_qty.'</td>
                        <td>'.$allocated_qty.'</td>
                        <td>'.$balance_qty.'</td>
                    </tr>';

        }


         $query="INSERT INTO OMS_shop_order_po_inclusion(SL,PO_NO,   LINE_NO,    RELEASE_NO,    PART_NO,    SHOP_ORDER_NO,required_qty,allocated_qty,balance_qty, USER_ID) "  .$rows;

        odbc_exec($conn_rpt_app, $query);


/*
        $q="SELECT 
                so_po.SL,
                so_po.PO_NO,
                so_po.LINE_NO,
                so_po.RELEASE_NO,
                so_po.PART_NO,
                so_po.SHOP_ORDER_NO,
                so_po.REQUIRED_QTY,
                so_po.ALLOCATED_QTY,
                so_po.ALLOCATION_QTY,
                so_po.BALANCE_QTY,
                OPERATION_NO,
                SUPPLY_CODE,
                STATE,
                OBJKEY,".'"CF$_CUSTOMER","CF$_CUSTOMER_NAME","CF$_DEPARTMENT_NO","CF$_FREEZING_MONTH","CF$_LAST",
                "CF$_LAST_NAME","CF$_ORDER_QTY","CF$_QTY_AVAILABLE","CF$_QTY_ONHAND","CF$_WANTED_DELIVERY_DATE",
                "CF$_WORK_CENTER_NO",'.
                "SUPPLIER_NAME,
                PART_DESCRIPTION,
                PO_DATE,
                EX_FACTORY_DATE_PER_PI,
                REV_DELIVERY_DATE,
                PURCH_UOM,
                PO_QUANTITY,
                REV_SHP_MODE,
                PRIMARY_SHIP_MODE,
                IN_FAC_DT_FOR_BALNS_QTY,
                INVOICE_NO,
                IN_TRANSIT_QNTY,
                ETD,
                ETA_PORT,
                TENTATIVE_FACT_DLV_DATE,
                ACT_DEL_DATE_AT_FACT,
                MOS_OF_IN_TRANSIT,
                PI_NUMBER,
                LC_NUMBER,
                LC_DATE,
                REMARKS
                 from
                OMS_SHOP_ORDER_PO_INCLUSION so_po
                LEFT OUTER JOIN
                 ifsapp.SHOP_MATERIAL_ALLOC_cfv@PROD so
                 on so.ORDER_NO =SO_PO.SHOP_ORDER_NO
                AND INFO1 in('11','12','13','14','15','21','101','102','109','112','27')
                LEFT OUTER JOIN 
                 ifsapp.C_APEX_PO_VISIBILITY@PROD po
                 on SO_PO.PO_NO=po.ORDER_NO AND so_po.LINE_NO=po.LINE_NO AND so_po.RELEASE_NO=po.RELEASE_NO";
*/
               



              $q="SELECT cust_name, shop_order_no, cd_date, pd_date, order_qty, part_element,  part_no, SUPPLIER_NAME, po_no, po_quantity, buy_unit_meas,
SO_REQUIRED_QTY,SO_ALLOCATED_QTY,SO_BALANCE_QTY, IN_FAC_DT_FOR_BALNS_QTY, IN_TRANSIT_QNTY,TENTATIVE_FACT_DLV_DATE,
ACT_DEL_DATE_AT_FACT,    MOS_OF_IN_TRANSIT,  EX_FACTORY_DATE_PER_PI,    REV_DELIVERY_DATE, SO_STATUS,
sum(issue_Qty) issue_Qty,
 LISTAGG(CASE WHEN ROWNUM <=20000 THEN LOT_BATCH_NO ELSE NULL END,',') WITHIN GROUP (ORDER BY LOT_BATCH_NO) LOT_BATCH_NO
 FROM (

select x.cust_name, x.shop_order_no, x.cd_date, x.pd_date, x.order_qty, x.part_element, x.part_no, x.SUPPLIER_NAME, x.po_no, x.po_quantity, x.buy_unit_meas,
x.SO_REQUIRED_QTY,x.SO_ALLOCATED_QTY,x.SO_BALANCE_QTY, x.IN_FAC_DT_FOR_BALNS_QTY, x.IN_TRANSIT_QNTY, x.TENTATIVE_FACT_DLV_DATE,
x.ACT_DEL_DATE_AT_FACT,    x.MOS_OF_IN_TRANSIT,  x.EX_FACTORY_DATE_PER_PI,    x.REV_DELIVERY_DATE, x.SO_STATUS, 
 (CASE WHEN ITH.TRANSACTION_CODE='SOISS' THEN sum(ITH.QUANTITY) else 0  END  )
                    - (CASE WHEN ITH.TRANSACTION_CODE='UNISS' THEN sum(ITH.QUANTITY) else 0 END  ) issue_Qty, ITH.LOT_BATCH_NO
 from 
(
    select ".
    '
    s."CF$_CUSTOMER_NAME" cust_name,so_po1.SHOP_ORDER_NO,
    s."CF$_CUSTOMER_DATE" CD_DATE,s.NEED_DATE PD_DATE,
    "CF$_ORDER_QTY" order_qty,
    C_Manuf_Info1_API.Get_Info_Description@prod(so.INFO1) part_element,
    so.PART_NO,
    pol.VENDOR_NO Supplier_ID,ifsapp.SUPPLIER_INFO_API.GET_NAME@prod(pol.VENDOR_NO) SUPPLIER_NAME ,
    so_po.PO_NO,    BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY,     pol.BUY_UNIT_MEAS,
    so_po.REQUIRED_QTY SO_REQUIRED_QTY,    so_po.ALLOCATED_QTY SO_ALLOCATED_QTY,
    so_po.BALANCE_QTY SO_BALANCE_QTY,    IN_FAC_DT_FOR_BALNS_QTY,    IN_TRANSIT_QNTY,
    TENTATIVE_FACT_DLV_DATE,    ACT_DEL_DATE_AT_FACT,    MOS_OF_IN_TRANSIT, '
    ."   
  EX_FACTORY_DATE_PER_PI,
    REV_DELIVERY_DATE,
    so.STATE SO_STATUS
     from
    OMS_SHOP_ORDER_PO_INCLUSION so_po1 
    LEFT OUTER JOIN
     ifsapp.SHOP_MATERIAL_ALLOC_cfv@PROD so
     on so.ORDER_NO =SO_PO1.SHOP_ORDER_NO
    AND so.INFO1 in('11','12','13','14','15','21','101','102','109','112','27')
    LEFT OUTER JOIN 
    OMS_SHOP_ORDER_PO_INCLUSION so_po
    on SO_PO.SHOP_ORDER_NO=so.ORDER_NO AND SO_PO.PART_NO=so.PART_NO
    LEFT OUTER JOIN 
    SHOP_ord_cfv@PROD s
    ON s.ORDER_NO= SO_PO1.SHOP_ORDER_NO    
    LEFT OUTER JOIN 
    ifsapp.PURCHASE_ORDER_LINE_PART@PROD pol
    on SO_PO.PO_NO=pol.ORDER_NO AND so_po.LINE_NO=pol.LINE_NO AND so_po.RELEASE_NO=pol.RELEASE_NO
    LEFT OUTER JOIN
     ifsapp.C_APEX_PO_VISIBILITY@PROD po
     on SO_PO.PO_NO=po.ORDER_NO AND so_po.LINE_NO=po.LINE_NO AND so_po.RELEASE_NO=po.RELEASE_NO
) x
 left outer join 
  INVENTORY_TRANSACTION_HIST2@prod ith
  on   ITH.CONTRACT='UNIT1' and ITH.TRANSACTION_CODE in('SOISS','UNISS')  AND x.SHOP_ORDER_NO=ith.ORDER_NO AND x.PART_NO= ITH.PART_NO
  GROUP BY  x.cust_name, x.shop_order_no, x.cd_date, x.pd_date, x.order_qty, x.part_element, x.part_element, x.part_no, x.SUPPLIER_NAME, x.po_no, x.po_quantity, x.buy_unit_meas,
x.SO_REQUIRED_QTY,x.SO_ALLOCATED_QTY,x.SO_BALANCE_QTY, x.IN_FAC_DT_FOR_BALNS_QTY, x.IN_TRANSIT_QNTY, x.TENTATIVE_FACT_DLV_DATE,
x.ACT_DEL_DATE_AT_FACT,    x.MOS_OF_IN_TRANSIT,  x.EX_FACTORY_DATE_PER_PI,    x.REV_DELIVERY_DATE, x.SO_STATUS, ITH.LOT_BATCH_NO, ITH.TRANSACTION_CODE
  ) y
  GROUP BY 
  
  cust_name, shop_order_no, cd_date, pd_date, order_qty, part_element,  part_no, SUPPLIER_NAME, po_no, po_quantity, buy_unit_meas,
SO_REQUIRED_QTY,SO_ALLOCATED_QTY,SO_BALANCE_QTY, IN_FAC_DT_FOR_BALNS_QTY, IN_TRANSIT_QNTY,TENTATIVE_FACT_DLV_DATE,
ACT_DEL_DATE_AT_FACT,    MOS_OF_IN_TRANSIT,  EX_FACTORY_DATE_PER_PI,    REV_DELIVERY_DATE, SO_STATUS
ORDER BY shop_order_no";



$q="SELECT cust_name, shop_order_no, cd_date, pd_date, order_qty, part_element, part_no, SUPPLIER_NAME, po_no, po_quantity, buy_unit_meas, 
SO_REQUIRED_QTY,SO_ALLOCATED_QTY,SO_BALANCE_QTY,
IN_FAC_DT_FOR_BALNS_QTY, IN_TRANSIT_QNTY,TENTATIVE_FACT_DLV_DATE, ACT_DEL_DATE_AT_FACT, MOS_OF_IN_TRANSIT, EX_FACTORY_DATE_PER_PI,  REV_DELIVERY_DATE, 
 SO_STATUS,
 sum(issue_Qty) issue_Qty, LISTAGG(CASE WHEN ROWNUM <=20000 THEN LOT_BATCH_NO ELSE NULL END,',') 
 WITHIN GROUP (ORDER BY LOT_BATCH_NO) LOT_BATCH_NO FROM
  (
   select x.cust_name, x.shop_order_no, x.cd_date, x.pd_date, x.order_qty, x.part_element, x.part_no, x.SUPPLIER_NAME, x.po_no, x.po_quantity, x.buy_unit_meas, x.SO_REQUIRED_QTY,x.SO_ALLOCATED_QTY
  ,x.SO_BALANCE_QTY,
  
   x.IN_FAC_DT_FOR_BALNS_QTY, x.IN_TRANSIT_QNTY, x.TENTATIVE_FACT_DLV_DATE, x.ACT_DEL_DATE_AT_FACT, x.MOS_OF_IN_TRANSIT, x.EX_FACTORY_DATE_PER_PI  , x.REV_DELIVERY_DATE,
  
    x.SO_STATUS, 
  (CASE WHEN ITH.TRANSACTION_CODE='SOISS' THEN sum(ITH.QUANTITY) else 0 END ) - (CASE WHEN ITH.TRANSACTION_CODE='UNISS' THEN sum(ITH.QUANTITY) else 0 END ) issue_Qty, 
  ITH.LOT_BATCH_NO from "
  .'
  ( Select s."CF$_CUSTOMER_NAME" cust_name,so_po.SHOP_ORDER_NO, s."CF$_CUSTOMER_DATE" CD_DATE,s.NEED_DATE PD_DATE, "CF$_ORDER_QTY" order_qty,'.
  "
   C_Manuf_Info1_API.Get_Info_Description@prod(so.INFO1) part_element, so.PART_NO, pol.VENDOR_NO Supplier_ID,ifsapp.SUPPLIER_INFO_API.GET_NAME@prod(pol.VENDOR_NO) SUPPLIER_NAME ,
    so_po.PO_NO, BUY_QTY_DUE*POL.CONV_FACTOR PO_QUANTITY, pol.BUY_UNIT_MEAS, so_po.REQUIRED_QTY SO_REQUIRED_QTY, so_po.ALLOCATED_QTY SO_ALLOCATED_QTY, 
    so_po.BALANCE_QTY SO_BALANCE_QTY, 
    
    IN_FAC_DT_FOR_BALNS_QTY, IN_TRANSIT_QNTY, TENTATIVE_FACT_DLV_DATE, ACT_DEL_DATE_AT_FACT, MOS_OF_IN_TRANSIT    , EX_FACTORY_DATE_PER_PI, REV_DELIVERY_DATE, 
    
    so.STATE SO_STATUS
     from OMS_SHOP_ORDER_PO_INCLUSION so_po
     LEFT OUTER JOIN ifsapp.SHOP_MATERIAL_ALLOC_cfv@PROD so on so.ORDER_NO =SO_PO.SHOP_ORDER_NO   AND SO_PO.PART_NO=so.PART_NO    AND so.INFO1 in('11','12','13','14','15','21','101','102','109','112','27') 
     
     
     LEFT OUTER JOIN SHOP_ord_cfv@PROD s ON s.ORDER_NO= SO_PO.SHOP_ORDER_NO 
     LEFT OUTER JOIN ifsapp.PURCHASE_ORDER_LINE_PART@PROD pol on SO_PO.PO_NO=pol.ORDER_NO AND so_po.LINE_NO=pol.LINE_NO AND so_po.RELEASE_NO=pol.RELEASE_NO
     
     LEFT OUTER JOIN ifsapp.C_APEX_PO_VISIBILITY@PROD po on SO_PO.PO_NO=po.ORDER_NO AND so_po.LINE_NO=po.LINE_NO AND so_po.RELEASE_NO=po.RELEASE_NO 
     
     WHERE upper(so_po.USER_ID)='$user'  
     ) x 
     left outer join INVENTORY_TRANSACTION_HIST2@prod ith on ITH.CONTRACT='UNIT1' and ITH.TRANSACTION_CODE in('SOISS','UNISS') AND x.SHOP_ORDER_NO=ith.ORDER_NO AND x.PART_NO= ITH.PART_NO
      GROUP BY x.cust_name, x.shop_order_no, x.cd_date, x.pd_date, x.order_qty, x.part_element, x.part_element, x.part_no, x.SUPPLIER_NAME, x.po_no, x.po_quantity, x.buy_unit_meas,
       x.SO_REQUIRED_QTY,x.SO_ALLOCATED_QTY,x.SO_BALANCE_QTY,
     
      x.IN_FAC_DT_FOR_BALNS_QTY, x.IN_TRANSIT_QNTY, x.TENTATIVE_FACT_DLV_DATE, x.ACT_DEL_DATE_AT_FACT,        x.MOS_OF_IN_TRANSIT, x.EX_FACTORY_DATE_PER_PI, x.REV_DELIVERY_DATE,
      
         x.SO_STATUS, ITH.LOT_BATCH_NO, ITH.TRANSACTION_CODE
         )         y
          GROUP BY cust_name, shop_order_no, cd_date, pd_date, order_qty, part_element, part_no, SUPPLIER_NAME, po_no, po_quantity, buy_unit_meas, SO_REQUIRED_QTY,SO_ALLOCATED_QTY,SO_BALANCE_QTY,
           
           IN_FAC_DT_FOR_BALNS_QTY, IN_TRANSIT_QNTY,TENTATIVE_FACT_DLV_DATE, ACT_DEL_DATE_AT_FACT, MOS_OF_IN_TRANSIT, EX_FACTORY_DATE_PER_PI, REV_DELIVERY_DATE,
           
            SO_STATUS
 ORDER BY shop_order_no";

  $file_name="Shop order with Major Material & PO status";


        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']=$file_name;
        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;
        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";


?>

   <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Shop Order Major Material Excel Download</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="widget">
                                <div class="widget-title">
                                    <a href="home_ib.php?m=shop_order_major_material_po" class="btn"><i class="fa fa-arrow-left"></i> Back to Search</a>

                                    <a href="write_excel_conn.php" class="btn btn-primary btn-lg pull-right">Download Excel Details</a>
                                </div>
                                <div class="padded">
                                    <table class="table table-bordered table-condensed">
                                        <thead>
                                            <tr>
                                                <td> cust name</td>
                                                <td> shop order no</td>
                                                <td> cd date</td>
                                                <td> pd date</td>
                                                <td> part no</td>
                                                <td> po no</td>
                                                <td> totalQty</td>
                                                <td> required qty</td>
                                                <td> allocated qty</td>
                                                <td> balance qty</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    <?php echo $tbody; ?>    
                                        </tbody>
                                    </table>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<?php

        

}




function allocated_po_so_qty(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>INCLUTED SHOP ORDER QTY AND PO REQUIRED QTY</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        
                                        <label>CD Date</label>  
                                        <input type="text" class="datepicker input-small" name="date_from" placeholder="Date From">
                                        <input type="text" class="datepicker input-small" name="date_to" placeholder="Date To">
                                         
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="allocated_po_so_qty_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <?php

}

function allocated_po_so_qty_submit(){

    include "admin/connection.php";

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    $sql="SELECT PART_NO, SUM(PO_QUANTITY) PO_QUANTITY, BUY_UNIT_MEAS, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, INVENTORY_PART_API.Get_Unit_Meas@prod('UNIT1',part_no) UOM
        FROM (
            select PART_NO, PO_NO, PO_QUANTITY, BUY_UNIT_MEAS, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY  from SO_WISE_PO_VISIBILITY_IB
            WHERE CD_DATE between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd')
            GROUP BY PART_NO, PO_NO, PO_QUANTITY, BUY_UNIT_MEAS
            ) x WHERE PART_NO is not null
        GROUP BY PART_NO,BUY_UNIT_MEAS";

    $param="CD Date between ".$date_from."  AND ".$date_to;

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('allocated po so qty');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";  

    $r=odbc_exec($conn_rpt_app, $sql);

   



    ?>

          <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>INCLUTED SHOP ORDER QTY AND PO REQUIRED QTY</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        
                                        <label>CD Date</label>  
                                        <input type="text" class="datepicker input-small" name="date_from" placeholder="Date From">
                                        <input type="text" class="datepicker input-small" name="date_to" placeholder="Date To">
                                         
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="allocated_po_so_qty_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-9">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                    </div>
                                    <div class="padded">
                                        
                                       <?php  odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>


<?php





}



/**
CUSTOMER ORDER co VS PURCHASE ORDER po QUANTITY
Author: abid
date: 29 09 2019
**/


function co_vs_ps_qty(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>CO vs PO Report (Visibility of RM for SO)</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php" id="co_vs_ps_qty_search_form">
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <label><input type="radio" name="criteria" id="rb_date" checked="checked" value="cd_date"> CD Date</label>  
                                        <input type="text" class="datepicker input-small" name="date_from" id="date_from" placeholder="Date From">
                                        <input type="text" class="datepicker input-small" name="date_to" id="date_to" placeholder="Date To"> 

                                        <label><input type="radio" name="criteria" id="rb_season" value="season"> Season</label>
                                        <select name="ord_season" class="input-mini">
                                            <option>AW</option>
                                            <option>SS</option>
                                        </select>
                                        <select name="ord_season_year"  class="input-mini">
                                            <?php
                                            for($i=(date("y")+1);$i>14;$i--){
                                                echo '<option>'.$i.'</option>';
                                            }
                                            ?>
                                        </select>
                                         
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="co_vs_ps_qty_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script type="text/javascript">
            
            $(document).ready(function(){
                $("#co_vs_ps_qty_search_form").on("submit",function(){

                    if($('#rb_date').is(':checked'))
                     {
                        if($("#date_to").val()=="" || $("#date_from").val()==""){
                            alert("Date can not be blank");
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                })
            })
        </script>


    <?php

}

function co_vs_ps_qty_submit(){

    include "admin/connection.php";

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    $ord_season_year=$_POST["ord_season_year"];
    $ord_season=$_POST["ord_season"];

    $season=$ord_season.$ord_season_year;

    $criteria=$_POST["criteria"];

    if($criteria=="cd_date"){


    //As per query,Pull Data from IFS and push to OMS

/*    $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
    and pol.DATE_ENTERED between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd') and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS";*/


     $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
    and pol.DATE_ENTERED between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd')  and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO
    AND ((POL.PART_NO like '01-%' or POL.PART_NO like '02-%') or (POL.PART_NO like '03-%' or POL.PART_NO like '27-%'))
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS
    union all
    (
select    A.PART_NO, A.SEASON,A.BUY_QTY_DUE,A.INVENTORY_QTY,A.INVENTORY_CONV_FACT,A.INVENTORY_QTY_UOM,A.BUY_UNIT_MEAS
from (
 select   pol.PART_NO, substr(POL.ORDER_NO,1,4) SEASON, 
sum(POL.BUY_QTY_DUE) BUY_QTY_DUE , 
sum(POL.REVISED_QTY) INVENTORY_QTY, pol.CONV_FACTOR INVENTORY_CONV_FACT, pol.UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS
 from
  PURCHASE_ORDER_LINE_PART pol  
 where  
   pol.CONTRACT ='UNIT1' and POL.VENDOR_NO ='U1SATL2'
 and pol.DATE_ENTERED between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd') 
 and pol.OBJSTATE <> 'Cancelled'
  
group by pol.PART_NO,  pol.CONV_FACTOR  , pol.UNIT_MEAS  , POL.BUY_UNIT_MEAS, substr(POL.ORDER_NO,1,4) 
) A where A.SEASON like 'AW%' or A.SEASON like 'SS%'
AND ((a.PART_NO like '01-%' or a.PART_NO like '02-%') or (a.PART_NO like '03-%' or a.PART_NO like '27-%'))
    ) ";


    $f=odbc_exec($conn_ifs,$sql_ifs);

    $user_id=$_SESSION["SESS_MEMBER_ID"];

    odbc_exec($conn_db, "DELETE FROM [tmp_po_part_quantity_for_report] WHERE user_id='$user_id'");

    while (odbc_fetch_row($f)) {
        $PART_NO=odbc_result($f,"PART_NO");
        $BUY_QTY_DUE=odbc_result($f,"BUY_QTY_DUE");
        $INVENTORY_QTY=odbc_result($f,"INVENTORY_QTY");
        $INVENTORY_CONV_FACT=odbc_result($f,"INVENTORY_CONV_FACT");
        $INVENTORY_QTY_UOM=odbc_result($f,"INVENTORY_QTY_UOM");
        $BUY_UNIT_MEAS=odbc_result($f,"BUY_UNIT_MEAS");
        $SEASON=odbc_result($f,"SEASON");

        $val="('$PART_NO',$BUY_QTY_DUE,$INVENTORY_QTY,$INVENTORY_CONV_FACT,'$INVENTORY_QTY_UOM','$BUY_UNIT_MEAS','$user_id','$SEASON')";

        odbc_exec($conn_db, "INSERT INTO tmp_po_part_quantity_for_report (PART_NO,BUY_QTY_DUE,INVENTORY_QTY,INVENTORY_CONV_FACT,INVENTORY_QTY_UOM,BUY_UNIT_MEAS,user_id,SEASON) VALUES $val");
        
    }


    $SQL="SELECT co.SEASON,co.PART_NO, co.CO_QUANTITY, po.BUY_QTY_DUE PO_QUANTITY, po.BUY_UNIT_MEAS PO_UOM, po.INVENTORY_QTY, po.INVENTORY_QTY_UOM INVENTORY_UOM FROM
       (SELECT b.MATERIAL PART_NO, sum(b.quantity*o.totalqty) CO_QUANTITY,
       (o.ord_season+CONVERT(varchar(10),o.ord_season_year)) SEASON
        from view_im_order_with_sample o left outer join tbl_bom b
       on o.bom_no=b.bom_no
       WHERE o.cd_date between '$date_from' AND '$date_to' and isnull(b.MATERIAL,'')<>''
       AND (b.MATERIAL like '01%' OR b.MATERIAL like '02%' OR b.MATERIAL like '03%' OR b.MATERIAL like '27%')
       group by b.MATERIAL, o.ord_season, o.ord_season_year )
       co
       LEFT OUTER JOIN tmp_po_part_quantity_for_report po 
       ON co.PART_NO=po.PART_NO AND co.SEASON=po.SEASON and po.USER_ID='$user_id'
       order by co.PART_NO";

$param="CD Date between ".$date_from."  AND ".$date_to;

   }else if($criteria=='season'){


   $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
    and 
    pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO AND upper(PAI.NOTE1)='$season'
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS";


    $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
     AND upper(PAI.NOTE1)='$season' 
      and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO 
    AND ((POL.PART_NO like '01-%' or POL.PART_NO like '02-%') or (POL.PART_NO like '03-%' or POL.PART_NO like '27-%'))
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS
    union all
    (
select    A.PART_NO, A.SEASON,A.BUY_QTY_DUE,A.INVENTORY_QTY,A.INVENTORY_CONV_FACT,A.INVENTORY_QTY_UOM,A.BUY_UNIT_MEAS
from (
 select   pol.PART_NO, substr(POL.ORDER_NO,1,4) SEASON, 
sum(POL.BUY_QTY_DUE) BUY_QTY_DUE , 
sum(POL.REVISED_QTY) INVENTORY_QTY, pol.CONV_FACTOR INVENTORY_CONV_FACT, pol.UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS 
 from
  PURCHASE_ORDER_LINE_PART pol  
 where  
   pol.CONTRACT ='UNIT1' and POL.VENDOR_NO ='U1SATL2'
 and pol.OBJSTATE <> 'Cancelled'
 AND ((POL.PART_NO like '01-%' or POL.PART_NO like '02-%') or (POL.PART_NO like '03-%' or POL.PART_NO like '27-%'))
  
group by pol.PART_NO,  pol.CONV_FACTOR  , pol.UNIT_MEAS  , POL.BUY_UNIT_MEAS, substr(POL.ORDER_NO,1,4) 
) A where A.SEASON='$season'
AND ((a.PART_NO like '01-%' or a.PART_NO like '02-%') or (a.PART_NO like '03-%' or a.PART_NO like '27-%'))
    ) ";





    $f=odbc_exec($conn_ifs,$sql_ifs);

    $user_id=$_SESSION["SESS_MEMBER_ID"];

    odbc_exec($conn_db, "DELETE FROM [tmp_po_part_quantity_for_report] WHERE user_id='$user_id'");

    while (odbc_fetch_row($f)) {
        $PART_NO=odbc_result($f,"PART_NO");
        $BUY_QTY_DUE=odbc_result($f,"BUY_QTY_DUE");
        $INVENTORY_QTY=odbc_result($f,"INVENTORY_QTY");
        $INVENTORY_CONV_FACT=odbc_result($f,"INVENTORY_CONV_FACT");
        $INVENTORY_QTY_UOM=odbc_result($f,"INVENTORY_QTY_UOM");
        $BUY_UNIT_MEAS=odbc_result($f,"BUY_UNIT_MEAS");
        $SEASON=odbc_result($f,"SEASON");

        $val="('$PART_NO',$BUY_QTY_DUE,$INVENTORY_QTY,$INVENTORY_CONV_FACT,'$INVENTORY_QTY_UOM','$BUY_UNIT_MEAS','$user_id','$SEASON')";

        odbc_exec($conn_db, "INSERT INTO tmp_po_part_quantity_for_report (PART_NO,BUY_QTY_DUE,INVENTORY_QTY,INVENTORY_CONV_FACT,INVENTORY_QTY_UOM,BUY_UNIT_MEAS,user_id,SEASON) VALUES $val");
        
    }


    $SQL="SELECT co.SEASON, co.PART_NO, round(co.CO_QUANTITY,2) CO_QUANTITY, po.BUY_QTY_DUE PO_QUANTITY, po.BUY_UNIT_MEAS PO_UOM, po.INVENTORY_QTY, po.INVENTORY_QTY_UOM INVENTORY_UOM FROM
       (SELECT b.MATERIAL PART_NO, sum(b.quantity*o.totalqty) CO_QUANTITY,
       ord_season+CONVERT(varchar(10),o.ord_season_year) SEASON
        from view_im_order_with_sample o left outer join tbl_bom b
       on o.bom_no=b.bom_no
       WHERE (b.MATERIAL like '01%' OR b.MATERIAL like '02%' OR b.MATERIAL like '03%' OR b.MATERIAL like '27%')
       AND o.ord_season='$ord_season' AND o.ord_season_year=$ord_season_year
       group by b.MATERIAL, ord_season, ord_season_year)
       co
       LEFT OUTER JOIN tmp_po_part_quantity_for_report po 
       ON co.PART_NO=po.PART_NO AND co.SEASON=po.SEASON AND co.SEASON=po.SEASON and po.USER_ID='$user_id'
       
       order by co.PART_NO";


       $param="SEASON ".$season;
        
    }



/*

    $sql="SELECT PART_NO, SUM(PO_QUANTITY) PO_QUANTITY, BUY_UNIT_MEAS, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, INVENTORY_PART_API.Get_Unit_Meas@prod('UNIT1',part_no) UOM
        FROM (
            select PART_NO, PO_NO, PO_QUANTITY, BUY_UNIT_MEAS, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY  from SO_WISE_PO_VISIBILITY_IB
            WHERE CD_DATE between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd')
            GROUP BY PART_NO, PO_NO, PO_QUANTITY, BUY_UNIT_MEAS
            ) x WHERE PART_NO is not null
        GROUP BY PART_NO,BUY_UNIT_MEAS";
*/
    

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('CO vs PO Report (Visibility of RM for SO)');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $SQL;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_db";

    $r=odbc_exec($conn_db, $SQL);

   

    ?>

    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>CO vs PO Report (Visibility of RM for SO)</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php" id="co_vs_ps_qty_search_form">
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <label><input type="radio" name="criteria" id="rb_date" checked="checked" value="cd_date"> CD Date</label>  
                                        <input type="text" class="datepicker input-small" name="date_from" id="date_from" placeholder="Date From">
                                        <input type="text" class="datepicker input-small" name="date_to" id="date_to" placeholder="Date To"> 

                                        <label><input type="radio" name="criteria" id="rb_season" value="season"> Season</label>
                                        <select name="ord_season" class="input-mini">
                                            <option>AW</option>
                                            <option>SS</option>
                                        </select>
                                        <select name="ord_season_year"  class="input-mini">
                                            <?php
                                            for($i=(date("y")+1);$i>14;$i--){
                                                echo '<option>'.$i.'</option>';
                                            }
                                            ?>
                                        </select>
                                         
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="co_vs_ps_qty_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>


                                             <div class="col-md-9">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                        <?php echo $param; ?>
                                    </div>
                                    <div class="padded">
                                        
                                       <?php  odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    
                    </div>
                </div>
            </div>
        </div>

        <script type="text/javascript">
            
            $(document).ready(function(){
                $("#co_vs_ps_qty_search_form").on("submit",function(){

                    if($('#rb_date').is(':checked'))
                     {
                        if($("#date_to").val()=="" || $("#date_from").val()==""){
                            alert("Date can not be blank");
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                })
            })
        </script>



<?php





}




//month wise CO VS PO


function month_wise_co_vs_ps_qty(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Month wise CO vs PO Report (Visibility of RM for SO)</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php" id="month_wise_co_vs_ps_qty_search_form">
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <label><input type="radio" name="criteria" id="rb_date" checked="checked" value="cd_date"> CD Date</label>  
                                        <input type="text" class="datepicker input-small" name="date_from" id="date_from" placeholder="Date From">
                                        <input type="text" class="datepicker input-small" name="date_to" id="date_to" placeholder="Date To"> 

                                        <label><input type="radio" name="criteria" id="rb_season" value="season"> Season</label>
                                        <select name="ord_season" class="input-mini">
                                            <option>AW</option>
                                            <option>SS</option>
                                        </select>
                                        <select name="ord_season_year"  class="input-mini">
                                            <?php
                                            for($i=(date("y")+1);$i>14;$i--){
                                                echo '<option>'.$i.'</option>';
                                            }
                                            ?>
                                        </select>
                                         
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="month_wise_co_vs_ps_qty_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script type="text/javascript">
            
            $(document).ready(function(){
                $("#month_wise_co_vs_ps_qty_search_form").on("submit",function(){

                    if($('#rb_date').is(':checked'))
                     {
                        if($("#date_to").val()=="" || $("#date_from").val()==""){
                            alert("Date can not be blank");
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                })
            })
        </script>


    <?php

}

function month_wise_co_vs_ps_qty_submit(){

    include "admin/connection.php";

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

    $ord_season_year=$_POST["ord_season_year"];
    $ord_season=$_POST["ord_season"];

    $season=$ord_season.$ord_season_year;

    $criteria=$_POST["criteria"];

    if($criteria=="cd_date"){


    //As per query,Pull Data from IFS and push to OMS

   /*
    $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS, to_char(pol.DATE_ENTERED,'yyyy-mm')||'-01' DATE_ENTERED from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
    and pol.DATE_ENTERED between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd') and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS, to_char(DATE_ENTERED,'yyyy-mm')";
    */


    $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS, to_char(pol.DATE_ENTERED,'yyyy-mm')||'-01' DATE_ENTERED from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
    and pol.DATE_ENTERED between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd')  and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS, to_char(DATE_ENTERED,'yyyy-mm')
    union all
    (
select    A.PART_NO, A.SEASON,A.BUY_QTY_DUE,A.INVENTORY_QTY,A.INVENTORY_CONV_FACT,A.INVENTORY_QTY_UOM,A.BUY_UNIT_MEAS,A.DATE_ENTERED
from (
 select   pol.PART_NO, substr(POL.ORDER_NO,1,4) SEASON, 
sum(POL.BUY_QTY_DUE) BUY_QTY_DUE , 
sum(POL.REVISED_QTY) INVENTORY_QTY, pol.CONV_FACTOR INVENTORY_CONV_FACT, pol.UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS, to_char(pol.DATE_ENTERED,'yyyy-mm')||'-01' DATE_ENTERED 
 from
  PURCHASE_ORDER_LINE_PART pol  
 where  
   pol.CONTRACT ='UNIT1' and POL.VENDOR_NO ='U1SATL2'
 and pol.DATE_ENTERED between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd') 
 and pol.OBJSTATE <> 'Cancelled'
  
group by pol.PART_NO,  pol.CONV_FACTOR  , pol.UNIT_MEAS  , POL.BUY_UNIT_MEAS, to_char(DATE_ENTERED,'yyyy-mm'), substr(POL.ORDER_NO,1,4) 
) A where A.SEASON like 'AW%' or A.SEASON like 'SS%'
AND ((a.PART_NO like '01-%' or a.PART_NO like '02-%') or (a.PART_NO like '03-%' or a.PART_NO like '27-%'))
    ) ";


    $f=odbc_exec($conn_ifs,$sql_ifs);

    $user_id=$_SESSION["SESS_MEMBER_ID"];

    odbc_exec($conn_db, "DELETE FROM [tmp_po_part_quantity_for_report] WHERE user_id='$user_id'");

    while (odbc_fetch_row($f)) {
        $PART_NO=odbc_result($f,"PART_NO");
        $BUY_QTY_DUE=odbc_result($f,"BUY_QTY_DUE");
        $INVENTORY_QTY=odbc_result($f,"INVENTORY_QTY");
        $INVENTORY_CONV_FACT=odbc_result($f,"INVENTORY_CONV_FACT");
        $INVENTORY_QTY_UOM=odbc_result($f,"INVENTORY_QTY_UOM");
        $BUY_UNIT_MEAS=odbc_result($f,"BUY_UNIT_MEAS");
        $SEASON=odbc_result($f,"SEASON");
        $DATE_ENTERED=date("Y-m-d",strtotime(odbc_result($f,"DATE_ENTERED")));

        $val="('$PART_NO',$BUY_QTY_DUE,$INVENTORY_QTY,$INVENTORY_CONV_FACT,'$INVENTORY_QTY_UOM','$BUY_UNIT_MEAS','$user_id','$SEASON','$DATE_ENTERED')";

        odbc_exec($conn_db, "INSERT INTO tmp_po_part_quantity_for_report (PART_NO,BUY_QTY_DUE,INVENTORY_QTY,INVENTORY_CONV_FACT,INVENTORY_QTY_UOM,BUY_UNIT_MEAS,user_id,SEASON,DATE_ENTERED) VALUES $val");
        
    }


    $SQL="SELECT PART_NO, SUM(CO_QUANTITY) CO_QUANTITY, SUM(PO_QUANTITY) PO_QUANTITY,UOM,
     DATENAME(month,mon)+'-'+convert(nvarchar(10),YEAR(mon)) Month_Year
       FROM (
       SELECT b.MATERIAL PART_NO, sum(b.quantity*o.totalqty) CO_QUANTITY, 0 PO_QUANTITY, b.UOM,
       (o.ord_season+CONVERT(varchar(10),o.ord_season_year)) SEASON,  DATEADD(MONTH,DATEDIFF(MONTH,0,CD_DATE),0) mon
        from view_im_order_with_sample o left outer join tbl_bom b
       on o.bom_no=b.bom_no
       WHERE o.cd_date between '$date_from' AND '$date_to' and isnull(b.MATERIAL,'')<>''
       AND (b.MATERIAL like '01%' OR b.MATERIAL like '02%' OR b.MATERIAL like '03%' OR b.MATERIAL like '27%')
       group by b.MATERIAL,b.UOM, o.ord_season, o.ord_season_year, DATEADD(MONTH,DATEDIFF(MONTH,0,CD_DATE),0)
       union all
       SELEct  PART_NO, 0 CO_QUANTITY, INVENTORY_QTY PO_QUANTITY, INVENTORY_QTY_UOM UOM, SEASON,  DATE_ENTERED MON
       from tmp_po_part_quantity_for_report 
       WHERE USER_ID='$user_id'
        AND ((PART_NO like '01-%' or PART_NO like '02-%') or (PART_NO like '03-%' or PART_NO like '27-%'))
       ) x
       group by PART_NO,MON,UOM
       ORDER BY PART_NO ,MON";

    $param="CD Date between ".$date_from."  AND ".$date_to;

   }else if($criteria=='season'){

    /* $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS, to_char(pol.DATE_ENTERED,'yyyy-mm')||'-01' DATE_ENTERED from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
     and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO AND upper(PAI.NOTE1)='$season'
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS, to_char(DATE_ENTERED,'yyyy-mm')";

*/



    $sql_ifs="SELECT pol.PART_NO, PAI.NOTE1 SEASON, sum(BUY_QTY_DUE) BUY_QTY_DUE , sum(REVISED_QTY) INVENTORY_QTY, CONV_FACTOR INVENTORY_CONV_FACT, UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS, to_char(pol.DATE_ENTERED,'yyyy-mm')||'-01' DATE_ENTERED from PURCHASE_ORDER_LINE_PART pol,
        PURCH_ADDITIONAL_INFO PAI
     where pol.CONTRACT ='UNIT1' and POL.VENDOR_NO like'U1SI%'  
     AND upper(PAI.NOTE1)='$season' 
      and pol.OBJSTATE <> 'Cancelled'
    AND PAI.ORDER_NO=POL.ORDER_NO 
    group by pol.PART_NO, PAI.NOTE1, CONV_FACTOR  , UNIT_MEAS  , POL.BUY_UNIT_MEAS, to_char(DATE_ENTERED,'yyyy-mm')
    union all
    (
select    A.PART_NO, A.SEASON,A.BUY_QTY_DUE,A.INVENTORY_QTY,A.INVENTORY_CONV_FACT,A.INVENTORY_QTY_UOM,A.BUY_UNIT_MEAS,A.DATE_ENTERED
from (
 select   pol.PART_NO, substr(POL.ORDER_NO,1,4) SEASON, 
sum(POL.BUY_QTY_DUE) BUY_QTY_DUE , 
sum(POL.REVISED_QTY) INVENTORY_QTY, pol.CONV_FACTOR INVENTORY_CONV_FACT, pol.UNIT_MEAS INVENTORY_QTY_UOM, POL.BUY_UNIT_MEAS, to_char(pol.DATE_ENTERED,'yyyy-mm')||'-01' DATE_ENTERED 
 from
  PURCHASE_ORDER_LINE_PART pol  
 where  
   pol.CONTRACT ='UNIT1' and POL.VENDOR_NO ='U1SATL2'
 and pol.OBJSTATE <> 'Cancelled'
  
group by pol.PART_NO,  pol.CONV_FACTOR  , pol.UNIT_MEAS  , POL.BUY_UNIT_MEAS, to_char(DATE_ENTERED,'yyyy-mm'), substr(POL.ORDER_NO,1,4) 
) A where A.SEASON='$season'
AND ((a.PART_NO like '01-%' or a.PART_NO like '02-%') or (a.PART_NO like '03-%' or a.PART_NO like '27-%'))
    ) ";


    $f=odbc_exec($conn_ifs,$sql_ifs);

    $user_id=$_SESSION["SESS_MEMBER_ID"];

    odbc_exec($conn_db, "DELETE FROM [tmp_po_part_quantity_for_report] WHERE user_id='$user_id'");

    while (odbc_fetch_row($f)) {
        $PART_NO=odbc_result($f,"PART_NO");
        $BUY_QTY_DUE=odbc_result($f,"BUY_QTY_DUE");
        $INVENTORY_QTY=odbc_result($f,"INVENTORY_QTY");
        $INVENTORY_CONV_FACT=odbc_result($f,"INVENTORY_CONV_FACT");
        $INVENTORY_QTY_UOM=odbc_result($f,"INVENTORY_QTY_UOM");
        $BUY_UNIT_MEAS=odbc_result($f,"BUY_UNIT_MEAS");
        $SEASON=odbc_result($f,"SEASON");
        $DATE_ENTERED=date("Y-m-d",strtotime(odbc_result($f,"DATE_ENTERED")));

        $val="('$PART_NO',$BUY_QTY_DUE,$INVENTORY_QTY,$INVENTORY_CONV_FACT,'$INVENTORY_QTY_UOM','$BUY_UNIT_MEAS','$user_id','$SEASON','$DATE_ENTERED')";

        odbc_exec($conn_db, "INSERT INTO tmp_po_part_quantity_for_report (PART_NO,BUY_QTY_DUE,INVENTORY_QTY,INVENTORY_CONV_FACT,INVENTORY_QTY_UOM,BUY_UNIT_MEAS,user_id,SEASON,DATE_ENTERED) VALUES $val");
        
    }


    $SQL="SELECT co.SEASON, co.PART_NO, round(co.CO_QUANTITY,2) CO_QUANTITY, po.BUY_QTY_DUE PO_QUANTITY, po.BUY_UNIT_MEAS PO_UOM, po.INVENTORY_QTY, po.INVENTORY_QTY_UOM INVENTORY_UOM FROM
       (SELECT b.MATERIAL PART_NO, sum(b.quantity*o.totalqty) CO_QUANTITY,
       ord_season+CONVERT(varchar(10),o.ord_season_year) SEASON
        from view_im_order_with_sample o left outer join tbl_bom b
       on o.bom_no=b.bom_no
       WHERE (b.MATERIAL like '01%' OR b.MATERIAL like '02%' OR b.MATERIAL like '03%' OR b.MATERIAL like '27%')
       AND o.ord_season='$ord_season' AND o.ord_season_year=$ord_season_year
       group by b.MATERIAL, ord_season, ord_season_year)
       co
       LEFT OUTER JOIN tmp_po_part_quantity_for_report po 
       ON co.PART_NO=po.PART_NO AND co.SEASON=po.SEASON AND co.SEASON=po.SEASON and po.USER_ID='$user_id'
       order by co.PART_NO";


    $SQL="SELECT PART_NO, SUM(CO_QUANTITY) CO_QUANTITY, SUM(PO_QUANTITY) PO_QUANTITY,UOM
    , DATENAME(month,mon)+'-'+convert(nvarchar(10),YEAR(mon)) Month_Year
       FROM (
       SELECT b.MATERIAL PART_NO, sum(b.quantity*o.totalqty) CO_QUANTITY, 0 PO_QUANTITY, b.UOM,
       (o.ord_season+CONVERT(varchar(10),o.ord_season_year)) SEASON,  DATEADD(MONTH,DATEDIFF(MONTH,0,CD_DATE),0) mon
        from view_im_order_with_sample o left outer join tbl_bom b
       on o.bom_no=b.bom_no
       WHERE isnull(b.MATERIAL,'')<>''
       AND (b.MATERIAL like '01%' OR b.MATERIAL like '02%' OR b.MATERIAL like '03%' OR b.MATERIAL like '27%')
       AND o.ord_season='$ord_season' AND o.ord_season_year=$ord_season_year
       group by b.MATERIAL,b.UOM, o.ord_season, o.ord_season_year, DATEADD(MONTH,DATEDIFF(MONTH,0,CD_DATE),0)
       union all
       SELEct  PART_NO, 0 CO_QUANTITY, INVENTORY_QTY PO_QUANTITY, INVENTORY_QTY_UOM UOM, SEASON,  DATE_ENTERED MON
       from tmp_po_part_quantity_for_report 
       WHERE USER_ID='$user_id'
       AND ((PART_NO like '01-%' or PART_NO like '02-%') or (PART_NO like '03-%' or PART_NO like '27-%'))
       ) x
       group by PART_NO,MON,UOM
       ORDER BY PART_NO ,MON";


       $param="SEASON ".$season;
        
    }



/*

    $sql="SELECT PART_NO, SUM(PO_QUANTITY) PO_QUANTITY, BUY_UNIT_MEAS, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, INVENTORY_PART_API.Get_Unit_Meas@prod('UNIT1',part_no) UOM
        FROM (
            select PART_NO, PO_NO, PO_QUANTITY, BUY_UNIT_MEAS, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY  from SO_WISE_PO_VISIBILITY_IB
            WHERE CD_DATE between to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd')
            GROUP BY PART_NO, PO_NO, PO_QUANTITY, BUY_UNIT_MEAS
            ) x WHERE PART_NO is not null
        GROUP BY PART_NO,BUY_UNIT_MEAS";
*/
    

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('Month Wise CO vs PO Report (Visibility of RM for SO)');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $SQL;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_db";

    $r=odbc_exec($conn_db, $SQL);

   

    ?>

    <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>Month wise CO vs PO Report (Visibility of RM for SO)</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <form method="post" action="home_ib.php" id="month_wose_co_vs_ps_qty_search_form">
                                <div class="widget">
                                    <div class="widget-title">
                                        
                                    </div>
                                    <div class="padded">
                                        <label><input type="radio" name="criteria" id="rb_date" checked="checked" value="cd_date"> CD Date</label>  
                                        <input type="text" class="datepicker input-small" name="date_from" id="date_from" placeholder="Date From">
                                        <input type="text" class="datepicker input-small" name="date_to" id="date_to" placeholder="Date To"> 

                                        <label><input type="radio" name="criteria" id="rb_season" value="season"> Season</label>
                                        <select name="ord_season" class="input-mini">
                                            <option>AW</option>
                                            <option>SS</option>
                                        </select>
                                        <select name="ord_season_year"  class="input-mini">
                                            <?php
                                            for($i=(date("y")+1);$i>14;$i--){
                                                echo '<option>'.$i.'</option>';
                                            }
                                            ?>
                                        </select>
                                         
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="month_wise_co_vs_ps_qty_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>


                                             <div class="col-md-9">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                        <?php echo $param; ?>
                                    </div>
                                    <div class="padded">
                                        
                                       <?php  odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    
                    </div>
                </div>
            </div>
        </div>

        <script type="text/javascript">
            
            $(document).ready(function(){
                $("#co_vs_ps_qty_search_form").on("submit",function(){

                    if($('#rb_date').is(':checked'))
                     {
                        if($("#date_to").val()=="" || $("#date_from").val()==""){
                            alert("Date can not be blank");
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                })
            })
        </script>



<?php





}



function po_without_co(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>PO Without CO</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        PO Without CO
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                            
                                            <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr> 
                                            <tr>
                                                <th>* PO DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="po_without_co_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <?php

}

function po_without_co_submit(){

    include "admin/connection.php";

    $condition="";

    $part_no=$_POST["part_no"];
    if($part_no!=""){
        $condition.=" AND PO.PART_NO='$part_no'";
    }

    $Supplier_ID=$_POST["Supplier_ID"];
    if($Supplier_ID!=""){
        $condition.=" AND PO.VENDOR_NO='$Supplier_ID'";
    }

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];

           /* 
           $sql="
        SELECT 
        PO.PART_NO,SUM(PO.PO_QTY)PO_QTY,PO.PO_UOM,SUM(PO.PO_QTY*PO.CONV_FACTOR)PO_CONV_QTY,PO.Inv_UOM,SUM(nvl(SO.SO_ALLOCATED_QTY,0)) SO_ALLOCATED_QTY, SUM(nvl(PO.PO_QTY*PO.CONV_FACTOR,0)-nvl(SO.SO_ALLOCATED_QTY,0)) UNALLOCATED_QTY
         from (
        select A.ORDER_NO PO_NO, sum(pol.BUY_QTY_DUE) PO_QTY, A.DATE_ENTERED,A.VENDOR_NO,pol.BUY_UNIT_MEAS PO_UOM,pol.CONV_FACTOR,POL.PART_NO,pol.UNIT_MEAS Inv_UOM   from PURCHASE_ORDER_LINE_PART@prod pol ,
        (select poh.DATE_ENTERED, PO.ORDER_NO,PO.VENDOR_NO  from PURCHASE_ORDER_HIST@prod poh , PURCHASE_ORDER@prod po where POH.HIST_STATE='Planned' and PO.ORDER_NO=POH.ORDER_NO
        and PO.CONTRACT ='UNIT1' and poh.DATE_ENTERED between  to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd') and PO.VENDOR_NO like 'U1SI%'
        ) A where POL.ORDER_NO=A.ORDER_NO and POL.CONTRACT='UNIT1' and pol.STATE in ('Released','Planned','Closed','Received','Arrived')
        and (POL.PART_NO like '01%' or POL.PART_NO like '02%') or  (POL.PART_NO like '03%' or POL.PART_NO like '27%')
        group by A.ORDER_NO, A.DATE_ENTERED,A.VENDOR_NO,pol.BUY_UNIT_MEAS,pol.CONV_FACTOR,POL.PART_NO ,pol.UNIT_MEAS
        ) PO
        LEFT OUTER JOIN 
        SO_WISE_PO_VISIBILITY_IB so on SO.PO_NO=PO.PO_NO AND SO.PART_NO=PO.PART_NO
        WHERE PO.DATE_ENTERED between  to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd')
        $condition
        GROUP BY PO.PART_NO,PO.PO_UOM,PO.CONV_FACTOR,PO.Inv_UOM
        order by  PO.PART_NO
        ";
        */

    $sql="SELECT 
    PO.PART_NO,SUM(PO.PO_QTY)PO_QTY,PO.PO_UOM,SUM(PO.PO_QTY*PO.CONV_FACTOR)PO_CONV_QTY,PO.Inv_UOM,SUM(nvl(SO.SO_ALLOCATED_QTY,0)) SO_ALLOCATED_QTY, 
    SUM(nvl(PO.PO_QTY*PO.CONV_FACTOR,0)-nvl(SO.SO_ALLOCATED_QTY,0)) UNALLOCATED_QTY 
     from (
    select pol.order_no PO_NO, pol.part_no  ,pol.BUY_UNIT_MEAS PO_UOM,pol.CONV_FACTOR,pol.UNIT_MEAS Inv_UOM , sum(pol.BUY_QTY_DUE) PO_QTY  from PURCHASE_ORDER_HIST@prod poh, PURCHASE_ORDER_LINE_PART@prod pol 
     where poh.DATE_ENTERED between  to_date('$date_from','yyyy-mm-dd') AND to_date('$date_to','yyyy-mm-dd') and pol.CONTRACT ='UNIT1'
     and POH.HIST_STATE='Planned' and POL.ORDER_NO=POH.ORDER_NO
     and pol.STATE in ('Released','Planned','Closed','Received','Arrived')
       and ( (POL.PART_NO like '01%' or POL.PART_NO like '02%') or  (POL.PART_NO like '03%' or POL.PART_NO like '27%')) and POL.VENDOR_NO like 'U1SI%'
       --and pol.part_no ='27-30255-PUOTSOL'
       group by pol.part_no  ,pol.BUY_UNIT_MEAS  ,pol.CONV_FACTOR,POL.PART_NO,pol.UNIT_MEAS ,pol.order_no
     
      )PO
    LEFT OUTER JOIN 
    SO_WISE_PO_VISIBILITY_IB so on SO.PO_NO=PO.PO_NO AND SO.PART_NO=PO.PART_NO
    --WHERE  po.part_no='27-30255-PUOTSOL'
    GROUP BY PO.PART_NO,PO.PO_UOM,PO.CONV_FACTOR,PO.Inv_UOM
    order by  PO.PART_NO
    ";

    $param="PO Date between ".$date_from."  AND ".$date_to;

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('allocated po so qty');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";  

    $r=odbc_exec($conn_rpt_app, $sql);

   



    ?>

          <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                     <h4>PO Without CO</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        PO Without CO
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                            
                                            <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr> 
                                            <tr>
                                                <th>* PO DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="po_date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="po_without_co_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-8">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                    </div>
                                    <div class="padded">
                                        
                                       <?php  odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>


<?php

}


//CO vs RM Qty Details



function co_vs_rm_qty_dtls(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>CO vs RM Quantity Details</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                       CO vs RM Quantity Details
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                            <!-- <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                           <!--  
                                            <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr>  -->
                                            <tr>
                                                <th>* CD DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="co_vs_rm_qty_dtls_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <?php

}

function co_vs_rm_qty_dtls_submit(){

    include "admin/connection.php";

    $condition="";

    $part_no=$_POST["part_no"];
    if($part_no!=""){
        $condition.=" AND so_po.PART_NO='$part_no'";
    }

 $po_no=$_POST["po_no"];
    if($po_no!=""){
        $condition.=" AND so_po.PO_NO='$po_no'";
    }
  /*  $Supplier_ID=$_POST["Supplier_ID"];
    if($Supplier_ID!=""){
        $condition.=" AND PO.VENDOR_NO='$Supplier_ID'";
    }*/

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];


    /*$sql="SELECT 
    PO.PART_NO,SUM(PO.PO_QTY)PO_QTY,PO.PO_UOM,SUM(PO.PO_QTY*PO.CONV_FACTOR)PO_CONV_QTY,PO.Inv_UOM,SUM(nvl(SO.SO_ALLOCATED_QTY,0)) SO_ALLOCATED_QTY, 
    SUM(nvl(PO.PO_QTY*PO.CONV_FACTOR,0)-nvl(SO.SO_ALLOCATED_QTY,0)) UNALLOCATED_QTY 
     from (
    select pol.order_no PO_NO, pol.part_no  ,pol.BUY_UNIT_MEAS PO_UOM,pol.CONV_FACTOR,pol.UNIT_MEAS Inv_UOM , sum(pol.BUY_QTY_DUE) PO_QTY  from PURCHASE_ORDER_HIST@prod poh, PURCHASE_ORDER_LINE_PART@prod pol 
     where poh.DATE_ENTERED between  to_date('$date_from','dd/mm/yyyy') AND to_date('$date_to','dd/mm/yyyy') and pol.CONTRACT ='UNIT1'
     and POH.HIST_STATE='Planned' and POL.ORDER_NO=POH.ORDER_NO
     and pol.STATE in ('Released','Planned','Closed','Received','Arrived')
       and ( (POL.PART_NO like '01%' or POL.PART_NO like '02%') or  (POL.PART_NO like '03%' or POL.PART_NO like '27%')) and POL.VENDOR_NO like 'U1SI%'
       --and pol.part_no ='27-30255-PUOTSOL'
       group by pol.part_no  ,pol.BUY_UNIT_MEAS  ,pol.CONV_FACTOR,POL.PART_NO,pol.UNIT_MEAS ,pol.order_no
     
      )PO
    LEFT OUTER JOIN 
    SO_WISE_PO_VISIBILITY_IB so on SO.PO_NO=PO.PO_NO AND SO.PART_NO=PO.PART_NO
    --WHERE  po.part_no='27-30255-PUOTSOL'
    GROUP BY PO.PART_NO,PO.PO_UOM,PO.CONV_FACTOR,PO.Inv_UOM
    order by  PO.PART_NO
    ";*/

    $sql="SELECT distinct  so_po.part_no,so_po.shop_order_no, so.QTY_REQUIRED, PRINT_UNIT, so_po.PO_NO, BUY_UNIT_MEAS,SO_ALLOCATED_QTY
    ,( select   sum(PRN.INV_QTY_ARRIVED) Received_Qty   from PURCHASE_RECEIPT_NEW@PROD prn where PRN.CONTRACT='UNIT1'  
    and prn.STATE='Received' and PRN.PART_NO =so_po.part_no  and  prn.ORDER_NO=so_po.PO_NO) Delivered_Qnty
    , IN_TRANSIT_QNTY, TENTATIVE_FACT_DLV_DATE, PO_BALANCE_QTY, IN_FAC_DT_FOR_BALNS_QTY
     from SO_WISE_PO_VISIBILITY_IB so_po
     left outer join TBL_ORDER_OMS O on o.shop_order_no=so_po.shop_order_no
    LEFT OUTER JOIN
    (select  PART_NO, ORDER_NO, sum(QTY_REQUIRED) QTY_REQUIRED, PRINT_UNIT FROM
         ifsapp.SHOP_MATERIAL_ALLOC_cfv@PROD
         GROUP BY ORDER_NO, PART_NO,PRINT_UNIT ) so
         on so.ORDER_NO =so_po.SHOP_ORDER_NO
         AND so.PART_NO=so_po.PART_NO
        where so_po.part_no is not null AND o.cd_date between to_date('$date_from','yyyy-mm-dd') and  to_date('$date_to','yyyy-mm-dd')  
        $condition
    ";

    $param="CD Date between ".$date_from."  AND ".$date_to;

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('CO vs RM Quantity Details');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";  

    $r=odbc_exec($conn_rpt_app, $sql);

   



    ?>

          <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                     <h4>CO vs RM Quantity Details</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        CO vs RM Quantity Details
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                           <!--  <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                            
                                           <!--  <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr>  -->
                                            <tr>
                                                <th>* PO DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="po_date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="co_vs_rm_qty_dtls_submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-8">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                        <?php $date = new DateTime();
                                        $week = $date->format("W");
                                        echo '<span class="pull-right">Current Week: '.$week.' </span>';
                                        ?>
                                    </div>
                                    <div class="padded">
                                        
                                       <?php 

                                       echo odbcToHTMLTable($r,'class="table table-bordered table-condensed" id="datatable-1"' ,'');

                                     //   odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>


<?php





}
//4.    PO vs CO Summary for In Transit



function PO_vs_CO_Summary_for_Balance_Qty(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>PO vs CO Summary for Balance Qnty</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                       PO vs CO Summary for Balance Qnty
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                            <!-- <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                           <!--  
                                            <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr>  -->
                                            <tr>
                                                <th>* CD DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="PO_vs_CO_Summary_for_Balance_Qty_Submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <?php

}


function PO_vs_CO_Summary_for_Balance_Qty_Submit(){

 include "admin/connection.php";

    $condition="";

    $part_no=$_POST["part_no"];
    if($part_no!=""){
        $condition.=" AND PART_NO='$part_no'";
    }

 $po_no=$_POST["po_no"];
    if($po_no!=""){
        $condition.=" AND PO_NO='$po_no'";
    }
  /*  $Supplier_ID=$_POST["Supplier_ID"];
    if($Supplier_ID!=""){
        $condition.=" AND PO.VENDOR_NO='$Supplier_ID'";
    }*/

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];


    $qTable="(SELECT RM, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, sum(NO_OF_SO) NO_OF_SO, sum(PO_QUANTITY) PO_QUANTITY, IN_FAC_DT_FOR_BALNS_QTY, sum(PO_BALANCE_QTY) PO_BALANCE_QTY
    FROM (
    SELECT  PART_NO RM, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, count(SHOP_ORDER_NO) NO_OF_SO, PO_NO, PO_QUANTITY,
    to_number(to_char(IN_FAC_DT_FOR_BALNS_QTY,'WW')) IN_FAC_DT_FOR_BALNS_QTY,PO_BALANCE_QTY
    FROM SO_WISE_PO_VISIBILITY_IB WHERE PART_NO is not null AND cd_date between to_date('$date_from','yyyy-mm-dd') and  to_date('$date_to','yyyy-mm-dd')  
    $condition
    group by PART_NO, PO_NO, PO_QUANTITY, IN_FAC_DT_FOR_BALNS_QTY,PO_BALANCE_QTY
    )x
    GROUP BY RM, IN_FAC_DT_FOR_BALNS_QTY)";

     $pvt_col_query="SELECT IN_FAC_DT_FOR_BALNS_QTY from $qTable y WHERE IN_FAC_DT_FOR_BALNS_QTY is not null
    group by IN_FAC_DT_FOR_BALNS_QTY
    order by IN_FAC_DT_FOR_BALNS_QTY";

    
    $cols="";

    $c=odbc_exec($conn_rpt_app, $pvt_col_query);

    while (odbc_fetch_row($c)) {
        $cols.="".odbc_result($c, "IN_FAC_DT_FOR_BALNS_QTY").",";
    }

    $cols=rtrim($cols,",");


   $resultQuery="SELECT * from $qTable
                pivot 
                (
                  SUM(PO_BALANCE_QTY)
                   for IN_FAC_DT_FOR_BALNS_QTY in ($cols)
                )";

    
     $param="CD Date between ".$date_from."  AND ".$date_to;

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('PO vs CO Summary for Balance Qnty[Week Wise]');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $resultQuery;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";  


    $rs=odbc_exec($conn_rpt_app, $resultQuery);


   


    ?>

          <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                     <h4>PO vs CO Summary for Balance Qnty</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        PO vs CO Summary for Balance Qnty
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                           <!--  <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                            
                                           <!--  <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr>  -->
                                            <tr>
                                                <th>* PO DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="po_date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="PO_vs_CO_Summary_for_Balance_Qty_Submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-8">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                        <?php $date = new DateTime();
                                        $week = $date->format("W");
                                        echo '<span class="pull-right">Current Week: '.$week.' </span>';
                                        ?>

                                    </div>
                                    <div class="padded">
                                        
                                       <?php 

                                       echo odbcToHTMLTable($rs,'class="table table-bordered table-condensed" id="datatable-1"' ,'');

                                     //   odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php

}


// Balance Quantity End


// IN Transit

function PO_vs_CO_Summary_for_In_Transit(){

    ?>
      <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <h4>PO vs CO Summary for In Transit</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                       PO vs CO Summary for In Transit
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                            <!-- <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                           <!--  
                                            <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr>  -->
                                            <tr>
                                                <th>* CD DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="PO_vs_CO_Summary_for_In_Transit_Submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <?php

}


function PO_vs_CO_Summary_for_In_Transit_Submit(){

 include "admin/connection.php";

    $condition="";

    $part_no=$_POST["part_no"];
    if($part_no!=""){
        $condition.=" AND PART_NO='$part_no'";
    }

 $po_no=$_POST["po_no"];
    if($po_no!=""){
        $condition.=" AND PO_NO='$po_no'";
    }
  /*  $Supplier_ID=$_POST["Supplier_ID"];
    if($Supplier_ID!=""){
        $condition.=" AND PO.VENDOR_NO='$Supplier_ID'";
    }*/

    $date_from=$_POST["date_from"];
    $date_to=$_POST["date_to"];


    $qTable="(SELECT RM, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, sum(NO_OF_SO) NO_OF_SO, sum(PO_QUANTITY) PO_QUANTITY, TENTATIVE_DLV_DATE, sum(IN_TRANSIT_QNTY) IN_TRANSIT_QNTY
    FROM (
    SELECT  PART_NO RM, sum(SO_REQUIRED_QTY) SO_REQUIRED_QTY, count(SHOP_ORDER_NO) NO_OF_SO, PO_NO, PO_QUANTITY,
    to_number(to_char(
    CASE WHEN ACT_DEL_DATE_AT_FACT IS NULL THEN TENTATIVE_FACT_DLV_DATE  ELSE ACT_DEL_DATE_AT_FACT END
    ,'WW')) TENTATIVE_DLV_DATE
    ,IN_TRANSIT_QNTY
    FROM SO_WISE_PO_VISIBILITY_IB WHERE PART_NO is not null AND cd_date between to_date('$date_from','yyyy-mm-dd') and  to_date('$date_to','yyyy-mm-dd')  
    $condition
    group by PART_NO, PO_NO, PO_QUANTITY,IN_TRANSIT_QNTY, ACT_DEL_DATE_AT_FACT,TENTATIVE_FACT_DLV_DATE
    )x
    GROUP BY RM, TENTATIVE_DLV_DATE)";

     $pvt_col_query="SELECT TENTATIVE_DLV_DATE from $qTable y WHERE TENTATIVE_DLV_DATE is not null
    group by TENTATIVE_DLV_DATE
    order by TENTATIVE_DLV_DATE";

    
    $cols="";

    $c=odbc_exec($conn_rpt_app, $pvt_col_query);

    while (odbc_fetch_row($c)) {
        $cols.="".odbc_result($c, "TENTATIVE_DLV_DATE").",";
    }

    $cols=rtrim($cols,",");


    $resultQuery="SELECT * from $qTable
                pivot 
                (
                  SUM(IN_TRANSIT_QNTY)
                   for TENTATIVE_DLV_DATE in ($cols)
                )";

    
     $param="CD Date between ".$date_from."  AND ".$date_to;

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = strtoupper('PO vs CO Summary for In Transit [Week Wise]');
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'PARAMETER'] = $param;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $resultQuery;
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_rpt_app";  


    $rs=odbc_exec($conn_rpt_app, $resultQuery);


   


    ?>

          <div class="sidebar">
            <ul>
                <li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                <div id="load" class="table-responsive"></div>
            </ul>
        </div>
        
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                     <h4>PO vs CO Summary for In Transit</h4>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <form method="post" action="home_ib.php">
                                <div class="widget">
                                    <div class="widget-title">
                                        PO vs CO Summary for In Transit
                                    </div>
                                    <div class="padded">
                                        
                                        <table width="100%">
                                            <!-- <tr>
                                                <th>SITE</th>
                                                <td>
                                                    <select name="site" class="form-control">
                                                        <option>UNIT1</option>
                                                        <option>ATL2</option>
                                                    </select>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PART NO : </th>
                                                <td>
                                                    <input type="text" id="part_no" name="part_no" class="form-control"/>
                                                </td>
                                            </tr>
                                           <!--  <tr>
                                                <th>PART DESCRIPTION : </th>
                                                <td>
                                                    <input type="text" id="part_desc" name="part_desc" class="form-control">
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>PO NO : </th>
                                                <td><input type="text" id="po_no" name="po_no" class="form-control"></td>
                                            </tr>
                                            
                                           <!--  <tr>
                                                <th>SUPPLIER NAME : </th>
                                                <td>
                                                    
                                                    <input type="text" id="cust_code" name="Supplier_ID"  class="form-control"/>
                                                </td>
                                            </tr>  -->
                                            <tr>
                                                <th>* PO DATE : </th>
                                                <td>
                                                    <input type="text" name="date_from" id="date_from" class=" input-small datepicker" required="required"  placeholder="From Date" >
                                                     <input type="text" name="date_to" id="po_date_to" class=" input-small datepicker" required="required" placeholder="To Date" >
                                                </td>
                                            </tr>
                                            
                                            
                                        </table>
                                
                                    </div>
                                    <div class="panel-footer">
                                        <input type="hidden" name="sql" value="PO_vs_CO_Summary_for_In_Transit_Submit">
                                        <button type="submit" name="">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-8">
                             <div class="widget">
                                    <div class="widget-title">
                                        <a class="btn" href="write_excel_conn.php">Download Excel</a>
                                    </div>
                                    <div class="padded">
                                        
                                       <?php 

                                       echo odbcToHTMLTable($rs,'class="table table-bordered table-condensed" id="datatable-1"' ,'');

                                     //   odbc_result_all($r,'class="table table-bordered table-condensed" id="datatable-3"'); ?>
                                         
                                    </div>
                                   
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php

}

?>