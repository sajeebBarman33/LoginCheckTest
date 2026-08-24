<?php
function construction_category_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="construction_category_upload_submit">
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
				<h4>CONSTRUCTION CATEGORY UPLOAD</h4>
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

/**
 * Created By Sajeeb Barman
 * Date : 05-04-2022
 * import_sole_source_upload_submit
 */
function construction_category_upload_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	//$season = $_['season'];
	//$season_year = $_POST['season_year'];
	
	if(SeekRecord("tbl_construction_category","season='SS' AND season_year='14'")==true){

	
		$q="INSERT INTO tbl_construction_category_history SELECT * FROM tbl_construction_category ";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_construction_category WHERE season='$season' AND season_year=$season_year");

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
				$new =  'mat_cost_price'.uniqid($user_id). '.' .$extension;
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
						

                       $sales_part 	= trim($allDataInSheet[$i]["A"]); 
						$construction_category 	= trim($allDataInSheet[$i]["B"]); 
						
						$Data_match = "Select sales_part from tbl_construction_category where sales_part='$sales_part'";
						$result =odbc_exec($conn_db, $Data_match);
						if(odbc_num_rows($result)>0){
						$q="INSERT INTO tbl_construction_category_history SELECT * FROM tbl_construction_category where sales_part='$sales_part' ";
		                odbc_exec($conn_db, $q);
						$deleteSql = "Delete from tbl_construction_category where sales_part='$sales_part'";
						odbc_exec($conn_db, $deleteSql);
						}
						$sql="INSERT INTO tbl_construction_category(
						   sales_part
					      ,construction_category
					      ,user_id
					      ,entry_date
						) VALUES('$sales_part',
						'$construction_category',						
						'$user_id',
						getdate()
						)";

						if($sales_part!="")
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

