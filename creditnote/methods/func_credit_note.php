


<?php
function cust_discount_commission_setup() {
	?>
<style type="text/css">
#c_d_c_s .row {
	padding: 5px;
}
</style>
<form method="post" action="index.php" id="c_d_c_s">
	<input type="hidden" name="sql"
		value="cust_discount_commission_setup_submit"> <input type="hidden"
		name="action" value="Save"> <input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

	<div class="row">
		<div class="col-md-5">
			<div class="box">
				<div class="box-header">
					<h2>
						<i class="fa fa-edit"></i>Commission Set-up
					</h2>
					<div class="box-icon">
						<a class="btn-close"><i class="fa fa-times"></i></a>
					</div>
					<!--box-icon-->
				</div>
				<!--box-header-->
				<div class="box-content">
					<div class="row">
						<div class="col-md-4">
							<label>CUSTOMER<label> </label></label>
						</div>
						<div class="col-md-8">
							<SELECT name="cust_code" id="cust_code" CLASS="form-control"
								required="required">
								<OPTION></OPTION>

                                                <?php
	include ('../admin/connection.php');
	// $SQL="select * from tbl_customer where cust_code not in(select cust_code form tbl_cn_ncd_commission)";
	$SQL = "select * from tbl_customer where cust_code not in(select cust_code from tbl_cn_ncd_commission)";
	
	$rs = odbc_exec ( $conn_db, $SQL );
	while ( odbc_fetch_row ( $rs ) ) {
		$cust_code = odbc_result ( $rs, "cust_code" );
		$cust_name = odbc_result ( $rs, "cust_name" );
		echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
	}
	?>
                                            </SELECT>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<label>PAYMENT<label> </label></label>
						</div>
						<div class="col-md-8">
							<SELECT name="payment" id="payment" CLASS="form-control"
								required="required">
								<OPTION></OPTION>

								<OPTION value="LC">LC</OPTION>
								<OPTION value="TT">TT</OPTION>
								<OPTION value="CAD">CAD</OPTION>
								<OPTION value="BWT">BWT</OPTION>
								<OPTION value="CAD/TT">CAD/TT</OPTION>
								<OPTION value="TT/LC">TT/LC</OPTION>
								<OPTION value="CAD/LC">CAD/LC</OPTION>
								<OPTION value="LC/CAD">LC/CAD</OPTION>
							</SELECT>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<label>NCD<label> </label></label>
						</div>
						<div class="col-md-8 ">
							<div class="fom-group input-group">
								<INPUT type="text" name="NCD" id="NCD"
									CLASS="form-control text-right"> <span
									class="input-group-addon">%</span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<label>NCD Remarks<label> </label></label>
						</div>
						<div class="col-md-8 ">
							<INPUT type="text" name="NCD_remarks" id="NCD_remarks"
								CLASS="form-control">
						</div>
					</div>
					<div class="row">

						<div class="col-md-4">
							<label>COMMISSION 1<label> </label></label>
						</div>
						<div class="col-md-8">
							<div class="fom-group input-group">
								<INPUT type="text" name="Commission1" id="Commission1"
									CLASS="form-control text-right" value="0" /> <span
									class="input-group-addon">%</span>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-4">
							<label>COMMISSION 1 Remarks<label> </label></label>
						</div>
						<div class="col-md-8">
							<INPUT type="text" name="Commission1_remarks"
								id="Commission1_remarks" CLASS="form-control " />
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<label>COMMISSION 2<label> </label></label>
						</div>
						<div class="col-md-8">
							<div class="fom-group input-group">
								<INPUT type="text" name="Commission2" id="Commission2"
									CLASS="form-control text-right" value="0" /> <span
									class="input-group-addon">%</span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<label>COMMISSION 2 Remarks<label> </label></label>
						</div>
						<div class="col-md-8">
							<INPUT type="text" name="Commission2_remarks"
								id="Commission2_remarks" CLASS="form-control " />
						</div>
					</div>

				</div>
				<!--box-content-->
				<div class="box-header">
					<div class="box-icon">
						<button type="submit" class="btn btn-primary btn-mini">Save</button>
					</div>
				</div>

			</div>
			<!--box-->
		</div>
		<div class="col-md-7">
			<div class="table-responsive">
				<div class="box">
					<div class="box-header">
						<h2>Commission List</h2>
						<div class="box-icon">
							<a class="btn-close"><i class="fa fa-times"></i></a>
						</div>
						<!--box-icon-->
					</div>
					<div class="box-content">
                                                                                                                                                                        <?php
	cn_ncd_commission_list ();
	?>	

                                                                                                                                                                    </div>
				</div>
			</div>
		</div>
	</div>
</form>

<?php
}
function cust_discount_commission_setup_submit() {
	require ("../admin/connection.php");
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
                                                                                                                                                        endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	
	$cust_code = $_POST ['cust_code'];
	$cust_name = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code'", "cust_name" );
	$apex_code = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code'", "apex_code" );
	$payment = $_POST ['payment'];
	$ncd = $_POST ['NCD'];
	$Commission1 = $_POST ['Commission1'];
	$Commission2 = $_POST ['Commission2'];
	$NCD_remarks = $_POST ['NCD_remarks'];
	$Commission1_remarks = $_POST ['Commission1_remarks'];
	$Commission2_remarks = $_POST ['Commission2_remarks'];
	
	$update_date = date ( "Y-m-d h:i:s" );
	
	echo $SQL = "INSERT INTO tbl_cn_ncd_commission ([cust_code]
      ,[apex_code]
      ,[cust_name]
      ,[Payment]
      ,[NCD]
      ,[Commission1]
      ,[Commission2]
      ,[user_id]
      ,[update_date]
      ,[NCD_remarks]
      ,[Commission1_remarks]
      ,[Commission2_remarks])
	VALUES('$cust_code','$apex_code','$cust_name','$payment',$ncd,$Commission1,$Commission2,'$user_id',
		'$update_date','$NCD_remarks','$Commission1_remarks','$Commission2_remarks')";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">	alert("Commission Save Successfully");	</script>';
	} else {
		odbc_rollback ( $conn_db );
	}
	odbc_close ( $conn_db );
}
function cn_ncd_commission_list() {
	include ('../admin/connection.php');
	$sql = "select * from tbl_cn_ncd_commission";
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<table class="table table-condensed table-bordered " id="dataTable">
		<thead>
			<tr>
				<th rowspan=2>CUSTOMER</th>
				<th rowspan=2>PAYMENT</th>
				<th rowspan=2>NCD</th>
				<th colspan=2>COMMISSION</th>
				<th rowspan=2></th>
				
			</tr>
			<tr>
				<th>1</th>
				<th>2</th>
			</tr>

		</thead>
		<tbody>
	';
	while ( odbc_fetch_row ( $rs ) ) {
		echo '
			<tr>
				<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
				<td>' . odbc_result ( $rs, "payment" ) . '</td>
				<td>' . ROUND ( odbc_result ( $rs, "ncd" ), 2 ) . '</td>
				<td>' . ROUND ( odbc_result ( $rs, "Commission1" ), 2 ) . '</td>
				<td>' . ROUND ( odbc_result ( $rs, "Commission2" ), 2 ) . '</td>
				<td><a href="?token=' . md5 ( "comission_update" ) . '&sl=' . odbc_result ( $rs, "sl" ) . '"><i class="fa fa-edit"></i></a></td>
			</tr>
		';
	}
	
	echo '</tbody>
		</table>';
	?>
<script type="text/javascript">
                                                                                                                                                            $(function () {
                                                                                                                                                                $("#dataTable").dataTable();
                                                                                                                                                            });
                                                                                                                                                        </script>
<?php
}

