<?php
/***
 * Ajax Data Process
 */
if (isset ( $_GET ['customer'] ) && $_GET ['token'] == "cust_wise_label_setup_table") {
	if (file_exists ( "admin/connection.php" ))
		include 'admin/connection.php';
	else
		include '../admin/connection.php';
	
	?>
<table class="table table-condensed">
	<tr>
		<th>Code</th>
		<th>Misc. Material</th>
		<th>Status</th>
		<th>Sourcing</th>
		<th>Order</th>
	</tr>
	<?php
	$cust_code = $_GET ["customer"];
	$sql = "SELECT * FROM tbl_cust_wise_label_src_setup WHERE cust_code='$cust_code'";
	$r = odbc_exec ( $conn_db, $sql );
	if (odbc_num_rows ( $r ) > 0) {
		
		while ( odbc_fetch_row ( $r ) ) {
			?>
			
			<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="<?php echo odbc_result($r,"CODE");?>" /><?php echo odbc_result($r,"CODE");?></td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="<?php echo odbc_result($r,"misc_material");?>" /><?php echo odbc_result($r,"misc_material");?></td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet"
					<?php if(odbc_result($r,"STATUS")=="Not Ordered Yet") echo "SELECTED";?>>Not
					Ordered Yet</option>
				<option value="Not Required"
					<?php if(odbc_result($r,"STATUS")=="Not Required") echo "SELECTED";?>>Not
					Required</option>

		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""
					<?php if(odbc_result($r,"SOURCING")=="") echo "SELECTED";?>></option>
				<option value="Import"
					<?php if(odbc_result($r,"SOURCING")=="Import") echo "SELECTED";?>>Import</option>
				<option value="Local"
					<?php if(odbc_result($r,"SOURCING")=="Local") echo "SELECTED";?>>Local</option>
				<option value="In House"
					<?php if(odbc_result($r,"SOURCING")=="In House") echo "SELECTED";?>>In
					House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""
					<?php if(odbc_result($r,"ordered")=="") echo "SELECTED";?>></option>
				<option value="Import"
					<?php if(odbc_result($r,"ordered")=="Supplier") echo "SELECTED";?>>Supplier</option>
				<option value="Local"
					<?php if(odbc_result($r,"ordered")=="Customer") echo "SELECTED";?>>Customer</option>

		</select></td>

	</tr>
		<?php
		}
	} else {
		?>
		

													<!-- 101 -->
	<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="101" />101</td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="SHOE BOX BARCODE LABEL" />SHOE BOX BARCODE LABEL</td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet">Not Ordered Yet</option>
				<option value="Not Required">Not Required</option>
		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""></option>
				<option value="Import">Import</option>
				<option value="Local">Local</option>
				<option value="In House">In House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""></option>
				<option value="Supplier">Supplier</option>
				<option value="Customer">Customer</option>
		</select></td>

	</tr>

	<!-- 102 -->
	<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="102" />102</td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="HAND TAG" />HAND TAG</td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet">Not Ordered Yet</option>
				<option value="Not Required">Not Required</option>
		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""></option>
				<option value="Import">Import</option>
				<option value="Local">Local</option>
				<option value="In House">In House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""></option>
				<option value="Supplier">Supplier</option>
				<option value="Customer">Customer</option>
		</select></td>

	</tr>

	<!-- 103 -->
	<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="103" />103</td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="SECURITY LABEL" />SECURITY LABEL</td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet">Not Ordered Yet</option>
				<option value="Not Required">Not Required</option>
		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""></option>
				<option value="Import">Import</option>
				<option value="Local">Local</option>
				<option value="In House">In House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""></option>
				<option value="Supplier">Supplier</option>
				<option value="Customer">Customer</option>
		</select></td>

	</tr>

	<!-- 104 -->
	<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="104" />104</td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="MASTER CARTOON BARCODE LABEL" />MASTER CARTOON BARCODE LABEL</td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet">Not Ordered Yet</option>
				<option value="Not Required">Not Required</option>
		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""></option>
				<option value="Import">Import</option>
				<option value="Local">Local</option>
				<option value="In House">In House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""></option>
				<option value="Supplier">Supplier</option>
				<option value="Customer">Customer</option>
		</select></td>

	</tr>



	<!-- 106 -->
	<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="106" />106</td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="PICTOGRAM" />PICTOGRAM</td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet">Not Ordered Yet</option>
				<option value="Not Required">Not Required</option>
		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""></option>
				<option value="Import">Import</option>
				<option value="Local">Local</option>
				<option value="In House">In House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""></option>
				<option value="Supplier">Supplier</option>
				<option value="Customer">Customer</option>
		</select></td>

	</tr>

	<!-- 107 -->
	<tr>
		<td><input type="hidden" class="input-mini form-control" name="code[]"
			value="107" />107</td>
		<td><input type="hidden" class="input-mini form-control" name="misc[]"
			value="LEAFLET" />LEAFLET</td>
		<td><select class="form-control" name="status[]">
				<option value="Not Ordered Yet">Not Ordered Yet</option>
				<option value="Not Required">Not Required</option>
		</select></td>
		<td><select class="form-control" name="sourcing[]">
				<option value=""></option>
				<option value="Import">Import</option>
				<option value="Local">Local</option>
				<option value="In House">In House</option>

		</select></td>
		<td><select class="form-control" name="ordered[]">
				<option value=""></option>
				<option value="Supplier">Supplier</option>
				<option value="Customer">Customer</option>
		</select></td>

	</tr>

</table>
<?php
	}
	
	exit ();
}

/**
 * **
 *
 * @author Abid
 *        
 */
class label_integration {
	
