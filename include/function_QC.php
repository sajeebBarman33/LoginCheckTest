


	<?php
	
	/* QC Basic Setup */
	function qc_defect_group_form() {
		?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="row">
				<div class="span3">
					<div class="widget">
						<div class="widget-title">DEFECT GROUP ENTRY FROM</div>
						<div class="padded">
							<form method="POST" action="home.php">
								<input type="hidden" name="sql"
									value="qc_defect_group_form_submit"> <input type="hidden"
									name="user_from_id"
									value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
								<label for="comp_code">Code :</label><input Type="text"
									name="comp_code" /> <label for="comp_description">Description :</label><input
									Type="text" name="comp_description" />
								<button type="submit">Save</button>
							</form>
						</div>
					</div>
				</div>
					
					<?php qc_defect_group_list(); ?>
					
					
				</div>
		</div>
	</div>
</div>

<?php
	}
	function qc_defect_group_form_submit() {
		include ('admin/connection.php');
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
			endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		if (isset ( $_POST ['comp_code'] ) && isset ( $_POST ['comp_description'] )) {
			
			$code = strtoupper ( $_POST ['comp_code'] );
			$description = strtoupper ( $_POST ['comp_description'] );
			
			$SQL_str = "INSERT INTO [tbl_qc_defect_group] ([code],[Description])
					VALUES('$code','$description')
			";
			
			odbc_exec ( $conn_db, $SQL_str );
		}
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
	function qc_defect_group_list() {
		?>

<div class="span8">
	<div class="widget">
		<div class="widget-title">DEFECT GROUP LIST</div>
		<div class="padded">
								
								<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT * FROM tbl_qc_defect_group";
		$rs = odbc_exec ( $conn_db, $SQL );
		if (odbc_num_rows ( $rs ) > 0) {
			
			echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-2">
												<thead>
												<tr>
													<th>SL</th>
													<th>Code</th>
													<th>Description</th>
													<th>Action</th>
												</tr>
												</thead>
												<tbody>
										';
			
			while ( odbc_fetch_row ( $rs ) ) {
				
				echo '<tr>
													<td>' . odbc_result ( $rs, 'sl' ) . '</td>
													<td>' . odbc_result ( $rs, 'code' ) . '</td>
													<td>' . odbc_result ( $rs, 'description' ) . '</td>
													<td><form method="POST" action="home.php" name="qc_defect_group_edit_form"><input type="hidden" name="sql" value="qc_defect_group_edit_form" ><input type="hidden" name="sl" value="' . odbc_result ( $rs, 'sl' ) . '"><button type="submit" name="submit"><i class="icon-edit"></i></button></form></td>
												 </tr>';
			}
			echo '</tbody></table>';
		}
		
		?>

								
							</div>
	</div>
</div>

<?php
	}
	function qc_defect_group_edit_form() {
		if (isset ( $_POST ['sl'] )) {
			$sl = $_POST ['sl'];
			?>


<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="row">
				<div class="span3">
					<div class="widget">
						<div class="widget-title">DEFECT GROUP EDIT</div>
						<div class="padded">
								
								<?php
			require ('admin/connection.php');
			
			$SQL = "SELECT * FROM tbl_qc_defect_group where sl=$sl";
			$rs = odbc_exec ( $conn_db, $SQL );
			while ( odbc_fetch_row ( $rs ) ) {
				
				echo '<form method="POST">
											
											<input type="hidden" name="sql" value="qc_defect_group_edit_form_submit">
											<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '" />
												<input type="hidden" name="sl" value="' . $sl . '" />
												<label for="comp_code">Code :</label><input Type="text" name="comp_code" Value=' . odbc_result ( $rs, 'code' ) . ' />
												<label for="comp_description">Description :</label><input Type="text" name="comp_description" value="' . odbc_result ( $rs, 'description' ) . '"/>
												<button type="submit"> Update </button>
											</form>';
			}
			?>
								
							</div>
					</div>
				</div>
					
						<?php qc_defect_group_list(); ?>
				</div>
		</div>
	</div>
</div>
<?php
		}
	}
	function qc_defect_group_edit_form_submit() {
		include ('admin/connection.php');
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
			endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		if (isset ( $_POST ['sl'] ) && isset ( $_POST ['comp_code'] ) && isset ( $_POST ['comp_description'] )) {
			
			$sl = $_POST ['sl'];
			$code = strtoupper ( $_POST ['comp_code'] );
			$description = strtoupper ( $_POST ['comp_description'] );
			
			$SQL_str = "UPDATE tbl_qc_defect_group
				SET
					code='$code',
					description='$description'
				WHERE
					sl=$sl
			";
			
			odbc_exec ( $conn_db, $SQL_str );
		}
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
	function qc_defect_code_entry_form() {
		?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="row">
				<div class="span5">
					<div class="widget">
						<div class="widget-title">
							<h4>
								<strong>DEFECT CODE ENTRY FROM </strong>
							</h4>
						</div>
						<div class="padded">

							<form method="POST" action="home.php" class="form-horizontal"
								role="form">
								<input type="hidden" name="sql"
									value="qc_defect_code_entry_form_submit"> <input type="hidden"
									name="user_from_id"
									value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
								<div class="content-fluid">
									<div class="row-fluid">
							
								<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT * FROM tbl_qc_defect_group";
		$rs = odbc_exec ( $conn_db, $SQL );
		if (odbc_num_rows ( $rs ) > 0) {
			echo '
										<div class="form-group">
										<label class="col-sm-2"><span class="label label-success">DEFECT GROUP</span></label>
										<div class="col-sm-10">
										<select name="defect_group" id="component" required>
											<option value=""></option>
										';
			while ( odbc_fetch_row ( $rs ) ) {
				
				echo '<option value="' . odbc_result ( $rs, 'code' ) . '">' . odbc_result ( $rs, 'code' ) . ' - ' . odbc_result ( $rs, 'description' ) . '</option>';
			}
			echo '</select>
										</div>
									</div>';
		}
		?>	
								
								

									<div class="form-group">
											<label class="col-sm-2"><span class="label label-success">DEFECT</span></label>
											<div class="col-sm-10">
												<input type="text" name="defect" class="form-control"
													required />
											</div>
										</div>

									<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT * FROM tbl_user where user_area='QC'";
		$rs = odbc_exec ( $conn_db, $SQL );
		if (odbc_num_rows ( $rs ) > 0) {
			echo '
										<div class="form-group">
										<label class="col-sm-2 "> <span class="label label-success">QC Responsible </span></label>
										<div class="col-sm-10">
										<select name="qc_responsible" id="qc_responsible" required >
										';
			while ( odbc_fetch_row ( $rs ) ) {
				
				echo '<option value="' . odbc_result ( $rs, 'user_id' ) . '">' . odbc_result ( $rs, 'user_name' ) . '</option>';
			}
			echo '</select>
										</div>
										</div>
										';
		}
		?>	
								
									<div class="form-group">
											<button type="submit" class="btn btn-primary">Save</button>
										</div>
									</div>

								</div>

							</form>
						</div>
					</div>
				</div>
					
						<?php qc_defect_list(); ?>
					
				</div>
		</div>
	</div>
</div>
<?php
	}
	function qc_defect_code_entry_form_submit() {
		include ('admin/connection.php');
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
			endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		if (isset ( $_POST ['defect_group'] ) && isset ( $_POST ['defect'] )) {
			
			$defect_group = strtoupper ( clean ( $_POST ['defect_group'] ) );
			$defect = strtoupper ( clean ( $_POST ['defect'] ) );
			if (SeekRecord ( "tbl_qc_defect", "defect_group='$defect_group'" ) == true) {
				$defect_id = ReturnFieldValue ( "[tbl_qc_defect]", "defect_group='$defect_group'", "MAX(defect_id) as defect_id" );
				if ($defect_id > 0) {
					$defect_id ++;
				}
			} else {
				$defect_id = 1;
			}
			$defect = clean ( $_POST ['defect'] );
			$defect_code = clean ( $defect_group . $defect_id );
			$qc_responsible = clean ( $_POST ['qc_responsible'] );
			$user_id = $_SESSION ['SESS_MEMBER_ID'];
			$entry_date = date ( "Y-m-d H:i" );
			
			$SQL = "INSERT INTO [tbl_qc_defect]
			   ([defect_id]
			   ,[defect_group]
			   ,[defect_code]
			   ,[defect]
			   ,[qc_responsible]
			   ,[user_id]
			   ,[entry_date])
		 VALUES
			   ($defect_id
			   ,'$defect_group'
			   ,'$defect_code'
			   ,'$defect'
			   ,'$qc_responsible'
			   ,'$user_id'
			   ,'$entry_date')
	";
			
			odbc_exec ( $conn_db, $SQL );
		}
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
	function qc_defect_list() {
		?>
<div class="span6">
	<div class="widget">
		<div class="widget-title">DEFECT LIST</div>
		<div class="padded">
								
								<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT
										   [sl]
										  ,[defect_id]
										  ,[defect_code]
										  ,[defect]
										  ,[explanation]
										  ,[qc_responsible]
										  ,[user_id]
										  ,[entry_date]
									  FROM [tbl_qc_defect] order by defect_code";
		
		$rs = odbc_exec ( $conn_db, $SQL );
		$s=0;
		if (odbc_num_rows ( $rs ) > 0) {
			$s++;
			echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-1">
												<thead>
												<tr>
													<th>'.$s.'</th>
													<th>Defect Code</th>
													<th>Defect</th>
													<th>QC Responsible</th>
													<th>Action</th>
												</tr>
												</thead>
												<tbody>
										';
			while ( odbc_fetch_row ( $rs ) ) {
				
				echo '<tr>
													<td>' . odbc_result ( $rs, 'sl' ) . '</td>
													<td>' . odbc_result ( $rs, 'defect_code' ) . '</td>
													<td>' . odbc_result ( $rs, 'defect' ) . '</td>
													<td>' . odbc_result ( $rs, 'qc_responsible' ) . '</td>
													<td><form method="POST" action="home.php" name="qc_defect_code_update_form"><input type="hidden" name="sql" value="qc_defect_code_update_form" ><input type="hidden" name="sl" value="' . odbc_result ( $rs, 'sl' ) . '"><button type="submit" name="submit"><i class="icon-edit"></i></button></form></td>
												 </tr>';
			}
			echo '</tbody></table>';
		}
		?>	
								
							</div>
	</div>
</div>

<?php
	}
	function qc_defect_code_update_form() {
		?>

	<?php
		
		if (isset ( $_POST ['sl'] )) {
			
			$sl = $_POST ['sl'];
		}
		
		require ('admin/connection.php');
		
		$SQL = "SELECT
			   [sl]
			  ,[defect_group]
			  ,[defect_id]
			  ,[defect_code]
			  ,[defect]
			  ,[qc_responsible]
			  ,[user_id]
			  ,[entry_date]
		  FROM [tbl_qc_defect] WHERE sl=$sl ";
		
		$rs = odbc_exec ( $conn_db, $SQL );
		while ( odbc_fetch_row ( $rs ) ) {
			
			$defect_group = clean ( odbc_result ( $rs, 'defect_group' ) );
			$defect_id = clean ( odbc_result ( $rs, 'defect_id' ) );
			$defect_code = odbc_result ( $rs, 'defect_code' );
			$defect = odbc_result ( $rs, 'defect' );
			$qc_responsible = odbc_result ( $rs, 'qc_responsible' );
		}
		?>
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="row">
				<div class="span5">
					<div class="widget">
						<div class="widget-title">DEFECT CODE EDIT FROM</div>
						<div class="padded">

							<form method="POST" action="home.php" class="form-horizontal"
								role="form">
								<input type="hidden" name="sql"
									value="qc_defect_code_update_form_submit"> <input type="hidden"
									name="sl" value="<?php echo $sl; ?>"> <input type="hidden"
									name="user_from_id"
									value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
								<div class="content-fluid">
									<div class="row-fluid">
							
								<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT * FROM tbl_qc_defect_group";
		$rss = odbc_exec ( $conn_db, $SQL );
		echo '
										<div class="form-group">
										<label class="col-sm-2"><span class="label">DEFECT GROUP</span></label>
										<div class="col-sm-10">
										<select name="defect_group" id="defect_group">
										<option value=""></option>
											
										';
		while ( odbc_fetch_row ( $rss ) ) {
			$code = clean ( odbc_result ( $rss, 'code' ) );
			?>
											<option value="<?php echo $code;?>"
											<?php if($code==$defect_group){echo 'selected="selected"';} ?>><?php echo $code.' - '.odbc_result($rss,'description');?></option>
											<?php
		}
		echo '</select>
										</div>
									</div>';
		
		?>	
								
									<div class="form-group">
											<label class="col-sm-2"><span class="label">DEFECT</label>
											<div class="col-sm-10">
												<input type="text" name="defect" class="form-control"
													value="<?php echo $defect; ?>" />
											</div>
										</div>
						
									<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT * FROM tbl_user ";
		$rs = odbc_exec ( $conn_db, $SQL );
		if (odbc_num_rows ( $rs ) > 0) {
			echo '
																		<div class="form-group">
																		<label calss="col-sm-2"><span class="label"> QC Responsible </span></label>
																		<div class="col-sm-10">
																		<select name="qc_responsible" required >
																		';
			while ( odbc_fetch_row ( $rs ) ) {
				?>
																		<option
											value="<?php echo odbc_result($rs,'user_id');?>"
											<?php if($qc_responsible==odbc_result($rs,'user_id')){ echo 'Selected'; }?>><?php echo odbc_result($rs,'user_name');?></option>
																		<?php
			}
			echo '</select>
										</div>
										</div>
										';
		}
		?>	
								
									<div class="form-group">
											<button type="submit" class="btn btn-primary">Update</button>
										</div>
									</div>

								</div>

							</form>
						</div>
					</div>
				</div>
					<?php qc_defect_list() ?>
				</div>
		</div>
	</div>
</div>
<?php
	}
	function qc_defect_code_update_form_submit() {
		include ('admin/connection.php');
		
		print_r ( $_POST );
		
		$user_id = '';
		$Return = odbc_autocommit ( $conn_db, FALSE );
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
			endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		$codes = "";
		
		if (isset ( $_POST ['defect_group'] ) && isset ( $_POST ['defect'] )) {
			
			$sl = $_POST ['sl'];
			$defect_group = strtoupper ( clean ( $_POST ['defect_group'] ) );
			$defect = strtoupper ( clean ( $_POST ['defect'] ) );
			$defect = clean ( $_POST ['defect'] );
			
			$pre_def_group = ReturnFieldValue ( "tbl_qc_defect", "sl=$sl", "defect_group" );
			
			if ($pre_def_group != $defect_group) {
				if (SeekRecord ( "tbl_qc_defect", "defect_group='$defect_group'" ) == true) {
					$defect_id = ReturnFieldValue ( "[tbl_qc_defect]", "defect_group='$defect_group'", "MAX(defect_id) as defect_id" );
					if ($defect_id > 0) {
						$defect_id ++;
					}
				} else {
					$defect_id = 1;
				}
				$defect_code = clean ( $defect_group . $defect_id );
				
				$codes = ",[defect_id]=" . $defect_id . "
					    ,[defect_code]='" . $defect_code . "'";
			}
			
			$qc_responsible = clean ( $_POST ['qc_responsible'] );
			$user_id = $_SESSION ['SESS_MEMBER_ID'];
			$entry_date = date ( "Y-m-d H:i" );
			
			$SQL = "UPDATE [tbl_qc_defect]
			SET	[defect_group]='$defect_group'
			   ,[defect]='$defect'
			   ,[qc_responsible]='$qc_responsible'
			   ,[user_id]='$user_id'
			   ,[entry_date]='$entry_date'
				$codes
			   WHERE sl=$sl
			";
			
			odbc_exec ( $conn_db, $SQL );
		}
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
	
	/*
	 * QC defect explanation Entry Form
	 * Add by : abid
	 * Date :12 January 2015
	 */
	function qc_defect_explanation_entry_form() {
		?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
		<li>
			<div id="result">
				<i class="fa fa-spinner fa-spin fa-4x"></i>
			</div>
		</li>
	</ul>
</div>

<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="row">
				<div class="span6">
					<div class="widget">
						<form method="POST" action="home.php" class="form-horizontal"
							role="form">
							<input type="hidden" name="sql"
								value="qc_defect_explanation_entry_form_submit"> <input
								type="hidden" name="user_from_id"
								value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

							<div class="widget-title primary">
								<strong>DEFECT EXPLANATION ENTRY FROM </strong>
								<button type="submit" class="btn btn-primary pull-right">
									<span class="fa-stack "> <i class="fa fa-save fa-stack-2x"></i>
									</span>
								</button>
							</div>
							<div class="padded">

								<form method="POST" action="home.php" class="form-horizontal"
									role="form">
									<input type="hidden" name="sql"
										value="qc_defect_explanation_entry_form_submit"> <input
										type="hidden" name="user_from_id"
										value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
									<div class="content-fluid">
										<div class="row-fluid">
							
								<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT [sl]
										  ,[defect_id]
										  ,[defect_code]
										  ,[defect_group]
										  ,[defect]
										  ,[explanation]
										  ,[user_id]
										  ,[entry_date]
										  ,[qc_responsible]
									  FROM [tbl_qc_defect]
									";
		$rs = odbc_exec ( $conn_db, $SQL );
		if (odbc_num_rows ( $rs ) > 0) {
			echo '
										<div class="form-group">
										<span class="label label-success">DEFECT</span>
										
										<select name="defect_code" id="defect_code" class="form-control" required>
											<option value=""></option>
										';
			while ( odbc_fetch_row ( $rs ) ) {
				
				echo '<option value="' . odbc_result ( $rs, 'defect_code' ) . '">' . odbc_result ( $rs, 'defect_code' ) . ' - ' . odbc_result ( $rs, 'defect' ) . '</option>';
			}
			echo '</select>
										
									</div>';
		}
		?>	
								
									
									<div class="form-group">
												<label class="col-sm-2"> <span> <a href="#" id="cmd_add_row"
														class="btn btn-warning"> <span class="fa-stack "> <i
																class="fa fa-square-o fa-stack-2x"></i> <i
																class="fa fa-plus fa-stack-1x"></i>
														</span>
													</a>

												</span>
												</label>
												<div class="col-sm-9">
													<table id="defect_explanation"
														class="table table-condensed">
														<tr>

															<th><span class="label label-primary">EXPLANATION</span></th>
															<th><span class="label label-primary">REMOVE</span></th>
														</tr>
														<tr id="row_add_x">
															<td><input type="text" name="explanation[]" /></td>
															<td><a href="#" id="_x" class="drop btn btn-danger"
																name="drop"> <i class="fa fa-trash-o fa-lg"></i></a></td>
														</tr>
													</table>

												</div>

											</div>

										</div>
								
								</form>
							</div>
					
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
	}
	function qc_defect_explanation_entry_form_submit() {
		require ('admin/connection.php');
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
			endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		$defect_code = strtoupper ( $_POST ['defect_code'] );
		$max_code = 0;
		if (SeekRecord ( "tbl_qc_defect_explanation", "defect_code='$defect_code'" ) == True) {
			$max_code = ReturnFieldValue ( "tbl_qc_defect_explanation", "defect_code='$defect_code'", "MAX(explanation_id)" );
		}
		$explanation = $_POST ['explanation'];
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		$entry_date = date ( 'Y-m-d' );
		$value = '';
		foreach ( $explanation as $key => $val ) {
			if ($val != '') {
				$max_code ++;
				
				$explanation_id = $max_code;
				$explanation_code = $defect_code . '-' . $max_code;
				
				$value .= "(
				  '$defect_code'
				  ,$explanation_id
				  ,'$explanation_code'
				  ,'$val'
				  ,'$user_id'
				  ,'$entry_date')
				  ,";
			}
		}
		
		$value = rtrim ( $value, ',' );
		
		$Query = "INSERT INTO tbl_qc_defect_explanation([defect_code]
			  ,[explanation_id]
			  ,[explanation_code]
			  ,[explanation]
			  ,[user_id]
			  ,[entry_date])
			  VALUES $value";
		odbc_exec ( $conn_db, $Query );
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
	
	/* QC Request Form For IB Start */
	function qc_request_form_ib() {
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		?>

<form class="ajaxTwo" id="qc_request_form" action="home.php"
	method="post" enctype="multipart/form-data">

	<div class="sidebar">

		<input type="hidden" name="sql" value="qc_request_form_ib_submit" /> <input
			type="hidden" name="user_from_id"
			value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>

		</ul>

	</div>


	<div class="main-area">
		<div class="table-content">
			<div class="container">

				<div class="panel panel-default">
					<div class="panel-heading">
						<span class="fa fa-list fa-2x">QC Claim Request Form</span>
						<button type="submit" value="Save"
							class="pull-right btn btn-primary">
							<i class="fa fa-save fa-2x"></i>
						</button>
					</div>
					<div id="msg"></div>
					<div class="panel-body">



						<div class="row-fluid">
							<div class="col-md-6">
								<div class="widget">
									<div class="padded">
										<div class="row">
											<div class="col-md-4">
												<span><h4>Season</h4> </label>
											
											</div>
											<div class="col-md-4">
												<select id="season_p1" name="season_p1" class="form-control">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
											</div>
											<div class="col-md-4">
												<select id="season_p2" name="season_p2" class="form-control">
										
											<?php
		for($i = 14; $i <= date ( "y" ) + 1; $i ++) {
			echo '<option value="' . $i . '" >' . $i . '</option>';
		}
		?>
										</select>
											</div>
										</div>
										<div class="row">
											<div class="col-md-4">
												<h4>Customer</h4>
											</div>
											<div class="col-md-8">
									<?php
		require ('admin/connection.php');
		
		$SQL = "SELECT CUST_CODE, CUST_NAME, AGENT_RESPONSIBLE FROM tbl_customer where agent_responsible is not null  and im_responsable='$user_id' ORDER BY AGENT_RESPONSIBLE";
		/*
		 * Query Modify
		 * by: Abid
		 * Date: 14/01/2016
		 */
		$SQL = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";
		
		$RES = odbc_exec ( $conn_db, $SQL );
		echo '<SELECT name="customer" class="customer" style="width:100%" id="customer" required >
											<option></option>
										';
		
		while ( odbc_fetch_row ( $RES ) ) {
			echo '<option value="' . odbc_result ( $RES, 'cust_code' ) . '">' . odbc_result ( $RES, 'cust_name' ) . '</option>';
		}
		echo '</SELECT>';
		
		?>
							
									</div>

										</div>
										<br />

										<div class="row">
											<div class="col-md-4">
												<h4>Customer Article No</h4>
											</div>
											<div class="col-md-8">
												<select  style="width: 100%" name="cust_item" id="cust_item"
													required='required'>
												</select>
											</div>
										</div>
										<br />
										<div class="row">
											<div class="col-md-4">
												<h4>Customer PO</h4>
											</div>
											<div class="col-md-8">
												<select multiple class="form-control" name="cust_po_no[]"
													id="cust_po_no" required>
												</select>

											</div>
										</div>
										<br />
										<div class="row">
											<div class="col-md-4">
												<h4>Order Quantity</h4>
											</div>
											<div class="col-md-3">
												<a href="#" id="show_qty" class="btn btn-link">Show</a> <span
													id="orderQty"></span>
											</div>

											<div class="col-md-2">
												<h4>Defect</h4>
											</div>
											<div class="col-md-3">
												<h4>
													<input type="text" class="form-control" name="defect_qty"
														value="0" onkeypress="return isNumberKey(event)" />
											
											</div>
										</div>

									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="widget">
									<div class="widget-title">
										<span>Shop Order(s)</span><span class="pull-right"> <input type="checkbox" id="chkAll" checked/> Check/Uncheck All </span>
										</div>
										<div id="shop_order_list" class="padded">
										
										</div>

									</div>

								
								<div class="widget">
								<div class="widget-title">
									<h4>Remarks</h4>
								</div>
								<div class=" padded">
								
										<textarea name="remarks" rows="3"
											style="width: 100%" required></textarea>
								
								</div>
							</div>

							</div>
							
							
							
							
							
							<div class="col-md-12 widget">
								<div style="margin-top: 20px;">
									<span id="addimage" class="btn btn-success"><i
										class="fa fa-plus"></i> Add Image/File</span>
								</div>
								<div class="row ">

									<div id="image_box_container">

										<div id="div-0" class=" col-md-3">
											<div class="widget">
												<div class="widget-title">
													<span class="btn btn-mini btn-danger removeimage"><i
														class="fa fa-times"></i></span>
												</div>
												<div class="padded">
													<input type='file' name="defect_img[]"
														class="defect-image" onchange="IMGread(this);" id="0" /> <a
														class="fancybox cloud-zoom" rel="gallery1"
														href="qc_defect_image/no_img.jpg"> <img alt=""
														class="thumbnail img-responsive blah" />
													</a>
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
		</div>
	</div>
</form>
<?php
	}
	?>
<script>
$(function(){
	var x=1;

	$("body").on("click","#addimage",function(){
		console.log("click lagche");
		var rrooww='<div id="div-'+x+'" class="col-md-3">'
			+'<div class="widget">'
			+'		<div class="widget-title">'
			+'<span class="btn btn-mini btn-danger removeimage" id="'+x+1000+'"><i class="fa fa-times"></i></span>'
			//+x
			+'		</div>'
			+'		<div class="padded">'
			+'			<input type="file" name="defect_img[]"'
			//+'				accept="image/x-png, image/gif, image/jpeg"'
			+'				class="defect-image" onchange="IMGread(this);" id="'+x+'" />'
			+'			<a class="fancybox cloud-zoom" rel="gallery1"'
			+'				href="qc_defect_image/no_img.jpg"> <img'
			+'				 alt=""'
			+'				class="thumbnail img-responsive blah" />'
			+'			</a>'
			+'		</div>'
			+'	</div>'
			+'</div>';

		$("#image_box_container").append(rrooww);
		x++;
	});

	$("body").on("click",".removeimage",function(){
		
		var ids=$(this).attr("id");
		$(this).closest("div .col-md-3").remove();
		
		})

	
})


</script>


<?php
function qc_request_form_ib_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$cust_code = $_POST ['customer'];
	$season_p1 = $_POST ['season_p1'];
	$season_p2 = $_POST ['season_p2'];
	$cust_item_no = $_POST ['cust_item'];
	$cust_po_no = $_POST ['cust_po_no'];
	
	$defect_qty = $_POST ['defect_qty'];
	$remarks = $_POST ['remarks'];
	
	$season = $season_p1 . $season_p2;
	$qc_req_sl_pre = ReturnFieldValue ( "[tbl_qc_request]", "qc_req_code like ('$season%')", "count(qc_req_code) as sl" );
	$qc_req_sl = $qc_req_sl_pre + 1;
	$qc_req_code = $season . '-' . $qc_req_sl;
	
	$entry_date = date ( 'Y-m-d' );
	
	$sql = "INSERT INTO [tbl_qc_request]
				   ([qc_req_code]
				   ,[cust_code]
				   ,[cust_item_no]
				   ,[defect_qty]
				   ,[remarks]
				   ,[user_id]
				   ,[entry_date])
				 VALUES
				   ('$qc_req_code'
				   ,'$cust_code'
				   ,'$cust_item_no'
				   , $defect_qty
				   ,'$remarks'
				   ,'$user_id'
				   ,'$entry_date')";
	
	odbc_exec ( $conn_db, $sql );
	
	$f_name = '';
	$val = "";
	
	$n = 0;
	if (isset ( $_FILES ['defect_img'] )) {
		
		foreach ( $_FILES ['defect_img'] ['tmp_name'] as $index => $tmpName ) {
			if (! empty ( $_FILES ['defect_img'] ['error'] [$index] )) {
				goto bahir;
			}
			$target_path = "qc_defect_image/";
			
			if (! empty ( $tmpName ) && is_uploaded_file ( $tmpName )) {
				$name = $_FILES ['defect_img'] ['name'] [$index];
				//$ext = explode('.', basename($name));
				$info = new SplFileInfo($name);
				$ext= $info->getExtension();

				$f_name = $qc_req_code . "_" . $n . "." . $ext;
				$target_path = $target_path . $qc_req_code . "_" . $n . "." . $ext;
				
				if (move_uploaded_file ( $tmpName, $target_path )) {
					
					$val .= "('$qc_req_code','$f_name','$target_path','$user_id','$entry_date'),";
				}
			}
			
			$n ++;
		}
		bahir:
		$val = rtrim ( $val, "," );
		if($val!=""){
		$q = "INSERT INTO [tbl_qc_request_attachment]
					           ([qc_req_code]
					           ,[qc_ref_file]
					           ,[qc_ref_file_path]
					           ,[user_id]
					           ,[entry_date])
					     VALUES
					           " . $val;
		
		odbc_exec ( $conn_db, $q );
		}
	}
	
	$value = '';
	
	foreach ( $cust_po_no as $key => $val ) {
		
		$sql_po = "INSERT INTO [tbl_qc_req_po_info]
						   ([qc_req_code]
						   ,[cust_po_no]
						   ,[user_id])
					 VALUES
						   ('$qc_req_code'
						   ,'$val'
						   ,'$user_id')
					";
		
		odbc_exec ( $conn_db, $sql_po );
	}
	
	
	if(isset($_POST["shop_orders"])){
		$val_shop_order="";
		foreach($_POST["shop_orders"] as $k=>$v){
			$val_shop_order.=" ('$qc_req_code','$v','$user_id'),";	
		}
		$val_shop_order=rtrim($val_shop_order,",");
		$sql_s="INSERT INTO tbl_qc_req_shop_order_info ([qc_req_code] ,[shop_order_no] ,[user_id]) VALUES ". $val_shop_order;
		odbc_exec ( $conn_db, $sql_s);
	}
	
	
	//qc_mail_generate_ib ( $qc_req_code ); // Email Processing
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("QC Request ' . $qc_req_code . ' save successfully.");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}
/**
 * QC Rquest list for Edit
 */
function qc_req_edit_list_for_ib() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

<div class="sidebar">

	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
		<button type="submit" id="defect_submit" value="Save" disabled>
			<li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li>
		</button>
	</ul>
</div>


<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4>
						<i class="fa fa-list fa-border"></i> QC Claim Request List For
						Update
					</h4>
				</div>
				<div class="panel-body">
					
	<?php
	require ('admin/connection.php');
	
	$sql = "SELECT qd.sl,qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last , qd.img_path , qd.entry_date, qd.remarks
		FROM tbl_qc_request qd
		LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
		LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no and ord.order_status=1 and SUBSTRING(qd.qc_req_code,0,4)= ord.ord_season+CONVERT(  varchar(10),  ord.ord_season_year ))
		WHERE qd.user_id='$user_id' and qd.qc_status=1
		AND qd.qc_req_code NOT IN(SELECT qc_req_code FROM tbl_qc_request_dtls group by qc_req_code)
		GROUP BY
		qd.sl,qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, qd.img_path ,ord.last ,qd.entry_date,qd.remarks
		ORDER BY qd.sl, qd.entry_date asc
		";
	$rs = odbc_exec ( $conn_db, $sql );
	echo '
			<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-1">
				<thead>
					<tr>
						<th>Request Code</th>
						<th>Customer Code</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Request Date</th>
						<th>Image</th>
						<th>Action</th>
					</tr>
					</thead>
					<tbody>
					';
	
	while ( odbc_fetch_row ( $rs ) ) {
		$image_path = odbc_result ( $rs, "img_path" );
		$remarks = odbc_result ( $rs, "remarks" );
		if ($image_path == '')
			$image_path = 'qc_defect_image/no_img.jpg';
		
		echo '
					<tr>
						<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
						<td>' . odbc_result ( $rs, "cust_code" ) . '</td>
						<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td>' . date ( "d-F-Y", strtotime ( odbc_result ( $rs, "entry_date" ) ) ) . '</td>
						<td>
						<a class="fancybox cloud-zoom" rel="gallery1" href="' . $image_path . '" title="Remarks : ' . $remarks . '">
								
								<img id="blah" src="' . $image_path . '" class="thumbnail img-responsive" style="height: 40px;" />
								</a>
						
						
						</td>
						<td>
							<form method="POST" action="home.php">
								<input type="hidden" name="sql" value="qc_request_edit_form_ib">
								<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '">
								<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
								<input type="hidden" name="cust_code" value="' . odbc_result ( $rs, "cust_code" ) . '">
								<input type="hidden" name="cust_item_no" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
								<button class="" type="submit">
									<i class="fa fa-edit"></i>
								</button>
							</form>
						
						</td>
						
					</tr>
			';
	}
	echo '</tbody></table>';
	
	?>
	</div>
			</div>
		</div>

	<?php
}

