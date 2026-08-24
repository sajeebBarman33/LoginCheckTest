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

.modal-dialog {
	margin: 30px auto;
	width: 532px;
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

.modal {
	bottom: 0px;
	overflow: auto;
}

.modal-content {
	box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
}

.modal-content {
	background-clip: padding-box;
	background-color: #fff;
	border: 1px solid rgba(0, 0, 0, 0.2);
	border-radius: 6px;
	box-shadow: 0 3px 9px rgba(0, 0, 0, 0.5);
	outline: 0 none;
	position: relative;
	width: 530px;
	margin: 35px 0 0;
}
</style>
<form method="POST" action="ib_inspection_save"
	enctype="multipart/form-data">
	<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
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
					<h4>INSPECTION ENTRY FORM</h4>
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
									id="shop_order_no" required> <input type="hidden"
									name="order_id" id="order_id">
								<div class="input-group-btn">
									<a href="#" class="btn btn-default" id="shop_order_search"><i
										class="fa fa-search"></i></a>
								</div>
							</div>
						</div>
						<div class="panel-footer" id="shop_order_dtls">SHOP ORDER DETAILS
						</div>
					</div>
				</div>
				<div class="col-md-9 hidden" id="check_area">
					<div class="widget">
						<div class="widget-title">
							<table>
								<tr>
									<th style="width: 15%">DATE</th>
									<td style="width: 20%">: <input type="text" name="insp_date"
										class="datepicker form-control input-medium"></td>
									<td style="width: 25%"><input type="file" name="main_image"></td>
									<td style="width: 20%" rowspan=2><img class="psl_shoe_img"
										src="<?php echo base_url(); ?>assets/img/image_not_available.png"
										id="img_0" alt="image" style="height: 100px; width: auto;"> <input
										type="hidden" name="image_0" value="" id="image_0"></td>
									<td style="width: 20%" rowspan=2>
										<div id="not_ok_status"></div>
									</td>
								</tr>
								<tr>
									<th>INSPECT QTY</th>
									<td>: <input type="text" name="insp_qty"
										class="form-control  input-medium"></td>
									<td><span class="btn btn-default take_image" id="0"><i
											class="fa fa-camera"></i></span></td>
								</tr>
							</table>

						</div>
						<div class="padded">

							<ul class="nav nav-tabs" role="tablist">
						
						<?php
						$cats = 0;
						foreach ( $check_cat as $cat ) :
							$cats ++;
							?>
						<li><a href="javascript:void(0)" class="tablinks"
									onclick="openCategory(event, 'Category_<?php echo $cat->cat_id; ?>')"
									id="defaultOpen"><?php echo $cat->cat_name; ?></a></li>
						<?php
						endforeach
						;
						?>
						
						</ul>
							<div class="tab-content">	
		<?php
		for($i = 1; $i <= $cats; $i ++) {
			?>
				<div id="Category_<?php echo $i;?>" class="tabcontent tab-content">
									<div class="row">
				<?php
			$x = 1;
			foreach ( $check_list as $list ) :
				if ($list->cat_id == $i) {
					?>
						<div class="col-md-3">
											<div class="panel panel-success">
												<div class="panel-heading">
													<input type="hidden" name="sl[]"
														value="<?php echo $list->sl; ?>"><?php echo $list->sl; ?>
								<input type="hidden"
														name="checking_area_<?php echo $list->sl; ?>"
														value="<?php echo $list->checking_area; ?>"><?php echo $list->checking_area; ?>
				<input type="hidden" name="cat_id_<?php echo $list->sl; ?>"
														value="<?php echo $list->cat_id; ?>"> <input type="hidden"
														name="cat_name_<?php echo $list->sl; ?>"
														value="<?php echo $list->cat_name; ?>">
												</div>
												<div class="panel-body">
													<select class='ib_obs_status form-control'
														name="status_<?php echo $list->sl; ?>">
														<option value="OK">OK</option>
														<option value="NOT OK">NOT OK</option>
													</select> <input type="text" class="form-control"
														name="remarks_<?php echo $list->sl; ?>"> <input
														type="file" name="File_<?php echo $list->sl; ?>"> <img
														src="<?php echo base_url(); ?>assets/img/image_not_available.png"
														style="height: 100px; width: auto"
														id="img_<?php echo $list->sl; ?>" /> <input type="hidden"
														name="image_<?php echo $list->sl; ?>" value=""
														id="image_<?php echo $list->sl; ?>"> <span
														class="btn btn-default take_image"
														id="<?php echo $list->sl; ?>"><i class="fa fa-camera"></i></span>
												</div>
											</div>
										</div>
						
					<?php
				}
			endforeach
			;
			?>
				</div>
								</div>
				<?php
		}
		?>			
		</div>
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
						<br />
						<div class="panel-cust_dtls" id="shop_order_cust_dtls"></div>

						<!-- <table class="table table-bordered">
                                <tr class="vcenter center alert alert-info">
                                    <td>Date<input type="text" name="insp_date" class="datepicker input-medium"></td>
                                    <td>Insp. Qty <input type="number" name="insp_qty" class="input-mini"></td>
                                </tr>
                            </table>
                            <table width="100%" class="table">
                                <tbody>    
                                    <?php //foreach ($check_list as $list): ?>
                                        <tr>
                                            <td><span class='badge'>
                                                        <input type="hidden" name="sl[]" value="<?php //echo $list->sl; ?>">
                                                    <?php //echo $list->sl; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <input type="hidden" name="checking_area_<?php //echo $list->sl; ?>" value="<?php //echo $list->checking_area; ?>">
                                                <?php //echo $list->checking_area; ?>
                                            </td>
                                            <td>
                                                <select class='ib_obs_status' name="status_<?php //echo $list->sl; ?>">
                                                    <option value="OK">OK</option>
                                                    <option value="NOT OK">NOT OK</option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="remarks_<?php //echo $list->sl; ?>"></td>
                                            <td><input type="file" name="File_<?php //echo $list->sl; ?>"></td>
                                        </tr>
                                    <?php //endforeach; ?>
                                </tbody>
                            </table>-->
					</div>
				</div>
			</div>
		</div>
	</div>

</form>
