<?php
/**
*  order summary Report
*/

function order_change_report(){
?>
		<form method="POST" action="home.php" name="order_change_report">
		<input type="hidden" name="sql" value="sql_order_change_report">
		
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
			<h4> Order change Information</h4>
		</div>
	</div>
	
	
	
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span5">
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


function order_change_report_result(){
	
	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];


$type=$_POST['report_type'];
	
	if($type=="table"){


		$sql="SELECT view_change.order_id, view_change.cust_code, view_change.cust_name, view_change.cust_po_no,
 view_change.po_ref_no, view_change.order_receive_date, view_change.cd_date, view_change.shop_order_no,
 view_change.confirm_status, view_change.order_type, view_change.Priority, view_change.cust_item_no, 
view_change.apex_sales_part, view_change.upper_leather_1, view_change.upper_leather_2, view_change.upper_leather_3,
 view_change.upper_leather_4, view_change.upper_leather_5, view_change.socks, view_change.lining, view_change.lining2, 
view_change.outsole_article, view_change.pre_shop_order_ref, view_change.PI_no, view_change.agent_responsible, 
view_change.totalqty, view_change.price, view_change.entry_date, view_change.rd_date, view_change.data, 
tbl_released_order_om.entry_date,view_change.update_date
 FROM   AFLDB.dbo.view_change view_change INNER JOIN AFLDB.dbo.tbl_released_order_om tbl_released_order_om ON
view_change.order_id=tbl_released_order_om.order_id
WHERE tbl_released_order_om.entry_date BETWEEN '$from' AND '$to' and tbl_released_order_om.im_status='RELEASED APPEND'
 ORDER BY view_change.order_id, view_change.cust_code, view_change.data DESC
";


	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
	
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='Order Change Information';
	
	
		$rs=odbc_exec($conn_db,$sql);
		if(!$rs)
			{exit("Error in SQL".$rs);}	
			$count= odbc_num_rows($rs);
			if($count<1)
			{
				echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between '.$from.' and '.$to.' </div>';
			}else{
			echo '
			
				<div class="row-fluid">
					<div class="span12">
						<div class="widget">
							<div class="widget-title">';
							?>
							<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
							<!--	<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('order_change', 'Order Change')"></a> -->
								<?php
								echo '
			
							</div>
					
							<div class="padded">
					
					';
					echo "<table class='table table-bordered report' id='order_change'><tr><h4> Date range between $from and $to </h4></tr>";
					echo "<tr><th>Order ID</th>";
					echo "<th>Cust Name</th>";
					echo "<th>Update Date</th>";
					echo "<th>Status</th>";
					
					while( odbc_fetch_row($rs)){
						
						$order_id= odbc_result($rs,"order_id");
						$cust_name= odbc_result($rs,"Cust_name");
						$entry_date= date("Y-m-d",strtotime(odbc_result($rs,"entry_date")));
						$update_date= odbc_result($rs,"update_date");
						$data= odbc_result($rs,"data");
						
						echo '<tr><td>'.$order_id.'</td>';
						echo '<td>'.$cust_name.'</td>';
						echo '<td>'.$update_date.'</td>';
						echo '<td>'.$data.'</td><tr>';
					
					}
					
			}

	}else{
	

	
	
		$query="   SELECT view_change.order_id, view_change.cust_code, view_change.cust_name, view_change.cust_po_no,
 view_change.po_ref_no, view_change.order_receive_date, view_change.cd_date, view_change.shop_order_no,
 view_change.confirm_status, view_change.order_type, view_change.Priority, view_change.cust_item_no, 
view_change.apex_sales_part, view_change.upper_leather_1, view_change.upper_leather_2, view_change.upper_leather_3,
 view_change.upper_leather_4, view_change.upper_leather_5, view_change.socks, view_change.lining, view_change.lining2, 
view_change.outsole_article, view_change.pre_shop_order_ref, view_change.PI_no, view_change.agent_responsible, 
view_change.totalqty, view_change.price, view_change.entry_date, view_change.rd_date, view_change.data, 
tbl_released_order_om.entry_date
 FROM   AFLDB.dbo.view_change view_change INNER JOIN AFLDB.dbo.tbl_released_order_om tbl_released_order_om ON
view_change.order_id=tbl_released_order_om.order_id
WHERE tbl_released_order_om.entry_date BETWEEN '$from' AND '$to' and tbl_released_order_om.im_status='RELEASED APPEND'
 ORDER BY view_change.order_id, view_change.cust_code, view_change.data DESC
";

	$daterange="Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));
	
	
		$filename='rpt_order_change'; 
		$title="Order Summary";
		crystalreport($filename,$query,$title,$daterange);

	}
}

