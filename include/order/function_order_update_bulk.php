

<?php
/*
 * Create Date: 20 July, 2017
 * By: Abid Hasan
 * Description:Normally data update process in oms in single shop order wise.
 * New it will be handled bulk wise.
 * Data update, material information update.
 */
class order_bulk {
	protected $conn_db;
	function __construct() {
		require 'admin/connection.php';
		$this->conn_db = $conn_db;
	}
	function search_for_bulk_update() {
		?>
<style>
.table-borderless>tbody>tr>td, .table-borderless>tbody>tr>th,
	.table-borderless>tfoot>tr>td, .table-borderless>tfoot>tr>th,
	.table-borderless>thead>tr>td, .table-borderless>thead>tr>th {
	border: none;
}
</style>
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
			<h4>Search for Update</h4>
		</div>
		<div class="container-fluid">

			<div class="modal fade bs-example-modal-sm" tabindex="-1"
				role="dialog" id="order_search_window" style="display: none;">
				<div class="modal-dialog" role="dialog">

					<div class="modal-content"">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal"
								aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title">Search For Bulk Order Update</h4>
						</div>
						<div class="modal-body row">
							<form method="post" action="home_ib.php">
								<input type="hidden" name="sql"
									value="search_for_bulk_update_submit">

								<div class="col-md-6">
									<table width="100%">
										<tr>
											<th>SEASON</th>
											<td><select name="season" class="choose_select">
													<option>AW</option>
													<option>SS</option>
											</select> <select name="season_year" class="choose_select">
												<?php
		for($y = date ( "y" ) + 1; $y >= 14; $y --) {
			echo '<option>' . $y . '</option>';
		}
		?>
											</select></td>
										</tr>

										<tr>
											<th><input type="checkbox" name="chk_cust_code" checked>CUSTOMER</th>
											<td><select name="cust_code" class="choose_select"
												style="width: 245px;">
												<?php
													$r = odbc_exec ( $this->conn_db, "SELECT * FROM tbl_customer" );
													while ( odbc_fetch_row ( $r ) ) {
														echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
													}
													?>
											</select></td>
										</tr>

										<tr>
											<th><input type="checkbox" name="cd_date_check"> CD DATE</th>
											<td><input type="text" name="date_from" class="datepicker"
												style="width: 120px;" /> <input type="text" name="date_to"
												class="datepicker" style="width: 120px;" /></td>
										</tr>
										<tr>
											<th><input type="checkbox" name="cust_po_no_check"> PO NO</th>
											<td><input type="text" name="cust_po_no" class="form-control"
												style="width: 245px;" /></td>
										</tr>
										<tr>
											<th><input type="checkbox" name="chk_order_id"> Order ID</th>
											<td><input type="text" name="order_id"
												placeholder="1001,1002,1003" class="form-control"
												style="width: 245px;" /></td>
										</tr>




									</table>
								</div>
								<div class="col-md-6">
									<table width="100%">
										<tr>
											<th colspan=2>Choose Field (Not more than 4 at a time)</th>
										</tr>
										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_cust_po_no" value="cust_po_no"> Cust PO No</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_cust_item_no" value="cust_item_no"> Cust Item No</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_order_receive_date" value="order_receive_date"> Order
												Receive Date</td>
										</tr>
										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_cd_date" value="cd_date"> CD Date</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_po_attahcment" value="cust_po_attahcment"> PO
												Attachment</td>
											<td><input type="checkbox" class="chk_field" name="chk_price"
												value="price"> Price</td>
										</tr>

										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_packing_ass" value="chk_packing_ass"> Packing
												Attachment</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_po_ref_no" value="po_ref_no"> PO Ref No</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_shoe_box_size" value="chk_shoe_box_size"> Shoe Box
												Size</td>
										</tr>
										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_pictogram_info" value="pictogram"> Pictogram</td>
										
											<td><input type="checkbox" class="chk_field"
												name="chk_ts_remarks" value="ts_remarks"> TS Remarks</td>

											<td><input type="checkbox" class="chk_field"
												name="chk_remarks" value="remarks"> Revision Remarks</td>
										</tr>
										<!-- new Add -->
										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_SOCKS_LABEL" value="SOCKS_LABEL"> Socks Label</td>

											<td><input type="checkbox" class="chk_field"
												name="chk_SHOE_BOX" value="SHOE_BOX"> Shoe Box</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_HANG_TAG" value="HANG_TAG"> Hang Tag</td>
										</tr>
										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_HANG_TAG_2" value="HANG_TAG_2"> Hang Tag 2</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_HANG_TAG_3" value="HANG_TAG_3"> Hang Tag 3</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_LEAFLET" value="LEAFLET"> Leaflet</td>
										</tr>

										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_ANTIFURTO" value="ANTIFURTO"> Antifurto</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_wrapping_paper" value="wrapping_paper"> Wrapping Paper</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_minimum_price" value="minimum_price"> Minimum Price</td>
										</tr>
										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_Priority" value="Priority"> Priority</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_confirm_status" value="confirm_status"> Confirmation Status</td>
											<td><input type="checkbox" class="chk_field"
												name="chk_cust_po_date" value="confirm_status"> Cust PO Date</td>
												
												
											
										</tr>

										<tr>
											<td><input type="checkbox" class="chk_field"
												name="chk_destination" value="destination"> Destination</td>
										</tr>

									</table>
								</div>
						
						</div>
						<div class="modal-footer">

							<button type="submit" class="btn">Submit</button>
						</div>
					</div>
					<!-- /.modal-content -->


				</div>
				<!-- /.modal-dialog -->
			</div>
			<!-- /.modal -->
			</form>



		</div>
	</div>
</div>
<script>
	$(function(){
		$("#order_search_window").modal("show");

		$(".chk_field").on("click",function(){
			var count=0;
			$(".chk_field").each(function(){
				var c = this.checked;
					if(c==true){
						count++;
						}
				});
			if(count>4){
				alert("Sorry, You can't select more than 4 field at a time.");
				
				$(this).attr("checked",false);
				}

			})

		
		});
</script>
<?php
	}
	function search_for_bulk_update_submit() {
		
		$ord_season = $_POST ["season"];
		$ord_season_year = $_POST ["season_year"];
		$cust_code = $_POST ["cust_code"];
		$cust_name = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code'", "cust_name" );
		$date_from = $_POST ["date_from"];
		$date_to = $_POST ["date_to"];
		$cust_po_no = $_POST ["cust_po_no"];
		$orders = rtrim ( $_POST ["order_id"], "," );
		
		$condition = "";
		
		if (isset ( $_POST ["cust_po_no_check"] )) {
			$condition .= " AND cust_po_no='$cust_po_no' ";
		}
		
		if (isset ( $_POST ["cd_date_check"] )) {
			$condition .= " AND cd_date between '$date_from' AND '$date_to'";
		}
		
		if (isset ( $_POST ["chk_cust_code"] )) {
			$condition .= " AND cust_code='$cust_code'";
		}
		
		if (isset ( $_POST ["chk_order_id"] )) {
			$condition .= " AND order_id in($orders) ";
		}
		
		?>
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
			<form action="home_ib.php" method="post"
				enctype="multipart/form-data">
				<input type="hidden" id="sql" name="sql"
					value="order_bulk_update_submit"> <input type="hidden"
					name="user_from_id"
					value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

				<div class="widget">
					<div class="widget-title">
				<?php
		echo "<h4><a href='home_ib.php?m=search_for_bulk_update' class='btn' id='search_again'><i class='fa fa-search'></i></a>";
		if(isset($_POST["chk_cust_code"])){
			echo "&#9; <i class='fa fa-user'> CUSTOMER :</i>" . $cust_name;
		}
		
 
		echo " &#9; <i class='fa fa-clock-o'> SEASON :</i>" . $ord_season . $ord_season_year;
		if (isset ( $_POST ["cd_date_check"] ))
			echo " <i class='fa fa-calendar'>  CD DATE BETWEEN :</i>" . $date_from . " AND " . $date_to;
		
		echo "<button class='btn pull-right' type='submit'>Update</button></h4>";
		?>
				</div>
					<div class="padded">
	
		<?php
		
		// spec_status not in(2,6) AND
		$query = "SELECT * FROM view_im_order_with_sample " . " WHERE  ord_season='$ord_season' AND ord_season_year='$ord_season_year'" . $condition;
		
		$r = odbc_exec ( $this->conn_db, $query );
		echo '<table class="table table-bordered table-condensed">
				<thead>
					<th><input type="checkbox" id="select_all"></th>
					<th>Order ID</th>
					<th>Shop Order No</th>';
		if (isset ( $_POST ["chk_cust_po_no"] ))
			echo '<th>PO No</th>';
		
		if (isset ( $_POST ["chk_cust_item_no"] ))
			echo '<th>Cust Item No</th>';
		
		if (isset ( $_POST ["chk_cd_date"] ))
			echo '<th>CD Date</th>';
		
		if (isset ( $_POST ["chk_order_receive_date"] ))
			echo '<th>Order Receive Date</th>';
		
		if (isset ( $_POST ["chk_price"] ))
			echo '<th>Price</th>';
		
		if (isset ( $_POST ["chk_po_ref_no"] ))
			echo '<th>PO Ref No</th>';
		
		if (isset ( $_POST ["chk_shoe_box_size"] ))
			echo '<th>Shoe Box Size</th>';
		
		if (isset ( $_POST ["chk_pictogram_info"] ))
			echo '<th>Pictogram</th>';
		
		if (isset ( $_POST ["chk_ts_remarks"] ))
			echo '<th>TS Remarks</th>';
		
		if (isset ( $_POST ["chk_po_attahcment"] ))
			echo '<th>Attachted PO</th>';
		
		if (isset ( $_POST ["chk_packing_ass"] ))
			echo '<th>Attachted Packing</th>';

		// Add New
		if (isset ( $_POST ["chk_remarks"] ))
			echo '<th>Revision Remarks</th>';

		if (isset ( $_POST ["chk_SOCKS_LABEL"] ))
			echo '<th>Socks Label</th>';

		if (isset ( $_POST ["chk_SHOE_BOX"] ))
			echo '<th>Shoe Box</th>';

		if (isset ( $_POST ["chk_HANG_TAG"] ))
			echo '<th>Hang Tag</th>';

		if (isset ( $_POST ["chk_HANG_TAG_2"] ))
			echo '<th>Hang Tag 2</th>';

		if (isset ( $_POST ["chk_HANG_TAG_3"] ))
			echo '<th>Hang Tag 3</th>';

		if (isset ( $_POST ["chk_LEAFLET"] ))
			echo '<th>Leaflet</th>';

		if (isset ( $_POST ["chk_ANTIFURTO"] ))
			echo '<th>Antifurto</th>';

		if (isset ( $_POST ["chk_wrapping_paper"] ))
			echo '<th>Wrapping Paper</th>';

		if (isset ( $_POST ["chk_minimum_price"] ))
			echo '<th>Minimum Price</th>';

		if (isset ( $_POST ["chk_Priority"] ))
			echo '<th>Priority</th>';

		if (isset ( $_POST ["chk_confirm_status"] ))
			echo '<th>Confirmation Status</th>';


		if (isset ( $_POST ["chk_cust_po_date"] ))
			echo '<th>Cust PO Date</th>';

		if (isset ( $_POST ["chk_destination"] ))
			echo '<th>Destination</th>';
		
		
		echo '	</thead>
				<tbody>
			';
		while ( odbc_fetch_row ( $r ) ) {
			$order_id = odbc_result ( $r, "order_id" );
			$shop_order_no = odbc_result ( $r, "shop_order_no" );
			$cust_po_no = odbc_result ( $r, "cust_po_no" );
			$ts_remarks = odbc_result ( $r, "ts_remarks" );
			$cust_item_no = odbc_result ( $r, "cust_item_no" );
			$po_path = ReturnFieldValue ( "tbl_ref_file_path", "order_id=$order_id AND field_name='PO' and status=1", "file_path" );
			$po_name = ReturnFieldValue ( "tbl_ref_file_path", "order_id=$order_id AND field_name='PO' and status=1", "file_name" );
			$cd_date = date ( "Y-m-d", strtotime ( odbc_result ( $r, "cd_date" ) ) );
			$order_receive_date = date ( "Y-m-d", strtotime ( odbc_result ( $r, "order_receive_date" ) ) );
			$price = odbc_result ( $r, "price" );
			$po_ref_no = odbc_result ( $r, "po_ref_no" );
			$shoe_box_size = odbc_result ( $r, "shoe_box_size" );
			$pictogram_info = odbc_result ( $r, "pictogram_info" );

			$SOCKS_LABEL = odbc_result($r, "SOCKS_LABEL");
			$SHOE_BOX = odbc_result($r, "SHOE_BOX");
			$HANG_TAG = odbc_result($r, "HANG_TAG");
			$HANG_TAG_2 = odbc_result($r, "HANG_TAG_2");
			$HANG_TAG_3 = odbc_result($r, "HANG_TAG_3");
			$LEAFLET = odbc_result($r, "LEAFLET");
			$ANTIFURTO = odbc_result($r, "ANTIFURTO");
			$wrapping_paper = odbc_result($r, "wrapping_paper");
			$minimum_price = odbc_result($r, "minimum_price");
			$Priority = odbc_result($r, "Priority");
			$confirm_status = odbc_result($r, "confirm_status");
			$remarks = odbc_result($r, "remarks");
			$cust_po_date = date("Y-m-d", strtotime(odbc_result($r, "cust_po_date")));
			$destination = odbc_result($r,"destination");
			
			echo '<tr>';
			echo '<td><input type="checkbox" name="order_id[]" class="i_chk" value="' . $order_id . '"></td>';
			echo '<td><span class="r_o_d btn btn-link" id="' . $order_id . '"><i class="fa fa-eye"> ' . $order_id . '</i></span></td>';
			echo '<td>' . $shop_order_no . '</td>';
			
			if (isset ( $_POST ["chk_cust_po_no"] ))
				echo '<td><input type="text" name="cust_po_no' . $order_id . '" class="form-control" value="' . $cust_po_no . '"></td>';
			
			if (isset ( $_POST ["chk_cust_item_no"] ))
				echo '<td><input type="text" name="cust_item_no' . $order_id . '" class="form-control" value="' . $cust_item_no . '"></td>';
			
			if (isset ( $_POST ["chk_cd_date"] ))
				echo '<td><input type="text" name="cd_date' . $order_id . '" class="datepicker input-small" value="' . $cd_date . '"></td>';
			
			if (isset ( $_POST ["chk_order_receive_date"] ))
				echo '<td><input type="text" name="order_receive_date' . $order_id . '" class="datepicker input-small" value="' . $order_receive_date . '"></td>';
			
			if (isset ( $_POST ["chk_price"] ))
				echo '<td><input type="text" name="price' . $order_id . '" class="form-control input-mini" value="' . round ( $price, 2 ) . '"></td>';
			
			if (isset ( $_POST ["chk_po_ref_no"] ))
				echo '<td><input type="text" name="po_ref_no' . $order_id . '" class="form-control" value="' . $po_ref_no . '"></td>';
			
			if (isset ( $_POST ["chk_shoe_box_size"] ))
				echo '<td><input type="text" name="shoe_box_size' . $order_id . '" class="form-control" value="' . $shoe_box_size . '"></td>';
			
			if (isset ( $_POST ["chk_pictogram_info"] ))
				echo '<td><input type="text" name="pictogram_info' . $order_id . '" class="form-control" value="' . $pictogram_info . '"></td>';
			
			if (isset ( $_POST ["chk_ts_remarks"] ))
				echo '<td><textarea name="ts_remarks' . $order_id . '" class="form-control" >' . $ts_remarks . '</textarea></td>';
			
			if (isset ( $_POST ["chk_po_attahcment"] ))
				echo '<td><input type="file"  name="Upload_File_OP' . $order_id . '" class="bulk_po form-control jfilestyle"  data-buttonBefore="true" data-buttonText="' . "<span class='fa fa-folder-open'></span>" . '" />	
				</td>';
			
			if (isset ( $_POST ["chk_packing_ass"] ))
				echo '<td><input type="file"  name="Upload_File_Packing' . $order_id . '" class="bulk_po form-control jfilestyle"  data-buttonBefore="true" data-buttonText="' . "<span class='fa fa-folder-open'></span>" . '" />
				</td>';

/* New ADD */


			if (isset ( $_POST ["chk_remarks"] ))
				echo '<td><input type="text" name="remarks' . $order_id . '" class="form-control" value="' . $remarks . '"></td>';
			

			if (isset ( $_POST ["chk_SOCKS_LABEL"] ))
				echo '<td><input type="text" name="SOCKS_LABEL' . $order_id . '" class="form-control" value="' . $SOCKS_LABEL . '"></td>';
			

			if (isset ( $_POST ["chk_SHOE_BOX"] ))
				echo '<td><input type="text" name="SHOE_BOX' . $order_id . '" class="form-control" value="' . $SHOE_BOX . '"></td>';
			


			if (isset ( $_POST ["chk_HANG_TAG"] ))
				echo '<td><input type="text" name="HANG_TAG' . $order_id . '" class="form-control" value="' . $HANG_TAG . '"></td>';
			


			if (isset ( $_POST ["chk_HANG_TAG_2"] ))
				echo '<td><input type="text" name="HANG_TAG_2' . $order_id . '" class="form-control" value="' . $HANG_TAG_2 . '"></td>';
			


			if (isset ( $_POST ["chk_HANG_TAG_3"] ))
				echo '<td><input type="text" name="HANG_TAG_3' . $order_id . '" class="form-control" value="' . $HANG_TAG_3 . '"></td>';
			


			if (isset ( $_POST ["chk_LEAFLET"] ))
				echo '<td><input type="text" name="LEAFLET' . $order_id . '" class="form-control" value="' . $LEAFLET . '"></td>';
			


			if (isset ( $_POST ["chk_ANTIFURTO"] ))
				echo '<td><input type="text" name="ANTIFURTO' . $order_id . '" class="form-control" value="' . $ANTIFURTO . '"></td>';
			


			if (isset ( $_POST ["chk_wrapping_paper"] ))
				echo '<td><input type="text" name="wrapping_paper' . $order_id . '" class="form-control" value="' . $wrapping_paper . '"></td>';
			



			if (isset ( $_POST ["chk_minimum_price"] ))
				echo '<td><input type="text" name="minimum_price' . $order_id . '" class="form-control" value="' . $minimum_price . '"></td>';
			



			if (isset ( $_POST ["chk_Priority"] ))
				echo '<td><select name="Priority' . $order_id . '" id="priority" >
                                                <option value="' . $Priority . '"> ' . $Priority . ' </option>
                                                <option value="NORMAL"> NORMAL </option>
                                                <option value="PUBLICITY"> PUBLICITY </option>
                                            </select></td>';
			



			if (isset ( $_POST ["chk_confirm_status"] ))
				echo '<td><select name="confirm_status' . $order_id . '" id="confirm_status"  >
                                                <option value="' . $confirm_status . '"> ' . $confirm_status . ' </option>
                                                <option value="PROTOCOL"> PROTOCOL </option>
                                                <option value="CONFIRMED"> CONFIRMED </option>
                                            </select></td>';
			


			if (isset ( $_POST ["chk_cust_po_date"] ))
				echo '<td><input type="text" name="cust_po_date' . $order_id . '" class="form-control datepicker" value="' . $cust_po_date . '"></td>';


				if (isset ( $_POST ["chk_destination"] ))
				echo '<td><input type="text" name="destination' . $order_id . '" class="form-control" value="' . $destination . '"></td>';


			echo '</tr>';
		}
		
		echo '</tbody>
			</table>
		
			';
		?>
		</div>
				</div>
			</form>
		</div>
	</div>

	<script type="text/javascript">

$(function(){

// Show order Details



                                                        $("body").on("click", ".r_o_d", function () {
                                                            var q = $(this).attr("id");
                                                            console.log(q);
                                                            var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
                                                            console.log(user_id);
                                                            $.ajax({
                                                                url: "include/order/im_order.php",
                                                                type: "get",
                                                                data: {order_id: q, user_id: user_id},
                                                                success: function (data) {
                                                                    if (q) {

                                                                        var header = '<div class="panel panel-primary">';
                                                                        header += '<div class="panel-heading"><div class="pull-right"><a class="btn btn-default" data-dismiss="modal"><span class="fa fa-times"></span></a></div>';
                                                                        header += '<div><h4 class="modal-title">DETAILS OF ORDER ID : ' + q + ' </h4></div>';
                                                                        header += '</div>';
                                                                        header += '<div class="panel-body">';

                                                                        var footer = '</div></div>';
                                                                        $("#email_modal_body").html(header + data + footer);
                                                                        $('#email_Modal').modal('show');
                                                                    } else {
                                                                        $("#email_modal_body").html("");
                                                                    }
                                                                }
                                                            });
                                                        });

	

// On One check box change reflact to all checkbox.
$('#select_all').click(function() {
    var c = this.checked;
    $(this).closest('table').find(':checkbox').prop('checked',c);
    tr_color();
});



// Individual checkbox change
$(".i_chk").on("change",function(){
	tr_color()
	})

//Check Earch checkbox and change row color
function tr_color(){
	$(".i_chk").each(function(){
		 var d = this.checked;
		 
		 if (d==true){
			 $(this).closest('tr').addClass("alert alert-success");
			 }else{
				 $(this).closest('tr').removeClass("alert alert-success");
				 }
		})
}

})

</script>


<?php
	}
	function order_bulk_update_submit() {
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		$Return = odbc_autocommit ( $this->conn_db, FALSE );
		
		if (isset ( $_POST ['order_id'] )) {
			foreach ( $_POST ['order_id'] as $k => $order_id ) {
				$set = "";
				if (isset ( $_POST ['cust_po_no' . $order_id] )) {
					$cust_po_no = $_POST ['cust_po_no' . $order_id];
					$set .= " cust_po_no='$cust_po_no',";
				}
				
				if (isset ( $_POST ['cd_date' . $order_id] )) {
					$cd_date = $_POST ['cd_date' . $order_id];
					$set .= " cd_date='$cd_date',";
				}
				
				if (isset ( $_POST ['order_receive_date' . $order_id] )) {
					$order_receive_date = $_POST ['order_receive_date' . $order_id];
					$set .= " order_receive_date='$order_receive_date',";
				}
				
				if (isset ( $_POST ['cust_item_no' . $order_id] )) {
					$cust_item_no = $_POST ['cust_item_no' . $order_id];
					$set .= " cust_item_no='$cust_item_no',";
				}
				
				if (isset ( $_POST ['price' . $order_id] )) {
					$price = $_POST ['price' . $order_id];
					$set .= " price='$price',";
				}
				
				if (isset ( $_POST ['ts_remarks' . $order_id] )) {
					$ts_remarks = $_POST ['ts_remarks' . $order_id];
					$set .= " ts_remarks='$ts_remarks',";
				}
				
				if (isset ( $_POST ['po_ref_no' . $order_id] )) {
					$po_ref_no = $_POST ['po_ref_no' . $order_id];
					$set .= " po_ref_no='$po_ref_no',";
				}
				
				if (isset ( $_POST ['shoe_box_size' . $order_id] )) {
					$shoe_box_size = $_POST ['shoe_box_size' . $order_id];
					$set .= " shoe_box_size='$shoe_box_size',";
				}
				
				if (isset ( $_POST ['pictogram_info' . $order_id] )) {
					$pictogram_info = $_POST ['pictogram_info' . $order_id];
					$set .= " pictogram_info='$pictogram_info',";
				}
				// new add


				if (isset ( $_POST ['SOCKS_LABEL' . $order_id] )) {
					$SOCKS_LABEL = $_POST ['SOCKS_LABEL' . $order_id];
					$set .= " SOCKS_LABEL='$SOCKS_LABEL',";
				}

				
				if (isset ( $_POST ['SHOE_BOX' . $order_id] )) {
					$SHOE_BOX = $_POST ['SHOE_BOX' . $order_id];
					$set .= " SHOE_BOX='$SHOE_BOX',";
				}

				
				if (isset ( $_POST ['HANG_TAG' . $order_id] )) {
					$HANG_TAG = $_POST ['HANG_TAG' . $order_id];
					$set .= " HANG_TAG='$HANG_TAG',";
				}

				
				if (isset ( $_POST ['HANG_TAG_2' . $order_id] )) {
					$HANG_TAG_2 = $_POST ['HANG_TAG_2' . $order_id];
					$set .= " HANG_TAG_2='$HANG_TAG_2',";
				}

				
				if (isset ( $_POST ['HANG_TAG_3' . $order_id] )) {
					$HANG_TAG_3 = $_POST ['HANG_TAG_3' . $order_id];
					$set .= " HANG_TAG_3='$HANG_TAG_3',";
				}

				
				if (isset ( $_POST ['LEAFLET' . $order_id] )) {
					$LEAFLET = $_POST ['LEAFLET' . $order_id];
					$set .= " LEAFLET='$LEAFLET',";
				}

				
				if (isset ( $_POST ['ANTIFURTO' . $order_id] )) {
					$ANTIFURTO = $_POST ['ANTIFURTO' . $order_id];
					$set .= " ANTIFURTO='$ANTIFURTO',";
				}

				
				if (isset ( $_POST ['wrapping_paper' . $order_id] )) {
					$wrapping_paper = $_POST ['wrapping_paper' . $order_id];
					$set .= " wrapping_paper='$wrapping_paper',";
				}

				
				if (isset ( $_POST ['minimum_price' . $order_id] )) {
					$minimum_price = $_POST ['minimum_price' . $order_id];
					$set .= " minimum_price='$minimum_price',";
				}

				
				
				if (isset ( $_POST ['Priority' . $order_id] )) {
					$Priority = $_POST ['Priority' . $order_id];
					$set .= " Priority='$Priority',";
				}

				
				if (isset ( $_POST ['confirm_status' . $order_id] )) {
					$confirm_status = $_POST ['confirm_status' . $order_id];
					$set .= " confirm_status='$confirm_status',";
				}

				
				if (isset ( $_POST ['remarks' . $order_id] )) {
					$remarks = $_POST ['remarks' . $order_id];
					$set .= " remarks='$remarks',";
				}

				

				if (isset ( $_POST ['cust_po_date' . $order_id] )) {
					$cust_po_date = $_POST ['cust_po_date' . $order_id];
					$set .= " cust_po_date='$cust_po_date',";
				}

				if (isset ( $_POST ['destination' . $order_id] )) {
					$destination = $_POST ['destination' . $order_id];
					$set .= " destination='$destination',";
				}

				
				$set_val = rtrim ( $set, "," );
				
				order_history ( $order_id ); // Take a backup in history
				
				
				
				// Update Data in order table
				if($set_val!=""){
				$sql = "UPDATE tbl_order SET  $set_val WHERE order_id=$order_id ";
				odbc_exec ( $this->conn_db, $sql );
				}
				
				if (isset ( $_FILES ['Upload_File_OP' . $order_id] )) {
					
					$name = $_FILES ['Upload_File_OP' . $order_id] ['name'];
					
					if (strlen ( $name ) > 0) {
						list ( $txt, $ext ) = explode ( ".", $name );
						
						$ext = explode ( '.', basename ( $_FILES ['Upload_File_OP' . $order_id] ['name'] ) );
						$target_path = "uploads/";
						$file_name_new = $order_id . uniqid ( '_PO_' ) . "." . $ext [count ( $ext ) - 1];
						 $target_path = $target_path . $file_name_new;
						
						if (move_uploaded_file ( $_FILES ['Upload_File_OP' . $order_id] ['tmp_name'], $target_path )) {
							// Inactive Previous PO
							odbc_exec ( $this->conn_db, "UPDATE tbl_ref_file_path SET status=0 WHERE order_id=$order_id AND field_name='PO' " );
							
							$query = "INSERT [tbl_ref_file_path]
										([order_id],[field_name],[file_name],[file_path])
									VALUES
										($order_id,'PO','$file_name_new','$target_path')";
							
							odbc_exec ( $this->conn_db, $query );
						}
					}
				}
				
				if (isset ( $_FILES ['Upload_File_Packing' . $order_id] )) {
					
					$dir_dest = "Packing_assortment";
					$handle = new Upload ( $_FILES ['Upload_File_Packing' . $order_id] );
					$assort_name = $order_id . "_assort_" . uniqid ();
					if ($handle->uploaded) {
						
						$handle->image_resize = true;
						$handle->image_ratio_y = true;
						$handle->image_x = 1350;
						$handle->file_new_name_body = $assort_name;
						$EXT = $handle->file_src_name_ext;
						
						$handle->Process ( $dir_dest );
						
						// we check if everything went OK
						if ($handle->processed) {
							$path = "Packing_assortment/" . $assort_name . "." . $EXT;
							$query = " UPDATE tbl_order " . " SET pack_assort='$path'" . " WHERE order_id=$order_id";
							odbc_exec ( $this->conn_db, $query );
						}
					}
				}
			}
			if (! odbc_error ()) {
				odbc_commit ( $this->conn_db );
				echo '<script language="javascript">	alert("Order Update Successfully complete");	</script>';
			} else
				odbc_rollback ( $this->conn_db );
			
			odbc_close ( $this->conn_db );
		}
	}
	function order_search_bulk_get_material() {
		?>
<style>
    .table-borderless>tbody>tr>td, .table-borderless>tbody>tr>th,
	.table-borderless>tfoot>tr>td, .table-borderless>tfoot>tr>th,
	.table-borderless>thead>tr>td, .table-borderless>thead>tr>th {
	border: none;
}
</style>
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
				<h4>Search for Bulk Get Material</h4>
			</div>
			<div class="container-fluid">

				<div class="modal fade bs-example-modal-sm" tabindex="-1"
					role="dialog" id="order_search_window" style="display: none;">
					<div class="modal-dialog" role="dialog">
						<div class="row-fluid">
							<div class="col-md-offset-3 col-md-6">
								<div class="modal-content" style="width: 400px;">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal"
											aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
										<h4 class="modal-title">Search For Bulk Get Material</h4>
									</div>
									<div class="modal-body">
										<form method="post" action="home_ib.php">
											<input type="hidden" name="sql"
												value="order_search_bulk_get_material_submit">


											<table class="table table-borderless ">
												<tr>
													<th>SEASON</th>
													<td><select name="season" class="choose_select">
															<option>AW</option>
															<option>SS</option>
													</select> <select name="season_year" class="choose_select">
												<?php
												for($y = date ( "y" ) + 1; $y >= 14; $y --) {
													echo '<option>' . $y . '</option>';
												}
												?>
											</select></td>
												</tr>

													<tr>
											<th><input type="checkbox" name="chk_cust_code" checked>CUSTOMER</th>
											<td><select name="cust_code" class="choose_select"
												style="width: 245px;">
												<?php
		$r = odbc_exec ( $this->conn_db, "SELECT * FROM tbl_customer" );
		while ( odbc_fetch_row ( $r ) ) {
			echo '<option value="' . odbc_result ( $r, "cust_code" ) . '">' . odbc_result ( $r, "cust_name" ) . '</option>';
		}
		?>
											</select></td>
										</tr>

												<tr>
													<th><input type="checkbox" name="chk_cd_date"> CD DATE</th>
													<td><input type="text" name="date_from" class="datepicker"
														style="width: 120px;" /> <input type="text" name="date_to"
														class="datepicker" style="width: 120px;" /></td>
												</tr>
												<tr>
													<th><input type="checkbox" name="chk_cust_po_no"> PO NO</th>
													<td><input type="text" name="cust_po_no"
														class="form-control" style="width: 245px;" /></td>
												</tr>
												
												<tr>
											<th><input type="checkbox" name="chk_order_id"> Order ID</th>
											<td><input type="text" name="order_id"
												placeholder="1001,1002,1003" class="form-control"
												style="width: 245px;" /></td>
										</tr>
												

											</table>
									
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-default"
											data-dismiss="modal">Close</button>
										<button type="submit" class="btn">Submit</button>
									</div>
								</div>
								<!-- /.modal-content -->
							</div>
						</div>

					</div>
					<!-- /.modal-dialog -->
				</div>
				<!-- /.modal -->
				</form>



			</div>
		</div>
	</div>
	<script>
	$(function(){
		$("#order_search_window").modal("show");
		});
</script>
<?php
	}
	function order_search_bulk_get_material_submit() {
		
		
		$ord_season = $_POST ["season"];
		$ord_season_year = $_POST ["season_year"];
		$cust_code = $_POST ["cust_code"];
		$cust_name = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code'", "cust_name" );
		$date_from = $_POST ["date_from"];
		$date_to = $_POST ["date_to"];
		
		$orders = rtrim ($_POST ["order_id"], "," );
		
		$condition="";
		
		if (isset ( $_POST ["chk_cd_date"] )) {
			$condition .= " AND cd_date between '$date_from' AND '$date_to'";
		}
		
		if (isset ( $_POST ["chk_order_id"] )) {
			$condition .= " AND order_id in($orders) ";
		}
		
		if (isset ( $_POST ["chk_cust_code"] )) {
			$condition .= " AND cust_code='$cust_code'";
		}
		
	 $condition;
		
		?>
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
				<form action="home_ib.php" method="post"
					enctype="multipart/form-data">
					<input type="hidden" id="sql" name="sql"
						value="bulk_get_material_update_submit"> <input type="hidden"
						name="user_from_id"
						value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

					<div class="widget">
						<div class="widget-title">
							<h4>
								<a href="#" class='btn get_material'>Get Material</a>
								<!-- <a href='home_ib.php?m=search_for_bulk_update' class='btn' id='search_again'><i class='fa fa-search'></i></a> -->
				<?php
				if(isset($_POST["chk_cust_code"])){
					echo "&#9; <i class='fa fa-user'> CUSTOMER :</i>" . $cust_name;
				}
				
		
				echo " &#9; <i class='fa fa-clock-o'> SEASON :</i>" . $ord_season . $ord_season_year;
		if (isset ( $_POST ["chk_cd_date"] ))
			echo " <i class='fa fa-calendar'>  CD DATE BETWEEN :</i>" . $date_from . " AND " . $date_to . "
			";
		?>
		  <button class='btn pull-right' type='submit'>Update</button>
							</h4>
							<div class="progress progress-striped active">
								<div class="progress-bar" role="progressbar" aria-valuenow="0"
									aria-valuemin="0" aria-valuemax="0"></div>
							</div>
						</div>
						<div class="padded">
	
		<?php
		
		// spec_status not in(2,6) AND
 $query = "SELECT * FROM view_im_order_with_sample   WHERE  ord_season='$ord_season' AND ord_season_year='$ord_season_year' " . $condition;
	
		$r = odbc_exec ( $this->conn_db, $query );
		
		echo '<table class="table table-bordered table-condensed">
				<thead>
					<th><input type="checkbox" id="select_all"></th>
					<th>Order ID</th>
					<th>Sample Order No</th>
					<th colspan="3" class="text-center">Upper</th>
					<th>Lining</th>
					<th>Sock Material</th>
					<th>Outsole</th>
				</thead>
				<tbody>
			';
		while ( odbc_fetch_row ( $r ) ) {
			$order_id = odbc_result ( $r, "order_id" );
			$sample_order_no = odbc_result ( $r, "sample_order_no" );
			$upper_leather_1 = odbc_result ( $r, "upper_leather_1" );
			$upper_leather_2 = odbc_result ( $r, "upper_leather_2" );
			$upper_leather_3 = odbc_result ( $r, "upper_leather_3" );
			$upper_leather_4 = odbc_result ( $r, "upper_leather_4" );
			$upper_leather_5 = odbc_result ( $r, "upper_leather_5" );
			$socks = odbc_result ( $r, "socks" );
			$lining = odbc_result ( $r, "lining" );
			$lining2 = odbc_result ( $r, "lining2" );
			$outsole_article = odbc_result ( $r, "outsole_article" );
			
			$stampa_upper1= odbc_result($r, "stampa_upper1");
			$stampa_upper2= odbc_result($r, "stampa_upper2");
			$stampa_upper3= odbc_result($r, "stampa_upper3");
			$stampa_upper4= odbc_result($r, "stampa_upper4");
			$stampa_upper5= odbc_result($r, "stampa_upper5");
			
			
			$stampa_lining1= odbc_result($r, "stampa_lining1");
			$stampa_lining2= odbc_result($r, "stampa_lining2");
			$stampa_socks= odbc_result($r, "stampa_socks");
			$stampa_sole= odbc_result($r, "stampa_sole");
			
			
			$cust_po_no = odbc_result ( $r, "cust_po_no" );
			$cust_item_no = odbc_result ( $r, "cust_item_no" );
			$po_path = ReturnFieldValue ( "tbl_ref_file_path", "order_id=$order_id AND field_name='PO' and status=1", "file_path" );
			$po_name = ReturnFieldValue ( "tbl_ref_file_path", "order_id=$order_id AND field_name='PO' and status=1", "file_name" );
			$cd_date = date ( "Y-m-d", strtotime ( odbc_result ( $r, "cd_date" ) ) );
			echo '<tr>';
			echo '<td><input type="checkbox" name="order_id[]" class="i_chk" value="' . $order_id . '"></td>';
			echo '<td><a href="'.$po_path.'" target="_blank" title="Downlod PO">' . $order_id . '</a></td>';
			echo '<td class="sample_order_no">' . $sample_order_no . '</td>';
			echo '<td><div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">1</span>
				  <input type="text" class="form-control upper_leather_1" name="upper_leather_1' . $order_id . '" value="' . $upper_leather_1 . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_upper1" name="stampa_upper1' . $order_id . '" value="'. $stampa_upper1 .'" />
				</div>
				<div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">2</span>
				  <input type="text" class="form-control upper_leather_2" name="upper_leather_2' . $order_id . '" value="' . $upper_leather_2 . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_upper2" name="stampa_upper2' . $order_id . '" value="'. $stampa_upper2 .'" />
				</div>
				</td>';
			echo '<td><div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">3</span>
				  <input type="text" class="form-control upper_leather_3" name="upper_leather_3' . $order_id . '" value="' . $upper_leather_3 . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_upper3" name="stampa_upper3' . $order_id . '" value="'. $stampa_upper3 .'" />
				</div>
				<div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">4</span>
				  <input type="text" class="form-control upper_leather_4" name="upper_leather_4' . $order_id . '" value="' . $upper_leather_4 . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_upper4" name="stampa_upper4' . $order_id . '" value="'. $stampa_upper4 .'" />
				</div>
				</td>';
			echo '<td><div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">5</span>
				  <input type="text" class="form-control upper_leather_5" name="upper_leather_5' . $order_id . '" value="' . $upper_leather_5 . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_upper5" name="stampa_upper5' . $order_id . '" value="'. $stampa_upper5 .'" />
				</div>
				</td>';
			
			echo '<td><div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">1</span>
				  <input type="text" class="form-control lining" name="lining' . $order_id . '" value="' . $lining . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_lining1" name="stampa_lining1' . $order_id . '" value="'. $stampa_lining1 .'" />
				</div>
				<div class="input-group">
				  <span class="input-group-addon" id="basic-addon1">2</span>
				  <input type="text" class="form-control lining2" name="lining2' . $order_id . '" value="' . $lining2 . '"  aria-describedby="basic-addon1">
				  <input type="hidden" class="stampa_lining2" name="stampa_lining2' . $order_id . '" value="'. $stampa_lining2 .'" />
				</div>
				</td>';
			
			echo '<td><input type="text" name="socks' . $order_id . '" value="' . $socks . '" class="socks form-control">
  					<input type="hidden" class="stampa_socks" name="stampa_socks' . $order_id . '" value="'. $stampa_socks .'" />
				</td>';
			echo '<td><input type="text" name="outsole_article' . $order_id . '" value="' . $outsole_article . '" class="outsole_article  form-control">
  					<input type="hidden" class="stampa_sole" name="stampa_sole' . $order_id . '" value="'.$stampa_sole.'" />
				</td>';
			
			echo '</tr>';
		}
		
		echo '</tbody>
			</table>
		
			';
		?>
		</div>
					</div>
				</form>
			</div>
		</div>

		<script type="text/javascript">

$(function(){

	var valeur = 0;
	$('.get_material').on('click', function(){

		$.when(get_selected_id_no()).then(data_process());


		      
		});

	function data_process(){

		var val=0;
			  $(".i_chk").each(function(){
					 var d = this.checked;
					 
					 if (d==true){
						var tr=$(this).closest("tr");
						var srf=tr.find(".sample_order_no").html().trim();

						$.ajax({
                            url: 'ajax_srf_no.php',
                            type: 'POST',
                            data: {name: srf},
                            beforeSend: function () {
                                // $('#msg').show();
                                $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');

                            },
                            dataType: 'json',
                            success: function (data) {
                                if (data == 0) {
                                    alert("SRF No " + input + " is not valid. ");
                                } else {



                                    if (data != null) {

                                    	tr.removeClass("alert alert-info");
                                    	tr.addClass("alert alert-success");
                       			 

                                                tr.find('.upper_leather_1').val(data.upper_Leather_1);
                                                tr.find('.upper_leather_2').val(data.upper_Leather_2);
                                                tr.find('.upper_leather_3').val(data.upper_Leather_3);
                                                tr.find('.upper_leather_4').val(data.upper_Leather_4);
                                                tr.find('.upper_leather_5').val(data.upper_Leather_5);

                                                tr.find('.lining').val(data.lining_1);
                                                tr.find('.lining2').val(data.lining_2);

                                                //$('#apex_sales_part').val(data.apex_sales_part);
                                               //// $('#old_apex_aritcle').val(data.old_apex_aritcle);
                                               // $('#last').val(data.last);

                                                tr.find('.socks').val(data.socks);
                                                tr.find('.outsole_article').val(data.sole);

                                                tr.find('.stampa_upper1').val(data.stampa_upper1);
                                                tr.find('.stampa_upper2').val(data.stampa_upper2);
                                                tr.find('.stampa_upper3').val(data.stampa_upper3);
                                                tr.find('.stampa_upper4').val(data.stampa_upper4);
                                                tr.find('.stampa_upper5').val(data.stampa_upper5);

                                                tr.find('.stampa_lining1').val(data.stampa_lining1);
                                                tr.find('.stampa_lining2').val(data.stampa_lining2);

                                                tr.find('.stampa_socks').val(data.stampa_socks);
                                                tr.find('.stampa_sole').val(data.stampa_sole);
                                           
                                        }else{
                                        	tr.removeClass("alert alert-info");
                                        	tr.addClass("alert alert-warning");
                                            }
                            }
                                    },
                                    complete:function(){

               						 val++;
               						 var percent=Math.round((val/valeur)*100,2);
               							$('.progress-bar').css('width', percent+'%').attr('aria-valuenow', val);
               							$('.progress-bar').html(percent+'%');
               						 }
                                        
                        });

}
						 
			})
		}

	function get_selected_id_no(){
		valeur = 0;
		  $(".i_chk").each(function(){
				 var d = this.checked;
				 if (d==true){
					 valeur++;
					 $('.progress-bar').attr('aria-valuemax', valeur);
					 }
		})
	 }

// On One check box change reflact to all checkbox.
$('#select_all').click(function() {
    var c = this.checked;
    $(this).closest('table').find(':checkbox').prop('checked',c);
    tr_color();
});



// Individual checkbox change
$(".i_chk").on("change",function(){
	tr_color()
	})

//Check Earch checkbox and change row color
function tr_color(){
	$(".i_chk").each(function(){
		 var d = this.checked;
		 
		 if (d==true){
			 $(this).closest('tr').addClass("alert alert-info");
			 }else{
				 $(this).closest('tr').removeClass("alert alert-info alert-success alert-warning");
				 }
		})
}


})

</script>


<?php
	}
	
	
	function bulk_get_material_update_submit(){
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		$Return = odbc_autocommit ( $this->conn_db, FALSE );
		
		if (isset ( $_POST ['order_id'] )) {
			foreach ( $_POST ['order_id'] as $k => $order_id ) {

				$apex_sales_part=ReturnFieldValue(" tbl_sample_info s , tbl_order o"," s.sample_order_no=o.sample_order_no AND o.order_id=$order_id","s.apex_sales_part");
				$last=ReturnFieldValue("tbl_article_last","apex_sales_part='$apex_sales_part' ","last");


				$upper_leather_1=$_POST['upper_leather_1'.$order_id];
				$upper_leather_2=$_POST['upper_leather_2'.$order_id];
				$upper_leather_3=$_POST['upper_leather_3'.$order_id];
				$upper_leather_4=$_POST['upper_leather_4'.$order_id];
				$upper_leather_5=$_POST['upper_leather_5'.$order_id];
				$lining=$_POST['lining'.$order_id];
				$lining2=$_POST['lining2'.$order_id];
				
				$stampa_upper1=$_POST['stampa_upper1'.$order_id];
				$stampa_upper2=$_POST['stampa_upper2'.$order_id];
				$stampa_upper3=$_POST['stampa_upper3'.$order_id];
				$stampa_upper4=$_POST['stampa_upper4'.$order_id];
				$stampa_upper5=$_POST['stampa_upper5'.$order_id];
				
				$stampa_lining1=$_POST['stampa_lining1'.$order_id];
				$stampa_lining2=$_POST['stampa_lining2'.$order_id];
				
				$stampa_socks=$_POST['stampa_socks'.$order_id];
				$stampa_sole=$_POST['stampa_sole'.$order_id];
				
				$socks=$_POST['socks'.$order_id];
				$outsole_article=$_POST['outsole_article'.$order_id];
				$update_by=$_SESSION['SESS_MEMBER_ID'];
				$update_date=date("Y-m-d H:i:s");
				//Take a backup into history
				order_history($order_id);
				$SQL=" UPDATE tbl_order SET
							apex_sales_part='$apex_sales_part'
							,last='$last'
							,upper_leather_1='$upper_leather_1'
							,upper_leather_2='$upper_leather_2'
							,upper_leather_3='$upper_leather_3'
							,upper_leather_4='$upper_leather_4'
							,upper_leather_5='$upper_leather_5'
							,lining='$lining'
							,lining2='$lining2'
							,socks='$socks'
							,outsole_article='$outsole_article'
							,stampa_upper1='$stampa_upper1'
							,stampa_upper2='$stampa_upper2'
							,stampa_upper3='$stampa_upper3'
							,stampa_upper4='$stampa_upper4'
							,stampa_upper5='$stampa_upper5'
							,stampa_lining1='$stampa_lining1'
							,stampa_lining2='$stampa_lining2'
							,stampa_socks='$stampa_socks'
							,stampa_sole='$stampa_sole'
							,update_by='$update_by'
							,update_date='$update_date'
					WHERE order_id=$order_id;";
				odbc_exec($this->conn_db, $SQL);
			}
		}
		
		if (! odbc_error ()) {
			odbc_commit ( $this->conn_db );
			echo '<script language="javascript">	alert("Order Update Successfully complete");	</script>';
		} else
			odbc_rollback ( $this->conn_db );
			
			odbc_close ( $this->conn_db );
		
	}
}