	/**
	 * Search shop order
	 */
	protected $conn_db;
	protected $conn_ifs;
	function __construct() {
		require 'admin/connection.php';
		$this->conn_db = $conn_db;
		$this->conn_ifs = $conn_ifs;
	}
	function search_shop_order_for_label() {
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		?>

<form method="post" action="home_ib.php"
	onKeyPress="return disableEnterKey(event)">
	<input type="hidden" name="sql"
		value="search_shop_order_for_label_submit" /> <input type="hidden"
		name="user_from_id" value="<?php echo uniqid(); ?>" />
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>

			<li><div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div>
					<h4>Shop Order Search</h4>
				</div>
			</div>
			<div class="container-fluid">

				<div class="row-fluid">
					<div class="col-md-4 col-md-offset-4">
						<div class="widget">
							<div class="widget-title"></div>
							<div class="padded">
								<table width=100%>
									<tr>
										<td>SEASON</td>
										<td><select name="ord_season" class="input-mini">
												<option>AW</option>
												<option>SS</option>
										</select> <select name="ord_season_year" class="input-mini">
									<?php
		for($x = date ( "y" ) + 1; $x > 14; $x --) {
			echo '<option>' . $x . '</option>';
		}
		?>
									</select></td>
									</tr>
									<tr>
										<td>CUSTOMER</td>
										<td><select name="cust_code" class="">
									<?php
		$sql = "SELECT  * FROM tbl_customer";
		$r = odbc_exec ( $this->conn_db, $sql );
		
		while ( odbc_fetch_row ( $r ) ) {
			
			echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
		}
		
		?>
									</select></td>
									</tr>
									<tr>
										<td>CUSTOMER PO NO</td>
										<td><input type="text" name="cust_po_no" class="form-control" /></td>
									</tr>
									<tr>
										<td><select name="date_field" class="input-small">
												<option value="cd_date">CD DATE</option>
												<option value="pd_date">PD DATE</option>
										</select></td>
										<td><input type="text" name="date_from"
											class="form-control datepicker  input-small"
											placeholder="Date From" /> <input type="text" name="date_to"
											class="form-control datepicker input-small"
											placeholder="Date To" /></td>
									</tr>
								</table>
							</div>
							<div class="panel-footer">
								<button type="submit" class="btn btn-default">Submit</button>
							</div>
						</div>
					</div>
				</div>
			
			<?php
	}
	function search_shop_order_for_label_submit() {
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		$ord_season = $_POST ['ord_season'];
		$ord_season_year = $_POST ['ord_season_year'];
		$cust_code = $_POST ['cust_code'];
		$cust_po_no = $_POST ['cust_po_no'];
		
		$date_field = $_POST ["date_field"];
		$date_from = $_POST ["date_from"];
		$date_to = $_POST ["date_to"];
		
		$condition = "";
		
		if ($cust_po_no != "") {
			$condition .= " and cust_po_no='$cust_po_no'";
		}
		if ($date_from != "" || $date_to != "") {
			$condition .= " and $date_field between '$date_from' AND '$date_to'";
		}
		
		?>
		
		
	
	<form method="post" action="home_ib.php" id="form"
					onKeyPress="return disableEnterKey(event)">
					<input type="hidden" name="sql" value="label_process_submit" /> <input
						type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>" />
					<div class="sidebar">
						<ul>
							<li><a href="home_ib.php?m=home"><img alt=""
									src="images/dashboard24x24.png" title="Dashboard"></a></li>

							<li><div style="color: #ACACAC; text-align: center;" id="loading">
									<img src="images/loading_transparent.gif"><br /> loading..
								</div></li>
						</ul>
					</div>
					<div class="main-area">
						<div class="table-content">
							<div class="headerbar">
								<div>
									<h4>SHOP ORDER(S) FOR LABEL INFO UPDATE</h4>
								</div>
							</div>
							<div class="container-fluid">
								<div class="row-fluid">
									<div class="col-md-12">
										<div class="widget">
											<div class="widget-title">
											Season : <?php echo $ord_season.$ord_season_year;?>
											<h4>CUSTOMER : <?php echo $cust_code;?><input type="hidden"
														name="cust_code" value="<?php echo $cust_code; ?>">
												</h4>
											CUSTOMER PO NO : <?php echo $cust_po_no;?></br> <a href="#"
													class="btn btn-primary "><i
													onclick="tableToExcel('PO_SHOP_ORDER', 'PO_SHOP_ORDER')"
													class="fa fa-file-excel-o fa-2x"></i></a>

											</div>
											<div class="padded">


												<ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
													<li class="active"><a href="#shop_orders"
														data-src="shop_orders" data-toggle="tab">SHOP ORDER</a></li>
													<li><a href="#material" data-src="material"
														data-toggle="tab">MESC. MATERIAL</a></li>
													<li class="pull-right"><button class="btn btn-success"
															type="submit">Submit</button></li>

												</ul>
												<div id="my-tab-content" class="tab-content"
													style="padding-left: 10px; height: auto;">
													<div class="tab-pane active" id="shop_orders">

														<table class="table table-bordered table-datatable"
															id="PO_SHOP_ORDER">
															<thead>
																<tr>
																	<th><input type="hidden" class="check_all" /></th>
																	<th>SHOP ORDER NO</th>
																	<th>CUST ITEM NO</th>
																	<th>CUST PO NO</th>
																	<th>PO REF NO</th>
																	<th>APEX SALES PART</th>
																	<th>LAST</th>
																	<th>CD DATE</th>
																</tr>
															</thead>
							                        <?php
		
		$operation = "SAVE";
		
		$sql = "select * from tbl_order where ord_season='$ord_season' AND ord_season_year=$ord_season_year AND cust_code='$cust_code' $condition";
		$r = odbc_exec ( $this->conn_db, $sql );
		
		$shop_order_no = "";
		$shop_order_no_chk = "";
		$re = "";
		$se = "";
		$i = 0;
		$style ="";
		while ( odbc_fetch_row ( $r ) ) {
			$rel = "";
			$seq = "";
			$order_no = odbc_result ( $r, "shop_order_no" );
			if ($order_no != '') {
				$rel = trim ( ReturnFieldValueIFS ( "ifsapp.SHOP_ORD", "ORDER_NO='" . $order_no . "' AND STATE <>'Closed'", "max( RELEASE_NO )" ) );
				$seq = trim ( ReturnFieldValueIFS ( "ifsapp.SHOP_ORD", "ORDER_NO='" . $order_no . "' AND STATE <>'Closed'", "max( SEQUENCE_NO )" ) );
				
				$rel = trim ( $rel );
				$seq = trim ( $seq );
				
				$m = '<i class="fa fa-check">';
				$style = 'class="alert alert-success"';
				if ($rel != "") {
					if (SeekRecord_ifs ( "ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV", "ORDER_NO ='$order_no'" ) == true)
						$shop_order_no_chk = $order_no;
					$re = $rel;
					$se = $seq;
				} else {
					$m = '<i class="fa fa-times">';
					$style = 'class="alert alert-danger"';
				}
			}
			
			echo '<tr ' . $style . '>
																   <td>

																		<input type="checkbox" name="chkbox[]" value="' . $i . '"> 	
																		<input type="hidden"  class="chk" name="shop_orders[]" value="' . odbc_result ( $r, "shop_order_no" ) . '">
																	    <input type="hidden" name="RELEASE_NO[]" value="' . $rel . '"/>
																	    <input type="hidden" name="SEQUENCE_NO[]" value="' . $seq . '"/>
							
																   </td>
																   <td>' . odbc_result ( $r, "shop_order_no" ) . '</td>
																   <td>' . odbc_result ( $r, "cust_item_no" ) . '</td>
																    <td>' . odbc_result ( $r, "cust_po_no" ) . '</td>
																   <td>' . odbc_result ( $r, "po_ref_no" ) . '</td>
																   <td>' . odbc_result ( $r, "apex_sales_part" ) . '</td>
																   <td>' . odbc_result ( $r, "last" ) . '</td>
																   <td>' . odbc_result ( $r, "cd_date" ) . '</td>
																  </tr>';
			$i ++;
		}
		
		?>
														</table>
														<script>
														$(function(){

															$(".check_all").on("change",function(){

																	if(this.checked){
																      $(".chk").each(function(){
																          this.checked=true;
																          $(this).closest("tr").addClass(" alert-success");
																        })              
																      }else{
																        $(".chk").each(function(){
																          this.checked=false;
																          $(this).closest("tr").removeClass(" alert-success");
																        })              
																      }

																})

															})

														</script>
													</div>

													<div class="tab-pane" id="material">
															<?php echo $shop_order_no_chk;?>
														<table class="table table-condensed">
															<tr>
																<th>Code</th>
																<th>Misc. Material</th>
																<th>Status [IB]</th>
																<th>Sourcing</th>
																<th>Notes</th>
																<th>Order Date</th>
																<th>ETA Date</th>
																<th>AWB No</th>


															</tr>
													<?php
		
		$qry = "  select som.ORDER_NO, som.RELEASE_NO, som.SEQUENCE_NO, som.CHARACTERISTIC_CODE,ica.DESCRIPTION, som.STATUS, som.STATUS_DB,
																som.SOURCING, som.SOURCING_DB, 
																som.NOTE_TEXT, som.OBJID, som.OBJVERSION, som.OBJKEY,";
		$qry .= ' som."CF$_ETA_DATE" ETA_DATE,som."CF$_IB_STATUS" IB_STATUS, som."CF$_ORDERED_BY" ORDERED_BY, som."CF$_ORDER_DATE" ORDER_DATE,
																som."CF$_RECEIVED_DATE" RECEIVED_DATE, "CF$_AWB_NO" AWB_NO 
																,som."CF$_CREATED_DATE" CREATE_DATE

																from ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV som ,ifsapp.INDISCRETE_CHARACTERISTIC ica
											   					where som.CHARACTERISTIC_CODE=ica.CHARACTERISTIC_CODE ';
		$qry .= " AND som.ORDER_NO ='$shop_order_no_chk' AND som.RELEASE_NO='$re' AND som.SEQUENCE_NO='$se' ";
		
		$rs = odbc_exec ( $this->conn_ifs, $qry );
		$r = odbc_exec ( $this->conn_ifs, $qry );
		
		if (best_odbc_num_rows ( $rs ) > 0) {
			
			$operation = "UPDATE";
			
			while ( odbc_fetch_row ( $r ) ) {
				
				$ORDER_DATE = odbc_result ( $r, "ORDER_DATE" );
				if ($ORDER_DATE != '') {
					$ORDER_DATE = Date ( "Y-m-d", strtotime ( $ORDER_DATE ) );
				}
				$RECEIVED_DATE = odbc_result ( $r, "RECEIVED_DATE" );
				if ($RECEIVED_DATE != '') {
					$RECEIVED_DATE = Date ( "Y-m-d", strtotime ( $RECEIVED_DATE ) );
				}
				$ETA_DATE = odbc_result ( $r, "ETA_DATE" );
				if ($ETA_DATE != '') {
					$ETA_DATE = Date ( "Y-m-d", strtotime ( $ETA_DATE ) );
				}

				$CREATE_DATE = odbc_result ( $r, "CREATE_DATE" );
				if ($CREATE_DATE != '') {
					$CREATE_DATE = Date ( "Y-m-d", strtotime ( $CREATE_DATE ) );
				}
				
				?>
																		
															<tr>
																<td><input type="hidden" class="input-mini form-control"
																	name="code[]"
																	value="<?php echo odbc_result($r,"CHARACTERISTIC_CODE");?>" /><?php echo odbc_result($r,"CHARACTERISTIC_CODE");?></td>
																<td><input type="hidden" class="input-mini"
																	name="misc[]"
																	value="<?php echo odbc_result($r,"DESCRIPTION");?>" /><?php echo odbc_result($r,"DESCRIPTION");?></td>
																<td><select class="" name="status[]">
																		<option value="Not Required"
																			<?php if(odbc_result($r,"IB_STATUS")=="Not Required") echo "SELECTED";?>>Not
																			Required</option>
																		<option value="Ordered"
																			<?php if(odbc_result($r,"IB_STATUS")=="Ordered") echo "SELECTED";?>>Ordered</option>
																		<option value="Pipe Line"
																			<?php if(odbc_result($r,"IB_STATUS")=="Pipe Line") echo "SELECTED";?>>Pipe
																			Line</option>
																		<option value="Received"
																			<?php if(odbc_result($r,"IB_STATUS")=="Received") echo "SELECTED";?>>Received</option>
																		<option value="Not Ordered Yet"
																			<?php if(odbc_result($r,"IB_STATUS")=="Not Ordered Yet") echo "SELECTED";?>>Not
																			Ordered Yet</option>
																		<option value="Partially  Received"
																			<?php if(odbc_result($r,"IB_STATUS")=="Partially  Received") echo "SELECTED";?>>Partially
																			Received</option>
																</select></td>
																<td><select class="input-small" name="sourcing[]">
																		<option value=""
																			<?php if(odbc_result($r,"SOURCING")=="") echo "SELECTED";?>></option>
																		<option value="Import"
																			<?php if(odbc_result($r,"SOURCING")=="Import") echo "SELECTED";?>>Import</option>
																		<option value="Local"
																			<?php if(odbc_result($r,"SOURCING")=="Local") echo "SELECTED";?>>Local</option>
																		<option value="In House"
																			<?php if(odbc_result($r,"SOURCING")=="In House") echo "SELECTED";?>>In
																			House</option>

																</select></td>
																<td><input type="text" class="" name="notes[]"
																	value="<?php echo odbc_result($r, "NOTE_TEXT");?>" /></td>
																<td><input type="text" class="  input-small datepicker"
																	name="order_date[]" value="<?php echo $ORDER_DATE;?>" /></td>

																<td><input type="text" class=" input-small datepicker"
																	name="eta_date[]" value="<?php echo $ETA_DATE;?>" /><input
																	type="hidden" class="form-control input-small "
																	name="Ordered_By[]" value="<?php echo $user_id;?>" /></td>
																<td><input type="text" class=" input-medium"
																	name="awb_no[]"
																	value="<?php echo odbc_result($r,"AWB_NO");?>" /></td>

															</tr>
																		
																		<?php
			}
		} else {
			
			$sql = "SELECT  [cust_code]
      ,[code]
      ,[misc_material]
      ,[status]
      ,[sourcing]
      ,[ordered]
      ,[user_id]
      ,[entry_date]
      FROM tbl_cust_wise_label_src_setup WHERE cust_code='$cust_code'";
			$rs = odbc_exec ( $this->conn_db, $sql );
			if (odbc_num_rows ( $rs ) > 0) {
				
				while ( odbc_fetch_row ( $rs ) ) {
					$code = odbc_result ( $rs, "code" );
					$misc = odbc_result ( $rs, "misc_material" );
					$status = odbc_result ( $rs, "status" );
					$sourcing = odbc_result ( $rs, "sourcing" );
					
					?>
						<tr>
																<td><input type="hidden" class="input-mini"
																	name="code[]" value="<?php echo $code; ?>" /><?php echo $code; ?></td>
																<td><input type="hidden" class="input-mini form-control"
																	name="misc[]" value="SHOE BOX BARCODE LABEL" /><?php echo $misc; ?></td>
																<td><select class="" name="status[]">
																		<option value="Not Required"
																			<?php if(odbc_result($rs,"STATUS")=="Not Required") echo "SELECTED";?>>Not
																			Required</option>
																		<option value="Ordered"
																			<?php if(odbc_result($rs,"STATUS")=="Ordered") echo "SELECTED";?>>Ordered</option>
																		<option value="Pipe Line"
																			<?php if(odbc_result($rs,"STATUS")=="Pipe Line") echo "SELECTED";?>>Pipe
																			Line</option>
																		<option value="Received"
																			<?php if(odbc_result($rs,"STATUS")=="Received") echo "SELECTED";?>>Received</option>
																		<option value="Not Ordered Yet"
																			<?php if(odbc_result($rs,"STATUS")=="Not Ordered Yet") echo "SELECTED";?>>Not
																			Ordered Yet</option>
																		<option value="Partially  Received"
																			<?php if(odbc_result($r,"STATUS")=="Partially  Received") echo "SELECTED";?>>Partially
																			Received</option>
																</select></td>
																<td><select class="" name="sourcing[]">
																		<option value=""
																			<?php if(odbc_result($rs,"SOURCING")=="") echo "SELECTED";?>></option>
																		<option value="Import"
																			<?php if(odbc_result($rs,"SOURCING")=="Import") echo "SELECTED";?>>Import</option>
																		<option value="Local"
																			<?php if(odbc_result($rs,"SOURCING")=="Local") echo "SELECTED";?>>Local</option>
																		<option value="In House"
																			<?php if(odbc_result($rs,"SOURCING")=="In House") echo "SELECTED";?>>In
																			House</option>

																</select></td>
																<td><input type="text" class=" " name="notes[]" /></td>
																<td><input type="text" class=" input-small datepicker"
																	name="order_date[]" /></td>
																<td><input type="text" class=" input-small datepicker"
																	name="eta_date[]" /></td>
																<td><input type="text" class=" input-small "
																	name="awb_no[]" /><input type="hidden"
																	class="form-control input-small " name="Ordered_By[]"
																	value="<?php echo $user_id;?>" /></td>


															</tr>
					<?php
				}
			}
		}
		?>
														</table>
													</div>
												</div>
											</div>
											<input type="hidden" name="operation"
												value="<?php echo $operation;?>">
				
				</form>
				
<?php
	}
	
