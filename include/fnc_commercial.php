
<?php 
$com= new Commercial();
if (isset($_GET['token']) && $_GET['token'] == 'shop_order_remove' && isset($_GET['ord_id']) && isset($_GET['drf_inv'])) { //mojjammal
	if(file_exists("admin/connection.php")){
			include "admin/connection.php";		
		}else{
		include "../admin/connection.php";
		}
	require 'include/function_common.php';
	$drf_inv = trim($_POST['drf_inv']);
	$ord_id = trim($_POST['ord_id']);
	if (isset($drf_inv)) {
		$query = "UPDATE [tbl_shipment_planning_info_new] SET [booking_to_date] = NULL
		,[vessel_cut_off_date] = NULL
		,[forwarder_name] = NULL
		,[forwarder_apr_date] = NULL
		,[etd_origin_date] = NULL
		,[eta_dest_date] = NULL
		,[bl_rels_date] = NULL
		,[docsub_to_date] = NULL
		,[dhl_number] = NULL
		,[dhl_date] = NULL
		,[forwarder_apr_status] = NULL
		,[bank_name] = NULL
		,[payment_term] = NULL
		,[payment_mode] = NULL
		,[freight_term] = NULL
		,[shipment_mode] = NULL
		,[draft_inv_no] = NULL
		,[draft_inv_num] = NULL
		,[remarks] = NULL
		,[update_by] = NULL
		,[pln_exfactory_date] = NULL
		,[shipped_qty] = NULL
		,[balance_qty] = NULL
		,[l_c_no] = NULL
		,[last_shipment_dt] = NULL
		WHERE [order_id]='$ord_id' and [draft_inv_no]='$drf_inv'";
		odbc_exec($conn_db, $query);
		}
	exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="DRAFT_INVOICE_SELECT_BY_CUSTOMER" && isset($_GET['cust_code']) && $_GET['cust_code']!=""){

	//include '../admin/connection.php';
	if(file_exists("admin/connection.php")){
		include "admin/connection.php";		
	}else{
		include "../admin/connection.php";
	}
	
	$custcode=$_GET['cust_code'];
	$strlen_cc = trim($custcode);
	
	$sql="SELECT draft_inv_no, cust_code FROM [tbl_shipment_planning_invoice] WHERE active=1 AND cust_code='$strlen_cc' ORDER BY draft_inv_no DESC";
	$r=odbc_exec($conn_db,$sql);

	if(odbc_num_rows($r) > 0) {
		echo "<option value=''>SELECT DRAFT INVOICE</option>";
		while($row = odbc_fetch_object($r)) {
			echo "<option value='".$row->draft_inv_no."'>".mb_strtoupper($row->draft_inv_no)."</option>";
		}
	}else {
		echo "<option value=''>NOT FOUND DRAFT INVOICE</option>";
	}
	exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="DRAFT_INVOICE_REMOVED_BY_CUSTOMER" && isset($_GET['cust_code']) && $_GET['cust_code']!=""){
	if(file_exists("admin/connection.php")){
		include "admin/connection.php";		
	}else{
		include "../admin/connection.php";
	}
	
	$custcode=$_GET['cust_code'];
	$strlen_cc = trim($custcode);
	
	$sql="SELECT draft_inv_no, cust_code FROM [tbl_shipment_planning_invoice] WHERE active=1 AND cust_code='$strlen_cc' ORDER BY draft_inv_no DESC";
	$r=odbc_exec($conn_db,$sql);

	if(odbc_num_rows($r) > 0) {
		echo "<option value=''>SELECT DRAFT INVOICE</option>";
		while($row = odbc_fetch_object($r)) {
			echo "<option value='".$row->draft_inv_no."'>".mb_strtoupper($row->draft_inv_no)."</option>";
		}
	}else {
		echo "<option value=''>NOT FOUND DRAFT INVOICE</option>";
	}
	exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="check_and_get_shop_order_details"){
	$shop_order_no=$_GET["shop_order_no"];
	$return=[];

	$return["status"]="valid";
	$return["data"]=$com->get_commercial_info($shop_order_no);

echo json_encode($return);
exit;
};

class Commercial
{
	private $conn_db;
	private $conn_ifs;
	public function __construct()
	{
		if(file_exists("admin/connection.php")){
			include "admin/connection.php";		
		}else{
		include "../admin/connection.php";
		}
		$this->conn_db=$conn_db;
		$this->conn_ifs=$conn_ifs;
	}

	function check_shop_order($shop_order_no=""){
		if($shop_order_no!=""){
		$sql="SELECT * FROM tbl_order WHERE shop_order_no='".$shop_order_no."'";
		$r=odbc_exec($this->conn_db, $sql);
			if(odbc_num_rows($r)>0){
				return 1;
			}else{
				return 0;
			}
		}else{
			return -1;
		}
	}

	function get_commercial_info($shop_order_no=""){
		if($shop_order_no!==""){

		$sql="SELECT [sl]
		,[order_id]
		,[shop_order_no]
		,[booking_to_date]
		,[vessel_cut_off_date]
		,[forwarder_name]
		,[forwarder_apr_date]
		,[etd_origin_date]
		,[eta_dest_date]
		,[bl_rels_date]
		,[docsub_to_date]
		,[dhl_number]
		,[dhl_date]
		,[forwarder_apr_status]
		,[bank_name]
		,[payment_term]
		,[payment_mode]
		,[freight_term]
		,[shipment_mode]
		,[draft_inv_no]
		,[draft_inv_num]
		,[remarks]
		,[user_id]
		,[entry_date]
		,[update_by]
		,[production_status]
		,[pln_exfactory_date]
		,[pln_goods_rdy_date]
		,[confrm_goods_rdy_date]
		,[shipped_qty]
		,[balance_qty]
		,[l_c_no]
		,[last_shipment_dt]
		FROM [tbl_shipment_planning_info] WHERE shop_order_no='".$shop_order_no."'";
		
		$r=odbc_exec($this->conn_db, $sql);
			if(odbc_num_rows($r)>0){
				$return= odbc_fetch_array($r);
				return $return;
			
			}else{
				return 0;
			}

		}else{
			return -1;
		}
	}

