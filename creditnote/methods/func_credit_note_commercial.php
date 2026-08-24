
<?php
function cn_commercial_pending_list() {
	include ('../admin/connection.php');
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	
	$sql = "select a.*, b.cust_name from tbl_cn_credit_note_master a LEFT OUTER JOIN tbl_customer b ON a.cust_code=b.cust_code
 WHERE cn_status=3 and isnull(a.reason,'')<>'Air Shipment'";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List For Adjustment</h2>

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
					<th>Conv. Factor</th>
					<th>Conv. Discount Amount</th>
					<th>Adjust</th>
				</tr>
			</thead>
			<tbody>';
	while ( odbc_fetch_row ( $rs ) ) {
		$cn_type = odbc_result ( $rs, "cn_type" );
		$cn_no = odbc_result ( $rs, "cn_no" );
		$conv_factor=odbc_result ( $rs, "conv_factor" );
		$total_discount=odbc_result ( $rs, "total_discount");
		$conv_total_discount=$total_discount*$conv_factor;


		echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
		echo '<tr>
					<td>' . $cn_no . '</td>
					<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
					<td>' . odbc_result ( $rs, "season" ) . '</td>
					<td>' . $cn_type . '</td>
					<td>' . round ( odbc_result ( $rs, "total_discount" ), 2 ) . '</td>
					<td>' . round ( odbc_result ( $rs, "conv_factor" ), 3 ) . '</td>
					<td>' . round ( $conv_total_discount, 2 ) . '</td>
					<td><a class="cn_details" id="' . $cn_no . '" href="?token=' . md5 ( "cn_adjust_commercial" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '"><i class=" fa  fa-arrow-right" ></i></a></td>
					
				</tr>';
	}
	
	echo '
			</tbody>
		</table>
		</div>
	</div>
';
}

?>




 <?php
	function cn_adjust_form($cn_no) {
		?>
<form method="POST" action="index.php">
	<input type="hidden" name="sql" value="cn_adjust_form_submit"> <input
		type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]."_"); ?> ">
		
<?php
		require ("../admin/connection.php");
		
		$sql = "select a.*, b.cust_name from tbl_cn_credit_note_master a LEFT OUTER JOIN tbl_customer b ON a.cust_code=b.cust_code WHERE cn_status=3 and cn_no=$cn_no and isnull(a.reason,'')<>'Air Shipment'";
		
		$rs = odbc_exec ( $conn_db, $sql );
		
		echo '<div class="box">
		<!--<div class="box-header">

		</div>-->
		<div class="box-content">
			
		<table class="table table-condensed" id="cn_list_for_release" >
			
			<tbody>';
			$conv_factor=1;
		while ( odbc_fetch_row ( $rs ) ) {
			$cn_type = odbc_result ( $rs, "cn_type" );
			$cn_no = odbc_result ( $rs, "cn_no" );
			$total_discount = odbc_result ( $rs, "total_discount" );
			$conv_factor = odbc_result ( $rs, "conv_factor" );
			if($conv_factor==0)
				$conv_factor=1;

				$conv_total_discount=$conv_factor*$total_discount;

			echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
			echo '<tr>
					<th>CN No. </th>
					<td>: ' . $cn_no . '</td>
					<th>Customer</th>
					<td>: ' . odbc_result ( $rs, "cust_name" ) . '</td>
					<th>Season </th>
					<td>: ' . odbc_result ( $rs, "season" ) . '</td>
					<th>CN Type</th>
					<td>: ' . $cn_type . '</td>
					
				</tr>
				<tr>
				<td colspan=2></td>
				<th>Discount Amount </th>
					<td>: ' . round ($total_discount,2) .
					 '<input type="hidden" name="total_discount" id="total_discount" value="' . round ($total_discount,2) . '">
					 </td>
				<th>Convertion Factor </th>
					<td>:'.round($conv_factor,5).'</td>
				<th>Converted Discount Amount </th>
					<td>: ' . round ( $conv_total_discount, 2 ) . '<input type="hidden" name="conv_total_discount" id="conv_total_discount" value="' . round ( $conv_total_discount, 2 ) . '"</td>

				</tr>';
		}
		
		echo '</tbody>
		</table>
	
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
		  	LEFT OUTER JOIN [IFS_CUSTOMER_ORDER_INV_JOIN] inv on cn.shop_order_no= inv.SHOP_ORDER where cn.cn_no=$cn_no ";
		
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
					<th>Conv Discount</th>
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
				$c_discount = round ( odbc_result ( $rsd, "c_discount" ), 3 );
				$discount_p = round ( odbc_result ( $rsd, "discount_p" ), 3 );
				$discount_val = round ( odbc_result ( $rsd, "discount_val" ), 3 );
				$conv_discount_val= round ( (odbc_result ( $rsd, "discount_val" )*$conv_factor) , 2 );

				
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
					<td>' . $conv_discount_val . '</td>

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
					<th>Conv Discount</th>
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
				$c_discount = round ( odbc_result ( $rsd, "c_discount" ), 3 );
				$discount_p = round ( odbc_result ( $rsd, "discount_p" ), 3 );
				$discount_val = round ( odbc_result ( $rsd, "discount_val" ), 3 );
				$conv_discount_val= round ( (odbc_result ( $rsd, "discount_val" )*$conv_factor) , 2 );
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
					<td>' . $conv_discount_val . '</td>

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
				Total Adjusted Amout: <span id="total_adjust_amt"></span><input
					type="hidden" name="h_total_adjust_amt" id="h_total_adjust_amt">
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
						<tr>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="row text-center">
				<div class="col-md-2">
					Claimed Invoice<input class="form-control"
						placeholder="Claimed Invoice" type="text" name="claimed_inv"
						id="claimed_inv">
				</div>
				<div class="col-md-2">
					Claimed IFS Invoice<input class="form-control" type="text"
						name="claimed_inv_ifs" id="claimed_inv_ifs">
				</div>
				<div class="col-md-2">
					Adjust Invoice<input class="form-control" type="text"
						name="adjust_inv" id="adjust_inv">
				</div>
				<div class="col-md-2">
					Adjust IFS Invoice<input class="form-control" type="text"
						name="adjust_inv_ifs" id="adjust_inv_ifs">
				</div>
				<div class="col-md-2">
					Adjust Invoice Value<input class="form-control" type="text"
						name="adjust_inv_val" id="adjust_inv_val"
						onkeypress="return isNumberKey(event)">
				</div>
				<div class="col-md-1">
					Adjusted<input class="form-control" type="text" name="adjust_amt"
						id="adjust_amt" onkeypress="return isNumberKey(event)">
				</div>
				<div class="col-md-1">
					<a href="#" class="btn btn-sm btn-primary " id="add_adjust_row"><i
						class="fa fa-plus"></i></a>
				</div>
			</div>
			<br>
			<button type="submit" class="btn btn-success btn-mini"
				id="save_adjustment">
				<i class="fa fa-save"></i> Save
			</button>
		</div>



	</div>


