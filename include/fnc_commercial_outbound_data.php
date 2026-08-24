<?php
function shipment_plan_status_search_form(){ //mojjammal
	$comm = new Commercial();
	//mojjammal @ 11-03-2018
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHIPMENT PLAN STATUS SERACH</h4>
				<div id="shipment_plan_status_search_form" style="display: none">
					<form id="shipment_plan_status_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="shipment_plan_status_search_form_submit">
						<table width="100%">
							<tr>
								<th colspan="3">CUSTOMER</th>
								<td colspan="2">
									<select id="cust_code" name="cust_code" class="form-control input-medium">
									<option value="">ALL</option>
										<?php 
										$r=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");
										while (odbc_fetch_row($r)) {
										echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										}
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="3">SEASON</th>
								<td>
									<select id="season_code" name="season_code" class="form-control input-small">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season ORDER BY ord_season";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$ord_season = odbc_result ( $rs, "ord_season" );
									echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
									}
									?>
									</select>
								</td>
								<td><select id="season_year" name="season_year" class="form-control input-small">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season_year FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season_year ORDER BY ord_season_year";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$season_year = odbc_result ( $rs, "ord_season_year" );
									echo '<option value="' . $season_year . '">' . $season_year . '</option>';
									}
									?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="3">CD DATE FROM </th>
								<td><input type="text" id="from_date" name="from_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_date" name="to_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">PLANNED GOODS READY DATE FROM </th>
								<td><input type="text" id="from_p_goods_rdy_dt" name="from_p_goods_rdy_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_p_goods_rdy_dt" name="to_p_goods_rdy_dt" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">CONFIRM GOODS READY DATE FROM </th>
								<td><input type="text" id="from_c_goods_rdy_dt" name="from_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_c_goods_rdy_dt" name="to_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#shipment_plan_status_search_form").dialog({
			height: "auto",
			width: "650px",
			modal: true,
			title: "SHIPMENT PLAN STATUS SERACH",
			buttons:{
				"SUBMIT": function () {
					$("#shipment_plan_status_search_form_submit").submit();
				},
				"CLOSE": function(){
					$(this).dialog("close");
				}
			}
		});
	});
	</script>
<?php
}



