<?php
/**
 * Created By Sajeeb Barman
 * Date : 03-06-2026
 * Delivery Plan for Decathlone  upload
 */
function deliveryPlan_upload(){
    include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_ib.php" method="POST"  enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="deliveryPlan_upload_submit">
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
				<h4>DELIVERY PLAN UPLOAD</h4>
				<div id="pi_mdl_code_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD DELIVERY PLAN FILE</h4></div>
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
function deliveryPlan_upload_submit(){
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
                        $modelcode = trim($allDataInSheet[$i]["A"]);
                        $model_description = trim($allDataInSheet[$i]["B"]);
                        $po = trim($allDataInSheet[$i]["C"]);
                        $customer_order_no= trim($allDataInSheet[$i]["D"]);
                        $order_id = trim($allDataInSheet[$i]["E"]);
                        $shipment_mode = trim($allDataInSheet[$i]["F"]);
                        $fob = trim($allDataInSheet[$i]["G"]);
                        $site = trim($allDataInSheet[$i]["H"]);
                        $ocd = trim($allDataInSheet[$i]["I"]);
                        $ord = trim($allDataInSheet[$i]["J"]);
                        $delivery_place = trim($allDataInSheet[$i]["K"]);
                        $order_type = trim($allDataInSheet[$i]["L"]);
                        $size26 = trim($allDataInSheet[$i]["M"]);
                        $size27 = trim($allDataInSheet[$i]["N"]);
                        $size28 = trim($allDataInSheet[$i]["O"]);
                        $size29 = trim($allDataInSheet[$i]["P"]);
                        $size30 = trim($allDataInSheet[$i]["Q"]);
                        $size31 = trim($allDataInSheet[$i]["R"]);
                        $size32 = trim($allDataInSheet[$i]["S"]);
                        $size33 = trim($allDataInSheet[$i]["T"]);
                        $size34 = trim($allDataInSheet[$i]["U"]);
                        $size35 = trim($allDataInSheet[$i]["V"]);
                        $size36 = trim($allDataInSheet[$i]["W"]);
                        $size37 = trim($allDataInSheet[$i]["X"]);
                        $size38 = trim($allDataInSheet[$i]["Y"]);
                        $size39 = trim($allDataInSheet[$i]["Z"]);
                        $size40 = trim($allDataInSheet[$i]["AA"]);
                        $size41 = trim($allDataInSheet[$i]["AB"]);
                        $size42 = trim($allDataInSheet[$i]["AC"]);
                        $size43 = trim($allDataInSheet[$i]["AD"]);
                        $size44 = trim($allDataInSheet[$i]["AE"]);
                        $size45 = trim($allDataInSheet[$i]["AF"]);
                        $size46 = trim($allDataInSheet[$i]["AG"]);
                        $size47 = trim($allDataInSheet[$i]["AH"]);
                        $size48 = trim($allDataInSheet[$i]["AI"]);
                        $totalqty = trim($allDataInSheet[$i]["AJ"]);
                        $chd = trim($allDataInSheet[$i]["AK"]);
                        $ehd = trim($allDataInSheet[$i]["AL"]);
                        $cdd = trim($allDataInSheet[$i]["AM"]);
                        $ex_factory = trim($allDataInSheet[$i]["AN"]);
                        $ex_factory_day = trim($allDataInSheet[$i]["AO"]);
                        $remarks = trim($allDataInSheet[$i]["AP"]);

                         
						// $Data_match = "Select order_id from tbl_delivery_plan where order_id='$order_id'";
						// $result =odbc_exec($conn_db, $Data_match);
						// if(odbc_num_rows($result)>0){
						// $q="INSERT INTO tbl_delivery_plan_history SELECT * FROM tbl_delivery_plan where order_id='$order_id' ";
		                // odbc_exec($conn_db, $q);
						// $deleteSql = "Delete from tbl_delivery_plan where order_id='$order_id'";
						// odbc_exec($conn_db, $deleteSql);
						//}
						$sql="INSERT INTO tbl_delivery_plan(
						  ModelCode,
                            Model_Description,
                            PO,
                            Customer_Order_No,
                            Order_ID,
                            Shipment_Mode,
                            FOB,
                            Site,
                            OCD,
                            ORD,
                            Delivery_Place,
                            Order_Type,
                            Size26,
                            Size27,
                            Size28,
                            Size29,
                            Size30,
                            Size31,
                            Size32,
                            Size33,
                            Size34,
                            Size35,
                            Size36,
                            Size37,
                            Size38,
                            Size39,
                            Size40,
                            Size41,
                            Size42,
                            Size43,
                            Size44,
                            Size45,
                            Size46,
                            Size47,
                            Size48,
                            TotalQty,
                            CHD,
                            EHD,
                            CDD,
                            Ex_Factory,
                            Ex_Factory_Day,
                            Remarks

					     
						) VALUES(
                        '$modelcode',
                        '$model_description',
                        '$po',
                        '$customer_order_no',
                        '$order_id',
                        '$shipment_mode',
                        $fob,
                        '$site',
                        '$ocd',
                        '$ord',
                        '$delivery_place',
                        '$order_type',
                        '$size26',
                        '$size27',
                        '$size28',
                        '$size29',
                        '$size30',
                        '$size31',
                        '$size32',
                        '$size33',
                        '$size34',
                        '$size35',
                        '$size36',
                        '$size37',
                        '$size38',
                        '$size39',
                        '$size40',
                        '$size41',
                        '$size42',
                        '$size43',
                        '$size44',
                        '$size45',
                        '$size46',
                        '$size47',
                        '$size48',
                        '$totalqty',
                        '$chd',
                        '$ehd',
                        '$cdd',
                        '$ex_factory',
                        '$ex_factory_day',
                        '$remarks'
						
						)";
                   echo $sql;
						if($order_id!="")
                            echo $sql ."</br>";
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
 * Date : 03-06-2026
 * Delivery Plan for Decathlone  upload
 */
function modelDetails_upload(){
    include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_ib.php" method="POST"  enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="modelDetail_upload_submit">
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
				<h4>MODEL DETAILS UPLOAD</h4>
				<div id="model_details_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD MODEL INFO FILE</h4></div>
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
function modelDetail_upload_submit(){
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
                        $modelId =trim($allDataInSheet[$i]["A"]);
                        $size =trim($allDataInSheet[$i]["B"]);
                        $sizeCode = trim($allDataInSheet[$i]["C"]);
                        $invoiceSize = trim($allDataInSheet[$i]["D"]);
                        $pcb = trim($allDataInSheet[$i]["E"]);
                        $grossWeight = trim($allDataInSheet[$i]["F"]);
                        $netWeight = trim($allDataInSheet[$i]["G"]);


                         
						$Data_match = "Select modelId from tbl_model_details where modelId='$modelId'";
						$result =odbc_exec($conn_db, $Data_match);
						// if(odbc_num_rows($result)>0){
						// $q="INSERT INTO tbl_delivery_plan_history SELECT * FROM tbl_delivery_plan where order_id='$order_id' ";
		                // odbc_exec($conn_db, $q);
						// $deleteSql = "Delete from tbl_delivery_plan where order_id='$order_id'";
						// odbc_exec($conn_db, $deleteSql);
						// }
						$sql="INSERT INTO tbl_model_details (
						  modelId,
                          size,
                          sizeCode,
                          invoiceSize,
                          pcb,
                          grossWeight,
                          netWeight

						) VALUES(
                        '$modelId',
                        '$size',
                        '$sizeCode',
                        '$invoiceSize',
                        '$pcb',
                        '$grossWeight',
                        '$netWeight'
						)";

						if($modelId!="")
                            echo $sql ."</br>";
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