</form>

<script>



	$(function(){
			   var showText = function (target, message, index, interval) { 
				var text='';
		  if (index < message.length) {
			  text+=message[index++];
		    $(target).val(text);
		    setTimeout(function () { showText(target, message, index, interval); }, interval);
		  }
		}
		
		
		$("body").on("blur","#adjust_inv", function(){
			var adjust_inv= $(this).val();
			$.ajax({
				url:"ajax_search.php",
				type:"POST",
				data:{apexinvno:adjust_inv,token:"ifsinvno" },
				success:function(data){
					if(data!=''){
					$("#adjust_inv_ifs").val(data);
					}
				}

			});
		});



		$("body").on("blur","#claimed_inv", function(){
			var claimed_inv= $(this).val();
			console.log(claimed_inv);
			$.ajax({
				url:"ajax_search.php",
				type:"POST",
				data:{apexinvno:claimed_inv,token:"ifsinvno" },
				
				success:function(data){
					if(data!=''){
					$("#claimed_inv_ifs").val(data);
					}
				}

			});
		});
		
		
	   

		$("input").css({backgroundColor: "#C3CEDA", color: "#000"});
		
				$('body').on("click", ".deleteButton", function (e) {
					var target = e.target;
					$(target).closest('tr').remove();
					total_cal();

				});

				var trid=1;
				var total_discount=$("#conv_total_discount").val();

				
				
		//$("body").on("click","#add_adjust_row",function(){
			$("#add_adjust_row").click(function(){
				
				var claimed_inv=$("#claimed_inv").val();
				var claimed_inv_ifs=$("#claimed_inv_ifs").val();
				var adjust_inv=$("#adjust_inv").val();
				var adjust_inv_ifs=$("#adjust_inv_ifs").val();
				var adjust_inv_val=$("#adjust_inv_val").val();
				var adjust_amt=$("#adjust_amt").val();
				var total_adjust_amt=$("#h_total_adjust_amt").val();
				
				
				

						var result="0";
						
						if(claimed_inv==''){
							alert("Sorry!!! Please enter a Claimed Invocie No.");
							$("#claimed_inv").focus();
							return;
						}
						

						if(claimed_inv_ifs==''){
							alert("Sorry!!! Please enter a Claimed IFS Invoice No.");
							$("#claimed_inv_ifs").focus();
							return;
						}
						

						if(adjust_inv==''){
							alert("Sorry!!! Please enter Invoice No. For Ajdustment");
							$("#adjust_inv").focus();
							return;
						}
						
						if(adjust_inv_ifs==''){
							alert("Sorry!!! Please enter IFS Invoice No. For Ajdustment");
							$("#adjust_inv_ifs").focus();
							return;
						}
						if(adjust_inv_val==''){
							alert("Sorry!!! Please enter Invoice Value");
							$("#adjust_inv_val").focus();
							return;
						}
						if(adjust_amt==''){
							alert("Sorry!!! Please enter Adjusted Amount");
							$("#adjust_amt").focus();
							return;
						}

						if(adjust_amt==''){
							alert("Sorry!!! Please enter Adjusted Amount");
							$("#adjust_amt").focus();
							return;
						}

						if(adjust_amt> parseFloat(total_discount)){
							console.log("Ajdust Amount :"+ adjust_amt +" AND total Discount"+total_discount);
							alert("Sorry!!! Adjusted Amount is greater then Discount Amount.");
							$("#adjust_amt").focus();
							return;
						}



						/*
						$(".inv_dup").each(function(){
							var chk_med=$(this).val();
							if(adjust_inv==chk_med){
								alert("Sorry!!! This Invocie already added into list...");
								result="1";
								return;
							}
						});
						if(result=="1"){
							return;
						}
						*/

						var new_row;
							new_row ='<tr class="active" id="'+trid+'"><td><input type="hidden" name="cn_claimed_inv[]" value="'+ claimed_inv +'"/>' + claimed_inv + '</td>';
							new_row+='<td><input type="hidden" name="cn_claimed_inv_ifs[]" value="'+ claimed_inv_ifs +'"/>' + claimed_inv_ifs + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_inv[]" class="inv_dup"  value="'+ adjust_inv +'"/>' + adjust_inv + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_inv_ifs[]" value="'+ adjust_inv_ifs +'"/>' + adjust_inv_ifs + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_inv_val[]" value="'+ adjust_inv_val +'"/>' + adjust_inv_val + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_amt[]"  class="dynamic_row_amount" value="'+ adjust_amt +'"/>' + adjust_amt + '</td>';
							new_row+='<td><i class="deleteButton fa fa-close"><i/></td></tr>';
						
						$("#adjust_table").append(new_row);
						$("#claimed_inv").focus();

						total_cal();

						total_adjust_amt=$("#h_total_adjust_amt").val();


						if(total_adjust_amt> parseFloat(total_discount)){
							alert("Total Ajdusted Amount is Greater then Total Discount Amount.");
							$('#adjust_table tr:last').remove();
							$("#adjust_amt").focus();
							return;
						}


						var obj = $('.my-box');
						var t = obj.val();
						if(obj.length){
							// to put cursor at the end
							obj.focus().val(obj.val());
							// to scroll the textarea
							obj.scrollTop(obj.height());

						}
						trid++;
						 amount=0;

				$("#claimed_inv").val("");
				$("#claimed_inv_ifs").val("");
				$("#adjust_inv").val("");
				$("#adjust_inv_ifs").val("");
				$("#adjust_inv_val").val("");
				$("#adjust_amt").val("");


		});



	function roundToTwo(num) {    
		return +(Math.round(num + "e+2")  + "e-2");
	}
	
		function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : event.keyCode;
          if (charCode != 46 && charCode > 31 
        &&(charCode < 48 || charCode > 57))
             return false;
			else
          return true;
       }



       function total_cal(){
		var total_amount=0;

		$(".dynamic_row_amount").each(function(){
			 total_amount +=  parseFloat($(this).val());
		});
		total_amount=roundToTwo(total_amount);
		$("#total_adjust_amt").html(total_amount);
		$("#h_total_adjust_amt").val(total_amount);
		

	}
	
	   

	});