function shipment_plan_status_info_report(){
	$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";
	include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$customer_code=$_POST['cust_code'];
	$season_code=$_POST['season_code'];
	$season_year=$_POST['season_year'];
	
	$from_cd_date=$_POST['from_date'];
	$to_cd_date= $_POST['to_date'];
	$from_p_goods_rdy_dt=$_POST['from_p_goods_rdy_dt'];
	$to_p_goods_rdy_dt= $_POST['to_p_goods_rdy_dt'];
	$from_c_goods_rdy_date=$_POST['from_c_goods_rdy_dt'];
	$to_c_goods_rdy_date=$_POST['to_c_goods_rdy_dt'];
	
	$condition="";
	$upload_cond=0;
	

/* if($season_code!=""){
	$condition.=" AND vos.shop_order_no LIKE ('%".$season_code."')";
} */

if($customer_code!=""){
	$condition.=" AND vios.cust_code = '$customer_code'";
}

if($season_code!=""){
	$condition.=" AND vios.ord_season = '$season_code'";
}

if($season_year!=""){
	$condition.=" AND vios.ord_season_year = '$season_year'";
}

if(($from_cd_date!="") && ($to_cd_date!="")){
	$condition.=" AND vios.cd_date BETWEEN '$from_cd_date' AND '$to_cd_date'";
}

if(($from_c_goods_rdy_date!="") && ($to_c_goods_rdy_date!="")){
	$condition.=" AND tspi.confrm_goods_rdy_date BETWEEN '$from_c_goods_rdy_date' AND '$to_c_goods_rdy_date'";
}

if(($from_p_goods_rdy_dt!="") && ($to_p_goods_rdy_dt!="")){
	$condition.=" AND tspi.pln_goods_rdy_date BETWEEN '$from_p_goods_rdy_dt' AND '$to_p_goods_rdy_dt'";
}

?>

<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>SHIPMENT PLAN STATUS REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
/* $SQL="SELECT 
      distinct(vos.shop_order_no)
      ,vos.order_id
      ,vos.cust_name
      ,vos.ord_season
      ,vos.ord_season_year
      ,vos.cd_date
      ,vos.pd_date
      ,vos.totalqty
      ,spi.pln_goods_rdy_date
      ,spi.confrm_goods_rdy_date
      ,spi.draft_inv_no
      ,spi.payment_term
      ,im.[insp_date]
      ,im.[insp_result]
      ,im.[report_no]
      ,im.[report_path]
	  ,trfp.trf_req_date test_date
	  ,trfp.result_date
      ,v_test_result.test_result
      ,trfp.test_result_no
	  ,trfp.file_path test_result_file_path
      ,spi.production_status
      ,spi.remarks
      ,spi.shipped_qty AS ship_qty
  FROM view_im_order_with_sample vos
  LEFT OUTER JOIN tbl_shipment_planning_info spi ON vos.order_id = spi.order_id
  LEFT OUTER JOIN tbl_shipment_pla_shopord_breakdwn sbd ON vos.shop_order_no = sbd.shop_order_no
  LEFT OUTER JOIN tbl_ins_master im ON im.shop_order_no = vos.shop_order_no AND im.order_id = vos.order_id AND im.insp_type != 'Inline Inhouse'
  LEFT OUTER JOIN (
select ord_for_id.order_id , r.order_id order_id_test, r.ref_articles, o.ord_season, o.ord_season_year, 
(select top 1 result  from tbl_testing_sample ts
left outer join tbl_test_result_status trs on ts.sample_req_code=trs.sample_req_code
where ts.order_id=r.order_id
order by order_id, result_date desc) test_result
 from 
(select order_id, ref_articles from tbl_test_request_ref_articles
union all
select order_id, cust_item_no as ref_articles 
from tbl_order ord where order_id in (select order_id from tbl_test_request)) r
join tbl_order o on o.order_id=r.order_id
join tbl_order ord_for_id on o.ord_season=ord_for_id.ord_season and o.ord_season_year=ord_for_id.ord_season_year and r.ref_articles=ord_for_id.cust_item_no
) v_test_result ON v_test_result.order_id=vos.order_id
LEFT OUTER JOIN (
SELECT  top 1
      x.[file_path]
      ,ts.order_id, ts.sample_req_code, ts.tr_id, x.result,x.trf_req_date,x.result_date,x.test_result_no
  FROM [tbl_test_result_status] x, tbl_testing_sample ts
  where x.sample_req_code=ts.sample_req_code
  order by order_id, result_date desc) trfp on trfp.order_id=vos.order_id 
  WHERE vos.valid = 1 
  AND vos.cust_code = 'U1CEXABCDC01'
  AND vos.ord_season = 'SS'
  AND vos.ord_season_year = 18
  AND vos.cd_date BETWEEN '2017-12-05' AND '2017-12-05'
  AND pln_goods_rdy_date BETWEEN '2017-10-29' AND '2017-11-30'
  AND confrm_goods_rdy_date BETWEEN '2017-10-29' AND '2017-11-30'
  AND vos.shop_order_no IS NOT NULL ORDER BY vos.shop_order_no, vos.cd_date ASC";
   */
$SQL="SELECT vios.[order_id]
      ,vios.[cust_code]
      ,vios.[cust_name]
      ,vios.[shop_order_no]
      ,vios.[ord_season]
      ,vios.[ord_season_year]
      ,vios.[cd_date]
      ,vios.[pd_date]
      ,vios.[totalqty]
      ,tspi.[pln_goods_rdy_date]
      ,tspi.[confrm_goods_rdy_date]
      ,tspi.[draft_inv_no]
      ,tspi.[draft_inv_num]
      ,tspi.[payment_term]
      ,tim.[insp_date]
      ,tim.[insp_result]
      ,tim.[report_no]
      ,tim.[report_path]
      ,ttrs.trf_req_date
      ,ttrs.result_date
      ,ttrs.result
      ,ttrs.test_result_no
      ,ttrs.file_path
      ,tspi.[production_status]
      ,tspi.[remarks]
      ,vios.[cust_item_no]
      ,vios.[apex_sales_part]
      ,vios.[apex_code]
      ,vios.[sample_order_no]
      ,vios.[sample_order_id]
      ,vios.[dispatch_date]
      ,vios.[shipment_mode]
      ,tspi.[order_id]
      ,tspi.[shop_order_no]
      ,tim.[insp_id]
      ,tim.[insp_qty]
      ,tim.[active]
      ,tts.sample_req_code
      ,tts.tr_id
  FROM [view_im_order_with_sample] vios
  LEFT OUTER JOIN [tbl_shipment_planning_info] tspi ON vios.order_id = tspi.order_id
  LEFT OUTER JOIN [tbl_ins_master] tim ON tim.order_id = vios.order_id AND tim.insp_type != 'Inline Inhouse'
  LEFT OUTER JOIN [tbl_testing_sample] tts ON tts.order_id = vios.order_id
  LEFT OUTER JOIN [tbl_test_result_status] ttrs ON tts.sample_req_code = ttrs.sample_req_code
  WHERE 
  vios.valid = 1 $condition ORDER BY vios.shop_order_no, vios.cd_date ASC";  
$r=odbc_exec($conn_db, $SQL);
$x=odbc_num_rows($r);

if($x>0){
$rs=odbc_exec($conn_db, $SQL);
$shop_order_no = '';
$shop_order_no0 = '';
$i = 0;
$j = 0;
while(odbc_fetch_row($rs)){
	$s_o_n = odbc_result($rs,'shop_order_no');
	if(!empty($s_o_n)){
		${'shop_order_no'.$j}.="','".$s_o_n;
	}
	if(($i%999)==0){
		$j++;
		${'shop_order_no'.$j}='';
	}
	$i++;
}
$k = 0;
$ifs_array = array();
$k;
while($k <= $j){
$shop_order_no = substr(${'shop_order_no'.$k},3);

$Query="select distinct A.STATUS LABEL_STATUS,A.LASTING READY_QTY, A.ORDER_NO SHOP_ORDER
from 
(
select distinct SM.STATUS ,sum(SOD.QUANTITY) LASTING, SO.ORDER_NO ,SP.SHIPMENT_ID
from IFSAPP.SHOP_ORD SO
left outer join IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SOD on SO.ORDER_NO=soD.ORDER_NO and SOD.OPERATION_NO ='601'
left outer join IFSAPP.C_SHOP_ORD_MISC_MATERIAL sm on SO.ORDER_NO=sm.ORDER_NO and SM.CHARACTERISTIC_CODE = 104  
left outer join ifsapp.SHIPMENT_ORDER_LINE sol on SOL.ORDER_NO=SO.ORDER_NO
left outer join ifsapp.SHIPMENT sp on SP.SHIPMENT_ID=SOL.SHIPMENT_ID and sp.STATE <> 'Cancelled' and SP.CONTRACT=SO.CONTRACT
where SO.ORDER_NO in ('$shop_order_no') and SO.CONTRACT='UNIT1'
group by SM.STATUS ,SO.ORDER_NO,SP.SHIPMENT_ID) A";

$ts=odbc_exec($conn_ifs,$Query);

$k++;
${'ifs_array'.$k}=array();
 ${'ifs_array'.$k}=fetch2DArray($ts);
if(!empty(${'ifs_array'.$k})){
	$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
} 
} 
$array2=$ifs_array;
$rs2=odbc_exec($conn_db, $SQL);
$array1=fetch2DArray($rs2);
$shop='';
$i=0;
?>
<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
<thead>
<tr>
	<th>CUSTOMER</th>
	<th>SHOP ORDER</th>
	<th>SEASON</th>
	<th>CD DATE</th>
	<th>PD DATE</th>
	<th>BOOKING QTY</th>
	<th>READY QTY</th>
	<th>PLANNED GOODS READY DATE</th>
	<th>CONFIRM GOODS READY DATE</th>
	<th>INVOICE NO</th>
	<th>PAYMENT TERM</th>
	<th>INSPECTION DATE</th>
	<th>INSPECTION REPORT STATUS</th>
	<th>INSPECTION REPORT NO</th>
	<th>TEST DATE</th>
	<th>TEST RESULT DATE</th>
	<th>TEST STATUS</th>
	<th>TEST REPORT NO</th>
	<th>LABEL STATUS</th>
	<th>PRODUCTION STATUS</th>
	<th>REMARKS</th>
</tr>
</thead><tbody>
<?php
$chk_shop_ord="";
$chk_total_qty=0;
$shop_ord_no = "";
foreach($array1 as $key => $value){
	$shop=$value['SHOP_ORDER_NO'];
	$nResults = filter_by_value($array2, 'SHOP_ORDER', $shop);
	$LABEL_STATUS='';
	$READY_QTY=0;
	if(!empty($nResults)){
		$ar=array_keys($nResults);
		$arp = $ar[0];
		$LABEL_STATUS=$nResults[$arp]['LABEL_STATUS'];
		$READY_QTY=$nResults[$arp]['READY_QTY'];
	}
	$i++;
	echo '<tr>';
	$shop_ord_no = $shop;
	echo '<td>'.$value['CUST_NAME'].'</td>';
	echo '<td>'.$shop_ord_no.'</td>';
	echo '<td>'.substr($shop_ord_no, -4).'</td>';
	echo '<td>';
	if($value['CD_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['CD_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['PD_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['PD_DATE']));
	}
	echo '</td>';
	$total_qty = $value['TOTALQTY'];
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$total_qty.'</td>';
	}else{
		echo '<td>0</td>';
	}
	if(($shop_ord_no != $chk_shop_ord)){ //IFS
		echo '<td>'.$READY_QTY.'</td>';
	}else{
		echo '<td>0</td>';
	}
	$chk_shop_ord = $shop_ord_no;
	$chk_total_qty = $total_qty;
	$chk_brd_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	echo '<td>';
	if($value['PLN_GOODS_RDY_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['PLN_GOODS_RDY_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['CONFRM_GOODS_RDY_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['CONFRM_GOODS_RDY_DATE']));
	}
	echo '</td>';

	if($chk_brd_shop_order_no==""){
		echo '<td>'.$value['DRAFT_INV_NO'].$value['DRAFT_INV_NUM'].'</td>';
	}else{
		echo '<td>'.''.'</td>';
	}
	echo '<td>'.$value['PAYMENT_TERM'].'</td>';
	
	echo '<td>';
	if($value['INSP_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['INSP_DATE']));
	}
	echo '</td>';
	
	echo '<td>'.$value['INSP_RESULT'].'</td>';
	$chk = $value['REPORT_PATH'];
	if ($chk != ""){
		echo '<td><a href="'.$value['REPORT_PATH'].'" id="View" target="_blank" class="pull-left">'.$value['REPORT_NO'].'</a></td>';
	} else {
		echo '<td>'.$value['REPORT_NO'].'</td>';
	}
	echo '<td>';
	if($value['TRF_REQ_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['TRF_REQ_DATE']));
	}
	echo '</td>';
	
	echo '<td>';
	if($value['RESULT_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['RESULT_DATE']));
	}
	echo '</td>';
	echo '<td>'.$value['RESULT'].'</td>';
	$report_chk = $value['FILE_PATH'];
	if ($report_chk != ""){
		echo '<td><a href="'.$value['FILE_PATH'].'" id="View" target="_blank" class="pull-left">'.$value['TEST_RESULT_NO'].'</a></td>';
	} else {
		echo '<td>'.$value['TEST_RESULT_NO'].'</td>';
	}
	echo '<td>'.$LABEL_STATUS.'</td>'; //IFS
	echo '<td>'.$value['PRODUCTION_STATUS'].'</td>';
	echo '<td>'.$value['REMARKS'].'</td>';
echo '</tr>';
}
?>
</tbody>
</table>
<?php
}

?>
<script>
$("document").ready(function(){
	
	function Tables(){
		TestTable3();
	}
	LoadDataTablesScripts(Tables);
	
	$("#ship_info_table").DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
		searching: false
    });
});
</script>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
}

// SHIPMENT BOOKING STATUS SERACH
function shipment_booking_status_search_form (){ //mojjammal
	$comm = new Commercial();
	//mojjammal @ 11-03-2018
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHIPMENT BOOKING STATUS SERACH</h4>
				<div id="shipment_booking_status_search_form" style="display: none">
					<form id="shipment_booking_status_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="shipment_booking_status_search_form_submit">
						<table width="100%">
							<tr>
								<th colspan="3">CUSTOMER</th>
								<td colspan="2">
									<select id="cust_code" name="cust_code" class="form-control input-medium">
									<option value="">ALL</option>
										<?php 
										$r=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");
										while (odbc_fetch_row($r)) {
										echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										}
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="3">SEASON</th>
								<td>
									<select id="season_code" name="season_code" class="form-control input-small">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season ORDER BY ord_season";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$ord_season = odbc_result ( $rs, "ord_season" );
									echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
									}
									?>
									</select>
								</td>
								<td><select id="season_year" name="season_year" class="form-control input-small">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season_year FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season_year ORDER BY ord_season_year";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$season_year = odbc_result ( $rs, "ord_season_year" );
									echo '<option value="' . $season_year . '">' . $season_year . '</option>';
									}
									?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="3">CD DATE FROM </th>
								<td><input type="text" id="from_cd_date" name="from_cd_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_cd_date" name="to_cd_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">EX-FACTORY DATE FROM </th>
								<td><input type="text" id="from_ex_factory_dt" name="from_ex_factory_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_ex_factory_dt" name="to_ex_factory_dt" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">BOOKING DATE FROM </th>
								<td><input type="text" id="from_booking_dt" name="from_booking_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_booking_dt" name="to_booking_dt" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">INVOICE NO. </th>
								<td><input type="text" id="from_invoice_no" name="from_invoice_no" class="form-control input-medium"></td>
								<td> TO <input type="text" id="to_invoice_no" name="to_invoice_no" class="form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">INVOICE NO. TYPE </th>
								<td> DRFT. INV. <input type="radio" name="invoice_type" class="form-control" value="DRFT" checked="checked" /></td>
								<td> BREK. INV. <input type="radio" name="invoice_type" class="form-control" value="BREK" /></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#shipment_booking_status_search_form").dialog({
			height: "auto",
			width: "650px",
			modal: true,
			title: "SHIPMENT BOOKING STATUS SERACH",
			buttons:{
				"SUBMIT": function () {
					$("#shipment_booking_status_search_form_submit").submit();
				},
				"CLOSE": function(){
					$(this).dialog("close");
				}
			}
		});
	});
	</script>