/* Customer Commission & NCD Update Form */
function cust_discount_commission_upate_form($sl) {
	include ("../admin/connection.php"); // Connection File Include for get connection string veriable.
	
	/* Query For fetch data from database */
	$SQL = "SELECT[cust_code]
			      ,[apex_code]
			      ,[cust_name]
			      ,[Payment]
			      ,[NCD]
			      ,[Commission1]
			      ,[Commission2]
			      ,[sl]
			      ,[user_id]
			      ,[update_by]
			      ,[update_date]
			      ,[NCD_remarks]
			      ,[Commission1_remarks]
			      ,[Commission2_remarks]
			  FROM [tbl_cn_ncd_commission] WHERE [sl]=$sl";
	
	/* Execute query with odbc connection and create a record set */
	$rs = odbc_exec ( $conn_db, $SQL );
	
	/* Fetch Data from record set */
	while ( odbc_fetch_row ( $rs ) ) {
		$cust_code = odbc_result ( $rs, "cust_code" );
		$cust_name = odbc_result ( $rs, "cust_name" );
		$Payment = odbc_result ( $rs, "Payment" );
		$NCD = odbc_result ( $rs, "NCD" );
		$Commission1 = odbc_result ( $rs, "Commission1" );
		$Commission2 = odbc_result ( $rs, "Commission2" );
		$NCD_remarks = odbc_result ( $rs, "NCD_remarks" );
		$Commission1_remarks = odbc_result ( $rs, "Commission1_remarks" );
		$Commission2_remarks = odbc_result ( $rs, "Commission2_remarks" );
	}
	?>
	<style type="text/css">
	#c_d_c_s .row {
		padding: 5px;
	}
	</style>
	<form method="POST" action="index.php" id="c_d_c_s">
		<input type="hidden" name="sql"
			value="cust_discount_commission_upate_form_submit"> <input
			type="hidden" name="action" value="Update"> <input type="hidden"
			name="sl" value="<?php echo $sl; ?>"> <input type="hidden"
			name="user_from_id"
			value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

		<div class="row">
			<div class="col-md-5">
				<div class="box">
					<div class="box-header">
						<h2>
							<i class="fa fa-edit"></i>Commission Set-up
						</h2>
						<div class="box-icon">
							<a class="btn-close"><i class="fa fa-times"></i></a>
						</div>
						<!--box-icon-->
					</div>
					<!--box-header-->
					<div class="box-content">
						<div class="row">
							<div class="col-md-4">
								<label>CUSTOMER<label> </label></label>
							</div>
							<div class="col-md-8">
	    <?php echo $cust_name; ?>
	                                                                                                                                                                                            </div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<label>PAYMENT<label> </label></label>
							</div>
							<div class="col-md-8">
								<SELECT name="payment" id="payment" CLASS="form-control"
									required="required">
									<OPTION></OPTION>

									<OPTION value="LC"
										<?php if ($Payment == 'LC') echo "SELECTED"; ?>>LC</OPTION>
									<OPTION value="TT"
										<?php if ($Payment == 'TT') echo "SELECTED"; ?>>TT</OPTION>
									<OPTION value="CAD"
										<?php if ($Payment == 'CAD') echo "SELECTED"; ?>>CAD</OPTION>
									<OPTION value="BWT"
										<?php if ($Payment == 'BWT') echo "SELECTED"; ?>>BWT</OPTION>
									<OPTION value="CAD/TT"
										<?php if ($Payment == 'CAD/TT') echo "SELECTED"; ?>>CAD/TT</OPTION>
									<OPTION value="TT/LC"
										<?php if ($Payment == 'TT/LC') echo "SELECTED"; ?>>TT/LC</OPTION>
									<OPTION value="CAD/LC"
										<?php if ($Payment == 'CAD/LC') echo "SELECTED"; ?>>CAD/LC</OPTION>
									<OPTION value="LC/CAD"
										<?php if ($Payment == 'LC/CAD') echo "SELECTED"; ?>>LC/CAD</OPTION>
								</SELECT>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<label>NCD<label> </label></label>
							</div>
							<div class="col-md-8 ">
								<div class="fom-group input-group">
									<INPUT type="text" name="NCD" id="NCD"
										CLASS="form-control text-right"
										value="<?php echo $NCD; ?>" required> <span
										class="input-group-addon">%</span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<label>NCD Remarks<label> </label></label>
							</div>
							<div class="col-md-8 ">
								<INPUT type="text" name="NCD_remarks" id="NCD_remarks"
									CLASS="form-control" value="<?php echo $NCD_remarks ?>"
									required>

							</div>
						</div>
						<div class="row">

							<div class="col-md-4">
								<label>COMMISSION 1<label> </label></label>
							</div>
							<div class="col-md-8">
								<div class="fom-group input-group">
									<INPUT type="text" name="Commission1" id="Commission1"
										CLASS="form-control text-right"
										value="<?php echo $Commission1; ?>" required /> <span
										class="input-group-addon">%</span>
								</div>
							</div>
						</div>
						<div class="row">

							<div class="col-md-4">
								<label>COMMISSION 1 Remarks<label> </label></label>
							</div>
							<div class="col-md-8">
								<INPUT type="text" name="Commission1_remarks"
									id="Commission1_remarks" CLASS="form-control"
									value="<?php echo $Commission1_remarks; ?>" />
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<label>COMMISSION 2<label> </label></label>
							</div>
							<div class="col-md-8">
								<div class="fom-group input-group">
									<INPUT type="text" name="Commission2" id="Commission2"
										CLASS="form-control text-right"
										value="<?php echo $Commission2; ?>" required /> <span
										class="input-group-addon">%</span>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<label>COMMISSION 2 Remarks<label> </label></label>
							</div>
							<div class="col-md-8">
								<INPUT type="text" name="Commission2_remarks"
									id="Commission2_remarks" CLASS="form-control"
									value="<?php echo $Commission2_remarks; ?>" required />
							</div>
						</div>

					</div>
					<!--box-content-->
					<div class="box-header">
						<div class="box-icon">
							<button type="submit" class="btn btn-primary btn-mini">Update</button>
						</div>
					</div>

				</div>
				<!--box-->
			</div>
			<div class="col-md-7">
				<div class="table-responsive">
					<div class="box">
						<div class="box-header">
							<h2>Commission List</h2>
							<div class="box-icon">
								<a class="btn-close"><i class="fa fa-times"></i></a>
							</div>
							<!--box-icon-->
						</div>
						<div class="box-content">
	    <?php
		cn_ncd_commission_list ();
		?>	

	                                                                                                                                                                                                            </div>
					</div>
				</div>
			</div>
		</div>
	</form>

	<?php
}

