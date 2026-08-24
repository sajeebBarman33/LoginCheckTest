<?php
/*
 View 	: Customer wise sample and Test status.
 author : Shah Mojjammal Hoque
 create	: 16-02-2017
 */
function credit_note_all_status(){
	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="home.php" name="sql_credit_note_all_status">
		<input type="hidden" name="sql" value="sql_credit_note_all_status">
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
						<h4>Credit Note All Status</h4>
					</div>
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						<div class="span12">
							<div class="widget">
								<div class="widget-title">
									<h4>Credit Note All Status</h4>
								</div>
								<div class="padded">
									<button type="submit"> Submit </button>
									<table class="report">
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
											<td></td><td></td><td></td>
										</tr>
										<!-- <tr>
											<td>Date Type :</td>
											<td>
												<select name="date_typ">
													<option value="" selected></option>
													<option value="cd_date">CD Date</option>
													<option value="pd_date">PD Date</option>
													<option value="rd_date">RD Date</option>
												</select>
											</td>
											<td>Date From :</td>
											<td><input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd"/></td>
											<td>Date To :</td>
											<td><input type="text" name="date_to"  class="datepicker"	id="date_to" placeholder="yyyy-mm-dd"/></td>
										</tr>
										<tr>
											<td align="right" >Shop Order No</td>
											<?php
											/* 										
											$sql = "SELECT shop_order_no FROM tbl_order where order_status=1";	
											$rs = odbc_exec($conn_db,$sql);
											if(!$rs) {exit("Error in SQL".$rs);}
											$type_ahead_data = '';
											while (odbc_fetch_row($rs)) {
												$srf_no = odbc_result($rs,"shop_order_no");					
												$type_ahead_data.="&quot;".$srf_no."&quot;,";
											}
											$type_ahead_data = rtrim($type_ahead_data,",");
											*/
											?>
											<td><input class="typeahead" id="shop_order_no" name="shop_order_no" type="text" data-provide="typeahead" autocomplete="off"></td>
											<td></td><td></td><td></td>
										</tr>-->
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

function sql_credit_note_all_status(){
	include 'admin/connection.php';
	//$date_typ = $_POST['date_typ'];
	$cust_code = $_POST['cust_code'];
	//$from_dt = $_POST['date_from'];
	//$to_dt = $_POST['date_to'];
	//$shop_order_no = $_POST['shop_order_no'];
	$condition='';
	
	if($cust_code == 'All'){
		$columns='';
		$query = "select cust_code,cust_name from tbl_customer where cust_code != '' ORDER BY cust_name;";
		$rrs = odbc_exec($conn_db,$query);
		$rs2 = odbc_exec($conn_db,$query);
		if(odbc_num_rows($rs2)>0){
			while(odbc_fetch_row($rrs)){
				$val = odbc_result($rrs,'cust_code');
				$columns.= "'".$val."',";
			}
			$columns = rtrim($columns,",");
		}
		$condition = " AND tbl_order.cust_code IN(".$columns.")";
	} else {
		$condition = " AND tbl_order.cust_code IN ('".$cust_code."')";
	}
	/*
	if($date_typ == 'cd_date'){
		$condition = $condition." AND cd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	}else if($date_typ == 'pd_date'){
		$condition = $condition." AND pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";}
	else if($date_typ == 'rd_date'){
		$condition = $condition." AND rd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} else {
		$condition = $condition;
	}
	
	if($shop_order_no != ''){
		$condition = $condition." AND shop_order_no IN ('".$shop_order_no."')";
	} else {
		$condition = $condition;
	}
	*/
	//print_r($condition);
	?>
	<script>document.title = "Credit Note All Status";</script>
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
					<h4>Credit Note All Status</h4>
				</div>
			</div>
			<div class="panel">
				<div class="panel-body table-responsive">
				<?php
	$sql_aql="SELECT 
	   [tbl_cn_credit_note_master].[sl] as clain_no
      ,[tbl_cn_credit_note_master].[cn_no] as cn_no

 		,[tbl_order].[currency]
      ,[tbl_order].[cust_code] as cust_code
 		,[tbl_order].[cust_name] as cust_name
      ,[ncd]
      ,[Commission1]
      ,[Commission2]
      ,[season]
      ,[cn_type]
      ,[freight_cost]
      ,[miscellaneous]
      ,tbl_cn_credit_note_details.shop_order_no as shop_order_no
      ,tbl_cn_credit_note_details.amount as amount
      ,tbl_cn_credit_note_details.discount_val as discount_val
      ,quantity
      ,discount_p
      ,cust_po_no
      ,totalqty
      ,tbl_order.cust_item_no as cust_item_no
 	  ,unit_cost
 	,tbl_order.price as price
  FROM [tbl_cn_credit_note_master]
  LEFT OUTER JOIN tbl_cn_credit_note_adjustment_details ON tbl_cn_credit_note_master.cn_no = tbl_cn_credit_note_adjustment_details.cn_no
  LEFT OUTER JOIN tbl_cn_credit_note_details ON tbl_cn_credit_note_master.cn_no = tbl_cn_credit_note_details.cn_no
  LEFT OUTER JOIN tbl_order ON tbl_cn_credit_note_details.shop_order_no = tbl_order.shop_order_no
where tbl_cn_credit_note_master.cn_status != 0".$condition."
 		group by  [tbl_cn_credit_note_master].[sl] 
      ,[tbl_cn_credit_note_master].[cn_no]
 		

 		,[tbl_order].[currency]
      ,[tbl_order].[cust_code]
 		,[tbl_order].[cust_name] 
      ,[ncd]
      ,[Commission1]
      ,[Commission2]
      ,[season]
      ,[cn_type]
      ,[freight_cost]
      ,[miscellaneous]

      ,tbl_cn_credit_note_details.shop_order_no 
      ,tbl_cn_credit_note_details.amount 
      ,tbl_cn_credit_note_details.discount_val 
      ,quantity
      ,discount_p
      ,cust_po_no
      ,totalqty
      ,tbl_order.cust_item_no
 	  ,unit_cost
 	,tbl_order.price
 		";				
					
					
					
					
					
					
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
									echo '<th class="alert alert-success" style="width:50px !important;">CLAIM NO.</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CN NO</th>';
									//echo '<th class="alert alert-success" style="width:50px !important;">CN DEDUCTION INV</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CLAIM TYPE</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CURRENCY</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">SEASON</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CUSTOMER</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">SHOP ORDER</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CUSTOMER ARTICLE</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">PO NO</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">ORDER QTY</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CLAIM QTY</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">DISC%</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">PER PAIR CLAIM</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">UNIT PRICE</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">GROSS VALUE</th>';
									//echo '<th class="alert alert-success" style="width:50px !important;">ADJ. AMOUNT</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">NCD</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">COM1</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">COM2</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">FREIGHT COST</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">MISCLLENEOUS</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">NET CLAIM VALUE</th>';
								echo '</tr>
							</thead>
							<tbody>';
								while(odbc_fetch_row($rss)){
									echo '<tr class="row_order">';
										echo '<td>'.odbc_result($rss,"clain_no").'</td>';
										echo '<td>'.odbc_result($rss,"cn_no").'</td>';
										//echo '<td>'.odbc_result($rss,"cn_adjust_inv").'</td>';
										echo '<td>'.odbc_result($rss,"cn_type").'</td>';
										echo '<td>'.odbc_result($rss,"currency").'</td>';
										echo '<td>'.odbc_result($rss,"season").'</td>';
										echo '<td>'.odbc_result($rss,"cust_name").'</td>';
										echo '<td>'.odbc_result($rss,"shop_order_no").'</td>';
										echo '<td>'.odbc_result($rss,"cust_item_no").'</td>';
										echo '<td>'.odbc_result($rss,"cust_po_no").'</td>';
										echo '<td>'.odbc_result($rss,"totalqty").'</td>';
										echo '<td>'.odbc_result($rss,"quantity").'</td>';
										echo '<td>'.odbc_result($rss,"discount_p").'</td>';
										echo '<td>'.odbc_result($rss,"unit_cost").'</td>';
										echo '<td>'.odbc_result($rss,"price").'</td>';
										echo '<td>'.odbc_result($rss,"amount").'</td>';
										//echo '<td>'.odbc_result($rss,"adjust_amount").'</td>';
										echo '<td>'.odbc_result($rss,"ncd").'</td>';
										echo '<td>'.odbc_result($rss,"Commission1").'</td>';
										echo '<td>'.odbc_result($rss,"Commission2").'</td>';
										echo '<td>'.odbc_result($rss,"freight_cost").'</td>';
										echo '<td>'.odbc_result($rss,"miscellaneous").'</td>';
										echo '<td>'.odbc_result($rss,"discount_val").'</td>';
									echo '</tr>';
								}
					
							echo '</tbody>
						</table>';
					}
				//} ?>
				</div>
			</div>
		</div>
	</div>
<?php
}
?>