<?php	
}

// SHIPMENT BOOKING STATUS RESULT
function shipment_booking_status_info_report (){
		$comm= new Commercial();
	//mojjammal @ 13-03-2018
	include "admin/connection.php";
	include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	$customer_code=$_POST['cust_code'];
	$season_code=$_POST['season_code'];
	$season_year=$_POST['season_year'];
	$from_cd_date=$_POST['from_cd_date'];
	$to_cd_date= $_POST['to_cd_date'];
	$from_ex_factory_dt=$_POST['from_ex_factory_dt'];
	$to_ex_factory_dt= $_POST['to_ex_factory_dt'];
	$from_booking_dt=$_POST['from_booking_dt'];
	$to_booking_dt=$_POST['to_booking_dt'];
	$invoice_type= $_POST['invoice_type'];
	$from_invoice_no=$_POST['from_invoice_no'];
	$to_invoice_no=$_POST['to_invoice_no'];
	
	$condition="";

if($customer_code!=""){
	$condition.=" AND vos.cust_code = '$customer_code'";
}

if($season_code!=""){
	$condition.=" AND vos.ord_season = '$season_code'";
}

if($season_year!=""){
	$condition.=" AND vos.ord_season_year = '$season_year'";
}

if(($from_cd_date!="") && ($to_cd_date!="")){
	$condition.=" AND vos.cd_date BETWEEN '$from_cd_date' AND '$to_cd_date'";
}

if(($from_ex_factory_dt!="") && ($to_ex_factory_dt!="")){
	$condition.=" AND spi.pln_exfactory_date BETWEEN '$from_ex_factory_dt' AND '$to_ex_factory_dt'";
}

if(($from_booking_dt!="") && ($to_booking_dt!="")){
	$condition.=" AND spi.booking_to_date BETWEEN '$from_booking_dt' AND '$to_booking_dt'";
}

if(($from_invoice_no!="") && ($to_invoice_no!="")){
	if ($invoice_type == "DRFT"){
		$condition.=" AND spi.draft_inv_num BETWEEN '$from_invoice_no' AND '$to_invoice_no'";
		//$condition.=" AND spi.draft_inv_num LIKE ('$from_invoice_no')";
	} else if ($invoice_type == "BREK"){
		$condition.=" AND sbd.draft_inv_num BETWEEN '$from_invoice_no' AND '$to_invoice_no'";
		//$condition.=" AND sbd.draft_inv_num LIKE ('$from_invoice_no')";
	}
	
}
?>
<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>SHIPMENT BOOKING STATUS REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
$SQL="SELECT 
      distinct(vos.shop_order_no)
      ,vos.cust_name
      ,vos.ord_season
      ,vos.ord_season_year
      ,vos.cd_date
      ,vos.pd_date
      ,vos.totalqty AS booking_qty
      ,spi.shipped_qty AS ship_qty
      ,sbd.shipped_qty AS shipped_qty_br
      ,spi.balance_qty balance_qty
      ,sbd.balance_qty AS balance_qty_br
      ,spi.vessel_cut_off_date AS cut_off_date
      ,spi.pln_exfactory_date
      ,sbd.br_ex_factory_date
      ,spi.draft_inv_no
      ,spi.draft_inv_num
      ,sbd.invoice_no
      ,sbd.draft_inv_num AS inv_num
      ,spi.shipment_mode
      ,spi.payment_term
      ,spi.freight_term
      ,spi.forwarder_name
      ,spi.booking_to_date
      ,spi.forwarder_apr_status
      ,spi.forwarder_apr_date
      ,im.insp_date
      ,im.insp_result
      ,im.report_no
	  ,im.report_path
	  ,trfp.trf_req_date
	  ,trfp.result_date
      ,v_test_result.test_result
	  ,trfp.test_result_no
	  ,trfp.file_path test_result_file_path
      ,spi.production_status
      ,spi.remarks
      ,vos.order_id
      ,vos.sample_order_no
      ,vos.sample_order_id
      ,vos.valid
	  ,trfp.sample_req_code
	  ,trfp.tr_id

  FROM view_im_order_with_sample vos
  LEFT OUTER JOIN tbl_shipment_planning_info spi ON vos.order_id = spi.order_id
  LEFT OUTER JOIN tbl_shipment_pla_shopord_breakdwn sbd ON vos.shop_order_no = sbd.shop_order_no
  LEFT OUTER JOIN tbl_ins_master im ON im.shop_order_no = vos.shop_order_no AND im.order_id = vos.order_id AND im.insp_type <> 'Inline Inhouse' AND im.insp_result !=''
  LEFT OUTER JOIN (
select ord_for_id.order_id , r.order_id order_id_test, r.ref_articles, o.ord_season, o.ord_season_year, 
(select top 1 result  from tbl_testing_sample ts
left outer join tbl_test_result_status trs on ts.sample_req_code=trs.sample_req_code
where ts.order_id=r.order_id
order by order_id, result_date desc) test_result
 from 
(select order_id, ref_articles from tbl_test_request_ref_articles
union all
select order_id, cust_item_no as ref_articles 
from tbl_order ord where order_id in (select order_id from tbl_test_request)) r
join tbl_order o on o.order_id=r.order_id
join tbl_order ord_for_id on o.ord_season=ord_for_id.ord_season and o.ord_season_year=ord_for_id.ord_season_year and r.ref_articles=ord_for_id.cust_item_no
) v_test_result ON v_test_result.order_id=vos.order_id

left outer join
(
SELECT 
      x.[file_path]
      ,ts.order_id, ts.sample_req_code, ts.tr_id
      , x.result,x.test_result_no,x.trf_req_date,x.result_date
  FROM [tbl_test_result_status] x, tbl_testing_sample ts
  where x.sample_req_code=ts.sample_req_code and x.sample_req_code=
 (
  select top 1 xx.sample_req_code FROM [tbl_test_result_status] xx where x.sample_req_code=xx.sample_req_code
   order by order_id, result_date desc
 ) 
  )
   trfp on trfp.order_id=vos.order_id
  WHERE vos.valid = 1

  $condition
  
  AND vos.shop_order_no IS NOT NULL ORDER BY vos.shop_order_no, vos.cd_date ASC";  
$r=odbc_exec($conn_db, $SQL);
$x=odbc_num_rows($r);

if($x>0){
$rs=odbc_exec($conn_db, $SQL);
$shop_order_no = '';
$shop_order_no0 = '';
$i = 0;
$j = 0;
while(odbc_fetch_row($rs)){
	$s_o_n = odbc_result($rs,'shop_order_no');
	if(!empty($s_o_n)){
		${'shop_order_no'.$j}.="','".$s_o_n;
	}
	if(($i%999)==0){
		$j++;
		${'shop_order_no'.$j}='';
	}
	$i++;
}
$k = 0;
$ifs_array = array();
$k;
while($k <= $j){
$shop_order_no = substr(${'shop_order_no'.$k},3);

$Query="select distinct A.STATUS LABEL_STATUS,A.LASTING READY_QTY, A.ORDER_NO SHOP_ORDER
from 
(
select distinct SM.STATUS ,sum(SOD.QUANTITY) LASTING, SO.ORDER_NO ,SP.SHIPMENT_ID
from IFSAPP.SHOP_ORD SO
left outer join IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SOD on SO.ORDER_NO=soD.ORDER_NO and SOD.OPERATION_NO ='601'
left outer join IFSAPP.C_SHOP_ORD_MISC_MATERIAL sm on SO.ORDER_NO=sm.ORDER_NO and SM.CHARACTERISTIC_CODE = 104  
left outer join ifsapp.SHIPMENT_ORDER_LINE sol on SOL.ORDER_NO=SO.ORDER_NO
left outer join ifsapp.SHIPMENT sp on SP.SHIPMENT_ID=SOL.SHIPMENT_ID and sp.STATE <> 'Cancelled' and SP.CONTRACT=SO.CONTRACT
where SO.ORDER_NO in ('$shop_order_no') and SO.CONTRACT='UNIT1'
group by SM.STATUS ,SO.ORDER_NO,SP.SHIPMENT_ID) A";

$ts=odbc_exec($conn_ifs,$Query);

$k++;
${'ifs_array'.$k}=array();
 ${'ifs_array'.$k}=fetch2DArray($ts);
if(!empty(${'ifs_array'.$k})){
	$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
} 
} 
$array2=$ifs_array;
$rs2=odbc_exec($conn_db, $SQL);
$array1=fetch2DArray($rs2);
$shop='';
$i=0;
?>
<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
<thead>
<tr>
	<th>CUSTOMER</th>
	<th>SHOP ORDER</th>
	<th>SEASON</th>
	<th>CD DATE</th>
	<th>PD DATE</th>
	<th>BOOKING QTY</th>
	<th>READY QTY</th>
	<th>SHIPPED QTY</th>
	<th>BALANCE QTY</th>
	<th>CUT-OFF DATE</th>
	<th>EX-FACTORY DATE</th>
	<th>INVOICE NO</th>
	<th>SHIPMENT MODE</th>
	<th>PAYMENT TERM</th>
	<th>FREIGHT TERM</th>
	<th>FORWARDER</th>
	<th>BOOKING DATE TO FORWARDER</th>

	<th>FORWARDER APPROVAL STATUS</th>
	<th>FORWARDER APPROVAL DATE</th>
	<th>INSPECTION DATE</th>
	<th>INSPECTION REPORT STATUS</th>
	<th>INSPECTION REPORT NO.</th>
	<th>TEST DATE</th>
	<th>TEST RESULT DATE</th>
	<th>TEST STATUS</th>
	<th>TEST REPORT NO.</th>
	<th>LABEL STATUS</th>
	<th>PRODUCTION STATUS</th>
	<th>REMARKS</th>
</tr>
</thead><tbody>
<?php
$chk_shop_ord="";
$chk_total_qty=0;
$shop_ord_no = "";
foreach($array1 as $key => $value){
	$shop=$value['SHOP_ORDER_NO'];
	$nResults = filter_by_value($array2, 'SHOP_ORDER', $shop);
	$LABEL_STATUS='';
	$READY_QTY=0;
	if(!empty($nResults)){
		$ar=array_keys($nResults);
		$arp = $ar[0];
		$LABEL_STATUS=$nResults[$arp]['LABEL_STATUS'];
		$READY_QTY=$nResults[$arp]['READY_QTY'];
	}
	$i++;
	echo '<tr>';
	$shop_ord_no = $shop;
	echo '<td>'.$value['CUST_NAME'].'</td>';
	echo '<td>'.$shop_ord_no.'</td>';
	echo '<td>'.substr($shop_ord_no, -4).'</td>';
	echo '<td>';
	if($value['CD_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['CD_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['PD_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['PD_DATE']));
	}
	echo '</td>';
	$total_qty = $value['BOOKING_QTY'];
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$total_qty.'</td>';
	}else{
		echo '<td>0</td>';
	}
	if(($shop_ord_no != $chk_shop_ord)){ //IFS
		echo '<td>'.$READY_QTY.'</td>';
	}else{
		echo '<td>0</td>';
	}
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$value['SHIP_QTY'].'</td>';
	}else{
		echo '<td>0</td>';
	}
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$value['BALANCE_QTY'].'</td>';
	}else{
		echo '<td>0</td>';
	}
	$chk_shop_ord = $shop_ord_no;
	$chk_total_qty = $total_qty;
	$chk_brd_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	echo '<td>';
	if($value['CUT_OFF_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['CUT_OFF_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['PLN_EXFACTORY_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['PLN_EXFACTORY_DATE']));
	}
	echo '</td>';

	if($chk_brd_shop_order_no==""){
		echo '<td>'.$value['DRAFT_INV_NO'].$value['DRAFT_INV_NUM'].'</td>';
	}else{
		echo '<td>'.$value['INVOICE_NO'].$value['INV_NUM'].'</td>';
	}
	echo '<td>'.$value['SHIPMENT_MODE'].'</td>';
	echo '<td>'.$value['PAYMENT_TERM'].'</td>';
	echo '<td>'.$value['FREIGHT_TERM'].'</td>';
	echo '<td>'.$value['FORWARDER_NAME'].'</td>';
	
	echo '<td>';
	if($value['BOOKING_TO_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['BOOKING_TO_DATE']));
	}
	echo '</td>';
	
	echo '<td>'.$value['FORWARDER_APR_STATUS'].'</td>';
	echo '<td>'.date("d-M-Y",strtotime($value['FORWARDER_APR_DATE'])).'</td>';
	echo '<td>'.date("d-M-Y",strtotime($value['INSP_DATE'])).'</td>';
	echo '<td>'.$value['INSP_RESULT'].'</td>';
	echo '<td>'.$value['REPORT_NO'].'</td>';
	echo '<td>'.date("d-M-Y",strtotime($value['TRF_REQ_DATE'])).'</td>';
	echo '<td>'.date("d-M-Y",strtotime($value['RESULT_DATE'])).'</td>';
	echo '<td>'.$value['TEST_RESULT'].'</td>';
	echo '<td>'.$value['TEST_RESULT_NO'].'</td>';
	echo '<td>'.$LABEL_STATUS.'</td>';
	echo '<td>'.$value['PRODUCTION_STATUS'].'</td>';
	echo '<td>'.$value['REMARKS'].'</td>';
echo '</tr>';
}
?>
</tbody>
</table>
<?php
}

?>
<script>
$("document").ready(function(){
	
	function Tables(){
		TestTable3();
	}
	LoadDataTablesScripts(Tables);
	
	$("#ship_info_table").DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
		searching: false
    });
});
</script>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
}

