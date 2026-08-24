
<?php

if(isset($_GET["token"]) && $_GET["token"]=="get_customer_file_category"){
	if(file_exists("admin/connection.php")){
		include "admin/connection.php";
	}else{
		include "../admin/connection.php";
	}

		$r=odbc_exec($conn_db,"SELECT * FROM tbl_customer_file_category f ");

		while (odbc_fetch_row($r)) {
			$category[]=odbc_result($r, "category");
		}
		echo json_encode($category);
	return json_encode($category);

exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="get_customer_files"){
	if(file_exists("admin/connection.php")){
		include "admin/connection.php";
	}else{
		include "../admin/connection.php";
	}
	$cust_code=$_GET["cust_code"];
	$q="SELECT [sl]
      ,[cust_code]
      ,[category]
      ,[file_name]
      ,[file_path]
      ,[update_date]
      ,[user_id]
  FROM [tbl_customer_profile] WHERE cust_code='$cust_code' ORDER BY  category";
		$r=odbc_exec($conn_db,$q);
		$data=array();
		while (odbc_fetch_row($r)) {
			$detail["sl"]=odbc_result($r, "sl");
			$detail["cust_code"]=odbc_result($r, "cust_code");
			$detail["category"]=odbc_result($r, "category");
			$detail["file_name"]=odbc_result($r, "file_name");
			$detail["file_path"]=odbc_result($r, "file_path");
			$detail["update_date"]=odbc_result($r, "update_date");
			$detail["user_id"]=odbc_result($r, "user_id");

			$data[]=$detail;
		}
		echo json_encode($data);
	return json_encode($data);

exit;
}

function customer_list(){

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
		
<?php
include('admin/connection.php');

echo '
	<div class="content">
		<div class="row">
			<div class="span8">
			<div class="widget">
			<div class="widget-title">
				<h4> CUSTOMER LIST </h4>
			</div>
			<div class="padded">
				
			
';


	$sql="SELECT * FROM tbl_customer";
	
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		
		$count= odbc_num_rows($rs);
			echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
					<thead>
						<tr>
							<th>SL.</th>
							<th>CODE</th>
							<th>NAME</th>
							<th>APEX CODE</th>
							<th>COUNTRY</th>
							<th>AGENT</th>
							<th>SAMPLE CATEGORY</th>
							<th>IM RESPONSIBLE</th>
							<th>EDIT</th>
						</tr>
					</thead>
					<tbody>';
					
			/* 
			echo '<table class="table"><tr>';
			echo '<th><label>SL.</label></th>';
			echo '<th><label>Customer Code</label></th>';
			echo '<th><label>Apex Code</label></th>';
			echo '<th><label>Customer Name</label></th>';
			echo '<th><label>Address</label></th>';
			echo '<th><label>Contact</label></th>';
			echo '<th><label>Cust Association No</label></th>';
			echo '<th><label>IM Responsible</label></th>';
			echo '<th><label>Action</label></th>';
			echo '</tr>';
		 */
            while (odbc_fetch_row($rs))
            {
                $sl=odbc_result($rs,"sl");
                $cust_code=odbc_result($rs,"cust_code");
                $apex_code=odbc_result($rs,"apex_code");
                $cust_name=odbc_result($rs,"cust_name");
                $cust_address=odbc_result($rs,"cust_address");        
                $cust_Country=odbc_result($rs,"cust_Country");        
                $cust_contact=odbc_result($rs,"cust_contact");        
                $cust_Association_No=odbc_result($rs,"cust_Association_No");        
                $IM_responsable=odbc_result($rs,"IM_responsable");        
                $agent_responsible=odbc_result($rs,"agent_responsible");        
                $sample_cat=odbc_result($rs,"sample_cat");        
			
			echo '<tr id="divid_'.$sl.'">';
			
			echo '<td>'.$sl.'</td>';
			echo '<td>'.$cust_code.'</td>';
			echo '<td>'.$apex_code.'</td>';
			echo '<td>'.mb_strtoupper($cust_name).'</td>';
			echo '<td>'. $cust_Country.'</td>';
		//	echo '<td>'. $cust_contact.'</td>';
			echo '<td>'. $agent_responsible.'</td>';
			echo '<td>'. $sample_cat.'</td>';
			echo '<td>'. $IM_responsable.'</td>';
			echo '<td><form method="POST" action="home.php" name="cust_edit"><input type="hidden" name="sql" value="cust_edit" ><input type="hidden" name="sl" value="'.$sl.'"><button type="submit" name="submit"><i class="icon-edit"></i></button></form></td> </tr>';
			
            }
		echo '</table>';
		echo '</div></div></div>';
}

