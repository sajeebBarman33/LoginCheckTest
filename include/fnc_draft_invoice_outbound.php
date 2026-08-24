<?php

if(isset($_GET["token"])&& $_GET["token"]=="get_draft_invice_pending_list"){

	include "../admin/connection.php";

	$sql="SELECT m.*, c.cust_name FROM tbl_draft_inv_master m left outer join tbl_customer c on m.cust_code=c.cust_code where m.status<>'PLANNED' and ob_status is null";
	$r=odbc_exec($conn_db, $sql);

?>
										<table class="table table-condensed table-bordered">
											<thead>
												<tr>
													<th>ID</th>
													<th>DRAFT INVOICE NO</th>
													<th>CUSTOMR CODE</th>
													<th>CUSTOMR NAME</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$rid=0;
												while (odbc_fetch_row($r)) {

													$rid++;

			echo '<tr class="r_row">';
			echo '<td><input type="radio" class="rdo_di_no" id="'.$rid.'" name="rdo_di_no" value="'.odbc_result($r,"di_no" ).'"/>
			'.odbc_result($r,"di_no" ).'
			<input type="hidden" class="draft_inv_no" value="'.odbc_result($r,"draft_inv_no" ).'">
			 </td>
														<td>'.odbc_result($r,"draft_inv_no" ).'</td>
														<td>'.odbc_result($r,"cust_code" ).'</td>
														<td>'.odbc_result($r,"cust_name" ).'</td>
													</tr>';
												}
												?>
											</tbody>
										</table>
	

<?php

	exit;
}

if(isset($_GET["token"]) && $_GET["token"]=="get_packing_list"){

	include "../admin/connection.php";

	$di_no=$_GET["di_no"];

 get_packing_list($conn_db, $di_no);

	exit;
}

function draft_invoice_pending_list(){
	include "admin/connection.php";


	$sql="SELECT m.*, c.cust_name FROM tbl_draft_inv_master m left outer join tbl_customer c on m.cust_code=c.cust_code where m.status<>'PLANNED' and ob_status is null";
	$r=odbc_exec($conn_db, $sql);
	?>
	<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Draft Invoice Pending List for Receive</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="draft_invoice_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Draft Invoice Pending List for Receive
									</div>
									<div class="padded">
										<table class="table table-condensed table-bordered">
											<thead>
												<tr>
													<th>ID</th>
													<th>DRAFT INVOICE NO</th>
													<th>CUSTOMR CODE</th>
													<th>CUSTOMR NAME</th>
													<th colspan="2">ACTION</th>
												</tr>
											</thead>
											<tbody>
												<?php
												while (odbc_fetch_row($r)) {
													echo '<tr>
														<td>'.odbc_result($r,"di_no" ).'</td>
														<td>'.odbc_result($r,"draft_inv_no" ).'</td>
														<td>'.odbc_result($r,"cust_code" ).'</td>
														<td>'.odbc_result($r,"cust_name" ).'</td>
														
														<td>
															<form method="POST" action="home_com.php">
																<input type="hidden" name="sql" value="draft_invoice_receive">
																<input type="hidden" name="di_no" value="'.odbc_result($r,"di_no" ).'">
																<button type="submit" class="btn">Receive</button>
															</form>
															</td>
														<td>
															<a target="_blank" class="btn btn-success" href="home_com.php?m=draft_invouce_print&di_no='.odbc_result($r,"di_no" ).'"><i class="fa fa-print"></i></a>
														</td>
														
													</tr>';
												}
												?>
											</tbody>
										</table>
									</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php
}