</script>



<?php
	}
	?>



<?php
function cn_adjust_form_submit() {
	require ('../admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	
	$cn_no = $_POST ['cn_no'];
	$cn_type = $_POST ['cn_type'];
	$total_discount = $_POST ['total_discount'];
	$total_adjust_amt = $_POST ['h_total_adjust_amt'];
	$entry_date = date ( "Y-m-d" );
	
	/* Master Table Update */
	$SQL = "UPDATE [tbl_cn_credit_note_master] SET [adjust_amount]=$total_adjust_amt, [cn_status]=5 WHERE cn_no=$cn_no";
	odbc_exec ( $conn_db, $SQL );
	
	$cn_claimed_inv = $_POST ['cn_claimed_inv'];
	
	$value = '';
	
	foreach ( $cn_claimed_inv as $key => $val ) {
		
		$cn_claimed_inv_ifs = $_POST ["cn_claimed_inv_ifs"] [$key];
		$cn_adjust_inv = $_POST ["cn_adjust_inv"] [$key];
		$cn_adjust_inv_ifs = $_POST ["cn_adjust_inv_ifs"] [$key];
		$cn_adjust_inv_val = $_POST ["cn_adjust_inv_val"] [$key];
		$cn_adjust_amt = $_POST ["cn_adjust_amt"] [$key];
		
		$value .= "($cn_no,'$val','$cn_claimed_inv_ifs','$cn_adjust_inv','$cn_adjust_inv_ifs',$cn_adjust_inv_val,$cn_adjust_amt,'','$user_id','$entry_date') ,";
	}
	
	$value = trim ( $value, " ," );
	
	$SQL = "INSERT INTO [tbl_cn_credit_note_adjustment_details]
           ([cn_no]
           ,[cn_claimed_inv]
           ,[cn_claimed_inv_ifs]
           ,[cn_adjust_inv]
           ,[cn_adjust_inv_ifs]
           ,[cn_adjust_inv_val]
           ,[cn_adjust_amt]
           ,[status]
           ,[user_id]
           ,[entry_date])
		VALUES $value";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">	alert("Credit Note ' . $cn_no . ' adjust Successfully");	</script>';
	} else {
		odbc_rollback ( $conn_db );
	}
	odbc_close ( $conn_db );
}

?>



