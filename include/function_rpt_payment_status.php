<?php
/* 
View 	: Customer wise sample and Test status.
author 	: Shah Mojjammal Hoque
create	: 01-11-2016 
*/
function rpt_payment_status(){
	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="home.php" name="rpt_payment_status">
		<input type="hidden" name="sql" value="sql_rpt_payment_status">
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
			<h4>PAYMENT STATUS</h4>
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
								<td>
								<input type="radio" name="dt_type"  class="" value="cd_date" checked="checked"/> CD Date
								<input type="radio" name="dt_type"  class="" value="pd_date" /> PD Date
								<input type="radio" name="dt_type"  class="" value="inv_send_date" /> Invoice Send Date
								<input type="radio" name="dt_type"  class="" value="inv_rec_date" /> Invoice Received Date
								</td>
							</tr>
							<tr>
								<td>Date From :</td>
								<td><input type="text" name="date_from"  class="datepicker" placeholder="Start Date" required/></td>
							</tr>
							<tr>
								<td>Date To :</td>
								<td><input type="text" name="date_to" class="datepicker" placeholder="End Date" required /></td>
							</tr>
							<tr>
								<td>Customer :</td>
								<td>
									<select class="input-big" required="required" id="cust" name="cust_code" >
									<option value="All">All Customer</option> 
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
								<td>Lab Name:</td>
								<td>
									<select class="input-big" required="required" id="lab_name" name="lab_name" >
									<option value="lab">All Lab</option> 
									<?php
									if($_SESSION["SESS_PREVELIGE"]=="admin"){
										$sqls="SELECT * FROM tbl_testing_lab ORDER BY lab_name ASC";
									} else {
										//$sqls="SELECT * FROM tbl_testing_lab WHERE IM_responsable IN('$user_id') ORDER BY lab_name ASC";
										$sqls="SELECT * FROM tbl_testing_lab ORDER BY lab_name ASC";
									}
									$rsl = odbc_exec($conn_db,$sqls);
									if(!$rsl){
										exit("Error in SQL".$rsl);
									}
									while (odbc_fetch_row($rsl)) {
										//$sl = odbc_result($rsl,"sl");
										//$lab_code = odbc_result($rsl,"lab_code");
										$lab_name = odbc_result($rsl,"lab_name");
										echo '<option value="'.$lab_name.'">'.$lab_name.'</option>';			
									}
									?>
									</select>
								</td>
							</tr>
							<tr>
								<td>Report No:</td>
								<td><input type="text" name="report_no" class="input-big" placeholder="Report No" /></td>
							</tr>
							<tr>
								<td>Invice No:</td>
								<td><input type="text" name="invice_no" class="input-big" placeholder="Invice No" /></td>
							</tr>
							<tr>
								<td>Season :</td>
								<td><select class="input-mini" name="season" id="season">
										<option></option>
										<option value="SS">SS</option>
										<option value="AW">AW</option>
									</select>
									<select class="input-mini" name="season_year" id="season_year">
										<option></option>
										<?php
										$i = date("y") - 4;
										$j = date("y") + 2;
										for ($i; $i < ($j); $i++) {
											echo '<option value="' . $i . '">' . $i . '</option>';
										}
										?>
									</select>
								</td>
							</tr>
							<tr><td><input type="radio" name="output" value="html" checked>Tablular View</td><td><input type="radio" name="output" value="pdf">PDF View</td></tr>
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
function sql_rpt_payment_status(){
	include 'admin/connection.php';
	$dt_type = $_POST['dt_type'];
	$from_dt = $_POST['date_from'];
	$to_dt = $_POST['date_to'];
	$cust_code = $_POST['cust_code'];
	$lab_name = $_POST['lab_name'];
	$report_no = $_POST['report_no'];
	$invice_no = $_POST['invice_no'];
	$season = $_POST['season'];
	$season_year = $_POST['season_year'];
	//$cust_name = 'All';
	$condition='';
	$cr_condition='';

	if($cust_code == 'All'){
		$condition = "tbl_order.cust_code IS NOT null";
	} else {
		$condition = "tbl_order.cust_code IN ('".$cust_code."')";
	}
	if($lab_name == 'lab'){
		$condition = $condition;
	} else {
		$condition = $condition." AND tbl_test_request.test_lab IN ('".$lab_name."')";
		$cr_condition.= " AND veiw_test_selftest_approval_union.test_lab IN('".$lab_name."')";
	}
	if($report_no == ''){
		$condition = $condition;
	} else {
		$condition = $condition." AND tbl_test_result_status.test_result_no IN ('".$report_no."')";
		$cr_condition.="AND veiw_test_selftest_approval_union.test_result_no in ('".$report_no."')";
	}
	if($invice_no == ''){
		$condition = $condition;
	} else {
		$condition = $condition." AND tbl_test_result_status.invoice_no IN ('".$invice_no."')";
		$cr_condition.=" AND veiw_test_selftest_approval_union.invoice_no in('".$invice_no."')";
	}
	if($season == ''){
		$condition = $condition;
	} else {
		$condition = $condition." AND tbl_order.ord_season IN ('".$season."')";
		$cr_condition.=" AND veiw_test_selftest_approval_union.ord_seasonIN ('".$season."')";
	}
	if($season_year == ''){
		$condition = $condition;
	} else {
		$condition = $condition." AND tbl_order.ord_season_year IN ('".$season_year."')";
		$cr_condition.=" AND veiw_test_selftest_approval_union.ord_season_year in('".$season_year."')";
	}
	if($dt_type == 'cd_date'){
		$condition = $condition." AND tbl_order.cd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
		$cr_condition.=" AND view_test_trf_sample_ref_article.cd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} elseif($dt_type == 'pd_date') {
		$condition = $condition." AND tbl_order.pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
		$cr_condition.=" AND view_test_trf_sample_ref_article.pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} elseif($dt_type == 'inv_send_date') {
		$condition = $condition." AND tbl_test_result_status.inv_send_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
		$cr_condition.=" AND veiw_test_selftest_approval_union.inv_send_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} else{
		$condition = $condition." AND tbl_test_result_status.inv_rec_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
		$cr_condition.=" AND veiw_test_selftest_approval_union.inv_rec_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	}



	if($_POST["output"]=="html"){

	?>
	<script>document.title = "TEST PAYMENT STATUS";</script>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br />loading..</div>
			</li>
		</ul>
	</div>
	<div class="main-area">
	<div class="table-content">
	<div class="headerbar">
		<div style="padding:1px;" class="navbar">
			<h4>PAYMENT STATUS [<i><?php if ($dt_type == 'cd_date') {echo "CD ";} elseif ($dt_type == 'pd_date') {echo "PD ";} elseif ($dt_type == 'inv_send_date') {echo "Inv. Send ";} elseif ($dt_type == 'inv_rec_date') {echo "Inv. Reci. ";} ?>Date between : <?php echo $from_dt ." and ". $to_dt;  ?></i>]</h4>
		</div>
	</div>
	<div class="panel">
		<div class="panel-heding">
		</div>
	<div class="panel-body table-responsive">
	<?php
	$sql_tb="SELECT
		tbl_test_result_status.invoice_no,
		tbl_test_result_status.test_result_no,
		tbl_test_result_status.inv_send_date,
		tbl_test_result_status.inv_rec_date,
		tbl_test_result_status.invoice_value,
		tbl_test_result_status.inv_currency,
		tbl_test_result_status.payment_status,
		tbl_test_result_status.inv_payment_date,
		tbl_test_result_status.sample_req_code,
		tbl_order.cust_name,
		tbl_order.cust_item_no,
		tbl_test_request.test_lab
	FROM
		tbl_test_result_status INNER JOIN
		tbl_testing_sample
	ON tbl_test_result_status.sample_req_code =
		tbl_testing_sample.sample_req_code INNER JOIN
		tbl_order
	ON tbl_testing_sample.order_id = tbl_order.order_id INNER JOIN
		tbl_test_request
	ON tbl_order.order_id = tbl_test_request.order_id AND tbl_testing_sample.order_id = tbl_test_request.order_id
	WHERE
	  ".$condition." AND tbl_test_result_status.payment_status IS NOT null
	ORDER BY
	  tbl_order.order_id";
	$rs_fps = odbc_exec($conn_db,$sql_tb);		
	if($rs_fps){
		echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
			<thead>
				<tr>
					<th class="alert alert-success">Test Lab Name</th>
					<th class="alert alert-success">Report Number</th>
					<th class="alert alert-success">Invoice Number</th>
					<th class="alert alert-success">Inv. Sent Date</th>
					<th class="alert alert-success">Inv. Received Date</th>
					<th class="alert alert-success">Inv. Value</th>
					<th class="alert alert-success">Currency</th>
					<th class="alert alert-success">Payment Status</th>
					<th class="alert alert-success">Inv. Payment Date</th>
					<th class="alert alert-info">Cust. Name</th>
					<th class="alert alert-info">Customer Item</th>
					<th class="alert alert-warning">Sample Req Code</th>
				</tr>
			</thead>
		<tbody>';
		$array = fetch2DArray($rs_fps);
		
		if (is_array($array) > 0){
		//print_r($array);
		foreach($array as $key => $value){
			$repLab = $value["TEST_LAB"];
			$repNum = $value["TEST_RESULT_NO"];
			$invNum = $value["INVOICE_NO"];
			$invSDate = $value["INV_SEND_DATE"];
			$invRDate = $value["INV_REC_DATE"];
			$invValue = $value["INVOICE_VALUE"];
			$currency = $value["INV_CURRENCY"];
			$payStatus = $value["PAYMENT_STATUS"];
			$invPDate = $value["INV_PAYMENT_DATE"];
			$custName = $value["CUST_NAME"];
			$custItem = $value["CUST_ITEM_NO"];
			$samReqCode = $value["SAMPLE_REQ_CODE"];
			echo '<tr class="row_order">		
			<td>'.$repLab.'</td>
			<td>'.$repNum.'</td>
			<td>'.$invNum.'</td>
			<td>'.$invSDate.'</td>
			<td>'.$invRDate.'</td>
			<td>'.$invValue.'</td>
			<td>'.$currency.'</td>
			<td>'.$payStatus.'</td>
			<td>'.$invPDate.'</td>
			<td>'.$custName.'</td>
			<td>'.$custItem.'</td>
			<td>'.$samReqCode.'</td>';
			echo '</tr>';
		}
	}
	}
	echo '</tbody></table>';
	echo '</div></div></div>';


	}
	else{

		$title = getcwd();
		$daterange="";

        $filename = 'cr_payment_status_report';

        $sql=" SELECT  tbl_order.ord_season_year, tbl_order.ord_season, tbl_test_request.test_lab, tbl_test_request.package_code, tbl_test_result_status.test_result_no, tbl_test_result_status.sample_req_code, tbl_test_result_status.result, tbl_order_for_season_customer_order_qty.totalqty, tbl_order_for_season_customer_order_qty.price, tbl_test_request.ref_articles, tbl_customer.apex_code, tbl_test_result_status.invoice_no, tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency, tbl_test_result_status.inv_rec_date, tbl_test_result_status.inv_send_date, tbl_test_result_status.payment_status, tbl_order.currency, tbl_test_result_status.inv_payment_date, tbl_order.cust_item_no
 FROM   {oj ((((tbl_test_result_status tbl_test_result_status 
 LEFT OUTER JOIN tbl_testing_sample tbl_testing_sample ON tbl_test_result_status.sample_req_code=tbl_testing_sample.sample_req_code) 
 LEFT OUTER JOIN tbl_order tbl_order ON tbl_testing_sample.order_id=tbl_order.order_id) 
 LEFT OUTER JOIN tbl_test_request tbl_test_request ON (tbl_testing_sample.order_id=tbl_test_request.order_id) AND (tbl_order.order_id=tbl_test_request.order_id)) 
 LEFT OUTER JOIN view_ref_article_union view_ref_article_union ON view_ref_article_union.order_id=tbl_testing_sample.order_id
 LEFT OUTER JOIN tbl_order tbl_order_for_season_customer_order_qty ON (tbl_order.ord_season=tbl_order_for_season_customer_order_qty.ord_season) AND (tbl_order.ord_season_year=tbl_order_for_season_customer_order_qty.ord_season_year)
 AND tbl_order_for_season_customer_order_qty.cust_item_no=view_ref_article_union.ref_articles) 
 
 LEFT OUTER JOIN tbl_customer tbl_customer ON tbl_order.cust_code=tbl_customer.cust_code}
 WHERE 
 $condition AND tbl_order.order_status=1
 ORDER BY tbl_order.ord_season_year, tbl_order.ord_season, tbl_test_request.test_lab, tbl_test_request.package_code, tbl_test_result_status.test_result_no, tbl_test_result_status.sample_req_code, tbl_customer.apex_code, tbl_test_result_status.result";
 
 $sql=" SELECT tbl_order.ord_season_year, tbl_order.ord_season, tbl_test_request.test_lab, tbl_test_request.package_code, tbl_test_result_status.test_result_no, tbl_test_result_status.sample_req_code, tbl_test_result_status.result, tbl_test_request.ref_articles, tbl_customer.apex_code, tbl_test_result_status.invoice_no, tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency, tbl_test_result_status.inv_rec_date, tbl_test_result_status.inv_send_date, tbl_test_result_status.payment_status, tbl_order.currency, tbl_test_result_status.inv_payment_date, tbl_order.cust_item_no, view_test_report_wise_FOB_qty_cost.totalqty
 FROM   {oj ((((tbl_test_result_status tbl_test_result_status LEFT OUTER JOIN tbl_testing_sample tbl_testing_sample ON tbl_test_result_status.sample_req_code=tbl_testing_sample.sample_req_code) LEFT OUTER JOIN view_test_report_wise_FOB_qty_cost view_test_report_wise_FOB_qty_cost ON tbl_test_result_status.test_result_no=view_test_report_wise_FOB_qty_cost.test_result_no) LEFT OUTER JOIN tbl_order tbl_order ON tbl_testing_sample.order_id=tbl_order.order_id) LEFT OUTER JOIN tbl_test_request tbl_test_request ON (tbl_testing_sample.order_id=tbl_test_request.order_id) AND (tbl_order.order_id=tbl_test_request.order_id)) LEFT OUTER JOIN tbl_customer tbl_customer ON tbl_order.cust_code=tbl_customer.cust_code}
 WHERE 
 $condition AND tbl_order.order_status=1
 ORDER BY tbl_order.ord_season_year, tbl_order.ord_season, tbl_test_request.test_lab, tbl_test_request.package_code, tbl_test_result_status.test_result_no, tbl_test_result_status.sample_req_code, tbl_customer.apex_code, tbl_test_result_status.result";


 $sql=" SELECT tbl_order.ord_season_year, tbl_order.ord_season, tbl_test_request.test_lab, tbl_test_result_status.test_result_no, tbl_test_result_status.sample_req_code, tbl_test_result_status.result, tbl_test_request.ref_articles, tbl_customer.apex_code, tbl_test_result_status.invoice_no, tbl_test_result_status.invoice_value, tbl_test_result_status.inv_currency, tbl_test_result_status.inv_rec_date, tbl_test_result_status.inv_send_date, tbl_test_result_status.payment_status, tbl_order.currency, tbl_test_result_status.inv_payment_date, tbl_order.cust_item_no, view_test_report_wise_FOB_qty_cost.totalqty, view_test_report_wise_FOB_qty_cost.cost, tbl_testing_sample.package_code
 FROM   {oj ((((tbl_test_result_status tbl_test_result_status LEFT OUTER JOIN tbl_testing_sample tbl_testing_sample ON tbl_test_result_status.sample_req_code=tbl_testing_sample.sample_req_code) LEFT OUTER JOIN view_test_report_wise_FOB_qty_cost view_test_report_wise_FOB_qty_cost ON tbl_test_result_status.test_result_no=view_test_report_wise_FOB_qty_cost.test_result_no) LEFT OUTER JOIN tbl_order tbl_order ON tbl_testing_sample.order_id=tbl_order.order_id) LEFT OUTER JOIN tbl_test_request tbl_test_request ON (tbl_testing_sample.order_id=tbl_test_request.order_id) AND (tbl_order.order_id=tbl_test_request.order_id)) LEFT OUTER JOIN tbl_customer tbl_customer ON tbl_order.cust_code=tbl_customer.cust_code}
  WHERE 
 $condition AND tbl_order.order_status=1
 ORDER BY tbl_order.ord_season_year, tbl_order.ord_season, tbl_test_request.test_lab, tbl_test_result_status.test_result_no, tbl_test_result_status.sample_req_code, tbl_customer.apex_code, tbl_test_result_status.result";
 
 

$new_qry=" SELECT veiw_test_selftest_approval_union.package_code, veiw_test_selftest_approval_union.totalqty, veiw_test_selftest_approval_union.cost, veiw_test_selftest_approval_union.currency, veiw_test_selftest_approval_union.invoice_no, veiw_test_selftest_approval_union.invoice_value, veiw_test_selftest_approval_union.inv_currency, veiw_test_selftest_approval_union.inv_rec_date, veiw_test_selftest_approval_union.inv_send_date, veiw_test_selftest_approval_union.payment_status, veiw_test_selftest_approval_union.ord_season_year, veiw_test_selftest_approval_union.ord_season, veiw_test_selftest_approval_union.test_lab, veiw_test_selftest_approval_union.test_result_no, veiw_test_selftest_approval_union.Test_type, view_test_trf_sample_ref_article.trf_no, view_test_trf_sample_ref_article.sample_req_code, view_test_trf_sample_ref_article.cust_item_no, view_test_trf_sample_ref_article.ref_articles, view_test_trf_sample_ref_article.cust_name, view_test_trf_sample_ref_article.result
 FROM   {oj AFLDB.dbo.veiw_test_selftest_approval_union veiw_test_selftest_approval_union LEFT OUTER JOIN AFLDB.dbo.view_test_trf_sample_ref_article view_test_trf_sample_ref_article ON (veiw_test_selftest_approval_union.Test_type=view_test_trf_sample_ref_article.test_type) AND (veiw_test_selftest_approval_union.test_result_no=view_test_trf_sample_ref_article.test_result_no)}
  WHERE veiw_test_selftest_approval_union.test_result_no<>'' $cr_condition
 ORDER BY veiw_test_selftest_approval_union.Test_type, veiw_test_selftest_approval_union.ord_season_year, veiw_test_selftest_approval_union.ord_season, veiw_test_selftest_approval_union.test_lab, veiw_test_selftest_approval_union.test_result_no";

$filename="cr_test_payment_status";

        crystalreport($filename, $new_qry, $title, $daterange, "");
	}
}
?>