function draft_invoice_receive(){

	include "admin/connection.php";


	$di_no=$_POST["di_no"];

	$sql="";

	if(SeekRecord("tbl_draft_inv_master","di_no=$di_no AND isnull(customer_name,'')=''")==true){

	

		
	$sql="SELECT
	m.di_no,
	m.draft_inv_no,
	m.order_number,
	m.amount_for_madrid,
	m.amount_for_canary_islands_las_palmas,
	m.total_amount,
	m.shipment_date,
	m.logistics_data,
	m.master_lc_number,
	m.transfer_lc_number,
	m.invoice_no,
	m.invoice_date,
	m.contract_no,
	m.contract_date,
	m.exp_no,
	m.exp_date,
	m.bl_number,
	m.bl_date,
	m.total_pairs,
	m.total_cartons,
	m.net_weight,
	m.gross_weight,
	m.cbm,
	m.gross_total,
	m.net_total,
	m.total_value_in_words,
	m.status,
	m.user_id,
	m.entry_date,
	m.update_date,
	m.ob_status,
	m.ob_status_date,
	m.ob_user_id,
	m.ob_entry_date,
	m.ob_update_by,
	m.delivery_note_no,
	m.so_no,
	m.cn_adjustment,
	c.supplier,
	c.ship_to,
	c.consignee,
	c.notify,
	c.supplier_no,
	c.department,
	c.center,
	c.packing,
	c.certificates,
	c.free_trade_agreement,
	c.invoice_address,
	c.ordering_customer_notify,
	c.shipping_address,
	c.means_of_transport_and_route,
	c.carriervessel,
	c.proforma_invoice_no,
	c.remarks_2,
	c.vat_no,
	c.REA_no,
	c.booking_no,
	c.transaction_no,
	c.manufacturer,
	c.bill_to,
	c.iban_no,
	c.payment_term,
	c.notify_3rd_party,
	c.eori_no,
	c.cerfificate_of_origin,
	c.notify_2nd_party,
	c.shipping_marks,
	c.purchase_terms,
	c.ncd,
	c.freight_term,
	c.port_of_loading_from,
	c.port_of_destination_to,
	c.final_destination,
	c.currency,
	c.incoterms,
	c.delivery_term,
	c.details_of_payment_terms,
	c.notify_1st_party,
	c.remarks,
	c.lc_number_date_value_bank,
	c.on_account_and_risk_of,
	c.cust_code,
	c.cust_name,
	c.exporter_name,
	c.exporter_address,
	c.docs_title,
	c.country_of_origin,
	c.export_registration_no,
	c.commodity_declaration,
	c.shippers_bank_name_address,
	c.customer_name,
	c.exporter_bank,
	c.export_registration_date




		
		 FROM tbl_draft_inv_master m 
		left outer join [tbl_draft_inv_customer_default] c on m.cust_code=c.cust_code 
		where m.status<>'PLANNED' and m.di_no=$di_no";

}else{
		
	$sql="SELECT m.*, c.cust_name FROM tbl_draft_inv_master m 
	left outer join tbl_customer c on m.cust_code=c.cust_code where m.status<>'PLANNED' and m.di_no=$di_no";


	}

	$r=odbc_exec($conn_db, $sql);



	
$cust_code=odbc_result($r, "cust_code");




		$draft_inv_no=odbc_result($r,"draft_inv_no");
		$exporter_name='APEX FOOTWEAR LIMITED';// odbc_result($r,"exporter_name");
		$exporter_address=' House No. 6, Road No.137, Block-SE(D), Gulshan-1, Dhaka-1212, Bangladesh, Phone: 880 (2) 55044841 (Hunting) Fax: 880 (2) 55044843 e-mail: jalal@apexfootwearltd.com, Factory : Shafipur, Kaliakoir, Gazipur Tel: 06822-51167, 51169, Fax: 880(6822) 51168  e-mail: azam@apexfootwearltd.com';//odbc_result($r,"exporter_address");
		$docs_title=odbc_result($r,"docs_title");
		$manufacturer=odbc_result($r,"manufacturer");
		$supplier=odbc_result($r,"supplier");
		$bill_to=odbc_result($r,"bill_to");
		$ship_to=odbc_result($r,"ship_to");
		$consignee=odbc_result($r,"consignee");
		$notify=odbc_result($r,"notify");
		$supplier_no=odbc_result($r,"supplier_no");
		$department=odbc_result($r,"department");
		$center=odbc_result($r,"center");
		$order_number=odbc_result($r,"order_number");
		$country_of_origin=odbc_result($r,"country_of_origin");
		$packing=odbc_result($r,"packing");
		$cerfificate_of_origin=odbc_result($r,"cerfificate_of_origin");
		$certificates=odbc_result($r,"certificates");
		$amount_for_madrid=odbc_result($r,"amount_for_madrid");
		$amount_for_canary_islands_las_palmas=odbc_result($r,"amount_for_canary_islands_las_palmas");
		$total_amount=odbc_result($r,"total_amount");
		$shipment_date=odbc_result($r,"shipment_date");
		$logistics_data=odbc_result($r,"logistics_data");
		$master_lc_number=odbc_result($r,"master_lc_number");
		$transfer_lc_number=odbc_result($r,"transfer_lc_number");
		$purchase_terms=odbc_result($r,"purchase_terms");
		$free_trade_agreement=odbc_result($r,"free_trade_agreement");
		$invoice_no=odbc_result($r,"invoice_no");
		$invoice_date=odbc_result($r,"invoice_date");
		$export_registration_no=odbc_result($r,"export_registration_no");
		$commodity_declaration=odbc_result($r,"commodity_declaration");
		$iban_no=odbc_result($r,"iban_no");
		$eori_no=odbc_result($r,"eori_no");
		$contract_no=odbc_result($r,"contract_no");
		$contract_date=odbc_result($r,"contract_date");
		$exp_no=odbc_result($r,"exp_no");
		$exp_date=odbc_result($r,"exp_date");
		$shippers_bank_name_address=odbc_result($r,"shippers_bank_name_address");
		$invoice_address=odbc_result($r,"invoice_address");
		$ordering_customer_notify=odbc_result($r,"ordering_customer_notify");
		$shipping_address=odbc_result($r,"shipping_address");
		$details_of_payment_terms=odbc_result($r,"details_of_payment_terms");
		$means_of_transport_and_route=odbc_result($r,"means_of_transport_and_route");
		$port_of_loading_from=odbc_result($r,"port_of_loading_from");
		$port_of_destination_to=odbc_result($r,"port_of_destination_to");
		$final_destination=odbc_result($r,"final_destination");
		$carriervessel=odbc_result($r,"carriervessel");
		$bl_number=odbc_result($r,"bl_number");
		$bl_date=odbc_result($r,"bl_date");
		$payment_term=odbc_result($r,"payment_term");
		$currency=odbc_result($r,"currency");
		$incoterms=odbc_result($r,"incoterms");
		$delivery_term=odbc_result($r,"delivery_term");
		$customer_name=odbc_result($r,"customer_name");
		$notify_1st_party=odbc_result($r,"notify_1st_party");
		$notify_2nd_party=odbc_result($r,"notify_2nd_party");
		$notify_3rd_party=odbc_result($r,"notify_3rd_party");
		$shipping_marks=odbc_result($r,"shipping_marks");
		$total_pairs=odbc_result($r,"total_pairs");
		$total_cartons=odbc_result($r,"total_cartons");
		$net_weight=odbc_result($r,"net_weight");
		$gross_weight=odbc_result($r,"gross_weight");
		$cbm=odbc_result($r,"cbm");
		$proforma_invoice_no=odbc_result($r,"proforma_invoice_no");
		$freight_term=odbc_result($r,"freight_term");
		$gross_total=odbc_result($r,"gross_total");
		$ncd=odbc_result($r,"ncd");
		$cn_adjustment=odbc_result($r,"cn_adjustment");
		$net_total=odbc_result($r,"net_total");
		$total_value_in_words=odbc_result($r,"total_value_in_words");
		$remarks=odbc_result($r,"remarks");
		$remarks_2=odbc_result($r,"remarks_2");
		$di_no=odbc_result($r,"di_no");

	 	$ob_status=odbc_result($r,"ob_status");


	 	$exporter_bank=odbc_result($r,"exporter_bank");
	 	$lc_number_date_value_bank=odbc_result($r,"lc_number_date_value_bank");
	 	$vat_no=odbc_result($r,"vat_no");
	 	$REA_no=odbc_result($r,"REA_no");
	 	$booking_no=odbc_result($r,"booking_no");
	 	$delivery_note_no=odbc_result($r,"delivery_note_no");
	 	$export_registration_date=odbc_result($r,"export_registration_date");
	 	$transaction_no=odbc_result($r,"transaction_no");
	 	$on_account_and_risk_of=odbc_result($r,"on_account_and_risk_of");








	 	$table="View_draft_inv_weight_value_cbm";
	 	if(SeekRecord("tbl_Carton_Dimension","cust_code='$cust_code'")==true)
	 		$table="View_draft_inv_weight_value_cbm_cust";

	 	$q="SELECT * FROM $table WHERE di_no=$di_no";
	 	$c=odbc_exec($conn_db,$q);

	 	$total_cartons=odbc_result($c,"total_carton");
	 	$carton_weight=odbc_result($c,"carton_weight");
	 	$net_weight=odbc_result($c,"net_weight");
	 	$cbm=odbc_result($c,"volume_m3");
	 	
	 	$total_pairs=odbc_result($c, "total_pair");

	 	$gross_weight=$carton_weight+$net_weight;

		$gross_total=odbc_result($c,"value");
		 

	


	?>
	<form method="POST" action="home_com.php">
		<input type="hidden" name="sql" value="draft_invoice_receive_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>" />
		<input type="hidden" name="di_no" id="di_no" value="<?php echo $di_no; ?>" />
		<input type="hidden" name="di_no_chk" value="<?php echo $di_no; ?>" />
		<input type="hidden" name="ob_status" value="blank<?php echo $ob_status; ?>" >
		
		
		<div class="sidebar">

			<ul>

				<li><a href="home.php?m=home"><img alt=""
						src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
					<div style="color: #ACACAC; text-align: center;" id="loading">
						<img src="images/loading_transparent.gif"><br /> loading..
					</div>
				</li>
				<li>
					<button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button>

				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">

				<div class="headerbar">
					<div class="navbar">
					<div class="row">
						<div class="col-md-6">
						<h4>	Draft Invoice No :<span id="draft_inv_no"><?php echo $draft_inv_no; ?></span></h4>
					
						</div>
						<div class="col-md-6 text-right">
						<h4>	Custoemr :<?php echo odbc_result($r,"cust_name") ; ?></h4>
						</div>
						
					</div>
					
					</div>
				</div>

				<div class="container-fluid">
					<div class="row-fluid">
						<div class="widget">
							<div class="padded">



	        	        <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
	                        <li class="active"><a href="#tab1" data-src="tab1" data-toggle="tab">GENERAL</a></li>
	                        <li><a href="#customer_specific" data-src="customer_specific" data-toggle="tab">CUSTOMER INFO</a></li>
	                        <li><a href="#other_details" data-src="other_details" data-toggle="tab">OTHER DETAILS</a></li>
	                        <li><a href="#PACKING_LIST" data-src="PACKING_LIST" data-toggle="tab">PACKING LIST</a></li>
	                       <!--  <li><a href="#SUMMARY" data-src="SUMMARY" data-toggle="tab">SUMMARY</a></li> -->
	                       <?php if($ob_status!=""){
	                       	echo '<li class="pull-right" id="search_pending_draft_inv"><span class="btn btn-link">Receive Another Draft Invoice using current info</span></li>';	
	                       }
	                       ?>
	                    </ul>

	                    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
	              

	                        <div class="tab-pane active" id="tab1">


							<?php 	echo '

	                        		<div class="col-md-3 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										Fixed Field
										</div>
										<div class="padded">
											  <span class="label" for="exporter_name">EXPORTER NAME</span>    <input type="text" class="form-control" name="exporter_name" value="'.$exporter_name.'">  

											   <span class="label" for="exporter_address">EXPORTER ADDRESS</span>    <input type="text" class="form-control" name="exporter_address" value="'.$exporter_address.'">  

											    <span class="label" for="docs_title">DOCS TITLE</span>    <input type="text" class="form-control" name="docs_title" value="'.$docs_title.'"> 

											   <span class="label" for="export_registration_no">EXPORT REGISTRATION NO</span>    <input type="text" class="form-control" name="export_registration_no" value="'.$export_registration_no.'"> 
												<span class="label" for="export_registration_date">EXPORT REGISTRATION DATA</span>    <input type="text" class="form-control" name="export_registration_date" value="'.$export_registration_date.'">


												<span class="label" for="exporter_bank">EXPORTER BANK</span>    <input type="text" class="form-control" name="exporter_bank" value="'.$exporter_bank.'">


												<span class="label" for="lc_number_date_value_bank">LC Info</span>    <input type="text" class="form-control" name="lc_number_date_value_bank" value="'.$lc_number_date_value_bank.'">

   


												<span class="label" for="on_account_and_risk_of">On Account And Risk of</span>    <input type="text" class="form-control" name="on_account_and_risk_of" value="'.$on_account_and_risk_of.'">


											    <span class="label" for="iban_no">IBAN NO</span>    <input type="text" class="form-control" name="iban_no" value="'.$iban_no.'"> 

											    <span class="label" for="iban_no">VAT NO</span>    <input type="text" class="form-control" name="vat_no" value="'.$vat_no.'"> 

											    <span class="label" for="REA_no">REA NO</span>    <input type="text" class="form-control" name="REA_no" value="'.$REA_no.'"> 

											    <span class="label" for="booking_no">BOOKING NO</span>    <input type="text" class="form-control" name="booking_no" value="'.$booking_no.'"> 
<span class="label" for="transaction_no">TRANSACTION NO</span>    <input type="text" class="form-control" name="transaction_no" value="'.$transaction_no.'"> 

											    <span class="label" for="delivery_note_no">DELIVERY NOTE</span>    <input type="text" class="form-control" name="delivery_note_no" value="'.$delivery_note_no.'">  

											   <span class="label" for="eori_no">EORI NO</span>    <input type="text" class="form-control" name="eori_no" value="'.$eori_no.'">  

											   <span class="label" for="purchase_terms">PURCHASE TERMS</span>    <input type="text" class="form-control" name="purchase_terms" value="'.$purchase_terms.'"> 

											   <span class="label" for="free_trade_agreement">FREE TRADE AGREEMENT</span>    <input type="text" class="form-control" name="free_trade_agreement" value="'.$free_trade_agreement.'">  

											    <span class="label" for="country_of_origin">COUNTRY OF ORIGIN</span>    <input type="text" class="form-control" name="country_of_origin" value="'.$country_of_origin.'"> 
										</div>
									</div>
									</div>

								<div class="col-md-3 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										Customer & Notify Party
										</div>
										<div class="padded">
										<div class="form-group">    <span class="label" for="customer_name">CUSTOMER NAME</span>    <input type="text" class="form-control" name="customer_name" value="'.$customer_name.'">  </div>
										<div class="form-group">    <span class="label" for="notify_1st_party">1ST NOTIFY PARTY</span>    <input type="text" class="form-control" name="notify_1st_party" value="'.$notify_1st_party.'">  </div>
										<div class="form-group">    <span class="label" for="notify_2nd_party">2ND NOTIFY PARTY</span>    <input type="text" class="form-control" name="notify_2nd_party" value="'.$notify_2nd_party.'">  </div>
										<div class="form-group">    <span class="label" for="notify_3rd_party">3RD NOTIFY PARTY</span>    <input type="text" class="form-control" name="notify_3rd_party" value="'.$notify_3rd_party.'">  </div>
										<div class="form-group">    <span class="label" for="shipping_marks">SHIPPING MARKS</span>    <textarea type="text" class="form-control" name="shipping_marks">'.$shipping_marks.'</textarea>  </div>
										</div>
									</div>
									</div>

									<div class="col-md-4 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										Amount
										</div>
										<div class="padded">
										
										<span class="label" for="gross_total">GROSS TOTAL</span>   
										 <input type="text" class="form-control text-right" name="gross_total" id="gross_total" value="'.$gross_total.'"> 
										 	   <span class="label" for="ncd">NCD</span> 
											<div class="panel panel-default">
												   <div class="panel-body">
												   <table width=100% class="table-bordered">
												   <tr><th>Discount Type</th><th class="text-center">%</th><th class="text-right">Amount</th></tr>
												   ';
													   $restamt=$gross_total;
													   $ncd=0;
												   $query="SELECT * from [tbl_ob_cust_discount] where cust_code='$cust_code' ORDER BY seq";
													$n=odbc_exec($conn_db,$query);
													while(odbc_fetch_row($n)){
														$ncd_percent=odbc_result($n,'discount_percent');
													if($ncd_percent>0){
														$discount=$restamt*($ncd_percent/100);
														$restamt=$restamt-$discount;
														$ncd=$ncd+$discount;
														echo '<tr><td><input type="hidden" name="discount_type[]" value="'.odbc_result($n,'discount_type').'">'.odbc_result($n,'discount_type').'</td>
														<td class="text-right"><input type="hidden" name="discount_percent[]" value="'.$ncd_percent.'">'.$ncd_percent.'</td>
														<td class="text-right"><input type="hidden" name="discount_amount[]" value="'.$discount.'">'.$discount.'</td></tr>';
													}
													

													}
				
												echo ' 
												<tfooter>
													<tr>
													<th colspan=2>Total NCD & Discount</th>
													<th class="text-right">
													<input type="hidden" class="form-control text-right" name="ncd" id="ncd" value="'.$ncd.'">
													'.$ncd.'
													</th>
													</tr>
												</tfooter>
												</table>
												   </div>
												   
											
						   
											</div>


											 
											
											<div class="panel panel-default">
													<div class="panel-heading">
													<span class="label" for="cn_adjustment">CN ADJUSTMENT</span> <button class="btn btn-mini pull-right" type="button" id="add_row"><i class="fa fa-plus"></i></button>  
													</div>
												   <div class="panel-body">

												   
												   <table width=100% id="draft_inv_cn">
												   <thead>
												   <tr><th>CN Details</th><th>Amount</th><th></th></tr>
												   <thead>';


														$cq="SELECT * from tbl_draft_inv_cerdit_note WHERE di_no=$di_no";
														$cr=odbc_exec($conn_db,$cq);
														while(odbc_fetch_row($cr)){
															echo '<tr>
																<td><input type="text" class="form-control" name="cn_details[]" value="'.odbc_result($cr,"cn_details").'"></td>
																<td><input type="number" step=any class="input-small cn_amount" name="cn_amount[]"  value="'.odbc_result($cr,"cn_amount").'"></td>
																<td><span class="remove_row"><i class="fa fa-times"></i></span>
																</tr>';
														}


											echo '<tr>
												   <td><input type="text" class="form-control" name="cn_details[]"></td>
												   <td><input type="number" step=any class="input-small cn_amount" name="cn_amount[]" value="0"></td>
												   <td><span class="remove_row"><i class="fa fa-times"></i></span>
												   </tr>
												   <tbody>
												   </tbody>
												   </table>
												   </div>
												   <div class="panel-footer">
												   <input type="text" class="form-control text-right" name="cn_adjustment" id="cn_adjustment" value="'.$cn_adjustment.'"> 
												   </div>
						   
											</div>

											<div class="form-group">    <span class="label" for="net_total">NET TOTAL</span>    <input type="text" class="form-control text-right" id="net_total" name="net_total" value="'.$net_total.'">  </div>

											<div class="form-group hide" >    <span class="label" for="total_value_in_words">TOTAL VALUE IN WORDS</span>    <input type="text" class="form-control" name="total_value_in_words" id="total_value_in_words" value="'.$total_value_in_words.'">  </div>
										</div>
									</div>
									</div>

									<div class="col-md-2 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										Pair Carton CBM
										</div>
										<div class="padded">
										<div class="form-group">    <span class="label" for="total_pairs">TOTAL PAIRS</span>    <input type="text" class="form-control" name="total_pairs" value="'.$total_pairs.'">  </div>

										<div class="form-group">    <span class="label" for="total_cartons">TOTAL CARTONS</span>    <input type="text" class="form-control" name="total_cartons" value="'.$total_cartons.'">  </div>

										<div class="form-group">    <span class="label" for="net_weight">NET WEIGHT</span>    <input type="text" class="form-control" name="net_weight" value="'.$net_weight.'">  </div>

										<div class="form-group">    <span class="label" for="gross_weight">GROSS WEIGHT</span>    <input type="text" class="form-control" name="gross_weight" value="'.$gross_weight.'">  </div>

										<div class="form-group">    <span class="label" for="cbm">CBM</span>    <input type="text" class="form-control" name="cbm" value="'.$cbm.'">  </div>

										</div>
									</div>
									</div>';
									?>

	                        </div>

	                        <div class="tab-pane" id="customer_specific">

	                        	<?php echo '

								<div class="row">

									

									<div class="col-md-3 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										ALDO
										</div>
										<div class="padded">

										<div class="form-group">    <span class="label" for="manufacturer">MANUFACTURER</span>    <input type="text" class="form-control" name="manufacturer" value="'.$manufacturer.'">  </div>

										<div class="form-group">    <span class="label" for="supplier">SUPPLIER</span>    <input type="text" class="form-control" name="supplier" value="'.$supplier.'">  </div>

										<div class="form-group">    <span class="label" for="bill_to">BILL TO</span>    <input type="text" class="form-control" name="bill_to" value="'.$bill_to.'">  </div>

										<div class="form-group">    <span class="label" for="ship_to">SHIP TO</span>    <input type="text" class="form-control" name="ship_to" value="'.$ship_to.'">  </div>

										<div class="form-group">    <span class="label" for="consignee">CONSIGNEE</span>    <input type="text" class="form-control" name="consignee" value="'.$consignee.'">  </div>

										<div class="form-group">    <span class="label" for="notify">NOTIFY</span>    <input type="text" class="form-control" name="notify" value="'.$notify.'">  </div>


										</div>
									</div>
									</div>

									<div class="col-md-3 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										LE CORTE
										</div>
										<div class="padded">
											<div class="form-group">    <span class="label" for="department">DEPARTMENT</span>    <input type="text" class="form-control" name="department" value="'.$department.'">  </div>
											<div class="form-group">    <span class="label" for="center">CENTER</span>    <input type="text" class="form-control" name="center" value="'.$center.'">  </div>
											<div class="form-group">    <span class="label" for="cerfificate_of_origin">CERFIFICATE OF ORIGIN</span>    <input type="text" class="form-control" name="cerfificate_of_origin" value="'.$cerfificate_of_origin.'">  </div>
											<div class="form-group">    <span class="label" for="certificates">CERTIFICATES</span>    <input type="text" class="form-control" name="certificates" value="'.$certificates.'">  </div>
											<div class="form-group">    <span class="label" for="packing">PACKING</span>    <input type="text" class="form-control" name="packing" value="'.$packing.'">  </div>


											<div class="form-group">    <span class="label" for="amount_for_madrid">AMOUNT FOR MADRID</span>    <input type="text" class="form-control" name="amount_for_madrid" value="'.$amount_for_madrid.'">  </div>

										<div class="form-group">    <span class="label" for="amount_for_canary_islands_las_palmas">AMOUNT FOR CANARY ISLANDS LAS PALMAS</span>    <input type="text" class="form-control" name="amount_for_canary_islands_las_palmas" value="'.$amount_for_canary_islands_las_palmas.'">  </div>

										<div class="form-group">    <span class="label" for="total_amount">TOTAL AMOUNT</span>    <input type="text" class="form-control" name="total_amount" value="'.$total_amount.'">  </div>


								
										</div>
									</div>
									</div>

									<div class="col-md-3 col-xm-12">
									<div class="widget">
										<div class="widget-title">
										ZLABEL
										</div>
										<div class="padded">
											<div class="form-group">    <span class="label" for="shippers_bank_name_address">SHIPPERS BANK NAME ADDRESS</span>    <input type="text" class="form-control" name="shippers_bank_name_address" value="'.$shippers_bank_name_address.'">  </div>
										<div class="form-group">    <span class="label" for="invoice_address">INVOICE ADDRESS</span>    <input type="text" class="form-control" name="invoice_address" value="'.$invoice_address.'">  </div>
										<div class="form-group">    <span class="label" for="ordering_customer_notify">ORDERING CUSTOMER NOTIFY</span>    <input type="text" class="form-control" name="ordering_customer_notify" value="'.$ordering_customer_notify.'">  </div>
										<div class="form-group">    <span class="label" for="shipping_address">SHIPPING ADDRESS</span>    <input type="text" class="form-control" name="shipping_address" value="'.$shipping_address.'">  </div>

										</div>
									</div>
									</div>
									';

									?>

								</div>
							</div>


	                        <div class="tab-pane" id="other_details">

	                        	<?php echo '

								<div class="row">

										<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="supplier_no">SUPPLIER NO</span>    <input type="text" class="form-control" name="supplier_no" value="'.$supplier_no.'">  
											</div>
										</div>
										<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="order_number">ORDER NUMBER</span>    <input type="text" class="form-control" name="order_number" value="'.$order_number.'">  
											</div>
										</div>
										<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="shipment_date">SHIPMENT DATE</span>    <input type="text" class="form-control datepicker" name="shipment_date" value="'.$shipment_date.'">  
											</div>
										</div>
										<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="logistics_data">LOGISTICS DATA</span>    <input type="text" class="form-control" name="logistics_data" value="'.$logistics_data.'">  
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="master_lc_number">MASTER LC NUMBER</span>    <input type="text" class="form-control" name="master_lc_number" value="'.$master_lc_number.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="transfer_lc_number">TRANSFER LC NUMBER</span>    <input type="text" class="form-control" name="transfer_lc_number" value="'.$transfer_lc_number.'">  </div></div><div class="col-md-3 col-xm-12">
											
											<div class="form-group">    <span class="label" for="invoice_no">INVOICE NO</span>    <input type="text" class="form-control" name="invoice_no" value="'.$invoice_no.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="invoice_date">INVOICE DATE</span>    <input type="text" class="form-control datepicker" name="invoice_date" value="'.$invoice_date.'">  </div></div>
									</div>
									<div class="row">
									


											<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="commodity_declaration">COMMODITY DECLARATION</span>    <input type="text" class="form-control" name="commodity_declaration" value="'.$commodity_declaration.'">  </div></div><div class="col-md-3 col-xm-12">
											

											<div class="form-group">    <span class="label" for="contract_no">CONTRACT NO</span>    <input type="text" class="form-control" name="contract_no" value="'.$contract_no.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="contract_date">CONTRACT DATE</span>    <input type="text" class="form-control datepicker" name="contract_date" value="'.$contract_date.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="exp_no">EXP NO</span>    <input type="text" class="form-control" name="exp_no" value="'.$exp_no.'">  </div></div>

									</div>
									<div class="row">
									


											<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="exp_date">EXP DATE</span>    <input type="text" class="form-control datepicker" name="exp_date" value="'.$exp_date.'">  </div></div><div class="col-md-3 col-xm-12">
											
											<div class="form-group">    <span class="label" for="details_of_payment_terms">DETAILS OF PAYMENT TERMS</span>    <input type="text" class="form-control" name="details_of_payment_terms" value="'.$details_of_payment_terms.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="means_of_transport_and_route">MEANS OF TRANSPORT AND ROUTE</span>    <input type="text" class="form-control" name="means_of_transport_and_route" value="'.$means_of_transport_and_route.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="port_of_loading_from">PORT OF LOADING FROM</span>    <input type="text" class="form-control" name="port_of_loading_from" value="'.$port_of_loading_from.'">  </div>
											</div>
									</div>
									<div class="row">
									
										<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="port_of_destination_to">PORT OF DESTINATION TO</span>    <input type="text" class="form-control" name="port_of_destination_to" value="'.$port_of_destination_to.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="final_destination">FINAL DESTINATION</span>    <input type="text" class="form-control" name="final_destination" value="'.$final_destination.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="carriervessel">CARRIERVESSEL</span>    <input type="text" class="form-control" name="carriervessel" value="'.$carriervessel.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="bl_number">BL NUMBER</span>    <input type="text" class="form-control" name="bl_number" value="'.$bl_number.'">  </div></div>
									</div>
									<div class="row">
									


											<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="bl_date">BL DATE</span>    <input type="text" class="form-control datepicker" name="bl_date" value="'.$bl_date.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="payment_term">PAYMENT TERM</span>    <input type="text" class="form-control" name="payment_term" value="'.$payment_term.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="currency">CURRENCY</span>    <input type="text" class="form-control" name="currency" value="'.$currency.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="incoterms">INCOTERMS</span>    <input type="text" class="form-control" name="incoterms" value="'.$incoterms.'">  </div></div>
										</div>
									<div class="row">
									

											<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="delivery_term">DELIVERY TERM</span>    <input type="text" class="form-control" name="delivery_term" value="'.$delivery_term.'">  </div></div><div class="col-md-3 col-xm-12">

											<div class="form-group">    <span class="label" for="proforma_invoice_no">PROFORMA INVOICE NO</span>    <input type="text" class="form-control" name="proforma_invoice_no" value="'.$proforma_invoice_no.'">  </div></div><div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="freight_term">FREIGHT TERM</span>    <input type="text" class="form-control" name="freight_term" value="'.$freight_term.'">  </div></div><div class="col-md-3 col-xm-12">

											<div class="form-group">    <span class="label" for="remarks">REMARKS</span>    <textarea type="text" class="form-control" name="remarks">'.$remarks.'</textarea>  </div></div>

										</div>
									<div class="row">
									


											<div class="col-md-3 col-xm-12">
											<div class="form-group">    <span class="label" for="remarks_2">REMARKS 2</span>    <textarea type="text" class="form-control" name="remarks_2">'.$remarks_2.'</textarea>  </div></div>

									</div>';

									?>

							</div>


	                        <div class="tab-pane" id="PACKING_LIST">

	                        		<?php get_packing_list($conn_db,$di_no); ?>


	                        </div>




						</div>
					</div>
				</div>



	                        	 <div id="win_draft_inv_search_result" style="display:none">

							        <div class="row form-group">
							            <div class="col-sm-12" style=" vertical-align: middle;">
							                <div class="text-center msg" style=" vertical-align: middle;">
							                </div>
							                <div id="data_draft_inv_search_result" style="height: 400px; width=100% overflow: scroll; "></div>

							            </div>
							        </div>
							    </div>






	</form>




<script>



    	$("document").ready(function(){

    						var rdo_di_no = '';
							var rdo_div_no='';


							/* On radio button click get article and revision Start*/

							$('body').on('click','#add_row',function(){

											var row='<tr>'
												   +'<td><input type="text" class="form-control" name="cn_details[]"></td>'
												   +'<td><input type="number" step=any class="input-small cn_amount" name="cn_amount[]" value="0"></td>'
												   +'<td><span class="remove_row"><i class="fa fa-times"></i></span></td>'
												   +'</tr>';

											$("#draft_inv_cn").append(row);											
							});

							$('body').on('click','.remove_row',function(){
								$(this).closest("tr").remove();
								net_amount_calculation();
							});

							$('body').on('change','.cn_amount',function(){
								
								net_amount_calculation();
							});

							net_amount_calculation();



							function net_amount_calculation(){
								var cn_amt=0;
								$(".cn_amount").each(function(){
									var amt=$(this).val();
									amt= parseFloat(amt);
									console.log(amt);

									if(amt=="")
									amt=0;

									cn_amt=cn_amt+amt;
								});

								$("#cn_adjustment").val(cn_amt);
								

								var gross_total=$("#gross_total").val();
								var ncd=$("#ncd").val();



								var net_amount=gross_total-ncd-cn_amt;
								
								$("#net_total").val(net_amount);
								

							}


							


							

							$('body').on('change', '.rdo_di_no', function () {

							    if ($(this).is(':checked')) {
							        var radio_id = $(this).attr('id');
							        rdo_di_no = $(this).val();
							        rdo_div_no=$(this).closest("tr").find(".draft_inv_no").val();


							    }
							});


    						$('body').on('click', '#search_pending_draft_inv', function () {
    			
                                    $.ajax({
                                        url: "include/fnc_draft_invoice_outbound.php",
                                        data:{"token":"get_draft_invice_pending_list"},
                                        beforeSend: function () {
                                            $('#win_draft_inv_search_result').dialog({
                                                modal: true,
                                                width: 900,
                                                height: 'auto',
                                                title: "Click on Edit for Edit Mode.."});

                                            $('.msg').fadeIn();
                                            $('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');

                                        },
                                        success: function (data) {
                                            $('.msg').fadeOut();

                                            $('#win_draft_inv_search_result').dialog({
                                                buttons: {
                                                    "Ok": function () {

                                                        if ($('.rdo_di_no').is(':checked')) {
                                                        
                                                            $('.clr').val('');

                                                            $.ajax({
                                                                url: "include/fnc_draft_invoice_outbound.php",
                                                                type: 'get',
                                                                data: {token:"get_packing_listget_packing_list",di_no: rdo_di_no},
                                                                beforeSend: function () {
                                                                    $('#PACKING_LIST').html('<i class="fa fa-spinner"></i>Loading....');
                                                                },
                                                                success: function (result) {
                                                                	
                                                                    $('#PACKING_LIST').html(result);
                                                                    $('#di_no').val(rdo_di_no);
                                                                    $('#draft_inv_no').html(rdo_div_no);
                                                                }

                                                            });

                                                            $(this).dialog("close");
                                                        } else {
                                                            alert("Please any one combination first..");
                                                        }
                                                    },
                                                    "Back": function () {
                                                        $("#bom_search_form").dialog("open");

                                                        $(this).dialog("close");

                                                    }
                                                }
                                            });

                                            $('#data_draft_inv_search_result').html(data);

                                        },
                                        error: function () {
                                            $('.msg').html("data loading error");
                                        }
                                    });
            				});


		});
</script>







	<?php

}

