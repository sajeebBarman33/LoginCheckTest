<?php

if (isset ( $_POST ['token'] ) && $_POST ['token'] == "ariat_tag_info_upload") {
	$file = $_FILES ['upload_file'];
	echo ariat_tag_info_upload ( $file );
	exit ();
}

	function ariat_info_upload_form() {
		?>


<?php
$var1 = "Prototype Sample";
$var2 = "Ariat Production Color Standard";
$var3 = "Line Close Sample";
$var4 = "Sales Sample";
$var5 = "Approval Sample";
$var6 = "Temporary Production Color Standard";
$var7 = "Wear Test Sample";
$var8 = "Confirmation Sample";
$var9 = "Fit Sample";
$var10 = "Leather Trial OR Duplication Sample";
$var11 = "Transfer Approval Sample";

?>
<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif" alt=""><br /> loading..
			</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<h2></h2>
		</div>
		<div class="container-fluid">
			<div id="upload_form" style="display: none;">
				<!-- <label class="alert alert-warning">Before Upload excel please remove "00:00:00" form date field</label> -->
				<b>Download the format and set data on it.</b>
				<label class="alert alert-warning">Please don't try to rename the field name.</label>

				
<option>
 <a href="upload_template/Prototype Sample.xlsx"><?php echo $var1;?></a>
</option>
<option>
 <a href="upload_template/Ariat Production Color Standard.xlsx"><?php echo $var2;?></a>
</option>
<option>
 <a href="upload_template/Line Close Sample.xlsx"><?php echo $var3;?></a>
</option>
<option>
 <a href="upload_template/Sales Sample.xlsx"><?php echo $var4;?></a>
</option>
<option>
 <a href="upload_template/Approval Sample.xlsx"><?php echo $var5;?></a>
</option>
<option>
 <a href="upload_template/Temporary Production Color Standard.xlsx"><?php echo $var6;?></a>
</option>
<option>
 <a href="upload_template/Wear Test Sample.xlsx"><?php echo $var7;?></a>
</option>
<option>
 <a href="upload_template/Confirmation Sample.xlsx"><?php echo $var8;?></a>
</option>
<option>
 <a href="upload_template/Fit Sample.xlsx"><?php echo $var9;?></a>
</option>
<option>
 <a href="upload_template/Leather Trial OR Duplication Sample.xlsx"><?php echo $var10;?></a>
</option>
<option>
 <a href="upload_template/Transfer Approval Sample.xlsx"><?php echo $var11;?></a>
</option>
<div class="widget">
					
	
	<form id="files" enctype="multipart/form-data" action="">
						<input type="hidden" name="token" value="recomendation_upload" />
						<input id="upload_file" type="file" name="upload_file" class=""
							accept=".xls, .xlsx">
					</form>

				</div>

			</div>
			<div class="row">
				<div class="col-md-12 table-responsive"
					style="display: inline-block" id="uploaded_data">
					<form method="POST" action="techsheet.php"
						id="ariat_info_upload_form">
						<input type="hidden" name="sql"
							value="ariat_info_upload_form_submit"> <input type="hidden"
							name="user_from_id" value="<?php echo uniqid(); ?>" />

						<div class="panel panel-default">
							<div class="panel-heading">
								<span class="btn" id="file_upload_dialog_open"><i
									class="fa fa-folder-open-o"></i></span>
							
							<?php
		$user_id = $_SESSION ["SESS_MEMBER_ID"];
		/*$r = odbc_exec ( $this->conn_db, "SELECT DISTINCT c.agent_responsible FROM tbl_customer c,tbl_customer_access a WHERE a.cust_code=c.cust_code and a.user_id='$user_id'" );
		$i=0;
		while ( odbc_fetch_row ( $r ) ) {
			echo '<input type="checkbox" name="agent_'.$i.'" value="' . odbc_result ( $r, "agent_responsible" ) . '"><span class="badge">' . odbc_result ( $r, 1 ) . '</span>';
		$i++;
		}*/
		?>
		
<span class="pull-right">
<!--  PD Date Between <input type="text"
									class="input-small datepicker" name="date_from" required> And <input
									type="text" name="date_to" class="input-small datepicker"
									required> -->

									<button class="btn" type="submit">Upload</button></span>

							</div>
							<div class="panel-body"></div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<div></div>
<script type="text/javascript">
			$(function(){

				file_upload_dialog();

				
				$("#file_upload_dialog_open").on("click",function(){

					file_upload_dialog();
						
					})

				
				function file_upload_dialog(){
				$("#upload_form").dialog({
					modal: true,
					height: "auto",
				  // height : 0 px;
					width: "auto",
					 buttons: [
						    {
						      text: "Ok",
						      icon: "fa fa-upload",
						      click: function() {
						 	        ariat_tag_info_file_upload();
						      }
						    }
						  ]	
						});
				}

				function ariat_tag_info_file_upload(){
					var f=$('#upload_file')[0].files[0];
					if(f!=null){
					 var formData = new FormData();
					 formData.append('upload_file', $('#upload_file')[0].files[0]);
					 formData.append('token','ariat_tag_info_upload');
					 
					$.ajax({
						url:"techsheet/ariat_tag_print.php",
						type:"POST",
						data:formData,
						//async: false,
						 cache: false,
						    contentType: false,
						   processData: false,
						    beforeSend:function(){
						    	$(".panel-body").html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Loading...</span>');
							    },
						success:function(result){

							$(".panel-body").css("overflow-x","auto");
							$(".panel-body").html(result);
							}
						,complete:function(){
							$("#upload_form").dialog( "close" );
							}

						})

					}else{
						alert("Choose file Please.");
						}
				}


                $("#ariat_info_upload_form").submit(function (event) {

                    var r = confirm("Do you want to Update?");
                    if (r == true) {
                    	checked = $("input[type=checkbox]:checked").length;

    			        /*if(!checked) {
    			          alert("You must check at least one agent.");
    			          event.preventDefault();
    			          return false;
    			        }else*/

    			         if($(".panel-body").html()==""){
    			        	alert("You must have to choose file for update.");
      			          event.preventDefault();
      			          return false;
        			        }
                        
                    }

                });


			        
				});
		</script>

<?php
	}
	
	/**
	 *
	 * @param excel $file
	 *        	Recomendation Upload form ExcelService
	 *        	Date: 10 August, 2017
	 *        	Abid
	 */
	function ariat_tag_info_upload($file) {
		$filename = $file ["tmp_name"];
		if (file_exists ( 'Classes/PHPExcel.php' )) {
			
			require_once 'Classes/PHPExcel.php';
		} else {
			require_once '../Classes/PHPExcel.php';
		}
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
					
					if(trim($arraydata [0] [$i])=="DATE" && $v!="") {
						$v= date($format = "Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($v)); 
					}
						echo '<td><input type="hidden" name="' . str_replace ( ' ', '_', $arraydata [0] [$i] ) . '[]" value="' . $v . '">' . $v . '</td>';
					
					
					$i ++;
				}
			}
			echo '</tr>';
		}
		echo '<tbody></table>
		';
		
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
	function ariat_info_upload_form_submit() {
		
		include "admin/connection.php";

		$values = "";
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		$CATEGORY='';
		$TYPE='';
		$DATE='';
		$SEASON='';
		$STYLE='';
		$FACTORY='';
		$NAME='';
		$MATERIAL='';
		$COLOR='';
		$FINISH='';
		$GENDER='';
		$SIZE='';
		$WIDTH='';
		$LAST='';
		$OS='';
		$FOOTBED='';
		$SHANK='';
		$WEIGHT='';
		$PRODUCT_TYPE='';
		$COMMENTS_1_L1='';
		$COMMENTS_1_L2='';
		$COMMENTS_1_L3='';
		$COMMENTS_1_L4='';
		$COMMENTS_1_L5='';
		$COMMENTS_1_L6='';


		$COMMENTS_2_L1='';
		$COMMENTS_2_L2='';
		$COMMENTS_2_L3='';
		$COMMENTS_2_L4='';
		$COMMENTS_2_L5='';
		$COMMENTS_2_L6='';
		$COMMENTS_2_L7='';
		$COMMENTS_2_L8='';
		$COMMENTS_2_L9='';
		$COMMENTS_2_L10='';
		$COMMENTS_2_L11='';
		$COMMENTS_2_L12='';
		$COMMENTS_2_L13='';
		$COMMENTS_2_L14='';
		
		$STAGE='';
		$SAP='';
		$TANNERY='';
		$OUTSOLE='';
		$ARIAT_MKTG_MATERIAL_NAME='';
		$ARIAT_MKTG_COLOR_NAME='';
		$MATERIAL_SUPPLIER='';
		$MATERIAL_NAME='';
		$MATERIAL_COLOR='';
		$MATERIAL_THICKNESS='';
		$APPROVED_BY='';
		$MKTG_NAME='';
		$MKTG_COLOR='';
		$TANNERY_COLOR='';
		$THICKNESS='';
        $MEASURE_SIZE_1='';
		$MEASURE_SIZE_2='';
		$MEASURE_SIZE_3='';
		$MEASURE_SIZE_4='';
		$MEASURE_SIZE_5='';
		$STYLE_NAME='';

		$FINISHING_PROCESS_1='';
		$FINISHING_PROCESS_2='';
		$FINISHING_PROCESS_3='';
		$VAMP_LENGTH_STANDARD='';
		$VAMP_LENGTH_ACTUAL='';
		$THROAT_OPENING_STANDARD='';
		$THROAT_OPENING_ACTUAL='';
		$COUNTER_SIDE_HEIGHT_INSIDE_STANDARD='';
		$COUNTER_SIDE_HEIGHT_INSIDE_ACTUAL='';
		$COUNTER_SIDE_HEIGHT_OUTSIDE_STANDARD='';
		$COUNTER_SIDE_HEIGHT_OUTSIDE_ACTUAL='';
		$TOTAL_SHAFT_HEIGHT_STANDARD='';
		$TOTAL_SHAFT_HEIGHT_ACTUAL='';
		$AC_COMMENTS_1='';
		$AC_COMMENTS_2='';
		$AC_COMMENTS_3='';
		$AC_COMMENTS_4='';
		$UC_COMMENTS_1='';
		$UC_COMMENTS_2='';
		$UC_COMMENTS_3='';
		$UC_COMMENTS_4='';
		$UC_COMMENTS_5='';
		$UC_COMMENTS_6='';
		$DUPLICATION_TANNERY='';
		$DUPLICATION_NAME='';
		$DUPLICATION_COLOR='';
		$SUBSTANCE='';
		$ORIGINAL_FACTORY='';
		$ORIGINAL_TANNERY='';
		$ORIGINAL_NAME='';
		$ORIGINAL_COLOR='';
		$SHOE_FINISH='';
		$MAKETING_COLOR='';
		$FINISHING_PROCESS_L1='';
		$FINISHING_PROCESS_L2='';	
		$FINISHING_PROCESS_L3='';	
		$FINISHING_PROCESS_L4='';	
		$FINISHING_PROCESS_L5='';


	//	$DATE=date("Y-m-d");

        $USER_ID=$_SESSION["SESS_MEMBER_ID"];
		
		$sql = "DELETE FROM [tbl_ariat_tag_print_info] where user_id='$USER_ID'";
		
		odbc_exec ( $conn_db, $sql );

		$values="";
		
		foreach ( $_POST ['CATEGORY'] as $k => $CATEGORY ) {
			
			if($CATEGORY!=""){

              // $DATE = strtotime($_POST["DATE"][$K]);
				$CATEGORY = $_POST ["CATEGORY"] [$k];
				$TYPE = $_POST ["TYPE"] [$k];
				//$TYPE= (isset($_POST['TYPE' . $k])) ? $_POST['TYPE' . $k] : "";
				$SEASON = $_POST ["SEASON"] [$k];
				//$SEASON= (isset($_POST['SEASON' . $k])) ? $_POST['SEASON' . $k] : "";
				$STYLE = $_POST ["STYLE"] [$k];
				//$STYLE= (isset($_POST['STYLE' . $k])) ? $_POST['STYLE' . $k] : "";
				$FACTORY = $_POST ["FACTORY"] [$k];
				//$FACTORY= (isset($_POST['FACTORY' . $k])) ? $_POST['FACTORY' . $k] : "";
				$NAME = $_POST ["NAME"] [$k];
				//$NAME= (isset($_POST['NAME' . $k])) ? $_POST['NAME' . $k] : "";
				$MATERIAL = $_POST ["MATERIAL"] [$k];
				//$MATERIAL= (isset($_POST['MATERIAL' . $k])) ? $_POST['MATERIAL' . $k] : "";
				$COLOR = $_POST ["COLOR"] [$k];
				//$COLOR= (isset($_POST['COLOR' . $k])) ? $_POST['COLOR' . $k] : "";
				$FINISH = $_POST ["FINISH"] [$k];
				//$FINISH= (isset($_POST['FINISH' . $k])) ? $_POST['FINISH' . $k] : "";
				$GENDER = $_POST ["GENDER"] [$k];
				//$GENDER= (isset($_POST['GENDER' . $k])) ? $_POST['GENDER' . $k] : "";
				$SIZE = $_POST ["SIZE"] [$k];
				//$SIZE= (isset($_POST['SIZE' . $k])) ? $_POST['SIZE' . $k] : "";
				$WIDTH = $_POST ["WIDTH"] [$k];
				//$WIDTH= (isset($_POST['WIDTH' . $k])) ? $_POST['WIDTH' . $k] : "";
				$LAST = $_POST ["LAST"] [$k];
				//$LAST= (isset($_POST['LAST' . $k])) ? $_POST['LAST' . $k] : "";
				$OS = $_POST ["OS"] [$k];
				//$OS= (isset($_POST['OS' . $k])) ? $_POST['OS' . $k] : "";
				$FOOTBED = $_POST ["FOOTBED"] [$k];
				//$FOOTBED= (isset($_POST['FOOTBED' . $k])) ? $_POST['FOOTBED' . $k] : "";
				$SHANK = $_POST ["SHANK"] [$k];
				//$SHANK= (isset($_POST['SHANK' . $k])) ? $_POST['SHANK' . $k] : "";
				$WEIGHT = $_POST ["WEIGHT"] [$k];
				//$WEIGHT= (isset($_POST['WEIGHT' . $k])) ? $_POST['WEIGHT' . $k] : "";
				$PRODUCT_TYPE = $_POST ["PRODUCT_TYPE"] [$k];
				//$PRODUCT_TYPE= (isset($_POST['PRODUCT_TYPE' . $k])) ? $_POST['PRODUCT_TYPE' . $k] : "";
				$COMMENTS_1_L1 = $_POST ["COMMENTS_1_L1"] [$k];
				//$COMMENTS_1= (isset($_POST['COMMENTS_1' . $k])) ? $_POST['COMMENTS_1' . $k] : "";
                $COMMENTS_1_L2 = $_POST ["COMMENTS_1_L2"] [$k];
				$COMMENTS_1_L3 = $_POST ["COMMENTS_1_L3"] [$k];
				$COMMENTS_1_L4 = $_POST ["COMMENTS_1_L4"] [$k];
				$COMMENTS_1_L5 = $_POST ["COMMENTS_1_L5"] [$k];
				$COMMENTS_1_L6 = $_POST ["COMMENTS_1_L6"] [$k];



				$COMMENTS_2_L1 = $_POST ["COMMENTS_2_L1"] [$k];
				$COMMENTS_2_L2 = $_POST ["COMMENTS_2_L2"] [$k];
				$COMMENTS_2_L3 = $_POST ["COMMENTS_2_L3"] [$k];
				$COMMENTS_2_L4 = $_POST ["COMMENTS_2_L4"] [$k];
				$COMMENTS_2_L5 = $_POST ["COMMENTS_2_L5"] [$k];
				$COMMENTS_2_L6 = $_POST ["COMMENTS_2_L6"] [$k];
				$COMMENTS_2_L7 = $_POST ["COMMENTS_2_L7"] [$k];
				$COMMENTS_2_L8 = $_POST ["COMMENTS_2_L8"] [$k];
				$COMMENTS_2_L9 = $_POST ["COMMENTS_2_L9"] [$k];
				$COMMENTS_2_L10 = $_POST ["COMMENTS_2_L10"] [$k];
				$COMMENTS_2_L11 = $_POST ["COMMENTS_2_L11"] [$k];
				$COMMENTS_2_L12 = $_POST ["COMMENTS_2_L12"] [$k];
				$COMMENTS_2_L13 = $_POST ["COMMENTS_2_L13"] [$k];
				$COMMENTS_2_L14 = $_POST ["COMMENTS_2_L14"] [$k];
                //$COMMENTS_2= (isset($_POST['COMMENTS_2' . $k])) ? $_POST['COMMENTS_2' . $k] : "";



                $STAGE = $_POST ["STAGE"] [$k];
				//$STAGE= (isset($_POST['STAGE' . $k])) ? $_POST['STAGE' . $k] : "";
				$SAP = $_POST ["SAP"] [$k];
				//$SAP= (isset($_POST['SAP' . $k])) ? $_POST['SAP' . $k] : "";
				$TANNERY = $_POST ["TANNERY"] [$k];
				//$TANNERY= (isset($_POST['TANNERY' . $k])) ? $_POST['TANNERY' . $k] : "";
				$OUTSOLE = $_POST ["OUTSOLE"] [$k];
				//$OUTSOLE= (isset($_POST['OUTSOLE' . $k])) ? $_POST['OUTSOLE' . $k] : "";

               $ARIAT_MKTG_MATERIAL_NAME = $_POST ["ARIAT_MKTG_MATERIAL_NAME"] [$k];
				//$ARIAT_MKTG_MATERIAL_NAME= (isset($_POST['ARIAT_MKTG_MATERIAL_NAME' . $k])) ? $_POST['ARIAT_MKTG_MATERIAL_NAME' . $k] : "";
				$ARIAT_MKTG_COLOR_NAME = $_POST ["ARIAT_MKTG_COLOR_NAME"] [$k];
				//$ARIAT_MKTG_COLOR_NAME= (isset($_POST['ARIAT_MKTG_COLOR_NAME' . $k])) ? $_POST['ARIAT_MKTG_COLOR_NAME' . $k] : "";
				$MATERIAL_SUPPLIER = $_POST ["MATERIAL_SUPPLIER"] [$k];
				//$MATERIAL_SUPPLIER= (isset($_POST['MATERIAL_SUPPLIER' . $k])) ? $_POST['MATERIAL_SUPPLIER' . $k] : "";
				$MATERIAL_NAME = $_POST ["MATERIAL_NAME"] [$k];
				//$MATERIAL_NAME= (isset($_POST['MATERIAL_NAME' . $k])) ? $_POST['MATERIAL_NAME' . $k] : "";
				$MATERIAL_COLOR = $_POST ["MATERIAL_COLOR"] [$k];
				//$MATERIAL_COLOR= (isset($_POST['MATERIAL_COLOR' . $k])) ? $_POST['MATERIAL_COLOR' . $k] : "";
				$MATERIAL_THICKNESS = $_POST ["MATERIAL_THICKNESS"] [$k];
				//$MATERIAL_THICKNESS= (isset($_POST['MATERIAL_THICKNESS' . $k])) ? $_POST['MATERIAL_THICKNESS' . $k] : "";
                $APPROVED_BY = $_POST ["APPROVED_BY"] [$k];
				//$APPROVED_BY= (isset($_POST['APPROVED_BY' . $k])) ? $_POST['APPROVED_BY' . $k] : "";
				$MKTG_NAME = $_POST ["MKTG_NAME"] [$k];
				//$MKTG_NAME= (isset($_POST['MKTG_NAME' . $k])) ? $_POST['MKTG_NAME' . $k] : "";
				$MKTG_COLOR = $_POST ["MKTG_COLOR"] [$k];
				//$MKTG_COLOR= (isset($_POST['MKTG_COLOR' . $k])) ? $_POST['MKTG_COLOR' . $k] : "";
				$TANNERY_COLOR = $_POST ["TANNERY_COLOR"] [$k];
				//$TANNERY_COLOR= (isset($_POST['TANNERY_COLOR' . $k])) ? $_POST['TANNERY_COLOR' . $k] : "";
				$THICKNESS = $_POST ["THICKNESS"] [$k];
				//$THICKNESS= (isset($_POST['THICKNESS' . $k])) ? $_POST['THICKNESS' . $k] : "";
				$MEASURE_SIZE_1 = $_POST ["MEASURE_SIZE_1"] [$k];
				//$MEASURE_SIZE_1= (isset($_POST['MEASURE_SIZE_1' . $k])) ? $_POST['MEASURE_SIZE_1' . $k] : "";
				$MEASURE_SIZE_2 = $_POST ["MEASURE_SIZE_2"] [$k];
				//$MEASURE_SIZE_2= (isset($_POST['MEASURE_SIZE_2' . $k])) ? $_POST['MEASURE_SIZE_2' . $k] : "";
				$MEASURE_SIZE_3 = $_POST ["MEASURE_SIZE_3"] [$k];
				//$MEASURE_SIZE_3= (isset($_POST['MEASURE_SIZE_3' . $k])) ? $_POST['MEASURE_SIZE_3' . $k] : "";
				$MEASURE_SIZE_4 = $_POST ["MEASURE_SIZE_4"] [$k];
				//$MEASURE_SIZE_4= (isset($_POST['MEASURE_SIZE_4' . $k])) ? $_POST['MEASURE_SIZE_4' . $k] : "";
				$MEASURE_SIZE_5 = $_POST ["MEASURE_SIZE_5"] [$k];
				//$MEASURE_SIZE_5= (isset($_POST['MEASURE_SIZE_5' . $k])) ? $_POST['MEASURE_SIZE_5' . $k] : "";
				$STYLE_NAME = $_POST ["STYLE_NAME"] [$k];
			    //$STYLE_NAME= (isset($_POST['STYLE_NAME' . $k])) ? $_POST['STYLE_NAME' . $k] : "";

			    $FINISHING_PROCESS_1 = $_POST ["FINISHING_PROCESS_1"] [$k];
				//$FINISHING_PROCESS= (isset($_POST['FINISHING_PROCESS' . $k])) ? $_POST['FINISHING_PROCESS' . $k] : "";
				$FINISHING_PROCESS_2 = $_POST ["FINISHING_PROCESS_2"] [$k];
				//$FINISHING_PROCESS_2= (isset($_POST['FINISHING_PROCESS_2' . $k])) ? $_POST['FINISHING_PROCESS_2' . $k] : "";
				$FINISHING_PROCESS_3 = $_POST ["FINISHING_PROCESS_3"] [$k];
				$VAMP_LENGTH_STANDARD = $_POST ["VAMP_LENGTH_STANDARD"] [$k];
				//$VAMP_LENGTH_STAND= (isset($_POST['VAMP_LENGTH_STAND' . $k])) ? $_POST['VAMP_LENGTH_STAND' . $k] : "";
				$VAMP_LENGTH_ACTUAL = $_POST ["VAMP_LENGTH_ACTUAL"] [$k];
				//$VAMP_LENGTH_ACT= (isset($_POST['VAMP_LENGTH_ACT' . $k])) ? $_POST['VAMP_LENGTH_ACT' . $k] : "";
				$THROAT_OPENING_STANDARD = $_POST ["THROAT_OPENING_STANDARD"] [$k];
				//$THROAT_OPN_STAND= (isset($_POST['THROAT_OPN_STAND' . $k])) ? $_POST['THROAT_OPN_STAND' . $k] : "";
				$THROAT_OPENING_ACTUAL = $_POST ["THROAT_OPENING_ACTUAL"] [$k];
				//$THROAT_OPN_ACT= (isset($_POST['THROAT_OPN_ACT' . $k])) ? $_POST['THROAT_OPN_ACT' . $k] : "";
				$COUNTER_SIDE_HEIGHT_INSIDE_STANDARD = $_POST ["COUNTER_SIDE_HEIGHT_INSIDE_STANDARD"] [$k];
				//$COUNTER_INSIDE_STAND= (isset($_POST['COUNTER_INSIDE_STAND' . $k])) ? $_POST['COUNTER_INSIDE_STAND' . $k] : "";
				$COUNTER_SIDE_HEIGHT_INSIDE_ACTUAL = $_POST ["COUNTER_SIDE_HEIGHT_INSIDE_ACTUAL"] [$k];
				//$COUNTER_INSIDE_ACT= (isset($_POST['COUNTER_INSIDE_ACT' . $k])) ? $_POST['COUNTER_INSIDE_ACT' . $k] : "";
				$COUNTER_SIDE_HEIGHT_OUTSIDE_STANDARD = $_POST ["COUNTER_SIDE_HEIGHT_OUTSIDE_STANDARD"] [$k];
				//$COUNTER_OUTSIDE_STAND= (isset($_POST['COUNTER_OUTSIDE_STAND' . $k])) ? $_POST['COUNTER_OUTSIDE_STAND' . $k] : "";
				$COUNTER_SIDE_HEIGHT_OUTSIDE_ACTUAL = $_POST ["COUNTER_SIDE_HEIGHT_OUTSIDE_ACTUAL"] [$k];
				//$COUNTER_OUTSIDE_ACT= (isset($_POST['COUNTER_OUTSIDE_ACT' . $k])) ? $_POST['COUNTER_OUTSIDE_ACT' . $k] : "";
				$TOTAL_SHAFT_HEIGHT_STANDARD = $_POST ["TOTAL_SHAFT_HEIGHT_STANDARD"] [$k];
				//$TOTAL_SHAFT_STAND= (isset($_POST['TOTAL_SHAFT_STAND' . $k])) ? $_POST['TOTAL_SHAFT_STAND' . $k] : "";
				$TOTAL_SHAFT_HEIGHT_ACTUAL = $_POST ["TOTAL_SHAFT_HEIGHT_ACTUAL"] [$k];
				//$TOTAL_SHAFT_ACT= (isset($_POST['TOTAL_SHAFT_ACT' . $k])) ? $_POST['TOTAL_SHAFT_ACT' . $k] : "";

                $AC_COMMENTS_1 = $_POST ["AC_COMMENTS_1"] [$k];
				//$AC_COMMENTS= (isset($_POST['AC_COMMENTS' . $k])) ? $_POST['AC_COMMENTS' . $k] : "";
				$AC_COMMENTS_2 = $_POST ["AC_COMMENTS_2"] [$k];
				$AC_COMMENTS_3 = $_POST ["AC_COMMENTS_3"] [$k];
				$AC_COMMENTS_4 = $_POST ["AC_COMMENTS_4"] [$k];

				$UC_COMMENTS_1 = $_POST ["UC_COMMENTS_1"] [$k];
				//$UC_COMMENTS= (isset($_POST['UC_COMMENTS' . $k])) ? $_POST['UC_COMMENTS' . $k] : "";
				$UC_COMMENTS_2 = $_POST ["UC_COMMENTS_2"] [$k];
				$UC_COMMENTS_3 = $_POST ["UC_COMMENTS_3"] [$k];
				$UC_COMMENTS_4 = $_POST ["UC_COMMENTS_4"] [$k];
				$UC_COMMENTS_5 = $_POST ["UC_COMMENTS_5"] [$k];
				$UC_COMMENTS_6 = $_POST ["UC_COMMENTS_6"] [$k];

				$DUPLICATION_TANNERY = $_POST ["DUPLICATION_TANNERY"] [$k];
				//$DUPLICATE_TANNERY= (isset($_POST['DUPLICATE_TANNERY' . $k])) ? $_POST['DUPLICATE_TANNERY' . $k] : "";

				$DUPLICATION_NAME = $_POST ["DUPLICATION_NAME"] [$k];
				//$DUPLICATE_NAME= (isset($_POST['DUPLICATE_NAME' . $k])) ? $_POST['DUPLICATE_NAME' . $k] : "";

				$DUPLICATION_COLOR = $_POST ["DUPLICATION_COLOR"] [$k];
				//$DUPLICATE_COLOR= (isset($_POST['DUPLICATE_COLOR' . $k])) ? $_POST['DUPLICATE_COLOR' . $k] : "";

				$SUBSTANCE = $_POST ["SUBSTANCE"] [$k];
				//$SUBSTANCE= (isset($_POST['SUBSTANCE' . $k])) ? $_POST['SUBSTANCE' . $k] : "";

				$ORIGINAL_FACTORY = $_POST ["ORIGINAL_FACTORY"] [$k];
				//$ORIGINAL_FACTORY= (isset($_POST['ORIGINAL_FACTORY' . $k])) ? $_POST['ORIGINAL_FACTORY' . $k] : "";

				$ORIGINAL_TANNERY = $_POST ["ORIGINAL_TANNERY"] [$k];
				//$ORG_TANNERY= (isset($_POST['ORG_TANNERY' . $k])) ? $_POST['ORG_TANNERY' . $k] : "";

				$ORIGINAL_NAME = $_POST ["ORIGINAL_NAME"] [$k];
				//$ORG_NAME= (isset($_POST['ORG_NAME' . $k])) ? $_POST['ORG_NAME' . $k] : "";

				$ORIGINAL_COLOR = $_POST ["ORIGINAL_COLOR"] [$k];
				//$ORG_COLOR= (isset($_POST['ORG_COLOR' . $k])) ? $_POST['ORG_COLOR' . $k] : "";

				$SHOE_FINISH = $_POST ["SHOE_FINISH"] [$k];
				//$SHOE_FINISH= (isset($_POST['SHOE_FINISH' . $k])) ? $_POST['SHOE_FINISH' . $k] : "";

				$MAKETING_COLOR = $_POST ["MAKETING_COLOR"] [$k];
				//$MAKETING_COLOR= (isset($_POST['MAKETING_COLOR' . $k])) ? $_POST['MAKETING_COLOR' . $k] : "";

				$FINISHING_PROCESS_L1 = $_POST ["FINISHING_PROCESS_L1"] [$k];
				$FINISHING_PROCESS_L2 = $_POST ["FINISHING_PROCESS_L2"] [$k];
				$FINISHING_PROCESS_L3 = $_POST ["FINISHING_PROCESS_L3"] [$k];
				$FINISHING_PROCESS_L4 = $_POST ["FINISHING_PROCESS_L4"] [$k];
				$FINISHING_PROCESS_L5 = $_POST ["FINISHING_PROCESS_L5"] [$k];
				$DATE = $_POST ["DATE"] [$k];
			
				



				$values.="('$CATEGORY','$TYPE','$DATE','$SEASON',
					'$STYLE','$FACTORY','$NAME','$MATERIAL','$COLOR',
					'$FINISH','$GENDER','$SIZE', '$WIDTH',
					'$LAST','$OS','$FOOTBED','$SHANK','$WEIGHT',
					'$PRODUCT_TYPE','$COMMENTS_1_L1','$COMMENTS_1_L2','$COMMENTS_1_L3','$COMMENTS_1_L4','$COMMENTS_1_L5','$COMMENTS_1_L6',
					'$COMMENTS_2_L1','$COMMENTS_2_L2','$COMMENTS_2_L3','$COMMENTS_2_L4','$COMMENTS_2_L5','$COMMENTS_2_L6','$COMMENTS_2_L7',
					'$COMMENTS_2_L8','$COMMENTS_2_L9','$COMMENTS_2_L10','$COMMENTS_2_L11','$COMMENTS_2_L12','$COMMENTS_2_L13','$COMMENTS_2_L14',
					'$STAGE','$SAP','$TANNERY','$OUTSOLE',
					'$ARIAT_MKTG_MATERIAL_NAME','$ARIAT_MKTG_COLOR_NAME',
					'$MATERIAL_SUPPLIER','$MATERIAL_NAME','$MATERIAL_COLOR','$MATERIAL_THICKNESS',
					'$APPROVED_BY','$MKTG_NAME','$MKTG_COLOR','$TANNERY_COLOR','$THICKNESS',
					'$MEASURE_SIZE_1','$MEASURE_SIZE_2','$MEASURE_SIZE_3','$MEASURE_SIZE_4','$MEASURE_SIZE_5',
					'$STYLE_NAME','$FINISHING_PROCESS_1','$FINISHING_PROCESS_2', '$FINISHING_PROCESS_3','$VAMP_LENGTH_STANDARD',
					'$VAMP_LENGTH_ACTUAL','$THROAT_OPENING_STANDARD','$THROAT_OPENING_ACTUAL','$COUNTER_SIDE_HEIGHT_INSIDE_STANDARD','$COUNTER_SIDE_HEIGHT_INSIDE_ACTUAL',
					'$COUNTER_SIDE_HEIGHT_OUTSIDE_STANDARD','$COUNTER_SIDE_HEIGHT_OUTSIDE_ACTUAL','$TOTAL_SHAFT_HEIGHT_STANDARD','$TOTAL_SHAFT_HEIGHT_ACTUAL','$AC_COMMENTS_1', '$AC_COMMENTS_2', '$AC_COMMENTS_3', '$AC_COMMENTS_4',
					'$UC_COMMENTS_1', '$UC_COMMENTS_2', '$UC_COMMENTS_3', '$UC_COMMENTS_4', '$UC_COMMENTS_5', '$UC_COMMENTS_6','$DUPLICATION_TANNERY','$DUPLICATION_NAME','$DUPLICATION_COLOR','$SUBSTANCE',
					'$ORIGINAL_FACTORY','$ORIGINAL_TANNERY','$ORIGINAL_NAME','$ORIGINAL_COLOR','$SHOE_FINISH','$MAKETING_COLOR', 
					'$FINISHING_PROCESS_L1','$FINISHING_PROCESS_L2','$FINISHING_PROCESS_L3','$FINISHING_PROCESS_L4','$FINISHING_PROCESS_L5','$USER_ID'),";
				}
		}

	 	$values = rtrim ( $values, "," );
		
		 $SQL = " INSERT INTO tbl_ariat_tag_print_info
				([CATEGORY]      ,[TYPE]      ,[DATE]      ,[SEASON]      ,[STYLE],       [FACTORY]     
				,[NAME]      ,[MATERIAL]      ,[COLOR] ,   [FINISH]    ,[GENDER]      ,[SIZE],    [WIDTH]      ,[LAST]
      			,[OS]      ,[FOOTBED]         ,[SHANK]     ,[WEIGHT]      ,[PRODUCT_TYPE]   ,[COMMENTS_1_L1]      ,[COMMENTS_1_L2]  
				,[COMMENTS_1_L3] ,[COMMENTS_1_L4] ,[COMMENTS_1_L5] ,[COMMENTS_1_L6] 
				,[COMMENTS_2_L1] ,[COMMENTS_2_L2] ,[COMMENTS_2_L3] ,[COMMENTS_2_L4] ,[COMMENTS_2_L5] ,[COMMENTS_2_L6],[COMMENTS_2_L7]
				,[COMMENTS_2_L8] ,[COMMENTS_2_L9] ,[COMMENTS_2_L10] ,[COMMENTS_2_L11] ,[COMMENTS_2_L12] ,[COMMENTS_2_L13] ,[COMMENTS_2_L14]
      			,[STAGE],   [SAP],             [TANNERY]    ,[OUTSOLE]     ,[ARIAT_MKTG_MATERIAL_NAME],     [ARIAT_MKTG_COLOR_NAME]
				,[MATERIAL_SUPPLIER],    [MATERIAL_NAME],      [MATERIAL_COLOR],   [MATERIAL_THICKNESS]       ,[APPROVED_BY]
				,[MKTG_NAME],   [MKTG_COLOR],             [TANNERY_COLOR]    ,[THICKNESS]     ,[MEASURE_SIZE_1],     [MEASURE_SIZE_2]
				,[MEASURE_SIZE_3],   [MEASURE_SIZE_4],             [MEASURE_SIZE_5]    ,[STYLE_NAME]     ,[FINISHING_PROCESS_1],     [FINISHING_PROCESS_2] ,     [FINISHING_PROCESS_3]
				,[VAMP_LENGTH_STANDARD],   [VAMP_LENGTH_ACTUAL],             [THROAT_OPENING_STANDARD]    ,[THROAT_OPENING_ACTUAL]     ,[COUNTER_SIDE_HEIGHT_INSIDE_STANDARD],     [COUNTER_SIDE_HEIGHT_INSIDE_ACTUAL]
				,[COUNTER_SIDE_HEIGHT_OUTSIDE_STANDARD],   [COUNTER_SIDE_HEIGHT_OUTSIDE_ACTUAL],             [TOTAL_SHAFT_HEIGHT_STANDARD]    ,[TOTAL_SHAFT_HEIGHT_ACTUAL]     ,[AC_COMMENTS_1]  ,[AC_COMMENTS_2], [AC_COMMENTS_3], [AC_COMMENTS_4]
				,   [UC_COMMENTS_1] ,   [UC_COMMENTS_2] ,   [UC_COMMENTS_3] ,   [UC_COMMENTS_4] ,   [UC_COMMENTS_5] ,   [UC_COMMENTS_6]
      			,[DUPLICATION_TANNERY]      ,[DUPLICATION_NAME]      ,[DUPLICATION_COLOR]      ,[SUBSTANCE]      ,[ORIGINAL_FACTORY]     ,[ORIGINAL_TANNERY]   ,   [ORIGINAL_NAME]  
				 ,[ORIGINAL_COLOR]    ,[SHOE_FINISH]     ,[MAKETING_COLOR], 
				 [FINISHING_PROCESS_L1], [FINISHING_PROCESS_L2], [FINISHING_PROCESS_L3], [FINISHING_PROCESS_L4], [FINISHING_PROCESS_L5],  [USER_ID])
				VALUES $values";
		
		odbc_exec ( $conn_db, $SQL);
		
		if (! odbc_error ()) {
			odbc_commit ( $conn_db );
			echo '<script language="javascript">	alert("Upload Successfully completed");	</script>';
			
		} else{
			print_r(odbc_error ());
			odbc_rollback ( $conn_db);
			
		}
			
			odbc_close ( $conn_db );
	}


	function hang_tag_print_ariat(){
		?>
	<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif" alt=""><br /> loading..
			</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<h2></h2>
		</div>
		<div class="container-fluid">
			
			<div class="row">
				<div class="col-md-3 table-responsive"
					style="display: inline-block" id="uploaded_data">
					<form method="POST" action="techsheet.php"
						id="ariat_info_upload_form">
						<input type="hidden" name="sql"
							value="ariat_tag_print_submit">

						<div class="panel panel-default">
							<div class="panel-heading">
								Hang Tag Print
							</div>
							<div class="panel-body">
								<label>Select Hang Tag Type</label>
								<select  name="tag_type">
									<option value="Prototype Sample">Prototype Sample </option>
									<option value="Ariat Production">Ariat Production Color Standard</option>
									<option value="Line Close">Line Close Sample</option>
									<option value="Sales Sample">Sales Sample</option>
									<option value ="Approval Sample">Approval Sample</option>
									<option value="Temporary Production">Temporary Production Color Standard</option>
									<option value="Wear Test">Wear Test Sample</option>
									<option value="Confirmation Sample">Confirmation Sample</option>
									<option value="Fit Sample">Fit Sample</option>
									<option value="Leather Trial">Leather Trial/Duplication Sample</option>
									<option value="Transfer Approval">Transfer Approval Sample</option>
									
								</select>

							</div>
							<div class="panel-footer">
									<button class="btn" type="submit">Print</button></span>
							</div>
						</div>
					</form>
				</div>
				<div class="col-md-9">

				</div>
			</div>
		</div>
	</div>
</div>
<div></div>	
<?php
	}