	/*
	 * label_process_submit
	 * 
	 */
	
	function label_process_submit() {
		$operation = $_POST ["operation"];
		foreach ( $_POST ['chkbox'] as $k => $s ) {
			
			$shop_order = $_POST ['shop_orders'] [$s];
			$RELEASE_NO = $_POST ['RELEASE_NO'] [$s];
			$SEQUENCE_NO = $_POST ['SEQUENCE_NO'] [$s];
			if ($RELEASE_NO != "" && $SEQUENCE_NO != "") {
				if (SeekRecord_ifs ( "ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV", " ORDER_NO='$shop_order'AND RELEASE_NO='$RELEASE_NO' AND SEQUENCE_NO='$SEQUENCE_NO'" ) == False) {
					
					foreach ( $_POST ['code'] as $k => $code ) {
						
						$status = $_POST ['status'] [$k];
						$sourcing = $_POST ['sourcing'] [$k];
						$notes = $_POST ['notes'] [$k];
						
						$this->insert_label ( $shop_order, $RELEASE_NO, $SEQUENCE_NO, $code, $status, $sourcing, $notes );
					}
				}
			}
		}
		
		$this->udpate_ETA_process ();
		
		message ( "Operation Successfully Complete." );
	}
	

	
	function insert_label($shop_order_no, $RELEASE_NO, $SEQUENCE_NO, $code, $status, $source, $notes) {
		$sql = "
		DECLARE
		a_ VARCHAR2(32000) := NULL; 
		b_ VARCHAR2(32000) := NULL; 
		c_ VARCHAR2(32000) := NULL; 
		d_ VARCHAR2(32000) := 'ORDER_NO'||chr(31)||'" . $shop_order_no . "'||chr(30)||'RELEASE_NO'||chr(31)||'" . $RELEASE_NO . "'||chr(30)||'SEQUENCE_NO'||chr(31)||'" . $SEQUENCE_NO . "'||chr(30)||'CHARACTERISTIC_CODE'||chr(31)||'" . $code . "'||chr(30)||'STATUS'||chr(31)||'" . $status . "'||chr(30)||'SOURCING'||chr(31)||'" . $source . "'||chr(30)||'NOTE_TEXT'||chr(31)||'" . $notes . "'||chr(30); 
		e_ VARCHAR2(32000) := 'DO'; 
		BEGIN
		
		ifsapp.C_SHOP_ORD_MISC_MATERIAL_API.NEW__( a_ , b_ , c_ , d_ , e_ );
		
		EXCEPTION
		WHEN OTHERS THEN
		rollback;
		
		raise;
		
		Dbms_Output.Put_Line('a_=' || a_);
		Dbms_Output.Put_Line('b_=' || b_);
		Dbms_Output.Put_Line('c_=' || c_);
		Dbms_Output.Put_Line('d_=' || d_);
		Dbms_Output.Put_Line('e_=' || e_);
		
		END;";
		
		odbc_exec ( $this->conn_ifs, $sql );
	}
/**
 * UPDATE FIELDS FOR IB USER
 */
	function udpate_ETA_process() {
		foreach ( $_POST ['shop_orders'] as $s => $shop_order ) {
			
			$shop_order;
			$RELEASE_NO = trim ( $_POST ['RELEASE_NO'] [$s] );
			$SEQUENCE_NO = trim ( $_POST ['SEQUENCE_NO'] [$s] );
			
			if ($RELEASE_NO != "" && $SEQUENCE_NO != "") {
				$qry = "
 select ORDER_NO, RELEASE_NO, SEQUENCE_NO, CHARACTERISTIC_CODE, STATUS,
 STATUS_DB, SOURCING, SOURCING_DB, NOTE_TEXT, OBJID,
   OBJVERSION, OBJKEY,";
				$qry .= '"CF$_ETA_DATE" ETA_DATE, "CF$_ORDERED_BY" ORDERED_BY, "CF$_IB_STATUS" IB_STATUS, "CF$_ORDER_DATE" ORDER_DATE,
 "CF$_RECEIVED_DATE" RECEIVED_DATE, "CF$_AWB_NO" AWB_NO from ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV';
				$qry .= "	where ORDER_NO ='$shop_order' AND  RELEASE_NO='$RELEASE_NO' AND SEQUENCE_NO='$SEQUENCE_NO'";
				
				$ri = odbc_exec ( $this->conn_ifs, $qry );
				$ext = "-00.00.00";
				while ( odbc_fetch_row ( $ri ) ) {
					
					$OBJID = trim ( odbc_result ( $ri, "OBJID" ) );
					$OBJVERSION = trim ( odbc_result ( $ri, "OBJVERSION" ) );
					$op_code = trim ( odbc_result ( $ri, "CHARACTERISTIC_CODE" ) );
					$l_status=trim(odbc_result($ri,"STATUS"));
					$RECEIVED_DATE=odbc_result($ri, "RECEIVED_DATE");
					
					foreach ( $_POST ['code'] as $k => $code ) {
						
						if ($op_code == $code) {
							$order_date = trim ( $_POST ['order_date'] [$k] );
							$order=$order_date;
							if ($order_date != '') {
								$order_date .= $ext;
							}
							$eta_date = trim ( $_POST ['eta_date'] [$k] );
							$eta=$eta_date;
							if ($eta_date != '') {
								$eta_date .= $ext;
							}
							
							$status = $_POST ['status'] [$k];
							$sourcing = $_POST ['sourcing'] [$k];
							$notes = $_POST ['notes'] [$k];
							$AWB_NO = $_POST ['awb_no'] [$k];
							
							//$this->update_label ( $OBJID, $OBJVERSION, $status, $sourcing, $notes );
							
							$this->update_ETA ( $OBJID, $status,$order_date, $AWB_NO, $eta_date );
							$this->label_status_history($OBJID,$OBJVERSION,$shop_order,$l_status, $sourcing, $notes,$status,$order, $AWB_NO, $eta,$RECEIVED_DATE);
						}
					}
				}
			}
		}
	}
	
	/*
	 * Label Status History 
	 */
	function label_status_history($OBJID,$OBJVERSION,$shop_order,$status, $sourcing, $notes,$ib_status,$order_date, $AWB_NO, $eta_date,$RECEIVED_DATE){
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		$entry_date=date("Y-m-d");
		
		$query="INSERT INTO [tbl_label_status_histsory]
           ([OBJID],[OBJVERSION],[SHOP_ORDER_NO],[STATUS],[SOURCING],[NOTE]
           ,[IB_STATUS],[ORDER_DATE],[AWB_NO],[ETA_DATE],[RECEIVED_DATE],[USER_ID],[ENTRY_DATE])
     VALUES
     ('$OBJID','$OBJVERSION','$shop_order','$status','$sourcing','$notes','$ib_status'
		,'$order_date','$AWB_NO','$eta_date','$RECEIVED_DATE','$user_id','$entry_date')";
		
		odbc_exec ( $this->conn_db,$query );
	}
	
	/*
	 * UPDATE ETA
	 */
	function update_ETA($bojID, $STATUS, $ORDER_DATE, $AWB_NO, $ETA_DATE) {
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		$qry = "DECLARE
		a_ VARCHAR2(32000) := NULL;
		b_ VARCHAR2(32000) := '$bojID';";
		$qry .= "
		c_ VARCHAR2(32000) := '";
		
		$qry .= 'CF$_IB_STATUS';
		$qry .= "'||chr(31)||'" . $STATUS. "'||chr(30)||'";
		$qry .= 'CF$_ORDER_DATE';
		$qry .= "'||chr(31)||'" . $ORDER_DATE . "'||chr(30)||'";
		$qry .= 'CF$_AWB_NO';
		$qry .= "'||chr(31)||'" . $AWB_NO . "'||chr(30)||'";
		$qry .= 'CF$_ETA_DATE';
		$qry .= "'||chr(31)||'" . $ETA_DATE . "'||chr(30)||'";
		$qry .= 'CF$_ORDERED_BY';
		$qry .= "'||chr(31)||'" . $user_id . "'||chr(30);
		d_ VARCHAR2(32000) := '';
		e_ VARCHAR2(32000) := 'DO';
		BEGIN
		
		ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFP.Cf_Modify__(a_ , b_ , c_ , d_ , e_ );
		
		EXCEPTION
		WHEN OTHERS THEN
		rollback;
		
		raise;
		
		Dbms_Output.Put_Line('a_=' || a_);
		Dbms_Output.Put_Line('b_=' || b_);
		Dbms_Output.Put_Line('c_=' || c_);
		Dbms_Output.Put_Line('d_=' || d_);
		Dbms_Output.Put_Line('e_=' || e_);
		
		END;";
		
		odbc_exec ( $this->conn_ifs, $qry );
	}
	
