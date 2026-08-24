

<?php

if(isset($_POST["token_key"]) && $_POST["token_key"]=="tracker_upload"){

$file = $_FILES ['upload_file'];
echo shipment_tracker_upload($file);

exit;
}
///SHIPMENT TRACKER
// Request By: Nasurllah vai
// Date: 06/08/2018

function shipment_tracker_report_search() {
	include ('admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	?>
<form method="POST" action="home.php" name="order_summary" id="ib_planning_recommendation_form">
	<input type="hidden" name="sql" value="shipment_tracker_report_search_submit">

	<div class="sidebar">

		<ul>

			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>
	<div class="main-area">
		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;" class="navbar">
					<h4>DAILY SHIPMENT TRACKER</h4>
				</div>
			</div>



			<div class="container-fluid">
				<div class="row-fluid">

					<div class="col-md-7 col-md-offset-2">
						<div class="widget">
							<div class="widget-title">
								<h4>SELECT SEARCH CRITERIA</h4>

							</div>

							<div class="padded">
								<table class="report">
									<tr>
										<td>Season</td>
										<td><SELECT name="season">
												<option></option>
								<?php
								require ("admin/connection.php");
								$SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year desc";
								
								$rs = odbc_exec ( $conn_db, $SQL );
								
								while ( odbc_fetch_row ( $rs ) ) {
									$season = odbc_result ( $rs, 'ord_season' ) . odbc_result ( $rs, 'ord_season_year' );
									echo '<option value="' . $season . '">' . $season . '</option>';
								}
								?>
								</SELECT></td>


										<td>Based On </td>
										<td><select name="based_on" required="required">
												<option value="cd_date" selected>CD Date</option>
												<!--<option value="pd_date">PD Date</option>
												<option value="cust_po_date">PO Date</option>-->
										</select></td>


									</tr>
									<tr>
										<td></td>
										<td></td>
								
								<td>Date From </td>
										<td><input type="text" name="date_from" class="datepicker"
											required="required" id="date_from" placeholder="yyyy-mm-dd" /></td>


									</tr>

									<tr>
										
										<td>
										</td>
										<td>
										</td>
										<td>Date To</td>
										<td><input type="text" name="date_to" class="datepicker"
											required="required" id="date_to" placeholder="yyyy-mm-dd" /></td>

									</tr>

								</table>
							</div>
							<div class="panel-footer">
								<button type="submit">Submit</button>
							</div>
						</div>
					</div>

				</div>

</form>

<?php
}


function shipment_tracker_report_search_submit() {
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$user_area=$_SESSION["SESS_AREA"];
	?>
<div class="sidebar">

	<ul>

		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>

</div>
<div class="main-area">
	<div class="table-content">

		<div class="headerbar">
			<div style="padding: 1px;" class="navbar">
				<h4>DAILY SHIPMENT TRACKER</h4>
			</div>
		</div>



		<div class="container-fluid">
	<?php
	include ('admin/connection.php');
	
	$based_on = $_POST ["based_on"];
	$from = $_POST ["date_from"];
	$to = $_POST ["date_to"];
	$season = $_POST ["season"];
	
	$condition = '';
	
	$title = '';
	
	if ($season != '') {
		$ord_season = substr ( $season, 0, 2 );
		$ord_season_year = substr ( $season, - 2 );
		
		$condition .= " AND vos.ord_season = '$ord_season' AND vos.ord_season_year='$ord_season_year' ";
		$title .= ' <span class="label"> Season :</span>' . $season;
	} else {
		
		$title .= ' <span class="label"> SEASON :</span> ';
	}
	
	if ($from != "" || $to != "") {
		$condition .= "AND vos.$based_on BETWEEN '$from' AND '$to'";
	}
	
	if($user_area=='IM'){
		$condition .=" AND vos.cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='$user_id')";
	}

	$str_qry="SELECT shop_order_no from tbl_order vos where isnull(vos.shop_order_no,'')<>'' AND  vos.order_status=1 $condition";

	$r=odbc_exec($conn_db, $str_qry);
	$i=0;
	$j=0;
	$SHOPS_CONDITION="";
	${'shop_order_no'.$j}='';
	while (odbc_fetch_row($r)) {
		$s_o_n=odbc_result($r,'shop_order_no');
			
			${'shop_order_no'.$j}.="','".$s_o_n;
			
			if(($i%100)==0){
				$j++;
				${'shop_order_no'.$j}='';
			}
			$i++;
	}
	
	$k=0;

	odbc_exec($conn_db, "DELETE FROM tbl_tmp_shop_order_info where user_id='$user_id'");

	while($k<=$j){			
		$shop_order_no=	substr(${'shop_order_no'.$k},3);
		$k++;


	$Query="SELECT S.ORDER_NO SHOP_ORDER_NO,
			S.PART_NO Article, ifsapp.Inventory_Part_API.Get_Description(s.Contract,s.Part_No) Article_Desc,
			 NVL(COU.INVOICED_QTY, 0) INVOICED_QTY,
			to_char(COH.PRINT_DATE,'yyyy-mm-dd') INVOICE_DATE,
			sh.SHIPMENT_ID,SH.APEX_INV_NO,
			to_char(sh.BL_AWB_DATE,'yyyy-mm-dd') BL_AWB_DATE , COH.INVOICE_NO,
			to_char(sh.EX_FACTORY_DATE,'yyyy-mm-dd') EX_FACTORY_DATE,
			 SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
			Upper_cutting,
			  SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
			Upper_Sewing,
			 SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
			Socks_Sewing,
			  SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
			Lasting
			  FROM   ifsapp.SHOP_ORD s left outer join
			ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on  s.ORDER_NO=cou.ORDER_NO  
			and  cou.charge_seq_no is null and  cou.rma_charge_no is null
			  left outer join  ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV coh on COU.INVOICE_ID
			=coh.INVOICE_ID left outer join ifsapp.SHIPMENT sh   on
			sh.SHIPMENT_ID=coh.SHIPMENT_ID
			  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod on s.ORDER_NO=sod.ORDER_NO 
			  where  s.Contract='UNIT1' AND
			   s.ORDER_NO in('$shop_order_no')
			 group by S.ORDER_NO, S.PART_NO ,s.Contract,sh.SHIPMENT_ID,SH.APEX_INV_NO
			 ,sh.BL_AWB_DATE,'dd-Mon-yyyy' , COH.INVOICE_NO, COH.PRINT_DATE, COU.INVOICED_QTY, sh.EX_FACTORY_DATE
 ";

				$ts=odbc_exec($conn_ifs,$Query);
				$valuesI="";
				while (odbc_fetch_row($ts)) {

				
					$ORDER_NO = odbc_result($ts,"SHOP_ORDER_NO");
					$UPPER_CUTTING = odbc_result($ts,"UPPER_CUTTING");
					$UPPER_SEWING = odbc_result($ts,"UPPER_SEWING");
					$LASTING = odbc_result($ts,"LASTING");
					$INVOICE_DATE = odbc_result($ts,"INVOICE_DATE");
					$EX_FACTORY_DATE = odbc_result($ts,"EX_FACTORY_DATE");
					$BL_AWB_DATE = odbc_result($ts,"BL_AWB_DATE");
					$INVOICED_QTY = odbc_result($ts,"INVOICED_QTY");
					$APEX_INV_NO=odbc_result($ts, "APEX_INV_NO");


					$valuesI.=",('$ORDER_NO',$UPPER_CUTTING, $UPPER_SEWING, $LASTING, '$INVOICE_DATE', '$EX_FACTORY_DATE', '$BL_AWB_DATE', $INVOICED_QTY, '$user_id','$APEX_INV_NO')";


				}

				$valuesI=substr($valuesI,1);
				if($valuesI!=""){
				$m="INSERT Into tbl_tmp_shop_order_info (
						[ORDER_NO]
			           ,[UPPER_CUTTING]
			           ,[UPPER_SEWING]
			           ,[LASTING]
			           ,[INVOICE_DATE]
			           ,[EX_FACTORY_DATE]
			           ,[BL_AWB_DATE]
			           ,[INVOICED_QTY]
			           ,[user_id]
			           ,[APEX_INV_NO]
			       ) VALUES $valuesI";

			    odbc_exec($conn_db, $m);
			}



	}
	
//	$condition = ltrim ( $condition, " AND" );
 	$SQL = strtoupper ( "SELECT distinct 
 vos.[order_id]
,vos.[cust_code]
,vos.[cust_name]
,vos.[cust_po_no]
,vos.[po_ref_no]
,vos.[order_receive_date]
,vos.[cd_date]
,vos.[SHOP_ORDER_NO]
,vos.ord_season+cast(vos.ord_season_year as nvarchar(10)) as SEASON
,vos.[work_status]
,vos.[confirm_status]
,vos.[order_type]
,vos.[Priority]
,vos.[cust_item_no]
,vos.[apex_sales_part]
,vos.[old_apex_aritcle]
,vos.[last]
,vos.[upper_leather_1]
,vos.[upper_leather_2]
,vos.[upper_leather_3]
,vos.[upper_leather_4]
,vos.[upper_leather_5]
,vos.[socks]
,vos.[lining]
,vos.[lining2]
,vos.[outsole_article]
,vos.[pre_shop_order_ref]
,vos.[apex_code]
,vos.[PI_no]
,vos.[agent_responsible]
,vos.[im_status]
,vos.[totalqty]
,vos.[price]
,vos.[currency]
,vos.[update_status]
,vos.[remarks]
,vos.[user_id]
,vos.[rd_date]
,vos.[rd_sys_update]
,vos.[update_date]
,vos.[pd_date]
,vos.[CUST_PO_DATE]
,vos.[rda_date]
,vos.[SHIPMENT_MODE]
,vos.rd_remarks
,'' rd_remarks_update_by
,ips.*
,crd_state.*
,spi.payment_term
,spi.pln_goods_rdy_date PRD, spi.confrm_goods_rdy_date CRD, spi.vessel_cut_off_date VCOD
,spi.forwarder_name, spi.bank_name,spi.payment_mode, spi.freight_term, spi.draft_inv_no
,case when spi.update_by is null then cast (spi.entry_date as smalldatetime) 
else cast(stuff(spi.update_by, 1, patindex('%[0-9]%', spi.update_by)-1, '') as smalldatetime) end CRD_UPDATE_DATE 
,dsti.REVISED_CRD
,dsti.CRD_REMARKS

,im.insp_result
,v_test_result.test_result
,spi.forwarder_apr_status
,dsti.ready_goods
,dsti.rdna
,dsti.delay_days
,dsti.invoice_qty_m
,dsti.xf_date_m
,dsti.cust_mdl_comment
,dsti.ib_comment
,dsti.SHIPMENT_TYPE
,dsti.MATERIAL
,dsti.PRODUCTION
,dsti.QC
,dsti.DOCS
,dsti.READY_STAT
,dsti.SHIPMENT_ISSUES
,dsti.OTHERS
,dsti.SHIPMENT_STAT
,dsti.DRAFT_INVOICE_CALL
,dsti.DRAFT_INVOICE_CALL_DATE
,dsti.DRAFT_INVOICE_STAT
,dsti.IB_INVOICE_REMARKS
,dsti.TGT_XF_MONTH

,dsti.user_id [acc_owner]
,dsti.entry_date [info_update_date]
 FROM view_im_order_with_sample vos
  LEFT OUTER JOIN view_tbl_shipment_planning_info_new spi ON vos.order_id = spi.order_id 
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
(select distinct * from TBL_DELIVERY_SHIPMENT_TRACKER_INFO) dsti 
on vos.order_id=dsti.order_id
left outer join TBL_TMP_SHOP_ORDER_INFO IPS 
   ON IPS.USER_ID='$user_id' AND IPS.ORDER_NO=VOS.SHOP_ORDER_NO 
left outer join view_shop_order_crd_max_min_count crd_state on crd_state.shop_order_no=vos.shop_order_no

  WHERE vos.valid = 1

			 $condition  order by vos.order_id" );

	$rs = odbc_exec ( $conn_db, $SQL );
	$rs1 = odbc_exec ( $conn_db, $SQL );

	$array1=fetch2DArray($rs);

	$xf_wk='';

	$i=0;
		$shop_order_val="";


							$table_data="";
							
							$table_data.='<table class="table table-bordered	 table-condensed " id="tracker_table">
							<thead >';

							$table_data.= '
								<tr>

									<th>Agent</th><th>Customer</th>
									<th>Apex Code</th><th>PO Ref No</th>
									
									<th>Cust. Item</th><th>Cust. PO No</th>
									
									<th>ORDER ID</th><th>Shop Order No</th>
									<th>Season</th><th>Article</th>
									<th>Last</th><th>Upper</th><th>Lining</th>
									<th>Lining 2</th><th>Sock</th>
									<th>Outsole</th>
									<th>Shipment Mode</th><th>Price</th>
									<th>Currency</th>
									<th>Tgt XF Month</th>
									<th>PO Date</th>
									<th>CD Date</th>
									<th>CD Week</th>
									<th>PD Date</th>
									<th>RD Date</th>
									
									<th>RD Remarks</th>
									
									<th>RD Week</th>
									<th>RDA Date</th>
									<th>PRD</th>
									<th>CRD</th>

									<th>CRD Update Date</th>
									<th>REVISED CRD</th>
									<th>CRD REMARKS</th>
									
									<th>MIN CRD</th>
									<th>MAX CRD</th>
									<th>COUNT CRD</th>


									<th>Cut Off Date</th>
									<th class="alert-warning">Order Qty</th>
									<th class="alert-info">Cutting</th>
									<th class="alert-info">Sewing</th>
									<th class="alert-info">Lasting</th>
									<th class="alert-success">Invoice No</th>
									<th class="alert-success">Invoice Date</th>
									<th class="alert-success">Ex. Fac. Date</th>
									<th class="alert-success">XF Week</th>
									<th class="alert-success">BL Date</th>
									<th class="alert-success">Invoice Qty</th>
									<th style="background-color:#CDCDCD;">Payment Terms</th>

									<th style="background-color:#CDCDCD;">Bank Name</th>
									<th style="background-color:#CDCDCD;">Payment Mode</th>
									<th style="background-color:#CDCDCD;">Freight Terms</th>
									<th style="background-color:#CDCDCD;">Forwarder Name</th>

									<th style="background-color:#CDCDCD;">Inspection Status</th>
									<th style="background-color:#CDCDCD;">Test Status</th>
									<th style="background-color:#CDCDCD;">Forwarder Approval</th>
									<th>DELAY DAYS</th>
									<th>INVOICE QTY M</th>
									<th>XF DATE M</th>
									<th>CUST MDL COMMENT</th>
									
									<th>SHIPMENT TYPE</th>	

									<th>MATERIAL</th>	
									<th>PRODUCTION</th>	
									<th>QC</th>	
									<th>DOCS</th>	
									<th>OTHERS</th>	
									<th>SHIPMENT STAT</th>
									<th>DRAFT INVOICE CALL</th>	
									<th>DRAFT INVOICE CALL DATE</th>	
									<th>DRAFT INVOICE STAT</th>	
									<th>DRAFT INVOICE NO</th>	
									<th>IB INVOICE REMARKS</th>	

									<th>ACC OWNER</th>	
									<th>UPDATE DATE</th>								
									
								</tr>
							</thead>
							<tbody>';
							

		foreach($array1 as $key => $value){
			

									$shop=$value['SHOP_ORDER_NO'];
								  	$i++;

								  	$vorder_id=$value["ORDER_ID"];
									$vSEASON=$value["SEASON"];
									$vcust_name=$value["CUST_NAME"];
									$vAPEX_CODE=$value["APEX_CODE"];
									$vPO_REF_NO=$value["PO_REF_NO"];
									$vagent_responsible=$value["AGENT_RESPONSIBLE"];
									$vapex_sales_part=$value["APEX_SALES_PART"];
									$vcust_item_no=$value["CUST_ITEM_NO"];
									$vcust_po_no=$value["CUST_PO_NO"];
									
									$vlast=$value["LAST"];
									$vupper_leather_1=$value["UPPER_LEATHER_1"];
									$vlining=$value["LINING"];
									$vlining2=$value["LINING2"];
									$vsocks=$value["SOCKS"];
									$voutsole_article=$value["OUTSOLE_ARTICLE"];
									$vprice=$value["PRICE"];
									$vcurrency=$value["CURRENCY"];

									$vshipment_mode=$value["SHIPMENT_MODE"];
								
									$po_date=$value["CUST_PO_DATE"];
									$cd_date=$value["CD_DATE"];
									$pd_date=$value["PD_DATE"];
									$rd_date=$value["RD_DATE"];

									$rd_remarks=$value["RD_REMARKS"];
									$rd_remarks_update_by=$value["RD_REMARKS_UPDATE_BY"];
									

									$rda_date=$value["RDA_DATE"];

									$pgrd=$value["PRD"];
									$cgrd=$value["CRD"];
									$vcod=$value["VCOD"];

									$TGT_XF_MONTH=$value["TGT_XF_MONTH"];

									$CRD_UPDATE_DATE=$value["CRD_UPDATE_DATE"];

									$forwarder_name=$value["FORWARDER_NAME"];
									$bank_name=$value["BANK_NAME"];
									$payment_mode=$value["PAYMENT_MODE"];
									$freight_term=$value["FREIGHT_TERM"];
									$draft_inv_no=$value["DRAFT_INV_NO"];

									$DRAFT_INVOICE_CALL=$value["DRAFT_INVOICE_CALL"];
									$DRAFT_INVOICE_CALL_DATE=$value["DRAFT_INVOICE_CALL_DATE"];
									$DRAFT_INVOICE_STAT=$value["DRAFT_INVOICE_STAT"];
									$IB_INVOICE_REMARKS=$value["IB_INVOICE_REMARKS"];

									$REVISED_CRD=$value["REVISED_CRD"];
									$CRD_REMARKS=$value["CRD_REMARKS"];

									$MAX_CRD=$value["MAX_CRD"];
									$MIN_CRD=$value["MIN_CRD"];
									$COUNT_CRD=$value["COUNT_CRD"];

									
									if(date('d-M-Y',strtotime($CRD_UPDATE_DATE))=='01-Jan-1970'){
										$CRD_UPDATE_DATE='';
									}else{
										$CRD_UPDATE_DATE=date('d-M-Y',strtotime($CRD_UPDATE_DATE));
									}


									/*if(date('d-M-Y',strtotime($REVISED_CRD))=='01-Jan-1970'){
										$REVISED_CRD='';
									}else{
										$REVISED_CRD=date('d-M-Y',strtotime($REVISED_CRD));
									}*/

									

									if(date('d-M-Y',strtotime($pgrd))=='01-Jan-1970'){
										$pgrd='';
									}else{
										$pgrd=date('d-M-Y',strtotime($pgrd));
									}

									if(date('d-M-Y',strtotime($cgrd))=='01-Jan-1970'){
										$cgrd='';
									}else{
										$cgrd=date('d-M-Y',strtotime($cgrd));
									}

									if(date('d-M-Y',strtotime($vcod))=='01-Jan-1970'){
										$vcod='';
									}else{
										$vcod=date('d-M-Y',strtotime($vcod));
									}

									

									$cd_wk='';
									$rd_wk='';
									$xf_wk-'';

									if(date('d-M-Y',strtotime($po_date))=='01-Jan-1970'){
										$vpo_date='';
									}else{
										$vpo_date=date('d-M-Y',strtotime($po_date));
									}

									
									if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
										$vcd_date='';
										$cd_wk='';
									}else{
										$vcd_date=date('d-M-Y',strtotime($cd_date));
										$cd_wk=date('W',strtotime($cd_date));
									}
									if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
										$vpd_date='';
									}else{
										$vpd_date=date('d-M-Y',strtotime($pd_date));
									}
									
									if(date('d-M-Y',strtotime($rd_date))=='01-Jan-1970'){
										$vrd_date='';
									}else{
										$vrd_date=date('d-M-Y',strtotime($rd_date));
										$rd_wk=date('W',strtotime($rd_date));
									}

									if(date('d-M-Y',strtotime($rda_date))=='01-Jan-1970'){
										$vrda_date='';
									}else{
										$vrda_date=date('d-M-Y',strtotime($rda_date));
									}


									if(date('d-M-Y',strtotime($MIN_CRD))=='01-Jan-1970'){
										$MIN_CRD='';
									}else{
										//$MIN_CRD=date('d-M-Y',strtotime($MIN_CRD));
										//$MIN_CRD=$MIN_CRD;
									}

									if(date('d-M-Y',strtotime($MAX_CRD))=='01-Jan-1970'){
										$MAX_CRD='';
									}else{
										//$MAX_CRD=date('Y-m-d',strtotime($MAX_CRD));
									}

									$vtotalqty=$value["TOTALQTY"];


								$payment_term=$value['PAYMENT_TERM'];
								$insp_result=$value['INSP_RESULT'];
								$test_result=$value['TEST_RESULT'];
								$forwarder_apr_status=$value['FORWARDER_APR_STATUS'];
								$ready_goods=$value['READY_GOODS'];
								$rdna=$value['RDNA'];
								$delay_days=$value['DELAY_DAYS'];
								$invoice_qty_m=$value['INVOICE_QTY_M'];
								$xf_date_m=$value['XF_DATE_M'];
								
								$cust_mdl_comment=$value['CUST_MDL_COMMENT'];
								$ib_comment=$value['IB_COMMENT'];

								$SHIPMENT_TYPE=$value['SHIPMENT_TYPE'];

								$MATERIAL=$value['MATERIAL'];
								$PRODUCTION=$value['PRODUCTION'];
								$QC=$value['QC'];
								$DOCS=$value['DOCS'];
								$READY_STAT=$value['READY_STAT'];
								$SHIPMENT_ISSUES=$value['SHIPMENT_ISSUES'];
								$OTHERS=$value['OTHERS'];
								$SHIPMENT_STAT=$value['SHIPMENT_STAT'];


								$acc_owner=$value['ACC_OWNER'];

								$INFOupdate_date=$value["INFO_UPDATE_DATE"];

									if(date('d-M-Y',strtotime($INFOupdate_date))=='01-Jan-1970'){
										$INFOupdate_date='';
									}else{
										$INFOupdate_date=date('d-M-Y',strtotime($INFOupdate_date));
									}
								

											$table_data.= '<tr>		
											<td>'.$vagent_responsible.'</td>
											
											<td>'.$vcust_name.'</td>
											<td>'.$vAPEX_CODE.'</td>
											<td>'.$vPO_REF_NO.'</td>
											
											<td>'.$vcust_item_no.'</td>
											<td>'.$vcust_po_no.'</td>
											<td>'.$vorder_id.'</td>
											<td>'.$shop.'</td>

											<td>'.$vSEASON.'</td>
											<td>'.$vapex_sales_part.'</td>
											<td>'.$vlast.'</td>
											<td>'.$vupper_leather_1.'</td>
											<td>'.$vlining.'</td>
											<td>'.$vlining2.'</td>
											<td>'.$vsocks.'</td>
											<td>'.$voutsole_article.'</td>
											
											<td>'.$vshipment_mode.'</td>
											<td>'.$vprice.'</td>
											<td>'.$vcurrency.'</td>
											<td>'.$TGT_XF_MONTH.'</td>

											<td>'.$vpo_date.'</td>
											<td>'.$vcd_date.'</td>
											<td>'.$cd_wk.'</td>
											<td>'.$vpd_date.'</td>
											<td>'.$vrd_date.'</td>
											<td>'.$rd_remarks.'</td>
											

											<td>'.$rd_wk.'</td>
											<td>'.$vrda_date.'</td>

											<td>'.$pgrd.'</td>
											<td>'.$cgrd.'</td>
											<td>'.$CRD_UPDATE_DATE.'</td>
											<td>'.$REVISED_CRD.'</td>
											<td>'.$CRD_REMARKS.'</td>

											<td>'.$MIN_CRD.'</td>
											<td>'.$MAX_CRD.'</td>
											<td>'.$COUNT_CRD.'</td>

											<td>'.$vcod.'</td>



											';
									
										
											
											if($shop_order_val==$shop){
											$table_data.= '<td>0</td>
												<td class="alert-info">0</td>
												<td class="alert-info">0</td>
												<td class="alert-info">0</td>';
												$shop_order_val=$shop;
											}else{
											$table_data.= '
												<td>'.$vtotalqty.'</td>
												<td class="alert-info">'.$value["UPPER_CUTTING"].'</td>
												<td class="alert-info">'.$value["UPPER_SEWING"].'</td>
												<td class="alert-info">'.$value["LASTING"].'</td>';
												$shop_order_val=$shop;
											}
										$table_data.= '	
											<td class="alert-success">'.$value["APEX_INV_NO"].'</td>
											<td class="alert-success">'.$value["INVOICE_DATE"].'</td>
											<td class="alert-success">'.$value["EX_FACTORY_DATE"].'</td>
											<td class="alert-success">'.
											date("W",strtotime($value["EX_FACTORY_DATE"])).'</td>
											<td class="alert-success">'.$value["BL_AWB_DATE"].'</td>
											<td class="alert-success">'.$value["INVOICED_QTY"].'</td>';



										$table_data.='
											<td>'.$payment_term.'</td>
											
											<td>'.$bank_name.'</td>
											<td>'.$payment_mode.'</td>
											<td>'.$freight_term.'</td>
											<td>'.$forwarder_name.'</td>

											<td>'.$insp_result.'</td>
											<td>'.$test_result.'</td>
											<td>'.$forwarder_apr_status.'</td>
											<td>'.$delay_days.'</td>
											<td>'.$invoice_qty_m.'</td>
											<td>'.$xf_date_m.'</td>
											<td>'.$cust_mdl_comment.'</td>
											
											<td>'.$SHIPMENT_TYPE.'</td>
											<td>'.$MATERIAL.'</td>
											<td>'.$PRODUCTION.'</td>
											<td>'.$QC.'</td>
											<td>'.$DOCS.'</td>
											<td>'.$OTHERS.'</td>
											<td>'.$SHIPMENT_STAT.'</td>

											<td>'.$DRAFT_INVOICE_CALL.'</td>
											<td>'.$DRAFT_INVOICE_CALL_DATE.'</td>
											<td>'.$DRAFT_INVOICE_STAT.'</td>
											<td>'.$draft_inv_no.'</td>
											<td>'.$IB_INVOICE_REMARKS.'</td>



											<td>'.$acc_owner.'</td>
											<td>'.$INFOupdate_date.'</td>';

										$table_data.='</tr>';
			}
		
				
						$shop='';
					
						$table_data.= '</tbody></table>';
						$table_data=str_replace(";","",$table_data);
						$table_data;
						?>

						<div id="processed_result">
						</div>
						
						 <script language="javascript">
						 $(document).ready(function(){

				        document.title = 'DAILY SHIPMENT TRACKER';

										$.ajax({
											url:"write_excel_from_html_table.php",
											beforeSend:function(){
												$("#processed_result").html('<h3><i class="fa fa-spinner fa-spin fa-2x" ></i> Loading. Please wait...</h3>');
											},
											success:function(result){
												$("#processed_result").html(result);
											}
											
										})
										});
										</script>
										<?php
										echo str_repeat(' ',1024*64);
										flush();
						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'HTML_TABLE']=$table_data;
					
							?>					
							</div>
						</div>
						
		</div>
	</div>
