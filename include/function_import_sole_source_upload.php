<?php
function import_sole_source_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="import_sole_source_upload_submit">
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><div style="color: #ACACAC; text-align: center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<h4>ORDER WISE OUTSOLE INFO UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					
				
					
					<tr>
						<th>SELECT FILE : </th><td><input type="file" name="file" id="file" class="round full-width-input" required accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" ></td>
					</tr>
					<tr>
						<th></th><td align="right"><input type="submit" value="UPLOAD" class="button"></td>
					</tr>
					</table>
					</div>
					</div>
					</div>
						<div class="col-md-8">
							<div class="widget">
								<div class="widget-title"><h4>EXCEL FORMAT</h4></div>
								<div class="padded" style="margin:10px;">
									<table width="100%" >
										<tr>
											<td><img alt="Excell" src="images/outsole_info_upload.PNG" title="Excell"></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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
</form>
<?php
}

/**
 * Created By Sajeeb Barman
 * Date : 05-04-2022
 * import_sole_source_upload_submit
 */
function import_sole_source_upload_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	//$order_no = $_POST['order_no'];
	//$season = $_POST['season'];
	//$season_year = $_POST['season_year'];
	
	if(SeekRecord("tbl_importsole_info","season='SS' AND season_year=14")==true){

	
		$q="INSERT INTO tbl_importsole_info_history SELECT * FROM tbl_importsole_info ";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_importsole_info WHERE season='$season' AND season_year=$season_year");


	/*	if(SeekRecord("tbl_importsole_info")==true){

	
		$q="INSERT INTO tbl_importsole_info_history SELECT * FROM tbl_importsole_info ";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_importsole_info WHERE order_no=$order_no");
	*/
			?>
				<script language="javascript">	alert("Replecing common material for This Season Year.");</script>
			<?php

		}
			if (isset($_FILES['file'])) {
				if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
					$msg = "Form Already Submitted ";
					echo '<script>alert("Form Already submited")</script>';
					return false;
				endif;

				$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
				odbc_autocommit($conn_db, false);
				
				$name    = $_FILES['file']['name'];
				$tmp_loc = $_FILES['file']['tmp_name'];
				$extension = pathinfo($name, PATHINFO_EXTENSION);
				$new =  'master_excel_file'.uniqid($user_id). '.' .$extension;
				$pathAndName = "upload_costing/" . $new;
				$moveResult = move_uploaded_file($tmp_loc, $pathAndName);
				if (($extension != 'xlsx') && ($extension != 'xls')) {
					echo "File is not supported.";
				} else {
					set_include_path(get_include_path() . PATH_SEPARATOR . 'Classes/');
					include 'PHPExcel/IOFactory.php';
					$inputFileName = $pathAndName;
					try {
						$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
					} catch(Exception $e) {
						die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
					}
					$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					$arrayCount = count($allDataInSheet);
					for($i=2; $i<=$arrayCount; $i++){
						

                       $order_no 	= trim($allDataInSheet[$i]["A"]); 
						$outsole_source 	= trim($allDataInSheet[$i]["B"]); 
						$Data_match = "Select order_no from tbl_importsole_info where order_no='$order_no'";
						$result =odbc_exec($conn_db, $Data_match);
						if(odbc_num_rows($result)>0){
						$q="INSERT INTO tbl_importsole_info_history SELECT * FROM tbl_importsole_info where order_no='$order_no' ";
		                odbc_exec($conn_db, $q);
						$deleteSql = "Delete from tbl_importsole_info where order_no='$order_no'";
						odbc_exec($conn_db, $deleteSql);
						}
						$sql="INSERT INTO tbl_importsole_info(
						order_no
					      ,outsole_source
					      ,user_id
					      ,entry_date
						) VALUES('$order_no',
						'$outsole_source',
						'$user_id',
						getdate()
						)";

						if($order_no!="")
						odbc_exec($conn_db, $sql);
					}
				}
			}
			
			if(!odbc_error()){
				odbc_commit($conn_db);
				echo '<script>alert("Upload and Save Successfully.")</script>';
			}else{
				odbc_rollback($conn_db);
				echo '<script>alert("Operation Fail.")</script>';
			}
		
	
}