function customer_entry_form(){

?>


<div class="sidebar">
	<form method="POST" action="home.php" name="add_cust_query">
		<input type="hidden"  name="sql" value="add_cust_query">
		<input type="hidden"  name="action" value="save_customer">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<button type="submit" id="customer_entry_submit" value="Save">
		<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
		</button>
		<li>
		<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>

</div>

<div class="main-area">
	<div class="table-content">
		<div class="content">
			<div class="row">
				<div class="span8">
					<div class="widget">
						<div class="widget-title">
							<h4>IFS Available Customer List</h4>
						</div>
						<div class="padded">
						<?php
						
							require('admin/connection.php');

							$Query="SELECT cust_code,cust_name FROM tbl_customer";

							$rs=odbc_exec($conn_db,$Query);

							$cust_code='';
							while(odbc_fetch_row($rs)){
							$cust_code.="'".odbc_result($rs,'cust_code')."',";
							}

							$cust_code=rtrim($cust_code,',');

							$query="
									SELECT ci.CUSTOMER_ID,ci.NAME Customer_Name ,ci.COUNTRY
									FROM ifsapp.CUSTOMER_INFO ci 
									WHERE ci.CUSTOMER_ID like 'U1CEX%'		
									AND ci.CUSTOMER_ID NOT IN($cust_code)
									";

							$rs_cust=odbc_exec($conn_ifs,$query);
							
							echo '<table class="table table-bordered table-striped table-hover table-heading table-datatable" id="datatable-3">
									<thead>
										<tr>
											<th>Customer Code</th>
											<th>Customer Name</th>
											<th>Customer Country</th>
											<th>Do</th>
										</tr>
									</thead>
									<tbody>
									
							';
							$i=0;
							while(odbc_fetch_row($rs_cust)){
							
								echo '<tr>
										<td id="cust_code'.$i.'">'.odbc_result($rs_cust,'CUSTOMER_ID').'</td>
										<td id="cust_name'.$i.'">'.odbc_result($rs_cust,'Customer_Name').'</td>
										<td id="cust_country'.$i.'">'.odbc_result($rs_cust,'COUNTRY').'</td>
										<td><a href="#" class="link" id="'.$i.'">Add</td>
									  </tr>
								';
							$i++;
							}
							echo '</tbody>
								</table>';
							
						?>
						
						</div>
					</div>
				
				</div>
				
				
				<div class="span4">
					<div class="widget">
						<div class="widget-title">
							<h4> CUSTOMER ENTRY FORM </h4>
						</div>
						<div class="padded">
						
<?php		
		echo '<table><tr>';
				
				echo '<td>Customer Code</td>';
				echo '<td><input type="text" class="input-150" name="cust_code" id="cust_code" required="required" ></td></tr>';
				echo '<td>Apex Code</td>';
				echo '<td><input type="text" class="input-150" name="apex_code" required="required" ></td></tr>';
				echo '<tr><td>Customer Name</td>';
				echo '<td><input type="text" class="input-300" name="cust_name" id="cust_name" required="required" ></td></tr>';
				echo '<tr><td>Agent</td>';
				echo '<td><input type="text" class="input-500" name="agent_responsible" ><td></tr>';
				echo '<tr><td>Address</td>';
				echo '<td><input type="text" class="input-500" name="cust_address" ><td></tr>';
				echo '<tr><td>Country</td>';
					require("admin/connection.php");
								$sql="SELECT country_name FROM tbl_countries";	
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									 $type_ahead_data='';
									while (odbc_fetch_row($rs))
									{
										$srf_no=odbc_result($rs,"country_name");					
										$type_ahead_data.="&quot;".$srf_no."&quot;,";
									}
								$type_ahead_data=rtrim($type_ahead_data,",");	
							?>
						<td>
						<input id="cust_Country" data-items="10" data-provide="typeahead" autocomplete="off" name="cust_Country" id="cust_Country" placeholder="" data-source="[<?php echo $type_ahead_data;?>]" type="text">
						<?php
				echo '<td></tr>';
				echo '<tr>
						<td>Currency</td>
						<td align="left">
							<select name="currency" id="currency" class="input-currency">
								<option value="EURO"> EURO </option>
								<option value="USD"> USD </option>
							</select>
						</td>
					</tr>';
					
				echo '<tr><td>Contact</td>';
				echo '<td><input type="text" name="cust_contact" ></td></tr>';
				echo '<tr><td>Cust Association No</td>';
				echo '<td><input type="text" name="cust_Association_No" ></td></tr>';
				
				echo '<tr>
						<td>Size</td>
						<td align="left">
							<select name="size_region" id="size_region" class="input-currency">
								<option value="EUR"> EUR </option>
								<option value="US"> US </option>
							</select>
						</td>
					</tr>';
				echo '<tr>
						<td>Sample Category</td>
						<td align="left">
							<select name="sample_cat" id="sample_cat" class="input-currency">
								<option value="GLOBAL SAMPLE"> GLOBAL SAMPLE </option>
								<option value="KEEP SAMPLE"> KEEP SAMPLE </option>
								<option value="TAG SAMPLE"> TAG SAMPLE </option>
							</select>
						</td>
					</tr>';
				echo '<tr><td>IM Responsible</td>';
				
				echo '<td>	<select name="IM_responsable"><option></option >';
	
				include('admin/connection.php');
				$query="SELECT * FROM tbl_user";
				$rs=odbc_exec($conn_db,$query);
				
				while (odbc_fetch_row($rs))
				{
                $user_id=odbc_result($rs,"user_id");
                $user_name=odbc_result($rs,"user_name");
				echo "<option value='".$user_id."'>".$user_name."</option >";
				}
				echo "</select>";
				
				echo'</td></tr>';
				
				echo '</table>';
				echo '</form>';
			
				echo ' </div>
					</div>
				</div>
			</div>
		</div>';
?>
<script>
$(function(){

$('body').on('click', '.link', function() {
		var id= $(this).attr('id');
		var cust_code=$('#cust_code'+id).text();
		var cust_name=$('#cust_name'+id).text();
		var cust_country=$('#cust_country'+id).text();
		
		$('#cust_code').val(cust_code);
		$('#cust_name').val(cust_name);
		$('#cust_Country').val(cust_country);
		
	});
	

});
</script>

<?php


		
}

