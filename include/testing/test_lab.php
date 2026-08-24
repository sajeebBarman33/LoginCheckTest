<?php

if(isset($_GET['token']) and $_GET['token']=='test_lab_check'){
	
	include('../../admin/connection.php');
	$lab_code=trim($_GET['lab_code']);
	$sql="SELECT * FROM [tbl_test_lab] WHERE lab_code='$lab_code'";
	$rs=odbc_exec($conn_db,$sql);
	if(odbc_num_rows($rs)>0){
		echo "1";
	}else{
		echo "0";
	}
	exit;
}

function test_lab_entry(){
	
	?>
	<form method="post" action="home_testing.php">
	<input type="hidden" id="sql" name="sql" value="test_lab_entry_submit">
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
					<h5>TEST LAB ENTRY FORM</h5>
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-3">
							CODE
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="lab_code" id="lab_code" class="form-control" />
						</div>

						<div class="col-md-3">
							NAME
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="lab_name" id="lab_name" class="form-control" />
						</div>
						<div class="col-md-3">
							ADDRESS
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="address" id="address" class="form-control" />
						</div>
						<div class="col-md-3">
							CONTACT
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="contact" id="contact" class="form-control" />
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
			test_lab_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#lab_code", function(){
				var lab_code=$(this).val();
				var lab_name=$('#lab_name').val();
				
				$.ajax({
					url:"include/testing/test_lab.php",
					type:"GET",
					data:{token:"test_lab_check",lab_name:lab_name,lab_code:lab_code},
					success:function(result){
						
						if(result==1){
							$("#msg").html("Lab : "+ lab_name + " already exists");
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


function test_lab_list(){
	
	?>
			<div class="row-fluid">	
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h5>TEST LAB LIST</h5>
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
						<thead>
							<tr>
								<td>LAB CODE</th>
								<td>NAME</th>
								<td>ADDRESS</th>
								<td>CONTACT</th>
								<td>Edit</th>
							</tr>
						</thead>
						<tbody>
							<?php
								require('admin/connection.php');
									$sql="SELECT * FROM [tbl_testing_lab]";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '
											<tr>
												<td>'.odbc_result($rs,"lab_code").'</td>
												<td>'.odbc_result($rs,"lab_name").'</td>
												<td>'.odbc_result($rs,"address").'</td>
												<td>'.odbc_result($rs,"contact").'</td>
												<td><a href=home_testing.php?m=test_lab_edit&id='.odbc_result($rs,"sl").' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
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



function test_lab_edit($sl){
	
	require('admin/connection.php');
	$sql="SELECT * FROM tbl_testing_lab	where sl=$sl";
	$rs=odbc_exec($conn_db,$sql);
	$lab_code=odbc_result($rs,'lab_code');
	$lab_name=odbc_result($rs,'lab_name');
	$address=odbc_result($rs,'address');
	$contact=odbc_result($rs,'contact');
	
	?>
	<form method="post" action="home_testing.php">
	
	<input type="hidden" id="sql" name="sql" value="test_lab_edit_submit">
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
					TEST LAB EDIT FORM
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						
						<div class="col-md-3">
							CODE
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="lab_code" id="lab_code" class="form-control" value="<?php echo $lab_code; ?>" />
						</div>
						
						<div class="col-md-3">
							NAME
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="lab_name" id="lab_name" class="form-control" value="<?php echo $lab_name; ?>" />
						</div>
						
						<div class="col-md-3">
							ADDRESS
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="address" id="address" class="form-control" value="<?php echo $address; ?>" />
						</div>
						
						<div class="col-md-3">
							CONTACT
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="contact" id="contact" class="form-control" value="<?php echo $contact; ?>" />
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
			test_lab_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#lab_code", function(){
				var lab_code=$(this).val();
				var lab_name=$('#lab_name').val();
				
				$.ajax({
					url:"include/testing/test_lab.php",
					type:"GET",
					data:{token:"test_lab_check",lab_name:lab_name,lab_code:lab_code},
					success:function(result){
						
						if(result==1){
							$("#msg").html("Lab : "+ lab_name + " already exists");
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


function test_lab_entry_submit(){
	
	
include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$lab_code=$_POST['lab_code'];
		$lab_name=$_POST['lab_name'];
		$address=$_POST['address'];
		$contact=$_POST['contact'];
		
		$sql="INSERT INTO tbl_testing_lab(lab_code,lab_name,address, contact)
				VALUES ('$lab_code','$lab_name','$address', '$contact')";
		odbc_exec($conn_db,$sql);
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
	
}

function test_lab_edit_submit(){
	
	
include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$lab_code=$_POST['lab_code'];
		$lab_name=$_POST['lab_name'];
		$address=$_POST['address'];
		$contact=$_POST['contact'];
		$sl =$_POST['sl'];
		
		$sql="UPDATE tbl_testing_lab
				SET  lab_code='$lab_code'
					,lab_name='$lab_name'
					,address ='$address'
					,contact ='$contact'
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