function get_packing_list($conn_db, $di_no){
	
$cust_code=ReturnFieldValue("tbl_draft_inv_master","di_no=$di_no","cust_code");


	?>

	                        	<div class="panel panel-default">
	                        		<div class="panel-body">
	                        			
	                        		<table class="table table-bordered table-condensed">
	                        			<thead>
	                        				<tr>
	                        				<th>Shop Order</th>
	                        				<th>Code</th>
	                        				<th>Seq</th>
	                        				<th>PPC</th>
	                        				<th>Carton</th>
	                        				<?php 
	                        					for($i=31;$i<=48;$i++){
	                        						echo '<th>'.$i.'</th>';
	                        					}
	                        				?>
	                        				<th>Total Qty</th>
	                        				</tr>
	                        			</thead>
	                        			<tbody id="assort_break">
	                        				<?php

	                        				$total_pair=0;

	

											$sql="SELECT * FROM  tbl_draft_inv_packing_list WHERE di_no=$di_no";
												$pl=odbc_exec($conn_db, $sql);

												while (odbc_fetch_row($pl)) {
													$pl_shop_order_no=odbc_result($pl,"pl_shop_order_no");
													$pl_ass_code=odbc_result($pl,"pl_ass_code");
													$pl_ass_seq=odbc_result($pl,"pl_ass_seq");
													$ppc=odbc_result($pl,"ppc");
													
													$carton=odbc_result($pl,"carton");
													$total=odbc_result($pl,"total");

													$total_pair=$total_pair+$total;

													$color="";
													//$color=' style="background-color:#ffff00"';
			     									
														echo '<tr>';
														echo '
														<td>'.$pl_shop_order_no.'</td>
														<td>'.$pl_ass_code.'</td>
														<td>'.$pl_ass_seq.'</td>
														<td '.$color.'> '.$ppc.'</td>
														<td '.$color.'>'.$carton.'</td>
														';

														for($i=31;$i<=48;$i++){
															$val=odbc_result($pl,"pl_".$i);
															$color="";
															if($val>0){
			     												//$color=' style="background-color:#ffff00"';
			     												echo '<td '.$color.'>'.$val.'</td>';
															}else{
															echo '<td '.$color.'></td>';	
															}

			                        						


			                        					}

			                        					//$color=' style="background-color:#ffff00"';
														echo '
														<td '.$color.'>'.$total.'</td>
														';
														
														echo '</tr>';
												}


	                        				?>
	                        			</tbody>
	                        		</table>
	                        		
	                        		<div class="col-md-3 col-xm-12">
	                        		<?php
									
									$tbl="view_draft_invoice_cbm";
									if(SeekRecord("tbl_Carton_Dimension","cust_code='$cust_code'")==true)
										$tbl="view_draft_invoice_cbm_cust";
	
	                        		$sqlc="SELECT * FROM $tbl WHERE di_no=$di_no";
	                        		$c=odbc_exec($conn_db, $sqlc);


	                        		$no_of_carton=0;
	                        		$sum_net_weight=0;
	                        		$sum_gross_weigth=0;

	                        		$carton_measure="";


	                        		while (odbc_fetch_row($c)) {
	                        			$UOM=odbc_result($c,"UOM");
	                        			$ctn=odbc_result($c,"carton");
	                        			$ctn_weight=odbc_result($c,"CARTON_WEIGHT");
	                        			$art_weight=odbc_result($c,"article_weight");


	                        			$no_of_carton=$no_of_carton+$ctn;
	                        			$sum_net_weight=$sum_net_weight+($ctn*$art_weight);
	                        			$sum_gross_weigth=$sum_gross_weigth+($sum_net_weight+$ctn_weight);



	                        			$carton_measure.="<tr><td>". odbc_result($c,"LENGTH"). " ".$UOM." X ".
	                        				 odbc_result($c,"WIDTH"). " ".$UOM." X ".
	                        				 odbc_result($c,"HIGHT"). " ".$UOM."</td><td> = ".
	                        				 odbc_result($c,"carton")."</td></tr>";
	                        		}


	                        		echo '<table class="table table-bordered table-condensed">';
	                        		echo "<tr><th>TOTAL CARTON </th><td>:".$no_of_carton;
	                        		echo "</td></tr><tr><th>TOTAL PAIR  </th><td>:".$total_pair;
	                        		echo "</td></tr><tr><th>NET WEIGHT  </th><td>:".$sum_net_weight;
	                        		echo "</td></tr><tr><th>GROSS WEIGHT  </th><td>:".$sum_gross_weigth;
	                        		echo "</td></tr><tr><th>CARTON MEASUREMENT </th><th>CARTON";
	                        		echo "</th></tr>";

	                        		echo $carton_measure;

	                        		echo "</table>";
	                        		
	                        		
	                        		?>
	                        	</div>
	                        	</div>





	                        	<?php

}



