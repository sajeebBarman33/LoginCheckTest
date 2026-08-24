<?php 

function in_bound_report_info_report_n(){
?>
<form id="shipment_plan_entry_form_submit" method="POST" action="home_com.php">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<input type="hidden" name="sql" id="sql" value="shipment_plan_entry_form_save">
<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<!--<li style="text-align: center;"><a href="write_shipment_planning_excel.php" id="excel" target="_blank" class="pull-left"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></li>-->
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>INCOMING RM APEX IT REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
	<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
		<thead>
			<tr>
				<th>COMMERCIAL INVOICE</th>
				<th>SUPPLIER NAME</th>
				<th>SUPPLIER OWNER</th>
				<th>ORDER NO</th>
				<th>PART NO</th>
				<th>PART DESCRIPTION</th>
				<th>QTY IN TRANSIT</th>
				<th>PURCH UOM</th>
				<th>ETD</th>
				<th>ETA DATE</th>
				<th>TENTATIVE DEL DATE AT FACT</th>
				<th>ACT DEL AT FACT</th>
				<th>MOS</th>
			</tr>
		</thead>
		<tbody>
		<?php
			$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";

	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	$site=$_POST["site"];

	$part=$_POST['part_no'];
	$order= $_POST['order_no'];
	$com_invoice=$_POST['com_invoice'];
	$supplier_code=$_POST['cust_code'];
	
	$eta_date_from=$_POST['eta_date_from'];
	$eta_date_to=$_POST['eta_date_to'];
	$tenta_fact_from=$_POST['tenta_fact_from'];
	$tenta_fact_to=$_POST['tenta_fact_to'];
	$act_fact_from=$_POST['act_fact_from'];
	$act_fact_to=$_POST['act_fact_to'];
	$mos_code_post=$_POST['mos_code'];
	$part_desc=$_POST['part_desc'];
	
	$Part_no="";
	$Order_No="";
	$COMMERCIAL_INVOICE="";
	$SUPPLIER_NAME="";
	$date_range="";
	$mos_code="";
	
	if($part != ""){
		$Part_no = "".$part."%";
	}
	
	if($part_desc != ""){
		$Part_no = "%".$part_desc."%";
	}
	
	if($order != ""){
		$Order_No = "".$order."";
	}
	
	if($com_invoice != ""){
		$COMMERCIAL_INVOICE = "".$com_invoice."";
	}
	
	if($supplier_code != ""){
		$SUPPLIER_NAME = "".$supplier_code."";
	}
	if($mos_code_post != ""){
		$mos_code = "".$mos_code_post."";
	}

	/*if(($eta_date_from != "") && ($eta_date_to!= "")){
		$date_range .= " AND trunc(psp.ETA_DATE) BETWEEN TO_DATE('$eta_date_from', 'YYYY-MM-DD') AND TO_DATE('$eta_date_to', 'YYYY-MM-DD') ";
	}
	if(($tenta_fact_from != "") && ($tenta_fact_to!= "")){
		$date_range .= " AND trunc(psp.SHIPMENT_DATE) BETWEEN TO_DATE('$tenta_fact_from', 'YYYY-MM-DD') AND TO_DATE('$tenta_fact_to', 'YYYY-MM-DD') ";
	}
	if(($act_fact_from != "") && ($act_fact_to!= "")){
		$date_range .= " AND trunc(plp.".'"CF$_ACT_DEL_AT_FACT"'.") BETWEEN TO_DATE('$act_fact_from', 'YYYY-MM-DD') AND TO_DATE('$act_fact_to', 'YYYY-MM-DD') ";
	}*/

		if(($tenta_fact_from != "") && ($tenta_fact_to!= "")){
		$date_range .= " AND trunc(ps.SHIPMENT_DATE) BETWEEN TO_DATE('$tenta_fact_from', 'YYYY-MM-DD') AND TO_DATE('$tenta_fact_to', 'YYYY-MM-DD')";
	}

		$qeury="select psp.IMPORT_LC_SHIP_ID  Commercial_invoice, ifsapp.Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) Supplier_Name , PS.ORDER_NO, ifsapp.Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO, ps.LINE_NO,ps.RELEASE_NO) Part_no, ifsapp.Purchase_Order_Line_Part_API.Get_Description(ps.ORDER_NO, ps.LINE_NO,ps.RELEASE_NO) part_Description, sum(ps.PURCH_QTY_TO_REC ) Qty_In_Transit, ifsapp.PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas(ps.ORDER_NO,ps.LINE_NO, ps.RELEASE_NO) Purch_UOM,psp.BL_DATE ETD, psp.ETA_DATE, psp.SHIPMENT_DATE Tentative_Del_Date_at_Fact, plp.".'"CF$_ACT_DEL_AT_FACT"'." ACT_DEL_AT_FACT, psp.MODE_OF_SHIPMENT_DB MOS ,  ifsapp.SUPPLIER_INFO_API.Get_Suppliers_Own_Id (psp.VENDOR_NO) SUPPLIER_OWNER
		from ifsapp.PURINV_SHIPMENTS psp,ifsapp.PURINV_SHIP_POLINE ps,ifsapp.PURINV_SHIPMENTS_CFV plp,
		(select ps.SHIPMENT_ID
		from ifsapp.PURINV_SHIPMENTS psp,ifsapp.PURINV_SHIP_POLINE ps,ifsapp.PURINV_SHIPMENTS_CFV plp
		WHERE (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PSP.CONTRACT='$site' and trunc(psp.CREATED_DATE) > trunc(to_date('31/Dec/2015','DD/MM/YYYY')) minus
		(select  distinct ps.SHIPMENT_ID
		from ifsapp.PURINV_SHIPMENTS psp,ifsapp.PURINV_SHIP_POLINE ps,ifsapp.PURINV_SHIPMENTS_CFV plp,ifsapp.PURCHASE_RECEIPT_NEW pr
		WHERE (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PR.SHIPMENT_ID=PSP.SHIPMENT_ID and trunc(pr.APPROVED_DATE) > trunc(to_date('31/Dec/2015','DD/MM/YYYY')) and PSP.CONTRACT='$site') ) AA
		WHERE (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') 
		AND ps.SHIPMENT_ID=PSP.SHIPMENT_ID 
		AND PLP.SHIPMENT_ID =PSP.SHIPMENT_ID 
		AND PSP.CONTRACT='$site' 
		AND  ps.SHIPMENT_ID =AA.SHIPMENT_ID 
		AND ifsapp.Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) like nvl('$Part_no','%') 
		AND PS.ORDER_NO like nvl('$Order_No','%') 
		AND psp.IMPORT_LC_SHIP_ID like nvl('$COMMERCIAL_INVOICE','%') 
		AND ifsapp.Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) like  nvl('$SUPPLIER_NAME','%')
		AND psp.MODE_OF_SHIPMENT_DB like  nvl('$mos_code','%')
		$date_range
		group by psp.IMPORT_LC_SHIP_ID,psp.VENDOR_NO,PS.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO,psp.SHIPMENT_DATE ,plp.".'"CF$_ACT_DEL_AT_FACT"'." ,psp.BL_DATE,psp.MODE_OF_SHIPMENT_DB,psp.ETA_DATE";
		/* 
		$excel_qeury="select psp.IMPORT_LC_SHIP_ID  Commercial_invoice, Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) Supplier_Name ,PS.ORDER_NO, Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) Part_no, Purchase_Order_Line_Part_API.Get_Description(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) part_Description,  sum(ps.PURCH_QTY_TO_REC ) Qty_In_Transit, PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) Purch_UOM,psp.BL_DATE ETD,psp.ETA_DATE , psp.SHIPMENT_DATE  Tentative_Del_Date_at_Fact, plp.".'"CF$_ACT_DEL_AT_FACT"'." ACT_DEL_AT_FACT,psp.MODE_OF_SHIPMENT_DB  MOS 
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp,
		(select ps.SHIPMENT_ID
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp
		where (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PSP.CONTRACT='UNIT1' and trunc(psp.CREATED_DATE) > trunc(to_date('31/Dec/2015','DD/MM/YYYY')) minus
		(select  distinct ps.SHIPMENT_ID
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp,PURCHASE_RECEIPT_NEW pr
		where (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PR.SHIPMENT_ID=PSP.SHIPMENT_ID and trunc(pr.APPROVED_DATE) > trunc(to_date('31/Dec/2015','DD/MM/YYYY')) and PSP.CONTRACT='UNIT1') ) AA
		where (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PSP.CONTRACT='UNIT1' and  ps.SHIPMENT_ID   =AA.SHIPMENT_ID And Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) like nvl('$Part_no','%') and PS.ORDER_NO like nvl('$Order_No','%') and psp.IMPORT_LC_SHIP_ID like nvl('$COMMERCIAL_INVOICE','%') and Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) like  nvl('$SUPPLIER_NAME','%')
		group by psp.IMPORT_LC_SHIP_ID,psp.VENDOR_NO,PS.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO,psp.SHIPMENT_DATE ,plp.".'"CF$_ACT_DEL_AT_FACT"'." ,psp.BL_DATE,psp.MODE_OF_SHIPMENT_DB,psp.ETA_DATE";
		*/


echo		$query="SELECT distinct CM.SHIPMENT_ID, cm.STATE Status, ".
		' ps.IMPORT_LC_SHIP_ID "Commercial Inv No", ifsapp.Supplier_API.Get_Vendor_name(cm.SUPPLIER_ID) Supplier_Name, PSP.ORDER_NO "PO Number",(Select trunc(DATE_ENTERED) from ifsapp.PURCHASE_ORDER_HIST poh where poh.order_no=  po.order_No and '.
		" poh.HIST_OBJSTATE='Planned') ".
		'"PO Issuing Date", ifsapp.Purchase_Order_Line_API.Get_Part_No(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO )  Part_no, ifsapp.Purchase_Order_Line_Part_API.Get_Description(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO)  "Part Description" , trunc(po.FBUY_UNIT_PRICE,4) Unit_Price, po.CURRENCY_CODE Currency, ps.CURR_RATE Curr_Conv, trunc(NVL(psp.CHARGE_AMOUNT_CURR,0),4) Landed_Cost_BDT, 
 round( ( trunc( NVL(psp.CHARGE_AMOUNT_CURR,0),4)/ps.CURR_RATE) / (psp.PURCH_QTY_TO_RECEIVE  +psp. "CF$_C_QTY_RECEIVED" ) ,2)Landed_Cost_USD_EUR_Per_Unit,
 ifsapp.Purchase_Order_Line_API.Get_Buy_Qty_Due(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO) "Po Quantity",psp.PURCH_QTY_TO_RECEIVE   "Qty In Transit",
 ifsapp.PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas(PSP.ORDER_NO,PSP.LINE_NO,PSP.RELEASE_NO) Purch_UoM,
 ps.BL_NO ,PURCHASE_ORDER_API.GET_WANTED_RECEIPT_DATE(PO.ORDER_NO) "Req Ex Factory Dt" , plp.CF$_PSI_APPROVAL_DATE "PSI APPROVAL DATE", 
 plp."CF$_SUP_DEL_DATE" EX_Factory_Date_Per_PI, ps.COMMERCIAL_INV_DATE "Commercial Inv Date" , ps.COMMERCIAL_INV_DATE  - plp."CF$_SUP_DEL_DATE"  "Delivery Performance" , ps.BL_DATE  "Etd",ps.ETA_DATE  ETA, 
 ps.SHIPMENT_DATE  "Tentative Dlv Dt At Fac",ps."CF$_OUT_ANCHO_DT"  Outer_Anchorage, ps."CF$_BERTHING_DT"  Berthing,ps."CF$_ETA_KALIT_DT"  ETA_Kalitola ,"CF$_ETA_PETR_DT"  ETA_Petrapole ,
 "CF$_ACTUAL_ARRIVAL_DATE" "Actual Arrival Date", "CF$_DOCS_RECV_DATE" "Docs Recv Date", "CF$_DOC_HO_TO_CNF" "Doc Ho To Cnf", "CF$_CUS_CLEAREANCE_DATE" "Cus Cleareance Date",
"CF$_ACT_DEL_AT_FACT"  Act_Del_Date_At_Fact , Purchase_Order_API.Get_Lc_Number(psp.ORDER_NO) "Lc Number",
ifsapp.PURCHASE_ORDER_API.Get_Lc_Est_Date(PSP.ORDER_NO ) Lc_Date,
ps.MODE_OF_SHIPMENT "Mode Of Shipment" , ps.ADD_DETAILS  ,psp."CF$_C_QTY_RECEIVED"  ,ps.NOTE  
from ifsapp.C_MULTI_SITE_SHIPMENT cm left outer join ifsapp.PURINV_SHIPMENTS_CFV ps 
on CM.SHIPMENT_ID=PS.SHIPMENT_ID left outer join
 ifsapp.C_SHIPMENT_LINES_CFV psp on CM.SHIPMENT_ID= PSP.SHIPMENT_ID , ifsapp.PURCHASE_ORDER_LINE_ALL po , ifsapp.PURCH_ADDITIONAL_INFO_cfv pai,
 ifsapp.PURCHASE_ORDER_LINE_PART_cfv plp, ifsapp.C_SHIPMENT_VALID_SITES css'
 ."
where  css.SHIPMENT_ID=CM.SHIPMENT_ID and  UPPER(css.CONTRACT )='UNIT1' and PO.CONTRACT=css.CONTRACT
and PO.ORDER_NO=psp.ORDER_NO and PO.LINE_NO=psp.LINE_NO and PO.RELEASE_NO=psp.RELEASE_NO
and PO.ORDER_NO=PAI.ORDER_NO
and plp.ORDER_NO=PO.ORDER_NO and PLP.LINE_NO=PO.LINE_NO and PLP.RELEASE_NO=PO.RELEASE_NO
$date_range
and cm.SUPPLIER_ID  like nvl('&Supplier_ID','%') and PSP.ORDER_NO like  nvl('$Order_No','%')
and ifsapp.Purchase_Order_Line_API.Get_Part_No(psp.ORDER_NO,psp.LINE_NO,psp.RELEASE_NO ) like   nvl('$Part_no','%')

";

/*and Supplier_API.Get_Vendor_name(cm.SUPPLIER_ID ) like  nvl('$SUPPLIER_NAME','%')


AND Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) like nvl('$Part_no','%') 
		AND PS.ORDER_NO like nvl('$Order_No','%') 
		AND psp.IMPORT_LC_SHIP_ID like nvl('$COMMERCIAL_INVOICE','%') 
		AND Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) like  nvl('$SUPPLIER_NAME','%')
		AND psp.MODE_OF_SHIPMENT_DB like  nvl('$mos_code','%')
		$date_range
		group by psp.IMPORT_LC_SHIP_ID,psp.VENDOR_NO,PS.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO,psp.SHIPMENT_DATE ,plp.".'"CF$_ACT_DEL_AT_FACT"'." ,psp.BL_DATE,psp.MODE_OF_SHIPMENT_DB,psp.ETA_DATE";


*/


		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'INCOMING RM APEX IT REPORT';
		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $qeury;
		$result=odbc_exec($conn_ifs, $qeury);
		$result_row=odbc_exec($conn_ifs, $qeury);

		ob_start();
		(int)$rows = odbc_result_all($result_row);
		ob_clean();
		//echo $rows;
		if($rows > 0){
			while (odbc_fetch_row($result)) {
				$ETD=odbc_result($result, "ETD");
				if($ETD!=""){
					$ETD=date("d-M-Y",strtotime($ETD));
				}
				
				
				$ETA_DATE=odbc_result($result, "ETA_DATE");
				if($ETA_DATE!=""){
					$ETA_DATE=date("d-M-Y",strtotime($ETA_DATE));
				}
				
				$Tentative_Del_Date_at_Fact=odbc_result($result, "Tentative_Del_Date_at_Fact");
				if($Tentative_Del_Date_at_Fact!=""){
					$Tentative_Del_Date_at_Fact=date("d-M-Y",strtotime($Tentative_Del_Date_at_Fact));
				}
				
				$ACT_DEL_AT_FACT=odbc_result($result, "ACT_DEL_AT_FACT");
				if($ACT_DEL_AT_FACT!=""){
					$ACT_DEL_AT_FACT=date("d-M-Y",strtotime($ACT_DEL_AT_FACT));
				}
				
				echo '<tr><td>'.odbc_result($result, "Commercial_invoice").'</td>'
				.'<td>'.odbc_result($result, "Supplier_Name").'</td>' 
				.'<td>'.odbc_result($result, "SUPPLIER_OWNER").'</td>' 
				.'<td>'.odbc_result($result, "ORDER_NO").'</td>'
				.'<td>'.odbc_result($result, "Part_no").'</td>'
				.'<td>'.odbc_result($result, "part_Description").'</td>'
				.'<td>'.odbc_result($result, "Qty_In_Transit").'</td>'
				.'<td>'.odbc_result($result, "Purch_UOM").'</td>';
				echo '<td>'.$ETD.'</td>';
				echo '<td>'.$ETA_DATE.'</td>';
				echo '<td>'.$Tentative_Del_Date_at_Fact.'</td>';
				echo '<td>'.$ACT_DEL_AT_FACT.'</td>';
				echo '<td>'.odbc_result($result, "MOS").'</td>'
				.'</tr>';
			}
		} else {
			echo '<tr><td colspan="12" style="text-align:center; font-weight: bold; color: blue;">Sorry! Searching Data Not Found.</td></tr>';	
		}
		
		?>
		</tbody>
	</table>
	<script>
	$("document").ready(function(){
		/*function Tables(){
			TestTable3();
		}
		LoadDataTablesScripts(Tables);*/
		
		$("#ship_info_table").DataTable({
			dom: 'Bfrtip',
			buttons: [
				'copy', 'csv', 'excel', 'pdf', 'print'
			]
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
</form>
<?php
}




function in_bound_report_info_report(){


$site=$_POST["site"];
?>
<form id="shipment_plan_entry_form_submit" method="POST" action="home_com.php">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
<input type="hidden" name="sql" id="sql" value="shipment_plan_entry_form_save">
<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li style="text-align: center;"><a href="write_excel_conn.php" id="excel" target="_blank" class="pull-left write_excel_conn"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></li>
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>INCOMING RM APEX IT REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
	<div class="widget-title">
		<strong>SITE : <?php echo $site;?></strong>
	</div>
<div class="padded table-responsive" style="overflow-x:auto;">
	<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
		<thead>
			<tr>
				<th>COMMERCIAL INVOICE</th>
				<th>SUPPLIER NAME</th>
				<th>SUPPLIER OWNER</th>
				<th>ORDER NO</th>
				<th>PART NO</th>
				<th>PART DESCRIPTION</th>
				<th>QTY IN TRANSIT</th>
				<th>PURCH UOM</th>
				<th>ETD</th>
				<th>ETA DATE</th>
				<th>TENTATIVE DEL DATE AT FACT</th>
				<th>ACT DEL AT FACT</th>
				<th>MOS</th>
			</tr>
		</thead>
		<tbody>
		<?php
			$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";

	$user_id=$_SESSION["SESS_MEMBER_ID"];
	

	$part=$_POST['part_no'];
	$order= $_POST['order_no'];
	$com_invoice=$_POST['com_invoice'];
	$supplier_code=$_POST['cust_code'];
	
	$eta_date_from=$_POST['eta_date_from'];
	$eta_date_to=$_POST['eta_date_to'];
	$tenta_fact_from=$_POST['tenta_fact_from'];
	$tenta_fact_to=$_POST['tenta_fact_to'];
	$act_fact_from=$_POST['act_fact_from'];
	$act_fact_to=$_POST['act_fact_to'];
	$mos_code_post=$_POST['mos_code'];
	$part_desc=$_POST['part_desc'];
	
	$Part_no="";
	$Order_No="";
	$COMMERCIAL_INVOICE="";
	$SUPPLIER_NAME="";
	$date_range="";
	$mos_code="";
	

	if($part != ""){
		$Part_no = "".$part."%";
	}
	
	/*if($part_desc != ""){
		$Part_no = "%".$part_desc."%";
	}*/
	
	if($order != ""){
		$Order_No = "".$order."";
	}
	
	if($com_invoice != ""){
		$COMMERCIAL_INVOICE = "".$com_invoice."";
	}
	
	if($supplier_code != ""){
		$SUPPLIER_NAME = "".$supplier_code."";
	}
	if($mos_code_post != ""){
		$mos_code = "".$mos_code_post."";
	}
	if(($eta_date_from != "") && ($eta_date_to!= "")){
		$date_range .= " AND trunc(psp.ETA_DATE) BETWEEN TO_DATE('$eta_date_from', 'YYYY-MM-DD') AND TO_DATE('$eta_date_to', 'YYYY-MM-DD') ";
	}
	if(($tenta_fact_from != "") && ($tenta_fact_to!= "")){
		$date_range .= " AND trunc(psp.SHIPMENT_DATE) BETWEEN TO_DATE('$tenta_fact_from', 'YYYY-MM-DD') AND TO_DATE('$tenta_fact_to', 'YYYY-MM-DD') ";
	}
	if(($act_fact_from != "") && ($act_fact_to!= "")){
		$date_range .= " AND trunc(plp.".'"CF$_ACT_DEL_AT_FACT"'.") BETWEEN TO_DATE('$act_fact_from', 'YYYY-MM-DD') AND TO_DATE('$act_fact_to', 'YYYY-MM-DD') ";
	}

	/*
		$qeury="select psp.IMPORT_LC_SHIP_ID  Commercial_invoice, Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) Supplier_Name , PS.ORDER_NO, Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO, ps.LINE_NO,ps.RELEASE_NO) Part_no, Purchase_Order_Line_Part_API.Get_Description(ps.ORDER_NO, ps.LINE_NO,ps.RELEASE_NO) part_Description, sum(ps.PURCH_QTY_TO_REC ) Qty_In_Transit, PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas(ps.ORDER_NO,ps.LINE_NO, ps.RELEASE_NO) Purch_UOM,psp.BL_DATE ETD, psp.ETA_DATE, psp.SHIPMENT_DATE Tentative_Del_Date_at_Fact, plp.".'"CF$_ACT_DEL_AT_FACT"'." ACT_DEL_AT_FACT, psp.MODE_OF_SHIPMENT_DB MOS ,  SUPPLIER_INFO_API.Get_Suppliers_Own_Id (psp.VENDOR_NO) SUPPLIER_OWNER
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp,
		(select ps.SHIPMENT_ID
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp
		WHERE (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PSP.CONTRACT='$site' and trunc(psp.CREATED_DATE) > trunc(to_date('31/Dec/2017','DD/MM/YYYY')) minus
		(select  distinct ps.SHIPMENT_ID
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp,PURCHASE_RECEIPT_NEW pr
		WHERE (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PR.C_SHIPMENT_ID=PSP.SHIPMENT_ID and trunc(pr.APPROVED_DATE) > trunc(to_date('31/Dec/2017','DD/MM/YYYY')) and PSP.CONTRACT='$site') ) AA
		WHERE (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') 
		AND ps.SHIPMENT_ID=PSP.SHIPMENT_ID 
		AND PLP.SHIPMENT_ID =PSP.SHIPMENT_ID 
		AND PSP.CONTRACT='$site' 
		AND  ps.SHIPMENT_ID =AA.SHIPMENT_ID 
		AND Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) like nvl('$Part_no','%') 
		AND PS.ORDER_NO like nvl('$Order_No','%') 
		AND psp.IMPORT_LC_SHIP_ID like nvl('$COMMERCIAL_INVOICE','%') 
		AND Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) like  nvl('$SUPPLIER_NAME','%')
		AND psp.MODE_OF_SHIPMENT_DB like  nvl('$mos_code','%')
		$date_range
		group by psp.IMPORT_LC_SHIP_ID,psp.VENDOR_NO,PS.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO,psp.SHIPMENT_DATE ,plp.".'"CF$_ACT_DEL_AT_FACT"'." ,psp.BL_DATE,psp.MODE_OF_SHIPMENT_DB,psp.ETA_DATE";*/
		/* 
		$excel_qeury="select psp.IMPORT_LC_SHIP_ID  Commercial_invoice, Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) Supplier_Name ,PS.ORDER_NO, Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) Part_no, Purchase_Order_Line_Part_API.Get_Description(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) part_Description,  sum(ps.PURCH_QTY_TO_REC ) Qty_In_Transit, PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) Purch_UOM,psp.BL_DATE ETD,psp.ETA_DATE , psp.SHIPMENT_DATE  Tentative_Del_Date_at_Fact, plp.".'"CF$_ACT_DEL_AT_FACT"'." ACT_DEL_AT_FACT,psp.MODE_OF_SHIPMENT_DB  MOS 
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp,
		(select ps.SHIPMENT_ID
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp
		where (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PSP.CONTRACT='UNIT1' and trunc(psp.CREATED_DATE) > trunc(to_date('31/Dec/2015','DD/MM/YYYY')) minus
		(select  distinct ps.SHIPMENT_ID
		from PURINV_SHIPMENTS psp,PURINV_SHIP_POLINE ps,PURINV_SHIPMENTS_CFV plp,PURCHASE_RECEIPT_NEW pr
		where (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PR.SHIPMENT_ID=PSP.SHIPMENT_ID and trunc(pr.APPROVED_DATE) > trunc(to_date('31/Dec/2015','DD/MM/YYYY')) and PSP.CONTRACT='UNIT1') ) AA
		where (psp.STATE = 'Authorized' or psp.STATE = 'Confirmed' or psp.STATE = 'Planned') and ps.SHIPMENT_ID=PSP.SHIPMENT_ID and PLP.SHIPMENT_ID =PSP.SHIPMENT_ID and PSP.CONTRACT='UNIT1' and  ps.SHIPMENT_ID   =AA.SHIPMENT_ID And Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) like nvl('$Part_no','%') and PS.ORDER_NO like nvl('$Order_No','%') and psp.IMPORT_LC_SHIP_ID like nvl('$COMMERCIAL_INVOICE','%') and Supplier_API.Get_Vendor_Name(psp.VENDOR_NO ) like  nvl('$SUPPLIER_NAME','%')
		group by psp.IMPORT_LC_SHIP_ID,psp.VENDOR_NO,PS.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO,psp.SHIPMENT_DATE ,plp.".'"CF$_ACT_DEL_AT_FACT"'." ,psp.BL_DATE,psp.MODE_OF_SHIPMENT_DB,psp.ETA_DATE";
		*/


$qeury='SELECT  psp.IMPORT_LC_SHIP_ID  "Commercial Inv No", ifsapp.Supplier_API.Get_Vendor_Name(MS.SUPPLIER_ID ) Supplier_Name ,PS.ORDER_NO "PO Number",
ifsapp.Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) Part_no, ifsapp.Purchase_Order_Line_Part_API.Get_Description(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) part_Description,
sum(PS.PURCH_QTY_TO_RECEIVE  ) Qty_In_Transit, ifsapp.PURCHASE_ORDER_LINE_API.Get_Buy_Unit_Meas(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) Purch_UOM,psp.BL_DATE ETD,psp.ETA_DATE Eta ,
plp."CF$_OUT_ANCHO_DT"  Outer_Anchorage, plp."CF$_BERTHING_DT"  Berthing,plp."CF$_ETA_KALIT_DT"  ETA_Kalitola ,plp."CF$_ETA_PETR_DT"  ETA_Petrapole,
psp.SHIPMENT_DATE  "Tentative Dlv Dt At Fac", plp."CF$_ACT_DEL_AT_FACT"  ACT_DEL_AT_FACT,psp.MODE_OF_SHIPMENT_DB  "Mode Of Shipment" ,psp.ADD_DETAILS Additional_Details,ifsapp.SUPPLIER_INFO_API.Get_Suppliers_Own_Id (psp.VENDOR_NO) SUPPLIER_OWNER
from 
    ifsapp.C_SHIPMENT_VALID_SITES svs,
ifsapp.C_MULTI_SITE_SHIPMENT ms left outer join ifsapp.PURINV_SHIPMENTS psp on
MS.SHIPMENT_ID=PSP.SHIPMENT_ID left outer join 
ifsapp.C_SHIPMENT_LINES ps on MS.SHIPMENT_ID=PS.SHIPMENT_ID left outer join ifsapp.PURINV_SHIPMENTS_CFV plp on MS.SHIPMENT_ID=PLP.SHIPMENT_ID
where  '.
" 
SVS.SHIPMENT_ID= MS.SHIPMENT_ID AND
svs.CONTRACT='$site' AND
MS.STATE in ('Authorized','Calculated','Planned')
And ifsapp.Purchase_Order_Line_API.Get_Part_No(ps.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO) like nvl('$Part_no','%') and PS.ORDER_NO like nvl('$Order_No','%') 
 and psp.IMPORT_LC_SHIP_ID like nvl('$COMMERCIAL_INVOICE','%') and ifsapp.Supplier_API.Get_Vendor_Name(MS.SUPPLIER_ID ) like  nvl('$SUPPLIER_NAME','%')
 AND psp.MODE_OF_SHIPMENT_DB like  nvl('$mos_code','%')
		$date_range
		"
 .'group by psp.IMPORT_LC_SHIP_ID,MS.SUPPLIER_ID,PS.ORDER_NO,ps.LINE_NO,ps.RELEASE_NO,psp.SHIPMENT_DATE,plp."CF$_ACT_DEL_AT_FACT" 
,psp.BL_DATE,psp.MODE_OF_SHIPMENT_DB,psp.ETA_DATE,psp.ADD_DETAILS ,ifsapp.SUPPLIER_INFO_API.Get_Suppliers_Own_Id (psp.VENDOR_NO),
plp."CF$_OUT_ANCHO_DT"  , plp."CF$_BERTHING_DT"  ,plp."CF$_ETA_KALIT_DT"   ,plp."CF$_ETA_PETR_DT", svs.CONTRACT';



		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'INCOMING RM APEX IT REPORT';
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'CONNECTION']="conn_ifs";
		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $qeury;
		$result=odbc_exec($conn_ifs, $qeury);
		$result_row=odbc_exec($conn_ifs, $qeury);

		ob_start();
		(int)$rows = odbc_result_all($result_row);
		ob_clean();
		//echo $rows;
		if($rows > 0){
			while (odbc_fetch_row($result)) {
				$ETD=odbc_result($result, "ETD");
				if($ETD!=""){
					$ETD=date("d-M-Y",strtotime($ETD));
				}
				
				
				$ETA_DATE=odbc_result($result, "ETA");
				if($ETA_DATE!=""){
					$ETA_DATE=date("d-M-Y",strtotime($ETA_DATE));
				}
				
				$Tentative_Del_Date_at_Fact=odbc_result($result, "Tentative Dlv Dt At Fac");
				if($Tentative_Del_Date_at_Fact!=""){
					$Tentative_Del_Date_at_Fact=date("d-M-Y",strtotime($Tentative_Del_Date_at_Fact));
				}
				
				$ACT_DEL_AT_FACT=odbc_result($result, "ACT_DEL_AT_FACT");
				if($ACT_DEL_AT_FACT!=""){
					$ACT_DEL_AT_FACT=date("d-M-Y",strtotime($ACT_DEL_AT_FACT));
				}
				
				/*echo '<tr><td>'.odbc_result($result, "Commercial_invoice").'</td>'
				.'<td>'.odbc_result($result, "Supplier_Name").'</td>' 
				.'<td>'.odbc_result($result, "SUPPLIER_OWNER").'</td>' 
				.'<td>'.odbc_result($result, "ORDER_NO").'</td>'
				.'<td>'.odbc_result($result, "Part_no").'</td>'
				.'<td>'.odbc_result($result, "part_Description").'</td>'
				.'<td>'.odbc_result($result, "Qty_In_Transit").'</td>'
				.'<td>'.odbc_result($result, "Purch_UOM").'</td>';
				echo '<td>'.$ETD.'</td>';
				echo '<td>'.$ETA_DATE.'</td>';
				echo '<td>'.$Tentative_Del_Date_at_Fact.'</td>';
				echo '<td>'.$ACT_DEL_AT_FACT.'</td>';
				echo '<td>'.odbc_result($result, "MOS").'</td>'
				.'</tr>';*/


echo '<tr><td>'.odbc_result($result, "Commercial Inv No").'</td>'
				.'<td>'.odbc_result($result, "Supplier_Name").'</td>' 
				.'<td>'.odbc_result($result, "SUPPLIER_OWNER").'</td>' 
				.'<td>'.odbc_result($result, "PO Number").'</td>'
				.'<td>'.odbc_result($result, "Part_no").'</td>'
				.'<td>'.odbc_result($result, "part_Description").'</td>'
				.'<td>'.odbc_result($result, "Qty_In_Transit").'</td>'
				.'<td>'.odbc_result($result, "Purch_UOM").'</td>';
				echo '<td>'.$ETD.'</td>';
				echo '<td>'.$ETA_DATE.'</td>';
				echo '<td>'.$Tentative_Del_Date_at_Fact.'</td>';
				echo '<td>'.$ACT_DEL_AT_FACT.'</td>';
				echo '<td>'.odbc_result($result, "Mode Of Shipment").'</td>'
				.'</tr>';


			}
		} else {
			echo '<tr><td colspan="12" style="text-align:center; font-weight: bold; color: blue;">Sorry! Searching Data Not Found.</td></tr>';	
		}
		
		?>
		</tbody>
	</table>
	<script>
	$("document").ready(function(){
		/*function Tables(){
			TestTable3();
		}
		LoadDataTablesScripts(Tables);*/
		
		$("#ship_info_table").DataTable({
			dom: 'Bfrtip',
			buttons: [
				'copy', 'csv', 'excel', 'pdf', 'print'
			]
		});

	//var href = $('.write_excel_conn').attr('href');
    //  window.location.href = href;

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
</form>
<?php


}

function in_bound_report_search_form(){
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
				<h4>INCOMING RM APEX IT SERACH</h4>
				<div id="in_bound_report_search_form" style="display: none">
					<form id="in_bound_report_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="in_bound_report_search_form_submit">
						<table width="100%">
							<tr>
								<th>SITE</th>
								<td>
									<select name="site" class="form-control">
										<option>UNIT1</option>
										<option>ATL2</option>
										<option>CDUNT</option>
									</select>
								</td>
							</tr>
							<tr>
								<th>PART NO : </th>
								<td>
									
									<input type="text" id="part_no" name="part_no" required="required" class="form-control"/>
								</td>
							</tr>
							<tr>
								<th>PART DESCRIPTION : </th>
								<td>
									<input type="text" id="part_desc" name="part_desc" class="form-control">
									
								</td>
							</tr>
							<tr>
								<th>ORDER NO : </th>
								<td><input type="text" id="order_no" name="order_no" class="form-control"></td>
							</tr>
							<tr>
								<th>COMMERCIAL INVOICE : </th>
								<td><input type="text" id="com_invoice" name="com_invoice" class="form-control"></td>
							</tr>
							<tr>
								<th>SUPPLIER NAME : </th>
								<td>
									<!--<select id="cust_code" name="cust_code" class="form-control input-medium">
										<?php 

										//$r2=odbc_exec($conn_db, "select * from tbl_customer c inner join tbl_customer_access ca on c.cust_code=ca.cust_code and ca.user_id='$user_id'");
										//while (odbc_fetch_row($r2)) {
										//echo '<option value="'.odbc_result($r2, "cust_code").'">'.odbc_result($r2, "cust_name").'</option>';
										//}
										?>
									</select>-->
									<input type="text" id="cust_code" name="cust_code" required="required" class="form-control"/>
								</td>
							</tr>
							<tr >
								<th>ETA DATE : </th>
								<td>
									FROM <input type="text" name="eta_date_from" class="form-control input-small datepicker">
									TO <input type="text" name="eta_date_to" class="form-control input-small datepicker">
								</td>
							</tr>
							<tr>
								<th>TENTATIVE DEL DATE AT FACT : </th>
								<td>
									FROM <input type="text" name="tenta_fact_from" class="form-control input-small datepicker">
									TO <input type="text" name="tenta_fact_to" class="form-control input-small datepicker">
								</td>
							</tr>
							<tr >
								<th>ACT DEL AT FACT : </th>
								<td>
									FROM <input type="text" name="act_fact_from" class="form-control input-small datepicker">
									TO <input type="text" name="act_fact_to" class="form-control input-small datepicker">
								</td>
							</tr>
							<tr>
								<th>MOS : </th>
								<td>
									<select id="mos_code" name="mos_code" class="form-control">
										<option value="">ALL</option>
										<option value="AIR">AIR</option>
										<option value="SEA">SEA</option>
										<option value="ROAD">ROAD</option>
									</select>
								</td>
							</tr>
							
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<script type="text/javascript">
		$("document").ready(function(){
			$("#in_bound_report_search_form").dialog({
				height: "auto",
				width: "600px",
				modal: true,
				title: "Report Search With",
				buttons:
				{
					"Submit": function () {
						$("#in_bound_report_search_form_submit").submit();
					},
					"Close": function(){
						$(this).dialog("close");
					}
				}
			});
	

		$('body').on('keypress', '#part_no', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var returnfield = "PART_NO,DESCRIPTION";
				var field_id = $(this).attr('id');
				var dataSource = '<?php echo base64_encode("material_list"); ?>';
				var condition = "  UPPER(PART_NO) like UPPER('" + v2 + "%')";
				search_helper_ifs(dataSource, condition, returnfield, field_id);
				$('#search_val').show();
				return false;
			}
		});


		$('body').on('keypress', '#part_desc', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var returnfield = "DESCRIPTION,PART_NO";
				var field_id =$(this).attr('id');
				var dataSource = '<?php echo base64_encode("material_list"); ?>';
				var condition = "  UPPER(DESCRIPTION) like UPPER('%" + v2 + "%')";
				search_helper_ifs(dataSource, condition, returnfield, field_id);
				$('#search_val').show();
				return false;
			}
		});

		 $('body').on('blur', '#part_desc', function (event) {
                var materiald_id = "part_no";
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                
            });

		 $('body').on('blur', '#part_no', function (event) {
                var materiald_id = "part_desc";
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materiald_id);
                
            });


		$('body').on('keypress', '#cust_code', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var returnfield = "SI.NAME, SI.SUPPLIER_ID";
				var field_id = $(this).attr('id');
				var dataSource = '<?php echo base64_encode("ifsapp.SUPPLIER_INFO SI, ifsapp.IDENTITY_INVOICE_INFO II"); ?>';
				var condition = " UPPER(SI.NAME) LIKE (UPPER('%" + v2 + "%')) AND SI.SUPPLIER_ID = II.SUPPLIER_ID AND II.GROUP_ID = 'U1IRM' ORDER BY SI.NAME";
				//var condition = " SI.SUPPLIER_ID = II.SUPPLIER_ID AND II.GROUP_ID = 'U1IRM'";
				search_helper_ifs(dataSource, condition, returnfield, field_id);
				//alert(condition);
				$('#search_val').show();
				return false;
			}


		});

		function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

                $(function () {
                    $.ajax({
                        url: 'ajax_search_ifs.php',
                        type: "POST",
                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                        beforeSend: function () {

                            var rtnval = "Searching....";
                            $('#' + fid).val("");
                            $('#' + fid).val(rtnval);
                        },
                        success: function (result) {
                            $('#' + fid).val("");
                            $('#' + fid).val(result);
                        }

                    });
                });

            }

	});
	</script>
	<?php
}




