<?php 
function production_status_upload(){
	//mojjammal @ 02-10-2017
	
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	?>
<form action="home_com.php" method="POST" id="login-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="production_status_upload_form_save">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<!--<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>-->
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>SHOP ORDER PRODUCTION STATUS UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SELECT FILE : </th><td><input type="file" name="file" id="file" class="round full-width-input" required></td>
					</tr>
					<tr>
						<th></th><td align="right"><input type="submit" value="Submit" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
						<div class="col-md-8">
							<div class="widget">
								<div class="widget-title"><h4>UPLOAD EXCELL FILE SAMPLE</h4></div>
								<div class="padded" style="margin:10px;">
									<table width="100%" >
										<tr>
											<td><img alt="Excell" src="images/upload_sample.jpg" title="Excell"></td>
										</tr>
										<tr>
											<td><STRONG>PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?']</STRONG></td>
										</tr>
									</table>
								</div>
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

function production_status_upload_save(){
	//mojjammal @ 02-10-2017
	$comm= new Commercial();
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$new_entry_date = date('Y-m-d');
	$entry_date = date('Y-m-d H:i:s');
	if (isset($_FILES['file'])) {
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			echo '<script>alert("Form Already submited")</script>';
			return false;
		endif;

		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		odbc_autocommit($conn_db, false);
		
		$name    = $_FILES['file']['name'];
		$tmp_loc = $_FILES['file']['tmp_name'];
		$extension = pathinfo($name, PATHINFO_EXTENSION);
		$new =  'prod_status_'.uniqid($user_id). '.' .$extension;
		$pathAndName = "upload_com/" . $new;
		$moveResult = move_uploaded_file($tmp_loc, $pathAndName);
		if (($extension != 'xlsx') && ($extension != 'xls')) {
			echo "File is not supported.";
		} else {
		set_include_path(get_include_path() . PATH_SEPARATOR . 'Classes/');
		include 'PHPExcel/IOFactory.php';
		$inputFileName = $pathAndName;
		try {
			$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
		} catch(Exception $e) {
			die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
		}
		$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
		$arrayCount = count($allDataInSheet);
		for($i=2; $i<=$arrayCount; $i++){
			$value1 = trim($allDataInSheet[$i]["A"]);
			$value2 = trim($allDataInSheet[$i]["B"]);
			if($value2==""){
				$value2 ="NULL";
		    }
			$valuedt3 = trim($allDataInSheet[$i]["C"]);
			if($valuedt3==""){
				$value3 ="NULL";
		    }else{
		    	$value3 ="'".DATE("Y-m-d",strtotime($valuedt3))."'";
		    }
			$valuedt4 = trim($allDataInSheet[$i]["D"]);
			if($valuedt4==""){
				$value4 ="NULL";
		    }else{
		    	$value4 ="'".DATE("Y-m-d",strtotime($valuedt4))."'";
		    }
			if($value1!=""){
				$order_id = $comm->return_value("tbl_order"," shop_order_no='$value1'","order_id");
				if($order_id!=""){
					$chk = $comm->return_value("tbl_shipment_planning_info_new"," shop_order_no='$value1'","order_id");
					if($chk!=""){
						odbc_exec($conn_db,"INSERT INTO tbl_shipment_planning_info_history SELECT * FROM tbl_shipment_planning_info_new WHERE order_id=$chk");
						$sql = "UPDATE tbl_shipment_planning_info_new SET production_status='$value2',pln_goods_rdy_date=$value3,confrm_goods_rdy_date=$value4, update_by='$user_id $entry_date' WHERE shop_order_no='$value1' AND order_id=$chk";
						
						$sql_old = "UPDATE tbl_shipment_planning_info SET production_status='$value2',pln_goods_rdy_date=$value3,confrm_goods_rdy_date=$value4, update_by='$user_id $entry_date' WHERE shop_order_no='$value1' AND order_id=$chk";

						$sql_up = "INSERT INTO tbl_shipment_planning_info_upload_history (order_id,shop_order_no,production_status,pln_goods_rdy_date,confrm_goods_rdy_date,update_by,entry_date,update_date) VALUES ($order_id,'$value1','$value2',$value3,$value4,'$user_id','$new_entry_date','$entry_date')";
					}else{
						$sql = "INSERT INTO tbl_shipment_planning_info_new (order_id,shop_order_no,production_status,pln_goods_rdy_date,confrm_goods_rdy_date,user_id,entry_date) VALUES ($order_id,'$value1','$value2',$value3,$value4,'$user_id','$entry_date')";
						
						$sql_old = "INSERT INTO tbl_shipment_planning_info (order_id,shop_order_no,production_status,pln_goods_rdy_date,confrm_goods_rdy_date,user_id,entry_date) VALUES ($order_id,'$value1','$value2',$value3,$value4,'$user_id','$entry_date')"; 

						$sql_up = "INSERT INTO tbl_shipment_planning_info_upload_history (order_id,shop_order_no,production_status,pln_goods_rdy_date,confrm_goods_rdy_date,user_id,entry_date) VALUES ($order_id,'$value1','$value2',$value3,$value4,'$user_id','$new_entry_date')";
					}
					odbc_exec($conn_db, $sql);
					odbc_exec($conn_db, $sql_old);
					odbc_exec($conn_db, $sql_up);
				}
			}
		}
		}
		
		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Upload and Save Successfully.")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail.")</script>';
		}
	}
	production_status_upload();
}