	function shop_order_search_form(){
		$user_id=$_SESSION["SESS_MEMBER_ID"];
		?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span
					id="bom_structure_search_criteria"><i
						class="fa fa-search fa-2x text-center"></i></a> </span></li>

			<li style="text-align: center;"><a><button class='btn btn-link'>
						<i class="fa fa-save fa-2x text-center"></i>
					</button></a></li>

			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

			<div id="load" class="table-responsive"></div>
		</ul>
	</div>

	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHIPMENT PLANNING INFORMATION</h4>
				<div id="shop_order_search_form" style="display: none">
					<form id="shop_order_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="shop_order_search_form_submit">
						<table width="100%">
							<tr>
								<th>CUSTOMER</th><td>
									<select id="cust_code" name="cust_code" class="form-control">
										<option value="">ALL</option>
										<?php 
										$r=odbc_exec($this->conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");

										while (odbc_fetch_row($r)) {
											echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										}
										 ?>
									</select>
									</td>
							</tr>
							<tr>
								<th colspan="1">CD DATE</th>
								<td> FROM <input type="text" id="from_date" name="from_date" class="datepicker form-control input-small"> TO </td>
								<td><input type="text" id="to_date" name="to_date" class="datepicker form-control input-small"></td>
							</tr>
							<tr>
								<th colspan="1">INVOICE NO</th>
								<td> FROM <input type="text" id="invoice_no_f" name="invoice_no_f" pattern="\d*" class="form-control input-small"> TO </td>
								<td><input type="text" id="invoice_no_t" name="invoice_no_t" pattern="\d*" class="form-control input-small"></td>
							</tr>
							<tr>
								<th colspan="1">INVOICE TYPE</th>
								<td><select name="invoice_type" class="input-medium">
								<option value="1">GENERAL</option>
								<!--<option value="2">BREAK-DOWN</option>-->
								</select>
								</td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
		$("document").ready(function(){
		  $("#shop_order_search_form").dialog({
                    height: "auto",
                    width: "400px",
                    modal: true,
                    title: "SHOP ORDER SEARCH FORM",
                    buttons:
                            {
                                "SUBMIT": function () {
                                	$("#shop_order_search_form_submit").submit();
                               },
                               "CLOSE": function(){
                                    $(this).dialog("close");
                               }
                            }
                        });
		});
	</script>
		<?php
	}

	/** form **/

function shipment_planning_info_entry_form(){
?>
<form id="shipment_plan_entry_form_submit" method="POST" action="home_com.php">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="shipment_plan_entry_form_save">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHIPMENT PLANNING INFORMATION ENTRY</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
						<div class="col-md-4">
							<div class="widget">
								<div class="widget-title">
								</div>
								<div clas="padded" style="margin:10px;">
						<table width="100%" >
							<!--<tr>
								<th>Shop Order No</th><td><input type="text" id="shop_order_no" name="shop_order_no" class="form-control"></td>
							</tr>-->
							<tr>
								<th>Booking Date to Forwarder</th>
								<td>
									<input type="text" class="datepicker form-control" id="booking_date_to" name="booking_date_to">
								</td>
							</tr>
							<tr>
								<th>Vessel Cut-Off Date</th><td><input type="text" id="vessel_cut_off_date" name="vessel_cut_off_date" class="datepicker form-control"></td>
							</tr>
							<tr>
								<th>Forwarder Name</th><td><input type="text" class="form-control" id="forwarder_name" name="forwarder_name"></td>
							</tr>
							<tr>
								<th>Forwarder Approval Date</th><td><input type="text" class="datepicker form-control" id="forwarder_apr_date" name="forwarder_apr_date"></td>
							</tr>
							<tr>
								<th>Forwarder Approval Status</th>
								<td>
									<select name="forwarder_apr_status" id="forwarder_apr_status" class="form-control">
										<option value="Not Approved">Not Approved</option>		
										<option value="Approved">Approved</option>
									</select>
								</td>
							</tr>
							<tr>
								<th>Bank Name</th>
								<td>
									<select id="bank_name" name="bank_name" class="form-control">
										<option value=""></option>
										<option value="City Bank">City Bank</option>
										<option value="Bank Asia">Bank Asia</option>
										<option value="Eastern Bank">Eastern Bank</option>
									</select>
								</td>
							</tr>
							<tr>
								<th>Payment Term</th>
								<td>
									<select name="payment_term" id="payment_term" class="form-control">
										<option value="LC Not Received">LC Not Received</option>			
										<option value="LC Received">LC Received</option>		
										<option value="Contract-TT">Contract-TT</option>		
										<option value="Contract-CAD">Contract-CAD</option>		
									</select>
								</td>
							</tr>
							<tr>
								<th>Payment Mode</th>
								<td>
									<select name="payment_mode" id="payment_mode" class="form-control">
										<option value="Sight">Sight</option>			
										<option value="TT">TT</option>		
										<option value="30 days">30 days</option>	
										<option value="45 days">45 days</option>	
										<option value="60 days">60 days</option>	
										<option value="75 days">75 days</option>	
										<option value="90 days">90 days</option>	
									</select>
								</td>
							</tr>
							<tr>
								<th>Freight Term</th>
								<td>
									<select name="freight_term" id="freight_term" class="form-control">
										<option value="FOB">FOB</option>			
										<option value="CNF">CNF</option>		
										<option value="CIF">CIF</option>	
									</select>
								</td>
							</tr>
							<tr>
								<th>Shipment Mode</th>
								<td>
									<select name="shipment_mode" id="shipment_mode" class="form-control">
										<option value="AIR">AIR</option>			
										<option value="SEA">SEA</option>
										<option value="SEA-AIR">SEA-AIR</option>
										<option value="AIR-SEA">AIR-SEA</option>	
									</select>
								</td>
							</tr>
							<tr>
								<th>Invoice Number</th><td><input type="text" class="form-control input-mini" id="draft_inv_no" name="draft_inv_no"> &nbsp; <input type="text" class="form-control input-mini" pattern="\d*" id="draft_inv_num" name="draft_inv_num"></td>
							</tr>
							<tr>
								<th>Production Status</th><td><input type="test" name="production_status" id="production_status" class="form-control" readonly ></td>
							</tr>
							<tr>
								<th>ETD Origin</th><td><input type="text" class="datepicker form-control" id="etd_origin_date" name="etd_origin_date"></td>
							</tr>
							<tr>
								<th>ETA Destination</th><td><input type="text" class="datepicker form-control" id="eta_dest_date" name="eta_dest_date"></td>
							</tr>
							<tr>
								<th>BL Released Date</th><td><input type="text" class="datepicker form-control" id="bl_rels_date" name="bl_rels_date"></td>
							</tr>
							<tr>
								<th>Docs Submitted to Bank/Client/ Forwarder</th><td><input type="text" class="datepicker form-control" id="docsub_to_date" name="docsub_to_date"></td>
							</tr>
							<tr>
								<th>DHL Number</th><td><input type="text" class="form-control" id="dhl_number" name="dhl_number"></td>
							</tr>
							<tr>
								<th>DHL Date</th><td><input type="text" class="datepicker form-control" id="dhl_date" name="dhl_date"></td>
							</tr>
							<tr>
								<th>L/C No</th><td><input type="text" class="form-control" id="lc_no" name="lc_no"></td>
							</tr>
							<tr>
								<th>Last Shipment Date</th><td><input type="text" class="datepicker form-control" id="last_shipment_date" name="last_shipment_date"></td>
							</tr>
							<tr>
								<th>Ex-factory Date</th><td><input type="text" class="datepicker form-control" id="ex_factory_date" name="ex_factory_date"></td>
							</tr>
							<tr>
								<th>Remarks</th><td><textarea name="remarks" id="remarks" class="form-control"></textarea></td>
							</tr>
							
						</table>
					</div>
							</div>
					</div>
					<div class="col-md-8">
						<div class="widget">
							<div class="padded table-responsive" style="overflow-x:auto;">
								<?php
									$from_date=$_POST['from_date'];
									$to_date= $_POST['to_date'];
									$cust_code=$_POST['cust_code'];
									$invoice_no_f=$_POST['invoice_no_f'];
									$invoice_no_t=$_POST['invoice_no_t'];
									$invoice_type=$_POST['invoice_type'];
									
									$condition = "";
									if ($cust_code != ""){
										$condition .= " AND o.cust_code = '$cust_code'";
									}
									
									if (($invoice_no_f != "") && ($invoice_no_t != "")){
										if ($invoice_type == 2){
											$condition .= " AND s.draft_inv_num BETWEEN '$invoice_no_f' AND '$invoice_no_t'";
										} else {
											$condition .= " AND s.draft_inv_num BETWEEN '$invoice_no_f' AND '$invoice_no_t'";
										}
									}
								    
									if ($from_date != ""){
										$condition .= " AND o.cd_date BETWEEN '$from_date' AND '$to_date'";
									}
									
								   $qeury="SELECT o.order_id, o.cust_name, o.shop_order_no, o.cust_po_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.booking_to_date, s.vessel_cut_off_date, s.forwarder_name, s.forwarder_apr_date, s.forwarder_apr_status, s.etd_origin_date,s.eta_dest_date,s.bl_rels_date,s.docsub_to_date,s.dhl_number,s.dhl_date, s.payment_term, s.payment_mode, s.freight_term, s.shipment_mode, s.draft_inv_no, s.draft_inv_num, s.production_status, s.remarks, s.shipped_qty, s.balance_qty,s.l_c_no,s.last_shipment_dt,s.pln_exfactory_date
								   FROM tbl_order o LEFT OUTER JOIN tbl_shipment_planning_info s on o.order_id= s.order_id 
								   WHERE o.shop_order_no is not null $condition ORDER BY o.shop_order_no, o.cust_code, o.cd_date";

									$r=odbc_exec($this->conn_db, $qeury);

									$x=odbc_num_rows($r);

									if($x>0){
										?>
										<table class="table table-condensed table-bordered table-datatable " id="ship_info_table">
											<tr>
												<th><input type="checkbox" class="chk_boxes" label="Check All"  />Check All</th><th>Shop Order No</th><th>Apex Sales Part</th><th>Cust PO No</th><th>Draft Invoice</th><th>CD Date</th><th>Quantity</th><th>Shipped Qty</th><th>Customer</th><th>Cutoff Date</th><th>Forwarder Name</th><th>Forwarder Approval Date</th><th>Forwarder Approval Status</th><th>Booking date to Forwarder</th><th>ETD Origin Date</th><th>ETA Dest Date</th><th>BL Rel Date</th><th>Doc Sub To Date</th><th>DHL Number</th><th>DHL Date</th><th>Payment Term</th><th>Payment Mode</th><th>Freight Term</th><th>Shipment Mode</th><th>Production Status</th><th>Remarks</th>
											</tr>
										<?php

											while (odbc_fetch_row($r)) {
												echo '<tr><td><input class="chkbox" type="checkbox" name="order_id[]" value="'.odbc_result($r, "order_id").'"></td>'
													 .'<td>';
													if(odbc_result($r, "shop_order")!=""){
														echo '<span class="btn-link ship_info" id="'.odbc_result($r, "shop_order_no").'">'.odbc_result($r, "shop_order_no").'</span>';
													}else{
														echo '<span>'.odbc_result($r, "shop_order_no").'</span>';
													}


											echo   '</td>' 
													 
													 .'<td>'.odbc_result($r, "apex_sales_part").'</td>'
													 .'<td>'.odbc_result($r, "cust_po_no").'</td>'
													 .'<td>'.odbc_result($r, "draft_inv_no").''.odbc_result($r, "draft_inv_num").'</td>'
													 .'<td>';
													if(odbc_result($r, "cd_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "cd_date")));
													 }
													 echo '</td>';
													 echo '<td>';
													 echo '<input type="hidden" name="totalqty_'.odbc_result($r, "order_id").'" value="'.odbc_result($r, "totalqty").'">'.odbc_result($r, "totalqty");
													 echo '</td>';
													 echo '<td>';
													 if((odbc_result($r, "shipped_qty") == "") or (odbc_result($r, "shipped_qty") == null)){
														echo '<input type="text" name="ship_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="0">';
													 }else{
														echo '<input type="text" name="ship_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="'.odbc_result($r, "shipped_qty").'">';
													 }
													 echo '</td>';
													 echo '<td>'.odbc_result($r, "cust_name").'</td>';
													 echo '<td>';
													if(odbc_result($r, "vessel_cut_off_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "vessel_cut_off_date")));
													}
											echo   '</td>'
													 .'<td>'.odbc_result($r, "forwarder_name").'</td>'
													 .'<td>';
													 if(odbc_result($r, "forwarder_apr_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "forwarder_apr_date")));
													}
													 echo '</td>'
													 .'<td>'.odbc_result($r, "forwarder_apr_status").'</td>'
													 .'<td>';
													 if(odbc_result($r, "booking_to_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "booking_to_date")));
													}
													 echo '</td>'
													 .'<td>';
													 if(odbc_result($r, "etd_origin_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "etd_origin_date")));
													}
													 echo '</td>'
													 .'<td>';
													 if(odbc_result($r, "eta_dest_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "eta_dest_date")));
													}
													 echo '</td>'
													 .'<td>';
													 if(odbc_result($r, "bl_rels_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "bl_rels_date")));
													}
													 echo '</td>'
													 .'<td>';
													 if(odbc_result($r, "docsub_to_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "docsub_to_date")));
													}
													 echo '</td>'
													 .'<td>';
														echo odbc_result($r, "dhl_number");
													 echo '</td>'
													 .'<td>';
													 if(odbc_result($r, "dhl_date")==""){
														echo "";
													}else{
														echo date("d M, Y",strtotime(odbc_result($r, "dhl_date")));
													}
													 echo '</td>'
													 .'<td>'.odbc_result($r, "payment_term").'</td>'
													 .'<td>'.odbc_result($r, "payment_mode").'</td>'
													 .'<td>'.odbc_result($r, "freight_term").'</td>'
													 .'<td>'.odbc_result($r, "shipment_mode").'</td>'
													 .'<td>'.odbc_result($r, "production_status").'</td>'
													 .'<td>'.odbc_result($r, "remarks").'</td>'
													 .'</tr>';

											}
										?>

										</table>
										<?php
									}
								?>
							</div>
						</div>
					</div><!-- col-md-8 -->
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
<script>
	$("document").ready(function(){

		$("#ship_info_table td").attr("nowrap",true);

		 $("#shipment_plan_entry_form_submit").submit(function (event) {
            var r = confirm("Do you want to Save?");
            if (r == true) {
            	var x=$(".chkbox").is("checked");
            	if(x==false){
            	//	  alert("You must have to select atlist one Shop Order.");
                //    event.preventDefault();  
                } else {
                    return;
                }
            }
        });


	
	$(".ship_info").on("click",function(){
		var shop_ord=$(this).attr("id");

		$.ajax({
			url:"include/fnc_commercial.php",
			type:"GET",
			data:{token:"check_and_get_shop_order_details", shop_order_no:shop_ord},
			dataType:"JSON",
			success:function(result){
					var data=result['data'];
					
					$("#booking_date_to").val(data['booking_to_date']);
					$("#vessel_cut_off_date").val(data['vessel_cut_off_date']);
					$("#forwarder_name").val(data['forwarder_name']);
					$("#forwarder_apr_date").val(data['forwarder_apr_date']);
					$("#forwarder_apr_status").val(data['forwarder_apr_status']);
					$("#etd_origin_date").val(data['etd_origin_date']);
					$("#eta_dest_date").val(data['eta_dest_date']);
					$("#bl_rels_date").val(data['bl_rels_date']);
					$("#docsub_to_date").val(data['docsub_to_date']);
					$("#dhl_number").val(data['dhl_number']);
					$("#dhl_date").val(data['dhl_date']);
					$("#bank_name").val(data['bank_name']);
					$("#payment_term").val(data['payment_term']);
					$("#payment_mode").val(data['payment_mode']);
					$("#freight_term").val(data['freight_term']);
					$("#shipment_mode").val(data['shipment_mode']);
					$("#draft_inv_no").val(data['draft_inv_no']);
					$("#draft_inv_num").val(data['draft_inv_num']);
					$("#production_status").val(data['production_status']);
					$("#remarks").val(data['remarks']);
					$("#ex_factory_date").val(data['pln_exfactory_date']);
					$("#lc_no").val(data['l_c_no']);
					$("#last_shipment_date").val(data['last_shipment_dt']);
			}
		})


	})

	
	$('.chk_boxes').click(function(){
		var chk = $(this).attr('checked')?true:false;
		$('.chkbox').attr('checked',chk);
	});
	
	

	});


</script>
<?php
	}

function return_value($table,$condition="",$rturn_field_value){
	if($condition !=""){
		$condition=" WHERE ".$condition;
	}
	$r=odbc_exec($this->conn_db, "SELECT $rturn_field_value  FROM $table  $condition " );
	if(odbc_num_rows($r)>0){
		return odbc_result($r,1);
	}else{
		return "";
	}
}
function return_value_ifs($table,$condition="",$rturn_field_value){
	if($condition !=""){
		$condition=" WHERE ".$condition;
	}
	$r=odbc_exec($this->conn_ifs, "SELECT $rturn_field_value  FROM $table  $condition " );
	if(odbc_num_rows($r)>0){
		return odbc_result($r,1);
	}else{
		return "";
	}
}

function shipment_plan_entry_form_save(){
$com= new Commercial();

	$update_user = $_SESSION ['SESS_MEMBER_ID'];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		echo '<script>alert("Form Already submited")</script>';
		return false;
    endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		odbc_autocommit($this->conn_db, false);

		    //$shop_order_no ="'".$_POST["shop_order_no"]."'";
		    $booking_date_to ="'".$_POST["booking_date_to"]."'";
		    if($_POST["vessel_cut_off_date"]==""){
				$vessel_cut_off_date ="NULL";
		    }else{
		    	$vessel_cut_off_date ="'".$_POST["vessel_cut_off_date"]."'";
		    }
		    $forwarder_name ="'".$_POST["forwarder_name"]."'";
		    if($_POST["forwarder_apr_date"]==""){
				$forwarder_apr_date ="NULL";
		    }else{
		    	$forwarder_apr_date ="'".$_POST["forwarder_apr_date"]."'";
		    }
		    $forwarder_apr_status ="'".$_POST["forwarder_apr_status"]."'";
		    if($_POST["etd_origin_date"]==""){
				$etd_origin_date ="NULL";
		    }else{
		    	$etd_origin_date ="'".$_POST["etd_origin_date"]."'";
		    }
		    if($_POST["eta_dest_date"]==""){
				$eta_dest_date ="NULL";
		    }else{
		    	$eta_dest_date ="'".$_POST["eta_dest_date"]."'";
		    }
		    if($_POST["bl_rels_date"]==""){
				$bl_rels_date ="NULL";
		    }else{
		    	$bl_rels_date ="'".$_POST["bl_rels_date"]."'";
		    }
		    if($_POST["docsub_to_date"]==""){
				$docsub_to_date ="NULL";
		    }else{
		    	$docsub_to_date ="'".$_POST["docsub_to_date"]."'";
		    }
		    if($_POST["ex_factory_date"]==""){
				$ex_factory_date ="NULL";
		    }else{
		    	$ex_factory_date ="'".$_POST["ex_factory_date"]."'";
		    }
		    if($_POST["dhl_date"]==""){
				$dhl_date ="NULL";
		    }else{
		    	$dhl_date ="'".$_POST["dhl_date"]."'";
		    }
		    $dhl_number ="'".$_POST["dhl_number"]."'";
		    $bank_name ="'".$_POST["bank_name"]."'";
		    $payment_term ="'".$_POST["payment_term"]."'";
		    $payment_mode ="'".$_POST["payment_mode"]."'";
		    $freight_term ="'".$_POST["freight_term"]."'";
		    $shipment_mode ="'".$_POST["shipment_mode"]."'";
		    $draft_inv_no ="'".$_POST["draft_inv_no"]."'";
		    $draft_inv_num ="'".$_POST["draft_inv_num"]."'";
		    $production_status ="'".$_POST["production_status"]."'";
		    //$ex_factory_date ="'".$_POST["ex_factory_date"]."'";
			
		    $lc_no ="'".$_POST["lc_no"]."'";
			if($_POST["last_shipment_date"]==""){
				$last_shipment_date ="NULL";
		    }else{
		    	$last_shipment_date ="'".$_POST["last_shipment_date"]."'";
		    }
			
		    $remarks ="'".$_POST["remarks"]."'";
		    

		    $user_id="'".$_SESSION["SESS_MEMBER_ID"]."'";
		    $entry_date="'".date("Y-m-d")."'";
			$update_date = date('Y-m-d H:i:s');
		    $orderid=$_POST['order_id'];

		    $val="";
		    $orders="";

		    foreach ($orderid as $key => $value) {
		    	$order_id=$value;
		    	$shop_order_no= $this->return_value("tbl_order"," order_id=$order_id","shop_order_no");
				$chk = $this->return_value("tbl_shipment_planning_info"," shop_order_no='$shop_order_no'","order_id");
				$total_qty = $_POST["totalqty_".$order_id];
				$ship_qty = $_POST["ship_qty_".$order_id];
				$balance_qty = intval($total_qty) - intval($ship_qty);
				
if($chk!=""){
	odbc_exec($this->conn_db,"INSERT INTO tbl_shipment_planning_info_history SELECT * FROM tbl_shipment_planning_info WHERE order_id=$chk");
	$sql = "UPDATE tbl_shipment_planning_info SET order_id=$order_id, shop_order_no='$shop_order_no', booking_to_date=$booking_date_to, vessel_cut_off_date=$vessel_cut_off_date, forwarder_name=$forwarder_name, forwarder_apr_date=$forwarder_apr_date, forwarder_apr_status=$forwarder_apr_status, etd_origin_date=$etd_origin_date, eta_dest_date=$eta_dest_date, bl_rels_date=$bl_rels_date, docsub_to_date=$docsub_to_date, dhl_number=$dhl_number, dhl_date=$dhl_date, bank_name=$bank_name, payment_term=$payment_term, payment_mode=$payment_mode,freight_term=$freight_term,shipment_mode=$shipment_mode, draft_inv_no=$draft_inv_no, draft_inv_num=$draft_inv_num, shipped_qty=$ship_qty, balance_qty=$balance_qty, l_c_no=$lc_no, last_shipment_dt=$last_shipment_date, pln_exfactory_date=$ex_factory_date , remarks=$remarks, update_by='$update_user $update_date' WHERE order_id=$chk"; 	
}else{
	$sql = "INSERT INTO tbl_shipment_planning_info (order_id, shop_order_no, booking_to_date, vessel_cut_off_date,  forwarder_name,forwarder_apr_date,forwarder_apr_status, etd_origin_date, eta_dest_date, bl_rels_date, docsub_to_date, dhl_number, dhl_date,bank_name, payment_term, payment_mode, freight_term, shipment_mode, draft_inv_no, draft_inv_num, shipped_qty, balance_qty,l_c_no,last_shipment_dt, pln_exfactory_date, remarks, user_id, entry_date) VALUES ($order_id, '$shop_order_no', $booking_date_to, $vessel_cut_off_date, $forwarder_name, $forwarder_apr_date, $forwarder_apr_status, $etd_origin_date, $eta_dest_date, $bl_rels_date, $docsub_to_date, $dhl_number, $dhl_date, $bank_name, $payment_term, $payment_mode, $freight_term, $shipment_mode, $draft_inv_no, $draft_inv_num, $ship_qty, $balance_qty, $lc_no, $last_shipment_date, $ex_factory_date, $remarks, $user_id, $entry_date)"; 	
}
odbc_exec($this->conn_db, $sql);
		    }
		    /** Take a backup of previous information  **/

		    if(!odbc_error()){
		    	odbc_commit($this->conn_db);
		    	echo '<script>alert("Save Successfully Complete")</script>';
		    }else{
		    	odbc_rollback($this->conn_db);
		    	echo '<script>alert("Operation Fail")</script>';
		    }
	}

	
}

 

function shop_order_break_down(){
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading.. </div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHOP ORDER BREAK DOWN INFORMATION</h4>
				<div id="shop_order_break_down" style="display: none">
					<form id="shop_order_break_down_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="shop_order_break_down_submit" />
						<input type="hidden" id="invoice_no" name="invoice_no" value=""/>
						<table width="100%">
							<tr>
								<th>SHOP ORDER NO</th>
								<td><input type="text" id="shop_ord_no" name="shop_ord_no" class="form-control" /></td>
							</tr>
							<!--<tr>
								<th>INVOICE NO</th>
								<td><input type="text" id="invoice_no" name="invoice_no" class="form-control" /></td>
							</tr>-->
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#shop_order_break_down").dialog({
			height: "auto",
			width: "400px",
			modal: true,
			title: "SHOP ORDER BREAK DOWN INFORMATION",
			buttons:
			{
				"SUBMIT": function () {
					$("#shop_order_break_down_submit").submit();
				},
				"CLOSE": function(){
					$(this).dialog("close");
				}
			}
		});
	});
	</script>
	<?php
}



function shop_order_break_down_entry_form(){
	include "admin/connection.php";	
?>
<form id="shop_order_break_down_submit" method="POST" action="home_com.php">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="shop_order_break_down_save">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>SHOP ORDER BREAK DOWN INFORMATION ENTRY</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-4">
							<div class="widget">
								<div class="widget-title">
								</div>
								<div clas="padded" style="margin:10px;">
						<table width="100%" >
							<!--<tr>
								<th>Shop Order No</th><td><input type="text" id="shop_order_no" name="shop_order_no" class="form-control"></td>
							</tr>-->
							<tr>
								<th>Booking Date to Forwarder</th>
								<td>
									<input type="text" class="datepicker form-control" id="booking_date_to" name="booking_date_to">
								</td>
							</tr>
							<tr>
								<th>Vessel Cut-Off Date</th><td><input type="text" id="vessel_cut_off_date" name="vessel_cut_off_date" class="datepicker form-control"></td>
							</tr>
							<tr>
								<th>Forwarder Name</th><td><input type="text" class="form-control" id="forwarder_name" name="forwarder_name"></td>
							</tr>
							<tr>
								<th>Forwarder Approval Date</th><td><input type="text" class="datepicker form-control" id="forwarder_apr_date" name="forwarder_apr_date"></td>
							</tr>
							<tr>
								<th>Forwarder Approval Status</th>
								<td>
									<select name="forwarder_apr_status" id="forwarder_apr_status" class="form-control">
										<option value="Not Approved">Not Approved</option>		
										<option value="Approved">Approved</option>
									</select>
								</td>
							</tr>
							<tr>
								<th>Bank Name</th>
								<td>
									<select id="bank_name" name="bank_name" class="form-control">
										<option value=""></option>
										<option value="City Bank">City Bank</option>
										<option value="Bank Asia">Bank Asia</option>
										<option value="Eastern Bank">Eastern Bank</option>
									</select>
								</td>
							</tr>
							<tr>
								<th>Payment Term</th>
								<td>
									<select name="payment_term" id="payment_term" class="form-control">
										<option value="LC Not Received">LC Not Received</option>			
										<option value="LC Received">LC Received</option>		
										<option value="Contract-TT">Contract-TT</option>		
										<option value="Contract-CAD">Contract-CAD</option>		
									</select>
								</td>
							</tr>
							<tr>
								<th>Payment Mode</th>
								<td>
									<select name="payment_mode" id="payment_mode" class="form-control">
										<option value="Sight">Sight</option>			
										<option value="TT">TT</option>		
										<option value="30 days">30 days</option>	
										<option value="45 days">45 days</option>	
										<option value="60 days">60 days</option>	
										<option value="75 days">75 days</option>	
										<option value="90 days">90 days</option>	
									</select>
								</td>
							</tr>
							<tr>
								<th>Freight Term</th>
								<td>
									<select name="freight_term" id="freight_term" class="form-control">
										<option value="FOB">FOB</option>			
										<option value="CNF">CNF</option>		
										<option value="CIF">CIF</option>	
									</select>
								</td>
							</tr>
							<tr>
								<th>Shipment Mode</th>
								<td>
									<select name="shipment_mode" id="shipment_mode" class="form-control">
										<option value="AIR">AIR</option>			
										<option value="SEA">SEA</option>
										<option value="SEA-AIR">SEA-AIR</option>
										<option value="AIR-SEA">AIR-SEA</option>	
									</select>
								</td>
							</tr>
							<tr>
								<th>ETD Origin</th><td><input type="text" class="datepicker form-control" id="etd_origin_date" name="etd_origin_date"></td>
							</tr>
							<tr>
								<th>ETA Destination</th><td><input type="text" class="datepicker form-control" id="eta_dest_date" name="eta_dest_date"></td>
							</tr>
							<tr>
								<th>BL Released Date</th><td><input type="text" class="datepicker form-control" id="bl_rels_date" name="bl_rels_date"></td>
							</tr>
							<tr>
								<th>Docs Submitted to Bank/Client/ Forwarder</th><td><input type="text" class="datepicker form-control" id="docsub_to_date" name="docsub_to_date"></td>
							</tr>
							<tr>
								<th>DHL Number</th><td><input type="text" class="form-control" id="dhl_number" name="dhl_number"></td>
							</tr>
							<tr>
								<th>DHL Date</th><td><input type="text" class="datepicker form-control" id="dhl_date" name="dhl_date"></td>
							</tr>
							<tr>
								<th>L/C No</th><td><input type="text" class="form-control" id="lc_no" name="lc_no"></td>
							</tr>
							<tr>
								<th>Last Shipment Date</th><td><input type="text" class="datepicker form-control" id="last_shipment_date" name="last_shipment_date"></td>
							</tr>
							<tr>
								<th>Remarks</th><td><textarea name="remarks" id="remarks" class="form-control"></textarea></td>
							</tr>
							
						</table>
					</div>
							</div>
					</div>
<div class="col-md-8">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
$invoice_no = $_POST['invoice_no'];
$shop_ord_no = $_POST['shop_ord_no'];

$chk_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."' AND status = 0"),"shop_order_no");

$condition = "";
if ($shop_ord_no != ""){
	$condition .= " AND o.shop_order_no = '".$shop_ord_no."'";
}else{
	$condition .= " AND o.shop_order_no = '0'";
}
if ($invoice_no != ""){
	$condition .= " AND s.draft_inv_num = '".$invoice_no."'";
}
$qeury="SELECT o.order_id, o.shop_order_no, o.apex_sales_part, o.totalqty, s.shop_order_no shop_order, s.draft_inv_no, s.draft_inv_num, s.production_status
FROM tbl_order o LEFT OUTER JOIN tbl_shipment_planning_info s on o.order_id = s.order_id 
WHERE o.shop_order_no is not null $condition
ORDER BY o.shop_order_no ASC";
$r=odbc_exec($conn_db, $qeury);
$x=odbc_num_rows($r);

if($x>0){
?>
<table class="table table-condensed table-bordered table-datatable " id="ship_info_table">
	<tr>
		<th>SELECT</th>
		<th>SHOP ORDER NO</th>
		<th>APEX SALES PART</th>
		<th>ORDER QTY</th>
		<th>READY QTY</th>
		<th>SHIPPED QTY</th>
		<th>BALANCE QTY</th>
		<th>INVOICE NUMBER</th>
		<th>EX-FACTORY DATE</th>
	</tr>
	<?php
	if ($chk_shop_order_no == ""){
	while (odbc_fetch_row($r)) {
	$order_id = odbc_result($r, "order_id");
	$shop_ord_no = odbc_result($r, "shop_order_no");
	$q2="SELECT sum (SO.QUANTITY) LASTING FROM IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SO WHERE SO.ORDER_NO ='".$shop_ord_no."' AND SO.OPERATION_NO ='601'"; 
	$r2=odbc_exec($conn_ifs,$q2);
	$lasting_ready_qty=odbc_result($r2,1);
	$min_bal_qty = intval(odbc_result(odbc_exec($conn_db, "SELECT MIN(balance_qty) balance_qty FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."' AND status = 1"),"balance_qty"));
		echo '<tr>';
			echo '<td><input type="checkbox" name="order_id[]" value="'.odbc_result($r, "order_id").'"></td>';
			echo '<td>';
				if(odbc_result($r, "shop_order")!=""){
					echo '<input type="hidden" id="shop_order_no" name="shop_order_no_'.$order_id.'" value="'.$shop_ord_no.'"><span class="btn-link ship_info" id="'.$shop_ord_no.'">'.$shop_ord_no.'</span>';
				}else{
					echo '<span>'.$shop_ord_no.'</span>';
				}
			echo '</td>';
			echo '<td>'.odbc_result($r, "apex_sales_part").'</td>';
			echo '<td><input type="hidden" id="order_qty" name="order_qty_'.$order_id.'" value="'.odbc_result($r, "totalqty").'">'.odbc_result($r, "totalqty").'</td>';
			echo '<td><input type="hidden" id="ready_qty" name="ready_qty_'.$order_id.'" value="'.$lasting_ready_qty.'">'.$lasting_ready_qty.'</td>';
			echo '<td><input type="text" class="form-control input-mini" id="shipped_qty" name="shipped_qty_'.$order_id.'" value="'.odbc_result($r, "totalqty").'"></td>';
			echo '<td>'.$min_bal_qty.'</td>';
			echo '<td><input type="text" class="form-control input-mini" id="invoice_no" name="invoice_no_'.$order_id.'" value="'.odbc_result($r, "draft_inv_no").'"> - <input type="text" class="form-control input-mini" id="draft_inv_num" name="draft_inv_num_'.$order_id.'" value="'.odbc_result($r, "draft_inv_num").'"></td>';
			echo '<td><input type="text" class="datepicker form-control input-medium" id="br_ex_factory_date" name="br_ex_factory_date_'.$order_id.'"></td>';
		echo '</tr>';
	}
}else{ 
echo '<tr>';
echo '<td colspan="7">NO BALANCE QTY</td>';
echo '</tr>';
}
	?>
</table>
<?php
}else {
?>
<table class="table table-condensed table-bordered table-datatable " id="ship_info_table">
	<tr>
		<th>SELECT</th>
		<th>SHOP ORDER NO</th>
		<th>APEX SALES PART</th>
		<th>ORDER QTY</th>
		<th>READY QTY</th>
		<th>SHIPPED QTY</th>
		<th>BALANCE QTY</th>
		<th>INVOICE NUMBER</th>
		<th>EX-FACTORY DATE</th>
	</tr>
	<tr>
		<td colspan="9">NO RECORD FOUND.</td>
	</tr>
<?php	
}
?>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</form>
<?php
}


function shop_order_break_down_save(){
	include "admin/connection.php";	

	if ($_SESSION ['prevFormID'] == $_POST ["user_from_id"]) :
		echo '<script>alert("Form Already submited")</script>';
		return false;
	endif;
	$_SESSION ['prevFormID'] = $_POST ["user_from_id"];
	odbc_autocommit($conn_db, false);

	$user_id = $_SESSION["SESS_MEMBER_ID"];
	$entry_date = date("Y-m-d");
	$update_date = date("Y-m-d H:i:s");
	$update_user = $_SESSION ["SESS_MEMBER_ID"];
	$val = "";
	$status = 1;
	$br_booking_date_to = $_POST["booking_date_to"];
	$br_vessel_cut_off_date = $_POST["vessel_cut_off_date"];
	$br_forwarder_name = $_POST["forwarder_name"];
	$br_forwarder_apr_date = $_POST["forwarder_apr_date"];
	$br_forw_apr_status = $_POST["forwarder_apr_status"];
	
	
	$br_bank_name = $_POST["bank_name"];
	$br_payment_term = $_POST["payment_term"];
	$br_payment_mode = $_POST["payment_mode"];
	$br_freight_term = $_POST["freight_term"];
	$br_shipment_mode = $_POST["shipment_mode"];
	

	$br_etd_origin_date = $_POST["etd_origin_date"];
	$br_eta_dest_date = $_POST["eta_dest_date"];
	$br_bl_rels_date = $_POST["bl_rels_date"];
	$br_docsub_to_date = $_POST["docsub_to_date"];
	$br_dhl_number = $_POST["dhl_number"];
	$br_dhl_date = $_POST["dhl_date"];
	$br_lc_no = $_POST["lc_no"];
	$br_last_shipment_date = $_POST["last_shipment_date"];
	$br_remarks = $_POST["remarks"];

	if (isset($_POST["order_id"])) {
		$orderid = $_POST["order_id"];
		foreach ($orderid as $key => $value) {
			$order_id = $value;
			
			$shop_order_no = mb_strtoupper($_POST["shop_order_no_".$order_id]);
			$order_qty = intval($_POST["order_qty_".$order_id]);
			$booking_qty = $order_qty;
			$ready_qty = intval($_POST["ready_qty_".$order_id]);
			$shipped_qty = intval($_POST["shipped_qty_".$order_id]);
			$invoice_no = $_POST["invoice_no_".$order_id];
			$draft_inv_num = $_POST["draft_inv_num_".$order_id];
			$br_ex_factory_date = $_POST["br_ex_factory_date_".$order_id];
			$total_ship_qty = intval(odbc_result(odbc_exec($conn_db, "SELECT SUM(shipped_qty) shipped_qty FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_order_no."' AND status = 1"),"shipped_qty"));
			$total_shipped_qty = $total_ship_qty + $shipped_qty;
			if (empty($total_shipped_qty)) {
				$total_shipped_qty = $shipped_qty;
			}
			$balance_qty = (intval($order_qty) - intval($total_shipped_qty));
			if ($balance_qty <= 0){
				$status = 0;
			}
			
			$val.="($order_id,'$shop_order_no','$br_booking_date_to','$br_vessel_cut_off_date','$br_forwarder_name','$br_forwarder_apr_date','$br_forw_apr_status','$br_bank_name','$br_payment_term','$br_payment_mode','$br_freight_term','$br_shipment_mode','$br_etd_origin_date','$br_eta_dest_date','$br_bl_rels_date','$br_docsub_to_date','$br_dhl_number','$br_dhl_date','$br_lc_no','$br_last_shipment_date','$br_remarks','$invoice_no',$draft_inv_num,$booking_qty,$order_qty,$ready_qty,$shipped_qty,$balance_qty, '$br_ex_factory_date','$user_id','$entry_date',$status),";
		}
		$val = rtrim($val, ',');
		$query = "INSERT INTO tbl_shipment_pla_shopord_breakdwn ([order_id],[shop_order_no],[booking_to_date],[vessel_cut_off_date],[forwarder_name],[forwarder_apr_date],[forwarder_apr_status],[bank_name],[payment_term],[payment_mode],[freight_term],[shipment_mode],[etd_origin_date],[eta_dest_date],[bl_rels_date],[docsub_to_date],[dhl_number],[dhl_date],[l_c_no],[last_shipment_dt],[remarks],[invoice_no],[draft_inv_num],[booking_qty],[order_qty],[ready_qty],[shipped_qty],[balance_qty],[br_ex_factory_date],[user_id],[entry_date],[status]) VALUES $val";
		odbc_exec($conn_db, $query);
		
		odbc_exec($conn_db, "INSERT INTO tbl_shipment_pla_shopord_breakdwn_his ([order_id],[shop_order_no],[booking_to_date],[vessel_cut_off_date],[forwarder_name],[forwarder_apr_date],[forwarder_apr_status],[bank_name],[payment_term],[payment_mode],[freight_term],[shipment_mode],[etd_origin_date],[eta_dest_date],[bl_rels_date],[docsub_to_date],[dhl_number],[dhl_date],[l_c_no],[last_shipment_dt],[remarks],[invoice_no],[draft_inv_num],[booking_qty],[order_qty],[ready_qty],[shipped_qty],[balance_qty],[br_ex_factory_date],[user_id],[entry_date],[status]) VALUES $val");
		
		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Save Successfully Complete")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail")</script>';
		}
		
	} else {
		echo '<script>alert("Sorry!, You Did Not Select Any Shop Order.")</script>';
    } 
shop_order_break_down();
}




/**
Add by Abid
Date: 18 07 2018
**/

function po_remain_qty_search(){

$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>PO REMAINING QUANTITY SEARCH FOR UPDATE</h4>
			</div>
				<div class="row-fluid">
					<div class="col-md-offset-4 col-md-4">
						<div class="panel panel-default">
							<form  method="POST" action="home_com.php">
									<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
									<input type="hidden" name="sql" id="sql" value="po_remain_qty_search_submit">
								
							<div class="panel-heading">
								PO REMAINING QUANTITY SEARCH FOR UPDATE
							</div>
							<div class="panel-body">
									<table width="100%">
										<tr>
											<th>PO No</th>
											<td><input type="text" id="PO_NO" name="PO_NO" class="form-control"></td>
										</tr>
										<tr>
											<th>SUPPLIER ID</th>
											<td><input type="text" id="Supplier_ID" name="Supplier_ID" class="form-control"></td>
										</tr>
										<tr>
											<th>SUPPLIER NAME</th>
											<td><input type="text" id="Supplier_Name" name="Supplier_Name" class="form-control"></td>
										</tr>
										<tr>
											<th>PART NO</th>
											<td><input type="text" id="Part_NO" name="Part_NO" class="form-control"></td>
										</tr>
										<tr>
											<th>PO CREATED DATE</th>
											<td><input type="text" id="FromDate" name="FromDate" placeholder="From Date" required="required" class="form-control datepicker"></td>
										</tr>
										<tr><th></th>
											<td><input type="text" id="ToDate" name="ToDate" placeholder="To Date" required="required" class="form-control datepicker"></td>
										</tr>
									</table>
								

							</div>
							<div class="panel-footer">
								<button class="btn btn-primary" type="submit" id="search">Search</button>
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


function po_remain_qty_search_submit(){

	?>


	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>PO REMAINING QUANTITY SEARCH RESULT FOR UPDATE</h4>
			</div>

			<form  method="POST" action="home_com.php">
									<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
									<input type="hidden" name="sql" id="sql" value="po_remain_qty_date_submit">
								

				<div class="row-fluid">
					<div class="col-md-12 table-responsive">
						<div class="panel panel-default">
							<div class="panel-heading">
								<a class="btn" href="home_com.php?m=po_remain_qty_search"><i class="fa fa-search"> Back to Search </i></a>
								<button type="submit" class="btn pull-right"><i class="fa fa-save"> Save </i></button>
							</div>
							<div class="panel-body" >
								<div style="overflow-x:auto;">


	<?php

include("admin/connection.php");

$PO_NO=$_POST["PO_NO"];
$Supplier_ID=$_POST["Supplier_ID"];
$Supplier_Name=$_POST["Supplier_Name"];
$Part_NO=$_POST["Part_NO"];
$FromDate=$_POST["FromDate"];
$ToDate=$_POST["ToDate"];

//"CF$_REV_SUPPLIER_DLV_DATE" Rev_Delivery_Date

$sql="
	select * from 
(
Select   ifsapp.Supplier_API.Get_Vendor_name(po.VENDOR_NO)Supplier_Name,PO.ORDER_NO Order_No,pol.LINE_NO,pol.RELEASE_NO,POL.PART_NO PartNo, pol.DESCRIPTION  Part_Description, trunc(poh.DATE_ENTERED) PO_Date,";
$sql.='"CF$_SUP_DEL_DATE" Delivery_Date_per_PI , sysdate() as Rev_Delivery_Date, pol.BUY_UNIT_MEAS Purch_UoM,pol.BUY_QTY_DUE PO_Quantity,
 pol.BUY_QTY_DUE -  ( ( ifsapp.Purchase_Order_Line_API.Get_Qty_Arrived(pola.ORDER_NO, pola.LINE_NO, pola.RELEASE_NO)) + (
nvl(ifsapp.PURINV_SHIPMENTS_API.Get_Shipment_Qty(pol.ORDER_NO,pol.LINE_NO,pol.RELEASE_NO),0))  ) Remaining_Qty, plp.CF$_ETA_FACT_DATE ETA_FACT_DATE,
 plp."CF$_QTY_BY_AIR" QTY_BY_AIR, plp."CF$_REV_SHP_MODE" REV_SHP_MODE,
 PO.STATE State,
 po.SHIP_VIA_CODE Ship_Mode,';
 $sql.="
(Select USERID from ifsapp.PURCHASE_ORDER_HIST poh where POH.ORDER_NO= POL.ORDER_NO and POH.HIST_STATE='Planned' ) USERID
, ifsapp.SUPPLIER_INFO_API.Get_Country_Code(PO.VENDOR_NO) Country_Code
from ifsapp.PURCHASE_ORDER PO, ifsapp.PURCHASE_ORDER_LINE_PART pol, ifsapp.PURCHASE_ORDER_LINE_ALL pola, ifsapp.PURCH_ADDITIONAL_INFO_cfv pai, ifsapp.PURCHASE_ORDER_HIST poh, ifsapp.PURCHASE_ORDER_LINE_PART_cfv plp
where PO.State in ('Planned','Arrived','Confirmed','Received','Released','Closed')
and  POl.STATE   in ('Confirmed','Closed','Released','Received','Arrived')
and  POl.STATE not in ('Cancelled')
and PO.contract like 'UNIT1'
and PO.CONTRACT=POL.CONTRACT 
and PO.ORDER_NO=POL.ORDER_NO
and PO.VENDOR_NO= POL.VENDOR_NO
and POLA.CONTRACT=POL.CONTRACT
and POLA.VENDOR_NO= POL.VENDOR_NO
and POLA.ORDER_NO= POL.ORDER_NO
and POLA.PART_NO= POL.PART_NO
and pol.RELEASE_NO= pola.RELEASE_NO 
and pol.LINE_NO = pola.LINE_NO
and po.order_no= pai.order_no
and po.order_no=POH.ORDER_NO
and poh.HIST_STATE='Planned'
and POL.ORDER_NO=PLP.ORDER_NO and pol.LINE_NO=PLP.LINE_NO and POL.RELEASE_NO=PLP.RELEASE_NO and POL.CONTRACT=PLP.CONTRACT
and po.WANTED_RECEIPT_DATE  between to_Date('$FromDate','YYYY-MM-DD') and to_date('$ToDate','YYYY-MM-DD')
and po.CURRENCY_CODE not in ('BDT')
and PO.ORDER_NO like nvl('$PO_NO','%') and ifsapp.Supplier_API.Get_Vendor_name(po.VENDOR_NO)   like nvl('$Supplier_Name','%') 
and po.VENDOR_NO like nvl('$Supplier_ID','%')  and POL.PART_NO   like nvl('$Part_NO','%') 
) A where A.REMAINING_QTY>0 AND ((A.PARTNO like '01%' or A.PARTNO like '02%') or (A.PARTNO like '03%' or A.PARTNO like '06%'))";

$r=odbc_exec($conn_ifs, $sql);

$table='<table class="table-bordered" id="datatable-4">
		<thead>
			<th></th>
			<th>PO NO</th>
			<th>LINE NO</th>
			<th>SUPPLIER_NAME</th>
			<th>PARTNO</th>
			<th>DELIVERY DATE PER PI</th>
			<th>REV DELIVERY DATE</th>
			<th>UOM</th>
			<th>PO QTY</th>
			<th>REMAINING QTY</th>
			<th>SHIP MODE</th>
			<th>REV SHP MODE</th>
			<th>ETD</th>
			<th>ETA</th>
			<th>Tentative Delivery at Factory</th>
		</thead>
		<tbody>';

while (odbc_fetch_row($r)) {
$SUPPLIER_NAME=odbc_result($r,'SUPPLIER_NAME');
$ORDER_NO=odbc_result($r,'ORDER_NO');
$LINE_NO=odbc_result($r,'LINE_NO');
$RELEASE_NO=odbc_result($r,'RELEASE_NO');
$PARTNO=odbc_result($r,'PARTNO');
$PART_DESCRIPTION=odbc_result($r,'PART_DESCRIPTION');
$PO_DATE=date("Y-m-d",strtotime(odbc_result($r,'PO_DATE')));
$DELIVERY_DATE_PER_PI=date("Y-m-d",strtotime(odbc_result($r,'DELIVERY_DATE_PER_PI')));
$REV_DELIVERY_DATE=date("Y-m-d",strtotime(odbc_result($r,'REV_DELIVERY_DATE')));
$PURCH_UOM=odbc_result($r,'PURCH_UOM');
$PO_QUANTITY=odbc_result($r,'PO_QUANTITY');
$REMAINING_QTY=odbc_result($r,'REMAINING_QTY');
$ETA_FACT_DATE=date("Y-m-d",strtotime(odbc_result($r,'ETA_FACT_DATE')));
$QTY_BY_AIR=odbc_result($r,'QTY_BY_AIR');
$REV_SHP_MODE=odbc_result($r,'REV_SHP_MODE');
$STATE=odbc_result($r,'STATE');
$SHIP_MODE=odbc_result($r,'SHIP_MODE');
$USERID=odbc_result($r,'USERID');

$Country_Code=odbc_result($r, "Country_Code");


$PO_DATE=date("Y-m-d",strtotime($PO_DATE));
if($PO_DATE=="1970-01-01" || $PO_DATE=="1900-01-01"){
	$PO_DATE="";
}

$DELIVERY_DATE_PER_PI=date("Y-m-d",strtotime($DELIVERY_DATE_PER_PI));
if($DELIVERY_DATE_PER_PI=="1970-01-01" || $DELIVERY_DATE_PER_PI=="1900-01-01"){
	$DELIVERY_DATE_PER_PI="";
}

$REV_DELIVERY_DATE=date("Y-m-d",strtotime($REV_DELIVERY_DATE));
if($REV_DELIVERY_DATE=="1970-01-01" || $REV_DELIVERY_DATE=="1900-01-01"){
	$REV_DELIVERY_DATE="";
}


$ETA_FACT_DATE=date("Y-m-d",strtotime($ETA_FACT_DATE));
if($ETA_FACT_DATE=="1970-01-01" || $ETA_FACT_DATE=="1900-01-01"){
	$ETA_FACT_DATE="";
}


$ETD=ReturnFieldValue("tbl_comm_po_remain_qty_date","ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'","ETD");
$ETD=date("Y-m-d",strtotime($ETD));
if($ETD=="1970-01-01" || $ETD=="1900-01-01"){
	$ETD="";
}
$ETA=ReturnFieldValue("tbl_comm_po_remain_qty_date","ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'","ETA");

$ETA=date("Y-m-d",strtotime($ETA));
if($ETA=="1970-01-01" || $ETA=="1900-01-01"){
	$ETA="";
}


$TDF=ReturnFieldValue("tbl_comm_po_remain_qty_date","ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'","TDF");
$TDF=date("Y-m-d",strtotime($TDF));
if($TDF=="1970-01-01" || $TDF=="1900-01-01"){
	$TDF="";
}

$table.='<tr>'.
		'<td><input type="checkbox" name="checkeditem[]"  value="'.$ORDER_NO.'#'.$LINE_NO.'#'.$RELEASE_NO.'" class="olr_chk" ></td>'.
		'<input type="hidden" name="ORDER_NO[]" value="'.$ORDER_NO.'" disabled class="field">'.
		'<input type="hidden" name="LINE_NO[]" value="'.$LINE_NO.'"  disabled class="field">'.
		'<input type="hidden" name="RELEASE_NO[]" value="'.$RELEASE_NO.'"  disabled class="field">'.
		'<input type="hidden" name="Country_Code[]" value="'.$Country_Code.'"  disabled class="field Country_Code">'.
		'<td>'.$ORDER_NO.'</td>'.
		'<td>'.$LINE_NO.'</td>'.
		'<td>'.$SUPPLIER_NAME.' ['.$Country_Code.']</td>'.
		'<td>'.$PARTNO.'</td>'.
		'<td class="DELIVERY_DATE_PER_PI">'.$DELIVERY_DATE_PER_PI.'</td>'.
		'<td class="REV_DELIVERY_DATE">'.$REV_DELIVERY_DATE.'</td>'.
		'<td>'.$PURCH_UOM.'</td>'.
		'<td>'.$PO_QUANTITY.'</td>'.
		'<td>'.$REMAINING_QTY.'</td>'.
		'<td class="SHIP_MODE">'.$SHIP_MODE.'</td>'.
		'<td class="REV_SHP_MODE">'.$REV_SHP_MODE.'</td>'.
		'<td><input type="text" name="ETD[]" value="'.$ETD.'" disabled class="field datepicker input-small ETD"></td>'.
		'<td><input type="text" name="ETA[]" value="'.$ETA.'" disabled class="field datepicker input-small ETA"></td>'.
		'<td><input type="text" name="TDF[]" value="'.$TDF.'" disabled class="field datepicker input-small TDF"></td>'.
		
		'</tr>';

}

$table.='</tbody></table>';


echo $table;

?>

							</div>
						</div>
						</div>
	</div>
</div>
</div>
</form>

<?php
}

?>

<script >
	$("document").ready(function(){

		$("body").on("click",".olr_chk",function(){
			
			if($(this).is(":checked")){
				$(this).closest("tr").find(".field").removeAttr('disabled');
				$(this).closest("tr").addClass("alert alert-success");
			}else{
				$(this).closest("tr").find(".field").attr('disabled','disabled');
				$(this).closest("tr").removeClass("alert alert-success");
			}
			
		})

		$(".TDF").each(function(){
			var row=$(this).closest("tr");
			var ETA=row.find(".ETA").val();
			var SHIP_MODE=row.find(".SHIP_MODE").html();
			var REV_SHP_MODE=row.find(".REV_SHP_MODE").html();
			var DELIVERY_DATE=row.find(".DELIVERY_DATE_PER_PI").html();
			var REV_DELIVERY_DATE=row.find(".REV_DELIVERY_DATE").html();
			var Country_Code=row.find(".Country_Code").val();

			var result= tdf_calculate(ETA,SHIP_MODE,REV_SHP_MODE,DELIVERY_DATE,REV_DELIVERY_DATE,Country_Code);
			$(this).val(result);
		})

		$("body").on("chage",".ETA",function(){
			var row=$(this).closest("tr");
			var ETA=row.find(".ETA").val();
			var SHIP_MODE=row.find(".SHIP_MODE").html();
			var REV_SHP_MODE=row.find(".REV_SHP_MODE").html();
			var DELIVERY_DATE=row.find(".DELIVERY_DATE_PER_PI").html();
			var REV_DELIVERY_DATE=row.find(".REV_DELIVERY_DATE").html();
			var Country_Code=row.find(".Country_Code").val();

			var result= tdf_calculate(ETA,SHIP_MODE,REV_SHP_MODE,DELIVERY_DATE,REV_DELIVERY_DATE,Country_Code);
			row.find(".TDF").val(result);
			
		})

	
		

	});

		function tdf_calculate(ETA,SHIP_MODE,REV_SHP_MODE,DELIVERY_DATE,REV_DELIVERY_DATE,Country_Code){

			var tdf= new Date();

			if(DELIVERY_DATE.trim()=="" && REV_DELIVERY_DATE.trim()==""){
				return "";
			}else{

			

			if(REV_DELIVERY_DATE!=""){
				DELIVERY_DATE=REV_DELIVERY_DATE;
			}

			var dDate = new Date(DELIVERY_DATE);

			var eDate = new Date();
			if(ETA!="")
			 eDate=toDate(ETA);

			
			if(REV_SHP_MODE!=""){
				SHIP_MODE=REV_SHP_MODE;
			}

		
			if(SHIP_MODE=="AIR"){

				if(Country_Code=="IN" || Country_Code=="PK" || Country_Code=="GB" || Country_Code=="IT" || Country_Code=="RU" || Country_Code=="CN" || Country_Code=="TW" || Country_Code=="EG"){

					if(ETA==""){
						tdf= new Date(dDate);
							tdf.setDate(dDate.getDate() + 10);
						}else{
							tdf= new Date(eDate);
							tdf.setDate(eDate.getDate() + 4);
						}
				}
			} else 	if(SHIP_MODE=="SEA"){

				if((Country_Code=="IN" || Country_Code=="CN")||(Country_Code=="TW" )){

					if(ETA==""){
						 tdf= new Date(dDate);
							tdf.setDate(dDate.getDate() + 30);
						}else{
							tdf= new Date(eDate);
							tdf.setDate(eDate.getDate() + 11);
						}
						console.log(Country_Code+" "+SHIP_MODE+" D date "+dDate+" tdf"+tdf);

				}else if(Country_Code=="GB" || Country_Code=="IT" || Country_Code=="RU" ){
					if(ETA==""){
							tdf= new Date(dDate);
							tdf.setDate(dDate.getDate() + 60);
						}else{
							tdf= new Date(eDate);
							tdf.setDate(eDate.getDate() + 11);
						}
				}else if(Country_Code=="PK" || Country_Code=="EG" ){
					if(ETA==""){
						tdf= new Date(dDate);
						tdf.setDate(dDate.getDate() + 35);
						}else{
							tdf= new Date(eDate);
							tdf.setDate(eDate.getDate() + 11);
						}
				}

			} else  if(SHIP_MODE=="RD"){
				if(Country_Code=="IN"){
					if(ETA==""){
							tdf= new Date(dDate);
							tdf.setDate(dDate.getDate() + 30);
						}else{
							tdf= new Date(eDate);
							tdf.setDate(eDate.getDate() + 2);
						}
				}
			} // end ship mode 
				
				return date_formater(tdf);					
			}


						


	} // End function TDF date Calculation

	

	function toDate(dateStr) {
	  const [year, month, day] = dateStr.split("-");
	  return new Date(year, month-1, day);
	}

	function date_formater(tdf){
				var day="";
		 		var dd = tdf.getDate();
		 		if(dd<10){
			    	day="0"+dd;
			    }else{
			    	day=dd;
			    }

		 		var month="";
			    var mm = tdf.getMonth() + 1;
			    if(mm<10){
			    	month="0"+mm;
			    }else{
			    	month=mm;
			    }
			    var y = tdf.getFullYear();
			    var FDATE = y + '-' + month + '-' + day;
			    return FDATE;
	}

</script>

<?php



function po_remain_qty_date_submit(){

include "admin/connection.php";

  $user_id = $_SESSION ['SESS_MEMBER_ID'];
    
    if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
        echo '<script type="text/javascript">alert("Form Already Submitted.")</script>';
        return false;
    
    endif;

    $_SESSION ['prevFormID'] = $_POST ['user_from_id'];
    odbc_autocommit($conn_db,false);

    $entry_date=date("Y-m-d");

	
if(isset($_POST["checkeditem"])){

	$chk=$_POST["checkeditem"];

	foreach($chk as $k=>$v){
		$ORDER_NO=$_POST["ORDER_NO"][$k];
		$LINE_NO=$_POST["LINE_NO"][$k];
		$RELEASE_NO=$_POST["RELEASE_NO"][$k];

		$ETD=$_POST["ETD"][$k];
		$ETA=$_POST["ETA"][$k];
		$TDF=$_POST["TDF"][$k];

		// Take a backup in history
		$sql_h="INSERT INTO tbl_comm_po_remain_qty_date_history SELECT * FROM tbl_comm_po_remain_qty_date WHERE ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'";
		odbc_exec($conn_db, $sql_h);
		// Delete previous data
		$sql_d="DELETE FROM tbl_comm_po_remain_qty_date WHERE ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'";
		odbc_exec($conn_db, $sql_d);

		$sql="INSERT INTO tbl_comm_po_remain_qty_date(ORDER_NO, LINE_NO, RELEASE_NO, ETD, ETA, TDF, USER_ID, ENTRY_DATE)
			  VALUES ('$ORDER_NO','$LINE_NO','$RELEASE_NO','$ETD','$ETA','$TDF','$user_id','$entry_date')";

		odbc_exec($conn_db, $sql);

	} // end foreach
} // end if

      
        if(!odbc_error()){
            odbc_commit($conn_db);

            echo '<script type="text/javascript">alert("Successfully Save.")</script>';

        }else{
            odbc_rollback($conn_db);
			echo '<script type="text/javascript">alert("Operation Fail.")</script>';
        }

        odbc_close($conn_db);

}



// PO Reamining Quantity Report


function po_remain_qty_report_search(){

$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4></h4>
			</div>
				<div class="row-fluid">
					<div class="col-md-offset-4 col-md-4">
						<div class="panel panel-default">
							<form  method="POST" action="home_com.php">
									<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
									<input type="hidden" name="sql" id="sql" value="po_remain_qty_report_search_submit">
								
							<div class="panel-heading">
								SEARCH PARAMETER FOR REPORT
							</div>
							<div class="panel-body">
									<table width="100%">
										<tr>
											<th>PO No</th>
											<td><input type="text" id="PO_NO" name="PO_NO" class="form-control"></td>
										</tr>
										<tr>
											<th>SUPPLIER ID</th>
											<td><input type="text" id="Supplier_ID" name="Supplier_ID" class="form-control"></td>
										</tr>
										<tr>
											<th>SUPPLIER NAME</th>
											<td><input type="text" id="Supplier_Name" name="Supplier_Name" class="form-control"></td>
										</tr>
										<tr>
											<th>PART NO</th>
											<td><input type="text" id="Part_NO" name="Part_NO" class="form-control"></td>
										</tr>
										<tr>
											<th>PO CREATED DATE</th>
											<td><input type="text" id="FromDate" name="FromDate" placeholder="From Date" required="required" class="form-control datepicker"></td>
										</tr>
										<tr><th></th>
											<td><input type="text" id="ToDate" name="ToDate" placeholder="To Date" required="required" class="form-control datepicker"></td>
										</tr>
									</table>
								

							</div>
							<div class="panel-footer">
								<button class="btn btn-primary" type="submit" id="search">Search</button>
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


function po_remain_qty_report_search_submit(){

	?>


	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>PO REMAINING QUANTITY SEARCH</h4>
			</div>

			
				<div class="row-fluid">
					<div class="col-md-12 table-responsive">
						<div class="panel panel-default">
							<div class="panel-heading">
								<a class="btn" href="home_com.php?m=po_remain_qty_report_search"><i class="fa fa-search"> Back to Search </i></a>
							</div>
							<div class="panel-body">
								<div class="table-responsive" style="overflow-x:auto;">


	<?php

include("admin/connection.php");

$PO_NO=$_POST["PO_NO"];
$Supplier_ID=$_POST["Supplier_ID"];
$Supplier_Name=$_POST["Supplier_Name"];
$Part_NO=$_POST["Part_NO"];
$FromDate=$_POST["FromDate"];
$ToDate=$_POST["ToDate"];


$sql="
	select * from 
(
Select   ifsapp.Supplier_API.Get_Vendor_name(po.VENDOR_NO)Supplier_Name,PO.ORDER_NO Order_No,pol.LINE_NO,pol.RELEASE_NO,POL.PART_NO PartNo, pol.DESCRIPTION  Part_Description, trunc(poh.DATE_ENTERED) PO_Date,";
$sql.='"CF$_SUP_DEL_DATE" Delivery_Date_per_PI , "CF$_REV_SUPPLIER_DLV_DATE" Rev_Delivery_Date, pol.BUY_UNIT_MEAS Purch_UoM,pol.BUY_QTY_DUE PO_Quantity,
 pol.BUY_QTY_DUE -  ( ( ifsapp.Purchase_Order_Line_API.Get_Qty_Arrived(pola.ORDER_NO, pola.LINE_NO, pola.RELEASE_NO)) + (
nvl(ifsapp.PURINV_SHIPMENTS_API.Get_Shipment_Qty(pol.ORDER_NO,pol.LINE_NO,pol.RELEASE_NO),0))  ) Remaining_Qty, plp.CF$_ETA_FACT_DATE ETA_FACT_DATE,
 plp."CF$_QTY_BY_AIR" QTY_BY_AIR, plp."CF$_REV_SHP_MODE" REV_SHP_MODE,
 PO.STATE State,
 po.SHIP_VIA_CODE Ship_Mode,';
 $sql.="
(Select USERID from ifsapp.PURCHASE_ORDER_HIST poh where POH.ORDER_NO= POL.ORDER_NO and POH.HIST_STATE='Planned' ) USERID
, ifsapp.SUPPLIER_INFO_API.Get_Country_Code(PO.VENDOR_NO) Country_Code
from ifsapp.PURCHASE_ORDER PO, ifsapp.PURCHASE_ORDER_LINE_PART pol, ifsapp.PURCHASE_ORDER_LINE_ALL pola, ifsapp.PURCH_ADDITIONAL_INFO_cfv pai, ifsapp.PURCHASE_ORDER_HIST poh, ifsapp.PURCHASE_ORDER_LINE_PART_cfv plp
where PO.State in ('Planned','Arrived','Confirmed','Received','Released','Closed')
and  POl.STATE   in ('Confirmed','Closed','Released','Received','Arrived')
and  POl.STATE not in ('Cancelled')
and PO.contract like 'UNIT1'
and PO.CONTRACT=POL.CONTRACT 
and PO.ORDER_NO=POL.ORDER_NO
and PO.VENDOR_NO= POL.VENDOR_NO
and POLA.CONTRACT=POL.CONTRACT
and POLA.VENDOR_NO= POL.VENDOR_NO
and POLA.ORDER_NO= POL.ORDER_NO
and POLA.PART_NO= POL.PART_NO
and pol.RELEASE_NO= pola.RELEASE_NO 
and pol.LINE_NO = pola.LINE_NO
and po.order_no= pai.order_no
and po.order_no=POH.ORDER_NO
and poh.HIST_STATE='Planned'
and POL.ORDER_NO=PLP.ORDER_NO and pol.LINE_NO=PLP.LINE_NO and POL.RELEASE_NO=PLP.RELEASE_NO and POL.CONTRACT=PLP.CONTRACT
and po.WANTED_RECEIPT_DATE  between to_Date('$FromDate','YYYY-MM-DD') and to_date('$ToDate','YYYY-MM-DD')
and po.CURRENCY_CODE not in ('BDT')
and PO.ORDER_NO like nvl('$PO_NO','%') and ifsapp.Supplier_API.Get_Vendor_name(po.VENDOR_NO)   like nvl('$Supplier_Name','%') 
and po.VENDOR_NO like nvl('$Supplier_ID','%')  and POL.PART_NO   like nvl('$Part_NO','%') 
) A where A.REMAINING_QTY>0 AND ((A.PARTNO like '01%' or A.PARTNO like '02%') or (A.PARTNO like '03%' or A.PARTNO like '06%'))";

$r=odbc_exec($conn_ifs, $sql);

$table='<table class="table table-bordered table-condensed table-datatable" id="datatable-3">
		<thead>
			<th>ORDER_NO</th>
			<th>LINE_NO</th>
			<th>RELEASE_NO</th>
			<th>SUPPLIER_NAME</th>
			<th>CUNTRY CODE</th>
			<th>PARTNO</th>
			<th>PART DESCRIPTION</th>
			<th>PO DATE</th>
			<th>DELIVERY DATE PER PI</th>
			<th>REV DELIVERY DATE</th>
			<th>UOM</th>
			<th>PO QTY</th>
			<th>REMAINING QTY</th>
			<th>ETA FACT DATE</th>
			<th>AIR QTY</th>
			<th>STATE</th>
			<th>SHIP MODE</th>
			<th>REV SHP MODE</th>
			<th>ETD</th>
			<th>ETA</th>
			<th>Tentative Delivery at Factory</th>
		</thead>
		<tbody>';

while (odbc_fetch_row($r)) {
$SUPPLIER_NAME=odbc_result($r,'SUPPLIER_NAME');
$ORDER_NO=odbc_result($r,'ORDER_NO');
$LINE_NO=odbc_result($r,'LINE_NO');
$RELEASE_NO=odbc_result($r,'RELEASE_NO');
$PARTNO=odbc_result($r,'PARTNO');
$PART_DESCRIPTION=odbc_result($r,'PART_DESCRIPTION');
$PO_DATE=date("Y-m-d",strtotime(odbc_result($r,'PO_DATE')));
$DELIVERY_DATE_PER_PI=date("Y-m-d",strtotime(odbc_result($r,'DELIVERY_DATE_PER_PI')));
$REV_DELIVERY_DATE=date("Y-m-d",strtotime(odbc_result($r,'REV_DELIVERY_DATE')));
$PURCH_UOM=odbc_result($r,'PURCH_UOM');
$PO_QUANTITY=odbc_result($r,'PO_QUANTITY');
$REMAINING_QTY=odbc_result($r,'REMAINING_QTY');
$ETA_FACT_DATE=date("Y-m-d",strtotime(odbc_result($r,'ETA_FACT_DATE')));
$QTY_BY_AIR=odbc_result($r,'QTY_BY_AIR');
$REV_SHP_MODE=odbc_result($r,'REV_SHP_MODE');
$STATE=odbc_result($r,'STATE');
$SHIP_MODE=odbc_result($r,'SHIP_MODE');
$USERID=odbc_result($r,'USERID');
$Country_Code=odbc_result($r, 'Country_Code');



$PO_DATE=date("Y-m-d",strtotime($PO_DATE));
if($PO_DATE=="1970-01-01" || $PO_DATE=="1900-01-01"){
	$PO_DATE="";
}

$DELIVERY_DATE_PER_PI=date("Y-m-d",strtotime($DELIVERY_DATE_PER_PI));
if($DELIVERY_DATE_PER_PI=="1970-01-01" || $DELIVERY_DATE_PER_PI=="1900-01-01"){
	$DELIVERY_DATE_PER_PI="";
}

$REV_DELIVERY_DATE=date("Y-m-d",strtotime($REV_DELIVERY_DATE));
if($REV_DELIVERY_DATE=="1970-01-01" || $REV_DELIVERY_DATE=="1900-01-01"){
	$REV_DELIVERY_DATE="";
}


$ETA_FACT_DATE=date("Y-m-d",strtotime($ETA_FACT_DATE));
if($ETA_FACT_DATE=="1970-01-01" || $ETA_FACT_DATE=="1900-01-01"){
	$ETA_FACT_DATE="";
}


$ETD=ReturnFieldValue("tbl_comm_po_remain_qty_date","ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'","ETD");
$ETD=date("Y-m-d",strtotime($ETD));
if($ETD=="1970-01-01" || $ETD=="1900-01-01"){
	$ETD="";
}
$ETA=ReturnFieldValue("tbl_comm_po_remain_qty_date","ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'","ETA");

$ETA=date("Y-m-d",strtotime($ETA));
if($ETA=="1970-01-01" || $ETA=="1900-01-01"){
	$ETA="";
}


$TDF=ReturnFieldValue("tbl_comm_po_remain_qty_date","ORDER_NO='$ORDER_NO' AND LINE_NO='$LINE_NO' AND RELEASE_NO='$RELEASE_NO'","TDF");
$TDF=date("Y-m-d",strtotime($TDF));
if($TDF=="1970-01-01" || $TDF=="1900-01-01"){
	$TDF="";
}


$table.='<tr>'.
		'<td>'.$ORDER_NO.'</td>'.
		'<td>'.$LINE_NO.'</td>'.
		'<td>'.$RELEASE_NO.'</td>'.
		'<td>'.$SUPPLIER_NAME.'</td>'.
		'<td class="Country_Code">'.$Country_Code.'</td>'.
		'<td>'.$PARTNO.'</td>'.
		'<td>'.$PART_DESCRIPTION.'</td>'.
		'<td>'.$PO_DATE.'</td>'.
		'<td class="DELIVERY_DATE_PER_PI">'.$DELIVERY_DATE_PER_PI.'</td>'.
		'<td class="REV_DELIVERY_DATE">'.$REV_DELIVERY_DATE.'</td>'.
		'<td>'.$PURCH_UOM.'</td>'.
		'<td>'.$PO_QUANTITY.'</td>'.
		'<td>'.$REMAINING_QTY.'</td>'.
		'<td>'.$ETA_FACT_DATE.'</td>'.
		'<td>'.$QTY_BY_AIR.'</td>'.
		'<td>'.$STATE.'</td>'.
		'<td class="SHIP_MODE">'.$SHIP_MODE.'</td>'.
		'<td class="REV_SHP_MODE">'.$REV_SHP_MODE.'</td>'.
		'<td>'.$ETD.'</td>'.
		'<td class="ETA">'.$ETA.'</td>'.
		'<td class="TDF">'.$TDF.'</td>'.
		
		'</tr>';

}

$table.='</tbody></table>';


echo $table;

?>

							</div>
						</div>
	</div>
</div>
</div>
</div>

<script>


	$(".TDF").each(function(){
			var row=$(this).closest("tr");
			var ETA=row.find(".ETA").html();
			var SHIP_MODE=row.find(".SHIP_MODE").html();
			var REV_SHP_MODE=row.find(".REV_SHP_MODE").html();
			var DELIVERY_DATE=row.find(".DELIVERY_DATE_PER_PI").html();
			var REV_DELIVERY_DATE=row.find(".REV_DELIVERY_DATE").html();
			var Country_Code=row.find(".Country_Code").html();


			var result= tdf_calculate(ETA,SHIP_MODE,REV_SHP_MODE,DELIVERY_DATE,REV_DELIVERY_DATE,Country_Code);
			$(this).html(result);
		});

</script>


<?php
}



/*
* Created By Mojjammal
* Date 18-09-2018
* Shop order Insert from invoice
*/
function invoice_create_form(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>DRAFT INVOICE INFORMATION</h4>
				<div id="invoice_create_form" >
					<form id="invoice_create_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="invoice_create_form_submit">
						<table width="100%">
							<tr>
								<th>CUSTOMER</th>
								<td>
									<select id="cust_code" name="cust_code" class="form-control">
										<?php 
										$r=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");

										while (odbc_fetch_row($r)) {
										echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										} 
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="1">CD DATE</th>
								<td> FROM <input type="text" id="from_date" name="from_date" class="datepicker form-control input-small"> TO </td>
								<td><input type="text" id="to_date" name="to_date" class="datepicker form-control input-small"></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
		$("document").ready(function(){
			$("#invoice_create_form").dialog({
				height: "auto",
				width: "400px",
				modal: true,
				title: "DRAFT INVOICE CREATE FORM",
				buttons:
				{
					"SUBMIT": function () {
						$("#invoice_create_form_submit").submit();
					},
					"CLOSE": function(){
						$(this).dialog("close");
					}
				}
			});
		});
	</script>
<?php
}

function invoice_create_form_submit_form(){
	include "admin/connection.php";

	$from_date=$_POST['from_date'];
	$to_date= $_POST['to_date'];
	$cust_code=$_POST['cust_code'];

	$cust_cond = "";
	$condition = "";

	if ($cust_code != ""){
		$condition .= " AND o.cust_code = '$cust_code'";
		$cust_cond .= " cust_code = '$cust_code'";
	}

	if ($from_date != ""){
		$condition .= " AND o.cd_date BETWEEN '$from_date' AND '$to_date'";
	}

	$cust_qeury = "SELECT [cust_code],[cust_name],[payment_term],[forwarder_name],[bank_name],[payment_mode],[freight_term],[shipment_mode] FROM  [tbl_shipment_planning_defult_value] WHERE $cust_cond ORDER BY [cust_name] ASC";

	$result = odbc_exec($conn_db, $cust_qeury);

?>
<form id="invoice_create_form_submit_form_submit" method="POST" action="home_com.php">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="invoice_create_form_submit_form_save">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>DRAFT INVOICE INFORMATION ENTRY</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-4">
	<?php
	$xy=odbc_num_rows($result);
	if($xy>0){
		while (odbc_fetch_row($result)) {
		?>
	<div class="widget">
		<div class="widget-title"><h4>Basic Stage</h4></div>
		<div class="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>Draft Invoice Number</th><td><input type="text" id="draft_inv_no" name="draft_inv_no" class="form-control" required="required"> &nbsp; <input type="hidden" class="form-control input-mini" pattern="\d*" id="draft_inv_num" name="draft_inv_num" value="NULL"></td>
				</tr>
				<tr>
					<th>Invoice Number</th><td><input type="text" class="form-control" id="final_inv_no" name="final_inv_no"> &nbsp; <input type="hidden" class="form-control input-mini" pattern="\d*" id="final_inv_num" name="final_inv_num" value="NULL"></td>
				</tr>
				<tr>
					<th>Customer Name</th><td><input type="text" class="form-control" id="cust_details_name" name="cust_details_name" value="<?php echo odbc_result($result, "cust_name"); ?>" readonly ><input type="hidden" id="cust_ifscode" name="cust_ifscode" value="<?php echo odbc_result($result, "cust_code"); ?>"></td>
				</tr>
			</table>
		</div>
	</div>
	<div class="widget">
		<div class="widget-title"><h4>Pre-Booking Stage</h4></div>
		<div clas="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>Forwarder Name</th><td><input type="text" class="form-control" id="forwarder_name" name="forwarder_name" value="<?php echo odbc_result($result, "forwarder_name"); ?>"></td>
				</tr>
				<tr>
					<th>Booking Date to Forwarder</th>
					<td><input type="text" class="datepicker form-control" id="booking_date_to" name="booking_date_to"></td>
				</tr>
				<tr>
					<th>Payment Term</th>
					<td>
						<select name="payment_term" id="payment_term" class="form-control">	
							<option value="LC" <?php if(odbc_result($result, "payment_term") == 'LC'){echo "selected"; } ?>>LC</option>
							<option value="TT" <?php if(odbc_result($result, "payment_term") == 'TT'){echo "selected"; } ?>>TT</option>	
							<option value="Contract-CAD" <?php if(odbc_result($result, "payment_term") == 'CAD'){echo "selected"; } ?>>CAD</option>	
						</select>
					</td>
				</tr>
				<tr>
					<th>Payment Mode</th>
					<td>
						<select name="payment_mode" id="payment_mode" class="form-control">
							<option value="Sight" <?php if(odbc_result($result, "payment_mode") == 'Sight'){echo "selected"; } ?>>Sight</option>			
							<option value="TT" <?php if(odbc_result($result, "payment_mode") == 'TT'){echo "selected"; } ?>>TT</option>		
							<option value="30 days" <?php if(odbc_result($result, "payment_mode") == '30 days'){echo "selected"; } ?>>30 days</option>	
							<option value="45 days" <?php if(odbc_result($result, "payment_mode") == '45 days'){echo "selected"; } ?>>45 days</option>	
							<option value="60 days" <?php if(odbc_result($result, "payment_mode") == '60 days'){echo "selected"; } ?>>60 days</option>	
							<option value="75 days" <?php if(odbc_result($result, "payment_mode") == '75 days'){echo "selected"; } ?>>75 days</option>	
							<option value="90 days" <?php if(odbc_result($result, "payment_mode") == '90 days'){echo "selected"; } ?>>90 days</option>
							<option value="100 days" <?php if(odbc_result($result, "payment_mode") == '100 days'){echo "selected"; } ?>>100 days</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>LC No/Contract No</th><td><input type="text" class="form-control" id="lc_no" name="lc_no"></td>
				</tr>
				<tr>
					<th>LC Status</th>
					<td>
						<select name="lc_status" id="lc_status" class="form-control">	
							<option value="" ></option>
							<option value="LC not Received" >LC not Received</option>	
							<option value="LC Received" >LC Received</option>	
						</select>
					</td>
				</tr>
				<tr>
					<th>LC Date/Contract Date</th><td><input type="text" class="datepicker form-control" id="lc_date" name="lc_date"></td>
				</tr>
				<tr>
					<th>LC Value/Contract Value</th><td><input type="text" class="form-control" id="lc_value" name="lc_value"></td>
				</tr>
				<tr>
					<th>Latest LC Date</th><td><input type="text" class="datepicker form-control" id="lc_latest_date" name="lc_latest_date"></td>
				</tr>
			</table>
		</div>
	</div>					
	<div class="widget">
		<div class="widget-title"><h4>Pre-Shipment Stage</h4></div>
		<div class="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>Forwarder Approval Status</th>
					<td>
						<select name="forwarder_apr_status" id="forwarder_apr_status" class="form-control">
							<option value="" ></option>
							<option value="Not Approved" >Not Approved</option>
							<option value="Approved" >Approved</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Forwarder Approval Date</th><td><input type="text" class="datepicker form-control" id="forwarder_apr_date" name="forwarder_apr_date"></td>
				</tr>
				<tr>
					<th>Vessel Cut-Off Date</th><td><input type="text" id="vessel_cut_off_date" name="vessel_cut_off_date" class="datepicker form-control"></td>
				</tr>
				<tr>
					<th>Bank Name</th>
					<td>
						<select id="bank_name" name="bank_name" class="form-control">
							<option value=""></option>
							<option value="City Bank" <?php if(odbc_result($result, "bank_name") == 'City Bank'){echo "selected"; } ?>>City Bank</option>
							<option value="Bank Asia" <?php if(odbc_result($result, "bank_name") == 'Bank Asia'){echo "selected"; } ?>>Bank Asia</option>
							<option value="Eastern Bank" <?php if(odbc_result($result, "bank_name") == 'Eastern Bank'){echo "selected"; } ?>>Eastern Bank</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Freight Term</th>
					<td>
						<select name="freight_term" id="freight_term" class="form-control">
							<option value="FOB" <?php if(odbc_result($result, "freight_term") == 'FOB'){echo "selected"; } ?>>FOB</option>			
							<option value="CNF" <?php if(odbc_result($result, "freight_term") == 'CNF'){echo "selected"; } ?>>CNF</option>		
							<option value="CIF" <?php if(odbc_result($result, "freight_term") == 'CIF'){echo "selected"; } ?>>CIF</option>
							<option value="CFR" <?php if(odbc_result($result, "freight_term") == 'CFR'){echo "selected"; } ?>>CFR</option>
							<option value="FCA" <?php if(odbc_result($result, "freight_term") == 'FCA'){echo "selected"; } ?>>FCA</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Shipment Mode</th>
					<td>
						<select name="shipment_mode" id="shipment_mode" class="form-control">
							<option value="AIR" <?php if(odbc_result($result, "shipment_mode") == 'AIR'){echo "selected"; } ?>>AIR</option>			
							<option value="SEA" <?php if(odbc_result($result, "shipment_mode") == 'SEA'){echo "selected"; } ?>>SEA</option>
							<option value="SEA-AIR" <?php if(odbc_result($result, "shipment_mode") == 'SEA-AIR'){echo "selected"; } ?>>SEA-AIR</option>
							<option value="AIR-SEA" <?php if(odbc_result($result, "shipment_mode") == 'AIR-SEA'){echo "selected"; } ?>>AIR-SEA</option>	
						</select>
					</td>
				</tr>
				<tr>
					<th>Ex-factory Date</th><td><input type="text" class="datepicker form-control" id="ex_factory_date" name="ex_factory_date"></td>
				</tr>
			</table>
		</div>
	</div>
	<div class="widget">
		<div class="widget-title"><h4>Post-Shipment Stage</h4></div>
		<div class="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>ETD Origin</th><td><input type="text" class="datepicker form-control" id="etd_origin_date" name="etd_origin_date"></td>
				</tr>
				<tr>
					<th>ETA Destination</th><td><input type="text" class="datepicker form-control" id="eta_dest_date" name="eta_dest_date"></td>
				</tr>
				<tr>
					<th>BL Released Date</th><td><input type="text" class="datepicker form-control" id="bl_rels_date" name="bl_rels_date"></td>
				</tr>
				<tr>
					<th>Docs Submitted to Bank/Client/ Forwarder</th><td><input type="text" class="datepicker form-control" id="docsub_to_date" name="docsub_to_date"></td>
				</tr>
				<tr>
					<th>DHL Number</th><td><input type="text" class="form-control" id="dhl_number" name="dhl_number"></td>
				</tr>
				<tr>
					<th>DHL Date</th><td><input type="text" class="datepicker form-control" id="dhl_date" name="dhl_date"></td>
				</tr>
				<tr>
					<th>Remarks</th><td><textarea name="remarks" id="remarks" class="form-control"></textarea></td>
				</tr>
			</table>
		</div>
	</div>
	<?php
	}
	}
	?>
</div>
<div class="col-md-8">
	<div class="widget">
	<div class="padded table-responsive" style="overflow-x:auto;">
	<?php
	/* $qeury="SELECT DISTINCT (o.shop_order_no), o.order_id, o.cust_name, o.cust_po_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.booking_to_date, s.vessel_cut_off_date, s.forwarder_name, s.forwarder_apr_date, s.forwarder_apr_status, s.etd_origin_date,s.eta_dest_date,s.bl_rels_date,s.docsub_to_date,s.dhl_number,s.dhl_date, s.payment_term, s.payment_mode, s.freight_term, s.shipment_mode, s.draft_inv_no, s.draft_inv_num, s.production_status, s.remarks, s.shipped_qty, s.balance_qty,s.l_c_no,s.last_shipment_dt,s.pln_exfactory_date, s.pln_goods_rdy_date, s.confrm_goods_rdy_date
	FROM tbl_order o LEFT OUTER JOIN tbl_shipment_planning_info_new s on o.order_id= s.order_id 
	WHERE o.shop_order_no is not null $condition ORDER BY o.shop_order_no"; */
	
	$qeury="SELECT DISTINCT (o.order_id), o.shop_order_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.production_status, s.pln_goods_rdy_date, s.confrm_goods_rdy_date
	FROM tbl_order o LEFT OUTER JOIN view_tbl_shipment_planning_info_new s on o.order_id = s.order_id 
	WHERE o.shop_order_no is not null $condition ORDER BY o.shop_order_no";

	$r=odbc_exec($conn_db, $qeury);
	$x=odbc_num_rows($r);
	if($x>0){
	?>
	<table class="table table-condensed table-bordered table-datatable " id="ship_info_table">
		<tr>
			<th><input type="checkbox" class="chk_boxes" label="Check All"  />Check All</th>
			<th>Shop Order No</th>
			<th>Apex Sales Part</th>
			<!--<th>Cust PO No</th>
			<th>Draft Invoice</th>-->
			<th>CD Date</th>
			<th>Order Quantity</th>
			<th>Shipped Qty</th>
			<th>Remain Balance Qty</th>
			<th>Already Shipped Qty</th>
			<!--<th>Customer</th>
			<th>Cutoff Date</th>
			<th>Forwarder Name</th>
			<th>Forwarder Approval Date</th>
			<th>Forwarder Approval Status</th>
			<th>Booking date to Forwarder</th>
			<th>ETD Origin Date</th>
			<th>ETA Dest Date</th>
			<th>BL Rel Date</th>
			<th>Doc Sub To Date</th>
			<th>DHL Number</th>
			<th>DHL Date</th>
			<th>Payment Term</th>
			<th>Payment Mode</th>
			<th>Freight Term</th>
			<th>Shipment Mode</th>
			<th>Remarks</th>-->
			<th>Plan Goods Ready</th>
			<th>Confirm Goods Ready</th>
			<th>Production Status</th>
		</tr>
		<?php
		while (odbc_fetch_row($r)) {
		echo '<tr><td><input class="chkbox" type="checkbox" name="order_id[]" value="'.odbc_result($r, "order_id").'"></td>'
		.'<td>';
		if(odbc_result($r, "shop_order")!=""){
		echo '<span class="btn-link ship_info" id="'.odbc_result($r, "shop_order_no").'">'.odbc_result($r, "shop_order_no").'</span>';
		}else{
		echo '<span>'.odbc_result($r, "shop_order_no").'</span>';
		}
		echo '</td>' 
		.'<td>'.odbc_result($r, "apex_sales_part").'</td>';
		//echo '<td>'.odbc_result($r, "cust_po_no").'</td>';
		//echo '<td>'.odbc_result($r, "draft_inv_no").''.odbc_result($r, "draft_inv_num").'</td>';
		echo '<td>';
		if(odbc_result($r, "cd_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "cd_date")));
		}
		echo '</td>';
		echo '<td>';
		echo '<input type="hidden" name="totalqty_'.odbc_result($r, "order_id").'" value="'.odbc_result($r, "totalqty").'">'.odbc_result($r, "totalqty");
		echo '</td>';
		echo '<td>';
		//if((odbc_result($r, "shipped_qty") == "") or (odbc_result($r, "shipped_qty") == null)){
		//echo '<input type="text" name="ship_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="0">';
		//}else{
		echo '<input type="text" name="ship_qty_'.odbc_result($r, "order_id").'" class="input-mini" >';
		//}
		echo '</td>';
		echo '<td>';
		$shop_ord_qty_total = odbc_result($r, "totalqty");
		$shop_order_no = odbc_result($r, "shop_order_no");
		$curr_shipped_qty = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no'","sum([shipped_qty])");
		$remain_blance = intval($shop_ord_qty_total) - intval($curr_shipped_qty);
		//if((odbc_result($r, "balance_qty") == "") or (odbc_result($r, "balance_qty") == null)){
		//echo '<input type="text" name="bal_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="0">';
		//}else{
		echo '<input type="text" name="bal_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="'.$remain_blance.'" >';
		//}
		echo '</td>';
		echo '<td>'.$curr_shipped_qty.'</td>';
		/* 
		echo '<td>'.odbc_result($r, "cust_name").'</td>';
		echo '<td>';
		if(odbc_result($r, "vessel_cut_off_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "vessel_cut_off_date")));
		}
		echo   '</td>'
		.'<td>'.odbc_result($r, "forwarder_name").'</td>'
		.'<td>';
		if(odbc_result($r, "forwarder_apr_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "forwarder_apr_date")));
		}
		echo '</td>'
		.'<td>'.odbc_result($r, "forwarder_apr_status").'</td>'
		.'<td>';
		if(odbc_result($r, "booking_to_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "booking_to_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "etd_origin_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "etd_origin_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "eta_dest_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "eta_dest_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "bl_rels_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "bl_rels_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "docsub_to_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "docsub_to_date")));
		}
		echo '</td>'
		.'<td>';
		echo odbc_result($r, "dhl_number");
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "dhl_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "dhl_date")));
		}
		echo '</td>'
		.'<td>'.odbc_result($r, "payment_term").'</td>'
		.'<td>'.odbc_result($r, "payment_mode").'</td>'
		.'<td>'.odbc_result($r, "freight_term").'</td>'
		.'<td>'.odbc_result($r, "shipment_mode").'</td>'
		
		.'<td>'.odbc_result($r, "remarks").'</td>';*/
		
		echo '<td><input type="hidden" name="pln_goods_rdy_dt_'.odbc_result($r, "order_id").'" value="'.date("Y-m-d",strtotime(odbc_result($r, "pln_goods_rdy_date"))).'">';
		if(odbc_result($r, "pln_goods_rdy_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "pln_goods_rdy_date")));
		}
		echo   '</td>';
		echo '<td><input type="hidden" name="cnf_goods_rdy_dt_'.odbc_result($r, "order_id").'" value="'.date("Y-m-d",strtotime(odbc_result($r, "confrm_goods_rdy_date"))).'">';
		if(odbc_result($r, "confrm_goods_rdy_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "confrm_goods_rdy_date")));
		}
		echo   '</td>';
		echo '<td><input type="hidden" name="prod_stat_'.odbc_result($r, "order_id").'" value="'.odbc_result($r, "production_status").'">'.odbc_result($r, "production_status").'</td>';
		echo '</tr>';
		}
		?>
	</table>
	<?php
	}
	?>
	</div>
	</div>
</div><!-- col-md-8 -->
</div>
</div>
</div>
</div>
</div>
</form>
	<script>
	$("document").ready(function(){
		$("#ship_info_table td").attr("nowrap",true);
		$("#invoice_create_form_submit_form_submit").submit(function (event) {
			var r = confirm("Do you want to Save?");
			if (r == true) {
				var x=$(".chkbox").is("checked");
				if(x==false){
					//alert("You must have to select atlist one Shop Order.");
					//event.preventDefault();  
				} else {
					return;
				}
			}
		});
		$('.chk_boxes').click(function(){
			var chk = $(this).attr('checked')?true:false;
			$('.chkbox').attr('checked',chk);
		});
	});
	</script>
<?php
}

function invoice_create_form_submit_form_save(){
	include "admin/connection.php";
	$update_user = $_SESSION ['SESS_MEMBER_ID'];

	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		echo '<script>alert("Form Already submited")</script>';
		return false;
	endif;

	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	odbc_autocommit($conn_db, false);
	
	if(empty($_POST['order_id'])){
		echo '<script>alert("You did not select any SHOP ORDER.")</script>';
		//echo("You didn't select any SHOP ORDER.");
	}else{
		//$shop_order_no ="'".$_POST["shop_order_no"]."'";
		$cust_code = "'".$_POST["cust_ifscode"]."'";
		$cust_name = "'".$_POST["cust_details_name"]."'";
		$draft_inv_no ="'".$_POST["draft_inv_no"]."'";
		$draft_inv_num ="".$_POST["draft_inv_num"]."";
		$final_inv_no = "'".$_POST["final_inv_no"]."'";
		$final_inv_num = "".$_POST["final_inv_num"]."";
		$lc_status = "'".$_POST["lc_status"]."'";
		if($_POST["lc_date"]==""){
			$lc_date ="NULL";
		}else{
			$lc_date = "'".$_POST["lc_date"]."'";
		}
		$lc_value = "'".$_POST["lc_value"]."'";
		
		if($_POST["lc_latest_date"]==""){
			$lc_latest_date ="NULL";
		}else{
			$lc_latest_date = "'".$_POST["lc_latest_date"]."'";
		}
		if($_POST["booking_date_to"]==""){
			$booking_date_to ="NULL";
		}else{
			$booking_date_to ="'".$_POST["booking_date_to"]."'";
		}
		if($_POST["vessel_cut_off_date"]==""){
			$vessel_cut_off_date ="NULL";
		}else{
			$vessel_cut_off_date ="'".$_POST["vessel_cut_off_date"]."'";
		}
		$forwarder_name ="'".$_POST["forwarder_name"]."'";
		if($_POST["forwarder_apr_date"]==""){
			$forwarder_apr_date ="NULL";
		}else{
			$forwarder_apr_date ="'".$_POST["forwarder_apr_date"]."'";
		}
		
		if($_POST["forwarder_apr_status"]==""){
			$forwarder_apr_status ="NULL";
		}else{
			$forwarder_apr_status ="'".$_POST["forwarder_apr_status"]."'";
		}
		if($_POST["etd_origin_date"]==""){
			$etd_origin_date ="NULL";
		}else{
			$etd_origin_date ="'".$_POST["etd_origin_date"]."'";
		}
		if($_POST["eta_dest_date"]==""){
			$eta_dest_date ="NULL";
		}else{
			$eta_dest_date ="'".$_POST["eta_dest_date"]."'";
		}
		if($_POST["bl_rels_date"]==""){
			$bl_rels_date ="NULL";
		}else{
			$bl_rels_date ="'".$_POST["bl_rels_date"]."'";
		}
		if($_POST["docsub_to_date"]==""){
			$docsub_to_date ="NULL";
		}else{
			$docsub_to_date ="'".$_POST["docsub_to_date"]."'";
		}
		if($_POST["ex_factory_date"]==""){
			$ex_factory_date ="NULL";
		}else{
			$ex_factory_date ="'".$_POST["ex_factory_date"]."'";
		}
		if($_POST["dhl_date"]==""){
			$dhl_date ="NULL";
		}else{
			$dhl_date ="'".$_POST["dhl_date"]."'";
		}
		
		if($_POST["dhl_number"]==""){
			$dhl_number ="NULL";
		}else{
			$dhl_number ="'".$_POST["dhl_number"]."'";
		}
		$bank_name ="'".$_POST["bank_name"]."'";
		$payment_term ="'".$_POST["payment_term"]."'";
		$payment_mode ="'".$_POST["payment_mode"]."'";
		$freight_term ="'".$_POST["freight_term"]."'";
		$shipment_mode ="'".$_POST["shipment_mode"]."'";
		if($_POST["lc_no"]==""){
			$lc_no ="NULL";
		}else{
			$lc_no ="'".$_POST["lc_no"]."'";
		}
		if($_POST["remarks"]==""){
			$remarks ="NULL";
		}else{
			$remarks ="'".$_POST["remarks"]."'";
		}
		
		$user_id="'".$_SESSION["SESS_MEMBER_ID"]."'";
		$entry_date="'".date("Y-m-d H:i:s")."'";
		$update_date = date('Y-m-d H:i:s');
		$orderid=$_POST['order_id'];
		
		$chk_draft_inv_no = $_POST["draft_inv_no"];
		//$val="";
		//$orders="";
		//$draft_inv_num = 999999;

		foreach ($orderid as $key => $value) {
			$order_id=$value;
			$shop_order_no= return_value("tbl_order"," order_id=$order_id","shop_order_no");
			$chk = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no' AND draft_inv_no='$chk_draft_inv_no'","order_id");
			$chk_dinv = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no' AND draft_inv_no='$chk_draft_inv_no'","draft_inv_no");
			
			
			
			$total_qty = $_POST["totalqty_".$order_id];
			
			if($_POST["prod_stat_".$order_id]==""){
				$prod_status = "NULL";
			}else{
				$prod_status = "'".$_POST["prod_stat_".$order_id]."'";
			}
			//$cnf_goods_rdy_dt = $_POST["pln_goods_rdy_dt_".$order_id];
			if($_POST["cnf_goods_rdy_dt_".$order_id]==""){
				$cnf_goods_rdy_dt = "NULL";
			}else{
				$cnf_goods_rdy_dt = "'".$_POST["cnf_goods_rdy_dt_".$order_id]."'";
			}
			if($_POST["pln_goods_rdy_dt_".$order_id]==""){
				$pln_goods_rdy_dt = "NULL";
			}else{
				$pln_goods_rdy_dt = "'".$_POST["pln_goods_rdy_dt_".$order_id]."'";
			}
			if($_POST["ship_qty_".$order_id]==""){
				$ship_qty = 0;
			}else{
				$ship_qty = $_POST["ship_qty_".$order_id];
			}
			//$balance_qty = intval($total_qty) - intval($ship_qty);
			$curr_shipped_qty = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no'","sum([shipped_qty])");
			$balance_qty = intval($total_qty) - intval($ship_qty+$curr_shipped_qty);
			if(($chk!="") && ($chk_dinv!="")){
				odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_info_history SELECT * FROM tbl_shipment_planning_info_new WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no'");
				
				$sql = "UPDATE tbl_shipment_planning_info_new SET order_id=$order_id, shop_order_no='$shop_order_no', booking_to_date=$booking_date_to, vessel_cut_off_date=$vessel_cut_off_date, forwarder_name=$forwarder_name, forwarder_apr_date=$forwarder_apr_date, forwarder_apr_status=$forwarder_apr_status, etd_origin_date=$etd_origin_date, eta_dest_date=$eta_dest_date, bl_rels_date=$bl_rels_date, docsub_to_date=$docsub_to_date, dhl_number=$dhl_number, dhl_date=$dhl_date, bank_name=$bank_name, payment_term=$payment_term, payment_mode=$payment_mode,freight_term=$freight_term,shipment_mode=$shipment_mode, draft_inv_no=$draft_inv_no, draft_inv_num=$draft_inv_num, shipped_qty=$ship_qty, balance_qty=$balance_qty, l_c_no=$lc_no, pln_exfactory_date=$ex_factory_date , last_shipment_dt=$lc_latest_date, remarks=$remarks, update_by='$update_user $update_date', production_status=$prod_status, pln_goods_rdy_date=$pln_goods_rdy_dt, confrm_goods_rdy_date=$cnf_goods_rdy_dt WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no'";
			}else{
				$sql = "INSERT INTO tbl_shipment_planning_info_new (order_id, shop_order_no, booking_to_date, vessel_cut_off_date,  forwarder_name,forwarder_apr_date,forwarder_apr_status, etd_origin_date, eta_dest_date, bl_rels_date, docsub_to_date, dhl_number, dhl_date,bank_name, payment_term, payment_mode, freight_term, shipment_mode, draft_inv_no, draft_inv_num, shipped_qty, balance_qty,l_c_no, pln_exfactory_date, last_shipment_dt, remarks, production_status, pln_goods_rdy_date, confrm_goods_rdy_date, user_id, entry_date) VALUES ($order_id, '$shop_order_no', $booking_date_to, $vessel_cut_off_date, $forwarder_name, $forwarder_apr_date, $forwarder_apr_status, $etd_origin_date, $eta_dest_date, $bl_rels_date, $docsub_to_date, $dhl_number, $dhl_date, $bank_name, $payment_term, $payment_mode, $freight_term, $shipment_mode, $draft_inv_no, $draft_inv_num, $ship_qty, $balance_qty, $lc_no, $ex_factory_date, $lc_latest_date, $remarks, $prod_status, $pln_goods_rdy_dt, $cnf_goods_rdy_dt, $user_id, $entry_date)";
			}
			odbc_exec($conn_db, $sql);
		}
		
		$chk_drinv = return_value("tbl_shipment_planning_invoice","draft_inv_no='$chk_draft_inv_no' AND active = 1","draft_inv_no");
		if($chk_drinv!=""){
			odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_invoice_history SELECT * FROM tbl_shipment_planning_invoice WHERE draft_inv_no='$chk_drinv'");
			
			$inv_sql = "UPDATE tbl_shipment_planning_invoice SET [cust_code]=$cust_code,[cust_name]=$cust_name,[draft_inv_no]=$draft_inv_no,[draft_inv_num]=$draft_inv_num,[final_inv_no]=$final_inv_no,[final_inv_num]=$final_inv_num,[forwarder_name]=$forwarder_name,[booking_to_date]=$booking_date_to,[payment_term]=$payment_term,[payment_mode]=$payment_mode,[l_c_no]=$lc_no,[l_c_status]=$lc_status,[l_c_date]=$lc_date,[l_c_value]=$lc_value,[l_c_latest_date]=$lc_latest_date,[forwarder_apr_status]=$forwarder_apr_status,[forwarder_apr_date]=$forwarder_apr_date,[vessel_cut_off_date]=$vessel_cut_off_date,[bank_name]=$bank_name,[freight_term]=$freight_term,[shipment_mode]=$shipment_mode,[exfactory_date]=$ex_factory_date,[etd_origin_date]=$etd_origin_date,[eta_dest_date]=$eta_dest_date,[bl_rels_date]=$bl_rels_date,[docsub_to_date]=$docsub_to_date,[dhl_number]=$dhl_number,[dhl_date]=$dhl_date,[remarks]=$remarks,[update_by]='$update_user',[update_date]='$update_date' WHERE draft_inv_no='$chk_drinv'";
		}else{
			$inv_sql = "INSERT INTO tbl_shipment_planning_invoice ([cust_code],[cust_name],[draft_inv_no],[draft_inv_num],[final_inv_no],[final_inv_num],[forwarder_name],[booking_to_date],[payment_term],[payment_mode],[l_c_no],[l_c_status],[l_c_date],[l_c_value],[l_c_latest_date],[forwarder_apr_status],[forwarder_apr_date],[vessel_cut_off_date],[bank_name],[freight_term],[shipment_mode],[exfactory_date],[etd_origin_date],[eta_dest_date],[bl_rels_date],[docsub_to_date],[dhl_number],[dhl_date],[remarks],[active],[user_id],[entry_date]) VALUES ($cust_code, $cust_name, $draft_inv_no, $draft_inv_num, $final_inv_no, $final_inv_num, $forwarder_name, $booking_date_to, $payment_term, $payment_mode, $lc_no, $lc_status, $lc_date, $lc_value, $lc_latest_date, $forwarder_apr_status, $forwarder_apr_date, $vessel_cut_off_date, $bank_name, $freight_term, $shipment_mode, $ex_factory_date, $etd_origin_date, $eta_dest_date, $bl_rels_date, $docsub_to_date, $dhl_number, $dhl_date, $remarks,1, $user_id, $entry_date)";
		}
		odbc_exec($conn_db, $inv_sql);

		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Save Successfully Complete")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail")</script>';
		}
	}
	invoice_create_form();
}

function return_value($table,$condition="",$rturn_field_value){
	include "admin/connection.php";
	if($condition !=""){
		$condition=" WHERE ".$condition;
	}
	$r=odbc_exec($conn_db, "SELECT $rturn_field_value  FROM $table  $condition " );
	if(odbc_num_rows($r)>0){
		return odbc_result($r,1);
	}else{
		return "";
	}
}

function return_value_ifs($table,$condition="",$rturn_field_value){
	include "admin/connection.php";
	if($condition !=""){
		$condition=" WHERE ".$condition;
	}
	$r=odbc_exec($conn_ifs, "SELECT $rturn_field_value  FROM $table  $condition " );
	if(odbc_num_rows($r)>0){
		return odbc_result($r,1);
	}else{
		return "";
	}
}





















/*
* Created By Mojjammal Hoque
* Date 26-09-2018
* Shop order edit from invoice
*/
function invoice_edit_search_form(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>DRAFT INVOICE INFORMATION SEARCH</h4>
				<div id="invoice_edit_form" >
					<form id="invoice_edit_form_submit" method="POST" action="home_com.php" >
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="invoice_edit_form_submit">
						<table width="100%">
							<tr>
								<th>CUSTOMER</th>
								<td>
									<select id="cust_code" name="cust_code" class="form-control" required >
										<option value="">SELECT CUSTOMER</option>
										<?php 
										$r=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");

										while (odbc_fetch_row($r)) {
										echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										} 
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th>DRAFT INVOICE NUMBER</th>
								<td>
									<select id="draft_invoice" name="draft_invoice" class="form-control" required >
										<option value="">ALL DRAFT INVOICE</option>
										<?php 
										//$r=odbc_exec($conn_db, "select * from tbl_shipment_planning_invoice where active = 1 order by cust_name");

										//while (odbc_fetch_row($r)) {
										//echo '<option value="'.odbc_result($r, "draft_inv_no").'">'.odbc_result($r, "draft_inv_no").'</option>';
										//} 
										?>
									</select>
								</td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#invoice_edit_form").dialog({
			height: "auto",
			width: "400px",
			modal: true,
			title: "DRAFT INVOICE SEARCH FORM",
			buttons:
			{
				"SUBMIT": function () {
					var cust_value = $("#cust_code").val();
					var draft_invoice = $("#draft_invoice").val();
					if((cust_value != "") && (draft_invoice != "")){
						$("#invoice_edit_form_submit").submit();
					} else {
						//$(this).dialog("close");
						alert ("Please Select Customer and Draft Invoice.");
					}
				},
				"CLOSE": function(){
					$(this).dialog("close");
				}
			}
		});
		
		$("#cust_code").change(function () {
			var val = $(this).val();
			if(val != "") {
				$.ajax({
					url:"include/fnc_commercial.php",
					type:"GET",
					data:{token:"DRAFT_INVOICE_SELECT_BY_CUSTOMER",cust_code:val},
					success:function(result){
						if(result && result != ""){
							var resp = $.trim(result);
							$("#draft_invoice").html(resp);
						}					
					}
				});
			} else {
				$("#draft_invoice").html("<option value=''>ALL DRAFT INVOICE</option>");
			}
		});
	});
	</script>
<?php
}

function invoice_edit_form_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$draft_invoice=$_POST['draft_invoice'];
	$chk_draft_invoice=$draft_invoice;
	$cust_code=$_POST['cust_code'];

	$cust_cond = "";
	$cust_cond2 = "";
	$condition = "";

	if ($cust_code != ""){
		$condition .= " AND cust_code = '$cust_code'";
		$cust_cond .= " AND cust_code = '$cust_code' ";
		$cust_cond2 .= " draft_inv_no = '$draft_invoice' ";
	}
	if ($draft_invoice != ""){
		$condition .= " AND draft_inv_no = '$draft_invoice'";
	}
	
	$draft_inv_qeury = "SELECT * FROM  [tbl_shipment_planning_invoice] WHERE active = 1 $condition ORDER BY [cust_code] ASC";
	$result = odbc_exec($conn_db, $draft_inv_qeury);
?>
<form id="drf_invoice_edit_form_submit" method="POST" action="home_com.php">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="drf_invoice_edit_form_submit_save">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar"><h4>DRAFT INVOICE INFORMATION EDIT</h4>
<div id="shipment_drf_invoice_edit_form">
<div class="row-fluid">
<div class="col-md-4">
	<?php
	$xy=odbc_num_rows($result);
	if($xy>0){
		while (odbc_fetch_row($result)) {
		?>
	<div class="widget">
		<div class="widget-title"><h4>Basic Stage</h4></div>
		<div class="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>Draft Invoice Number</th><td><input type="text" id="draft_inv_no" name="draft_inv_no" class="form-control" value="<?php echo odbc_result($result, "draft_inv_no"); ?>" readonly > &nbsp; <input type="hidden" class="form-control input-mini" pattern="\d*" id="draft_inv_num" name="draft_inv_num" value="NULL"></td>
				</tr>
				<tr>
					<th>Invoice Number</th><td><input type="text" class="form-control" id="final_inv_no" name="final_inv_no" value="<?php echo odbc_result($result, "final_inv_no"); ?>"> &nbsp; <input type="hidden" class="form-control input-mini" pattern="\d*" id="final_inv_num" name="final_inv_num" value="NULL"></td>
				</tr>
				<tr>
					<th>Customer Name</th><td><input type="text" class="form-control" id="cust_details_name" name="cust_details_name" value="<?php echo odbc_result($result, "cust_name"); ?>" readonly ><input type="hidden" id="cust_ifscode" name="cust_ifscode" value="<?php echo odbc_result($result, "cust_code"); ?>"></td>
				</tr>
			</table>
		</div>
	</div>
	<div class="widget">
		<div class="widget-title"><h4>Pre-Booking Stage</h4></div>
		<div clas="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>Forwarder Name</th><td><input type="text" class="form-control" id="forwarder_name" name="forwarder_name" value="<?php echo odbc_result($result, "forwarder_name"); ?>"></td>
				</tr>
				<tr>
					<th>Booking Date to Forwarder</th>
					<td><input type="text" class="datepicker form-control" id="booking_date_to" name="booking_date_to" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "booking_to_date"))); ?>"></td>
				</tr>
				<tr>
					<th>Payment Term</th>
					<td>
						<select name="payment_term" id="payment_term" class="form-control">	
							<option value="LC" <?php if(odbc_result($result, "payment_term") == 'LC'){echo "selected"; } ?>>LC</option>
							<option value="TT" <?php if(odbc_result($result, "payment_term") == 'TT'){echo "selected"; } ?>>TT</option>	
							<option value="Contract-CAD" <?php if(odbc_result($result, "payment_term") == 'Contract-CAD'){echo "selected"; } ?>>CAD</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Payment Mode</th>
					<td>
						<select name="payment_mode" id="payment_mode" class="form-control">
							<option value="Sight" <?php if(odbc_result($result, "payment_mode") == 'Sight'){echo "selected"; } ?>>Sight</option>			
							<option value="TT" <?php if(odbc_result($result, "payment_mode") == 'TT'){echo "selected"; } ?>>TT</option>		
							<option value="30 days" <?php if(odbc_result($result, "payment_mode") == '30 days'){echo "selected"; } ?>>30 days</option>	
							<option value="45 days" <?php if(odbc_result($result, "payment_mode") == '45 days'){echo "selected"; } ?>>45 days</option>	
							<option value="60 days" <?php if(odbc_result($result, "payment_mode") == '60 days'){echo "selected"; } ?>>60 days</option>	
							<option value="75 days" <?php if(odbc_result($result, "payment_mode") == '75 days'){echo "selected"; } ?>>75 days</option>	
							<option value="90 days" <?php if(odbc_result($result, "payment_mode") == '90 days'){echo "selected"; } ?>>90 days</option>
							<option value="100 days" <?php if(odbc_result($result, "payment_mode") == '100 days'){echo "selected"; } ?>>100 days</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>LC No/Contract No</th><td><input type="text" class="form-control" id="lc_no" name="lc_no" value="<?php echo odbc_result($result, "l_c_no"); ?>"></td>
				</tr>
				<tr>
					<th>LC Status</th>
					<td>
						<select name="lc_status" id="lc_status" class="form-control">	
							<option value="" ></option>
							<option value="LC not Received" <?php if(odbc_result($result, "l_c_status") == 'LC not Received'){echo "selected"; } ?>>LC not Received</option>	
							<option value="LC Received" <?php if(odbc_result($result, "l_c_status") == 'LC Received'){echo "selected"; } ?>>LC Received</option>	
						</select>
					</td>
				</tr>
				<tr>
					<th>LC Date/Contract Date</th><td><input type="text" class="datepicker form-control" id="lc_date" name="lc_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "l_c_date"))); ?>"></td>
				</tr>
				<tr>
					<th>LC Value/Contract Value</th><td><input type="text" class="form-control" id="lc_value" name="lc_value" value="<?php echo odbc_result($result, "l_c_value"); ?>"></td>
				</tr>
				<tr>
					<th>Latest LC Date</th><td><input type="text" class="datepicker form-control" id="lc_latest_date" name="lc_latest_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "l_c_latest_date"))); ?>"></td>
				</tr>
			</table>
		</div>
	</div>					
	<div class="widget">
		<div class="widget-title"><h4>Pre-Shipment Stage</h4></div>
		<div class="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>Forwarder Approval Status</th>
					<td>
						<select name="forwarder_apr_status" id="forwarder_apr_status" class="form-control">
							<option value="" ></option>
							<option value="Not Approved" <?php if(odbc_result($result, "forwarder_apr_status") == 'Not Approved'){echo "selected"; } ?>>Not Approved</option>
							<option value="Approved"  <?php if(odbc_result($result, "forwarder_apr_status") == 'Approved'){echo "selected"; } ?>>Approved</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Forwarder Approval Date</th><td><input type="text" class="datepicker form-control" id="forwarder_apr_date" name="forwarder_apr_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "forwarder_apr_date"))); ?>"></td>
				</tr>
				<tr>
					<th>Vessel Cut-Off Date</th><td><input type="text" id="vessel_cut_off_date" name="vessel_cut_off_date" class="datepicker form-control" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "vessel_cut_off_date"))); ?>"></td>
				</tr>
				<tr>
					<th>Bank Name</th>
					<td>
						<select id="bank_name" name="bank_name" class="form-control">
							<option value=""></option>
							<option value="City Bank" <?php if(odbc_result($result, "bank_name") == 'City Bank'){echo "selected"; } ?>>City Bank</option>
							<option value="Bank Asia" <?php if(odbc_result($result, "bank_name") == 'Bank Asia'){echo "selected"; } ?>>Bank Asia</option>
							<option value="Eastern Bank" <?php if(odbc_result($result, "bank_name") == 'Eastern Bank'){echo "selected"; } ?>>Eastern Bank</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Freight Term</th>
					<td>
						<select name="freight_term" id="freight_term" class="form-control">
							<option value="FOB" <?php if(odbc_result($result, "freight_term") == 'FOB'){echo "selected"; } ?>>FOB</option>
							<option value="CNF" <?php if(odbc_result($result, "freight_term") == 'CNF'){echo "selected"; } ?>>CNF</option>
							<option value="CIF" <?php if(odbc_result($result, "freight_term") == 'CIF'){echo "selected"; } ?>>CIF</option>
							<option value="CFR" <?php if(odbc_result($result, "freight_term") == 'CFR'){echo "selected"; } ?>>CFR</option>
							<option value="FCA" <?php if(odbc_result($result, "freight_term") == 'FCA'){echo "selected"; } ?>>FCA</option>
						</select>
					</td>
				</tr>
				<tr>
					<th>Shipment Mode</th>
					<td>
						<select name="shipment_mode" id="shipment_mode" class="form-control">
							<option value="AIR" <?php if(odbc_result($result, "shipment_mode") == 'AIR'){echo "selected"; } ?>>AIR</option>
							<option value="SEA" <?php if(odbc_result($result, "shipment_mode") == 'SEA'){echo "selected"; } ?>>SEA</option>
							<option value="SEA-AIR" <?php if(odbc_result($result, "shipment_mode") == 'SEA-AIR'){echo "selected"; } ?>>SEA-AIR</option>
							<option value="AIR-SEA" <?php if(odbc_result($result, "shipment_mode") == 'AIR-SEA'){echo "selected"; } ?>>AIR-SEA</option>	
						</select>
					</td>
				</tr>
				<tr>
					<th>Ex-factory Date</th><td><input type="text" class="datepicker form-control" id="ex_factory_date" name="ex_factory_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "exfactory_date"))); ?>"></td>
				</tr>
			</table>
		</div>
	</div>
	<div class="widget">
		<div class="widget-title"><h4>Post-Shipment Stage</h4></div>
		<div class="padded" style="margin:10px;">
			<table width="100%" >
				<tr>
					<th>ETD Origin</th><td><input type="text" class="datepicker form-control" id="etd_origin_date" name="etd_origin_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "etd_origin_date"))); ?>"></td>
				</tr>
				<tr>
					<th>ETA Destination</th><td><input type="text" class="datepicker form-control" id="eta_dest_date" name="eta_dest_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "eta_dest_date"))); ?>"></td>
				</tr>
				<tr>
					<th>BL Released Date</th><td><input type="text" class="datepicker form-control" id="bl_rels_date" name="bl_rels_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "bl_rels_date"))); ?>"></td>
				</tr>
				<tr>
					<th>Docs Submitted to Bank/Client/ Forwarder</th><td><input type="text" class="datepicker form-control" id="docsub_to_date" name="docsub_to_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "docsub_to_date"))); ?>"></td>
				</tr>
				<tr>
					<th>DHL Number</th><td><input type="text" class="form-control" id="dhl_number" name="dhl_number" value="<?php echo odbc_result($result, "dhl_number"); ?>"></td>
				</tr>
				<tr>
					<th>DHL Date</th><td><input type="text" class="datepicker form-control" id="dhl_date" name="dhl_date" value="<?php echo date("Y-m-d",strtotime(odbc_result($result, "dhl_date"))); ?>"></td>
				</tr>
				<tr>
					<th>Remarks</th><td><textarea name="remarks" id="remarks" class="form-control"><?php echo odbc_result($result, "remarks"); ?></textarea></td>
				</tr>
			</table>
		</div>
	</div>
	<?php
	}
	}else{
		echo "Data Not Found.";
	}
	?>