</div>

			
<?php			
		
	
}



function shipment_tracker_upload_form() {
		?>
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif" alt=""><br /> loading..
			</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<h2></h2>
		</div>
		<div class="container-fluid">
			<div id="upload_form" style="display: none;">
				<div class="widget">
					<form id="files" enctype="multipart/form-data" action="">
						<input type="hidden" name="token" value="shipment_tracker_upload" />
						<input id="upload_file" type="file" name="upload_file" class=""
							accept=".xls, .xlsx">
					</form>

				</div>

			</div>
			<div class="row">
				<div class="col-md-12 table-responsive"
					style="display: inline-block" id="uploaded_data">
					<form method="POST" action="home.php"
						id="shipment_tracker_upload_form">
						<input type="hidden" name="sql"
							value="shipment_tracker_upload_form_submit"> <input type="hidden"
							name="user_from_id" value="<?php echo uniqid(); ?>" />

						<div class="panel panel-default">
							<div class="panel-heading">
								<span class="btn" id="file_upload_dialog_open"><i
									class="fa fa-folder-open-o"></i></span>
							
							<?php
		$user_id = $_SESSION ["SESS_MEMBER_ID"];
		/*$r = odbc_exec ( $this->conn_db, "SELECT DISTINCT c.agent_responsible FROM tbl_customer c,tbl_customer_access a WHERE a.cust_code=c.cust_code and a.user_id='$user_id'" );
		$i=0;
		while ( odbc_fetch_row ( $r ) ) {
			echo '<input type="checkbox" name="agent_'.$i.'" value="' . odbc_result ( $r, "agent_responsible" ) . '"><span class="badge">' . odbc_result ( $r, 1 ) . '</span>';
		$i++;
		}*/
		?>
<span class="pull-right"> CD Date Between <input type="text"
									class="input-small datepicker" name="date_from" required> And <input
									type="text" name="date_to" class="input-small datepicker"
									required>

									<button class="btn" type="submit">Update</button></span>

							</div>
							<div class="panel-body"></div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<div></div>
<script type="text/javascript">
			$(function(){

				file_upload_dialog();

				
				$("#file_upload_dialog_open").on("click",function(){

					file_upload_dialog();
						
					})

				
				function file_upload_dialog(){
				$("#upload_form").dialog({
					modal: true,
					height: "auto",
					width: "auto",
					 buttons: [
						    {
						      text: "Ok",
						      icon: "fa fa-upload",
						      click: function() {
						 	        file_upload ();
						      }
						    }
						  ]	
						});
				}

				function file_upload (){
					var f=$('#upload_file')[0].files[0];
					if(f!=null){
					 var formData = new FormData();
					 formData.append('upload_file', $('#upload_file')[0].files[0]);
					 formData.append('token_key','tracker_upload');
					 
					$.ajax({
						url:"include/order/daily_shipment_tracker.php",
						type:"POST",
						data:formData,
						//async: false,
						 cache: false,
						    contentType: false,
						   processData: false,
						    beforeSend:function(){
						    	$(".panel-body").html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Loading...</span>');
							    },
						success:function(result){
							
							$(".panel-body").css("overflow-x","auto");
							$(".panel-body").html(result);
							}
						,complete:function(){
							$("#upload_form").dialog( "close" );
							}

						})

					}else{
						alert("Choose file Please.");
						}
				}


                $("#shipment_tracker_upload_form").submit(function (event) {

                    var r = confirm("Do you want to Update?");
                    if (r == true) {
                    	//checked = $("input[type=checkbox]:checked").length;

    			       /* if(!checked) {
    			          alert("You must check at least one agent.");
    			          event.preventDefault();
    			          return false;
    			        }else */

    			        if($(".panel-body").html()==""){
    			        	alert("You must have to choose file for update.");
      			          event.preventDefault();
      			          return false;
        			        }
                        
                    }

                });


			        
				});
		</script>

<?php
	}
	
	/**
	 *
	 * @param excel $file
	 *        	Shipment_tracker
	 *        	Date: 10 August, 2017
	 *        	Abid
	 */
	function shipment_tracker_upload($file) {
		
		$filename = $file ["tmp_name"];
		if (file_exists ( 'Classes/PHPExcel.php' )) {
			
			require_once 'Classes/PHPExcel.php';
		} else if(file_exists ( '../Classes/PHPExcel.php' )) {
			require_once '../Classes/PHPExcel.php';
		} else if(file_exists ( '../../Classes/PHPExcel.php' )) {
			require_once '../../Classes/PHPExcel.php';
		}
		$cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3; /* here i added */
		$cacheEnabled = PHPExcel_Settings::setCacheStorageMethod ( $cacheMethod );
		if (! $cacheEnabled) {
			echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
		}
		$objPHPExcel = new PHPExcel ();
		$inputFileType = PHPExcel_IOFactory::identify ( $filename );
		$objReader = PHPExcel_IOFactory::createReader ( $inputFileType );
		$objReader->setReadDataOnly ( true );
		
		/**
		 * Load $inputFileName to a PHPExcel Object *
		 */
		$objPHPExcel = $objReader->load ( $filename );
		$total_sheets = $objPHPExcel->getSheetCount ();
		$allSheetName = $objPHPExcel->getSheetNames ();
		$objWorksheet = $objPHPExcel->setActiveSheetIndex ( 0 );
		$highestRow = $objWorksheet->getHighestRow ();
		$highestColumn = $objWorksheet->getHighestColumn ();
		$highestColumnIndex = PHPExcel_Cell::columnIndexFromString ( $highestColumn );
		for($row = 1; $row <= $highestRow; ++ $row) {
			for($col = 0; $col < $highestColumnIndex; ++ $col) {
				$value = $objWorksheet->getCellByColumnAndRow ( $col, $row )->getValue ();
				
				$arraydata [$row - 1] [$col] = $value;
			}
		}
		
		echo '
				<table class="table table-condensed table-bordered">';
		
		foreach ( $arraydata as $key => $value ) {
			echo '<thead><tr>';
			if ($key == 0) {
				foreach ( $value as $k => $v ) {
					echo '<th>' . strtoupper ( str_replace ( '_', ' ', $v ) ) . '</th>';
				}
				echo '</tr></thead><tbody>';
			} else {
				$i = 0;
				foreach ( $value as $k => $v ) {

					
					if((trim($arraydata [0] [$k])=="ORDER ID" 
							|| trim($arraydata [0] [$k])=="INVOICE QTY M" 
							|| trim($arraydata [0] [$k])=="DELAY DAYS" 
							|| trim($arraydata [0] [$k])=="CUST MDL COMMENT"   
							|| trim($arraydata [0] [$k])=="XF DATE M" 
							|| trim($arraydata [0] [$k])=="SHIPMENT TYPE"
							|| trim($arraydata [0] [$k])=="MATERIAL"
							|| trim($arraydata [0] [$k])=="PRODUCTION"
							|| trim($arraydata [0] [$k])=="QC"
							|| trim($arraydata [0] [$k])=="DOCS"
							|| trim($arraydata [0] [$k])=="OTHERS"
							|| trim($arraydata [0] [$k])=="SHIPMENT STAT"
							
							|| trim($arraydata [0] [$k])=="Tgt XF Month"
							|| trim($arraydata [0] [$k])=="DRAFT INVOICE STAT"
							|| trim($arraydata [0] [$k])=="DRAFT INVOICE CALL"
							|| trim($arraydata [0] [$k])=="DRAFT INVOICE CALL DATE"
							|| trim($arraydata [0] [$k])=="IB INVOICE REMARKS"

							|| trim($arraydata [0] [$k])=="REVISED CRD"
							|| trim($arraydata [0] [$k])=="CRD REMARKS"


)) {
						$v=str_replace("'", "`", $v);
							echo '<td><input type="hidden" name="' . str_replace ( ' ', '_', trim($arraydata [0] [$k]) ) . '[]" value="' . $v . '">' . $v . '</td>';

					/*}else if(trim($arraydata [0] [$k])=="REVISED CRD"){
						if($v!='')
						$v= date($format = "Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($v)); 

							echo '<td><input type="hidden" name="' . str_replace ( ' ', '_', $arraydata [0] [$k] ) . '[]" value="' . $v . '">' . $v . '</td>';
					*/
					}else{
						echo '<td>' . $v . '</td>';
					}
					
						
					}
					
					
					$i ++;
				}
			
			echo '</tr>';
		}
		echo '<tbody></table>
		';
		
	?>
<script type="text/javascript">
			$(document).ready(function(){
				$("#xls_submit").attr('disabled', true); 
			});
		</script>
<?php
	
}



	function shipment_tracker_upload_form_submit() {
		$values = "";
		include("admin/connection.php");
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		
		$USER_ID=$_SESSION["SESS_MEMBER_ID"];
		$UPDATE_DATE=date("Y-m-d H:i:s");
		
		$date_from = $_POST ['date_from'];
		$date_to = $_POST ['date_to'];

		if(isset($_POST["ORDER_ID"])) :

		
	
	$qry = "INSERT INTO [tbl_delivery_shipment_tracker_info_history]
			   	SELECT * FROM [tbl_delivery_shipment_tracker_info]
 					WHERE order_id in(
						SELECT order_id FROM tbl_order WHERE cd_date between '$date_from' AND '$date_to'
							AND cust_code in(SELECT cust_code FROM tbl_customer_access where user_id='$USER_ID')
						)";
		
		odbc_exec ( $conn_db, $qry );
		
	$sql = "DELETE FROM tbl_delivery_shipment_tracker_info WHERE order_id in(
				SELECT order_id FROM tbl_order WHERE cd_date between '$date_from' AND '$date_to'
				AND cust_code in(SELECT cust_code FROM tbl_customer_access where user_id='$USER_ID') )";

		odbc_exec ( $conn_db, $sql );

		foreach ( $_POST ['ORDER_ID'] as $k => $ORDER_ID ) {
			if($ORDER_ID!=""){


			
			$DELAY_DAYS = $_POST ["DELAY_DAYS"] [$k];
			$INVOICE_QTY_M = $_POST ["INVOICE_QTY_M"] [$k];
			$XF_DATE_M = $_POST ["XF_DATE_M"] [$k];
			$CUST_MDL_COMMENT = $_POST ["CUST_MDL_COMMENT"] [$k];


			$SHIPMENT_TYPE= $_POST ["SHIPMENT_TYPE"] [$k];
			$MATERIAL= $_POST ["MATERIAL"] [$k];
			$PRODUCTION= $_POST ["PRODUCTION"] [$k];
			$QC= $_POST ["QC"] [$k];
			$DOCS= $_POST ["DOCS"] [$k];
			
			$OTHERS= $_POST ["OTHERS"] [$k];
			$SHIPMENT_STAT= $_POST ["SHIPMENT_STAT"] [$k];

			$TGT_XF_MONTH= $_POST ["Tgt_XF_Month"] [$k];
			$DRAFT_INVOICE_CALL= $_POST ["DRAFT_INVOICE_CALL"] [$k];
			$DRAFT_INVOICE_CALL_DATE= $_POST ["DRAFT_INVOICE_CALL_DATE"] [$k];
			$DRAFT_INVOICE_STAT= $_POST ["DRAFT_INVOICE_STAT"] [$k];
			$IB_INVOICE_REMARKS= $_POST ["IB_INVOICE_REMARKS"] [$k];


			$REVISED_CRD="";
			$CRD_REMARKS="";			
			if(isset( $_POST["REVISED_CRD"][$k]))
				$REVISED_CRD= $_POST["REVISED_CRD"][$k];

/*			if($REVISED_CRD!="")
				$REVISED_CRD=date("Y-m-d",strtotime($REVISED_CRD));
*/
			if(isset($_POST["CRD_REMARKS"][$k]))
				$CRD_REMARKS= $_POST["CRD_REMARKS"][$k];


			$values = "($ORDER_ID,	'$DELAY_DAYS',	'$INVOICE_QTY_M',	'$XF_DATE_M',	
			'$CUST_MDL_COMMENT', '$SHIPMENT_TYPE',
'$MATERIAL',
'$PRODUCTION',
'$QC',
'$DOCS',

'$OTHERS',
'$SHIPMENT_STAT',
'$TGT_XF_MONTH',
'$DRAFT_INVOICE_CALL',
'$DRAFT_INVOICE_CALL_DATE',
'$DRAFT_INVOICE_STAT',
'$IB_INVOICE_REMARKS',
'$REVISED_CRD',
'$CRD_REMARKS',
 '$USER_ID','$UPDATE_DATE')";


 $SQL = " INSERT INTO tbl_delivery_shipment_tracker_info
		([order_id]
      
      ,[delay_days]
      ,[invoice_qty_m]
      ,[xf_date_m]
      ,[cust_mdl_comment]
      
      ,SHIPMENT_TYPE
		,MATERIAL
		,PRODUCTION
		,QC
		,DOCS
		
		,OTHERS
		,SHIPMENT_STAT
		,TGT_XF_MONTH
		,DRAFT_INVOICE_CALL
		,DRAFT_INVOICE_CALL_DATE
		,DRAFT_INVOICE_STAT
		,IB_INVOICE_REMARKS
		,REVISED_CRD
		,CRD_REMARKS

      ,[user_id]
      ,[entry_date])
		VALUES $values";
		
		odbc_exec ( $conn_db, $SQL);
	

			}
		}
		/*$values = rtrim ( $values, "," );
		
	 $SQL = " INSERT INTO tbl_delivery_shipment_tracker_info
		([order_id]
      ,[ready_goods]
      ,[rdna]
      ,[delay_days]
      ,[invoice_qty_m]
      ,[xf_date_m]
      ,[cust_mdl_comment]
      ,[ib_comment]
      ,[user_id]
      ,[entry_date])
		VALUES $values";
		
		odbc_exec ( $conn_db, $SQL);*/

		$qery="  WITH CTE AS
				(
				SELECT *,ROW_NUMBER() OVER (PARTITION BY order_id
					   ORDER BY order_id) AS RN
				FROM tbl_delivery_shipment_tracker_info
				)

				delete FROM CTE WHERE RN<>1";

				odbc_exec($conn_db, $qery);
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">	alert("Update Successfully completed");	</script>';
			
		} else
			odbc_rollback ( $conn_db );
			
			odbc_close ( $conn_db );

		endif; //
	}