/**
 * QC Request Update Form
 */
function qc_request_edit_form_ib() {
	require ('admin/connection.php');
	
	$qc_req_code1 = $_POST ["qc_req_code"];
	$defect_qty = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "defect_qty" );
	$img_path = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "img_path" );
	
	if ($img_path == '')
		$img_path = " qc_defect_image/no_img.jpg";
	
	$cust_code1 = $_POST ["cust_code"];
	$cust_item_no1 = $_POST ["cust_item_no"];
	
	$season_1p = substr ( $qc_req_code1, 0, 2 );
	$season_2p = substr ( $qc_req_code1, 2, 2 );
	
	?>

<form class="ajaxTwo" id="qc_request_form" action="home.php"
			method="post" enctype="multipart/form-data">
			<div class="sidebar">

				<input type="hidden" name="sql"
					value="qc_request_edit_form_ib_submit" /> <input type="hidden"
					name="qc_req_code" value="<?php echo $qc_req_code1; ?>"> <input
					type="hidden" name="user_from_id"
					value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

				<ul>
					<li><a href="home.php?m=home"><img alt=""
							src="images/dashboard24x24.png" title="Dashboard"></a></li>
					<li>
						<div style="color: #ACACAC; text-align: center;" id="loading">
							<img src="images/loading_transparent.gif"><br /> loading..
						</div>
					</li>
				</ul>

			</div>


			<div class="main-area">
				<div class="table-content">
					<div class="container">
						<div class="panel panel-default">
							<div class="panel-heading">
								<i class="fa fa-list"></i><span> Request Id: <?php echo $qc_req_code1; ?> </span>
								<button type="submit" value="Save"
									class="pull-right btn btn-primary">
									<i class="fa fa-save fa-2x"></i>
								</button>
							</div>
							<div class="panel-body">

								<div class="row-fluid">
									<div class="col-md-6">
										<div class="widget">


											<div class="padded">
												<div class="row">
													<div class="col-md-4">
														<span><h4>Season</h4> </span>

													</div>
													<div class="col-md-4">
										<?php echo $season_1p.$season_2p; ?>
									</div>

												</div>
												<div class="row">
													<div class="col-md-4">
														<h4>Customer</h4>
													</div>
													<div class="col-md-8">
									<?php
	ECHO $customer = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code1'", "cust_name" );
	?>
									</div>

												</div>
												<br />

												<div class="row">
													<div class="col-md-4">
														<h4>Customer Article No</h4>
													</div>
													<div class="col-md-8">

														<select style="width: 100%" name="cust_item"
															id="cust_item" required>
															<option value="<?php echo $cust_item_no1; ?>"><?php echo $cust_item_no1; ?></option>

															<?php
															$sqlc="SELECT distinct cust_item_no from tbl_order WHERE cust_code='$cust_code1' AND ord_season='$season_1p' AND ord_season_year=$season_2p";
															$r=odbc_exec($conn_db, $sqlc);

															while (odbc_fetch_row($r)) {
																echo '<option value="'.odbc_result($r, 1).'">'.odbc_result($r, 1).'</option>';
															}


															?>
														</select>

													</div>
												</div>
												<br />
												<div class="row">
													<div class="col-md-4">
														<h4>Customer PO</h4>
													</div>
													<div class="col-md-8">
														<select multiple class="form-control" name="cust_po_no[]"
															id="cust_po_no" required>
											<?php
											$SQL = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code1' GROUP By cust_po_no ";
											$cust_po = '';
											$rs = odbc_exec ( $conn_db, $SQL );
											while ( odbc_fetch_row ( $rs ) ) {
												echo '<option value="' . odbc_result ( $rs, "cust_po_no" ) . '" selected>' . odbc_result ( $rs, "cust_po_no" ) . '</option>';
												
												$cust_po .= "'" . odbc_result ( $rs, "cust_po_no" ) . "',";
											}
											$cust_po = rtrim ( $cust_po, "," );
											
											$order_qty = ReturnFieldValue ( "tbl_order", "cust_code='$cust_code1' AND cust_item_no='$cust_item_no1' AND cust_po_no in($cust_po)", "sum(order_qty)" );
											
											?>										
										</select>

													</div>
												</div>
												<br />
												<div class="row">
													<div class="col-md-4">
														<h4>Order Quantity</h4>
													</div>
													<div class="col-md-3">
														<a href="#" id="show_qty" class="btn btn-link">Show</a> <span
															id="orderQty"><?php echo $order_qty; ?></span>
													</div>

													<div class="col-md-2">
														<h4>Defect</h4>
													</div>
													<div class="col-md-3">
														<h4>
															<input type="text" class="form-control" name="defect_qty"
																value="<?php echo $defect_qty;?>"
																onkeypress="return isNumberKey(event)" />
													
													</div>
												</div>

											</div>
										</div>
									</div>
									
										<div class="col-md-6">
								<div class="widget">
									<div class="widget-title">
										<span>Shop Order(s)</span><span class="pull-right"> <input type="checkbox" id="chkAll" checked/> Check/Uncheck All </span>
										</div>
										<div id="shop_order_list" class="padded">
										<?php 
										$so=odbc_exec($conn_db, "SELECT shop_order_no FROM tbl_qc_req_shop_order_info WHERE qc_req_code='$qc_req_code1' ");
										while(odbc_fetch_row($so)){
											$order=odbc_result($so,'shop_order_no');
											echo ' <input type="checkbox" name="shop_orders[]" value="'.$order.'" checked class="chk_shop">'.$order;
										}
										?>
										
										</div>

									</div>

								
								<div class="widget">
								<div class="widget-title">
									<h4>Remarks</h4>
								</div>
								<div class=" padded">
								
										<?php
	$remarks = ReturnFieldValue ( "tbl_qc_request", " qc_req_code='$qc_req_code1' ", " remarks " );
	echo '<textarea type="text" name="remarks" rows="10" style="width:100%" required>' . $remarks . '</textarea>';
	?>
								
								</div>
							</div>

							</div>
							
							
								


									<div class="col-md-12 widget">
										<div style="margin-top: 20px;">
											<span id="addimage" class="btn btn-success"><i
												class="fa fa-plus"></i> Add Image/File</span>
										</div>
										<div class="row ">

											<div id="image_box_container">
										
										<?php
	
	$q = "SELECT * FROM [tbl_qc_request_attachment] where qc_req_code='$qc_req_code1'";
	$r = odbc_exec ( $conn_db, $q );
	$d = 0;
	while ( odbc_fetch_row ( $r ) ) {
		
		?>
											
											<div id="div-<?php echo $d;?>>" class=" col-md-3">
													<div class="widget">
														<div class="widget-title">
															<input type="checkbox" name="remove_file[]"
																value="<?php echo odbc_result($r,"sl") ?>" /> Remove
															this File
														</div>
														<div class="padded">
													<?php echo odbc_result($r,"qc_ref_file") ?>
													
														<a class="fancybox cloud-zoom" rel="gallery1"
																href="<?php echo odbc_result($r,"qc_ref_file_path") ?>">
															<?php
		$f = pathinfo ( odbc_result ( $r, "qc_ref_file_path" ) );
		if ($f ["extension"] == 'jpg' || $f ["extension"] == 'jpeg' || $f ["extension"] == 'png') {
			?>
															<img alt=""
																src="<?php echo odbc_result($r,"qc_ref_file_path") ?>"
																class=" img-responsive blah" />
															<?php
		} elseif ($f ["extension"] == "msg") {
			echo '</br><i class="fa fa-envelope fa-2x"></i>';
		} else {
			echo '</br><i class="fa fa-file fa-2x"></i>';
		}
		?>
														</a>
														</div>
													</div>
												</div>
											
											<?php
		
		$d ++;
	}
	?>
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
</div>
</form>

<?php
}

/**
 * 
 * @return boolean
 * QC Request Update Submit
 */

function qc_request_edit_form_ib_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$cust_item_no = $_POST ['cust_item'];
	$cust_po_no = $_POST ['cust_po_no'];
	$defect_qty = $_POST ['defect_qty'];
	$remarks = $_POST ['remarks'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	
	$entry_date = date ( 'Y-m-d' );
	
	// Selected File Remove
	if (isset ( $_POST ["remove_file"] )) {
		$file_sl = "";
		foreach ( $_POST ["remove_file"] as $k => $v ) {
			$file_sl .= $v . ",";
		}
		$file_sl = rtrim ( $file_sl, "," );
		
		odbc_exec ( $conn_db, "delete from [tbl_qc_request_attachment] Where sl in($file_sl)" );
	}
	
	$f_name = '';
	$val = "";
	
	$n = 0;
	if (isset ( $_FILES ['defect_img'] )) {
		
		foreach ( $_FILES ['defect_img'] ['tmp_name'] as $index => $tmpName ) {
			if (! empty ( $_FILES ['defect_img'] ['error'] [$index] )) {
				return false;
			}
			$target_path = "qc_defect_image/";
			
			if (! empty ( $tmpName ) && is_uploaded_file ( $tmpName )) {
				$name = $_FILES ['defect_img'] ['name'] [$index];
				$ext = explode('.', basename($name));
				$f_name = $qc_req_code . "_" . $n . "_" . $ext;
				$target_path = $target_path . $qc_req_code . "_" . $n . "_" . $ext;
				
				if (move_uploaded_file ( $tmpName, $target_path )) {
					
					$val .= "('$qc_req_code','$f_name','$target_path','$user_id','$entry_date'),";
				}
			}
			
			$n ++;
		}
		
		$val = rtrim ( $val, "," );
		$q = "INSERT INTO [tbl_qc_request_attachment]
					           ([qc_req_code]
					           ,[qc_ref_file]
					           ,[qc_ref_file_path]
					           ,[user_id]
					           ,[entry_date])
					     VALUES
					           " . $val;
		
		odbc_exec ( $conn_db, $q );
	}
	
	$sql_update = " UPDATE tbl_qc_request
				SET 
					cust_item_no='$cust_item_no'
					,defect_qty='$defect_qty'
					,remarks='$remarks'
					,user_id='$user_id'
					,entry_date='$entry_date'
				WHERE 
					qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $sql_update );
	
	$value = '';
	
	$SQL_del = "DELETE FROM tbl_qc_req_po_info 
				WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL_del );
	
	foreach ( $cust_po_no as $key => $val ) {
		
		$sql_po = "INSERT INTO [tbl_qc_req_po_info]
							   ([qc_req_code]
							   ,[cust_po_no]
							   ,[user_id])
							VALUES
							   ('$qc_req_code'
							   ,'$val'
							   ,'$user_id')
							";
		
		odbc_exec ( $conn_db, $sql_po );
	}
	
	
	
	$SQL_del = "DELETE FROM tbl_qc_req_shop_order_info 
				WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL_del );
	
	
	if(isset($_POST["shop_orders"])){
		$val_shop_order="";
		foreach($_POST["shop_orders"] as $k=>$v){
			$val_shop_order.=" ('$qc_req_code','$v','$user_id'),";
		}
		$val_shop_order=rtrim($val_shop_order,",");
		$sql_s="INSERT INTO tbl_qc_req_shop_order_info ([qc_req_code] ,[shop_order_no] ,[user_id]) VALUES ". $val_shop_order;
		odbc_exec ( $conn_db, $sql_s);
	}
	
	
	
	
	qc_mail_generate_ib ( $qc_req_code ); // Email Processing
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("QC Request ' . $qc_req_code . ' update successfully");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}