</div>
<div class="col-md-8">
	<div class="widget">
	<div class="padded table-responsive" style="overflow-x:auto;">
	<?php
	/* $qeury="SELECT o.order_id, o.cust_name, o.shop_order_no, o.cust_po_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.booking_to_date, s.vessel_cut_off_date, s.forwarder_name, s.forwarder_apr_date, s.forwarder_apr_status, s.etd_origin_date,s.eta_dest_date,s.bl_rels_date,s.docsub_to_date,s.dhl_number,s.dhl_date, s.payment_term, s.payment_mode, s.freight_term, s.shipment_mode, s.draft_inv_no, s.draft_inv_num, s.production_status, s.remarks, s.shipped_qty, s.balance_qty,s.l_c_no,s.last_shipment_dt,s.pln_exfactory_date, s.confrm_goods_rdy_date, s.pln_goods_rdy_date
	FROM tbl_order o LEFT OUTER JOIN tbl_shipment_planning_info_new s on o.order_id= s.order_id 
	WHERE o.shop_order_no is not null $cust_cond ORDER BY o.shop_order_no, o.cust_code, o.cd_date";
	
	$qeury="SELECT DISTINCT (o.order_id), o.shop_order_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.production_status, s.pln_goods_rdy_date, s.confrm_goods_rdy_date, s.draft_inv_no, s.shipped_qty, s.balance_qty
	FROM tbl_order o LEFT OUTER JOIN tbl_shipment_planning_info_new s on o.order_id = s.order_id 
	WHERE o.shop_order_no is not null $cust_cond ORDER BY o.shop_order_no"; */
	
	
	$qeury="SELECT DISTINCT (o.order_id), o.shop_order_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.production_status, s.pln_goods_rdy_date, s.confrm_goods_rdy_date, s.draft_inv_no, s.shipped_qty, s.balance_qty
