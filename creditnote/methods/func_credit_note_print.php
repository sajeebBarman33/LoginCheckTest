<?php
function cn_credit_note_list_for_print() {
	include ('../admin/connection.php');
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	$SESS_AREA = $_SESSION ['SESS_AREA'];
	if ($SESS_AREA == 'IM') {
		$sql = "select * from tbl_cn_credit_note_master where cn_status not in(0,1,2,4,7) AND user_id='$user_id' ";
	} else {
		$sql = "select * from tbl_cn_credit_note_master where cn_status not in(0,1,2,4,7) ";
	}
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List For Print</h2>

			<div class="box-icon">
						<a class="btn-close"><i class="fa fa-times"></i></a>
					</div><!--box-icon-->
		</div>
		<div class="box-content table-responsive">
		<table class="table table-condensed" id="cn_list_for_release">
			<thead>
				<tr>
					<th>CN No.</th>
					<th>Customer </th>
					<th>Season </th>
					<th>CN Type</th>
					<th>Discount Amount</th>
					<th>Release</th>
				</tr>
			</thead>
			<tbody>';
	while ( odbc_fetch_row ( $rs ) ) {
		$cn_type = odbc_result ( $rs, "cn_type" );
		$cn_no = odbc_result ( $rs, "cn_no" );
		echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
		echo '<tr>
					<td>' . $cn_no . '</td>
					<td>' . odbc_result ( $rs, "cust_code" ) . '</td>
					<td>' . odbc_result ( $rs, "season" ) . '</td>
					<td>' . $cn_type . '</td>
					<td>' . round ( odbc_result ( $rs, "total_discount" ), 2 ) . '</td>
					<td><a class="cn_details" target="__blank" id="' . $cn_no . '" href="?token=' . md5 ( "cn_print" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '&cn_type=' . md5 ( $cn_type ) . '"><i class=" fa  fa-arrow-right" ></i></a></td>
					
				</tr>';
	}
	
	echo '
			</tbody>
		</table>
		</div>
	</div>
';
}
function cn_print($cn_no, $cn_type) {
	$delay_discount = md5 ( 'DELAY DISCOUNT' );
	$qc_discount = md5 ( 'QUALITY DISCOUNT' );
	$qc_ncd_discount = md5 ( 'QUALITY NCD DISCOUNT' );
	$charge = md5 ( 'CHARGE' );
	
	switch ($cn_type) {
		
		CASE $delay_discount :
			$filename = "cr_discount_cn";
			BREAK;
		
		CASE $qc_discount :
			$filename = "cr_discount_cn_qc";
			BREAK;
		
		CASE $qc_ncd_discount :
			$filename = "cr_discount_cn_qc_ncd";
			BREAK;
			
		CASE $charge :
			$filename = "cr_charge";
			BREAK;
	}
		
		$query = "	SELECT tbl_cn_credit_note_details.cn_no, tbl_customer.apex_code, tbl_cn_credit_note_master.season,
				tbl_cn_credit_note_master.cn_no, tbl_customer.cust_code, tbl_customer.cust_name, tbl_customer.cust_address,
				tbl_customer.cust_contact, tbl_cn_credit_note_details.shop_order_no, tbl_cn_credit_note_details.cust_item_no,
				tbl_cn_credit_note_details.apex_sales_part, tbl_cn_credit_note_details.last, tbl_cn_credit_note_details.price,
				tbl_cn_credit_note_details.quantity, tbl_cn_credit_note_details.amount, tbl_cn_credit_note_details.c_discount,
				tbl_cn_credit_note_details.discount_p, tbl_cn_credit_note_details.ex_factory_date,
				tbl_cn_credit_note_details.discount_val, tbl_cn_credit_note_master.cn_type, tbl_cn_credit_note_details.cust_po_date,
				tbl_order.cust_po_no
			 FROM {oj ((tbl_cn_credit_note_master tbl_cn_credit_note_master 
			 RIGHT OUTER JOIN tbl_cn_credit_note_details tbl_cn_credit_note_details 
			 ON tbl_cn_credit_note_master.cn_no=tbl_cn_credit_note_details.cn_no) 
			 LEFT OUTER JOIN tbl_customer tbl_customer 
			 ON tbl_cn_credit_note_master.cust_code=tbl_customer.cust_code) 
			 INNER JOIN tbl_order tbl_order 
			 ON tbl_cn_credit_note_details.shop_order_no=tbl_order.shop_order_no}
			 WHERE tbl_cn_credit_note_details.cn_no=$cn_no 
			 ORDER BY tbl_cn_credit_note_details.cn_no";
	
	$title = "";
	$daterange = "";
	
	cn_crystalreport ( $filename, $query, $title, $daterange );
}
function cn_crystalreport($filename, $query, $title, $daterange) {
	$b = $filename;
	$username = $_SESSION ['SESS_NAME'];
	$pdf_file = $b . "_" . $_SESSION ['SESS_MEMBER_ID'];
	
	$t = $title;
	
	$companyName = "Apex Footwear Limited.";
	$address = "House # 6, Lane # 137, Gulshan 1, Dhaka.";
	
	$my_report = "";
	$my_pdf = "";
	$my_report = getcwd () . "\\crystal\\" . $b . ".rpt"; // rpt source file
	$my_pdf = getcwd () . "\\temp\\" . $pdf_file . ".pdf"; // RPT export to pdf file
	
	$filename = "temp/" . $pdf_file . ".pdf";
	if (file_exists ( $filename )) {
		unlink ( $filename );
	}
	/*
	 * $OBJ="CrystalReports115.ObjectFactory.1";
	 * $ObjectFactory= new COM($OBJ) or die ("Error on load"); // call COM port
	 * $crapp = $ObjectFactory-> CreateObject("CrystalDesignRunTime.Application"); // create an instance for Crystal
	 * $creport = $crapp->OpenReport($my_report, 1); // call rpt report
	 */
	
	$creport = new com ( "CrystalRuntime.Application.11" ) or die ( "cannot load cr com" );
	
	$creport = $creport->OpenReport ( $my_report, 1 );
	
	$DSNName = "odbc_afldb";
	$creport->DiscardSavedData;
	$creport->Database->Tables ( 1 )->SetLogOnInfo ( $DSNName, "AFLDB", "sa", "admin@123" );
	
	$Query = $query;
	
	$creport->EnableParameterPrompting = 0;
	$creport->SQLQueryString = $Query;
	
	$field = $creport->ParameterFields ( 1 );
	$res = @$field->SetCurrentValue ( $companyName );
	
	$field2 = $creport->ParameterFields ( 2 );
	$res = @$field2->SetCurrentValue ( $address );
	
	$field3 = $creport->ParameterFields ( 3 );
	$res = @$field3->SetCurrentValue ( $t );
	
	$field4 = $creport->ParameterFields ( 4 );
	$res = @$field4->SetCurrentValue ( $daterange );
	
	$field5 = $creport->ParameterFields ( 5 );
	$res = @$field5->SetCurrentValue ( $username );
	
	$creport->ReadRecords ();
	$creport->ExportOptions->DiskFileName = $my_pdf; // export to pdf
	$creport->ExportOptions->PDFExportAllPages = true;
	$creport->ExportOptions->DestinationType = 1; // export to file
	$creport->ExportOptions->FormatType = 31; // PDF type
	                                          
	// $o_CrReport->ExportOptions->FormatType = 31; // 31 = PDF, 36 = XLS, 14 = DOC
	
	$creport->Export ( false );
	$creport = null;
	$crapp = null;
	$ObjectFactory = null;
	
	echo '
<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong><i>Information </i></strong> It appears you do not have PDF support in this web browser.<a href="temp/' . $pdf_file . '.pdf" target="_blank">Click here to download the document.</a></div>
';
	
	print "<embed src='temp/" . $pdf_file . ".pdf' height=600px width=100%>";
}

?>