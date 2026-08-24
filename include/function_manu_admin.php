<?php
function menu_create_form(){
include('admin/connection.php');
$sql = "SELECT * FROM tbl_menu";
$rs = odbc_exec($conn_db, $sql);
if (!$rs) {
	exit("Error in SQL" . $rs);
}
$count = odbc_num_rows($rs);
?>	
<div class="sidebar">
	<ul>	
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>CREATE NEW MENU</h4>
			</div>
		</div>
		<div class="row-fluid">
			<div class="padded">
				<form id="new_menu_entry" method="POST" action="home.php" name="new_menu_entry">
					<input type="hidden"  name="sql" value="new_menu_entry">
					<input type="hidden"  name="action" value="save_new_menu_entry">
					<input type="hidden"  name="new_menu_entry_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
					<div class="col-sm-4">
						<div class="widget">
							<div class="widget-title">
							ADD NEW MENU FORM
							</div>
							<table>
								<tr>
									<td>
										<div class="row-fluid">
											<table>
												<tr>
													<td>&nbsp;</td>
													<td>&nbsp;</td>
													<td>&nbsp;</td>
												</tr>
												<tr>
													<td>Menu Name</td>
													<td>&nbsp; : &nbsp;</td>
													<td><input type="text" name="menu_label" class="form-control" required="required" ></td>
												</tr>
												<tr>
													<td>Menu URL Path</td>
													<td>&nbsp; : &nbsp;</td>
													<td><input type="text" name="menu_url" class="form-control" required="required" ></td>
												</tr>
												<tr>
													<td>Parent Menu</td>
													<td>&nbsp; : &nbsp;</td>
													<td>
														<select class="" name="parent_menu_id" required="required" >
														<option value="0" selected="selected">None</option>
														<?php
														while (odbc_fetch_row($rs)) {
															$sl = odbc_result($rs, "id");
															$menu_name = odbc_result($rs, "label");

															echo '<option value="' .$sl. '">' . $menu_name . '</option>';
														}
														?>
														</select>
													</td>
												</tr>
												<tr>
													<td>Status</td>
													<td>&nbsp; : &nbsp;</td>
													<td>
														<select class="" name="menu_status" required="required" >
															<option></option>
															<option value="Active">Active</option>
															<option value="Inactive">Inactive</option>
														</select>
													</td>
												</tr>
											</table >
										</div>
									</td>
								</tr>
								<tr>
									<td><div class="pull-left"><button class="btn btn-primary" type="submit">Create</button></div></td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
							</table>
						</div>
					</div>
				<div class="col-sm-8">
					<div class="widget">
						<div class="widget-title">
						USERS LIST
						</div>
						<div class="row-fluid">
							<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-4">
								<thead>
									<tr>
										<th>Level</th>
										<th>Access</th>
										<th>User ID</th>
										<th>Area</th>
										<th>User Name</th>
										<th>Email</th>
									</tr>
								</thead>
								<tbody>
								<?php
								$sqlu = "SELECT * FROM tbl_user";
								$rsu = odbc_exec($conn_db, $sqlu);
								if (!$rsu) {
									exit("Error in SQL" . $rsu);
								}
								$countu = odbc_num_rows($rsu);
								while (odbc_fetch_row($rsu)) {
									$sl = odbc_result($rsu, "sl");
									$user_id = odbc_result($rsu, "user_id");
									$user_name = odbc_result($rsu, "user_name");
									$user_email = odbc_result($rsu, "user_email");
									$user_level = odbc_result($rsu, "user_level");
									$user_area = odbc_result($rsu, "user_area");
									echo '<tr><td>' . $user_level;
									echo '</td><td><input type="checkbox" name="access_status[]" value="'.$user_id.'">';
									echo '</td><td>' . $user_id;
									echo '</td><td>' . $user_area;
									echo '</td><td>' . $user_name;
									echo '</td><td>' . $user_email;
									echo '</td></tr>';
								}
								echo '</tbody></table>';
								?>		
						</div>		
					</div>		
				</div>
			</form>
			</div>
		</div>		
	</div>
</div>			
<?php
}
function menu_create_form_submit(){
	include('admin/connection.php');
	/* echo '<pre>';
	print_r($_POST);
	echo '</pre>'; */
	$menu_name = $_POST['menu_label'];
	$url_link = $_POST['menu_url'];
	$parent_id = $_POST['parent_menu_id'];
	$menu_sort = '0';
	$entry_date = date("Y-m-d");
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	//$menu_status = $_POST['menu_status'];
	$sqls = "SELECT * FROM tbl_menu WHERE link = " . "'$url_link'";
	$rss = odbc_exec($conn_db, $sqls);
	if (!$rss) {
		exit("Error in SQL" . $rss);
	}
	$count = odbc_num_rows($rss);
	if($count == 0){
		$sql = "INSERT INTO [tbl_menu] ([label],[link],[parent],[sort],[user_id],[entry_date]) VALUES('$menu_name','$url_link','$parent_id','$menu_sort','$user_id','$entry_date')";
		odbc_exec($conn_db, $sql);
	} else {
		if($url_link == '#'){
			$sql = "INSERT INTO [tbl_menu] ([label],[link],[parent],[sort],[user_id],[entry_date]) VALUES('$menu_name','$url_link','$parent_id','$menu_sort','$user_id','$entry_date')";
			odbc_exec($conn_db, $sql);
		}
	}
	$menu_id=ReturnFieldValue("tbl_menu","","max(id)");
	$entry_date =  date("Y-m-d");
	
	
$size_arr = '';
if(!empty($_POST['access_status'])){
$size_arr = sizeof($_POST['access_status']);


}


	
	for ($i=0; $i<$size_arr; $i++) {
		
		
echo $size_arr;

		$sql1 = "INSERT INTO [tbl_menu_previlize] ([user_id],[menu],[entry_date]) VALUES ('".$_POST['access_status'][$i]."','".$menu_id."','".$entry_date."');";
		odbc_exec($conn_db, $sql1);
	}
}
?>

