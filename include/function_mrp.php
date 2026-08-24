<?php

function mrp_form(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=mrp_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<button type="submit"  id="mrp_data" value="Save">
				<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
			</button>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">
	<div class="table-content">		
				<input type="hidden" name="sql" value="mrp_data_submit_for_save">
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
		
		<!--Start MRP Order Receive -->
			<div class="span12">
				<div class="widget">
					<div class="widget-title">
						<h5>Released Order From OM</h5>
					</div>
			
					<div class="padded">
						<?php
					
							include('admin/connection.php');
								
								/* Get MRP Status from Basic Setup */
							
								$sql="SELECT * FROM tbl_mrp_status";
									$rs=odbc_exec($conn_db,$sql);
									$status_mrp=array();
									if(!$rs)
										{exit("Error in SQL".$rs);}
										
										 while (odbc_fetch_row($rs))
											{
												$status_mrp[]= odbc_result($rs,"mrp_status");
											}
								/* /////////// */
								
								/* Get release order data from OM */

								$sql="SELECT troo.* FROM [tbl_released_order_om] troo
									LEFT JOIN [tbl_om_data_for_mrp] todfm
									ON troo.order_id =todfm.order_id
									WHERE todfm.order_id NOT IN(SELECT Order_id FROM tbl_mrp_data) ";
									
								echo '<div class="table-responsive">
									  <table class="table table-condensed table-bordered">
										<thead>
											<th>Order ID</th>
											<th>Customer Name</th>
											<th>Shop Order No</th>
											<th>Article</th>
											<th>Last</th>
											<th>MRP Status</th>
											<th>Remarks</th>
										</thead>
									  ';
								
								$rs=odbc_exec($conn_db,$sql);
								if($rs)
									{
									$i=0;
										while (odbc_fetch_row($rs))
										{
											$order_id=odbc_result($rs,"order_id");
											echo '
													<tr>
														<td><input type="checkbox" class="chkboxs" name="chkbox[]" id="'.$i.'" value="'.$i.'" checked/><input type="hidden" name="order_id'.$i.'" value="'.$order_id.'"/> '.$order_id.'</td>
														<td>'.odbc_result($rs,"cust_name").'</td>
														<td>'.odbc_result($rs,"shop_order_no").'</td>
														<td>'.odbc_result($rs,"apex_sales_part").'</td>
														<td>'.odbc_result($rs,"last").'</td>
														<td>
															<select name="mrp_status'.$i.'" >';
															foreach ($status_mrp as $key => $val) {
																echo '<option value="'.$val.'">'.$val.'</option>';
															}

											echo '			</select>
														</td>
														<td> <input type="text" class="" id="mrp_remarks" name="mrp_remarks'.$i.'" /></td>
													</tr>';
											$i++;	
										}
									}
								echo '</table>
									</div>
									';
							?>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
<?php
}

function mrp_data_submit_for_save(){


include('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$action=$_POST['action'];
		$sql="INSERT INTO tbl_mrp_data(
				order_id, mrp_status, mrp_remarks,
				 user_id, entry_date
				)
			VALUES";
		$values='';	
		foreach($_POST['chkbox'] as $i){
				
				$order_id=clean($_POST['order_id'.$i]);
				$mrp_status=clean($_POST['mrp_status'.$i]);
				$mrp_remarks=clean($_POST['mrp_remarks'.$i]);
				$user_id= $_SESSION["SESS_MEMBER_ID"];
				$entry_date= date('Y-m-d H:i:s');
			
			$values.=",($order_id, '$mrp_status', '$mrp_remarks',
				 '$user_id', '$entry_date')";
				
		}
		$trim_value=substr($values,1);
		$sql.=$trim_value;
		
		if(isset($_POST['chkbox'])){
				odbc_exec($conn_db,$sql);
		}
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' in MRP Table Save Successfully");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}



function mrp_data_search____(){
?>

	<div class="sidebar">
		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=mrp_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">
							
				<div class="widget">
					<div class="widget-title">
						<h5>MRP Data List for Update Form</h5>
					</div>
			
					<div class="padded">
						<form method="POST" action="home.php">
							<input type="hidden" name="sql" value="mrp_data_search_SQL"/>
							<button type="submit">Show Data </button>
							
						</form>
					</div>
				</div>
			</div>
		</div>
		</div>
	</div>
</div>

<?php

}