function customer_save(){

	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];

	require('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$action=$_POST['action'];
	$cust_code=mb_strtoupper($_POST['cust_code']);
	$apex_code=mb_strtoupper($_POST['apex_code']);
	$cust_name=mb_strtoupper($_POST['cust_name']);
	$cust_address=mb_strtoupper($_POST['cust_address']);
	$cust_contact=mb_strtoupper($_POST['cust_contact']);
	$cust_Country=mb_strtoupper($_POST['cust_Country']);
	$currency=mb_strtoupper($_POST['currency']);
	$size_region=mb_strtoupper($_POST['size_region']);
	$cust_Association_No=$_POST['cust_Association_No'];
	$IM_responsable=$_POST['IM_responsable'];
	$agent_responsible=$_POST['agent_responsible'];
	$sample_cat=$_POST['sample_cat'];
	
	if(isset($action) && $action=='save_customer'){
		
		$sql="
		INSERT INTO [tbl_customer]
           ([cust_code]
           ,[apex_code]
           ,[cust_name]
           ,[cust_address]
           ,[cust_contact]
           ,[cust_Association_No]
           ,[IM_responsable]
           ,[agent_responsible]
           ,[cust_Country]
           ,[currency]
           ,[size_region]
           ,[sample_cat]
		   )
     VALUES
           ('$cust_code'
           ,'$apex_code'
           ,'$cust_name'
           ,'$cust_address'
           ,'$cust_contact'
           ,'$cust_Association_No'
           ,'$IM_responsable'
           ,'$agent_responsible'
           ,'$cust_Country'
           ,'$currency'
           ,'$size_region'
           ,'$sample_cat'
		   )
		";
		
		odbc_exec($conn_db,$sql);
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Customer '.$cust_name.' Save Successfully");	</script>';
			}
		else
			odbc_rollback($conn_db);

		odbc_close($conn_db);
	}

