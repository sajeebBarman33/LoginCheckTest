<?php
/* 
* File Name: function_om_report.php
* Included finctions
* 1. customer_po_month
* 2. customer_po_month_result
 */


function customer_po_month(){


?>
<form method="POST" action="home.php" name="customer_po_month">
		<input type="hidden" name="sql" value="sql_customer_po_month">
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_order_release" id="im_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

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
			<div style="padding:1px;">
				<h4>Planned delivery date wise OM Report</h4>
			</div>
		</div>		
		
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">
				<div class="widget">
					<div class="widget-title">
						<h5>Select Date range & criteria </h5>
					</div>
			
					<div class="padded">					

		<table width=80%  style="padding:5px" class="report">
		<tr>
			<td style="text-align:right; padding:5px">Date From</td>
			<td><input type="text" align="right" name="date_from" id="date_from" placeholder="yyyy-mm-dd" required="required" /></td>
		
			<td><input type="checkbox" name="customer" value="customer"" id="customer" /> Customer </td>
			<td><input type="checkbox" name="cust_po_no" value="cust_po_no" id="cust_po_no" /> Customer PO No</td>	
			<!--
			<td><input type="checkbox" name="month_wise" value="month_wise" id="month_wise" /> Month Wise</td>
			-->
			
			
			
			
		</tr>
		
		<tr>
			<td  style="text-align:right; padding:5px">Date To</td>
			<td><input type="text"  name="date_to" id="date_to" placeholder="yyyy-mm-dd" required="required"  />	</td>
		
		
			<td><input type="checkbox" name="last" value="last"" id="last" /> Last</td>
		<td><input type="checkbox" name="apex_sales_part" value="name="apex_sales_part" /> Apex Sales Part </td>
		</tr>
		
		
		</table>
			
		<button type="submit"> Submit </button></form>

	</div>		
	</div>		
	</div>		
		</div>
		
		<?php

}

function customer_po_month_result(){

  $from=$_POST['date_from'];
  $to=$_POST['date_to'];
  $daterange="Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));

 $query=" SELECT tbl_released_order_om.cust_po_no, tbl_released_order_om.cust_name, 
 FROM   AFLDB.dbo.tbl_released_order_om tbl_released_order_om INNER JOIN AFLDB.dbo.tbl_om_data tbl_om_data ON tbl_released_order_om.order_id=tbl_om_data.order_id WHERE tbl_released_order_om.order_status=1 and tbl_om_data.pd_date between '$from' and '$to'";
 
	
  if(isset($_POST['customer'])  && isset($_POST['cust_po_no']) && !isset($_POST['last'])){
	
		
		$filename='cust_po_month'; 
		echo $title="Customer PO No wise Monthly Order Quantity";
		
		crystalreport($filename,$query,$title,$daterange);
  
  }
  if(isset($_POST['customer'])  && !isset($_POST['cust_po_no']) && !isset($_POST['last'])){
	
		
		$filename='om_cust_order_month'; 
		echo $title="Customer wise Monthly Order Quantity";
		
		crystalreport($filename,$query,$title,$daterange);
  
  }

   if(isset($_POST['customer']) && isset($_POST['last'])&& isset($_POST['cust_po_no'])){
	
		
		$filename='om_cust_last_po_month'; 
		 $title="Customer PO No wise Last wise Monthly Order Quantity";
		
		crystalreport($filename,$query,$title,$daterange);

  }
   if(isset($_POST['customer']) && isset($_POST['last'])&& !isset($_POST['cust_po_no'])){
	
		
		$filename='om_cust_last_month'; 
		 $title="Customer Last wise Monthly Order Quantity";
		
		crystalreport($filename,$query,$title,$daterange);

  }

  
}




?>