function ariat_tag_print_submit(){
?>
	<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif" alt=""><br /> loading..
			</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<h2></h2>
		</div>
		<div class="container-fluid">
			
			<div class="row">
				<div class="col-md-3 table-responsive"
					style="display: inline-block" id="uploaded_data">
					<form method="POST" action="techsheet.php"
						id="ariat_info_upload_form">
						<input type="hidden" name="sql"
							value="ariat_tag_print_submit">

						<div class="panel panel-default">
							<div class="panel-heading">
								Hang Tag Print
							</div>
							<div class="panel-body">
							<select  name="tag_type">
							        <option value="Prototype Sample">Prototype Sample</option>
									<option value="Ariat Production">Ariat Production Color Standard </option>
									<option value="Line Close">Line Close Sample</option>
									<option value="Sales Sample">Sales Sample</option>
									<option value="Approval Sample">Approval Sample</option>
									<option value="Temporary Production">Temporary Production Color Standard</option>
									<option value="Wear Test">Wear Test Sample</option>
									<option value="Confirmation Sample">Confirmation Sample</option>
									<option value="Fit Sample">Fit Sample</option>
									<option value="Leather Trial">Leather Trial/Duplication Sample</option>
									<option value="Transfer Approval">Transfer Approval Sample</option>
									
								</select>

							</div>
							<div class="panel-footer">
									<button class="btn" type="submit">Upload</button></span>
							</div>
						</div>
					</form>
				</div>
				<div class="col-md-9">
					<?php
					$tag_type=$_POST["tag_type"];
					$title =$tag_type;//getcwd() . '\\bom_img\\';
					$cat =$tag_type;

            $SQL = "SELECT * FROM tbl_ariat_tag_print_info where category='$cat'";

		//   $SQL =" SELECT tbl_ariat_tag_print_info.TYPE, tbl_ariat_tag_print_info.DATE, tbl_ariat_tag_print_info.SEASON, tbl_ariat_tag_print_info.STYLE, tbl_ariat_tag_print_info.FACTORY, tbl_ariat_tag_print_info.NAME, tbl_ariat_tag_print_info.MATERIAL, tbl_ariat_tag_print_info.COLOR, tbl_ariat_tag_print_info.FINISH, tbl_ariat_tag_print_info.GENDER, tbl_ariat_tag_print_info.SIZE, tbl_ariat_tag_print_info.LAST, tbl_ariat_tag_print_info.OS, tbl_ariat_tag_print_info.FOOTBED, tbl_ariat_tag_print_info.SHANK, tbl_ariat_tag_print_info.WEIGHT, tbl_ariat_tag_print_info.PRODUCT_TYPE, tbl_ariat_tag_print_info.COMMENTS_1
		//   FROM   AFLDB.dbo.tbl_ariat_tag_print_info tbl_ariat_tag_print_info  ";
     if($cat=="Prototype Sample"){
        $filename = 'prototype';
	 }
	 else if ($cat=="Ariat Production"){
        $filename = 'ariat';
	 }
	 else if ($cat=="Line Close"){
        $filename = 'line';
	 }
	 else if ($cat=="Sales Sample"){
        $filename = 'sales';
	 }
	 else if ($cat=="Approval Sample"){
        $filename = 'approval';
	 }
	 else if ($cat=="Temporary Production"){
        $filename = 'temporary';
	 }
	 else if ($cat=="Wear Test"){
        $filename = 'wear';
	 }
	 else if ($cat=="Confirmation Sample"){
        $filename = 'confirmation';
	 }
	 else if ($cat=="Fit Sample"){
        $filename = 'fit';
	 }
	 else if ($cat=="Leather Trial"){
        $filename = 'leather';
	 }
	 else{
        $filename = 'transfer';
	 }
            
            $daterange = "TECHNICAL SHEET FOR SAMPLE";

            crystalreport($filename, $SQL, $title, $daterange,"","show");

					?>

				</div>
			</div>
		</div>
	</div>
</div>
<div></div>	
<?php

}