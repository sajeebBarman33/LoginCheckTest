<style>
/* mojjammal */
ul.tab {
	list-style-type: none;
	margin: 0;
	padding: 0;
	overflow: hidden;
	border: 1px solid #ccc;
	background-color: #f1f1f1;
}

ul.tab li {
	float: left;
}

ul.tab li a {
	display: inline-block;
	text-align: center;
	padding: 10px 10px;
	text-decoration: none;
	transition: 0.3s;
	color: #333333;
	font-family: sans-serif;
	font-size: 12px;
	text-transform: uppercase;
	font-weight: bold;
}

ul.tab li a:hover {
	background-color: #ddd;
}

ul.tab li a:focus, .active {
	background-color: #ccc;
}

.tabcontent {
	display: none;
	padding: 6px 12px;
	border: 1px solid #ccc;
	border-top: none;
}

.table-cat-tab {
	margin: 0 0 1px;
	width: 100%;
}
</style>
<?php
/* mojjammal */
$master = $observation ['master'] [0];
$ib_observation = $observation ['ib_observation'];
?>
<form method="POST"
	action="<?php echo base_url();?>inspection/ib_observation/ib_inspection_update"
	enctype="multipart/form-data">
	<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" /> <input
		type="hidden" name="insp_id" value="<?php echo $master['insp_id']; ?>" />
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="<?php echo base_url(); ?>images/dashboard24x24.png"
					title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt=""
					src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>
			<li><a id="aa"><button type="submit" value="Save">
						<i class="fa fa-save fa-2x"></i>
					</button></a></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding: 1px;">
					<h4>INSPECTION UPDATE FORM</h4>
				</div>
			</div>
			<div class="row-fluid">
				<div class="col-md-3">
					<div class="widget panel-primary">
						<div class="widget-title">
							<h4>SHOP ORDER</h4>
						</div>
						<div class="panel-body">
							<div class="input-group">
								<input type="text" class="form-control"
									placeholder="Shop Order No" name="shop_order_no"
									id="shop_order_no"
									value="<?php echo $master['shop_order_no']; ?>" required>
								<div class="input-group-btn">
									<a href="#" class="btn btn-default" id="shop_order_search"><i
										class="fa fa-search"></i></a>
								</div>
							</div>
						</div>
						<div class="panel-footer" id="shop_order_dtls">
							<table class="table">
								<tbody>
									<tr>
										<td><input name="order_id"
											value="<?php echo $master['order_id']; ?>" type="hidden"> <strong>ORDER
												ID</strong></td>
										<td><?php echo $master['order_id']; ?></td>
									</tr>

									<tr>
										<td><strong>CUSTOMER</strong></td>
										<td><?php echo $master['cust_name']; ?></td>
									</tr>

									<tr>
										<td><strong>PO</strong></td>
										<td><?php echo $master['cust_po_no']; ?></td>
									</tr>
									<tr>
										<td><strong>LAST</strong></td>
										<td><?php echo $master['last']; ?></td>
									</tr>
									<tr>
										<td><strong>APEX SALES PART</strong></td>
										<td><?php echo $master['apex_sales_part']; ?></td>
									</tr>
									<tr>
										<td><strong>CUST ITEM NO</strong></td>
										<td><?php echo $master['cust_item_no']; ?></td>
									</tr>
									<tr>
										<td><strong>UPPER LEATHER 1</strong></td>
										<td><?php echo $master['upper_leather_1']; ?></td>
									</tr>
									<tr>
										<td><strong>LINING</strong></td>
										<td><?php echo $master['lining']; ?></td>
									</tr>
									<tr>
										<td><strong>CD DATE</strong></td>
										<td><?php echo date('Y-M-d',strtotime($master['cd_date'])); ?></td>
									</tr>
									<tr></tr>
									<tr>
										<td><strong>PD DATE</strong></td>
										<td><?php echo $master['insp_id']; ?></td>
									</tr>
									<tr>
										<td><strong>QUANTITY</strong></td>
										<td><?php echo $master['totalqty']; ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-9" id="check_area">
					<div class="widget">
						<table class="table table-cat-tab" style="margin: 0 0 20px">
							<tr class="vcenter center alert alert-info">
								<td width="25%">Date<input type="text" name="insp_date"
									class="datepicker input-medium"
									value="<?php echo date("Y-m-d",strtotime($master['insp_date']))?>"></td>
								<td width="25%">Insp. Qty <input type="number" step="any"
									name="insp_qty" class="input-mini"
									value="<?php echo $master['insp_qty']?>"></td>
									<td><input type="file" name="main_image"></td>
								<td width="20%" valign="top" align="right"><img
									class="psl_shoe_img"
									src="<?php echo base_url(); ?><?php if($master['main_img'] != '') {echo $master['main_img'];} else {echo 'assets/img/image_not_available.png';}?>"
									alt="image" style="height:100px" ></td>
							</tr>
						</table>
						<ul class="tab">
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_1')" id="defaultOpen">Visual
									Apperance (Quality)</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_2')">Sock Information</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_3')">Shoe Box (Exterior)</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_4')">Shoe Box (Interior)</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_5')">Hangtag</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_6')">Pictogram</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_7')">Master Carton
									Information</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_8')">Country of Origin</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_9')">Customer Article</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_11')">Technical</a></li>
							<li><a href="javascript:void(0)" class="tablinks"
								onclick="openCategory(event, 'Category_10')">Others</a></li>
						</ul>
						<div id="Category_1" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 1) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="30%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
										<!-- <td width="5%">
													<div class="input-group-btn">
					                                    <a href="#" class="btn btn-default" id="sample__problem_image"><i class="fa fa-image"></i></a>
					                                </div>
												</td>-->
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_2" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 2) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_3" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 3) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_4" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 4) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_5" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 5) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_6" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 6) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_7" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 7) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_8" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 8) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_9" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 9) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_10" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 10) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						<div id="Category_11" class="tabcontent">
								<?php
								foreach ( $ib_observation as $list ) :
									if ($list ['cat_id'] == 11) {
										?>
									<table class="table table-cat-tab">
								<tbody>
									<tr
										class="<?php if($list['status']=='NOT OK') echo "alert alert-danger"; ?>">
										<td width="5%"><span class='badge'><input type="hidden"
												name="sl[]" value="<?php echo $list['sl']; ?>"><?php echo $list['sl']; ?></span></td>
										<td width="25%"><input type="hidden"
											name="checking_area_<?php echo $list['sl']; ?>"
											value="<?php echo $list['checking_area']; ?>"><?php echo $list['checking_area']; ?>
													<input type="hidden"
											name="cat_id_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_id']; ?>"> <input type="hidden"
											name="cat_name_<?php echo $list['sl']; ?>"
											value="<?php echo $list['cat_name']; ?>"></td>
										<td width="25%"><select style="margin-bottom: 0px;"
											class='ib_obs_status'
											name="status_<?php echo $list['sl']; ?>">
												<option value="OK">OK</option>
												<option value="NOT OK"
													<?php if($list['status']=='NOT OK') echo "selected"; ?>>NOT
													OK</option>
										</select></td>
										<td width="25%"><input style="margin-bottom: 0px;" type="text"
											name="remarks_<?php echo $list['sl']; ?>"
											value="<?php echo $list['remarks']; ?>"></td>
										<td width="10%">
													<?php
										
$path = base_url () . $list ["file_path"];
										if (trim ( $list ["file_path"] ) != "") {
											echo '<a href="' . $path . '">Link File</a>';
										}
										?>
													<input style="margin-bottom: 0px;" type="hidden"
											name="file_path_<?php echo $list['sl']; ?>"
											value="<?php echo trim($list["file_path"]);?>"> <input
											style="margin-bottom: 0px;" type="file"
											name="File_<?php echo $list['sl']; ?>">
										</td>
									</tr>
								</tbody>
							</table>
									<?php
									}
								endforeach
								;
								?>
							</div>
						
						<script>
							function openCategory(evt, categoryName) {
							    var i, tabcontent, tablinks;
							    tabcontent = document.getElementsByClassName("tabcontent");
							    for (i = 0; i < tabcontent.length; i++) {
							        tabcontent[i].style.display = "none";
							    }
							    tablinks = document.getElementsByClassName("tablinks");
							    for (i = 0; i < tablinks.length; i++) {
							        tablinks[i].className = tablinks[i].className.replace(" active", "");
							    }
							    document.getElementById(categoryName).style.display = "block";
							    evt.currentTarget.className += " active";
							}
							
							// Get the element with id="defaultOpen" and click on it
							document.getElementById("defaultOpen").click();
							</script>
						<!-- <br />
							<div class="panel-cust_dtls" id="shop_order_cust_dtls">
							
							</div>-->
					</div>
				</div>
			</div>
		</div>
	</div>
</form>