/* Submited data update into database */
function cust_discount_commission_upate_form_submit() {
	include ("../admin/connection.php");
	
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
    endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	
	$sl = $_POST ['sl'];
	$payment = $_POST ['payment'];
	$ncd = $_POST ['NCD'];
	$Commission1 = $_POST ['Commission1'];
	$Commission2 = $_POST ['Commission2'];
	$NCD_remarks = $_POST ['NCD_remarks'];
	$Commission1_remarks = $_POST ['Commission1_remarks'];
	$Commission2_remarks = $_POST ['Commission2_remarks'];
	$update_date = date ( "Y-m-d h:i:s" );
	
	$SQL = "UPDATE tbl_cn_ncd_commission
		SET payment='$payment',
			NCD_remarks='$NCD_remarks',
			Commission1_remarks='$Commission1_remarks',
			Commission2_remarks='$Commission2_remarks',
			ncd=$ncd,
			Commission1=$Commission1,
			Commission2=$Commission2,
			update_by='$user_id',
			update_date='$update_date'
		WHERE sl=$sl;

	";
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">	alert("Comission update Successfully");	</script>';
		// echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> Last '.$last.' Save successfully. </div>';
	} else
		odbc_rollback ( $conn_db );
	
	odbc_close ( $conn_db );
}
function cn_delay_discount_form() {
	//mojjammal
	include ('../admin/connection.php');

	//echo ReturnFieldValue("tbl_euro_to_usd_conv_factor","valid=1","conv_factor");
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
<form method="POST" action="index.php" id="cn_delay_discount_form"  enctype="multipart/form-data">
	<input type="hidden" name="sql" value="cn_delay_discount_form_submit">
	<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($user_id . '_') ?>">

	<div class="box">
		<div class="box-header">
			<h2>DELAY DISCOUNT CREDIT NOTE ENTRY FORM</h2>

			<div class="box-icon">

				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
			</div>
		</div>
		<div class="row">
			<div class="col-md-2">
				<span class="label label-primary">SEASON</span> 
				<select	class="form-control" id="season" name="season">
                    <?php
					// $SQL="select * from tbl_customer where cust_code not in(select cust_code form tbl_cn_ncd_commission)";
						$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season ";
						
						$rs = odbc_exec ( $conn_db, $SQL );
						while ( odbc_fetch_row ( $rs ) ) {
							$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
							;
							echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
						}
						?>
					</select>
			</div>
			<div class="col-md-3">
				<span class="label label-primary">Customer</span> <SELECT
					name="cust_code" id="cust_code" CLASS="form-control"
					required="required">
					<OPTION>SELECT CUSTOMER</OPTION>

    <?php
	// $SQL="select * from tbl_customer where cust_code not in(select cust_code form tbl_cn_ncd_commission)";
	$SQL = "select * from tbl_cn_ncd_commission";
	
	$rs = odbc_exec ( $conn_db, $SQL );
	while ( odbc_fetch_row ( $rs ) ) {
		$cust_code = odbc_result ( $rs, "cust_code" );
		$cust_name = odbc_result ( $rs, "cust_name" );
		echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
	}
	?>
     </SELECT>
     	</div>
			
			<div class="col-md-2">
			<span class="label label-primary">Debit Note Ref No</span> 
			<input type="text"	name="dn_ref_no" class="form-control"	required="required">
			</div>
			
			<div class="col-md-2">
			<span class="label label-primary">Debit Note Date</span> 
			<input type="text"	name="dn_date" class="form-control datepicker"	required="required">
			</div>
			
			<div class="col-md-2">
			<span class="label label-primary">Debit Note Attachment</span> 
			<input type="file" name="dn_attachment" id="dn_attachment" class="form-control">
			</div>
			<div class="col-md-1">
			<span class="label label-primary">
				<i class="fa fa-eur"></i>
				<i class="fa fa-arrow-right"></i>
				<i class="fa fa-usd"></i>Factor</span> 
			<input name="conv_factor" id="conv_factor" class="form-control" value="1" >
			</div>
			
			</div>
			<div class="row">
			<div class="col-md-7" id="commission_info"></div>
			<div class="col-md-3 col-md-offset-2">
				<input type="hidden" name="reason_code" id="reason_code" value="Delay" >
			</div>
			</div>
			

		<div class="box-content">
			<div class="row">


				<div class="row-fluid">
					<div class="col-md-12">
						<div class="box-inner">


							<div class="form-group">
								<div class="hide alert badge-red " role="alert" id="warning"
									style="color: #FFFFFF;"></div>

								<div class="my-box table-responsive" id="my-box"
									style="height: 200px;">
									<table id="table_dynamic"
										class="table table-fixed table-condensed table-bordered table-hover">
										<thead>
											<tr>
												<th>Shop Order No</th>
												<th>Customer Item</th>
												<th>Article</th>
												<th>Last</th>
												<th>PO Date</th>
												<th>EX Factory</th>
												<th>Delay</th>
												<th>Unit Price</th>
												<th>Defect Quantity</th>
												<th>Gross Claim Amount</th>
												<th>Comm. Dis.</th>
												<th>Claim%</th>
												<th>Defect Value</th>
												<th>Conv. Value</th>
												<th></th>
											</tr>
										</thead>
										<tbdoy>
										<tr></tr>
										<tbody></tbody>

										</tbdoy>
									</table>
								</div>
							</div>

							<div class="pull-right">
								<span class="label label-success">Total Discont :</span> <input
									type="hidden" name="h_total_dis_amount" id="h_total_dis_amount" />
								<span id="total_dis_amount"></span>
								<span class="label label-success">Conv. Total Discont :</span> <input
									type="hidden" name="h_conv_total_dis_amount" id="h_conv_total_dis_amount" />
								<span id="conv_total_dis_amount"></span>
							</div>
							<hr />

							<div lcas="row">
								<div class="col-md-6">
									<div class="row-fluid">
										<div class="col-md-4">
											<span class="label label-primary">SHOP ORDER</span><br /> <input
												id="shop_order_no" type="text" class=" form-control"
												placeholder="Shop Order" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">CUSTOMER ITEM</span><br />
											<span id="cust_item_no" class="label label-default"></span> <input
												id="h_cust_item_no" type="hidden" class=" form-control"
												placeholder="Customer Article" />
										</div>

										<div class="col-md-3">
											<span class="label label-primary">APEX SALES PART</span><br />
											<span id="apex_sales_part" class="label label-default"></span>
											<input id="h_apex_sales_part" type="hidden"
												class=" form-control" placeholder="Article" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">LAST</span><br /> <span
												id="last" class="label label-default"></span> <input
												id="h_last" type="hidden" class=" form-control"
												placeholder="Last" />
										</div>

										<div class="col-md-1">
											<span class="label label-primary">Ord.Qty</span><br /> <span
												id="totalqty" class="label label-default"></span> <input
												id="h_totalqty" type="hidden" class=" form-control"
												placeholder="order qty" />
										</div>


									</div>

								</div>
								<div class="col-md-6">
									<div class="row">
										<div class="col-md-2">
											<span class="label label-primary">PO DATE</span><br /> <span
												id="cust_po_date" class="label label-default"></span> <input
												id="h_cust_po_date" type="hidden" class=" form-control"
												placeholder="Last" />
										</div>
										<!--
										<div class="col-md-2"><span class="label label-primary">UNIT PRICE</span><br/><span id="price" class="label label-default"></span>
										-->
										<input id="h_price" type="hidden" class=" form-control"
											placeholder="Price" />
										<!-- </div>	-->
										<div class="col-md-3">
											<span class="label label-primary">EX-FACTORY</span><br /> <input
												type="text" value="" class=" form-control"
												placeholder="X-Factory" id="ex_factory_date" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">QTY</span><br /> <input
												type="text" value="0" class=" form-control"
												placeholder="Qty" id="Quantity"
												onkeypress="return isNumberKey(event)" />
										</div>

										<div class="col-md-2">
											<span class="label label-primary">DISC %</span><br /> <input
												type="text" value="0" class="form-control" id="discount"
												placeholder="Disc %" onkeypress="return isNumberKey(event)" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">DISC AMT</span><br /> <input
												type="text" value="0" class="form-control" id="discount_val"
												placeholder="Disc Val"
												onkeypress="return isNumberKey(event)" />
										</div>

										<div class="col-md-1">
											<button id="addButton" type="button"
												class="btn btn-primary btn-sm">
												<i class="fa fa-plus"></i>
											</button>
										</div>
									</div>
								</div>
							</div>


						</div>

					</div>

				</div>
			</div>
		</div>
		<div class="box-header">
			<label>Remarks</label>
		</div>

		<div class="paper">
		    <div class="paper-content">
		       <textarea class="" name="remarks"
					cols="" rows=""></textarea>
		    </div>
		</div>

		
		<div class="box-header">
			<button type="submit" name="Save" value="Save"
				class="btn btn-success btn-mini " id="save">
				<i class="fa fa-save"></i> Save
			</button>
		</div>
	</div>
</form>


<head></head>
<body></body>


<script type="text/javascript">

$("document").ready(function () {


var trid = 1;
$("#shop_order_no").attr("disabled", "disabled");

$("#cust_code").select2();
$("#payment").select2();

$("#season").select2();

$("#dataTable").dataTable();

$("body").on("change", "#cust_code", function () {
	var customer = $(this).val();
	console.log(customer);
	$.ajax({
		url: "methods/commission_info.php",
		type: "POST",
		data: {token: "comission_info", customer: customer},
		beforeSend: function () {
			$("#commission_info").html("<i class='fa fa-spinner fa-spin'></i>  Loading");
		},
		success: function (result) {
			$("#commission_info").html(result);
			$("#shop_order_no").removeAttr('disabled');
			Remove_all_row();
		}
	});

});


$('body').on('blur', '#shop_order_no', function (event) {

var shop_order = $(this).val().trim();
$.ajax({
url: "shop_order.php",
type: "POST",
data: {token: "shop_order_dtls", input: shop_order},
dataType: "json",
success: function (data) {

var article = '';
var last = '';
var pice = '';
var order_id = '';
var cust_item_no = '';
var cust_po_date = '';
var price = '';
var totalqty = '';

$.each(data, function (i, e) {

article = e.apex_sales_part;
if (article != '') {
article = e.apex_sales_part;
last = e.last;
pice = e.price;
order_id = e.order_id;
cust_item_no = e.cust_item_no;
totalqty = e.totalqty;
var cust_po_date = e.cust_po_date;

cust_po_date = cust_po_date.substring(0, 10);
price = e.price;
} else if (shop_order != '' && article == '') {

}

$("#h_cust_item_no").val(cust_item_no);
$("#cust_item_no").html(cust_item_no);

$("#h_apex_sales_part").val(article);
$("#apex_sales_part").html(article);

$("#h_last").val(last);
$("#last").html(last);

$("#h_cust_po_date").val(cust_po_date);
$("#cust_po_date").html(cust_po_date);

$("#h_totalqty").val(totalqty);
$("#totalqty").html(totalqty);

$("#h_price").val(price);
//	$("#price").html(price);

});

}
});

});

function Remove_all_row() {
$('.deleteButton').each(function () {
$(this).closest('tr').remove();
});

}


$('body').on('keypress', '#ex_factory_date', function (event) {

var x = event.which;

if (x == 32) {
var v1 = $('#shop_order_no').val().trim();
var returnfield = "Ex_Factory_Date";
var field_id = $(this).attr('id');

var dataSource = '<?php echo base64_encode("(SELECT INV.SHOP_ORDER, SH.[Ex_Factory_Date] FROM [IFS_SHIPMENT] SH, [IFS_CUSTOMER_ORDER_INV_JOIN] INV,  [IFS_CUSTOMER_ORDER_INV_HEAD_UIV] INVH   WHERE INV.INVOICE_ID= INVH.INVOICE_ID AND INVH.SHIPMENT_ID=SH.SHIPMENT_ID   GROUP BY INV.SHOP_ORDER, SH.[Ex_Factory_Date]) a "); ?>';
var condition = "  UPPER(shop_order)='" + v1 + "'";
search_helper(dataSource, condition, returnfield, field_id);
$('#search_val').show();
return false;
}
});



$('body').on('keypress', '#shop_order_no', function (event) {

var x = event.which;

if (x == 32) {

var v2 = $(this).val().trim();
var v1 = $('#cust_code').val().trim();
var season = $('#season').val().trim();

var returnfield = "shop_order_no";

var field_id = $(this).attr('id');
var dataSource = '<?php echo base64_encode("tbl_released_order_om"); ?>';
var condition = " cust_code='" + v1 + "' AND UPPER(shop_order_no)  like UPPER('%" + v2 + "%')";

search_helper(dataSource, condition, returnfield, field_id);
$('#search_val').show();
return false;

/* $.ajax({
type:"get",
url:"shop_order.php",
success:function(result){
$("#modal_body").html(result); 		
}
});
 
$( "#shop_order_dtls" ).dialog({
height: "auto",
width: "auto",
position: "top",
modal: true,
title: "SHOP ORDER DETAILS",
buttons:
{
"Ok": function() {
$(this).dialog( "close" );
}
}
 
});
*/

}
});



$("body").on("submit", "#cn_delay_discount_form", function (event) {

var count = document.getElementById("table_dynamic").getElementsByTagName("tr").length;
// var count = $('#table_dynamic').children('tr').length;
if (count < 3) {
alert("There is no row added.");
event.preventDefault();
} else {
r = confirm("Do you want to save data ??");
if (r == true) {
return;
} else {
event.preventDefault();
}
}

});



var index = -1;
//38 up, 40down
/* 
$(document).keydown(function(e) {
 
if (e.keyCode === 40) {
index = (index + 1 >= $('td.can_be_selected').length) ? $('td.can_be_selected').length - 1 : index + 1;
$('td.can_be_selected').removeClass('background_color_grey');
$('td.can_be_selected:eq(' + index + ')').addClass('background_color_grey');
$('#medicine').val('');
return false;
}
if (e.keyCode === 38) {
index = (index == 0) ? 0 : index - 1;
$('td.can_be_selected').removeClass('background_color_grey');
$('td.can_be_selected:eq(' + index + ')').addClass('background_color_grey');
$('#medicine').val('');
return false;
}
 
if (e.keyCode === 13) {
var medicine=$('#medicine').val();
if(medicine==''){
index = (index == 0) ? 0 : index - 1;
var row_id= $('td.background_color_grey').closest('tr').attr('id');
var result=$("#result_value"+row_id).val();
 
$('#medicine').val(result);
return false;
}
 
}
 
 
});
*/





$('body').on("click", ".deleteButton", function (e) {
var target = e.target;
$(target).closest('tr').remove();
total_cal();

});
//$("#medicine").select2();

function cm_discount_calc() {

var Qty = $("#Quantity").val();
var price = $("#h_price").val();
var gross = Qty * price;
var ncd_p = $("#ncd").val();
var ncd_val = 0;
var c1_p = $("#Commission1").val();
var c1_val = 0;
var c2_p = $("#Commission2").val();
var c2_val = 0;
var discount_val = 0;

if (ncd_p > 0) {
ncd_val = (gross * (ncd_p / 100));
}
if (c1_p > 0) {
c1_val = ((gross - ncd_val) * (c1_p / 100));
}
if (c2_p > 0) {
c2_val = ((gross - ncd_val - c1_val) * (c2_p / 100));
}
var cm_dis = ncd_val + c1_val + c2_val;
return cm_dis;
}

$("body").on("blur", "#discount", function () {

var discount_p = $("#discount").val();
var Qty = $("#Quantity").val();
var price = $("#h_price").val();
price = roundToTwo(price);
var gross = Qty * price;

var cm_dis = cm_discount_calc();



if (discount_p > 0) {
discount_val = ((gross - cm_dis) * (discount_p / 100));
//discount_val=discount_val.toFixed(2);
$("#discount_val").val(discount_val);

}

});


$("body").on("blur", "#discount_val", function () {

var discount_val = $(this).val();
var Qty = $("#Quantity").val();
var price = $("#h_price").val();
price = roundToTwo(price);
var gross = Qty * price;

var cm_dis = cm_discount_calc();

if (discount_val > 0) {
discount_p = (discount_val / (gross - cm_dis)) * 100;
//discount_p=discount_p.toFixed(2);
$("#discount").val(discount_p);


}

});



$("body").on("click","#addButton",function () {

var shop_order_no = $("#shop_order_no").val();
var result = "0";

var conv_factor=$("#conv_factor").val();
if(conv_factor==""){
	conv_factor=1;
}else{
	conv_factor=parseFloat(conv_factor);
}



if (shop_order_no == '') {
alert("Sorry!!! Please enter a Shop Order No.");
$("#shop_order_no").focus();
return;
}

$(".shop_dup").each(function () {
var chk_med = $(this).val();
if (shop_order_no == chk_med) {
alert("Sorry!!! This Shop Order already added into list...");
result = "1";
return;
}
});
if (result == "1") {
return;
}
var apex_sales_part = $("#h_apex_sales_part").val();
var last = $("#h_last").val();
var cust_item_no = $("#h_cust_item_no").val();
var cust_po_date = $("#h_cust_po_date").val();

var ex_factory_date = $("#ex_factory_date").val();
ex_factory = ex_factory_date.substring(0, 10);

var start = new Date(cust_po_date),
end = new Date(ex_factory),
diff = new Date(end - start),
delay = diff / 1000 / 60 / 60 / 24;

var discount_p = $("#discount").val();
var Qty = $("#Quantity").val();
var price = $("#h_price").val();
price = roundToTwo(price);
var gross = Qty * price;
var ncd_p = $("#ncd").val();
var ncd_val = 0;
var c1_p = $("#Commission1").val();
var c1_val = 0;
var c2_p = $("#Commission2").val();
var c2_val = 0;
var discount_val = 0;
$("#discount_val").val();


if (ncd_p > 0) {
ncd_val = (gross * (ncd_p / 100));
}
if (c1_p > 0) {
c1_val = ((gross - ncd_val) * (c1_p / 100));
}
if (c2_p > 0) {
c2_val = ((gross - ncd_val - c1_val) * (c2_p / 100));
}
var cm_dis = ncd_val + c1_val + c2_val;

if (discount_p > 0) {
discount_val = ((gross - cm_dis) * (discount_p / 100));
}
discount_val = discount_val;

var convDisVal=discount_val*conv_factor;

var new_row;
new_row = '<tr id="' + trid + '" class="info"><td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="' + shop_order_no + '"/>' + shop_order_no + '</td>';
new_row += '<td><input type="hidden" name="cust_item_no[]" value="' + cust_item_no + '"/>' + cust_item_no + '</td>';
new_row += '<td><input type="hidden" name="apex_sales_part[]" value="' + apex_sales_part + '"/>' + apex_sales_part + '</td>';
new_row += '<td><input type="hidden" name="last[]" value="' + last + '"/>' + last + '</td>';
new_row += '<td><input type="hidden" name="cust_po_date[]" value="' + cust_po_date + '"/>' + cust_po_date + '</td>';
new_row += '<td><input type="hidden" name="ex_factory_date[]" value="' + ex_factory + '"/>' + ex_factory + '</td>';
new_row += '<td><input type="hidden" name="delay[]" value="' + delay + '"/>' + delay + '</td>';
new_row += '<td><input type="hidden" name="price[]" value="' + price + '"/>' + roundToTwo(price) + '</td>';
new_row += '<td><input type="hidden" name="quantity[]" value="' + Qty + '"/>' + Qty + '</td>';
new_row += '<td><input type="hidden" name="amount[]"  value="' + gross + '"/>' + roundToTwo(gross) + '</td>';
new_row += '<td><input type="hidden" name="c_discount[]" value="' + cm_dis + '"/>' + roundToTwo(cm_dis) + '</td>';
new_row += '<td><input type="hidden" name="discount_p[]" value="' + discount_p + '"/>' + roundToTwo(discount_p) + '</td>';
new_row += '<td><input type="hidden" name="discount_val[]" class="dynamic_row_amount" value="' + discount_val + '"/>' + roundToTwo(discount_val) + '</td>';
new_row += '<td><input type="hidden" name="conv_discount_val[]" class="conv_discount_val_row" value="' + convDisVal + '"/>' + roundToTwo(convDisVal) + '</td>';
new_row += '<td><i class="deleteButton fa fa-close"><i/></td></tr>';


$("#table_dynamic").append(new_row);
$("#shop_order_no").focus();

total_cal();

clear_field();

$('#ncd').prop('readonly', true);
$('#Commission1').prop('readonly', true);
$('#Commission2').prop('readonly', true);

$('#payment').prop('readonly', true);


var obj = $('.my-box');
var t = obj.val();
if (obj.length) {
// to put cursor at the end
obj.focus().val(obj.val());
// to scroll the textarea
obj.scrollTop(obj.height());

}

amount = 0;

});





});

function clear_field() {
	$("#shop_order_no").val("");
	$("#Quantity").val(0);
	$("#h_price").val(0);
	$("#h_apex_sales_part").val("");
	$("#h_last").val("");
	$("#h_cust_item_no").val("");
	$("#h_cust_po_date").val("");
	$("#price").html("");
	$("#apex_sales_part").html("");
	$("#last").html("");
	$("#cust_item_no").html("");
	$("#cust_po_date").html("");
	$("#ex_factory_date").val("");
	$("#discount").val(0);
	$("#discount_val").val(0);

	$("#h_totalqty").val(0);
	$("#totalqty").html("");

}


function total_cal() {
	var total_amount = 0;

	var conv_factor=$("#conv_factor").val();
	if(conv_factor==""){
		conv_factor=1;
	}else{
		conv_factor=parseFloat(conv_factor);
	}

	$(".dynamic_row_amount").each(function () {
	total_amount += parseFloat($(this).val());
	});
	total_amount = roundToTwo(total_amount);
	$("#total_dis_amount").html(total_amount);
	$("#h_total_dis_amount").val(total_amount);

	conv_total_amount=roundToTwo(total_amount*conv_factor);

	$("#conv_total_dis_amount").html(conv_total_amount);
	$("#h_conv_total_dis_amount").val(conv_total_amount);


}

function roundToTwo(num) {
	return +(Math.round(num + "e+2") + "e-2");
}

function isNumberKey(evt)
{
	var charCode = (evt.which) ? evt.which : event.keyCode;
	if (charCode != 46 && charCode > 31
	&& (charCode < 48 || charCode > 57))
	return false;
	else
	return true;
}

function scrollToBottom(id) {
	div_height = $("#" + id).height();
	div_offset = $("#" + id).offset().top;
	window_height = $(window).height();
	$('html,body').animate({
	scrollTop: div_offset - window_height + div_height
	}, 'slow');
}


</script>

<?php
}