	function update_label($OBJID, $OBJVERSION, $status, $sourcing, $notes) {
		$sql = "
		DECLARE
		a_ VARCHAR2(32000) := NULL;
		b_ VARCHAR2(32000) := '$OBJID';
		c_ VARCHAR2(32000) := '$OBJVERSION';
		d_ VARCHAR2(32000) := 'STATUS'||chr(31)||'$status'||chr(30)||'SOURCING'||chr(31)||'$sourcing'||chr(30)||'NOTE_TEXT'||chr(31)||'$notes'||chr(30);
		e_ VARCHAR2(32000) := 'DO';
		BEGIN
		
		
		ifsapp.C_SHOP_ORD_MISC_MATERIAL_API.MODIFY__( a_ , b_ , c_ , d_ , e_ );
		
		
		EXCEPTION
		WHEN OTHERS THEN
		rollback;
		
		raise;
		
		Dbms_Output.Put_Line('a_=' || a_);
		Dbms_Output.Put_Line('b_=' || b_);
		Dbms_Output.Put_Line('c_=' || c_);
		Dbms_Output.Put_Line('d_=' || d_);
		Dbms_Output.Put_Line('e_=' || e_);
		
		
		END;";
		
		odbc_exec ( $this->conn_ifs, $sql );
	}
	
	/*
	 * Label Report 
	 */
	
