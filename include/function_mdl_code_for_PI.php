<?php
function mdl_code_upload_for_PI(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];	
	?>
	<form action="home_ib.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="mdl_code_upload_for_PI_submit">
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
				<h4>PI MDL CODE UPLOAD</h4>
				<div id="pi_mdl_code_form">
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
											<td><img alt="Excell" src="images/mdlPI.JPG" title="Excell"></td>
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
 * Date : 29-04-2025
 * mdl code for PI create submit
 */
function mdl_code_upload_for_PI_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');

	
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
				$new =  'mdl_code_PI'.uniqid($user_id). '.' .$extension;
				$pathAndName = "upload_PI/" . $new;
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
						

                        $order_id 	= trim($allDataInSheet[$i]["A"]); 
						$upper_leather_1 	= trim($allDataInSheet[$i]["B"]); 
                        $lining 	= trim($allDataInSheet[$i]["C"]);
                        $socks 	= trim($allDataInSheet[$i]["D"]); 
                        $outsole 	= trim($allDataInSheet[$i]["E"]); 
						$entry_date = trim($allDataInSheet[$i]["G"]); 
						
						$Data_match = "Select order_id from tbl_mdl_code_for_pi where order_id='$order_id'";
						$result =odbc_exec($conn_db, $Data_match);
						if(odbc_num_rows($result)>0){
						$q="INSERT INTO tbl_mdl_code_for_pi_history SELECT * FROM tbl_mdl_code_for_pi where order_id='$order_id' ";
		                odbc_exec($conn_db, $q);
						$deleteSql = "Delete from tbl_mdl_code_for_pi where order_id='$order_id'";
						odbc_exec($conn_db, $deleteSql);
						}
						$sql="INSERT INTO tbl_mdl_code_for_pi(
						   order_id
					      ,upper_leather_1
                          ,lining
                          ,socks
                          ,outsole
					      ,user_id
					      ,entry_date
						) VALUES('$order_id',
						'$upper_leather_1',	
                        '$lining',
                        '$socks',
                        '$outsole',					
						'$user_id',
						'$entry_date'
						)";

						if($order_id!="")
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

/**
 * Created By Sajeeb Barman
 * Date : 29-04-2025
 * PI Weight info upload
 */
function pi_weight_upload(){
    include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_ib.php" method="POST"  enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="pi_weight_upload_submit">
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
				<h4>PI WIGHT UPLOAD</h4>
				<div id="pi_mdl_code_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD PI WEIGHT FILE</h4></div>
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
											<td><img alt="Excell" src="images/construction_category.PNG" title="Excell"></td>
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
function pi_weight_upload_submit(){
    include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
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
				$new =  'mdl_code_PI'.uniqid($user_id). '.' .$extension;
				$pathAndName = "upload_PI/" . $new;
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
                        $apex_sales_part 	= trim($allDataInSheet[$i]["A"]); 
						$net_weight 	= trim($allDataInSheet[$i]["B"]); 
                        $gross_weight 	= trim($allDataInSheet[$i]["C"]);
                        $cbm 	= trim($allDataInSheet[$i]["D"]); 
                         
						$Data_match = "Select apex_sales_part from tbl_PI_weight_info where apex_sales_part='$apex_sales_part'";
						$result =odbc_exec($conn_db, $Data_match);
						if(odbc_num_rows($result)>0){
						$q="INSERT INTO tbl_PI_weight_info_history SELECT * FROM tbl_PI_weight_info where apex_sales_part='$apex_sales_part' ";
		                odbc_exec($conn_db, $q);
						$deleteSql = "Delete from tbl_PI_weight_info where apex_sales_part='$apex_sales_part'";
						odbc_exec($conn_db, $deleteSql);
						}
						$sql="INSERT INTO tbl_PI_weight_info(
						   apex_sales_part
					      ,net_weight
                          ,gross_weight
                          ,cbm
					      ,user_id
					     
						) VALUES('$apex_sales_part',
						'$net_weight',	
                        '$gross_weight',
                        '$cbm',,					
						'$user_id'
						)";

						if($apex_sales_part!="")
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