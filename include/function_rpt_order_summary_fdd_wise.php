<?php
/**
*  order summary Report
Functions
	1. fdd_order_summary
	2. 
*/

function fdd_order_summary(){


	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="order_summary">
		<input type="hidden" name="sql" value="sql_order_summary_fdd">
		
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
				<h4>Planned Delivery Date Range wise Summary </h4>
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
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" placeholder="yyyy-mm-dd" />
								</td>
								<td>
								<input type="radio" name="report_type" value="table" checked="checked"> Table </input>
								</td>
								</tr>
								
							<tr>
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker" placeholder="yyyy-mm-dd"  />
								</td>
								<td>
								<input type="radio" name="report_type" value="pdf"> PDF </input>
								</td>
								</tr>
								
								<tr><td> CUSTOMER</td><td>
								 <SELECT class="input-big" required="required" id="cust" name="cust_code" >
								<option value="All">All</option> 
								<?php
									
									if($_SESSION["SESS_PREVELIGE"]=="admin"){
									
									$sql="SELECT * FROM tbl_customer order by cust_code";
									
									}else{
									$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_code";			
									}
									
									
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
											while (odbc_fetch_row($rs))
											{
												$sl=odbc_result($rs,"sl");
												$cust_code=odbc_result($rs,"cust_code");
												$cust_name=odbc_result($rs,"cust_name");
												
												echo '<option value="'.$cust_code.'">'.$cust_name.'</option>';			
											}
											
								?>
								
								</select></td></tr>
							
								<tr>
									<td>
									<button type="submit"> Submit </button>
									</td>
									
								</tr>
							</table>

						</div>
					</div>
				</div>
				
			</div>
		
		</form>
		<?php

}

