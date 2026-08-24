
<?php
/* Bulk Release System for IB */

if(isset($_GET["token"]) && $_GET["token"]=="test_payment_approval_active"){
    include "../../admin/connection.php";
    include("../../admin/auth.php");
    $sl=$_GET["report_no"];
    $update_by = $_SESSION['SESS_MEMBER_ID'];
    $update_time = date("Y-m-d h:i:s A");
    
    $sql="UPDATE tbl_test_result_status
        SET [payment_approval_status] = 3
        ,[payment_status] = 'Not Paid'
        ,[update_time] = '$update_time'
        ,payment_approve_date='$update_time'
        ,[update_by] = '$update_by'
        WHERE payment_approval_status=1 AND test_result_no = '".$sl."'";
    
    $r=odbc_exec($conn_db,$sql);


    $sql="UPDATE [tbl_test_self_result]
        SET [payment_approval_status] = 3
        ,[payment_status] = 'Not Paid'
        ,[update_time] = '$update_time'
        ,payment_approve_date='$update_time'
        ,[update_by] = '$update_by'
        WHERE payment_approval_status=1 AND test_result_no = '".$sl."'";
    
    $t=odbc_exec($conn_db,$sql);

    if(!$r && !$t){
        echo 0;
    }else{
        echo 1;
    }
    exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="test_payment_approval_inactive"){
    include "../../admin/connection.php";
    include("../../admin/auth.php");
    $sl=$_GET["report_no"];
    $update_by = $_SESSION['SESS_MEMBER_ID'];
    $update_time = date("Y-m-d h:i:s A");
    
    $sql="UPDATE tbl_test_result_status
        SET [payment_approval_status] = 4
        ,[payment_status] = 'Not Paid'
        ,[update_time] = '$update_time'
        ,payment_approve_date='$update_time'
        ,[update_by] = '$update_by'
        WHERE payment_approval_status=1 AND test_result_no = '".$sl."'";
    
    $r=odbc_exec($conn_db,$sql);


    $sql="UPDATE [tbl_test_self_result]
        SET [payment_approval_status] = 4
        ,[payment_status] = 'Not Paid'
        ,[update_time] = '$update_time'
        ,payment_approve_date='$update_time'
        ,[update_by] = '$update_by'
        WHERE payment_approval_status=1 AND test_result_no = '".$sl."'";
    
    $t=odbc_exec($conn_db,$sql);

    if(!$r && !$t){
        echo 0;
    }else{
        echo 1;
    }
    exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="test_payment_approval_status_active"){
    include "../../admin/connection.php";
    include("../../admin/auth.php");
    $sl=$_GET["report_no"];
    $update_by = $_SESSION['SESS_MEMBER_ID'];
    $update_time = date("Y-m-d h:i:s A");
    
   $sql="UPDATE tbl_test_result_status
        SET [payment_approval_status] = 5
        ,[payment_status] = 'Paid'
        ,[update_time] = '$update_time'
        ,[payment_confirm_date] = '$update_time'
        ,[update_by] = '$update_by'
        WHERE payment_approval_status=3 AND test_result_no = '".$sl."'";
    
    $r=odbc_exec($conn_db,$sql);

$sql="UPDATE tbl_test_self_result
        SET [payment_approval_status] = 5
        ,[payment_status] = 'Paid'
        ,[update_time] = '$update_time'
        ,[payment_confirm_date] = '$update_time'
        ,[update_by] = '$update_by'
        WHERE payment_approval_status=3 AND test_result_no = '".$sl."'";
    
    $t=odbc_exec($conn_db,$sql);
        if(!$r && !$t){
        echo 0;
    }else{
        echo 1;
    }
    exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="test_payment_approval_details"){
	include "../../admin/connection.php";
	$report_no=$_GET["report_no"];
	
/* $sql="SELECT tbl_order.ord_season [SEASON], tbl_order.ord_season_year [YEAR], tbl_test_request.test_lab [LAB NAME], tbl_test_result_status.test_result_no [REPORT NUMBER], tbl_test_request.package_code [TEST PACKAGE]
, tbl_test_result_status.trf_no [TRF NO], tbl_test_result_status.invoice_no, tbl_test_result_status.invoice_value
, tbl_test_result_status.inv_currency, tbl_test_result_status.trf_file_path, tbl_test_result_status.sl
, tbl_order.cust_name, tbl_order.cust_item_no, tbl_order.currency, tbl_order.price
, tbl_order.shop_order_no, tbl_order.apex_sales_part, tbl_order.cust_code
, tbl_testing_sample.sample_req_code, tbl_testing_sample.sample_qty
, tbl_test_result_status.result, tbl_test_result_status.inv_rec_date, tbl_test_result_status.inv_send_date
, tbl_test_result_status.inv_payment_date
, CONVERT(VARCHAR, tbl_test_result_status.result_date, 107) result_date
, tbl_test_result_status.payment_status
, tbl_test_result_status.file_path, tbl_test_result_status.inv_file_path
, tbl_test_request.entry_date as request_date, tbl_test_request.ref_articles, tbl_test_result_status.user_id
, view_test_report_wise_FOB_qty_cost.totalqty, view_test_report_wise_FOB_qty_cost.cost, tbl_test_request.order_id [ORDER ID]
FROM
tbl_test_result_status
INNER JOIN tbl_testing_sample ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code
RIGHT OUTER JOIN tbl_test_request ON tbl_testing_sample.order_id = tbl_test_request.order_id
JOIN tbl_order ON tbl_test_request.order_id = tbl_order.order_id
LEFT OUTER JOIN view_test_report_wise_FOB_qty_cost ON view_test_report_wise_FOB_qty_cost.test_result_no = tbl_test_result_status.test_result_no
WHERE 
tbl_order.order_status=1 AND tbl_test_result_status.payment_approval_status=1 AND tbl_test_result_status.test_result_no='$report_no'"; */

$sql="SELECT tbl_test_result_status.trf_no [TRF NO]
, tbl_testing_sample.sample_req_code [Sample Req Code]
, tbl_order.cust_item_no [Cust. Item]
, tbl_test_request.ref_articles [Ref Article]
, tbl_order.cust_name [Cust. Name]
, tbl_test_result_status.result [Report Status]
FROM
tbl_test_result_status
INNER JOIN tbl_testing_sample ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code
RIGHT OUTER JOIN tbl_test_request ON tbl_testing_sample.order_id = tbl_test_request.order_id
JOIN tbl_order ON tbl_test_request.order_id = tbl_order.order_id
WHERE 
tbl_order.order_status=1 AND tbl_test_result_status.payment_approval_status=1 AND tbl_test_result_status.test_result_no='$report_no'";

$sql="
  
  SELECT     test_result_no, ord_season, ord_season_year, test_lab, package_code, totalqty, file_path, invoice_no, cost, currency, inv_file_path, invoice_value, inv_currency, 
                      inv_send_date, inv_rec_date, payment_status, inv_payment_date, payment_approval_status, Test_type, update_time, update_by,sample_req_code, cust_article, ref_articles
FROM         (SELECT DISTINCT 
                                              dbo.tbl_test_result_status.test_result_no, dbo.tbl_order.ord_season, dbo.tbl_order.ord_season_year, dbo.tbl_test_request.test_lab, 
                                              dbo.tbl_test_request.package_code, dbo.view_test_report_wise_FOB_qty_cost.totalqty, dbo.tbl_test_result_status.file_path, 
                                              dbo.tbl_test_result_status.invoice_no, dbo.view_test_report_wise_FOB_qty_cost.cost, dbo.tbl_order.currency, dbo.tbl_test_result_status.inv_file_path, 
                                              dbo.tbl_test_result_status.invoice_value, dbo.tbl_test_result_status.inv_currency, dbo.tbl_test_result_status.inv_send_date, 
                                              dbo.tbl_test_result_status.inv_rec_date, dbo.tbl_test_result_status.payment_status, dbo.tbl_test_result_status.inv_payment_date, 
                                              dbo.tbl_test_result_status.payment_approval_status, 'CUSTOMER' AS Test_type, dbo.tbl_test_result_status.update_time, 
                                              dbo.tbl_test_result_status.update_by
                                              ,tbl_testing_sample.sample_req_code
                                              ,tbl_order.cust_item_no cust_article
                                              ,tbl_test_request.ref_articles
                       FROM          dbo.tbl_test_result_status INNER JOIN
                                              dbo.tbl_testing_sample ON dbo.tbl_test_result_status.sample_req_code = dbo.tbl_testing_sample.sample_req_code RIGHT OUTER JOIN
                                              dbo.tbl_test_request ON dbo.tbl_testing_sample.order_id = dbo.tbl_test_request.order_id INNER JOIN
                                              dbo.tbl_order ON dbo.tbl_test_request.order_id = dbo.tbl_order.order_id LEFT OUTER JOIN
                                              dbo.view_test_report_wise_FOB_qty_cost ON dbo.view_test_report_wise_FOB_qty_cost.test_result_no = dbo.tbl_test_result_status.test_result_no
                       WHERE      (dbo.tbl_order.order_status = 1)
                       UNION ALL
                       SELECT     r.test_result_no, s.season AS ord_season, s.season_year AS ord_season_year, s.lab_name AS test_lab, '' AS package_code, 0 AS totalqty, r.file_path, 
                                             r.invoice_no, 0 AS cost, '' AS currency, r.inv_file_path, r.invoice_value, r.inv_currency, r.inv_send_date, r.inv_rec_date, r.payment_status, 
                                             r.inv_payment_date, r.payment_approval_status, 'SELF' AS Test_type, r.update_time, r.update_by
                        ,'' sample_req_code
                        ,'' cust_article
                                              ,'' ref_articles
                       FROM         dbo.tbl_test_self AS s INNER JOIN
                                             dbo.tbl_test_self_result AS r ON s.sl = r.str_no) AS derivedtbl_1
  
   WHERE  payment_approval_status=1 AND test_result_no='$report_no'";

	
	$r=odbc_exec($conn_db,$sql);
	odbc_result_all($r,'class="table table-bordered table-condensed"');
	
	exit;
}