	function label_summary_report() {
		//$this->label_emtry_date_wise_shop_order_search ();
		
		?>
		
			<form method="post" action="home_ib.php" id="form"
					onKeyPress="return disableEnterKey(event)">
					<input type="hidden" name="sql" value="label_summary_report_submit" />
					<input type="hidden" name="user_from_id"
						value="<?php echo uniqid(); ?>" />
					<div class="sidebar">
						<ul>
							<li><a href="home_ib.php?m=home"><img alt=""
									src="images/dashboard24x24.png" title="Dashboard"></a></li>

							<li><div style="color: #ACACAC; text-align: center;" id="loading">
									<img src="images/loading_transparent.gif"><br /> loading..
								</div></li>
						</ul>
					</div>
					<div class="main-area">
						<div class="table-content">
							<div class="headerbar">
								<div>
									<h4>LABEL SUMMARY REPORT</h4>
								</div>
							</div>
							<div class="container-fluid">
								<div class="row-fluid">
									<div class="col-md-5 col-md-offset-4">
										<div class="widget">
											<div class="widget-title">LABEL SUMMARY REPORT</div>
											<div class="padded">
												<table width=100%>
													<tr>
														<td>SEASON</td>
														<td><select name="ord_season" class="input-mini">
																<option>AW</option>
																<option>SS</option>
														</select> <select name="ord_season_year"
															class="input-mini">
															<?php
		for($x = date ( "y" ) + 1; $x > 14; $x --) {
			echo '<option>' . $x . '</option>';
		}
		?>
														</select></td>
													</tr>
													<tr>
														<td>CUSTOMER</td>
														<td><select name="cust_code" class="form-control">
																<option>
																
																<option>
									<?php
		$sql = "SELECT  * FROM tbl_customer";
		$r = odbc_exec ( $this->conn_db, $sql );
		
		while ( odbc_fetch_row ( $r ) ) {
			
			echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
		}
		
		?>
									
														
														
														
														
														
														
														
														
														
														</select></td>
													</tr>
													<tr>
														<td>CUSTOMER PO NO</td>
														<td><input type="text" name="cust_po_no"
															class="form-control" /></td>
													</tr>
													<tr>
														<td>CUSTOMER ITEM NO</td>
														<td><input type="text" name="cust_item_no"
															class="form-control" /></td>
													</tr>
													<tr>
														<td><select name="date_for"
															class="form-control input-medium">
																<option value="cd_date">CD Date</option>
																<option value="pd_date">PD Date</option>
														</select></td>
														<td class="row">
															<div class="col-md-6">
																<input type="text" name="date_from" placeholder="From"
																	class="form-control datepicker" />
															</div>
															<div class="col-md-6">
																<input type="text" name="date_to" placeholder="To"
																	class="form-control datepicker" />
															</div>
														</td>
													</tr>
													<tr>
														<td>OBJVERSION</td>
														<td><input type="text" name="OBJVERSION"
															class="form-control" /></td>
													</tr>

												</table>
											</div>
											<div class="panel-footer">
												<button type="submit" class="btn btn-default">Submit</button>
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
	function label_summary_report_submit() {
		?>
		<div class="sidebar">
					<ul>
						<li><a href="home_ib.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>

						<li><div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div></li>
					</ul>
				</div>
				<div class="main-area">
					<div class="table-content">
						<div class="headerbar">
							<div>
								<h4>LABEL SUMMARY REPORT</h4>
							</div>
						</div>
						<div class="container-fluid">

							<div class="widget ">
								<div class="widget-title">
								<!--	<a href="home_ib.php?m=label_summary_report" class="btn"><i
										class="fa fa-search"></i></a> <a href="write_excel.php"
										class="pull-right btn" target="__blank"><i
										class="fa fa-file-excel-o"></i> Excel</a>
								-->
								</div>
								<div class="padded table-responsive">
								
		
		<?php
		
		// echo ODBCToHTMLTable(odbc_exec($this->conn_db, "select distinct code, description from [temp_shop_order_with_label_info]"), '', '');
		
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		$ord_season = $_POST ['ord_season'];
		$ord_season_year = $_POST ['ord_season_year'];
		$cust_code = $_POST ['cust_code'];
		$cust_po_no = $_POST ['cust_po_no'];
		$cust_item_no = $_POST ['cust_item_no'];
		$date_from = $_POST ['date_from'];
		$date_to = $_POST ['date_to'];
		$date_for = $_POST ['date_for'];
		
		$OBJVERSION = $_POST ['OBJVERSION'];
		
		$condition = " AND ord_season='$ord_season' AND ord_season_year=$ord_season_year ";
		
		if ($date_from != "" && $date_to != "") {
			$condition .= " AND $date_for between '$date_from' AND '$date_to' ";
		}
		
		if ($cust_code != "") {
			$condition .= " AND cust_code='$cust_code' ";
		}
		
		if ($cust_po_no != "") {
			$condition .= " AND cust_po_no='$cust_po_no' ";
		}
		
		if ($cust_item_no != "") {
			$condition .= " AND cust_item_no='$cust_item_no' ";
		}
		
		$_str_objVersion = "";
		if ($OBJVERSION != '') {
			$_str_objVersion = "AND som.OBJVERSION like '%$OBJVERSION%'";
		}
		
		odbc_exec ( $this->conn_db, "DELETE FROM temp_shop_order_with_label_info where report_by='$user_id'" );
		
		$SQL = "SELECT order_id, shop_order_no, cust_code, cust_name, cust_item_no, apex_sales_part, last FROM tbl_order WHERE order_status=1  $condition ";
		
		$rs = odbc_exec ( $this->conn_db, $SQL );
		
		$shop_order_no = '';
		
		$i = 0;
		$j = 0;
		
		$shop_order_no0 = '';
		
		while ( odbc_fetch_row ( $rs ) ) {
			$s_o_n = odbc_result ( $rs, 'SHOP_ORDER_NO' );
			if (! empty ( $s_o_n ))
				${'shop_order_no' . $j} .= "','" . $s_o_n;
			
			if (($i % 100) == 0) {
				// echo ${'shop_order_no'.$j};
				$j ++;
				${'shop_order_no' . $j} = '';
				// echo '<hr/>';
			}
			$i ++;
		}
		
		$k = 0;
		$ifs_array = array ();
		
		while ( $k <= $j ) {
			
			$shop_order_no = substr ( ${'shop_order_no' . $k}, 3 );
			
			$Query = "
			select som.ORDER_NO,
				   som.CHARACTERISTIC_CODE,
				   ica.DESCRIPTION,
				   som.STATUS,
				   som.SOURCING,
				   som.NOTE_TEXT,";
			$Query .= '				
				   som."CF$_ETA_DATE"  ETA_DATE,
				   som."CF$_ORDERED_BY" ORDERED_BY,
				   som."CF$_ORDER_DATE" ORDER_DATE,
				   som."CF$_RECEIVED_DATE" RECEIVED_DATE,
				   som."CF$_AWB_NO" AWB_NO,
				   som."CF$_IB_STATUS" IB_STATUS,
				   som.OBJVERSION ';
			$Query .= "
				   from ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV som 
				   , ifsapp.INDISCRETE_CHARACTERISTIC ica
				   , IFSAPP.SHOP_ORD so
				   where som.CHARACTERISTIC_CODE=ica.CHARACTERISTIC_CODE
				   AND SO.ORDER_NO=SOM.ORDER_NO AND SO.RELEASE_NO=SOM.RELEASE_NO AND SO.SEQUENCE_NO= SOM.SEQUENCE_NO
				  and SO.ORDER_NO in('$shop_order_no') 
			";
			$Query .= $_str_objVersion;
			
			$ts = odbc_exec ( $this->conn_ifs, $Query );
			
			$value = "";
			
			while ( odbc_fetch_row ( $ts ) ) {
				$ORDER_NO = odbc_result ( $ts, "ORDER_NO" );
				$CODE = odbc_result ( $ts, "CHARACTERISTIC_CODE" );
				$DESCRIPTION = odbc_result ( $ts, "DESCRIPTION" );
				$STATUS = odbc_result ( $ts, "STATUS" );
				$SOURCING = odbc_result ( $ts, "SOURCING" );
				$NOTE_TEXT = odbc_result ( $ts, "NOTE_TEXT" );
				$ETA_DATE = odbc_result ( $ts, "ETA_DATE" );
				$ORDERED_BY = odbc_result ( $ts, "ORDERED_BY" );
				$ORDER_DATE = odbc_result ( $ts, "ORDER_DATE" );
				$RECEIVED_DATE = odbc_result ( $ts, "RECEIVED_DATE" );
				//$CREATE_DATE = odbc_result ( $ts, "CREATE_DATE" );
				$AWB_NO = odbc_result ( $ts, "AWB_NO" );
				$OBJVERSION = odbc_result ( $ts, "OBJVERSION" );
				$IB_STATUS = odbc_result ( $ts, "IB_STATUS" );
				
				$value .= "('$ORDER_NO','$CODE','$DESCRIPTION','$STATUS','$SOURCING','$NOTE_TEXT','$ETA_DATE','$ORDERED_BY','$ORDER_DATE','$RECEIVED_DATE','$AWB_NO','$OBJVERSION','$IB_STATUS','$user_id') ,";
			}
			
			$value = rtrim ( $value, " ," );
			
			$sql = "INSERT INTO [temp_shop_order_with_label_info] ([ORDER_NO]
			      ,[CODE]
			      ,[DESCRIPTION]
			      ,[STATUS]
			      ,[SOURCING]
			      ,[NOTE_TEXT]
			      ,[ETA_DATE]
			      ,[ORDERED_BY]
			      ,[ORDER_DATE]
			      ,[RECEIVED_DATE]
			      ,[AWB_NO]
				  ,[OBJVERSION]
				  ,[IB_STATUS]
			      ,[REPORT_BY]) VALUES $value";
			if (trim ( $value ) != "")
				odbc_exec ( $this->conn_db, $sql );
			
			$k ++;
		}
		
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET ETA_DATE=NULL WHERE ETA_DATE='1900-01-01' " );
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET ORDER_DATE=NULL WHERE ORDER_DATE='1900-01-01' " );
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET RECEIVED_DATE=NULL WHERE RECEIVED_DATE='1900-01-01' " );
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET CREATE_DATE=NULL WHERE CREATE_DATE='1900-01-01' " );
		
		/**
		 * report process *
		 */
		
		$ccc = str_replace ( "'", "''", $condition );
		$sq = "EXEC rpt_shop_order_label '$ccc'";
		$rpt = odbc_exec ( $this->conn_db, "EXEC rpt_shop_order_label '$ccc'" );
		 $rs=$rpt;
		echo '<table class="table table-bordered table-condensed table-datatable" id="datatable-3">';
		echo '<thead>
		<th>ORD SEASON</th>
<th>ORD SEASON YEAR</th>
<th>CUST CODE</th>
<th>CUST NAME</th>
<th>CUST ITEM NO</th>
<th>CUST PO NO</th>
<th>APEX SALES PART</th>
<th>LAST</th>
<th>CD DATE</th>
<th>PD DATE</th>
<th>RD DATE</th>
<th>SO NO</th>
<th>TOTALQTY</th>
<th>TOTAL STATUS</th>

<th>HAND TAG AWB NO</th>
<th>HAND TAG ETA DATE</th>
<th>HAND TAG IB STATUS</th>
<th>HAND TAG ORDER DATE</th>
<th>HAND TAG STATUS</th>
<th>HAND TAG CREATE DATE</th>
<th>HAND TAG RECEIVED DATE</th>
<th>LEAFLET AWB NO</th>
<th>LEAFLET ETA DATE</th>
<th>LEAFLET IB STATUS</th>
<th>LEAFLET ORDER DATE</th>
<th>LEAFLET STATUS</th>
<th>LEAFLET CREATE DATE</th>
<th>LEAFLET RECEIVED DATE</th>
<th>MASTER CARTOON BARCODE LABEL AWB NO</th>
<th>MASTER CARTOON BARCODE LABEL ETA DATE</th>
<th>MASTER CARTOON BARCODE LABEL IB STATUS</th>
<th>MASTER CARTOON BARCODE LABEL ORDER DATE</th>
<th>MASTER CARTOON BARCODE LABEL STATUS</th>
<th>MASTER CARTOON CREATE DATE</th>
<th>MASTER_CARTOON RECEIVED DATE</th>

<th>PICTOGRAM AWB NO</th>
<th>PICTOGRAM ETA DATE</th>
<th>PICTOGRAM IB STATUS</th>
<th>PICTOGRAM ORDER DATE</th>
<th>PICTOGRAM STATUS</th>
<th>PICTOGRAM CREATE DATE</th>
<th>PICTOGRAM RECEIVED DATE</th>

<th>SECURITY LABEL AWB NO</th>
<th>SECURITY LABEL ETA DATE</th>
<th>SECURITY LABEL IB STATUS</th>
<th>SECURITY LABEL ORDER DATE</th>
<th>SECURITY LABEL STATUS</th>
<th>SECURITY LABEL CREATE DATE</th>
<th>SECURITY LABEL RECEIVED DATE</th>

<th>SHOE BOX BARCODE LABEL AWB NO</th>
<th>SHOE BOX BARCODE LABEL ETA DATE</th>
<th>SHOE BOX BARCODE LABEL IB STATUS</th>
<th>SHOE BOX BARCODE LABEL ORDER DATE</th>
<th>SHOE BOX BARCODE LABEL STATUS</th>
<th>SHOE BOX BARCODE CREATE DATE</th>
<th>SHOE BOX BARCODE RECEIVED DATE</th>

		</thead>
		<tbody>
		';
		$total_status=0;
		while(odbc_fetch_row($rs)){

$totalStatus="AVAILABLE";

if((odbc_result($rs,'HAND TAG_STATUS')!="Received" && odbc_result($rs,'HAND TAG_STATUS')!="Not Required") 
&&(odbc_result($rs,'LEAFLET_STATUS')!="Received" && odbc_result($rs,'LEAFLET_STATUS')!="Not Required") 
&&(odbc_result($rs,'MASTER CARTOON BARCODE LABEL_STATUS')!="Received" && odbc_result($rs,'MASTER CARTOON BARCODE LABEL_STATUS')!="Not Required") 
&&(odbc_result($rs,'PICTOGRAM_STATUS')!="Received" && odbc_result($rs,'PICTOGRAM_STATUS')!="Not Required") 
&&(odbc_result($rs,'SECURITY LABEL_STATUS')!="Received" && odbc_result($rs,'SECURITY LABEL_STATUS')!="Not Required") 
&&(odbc_result($rs,'SHOE BOX BARCODE LABEL_STATUS')!="Received" && odbc_result($rs,'SHOE BOX BARCODE LABEL_STATUS')!="Not Required")){
$totalStatus="NOT AVAILABLE";
}
			
echo '<tr>
<td>'.odbc_result($rs,'ORD_SEASON').'</td>
<td>'.odbc_result($rs,'ORD_SEASON_YEAR').'</td>
<td>'.odbc_result($rs,'CUST_CODE').'</td>
<td>'.odbc_result($rs,'CUST_NAME').'</td>
<td>'.odbc_result($rs,'CUST_ITEM_NO').'</td>
<td>'.odbc_result($rs,'CUST_PO_NO').'</td>
<td>'.odbc_result($rs,'APEX_SALES_PART').'</td>
<td>'.odbc_result($rs,'LAST').'</td>
<td>'.odbc_result($rs,'CD_DATE').'</td>
<td>'.odbc_result($rs,'PD_DATE').'</td>
<td>'.odbc_result($rs,'RD_DATE').'</td>
<td>'.odbc_result($rs,'ORDER_NO').'</td>
<td>'.odbc_result($rs,'TOTALQTY').'</td>
<td>'.$totalStatus.'</td>

<td>'.odbc_result($rs,'HAND TAG_AWB_NO').'</td>
<td>'.odbc_result($rs,'HAND TAG_ETA_DATE').'</td>
<td>'.odbc_result($rs,'HAND TAG_IB_STATUS').'</td>
<td>'.odbc_result($rs,'HAND TAG_ORDER_DATE').'</td>
<td>'.odbc_result($rs,'HAND TAG_STATUS').'</td>

<td>'.odbc_result($rs,'HAND TAG_CREATE_DATE').'</td>
<td>'.odbc_result($rs,'HAND TAG_RECEIVED_DATE').'</td>


<td>'.odbc_result($rs,'LEAFLET_AWB_NO').'</td>
<td>'.odbc_result($rs,'LEAFLET_ETA_DATE').'</td>
<td>'.odbc_result($rs,'LEAFLET_IB_STATUS').'</td>
<td>'.odbc_result($rs,'LEAFLET_ORDER_DATE').'</td>
<td>'.odbc_result($rs,'LEAFLET_STATUS').'</td>
<td>'.odbc_result($rs,'LEAFLET_CREATE_DATE').'</td>
<td>'.odbc_result($rs,'LEAFLET_RECEIVED_DATE').'</td>

<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_AWB_NO').'</td>
<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_ETA_DATE').'</td>
<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_IB_STATUS').'</td>
<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_ORDER_DATE').'</td>
<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_STATUS').'</td>
<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_CREATE_DATE').'</td>
<td>'.odbc_result($rs,'MASTER CARTOON BARCODE LABEL_RECEIVED_DATE').'</td>

<td>'.odbc_result($rs,'PICTOGRAM_AWB_NO').'</td>
<td>'.odbc_result($rs,'PICTOGRAM_ETA_DATE').'</td>
<td>'.odbc_result($rs,'PICTOGRAM_IB_STATUS').'</td>
<td>'.odbc_result($rs,'PICTOGRAM_ORDER_DATE').'</td>
<td>'.odbc_result($rs,'PICTOGRAM_STATUS').'</td>
<td>'.odbc_result($rs,'PICTOGRAM_CREATE_DATE').'</td>
<td>'.odbc_result($rs,'PICTOGRAM_RECEIVED_DATE').'</td>


<td>'.odbc_result($rs,'SECURITY LABEL_AWB_NO').'</td>
<td>'.odbc_result($rs,'SECURITY LABEL_ETA_DATE').'</td>
<td>'.odbc_result($rs,'SECURITY LABEL_IB_STATUS').'</td>
<td>'.odbc_result($rs,'SECURITY LABEL_ORDER_DATE').'</td>
<td>'.odbc_result($rs,'SECURITY LABEL_STATUS').'</td>
<td>'.odbc_result($rs,'SECURITY LABEL_CREATE_DATE').'</td>
<td>'.odbc_result($rs,'SECURITY LABEL_RECEIVED_DATE').'</td>


<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_AWB_NO').'</td>
<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_ETA_DATE').'</td>
<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_IB_STATUS').'</td>
<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_ORDER_DATE').'</td>
<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_STATUS').'</td>
<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_CREATE_DATE').'</td>
<td>'.odbc_result($rs,'SHOE BOX BARCODE LABEL_RECEIVED_DATE').'</td>




</tr>';	
			
		}
	echo '</tbody></table>';	
		// echo ODBCToHTMLTable($rpt, ' class="table table-bordered table-condensed table-datatable" id="datatable-1"', '');
		
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SHOP ORDER LABEL INFO';
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sq;
		
		$query = " SELECT temp_shop_order_with_label_info.ORDER_NO, temp_shop_order_with_label_info.DESCRIPTION, temp_shop_order_with_label_info.ORDER_DATE, temp_shop_order_with_label_info.ETA_DATE, temp_shop_order_with_label_info.STATUS, tbl_order.cust_name, tbl_order.cust_po_no, tbl_order.apex_sales_part
 FROM   {oj AFLDB.dbo.tbl_order tbl_order LEFT OUTER JOIN AFLDB.dbo.temp_shop_order_with_label_info temp_shop_order_with_label_info ON tbl_order.shop_order_no=temp_shop_order_with_label_info.ORDER_NO}
WHERE tbl_order.order_status=1 $condition";
		//crystalreport ( "shop_order_label_info", $query, "Shop order wise label info", "", "", "new" );
		
		?></div>
							</div>
		<?php
	}



/**
Label Detail Report
**/


function label_detail_report() {
		//$this->label_emtry_date_wise_shop_order_search ();
		
		?>
		
			<form method="post" action="home_ib.php" id="form"
					onKeyPress="return disableEnterKey(event)">
					<input type="hidden" name="sql" value="label_detail_report_submit" />
					<input type="hidden" name="user_from_id"
						value="<?php echo uniqid(); ?>" />
					<div class="sidebar">
						<ul>
							<li><a href="home_ib.php?m=home"><img alt=""
									src="images/dashboard24x24.png" title="Dashboard"></a></li>

							<li><div style="color: #ACACAC; text-align: center;" id="loading">
									<img src="images/loading_transparent.gif"><br /> loading..
								</div></li>
						</ul>
					</div>
					<div class="main-area">
						<div class="table-content">
							<div class="headerbar">
								<div>
									<h4>LABEL DETAIL REPORT</h4>
								</div>
							</div>
							<div class="container-fluid">
								<div class="row-fluid">
									<div class="col-md-5 col-md-offset-4">
										<div class="widget">
											<div class="widget-title">LABEL DETAIL REPORT</div>
											<div class="padded">
												<table width=100%>
													<tr>
														<td>SEASON</td>
														<td><select name="ord_season" class="input-mini">
																<option>AW</option>
																<option>SS</option>
														</select> <select name="ord_season_year"
															class="input-mini">
															<?php
		for($x = date ( "y" ) + 1; $x > 14; $x --) {
			echo '<option>' . $x . '</option>';
		}
		?>
														</select></td>
													</tr>
													<tr>
														<td>CUSTOMER</td>
														<td><select name="cust_code" class="form-control">
																<option>
																
																<option>
									<?php
		$sql = "SELECT  * FROM tbl_customer";
		$r = odbc_exec ( $this->conn_db, $sql );
		
		while ( odbc_fetch_row ( $r ) ) {
			
			echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
		}
		
		?>
									
														
														
														
														
														
														
														
														
														
														</select></td>
													</tr>
													<tr>
														<td>CUSTOMER PO NO</td>
														<td><input type="text" name="cust_po_no"
															class="form-control" /></td>
													</tr>
													<tr>
														<td>CUSTOMER ITEM NO</td>
														<td><input type="text" name="cust_item_no"
															class="form-control" /></td>
													</tr>
													<tr>
														<td><select name="date_for"
															class="form-control input-medium">
																<option value="cd_date">CD Date</option>
																<option value="pd_date">PD Date</option>
														</select></td>
														<td class="row">
															<div class="col-md-6">
																<input type="text" name="date_from" placeholder="From"
																	class="form-control datepicker" />
															</div>
															<div class="col-md-6">
																<input type="text" name="date_to" placeholder="To"
																	class="form-control datepicker" />
															</div>
														</td>
													</tr>
													<tr>
														<td>OBJVERSION</td>
														<td><input type="text" name="OBJVERSION"
															class="form-control" /></td>
													</tr>

												</table>
											</div>
											<div class="panel-footer">
												<button type="submit" class="btn btn-default">Submit</button>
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
	function label_detail_report_submit() {
		?>
		<div class="sidebar">
					<ul>
						<li><a href="home_ib.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>

						<li><div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div></li>
					</ul>
				</div>
				<div class="main-area">
					<div class="table-content">
						<div class="headerbar">
							<div>
								<h4>LABEL DETAIL REPORT</h4>
							</div>
						</div>
						<div class="container-fluid">

							<div class="widget ">
								<div class="widget-title">

									<a href="home_ib.php?m=label_detail_report" class="btn"><i
										class="fa fa-search"></i></a> <a href="write_excel.php"
										class="pull-right btn" target="__blank"><i
										class="fa fa-file-excel-o"></i> Excel</a>
								
								</div>
								<div class="padded table-responsive">
								
		
		<?php
		
		// echo ODBCToHTMLTable(odbc_exec($this->conn_db, "select distinct code, description from [temp_shop_order_with_label_info]"), '', '');
		
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		$ord_season = $_POST ['ord_season'];
		$ord_season_year = $_POST ['ord_season_year'];
		$cust_code = $_POST ['cust_code'];
		$cust_po_no = $_POST ['cust_po_no'];
		$cust_item_no = $_POST ['cust_item_no'];
		$date_from = $_POST ['date_from'];
		$date_to = $_POST ['date_to'];
		$date_for = $_POST ['date_for'];
		
		$OBJVERSION = $_POST ['OBJVERSION'];
		
		$condition = " AND ord_season='$ord_season' AND ord_season_year=$ord_season_year ";
		
		if ($date_from != "" && $date_to != "") {
			$condition .= " AND $date_for between '$date_from' AND '$date_to' ";
		}
		
		if ($cust_code != "") {
			$condition .= " AND cust_code='$cust_code' ";
		}
		
		if ($cust_po_no != "") {
			$condition .= " AND cust_po_no='$cust_po_no' ";
		}
		
		if ($cust_item_no != "") {
			$condition .= " AND cust_item_no='$cust_item_no' ";
		}
		
		$_str_objVersion = "";
		if ($OBJVERSION != '') {
			$_str_objVersion = "AND som.OBJVERSION like '%$OBJVERSION%'";
		}
		
		odbc_exec ( $this->conn_db, "DELETE FROM temp_shop_order_with_label_info where report_by='$user_id'" );
		
		$SQL = "SELECT order_id, shop_order_no, cust_code, cust_name, cust_item_no, apex_sales_part, last FROM tbl_order WHERE order_status=1  $condition ";
		
		$rs = odbc_exec ( $this->conn_db, $SQL );
		
		$shop_order_no = '';
		
		$i = 0;
		$j = 0;
		
		$shop_order_no0 = '';
		
		while ( odbc_fetch_row ( $rs ) ) {
			$s_o_n = odbc_result ( $rs, 'SHOP_ORDER_NO' );
			if (! empty ( $s_o_n ))
				${'shop_order_no' . $j} .= "','" . $s_o_n;
			
			if (($i % 100) == 0) {
				// echo ${'shop_order_no'.$j};
				$j ++;
				${'shop_order_no' . $j} = '';
				// echo '<hr/>';
			}
			$i ++;
		}
		
		$k = 0;
		$ifs_array = array ();
		
		while ( $k <= $j ) {
			
			$shop_order_no = substr ( ${'shop_order_no' . $k}, 3 );
			
			$Query = "
			select som.ORDER_NO,
				   som.CHARACTERISTIC_CODE,
				   ica.DESCRIPTION,
				   som.STATUS,
				   som.SOURCING,
				   som.NOTE_TEXT,";
			$Query .= '				
				   som."CF$_ETA_DATE"  ETA_DATE,
				   som."CF$_ORDERED_BY" ORDERED_BY,
				   som."CF$_ORDER_DATE" ORDER_DATE,
				   som."CF$_RECEIVED_DATE" RECEIVED_DATE,
				   som."CF$_AWB_NO" AWB_NO,
				   som."CF$_IB_STATUS" IB_STATUS,
				   som.OBJVERSION';
			$Query .= "
				   from ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV som 
				   , ifsapp.INDISCRETE_CHARACTERISTIC ica
				   , IFSAPP.SHOP_ORD so
				   where som.CHARACTERISTIC_CODE=ica.CHARACTERISTIC_CODE
				   AND SO.ORDER_NO=SOM.ORDER_NO AND SO.RELEASE_NO=SOM.RELEASE_NO AND SO.SEQUENCE_NO= SOM.SEQUENCE_NO
				  and SO.ORDER_NO in('$shop_order_no') 
			";
			$Query .= $_str_objVersion;
			
			$ts = odbc_exec ( $this->conn_ifs, $Query );
			
			$value = "";
			
			while ( odbc_fetch_row ( $ts ) ) {
				$ORDER_NO = odbc_result ( $ts, "ORDER_NO" );
				$CODE = odbc_result ( $ts, "CHARACTERISTIC_CODE" );
				$DESCRIPTION = odbc_result ( $ts, "DESCRIPTION" );
				$STATUS = odbc_result ( $ts, "STATUS" );
				$SOURCING = odbc_result ( $ts, "SOURCING" );
				$NOTE_TEXT = odbc_result ( $ts, "NOTE_TEXT" );
				$ETA_DATE = odbc_result ( $ts, "ETA_DATE" );
				$ORDERED_BY = odbc_result ( $ts, "ORDERED_BY" );
				$ORDER_DATE = odbc_result ( $ts, "ORDER_DATE" );
				$RECEIVED_DATE = odbc_result ( $ts, "RECEIVED_DATE" );
				$AWB_NO = odbc_result ( $ts, "AWB_NO" );
				$OBJVERSION = odbc_result ( $ts, "OBJVERSION" );
				$IB_STATUS = odbc_result ( $ts, "IB_STATUS" );
				
				$value .= "('$ORDER_NO','$CODE','$DESCRIPTION','$STATUS','$SOURCING','$NOTE_TEXT','$ETA_DATE','$ORDERED_BY','$ORDER_DATE','$RECEIVED_DATE','$AWB_NO','$OBJVERSION','$IB_STATUS','$user_id') ,";
			}
			
			$value = rtrim ( $value, " ," );
			
			$sql = "INSERT INTO [temp_shop_order_with_label_info] ([ORDER_NO]
			      ,[CODE]
			      ,[DESCRIPTION]
			      ,[STATUS]
			      ,[SOURCING]
			      ,[NOTE_TEXT]
			      ,[ETA_DATE]
			      ,[ORDERED_BY]
			      ,[ORDER_DATE]
			      ,[RECEIVED_DATE]
			      ,[AWB_NO]
				  ,[OBJVERSION]
				  ,[IB_STATUS]
				  ,[REPORT_BY]) VALUES $value";
			if (trim ( $value ) != "")
				odbc_exec ( $this->conn_db, $sql );
			
			$k ++;
		}
		
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET ETA_DATE=NULL WHERE ETA_DATE='1900-01-01' " );
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET ORDER_DATE=NULL WHERE ORDER_DATE='1900-01-01' " );
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET RECEIVED_DATE=NULL WHERE RECEIVED_DATE='1900-01-01' " );
		odbc_exec ( $this->conn_db, "UPDATE temp_shop_order_with_label_info SET CREATE_DATE=NULL WHERE CREATE_DATE='1900-01-01' " );
		
		/**
		 * report process *
		 */

		$sq="SELECT ORD_SEASON, ORD_SEASON_YEAR,CUST_CODE, CUST_NAME, CUST_ITEM_NO, CUST_PO_NO, APEX_SALES_PART, LAST, CD_DATE, PD_DATE, RD_DATE, TOTALQTY, l.* from temp_shop_order_with_label_info l left outer join tbl_order o on o.shop_order_no= l.ORDER_NO
and o.order_status=1
WHERE REPORT_BY='$user_id'";

	$rpt=odbc_exec($this->conn_db, $sq);


	echo '<table>
			<thead>
			</thead>
			<tbody>';


	echo '</tbody></table>';	
		 echo ODBCToHTMLTable($rpt, ' class="table table-bordered table-condensed table-datatable" id="datatable-1"', '');
		
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SHOP ORDER LABEL INFO';
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sq;
		
		
		?></div>
							</div>
		<?php
	}



/**
Label Detail Report End
*/