/**
 * Credit Note Form Submit
 * @return boolean
 */
function cn_delay_discount_form_submit() {
	//mojjammal
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	require ('../admin/connection.php');	

	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
	$msg = "Form Already Submitted ";
	message ( $msg );
	return false;
	endif;
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	$Return = odbc_autocommit ( $conn_db, FALSE );
	$season = $_POST ["season"];
	$cust_code = $_POST ["cust_code"];
	$payment = $_POST ["payment"];
	$ncd = $_POST ["ncd"];
	$reason_code = $_POST ["reason_code"];
	$Commission1 = $_POST ["Commission1"];
	$Commission2 = $_POST ["Commission2"];
	$remarks = $_POST ["remarks"];
	$dn_ref_no = $_POST ["dn_ref_no"];
	$dn_date = $_POST ["dn_date"];
	$h_total_dis_amount = $_POST ["h_total_dis_amount"];



	$entry_date = date ( "Y-m-d" );
	$cn_type = "DELAY DISCOUNT"; // this Form submited for Delay Discount


	$conv_factor=$_POST["conv_factor"];

	if($conv_factor==""){
		$conv_factor=1;
	}

	$conv_total_discount=$h_total_dis_amount*$conv_factor;


	$cn_no_old = ReturnFieldValue ( "tbl_serial_manage", "", "cn_no" );
	$cn_no = $cn_no_old + 1;
	odbc_exec ( $conn_db, "UPDATE tbl_serial_manage SET cn_no=cn_no+1" );
	
	$dn_attachment = "";
	$dn_attachment_path = "";

	if (isset($_FILES['dn_attachment'])) {
		if ($_FILES["dn_attachment"]["error"] > 0) {
			$newName = "";
			$pathAndName = "";
			echo "Error: " . $_FILES["dn_attachment"]["error"]." - No Attechment Include.";
		} else {
			$file_name = $_FILES["dn_attachment"]["name"];
			$extension = pathinfo($file_name, PATHINFO_EXTENSION);
			$newName =  'negChirge_'.uniqid($user_id). '.' .$extension;
			$pathAndName = "upload_files/" . $newName;
			move_uploaded_file($_FILES["dn_attachment"]["tmp_name"],"upload_files/" . $newName);
		}
		$dn_attachment = $newName;
		$dn_attachment_path = $pathAndName;
	}
	
	$SQL = "INSERT INTO tbl_cn_credit_note_master
	([cn_no]
	,[season]
	,[cn_type]
	,[cust_code]
	,[payment]
	,[ncd]
	,[Commission1]
	,[Commission2]
	,[total_discount]
	,[conv_total_discount]
	,[remarks]
	,[dn_ref_no]
	,[dn_date]
	,[dn_attachment]
	,[dn_attachment_path]
	,[conv_factor]
	,[reason]
	,[user_id]
	,[entry_date])
	VALUES(
	$cn_no
	,'$season'
	,'$cn_type'
	,'$cust_code'
	,'$payment'
	, $ncd
	, $Commission1
	, $Commission2
	, $h_total_dis_amount
	, $conv_total_discount
	,'$remarks'
	,'$dn_ref_no'
	,'$dn_date'
	,'$dn_attachment'
	,'$dn_attachment_path'
	,'$conv_factor'
	,'$reason_code'
	,'$user_id'
	,'$entry_date'
	)";
	
	odbc_exec ( $conn_db, $SQL );
	/* Array Value */
	$shop_order_nos = $_POST ["shop_order_no"];
	$val = ''; /* Details Data will be added into this variable for Insert Query */
	
	foreach ( $shop_order_nos as $key => $value ) {
		
		$shop_order_no=trim($value);

		$cust_item_no = $_POST ["cust_item_no"] [$key];
		$apex_sales_part = $_POST ["apex_sales_part"] [$key];
		$last = $_POST ["last"] [$key];
		$cust_po_date = $_POST ["cust_po_date"] [$key];
		$ex_factory_date = date ( "Y-m-d", strtotime ( $_POST ["ex_factory_date"] [$key] ) );
		$price = $_POST ["price"] [$key];
		$quantity = $_POST ["quantity"] [$key];
		$amount = $_POST ["amount"] [$key];
		$c_discount = $_POST ["c_discount"] [$key];
		$discount_p = $_POST ["discount_p"] [$key];
		$discount_val = $_POST ["discount_val"] [$key];
		$delay = $_POST ["delay"] [$key];

		$conv_discount_val= $discount_val* $conv_factor;
		
		$val .= "($cn_no,'$shop_order_no', '$cust_item_no', '$apex_sales_part', '$last' ,'$cust_po_date', '$ex_factory_date', $price, $quantity, $amount, $c_discount, $discount_p, $discount_val, $conv_discount_val, '$user_id', '$entry_date','$delay') ,";
	}
	
	$val = rtrim ( $val, " ," );
	
	$SQL = "INSERT INTO tbl_cn_credit_note_details
	([cn_no]
	,[shop_order_no]
	,[cust_item_no]
	,[apex_sales_part]
	,[last]
	,[cust_po_date]
	,[ex_factory_date]
	,[price]
	,[quantity]
	,[amount]
	,[c_discount]
	,[discount_p]
	,[discount_val]
	,[conv_discount_val]
	,[user_id]
	,[entry_date]
	,[delay_day])
	VALUES $val ";
	$SQL;
	odbc_exec ( $conn_db, $SQL );
	
	//echo "</div></div>";
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript"> alert("Credit Note ' . $cn_no . ' Save Successfully");	</script>';
	} else {
		odbc_rollback ( $conn_db );
	}
	odbc_close ( $conn_db );
}


