

<?php

if (isset($_GET["cust_po_no"]) && ($_GET["cust_po_no"]=="cust_po_no")) {
	
	require ('admin/connection.php');
	$cust_code = $_GET ['customer'];
	$cust_item_no = $_GET ['cust_item_no'];
	$ord_season=$_GET['ord_season'];
	$ord_season_year=$_GET['ord_season_year'];
	
	
	$return_result = array ();
	// if($cust_item_no ="All"){
	echo  $q="SELECT  cust_po_no FROM tbl_released_order_om where ord_season='$ord_season' AND ord_season_year='$ord_season_year' AND cust_code = '$cust_code' and cust_item_no like '%$cust_item_no%' AND order_status=1  GROUP BY cust_po_no" ;
	//  }
	//  else{
	// $q="SELECT  cust_po_no FROM tbl_released_order_om where ord_season='$ord_season' AND ord_season_year='$ord_season_year' AND cust_code = '$cust_code'  AND order_status=1  GROUP BY cust_po_no" ;
	//}
	$rs = odbc_exec ( $conn_db, $q);
	 $return_rsult="";
	$i = 0;
	while ( odbc_fetch_row ( $rs ) ) {
		$return_rsult.='<option value="'. odbc_result ( $rs, "cust_po_no" ).'">'. odbc_result ( $rs, "cust_po_no" ).'</option>';
		
		
		$i ++;
	}
	
	echo  $return_rsult;
	exit ();
}


if (isset ( $_GET ['customer'] ) && $_GET ['customer'] != '' && isset ( $_GET ['cust_item'] ) && isset ( $_GET ['cust_po'] ) && isset ( $_GET ['cust_order'] ) && $_GET ['cust_order'] == 'cust_order_list') {
	$cust_code = $_GET ['customer'];
	$cust_item = $_GET ['cust_item'];
	$cust_po_no = $_GET ['cust_po'];
	require ('admin/connection.php');
	$condition = '';
	
	if ($cust_item != 'All') {
		$condition .= " AND cust_item_no='$cust_item'";
	}
	
	if ($cust_po_no != 'All') {
		$condition .= " AND cust_po_no ='$cust_po_no'";
	}
	
	?>
<script defer="" src="js/devoops.js"></script>
<script defer="" src="js/plugins.js"></script>
<script>

function MakeSelect2(){
	//$('select').select2();
	$('.dataTables_filter').each(function(){
		$(this).find('label input[type=text]').attr('placeholder', 'Search');
	});
}
	
$(document).ready(function() {

	LoadSelect2Script(MakeSelect2);	
	LoadDataTablesScripts(AllTables);
	/* $('#datatable-1').dataTable({
		"iDisplayLength": 5
	}); */
	});
</script>
<style>
body .modal {
	width: 99%; /* desired relative width */
	left: 2%; /* (100%-width)/2 */
	/* place center */
	margin-left: auto;
	margin-right: auto;
}
</style>
<?php
	$sql = "SELECT * FROM tbl_released_order_om where cust_code = '$cust_code' and order_status=1";
	$sql .= $condition;
	
	echo $rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	$count = odbc_num_rows ( $rs );
	$html = '
		
</div>
<!-- Modal -->
 <form class="contact">
<div class="modal fade" id="myModal">
  <div class="modal-dialog" style="width:100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Order List</h4>
      </div>
      <div class="modal-body">';
	
	if ($count > 0) {
		
		$html .= '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="customer_order_list" name="customer_order_list">
			<thead>
				<tr>
					<th>CUSTOMER PO</th>
					<th>ORDER ID</th>
					<th>CUSTOMER</th>
					<th>CUSTOMER ITEM</th>
					<th>SHOP OREDER</th>
					<th>ARTICALE</th>
					<th>LAST</th>
					<th>IM RESPONSIBLE</th>

				</tr>
			</thead>
			<tbody>
			';
		$i = 0;
		
		while ( odbc_fetch_row ( $rs ) ) {
			$html .= '<tr id="divid_' . $i . '">
					<td>' . odbc_result ( $rs, "cust_po_no" ) . '</td>
					<td><input type="checkbox" class="chkd_order" name="chkd_order[]" checked value="' . odbc_result ( $rs, "order_id" ) . '">' . odbc_result ( $rs, "order_id" ) . '</td>
					<td contenteditable="true">' . odbc_result ( $rs, "cust_name" ) . '</td>
					
					<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
					<td>' . odbc_result ( $rs, "shop_order_no" ) . '</td>
					<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
					<td>' . odbc_result ( $rs, "last" ) . '</td>
					<td>' . odbc_result ( $rs, "user_id" ) . '</td>';
			$i ++;
		}
		
		$html .= '</table>';
	} else {
		$html .= '<div class="alert alert-warning">Sorry, there is no result found.</div>';
	}
	$html .= '
	 
<!-- Button trigger modal -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="select_order">Ok</button>
      </div>
    </div>
  </div>
</div>
</form>
<script type="text/javascript">



$(document).ready(function() {

 $("#customer_order_list").dataTable({
		"aaSorting": [[ 0, "asc" ]],
		//"sDom": "dom",
		//"sPaginationType": "bootstrap",
		"oLanguage": {
			"sSearch": "",
			"sLengthMenu": "_MENU_"
		},
		"bPaginate": false
	});
	  $("#myModal").modal("show"); 
	 $("button#select_order").click(function(){
    $.ajax({
    	   type: "POST",
			 url: "order_list.php",
			 data: $("form.contact").serialize(),
					 success: function(msg){
						 $("#order_with_invoice").fadeIn(500);
						 $("#selected_order").fadeIn(500);			 
						// $("table#order_with_invoice tr.row_order").remove();
						// $("table#order_with_invoice tr:last").after(msg);
						 $("#selected_order").html(msg);

						 
						id_list=$("#order_ids").val();
						
						$("#orders").val(id_list);
					  $("#myModal").modal("hide"); 
					
					 $("#defect").fadeIn(1000);
					
					 },
			 error: function(){
			 alert("failure");
			 }
		   });
	 });
	
	
}); 
</script>	
 ';
	echo $html;
	
	exit;
} // customer order list end
  
