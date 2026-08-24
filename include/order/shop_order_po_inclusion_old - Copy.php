    
<?php 

    if(session_id() == '') {
    session_start();
    }


  if(isset($_GET["token"]) && $_GET["token"]=="po_line_shop_order_no_info"){

        include "../../admin/connection.php";

         $PO_NO=$_GET["PO_NO"];
         $LINE_NO=$_GET["LINE_NO"];
         $RELEASE_NO=$_GET["RELEASE_NO"];
            
          $sql="
            select po.PO_NO, po.LINE_NO, po.RELEASE_NO, po.PART_NO, s.shop_order_no, s.apex_sales_part, s.totalQty, b.material, b.materialdesc, b.uom, po.allocated_qty, po.allocation_qty, po.balance_qty,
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

            $shop_order_no=$_GET["shop_order_no"];
            $material=$_GET["material"];
            
           $sql="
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

        $r=odbc_exec($conn_db, $sql);
        $data=array();
        $result=array();
        while (odbc_fetch_row($r)) {
            $data["shop_order_no"]=odbc_result($r, "shop_order_no");
            $data["apex_sales_part"]=odbc_result($r, "apex_sales_part");
            $data["totalQty"]=odbc_result($r, "totalQty");
            $data["material"]=odbc_result($r, "material");
            $data["materialdesc"]=odbc_result($r, "materialdesc");
            $data["uom"]=odbc_result($r, "uom");
            $data["so_required_qty"]=round(odbc_result($r, "so_required_qty"),2);
            $data["allocated_qty"]=round(odbc_result($r, "allocated_qty"),2);
        $result[] = $data;
        }
        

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
                                                    '.odbc_result($r, "LINE_NO").'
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


                    },
                    dataType:"JSON",
                    success:function(data){
                      console.log(data);   
                            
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

                    },
                   dataType:"JSON",
                    success:function(result){
                        console.log(result);
                        var data=result[0];

                        if(data){

                            if(round((data.so_required_qty-data.allocated_qty),2)>0){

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
                            }

                            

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



 ?>




