
<?php
	//require('../admin/auth.php');

if(isset($_GET['token']) && $_GET['token']=='get_part_desc' and isset($_GET['PART_NO'])){ // get part details from ifs
		$PART_NO=$_GET['PART_NO'];
		require('../admin/connection.php');
		
		$SQL="select PART_NO, UNIT_MEAS, DESCRIPTION FROM
				ifsapp.inventory_part ip 
				WHERE ip.CONTRACT='UNIT1' and ip.ACCOUNTING_GROUP in ('RM','SFG') and ip.PART_NO='$PART_NO' ";
		
		$rs=odbc_exec($conn_ifs,$SQL);
		
		$result1["PART_NO"]=odbc_result($rs,'PART_NO');
		$result1["UNIT_MEAS"]=odbc_result($rs,'UNIT_MEAS');
		$result1["DESCRIPTION"]=odbc_result($rs,'DESCRIPTION');
		
		echo json_encode($result1);
		return json_encode($result1);
		exit;
	} // get part details from ifs END
	


	if(isset($_GET['token']) && $_GET['token']=='get_mdl_code_check'){
		
		require('../admin/auth.php');
		require('../admin/connection.php');
		$PART_NO=$_GET['PART_NO'];
		$sql="SELECT * FROM tbl_mdl_new_material WHERE PART_NO='$PART_NO'";
		$rs=odbc_exec($conn_db,$sql);
		$row=odbc_num_rows($rs);
		if($row>0){
			echo "<label class='label label-warning'> Sorry, This MDL code is already exists.";
		}else{
			echo "";
		}
		exit;
	}
	
	if(isset($_POST['sql']) && $_POST['sql']=='mdl_material_entry_form_submit'){ // MDL Partcode SAVE
		
		require('../admin/auth.php');
		require('../admin/connection.php');
		
		$user_id=$_SESSION['SESS_MEMBER_ID'];	

		$Return = odbc_autocommit($conn_db, FALSE);

		$PART_NO=$_POST['material'];
		$DESCRIPTION=$_POST['PART_DESCRIPTION'];
		$UNIT_MEAS=$_POST['UOM'];
		$entry_date=date("Y-m-d");
			
			if($PART_NO=='' || $DESCRIPTION=='' || $UNIT_MEAS==''){
				echo "Fill Data Properly.";
				exit;	
			}
			
			if(odbc_num_rows(odbc_exec($conn_db,"SELECT * FROM tbl_mdl_new_material WHERE PART_NO='$PART_NO'"))>0){
				echo "Already Exists";
				exit;	
			}
			
			$SQL="INSERT INTO [tbl_mdl_new_material]
					   ([PART_NO]
					   ,[DESCRIPTION]
					   ,[UNIT_MEAS]
					   ,[STATUS]
					   ,[entry_date])
				 VALUES
					   ('$PART_NO'
					   ,'$DESCRIPTION'
					   ,'$UNIT_MEAS'
					   ,0
                                           ,'$entry_date')";
		
			odbc_exec($conn_db,$SQL);
			
					
			if (!odbc_error()){
					odbc_commit($conn_db);
					 echo 'MDL CODE '.$PART_NO.' save Successfully';
					
				}
				else
				odbc_rollback($conn_db);

			
			odbc_close($conn_db);
			
		exit;
	} // MDL Material Save
	

	if(isset($_GET['token']) && $_GET['token']=='get_part_desc' and isset($_GET['PART_NO'])){ // get part details from ifs
		$PART_NO=$_GET['PART_NO'];
		require('../admin/connection.php');
		
		$SQL="select PART_NO, UNIT_MEAS, DESCRIPTION FROM
				ifsapp.inventory_part ip 
				WHERE ip.CONTRACT='UNIT1' and ip.ACCOUNTING_GROUP in ('RM','SFG') and ip.PART_NO='$PART_NO' ";
		
		$rs=odbc_exec($conn_ifs,$SQL);
		
		$result1["PART_NO"]=odbc_result($rs,'PART_NO');
		$result1["UNIT_MEAS"]=odbc_result($rs,'UNIT_MEAS');
		$result1["DESCRIPTION"]=odbc_result($rs,'DESCRIPTION');
		
		echo json_encode($result1);
		return json_encode($result1);
		exit;
	} // get part details from ifs END
	
	