function shipment_planning_info_report(){
	$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";
	//include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$from_cd_date=$_POST['from_date'];
	$to_cd_date= $_POST['to_date'];
	$ul_from_date=$_POST['ul_from_date'];
	$ul_to_date= $_POST['ul_to_date'];
	$customer_code=$_POST['cust_code'];
	$invoice_no_fr=$_POST['invoice_no_fr'];
	$invoice_no_to=$_POST['invoice_no_to'];
	$season_code=$_POST['season_code'];
	$from_c_goods_rdy_date=$_POST['from_c_goods_rdy_dt'];
	$to_c_goods_rdy_date=$_POST['to_c_goods_rdy_dt'];
	$invoice_type=$_POST['invoice_type'];
	
	$condition="";
	$upload_cond=0;
	

if($season_code!=""){
	$condition.=" AND shop_order_no LIKE ('%".$season_code."')";
}

if($customer_code!=""){
	$condition.=" AND vspir.cust_code='$customer_code'";
}

if(($invoice_no_fr != "") && ($invoice_no_to != "")){
	if ($invoice_type == 1){
		$condition.=" AND vspir.[draft_inv_num] BETWEEN '$invoice_no_fr' AND '$invoice_no_to'";
	} else {
		$condition.=" AND vspir.[draft_inv_num_br] BETWEEN '$invoice_no_fr' AND '$invoice_no_to'";
	}
}

if(($from_cd_date!="") && ($to_cd_date!="")){
	$condition.=" AND cd_date BETWEEN '$from_cd_date' AND '$to_cd_date'";
}

if(($from_c_goods_rdy_date!="") && ($to_c_goods_rdy_date!="")){
	$condition.=" AND confrm_goods_rdy_date BETWEEN '$from_c_goods_rdy_date' AND '$to_c_goods_rdy_date'";
}

if(($ul_from_date!="") && ($ul_to_date!="")){
	$values="";
	$ulQuery = "SELECT distinct(shop_order_no) FROM tbl_shipment_planning_info_upload_history WHERE entry_date BETWEEN '".$ul_from_date."' AND '".$ul_to_date."' ORDER BY shop_order_no DESC";
	$rs = odbc_exec($conn_db, $ulQuery);

	/* WHILE(odbc_fetch_row($rs)){
		$values.="'".odbc_result($rs,'shop_order_no')."',";
	}
	echo $values = rtrim($values,","); */

	while(odbc_fetch_row($rs)){
		$values .= "'".odbc_result($rs,'shop_order_no') . "', ";
	}
	$values = substr($values, 0, strlen($values) - 1);
	$values = rtrim($values,",");
	if ($values != ""){
		$condition.=" AND shop_order_no IN (".$values.")";
	} else {
		$condition.=" AND shop_order_no = '".$values."'";
	}
	
}
?>

<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<!--<li style="text-align: center;"><a href="write_shipment_planning_excel.php" id="excel" target="_blank" class="pull-left"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></li>
<li><a onclick='tableToExcel("datatable-3")'><i class="fa fa-file-excel-o fa-2x"></i></a></li>-->
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>SHIPMENT PLANNING INFORMATION REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
/*   
  $SQL="SELECT 
      distinct(vos.shop_order_no)
      ,vos.order_id
      ,spi.booking_to_date
      ,spi.vessel_cut_off_date
      ,spi.forwarder_name
      ,spi.forwarder_apr_date
      ,spi.forwarder_apr_status
      ,spi.etd_origin_date
      ,spi.eta_dest_date
      ,spi.bl_rels_date
      ,spi.docsub_to_date
      ,spi.dhl_number
      ,spi.dhl_date
      ,spi.bank_name
      ,spi.payment_term
      ,spi.payment_mode
      ,spi.freight_term
      ,spi.shipment_mode
      ,spi.draft_inv_no
      ,spi.remarks
      ,spi.production_status
      ,spi.pln_exfactory_date
      ,spi.confrm_goods_rdy_date
      ,spi.pln_goods_rdy_date
      ,spi.shipped_qty AS ship_qty
      ,vos.cust_name
      ,vos.order_receive_date
      ,vos.cd_date
      ,vos.cust_po_date
      ,vos.totalqty
      ,vos.price
      ,vos.currency
      ,vos.pd_date
      ,vos.sample_order_no
      ,vos.sample_order_id
      ,vos.approval
      ,vos.dispatch_date
      ,vos.Sample_Remarks
      ,vos.valid
      ,im.insp_result
	  ,im.insp_date
	  ,im.report_path
      ,v_test_result.test_result
      ,sbd.shipped_qty
      ,sbd.balance_qty
      ,sbd.invoice_no
	  ,trfp.file_path test_result_file_path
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
SELECT 
      x.[file_path]
      ,ts.order_id
      
  FROM [tbl_test_result_status] x, tbl_testing_sample ts
  where x.sample_req_code=ts.sample_req_code) trfp on trfp.order_id=vos.order_id
  WHERE vos.valid = 1 $condition  AND vos.shop_order_no IS NOT NULL ORDER BY vos.cd_date ASC";
  */

/* 
  $SQL="SELECT 
      distinct(vos.shop_order_no)
      ,vos.order_id
      ,spi.booking_to_date
      ,spi.vessel_cut_off_date
      ,spi.forwarder_name
      ,spi.forwarder_apr_date
      ,spi.forwarder_apr_status
      ,spi.etd_origin_date
      ,spi.eta_dest_date
      ,spi.bl_rels_date
      ,spi.docsub_to_date
      ,spi.dhl_number
      ,spi.dhl_date
      ,spi.bank_name
      ,spi.payment_term
      ,spi.payment_mode
      ,spi.freight_term
      ,spi.shipment_mode
      ,spi.draft_inv_no
      ,spi.remarks
      ,spi.production_status
      ,spi.pln_exfactory_date
      ,spi.confrm_goods_rdy_date
      ,spi.pln_goods_rdy_date
      ,spi.shipped_qty AS ship_qty
      ,vos.cust_name
      ,vos.order_receive_date
      ,vos.cd_date
      ,vos.cust_po_date
      ,vos.totalqty
      ,vos.price
      ,vos.currency
      ,vos.pd_date
      ,vos.sample_order_no
      ,vos.sample_order_id
      ,vos.approval
      ,vos.dispatch_date
      ,vos.Sample_Remarks
      ,vos.valid
      ,im.insp_result
	  ,im.insp_date
	  ,im.report_path
      ,v_test_result.test_result
      ,sbd.shipped_qty
      ,sbd.balance_qty
      ,sbd.invoice_no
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
WHERE vos.valid = 1 $condition  AND vos.shop_order_no IS NOT NULL ORDER BY vos.cd_date ASC";
 */ 
/*-------**Currect Report Query Start Here**-------*/  
/*
 $SQL="SELECT 
      distinct(vos.shop_order_no)
      ,vos.order_id
      ,spi.booking_to_date
      ,spi.vessel_cut_off_date
      ,spi.forwarder_name
      ,spi.forwarder_apr_date
      ,spi.forwarder_apr_status
      ,spi.etd_origin_date
      ,spi.eta_dest_date
      ,spi.bl_rels_date
      ,spi.docsub_to_date
      ,spi.dhl_number
      ,spi.dhl_date
      ,spi.bank_name
      ,spi.payment_term
      ,spi.payment_mode
      ,spi.freight_term
      ,spi.shipment_mode
      ,spi.draft_inv_no
      ,spi.remarks
      ,spi.production_status
      ,spi.pln_exfactory_date
      ,spi.confrm_goods_rdy_date
      ,spi.pln_goods_rdy_date
      ,spi.shipped_qty AS ship_qty
      ,vos.cust_name
      ,vos.order_receive_date
      ,vos.cd_date
      ,vos.cust_po_date
      ,vos.totalqty
      ,vos.price
      ,vos.currency
      ,vos.pd_date
      ,vos.sample_order_no
      ,vos.sample_order_id
      ,vos.approval
      ,vos.dispatch_date
      ,vos.Sample_Remarks
      ,vos.valid
      ,im.insp_result
	  ,im.report_path
      ,im.report_no
      ,v_test_result.test_result
      ,sbd.shipped_qty
      ,sbd.balance_qty
      ,sbd.invoice_no
      ,sbd.br_ex_factory_date
	  ,trfp.file_path test_result_file_path
	  ,trfp.sample_req_code
	  ,trfp.tr_id
  FROM view_im_order_with_sample vos
  LEFT OUTER JOIN tbl_shipment_planning_info spi ON vos.order_id = spi.order_id
  LEFT OUTER JOIN tbl_shipment_pla_shopord_breakdwn sbd ON vos.shop_order_no = sbd.shop_order_no
  LEFT OUTER JOIN tbl_ins_master im ON im.shop_order_no = vos.shop_order_no AND im.order_id = vos.order_id AND im.insp_type != 'Inline Inhouse' AND im.insp_result !=''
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
      ,ts.order_id, ts.sample_req_code, ts.tr_id
      , x.result
  FROM [tbl_test_result_status] x, tbl_testing_sample ts
  where x.sample_req_code=ts.sample_req_code
  order by order_id, result_date desc) trfp on trfp.order_id=vos.order_id 
  WHERE vos.valid = 1 $condition  AND vos.shop_order_no IS NOT NULL ORDER BY vos.shop_order_no, vos.cd_date ASC";
  */
/*-------**Currect Report Query End Here**-------*/


/*-------** New Currect Report Query Start Here**-------*/


 $SQL="SELECT vspir.[shop_order_no]
      ,vspir.[order_id]
      ,vspir.[booking_to_date]
      ,vspir.[booking_to_date_br]
      ,vspir.[vessel_cut_off_date]
      ,vspir.[vessel_cut_off_date_br]
      ,vspir.[forwarder_name]
      ,vspir.[forwarder_name_br]
      ,vspir.[forwarder_apr_date]
      ,vspir.[forwarder_apr_date_br]
      ,vspir.[forwarder_apr_status]
      ,vspir.[forwarder_apr_status_br]
      ,vspir.[etd_origin_date]
      ,vspir.[etd_origin_date_br]
      ,vspir.[eta_dest_date]
      ,vspir.[eta_dest_date_br]
      ,vspir.[bl_rels_date]
      ,vspir.[bl_rels_date_br]
      ,vspir.[docsub_to_date]
      ,vspir.[docsub_to_date_br]
      ,vspir.[dhl_number]
      ,vspir.[dhl_number_br]
      ,vspir.[dhl_date]
      ,vspir.[dhl_date_br]
      ,vspir.[bank_name]
      ,vspir.[bank_name_br]
      ,vspir.[payment_term]
      ,vspir.[payment_term_br]
      ,vspir.[payment_mode]
      ,vspir.[payment_mode_br]
      ,vspir.[freight_term]
      ,vspir.[freight_term_br]
      ,vspir.[shipment_mode]
      ,vspir.[shipment_mode_br]
      ,vspir.[draft_inv_no]
      ,vspir.[draft_inv_num]
      ,vspir.[invoice_no]
      ,vspir.[draft_inv_num_br]
      ,vspir.[remarks]
      ,vspir.[remarks_br]
      ,vspir.[production_status]
      ,vspir.[pln_exfactory_date]
      ,vspir.[confrm_goods_rdy_date]
      ,vspir.[pln_goods_rdy_date]
      ,vspir.[ship_qty]
      ,vspir.[cust_code]
      ,vspir.[cust_name]
      ,vspir.[order_receive_date]
      ,vspir.[cd_date]
      ,vspir.[cust_po_date]
      ,vspir.[totalqty]
      ,vspir.[price]
      ,vspir.[currency]
      ,vspir.[pd_date]
      ,vspir.[sample_order_no]
      ,vspir.[sample_order_id]
      ,vspir.[approval]
      ,vspir.[dispatch_date]
      ,vspir.[Sample_Remarks]
      ,vspir.[valid]
      ,vspir.[insp_date]
      ,vspir.[insp_date_end]
      ,vspir.[insp_result]
      ,vspir.[insp_report_path] [report_path]
      ,vspir.[insp_report_no] [report_no]
      ,vspir.[test_sample_req_code] [sample_req_code]
      ,ttrs.[payment_status]
      ,ttrs.[result] [test_result]
      ,ttrs.[test_result_no]
      ,ttrs.[result_date]
      ,ttrs.[trf_result_due_date]
      ,ttrs.[file_path] [test_result_file_path]
      ,vspir.[shipped_qty]
      ,vspir.[balance_qty]
      ,ttrs.[invoice_no] [test_invoice_no]
      ,vspir.[br_ex_factory_date]
      ,tcrs.[insp_required]
      ,tcrs.[test_required]
  FROM [view_shipment_planning_info_report] vspir
  LEFT OUTER JOIN tbl_test_result_status ttrs ON vspir.test_sample_req_code = ttrs.sample_req_code
  LEFT OUTER JOIN tbl_customer_required_status tcrs ON vspir.cust_code = tcrs.cust_code
WHERE vspir.valid = 1 $condition  AND vspir.shop_order_no IS NOT NULL ORDER BY vspir.shop_order_no, vspir.cd_date ASC";

/*-------** New Currect Report Query End Here**-------*/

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
/* 
$Query="
select SM.STATUS , sum(SOD.QUANTITY) LASTING,SOL.ORDER_NO,
  sp.DEL_TERMS_LOCATION , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION
  
   from IFSAPP.SHOP_ORD SO  left outer join C_SHOP_ORD_MISC_MATERIAL sm on 
  SO.ORDER_NO=sm.ORDER_NO and
   SM.CHARACTERISTIC_CODE = 104  
   left outer join IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SOD on
   SO.ORDER_NO=soD.ORDER_NO and SOD.OPERATION_NO ='601'
   left outer join ifsapp.SHIPMENT_ORDER_LINE sol on
   SOL.ORDER_NO=SO.ORDER_NO
   left outer join ifsapp.SHIPMENT sp  on 
   SP.SHIPMENT_ID=SOL.SHIPMENT_ID
    and sp.STATE <> 'Cancelled' and SP.CONTRACT=SO.CONTRACT
    where SO.ORDER_NO in ('$shop_order_no') and SO.CONTRACT='UNIT1'
   group by SM.STATUS,SOL.ORDER_NO,sp.DEL_TERMS_LOCATION , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy')  ,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION";
 */

$Query="select distinct A.STATUS,A.LASTING, A.ORDER_NO, A.DEL_TERMS_LOCATION, A.EX_FACTORY_DATE, A.BL_AWB_NO , A.BL_AWB_DATE, A.FINAL_DESTINATION   from 
(
select distinct SM.STATUS ,
 sum(SOD.QUANTITY) LASTING, SO.ORDER_NO ,SP.SHIPMENT_ID, 
  sp.DEL_TERMS_LOCATION , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION
 from IFSAPP.SHOP_ORD SO
  left outer join IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SOD on
   SO.ORDER_NO=soD.ORDER_NO and SOD.OPERATION_NO ='601'
   left outer join ifsapp.C_SHOP_ORD_MISC_MATERIAL sm on 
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
<th>CD DATE</th>
<th>PD DATE</th>
<th>ORDER QTY</th>
<th>READY QTY</th>
<th>SHIPPED QTY</th>
<th>BALANCE QTY</th>
<th>PLANNED GOODS READY DATE</th>
<th>CONFIRM GOODS READY DATE</th>
<th>EX-FACTORY DT</th>
<th>CUT OFF DT</th>
<th>INVOICE NO</th>
<th>SHIPMENT MODE</th>
<th>PAYMENT TERM</th>
<th>BANK</th>
<th>PAYMENT MODE</th>
<th>FREIGHT TERM</th>
<th>FORWARDER</th>
<th>FORWARDER APPROVAL DATE</th>
<th>FORWARDER APPROVAL STATUS</th>
<th>BOOKING DATE TO FORWARDER</th>
<th>BL/AWB NO</th>
<th>BL/AWB DATE</th>
<th>ETD ORIGIN DATE</th>
<th>ETA DEST DATE</th>
<th>BL REL DATE</th>
<th>DOC SUB TO DATE</th>
<th>DHL NUMBER</th>
<th>DHL DATE</th>
<th>DESTINATION PORT</th>
<th>DESTINATION COUNTRY</th>
<th>INSPECTION DATE</th>
<th>INSPECTION REPORT STATUS</th>
<th>INSPECTION REPORT</th>
<th>TEST RESULT DUE DATE</th>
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
$min_balance_qty = "";
$shop_ord_no = "";
foreach($array1 as $key => $value){
	$shop=$value['SHOP_ORDER_NO'];
	$nResults = filter_by_value($array2, 'ORDER_NO', $shop);
	$EX_FACTORY_DATE='';
	$LABEL_STATUS='';
	$LASTING=0;
	$FINAL_DESTINATION='';
	$DESTINATION_POST='';
	$BL_AWB_NO='';
	$BL_AWB_DATE='';
	if(!empty($nResults)){
		$ar=array_keys($nResults);
		$arp = $ar[0];
		$EX_FACTORY_DATE=$nResults[$arp]['EX_FACTORY_DATE'];
		$LABEL_STATUS=$nResults[$arp]['STATUS'];
		$LASTING=$nResults[$arp]['LASTING'];
		$FINAL_DESTINATION=$nResults[$arp]['FINAL_DESTINATION'];
		$DESTINATION_POST=$nResults[$arp]['DEL_TERMS_LOCATION'];
		$BL_AWB_NO=$nResults[$arp]['BL_AWB_NO'];
		$BL_AWB_DATE=$nResults[$arp]['BL_AWB_DATE'];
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
	//if(($shop_ord_no != $chk_shop_ord) && ($total_qty != $chk_total_qty)){
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$total_qty.'</td>';
	}else{
		echo '<td>0</td>';
	}
	if(($shop_ord_no != $chk_shop_ord)){ //IFS
		echo '<td>'.$LASTING.'</td>';
	}else{
		echo '<td>0</td>';
	}
	$chk_shop_ord = $shop_ord_no;
	$chk_total_qty = $total_qty;
	$chk_brd_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>'.$value['SHIPPED_QTY'].'</td>';
	}else{
		echo '<td>'.odbc_result(odbc_exec($conn_db, "SELECT shipped_qty FROM tbl_shipment_planning_info WHERE shop_order_no = '".$shop_ord_no."'"),"shipped_qty").'</td>';
	}
	$min_balance_qty = intval(odbc_result(odbc_exec($conn_db, "SELECT min([balance_qty]) FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),""));
	$balance_qty = intval($value['BALANCE_QTY']);
	//if(($shop_ord_no != $chk_shop_ord) && ($total_qty != $chk_total_qty)){
	if ($min_balance_qty == $balance_qty){
		echo '<td>'.$balance_qty.'</td>';
	}else {
		echo '<td>'.odbc_result(odbc_exec($conn_db, "SELECT balance_qty FROM tbl_shipment_planning_info WHERE shop_order_no = '".$shop_ord_no."'"),"balance_qty").'</td>';
	}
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
	/* echo '<td>'; //IFS
	if($EX_FACTORY_DATE == ""){
		echo "";
	}else{
		echo $EX_FACTORY_DATE;
	}
	echo '</td>'; */
	echo '<td>';
	if($chk_brd_shop_order_no==""){
		if ($value['PLN_EXFACTORY_DATE'] == NULL){ 
			echo "";
		}else{
			echo date("d-M-Y",strtotime($value['PLN_EXFACTORY_DATE']));
		}
	}else{
		if ($value['BR_EX_FACTORY_DATE'] == NULL){
			echo "";
		}else{
			echo date("d-M-Y",strtotime($value['BR_EX_FACTORY_DATE']));
		}
	}
	echo '</td>';
	//vessel_cut_off_date_br
	
	
	
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['VESSEL_CUT_OFF_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['VESSEL_CUT_OFF_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['VESSEL_CUT_OFF_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['VESSEL_CUT_OFF_DATE']));
			}
		echo '</td>';
	}
	
	
	
	
	
	//$chk_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	if($chk_brd_shop_order_no==""){
		echo '<td>'.$value['DRAFT_INV_NO'].''.$value['DRAFT_INV_NUM'].'</td>';
	}else{
		echo '<td>'.$value['INVOICE_NO'].''.$value['DRAFT_INV_NUM_BR'].'</td>';
	}

	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['SHIPMENT_MODE_BR']==""){
				echo "";
			}else{
				echo $value['SHIPMENT_MODE_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['SHIPMENT_MODE']==""){
				echo "";
			}else{
				echo $value['SHIPMENT_MODE'];
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['PAYMENT_TERM_BR']==""){
				echo "";
			}else{
				echo $value['PAYMENT_TERM_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['PAYMENT_TERM']==""){
				echo "";
			}else{
				echo $value['PAYMENT_TERM'];
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['BANK_NAME_BR']==""){
				echo "";
			}else{
				echo $value['BANK_NAME_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['BANK_NAME']==""){
				echo "";
			}else{
				echo $value['BANK_NAME'];
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['PAYMENT_MODE_BR']==""){
				echo "";
			}else{
				echo $value['PAYMENT_MODE_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['PAYMENT_MODE']==""){
				echo "";
			}else{
				echo $value['PAYMENT_MODE'];
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FREIGHT_TERM_BR']==""){
				echo "";
			}else{
				echo $value['FREIGHT_TERM_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['FREIGHT_TERM']==""){
				echo "";
			}else{
				echo $value['FREIGHT_TERM'];
			}
		echo '</td>';
	}
	
	
	
	
	
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FORWARDER_NAME_BR']==""){
				echo "";
			}else{
				echo $value['FORWARDER_NAME_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['FORWARDER_NAME']==""){
				echo "";
			}else{
				echo $value['FORWARDER_NAME'];
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FORWARDER_APR_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['FORWARDER_APR_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['FORWARDER_APR_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['FORWARDER_APR_DATE']));
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FORWARDER_APR_STATUS_BR']==""){
				echo "";
			}else{
				echo $value['FORWARDER_APR_STATUS_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['FORWARDER_APR_STATUS']==""){
				echo "";
			}else{
				echo $value['FORWARDER_APR_STATUS'];
			}
		echo '</td>';
	}
	
	
	
	
	
	
	
	
	
	
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['BOOKING_TO_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BOOKING_TO_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['BOOKING_TO_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BOOKING_TO_DATE']));
			}
		echo '</td>';
	}
	
	
	
	
	
	
	
	
	
	echo '<td>'.$BL_AWB_NO.'</td>'; //IFS
	echo '<td>'; //IFS
	if($BL_AWB_DATE=="01-Jan-1970"){
		echo "";
	}else{
		echo $BL_AWB_DATE;
	}
	echo '</td>';
	
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['ETD_ORIGIN_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETD_ORIGIN_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['ETD_ORIGIN_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETD_ORIGIN_DATE']));
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['ETA_DEST_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETA_DEST_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['ETA_DEST_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETA_DEST_DATE']));
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['BL_RELS_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BL_RELS_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['BL_RELS_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BL_RELS_DATE']));
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['DOCSUB_TO_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DOCSUB_TO_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['DOCSUB_TO_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DOCSUB_TO_DATE']));
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['DHL_NUMBER_BR']==""){
				echo "";
			}else{
				echo $value['DHL_NUMBER_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['DHL_NUMBER']==""){
				echo "";
			}else{
				echo $value['DHL_NUMBER'];
			}
		echo '</td>';
	}
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['DHL_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DHL_DATE_BR']));
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['DHL_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DHL_DATE']));
			}
		echo '</td>';
	}
	
	
	






	echo '<td>'.$DESTINATION_POST.'</td>'; //IFS
	echo '<td>'.$FINAL_DESTINATION.'</td>'; //IFS
	echo '<td>';
	if(($value['INSP_DATE_END']=="") || ($value['INSP_DATE_END'] < "1971-01-01 00:00:00")){
		if(($value['INSP_DATE']=="") || ($value['INSP_DATE'] < "1971-01-01 00:00:00")){
			echo "";
		} else {
			echo date("d-M-Y",strtotime($value['INSP_DATE']));
		}
	}else{
		echo date("d-M-Y",strtotime($value['INSP_DATE_END']));
	}
	echo '</td>';
	
	if ($value['INSP_RESULT'] != ""){
		echo '<td>'.$value['INSP_RESULT'].'</td>';
	} else {
		if ($value['INSP_REQUIRED'] == "REQUIRED"){
			echo '<td>REQUIRED</td>';
		} else {
			echo '<td>NOT REQUIRED</td>';
		}
	}
    //tcrs.[test_required]
	$chk = $value['REPORT_PATH'];
	if ($chk != ""){
		echo '<td><a href="'.$value['REPORT_PATH'].'" id="View" target="_blank" class="pull-left">'.$value['REPORT_NO'].'</a></td>';
	} else {
		echo '<td>'.$value['REPORT_NO'].'</td>';
	}
	echo '<td>';
	if($value['TRF_RESULT_DUE_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['TRF_RESULT_DUE_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['RESULT_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['RESULT_DATE']));
	}
	echo '</td>';
	
	
	if ($value['TEST_RESULT'] != ""){
		echo '<td>'.$value['TEST_RESULT'].'</td>';
	} else {
		if ($value['TEST_REQUIRED'] == "REQUIRED"){
			echo '<td>REQUIRED</td>';
		} else {
			echo '<td>NOT REQUIRED</td>';
		}
	}
	$report_chk = $value['TEST_RESULT_FILE_PATH'];
	if ($report_chk != ""){
		echo '<td><a href="'.$value['TEST_RESULT_FILE_PATH'].'" id="View" target="_blank" class="pull-left">'.$value['TEST_RESULT_NO'].'</a></td>';
	} else {
		echo '<td>'.$value['TEST_RESULT_NO'].'</td>';
	}
	echo '<td>'.$LABEL_STATUS.'</td>'; //IFS
	echo '<td>'.$value['PRODUCTION_STATUS'].'</td>';
	if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['REMARKS_BR']==""){
				echo "";
			}else{
				echo $value['REMARKS_BR'];
			}
		echo '</td>';
	}else{
		echo '<td>';
			if($value['REMARKS']==""){
				echo "";
			}else{
				echo $value['REMARKS'];
			}
		echo '</td>';
	}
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
	
/*	function Tables(){
		TestTable3();
	}
	LoadDataTablesScripts(Tables);
*/
/*	$("#ship_info_table2").DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
		searching: false
    });*/

    $("#ship_info_table2").DataTable( {
			dom: 'Bfrtip',
			buttons: ['csv']
		}) ;
	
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




function report_shop_order_search_form(){
	$comm= new Commercial();
	//mojjammal @ 02-10-2017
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
				<h4>SHIPMENT PLANNING INFORMATION SERACH</h4>
				<div id="report_shop_order_search_form" style="display: none">
					<form id="report_shop_order_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="report_shop_order_search_form_submit">
						<table width="100%">
							<tr>
								<th colspan="3">SEASON</th>
								<td colspan="2">
									<select id="season_code" name="season_code" class="form-control input-medium">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season,ord_season_year FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season,ord_season_year ORDER BY ord_season_year, ord_season";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
									echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
									}
									?>
									</select>
								</td>
							</tr>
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
								<th colspan="3">CD DATE FROM </th>
								<td><input type="text" id="from_date" name="from_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_date" name="to_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">CONFIRM DATE FROM </th>
								<td><input type="text" id="from_c_goods_rdy_dt" name="from_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_c_goods_rdy_dt" name="to_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">UPLOAD FROM </th>
								<td><input type="text" id="ul_from_date" name="ul_from_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="ul_to_date" name="ul_to_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">INVOICE NO FROM</th>
								<td><input type="text" id="invoice_no_fr" name="invoice_no_fr" class="form-control input-medium"></td>
								<td> TO <input type="text" id="invoice_no_to" name="invoice_no_to" class="form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">INVOICE TYPE</th>
								<td><select name="invoice_type" class="input-medium">
								<option value="1">GENERAL</option>
								<option value="2">BREAK-DOWN</option>
								</select>
								</td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#report_shop_order_search_form").dialog({
			height: "auto",
			width: "550px",
			modal: true,
			title: "SHOP ORDER SEARCH WITH CD DATE",
			buttons:
			{
				"SUBMIT": function () {
					$("#report_shop_order_search_form_submit").submit();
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



/**
Report Using Temp Tables
**/
/* 
function shipment_planning_info_report666666(){
	$comm= new Commercial();
	
	//mojjammal @ 02-10-2017
	include "admin/connection.php";
	include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$from_cd_date=$_POST['from_date'];
	$to_cd_date= $_POST['to_date'];
	$customer_code=$_POST['cust_code'];
	$invoice_no=$_POST['invoice_no'];
	$condition="";

if($customer_code!=""){
	$condition.=" AND vos.cust_code='$customer_code'";
}

if($invoice_no!=""){
	$condition.=" AND spi.draft_inv_no='$invoice_no'";
}

if(($from_cd_date!="") && ($to_cd_date!="")){
	$condition.=" AND vos.cd_date BETWEEN '$from_cd_date' AND '$to_cd_date'";
}
?>

<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<!--<li style="text-align: center;"><a href="write_shipment_planning_excel.php" id="excel" target="_blank" class="pull-left"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></li>-->
<li><a onclick='tableToExcel("datatable-3")'><i class="fa fa-file-excel-o fa-2x"></i></a></li>
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>SHIPMENT PLANNING INFORMATION REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php

//Get Shop order no for fetching date from IFSAPP
odbc_exec($conn_db,"DELETE FROM temp_rpt_outbound WHERE REPORT_BY='$user_id'");

$query="SELECT vos.SHOP_ORDER_NO FROM tbl_ORDER vos WHERE vos.ORDER_STATUS=1 $condition";
$res= odbc_exec($conn_db, $query);

$x=odbc_num_rows($res);

if($x>0){
$rs=odbc_exec($conn_db, $query);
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
echo ${'shop_order_no0'};
echo ${'shop_order_no1'};
echo ${'shop_order_no3'};

exit;
while($k <= $j){
$shop_order_no = substr(${'shop_order_no'.$k},3);
 echo $Query="
SELECT distinct SOL.ORDER_NO SHOP_ORDER_NO, sp.DEL_TERMS_LOCATION DESTINATION_PORT , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION
,(SELECT SOM.STATUS
FROM IFSAPP.C_SHOP_ORD_MISC_MATERIAL_CFV SOM 
, IFSAPP.INDISCRETE_CHARACTERISTIC ICA
, IFSAPP.SHOP_ORD SO
WHERE SOM.CHARACTERISTIC_CODE=ica.CHARACTERISTIC_CODE AND SO.ORDER_NO=SOM.ORDER_NO AND SO.RELEASE_NO=SOM.RELEASE_NO 
AND SO.SEQUENCE_NO= SOM.SEQUENCE_NO AND ICA.DESCRIPTION='MASTER CARTOON BARCODE LABEL' AND SO.ORDER_NO =SOL.ORDER_NO) LABEL_STATUS
,(SELECT sum (SO.QUANTITY) LASTING
FROM IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SO
WHERE SO.ORDER_NO =SOL.ORDER_NO AND SO.OPERATION_NO ='601') READY_QTY
FROM ifsapp.SHIPMENT_ORDER_LINE sol,ifsapp.SHIPMENT sp 
where SP.SHIPMENT_ID=SOL.SHIPMENT_ID
and STATE <> 'Cancelled' and SP.CONTRACT='UNIT1' AND SOL.ORDER_NO in ('$shop_order_no')";

$t=odbc_exec($conn_ifs,$Query);



$values="";
WHILE(odbc_fetch_row($t)){
	$values.="('".odbc_result($t,1)."','".odbc_result($t,2)."','".odbc_result($t,3)."','".odbc_result($t,4)."','".odbc_result($t,5)."',
	'".odbc_result($t,6)."','".odbc_result($t,7)."','".odbc_result($t,8)."','".$user_id."'),";
}
$values=rtrim($values,",");
$qry="INSERT INTO [temp_rpt_outbound]
           ([SHOP_ORDER_NO]
           ,[DESTINATION_PORT]
           ,[EX_FACTORY_DATE]
           ,[BL_AWB_NO]
           ,[BL_AWB_DATE]
           ,[FINAL_DESTINATION]
           ,[LABEL_STATUS]
           ,[READY_QTY]
           ,[REPORT_BY])
		   VALUES $values";
 
 odbc_exec($conn_db,$qry);
 
} 

}

}
// Report useing Temp Table End */ 
?>


<?php

function ship_plan_upload_report_form(){
	$comm= new Commercial();
	//mojjammal @ 13-02-2018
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
				<h4>UPLOAD SHIPMENT PLANNING INFOR SERACH</h4>
				<div id="shipment_plan_upload_report_form" style="display: none">
					<form id="shipment_plan_upload_report_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="shipment_plan_upload_report_form_submit">
						<table width="100%">
							<!--<tr>
								<th colspan="3">PLAN DATE FROM </th>
								<td><input type="text" id="from_date" name="from_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_date" name="to_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">CONFIRM DATE FROM </th>
								<td><input type="text" id="from_c_goods_rdy_dt" name="from_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_c_goods_rdy_dt" name="to_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
							</tr>-->
							<tr>
								<th colspan="3">EXCEL UPLOAD FROM </th>
								<td><input type="text" id="ul_from_date" name="ul_from_date" class="datepicker form-control input-medium"></td>
								<td> <b>TO</b> <input type="text" id="ul_to_date" name="ul_to_date" class="datepicker form-control input-medium"></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#shipment_plan_upload_report_form").dialog({
			height: "auto",
			width: "550px",
			modal: true,
			title: "SHOP ORDER SEARCH WITH DATE RANGE",
			buttons:
			{
				"SUBMIT": function () {
					$("#shipment_plan_upload_report_form_submit").submit();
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



function shipment_planupload_info_report(){
	$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";
	//include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$ul_from_date=$_POST['ul_from_date'];
	$ul_to_date= $_POST['ul_to_date'];
	
	$condition="";
	$upload_cond=0;

if(($ul_from_date!="") && ($ul_to_date!="")){
	$condition.=" entry_date BETWEEN '$ul_from_date' AND '$ul_to_date'";
}
/* 
if(($ul_from_date!="") && ($ul_to_date!="")){
	$values="";
	$ulQuery = "SELECT distinct(shop_order_no) FROM tbl_shipment_planning_info_upload_history WHERE entry_date BETWEEN '".$ul_from_date."' AND '".$ul_to_date."' ORDER BY shop_order_no DESC";
	$rs = odbc_exec($conn_db, $ulQuery);

	while(odbc_fetch_row($rs)){
		$values .= "'".odbc_result($rs,'shop_order_no') . "', ";
	}
	$values = substr($values, 0, strlen($values) - 1);
	$values = rtrim($values,",");
	if ($values != ""){
		$condition.=" AND vos.shop_order_no IN (".$values.")";
	} else {
		$condition.=" AND vos.shop_order_no = '".$values."'";
	}
	
} */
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
<h4>SHIPMENT PLANNING UPLOAD DATE WISE INFORMATION</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
$SQL="SELECT distinct tsu.[order_id]
	,[shop_order_no]
	,[production_status]
	,[pln_goods_rdy_date]
	,[confrm_goods_rdy_date]
	,tsu.[entry_date]
	,tuh.maxentry_date
	FROM [tbl_shipment_planning_info_upload_history] tsu,
	(SELECT MAX(entry_date) maxentry_date, order_id
	FROM [tbl_shipment_planning_info_upload_history]
	WHERE $condition
	GROUP BY order_id) tuh
	WHERE tsu.$condition
	and tuh.order_id=tsu.order_id and tuh.maxentry_date=tsu.entry_date
	ORDER BY tsu.order_id, tsu.entry_date desc";
  
  
$result=odbc_exec($conn_db, $SQL);
$count=odbc_num_rows($result);
?>
<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
<thead>
<tr>
<th>SHOP ORDER</th>
<th>PLANNED GOODS READY DATE</th>
<th>CONFIRM GOODS READY DATE</th>
<th>PRODUCTION STATUS</th>
<th>ENTRY DATE</th>
</tr>
</thead><tbody>
<?php
if($count>0){
$rs=odbc_exec($conn_db, $SQL);
while(odbc_fetch_row($rs)){
echo '<tr>';
	echo '<td>'.odbc_result($rs, "shop_order_no").'</td>';
	echo '<td>';
	echo date("d-M-Y",strtotime(odbc_result($rs, "pln_goods_rdy_date")));
	echo '</td>';
	echo '<td>';
	echo date("d-M-Y",strtotime(odbc_result($rs, "confrm_goods_rdy_date")));
	echo '</td>';
	echo '<td>'.odbc_result($rs, "production_status").'</td>';
	echo '<td>';
	echo date("d-M-Y",strtotime(odbc_result($rs, "entry_date")));
	echo '</td>';
echo '</tr>';
}
}else{
echo '<tr>';
	echo '<td colspan="5">NO RECORD FOUND.</td>';
echo '</tr>';
}
?>
</tbody>
</table>
<?php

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









//mojjammal
//05-10-2018
function drfift_inv_shipment_planning_report(){
	$comm= new Commercial();
	//mojjammal @ 02-10-2017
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
				<h4>SHIPMENT PLANNING INFORMATION SERACH</h4>
				<div id="drfift_inv_shipment_planning_report" style="display: none">
					<form id="drfift_inv_report_shop_order_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="drfift_inv_report_shop_order_search_form_submit">
						<table width="100%">
							<tr>
								<th colspan="3">SEASON</th>
								<td colspan="2">
									<select id="season_code" name="season_code" class="form-control input-medium">
									<option value="">ALL</option>
									<?php
									$SQL = "SELECT ord_season,ord_season_year FROM tbl_released_order_om WHERE ord_season != '' GROUP BY ord_season,ord_season_year ORDER BY ord_season_year, ord_season";
									$rs = odbc_exec ( $conn_db, $SQL );
									while ( odbc_fetch_row ( $rs ) ) {
									$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
									echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
									}
									?>
									</select>
								</td>
							</tr>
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
								<th colspan="3">CD DATE FROM </th>
								<td><input type="text" id="from_date" name="from_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_date" name="to_date" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">CONFIRM DATE FROM </th>
								<td><input type="text" id="from_c_goods_rdy_dt" name="from_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="to_c_goods_rdy_dt" name="to_c_goods_rdy_dt" class="datepicker form-control input-medium"></td>
							</tr>
							<tr>
								<th colspan="3">UPLOAD FROM </th>
								<td><input type="text" id="ul_from_date" name="ul_from_date" class="datepicker form-control input-medium"></td>
								<td> TO <input type="text" id="ul_to_date" name="ul_to_date" class="datepicker form-control input-medium"></td>
							</tr>
							<!--<tr>
								<th colspan="3">INVOICE NO FROM</th>
								<td><input type="text" id="invoice_no_fr" name="invoice_no_fr" class="form-control input-medium"></td>
								<td> TO <input type="text" id="invoice_no_to" name="invoice_no_to" class="form-control input-medium"></td>
							</tr>-->
							<tr>
								<th colspan="3">INVOICE TYPE</th>
								<td><select name="invoice_type" class="input-medium">
								<option value="1">DRIFT</option>
								<option value="2">FINAL</option>
								</select>
								</td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
	$("document").ready(function(){
		$("#drfift_inv_shipment_planning_report").dialog({
			height: "auto",
			width: "550px",
			modal: true,
			title: "SHOP ORDER SEARCH WITH CD DATE",
			buttons:
			{
				"SUBMIT": function () {
					$("#drfift_inv_report_shop_order_search_form_submit").submit();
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



//mojjammal
// new report 15-10-2018
function drfift_inv_shipment_planning_info_report(){
	$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";
	//include "include/function_common.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$from_cd_date=$_POST['from_date'];
	$to_cd_date= $_POST['to_date'];
	$ul_from_date=$_POST['ul_from_date'];
	$ul_to_date= $_POST['ul_to_date'];
	$customer_code=$_POST['cust_code'];
	//$invoice_no_fr=$_POST['invoice_no_fr'];
	//$invoice_no_to=$_POST['invoice_no_to'];
	$season_code=$_POST['season_code'];
	$from_c_goods_rdy_date=$_POST['from_c_goods_rdy_dt'];
	$to_c_goods_rdy_date=$_POST['to_c_goods_rdy_dt'];
	$invoice_type=$_POST['invoice_type'];
	
	$condition="";
	$upload_cond=0;
	

if($season_code!=""){
	$condition.=" AND shop_order_no LIKE ('%".$season_code."')";
}

if($customer_code!=""){
	$condition.=" AND vspir.cust_code='$customer_code'";
}

/* if(($invoice_no_fr != "") && ($invoice_no_to != "")){
	if ($invoice_type == 1){
		$condition.=" AND vspir.[draft_inv_num] BETWEEN '$invoice_no_fr' AND '$invoice_no_to'";
	} else {
		$condition.=" AND vspir.[draft_inv_num_br] BETWEEN '$invoice_no_fr' AND '$invoice_no_to'";
	}
} */

if(($from_cd_date!="") && ($to_cd_date!="")){
	$condition.=" AND cd_date BETWEEN '$from_cd_date' AND '$to_cd_date'";
}

if(($from_c_goods_rdy_date!="") && ($to_c_goods_rdy_date!="")){
	$condition.=" AND confrm_goods_rdy_date BETWEEN '$from_c_goods_rdy_date' AND '$to_c_goods_rdy_date'";
}

if(($ul_from_date!="") && ($ul_to_date!="")){
	$values="";
	$ulQuery = "SELECT distinct(shop_order_no) FROM tbl_shipment_planning_info_upload_history WHERE entry_date BETWEEN '".$ul_from_date."' AND '".$ul_to_date."' ORDER BY shop_order_no DESC";
	$rs = odbc_exec($conn_db, $ulQuery);

	while(odbc_fetch_row($rs)){
		$values .= "'".odbc_result($rs,'shop_order_no') . "', ";
	}
	$values = substr($values, 0, strlen($values) - 1);
	$values = rtrim($values,",");
	if ($values != ""){
		$condition.=" AND shop_order_no IN (".$values.")";
	} else {
		$condition.=" AND shop_order_no = '".$values."'";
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
<h4>SHIPMENT PLANNING INFORMATION REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
<?php
 $SQL="SELECT vspir.[shop_order_no]
      ,vspir.[order_id]
      ,vspir.[booking_to_date]
      ,vspir.[vessel_cut_off_date]
      ,vspir.[forwarder_name]
      ,vspir.[forwarder_apr_date]
      ,vspir.[forwarder_apr_status]
      ,vspir.[etd_origin_date]
      ,vspir.[eta_dest_date]
      ,vspir.[bl_rels_date]
      ,vspir.[docsub_to_date]
      ,vspir.[dhl_number]
      ,vspir.[dhl_date]
      ,vspir.[bank_name]
      ,vspir.[payment_term]
      ,vspir.[payment_mode]
      ,vspir.[freight_term]
      ,vspir.[shipment_mode]
      ,vspir.[draft_inv_no]
      ,vspir.[draft_inv_num]
      ,vspir.[final_inv_no]
      ,vspir.[final_inv_num]
      ,vspir.[remarks]
      ,vspir.[production_status]
      ,vspir.[pln_exfactory_date]
      ,vspir.[confrm_goods_rdy_date]
      ,vspir.[pln_goods_rdy_date]
      ,vspir.[cust_code]
      ,vspir.[cust_name]
      ,vspir.[order_receive_date]
      ,vspir.[cd_date]
      ,vspir.[cust_po_date]
      ,vspir.[totalqty]
      ,vspir.[shipped_qty]
      ,vspir.[balance_qty]
      ,vspir.[price]
      ,vspir.[currency]
      ,vspir.[pd_date]
      ,vspir.[sample_order_no]
      ,vspir.[sample_order_id]
      ,vspir.[approval]
      ,vspir.[dispatch_date]
      ,vspir.[Sample_Remarks]
      ,vspir.[valid]
      ,vspir.[insp_date]
      ,vspir.[insp_date_end]
      ,vspir.[insp_result]
      ,vspir.[insp_report_path] [report_path]
      ,vspir.[insp_report_no] [report_no]
      ,vspir.[test_sample_req_code] [sample_req_code]
      ,ttrs.[payment_status]
      ,ttrs.[result] [test_result]
      ,ttrs.[test_result_no]
      ,ttrs.[result_date]
      ,ttrs.[trf_result_due_date]
      ,ttrs.[file_path] [test_result_file_path]
      ,ttrs.[invoice_no] [test_invoice_no]
      ,tcrs.[insp_required]
      ,tcrs.[test_required]
  FROM [view_shipment_planning_info_report_new] vspir
  LEFT OUTER JOIN tbl_test_result_status ttrs ON vspir.test_sample_req_code = ttrs.sample_req_code
  LEFT OUTER JOIN tbl_customer_required_status tcrs ON vspir.cust_code = tcrs.cust_code
WHERE vspir.valid = 1 $condition
 
  ORDER BY vspir.shop_order_no, vspir.cd_date ASC";
//AND vspir.[draft_inv_no] IS NOT NULL AND vspir.shop_order_no IS NOT NULL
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
$Query="select distinct A.STATUS,A.LASTING, A.ORDER_NO, A.DEL_TERMS_LOCATION, A.EX_FACTORY_DATE, A.BL_AWB_NO , A.BL_AWB_DATE, A.FINAL_DESTINATION   from 
(
select distinct SM.STATUS ,
 sum(SOD.QUANTITY) LASTING, SO.ORDER_NO ,SP.SHIPMENT_ID, 
  sp.DEL_TERMS_LOCATION , to_char( sp.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
sp.BL_AWB_NO , sp.BL_AWB_DATE, sp.FINAL_DESTINATION
 from IFSAPP.SHOP_ORD SO
  left outer join IFSAPP.SHP_ORD_OPERATION_SIZE_DTL SOD on
   SO.ORDER_NO=soD.ORDER_NO and SOD.OPERATION_NO ='601'
   left outer join ifsapp.C_SHOP_ORD_MISC_MATERIAL sm on 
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
<th>CD DATE</th>
<th>PD DATE</th>
<th>ORDER QTY</th>
<th>READY QTY</th>
<th>SHIPPED QTY</th>
<th>BALANCE QTY</th>
<th>PLANNED GOODS READY DATE</th>
<th>CONFIRM GOODS READY DATE</th>
<th>EX-FACTORY DT</th>
<th>CUT OFF DT</th>
<th>INVOICE NO</th>
<th>FINAL INVOICE NO</th>
<th>SHIPMENT MODE</th>
<th>PAYMENT TERM</th>
<th>BANK</th>
<th>PAYMENT MODE</th>
<th>FREIGHT TERM</th>
<th>FORWARDER</th>
<th>FORWARDER APPROVAL DATE</th>
<th>FORWARDER APPROVAL STATUS</th>
<th>BOOKING DATE TO FORWARDER</th>
<th>BL/AWB NO</th>
<th>BL/AWB DATE</th>
<th>ETD ORIGIN DATE</th>
<th>ETA DEST DATE</th>
<th>BL REL DATE</th>
<th>DOC SUB TO DATE</th>
<th>DHL NUMBER</th>
<th>DHL DATE</th>
<th>DESTINATION PORT</th>
<th>DESTINATION COUNTRY</th>
<th>INSPECTION DATE</th>
<th>INSPECTION REPORT STATUS</th>
<th>INSPECTION REPORT</th>
<th>TEST RESULT DUE DATE</th>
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
$min_balance_qty = "";
$shop_ord_no = "";
foreach($array1 as $key => $value){
	$shop=$value['SHOP_ORDER_NO'];
	$nResults = filter_by_value($array2, 'ORDER_NO', $shop);
	$EX_FACTORY_DATE='';
	$LABEL_STATUS='';
	$LASTING=0;
	$FINAL_DESTINATION='';
	$DESTINATION_POST='';
	$BL_AWB_NO='';
	$BL_AWB_DATE='';
	if(!empty($nResults)){
		$ar=array_keys($nResults);
		$arp = $ar[0];
		$EX_FACTORY_DATE=$nResults[$arp]['EX_FACTORY_DATE'];
		$LABEL_STATUS=$nResults[$arp]['STATUS'];
		$LASTING=$nResults[$arp]['LASTING'];
		$FINAL_DESTINATION=$nResults[$arp]['FINAL_DESTINATION'];
		$DESTINATION_POST=$nResults[$arp]['DEL_TERMS_LOCATION'];
		$BL_AWB_NO=$nResults[$arp]['BL_AWB_NO'];
		$BL_AWB_DATE=$nResults[$arp]['BL_AWB_DATE'];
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
	//if(($shop_ord_no != $chk_shop_ord) && ($total_qty != $chk_total_qty)){
	if(($shop_ord_no != $chk_shop_ord)){
		echo '<td>'.$total_qty.'</td>';
	}else{
		echo '<td>0</td>';
	}
	if(($shop_ord_no != $chk_shop_ord)){ //IFS
		echo '<td>'.$LASTING.'</td>';
	}else{
		echo '<td>0</td>';
	}
	$chk_shop_ord = $shop_ord_no;
	$chk_total_qty = $total_qty;
	//$chk_brd_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	///* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>'.intval($value['SHIPPED_QTY']).'</td>';
	//}else{ */
		//echo '<td>'.odbc_result(odbc_exec($conn_db, "SELECT shipped_qty FROM tbl_shipment_planning_info_new WHERE shop_order_no = '".$shop_ord_no."'"),"shipped_qty").'</td>';
	//}
	//$min_balance_qty = intval(odbc_result(odbc_exec($conn_db, "SELECT min([balance_qty]) FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),""));
	$balance_qty = intval($value['BALANCE_QTY']);
	//if(($shop_ord_no != $chk_shop_ord) && ($total_qty != $chk_total_qty)){
	///* if ($min_balance_qty == $balance_qty){
		echo '<td>'.$balance_qty.'</td>';
	//}else { */
		//echo '<td>'.odbc_result(odbc_exec($conn_db, "SELECT balance_qty FROM tbl_shipment_planning_info_new WHERE shop_order_no = '".$shop_ord_no."'"),"balance_qty").'</td>';
	//}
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
	/* echo '<td>'; //IFS
	if($EX_FACTORY_DATE == ""){
		echo "";
	}else{
		echo $EX_FACTORY_DATE;
	}
	echo '</td>'; */
	echo '<td>';
	//if($chk_brd_shop_order_no==""){
		if ($value['PLN_EXFACTORY_DATE'] == NULL){ 
			echo "";
		}else{
			echo date("d-M-Y",strtotime($value['PLN_EXFACTORY_DATE']));
		}
	/* }else{
		if ($value['BR_EX_FACTORY_DATE'] == NULL){
			echo "";
		}else{
			echo date("d-M-Y",strtotime($value['BR_EX_FACTORY_DATE']));
		}
	} */
	echo '</td>';
	//vessel_cut_off_date_br
	
	
	
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['VESSEL_CUT_OFF_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['VESSEL_CUT_OFF_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['VESSEL_CUT_OFF_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['VESSEL_CUT_OFF_DATE']));
			}
		echo '</td>';
	//}
	
	
	
	
	
	//$chk_shop_order_no = odbc_result(odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_shipment_pla_shopord_breakdwn WHERE shop_order_no = '".$shop_ord_no."'"),"shop_order_no");
	//if($chk_brd_shop_order_no==""){
		echo '<td>'.$value['DRAFT_INV_NO'].''.$value['DRAFT_INV_NUM'].'</td>';
	/* }else{
		echo '<td>'.$value['INVOICE_NO'].''.$value['DRAFT_INV_NUM_BR'].'</td>';
	}
 */
	//if($chk_brd_shop_order_no==""){
		echo '<td>'.$value['FINAL_INV_NO'].''.$value['FINAL_INV_NUM'].'</td>';
	/* }else{
		echo '<td>'.$value['INVOICE_NO'].''.$value['DRAFT_INV_NUM_BR'].'</td>';
	}
 */
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['SHIPMENT_MODE_BR']==""){
				echo "";
			}else{
				echo $value['SHIPMENT_MODE_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['SHIPMENT_MODE']==""){
				echo "";
			}else{
				echo $value['SHIPMENT_MODE'];
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['PAYMENT_TERM_BR']==""){
				echo "";
			}else{
				echo $value['PAYMENT_TERM_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['PAYMENT_TERM']==""){
				echo "";
			}else{
				echo $value['PAYMENT_TERM'];
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['BANK_NAME_BR']==""){
				echo "";
			}else{
				echo $value['BANK_NAME_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['BANK_NAME']==""){
				echo "";
			}else{
				echo $value['BANK_NAME'];
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['PAYMENT_MODE_BR']==""){
				echo "";
			}else{
				echo $value['PAYMENT_MODE_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['PAYMENT_MODE']==""){
				echo "";
			}else{
				echo $value['PAYMENT_MODE'];
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FREIGHT_TERM_BR']==""){
				echo "";
			}else{
				echo $value['FREIGHT_TERM_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['FREIGHT_TERM']==""){
				echo "";
			}else{
				echo $value['FREIGHT_TERM'];
			}
		echo '</td>';
	//}
	
	
	
	
	
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FORWARDER_NAME_BR']==""){
				echo "";
			}else{
				echo $value['FORWARDER_NAME_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['FORWARDER_NAME']==""){
				echo "";
			}else{
				echo $value['FORWARDER_NAME'];
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FORWARDER_APR_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['FORWARDER_APR_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['FORWARDER_APR_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['FORWARDER_APR_DATE']));
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['FORWARDER_APR_STATUS_BR']==""){
				echo "";
			}else{
				echo $value['FORWARDER_APR_STATUS_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['FORWARDER_APR_STATUS']==""){
				echo "";
			}else{
				echo $value['FORWARDER_APR_STATUS'];
			}
		echo '</td>';
	//}
	
	
	
	
	
	
	
	
	
	
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['BOOKING_TO_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BOOKING_TO_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['BOOKING_TO_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BOOKING_TO_DATE']));
			}
		echo '</td>';
	//}
	
	
	
	
	
	
	
	
	
	echo '<td>'.$BL_AWB_NO.'</td>'; //IFS
	echo '<td>'; //IFS
	if($BL_AWB_DATE=="01-Jan-1970"){
		echo "";
	}else{
		echo $BL_AWB_DATE;
	}
	echo '</td>';
	
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['ETD_ORIGIN_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETD_ORIGIN_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['ETD_ORIGIN_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETD_ORIGIN_DATE']));
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['ETA_DEST_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETA_DEST_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['ETA_DEST_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['ETA_DEST_DATE']));
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['BL_RELS_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BL_RELS_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['BL_RELS_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['BL_RELS_DATE']));
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['DOCSUB_TO_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DOCSUB_TO_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['DOCSUB_TO_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DOCSUB_TO_DATE']));
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['DHL_NUMBER_BR']==""){
				echo "";
			}else{
				echo $value['DHL_NUMBER_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['DHL_NUMBER']==""){
				echo "";
			}else{
				echo $value['DHL_NUMBER'];
			}
		echo '</td>';
	//}
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['DHL_DATE_BR']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DHL_DATE_BR']));
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['DHL_DATE']==""){
				echo "";
			}else{
				echo date("d-M-Y",strtotime($value['DHL_DATE']));
			}
		echo '</td>';
	//}
	
	
	






	echo '<td>'.$DESTINATION_POST.'</td>'; //IFS
	echo '<td>'.$FINAL_DESTINATION.'</td>'; //IFS
	echo '<td>';
	if(($value['INSP_DATE_END']=="") || ($value['INSP_DATE_END'] < "1971-01-01 00:00:00")){
		if(($value['INSP_DATE']=="") || ($value['INSP_DATE'] < "1971-01-01 00:00:00")){
			echo "";
		} else {
			echo date("d-M-Y",strtotime($value['INSP_DATE']));
		}
	}else{
		echo date("d-M-Y",strtotime($value['INSP_DATE_END']));
	}
	echo '</td>';
	
	if ($value['INSP_RESULT'] != ""){
		echo '<td>'.$value['INSP_RESULT'].'</td>';
	} else {
		if ($value['INSP_REQUIRED'] == "REQUIRED"){
			echo '<td>REQUIRED</td>';
		} else {
			echo '<td>NOT REQUIRED</td>';
		}
	}
    //tcrs.[test_required]
	$chk = $value['REPORT_PATH'];
	if ($chk != ""){
		echo '<td><a href="'.$value['REPORT_PATH'].'" id="View" target="_blank" class="pull-left">'.$value['REPORT_NO'].'</a></td>';
	} else {
		echo '<td>'.$value['REPORT_NO'].'</td>';
	}
	echo '<td>';
	if($value['TRF_RESULT_DUE_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['TRF_RESULT_DUE_DATE']));
	}
	echo '</td>';
	echo '<td>';
	if($value['RESULT_DATE']==""){
		echo "";
	}else{
		echo date("d-M-Y",strtotime($value['RESULT_DATE']));
	}
	echo '</td>';
	
	
	if ($value['TEST_RESULT'] != ""){
		echo '<td>'.$value['TEST_RESULT'].'</td>';
	} else {
		if ($value['TEST_REQUIRED'] == "REQUIRED"){
			echo '<td>REQUIRED</td>';
		} else {
			echo '<td>NOT REQUIRED</td>';
		}
	}
	$report_chk = $value['TEST_RESULT_FILE_PATH'];
	if ($report_chk != ""){
		echo '<td><a href="'.$value['TEST_RESULT_FILE_PATH'].'" id="View" target="_blank" class="pull-left">'.$value['TEST_RESULT_NO'].'</a></td>';
	} else {
		echo '<td>'.$value['TEST_RESULT_NO'].'</td>';
	}
	echo '<td>'.$LABEL_STATUS.'</td>'; //IFS
	echo '<td>'.$value['PRODUCTION_STATUS'].'</td>';
	/* if(($chk_brd_shop_order_no != "") || ($chk_brd_shop_order_no != null)){
		echo '<td>';
			if($value['REMARKS_BR']==""){
				echo "";
			}else{
				echo $value['REMARKS_BR'];
			}
		echo '</td>';
	}else{ */
		echo '<td>';
			if($value['REMARKS']==""){
				echo "";
			}else{
				echo $value['REMARKS'];
			}
		echo '</td>';
	//}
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
    $("#ship_info_table2").DataTable( {
			dom: 'Bfrtip',
			buttons: ['csv']
		}) ;
	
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