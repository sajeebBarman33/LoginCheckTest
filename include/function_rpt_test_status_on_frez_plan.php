<?php
/* 
View 	: Report test status on freezing plan.
author 	: Mojjammal Shah
create	: 25-10-2016 
*/
function rpt_test_status_on_frez_plan(){
	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="home.php" name="rpt_test_status_on_frez_plan">
		<input type="hidden" name="sql" value="sql_rpt_test_status_on_frez_plan">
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
			<h4>FREEZING PLAN WISE TEST STATUS</h4>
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
function sql_rpt_test_status_on_frez_plan(){
	include 'admin/connection.php';
	$dt_type = $_POST['dt_type'];
	$from_dt = $_POST['date_from'];
	$to_dt = $_POST['date_to'];
	$cust_code = $_POST["cust_code"];
	$cust_name = 'All';
	$condition='';
	$condi='';
	if($cust_code == 'All'){
		$condition = "ord.cust_code is not null";
		$condi = " cust_code is not null";
	} else {
		$condition = "ord.cust_code in ('".$cust_code."')";
		$condi = "ord.cust_code in ('".$cust_code."')";
	}
	if($dt_type == 'cd_date'){
		$condition = $condition." And ord.cd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
		$condi = $condi." And cd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} else {
		$condition = $condition." And ord.pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
		$condi = $condi." And pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	}
	?>
	<script>document.title = "FREEZING PLAN WISE TEST STATUS";</script>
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
	<h4>FREEZING PLAN WISE TEST STATUS [<i><?php if ($dt_type == 'cd_date') {echo "CD ";} else {echo "PD ";} ?>Date between : <?php echo $from_dt ." AND ". $to_dt;  ?></i>]</h4>
	</div>
	</div>
	<div class="panel">
	<div class="panel-body table-responsive">
	<?php
	/* 
	$sql_tb="
SELECT
ord.order_id,
ord.shop_order_no,
ord.cust_name,
ord.apex_sales_part,
ord.cust_item_no,
ord.cust_po_no,
ord.last,
CASE
WHEN ISNULL(r_i_r.cust_item_no, '') = '' THEN
'NO'
ELSE
'YES'
END as Proposed_Lab_Test,
r_i_r.result,
r_i_r.trf_req_date Sample_in_Lab,
r_i_r.trf_result_due_date Est_Result_Date,
r_i_r.remarks,
ord.totalqty,
CASE
WHEN ISNULL(r_i_r.request_date,'')<>'' THEN 
CASE
WHEN ISNULL(ord.pd_date,'')='' THEN
DATEDIFF(day,r_i_r.request_date,ord.cd_date) - 45
ELSE
DATEDIFF(day,r_i_r.request_date,ord.pd_date) - 45
END
END as TRTV,
r_i_r.request_date,
ord.cd_date,
ord.pd_date,
ord.rd_date RD
FROM tbl_order ord
LEFT OUTER JOIN
(SELECT rf.order_id, rf.cust_item_no,ts.sample_req_code,t.entry_date request_date, trd.result, trd.trf_req_date, trd.trf_result_due_date, trr.remarks
FROM
(
SELECT tr.order_id, o.cust_item_no FROM tbl_test_request tr
join tbl_order o ON o.order_id=tr.order_id
union all
SELECT order_id, ref_articles ref_articles FROM dbo.tbl_test_request_ref_articles
) rf
LEFT OUTER JOIN tbl_test_request t  ON rf.order_id=t.order_id
LEFT OUTER JOIN tbl_testing_sample ts ON ts.order_id=rf.order_id
LEFT OUTER JOIN tbl_test_result_status trd ON trd.sample_req_code=ts.sample_req_code
LEFT OUTER JOIN
(SELECT
DISTINCT sample_req_code,remarks
FROM
tbl_test_result_details) trr
ON trr.sample_req_code = ts.sample_req_code
WHERE rf.cust_item_no<>''
)
r_i_r ON r_i_r.cust_item_no= ord.cust_item_no  AND r_i_r.order_id=ord.order_id
WHERE
	".$condition."
ORDER BY
	ord.order_id";
	
	$sql_t="
SELECT
ord.order_id,
ord.shop_order_no,
ord.cust_name,
ord.apex_sales_part,
ord.cust_item_no,
ord.cust_po_no,
ord.last,
CASE
WHEN ISNULL(r_i_r.cust_item_no, '') = '' THEN
'NO'
ELSE
'YES'
END as Proposed_Lab_Test,
r_i_r.result,
r_i_r.trf_req_date Sample_in_Lab,
r_i_r.trf_result_due_date Est_Result_Date,
r_i_r.remarks,
ord.totalqty,
CASE
WHEN ISNULL(r_i_r.request_date,'')<>'' THEN 
CASE
WHEN ISNULL(ord.pd_date,'')='' THEN
DATEDIFF(day,r_i_r.request_date,ord.cd_date) - 45
ELSE
DATEDIFF(day,r_i_r.request_date,ord.pd_date) - 45
END
END as TRTV,
r_i_r.request_date,
ord.cd_date,
ord.pd_date,
ord.rd_date RD
FROM tbl_order ord
LEFT OUTER JOIN
(SELECT rf.order_id, rf.cust_item_no,ts.sample_req_code,t.entry_date request_date, trd.result, trd.trf_req_date, trd.trf_result_due_date, trr.remarks
FROM tbl_test_request t 
LEFT OUTER JOIN 
(
SELECT tr.order_id, o.cust_item_no FROM tbl_test_request tr
join tbl_order o ON o.order_id=tr.order_id
AND $condi 
union all
SELECT order_id, ref_articles cust_item_no FROM dbo.tbl_test_request_ref_articles
) rf
 ON rf.order_id=t.order_id
LEFT OUTER JOIN tbl_testing_sample ts ON ts.order_id=rf.order_id
LEFT OUTER JOIN tbl_test_result_status trd ON trd.sample_req_code=ts.sample_req_code
LEFT OUTER JOIN
(SELECT
DISTINCT sample_req_code,remarks
FROM
tbl_test_result_details) trr
ON trr.sample_req_code = ts.sample_req_code
WHERE rf.cust_item_no<>'' 
)
r_i_r ON r_i_r.cust_item_no= ord.cust_item_no  
WHERE
	 $condition

ORDER BY
	ord.order_id";
   */
  
  $sql_string="
  SELECT  distinct   ord.order_id, ord.shop_order_no, ord.cust_name, ord.apex_sales_part, ord.cust_item_no, ord.cust_po_no, ord.last, CASE WHEN ISNULL(r_i_r.cust_item_no, '') 
                      = '' THEN 'NO' ELSE 'YES' END AS Proposed_Lab_Test, r_i_r.result, r_i_r.trf_req_date AS Sample_in_Lab, r_i_r.trf_result_due_date AS Est_Result_Date, r_i_r.remarks, ord.totalqty, 
                      CASE WHEN ISNULL(r_i_r.request_date, '') <> '' THEN CASE WHEN ISNULL(ord.pd_date, '') = '' THEN DATEDIFF(day, r_i_r.request_date, ord.cd_date) - 45 ELSE DATEDIFF(day, r_i_r.request_date, 
                      ord.pd_date) - 45 END END AS TRTV, r_i_r.request_date, ord.cd_date, ord.pd_date, ord.rd_date AS RD, r_i_r.[status] 
FROM         tbl_order AS ord LEFT OUTER JOIN
                          (SELECT     rf.order_id, rf.cust_item_no, odr.ord_season, odr.ord_season_year, t.[status], ts.sample_req_code, t.entry_date AS request_date, trd.result, trd.trf_req_date, trd.trf_result_due_date, 
                                                   trr.remarks
                            FROM          tbl_test_request AS t LEFT OUTER JOIN
                                                       (SELECT     tr.order_id, o.cust_item_no
                                                         FROM          tbl_test_request AS tr INNER JOIN
                                                                                tbl_order AS o ON o.order_id = tr.order_id
                                                         UNION ALL
                                                         SELECT     order_id, ref_articles AS cust_item_no
                                                         FROM         tbl_test_request_ref_articles) AS rf ON rf.order_id = t.order_id LEFT OUTER JOIN
                                                   tbl_testing_sample AS ts ON ts.order_id = rf.order_id LEFT OUTER JOIN
                                                   tbl_test_result_status AS trd ON trd.sample_req_code = ts.sample_req_code LEFT OUTER JOIN
                                                       (SELECT DISTINCT sample_req_code, remarks
                                                         FROM          tbl_test_result_details) AS trr ON trr.sample_req_code = ts.sample_req_code LEFT OUTER JOIN
                                                   tbl_order AS odr ON odr.order_id = t.order_id
                            WHERE      (rf.cust_item_no <> '')) AS r_i_r ON r_i_r.cust_item_no = ord.cust_item_no AND ord.ord_season = r_i_r.ord_season AND ord.ord_season_year = r_i_r.ord_season_year
WHERE  ord.order_status=1 AND     $condition 
ORDER BY ord.order_id
  ";
  
	$rs_fps = odbc_exec($conn_db,$sql_string);		
	if($rs_fps){
		echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
			<thead>
				<tr>
					<th class="alert alert-success">Order ID</th>
					<th class="alert alert-success">Shop Order</th>
					<th class="alert alert-success">Customer Name</th>
					<th class="alert alert-success">Apex Article</th>
					<th class="alert alert-success">Customer Item</th>
					<th class="alert alert-success">Customer<br/>PO.No</th>
					<th class="alert alert-success">Last</th>
					<th class="alert alert-info">Proposed Lab Test</th>
					<th class="alert alert-info">Report<br/>Status</th>
					<th class="alert alert-info">Sample in Lab</th>
					<th class="alert alert-info">Est. Result Date</th>
					<th class="alert alert-success">Remarks</th>
					<th class="alert alert-success">Quantity</th>
					<th class="alert alert-info">TRTV</th>
					<!-- <th class="alert alert-warning">Req Date</th> -->
					<th class="alert alert-warning">CD Date</th>
					<th class="alert alert-warning">PD Date</th>
					<th class="alert alert-warning">RD Date</th>
					<th class="alert alert-warning">Status</th>
					
				</tr>
			</thead>
		<tbody>';
		$array=fetch2DArray($rs_fps);
		//echo "<pre>";
		//print_r($array);
		//echo "</pre>";
		if (is_array($array) > 0){
		foreach($array as $key => $value){
			$order_id = $value["ORDER_ID"];
			$shop_order = $value["SHOP_ORDER_NO"];
			$cust_name = $value["CUST_NAME"];
			$apex_sales_part = $value["APEX_SALES_PART"];
			$cust_item_no = $value["CUST_ITEM_NO"];
			$cust_po_no = $value["CUST_PO_NO"];
			$last = $value["LAST"];
			$PLT = $value["PROPOSED_LAB_TEST"];
			$RS = $value["RESULT"];
			$SIL = $value["SAMPLE_IN_LAB"];
			$ERD = $value["EST_RESULT_DATE"];
			$Remarks = $value["REMARKS"];
			$Quantity = $value["TOTALQTY"];
			$TRTV = $value["TRTV"];
			$req_date = $value["REQUEST_DATE"];
			$cd_date = $value["CD_DATE"];
			$pd_date = $value["PD_DATE"];
			$RD = $value["RD"];
			$status = $value["STATUS"];
			
			echo '<tr class="row_order">		
			<td>'.$order_id.'</td>
			<td>'.$shop_order.'</td>
			<td>'.$cust_name.'</td>
			<td>'.$apex_sales_part.'</td>
			<td>'.$cust_item_no.'</td>
			<td>'.$cust_po_no.'</td>
			<td>'.$last.'</td>
			<td>'.$PLT.'</td>
			<td>'.$RS.'</td>
			<td>'.$SIL.'</td>
			<td>'.$ERD.'</td>
			<td>'.$Remarks.'</td>
			<td>'.$Quantity.'</td>
			<td>'.$TRTV.'</td>
			<!-- <td>'.$req_date.'</td> -->
			<td>'.$cd_date.'</td>
			<td>'.$pd_date.'</td>
			<td>'.$RD.'</td>
			<td>' . $status . '</td>';
			echo '</tr>';
		}
	}
	}
	echo '</tbody></table>';
	echo '</div></div></div>';
}
?>