/**
 * Credit Note List
 */
function cn_credit_note_list() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	
	$sql = "select * from tbl_cn_credit_note_master where user_id='$user_id' AND cn_status in(1,4)";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List</h2>

			<div class="box-icon">
						<a class="btn-close"><i class="fa fa-times"></i></a>
					</div><!--box-icon-->
		</div>
		<div class="box-content">
		<table class="table table-condensed">
			<thead>
				<tr>
					<th></th>
				</tr>
			</thead>
			<tbody>';
	while ( odbc_fetch_row ( $rs ) ) {
		$cn_type = odbc_result ( $rs, "cn_type" );
		$cn_status = odbc_result ( $rs, "cn_status" );
		
		echo '<tr>
					<td>' . odbc_result ( $rs, "cn_no" ) . '</td>
					<td>' . odbc_result ( $rs, "cust_code" ) . '</td>
					<td>' . odbc_result ( $rs, "season" ) . '</td>
					<td>' . $cn_type . '</td>
					<td>' . round ( odbc_result ( $rs, "total_discount" ), 2 ) . '</td>
					<td><a href="?token=' . md5 ( $cn_type . "_edit" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '"><i class="fa fa-edit"></i> ' . ($cn_status == 3 ? "<span class='badge badge-red'>For Review</span>" : "") . '</a></td>
					<td><a href="?token=' . md5 ( "credit_note_remove" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '"><i class="fa fa-trash-o"></i> ' . ($cn_status == 3 ? "<span class='badge badge-red'>For Remove</span>" : "") . '</a></td>
					
				</tr>';
	}
	
	echo '
			</tbody>
		</table>
		</div>
	</div>
';
}
/* Cn Credit Note Remove Start */
function credit_note_remove($cn_no) {
	//mojjammal
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	include ("../admin/connection.php");
	$cn_status = 0;
	/* Master Table Update */
	odbc_exec ( $conn_db, "UPDATE tbl_cn_credit_note_master SET cn_status=$cn_status WHERE cn_no=$cn_no " );
	cn_credit_note_list();
}