FROM tbl_order o LEFT OUTER JOIN (
select * from tbl_shipment_planning_info_new
where $cust_cond2
union all
select * from tbl_shipment_planning_info_new
where draft_inv_no is null
and shop_order_no not in(select shop_order_no from tbl_shipment_planning_info_new where draft_inv_no is not null)
) s on o.order_id = s.order_id 
WHERE o.order_status=1 $cust_cond
 order by o.shop_order_no";

	$r=odbc_exec($conn_db, $qeury);
	$x=odbc_num_rows($r);
	if($x>0){
	?>
	<table class="table table-condensed table-bordered table-datatable " id="shop_order_ship_info_table">
		<tr>
			<th><input type="checkbox" class="chk_boxes" label="Check All"  />Check All</th><th>Shop Order No</th><th>Apex Sales Part</th><!--<th>Cust PO No</th><th>Draft Invoice</th>--><th>CD Date</th><th>Order Quantity</th><th>Shipped Qty</th><th>Balance</th><!--<th>Cutoff Date</th><th>Forwarder Name</th><th>Forwarder Approval Date</th><th>Forwarder Approval Status</th><th>Booking date to Forwarder</th><th>ETD Origin Date</th><th>ETA Dest Date</th><th>BL Rel Date</th><th>Doc Sub To Date</th><th>DHL Number</th><th>DHL Date</th><th>Payment Term</th><th>Payment Mode</th><th>Freight Term</th><th>Shipment Mode</th><th>Remarks</th>-->
			<th>Plan Goods Ready</th>
			<th>Confirm Goods Ready</th><th>Production Status</th>
		</tr>
		<?php
		while (odbc_fetch_row($r)) {
			
		
		//echo '<tr>';
		if ($chk_draft_invoice != odbc_result($r, "draft_inv_no")){
			echo '<tr><td><input class="chkbox" type="checkbox" name="order_id[]" value="'.odbc_result($r, "order_id").'" ></td>';
		}else{
			echo '<tr style="background:#a0b5d6;"><td><input class="chkbox" type="checkbox" name="order_id[]" value="'.odbc_result($r, "order_id").'" checked ></td>';
		}
		echo '<td>';
		if(odbc_result($r, "shop_order")!=""){
		echo '<span class="btn-link ship_info" id="'.odbc_result($r, "shop_order_no").'">'.odbc_result($r, "shop_order_no").'</span>';
		}else{
		echo '<span>'.odbc_result($r, "shop_order_no").'</span>';
		}
		echo   '</td>' 
		.'<td>'.odbc_result($r, "apex_sales_part").'</td>'
		//.'<td>'.odbc_result($r, "cust_po_no").'</td>'
		//.'<td>'.odbc_result($r, "draft_inv_no").''.odbc_result($r, "draft_inv_num").'</td>'
		.'<td>';
		if(odbc_result($r, "cd_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "cd_date")));
		}
		echo '</td>';
		echo '<td>';
		echo '<input type="hidden" name="totalqty_'.odbc_result($r, "order_id").'" value="'.odbc_result($r, "totalqty").'">'.odbc_result($r, "totalqty");
		echo '</td>';
		echo '<td>';
		if((odbc_result($r, "shipped_qty") == "") or (odbc_result($r, "shipped_qty") == null)){
		echo '<input type="text" name="ship_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="0">';
		}else{
		echo '<input type="text" name="ship_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="'.odbc_result($r, "shipped_qty").'">';
		}
		echo '</td>';
		echo '<td>';
		$curr_shipped_qty = return_value("tbl_shipment_planning_info_new","shop_order_no='".odbc_result($r, "shop_order_no")."'","sum([shipped_qty])");
		$ord_total_val = odbc_result($r, "totalqty");
		$ord_bal_qty_val = intval($ord_total_val) - intval($curr_shipped_qty);
		
		if((odbc_result($r, "balance_qty") == "") or (odbc_result($r, "balance_qty") == null)){
		echo '<input type="text" name="bal_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="0">';
		}else{
		echo '<input type="text" name="bal_qty_'.odbc_result($r, "order_id").'" class="input-mini" value="'.$ord_bal_qty_val.'">';
		}
		echo '</td>';
		/*
		echo '<td>';
		if(odbc_result($r, "vessel_cut_off_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "vessel_cut_off_date")));
		}
		echo   '</td>'
		.'<td>'.odbc_result($r, "forwarder_name").'</td>'
		.'<td>';
		if(odbc_result($r, "forwarder_apr_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "forwarder_apr_date")));
		}
		echo '</td>'
		.'<td>'.odbc_result($r, "forwarder_apr_status").'</td>'
		.'<td>';
		if(odbc_result($r, "booking_to_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "booking_to_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "etd_origin_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "etd_origin_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "eta_dest_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "eta_dest_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "bl_rels_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "bl_rels_date")));
		}
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "docsub_to_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "docsub_to_date")));
		}
		echo '</td>'
		.'<td>';
		echo odbc_result($r, "dhl_number");
		echo '</td>'
		.'<td>';
		if(odbc_result($r, "dhl_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "dhl_date")));
		}
		echo '</td>';
		echo '<td>'.odbc_result($r, "payment_term").'</td>'
		.'<td>'.odbc_result($r, "payment_mode").'</td>'
		.'<td>'.odbc_result($r, "freight_term").'</td>'
		.'<td>'.odbc_result($r, "shipment_mode").'</td>'
		.'<td>'.odbc_result($r, "remarks").'</td>';
		 */
		echo '<td><input type="hidden" name="pln_goods_rdy_dt_'.odbc_result($r, "order_id").'" value="'.date("Y-m-d",strtotime(odbc_result($r, "pln_goods_rdy_date"))).'">';
		if(odbc_result($r, "pln_goods_rdy_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "pln_goods_rdy_date")));
		}
		echo   '</td>';
		echo '<td><input type="hidden" name="cnf_goods_rdy_dt_'.odbc_result($r, "order_id").'" value="'.date("Y-m-d",strtotime(odbc_result($r, "confrm_goods_rdy_date"))).'">';
		if(odbc_result($r, "confrm_goods_rdy_date")==""){
		echo "";
		}else{
		echo date("d M, Y",strtotime(odbc_result($r, "confrm_goods_rdy_date")));
		}
		echo   '</td>';
		echo '<td>'.odbc_result($r, "production_status").'</td>';
		/* echo '<td>
		<form method="POST" name="drft_inv_update" action="fnc_commercial.php">
		<input type="hidden" name="sql" value="drft_inv_update"/>
		<input type="hidden" name="order_id" value="'.odbc_result($r, "order_id").'">
		<input type="hidden" name="draft_inv_no" value="'.odbc_result($r, "draft_inv_no").'">
		<button type="submit" class="btn btn-small"><i class="fa fa-edit"></i></button>
		</form>
		</td>'; */
		echo '</tr>';
		}
		?>
	</table>
	<?php
	}else{
		echo "Shop Order Data Not Found.";
	}
	?>
	</div>
	</div>
</div><!-- col-md-8 -->
</div>
</div>
</div>
</div>
</div>
</form>
<script>
$("document").ready(function(){
	$("#shop_order_ship_info_table td").attr("nowrap",true);
	$("#drf_invoice_edit_form_submit").submit(function (event) {
		var r = confirm("Do you want to Save?");
		if (r == true) {
			var x=$(".chkbox").is("checked");
			if(x==false){
				//alert("You must have to select atlist one Shop Order.");
				//event.preventDefault();  
			} else {
				return;
			}
		}
	});
	$('.chk_boxes').click(function(){
		var chk = $(this).attr('checked')?true:false;
		$('.chkbox').attr('checked',chk);
	});
});
</script>
<?php
}



function drf_invoice_edit_form_submit_save(){
	include "admin/connection.php";
	$user_id="'".$_SESSION["SESS_MEMBER_ID"]."'";
	$update_user = "'".$_SESSION ['SESS_MEMBER_ID']."'";
	$entry_date="'".date("Y-m-d")."'";
	$update_date = "'".date('Y-m-d H:i:s')."'";
	$update_by = "'".$_SESSION ['SESS_MEMBER_ID']." ".date('Y-m-d H:i:s')."'";

	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		echo '<script>alert("Form Already submited")</script>';
		return false;
	endif;

	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	odbc_autocommit($conn_db, false);
	
	if(empty($_POST['order_id'])){
		echo '<script>alert("You did not select any SHOP ORDER.")</script>';
	}else{
		$cust_code = "'".$_POST["cust_ifscode"]."'";
		$cust_name = "'".$_POST["cust_details_name"]."'";
		$draft_inv_no ="'".$_POST["draft_inv_no"]."'";
		$draft_inv_num ="".$_POST["draft_inv_num"]."";
		$final_inv_no = "'".$_POST["final_inv_no"]."'";
		$final_inv_num = "".$_POST["final_inv_num"]."";
		$lc_status = "'".$_POST["lc_status"]."'";
		if($_POST["lc_date"]==""){
			$lc_date ="NULL";
		}else{
			$lc_date = "'".$_POST["lc_date"]."'";
		}
		$lc_value = "'".$_POST["lc_value"]."'";
		
		if($_POST["lc_latest_date"]==""){
			$lc_latest_date ="NULL";
		}else{
			$lc_latest_date = "'".$_POST["lc_latest_date"]."'";
		}
		if($_POST["booking_date_to"]==""){
			$booking_date_to ="NULL";
		}else{
			$booking_date_to ="'".$_POST["booking_date_to"]."'";
		}
		if($_POST["vessel_cut_off_date"]==""){
			$vessel_cut_off_date ="NULL";
		}else{
			$vessel_cut_off_date ="'".$_POST["vessel_cut_off_date"]."'";
		}
		$forwarder_name ="'".$_POST["forwarder_name"]."'";
		if($_POST["forwarder_apr_date"]==""){
			$forwarder_apr_date ="NULL";
		}else{
			$forwarder_apr_date ="'".$_POST["forwarder_apr_date"]."'";
		}
		if($_POST["forwarder_apr_status"]==""){
			$forwarder_apr_status ="NULL";
		}else{
			$forwarder_apr_status ="'".$_POST["forwarder_apr_status"]."'";
		}
		if($_POST["etd_origin_date"]==""){
			$etd_origin_date ="NULL";
		}else{
			$etd_origin_date ="'".$_POST["etd_origin_date"]."'";
		}
		if($_POST["eta_dest_date"]==""){
			$eta_dest_date ="NULL";
		}else{
			$eta_dest_date ="'".$_POST["eta_dest_date"]."'";
		}
		if($_POST["bl_rels_date"]==""){
			$bl_rels_date ="NULL";
		}else{
			$bl_rels_date ="'".$_POST["bl_rels_date"]."'";
		}
		if($_POST["docsub_to_date"]==""){
			$docsub_to_date ="NULL";
		}else{
			$docsub_to_date ="'".$_POST["docsub_to_date"]."'";
		}
		if($_POST["ex_factory_date"]==""){
			$ex_factory_date ="NULL";
		}else{
			$ex_factory_date ="'".$_POST["ex_factory_date"]."'";
		}
		if($_POST["dhl_date"]==""){
			$dhl_date ="NULL";
		}else{
			$dhl_date ="'".$_POST["dhl_date"]."'";
		}
		if($_POST["dhl_number"]==""){
			$dhl_number ="NULL";
		}else{
			$dhl_number ="'".$_POST["dhl_number"]."'";
		}
		$bank_name ="'".$_POST["bank_name"]."'";
		$payment_term ="'".$_POST["payment_term"]."'";
		$payment_mode ="'".$_POST["payment_mode"]."'";
		$freight_term ="'".$_POST["freight_term"]."'";
		$shipment_mode ="'".$_POST["shipment_mode"]."'";
		if($_POST["lc_no"]==""){
			$lc_no ="NULL";
		}else{
			$lc_no ="'".$_POST["lc_no"]."'";
		}
		if($_POST["remarks"]==""){
			$remarks ="NULL";
		}else{
			$remarks ="'".$_POST["remarks"]."'";
		}
		$orderid=$_POST['order_id'];
		$chk_draft_inv_no = $_POST["draft_inv_no"];
		
		//$draft_inv_num = 999999;

		foreach ($orderid as $key => $value) {
			$order_id=$value;
			$shop_order_no= return_value("tbl_order"," order_id=$order_id","shop_order_no");
			$chk = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no' AND draft_inv_no='$chk_draft_inv_no' ","order_id");
			
			$chk_dinv = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no' AND draft_inv_no='$chk_draft_inv_no'","draft_inv_no");
			
			//$curr_shipped_qty = return_value("tbl_shipment_planning_info_new"," shop_order_no='$shop_order_no'","sum([shipped_qty])");
			
			
			
			
			$total_qty = $_POST["totalqty_".$order_id];
			$ship_qty = $_POST["ship_qty_".$order_id];
			$balance_qty = $_POST["bal_qty_".$order_id];
			//$balance_qty = intval($total_qty) - intval($ship_qty);
			if(($chk!="") && ($chk_dinv!="")){
				//odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_info_history SELECT * FROM tbl_shipment_planning_info_new WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no'");
				
				$sql = "UPDATE tbl_shipment_planning_info_new SET order_id=$order_id, shop_order_no='$shop_order_no', booking_to_date=$booking_date_to, vessel_cut_off_date=$vessel_cut_off_date, forwarder_name=$forwarder_name, forwarder_apr_date=$forwarder_apr_date, forwarder_apr_status=$forwarder_apr_status, etd_origin_date=$etd_origin_date, eta_dest_date=$eta_dest_date, bl_rels_date=$bl_rels_date, docsub_to_date=$docsub_to_date, dhl_number=$dhl_number, dhl_date=$dhl_date, bank_name=$bank_name, payment_term=$payment_term, payment_mode=$payment_mode,freight_term=$freight_term,shipment_mode=$shipment_mode, draft_inv_no=$draft_inv_no, draft_inv_num=$draft_inv_num, shipped_qty=$ship_qty, balance_qty=$balance_qty, l_c_no=$lc_no, pln_exfactory_date=$ex_factory_date , last_shipment_dt=$lc_latest_date, remarks=$remarks, update_by=$update_by WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no';";
			}else{
				$sql = "INSERT INTO tbl_shipment_planning_info_new (order_id, shop_order_no, booking_to_date, vessel_cut_off_date,  forwarder_name, forwarder_apr_date, forwarder_apr_status, etd_origin_date, eta_dest_date, bl_rels_date, docsub_to_date, dhl_number, dhl_date, bank_name, payment_term, payment_mode, freight_term, shipment_mode, draft_inv_no, draft_inv_num, shipped_qty, balance_qty, l_c_no, pln_exfactory_date, last_shipment_dt, remarks, user_id, entry_date) VALUES ($order_id, '$shop_order_no', $booking_date_to, $vessel_cut_off_date, $forwarder_name, $forwarder_apr_date, $forwarder_apr_status, $etd_origin_date, $eta_dest_date, $bl_rels_date, $docsub_to_date, $dhl_number, $dhl_date, $bank_name, $payment_term, $payment_mode, $freight_term, $shipment_mode, $draft_inv_no, $draft_inv_num, $ship_qty, $balance_qty, $lc_no, $ex_factory_date, $lc_latest_date, $remarks, $user_id, $entry_date);";
			}
			odbc_exec($conn_db, $sql);
		}
		
		$chk_drinv = return_value("tbl_shipment_planning_invoice","draft_inv_no='$chk_draft_inv_no' AND active = 1","draft_inv_no");
		if($chk_drinv!=""){
			//odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_invoice_history SELECT * FROM //tbl_shipment_planning_invoice WHERE draft_inv_no='$chk_drinv'");
			
			$inv_sql = "UPDATE tbl_shipment_planning_invoice SET [cust_code]=$cust_code,[cust_name]=$cust_name,[draft_inv_no]=$draft_inv_no,[draft_inv_num]=$draft_inv_num,[final_inv_no]=$final_inv_no,[final_inv_num]=$final_inv_num,[forwarder_name]=$forwarder_name,[booking_to_date]=$booking_date_to,[payment_term]=$payment_term,[payment_mode]=$payment_mode,[l_c_no]=$lc_no,[l_c_status]=$lc_status,[l_c_date]=$lc_date,[l_c_value]=$lc_value,[l_c_latest_date]=$lc_latest_date,[forwarder_apr_status]=$forwarder_apr_status,[forwarder_apr_date]=$forwarder_apr_date,[vessel_cut_off_date]=$vessel_cut_off_date,[bank_name]=$bank_name,[freight_term]=$freight_term,[shipment_mode]=$shipment_mode,[exfactory_date]=$ex_factory_date,[etd_origin_date]=$etd_origin_date,[eta_dest_date]=$eta_dest_date,[bl_rels_date]=$bl_rels_date,[docsub_to_date]=$docsub_to_date,[dhl_number]=$dhl_number,[dhl_date]=$dhl_date,[remarks]=$remarks,[update_by]=$update_user,[update_date]=$update_date WHERE draft_inv_no='$chk_drinv'";
		}else{
			$inv_sql = "INSERT INTO tbl_shipment_planning_invoice ([cust_code],[cust_name],[draft_inv_no],[draft_inv_num],[final_inv_no],[final_inv_num],[forwarder_name],[booking_to_date],[payment_term],[payment_mode],[l_c_no],[l_c_status],[l_c_date],[l_c_value],[l_c_latest_date],[forwarder_apr_status],[forwarder_apr_date],[vessel_cut_off_date],[bank_name],[freight_term],[shipment_mode],[exfactory_date],[etd_origin_date],[eta_dest_date],[bl_rels_date],[docsub_to_date],[dhl_number],[dhl_date],[remarks],[active],[user_id],[entry_date]) VALUES ($cust_code, $cust_name, $draft_inv_no, $draft_inv_num, $final_inv_no, $final_inv_num, $forwarder_name, $booking_date_to, $payment_term, $payment_mode, $lc_no, $lc_status, $lc_date, $lc_value, $lc_latest_date, $forwarder_apr_status, $forwarder_apr_date, $vessel_cut_off_date, $bank_name, $freight_term, $shipment_mode, $ex_factory_date, $etd_origin_date, $eta_dest_date, $bl_rels_date, $docsub_to_date, $dhl_number, $dhl_date, $remarks,1, '$user_id', $entry_date)";
		}
		odbc_exec($conn_db, $inv_sql);

		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Save Successfully Complete")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail")</script>';
		}
	}
}


