	function label_emtry_date_wise_shop_order_search() {
		?>
		
				<div class="sidebar">
								<ul>
									<li><a href="home_ib.php?m=home"><img alt=""
											src="images/dashboard24x24.png" title="Dashboard"></a></li>

									<li><div style="color: #ACACAC; text-align: center;"
											id="loading">
											<img src="images/loading_transparent.gif"><br /> loading..
										</div></li>
								</ul>
							</div>
							<div class="main-area">
								<div class="table-content">
									<div class="headerbar">
										<div>
											<h4>LABEL SUMMARY REPORT</h4>
										</div>
									</div>
									<div class="container-fluid">
										<form method="POST" action="home_ib.php">
											<input type="hidden" name="sql"
												value="label_emtry_date_wise_shop_order_search_submit">

											<div class="row-fluid">
												<div class="col-md-offset-2 col-md-8">

													<div class="widget ">


														<div class="padded table-responsive">

															<table class="table table-bordered">
																<tr>
																	<td nowrap>Freezing Month</td>
																	<td><input type="text" class="form-control"
																		placeholder="03/2017" name="FREEZ_MONTH"></td>

																	<td>Customer</td>
																	<td><select name="cust_code" class="form-control">
																			<option>
																			
																			<option>
																								<?php
		$sql = "SELECT  * FROM tbl_customer";
		$r = odbc_exec ( $this->conn_db, $sql );
		
		while ( odbc_fetch_row ( $r ) ) {
			
			echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
		}
		
		?>
									
														
																	
																	
																	
																	</select></td>
																</tr>
																<tr>
																	<td>PO</td>
																	<td><input type="text" class="form-control" name="PO"></td>

																	<td>SO</td>
																	<td><input type="text" class="form-control" name="SO"></td>
																</tr>
																<tr>
																	<td nowrap>Customer Article</td>
																	<td><input type="text" class="form-control"
																		name="CUST_ART"></td>

																	<td>CD Date</td>
																	<td><input type="text" class="form-control datepicker"
																		Placeholder="Date From" name="CD_FROM"> <input
																		type="text" class="form-control datepicker"
																		Placeholder="Date To" name="CD_TO"></td>
																</tr>
																<tr>
																	<td>Start Date</td>
																	<td><input type="text" class="form-control datepicker"
																		Placeholder="Date From" name="START_FROM"> <input
																		type="text" class="form-control datepicker"
																		Placeholder="Date To" name="START_TO"></td>

																	<td>PD Date</td>
																	<td><input type="text" class="form-control datepicker"
																		Placeholder="Date From" name="PD_FROM"> <input
																		type="text" class="form-control datepicker"
																		Placeholder="Date To" name="PD_TO"></td>
																</tr>
																<tr>
																	<td nowrap>Object Version</td>
																	<td><input type="text" class="form-control"
																		name="OBJ_DATE" placeholder="20170101%"></td>
																</tr>
															</table>

														</div>
														<div class="panel-footer text-right">
															<button type="submit" class="btn">Submit</button>
														</div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
		<?php
	}
	function label_emtry_date_wise_shop_order_search_submit() {
		ini_set ( "max_execution_time", 86400 );
		include 'admin/connection.php';
		
		$FREEZ_MONTH = trim ( $_POST ["FREEZ_MONTH"] );
		$CUSTOMER = trim ( $_POST ["cust_code"] );
		$PO = trim ( $_POST ["PO"] );
		$SO = trim ( $_POST ["SO"] );
		$CUST_ART = trim ( $_POST ["CUST_ART"] );
		$CD_FROM = trim ( $_POST ["CD_FROM"] );
		$CD_TO = trim ( $_POST ["CD_TO"] );
		$START_FROM = trim ( $_POST ["START_FROM"] );
		$START_TO = trim ( $_POST ["START_TO"] );
		$PD_FROM = trim ( $_POST ["PD_FROM"] );
		$PD_TO = trim ( $_POST ["PD_TO"] );
		$Date = trim ( $_POST ["OBJ_DATE"] );
		
		/*
		 * $query = "SELECT * FROM(SELECT SO.ORDER_NO,so.release_no,so.sequence_no"
		 * . ' ,SO.CF"$_CUSTOMER_NO" CUST_NO,SO."CF$_CUSTOMER_NAME" CUSTOMER,'
		 * . " NVL(co.CUSTOMER_PO_NO, 'NULL') CUST_PO,NVL(col.CUSTOMER_ITEM_NO, 'NULL') CUST_ART,so.PART_NO SHOE_ARTICLE, "
		 * . ' SO."CF$_LAST SHOE_LAST", SO."CF$_UPPER_DESC" UPPER_LEATHER,SO."CF$_CUSTOMER_DATE" CD_Date,SO.NEED_DATE PD_DATE,SO.EARLIEST_START_DATE START_DATE, SO."CF$_BUY_QTY_DUE" ORDER_QTY'
		 * . " ,(SELECT msc.status FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='101') BOX_LABEL, "
		 * . " (SELECT msc.NOTE_TEXT FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no
		 * AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='101')
		 * box_label_rem,(SELECT msc.status FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no
		 * AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='104')
		 * Master_Carton,(SELECT msc.NOTE_TEXT FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no
		 * AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='104') Master_Carton_rem,
		 * (SELECT msc.status FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE
		 * msc.order_no=so.order_no AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='103')
		 * Anti_Theft, (SELECT msc.NOTE_TEXT FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no AND
		 * msc.release_no=so.release_no"
		 * . " AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='103') Anti_Theft_rem,
		 * (SELECT msc.status FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no AND msc.release_no=so.release_no
		 * AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='102') Hangtag,
		 * (SELECT msc.NOTE_TEXT FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no AND msc.release_no=so.release_no
		 * AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='102') Hangtag_rem,
		 * (SELECT msc.status FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no AND msc.release_no=so.release_no
		 * AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='106') PICTOGRAM,"
		 * . " (SELECT msc.NOTE_TEXT FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no
		 * AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='106')PICTOGRAM_REM,
		 * (SELECT msc.status FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no
		 * AND msc.release_no=so.release_no AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='107') LEAFLET,
		 * (SELECT msc.NOTE_TEXT FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE msc.order_no=so.order_no AND msc.release_no=so.release_no
		 * AND msc.SEQUENCE_NO=so.sequence_no AND MSC.CHARACTERISTIC_CODE='107') LEAFLET_REM" . ', NVL (CF"$_FREEZING_MONTH"' . ", 'N/A')
		 * F_M FROM ifsapp.SHOP_ORD_cfv SO,ifsapp.CUSTOMER_ORDER co, ifsapp.CUSTOMER_ORDER_LINE col WHERE co.order_no=col.order_no
		 * AND col.order_no=so.order_no AND COL.REL_NO=SO.SEQUENCE_NO AND COL.LINE_NO=so.release_no AND COL.STATE<>'Cancelled'
		 * AND CO.STATE <>'Cancelled' AND CO.CONTRACT='UNIT1')QUERY1"
		 * . " WHERE QUERY1.F_M LIKE UPPER (NVL('$FREEZ_MONTH', '%'))
		 * AND QUERY1.CUST_NO LIKE UPPER (NVL ('$CUSTOMER', '%')) "
		 * . " AND QUERY1.CUST_PO LIKE UPPER (NVL ('$PO', '%'))AND QUERY1.ORDER_NO LIKE UPPER (NVL ('$SO', '%'))"
		 * . " AND QUERY1.SHOE_ARTICLE LIKE UPPER(NVL ('$CUST_ART', '%'))"
		 * . " AND QUERY1.CD_DATE BETWEEN NVL (TO_DATE ('$CD_FROM', 'dd/mm/yyyy'), TO_DATE ('01/01/2012', 'dd/mm/yyyy')) "
		 * . " AND NVL (TO_DATE ('$CD_TO', 'dd/mm/yyyy'), TO_DATE ('01/01/2099', 'dd/mm/yyyy'))"
		 * . " AND QUERY1.START_DATE BETWEEN NVL(TO_DATE ('$START_FROM', 'dd/mm/yyyy'),TO_DATE ('01/01/2012',
		 * 'dd/mm/yyyy'))" . " AND NVL(TO_DATE ('$START_TO', 'dd/mm/yyyy'), TO_DATE ('01/01/2099', 'dd/mm/yyyy')) "
		 * . " AND QUERY1.PD_DATE BETWEEN NVL(TO_DATE('$PD_FROM', 'dd/mm/yyyy'),TO_DATE ('01/01/2012', 'dd/mm/yyyy'))"
		 * . " AND NVL (TO_DATE ('$PD_TO', 'dd/mm/yyyy'), TO_DATE('01/01/2099', 'dd/mm/yyyy'))"
		 * . " AND QUERY1.order_no IN (SELECT order_no FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc WHERE MSC.OBJVERSION
		 * LIKE NVL ('$Date', '%'))";
		 */
		
		$query = "SELECT ORDER_NO,
       CUSTOMER,
       CUST_PO,
       CUST_ART,
       SHOE_ARTICLE,
       SHOE_LAST,
       UPPER_LEATHER,
       CD_DATE,
       PD_DATE,
       RD_DATE,
       START_DATE,
       ORDER_QTY,
       BOX_LABEL,
       BOX_LABEL_REM,
       RPAD (BOX_LABEL_OBJ, 8) BOX_LABEL_OBJ,
       MASTER_CARTON,
       MASTER_CARTON_REM,
       RPAD (MASTER_CARTON_OBJ, 8) MASTER_CARTON_OBJ,
       ANTI_THEFT,
       ANTI_THEFT_REM,
       RPAD (ANTI_THEFT_OBJ, 8) ANTI_THEFT_OBJ,
       HANGTAG,
       HANGTAG_REM,
       RPAD (HANGTAG_OBJ, 8) HANGTAG_OBJ,
       PICTOGRAM,
       PICTOGRAM_REM,
       RPAD (PICTOGRAM_OBJ, 8) PICTOGRAM_OBJ,
       LEAFLET,
       LEAFLET_REM,
       RPAD (LEAFLET_OBJ, 8) LEAFLET_OBJ,
       F_M,
       EX_FACTORY_DATE
  FROM (SELECT SO.ORDER_NO,
               so.release_no,
               so.sequence_no," . 'SO.CF"$_CUSTOMER_NO" CUST_NO,
               SO.CF"$_CUSTOMER_NAME" CUSTOMER,' . " NVL (co.CUSTOMER_PO_NO, 'NULL') CUST_PO,
               NVL (col.CUSTOMER_ITEM_NO, 'NULL') CUST_ART,
               so.PART_NO SHOE_ARTICLE," . 'SO.CF"$_LAST" SHOE_LAST,
               SO.CF"$_UPPER_DESC" UPPER_LEATHER,
               SO.CF"$_CUSTOMER_DATE" CD_Date,
               SO.NEED_DATE PD_DATE,
               SO.EARLIEST_START_DATE START_DATE,
               SO.CF"$_BUY_QTY_DUE" ORDER_QTY,' . "	
               (SELECT msc.status
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '101')
                  BOX_LABEL,
               (SELECT msc.NOTE_TEXT
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '101')
                  box_label_rem,
               (SELECT OBJVERSION
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '101')
                  BOX_LABEL_OBJ,
               (SELECT msc.status
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '104')
                  Master_Carton,
               (SELECT msc.NOTE_TEXT
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '104')
                  Master_Carton_rem,
               (SELECT OBJVERSION
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '104')
                  Master_Carton_OBJ,
               (SELECT msc.status
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '103')
                  Anti_Theft,
               (SELECT msc.NOTE_TEXT
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '103')
                  Anti_Theft_rem,
               (SELECT OBJVERSION
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '103')
                  Anti_Theft_OBJ,
               (SELECT msc.status
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '102')
                  Hangtag,
               (SELECT msc.NOTE_TEXT
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '102')
                  Hangtag_rem,
               (SELECT OBJVERSION
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '102')
                  Hangtag_OBJ,
               (SELECT msc.status
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '106')
                  PICTOGRAM,
               (SELECT msc.NOTE_TEXT
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '106')
                  PICTOGRAM_REM,
               (SELECT OBJVERSION
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '106')
                  PICTOGRAM_OBJ,
               (SELECT msc.status
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '107')
                  LEAFLET,
               (SELECT msc.NOTE_TEXT
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '107')
                  LEAFLET_REM,
               (SELECT OBJVERSION
                  FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                 WHERE     msc.order_no = so.order_no
                       AND msc.release_no = so.release_no
                       AND msc.SEQUENCE_NO = so.sequence_no
                       AND MSC.CHARACTERISTIC_CODE = '107')
                  LEAFLET_OBJ," . ' NVL (CF"$_FREEZING_MONTH",' . " 'N/A') F_M,
               (SELECT MAX (EX_FACTORY_DATE)
                  FROM ifsapp.SHIPMENT_ORDER_LINE sol, ifsapp.SHIPMENT ship
                 WHERE     sol.shipment_id = ship.shipment_id
                       AND ship.state <> 'Cancelled'
                       AND sol.Order_no = so.ORDER_NO
                       AND sol.LINE_NO = SO.RELEASE_NO
                       AND sol.REL_NO = SO.sequence_no)
                  EX_FACTORY_DATE
          FROM ifsapp.SHOP_ORD_cfv SO,
               ifsapp.CUSTOMER_ORDER co,
               ifsapp.CUSTOMER_ORDER_LINE col
         WHERE     co.order_no = col.order_no
               AND col.order_no = so.order_no
               AND COL.REL_NO = SO.SEQUENCE_NO
               AND COL.LINE_NO = so.release_no
               AND COL.STATE <> 'Cancelled'
               AND CO.STATE <> 'Cancelled'
               AND CO.CONTRACT = 'UNIT1') QUERY1
 WHERE     QUERY1.F_M LIKE UPPER (NVL ('$FREEZ_MONTH', '%'))
       AND QUERY1.CUST_NO LIKE UPPER (NVL ('$CUSTOMER', '%'))
       AND QUERY1.CUST_PO LIKE UPPER (NVL ('$PO', '%'))
       AND QUERY1.ORDER_NO LIKE UPPER (NVL ('$SO', '%'))
       AND QUERY1.SHOE_ARTICLE LIKE UPPER (NVL ('$CUST_ART', '%'))
       AND QUERY1.CD_DATE BETWEEN NVL (TO_DATE ('$CD_FROM', 'yyyy-mm-dd'),
                                       TO_DATE ('01/01/2012', 'dd/mm/yyyy'))
                              AND NVL (TO_DATE ('$CD_TO', 'yyyy-mm-dd'),
                                       TO_DATE ('01/01/2099', 'dd/mm/yyyy'))
       AND QUERY1.START_DATE BETWEEN NVL (
                                        TO_DATE ('$START_FROM', 'yyyy-mm-dd'),
                                        TO_DATE ('01/01/2012', 'dd/mm/yyyy'))
                                 AND NVL (
                                        TO_DATE ('$START_TO', 'yyyy-mm-dd'),
                                        TO_DATE ('01/01/2099', 'dd/mm/yyyy'))
       AND QUERY1.PD_DATE BETWEEN NVL (TO_DATE ('$PD_FROM', 'yyyy-mm-dd'),
                                       TO_DATE ('01/01/2012', 'dd/mm/yyyy'))
                              AND NVL (TO_DATE ('$PD_TO', 'yyyy-mm-dd'),
                                       TO_DATE ('01/01/2099', 'dd/mm/yyyy'))
       AND QUERY1.order_no IN
              (SELECT order_no
                 FROM ifsapp.C_SHOP_ORD_MISC_MATERIAL msc
                WHERE MSC.OBJVERSION LIKE NVL ('$Date', '%'))";
		