function draft_invoice_receive_submit(){

	

	include "admin/connection.php";

	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$update_date=date("Y-m-d H:i:s");

	$di_no=$_POST["di_no"];
	$di_no_chk=$_POST["di_no_chk"];

	$exporter_name=$_POST["exporter_name"];
	$exporter_address=$_POST["exporter_address"];
	$docs_title=$_POST["docs_title"];
	$manufacturer=$_POST["manufacturer"];
	$supplier=$_POST["supplier"];
	$bill_to=$_POST["bill_to"];
	$ship_to=$_POST["ship_to"];
	$consignee=$_POST["consignee"];
	$notify=$_POST["notify"];
	$supplier_no=$_POST["supplier_no"];
	$department=$_POST["department"];
	$center=$_POST["center"];
	$order_number=$_POST["order_number"];
	$country_of_origin=$_POST["country_of_origin"];
	$packing=$_POST["packing"];
	$cerfificate_of_origin=$_POST["cerfificate_of_origin"];
	$certificates=$_POST["certificates"];
	$amount_for_madrid=$_POST["amount_for_madrid"];
	$amount_for_canary_islands_las_palmas=$_POST["amount_for_canary_islands_las_palmas"];
	$total_amount=$_POST["total_amount"];
	$shipment_date=$_POST["shipment_date"];
	$logistics_data=$_POST["logistics_data"];
	$master_lc_number=$_POST["master_lc_number"];
	$transfer_lc_number=$_POST["transfer_lc_number"];
	$purchase_terms=$_POST["purchase_terms"];
	$free_trade_agreement=$_POST["free_trade_agreement"];
	$invoice_no=$_POST["invoice_no"];
	$invoice_date=$_POST["invoice_date"];
	$export_registration_no=$_POST["export_registration_no"];
	$commodity_declaration=$_POST["commodity_declaration"];
	$iban_no=$_POST["iban_no"];
	$eori_no=$_POST["eori_no"];
	$contract_no=$_POST["contract_no"];
	$contract_date=$_POST["contract_date"];
	$exp_no=$_POST["exp_no"];
	$exp_date=$_POST["exp_date"];
	$shippers_bank_name_address=$_POST["shippers_bank_name_address"];
	$invoice_address=$_POST["invoice_address"];
	$ordering_customer_notify=$_POST["ordering_customer_notify"];
	$shipping_address=$_POST["shipping_address"];
	$details_of_payment_terms=$_POST["details_of_payment_terms"];
	$means_of_transport_and_route=$_POST["means_of_transport_and_route"];
	$port_of_loading_from=$_POST["port_of_loading_from"];
	$port_of_destination_to=$_POST["port_of_destination_to"];
	$final_destination=$_POST["final_destination"];
	$carriervessel=$_POST["carriervessel"];
	$bl_number=$_POST["bl_number"];
	$bl_date=$_POST["bl_date"];
	$payment_term=$_POST["payment_term"];
	$currency=$_POST["currency"];
	$incoterms=$_POST["incoterms"];
	$delivery_term=$_POST["delivery_term"];
	$customer_name=$_POST["customer_name"];
	$notify_1st_party=$_POST["notify_1st_party"];
	$notify_2nd_party=$_POST["notify_2nd_party"];
	$notify_3rd_party=$_POST["notify_3rd_party"];
	$shipping_marks=$_POST["shipping_marks"];
	$total_pairs=$_POST["total_pairs"];
	$total_cartons=$_POST["total_cartons"];
	$net_weight=$_POST["net_weight"];
	$gross_weight=$_POST["gross_weight"];
	$cbm=$_POST["cbm"];
	$proforma_invoice_no=$_POST["proforma_invoice_no"];
	$freight_term=$_POST["freight_term"];
	$gross_total=$_POST["gross_total"];
	$ncd=$_POST["ncd"];
	$cn_adjustment=$_POST["cn_adjustment"];
	$net_total=$_POST["net_total"];
	$total_value_in_words=$_POST["total_value_in_words"];
	$remarks=$_POST["remarks"];
	$remarks_2=$_POST["remarks_2"];

	$ob_status=$_POST["ob_status"];



	 	$exporter_bank=$_POST["exporter_bank"];
	 	$lc_number_date_value_bank=$_POST["lc_number_date_value_bank"];
	 	$vat_no=$_POST["vat_no"];
	 	$REA_no=$_POST["REA_no"];
	 	$booking_no=$_POST["booking_no"];
	 	$delivery_note_no=$_POST["delivery_note_no"];
	 	$export_registration_date=$_POST["export_registration_date"];
	 	$transaction_no=$_POST["transaction_no"];
	 	$on_account_and_risk_of=$_POST["on_account_and_risk_of"];







	$receive_fields="";
	if(($di_no==$di_no_chk)&&($ob_status=="blank") ){
		
		$receive_fields=",
			ob_status='RECEIVED',
			ob_status_date='$update_date',
			ob_user_id='$user_id',
			ob_entry_date='$update_date'	
			";
	}else{
		$receive_fields=",ob_update_by='$user_id $update_date'";
	}


	$sql="UPDATE tbl_draft_inv_master
		SET exporter_name='$exporter_name',
	exporter_address='$exporter_address',
	docs_title='$docs_title',
	manufacturer='$manufacturer',
	supplier='$supplier',
	bill_to='$bill_to',
	ship_to='$ship_to',
	consignee='$consignee',
	notify='$notify',
	supplier_no='$supplier_no',
	department='$department',
	center='$center',
	order_number='$order_number',
	country_of_origin='$country_of_origin',
	packing='$packing',
	cerfificate_of_origin='$cerfificate_of_origin',
	certificates='$certificates',
	amount_for_madrid='$amount_for_madrid',
	amount_for_canary_islands_las_palmas='$amount_for_canary_islands_las_palmas',
	total_amount='$total_amount',
	shipment_date='$shipment_date',
	logistics_data='$logistics_data',
	master_lc_number='$master_lc_number',
	transfer_lc_number='$transfer_lc_number',
	purchase_terms='$purchase_terms',
	free_trade_agreement='$free_trade_agreement',
	invoice_no='$invoice_no',
	invoice_date='$invoice_date',
	export_registration_no='$export_registration_no',
	commodity_declaration='$commodity_declaration',
	iban_no='$iban_no',
	eori_no='$eori_no',
	contract_no='$contract_no',
	contract_date='$contract_date',
	exp_no='$exp_no',
	exp_date='$exp_date',
	shippers_bank_name_address='$shippers_bank_name_address',
	invoice_address='$invoice_address',
	ordering_customer_notify='$ordering_customer_notify',
	shipping_address='$shipping_address',
	details_of_payment_terms='$details_of_payment_terms',
	means_of_transport_and_route='$means_of_transport_and_route',
	port_of_loading_from='$port_of_loading_from',
	port_of_destination_to='$port_of_destination_to',
	final_destination='$final_destination',
	carriervessel='$carriervessel',
	bl_number='$bl_number',
	bl_date='$bl_date',
	payment_term='$payment_term',
	currency='$currency',
	incoterms='$incoterms',
	delivery_term='$delivery_term',
	customer_name='$customer_name',
	notify_1st_party='$notify_1st_party',
	notify_2nd_party='$notify_2nd_party',
	notify_3rd_party='$notify_3rd_party',
	shipping_marks='$shipping_marks',
	total_pairs='$total_pairs',
	total_cartons='$total_cartons',
	net_weight='$net_weight',
	gross_weight='$gross_weight',
	cbm='$cbm',
	proforma_invoice_no='$proforma_invoice_no',
	freight_term='$freight_term',
	gross_total='$gross_total',
	ncd='$ncd',
	cn_adjustment='$cn_adjustment',
	net_total='$net_total',
	total_value_in_words='$total_value_in_words',
	remarks='$remarks',
	remarks_2='$remarks_2',

	exporter_bank='$exporter_bank',
	lc_number_date_value_bank='$lc_number_date_value_bank',
	vat_no='$vat_no',
	REA_no='$REA_no',
	booking_no='$booking_no',
	delivery_note_no='$delivery_note_no',
	export_registration_date='$export_registration_date',
	transaction_no='$transaction_no',
	on_account_and_risk_of='$on_account_and_risk_of'
	
	$receive_fields

	WHERE di_no=$di_no;
	";

	odbc_exec($conn_db, $sql);

	odbc_exec($conn_db,"DELETE FROM tbl_draft_inv_cerdit_note WHERE di_no=$di_no");


	if(isset($_POST["cn_details"])){
		foreach($_POST["cn_details"] as $key=>$cn_details){

			$cn_amount=$_POST["cn_amount"][$key];
			if($cn_amount>0){
			$q="INSERT INTO tbl_draft_inv_cerdit_note (di_no,cn_details,cn_amount) VALUES($di_no,'$cn_details',$cn_amount)";
			odbc_exec($conn_db,$q);	
			}
			

		}
	}


	odbc_exec($conn_db,"DELETE FROM tbl_draft_inv_discount WHERE di_no=$di_no");

	if(isset($_POST["discount_type"])){
		foreach($_POST["discount_type"] as $key=>$discount_type){

			$discount_percent=$_POST["discount_percent"][$key];
			$discount_amount=$_POST["discount_amount"][$key];
			if($discount_amount>0){
			$q="INSERT INTO tbl_draft_inv_discount (di_no,discount_type,discount_percent,discount_amount) VALUES($di_no,'$discount_type',$discount_percent,$discount_amount)";
			odbc_exec($conn_db,$q);
			}
			
		}
	}


	draft_invoice_pending_list();

}


