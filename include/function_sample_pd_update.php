<?php
function bulk_sample_status_update_pd() {
	?>

<style>
.btn-file {
	position: relative;
	overflow: hidden;
}

.btn-file input[type=file] {
	position: absolute;
	top: 0;
	right: 0;
	min-width: 100%;
	min-height: 100%;
	font-size: 100px;
	text-align: right;
	filter: alpha(opacity = 0);
	opacity: 0;
	background: red;
	cursor: inherit;
	display: block;
}

input[readonly] {
	background-color: white !important;
	cursor: text !important;
}
</style>


<script>
$(document).on('change', '.btn-file :file', function() {
  var input = $(this),
      numFiles = input.get(0).files ? input.get(0).files.length : 1,
      label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
  input.trigger('fileselect', [numFiles, label]);
});

$(document).ready( function() {
    $('.btn-file :file').on('fileselect', function(event, numFiles, label) {
        
        var input = $(this).parents('.input-group').find(':text'),
            log = numFiles > 1 ? numFiles + ' files selected' : label;
        
        if( input.length ) {
            input.val(log);
        } else {
            if( log ) alert(log);
        }
        
    });
});
</script>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home.php?m=sample_search_pd"><img alt=""
				src="images/search.png" title="Search"></a></li>
		<li>
			<div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div>
		</li>
	</ul>
</div>

<div class="main-area">

	<div class="table-content">
		<div class="row-fluid">
			<div class="panel panel-default col-md-4">
				<div class="panel-heading">
					<h3>
						<i class="fa fa-file"></i> Upload file for sample Available status update.
					</h3>
				</div>
				<div class="panel-body">
					<form enctype="multipart/form-data" method="post" role="form"
						action="home.php">
						<input type="hidden" name="sql"
							value="sample_satatus_update_excel_upload">

						<h4>Choose File</h4>
						<div class="input-group box-shadow">
							<span class="input-group-btn"> <span
								class="btn btn-default btn-file"> Browse&hellip; <input
									type="file" name="file" id="file" required="required">
							</span>
							</span> <input type="text" class="form-control" readonly>
						</div>
				
				</div>
				<button type="submit" class="btn btn-default" name="Import"
					value="Import">Upload</button>
				</form>
			</div>
			<div class="panel panel-warning col-md-4">
				<div class="panel-heading">

					<a href="Format/upload_format.xlsx"><h3>
							<i class="fa fa-file-excel-o"></i> Download File Format
						</h3></a>
					<!--
	<input type="button" onclick="tableToExcel('upload_file_format_pd', 'Upload File Format')" value="Export to Excel">
	-->
				</div>
				<div class="panel-body">
					<div calss="alert alert-warning">
						<span class="label label-info"> <strong><i> Note :</i></strong></span>
						Please download the system format file. Set your data in this file
						as per following format and upload it. <br /> <span
							class="label label-warning"> <strong><i> Otherwise it will show
									error!!</i></strong></span>
					</div>
					<table class="table table-bordered table-condensed"
						id="upload_file_format_pd">
						<thead>
							<tr>
								<td>sample_order_no</td>
								<td>sample_cat_status</td>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>SS15-26/2</td>
								<td>Available</td>
							</tr>
							<tr>
								<td>SS15-26/2</td>
								<td>Available</td>
							</tr>

						</tbody>
					</table>
				</div>
			</div>
		<div class="col-md-4">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h3>
						<i class="fa fa-file"></i> Single update
					</h3>
				</div>
				<div class="panel-body">
					<form enctype="multipart/form-data" method="post" role="form"
						action="home.php">
						<input type="hidden" name="sql"
							value="sample_satatus_single_update">
							Sample Order No
							<input type="text" class="form-control" name="sample_order_no">
							Status
							<input type="text" class="form-control" name="sample_cat_status">

				</div>
				<div class="panel-footer">
				<button type="submit" class="btn btn-primary ">Update</button>
				</div>
				</form>
			</div>
		</div>
		</div>
	</div>
<?php
}