exit;
}



function customer_edit_form(){

?>


	<form method="POST" action="home.php" name="cust_edit">
	<input type="hidden" name="sql" value="cust_update">
	<input type="hidden" name="action" value="Update_customer">

	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
				<div class="span4">
					<div class="widget">
						<div class="widget-title">
							<h4> CUSTOMER EDIT FORM </h4>
							
						</div>
						<div class="padded">

			<?php
					
				include('admin/connection.php');
				
				$sl=$_POST['sl'];
				if(isset($sl)){
				
					$sql="SELECT * FROM tbl_customer where sl=$sl";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
						
						$count= odbc_num_rows($rs);
						
							while (odbc_fetch_row($rs))
							{
								$sl=odbc_result($rs,"sl");
								$cust_code=mb_strtoupper(odbc_result($rs,"cust_code"));
								$apex_code=mb_strtoupper(odbc_result($rs,"apex_code"));
								$cust_name=mb_strtoupper(odbc_result($rs,"cust_name"));
								$cust_address=mb_strtoupper(odbc_result($rs,"cust_address"));        
								$cust_contact=mb_strtoupper(odbc_result($rs,"cust_contact"));        
								$cust_Association_No=mb_strtoupper(odbc_result($rs,"cust_Association_No"));        
								$IM_responsable=odbc_result($rs,"IM_responsable");        
								$agent_responsible=mb_strtoupper(odbc_result($rs,"agent_responsible"));        
								$cust_Country=mb_strtoupper(odbc_result($rs,"cust_Country"));        
								$currency=mb_strtoupper(odbc_result($rs,"currency"));        
								$size_region=mb_strtoupper(odbc_result($rs,"size_region"));        
								$sample_cat=mb_strtoupper(odbc_result($rs,"sample_cat"));        

					echo '<table><tr>';
							
							echo '<td>Customer Code</td>';
							echo '<td><input type="text" class="input-150" name="cust_code" value="'.$cust_code.'" required="required" ></td></tr>';
							echo '<td>Apex Code</td>';
							echo '<td><input type="text" class="input-150" name="apex_code" value="'.$apex_code.'" required="required" ></td></tr>';
							echo '<tr><td>Customer Name</td>';
							echo '<td><input type="text" class="input-large" name="cust_name"  value="'.$cust_name.'" required="required" ></td></tr>';
							echo '<tr><td>Agent</td>';
							echo '<td><input type="text" class="input-large" name="agent_responsible"  value="'.$agent_responsible.'" required="required" ></td></tr>';
							echo '<tr><td>Address</td>';
							echo '<td><input type="text" class="input-500" name="cust_address" value="'.$cust_address.'" ><td></tr>';
							echo '<tr><td>Country</td>';
								require("admin/connection.php");
											$sql="SELECT country_name FROM tbl_countries";	
											$rs=odbc_exec($conn_db,$sql);
											if(!$rs)
												{exit("Error in SQL".$rs);}
												 $type_ahead_data='';
												while (odbc_fetch_row($rs))
												{
													$srf_no=odbc_result($rs,"country_name");					
													$type_ahead_data.="&quot;".$srf_no."&quot;,";
												}
											$type_ahead_data=rtrim($type_ahead_data,",");	
										?>
									<td>
									<input value="<?php echo $cust_Country; ?>" id="cust_Country" data-items="10" data-provide="typeahead" autocomplete="off" name="cust_Country" placeholder="" data-source="[<?php echo $type_ahead_data;?>]" type="text">
									
								<td></tr>
								<tr>
									<td>Currency</td>
									<td align="left">
										<select name="currency" id="currency" class="input-currency">
											<option value="EURO" <?php if($currency=='EURO') echo "selected"?> > EURO </option>
											<option value="USD" <?php if($currency=='USD') echo "selected"?> > USD </option>
										</select>
									</td>
								</tr>
							<?php	
							
							echo '<tr><td>Contact</td>';
							echo '<td><input type="text" name="cust_contact" value="'.$cust_contact.'"></td></tr>';
							echo '<tr><td>Cust Association No</td>';
							echo '<td><input type="text" name="cust_Association_No" value="'.$cust_Association_No.'"></td></tr>';
							?>
								<tr>
									<td>Size</td>
									<td align="left">
										<select name="size_region" id="size_region" class="input-currency">
											<option value="EUR" <?php if($size_region=='EUR') echo "selected"?> > EUR </option>
											<option value="US" <?php if($size_region=='US') echo "selected"?> > US </option>
										</select>
									</td>
								</tr>
								<tr>
									<td>Sample Category</td>
									<td align="left">
										<select name="sample_cat" id="sample_cat" class="input-currency">
											<option value="KEEP SAMPLE" <?php if($sample_cat=='KEEP SAMPLE') echo "selected"?> > KEEP SAMPLE </option>
											<option value="GLOBAL SAMPLE" <?php if($sample_cat=='GLOBAL SAMPLE') echo "selected"?> > GLOBAL SAMPLE </option>
											<option value="TAG SAMPLE" <?php if($sample_cat=='TAG SAMPLE') echo "selected"?> > TAG SAMPLE </option>
										</select>
									</td>
								</tr>
							<?php
							echo '<tr><td>IM Responsable</td>';
							echo '<td>	<select name="IM_responsable">';
							
							include('admin/connection.php');
							$query="SELECT * FROM tbl_user";
							$rs=odbc_exec($conn_db,$query);
							
							while (odbc_fetch_row($rs))
							{
								$user_id=odbc_result($rs,"user_id");
								$user_name=odbc_result($rs,"user_name");
								?>
								<option value='<?php echo $user_id; ?>'<?php if($IM_responsable==$user_id) echo "selected"; ?>><?php echo $user_name; ?></option >
								<?php
							}
							echo "</select>";
							echo'</td></tr>';
							echo '<input type="hidden" name="sl" value="'.$sl.'">';
							echo '</table>';
						}
							echo '</form>';
							
							echo '
							<button type="submit" id="customer_edit_submit" value="Save">
								<a  id="save"><img alt="" src="images/save.png" title="Save"></a>
							</button>';
			}
	
}