<?php
function cn_commercial_edit_list() {
	include ('../admin/connection.php');
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	
	$sql = "select a.*, b.cust_name from tbl_cn_credit_note_master a LEFT OUTER JOIN tbl_customer b ON a.cust_code=b.cust_code
 WHERE cn_status=5  ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List For Adjustment</h2>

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
					<th>Conv Factor</th>
					<th>Conv Amount</th>
					<th>Adjust Amount</th>
					<th>Adjustable Amount</th>
					<th>Edit</th>
					<th>Complete</th>
				</tr>
			</thead>
			<tbody>';
			$conv_factor=1;
	while ( odbc_fetch_row ( $rs ) ) {
		$cn_type = odbc_result ( $rs, "cn_type" );
		$cn_no = odbc_result ( $rs, "cn_no" );
		$total_discount = round ( odbc_result ( $rs, "total_discount" ), 2 );
		$conv_factor = round ( odbc_result ( $rs, "conv_factor" ), 5 );
		if ($conv_factor==0)
		$conv_factor=1;
		
		$conv_discount_val=round(odbc_result ( $rs, "total_discount" )*$conv_factor,2);

		$adjust_amount = round ( odbc_result ( $rs, "adjust_amount" ), 2 );
		$adjustable = round ( (odbc_result ( $rs, "total_discount" )*$conv_factor) - odbc_result ( $rs, "adjust_amount" ), 2 );
		echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
		echo '<tr ';
		if ($conv_discount_val == $adjust_amount)
			echo ' class="success"';
		echo '>
					<td>' . $cn_no . '</td>
					<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
					<td>' . odbc_result ( $rs, "season" ) . '</td>
					<td>' . $cn_type . '</td>
					<td>' . $total_discount . '</td>
					<td>' . $conv_factor . '</td>
					<td>' . round($adjust_amount,2) . '</td>
					<td>' . $conv_discount_val . '</td>
					<td>' . round ( $adjustable, 2 ) . '</td>
					<td><a class="btn btn-primary btn-sm" id="' . $cn_no . '" href="?token=' . md5 ( "cn_adjust_commercial_edit" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '"><i class=" fa  fa-edit" ></i></a></td>
					 <td> ';
		if ($conv_discount_val == $adjust_amount) {
			echo '<button class="btn btn-success btn-sm cn_adjust_details" id="' . $cn_no . '" value="?token=' . md5 ( "cn_adjust_commercial_complete" ) . '&sl=' . odbc_result ( $rs, "cn_no" ) . '"><i class=" fa fa-check-square-o" ></i></button></td>';
		}
		
		echo '</tr>';
	}
	
	echo '
			</tbody>
		</table>
		</div>
	</div>
';
	
	?>

<script type="text/javascript">
	
	$(function() {
				
		$("#cn_list_for_release").dataTable();

		$("body").on("click",".cn_adjust_details", function(e) {
		    var link = $(this).val();

		    e.preventDefault();
		    var sl=$(this).attr("id");
		    var cn_type=$("#cn_type_"+sl).val();


		    $.ajax({
		    	url:"credit_note_adjust_details.php",
		    	type:"GET",
		    	data:{sl:sl, cn_type:cn_type},
		    	success:function(result){

		    		$("<div>"+result+"</div>").dialog({
				    	title:"Credit Note Details",
				    	height:"auto",
				    	width:"100%",
				        buttons: {
		            "Complete": function() {


		            	$(" <div class='alert alert-warning'>Do you want to change status Complete for this credit note??</div> ").dialog({
		            		position: ['center',20],
                            title: "Confirmation",
		            		buttons:{
		            			"Ok": function(){

		                			window.location = link;
		            			},
		            			"Cancel": function(){
		            				 $(this).dialog("close");
		            			}
		            		}
		            	})

		            },
		            "Cancel": function() {
		                $(this).dialog("close");
		            }
		        }
		    });

		    	}
		    })


		});

	});
</script>
<?php
}

?>




 <?php
	function cn_adjust_edit_form($cn_no) {
		?>
<form method="POST" action="index.php">
	<input type="hidden" name="sql" value="cn_adjust_edit_form_submit"> <input
		type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]."_"); ?> ">
		