function sample_satatus_single_update(){
	include("admin/connection.php");
	odbc_autocommit($conn_db,false);
	$sample_order_no=$_POST["sample_order_no"];
		$user_name = $_SESSION ["SESS_MEMBER_ID"];
		$update_date = date ( 'Y-m-d H:i:s' );
		
				$sample_order_no = $_POST ['sample_order_no'];
				$sample_cat_status = $_POST ['sample_cat_status'];
				$sample_order_id= ReturnFieldValue("view_sample_all","valid=1 AND sample_order_no='$sample_order_no'" , "sample_order_id");
				//,[user_name]			='$user_name'
				$Query = "UPDATE tbl_sample_order
					SET
						 [sample_cat_status]	='$sample_cat_status'	
						,[update_date]			='$update_date'
					WHERE
						sample_order_no		='$sample_order_no'";
				
				odbc_exec($conn_db, $Query);
				
				$Query1 = "UPDATE tbl_sample_info
					SET
						 [sample_cat_status]	='$sample_cat_status'
						,[update_date]			='$update_date'
					WHERE
						sample_order_no		='$sample_order_no'";

				odbc_exec($conn_db, $Query1);

				if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			
			if(SeekRecord("tbl_order o, view_sample_all s", "o.sample_order_no=s.sample_order_no 
			AND o.order_status=1 AND NULLIF(o.shop_order_no, '') IS NOT NULL
			AND s.sample_order_id in ($sample_order_id)  ")==true){
				sample_availability_status_email($sample_order_id);
			}
				?><script language="javascript"> alert("Approval update Successfully Complete.");</script><?php
			} else {
			see_error:
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );

}
function sample_satatus_update_excel_upload() {
	if (isset ( $_POST ['Import'] )) {
		
		$filename = $_FILES ["file"] ["tmp_name"];
		
		require_once 'Classes/PHPExcel.php';
		
		$cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3; /* here i added */
		$cacheEnabled = PHPExcel_Settings::setCacheStorageMethod ( $cacheMethod );
		if (! $cacheEnabled) {
			echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
		}
		$objPHPExcel = new PHPExcel ();
		$inputFileType = PHPExcel_IOFactory::identify ( $filename );
		$objReader = PHPExcel_IOFactory::createReader ( $inputFileType );
		$objReader->setReadDataOnly ( true );
		
		/**
		 * Load $inputFileName to a PHPExcel Object *
		 */
		$objPHPExcel = $objReader->load ( $filename );
		$total_sheets = $objPHPExcel->getSheetCount ();
		$allSheetName = $objPHPExcel->getSheetNames ();
		$objWorksheet = $objPHPExcel->setActiveSheetIndex ( 0 );
		$highestRow = $objWorksheet->getHighestRow ();
		$highestColumn = $objWorksheet->getHighestColumn ();
		$highestColumnIndex = PHPExcel_Cell::columnIndexFromString ( $highestColumn );
		for($row = 1; $row <= $highestRow; ++ $row) {
			for($col = 0; $col < $highestColumnIndex; ++ $col) {
				$value = $objWorksheet->getCellByColumnAndRow ( $col, $row )->getValue ();
				
				$arraydata [$row - 1] [$col] = $value;
			}
		}
		
		echo '
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=sample_search_pd"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>
	</div>

	<style type="text/css">
    #doublescroll { overflow: auto; overflow-y: hidden; }
    #doublescroll table { margin: 0; padding: 1em; white-space: nowrap; }
</style>
	
<div class="main-area">

	<div class="table-content">


		<div class="panel panel-info">
			<div class="panel-heading">
			<form method="post" action="home.php">
				<input type="hidden" name="sql" value="sample_satatus_update_pd_submit">';
		?>
				<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				<?php
		echo '
				<input type="hidden" name="get_xls" value="get_xls" />
				<button class="btn btn-primary" type="submit" id="xls_submit" value="Submit" name="xls_submit">Table Update</button>
			</div>
			<div class="panel-body">
				<div class="table-responsive">
				<div id="doublescroll">
				<table class="table table-condensed table-bordered">';
		
		foreach ( $arraydata as $key => $value ) {
			echo '<thead><tr>';
			if ($key == 0) {
				foreach ( $value as $k => $v ) {
					echo '<th>' . strtoupper ( str_replace ( '_', ' ', $v ) ) . '</th>';
				}
				echo '</tr></thead><tbody>';
			} else {
				$i = 0;
				foreach ( $value as $k => $v ) {
					$id=ReturnFieldValue("view_sample_all","sample_order_no='".$v."'","sample_order_id");
					echo '<td><input type="hidden" name="' . $arraydata [0] [$i] . '[]" value="' . $v . '">' . $v . '</td>';
					$i ++;
				}
			}
			echo '</tr>';
		}
		echo '<tbody></table>
			
		</form>
		</div>	
	</div>';
		
		if ($key < 1) {
			echo "<div class='alert alert-warning'>There are not enough information in your uploaded file. Please check...</div>";
			?>
			
		<script type="text/javascript">
			$(document).ready(function(){
				$("#xls_submit").attr('disabled', true); 
			});
		</script>
		<?php
		}
	}
}
function sample_satatus_update_pd_submit() {
	if (isset ( $_POST ['get_xls'] ) && $_POST ['get_xls'] == 'get_xls') {
		
		$user_name = $_SESSION ["SESS_MEMBER_ID"];
		$update_date = date ( 'Y-m-d H:i:s' );
		
		$i = 0;
		$array = array ();
		$samp_id = array ();

		$chk=array();

		
		foreach ( $_POST ['sample_order_no'] as $key => $value ) {
			if ($value != '') {
				$sample_order_no = $_POST ['sample_order_no'] [$key];
				$sample_cat_status = $_POST ['sample_cat_status'] [$key];
				$sample_order_id= ReturnFieldValue("view_sample_all","valid=1 AND sample_order_no='$sample_order_no'" , "sample_order_id");

				//,[user_name]			='$user_name'
				$Query = "UPDATE tbl_sample_order
					SET
						 [sample_cat_status]	='$sample_cat_status'
						
						,[update_date]			='$update_date'
					WHERE
						sample_order_no		='$sample_order_no'";
				
				$array [] = $Query;
				
				$Query = "UPDATE tbl_sample_info
					SET
						 [sample_cat_status]	='$sample_cat_status'

						,[update_date]			='$update_date'
					WHERE
						sample_order_no		='$sample_order_no'";
				
				$array [] = $Query;

				if($sample_order_id!="")
				$samp_id [] = $sample_order_id;

				
			}
		}
		$array = array_keys ( array_flip ( $array ) );
		$samp_id = array_keys ( array_flip ( $samp_id ) );
		
		$smp_ord_id = implode ( ',', $samp_id );
		
		$smp_ord_id = ltrim ( $smp_ord_id,',');

		echo '
		<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=sample_search_pd"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>
	</div>

<div class="main-area">

	<div class="table-content">		
		';
		
		require ('admin/connection.php');
		$Return = odbc_autocommit ( $conn_db, FALSE );
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		
		foreach ( $array as $key => $value ) {
			odbc_exec ( $conn_db, $value );
		}
		
		/* insert into history */
		$sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id in($smp_ord_id)";
		odbc_exec ( $conn_db, $sql_history );
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			
			if(SeekRecord("tbl_order o, view_sample_all s", "o.sample_order_no=s.sample_order_no 
			AND o.order_status=1 AND NULLIF(o.shop_order_no, '') IS NOT NULL
			AND s.sample_order_id in ($smp_ord_id)  ")==true){
				sample_availability_status_email($smp_ord_id);
			}
			
			
			
			?>
			<script language="javascript">			
				$(function(){
					alert("Approval update Successfully Complete.");
				});
			</script>
			
			<?php
		} else {
			see_error:
			odbc_rollback ( $conn_db );
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close ( $conn_db );
	}
}


function sample_availability_status_email($smp_ord_id){
	include "admin/connection.php";
	$username=$_SESSION["SESS_NAME"];
	$query="SELECT o.cust_name customer, REPLACE(CONVERT(NVARCHAR,o.cd_date, 106), ' ', '-') cd_date, REPLACE(CONVERT(NVARCHAR,o.pd_date, 106), ' ', '-') pd_date, o.last, o.apex_sales_part, o.upper_leather_1, o.totalqty Quantity, o.shop_order_no, o.sample_order_no, s.sample_cat_status Availibility FROM tbl_order o, view_sample_all s 
			WHERE  o.sample_order_no=s.sample_order_no 
			AND o.order_status=1 AND NULLIF(o.shop_order_no, '') IS NOT NULL
			AND s.sample_order_id in ($smp_ord_id) ";
	$rs=odbc_exec($conn_db, $query);
	
	$data=ODBCToHTMLTable($rs,' style= "border: 1px solid black;"' , 'style= "border: 1px solid gray;"');
	
	$email_body = 'Dear All,<br />' . $username . ' has been updated Sample available Status.
					 The following shop order(s) srf are available there.
					<br/>
					';
	
	$email_body .= $data;

	$cc = $_SESSION["SESS_EMAIL"];
	
	$rs = odbc_exec ( $conn_db,"SELECT *  FROM [tbl_user]  WHERE user_area in('OM','PD')  AND user_email is not null  ");
	
	while ( odbc_fetch_row ( $rs ) ) {
		$cc_to [] =odbc_result ( $rs, "user_email" );
	}
	
	$to = implode ( ", ", $cc_to );
	
	
	$subject = "Notification for Sample Availability status update";
	$email_message = $email_body;

	$email_message;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	 $SQLx = "INSERT INTO [tbl_email]
	([e_from]	,[e_sub]	,[e_body]	,[e_code]	,[entry_date])	VALUES
	('$to','$subject','$email_message','$e_code','$d_time')";
	
	odbc_exec ( $conn_db, $SQLx );
	
	$eml = $to . "','" . $cc;
	$sql2 = "SELECT[sl]	,[user_id],[user_name],[user_pass],[user_email],[user_level],[user_area] FROM [tbl_user]
	WHERE user_email in('$eml')
	";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	
	$value = "";
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$e_user_id = odbc_result ( $rs2, 'user_id' );
		$e_user_email = odbc_result ( $rs2, 'user_email' );
		$value .= " ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
	}
	$value = rtrim ( $value, "," );
	
	$Query = "INSERT INTO [tbl_email_status]
	([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
	VALUES	$value	";
	
	odbc_exec ( $conn_db, $Query );
}



function search_sample_order_pd() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">


		<ul>

			<li><a href="home.php?m=home"><img alt=""
					src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=sample_search_pd"><img alt=""
					src="images/search.png" title="Search"></a></li>
			<li>
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>
		</ul>

	</div>

	<div class="main-area">


		<div class="table-content">

			<div class="headerbar">
				<div style="padding: 1px;">
					<h4>Order Search Form</h4>
				</div>
			</div>


			<input type="hidden" name="user_from_id"
				value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />


			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span3">
						<div class="widget">
							<div class="widget-title">
								<h5>Search</h5>
							</div>

							<div class="padded">
								<table>
									<tr>
										<td>Search From</td>
										<td><select name="field_name" id="field_name"
											class="input-medium">
												<option value="sample_order_no">Sample Order No</option>
												<option value="cust_code">Customer Code</option>
												<option value="cust_name">Customer</option>
												<option value="apex_sales_part">Apex Sales Part</option>
												<option value="sample_type">Sample Type</option>
												<option value="last">Last</option>
												<option value="sample_order_id" selected>Sample ID</option>

										</select></td>
									</tr>
									<tr>
										<td>Like</td>
										<td><input type="text" required="required" id="sample_search"
											class="input-medium" name="sample_search" /></td>
									</tr>
								</table>



							</div>
						</div>

					</div>
					<!--div span3-->

					<div class="span9" id="result_order_details">
						<div class="widget">
							<div class="widget-title">
								<h5>Search Result/s</h5>
							</div>

							<div class="padded">
								<div id="search_result" class="search_result"></div>

							</div>
						</div>


					</div>
					<!--span9-->
				</div>
				<!-- div row fluid-->
			</div>
		</div>
	</div>


<?php
}
function sample_update_pd() {
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	require ("admin/connection.php");
	$sample_order_id = $_POST ['sample_order_id'];
	
	$sql = "Select * from tbl_sample_order where sample_order_id=$sample_order_id ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	
	while ( odbc_fetch_row ( $rs ) ) {
		
		$slno = odbc_result ( $rs, 'sl' );
		$sample_order_id = odbc_result ( $rs, 'sample_order_id' );
		$sample_order_no = odbc_result ( $rs, 'sample_order_no' );
		$sample_type = odbc_result ( $rs, 'sample_type' );
		$cust_code1 = odbc_result ( $rs, 'cust_code' );
		$cust_name1 = odbc_result ( $rs, 'cust_name' );
		$apex_sales_part1 = odbc_result ( $rs, 'apex_sales_part' );
		$old_apex_aritcle1 = odbc_result ( $rs, 'old_apex_aritcle' );
		$last1 = odbc_result ( $rs, 'last' );
		$pair = odbc_result ( $rs, 'pair' );
		$size = odbc_result ( $rs, 'size' );
		$sock_label = odbc_result ( $rs, 'sock_label' );
		$sock_design = odbc_result ( $rs, 'sock_design' );
		$request_date = date ( 'Y-m-d', strtotime ( odbc_result ( $rs, 'request_date' ) ) );
		if ($request_date == '1970-01-01') {
			$request_date = '';
		}
		
		$pd = odbc_result ( $rs, 'pd' );
		$dispatch_date = date ( 'Y-m-d', strtotime ( odbc_result ( $rs, 'dispatch_date' ) ) );
		if ($dispatch_date == '1970-01-01') {
			$dispatch_date = '';
		}
		$delivery_date = date ( 'Y-m-d', strtotime ( odbc_result ( $rs, 'delivery_date' ) ) );
		if ($delivery_date == '1970-01-01') {
			$delivery_date = '';
		}
		
		$awb_no = odbc_result ( $rs, 'awb_no' );
		$awb_no2 = odbc_result ( $rs, 'awb_no2' );
		
		$sample_status = odbc_result ( $rs, 'sample_status' );
		$approval = odbc_result ( $rs, 'approval' );
		$approved_date = date ( 'Y-m-d', strtotime ( odbc_result ( $rs, 'approved_date' ) ) );
		if ($approved_date == '1970-01-01') {
			$approved_date = '';
		}
		
		$agent_responsable = odbc_result ( $rs, 'agent_responsable' );
		$pd_sl_no = odbc_result ( $rs, 'pd_sl_no' );
		$remarks = odbc_result ( $rs, 'remarks' );
		$remarks2 = odbc_result ( $rs, 'remarks2' );
		$remarks3 = odbc_result ( $rs, 'remarks3' );
		$picture = odbc_result ( $rs, 'picture' );
		$valid = odbc_result ( $rs, 'valid' );
		
		$tag_cat = odbc_result ( $rs, 'tag_cat' );
		$tag_cat_status = odbc_result ( $rs, 'tag_cat_status' );
		$tag_cat_status_date = date ( "Y-m-d", strtotime ( odbc_result ( $rs, 'tag_cat_status_date' ) ) );
		if ($tag_cat_status_date == '1970-01-01') {
			$tag_cat_status_date = '';
		}
		
		$sample_cat = odbc_result ( $rs, 'sample_cat' );
		$sample_cat_status = odbc_result ( $rs, 'sample_cat_status' );
		$sample_cat_status_date = date ( "Y-m-d", strtotime ( odbc_result ( $rs, 'sample_cat_status_date' ) ) );
		if ($sample_cat_status_date == '1970-01-01') {
			$sample_cat_status_date = '';
		}
	}
	
	?>
	<form method="POST" action="home.php" class="form-horizontal"
		enctype="multipart/form-data" role="form" name="order_form"
		id="order_form" autocomplete="off"
		onKeyPress="return disableEnterKey(event)">


		<div class="sidebar">

			<ul>
				<li><a href="home.php?m=home"><img alt=""
						src="images/dashboard24x24.png" title="Dashboard"></a></li>

				<button type="submit" id="submit" value="Save">
					<li><a id="save"><img alt="" src="images/save.png" title="Save"></a></li>
				</button>
				<li>
					<div style="color: #ACACAC; text-align: center;" id="loading">
						<img src="images/loading_transparent.gif"><br /> loading..
					</div>
				</li>
			</ul>

		</div>

		<div class="main-area">

			<div class="table-content">
				<div class="headerbar">
					<div style="padding: 1px;">
						<h4>Sample Manage</h4>
					</div>

				</div>

				<input type="hidden" name="sql"
					value="sample_order_update_submit_pd" /> <input type="hidden"
					name="slno" value="<?php echo $slno; ?>" /> <input type="hidden"
					name="sample_order_no" value="<?php echo $sample_order_no; ?>" /> <input
					type="hidden" name="action" value="Save"> <input type="hidden"
					name="user_from_id"
					value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />


				<div class="row">
					<div class="span7">
						<div class="widget">
							<div class="widget-title">
								<h4 class="col-sm-8"> Update Information for Sample order ID : <?php echo $sample_order_id; ?></h4>
								<input type="hidden" name="sample_order_id"
									value="<?php echo $sample_order_id; ?>" />
								<div class="text-right">
									<span class="label">Status :</span> <?php if($valid==1){ echo "Active";}else{echo "Cancel";}; ?>
					</div>
							</div>

							<div class="padded">
								<div class="padded">
									<div class="row">
										<div class="col-md-12">
											<div class="thumbnail">
												<table class="table table-bordered table-condensed">
													<tr>
														<td><span class="label label-primary"> CUSTOMER </span></td>
														<td><?php echo $cust_code1 ;?></td>
														<td><?php echo $cust_name1 ;?></td>
													</tr>
												</table>
											</div>
										</div>

										<div class="col-sm-6 col-md-6">
											<div class="thumbnail">
												<table class="table table-bordered table-condensed">
													<tr>
														<td><span class="label label-primary">Sample Order No. </span></td>
														<td>
											<?php echo $sample_order_no; ?>
										</td>
													</tr>
													<tr>
														<td><span class="label label-primary">Order Type</span></td>
														<td>
											<?php echo $sample_type;?>
										</td>
													</tr>
													<tr>
														<td><span class="label label-primary">No of Pair</span></td>
														<td>
											<?php echo $pair; ?>
										</td>
													</tr>
													<tr>
														<td><span class="label label-primary">Size</span></td>
														<td>
											<?php echo $size; ?>
										</td>
													</tr>

													<tr>
														<td><span class="label label-primary">Aritcle</span></td>
														<td><?php echo $apex_sales_part1 ; ?></td>
													</tr>

													<tr>
														<td><span class="label label-primary">OLD ARTICLE</span></td>
														<td><?php echo $old_apex_aritcle1; ?></td>
													</tr>
													<tr>
														<td><span class="label label-primary">LAST</span></td>
														<td><?php echo $last1; ?></td>

													</tr>
													<tr>
														<td><span class="label label-primary">Sock Label</span></td>
														<td><?php echo $sock_label; ?></td>
													</tr>
													<tr>
														<td><span class="label label-primary">Sock Design</span></td>
														<td><?php echo $sock_design; ?></td>
													</tr>
													<tr>
														<td><span class="label label-primary">Request Date</span></td>
														<td><?php echo $request_date; ?></td>
													</tr>

													<tr>
														<td><span class="label label-primary">Delivery Date</span></td>
														<td><?php echo $delivery_date; ?></td>
													</tr>


												</table>
											</div>
										</div>

										<div class="col-sm-2 col-md-6">
											<div class="thumbnail">
												<table class="table-bordered table-condensed">
													<tr>
														<td><span class="label label-primary">AWB No</span></td>
														<td><input type="text" id="awb_no" class="input-medium"
															name="awb_no" value="<?php echo $awb_no; ?>" /></td>
													</tr>
													<tr>
														<td><span class="label label-primary">Dispatch Date</span></td>
														<td><input type="text" class="input-medium"
															id="dispatch_date" value="<?php echo $dispatch_date; ?>"
															name="dispatch_date" /></td>
													</tr>
													<tr>
														<td><span class="label label-primary">More AWB No(If any)</span></td>
														<td><input type="text" id="awb_no2" class="input-medium"
															name="awb_no2" value="<?php echo $awb_no2; ?>" /></td>
													</tr>


													<tr>
														<td><span class="label label-primary">PD</span></td>
														<td><?php echo $pd; ?></td>
													</tr>

													<tr>
														<td><span class="label label-primary">Sample Status</span></td>
														<td><?php echo $sample_status; ?></td>
													</tr>
													<tr>
														<td><span class="label label-primary">Approval</span></td>
														<td><?php echo $approval; ?></td>
													</tr>
													<tr>
														<td><span class="label label-primary">Approved Date</span></td>
														<td><?php echo $approved_date; ?></td>
													</tr>

													<tr>
														<td><span class="label label-primary">Agent Name</span></td>
														<td> <?php echo $agent_responsable; ?></td>
													</tr>
													<tr>
														<td><span class="label label-primary">PD Serial No</span></td>
														<td><input type="text" name="pd_sl_no"
															value="<?php echo $pd_sl_no; ?>" /></td>
													</tr>

												</table>
											</div>
										</div>
										<!--------This part is not need  ---------------------------------------------------------							
							<div class="col-sm-2 col-md-12">
								<div class="thumbnail">
								   <table>
									<tr>
										<th><span class="label label-primary"> Tag Sample</span></th>
										<th><span class="label label-primary"> Tag Sample Status</span></th>
										<th><span class="label label-primary"> Tag Sample Status Date</span></th>
									</tr>
									<tr>
									 <td>
									  <select name="tag_cat" >
										  <option value="" <?php if($tag_cat=='') echo "Selected"; ?> ></option>
										  <option value="Tag Sample" <?php if($tag_cat=='Tag Sample') echo "Selected"; ?> >Tag Sample</option>
									  </select>
									 </td>
									 <td>
									  <select name="tag_cat_status" >
										  <option value="" <?php if($tag_cat_status=='') echo "Selected"; ?> ></option>
										  <option value="Received" <?php if($tag_cat_status=='Received') echo "Selected"; ?>>Received</option>
										  <option value="Not Received" <?php if($tag_cat_status=='Not Received') echo "Selected"; ?> >Not Received</option>
									  </select>
									 </td>
									 <td>
									  <input type="text" class="input-medium" id="tag_cat_status_date" name="tag_cat_status_date" value="<?php echo $tag_cat_status_date ?>" />
									 </td>
									</tr>
									</table>
									
								</div>
							</div>

---------------------------------------------------------------------------------->

										<div class="col-sm-2 col-md-12">
											<div class="thumbnail">
												<table>
													<tr>
														<th><span class="label label-primary"> Sample Category</span></th>
														<th><span class="label label-primary"> Status</span></th>
														<th><span class="label label-primary"> Status Date</span></th>
													</tr>
													<tr>
														<td><input type="text" name="sample_cat" id="sample_cat"
															value="<?php echo $sample_cat;?>" /> <!--
									  <select name="sample_cat" >
										  <option value="Keep Sample" <?php if($sample_cat=='Keep Sample') echo "Selected"; ?> >Keep Sample</option>
										  <option value="Confirmation Sample" <?php if($sample_cat=='Confirmation Sample') echo "Selected"; ?> >Confirmation Sample</option>
									  </select>
									  --></td>
														<td><select name="sample_cat_status">
																<option value=""
																	<?php if($sample_cat_status=='') echo "Selected"; ?>></option>
																<option value="Available"
																	<?php if($sample_cat_status=='Available') echo "Selected"; ?>>Available</option>
																<option value="Not Available"
																	<?php if($sample_cat_status=='Not Available') echo "Selected"; ?>>Not
																	Available</option>

																<option value="Received"
																	<?php if($sample_cat_status=='Received') echo "Selected"; ?>>Received</option>
																<option value="Not Received"
																	<?php if($sample_cat_status=='Not Received') echo "Selected"; ?>>Not
																	Received</option>
														</select></td>
													</tr>
												</table>

											</div>
										</div>




										<div class="col-sm-2 col-md-12">
											<div class="thumbnail">
												<div class="form-group">

													<div class="col-sm-12">
														<span class="label label-primary"> Remarks</span>
														<div class="table-bordered">
									<?php echo $remarks; ?>
									</div>
													</div>

													<div class="col-sm-12">
														<span class="label label-primary"> Remarks2</span>
														<div class="table-bordered">
									<?php echo $remarks2; ?>
									</div>
													</div>

													<div class="col-sm-12">
														<span class="label label-primary"> Remarks3</span>
														<div class="table-bordered">
									<?php echo $remarks3; ?>
									</div>
													</div>
												</div>

											</div>
										</div>
										<div class="col-sm-2 col-md-12">
											<div class="thumbnail">
												<table>
													<tr>
														<td class="label">Picture</td>
														<td>
		
											<?php if($picture!='') echo "<img src='sample_img/".$picture."'/>"; ?>
											<img id="blah" src="#" alt="" />
														</td>
													
													
													<tr>
												
												</table>
											</div>
										</div>
									</div>

								</div>

							</div>
						</div>
					</div>
					<div class="span5">
						<div class="widget">
							<div class="widget-title">Uploaded Data</div>
							<div class="padded">
								<div class="thumbnail">
						<?php
	$query = "SELECT [sl]
								  ,[sample_order_id]
								  ,[element_id]
								  ,[element]
								  ,[material]
								  ,[um]
								  ,[entry_date]
							  FROM [AFLDB].[dbo].[tbl_sample_material_dtls] where sample_order_id=$sample_order_id ";
	
	$rs_dtls = odbc_exec ( $conn_db, $query );
	
	if (odbc_num_rows ( $rs_dtls ) > 0) {
		
		echo '<table class="table table-condensed" id="sample_material">
										<tr>
										<th></th>
										<th></th>
										<th class="label">Material</th>
										<th ><span class="label">UM</span></th>
										<th></th>
										</tr>';
		while ( odbc_fetch_row ( $rs_dtls ) ) {
			
			$sl = odbc_result ( $rs_dtls, 'element_id' );
			$element = odbc_result ( $rs_dtls, 'element' );
			$material = odbc_result ( $rs_dtls, 'material' );
			$um = odbc_result ( $rs_dtls, 'um' );
			
			echo '<tr>';
			echo '<td><input type="hidden" name="sl[]" value="' . $sl . '"/><span class="label">' . $sl . '</span></td>';
			echo '<td><input type="hidden" name="element[]" value="' . $element . '"/>' . $element . '</td>';
			echo '<td><input readonly="readonly" type="text"  name="material[]" value="' . $material . '"/></td>';
			echo '<td><input readonly="readonly" type="text" style="width:50px;" name="um[]" value="' . $um . '"/></td><td></td>';
			echo '</tr>';
		}
	} else {
		echo '<table id="sample_material">
										<tr>
										<th></th>
										<th></th>
										<th class="label">Material</th>
										<th ><span class="label">UM</span></th>
										</tr>';
	}
	echo '</table>';
	// echo '<a href="#" id="cmd_add_row">Add Row</a>';
	
	?>

					</div>
							</div>
						</div>
					</div>
				</div>
			</div>
	
	</form>
	
	<?php
}

/*
 * Update Sample Order
 */
function sample_order_update_submit_pd() {
	include ('admin/connection.php');
	
	$sample_order_id = $_POST ['sample_order_id'];
	
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
	
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$action = $_POST ['action'];
	
	$Return = odbc_autocommit ( $conn_db, FALSE );
	
	// goto ABID;
	
	// update order_id in serial_manage table
	
	$customer = array ();
	if (isset ( $action ) == true && $action == 'Save') {
		
		$sample_order_no = clean ( $_POST ['sample_order_no'] );
		$slno = clean ( $_POST ['slno'] );
		$awb_no = clean ( $_POST ['awb_no'] );
		$awb_no2 = clean ( $_POST ['awb_no2'] );
		$dispatch_date = date ( "Y-m-d", strtotime ( clean ( $_POST ['dispatch_date'] ) ) );
		
		$pd_sl_no = clean ( $_POST ['pd_sl_no'] );
		/*
		 * $tag_cat=clean($_POST['tag_cat']);
		 * $tag_cat_status=clean($_POST['tag_cat_status']);
		 * $tag_cat_status_date=date("Y-m-d",strtotime(clean($_POST['tag_cat_status_date'])));
		 */
		$sample_cat = clean ( $_POST ['sample_cat'] );
		$sample_cat_status = clean ( $_POST ['sample_cat_status'] );
		$sample_cat_status_date = date ( "Y-m-d", strtotime ( clean ( $_POST ['sample_cat_status_date'] ) ) );
		
		$user_name = $_SESSION ["SESS_MEMBER_ID"];
		$entry_date = date ( 'Y-m-d' );
		$update_date = date ( 'Y-m-d H:i:s' );
		
		//,[user_name]='$user_name'
           

		$sql = "UPDATE [tbl_sample_order] 
			SET
		    [awb_no]='$awb_no',[awb_no2]='$awb_no2'
           ,[dispatch_date]='$dispatch_date'
		   ,[pd_sl_no]='$pd_sl_no'
		   ,[sample_cat]='$sample_cat'
		   ,[sample_cat_status]='$sample_cat_status'
		   ,[sample_cat_status_date]='$sample_cat_status_date'
           ,[update_date]='$update_date'
		   WHERE [sample_order_id]=$sample_order_id and [sl]=$slno
		   ";
		
		odbc_exec ( $conn_db, $sql );
		
		/* insert into history */
		$sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
		odbc_exec ( $conn_db, $sql_history );
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">	alert("sample Order ' . $sample_order_id . ' Update Successfully");	</script>';
			$_SESSION ["order_save_success"] = "Sample Order ID '.$sample_order_id.' Update Successfully";
			/* Call Report */
			// rpt_sample_order($sample_order_id);
			search_sample_order ();
		} else
			odbc_rollback ( $conn_db );
		
		odbc_close ( $conn_db );
	}
}

?>		


		