////



function in_bound_po_visibility_report_search_form(){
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
				<h4>PO VISIBILITY SERACH</h4>
				<div id="in_bound_report_search_form" style="display: none">
					<form id="in_bound_po_visibility_report_search_form_submit" method="POST" action="home_com.php">
						<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<input type="hidden" name="sql" id="sql" value="in_bound_po_visibility_report_search_form_submit">
						<table width="100%">
							<!-- <tr>
								<th>SITE</th>
								<td>
									<select name="site" class="form-control">
										<option>UNIT1</option>
										<option>ATL2</option>
									</select>
								</td>
							</tr> -->
							<tr>
								<th>PART NO : </th>
								<td>
									<input type="text" id="part_no" name="part_no" class="form-control"/>
								</td>
							</tr>
							<tr>
								<th>PART DESCRIPTION : </th>
								<td>
									<input type="text" id="part_desc" name="part_desc" class="form-control">
								</td>
							</tr>
							<tr>
								<th>PO NO : </th>
								<td><input type="text" id="po_no" name="po_no" class="form-control"></td>
							</tr>
							
							<tr>
								<th>SUPPLIER NAME : </th>
								<td>
									
									<input type="text" id="cust_code" name="cust_code"  class="form-control"/>
								</td>
							</tr> 
							<tr>
								<th>* PO DATE : </th>
								<td>
									FROM <input type="text" name="po_date_from" id="po_date_from" class="form-control input-small datepicker" required="required"  placeholder="Required">
									TO <input type="text" name="po_date_to" id="po_date_to" class="form-control input-small datepicker" required="required" placeholder="Required">
								</td>
							</tr>
							
							
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<script type="text/javascript">
		$("document").ready(function(){
			$("#in_bound_report_search_form").dialog({
				height: "auto",
				width: "500px",
				modal: true,
				title: "Report Search With",
				buttons:
				{
					"Submit": function () {
						var f_date=$("#po_date_from").val();
						var t_date=$("#po_date_to").val();

						$("#in_bound_po_visibility_report_search_form_submit").submit();

						if(f_date=="" || t_date==""){
						//	alert("Date Required");
						}else{
							
						}
						
					},
					"Close": function(){
						$(this).dialog("close");
					}
				}
			});
		

		$('body').on('keypress', '#part_no', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var returnfield = "PART_NO,DESCRIPTION";
				var field_id = $(this).attr('id');
				var dataSource = '<?php echo base64_encode("material_list"); ?>';
				var condition = "  UPPER(PART_NO) like UPPER('" + v2 + "%')";
				search_helper_ifs(dataSource, condition, returnfield, field_id);
				$('#search_val').show();
				return false;
			}
		});


		$('body').on('keypress', '#part_desc', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var returnfield = "DESCRIPTION,PART_NO";
				var field_id =$(this).attr('id');
				var dataSource = '<?php echo base64_encode("material_list"); ?>';
				var condition = "  UPPER(DESCRIPTION) like UPPER('%" + v2 + "%')";
				search_helper_ifs(dataSource, condition, returnfield, field_id);
				$('#search_val').show();
				return false;
			}
		});

		 $('body').on('blur', '#part_desc', function (event) {
                var materiald_id = "part_no";
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                
            });

		 $('body').on('blur', '#part_no', function (event) {
                var materiald_id = "part_desc";
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materiald_id);
                
            });


		$('body').on('keypress', '#cust_code', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var returnfield = "SI.NAME, SI.SUPPLIER_ID";
				var field_id = $(this).attr('id');
				var dataSource = '<?php echo base64_encode("ifsapp.SUPPLIER_INFO SI, ifsapp.IDENTITY_INVOICE_INFO II"); ?>';
				var condition = " UPPER(SI.NAME) LIKE (UPPER('%" + v2 + "%')) AND SI.SUPPLIER_ID = II.SUPPLIER_ID AND II.GROUP_ID = 'U1IRM' ORDER BY SI.NAME";
				//var condition = " SI.SUPPLIER_ID = II.SUPPLIER_ID AND II.GROUP_ID = 'U1IRM'";
				search_helper_ifs(dataSource, condition, returnfield, field_id);
				//alert(condition);
				$('#search_val').show();
				return false;
			}


		});

		function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {

                $(function () {
                    $.ajax({
                        url: 'ajax_search_ifs.php',
                        type: "POST",
                        data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                        beforeSend: function () {

                            var rtnval = "Searching....";
                            $('#' + fid).val("");
                            $('#' + fid).val(rtnval);
                        },
                        success: function (result) {
                            $('#' + fid).val("");
                            $('#' + fid).val(result);
                        }

                    });
                });

            }

	});
	</script>
	<?php
}