<?php
		require ("../admin/connection.php");
		
		$sql = "select a.*, b.cust_name from tbl_cn_credit_note_master a LEFT OUTER JOIN tbl_customer b ON a.cust_code=b.cust_code WHERE cn_status=5 and cn_no=$cn_no ";
		
		$rs = odbc_exec ( $conn_db, $sql );
		
		echo '<div class="box">
		<div class="box-header">
			Credit Note Adjustment Edit Form
		
		</div>
		<div class="box-content">

			<table class="table table-condensed" >
			
			<tbody>';
			$conv_factor=1;
		while ( odbc_fetch_row ( $rs ) ) {
			$cn_type = odbc_result ( $rs, "cn_type" );
			$cn_no = odbc_result ( $rs, "cn_no" );
			$total_discount = odbc_result ( $rs, "total_discount" );
			$conv_factor = odbc_result ( $rs, "conv_factor" );
			$adjust_amount = round(odbc_result ( $rs, "adjust_amount"),2);
			if($conv_factor==0)
				$conv_factor=1;

				$conv_total_discount=$conv_factor*$total_discount;

			echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
			echo '<tr>
					<th>CN No. </th>
					<td>: ' . $cn_no . '</td>
					<th>Customer</th>
					<td>: ' . odbc_result ( $rs, "cust_name" ) . '</td>
					<th>Season </th>
					<td>: ' . odbc_result ( $rs, "season" ) . '</td>
					<th>CN Type</th>
					<td>: ' . $cn_type . '</td>
					
				</tr>
				<tr>
				<td colspan=2></td>
				<th>Discount Amount </th>
					<td>: ' . round ($total_discount,2) .
					 '<input type="hidden" name="total_discount" id="total_discount" value="' . round ($total_discount,2) . '">
					 </td>
				<th>Convertion Factor </th>
					<td>:'.round($conv_factor,5).'</td>
				<th>Converted Discount Amount </th>
					<td>: ' . round ( $conv_total_discount, 2 ) . '<input type="hidden" name="conv_total_discount" id="conv_total_discount" value="' . round ( $conv_total_discount, 2 ) . '"</td>

				</tr>';
		}
		
		echo '</tbody>
		</table>
	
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

			<div class="row text-center">
				<div class="col-md-2">
					Claimed Invoice<input class="form-control"
						placeholder="Claimed Invoice" type="text" name="claimed_inv"
						id="claimed_inv">
				</div>
				<div class="col-md-2">
					Claimed IFS Invoice<input class="form-control" type="text"
						name="claimed_inv_ifs" id="claimed_inv_ifs">
				</div>
				<div class="col-md-2">
					Adjust Invoice<input class="form-control" type="text"
						name="adjust_inv" id="adjust_inv">
				</div>
				<div class="col-md-2">
					Adjust IFS Invoice<input class="form-control" type="text"
						name="adjust_inv_ifs" id="adjust_inv_ifs">
				</div>
				<div class="col-md-2">
					Adjust Invoice Value<input class="form-control" type="text"
						name="adjust_inv_val" id="adjust_inv_val"
						onkeypress="return isNumberKey(event)">
				</div>
				<div class="col-md-1">
					Adjusted<input class="form-control" type="text" name="adjust_amt"
						id="adjust_amt" onkeypress="return isNumberKey(event)">
				</div>
				<div class="col-md-1">
					<a href="#" class="btn btn-sm btn-primary " id="add_adjust_row"><i
						class="fa fa-plus"></i></a>
				</div>
			</div>
			<br>
			<button type="submit" class="btn btn-success btn-mini">
				<i class="fa fa-save"></i> Update
			</button>
		</div>



	</div>


</form>

<script>
	$(function(){

	   	
		$("body").on("blur","#adjust_inv", function(){
			var adjust_inv= $(this).val();
			$.ajax({
				url:"ajax_search.php",
				type:"POST",
				data:{apexinvno:adjust_inv,token:"ifsinvno" },
				success:function(data){
					if(data!=''){
					$("#adjust_inv_ifs").val(data);
					}
				}

			});
		});



		$("body").on("blur","#claimed_inv", function(){
			var claimed_inv= $(this).val();
			console.log(claimed_inv);
			$.ajax({
				url:"ajax_search.php",
				type:"POST",
				data:{apexinvno:claimed_inv,token:"ifsinvno" },
				
				success:function(data){
					if(data!=''){
					$("#claimed_inv_ifs").val(data);
					}
				}

			});
		});
		

		$("input").css({backgroundColor: "#C3CEDA", color: "#000"});
		
				$('body').on("click", ".deleteButton", function (e) {
					var target = e.target;
					$(target).closest('tr').remove();
					total_cal();

				});

				var trid=1;
				var total_discount=$("#total_discount").val();

				
		//$("body").on("click","#add_adjust_row",function(){
			$("#add_adjust_row").click(function(){

				var claimed_inv=$("#claimed_inv").val();
				var claimed_inv_ifs=$("#claimed_inv_ifs").val();
				var adjust_inv=$("#adjust_inv").val();
				var adjust_inv_ifs=$("#adjust_inv_ifs").val();
				var adjust_inv_val=$("#adjust_inv_val").val();
				var adjust_amt=$("#adjust_amt").val();
				var total_adjust_amt=$("#h_total_adjust_amt").val();
				

						var result="0";
						
						if(claimed_inv==''){
							alert("Sorry!!! Please enter a Claimed Invocie No.");
							$("#claimed_inv").focus();
							return;
						}
						

						if(claimed_inv_ifs==''){
							alert("Sorry!!! Please enter a Claimed IFS Invoice No.");
							$("#claimed_inv_ifs").focus();
							return;
						}
						

						if(adjust_inv==''){
							alert("Sorry!!! Please enter Invoice No. For Ajdustment");
							$("#adjust_inv").focus();
							return;
						}
						
						if(adjust_inv_ifs==''){
							alert("Sorry!!! Please enter IFS Invoice No. For Ajdustment");
							$("#adjust_inv_ifs").focus();
							return;
						}
						if(adjust_inv_val==''){
							alert("Sorry!!! Please enter Invoice Value");
							$("#adjust_inv_val").focus();
							return;
						}
						if(adjust_amt==''){
							alert("Sorry!!! Please enter Adjusted Amount");
							$("#adjust_amt").focus();
							return;
						}

						if(adjust_amt==''){
							alert("Sorry!!! Please enter Adjusted Amount");
							$("#adjust_amt").focus();
							return;
						}

						if(adjust_amt> parseFloat(total_discount)){
							console.log("Ajdust Amount :"+ adjust_amt +" AND total Discount"+total_discount);
							alert("Sorry!!! Adjusted Amount is greater then Discount Amount.");
							$("#adjust_amt").focus();
							return;
						}



						/*
						$(".inv_dup").each(function(){
							var chk_med=$(this).val();
							if(adjust_inv==chk_med){
								alert("Sorry!!! This Invocie already added into list...");
								result="1";
								return;
							}
						});
						if(result=="1"){
							return;
						}
						*/

						var new_row;
							new_row ='<tr class="active" id="'+trid+'"><td><input type="hidden" name="cn_claimed_inv[]" value="'+ claimed_inv +'"/>' + claimed_inv + '</td>';
							new_row+='<td><input type="hidden" name="cn_claimed_inv_ifs[]" value="'+ claimed_inv_ifs +'"/>' + claimed_inv_ifs + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_inv[]" class="inv_dup"  value="'+ adjust_inv +'"/>' + adjust_inv + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_inv_ifs[]" value="'+ adjust_inv_ifs +'"/>' + adjust_inv_ifs + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_inv_val[]" value="'+ adjust_inv_val +'"/>' + adjust_inv_val + '</td>';
							new_row+='<td><input type="hidden" name="cn_adjust_amt[]"  class="dynamic_row_amount" value="'+ adjust_amt +'"/>' + adjust_amt + '</td>';
							new_row+='<td><i class="deleteButton fa fa-close"><i/></td></tr>';
						
						$("#adjust_table").append(new_row);
						$("#claimed_inv").focus();

						total_cal();

						total_adjust_amt=$("#h_total_adjust_amt").val();


						if(total_adjust_amt> parseFloat(total_discount)){
							alert("Total Ajdusted Amount is Greater then Total Discount Amount.");
							$('#adjust_table tr:last').remove();
							$("#adjust_amt").focus();
							return;
						}


						var obj = $('.my-box');
						var t = obj.val();
						if(obj.length){
							// to put cursor at the end
							obj.focus().val(obj.val());
							// to scroll the textarea
							obj.scrollTop(obj.height());

						}
						trid++;
						 amount=0;

				$("#claimed_inv").val("");
				$("#claimed_inv_ifs").val("");
				$("#adjust_inv").val("");
				$("#adjust_inv_ifs").val("");
				$("#adjust_inv_val").val("");
				$("#adjust_amt").val("");


		});


	function roundToTwo(num) {    
		return +(Math.round(num + "e+2")  + "e-2");
	}
	
		function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : event.keyCode;
          if (charCode != 46 && charCode > 31 
        &&(charCode < 48 || charCode > 57))
             return false;
			else
          return true;
       }



       function total_cal(){
		var total_amount=0;

		$(".dynamic_row_amount").each(function(){
			 total_amount +=  parseFloat($(this).val());
		});
		total_amount=roundToTwo(total_amount);
		$("#total_adjust_amt").html(total_amount);
		$("#h_total_adjust_amt").val(total_amount);
		

	}
	
	   

	});
