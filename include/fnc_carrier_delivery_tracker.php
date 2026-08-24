<?php
if(isset($_GET["token"]) && $_GET["token"]=="remove_carrier_request" && $_GET["req_no"]!=""){

	include '../admin/connection.php';
	$req_no=$_GET["req_no"];

	odbc_autocommit($conn_db,false);

	odbc_exec($conn_db,"DELETE from tbl_carrier_tracker WHERE req_no=$req_no");
	odbc_exec($conn_db,"DELETE from tbl_carrier_tracker_so WHERE req_no=$req_no");

	if(!odbc_error()){
		odbc_commit($conn_db);
		echo "Request No.".$req_no." Successfully deleted.";
	}else{
		odbc_rollback($conn_db);
		echo "Operation fail";
	}
	odbc_close($conn_db);

	exit;
}
if(isset($_GET["token"]) && $_GET["token"]=="get_so_qty" && $_GET["shop_order_no"]!=""){

	include '../admin/connection.php';
	$shop_Order=$_GET["shop_order_no"];

	$q="SELECT sum(totalqty) so_qty from tbl_order where order_status=1 and shop_order_no in('".$shop_Order."')";

	$r=odbc_exec($conn_db, $q);

	$data["so_qty"]=odbc_result($r,"so_qty");

	echo json_encode($data);

	exit;
}

function carrier_delivery_tracker(){
?>

	<form method="POST" action="home_com.php" name="date_trend">
		<input type="hidden" name="sql" value="carrier_delivery_tracker_submit">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid()?>">
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li class="text-center"><button class="btn-link btn"><i class="fa fa-save fa-2x"></i></button></li>
					
				<li>
					
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						
						<div class="span4">
							<div class="widget">
								<div class="widget-title">
								<h4>Tracking Request</h4>
								
								</div>
								
								<div class="padded">
									<table  width="100%">
										<tr>
											<th>Department</th>
											<td>
												<select class="form-control" name="department">
													<option></option>
													<option>IB</option>
													<option>PD</option>
												</select>
											</td>
										</tr>
										<tr>
											<th>Customer</th>
											<td>
													<div class="autocomplete">
												    <input id="customer" type="text" name="customer">
												  </div>
											</td>
										</tr>
										
										<tr>
											<th>Item</th>
											<td>
												<select class="form-control" name="item">
													<option></option>
													<option>Labels</option>
													<option>Samples</option>
													<option>Techpack</option>
													<option>Documents</option>
													<option>Material</option>
												</select>
											</td>
										</tr>

										<tr>
											<th>Supplier</th>
											<td>
												<div class="autocomplete">
												    <input id="supplier" type="text" name="supplier">
												  </div>
												<!-- <select class="form-control" name="supplier">
													<option></option>
													<option>Checknet</option>
												</select> -->
											</td>
										</tr>

										<tr>
											<th>AWB No</th>
											<td>
												<input type="text" class="form-control" name="awb_no">
											</td>
										</tr>
										

										<tr>
											<th>COURIER</th>
											<td>
												<select class="form-control" name="courier">
													<option></option>
													<option>Fedex</option>
													<option>DHL</option>
													<option>UPS</option>
												</select>
											</td>
										</tr>
										

										<tr>
											<th>Req ETA Factory</th>
											<td>
												<input type="text" class="form-control datepicker" name="req_eta_factory_date">
											</td>
										</tr>

										<tr>
											<th>Remarks</th>
											<td>
												<textarea rows="3" class="form-control" name="remarks"></textarea>
											</td>
										</tr>
										
										
									</table>

								</div>
							</div>
						</div>
						<div class="span4">
							<div class="widget">
								<div class="widget-title">
									<h4></h4>
								</div>
								
								<div class="padded">
									<table width="100%">
										<thead>
									<tr>
											<th colspan="2">Shop Order No</th>
										</tr>
										<tr>
											<td>
												<div class="autocomplete">
												<input type="text" class="form-control" id="SO">
											</div>
											</td>
											<th><button type="button" class="so_add_btn"><i class="fa fa-plus"></i></button> </th>
										</tr>
									</thead>
									<tbody id="shop_orders">

									</tbody>
									
									</table>
								</div>
								<div class="panel-footer">
											Order Quantity:<span id="qty_loading"></span>
											<input type="text"  name="orderQty" id="orderQty" readonly="readonly">
									
								</div>
							</div>
						</div>



								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>




					<script type="text/javascript">
						$("document").ready(function(){

							    	$.ajax({
							                url: 'costing/cost_sheet.php',
							                type: "GET",
							                data: { token: 'get_customer_name_list'},
							                
							                success: function (result) {
							                	var obj=$.parseJSON(result);
							                
							                	autocomplete(document.getElementById("customer"), obj);
							                	
							                }
							        });
									
							    	var obj_supplier=["Avery Dennison ","Checknet"];
							    	autocomplete(document.getElementById("supplier"), obj_supplier);

							    $("body").on("keyup","#SO",function(){

							    	var shop_order_no=$("#SO").val();
									$.ajax({
							                url: 'costing/cost_sheet.php',
							                type: "GET",
							                data: { token: 'get_shop_order_list',shop_order_no:shop_order_no},
							                
							                success: function (result) {
							                	var obj=$.parseJSON(result);
							                
							                	autocomplete(document.getElementById("SO"), obj);
							                	
							                }
							        });
							    });

							$("body").on("click",".so_add_btn",function(){

								var so=$("#SO").val();
								if(so==""){
									alert("Shop Order Can not be blank");
									return false;
								}else{

									var row='<tr><td><input type="hidden" class="so" '
									+ 'name="shop_order_no[]" value="'+so+'" class="shop_order_no">'+so+'</td>'
									+ '<td><button type="button" class="remove_so"><i class="fa fa-minus"></i></button></td>'
									+'</tr>';

									if(duplicate_chk(so)==true){
										alert("Shop Order "+ so +" already exists.");
									}else{

										$("#shop_orders").append(row);

										$("#SO").val("");

										get_so_qty();

									}

								}
							})

							function duplicate_chk(so){
								var x=false;
								$(".shop_order_no").each(function(){
									if($(this).val()==so){
										x=true;
										
									}
								})

								return x;

							}

							$("body").on("click",".remove_so",function(){
								if(confirm("Do you want to remove this Shop Order No??")==true){
									$(this).closest("tr").remove();

									get_so_qty();
								}
							});


							function get_so_qty(){
								var qty=0;
								var shop_Orders="";
								$(".so").each(function(i,j){
									var s=$(this).val();
									
									shop_Orders +="','"+s;

								})

								shop_Orders=shop_Orders.substring(3);

								$.ajax({
										url:"include/fnc_carrier_delivery_tracker.php",
										data:{token:"get_so_qty", shop_order_no:shop_Orders},
										beforeSend:function(){
											$("#orderQty").val("");
											$("#qty_loading").html('<i class="fa fa-spinner fa-spin"></i>');
										},
										success:function(result){
											var obj=$.parseJSON(result);
											$("#qty_loading").html("");
											$("#orderQty").val(obj.so_qty);
										}
									})
							}
						
						});

				</script>

<?php
}