/* QC Request Form For IB End */
function qc_mail_generate_ib($qc_req_code) {
	require ('admin/connection.php');
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	$SQL = "SELECT 
	   a.[sl]
      ,a.[qc_req_code]
      ,a.[cust_code]
      ,b.[cust_name]
      ,a.[cust_item_no]
      ,a.[user_id]
      ,a.[entry_date]
      ,a.[qc_status]
      ,a.[remarks]
      ,a.[defect_qty]
	FROM [tbl_qc_request] a 
	LEFT OUTER JOIN tbl_customer b
	ON a.cust_code=b.cust_code
	WHERE a.qc_req_code='$qc_req_code'";
	
	$rs = odbc_exec ( $conn_db, $SQL );
	$email_body = '';
	$r_email = '';
	$r_name = '';
	
	
	//$r_email = ReturnFieldValue ( "tbl_user", "[user_level]='QC Admin'", "user_email" );
	//$r_name = ReturnFieldValue ( "tbl_user", "[user_level]='QC Admin'", "user_name" );
	//$r_email.="suresh@apexfootwearltd.com; ";
	$r=odbc_exec($conn_db,"SELECT * FROM tbl_user WHERE [user_level]='QC Admin'");
	while (odbc_fetch_row($r)){
		$r_email.=odbc_result($r,"user_email")."; ";
	}
	
	$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has sent a QC  claim request for your corrective and necessary action. Please see below for details.
			<br/>
			<br/>
			';
	$email_body .= '<table class="table table-bordered table-condensed">
			<tr>
				<th>Customer</th>
				<th>Season</th>
				<th>Customer Item No</th>
				<th>Customer PO No</th>
				<th>Remarks</th>
				
			</tr>
		';
	
	WHILE ( odbc_fetch_row ( $rs ) ) {
		
		/* Cust PO start */
		
		$SQL_Query = "SELECT cust_po_no FROM tbl_qc_req_po_info
								WHERE		qc_req_code='$qc_req_code'
								group by cust_po_no
								";
		
		$result = odbc_exec ( $conn_db, $SQL_Query );
		$cust_po_no = '';
		$cust_po = array ();
		while ( odbc_fetch_row ( $result ) ) {
			$cust_po [] = odbc_result ( $result, 'cust_po_no' );
		}
		$cust_po_no = implode ( ', ', $cust_po );
		
		/* cust PO end */
		
		$email_body .= '<tr>
									<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
									<td>' . substr ( $qc_req_code, 0, 4 ) . '</td>
									<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
									<td>' . $cust_po_no . '</td>
									<td>' . odbc_result ( $rs, "remarks" ) . '</td>
									
								 </tr>';
	}
	$email_body .= '</table>';
	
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
	
	$to = $r_email;
	$cc = $user_email;
	$subject = "QC Claim Notification. Request No. " . $qc_req_code;
	$email_message = $email_body;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = $_POST ['user_from_id'];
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
	
	$eml = $to . "','" . $cc;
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
function qc_mail_generate_qc_admin($qc_req_code) {
	require ('admin/connection.php');
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	$serial = 0;
	
	$SQL = "  SELECT	qc_responsible,user_email,user_name
			FROM	view_qc_request_details
			WHERE	qc_req_code='$qc_req_code'
			GROUP BY qc_responsible,user_email,user_name
		";
	$rs = odbc_exec ( $conn_db, $SQL );
	$r_email = '';
	$r_name = '';
	$r_id = '';
	WHILE ( odbc_fetch_row ( $rs ) ) {
		$email_body = '';
		$email_message = '';
		
		$r_email = odbc_result ( $rs, 'user_email' );
		$r_name = odbc_result ( $rs, 'user_name' );
		$r_id = odbc_result ( $rs, 'qc_responsible' );
		$qry = "
					SELECT		cust_name,season,cust_item_no, defect_code, defect, qc_responsible, user_email, user_name
					FROM		view_qc_request_details
					WHERE		qc_req_code='$qc_req_code' AND user_email='$r_email'
					GROUP BY	cust_name,season,cust_item_no,defect_code,defect,qc_responsible,user_email,user_name
					";
		
		$rss = odbc_exec ( $conn_db, $qry );
		
		$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has sent a QC claim request for your corrective and necessary action. Please see below for details.
					<br/>
					<br/>
					';
		$email_body .= '<table class="table table-bordered table-condensed">
							<tr>
								<th>Customer</th>
								<th>Season</th>
								<th>Customer Item No</th>
								<th>Customer PO No</th>
								<th>Defect Code</th>
								<th>Defect</th>
								<th>Explanation</th>
							</tr>
						';
		WHILE ( odbc_fetch_row ( $rss ) ) {
			
			/* Cust PO start */
			
			$SQL_Query1 = "SELECT cust_po_no FROM tbl_qc_req_po_info
									WHERE		qc_req_code='$qc_req_code'
									group by cust_po_no
									";
			
			$result = odbc_exec ( $conn_db, $SQL_Query1 );
			$cust_po_no = '';
			$cust_po = array ();
			while ( odbc_fetch_row ( $result ) ) {
				$cust_po [] = odbc_result ( $result, 'cust_po_no' );
			}
			$cust_po_no = implode ( ', ', $cust_po );
			
			/* cust PO end */
			
			$defect_code = odbc_result ( $rss, "defect_code" );
			
			$SQL_Query = "SELECT explanation FROM view_qc_request_details
									WHERE		qc_req_code='$qc_req_code' AND defect_code='$defect_code'
									GROUP BY explanation";
			
			$exp_rs = odbc_exec ( $conn_db, $SQL_Query );
			$explanation = '';
			$exp_arr = array ();
			while ( odbc_fetch_row ( $exp_rs ) ) {
				$exp_arr [] = odbc_result ( $exp_rs, 'explanation' );
			}
			$explanation = implode ( ', ', $exp_arr );
			
			$email_body .= '<tr>
										<td>' . odbc_result ( $rss, "cust_name" ) . '</td>
										<td>' . substr ( $qc_req_code, 0, 4 ) . '</td>
										<td>' . odbc_result ( $rss, "cust_item_no" ) . '</td>
										<td>' . $cust_po_no . '</td>
										<td>' . odbc_result ( $rss, "defect_code" ) . '</td>
										<td>' . odbc_result ( $rss, "defect" ) . '</td>
										<td>' . $explanation . '</td>
									 </tr>';
		}
		$email_body .= '</table>';
		
		$email_body .= ' <br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i><br/>';
		
		/* QC Responsible Defect Group Email */
		
		$sql = "SELECT  b.user_email email
		  FROM [view_qc_request_details]  a,  [view_qc_user_defect_wise] b
		  where a.defect_group=b.defect_group
		  group by  b.user_email";
		
		$rs = odbc_exec ( $conn_db, $sql );
		$x = '';
		$qc_res = $r_email;
		while ( odbc_fetch_row ( $rs ) ) {
			if (odbc_result ( $rs, "email" ) != $qc_res) {
				$x .= odbc_result ( $rs, "email" ) . ", ";
			}
		}
		$x = rtrim ( $x, ", " );
		
		$to = $r_email;
		$cc = $user_email . ", " . $x;
		$subject = "Notification for QC Claim Correction. Request No." . $qc_req_code;
		$email_message = $email_body;
		
		$serial ++;
		$email_message;
		
		e_mail ( $to, $cc, $subject, $email_message );
		
		$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		$d_time = date ( 'Y-m-d H:i:s' );
		
		$SQLx = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";
		
		odbc_exec ( $conn_db, $SQLx );
		
		$eml = $to . "','" . $cc;
		$sql2 = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$eml')
  ";
		
		$rs2 = odbc_exec ( $conn_db, $sql2 );
		
		$value = "";
		
		while ( odbc_fetch_row ( $rs2 ) ) {
			$e_user_id = odbc_result ( $rs2, 'user_id' );
			$e_user_email = odbc_result ( $rs2, 'user_email' );
			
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
}
function qc_request_list_for_qc_admin() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

<div class="sidebar">

	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>

	</ul>
</div>


<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4>
						<i class="fa fa-list fa-border"></i> QC Claim Request List
					</h4>
				</div>
				<div class="panel-body">
					
	<?php
	require ('admin/connection.php');
	
	$sql = "SELECT qd.sl,qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.entry_date 
		FROM tbl_qc_request qd
		LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
		LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
		WHERE  qd.qc_status not in(3,0) AND qd.qc_req_code not in(SELECT qc_req_code FROM tbl_qc_request_dtls)
		GROUP BY
		qd.sl,qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.entry_date  
		ORDER BY qd.sl
		";
	$rs = odbc_exec ( $conn_db, $sql );
	echo '
			<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-1" >
				<thead>
					<tr>
						<th>Request Code</th>
						<th>Customer Code</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Request Date</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>';
	
	while ( odbc_fetch_row ( $rs ) ) {
		
		echo '
					<tr>
						<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
						<td>' . odbc_result ( $rs, "cust_code" ) . '</td>
						<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td>' . Date ( "d-M-Y", strtotime ( odbc_result ( $rs, "entry_date" ) ) ) . '</td>
						<td>
							<form method="POST" action="home.php">
								<input type="hidden" name="sql" value="qc_admin_entry_form">
								
								<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '">

								<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
								<input type="hidden" name="cust_code" value="' . odbc_result ( $rs, "cust_code" ) . '">
								<input type="hidden" name="cust_item_no" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
								<button class="btn btn-primary" type="submit" title="Distribute QC Request">
									<i class="fa fa-share-alt"></i>
								</button>
								
							</form>
							
						
						</td>
						
					</tr>
			';
	}
	echo '</tbody></table>';
	
	?>
	</div>
			</div>
		</div>

	<?php
}
function qc_admin_entry_form() {
	require ('admin/connection.php');
	
	$qc_req_code1 = $_POST ["qc_req_code"];
	$defect_qty = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "defect_qty" );
	$request_date = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "entry_date" );
	$img_path = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "img_path" );
	
	if ($img_path == '')
		$img_path = "qc_defect_image/no_img.jpg";
	
	$cust_code1 = $_POST ["cust_code"];
	$cust_item_no1 = $_POST ["cust_item_no"];
	
	$season_1p = substr ( $qc_req_code1, 0, 2 );
	$season_2p = substr ( $qc_req_code1, 2, 2 );
	
	?>


	<div class="sidebar">
			<form class="ajaxTwo" id="qc_request_form" action="home.php"
				method="post">
				<input type="hidden" name="sql" value="qc_admin_entry_form_submit" />
				<input type="hidden" name="qc_req_code" id="qc_req_code_qc"
					value="<?php echo $qc_req_code1; ?>"> <input type="hidden"
					name="user_from_id"
					value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

				<ul>
					<li><a href="home.php?m=home"><img alt=""
							src="images/dashboard24x24.png" title="Dashboard"></a></li>
					<li>
						<div style="color: #ACACAC; text-align: center;" id="loading">
							<img src="images/loading_transparent.gif"><br /> loading..
						</div>
					</li>

					<button type="submit" id="defect_submit" value="Save" disabled>
						<li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li>
					</button>

				</ul>
		
		</div>


		<div class="main-area">
			<div class="table-content">
				<div class="container">
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4>
								<i class="fa fa-list fa-border"></i> Define Explanation QC Claim
								Request
							</h4>

						</div>
						<div class="panel-body">
							<div class="container">
								<div class="row">
									<div class="col-md-5">
										<div class="widget">
											<div class="widget-title">
												<span class="alert alert-success pull-right fa-2x">Request ID: <?php echo $qc_req_code1; ?></span>

											</div>

											<div class="padded" id="QC_REQ_INFO">
												<table class="table table-condensed">
													<tr>
														<td>Season</td>
														<td>: <?php echo substr($qc_req_code1, 0, 4); ?></td>
													</tr>
													<tr>
														<td>Customer</td>
														<td>: <?php
	$cust_name = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code1'", "cust_name" );
	echo $cust_code1 . ' - ' . $cust_name;
	?></td>
													</tr>
													<tr>
														<td>Customer Article No</td>
														<td>: <?php echo $cust_item_no1; ?></td>
													</tr>
													<tr>
														<td>Customer PO</td>
														<td>: <?php
	$SQL = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code1' GROUP By cust_po_no ";
	$po_list = '';
	$rs = odbc_exec ( $conn_db, $SQL );
	while ( odbc_fetch_row ( $rs ) ) {
		echo odbc_result ( $rs, "cust_po_no" ) . '<br />';
		$po_list .= "'" . odbc_result ( $rs, "cust_po_no" ) . "' ,";
	}
	$po_list = rtrim ( $po_list, " ," );
	?></td>
													</tr>

													<tr>
														<td>Shop Order No</td>
														<td>: <?php
$SQL = "SELECT shop_order_no FROM [tbl_qc_req_shop_order_info] WHERE qc_req_code='$qc_req_code1' ";
	$shop_order_list = '';
	$rs = odbc_exec ( $conn_db, $SQL );
	while ( odbc_fetch_row ( $rs ) ) {
		
		$shop_order_list .= "" . odbc_result ( $rs, "shop_order_no" ) . " ,";
	}
	
	
	$shop_order_list = trim(rtrim ( $shop_order_list, " ," ));
	
	if($shop_order_list==""){
		$SQL = "SELECT shop_order_no FROM tbl_order WHERE cust_po_no in($po_list) ";
		$shop_order_list = '';
		$rs = odbc_exec ( $conn_db, $SQL );
		while ( odbc_fetch_row ( $rs ) ) {
			
			$shop_order_list .= "" . odbc_result ( $rs, "shop_order_no" ) . " ,";
		}
	}
	echo $shop_order_list;
	?></td>
													</tr>


													<tr>
														<td>Order Quantity</td>
														<td>: <?php
	$order_quantity = ReturnFieldValue ( "tbl_order", " cust_code='$cust_code1' AND cust_item_no='$cust_item_no1' AND cust_po_no in($po_list)", "sum(totalQty)" );
	
	echo $order_quantity;
	?></td>
													</tr>
													<tr>
														<td>Defect Quantity</td>
														<td>: <?php echo $defect_qty; ?></td>
													</tr>
													<tr>
														<td>Request Date</td>
														<td>: <?php echo date("d-M-Y", strtotime($request_date)); ?></td>
													</tr>
													<tr>
														<td>Remarks</td>
														<td>: <?php
	echo $remarks = ReturnFieldValue ( "tbl_qc_request", " qc_req_code='$qc_req_code1' ", " remarks " );
	?></td>
													</tr>
													<tr>
														<td colspan=2>Picture:
														
														<?php
	
	$q = "SELECT * FROM [tbl_qc_request_attachment] where qc_req_code='$qc_req_code1'";
	$xr = odbc_exec ( $conn_db, $q );
	$d = 1;
	while ( odbc_fetch_row ( $xr ) ) {
		
		?>
														
														
													<hr/>	
														
														<a  target="_blank"
															href="<?php echo odbc_result($xr,"qc_ref_file_path") ?>">
														<?php
														echo "Attachment ".$d;// odbc_result ( $xr, "qc_ref_file" );
														/*
		$f = pathinfo ( odbc_result ( $xr, "qc_ref_file_path" ) );
		print_r($f);
		if ($f ["extension"] == 'jpg' || $f ["extension"] == 'jpeg' || $f ["extension"] == 'png') {
			?>
														<img alt=""
																src="<?php echo odbc_result($xr,"qc_ref_file_path") ?>"
																class=" img-responsive blah" width="100px" />
														<?php
		} elseif ($f ["extension"] == "msg") {
			echo odbc_result ( $xr, "qc_ref_file" );
			echo '</br><i class="fa fa-envelope fa-2x"></i>';
		} else {
			echo odbc_result ( $xr, "qc_ref_file" );
			echo '</br><i class="fa fa-file fa-2x"></i>';
		}*/
		?>
														</a>
														
														
														
														<?php
		
		$d ++;
	}
	?>
															
														</td>
													</tr>



												</table>


											</div>


										</div>
									</div>


									<div class="col-md-6">
										<div class="widget">
											<div class="widget-title">

												<div>
													<input type="checkbox" checked="checked" name="qc_admin_only"> QC Admin Only
													With Defect <a id="direct_comment"
														class="btn direct_comment  pull-right"
														title="Proceed only with comment.">Proceed only with
														comment <i class="fa fa-chevron-right "></i>
													</a>

												</div>
												<br /> <i class="fa fa-list"></i> DEFECT LIST
											</div>
											<div class="padded">



												<div class="tree well">
													<?php
	
	$SQL = "SELECT a.defect_group, b.description FROM tbl_qc_defect a left join tbl_qc_defect_group b  on a.defect_group=b.code
														GROUP BY a.defect_group, b.description
														";
	
	$RES = odbc_exec ( $conn_db, $SQL );
	if (odbc_num_rows ( $RES ) > 0) {
		$i = 0;
		echo '<ul>';
		while ( odbc_fetch_row ( $RES ) ) {
			$defect_group = odbc_result ( $RES, "defect_group" );
			$description = odbc_result ( $RES, "description" );
			echo '<li>
																		<span><i class="icon-folder-close"></i> ' . strtoupper ( $defect_group . ' - ' . $description ) . ' </span> 
																		<ul>
																	';
			$i ++;
			$query = "SELECT * FROM tbl_qc_defect where defect_group='$defect_group'";
			$RS = odbc_exec ( $conn_db, $query );
			while ( odbc_fetch_row ( $RS ) ) {
				$defect_code = odbc_result ( $RS, 'defect_code' );
				
				echo '<li><span><i class="icon-minus-sign"></i> <strong>' . odbc_result ( $RS, "defect" ) . '</strong>
																			</span>';
				
				$query_expla = "SELECT * FROM tbl_qc_defect_explanation where defect_code='$defect_code' order by explanation ";
				$exp_code = '';
				$rs_ex = odbc_exec ( $conn_db, $query_expla );
				if (odbc_num_rows ( $rs_ex ) > 0) {
					echo '<ul><li><span>';
					while ( odbc_fetch_row ( $rs_ex ) ) {
						$exp_code = odbc_result ( $rs_ex, 'explanation_code' );
						echo '	
																					<span><i class="icon-leaf"></i>
																					<input type="checkbox" name="chk_exp[]" class="chk_def" value="' . odbc_result ( $rs_ex, "sl" ) . '" 	/>' . odbc_result ( $rs_ex, 'explanation' ) . '</span>';
					}
					echo ' </span></li></ul>';
				}
			}
			
			echo "</ul></li>";
		}
		echo "</ul>";
	}
	?>
														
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
		</div>
		</form>


	<?php
}
function qc_admin_entry_form_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	$chk_exp = $_POST ['chk_exp'];
	$entry_date = date ( 'Y-m-d' );
	
	$qc_admin_only = 0;
	if (isset ( $_POST ['qc_admin_only'] )) {
		$qc_admin_only = 1;
	}
	$qc_responsible = '';
	
	$value = '';
	
	foreach ( $chk_exp as $k => $v ) {
		$explanation_code = ReturnFieldValue ( "tbl_qc_defect_explanation", "sl=$v", "explanation_code" );
		$defect_code = ReturnFieldValue ( "tbl_qc_defect_explanation", "sl=$v", "defect_code" );
		
		/* If QC admin think that he will provide feedback for this particular qc request then qc_responsible will be Qc admin ID. */
		
		if ($qc_admin_only == 0) {
			$qc_responsible = ReturnFieldValue ( "tbl_qc_defect", "defect_code='$defect_code'", "qc_responsible" );
		} else {
			$qc_responsible = $user_id;
		}
		
		$value .= "('$qc_req_code','$defect_code','$explanation_code','$user_id','$entry_date','$qc_responsible',$qc_admin_only),";
	}
	
	$value = rtrim ( $value, ',' );
	
	$SQL = "INSERT INTO tbl_qc_request_dtls
							(qc_req_code,defect_code,explanation_code,user_id,entry_date, qc_responsible, qc_admin_only)
							VALUES
							$value";
	
	odbc_exec ( $conn_db, $SQL );
	
	qc_mail_generate_qc_admin ( $qc_req_code ); // Email Processing
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}

/* QC Admin Direct Comment Submit */
/* If QC admin think that there is not need to distribute any QC Request then he will save the QC Request with only his comment. */
function qc_admin_direct_comment_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	$direct_proceed_comment = $_POST ['direct_proceed_comment'];
	$entry_date = date ( 'Y-m-d' );
	
	$SQL = "UPDATE tbl_qc_request
					SET qc_status=6, qc_admin_process_date='$entry_date'
					WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL );
	
	$SQL = "INSERT INTO tbl_qc_request_dtls
				(qc_req_code, defect_code, qc_status,proceed_comment,user_id,entry_date,qc_admin_process_date)
			VALUES ('$qc_req_code','',6,'$direct_proceed_comment','$user_id','$entry_date','$entry_date')";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		
		qc_mail_for_proceed ( $qc_req_code, '' );
		
		odbc_exec ( $conn_db, $SQL );
		
		// qc_mail_generate_qc_admin($qc_req_code); //Email Processing
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
}
/*
 * Functin Name: QC Admin Edit LIST
 * Description: This list will show those data which is not complete and saved by QC Admin
 *
 */
function qc_admin_edit_list() {
	?>
	<div class="main-area">
			<div class="table-content">
				<div class="container">
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4>
								<i class="fa fa-list fa-border"></i> QC Claim Request List For
								Update
							</h4>
						</div>
						<div class="panel-body">
					
	<?php
	require ('admin/connection.php');
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	$sql = "SELECT qd.sl,qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last 
		FROM tbl_qc_request qd
		LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
		LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
		WHERE  qd.qc_status<>3 AND qd.qc_req_code in(SELECT qc_req_code FROM tbl_qc_request_dtls WHERE user_id='$user_id')
		GROUP BY
		qd.sl,qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last 
		ORDER BY qd.sl
		";
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '
			<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-1">
				<thead>
					<tr>
						<th>Request Code</th>
						<th>Customer Code</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Image</th>
						
						<th>Action</th>
					</tr>
				</thead>
				<tbody>';
	
	while ( odbc_fetch_row ( $rs ) ) {
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		$img_path = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "img_path" );
		if ($img_path == '')
			$img_path = "qc_defect_image/no_img.jpg";
		
		echo '
					<tr>
						<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
						<td>' . odbc_result ( $rs, "cust_code" ) . '</td>
						<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td><a class="fancybox cloud-zoom" rel="gallery1" href="' . $img_path . '" >					
							<img id="blah" src="' . $img_path . '" alt="" class=" img-responsive" style="height:30px;"/>
							</a>	
						
						</td>
						<td>
							<form method="POST" action="home.php">
								<input type="hidden" name="sql" value="qc_admin_edit_form">
								
								<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '">

								<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
								<input type="hidden" name="cust_code" value="' . odbc_result ( $rs, "cust_code" ) . '">
								<input type="hidden" name="cust_item_no" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
								<button class="" type="submit">
									<i class="fa fa-edit"></i>
								</button>
							</form>
						
						</td>
						
					</tr>
			';
	}
	echo '</tbody></table>';
	
	?>
	</div>
					</div>
				</div>

	<?php
}
function qc_admin_edit_form() {
	require ('admin/connection.php');
	
	$qc_req_code1 = $_POST ["qc_req_code"];
	$defect_qty = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "defect_qty" );
	$cust_code1 = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "cust_code" );
	$cust_item_no1 = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "cust_item_no" );
	$request_date = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "entry_date" );
	$img_path = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code1'", "img_path" );
	
	$qc_admin_only = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code1' group by qc_admin_only", "qc_admin_only" );
	
	if ($img_path == '')
		$img_path = "qc_defect_image/no_img.jpg";
	
	$season_1p = substr ( $qc_req_code1, 0, 2 );
	$season_2p = substr ( $qc_req_code1, 2, 2 );
	
	?>


	<div class="sidebar">
					<form class="ajaxTwo" id="qc_request_form" action="home.php"
						method="post">
						<input type="hidden" name="sql" value="qc_admin_edit_form_submit" />
						<input type="hidden" name="qc_req_code" id="qc_req_code"
							value="<?php echo $qc_req_code1; ?>"> <input type="hidden"
							name="user_from_id"
							value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

						<ul>
							<li><a href="home.php?m=home" class="btn"><img alt=""
									src="images/dashboard24x24.png" title="Dashboard"></a></li>
							<li>
								<div style="color: #ACACAC; text-align: center;" id="loading">
									<img src="images/loading_transparent.gif"><br /> loading..
								</div>
							</li>

							<button type="submit" class="btn" id="defect_submit" value="Save"
								disabled>
								<li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li>
							</button>

							<li><a id="delete" class="btn"><i class="fa fa-times fa-2x"></i></a></li>


						</ul>
				
				</div>


				<div class="main-area">
					<div class="table-content">
						<div class="container">
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4>
										<i class="fa fa-list fa-border"></i> Define Explanation QC
										Claim Request
									</h4>

								</div>
								<div id="msg"></div>
								<div class="panel-body">

									<div class="container">
										<div class="row">
											<div class="col-md-5">
												<div class="widget">
													<div class="widget-title">
														<span class="alert alert-success pull-right fa-2x">Request ID: <?php echo $qc_req_code1; ?></span>

													</div>
													<div class="padded">
														<table class="table table-condensed">
															<tr>
																<td>Season</td>
																<td>: <?php echo substr($qc_req_code1, 0, 4); ?></td>
															</tr>
															<tr>
																<td>Customer</td>
																<td>: <?php
	$cust_name = ReturnFieldValue ( "tbl_customer", "cust_code='$cust_code1'", "cust_name" );
	echo $cust_code1 . ' - ' . $cust_name;
	?></td>
															</tr>
															<tr>
																<td>Customer Article No</td>
																<td>: <?php echo $cust_item_no1; ?></td>
															</tr>
															<tr>
																<td>Customer PO</td>
																<td>: <?php
	$SQL = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code1' GROUP By cust_po_no ";
	$po_list = '';
	$rs = odbc_exec ( $conn_db, $SQL );
	while ( odbc_fetch_row ( $rs ) ) {
		echo odbc_result ( $rs, "cust_po_no" ) . '<br />';
		$po_list .= "'" . odbc_result ( $rs, "cust_po_no" ) . "' ,";
	}
	$po_list = rtrim ( $po_list, " ," );
	?></td>
															</tr>
															<tr>
																<td>Order Quantity</td>
																<td>: <?php
	$order_quantity = ReturnFieldValue ( "tbl_order", " cust_code='$cust_code1' AND cust_item_no='$cust_item_no1' AND cust_po_no in($po_list)", "sum(totalQty)" );
	
	echo $order_quantity;
	?></td>
															</tr>
															<tr>
																<td>Defect Quantity</td>
																<td>: <?php echo $defect_qty; ?></td>
															</tr>
															<tr>
																<td>Request Date</td>
																<td>: <?php echo $request_date; ?></td>
															</tr>
															<tr>
																<td>Remarks</td>
																<td>: <?php
	echo $remarks = ReturnFieldValue ( "tbl_qc_request", " qc_req_code='$qc_req_code1' ", " remarks " );
	?></td>
															</tr>

															<tr>
																<td colspan=2>Attachment
																	<?php
	
	$q = "SELECT * FROM [tbl_qc_request_attachment] where qc_req_code='$qc_req_code1'";
	$xr = odbc_exec ( $conn_db, $q );
	$d = 0;
	while ( odbc_fetch_row ( $xr ) ) {
		
		?>



<div class="thumbnail">
																		<a class="fancybox cloud-zoom" rel="gallery1"
																			href="<?php echo odbc_result($xr,"qc_ref_file_path") ?>">
<?php
		$f = pathinfo ( odbc_result ( $xr, "qc_ref_file_path" ) );
		if ($f ["extension"] == 'jpg' || $f ["extension"] == 'jpeg' || $f ["extension"] == 'png') {
			?>
<img alt="" src="<?php echo odbc_result($xr,"qc_ref_file_path") ?>"
																			class=" img-responsive blah" width="100px" />
<?php
		} elseif ($f ["extension"] == "msg") {
			echo odbc_result ( $xr, "qc_ref_file" );
			echo '</br><i class="fa fa-envelope fa-2x"></i>';
		} else {
			echo odbc_result ( $xr, "qc_ref_file" );
			echo '</br><i class="fa fa-file fa-2x"></i>';
		}
		?>
</a>
																	</div>

<?php
		
		$d ++;
	}
	?>
																</td>
															</tr>

														</table>


													</div>
												</div>
											</div>


											<div class="col-md-6">
												<div class="widget">
													<div class="widget-title">
														<span class="pull-right"> <input type="checkbox"
															name="qc_admin_only"
															<?php if($qc_admin_only==1) echo "checked"; ?>> QC Admin
															Only With Defect
														</span> <br /> <i class="fa fa-list"></i> DEFECT LIST
													</div>
													<div class="padded">

														<div class="tree well">
													<?php
	
	$expla_array = array ();
	$sql_exp = "SELECT explanation_code FROM tbl_qc_request_dtls where qc_req_code ='$qc_req_code1' ";
	$exp_rs = odbc_exec ( $conn_db, $sql_exp );
	while ( odbc_fetch_row ( $exp_rs ) ) {
		
		$expla_array [] = odbc_result ( $exp_rs, 'explanation_code' );
	}
	$SQL = "SELECT a.defect_group, b.description FROM tbl_qc_defect a left join tbl_qc_defect_group b  on a.defect_group=b.code
														GROUP BY a.defect_group, b.description
														";
	
	$RES = odbc_exec ( $conn_db, $SQL );
	if (odbc_num_rows ( $RES ) > 0) {
		$i = 0;
		echo '<ul>';
		while ( odbc_fetch_row ( $RES ) ) {
			$defect_group = odbc_result ( $RES, "defect_group" );
			$description = odbc_result ( $RES, "description" );
			echo '<li>
																		<span><i class="icon-folder-close"></i>' . strtoupper ( $defect_group . ' - ' . $description ) . ' </span> 
																		<ul>
																	';
			$i ++;
			$query = "SELECT * FROM tbl_qc_defect where defect_group='$defect_group'";
			$RS = odbc_exec ( $conn_db, $query );
			while ( odbc_fetch_row ( $RS ) ) {
				$defect_code = odbc_result ( $RS, 'defect_code' );
				
				echo '<li><span><i class="icon-minus-sign"></i> <strong>' . odbc_result ( $RS, "defect" ) . '</strong>
																			</span>';
				
				$query_expla = "SELECT * FROM tbl_qc_defect_explanation where defect_code='$defect_code' order by explanation ";
				$exp_code = '';
				$rs_ex = odbc_exec ( $conn_db, $query_expla );
				if (odbc_num_rows ( $rs_ex ) > 0) {
					echo '<ul><li><span>';
					while ( odbc_fetch_row ( $rs_ex ) ) {
						$exp_code = odbc_result ( $rs_ex, 'explanation_code' );
						echo '	
																					<span><i class="icon-leaf"></i>
																					<input type="checkbox" name="chk_exp[]" class="chk_def" value="' . odbc_result ( $rs_ex, "sl" ) . '" ' . (in_array ( $exp_code, $expla_array ) ? ' checked="checked"' : '') . ' />' . odbc_result ( $rs_ex, 'explanation' ) . '</span>';
					}
					echo ' </span></li></ul>';
				}
			}
			
			echo "</ul></li>";
		}
		echo "</ul>";
	}
	?>
														
										</div>

														<!-- tree end -->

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

	<?php
}
function qc_admin_edit_form_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	$chk_exp = $_POST ['chk_exp'];
	$entry_date = date ( 'Y-m-d' );
	
	$value = '';
	
	$qc_admin_only = 0;
	if (isset ( $_POST ['qc_admin_only'] )) {
		$qc_admin_only = 1;
	}
	$qc_responsible = '';
	
	/* Insert into history */
	
	$SQL_his = "INSERT INTO tbl_qc_request_dtls_history 
						SELECT * FROM tbl_qc_request_dtls WHERE qc_req_code in('$qc_req_code')";
	odbc_exec ( $conn_db, $SQL_his );
	
	/*
	 * 1. Insert existing explanation code in an array
	 * 2. Insert Newly selected explanation code in an array
	 * 3. Compare Between them.
	 * 4. IF there are any code can be found which is not available in Newly selected array then that will be deleted. On the other hand if there are any code can be found in new array which is not available in existing array then it will be inserted.
	 */
	
	/* Create existing array */
	$existing_rs = odbc_exec ( $conn_db, "SELECT explanation_code FROM tbl_qc_request_dtls WHERE qc_req_code in('$qc_req_code')" );
	while ( odbc_fetch_row ( $existing_rs ) ) {
		$existing_araay [] = odbc_result ( $existing_rs, "explanation_code" );
	}
	/* Create Array for new list */
	
	foreach ( $chk_exp as $k => $v ) {
		$new_array [] = ReturnFieldValue ( "tbl_qc_defect_explanation", "sl=$v", "explanation_code" );
	}
	
	$delete_list = array_diff ( $existing_araay, $new_array ); // list which is not available in New array
	
	$insert_list = array_diff ( $new_array, $existing_araay ); // list which is not available in existing array
	
	/* Delete form tbl_qc_request_dtls */
	$explanation_code_d = '';
	$size = sizeof ( $delete_list );
	if ($size > 0) {
		
		foreach ( $delete_list as $k => $v ) {
			$explanation_code_d .= "'" . $v . "' ,";
		}
		$explanation_code_d = rtrim ( $explanation_code_d, " ," );
		
		$SQL_del = "DELETE FROM tbl_qc_request_dtls WHERE qc_req_code in('$qc_req_code') and explanation_code in($explanation_code_d)";
		odbc_exec ( $conn_db, $SQL_del );
	}
	$explanation_code_i = '';
	
	$size1 = sizeof ( $insert_list );
	if ($size1 > 0) {
		
		foreach ( $insert_list as $k => $v ) {
			$explanation_code = $v;
			$explanation_code_i .= "'" . $v . "' ,";
			$defect_code = ReturnFieldValue ( "tbl_qc_defect_explanation", "explanation_code='$v'", "defect_code" );
			
			if ($qc_admin_only == 0) {
				$qc_responsible = ReturnFieldValue ( "tbl_qc_defect", "defect_code='$defect_code'", "qc_responsible" );
			} else {
				$qc_responsible = $user_id;
			}
			
			$value .= "('$qc_req_code','$defect_code','$explanation_code','$user_id','$entry_date','$qc_responsible',$qc_admin_only),";
			
			// $value.="('$qc_req_code','$defect_code','$explanation_code','$user_id','$entry_date'),";
		}
		
		$value = rtrim ( $value, ',' );
		$explanation_code_i = rtrim ( $explanation_code_i, " ," );
		
		$SQL = "INSERT INTO tbl_qc_request_dtls
								(qc_req_code,defect_code,explanation_code,user_id,entry_date,qc_responsible,qc_admin_only)
								VALUES
								$value";
		
		odbc_exec ( $conn_db, $SQL );
	}
	
	qc_admin_update_mail ( $qc_req_code, $explanation_code_i, $explanation_code_d );
	
	// qc_mail_generate_ib($qc_req_code); //Email Processing
	
	if (! odbc_error ()) {
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}