function customer_update(){
	
	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$action=$_POST['action'];
	$sl=$_POST['sl'];
	$cust_code=$_POST['cust_code'];
	$apex_code=$_POST['apex_code'];
	$cust_name=$_POST['cust_name'];
	$cust_address=$_POST['cust_address'];
	$cust_contact=$_POST['cust_contact'];
	$cust_Association_No=$_POST['cust_Association_No'];
	$IM_responsable=$_POST['IM_responsable'];
	$agent_responsible=$_POST['agent_responsible'];
	$cust_Country=$_POST['cust_Country'];
	$currency=$_POST['currency'];
	$size_region=$_POST['size_region'];
	$sample_cat=$_POST['sample_cat'];
	if(isset($action) && $action=='Update_customer'){
		$sql="UPDATE tbl_customer
			SET
				 cust_code='$cust_code'
				,apex_code='$apex_code'
				,cust_name='$cust_name'
				,cust_address='$cust_address'
				,cust_contact='$cust_contact'
				,cust_Association_No='$cust_Association_No'
				,IM_responsable='$IM_responsable'
				,agent_responsible='$agent_responsible'
				,cust_Country='$cust_Country'
				,currency='$currency'
				,size_region='$size_region'
				,sample_cat='$sample_cat'
			WHERE sl=$sl
		";
		
	odbc_exec($conn_db,$sql);
	
		if (!odbc_error())
			{
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Customer '.$cust_name.' Update Successfully");	</script>';
			}
		else
			odbc_rollback($conn_db);

		odbc_close($conn_db);
	}

}




