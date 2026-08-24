<?php

//echo $url = base64_decode('aHR0cDovL3d3dy5jb2RldHJvb3BlcnMtdGVhbS5jb20vYXBpL3ZnbXNtcw=='); 

// echo $v  = base64_decode('dmVyaWZ5');

if(isset($_GET["token"]) && $_GET["token"]=="get_family_wise_common_material"){

	if (file_exists("admin/connection.php")){
		include "admin/connection.php";
	}else{
		include "../admin/connection.php";
	}


	$prod_family_code=$_GET["prod_family_code"];

	$q=" SELECT  f.prod_family_code, c.material, c.materialdesc, c.uom, c.QUANTITY, f.QUANTITY fQty from tbl_cost_common_elem_material c LEFT OUTER JOIN tbl_cost_common_family_elem_material f 
	ON isnull(c.material,'')=isnull(f.material,'') AND c.materialdesc=f.materialdesc and f.prod_family_code='$prod_family_code'";

		$r=odbc_exec($conn_db, $q);

		echo '<table class="table table-bordered table-condensed">';
		while (odbc_fetch_row($r)) {
			$color='';
			$qty= round(odbc_result($r,"QUANTITY"),2);
			if (odbc_result($r,"fQty")!=""  && odbc_result($r,"fQty")!=$qty){
				$color='class="alert alert-success"';
				$qty= round(odbc_result($r,"fQty"),2);
			}

			


			echo '<tr '.$color.'>
				<td><input type="hidden" name="material[]" value="'.odbc_result($r,"material").'">'.odbc_result($r,"material").'</td>
				<td><input type="hidden" name="materialdesc[]" value="'.odbc_result($r,"materialdesc").'">'.odbc_result($r,"materialdesc").'</td>
				<td><input type="hidden" name="uom[]" value="'.odbc_result($r,"uom").'">'.odbc_result($r,"uom").'</td>
				<td><input type="number" class="form-control input-mini" step="0.001" name="QUANTITY[]" value="'.$qty.'"></td>
			</tr>';
		}

		echo '</table>';

	exit;
}


function costing_family_common_material(){

	include "admin/connection.php";
	$user_id = $_SESSION['SESS_MEMBER_ID'];
	
	$pro_qry = "SELECT [id]
      ,[prod_family_code]
      ,[prod_family_desc]
  FROM [tbl_cost_prod_family_basic]";
  $r = odbc_exec($conn_db,$pro_qry);

	?>
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4>Family wise Common Material Setup</h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="col-md-offset-3 col-md-6">
					<form method="post" action="home_costing.php">
						<input type="hidden" name="sql" value="costing_family_common_material_submit">
						<div class="panel panel-default">
						<div class="panel-heading">
							<select name="prod_family_code" id="prod_family_code">
							<option></option>
							<?php
								while (odbc_fetch_row($r)) {
									echo '<option value="'.odbc_result($r,"prod_family_code").'">['.odbc_result($r,"prod_family_code").'] '.odbc_result($r,"prod_family_desc").'</option>';
								}
							?>
						</select>
						<button type="submit" class="btn pull-right">Submit</button>

						</div>
						<div class="panel-body">
							<div id="table_result">

						</div>
						</div>
						<div class="panel-footer">
						</div>
					</div>
				
						
					</form>
				</div>
			</div>
			</div>
		</div>	
	</div>

	<script type="text/javascript">
		$("document").ready(function(){

			$("body").on("change","#prod_family_code",function(){
				var prod_family_code=$(this).val();
				$.ajax({
					url:"costing/basic_setup.php",
					data:{token:"get_family_wise_common_material",prod_family_code:prod_family_code},
					beforeSend:function(){
						$("#table_result").html('<i class="fa fa-spinner fa-spin"></i> Loading, Please wait... ');
					},
					success:function(result){
						$("#table_result").html(result);
					}
				})
			})

			
		})
	</script>

	<?php
}


function costing_family_common_material_submit(){

	include "admin/connection.php";

	odbc_autocommit($conn_db,false);
	
	$prod_family_code=$_POST["prod_family_code"];

	
	if(isset($_POST["material"])){
		$material=$_POST["material"];

		odbc_exec($conn_db, "DELETE FROM tbl_cost_common_family_elem_material WHERE prod_family_code='$prod_family_code'");
		$values="";
		foreach ($material as $key => $value) {
			$part=$value;
			$materialdesc=$_POST["materialdesc"][$key];
			$uom=$_POST["uom"][$key];
			$QUANTITY=$_POST["QUANTITY"][$key];
			
			$values.="('$prod_family_code', '$part','$materialdesc','$uom',$QUANTITY,GETDATE()),";

		}

		$val=rtrim($values,",");

		$query="INSERT INTO tbl_cost_common_family_elem_material(prod_family_code, material, materialdesc,uom,quantity,createdate)  VALUES $val";

		odbc_exec($conn_db, $query);

		if(!odbc_error()){
			odbc_commit($conn_db);
			message("Common material for ". $prod_family_code ." has been updated.");
		}else{
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);


	}


}



/**
 * Created By Abid
 * Date : 3 Dec, 2019
 * Season wise Product family Common material upload Upload.
 */
