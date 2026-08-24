<?php

/*
Medhod: Margin Setup
Author: Abid
Date: 04-05-2020
*/

if(isset($_GET["token"]) && $_GET["token"]=="get_season_dev_over_forward"){

	include "../../admin/connection.php";
	
	$SEASON=$_GET["SEASON"];
	$SEASON_YEAR=$_GET["SEASON_YEAR"];

	$sql="SELECT * FROM tbl_margin_setup where SEASON='$SEASON' AND SEASON_YEAR='$SEASON_YEAR'";
	$rs=odbc_exec($conn_db,$sql);

	$data['SEASON']=odbc_result($rs,'SEASON');
	$data['SEASON_YEAR']=odbc_result($rs,'SEASON_YEAR');
	$data['DEVELOPMENT_COST']=odbc_result($rs,'DEVELOPMENT_COST');
	$data['OVERHEAD_COST']=odbc_result($rs,'OVERHEAD_COST');
	$data['FORWARDING_COST']=odbc_result($rs,'FORWARDING_COST');
	
	echo json_encode($data);

	exit;
}

function margin_setup_entry_form(){

	
	?>
	<form method="post" action="home_ib.php">
	<input type="hidden" id="sql" name="sql" value="margin_setup_entry_form_submit">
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
					Margin Setup Entry
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-6">
							SEASON
						</div>
						<div class="col-md-6">
							<select name="SEASON" class="input-mini" required="required">
								<option></option>
								<option value="SS">SS</option>
								<option value="AW">AW</option>
							</select>

							<select name="SEASON_YEAR" class="input-mini" required="required" >
								<option></option>
								<?php
								for($i=date("y")+1;$i>17;$i--){
									echo '<option value="'.$i.'">'.$i.'</option>';
									}
								?>
							</select>
						</div>
					</div>
					<div class="row-fluid">
						
						<div class="col-md-8">
							DEVELOPMENT COST [BDT]
						</div>
							<div class="col-md-4">
							<input type="text" required="required" name="DEVELOPMENT_COST" id="DEVELOPMENT_COST" class="form-control" >
						</div>
					</div>
					<div class="row-fluid">
						<div class="col-md-8">
							OVERHEAD COST [BDT]
						</div>
							<div class="col-md-4">
							<input type="text" required="required" name="OVERHEAD_COST" id="OVERHEAD_COST" class="form-control" >
						</div>
						</div>
					<div class="row-fluid">
						<div class="col-md-8">
							FORWARDING COST [BDT]
						</div>
							<div class="col-md-4">
							<input type="text" required="required"  name="FORWARDING_COST" id="FORWARDING_COST" class="form-control" />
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
			margin_setup_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#SHOE_BOX", function(){
				var shoe=$(this).val();
				$.ajax({
					url:"include/order/basic_setup.php",
					type:"GET",
					data:{token:"shoe_box_check",box:shoe},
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

function margin_setup_entry_form_submit(){

	include 'admin/connection.php';

		require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		$user_area=$_SESSION["SESS_AREA"];

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];


		$SEASON=$_POST["SEASON"];
		$SEASON_YEAR=$_POST["SEASON_YEAR"];
		$DEVELOPMENT_COST=$_POST["DEVELOPMENT_COST"];
		$OVERHEAD_COST=$_POST["OVERHEAD_COST"];
		$FORWARDING_COST=$_POST["FORWARDING_COST"];
		$USER_ID=$_SESSION["SESS_MEMBER_ID"];
		$ENTRY_DATE=date("Y-m-d");

		$sql="INSERT INTO tbl_margin_setup(SEASON,SEASON_YEAR,DEVELOPMENT_COST,OVERHEAD_COST,FORWARDING_COST,USER_ID,ENTRY_DATE) VALUES('$SEASON',$SEASON_YEAR,$DEVELOPMENT_COST,$OVERHEAD_COST,$FORWARDING_COST,'$USER_ID','$ENTRY_DATE')";

		odbc_exec($conn_db, $sql);

	if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script>alert("Save Successfully.")</script>';
		}else{
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);


}


function margin_setup_list(){
	
	?>
			<div class="row-fluid">
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-heading">
					SEASON WISE DEV-FORWARDING-OVERHEAD COST
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
						<thead>
							<tr>
								<td>SEASON</th>
								<td>DEVELOPMENT COST</th>
								<td>OVERHEAD COST</th>
								<td>FORWARDING COST</th>
								<td>Edit</th>
							</tr>
						</thead>
						<tbody>
							<?php
								require('admin/connection.php');
									$sql="SELECT * FROM [tbl_margin_setup]";
									$rs=odbc_exec($conn_db,$sql);
									while(odbc_fetch_row($rs)){
										echo '
											<tr>
												<td>'.odbc_result($rs,"SEASON").odbc_result($rs,"SEASON_YEAR").'</td>
												<td>'.odbc_result($rs,"DEVELOPMENT_COST").'</td>
												<td>'.odbc_result($rs,"OVERHEAD_COST").'</td>
												<td>'.odbc_result($rs,"FORWARDING_COST").'</td>
												<td><a href=home_ib.php?m=margin_setup_edit&id='.odbc_result($rs,"sl").' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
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


function margin_setup_edit(){
	$sl=$_GET["id"];
	require('admin/connection.php');
	$sql="SELECT * FROM tbl_margin_setup	where sl=$sl";
	$rs=odbc_exec($conn_db,$sql);

	$SEASON=odbc_result($rs,'SEASON');
	$SEASON_YEAR=odbc_result($rs,'SEASON_YEAR');
	$DEVELOPMENT_COST=odbc_result($rs,'DEVELOPMENT_COST');
	$OVERHEAD_COST=odbc_result($rs,'OVERHEAD_COST');
	$FORWARDING_COST=odbc_result($rs,'FORWARDING_COST');
	
	?>
	<form method="post" action="home_ib.php">
	
	<input type="hidden" id="sql" name="sql" value="margin_setup_edit_submit">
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
					CUSTOMER SHOE BOX EDIT FORM
				</div>
				<div class="panel-body">
					<div class="row-fluid">
						<div class="col-md-6">
							SEASON
						</div>
						<div class="col-md-6">
							<select name="SEASON" class="input-mini" required="required">
								<option></option>
								<option value="SS" <?php echo ($SEASON=="SS"?"SELECTED":"");?>>SS</option>
								<option value="AW" <?php echo ($SEASON=="AW"?"SELECTED":"");?>>AW</option>
							</select>

							<select name="SEASON_YEAR" class="input-mini" required="required" >
								<option></option>
								<?php
								for($i=date("y")+1;$i>17;$i--){
									if($i==$SEASON_YEAR){
									echo '<option value="'.$i.'" SELECTED>'.$i.'</option>';	
								}else{
									echo '<option value="'.$i.'">'.$i.'</option>';
								}
									
									}
								?>
							</select>
						</div>
					</div>
					<div class="row-fluid">
						
						<div class="col-md-8">
							DEVELOPMENT COST [BDT]
						</div>
							<div class="col-md-4">
							<input type="text" required="required" name="DEVELOPMENT_COST" id="DEVELOPMENT_COST" class="form-control" value="<?php echo $DEVELOPMENT_COST;?>">
						</div>
					</div>
					<div class="row-fluid">
						<div class="col-md-8">
							OVERHEAD COST [BDT]
						</div>
							<div class="col-md-4">
							<input type="text" required="required" name="OVERHEAD_COST" id="OVERHEAD_COST" class="form-control" value="<?php echo $OVERHEAD_COST;?>">
						</div>
						</div>
					<div class="row-fluid">
						<div class="col-md-8">
							FORWARDING COST [BDT]
						</div>
							<div class="col-md-4">
							<input type="text" required="required"  name="FORWARDING_COST" id="FORWARDING_COST" class="form-control" value="<?php echo $FORWARDING_COST;?>" />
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
			margin_setup_list();
		?>
		
		</div>
	</div>
	</div>
	</form>
	
	<SCRIPT>
		$(function(){
			$("body").on("blur","#SHOE_BOX", function(){
				var shoe=$(this).val();
				var cust=$('#cust_code').val();
				$.ajax({
					url:"include/order/basic_setup.php",
					type:"GET",
					data:{token:"shoe_box_check",box:shoe,cust:cust},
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

function margin_setup_edit_submit(){

	include 'admin/connection.php';

		require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		$user_area=$_SESSION["SESS_AREA"];

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];


		$sl=$_POST["sl"];

		$SEASON=$_POST["SEASON"];
		$SEASON_YEAR=$_POST["SEASON_YEAR"];
		$DEVELOPMENT_COST=$_POST["DEVELOPMENT_COST"];
		$OVERHEAD_COST=$_POST["OVERHEAD_COST"];
		$FORWARDING_COST=$_POST["FORWARDING_COST"];
		$USER_ID=$_SESSION["SESS_MEMBER_ID"];
		$ENTRY_DATE=date("Y-m-d");
		$UPDATE_BY=$USER_ID.' '.date("Y-m-d H:i:s");

		$sql="UPDATE tbl_margin_setup SET SEASON='$SEASON' 
		,SEASON_YEAR=$SEASON_YEAR,
		DEVELOPMENT_COST=$DEVELOPMENT_COST,
		OVERHEAD_COST=$OVERHEAD_COST,
		FORWARDING_COST=$FORWARDING_COST
		,UPDATE_BY='$UPDATE_BY'
		WHERE sl=$sl;
		";

		odbc_exec($conn_db, $sql);

	if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script>alert("Update Successfully.")</script>';
		}else{
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);


}

