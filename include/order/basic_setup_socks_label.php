<?php

if(isset($_GET['token']) and $_GET['token']=='socks_label_check'){
	
	include('../../admin/connection.php');
	$label=trim($_GET['label']);
	$cust=trim($_GET['cust']);
	$sql="SELECT * FROM [tbl_cust_socks_label] WHERE socks_label='$label' and cust_code='$cust'";
	$rs=odbc_exec($conn_db,$sql);
	if(odbc_num_rows($rs)>0){
		echo "1";
	}else{
		echo "0";
	}
	exit;
}



function socks_label_entry(){
	
	?>
	<form method="post" action="home_ib.php">
	<input type="hidden" id="sql" name="sql" value="socks_label_entry_submit">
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
					CUSTOMER SOCKS LABEL
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-3">
							CUSTOMER
						</div>
						<div class="col-md-9">
							<select name="cust_code" class="form-control" >
								<?php
									include('admin/connection.php');
									$sql="SELECT * FROM TBL_CUSTOMER";
									$rs=ODBC_EXEC($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '<option value="'.odbc_result($rs,"cust_code").'">'.odbc_result($rs,"cust_name").'</option>';
									}
								?>
							</select>
						</div>
						
						<div class="col-md-3">
							SOCKS ALBEL
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="SHOE_BOX" id="SHOE_BOX" class="form-control" >
								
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
			customer_socks_label_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#SHOE_BOX", function(){
				var label=$(this).val();
				$.ajax({
					url:"include/order/basic_setup_socks_label.php",
					type:"GET",
					data:{token:"socks_label_check",label:label},
					success:function(result){
						if(result==1){
							$("#msg").html("Socks Label "+ label + " already exists");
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


function customer_socks_label_list(){
	
	?>
			<div class="row-fluid">
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">
					CUSTOMER SOCKS LABEL LIST
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
						<thead>
							<tr>
								<td>CUSTOMER CODE</th>
								<td>NAME</th>
								<td>SOCKS LABEL</th>
								<td>Edit</th>
							</tr>
						</thead>
						<tbody>
							<?php
								require('admin/connection.php');
									$sql="SELECT * FROM [tbl_cust_socks_label]";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '
											<tr>
												<td>'.odbc_result($rs,"cust_code").'</td>
												<td>'.odbc_result($rs,"cust_name").'</td>
												<td>'.odbc_result($rs,"socks_label").'</td>
												<td><a href=home_ib.php?m=cust_socks_label_edit&id='.odbc_result($rs,"sl").' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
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



function cust_socks_label_edit($sl){
	
	require('admin/connection.php');
	$sql="SELECT * FROM tbl_cust_socks_label	where sl=$sl";
	$rs=odbc_exec($conn_db,$sql);
	$cust_code=odbc_result($rs,'cust_code');
	$socks_label=odbc_result($rs,'socks_label');
	
	?>
	<form method="post" action="home_ib.php">
	
	<input type="hidden" id="sql" name="sql" value="cust_socks_label_edit_submit">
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
					CUSTOMER SOCKS LABEL EDIT FORM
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
									$sql="SELECT * FROM TBL_CUSTOMER";
									$rs=ODBC_EXEC($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '<option value="'.odbc_result($rs,"cust_code").'" '.(odbc_result($rs,"cust_code")==$cust_code? "SELECTED": "")  .'>'.odbc_result($rs,"cust_name").'</option>';
									}
								?>
							</select>
						</div>
						
						<div class="col-md-3">
							SOCKS LABEL
						</div>
							<div class="col-md-9">
							<INPUT TYPE="TEXT" name="SHOE_BOX" id="SHOE_BOX" class="form-control" value="<?php echo $socks_label; ?>">
								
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
			customer_socks_label_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#SHOE_BOX", function(){
				var label=$(this).val();
				var cust=$('#cust_code').val();
				$.ajax({
					url:"include/order/basic_setup_socks_label.php",
					type:"GET",
					data:{token:"socks_label_check",label:label,cust:cust},
					success:function(result){
						if(result==1){
							$("#msg").html("Shoe Box "+ shoe + " already exists");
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


function socks_label_entry_submit(){
	
	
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
		$socks_label =strtoupper($_POST['SHOE_BOX']);
		
		$sql="INSERT INTO tbl_cust_socks_label(cust_code,cust_name,socks_label)
				VALUES ('$cust_code','$cust_name','$socks_label')";
		odbc_exec($conn_db,$sql);
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
	
}

function cust_socks_label_edit_submit(){
	
	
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
		$socks_label =strtoupper($_POST['SHOE_BOX']);
		$sl =$_POST['sl'];
		
		$sql="UPDATE tbl_cust_socks_label
				SET  cust_code='$cust_code'
					,cust_name='$cust_name'
					,socks_label ='$socks_label'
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

