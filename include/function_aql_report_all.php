<?php
/*
 View 	: Customer wise sample and Test status.
 author : Shah Mojjammal Hoque
 create	: 16-02-2017
 */
function search_ins_aql_all_wise(){
	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="home.php" name="sql_search_ins_aql_all_status">
		<input type="hidden" name="sql" value="sql_search_ins_aql_all_status">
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
						<h4>Inspection AQL Status</h4>
					</div>
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						<div class="span12">
							<div class="widget">
								<div class="widget-title">
									<h4>Category/Sub Category Wise AQL Status</h4>
								</div>
								<div class="padded">
									<button type="submit"> Submit </button>
									<table class="report">
										<tr>
											<td>Based On :</td>
											<td>
												<select name="based_on" required="required">
													<option value="category" selected>Category</option>
													<option value="sub_category">Sub Category</option>
												</select>
											</td>
											<td></td><td></td>
										</tr>
										<tr>
											<td> CUSTOMER</td>
											<td>
												<select class="input-big" required="required" id="cust" name="cust_code" >
													<option value="All">All Customer</option> 
													<?php
													if($_SESSION["SESS_PREVELIGE"]=="admin"){
														$sql="SELECT * FROM tbl_customer ORDER BY cust_name ASC";
													} else {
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
											<td></td><td></td>
										</tr>
										<tr>
											<td>Date From :</td>
											<td><input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd"/></td>
											<td>Date To :</td>
											<td><input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"/></td>
										</tr>
										<tr>
											
											<td align="right" >Shop Order No</td>
											<?php
											/* 										
											$sql="SELECT shop_order_no FROM tbl_order where order_status=1";	
											$rs=odbc_exec($conn_db,$sql);
											if(!$rs)
											{exit("Error in SQL".$rs);}
											$type_ahead_data='';
											while (odbc_fetch_row($rs))
											{
											$srf_no=odbc_result($rs,"shop_order_no");					
											$type_ahead_data.="&quot;".$srf_no."&quot;,";
											}
											$type_ahead_data=rtrim($type_ahead_data,",");
											*/
											?>
											<td><input class="typeahead" id="shop_order_no" name="shop_order_no" type="text" data-provide="typeahead" autocomplete="off"></td>
											<td></td><td></td>
										</tr>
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

function sql_search_ins_aql_all_status(){
	include 'admin/connection.php';
	$based_on = $_POST['based_on'];
	$cust_code = $_POST['cust_code'];
	$from_dt = $_POST['date_from'];
	$to_dt = $_POST['date_to'];
	$shop_order_no = $_POST['shop_order_no'];
	$condition='';
	
	//print_r($_POST);
	
	if($cust_code == 'All'){
		$condition = "tbl_order.cust_code IS NOT null";
	} else {
		$condition = "tbl_order.cust_code IN ('".$cust_code."')";
	}
	
	if($from_dt != ''){
		$condition = $condition." AND tbl_ins_master.insp_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} else {
		$condition = $condition;
	}
	
	if($shop_order_no != ''){
		$condition = $condition." AND tbl_ins_master.shop_order_no IN ('".$shop_order_no."')";
	} else {
		
		$condition = $condition;
	}
	?>
	<script>document.title = "AQL STATUS";</script>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br />loading..</div>
			</li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;" class="navbar">
					<h4>AQL STATUS <?php if ($from_dt != '') { ?>[<i>Date between : <?php echo $from_dt ." and ". $to_dt; ?></i>]<?php } ?></h4>
				</div>
			</div>
			<div class="panel panel-default">
			<div class="panel-heading">
			</div>
				<?php 
				$q="SELECT tbl_ins_master.[shop_order_no] ,tbl_ins_master.[order_id] ,tbl_order.cust_name ,[cat_name] 
						,[checking_area] 
						,[status] ,tbl_ins_ibobservation.[remarks] ,tbl_ins_master.[user_id] ,tbl_ins_master.[entry_date]
						 ,tbl_ins_master.insp_date ,tbl_ins_ibobservation.[file_path] 
						 FROM [tbl_ins_ibobservation] tbl_ins_ibobservation LEFT OUTER JOIN tbl_ins_master tbl_ins_master 
						 on tbl_ins_master.insp_id=tbl_ins_ibobservation.insp_id left outer join tbl_order tbl_order 
						 on tbl_order.order_id=tbl_ins_ibobservation.order_id 
						 WHERE  $condition";
										
				
				 $_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME']="IB Observation with Image";
				 $_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY']=$q;
				
				?>
				<a href="ib_observation_excel.php" class="btn" target="_blank">Download Defect Remarks with Image</a>
				
			
			<?php if($based_on == 'sub_category'){ ?>
				<div class="panel-body table-responsive">
				<?php
				$columns='';
				$query = "select checking_area from tbl_ins_checking_area where cat_id is not null GROUP BY checking_area order by checking_area;";
				$rrs = odbc_exec($conn_db,$query);
				$rs2 = odbc_exec($conn_db,$query);
				if(odbc_num_rows($rs2)>0){
					while(odbc_fetch_row($rrs)){
						$val = odbc_result($rrs,'checking_area');
						$columns.= "[".$val."],";
					}
					$columns = rtrim($columns,",");
				$sql_aql="select [Customer],[Order Id],[Shop Order],[Insp Date],$columns
					   from (
					 SELECT [tbl_ins_master].[insp_date] as [Insp Date],[tbl_order].[cust_code]
,[tbl_order].[cust_name] as [Customer]
,[tbl_ins_master].[order_id] as [Order Id]
,[tbl_ins_master].[shop_order_no] as [Shop Order],[checking_area], [status] 

from 
  [tbl_ins_master]left outer join [tbl_order]on [tbl_ins_master].[order_id] = [tbl_order].[order_id] 
   left outer join  [tbl_ins_ibobservation] on [tbl_ins_ibobservation].insp_id = [tbl_ins_master].insp_id
		  WHERE
						".$condition." AND (tbl_ins_master.active = 1) AND (tbl_ins_master.insp_type = 'IB Inspection')
					 ) as X
					 PIVOT (
					 max([status])
					    for [checking_area] in ($columns)
					 ) as PVT GROUP BY [Customer],[Order Id],[Shop Order],[Insp Date],$columns;";
					$rss=odbc_exec($conn_db,$sql_aql);
					$rs23=odbc_exec($conn_db,$sql_aql);
					$count=odbc_num_rows($rs23);
					if($count<1){
						echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
						exit;
					}
					$fields= odbc_num_fields($rss);
					$rs_fps = odbc_exec($conn_db,$sql_aql);		
					if($rs_fps){
						echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
							<thead>
								<tr>';
									echo '<th class="alert alert-success" style="width:50px !important;">Month</th>';
									for($x=1;$x<=$fields;$x++){
										echo '<th class="alert alert-success">'. odbc_field_name($rss,$x). '</th>';
									}
								echo '</tr>
							</thead>
							<tbody>';
								$rid=0;
								while(odbc_fetch_row($rss)){
									$rid++;
									echo '<tr class="row_order">';
									//echo '<td>'.odbc_result($rss,"shop_order_no").'</td>';
									echo '<td>';
									$yrdata= strtotime(odbc_result($rss,"Insp Date"));
									echo date('M', $yrdata);									
									echo '</td>';
										for($x=1;$x<=$fields;$x++){
											$rsd = odbc_result($rss,$x);
											if($rsd === NULL) {
												echo '<td>OK</td>';
											} else  {
												echo '<td>'.$rsd.'</td>';
											}
										}
									echo '</tr>';
								}
					
							echo '</tbody>
						</table>';
					}
				} ?>
				</div>
				<?php } else { ?>
				<div class="panel-body table-responsive">
				<?php
				$columns='';
				$query = "select cat_name from tbl_ins_checking_area where cat_id is not null GROUP BY cat_name order by cat_name;";
				$rrs = odbc_exec($conn_db,$query);
				$rs2 = odbc_exec($conn_db,$query);
				if(odbc_num_rows($rs2)>0){
					while(odbc_fetch_row($rrs)){
						$val = odbc_result($rrs,'cat_name');
						$columns.= "[".$val."],";
					}
					$columns = rtrim($columns,",");
					$sql_aql="select [Customer],[Order Id],[Shop Order],[Insp Date],$columns
					   from (
						SELECT [tbl_ins_master].[insp_date] as [Insp Date],[tbl_order].[cust_code],
						[tbl_order].[cust_name] as [Customer],[tbl_ins_master].[order_id] as [Order Id]
						,[tbl_ins_master].[shop_order_no] as [Shop Order],[cat_name]
						, [status] from [tbl_ins_master] 
						left outer join [tbl_order]  on [tbl_ins_master].[order_id] = [tbl_order].[order_id] 
						left outer join [tbl_ins_ibobservation] on [tbl_ins_ibobservation].[order_id] = [tbl_order].[order_id] 
						 WHERE
						".$condition." AND (tbl_ins_master.active = 1) AND (tbl_ins_master.insp_type = 'IB Inspection')
					 ) as X
					 PIVOT (
					 max([status])
					    for [cat_name] in ($columns)
					 ) as PVT GROUP BY [Customer],[Order Id],[Shop Order],[Insp Date],$columns;";
					$rss=odbc_exec($conn_db,$sql_aql);
					$rs23=odbc_exec($conn_db,$sql_aql);
					$count=odbc_num_rows($rs23);
					if($count<1){
						echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
						exit;
					}
					$fields= odbc_num_fields($rss);
					$rs_fps = odbc_exec($conn_db,$sql_aql);		
					if($rs_fps){
						echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
							<thead>
								<tr>';
									echo '<th class="alert alert-success" style="width:50px !important;">Month</th>';
									for($x=1;$x<=$fields;$x++){
										echo '<th class="alert alert-success" style="color: black;text-align: center;">'. odbc_field_name($rss,$x). '</th>';
									}
								echo '</tr>
							</thead>
							<tbody>';
								$rid=0;
								while(odbc_fetch_row($rss)){
									$rid++;
									echo '<tr class="row_order">';
									echo '<td>';
									$yrdata= strtotime(odbc_result($rss,"Insp Date"));
									echo date('M', $yrdata);									
									echo '</td>';
										for($x=1;$x<=$fields;$x++){
											$rsd = odbc_result($rss,$x);
											if($rsd === NULL) {
												echo '<td style="color: black;text-align: center;">OK</td>';
											} else  {
												echo '<td style="color: black;text-align: center;">'.$rsd.'</td>';
											}
										}
									echo '</tr>';
								}
					
							echo '</tbody>
						</table>';
					}
				} ?>
				</div>
				<?php }
				?>

			</div>
		</div>
	</div>
<?php

}