// SHIPMENT DOCUMENTS STATUS SERACH
function shipment_documents_status_search_form (){ //mojjammal
	$comm = new Commercial();
	//mojjammal @ 11-03-2018
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i></a></span></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHIPMENT DOCUMENTS STATUS SERACH</h4>
				<div id="shipment_documents_status_search_form" style="display: none">
					<form id="shipment_documents_status_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="shipment_documents_status_search_form_submit">
						<table width="100%">
							<tr>
								<th colspan="3">CUSTOMER</th>
								<td colspan="2">
									<select id="cust_code" name="cust_code" class="form-control input-medium">
									<option value="">ALL</option>
										<?php 
										$r=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id' order by c.cust_name");
										while (odbc_fetch_row($r)) {
										echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
										}
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="3">SEASON</th>
								<td>
									<select id="season_code" name="season_code" class="form-control input-small">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season ORDER BY ord_season";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$ord_season = odbc_result ( $rs, "ord_season" );
									echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
									}
									?>
									</select>
								</td>
								<td><select id="season_year" name="season_year" class="form-control input-small">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season_year FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season_year ORDER BY ord_season_year";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$season_year = odbc_result ( $rs, "ord_season_year" );
									echo '<option value="' . $season_year . '">' . $season_year . '</option>';
									}
									?>
									</select>
								</td>
							</tr>
							<tr>
								<th colspan="3">CD DATE FROM </th>
								<td><input type="text" id="from_cd_date" name="from_cd_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_cd_date" name="to_cd_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">ETD DATE FROM </th>
								<td><input type="text" id="from_etd_dt" name="from_etd_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_etd_dt" name="to_etd_dt" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">INVOICE NO. </th>
								<td><input type="text" id="from_invoice_no" name="from_invoice_no" pattern="\d*" class="form-control input-medium"></td>
								<td> TO <input type="text" id="to_invoice_no" name="to_invoice_no" pattern="\d*" class="form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">INVOICE NO. TYPE </th>
								<td> GENL. INV. <input type="radio" name="invoice_type" class="form-control" value="DRFT" checked="checked" /></td>
								<td> BREK. INV. <input type="radio" name="invoice_type" class="form-control" value="BREK" /></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#shipment_documents_status_search_form").dialog({
			height: "auto",
			width: "650px",
			modal: true,
			title: "SHIPMENT DOCUMENTS STATUS SERACH",
			buttons:{
				"SUBMIT": function () {
					$("#shipment_documents_status_search_form_submit").submit();
				},
				"CLOSE": function(){
					$(this).dialog("close");
				}
			}
		});
	});
	</script>