function product_family_common_material_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_costing.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="product_family_common_material_upload_submit">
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
				<h4>PRODUCT FAMILY WISE COMMON MATERIAL UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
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
								<div class="widget-title"><h4>UPLOAD EXCELL MATERIAL PRICE LIST FORMAT</h4></div>
								<div class="padded" style="margin:10px;">
									<a href="format/cost_common_material_upload_format.xlsx" class="btn btn-primary">Download Format</a>
									<table width="100%" >
										<tr>
											<td><!-- <img alt="Excell" src="images/ProductFamilyCommonMaterialUpload.PNG" title="Excell"> --></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE INSERT MATERIAL PRICE IN USD.<br />PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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
 * Created By Abid Hasan
 * Date : 21-05-2018
 * product_family_common_material_upload_submit
 */

/**
 * Created By Abid Hasan
 * Date : 21-05-2018
 * product_family_common_material_upload_submit
 */
function product_family_common_material_upload_submit(){

	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season = $_POST['season'];
	$season_year = $_POST['season_year'];
	
	if(SeekRecord("tbl_cost_prod_family_comm_material","season='$season' AND season_year=$season_year")==true){

		$q="INSERT INTO tbl_cost_prod_family_comm_material_history SELECT * FROM tbl_cost_prod_family_comm_material WHERE season='$season' AND season_year=$season_year";
		//odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_cost_prod_family_comm_material WHERE season='$season' AND season_year=$season_year");

			?>
				<script language="javascript">	alert("Replecing common material for <?php echo $season.$season_year;?> .");</script>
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
						$value1 = trim($allDataInSheet[$i]["A"]); //material_code
						$value2 = trim($allDataInSheet[$i]["B"]); //material_desc
						$value3 = trim($allDataInSheet[$i]["C"]); //spec_group
						$value4 = trim($allDataInSheet[$i]["D"]); //material_uom
						$value5 = trim($allDataInSheet[$i]["E"]); //mat_unit_price
						$value6 = trim($allDataInSheet[$i]["F"]); //mat_unit_bdt_price
						$value7 = trim($allDataInSheet[$i]["G"]); //material_component


						$PROD_FAMILY_CODE 	= trim($allDataInSheet[$i]["A"]); 
						$ELEMENT_SECTION 	= trim($allDataInSheet[$i]["B"]); 
						$MATERIAL 			= trim($allDataInSheet[$i]["C"]); 
						$MATERIALDESC 		= trim($allDataInSheet[$i]["D"]); 
						$QUANTITY 			= trim($allDataInSheet[$i]["E"]); 
						if($QUANTITY=="")
							$QUANTITY=0;
						$UOM 				= trim($allDataInSheet[$i]["F"]); 
						$UNIT_PRICE 		= trim($allDataInSheet[$i]["G"]); 
						if($UNIT_PRICE=="")
							$UNIT_PRICE=0;
						$COST_IN_USD 		= trim($allDataInSheet[$i]["H"]); 
						if($COST_IN_USD=="")
							$COST_IN_USD=0;
						/*$COST_IN_TK 		= trim($allDataInSheet[$i]["I"]); 
						if($COST_IN_TK=="")
							$COST_IN_TK=0;*/

						$MATERIAL_COMPONENT = trim($allDataInSheet[$i]["I"]); 



				 $sql="INSERT INTO tbl_cost_prod_family_comm_material(
						PROD_FAMILY_CODE,
						ELEMENT_SECTION,
						MATERIAL,
						MATERIALDESC,
						QUANTITY,
						UOM,
						UNIT_PRICE,
						COST_IN_USD,
						MATERIAL_COMPONENT,
						SEASON,
						SEASON_YEAR,
						USER_ID,
						ENTRY_DATE
						) VALUES('$PROD_FAMILY_CODE',
						'$ELEMENT_SECTION',
						'$MATERIAL',
						'$MATERIALDESC',
						 $QUANTITY,
						'$UOM',
						$UNIT_PRICE,
						$COST_IN_USD,
						'$MATERIAL_COMPONENT',
						'$season',
						$season_year,
						'$user_id',
						getdate()
						)";

						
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

//----------------------------------



/**
 * Created By Abid
 * Date : 3 Dec, 2019
 * Season wise Product family Common material upload Upload.
 */
function supplier_wise_material_price_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_costing.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="supplier_wise_material_price_upload_submit">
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
				<h4>SUPPLIER WISE MATERIAL PRICE UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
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
									<a href="format/cost_g3_supplier_material_price_upload_format.xlsx" class="btn btn-primary">Download Format</a>
									<table width="100%" >
										<tr>
											<td><img alt="Excell" src="images/supplier_material_price.PNG" title="Excell"></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE INSERT MATERIAL PRICE IN USD.<br />PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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
 * Created By Abid Hasan
 * Date : 21-05-2018
 * product_family_common_material_upload_submit
 */
function supplier_wise_material_price_upload_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season = $_POST['season'];
	$season_year = $_POST['season_year'];

	odbc_autocommit($conn_db,false);
	
	if(SeekRecord("tbl_cost_supplier_material_price","season='$season' AND season_year=$season_year")==true){

		$q="INSERT INTO tbl_cost_supplier_material_price_history SELECT * FROM tbl_cost_supplier_material_price WHERE season='$season' AND season_year=$season_year";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_cost_supplier_material_price WHERE season='$season' AND season_year=$season_year");

			?>
				<script language="javascript"> //	alert("Replecing common material for This Season Year.");</script>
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
						

						$supplier_code 	= trim($allDataInSheet[$i]["A"]); 
						$supplier_name 	= trim($allDataInSheet[$i]["B"]); 
						$country 			= trim($allDataInSheet[$i]["C"]); 
						$part_no 		= trim($allDataInSheet[$i]["D"]); 
						$part_description 			= trim($allDataInSheet[$i]["E"]); 
						$UOM 				= trim($allDataInSheet[$i]["F"]); 
						$UNIT_PRICE 		= trim($allDataInSheet[$i]["G"]); 
						if($UNIT_PRICE=="")
							$UNIT_PRICE=0;

						$payment_type 		= trim($allDataInSheet[$i]["H"]);
						$mos 		= trim($allDataInSheet[$i]["I"]);
						$ref_season= trim($allDataInSheet[$i]["J"]);
					 $sql="INSERT INTO tbl_cost_supplier_material_price(
						supplier_code
					      ,supplier_name
					      ,country
					      ,part_no
					      ,part_description
					      ,UoM
					      ,unit_price
					      ,payment_type
					      ,mos
					      ,ref_season
					      ,season
					      ,season_year
					      ,user_id
					      ,entry_date
						) VALUES('$supplier_code',
						'$supplier_name',
						'$country',
						'$part_no',
						'$part_description',
						'$UOM',
						$UNIT_PRICE,
						'$payment_type',
						'$mos',
						'$ref_season',
						'$season',
						$season_year,
						'$user_id',
						getdate()
						)";

						if($supplier_name!="" && $part_no!=""&& $UNIT_PRICE!="")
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




//----------------------------------



/**
 * Created By Abid
 * Date : 3 Dec, 2019
 * Country wise freight Landed cost upload.
 */
function country_wise_freight_landed_cost(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_costing.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="country_wise_freight_landed_cost_submit">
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
				<h4>COUNTRY WISE FREIGTH & LANDED COST UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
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
											<td><img alt="Excell" src="images/country_wise_freight_landed_cost.PNG" title="Excell"></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE INSERT MATERIAL PRICE IN USD.<br />PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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
 * Created By Abid Hasan
 * Date : 
 * country_wise_freight_landed_cost
 */
function country_wise_freight_landed_cost_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season = $_POST['season'];
	$season_year = $_POST['season_year'];
	
	if(SeekRecord("tbl_cost_shipment_mode_fright_landed","season='$season' AND season_year=$season_year")==true){

		$q="INSERT INTO tbl_cost_shipment_mode_fright_landed_history SELECT * FROM tbl_cost_shipment_mode_fright_landed WHERE season='$season' AND season_year=$season_year";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_cost_shipment_mode_fright_landed WHERE season='$season' AND season_year=$season_year");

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
						

						$country 	= trim($allDataInSheet[$i]["A"]); 
						$mode 	= trim($allDataInSheet[$i]["B"]); 
						$material_like 		= trim($allDataInSheet[$i]["C"]); 
						$material_type 			= trim($allDataInSheet[$i]["D"]); 
						$uom 				= trim($allDataInSheet[$i]["E"]); 
						$freight_cost 		= trim($allDataInSheet[$i]["G"]); 
						if($freight_cost=="")
							$freight_cost=0;
						$landed_cost 		= trim($allDataInSheet[$i]["G"]); 
						if($landed_cost=="")
							$landed_cost=0;
						
					 $sql="INSERT INTO tbl_cost_shipment_mode_fright_landed(
						country
						,mode
						,material_like
						,material_type
						,uom
						,freight_cost
						,landed_cost
						,season
						,season_year
						,user_id
						,entry_date
						) VALUES('$country',
						'$mode',
						'$material_like',
						'$material_type',
						'$uom',
						$freight_cost,
						$landed_cost,
						'$season',
						$season_year,
						'$user_id',
						getdate()
						)";

						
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
Group 1 & 2 File Upload
Abid
4 Dec 2019
**/

function season_wise_group1_2_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_costing.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="season_wise_group1_2_upload_submit">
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
				<h4>SEASON WISE GROUP 1 & 2 UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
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
									<a href="format/cost_g1_2_structure_upload_format.xlsx" class="btn btn-primary">Download Format</a>
									<table width="100%" >
										<tr>
											<td><img alt="Excell" src="images/group_1_2_upload.PNG" title="Excell"></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE INSERT MATERIAL PRICE IN USD.<br />PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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
 * Created By Abid Hasan
 * Date : 
 * country_wise_freight_landed_cost
 */
function season_wise_group1_2_upload_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season = $_POST['season'];
	$season_year = $_POST['season_year'];

	odbc_autocommit($conn_db,false);
	
	if(SeekRecord("tbl_cost_group_1_2_material","season='$season' AND season_year=$season_year")==true){

		$q="INSERT INTO tbl_cost_group_1_2_material_history SELECT * FROM tbl_cost_group_1_2_material WHERE season='$season' AND season_year=$season_year";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_cost_group_1_2_material WHERE season='$season' AND season_year=$season_year");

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
					$q="";
					for($i=2; $i<=$arrayCount; $i++){
						

						$id 	= trim($allDataInSheet[$i]["A"]);
						if($id=="")
						$id=0; 

						$collection 	= trim($allDataInSheet[$i]["B"]); 
						$customer 	= trim($allDataInSheet[$i]["C"]); 
						$last 	= trim($allDataInSheet[$i]["D"]); 
						$apex_sales_part 	= trim($allDataInSheet[$i]["E"]); 
						$cost_group 	= trim($allDataInSheet[$i]["F"]); 
						$material = trim($allDataInSheet[$i]["G"]); 
						$materialdesc = trim($allDataInSheet[$i]["H"]); 
						$UOM 	= trim($allDataInSheet[$i]["I"]); 
						$CON 			= trim($allDataInSheet[$i]["J"]); 
						if($CON=="")
							$CON=0;

						$unit_price = trim($allDataInSheet[$i]["K"]); 
						if($unit_price=="")
							$unit_price=0;

						$cost 		= trim($allDataInSheet[$i]["L"]); 
						if($cost=="")
							$cost=0;

						$element 		= trim($allDataInSheet[$i]["M"]); 

						$group_no= trim($allDataInSheet[$i]["N"]); 
						
						$q.=" SELECT $id id
							,'$collection' collection
							,'$customer' customer
							,'$last' last
							,'$apex_sales_part' apex_sales_part
							,'$cost_group' cost_group
							,'$material' material
							,'$materialdesc' materialdesc
							,'$UOM' uom
							,$CON con
							,'$unit_price' unit_price
							,$cost cost
							,'$element' element
							,'$group_no' group_no
							,'$season' season
							,$season_year season_year
							,'$user_id' user_id
							,getdate() entry_date 
							UNION ALL";
						
					 
					}

					 $q= rtrim($q,"UNION ALL");

			$sql="INSERT INTO tbl_cost_group_1_2_material(
							id
							,collection
							,customer
							,last
							,apex_sales_part
							,cost_group
							,material
							,materialdesc
							,UOM
							,CON
							,unit_price
							,cost
							,element
							,group_no
							,season
							,season_year
							,user_id
							,entry_date
							)
							$q";
							odbc_exec($conn_db, $sql);

					/*$sql="INSERT INTO tbl_cost_group_1_2_material(
							id
							,collection
							,last
							,apex_sales_part
							,cost_group
							,material
							,UOM
							,CON
							,unit_price
							,cost
							,element
							,season
							,season_year
							,user_id
							,entry_date
							) VALUES(
							$id
							,'$collection'
							,'$last'
							,'$apex_sales_part'
							,'$cost_group'
							,'$material'
							,'$UOM'
							,$CON
							,'$unit_price'
							,$cost
							,'$element'
							,'$season',
							$season_year,
							'$user_id',
							getdate()
						)";

						if( $apex_sales_part!=""&& $material!="")
						*/
				
			}
			
			if(!odbc_error()){
				odbc_commit($conn_db);
				echo '<script>alert("Upload and Save Successfully.")</script>';
			}else{
				odbc_rollback($conn_db);
				echo '<script>alert("Operation Fail.")</script>';
			}

			odbc_close($conn_db);
		
	}
}