		$query = str_replace ( '"', '', $query );
		$file_name = "Label_info";
		
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = $file_name;
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
		
		$r = odbc_exec ( $conn_ifs, $query );
		
		?>
		<div class="sidebar">
								<ul>
									<li><a href="home_ib.php?m=home"><img alt=""
											src="images/dashboard24x24.png" title="Dashboard"></a></li>

									<li><div style="color: #ACACAC; text-align: center;"
											id="loading">
											<img src="images/loading_transparent.gif"><br /> loading..
										</div></li>
								</ul>
							</div>
							<div class="main-area">
								<div class="table-content">
									<div class="headerbar">
										<div>
											<h4>LABEL SUMMARY REPORT</h4>
										</div>
									</div>
									<div class="container-fluid">

										<div class="widget ">
											<div class="widget-title">
												<a
													href="home_ib.php?m=label_emtry_date_wise_shop_order_search"
													class="btn"><i class="fa fa-search"></i></a> <a
													href="write_excel_ifs.php" class="pull-right btn"
													target="__blank"><i class="fa fa-file-excel-o"></i> Excel</a>

												<!-- <a
													href="write_excel_from_html_table.php" class="pull-right btn"
													target="__blank"><i class="fa fa-file-excel-o"></i> html_Excel</a> -->