/*****************************************************/



function order_change_report_im_area(){
?>
		<form method="POST" action="home.php" name="order_change_report_im_area">
		<input type="hidden" name="sql" value="sql_order_change_report_im_area">
		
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
			<h4> Order change Information in IM Table</h4>
		</div>
	</div>
	
	
	
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span5">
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
							<input type="radio" name="report_type" value="all" checked="checked"> With All Change </input>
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
							<input type="radio" name="report_type" value="initial"> With Initial Data </input>
							</td>
							</tr>
							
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


function order_change_report_result_im_area(){
	
	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];


$type=$_POST['report_type'];
	
	if($type=="all"){


		$sql="SELECT [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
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
      ,[rd_date]
      ,[rd_sys_update]
      ,convert(date,[update_date]) as update_date
      ,convert(time,[update_date]) as update_time
	  from tbl_order_history WHERE entry_date BETWEEN '$from' AND '$to' order by entry_date, order_id, update_date";

		}else{		
			$sql="	SELECT [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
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
      ,[rd_date]
      ,[rd_sys_update]
      ,convert(date,[update_date]) as update_date
      ,convert(time,[update_date]) as update_time  FROM [tbl_order_history] A   where entry_date between '$from' AND '$to'  and update_date=(SELECT MIN(B.update_date) as update_date from [tbl_order_history] B where A.order_id=B.order_id ) order by A.entry_date, A.order_id, A.update_date";
		}
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
	
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='Order Change Information';
	
	$sl=1;
		$rs=odbc_exec($conn_db,$sql);
		if(!$rs)
			{exit("Error in SQL".$rs);}	
			$count= odbc_num_rows($rs);
			if($count<1)
			{
				echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between '.$from.' and '.$to.' </div>';
			}else{
			echo '
			
				<div class="row-fluid">
					<div class="span12">
						<div class="widget">
							<div class="widget-title">';
							?>
							<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
							<!--	<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('order_change', 'Order Change')"></a> -->
								<?php
								echo '
			
							</div>
					
							<div class="padded">
					
					';
					echo "<table class='table table-bordered report' id='order_change'><tr><h4> Date range between $from and $to </h4></tr>";
					echo "<tr>";
					echo "<th>Order ID</th>";
					echo "<th>Cust Name</th>";
					echo "<th>Customer PO No</th>";
					echo "<th>Article</th>";
					echo "<th>Last</th>";
					echo "<th>Entry Date</th>";
					echo "<th>Updated at</th>";
					echo "<th>Updated Time</th>";
					
					while( odbc_fetch_row($rs)){
						
						$order_id= odbc_result($rs,"order_id");
						$cust_name= odbc_result($rs,"Cust_name");
						$cust_po_no= odbc_result($rs,"cust_po_no");
						$apex_sales_part= odbc_result($rs,"apex_sales_part");
						$last= odbc_result($rs,"last");
						$cust_po_no= odbc_result($rs,"cust_po_no");
						$entry_date= date("Y-m-d",strtotime(odbc_result($rs,"entry_date")));
						$update_date= odbc_result($rs,"update_date");
						if($update_date<>''){
							$update_time= substr(odbc_result($rs,"update_time"),0,-8);
						}else{
							$update_time="";
							
						}
						
						//$data= odbc_result($rs,"data");
						
						echo '<tr>';
						echo '<td>'.$order_id.'</td>';
						echo '<td>'.$cust_name.'</td>';
						echo '<td>'.$cust_po_no.'</td>';
						echo '<td>'.$apex_sales_part.'</td>';
						echo '<td>'.$last.'</td>';
						echo '<td>'.$entry_date.'</td>';
						echo '<td>'.$update_date.'</td>';
						echo '<td>'.$update_time.'</td>';
						//echo '<td>'.$data.'</td><tr>';
						echo '<tr>';
					$sl++;
					}
					
			}

	
}








?>