</script>



<?php
	} // End Adjust Edit Form
	?>


<?php
function cn_adjust_edit_form_submit() {
	require ('../admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	
	$cn_no = $_POST ['cn_no'];
	$cn_type = $_POST ['cn_type'];
	$total_discount = $_POST ['total_discount'];
	$total_adjust_amt = $_POST ['h_total_adjust_amt'];
	$entry_date = date ( "Y-m-d" );
	
	/* Master Table Update */
	$SQL = "UPDATE [tbl_cn_credit_note_master] SET [adjust_amount]=$total_adjust_amt, [cn_status]=5 WHERE cn_no=$cn_no";
	odbc_exec ( $conn_db, $SQL );
	
	/* inset into history */
	odbc_exec ( $conn_db, "INSERT INTO [tbl_cn_credit_note_adjustment_details_h] SELECT * FROM [tbl_cn_credit_note_adjustment_details] WHERE cn_no=$cn_no" );
	odbc_exec ( $conn_db, "DELETE FROM [tbl_cn_credit_note_adjustment_details] WHERE cn_no=$cn_no" );
	
	$cn_claimed_inv = $_POST ['cn_claimed_inv'];
	
	$value = '';
	
	foreach ( $cn_claimed_inv as $key => $val ) {
		
		$cn_claimed_inv_ifs = $_POST ["cn_claimed_inv_ifs"] [$key];
		$cn_adjust_inv = $_POST ["cn_adjust_inv"] [$key];
		$cn_adjust_inv_ifs = $_POST ["cn_adjust_inv_ifs"] [$key];
		$cn_adjust_inv_val = $_POST ["cn_adjust_inv_val"] [$key];
		$cn_adjust_amt = $_POST ["cn_adjust_amt"] [$key];
		
		$value .= "($cn_no,'$val','$cn_claimed_inv_ifs','$cn_adjust_inv','$cn_adjust_inv_ifs',$cn_adjust_inv_val,$cn_adjust_amt,'','$user_id','$entry_date') ,";
	}
	
	$value = trim ( $value, " ," );
	
	$SQL = "INSERT INTO [tbl_cn_credit_note_adjustment_details]
           ([cn_no]
           ,[cn_claimed_inv]
           ,[cn_claimed_inv_ifs]
           ,[cn_adjust_inv]
           ,[cn_adjust_inv_ifs]
           ,[cn_adjust_inv_val]
           ,[cn_adjust_amt]
           ,[status]
           ,[user_id]
           ,[entry_date])
		VALUES $value";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">	alert("Credit Note ' . $cn_no . ' adjust Successfully");	</script>';
	} else {
		odbc_rollback ( $conn_db );
	}
	odbc_close ( $conn_db );
} // cn_adjust_edit_form_submit End