function ob_draft_invoice_search(){
	?>
	<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Received Draft Invoice Search</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-4">
							<form method="post" action="home_com.php">
								<input type="hidden" name="sql" value="ob_draft_invoice_search_submit">
									
								<div class="widget">
									<div class="widget-title">
										Received Draft Invoice Search
									</div>
									<div class="padded">
										<span class="label">DI NO</span>
										<input type="text" name="di_no" class="form-control">

										<span class="label">Draft Invoice No</span>
										<input type="text" name="draft_inv_no" class="form-control">

										<span class="label">Invoice No</span>
										<input type="text" name="invoice_no" class="form-control">
									</div>
								<div class="panel-footer">
									<button type="submit" class="btn">Search</button>
								</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php
}


function ob_draft_invoice_search_submit(){

	$di_no=$_POST["di_no"];
	$draft_inv_no=$_POST["draft_inv_no"];

$invoice_no=$_POST["invoice_no"];

	$condition="";

	if($di_no!="")
		$condition.="AND m.di_no=$di_no ";

	if($draft_inv_no!=""){
		$condition.="AND m.draft_inv_no='$draft_inv_no' ";		
	}
if($invoice_no!=""){
		$condition.="AND m.invoice_no='$invoice_no' ";		
	}

	include "admin/connection.php";


	 $sql="SELECT m.*, c.cust_name FROM tbl_draft_inv_master m left outer join tbl_customer c on m.cust_code=c.cust_code where m.status<>'PLANNED' and ob_status is not null ". $condition;
	$r=odbc_exec($conn_db, $sql);
	?>
	<div class="sidebar">
			<ul>
				<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li style="text-align: center;"><button type="submit" class="btn btn-link"><i class="fa fa-save fa-2x"></i></button></li>
				<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
				<div id="load" class="table-responsive"></div>
			</ul>
		</div>
		
		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
					<h4>Received Draft Invoice Search Result</h4>
				</div>
				<div class="container">
					<div class="row">
						<div class="col-md-12">
								<div class="widget">
									<div class="widget-title">
										Received Draft Invoice Search Result
									</div>
									<div class="padded">
										<table class="table table-condensed table-bordered">
											<thead>
												<tr>
													<th>ID</th>
													<th>DRAFT INVOICE NO</th>
													<th>CUSTOMR CODE</th>
													<th>CUSTOMR NAME</th>
													<th colspan="2">ACTION</th>
												</tr>
											</thead>
											<tbody>
												<?php
												while (odbc_fetch_row($r)) {
													echo '<tr>
														<td>'.odbc_result($r,"di_no" ).'</td>
														<td>'.odbc_result($r,"draft_inv_no" ).'</td>
														<td>'.odbc_result($r,"cust_code" ).'</td>
														<td>'.odbc_result($r,"cust_name" ).'</td>
														
														<td>
															<form method="POST" action="home_com.php">
																<input type="hidden" name="sql" value="draft_invoice_receive">
																<input type="hidden" name="di_no" value="'.odbc_result($r,"di_no" ).'">
																<button type="submit" class="btn"><i class="fa fa-edit"></i></button>
															</form>
															</td>
														<td>
															<a target="_blank" class="btn btn-success" href="home_com.php?m=draft_invouce_print&di_no='.odbc_result($r,"di_no" ).'"><i class="fa fa-print"></i></a>
														</td>
														
													</tr>';
												}
												?>
											</tbody>
										</table>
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