/*
* Created By Mojjammal Hoque
* Date 26-09-2018
* Shop order remove from invoice
*/
function invoice_remove_search_form(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>DRAFT INVOICE INFORMATION SEARCH</h4>
				<div id="invoice_remove_form" >
					<form id="invoice_remove_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="invoice_remove_form_submit">
						<table width="100%">
							<tr>
								<th>CUSTOMER</th>
								<td>
									<select id="cust_code" name="cust_code" class="form-control" required >
										<option value="">SELECT CUSTOMER</option>
										<?php 
										$r=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");

										while (odbc_fetch_row($r)) {
										echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										} 
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th>DRAFT INVOICE NUMBER</th>
								<td>
									<select id="draft_invoice" name="draft_invoice" class="form-control" required >
										<option value="">ALL DRAFT INVOICE</option>
									</select>
								</td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
		$("document").ready(function(){
			$("#invoice_remove_form").dialog({
				height: "auto",
				width: "400px",
				modal: true,
				title: "DRAFT INVOICE SEARCH FORM",
				buttons:
				{
					"SUBMIT": function () {
						var cust_value = $("#cust_code").val();
						var draft_invoice = $("#draft_invoice").val();
						if((cust_value != "") && (draft_invoice != "")){
							$("#invoice_remove_form_submit").submit();
						} else {
							//$(this).dialog("close");
							alert ("Please Select Customer and Draft Invoice.");
						}
						
					},
					"CLOSE": function(){
						$(this).dialog("close");
					}
				}
			});
			
			$("#cust_code").change(function () {
				var val = $(this).val();
				if(val != "") {
					$.ajax({
						url:"include/fnc_commercial.php",
						type:"GET",
						data:{token:"DRAFT_INVOICE_REMOVED_BY_CUSTOMER",cust_code:val},
						success:function(result){
							if(result && result != ""){
								var resp = $.trim(result);
								$("#draft_invoice").html(resp);
							}					
						}
					});
				} else {
					$("#draft_invoice").html("<option value=''>ALL DRAFT INVOICE</option>");
				}
			});

			
			
		});
	</script>
<?php
}