function carrier_delivery_tracker_submit(){

	
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		$user_area=$_SESSION["SESS_AREA"];

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];


		$department=$_POST["department"];
		$customer=$_POST["customer"];
		$item=$_POST["item"];
		$supplier=$_POST["supplier"];
		$awb_no=$_POST["awb_no"];
		$courier=$_POST["courier"];
		$req_eta_factory_date=$_POST["req_eta_factory_date"];
		$remarks=$_POST["remarks"];
		$request_by=$_SESSION["SESS_MEMBER_ID"];
		$request_date=date("Y-m-d");

	$sql="INSERT INTO tbl_carrier_tracker(department,customer,item,supplier
		,awb_no,courier,req_eta_factory_date,remarks,status,request_by,request_date)
		VALUES('$department','$customer','$item','$supplier','$awb_no','$courier'
		,'$req_eta_factory_date','$remarks','','$request_by','$request_date')";
	
	odbc_exec($conn_db, $sql);


		$r=odbc_exec($conn_db, "SELECT max(req_no) req_no from tbl_carrier_tracker");

		$req_no=odbc_result($r,"req_no");

		     if(isset($_POST["shop_order_no"])){

		     	foreach ($_POST["shop_order_no"] as $key => $shop_order_no) {
		     		$q="INSERT INTO tbl_carrier_tracker_so(req_no,shop_order_no, entry_date) VALUES($req_no,'$shop_order_no',GETDATE())";

		     		odbc_exec($conn_db, $q);
		     	}

		     }


		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script>alert("Save Successfully with Request No. '.$$req_no.'")</script>';
		}else{
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);

}


function carrier_delivery_tracker_search(){
?>
	<form method="POST" action="home_com.php" name="date_trend">
		<input type="hidden" name="sql" value="carrier_delivery_tracker_search_result">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid()?>">
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						
						<div class="span3">
							<div class="widget">
								<div class="widget-title">
								<h4>Carrier Tracking Search</h4>
								
								</div>
								
								<div class="padded">
									<div class="form-group">
										<label>  Request No</label>
										<input type="text" name="req_no">
									</div>


									<div class="form-group">
										<label>  AWB No</label>
										<input type="text" name="awb_no">
									</div>


									
								</div>

								<div class="panel-footer">
									<button type="submit" class="btn"><i class="fa fa-search"></i> Search</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php
}

