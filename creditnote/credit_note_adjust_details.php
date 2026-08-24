<?php
if (isset ( $_GET ['sl'] )) {
	
	$cn_no = $_GET ['sl'];
	
	require ("../admin/connection.php");
	
	$sql = "select a.*, b.cust_name from tbl_cn_credit_note_master a LEFT OUTER JOIN tbl_customer b ON a.cust_code=b.cust_code WHERE  cn_no=$cn_no ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<div class="box">
		<div class="box-header">
			
		<table class="table table-condensed" id="cn_list_for_release" >
			
			<tbody>';
	while ( odbc_fetch_row ( $rs ) ) {
		$cn_type = odbc_result ( $rs, "cn_type" );
		$cn_no = odbc_result ( $rs, "cn_no" );
		$adjust_amount = round ( odbc_result ( $rs, "adjust_amount" ), 2 );
		
		echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
		echo '<tr class="info">
					<td>CN No. : ' . $cn_no . '</td>
					<td>Customer: ' . odbc_result ( $rs, "cust_name" ) . '</td>
					<td>Season : ' . odbc_result ( $rs, "season" ) . '</td>
					<td>CN Type: ' . $cn_type . '</td>
					<td>Discount Amount : ' . round ( odbc_result ( $rs, "total_discount" ), 2 ) . '<input type="hidden" name="total_discount" id="total_discount" value="' . round ( odbc_result ( $rs, "total_discount" ), 2 ) . '"></td>
				</tr>';
	}
	
	echo '</tbody>
		</table>
		
		</div>
		<div class="box-content">
		';
	
	$SQL = "SELECT cn.[cn_no]
		      ,cn.[shop_order_no]
		      ,cn.[cust_item_no]
		      ,cn.[apex_sales_part]
		      ,cn.[last]
		      ,cn.[cust_po_date]
		      ,cn.[ex_factory_date]
		      ,cn.[price]
		      ,cn.[quantity]
		      ,cn.[amount]
		      ,cn.[c_discount]
		      ,cn.[discount_p]
		      ,cn.[discount_val]
		      ,cn.[user_id]
		      ,cn.[entry_date]
		      ,cn.[qc_req_code]
		      ,inv.[INVOICE_ID]
		      ,inv.[INVOICE_NO]
		 	 FROM [tbl_cn_credit_note_details] cn
		  	LEFT OUTER JOIN [IFS_CUSTOMER_ORDER_INV_JOIN] inv on cn.shop_order_no= inv.SHOP_ORDER where cn.cn_no=$cn_no";
	
	$rsd = odbc_exec ( $conn_db, $SQL );
	
	if ($cn_type == "Delay Discount") {
		echo '<div class="table-responsive">
		<table class="table table-condensed table-bordered" id="cn_list_for_release" >
			<thead>
				<tr >
					<th>Shop Order No</th>
					<th>Customer Item</th>
					<th>Article</th>
					<th>Last</th>
					<th>PO Date</th>
					<th>X Factory</th>
					<th>Delay</th>
					<th>Rate</th>
					<th>Quantity</th>
					<th>Gross</th>
					<th>Comm. Dis.</th>
					<th>Discount%</th>
					<th>Discount</th>
				</tr>
			</thead>
			<tbody>';
		
		while ( odbc_fetch_row ( $rsd ) ) {
			
			$shop_order_no = odbc_result ( $rsd, "shop_order_no" );
			$cust_item_no = odbc_result ( $rsd, "cust_item_no" );
			$apex_sales_part = odbc_result ( $rsd, "apex_sales_part" );
			$last = odbc_result ( $rsd, "last" );
			$cust_po_date = date ( "Y-m-d", strtotime ( odbc_result ( $rsd, "cust_po_date" ) ) );
			$ex_factory_date = date ( "Y-m-d", strtotime ( odbc_result ( $rsd, "ex_factory_date" ) ) );
			
			$date2 = date_create ( $ex_factory_date );
			$date1 = date_create ( $cust_po_date );
			$diff = date_diff ( $date1, $date2 );
			$delay = $diff->format ( "%R%a days" );
			
			$price = round ( odbc_result ( $rsd, "price" ), 2 );
			$quantity = round ( odbc_result ( $rsd, "quantity" ), 2 );
			$amount = round ( odbc_result ( $rsd, "amount" ), 2 );
			$c_discount = round ( odbc_result ( $rsd, "c_discount" ), 2 );
			$discount_p = round ( odbc_result ( $rsd, "discount_p" ), 2 );
			$discount_val = round ( odbc_result ( $rsd, "discount_val" ), 2 );
			
			echo '<tr class="active">
					<td>' . $shop_order_no . '</td>
					<td>' . $cust_item_no . '</td>
					<td>' . $apex_sales_part . '</td>
					<td>' . $last . '</td>
					<td>' . $cust_po_date . '</td>
					<td>' . $ex_factory_date . '</td>
					<td>' . $delay . '</td>
					<td>' . $price . '</td>
					<td>' . $quantity . '</td>
					<td>' . $amount . '</td>
					<td>' . $c_discount . '</td>
					<td>' . $discount_p . '</td>
					<td>' . $discount_val . '</td>

			</tr>';
		}
		
		echo '</tbody>
	</table>
	</div>';
	} else {
		
		echo '<div class="table-responsive">
		<table class="table table-condensed table-bordered" id="cn_list_for_release" >
			<thead>
				<tr >
					<th>Shop Order No</th>
					<th>Customer Item</th>
					<th>Article</th>
					<th>Last</th>
					<th>PO Date</th>
					<th>QC Ref.</th>
					<th>Rate</th>
					<th>Defect Qty</th>
					<th>Gross</th>
					<th>Comm. Dis.</th>
					<th>Discount%</th>
					<th>Discount</th>
				</tr>
			</thead>
			<tbody>';
		
		while ( odbc_fetch_row ( $rsd ) ) {
			
			$shop_order_no = odbc_result ( $rsd, "shop_order_no" );
			$cust_item_no = odbc_result ( $rsd, "cust_item_no" );
			$apex_sales_part = odbc_result ( $rsd, "apex_sales_part" );
			$last = odbc_result ( $rsd, "last" );
			$cust_po_date = date ( "Y-m-d", strtotime ( odbc_result ( $rsd, "cust_po_date" ) ) );
			$qc_req_code = odbc_result ( $rsd, "qc_req_code" );
			
			$price = round ( odbc_result ( $rsd, "price" ), 2 );
			$quantity = round ( odbc_result ( $rsd, "quantity" ), 2 );
			$amount = round ( odbc_result ( $rsd, "amount" ), 2 );
			$c_discount = round ( odbc_result ( $rsd, "c_discount" ), 2 );
			$discount_p = round ( odbc_result ( $rsd, "discount_p" ), 2 );
			$discount_val = round ( odbc_result ( $rsd, "discount_val" ), 2 );
			
			echo '<tr class="active">
					<td>' . $shop_order_no . '</td>
					<td>' . $cust_item_no . '</td>
					<td>' . $apex_sales_part . '</td>
					<td>' . $last . '</td>
					<td>' . $cust_po_date . '</td>
					<td>' . $qc_req_code . '</td>
					<td>' . $price . '</td>
					<td>' . $quantity . '</td>
					<td>' . $amount . '</td>
					<td>' . $c_discount . '</td>
					<td>' . $discount_p . '</td>
					<td>' . $discount_val . '</td>

			</tr>';
		}
		
		echo '</tbody>
	</table>
	</div>';
	}
	
	echo '</div>'; // Box End;
	?>
<div class="box">
	<div class="box-header">
		<h2>
			Total Adjusted Amout: <span id="total_adjust_amt"><?php echo $adjust_amount; ?></span><input
				type="hidden" name="h_total_adjust_amt" id="h_total_adjust_amt"
				value="<?php echo $adjust_amount; ?>">
		</h2>
	</div>
	<div class="box-content">
		<div class="my-box " id="my-box" style="height: 170px;">
			<table class="table table-bordered" id="adjust_table">
				<thead>
					<tr>
						<th>Claimed Against Invoice</th>
						<th>IFS Invoice</th>
						<th>Adjusted Against Invoice</th>
						<th>IFS Invoice</th>
						<th>Adjusted against invoice value</th>
						<th>Adjusted Amount</th>
						<th></th>

					</tr>
				</thead>
				<tbody style="border: 1px solid #3F3E3E;">

					<?php
	$SQL = "SELECT [sl]
						      ,[cn_no]
						      ,[cn_claimed_inv]
						      ,[cn_claimed_inv_ifs]
						      ,[cn_adjust_inv]
						      ,[cn_adjust_inv_ifs]
						      ,[cn_adjust_inv_val]
						      ,[cn_adjust_amt]
						      ,[status]
						      ,[user_id]
						      ,[entry_date]
						  FROM [tbl_cn_credit_note_adjustment_details] where cn_no=$cn_no ORDER BY sl";
	$RS = odbc_exec ( $conn_db, $SQL );
	
	$trid = 500;
	
	while ( odbc_fetch_row ( $RS ) ) {
		
		$cn_claimed_inv = odbc_result ( $RS, "cn_claimed_inv" );
		$cn_claimed_inv_ifs = odbc_result ( $RS, "cn_claimed_inv_ifs" );
		$cn_adjust_inv = odbc_result ( $RS, "cn_adjust_inv" );
		$cn_adjust_inv_ifs = odbc_result ( $RS, "cn_adjust_inv_ifs" );
		$cn_adjust_inv_val = odbc_result ( $RS, "cn_adjust_inv_val" );
		$cn_adjust_amt = odbc_result ( $RS, "cn_adjust_amt" );
		
		$new_row = '';
		$new_row .= '<tr class="active" id="' . $trid . '"><td><input type="hidden" name="cn_claimed_inv[]" value="' . $cn_claimed_inv . '"/>' . $cn_claimed_inv . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_claimed_inv_ifs[]" value="' . $cn_claimed_inv_ifs . '"/>' . $cn_claimed_inv_ifs . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_adjust_inv[]" class="inv_dup"  value="' . $cn_adjust_inv . '"/>' . $cn_adjust_inv . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_adjust_inv_ifs[]" value="' . $cn_adjust_inv_ifs . '"/>' . $cn_adjust_inv_ifs . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_adjust_inv_val[]" value="' . $cn_adjust_inv_val . '"/>' . $cn_adjust_inv_val . '</td>';
		$new_row .= '<td><input type="hidden" name="cn_adjust_amt[]"  class="dynamic_row_amount" value="' . $cn_adjust_amt . '"/>' . $cn_adjust_amt . '</td>';
		$new_row .= '<td><i class="deleteButton fa fa-close"><i/></td></tr>';
		
		echo $new_row;
		
		$trid ++;
	}
	?>
						
					</tbody>
			</table>
		</div>

	
<?php
}
?>