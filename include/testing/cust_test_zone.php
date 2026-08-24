<?php

if(isset($_GET['token']) and $_GET['token']=='test_zone_check'){
	
	include('../../admin/connection.php');
	$zone=trim($_GET['zone']);
	$cust=trim($_GET['cust']);
	$sql="SELECT * FROM [tbl_test_zone] WHERE zone='$zone' and cust_code='$cust'";
	$rs=odbc_exec($conn_db,$sql);
	if(odbc_num_rows($rs)>0){
		echo "1";
	}else{
		echo "0";
	}
	exit;
}

function test_zone_entry(){
	
	?>
	<form method="post" action="home_testing.php">
	<input type="hidden" id="sql" name="sql" value="test_zone_entry_submit">
		<input type="hidden" name="action" value="Save">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	
	<div class="sidebar">
	
		<ul>
			
			<li><a></a></li>
		
		</ul>
	</div>
	
	<div class="main-area">
		<div class="content">
		<div class="row-fluid">
			<div class="col-md-4">
			<div class="panel panel-default">
				<div class="panel-heading">
					CUSTOMER WISE ZONE ENTRY FORM
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-3">
							CUSTOMER
						</div>
						<div class="col-md-9">
							<select id="cust_code" name="cust_code" class="form-control" >
								<?php
									include('admin/connection.php');
									$sql="SELECT * FROM TBL_CUSTOMER order by cust_name";
									$rs=ODBC_EXEC($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '<option value="'.odbc_result($rs,"cust_code").'">'.odbc_result($rs,"cust_name").'</option>';
									}
								?>
							</select>
						</div>
						
						<div class="col-md-3">
							ZONE
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="zone" id="zone" class="form-control" >
								
						</div>
						<div class="col-md-3">
							TEST PACKAGE
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="test_package" id="test_package" class="form-control" >
								
						</div>
					</div>
					
					<span id="msg" class="badge badge-warning"></span>
				</div>
				<div class="panel-footer">
				
					<Button type="Submit" class="btn btn-success" id="Save" disabled >Save</button>
				</div>
			</div>
		</div>
		
		<?php
			cust_test_zone_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#zone", function(){
				var zone=$(this).val();
				var cust=$('#cust_code').val();
				
				$.ajax({
					url:"include/testing/cust_test_zone.php",
					type:"GET",
					data:{token:"test_zone_check",zone:zone,cust:cust},
					success:function(result){
						
						if(result==1){
							$("#msg").html("Socks Label "+ zone + " already exists");
							$('#Save').attr('disabled',true);
						}else{
							$('#Save').attr('disabled',false);
							$("#msg").html('');
						}
					}
				});
			});
			
		});
	</SCRIPT>
	
	<?php

}


function cust_test_zone_list(){
	
	?>
			<div class="row-fluid">
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h5>CUSTOMER TEST ZONE LIST</h5>
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
						<thead>
							<tr>
								<td>CUSTOMER CODE</th>
								<td>NAME</th>
								<td>ZONE</th>
								<td>TEST PACKAGE</td>
								<td>Edit</th>
							</tr>
						</thead>
						<tbody>
							<?php
								require('admin/connection.php');
									$sql="SELECT * FROM [tbl_testing_zone]";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '
											<tr>
												<td>'.odbc_result($rs,"cust_code").'</td>
												<td>'.odbc_result($rs,"cust_name").'</td>
												<td>'.odbc_result($rs,"zone").'</td>
												<td>'.odbc_result($rs,"test_package").'</td>										
												<td><a href=home_testing.php?m=cust_test_zone_edit&id='.odbc_result($rs,"sl").' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
											</tr> 
										';
										
									}
							?>
						</tbody>
						
						</table>
					</div>
				</div>
			</div>
		</div>
		
		
		
	<?php
}



function cust_test_zone_edit($sl){
	
	require('admin/connection.php');
	$sql="SELECT * FROM tbl_testing_zone	where sl=$sl";
	$rs=odbc_exec($conn_db,$sql);
	$cust_code=odbc_result($rs,'cust_code');
	$zone=odbc_result($rs,'zone');
	$test_package=odbc_result($rs,'test_package');
	
	?>
	<form method="post" action="home_testing.php">
	
	<input type="hidden" id="sql" name="sql" value="test_zone_edit_submit">
		<input type="hidden" name="sl" value="<?php echo $sl;?>">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	
	<div class="sidebar">
	
		<ul>
			
			<li><a></a></li>
		
		</ul>
	</div>
	
	<div class="main-area">
		<div class="content">
		<div class="row-fluid">
			<div class="col-md-4">
			<div class="panel panel-default">
				<div class="panel-heading">
					CUSTOMER ZONE EDIT FORM
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-3">
							CUSTOMER
						</div>
						<div class="col-md-9">
							<select name="cust_code" id="cust_code" class="form-control" >
								<?php
									include('admin/connection.php');
									$sql="SELECT * FROM TBL_CUSTOMER order by cust_name";
									$rs=ODBC_EXEC($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '<option value="'.odbc_result($rs,"cust_code").'" '.(odbc_result($rs,"cust_code")==$cust_code? "SELECTED": "")  .'>'.odbc_result($rs,"cust_name").'</option>';
									}
								?>
							</select>
						</div>
						
						<div class="col-md-3">
							ZONE
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="zone" id="zone" class="form-control" value="<?php echo $zone; ?>">
								
						</div>

						<div class="col-md-3">
							TEST PACKAGE 
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="test_package" id="test_package" class="form-control" value="<?php echo $test_package; ?>">
								
						</div>
					</div>
					
					<span id="msg" class="badge badge-warning"></span>
				</div>
				<div class="panel-footer">
				
					<Button type="Submit" class="btn btn-success" id="Save" disabled >Save Change</button>
				</div>
			</div>
		</div>
		
		<?php
			cust_test_zone_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#zone", function(){
				var zone=$(this).val();
				var cust=$('#cust_code').val();
				$.ajax({
					url:"include/testing/cust_test_zone.php",
					type:"GET",
					data:{token:"test_zone_check",zone:zone,cust:cust},
					success:function(result){
						if(result==1){
							$("#msg").html("ZONE "+ zone + " already exists");
							$('#Save').attr('disabled',true);
						}else{
							$('#Save').attr('disabled',false);
							$("#msg").html('');
						}
							
					}
				});
			});
			
			
		});
	</SCRIPT>
	
	<?php

}


function test_zone_entry_submit(){
	
	
include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$cust_code=$_POST['cust_code'];
		$cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'", "cust_name");
		$zone =strtoupper($_POST['zone']);
		$test_package=strtoupper($_POST['test_package']);
		
		$sql="INSERT INTO tbl_testing_zone(cust_code,cust_name,zone,test_package)
				VALUES ('$cust_code','$cust_name','$zone','$test_package')";
		odbc_exec($conn_db,$sql);
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
	
}

function test_zone_edit_submit(){
	
	include('admin/connection.php');
	
		$Return = odbc_autocommit($conn_db, FALSE);

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		
		$cust_code=$_POST['cust_code'];
		$cust_name=ReturnFieldValue("tbl_customer","cust_code='$cust_code'", "cust_name");
		$zone =strtoupper($_POST['zone']);
		$test_package=strtoupper($_POST['test_package']);
		$sl =$_POST['sl'];		
		
		$sql="UPDATE tbl_testing_zone
				SET  cust_code='$cust_code'
					,cust_name='$cust_name'
					,zone ='$zone'
					,test_package='$test_package'
				WHERE sl=$sl
			";
		odbc_exec($conn_db,$sql);
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
	
}

?>

