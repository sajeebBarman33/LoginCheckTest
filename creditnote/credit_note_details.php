

<?php 

	if (isset($_GET['sl'])) {
		

$cn_no=$_GET['sl'];


	include("../admin/connection.php");

	$SQL="SELECT [cn_no]
      ,[cust_code]
      ,[payment]
      ,[ncd]
      ,[Commission1]
      ,[Commission2]
      ,[total_discount]
      ,[cn_type]
	  ,[cn_status]
      ,[user_id]
      ,[entry_date]
      ,[season] FROM tbl_cn_credit_note_master WHERE cn_no=$cn_no ";

	$rsm=odbc_exec($conn_db,$SQL);

	while(odbc_fetch_row($rsm)){

		$u_cast_code=trim(odbc_result($rsm, "cust_code"));
		$u_season=odbc_result($rsm, "season");
		$u_payment=odbc_result($rsm, "payment");
		$u_ncd=odbc_result($rsm, "ncd");
		$cn_type=strtoupper(odbc_result($rsm, "cn_type"));
		$cn_status=strtoupper(odbc_result($rsm, "cn_status"));
		
		$u_Commission1=odbc_result($rsm, "Commission1");
		$u_Commission2=odbc_result($rsm, "Commission2");
		$u_h_total_dis_amount=odbc_result($rsm,"total_discount");


	}

?>

		
		<div class="box">
			<div class="box-header">
			<div class="row">
			<div class="col-md-9">
				<h2>
					<?php echo $cn_type. " <strong>[CN No. ".$u_season."/".$u_cast_code."/".$cn_no."]</strong>"; 
					?>
				</h2>
			</div>
			<div class="col-md-3 text-right">
			<?php echo '<h2 class="pull-right ">'. ($cn_status==7? "<span>Reviewed</span>": "").'</h2>'; 
					?>
			
			</div>
			</div>
				
				<div class="box-icon">

					<a  class="btn-max"></a> 
					<a  class="btn-close"><i class="fa fa-times"></i></a>
				</div>
			</div>
			<div class="box-content">
			<div class="row">
				<div class="col-md-2">	
				<span class="label label-primary">SEASON</span> 
				<span><?php echo $u_season; ?></span>

				</div>
				<div class="col-md-4">	
					<span class="label label-primary">Customer</span> 			
							<?php
								//$SQL="select * from tbl_customer where cust_code not in(select cust_code form tbl_cn_ncd_commission)";
								$SQL="select * from tbl_cn_ncd_commission where cust_code='$u_cast_code'";
								
								$rs=odbc_exec($conn_db,$SQL);
								while(odbc_fetch_row($rs)){
									$cust_code=trim(odbc_result($rs,"cust_code"));
									$cust_name=odbc_result($rs,"cust_name");
									echo $cust_code.'"'.$cust_name;
								}
							?>
					
				</div>

				<div class="col-md-6" id="commission_info">
					<div class="row">
						<div class="col-md-3">
				  			<span class="label label-primary">Payment </span> 
				        <?php echo $u_payment; ?>
				  		  </div>
				  		  <div class="col-md-3">
				  		  	<span class="label  label-primary">NCD </span>
				           <span><?php echo $u_ncd; ?>%</span>
				          </div>
				          <div class="col-md-3">
				  		  	<span class="label  label-primary">COMM. 1 </span>  
				          	<span><?php echo $u_Commission1; ?>%</span>
				          </div>
				          <div class="col-md-3">
				  		  	<span class="label  label-primary">COMM. 2 </span>
				           	<span><?php echo $u_Commission2; ?>%</span>
				          </div>
				       </div>

					</div>
			</div>
			</div>
			
		
			<div class="box-content">
			<div class="row">
		

			<div class="row-fluid">
				<div class="col-md-12">
				<div class="box-inner">
				
				
					<div class="form-group">
						<div class="hide alert badge-red " role="alert" id="warning" style="color:#FFFFFF;"></div>
						
						<div class="my-box " id="my-box" style="height:200px;">
						<div class="table-responsive">

					<?php if ($cn_type=="DELAY DISCOUNT") {	?>


						<table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover"  >
							<thead>
								<tr>
									<th>Shop Order No</th>
									<th>Customer Item</th>
									<th>Article</th>
									<th>Last</th>
									<th>PO Date</th>
									<th>Ex Factory</th>
									<th>Delay</th>
									<th>Rate</th>
									<th>Quantity</th>
									<th>Gross</th>
									<th>Comm. Dis.</th>
									<th>Discount%</th>
									<th>Discount</th>
									
								</tr>
							</thead>
							<tbdoy>
							<?php
								$trid=500;
								$total_ds=0;
								
								$SQL="SELECT * FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no ";

								$rsd=odbc_exec($conn_db,$SQL);

								while(odbc_fetch_row($rsd)){
									$new_row='';
									$shop_order_no=odbc_result($rsd, "shop_order_no");
									$cust_item_no=odbc_result($rsd, "cust_item_no");
									$apex_sales_part=odbc_result($rsd, "apex_sales_part");
									$last=odbc_result($rsd, "last");
									$cust_po_date=date("Y-m-d",strtotime(odbc_result($rsd, "cust_po_date")));
									$ex_factory_date=date("Y-m-d",strtotime(odbc_result($rsd, "ex_factory_date")));

									$date2=date_create($ex_factory_date);
									$date1=date_create($cust_po_date);
									$diff=date_diff($date1,$date2);
									$delay=$diff->format("%R%a days");


									$price=round(odbc_result($rsd, "price"),2);
									$quantity=round(odbc_result($rsd, "quantity"),2);
									$amount=round(odbc_result($rsd, "amount"),2);
									$c_discount=(odbc_result($rsd, "c_discount"));
									$discount_p=(odbc_result($rsd, "discount_p"));
									$discount_val=(odbc_result($rsd, "discount_val"));
									

									$new_row.='<tr id="'.$trid.'"><td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="'. $shop_order_no .'"/>' . $shop_order_no . '</td>';
									$new_row.='<td><input type="hidden" name="cust_item_no[]" value="'.$cust_item_no.'"/>' . $cust_item_no . '</td>';
									$new_row.='<td><input type="hidden" name="apex_sales_part[]" value="'. $apex_sales_part .'"/>' . $apex_sales_part . '</td>';
									$new_row.='<td><input type="hidden" name="last[]" value="'.$last.'"/>' . $last . '</td>';
									$new_row.='<td><input type="hidden" name="cust_po_date[]" value="'.$cust_po_date.'"/>' . $cust_po_date . '</td>';
									$new_row.='<td><input type="hidden" name="ex_factory_date[]" value="'.$ex_factory_date.'"/>' . $ex_factory_date . '</td>';
									$new_row.='<td><input type="hidden" name="delay[]" value="'.$delay.'"/>' . $delay . '</td>';
									$new_row.='<td><input type="hidden" name="price[]" value="'. $price .'"/>' . $price . '</td>';
									$new_row.='<td><input type="hidden" name="quantity[]" value="'. $quantity .'"/>' . $quantity . '</td>';
									$new_row.='<td><input type="hidden" name="amount[]"  value="'. $amount .'"/>' . $amount . '</td>';
									$new_row.='<td><input type="hidden" name="c_discount[]" value="'. $c_discount .'"/>' . round($c_discount,2) . '</td>';
									$new_row.='<td><input type="hidden" name="discount_p[]" value="'. $discount_p .'"/>' . round($discount_p,2) . '</td>';
									$new_row.='<td><input type="hidden" name="discount_val[]" class="dynamic_row_amount" value="'. $discount_val .'"/>' . round($discount_val,2) . '</td>';
									$new_row.='</tr>';

									echo $new_row;

									$total_ds+=$discount_val;
								}
								?>
							</tbody>
						</table>

						<?php }	else { ?>

						<table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover"  >
							<thead>
								<tr>
									<th>Shop Order No</th>
									<th>Customer Item</th>
									<th>Article</th>
									<th>Last</th>
									<th>PO Date</th>
									<th>QC Ref Code</th>
									<th>Rate</th>
									<th>Quantity</th>
									<th>Gross</th>
									<th>Comm. Dis.</th>
									<th>Discount%</th>
									<th>Discount</th>
									
								</tr>
							</thead>
							<tbdoy>
							<?php
								$trid=500;
								$total_ds=0;
								
								$SQL="SELECT * FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no ";

								$rsd=odbc_exec($conn_db,$SQL);

								while(odbc_fetch_row($rsd)){
									$new_row='';
									$shop_order_no=odbc_result($rsd, "shop_order_no");
									$cust_item_no=odbc_result($rsd, "cust_item_no");
									$apex_sales_part=odbc_result($rsd, "apex_sales_part");
									$last=odbc_result($rsd, "last");
									$cust_po_date=date("Y-m-d",strtotime(odbc_result($rsd, "cust_po_date")));
									$qc_req_code=odbc_result($rsd, "qc_req_code");
									
									$price=round(odbc_result($rsd, "price"),2);
									$quantity=round(odbc_result($rsd, "quantity"),2);
									$amount=round(odbc_result($rsd, "amount"),2);
									$c_discount=(odbc_result($rsd, "c_discount"));
									$discount_p=(odbc_result($rsd, "discount_p"));
									$discount_val=(odbc_result($rsd, "discount_val"));
									
									$new_row.='<tr id="'.$trid.'"><td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="'. $shop_order_no .'"/>' . $shop_order_no . '</td>';
									$new_row.='<td><input type="hidden" name="cust_item_no[]" value="'.$cust_item_no.'"/>' . $cust_item_no . '</td>';
									$new_row.='<td><input type="hidden" name="apex_sales_part[]" value="'. $apex_sales_part .'"/>' . $apex_sales_part . '</td>';
									$new_row.='<td><input type="hidden" name="last[]" value="'.$last.'"/>' . $last . '</td>';
									$new_row.='<td><input type="hidden" name="cust_po_date[]" value="'.$cust_po_date.'"/>' . $cust_po_date . '</td>';
									$new_row.='<td><input type="hidden" name="qc_req_code[]" value="'.$qc_req_code.'"/>' . $qc_req_code . '</td>';
									$new_row.='<td><input type="hidden" name="price[]" value="'. $price .'"/>' . $price . '</td>';
									$new_row.='<td><input type="hidden" name="quantity[]" value="'. $quantity .'"/>' . $quantity . '</td>';
									$new_row.='<td><input type="hidden" name="amount[]"  value="'. $amount .'"/>' . $amount . '</td>';
									$new_row.='<td><input type="hidden" name="c_discount[]" value="'. $c_discount .'"/>' . round($c_discount,2) . '</td>';
									$new_row.='<td><input type="hidden" name="discount_p[]" value="'. $discount_p .'"/>' . round($discount_p,2) . '</td>';
									$new_row.='<td><input type="hidden" name="discount_val[]" class="dynamic_row_amount" value="'. $discount_val .'"/>' . round($discount_val,2) . '</td>';
									$new_row.='</tr>';

									echo $new_row;

									$total_ds+=$discount_val;
								} //end while loop
								?>
							</tbody>
						</table>

						<?php } // end if ?>

						</div>
						</div>
					</div>
					
<div class="pull-right"><span class="label label-success">Total Discont :</span>
 <span id="total_dis_amount"><?php echo round($u_h_total_dis_amount,2); ?></span></div>

	
<?php
}
 ?>