<?php	
}

// SHIPMENT DOCUMENTS STATUS RESULT
function shipment_documents_status_info_report (){
		$comm= new Commercial();
	//mojjammal @ 15-03-2018
	include "admin/connection.php";
	include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	$customer_code=$_POST['cust_code'];
	$season_code=$_POST['season_code'];
	$season_year=$_POST['season_year'];
	$from_cd_date=$_POST['from_cd_date'];
	$to_cd_date= $_POST['to_cd_date'];
	$from_etd_dt=$_POST['from_etd_dt'];
	$to_etd_dt= $_POST['to_etd_dt'];
	$invoice_type= $_POST['invoice_type'];
	$from_invoice_no=$_POST['from_invoice_no'];
	$to_invoice_no=$_POST['to_invoice_no'];
	
	$condition="";

if($customer_code!=""){
	$condition.=" AND vios.cust_code = '$customer_code'";
}

if($season_code!=""){
	$condition.=" AND vios.ord_season = '$season_code'";
}

if($season_year!=""){
	$condition.=" AND vios.ord_season_year = '$season_year'";
}

if(($from_cd_date!="") && ($to_cd_date!="")){
	$condition.=" AND vios.cd_date BETWEEN '$from_cd_date' AND '$to_cd_date'";
}

if(($from_etd_dt!="") && ($to_etd_dt!="")){
	$condition.=" AND tspi.etd_origin_date BETWEEN '$from_etd_dt' AND '$to_etd_dt'";
}

if(($from_invoice_no != "") && ($to_invoice_no != "")){
	if ($invoice_type == "DRFT"){
		$condition.=" AND tspi.draft_inv_num BETWEEN '$from_invoice_no' AND '$to_invoice_no'";
		//$condition.=" AND tspi.draft_inv_num LIKE ('$from_invoice_no')";
	} else if ($invoice_type == "BREK"){
		$condition.=" AND sbd.draft_inv_num BETWEEN '$from_invoice_no' AND '$to_invoice_no'";
		//$condition.=" AND sbd.draft_inv_num LIKE ('$from_invoice_no')";
	}
	
}
?>
<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>SHIPMENT DOCUMENTS STATUS REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
$SQL="SELECT vios.[cust_code]
      ,vios.[cust_name]
      ,vios.[shop_order_no]
      ,vios.[ord_season]
      ,vios.[ord_season_year]
      ,tspi.[shipped_qty]
      ,tspi.[draft_inv_no]
      ,tspi.[draft_inv_num]
      ,tspi.[shipment_mode]
      ,tspi.[payment_term]
      ,tspi.[bank_name]
      ,tspi.[payment_mode]
      ,tspi.[freight_term]
      ,tspi.[etd_origin_date]
      ,tspi.[eta_dest_date]
      ,tspi.[bl_rels_date]
      ,tspi.[docsub_to_date]
      ,tspi.[dhl_number]
      ,tspi.[dhl_date]
      ,tspi.[remarks]
	  ,vios.[totalqty]
	  ,sbd.[invoice_no]
	  ,sbd.[draft_inv_num] AS [inv_num]
  FROM [view_im_order_with_sample] vios
  LEFT OUTER JOIN [tbl_shipment_planning_info] tspi ON vios.order_id = tspi.order_id
  LEFT OUTER JOIN [tbl_shipment_pla_shopord_breakdwn] sbd ON vios.shop_order_no = sbd.shop_order_no
  WHERE 
  vios.valid = 1 $condition ORDER BY vios.shop_order_no, vios.cd_date ASC";  
$r=odbc_exec($conn_db, $SQL);
$x=odbc_num_rows($r);

if($x>0){
$rs=odbc_exec($conn_db, $SQL);
$shop_order_no = '';
$shop_order_no0 = '';
$i = 0;
$j = 0;
while(odbc_fetch_row($rs)){
	$s_o_n = odbc_result($rs,'shop_order_no');
	if(!empty($s_o_n)){
		${'shop_order_no'.$j}.="','".$s_o_n;
	}
	if(($i%999)==0){
		$j++;
		${'shop_order_no'.$j}='';
	}
	$i++;
}
$k = 0;
$ifs_array = array();
$k;
while($k <= $j){
$shop_order_no = substr(${'shop_order_no'.$k},3);

$Query="select distinct A.STATUS LABEL_STATUS,A.LASTING READY_QTY, A.ORDER_NO SHOP_ORDER, A.DEL_TERMS_LOCATION, A.EX_FACTORY_DATE, A.BL_AWB_NO BL_AWB_NO, A.BL_AWB_DATE, A.FINAL_DESTINATION   from 
(
select distinct SM.STATUS ,
 sum(SOD.QUANTITY) LASTING, SO.ORDER_NO ,SP.SHIPMENT_ID, 
  sp.DEL_TERMS_LOCATION , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION
 from IFSAPP.SHOP_ORD SO
  left outer join IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SOD on
   SO.ORDER_NO=soD.ORDER_NO and SOD.OPERATION_NO ='601'
   left outer join IFSAPP.C_SHOP_ORD_MISC_MATERIAL sm on 
  SO.ORDER_NO=sm.ORDER_NO and  SM.CHARACTERISTIC_CODE = 104  
     left outer join ifsapp.SHIPMENT_ORDER_LINE sol on
   SOL.ORDER_NO=SO.ORDER_NO
    left outer join ifsapp.SHIPMENT sp  on 
   SP.SHIPMENT_ID=SOL.SHIPMENT_ID
    and sp.STATE <> 'Cancelled' and SP.CONTRACT=SO.CONTRACT
   where SO.ORDER_NO in ('$shop_order_no') and SO.CONTRACT='UNIT1'
   group by SM.STATUS ,SO.ORDER_NO,SP.SHIPMENT_ID , sp.DEL_TERMS_LOCATION , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy')  ,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION ) A";

$ts=odbc_exec($conn_ifs,$Query);

$k++;
${'ifs_array'.$k}=array();
 ${'ifs_array'.$k}=fetch2DArray($ts);
if(!empty(${'ifs_array'.$k})){
	$ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
} 
} 
$array2=$ifs_array;
$rs2=odbc_exec($conn_db, $SQL);
$array1=fetch2DArray($rs2);
$shop='';
$i=0;
?>
<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
<thead>
<tr>
	<th>CUSTOMER</th>
	<th>SHOP ORDER</th>
	<th>SEASON</th>
	<th>SHIPPED QTY</th>
	<th>INVOICE NO</th>
	<th>SHIPMENT MODE</th>
	<th>PAYMENT TERM</th>
	<th>BANK</th>
	<th>PAYMENT MODE</th>
	<th>FREIGHT TERM</th>
	<th>BL/AWB NO</th>
	<th>ETD DATE</th>
	<th>ETA DATE</th>
	<th>BL REL DATE</th>
	<th>DOC SUB TO DATE</th>
	<th>DHL NUMBER</th>
	<th>DHL DATE</th>
	<th>DESTINATION PORT</th>
	<th>DESTINATION COUNTRY</th>
	<th>REMARKS</th>
</tr>
</thead><tbody>
<?php
$chk_shop_ord="";
$chk_total_qty=0;
$shop_ord_no = "";
foreach($array1 as $key => $value){
	$shop=$value['SHOP_ORDER_NO'];
	$nResults = filter_by_value($array2, 'SHOP_ORDER', $shop);
	$LABEL_STATUS='';
	$READY_QTY=0;
	
	$FINAL_DESTINATION='';
	$DESTINATION_POST='';
	$BL_AWB_NO='';
	$BL_AWB_DATE='';
	if(!empty($nResults)){
		$ar=array_keys($nResults);
		$arp = $ar[0];
		$LABEL_STATUS=$nResults[$arp]['LABEL_STATUS'];
		$READY_QTY=$nResults[$arp]['READY_QTY'];
		$FINAL_DESTINATION=$nResults[$arp]['FINAL_DESTINATION'];
		$DESTINATION_POST=$nResults[$arp]['DEL_TERMS_LOCATION'];
		$BL_AWB_NO=$nResults[$arp]['BL_AWB_NO'];
		$BL_AWB_DATE=$nResults[$arp]['BL_AWB_DATE'];
	}
	$i++;
	echo '<tr>';
	$shop_ord_no = $shop;
	$total_qty = $value['TOTALQTY'];
	echo '<td>'.$value['CUST_NAME'].'</td>';
	echo '<td>'.$shop_ord_no.'</td>';
	echo '<td>'.substr($shop_ord_no, -4).'</td>';
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$value['SHIPPED_QTY'].'</td>';
	}else{
		echo '<td>0</td>';
	}
	$chk_shop_ord = $shop_ord_no;
	$chk_total_qty = $total_qty;
	$chk_brd_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	if($chk_brd_shop_order_no==""){
		echo '<td>'.$value['DRAFT_INV_NO'].$value['DRAFT_INV_NUM'].'</td>';
	}else{
		echo '<td>'.$value['INVOICE_NO'].$value['INV_NUM'].'</td>';
	}
	echo '<td>'.$value['SHIPMENT_MODE'].'</td>';
	echo '<td>'.$value['PAYMENT_TERM'].'</td>';
	echo '<td>'.$value['BANK_NAME'].'</td>';
	echo '<td>'.$value['PAYMENT_MODE'].'</td>';
	echo '<td>'.$value['FREIGHT_TERM'].'</td>';
	echo '<td>'.$BL_AWB_NO.'</td>';	
	echo '<td>';
	if($value['ETD_ORIGIN_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['ETD_ORIGIN_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['ETA_DEST_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['ETA_DEST_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['BL_RELS_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['BL_RELS_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['DOCSUB_TO_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['DOCSUB_TO_DATE']));
	}
	echo '</td>';
	echo '<td>'.$value['DHL_NUMBER'].'</td>';
	echo '<td>';
	if($value['DHL_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['DHL_DATE']));
	}
	echo '</td>';
	echo '<td>'.$DESTINATION_POST.'</td>';
	echo '<td>'.$FINAL_DESTINATION.'</td>';
	echo '<td>'.$value['REMARKS'].'</td>';
echo '</tr>';
}
?>
</tbody>
</table>
<?php
}

?>
<script>
$("document").ready(function(){
	
	function Tables(){
		TestTable3();
	}
	LoadDataTablesScripts(Tables);
	
	$("#ship_info_table").DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
		searching: false
    });
});
</script>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
}
?>