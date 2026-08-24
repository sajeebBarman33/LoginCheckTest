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
						<h4>Select Date Range from update date</h4>
						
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
							<input type="radio" name="report_type" value="initial"> With material change Data </input>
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


//function order_change_report_result_im_area_old_2014_10_10(){
function order_change_report_result_im_area_old_2014_10_10(){
	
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



/* 	Order Change
	Create Date: 2014_11_17
	
  */
function order_change_report_result_im_area__3(){

	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];


	$type=$_POST['report_type'];
	
if($type=="all"){

$query_str="SELECT * FROM 
			view_im_order_with_sample 
			where 
			update_date between '$from' and '$to'
			";
		
			
		$res=odbc_exec($conn_db,$query_str);
echo '<div class="row-fluid">
		<div class="span12">
			<div class="widget">
				<div class="widget-title">
					Change Date between : '.$from.' AND '.$to.'
				</div>';
				
		echo 	'<div class="padded table-responsive">';
		
					$table_name='change_report';
						?>		
					
						<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', '<?php echo $table_name;?>')"></a>
						<a href="#" class="csv_export btn btn-primary "><i class="fa fa-file-excel-o fa-2x"></i></a>
					&nbsp;&nbsp;&nbsp;
						
						<?php

			
		echo '<table id="'.$table_name.'" class="table table-condensed csv_export export_xls">';	
		while (odbc_fetch_row($res)){
			$order_id=odbc_result($res,'order_id');
			$approval=odbc_result($res,'approval');
			$Sample_remarks=odbc_result($res,'Sample_remarks');
			$Sample_remarks2=odbc_result($res,'Sample_remarks2');
			$Sample_remarks3=odbc_result($res,'Sample_remarks3');
			
			
			$SQL="SELECT top 2 
					order_id, cust_code, cust_name, cust_po_no, po_ref_no, order_receive_date, cd_date, cwd_date, shop_order_no, work_status, confirm_status, order_type, Priority, cust_item_no, apex_sales_part, old_apex_aritcle, last, upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5, socks, lining, lining2, outsole_article, pre_shop_order_ref, apex_code, PI_no, agent_responsible, im_status, order_status, totalqty, price, currency, update_status, remarks, user_id, entry_date, rd_date, rd_sys_update, update_date, pd_date, sample_order_id, sample_order_no
					FROM tbl_order_history
					WHERE order_id=$order_id
					Order by cust_code, update_date desc;
				";
				
			$rs=odbc_exec($conn_db,$SQL);
			
			if(odbc_num_rows($rs)>1){
				$rs=odbc_exec($conn_db,$SQL);
				$x=fetch2DArray($rs);
				
				$a1=$x[0];
				$a2=$x[1];
				$result=array_diff($a1,$a2);
				if(count($result)>0){

					echo '
					<tr class="row">
									<td  class="alert-alert span4">Order id: '. $order_id.' Customer: '.odbc_result($res,'apex_code').' - '.odbc_result($res,'cust_name').' Article: '.odbc_result($res,'apex_sales_part').' Last: '.odbc_result($res,'last').'
									</td>
									<td class="span4"> </td>
									<td class="span4"> </td>
									
								</tr>
								<tr class="row">
									<td class="alert-alert">Approval Status : '. $approval.' Remarks:  '.$Sample_remarks.' Remarks2:  '.$Sample_remarks2.' Remarks3: '.$Sample_remarks3.'</td>
									<td class="span4"> </td>
									<td class="span4"> </td>
									
								</tr>
								<tr class="row">
								<td class="span4 alert-warning">Field</td>
								<td class="span4 alert-danger">Old Value</td>
								<td class="span4 alert-success">New Value</td>
							</tr>';		
							
					foreach($result as $key=>$value){
						echo "<tr class='row'>
								<td class='span4 alert-warning'>".strtoupper($key)."</td>
								<td class='span4 alert-danger'>'".$x[1][$key]." </td>
								<td class='span4 alert-success'>'".$x[0][$key]."</td>
							</tr>";
					}
					
				}
			}	
		}
		
echo '</table>';
	}else{
	
	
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

echo '		</div>
		</div>
	
</div>';

}




/* 	Order Change
	Create Date: 2014_11_17
	
  */
function order_change_report_result_im_area___old_new(){

	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];


	$type=$_POST['report_type'];
	
if($type!="all"){

$query_str="SELECT * FROM 
			view_im_order_with_sample 
			where 
			update_date between '$from' and '$to'
			order by cust_code,order_id
			";
		
			
		$res=odbc_exec($conn_db,$query_str);
echo '<div class="row-fluid">
		<div class="span12">
			<div class="widget">
				<div class="widget-title">
					Change Date between : '.$from.' AND '.$to.'
				</div>';
				
		echo 	'<div class="padded table-responsive">';
		
					$table_name='change_report';
						?>		
					
						<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', '<?php echo $table_name;?>')"></a>
					<!--	<a href="#" class="csv_export btn btn-primary "><i class="fa fa-file-excel-o fa-2x"></i></a>
					&nbsp;&nbsp;&nbsp;
						-->
						<?php

		$field=array("upper_leather_1","upper_leather_2","upper_leather_3","upper_leather_4","upper_leather_5","socks","lining","lining2","outsole_article","remarks");
	
					
		echo '<div id="no-more-tables"><table id="'.$table_name.'" class="table table-condensed table-bordered">
				<tr>
					<th>Order ID</th>
					<th>Customer Code</th>
					<th>Customer Name</th>
					<th>Article</th>
					<th>Last</th>
					<th>Sample Approval Status</th>
					<th>Remarks</th>
					<th>Remarks2</th>
					<th>Remarks3</th>';
					
					echo "<th class='alert-danger'>Upper 1(Old)</th>";
					echo "<th class='alert-success'>Upper 1(New)</th>";
					echo "<th class='alert-danger'>Upper 2(Old)</th>";
					echo "<th class='alert-success'>Upper 2(New)</th>";
					echo "<th class='alert-danger'>Upper 3(Old)</th>";
					echo "<th class='alert-success'>Upper 3(New)</th>";
					echo "<th class='alert-danger'>Upper 4(Old)</th>";
					echo "<th class='alert-success'>Upper 4(New)</th>";
					echo "<th class='alert-danger'>Upper 5(Old)</th>";
					echo "<th class='alert-success'>Upper 5(New)</th>";
					echo "<th class='alert-danger'>Socks(Old)</th>";
					echo "<th class='alert-success'>Socks(New)</th>";
					echo "<th class='alert-danger'>Lining (Old)</th>";
					echo "<th class='alert-success'>Lining(New)</th>";
					echo "<th class='alert-danger'>Lining2(Old)</th>";
					echo "<th class='alert-success'>Lining2(New)</th>";
					echo "<th class='alert-danger'>Outsole(Old)</th>";
					echo "<th class='alert-success'>Outsole(New)</th>";
					echo "<th class='alert-warning'>Remarks</th>";
					
		echo '</tr>';
		
		while (odbc_fetch_row($res)){
		
			$order_id=odbc_result($res,'order_id');
			$approval=odbc_result($res,'approval');
			$Sample_remarks=odbc_result($res,'Sample_remarks');
			$Sample_remarks2=odbc_result($res,'Sample_remarks2');
			$Sample_remarks3=odbc_result($res,'Sample_remarks3');
			
			
			$SQL="SELECT top 2 
					   upper_leather_1
					  ,upper_leather_2
					  ,upper_leather_3
					  ,upper_leather_4
					  ,upper_leather_5
					  ,socks
					  ,lining
					  ,lining2
					  ,outsole_article
					 
					FROM [tbl_order_history]
					WHERE order_id=$order_id
					Order by  update_date desc;
				";
				
			$rs=odbc_exec($conn_db,$SQL);
			
			if(odbc_num_rows($rs)>1){

			
				$rss=odbc_exec($conn_db,$SQL);
				$x=fetch2DArray($rss);
				
				$arr_a=$x[0];
				$arr_b=$x[1];
							
				$arr_c = array();
				foreach ($arr_a as $key=>$value){
					if($arr_b[$key] == $value){
					   $arr_c[$key.'_new']  = '';
					   $arr_c[$key.'_old']  = '';
					}else{
						
						
						$arr_c[$key.'_old'] = $arr_b[$key];
						$arr_c[$key.'_new'] = $value;
					}
				}
							
				
				$result=array_diff($arr_a,$arr_b);
				
				
				if(count($result)>0){
				
				
					echo '
					<tr>
						<td>'.$order_id.' </td>
						<td>'.odbc_result($res,'cust_code').' </td>
						<td>'.odbc_result($res,'cust_name').' </td>
						<td>'.odbc_result($res,'apex_sales_part').' </td>
						<td>'.odbc_result($res,'last').' </td>
						<td>'. $approval.' </td>
						<td>'.$Sample_remarks.' </td>
						<td>'.$Sample_remarks2.' </td>
						<td>'.$Sample_remarks3.' </td>';		
						$i=0;
						foreach($arr_c as $key=>$val){
							if($i%2==0){
								$class="class='span4 alert-danger'";
							}else{
								$class="class='span4 alert-success'";
							}
							echo "
									<td ".$class." >".$val." </td>
								";
							$i++;
						}
						echo '<td class="alert-warning">'.odbc_result($res,'remarks').'</td>';
				echo "</tr>";
				}
			}	
		}
		
echo '</table></div>'; // no-more-tables end
	}else{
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
	  from tbl_order_history WHERE entry_date BETWEEN '$from' AND '$to' order by entry_date, order_id, 
	  update_date";
	  
	  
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

echo '		</div>
		</div>
	
</div>';
}

function order_change_report_result_im_area__change_again_somossa(){

	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];


	$type=$_POST['report_type'];
	
if($type!="all"){

require('admin/connection.php');



$sql="SELECT 
		ord_h.order_id,ord_h.cust_code,ord_h.cust_name,ord_h.last,ord_h.apex_sales_part,ord_h.update_date,
		ord_h.upper_leather_1,ord_h.upper_leather_2,ord_h.upper_leather_3,ord_h.upper_leather_4,ord_h.upper_leather_5,
		ord_h.lining,ord_h.lining2, ord_h.outsole_article,ord_h.socks,ord_h.remarks,smp.approval, smp.remarks as [Sample Remarks],smp.remarks2 as [Sample Remarks2],smp.remarks3 as [Sample Remarks3]
		FROM tbl_order_history ord_h left outer join tbl_sample_order smp
		on ord_h.sample_order_id=smp.sample_order_id
		WHERE
		ord_h.order_id in( SELECT distinct order_id FROM tbl_order_history where update_date between '$from' and '$to')
		
		order by ord_h.order_id,update_date
		";

/* 
GROUP BY 
		ord_h.order_id,ord_h.cust_code,ord_h.cust_name,ord_h.last,ord_h.apex_sales_part,ord_h.update_date,
		ord_h.upper_leather_1,ord_h.upper_leather_2,ord_h.upper_leather_3,ord_h.upper_leather_4,ord_h.upper_leather_5,
		ord_h.lining,ord_h.lining2, ord_h.outsole_article,ord_h.socks,ord_h.remarks,smp.approval, smp.remarks,smp.remarks2,smp.remarks3
		having count(ord_h.order_id)>1
		
 */
 
//ord_h.cd_date between '2014-10-01' and '2015-12-20'

$res=odbc_exec($conn_db,$sql);

//$arr= fetch2DArray($rs);
$arr= array();
$i=0;
$j=0;
$field=array("upper_leather_1","upper_leather_2","upper_leather_3","upper_leather_4","upper_leather_5","socks","lining","lining2","outsole_article");
	
$arr2=array();
$arr3=array();
echo '
	<div class="span12">
		<div class="widget">
		<div class="widget-title">
		</div>
		<div class="padded">';
echo '<div class="table-responsive" id="no-more-tables">';
echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">';

echo "<thead><tr>";
	for ($z = 1; $z<= odbc_num_fields($res); $z++)
			{        
				echo "<th>". odbc_field_name($res, $z)."</th>";
			}
		echo "</tr></thead><tbody>";
		
while(odbc_fetch_row($res)){

	for ($j = 1; $j <= odbc_num_fields($res); $j++)
			{        
				 $field_name = odbc_field_name($res, $j);
				 $ar[$field_name] = odbc_result($res, $field_name);
			}

			
		if($i==0){

				$arr3=$ar;
				
				echo "<tr>";
				foreach($ar as $k=>$v){
					echo "<td>".$v."</td>";
				}
				echo "</tr>";
				
		}else{
				
				$sl=0;
				foreach($field as $key=>$val){
					if($arr3[$val]!=$ar[$val]){
					$sl++;	
					}
				}
				if($sl>0){				
					echo "<tr>";
					foreach($ar as $k=>$v){
						echo "<td>".$v."</td>";
					}
					echo "</tr>";
					$arr3=$ar;
				
				}
				
		}
	$i++;
}
echo "<tbody></table>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";

	}else{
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
	  from tbl_order_history WHERE entry_date BETWEEN '$from' AND '$to' order by entry_date, order_id, 
	  update_date";
	  
	  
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

echo '		</div>
		</div>
	
</div>';
}


function order_change_report_result_im_area(){

	include('admin/connection.php');
	
	$from=$_POST['date_from'];
	$to=$_POST['date_to'];


	$type=$_POST['report_type'];
	
if($type!="all"){

require('admin/connection.php');

 $query_str="SELECT order_id
			FROM 	tbl_order_history
			WHERE	update_date between '$from' and '$to'
			GROUP BY order_id
			order by order_id";

$recordset=odbc_exec($conn_db,$query_str);
echo '
		<div class="span12">
			<div class="widget">
			<div class="widget-title">
			</div>
			<div class="padded">';
	echo '<div class="table-responsive" id="no-more-tables">';
	echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">';

	
	echo "<thead><tr>
			<th>Order ID</th>
			<th>Cust Code</th>
			<th>Cust Name</th>
			<th>Last</th>
			<th>Article</th>
			<th>Shop Order No</th>
			<th>Update Date</th>
		
			<th>Upper 1</th>
			<th>Upper 2</th>
			<th>Upper 3</th>
			<th>Upper 4</th>
			<th>Upper 5</th>
			<th>Lining</th>
			<th>Lining 2</th>
			<th>Outsole</th>
			<th>Socks</th>
			<th>Order Remarks</th>
			<th>Sample Approval</th>
			<th>Sample Remarks</th>
			<th>Sample Remarks 2</th>
			<th>Sample Remarks 3</th>
		</tr></thead>
		<tbody>";


while(odbc_fetch_row($recordset)){

	
	$order_id=odbc_result($recordset,'order_id');
	
	

	$sql="SELECT 
			ord_h.order_id,ord_h.cust_code,ord_h.cust_name,ord_h.last,ord_h.apex_sales_part,
			omd.shop_order_no,
			convert(date,ord_h.update_date) as update_date,
			convert(time,ord_h.update_date) as update_time,
			ord_h.upper_leather_1,ord_h.upper_leather_2,ord_h.upper_leather_3,ord_h.upper_leather_4,ord_h.upper_leather_5,
			ord_h.lining,ord_h.lining2, ord_h.outsole_article,ord_h.socks,ord_h.remarks,smp.approval, smp.remarks as SampleRemarks,smp.remarks2 as SampleRemarks2,smp.remarks3 as SampleRemarks3
			FROM tbl_order_history ord_h left outer join tbl_sample_order smp
			on ord_h.sample_order_id=smp.sample_order_id
			left outer join tbl_om_data omd
			ON ord_h.order_id=omd.order_id
			WHERE
			ord_h.order_id in($order_id)
			order by convert(date,ord_h.update_date),convert(time,ord_h.update_date)
			";

	$res=odbc_exec($conn_db,$sql);
	
	
	$arr= array();
	$i=0;
	$j=0;
	$field=array("upper_leather_1","upper_leather_2","upper_leather_3","upper_leather_4","upper_leather_5","socks","lining","lining2","outsole_article");
		
	$arr2=array();
	$arr3=array();
	
	//$total_row=best_odbc_num_rows($res);
	$array= fetch2DArray($res);
	
	$print_array=array();
	
	if(count($array)>0){
		$u=0;
		for($mm=0;$mm<count($array);$mm++){
				
			$b=$array[$mm];
			if($mm==0){	
				$a=$b;
				continue;
			}
			
			
			if($mm==count($array)-1){
					$sl=0;
					foreach($field as $key=>$val){
						if($a[$val]!=$b[$val]){
						$sl++;	
						}
					}
					
					if($sl>0){
						$print_array[$u]=$a;
						$a=array();
						$a=$b;	
						$u++;
						$print_array[$u]=$a;
						$u++;
					}else{	
					$print_array[$u]=$b;
							$u++;
					}		
			}else{
			
			$sl=0;
				foreach($field as $key=>$val){
					if($a[$val]!=$b[$val]){
					$sl++;	
					}
				}
				if($sl>0){
					$print_array[$u]=$a;
					$a=array();
					$a=$b;	
					$u++;
				}
			
			}
		}
		$ppp=0;
		
		if(count($print_array)>1){
			
			$start = date("Y-m-d",strtotime($from));
			$end =   date("Y-m-d",strtotime($to));

			
			foreach($print_array as $pp=>$ar){
				$dates=date("Y-m-d",strtotime($ar['update_date']));
				if($dates>=$start && $dates<=$end){
					$ppp++;
				}
				
			}
				
			if($ppp>0){
				
				foreach($print_array as $pp=>$ar){
						echo "<tr>";
							echo "<td>".$ar['order_id']."</td>";
							echo "<td>".$ar['cust_code']."</td>";
							echo "<td>".$ar['cust_name']."</td>";
							echo "<td>".$ar['last']."</td>";
							echo "<td>".$ar['apex_sales_part']."</td>";
							echo "<td>".$ar['shop_order_no']."</td>";
							echo "<td>".date('d-M-Y',strtotime($ar['update_date']))."</td>";
							echo "<td>".$ar['upper_leather_1']."</td>";
							echo "<td>".$ar['upper_leather_2']."</td>";
							echo "<td>".$ar['upper_leather_3']."</td>";
							echo "<td>".$ar['upper_leather_4']."</td>";
							echo "<td>".$ar['upper_leather_5']."</td>";
							echo "<td>".$ar['lining']."</td>";
							echo "<td>".$ar['lining2']."</td>";
							echo "<td>".$ar['outsole_article']."</td>";
							echo "<td>".$ar['socks']."</td>";
							echo "<td>".$ar['remarks']."</td>";
							echo "<td>".$ar['approval']."</td>";
							echo "<td>".$ar['SampleRemarks']."</td>";
							echo "<td>".$ar['SampleRemarks2']."</td>";
							echo "<td>".$ar['SampleRemarks3']."</td>";
						echo "</tr>";
					
				}
			}

		}	
	}
	
	
	
} // order id wise loop

echo "<tbody></table>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";

	}else{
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
	  from tbl_order_history WHERE entry_date BETWEEN '$from' AND '$to' order by entry_date, order_id, 
	  update_date";
	  
	  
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

echo '		</div>
		</div>
	
</div>';
}




?>