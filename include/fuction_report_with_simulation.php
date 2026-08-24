<?php
function report_after_simulation_deploy(){
?>
<form method="POST" action="home.php" name="report_after_simulation_deploy">
<input type="hidden" name="sql" value="sql_report_after_simulation_deploy">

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
					<h4>Report on Simulation Date </h4>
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
									<button type="submit"> Submit </button>
									</td>
									</tr>

									<tr>
										<td>Date From : </td>
										<td><input type="text" class="datepicker" id="date_from" name="date_from" placeholder="yyyy-mm-dd" />	</td>
									</tr>
										
									<tr>
										<td>Date To :</td>
										<td><input type="text" name="date_to" id="date_to" class="datepicker" placeholder="yyyy-mm-dd"  />
										</td>
									</tr>
									
									<tr><td> CUSTOMER</td><td>
									 <SELECT class="input-big" required="required" id="cust" name="cust_code" >
									<option value="All">All</option> 
									<?php
										require('admin/connection.php');
										
										$sql="SELECT * FROM tbl_customer order by cust_code";
										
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
								
								</table>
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

function sql_report_after_simulation_deploy(){

require('admin/connection.php');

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
	
	$sql="SELECT [sl]
      ,[order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date] as [Simulation_date]
      ,[pwd_date_pre] as [Customer_delivery_date]
      ,[cwd_date]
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
      ,[upper_leather_3]
      ,[upper_leather_4]
      ,[upper_leather_5]
      ,[socks]
      ,[lining]
      ,[lining2]
      ,[outsole_article]
      ,[pre_shop_order_ref]
      ,[apex_code]
      ,[PI_no]
      ,[agent_responsible]
      ,[im_status]
      ,[order_status]
      ,[totalqty]
      ,[price]
      ,[currency]
      ,[update_status]
      ,[remarks]
      ,[user_id]
      ,[entry_date]
      ,[update_date]
      ,[sample_order_id]
      ,[sample_order_no]
  FROM [temp_tbl_for_pwd_update_history]
	  WHERE [cd_date] BETWEEN '$from' AND '$to' and order_status=1 ";
	$sql.=$condition;
	
	$table_name="order_with_smaple_info";
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='ORDER WITH SAMPLE INFO';
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
	
	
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
			
		
<div class="main-area">			
	<div class="table-content">
		<div class="container-fluid">	
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
					?>
						<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
						<?php
						echo '
	
					</div>
			
					<div class="padded">
			';
			echo "<table class='table table-bordered report ' id='order_summary'><tr><h4>Simulation Date between $from and $to </h4></tr>";
			echo "<tr><th>Order ID</th>";
			
			echo "<th>Shop Order</th>";
			echo "<th>Cust. Code</th>";
			echo "<th>Cust. Name</th>";
			echo "<th>Apex Article</th>";
			echo "<th>Old Article</th>";
			echo "<th>Customer Item</th>";
			echo "<th>Customer Po.No</th>";
			echo "<th>Last</th>";
			echo "<th>Currency</th>";
			echo "<th>Price</th>";
			echo "<th>Quantity</th>";
			echo "<th width='70px'>CD Date</th>";
			echo "<th width='70px'>Simulation Date</th>";
			
			$totalQuantity=0;
			
			while (odbc_fetch_array($rs)){
			
			$order_id=odbc_result($rs,"order_id");
			$cust_code=odbc_result($rs,"cust_code");
			$cust_name=odbc_result($rs,"cust_name");
			$cust_po_no=odbc_result($rs,"cust_po_no");
			$po_ref_no=odbc_result($rs,"po_ref_no");
			$order_receive_date=odbc_result($rs,"order_receive_date");
			$S_date=odbc_result($rs,"simulation_date");
			$cd_date=odbc_result($rs,"Customer_delivery_date");
			$cwd_date=odbc_result($rs,"cwd_date");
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
			$totalQuantity+=$totalqty;
			echo "<tr><td>".$order_id."</td>";
			echo "<td>".$shop_order_no."</td>";
			echo "<td>".$cust_code."</td>";
			echo "<td>".$cust_name."</td>";
			echo "<td>".$apex_sales_part."</td>";
			echo "<td>".$old_apex_aritcle."</td>";
			echo "<td>".$cust_item_no."</td>";
			echo "<td>".$cust_po_no."</td>";
			echo "<td>".$last."</td>";
			echo "<td>".$currency."</td>";
			echo "<td>".$price."</td>";
			echo "<td>".$totalqty."</td>";
			$x=date("d-M-Y", strtotime($cd_date));
			$simulation_date=date("d-M-Y", strtotime($S_date));
			echo "<td>'".$x."</td>";
			echo "<td>'".$simulation_date."</td>";
			}
			echo "<tr><td colspan='11'>Total Quantity</td><td>".$totalQuantity."</td></tr>";
			echo "</table>";
			echo "</div>";
			echo "</div>";
			echo "</div>";
			
		?> <input type="button" onclick="tableToExcel('order_summary', 'Simulation Date wise Details')" value="Export to Excel"> <?php
	
	}


}

?>