function customer_manual_upload_form(){
include "admin/connection.php";
	?>
<form method="POST" action="home.php" name="" enctype="multipart/form-data">
	
<div class="sidebar">
		<input type="hidden"  name="sql" value="add_cust_profile">
		<input type="hidden"  name="action" value="add_cust_profile">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<button type="submit" id="customer_entry_submit" value="Save">
		<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
		</button>
		<li>
		<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>

</div>

<div class="main-area">
	<div class="table-content">
		<div class="content">
			<div class="row">
				<div class="col-md-offset-3 col-md-6">
					<div class="widget">
						<div class="widget-title">
							Customer Manual
							<button type="submit" class="pull-right">Submit</button>
						</div>
						<div class="padded">
							<div class="row" >
								<div class="col-md-8">
									<select name="cust_code" class="form-control" id="cust_code_for_profile">
										<option></option>
										<?php
											include "admin/connection.php";
											$r=odbc_exec($conn_db, "SELECT * from tbl_customer");
											while (odbc_fetch_row($r)) {
												echo '<option value="'.odbc_result($r, "cust_code").'">'.odbc_result($r, "cust_name").'</option>';
											}
										?>
									</select>
								</div>
								<div class="col-md-4">
									<button id="category_add" type="button"><i class="fa fa-plus"></i> Add New</button>
								</div>
							</div>
							
							<table class="table" id="form_table">
							</table>	
					
						</div>
					</div>
					
					
                                 	
				</div> <!-- col-md-12 -->
			</div> <!-- row -->
		</div> <!-- end content -->
	</div> <!-- table-content -->
</div> <!-- main-area -->
</form>
<script>
	$("document").ready(function(){
		var opt_customer_file_category="<option></option>";
		$.ajax({
			url:"include/function_customer_manage.php",
			data:{token:"get_customer_file_category"},
			dataType:"JSON",
			success:function(data){
				
				$.each(data,function(i,j){
					opt_customer_file_category+='<option value="'+j+'">'+j+'</option>';
				})
			},
			complete:function(){
			//	create_row();
			}
		});

		function create_row(){
			var row='<tr>';
				row+='<td><select name="category[]" class="category" required>'+opt_customer_file_category+'</select></td>';
				row+='<td><input type="file" class="category_file" name="category_file" required></td>';
				row+='<td><button type="button" class="btn btn-mini remove_input btn-danger"><i class="fa fa-times"></i></button></td>';
				row+='</tr>';
			$("#form_table").append(row);
		}

		$("body").on("click","#category_add",function(){
			create_row();
		});

		$("body").on("change",".category",function(){
			var val=$(this).val().replace(/\ /g, '_');;

			$(this).closest("tr").find(".category_file").attr("name",val+"[]");
		});

		$("body").on("click",".remove_input",function(){
			$(this).closest("tr").remove();
		})


		$("body").on("change","#cust_code_for_profile",function(){
			var cust_code=$(this).val();
			
			if(cust_code!=""){
				$.ajax({
					url:"include/function_customer_manage.php",
					data:{token:"get_customer_files", cust_code:cust_code},
					beforeSend:function(){
							$("#form_table").html("");
					},
					dataType:"JSON",
					success:function(data){

						$.each(data,function(i,j){
							console.log(j);
							var row='<tr>';
								row+='<td><input type="hidden" name="remove_sl[]" class="sl">'+j.category+'</td>';
								row+='<td><a href="'+j.file_path+'">'+j.file_name+'</a></td>';
								row+='<td><button type="button" class="btn btn-mini btn-danger remove_sl" id="'+j.sl+'"><i class="fa fa-times"></i></button></td>';
								row+='</tr>';
							$("#form_table").append(row);

						})
					}
				})
			}

		});

		$("body").on("click",".remove_sl",function(){
			var sl=$(this).attr("id");
			
					$(this).closest("tr").find(".sl").val(sl);
					$(this).closest("tr").addClass("alert alert-danger");		
				
				
			$(this).toggle(
				function (){
					$(this).closest("tr").find(".sl").val("");
					$(this).closest("tr").removeClass("alert alert-danger");		
				},function (){
					$(this).closest("tr").find(".sl").val(sl);
					$(this).closest("tr").addClass("alert alert-danger");		
				}
				
				);
			
		})

	});
</script>

	<?php
}