function search_form_for_pickup_test() { //mojjammal
    $mnu = $_GET['m'];
    ?>
    <div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>PICKUP TEST REQUEST</h4>
                </div>
            </div>
            <div class="row-fluid">
                <form method="POST" action="home_testing.php" id="search_form_for_test" >
                    <input type="hidden" name="sql" value="search_form_for_pickup_test_submit">

                    <div class="col-sm-3">
                        <div class="widget">
                            <div class="widget-title">
                             PICKUP SEARCH CRITERIA
                            </div><!--"widget-title"-->
                            <div class="padded">
                                <div class="row-fluid">
                                    <div class="col-sm-12 checkbox checkbox-info">
                                        <input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
                                        <label for="chk_season">
                                            SEASON
                                        </label>
                                    </div>
                                    <div class="col-sm-12">
                                        <select class="input-small" name="ord_season" >
                                            <option></option>
                                            <option value="SS">SS</option>
                                            <option value="AW">AW</option>
                                        </select>
                                        <select class="input-small" name="ord_season_year" >
                                            <option></option>
                                            <?php
                                            include('admin/connection.php');
                                            $rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
                                            while (odbc_fetch_row($rs)) {
                                                $ord_season_year = odbc_result($rs, "ord_season_year");
                                                echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-12 checkbox checkbox-info">
                                        <input id="chk_cust_name" name="chk_cust_name" value="season" class="styled" type="checkbox">
                                        <label for="chk_cust_name">
                                            NAME
                                        </label>
                                    </div>
                                    <div class="col-sm-12">

                                        <SELECT type="text" class="form-control" id="cust_name1" name="cust_code"><option></option>
                                            <?php
                                            //$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
                                            $sql = "SELECT * FROM tbl_customer  Order by cust_name";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $sl = odbc_result($rs, "sl");
                                                $cust_code = odbc_result($rs, "cust_code");
                                                $cust_name = odbc_result($rs, "cust_name");

                                                echo '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-sm-12 checkbox checkbox-info">
                                        <input id="chk_im_status" name="chk_im_status" value="season" class="styled" type="checkbox">
                                        <label for="chk_im_status">
                                            CD DATE
                                        </label>
                                    </div>

                                    <div class="col-sm-6">
                                        <input type="text" class="form-control datepicker" name="date_from" id="date_from" placeholder="From">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control datepicker" name="date_to" id="date_to"  placeholder="To">
                                    </div>
                                </div>

                            </div><!--padded-->
                            <div class="widget-title">
                                <div class="pull-right"><button class="btn btn-primary" type="submit">Search</button></div>
                            </div><!--"widget-title"-->
                        </div> <!--widget-->
                    </div>
                </form>


                <?php
            }

            /* Search result for  testing

             */

            function search_form_for_pickup_test_submit() {

                $condition = '';
                if (isset($_POST['chk_season'])) {
                    $ord_season = $_POST['ord_season'];
                    $ord_season_year = $_POST['ord_season_year'];
                    $condition.=" AND tbl_order.ord_season='$ord_season' AND tbl_order.ord_season_year=$ord_season_year ";
                }
                if (isset($_POST['chk_cust_name'])) {
                    $cust_code = $_POST['cust_code'];
                    $condition.=" AND tbl_order.cust_code='$cust_code' ";
                }
                if (isset($_POST['chk_cd_date'])) {
                    $date_from = $_POST['date_from'];
                    $date_to = $_POST['date_to'];
                    $condition.=" AND tbl_order.cd_date BETWEEN '$date_to' AND '$date_from' ";
                }
                ?>


                <div class="sidebar">
                    <ul>
                        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                    </ul>
                </div>

                <div class="main-area">
                    <div class="table-content">
                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4>PICKUP TEST REQUEST</h4>
                            </div>
                        </div>

                        <div class="row-fluid">
                            <div class="col-sm-12">
                                <!--<div class="" id="result_for_release"></div>-->

                                <form method="POST" action="home_testing.php">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                                    <input type="hidden" name="sql" value="pickup_test_request_submit">

                                    <div class="widget">
                                        <div class="widget-title">
                                            <div class="row">
                                                <div class="col-sm-1">
                                                    <a href="home_testing.php?m=search_form_for_test" class="btn btn-primary"><i class="fa fa-reply"></i> Back</a>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="checkbox checkbox-success">
                                                        <input id="checkall" class="styled" type="checkbox">
                                                        <label for="checkall">
                                                            Check/Un check All.
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-sm-6">
                                                    <div class="pull-right"><button type="submit" id="trq_submit" class="btn btn-primary" disabled >Submit <i class="fa fa-arrow-right"></i></button></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="padded table-responsive">

                                            <?php
                                            include('admin/connection.php');

                                            /* Get release order data from OM */

                                            $sql = "SELECT tbl_order.*, tz.zone, tz.test_package, tr.status 
								FROM tbl_order tbl_order LEFT OUTER JOIN tbl_testing_zone tz  ON tz.cust_code=tbl_order.cust_code
								LEFT OUTER JOIN [tbl_pickup_test_request]  tr ON tbl_order.order_id= tr.order_id
								WHERE tbl_order.order_id is not null $condition ";

                                            $rs2 = odbc_exec($conn_db, $sql);
                                            $rs = odbc_exec($conn_db, $sql);

                                            if (odbc_num_rows($rs2) > 0) {
                                                ?>
                                                <table class="table table-bordered table-condensed table-hover table-heading table-datatable">
                                                    <thead>
                                                        <tr>
                                                            <th>Order ID</th>
                                                            <th>Customer</th>
                                                            <th>Shop Order No</th>
                                                            <th>PO No</th>
                                                            <th>Article</th>
                                                            <th>Last</th>
                                                            <th>Cust. Item</th>
                                                            <th>CD Date</th>
                                                            <th>PD Date</th>
															
                                                            <th>LAB</th>
                                                            <th>PACKAGE</th>
                                                            <th>LAB 2</th>
                                                            <th>PACKAGE 2</th>
                                                            <th>LAB 3</th>
                                                            <th>PACKAGE 3</th>
                                                            <th>PAYMENT BY</th>
                                                            <th>REF. ARTICLE</th>                           
                                                        </tr>
                                                    </thead>
<tbody>
	<?php
	while (odbc_fetch_row($rs)) {
		$sl = odbc_result($rs, "sl");
		$order_id = odbc_result($rs, "order_id");
		$cust_name = odbc_result($rs, "apex_code");
		$cust_po_no = odbc_result($rs, "cust_po_no");
		$apex_sales_part = odbc_result($rs, "apex_sales_part");
		$last = odbc_result($rs, "last");
		$im_status = odbc_result($rs, "im_status");
		$cust_item_no = odbc_result($rs, "cust_item_no");
		$shop_order_no = odbc_result($rs, "shop_order_no");
		$upper_leather_1 = odbc_result($rs, "upper_leather_1");
		$cd_date = odbc_result($rs, "cd_date");
		$pd_date = odbc_result($rs, "pd_date");
		$totalQty = odbc_result($rs, "totalQty");
		$test_package = odbc_result($rs, "test_package");
		$status = odbc_result($rs, "status");
		if ($status == '') {
			?>
			<tr>
				<td>
					<div class="checkbox checkbox-primary">
						<input id="checkbox<?php echo $sl; ?>" class=" styled chkbox" type="checkbox" name="order_id[]" value="<?php echo $order_id; ?>">
						<label for="checkbox<?php echo $sl; ?>">
							<?php echo $order_id; ?>
						</label>
					</div>
				</td>
				<?php
			} else {
				?>
			<tr class="active">
			<td ><?php echo $order_id; ?></td>
			<?php } ?>
			<td><?php echo $cust_name; ?></td>
			<td><?php echo $shop_order_no; ?></td>
			<td><?php echo $cust_po_no; ?></td>
			<td><?php echo $apex_sales_part; ?></td>
			<td><?php echo $last; ?></td>
			<td><?php echo $cust_item_no; ?></td>
			<td><?php echo date("d-M-Y", strtotime($cd_date)); ?></td>
			<td><?php ($pd_date == '' ? $pd_date : date("d-M-Y", strtotime($pd_date))); ?></td>
			<?php
			if ($status == '') {
				?>
				<td><input type="text" class="test_lab input-mini" name="test_lab<?php echo $order_id; ?>" id="test_lab<?php echo $sl; ?>" placeholder="Spacebar for Search"></td>
				<td><input type="text" name="package_code<?php echo $order_id; ?>" id="package_code<?php echo $sl; ?>" class=" package_code  input-mini"/></td>
                <td><input type="text" class="test_lab2 input-mini" name="test_lab2<?php echo $order_id; ?>" id="test_lab2<?php echo $sl; ?>" placeholder="Spacebar for Search"></td>
				<td><input type="text" name="package_code2<?php echo $order_id; ?>" id="package_code2<?php echo $sl; ?>" class=" package_code2  input-mini"/></td>
                <td><input type="text" class="test_lab3 input-mini" name="test_lab3<?php echo $order_id; ?>" id="test_lab3<?php echo $sl; ?>" placeholder="Spacebar for Search"></td>
				<td><input type="text" name="package_code3<?php echo $order_id; ?>" id="package_code3<?php echo $sl; ?>" class=" package_code3  input-mini"/></td>
				<td><select name="payment_by<?php echo $order_id; ?>" id="payment_by<?php echo $sl; ?>" class="payment_by input-small">
						<option value="Apex">Apex</option>
						<option value="Customer">Customer</option>
					</select>
				</td>
				
				
				
				
				
				
				<td>
				<?php $rowid_no = $order_id; ?>
				<div id="<?php echo $rowid_no; ?>">
				   <input type="text" name="ref_art_<?php echo $rowid_no; ?>[]" id="ref_art_<?php echo $rowid_no; ?>" class="ref_articles input-small" placeholder="Ref Artilce"/><select name="ref_cust_code_<?php echo $rowid_no; ?>[]" class="ref_customer"></select>&nbsp;<a href="#" class="add_field" id="more_fields" ><img alt="" src="images/add.png" title="add" width="15px" height="15px"></a>
				</div>
				
				</td>
				
				
				
				
				
				
				
				
				
				
				
				
				<?php
			} else {
				?>
				<td colspan=4 class="text-center"><span class="badge badge-success text-center"><?php echo $status; ?></span></td>
				<?php
			}
			?>

		</tr>
		<?php
	}
	?>
</tbody>
                                                </table>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        </form> <!--Form close-->
                    </div>
                </div>
			
				
                <script type="text/javascript">
                    $("document").ready(function(){
                        var customer_option="";

                        $.ajax({
                            url:"ajax_cust.php",
                            data:{token:"get_customers"},
                            beforeSend:function(){
                                customer_option="<option>Select Customer</option>";
                            },
                            success:function(data){
                                var obj=$.parseJSON(data);
                                $.each(obj, function(i,j){
                                   customer_option+='<option value="'+j.cust_code+'">'+ j.cust_name+'</option>';
                                })
                            },
                            complete:function(){

                                $(".ref_customer").html(customer_option);
                            }
                        })


				var row_no = 1;
				/* function add_fields() {
					row_no++;
					var objTo = document.getElementById('ref_art_abc')
					var divtest = document.createElement("div");
					divtest.innerHTML = '' + row_no +' : <input type="text" name="ref_art_' + row_no + '" id="ref_art_' + row_no + '" class="ref_articles input-small"/>';
					
					objTo.appendChild(divtest);
					
				} */


    				$("body").on("click",".add_field",function(){
    					var div_id=$(this).closest("div").attr("id");
    					//console.log("Add" +div_id);
    					row_no++;
    					var row='<div id="row_id_' + row_no +'" ><input type="text" name="ref_art_'+div_id+'[]" id="ref_art_' + row_no + '" class="ref_articles input-small" placeholder="Ref article"/><select name="ref_cust_code_'+div_id+'[]" class="ref_customer"></select> <span class="del btn btn-mini"><i class="fa fa-minus"></i></span></div>';
    					
    					$("#"+div_id).append(row);
                        $(".ref_customer").html(customer_option);
    				})
    				
    				$("body").on("click",".del",function(){
    					var id=$(this).closest("div").attr("id");
    					//console.log(id);
    					$("#"+id).empty();
    				})
				});
				</script>
                <?php
            }
            ?>
            <script type="text/javascript">
                // Run Datables plugin and create 3 variants of settings
                function AllTables() {
                    TestTable1();
                    TestTable2();
                    TestTable3();
                    TestTable4();

                }
                $(document).ready(function () {
                    // Load Datatables and run plugin on tables 
                    LoadDataTablesScripts(AllTables);

                    $("#checkall").on("change", function () {
                        if ($(this).is(':checked')) {
                            $(".chkbox").each(function () {
                               // $(this).closest('tr').find('input[type=text]').attr('required', 'required');
                                jQuery(this).prop("checked", true);
                                $('#trq_submit').removeAttr('disabled');

                            });
                        } else {
                            $(".chkbox").each(function () {

                               // $(this).closest('tr').find('input[type=text]').removeAttr('required');
                                jQuery(this).prop("checked", false);
                                $('#trq_submit').attr('disabled', 'disabled');

                            });

                        }

                    });


                    $('body').on('change', '.chkbox', function () {

                        if ($(this).is(':checked')) {
                            $('#trq_submit').removeAttr('disabled');
                          //  $(this).closest('tr').find('input[type=text]').attr('required', 'required');


                        } else {
                            $('#trq_submit').attr('disabled', 'disabled');
                         //   $(this).closest('tr').find('input[type=text]').removeAttr('required');
                        }
                    });


                    $('body').on('keypress', '.test_lab', function (event) {
                        
                        var x = event.which;

                        if (x == 32) {

                            var v2 = $(this).val().trim();

                            var returnfield = "lab_name";

                            var field_id = $(this).attr('id');
                            var dataSource = '<?php echo base64_encode("tbl_testing_lab"); ?>';
                            var condition = "  UPPER(lab_name)  like UPPER('" + v2 + "%')";

                            search_helper(dataSource, condition, returnfield, field_id);
                            $('#search_val').show();

                            return false;
                        }


                    });

                    $('body').on('keypress', '.test_lab2', function (event) {
                        
                        var x = event.which;

                        if (x == 32) {

                            var v2 = $(this).val().trim();

                            var returnfield = "lab_name";

                            var field_id = $(this).attr('id');
                            var dataSource = '<?php echo base64_encode("tbl_testing_lab"); ?>';
                            var condition = "  UPPER(lab_name)  like UPPER('" + v2 + "%')";

                            search_helper(dataSource, condition, returnfield, field_id);
                            $('#search_val').show();

                            return false;
                        }


                    });

                    $('body').on('keypress', '.test_lab3', function (event) {
                        
                        var x = event.which;

                        if (x == 32) {

                            var v2 = $(this).val().trim();

                            var returnfield = "lab_name";

                            var field_id = $(this).attr('id');
                            var dataSource = '<?php echo base64_encode("tbl_testing_lab"); ?>';
                            var condition = "  UPPER(lab_name)  like UPPER('" + v2 + "%')";

                            search_helper(dataSource, condition, returnfield, field_id);
                            $('#search_val').show();

                            return false;
                        }


                    });


                    $('body').on('keypress', '.package_code', function (event) {

                        var x = event.which;

                        if (x == 32) {

                            var v2 = $(this).val().trim();

                            var returnfield = "package_code";

                            var field_id = $(this).attr('id');
                            var dataSource = '<?php echo base64_encode("tbl_test_package"); ?>';
                            var condition = "  UPPER(package_code)  like UPPER('" + v2 + "%')";
                            search_helper(dataSource, condition, returnfield, field_id);
                            $('#search_val').show();

                            return false;
                        }


                    });

                    $('body').on('keypress', '.package_code2', function (event) {

                        var x = event.which;

                        if (x == 32) {

                            var v2 = $(this).val().trim();

                            var returnfield = "package_code";

                            var field_id = $(this).attr('id');
                            var dataSource = '<?php echo base64_encode("tbl_test_package"); ?>';
                            var condition = "  UPPER(package_code)  like UPPER('" + v2 + "%')";
                            search_helper(dataSource, condition, returnfield, field_id);
                            $('#search_val').show();

                            return false;
                        }


                        });
                        $('body').on('keypress', '.package_code3', function (event) {

                        var x = event.which;

                        if (x == 32) {

                            var v2 = $(this).val().trim();

                            var returnfield = "package_code";

                            var field_id = $(this).attr('id');
                            var dataSource = '<?php echo base64_encode("tbl_test_package"); ?>';
                            var condition = "  UPPER(package_code)  like UPPER('" + v2 + "%')";
                            search_helper(dataSource, condition, returnfield, field_id);
                            $('#search_val').show();

                            return false;
                        }


                        });


                    $("body").on("click", ".r_o_d", function () {
                        var q = $(this).attr("id");
                        console.log(q);
                        var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
                        console.log(user_id);
                        $.ajax({
                            url: "include/order/im_order.php",
                            type: "get",
                            data: {order_id: q, user_id: user_id},
                            success: function (data) {
                                if (q) {

                                    var header = '<div class="panel panel-primary">';
                                    header += '<div class="panel-heading"><div class="pull-right"><a class="btn btn-default" data-dismiss="modal"><span class="fa fa-remove"></span></a></div>';
                                    header += '<div><h4 class="modal-title">DETAILS OF ORDER ID : ' + q + ' </h4></div>';
                                    header += '</div>';
                                    header += '<div class="panel-body">';

                                    var footer = '</div></div>';
                                    $("#email_modal_body").html(header + data + footer);
                                    $('#email_Modal').modal('show');
                                } else {
                                    $("#email_modal_body").html("");
                                }
                            }
                        });
                    });

                });

            </script>

            <?php
            /*
              Submit Test Request by IB user
              ------------------------------
              1. Data will be inserted into table
              2. Status also available in this table
              3. this table is master table for testing
              4. Current status will be available here
             */

            function pickup_test_request_submit() { //mojjammal
				/* echo '<h1>Now in Test Mode</h1>';
				echo '<pre>';
				print_r($_POST);
				echo '</pre>';
				*/
				ini_set('max_input_vars', 5000);
                include('admin/connection.php');

                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                    $msg = "Form Already Submitted ";
                    message($msg);
                    return false;
                endif;
                $_SESSION['prevFormID'] = $_POST['user_from_id'];

                $user_id = $_SESSION['SESS_MEMBER_ID'];
                $tr_id = ReturnFieldValue("tbl_serial_manage", "", "tr_id");
                $tr_id++;
                odbc_exec($conn_db, "UPDATE tbl_serial_manage SET tr_id='$tr_id' ");

                $entry_date = date("Y-m-d");
                $status = 'New Request';
                $value = '';
                $order_list = '';
				$art_value = '';

                if (isset($_POST['order_id'])) { // order_id array check
                    foreach ($_POST['order_id'] as $i => $order_id) {
                        $test_lab = $_POST['test_lab'.$order_id];
                        $package_code = $_POST['package_code'.$order_id];

                        $test_lab2 = $_POST['test_lab2'.$order_id];
                        $package_code = $_POST['package_code2'.$order_id];
                        $test_lab = $_POST['test_lab3'.$order_id];
                        $package_code = $_POST['package_code3'.$order_id];

                        $payment_by = $_POST['payment_by'.$order_id];
                        //$ref_articles=$_POST['ref_articles'.$order_id];
                        $order_list.=$order_id . ", ";
						$referance_aticles="";
						foreach($_POST['ref_art_'.$order_id] as $j => $ref_art){
							if($ref_art!=""){
                                $ref_article_cust_code=$_POST['ref_cust_code_'.$order_id][$j];
							$query = "INSERT INTO [tbl_test_request_ref_articles] ([tr_id],[order_id],[ref_articles],[ref_article_cust_code]) VALUES ('$tr_id','$order_id','$ref_art','$ref_article_cust_code')";
							odbc_exec($conn_db, $query);
							$referance_aticles.=$ref_art.",";
							}
						}
						$referance_aticles=rtrim($referance_aticles,",");
	                    $value.=" ('$tr_id', $order_id,'$test_lab','$package_code','$payment_by','$status','$referance_aticles','$user_id','$entry_date','$user_id','$test_lab2','$package_code2','$test_lab3','$package_code3'), ";
                    }
                    $order_list = rtrim($order_list, ", ");

                    $value = rtrim($value, ", ");
                    $SQL = "INSERT INTO [tbl_pickup_test_request] ([tr_id],[order_id],[test_lab],[package_code],[payment_by],[status],[ref_articles],[user_id],[entry_date],[update_by],[test_lab2],[package_code2],[test_lab3],[package_code3]) VALUES $value";
                }

                odbc_exec($conn_db, $SQL);

                if (!odbc_error()) {
					odbc_commit($conn_db);
                  //  testing_request_email($order_list); // Generate Mail
					echo '<script language="javascript"> alert("Operation Successfully Complete");	</script>';
                } else
					odbc_rollback($conn_db);

                odbc_close($conn_db);
            }
            ?>

            <style type="text/css">
                th.rotate {
                    /* Something you can count on */
                    height: 140px;
                    white-space: nowrap;
                }
                th.rotate > div {
                    transform: 
                        /* Magic Numbers */
                        translate(25px, 51px)
                        /* 45 is really 360 - 45 */
                        rotate(270deg);
                    width: 30px;
                    verticalAlign:top;
                }
                th.rotate > div > span {
                    border-bottom: 1px solid #ccc;
                    padding: 5px 10px;
                }
                .section {
                    height: 400px;
                    padding-left:5px;
                    width:100%;
                    /*                    //overflow: scroll;*/
                    overflow:hidden;
                    overflow-y:auto;
                    text-align:left;
                    border-radius: 10px;
                    border:2px;
                    border-style: solid;
                    border-color: #CDCDCD;
                }
                .section::-webkit-scrollbar{
                    width:10px;
                    background-color: #CDCDCD;

                }
                .section::-webkit-scrollbar-track {
                    -webkit-box-show: inset 0 0 6px rgba(0,0,0,0.3);
                    border-radius: 10px;
                    background-color: #ededed;
                }
                .section::-webkit-scrollbar-thumb {
                    border-radius: 8px;
                    -webkit-box-show: inset 0 0 6px rgba(0,0,0,0.5);
                    background-color: #5985A8;
                } 
                .vcenter {
                    display: inline-block;
                    vertical-align: middle;
                    float: none;
                }
            </style>
            <?php

            function pickup_testing_request_email($order_list) {//mojjammal
                require('admin/connection.php');
                $userid = $_SESSION['SESS_MEMBER_ID'];
                $username = $_SESSION['SESS_NAME'];
                $user_email = $_SESSION['SESS_EMAIL'];

                $email_body = '';
                $r_email = '';
                $r_name = '';
                $r_email = '';
                $rrs = odbc_exec($conn_db, "SELECT user_email FROM tbl_user WHERE user_area='Testing' ");
                while (odbc_fetch_row($rrs)) {
                    $r_email.=odbc_result($rrs, 1) . ", ";
                }
                $r_email = rtrim($r_email, ", ");

                $email_body.='Dear Testing Department,<br />' . $username . ' has sent a test request with one/more order for your necessary action. Please see below for details.<br/><br/>';
                $email_body.='<table style="border:1px; border-color:gray; border-radius:4px;" class="table table-bordered table-condensed">
				<tr>
					<th>Customer</th>
					<th>Season</th>
					<th>Shop Order No</th>
					<th>Article </th>
					<th>Last </th>
					<th>CD Date</th>
					<th>Lab</th>			
					<th>Package</th>			
					<th>Payment By</th>			
				</tr>';

                $SQL = "SELECT tr.sl, tr.tr_id, tr.order_id, tr.test_lab, tr.package_code, tr.payment_by, tr.status, tr.user_id, tr.entry_date, tr.update_by, ord.cust_code, ord.apex_code, ord.cust_name, ord.apex_sales_part, ord.last, ord.shop_order_no, ord.cd_date, ord.ord_season, ord.ord_season_year FROM tbl_test_request tr, tbl_order ord WHERE tr.order_id=ord.order_id AND tr.order_id in($order_list)";


                $rs = odbc_exec($conn_db, $SQL);

                WHILE (odbc_fetch_row($rs)) {
                $email_body.= '<tr>
					<td>' . odbc_result($rs, "cust_name") . '</td>
					<td>' . odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . '</td>
					<td>' . odbc_result($rs, "shop_order_no") . '</td>
					<td>' . odbc_result($rs, "apex_sales_part") . '</td>
					<td>' . odbc_result($rs, "last") . '</td>
					<td>' . date("Y-M-d", strtotime(odbc_result($rs, "cd_date"))) . '</td>
					<td>' . odbc_result($rs, "test_lab") . '</td>
					<td>' . odbc_result($rs, "package_code") . '</td>
					<td>' . odbc_result($rs, "payment_by") . '</td>
				</tr>';
                }
                $email_body.='</table>';
                $email_body.='<br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/><br/>
						Thanks.<br>
						Order Management System
						<br/><br/>
						<i>*** This is system generated notification. Please do not reply. ***</i>';

                $email_body;
                $to = $r_email;
                $cc = $user_email;
                $subject = "Request Notification.";
                $email_message = $email_body;
                //e_mail($to, $cc, $subject, $email_message);
				sendEmail( $to,$cc, $subject, $email_message);
                $e_code = $_POST['user_from_id'];
                $user_id = $_SESSION['SESS_MEMBER_ID'];
                $d_time = date('Y-m-d H:i:s');

                $SQL = "INSERT INTO [tbl_email]  ([e_from],[e_sub],[e_body],[e_code],[entry_date]) VALUES('$cc','$subject','$email_message','$e_code','$d_time')";
                odbc_exec($conn_db, $SQL);
                $eml = $to . "','" . $cc;
                $sql = "SELECT [sl],[user_id],[user_name],[user_pass][user_email],[user_level],[user_area] FROM [tbl_user] WHERE user_email in('$eml')";
                $rs = odbc_exec($conn_db, $sql);
                $value = "('$e_code','$to','$user_id',1,'$d_time'),";
                while (odbc_fetch_row($rs)) {
                    $e_user_id = odbc_result($rs, 'user_id');
                    $e_user_email = odbc_result($rs, 'user_email');
                    $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
                }
                $value = rtrim($value, ",");
                $Query = "INSERT INTO [tbl_email_status]([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update]) VALUES $value ";
                odbc_exec($conn_db, $Query);
            }

            function pickup_test_status_list() {
                ?>
                <div class="sidebar">
                    <ul>
                        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                    </ul>
                </div>

                <div class="main-area">
                    <div class="table-content">
                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4>TESTING STATUS</h4>
                            </div>
                        </div>
                        <div class="row-fluid">
                            <form method="POST" action="home_testing.php" id="search_form_for_test" >
                                <input type="hidden" name="sql" value="search_form_for_test_status_result_submit">

                                <div class="col-sm-3">
                                    <div class="widget">
                                        <div class="widget-title">
                                            SEARCH CRITERIA
                                        </div><!--"widget-title"-->
                                        <div class="padded">
                                            <div class="row-fluid">
                                                <div class="col-sm-12 checkbox checkbox-info">
                                                    <input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
                                                    <label for="chk_season">
                                                        SEASON
                                                    </label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <select class="input-small" name="ord_season" >
                                                        <option></option>
                                                        <option value="SS">SS</option>
                                                        <option value="AW">AW</option>
                                                    </select>
                                                    <select class="input-small" name="ord_season_year" >
                                                        <option></option>
                                                        <?php
                                                        include('admin/connection.php');
                                                        $rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
                                                        while (odbc_fetch_row($rs)) {
                                                            $ord_season_year = odbc_result($rs, "ord_season_year");
                                                            echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-sm-12 checkbox checkbox-info">
                                                    <input id="chk_cust_name" name="chk_cust_name" value="season" class="styled" type="checkbox">
                                                    <label for="chk_cust_name">
                                                        NAME
                                                    </label>
                                                </div>
                                                <div class="col-sm-12">

                                                    <SELECT type="text" class="form-control" id="cust_name1" name="cust_code"><option></option>
                                                        <?php
                                                        //$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
                                                        $sql = "SELECT * FROM tbl_customer  Order by cust_name";

                                                        $rs = odbc_exec($conn_db, $sql);
                                                        if (!$rs) {
                                                            exit("Error in SQL" . $rs);
                                                        }

                                                        while (odbc_fetch_row($rs)) {
                                                            $sl = odbc_result($rs, "sl");
                                                            $cust_code = odbc_result($rs, "cust_code");
                                                            $cust_name = odbc_result($rs, "cust_name");

                                                            echo '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="col-sm-12 checkbox checkbox-info">
                                                    <input id="chk_cd_date" name="chk_cd_date" value="season" class="styled" type="checkbox">
                                                    <label for="chk_cd_date">
                                                        CD DATE
                                                    </label>
                                                </div>

                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control datepicker" name="date_from" id="date_from" placeholder="From">
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control datepicker" name="date_to" id="date_to"  placeholder="To">
                                                </div>
                                            </div>

                                        </div><!--padded-->
                                        <div class="widget-title">
                                            <div class="pull-right"><button class="btn btn-primary" type="submit">Search</button></div>
                                        </div><!--"widget-title"-->
                                    </div> <!--widget-->
                                </div>
                            </form>

                            <?php
                        }

                        function search_form_for_pickup_test_status_result_submit() {


                            $condition = '';
                            if (isset($_POST['chk_season'])) {
                                $ord_season = $_POST['ord_season'];
                                $ord_season_year = $_POST['ord_season_year'];
                                $condition.=" AND tbl_order.ord_season='$ord_season' AND tbl_order.ord_season_year=$ord_season_year ";
                            }
                            if (isset($_POST['chk_cust_name'])) {
                                $cust_code = $_POST['cust_code'];
                                $condition.=" AND tbl_order.cust_code='$cust_code' ";
                            }
                            if (isset($_POST['chk_cd_date'])) {
                                $date_from = $_POST['date_from'];
                                $date_to = $_POST['date_to'];

                                $condition.=" AND tbl_order.cd_date BETWEEN '$date_from' AND '$date_to' ";
                            }
                            ?>
                            <div class="sidebar">
                                <ul>
                                    <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                    <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                                </ul>
                            </div>
						     <style>
								/* Apply CSS to align headers */
								#datatable-3 thead th {
									text-align: center; /* Adjust text alignment as needed */
								}

								/* Apply CSS to align rows */
								#datatable-3 tbody td {
									text-align: center; /* Adjust text alignment as needed */
								}
							</style>

                            <div class="main-area">
                                <div class="table-content">
                                    <div class="headerbar">
                                        <div style="padding:1px;">
                                            <h4>PICKUP TESTING STATUS</h4>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="col-sm-12">
                                            <div class="" id="result_for_release">
                                            </div>
                                            <form method="POST" action="home_testing.php">
                                                <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                                                <input type="hidden" name="sql" value="pickup_test_request_submit">

                                                <div class="widget">
                                                    <div class="widget-title">

                                                    </div>
                                                </div>

                                                <div class="padded table-responsive">

                                                    <?php
                                                    include('admin/connection.php');

                                                    /* Get release order data from OM */

                                                    /* $sql="SELECT    tbl_test_request.order_id, tbl_order.cust_code, tbl_order.cust_name, tbl_order.cust_po_no, tbl_order.cd_date, tbl_order.shop_order_no, tbl_order.order_type, 
                                                    tbl_order.apex_sales_part, tbl_order.last, tbl_testing_sample.sample_req_code, tbl_testing_sample.sample_qty,
                                                    tbl_test_request.tswd_date, tbl_test_request.tswd_remarks,tbl_testing_sample.pd_start_date,  tbl_testing_sample.pd_status, tbl_testing_sample.pd_complete_date,
                                                    tbl_test_result_status.trf_req_date, tbl_test_result_status.trf_result_due_date, tbl_test_result_status.result, tbl_test_result_status.result_date,
                                                    tbl_test_result_status.invoice_no, tbl_test_result_status.payment_status
                                                    FROM  tbl_test_result_status INNER JOIN
                                                    tbl_testing_sample ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code RIGHT OUTER JOIN
                                                    tbl_test_request ON tbl_testing_sample.order_id = tbl_test_request.order_id LEFT OUTER JOIN
                                                    tbl_order ON tbl_test_request.order_id = tbl_order.order_id
                                                    where
                                                    tbl_order.order_status=1 $condition ";*/

                                             $sql = "SELECT tbl_test_request.order_id, tbl_order.cust_code, tbl_order.cust_name, tbl_order.cust_item_no, tbl_order.cust_po_no, CONVERT(VARCHAR, tbl_order.cd_date, 107) cd_date, CONVERT(VARCHAR, tbl_order.pd_date, 107) pd_date, tbl_order.shop_order_no, tbl_order.order_type, tbl_order.apex_sales_part, tbl_order.last, tbl_order.upper_leather_1, tbl_order.upper_leather_2, tbl_order.lining, tbl_order.lining2, tbl_order.outsole_article, tbl_order.priority, tbl_testing_sample.sample_req_code, tbl_testing_sample.sample_qty, CONVERT(VARCHAR, tbl_test_request.tswd_date, 107) tswd_date, tbl_test_request.tswd_remarks, CONVERT(VARCHAR,tbl_testing_sample.pd_start_date, 107) pd_start_date,  tbl_testing_sample.pd_status,  CONVERT(VARCHAR, tbl_testing_sample.pd_complete_date, 107) pd_complete_date, tbl_testing_sample.pd_remarks_details, CONVERT(VARCHAR, tbl_test_result_status.trf_req_date, 107) trf_req_date,tbl_test_request.test_lab, CONVERT(VARCHAR, tbl_test_result_status.trf_result_due_date, 107) trf_result_due_date, tbl_test_result_status.result,  CONVERT(VARCHAR, tbl_test_result_status.result_date, 107) result_date, tbl_test_result_status.test_result_no,tbl_test_result_status.invoice_no,
											 tbl_test_result_status.inv_rec_date,tbl_test_result_status.inv_send_date,
											 tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency, tbl_test_result_status.payment_status, tbl_test_request.payment_by, tbl_test_request.package_code, tbl_test_result_status.file_path, tbl_test_result_status.inv_file_path, tbl_test_request.entry_date as request_date, tbl_test_request.ref_articles,
                                              case when tbl_test_result_status.payment_approval_status = NULL then ''
                                               when tbl_test_result_status.payment_approval_status = 1 then 'Testing Department Send for Approval by Admin'
                                               when tbl_test_result_status.payment_approval_status = 2 then 'No Need to Approval'
                                               when tbl_test_result_status.payment_approval_status = 3 then 'Admin approved for Payment'
                                               when tbl_test_result_status.payment_approval_status = 4 then ' Not approved by Admin'
                                               when tbl_test_result_status.payment_approval_status = 5 then 'Payment complete by Finance'
                                            else '' end payment_related_status

                                            FROM
                                            tbl_test_result_status
                                            INNER JOIN
                                            tbl_testing_sample
                                            ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code
                                            RIGHT OUTER JOIN
                                            tbl_test_request
                                            ON tbl_testing_sample.order_id = tbl_test_request.order_id
                                             JOIN
                                            tbl_order
                                            ON tbl_test_request.order_id = tbl_order.order_id
                                            WHERE 
                                            tbl_order.order_status=1  $condition";


                                         $sql = "SELECT tbl_test_request.order_id, tbl_order.cust_code, tbl_order.cust_name, tbl_order.cust_item_no,tbl_order.po_ref_no, tbl_order.cust_po_no, CONVERT(VARCHAR, tbl_order.cd_date, 107) cd_date, CONVERT(VARCHAR, tbl_order.pd_date, 107) pd_date, tbl_order.shop_order_no, tbl_order.order_type, tbl_order.apex_sales_part, tbl_order.last, tbl_order.upper_leather_1, tbl_order.upper_leather_2, tbl_order.lining, tbl_order.lining2, tbl_order.outsole_article, tbl_order.priority, tbl_testing_sample.sample_req_code, tbl_testing_sample.sample_qty, CONVERT(VARCHAR, tbl_test_request.tswd_date, 107) tswd_date, tbl_test_request.tswd_remarks, CONVERT(VARCHAR,tbl_testing_sample.pd_start_date, 107) pd_start_date,  tbl_testing_sample.pd_status,  CONVERT(VARCHAR, tbl_testing_sample.pd_complete_date, 107) pd_complete_date, tbl_testing_sample.pd_remarks_details, CONVERT(VARCHAR, tbl_test_result_status.trf_req_date, 107) trf_req_date,tbl_test_request.test_lab, CONVERT(VARCHAR, tbl_test_result_status.trf_result_due_date, 107) trf_result_due_date, tbl_test_result_status.result,  CONVERT(VARCHAR, tbl_test_result_status.result_date, 107) result_date, tbl_test_result_status.test_result_no,tbl_test_result_status.invoice_no,
										  tbl_test_result_status.inv_rec_date,tbl_test_result_status.inv_send_date,
										 tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency, tbl_test_result_status.payment_status, tbl_test_request.payment_by, tbl_test_request.package_code, tbl_test_result_status.file_path, tbl_test_result_status.inv_file_path, tbl_test_request.entry_date as request_date, tbl_test_request.ref_articles,
                                          case when tbl_test_result_status.payment_approval_status = NULL then ''
                                           when tbl_test_result_status.payment_approval_status = 1 then 'Testing Department Send for Approval by Admin'
                                           when tbl_test_result_status.payment_approval_status = 2 then 'No Need to Approval'
                                           when tbl_test_result_status.payment_approval_status = 3 then 'Admin approved for Payment'
                                           when tbl_test_result_status.payment_approval_status = 4 then ' Not approved by Admin'
                                           when tbl_test_result_status.payment_approval_status = 5 then 'Payment complete by Finance'
                                        else '' end payment_related_status

                                        FROM
                                        tbl_test_request
                                        LEFT OUTER JOIN
                                        tbl_testing_sample
                                        ON tbl_testing_sample.order_id = tbl_test_request.order_id
                                        LEFT OUTER JOIN
                                        tbl_test_result_status
                                        ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code
                                         JOIN
                                        tbl_order
                                        ON tbl_test_request.order_id = tbl_order.order_id
                                        WHERE 
                                        tbl_order.order_status=1  $condition";


                                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                                    // CONVERT(VARCHAR, @myDateTime, 106)

                                                    $rst = odbc_exec($conn_db, $sql);

                                                    $sTable = ' Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3"';
                                                    $sRow = '';
                                                    echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>';

                                                    //  echo ODBCToHTMLTable($rst, $sTable, $sRow);
                                                    ?>
                                                    <table  Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3">
                                                         
														 <thead>
                                                            <tr>
															
                                                                <th>Order ID</th><th>Cust Code</th><th>Name</th><th>Item No</th><th>PO Ref</th><th>Cust PO No</th><th>CD Date</th>
                                                                <th>Shop Order</th><th>Order Type</th><th>Apex Sales Part</th><th>Last</th><th>Upper Leather 1</th><th>Upper Leather 2</th><th>Lining 1</th><th>Lining 2</th><th>Outsole Art.</th><th>Request Date</th><th>Sample Request Code</th><th>Sample Quantity</th>
                                                                <th>TSWD Date</th><th>TSWD Remarks</th><th>PD Start Date</th><th>PD Status</th><th>PD Complete Date</th><th>TRF Request Date</th><th>TRF Result Due Date</th>
                                                                <th>Result</th><th>Result Date</th>
                                                                <th>Result No</th><th>Invoice No</th><th>Inv Rec Date</th><th>Inv Send Date</th><th>Invoice Value</th><th>Invoice currency</th>
                                                                <th>Payment Status</th><th>Payment By</th><th>Package Code</th>
                                                                <th>Ref Articles</th>
																
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <?php
                                                            while (odbc_fetch_row($rst)) {
                                                                echo '<tr>'
                                                                . '<td>' . odbc_result($rst, "order_id") . '</td>'
                                                                . '<td>' . odbc_result($rst, "cust_code") . '</td>'
                                                                . '<td>' . odbc_result($rst, "cust_name") . '</td>'
                                                                . '<td>' . odbc_result($rst, "cust_item_no") . '</td>'
																. '<td>' . odbc_result($rst, "po_ref_no") . '</td>'
                                                                . '<td>' . odbc_result($rst, "cust_po_no") . '</td>'
                                                                . '<td>' . odbc_result($rst, "cd_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "shop_order_no") . '</td>'
                                                                . '<td>' . odbc_result($rst, "order_type") . '</td>'
                                                                . '<td>' . odbc_result($rst, "apex_sales_part") . '</td>'
                                                                . '<td>' . odbc_result($rst, "last") . '</td>'
																
																. '<td>' . odbc_result($rst, "upper_leather_1") . '</td>'
																. '<td>' . odbc_result($rst, "upper_leather_2") . '</td>'
																. '<td>' . odbc_result($rst, "lining") . '</td>'
																. '<td>' . odbc_result($rst, "lining2") . '</td>'
																. '<td>' . odbc_result($rst, "outsole_article") . '</td>'
																
                                                                . '<td>' . odbc_result($rst, "request_date") . '</td>'
                                                                . '<td class="sample_req_number">' . odbc_result($rst, "sample_req_code") . '</td>'
                                                                . '<td>' . odbc_result($rst, "sample_qty") . '</td>'
                                                                . '<td>' . odbc_result($rst, "tswd_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "tswd_remarks") . '</td>'
                                                                . '<td>' . odbc_result($rst, "pd_start_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "pd_status") . '</td>'
                                                                . '<td>' . odbc_result($rst, "pd_complete_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "trf_req_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "trf_result_due_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "result") . '</td>'
                                                                . '<td>' . odbc_result($rst, "result_date") . '</td>'
                                                                . '<td><a href="' . odbc_result($rst, "file_path") . '" target="_Blank">' . odbc_result($rst, "test_result_no") . '</a></td>'
                                                                . '<td><a href="' . odbc_result($rst, "inv_file_path") . '"  target="_Blank">' . odbc_result($rst, "invoice_no") . '</td>'
																 . '<td>' . odbc_result($rst, "inv_rec_date") . '</td>'
																  . '<td>' . odbc_result($rst, "inv_send_date") . '</td>'
                                                                . '<td>' . odbc_result($rst, "invoice_value") . '</td>'
                                                                . '<td>' . odbc_result($rst, "inv_currency") . '</td>'
                                                                . '<td>' . odbc_result($rst, "payment_status") . '</td>'
                                                                . '<td>' . odbc_result($rst, "payment_by") . '</td>'
                                                                . '<td>' . odbc_result($rst, "package_code") . '</td>'
                                                                . '<td>' . odbc_result($rst, "ref_articles") . '</td>'
                                                                . '</tr>';
                                                            }
                                                            ?>

                                                        </tbody>
                                                    </table>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                </form> <!--Form close-->
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                    <?php

                    function pickup_e_mail($to, $cc, $subject, $body) {

                            ini_set('smtp_port', 465);
                                    ini_set('SMTP', '202.40.180.51');
                                    ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');

                        $email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
                        $email_subject = $subject;
                        $email_message = $body;
                        $email_to = $to;
                        $headers = "From: " . $email_from . "\r\n";
                        $headers .= 'Cc: ' . $cc . "\r\n";
                       // $headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
                       // $headers .= 'Bcc: abid@apexfootwearltd.com' . "\r\n";
                        $headers .= 'MIME-Version: 1.0' . "\r\n";
                        $headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
                        $ok = @mail($email_to, $email_subject, $email_message, $headers);

                        if ($ok) {
                            return true;
                        } else {
                            return false;
                        }
                    }
                    ?>

                    <style type="text/css">
                        .table-responsive
                        {
                            overflow-x: auto;
                        }
                    </style>
					
					
					
					
					
					
					
					
					
					
                    
					
					
<?php
// TEST PAYMENT APPROVAL
function pickup_test_payment_approval() {
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>TEST PAYMENT APPROVAL SEARCH</h4></div>
</div>
<div class="row-fluid">
<form method="POST" action="home_testing.php" id="search_form_for_test" >
<input type="hidden" name="sql" value="search_pickup_test_payment_approval_submit">
<div class="col-sm-3">
<div class="widget">
<div class="widget-title">SEARCH CRITERIA</div><!--"widget-title"-->
<div class="padded">
<div class="row-fluid">
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_report_no" name="chk_report_no" value="report_no" class="styled" type="checkbox">
		<label for="chk_report_no">REPORT NO</label>
	</div>
	<div class="col-sm-12">
		<input type="text" name="report_no" id="report_no" >
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_invice_no" name="chk_invice_no" value="invice_no" class="styled" type="checkbox">
		<label for="chk_invice_no">INVICE NO</label>
	</div>
	<div class="col-sm-12">
		<input type="text" name="invice_no" id="invice_no" >
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
		<label for="chk_season">SEASON</label>
	</div>
	<div class="col-sm-12">
		<select class="input-small" name="ord_season" >
			<option></option>
			<option value="SS">SS</option>
			<option value="AW">AW</option>
		</select>
		<select class="input-small" name="ord_season_year" >
			<option></option>
			<?php
			include('admin/connection.php');
			$rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
			while (odbc_fetch_row($rs)) {
			$ord_season_year = odbc_result($rs, "ord_season_year");
			echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
			}
			?>
		</select>
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_lab_name" name="chk_lab_name" value="lab_name" class="styled" type="checkbox">
		<label for="chk_lab_name">LAB NAME</label>
	</div>
	<div class="col-sm-12">
		<select type="text" class="form-control" id="lab_name" name="lab_name">
			<option></option>
			<?php
			$sql = "SELECT * FROM tbl_testing_lab ORDER BY lab_name ASC";
			$rs = odbc_exec($conn_db, $sql);
			if (!$rs) { exit("Error in SQL" . $rs); }
			while (odbc_fetch_row($rs)) {
				$lab_short_name = odbc_result($rs, "lab_short_name");
				$lab_name = odbc_result($rs, "lab_name");
				echo '<option value="' . $lab_name . '">' . mb_strtoupper($lab_name) . '</option>';
			}
			?>
		</select>
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_cust_name" name="chk_cust_name" value="cust_name" class="styled" type="checkbox">
		<label for="chk_cust_name">CUSTOMER NAME</label>
	</div>
	<div class="col-sm-12">
		<select type="text" class="form-control" id="cust_code" name="cust_code"><option></option>
			<?php
			$sql = "SELECT * FROM tbl_customer ORDER BY cust_name ASC";
			$rs = odbc_exec($conn_db, $sql);
			if (!$rs) {
			exit("Error in SQL" . $rs);
			}
			while (odbc_fetch_row($rs)) {
			$cust_code = odbc_result($rs, "cust_code");
			$cust_name = odbc_result($rs, "cust_name");
			echo '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
			}
			?>
		</select>
	</div>
</div>
</div><!--padded-->
<div class="widget-title">
<div class="pull-right"><button class="btn btn-primary" type="submit">SEARCH</button></div>
</div><!--"widget-title"-->
</div> <!--widget-->
</div>
</form>
<?php
}

function dateDifference2($date_1 , $date_2 , $differenceFormat = '%a' )
{
    $datetime1 = date_create($date_1);
    $datetime2 = date_create($date_2);
    
    $interval = date_diff($datetime1, $datetime2);
    
    return $interval->format($differenceFormat);
    
}

function search_pickup_test_payment_approval_submit() {

$condition = '';

if (isset($_POST['chk_report_no'])) {
    $report_no = $_POST['report_no'];
    $condition.=" AND u.test_result_no='$report_no' ";
}
if (isset($_POST['chk_invice_no'])) {
    $invice_no = $_POST['invice_no'];
    $condition.=" AND u.invoice_no='$invice_no' ";
}
if (isset($_POST['chk_season'])) {
    $ord_season = $_POST['ord_season'];
    $ord_season_year = $_POST['ord_season_year'];
    $condition.=" AND u.ord_season='$ord_season' AND u.ord_season_year=$ord_season_year ";
}
if (isset($_POST['chk_lab_name'])) {
    $lab_name = $_POST['lab_name'];
    $condition.=" AND u.test_lab='$lab_name' ";
}
if (isset($_POST['chk_cust_name'])) {
    $cust_code = $_POST['cust_code'];
    $condition.=" AND u.cust_code='$cust_code' ";
}
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>PICKUP TEST PAYMENT APPROVAL</h4></div>
</div>
<div class="row-fluid">
<div class="col-sm-12">
<div class="" id="result_for_release">
</div>
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
<input type="hidden" name="sql" value="pickup_test_request_submit">
<div class="widget">
<div class="widget-title">
</div>

<div class="padded table-responsive">
<?php
include('admin/connection.php');

$sql = "SELECT distinct tbl_test_result_status.test_result_no, tbl_order.ord_season, tbl_order.ord_season_year, tbl_test_request.test_lab
, tbl_test_request.package_code, view_test_report_wise_FOB_qty_cost.totalqty, tbl_test_result_status.trf_file_path
, tbl_test_result_status.invoice_no, tbl_test_result_status.trf_no
, view_test_report_wise_FOB_qty_cost.cost, tbl_order.currency, tbl_test_result_status.inv_file_path
, tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency
, tbl_test_result_status.inv_send_date, tbl_test_result_status.inv_rec_date
, tbl_test_result_status.payment_status
, tbl_test_result_status.inv_payment_date
FROM
tbl_test_result_status
INNER JOIN tbl_testing_sample ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code
RIGHT OUTER JOIN tbl_test_request ON tbl_testing_sample.order_id = tbl_test_request.order_id
JOIN tbl_order ON tbl_test_request.order_id = tbl_order.order_id
LEFT OUTER JOIN view_test_report_wise_FOB_qty_cost ON view_test_report_wise_FOB_qty_cost.test_result_no = tbl_test_result_status.test_result_no
WHERE tbl_order.order_status=1 AND tbl_test_result_status.payment_approval_status=1 $condition";



$sql="SELECT distinct u.[test_result_no] ,[ord_season] ,[ord_season_year] ,[totalqty] ,u.[file_path] ,u.[invoice_no] ,[cost] ,[currency] ,u.[inv_file_path] ,u.[invoice_value] ,u.[inv_currency] ,u.[inv_send_date] ,u.[inv_rec_date] ,u.[payment_status] ,u.[inv_payment_date] ,u.[payment_approval_status] ,[Test_type] ,trs.trf_no ,trs.trf_file_path , u.package_code
FROM [veiw_test_selftest_approval_union] u, view_test_report_for_approval r left outer join tbl_test_result_status trs on r.test_result_no =trs.test_result_no 
  where u.[payment_approval_status]=1 and r.test_result_no=u.test_result_no and r.[payment_approval_status]=1 $condition";


$sql="SELECT distinct u.[test_result_no] ,[ord_season] ,[ord_season_year] ,[totalqty] ,u.[file_path] ,u.[invoice_no] ,[cost] ,[currency] ,u.[inv_file_path] ,u.[invoice_value] ,u.[inv_currency] ,u.[inv_send_date] ,u.[inv_rec_date] ,u.[payment_status] ,u.[inv_payment_date] ,u.[payment_approval_status] ,[Test_type] , case when stf.self_trf_no IS null then trs.trf_no else stf.self_trf_no end as trf_no 
  ,case when strf_file_path is null then trs.trf_file_path else strf_file_path end as trf_file_path , u.package_code
FROM [veiw_test_selftest_approval_union] u
 inner join view_test_report_for_approval r on r.test_result_no=u.test_result_no
 left outer join tbl_test_result_status trs on r.test_result_no =trs.test_result_no
   left outer join  
  (select tsr.test_result_no, ts.self_trf_no,ts.strf_file_path from  [tbl_test_self_result] tsr,  [tbl_test_self] ts
  where tsr.str_no=ts.sl) stf on stf.test_result_no=u.[test_result_no]
  where u.[payment_approval_status]=1 and r.test_result_no=u.test_result_no and r.[payment_approval_status]=1  $condition";

//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");
$rst = odbc_exec($conn_db, $sql);
$sTable = ' Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3"';
$sRow = '';
?>
<table  Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3">
<thead>
<tr><td>Test</td>
<th>Season</th><th>Report Number</th><th>Package</th><th>Package Qnty.</th><!--<th>TRF No</th>--><th>FOB Cost</th><th>Currency</th><th>Invoice Number</th><th>Inv. Value</th>
<th>Inv. Currency</th><th>Inv. Received Date</th><th>Inv. Sent Date</th><th>Aging</th><th>Payment Status</th><th>TRF No</th><th></th>
</tr>
</thead>
<tbody>
<?php
while (odbc_fetch_row($rst)) {
    if(odbc_result($rst, "Test_type") =="SELF TEST"){
        echo '<tr class="alert alert-success">';
    }else{
        echo '<tr>';
    }
echo '<td>' . odbc_result($rst, "Test_type") . '</td>'
. '<td>' . odbc_result($rst, "ord_season") .  odbc_result($rst, "ord_season_year") . '</td>';
//. '<td>' . odbc_result($rst, "test_lab") . '</td>'
if(odbc_result($rst, "file_path")==""){
echo  '<td>' . odbc_result($rst, "test_result_no") . '</td>';

}else{
echo '<td><a href="' . odbc_result($rst, "file_path") . '" target="_Blank">' . odbc_result($rst, "test_result_no") . '</a></td>';

}
echo '<td>' . odbc_result($rst, "package_code") . '</td>'.
 '<td>' . odbc_result($rst, "totalqty") . '</td>'
//. '<td><a href="' . odbc_result($rst, "trf_file_path") . '" target="_Blank">' . odbc_result($rst, "trf_no") . '</a></td>'
. '<td>' . odbc_result($rst, "cost") . '</td>'
. '<td>' . odbc_result($rst, "currency") . '</td>';

if(odbc_result($rst, "inv_file_path")==""){

echo '<td>' . odbc_result($rst, "invoice_no") . '</td>';
}else{

echo '<td><a href="' . odbc_result($rst, "inv_file_path") . '"  target="_Blank">' . odbc_result($rst, "invoice_no") . '</a></td>';
}
echo '<td>' . odbc_result($rst, "invoice_value") . '</td>'
. '<td>' . odbc_result($rst, "inv_currency") . '</td>'
//. '<td>' . odbc_result($rst, "update_by") . '</td>'
. '<td>' . date('j - M', strtotime(odbc_result($rst, "inv_rec_date"))) . '</td>'
. '<td>' . date('j - M', strtotime(odbc_result($rst, "inv_send_date"))) . '</td>'

. '<td>'. dateDifference2(date("Y-m-d") , date("Y-m-d", strtotime(odbc_result($rst, "inv_rec_date")))) .'</td>
<td>'. odbc_result($rst, "payment_status") . '</td>';
echo '</td>';
$days = odbc_result($rst, "trf_no");
if(odbc_result($rst,"trf_file_path")!=""){
echo '<td><a href="'.odbc_result($rst,"trf_file_path").'" target="_Blank">'. $days.'</a></td>';
}else{
	echo '<td>'. $days.'</td>';
}
echo '<td><button type="button" class="approval_active btn-success" title="Yes"  id="' . odbc_result($rst, 'test_result_no') . '"><i class="fa fa-check"></i></button> <button type="button" class="approval_inactive btn-danger" title="No"  id="' . odbc_result($rst, 'test_result_no') . '"><i class="fa fa-times"></i></button> <button type="button" class="moreFields btn-default" title="Details" value="'.odbc_result($rst, "test_result_no").'"><i class="fa fa-external-link"></i></button></td>'
//. '<td>' . date('j - M', strtotime(odbc_result($rst, "inv_payment_date"))) . '</td>'
. '</tr>';
}
?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="modal fade" id="uimodal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
       
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script>
$('document').ready(function(){
    $("body").on("click",'.moreFields',function() {
        var report_no = $(this).val();
      $.ajax({
            url: "include/testing/ib_test_request.php",
            data: {'token':'test_payment_approval_details','report_no': report_no},
            beforeSend:function(){
            },
            success: function(r) {
                $(".modal-body").html(r);
                $("#uimodal").modal("show");
            }
        });
    });

    /** Approval status update **/
    $("body").on("click",'.approval_active',function() {

        var the=$(this); 
        var report_no =the.attr("id");
        var x=confirm("Do you want to approve the report "+report_no+"??");
        if(x==1){
        
              $.ajax({
                    url: "include/testing/ib_test_request.php",
                    data: {'token':'test_payment_approval_active','report_no': report_no},
                    success: function(r) {
                        if(r==1){
                            alert("Successfully payment approved.");
                            the.closest("tr").remove();
                        }else{
                            alert("Payment approval unsuccessful.");
                        }
                    }
                });
        }
    });

    /** Not Approval status update **/
    $("body").on("click",'.approval_inactive',function() {
          var the=$(this); 
        var report_no =the.attr("id");
        var x=confirm("Do you not want to approve the report "+report_no+" for payment??");
        if(x==1){
        
      $.ajax({
            url: "include/testing/ib_test_request.php",
            data: {'token':'test_payment_approval_inactive','report_no': report_no},
            success: function(r) {
                if(r==1){
                    alert("Payment not approved.");
                    $("#"+serial).closest("tr").remove();
                }else{
                    alert("Payment not approved fail.");
                }
            }
        });
    }
    });
});
</script>

<?php
}


// TEST PAYMENT
function pickup_test_payment_status() {
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>TEST PAYMENT STATUS SEARCH</h4></div>
</div>
<div class="row-fluid">
<form method="POST" action="home_testing.php" id="search_form_for_test" >
<input type="hidden" name="sql" value="search_pickup_test_payment_status_submit">
<div class="col-sm-3">
<div class="widget">
<div class="widget-title">SEARCH CRITERIA</div><!--"widget-title"-->
<div class="padded">
<div class="row-fluid">
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_report_no" name="chk_report_no" value="report_no" class="styled" type="checkbox">
		<label for="chk_report_no">REPORT NO</label>
	</div>
	<div class="col-sm-12">
		<input type="text" name="report_no" id="report_no" >
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_invice_no" name="chk_invice_no" value="invice_no" class="styled" type="checkbox">
		<label for="chk_invice_no">INVICE NO</label>
	</div>
	<div class="col-sm-12">
		<input type="text" name="invice_no" id="invice_no" >
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
		<label for="chk_season">SEASON</label>
	</div>
	<div class="col-sm-12">
		<select class="input-small" name="ord_season" >
			<option></option>
			<option value="SS">SS</option>
			<option value="AW">AW</option>
		</select>
		<select class="input-small" name="ord_season_year" >
			<option></option>
			<?php
			include('admin/connection.php');
			$rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
			while (odbc_fetch_row($rs)) {
			$ord_season_year = odbc_result($rs, "ord_season_year");
			echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
			}
			?>
		</select>
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_lab_name" name="chk_lab_name" value="lab_name" class="styled" type="checkbox">
		<label for="chk_lab_name">LAB NAME</label>
	</div>
	<div class="col-sm-12">
		<select type="text" class="form-control" id="lab_name" name="lab_name">
			<option></option>
			<?php
			$sql = "SELECT * FROM tbl_testing_lab ORDER BY lab_name ASC";
			$rs = odbc_exec($conn_db, $sql);
			if (!$rs) { exit("Error in SQL" . $rs); }
			while (odbc_fetch_row($rs)) {
				$lab_short_name = odbc_result($rs, "lab_short_name");
				$lab_name = odbc_result($rs, "lab_name");
				echo '<option value="' . $lab_name . '">' . mb_strtoupper($lab_name) . '</option>';
			}
			?>
		</select>
	</div>
	<div class="col-sm-12 checkbox checkbox-info">
		<input id="chk_pay_status" name="chk_pay_status" value="pay_status" class="styled" type="checkbox">
		<label for="chk_pay_status">INV. PAYMENT STATUS</label>
	</div>
	<div class="col-sm-12">
		<select type="text" class="form-control" id="pay_status" name="pay_status">
			<option></option>
			<option value="YES">YES</option>
			<option value="NO">NO</option>
		</select>
	</div>
</div>
</div><!--padded-->
<div class="widget-title">
<div class="pull-right"><button class="btn btn-primary" type="submit">SEARCH</button></div>
</div><!--"widget-title"-->
</div> <!--widget-->
</div>
</form>
<?php
}

function search_pickup_test_payment_status_submit() {

$condition = '';

if (isset($_POST['chk_report_no'])) {
	$report_no = $_POST['report_no'];
	$condition.=" AND u.test_result_no='$report_no' ";
}
if (isset($_POST['chk_invice_no'])) {
	$invice_no = $_POST['invice_no'];
	$condition.=" AND u.invoice_no='$invice_no' ";
}
if (isset($_POST['chk_season'])) {
	$ord_season = $_POST['ord_season'];
	$ord_season_year = $_POST['ord_season_year'];
	$condition.=" AND u.ord_season='$ord_season' AND u.ord_season_year=$ord_season_year ";
}
if (isset($_POST['chk_lab_name'])) {
	$lab_name = $_POST['lab_name'];
	$condition.=" AND u.test_lab='$lab_name' ";
}
if (isset($_POST['chk_pay_status'])) {
	$pay_status = $_POST['pay_status'];
	$condition.=" AND u.cust_code='$pay_status' ";
}
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>TEST PAYMENT STATUS</h4></div>
</div>
<div class="row-fluid">
<div class="col-sm-12">
<div class="widget">
<div class="widget-title">
</div>

<div class="padded table-responsive">
<?php
include('admin/connection.php');

$sql = "SELECT tbl_order.ord_season, tbl_order.ord_season_year, tbl_test_request.test_lab, tbl_test_result_status.file_path, tbl_test_result_status.test_result_no, tbl_test_request.package_code, view_test_report_wise_FOB_qty_cost.totalqty, view_test_report_wise_FOB_qty_cost.cost, tbl_test_result_status.trf_file_path, tbl_test_result_status.trf_no, tbl_order.currency, tbl_test_result_status.inv_file_path, tbl_test_result_status.invoice_no, tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency, tbl_test_result_status.update_by, tbl_test_result_status.inv_rec_date, tbl_test_result_status.inv_send_date, tbl_test_result_status.inv_payment_date, tbl_test_result_status.sl
, tbl_order.cust_name, tbl_order.cust_item_no, tbl_order.price
, tbl_order.shop_order_no, tbl_order.apex_sales_part, tbl_order.cust_code, tbl_testing_sample.sample_req_code, tbl_testing_sample.sample_qty
, tbl_test_result_status.result
, tbl_test_request.order_id
, CONVERT(VARCHAR, tbl_test_result_status.result_date, 107) result_date
, tbl_test_result_status.payment_status
, tbl_test_request.entry_date as request_date, tbl_test_request.ref_articles
FROM
tbl_test_result_status
INNER JOIN tbl_testing_sample ON tbl_test_result_status.sample_req_code = tbl_testing_sample.sample_req_code
RIGHT OUTER JOIN tbl_test_request ON tbl_testing_sample.order_id = tbl_test_request.order_id
JOIN tbl_order ON tbl_test_request.order_id = tbl_order.order_id
LEFT OUTER JOIN view_test_report_wise_FOB_qty_cost ON view_test_report_wise_FOB_qty_cost.test_result_no = tbl_test_result_status.test_result_no
WHERE 
tbl_order.order_status=1 AND tbl_test_result_status.payment_approval_status=3 $condition";


$sql="SELECT distinct  u.[test_result_no]
      ,[ord_season]
      ,[ord_season_year]
      ,[totalqty]
      ,[file_path]
      ,[invoice_no]
      ,[cost]
      ,[currency]
      ,[inv_file_path]
      ,[invoice_value]
      ,[inv_currency]
      ,[inv_send_date]
      ,[inv_rec_date]
      ,[payment_status]
      ,[inv_payment_date]
      ,u.[payment_approval_status]
      ,[Test_type]
      ,[update_by]
  FROM [veiw_test_selftest_approval_union] u, view_test_report_for_approval r
  where u.[payment_approval_status]=3 and r.test_result_no=u.test_result_no and r.[payment_approval_status]=3 $condition";






$rst = odbc_exec($conn_db, $sql);
$sTable = ' Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3"';
$sRow = '';
//echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>';
//  echo ODBCToHTMLTable($rst, $sTable, $sRow);
?>
<table  Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3"><thead><tr>
<th>Season</th><th>Report Number</th><th>Package Qnty.</th><th>FOB Cost</th><th>Currency</th><th>Invoice Number</th><th>Inv Value</th><th>Inv Currency</th><th>Approved By</th><th>Inv Received Date</th><th>Inv Sent Date</th><th>Inv Payment Status</th>
<!-- <th>Payment Date</th> -->
</tr></thead><tbody>
<?php
while (odbc_fetch_row($rst)) {
echo '<tr>'
. '<td>' . odbc_result($rst, "ord_season") .  odbc_result($rst, "ord_season_year") . '</td>';
//. '<td>' . odbc_result($rst, "test_lab") . '</td>'
if(odbc_result($rst, "file_path")==''){
    echo '<td>' . odbc_result($rst, "test_result_no") . '</td>';
}else{
    echo '<td><a href="' . odbc_result($rst, "file_path") . '" target="_Blank">' . odbc_result($rst, "test_result_no") . '</a></td>';
}

//. '<td>' . odbc_result($rst, "package_code") . '</td>'
echo '<td>' . odbc_result($rst, "totalqty") . '</td>'
. '<td>' . odbc_result($rst, "cost") . '</td>'
. '<td>' . odbc_result($rst, "currency") . '</td>';

if(odbc_result($rst, "inv_file_path")==''){
echo'<td>' . odbc_result($rst, "invoice_no") . '</td>';

}else{
echo'<td><a href="' . odbc_result($rst, "inv_file_path") . '"  target="_Blank">' . odbc_result($rst, "invoice_no") . '</a></td>';
}

echo '<td>' . odbc_result($rst, "invoice_value") . '</td>'
. '<td>' . odbc_result($rst, "inv_currency") . '</td>'
. '<td>' . odbc_result($rst, "update_by") . '</td>'
. '<td>' . date('j M', strtotime(odbc_result($rst, "inv_rec_date"))) . '</td>'
. '<td>' . date('j M', strtotime(odbc_result($rst, "inv_send_date"))) . '</td>'
. '<td><button type="button" class="approval_status_active" id="' . odbc_result($rst, 'test_result_no') . '">YES</button></td>'
//. '<td>' . date('j M', strtotime(odbc_result($rst, "inv_payment_date"))) . '</td>'
. '</tr>';
}
?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<script>
$('document').ready(function(){
	/** payment status update **/
	$("body").on("click",'.approval_status_active',function() {
		var serial = $(this).attr("id");
	  $.ajax({
			url: "include/testing/ib_test_request.php",
			data: {'token':'test_payment_approval_status_active','report_no': serial},
			success: function(r) {
                
				if(r==1){
					alert("Operation Successfully Completed");
					$("#"+serial).closest("tr").remove();
				}else{
					alert("Operation Fail");
				}
			}
		});
	});

	/** payment status update **/
	/* $("body").on("click",'.approval_inactive',function() {
		var serial = $(this).attr("id");
	  $.ajax({
			url: "include/testing/ib_test_request.php",
			data: {'token':'test_payment_approval_inactive','sl': serial},
			success: function(r) {
				if(r==1){
					alert("Operation Successfully Completed");
					$("#"+serial).closest("tr").remove();
				}else{
					alert("Operation Fail");
				}
			}
		});
	}); */
});
</script>
<?php
}




function search_for_ref_article_modification2(){
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>TEST PAYMENT STATUS SEARCH</h4></div>
</div>
<div class="row-fluid">
<form method="POST" action="home_testing.php" id="search_form_for_test" >
<input type="hidden" name="sql" value="search_test_ref_aticle_submit2">
<div class="col-sm-offset-4 col-sm-4">
<div class="widget">
<div class="widget-title">SEARCH CRITERIA</div><!--"widget-title"-->
<div class="padded">
    <input type="text" id="test_order_id" name="order_id" class="form-control" placeholder="Order Id">
</div><!--padded-->
<div class="widget-title">
<div class="pull-right"><button class="btn btn-primary" type="submit">SEARCH</button></div>
</div><!--"widget-title"-->
</div> <!--widget-->
</div>
</form>
<?php
}


function search_test_ref_aticle_submit2(){
    include "admin/connection.php";

     $order_id=$_POST["order_id"];

   $q="SELECT tr.tr_id, tr.order_id, ta.order_id, ta.ref_art_id, ta.ref_articles, ta.ref_article_cust_code from tbl_test_request tr left outer join [tbl_test_request_ref_articles] ta on tr.tr_id=ta.tr_id and tr.order_id=ta.order_id
    where  tr.order_id=$order_id";


          $r=odbc_exec($conn_db, $q);
         
          $r2=odbc_exec($conn_db, $q);
         $tr_id_1=odbc_result($r2, "tr_id");
         
        $str="SELECT order_id, cust_name, cust_item_no, apex_sales_part, last, upper_leather_1 FROM tbl_order where order_id=$order_id";
        $o=odbc_exec($conn_db, $str);
?>

<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>TEST PAYMENT STATUS SEARCH</h4></div>
</div>
<div class="row-fluid">
    <div class="col-sm-4">
       <div class="panel panel-default">
        <div class="panel-heading"><a class="btn" href="home_testing.php?m=search_for_ref_article_modification">Back to Search</a></div>
        <div class="panel-body">
        <table class="table table-bordered table-condensed">
        <?php
            $row=odbc_num_fields($o);
            for($i=1;$i<=$row; $i++){
                echo '<tr><th>'. strtoupper(str_replace("_", " ", odbc_field_name($o, $i))).'</th><td>'.odbc_result($o, $i).'</td></tr>';
            }
        ?>

    </table>

    </div>
</div>
    </div>
<form method="POST" action="home_testing.php" id="search_form_for_test" >
<input type="hidden" name="sql" value="test_ref_aticle_submit_for_update">
<div class="col-sm-6">
<div class="widget">
<div class="widget-title">Ref Article <span class="pull-right btn btn-success" id="add_ref"><i class="fa fa-plus"></i></span> </div><!--"widget-title"-->
<div class="padded">
    <?php


echo '<table id="re_art_dtls" class="table">';
          


          $tr_id="";
          while (odbc_fetch_row($r)) {
            $ref_art=odbc_result($r,"ref_articles");
            $ref_article_cust_code=odbc_result($r, "ref_article_cust_code");
            $ref_cust=ReturnFieldValue("tbl_customer","cust_code='$ref_article_cust_code'","cust_name");
            $tr_id=odbc_result($r,"tr_id");
              echo '<tr>
              <th><input type="hidden" name="ref_articles[]" class="form-control" value="'.$ref_art.'">'.$ref_art.'</th>
              <th><input type="hidden" name="ref_article_cust_code[]" class="form-control" value="'.$ref_article_cust_code.'">'.$ref_cust.'</th>
              ';
              echo '<th><span class="btn btn-mini btn-danger ref_remove"><i class="fa fa-times"></span></th></tr>';
          }

   echo '</table>';
    ?>
<input type="hidden" name="order_id" value="<?php echo $order_id;?>">
<input type="hidden" name="tr_id" value="<?php echo $tr_id_1;?>">

</div><!--padded-->
<div class="widget-title">
<div class="pull-right"><button class="btn btn-primary" type="submit">SAVE</button></div>
</div><!--"widget-title"-->
</div> <!--widget-->
</div>
</form>

<script type="text/javascript">
    jQuery("document").ready(function(){

        var customer_option="";

                        $.ajax({
                            url:"ajax_cust.php",
                            data:{token:"get_customers"},
                            beforeSend:function(){
                                customer_option="<option>Select Customer</option>";
                            },
                            success:function(data){
                                var obj=$.parseJSON(data);
                                $.each(obj, function(i,j){
                                   customer_option+='<option value="'+j.cust_code+'">'+ j.cust_name+'</option>';
                                })
                            },
                            complete:function(){

                                $(".ref_customer").html(customer_option);
                            }
                        })

        var  div_id=10;

        jQuery("body").on("click",".ref_remove",function(){
            $(this).closest("tr").remove();
        })

        jQuery("body").on("click","#add_ref",function(){
            
            var new_row='<tr><th><input type="text" class="form-control" name="ref_articles[]" required></th>'
                        +'<th><select name="ref_article_cust_code[]" class="ref_customer"></select>'
                        +'<th><span class="btn btn-mini btn-danger ref_remove"><i class="fa fa-times"></span></th></tr>';
            

            $("#re_art_dtls").append(new_row);
             $(".ref_customer").html(customer_option);

             div_id++;

        })
    });
</script>
    <?php

}

function test_ref_aticle_submit_for_update2(){


    include("admin/connection.php");
    odbc_autocommit($conn_db,false);

    $order_id=$_POST["order_id"];
    $tr_id=$_POST["tr_id"];


   $qry="DELETE from tbl_test_request_ref_articles WHERE order_id= $order_id AND tr_id=$tr_id ";
    odbc_exec($conn_db, $qry);
    
    if(isset($_POST["ref_articles"])){
        $values="";    
        foreach ($_POST["ref_articles"] as $key => $art) {
            $ref_article_cust_code=$_POST["ref_article_cust_code"][$key];
            $values.="($tr_id,$order_id,'$art','$ref_article_cust_code'),";
        }
        $values=rtrim($values,",");

     $q="INSERT INTO tbl_test_request_ref_articles (tr_id,order_id,ref_articles,ref_article_cust_code) VALUES ".$values;
        odbc_exec($conn_db, $q);
    }

  $Query="
        UPDATE tr
        SET tr.ref_articles= x.ref_aticles
        FROM tbl_test_request tr,
        (
        SELECT order_id,tr_id, 
        ref_aticles=STUFF 
        ( 
             ( 
               SELECT DISTINCT ', ' + CAST(ref_articles AS VARCHAR(MAX)) 
               FROM tbl_test_request_ref_articles t2  
               WHERE t2.order_id = t1.order_id AND t2.tr_id=t1.tr_id  
               FOR XML PATH('') 
             ),1,1,'' 
        ) 
        FROM tbl_test_request t1 
        GROUP BY  order_id,tr_id
        )x
        WHERE tr.order_id=x.order_id
        and tr.order_id in($order_id)";

    odbc_exec($conn_db, $Query);

    if(!odbc_error()){
        odbc_commit($conn_db);
        message("Update Successfully Complete");
    }else{
        odbc_rollback($conn_db);
        message("Operation Fail");
    }

    odbc_close($conn_db);

}



/*
test Payment Status
abid
26 07 2018
*/

function test_payment_summary2() {
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>TEST PAYMENT SUMMARY SEARCH</h4></div>
</div>
<div class="row-fluid">
<form method="POST" action="home_testing.php" id="search_form_for_test" >
<input type="hidden" name="sql" value="test_payment_summary_submit2">
<div class="col-sm-3">
<div class="widget">
<div class="widget-title">SEARCH CRITERIA</div><!--"widget-title"-->
<div class="padded">
<div class="row-fluid">
    <div class="col-sm-12 checkbox checkbox-info">
        <input id="chk_report_no" name="chk_report_no" value="report_no" class="styled" type="checkbox">
        <label for="chk_report_no">REPORT NO</label>
    </div>
    <div class="col-sm-12">
        <input type="text" name="report_no" id="report_no" >
    </div>
    <div class="col-sm-12 checkbox checkbox-info">
        <input id="chk_invice_no" name="chk_invice_no" value="invice_no" class="styled" type="checkbox">
        <label for="chk_invice_no">INVICE NO</label>
    </div>
    <div class="col-sm-12">
        <input type="text" name="invice_no" id="invice_no" >
    </div>
    <div class="col-sm-12 checkbox checkbox-info">
        <input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
        <label for="chk_season">SEASON</label>
    </div>
    <div class="col-sm-12">
        <select class="input-small" name="ord_season" >
            <option></option>
            <option value="SS">SS</option>
            <option value="AW">AW</option>
        </select>
        <select class="input-small" name="ord_season_year" >
            <option></option>
            <?php
            include('admin/connection.php');
            $rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
            while (odbc_fetch_row($rs)) {
            $ord_season_year = odbc_result($rs, "ord_season_year");
            echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
            }
            ?>
        </select>
    </div>
    <div class="col-sm-12 checkbox checkbox-info">
        <input id="chk_lab_name" name="chk_lab_name" value="lab_name" class="styled" type="checkbox">
        <label for="chk_lab_name">LAB NAME</label>
    </div>
    <div class="col-sm-12">
        <select type="text" class="form-control" id="lab_name" name="lab_name">
            <option></option>
            <?php
            $sql = "SELECT * FROM tbl_testing_lab ORDER BY lab_name ASC";
            $rs = odbc_exec($conn_db, $sql);
            if (!$rs) { exit("Error in SQL" . $rs); }
            while (odbc_fetch_row($rs)) {
                $lab_short_name = odbc_result($rs, "lab_short_name");
                $lab_name = odbc_result($rs, "lab_name");
                echo '<option value="' . $lab_name . '">' . mb_strtoupper($lab_name) . '</option>';
            }
            ?>
        </select>
    </div>
    <div class="col-sm-12 checkbox checkbox-info">
        <input id="chk_cust_name" name="chk_cust_name" value="cust_name" class="styled" type="checkbox">
        <label for="chk_cust_name">CUSTOMER NAME</label>
    </div>
    <div class="col-sm-12">
        <select type="text" class="form-control" id="cust_code" name="cust_code"><option></option>
            <?php
            $sql = "SELECT * FROM tbl_customer ORDER BY cust_name ASC";
            $rs = odbc_exec($conn_db, $sql);
            if (!$rs) {
            exit("Error in SQL" . $rs);
            }
            while (odbc_fetch_row($rs)) {
            $cust_code = odbc_result($rs, "cust_code");
            $cust_name = odbc_result($rs, "cust_name");
            echo '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
            }
            ?>
        </select>
    </div>
</div>
</div><!--padded-->
<div class="widget-title">
<div class="pull-right"><button class="btn btn-primary" type="submit">SEARCH</button></div>
</div><!--"widget-title"-->
</div> <!--widget-->
</div>
</form>
<?php
}

function test_payment_summary_submit2() {

$condition = '';

if (isset($_POST['chk_report_no'])) {
    $report_no = $_POST['report_no'];
    $condition.=" AND u.test_result_no='$report_no' ";
}
if (isset($_POST['chk_invice_no'])) {
    $invice_no = $_POST['invice_no'];
    $condition.=" AND u.invoice_no='$invice_no' ";
}
if (isset($_POST['chk_season'])) {
    $ord_season = $_POST['ord_season'];
    $ord_season_year = $_POST['ord_season_year'];
    $condition.=" AND u.ord_season='$ord_season' AND u.ord_season_year=$ord_season_year ";
}
if (isset($_POST['chk_lab_name'])) {
    $lab_name = $_POST['lab_name'];
    $condition.=" AND u.test_lab='$lab_name' ";
}
if (isset($_POST['chk_cust_name'])) {
    $cust_code = $_POST['cust_code'];
    $condition.=" AND u.cust_code='$cust_code' ";
}
?>
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding:1px;"><h4>PICKUP TEST PAYMENT SUMMARY</h4></div>
</div>
<div class="row-fluid">
<div class="col-sm-12">
<div class="" id="result_for_release">
</div>
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
<input type="hidden" name="sql" value="pickup_test_request_submit">
<div class="widget">
<div class="widget-title">
</div>

<div class="padded table-responsive">
<?php
include('admin/connection.php');


$sql="SELECT distinct u.cust_name, u.[test_result_no] ,[ord_season] ,[ord_season_year] ,[totalqty] ,u.[file_path] ,u.[invoice_no] ,[cost] ,[currency] ,u.[inv_file_path] ,u.[invoice_value] ,u.[inv_currency] ,u.[inv_send_date] ,u.[inv_rec_date] ,u.[payment_status] ,u.[inv_payment_date] ,u.[payment_approval_status] ,[Test_type] ,trs.trf_no ,trs.trf_file_path , u.package_code
FROM [veiw_test_selftest_approval_union] u, view_test_report_for_approval r left outer join tbl_test_result_status trs on r.test_result_no =trs.test_result_no 
  where  r.test_result_no=u.test_result_no  $condition";


//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
//$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");
$rst = odbc_exec($conn_db, $sql);
$sTable = ' Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3"';
$sRow = '';
?>
<table  Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3">
<thead>
<tr><td>Test</td><td>Customer</td>
<th>Season</th><th>Report Number</th><th>Package</th><th>Package Qnty.</th><!--<th>TRF No</th>--><th>FOB Cost</th><th>Currency</th><th>Invoice Number</th><th>Inv. Value</th>
<th>Inv. Currency</th><th>Inv. Received Date</th><th>Inv. Sent Date</th><th>Aging</th><th>Payment Status</th><th>TRF No</th>
</tr>
</thead>
<tbody>
<?php
while (odbc_fetch_row($rst)) {
    if(odbc_result($rst, "Test_type") =="SELF TEST"){
        echo '<tr class="alert alert-success">';
    }else{
        echo '<tr>';
    }
echo '<td>' . odbc_result($rst, "Test_type") . '</td>'.
'<td>' . odbc_result($rst, "cust_name") . '</td>'. '<td>' . odbc_result($rst, "ord_season") .  odbc_result($rst, "ord_season_year") . '</td>';
//. '<td>' . odbc_result($rst, "test_lab") . '</td>'
if(odbc_result($rst, "file_path")==""){
echo  '<td>' . odbc_result($rst, "test_result_no") . '</td>';

}else{
echo '<td><a href="' . odbc_result($rst, "file_path") . '" target="_Blank">' . odbc_result($rst, "test_result_no") . '</a></td>';

}
echo '<td>' . odbc_result($rst, "package_code") . '</td>'.
 '<td>' . odbc_result($rst, "totalqty") . '</td>'
//. '<td><a href="' . odbc_result($rst, "trf_file_path") . '" target="_Blank">' . odbc_result($rst, "trf_no") . '</a></td>'
. '<td>' . odbc_result($rst, "cost") . '</td>'
. '<td>' . odbc_result($rst, "currency") . '</td>';

if(odbc_result($rst, "inv_file_path")==""){

echo '<td>' . odbc_result($rst, "invoice_no") . '</td>';
}else{

echo '<td><a href="' . odbc_result($rst, "inv_file_path") . '"  target="_Blank">' . odbc_result($rst, "invoice_no") . '</a></td>';
}
echo '<td>' . odbc_result($rst, "invoice_value") . '</td>'
. '<td>' . odbc_result($rst, "inv_currency") . '</td>'
//. '<td>' . odbc_result($rst, "update_by") . '</td>'
. '<td>' . date('j - M', strtotime(odbc_result($rst, "inv_rec_date"))) . '</td>'
. '<td>' . date('j - M', strtotime(odbc_result($rst, "inv_send_date"))) . '</td>'

. '<td>'. dateDifference(date("Y-m-d") , date("Y-m-d", strtotime(odbc_result($rst, "inv_rec_date")))) .'</td>
<td>'. odbc_result($rst, "payment_status") . '</td>';
echo '</td>';
$days = odbc_result($rst, "trf_no");
if(odbc_result($rst,"trf_file_path")!=""){
echo '<td><a href="'.odbc_result($rst,"trf_file_path").'" target="_Blank">'. $days.'</a></td>';
}else{
    echo '<td>'. $days.'</td>';
}
echo ''
    //.'<td><button type="button" class="approval_active btn-success" title="Yes"  id="' . odbc_result($rst, 'test_result_no') . '"><i class="fa fa-check"></i></button> <button type="button" class="approval_inactive btn-danger" title="No"  id="' . odbc_result($rst, 'test_result_no') . '"><i class="fa fa-times"></i></button> <button type="button" class="moreFields btn-default" title="Details" value="'.odbc_result($rst, "test_result_no").'"><i class="fa fa-external-link"></i></button></td>'
//. '<td>' . date('j - M', strtotime(odbc_result($rst, "inv_payment_date"))) . '</td>'
. '</tr>';
}
?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
}
?>