function invoice_remove_form_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	$draft_invoice=$_POST['draft_invoice'];
	$chk_draft_invoice=$draft_invoice;
	$cust_code=$_POST['cust_code'];

	$cust_cond = "";
	$condition = "";

	if ($cust_code != ""){
		$condition .= " AND cust_code = '$cust_code'";
		$cust_cond .= " AND cust_code = '$cust_code' AND (draft_inv_no = '$draft_invoice' AND draft_inv_no IS NOT NULL) ";
	}
	
	if ($draft_invoice != ""){
		$condition .= " AND draft_inv_no = '$draft_invoice'";
	}
	$draft_inv_qeury = "SELECT * FROM  [tbl_shipment_planning_invoice] WHERE active = 1 $condition ORDER BY [cust_code] ASC";
	$result = odbc_exec($conn_db, $draft_inv_qeury);
?>
<form id="drf_invoice_remove_form_submit" method="POST" action="home_com.php">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="drf_invoice_remove_form_submit_save">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar"><h4>DRAFT INVOICE INFORMATION REMOVE</h4>
<div id="shipment_drf_invoice_remove_form">
	<div class="row-fluid">
		<div class="col-md-4">
			<?php
			$xy=odbc_num_rows($result);
			if($xy>0){
				while (odbc_fetch_row($result)) {
				?>
			<div class="widget">
				<div class="widget-title"><h4>Basic Stage</h4></div>
				<div class="padded" style="margin:10px;">
					<table width="100%" >
						<tr>
							<th>Draft Invoice Number</th><td><input type="hidden" name="draft_inv_no" value="<?php echo odbc_result($result, "draft_inv_no"); ?>"><?php echo odbc_result($result, "draft_inv_no"); ?></td>
						</tr>
						<tr>
							<th>Invoice Number</th><td><?php echo odbc_result($result, "final_inv_no"); ?></td>
						</tr>
						<tr>
							<th>Customer Name</th><td><?php echo odbc_result($result, "cust_name"). " "; ?>[<?php echo odbc_result($result, "cust_code"); ?>]</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="widget">
				<div class="widget-title"><h4>Pre-Booking Stage</h4></div>
				<div clas="padded" style="margin:10px;">
					<table width="100%" >
						<tr>
							<th>Forwarder Name</th><td><?php echo odbc_result($result, "forwarder_name"); ?></td>
						</tr>
						<tr>
							<th>Booking Date to Forwarder</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "booking_to_date"))); ?></td>
						</tr>
						<tr>
							<th>Payment Term</th><td><?php echo odbc_result($result, "payment_term"); ?></td>
						</tr>
						<tr>
							<th>Payment Mode</th><td><?php echo odbc_result($result, "payment_mode"); ?></td>
						</tr>
						<tr>
							<th>LC No/Contract No</th><td><?php echo odbc_result($result, "l_c_no"); ?></td>
						</tr>
						<tr>
							<th>LC Status</th><td><?php echo odbc_result($result, "l_c_status"); ?></td>
						</tr>
						<tr>
							<th>LC Date/Contract Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "l_c_date"))); ?></td>
						</tr>
						<tr>
							<th>LC Value/Contract Value</th><td><?php echo odbc_result($result, "l_c_value"); ?></td>
						</tr>
						<tr>
							<th>Latest LC Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "l_c_latest_date"))); ?></td>
						</tr>
					</table>
				</div>
			</div>					
			<div class="widget">
				<div class="widget-title"><h4>Pre-Shipment Stage</h4></div>
				<div class="padded" style="margin:10px;">
					<table width="100%" >
						<tr>
							<th>Forwarder Approval Status</th><td><?php echo odbc_result($result, "forwarder_apr_status"); ?></td>
						</tr>
						<tr>
							<th>Forwarder Approval Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "forwarder_apr_date"))); ?></td>
						</tr>
						<tr>
							<th>Vessel Cut-Off Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "vessel_cut_off_date"))); ?></td>
						</tr>
						<tr>
							<th>Bank Name</th><td><?php echo odbc_result($result, "bank_name"); ?></td>
						</tr>
						<tr>
							<th>Freight Term</th><td><?php echo odbc_result($result, "freight_term"); ?></td>
						</tr>
						<tr>
							<th>Shipment Mode</th><td><?php echo odbc_result($result, "shipment_mode"); ?></td>
						</tr>
						<tr>
							<th>Ex-factory Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "exfactory_date"))); ?></td>
						</tr>
					</table>
				</div>
			</div>
			<div class="widget">
				<div class="widget-title"><h4>Post-Shipment Stage</h4></div>
				<div class="padded" style="margin:10px;">
					<table width="100%" >
						<tr>
							<th>ETD Origin</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "etd_origin_date"))); ?></td>
						</tr>
						<tr>
							<th>ETA Destination</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "eta_dest_date"))); ?></td>
						</tr>
						<tr>
							<th>BL Released Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "bl_rels_date"))); ?></td>
						</tr>
						<tr>
							<th>Docs Submitted to Bank/Client/ Forwarder</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "docsub_to_date"))); ?></td>
						</tr>
						<tr>
							<th>DHL Number</th><td><?php echo odbc_result($result, "dhl_number"); ?></td>
						</tr>
						<tr>
							<th>DHL Date</th><td><?php echo date("Y-m-d",strtotime(odbc_result($result, "dhl_date"))); ?></td>
						</tr>
						<tr>
							<th>Remarks</th><td><?php echo odbc_result($result, "remarks"); ?></td>
						</tr>
					</table>
				</div>
			</div>
			<?php
			}
			}else{
				echo "Data Not Found.";
			}
			?>
		</div>
		<div class="col-md-8">
			<div class="widget">
				<div class="padded table-responsive" style="overflow-x:auto;">
				<?php
				$qeury="SELECT o.order_id, o.cust_name, o.shop_order_no, o.cust_po_no, o.apex_sales_part, o.cd_date, o.totalqty, s.shop_order_no shop_order, s.booking_to_date, s.vessel_cut_off_date, s.forwarder_name, s.forwarder_apr_date, s.forwarder_apr_status, s.etd_origin_date,s.eta_dest_date,s.bl_rels_date,s.docsub_to_date,s.dhl_number,s.dhl_date, s.payment_term, s.payment_mode, s.freight_term, s.shipment_mode, s.draft_inv_no, s.draft_inv_num, s.production_status, s.remarks, s.shipped_qty, s.balance_qty,s.l_c_no,s.last_shipment_dt,s.pln_exfactory_date
				FROM tbl_order o LEFT OUTER JOIN tbl_shipment_planning_info_new s on o.order_id= s.order_id 
				WHERE o.shop_order_no is not null $cust_cond ORDER BY o.shop_order_no, o.cust_code, o.cd_date";

				$r=odbc_exec($conn_db, $qeury);

				$x=odbc_num_rows($r);

				if($x>0){
				?>
				<table class="table table-condensed table-bordered table-datatable " id="shoporder_ship_info_table">
					<tr>
						<th><input type="checkbox" class="chk_boxes" label="Check All"  />Check All</th><th>Shop Order No</th><th>Apex Sales Part</th><th>Cust PO No</th><th>CD Date</th><th>Quantity</th><th>Shipped Qty</th><th>Balance</th><th>Cutoff Date</th><th>Forwarder Approval Date</th><th>Forwarder Approval Status</th><th>Booking date to Forwarder</th><th>ETD Origin Date</th><th>ETA Dest Date</th><th>BL Rel Date</th><th>Doc Sub To Date</th><th>DHL Number</th><th>DHL Date</th><th>Payment Term</th><th>Payment Mode</th><th>Freight Term</th><th>Shipment Mode</th><th>Production Status</th><th>Remarks</th>
					</tr>
					<?php
					while (odbc_fetch_row($r)) {
					echo '<tr class="delete_mem'.odbc_result($r, "order_id").'"><td><input class="chkbox" type="checkbox" name="order_id[]" value="'.odbc_result($r, "order_id").'"></td>'
					.'<td>';
					if(odbc_result($r, "shop_order")!=""){
						echo odbc_result($r, "shop_order_no");
					}else{
					echo '<span>'.odbc_result($r, "shop_order_no").'</span>';
					}
					echo   '</td>' 
					.'<td>'.odbc_result($r, "apex_sales_part").'</td>'
					.'<td>'.odbc_result($r, "cust_po_no").'</td>'
					.'<td>';
					if(odbc_result($r, "cd_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "cd_date")));
					}
					echo '</td>';
					echo '<td>';
					echo odbc_result($r, "totalqty");
					echo '</td>';
					echo '<td>';
					if((odbc_result($r, "shipped_qty") == "") or (odbc_result($r, "shipped_qty") == null)){
						echo 0;
					}else{
						echo odbc_result($r, "shipped_qty");
					}
					echo '</td>';
					echo '<td>';
					if((odbc_result($r, "balance_qty") == "") or (odbc_result($r, "balance_qty") == null)){
						echo 0;
					}else{
						echo odbc_result($r, "balance_qty");
					}
					echo '</td>';
					echo '<td>';
					if(odbc_result($r, "vessel_cut_off_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "vessel_cut_off_date")));
					}
					echo   '</td>'
					.'<td>';
					if(odbc_result($r, "forwarder_apr_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "forwarder_apr_date")));
					}
					echo '</td>'
					.'<td>'.odbc_result($r, "forwarder_apr_status").'</td>'
					.'<td>';
					if(odbc_result($r, "booking_to_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "booking_to_date")));
					}
					echo '</td>'
					.'<td>';
					if(odbc_result($r, "etd_origin_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "etd_origin_date")));
					}
					echo '</td>'
					.'<td>';
					if(odbc_result($r, "eta_dest_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "eta_dest_date")));
					}
					echo '</td>'
					.'<td>';
					if(odbc_result($r, "bl_rels_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "bl_rels_date")));
					}
					echo '</td>'
					.'<td>';
					if(odbc_result($r, "docsub_to_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "docsub_to_date")));
					}
					echo '</td>'
					.'<td>';
					echo odbc_result($r, "dhl_number");
					echo '</td>'
					.'<td>';
					if(odbc_result($r, "dhl_date")==""){
					echo "";
					}else{
					echo date("d M, Y",strtotime(odbc_result($r, "dhl_date")));
					}
					echo '</td>'
					.'<td>'.odbc_result($r, "payment_term").'</td>'
					.'<td>'.odbc_result($r, "payment_mode").'</td>'
					.'<td>'.odbc_result($r, "freight_term").'</td>'
					.'<td>'.odbc_result($r, "shipment_mode").'</td>'
					.'<td>'.odbc_result($r, "production_status").'</td>'
					.'<td>'.odbc_result($r, "remarks").'</td>';					
					echo '</tr>';
					}
					?>
				</table>
				<?php
				}else{
					echo "Shop Order Data Not Found.";
				}
				?>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>
</form>
<script>
$("document").ready(function(){
	$("#shoporder_ship_info_table td").attr("nowrap",true);
	$("#drf_invoice_remove_form_submit").submit(function (event) {
		var r = confirm("Do you want to Delete?");
		if (r == true) {
			var x=$(".chkbox").is("checked");
			if(x==false){
				//alert("You must have to select atlist one Shop Order.");
				//event.preventDefault();  
			} else {
				return;
			}
		}
	});
	$('.chk_boxes').click(function(){
		var chk = $(this).attr('checked')?true:false;
		$('.chkbox').attr('checked',chk);
	});
});
</script>
<?php
}


function drf_invoice_remove_form_submit_save(){
	include "admin/connection.php";
	$user_id="'".$_SESSION["SESS_MEMBER_ID"]."'";
	$update_user = "'".$_SESSION ['SESS_MEMBER_ID']."'";
	$entry_date="'".date("Y-m-d")."'";
	$update_date = "'".date('Y-m-d H:i:s')."'";
	$update_by = "'".$_SESSION ['SESS_MEMBER_ID']." ".date('Y-m-d H:i:s')."'";

	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		echo '<script>alert("Form Already submited")</script>';
		return false;
	endif;

	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	odbc_autocommit($conn_db, false);

	if(empty($_POST['order_id'])){
		echo '<script>alert("You did not select any SHOP ORDER.")</script>';
	}else{
		$orderid=$_POST["order_id"];
		$chk_draft_inv_no =$_POST["draft_inv_no"];
		/* $booking_date_to ="NULL";
		$vessel_cut_off_date ="NULL";
		$forwarder_name ="NULL";
		$forwarder_apr_date ="NULL";
		$forwarder_apr_status ="NULL";
		$etd_origin_date ="NULL";
		$eta_dest_date ="NULL";
		$bl_rels_date ="NULL";
		$docsub_to_date ="NULL";
		$dhl_number ="NULL";
		$dhl_date ="NULL";
		$bank_name ="NULL";
		$payment_term ="NULL";
		$payment_mode ="NULL";
		$freight_term ="NULL";
		$shipment_mode ="NULL";
		$draft_inv_no ="NULL";
		$draft_inv_num ="NULL";
		$remarks ="NULL";
		$final_inv_no ="NULL";
		$final_inv_num ="NULL";
		$lc_status ="NULL";
		$lc_date ="NULL";
		$lc_value ="NULL";
		$lc_latest_date ="NULL";
		$lc_no ="NULL";
		$cust_code ="NULL";
		$cust_name ="NULL";
		$ex_factory_date ="NULL";
		$ship_qty = "NULL";
		$balance_qty = "NULL"; */
		
		$chk_drinv = return_value("tbl_shipment_planning_invoice","draft_inv_no='$chk_draft_inv_no' AND active = 1","draft_inv_no");
		
		/* $avi_so_chk = return_value("tbl_shipment_planning_info_new","shop_order_no='$shop_order_no' AND draft_inv_no='$chk_draft_inv_no'","order_id");
		if($chk_drinv!=""){
			//odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_invoice_history SELECT * FROM tbl_shipment_planning_invoice WHERE draft_inv_no='$chk_drinv'");
			
			$inv_sql = "UPDATE tbl_shipment_planning_invoice SET [active]=0,[update_by]='$update_user',[update_date]='$update_date' WHERE draft_inv_no='$chk_drinv'";
		}
		//odbc_exec($conn_db, $inv_sql); */

		foreach ($orderid as $key => $value) {
			$order_id=$value;
			$shop_order_no = return_value("tbl_order"," order_id=$order_id","shop_order_no");
			$chk = return_value("tbl_shipment_planning_info_new","shop_order_no='$shop_order_no' AND draft_inv_no='$chk_draft_inv_no'","order_id");
			
			if($chk!=""){
				odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_info_history SELECT * FROM tbl_shipment_planning_info_new WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no'");
				
				//$sql = "UPDATE tbl_shipment_planning_info_new SET booking_to_date=$booking_date_to, vessel_cut_off_date=$vessel_cut_off_date, forwarder_name=$forwarder_name, forwarder_apr_date=$forwarder_apr_date, forwarder_apr_status=$forwarder_apr_status, etd_origin_date=$etd_origin_date, eta_dest_date=$eta_dest_date, bl_rels_date=$bl_rels_date, docsub_to_date=$docsub_to_date, dhl_number=$dhl_number, dhl_date=$dhl_date, bank_name=$bank_name, payment_term=$payment_term, payment_mode=$payment_mode,freight_term=$freight_term,shipment_mode=$shipment_mode, draft_inv_no=$draft_inv_no, draft_inv_num=$draft_inv_num, shipped_qty=$ship_qty, balance_qty=$balance_qty, l_c_no=$lc_no, pln_exfactory_date=$ex_factory_date , last_shipment_dt=$lc_latest_date, remarks=$remarks, update_by=$update_by WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no'";
				
				$sql = "DELETE FROM [tbl_shipment_planning_info_new] WHERE order_id=$chk AND draft_inv_no='$chk_draft_inv_no'";
			}
			odbc_exec($conn_db, $sql);
			
			drf_invoice_status_update($chk_drinv);
		}

		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Delete Successfully")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail")</script>';
		}
		
	}
	invoice_remove_search_form();
}

function drf_invoice_status_update($chk_drinv){
	include "admin/connection.php";
	$update_user = "'".$_SESSION ['SESS_MEMBER_ID']."'";
	$update_date = "'".date('Y-m-d H:i:s')."'";

	odbc_autocommit($conn_db, false);
	
	$avi_so_chk = return_value("tbl_shipment_planning_info_new","draft_inv_no='$chk_drinv'","order_id");
	if($avi_so_chk!=""){
		odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_invoice_history SELECT * FROM tbl_shipment_planning_invoice WHERE draft_inv_no='$chk_drinv'");
		
		$inv_sql = "UPDATE tbl_shipment_planning_invoice SET [active]=1,[update_by]=$update_user,[update_date]=$update_date WHERE draft_inv_no='$chk_drinv'";
	}else{
		odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_invoice_history SELECT * FROM tbl_shipment_planning_invoice WHERE draft_inv_no='$chk_drinv'");
		
		$inv_sql = "UPDATE tbl_shipment_planning_invoice SET [active]=0,[update_by]=$update_user,[update_date]=$update_date WHERE draft_inv_no='$chk_drinv'";
	}
	odbc_exec($conn_db, $inv_sql);
	
	if(!odbc_error()){
		odbc_commit($conn_db);
		//echo '<script>alert("Delete Successfully")</script>';
	}else{
		odbc_rollback($conn_db);
		//echo '<script>alert("Operation Fail")</script>';
	}
	
}
?>
