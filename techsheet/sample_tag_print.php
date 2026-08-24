<?php

if (isset ( $_POST ['token'] ) && $_POST ['token'] == "hang_tag_info_upload") {
	$file = $_FILES ['upload_file'];
	echo hang_tag_info_upload ( $file );
	exit ();
}

	function tag_info_upload_form() {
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
				Download the format and set data on it.
				<label class="alert alert-warning">Please don't try to rename the field name.</label>
				<a href="upload_template/HANG TAG INSTRUCTIONS.xlsx">Download Template 
				<div class="widget">
					</a>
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
						id="tag_info_upload_form">
						<input type="hidden" name="sql"
							value="tag_info_upload_form_submit"> <input type="hidden"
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
					width: "auto",
					 buttons: [
						    {
						      text: "Ok",
						      icon: "fa fa-upload",
						      click: function() {
						 	        tag_info_file_upload();
						      }
						    }
						  ]	
						});
				}

				function tag_info_file_upload(){
					var f=$('#upload_file')[0].files[0];
					if(f!=null){
					 var formData = new FormData();
					 formData.append('upload_file', $('#upload_file')[0].files[0]);
					 formData.append('token','hang_tag_info_upload');
					 
					$.ajax({
						url:"techsheet/sample_tag_print.php",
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


                $("#tag_info_upload_form").submit(function (event) {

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
	function hang_tag_info_upload($file) {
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
					
					if(trim($arraydata [0] [$i])=="SENDING_DATE" && $v!="") {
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
	function tag_info_upload_form_submit() {
		
		include "admin/connection.php";

		$values = "";
		
		$Return = odbc_autocommit ( $conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		$SUPPLIER_NAME='';
		$COUNTRY_OF_ORIGIN='';
		$ART='';
		$SRF='';
		$SUPPLIER_CODE='';
		$SUPPLIER_COLOR='';
		$ZALANDO_SKU='';
		$SAMPLE_STAGE='';
		$LAST='';
		$UPPER_MATERIAL_1='';
		$UPPER_MATERIAL_2='';
		$UPPER_MATERIAL_3='';
		$LINING_MATERIAL='';
		$LINING_MATERIAL_2='';
		$INSOCK='';
		$SOCKS_BRANDING='';
		$SOLE='';
		$LACES='';
		$TRIMS='';
		
		$UPPER_1_COLOR='';
		$UPPER_2_COLOR='';
		$UPPER_3_COLOR='';
		$LINING_COLOR='';
		$LINING_2_COLOR='';
		$INSOCK_COLOR='';
		$SOCKS_BRANDING_COLOR='';
		$SOLE_COLOR='';
		$LACES_COLOR='';
		$TRIMS_COLOR='';
		

		$SAMPLE_SIZE='';
		$SIZE_RANGE='';
		$SEASON='';
		$SENDING_DATE='';
		$EXTRA_INFO='';
		
		$USER_ID=$_SESSION["SESS_MEMBER_ID"];
		$UPDATE_DATE=date("Y-m-d");
		

		
		$sql = "DELETE FROM [tbl_hang_tag_print_info] where user_id='$USER_ID'";
		
		odbc_exec ( $conn_db, $sql );

		$values="";
		
		foreach ( $_POST ['SUPPLIER_NAME'] as $k => $SUPPLIER_NAME ) {
			
			if($SUPPLIER_NAME!=""){


				$SUPPLIER_NAME = $_POST ["SUPPLIER_NAME"] [$k];
				$COUNTRY_OF_ORIGIN = $_POST ["COUNTRY_OF_ORIGIN"] [$k];
				$ART = $_POST ["ART"] [$k];
				$SRF = $_POST ["SRF"] [$k];
				$SUPPLIER_CODE = $_POST ["SUPPLIER_CODE"] [$k];
				$SUPPLIER_COLOR = $_POST ["SUPPLIER_COLOR"] [$k];
				$ZALANDO_SKU = $_POST ["ZALANDO_SKU"] [$k];
				$SAMPLE_STAGE = $_POST ["SAMPLE_STAGE"] [$k];
				$LAST = $_POST ["LAST"] [$k];
				$UPPER_MATERIAL_1 = $_POST ["UPPER_MATERIAL_1"] [$k];
				$UPPER_MATERIAL_2 = $_POST ["UPPER_MATERIAL_2"] [$k];
				$UPPER_MATERIAL_3 = $_POST ["UPPER_MATERIAL_3"] [$k];
				$LINING_MATERIAL = $_POST ["LINING_MATERIAL"] [$k];
				$LINING_MATERIAL_2 = $_POST ["LINING_MATERIAL_2"] [$k];
				$INSOCK = $_POST ["INSOCK"] [$k];
				$SOCKS_BRANDING = $_POST ["SOCKS_BRANDING"] [$k];
				$SOLE = $_POST ["SOLE"] [$k];
				$LACES = $_POST ["LACES"] [$k];
				$TRIMS = $_POST ["TRIMS"] [$k];

				$UPPER_1_COLOR = $_POST ["UPPER_1_COLOR"] [$k];
				$UPPER_2_COLOR = $_POST ["UPPER_2_COLOR"] [$k];
				$UPPER_3_COLOR = $_POST ["UPPER_3_COLOR"] [$k];
				$LINING_COLOR = $_POST ["LINING_COLOR"] [$k];
				$LINING_2_COLOR = $_POST ["LINING_2_COLOR"] [$k];
				$INSOCK_COLOR = $_POST ["INSOCK_COLOR"] [$k];
				$SOCKS_BRANDING_COLOR = $_POST ["SOCKS_BRANDING_COLOR"] [$k];
				$SOLE_COLOR = $_POST ["SOLE_COLOR"] [$k];
				$LACES_COLOR = $_POST ["LACES_COLOR"] [$k];
				$TRIMS_COLOR = $_POST ["TRIMS_COLOR"] [$k];

				$SAMPLE_SIZE = $_POST ["SAMPLE_SIZE"] [$k];
				$SIZE_RANGE = $_POST ["SIZE_RANGE"] [$k];
				$SEASON = $_POST ["SEASON"] [$k];
				$SENDING_DATE = $_POST ["SENDING_DATE"] [$k];
				$EXTRA_INFO = $_POST ["EXTRA_INFO"] [$k];


				$values.="('$SUPPLIER_NAME','$COUNTRY_OF_ORIGIN','$ART','$SRF',
					'$SUPPLIER_CODE','$SUPPLIER_COLOR','$ZALANDO_SKU','$SAMPLE_STAGE','$LAST',
					'$UPPER_MATERIAL_1','$UPPER_MATERIAL_2','$UPPER_MATERIAL_3'
					,'$LINING_MATERIAL','$LINING_MATERIAL_2','$INSOCK','$SOCKS_BRANDING','$SOLE'
					,'$LACES','$TRIMS',
					'$UPPER_1_COLOR','$UPPER_2_COLOR','$UPPER_3_COLOR','$LINING_COLOR',
					'$LINING_2_COLOR','$INSOCK_COLOR','$SOCKS_BRANDING_COLOR','$SOLE_COLOR'
					,'$LACES_COLOR','$TRIMS_COLOR'
					,'$SAMPLE_SIZE',
					'$SIZE_RANGE','$SEASON','$SENDING_DATE','$EXTRA_INFO','$USER_ID','$UPDATE_DATE'),";
				}
		}

	 	$values = rtrim ( $values, "," );
		
		 $SQL = " INSERT INTO tbl_hang_tag_print_info
				([SUPPLIER_NAME]      ,[COUNTRY_OF_ORIGIN]      ,[ART]      ,[SRF]      ,[SUPPLIER_CODE]
      			,[SUPPLIER_COLOR]      ,[ZALANDO_SKU]      ,[SAMPLE_STAGE]      ,[LAST]
      			,[UPPER_MATERIAL_1]      ,[UPPER_MATERIAL_2]      ,[UPPER_MATERIAL_3]
      			,[LINING_MATERIAL]      ,[LINING_MATERIAL_2]
      			,[INSOCK]     ,[SOCKS_BRANDING]      ,[SOLE]
      			,[LACES]      ,[TRIMS]  
      			,UPPER_1_COLOR,UPPER_2_COLOR,UPPER_3_COLOR,LINING_COLOR
				,LINING_2_COLOR,INSOCK_COLOR,SOCKS_BRANDING_COLOR,SOLE_COLOR,LACES_COLOR,TRIMS_COLOR
      			,[SAMPLE_SIZE]
      			,[SIZE_RANGE]      ,[SEASON]      ,[SENDING_DATE]      ,[EXTRA_INFO]      ,[USER_ID]     ,[ENTRY_DATE])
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


	function hang_tag_print(){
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
						id="tag_info_upload_form">
						<input type="hidden" name="sql"
							value="tag_print_submit">

						<div class="panel panel-default">
							<div class="panel-heading">
								Hang Tag Print
							</div>
							<div class="panel-body">
								<label>Select Hang Tag Type</label>
								<select  name="tag_type">
									<option>DEVELOPMENT SAMPLE</option>
									<option>CONFIRMATION SAMPLE</option>
									<option>PHOTO SAMPLE</option>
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


function tag_print_submit(){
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
						id="tag_info_upload_form">
						<input type="hidden" name="sql"
							value="tag_print_submit">

						<div class="panel panel-default">
							<div class="panel-heading">
								Hang Tag Print
							</div>
							<div class="panel-body">
								<select name="tag_type">
									<option>DEVELOPMENT SAMPLE</option>
									<option>CONFIRMATION SAMPLE</option>
									<option>PHOTO SAMPLE</option>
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

            $SQL = "SELECT * FROM tbl_hang_tag_print_info";

            $filename = 'sample_hang_tag';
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