											</div>
											<div class="padded table-responsive">
											<?php
		
$html = ODBCToHTMLTable ( $r, 'class="table table-bordered table-condensed table-datatable" id="datatable-1"', "" );
		
		echo $html;
		$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'HTML_TABLE'] = $html;
		
		?>
											
											</div>
										</div>
									</div>
								</div>
							</div>
		
			
			<?php
	}
	function find_shop_order_label_info($shop_order_no) {
		require 'admin/connection.php';
		
		$qry = "
 select ORDER_NO, RELEASE_NO, SEQUENCE_NO, CHARACTERISTIC_CODE, STATUS,
 STATUS_DB, SOURCING, SOURCING_DB, NOTE_TEXT, OBJID,
   OBJVERSION, OBJKEY,";
		$qry .= '"CF$_ETA_DATE" ETA_DATE, "CF$_ORDERED_BY" ORDERED_BY, "CF$_ORDER_DATE" ORDER_DATE,
 "CF$_RECEIVED_DATE" RECEIVED_DATE, "CF$_AWB_NO" AWB_NO from ifsapp.C_SHOP_ORD_MISC_MATERIAL_CFV';
		$qry .= "	where ORDER_NO in('$shop_order_no') ";
		
		$r = odbc_exec ( $conn_ifs, $qry );
		
		echo ODBCToHTMLTable ( $r, ' class="table table-bordered table-condensed"', "" );
	}
	function customer_wise_label_info_setup() {
		?>
		
	<form method="post" action="home_ib.php" id="form"
								onKeyPress="return disableEnterKey(event)">
								<input type="hidden" name="sql"
									value="customer_wise_label_info_setup_submit" /> <input
									type="hidden" name="user_from_id"
									value="<?php echo uniqid(); ?>" />
								<div class="sidebar">
									<ul>
										<li><a href="home_ib.php?m=home"><img alt=""
												src="images/dashboard24x24.png" title="Dashboard"></a></li>

										<li><div style="color: #ACACAC; text-align: center;"
												id="loading">
												<img src="images/loading_transparent.gif"><br /> loading..
											</div></li>
									</ul>
								</div>
								<div class="main-area">
									<div class="table-content">
										<div class="headerbar">
											<div>
												<h4>CUSTOMER WISE LABEL INFO SETUP</h4>
											</div>
										</div>
										<div class="container-fluid">
											<div class="row-fluid">
												<div class="col-md-12">
													<div class="widget">
														<div class="widget-title">
															CUSTOMER : <select name="customer" id="customer_code"
																class="">
									<?php
		$sql = "SELECT  * FROM tbl_customer";
		$r = odbc_exec ( $this->conn_db, $sql );
		
		while ( odbc_fetch_row ( $r ) ) {
			
			echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
		}
		
		?>
									</select> <span class="pull-right"><button type="submit"
																	class="btn">Submit</button></span>
														</div>
														<div class="padded" id="tabular"></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</form>
							<script>
			$(function(){

				$("body").on("change","#customer_code",function(){
						var cust=$(this).val();
					$.ajax({
							url:"include/label_integration.php",
							type:"GET",
							data:{customer:cust, token:"cust_wise_label_setup_table"},
							beforeSend:function(){
								$("#tabular").html("Loading..");
								},
							success:function(result){
								$("#tabular").html(result);
								}
						})
					});

				});
		</script>
		<?php
	}
	function customer_wise_label_info_setup_submit() {
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		
		
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		$Return = odbc_autocommit ( $this->conn_db, FALSE );
		$user_id = $_SESSION ["SESS_MEMBER_ID"];
		$entry_date = date ( "Y-m-d" );
		$values = "";
		$cust_code = $_POST ['customer'];
		/**
		 * Delete Previous Data *
		 */
		odbc_exec ( $this->conn_db, "DELETE FROM tbl_cust_wise_label_src_setup WHERE cust_code='$cust_code'" );
		
		foreach ( $_POST ['code'] as $k => $code ) {
			$misc_material = $_POST ["misc"] [$k];
			$status = $_POST ["status"] [$k];
			$sourcing = $_POST ["sourcing"] [$k];
			$ordered = $_POST ["ordered"] [$k];
			$values .= "('$cust_code','$code','$misc_material','$status','$sourcing','$ordered','$user_id','$entry_date') ,";
		}
		$values = rtrim ( $values, " ," );
		$sql = "INSERT INTO [tbl_cust_wise_label_src_setup] ([cust_code]
      ,[code]      ,[misc_material]      ,[status]      ,[sourcing]
      ,[ordered]      ,[user_id]      ,[entry_date]) VALUES $values";
		
		odbc_exec ( $this->conn_db, $sql );
		
		if (! odbc_error ()) {
			odbc_commit ( $this->conn_db );
			message ( "Operation Successfully Complete" );
		} else
			odbc_rollback ( $this->conn_db );
		odbc_close ( $this->conn_db );
	}
}