function fdd_order_summary_result() {
	include ('admin/connection.php');
	
	$from = $_POST ['date_from'];
	$to = $_POST ['date_to'];
	$cust_code = $_POST ["cust_code"];
	$cust_name = 'All';
	$condition = '';
	if ($cust_code == 'All') {
		$condition = '';
	} else {
		$condition = "AND cust_code in('$cust_code')";
	}
	
	$type = $_POST ['report_type'];
	
	if ($type == "table") {
		
		$sql = "SELECT om.*, s.pd, s.group_no, s.release_status as bom_status, s.specsheetstatus
		, s.sample_order_no,  s.sample_cat, s.sample_delivery_date,s.dispatch_date, s.approval, s.sample_cat_status sample_availability
	  FROM [tbl_released_order_om] om
	  inner join view_im_order_with_sample s on om.order_id=s.order_id
	  WHERE om.order_status=1 and om.[pd_date] BETWEEN '$from' AND '$to' ";
		$sql .= $condition;
		
		$rs = odbc_exec ( $conn_db, $sql );
		if (! $rs) {
			exit ( "Error in SQL" . $rs );
		}
		
		$count = odbc_num_rows ( $rs );
		if ($count < 1) {
			echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
		} else {
			echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
			?>

<a href="#"><img alt="" src="images/excel.png" title="Export ot Excel"
	onclick="tableToExcel('order_summary', 'Order Summary')"></a>



</div>

<div class="padded">

	<table class='table table-bordered report ' id='order_summary'>
		<tr>
			<h4>Planned Delivery Date between <?php echo $from ." and ". $to; ?> </h4>
		</tr>
		<tr>

			<th width='70px'>CD Date</th>
			<th width='70px'>PD Date</th>
			<th width='70px'>RD Date</th>
			<th>Shop Order</th>
			<th>Cust. Name</th>
			<th>Customer Po.No</th>
			<th>Customer Item</th>
			<th>Quantity</th>
			<th>Spec Status</th>
			<th>Group No</th>
			<th>Apex Article</th>
			<th>Last</th>
			<th>PD</th>
			<th>sample order no</th>
			<th>sample category</th>
			<th>sample delivery date</th>
			<th>sample dispatch date</th>
			<th>approval</th>
			<th>Sample availability</th>
			<th>Remarks</th>
			<th>Labels Source</th>
			<th>Label Order Leadtime</th>
			<th>Label Remarks</th>
			<th>Early Shipment Possibility</th>
			<th>LC Availability</th>
			<th>Early Inspection Possibility</th>
			<th>Test Report Availability</th>



		</tr>
			<?php
			while ( odbc_fetch_array ( $rs ) ) {
				{
					$order_id = odbc_result ( $rs, "order_id" );
					$cust_code = odbc_result ( $rs, "cust_code" );
					$cust_name = odbc_result ( $rs, "cust_name" );
					$cust_po_no = odbc_result ( $rs, "cust_po_no" );
					$po_ref_no = odbc_result ( $rs, "po_ref_no" );
					$order_receive_date = odbc_result ( $rs, "order_receive_date" );
					$cd_date = odbc_result ( $rs, "cd_date" );
					$pd_date = odbc_result ( $rs, "pd_date" );
					$shop_order_no = odbc_result ( $rs, "shop_order_no" );
					$work_status = odbc_result ( $rs, "work_status" );
					$confirm_status = odbc_result ( $rs, "confirm_status" );
					$order_type = odbc_result ( $rs, "order_type" );
					$Priority = odbc_result ( $rs, "Priority" );
					$cust_item_no = odbc_result ( $rs, "cust_item_no" );
					$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
					$old_apex_aritcle = odbc_result ( $rs, "old_apex_aritcle" );
					$last = odbc_result ( $rs, "last" );
					$upper_leather_1 = odbc_result ( $rs, "upper_leather_1" );
					$upper_leather_2 = odbc_result ( $rs, "upper_leather_2" );
					$lining = odbc_result ( $rs, "lining" );
					$outsole_article = odbc_result ( $rs, "outsole_article" );
					$socks = odbc_result ( $rs, "socks" );
					$pre_shop_order_ref = odbc_result ( $rs, "pre_shop_order_ref" );
					$currency = odbc_result ( $rs, "currency" );
					$totalqty = odbc_result ( $rs, "totalqty" );
					$price = round ( odbc_result ( $rs, "price" ), 2 );
					$update_status = odbc_result ( $rs, "update_status" );
					$rd_date = odbc_result ( $rs, "rd_date" );
					$po_date = odbc_result ( $rs, "cust_po_date" );
					$r = date ( "d-M-Y", strtotime ( $rd_date ) );
					if ($r == '01-Jan-1970') {
						$r = '';
					}
					$PD = date ( "d-M-Y", strtotime ( $pd_date ) );
					if ($PD == '01-Jan-1970') {
						$PD = '';
					}
					$po_dt = date ( "d-M-Y", strtotime ( $po_date ) );
					if ($po_dt == '01-Jan-1970') {
						$po_dt = '';
					}
				}
				
				echo "<tr>";
				$x = date ( "d-M-Y", strtotime ( $cd_date ) );
				echo "<td>'" . $x . "</td>";
				echo "<td>'" . $PD . "</td>";
				echo "<td>'" . $r . "</td>";
				echo "<td>" . $shop_order_no . "</td>";
				echo "<td>" . $cust_name . "</td>";
				echo "<td>" . $cust_po_no . "</td>";
				echo "<td>" . $cust_item_no . "</td>";
				echo "<td>" . $totalqty . "</td>";
				echo "<td>" . odbc_result ( $rs, "specsheetstatus" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "group_no" ) . "</td>";
				echo "<td>" . $apex_sales_part . "</td>";
				echo "<td>" . $last . "</td>";
				echo "<td>" . odbc_result ( $rs, "pd" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_order_no" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_cat" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_delivery_date" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "dispatch_date" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "approval" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_availability" ) . "</td>";
				
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				echo '<td></td>';
				
				echo "</tr>";
			}
			echo "</table>";
			echo "</div>";
			echo "</div>";
			echo "</div>";
			
			?> <input type="button"
			onclick="tableToExcel('order_summary', 'Order Summary')"
			value="Export to Excel"> <?php
		}
	} else {
		
		$query = " SELECT [sl]
		  ,[order_id]
		  ,[cust_code]
		  ,[cust_name]
		  ,[cust_po_no]
		  ,[po_ref_no]
		  ,[order_receive_date]
		  ,[cd_date]
		  ,[pd_date]
		  ,[shop_order_no]
		  ,[work_status]
		  ,[confirm_status]
		  ,[order_type]
		  ,[Priority]
		  ,[cust_item_no]
		  ,[apex_sales_part]
		  ,[old_apex_aritcle]
		  ,[last]
		  ,[upper_leather_1]
		  ,[upper_leather_2]
		  ,[lining]
		  ,[socks]
		  ,[outsole_article]
		  ,[pre_shop_order_ref]
		  ,[totalqty]
		  ,[price]
		  ,[currency]
		  ,[update_status]
		  ,[rd_date]
	  FROM [tbl_order] from  tbl_order WHERE order_status=1 and  tbl_order.pd_date BETWEEN '$from' AND '$to' ";
		
		$query .= $condition; // Add condition with query
		
		$daterange = "PD Date from " . date ( 'd-M-Y', strtotime ( $from ) ) . " to " . date ( 'd-M-Y', strtotime ( $to ) );
		
		$filename = 'order_summary';
		$title = "Planned Delivery Date wise Order Summary";
		crystalreport ( $filename, $query, $title, $daterange );
	} // end if
}

