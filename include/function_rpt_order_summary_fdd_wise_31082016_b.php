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
								<input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" />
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
								<input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  />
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


function fdd_order_summary_result(){
	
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
	
	if($type=="table"){
		
	$sql="SELECT [sl]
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
		  ,[cust_po_date]
	  FROM [tbl_released_order_om]
	  WHERE order_status=1 and [pd_date] BETWEEN '$from' AND '$to' ";
	$sql.=$condition;
	
		$rs=odbc_exec($conn_db,$sql);
		if(!$rs)
			{exit("Error in SQL".$rs);}
		
			$count= odbc_num_rows($rs);
			if($count<1)
			{
				echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between '.$from.' and '.$to.' </div>';
			}
			else{
			echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
					?>
						
						<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('order_summary', 'Order Summary')"></a>
						<?php
						echo '
	
					</div>
			
					<div class="padded">
			';
			echo "<table class='table table-bordered report ' id='order_summary'><tr><h4>Planned Delivery Date between $from and $to </h4></tr>";
			echo "<tr><th>Order ID</th>";
			
			echo "<th>Shop Order</th>";
			echo "<th>Cust. Code</th>";
			echo "<th>Cust. Name</th>";
			echo "<th>Apex Article</th>";
			echo "<th>Old Article</th>";
			echo "<th>Customer Item</th>";
			echo "<th>Customer Po.No</th>";
			echo "<th>PO Ref. No.</th>";
			echo "<th>Last</th>";
			echo "<th>Currency</th>";
			echo "<th>Price</th>";
			echo "<th>Quantity</th>";
			echo "<th width='70px'>PO Date</th>";
			echo "<th width='70px'>CD Date</th>";
			echo "<th width='70px'>PD Date</th>";
			echo "<th width='70px'>RD Date</th></tr>";
			
			while (odbc_fetch_array($rs)){
			
			$order_id=odbc_result($rs,"order_id");
			$cust_code=odbc_result($rs,"cust_code");
			$cust_name=odbc_result($rs,"cust_name");
			$cust_po_no=odbc_result($rs,"cust_po_no");
			$po_ref_no=odbc_result($rs,"po_ref_no");
			$order_receive_date=odbc_result($rs,"order_receive_date");
			$cd_date=odbc_result($rs,"cd_date");
			$pd_date=odbc_result($rs,"pd_date");
			$shop_order_no=odbc_result($rs,"shop_order_no");
			$work_status=odbc_result($rs,"work_status");
			$confirm_status=odbc_result($rs,"confirm_status");
			$order_type=odbc_result($rs,"order_type");
			$Priority=odbc_result($rs,"Priority");
			$cust_item_no=odbc_result($rs,"cust_item_no");
			$apex_sales_part=odbc_result($rs,"apex_sales_part");
			$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
			$last=odbc_result($rs,"last");
			$upper_leather_1=odbc_result($rs,"upper_leather_1");
			$upper_leather_2=odbc_result($rs,"upper_leather_2");
			$lining=odbc_result($rs,"lining");
			$outsole_article=odbc_result($rs,"outsole_article");
			$socks=odbc_result($rs,"socks");
			$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
			$currency=odbc_result($rs,"currency");
			$totalqty=odbc_result($rs,"totalqty");
			$price=round(odbc_result($rs,"price"),2);
			$update_status=odbc_result($rs,"update_status");
			$rd_date=odbc_result($rs,"rd_date");
			$po_date=odbc_result($rs,"cust_po_date");
			$r=date("d-M-Y",strtotime($rd_date));
			if($r=='01-Jan-1970'){
				$r='';
			}
			$PD=date("d-M-Y",strtotime($pd_date));
			if($PD=='01-Jan-1970'){
				$PD='';
			}
			$po_dt=date("d-M-Y",strtotime($po_date));
			if($po_dt=='01-Jan-1970'){
				$po_dt='';
			}
			
			echo "<tr><td>".$order_id."</td>";
			echo "<td>".$shop_order_no."</td>";
			echo "<td>".$cust_code."</td>";
			echo "<td>".$cust_name."</td>";
			echo "<td>".$apex_sales_part."</td>";
			echo "<td>".$old_apex_aritcle."</td>";
			
			echo "<td>".$cust_item_no."</td>";
			echo "<td>".$cust_po_no."</td>";
			echo "<td>".$po_ref_no."</td>";
			echo "<td>".$last."</td>";
			echo "<td>".$currency."</td>";
			echo "<td>".$price."</td>";
			echo "<td>".$totalqty."</td>";
			echo "<td>'".$po_dt."</td>";
			$x=date("d-M-Y", strtotime($cd_date));
			echo "<td>'".$x."</td>";
			echo "<td>'".$PD."</td>";
			echo "<td>'".$r."</td></tr>";
			
			}
			echo "</table>";
			echo "</div>";
			echo "</div>";
			echo "</div>";
			
		?> <input type="button" onclick="tableToExcel('order_summary', 'Order Summary')" value="Export to Excel"> <?php
		}
	}else{
	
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


?>