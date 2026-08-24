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

function test_fail_parameter_entry(){

	include('admin/connection.php');
	
	?>
	<form method="post" action="home_testing.php">
	<input type="hidden" id="sql" name="sql" value="test_fail_parameter_entry_submit">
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
					<h5>TEST FAIL PARAMETER ENTRY FORM</h5>
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-3">
							ITEM
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="item" id="item" class="form-control" />
						</div>
					</div>
					<div class="row-fluid">
						<div class="col-md-3">
							TEST
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="test_name" id="test_name" class="form-control" />
						</div>
					</div>

					<div class="row-fluid">
						<div class="col-md-12">
							<div class="form-group">
							  <label for="method">METHOD</label>
							  <textarea class="form-control" rows="5"  name="method" id="method"></textarea>
							</div>
						</div>	
					</div>

					<div class="row-fluid">
						<div class="col-md-3">
							LIMIT
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="limit" id="limit" class="form-control" />
						</div>
						
					</div>
					
					<span id="msg" class="badge badge-warning"></span>
				</div>
				<div class="panel-footer">
				
					<Button type="Submit" class="btn btn-success" id="Save" >Save</button>
				</div>
			</div>
		</div>
		
		<?php
			test_fail_parameter_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	
	
	<?php

}


function test_fail_parameter_list(){
	
	?>
			<div class="row-fluid">	
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h5>TEST FAIL PARAMETER LIST</h5>
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
						<thead>
							<tr>
								<td>ITEM</th>
								<td>TEST NAME</th>
								<td>METHOD</th>
								<td>LIMIT</th>
								<td>Edit</th>
							</tr>
						</thead>
						<tbody>
							<?php
								require('admin/connection.php');
									$sql="SELECT * FROM [tbl_testing_fail_parameter]";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '
											<tr>
												<td>'.odbc_result($rs,"item").'</td>
												<td>'.odbc_result($rs,"test_name").'</td>
												<td>'.odbc_result($rs,"method").'</td>
												<td>'.odbc_result($rs,"limit").'</td>
												<td><a href=home_testing.php?m=test_fail_parameter_edit&id='.odbc_result($rs,"sl").' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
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



function test_fail_parameter_edit($sl){
	
	require('admin/connection.php');
	$sql="SELECT * FROM tbl_testing_fail_parameter	where sl=$sl";
	$rs=odbc_exec($conn_db,$sql);
	$item=odbc_result($rs,'item');
	$test_name=odbc_result($rs,'test_name');
	$method=odbc_result($rs,'method');
	$limit=odbc_result($rs,'limit');
	
	?>
	<form method="post" action="home_testing.php">
	
	<input type="hidden" id="sql" name="sql" value="test_fail_parameter_edit_submit">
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
					TEST FAIL PARAMETER EDIT FORM
				</div>

				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-3">
							ITEM
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="item" id="item" value="<?php echo $item; ?>" class="form-control" />
							
						</div>
					</div>
					<div class="row-fluid">
						<div class="col-md-3">
							TEST
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="test_name" id="test_name" value="<?php echo $test_name; ?>" class="form-control" />
						</div>
					</div>

					<div class="row-fluid">
						<div class="col-md-12">
							<div class="form-group">
							  <label for="method">METHOD</label>
							  <textarea class="form-control" rows="5"  name="method" id="method"><?php echo $method; ?></textarea>
							</div>
						</div>	
					</div>

					<div class="row-fluid">
						<div class="col-md-3">
							LIMIT
						</div>
						<div class="col-md-9">
							<INPUT TYPE="TEXT" name="limit" id="limit" class="form-control" value="<?php echo $limit; ?>" />
						</div>
						
					</div>
					
					<span id="msg" class="badge badge-warning"></span>
				
				</div>
				<div class="panel-footer">
				
					<Button type="Submit" class="btn btn-success" id="Save" >Save Change</button>
				</div>
			</div>
		</div>
		
		<?php
			test_fail_parameter_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<?php

}


function test_fail_parameter_entry_submit(){
	
	
include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$item=$_POST['item'];
		$test_name=$_POST['test_name'];
		$method=$_POST['method'];
		$limit=$_POST['limit'];
		
		$sql="INSERT INTO tbl_testing_fail_parameter(item,test_name,method, limit)
				VALUES ('$item','$test_name','$method', '$limit')";
		odbc_exec($conn_db,$sql);
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
	
}

function test_fail_parameter_edit_submit(){
	
	
include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$item=$_POST['item'];
		$test_name=$_POST['test_name'];
		$method=$_POST['method'];
		$limit=$_POST['limit'];
		$sl =$_POST['sl'];
		
		$sql="UPDATE tbl_testing_fail_parameter
				SET  item='$item'
					,test_name='$test_name'
					,method ='$method'
					,limit ='$limit'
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