function fdd_order_summary_result_old(){
	
	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];
	$cust_code	=$_POST["cust_code"];
	$cust_name	='All';
	$condition='';
	if($cust_code=='All'){
			$condition='';
	}else{
				$condition="AND cust_code in('$cust_code')";
	}

	$type=$_POST['report_type'];
	
	if ($type == "table") {
		
		$sql = "SELECT om.*, s.pd, s.group_no, s.release_status as bom_status, s.specsheetstatus
		, s.sample_order_no,  s.sample_cat, s.sample_delivery_date,s.dispatch_date, s.approval, s.sample_cat_status sample_availability
	  FROM [tbl_released_order_om] om
	  inner join view_im_order_with_sample s on om.order_id=s.order_id
	  WHERE om.order_status=1 and om.[pd_date] BETWEEN '$from' AND '$to' ";
		$sql .= $condition;
		
		$rs = odbc_exec ( $conn_db, $sql );
		if (! $rs) {
			exit ( "Error in SQL" . $rs );
		}
		
		$count = odbc_num_rows ( $rs );
		if ($count < 1) {
			echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
		} else {
			echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
			?>

<a href="#"><img alt="" src="images/excel.png" title="Export ot Excel"
	onclick="tableToExcel('order_summary', 'Order Summary')"></a>



</div>

<div class="padded">

	<table class='table table-bordered report ' id='order_summary'>
		<tr>
			<h4>Planned Delivery Date between <?php echo $from ." and ". $to; ?> </h4>
		</tr>
		<tr>
			<th>Order ID</th>

			<th>Shop Order</th>
			<!--<th>Cust. Code</th>-->
			<th>Cust. Name</th>
			<th>Apex Article</th>
			<th>Old Article</th>
			<th>Customer Item</th>
			<th>Customer Po.No</th>
			<th>PO Ref. No.</th>
			<th>Last</th>
			<!--<th>Currency</th>
			<th>Price</th>-->
			<th>Quantity</th>
			<th width='70px'>PO Date</th>
			<th width='70px'>CD Date</th>
			<th width='70px'>PD Date</th>
			<th width='70px'>RD Date</th>
			<th>PD</th>
			<th>Group No</th>
		<!--	<th>BOM Status</th>-->
			<th>Spec Status</th>
			<th>sample order no</th>
			<th>sample category</th>
			<th>sample delivery date</th>
			<th>sample dispatch date</th>
			<th>approval</th>
			<th>Sample availability</th>
			

		</tr>
			<?php
			while ( odbc_fetch_array ( $rs ) ) {
				
				$order_id = odbc_result ( $rs, "order_id" );
				$cust_code = odbc_result ( $rs, "cust_code" );
				$cust_name = odbc_result ( $rs, "cust_name" );
				$cust_po_no = odbc_result ( $rs, "cust_po_no" );
				$po_ref_no = odbc_result ( $rs, "po_ref_no" );
				$order_receive_date = odbc_result ( $rs, "order_receive_date" );
				$cd_date = odbc_result ( $rs, "cd_date" );
				$pd_date = odbc_result ( $rs, "pd_date" );
				$shop_order_no = odbc_result ( $rs, "shop_order_no" );
				$work_status = odbc_result ( $rs, "work_status" );
				$confirm_status = odbc_result ( $rs, "confirm_status" );
				$order_type = odbc_result ( $rs, "order_type" );
				$Priority = odbc_result ( $rs, "Priority" );
				$cust_item_no = odbc_result ( $rs, "cust_item_no" );
				$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
				$old_apex_aritcle = odbc_result ( $rs, "old_apex_aritcle" );
				$last = odbc_result ( $rs, "last" );
				$upper_leather_1 = odbc_result ( $rs, "upper_leather_1" );
				$upper_leather_2 = odbc_result ( $rs, "upper_leather_2" );
				$lining = odbc_result ( $rs, "lining" );
				$outsole_article = odbc_result ( $rs, "outsole_article" );
				$socks = odbc_result ( $rs, "socks" );
				$pre_shop_order_ref = odbc_result ( $rs, "pre_shop_order_ref" );
				$currency = odbc_result ( $rs, "currency" );
				$totalqty = odbc_result ( $rs, "totalqty" );
				$price = round ( odbc_result ( $rs, "price" ), 2 );
				$update_status = odbc_result ( $rs, "update_status" );
				$rd_date = odbc_result ( $rs, "rd_date" );
				$po_date = odbc_result ( $rs, "cust_po_date" );
				$r = date ( "d-M-Y", strtotime ( $rd_date ) );
				if ($r == '01-Jan-1970') {
					$r = '';
				}
				$PD = date ( "d-M-Y", strtotime ( $pd_date ) );
				if ($PD == '01-Jan-1970') {
					$PD = '';
				}
				$po_dt = date ( "d-M-Y", strtotime ( $po_date ) );
				if ($po_dt == '01-Jan-1970') {
					$po_dt = '';
				}


				
				echo "<tr><td>" . $order_id . "</td>";
				echo "<td>" . $shop_order_no . "</td>";
				//echo "<td>" . $cust_code . "</td>";
				echo "<td>" . $cust_name . "</td>";
				echo "<td>" . $apex_sales_part . "</td>";
				echo "<td>" . $old_apex_aritcle . "</td>";
				
				echo "<td>" . $cust_item_no . "</td>";
				echo "<td>" . $cust_po_no . "</td>";
				echo "<td>" . $po_ref_no . "</td>";
				echo "<td>" . $last . "</td>";
				//echo "<td>" . $currency . "</td>";
				//echo "<td>" . $price . "</td>";
				echo "<td>" . $totalqty . "</td>";
				
				echo "<td>'" . $po_dt . "</td>";
				$x = date ( "d-M-Y", strtotime ( $cd_date ) );
				echo "<td>'" . $x . "</td>";
				echo "<td>'" . $PD . "</td>";
				echo "<td>'" . $r . "</td>";
				echo "<td>" . odbc_result ( $rs, "pd" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "group_no" ) . "</td>";
				//echo "<td>" . odbc_result ( $rs, "bom_status" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "specsheetstatus" ) . "</td>";

				echo "<td>" . odbc_result ( $rs, "sample_order_no" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_cat" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_delivery_date" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "dispatch_date" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "approval" ) . "</td>";
				echo "<td>" . odbc_result ( $rs, "sample_availability" ) . "</td>";
				
				
				echo "</tr>";
			}
			echo "</table>";
			echo "</div>";
			echo "</div>";
			echo "</div>";
			
			?> <input type="button"
			onclick="tableToExcel('order_summary', 'Order Summary')"
			value="Export to Excel"> <?php
		}
	} else{
	
		$query=" SELECT [sl]
		  ,[order_id]
		  ,[cust_code]
		  ,[cust_name]
		  ,[cust_po_no]
		  ,[po_ref_no]
		  ,[order_receive_date]
		  ,[cd_date]
		  ,[pd_date]
		  ,[shop_order_no]
		  ,[work_status]
		  ,[confirm_status]
		  ,[order_type]
		  ,[Priority]
		  ,[cust_item_no]
		  ,[apex_sales_part]
		  ,[old_apex_aritcle]
		  ,[last]
		  ,[upper_leather_1]
		  ,[upper_leather_2]
		  ,[lining]
		  ,[socks]
		  ,[outsole_article]
		  ,[pre_shop_order_ref]
		  ,[totalqty]
		  ,[price]
		  ,[currency]
		  ,[update_status]
		  ,[rd_date]
	  FROM [tbl_order] from  tbl_order WHERE order_status=1 and  tbl_order.pd_date BETWEEN '$from' AND '$to' ";
		
		$query.=$condition; //Add condition with query

	$daterange="PD Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
	
		$filename='order_summary'; 
		$title="Planned Delivery Date wise Order Summary";
		crystalreport($filename,$query,$title,$daterange);

	} // end if
}