function add_cust_profile(){

	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	include('admin/connection.php');
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$cust_code=$_POST["cust_code"];
	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$update_date=date("Y-m-d H:i:s");
	
	if(isset($_POST["category"]) && sizeof($_POST["category"])>0){

		$category=$_POST["category"];

		$cat=array_unique($category);
		foreach ($cat as $key => $value) {
		$fname=str_replace(" ", "_", $value);
			$file=$_FILES[$fname];


			 for ($i = 0; $i < count($file['name']); $i++) {
	            $name = $file['name'][$i];
	            if (strlen($name) > 0) {
	                list($txt, $ext) = explode(".", $name);

	                $ext = explode('.', basename($file['name'][$i]));
	                $target_path = "customer_files/";
	                $target_path = $target_path . $cust_code . "_" . $fname ."_". uniqid()."_".$name;

	                if (move_uploaded_file($file['tmp_name'][$i], $target_path)) {
	                	
	  				$Q="INSERT INTO tbl_customer_profile([cust_code]      ,[category]     ,[file_name]      ,[file_path]      ,[update_date]      ,[user_id]) VALUES('$cust_code','$value','$name','$target_path','$update_date','$user_id')";
	  				odbc_exec($conn_db, $Q);
	                }
	            }
	        }


		}
	} // end of $cat

	if(isset($_POST["remove_sl"])){
		$sls="";
		foreach ($_POST["remove_sl"] as $key => $value) {
			if($value!=""){
				$sls.=$value.",";
			}
		}
		if($sls!=""){
			$sl=rtrim($sls,",");

			odbc_exec($conn_db, "DELETE FROM tbl_customer_profile WHERE sl in($sl) ");
		}

	}

	if (!odbc_error())
			{
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Save Successfully");	</script>';
			}
		else
			odbc_rollback($conn_db);

		odbc_close($conn_db);


}

