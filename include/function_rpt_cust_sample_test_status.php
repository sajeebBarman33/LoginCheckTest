<?php
/* 
View 	: Customer wise sample and Test status.
author 	: M.S. Mojjammal Hoque
create	: 01-11-2016 
*/
function rpt_cust_sample_test_status(){
	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="home.php" name="rpt_cust_sample_test_status">
		<input type="hidden" name="sql" value="sql_rpt_cust_sample_test_status">
		<div class="sidebar">
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			</ul>
		</div>
	<div class="main-area">
	<div class="table-content">
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4>CUSTOMER WISE SAMPLE AND TEST STATUS</h4>
		</div>
	</div>
	<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">
				<div class="widget">
					<div class="widget-title">
						<h4>Select Date Range</h4>
					</div>
					<div class="padded">
						<table class="report">
							<tr>
								<td>Date Type :</td>
								<td><input type="radio" name="dt_type"  class="" value="cd_date" checked="checked"/> CD Date
								<input type="radio" name="dt_type"  class="" value="pd_date" /> PD Date
								</td>
							</tr>
							<tr>
								<td>Date From :</td>
								<td><input type="text" name="date_from"  class="datepicker" placeholder="Start Date" /></td>
							</tr>
							<tr>
								<td>Date To :</td>
								<td><input type="text" name="date_to" class="datepicker" placeholder="End Date"  /></td>
							</tr>
							<tr>
								<td>Customer :</td>
								<td>
									<select class="input-big" required="required" id="cust" name="cust_code" >
									<option value="All">All</option> 
									<?php
									if($_SESSION["SESS_PREVELIGE"]=="admin"){
										$sql="SELECT * FROM tbl_customer ORDER BY cust_name ASC";
									} else {
										//$sql="SELECT * FROM tbl_customer WHERE IM_responsable IN('$user_id') ORDER BY cust_name ASC";
										$sql="SELECT * FROM tbl_customer ORDER BY cust_name ASC";
									}
									$rs = odbc_exec($conn_db,$sql);
									if(!$rs){
										exit("Error in SQL".$rs);
									}
									while (odbc_fetch_row($rs)) {
										$sl = odbc_result($rs,"sl");
										$cust_code = odbc_result($rs,"cust_code");
										$cust_name = odbc_result($rs,"cust_name");
										echo '<option value="'.$cust_code.'">'.$cust_name.'</option>';			
									}
									?>
									</select>
								</td>
							</tr>
							<tr>							
								<td><button type="submit">Submit</button></td>		
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
	</form>
<?php
}
function sql_rpt_cust_sample_test_status(){
	include 'admin/connection.php';
	$dt_type = $_POST['dt_type'];
	//$from_dt = '2016-07-01';
	//$to_dt = '2016-07-30';
	$from_dt = $_POST['date_from'];
	$to_dt = $_POST['date_to'];
	$cust_code = $_POST["cust_code"];
	$cust_name = 'All';
	$condition='';
	if($cust_code == 'All'){
		$condition = "ord.cust_code is not null";
	} else {
		$condition = "ord.cust_code in ('".$cust_code."')";
	}
	if($dt_type == 'cd_date'){
		$condition = $condition." And ord.cd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} else {
		$condition = $condition." And ord.pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	}
	?>
	<script>document.title = "CUSTOMER WISE SAMPLE AND TEST STATUS";</script>
	<div class="sidebar">
	<ul>
	<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
	<li>
	<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
	</li>
	</ul>
	</div>
	<div class="main-area">
	<div class="table-content">
	<div class="headerbar">
	<div style="padding:1px;" class="navbar">
	<h4>CUSTOMER WISE SAMPLE AND TEST STATUS [<i><?php if ($dt_type == 'cd_date') {echo "CD ";} else {echo "PD ";} ?>Date between : <?php echo $from_dt ." and ". $to_dt;  ?></i>]</h4>
	</div>
	</div>
	<div class="panel">
	<div class="panel-body table-responsive">
	<?php
	
	$sql_tb="SELECT
	trs.sample_req_code SRC
	,ord.order_id
	,ord.shop_order_no
	,ord.cust_name
	,ord.apex_sales_part
	,ord.cust_item_no
	,ts.sample_req_date TSRD
	,ts.sample_delivey_date TSAD
	,tr.status TSS
	,trs.trf_req_date TRF
	,trs.trf_result_due_date ERD
	,trs.result_date RD
	,trs.test_result_no REPORT
	,trs.result RESULT
	,trd.remarks REMARK
	FROM tbl_test_request tr
	LEFT OUTER JOIN tbl_testing_sample ts
	on ts.order_id = tr.order_id
	LEFT OUTER JOIN tbl_order ord
	on ord.order_id = tr.order_id
	LEFT OUTER JOIN tbl_test_result_status trs
	on ts.sample_req_code = trs.sample_req_code
	LEFT OUTER JOIN
	(SELECT distinct sample_req_code, remarks
	FROM tbl_test_result_details) trd
	on trs.sample_req_code = trd.sample_req_code
	
	WHERE
	  ".$condition."
	ORDER BY
	  ord.order_id";
  
	$rs_fps = odbc_exec($conn_db,$sql_tb);		
	if($rs_fps){
		echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
			<thead>
				<tr>
					<!-- <th class="alert alert-success">Sam. Req Code</th> -->
					<th class="alert alert-success">Order ID</th>
					<th class="alert alert-success">Shop Order</th>
					<th class="alert alert-success">Cust. Name</th>
					<th class="alert alert-success">Apex Article</th>
					<th class="alert alert-success">Customer Item</th>
					<th class="alert alert-info">Test Sam. Req. Date</th>
					<th class="alert alert-info">Test Sam. Ask. Delivery</th>
					<th class="alert alert-info">Test Sam. Status</th>
					<th class="alert alert-info">TRF Date</th>
					<th class="alert alert-info">Est. Result Date</th>
					<th class="alert alert-info">Result Date</th>
					<th class="alert alert-success">Report#</th>
					<th class="alert alert-success">Result</th>
					<th class="alert alert-warning">Remarks</th>
				</tr>
			</thead>
		<tbody>';
		$array=fetch2DArray($rs_fps);
		//print_r($array);
		foreach($array as $key => $value){
			$SRC = $value["SRC"];
			$order_id = $value["ORDER_ID"];
			$shop_order = $value["SHOP_ORDER_NO"];
			$cust_name = $value["CUST_NAME"];
			$apex_sales_part = $value["APEX_SALES_PART"];
			$cust_item_no = $value["CUST_ITEM_NO"];
			$TSRD = $value["TSRD"];
			$TSAD = $value["TSAD"];
			$TSS = $value["TSS"];
			$TRF = $value["TRF"];
			$ERD = $value["ERD"];
			$RD = $value["RD"];
			$REPORT = $value["REPORT"];
			$RESULT = $value["RESULT"];
			$REMARK = $value["REMARK"];
			echo '<tr class="row_order">
			<td>'.$order_id.'</td>
			<td>'.$shop_order.'</td>
			<td>'.$cust_name.'</td>
			<td>'.$apex_sales_part.'</td>
			<td>'.$cust_item_no.'</td>
			<td>'.$TSRD.'</td>
			<td>'.$TSAD.'</td>
			<td>'.$TSS.'</td>
			<td>'.$TRF.'</td>
			<td>'.$ERD.'</td>
			<td>'.$RD.'</td>
			<td>'.$REPORT.'</td>
			<td>'.$RESULT.'</td>
			<td>'.$REMARK.'</td>';
			echo '</tr>';
		}
	}
	echo '</tbody></table>';
	echo '</div></div></div>';
}
?>