<?php

if(file_exists("admin/auth.php")){
require_once("admin/auth.php");
}else{
	require_once("../admin/auth.php");
}
/**
 * 
 * @author Abid
 * Ajax Operation Handle
 *
 */
$ib_plan = new recomendation_delivery_plan ();

if (isset ( $_POST ['token'] ) && $_POST ['token'] == "recomendation_upload") {
	$file = $_FILES ['upload_file'];
	echo $ib_plan->plan_recomendation_upload ( $file );
	exit ();
}

if (isset ( $_GET ['token'] ) && $_GET ['token'] == 'get_agent_wise_customer' && isset ( $_GET ['agent'] )) {
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$agent = $_GET ['agent'];
	$agent = rtrim ( $agent, "," );
	if (file_exists ( '../admin/connection.php' )) {
		require ('../admin/connection.php');
	} else {
		require ('admin/connection.php');
	}
	
	$sql = "SELECT 	[cust_code] 	,[cust_name]
	FROM tbl_customer where agent_responsible in ($agent)  AND cust_code in(SELECT cust_code from tbl_customer_access where user_id='$user_id')  ORDER BY cust_name";
	
	$rs = odbc_exec ( $conn_db, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	while ( odbc_fetch_row ( $rs ) ) {
		
		echo '<input type="checkbox" checked class="customer" name="customer[]" value="' . odbc_result ( $rs, "cust_code" ) . '">' . odbc_result ( $rs, "cust_name" ) . '<br/>';
	}
	exit ();
}
class recomendation_delivery_plan {
	private $conn_db;
	private $conn_ifs;
	function __construct() {
		if (file_exists ( "admin/connection.php" )) {
			include "admin/connection.php";
		} else
			include "../admin/connection.php";
		
		$this->conn_db = $conn_db;
		$this->conn_ifs= $conn_ifs;
	}
	function recomendation_upload_form() {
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
				<label class="alert alert-warning">Before Upload excel please remove "00:00:00" form date field</label>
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
					<form method="POST" action="home_ib.php"
						id="recomendation_upload_form">
						<input type="hidden" name="sql"
							value="recomendation_upload_form_submit"> <input type="hidden"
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
<span class="pull-right"> PD Date Between <input type="text"
									class="input-small datepicker" name="date_from" required> And <input
									type="text" name="date_to" class="input-small datepicker"
									required>

									<button class="btn" type="submit">Update</button></span>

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
						 	        file_upload ();
						      }
						    }
						  ]	
						});
				}

				function file_upload (){
					var f=$('#upload_file')[0].files[0];
					if(f!=null){
					 var formData = new FormData();
					 formData.append('upload_file', $('#upload_file')[0].files[0]);
					 formData.append('token','recomendation_upload');
					 
					$.ajax({
						url:"include/fnc_ib_planning_and_monthly_delivery_plan.php",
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


                $("#recomendation_upload_form").submit(function (event) {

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
	function plan_recomendation_upload_old($file) {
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
					
					if((trim($arraydata [0] [$i])=="APPROVAL ETA" || trim($arraydata [0] [$i])=="TS AVAILABILITY" || trim($arraydata [0] [$i])=="LABELS ETA")&& $v!="") {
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
	function recomendation_upload_form_submit_old() {
		$values = "";
		
		$Return = odbc_autocommit ( $this->conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		$PD_DATE='';
		$CD_DATE='';
		$RD_DATE='';
		$SHOP_ORDER_NO='';
		$CUST_NAME='';
		$AGENT='';
		$CUST_PO_NO='';
		$CUST_ITEM_NO='';
		$QUANTITY='';
		$SPEC_STATUS='';
		$GROUP_NO='';
		$APEX_SALES_PART='';
		$LAST='';
		$PD='';
		$SAMPLE_ORDER_NO='';
		$SAMPLE_CATEGORY='';
		$SAMPLE_DELIVERY_DATE='';
		$SAMPLE_DISPATCH_DATE='';
		$APPROVAL='';
		$SAMPLE_AVAILABILITY='';
		$APPROVAL_ETA='';
		$REMARKS='';
		$TS_AVAILABILITY='';
		$LABELS_SOURCE='';
		$LABEL_ORDER_LEADTIME='';
		$LABELS_ETA='';
		$LABEL_REMARKS='';
		$FREEZING_REMARKS='';
		$EARLY_SHIPMENT_POSSIBILITY='';
		$LC_AVAILABILITY='';
		$EARLY_INSPECTION_POSSIBILITY='';
		$TEST_REPORT_AVAILABILITY='';
		$SHIPMENT_REMARKS='';

		
		$USER_ID=$_SESSION["SESS_MEMBER_ID"];
		$UPDATE_DATE=date("Y-m-d H:i:s");
		
		$date_from = $_POST ['date_from'];
		$date_to = $_POST ['date_to'];
		$agent = "";
		
		/*for($i=0;$i<20;$i++){
			if(isset($_POST ['agent_'.$i]))
				$agent.="'" . $_POST ['agent_'.$i] . "',";
		}
	
		$agent = rtrim ( $agent, "," );
		
		$qry = "INSERT INTO tbl_order_ib_recomendation_history
			   	SELECT * FROM tbl_order_ib_recomendation
 					WHERE shop_order_no in(
						SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to' AND agent_responsible in($agent))";
		
		odbc_exec ( $this->conn_db, $qry );
		
		$sql = "DELETE FROM tbl_order_ib_recomendation WHERE shop_order_no in(
				SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to' AND agent_responsible in($agent))";
		
		odbc_exec ( $this->conn_db, $sql );
		*/




		$qry = "INSERT INTO tbl_order_ib_recomendation_history
					   	SELECT * FROM tbl_order_ib_recomendation
		 					WHERE shop_order_no in(
								SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to'
									AND cust_code in(SELECT cust_code FROM tbl_customer_access where user_id='$USER_ID')
								)";
				
		odbc_exec ( $this->conn_db, $qry );
		
		$sql = "DELETE FROM tbl_order_ib_recomendation WHERE shop_order_no in(
				SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to'
				AND cust_code in(SELECT cust_code FROM tbl_customer_access where user_id='$USER_ID') )";
		
		odbc_exec ( $this->conn_db, $sql );
		
		foreach ( $_POST ['SHOP_ORDER_NO'] as $k => $SHOP_ORDER_NO ) {
			if($SHOP_ORDER_NO!=""){


			$APPROVAL_ETA = $_POST ["APPROVAL_ETA"] [$k];
			if($APPROVAL_ETA==''){
				$APPROVAL_ETA="Null";
			}else{
				$APPROVAL_ETA ="'". date("Y-m-d",strtotime($_POST ["APPROVAL_ETA"] [$k]))."'";
			}
				
			$REMARKS = $_POST ["REMARKS"] [$k];
			
			$TS_AVAILABILITY =$_POST ["TS_AVAILABILITY"] [$k];
			if($TS_AVAILABILITY==''){
				$TS_AVAILABILITY="Null";
			}else{
				$TS_AVAILABILITY="'".date("Y-m-d",strtotime($_POST ["TS_AVAILABILITY"] [$k]))."'";
			}
			$LABELS_SOURCE = $_POST ["LABELS_SOURCE"] [$k];
			$LABEL_ORDER_LEADTIME = $_POST ["LABEL_ORDER_LEADTIME"] [$k];
			
			$LABELS_ETA= $_POST ["LABELS_ETA"] [$k];
			if($LABELS_ETA==''){
				$LABELS_ETA="Null";
			}else{
				$LABELS_ETA="'".date("Y-m-d",strtotime($_POST ["LABELS_ETA"] [$k]))."'";
			}
			
			$LABEL_REMARKS = $_POST ["LABEL_REMARKS"] [$k];
			$FREEZING_REMARKS = $_POST ["FREEZING_REMARKS"] [$k];
			$EARLY_SHIPMENT_POSSIBILITY = $_POST ["EARLY_SHIPMENT_POSSIBILITY"] [$k];
			$LC_AVAILABILITY = $_POST ["LC_AVAILABILITY"] [$k];
			$EARLY_INSPECTION_POSSIBILITY = $_POST ["EARLY_INSPECTION_POSSIBILITY"] [$k];
			$TEST_REPORT_AVAILABILITY = $_POST ["TEST_REPORT_AVAILABILITY"] [$k];
			$SHIPMENT_REMARKS = $_POST ["SHIPMENT_REMARKS"] [$k];
			
			$values .= "('$SHOP_ORDER_NO',$APPROVAL_ETA,	'$REMARKS',	$TS_AVAILABILITY,	'$LABELS_SOURCE',	'$LABEL_ORDER_LEADTIME',	
			$LABELS_ETA,	'$LABEL_REMARKS',	'$FREEZING_REMARKS',	'$EARLY_SHIPMENT_POSSIBILITY',	'$LC_AVAILABILITY',	
			'$EARLY_INSPECTION_POSSIBILITY',	'$TEST_REPORT_AVAILABILITY',	'$SHIPMENT_REMARKS', '$USER_ID','$UPDATE_DATE'),";
			}
		}
		$values = rtrim ( $values, "," );
		
		 $SQL = " INSERT INTO tbl_order_ib_recomendation
		(SHOP_ORDER_NO, APPROVAL_ETA	,REMARKS	,TS_AVAILABILITY	,LABELS_SOURCE	,LABEL_ORDER_LEADTIME	,LABELS_ETA	,LABEL_REMARKS
		,FREEZING_REMARKS	,EARLY_SHIPMENT_POSSIBILITY	,LC_AVAILABILITY	,EARLY_INSPECTION_POSSIBILITY	,TEST_REPORT_AVAILABILITY
		,SHIPMENT_REMARKS, USER_ID, UPDATE_DATE)
		VALUES $values";
		
		odbc_exec ( $this->conn_db, $SQL);
		
		if (! odbc_error ()) {
			odbc_commit ( $this->conn_db );
			echo '<script language="javascript">	alert("Update Successfully completed");	</script>';
			
		} else
			odbc_rollback ( $this->conn_db );
			
			odbc_close ( $this->conn_db );
	}



/**
	 *
	 * @param excel $file
	 *        	Recomendation Upload form ExcelService
	 *        	Date: 10 August, 2017
	 *        	Abid
	 */
	function plan_recomendation_upload($file) {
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
					
					if((trim($arraydata [0] [$i])=="SAMPLE ETA"||trim($arraydata [0] [$i])=="APPROVAL ETA" || trim($arraydata [0] [$i])=="TS AVAILABILITY" || trim($arraydata [0] [$i])=="LABELS ETA")&& $v!="") {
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
	function recomendation_upload_form_submit() {
		$values = "";
		
		$Return = odbc_autocommit ( $this->conn_db, FALSE );
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
			$msg = "Form Already Submitted ";
			message ( $msg );
			return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];

		$PD_DATE='';
$CD_DATE='';
$RD_DATE='';
$SHOP_ORDER_NO='';
$CUST_NAME='';
$AGENT='';
$CUST_PO_NO='';
$CUST_ITEM_NO='';
$QUANTITY='';
$SPEC_STATUS='';
$GROUP_NO='';
$APEX_SALES_PART='';
$LAST='';
$PD='';
$SAMPLE_ORDER_NO='';
$SAMPLE_CATEGORY='';
$SAMPLE_DELIVERY_DATE='';
$SAMPLE_DISPATCH_DATE='';
$APPROVAL='';
$SAMPLE_AVAILABILITY='';
$APPROVAL_ETA='';
$REMARKS='';
$IB_REMARKS='';
$TS_AVAILABILITY='';
$LABELS_SOURCE='';
$LABEL_ORDER_LEADTIME='';
$LABELS_ETA='';
$LABEL_REMARKS='';
$FREEZING_REMARKS='';
$EARLY_SHIPMENT_POSSIBILITY='';
$LC_AVAILABILITY='';
$EARLY_INSPECTION_POSSIBILITY='';
$TEST_REPORT_AVAILABILITY='';
$SHIPMENT_REMARKS='';

		
		$USER_ID=$_SESSION["SESS_MEMBER_ID"];
		$UPDATE_DATE=date("Y-m-d H:i:s");
		
		$date_from = $_POST ['date_from'];
		$date_to = $_POST ['date_to'];
		$agent = "";
		
		/*for($i=0;$i<20;$i++){
			if(isset($_POST ['agent_'.$i]))
				$agent.="'" . $_POST ['agent_'.$i] . "',";
		}
	
		$agent = rtrim ( $agent, "," );
		
		$qry = "INSERT INTO tbl_order_ib_recomendation_history
			   	SELECT * FROM tbl_order_ib_recomendation
 					WHERE shop_order_no in(
						SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to' AND agent_responsible in($agent))";
		
		odbc_exec ( $this->conn_db, $qry );
		
		$sql = "DELETE FROM tbl_order_ib_recomendation WHERE shop_order_no in(
				SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to' AND agent_responsible in($agent))";
		
		odbc_exec ( $this->conn_db, $sql );
		*/




$qry = "INSERT INTO tbl_order_ib_recomendation_history
			   	SELECT * FROM tbl_order_ib_recomendation
 					WHERE shop_order_no in(
						SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to'
							AND cust_code in(SELECT cust_code FROM tbl_customer_access where user_id='$USER_ID')
						)";
		
		odbc_exec ( $this->conn_db, $qry );
		
		$sql = "DELETE FROM tbl_order_ib_recomendation WHERE shop_order_no in(
				SELECT shop_order_no FROM tbl_order WHERE PD_DATE between '$date_from' AND '$date_to'
				AND cust_code in(SELECT cust_code FROM tbl_customer_access where user_id='$USER_ID') )";
		
		odbc_exec ( $this->conn_db, $sql );
		
		foreach ( $_POST ['SHOP_ORDER_NO'] as $k => $SHOP_ORDER_NO ) {
			if($SHOP_ORDER_NO!=""){


			$APPROVAL_ETA = $_POST ["APPROVAL_ETA"] [$k];
			if($APPROVAL_ETA==''){
				$APPROVAL_ETA="Null";
			}else{
				$APPROVAL_ETA ="'". date("Y-m-d",strtotime($_POST ["APPROVAL_ETA"] [$k]))."'";
			}
				
			//$REMARKS = $_POST ["REMARKS"] [$k];
			
			$TS_AVAILABILITY =$_POST ["TS_AVAILABILITY"] [$k];
			if($TS_AVAILABILITY==''){
				$TS_AVAILABILITY="Null";
			}else{
				$TS_AVAILABILITY="'".date("Y-m-d",strtotime($_POST ["TS_AVAILABILITY"] [$k]))."'";
			}
			$LABEL_SOURCE = $_POST ["LABEL_SOURCE"] [$k];
			$LABEL_ORDER_LEADTIME = $_POST ["LABEL_ORDER_LEADTIME"] [$k];
			
			$LABELS_ETA= $_POST ["LABELS_ETA"] [$k];
			if($LABELS_ETA==''){
				$LABELS_ETA="Null";
			}else{
				$LABELS_ETA="'".date("Y-m-d",strtotime($_POST ["LABELS_ETA"] [$k]))."'";
			}
			
			$LABEL_REMARKS = $_POST ["LABEL_REMARKS"] [$k];
			$FREEZING_REMARKS = $_POST ["FREEZING_REMARKS"] [$k];

			$IB_REMARKS= $_POST['IB_REMARKS'][$k];
		
			$SAMPLE_ETA = $_POST ["SAMPLE_ETA"] [$k];
			if($SAMPLE_ETA==''){
				$SAMPLE_ETA="Null";
			}else{
				$SAMPLE_ETA="'".date("Y-m-d",strtotime($_POST ["SAMPLE_ETA"] [$k]))."'";
			}
			$LABEL_RECEIVING_STATUS = $_POST ["LABEL_RECEIVING_STATUS"] [$k];
			
			
			$values .= "('$SHOP_ORDER_NO',$APPROVAL_ETA,		$TS_AVAILABILITY,	
			$LABELS_ETA,	'$LABEL_REMARKS',	'$FREEZING_REMARKS',$SAMPLE_ETA,	
			'$LABEL_RECEIVING_STATUS',	 '$USER_ID','$UPDATE_DATE','$IB_REMARKS'),";
			}
		}
		$values = rtrim ( $values, "," );
		
		 $SQL = " INSERT INTO tbl_order_ib_recomendation
		(SHOP_ORDER_NO, APPROVAL_ETA		,TS_AVAILABILITY	,LABELS_ETA	,LABEL_REMARKS
		,FREEZING_REMARKS	,SAMPLE_ETA		,LABEL_RECEIVING_STATUS , USER_ID, UPDATE_DATE,IB_REMARKS)
		VALUES $values";
		
		odbc_exec ( $this->conn_db, $SQL);
		
		if (! odbc_error ()) {
			odbc_commit ( $this->conn_db );
			echo '<script language="javascript">	alert("Update Successfully completed");	</script>';
			
		} else
			odbc_rollback ( $this->conn_db );
			
			odbc_close ( $this->conn_db );
	}



/**
	 * Status Update for Delivery Plan
	 * Date: 27 August 2017
	 */
	function search_status_update_delivery_plan() {
		?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>

		<li><div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<h4>Search for Update</h4>
		</div>
		<div class="container-fluid">
			<form method="post" action="home_ib.php"
				id="search_status_update_delivery_plan">
				<input type="hidden" name="sql"
					value="search_status_update_delivery_plan_submit">

				<div class="modal fade bs-example-modal-sm" tabindex="-1"
					role="dialog" id="order_search_window" style="display: none;">
					<div class="modal-dialog" role="dialog">


						<div class="modal-content"">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal"
									aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
								<h4 class="modal-title">Search For Status Update</h4>
							</div>
							<div class="modal-body row">

								<div class="col-md-6">
									<table width="100%">
										<tr>
											<th>SEASON</th>
											<td><select name="season" class="choose_select">
													<option>AW</option>
													<option>SS</option>
											</select> <select name="season_year" class="choose_select">
												<?php
		for($y = date ( "y" ) + 1; $y >= 14; $y --) {
			echo '<option>' . $y . '</option>';
		}
		?>
											</select></td>
										</tr>
										<tr>
											<th>DATE TYPE</th>
											<td><select style="width: 120px;" name="date_type">
													<option value="cd_date">CD DATE</option>
													<option value="pd_date">PD DATE</option>
											</select></td>
										</tr>
										<tr>
											<th>DATE RANGE</th>
											<td><input type="text" name="date_from" class="datepicker"
												style="width: 120px;" required /> <input type="text"
												name="date_to" class="datepicker" style="width: 120px;"
												required /></td>
										</tr>
										<tr>
											<th>AGENT</th>
											<td>
											<?php
		$user_id = $_SESSION ["SESS_MEMBER_ID"];
		$r = odbc_exec ( $this->conn_db, "SELECT DISTINCT c.agent_responsible FROM tbl_customer c,tbl_customer_access a WHERE a.cust_code=c.cust_code and a.user_id='$user_id'" );
		$i = 0;
		while ( odbc_fetch_row ( $r ) ) {
			echo '<input type="checkbox" class="agent" name="agent_' . $i . '" value="' . odbc_result ( $r, "agent_responsible" ) . '"><span class="badge">' . odbc_result ( $r, 1 ) . '</span><br/>';
			$i ++;
		}
		?>
											
											</td>
										</tr>

									</table>
								</div>
								<div class="col-md-6">
									<p class="text-center">
										<input type="checkbox" name="chk_cust_code" id="chk_cust_code"
											checked><strong>CUSTOMER</strong>
									</p>
									<div
										style="height: 150px; overflow: auto; scroll: auto; padding: 3px;"
										id="customer_list" class="widget"></div>
								</div>

							</div>
							<div class="modal-footer">

								<button type="submit" class="btn">Submit</button>
							</div>
						</div>
						<!-- /.modal-content -->


					</div>
					<!-- /.modal-dialog -->
				</div>
				<!-- /.modal -->
			</form>



		</div>
	</div>
</div>
<script>
	$(function(){
		$("#order_search_window").modal("show");

		$("body").on("change","#chk_cust_code",function(){
			var cb=this.checked;
			if(cb==true){
				$("#customer_list").find(".customer").attr("checked",true);
				}else{
					$("#customer_list").find(".customer").attr("checked",false);
					
					}

			});

		$("body").on("click",".agent",function(){
			var count=0;
			var agents="";
			$("#customer_list").html("");
			$(".agent").each(function(){
				var c = this.checked;
					if(c==true){
						count++;
						agents +="'"+$(this).val()+"',";
						}
				});
			if(count>0 && (agents!="" || agents!="'',") ){
				$.ajax({
					url:"include/fnc_ib_planning_and_monthly_delivery_plan.php",
					data:{agent:agents,token:"get_agent_wise_customer"},
					beforeSend:function(){
						$("#customer_list").html('<i class="fa fa-spin fa-spinner"></i> Loading....');
						},
					success:function(result){
						
						$("#customer_list").html(result);
						}
				});
				}

			})
			
			
			  $("#search_status_update_delivery_plan").submit(function (event) {


			var count_a=0;
			var count_c=0;
			$(".agent").each(function(){
				var c = this.checked;
					if(c==true){
						count_a++;
						}
				});

			$(".customer").each(function(){
				var c = this.checked;
					if(c==true){
						count_c++;
						}
				});
			if(count_a<1 || count_c<1){
				 alert("You must check at least one agent and customer.");
		          event.preventDefault();
				}

			})

		
		});
</script>
<?php
	}
	
	/**
	 * search_status_update_delivery_plan_submit
	 */
	function search_status_update_delivery_plan_submit(){

	$season=$_POST["season"];
	$season_year=$_POST["season_year"];
	$date_type=$_POST["date_type"];
	$date_from=$_POST["date_from"];
	$date_to= $_POST["date_to"];
	$customer=$_POST["customer"];
	$customers="";
	foreach($customer as $cust=>$c){
		$customers.="'".$c."',";
	}
	$customers=rtrim($customers,",");
	
	$SQL="SELECT * FROM tbl_order WHERE order_status=1 AND ord_season='$season' AND ord_season_year='$season_year'
		 AND $date_type BETWEEN '$date_from' AND '$date_to' AND cust_code in($customers) ";
	
	$r=odbc_exec($this->conn_db,$SQL);
	
	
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
			<h4>UPDATE ORDER STATUS FOR VELIVERY PLAN</h4>
		</div>
		<div class="container-fluid">
			<form method="POST" action="home_ib.php"
				id="form_order_status_update_for_delivery">
				<input type="hidden" name="sql"
					value="form_order_status_update_for_delivery_submit"> <input
					type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>" />

				<div class="row">

					<div class="col-md-5 table-responsive"
						style="display: inline-block" id="uploaded_data">

						<div class="panel panel-default">

							<div class="panel-body">

								<table width=100%>
									<tr>
										<td><span class="label">LABEL SOURCE</span> <select
											name="label_source" class="form-control">
												<option>IMPORT</option>
												<option>CUSTOMER</option>
												<option>LOCAL</option>
										</select></td>
										<td><span class="label">AVAILABILITY</span> <select
											name="label_availability" class="form-control">
												<option>RECEIVED</option>
												<option>NOT RECEIVED</option>
												<option>ORDERED</option>
										</select></td>
									</tr>
									<tr>
										<td colspan=2><span class="label">LABEL REMARKS</span> <textarea
												rows="2" cols="2" name="label_remarks" class="form-control"></textarea>
										</td>
									</tr>
									<tr>
										<td colspan=2><span class="label">PRODUCTION REMARKS</span> <textarea
												rows="2" cols="2" name="production_remarks"
												class="form-control"></textarea></td>
									</tr>
									<tr>
										<td><span class="label">INSPECTION DATE</span> <input
											type="text" name="inspection_date"
											class="form-control datepicker"></td>
										<td><span class="label">INSPECTION BOOKING STATUS</span> <select
											name="insp_booking_status" class="form-control">
												<option>YES</option>
												<option>NO</option>
												<option>N/A</option>
										</select></td>

									</tr>
									<tr>

										<td><span class="label">PAYMENT TYPE</span> <select
											name="payment_type" class="form-control">

												<option value="LC AT SIGHT">LC AT SIGHT</option>
												<option value="CAD AT SIGHT">CAD AT SIGHT</option>
												<option value="LC  60 DAYS AFTER B/L DATE">LC 60 DAYS AFTER
													B/L DATE</option>
												<option value="LC 30 Days  AFTER B/L DATE">LC 30 Days AFTER
													B/L DATE</option>
												<option value="T.T Payment">T.T Payment</option>
												<option value="LC OR CAD AT SIGHT">LC OR CAD AT SIGHT</option>
												<option value="LC AT SIGHT 75 DAYS AFTER B/L DATE">LC AT
													SIGHT 75 DAYS AFTER B/L DATE</option>


										</select></td>
										<td><span class="label">PAYMENT STATUS</span> <select
											name="payment_status" class="form-control">
												<option>RECEIVED</option>
												<option>NOT RECEIVED</option>
												<option>N/A</option>
										</select></td>

									</tr>

									<tr>
										<td colspan=2><span class="label">PAYMENT REMARKS</span> <textarea
												rows="2" cols="2" name="payment_remarks"
												class="form-control"></textarea></td>
									</tr>
									<tr>
										<td colspan=2><span class="label">SHIPMENT REMARKS</span> <textarea
												rows="2" cols="2" name="shipment_remarks"
												class="form-control"></textarea></td>
									</tr>
								</table>

							</div>
						</div>

					</div>

					<div class="col-md-7 table-responsive"
						style="display: inline-block" id="uploaded_data">

						<div class="panel panel-default">
							<div class="panel-heading">

								<button class="btn" type="submit">Update</button>
								</span>
							</div>
							<div class="panel-body">
								<table class="table table-condensed table-bordered ">
									<thead>
										<tr>
											<th><input type="checkbox" class="chkall" checked>Order ID</th>
											<th>Shop Order No</th>
											<th>Customer</th>
											<th>Apex Sales Part</th>
											<th>Last</th>
										</tr>
									</thead>
									<tbody>
								<?php 
									while (odbc_fetch_row($r)){
										$order_id=odbc_result($r, "order_id");
										$shop_order_no=odbc_result($r, "shop_order_no");
										$cust_name=odbc_result($r, "cust_name");
										$apex_sales_part=odbc_result($r, "apex_sales_part");
										$last=odbc_result($r, "last");
								
										echo '<tr>
											 <td><input type="checkbox" class="order_id" checked name="order_id[]" value="'.$order_id.'">'.$order_id.'</td>
												<td>'.$shop_order_no.'</td>
											<td>'.$cust_name.'</td>
											<td>'.$apex_sales_part.'</td>
											<td>'.$last.'</td>
											
											</tr>';
										
									}
								
								?>
								</tbody>

								</table>
							</div>
						</div>

					</div>
				</div>
			</form>
		</div>
	</div>
</div>
<
<script>
<!--
$(function(){

	$("body").on("change",".chkall",function(){
		var cb=this.checked;
		if(cb==true){
			$(".order_id").attr("checked",true);
			}else{
				$(".order_id").attr("checked",false);
				
				}

		});


    $("#form_order_status_update_for_delivery").submit(function (event) {

        var r = confirm("Do you want to Update?");
        if (r == true) {
        	checked = $("input[type=checkbox]:checked").length;

	        if(!checked) {
	          alert("Please check at least one order.");
	          event.preventDefault();
	          return false;
	        }
            
        }

    });

	

	
});
//-->
</script>
<?php 
	}
	
	function form_order_status_update_for_delivery_submit(){
		
		
		
		$user_id = $_SESSION ['SESS_MEMBER_ID'];
		
		if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		message ( $msg );
		return false;
		endif;
		
		$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
		$Return = odbc_autocommit ( $this->conn_db, FALSE );
		
		$label_source=$_POST["label_source"];
		$label_availability=$_POST["label_availability"];
		$label_remarks=$_POST["label_remarks"];
		$production_remarks=$_POST["production_remarks"];
		$inspection_date=$_POST["inspection_date"];
		$insp_booking_status=$_POST["insp_booking_status"];
		$payment_type=$_POST["payment_type"];
		$payment_status=$_POST["payment_status"];
		$payment_remarks=$_POST["payment_remarks"];
		$shipment_remarks=$_POST["shipment_remarks"];
		$update_date=date('Y-m-d H:i:s');
		
		$orders="";
		$values="";
		if (isset ( $_POST ['order_id'] )) {
			foreach ( $_POST ['order_id'] as $k => $order_id ) {
				$orders.= $order_id.",";
				$values.="('$order_id','$label_source','$label_availability','$label_remarks','$production_remarks',
					'$inspection_date','$insp_booking_status','$payment_type','$payment_status', '$payment_remarks','$shipment_remarks',
					'$user_id','$update_date'),";
			}
			
			$orders=rtrim($orders,",");
			$values=rtrim($values,",");
			
			//Take a backup in history table
			odbc_exec($this->conn_db, "INSERT INTO tbl_order_status_for_delivery_plan_history SELECT * FROM tbl_order_status_for_delivery_plan WHERE order_id in($orders) ");
			//Delete previous data
			odbc_exec($this->conn_db, "DELETE FROM tbl_order_status_for_delivery_plan WHERE order_id in($orders)");
			
			$query="INSERT INTO [tbl_order_status_for_delivery_plan]
		           ([order_id]
		           ,[label_source]
		           ,[label_availability]
		           ,[label_remarks]
		           ,[production_remarks]
		           ,[inspection_date]
		           ,[insp_booking_status]
		           ,[payment_type]
		           ,[payment_status]
		           ,[payment_remarks]
		           ,[shipment_remarks]
		           ,[update_by]
		           ,[udpate_date])
				 VALUES $values";
			odbc_exec($this->conn_db, $query);
			
			
		}
		
		if (! odbc_error ()) {
			odbc_commit ( $this->conn_db );
			echo '<script language="javascript">	alert("Update Successfully complete");	</script>';
		} else
			odbc_rollback ( $this->conn_db );
			
			odbc_close ( $this->conn_db );
	}
	
	
	/**
	 * Order Delivery Planning Report
	 */
	
	function order_delivery_planning_report(){
		echo "abid";
		?>

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt=""
				src="images/dashboard24x24.png" title="Dashboard"></a></li>

		<li><div style="color: #ACACAC; text-align: center;" id="loading">
				<img src="images/loading_transparent.gif"><br /> loading..
			</div></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<h4>Order Delivery Planning Report</h4>
		</div>
		<div class="container-fluid">
			<form method="post" action="home_ib.php"
				id="order_delivery_planning_report">
				<input type="hidden" name="sql"
					value="order_delivery_planning_report_submit">

				<div class="modal fade bs-example-modal-sm" tabindex="-1"
					role="dialog" id="order_search_window" style="display: none;">
					<div class="modal-dialog" role="dialog">


						<div class="modal-content"">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal"
									aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
								<h4 class="modal-title">Search For Order Delivery Planning
									Report</h4>
							</div>
							<div class="modal-body row">

								<div class="col-md-6">
									<table width="100%">
										<tr>
											<th>SEASON</th>
											<td><select name="season" class="choose_select">
													<option>AW</option>
													<option>SS</option>
											</select> <select name="season_year" class="choose_select">
												<?php
		for($y = date ( "y" ) + 1; $y >= 14; $y --) {
			echo '<option>' . $y . '</option>';
		}
		?>
											</select></td>
										</tr>
										<tr>
											<th>DATE TYPE</th>
											<td><select style="width: 120px;" name="date_type">
													<option value="cd_date">CD DATE</option>
													<option value="pd_date">PD DATE</option>
											</select></td>
										</tr>
										<tr>
											<th>DATE RANGE</th>
											<td><input type="text" name="date_from" class="datepicker"
												style="width: 120px;" required /> <input type="text"
												name="date_to" class="datepicker" style="width: 120px;"
												required /></td>
										</tr>
										<tr>
											<th>AGENT</th>
											<td>
											<?php
		$user_id = $_SESSION ["SESS_MEMBER_ID"];
		$r = odbc_exec ( $this->conn_db, "SELECT DISTINCT c.agent_responsible FROM tbl_customer c,tbl_customer_access a WHERE a.cust_code=c.cust_code and a.user_id='$user_id'" );
		$i = 0;
		while ( odbc_fetch_row ( $r ) ) {
			echo '<input type="checkbox" class="agent" name="agent_' . $i . '" value="' . odbc_result ( $r, "agent_responsible" ) . '"><span class="badge">' . odbc_result ( $r, 1 ) . '</span><br/>';
			$i ++;
		}
		?>
											
											</td>
										</tr>

									</table>
								</div>
								<div class="col-md-6">
									<p class="text-center">
										<input type="checkbox" name="chk_cust_code" id="chk_cust_code"
											checked><strong>CUSTOMER</strong>
									</p>
									<div
										style="height: 150px; overflow: auto; scroll: auto; padding: 3px;"
										id="customer_list" class="widget"></div>
								</div>

							</div>
							<div class="modal-footer">

								<button type="submit" class="btn">Submit</button>
							</div>
						</div>
						<!-- /.modal-content -->


					</div>
					<!-- /.modal-dialog -->
				</div>
				<!-- /.modal -->
			</form>



		</div>
	</div>
</div>
<script>
	$(function(){
		$("#order_search_window").modal("show");

		$("body").on("change","#chk_cust_code",function(){
			var cb=this.checked;
			if(cb==true){
				$("#customer_list").find(".customer").attr("checked",true);
				}else{
					$("#customer_list").find(".customer").attr("checked",false);
					
					}

			});

		$("body").on("click",".agent",function(){
			var count=0;
			var agents="";
			$("#customer_list").html("");
			$(".agent").each(function(){
				var c = this.checked;
					if(c==true){
						count++;
						agents +="'"+$(this).val()+"',";
						}
				});
			if(count>0 && (agents!="" || agents!="'',") ){
				$.ajax({
					url:"include/fnc_ib_planning_and_monthly_delivery_plan.php",
					data:{agent:agents,token:"get_agent_wise_customer"},
					beforeSend:function(){
						$("#customer_list").html('<i class="fa fa-spin fa-spinner"></i> Loading....');
						},
					success:function(result){
						
						$("#customer_list").html(result);
						}
				});
				}

			})
			
			
			  $("#order_delivery_planning_report").submit(function (event) {


			var count_a=0;
			var count_c=0;
			$(".agent").each(function(){
				var c = this.checked;
					if(c==true){
						count_a++;
						}
				});

			$(".customer").each(function(){
				var c = this.checked;
					if(c==true){
						count_c++;
						}
				});
			if(count_a<1 || count_c<1){
				 alert("You must check at least one agent and customer.");
		          event.preventDefault();
				}

			})

		
		});
</script>
<?php
	}
		
		
		
		
	function order_delivery_planning_report_submit(){
		
		$season=$_POST["season"];
		$season_year=$_POST["season_year"];
		$date_type=$_POST["date_type"];
		$date_from=$_POST["date_from"];
		$date_to= $_POST["date_to"];
		$customer=$_POST["customer"];
		$customers="";
		foreach($customer as $cust=>$c){
			$customers.="'".$c."',";
		}
		$customers=rtrim($customers,",");
			
			$title = '';
			
 	$SQL = "SELECT      p.[label_source]
      , p.[label_availability]
      , p.[label_remarks]
      , p.[production_remarks]
      , p.[inspection_date]
      , p.[insp_booking_status]
      , p.[payment_type]
      , p.[payment_status]
      , p.[payment_remarks]
      , p.[shipment_remarks]
      , p.[update_by]
      , p.[udpate_date]
      , dbo.get_test_result(o.order_id) RESULT
      , dbo.get_test_result_date(o.order_id) result_date
      , dbo.get_test_result_due_date(o.order_id) TRF_RESULT_DUE_DATE 
      ,o.order_id, [cust_code],[cust_name],[cust_po_no],[po_ref_no],[order_receive_date],[cd_date]
      ,[cwd_date],[SHOP_ORDER_NO], ord_season+cast(ord_season_year as nvarchar(10)) as SEASON
					 		,[work_status],[confirm_status],[order_type],[Priority],[cust_item_no]
      ,[apex_sales_part],[old_apex_aritcle],[last],[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4]
      ,[upper_leather_5],[socks],[lining],[lining2],[outsole_article],[pre_shop_order_ref],[apex_code],[PI_no]
      ,[agent_responsible],[im_status],[order_status],[totalqty],[price],[currency],[update_status]
      ,[remarks],[user_id],[entry_date],[rd_date],[rd_sys_update],[update_date],[pd_date],[rd_date],[cust_po_date],[sample_order_no]
       ,[shipment_mode],[rd_remarks]
		FROM tbl_order o
		LEFT OUTER JOIN tbl_order_status_for_delivery_plan p ON o.order_id=p.order_id 
		
			WHERE order_status=1 AND ord_season='$season' AND ord_season_year='$season_year'
		AND $date_type BETWEEN '$date_from' AND '$date_to' AND cust_code in($customers) 
	";
			
			$SQL .= "ORDER BY agent_responsible,cust_code, pd_date";
			
			$rs2 = odbc_exec ( $this->conn_db, $SQL );
			
			$rs_oms = odbc_exec ( $this->conn_db, $SQL );
			if ($rs_oms) {
				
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
		<div class="container-fluid">
			<div class="row-fluid">

				<div class="widget">
					<div class="widget-title">
						<div class="row">
							<div class="col-sm-8">
								<h3>ORDER STATUS FOR DELIVERY PLAN</h3>
								<h3></h3>
								<h4><?php echo $title; ?></h4>
							</div>
							<div class="col-sm-4">
								<div class="pull-right">

									<span class="label label-primary">Export : </span> <a
										href="write_excel_from_html_table.php" target="_blank">Html to
										Excel</a> <a href="#"
										class='export_table_to_csv btn btn-primary'><i
										class="fa fa-file-excel-o fa-2x " title="Export to CSV"></i></a>

								</div>
							</div>
						</div>

					</div>

					<div class="padded table-responsive">
						<div id="processed_result">
							<h3>
								<i class="fa fa-spinner fa-spin"></i> Loading. Please wait...
							</h3>
						</div>
					
							
							<?php
		
		$table_data = "";
		
		$table_data .= '<table class="table table-bordered	 table-condensed " id="inv_with_ship_table">
							<thead >';
		
		$rs = odbc_exec ( $this->conn_db, $SQL );
		
		$i = 0;
		$j = 0;
		
		$shop_order_no0 = '';
		
		while ( odbc_fetch_row ( $rs ) ) {
			$s_o_n = odbc_result ( $rs, 'SHOP_ORDER_NO' );
			if (! empty ( $s_o_n ))
				${'shop_order_no' . $j} .= "','" . $s_o_n;
			
			if (($i % 999) == 0) {
				$j ++;
				${'shop_order_no' . $j} = '';
			}
			$i ++;
		}
		
		$k = 0;
		$ifs_array = array ();
		
		
			
			while ( $k <= $j ) {
				
				$shop_order_no = substr ( ${'shop_order_no' . $k}, 3 );
				
				$Query = "select S.ORDER_NO SHOP_ORDER_NO,
			S.PART_NO Article, ifsapp.Inventory_Part_API.Get_Description(s.Contract,s.Part_No) Article_Desc,
			 COU.INVOICED_QTY INVOICED_QTY,
			to_char(COH.PRINT_DATE,'dd-Mon-yyyy') INVOICE_DATE,
			sh.SHIPMENT_ID,SH.APEX_INV_NO,
			to_char(sh.BL_AWB_DATE,'dd-Mon-yyyy') BL_AWB_DATE , COH.INVOICE_NO,
			to_char(sh.EX_FACTORY_DATE,'dd-Mon-yyyy') EX_FACTORY_DATE,
			 SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END)
			Upper_cutting,
			  SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)
			Upper_Sewing,
			 SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END)
			Socks_Sewing,
			  SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END)
			Lasting
			  FROM   ifsapp.SHOP_ORD s left outer join
			ifsapp.CUSTOMER_ORDER_INV_ITEM_UIV cou on  s.ORDER_NO=cou.ORDER_NO  
			and  cou.charge_seq_no is null and  cou.rma_charge_no is null
			  left outer join  ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV coh on COU.INVOICE_ID
			=coh.INVOICE_ID left outer join ifsapp.SHIPMENT sh   on
			sh.SHIPMENT_ID=coh.SHIPMENT_ID
			  left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod on s.ORDER_NO=sod.ORDER_NO 
			  where  s.Contract='UNIT1' AND
			   s.ORDER_NO in('$shop_order_no')
			 group by S.ORDER_NO, S.PART_NO ,s.Contract,sh.SHIPMENT_ID,SH.APEX_INV_NO
			 ,sh.BL_AWB_DATE,'dd-Mon-yyyy' , COH.INVOICE_NO, COH.PRINT_DATE, COU.INVOICED_QTY, sh.EX_FACTORY_DATE
 ";
				
				$ts = odbc_exec ( $this->conn_ifs, $Query );
				
				$k ++;
				
				${'ifs_array' . $k} = array ();
				${'ifs_array' . $k} = fetch2DArray ( $ts );
				
				if (! empty ( ${'ifs_array' . $k} )) {
					$ifs_array = array_merge ( $ifs_array, ${'ifs_array' . $k} );
				}
			}
			
			$array2 = $ifs_array;
			
			$rs2 = odbc_exec ( $this->conn_db, $SQL );
			$array1 = fetch2DArray ( $rs2 );
			
			
			$shop = '';
			$table_data .= '
								<tr>

									<th>Agent</th>
									<th>Customer</th>
									<th>Apex Code</th>
									<th>PO Ref No</th>
									
									<th>Cust. Item</th>
									<th>Cust. PO No</th>
									
									<th>Order ID</th>
									<th>Shop Order No</th>
									<th>Season</th>
									<th>Article</th>
									<th>Last</th>
									
									<th>Upper</th>
									<th>Lining</th>
									<th>Lining 2</th>
									<th>Sock</th>
									<th>Outsole</th>
									
									<th>Shipment Mode</th>
									<th>Price</th>
									<th>PO Date</th>
									<th>CD Date</th>
									<th>PD Date</th>
									<th>RD Date</th>

									
									<th class="alert-warning">Order Qty</th>
									<th class="alert-info">Cutting</th>
									<th class="alert-info">Sewing</th>
									<th class="alert-info">Lasting</th>
									<th class="alert-success">Invoice No</th>
									<th class="alert-success">Invoice Date</th>
									<th class="alert-success">Ex. Fac. Date</th>
									<th class="alert-success">BL Date</th>
									<th class="alert-success">Invoice Qty</th>

									<th>LABEL SOURCE</th>
									<th>LABEL AVAILABILITY</th>
									<th>LABEL REMARKS</th>
									<th>PRODUCTION REMARKS</th>
									<th>INSPECTION DATE</th>
									<th>INSP BOOKING STATUS</th>
									<th>PAYMENT TYPE</th>
									<th>PAYMENT STATUS</th>
									<th>PAYMENT REMARKS</th>
									<th>SHIPMENT REMARKS</th>

									<th>RD REMARKS</th>
									<th>TEST STATUS</th>
									<th>RESULT DATE</th>
									<th>EXP. RESULT DATE</th>
	
				




									
								</tr>
							</thead>
							<tbody>';
			$i = 0;
			$shop_order_val = "";
			if (! empty ( $array1 )) {
				$rows = count ( $array1 );
				foreach ( $array1 as $key => $value ) {
					
					$shop = $value ['SHOP_ORDER_NO'];
					$i ++;
					
					$nResults = filter_by_value ( $array2, 'SHOP_ORDER_NO', $shop );
					
					$vorder_id = $value ["ORDER_ID"];
					$vSEASON = $value ["SEASON"];
					$vcust_name = $value ["CUST_NAME"];
					$vAPEX_CODE = $value ["APEX_CODE"];
					$vPO_REF_NO = $value ["PO_REF_NO"];
					$vagent_responsible = $value ["AGENT_RESPONSIBLE"];
					$vapex_sales_part = $value ["APEX_SALES_PART"];
					$vcust_item_no = $value ["CUST_ITEM_NO"];
					$vcust_po_no = $value ["CUST_PO_NO"];
					
					$vlast = $value ["LAST"];
					$vupper_leather_1 = $value ["UPPER_LEATHER_1"];
					$vlining = $value ["LINING"];
					$vlining2 = $value ["LINING2"];
					$vsocks = $value ["SOCKS"];
					$voutsole_article = $value ["OUTSOLE_ARTICLE"];
					$vprice = $value ["PRICE"];
					
					$vshipment_mode = $value ["SHIPMENT_MODE"];
					
					$po_date = $value ["CUST_PO_DATE"];
					$cd_date = $value ["CD_DATE"];
					$pd_date = $value ["PD_DATE"];
					$rd_date = $value ["RD_DATE"];
					
					$LABEL_SOURCE= $value["LABEL_SOURCE"] ;
					$LABEL_AVAILABILITY=$value["LABEL_AVAILABILITY"] ;
					$LABEL_REMARKS=$value["LABEL_REMARKS"] ;
					$PRODUCTION_REMARKS=$value["PRODUCTION_REMARKS"] ;
					$INSPECTION_DATE=$value["INSPECTION_DATE"] ;
					$INSP_BOOKING_STATUS=$value["INSP_BOOKING_STATUS"] ;
					$PAYMENT_TYPE=$value["PAYMENT_TYPE"] ;
					$PAYMENT_STATUS=$value["PAYMENT_STATUS"] ;
					$PAYMENT_REMARKS=$value["PAYMENT_REMARKS"] ;
					$SHIPMENT_REMARKS=$value["SHIPMENT_REMARKS"] ;

						$RD_REMARKS=$value["RD_REMARKS"] ;
					$TEST_STATUS=$value["RESULT"] ;
					$RESULT_DUE_DATE=$value["TRF_RESULT_DUE_DATE"] ;
					$RESULT_DATE=$value["RESULT_DATE"] ;
					
					
					
					if (date ( 'd-M-Y', strtotime ( $po_date ) ) == '01-Jan-1970') {
						$vpo_date = '';
					} else {
						$vpo_date = date ( 'd-M-Y', strtotime ( $po_date ) );
					}
					if (date ( 'd-M-Y', strtotime ( $cd_date ) ) == '01-Jan-1970') {
						$vcd_date = '';
					} else {
						$vcd_date = date ( 'd-M-Y', strtotime ( $cd_date ) );
					}
					if (date ( 'd-M-Y', strtotime ( $pd_date ) ) == '01-Jan-1970') {
						$vpd_date = '';
					} else {
						$vpd_date = date ( 'd-M-Y', strtotime ( $pd_date ) );
					}
					if (date ( 'd-M-Y', strtotime ( $rd_date ) ) == '01-Jan-1970') {
						$vrd_date = '';
					} else {
						$vrd_date = date ( 'd-M-Y', strtotime ( $rd_date ) );
					}
					
					$vtotalqty = $value ["TOTALQTY"];
					
					if (! empty ( $nResults )) {
						
						foreach ( $nResults as $k => $v ) {
							$table_data .= '<tr>		
											<td>' . $vagent_responsible . '</td>
											
											<td>' . $vcust_name . '</td>
											<td>' . $vAPEX_CODE . '</td>
											<td>' . $vPO_REF_NO . '</td>
											
											<td>' . $vcust_item_no . '</td>
											<td>' . $vcust_po_no . '</td>
											<td>' . $vorder_id . '</td>
											<td>' . $shop . '</td>

											<td>' . $vSEASON . '</td>
											<td>' . $vapex_sales_part . '</td>
											<td>' . $vlast . '</td>
											<td>' . $vupper_leather_1 . '</td>
											<td>' . $vlining . '</td>
											<td>' . $vlining2 . '</td>
											<td>' . $vsocks . '</td>
											<td>' . $voutsole_article . '</td>
											
											<td>' . $vshipment_mode . '</td>
											<td>' . $vprice . '</td>
											<td>' . $vpo_date . '</td>
											<td>' . $vcd_date . '</td>
											<td>' . $vpd_date . '</td>
											<td>' . $vrd_date . '</td>
											<td>' . $vtotalqty . '</td>';
							
							$vtotalqty = 0;
							
							if ($shop_order_val == $shop) {
								$table_data .= '	<td class="alert-info">0</td>
												<td class="alert-info">0</td>
												<td class="alert-info">0</td>';
								$shop_order_val = $shop;
							} else {
								$table_data .= '
												<td class="alert-info">' . $v ["UPPER_CUTTING"] . '</td>
												<td class="alert-info">' . $v ["UPPER_SEWING"] . '</td>
												<td class="alert-info">' . $v ["LASTING"] . '</td>';
								$shop_order_val = $shop;
							}
							
							$table_data .= '	
											<td class="alert-success">' . $v ["APEX_INV_NO"] . '</td>
											<td class="alert-success">' . $v ["INVOICE_DATE"] . '</td>
											<td class="alert-success">' . $v ["EX_FACTORY_DATE"] . '</td>
											<td class="alert-success">' . $v ["BL_AWB_DATE"] . '</td>
											<td class="alert-success">' . $v ["INVOICED_QTY"] . '</td>';
							
							
							
							
								
							$table_data .='<td class="alert-success">' . $LABEL_SOURCE . '</td>
										  <td class="alert-success">' . $LABEL_AVAILABILITY . '</td>
										  <td class="alert-success">' . $LABEL_REMARKS . '</td>
										  <td class="alert-success">' . $PRODUCTION_REMARKS . '</td>
										  <td class="alert-success">' . $INSPECTION_DATE . '</td>
										  <td class="alert-success">' . $INSP_BOOKING_STATUS . '</td>
										  <td class="alert-success">' . $PAYMENT_TYPE . '</td>
										  <td class="alert-success">' . $PAYMENT_STATUS . '</td>
										  <td class="alert-success">' . $PAYMENT_REMARKS . '</td>
										  <td class="alert-success">' . $SHIPMENT_REMARKS . '</td>
										  <td class="alert-success">' . $RD_REMARKS . '</td>
										  <td class="alert-success">' . $TEST_STATUS. '</td>
										  <td class="alert-success">' . $RESULT_DATE . '</td>
										  <td class="alert-success">' . $RESULT_DUE_DATE . '</td>

';
							
							$table_data .= '</tr>';
						}
					} else {
						$table_data .= '<tr>		
										<td>' . $vagent_responsible . '</td>
										
										<td>' . $vcust_name . '</td>
										<td>' . $vAPEX_CODE . '</td>
										<td>' . $vPO_REF_NO . '</td>
										
										<td>' . $vcust_item_no . '</td>
										<td>' . $vcust_po_no . '</td>
										<td>' . $vorder_id . '</td>
										<td>' . $shop . '</td>

										<td>' . $vSEASON . '</td>
										<td>' . $vapex_sales_part . '</td>
										<td>' . $vlast . '</td>
										<td>' . $vupper_leather_1 . '</td>
										<td>' . $vlining . '</td>
										<td>' . $vlining2 . '</td>
										<td>' . $vsocks . '</td>
										<td>' . $voutsole_article . '</td>
										
										<td>' . $vshipment_mode . '</td>
										<td>' . $vprice . '</td>
										<td>' . $vpo_date . '</td>
										<td>' . $vcd_date . '</td>
										<td>' . $vpd_date . '</td>
										<td>' . $vrd_date . '</td>
										<td class="alert-warning">' . $vtotalqty . '</td>';
						
						$table_data .= '
										<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											<td class="alert-danger">0</td>
											
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>
											<td class="alert-danger"></td>';
								
							$table_data .='<td class="alert-success">' . $LABEL_SOURCE . '</td>
										  <td class="alert-success">' . $LABEL_AVAILABILITY . '</td>
										  <td class="alert-success">' . $LABEL_REMARKS . '</td>
										  <td class="alert-success">' . $PRODUCTION_REMARKS . '</td>
										  <td class="alert-success">' . $INSPECTION_DATE . '</td>
										  <td class="alert-success">' . $INSP_BOOKING_STATUS . '</td>
										  <td class="alert-success">' . $PAYMENT_TYPE . '</td>
										  <td class="alert-success">' . $PAYMENT_STATUS . '</td>
										  <td class="alert-success">' . $PAYMENT_REMARKS . '</td>
										  <td class="alert-success">' . $SHIPMENT_REMARKS . '</td>
										  <td class="alert-success">' . $RD_REMARKS . '</td>
										  <td class="alert-success">' . $TEST_STATUS. '</td>
										  <td class="alert-success">' . $RESULT_DATE . '</td>
										  <td class="alert-success">' . $RESULT_DUE_DATE . '</td>

';
						$table_data .= '</tr>';
					}
				}
			} else {
				// $table_data.= '<tr><td>No Result Found</td></tr>';
			}
			$table_data .= '</tbody></table>';
			$table_data = str_replace ( ";", "", $table_data );
			echo $table_data;
			?>
						
						 <script language="javascript">
						
									$(document).ready(function(){
										$.ajax({
											url:"write_excel_from_html_table.php",
											beforeSend:function(){
												$("#processed_result").html('<h3><i class="fa fa-spinner fa-spin fa-2x" ></i> Loading. Please wait...</h3>');
											},
											success:function(result){
												$("#processed_result").html(result);
											}
											
										})
										});

										</script>
										<?php
			echo str_repeat ( ' ', 1024 * 64 );
			flush ();
			$_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'HTML_TABLE'] = $table_data;
		
		
		?>
						
						
							</div>
				</div>
<?php 
			}
		?>
		
		<script>
	
	$(function(){
 function exportTableToCSV($table, filename) {
                var $headers = $table.find('tr:has(th)')
                    ,$rows = $table.find('tr:has(td)')
                    // Temporary delimiter characters unlikely to be typed by keyboard
                    // This is to avoid accidentally splitting the actual contents
                    ,tmpColDelim = String.fromCharCode(11) // vertical tab character
                    ,tmpRowDelim = String.fromCharCode(0) // null character
                    // actual delimiter characters for CSV format
                    ,colDelim = '","'
                    ,rowDelim = '"\r\n"';
                    // Grab text from table into CSV formatted string
                    var csv = '"';
                    csv += formatRows($headers.map(grabRow));
                    csv += rowDelim;
                    csv += formatRows($rows.map(grabRow)) + '"';
                    // Data URI
					console.log(csv);
                    //var csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);
                    var csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);
                $(this)
                    .attr({
                    'download': filename
                        ,'href': csvData
                        //,'target' : '_blank' //if you want it to open in a new window
                });
                //------------------------------------------------------------
                // Helper Functions 
                //------------------------------------------------------------
                // Format the output so it has the appropriate delimiters
                function formatRows(rows){
                    return rows.get().join(tmpRowDelim)
                        .split(tmpRowDelim).join(rowDelim)
                        .split(tmpColDelim).join(colDelim);
                }
                // Grab and format a row from the table
                function grabRow(i,row){
                     
                    var $row = $(row);
                    //for some reason $cols = $row.find('td') || $row.find('th') won't work...
                    var $cols = $row.find('td'); 
                    if(!$cols.length) $cols = $row.find('th');  
                    return $cols.map(grabCol)
                                .get().join(tmpColDelim);
                }
                // Grab and format a column from the table 
                function grabCol(j,col){
                    var $col = $(col),
                        $text = $col.text();
                    return $text.replace('"', '""'); // escape double quotes
                }
            }
            // This must be a hyperlink
            $(".export_table_to_csv").click(function (event) {
                // var outputFile = 'export'
                var outputFile = window.prompt("What do you want to name your output file..") || 'export';
                outputFile = outputFile.replace('.csv','') + '.csv'
                 
                // CSV
                exportTableToCSV.apply(this, [$('.table-responsive>table'), outputFile]);
                
                // IF CSV, don't do event.preventDefault() or return false
                // We actually need this to be a typical hyperlink
            });

	});

</script>
		
		<?php 
	}
}

?>
	
				<style type="text/css">
.fade-scale {
	transform: scale(0);
	opacity: 0;
	-webkit-transition: all .25s linear;
	-o-transition: all .25s linear;
	transition: all .25s linear;
}

.fade-scale.in {
	opacity: 1;
	transform: scale(1);
}
</style>