<?php
function menu_edit_list(){
?>	
<div class="sidebar">
	<ul>	
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>EDIT MENU</h4>
			</div>
		</div>
		<div class="row-fluid">
			<div class="padded">
				<div class="col-sm-12">
					<div class="widget">
						<div class="widget-title">
						MENU LIST
						</div>
						<div class="row-fluid">
							<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-1">
								<thead>
									<tr>
										<th>Menu Name</th>
										<th>Parent Menu</th>
										<th>Link</th>
										<th>User id</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody>
								<?php
								include('admin/connection.php');
								$sql = "SELECT * FROM tbl_menu";
								$rs = odbc_exec($conn_db, $sql);
								if (!$rs) {
									exit("Error in SQL" . $rs);
								}
								$count = odbc_num_rows($rs);
								while (odbc_fetch_row($rs)) {
								$sl = odbc_result($rs, "id");
								$menu_name = odbc_result($rs, "label");
								$url_link = odbc_result($rs, "link");
								$parent_id = odbc_result($rs, "parent");
								$menu_sort = odbc_result($rs, "sort");
								$user_id = odbc_result($rs, "user_id");
								$entry_date = odbc_result($rs, "entry_date");
								echo '<tr><td>' . $menu_name;
								echo '</td><td>';
								$sqlper = "SELECT * FROM tbl_menu WHERE id = " . "'$parent_id'";
								$rsper = odbc_exec($conn_db, $sqlper);
								$result = odbc_fetch_row($rsper);
								$prent_menu_name = odbc_result($rsper, "label");
								echo $prent_menu_name;
								echo '</td><td>' . $url_link;
								echo '</td><td>' . $user_id;
								echo '</td><td><form method="POST" action="home.php" name="menu_edit_entry_form"><input type="hidden" name="sql" value="menu_edit_entry" ><input type="hidden" name="sl" value="' . $sl . '"><input type="submit" name="submit" value="Edit"></form></td></tr>';
								}
								echo '</tbody></table>';
								?>		
						</div>		
					</div>		
				</div>		
			</div>
		</div>		
	</div>
</div>			
<?php
}
function menu_edit_form_submit(){
	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	$sl = $_POST['sl'];
	$sql = "SELECT * FROM tbl_menu WHERE id=$sl";
	$rs = odbc_exec($conn_db, $sql);
	if (!$rs) {
		exit("Error in SQL" . $rs);
	}
	$count = odbc_num_rows($rs);
	?>
	<div class="sidebar">
		<ul>	
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;">
					<h4>EDIT MENU</h4>
				</div>
			</div>
			<div class="row-fluid">
				<div class="padded">
					<form id="menu_edit_entry_update" method="POST" action="home.php" name="menu_edit_entry_update">
						<input type="hidden"  name="sql" value="menu_edit_entry_update">
						<input type="hidden"  name="action" value="save_edit_menu_entry">
						<input type="hidden"  name="edit_menu_entry_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
						<div class="col-sm-4">
							<div class="widget">
								<div class="widget-title">
								EDIT MENU FORM
								</div>
								<?php
								while (odbc_fetch_row($rs)) {
									$sl = odbc_result($rs, "id");
									$menu_name = odbc_result($rs, "label");
									$url_link = odbc_result($rs, "link");
									$parent_id = odbc_result($rs, "parent");
									$menu_sort = odbc_result($rs, "sort");
									//$menu_status = odbc_result($rs, "label");
									$entry_date = date("Y-m-d");
									$user_id = $_SESSION['SESS_MEMBER_ID'];
									?>
									<table>
										<tr>
											<td>
												<div class="row-fluid">
													<table>
														<tr>
															<td>&nbsp;</td>
															<td>&nbsp;</td>
															<td>&nbsp;</td>
														</tr>
														<tr>
															<td>Menu Name</td>
															<td>&nbsp; : &nbsp;</td>
															<td><input type="text" name="menu_label" class="form-control" required="required" value="<?php echo $menu_name; ?>" ></td>
														</tr>
														<tr>
															<td>Menu URL Path</td>
															<td>&nbsp; : &nbsp;</td>
															<td><input type="text" name="menu_url" class="form-control" required="required" value="<?php echo $url_link; ?>"></td>
														</tr>
														<tr>
															<td>Parent Menu</td>
															<td>&nbsp; : &nbsp;</td>
															<td>
																<select class="" name="parent_menu_id" required="required" >
																
																<?php
																echo '<option value="0">None</option>';
																$sql1 = "SELECT * FROM tbl_menu";
																$rs1 = odbc_exec($conn_db, $sql1);
																if (!$rs1) {
																	exit("Error in SQL" . $rs1);
																}
																$count1 = odbc_num_rows($rs1);
																while (odbc_fetch_row($rs1)) {
																	$sl1 = odbc_result($rs1, "id");
																	$menu_name1 = odbc_result($rs1, "label");
																	
																	if ($sl1 > 0){
																	echo '<option ';
																	if ($parent_id == $sl1){echo "selected"; }
																	echo ' value="' .$sl1. '">' . $menu_name1 . '</option>';
																	}
																}
																?>
																</select>
															</td>
														</tr>
														<tr>
															<td>Status</td>
															<td>&nbsp; : &nbsp;</td>
															<td>
																<select class="" name="menu_status" required="required" >
																	<option></option>
																	<option value="Active">Active</option>
																	<option value="Inactive">Inactive</option>
																</select>
															</td>
														</tr>
													</table >
												</div>
											</td>
										</tr>
										<tr>
											<td><div class="pull-left"><button class="btn btn-primary" type="submit">Update</button>
											<input type="hidden" name="menu_id" value="<?php echo $sl; ?>">
											</div></td>
										</tr>
										<tr>
											<td>&nbsp;</td>
										</tr>
									</table>
								<?php } ?>
							</div>
						</div>
					</form>
				</div>
			</div>		
		</div>
	</div>	
	<?php }
	function menu_edit_entry_update() {
		include('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);
		$action = $_POST['action'];
		$id = $_POST['menu_id'];
		$menu_label = $_POST['menu_label'];
		$menu_url = $_POST['menu_url'];
		$parent_menu_id = $_POST['parent_menu_id'];
		$menu_sort = '0';
		$user_id = $_SESSION['SESS_MEMBER_ID'];
		$entry_date = DATE("Y-m-d");
		$menu_status = $_POST['menu_status'];
		
		if (isset($action) && $action == 'save_edit_menu_entry') {
			$sql = "UPDATE tbl_menu 
			SET
			label = '$menu_label'
			, link = '$menu_url'
			, parent = '$parent_menu_id'
			, sort = '$menu_sort'
			, user_id = '$user_id'
			, entry_date = '$entry_date'
			WHERE id = $id";
			odbc_exec($conn_db, $sql);
			if (!odbc_error()) {
				odbc_commit($conn_db);
			} else
				odbc_rollback($conn_db);
			odbc_close($conn_db);
		}
	}
	?>
<?php function menu_delete_list(){ ?>	
	<div class="sidebar">
		<ul>	
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;">
					<h4>DELETE MENU</h4>
				</div>
			</div>
			<div class="row-fluid">
				<div class="padded">
					<div class="col-sm-12">
						<div class="widget">
							<div class="widget-title">
							MENU LIST
							</div>
							<div class="row-fluid">
								<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-1">
									<thead>
										<tr>
											<th>Name</th>
											<th>Parent</th>
											<th>Link</th>
											<th>User id</th>
											<th>Status</th>
										</tr>
									</thead>
									<tbody>
									<?php
									include('admin/connection.php');
									$sql = "SELECT * FROM tbl_menu";
									$rs = odbc_exec($conn_db, $sql);
									if (!$rs) {
										exit("Error in SQL" . $rs);
									}
									$count = odbc_num_rows($rs);
									while (odbc_fetch_row($rs)) {
										$sl = odbc_result($rs, "id");
										$menu_name = odbc_result($rs, "label");
										$url_link = odbc_result($rs, "link");
										$parent_id = odbc_result($rs, "parent");
										$menu_sort = odbc_result($rs, "sort");
										$user_id = odbc_result($rs, "user_id");
										$entry_date = odbc_result($rs, "entry_date");
										echo '<tr><td>' . $menu_name;
										echo '</td><td>';
										$sqlper = "SELECT * FROM tbl_menu WHERE id = " . "'$parent_id'";
										$rsper = odbc_exec($conn_db, $sqlper);
										$result = odbc_fetch_row($rsper);
										$prent_menu_name = odbc_result($rsper, "label");
										echo $prent_menu_name;
										echo '</td><td>' . $url_link;
										echo '</td><td>' . $user_id;
										echo '</td><td><form method="POST" action="home.php" name="menu_delete_from_list"><input type="hidden" name="sql" value="menu_delete_from_list" ><input type="hidden" name="action" value="menu_delete_from_lists"><input type="hidden" name="sl" value="' . $sl . '"><input type="submit" name="submit" value="Delete"></form></td></tr>';
									}
									echo '</tbody></table>';
									?>		
							</div>		
						</div>		
					</div>		
				</div>
			</div>		
		</div>
	</div>			
	<?php
}
function menu_delete_from_list() {
	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	$action = $_POST['action'];
	$status = $_POST['submit'];
	$id = $_POST['sl'];
	if (isset($action) && $action == 'menu_delete_from_lists' && $status == 'Delete') {
		$sql = "DELETE FROM tbl_menu WHERE id = $id";
		odbc_exec($conn_db, $sql);
		$sql1 = "DELETE FROM tbl_menu_previlize WHERE menu = $id";
		odbc_exec($conn_db, $sql1);
		if (!odbc_error()) {
			odbc_commit($conn_db);
		} else
			odbc_rollback($conn_db);
		odbc_close($conn_db);
	}
}
?>