//Group 1 2 MDL part Material price upload


/**
 * Created By Abid
 * Date : 3 Dec, 2019
 * Season wise Product family Common material upload Upload.
 */
function group_1_2_material_price_upload(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
	<form action="home_costing.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="group_1_2_material_price_upload_submit">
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
				<h4>GROUP 1 2 MATERIAL PRICE UPLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
					<div class="col-md-4">
					<div class="widget">
					<div class="widget-title"><h4>UPLOAD FILE</h4></div>
					<div clas="padded" style="margin:10px;">
					<table width="100%" >
					<tr>
						<th>SEASON : </th>
						<td>
							<select name="season" id="season_code" class="input-big">
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>SEASON YEAR : </th>
						<td>
							<select name="season_year" id="season_year" class="input-big">
								<?php
								$cy = date("y");
								$i = date("y") - 2;
								$j = date("y") + 3;
								for ($i; $i < ($j); $i++) {
								echo '<option value="'.$i.'"';
								if ($cy == $i) echo "Selected";
								echo '>'.$i.'</option>';
								}
								?>
							</select>
						</td>
					</tr>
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
									<a href="format/cost_g1_2_material_price_upload_format.xlsx" class="btn btn-primary">Download Format </a>
									<table width="100%" >
										<tr>
											<td><img alt="Excell" src="images/supplier_material_price.PNG" title="Excell"></td>
										</tr>
										<tr>
											<td><br /><STRONG style="color:red;">PLEASE INSERT MATERIAL PRICE IN USD.<br />PLEASE AVOID SPECIAL CHARACTERS [!#%&,.;@`~*^?'].</STRONG></td>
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
 * Created By Abid Hasan
 * Date : 21-05-2018
 * group_1_2_material_price_upload_submit
 */
function group_1_2_material_price_upload_submit(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date = date('Y-m-d H:i:s');
	$season = $_POST['season'];
	$season_year = $_POST['season_year'];

	odbc_autocommit($conn_db,false);
	
	if(SeekRecord("tbl_cost_group_1_2_material_price_list","season='$season' AND season_year=$season_year")==true){

		$q="INSERT INTO tbl_cost_group_1_2_material_price_list_history SELECT * FROM tbl_cost_group_1_2_material_price_list WHERE season='$season' AND season_year=$season_year";
		odbc_exec($conn_db, $q);

		odbc_exec($conn_db, "DELETE FROM tbl_cost_group_1_2_material_price_list WHERE season='$season' AND season_year=$season_year");

			?>
				<script language="javascript"> //	alert("Replecing common material for This Season Year.");</script>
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
						

						$material 	= trim($allDataInSheet[$i]["A"]); 
						$part_no 	= trim($allDataInSheet[$i]["B"]); 
						$part_desc 	= trim($allDataInSheet[$i]["C"]); 
						$uom 		= trim($allDataInSheet[$i]["D"]); 
						$PRICE 		= trim($allDataInSheet[$i]["E"]); 
						if($PRICE=="")
							$PRICE=0;

						
					 $sql="INSERT INTO tbl_cost_group_1_2_material_price_list(
						material,part_no,part_desc,uom,price,season,season_year
						,user_id,entry_date)
						 VALUES('$material','$part_no','$part_desc','$uom',$PRICE,'$season',$season_year
						,'$user_id',getdate())";

						if($material!=""&& $PRICE!="")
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
 * Created By Abid
 * Date : 3 Dec, 2019
 * common_material_supplier_price_landed_cost_download .
 */
function common_material_supplier_price_landed_cost_download(){
	include "admin/connection.php";
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	
	
	?>
<form action="home_costing.php" method="POST" id="cost-form" enctype="multipart/form-data">
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<input type="hidden" name="sql" id="sql" value="common_material_supplier_price_landed_cost_download_submit">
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
				<h4>COMMON MATERIAL / SUPPLIER WISE PRICE / COUNTRY WISE LANDED COSE DOWNLOAD</h4>
				<div id="shipment_plan_entry_form">
					<div class="row-fluid">
						<div class="col-md-6">
							<div class="widget">
								<div class="widget-title"><h4>DOWNLOAD FILE</h4></div>
								<div clas="padded" style="margin:10px;">

									<table>
										<tr>
											<td>
												<label>SEASON </label>
												<select name="season" id="season_code" class="input-big">
													<option value="SS">SS</option>
													<option value="AW">AW</option>
												</select>
												<label> SEASON YEAR </label>
												<select name="season_year" id="season_year" class="input-big">
													<?php
													$cy = date("y");
													$i = date("y") - 2;
													$j = date("y") + 1;
													for ($i; $i < ($j); $i++) {
													echo '<option value="'.$i.'"';
													if ($cy == $i) echo "Selected";
													echo '>'.$i.'</option>';
													}
													?>
												</select>
											</td>
											<td style="padding: 10px;">
												<input type="radio" name="file_request" value="common_material" checked="checked"> Common Material <br/>
												<input type="radio" name="file_request" value="supplier_price" > Supplier wise Material Price <br/>
												<input type="radio" name="file_request" value="freight_landed_cost" > Country wise Freight & Landed Cost

												<br/>
												<input type="radio" name="file_request" value="order_material_price_missing" > Missing Material Price

												<!-- <br/>
												<input type="radio" name="file_request" value="changed_material_list" > Changed Material -->
												
											</td>
										</tr>
									</table>
								</div>
								<div class="panel-footer">
									<button type="submit">Generate</button>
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


function common_material_supplier_price_landed_cost_download_submit(){
	include "admin/connection.php";

	$file_request=$_POST["file_request"];

	$season = $_POST['season'];
	$season_year = $_POST['season_year'];
	

	$sql="";

	$table="";
	switch ($file_request) {
		case 'common_material':
			$table="tbl_cost_prod_family_comm_material";
			$sql="SELECT * FROM ".$table." WHERE season='$season' AND season_year=$season_year";
			break;
		case "supplier_price":
			$table="tbl_cost_supplier_material_price";
			$sql="SELECT * FROM ".$table." WHERE season='$season' AND season_year=$season_year";
		break;

		case "freight_landed_cost":
			$table="tbl_cost_shipment_mode_fright_landed";
			$sql="SELECT * FROM ".$table." WHERE season='$season' AND season_year=$season_year";
		break;

		case "order_material_price_missing":
			$sql="SELECT distinct b.MATERIAL, b.materialdesc, b.uom
				from view_im_order_with_sample o left outer join tbl_bom b on o.Bom_no=b.BOM_NO
				left outer join tbl_cost_supplier_material_price p on p.part_no=b.MATERIAL and p.season='$season' and p.season_year=$season_year
				where isnull(b.MATERIAL,'')<>'' and p.part_no is null
				and o.ord_season='$season' and o.ord_season_year=$season_year";
		break;

		case "changed_material_list":

			$sql="SELECT c.cost_spec_no, c.apex_sales_part, c.last, c.user_id cost_user, s.entry_date cost_date, c.material_change , s.element, s.material cost_spec_material,
				b.MATERIAL bom_material, b.CREATEDATE, b.user_id bom_user  
				from 
				tbl_cost_spec c 
				inner join tbl_bom b on b.BOM_NO=c.ref_bom_no
				 full outer join tbl_cost_spec_dtls s on s.cost_spec_no=c.cost_spec_no 
				 and b.ELEMENT=s.element 
				 and b.MATERIAL<>s.material

				where isnull(c.ref_bom_no,0)<>0
				and s.element is not null
				and c.season='$season' and c.season_year=$season_year
				order by c.cost_spec_no";

		break;
	}


	
	//$rs=odbc_exec($conn_db, $sql);

		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']=$file_request;
		$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

		?>
		<script>
		window.open("write_excel.php");
		</script>
		<!-- <a href="write_excel.php"><h2 class="pull-right" >If download not started click here</h2></a> -->
		<?php


}



function cost_basic_data(){
	include("admin/connection.php");
	require_once("include/function_common.php");

			$season="";
			$season_year=0;
			$reject_percent=0;
			$royality_percent=0;
			$ncd_percent=0;
			$lc_int_percent=0;
			$development_cost=0;
			$forwarding_cost=0;
			$conversion_factor=0;
			$overhead_cost=0;
			$margin_percent=0;
			$ild_cost_percent=0;
			$price_group='';

			$operation="Save";

			$sl=0;
			
	if(isset($_GET["sl"])){
		$sl=$_GET["sl"];
		$r=odbc_exec($conn_db, "SELECT * FROM tbl_cost_season_basic WHERE sl=$sl");

			$season=odbc_result($r,"season");
			$season_year=odbc_result($r,"season_year");
			$reject_percent=odbc_result($r,"reject_percent");
			$royality_percent=odbc_result($r,"royality_percent");
			$ncd_percent=odbc_result($r,"ncd_percent");
			$lc_int_percent=odbc_result($r,"lc_int_percent");
			$development_cost=odbc_result($r,"development_cost");
			$forwarding_cost=odbc_result($r,"forwarding_cost");
			$conversion_factor=odbc_result($r,"conversion_factor");
			$overhead_cost=odbc_result($r,"overhead_cost");
			$margin_percent=odbc_result($r,"margin_percent");
			$ild_cost_percent=odbc_result($r,"ild_cost_percent");

			$price_group=odbc_result($r,"price_group");


			$operation="Update";


	}

	?>

	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4></h4></div>
			</div>
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="col-md-4">
						<form method="POST" action="home_costing.php">
							<input type="hidden" name="sql" value="cost_basic_data_submit">
							<input type="hidden" name="operation" value="<?php echo $operation;?>">
							<input type="hidden" name="sl" value="<?php echo $sl;?>">

							<div class="widget">
							<div class="widget-title">
								Season wise Cost Basic
								<a href="home_costing.php?m=cost_basic_data" class="btn btn-success pull-right">New</a>
							</div>
							<div class="padded">
						Season
						<select name="season" class="input-mini">
							<option <?php echo ($season=="AW"?"selected":""); ?> >AW</option>
							<option <?php echo ($season=="SS"?"selected":""); ?>>SS</option>
						</select>
						<select name="season_year"  class="input-mini">
							<?php
								for($i=date("y")+1;$i>14;$i--){
									echo'<option '.($season_year==$i?"selected":"").'>'.$i.'</option>';
								}
							?>
						</select>
						<table>
							<tr>
								<th>Rejection %</th>
								<td><input type="number" step=".001" name="reject_percent" value="<?php echo $reject_percent;?>"></td>
							</tr>
							<tr>
								<th>Royality %</th>
								<td><input  type="number" step=".001" name="royality_percent" value="<?php echo $royality_percent;?>"></td>
							</tr>
							<tr>
								<th>NCD %</th>
								<td><input  type="number" step=".001" name="ncd_percent" value="<?php echo $ncd_percent;?>"></td>
							</tr>
							<tr>
								<th>LC INT %</th>
								<td><input  type="number" step=".001" name="lc_int_percent" value="<?php echo $lc_int_percent;?>"></td>
							</tr>
							<tr>
								<th>Development Cost</th>
								<td><input  type="number" step=".001" name="development_cost" value="<?php echo round($development_cost,2);?>"></td>
							</tr>
							<tr>
								<th>OverHead Cost</th>
								<td><input  type="number" step=".001" name="overhead_cost" value="<?php echo round($overhead_cost,2);?>"></td>
							</tr>
							<tr>
								<th>Forwarding Cost</th>
								<td><input  type="number" step=".001" name="forwarding_cost" value="<?php echo round($forwarding_cost,2);?>"></td>
							</tr>
							<tr>
								<th>Conversion factor</th>
								<td><input  type="number" step=".001" name="conversion_factor" value="<?php echo round($conversion_factor,2);?>"></td>
							</tr>

							<tr>
								<th>Margin %</th>
								<td><input  type="number" step=".001" name="margin_percent" value="<?php echo $margin_percent;?>"></td>
							</tr>

							<tr>
								<th>ILD Cost %</th>
								<td><input  type="number" step=".001" name="ild_cost_percent" value="<?php echo $ild_cost_percent;?>"></td>
							</tr>

							<tr>
								<th>Group</th>
								<td><input type="text" name="price_group" value="<?php echo $price_group;?>"></td>
							</tr>
						</table>

							</div>
							<div class="panel-footer">
								<button class="btn" type="submit"><?php echo $operation; ?></button>
							</div>
						</div>
						</form>
						
					</div>

					<div class="col-md-8">
						<div class="widget">
							<div class="widget-title">
							</div>
							<div class="padded">
								<table class="table table-bordered table-condensed">
									<thead>
										<th>Season</th>
										<th>Group</th>
										<th>Rejection%</th>
										<th>Royality%</th>
										<th>NCD%</th>
										<th>LC Int%</th>
										<th>Dev Cost</th>
										<th>Forwarding Cost</th>
										<th>Conversion Factor</th>
										<th>Overhead</th>
										<th>Margin %</th>
										<th>ILD Cost %</th>
										<th>Action</th>
									</thead>
									<tbody>
										<?php
										$q="SELECT [sl]
											,[season]
											,[season_year]
											,[reject_percent]
											,[royality_percent]
											,[ncd_percent]
											,[lc_int_percent]
											,[development_cost]
											,[forwarding_cost]
											,[conversion_factor]
											,[overhead_cost]
											,[margin_percent]
											,[ild_cost_percent]
											,[user_id]
											,[entry_date]
											,[price_group]
											FROM [tbl_cost_season_basic]";
										$r=odbc_exec($conn_db, $q);
										$rr=odbc_exec($conn_db, $q);
										$c=odbc_num_rows($rr);
										if($c>0){
											while (odbc_fetch_row($r)) {
												echo '<tr>
													<td>'.odbc_result($r,"season").odbc_result($r,"season_year").'</td>
													<td>'.odbc_result($r,"price_group").'</td>
													<td>'.odbc_result($r,"reject_percent").'</td>
													<td>'.odbc_result($r,"royality_percent").'</td>
													<td>'.odbc_result($r,"ncd_percent").'</td>
													<td>'.odbc_result($r,"lc_int_percent").'</td>
													<td>'.round(odbc_result($r,"development_cost"),2).'</td>
													<td>'.round(odbc_result($r,"forwarding_cost"),2).'</td>
													<td>'.round(odbc_result($r,"conversion_factor"),2).'</td>
													<td>'.round(odbc_result($r,"overhead_cost"),2).'</td>
													<td>'.odbc_result($r,"margin_percent").'</td>
													<td>'.odbc_result($r,"ild_cost_percent").'</td>
													<td><a href="home_costing.php?m=cost_basic_data&sl='.odbc_result($r,"sl").'" class="btn btn-info">Edit</a></td>
												</tr>';
											}
										}

										?>
									</tbody>
									
								</table>
							</div>
						</div>
						<?php

						?>


					</div>
				</div>
			</div>
		</div>
	</div>

	<?php


}

function cost_basic_data_submit(){

	include("admin/connection.php");
	require_once("include/function_common.php");

	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$entry_date=date("Y-m-d");

	$season = $_POST["season"];
	$season_year = $_POST["season_year"];
	$reject_percent = $_POST["reject_percent"];
	if($reject_percent=="")
		$reject_percent=0;
	
	$royality_percent = $_POST["royality_percent"];
	if($royality_percent=="")
		$royality_percent=0;

	$ncd_percent = $_POST["ncd_percent"];
	if($ncd_percent=="")
		$ncd_percent=0;

	$lc_int_percent = $_POST["lc_int_percent"];
	if($lc_int_percent=="")
		$lc_int_percent=0;

	$development_cost = $_POST["development_cost"];
	if($development_cost=="")
		$development_cost=0;

	$forwarding_cost = $_POST["forwarding_cost"];
	if($forwarding_cost=="")
		$forwarding_cost=0;

	$conversion_factor = $_POST["conversion_factor"];
	if($conversion_factor=="")
		$conversion_factor=0;
	
	$overhead_cost = $_POST["overhead_cost"];
	if($overhead_cost=="")
		$overhead_cost=0;
	
	$margin_percent = $_POST["margin_percent"];
	if($margin_percent=="")
		$margin_percent=0;

	$ild_cost_percent = $_POST["ild_cost_percent"];
	if($ild_cost_percent=="")
		$ild_cost_percent=0;

	$price_group=$_POST["price_group"];

	$operation=$_POST["operation"];
	$sl=$_POST["sl"];

	if(SeekRecord("tbl_cost_season_basic"," season='$season' AND season_year=$season_year") && $operation=="Update" && $sl>0){

			$q="UPDATE tbl_cost_season_basic
				SET season='$season'
				,season_year=$season_year
				,reject_percent=$reject_percent
				,royality_percent=$royality_percent
				,ncd_percent=$ncd_percent
				,lc_int_percent=$lc_int_percent
				,development_cost=$development_cost
				,forwarding_cost=$forwarding_cost
				,conversion_factor=$conversion_factor
				,overhead_cost=$overhead_cost
				,margin_percent=$margin_percent
				,ild_cost_percent=$ild_cost_percent
				,price_group='$price_group'
				,user_id='Update By $user_id'
			WHERE sl=$sl";
			odbc_exec($conn_db, $q);

			if(!odbc_error()){
				message("Update Successfully");
			}else{
				message("Operation Fail");
			}

	}else{

			$q="INSERT INTO tbl_cost_season_basic(
			season
			,season_year
			,reject_percent
			,royality_percent
			,ncd_percent
			,lc_int_percent
			,development_cost
			,forwarding_cost
			,conversion_factor
			,overhead_cost
			,margin_percent
			,ild_cost_percent
			,price_group
			,user_id
			,entry_date)
			VALUES(
			'$season'
			,$season_year
			,$reject_percent
			,$royality_percent
			,$ncd_percent
			,$lc_int_percent
			,$development_cost
			,$forwarding_cost
			,$conversion_factor
			,$overhead_cost
			,$margin_percent
			,$ild_cost_percent
			,'$price_group'
			,'$user_id'
			,$entry_date
			)";
			odbc_exec($conn_db, $q);

			if(!odbc_error()){
				message("Save Successfully");
			}else{
				message("Operation Fail");
			}


		}
}


function season_wise_tooling_cost_basic(){

?>

<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading"><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>
	</div>
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding:1px;"><h4></h4></div>
			</div>
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-3">
						<form method="get" action="home_costing.php">
							<input type="hidden" name="m" value="season_wise_tooling_cost_basic">

						<div class="widget">
							<div class="widget-title">
								Search Tooling Basic
							</div>
							<div class="padded">
						Season
						<select name="season" class="input-mini">
							<option>AW</option>
							<option>SS</option>
						</select>
						<select name="season_year"  class="input-mini">
							<?php
								for($i=date("y")+1;$i>14;$i--){
									echo'<option>'.$i.'</option>';
								}
							?>
						</select>
					</div>
					<div class="panel-footer">
						<button type="submit">Search</button>
					</div>
				</div>
				</form>

					</div>
					<div class="col-md-9">
						<?php
							if(isset($_GET["season"]) && isset($_GET["season_year"])){
								include("admin/connection.php");

								$season=$_GET["season"];
								$season_year=$_GET["season_year"];

								?>
								<form method="post" action="home_costing.php">
									<input type="hidden" name="sql" value="season_wise_tooling_cost_basic_submit">
								<div class="widget">
									<div class="widget-title">
										Target Season:
										<select name="season" class="input-mini">
											<option <?php echo ($season=="AW"?"selected":""); ?> >AW</option>
											<option <?php echo ($season=="SS"?"selected":""); ?>>SS</option>
										</select>
										<select name="season_year"  class="input-mini">
											<?php
												for($i=date("y")+1;$i>14;$i--){
													echo'<option '.($season_year==$i?"selected":"").'>'.$i.'</option>';
												}
											?>
										</select>
										<button type="submit" class="btn btn-primary pull-right">Save</button>
									</div>
									<div class="padded">
										<table class="table table-bordered">
											<tr>
												<th>TOOLS</th>
												<th>QUANTITY</th>
												<th>PRICE</th>
												<th>TOTAL PRICE</th>
												<th>AMORTIZATION</th>
												<th>TOOL COST</th>
												<th>GROUP</th>
											</tr>

										<?php
											$sql="SELECT [tools]
											      ,[tool_quantity]
											      ,[tool_price]
											      ,[tool_total_cost]
											      ,[amortization]
											      ,[tool_cost]
											      ,[season]
											      ,[season_year]
											      ,[tool_cost_group]
											  FROM [tbl_cost_tools_g1_2] WHERE season='$season' and season_year=$season_year
											  order by id";
											$r=odbc_exec($conn_db, $sql);

											while (odbc_fetch_row($r)) {
												echo '<tr>
														<td><input type="text" name="tools[]" value="'.odbc_result($r,"tools").'"</td>
														<td><input class="input-small" type="text" name="tool_quantity[]" value="'.odbc_result($r,"tool_quantity").'"</td>
														<td><input class="input-small" type="text" name="tool_price[]" value="'.odbc_result($r,"tool_price").'"</td>
														<td><input  class="input-small" type="text" name="tool_total_cost[]" value="'.odbc_result($r,"tool_total_cost").'"</td>
														<td><input class="input-small" type="text" name="amortization[]" value="'.odbc_result($r,"amortization").'"</td>
														<td><input type="text"  class="input-small" name="tool_cost[]" value="'.odbc_result($r,"tool_cost").'"</td>
														<td><input type="text"  class="input-small" name="tool_cost_group[]" value="'.odbc_result($r,"tool_cost_group").'"</td>
														

												</tr>';
											}
										?>
										</table>
									</div>
									<div class="panel-footer">
									</div>
								</div>
								</form>

						
								<?php

							}
						?>

					</div>
				</div>
			</div>
		</div>
	</div>


<?php

}

function season_wise_tooling_cost_basic_submit(){

	include "admin/connection.php";

	$season=$_POST["season"];
	$season_year=$_POST["season_year"];

	$sql="DELETE FROM tbl_cost_tools_g1_2 WHERE season='$season' and season_year=$season_year";
	odbc_exec($conn_db, $sql);

	foreach ($_POST["tools"] as $key => $value) {
		$tools =$_POST[""][$key];
		$tool_quantity =$_POST["tool_quantity"][$key];
		$tool_price =$_POST["tool_price"][$key];
		$tool_total_cost =$_POST["tool_total_cost"][$key];
		$amortization =$_POST["amortization"][$key];
		$tool_cost =$_POST["tool_cost"][$key];
		$tool_cost_group =$_POST["tool_cost_group"][$key];

		if($tool_quantity=="")
			$tool_quantity=0;
		if($tool_price=="")
			$tool_price=0;
		if($tool_total_cost=="")
			$tool_total_cost=0;
		if($amortization=="")
			$amortization=0;
		if($tool_cost=="")
			$tool_cost=0;

		$sql2="INSERT INTO tbl_cost_tools_g1_2([tools]
			,[tool_quantity],[tool_price],[tool_total_cost],[amortization]
			,[tool_cost],[season],[season_year],[tool_cost_group])
				VALUES('$tools',$tool_quantity,$tool_price,$tool_total_cost,$amortization,$tool_cost,'$season',$season_year,'$tool_cost_group')";
		
		odbc_exec($conn_db, $sql2);
	}



}