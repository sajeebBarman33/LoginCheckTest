<?php

function report_sample_order(){

echo '<form method="POST" action="home.php" name="cust_last_summary">
		<input type="hidden" name="sql" value="report_sample_order_result">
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
			<div style="padding:1px;">
				<h4>Sample Order Report</h4>
			</div>
		</div>		
		
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">
				<div class="widget">
					<div class="widget-title">
						<h5>Select Order ID</h5>
					</div>
			
					<div class="padded">					

		<table width=60%  style="padding:5px" class="report">
		<tr>
			<td style="text-align:right; padding:5px">Date From</td>
			<td><input type="text" align="right" name="date_from" id="date_from" placeholder="yyyy-mm-dd" required="required" /></td>
			<td><input type="radio" name="date_field" value="request_date" checked="checked" />Request Date</td>
			<td><input type="radio" name="date_field" value="delivery_date"/>Delivery Date</td>
			
			
		</tr>
		
		<tr>
			<td  style="text-align:right; padding:5px">Date To</td>
			<td><input type="text"  name="date_to" id="date_to" placeholder="yyyy-mm-dd" required="required"  />	</td>
			
			<td><input type="radio" name="date_field" value="dispatch_date"/>Dispatch Date</td>
			<td><input type="radio" name="date_field" value="entry_date"/>Entry Date</td>
		</tr>
		
		
		</table>
			
		<button type="submit"> Submit </button></form>

	</div>		
	</div>		
	</div>		
		</div>';

}


function report_sample_order_result(){

	 $from=$_POST['date_from'];
	 $to=$_POST['date_to'];
	 $date_field=$_POST['date_field'];


	$title = getcwd().'\\sample_img\\';
		
	 $query=" SELECT tbl_sample_material_dtls.sample_order_id, tbl_sample_order.cust_code, tbl_sample_order.cust_name
 FROM   tbl_sample_material_dtls tbl_sample_material_dtls INNER JOIN tbl_sample_order tbl_sample_order ON tbl_sample_material_dtls.sample_order_id=tbl_sample_order.sample_order_id
 WHERE  tbl_sample_order.$date_field between '$from' and '$to'
 ORDER BY tbl_sample_material_dtls.sample_order_id";
		
		
		$filename='sample_order'; 
		$daterange="";	
		crystalreport($filename,$query,$title,$daterange);
	
}


function rpt_sample_order($sample_order_id){


	$title = getcwd().'\\sample_img\\';
		
		 $query=" SELECT tbl_sample_material_dtls.sample_order_id, tbl_sample_order.cust_code, tbl_sample_order.cust_name
 FROM   tbl_sample_material_dtls tbl_sample_material_dtls INNER JOIN tbl_sample_order tbl_sample_order ON tbl_sample_material_dtls.sample_order_id=tbl_sample_order.sample_order_id
 where tbl_sample_material_dtls.sample_order_id='$sample_order_id'
 ORDER BY tbl_sample_material_dtls.sample_order_id";
		
		
		$filename='sample_order'; 
		$daterange="";	
		crystalreport($filename,$query,$title,$daterange);
	
}

/*++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++*/

?>