/* Update mail */
function qc_admin_direct_delete_submit() {
	require ('admin/connection.php');
	
	$qc_req_code = $_POST ['qc_req_code'];
	$sql = "DELETE FROM tbl_qc_request_dtls where qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $sql );
}
function qc_admin_update_mail($qc_req_code, $explanation_code_i, $explanation_code_d) {
	require ('admin/connection.php');
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	if (strlen ( $explanation_code_i ) > 0) {
		$serial = 0;
		$SQL = "  SELECT		qc_responsible,user_email,user_name
				FROM		view_qc_request_details
				WHERE		qc_req_code='$qc_req_code' 
				AND 		explanation_code in($explanation_code_i)
				GROUP BY 	qc_responsible,user_email,user_name
			";
		
		$rs = odbc_exec ( $conn_db, $SQL );
		$r_email = '';
		$r_name = '';
		$r_id = '';
		WHILE ( odbc_fetch_row ( $rs ) ) {
			$email_body = '';
			$email_message = '';
			
			$r_email = odbc_result ( $rs, 'user_email' );
			$r_name = odbc_result ( $rs, 'user_name' );
			$r_id = odbc_result ( $rs, 'qc_responsible' );
			$qry = "
					SELECT		cust_name,season,cust_item_no,defect_code,defect,qc_responsible,user_email,user_name
					FROM		view_qc_request_details
					WHERE		qc_req_code='$qc_req_code' AND user_email='$r_email'
					AND 		explanation_code in($explanation_code_i)
					GROUP BY	cust_name,season,cust_item_no,defect_code,defect,qc_responsible,user_email,user_name
					";
			
			$rss = odbc_exec ( $conn_db, $qry );
			
			$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has revised/edited QC Request {' . $qc_req_code . '} for your farther corrective and necessary action. Please see below for details.
					<br/>
					<br/>
					';
			$email_body .= '<table class="table table-bordered table-condensed">
							<tr>
								<th>Customer</th>
								<th>Season</th>
								<th>Customer Item No</th>
								<th>Customer PO No</th>
								<th>Defect Code</th>
								<th>Defect</th>
								<th>Explanation</th>
							</tr>
						';
			WHILE ( odbc_fetch_row ( $rss ) ) {
				
				/* Cust PO start */
				
				$SQL_Query1 = "SELECT cust_po_no FROM tbl_qc_req_po_info
									WHERE		qc_req_code='$qc_req_code'
									group by cust_po_no
									";
				
				$result = odbc_exec ( $conn_db, $SQL_Query1 );
				$cust_po_no = '';
				$cust_po = array ();
				while ( odbc_fetch_row ( $result ) ) {
					$cust_po [] = odbc_result ( $result, 'cust_po_no' );
				}
				$cust_po_no = implode ( ', ', $cust_po );
				
				/* cust PO end */
				
				$defect_code = odbc_result ( $rss, "defect_code" );
				
				$SQL_Query = "SELECT explanation FROM view_qc_request_details
									WHERE		qc_req_code='$qc_req_code' AND defect_code='$defect_code' AND 		explanation_code in($explanation_code_i)
									GROUP BY explanation";
				
				$exp_rs = odbc_exec ( $conn_db, $SQL_Query );
				$explanation = '';
				$exp_arr = array ();
				while ( odbc_fetch_row ( $exp_rs ) ) {
					$exp_arr [] = odbc_result ( $exp_rs, 'explanation' );
				}
				$explanation = implode ( ', ', $exp_arr );
				
				$email_body .= '<tr>
										<td>' . odbc_result ( $rss, "cust_name" ) . '</td>
										<td>' . substr ( $qc_req_code, 0, 4 ) . '</td>
										<td>' . odbc_result ( $rss, "cust_item_no" ) . '</td>
										<td>' . $cust_po_no . '</td>
										<td>' . odbc_result ( $rss, "defect_code" ) . '</td>
										<td>' . odbc_result ( $rss, "defect" ) . '</td>
										<td>' . $explanation . '</td>
									 </tr>';
			}
			$email_body .= '</table>';
			
			$email_body .= ' <br>
						login OMS please <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i><br/>';
			
			$to = $r_email;
			$cc = $user_email;
			$subject = "Notification for QC Claim Correction. Request No." . $qc_req_code . " (REVISED)";
			$email_message = $email_body;
			
			$serial ++;
			$email_message;
			
			e_mail ( $to, $cc, $subject, $email_message );
			
			$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
			$user_id = $_SESSION ['SESS_MEMBER_ID'];
			
			$d_time = date ( 'Y-m-d H:i:s' );
			
			$SQLx = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";
			
			odbc_exec ( $conn_db, $SQLx );
			
			$eml = $to . "','" . $cc;
			$sql2 = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$eml')
  ";
			
			$rs2 = odbc_exec ( $conn_db, $sql2 );
			
			$value = "";
			
			while ( odbc_fetch_row ( $rs2 ) ) {
				$e_user_id = odbc_result ( $rs2, 'user_id' );
				$e_user_email = odbc_result ( $rs2, 'user_email' );
				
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
	}
	
	if (strlen ( $explanation_code_d ) > 0) {
		$serial = 0;
		$SQL = "  SELECT		qc_responsible,user_email,user_name
				FROM		view_qc_request_details_history
				WHERE		qc_req_code='$qc_req_code' 
				AND 		explanation_code in($explanation_code_d)
				GROUP BY 	qc_responsible,user_email,user_name
			";
		
		$rs = odbc_exec ( $conn_db, $SQL );
		$r_email = '';
		$r_name = '';
		$r_id = '';
		WHILE ( odbc_fetch_row ( $rs ) ) {
			$email_body = '';
			$email_message = '';
			
			$r_email = odbc_result ( $rs, 'user_email' );
			$r_name = odbc_result ( $rs, 'user_name' );
			$r_id = odbc_result ( $rs, 'qc_responsible' );
			$qry = "
					SELECT		cust_name,season,cust_item_no,defect_code,defect,qc_responsible,user_email,user_name
					FROM		view_qc_request_details_history
					WHERE		qc_req_code='$qc_req_code' AND user_email='$r_email' AND explanation_code in($explanation_code_d)
					GROUP BY	cust_name,season,cust_item_no,defect_code,defect,qc_responsible,user_email,user_name
					";
			
			$rss = odbc_exec ( $conn_db, $qry );
			
			$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has revised/edited QC Request {' . $qc_req_code . '} and removed the following information. Please take corrective and necessary action if needed.
					<br/>
					<br/>
					';
			$email_body .= '<table class="table table-bordered table-condensed">
							<tr>
								<th>Customer</th>
								<th>Season</th>
								<th>Customer Item No</th>
								<th>Customer PO No</th>
								<th>Defect Code</th>
								<th>Defect</th>
								<th>Explanation</th>
							</tr>
						';
			WHILE ( odbc_fetch_row ( $rss ) ) {
				
				/* Cust PO start */
				
				$SQL_Query1 = "SELECT cust_po_no FROM tbl_qc_req_po_info
									WHERE		qc_req_code='$qc_req_code'
									group by cust_po_no
									";
				
				$result = odbc_exec ( $conn_db, $SQL_Query1 );
				$cust_po_no = '';
				$cust_po = array ();
				while ( odbc_fetch_row ( $result ) ) {
					$cust_po [] = odbc_result ( $result, 'cust_po_no' );
				}
				$cust_po_no = implode ( ', ', $cust_po );
				
				/* cust PO end */
				
				$defect_code = odbc_result ( $rss, "defect_code" );
				
				$SQL_Query = "SELECT explanation FROM view_qc_request_details_history
									WHERE		qc_req_code='$qc_req_code' AND defect_code='$defect_code' AND explanation_code in($explanation_code_d)
									GROUP BY explanation";
				
				$exp_rs = odbc_exec ( $conn_db, $SQL_Query );
				$explanation = '';
				$exp_arr = array ();
				while ( odbc_fetch_row ( $exp_rs ) ) {
					$exp_arr [] = odbc_result ( $exp_rs, 'explanation' );
				}
				$explanation = implode ( ', ', $exp_arr );
				
				$email_body .= '<tr>
										<td>' . odbc_result ( $rss, "cust_name" ) . '</td>
										<td>' . substr ( $qc_req_code, 0, 4 ) . '</td>
										<td>' . odbc_result ( $rss, "cust_item_no" ) . '</td>
										<td>' . $cust_po_no . '</td>
										<td>' . odbc_result ( $rss, "defect_code" ) . '</td>
										<td>' . odbc_result ( $rss, "defect" ) . '</td>
										<td>' . $explanation . '</td>
									 </tr>';
			}
			$email_body .= '</table>';
			
			$email_body .= ' <br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i><br/>';
			
			$to = $r_email;
			$cc = $user_email;
			$subject = "Notification for QC Claim Correction. Request No." . $qc_req_code;
			$email_message = $email_body;
			
			$serial ++;
			$email_message;
			
			e_mail ( $to, $cc, $subject, $email_message );
			
			$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
			$user_id = $_SESSION ['SESS_MEMBER_ID'];
			
			$d_time = date ( 'Y-m-d H:i:s' );
			
			$SQLx = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";
			
			odbc_exec ( $conn_db, $SQLx );
			
			$eml = $to . "','" . $cc;
			$sql2 = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$eml')
  ";
			
			$rs2 = odbc_exec ( $conn_db, $sql2 );
			
			$value = "";
			
			while ( odbc_fetch_row ( $rs2 ) ) {
				$e_user_id = odbc_result ( $rs2, 'user_id' );
				$e_user_email = odbc_result ( $rs2, 'user_email' );
				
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
	}
}

/*
 * functon QC observation list
 * Description: QC user when get any request from QC Admin for observation they will get list here.
 */
function qc_observation_list() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	?>

	<div class="sidebar">
					<ul>
						<li><a href="home.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>
						<li>
							<div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div>
						</li>
					</ul>
				</div>
				<div class="main-area">
					<div class="table-content">
						<div class="container">
							<div class="panel panel-default">
								<div class="panel-heading">Observation Request List</div>
								<div class="panel-body">
										
						<?php
	require ('admin/connection.php');
	//qd.qc_responsible='$user_id' AND
	$sql = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last ,qd.qc_responsible, qd.defect_qty
							FROM view_qc_request_details qd
							LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
							LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
							WHERE qd.qc_responsible IS NOT NULL AND qd.qc_status=1
							GROUP BY
							qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.qc_responsible, qd.defect_qty
							ORDER BY qc_req_code DESC";
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '
								<table class="table table-condensed table-bordered table-hover table-datatable table-heading" id="datatable-4">
									<thead>
										<tr>
											<th>REQUEST CODE</th>
											<th>REQUEST DATE</th>
											<th>CUSTOMER</th>
											<th>QUANTITY</th>
											<th>EXPLANATION</th>
											<th>CUST PO</th>
											
										<tr>
									</thead>
									<tbody>									
							';
	
	while ( odbc_fetch_row ( $rs ) ) {
		
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		$cust_code = odbc_result ( $rs, "cust_code" );
		$defect_qty = odbc_result ( $rs, "defect_qty" );
		
		/* GET Customer PO */
		$SQL_Cust_po = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no ";
		
		$rs_po = odbc_exec ( $conn_db, $SQL_Cust_po );
		$cust_po_no = '';
		$cust_po_for_shop_order = '';
		$po_list = '';
		while ( odbc_fetch_row ( $rs_po ) ) {
			
			$cust_po_no .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
			$cust_po_for_shop_order .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
			$po_list .= "'" . odbc_result ( $rs_po, "cust_po_no" ) . "', ";
		}
		$cust_po_no = rtrim ( $cust_po_no, ',' );
		$cust_po_for_shop_order = rtrim ( $cust_po_for_shop_order, ", " );
		$po_list = rtrim ( $po_list, ", " );
		/* GET Customer PO End */
		
		/* GET Explanations */
		$SQL_exp = "SELECT defect, defect_code, explanation_code,explanation FROM [view_qc_request_details] 
						WHERE qc_req_code='$qc_req_code'  GROUP BY defect, defect_code,explanation_code,explanation
						 order by defect, defect_code,explanation_code,explanation ";
		
		$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
		$explanation = '';
		$def = "";
		$def_name = "";
		while ( odbc_fetch_row ( $rs_exp ) ) {
			
			if ($def == odbc_result ( $rs_exp, "defect_code" )) {
				$def_name == "";
			} else {
				$def = odbc_result ( $rs_exp, "defect_code" );
				$def_name = '<li>' . odbc_result ( $rs_exp, "defect_code" ) . "->";
				$explanation = rtrim ( $explanation, ', ' );
			}
			
			$explanation .= $def_name . odbc_result ( $rs_exp, "explanation" ) . ", ";
		}
		$explanation = rtrim ( $explanation, ', ' );
		
		/* GET Shop Order End */
		
		$cust_item_no = odbc_result ( $rs, "cust_item_no" );
		$order_quantity = ReturnFieldValue ( "tbl_order", " cust_code='$cust_code' AND cust_item_no='$cust_item_no' AND cust_po_no in($po_list)", "sum(totalQty)" );
		
		$request_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date" ) ) );
		
		echo '<tr>
										<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
										<td>' . $request_date . '</td>
										<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
										<td>' . $defect_qty . ' in ' . $order_quantity . '</td>
										<td>' . $explanation . '</td>
										<td>' . $cust_po_for_shop_order . '</td>
										<td><a class="btn btn-primary" href="home.php?m=' . md5 ( 'qc_observation_form' ) . '&qc_req_code=' . odbc_result ( $rs, "qc_req_code" ) . '">Go</a></td>
									 </tr>';
	}
	echo '</tbody>
								</table>';
	?>
								</div>
							</div>
						</div>
					</div>
				</div>
	<?php
}

/*
 * Function :QC Observatin Form
 * Description: This form will be available for QC end user who will give feedback and Action against Defect.
 */
function qc_observation_form($qc_req_code, $defect_code = "") {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	?>

	<div class="sidebar">
					<ul>
						<li><a href="home.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>
						<li>
							<div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div>
						</li>

					</ul>
				</div>

				<form action="home.php" method="post">
					<input type="hidden" name="sql" value="qc_observation_form_submit" />
					<input type="hidden" name="user_from_id"
						value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

					<div class="main-area">
						<div class="table-content">
							<div class="container">
								<div class="panel panel-default">
									<div class="panel-heading">
										<i class="fa fa-list fa-border"></i> QC Claim Request List <span
											class="pull-right"><button class="btn btn-primary"
												id="qc_ob_submit">
												<i class="fa fa-save fa-x"></i> SAVE
											</button></span>

									</div>
									<div class="panel-body">
										
						<?php
require('admin/connection.php');
$condition = "";
if ($defect_code != "")
    $condition = "and qd.defect_code='$defect_code'";
//qd.qc_responsible='$user_id' AND 
$sql = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last ,qd.qc_responsible
                            FROM view_qc_request_details qd
                            LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
                            LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
                            WHERE qd.qc_status=1 
                            AND qd.qc_req_code='$qc_req_code'
                            GROUP BY
                            qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.qc_responsible
                            ";
$rs  = odbc_exec($conn_db, $sql);

echo '
        <table class="table table-condensed table-bordered table-datatable table-heading">
            <thead>
                <tr>
                    <th>
                        Observation
                    </th>
                <tr>
            </thead>
            <tbody>    ';
$i = 0;
while (odbc_fetch_row($rs)) {
    
    $cust_item_no = odbc_result($rs, "cust_item_no");
    $cust_code    = odbc_result($rs, "cust_code");
    $qc_req_code  = odbc_result($rs, "qc_req_code");
    $img_path     = ReturnFieldValue("tbl_qc_request", "qc_req_code='$qc_req_code'", "img_path");
    
    if ($img_path == '')
        $img_path = 'qc_defect_image/no_img.jpg';
    
    $request_date = ReturnFieldValue("tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date");
    $defect_qty   = ReturnFieldValue("tbl_qc_request", "qc_req_code='$qc_req_code'", "defect_qty");
    
    /* GET Customer PO */
    /* $SQL_Cust_po="SELECT cust_po_no FROM tbl_qc_request_dtls WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no "; */
    
    $SQL_Cust_po = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no ";
    
    $rs_po                  = odbc_exec($conn_db, $SQL_Cust_po);
    $cust_po_no             = '';
    $cust_po_for_shop_order = '';
    while (odbc_fetch_row($rs_po)) {
        
        $cust_po_no .= odbc_result($rs_po, "cust_po_no") . " ,";
        $cust_po_for_shop_order .= odbc_result($rs_po, "cust_po_no") . "', '";
    }
    $cust_po_no             = rtrim($cust_po_no, ",");
    $cust_po_for_shop_order = rtrim($cust_po_for_shop_order, ", '");
    /* GET Customer PO End */
    
    /* GET Shop order */
    //$SQL_shop = "SELECT shop_order_no FROM tbl_order WHERE cust_po_no in('$cust_po_for_shop_order') and (ord_season+cast(ord_season_year as nvarchar(40))=LEFT('$qc_req_code', 4)) and cust_code='$cust_code'  GROUP BY shop_order_no ";
    $SQL_shop = "SELECT shop_order_no FROM tbl_qc_req_shop_order_info WHERE qc_req_code= '$qc_req_code'";
    
    $rs_shop_order = odbc_exec($conn_db, $SQL_shop);
    $shop_order_no = '';
    while (odbc_fetch_row($rs_shop_order)) {
        
        $shop_order_no .= odbc_result($rs_shop_order, "shop_order_no") . ", ";
    }
    $shop_order_no = rtrim($shop_order_no, ',');
    
    /* GET Shop Order End */
    
    /* GET Article */
    $SQL_shop = "SELECT apex_sales_part FROM tbl_order WHERE cust_po_no in('$cust_po_for_shop_order') and cust_item_no in('$cust_item_no') GROUP BY apex_sales_part ";
    
    $rs_article       = odbc_exec($conn_db, $SQL_shop);
    $apex_sales_part  = '';
    $apex_sales_partx = '';
    while (odbc_fetch_row($rs_article)) {
        
        $apex_sales_part .= odbc_result($rs_article, "apex_sales_part") . " ,";
        $apex_sales_partx .= "'" . odbc_result($rs_article, "apex_sales_part") . "' ,";
    }
    $apex_sales_part  = rtrim($apex_sales_part, ",");
    $apex_sales_partx = rtrim($apex_sales_partx, ",");
    
    /* GET Article End */
    
    /* GET last */
    $SQL_shop = "SELECT last FROM tbl_article_last WHERE apex_sales_part in($apex_sales_partx) GROUP BY last ";
    
    $rs_last = odbc_exec($conn_db, $SQL_shop);
    $last    = '';
    while (odbc_fetch_row($rs_last)) {
        
        $last .= odbc_result($rs_last, "last") . " ,";
    }
    $last = rtrim($last, ",");
    
    /* GET last End */
    
    /* GET Admin Distribution Date */
    $SQL_exp = "SELECT entry_date FROM tbl_qc_request_dtls WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY entry_date ";
    
    $rs_dt          = odbc_exec($conn_db, $SQL_exp);
    $admin_dis_date = '';
    while (odbc_fetch_row($rs_dt)) {
        
        $admin_dis_date .= date("d-M-Y", strtotime(odbc_result($rs_dt, "entry_date"))) . " ,";
    }
    $admin_dis_date = rtrim($admin_dis_date, ",");
    
    /* GET Shop Order End */
    
    echo '
                                        <tr>
                                            <td>
                                            
                                            <table class="table table-condensed table-bordered stable-heading defect_observaion_list" >
                                                <tr>
                                                <td colspan="2" class="success">
                                                <div class="row-fluit">
                                                    <div class="col-md-4">
                                                        <strong> QC Request No :<input type="hidden" name="qc_req_code" value="' . odbc_result($rs, "qc_req_code") . '" > ' . odbc_result($rs, "qc_req_code") . '</strong>
                                                    </div>
                                                    <div class="col-md-4">
                                                    
                                                    
                                                    
                                                    </div>
                                                    <div class="col-md-4">
                                                        <span class="pull-right">Request Date: ' . date("d-M-Y", strtotime($request_date)) . '</span>
                                                    </div>
                                                </div>
                                                
                                                </td>
                                                </tr>
                                                <tr>
                                                    <th>Customer</th>
                                                    <td>' . strtoupper(odbc_result($rs, "cust_name")) . '</td>
                                                </tr>
                                                <tr>
                                                    <th>Customer Item No</th>
                                                    <td>' . odbc_result($rs, "cust_item_no") . '</td>
                                                </tr>
                                                <tr>
                                                    <th>Apex Sales Part</th>
                                                    <td>' . $apex_sales_part . '
                                                    &nbsp;&thinsp; &ensp; &emsp;<strong >Last :</strong>
                                                    <span>' . $last . '</span>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <th>Customer PO No</th>
                                                    <td>' . $cust_po_no . '</td>
                                                </tr>
                                                <tr>
                                                    <th>QC Admin Distribution Date: </th>
                                                    <td>' . $admin_dis_date . '</td>
                                                </tr>
                                                
                                                <tr>
                                                    <th>Order Quantity: </th>
                                                    <td>' . ReturnFieldValue("tbl_order", " cust_code='$cust_code' AND cust_item_no='$cust_item_no' AND cust_po_no in('$cust_po_for_shop_order')", "sum(totalQty)") . '
                                                    <span style="padding: 0 80px;"><strong>Defect Quantity : </strong>' . $defect_qty . '</span>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                
                                                <th>Shop Order No & Upper Info
                                                
';
    
    $q  = "SELECT * FROM [tbl_qc_request_attachment] where qc_req_code='$qc_req_code'";
    $xr = odbc_exec($conn_db, $q);
    $d  = 0;
    while (odbc_fetch_row($xr)) {        
?>
		 <a class="fancybox cloud-zoom" rel="gallery1" href="<?php echo odbc_result($xr, "qc_ref_file_path");
?>">
                                                            <?php
        $f = pathinfo(odbc_result($xr, "qc_ref_file_path"));
        if ($f["extension"] == 'jpg' || $f["extension"] == 'jpeg' || $f["extension"] == 'png') {
?>
                                                           <img alt=""
                                            src="<?php
            echo odbc_result($xr, "qc_ref_file_path");
?>"
                                            class=" img-responsive blah" width="100px" />
                                                            <?php
        } elseif ($f["extension"] == "msg") {
            echo odbc_result($xr, "qc_ref_file");
            echo '</br><i class="fa fa-envelope fa-2x"></i>';
        } else {
            echo odbc_result($xr, "qc_ref_file");
            echo '</br><i class="fa fa-file fa-2x"></i>';
        }
?>
                                                       </a>
                                                    
                                            
                                            <?php
        
        $d++;
    }
    
    echo '        
                                                </th>
                                                    <td>
                                                    
                                                    
                                                    ';
    
    /* GET Shop order */
    // cust_po_no in('$cust_po_for_shop_order') and cust_item_no in('$cust_item_no')  "
    
    $SQL_shop      = "SELECT o.shop_order_no, upper_leather_1,upper_leather_2,upper_leather_3,upper_leather_4,upper_leather_5 " . " FROM tbl_order o, tbl_qc_req_shop_order_info s   WHERE o.shop_order_no=s.shop_order_no AND qc_req_code='$qc_req_code' " . " GROUP BY  o.shop_order_no, upper_leather_1,upper_leather_2,upper_leather_3,upper_leather_4,upper_leather_5 ";
    $rs_shop_order = odbc_exec($conn_db, $SQL_shop);
    $shop_order_no = '';
    echo '<table class="table table-bordered table-condensed">
                                                    <tr>
                                                        <th>Shop Order No</th>
                                                        <th>Upper 1</th>
                                                        <th>Upper 2</th>
                                                        <th>Upper 3</th>
                                                        <th>Upper 4</th>
                                                        <th>Upper 5</th>
                                                    </tr>';
    while (odbc_fetch_row($rs_shop_order)) {
        
        $shop_order_no .= odbc_result($rs_shop_order, "shop_order_no") . ", ";
        echo '<tr>
                                                        <td>' . odbc_result($rs_shop_order, "shop_order_no") . '</td>
                                                        <td>' . odbc_result($rs_shop_order, "upper_leather_1") . '</td>
                                                        <td>' . odbc_result($rs_shop_order, "upper_leather_2") . '</td>
                                                        <td>' . odbc_result($rs_shop_order, "upper_leather_3") . '</td>
                                                        <td>' . odbc_result($rs_shop_order, "upper_leather_4") . '</td>
                                                        <td>' . odbc_result($rs_shop_order, "upper_leather_5") . '</td>
                                                      </tr>';
    }
    $shop_order_no = rtrim($shop_order_no, ',');
    echo '</table>';
    /* GET Shop Order End */
    
    echo '</td></tr>';
    
    $sl = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last ,qd.qc_responsible, qd.defect, qd.defect_code
        FROM view_qc_request_details qd
        LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
        LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
        WHERE-- qd.qc_responsible='$user_id' AND
         qd.qc_status=1
        AND qd.qc_req_code='$qc_req_code' 
        GROUP BY
        qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.qc_responsible, qd.defect,qd.defect, qd.defect_code
        ";
    $rr = odbc_exec($conn_db, $sl);
    $i  = 0;
    while (odbc_fetch_row($rr)) {
        $i++;
        
        $defect_code = odbc_result($rr, "defect_code");
        /* GET Explanations */
        $SQL_exp     = "SELECT explanation_code,explanation FROM [view_qc_request_details] 
        WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
        
        $rs_exp      = odbc_exec($conn_db, $SQL_exp);
        $explanation = '';
        while (odbc_fetch_row($rs_exp)) {
            
            $explanation .= odbc_result($rs_exp, "explanation") . " ,";
        }
        $explanation = rtrim($explanation, ",");
        
        /* GET Shop Order End */
        
        echo '

                <tr>
                    <th>Defect</th>
                    <td class="alert alert-error"><input type="hidden" name="defect_code[]" value="' . odbc_result($rr, "defect_code") . '"><span class=" label label-warning">' . odbc_result($rr, "defect_code") . '</span> - ' . odbc_result($rr, "defect") . '</td>
                </tr>
                <tr>
                    <th>Explanation</td>
                    <td>' . $explanation . '</td>
                </tr>
                <tr>
                    <th>Feedback</td>
                    <td><textarea style="width:100%" id="feedback' . $i . '" required  name="feedback[]"></textarea></td>
                </tr>
                <tr>
                    <th>Action</td>
                    <td><textarea style="width:100%" id="action' . $i . '" required  name="action[]"></textarea></td>
                </tr>';
    }

    echo '</table>
    </td>
    </tr>
    ';
}


echo '</tbody></table>';
	?>
						</div>
								</div>
							</div>
						</div>
					</div>
				</form>
	<?php
}
function qc_observation_form_submit() {
	
	// echo '<pre>';
	// print_r($_POST);
	// echo '</pre>';
	// exit;
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$entry_date = date ( 'Y-m-d' );
	
	$values = '';
	
	$def_code = '';
	$qc_req_code = $_POST ['qc_req_code'];
	
	foreach ( $_POST ['defect_code'] as $key => $val ) {
		
		$defect_code = $val;
		$action = $_POST ['action'] [$key];
		$feedback = $_POST ['feedback'] [$key];
		
		$def_code .= "'" . $defect_code . "',";
		
		$values .= "('$qc_req_code','$defect_code','$action','$feedback','$user_id','$entry_date'),";
	}
	
	$values = rtrim ( $values, ',' );
	
	$def_code = rtrim ( $def_code, ',' );
	
	$SQL = "INSERT INTO 	tbl_qc_observation(qc_req_code,defect_code,action,feedback,user_id,entry_date)
			  VALUES		$values";
	odbc_exec ( $conn_db, $SQL );
	
	$QUERY = "UPDATE 	[tbl_qc_request_dtls]
				SET		qc_status=2
				WHERE 	qc_req_code in('$qc_req_code') ";
	odbc_exec ( $conn_db, $QUERY );
	
	$QUERY = "UPDATE 	[tbl_qc_request]
	SET		qc_status=2
	WHERE 	qc_req_code in('$qc_req_code')";
	odbc_exec ( $conn_db, $QUERY );
	
	if (! odbc_error ()) {
		
		// qc_mail_generate_qc ( $req_code, $def_code ); // Email send to QC Admin
		
		odbc_commit ( $conn_db );
		?><script language="javascript">

				alert("Operation Successfully Complete");
					</script>
	<?php
		procced_at_a_time ( $qc_req_code );
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
	
	// qc_mail_generate_qc($req_code,$def_code); // Email send to QC Admin
}
function procced_at_a_time($req_code) {
	?>
	
	<script>
	$(function(){

	var	c=confirm("Do you want to proceed for complete??");
		if(c==true){
			var unique = '<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]."_"); ?>';
			var qc_req_code='<?php echo $req_code; ?>';
			
			$('#input_modal').modal({
				show:true,
				height:400,
				width:400,
				title:"Prossid"
			});
				var proceed_remarks_form ='<div id="qc_boser_review"><form method="POST" action="home.php">'
							+'	<div class="modal-dialog">'
							+'	    <div class="modal-content">'
							+' <input type="hidden" name="sql" value="qc_request_procced_at_a_time_submit">'
							+'<input type="hidden"  name="user_from_id" value="'+unique+'" />'
							+'    <div class="modal-header">'	
							+'        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button>'
							+'<h4 class="modal-title" id="myModalLabel">Proceed With Comment</h4>'
							+'    </div>'
							+'     <div class="moal-body">'
							+'<div class="row-fluid" style="padding:10px;">'
							+'<input type="hidden" name="qc_req_code" value="'+qc_req_code+'">'
							+'<tr><td>COMMENT</d><td colspan="4">'
							+'<textarea  name="qc_admin_remarks_for_proceed" class="form-control" required="required" ></textarea></td></td></table>'
							+'  </div>'
							+'      <div class="modal-footer">'
							+'        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>'
							+' <button type="submit" class="btn btn-primary">Proceed</button> </div>'
							+'  </div></div></div> </form></div><div></div>';
							
				$('#input_modal_body').html(proceed_remarks_form);
		
	}
	

});
</script>
<?php
}
function qc_request_procced_at_a_time_submit() {
	require ('admin/connection.php');
	
	print_r($_POST);

	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
	endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	$qc_admin_remarks_for_proceed = $_POST ['qc_admin_remarks_for_proceed'];
	$date = date ( "Y-m-d" );
	$SQL = "UPDATE tbl_qc_request
	SET qc_status=6, qc_admin_process_date='$date'
	WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL );
	
	$SQL = "UPDATE tbl_qc_request_dtls
	SET qc_status=6, qc_admin_process_date='$date'
	, proceed_comment='$qc_admin_remarks_for_proceed'
	WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		
		qc_mail_for_proceed_at_a_time ( $qc_req_code );
		
		odbc_commit ( $conn_db );
		
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}
function qc_mail_for_proceed_at_a_time($qc_req_code) {
	require ('admin/connection.php');
	
	$serial = 1;
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	$r_name = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' ", "user_name" );
	$ib_user_id = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "user_id" );
	$r_email = ReturnFieldValue ( "tbl_user", "user_id='$ib_user_id'", "user_email" );
	$r_feedback = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' ", "feedback" );
	$r_action = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' ", "action" );
	$remarks = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code'", "distinct proceed_comment" );
	
	$r = odbc_exec ( $conn_db, "  select distinct defect, feedback, action  from [view_qc_request_details] where qc_req_code='$qc_req_code'" );
	$action_feedback = ODBCToHTMLTable ( $r, 'class="table table-condensed table-bordered"', "" );
	
	$email_body = '';
	$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has sent a QC claim proceed this request with the following comment.
					<br/>
					<br/>
					';
	$email_body .= '<table class="table table-condensed"><tr><td>Request Code :</td><td>' . $qc_req_code . '</td></tr>';
	$email_body .= '<tr><td>QC Admin Comment  :</td><td>' . $remarks . '</td></tr></table>';
	$email_body .= $action_feedback;
	
	$to = $r_email;
	$cc = $user_email;
	$subject = "Notification for Proceed QC Request No." . $qc_req_code;
	$email_message = $email_body;
	
	$serial ++;
	$email_message;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	$SQLx = "INSERT INTO [tbl_email]
	([e_from]
	,[e_sub]
	,[e_body]
	,[e_code]
	,[entry_date])
	VALUES
	('$to'
	,'$subject'
	,'$email_message'
	,'$e_code'
	,'$d_time')";
	
	odbc_exec ( $conn_db, $SQLx );
	
	$eml = $to . "','" . $cc;
	$sql2 = "SELECT[sl]
	,[user_id]
	,[user_name]
	,[user_pass]
	,[user_email]
	,[user_level]
	,[user_area]
	FROM [tbl_user]
	WHERE user_email in('$eml')
	";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	
	$value = "";
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$e_user_id = odbc_result ( $rs2, 'user_id' );
		$e_user_email = odbc_result ( $rs2, 'user_email' );
		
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
function qc_mail_generate_qc($req_code, $def_code) {
	require ('admin/connection.php');
	$SQL = "SELECT a.qc_req_code,
				a.defect_code, b.user_id as ib_user_id, b.cust_code, b.remarks,
				(select cust_name from tbl_customer where cust_code=b.cust_code) as
				cust_name, (SELECT user_email FROM tbl_user WHERE user_id=b.user_id)
				as ib_user_email, (SELECT user_name FROM tbl_user WHERE
				user_id=b.user_id) as ib_user_name, a.user_id as qc_admin, (SELECT
				user_email FROM tbl_user WHERE user_id=a.user_id) as qc_admin_email,
				(SELECT user_name FROM tbl_user WHERE user_id=a.user_id) as
				qc_admin_name, c.feedback, c.action FROM tbl_qc_request_dtls a LEFT
				JOIN tbl_qc_request b ON a.qc_req_code=b.qc_req_code LEFT JOIN
				tbl_qc_observation c ON a.qc_req_code=c.qc_req_code AND
				a.defect_code =c.defect_code WHERE a.qc_req_code in($req_code) AND
				a.defect_code in($def_code) GROUP BY a.qc_req_code, a.defect_code,
				b.user_id,a.user_id, c.feedback, c.action,b.cust_code,b.remarks";
	
	$email_body = '';
	$rs = odbc_exec ( $conn_db, $SQL );
	$ib_user_id = odbc_result ( $rs, "ib_user_id" );
	$ib_user_email = odbc_result ( $rs, "ib_user_email" );
	$qc_admin_email = odbc_result ( $rs, "qc_admin_email" );
	$qc_user_email = $_SESSION ['SESS_EMAIL'];
	
	$cust_name = odbc_result ( $rs, "cust_name" );
	$action = odbc_result ( $rs, "action" );
	$feedback = odbc_result ( $rs, "feedback" );
	$remarks = odbc_result ( $rs, "remarks" );
	$qc_user_name = $_SESSION ['SESS_NAME'];
	$qc_user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$email_body .= "Dear " . odbc_result ( $rs, 'ib_user_name' ) . "<br />
				<br />" . $qc_user_name . " has taken below corrective action(s)
				against the following customer`s PO(s). <br /> Please check and lock
				the request claim (if found okay). <br />"; /* GET Customer PO */
	$SQL_Cust_po = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE
				qc_req_code=$req_code GROUP BY cust_po_no ";
	$rs_po = odbc_exec ( $conn_db, $SQL_Cust_po );
	$cust_po_no = '';
	$cust_po_for_shop_order = '';
	while ( odbc_fetch_row ( $rs_po ) ) {
		$cust_po_no .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
		$cust_po_for_shop_order .= odbc_result ( $rs_po, "cust_po_no" ) . "', '";
	}
	$cust_po_no = rtrim ( $cust_po_no, ',' );
	$cust_po_for_shop_order = rtrim ( $cust_po_for_shop_order, ", '" ); /* GET Customer PO End */ /*
	                                                                                               * GET
	                                                                                               * Explanations
	                                                                                               */
	$SQL_exp = "SELECT
				a.[defect_code],a.[qc_req_code],a.[explanation_code] ,b.explanation
				FROM [tbl_qc_request_dtls] a LEFT JOIN tbl_qc_defect_explanation b
				ON a.explanation_code=b.explanation_code WHERE
				a.qc_req_code=$req_code AND a.defect_code =$def_code GROUP BY
				a.[defect_code],a.[qc_req_code],a.[explanation_code] ,b.explanation
				";
	$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
	$explanation = '';
	while ( odbc_fetch_row ( $rs_exp ) ) {
		$explanation .= odbc_result ( $rs_exp, "explanation" ) . ", ";
	}
	$explanation = rtrim ( $explanation, ', ' );
	$email_body .= '
				<table class="table table-bordered table-condensed">
					<tr>
						<th>Request Code</th>
						<th>Customer</th>
						<th>Customer Item No</th>
						<th>Complain</th>
						<th>Defect</th>
						<th>Explanation</th>
						<th>Action</th>
						<th>Feedback</th>
					</tr>
					';
	$email_body .= '
					<tr>
						<td>' . trim ( $req_code, "'" ) . '</td>
						<td>' . $cust_name . '</td>
						<td>' . $cust_po_no . '</td>
						<td>' . $remarks . '</td>
						<td>' . trim ( $def_code, "'" ) . '</td>
						<td>' . $explanation . '</td>
						<td>' . $action . '</td>
						<td>' . $feedback . '</td>
					</tr>
					';
	$email_body .= '
				</table>
				';
	$email_body .= ' <br> To view the change(s) <a
					href="http://172.16.1.7/oms/"> click here </a>. <br /> <br />
				Thanks.<br> Order Management System <br /> <br /> <i> This is system
					generated notification. Please do not reply. </i>';
	$to = $ib_user_email;
	$cc = $qc_admin_email;
	$cc .= ',' . $qc_user_email;
	$subject = "Compilation of QC Claim Correction on Request No. " . trim ( $req_code, "'" );
	$email_message = $email_body;
	e_mail ( $to, $cc, $subject, $email_message );
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	$SQL = "INSERT INTO [tbl_email]
				([e_from] ,[e_sub] ,[e_body] ,[e_code] ,[entry_date]) VALUES
				('$qc_user_email' ,'$subject' ,'$email_message' ,'$e_code'
				,'$d_time')";
	odbc_exec ( $conn_db, $SQL );
	$eml = $to . "','" . $qc_user_email . "','" . $qc_admin_email;
	$sql = "SELECT[sl]
				,[user_id] ,[user_name] ,[user_pass] ,[user_email] ,[user_level]
				,[user_area] FROM [tbl_user] WHERE user_email in('$eml') ";
	$rs = odbc_exec ( $conn_db, $sql );
	$value = "";
	while ( odbc_fetch_row ( $rs ) ) {
		$e_user_id = odbc_result ( $rs, 'user_id' );
		$e_user_email = odbc_result ( $rs, 'user_email' );
		$value .= " ( '$e_code'
				,'$e_user_email' ,'$e_user_id' ,1 ,'$d_time'),";
	}
	$value = rtrim ( $value, "," );
	$Query = "INSERT INTO [tbl_email_status] ([e_code]
				,[e_receiver] ,[e_receiver_id] ,[e_status] ,[e_update]) VALUES
				$value ";
	odbc_exec ( $conn_db, $Query );
} /*
   * functon QC
   * observation list * Description: QC user when get any request from QC
   * Admin for observation they will get list here.
   */
function qc_observation_update_list() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

				<div class="sidebar">
					<ul>
						<li><a href="home.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>
						<li>
							<div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div>
						</li>
					</ul>
				</div>
				<div class="main-area">
					<div class="table-content">
						<div class="container">
							<div class="panel panel-default">
								<div class="panel-heading">Observatin Update List</div>
								<div class="panel-body">
										
						<?php
	require ('admin/connection.php');
	$sql = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no ,qd.qc_responsible,  qd.defect_qty
							FROM view_qc_request_details qd
							LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
							LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
							WHERE qd.qc_responsible='$user_id' AND qd.qc_status=2
							GROUP BY
							qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no,qd.qc_responsible, qd.defect_qty
							";
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '
								<table class="table table-condensed table-bordered table-datatable table-heading" id="datatable-4">
									<thead>
										
											<tr>
											<th>REQUEST CODE</th>
											<th>REQUEST DATE</th>
											<th>CUSTOMER</th>
											<th>QUANTITY</th>
											<th>EXPLANATION</th>
											<th>CUST PO</th>
											
										<tr>
										
									</thead>
									<tbody>									
							';
	
	while ( odbc_fetch_row ( $rs ) ) {
		
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		$cust_code = odbc_result ( $rs, "cust_code" );
		$defect_qty = odbc_result ( $rs, "defect_qty" );
		/* GET Customer PO */
		$SQL_Cust_po = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no ";
		
		$rs_po = odbc_exec ( $conn_db, $SQL_Cust_po );
		$cust_po_no = '';
		$cust_po_for_shop_order = '';
		$po_list = '';
		while ( odbc_fetch_row ( $rs_po ) ) {
			
			$cust_po_no .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
			$cust_po_for_shop_order .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
			$po_list .= "'" . odbc_result ( $rs_po, "cust_po_no" ) . "', ";
		}
		$cust_po_no = rtrim ( $cust_po_no, ',' );
		$cust_po_for_shop_order = rtrim ( $cust_po_for_shop_order, ", " );
		$po_list = rtrim ( $po_list, ", " );
		/* GET Customer PO End */
		
		/* GET Explanations */
		/* GET Explanations */
		$SQL_exp = "SELECT defect, defect_code, explanation_code,explanation FROM [view_qc_request_details]
		WHERE qc_req_code='$qc_req_code'  GROUP BY defect, defect_code,explanation_code,explanation
		order by defect, defect_code,explanation_code,explanation ";
		
		$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
		$explanation = '';
		$def = "";
		$def_name = "";
		while ( odbc_fetch_row ( $rs_exp ) ) {
			
			if ($def == odbc_result ( $rs_exp, "defect_code" )) {
				$def_name == "";
			} else {
				$def = odbc_result ( $rs_exp, "defect_code" );
				$def_name = '<li>' . odbc_result ( $rs_exp, "defect_code" ) . "->";
				$explanation = rtrim ( $explanation, ', ' );
			}
			
			$explanation .= $def_name . odbc_result ( $rs_exp, "explanation" ) . ", ";
		}
		$explanation = rtrim ( $explanation, ', ' );
		
		/* GET Shop Order End */
		
		$cust_item_no = odbc_result ( $rs, "cust_item_no" );
		$order_quantity = ReturnFieldValue ( "tbl_order", " cust_code='$cust_code' AND cust_item_no='$cust_item_no' AND cust_po_no in($po_list)", "sum(totalQty)" );
		
		$request_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date" ) ) );
		
		echo '<tr>
										<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
										<td>' . $request_date . '</td>
										<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
										<td>' . $defect_qty . ' in ' . $order_quantity . '</td>
										<td>' . $explanation . '</td>
										<td>' . $cust_po_for_shop_order . '</td>
										<td><a href="home.php?m=' . md5 ( 'qc_observation_update_form' ) . '&qc_req_code=' . odbc_result ( $rs, "qc_req_code" ) . '&defect_code=">Go</a></td>
									 </tr>';
	}
	echo '</tbody>
								</table>';
	?>
					</div>
							</div>
						</div>
					</div>
				</div>

	<?php
}

/*
 * functon QC observation list
 * Description: QC user when get any request from QC Admin for observation they will get list here.
 */
function qc_observation_review_list() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	?>

	<div class="sidebar">
					<ul>
						<li><a href="home.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>
						<li>
							<div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div>
						</li>
					</ul>
				</div>
				<div class="main-area">
					<div class="table-content">
						<div class="container">
							<div class="panel panel-default">
								<div class="panel-heading">
									<H4>QC OBSERVATION REVIEW LIST</H4>
								</div>
								<div class="panel-body">
										
						<?php
	require ('admin/connection.php');
	$sql = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no ,qd.qc_responsible, qd.defect, qd.defect_code,qd.remarks
							FROM view_qc_request_details qd
							LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
							LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
							WHERE qd.qc_responsible='$user_id' AND qd.qc_status=5
							GROUP BY
							qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no,qd.qc_responsible, qd.defect,qd.defect, qd.defect_code, qd.remarks
							";
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '
								<table class="table table-condensed table-bordered table-datatable table-heading table-bordered" id="datatable-4">
									<thead>
										<tr>
											<th>REQUEST CODE</th>
											<th>CUSTOMER</th>
											<th>CUSTOMER PO</th>
											<th>EXPLANATION</th>
											<th>FEEDBACK</th>
											<th>ACTION</th>
											<th>QC ADMIN COMMENT</th>
											<th></th>
										<tr>
									</thead>
									<tbody>									
							';
	
	while ( odbc_fetch_row ( $rs ) ) {
		
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		$defect_code = odbc_result ( $rs, "defect_code" );
		
		$feedback = ReturnFieldValue ( "tbl_qc_observation", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "feedback" );
		$action = ReturnFieldValue ( "tbl_qc_observation", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "action" );
		
		/* GET Customer PO */
		$SQL_Cust_po = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no ";
		
		$rs_po = odbc_exec ( $conn_db, $SQL_Cust_po );
		$cust_po_no = '';
		$cust_po_for_shop_order = '';
		while ( odbc_fetch_row ( $rs_po ) ) {
			
			$cust_po_no .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
			$cust_po_for_shop_order .= odbc_result ( $rs_po, "cust_po_no" ) . ", ";
		}
		$cust_po_no = rtrim ( $cust_po_no, ',' );
		$cust_po_for_shop_order = rtrim ( $cust_po_for_shop_order, ", " );
		/* GET Customer PO End */
		
		/* GET Explanations */
		$SQL_exp = "SELECT explanation_code,explanation FROM [view_qc_request_details] WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
		
		$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
		$explanation = '';
		while ( odbc_fetch_row ( $rs_exp ) ) {
			$explanation .= odbc_result ( $rs_exp, "explanation" ) . ", ";
		}
		$explanation = rtrim ( $explanation, ', ' );
		
		/* GET Shop Order End */
		
		echo '<tr>
										<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
										<td>' . odbc_result ( $rs, "cust_name" ) . '</td>
										<td>' . $cust_po_for_shop_order . '</td>
										<td>' . $explanation . '</td>
										<td>' . $feedback . '</td>
										<td>' . $action . '</td>
										<td>' . odbc_result ( $rs, "remarks" ) . '</td>
										<td><a href="home.php?m=' . md5 ( 'qc_observation_update_form' ) . '&qc_req_code=' . odbc_result ( $rs, "qc_req_code" ) . '&defect_code=' . odbc_result ( $rs, "defect_code" ) . '">Go</a></td>
									 </tr>';
	}
	echo '</tbody>
								</table>';
	?>
					</div>
							</div>
						</div>
					</div>
				</div>

	<?php
}

/* QC observation update */
function qc_observation_update_form($qc_req_code, $defect_code) {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	?>

	<div class="sidebar">
					<ul>
						<li><a href="home.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>
						<li>
							<div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div>
						</li>
						<!--
				<button type="submit" id="observation_submit" value="Save">
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
				</button>
			-->
					</ul>
				</div>

				<form action="home.php" method="post">
					<input type="hidden" name="sql"
						value="qc_observation_update_form_submit" /> <input type="hidden"
						name="user_from_id"
						value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

					<div class="main-area">
						<div class="table-content">
							<div class="container">
								<div class="panel panel-default">
									<div class="panel-heading">
										<i class="fa fa-list fa-border"></i> QC Claim Request List for
										Update <span class="pull-right"><button
												class="btn btn-primary" id="qc_ob_submit">
												<i class="fa fa-save fa-x"></i> UPDATE
											</button></span>

									</div>
									<div class="panel-body">
										
						<?php
	
	require ('admin/connection.php');
	$condition = "";
	
	$sql = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last ,qd.qc_responsible
							FROM view_qc_request_details qd
							LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
							LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
							WHERE 
							--qd.qc_responsible='$user_id' AND 
							qd.qc_status in(2,5)
							AND qd.qc_req_code='$qc_req_code'
							GROUP BY
							qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.qc_responsible
							";
	$rs = odbc_exec ( $conn_db, $sql );
	
	echo '
		<table class="table table-condensed table-bordered table-datatable table-heading">
			<thead>
				<tr>
					<th>
						Observation
					</th>
				<tr>
			</thead>
			<tbody>	';
	$i = 0;
	while ( odbc_fetch_row ( $rs ) ) {
		
		$cust_item_no = odbc_result ( $rs, "cust_item_no" );
		$cust_code = odbc_result ( $rs, "cust_code" );
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		$img_path = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "img_path" );
		
		if ($img_path == '')
			$img_path = 'qc_defect_image/no_img.jpg';
		
		$request_date = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date" );
		$defect_qty = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "defect_qty" );
		
		/* GET Customer PO */
		/* $SQL_Cust_po="SELECT cust_po_no FROM tbl_qc_request_dtls WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no "; */
		
		$SQL_Cust_po = "SELECT cust_po_no FROM tbl_qc_req_po_info WHERE qc_req_code='$qc_req_code' GROUP BY cust_po_no ";
		
		$rs_po = odbc_exec ( $conn_db, $SQL_Cust_po );
		$cust_po_no = '';
		$cust_po_for_shop_order = '';
		while ( odbc_fetch_row ( $rs_po ) ) {
			
			$cust_po_no .= odbc_result ( $rs_po, "cust_po_no" ) . " ,";
			$cust_po_for_shop_order .= odbc_result ( $rs_po, "cust_po_no" ) . "', '";
		}
		$cust_po_no = rtrim ( $cust_po_no, "," );
		$cust_po_for_shop_order = rtrim ( $cust_po_for_shop_order, ", '" );
		/* GET Customer PO End */
		
		/* GET Shop order */
		$SQL_shop = "SELECT shop_order_no FROM tbl_order WHERE cust_po_no in('$cust_po_for_shop_order') and (ord_season+cast(ord_season_year as nvarchar(40))=LEFT('$qc_req_code', 4)) and cust_code='$cust_code'  GROUP BY shop_order_no ";
		
		$rs_shop_order = odbc_exec ( $conn_db, $SQL_shop );
		$shop_order_no = '';
		while ( odbc_fetch_row ( $rs_shop_order ) ) {
			
			$shop_order_no .= odbc_result ( $rs_shop_order, "shop_order_no" ) . ", ";
		}
		$shop_order_no = rtrim ( $shop_order_no, ',' );
		
		/* GET Shop Order End */
		
		/* GET Article */
		$SQL_shop = "SELECT apex_sales_part FROM tbl_order WHERE cust_po_no in('$cust_po_for_shop_order') and cust_item_no in('$cust_item_no') GROUP BY apex_sales_part ";
		
		$rs_article = odbc_exec ( $conn_db, $SQL_shop );
		$apex_sales_part = '';
		$apex_sales_partx = '';
		while ( odbc_fetch_row ( $rs_article ) ) {
			
			$apex_sales_part .= odbc_result ( $rs_article, "apex_sales_part" ) . " ,";
			$apex_sales_partx .= "'" . odbc_result ( $rs_article, "apex_sales_part" ) . "' ,";
		}
		$apex_sales_part = rtrim ( $apex_sales_part, "," );
		$apex_sales_partx = rtrim ( $apex_sales_partx, "," );
		
		/* GET Article End */
		
		/* GET last */
		$SQL_shop = "SELECT last FROM tbl_article_last WHERE apex_sales_part in($apex_sales_partx) GROUP BY last ";
		
		$rs_last = odbc_exec ( $conn_db, $SQL_shop );
		$last = '';
		while ( odbc_fetch_row ( $rs_last ) ) {
			
			$last .= odbc_result ( $rs_last, "last" ) . " ,";
		}
		$last = rtrim ( $last, "," );
		
		/* GET last End */
		
		/* GET Admin Distribution Date */
		$SQL_exp = "SELECT entry_date FROM tbl_qc_request_dtls WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY entry_date ";
		
		$rs_dt = odbc_exec ( $conn_db, $SQL_exp );
		$admin_dis_date = '';
		while ( odbc_fetch_row ( $rs_dt ) ) {
			
			$admin_dis_date .= date ( "d-M-Y", strtotime ( odbc_result ( $rs_dt, "entry_date" ) ) ) . " ,";
		}
		$admin_dis_date = rtrim ( $admin_dis_date, "," );
		
		/* GET Shop Order End */
		
		echo '
										<tr>
											<td>
														
											<table class="table table-condensed table-bordered stable-heading defect_observaion_list" >
												<tr>
												<td colspan="2" class="success">
												<div class="row-fluit">
													<div class="col-md-4">
														<strong> QC Request No :<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '" > ' . odbc_result ( $rs, "qc_req_code" ) . '</strong>
													</div>
													<div class="col-md-4">
			
			
			
													</div>
													<div class="col-md-4">
														<span class="pull-right">Request Date: ' . date ( "d-M-Y", strtotime ( $request_date ) ) . '</span>
													</div>
												</div>
					
												</td>
												</tr>
												<tr>
													<th>Customer</th>
													<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
												</tr>
												<tr>
													<th>Customer Item No</th>
													<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
												</tr>
												<tr>
													<th>Apex Sales Part</th>
													<td>' . $apex_sales_part . '
													&nbsp;&thinsp; &ensp; &emsp;<strong >Last :</strong>
													<span>' . $last . '</span>
													</td>
												</tr>
					
												<tr>
													<th>Customer PO No</th>
													<td>' . $cust_po_no . '</td>
												</tr>
												<tr>
													<th>QC Admin Distribution Date: </th>
													<td>' . $admin_dis_date . '</td>
												</tr>
			
												<tr>
													<th>Order Quantity: </th>
													<td>' . ReturnFieldValue ( "tbl_order", " cust_code='$cust_code' AND cust_item_no='$cust_item_no' AND cust_po_no in('$cust_po_for_shop_order')", "sum(totalQty)" ) . '
													<span style="padding: 0 80px;"><strong>Defect Quantity : </strong>' . $defect_qty . '</span>
													</td>
												</tr>
		
												<tr>
		
												<th>Shop Order No & Upper Info
		
';
		
		$q = "SELECT * FROM [tbl_qc_request_attachment] where qc_req_code='$qc_req_code'";
		$xr = odbc_exec ( $conn_db, $q );
		$d = 0;
		while ( odbc_fetch_row ( $xr ) ) {
			
			?>
											
											<a class="fancybox cloud-zoom" rel="gallery1"
											href="<?php echo odbc_result($xr,"qc_ref_file_path") ?>">
												<?php
			$f = pathinfo ( odbc_result ( $xr, "qc_ref_file_path" ) );
			if ($f ["extension"] == 'jpg' || $f ["extension"] == 'jpeg' || $f ["extension"] == 'png') {
				?>
												<img alt=""
											src="<?php echo odbc_result($xr,"qc_ref_file_path") ?>"
											class=" img-responsive blah" width="100px" />
												<?php
			} elseif ($f ["extension"] == "msg") {
				echo odbc_result ( $xr, "qc_ref_file" );
				echo '</br><i class="fa fa-envelope fa-2x"></i>';
			} else {
				echo odbc_result ( $xr, "qc_ref_file" );
				echo '</br><i class="fa fa-file fa-2x"></i>';
			}
			?>
											</a>
													
											
											<?php
			
			$d ++;
		}
		
		echo '		
												</th>
													<td>
													
													
													';
		
		/* GET Shop order */
		$SQL_shop = "SELECT shop_order_no, upper_leather_1,upper_leather_2,upper_leather_3,upper_leather_4,upper_leather_5 FROM tbl_order WHERE cust_po_no in('$cust_po_for_shop_order') and cust_item_no in('$cust_item_no') GROUP BY  shop_order_no, upper_leather_1,upper_leather_2,upper_leather_3,upper_leather_4,upper_leather_5 ";
		$rs_shop_order = odbc_exec ( $conn_db, $SQL_shop );
		$shop_order_no = '';
		echo '<table class="table table-bordered table-condensed">
													<tr>
														<th>Shop Order No</th>
														<th>Upper 1</th>
														<th>Upper 2</th>
														<th>Upper 3</th>
														<th>Upper 4</th>
														<th>Upper 5</th>
													</tr>';
		while ( odbc_fetch_row ( $rs_shop_order ) ) {
			
			$shop_order_no .= odbc_result ( $rs_shop_order, "shop_order_no" ) . ", ";
			echo '<tr>
														<td>' . odbc_result ( $rs_shop_order, "shop_order_no" ) . '</td>
														<td>' . odbc_result ( $rs_shop_order, "upper_leather_1" ) . '</td>
														<td>' . odbc_result ( $rs_shop_order, "upper_leather_2" ) . '</td>
														<td>' . odbc_result ( $rs_shop_order, "upper_leather_3" ) . '</td>
														<td>' . odbc_result ( $rs_shop_order, "upper_leather_4" ) . '</td>
														<td>' . odbc_result ( $rs_shop_order, "upper_leather_5" ) . '</td>
													  </tr>';
		}
		$shop_order_no = rtrim ( $shop_order_no, ',' );
		echo '</table>';
		/* GET Shop Order End */
		
		echo '</td></tr>';
		
		$sl = "SELECT qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last ,qd.qc_responsible, qd.defect, qd.defect_code, qd.action, qd.feedback
											FROM view_qc_request_details qd
											LEFT JOIN tbl_customer ct ON qd.cust_code=ct.cust_code
											LEFT JOIN tbl_order ord ON (ord.cust_code=qd.cust_code AND ord.cust_item_no=qd.cust_item_no)
											WHERE --qd.qc_responsible='$user_id' --AND
											 qd.qc_status in(2,5) AND
											 qd.qc_req_code='$qc_req_code' 
											GROUP BY
											qd.qc_req_code, qd.cust_code, ct.cust_name,qd.cust_item_no, ord.apex_sales_part, ord.last, qd.qc_responsible, qd.defect,qd.defect, qd.defect_code,qd.action, qd.feedback
											";
		$rr = odbc_exec ( $conn_db, $sl );
		$i = 0;
		while ( odbc_fetch_row ( $rr ) ) {
			$i ++;
			
			$defect_code = odbc_result ( $rr, "defect_code" );
			
			$action = odbc_result ( $rr, "action" );
			$feedback = odbc_result ( $rr, "feedback" );
			
			/* GET Explanations */
			$SQL_exp = "SELECT explanation_code,explanation FROM [view_qc_request_details] WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
			
			$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
			$explanation = '';
			while ( odbc_fetch_row ( $rs_exp ) ) {
				
				$explanation .= odbc_result ( $rs_exp, "explanation" ) . " ,";
			}
			$explanation = rtrim ( $explanation, "," );
			
			/* GET Shop Order End */
			
			echo '

												<tr>
													<th>Defect</th>
													<td class="alert alert-error"><input type="hidden" name="defect_code[]" value="' . odbc_result ( $rr, "defect_code" ) . '"><span class=" label label-warning">' . odbc_result ( $rr, "defect_code" ) . '</span> - ' . odbc_result ( $rr, "defect" ) . '</td>
												</tr>
												<tr>
													<th>Explanation</td>
													<td>' . $explanation . '</td>
												</tr>
												<tr>
													<th>Feedback</td>
													<td><textarea style="width:100%" id="feedback' . $i . '" required  name="feedback[]" >' . $feedback . '</textarea></td>
												</tr>
												<tr>
													<th>Action</td>
													<td><textarea style="width:100%" id="action' . $i . '" required  name="action[]" >' . $action . '</textarea></td>
												</tr>';
		}
	}
	
	echo '</table>
	</td>
	</tr>
	';
	echo '</tbody></table>';
	
	?>
						</div>
								</div>
							</div>
						</div>
					</div>
				</form>
	<?php
}
function qc_observation_update_form_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$entry_date = date ( 'Y-m-d' );
	
	$values = '';
	$req_code = '';
	$def_code = '';
	
	$qc_req_code = $_POST ['qc_req_code'];
	
	foreach ( $_POST ['defect_code'] as $key => $val ) {
		
		$defect_code = $val;
		$action = $_POST ['action'] [$key];
		$feedback = $_POST ['feedback'] [$key];
		
		$SQL = "UPDATE tbl_qc_observation
				SET 
					action='$action',
					feedback='$feedback'
				WHERE
				qc_req_code='$qc_req_code' AND defect_code='$defect_code'
				AND user_id='$user_id'
				";
		odbc_exec ( $conn_db, $SQL );
	}
	
	$QUERY = "UPDATE 	[tbl_qc_request_dtls]
				SET		qc_status=2
				WHERE 	qc_req_code in('$req_code')";
	odbc_exec ( $conn_db, $QUERY );
	
	$QUERY = "UPDATE 	[tbl_qc_request]
	SET		qc_status=2
	WHERE 	qc_req_code in('$req_code')";
	odbc_exec ( $conn_db, $QUERY );
	
	if (! odbc_error ()) {
		
		// qc_mail_generate_qc ( $req_code, $def_code ); // Email send to IB
		
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
		
		procced_at_a_time ( $qc_req_code );
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}
function qc_request_list_for_complete() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">
					<ul>
						<li><a href="home.php?m=home"><img alt=""
								src="images/dashboard24x24.png" title="Dashboard"></a></li>
						<li>
							<div style="color: #ACACAC; text-align: center;" id="loading">
								<img src="images/loading_transparent.gif"><br /> loading..
							</div>
						</li>

					</ul>
				</div>


				<div class="main-area">
					<div class="table-content">
						<div class="container">
							<div class="panel panel-default">
								<div class="panel-heading">
									<h4>
										<i class="fa fa-list fa-border"></i> QC Claim Request List For
										Complete
									</h4>
								</div>
								<div class="panel-body">
	
	<?php
	
	require ('admin/connection.php');
	
	$sql1 = "SELECT vqrd.[qc_req_code]
		  
	  FROM [view_qc_request_details] vqrd
	  LEFT  JOIN [tbl_released_order_om] ord_om ON vqrd.[cust_item_no]=ord_om.[cust_item_no]
	  LEFT  JOIN [tbl_qc_request] qr ON qr.[qc_req_code]=vqrd.[qc_req_code]
	  WHERE qr.user_id='$user_id' 
	  and ( select COUNT(*) from [view_qc_request_details] vqrd1 where 
	  vqrd1.qc_req_code= vqrd.qc_req_code)= 
	  ( select COUNT(*) from [view_qc_request_details] vqrd1 where 
	  vqrd1.qc_req_code= vqrd.qc_req_code and vqrd1.qc_status=6 )
	  GROUP BY 
	  vqrd.[qc_req_code]
	ORDER BY vqrd.[qc_req_code]";
	
	echo '	<table class="table table-condensed table-datatable table-bordered table-hover table-heading" id="datatable-4">
				<thead>
					<tr>
						<th>Request Code</th>
						<th>Request Date</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Defect</th>
						<th>Explanation</th>
						<th>Dist. Date</th>
						<th>Action</th>
						<th>Feedback</th>
						<th>Feedback Date</th>
						<th>QC Admin Remarks</th>
						
						<th></th>
					</tr>
				</thead>
				<tbody>
		';
	
	$qrs = odbc_exec ( $conn_db, $sql1 );
	while ( odbc_fetch_row ( $qrs ) ) {
		
		$qc_req_code = odbc_result ( $qrs, 'qc_req_code' );
		$req_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date" ) ) );
		
		$sql = "SELECT vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
	  FROM [view_qc_request_details] vqrd
	  LEFT  JOIN [tbl_released_order_om] ord_om ON vqrd.[cust_item_no]=ord_om.[cust_item_no]
	  LEFT  JOIN [tbl_qc_request] qr ON qr.[qc_req_code]=vqrd.[qc_req_code]
	  WHERE vqrd.qc_req_code='$qc_req_code'
	  GROUP BY 
	  vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
		  ORDER BY vqrd.[qc_req_code]
	  ";
		$rs2 = odbc_exec ( $conn_db, $sql );
		$row = odbc_num_rows ( $rs2 );
		
		$rs = odbc_exec ( $conn_db, $sql );
		
		$i = $row;
		while ( odbc_fetch_row ( $rs ) ) {
			
			/* GET Explanations */
			$defect_code = odbc_result ( $rs, "defect_code" );
			$qc_req_code = odbc_result ( $rs, "qc_req_code" );
			
			$admin_dis_date = '';
			
			$qc_admin_remarks = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' AND defect_code='$defect_code' ", "proceed_comment" );
			$observation_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_observation", "qc_req_code='$qc_req_code' AND defect_code='$defect_code' ", "entry_date" ) ) );
			
			$SQL_exp = "SELECT explanation_code,explanation FROM [view_qc_request_details] WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
			
			$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
			$explanation = '';
			while ( odbc_fetch_row ( $rs_exp ) ) {
				$explanation .= odbc_result ( $rs_exp, "explanation" ) . ", ";
				$explanation_code = odbc_result ( $rs_exp, "explanation_code" );
				
				$admin_dis_date .= date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' AND defect_code='$defect_code' AND explanation_code='$explanation_code' ", "top 1 entry_date" ) ) );
			}
			$explanation = rtrim ( $explanation, ', ' );
			
			/* GET Shop Order End */
			
			echo '
					<tr>';
			if ($i == $row) {
				echo '<td rowspan=' . $row . '  style="vertical-align: middle;">' . odbc_result ( $rs, "qc_req_code" ) . '</td>';
				echo '<td rowspan=' . $row . '  style="vertical-align: middle;">' . $req_date . '</td>';
			}
			echo '<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td><span class="label label-warning">' . odbc_result ( $rs, "defect_code" ) . '</span> - ' . odbc_result ( $rs, "defect" ) . '</td>
						<td>' . $explanation . '</td>
						<td>' . $admin_dis_date . '</td>
						<td>' . odbc_result ( $rs, "action" ) . '</td>
						
						<td>' . odbc_result ( $rs, "feedback" ) . '</td>
						<td>' . $observation_date . '</td>
						<td>' . $qc_admin_remarks . '</td>';
			
			if ($i == $row) {
				
				echo '<td rowspan=' . $row . ' style="vertical-align: middle;"><form method="POST" action="home.php">
								<input type="hidden" name="sql" value="qc_request_complete_submit">
								<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '" />
								<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
								
								<input type="hidden" name="cust_code" value="' . odbc_result ( $rs, "cust_code" ) . '">
								<input type="hidden" name="cust_item_no" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
								<button class="" type="submit">
									<i class="fa fa-unlock"></i>
								</button>
							</form>
						
						</td>
						';
			}
			echo '</tr>';
			$i --;
		}
	}
	echo '</tbody></table>';
	
	?>
	</div>
							</div>
						</div>

	<?php
}
function qc_request_complete_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	// $defect_code=$_POST['defect_code'];
	$date = date ( "Y-m-d" );
	
	$SQL = "UPDATE tbl_qc_request
		SET qc_status=3, complete_date='$date'
		WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL );
	
	$SQL = "UPDATE tbl_qc_request_dtls
		SET qc_status=3, complete_date='$date'
		WHERE qc_req_code='$qc_req_code' ";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		
		qc_mail_for_complete ( $qc_req_code );
		
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}
function qc_mail_for_complete($qc_req_code) {
	require ('admin/connection.php');
	$email_body = '';
	
	$serial = 1;
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	$r_email = ReturnFieldValue ( "tbl_user", "[user_level]='QC Admin' AND [user_area]='QC'", "[user_email]" );
	$email_body .= 'Dear QC Team,<br />' . $username . ' has been closed QC request id ' . $qc_req_code . ' with the following feedback and actions.
					<br/>
					<br/>
					';
	
	$email_body .= '	<table class="table table-condensed table-datatable table-bordered table-hover table-heading" id="datatable-2">
				<thead>
					<tr>
						<th>Request Code</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Defect</th>
						<th>Explanation</th>
						<th>Action</th>
						<th>Feedback</th>
					</tr>
				</thead>
				<tbody>';
	
	$sql = "SELECT vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
	  FROM [view_qc_request_details] vqrd
	  LEFT  JOIN [tbl_released_order_om] ord_om ON vqrd.[cust_item_no]=ord_om.[cust_item_no]
	  LEFT  JOIN [tbl_qc_request] qr ON qr.[qc_req_code]=vqrd.[qc_req_code]
	  WHERE vqrd.qc_req_code='$qc_req_code'
	  GROUP BY 
	  vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
		  ORDER BY vqrd.[qc_req_code]
	  ";
	$rs2 = odbc_exec ( $conn_db, $sql );
	$row = odbc_num_rows ( $rs2 );
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	$i = $row;
	while ( odbc_fetch_row ( $rs ) ) {
		
		/* GET Explanations */
		$defect_code = odbc_result ( $rs, "defect_code" );
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		
		$SQL_exp = "SELECT explanation_code,explanation FROM [view_qc_request_details] WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
		
		$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
		$explanation = '';
		while ( odbc_fetch_row ( $rs_exp ) ) {
			$explanation .= odbc_result ( $rs_exp, "explanation" ) . ", ";
		}
		$explanation = rtrim ( $explanation, ', ' );
		
		/* GET Shop Order End */
		
		$email_body .= '
					<tr>';
		if ($i == $row) {
			$email_body .= '<td rowspan=' . $row . '  style="vertical-align: middle;">' . odbc_result ( $rs, "qc_req_code" ) . '</td>';
		}
		$email_body .= '<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td><span class="label label-warning">' . odbc_result ( $rs, "defect_code" ) . '</span> - ' . odbc_result ( $rs, "defect" ) . '</td>
						<td>' . $explanation . '</td>
						<td>' . odbc_result ( $rs, "action" ) . '</td>
						<td>' . odbc_result ( $rs, "feedback" ) . '</td>';
		
		$email_body .= '</tr>';
		$i --;
	}
	
	$email_body .= '</tbody></table>';
	
	$email_body .= ' <br>
						To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
						<br/>
						<br/>
						Thanks.<br>
						Order Management System
						<br/>

						<br/>
						<i>*** This is system generated notification. Please do not reply. ***</i><br/>';
	$to = $r_email;
	$cc = $user_email;
	$subject = "Notification for QC Claim close. Request No." . $qc_req_code;
	$email_message = $email_body;
	
	$serial ++;
	$email_message;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	$SQLx = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";
	
	odbc_exec ( $conn_db, $SQLx );
	
	$eml = $to . "','" . $cc;
	$sql2 = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$eml')
  ";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	
	$value = "";
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$e_user_id = odbc_result ( $rs2, 'user_id' );
		$e_user_email = odbc_result ( $rs2, 'user_email' );
		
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
function qc_request_proceed_submit() {
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	$defect_code = $_POST ['defect_code'];
	$qc_admin_remarks_for_proceed = $_POST ['qc_admin_remarks_for_proceed'];
	$date = date ( "Y-m-d" );
	$SQL = "UPDATE tbl_qc_request
		SET qc_status=6, qc_admin_process_date='$date'
		WHERE qc_req_code='$qc_req_code'";
	
	odbc_exec ( $conn_db, $SQL );
	
	$SQL = "UPDATE tbl_qc_request_dtls
		SET qc_status=6, qc_admin_process_date='$date'
		, proceed_comment='$qc_admin_remarks_for_proceed'
		WHERE qc_req_code='$qc_req_code' AND defect_code='$defect_code'";
	
	odbc_exec ( $conn_db, $SQL );
	
	if (! odbc_error ()) {
		
		qc_mail_for_proceed ( $qc_req_code, $defect_code );
		
		odbc_commit ( $conn_db );
		
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}
function qc_mail_for_proceed($qc_req_code, $defect_code) {
	require ('admin/connection.php');
	
	$serial = 1;
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	$r_name = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "user_name" );
	$ib_user_id = ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "user_id" );
	$r_email = ReturnFieldValue ( "tbl_user", "user_id='$ib_user_id'", "user_email" );
	$r_feedback = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "feedback" );
	$r_action = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "action" );
	$remarks = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "remarks" );
	
	$email_body = '';
	$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has sent a QC claim proceed this request with the following comment.
					<br/>
					<br/>
					';
	$email_body .= '<table class="table table-condensed"><tr><td>Defect :</td><td>' . $qc_req_code . '-' . $defect_code . '</td></tr>';
	$email_body .= '<br/><tr><td>Feedback :</td><td>' . $r_feedback . '</td></tr>';
	$email_body .= '<br/><tr><td>Action :</td><td>' . $r_action . '</td></tr>';
	$email_body .= '<br/><tr><td>QC Admin Comment  :</td><td>' . $remarks . '</td></tr></table>';
	$email_body;
	
	$to = $r_email;
	$cc = $user_email;
	$subject = "Notification for Proceed QC Request No." . $qc_req_code;
	$email_message = $email_body;
	
	$serial ++;
	$email_message;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	$SQLx = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";
	
	odbc_exec ( $conn_db, $SQLx );
	
	$eml = $to . "','" . $cc;
	$sql2 = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$eml')
  ";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	
	$value = "";
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$e_user_id = odbc_result ( $rs2, 'user_id' );
		$e_user_email = odbc_result ( $rs2, 'user_email' );
		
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
function qc_request_feedback_list() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">
							<ul>
								<li><a href="home.php?m=home"><img alt=""
										src="images/dashboard24x24.png" title="Dashboard"></a></li>
								<li>
									<div style="color: #ACACAC; text-align: center;" id="loading">
										<img src="images/loading_transparent.gif"><br /> loading..
									</div>
								</li>
							</ul>
						</div>

						<div class="main-area">
							<div class="table-content">

								<div class="panel panel-default">
									<div class="panel-heading">
										<div class="row">
											<h4>
												<span class="pull-left"><i class="fa fa-list fa-border"></i><a
													href="home.php?m=<?php echo md5("qc_request_feedback_list"); ?>">
														QC Observation in List view</a></span>
												<!--
						<span class="pull-right"><i class="fa fa-list fa-border"></i><a href="home.php?m=<?php echo md5("qc_request_feedback_list_table"); ?>"> QC Observation in table view</a></span>
						-->
											</h4>
										</div>

									</div>
									<div class="panel-body table-responsive">
					
	<?php
	require ('admin/connection.php');
	$i = 0;
	$sqlx = "SELECT vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
		  ,vqrd.[group_desc]
	  FROM [view_qc_request_details] vqrd
	  LEFT  JOIN [tbl_released_order_om] ord_om ON vqrd.[cust_item_no]=ord_om.[cust_item_no]
	  LEFT  JOIN [tbl_qc_request] qr ON qr.[qc_req_code]=vqrd.[qc_req_code]
	  WHERE  vqrd.qc_status=2
	  GROUP BY 
		   vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
		  ,vqrd.[group_desc]
		Order By vqrd.[qc_req_code]
		  ";
	
	echo '
			<table class="table table-condensed  table-heading table-datatable table-bordered" id="datatable-4">
				<thead class="alert alert-success bordered" >
					<tr class="ttip" data-toggle="tooltip" data-placement="top" title="Click On heading for Sorting"  >
						<th>Request Code</th>
						<th>Request Date</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Defect Group</th>
						<th>Defect</th>
						<th>Explanation</th>
						<th>Feedback</th>
						<th>Action</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
		';
	$total_def = 0;
	$total_obs = 0;
	$rs = odbc_exec ( $conn_db, $sqlx );
	
	while ( odbc_fetch_row ( $rs ) ) {
		$i ++;
		
		$defect_code = odbc_result ( $rs, "defect_code" );
		$qc_req_code = odbc_result ( $rs, "qc_req_code" );
		$req_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date" ) ) );
		
		$obs_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_observation ", "qc_req_code='$qc_req_code' and defect_code='$defect_code'", "entry_date" ) ) );
		
		$req_dis_date = '';
		
		$total_def = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code'", "count(*)" );
		$total_obs = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' AND qc_status not in(1,5)", "count(*)" );
		
		$query = "select max([review_id]) as x from [tbl_qc_observation_review] where qc_req_code='$qc_req_code' AND  defect_code ='$defect_code'";
		$xx = odbc_exec ( $conn_db, $query );
		$review_id = '';
		while ( odbc_fetch_row ( $xx ) ) {
			echo $review_id = odbc_result ( $xx, 'x' );
		}
		
		// $review_id=ReturnFieldValue("[tbl_qc_observation_review]","qc_req_code='$qc_req_code' AND defect_code ='$defect_code'","max([review_id])");
		
		if ($review_id != "") {
			$review_id = "[" . $review_id . "]";
		}
		
		/* GET Explanations */
		$SQL_exp = "SELECT explanation_code,explanation FROM [view_qc_request_details] WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
		
		$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
		$explanation = '';
		$expl = '';
		while ( odbc_fetch_row ( $rs_exp ) ) {
			$explanation .= odbc_result ( $rs_exp, "explanation" ) . ", ";
			$expl .= odbc_result ( $rs_exp, "explanation_code" ) . "', '";
		}
		$explanation = rtrim ( $explanation, ', ' );
		$expl = rtrim ( $expl, ", '" );
		$req_dis_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' and explanation_code in('$expl') ", "distinct entry_date" ) ) );
		
		/* GET Shop Order End */
		
		echo '
					<tr id="' . $i . '">
						<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
						<td>' . $req_date . '</td>
						
						<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td>' . odbc_result ( $rs, "group_desc" ) . '</td>
						<td><span class="label label-warning">' . odbc_result ( $rs, "defect_code" ) . '</span> - ' . odbc_result ( $rs, "defect" ) . '</td>
						
						<td>' . $explanation . '</td>
						
						<td>' . odbc_result ( $rs, "feedback" ) . '</td>
						<td>' . odbc_result ( $rs, "action" ) . '</td>
						
						
						<td>';
		
		echo '	<input type="hidden" id="qc_req_code' . $i . '" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
							<input type="hidden" id="defect_code' . $i . '" value="' . odbc_result ( $rs, "defect_code" ) . '">
							<input type="hidden"  id="user_from_id' . $i . '" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '" />
							<input type="hidden" id="cust_item_no' . $i . '" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
							<input type="hidden" id="explanation' . $i . '" value="' . $explanation . '">
							<input type="hidden" id="action' . $i . '" value="' . odbc_result ( $rs, "action" ) . '">
							<input type="hidden" id="feedback' . $i . '" value="' . odbc_result ( $rs, "feedback" ) . '">
							<input type="hidden" id="req_date' . $i . '" value="' . $req_date . '">
							<input type="hidden" id="req_dis_date' . $i . '" value="' . $req_dis_date . '">
							<input type="hidden" id="obs_date' . $i . '" value="' . $obs_date . '">
							
							
								<a class="btn btn-warning Review input-small pull-right" ><i class="fa fa-reply"></i>Review' . $review_id . '</a>';
		if ($total_def == $total_obs) {
			echo '	<form method="POST" action="home.php">
								<input type="hidden" name="sql" value="qc_request_proceed_submit">
								<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '" />
								<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
								<input type="hidden" name="defect_code" value="' . odbc_result ( $rs, "defect_code" ) . '">
								<input type="hidden" name="cust_code" value="' . odbc_result ( $rs, "cust_code" ) . '">
								<input type="hidden" name="cust_item_no" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
							
								
								<a class="btn btn-success Proceed input-small pull-right" ><i class="fa fa-forward"></i>Proceed </a>
								
							</form>';
		}
		echo '	</td>
					</tr>';
	}
	echo '</tbody></table>';
	
	?>
	</div>
								</div>
							</div>

							<script>
	$(function(){
		
		$('body').on('click','.Review',function(){
			var row_id=$(this).closest('tr').attr('id');
			var qc_req_code=$('#qc_req_code'+row_id).val();
			var defect_code=$('#defect_code'+row_id).val();
			var user_from_id=$('#user_from_id'+row_id).val();
			var cust_item_no=$('#cust_item_no'+row_id).val();
			var explanation=$('#explanation'+row_id).val();
			var feedback=$('#feedback'+row_id).val();
			var action=$('#action'+row_id).val();
			var req_date=$('#req_date'+row_id).val();
			var req_dis_date =$('#req_dis_date'+row_id).val();
			var obs_date =$('#obs_date'+row_id).val();

			$('#input_modal').modal({
				show:true,
				height:400,
				width:400
				});
			var review_remarks_form ='<div id="qc_boser_review"><form method="POST" action="home.php"><input type="hidden" name="sql" value="qc_admin_remarks_for_review_submit"><div class="modal-dialog">    <div class="modal-content">      <div class="modal-header">        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button><h4 class="modal-title" id="myModalLabel">Remarks for Review</h4>    </div>     <div class="moal-body"><div class="row-fluid" style="padding:10px;"><input type="hidden"  name="user_from_id" value="'+user_from_id+'" /><input type="hidden" name="qc_req_code" value="'+qc_req_code+'"><input type="hidden" name="defect_code" value="'+defect_code+'"><table class="table table-bordered"><tr><td>REQUEST CODE</><td>'+qc_req_code+'</td><td>REQUEST Date</><td>'+req_date+'</td></tr><tr><td>CUSTOMER ITEM</><td colspan="4">'+cust_item_no+'</td></tr><tr><td>DEFECT CODE</><td>'+defect_code+'</td><td>DISTRIBUTION DATE</><td>'+req_dis_date+'</td></tr><tr><td>EXPLANATION</><td colspan="4">'+explanation+'</td></tr><tr><td>FEEDBACK</><td colspan="4">'+feedback+'</td></tr><tr><td>ACTION</><td colspan="4">'+action+'</td></tr><tr><td>FEEDBACK DATE</><td>'+obs_date+'</td></tr><tr><td>COMMENT</td><td colspan="4"><textarea  name="qc_admin_remarks_for_review" class="form-control" required="required" ></textarea></td></td></table>  </div>      <div class="modal-footer">        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> <button type="submit" class="btn btn-primary">Send For Review</button> </div>  </div></div></div> </form></div><div></div>';
			$('#input_modal_body').html(review_remarks_form);
		});
		
		
		
		$('body').on('click','.Proceed',function(){
			var row_id=$(this).closest('tr').attr('id');
			var qc_req_code=$('#qc_req_code'+row_id).val();
			var defect_code=$('#defect_code'+row_id).val();
			var user_from_id=$('#user_from_id'+row_id).val();
			var cust_item_no=$('#cust_item_no'+row_id).val();
			var explanation=$('#explanation'+row_id).val();
			var feedback=$('#feedback'+row_id).val();
			var action=$('#action'+row_id).val();
			var req_date=$('#req_date'+row_id).val();
			var req_dis_date =$('#req_dis_date'+row_id).val();
			var obs_date =$('#obs_date'+row_id).val();
			var unique = '<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]."_"); ?>';

			$('#input_modal').modal({
				show:true,
				height:400,
				width:400,
				title:"Prossid"
				});
			var proceed_remarks_form ='<div id="qc_boser_review"><form method="POST" action="home.php"><input type="hidden" name="sql" value="qc_admin_remarks_for_review_submit"><div class="modal-dialog">    <div class="modal-content"> <input type="hidden" name="sql" value="qc_request_proceed_submit"><input type="hidden"  name="user_from_id" value="'+unique+'" />    <div class="modal-header">        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button><h4 class="modal-title" id="myModalLabel">Proceed With Comment</h4>    </div>     <div class="moal-body"><div class="row-fluid" style="padding:10px;"><input type="hidden"  name="user_from_id" value="'+user_from_id+'" /><input type="hidden" name="qc_req_code" value="'+qc_req_code+'"><input type="hidden" name="defect_code" value="'+defect_code+'"><table class="table table-condensed table-bordered"><tr><td>REQUEST CODE</><td>'+qc_req_code+'</td><td>REQUEST Date</><td>'+req_date+'</td></tr><tr><td>CUSTOMER ITEM</><td colspan="4">'+cust_item_no+'</td></tr><tr><td>DEFECT CODE</><td>'+defect_code+'</td><td>DISTRIBUTION DATE</><td>'+req_dis_date+'</td></tr><tr><td>EXPLANATION</><td colspan="4">'+explanation+'</td></tr><tr><td>FEEDBACK</><td colspan="4">'+feedback+'</td></tr><tr><td>ACTION</><td colspan="4">'+action+'</td></tr><tr><td>FEEDBACK DATE</><td>'+obs_date+'</td></tr><tr><td>COMMENT</td><td colspan="4"><textarea  name="qc_admin_remarks_for_proceed" class="form-control" required="required" ></textarea></td></td></table>  </div>      <div class="modal-footer">        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> <button type="submit" class="btn btn-primary">Proceed</button> </div>  </div></div></div> </form></div><div></div>';
			
			$('#input_modal_body').html(proceed_remarks_form);
		});
		
		
		
	});
	</script>
	
	<?php
}
function qc_request_feedback_list_old() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">
								<ul>
									<li><a href="home.php?m=home"><img alt=""
											src="images/dashboard24x24.png" title="Dashboard"></a></li>
									<li>
										<div style="color: #ACACAC; text-align: center;" id="loading">
											<img src="images/loading_transparent.gif"><br /> loading..
										</div>
									</li>
								</ul>
							</div>

							<div class="main-area">
								<div class="table-content">

									<div class="panel panel-default">
										<div class="panel-heading">
											<div class="row">
												<h4>
													<span class="pull-left"><i class="fa fa-list fa-border"></i><a
														href="home.php?m=<?php echo md5("qc_request_feedback_list"); ?>">
															QC Observation in List view</a></span> <span
														class="pull-right"><i class="fa fa-list fa-border"></i><a
														href="home.php?m=<?php echo md5("qc_request_feedback_list_table"); ?>">
															QC Observation in table view</a></span>
												</h4>
											</div>

											<div class="panel-body table-responsive">
					
	<?php
	require ('admin/connection.php');
	$query = "  
			  select [group_desc] from view_qc_request_details
			  where qc_status=2
			  GROUP BY [group_desc] ";
	$grs = odbc_exec ( $conn_db, $query );
	$i = 0;
	
	while ( odbc_fetch_row ( $grs ) ) {
		$group = odbc_result ( $grs, "group_desc" );
		echo '<h4 class="alert alert-success">' . $group . '</h4>';
		$sqlx = "SELECT vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]
	  FROM [view_qc_request_details] vqrd
	  LEFT  JOIN [tbl_released_order_om] ord_om ON vqrd.[cust_item_no]=ord_om.[cust_item_no]
	  LEFT  JOIN [tbl_qc_request] qr ON qr.[qc_req_code]=vqrd.[qc_req_code]
	  WHERE  vqrd.qc_status=2 AND vqrd.[group_desc] in('$group')
	  GROUP BY 
		   vqrd.[qc_req_code]
		  ,vqrd.[cust_item_no]
		  ,vqrd.[defect_code]
		  ,vqrd.[user_id]
		  ,vqrd.[defect]
		  ,vqrd.[qc_responsible]
		  ,vqrd.[user_email]
		  ,vqrd.[user_name]
		  ,vqrd.[season]
		  ,vqrd.[cust_code]
		  ,vqrd.[cust_name]
		  ,vqrd.[agent_responsible]
		  ,vqrd.[feedback]
		  ,vqrd.[action]
		  ,vqrd.[qc_status]
		  ,ord_om.[apex_sales_part]
		  ,ord_om.[last]";
		
		echo '
			<table class="table table-condensed  table-heading table-datatable ">
				<thead>
					<tr>
						<th>Request Code</th>
						<th>Request Daate</th>
						<th>Customer Name</th>
						<th>Customer Item No</th>
						<th>Article</th>
						<th>Last</th>
						<th>Defect</th>
						<th>Explanation</th>
						<th>Feedback</th>
						<th>Action</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
		';
		$total_def = 0;
		$total_obs = 0;
		$rs = odbc_exec ( $conn_db, $sqlx );
		
		while ( odbc_fetch_row ( $rs ) ) {
			$i ++;
			
			$defect_code = odbc_result ( $rs, "defect_code" );
			$qc_req_code = odbc_result ( $rs, "qc_req_code" );
			$req_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request", "qc_req_code='$qc_req_code'", "entry_date" ) ) );
			
			$obs_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_observation ", "qc_req_code='$qc_req_code' and defect_code='$defect_code'", "entry_date" ) ) );
			
			$req_dis_date = '';
			
			$total_def = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code'", "count(*)" );
			$total_obs = ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' AND qc_status not in(1,5)", "count(*)" );
			
			$query = "select max([review_id]) as x from [tbl_qc_observation_review] where qc_req_code='$qc_req_code' AND  defect_code ='$defect_code'";
			$xx = odbc_exec ( $conn_db, $query );
			$review_id = '';
			while ( odbc_fetch_row ( $xx ) ) {
				echo $review_id = odbc_result ( $xx, 'x' );
			}
			
			// $review_id=ReturnFieldValue("[tbl_qc_observation_review]","qc_req_code='$qc_req_code' AND defect_code ='$defect_code'","max([review_id])");
			
			if ($review_id != "") {
				$review_id = "[" . $review_id . "]";
			}
			
			/* GET Explanations */
			$SQL_exp = "SELECT explanation_code,explanation FROM [view_qc_request_details] WHERE qc_req_code='$qc_req_code' AND  defect_code ='$defect_code' GROUP BY explanation_code,explanation ";
			
			$rs_exp = odbc_exec ( $conn_db, $SQL_exp );
			$explanation = '';
			$expl = '';
			while ( odbc_fetch_row ( $rs_exp ) ) {
				$explanation .= odbc_result ( $rs_exp, "explanation" ) . ", ";
				$expl .= odbc_result ( $rs_exp, "explanation_code" ) . "', '";
			}
			$explanation = rtrim ( $explanation, ', ' );
			$expl = rtrim ( $expl, ", '" );
			$req_dis_date = date ( "d-M-Y", strtotime ( ReturnFieldValue ( "tbl_qc_request_dtls", "qc_req_code='$qc_req_code' and explanation_code in('$expl') ", "distinct entry_date" ) ) );
			
			/* GET Shop Order End */
			
			echo '
					<tr id="' . $i . '">
						<td>' . odbc_result ( $rs, "qc_req_code" ) . '</td>
						<td>' . $req_date . '</td>
						<td>' . strtoupper ( odbc_result ( $rs, "cust_name" ) ) . '</td>
						<td>' . odbc_result ( $rs, "cust_item_no" ) . '</td>
						<td>' . odbc_result ( $rs, "apex_sales_part" ) . '</td>
						<td>' . odbc_result ( $rs, "last" ) . '</td>
						<td><span class="label label-warning">' . odbc_result ( $rs, "defect_code" ) . '</span> - ' . odbc_result ( $rs, "defect" ) . '</td>
						<td>' . $explanation . '</td>
						<td>' . odbc_result ( $rs, "feedback" ) . '</td>
						<td>' . odbc_result ( $rs, "action" ) . '</td>
						
						<td>';
			
			echo '	<input type="hidden" id="qc_req_code' . $i . '" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
							<input type="hidden" id="defect_code' . $i . '" value="' . odbc_result ( $rs, "defect_code" ) . '">
							<input type="hidden"  id="user_from_id' . $i . '" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '" />
							<input type="hidden" id="cust_item_no' . $i . '" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
							<input type="hidden" id="explanation' . $i . '" value="' . $explanation . '">
							<input type="hidden" id="action' . $i . '" value="' . odbc_result ( $rs, "action" ) . '">
							<input type="hidden" id="feedback' . $i . '" value="' . odbc_result ( $rs, "feedback" ) . '">
							<input type="hidden" id="req_date' . $i . '" value="' . $req_date . '">
							<input type="hidden" id="req_dis_date' . $i . '" value="' . $req_dis_date . '">
							<input type="hidden" id="obs_date' . $i . '" value="' . $obs_date . '">
							
							
								<a class="btn btn-warning Review input-small pull-right" >Review ' . $review_id . '</a>';
			if ($total_def == $total_obs) {
				echo '	<form method="POST" action="home.php">
								<input type="hidden" name="sql" value="qc_request_proceed_submit">
								<input type="hidden"  name="user_from_id" value="' . uniqid ( $_SESSION ["SESS_MEMBER_ID"] . "_" ) . '" />
								<input type="hidden" name="qc_req_code" value="' . odbc_result ( $rs, "qc_req_code" ) . '">
								<input type="hidden" name="defect_code" value="' . odbc_result ( $rs, "defect_code" ) . '">
								<input type="hidden" name="cust_code" value="' . odbc_result ( $rs, "cust_code" ) . '">
								<input type="hidden" name="cust_item_no" value="' . odbc_result ( $rs, "cust_item_no" ) . '">
								<button class="btn btn-primary  input-small pull-right" type="submit">
									Proceed
								</button>
							</form>';
			}
			echo '	</td>
					</tr>';
		}
		echo '</tbody></table>';
	}
	?>
	</div>
										</div>
									</div>

									<script>
	$(function(){
		$('body').on('click','.Review',function(){
			var row_id=$(this).closest('tr').attr('id');
			var qc_req_code=$('#qc_req_code'+row_id).val();
			var defect_code=$('#defect_code'+row_id).val();
			var user_from_id=$('#user_from_id'+row_id).val();
			var cust_item_no=$('#cust_item_no'+row_id).val();
			var explanation=$('#explanation'+row_id).val();
			var feedback=$('#feedback'+row_id).val();
			var action=$('#action'+row_id).val();
			var req_date=$('#req_date'+row_id).val();
			var req_dis_date =$('#req_dis_date'+row_id).val();
			var obs_date =$('#obs_date'+row_id).val();

			$('#input_modal').modal({
				show:true,
				height:400,
				width:400
				});
			var review_remarks_form ='<div id="qc_boser_review"><form method="POST" action="home.php"><input type="hidden" name="sql" value="qc_admin_remarks_for_review_submit"><div class="modal-dialog">    <div class="modal-content">      <div class="modal-header">        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button><h4 class="modal-title" id="myModalLabel">Remarks for Review</h4>    </div>     <div class="moal-body"><div class="row-fluid" style="padding:10px;"><input type="hidden"  name="user_from_id" value="'+user_from_id+'" /><input type="hidden" name="qc_req_code" value="'+qc_req_code+'"><input type="hidden" name="defect_code" value="'+defect_code+'"><table class="table table-bordered"><tr><td>REQUEST CODE</><td>'+qc_req_code+'</td><td>REQUEST Date</><td>'+req_date+'</td></tr><tr><td>CUSTOMER ITEM</><td colspan="4">'+cust_item_no+'</td></tr><tr><td>DEFECT CODE</><td>'+defect_code+'</td><td>DISTRIBUTION DATE</><td>'+req_dis_date+'</td></tr><tr><td>EXPLANATION</><td colspan="4">'+explanation+'</td></tr><tr><td>FEEDBACK</><td colspan="4">'+feedback+'</td></tr><tr><td>ACTION</><td colspan="4">'+action+'</td></tr><tr><td>FEEDBACK DATE</><td>'+obs_date+'</td></tr><tr><td>COMMENT</td><td colspan="4"><textarea  name="qc_admin_remarks_for_review" class="form-control" required="required" ></textarea></td></td></table>  </div>      <div class="modal-footer">        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> <button type="submit" class="btn btn-primary">Send For Review</button> </div>  </div></div></div> </form></div><div></div>';
			$('#input_modal_body').html(review_remarks_form);
		});
	});
	</script>
	
	<?php
}
function qc_admin_remarks_for_review_submit() {
	/*
	 * echo '<pre>';
	 * print_r($_POST);
	 * echo '</pre>';
	 */
	require ('admin/connection.php');
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
			endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$qc_req_code = $_POST ['qc_req_code'];
	$defect_code = $_POST ['defect_code'];
	$qc_admin_remarks = $_POST ['qc_admin_remarks_for_review'];
	$entry_date = date ( 'Y-m-d h:i' );
	
	echo $review_id = ReturnFieldValue ( "[tbl_qc_observation_review]", "qc_req_code='$qc_req_code' AND  defect_code ='$defect_code'", "[review_id]" );
	if ($review_id == '') {
		$review_id = 1;
	} else {
		$review_id ++;
	}
	$SQL = "INSERT [tbl_qc_observation_review]
						([review_id]
						  ,[qc_req_code]
						  ,[defect_code]
						  ,[qc_admin_comment]
						  ,[entry_date])
					VALUES($review_id,'$qc_req_code','$defect_code','$qc_admin_remarks','$entry_date')";
	odbc_exec ( $conn_db, $SQL );
	
	$sql = "UPDATE [tbl_qc_request_dtls] 
				SET [remarks]='$qc_admin_remarks', [qc_status]=5
				WHERE [qc_req_code]='$qc_req_code' AND [defect_code]='$defect_code' ";
	
	odbc_exec ( $conn_db, $sql );
	
	if (! odbc_error ()) {
		
		qc_mail_for_review ( $qc_req_code, $defect_code );
		
		odbc_commit ( $conn_db );
		echo '<script language="javascript">alert("Operation Successfully Complete");	</script>';
	} else {
		odbc_rollback ( $conn_db );
		echo '<script language="javascript">alert("Operation Fail");	</script>';
	}
	odbc_close ( $conn_db );
}
function qc_mail_for_review($qc_req_code, $defect_code) {
	require ('admin/connection.php');
	
	$serial = 1;
	$userid = $_SESSION ['SESS_MEMBER_ID'];
	$username = $_SESSION ['SESS_NAME'];
	$user_email = $_SESSION ['SESS_EMAIL'];
	
	$r_name = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "user_name" );
	$r_email = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "user_email" );
	$r_feedback = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "feedback" );
	$r_action = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "action" );
	$remarks = ReturnFieldValue ( "view_qc_request_details", "qc_req_code='$qc_req_code' AND defect_code='$defect_code'", "remarks" );
	
	$email_body = '';
	$email_body .= 'Dear ' . $r_name . ',<br />' . $username . ' has sent a QC claim request for your review with the following comment.
					<br/>
					<br/>
					';
	$email_body .= '<table class="table table-condensed"><tr><td>Defect :</td><td>' . $qc_req_code . '-' . $defect_code . '</td></tr>';
	$email_body .= '<br/><tr><td>Feedback :</td><td>' . $r_feedback . '</td></tr>';
	$email_body .= '<br/><tr><td>Action :</td><td>' . $r_action . '</td></tr>';
	$email_body .= '<br/><tr><td>QC Admin Comment  :</td><td>' . $remarks . '</td></tr></table>';
	echo $email_body;
	
	$to = $r_email;
	$cc = $user_email;
	$subject = "Notification for QC Claim Review. Request No." . $qc_req_code . '-' . $defect_code;
	$email_message = $email_body;
	
	$serial ++;
	$email_message;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' . $serial . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	$SQLx = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";
	
	odbc_exec ( $conn_db, $SQLx );
	
	$eml = $to . "','" . $cc;
	$sql2 = "SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$eml')
  ";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	
	$value = "";
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$e_user_id = odbc_result ( $rs2, 'user_id' );
		$e_user_email = odbc_result ( $rs2, 'user_email' );
		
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
function qc_report_group_wise() {
	?>

	<div class="main-area">
										<div class="table-content">
											<div class="container">
												<div class="panel panel-default">
													<div class="panel-heading">
														<h4>
															<i class="fa fa-list fa-border"></i>QC Claim Request List
															For Complete
														</h4>
													</div>
													<div class="panel-body">
					 <?php
	require ('admin/connection.php');
	
	?>
					 
					</div>
												</div>
											</div>
										</div>
									</div>


	<?php
}

?>
	<script type="text/javascript">

	$(document).ready(function() {
		
		$('input:checkbox.chk_qc').on('click',function(){
		
		$("#qc_ob_submit").attr('disabled',!$('.chk_qc').is(':checked'));
			
			$(this).each(function(){
			var id=	$(this).attr('id');
			
			if($(this).is(':checked')){
				//$('#action'+id).attr('required','required');
				$('#action'+id).removeAttr('disabled','disabled');
				//$('#feedback'+id).attr('required','required');	
				$('#feedback'+id).removeAttr('disabled','disabled');
				$('#feedback'+id).focus();
				$($(this).closest('td')).removeClass("success");
				$($(this).closest('td')).addClass("alert alert-danger");
				
			}else{
				
				$('#action'+id).removeAttr('required','required');
				$('#action'+id).attr('disabled','disabled');
				$('#feedback'+id).removeAttr('required','required');
				$('#feedback'+id).attr('disabled','disabled');
				
				$($(this).closest('td')).addClass("success");
				$($(this).closest('td')).removeClass("alert alert-danger");
				
			}
			
			});
		});
		
		
		$('#order_with_invoice').hide();
		$('#defect').hide();
		
		$('#component').change(function(){
			$('#defect_group').hide();
			var oper=$('#operation').val();
			var comp=$('#component').val();
			if(oper!=''){
			$('#defect_group').html();
			$('#defect_group').html(comp+' ('+oper+')');
			$('#defect_group').fadeIn();
			}
		});
		
		$('#operation').change(function(){
		$('#defect_group').hide();
			var oper=$('#operation').val();
			var comp=$('#component').val();
			
			$('#defect_group').html();
			$('#defect_group').html(comp+' ('+oper+')');
			$('#defect_group').fadeIn();
		
		});
		
		var speed = 300;
		var first = 0;
		var pause = 1000;

		setInterval(tick, pause);

		function tick() {
			first = $('ul#ticker li:first').html();
			$('ul#ticker li:first').animate({
				opacity: 0
			},
			speed).fadeOut('first', function () {
				$(this).remove();
				last = '<li class="news">' + first + '</li>';
				$('ul#ticker').append(last);
			});
		}	
		
	$(".navbar-toggle").click(function(event) {
	$(".navbar-collapse").toggle('in');
	});

	 $('.accordion').on('show', function (e) {
			 $(e.target).prev('.accordion-heading').find('.accordion-toggle').addClass('active');
		});

		$('.accordion').on('hide', function (e) {
			$(this).find('.accordion-toggle').not($(e.target)).removeClass('active');
		});

		 $("button#observation_submit").click(function(){
		 var data=$("form.contact").serialize();
		 console.log(data);
		 
		$.ajax({
			   type: "POST",
				 url: "order_list.php",
				 data: $("form.contact").serialize(),
						 success: function(msg){
							 $("#order_with_invoice").fadeIn(500);
							 $("#selected_order").fadeIn(500);			 
							
						  $("#myModal").modal("hide"); 
						
						 $("#defect").fadeIn(1000);
						
						 },
				 error: function(){
				 alert("failure");
				 }
			   });
		 });
		
	});


	 
	</script>



									<script type="text/javascript">
		 
	$(document).ready(function() {
		
		//$("#cust_item").select2();
		//$("#customer").select2();
		
		var season_start_date='';
		var season_end_date='';
		var Y=0;
		var Y2=0;
		var	p1='';
		var	p2=0;
		
		
			p1= $('#season_p1').val();	
			p2= $('#season_p2').val();	
			season= p1;
			season+= p2;
			console.log(season);
			
			if(p1=='SS'){
				var Y=2000+(p2-1);
				var Y2=20+(p2);
				season_start_date=Y+'-10-01';
				season_end_date=Y2+'-03-31';
				
			}else{
				var Y=2000+(p2-1);
				var Y2=20+(p2);
				
				season_start_date=Y+'-04-01';
				season_end_date=Y+'-09-30';
			}
		
	 var season= $('#season_p1').val();	
		 season+= $('#season_p2').val();	
		
		
		$('#season_p1').on('change',function(){
		season='';
			p1= $('#season_p1').val();	
			p2= $('#season_p2').val();	
			season= p1;
			season+= p2;
			
			if(p1=='SS'){
				 Y=2000+(p2-1);
				 Y2=20+(p2);
				season_start_date=Y+'-10-01';
				season_end_date=Y2+'-03-31';
				
			}else{
				 Y=2000+(p2-1);
				 Y2=20+(p2);
				
				season_start_date=Y+'-04-01';
				season_end_date=Y2+'-09-30';
			}
			
		
		});

		$('#season_p2').on('change',function(){
			season='';
			p1= $('#season_p1').val();	
			p2= $('#season_p2').val();	
			season= p1;
			season+= p2;
			
			if(p1=='SS'){
				Y=2000+(p2-1);
				Y2=20+(p2);
				season_start_date=Y+'-10-01';
				season_end_date=Y2+'-03-31';
				
			}else{
				 Y=2000+(p2-1);
				 Y2=20+(p2);
				
				season_start_date=Y+'-04-01';
				season_end_date=Y+'-09-30';
			}
			
		});
		
		
			
		
	//	$("#cust_po_no").select2();


	/* var id_list='';
		
		$("#submit_defect_complain").click(function(){
			var formData = $("#qc_request_form").serialize(); //get all data from form
			  //do the POST thingies
			
			// e.preventDefault();

			  $.ajax({
				type: 'post',
				url: 'home.php',
				data: formData,
				success: function () {
				  alert('form submitted');
				  $("#qc_request_form").trigger('reset'); // reset form
				  $("#selected_order").hide();
				}
			  });


			return false; 
		});
		
		 */

		 /* Tree start */
		 
		 if ( $('.chk_def').is(':checked')) {

		 	
		 
			($('.chk_def').closest("li span")).addClass("alert alert-danger");
			
			$('input[type=checkbox]').each(function () {
				if ($(this).is(':checked')) { //when checkbox has been checked
					var obj = ($(this).closest("li span")).addClass("alert alert-danger");

				  }else{
				   var obj = ($(this).closest("li span")).removeClass("alert alert-danger");
				  }
			});
			
			
		 
		 }else{
		 
		 	

		  $('.tree li:has(ul)').addClass('parent_li').find(' > span').attr('title', 'Collapse this branch');
			var children = $('.tree li.parent_li > span').parent('li.parent_li').find(' > ul > li');
			$('.tree li.parent_li > span').attr('title', 'Collapse this branch').find(' > i').addClass('icon-plus-sign').removeClass('icon-minus-sign');
			if (children.is(":visible")) {
				children.hide('fast');
				$(children).attr('title', 'Expand this branch').find(' > i').addClass('icon-plus-sign').removeClass('icon-minus-sign');
				
			}

		}	
		 
		 
		$('.tree li.parent_li > span').on('click', function (e) {
			var children = $(this).parent('li.parent_li').find(' > ul > li');
			if (children.is(":visible")) {
				children.hide('fast');
				$(this).attr('title', 'Expand this branch').find(' > i').addClass('icon-plus-sign').removeClass('icon-minus-sign');
			} else {
				children.show('fast');
				$(this).attr('title', 'Collapse this branch').find(' > i').addClass('icon-minus-sign').removeClass('icon-plus-sign');
			}
			e.stopPropagation();
		});
		 
		 /* Tree End */
		 
		 $('.chk_def').on('click', function(e){
		 
			
			if ($(this).is(':checked')) { //when checkbox has been checked
					var obj = ($(this).closest("li span")).addClass("alert alert-danger");
					($(this).closest("li .list-group-item")).addClass("active");
				  }else{
				   var obj = ($(this).closest("li span")).removeClass("alert alert-danger");
					($(this).closest("li .list-group-item")).removeClass("list-group-item");
				  }
			
		 }); 
		  
				$('body').on('click', '.chk_def', function() {
				 $('#msg').html('');
				 $('#msg').hide('10000');
					if(!$('.chk_def').is(':checked')){
						$("#defect_submit").attr('disabled');
					}else{
						$("#defect_submit").attr('disabled',!$('.chk_def').is(':checked'));
					}
				
			if ($(this).is(':checked')) { //when checkbox has been checked
				   // var obj = ($(this).closest("li span")).addClass("alert alert-danger");
					 ($(this).closest("li .list-group-item")).addClass("alert alert-danger");
					
				  }else{
				 //  var obj = ($(this).closest("li span")).removeClass("alert alert-danger");
				   ($(this).closest("li .list-group-item")).removeClass("alert alert-danger");
				   
				  }
			});

			
			$('body').on('click', '#defect_submit', function() {
				
				if(!$('.chk_def').is(':checked')){
						$("#defect_submit").attr('disabled');
						event.preventDefault();
					}else{
						$("#defect_submit").attr('disabled',!$('.chk_def').is(':checked'));
						
						return;
					}
			
				var x= $(this).is(":disabled");
				
				if(x==true){
					 $('#msg').html('<div class="alert alert-warning"> You Must need to select atlist one defect.</div>');
					 $('#msg').show('10000');
				
				}
				
			});
		
		$('#cust_order_list').click(function(){
			
			var cust=$('#customer').val();
			var cust_po_no=$('#cust_po_no').val();
			//var cust_po_no='All';
			var cust_item=$('#cust_item').val();
			var cust_order='cust_order_list'
			 $("#order_list").html();
			$.ajax({
				url:'order_list.php',
				type:'GET',
				data:{customer:cust,cust_item:cust_item,cust_po:cust_po_no,cust_order:cust_order},
				success:function($result){			
					 $("#order_list").html($result);
				}
				
			});
		});
		
		
			$(document).on('change', '#customer', function(){
		
			var cust=$(this).val();
				$("#cust_item").html('');

			var	p1= $('#season_p1').val();	
			var	p2= $('#season_p2').val();	


				console.log(cust);
			$.ajax({
				url:'order_list.php',
				type:'post',
				data:{customer: cust, cust_item_no:'cust_item_no', ord_season: p1,ord_season_year: p2 },
				dataType:'json',
				beforeSend:function(){
					myApp.showPleaseWait();
				},
				success: function(data1){
				console.log(data1);
				 var appenddata1 = '<option value="All">All</option>';
					
					var $dl = data1.length;
					for(var $i = 0; $i < $dl; ++$i) {
					var $keys = Object.keys(data1[$i]);
						appenddata1 += '<option value="' + data1[$i][$keys[0]] + '">' + data1[$i][$keys[0]] +' # '+ data1[$i][$keys[1]] +' # '+ data1[$i][$keys[2]]+ '</option>';
					}
					
					$("#cust_item").append(appenddata1);
				  
				},
				complete: function() {
					myApp.hidePleaseWait();
				}
			});
		});

			$(document).on('change', '#chkAll', function(){

				if ($(this).is(':checked')) {
						$(".chk_shop").attr("checked","checked");
						QUANTITY();
					}else{

						$(".chk_shop").removeAttr('checked');
						QUANTITY();

						}

			});
		
	function get_Shop_Order_No(){
				
				var cust_item_no=$('#cust_item').val();
				var cust_code=$('#customer').val();
				var cust_po_no=$('#cust_po_no').val();
				
				$.ajax({
					url:'order_list.php',
					type:'get',
					data:{cust_code: cust_code,cust_item_no:cust_item_no, cust_po_no:cust_po_no, token:'get_shop_order_list_on_po'},
					dataType:'json',
					beforeSend:function(){
						myApp.showPleaseWait();
					},
					success: function(datas){

						var res = '';
					    for(var i = 0; i<datas.length; i++){
					        res+='<input type="checkbox" name="shop_orders[]" value="'+datas[i]+'" checked class="chk_shop">'+datas[i];
					    }
					    
						$("#shop_order_list").html(res);

					},
					complete:function(){
						 QUANTITY();
						}
				});
			}

			$("body").on("change",".chk_shop",function(){
				 QUANTITY();
	            });

			function QUANTITY(){

				var son="";
				 $(".chk_shop:checked").each(function(k,v) {
	                 son+="','"+ this.value; 
	                });

				 $.ajax({
						url:'order_list.php',
						type:'get',
						data:{shop_orders:son, token:'get_quantity'},
						dataType:'json',
						success: function(data3){
						
							$('#orderQty').html(data3);
						
						}
					});
	                
				}
			
			
			function Quantity(){
				
				var cust_item_no=$('#cust_item').val();
				var cust_code=$('#customer').val();
				var cust_po_no=$('#cust_po_no').val();
				console.log(cust_code);
				$.ajax({
					url:'order_list.php',
					type:'get',
					data:{cust_code: cust_code,cust_item_no:cust_item_no, cust_po_no:cust_po_no, qty:'qty'},
					dataType:'json',
					beforeSend:function(){
						myApp.showPleaseWait();
					},
					success: function(data2){
					
						$('#orderQty').html(data2);
					
					}
				});
			}
					
		
			$('#show_qty').on('click',function(){
				QUANTITY();
			});
			

			$('#cust_po_no').on('click',function(){
			//	Quantity();
				get_Shop_Order_No();
			});
			
			$('#cust_po_no').focusout('click',function(){
			//	Quantity();
				get_Shop_Order_No();
			});
			
			
		
	$("body").on('change', '#cust_item', function(){

		var cust_item_no=$(this).val();
		var cust=$('#customer').val();
		var	p1= $('#season_p1').val();	
		var	p2= $('#season_p2').val();	
		 console.log(cust_item_no +"----"+cust+"----"+p1+"----"+p2);
			$.ajax({
				url:'order_list.php',
				type:'GET',
				data:{customer: cust,cust_item_no:cust_item_no, ord_season:p1, ord_season_year:p2, cust_po_no:'cust_po_no'},
				
				beforeSend:function(){
					$("#cust_po_no").html('');
					//myApp.showPleaseWait();
				},
				success: function(data2){

					  $("#cust_po_no").append(data2);
					 	
				},
				complete: function() {
						
						get_Shop_Order_No();
						
					}
			});
		
			/* Get order Quantity */
		
		});
		$("#result").hide();
		//$("#result").html('<img src="images/gear.gif" class="img-circle"/>');
		
		
			$('#cmd_add_row').live('click',function(){		
			
				 var newrow='<tr id="row_add'+rowid+'"><td><input type="text"  name="explanation[]" /></td><td><a href="#" id="'+rowid+'"  class="drop btn btn-danger" name="drop"> <i class="fa fa-trash-o fa-lg"></i></a> </td></tr>';

				 $("table#defect_explanation tr:last").after(newrow);
						var aaa='#ass_code_'+rowid;
						$(aaa).focus();
						rowid++;
			});
			
			
			var myApp;
			
			myApp = myApp || (function () {
				var pleaseWaitDiv = $('<span Class="modal" id="pleaseWaitDialog" data-backdrop="static" data-keyboard="false" ><i class="fa fa-spinner fa-spin fa-4x"  ></i></span>');
				var pleaseWaitDiv = $('');
				return {
					showPleaseWait: function() {
						pleaseWaitDiv.modal();
					},
					hidePleaseWait: function () {
						pleaseWaitDiv.modal('hide');
					}

				};
			})();
			

			
			$('#defect_code').on('change',function(){
				var d_code=$(this).val();
				
				$('table#defect_explanation tr').not(function(){if ($(this).has('th').length){return true}}).remove();
				
				$.ajax({
					url:'ajax_qc.php',
					type:'get',
					data:{defect_code: d_code},
					dataType:'json',
					beforeSend:function(){
						$("#result").fadeIn();
						myApp.showPleaseWait();
						},
					success: function(data2){
						 var content = '';
						   jQuery.each(data2, function(i, v){
							 content +='<tr><td><input type="text" value="' + v + '" readonly /></td><td></td></tr>';
							  
						   });
							 $("table#defect_explanation tr:last").after(content);
					},
					complete: function() {
						$("#result").fadeOut();
						myApp.hidePleaseWait();
					}
				});
				
			
			});
		
		
		/* Pop up window for direct comment  */


		$('body').on('click','#direct_comment',function(){
			var row_id=$(this).closest('tr').attr('id');
			var qc_req_code=$('#qc_req_code_qc').val();
			var unique = '<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]."_"); ?>';
			var user_id = '<?php echo $_SESSION["SESS_MEMBER_ID"]; ?>';

			 if ( $('.chk_def').is(':checked')) {
			 	alert("You have already select explanation. So you can not proceed only with comment.");
			 	return false;
			 }

			$('#input_modal').modal({
				show:true,
				height:400,
				width:400,
				title:"Prossid"
				});
				
			var QC_REQ_INFO=$('#QC_REQ_INFO').html();
			var direct_comment ='<div id="qc_boser_review"><form method="POST" action="home.php"><input type="hidden" name="sql" value="qc_admin_direct_comment_submit"><div class="modal-dialog">    <div class="modal-content"> <input type="hidden"  name="user_from_id" value="'+unique+'" />    <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button><h4 class="modal-title" id="myModalLabel">Proceed With Comment</h4>    </div>     <div class="moal-body"><div class="row-fluid" style="padding:10px;"></div>  '+QC_REQ_INFO+'<input type="hidden" name="qc_req_code" value="'+qc_req_code+'">  Comment :	<textarea type="text" name="direct_proceed_comment" class="form-control" widht="100%"></textarea>		<div class="modal-footer">        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> <button type="submit" class="btn btn-primary">Proceed</button> </div>  </div></div></div> </form></div><div></div>';
			
			$('#input_modal_body').html(direct_comment);
		});
		

		

		$('body').on('click','#delete',function(){
			var row_id=$(this).closest('tr').attr('id');
			var qc_req_code=$('#qc_req_code').val();
			var unique = '<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]."_"); ?>';
			var user_id = '<?php echo $_SESSION["SESS_MEMBER_ID"]; ?>';

			$('#input_modal').modal({
				show:true,
				height:400,
				width:400,
				title:"Prossid"
				});
				
			var direct_comment ='<div id="qc_boser_review"><form method="POST" action="home.php"><input type="hidden" name="sql" value="qc_admin_direct_delete_submit"><div class="modal-dialog">    <div class="modal-content"> <input type="hidden"  name="user_from_id" value="'+unique+'" />    <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true"> &times;</span></button><h2 class="modal-title" id="myModalLabel">Delete Record</h2>    </div>     <div class="moal-body"><div class="row-fluid" style="padding:10px;"><h4> Do you want to delete this all distributed defect? If you do this you will get this Request in your new Request list.</h4></div><input type="hidden" name="qc_req_code" value="'+qc_req_code+'"> 	<div class="modal-footer">        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> <button type="submit" class="btn btn-primary">Delete</button> </div>  </div></div></div> </form></div><div></div>';
			
			$('#input_modal_body').html(direct_comment);
		});
		

		
		
		
	});


	</script>

									<link rel="stylesheet"
										href="plugins/fancybox/jquery.fancybox.css" type="text/css">

									<script type="text/javascript">

																
																
																function IMGread(input) {
																	
														            if (input.files && input.files[0]) {
														                var reader = new FileReader();
														                
														                var id=	input.id;
														                reader.onload = function (e) {
														                    var inputid='#'+id;
														                	$("#div-"+id).find('.blah').attr('src', e.target.result).width(150);
														                	$("#div-"+id).find('.fancybox').attr('href',e.target.result);

														                };
																	
																	reader.readAsDataURL(input.files[0]);
														            }
														        }	

																													
		function readIMG(input) {
			
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                var id=	input.id;
                reader.onload = function (e) {
                    var inputid='#'+id;
                	$(inputid).closest("div").find('.blah').attr('src', e.target.result).width(150);
                	$(inputid).closest("td").find('.fancybox').attr('href',e.target.result);

                };
			
			reader.readAsDataURL(input.files[0]);
            }
        }	

function DemoGallery(){
	$('.fancybox').fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
}
$(document).ready(function() {
	// Load Fancybox2 and make gallery in callback
	LoadFancyboxScript(DemoGallery);
	// Load Datatables and run plugin on tables 
$("#defect_img").hide();
	$('#img_change').on("change",function(){
		if($('#img_change').attr('checked')) {
			$("#defect_img").show();
		} else {
			$("#defect_img").hide();
		}
	});
	
});
</script>



<?php
/*
 * require('admin/connection.php');
 * $sql="SELECT b.user_email email
 * FROM [view_qc_request_details] a, [view_qc_user_defect_wise] b
 * where a.defect_group=b.defect_group
 * group by b.user_email";
 *
 * $rs=odbc_exec($conn_db,$sql);
 * $cc[]=array();
 * $cc_e='';
 * $x='';
 * $qc_res='bakey@apexfootwearltd.com';
 * while (odbc_fetch_row($rs)){
 * $cc[]=odbc_result($rs,"email");
 * if(odbc_result($rs,"email")!=$qc_res){
 * $x.= odbc_result($rs,"email").", ";
 * }
 * }
 * echo $x=rtrim($x,", ");
 */
/*
 * $to[]='bakey@apexfootwearltd.com';
 * $arr_cc=array_diff($cc,$to);
 *
 * echo '<pre>';
 * print_r($arr_cc);
 * echo '</pre>';
 */

// $sqlstr="select PART_NO,CREATE_DATE,DESCRIPTION from ifsapp.inventory_part ip
// where ip.contract ='UNIT1' and ip.part_no like '%UNA%'";
// $res=odbc_exec($conn_ifs,$sqlstr);
// $sTable='class="table table-condensed table-bordered"';
// $sRow='';
// echo ODBCToHTMLTable($res, $sTable, $sRow);

?>

