<?php

if(isset($_GET['token']) and $_GET['token']=='hang_tag_check'){
	
	include('../../admin/connection.php');
	$hang_tag=trim($_GET['hang_tag']);
	$cust=trim($_GET['cust']);
	$sql="SELECT * FROM [tbl_cust_hang_tag] WHERE hang_tag='$hang_tag' and cust_code='$cust'";
	$rs=odbc_exec($conn_db,$sql);
	if(odbc_num_rows($rs)>0){
		echo "1";
	}else{
		echo "0";
	}
	exit;
}

function hang_tag_entry(){
	
	?>
	<form method="post" action="home_ib.php">
	<input type="hidden" id="sql" name="sql" value="hang_tag_entry_submit">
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
					CUSTOMER WISE HANG TAG ENTRY FORM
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
							HANG TAG
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="HANG_TAG" id="HANG_TAG" class="form-control" >
								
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
			customer_hang_tag_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#HANG_TAG", function(){
				var HANG_GAT=$(this).val();
				var cust=$('#cust_code').val();
				console.log(HANG_GAT);
				$.ajax({
					url:"include/order/basic_setup_hang_tag.php",
					type:"GET",
					data:{token:"hang_tag_check",hang_tag:HANG_GAT,cust:cust},
					success:function(result){
						console.log(result);
						if(result==1){
							$("#msg").html("Socks Label "+ HANG_GAT + " already exists");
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


function customer_hang_tag_list(){
	
	?>
			<div class="row-fluid">
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">
					CUSTOMER HANG TAG LIST
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
						<thead>
							<tr>
								<td>CUSTOMER CODE</th>
								<td>NAME</th>
								<td>HANG TAG</th>
								<td>Edit</th>
							</tr>
						</thead>
						<tbody>
							<?php
								require('admin/connection.php');
									$sql="SELECT * FROM [tbl_cust_hang_tag]";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '
											<tr>
												<td>'.odbc_result($rs,"cust_code").'</td>
												<td>'.odbc_result($rs,"cust_name").'</td>
												<td>'.odbc_result($rs,"hang_tag").'</td>
												<td><a href=home_ib.php?m=cust_hang_tag_edit&id='.odbc_result($rs,"sl").' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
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



function cust_hang_tag_edit($sl){
	
	require('admin/connection.php');
	$sql="SELECT * FROM tbl_cust_hang_tag	where sl=$sl";
	$rs=odbc_exec($conn_db,$sql);
	$cust_code=odbc_result($rs,'cust_code');
	$hang_tag=odbc_result($rs,'hang_tag');
	
	?>
	<form method="post" action="home_ib.php">
	
	<input type="hidden" id="sql" name="sql" value="cust_hang_tag_edit_submit">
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
					CUSTOMER HANG TAG EDIT FORM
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
							HANG TAG
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="HANG_TAG" id="HANG_TAG" class="form-control" value="<?php echo $hang_tag; ?>">
								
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
			customer_hang_tag_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#HANG_TAG", function(){
				var HANG_TAG=$(this).val();
				var cust=$('#cust_code').val();
				$.ajax({
					url:"include/order/basic_setup_hang_tag.php",
					type:"GET",
					data:{token:"hang_tag_check",hang_tag:HANG_TAG,cust:cust},
					success:function(result){
						if(result==1){
							$("#msg").html("Shoe Box "+ HANG_TAG + " already exists");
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


function hang_tag_entry_submit(){
	
	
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
		$hang_tag =strtoupper($_POST['HANG_TAG']);
		
		$sql="INSERT INTO tbl_cust_hang_tag(cust_code,cust_name,hang_tag)
				VALUES ('$cust_code','$cust_name','$hang_tag')";
		odbc_exec($conn_db,$sql);
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
	
}

function cust_hang_tag_edit_submit(){
	
	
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
		$hang_tag =strtoupper($_POST['HANG_TAG']);
		$sl =$_POST['sl'];
		
		$sql="UPDATE tbl_cust_hang_tag
				SET  cust_code='$cust_code'
					,cust_name='$cust_name'
					,hang_tag ='$hang_tag'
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