// selected order with invoice

if (isset ( $_POST ['chkd_order'] )) {
	
	$chk = $_POST ['chkd_order'];
	$order_id = '';
	
	foreach ( $chk as $key => $value ) {
		
		$valueArr [] = $value;
	}
	$order_id .= implode ( ',', $valueArr );
	echo '<input type="hidden" name="order_ids" id="order_ids" value="' . $order_id . '"/>';
	
	require ("admin/connection.php");
	require ("include/function_common.php");
	
	$SQL = "SELECT [sl]
      ,[order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[cwd_date]
      ,[SHOP_ORDER_NO]
      ,right([shop_order_no],4) as SEASON
      ,[work_status]
      ,[confirm_status]
      ,[order_type]
      ,[Priority]
      ,[cust_item_no]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[upper_leather_1]
      ,[upper_leather_2]
      ,[upper_leather_3]
      ,[upper_leather_4]
      ,[upper_leather_5]
      ,[socks]
      ,[lining]
      ,[lining2]
      ,[outsole_article]
      ,[pre_shop_order_ref]
      ,[apex_code]
      ,[PI_no]
      ,[agent_responsible]
      ,[im_status]
      ,[order_status]
      ,[totalqty]
      ,[price]
      ,[currency]
      ,[update_status]
      ,[remarks]
      ,[user_id]
      ,[entry_date]
      ,[rd_date]
      ,[rd_sys_update]
      ,[update_date]
      ,[pd_date]
      ,[sample_order_id]
      ,[sample_order_no]
	  FROM tbl_order
			WHERE order_status=1 AND order_id in($order_id)
	";
	$SQL .= "ORDER BY agent_responsible,cust_code, pd_date";
	
	$rs2 = odbc_exec ( $conn_db, $SQL );
	
	$rs_oms = odbc_exec ( $conn_db, $SQL );
	if ($rs_oms) {
		
		$rs = odbc_exec ( $conn_db, $SQL );
		
		$i = 0;
		$j = 0;
		
		$shop_order_no0 = '';
		
		while ( odbc_fetch_row ( $rs ) ) {
			$s_o_n = odbc_result ( $rs, 'SHOP_ORDER_NO' );
			if (! empty ( $s_o_n ))
				${'shop_order_no' . $j} .= "','" . $s_o_n;
			
			if (($i % 999) == 0) {
				$j ++;
				${'shop_order_no' . $j} = '';
			}
			$i ++;
		}
		
		$k = 0;
		$ifs_array = array ();
		
		echo '<table class="col-md-12 table-bordered table-condensed cf table-small-font " id="order_with_invoice" >
											<thead>
												<tr>
													<th>Order ID</th>
													<th>Season</th>
													<th>Shop Order No</th>
													<th>Customer</th>
													<th>Article</th>
													<th>Last</th>
													<th>Upper</th>
													<th class="alert-warning">Order Qty</th>
													<th class="alert-success">Invoice No</th>
													<th class="alert-success">Invoice Date</th>
													<th class="alert-success">Invoice Qty</th>
													
												</tr>
											</thead>';
		
		while ( $k <= $j ) {
			
			$shop_order_no = substr ( ${'shop_order_no' . $k}, 3 );
			
			$Query = "
								SELECT to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,COH.IDENTITY Customer_ID, COH.NAME Customer_Name, 
									COU.ORDER_NO SHOP_ORDER_NO, COU.CATALOG_NO Article, COU.DESCRIPTION Article_Desc,COH.SHIPMENT_ID,SH.APEX_INV_NO,COH.INVOICE_NO,
									sum(COU.INVOICED_QTY) INVOICED_QTY
								FROM 
									 ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, 
									 ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou, 
									 ifsapp.SHIPMENT sh
								WHERE
									 COH.IDENTITY like 'U1CEX%' AND 
									 COH.SERIES_ID='CD' AND 
									 COU.INVOICE_ID=COH.INVOICE_ID AND 
									 COU.IDENTITY=COH.IDENTITY and cou.SALE_UM !='*'AND
										SH.SHIPMENT_ID=COH.SHIPMENT_ID AND
									 SH.CONTRACT=COU.CONTRACT AND
									 COH.CONTRACT=COU.CONTRACT AND
									 COH.CONTRACT='UNIT1' AND
									 COU.ORDER_NO in('$shop_order_no')
								GROUP BY
									COH.PRINT_DATE, COH.IDENTITY, COH.NAME, COU.ORDER_NO, COU.CATALOG_NO,COU.DESCRIPTION, COH.SHIPMENT_ID, SH.APEX_INV_NO, COH.INVOICE_NO";
			
			$ts = odbc_exec ( $conn_ifs, $Query );
			
			$k ++;
			
			${'ifs_array' . $k} = array ();
			${'ifs_array' . $k} = fetch2DArray ( $ts );
			
			if (! empty ( ${'ifs_array' . $k} )) {
				$ifs_array = array_merge ( $ifs_array, ${'ifs_array' . $k} );
			}
		}
		
		$array2 = $ifs_array;
		
		$rs2 = odbc_exec ( $conn_db, $SQL );
		$array1 = fetch2DArray ( $rs2 );
		
		$shop = '';
		
		$i = 0;
		foreach ( $array1 as $key => $value ) {
			
			$shop = $value ['SHOP_ORDER_NO'];
			$i ++;
			$nResults = filter_by_value ( $array2, 'SHOP_ORDER_NO', $shop );
			
			$vorder_id = $value ["order_id"];
			$vSEASON = $value ["SEASON"];
			$vcust_name = $value ["cust_name"];
			$vagent_responsible = $value ["agent_responsible"];
			$vapex_sales_part = $value ["apex_sales_part"];
			$vcust_item_no = $value ["cust_item_no"];
			$vcust_po_no = $value ["cust_po_no"];
			$vlast = $value ["last"];
			$vupper_leather_1 = $value ["upper_leather_1"];
			$vlining = $value ["lining"];
			$vlining2 = $value ["lining2"];
			$vsocks = $value ["socks"];
			$voutsole_article = $value ["outsole_article"];
			$vprice = $value ["price"];
			
			$cd_date = $value ["cd_date"];
			$pd_date = $value ["pd_date"];
			if (date ( 'd-M-Y', strtotime ( $cd_date ) ) == '01-Jan-1970') {
				$vcd_date = '';
			} else {
				$vcd_date = date ( 'd-M-Y', strtotime ( $cd_date ) );
			}
			if (date ( 'd-M-Y', strtotime ( $pd_date ) ) == '01-Jan-1970') {
				$vpd_date = '';
			} else {
				$vpd_date = date ( 'd-M-Y', strtotime ( $pd_date ) );
			}
			
			$vtotalqty = $value ["totalqty"];
			
			if (! empty ( $nResults )) {
				
				foreach ( $nResults as $k => $v ) {
					echo '<tr class="row_order">		
											<td><input type="hidden" name="order_id[]" class="Value" value="' . $vorder_id . '">' . $vorder_id . '</td>
											<td>' . $vSEASON . '</td>
											<td>' . $shop . '</td>
											<td>' . $vcust_name . '</td>
											<td>' . $vapex_sales_part . '</td>
											<td>' . $vlast . '</td>
											<td>' . $vupper_leather_1 . '</td>
											<td class="alert-warning">' . $vtotalqty . '</td>';
					
					$vtotalqty = 0;
					
					echo '
											<td class="alert-success">' . $v ["APEX_INV_NO"] . '</td>
											<td class="alert-success">' . $v ["INVOICE_DATE"] . '</td>
											<td class="alert-success">' . $v ["INVOICED_QTY"] . '</td>';
					
					echo '</tr>';
				}
			} else {
				echo '<tr>		
											<tr class="row_order">		
											<td><input type="hidden" name="order_id[]" class="Value" value="' . $vorder_id . '">' . $vorder_id . '</td>
											<td>' . $vSEASON . '</td>
											<td>' . $shop . '</td>
											<td>' . $vcust_name . '</td>
											<td>' . $vapex_sales_part . '</td>
											<td>' . $vlast . '</td>
											<td>' . $vupper_leather_1 . '</td>
											<td class="alert-warning">' . $vtotalqty . '</td>';
				
				echo '
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>';
				echo '</tr>';
			}
		}
	}
	echo '</table>';
	exit ();
}

if (isset ( $_POST ['customer'] ) && $_POST ['customer'] != '' && isset ( $_POST ['cust_item_no'] ) && $_POST ['cust_item_no'] == 'cust_item_no' && isset ( $_POST ['ord_season'] ) && isset ( $_POST ['ord_season_year'] )) {
	$cust_code = $_POST ['customer'];
	$ord_season = $_POST ['ord_season'];
	$ord_season_year = $_POST ['ord_season_year'];
	require ('admin/connection.php');
	$return_result = array ();
	$query = "SELECT distinct cust_item_no,apex_sales_part,last FROM tbl_released_order_om where cust_code = '$cust_code' and ord_season='$ord_season' and ord_season_year=$ord_season_year ";
	$rs = odbc_exec ( $conn_db, $query );
	// $arr=array();
	$i = 0;
	while ( odbc_fetch_row ( $rs ) ) {
		$return_result [$i] ['cust_item_no'] = odbc_result ( $rs, 'cust_item_no' );
		$return_result [$i] ['apex_sales_part'] = odbc_result ( $rs, 'apex_sales_part' );
		$return_result [$i] ['last'] = odbc_result ( $rs, 'last' );
		
		$i ++;
	}
	
	/*
	 * for($i=0;$i<3000;$i++){
	 * $return_result[$i]['cust_item_no']= $i;
	 * $return_result[$i]['apex_sales_part']= $i;
	 * $return_result[$i]['last']= $i;
	 * }
	 */
	echo json_encode ( $return_result );
	exit ();
}

if (isset ( $_POST ['customer'] ) && $_POST ['customer'] != '' && isset ( $_POST ['cust_item_no'] ) && isset ( $_POST ['cust_po_no'] )) {
	$cust_code = $_POST ['customer'];
	$cust_item_no = $_POST ['cust_item_no'];
	$ord_season=$_POST['ord_season'];
	$ord_season_year=$_POST['ord_season_year'];
	require ('admin/connection.php');
	$return_result = array ();
		
	// if($cust_item_no=="All"){
	 	$rs = odbc_exec ( $conn_db, "SELECT cust_po_no FROM tbl_released_order_om where ord_season='$ord_season' AND ord_season_no='$ord_season_year' AND  cust_code = '$cust_code'  AND order_status=1 GROUP BY cust_po_no " );

	// }
	// else{
		//$rs = odbc_exec ( $conn_db, "SELECT cust_po_no FROM tbl_released_order_om where ord_season='$ord_season' AND ord_season_no='$ord_season_year' AND  cust_code = '$cust_code' and cust_item_no like '%$cust_item_no%' AND order_status=1 GROUP BY cust_po_no " );
	//}
	//$rs = odbc_exec ( $conn_db, "SELECT cust_po_no FROM tbl_released_order_om where ord_season='$ord_season' AND ord_season_no='$ord_season_year' AND  cust_code = '$cust_code' and cust_item_no like '%$cust_item_no%' AND order_status=1 GROUP BY cust_po_no " );
	// $arr=array();
	$i = 0;
	while ( odbc_fetch_row ( $rs ) ) {
		$return_rsult [$i] ['cust_po_no'] = odbc_result ( $rs, 'cust_po_no' );
		
		$i ++;
	}

	echo json_encode ( $return_rsult );
	exit ();
}



if (isset ( $_GET ['qty'] ) && $_GET ['qty'] == 'qty') {
	
	if (isset ( $_GET ['cust_code'] ))
		$cust_code = $_GET ['cust_code'];
	
	if (isset ( $_GET ['cust_item_no'] ))
		$cust_item_no = $_GET ['cust_item_no'];
	
	if (isset ( $_GET ['cust_po_no'] ))
		$cust_po_no = $_GET ['cust_po_no'];
	
	$po = '';
	foreach ( $cust_po_no as $key => $val ) {
		$po .= "'" . $val . "',";
	}
	$po = rtrim ( $po, ',' );
	
	require ('admin/connection.php');
	
	$rs = odbc_exec ( $conn_db, "SELECT sum(totalqty) as qty FROM tbl_released_order_om where cust_code = '$cust_code' and cust_item_no = '$cust_item_no' AND cust_po_no in($po) " );
	
	while ( odbc_fetch_row ( $rs ) ) {
		$return_r = odbc_result ( $rs, 'qty' );
	}
	
	echo json_encode ( $return_r );
}

/**
 * Shop order list PO Select wise
 */

if (isset ( $_GET ['token'] ) && $_GET ['token'] == 'get_shop_order_list_on_po') {
	
	$condition = "";
	
	if (isset ( $_GET ['cust_code'] )) {
		$cust_code = $_GET ['cust_code'];
		$condition .= " AND cust_code = '$cust_code'";
	}
	
	if (isset ( $_GET ['cust_item_no'] )) {
		$cust_item_no = $_GET ['cust_item_no'];
		$condition .= "and cust_item_no = '$cust_item_no'";
	}
	if (isset ( $_GET ['cust_po_no'] )) {
		$cust_po_no = $_GET ['cust_po_no'];
		
		$po = '';
		foreach ( $cust_po_no as $key => $val ) {
			$po .= "'" . $val . "',";
		}
		$po = rtrim ( $po, ',' );
		$condition .= " AND cust_po_no in($po) ";
	}
	
	require ('admin/connection.php');
	

	$rs = odbc_exec ( $conn_db, "SELECT shop_order_no FROM tbl_released_order_om where order_status=1 $condition" );
	
	while ( odbc_fetch_row ( $rs ) ) {
		$return_r [] = odbc_result ( $rs, 'shop_order_no' );
	}
	
	echo json_encode ( $return_r );
}




if (isset ( $_GET ['token'] ) && $_GET ['token'] == 'get_quantity') {
	
	$condition = "";
	
	if (isset ( $_GET ['shop_orders'] )) {
		$shop_orders= $_GET ['shop_orders'];
		$shop_orders= ltrim($shop_orders,"','");
		$condition .= " AND shop_order_no in('$shop_orders')";
	}
	
	
	require ('admin/connection.php');
	
	$rs = odbc_exec ( $conn_db, "SELECT sum(totalqty) as qty FROM tbl_released_order_om where order_status=1 $condition " );
	
	while ( odbc_fetch_row ( $rs ) ) {
		$return_r = odbc_result ( $rs, 'qty' );
	}
	
	echo json_encode ( $return_r );
	
}

?>
