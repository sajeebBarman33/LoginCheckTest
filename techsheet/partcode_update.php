

<?php


if(isset($_GET['token']) && $_GET['token']="partno_chk_in_oms" && isset($_GET['partno']) && $_GET['partno']!=''){
	include('../admin/connection.php');
	$partno=trim($_GET['partno']);

	$sql="SELECT * FROM MATERIAL_LIST WHERE PART_NO='$partno'";
	$rs=odbc_exec($conn_db,$sql);
	echo $count=odbc_num_rows($rs);

exit;
}


if(isset($_GET['token']) && $_GET['token']="get_part_code" && isset($_GET['part_no']) && $_GET['part_no']!=''){

include('../admin/connection.php');
include('../include/function_common.php');
$partno=trim($_GET['part_no']);
 $ifsSQL="SELECT  IP.PART_NO, IP.DESCRIPTION, IP.UNIT_MEAS
    FROM ifsapp.inventory_part IP
	WHERE  CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG')
	AND IP.PART_NO='$partno';
	";


	
	$ifs_rs3=odbc_exec($conn_ifs,$ifsSQL);
	

	$total=best_odbc_num_rows($ifs_rs3);
	$result=array();
	$ifs_rs2=odbc_exec($conn_ifs,$ifsSQL);
	if($total>0){
		$result['CUONT']=1;
		$result['PART_NO']=str_replace ("'","",odbc_result($ifs_rs2,"PART_NO"));
		$result['DESCRIPTION']=str_replace ("'","", odbc_result($ifs_rs2,"DESCRIPTION"));
	    $result['UNIT_MEAS']=odbc_result($ifs_rs2,"UNIT_MEAS");
		
	}else{
		$result['CUONT']=0;
	}
	
	//header('Content-Type: application/json');
	//	var_dump( json_encode($result));
	//	return json_encode($result);
	

	$json  = json_encode($result);
echo $json;
return $json;


exit;
}


function partcode_update(){

	?>
		<div class="sidebar">
			<ul>
				<li><a></a></li>
			</ul>
		</div>

		<div class="main-area">
			<div class="content-table">
			<form method="POST" action="techsheet.php">
				<input type="hidden" name="sql" value="partcode_update_submit">

				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		

				<div class="row-fluid">
					<div class="col-md-4">
						<div class="widget">
							<div class="widget-title">
							Part Code Pull From IFS

						
							</div>
							<div class="padded">
								<table width=100%>
								<tr>
									<td>
										<label> PART NO </label>
									</td>
									<td>
										<input type="text" name="partno" id="partno" required class="form-control input-medium">
								</td>
								</tr>
								<tr>
									<td>
									<label> DESCRIPTION </label>
								</td>
									<td>
									<input type="text" name="DESCRIPTION" id="DESCRIPTION" required class="form-control">
								</td>
								</tr>
								<tr>
									<td>
									<label> UNIT </label>
									</td><td>
								<input type="text" name="UNIT" id="UNIT" required class="form-control input-small">
								</td>
								</tr>
							</table>
							</div>
							<div class="panel-footer">
							<button type="submit" class="btn btn-default" id="btn_submit">Add</button>
							</div>
					</div>
				</div>
			</div>
			</form>
		</div>

		<script>
			$(function(){

				var part_in_oms="";


				$("body").on("blur","#partno",function(){
					var partno=$(this).val();
					

					if(partno!=''){
						$.ajax({
						url:"techsheet/partcode_update.php",
						data: {token:"partno_chk_in_oms",partno:partno},
						success:function(data){


							part_in_oms= data.trim();
							
							

							if(part_in_oms==1){
								alert( "This Part No is already available in OMS");
								$("#btn_submit").attr("disabled", true);
							}else{
								$("#btn_submit").removeAttr("disabled");
								
								
							}
							
							
						}
					})

					
		$.ajax({
						url:"techsheet/partcode_update.php",
						data: {token:"get_part_code",part_no:partno},
						dataType:'json',
						success:function(data){
							console.log(data);
							if(data.CUONT==1){
									console.log(data.PART_NO);
									$('#partno').val(data.PART_NO);
									$('#DESCRIPTION').val(data.DESCRIPTION);
									$('#UNIT').val(data.UNIT_MEAS);

									$("#btn_submit").removeAttr("disabled");						
								}else{
									alert('This is not a valid Part code');
									$("#btn_submit").attr("disabled", true);
									$('#DESCRIPTION').val("");
									$('#UNIT').val("");
								}
							}
						})					

					}//end if
					
			
				});

			});
		</script>
	<?php
}


function partcode_update_submit(){

	include('admin/connection.php');


	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	

	$prev_order_id=ReturnFieldValue("[tbl_serial_manage]","","order_id");
	

	$Return = odbc_autocommit($conn_db, FALSE);
	

	$PART_NO=trim(str_replace ("'","",$_POST['partno']));
	$DESCRIPTION=str_replace ("'","", $_POST['DESCRIPTION']);
    $UNIT_MEAS= $_POST['UNIT'];
	
	if(SeekRecord("MATERIAL_LIST","PART_NO='$PART_NO'")==false){
		$sql="INSERT INTO MATERIAL_LIST (PART_NO, DESCRIPTION, UNIT_MEAS) VALUES ('$PART_NO', '$DESCRIPTION', '$UNIT_MEAS')";
		odbc_exec($conn_db,$sql);
	}


	if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Part code  Save Successfully");	</script>';
		
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);


}

?>