?>


<?php
function cn_adjust_commercial_complete($cn_no) {
	require ("../admin/connection.php");
	
	/*
	 * Master Table Update
	 * @ 6 = complete mode
	 * @ 5 = commercial Edit mode
	 * @ 4 = review mode
	 * @ 3 = approved by admin
	 * @ 2 = released by ib
	 */
	
	$SQL = "UPDATE [tbl_cn_credit_note_master] SET [cn_status]=6 WHERE cn_no=$cn_no";
	odbc_exec ( $conn_db, $SQL );
	
	$SQL = "UPDATE [tbl_cn_credit_note_master] SET [cn_status]=6 WHERE cn_no=$cn_no";
	odbc_exec ( $conn_db, $SQL );
	
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	$SQL = "SELECT a.[sl]
      ,a.[cn_no]
      ,a.[cust_code]
      ,b.[cust_name]
      ,a.[payment]
      ,a.[ncd]
      ,a.[Commission1]
      ,a.[Commission2]
      ,a.[user_id]
      ,a.[entry_date]
      ,a.[season]
      ,a.[cn_type]
      ,a.[cn_status]
      ,a.[total_discount]
      ,a.[adjust_amount]
  	FROM [tbl_cn_credit_note_master] a
	LEFT OUTER JOIN tbl_customer b
	ON a.cust_code=b.cust_code
   	WHERE cn_no=$cn_no";
	
	$rs = odbc_exec ( $conn_db, $SQL );
	$email_body = '';
	$r_email = '';
	$r_name = '';
	
	$r_email = ReturnFieldValue ( "tbl_user", "[user_level]='IM Admin'", "user_email" );
	$r_name = ReturnFieldValue ( "tbl_user", "[user_level]='IM Admin'", "user_name" );
	
	$ib_user_id = ReturnFieldValue ( "tbl_cn_credit_note_master", "cn_no=$cn_no", "user_id" );
	$ib_email = ReturnFieldValue ( "tbl_user", "user_id='$ib_user_id'", "user_email" );
	$ib_name = ReturnFieldValue ( "tbl_user", "user_id='$ib_user_id'", "user_name" );
	
	$email_body .= 'Dear ' . $ib_name . ',<br />' . $username . ' has been been completed a credit note. Please see below for details.
			<br/>
			<br/>
			';
	$email_body .= '<table class="table table-bordered table-condensed">
			<tr>
				<th>Season</th>
				<th>Customer</th>
				<th>Credit Note Type</th>
				<th>Discount Amout</th>
				<th>Adjust Amout</th>
				
			</tr>
		';
	
	WHILE ( odbc_fetch_row ( $rs ) ) {
		
		$email_body .= '<tr>
									<td>' . odbc_result ( $rs, "season" ) . '</td>
									<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
									<td>' . odbc_result ( $rs, "cn_type" ) . '</td>
									<td>' . round ( odbc_result ( $rs, "total_discount" ), 2 ) . '</td>
									<td>' . round ( odbc_result ( $rs, "adjust_amount" ), 2 ) . '</td>
								 </tr>';
	}
	
	$email_body .= '</table>';
	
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
	
	$email_body .= '<table class="table table-bordered">
				<thead >
					<tr >
						<th>Claimed Against Invoice</th>
						<th>IFS Invoice</th>
						<th>Adjusted Against Invoice</th>
						<th>IFS Invoice</th>
						<th>Adjusted against invoice value</th>
						<th>Adjusted Amount</th>
							
					</tr>
					</thead>
					<tbody style="border: 1px solid #3F3E3E;">';
	
	while ( odbc_fetch_row ( $RS ) ) {
		
		$cn_claimed_inv = odbc_result ( $RS, "cn_claimed_inv" );
		$cn_claimed_inv_ifs = odbc_result ( $RS, "cn_claimed_inv_ifs" );
		$cn_adjust_inv = odbc_result ( $RS, "cn_adjust_inv" );
		$cn_adjust_inv_ifs = odbc_result ( $RS, "cn_adjust_inv_ifs" );
		$cn_adjust_inv_val = odbc_result ( $RS, "cn_adjust_inv_val" );
		$cn_adjust_amt = odbc_result ( $RS, "cn_adjust_amt" );
		
		$new_row = '';
		$new_row .= '<tr class="active" id="' . $trid . '"><td>' . $cn_claimed_inv . '</td>';
		$new_row .= '<td>' . $cn_claimed_inv_ifs . '</td>';
		$new_row .= '<td>' . $cn_adjust_inv . '</td>';
		$new_row .= '<td>' . $cn_adjust_inv_ifs . '</td>';
		$new_row .= '<td>' . $cn_adjust_inv_val . '</td>';
		$new_row .= '<td>' . $cn_adjust_amt . '</td>';
		$new_row .= '</tr>';
		
		$email_body .= $new_row;
		
		$trid ++;
	}
	$email_body .= '</tbody>
				</table>';
	
	$email_body .= ' <br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i>';
	
	$email_body;
	
	$to = $r_email . " ," . $ib_email;
	$cc = $user_email;
	$subject = "Credit Note no. " . $cn_no . " Complete notiticaton.";
	$email_message = $email_body;
	
	// e_mail($to,$cc,$subject,$email_message);
	
	$e_code = uniqid ();
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	$SQL = "INSERT INTO [tbl_email]
	           ([e_from]
	           ,[e_sub]
	           ,[e_body]
	           ,[e_code]
	           ,[entry_date])
	     VALUES
	           ('$cc'
	           ,'$subject'
	           ,'$email_message'
	           ,'$e_code'
			   ,'$d_time')";
	
	odbc_exec ( $conn_db, $SQL );
	
	$eml = $r_email . "','" . $ib_email . "','" . $user_email;
	$sql = "SELECT[sl]
	      ,[user_id]
	      ,[user_name]
	      ,[user_pass]
	      ,[user_email]
	      ,[user_level]
	      ,[user_area]
	  FROM [tbl_user]
	  WHERE user_email in('$eml')
	  ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	$value = "(
	      '$e_code'
	      ,'$to'
	      ,'$user_id'
	      ,1
	      ,'$d_time'),";
	
	while ( odbc_fetch_row ( $rs ) ) {
		$e_user_id = odbc_result ( $rs, 'user_id' );
		$e_user_email = odbc_result ( $rs, 'user_email' );
		
		$value .= " (
	      '$e_code'
	      ,'$e_user_email'
	      ,'$e_user_id'
	      ,1
	      ,'$d_time'),";
	}
	$value = rtrim ( $value, "," );
	
	$Query = "INSERT INTO [tbl_email_status]
	           ([e_code]
	           ,[e_receiver]
	           ,[e_receiver_id]
	           ,[e_status]
	           ,[e_update])
	     VALUES
	           $value
	";
	
	odbc_exec ( $conn_db, $Query );
}