/* Cn Credit Note Update Form Start */
function cn_discount_update_form($cn_no) {
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	include ("../admin/connection.php");
	
	$SQL = "SELECT [cn_no]
      ,[cust_code]
      ,[payment]
      ,[ncd]
      ,[Commission1]
      ,[Commission2]
      ,[total_discount]
      ,(isnull([conv_factor],1) * [total_discount]) [conv_total_discount]
      ,[remarks]
      ,[cn_type]
      ,[dn_ref_no]
      ,[dn_date]
      ,[reason]
      ,isnull([conv_factor],1) [conv_factor]
      ,[user_id]
      ,[entry_date]
      ,[season] FROM tbl_cn_credit_note_master WHERE cn_status in(1,4) AND cn_no=$cn_no ";
	
	$rsm = odbc_exec ( $conn_db, $SQL );
	while ( odbc_fetch_row ( $rsm ) ) {
		$u_cast_code = trim ( odbc_result ( $rsm, "cust_code" ) );
		$u_season = odbc_result ( $rsm, "season" );
		$u_payment = odbc_result ( $rsm, "payment" );
		$u_ncd = odbc_result ( $rsm, "ncd" );
		$cn_type = strtoupper ( odbc_result ( $rsm, "cn_type" ) );
		$u_Commission1 = odbc_result ( $rsm, "Commission1" );
		$u_Commission2 = odbc_result ( $rsm, "Commission2" );
		$u_remarks = odbc_result ( $rsm, "remarks" );
		$u_h_total_dis_amount = odbc_result ( $rsm, "total_discount" );
		$u_dn_ref_no = odbc_result ( $rsm, "dn_ref_no" );
		$u_dn_date = DATE ( "Y-m-d", strtotime ( odbc_result ( $rsm, "dn_date" )) );
		$u_reason = odbc_result ( $rsm, "reason" );
		$conv_factor = odbc_result ( $rsm, "conv_factor" );
		$u_h_conv_total_discount = odbc_result ( $rsm, "conv_total_discount" );
	}
	?>

<form method="POST" action="index.php"  enctype="multipart/form-data"
	id="cn_delay_discount_update_form">
	<input type="hidden" name="sql"
		value="cn_delay_discount_update_form_submit"> <input type="hidden"
		name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
	<input type="hidden" name="cn_no" value="<?php echo $cn_no; ?>">

	<div class="box">
		<div class="box-header">
			<h2><?php echo $cn_type . " CREDIT NOTE UPDATE FORM  <strong>[CN No. " . $u_season . "/" . $u_cast_code . "/" . $cn_no . "]</strong>"; ?></h2>

			<div class="box-icon">

				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
			</div>
		</div>
		<div class="row">
			<div class="col-md-2">
				<span class="label label-primary">SEASON</span> <input type="text"
					class="form-control" id="season" name="season"
					value="<?php echo $u_season; ?>" readonly>
				
			</div>
			<div class="col-md-3">
				<span class="label label-primary">Customer</span> <SELECT
					name="cust_code" id="cust_code" CLASS="form-control"
					required="required" readonly>

                    <?php

					$SQL = "select * from tbl_cn_ncd_commission where cust_code='$u_cast_code'";
					
					$rs = odbc_exec ( $conn_db, $SQL );
					while ( odbc_fetch_row ( $rs ) ) {
						$cust_code = trim ( odbc_result ( $rs, "cust_code" ) );
						$cust_name = odbc_result ( $rs, "cust_name" );
						echo '<option value="' . $cust_code . '"  ' . ($u_cast_code == $cust_code ? "Selected" : "") . '>' . $cust_name . '</option>';
					}
					?>
				</SELECT>
		</div>
			<div class="col-md-2">
			<span class="label label-primary">Debit Note Ref No</span> 
			<input type="text"	name="dn_ref_no" class="form-control"	required="required" value="<?php echo $u_dn_ref_no; ?>" >
			</div>
			
			<div class="col-md-2">
			<span class="label label-primary">Debit Note Date</span> 
			<input type="text"	name="dn_date" class="form-control datepicker"	required="required" value="<?php echo $u_dn_date; ?>" >
			</div>
			
			<div class="col-md-3">
			<span class="label label-primary">Debit Note Attachment</span> 
			<input type="file" name="dn_attachment" id="dn_attachment" class="form-control" >
			</div>
			</div>
			<div class="row">
				<div class="col-md-7" id="commission_info">
					<div class="col-md-2">
						<span class="label label-primary">Payment </span> <input
							type="text" name="payment" id="payment"
							class="form-control input-sm" readonly
							value="<?php echo $u_payment; ?>">
					</div>
					<div class="col-md-2">
						<span class="label  label-primary">NCD </span>
						<div class="input-group">
							<input type="text" name="ncd" id="ncd" readonly
								class="form-control input-sm"
								value="<?php echo $u_ncd; ?>"> <span
								class="input-group-addon">%</span>
						</div>
					</div>
					<div class="col-md-2">
						<span class="label  label-primary">COMMISSION 1 </span>
						<div class="input-group">
							<input type="text" name="Commission1" id="Commission1" readonly
								class="form-control input-sm"
								value="<?php echo $u_Commission1; ?>"> <span
								class="input-group-addon">%</span>
						</div>
					</div>
					<div class="col-md-2">
						<span class="label  label-primary">COMMISSION 2 </span>
						<div class="input-group">
							<input type="text" name="Commission2" id="Commission2" readonly
								class="form-control input-sm"
								value="<?php echo $u_Commission2; ?>"> <span
								class="input-group-addon">%</span>
						</div>
					</div>



				</div>
				<div class="col-md-1  col-md-offset-1">
			<span class="label label-primary">
				<i class="fa fa-eur"></i>
				<i class="fa fa-arrow-right"></i>
				<i class="fa fa-usd"></i>Factor</span> 
			<input name="conv_factor" id="conv_factor" class="form-control" value="<?php echo $conv_factor; ?>" >
			</div>
				<div class="col-md-3">
					<span class="label label-primary">Reason</span>
					<SELECT name="reason_code" id="reason_code" CLASS="form-control" required="required">
						<OPTION value="Mold" <?php if ($u_reason == "Mold"){echo "Selected";} ?> >Mold</OPTION>
						<OPTION value="Delay" <?php if ($u_reason == "Delay"){echo "Selected";} ?> >Delay</OPTION>
						<OPTION value="Missing" <?php if ($u_reason == "Missing"){echo "Selected";} ?> >Missing</OPTION>
						<OPTION value="Packaging" <?php if ($u_reason == "Packaging"){echo "Selected";} ?> >Packaging</OPTION>
						<OPTION value="Wrong Shoes" <?php if ($u_reason == "Wrong Shoes"){echo "Selected";} ?> >Wrong Shoes</OPTION>
					</SELECT>
				</div>
			</div>


		<div class="box-content">
			<div class="row">


				<div class="row-fluid">
					<div class="col-md-12">
						<div class="box-inner">


							<div class="form-group">
								<div class="hide alert badge-red " role="alert" id="warning"
									style="color: #FFFFFF;"></div>

								<div class="my-box " id="my-box" style="height: 200px;">
									<div class="table-responsive">
										<table id="table_dynamic"
											class="table table-fixed table-condensed table-bordered table-hover">
											<thead>
												<tr>
													<th>Shop Order No</th>
													<th>Customer Item</th>
													<th>Article</th>
													<th>Last</th>
													<th>PO Date</th>
													<th>Ex Factory</th>
													<th>Delay</th>
													<th>Unit Price</th>
													<th>Defect Quantity</th>
													<th>Gross Claim Amount</th>
													<th>Comm. Dis.</th>
													<th>Claim%</th>
													<th>Defect Value</th>
													<th>Conv. Value</th>
													<th></th>
												</tr>
											</thead>
											<tbdoy>
									    <?php
										$trid = 500;
										$total_ds = 0;
										
										$SQL = "SELECT * FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no ";
										
										$rsd = odbc_exec ( $conn_db, $SQL );
										
										while ( odbc_fetch_row ( $rsd ) ) {
											$new_row = '';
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
											$c_discount = (odbc_result ( $rsd, "c_discount" ));
											$discount_p = (odbc_result ( $rsd, "discount_p" ));
											$discount_val =  (odbc_result ( $rsd, "discount_val" ));

											$conv_discount_val = $discount_val * $conv_factor;
											
											$new_row .= '<tr id="' . $trid . '" class="info"><td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="' . $shop_order_no . '"/>' . $shop_order_no . '</td>';
											$new_row .= '<td><input type="hidden" name="cust_item_no[]" value="' . $cust_item_no . '"/>' . $cust_item_no . '</td>';
											$new_row .= '<td><input type="hidden" name="apex_sales_part[]" value="' . $apex_sales_part . '"/>' . $apex_sales_part . '</td>';
											$new_row .= '<td><input type="hidden" name="last[]" value="' . $last . '"/>' . $last . '</td>';
											$new_row .= '<td><input type="hidden" name="cust_po_date[]" value="' . $cust_po_date . '"/>' . $cust_po_date . '</td>';
											$new_row .= '<td><input type="hidden" name="ex_factory_date[]" value="' . $ex_factory_date . '"/>' . $ex_factory_date . '</td>';
											$new_row .= '<td><input type="hidden" name="delay[]" value="' . $delay . '"/>' . $delay . '</td>';
											$new_row .= '<td><input type="hidden" name="price[]" value="' . $price . '"/>' . $price . '</td>';
											$new_row .= '<td><input type="hidden" name="quantity[]" value="' . $quantity . '"/>' . $quantity . '</td>';
											$new_row .= '<td><input type="hidden" name="amount[]"  value="' . $amount . '"/>' . $amount . '</td>';
											$new_row .= '<td><input type="hidden" name="c_discount[]" value="' . $c_discount . '"/>' . round ( $c_discount, 2 ) . '</td>';
											$new_row .= '<td><input type="hidden" name="discount_p[]" value="' . $discount_p . '"/>' . round ( $discount_p, 2 ) . '</td>';
											$new_row .= '<td><input type="hidden" name="discount_val[]" class="dynamic_row_amount" value="' . $discount_val . '"/>' . round ( $discount_val, 2 ) . '</td>';
											$new_row .= '<td><input type="hidden" name="conv_discount_val[]" class="conv_discount_val_row" value="' . $conv_discount_val . '"/>' . round ( $conv_discount_val, 2 ) . '</td>';
											$new_row .= '<td><i class="deleteButton fa fa-close"><i/></td></tr>';
											
											echo $new_row;
											
											$total_ds += $discount_val;
										}
										?>
					                        <tbody></tbody>

											</tbdoy>
										</table>
									</div>
								</div>
							</div>

							<div class="pull-right">
								<span class="label label-success">Total Discont :</span> <input
									type="hidden" name="h_total_dis_amount" id="h_total_dis_amount"
									value="<?php echo round($u_h_total_dis_amount, 2); ?>" />
								<span id="total_dis_amount"><?php echo round($u_h_total_dis_amount, 2); ?></span>


								<span class="label label-success">Total Conv. Discont :</span> <input
									type="hidden" name="h_conv_total_dis_amount" id="h_conv_total_dis_amount"
									value="<?php echo round($u_h_conv_total_dis_amount, 2); ?>" />
								<span id="conv_total_dis_amount"><?php echo round($u_h_conv_total_dis_amount, 2); ?></span>

							</div>
							<hr />

							<div lcas="row">
								<div class="col-md-6">
									<div class="row">
										<div class="col-md-4">
											<span class="label label-primary">SHOP ORDER</span><br /> <input
												id="shop_order_no" type="text" class=" form-control"
												placeholder="Shop Order" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">CUSTOMER ITEM</span><br />
											<span id="cust_item_no" class="label label-default"></span> <input
												id="h_cust_item_no" type="hidden" class=" form-control"
												placeholder="Customer Article" />
										</div>

										<div class="col-md-3">
											<span class="label label-primary">APEX SALES PART</span><br />
											<span id="apex_sales_part" class="label label-default"></span>
											<input id="h_apex_sales_part" type="hidden"
												class=" form-control" placeholder="Article" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">LAST</span><br /> <span
												id="last" class="label label-default"></span> <input
												id="h_last" type="hidden" class=" form-control"
												placeholder="Last" />
										</div>

										<div class="col-md-1">
											<span class="label label-primary">Ord.Qty</span><br /> <span
												id="totalqty" class="label label-default"></span> <input
												id="h_totalqty" type="hidden" class=" form-control"
												placeholder="order qty" />
										</div>
									</div>

								</div>
								<div class="col-md-6">
									<div class="row">
										<div class="col-md-2">
											<span class="label label-primary">PO Date</span><br /> <span
												id="cust_po_date" class="label label-default"></span> <input
												id="h_cust_po_date" type="hidden" class=" form-control"
												placeholder="Last" />
										</div>
<!--
<div class="col-md-2"><span class="label label-primary">UNIT PRICE</span><br/><span id="price" class="label label-default"></span>
-->
										<input id="h_price" type="hidden" class=" form-control"
											placeholder="Price" />
										<!-- </div>	-->
										<div class="col-md-3">
											<span class="label label-primary">EX-FACTORY</span><br /> <input
												type="text" value="" class=" form-control"
												placeholder="X-Factory" id="ex_factory_date" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">QTY</span><br /> <input
												type="text" value="0" class=" form-control"
												placeholder="Qty" id="Quantity"
												onkeypress="return isNumberKey(event)" />
										</div>

										<div class="col-md-2">
											<span class="label label-primary">DISC %</span><br /> <input
												type="text" value="0" class="form-control" id="discount"
												placeholder="Disc %" onkeypress="return isNumberKey(event)" />
										</div>
										<div class="col-md-2">
											<span class="label label-primary">DISC AMT</span><br /> <input
												type="text" value="0" class="form-control" id="discount_val"
												placeholder="Disc Val"
												onkeypress="return isNumberKey(event)" />
										</div>

										<div class="col-md-1">
											<button id="addButton" type="button"
												class="btn btn-primary btn-sm">
												<i class="fa fa-plus"></i>
											</button>
										</div>
									</div>
								</div>
							</div>


						</div>

					</div>

				</div>
			</div>
		</div>

		<div class="box-header">Remarks</div>
		<textarea class="form-control" name="remarks" cols="" rows=""><?php echo $u_remarks; ?>  </textarea>
		<div class="box-header">
			<button type="submit" name="Save" value="Update"
				class="btn btn-success btn-mini " id="save">
				<i class="fa fa-save"></i> Update
			</button>
		</div>
	</div>
</form>


<head></head>
<body></body>


<script type="text/javascript">

            $(function () {


            var trid = 1;

            $("#cust_code").select2();
            //$("#payment").select2();

            //$("#season").select2();

            $("#dataTable").dataTable();

            $("body").on("change", "#cust_code", function () {
            var customer = $(this).val();
            console.log(customer);
            $.ajax({
            url: "methods/commission_info.php",
            type: "POST",
            data: {token: "comission_info", customer: customer},
            beforeSend: function () {
            $("#commission_info").html("");
            $("#commission_info").html("<i class='fa fa-spinner fa-spin'></i>  Loading");
            },
            success: function (result) {
            $("#commission_info").html(result);
            $("#shop_order_no").removeAttr('disabled');
            Remove_all_row();
            }
            });

            });


            $('body').on('blur', '#shop_order_no', function (event) {

            var shop_order = $(this).val().trim();
            $.ajax({
            url: "shop_order.php",
            type: "POST",
            data: {token: "shop_order_dtls", input: shop_order},
            dataType: "json",
            success: function (data) {

            var article = '';
            var last = '';
            var pice = '';
            var order_id = '';
            var cust_item_no = '';
            var cust_po_date = '';
            var price = '';
            var totalqty = '';

            $.each(data, function (i, e) {

            article = e.apex_sales_part;
            if (article != '') {
	            article = e.apex_sales_part;
	            last = e.last;
	            pice = e.price;
	            order_id = e.order_id;
	            cust_item_no = e.cust_item_no;
	            totalqty = e.totalqty;
	            var cust_po_date = e.cust_po_date;

	            cust_po_date = cust_po_date.substring(0, 10);
	            price = e.price;
            } else if (shop_order != '' && article == '') {

            }

            $("#h_cust_item_no").val(cust_item_no);
            $("#cust_item_no").html(cust_item_no);

            $("#h_apex_sales_part").val(article);
            $("#apex_sales_part").html(article);

            $("#h_last").val(last);
            $("#last").html(last);

            $("#h_cust_po_date").val(cust_po_date);
            $("#cust_po_date").html(cust_po_date);

            $("#h_totalqty").val(totalqty);
            $("#totalqty").html(totalqty);

            $("#h_price").val(price);
            //	$("#price").html(price);

            });

            }
            });

            });


            function Remove_all_row() {
            $('.deleteButton').each(function () {
            $(this).closest('tr').remove();
            });

            }


            $('body').on('keypress', '#ex_factory_date', function (event) {

            var x = event.which;

            if (x == 32) {
            var v1 = $('#shop_order_no').val().trim();
            var returnfield = "Ex_Factory_Date";
            var field_id = $(this).attr('id');

            var dataSource = '<?php echo base64_encode("(SELECT INV.SHOP_ORDER, SH.[Ex_Factory_Date] FROM [IFS_SHIPMENT] SH, [IFS_CUSTOMER_ORDER_INV_JOIN] INV,  [IFS_CUSTOMER_ORDER_INV_HEAD_UIV] INVH   WHERE INV.INVOICE_ID= INVH.INVOICE_ID AND INVH.SHIPMENT_ID=SH.SHIPMENT_ID   GROUP BY INV.SHOP_ORDER, SH.[Ex_Factory_Date]) a "); ?>';
            var condition = "  UPPER(shop_order)='" + v1 + "'";
            search_helper(dataSource, condition, returnfield, field_id);
            $('#search_val').show();
            return false;
            }
            });



            $('body').on('keypress', '#shop_order_no', function (event) {

            var x = event.which;

            if (x == 32) {

            var v2 = $(this).val().trim();
            var v1 = $('#cust_code').val().trim();
            var season = $('#season').val().trim();

            var returnfield = "shop_order_no";

            var field_id = $(this).attr('id');
            var dataSource = '<?php echo base64_encode("tbl_released_order_om"); ?>';
            var condition = " cust_code='" + v1 + "' AND UPPER(shop_order_no)  like UPPER('%" + v2 + "%')";

            search_helper(dataSource, condition, returnfield, field_id);
            $('#search_val').show();
            return false;

            }
            });



            $("body").on("submit", "#cn_delay_discount_update_form", function (event) {

            var count = document.getElementById("table_dynamic").getElementsByTagName("tr").length;
            // var count = $('#table_dynamic').children('tr').length;
            if (count < 2) {
            alert("There is no row added.");
            event.preventDefault();
            } else {
            var r = confirm("Do you want to update ??")
            if (r == true) {
            return;
            } else {
            event.preventDefault();
            }
            }

            });



            var index = -1;

            $('body').on("click", ".deleteButton", function (e) {
            var target = e.target;
            $(target).closest('tr').remove();
            total_cal();

            });
            //$("#medicine").select2();


            function cm_discount_calc() {

            var Qty = $("#Quantity").val();
            var price = $("#h_price").val();
            var gross = Qty * price;
            var ncd_p = $("#ncd").val();
            var ncd_val = 0;
            var c1_p = $("#Commission1").val();
            var c1_val = 0;
            var c2_p = $("#Commission2").val();
            var c2_val = 0;
            var discount_val = 0;

            if (ncd_p > 0) {
            ncd_val = (gross * (ncd_p / 100));
            }
            if (c1_p > 0) {
            c1_val = ((gross - ncd_val) * (c1_p / 100));
            }
            if (c2_p > 0) {
            c2_val = ((gross - ncd_val - c1_val) * (c2_p / 100));
            }
            var cm_dis = ncd_val + c1_val + c2_val;
            return cm_dis;
            }

            $("body").on("blur", "#discount", function () {

            var discount_p = $("#discount").val();
            var Qty = $("#Quantity").val();
            var price = $("#h_price").val();
            price = roundToTwo(price);
            var gross = Qty * price;

            var cm_dis = cm_discount_calc();

            if (discount_p > 0) {
            discount_val = ((gross - cm_dis) * (discount_p / 100));
            //discount_val=discount_val.toFixed(2);
            $("#discount_val").val(discount_val);

            }

            });


            $("body").on("blur", "#discount_val", function () {

            var discount_val = $(this).val();
            var Qty = $("#Quantity").val();
            var price = $("#h_price").val();
            price = roundToTwo(price);
            var gross = Qty * price;

            var cm_dis = cm_discount_calc();

            if (discount_val > 0) {
            discount_p = (discount_val / (gross - cm_dis)) * 100;
            //discount_p=discount_p.toFixed(2);
            $("#discount").val(discount_p);


            }

            });



            $("#addButton").click(function () {

            var shop_order_no = $("#shop_order_no").val();
            var result = "0";

            if (shop_order_no == '') {
            alert("Sorry!!! Please enter a Shop Order No.");
            $("#shop_order_no").focus();
            return;
            }

            var conv_factor=$("#conv_factor").val();
			if(conv_factor==""){
				conv_factor=1;
			}else{
				conv_factor=parseFloat(conv_factor);
			}

            $(".shop_dup").each(function () {
            var chk_med = $(this).val();
            if (shop_order_no == chk_med) {
            alert("Sorry!!! This Shop Order already added into list...");
            result = "1";
            return;
            }
            });
            if (result == "1") {
            return;
            }
            var apex_sales_part = $("#h_apex_sales_part").val();
            var last = $("#h_last").val();
            var cust_item_no = $("#h_cust_item_no").val();
            var cust_po_date = $("#h_cust_po_date").val();

            var ex_factory_date = $("#ex_factory_date").val();
            ex_factory = ex_factory_date.substring(0, 10);

            var start = new Date(cust_po_date),
            end = new Date(ex_factory),
            diff = new Date(end - start),
            delay = diff / 1000 / 60 / 60 / 24;


            var discount_p = $("#discount").val();
            var Qty = $("#Quantity").val();
            var price = $("#h_price").val();
            price = roundToTwo(price);
            var gross = Qty * price;
            var ncd_p = $("#ncd").val();
            var ncd_val = 0;
            var c1_p = $("#Commission1").val();
            var c1_val = 0;
            var c2_p = $("#Commission2").val();
            var c2_val = 0;
            var discount_val = 0;

            //discount_val=parseFloat($("#discount_val").val());



            if (ncd_p > 0) {
            ncd_val = (gross * (ncd_p / 100));
            }
            if (c1_p > 0) {
            c1_val = ((gross - ncd_val) * (c1_p / 100));
            }
            if (c2_p > 0) {
            c2_val = ((gross - ncd_val - c1_val) * (c2_p / 100));
            }
            var cm_dis = ncd_val + c1_val + c2_val;

            if (discount_p > 0) {
            discount_val = ((gross - cm_dis) * (discount_p / 100));
            }
            discount_val = discount_val;

			           
			var convDisVal=discount_val*conv_factor;

			var new_row;
			new_row = '<tr id="' + trid + '" class="info"><td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="' + shop_order_no + '"/>' + shop_order_no + '</td>';
			new_row += '<td><input type="hidden" name="cust_item_no[]" value="' + cust_item_no + '"/>' + cust_item_no + '</td>';
			new_row += '<td><input type="hidden" name="apex_sales_part[]" value="' + apex_sales_part + '"/>' + apex_sales_part + '</td>';
			new_row += '<td><input type="hidden" name="last[]" value="' + last + '"/>' + last + '</td>';
			new_row += '<td><input type="hidden" name="cust_po_date[]" value="' + cust_po_date + '"/>' + cust_po_date + '</td>';
			new_row += '<td><input type="hidden" name="ex_factory_date[]" value="' + ex_factory + '"/>' + ex_factory + '</td>';
			new_row += '<td><input type="hidden" name="delay[]" value="' + delay + '"/>' + delay + '</td>';
			new_row += '<td><input type="hidden" name="price[]" value="' + price + '"/>' + roundToTwo(price) + '</td>';
			new_row += '<td><input type="hidden" name="quantity[]" value="' + Qty + '"/>' + Qty + '</td>';
			new_row += '<td><input type="hidden" name="amount[]"  value="' + gross + '"/>' + roundToTwo(gross) + '</td>';
			new_row += '<td><input type="hidden" name="c_discount[]" value="' + cm_dis + '"/>' + roundToTwo(cm_dis) + '</td>';
			new_row += '<td><input type="hidden" name="discount_p[]" value="' + discount_p + '"/>' + roundToTwo(discount_p) + '</td>';
			new_row += '<td><input type="hidden" name="discount_val[]" class="dynamic_row_amount" value="' + discount_val + '"/>' + roundToTwo(discount_val) + '</td>';
			new_row += '<td><input type="hidden" name="conv_discount_val[]" class="conv_discount_val_row" value="' + convDisVal + '"/>' + roundToTwo(convDisVal) + '</td>';
			new_row += '<td><i class="deleteButton fa fa-close"><i/></td></tr>';


            $("#table_dynamic").append(new_row);
            $("#shop_order_no").focus();

            total_cal();

            clear_field();

            $('#ncd').prop('readonly', true);
            $('#Commission1').prop('readonly', true);
            $('#Commission2').prop('readonly', true);

            $('#payment').prop('readonly', true);


            var obj = $('.my-box');
            var t = obj.val();
            if (obj.length) {
            // to put cursor at the end
            obj.focus().val(obj.val());
            // to scroll the textarea
            obj.scrollTop(obj.height());

            }

            amount = 0;

            });





            });

            function clear_field() {
            $("#shop_order_no").val("");
            $("#Quantity").val(0);
            $("#h_price").val(0);
            $("#h_apex_sales_part").val("");
            $("#h_last").val("");
            $("#h_cust_item_no").val("");
            $("#h_cust_po_date").val("");
            $("#price").html("");
            $("#apex_sales_part").html("");
            $("#last").html("");
            $("#cust_item_no").html("");
            $("#cust_po_date").html("");
            $("#ex_factory_date").val("");
            $("#discount").val(0);
            $("#discount_val").val(0);

            $("#h_totalqty").val(0);
            $("#totalqty").html("");

            }


			function total_cal() {
				var total_amount = 0;

				var conv_factor=$("#conv_factor").val();
				if(conv_factor==""){
					conv_factor=1;
				}else{
					conv_factor=parseFloat(conv_factor);
				}

				$(".dynamic_row_amount").each(function () {
				total_amount += parseFloat($(this).val());
				});
				total_amount = roundToTwo(total_amount);
				$("#total_dis_amount").html(total_amount);
				$("#h_total_dis_amount").val(total_amount);

				conv_total_amount=roundToTwo(total_amount*conv_factor);

				$("#conv_total_dis_amount").html(conv_total_amount);
				$("#h_conv_total_dis_amount").val(conv_total_amount);


			}


            function roundToTwo(num) {

            return +(Math.round(num + "e+2") + "e-2");
            }

            function isNumberKey(evt) {

            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode != 46 && charCode > 31
            && (charCode < 48 || charCode > 57))
            return false;
            else
            return true;
            }

            function scrollToBottom(id) {
            div_height = $("#" + id).height();
            div_offset = $("#" + id).offset().top;
            window_height = $(window).height();
            $('html,body').animate({
            scrollTop: div_offset - window_height + div_height
            }, 'slow');
            }


            </script>