function customer_list_with_profile(){
	include("admin/connection.php");
	$q="SELECT * FROM tbl_customer";
	$rs=odbc_exec($conn_db, $q)
	?>
<style type="text/css">

span{
    font-size:15px;
}
.card a{
  text-decoration:none; 
  color: #0062cc;
  border-bottom:2px solid #0062cc;
  padding:3px;
  font-size: 15px;
}
.box{
    padding:6px 0px;
}

.box-part{
    background:#FFF;
    border-radius:0;
    padding:60px 10px;
    margin:30px 0px;
}
.text{
    margin:20px 0px;
}

.fa{
     color:#4183D7;
}
.card {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  margin: auto;
  text-align: center;
  font-family: arial;
  background:#FFF;
}

.title {
  color: grey;
  font-size: 18px;
}

.card button  {
  border: none;
  outline: 0;
  display: inline-block;
  padding: 8px;
  color: white;
  /*background-color: #E8EAED;*/
  text-align: center;
  cursor: pointer;
  width: 100%;
  font-size: 18px;
  color:#000;
  background-image: linear-gradient(to right, gray , white);
  
}

.card p {
	text-align: left;
	padding-left: 5px;
}


button:hover, a:hover {
  opacity: 0.7;
}

.table-borderless > tbody > tr > td ,
.table-borderless > tbody > tr > td {
    border: none !important;
}


</style>


<div class="sidebar">
		<input type="hidden"  name="sql" value="add_cust_profile">
		<input type="hidden"  name="action" value="add_cust_profile">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<button type="submit" id="customer_entry_submit" value="Save">
		<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
		</button>
		<li>
		<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>

</div>

<div class="main-area">
	<div class="table-content">
		<div class="content">
			<div class="widget">
				<div class="widget-title">
					Customer Manual
				</div>
				<div class="padded">
			<table width="100%" class="table-datatable" id="datatable-4">
				<thead><tr>
					<th></th>
				</tr>
				</thead>
				<tbody>
			<?php
			while (odbc_fetch_row($rs)) {
				$cust_code=odbc_result($rs, "cust_code");

			
			?>
			<tr ><td style="padding:10px;">
			<div class="row-fluid">

				<div class="col-md-4">
                        
                       <div class="card">

						  <button><h3><?php echo odbc_result($rs, "cust_name");?></h3></button>
						  <p class="title"><?php echo odbc_result($rs, "cust_code") ." [".odbc_result($rs, "apex_code");?>]</p>
						  <address style="padding-left:10px; ">
						  <p><?php echo odbc_result($rs, "cust_Country");?><br/>
						  	<?php echo odbc_result($rs, "cust_address");?></p>
						  </address>
						  <div style="margin: 24px 0;">
						    <?php echo odbc_result($rs, "agent_responsible");?>
						 </div>
						</div>
                        
				</div>
				<div class="col-md-8 card">
					<h3>Category Wise Attachment</h3>
               				
							
							
						<?php

						$q="SELECT [sl]      ,[cust_code]      ,[category]      ,[file_name]      ,[file_path]      ,[update_date]      ,[user_id]  FROM [tbl_customer_profile] WHERE cust_code='$cust_code' order by category ";
							$r=odbc_exec($conn_db,$q);
							
							$chk_cat="";
							while (odbc_fetch_row($r)) {
								$sl=odbc_result($r, "sl");
								$cust_code=odbc_result($r, "cust_code");
								$category=odbc_result($r, "category");
								$file_name=odbc_result($r, "file_name");
								$file_path=odbc_result($r, "file_path");
								$update_date=odbc_result($r, "update_date");
								$user_id=odbc_result($r, "user_id");
								if($chk_cat=="" || $chk_cat!=$category){
									echo '<hr/><h4>'.$category.'</h4><hr/>';
								}
								echo '<p style="padding-left:20px;"><a href="'.$file_path.'">'.$file_name.'</a><span class="badge">'.$update_date.'</span></p>';
								$chk_cat=$category;

							}

						?>
					
				</div>		
				
		</div>
	</td>
</tr>
			<?php
			} // end customer while loop
			?>
			</tbody>
		</table>
	</div>
		</div>
	</div>
	</div>
</div>



	<?php
}
?>

<script type="text/javascript">
// Run Datables plugin and create 3 variants of settings
function AllTables(){
	TestTable1();
	TestTable2();
	TestTable3();
	TestTable4();
//	LoadSelect2Script(MakeSelect2);
}
$(document).ready(function() {
	// Load Datatables and run plugin on tables 
	LoadDataTablesScripts(AllTables);
	// Add Drag-n-Drop feature
	//WinMove();
	
});
</script>