?>


<?php
function cn_complete_list() {
	include ('../admin/connection.php');
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	
	$sql = "select a.*, b.cust_name from tbl_cn_credit_note_master a LEFT OUTER JOIN tbl_customer b ON a.cust_code=b.cust_code
 WHERE cn_status=6  ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '<div class="box">
		<div class="box-header">
			<h2>Credit Note List For Adjustment</h2>

			<div class="box-icon">
						<a class="btn-close"><i class="fa fa-times"></i></a>
					</div><!--box-icon-->
		</div>
		<div class="box-content table-responsive">
		<table class="table table-condensed" id="">
			<thead>
				<tr>
					<th>CN No.</th>
					<th>Customer </th>
					<th>Season </th>
					<th>CN Type</th>
					<th>Discount Amount</th>
					<th>Adjust Amount</th>
					<th>Details</th>
				</tr>
			</thead>
			<tbody>';
	
	while ( odbc_fetch_row ( $rs ) ) {
		$cn_type = odbc_result ( $rs, "cn_type" );
		$cn_no = odbc_result ( $rs, "cn_no" );
		$total_discount = round ( odbc_result ( $rs, "total_discount" ), 2 );
		$conv_total_discount = round ( odbc_result ( $rs, "conv_total_discount" ), 2 );
		$adjust_amount = round ( odbc_result ( $rs, "adjust_amount" ), 2 );
		
		echo '<input type="hidden" name="cn_no" id="cn_no_' . $cn_no . '" value="' . $cn_no . '"><input type="hidden" name="cn_type" id="cn_type_' . $cn_no . '"  value="' . $cn_type . '">';
		echo '<tr ';
		if ($total_discount == $adjust_amount)
			echo ' class="success"';
		echo '>
					<td>' . $cn_no . '</td>
					<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
					<td>' . odbc_result ( $rs, "season" ) . '</td>
					<td>' . $cn_type . '</td>
					<td>' . $total_discount . '</td>
					<td>' . $adjust_amount . '</td>
					<td> ';
		if (($total_discount == $adjust_amount)|| ($conv_total_discount == $adjust_amount) ){
			echo '<button class="btn btn-success btn-sm cn_adjust_details" id="' . $cn_no . '" value="#"><i class=" fa fa-arrow-right" ></i></button></td>';
		}
		
		echo '</tr>';
	}
	
	echo '
			</tbody>
		</table>
		</div>
	</div>
';
	
	?>

<script type="text/javascript">
	
	$(function() {
				
		$("#cn_list_for_release").dataTable();

		$(".cn_adjust_details").on("click", function(e) {
		    var link = $(this).val();

		    e.preventDefault();
		    var sl=$(this).attr("id");
		    var cn_type=$("#cn_type_"+sl).val();

		    $.ajax({
		    	url:"credit_note_adjust_details.php",
		    	type:"GET",
		    	data:{sl:sl, cn_type:cn_type},
		    	success:function(result){

		    		$("<div>"+result+"</div>").dialog({
				    	title:"Credit Note Details",
				    	height:"auto",
				    	width:"100%",
				        buttons: {
		            "Cancel": function() {
		                $(this).dialog("close");
		            }
		        }
		    });

		    	}
		    })


		});

	});
</script>
<?php
}

?>




<script>
$(function(){
 jQuery('input').keypress(function(event){
	        var enterOkClass =  jQuery(this).attr('class');
	        if (event.which == 13 && enterOkClass != 'enterSubmit') {
	            event.preventDefault();
	            return false;   
	        }
	    });
});
</script>