function mrp_data_search_result(){
?>

	<div class="sidebar">
		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=mrp_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">
							
				<div class="widget">
					<div class="widget-title">
						<h5>MRP Data List for Update Form</h5>
					</div>
			
					<div class="padded ">
					
					<?php
					
											
					include('admin/connection.php');
					$user_id= $_SESSION['SESS_MEMBER_ID'];
					
					$sql="SELECT a.[sl]
						  ,a.[order_id]
						  ,b.[shop_order_no]
						  ,a.[mrp_status]
						  ,a.[mrp_remarks]
						  ,a.[user_id]
						  ,a.[entry_date]
					  FROM [tbl_mrp_data] a
					  LEFT JOIN [tbl_released_order_om] b
					  ON a.[order_id]=b.[order_id]
					  ";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
							
							echo "<table class='table table-bordered table-striped table-hover table-heading table-datatable'>";
							echo "<thead>
								<tr>
								<th>Order ID</th>
								<th>Shop Order No</th>
								<th>MRP Status</th>
								<th>Remarks</th>
								<th>Action</th>
								<tr>
								</head>
								<tbody>
								";
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$shop_order_no=odbc_result($rs,"shop_order_no");
							$mrp_status=odbc_result($rs,"mrp_status");
							$mrp_remarks=odbc_result($rs,"mrp_remarks");
							
							echo "<tr><td><input type='checkbox' name='mpr_checked_order[]' value='".$order_id."'>".$order_id."</td>";
							echo "<td>".$shop_order_no."</td>";
							echo "<td>".$mrp_status."</td>";
							echo "<td>".$mrp_remarks."</td>";
							
							echo "<td><form method='POST' action='home.php' id='rmp_data_edit' name='om_data_edit'><input type='hidden' name='sql' value='rpm_data_update_form'>
							<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' id='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
					
					}
					?>
					</tbody>
					</table>
					</div>
				</div>
			</div>
		</div>
		</div>
	</div>
</div>

<?php

}


function mrp_data_update_form(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	$order_id=$_POST['order_id'];
	
	
	include('admin/connection.php');
					
					$sql="SELECT [sl]
						  ,[order_id]
						  ,[mrp_status]
						  ,[mrp_remarks]
						  ,[user_id]
						  ,[entry_date]
					  FROM [tbl_mrp_data] where  order_id=$order_id ";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$mrp_status=odbc_result($rs,"mrp_status");
							$mrp_remarks=odbc_result($rs,"mrp_remarks");
							
							}
	?>
     


	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=mrp_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<button type="submit" id="om_data" value="Save">
						<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
			</button>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">
		
				<input type="hidden" name="sql" value="mrp_data_submit_for_update">
				<input type="hidden" name="action" value="Update">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				
						<div class="widget">
					<div class="widget-title">
						<h5>MRP Entry Form</h5>
					</div>
			
						<div class="padded">
						order Id :<input type="text" name="order_id" id="order_id" readonly class="input-small" value="<?php echo $order_id; ?>" /> <a href="#" id="order_detail_mrp_form" title="View OM Data Details">View OM Data</a>
						
						<table>
						
							<tr><td  >MRP Work Status</td></tr>
							<tr><td ><select name="mrp_status" id="mrp_status" >
								<option value="<?php echo $mrp_status; ?>"><?php echo $mrp_status; ?></option>
								<?php
									
									include('admin/connection.php');
									$sql="SELECT * FROM tbl_mrp_status";
										$rs=odbc_exec($conn_db,$sql);
										
										if(!$rs)
											{exit("Error in SQL".$rs);}
											
											 while (odbc_fetch_row($rs))
												{
													$mrp_status= odbc_result($rs,"mrp_status");
													echo '<option value="'.$mrp_status.'"> '.$mrp_status.' </option>';
												}
								?>
								
							</select></td>
							</tr>
							
							<tr><td >Remarks</td></td></tr>
							<tr><td> <input type="text" class="" id="mrp_remarks" name="mrp_remarks" value="<?php echo $mrp_remarks; ?>" /></td></tr>

						</table>
						</div>
					</div>
				</div>
			
				</form>
					
			<div class="span9" id="om_order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Order Details</h5>
					</div>
			
					<div class="padded">
						<div id="result_for_mrp" class="result_for_mrp">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
			
			
		</div>
		</div>
	</div>