//Knudra

	function shipment_tracker_report_search_submit2() {
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$user_area=$_SESSION["SESS_AREA"];
	?>
<div class="sidebar">

	<ul>

		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>

</div>
<div class="main-area">
	<div class="table-content">

		<div class="headerbar">
			<div style="padding: 1px;" class="navbar">
				<h4>DAILY SHIPMENT TRACKER</h4>
			</div>
		</div>



		<div class="container-fluid">
	<?php
	include ('admin/connection.php');
	
	$based_on = $_POST ["based_on"];
	$from = $_POST ["date_from"];
	$to = $_POST ["date_to"];
	$season = $_POST ["season"];
	
	$condition = '';
	
	$title = '';
	
	if ($season != '') {
		$ord_season = substr ( $season, 0, 2 );
		$ord_season_year = substr ( $season, - 2 );
		
		$condition .= " AND vos.ord_season = '$ord_season' AND vos.ord_season_year='$ord_season_year' ";
		$title .= ' <span class="label"> Season :</span>' . $season;
	} else {
		
		$title .= ' <span class="label"> SEASON :</span> ';
	}
	
	if ($from != "" || $to != "") {
		$condition .= "AND vos.$based_on BETWEEN '$from' AND '$to'";
	}
	
	if($user_area=='IM'){
		$condition .=" AND vos.cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='$user_id')";
	}

	
	
//	$condition = ltrim ( $condition, " AND" );
	
  $SQL = strtoupper ( "SELECT 
 vos.[order_id]
,vos.[cust_code]
,vos.[cust_name]
,vos.[cust_po_no]
,vos.[po_ref_no]
,vos.[order_receive_date]
,vos.[cd_date]
,vos.[SHOP_ORDER_NO]
,vos.ord_season+cast(vos.ord_season_year as nvarchar(10)) as SEASON
,vos.[work_status]
,vos.[confirm_status]
,vos.[order_type]
,vos.[Priority]
,vos.[cust_item_no]
,vos.[apex_sales_part]
,vos.[old_apex_aritcle]
,vos.[last]
,vos.[upper_leather_1]
,vos.[upper_leather_2]
,vos.[upper_leather_3]
,vos.[upper_leather_4]
,vos.[upper_leather_5]
,vos.[socks]
,vos.[lining]
,vos.[lining2]
,vos.[outsole_article]
,vos.[pre_shop_order_ref]
,vos.[apex_code]
,vos.[PI_no]
,vos.[agent_responsible]
,vos.[im_status]
,vos.[totalqty]
,vos.[price]
,vos.[currency]
,vos.[update_status]
,vos.[remarks]
,vos.[user_id]
,vos.[rd_date]
,vos.[rd_sys_update]
,vos.[update_date]
,vos.[pd_date]
,vos.[CUST_PO_DATE]
,vos.[rda_date]
,vos.[SHIPMENT_MODE]
,spi.payment_term
,im.insp_result
,v_test_result.test_result
,spi.forwarder_apr_status
,dsti.ready_goods
,dsti.rdna
,dsti.delay_days
,dsti.invoice_qty_m
,dsti.xf_date_m
,dsti.cust_mdl_comment
,dsti.ib_comment
,dsti.user_id [acc_owner]
,dsti.entry_date [info_update_date]

 FROM view_im_order_with_sample vos
  LEFT OUTER JOIN tbl_shipment_planning_info_new spi ON vos.order_id = spi.order_id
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
left outer join tbl_delivery_shipment_tracker_info dsti on vos.order_id=dsti.order_id
  WHERE vos.valid = 1

			 $condition " );
	
	$rs = odbc_exec ( $conn_db, $SQL );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'IB FREEZING RECOMMENDATION';
	$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $SQL;
	
	$count = odbc_num_rows ( $rs );
	if ($count < 1) {
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
	} else {
		echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
		?>

		</div>

		<div class="padded table-responsive">
			<div id="processed_result"><h3><i class="fa fa-spinner fa-spin" ></i> Loading. Please wait...</h3></div>
				<?php
							
							$table_data="";
							
							$table_data.='<table class="table table-bordered	 table-condensed " id="inv_with_ship_table">
							<thead >';
							
							
							
							
							$rs=odbc_exec($conn_db, $SQL);
					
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
					
					$view_type='details';
					
				if($view_type=='details'){


					
					while($k<=$j){
					
					$shop_order_no=	substr(${'shop_order_no'.$k},3);


	$Query="select S.ORDER_NO SHOP_ORDER_NO,
			S.PART_NO Article, ifsapp.Inventory_Part_API.Get_Description(s.Contract,s.Part_No) Article_Desc,
			 COU.INVOICED_QTY INVOICED_QTY,
			to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,
			sh.SHIPMENT_ID,SH.APEX_INV_NO,
			to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE , COH.INVOICE_NO,
			to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
			 SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
			Upper_cutting,
			  SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
			Upper_Sewing,
			 SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
			Socks_Sewing,
			  SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
			Lasting
			  FROM   ifsapp.SHOP_ORD s left outer join
			ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on  s.ORDER_NO=cou.ORDER_NO  
			and  cou.charge_seq_no is null and  cou.rma_charge_no is null
			  left outer join  ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV coh on COU.INVOICE_ID
			=coh.INVOICE_ID left outer join ifsapp.SHIPMENT sh   on
			sh.SHIPMENT_ID=coh.SHIPMENT_ID
			  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod on s.ORDER_NO=sod.ORDER_NO 
			  where  s.Contract='UNIT1' AND
			   s.ORDER_NO in('$shop_order_no')
			 group by S.ORDER_NO, S.PART_NO ,s.Contract,sh.SHIPMENT_ID,SH.APEX_INV_NO
			 ,sh.BL_AWB_DATE,'dd-Mon-yyyy' , COH.INVOICE_NO, COH.PRINT_DATE, COU.INVOICED_QTY, sh.EX_FACTORY_DATE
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
						
						
						$rs2=odbc_exec($conn_db, $SQL);
						$array1=fetch2DArray($rs2);
						
						/* 
						echo '<pre>';
						
						print_r($array2);
					 */
						$shop='';
						$table_data.= '
								<tr>

									<th>Agent</th>
									<th>Customer</th>
									<th>Apex Code</th>
									<th>PO Ref No</th>
									
									<th>Cust. Item</th>
									<th>Cust. PO No</th>
									
									<th>ORDER ID</th>
									<th>Shop Order No</th>
									<th>Season</th>
									<th>Article</th>
									<th>Last</th>
									
									<th>Upper</th>
									<th>Lining</th>
									<th>Lining 2</th>
									<th>Sock</th>
									<th>Outsole</th>
									
									<th>Shipment Mode</th>
									<th>Price</th>
									<th>PO Date</th>
									<th>CD Date</th>
									<th>PD Date</th>
									<th>RD Date</th>
									<th>RDA Date</th>
									<th class="alert-warning">Order Qty</th>
									<th class="alert-info">Cutting</th>
									<th class="alert-info">Sewing</th>
									<th class="alert-info">Lasting</th>
									<th class="alert-success">Invoice No</th>
									<th class="alert-success">Invoice Date</th>
									<th class="alert-success">Ex. Fac. Date</th>
									<th class="alert-success">BL Date</th>
									<th class="alert-success">Invoice Qty</th>
									<th style="background-color:#CDCDCD;">Payment Terms</th>
									<th style="background-color:#CDCDCD;">Inspection Status</th>
									<th style="background-color:#CDCDCD;">Test Status</th>
									<th style="background-color:#CDCDCD;">Forwarder Approval</th>
									<th>READY GOODS</th>
									<th>RDNA</th>
									<th>DELAY DAYS</th>
									<th>INVOICE QTY M</th>
									<th>XF DATE M</th>
									<th>CUST MDL COMMENT</th>
									<th>IB COMMENT</th>
									<th>ACC OWNER</th>	
									<th>UPDATE DATE</th>								
									
								</tr>
							</thead>
							<tbody>';
						$i=0;
						$shop_order_val="";
					if(!empty($array1)){
							$rows=count($array1);
						foreach($array1 as $key => $value){
							

							$shop=$value['SHOP_ORDER_NO'];
							  $i++;
							  
							 
							  
							  $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop); 
								
									$vorder_id=$value["ORDER_ID"];
									$vSEASON=$value["SEASON"];
									$vcust_name=$value["CUST_NAME"];
									$vAPEX_CODE=$value["APEX_CODE"];
									$vPO_REF_NO=$value["PO_REF_NO"];
									$vagent_responsible=$value["AGENT_RESPONSIBLE"];
									$vapex_sales_part=$value["APEX_SALES_PART"];
									$vcust_item_no=$value["CUST_ITEM_NO"];
									$vcust_po_no=$value["CUST_PO_NO"];
									
									$vlast=$value["LAST"];
									$vupper_leather_1=$value["UPPER_LEATHER_1"];
									$vlining=$value["LINING"];
									$vlining2=$value["LINING2"];
									$vsocks=$value["SOCKS"];
									$voutsole_article=$value["OUTSOLE_ARTICLE"];
									$vprice=$value["PRICE"];

									$vshipment_mode=$value["SHIPMENT_MODE"];
								
									$po_date=$value["CUST_PO_DATE"];
									$cd_date=$value["CD_DATE"];
									$pd_date=$value["PD_DATE"];
									$rd_date=$value["RD_DATE"];
									$rda_date=$value["RDA_DATE"];




									if(date('d-M-Y',strtotime($po_date))=='01-Jan-1970'){
										$vpo_date='';
									}else{
										$vpo_date=date('d-M-Y',strtotime($po_date));
									}
									if(date('d-M-Y',strtotime($cd_date))=='01-Jan-1970'){
										$vcd_date='';
									}else{
										$vcd_date=date('d-M-Y',strtotime($cd_date));
									}
									if(date('d-M-Y',strtotime($pd_date))=='01-Jan-1970'){
										$vpd_date='';
									}else{
										$vpd_date=date('d-M-Y',strtotime($pd_date));
									}
									
									if(date('d-M-Y',strtotime($rd_date))=='01-Jan-1970'){
										$vrd_date='';
									}else{
										$vrd_date=date('d-M-Y',strtotime($rd_date));
									}

									if(date('d-M-Y',strtotime($rda_date))=='01-Jan-1970'){
										$vrda_date='';
									}else{
										$vrda_date=date('d-M-Y',strtotime($rda_date));
									}

									$vtotalqty=$value["TOTALQTY"];


								$payment_term=$value['PAYMENT_TERM'];
								$insp_result=$value['INSP_RESULT'];
								$test_result=$value['TEST_RESULT'];
								$forwarder_apr_status=$value['FORWARDER_APR_STATUS'];
								$ready_goods=$value['READY_GOODS'];
								$rdna=$value['RDNA'];
								$delay_days=$value['DELAY_DAYS'];
								$invoice_qty_m=$value['INVOICE_QTY_M'];
								$xf_date_m=$value['XF_DATE_M'];
									/*if(date('d-M-Y',strtotime($xf_date_m))=='01-Jan-1970'){
										$xf_date_m='';
									}else{
										$xf_date_m=date('d-M-Y',strtotime($xf_date_m));
									}*/
								

								$cust_mdl_comment=$value['CUST_MDL_COMMENT'];
								$ib_comment=$value['IB_COMMENT'];
								$acc_owner=$value['ACC_OWNER'];

								$INFOupdate_date=$value["INFO_UPDATE_DATE"];

									if(date('d-M-Y',strtotime($INFOupdate_date))=='01-Jan-1970'){
										$INFOupdate_date='';
									}else{
										$INFOupdate_date=date('d-M-Y',strtotime($INFOupdate_date));
									}
								



								
									if(!empty($nResults)){
									
										foreach($nResults as $k=>$v){
											$table_data.= '<tr>		
											<td>'.$vagent_responsible.'</td>
											
											<td>'.$vcust_name.'</td>
											<td>'.$vAPEX_CODE.'</td>
											<td>'.$vPO_REF_NO.'</td>
											
											<td>'.$vcust_item_no.'</td>
											<td>'.$vcust_po_no.'</td>
											<td>'.$vorder_id.'</td>
											<td>'.$shop.'</td>

											<td>'.$vSEASON.'</td>
											<td>'.$vapex_sales_part.'</td>
											<td>'.$vlast.'</td>
											<td>'.$vupper_leather_1.'</td>
											<td>'.$vlining.'</td>
											<td>'.$vlining2.'</td>
											<td>'.$vsocks.'</td>
											<td>'.$voutsole_article.'</td>
											
											<td>'.$vshipment_mode.'</td>
											<td>'.$vprice.'</td>
											<td>'.$vpo_date.'</td>
											<td>'.$vcd_date.'</td>
											<td>'.$vpd_date.'</td>
											<td>'.$vrd_date.'</td>
											<td>'.$vrda_date.'</td>
											<td>'.$vtotalqty.'</td>';
									
										$vtotalqty=0;
											
											if($shop_order_val==$shop){
											$table_data.= '	<td class="alert-info">0</td>
												<td class="alert-info">0</td>
												<td class="alert-info">0</td>';
												$shop_order_val=$shop;
											}else{
											$table_data.= '
												<td class="alert-info">'.$v["UPPER_CUTTING"].'</td>
												<td class="alert-info">'.$v["UPPER_SEWING"].'</td>
												<td class="alert-info">'.$v["LASTING"].'</td>';
												$shop_order_val=$shop;
											}
										
										$table_data.= '	
											<td class="alert-success">'.$v["APEX_INV_NO"].'</td>
											<td class="alert-success">'.$v["INVOICE_DATE"].'</td>
											<td class="alert-success">'.$v["EX_FACTORY_DATE"].'</td>
											<td class="alert-success">'.$v["BL_AWB_DATE"].'</td>
											<td class="alert-success">'.$v["INVOICED_QTY"].'</td>';

										$table_data.='
											<td>'.$payment_term.'</td>
											<td>'.$insp_result.'</td>
											<td>'.$test_result.'</td>
											<td>'.$forwarder_apr_status.'</td>
											<td>'.$ready_goods.'</td>
											<td>'.$rdna.'</td>
											<td>'.$delay_days.'</td>
											<td>'.$invoice_qty_m.'</td>
											<td>'.$xf_date_m.'</td>
											<td>'.$cust_mdl_comment.'</td>
											<td>'.$ib_comment.'</td>
											<td>'.$acc_owner.'</td>
											<td>'.$INFOupdate_date.'</td>';




										
										$table_data.='</tr>';
											
										}
										
									}else{
										$table_data.= '<tr>		
										<td>'.$vagent_responsible.'</td>
										
										<td>'.$vcust_name.'</td>
										<td>'.$vAPEX_CODE.'</td>
										<td>'.$vPO_REF_NO.'</td>
										
										<td>'.$vcust_item_no.'</td>
										<td>'.$vcust_po_no.'</td>
										<td>'.$vorder_id.'</td>
										<td>'.$shop.'</td>

										<td>'.$vSEASON.'</td>
										<td>'.$vapex_sales_part.'</td>
										<td>'.$vlast.'</td>
										<td>'.$vupper_leather_1.'</td>
										<td>'.$vlining.'</td>
										<td>'.$vlining2.'</td>
										<td>'.$vsocks.'</td>
										<td>'.$voutsole_article.'</td>
										
										<td>'.$vshipment_mode.'</td>
										<td>'.$vprice.'</td>
										<td>'.$vpo_date.'</td>
										<td>'.$vcd_date.'</td>
										<td>'.$vpd_date.'</td>
										<td>'.$vrd_date.'</td>
										<td class="alert-warning">'.$vtotalqty.'</td>';
									
										$table_data.= '
										<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>';



										$table_data.='
											<td>'.$payment_term.'</td>
											<td>'.$insp_result.'</td>
											<td>'.$test_result.'</td>
											<td>'.$forwarder_apr_status.'</td>
											<td>'.$ready_goods.'</td>
											<td>'.$rdna.'</td>
											<td>'.$delay_days.'</td>
											<td>'.$invoice_qty_m.'</td>
											<td>'.$xf_date_m.'</td>
											<td>'.$cust_mdl_comment.'</td>
											<td>'.$ib_comment.'</td>
											<td>'.$acc_owner.'</td>
											<td>'.$INFOupdate_date.'</td>';
									$table_data.= '</tr>';
									}	
										
									
								}
					}else{
						//$table_data.= '<tr><td>No Result Found</td></tr>';
					}
					$table_data.= '</tbody></table>';
						$table_data=str_replace(";","",$table_data);
						$table_data;
						?>
						
						 <script language="javascript">
						 $(document).ready(function(){

				        document.title = 'DAILY SHIPMENT TRACKER';

										$.ajax({
											url:"write_excel_from_html_table.php",
											beforeSend:function(){
												$("#processed_result").html('<h3><i class="fa fa-spinner fa-spin fa-2x" ></i> Loading. Please wait...</h3>');
											},
											success:function(result){
												$("#processed_result").html(result);
											}
											
										})
										});
										</script>
										<?php
										echo str_repeat(' ',1024*64);
										flush();
						$_SESSION[$_SESSION['SESS_MEMBER_ID'].'HTML_TABLE']=$table_data;
						
					}


						?>
						
												
							</div>
						</div>
						
		</div>
	</div>
</div>

			
<?php			
		}
	
}



function tracker_XF_Month_update(){
?>
	<div class="sidebar">

	<ul>

		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>

</div>
<div class="main-area">
	<div class="table-content">
		<form method="post" action="home.php" id="tracker_XF_Month_update_submit">
			<input type="hidden" name="sql" value="tracker_XF_Month_update_submit">

		<div class="headerbar">
			<div style="padding: 1px;" class="navbar">
				<h4>DAILY SHIPMENT TRACKER [XF Month Update]</h4>
			</div>
		</div>



		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading">
				</div>
				<div class="panel-body">
					XF Month
					<input type="text" name="TGT_XF_MONTH" id="TGT_XF_MONTH">
					<button type="button" id="btnupdate">Update</button>

					<textarea class="form-control" required="required"
					 id="orders" rows="5" name="order_id"
					 placeholder="Enter order id(s) in following format: 1001,1002, 1003"></textarea>

				</div>
			</div>

		</div>
	</form>
</div>
</div>
<script type="text/javascript">
	$("document").ready(function(){
		$("body").on("click","#btnupdate",function(){


					
			var my_string = $("#orders").val();
			var spaceCount = (my_string.split(",").length - 1);
			var TGT_XF_MONTH=$("#TGT_XF_MONTH").val();
			if(my_string==""){
				alert("Target Month or Order field can not be blank.");
			}else{
				if(spaceCount>900){
					alert("You have entered "+spaceCount+". More then 900 order is not allowed at a time.");
				}else{
					$("#tracker_XF_Month_update_submit").submit();
				}
			}
		})
	});
</script>
<?php
}


function tracker_XF_Month_update_submit(){
	include "admin/connection.php";

	$TGT_XF_MONTH=$_POST["TGT_XF_MONTH"];
	$order_id=$_POST["order_id"];

	$order_id=rtrim(trim($order_id),",");

	$q="UPDATE d
		set TGT_XF_MONTH='$TGT_XF_MONTH'
		from
		 tbl_delivery_shipment_tracker_info d
		 where d.order_id in($order_id)";

	odbc_exec($conn_db, $q);

	message("Information update Successfully");



}

?>