function in_bound_po_visibility_report_search_form_submit(){
?>
<script type="text/javascript">
	document.title = "po_visibility_report";
</script>

<div class="sidebar">
<ul>
<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<!--<li style="text-align: center;"><a href="write_shipment_planning_excel.php" id="excel" target="_blank" class="pull-left"><img alt="" src="images/excel.png" title="Export ot Excel" ></a></li>-->
<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
<div id="load" class="table-responsive"></div>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<h4>PO VISIBILITY REPORT</h4>
<div id="shipment_plan_entry_form">
<div class="row-fluid">
<div class="col-md-12">
<div class="widget">
<div class="padded table-responsive" style="overflow-x:auto;">
	<table class="table table-condensed table-bordered table-datatable" id="datatable-3">
		<thead>
			<tr>

				<th>PART NO</th>
				<th>PART DESCRIPTION</th>
				<th>ORDER NO</th>
				<th>PO DATE</th>
				<th>PI NUMBER</th>
				<th>EX FACTORY DATE PER PI</th>
				<th>REV DELIVERY DATE</th>
				<th>PO QUANTITY</th>
				<th>BALANCE QTY</th>
				<th>PURCHUOM</th>
				<th>PRIMARY SHIP MODE</th>
				<th>REV SHP MODE</th>
				<th>IN FAC DT FOR BALNS QTY</th>
				<th>SUPPLIER NAME</th>
				<th>IN TRANSIT QNTY</th>
				<th>INVOICE NO</th>
				<th>ETD</th>
				<th>MOS OF IN TRANSIT</th>
				<th>ETA PORT</th>
				<th>TENTATIVE FACT DLV DATE</th>
				<th>ACT DEL DATE AT FACT</th>
				<th>REMARKS</th>
				<th>LC NUMBER</th>
				<th>LC DATE</th>
			</tr>
		</thead>
		<tbody>

	<?PHP

		$comm= new Commercial();
	//mojjammal @ 02-10-2017
	include "admin/connection.php";

	$user_id=$_SESSION["SESS_MEMBER_ID"];
	

	$part=$_POST['part_no'];
	$po_no= $_POST['po_no'];
	
	$supplier_code=$_POST['cust_code'];
	
	$po_date_from=$_POST['po_date_from'];
	$po_date_to=$_POST['po_date_to'];

	$condition="";
	if($po_date_from!="" && $po_date_to!=""){
		$condition= " and trunc(PO_DATE) between to_date('$po_date_from','YYYY-MM-DD') and to_date('$po_date_to','YYYY-MM-DD') ";
	}

	if($supplier_code!=""){
		$condition.= " and SUPPLIER_NAME like  nvl('$supplier_code','%') ";
	}
	if($part!=""){
		$condition.=" and PART_NO like  ('$part%') ";
	}
	if($po_no!=""){
		$condition.=" and  ORDER_NO like  nvl('$po_no','%') ";
	}

$cond="";

	if($condition!=""){

	$condition=ltrim($condition," and");

		$cond=" WHERE ".$condition;
	}

	
	
		$qeury="SELECT 
				 SUPPLIER_NAME,   ORDER_NO,   PART_NO,
				   PART_DESCRIPTION,   PO_DATE,   EX_FACTORY_DATE_PER_PI,
				   REV_DELIVERY_DATE,   PURCH_UOM,   PO_QUANTITY,   BALANCE_QTY,
				   REV_SHP_MODE,   PRIMARY_SHIP_MODE,   IN_FAC_DT_FOR_BALNS_QTY,
				   INVOICE_NO,   IN_TRANSIT_QNTY,   ETD,   ETA_PORT,
				   TENTATIVE_FACT_DLV_DATE,   ACT_DEL_DATE_AT_FACT,   MOS_OF_IN_TRANSIT,
				 PI_Number ,          LC_NUMBER ,            LC_Date,            Remarks,
				   USERID from ifsapp.C_APEX_PO_VISIBILITY ".$cond;
		

		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'PO VISIBILITY REPORT';
		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $qeury;
		$result=odbc_exec($conn_ifs, $qeury);
		$result_row=odbc_exec($conn_ifs, $qeury);

		ob_start();
		(int)$rows = odbc_result_all($result_row);
		ob_clean();
		//echo $rows;
		if($rows > 0){
			while (odbc_fetch_row($result)) {
				$PO_DATE=odbc_result($result, "PO_DATE");
				if($PO_DATE!=""){
					$PO_DATE=date("d-M-Y",strtotime($PO_DATE));
				}
				$EX_FACTORY_DATE_PER_PI=odbc_result($result, "EX_FACTORY_DATE_PER_PI");
				if($EX_FACTORY_DATE_PER_PI!=""){
					$EX_FACTORY_DATE_PER_PI=date("d-M-Y",strtotime($EX_FACTORY_DATE_PER_PI));
				}
				$REV_DELIVERY_DATE=odbc_result($result, "REV_DELIVERY_DATE");
				if($REV_DELIVERY_DATE!=""){
					$REV_DELIVERY_DATE=date("d-M-Y",strtotime($REV_DELIVERY_DATE));
				}
				$TENTATIVE_FACT_DLV_DATE=odbc_result($result, "TENTATIVE_FACT_DLV_DATE");
				if($TENTATIVE_FACT_DLV_DATE!=""){
					$TENTATIVE_FACT_DLV_DATE=date("d-M-Y",strtotime($TENTATIVE_FACT_DLV_DATE));
				}
				
				$ACT_DEL_DATE_AT_FACT=odbc_result($result, "ACT_DEL_DATE_AT_FACT");
				if($ACT_DEL_DATE_AT_FACT!=""){
					$ACT_DEL_DATE_AT_FACT=date("d-M-Y",strtotime($ACT_DEL_DATE_AT_FACT));
				}
				$LC_Date=odbc_result($result, "LC_Date");
				if($LC_Date!=""){
					$LC_Date=date("d-M-Y",strtotime($LC_Date));
				}
				


			echo '<tr>'
				.'<td>'.odbc_result($result, "PART_NO").'</td>'
				.'<td>'.odbc_result($result, "PART_DESCRIPTION").'</td>'
				.'<td>'.odbc_result($result, "ORDER_NO").'</td>'
				.'<td>'.$PO_DATE.'</td>'
				.'<td>'.odbc_result($result, "PI_Number").'</td>'
				.'<td>'.$EX_FACTORY_DATE_PER_PI.'</td>'
				.'<td>'.$REV_DELIVERY_DATE.'</td>'
				.'<td>'.odbc_result($result, "PO_QUANTITY").'</td>'
				.'<td>'.odbc_result($result, "BALANCE_QTY").'</td>'
				.'<td>'.odbc_result($result, "PURCH_UOM").'</td>'
				.'<td>'.odbc_result($result, "PRIMARY_SHIP_MODE").'</td>'
				.'<td>'.odbc_result($result, "REV_SHP_MODE").'</td>'
				.'<td>'.odbc_result($result, "IN_FAC_DT_FOR_BALNS_QTY").'</td>'
				.'<td>'.odbc_result($result, "SUPPLIER_NAME").'</td>'
				.'<td>'.odbc_result($result, "IN_TRANSIT_QNTY").'</td>'
				.'<td>'.odbc_result($result, "INVOICE_NO").'</td>'
				.'<td>'.odbc_result($result, "ETD").'</td>'
				.'<td>'.odbc_result($result, "MOS_OF_IN_TRANSIT").'</td>'
				.'<td>'.odbc_result($result, "ETA_PORT").'</td>'
				.'<td>'.$TENTATIVE_FACT_DLV_DATE.'</td>'
				.'<td>'.$ACT_DEL_DATE_AT_FACT.'</td>'
				.'<td>'.odbc_result($result, "Remarks").'</td>'
				.'<td>'.odbc_result($result, "LC_NUMBER").'</td>'
				.'<td>'.$LC_Date.'</td>'
				.'</tr>';
			}
		} else {
			echo '<tr><td colspan="27" style="text-align:center; font-weight: bold; color: blue;">Sorry! Searching Data Not Found.</td></tr>';	
		}
		
		?>
		</tbody>
	</table>
	<script>
	$("document").ready(function(){
		/*function Tables(){
			TestTable3();
		}
		LoadDataTablesScripts(Tables);*/
		
		$("#ship_info_table").DataTable({
			dom: 'Bfrtip',
			buttons: [
				'copy', 'csv', 'excel', 'pdf', 'print'
			]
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
</form>
<?php
}



?>