function carrier_delivery_tracker_search_result(){

	include("admin/connection.php");

	$condition="";

	$req_no=$_POST["req_no"];
	if($req_no!=""){
		$condition.="AND req_no=$req_no";
	}

	$awb_no=$_POST["awb_no"];
	if($awb_no!=""){
		
		$condition.="AND awb_no='$awb_no'";
	}

	if($condition!=""){
		$condition=ltrim($condition,"AND");
		$condition="WHERE ".$condition;
	}
 $q="SELECT * FROM tbl_carrier_tracker ".$condition;

	$r=odbc_exec($conn_db, $q);



	



	?>
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						
						<div class="span3">
							<div class="widget">
								<div class="widget-title">
								Carrier Tracking Search 

								
								</div>
								
								<div class="padded">
									<div class="form-group">
										<label> Request No</label>
										<input type="text" name="req_no">
									</div>


									<div class="form-group">
										<label> AWB No</label>
										<input type="text" name="awb_no">
									</div>


									
								</div>

								<div class="panel-footer">
									<button type="submit" class="btn"><i class="fa fa-search"></i> Search</button>
								</div>
							</div>
						</div>

					<div class="span9">
							<div class="widget">
								<div class="widget-title">
								Carrier Tracking List
									<a href="write_excel.php" class="btn pull-right" target="_blank">Excel</a>

								<?php

								$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="Carrier Delivery Tracker";
									$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;
								?>
								
								</div>
								
								<div class="padded">

									<div style="overflow-x: auto">

									<table class="table table-bordered table-condensed" >
										<thead>
											<th colspan="3"></th>
											<th>REQ NO</th>
											<th>DEPARTMENT</th>
											<th>CUSTOMER</th>
											<th>ITEM</th>
											<th>SUPPLIER</th>
											<th>AWB NO</th>
											<th>COURIER</th>
											<th>REQ ETA FACTORY DATE</th>
											<th>REMARKS</th>
											<th>STATUS</th>
											<th>STATUS DATE</th>
											<th>REQUEST BY</th>
											<th>REQUEST DATE</th>
											<th>ETA DAC DATE</th>
											<th>DOC STATUS</th>
											<th>DOC RECEIVE DATA</th>
											<th>DOC TO CNF DATE</th>
											<th>CUSTOMS CLEARANCE DATE</th>
											<th>ETA FACTORY DATE</th>
											<th>DELIVERY DATE</th>
											<th>REMARKS 2</th>
											<th>USER ID</th>
											<th>ENTRY DATE</th>
											<th>ISC UPDATE BY</th>
											<th>ISC UPDATE DATE</th>
											<th>ISC STATUS</th>
											<th>ISC STATUS DATE</th>

											
										</thead>
										<tbody>
											<?php

											while (odbc_fetch_row($r)) {

												echo '<tr>';
												if(odbc_result($r,"status")==""){

													echo '<td>
													<a href="home_com.php?m=carrier_delivery_tracker_edit&id='.odbc_result($r,"req_no").'" class="btn btn-primary"><i class="fa fa-edit"></i>
													</a>
													</td>
													
													<td>
													<a href="home_com.php?m=carrier_delivery_tracker_release&id='.odbc_result($r,"req_no").'" class="btn btn-success"><i class="fa fa-paper-plane-o"></i>
													</a>
													</td><td>
													<button type="button" id="'.odbc_result($r,"req_no").'" class="btn btn-danger item_remove" title="Remove"><i class="fa fa-recycle"></i>
													</a>
													</td>';

												}else{
													echo '<td  colspan="3">'.odbc_result($r,"status").'</td>';

												}
												echo '	<td>'.odbc_result($r,"req_no").'</td>
													<td>'.odbc_result($r,"department").'</td>
													<td>'.odbc_result($r,"customer").'</td>
													<td>'.odbc_result($r,"item").'</td>
													<td>'.odbc_result($r,"supplier").'</td>
													<td>'.odbc_result($r,"awb_no").'</td>
													<td>'.odbc_result($r,"courier").'</td>
													<td>'.odbc_result($r,"req_eta_factory_date").'</td>
													<td>'.odbc_result($r,"remarks").'</td>
													<td>'.odbc_result($r,"status").'</td>
													<td>'.odbc_result($r,"status_date").'</td>
													<td>'.odbc_result($r,"request_by").'</td>
													<td>'.odbc_result($r,"request_date").'</td>
													<td>'.odbc_result($r,"eta_dac_date").'</td>
													<td>'.odbc_result($r,"doc_status").'</td>
													<td>'.odbc_result($r,"doc_receive_data").'</td>
													<td>'.odbc_result($r,"doc_to_cnf_date").'</td>
													<td>'.odbc_result($r,"customs_clearance_date").'</td>
													<td>'.odbc_result($r,"eta_factory_date").'</td>
													<td>'.odbc_result($r,"delivery_date").'</td>
													<td>'.odbc_result($r,"remarks_2").'</td>
													<td>'.odbc_result($r,"user_id").'</td>
													<td>'.odbc_result($r,"entry_date").'</td>
													<td>'.odbc_result($r,"isc_update_by").'</td>
													<td>'.odbc_result($r,"isc_update_date").'</td>
													<td>'.odbc_result($r,"isc_status").'</td>
													<td>'.odbc_result($r,"isc_status_date").'</td>';

												
												echo '</tr>';
		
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
		<script type="text/javascript">
			$("document").ready(function(){
				$("body").on("click",".item_remove",function(){
					var req_no=$(this).attr("id");
					if(confirm("Do you want to delete request no "+req_no)==true){
						$.ajax({
							url:"include/fnc_carrier_delivery_tracker.php",
							data:{token:"remove_carrier_request",req_no:req_no},
							success:function(result){

								alert(result);

								window.location.reload();
							}
						})
					}
				})
			})
		</script>
<?php
}


function carrier_delivery_tracker_edit(){
	include("admin/connection.php");

	$req_no=$_GET["id"];

	$r=odbc_exec($conn_db, "SELECT * FROM tbl_carrier_tracker WHERE req_no=$req_no");

	$department=odbc_result($r,"department");
	$customer=odbc_result($r,"customer");
	$item=odbc_result($r,"item");
	$supplier=odbc_result($r,"supplier");
	$awb_no=odbc_result($r,"awb_no");
	$courier=odbc_result($r,"courier");
	$req_eta_factory_date=odbc_result($r,"req_eta_factory_date");
	$remarks=odbc_result($r,"remarks");

	$d=odbc_exec($conn_db, "SELECT * FROM tbl_carrier_tracker_so WHERE req_no=$req_no");	



?>

	<form method="POST" action="home_com.php" name="date_trend">
		<input type="hidden" name="sql" value="carrier_delivery_tracker_edit_submit">
		<input type="hidden" name="req_no" value="<?php echo $req_no;?>">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid()?>">
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li class="text-center"><button class="btn-link btn"><i class="fa fa-save fa-2x"></i></button></li>
					
				<li>
					
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						
						<div class="span4">
							<div class="widget">
								<div class="widget-title">
								<h4>Tracking Request</h4>
								
								</div>
								
								<div class="padded">
									<table  width="100%">
										<tr>
											<th>Department</th>
											<td>
												<select class="form-control" name="department">
													<option><?php echo $department;?></option>
													<option>IB</option>
													<option>PD</option>
												</select>
											</td>
										</tr>
										<tr>
											<th>Customer</th>
											<td>
													
											</td>
										</tr>
										
										<tr>
											<th>Item</th>
											<td>
												<select class="form-control" name="item">
													<option><?php echo $item;?></option>
													<option>Labels</option>
													<option>Samples</option>
													<option>Techpack</option>
													<option>Documents</option>
												</select>
											</td>
										</tr>

										<tr>
											<th>Supplier</th>
											<td>
												<div class="autocomplete">
												    <input id="supplier" type="text" name="customer" value="<?php echo $supplier;?>">
												</div>

												<!-- <select class="form-control" name="supplier">
													<option><?php echo $supplier;?></option>
													<option>Checknet</option>
												</select> -->
											</td>
										</tr>

										<tr>
											<th>AWB No</th>
											<td>
												<input type="text" class="form-control" name="awb_no" value="<?php echo $awb_no;?>">
											</td>
										</tr>
										

										<tr>
											<th>COURIER</th>
											<td>
												<select class="form-control" name="courier">
													<option><?php echo $courier;?></option>
													<option>Fedex</option>
													<option>DHL</option>
													<option>UPS</option>
												</select>
											</td>
										</tr>
										

										<tr>
											<th>Req ETA Factory</th>
											<td>
												<input type="text" class="form-control datepicker" name="req_eta_factory_date" value="<?php echo $req_eta_factory_date;?>">
											</td>
										</tr>

										<tr>
											<th>Remarks</th>
											<td>
												<textarea rows="3" class="form-control" name="remarks"><?php echo $remarks;?></textarea>
											</td>
										</tr>
										
										
									</table>

								</div>
							</div>
						</div>
						<div class="span4">
							<div class="widget">
								<div class="widget-title">
									<h4></h4>
								</div>
								
								<div class="padded">
									<table width="100%">
										<thead>
									<tr>
											<th colspan="2">Shop Order No</th>
										</tr>
										<tr>
											<td>
												<div class="autocomplete">
												<input type="text" class="form-control" id="SO">
											</div>
											</td>
											<th><button type="button" class="so_add_btn"><i class="fa fa-plus"></i></button> </th>
										</tr>
									</thead>
									<tbody id="shop_orders">
										<?php

											while (odbc_fetch_row($d)) {
												

											echo	'<tr><td><input type="hidden" name="shop_order_no[]" value="'.odbc_result($d, "shop_order_no").'" class="shop_order_no">'.odbc_result($d, "shop_order_no").'</td>
											<td><button class button type="button" class="remove_so"><i class="fa fa-minus"></i></button></td></tr>';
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
		</div>
	</div>
</form>




					<script type="text/javascript">
						$("document").ready(function(){

							    	$.ajax({
							                url: 'costing/cost_sheet.php',
							                type: "GET",
							                data: { token: 'get_customer_name_list'},
							                
							                success: function (result) {
							                	var obj=$.parseJSON(result);
							                
							                	autocomplete(document.getElementById("customer"), obj);
							                	
							                }
							        });

							        var obj_supplier=["Avery Dennison ","Checknet"];
							    	autocomplete(document.getElementById("supplier"), obj_supplier);
									
							    $("body").on("keydown","#SO",function(){

							    	var shop_order_no=$("#SO").val();
									$.ajax({
							                url: 'costing/cost_sheet.php',
							                type: "GET",
							                data: { token: 'get_shop_order_list',shop_order_no:shop_order_no},
							                
							                success: function (result) {
							                	var obj=$.parseJSON(result);
							                
							                	autocomplete(document.getElementById("SO"), obj);
							                	
							                }
							        });
							    });

							$("body").on("click",".so_add_btn",function(){

								var so=$("#SO").val();
								if(so==""){
									alert("Shop Order Can not be blank");
									return false;
								}else{

									var row='<tr><td><input type="hidden" '
									+ 'name="shop_order_no[]" value="'+so+'" class="shop_order_no">'+so+'</td>'
									+ '<td><button class button type="button" class="remove_so"><i class="fa fa-minus"></i></button></td>'
									+'</tr>';

									if(duplicate_chk(so)==true){
										alert("Shop Order "+ so +" already exists.");
									}else{

										$("#shop_orders").append(row);

										$("#SO").val("");

									}

								}
							})

							function duplicate_chk(so){
								var x=false;
								$(".shop_order_no").each(function(){
									if($(this).val()==so){
										x=true;
										
									}
								})

								return x;

							}
						
						});

				</script>

<?php

}

function carrier_delivery_tracker_edit_submit(){


	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$req_no=$_POST["req_no"];
		$department=$_POST["department"];
		$customer=$_POST["customer"];
		$item=$_POST["item"];
		$supplier=$_POST["supplier"];
		$awb_no=$_POST["awb_no"];
		$courier=$_POST["courier"];
		$req_eta_factory_date=$_POST["req_eta_factory_date"];
		$remarks=$_POST["remarks"];
		$request_by=$_SESSION["SESS_MEMBER_ID"];
		$request_date=date("Y-m-d");

		$sql="UPDATE tbl_carrier_tracker
			SET department='$department',customer='$customer',item='$item',supplier='$supplier'
			,awb_no='$awb_no',courier='$courier',req_eta_factory_date='$req_eta_factory_date',remarks='$remarks'
			WHERE req_no=$req_no";
		
		odbc_exec($conn_db, $sql);

		odbc_exec($conn_db, "DELETE FROM tbl_carrier_tracker_so WHERE req_no=$req_no");

		     if(isset($_POST["shop_order_no"])){

		     	foreach ($_POST["shop_order_no"] as $key => $shop_order_no) {
		     		$q="INSERT INTO tbl_carrier_tracker_so(req_no,shop_order_no, entry_date) VALUES($req_no,'$shop_order_no',GETDATE())";

		     		odbc_exec($conn_db, $q);
		     	}

		     }

		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script>alert("Update Successfully.")</script>';
		}else{
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);

}


function carrier_delivery_tracker_release(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		$req_no=$_GET["id"];

	    $sql="UPDATE tbl_carrier_tracker SET status='Released',status_date=GETDATE() WHERE req_no=$req_no";

		odbc_exec($conn_db, $sql);

		if(!odbc_error()){
			odbc_commit($conn_db);
			message("Tracking Request ".$req_no." has been Released.");
		}else{
			odbc_rollback($conn_db);
		}
		odbc_close($conn_db);


}





function isc_carrier_delivery_tracker_search(){
?>
	<form method="POST" action="home_com.php" name="date_trend">
		<input type="hidden" name="sql" value="isc_carrier_delivery_tracker_search_result">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid()?>">
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						
						<div class="span3">
							<div class="widget">
								<div class="widget-title">
								<h4>Carrier Tracking Search [ISC]</h4>
								
								</div>
								
								<div class="padded">
									<div class="form-group">
										<label> Request No</label>
										<input type="text" name="req_no">
									</div>


									<div class="form-group">
										<label> AWB No</label>
										<input type="text" name="awb_no">
									</div>
								</div>

								<div class="panel-footer">
									<button type="submit" class="btn"><i class="fa fa-search"></i> Search</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php
}
//mojjammal
function isc_carrier_delivery_tracker_search_result(){
	include("admin/connection.php");
	$condition="";
	$req_no=$_POST["req_no"];
	if($req_no!=""){
		$condition.="AND req_no=$req_no";
	}
	$awb_no=$_POST["awb_no"];
	if($awb_no!=""){
		$condition.="AND awb_no='$awb_no'";
	}
$q="SELECT * FROM tbl_carrier_tracker WHERE [status]='Released' ".$condition." ORDER BY req_no";
$r=odbc_exec($conn_db, $q);
?>
<style>
	
</style>
<form id="info_form_submit" name="info_form_submit" method="POST" action="home_com.php">
<input type="hidden" name="sql" value="isc_carrier_delivery_tracker_edit_submit">
<input type="hidden" name="user_from_id" value="<?php echo uniqid()?>">
<div class="sidebar">
<ul>				
<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
</li>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
</div>
<div class="container-fluid">
<div class="row-fluid">
<div class="span12">
<div class="widget" style="overflow: scroll;">
<div class="widget-title">
Carrier Tracking List ISC Update
<a href="write_excel.php" class="btn" target="_blank">Excel</a>
<?php
$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="Carrier Delivery Tracker";
$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;
?>
</div>
<div class="padded">
<table class="table table-bordered table-condensed" id="info_table" >
<thead>
<th><input type="checkbox" class="chk_boxes" label="Check All" />Req. No</th>
<th>Dept.</th>
<th>Customer Name</th>
<th>Item</th>
<th>Supplier</th>
<th>AWB No</th>
<th>Courier</th>
<th>Req ETA</th>
<th>Remarks</th>
<th>ETA DAC Date</th>
<th>Document Status</th>
<th>Document Receive</th>
<th>Document To CNF</th>
<th>Customs Clearance</th>
<th>ETA Factory Date</th>
<th>ISC Delivery Date</th>
<th>ISC Remarks</th>
<th colspan="2"></th>
</thead>
<tbody>
<?php
while (odbc_fetch_row($r)) {
	//$d=odbc_exec($conn_db, "SELECT * FROM tbl_carrier_tracker_so WHERE req_no=".odbc_result($r,"req_no"));
	//while (odbc_fetch_row($d)) {
	//$shop_order_no = odbc_result($d, "shop_order_no");
	//}
	
	$eta_dac_date=odbc_result($r,"eta_dac_date");
	if($eta_dac_date!="")
		$eta_dac_date=date("Y-m-d",strtotime($eta_dac_date));
	$doc_receive_data=odbc_result($r,"doc_receive_data");
	if($doc_receive_data!="")
		$doc_receive_data=date("Y-m-d",strtotime($doc_receive_data));
	
	$doc_to_cnf_date=odbc_result($r,"doc_to_cnf_date");
	if($doc_to_cnf_date!="")
		$doc_to_cnf_date=date("Y-m-d",strtotime($doc_to_cnf_date));
	$customs_clearance_date=odbc_result($r,"customs_clearance_date");
	if($customs_clearance_date!="")
		$customs_clearance_date=date("Y-m-d",strtotime($customs_clearance_date));
	$eta_factory_date=odbc_result($r,"eta_factory_date");
	if($eta_factory_date!="")
		$eta_factory_date=date("Y-m-d",strtotime($eta_factory_date));
	$delivery_date=odbc_result($r,"delivery_date");
	if($delivery_date!="")
		$delivery_date=date("Y-m-d",strtotime($delivery_date));	
echo '<tr>';
echo '<td><input class="chkbox" type="checkbox" name="req_no[]" value="'.odbc_result($r,"req_no").'"> '.odbc_result($r,"req_no").'</td>';
echo '<td>'.odbc_result($r,"department").'</td>';
echo '<td>'.odbc_result($r,"customer").'</td>';
echo '<td>'.odbc_result($r,"item").'</td>';
echo '<td>'.odbc_result($r,"supplier").'</td>';
echo '<td>'.odbc_result($r,"awb_no").'</td>';
echo '<td>'.odbc_result($r,"courier").'</td>';
echo '<td>'.date("Y-m-d",strtotime(odbc_result($r,"req_eta_factory_date"))).'</td>';
echo '<td>'.odbc_result($r,"remarks").'</td>';
echo '<td><input type="text" class="form-control datepicker"  name="eta_dac_date_'.odbc_result($r,"req_no").'" value="'.$eta_dac_date.'"></td>';
echo '<td><select class="form-control" name="doc_status_'.odbc_result($r,"req_no").'"><option value="'.odbc_result($r,"doc_status").'">'.odbc_result($r,"doc_status").'</option><option value=""></option><option value="Received">Received</option></select></td>';
echo '<td><input type="text" class="form-control datepicker" name="doc_receive_data_'.odbc_result($r,"req_no").'" value="'.$doc_receive_data.'"></td>';
echo '<td><input type="text" class="form-control datepicker" name="doc_to_cnf_date_'.odbc_result($r,"req_no").'" value="'.$doc_to_cnf_date.'"></td>';
echo '<td><input type="text" class="form-control datepicker" name="customs_clearance_date_'.odbc_result($r,"req_no").'" value="'.$customs_clearance_date.'"></td>';
echo '<td><input type="text" class="form-control datepicker" name="eta_factory_date_'.odbc_result($r,"req_no").'" value="'.$eta_factory_date.'"></td>';
echo '<td><input type="text" class="form-control datepicker" name="delivery_date_'.odbc_result($r,"req_no").'" value="'.$delivery_date.'"></td>';
echo '<td><textarea style="margin-bottom : 0;" rows="1" class="form-control" name="remarks_2_'.odbc_result($r,"req_no").'">'.odbc_result($r,"remarks_2").'</textarea></td>';

if(odbc_result($r,"isc_status")!="Complete"){
echo '
<td colspan="2">
<a href="home_com.php?m=isc_carrier_delivery_tracker_complete&id='.odbc_result($r,"req_no").'" class="btn btn-info"><i class="fa fa-check"></i>
</a>
</td>';
}else{
echo '<td colspan="2">'.odbc_result($r,"isc_status").'</td>';

}
echo '</tr>';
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
</form>
<script>
$("document").ready(function(){
$("#info_table th").attr("nowrap",true);
$("#info_table td").attr("nowrap",true);
$("#info_form_submit").submit(function (event) {
var r = confirm("Do you want to Save?");
if (r == true) {
var x=$(".chkbox").is("checked");
if(x==false){
//alert("You must have to select atlist one req no.");
//event.preventDefault();  
} else {
return;
}
}
});
$('.chk_boxes').click(function(){
var chk = $(this).attr('checked')?true:false;
$('.chkbox').attr('checked',chk);
});

/*$("#info_table").dataTable({
		fixedHeader: true,
		paging:false,
		
})*/

});
</script>
<?php
}


function isc_carrier_delivery_tracker_edit_submit(){
	include "admin/connection.php";
	$update_user = $_SESSION ['SESS_MEMBER_ID'];

	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		echo '<script>alert("Form Already submited")</script>';
		return false;
	endif;

	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	odbc_autocommit($conn_db, false);
	
	if(empty($_POST['req_no'])){
		echo '<script>alert("You did not select any req no.")</script>';
	}else{
		
		$isc_update_by=$_SESSION["SESS_MEMBER_ID"];
		$isc_update_date=date('Y-m-d H:i:s');
		$reqno=$_POST['req_no'];

		foreach ($reqno as $key => $value) {
		$req_no=$value;
		$doc_status=$_POST["doc_status_".$req_no];
		$remarks_2=$_POST["remarks_2_".$req_no];		

		$update_fields= "doc_status='$doc_status',isc_update_by='$isc_update_by', isc_update_date='$isc_update_date', remarks_2='$remarks_2' ";

		$eta_dac_date=$_POST["eta_dac_date_".$req_no];
		if($eta_dac_date==""){
			$update_fields.=",eta_dac_date=null";
		}else{
			$update_fields.=",eta_dac_date='$eta_dac_date'";
		}
		$doc_receive_data=$_POST["doc_receive_data_".$req_no];
		if($doc_receive_data==""){
			$update_fields.=",doc_receive_data=null";
			}else{
				$update_fields.=",doc_receive_data='$doc_receive_data'";
			}
			$doc_to_cnf_date=$_POST["doc_to_cnf_date_".$req_no];
			if($doc_to_cnf_date==""){
				$update_fields.=",doc_to_cnf_date=null";
			}else{
				$update_fields.=",doc_to_cnf_date='$doc_to_cnf_date'";
			}
			$customs_clearance_date=$_POST["customs_clearance_date_".$req_no];
			if($customs_clearance_date==""){
				$update_fields.=",customs_clearance_date=null";
			}else{
				$update_fields.=",customs_clearance_date='$customs_clearance_date'";
			}
			$eta_factory_date=$_POST["eta_factory_date_".$req_no];
			if($eta_factory_date==""){
				$update_fields.=",eta_factory_date=null";
			}else{
				$update_fields.=",eta_factory_date='$eta_factory_date'";
			}
			$delivery_date=$_POST["delivery_date_".$req_no];
			if($delivery_date==""){
				$update_fields.=",delivery_date=null";
			}else{
				$update_fields.=",delivery_date='$delivery_date'";
			}		

			$sql = "UPDATE tbl_carrier_tracker SET $update_fields WHERE req_no = $req_no; ";			
			odbc_exec($conn_db, $sql);
		}		
		//odbc_exec($conn_db, $sql);

		if(!odbc_error()){
			odbc_commit($conn_db);
			echo '<script>alert("Save Successfully Complete")</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script>alert("Operation Fail")</script>';
		}
	}
	isc_carrier_delivery_tracker_search();
}




































// ISC EDIT


/* 
function isc_carrier_delivery_tracker_edit(){
	include("admin/connection.php");

	$req_no=$_GET["id"];

	$r=odbc_exec($conn_db, "SELECT * FROM tbl_carrier_tracker WHERE req_no=$req_no");


	$department=odbc_result($r,"department");
	$customer=odbc_result($r,"customer");
	$item=odbc_result($r,"item");
	$supplier=odbc_result($r,"supplier");
	$awb_no=odbc_result($r,"awb_no");
	$courier=odbc_result($r,"courier");
	$req_eta_factory_date=odbc_result($r,"req_eta_factory_date");
	if($req_eta_factory_date!="")
		$req_eta_factory_date=date("Y-m-d",strtotime($req_eta_factory_date));
	
	$remarks=odbc_result($r,"remarks");
	$status=odbc_result($r,"status");
	$status_date=odbc_result($r,"status_date");
	$request_by=odbc_result($r,"request_by");
	$request_date=odbc_result($r,"request_date");
	$eta_dac_date=odbc_result($r,"eta_dac_date");
	if($eta_dac_date!="")
		$eta_dac_date=date("Y-m-d",strtotime($eta_dac_date));
	$doc_status=odbc_result($r,"doc_status");
	$doc_receive_data=odbc_result($r,"doc_receive_data");
	if($doc_receive_data!="")
		$doc_receive_data=date("Y-m-d",strtotime($doc_receive_data));
	$doc_to_cnf_date=odbc_result($r,"doc_to_cnf_date");
	if($doc_to_cnf_date!="")
		$doc_to_cnf_date=date("Y-m-d",strtotime($doc_to_cnf_date));
	$customs_clearance_date=odbc_result($r,"customs_clearance_date");
	if($customs_clearance_date!="")
		$customs_clearance_date=date("Y-m-d",strtotime($customs_clearance_date));
	$eta_factory_date=odbc_result($r,"eta_factory_date");
	if($eta_factory_date!="")
		$eta_factory_date=date("Y-m-d",strtotime($eta_factory_date));
	$delivery_date=odbc_result($r,"delivery_date");
	if($delivery_date!="")
		$delivery_date=date("Y-m-d",strtotime($delivery_date));
	$remarks_2=odbc_result($r,"remarks_2");
	$user_id=odbc_result($r,"user_id");


	$d=odbc_exec($conn_db, "SELECT * FROM tbl_carrier_tracker_so WHERE req_no=$req_no");	



	?>

	<form method="POST" action="home_com.php" name="date_trend">
		<input type="hidden" name="sql" value="isc_carrier_delivery_tracker_edit_submit">
		<input type="hidden" name="req_no" value="<?php echo $req_no;?>">
		<input type="hidden" name="user_from_id" value="<?php echo uniqid()?>">
		
		<div class="sidebar">

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
				<li class="text-center"><button class="btn-link btn"><i class="fa fa-save fa-2x"></i></button></li>
					
				<li>
					
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>

		<div class="main-area">
			<div class="table-content">
				<div class="headerbar">
				</div>
				<div class="container-fluid">
					<div class="row-fluid">
						
						<div class="span4">
							<div class="widget">
								<div class="widget-title">
								<h4>Tracking Request Update [<?php echo $req_no;?>]</h4>
								
								</div>
								
								<div class="padded">
									<table  width="100%" class="table table-bordered table-condensed">
										<tr>
											<th>Department</th>
											<td>
												<?php echo $department;?>
											</td>
										</tr>
										<tr>
											<th>Customer</th>
											<td><?php echo $customer;?>
											</td>
										</tr>
										
										<tr>
											<th>Item</th>
											<td>
												<?php echo $item;?>
											</td>
										</tr>

										<tr>
											<th>Supplier</th>
											<td>
												<?php echo $supplier;?>
											</td>
										</tr>

										<tr>
											<th>AWB No</th>
											<td>
												<?php echo $awb_no;?>
											</td>
										</tr>
										

										<tr>
											<th>COURIER</th>
											<td>
												<?php echo $courier;?>
											</td>
										</tr>
										

										<tr>
											<th>Req ETA Factory</th>
											<td><?php echo $req_eta_factory_date;?></td>
										</tr>

										<tr>
											<th>Remarks</th>
											<td>
												<?php echo $remarks;?>
											</td>
										</tr>
										
										
									</table>
									<table>
										<tr>
											<th>Shop Order(s)</th>
											<th></th>
										</tr>
									<?php
											while (odbc_fetch_row($d)) {
											echo	'<tr><td></td><td>'.odbc_result($d, "shop_order_no").'</td>
											</tr>';
											}
										?>
									</table>

								</div>
							</div>
						</div>
					

						<div class="span8">
							<div class="widget">
								<div class="widget-title">
								<h4>ISC</h4>
								
								</div>
								
								<div class="padded">
									<table width="100%">
										<tr>
											<th>ETA DAC</th>
											<td>
												<input type="text" class="form-control datepicker" id="eta_dac_date" name="eta_dac_date" value="<?php echo $eta_dac_date; ?>">
											</td>
											<th>DOC Status</th>
											<td>
												<select class="form-control" name="doc_status">
													<option><?php echo $doc_status; ?></option>
													<option></option>
													<option>Received</option>
												</select>
											</td>
										</tr>
										<tr>
											<th>DOC Receive</th>
											<td>
												<input type="text" class="form-control datepicker" name="doc_receive_data"  value="<?php echo $doc_receive_data; ?>">
											</td>
											<th>DOC To CNF</th>
											<td>
												<input type="text" class="form-control datepicker" name="doc_to_cnf_date"  value="<?php echo $doc_to_cnf_date; ?>">
											</td>
										</tr>
										<tr>
											<th>Customs Clearance</th>
											<td>
												<input type="text" class="form-control datepicker" name="customs_clearance_date"  value="<?php echo $customs_clearance_date; ?>">
											</td>
											<th>ETA Factory</th>
											<td>
												<input type="text" class="form-control datepicker" name="eta_factory_date"  value="<?php echo $eta_factory_date; ?>">
											</td>
										</tr>
										<tr>
											<th>Delivery Date</th>
											<td>
												<input type="text" class="form-control datepicker" name="delivery_date"  value="<?php echo $delivery_date; ?>">
											</td>
										</tr>
										<tr>
											<th>Remarks</th>
											<td colspan="3">
												<textarea rows="3" class="form-control" name="remarks_2"><?php echo $remarks_2; ?></textarea>
											</td>
										</tr>
									</table>
								</div>
							</div>
						</div>


							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	</form>




					<script type="text/javascript">
						$("document").ready(function(){

							    	$.ajax({
							                url: 'costing/cost_sheet.php',
							                type: "GET",
							                data: { token: 'get_customer_name_list'},
							                
							                success: function (result) {
							                	var obj=$.parseJSON(result);
							                
							                	autocomplete(document.getElementById("customer"), obj);
							                	
							                }
							        });
									
							    $("body").on("keydown","#SO",function(){

							    	var shop_order_no=$("#SO").val();
									$.ajax({
							                url: 'costing/cost_sheet.php',
							                type: "GET",
							                data: { token: 'get_shop_order_list',shop_order_no:shop_order_no},
							                
							                success: function (result) {
							                	var obj=$.parseJSON(result);
							                
							                	autocomplete(document.getElementById("SO"), obj);
							                	
							                }
							        });
							    });

							$("body").on("click",".so_add_btn",function(){

								var so=$("#SO").val();
								if(so==""){
									alert("Shop Order Can not be blank");
									return false;
								}else{

									var row='<tr><td><input type="hidden" '
									+ 'name="shop_order_no[]" value="'+so+'" class="shop_order_no">'+so+'</td>'
									+ '<td><button class button type="button" class="remove_so"><i class="fa fa-minus"></i></button></td>'
									+'</tr>';

									if(duplicate_chk(so)==true){
										alert("Shop Order "+ so +" already exists.");
									}else{

										$("#shop_orders").append(row);

										$("#SO").val("");

									}

								}
							})

							function duplicate_chk(so){
								var x=false;
								$(".shop_order_no").each(function(){
									if($(this).val()==so){
										x=true;
										
									}
								})

								return x;

							}
						
						});

				</script>

<?php

} */

/* function isc_carrier_delivery_tracker_edit_submit(){



	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$req_no=$_POST["req_no"];
		$doc_status=$_POST["doc_status"];
		$remarks_2=$_POST["remarks_2"];

		$isc_update_by=$_SESSION["SESS_MEMBER_ID"];
		$isc_update_date=date("Y-m-d");

		$update_fields= "doc_status='$doc_status',isc_update_by='$isc_update_by', isc_update_date='$isc_update_date', remarks_2='$remarks_2' ";


		$eta_dac_date=$_POST["eta_dac_date"];
		if($eta_dac_date==""){
			$update_fields.=",eta_dac_date=null";
		}else{
			$update_fields.=",eta_dac_date='$eta_dac_date'";
		}
		$doc_receive_data=$_POST["doc_receive_data"];
		if($doc_receive_data==""){
			$update_fields.=",doc_receive_data=null";
		}else{
			$update_fields.=",doc_receive_data='$doc_receive_data'";
		}
		$doc_to_cnf_date=$_POST["doc_to_cnf_date"];
		if($doc_to_cnf_date==""){
			$update_fields.=",doc_to_cnf_date=null";
		}else{
			$update_fields.=",doc_to_cnf_date='$doc_to_cnf_date'";
		}

		$customs_clearance_date=$_POST["customs_clearance_date"];
		if($customs_clearance_date==""){
			$update_fields.=",customs_clearance_date=null";
		}else{
			$update_fields.=",customs_clearance_date='$customs_clearance_date'";
		}
		$eta_factory_date=$_POST["eta_factory_date"];
		if($eta_factory_date==""){
			$update_fields.=",eta_factory_date=null";
		}else{
			$update_fields.=",eta_factory_date='$eta_factory_date'";
		}
		$delivery_date=$_POST["delivery_date"];
		if($delivery_date==""){
			$update_fields.=",delivery_date=null";
		}else{
			$update_fields.=",delivery_date='$delivery_date'";
		}

		

		$sql="UPDATE tbl_carrier_tracker
			SET $update_fields
			WHERE req_no=$req_no";
		
		odbc_exec($conn_db, $sql);


		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script>alert("Update Successfully.")</script>';
		}else{
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);

} */


function isc_carrier_delivery_tracker_complete(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		$req_no=$_GET["id"];
		$user_id=$_SESSION["SESS_MEMBER_ID"];

	 $sql="UPDATE tbl_carrier_tracker SET isc_status='Complete',isc_status_date=GETDATE(), isc_update_by='$user_id' WHERE req_no=$req_no";

		odbc_exec($conn_db, $sql);

		if(!odbc_error()){
			odbc_commit($conn_db);
			message("Tracking Request ".$req_no." has been Complete.");
		}else{
			odbc_rollback($conn_db);
		}
		odbc_close($conn_db);


}