// Material Search for update	
if(isset($_GET['token']) && $_GET['token']=='material_search' && isset($_GET['id'])){
	$sl=$_GET['id'];
	require('../admin/connection.php');

	$sql="SELECT  [sl]
      ,[PART_NO]
      ,[DESCRIPTION]
      ,[UNIT_MEAS]
      ,[STATUS]
  FROM [tbl_mdl_new_material] where sl=$sl";

	  $rs=odbc_exec($conn_db,$sql);
	  
				$result_id=odbc_result($rs,'sl');
				$PART_NO=odbc_result($rs,'PART_NO');
				$DESCRIPTION=odbc_result($rs,'DESCRIPTION');
				$UNIT_MEAS=odbc_result($rs,'UNIT_MEAS');
				
		if(isset($result_id)){
			echo '
			<form method="POST" action="techsheet.php">
			<input type="hidden" name="sql" value="material_update_form_submit"/>
			<input type="hidden" name="sl" value="'.$sl.'"/>
			<input type="hidden"  name="user_from_id" value="'.uniqid('_').'" />
			<div class="row">
							<div class="pull-right"><button type="submit" class="btn">Update</button></div>
					</div>
					<div class="row">
					<div class="col-md-6 ">
							<table class="table table-condensed">
								<tr>
									<td>MDL CODE</td>
									<td><input type="text" name="PART_NO" value="'.$PART_NO.'"></td>
									
								</tr>
								<tr>
									<td>PART DESCRIPTION</td>
									<td class="input-big"><input type="text" name="DESCRIPTION" id="PART_DESCRIPTION_U" class="form-control"  value="'.$DESCRIPTION.'"></td>
									
								</tr>
								<tr>
									<td>UOM</td>
									<td class="input-mini"><input type="text" name="UNIT_MEAS" class="input-mini" id="UOM_U" value="'.$UNIT_MEAS.'"></td>
									
								</tr>
							</table>
						</div>
						</div>
					
			</form>';
		}
	exit;
}

function material_update_form_submit(){
			
    $sl=clean(strtoupper($_POST['sl']));
    $PART_NO=clean(strtoupper($_POST['PART_NO']));
    $DESCRIPTION=clean(strtoupper($_POST['DESCRIPTION']));
    $UNIT_MEAS=clean(strtoupper($_POST['UNIT_MEAS']));
   
   
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$sql="UPDATE [tbl_mdl_new_material]
		   SET [PART_NO]='$PART_NO'
			  ,[DESCRIPTION]='$DESCRIPTION'
			  ,[UNIT_MEAS]='$UNIT_MEAS'
			WHERE
			sl=$sl";
			   
		odbc_exec($conn_db, $sql);
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
		

}

