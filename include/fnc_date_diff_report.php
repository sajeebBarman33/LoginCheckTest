
<?php

function date_trend (){

include('admin/connection.php');
$user_id= $_SESSION['SESS_MEMBER_ID'];

?>
		<form method="POST" action="home.php" name="date_trend">
		<input type="hidden" name="sql" value="date_trend_submit">
		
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
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
				
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
						<h4>Order Production status</h4>
						
						</div>
						
						<div class="padded">
						
							<button type="submit"> Submit </button>
	
							<table class="report">
							<tr>
								<td>
								Based On : 
								</td>
								<td>
								<select name="based_on" required="required">
									<option value="cust_po_date" selected>PO Date</option>
									<option value="pd_date">PD Date</option>
								</select>
								</td>
								<td>
								Date From : 
								</td>
								<td>
								<input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd" required="required"/>
								</td>
								
								
							<tr>
								
								<td> CUSTOMER</td><td>
								 <SELECT class="input-big" required="required" id="cust_list" name="cust_code" >
									<option value="All">All</option> 
									<?php
										$sql="SELECT cust_code, cust_name from tbl_customer where [IM_responsable] is not null";
										
										$res=odbc_exec($conn_db,$sql);
										while(odbc_fetch_row($res)){
											echo '<option value="'.odbc_result($res,"cust_code").'">'.odbc_result($res,"cust_name").'</option>';
										}
									?>
								</SELECT>
								</td>

						
								<td>
								Date To :
								</td>
								<td>
								<input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"  required="required"/>
								</td>
								
							
							</tr>
								
							<tr>
							
							</table>
						</div>
					</div>
				</div>
				
			</div>
		
		</form>
		<?php

	
}

function date_trend_submit(){



$from=$_POST['date_from'];
$to=$_POST['date_to'];
$based_on=$_POST['based_on'];
$cust_code=$_POST['cust_code'];

$conditiond='';
if($cust_code!='All'){
	$conditiond.="AND a.cust_code='$cust_code'";
}

include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];

$SQL="select 
	a.order_id, a.cust_name, a.apex_sales_part, a.last, a.order_type, a.totalqty,
	a.sample_order_no, 
	(case when b.request_date='1970-01-01' then Null else  b.request_date end ) sample_req_date, 
	(case when b.dispatch_date='1970-01-01' then Null else  b.dispatch_date end ) sample_dispatch_date,
	b.delivery_date sample_delivery_date,
	(case when a.order_receive_date='1970-01-01' then Null else a.order_receive_date end ) order_receive_date, a.cd_date,
	DATEDIFF(d, (case when b.request_date='1970-01-01' then Null else  b.request_date end ), a.cd_date) SRF_Req_VS_CD_Date
	,DATEDIFF(d, (case when b.dispatch_date='1970-01-01' then Null else  b.dispatch_date end ), a.cd_date) Dispatch_Date_VS_CD_Date
	,DATEDIFF(d, (case when b.dispatch_date='1970-01-01' then Null else  b.dispatch_date end ),(case when a.order_receive_date='1970-01-01' then Null else a.order_receive_date end )) dispatch_Date_VS_ord_rec_Date
	,DATEDIFF(d, (case when b.dispatch_date='1970-01-01' then Null else  b.dispatch_date end ),(case when b.delivery_date='1970-01-01' then Null else b.delivery_date end )) smp_dispatch_VS_Delivery_Date
from
	tbl_order a left outer join
	tbl_sample_order b
on 
	a.sample_order_no=b.sample_order_no
	WHERE a.order_status=1 AND a.$based_on between '$from' and '$to' 
	$conditiond
order by 
		a.cust_name, cd_date desc";
		
$rs=odbc_exec($conn_db,$SQL);

?>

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
	</div>
		<div class="container-fluid">
			<div class="row-fluid">
			<div class="widget">
				<div class="widget-title">
				<?php
				Echo '<strong>CUSTOMER :</strong> <span class="label">'.$cust_code.'</span> ';
				Echo ' <strong> '.strtoupper(str_replace("_"," ",$based_on)).' BETWEEN :  <span class="label">'.$from.' </span> AND <span class="label">'.$from.'</span></strong>';
				
				?>
				</div>
				
				<div class="padded table-responsive">
				
				<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
					<thead>
						<th>Order ID</th>
						<th>Customer</th>
						<th>Article</th>
						<th>Last</th>
						<th>Order Type</th>
						<th>Quantity</th>
						<th>SRF No.</th>
						<th>Sample Req. Date</th>
						<th>Sample Dispatch Date</th>
						<th>Sample Delivery Date</th>
						<th>Order Receive Date</th>
						<th>CD Date</th>
						<th>Sample Req. VS CD Date</th>
						<th>Sample Dispatch VS CD Date</th>
						<th>Sample Dispatch VS Order Receive Date</th>
						<th>Sample Dispatch VS Delivery Date</th>
					</thead>
					<tbody>
				<?php
					while (odbc_fetch_row($rs)){
						
						$sample_req_date=odbc_result($rs,"sample_req_date");
						if($sample_req_date<>''){
							$sample_req_date=date("d-M-Y",strtotime($sample_req_date));
						}
						$sample_dispatch_date=odbc_result($rs,"sample_dispatch_date");
						if($sample_dispatch_date<>''){
							$sample_dispatch_date=date("d-M-Y",strtotime($sample_dispatch_date));
						}
						$sample_delivery_date=odbc_result($rs,"sample_delivery_date");
						if($sample_delivery_date<>''){
							$sample_delivery_date=date("d-M-Y",strtotime($sample_delivery_date));
						}
						$order_receive_date=odbc_result($rs,"order_receive_date");
						if($order_receive_date<>''){
							$order_receive_date=date("d-M-Y",strtotime($order_receive_date));
						}
						$cd_date=odbc_result($rs,"cd_date");
						if($cd_date<>''){
							$cd_date=date("d-M-Y",strtotime($cd_date));
						}	
							
						echo '<tr>
							<td>'.odbc_result($rs,"order_id").'</td>
							<td>'.odbc_result($rs,"cust_name").'</td>
							<td>'.odbc_result($rs,"apex_sales_part").'</td>
							<td>'.odbc_result($rs,"last").'</td>
							<td>'.odbc_result($rs,"order_type").'</td>
							<td>'.odbc_result($rs,"totalqty").'</td>
							<td>'.odbc_result($rs,"sample_order_no").'</td>
							<td>'.$sample_req_date.'</td>
							<td>'.$sample_dispatch_date.'</td>
							<td>'.$sample_delivery_date.'</td>
							<td>'.$order_receive_date.'</td>
							<td>'.$cd_date.'</td>
							<td>'.odbc_result($rs,"SRF_Req_VS_CD_Date").'</td>
							<td>'.odbc_result($rs,"Dispatch_Date_VS_CD_Date").'</td>
							<td>'.odbc_result($rs,"dispatch_Date_VS_ord_rec_Date").'</td>
							<td>'.odbc_result($rs,"smp_dispatch_VS_Delivery_Date").'</td>
							
						</tr>';
					}
				?>
					</tbody>
				</table>
				
				</div>
			</div>
	</div>
</div>

<?php

}

?>