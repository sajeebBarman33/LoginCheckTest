<?php
/*
 View 	: IBQC Planning  Report.
 author : Shah Mojjammal Hoque
 create	: 16-02-2017
 */
function ins_non_cust_all_bymonth(){
	include('admin/connection.php');
	$user_id= $_SESSION['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="home.php" name="sql_non_ins_cust_month_status">
		<input type="hidden" name="sql" value="sql_non_ins_cust_month_status">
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
						<h4>IBQC Planning  Report</h4>
					</div>
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						<div class="span4">
							<div class="widget">
								<div class="widget-title">
									<h4>IBQC Planning  Report</h4>
								</div>
								<div class="padded">
									<button type="submit"> Submit </button>
									<table class="report">
										<tr>
											<td> CUSTOMER :</td>
											<td>
												<select class="input-large" required="required" id="cust" name="cust_code" >
													<option value="All">All Non Insp. Customer</option> 
													<?php
													$columns='';
														$query = "select insd_cust from tbl_ins_party where status = 1 GROUP BY insd_cust order by insd_cust;";
														$rrs = odbc_exec($conn_db,$query);
														$rs2 = odbc_exec($conn_db,$query);
														if(odbc_num_rows($rs2)>0){
															while(odbc_fetch_row($rrs)){
																$val = odbc_result($rrs,'insd_cust');
																$columns.= "'".$val."',";
															}
															$columns = rtrim($columns,",");
														}
													$columns = $columns;
													//echo $columns;
													if($_SESSION["SESS_PREVELIGE"]=="admin"){
														$sql="SELECT * FROM tbl_customer WHERE cust_name NOT IN(".$columns.") ORDER BY cust_name ASC";
													} else {
														$sql="SELECT * FROM tbl_customer WHERE cust_name NOT IN(".$columns.") ORDER BY cust_name ASC";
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
										</tr>
										<tr>
											<td>Date Type :</td>
											<td>
												<select name="date_typ">
													<option value="" selected></option>
													<option value="pd_date">PD Date</option>
													<option value="rd_date">RD Date</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>Date From :</td>
											<td><input type="text" name="date_from" class="datepicker" id="date_from" placeholder="yyyy-mm-dd"/></td>
										</tr>
										<tr>
											<td>Date To :</td>
											<td><input type="text" name="date_to"  class="datepicker" id="date_to" placeholder="yyyy-mm-dd"/></td>
										</tr>
										<!-- <tr>
											<td align="right" >Shop Order No :</td>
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

function sql_non_ins_cust_month_status(){
	include 'admin/connection.php';
	$date_typ = $_POST['date_typ'];
	$cust_code = $_POST['cust_code'];
	$from_dt = $_POST['date_from'];
	$to_dt = $_POST['date_to'];
	//$shop_order_no = $_POST['shop_order_no'];
	$condition='';
	
	if($cust_code == 'All'){
		$columns='';
		$query = "select insd_cust from tbl_ins_party where status = 1 GROUP BY insd_cust order by insd_cust;";
		$rrs = odbc_exec($conn_db,$query);
		$rs2 = odbc_exec($conn_db,$query);
		if(odbc_num_rows($rs2)>0){
			while(odbc_fetch_row($rrs)){
				$val = odbc_result($rrs,'insd_cust');
				$columns.= "'".$val."',";
			}
			$columns = rtrim($columns,",");
		}
		$condition = " AND cust_name NOT IN(".$columns.")";
	} else {
		$condition = " AND cust_code IN ('".$cust_code."')";
	}
	
	if($date_typ == 'pd_date'){
		$condition = $condition." AND pd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";}
	else if($date_typ == 'rd_date'){
		$condition = $condition." AND rd_date BETWEEN '".$from_dt."' AND '".$to_dt."'";
	} else {
		$condition = $condition;
	}
	
	//if($shop_order_no != ''){
		//$condition = $condition." AND shop_order_no IN ('".$shop_order_no."')";
	//} else {
		//$condition = $condition;
	//}
	//print_r($condition);
	?>
	<script>document.title = "IBQC Planning  Report";</script>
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
					<h4>IBQC Planning  Report <?php if ($from_dt != '') { ?>[<i>Date between : <?php echo $from_dt ." and ". $to_dt; ?></i>]<?php } ?></h4>
				</div>
			</div>
			<div class="panel">
				<div class="panel-body table-responsive">
				<?php
					//$sql_aql="select * from view_im_order_with_sample WHERE ".$condition." AND (group_no = 'GROUP 1') AND (im_status = 'RELEASED')";
					
$sql_aql="select
	  [cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,min([cd_date]) as cd_date
      ,[cust_item_no]
      ,[apex_sales_part]
      ,[last]
      ,[upper_leather_1]
      ,[socks]
      ,[lining]
      ,[lining2]
      ,[outsole_article]
      ,[agent_responsible]
      ,[im_status]
      ,[rd_date]
      ,[rd_sys_update]
      ,[pd_date]
      ,[sample_order_no]
	 
      ,[ord_season]
      ,[ord_season_year]
      ,[sample_order_id]
			,shop_order_no
			,apex_sales_part
			,totalqty
			,order_id
			,po_ref_no
      ,[group_no]
			
from view_im_order_with_sample WHERE group_no = 'GROUP 1'".$condition."
	  GROUP BY  [cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[cust_item_no]
      ,[apex_sales_part]
      ,[last]
      ,[upper_leather_1]
      ,[socks]
      ,[lining]
      ,[lining2]
      ,[outsole_article]
      ,[agent_responsible]
      ,[im_status]
      ,[rd_date]
      ,[rd_sys_update]
      ,[pd_date]
      ,[sample_order_no]
      ,[ord_season]
      ,[ord_season_year]
      ,[sample_order_id]
					,shop_order_no
					,apex_sales_part
					,totalqty
					,order_id
					,po_ref_no
      ,[group_no]";
$rs=odbc_exec($conn_db, $sql_aql);
$shop_order_no='';

$i=0;
$j=0;

$shop_order_no0='';

while(odbc_fetch_row($rs)){
	$s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
	if(!empty($s_o_n))
		${'shop_order_no'.$j}.="','".$s_o_n;

		if(($i%999)==0){
			$j++;
			${'shop_order_no'.$j}='';
		}
		$i++;
}
$k=0;
$ifs_array=array();
while($k<=$j){
	$shop_order_no= substr(${'shop_order_no'.$k},3);
	$Query="
	SELECT SO.ORDER_NO SHOP_ORDER_NO,
	SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting,
	SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
	SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
	SUM( CASE WHEN  SO.OPERATION_NO='502' THEN   SO.QUANTITY ELSE 0 END) MOCCASIN_FORMING,
	SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
	FROM ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
	WHERE SO.ORDER_NO in ('$shop_order_no')
	AND SO.OPERATION_NO IN('101','401','402','502','601')
	GROUP BY SO.ORDER_NO
	";
	$ts=odbc_exec($conn_ifs,$Query);
	$k++;

	${'ifs_array'.$k}=array();
	${'ifs_array'.$k}=fetch2DArray($ts);

	if(!empty(${'ifs_array'.$k})){
		$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
	}

}
$array2=$ifs_array;
$blank=array('UPPER_CUTTING'=>''
		,'UPPER_SEWING'=>''
		,'SOCKS_SEWING'=>''
		,'MOCCASIN_FORMING'=>''
		,'LASTING'=>''
);
$rs2=odbc_exec($conn_db, $sql_aql);
$array1=fetch2DArray($rs2);
$shop='';
$i=0;
$final_array=array();



if (!empty($array1)) {
	
	foreach($array1 as $key => $value){
	$shop=$value['SHOP_ORDER_NO'];
	$i++;
	$nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop);
	if(!empty($nResults)){
		foreach($nResults as $k=>$v){
			$final_array[]= array_merge($value, $v);
		}
	}else{
		$final_array[]= array_merge($value, $blank);
	}
}
}



$input= $final_array;
/*
echo '<div class="table-responsive">';
echo build_table($input,' class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1"',$_GET['align']);
echo '</div>';
*/
//echo "<pre>";
//print_r($input);
//echo "</pre>";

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
									echo '<th class="alert alert-success" style="width:50px !important;">Agent</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Customer</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">PO Ref No</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Cust. PO No</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Cust. Item</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Order ID</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Sample Order No</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Shop Order No</th>';
									
									echo '<th class="alert alert-success" style="width:50px !important;">Season</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Article</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Last</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Upper</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Lining</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Lining 2</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Sock</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Outsole</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">CD Date</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">PD Date</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">RD Date</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Order Qty</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Cutting</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Sewing</th>';
									echo '<th class="alert alert-success" style="width:50px !important;">Lasting</th>';
								echo '</tr>
							</thead>
							<tbody>';
								foreach ($input as $inputKey => $inputData) {
									echo '<tr class="row_order">';
										echo '<td>'.$inputData["AGENT_RESPONSIBLE"].'</td>';
										echo '<td>'.$inputData["CUST_NAME"].'</td>';
										echo '<td>'.$inputData["PO_REF_NO"].'</td>';
										echo '<td>'.$inputData["CUST_PO_NO"].'</td>';
										echo '<td>'.$inputData["CUST_ITEM_NO"].'</td>';
										echo '<td>'.$inputData["ORDER_ID"].'</td>';
										echo '<td>'.$inputData["SAMPLE_ORDER_NO"].'</td>';
										echo '<td>'.$inputData["SHOP_ORDER_NO"].'</td>';
										echo '<td>'.$inputData["ORD_SEASON"].$inputData["ORD_SEASON_YEAR"].'</td>';
										echo '<td>'.$inputData["APEX_SALES_PART"].'</td>';
										echo '<td>'.$inputData["LAST"].'</td>';
										echo '<td>'.$inputData["UPPER_LEATHER_1"].'</td>';
										echo '<td>'.$inputData["LINING"].'</td>';
										echo '<td>'.$inputData["LINING2"].'</td>';
										echo '<td>'.$inputData["SOCKS"].'</td>';
										echo '<td>'.$inputData["OUTSOLE_ARTICLE"].'</td>';
										echo '<td>'.$inputData["CD_DATE"].'</td>';
										echo '<td>'.$inputData["PD_DATE"].'</td>';
										echo '<td>'.$inputData["RD_DATE"].'</td>';
										echo '<td>'.$inputData["TOTALQTY"].'</td>';
										echo '<td>'.$inputData["UPPER_CUTTING"].'</td>';
										echo '<td>'.$inputData["UPPER_SEWING"].'</td>';
										echo '<td>'.$inputData["LASTING"].'</td>';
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