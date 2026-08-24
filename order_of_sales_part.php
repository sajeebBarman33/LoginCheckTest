<?php
include("home.php");
 $apex_sales_part = $_REQUEST["apex_sales_part"];
 $order_status =$_REQUEST["order_status"];
 //echo $apex_sales_part;
 
 $condition ="";
 if($apex_sales_part !=""){
	 $condition .= "And a.apex_sales_part='$apex_sales_part'";
 }
 if($order_status !=""){
	 $condition .= "And a.order_status='$order_status'";
 }
?>

<div>
	<div class="sidebar">

			<ul>

				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>
	<div class="container-fluid" style="margin-left:90px ; margin-right:90px;">
		<h1 align="center">Article wise Order Dashboard</h1>
        <hr>
		<table class="table table-striped table-bordered" id="datatable-4">

			<thead>
				<th>Order Id</th>
				<th>Shop Order No </th>
				<th>Customer Name</th>
				<th>Apex Sales Part</th>
				<th>Quantity</th>
				<th>Season</th>
				<th>Season Year </th>
				<th>Order Status</th>
			</thead>

			<tbody>
				<?php
					include 'admin/connection.php';
					$sql = "select a.*,b.group_no from tbl_order a,VIEW_SAMPLE_ALL b where a.sample_order_no=b.sample_order_no $condition order by sl asc";
					$rs = odbc_exec($conn_db, $sql);

					while (odbc_fetch_row($rs))
					 {
						$order_id = odbc_result($rs, 'order_id');
						$shop_order_no = odbc_result($rs, 'shop_order_no');
						$cust_name = odbc_result($rs, "cust_name");
						$cd_date = odbc_result($rs, "cd_date");
						$ord_season = odbc_result($rs, "ord_season");
						$ord_season_year = odbc_result($rs, "ord_season_year");
						$totalqty = odbc_result($rs, "totalqty");
						$order_status = odbc_result($rs,"order_status");
						$group =odbc_result($rs,"group_no");
						$apex_sales_part = odbc_result($rs, "apex_sales_part");
						
					//	$apex_sales_part = odbc_result($rs, "apex_sales_part");
					//	$apex_sales_part = odbc_result($rs, "apex_sales_part");

				?>
					<tr>
					<td><?php echo $order_id ?></td>
					<td><?php echo $shop_order_no ?></td>
					<td><?php echo $cust_name ?></td>
					<td><?php echo $apex_sales_part ?></td>
					<td><?php echo $totalqty ?></td>
					
					<td><?php echo $ord_season ?></td>
					<td><?php echo $ord_season_year ?></td>
					<td><?php echo $order_status ?></td>
					
					</tr>
				<?php
	                  }
				?>

		    </tbody>
		</table>
	</div>
</div>