<?php
}

/* Cn Credit Note Update Form End */
function cn_delay_discount_update_form_submit() {
	//mojjammal
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	require ('../admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
    endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	
	if ($_POST ["Save"] == "Update") {
		
		$season = $_POST ["season"];
		$cust_code = $_POST ["cust_code"];
		$payment = $_POST ["payment"];
		$ncd = $_POST ["ncd"];
		$Commission1 = $_POST ["Commission1"];
		$Commission2 = $_POST ["Commission2"];
		$h_total_dis_amount = $_POST ["h_total_dis_amount"];
		$h_conv_total_dis_amount = $_POST ["h_conv_total_dis_amount"];
		$entry_date = date ( "Y-m-d" );
		$cn_no = $_POST ["cn_no"];
		$remarks = $_POST ["remarks"];
		$dn_ref_no = $_POST ["dn_ref_no"];
		$dn_date = $_POST ["dn_date"];
		$reason_code = $_POST ["reason_code"];
		$conv_factor= $_POST["conv_factor"];

		if($conv_factor=="")
			$conv_factor=1;

		$conv_total_discount=$h_total_dis_amount*$conv_factor;
		
		/* $dn_attachment = "";
		$dn_attachment_path = ""; */
		if (!empty($_FILES["dn_attachment"]["tmp_name"])) {
			$newName = "";
			$pathAndName = "";
			if ($_FILES["dn_attachment"]["error"] > 0) {
				echo "Error: " . $_FILES["dn_attachment"]["error"];
			} else {
				$file_name = $_FILES["dn_attachment"]["name"];
				$extension = pathinfo($file_name, PATHINFO_EXTENSION);
				$newName =  'negChirge_'.uniqid($user_id). '.' .$extension;
				$pathAndName = "upload_files/" . $newName;
				move_uploaded_file($_FILES["dn_attachment"]["tmp_name"],"upload_files/" . $newName);
			}
			$dn_attachment = $newName;
			$dn_attachment_path = $pathAndName;
			
			odbc_exec ( $conn_db, "UPDATE tbl_cn_credit_note_master SET dn_attachment='$dn_attachment', dn_attachment_path='$dn_attachment_path' WHERE cn_no=$cn_no " );
		}
		
		/* Master Table Update */
		odbc_exec ( $conn_db, "UPDATE tbl_cn_credit_note_master SET total_discount=$h_total_dis_amount, conv_total_discount=$conv_total_discount,
		 remarks='$remarks', dn_ref_no='$dn_ref_no', dn_date='$dn_date', reason='$reason_code', conv_factor=$conv_factor WHERE cn_no=$cn_no " );
		
		/* Array Value */
		$shop_order_no = $_POST ["shop_order_no"];
		
		$sql_h = "INSERT INTO [tbl_cn_credit_note_details_h]
		([sl]			      ,[cn_no]
	      ,[shop_order_no]	  ,[cust_item_no]
	      ,[apex_sales_part]  ,[last]
	      ,[cust_po_date]	      ,[ex_factory_date]
	      ,[price]	      ,[quantity]
	      ,[amount]	      ,[c_discount], conv_factor
	      ,[discount_p]	      ,[discount_val], [conv_total_discount]
	      ,[user_id]	      ,[entry_date])
		SELECT [sl]	      ,[cn_no]
	      ,[shop_order_no]	      ,[cust_item_no]
	      ,[apex_sales_part]	      ,[last]
	      ,[cust_po_date]	      ,[ex_factory_date]
	      ,[price]	      ,[quantity]
	      ,[amount]	      ,[c_discount], conv_factor
	      ,[discount_p]	      ,[discount_val], [conv_total_discount]
	      ,[user_id]	      ,[entry_date]
	    FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no";
		
		odbc_exec ( $conn_db, $sql_h ); // Insert Into history
		
		odbc_exec ( $conn_db, "DELETE FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no" );
		
		$val = ''; /* Details Data will be added into this variable for Insert Query */
		
		foreach ( $shop_order_no as $key => $value ) {
			
			$cust_item_no = $_POST ["cust_item_no"] [$key];
			$apex_sales_part = $_POST ["apex_sales_part"] [$key];
			$last = $_POST ["last"] [$key];
			$cust_po_date = $_POST ["cust_po_date"] [$key];
			$ex_factory_date = $_POST ["ex_factory_date"] [$key];
			$price = $_POST ["price"] [$key];
			$quantity = $_POST ["quantity"] [$key];
			$amount = $_POST ["amount"] [$key];
			$c_discount = $_POST ["c_discount"] [$key];
			$discount_p = $_POST ["discount_p"] [$key];
			$discount_val = $_POST ["discount_val"] [$key];
			$conv_discount_val = $_POST ["conv_total_discount"] [$key];
			
			$val .= "($cn_no,'$value', '$cust_item_no', '$apex_sales_part', '$last' ,'$cust_po_date', '$ex_factory_date', $price, $quantity, $amount, $c_discount, $discount_p, $discount_val, $conv_total_discount, '$user_id', '$entry_date') ,";
		}
		
		$val = rtrim ( $val, " ," );
		
		$SQL = "INSERT INTO tbl_cn_credit_note_details
					([cn_no]
			           ,[shop_order_no]
			           ,[cust_item_no]
			           ,[apex_sales_part]
			           ,[last]
			           ,[cust_po_date]
			           ,[ex_factory_date]
			           ,[price]
			           ,[quantity]
			           ,[amount]
			           ,[c_discount]
			           ,[discount_p]
			           ,[discount_val]
			           ,[conv_total_discount]
			           ,[user_id]
			           ,[entry_date])
				 VALUES $val ";
		
		odbc_exec ( $conn_db, $SQL );
		
		echo "</div></div>";
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">	alert("Credit Note ' . $cn_no . ' Update Successfully");	</script>';
		} else {
			odbc_rollback ( $conn_db );
		}
		odbc_close ( $conn_db );
	}
}
?>



<style type="text/css">
.search_data_table table {
	border: 1px solid #ccc;
}

.can_be_selected {
	border: 1px solid #696;
}

.background_color_grey {
	background: #ccc;
}
</style>

<style type="text/css">
.badge-red {
	background: red;
}

.my-box {
	max-height: 200px;
	/*overflow:hidden;*/
	overflow: auto;
	text-align: left;
}

.input-boro {
	width: 300px;
}

.input-moddom {
	width: 100px;
}

.input-choto {
	width: 50px;
}

.input-baccha {
	width: 30px;
}

.search-result-box {
	max-height: 500px;
	overflow: hidden;
	overflow-y: auto;
	text-align: left;
}

/* Preloader */
#preloader {
	position: fixed;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background-color: #fff;
	/* change if the mask should have another color then white */
	z-index: 99; /* makes sure it stays on top */
}

	#status {
		width: 200px;
		height: 200px;
		position: absolute;
		left: 50%;
		/* centers the loading animation horizontally one the screen */
		top: 50%; /* centers the loading animation vertically one the screen */
		background-image: url(img/preloader.gif);
		/* path to your loading animation */
		background-repeat: no-repeat;
		background-position: center;
		margin: -100px 0 0 -100px; /* is width and height divided by two */
	}

		/*
		.table-fixed thead {
		width: 97%;
		}
		.table-fixed tbody {
		height: 230px;
		overflow-y: auto;
		width: 100%;
		}
		.table-fixed thead, .table-fixed tbody, .table-fixed tr, .table-fixed td, .table-fixed th {
		display: block;
		}
		.table-fixed tbody td, .table-fixed thead > tr> th {
		float: left;
		border-bottom-width: 0;
		}
		*/