</div>
						
					
<?php
					
					

}


function mrp_data_submit_for_update(){



include('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$action=$_POST['action'];
		$order_id=clean($_POST['order_id']);

		$mrp_status=clean($_POST['mrp_status']);
		$mrp_remarks=clean($_POST['mrp_remarks']);
		$user_id= $_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d H:i:s');

		if(isset($action)){
			
			$sql="UPDATE tbl_mrp_data
				  SET
				 mrp_status='$mrp_status'
				, mrp_remarks='$mrp_remarks'
				, user_id='$user_id'
				WHERE order_id=$order_id ";
				
				odbc_exec($conn_db,$sql);

		}


	
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' in MRP Table update Successfully");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}


// om search form



function mrp_order_search_form_(){

	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_order_release" id="im_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=mrp_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4> Search Form</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="mrp_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5>Select Order</h5>
					</div>
			
					<div class="padded">					
					<table>
						<tr>
							<td> Search From </td>
							<td>
							<select name="field_name" id="field_name" class="input-medium">
								<option value="order_id"> Order ID </option>
								<option value="shop_order_no"> Shop Order No </option>
								<option value="work_status"> Work Status </option>
								<option value="om_status"> OM Status </option>
								
							</select>	
							</td>
						</tr>
						<tr>
							<td> Like </td>
							<td> <input type="text" required="required" id="search" class="input-medium" name="search" /> </td>
						</tr>
					</table>
		

				
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span9" id="result_order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Search Result/s</h5>
					</div>
			
					<div class="padded">
						<div id="om_search_result" class="om_search_result">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
	</div>
</div>

<?php


}




?>


<script>

$(function(){
		
		
		
		$('#om_order_details').hide();
			$('#order_id').on("change", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			
			$('#om_order_details').fadeOut('first');
				$.get("om_order_for_mrp.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".result_for_mrp").html(data);
						
						$('#om_order_details').fadeIn('slow');
					} else {

						$("#result_for_mrp").html("");
						
					}
				});
			});
			
		
	$('#order_detail_mrp_form').on("click", function() {
			var q = $('#order_id').val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			
			$('#om_order_details').fadeOut('first');
				$.get("om_order_for_mrp.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".result_for_mrp").html(data);
						
						$('#om_order_details').fadeIn('slow');
					} else {

						$("#result_for_mrp").html("");
						
					}
				});
			});
				

// search result
		
					$('#ifs_entry_date').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#ifs_entry_date')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
		

});

</script>