///IB FREEZING RECOMMENDATION
// Request By: Nasurllah vai
// Date: 19/07/2017

function ib_planning_recommendation() {
	include ('admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	?>
<form method="POST" action="home.php" name="order_summary" id="ib_planning_recommendation_form">
	<input type="hidden" name="sql" value="ib_planning_recommendation_result">

	<div class="sidebar">

		<ul>

			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>
	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>IB PLANNING RECOMMENDATION</h4>
				</div>
			</div>



			<div class="container-fluid">
				<div class="row-fluid">

					<div class="col-md-7 col-md-offset-2">
						<div class="widget">
							<div class="widget-title">
								<h4>SELECT SEARCH CRITERIA</h4>

							</div>

							<div class="padded">
								<table class="report">
									<tr>
										<td>Season</td>
										<td><SELECT name="season">
												<option></option>
								<?php
	require ("admin/connection.php");
	$SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year desc";
	
	$rs = odbc_exec ( $conn_db, $SQL );
	
	while ( odbc_fetch_row ( $rs ) ) {
		$season = odbc_result ( $rs, 'ord_season' ) . odbc_result ( $rs, 'ord_season_year' );
		echo '<option value="' . $season . '">' . $season . '</option>';
	}
	?>
								</SELECT></td>


										<td>Based On </td>
										<td><select name="based_on" required="required">
												<option value="pd_date">PD Date</option>
												<option value="cd_date" >CD Date</option>
											<!--	<option value="cust_po_date">PO Date</option>-->
										</select></td>


									</tr>
									<tr>
										
										<td></td>
										<td></td>
								
								<td>Date From </td>
										<td><input type="text" name="date_from" class="datepicker"
											required="required" id="date_from" placeholder="yyyy-mm-dd" /></td>


									</tr>

									<tr>
										
										<td></td>
										<td></td>

									
										<td>Date To</td>
										<td><input type="text" name="date_to" class="datepicker"
											required="required" id="date_to" placeholder="yyyy-mm-dd" /></td>

									</tr>

								</table>
							</div>
							<div class="panel-footer">
								<button type="submit">Submit</button>
							</div>
						</div>
					</div>

				</div>

</form>


<?php
}

function ib_planning_recommendation_result1() {
	?>
<div class="sidebar">

	<ul>

		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>

</div>
<div class="main-area">
	<div class="table-content">

		<div class="headerbar">
			<div style="padding: 1px;" class="navbar">
				<h4>IB PLANNING RECOMMENDATION</h4>
			</div>
		</div>



		<div class="container-fluid">
	<?php
	include ('admin/connection.php');
	
	$based_on = $_POST ["based_on"];
	$from = $_POST ["date_from"];
	$to = $_POST ["date_to"];
	$cust_code = $_POST ["cust_code"];
	$agent_responsible = $_POST ["agent_responsible"];
	$season = $_POST ["season"];
	
	$condition = '';
	
	$title = '';
	
	if ($season != '') {
		$ord_season = substr ( $season, 0, 2 );
		$ord_season_year = substr ( $season, - 2 );
		
		$condition .= " AND ord_season = '$ord_season' AND ord_season_year='$ord_season_year' ";
		$title .= ' <span class="label"> Season :</span>' . $season;
	} else {
		
		$title .= ' <span class="label"> SEASON :</span> ';
	}
	
	if ($from != "" || $to != "") {
		$condition .= "AND $based_on BETWEEN '$from' AND '$to'";
	}
	
	$title .= ' <span class="label">AGENT :</span>' . $agent_responsible;
	
	if ($agent_responsible != 'All') {
		$condition .= " AND agent_responsible = '$agent_responsible'";
	}
	// $condition.=" AND agent_responsible in('DIETMAR','FERNANDO')";
	
	$title .= ' <span class="label"> Customer :</span>' . $cust_code;
	if ($cust_code != 'All') {
		$condition .= " AND cust_code ='$cust_code'";
	}

	$agent_q = "";
	
	for($i=0;$i<20;$i++){
		if(isset($_POST ['agent_'.$i]))
			$agent_q.="'" . $_POST ['agent_'.$i] . "',";
	}
	
	$agent_q = rtrim ( $agent_q, "," );
	
	$condition = ltrim ( $condition, " AND" );
	
	$sql = strtoupper ( "SELECT  pd_date, cd_date, rd_date, shop_order_no, cust_name, agent_responsible agent, cust_po_no
			, cust_item_no, totalqty Quantity, specsheetstatus spec_status, group_no, apex_sales_part, last, pd,sample_order_no
			, sample_cat sample_category, sample_delivery_date, dispatch_date sample_dispatch_date, approval, sample_cat_status Sample_availability
			 ,'' Remarks
			 ,'' Labels_Source
			 ,'' Label_Order_Leadtime
			 ,'' Label_Remarks
			 ,'' Early_Shipment_Possibility
			 ,'' LC_Availability
			 ,'' Early_Inspection_Possibility
			 ,'' Test_Report_Availability
			FROM view_im_order_with_sample
			WHERE agent_responsible in($agent_q) AND 
			 $condition " );
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'IB FREEZING RECOMMENDATION';
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$count = odbc_num_rows ( $rs );
	if ($count < 1) {
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
	} else {
		echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
		?>

<a href="home.php?m=ib_planning_recommendation
" class="btn"><i class="fa fa-search"></i></a> <a href="write_excel.php"
				class="pull-right btn" target="__blank"><i
				class="fa fa-file-excel-o"></i> Excel</a>
		</div>

		<div class="padded table-responsive">

			<table class='table table-bordered report ' id='order_summary'>
				<tr>
					<h4>Planned Delivery Date between <?php echo $from ." and ". $to; ?> </h4>
				</tr>
				<tr>

					<th width='70px'>PD Date</th>
					<th width='70px'>CD Date</th>
					<th width='70px'>RD Date</th>
					<th>Shop Order</th>
					<th>Cust. Name</th>
					<th>Agent</th>
					<th>Customer Po.No</th>
					<th>Customer Item</th>
					<th>Quantity</th>
					<th>Spec Status</th>
					<th>Group No</th>
					<th>Apex Article</th>
					<th>Last</th>
					<th>PD</th>
					<th>sample order no</th>
					<th>sample category</th>
					<th>sample delivery date</th>
					<th>sample dispatch date</th>
					<th>approval</th>
					<th>Sample availability</th>
					<th>Remarks</th>
					<th>Labels Source</th>
					<th>Label Order Leadtime</th>
					<th>Label Remarks</th>
					<th>Early Shipment Possibility</th>
					<th>LC Availability</th>
					<th>Early Inspection Possibility</th>
					<th>Test Report Availability</th>



				</tr>
			<?php
		while ( odbc_fetch_array ( $rs ) ) {
			{
				$cust_name = odbc_result ( $rs, "cust_name" );
				$agent=odbc_result($rs, "agent");
				$cust_po_no = odbc_result ( $rs, "cust_po_no" );
				$cd_date = odbc_result ( $rs, "cd_date" );
				$pd_date = odbc_result ( $rs, "pd_date" );
				$shop_order_no = odbc_result ( $rs, "shop_order_no" );
				$cust_item_no = odbc_result ( $rs, "cust_item_no" );
				$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
				$last = odbc_result ( $rs, "last" );
				$totalqty = odbc_result ( $rs, "quantity" );
				$rd_date = odbc_result ( $rs, "rd_date" );
				$r = date ( "d-M-Y", strtotime ( $rd_date ) );
				if ($r == '01-Jan-1970') {
					$r = '';
				}
				$PD = date ( "d-M-Y", strtotime ( $pd_date ) );
				if ($PD == '01-Jan-1970') {
					$PD = '';
				}
			}
			
			echo "<tr>";
			$x = date ( "d-M-Y", strtotime ( $cd_date ) );
			echo "<td>'" . $x . "</td>";
			echo "<td>'" . $PD . "</td>";
			echo "<td>'" . $r . "</td>";
			echo "<td>" . $shop_order_no . "</td>";
			echo "<td>" . $cust_name . "</td>";
			echo "<td>" . $agent . "</td>";
			echo "<td>" . $cust_po_no . "</td>";
			echo "<td>" . $cust_item_no . "</td>";
			echo "<td>" . $totalqty . "</td>";
			echo "<td>" . odbc_result ( $rs, "spec_status" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "group_no" ) . "</td>";
			echo "<td>" . $apex_sales_part . "</td>";
			echo "<td>" . $last . "</td>";
			echo "<td>" . odbc_result ( $rs, "pd" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_order_no" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_category" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_delivery_date" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_dispatch_date" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "approval" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_availability" ) . "</td>";
			
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			
			echo "</tr>";
		}
		echo "</table>";
		echo "</div>";
		echo "</div>";
		echo "</div>";
			
			
		}
	
}

function ib_planning_recommendation_result_old() {
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$user_area=$_SESSION["SESS_AREA"];
	?>
<div class="sidebar">

	<ul>

		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>

</div>
<div class="main-area">
	<div class="table-content">

		<div class="headerbar">
			<div style="padding: 1px;" class="navbar">
				<h4>IB FREEZING RECOMMENDATION</h4>
			</div>
		</div>



		<div class="container-fluid">
	<?php
	include ('admin/connection.php');
	
	$based_on = $_POST ["based_on"];
	$from = $_POST ["date_from"];
	$to = $_POST ["date_to"];
	//$cust_code = $_POST ["cust_code"];
	//$agent_responsible = $_POST ["agent_responsible"];
	$season = $_POST ["season"];
	
	$condition = '';
	
	$title = '';
	
	if ($season != '') {
		$ord_season = substr ( $season, 0, 2 );
		$ord_season_year = substr ( $season, - 2 );
		
		$condition .= " AND ord_season = '$ord_season' AND ord_season_year='$ord_season_year' ";
		$title .= ' <span class="label"> Season :</span>' . $season;
	} else {
		
		$title .= ' <span class="label"> SEASON :</span> ';
	}
	
	if ($from != "" || $to != "") {
		$condition .= "AND $based_on BETWEEN '$from' AND '$to'";
	}
	
	if($user_area=='IM'){
		$condition .=" AND s.cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='$user_id')";
	}

	
	$condition = ltrim ( $condition, " AND" );
	
 $sql = strtoupper ( "SELECT  pd_date, cd_date, rd_date, s.shop_order_no, cust_name, s.agent_responsible agent, cust_po_no
			, cust_item_no, totalqty Quantity, specsheetstatus spec_status, group_no, apex_sales_part, last, pd,sample_order_no
			, sample_cat sample_category, sample_delivery_date, dispatch_date sample_dispatch_date, approval, sample_cat_status Sample_availability,
			 APPROVAL_ETA,	s.REMARKS,	TS_AVAILABILITY,	LABELS_SOURCE,	LABEL_ORDER_LEADTIME,	LABELS_ETA,	LABEL_REMARKS,	FREEZING_REMARKS,	EARLY_SHIPMENT_POSSIBILITY,	LC_AVAILABILITY,	EARLY_INSPECTION_POSSIBILITY,	TEST_REPORT_AVAILABILITY,	SHIPMENT_REMARKS
			FROM view_im_order_with_sample s
			left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
			WHERE 
			s.agent_responsible is not NULL AND
			 $condition " );
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'IB FREEZING RECOMMENDATION';
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$count = odbc_num_rows ( $rs );
	if ($count < 1) {
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
	} else {
		echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
		?>

<a href="home.php?m=ib_freezing_recommendation
" class="btn"><i class="fa fa-search"></i></a> <a href="write_excel.php"
				class="pull-right btn" target="__blank"><i
				class="fa fa-file-excel-o"></i> Excel</a>
		</div>

		<div class="padded table-responsive">

			<table class='table table-bordered report ' id='order_summary'>
				<tr>
					<h4>Planned Delivery Date between <?php echo $from ." and ". $to; ?> </h4>
				</tr>
				<tr>

					<th width='70px'>PD Date</th>
					<th width='70px'>CD Date</th>
					<th width='70px'>RD Date</th>
					<th>Shop Order</th>
					<th>Cust. Name</th>
					<th>Agent</th>
					<th>Customer Po.No</th>
					<th>Customer Item</th>
					<th>Quantity</th>
					<th>Spec Status</th>
					<th>Group No</th>
					<th>Apex Article</th>
					<th>Last</th>
					<th>PD</th>
					<th>sample order no</th>
					<th>sample category</th>
					<th>sample delivery date</th>
					<th>sample dispatch date</th>
					<th>approval</th>
					<th>Sample availability</th>
					<th>Approval Eta</th>
					<th>Remarks</th>
					<th>Ts Availability</th>
					<th>Labels Source</th>
					<th>Label Order Leadtime</th>
					<th>Labels Eta</th>
					<th>Label Remarks</th>
					<th>Freezing Remarks</th>
					<th>Early Shipment Possibility</th>
					<th>Lc Availability</th>
					<th>Early Inspection Possibility</th>
					<th>Test Report Availability</th>
					<th>Shipment Remarks</th>

				</tr>
			<?php
		while ( odbc_fetch_array ( $rs ) ) {
			{
				$cust_name = odbc_result ( $rs, "cust_name" );
				$agent=odbc_result($rs, "agent");
				$cust_po_no = odbc_result ( $rs, "cust_po_no" );
				$cd_date = odbc_result ( $rs, "cd_date" );
				$pd_date = odbc_result ( $rs, "pd_date" );
				$shop_order_no = odbc_result ( $rs, "shop_order_no" );
				$cust_item_no = odbc_result ( $rs, "cust_item_no" );
				$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
				$last = odbc_result ( $rs, "last" );
				$totalqty = odbc_result ( $rs, "quantity" );
				$rd_date = odbc_result ( $rs, "rd_date" );
				$r = date ( "d-M-Y", strtotime ( $rd_date ) );
				if ($r == '01-Jan-1970') {
					$r = '';
				}
				$PD = date ( "d-M-Y", strtotime ( $pd_date ) );
				if ($PD == '01-Jan-1970') {
					$PD = '';
				}
			
			
				$APPROVAL_ETA = odbc_result ( $rs, 'APPROVAL_ETA' );
				$REMARKS = odbc_result ( $rs, 'REMARKS' );
				$TS_AVAILABILITY = odbc_result ( $rs, 'TS_AVAILABILITY' );
				$LABELS_SOURCE = odbc_result ( $rs, 'LABELS_SOURCE' );
				$LABEL_ORDER_LEADTIME = odbc_result ( $rs, 'LABEL_ORDER_LEADTIME' );
				$LABELS_ETA = odbc_result ( $rs, 'LABELS_ETA' );
				$LABEL_REMARKS = odbc_result ( $rs, 'LABEL_REMARKS' );
				$FREEZING_REMARKS = odbc_result ( $rs, 'FREEZING_REMARKS' );
				$EARLY_SHIPMENT_POSSIBILITY = odbc_result ( $rs, 'EARLY_SHIPMENT_POSSIBILITY' );
				$LC_AVAILABILITY = odbc_result ( $rs, 'LC_AVAILABILITY' );
				$EARLY_INSPECTION_POSSIBILITY = odbc_result ( $rs, 'EARLY_INSPECTION_POSSIBILITY' );
				$TEST_REPORT_AVAILABILITY = odbc_result ( $rs, 'TEST_REPORT_AVAILABILITY' );
				$SHIPMENT_REMARKS = odbc_result ( $rs, 'SHIPMENT_REMARKS' );
				
			
			}
			
			
			
			echo "<tr>";
			$x = date ( "d-M-Y", strtotime ( $cd_date ) );
			echo "<td>'" . $x . "</td>";
			echo "<td>'" . $PD . "</td>";
			echo "<td>'" . $r . "</td>";
			echo "<td>" . $shop_order_no . "</td>";
			echo "<td>" . $cust_name . "</td>";
			echo "<td>". $agent. "</td>";
			echo "<td>" . $cust_po_no . "</td>";
			echo "<td>" . $cust_item_no . "</td>";
			echo "<td>" . $totalqty . "</td>";
			echo "<td>" . odbc_result ( $rs, "spec_status" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "group_no" ) . "</td>";
			echo "<td>" . $apex_sales_part . "</td>";
			echo "<td>" . $last . "</td>";
			echo "<td>" . odbc_result ( $rs, "pd" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_order_no" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_category" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_delivery_date" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_dispatch_date" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "approval" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_availability" ) . "</td>";
			
echo '<td>'.$APPROVAL_ETA.'</td>
<td>'.$REMARKS.'</td>
<td>'.$TS_AVAILABILITY.'</td>
<td>'.$LABELS_SOURCE.'</td>
<td>'.$LABEL_ORDER_LEADTIME.'</td>
<td>'.$LABELS_ETA.'</td>
<td>'.$LABEL_REMARKS.'</td>
<td>'.$FREEZING_REMARKS.'</td>
<td>'.$EARLY_SHIPMENT_POSSIBILITY.'</td>
<td>'.$LC_AVAILABILITY.'</td>
<td>'.$EARLY_INSPECTION_POSSIBILITY.'</td>
<td>'.$TEST_REPORT_AVAILABILITY.'</td>
<td>'.$SHIPMENT_REMARKS.'</td>';

			
			echo "</tr>";
		}
		echo "</table>";
		echo "</div>";
		echo "</div>";
		echo "</div>";
			
			
		}
	
}

function ib_planning_recommendation_result() {
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$user_area=$_SESSION["SESS_AREA"];
	?>
<div class="sidebar">

	<ul>

		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>

</div>
<div class="main-area">
	<div class="table-content">

		<div class="headerbar">
			<div style="padding: 1px;" class="navbar">
				<h4>IB FREEZING RECOMMENDATION</h4>
			</div>
		</div>



		<div class="container-fluid">
	<?php
	include ('admin/connection.php');
	
	$based_on = $_POST ["based_on"];
	$from = $_POST ["date_from"];
	$to = $_POST ["date_to"];
	//$cust_code = $_POST ["cust_code"];
	//$agent_responsible = $_POST ["agent_responsible"];
	$season = $_POST ["season"];
	
	$condition = '';
	
	$title = '';
	
	if ($season != '') {
		$ord_season = substr ( $season, 0, 2 );
		$ord_season_year = substr ( $season, - 2 );
		
		$condition .= " AND ord_season = '$ord_season' AND ord_season_year='$ord_season_year' ";
		$title .= ' <span class="label"> Season :</span>' . $season;
	} else {
		
		$title .= ' <span class="label"> SEASON :</span> ';
	}
	
	if ($from != "" || $to != "") {
		$condition .= "AND $based_on BETWEEN '$from' AND '$to'";
	}
	
	if($user_area=='IM'){
		$condition .=" AND s.cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='$user_id')";
	}

	
	$condition = ltrim ( $condition, " AND" );
	
 $sql = strtoupper ( "SELECT distinct pd_date, s.update_date, cd_date, rd_date, s.shop_order_no, s.cust_name, s.agent_responsible agent, cust_po_no
			, cust_item_no, totalqty Quantity, specsheetstatus spec_status, group_no, apex_sales_part, last, pd,sample_order_no
			,  sample_delivery_date, dispatch_date sample_dispatch_date, approval, sample_cat, sample_cat_status Sample_availability,  SAMPLE_ETA,
			 APPROVAL_ETA, r.IB_REMARKS,	TS_AVAILABILITY
			 ,l.LABEL_SOURCE,l.LABEL_PRE_REQUISITE,l.LABEL_ORDER_LEADTIME, LABEL_RECEIVING_STATUS
,LABELS_ETA,	LABEL_REMARKS,	FREEZING_REMARKS, s.user_id, r.update_date FREEZING_UPDATE_DATE
			FROM view_im_order_with_sample s
			left outer join [tbl_order_ib_recomendation] r on s.shop_order_no= r.shop_order_no
			left outer join [tbl_customer_label_pre_requisite_leadtime] l on l.cust_code=s.cust_code
			WHERE 
			s.agent_responsible is not NULL AND
			 $condition " );
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'IB FREEZING RECOMMENDATION';
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
	
	$count = odbc_num_rows ( $rs );
	if ($count < 1) {
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
	} else {
		echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
		?>

<a href="home.php?m=ib_freezing_recommendation
" class="btn"><i class="fa fa-search"></i></a> <a href="write_excel.php"
				class="pull-right btn" target="__blank"><i
				class="fa fa-file-excel-o"></i> Excel</a>
		</div>

		<div class="padded table-responsive">

			<table class='table table-bordered report ' id='order_summary'>
				<tr>
					<h4>Planned Delivery Date between <?php echo $from ." and ". $to; ?> </h4>
				</tr>
				<tr>

					<th width='70px'>PD Date</th>
					<th width='70px'>Update Date</th>
					<th width='70px'>CD Date</th>
					<th width='70px'>RD Date</th>
					<th>Shop Order</th>
					<th>Cust. Name</th>
					<th>Agent</th>
					<th>Customer Po.No</th>
					<th>Customer Item</th>
					<th>Quantity</th>
					<th>Spec Status</th>
					<th>Group No</th>
					<th>Apex Article</th>
					<th>Last</th>
					<th>PD</th>
					<th>sample order no</th>
					<th>sample delivery date</th>
					<th>sample dispatch date</th>
					<th>approval</th>
					<th>Sample Cat</th>
					<th>Sample availability</th>
					<th>Sample ETA</th>
					<th>Approval Eta</th>
					<th>Ts Availability</th>
					<th>Labels Source</th>
					<th>Label Pre Requisite</th>
					<th>Label Order Leadtime</th>
					<th>Labels Receiving Status</th>
					<th>Labels Eta</th>
					<th>Label Remarks</th>
					<th>Freezing Remarks</th>
					<th>User ID</th>
					<th>Freezing Update Date</th>
					<th>IB Remarks</th>
					
				</tr>
			<?php
		while ( odbc_fetch_array ( $rs ) ) {
			{
				$cust_name = odbc_result ( $rs, "cust_name" );
				$agent=odbc_result($rs, "agent");
				$cust_po_no = odbc_result ( $rs, "cust_po_no" );
				$cd_date = odbc_result ( $rs, "cd_date" );
				$pd_date = odbc_result ( $rs, "pd_date" );
				$pd_update_date = odbc_result ( $rs, "update_date" );
				$shop_order_no = odbc_result ( $rs, "shop_order_no" );
				$cust_item_no = odbc_result ( $rs, "cust_item_no" );
				$apex_sales_part = odbc_result ( $rs, "apex_sales_part" );
				$last = odbc_result ( $rs, "last" );
				$totalqty = odbc_result ( $rs, "quantity" );
				$rd_date = odbc_result ( $rs, "rd_date" );
				$r = date ( "d-M-Y", strtotime ( $rd_date ) );
				if ($r == '01-Jan-1970') {
					$r = '';
				}
				$PD = date ( "d-M-Y", strtotime ( $pd_date ) );
				if ($PD == '01-Jan-1970') {
					$PD = '';
				}

				$pd_update_date = date ( "d-M-Y", strtotime ( $pd_update_date ) );
				if ($pd_update_date == '01-Jan-1970') {
					$pd_update_date = '';
				}


				$APPROVAL_ETA = odbc_result ( $rs, 'APPROVAL_ETA' );
				$IB_REMARKS = odbc_result ( $rs, 'IB_REMARKS' );
				$TS_AVAILABILITY = odbc_result ( $rs, 'TS_AVAILABILITY' );
				$LABELS_SOURCE = odbc_result ( $rs, 'LABEL_SOURCE' );
				$LABEL_PRE_REQUISITE = odbc_result ( $rs, 'LABEL_PRE_REQUISITE' );
				$LABEL_ORDER_LEADTIME = odbc_result ( $rs, 'LABEL_ORDER_LEADTIME' );
				$LABEL_RECEIVING_STATUS = odbc_result ( $rs, 'LABEL_RECEIVING_STATUS' );
				$LABELS_ETA = odbc_result ( $rs, 'LABELS_ETA' );
				$LABEL_REMARKS = odbc_result ( $rs, 'LABEL_REMARKS' );
				$FREEZING_REMARKS = odbc_result ( $rs, 'FREEZING_REMARKS' );
				$user_id = odbc_result ( $rs, 'user_id' );
				$FREEZING_UPDATE_DATE = odbc_result ( $rs, 'FREEZING_UPDATE_DATE' );
				
			
			}
			
			
			
			echo "<tr>";
			$x = date ( "d-M-Y", strtotime ( $cd_date ) );
			echo "<td>'" . $x . "</td>";
			echo "<td>'" . $PD . "</td>";
			echo "<td>'" . $pd_update_date . "</td>";
			echo "<td>'" . $r . "</td>";
			echo "<td>" . $shop_order_no . "</td>";
			echo "<td>" . $cust_name . "</td>";
			echo "<td>". $agent. "</td>";
			echo "<td>" . $cust_po_no . "</td>";
			echo "<td>" . $cust_item_no . "</td>";
			echo "<td>" . $totalqty . "</td>";
			echo "<td>" . odbc_result ( $rs, "spec_status" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "group_no" ) . "</td>";
			echo "<td>" . $apex_sales_part . "</td>";
			echo "<td>" . $last . "</td>";
			echo "<td>" . odbc_result ( $rs, "pd" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_order_no" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_delivery_date" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_dispatch_date" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "approval" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_cat" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "sample_availability" ) . "</td>";
			echo "<td>" . odbc_result ( $rs, "SAMPLE_ETA" ) . "</td>";
			
echo '<td>'.$APPROVAL_ETA.'</td>
<td>'.$TS_AVAILABILITY.'</td>
<td>'.$LABELS_SOURCE.'</td>
<td>'.$LABEL_PRE_REQUISITE.'</td>
<td>'.$LABEL_ORDER_LEADTIME.'</td>
<td>'.$LABEL_RECEIVING_STATUS.'</td>
<td>'.$LABELS_ETA.'</td>
<td>'.$LABEL_REMARKS.'</td>
<td>'.$FREEZING_REMARKS.'</td>
<td>'.$user_id.'</td>
<td>'.$FREEZING_UPDATE_DATE.'</td>
<td>'.$IB_REMARKS.'</td>';
			
			echo "</tr>";
		}
		echo "</table>";
		echo "</div>";
		echo "</div>";
		echo "</div>";
			
			
		}
	
}
?>