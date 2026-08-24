<?php
function cn_discount_charge_form() {
	//mojjammal
	include ('../admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>
	<form method="POST" action="index.php" id="cn_discount_charge_form"  enctype="multipart/form-data">
		<input type="hidden" name="sql" value="cn_discount_charge_form_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
		<div class="box">
			<div class="box-header">
				<h2>CREDIT NOTE CHARGE ENTRY FORM</h2>
				<div class="box-icon">
				<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
				</div>
			</div>
			<div class="row">
				<div class="col-md-2">
				<span class="label label-primary">SEASON</span> <select
				class="form-control" id="season" name="season">
				<?php
				$SQL = "select ord_season,ord_season_year from tbl_released_order_om group by ord_season,ord_season_year order by ord_season_year, ord_season ";
				$rs = odbc_exec ( $conn_db, $SQL );
				while ( odbc_fetch_row ( $rs ) ) {
				$ord_season = odbc_result ( $rs, "ord_season" ) . odbc_result ( $rs, "ord_season_year" );
				echo '<option value="' . $ord_season . '">' . $ord_season . '</option>';
				}
				?>
				</select>
				</div>
				<div class="col-md-3">
				<span class="label label-primary">CUSTOMER</span> <SELECT
				name="cust_code" id="cust_code" CLASS="form-control"
				required="required">
				<OPTION>SELECT CUSTOMER</OPTION>
				<?php
				$SQL = "select * from tbl_cn_ncd_commission order by cust_name asc";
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
				<span class="label label-primary">DEBIT NOTE REF NO</span> 
				<input type="text" name="dn_ref_no" class="form-control" required="required">
				</div>
				<div class="col-md-2">
				<span class="label label-primary">DEBIT NOTE DATE</span> 
				<input type="text"	name="dn_date" class="form-control datepicker"	required="required">
				</div>
				<div class="col-md-3">
				<span class="label label-primary">DEBIT NOTE ATTACHMENT</span> 
				<input type="file" name="dn_attachment" id="dn_attachment" class="form-control">
				</div>
			</div>
			<div class="row">
				<div class="col-md-6" id="commission_info"></div>
				<div class="col-md-2">
					<span class="label label-primary">INVOICE NO</span>
					<input type="text"	name="cn_invoice_no" id="cn_invoice_no" class="form-control" required="required">
				</div>
				<div class="col-md-1">
					<span class="label label-primary">CURRENCY</span>
					<select name="cn_currency" id="cn_currency" CLASS="form-control" required="required">
					<OPTION value=""></OPTION>
					<OPTION value="EURO">EURO</OPTION>
					<OPTION value="USD">USD</OPTION>
					</select>
				</div>
				<div class="col-md-1">
					<span class="label label-success">TOTAL CHARGE</span>
					<input type="text" name="h_total_dis_amount" id="h_total_dis_amount" class="form-control" value="0" />
				</div>
				<div class="col-md-2">
					<span class="label label-primary">REASON</span>
					<SELECT name="reason_code" id="reason_code" CLASS="form-control" required="required">
					<OPTION value="Air Shipment">Air Shipment</OPTION>
					<OPTION value="Doc Delay">Doc Delay</OPTION>
					<OPTION value="CBM Dis">CBM Dis</OPTION>
					<OPTION value="Undefined">Undefined</OPTION>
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
					<div class="my-box table-responsive" id="my-box"
					style="height: 400px; font-size: 14px;">
					<table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover">
						<thead>
							<tr>
								<th>Shop Order No</th>
								<th>Customer Item</th>
								<th>Article</th>
								<th>Last</th>
								<th>CD Date</th>
								<th>PO Date</th>
								<th>Invoice No</th>
								<th>EX Factory</th>
								<th>Quantity</th>
								<th>Discount</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<tr></tr>
						</tbody>
					</table>
					</div>
					</div>
					<div class="row">
						<div class="col-md-3 col-md-offset-9">
						<!-- <span id="total_dis_amount"></span>-->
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
			<textarea class="form-control background_color_grey" name="remarks"
			cols="" rows=""></textarea>
			<div class="box-header">
				<button type="submit" name="Save" value="Save" class="btn btn-success btn-mini " id="save"><i class="fa fa-save"></i> Save </button>
			</div>
		</div>
	</form>
	<head></head>
	<body></body>

	
	<script type="text/javascript">
	$(function () {
		var trid = 1;
		$("#cn_invoice_no").attr("disabled", "disabled");
		$("#cust_code").select2();
		$("#payment").select2();
		$("#season").select2();
		$("#dataTable").dataTable();
		$("body").on("change", "#cust_code", function () {
			var customer = $(this).val();
			//console.log(customer);
			$.ajax({
				url: "methods/commission_info.php",
				type: "POST",
				data: {token: "comission_info", customer: customer},
				beforeSend: function () {
					$("#commission_info").html("<i class='fa fa-spinner fa-spin'></i>  Loading");
				},
				success: function (result) {
					$("#commission_info").html(result);
					$("#cn_invoice_no").removeAttr('disabled');
					Remove_all_row();
				}
			});
		});
		$('body').on('blur', '#cn_invoice_no', function (event) {
			var invoice_no = $(this).val().trim();
			var cust_code = $('#cust_code').val().trim();
			var season = $('#season').val().trim();
			//alert(invoice_no);
			 $.ajax({
				 url: "shop_order.php",
				 type: "POST",
				 data: {token: "invoice_no_dtls", input: invoice_no, cust_code: cust_code,season: season},
				 dataType: "json",
				 success: function (data) {
				 	console.log(data);
					 var table="";
					 $.each(data, function (i, e) {
						 table+='<tr>';
							table+='<td>'+e.shop_order_no+'<input type="hidden" name="order_id[]" value="'+e.order_id+'"><input type="hidden" name="shop_order_no[]" value="'+e.shop_order_no+'"></td>';
							table+='<td>'+e.cust_item_no+'<input type="hidden" name="cust_item_no[]" value="'+e.cust_item_no+'"></td>';
							table+='<td>'+e.apex_sales_part+'<input type="hidden" name="apex_sales_part[]" value="'+e.apex_sales_part+'"></td>';
							table+='<td>'+e.last+'<input type="hidden" name="last[]" value="'+e.last+'"></td>';
							table+='<td>'+e.cust_cd_date.substring(0, 10)+'<input type="hidden" name="cust_cd_date[]" value="'+e.cust_cd_date.substring(0, 10)+'"></td>';
							table+='<td>'+e.cust_po_date.substring(0, 10)+'<input type="hidden" name="cust_po_date[]" value="'+e.cust_po_date.substring(0, 10)+'"></td>';
							table+='<td>'+e.INVOICE_NO+'<input type="hidden" name="INVOICE_NO[]" value="'+e.INVOICE_NO+'"></td>';
							table+='<td>'+e.Ex_Factory_Date.substring(0, 10)+'<input type="hidden" name="Ex_Factory_Date[]" value="'+e.Ex_Factory_Date.substring(0, 10)+'"></td>';
						//	table+='<td>'+e.totalqty+'<input type="hidden" class="input-small totalqty" name="totalqty[]" value="'+e.totalqty+'"></td>';
							table+='<td>'+e.INVOICED_QTY+'<input type="hidden" class="input-small totalqty" name="totalqty[]" value="'+ parseInt(e.INVOICED_QTY)+'"></td>';
							table+='<td><input type="text" style="width:115px;" class="form-control dis_val" name="discount_val[]" value="'+e.discount_val+'"></td>';
							table+='<td class="drop_row"><i class="fa fa-times"></i></td>';
						table+='</tr>';
					 });
					//clear_table_field();
					 $("#table_dynamic tbody").html(table);
				 }
			 });
		});
		
		$("body").on("click",".drop_row",function(){
			$(this).closest('tr').remove();
			discount_calculation();
		})
		
		$("body").on("keypress","#h_total_dis_amount",function(){
			discount_calculation();
		})
		
		$("body").on("blur","#h_total_dis_amount",function(){
			discount_calculation();
		})
		
		function discount_calculation(){
			var total_quantity=0;
			$(".totalqty").each(function(){
				var v=$(this).val();
				v=parseFloat(v);
				total_quantity=total_quantity+v;
			});
			var charge_rate=0;
			var total_dis_amount=$("#h_total_dis_amount").val();
			if(total_dis_amount!=0){
				charge_rate=total_dis_amount/total_quantity;
			}
			$(".totalqty").each(function(){
				var qty=$(this).val();
				var dis_val=roundToTwo(charge_rate*qty);
				
				$(this).closest("tr").find(".dis_val").val(dis_val);
				
			});
		}
		
		function Remove_all_row() {
			$('.deleteButton').each(function () {
			$(this).closest('tr').remove();
			});
		}
		/* $('body').on('keypress', '#ex_factory_date', function (event) {
			var x = event.which;
			if (x == 32) {
				var v1 = $('#cn_invoice_no').val().trim();
				var returnfield = "Ex_Factory_Date";
				var field_id = $(this).attr('id');
				var dataSource = '<?php echo base64_encode("(SELECT INV.SHOP_ORDER, SH.[Ex_Factory_Date] FROM [IFS_SHIPMENT] SH, [IFS_CUSTOMER_ORDER_INV_JOIN] INV,  [IFS_CUSTOMER_ORDER_INV_HEAD_UIV] INVH   WHERE INV.INVOICE_ID= INVH.INVOICE_ID AND INVH.SHIPMENT_ID=SH.SHIPMENT_ID   GROUP BY INV.SHOP_ORDER, SH.[Ex_Factory_Date]) a "); ?>';
				var condition = "  UPPER(shop_order)='" + v1 + "'";
				search_helper(dataSource, condition, returnfield, field_id);
				$('#search_val').show();
				return false;
			}
		}); 
		$('body').on('keypress', '#cn_invoice_no', function (event) {
			var x = event.which;
			if (x == 32) {
				var v2 = $(this).val().trim();
				var v1 = $('#cust_code').val().trim();
				var returnfield = "INVOICE_NO";
				var field_id = $(this).attr('id');
				var dataSource = '<?php echo base64_encode("IFS_CUSTOMER_ORDER_INV_JOIN"); ?>';
				var condition = " IDENTITY='" + v1 + "' AND INVOICE_NO like UPPER('%" + v2 + "%')";
				alert (field_id);
				search_helper(dataSource, condition, returnfield, field_id);
				$('#search_val').show();
				return false;
			}
		});*/
		$("body").on("submit", "#cn_discount_charge_form", function (event) {
			var count = document.getElementById("table_dynamic").getElementsByTagName("tr").length;
			if (count < 2) {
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
		$('body').on("click", ".deleteButton", function (e) {
			var target = e.target;
			$(target).closest('tr').remove();
			total_cal();
		});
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
				$("#discount").val(discount_p);
			}
		});
		$("#addButton").click(function () {
			var shop_order_no = $("#cn_invoice_no").val();
			var result = "0";
			if (shop_order_no == '') {
				alert("Sorry!!! Please enter a Shop Order No.");
				$("#cn_invoice_no").focus();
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
			var new_row;
new_row = '<tr id="' + trid + '" class="info">';
	new_row += '<td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="' + shop_order_no + '"/>' + shop_order_no + '</td>';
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
	new_row += '<td><i class="deleteButton fa fa-close"><i/></td>';
new_row += '</tr>';
			$("#table_dynamic").append(new_row);
			$("#cn_invoice_no").focus();
			total_cal();
			clear_field();
			$('#ncd').prop('readonly', true);
			$('#Commission1').prop('readonly', true);
			$('#Commission2').prop('readonly', true);
			$('#payment').prop('readonly', true);
			var obj = $('.my-box');
			var t = obj.val();
			if (obj.length) {
			obj.focus().val(obj.val());
			obj.scrollTop(obj.height());
			}
			amount = 0;
		});
	});
	function clear_table_field() {
		$("#order_id").val("");
		$("#cn_invoice_no").val("");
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
		$(".totalqty").val(0);
		$(".dis_val").val(0);
	}
	function clear_field() {
		$("#cn_invoice_no").val("");
		$("#cn_invoice_no").val("");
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
		$(".dynamic_row_amount").each(function () {
		total_amount += parseFloat($(this).val());
		});
		total_amount = roundToTwo(total_amount);
		$("#total_dis_amount").html(total_amount);
		$("#h_total_dis_amount").val(total_amount);
	}
	function roundToTwo(num) {
		return +(Math.round(num + "e+2") + "e-2");
	}
	function isNumberKey(evt){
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

function cn_discount_charge_form_submit() {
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
	$cn_currency = $_POST ["cn_currency"];
	$remarks = $_POST ["remarks"];
	$dn_ref_no = $_POST ["dn_ref_no"];
	$dn_date = $_POST ["dn_date"];
	$h_total_dis_amount = $_POST ["h_total_dis_amount"];
	$cn_invoice_no = $_POST ["cn_invoice_no"];
	$entry_date = date ( "Y-m-d" );
	$cn_type = "CHARGE"; // this Form submited for CHARGE
	$cn_status = 1;
	$cn_no_old = ReturnFieldValue ( "tbl_serial_manage", "", "cn_no" );
	$cn_no = $cn_no_old + 1;
	odbc_exec ( $conn_db, "UPDATE tbl_serial_manage SET cn_no=cn_no+1" );
	$dn_attachment = "";
	$dn_attachment_path = "";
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
	}
	$SQL = "INSERT INTO tbl_cn_credit_note_master
		([cn_no]
		,[season]
		,[cn_type]
		,[cn_status]
		,[cust_code]
		,[payment]
		,[ncd]
		,[Commission1]
		,[Commission2]
		,[total_discount]
		,[remarks]
		,[dn_ref_no]
		,[dn_date]
		,[dn_attachment]
		,[dn_attachment_path]
		,[cn_invoice_no]
		,[reason]
		,[user_id]
		,[entry_date]
		,[cn_currency])
	VALUES(
		$cn_no
		,'$season'
		,'$cn_type'
		,'$cn_status'
		,'$cust_code'
		,'$payment'
		, $ncd
		, $Commission1
		, $Commission2
		, $h_total_dis_amount
		,'$remarks'
		,'$dn_ref_no'
		,'$dn_date'
		,'$dn_attachment'
		,'$dn_attachment_path'
		,'$cn_invoice_no'
		,'$reason_code'
		,'$user_id'
		,'$entry_date'
		,'$cn_currency'
	)";
	odbc_exec ( $conn_db, $SQL );
	/* Array Value */
	$shop_order_no = $_POST ["shop_order_no"];
	$val = ''; /* Details Data will be added into this variable for Insert Query */
	foreach ( $shop_order_no as $key => $value ) {
		$cust_item_no = $_POST ["cust_item_no"] [$key];
		$apex_sales_part = $_POST ["apex_sales_part"] [$key];
		$last = $_POST ["last"] [$key];
		$cust_po_date = date ( "Y-m-d", strtotime ( $_POST ["cust_po_date"] [$key] ) );
		$ex_factory_date = date ( "Y-m-d", strtotime ( $_POST ["Ex_Factory_Date"] [$key] ) );
		$quantity = $_POST ["totalqty"] [$key];
		$discount_val = $_POST ["discount_val"] [$key];

		$val .= "($cn_no,'$value', '$cust_item_no', '$apex_sales_part', '$last' ,'$cust_po_date', '$ex_factory_date', $quantity, $discount_val, '$user_id', '$entry_date') ,";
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
		,[quantity]
		,[discount_val]
		,[user_id]
		,[entry_date])
	VALUES $val ";

	odbc_exec ( $conn_db, $SQL );

	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript"> alert("Credit Note ' . $cn_no . ' Save Successfully");	</script>';
	} else {
		odbc_rollback ( $conn_db );
	}
	odbc_close ( $conn_db );
}

/* Cn CHARGE Update Form Start */
function cn_discount_charge_update_form($cn_no) {
$user_id = $_SESSION ["SESS_MEMBER_ID"];
include ("../admin/connection.php");

$SQL = "SELECT [cn_no]
		,[season]
		,[cn_type]
		,[cn_status]
		,[cust_code]
		,[payment]
		,[ncd]
		,[Commission1]
		,[Commission2]
		,[total_discount]
		,[remarks]
		,[dn_ref_no]
		,[dn_date]
		,[dn_attachment]
		,[dn_attachment_path]
		,[cn_invoice_no]
		,[cn_currency]
		,[reason]
		,[user_id]
		,[entry_date] FROM tbl_cn_credit_note_master WHERE cn_status>=1 AND cn_no=$cn_no ";

$rsm = odbc_exec ( $conn_db, $SQL );
while ( odbc_fetch_row ( $rsm ) ) {
$u_season = odbc_result ( $rsm, "season" );
$u_cast_code = trim ( odbc_result ( $rsm, "cust_code" ) );
$u_dn_ref_no = odbc_result ( $rsm, "dn_ref_no" );
$u_dn_date = DATE ( "Y-m-d", strtotime ( odbc_result ( $rsm, "dn_date" )) );
$u_payment = odbc_result ( $rsm, "payment" );
$u_ncd = odbc_result ( $rsm, "ncd" );
$cn_type = strtoupper ( odbc_result ( $rsm, "cn_type" ) );
$u_Commission1 = odbc_result ( $rsm, "Commission1" );
$u_Commission2 = odbc_result ( $rsm, "Commission2" );
$u_remarks = odbc_result ( $rsm, "remarks" );
$u_h_total_dis_amount = odbc_result ( $rsm, "total_discount" );
$u_reason = odbc_result ( $rsm, "reason" );
$u_cn_invoice_no = odbc_result ( $rsm, "cn_invoice_no" );
$u_cn_currency = odbc_result ( $rsm, "cn_currency" );
$u_dn_attachment = odbc_result ( $rsm, "dn_attachment" );
}
?>
<form method="POST" action="index.php"  enctype="multipart/form-data" id="cn_discount_charges_update_form">
<input type="hidden" name="sql" value="cn_discount_charge_update_form_submit">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($user_id . '_') ?>">
<input type="hidden" name="cn_no" value="<?php echo $cn_no; ?>">
<div class="box">
<div class="box-header">
	<h2><?php echo $cn_type . " UPDATE FORM  <strong>[CN No. " . $u_season . "/" . $u_cast_code . "/" . $cn_no . "]</strong>"; ?></h2>
	<div class="box-icon">
		<a class="btn-max"></a> <a class="btn-close"><i class="fa fa-times"></i></a>
	</div>
</div>
<div class="row">
	<div class="col-md-2">
	<span class="label label-primary">SEASON</span> <input type="text"
	class="form-control" id="season" name="season" value="<?php echo $u_season; ?>" readonly>
	</div>
	<div class="col-md-3">
	<span class="label label-primary">CUSTOMER</span> <SELECT name="cust_code" id="cust_code" CLASS="form-control" required="required" readonly>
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
	<span class="label label-primary">DEBIT NOTE REF NO</span> 
	<input type="text"	name="dn_ref_no" class="form-control" required="required" value="<?php echo $u_dn_ref_no; ?>" >
	</div>
	<div class="col-md-2">
	<span class="label label-primary">DEBIT NOTE DATE</span> 
	<input type="text"	name="dn_date" class="form-control datepicker" required="required" value="<?php echo $u_dn_date; ?>" >
	</div>
	<div class="col-md-3">
	<span class="label label-primary">DEBIT NOTE ATTACHMENT</span> 
	<input type="file" name="dn_attachment" id="dn_attachment"><div id="dn_attachment_name"><?php echo $u_dn_attachment; ?></div>
	</div>
</div>
<div class="row">
	<div class="col-md-6" id="commission_info">
		<div class="col-md-3">
		<span class="label label-primary">PAYMENT </span> <input
		type="text" name="payment" id="payment"
		class="form-control input-sm" readonly
		value="<?php echo $u_payment; ?>">
		</div>
		<div class="col-md-3">
		<span class="label  label-primary">NCD </span>
		<div class="input-group">
		<input type="text" name="ncd" id="ncd" readonly
		class="form-control input-sm"
		value="<?php echo $u_ncd; ?>"> <span
		class="input-group-addon">%</span>
		</div>
		</div>
		<div class="col-md-3">
		<span class="label  label-primary">COMMISSION 1 </span>
		<div class="input-group">
		<input type="text" name="Commission1" id="Commission1" readonly
		class="form-control input-sm"
		value="<?php echo $u_Commission1; ?>"> <span
		class="input-group-addon">%</span>
		</div>
		</div>
		<div class="col-md-3">
		<span class="label  label-primary">COMMISSION 2 </span>
		<div class="input-group">
		<input type="text" name="Commission2" id="Commission2" readonly
		class="form-control input-sm"
		value="<?php echo $u_Commission2; ?>"> <span
		class="input-group-addon">%</span>
		</div>
		</div>
	</div>
	<div class="col-md-2">
		<span class="label label-primary">INVOICE NO</span>
		<input type="text" name="cn_invoice_no" id="cn_invoice_no" class="form-control" required="required" value="<?php echo $u_cn_invoice_no; ?>">
	</div>
	<div class="col-md-1">
		<span class="label label-primary">CURRENCY</span>
		<select name="cn_currency" id="cn_currency" CLASS="form-control" required="required">
		<OPTION value="" <?php if ($u_cn_currency == ""){echo "Selected";} ?> ></OPTION>
		<OPTION value="USD" <?php if ($u_cn_currency == "USD"){echo "Selected";} ?> >USD</OPTION>
		<OPTION value="EURO" <?php if ($u_cn_currency == "EURO"){echo "Selected";} ?> >EURO</OPTION>
		</select>
	</div>
	<div class="col-md-1">
		<span class="label label-success">TOTAL CHARGE</span>
		<input type="text" name="h_total_dis_amount" id="h_total_dis_amount" class="form-control" value="<?php echo $u_h_total_dis_amount; ?>" />
	</div>
	<div class="col-md-2">
	<span class="label label-primary">REASON</span>
	<SELECT name="reason_code" id="reason_code" class="form-control" required="required">
	<OPTION value="Air Shipment" <?php if ($u_reason == "Air Shipment"){echo "Selected";} ?> >Air Shipment</OPTION>
	<OPTION value="Doc Delay" <?php if ($u_reason == "Doc Delay"){echo "Selected";} ?> >Doc Delay</OPTION>
	<OPTION value="CBM Dis" <?php if ($u_reason == "CBM Dis"){echo "Selected";} ?> >CBM Dis</OPTION>
	<OPTION value="CBM Dis" <?php if ($u_reason == "Undefined"){echo "Selected";} ?> >Undefined</OPTION>
	</SELECT>
	</div>
</div>
<div class="box-content">
<div class="row">
<div class="row-fluid">
<div class="col-md-12">
	<div class="box-inner">
		<div class="form-group">
			<div class="hide alert badge-red " role="alert" id="warning" style="color: #FFFFFF;"></div>
			<div class="my-box " id="my-box" style="height: 400px;">
				<div class="table-responsive">
					<table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover">
						<thead>
							<tr>
								<th>Shop Order No</th>
								<th>Customer Item</th>
								<th>Article</th>
								<th>Last</th>
								<th>CD Date</th>
								<th>PO Date</th>
								<th>Invoice No</th>
								<th>EX Factory</th>
								<th>Quantity</th>
								<th>Discount</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody id="cn_edit_form_dtaila_table_body">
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
	$price = round ( odbc_result ( $rsd, "price" ), 2 );
	$quantity = round ( odbc_result ( $rsd, "quantity" ), 2 );
	$amount = round ( odbc_result ( $rsd, "amount" ), 2 );
	$c_discount = (odbc_result ( $rsd, "c_discount" ));
	$discount_p = (odbc_result ( $rsd, "discount_p" ));
	$discount_val = (odbc_result ( $rsd, "discount_val" ));
	$new_row .= '<tr id="' . $trid . '" class="info"><td><input type="hidden" class="shop_dup" name="shop_order_no[]" value="' . $shop_order_no . '"/>' . $shop_order_no . '</td>';
	$new_row .= '<td><input type="hidden" name="cust_item_no[]" value="' . $cust_item_no . '"/>' . $cust_item_no . '</td>';
	$new_row .= '<td><input type="hidden" name="apex_sales_part[]" value="' . $apex_sales_part . '"/>' . $apex_sales_part . '</td>';
	$new_row .= '<td><input type="hidden" name="last[]" value="' . $last . '"/>' . $last . '</td>';
	$new_row .= '<td><input type="hidden" name="cust_po_date[]" value="' . $cust_po_date . '"/>' . $cust_po_date . '</td>';
	$new_row .= '<td><input type="hidden" name="cust_po_date[]" value="' . $cust_po_date . '"/>' . $cust_po_date . '</td>';
	$new_row .= '<td><input type="hidden" name="u_cn_invoice_no[]" value="' . $u_cn_invoice_no . '"/>' . $u_cn_invoice_no . '</td>';
	$new_row .= '<td><input type="hidden" name="Ex_Factory_Date[]" value="' . $ex_factory_date . '"/>' . $ex_factory_date . '</td>';
	$new_row .= '<td><input type="hidden" name="totalqty[]" class="totalqty" value="' . $quantity . '"/>' . $quantity . '</td>';
	$new_row .= '<td><input type="hidden" name="discount_val[]" class="dynamic_row_amount dis_val" value="' . $discount_val . '"/><span class="view_dis_val">' . round ( $discount_val, 2 ) . '</span></td>';
	$new_row .= '<td><i class="deleteButton fa fa-close"><i/></td></tr>';
	echo $new_row;
	$total_ds += $discount_val;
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

<script type="text/javascript">

$(function () 
{

		//Add 7 5 18

		$("body").on("click",".drop_row",function(){
					$(this).closest('tr').remove();
					discount_calculation();
				})
				
				$("body").on("keypress","#h_total_dis_amount",function(){
					discount_calculation();
				})
				
				$("body").on("blur","#h_total_dis_amount",function(){
					discount_calculation();
				})
				
				function discount_calculation(){
					var total_quantity=0;
					$(".totalqty").each(function(){
						var v=$(this).val();
						v=parseFloat(v);
						total_quantity=total_quantity+v;
					});
					//alert(total_quantity);

					var charge_rate=0;
					var total_dis_amount=parseFloat($("#h_total_dis_amount").val());
					
					if(total_dis_amount!=0){
						charge_rate=total_dis_amount/total_quantity;
					}
					$(".totalqty").each(function(){
						var qty=$(this).val();
						var dis_val=roundToTwo(charge_rate*qty);
						
						$(this).closest("tr").find(".dis_val").val(dis_val);
						$(this).closest("tr").find(".view_dis_val").html(dis_val);
					});
				}




		$('body').on('blur', '#cn_invoice_no', function (event) {
					var invoice_no = $(this).val().trim();
					var cust_code = $('#cust_code').val().trim();
					var season = $('#season').val().trim();
					//alert(invoice_no);
					 $.ajax({
						 url: "shop_order.php",
						 type: "POST",
						 data: {token: "invoice_no_dtls", input: invoice_no, cust_code: cust_code,season: season},
						 dataType: "json",
						 success: function (data) {
						 	console.log(data);
							 var table="";
							 $.each(data, function (i, e) {
								 table+='<tr>';
									table+='<td>'+e.shop_order_no+'<input type="hidden" name="order_id[]" value="'+e.order_id+'"><input type="hidden" name="shop_order_no[]" value="'+e.shop_order_no+'"></td>';
									table+='<td>'+e.cust_item_no+'<input type="hidden" name="cust_item_no[]" value="'+e.cust_item_no+'"></td>';
									table+='<td>'+e.apex_sales_part+'<input type="hidden" name="apex_sales_part[]" value="'+e.apex_sales_part+'"></td>';
									table+='<td>'+e.last+'<input type="hidden" name="last[]" value="'+e.last+'"></td>';
									table+='<td>'+e.cust_cd_date.substring(0, 10)+'<input type="hidden" name="cust_cd_date[]" value="'+e.cust_cd_date.substring(0, 10)+'"></td>';
									table+='<td>'+e.cust_po_date.substring(0, 10)+'<input type="hidden" name="cust_po_date[]" value="'+e.cust_po_date.substring(0, 10)+'"></td>';
									table+='<td>'+e.INVOICE_NO+'<input type="hidden" name="INVOICE_NO[]" value="'+e.INVOICE_NO+'"></td>';
									table+='<td>'+e.Ex_Factory_Date.substring(0, 10)+'<input type="hidden" name="Ex_Factory_Date[]" value="'+e.Ex_Factory_Date.substring(0, 10)+'"></td>';
								//	table+='<td>'+e.totalqty+'<input type="hidden" class="input-small totalqty" name="totalqty[]" value="'+e.totalqty+'"></td>';
									table+='<td>'+e.INVOICED_QTY+'<input type="hidden" class="input-small totalqty" name="totalqty[]" value="'+ parseInt(e.INVOICED_QTY)+'"></td>';
									table+='<td><input type="hidden" style="width:115px;" class="form-control dis_val" name="discount_val[]" value="'+e.discount_val+'"><span class="view_dis_val">'+e.discount_val+'</span></td>';
									table+='<td class="drop_row"><i class="fa fa-times"></i></td>';
								table+='</tr>';
							 });
							//clear_table_field();
							 $("#table_dynamic tbody").html(table);
						 },
						 complete:function(){
						 	discount_calculation();
						 }
					 });
				});


		// End 7 5 18


		var trid = 1;
		$("#cust_code").select2();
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



			$("body").on("submit", "#cn_discount_charges_update_form", function (event) {
			var count = document.getElementById("table_dynamic").getElementsByTagName("tr").length;
			if (count < 2) {
				alert("There is no row for update.");
				event.preventDefault();
			} else {
				var r = confirm("Do you want to update ?")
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


		$("body").on("blur", "#discount", function () {
		var discount_p = $("#discount").val();
		var Qty = $("#Quantity").val();
		var price = $("#h_price").val();
		price = roundToTwo(price);
		var gross = Qty * price;
		var cm_dis = cm_discount_calc();
		if (discount_p > 0) {
		discount_val = ((gross - cm_dis) * (discount_p / 100));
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
}
);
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
	var equ_rate = 0;
	var equ_amt = 0;
	var equ_point = 0;
	$(".dynamic_row_amount").each(function () {
	total_amount += parseFloat($(this).val());
	});
	total_amount = roundToTwo(total_amount);
	$("#total_dis_amount").html(total_amount);
	$("#h_total_dis_amount").val(total_amount);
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
/*
function scrollToBottom(id) {
div_height = $("#" + id).height();
div_offset = $("#" + id).offset().top;
window_height = $(window).height();
$('html,body').animate({
scrollTop: div_offset - window_height + div_height
}, 'slow');
}
*/
</script>
<?php
}

/* Cn CHARGE Update Form End */
function cn_discount_charge_update_form_submit() {
//mojjammal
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
	$dn_ref_no = $_POST ["dn_ref_no"];
	$dn_date = $_POST ["dn_date"];
	$payment = $_POST ["payment"];
	$ncd = $_POST ["ncd"];
	$Commission1 = $_POST ["Commission1"];
	$Commission2 = $_POST ["Commission2"];
	$cn_invoice_no = $_POST ["cn_invoice_no"];
	$cn_currency = $_POST ["cn_currency"];
	$h_total_dis_amount = $_POST ["h_total_dis_amount"];
	$cn_currency=$_POST["cn_currency"];
	$reason_code = $_POST ["reason_code"];
	$entry_date = date ( "Y-m-d" );
	$cn_no = $_POST ["cn_no"];
	$remarks = $_POST ["remarks"];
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
$q="UPDATE tbl_cn_credit_note_master SET total_discount=$h_total_dis_amount, cn_currency='$cn_currency', remarks='$remarks', dn_ref_no='$dn_ref_no', dn_date='$dn_date', reason='$reason_code' WHERE cn_no=$cn_no " ;
odbc_exec ( $conn_db, $q);
/* Array Value */
$shop_order_no = $_POST ["shop_order_no"];

$sql_h = "INSERT INTO [tbl_cn_credit_note_details_h]
([sl]			      ,[cn_no]
,[shop_order_no]	  ,[cust_item_no]
,[apex_sales_part]  ,[last]
,[cust_po_date]	      ,[ex_factory_date]
,[price]	      ,[quantity]
,[amount]	      ,[c_discount]
,[discount_p]	      ,[discount_val]
,[user_id]	      ,[entry_date])
SELECT [sl]	      ,[cn_no]
,[shop_order_no]	      ,[cust_item_no]
,[apex_sales_part]	      ,[last]
,[cust_po_date]	      ,[ex_factory_date]
,[price]	      ,[quantity]
,[amount]	      ,[c_discount]
,[discount_p]	      ,[discount_val]
,[user_id]	      ,[entry_date]
FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no";

odbc_exec ( $conn_db, $sql_h ); // Insert Into history
odbc_exec ( $conn_db, "DELETE FROM tbl_cn_credit_note_details WHERE cn_no=$cn_no" );

$val = ''; /* Details Data will be added into this variable for Insert Query */

$shop_order_no = $_POST ["shop_order_no"];
	$val = ''; /* Details Data will be added into this variable for Insert Query */
	foreach ( $shop_order_no as $key => $value ) {
		$cust_item_no = $_POST ["cust_item_no"] [$key];
		$apex_sales_part = $_POST ["apex_sales_part"] [$key];
		$last = $_POST ["last"] [$key];
		$cust_po_date = date ( "Y-m-d", strtotime ( $_POST ["cust_po_date"] [$key] ) );
		$ex_factory_date = date ( "Y-m-d", strtotime ( $_POST ["Ex_Factory_Date"] [$key] ) );
		$quantity = $_POST ["totalqty"] [$key];
		$discount_val = $_POST ["discount_val"] [$key];

		$val .= "($cn_no,'$value', '$cust_item_no', '$apex_sales_part', '$last' ,'$cust_po_date', '$ex_factory_date', $quantity, $discount_val, '$user_id', '$entry_date') ,";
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
		,[quantity]
		,[discount_val]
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
</style>