/* Google font */
@import url('https://fonts.googleapis.com/css?family=Dancing+Script');

/*
body {
  background-color: rgba(0,0,0,0.1);
}


#paper {
  width: 600px;
  height: 700px;
  position: relative;
  margin: 20px auto;
  padding-top: 40px;
  padding-bottom: 40px;
  background-color: white;
  box-shadow: 0px 0px 5px 0px #888;
}


#paper::before {
  content: '';
  width: 2px;
  height: 100%;
  position: absolute;
  top: 0;
  left: 40px;
  background-color: rgba(255,0,0,0.6);
}


#pattern {
  height: 100%;
  background-image: repeating-linear-gradient(white 0px, white 24px, teal 25px);
}


#content {
  padding-top: 6px;
  padding-left: 56px;
  padding-right: 16px;
  line-height: 25px;
  font-family: 'Dancing Script', cursive;
  font-size: 19px;
  letter-spacing: 1px;
  word-spacing: 5px;
}
*/

/*@import url(https://fonts.googleapis.com/css?family=Roboto);
@import url(https://fonts.googleapis.com/css?family=Handlee);

body {
    margin: 40px 0 0;
    background: #91D1D3;
    font-family: 'Roboto', sans-serif;
}*/

.paper {
    position: relative;
    width: 90%;
    max-width: 900px;
    min-width: 200px;
    height: 290px;
    margin: 0 auto;
    background: #fafafa;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,.3);
    font-family: 'Dancing Script', cursive;
    overflow: hidden;
}
.paper:before {
    content: '';
    position: absolute;
    top: 0; bottom: 0; left: 0;
    width: 60px;
    background: radial-gradient(#575450 6px, transparent 7px) repeat-y;
    background-size: 30px 30px;
    border-right: 3px solid #D44147;
    box-sizing: border-box;
}

.paper-content {
    position: absolute;
    top: 30px; right: 0; bottom: 30px; left: 60px;
    background: linear-gradient(transparent, transparent 28px, #91D1D3 28px);
    background-size: 30px 30px;
}

.paper-content textarea {
    width: 100%;
    max-width: 100%;
    height: 100%;
    max-height: 100%;
    line-height: 30px;
    padding: 0 10px;
    border: 0;
    outline: 0;
    background: transparent;
    font-size: 18px;
    box-sizing: border-box;
    z-index: 1;
  font-family: 'Dancing Script', cursive;
  letter-spacing: 1px;
  word-spacing: 5px;
}




</style>