function material_list(){
	?>
	
	<div class="sidebar">
	<ul>
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>
	</div>
	<div class="main-area">
	<div class="table-content">
	<div class="row-fluid">
		<div class="col-sm-6 col-md-offset-3">
		<div class="widget">
		<div class="widget-title">
		<span>MATERIAL LIST</span>
			<span class="btn btn-primary pull-right mdl_material_add" >New Material</span>
		</div>
		
	<div class="padded">
	
	<?php

	require('admin/connection.php');

	$sql="SELECT  [sl]
      ,[PART_NO]
      ,[DESCRIPTION]
      ,[UNIT_MEAS]
      ,[STATUS]
  FROM [tbl_mdl_new_material] WHERE STATUS=0";

	  $rs=odbc_exec($conn_db,$sql);
	
	  echo '<table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-1">
				<thead>
					<tr>
						<th>MDL Code</th>
						<th>PART DESCRIPTION</th>
						<th>UOM</th>
						<th>EDIT</th>
					</tr>
				</thead>
			<tbody>';

			while (odbc_fetch_row($rs)){
				$sl=odbc_result($rs,'sl');
				$PART_NO=odbc_result($rs,'PART_NO');
				$DESCRIPTION=odbc_result($rs,'DESCRIPTION');
				$UNIT_MEAS=odbc_result($rs,'UNIT_MEAS');
				
			echo '<tr>
					<td>'.$PART_NO.'</td>
					<td>'.$DESCRIPTION.'</td>
					<td>'.$UNIT_MEAS.'</td>
					<td><span class="btn btn-link material_edit" id="'.$sl.'"><i class="fa fa-edit"></i></span></td>
				 </tr>
				 ';
			}
		echo '</tbody>
			</table>';	
  
?>
	</div> <!--padded-->
	</div><!--widget-->
	</div><!--col-sm-9-->
	</div><!--row-fluid-->
	</div><!--table-content-->
	</div><!--main-area-->

<?php
}
?>
	
	<div id="material_entry_form" style="display:none">
		<form method="POST" action="mmain.php">
			<input type="hidden" name="sql" value="material_entry_form_submit"/>
			<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				<div class="pull-right"><button type="submit" class="btn">Save</button></div>
					<div>
							<table class="table table-condensed">
								<tr>
									<td>MDL CODE</td>
									<td><input type="text" name="material"></td>	
								</tr>
								
								<tr>
									<td>OLD PART CODE</td>
									<td><input type="text" name="OLD_PART_CODE" id="OLD_PART_CODE" required="required" class="part_code" ></td>
								</tr>
								
								<tr>
									<td>NEW PART CODE</td>
									<td><input type="text" name="NEW_PART_CODE" id="NEW_PART_CODE"   class="part_code"></td>
								</tr>
								
								<tr>
									<td>PART DESCRIPTION</td>
									<td><input type="text" name="PART_DESCRIPTION"   id="PART_DESCRIPTION"></td>
								</tr>
								
								<tr>
									<td>UOM</td>
									<td><input type="text" name="UOM" id="UOM"  required="required"></td>
								</tr>
							</table>
						</div>
					
			</form>

	</div>
	
	<!-- -- MDL Code Entry Form 
		 -- Add By 	: Abid
		 -- Date 	: June 20, 2015
	-->
	
		<div id="mdl_material_entry_form" style="display:none">
		<form method="POST" id="mdl_material_entry">
			<input type="hidden" name="sql" value="mdl_material_entry_form_submit"/>
			<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				<div id="chk_mdl_code_available"></div>
				<div class="pull-right"><button id="mdl_submit" class="btn">Save</button></div>
					<div class="row-fluid">
							<table class="table table-condensed">
								<tr>
									<td>MDL CODE</td>
									<td><input type="text" name="material" id="chk_mdl_code" required="required"></td>	
								</tr>
								
								<tr>
									<td>PART DESCRIPTION</td>
									<td><input type="text" name="PART_DESCRIPTION"   id="PART_DESCRIPTION" required="required"></td>
								</tr>
								
								<tr>
									<td>UOM</td>
									<td><input type="text" name="UOM" id="UOM"  required="required"></td>
								</tr>
							</table>
						</div>
					
			</form>

	</div>
	
	
	
	<?php
	// New Material Save Function
	function material_entry_form_submit(){
			
			
    $material=clean(strtoupper($_POST['material']));
    $OLD_PART_CODE=clean(strtoupper($_POST['OLD_PART_CODE']));
    $NEW_PART_CODE=clean(strtoupper($_POST['NEW_PART_CODE']));
    $PART_DESCRIPTION=clean(strtoupper($_POST['PART_DESCRIPTION']));
    $UOM=clean(strtoupper($_POST['UOM']));
	
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

	$sql="INSERT INTO [tbl_mapped_material]
			   ([MATERIAL]
				  ,[OLD_PART_CODE]
				  ,[NEW_PART_CODE]
				  ,[PART_DESCRIPTION]
				  ,[UOM]
				)
			VALUES
			   ('$material',
			   '$OLD_PART_CODE',
			   '$NEW_PART_CODE',
			   '$PART_DESCRIPTION',
			   '$UOM'
			   )";
			   
		odbc_exec($conn_db, $sql);
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
			
		}
	
	
	/* problem hosse tai ekhane dilam */
	
	function element_update_form_submit(){
	
	if(isset($_POST['sql']) && $_POST['sql']=='element_update_form_submit' && isset($_POST['sl'])){ // Update element into table

    $sl=clean(strtoupper($_POST['sl']));
    $element=clean(strtoupper($_POST['element']));
    
require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

	$sql="UPDATE [tbl_part_material]
			SET
			[element]= '$element'
			where sl=$sl
			";
			   
	odbc_exec($conn_db, $sql);
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Operation Successfully complete");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
		} // Update element into table
}

	
	
	?>
	

	<div id="material_edit_form" display="none">
		<div class="m_e_msg">
		</div><!--msg-->
	</div><!--material_edit_form-->
	
	
	<script>
		$(function(){
			$('body').on('click','#new_material',function(){
				$('#material_entry_form').dialog({
					modal:"true",
					height:"auto",
					width:"auto",
					title:"MATERIAL ENTRY FORM",
					buttons:{
						"Cancle": function(){
							$( this ).dialog( "close" );										
						}
					}
				});
			});
			
			$('body').on('click', '.mdl_material_add',function(){
				$('#mdl_material_entry_form').dialog({
					modal:"true",
					height:"auto",
					width:"auto",
					title:"MDL MATERIAL ENTRY FORM",
					buttons:{
						"Cancle": function(){
							$( this ).dialog( "close" );										
						}
					}
				});
			});
			
			$('body').on('click','.material_edit',function(){
				var m_id=$(this).attr('id');
				
				$.ajax({
					url:"techsheet/fnc_material_setup.php",
					type:'GET',
					data:{id:m_id,token:'material_search'},
					beforeSend:function(){
								
						$('#material_edit_form').dialog({
							modal:"true",
							height:"auto",
							width:"auto",
							title:"MATERIAL EDIT FORM",
							buttons:{
									"Cancle": function(){
										$( this ).dialog( "close" );										
									}
								}
						});
						$('.m_e_msg').fadeIn();
						$('.m_e_msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
						
					},
					success: function(result){
						$('.m_e_msg').html(result);
					}
					
				});
				
			});
			
			$('body').on('click', '#mdl_submit',function(){
				
				 var url = "techsheet/fnc_material_setup.php"; // the script where you handle the form input.

				$.ajax({
					   type: "POST",
					   url: url,
					   data: $("#mdl_material_entry").serialize(), // serializes the form's elements.
					   success: function(data)
					   {
						   alert(data); // show response from the php script.
						   $( '#mdl_material_entry' ).each(function(){
								this.reset();
							});
						   
					   }
					 });

				return false; // avoid to execute the actual submit of the form.
				
			});
			

			$('body').on('keypress', '.part_code', function() {
				
				var x= event.which;
				
				if (x==32){
				
				var v2=$(this).val();
				var returnfield='PART_NO';
				var field_id=$(this).attr('id');
				var view='inventory_part';
				var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND PART_NO like '%"+v2+"%'";
					search_helper_ifs(view,condition,returnfield,field_id);
					 $('#search_val').show();
				return false;
				}
			
			});
			
			$('body').on('blur', '#OLD_PART_CODE', function() {
				
				var v2=$(this).val();
				
				$.ajax({
					url:'techsheet/fnc_material_setup.php',
					type:'GET',
					data:{PART_NO:v2, token:"get_part_desc"},
					dataType:'json',
					beforeSend:function(){
						var search=' loading....';
						$('#NEW_PART_CODE').val(search);
						$('#UOM').val(search);
						$('#PART_DESCRIPTION').val(search);
					},
					success: function(data){
						
						var part = data.PART_NO;           //get name
						var uom = data.UNIT_MEAS;           //get name
						var desc = data.DESCRIPTION;           //get name
						if(uom==false){
							uom='';
						}
						if(desc==false){
							desc='';
						}
						$('#NEW_PART_CODE').val(v2);
						$('#UOM').val(uom);
						$('#PART_DESCRIPTION').val(desc);
								
					}
					});
				
			});
			
						
			$('body').on('blur', '#OLD_PART_CODE_U', function() {
				
				var v2=$(this).val();
				
				$.ajax({
					url:'techsheet/fnc_material_setup.php',
					type:'GET',
					data:{PART_NO:v2, token:"get_part_desc"},
					dataType:'json',
					success: function(data){
						
						var part = data.PART_NO;           //get name
						var uom = data.UNIT_MEAS;           //get name
						var desc = data.DESCRIPTION;           //get name
						
						$('#NEW_PART_CODE_U').val(v2);
						$('#UOM_U').val(uom);
						$('#PART_DESCRIPTION_U').val(desc);
								
					}
					});
				
			
			});
			
			$('body').on('blur', '#chk_mdl_code', function() {
				
				var v2=$(this).val();
				
				$.ajax({
					url:'techsheet/fnc_material_setup.php',
					type:'GET',
					data:{PART_NO:v2, token:"get_mdl_code_check"},
					success: function(data){
						console.log(data);
							$("#chk_mdl_code_available").html(data);
					}
					});
			});
			
		});
	</script>


<?php 
/*
** PART CODE MAPPING
** Operation by MRP Department
** PROCESS:
	IF There is no apex_part_code available in OMS for BOM creation then PD will add MDL Part code temporarily.
	After Entry this Material In IFS this apex part code will be entry in OMS for mapping by MRP department.
	
	MRP will get those list. They will entry material against this list.
*/

/*
 <summary>
 method 		: part_code_entry
 DESCRIPTION 	: Part Code Entry And update list against  MDL code.
 Author 		: Abid
 Date 			: 14/09/2015
 Revision Date 	:
 </summary>         
*/

function part_code_entry(){

	?>
	
	<div class="sidebar">
	<ul>
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>
	</div>
	<div class="main-area">
	<div class="table-content">
	<div class="row-fluid">
		<div class="col-sm-6 col-md-offset-3">
		<div class="widget">
		<div class="widget-title">
		<h4>MATERIAL LIST</h4>
		</div>
		
	<div class="padded">
	
	<?php

	require('admin/connection.php');

	$sql="SELECT *  FROM [tbl_mdl_new_material] WHERE STATUS=0";

	  $rs=odbc_exec($conn_db,$sql);
	
	  echo '<table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-1">
			<thead>
				<tr>
					<th>MDL Code</th>
					<th>PART DESCRIPTION</th>
					<th>UOM</th>
					<th>EDIT</th>
				</tr>
			</thead>
			<tbody>';
			while (odbc_fetch_row($rs)){
				$sl=odbc_result($rs,'sl');
				$PART_NO=odbc_result($rs,'PART_NO');
				$DESCRIPTION=odbc_result($rs,'DESCRIPTION');
				$UNIT_MEAS=odbc_result($rs,'UNIT_MEAS');
				$PART_NO_IFS=odbc_result($rs,'PART_NO_IFS');
				$DESCRIPTION_IFS=odbc_result($rs,'DESCRIPTION_IFS');
				$UNIT_MEAS_IFS=odbc_result($rs,'UNIT_MEAS_IFS');
				
			echo '<tr>
					<td>'.$PART_NO.'</td>
					<td>'.$DESCRIPTION.'</td>
					<td>'.$UNIT_MEAS.'</td>
					<td><span class="btn btn-link part_code_entry" id="'.$sl.'"><i class="fa fa-edit"></i></span></td>
				 </tr>
				 ';
			}
		echo '</tbody>
			</table>';	
  
?>
	</div> <!--padded-->
	</div><!--widget-->
	</div><!--col-sm-6-->
	</div><!--row-fluid-->
	</div><!--table-content-->
	</div><!--main-area-->


<script type="text/javascript">
	jQuery(function(){
		$('body').on('click','.part_code_entry',function(){
				var m_id=$(this).attr('id');
				
				$.ajax({
					url:"techsheet/fnc_material_setup.php",
					type:'GET',
					data:{id:m_id,token:'PART_CODE_UPDATE'},
					beforeSend:function(){
						$('#material_edit_form').dialog({
							modal:"true",
							height:"auto",
							width:"auto",
							title:"PART CODE ENTRY FORM",
							open: function() {
					         //   $('#part_code_entry_submit').find( "[type=submit]" ).hide();
					        },	
 
					        buttons: [
					            {
					                text: "Update",
					                click: $.noop,
					                type: "submit",
					                form: "part_code_entry_submit" // <-- Make the association
					            },
					            {
					                text: "Close",
					                click: function() {
					                    $( this ).dialog( "close" );
					                }
					            }
					        ]
							
						});
						$('.m_e_msg').fadeIn();
						$('.m_e_msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
						
					},
					success: function(result){
						$('.m_e_msg').html(result);
					}
					
				});
				
			});
	});
</script>

<?php
}

	
	
// Material Search for update	
if(isset($_GET['token']) && $_GET['token']=='PART_CODE_UPDATE' && isset($_GET['id'])){
	$sl=$_GET['id'];
	require('../admin/connection.php');

	$sql="SELECT  [sl]
      ,[PART_NO]
      ,[DESCRIPTION]
      ,[UNIT_MEAS]
      ,[STATUS]
      ,[PART_NO_IFS]
      ,[DESCRIPTION_IFS]
      ,[UNIT_MEAS_IFS]
  FROM [tbl_mdl_new_material] where sl=$sl";

	  $rs=odbc_exec($conn_db,$sql);
	  
				$result_id=odbc_result($rs,'sl');
				$PART_NO=odbc_result($rs,'PART_NO');
				$DESCRIPTION=odbc_result($rs,'DESCRIPTION');
				$UNIT_MEAS=odbc_result($rs,'UNIT_MEAS');
				$PART_NO_IFS=odbc_result($rs,'PART_NO_IFS');
				$DESCRIPTION_IFS=odbc_result($rs,'DESCRIPTION_IFS');
				$UNIT_MEAS_IFS=odbc_result($rs,'UNIT_MEAS_IFS');

				
		if(isset($result_id)){
			?>
			<div class="panel panel-default">
				<div class="panel-heading">
				<br/>
					<form method="POST" action="techsheet.php" id="part_code_entry_submit">
					<input type="hidden" name="sql" value="part_code_entry_submit"/>
					<input type="hidden" name="sl" value="<?php echo $sl; ?>"/>
					<input type="hidden"  name="user_from_id" value="<?php echo uniqid('_');?>" />
					
					<div class="row-fluid">
						<div class="col-md-6 ">
							<table class="">
								<tr>
									<td>MDL CODE</td>
									<td><input type="text" name="PART_NO_IFS" id="DESCRIPTION_IFS" value="<?php echo $PART_NO_IFS;?>"></td>
								</tr>
								<tr>
									<td>PART DESCRIPTION</td>
									<td class="input-big"><input type="text" name="DESCRIPTION_IFS" id="DESCRIPTION_IFS" class="form-control"  value="<?php echo $DESCRIPTION_IFS;?>"></td>
								</tr>
								<tr>
									<td>UOM</td>
									<td class="input-mini"><input type="text" name="UNIT_MEAS_IFS" class="input-mini" id="UOM_U" value="<?php echo $UNIT_MEAS_IFS;?>"></td>
								</tr>
							</table>
						</div>
					</div>

					</form>
				</div>
			</div>
		<?php
		}
	exit;
}

?>



<?php 

function part_code_entry_submit(){

	echo '<pre>';
		print_r($_POST);
	echo '</pre>';

}

 ?>