<?php
//function mrp_update_list(){
function mrp_data_search(){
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
<form id="mrp_update_form" method="POST" action="home.php">
<input type="hidden" name="sql" value="mrp_update_form_submit">
<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
<div class="main-area">
	<div class="table-content">
		<div class="container">
			<div class="row">
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
							<h4>LIST FOR MRP STATUS UPDATE</h4>
						
						<!--
							<input type="checkbox" id="checkall" style="text-align:left;" />Check/Uncheck All.
						-->
							<div class="pull-right">
							
							
							MRP Work Status:
							<select name="mrp_status" id="mrp_status">
								<option></option>
								<?php
									
									require('admin/connection.php');
									$sql="SELECT * FROM tbl_mrp_status";
										$rs=odbc_exec($conn_db,$sql);
										
										if(!$rs)
											{exit("Error in SQL".$rs);}
											
											 while (odbc_fetch_row($rs))
												{
													$mrp_status= odbc_result($rs,"mrp_status");
													echo '<option value="'.$mrp_status.'"> '.$mrp_status.' </option>';
												}
								?>
								
							</select>
							Remarks:  <input type="text" class="" id="mrp_remarks" name="mrp_remarks" value="" />
							<a type="submit" id="mrp_status_update_btn" class="btn btn-info" > Update </a>
								
			
							</div>
							</div>
							
						<div class="padded"  >
							
							<?php
								require('admin/connection.php');
								
								$sql="SELECT a.[sl]
									  ,a.[order_id]
									  ,b.[apex_code]
									  ,b.[shop_order_no]
									  ,a.[mrp_status]
									  ,a.[mrp_remarks]
									  ,a.[user_id]
									  ,a.[entry_date]
								  FROM [tbl_mrp_data] a
								  LEFT JOIN [tbl_released_order_om] b
								  ON a.[order_id]=b.[order_id]
								  WHERE a.mrp_status<>'complete'
								  ";
									
							$rs=odbc_exec($conn_db,$sql);
					
								if(odbc_num_rows($rs)>0){
										
									/*echo '
									<table class="table table-condensed table-heading table-datatable" id="datatable-4">
										<thead>
											<tr>
												<th><label><input type="text" name="search_Order_ID" value="Order ID" class="search_init" /></label></th>
												<th><label><input type="text" name="search_Customer" value="Customer" class="search_init" /></label></th>
												<th><label><input type="text" name="search_shop_order_no" value="Shop Order No" class="search_init" /></label></th>
												<th><label><input type="text" name="search_MRP_Status" value="MRP Status" class="search_init" /></label></th>
												<th><label><input type="text" name="search_Remarks" value="Remarks" class="search_init" /></label></th>
											</tr>
										</thead>
										<tbody>
									
									';*/

									echo '
									<table class="table table-condensed table-heading table-datatable" id="datatable-3">
										<thead>
											<tr>
												<th><label>Order ID</label></th>
												<th><label>Customer</label></th>
												<th><label>Shop Order No</label></th>
												<th><label>MRP Status</label></th>
												<th><label>Remarks</label></th>
											</tr>
										</thead>
										<tbody>
									
									';
									
									while(odbc_fetch_row($rs)){
									$sl=odbc_result($rs,"sl");
									$order_id=odbc_result($rs,"order_id");
									$shop_order_no=odbc_result($rs,"shop_order_no");
									$mrp_status=odbc_result($rs,"mrp_status");
									$mrp_remarks=odbc_result($rs,"mrp_remarks");
									echo '<tr>
											<td><input type="checkbox" checked class="chkboxs" name="mrp_update_list_for_update[]" value="'.$order_id.'">'.$order_id.'</td>
											<td>'.odbc_result($rs,'apex_code').'</td>
											<td>'.$shop_order_no.'</td>
											<td>'.$mrp_status.'</td>
											<td>'.$mrp_remarks.'</td>
										 </tr>';									
									}
									echo '</tbody></table>';
									
								}
									
									?>

							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</form>

 <script type="text/javascript">
  $(document).ready(function(){

  
   //var dataTable = $('#datatable-4').dataTable();
   
  /*   $("#searchbox").keyup(function() {
		var val=$(this).val();
		console.log("test");
        $('#datatable-4').fnFilter(val);
    });    
   */
		$('body').on('click', '.chkbox', function() {
			
			//$("#mrp_status_update_btn").attr('disabled',!$('.chkbox').is(':checked'));
			
		});
		
		$('body').on('click', '#mrp_status_update_btn', function() {
			
			var mrp_status=$('#mrp_status').val();
			var mrp_remarks=$('#mrp_remarks').val();
			if(mrp_status!=''){
			
			$('#mrp_update_form').trigger('submit'); // submit the form
			
			}else{
			 alert("Somossa ase.");
			}
			
			
		});
	
	
			
	
}); 
</script>
 

<?php
}

function mrp_update_form_submit(){



include('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		if(isset($_POST['mrp_update_list_for_update'])){
			$mrp_status=clean($_POST['mrp_status']);
			$mrp_remarks=clean($_POST['mrp_remarks']);
			$user_id= $_SESSION["SESS_MEMBER_ID"];
			$entry_date= date('Y-m-d H:i:s');
			$order_list='';
			
			foreach($_POST['mrp_update_list_for_update'] as $key=>$value){
				$order_list.=",".$value;
			}
			
			$order_list=substr($order_list,1);
			
			 $sql="UPDATE tbl_mrp_data
				SET mrp_status='$mrp_status',
					mrp_remarks='$mrp_remarks'
				WHERE order_id in($order_list)";
		
		}
		odbc_exec($conn_db,$sql);
	
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert(" MRP Table update Successfully");	</script>';
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}

?>