
<?php

function sample_list_for_update_pd(){
	
ECHO '<div id="sample_info_edit" style="display:none">';	
	
	include('admin/connection.php');
	$query="SELECT * FROM [tbl_released_sample_info]   where release_status='RELEASED'";
	
	$rs=odbc_exec($conn_db,$query);
	echo '<div class="row-fluid">';
	echo '<div class="widget">';
	echo '<table class="table table-condensed table-datatable" id="datatable-1">
			<thead>
				<tr>
					<td>SAMPLE ID</td>
					<td>SEASON</td>
					<td>SAMPLE ORDER NO</td>
					<td>PD SERIAL NO</td>
					<td>BOM NO</td>
					<td>ARTICLE</td>
					<td>LAST</td>
					<td>ACTION</td>
				</tr>
			</thead>
		  <tbdoy>
		  ';
	while(odbc_fetch_row($rs)){
		echo '
			<tr>
				<td><a target="_blank" href="mmain.php?m=s_TS&id='.odbc_result($rs,"sample_order_id").'">'.odbc_result($rs,"sample_order_id").'</a></td>
				<td>'.odbc_result($rs,"season").odbc_result($rs,"season_year").'</td>
				<td>'.odbc_result($rs,"sample_order_no").'</td>
				<td>'.odbc_result($rs,"pd_sl_no").'</td>
				<td>'.odbc_result($rs,"BOM_NO").'</td>
				<td>'.odbc_result($rs,"apex_sales_part").'</td>
				<td>'.odbc_result($rs,"last").'</td>
				<td>
					<form method="POST" name="sample_info_edit" action="techsheet.php">
						<input type="hidden" name="sql" value="pd_sample_info_edit"/>
						<input type="hidden" name="sample_order_id" value="'.odbc_result($rs,"sample_order_id").'">
						<input type="hidden" name="BOM_no" value="'.odbc_result($rs,"BOM_NO").'">
						<button type="submit" class="btn btn-small"><i class="fa fa-edit"></i></button>
					</form></td>
			</tr>
		';
	}
	echo '</tbody>
		</table>';
		
	echo '</div>
		</div>
		</div>
	';
	?>
	
	<script>
		$(function(){
			$( "#sample_info_edit" ).dialog({
				height:"auto",
				width:"auto",
				modal: true,
				title: "PENDING SAMPLE LIST",
				position:"top"
			});
		});
	</SCRIPT>
<?php
}

function pd_sample_update_form(){

?>
<!---BOM Search with material-->

<div id="bom_search_form" style="display:none">

	<div class="row-fluid">

		<div class="col-sm-12" style=" vertical-align: middle;">
			
			<div class="widget">
					<form id="bom_search_form_submit">
					
					<input type="hidden" name="token" value="bom_search_form_submit">
					
						<div class="padded">
						
						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label > ARTICLE</label>
									</span>		
								</div>
								<div class="col-sm-8">
								<!--
								<INPUT type="text" class="form-control" required="required" id="apex_sales_part" name="apex_sales_part" />
								-->
								<SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
										<?php
										include('admin/connection.php');

										$sql="SELECT distinct apex_sales_part FROM [tbl_BOM] order by apex_sales_part";

										$rs=odbc_exec($conn_db,$sql);
										if(!$rs)
										{exit("Error in SQL".$rs);}

											while (odbc_fetch_row($rs))
											{
												$apex_sales_part=odbc_result($rs,"apex_sales_part");
												
												echo '<option value="'.$apex_sales_part.'">'.$apex_sales_part.'</option>';
											}
										?>
										</select>									
								</div>
							</div>					  
						</div>

						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label >LAST</label>
									</span>		
								</div>
								<div class="col-sm-8">
									<input type="text" name="last" class="populate form-control pull-right" id="last" />
									
								</div>
							</div>					  
						</div>
					
				
						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label ><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
									</span>		
								</div>
								<div class="col-sm-8">
									<input name="upper_leather" class="populate form-control pull-right" id="upper_leather" />
								</div>
							</div>					  
						</div>
						
						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label ><input type="checkbox" name="chk_upper_lining" value="chk_upper_lining"/> LINING</label>
									</span>		
								</div>
								<div class="col-sm-8">
									<input name="lining" class="populate form-control pull-right" id="lining" />
								</div>
							</div>					  
						</div>
						
						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label ><input type="checkbox" name="chk_socks" value="chk_socks"/> SOCKS</label>
									</span>		
								</div>
								<div class="col-sm-8">
									<input name="socks" class="populate form-control pull-right" id="socks" />
								</div>
							</div>					  
						</div>
					

					</div>
						
					</form>	
			</div>
			
			</div>
		
	</div>
		
</div>

<!---BOM Search with material END-->

<div id="win_bom_search_result" style="display:none">

	<div class="row form-group">
		<div class="col-sm-12" style=" vertical-align: middle;">
			<div class="text-center msg" style=" vertical-align: middle;">
			</div>
			<div id="data_bom_search_result" style="height: 400px; width=100% overflow: scroll; "></div>
			
		</div>
	</div>
</div>

<?php 

if(isset($_POST['sample_order_id'])){

$sample_order_id=$_POST['sample_order_id'];

 $sql="SELECT 
	[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
	  ,[article_order_type]
      ,[BOM_no]
      ,[bom_status]
      ,[release_status]
	  ,[season]
	  ,[season_year]
   FROM tbl_released_sample_info WHERE sample_order_id=$sample_order_id";

$rs=odbc_exec($conn_db,$sql);

while(odbc_fetch_row($rs)){
	
	$sample_order_id=odbc_result($rs,"sample_order_id");
    $sample_order_no=odbc_result($rs,"sample_order_no");
      $cust_code=odbc_result($rs,"cust_code");
      $cust_name=odbc_result($rs,"cust_name");
      $apex_sales_part=odbc_result($rs,"apex_sales_part");
      $old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
      $last=odbc_result($rs,"last");
      $pair=odbc_result($rs,"pair");
      $size=odbc_result($rs,"size");
      $sock_label=odbc_result($rs,"sock_label");
      $sock_design=odbc_result($rs,"sock_design");
	  
      $request_date=date("Y-m-d",strtotime(odbc_result($rs,"request_date")));
	  if($request_date=='1970-01-01'){
		  $request_date='';
	  }
	   $delivery_date=date("Y-m-d",strtotime(odbc_result($rs,"delivery_date")));
	  if($delivery_date=='1970-01-01'){
		  $delivery_date='';
	  }
     $pd=odbc_result($rs,"pd");
	  $dispatch_date=date("Y-m-d",strtotime(odbc_result($rs,"dispatch_date")));
	  if($dispatch_date=='1970-01-01'){
		  $dispatch_date='';
	  }
      $sample_status=odbc_result($rs,"sample_status");
      $approval=odbc_result($rs,"approval");
      $agent_responsable=odbc_result($rs,"agent_responsable");
      $remarks=odbc_result($rs,"remarks");
      $picture=odbc_result($rs,"picture");
      $valid=odbc_result($rs,"valid");
      $user_name=odbc_result($rs,"user_name");
      $entry_date=odbc_result($rs,"entry_date");
      $update_date=odbc_result($rs,"update_date");
      $sample_type=odbc_result($rs,"sample_type");
      $awb_no=odbc_result($rs,"awb_no");
	 $approved_date=date("Y-m-d",strtotime(odbc_result($rs,"approved_date")));
	  if($approved_date=='1970-01-01'){
		  $approved_date='';
	  }
      $remarks2=odbc_result($rs,"remarks2");
      $remarks3=odbc_result($rs,"remarks3");
      $awb_no2=odbc_result($rs,"awb_no2");
      $sample_cat=odbc_result($rs,"sample_cat");
      $sample_cat_status=odbc_result($rs,"sample_cat_status");
	  $sample_cat_status_date=date("Y-m-d",strtotime(odbc_result($rs,"sample_cat_status_date")));
	  if($sample_cat_status_date=='1970-01-01'){
		  $sample_cat_status_date='';
	  }
      $pd_sl_no=odbc_result($rs,"pd_sl_no");
      $article_order_type=odbc_result($rs,"article_order_type");
	  
      $BOM_no=odbc_result($rs,"BOM_no");
      $bom_status=odbc_result($rs,"bom_status");
      $release_status=odbc_result($rs,"release_status");
      $season=odbc_result($rs,"season");
      $season_year=odbc_result($rs,"season_year");
}
	
}
?>

<form method="POST" name="pd_sample_info_update_submit" action="techsheet.php" enctype="multipart/form-data" >
<input type="hidden" name="sql" value="pd_sample_info_update_submit">
	<input type="hidden" name="action" value="Update">
	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>
		<li>
			<a><button class="btn-link"><span><i class="fa fa-save fa-2x text-center"></i></span> </button></a>
		</li>
		<li style="text-align:center;">
				<a class="mdl_material_add" title="Add New MDL Code"><i class="fa fa-plus fa-2x"></i></a>
		</li>
				
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		 <span id="load"></span>
	</ul>
	</div><!---sidebar-->
	
	<div class="main-area">
		<div class="table-content">
			
			<div class="row-fluid">
				<div class="col-sm-4">
					<div class="panel panel-info">
						<div class="panel-heading">
							<STRONG> Sample Update Form </STRONG>
							<span class="pull-right">
							Sample :<?php echo $sample_order_id; ?>
							<input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
							</span>
							<input type="hidden" name="bom_status" value="<?php echo $bom_status;?>">
							
						</div>
						<div class="panel-body">
							BOM :<input type="text" name="BOM_ID" class="input-mini" readonly required="required" id="BOM_ID" value="<?php echo $BOM_no; ?>" />
							<div class="pull-right">		
								SEASON : 
									<select class="input-mini" name="season" required>
										<option <?php if($season=='') echo "selected"; ?>></option>
										<option value="SS" <?php if($season=='SS') echo "selected"; ?>>SS</option>
										<option value="AW" <?php if($season=='AW') echo "selected"; ?>>AW</option>
									</select>
									<select class="input-mini" name="season_year" required>
										<option <?php if($season_year=='') echo "selected"; ?>></option>
										<?php 
										$i=date("y")-1;
										$j=date("y")+2;
										for($i;$i<($j);$i++){
											echo '<option value="'.$i.'"'. ($season_year==$i?"selected":"").'>'.$i.'</option>';
										}
										?>
									</select>
									<input type="checkbox" name="chk_complete" id="chk_complete" value="COMPLETE"> Complete
							</div>
							<div class="row-fluid">
							
							<div class="col-sm-12">
							<div class="form-control">
							
								<span class="label label-primary">CUSTOMER </span>
								
								<div class="pull-right">
								
								<SELECT  type="text" class="input-large"  name="cust_name">
								<option <?php if($cust_code=='') echo "selected"; ?> value="<?php echo $cust_code ?>"></option>	
								<?php
									$sql="SELECT * FROM tbl_customer Order by cust_name";
									
									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
										{exit("Error in SQL".$rs);}
											
											while (odbc_fetch_row($rs))
											{
												$sl=odbc_result($rs,"sl");
												$cust_code1=odbc_result($rs,"cust_code");
												$cust_name1=odbc_result($rs,"cust_name");					
												
												echo '<option value="'.$cust_code1.'"'.($cust_code1==$cust_code?"selected":"").' >'.mb_strtoupper($cust_name1).'</option>';
											}
								?>
								</select>
							</div>
							</div>
							</div>
							</div>
								
							<div class="row-fluid">
							
							<div class="col-sm-12">
								<div class="thumbnail">
								<table>
									<tr>
										<td><span class="label label-primary">Sample Order No. </span></td>
										<td>
											<input type="text" name="sample_order_no" class="input-medium" value="<?php echo $sample_order_no; ?>" />
										</td>
									</tr>
									<tr>
										<td><span class="label label-primary">Order Type</span></td>
										<td>
											<select type="text" name="sample_type" class="input-medium">
												<option value="Sales Sample" value="<?php if($sample_type=='Sales Sample'){echo "selected";} ?>"> Sales Sample </option>
												<option value="Confirmation Sample" <?php if($sample_type=='Confirmation Sample'){echo "selected";} ?>> Confirmation Sample </option>
												<option value="Publicity Sample" <?php if($sample_type=='Publicity Sample'){echo "selected";} ?>> Publicity Sample </option>
												<option value="Fair Sample" <?php if($sample_type=='Publicity Sample'){echo "selected";} ?>> Fair Sample </option>
												<option value="Fit Test Sample" <?php if($sample_type=='Publicity Sample'){echo "selected";} ?>> Fit Test Sample </option>
												<option value="Lab Test Sample" <?php if($sample_type=='Publicity Sample'){echo "selected";} ?>> Lab Test Sample </option>
												<option value="Development Sample" <?php if($sample_type=='Publicity Sample'){echo "selected";} ?>> Development Sample </option>
											</select>
										</td>
									</tr>
									<tr>
										<td>	
											<span class="label label-primary">No of Pair</span>
										</td>
										<td>
											<input type="text" name="pair" class="input-medium" required="required" value="<?php echo $pair; ?>"/>
										</td>
									</tr>
									<tr>
										<td>
										<span class="label label-primary">Size</span>
										</td>
										<td>
											<input type="text" name="size" class="input-medium" required="required"  value="<?php echo $size; ?>"/>
										</td>
									</tr>
									
									<tr>
										<td><span class="label label-primary">Sock Label</span></td>
										<td><input type="text" name="sock_label" class="input-medium"  value="<?php echo $sock_label; ?>" />
									</tr>
									<tr>
										<td><span class="label label-primary">Sock Design</span></td>
										<td><input type="text" name="sock_design" class="input-medium"  value="<?php echo $sock_design; ?>" /></td>
									</tr>
									<tr>
										<td><span class="label label-primary">Request Date</span></td>
										<td><input type="text" class="input-medium date_picker" id="request_date" name="request_date"  value="<?php echo $request_date; ?>" /></td>
									</tr>
									<tr>
										<td><span class="label label-primary">Delivery Date</span></td>
										<td><input type="text" class="input-medium date_picker" id="delivery_date" name="delivery_date"  value="<?php echo $delivery_date; ?>" /></td>
									</tr>
									
								</table>
								</div>
							</div>
							
							<div class="col-sm-12 ">
								<div class="thumbnail">
								<table>
									<tr>
										<td><span class="label label-primary">AWB No</span></td>
										<td><input type="text" id="awb_no" class="input-medium" name="awb_no"  value="<?php echo $awb_no; ?>" /></td>
									</tr>
									<tr>
										<td><span class="label label-primary">Dispatch Date</span></td>
										<td><input type="text" class="input-medium date_picker" id="dispatch_date"  name="dispatch_date"  value="<?php echo $dispatch_date; ?>" /></td>
									</tr>
									
									<tr>
										<td><span class="label label-primary">More AWB No(If any)</span></td>
										<td><input type="text" id="awb_no" class="input-medium" name="awb_no2"  value="<?php echo $awb_no2; ?>" /></td>
									</tr>
									
									<tr>
										<td><span class="label label-primary">PD</span></td>
										<td>
											<select name="pd" class="input-medium" >
												<option value="Apex" <?php if($pd=='Apex'){echo "selected";} ?> >Apex</option>
												<option value="GDS" <?php if($pd=='GDS'){echo "selected";} ?>>GDS</option>
											</select>
										</td>
									
									<tr>
										<td><span class="label label-primary">Sample Status</span></td>	
										<td>
											<select name="sample_status" class="input-medium">
												<option value="Not Received" <?php if($pd=='Not Received'){echo "selected";} ?> >Not Received</option>
												<option value="Received" <?php if($pd=='Received'){echo "selected";} ?>>Received</option>
											</select>
										</td>
									</tr>
									<tr>
										<td><span class="label label-primary">Approval</span></td>	
										<td>							
											<select name="approval" class="input-medium">
												<option value=""  <?php if($pd==''){echo "selected";} ?>></option>
												<option value="Yes" <?php if($pd=='Yes'){echo "selected";} ?>>Yes</option>
												<option value="No" <?php if($pd=='No'){echo "selected";} ?>>No</option>
												<option value="JUST FOR INFO" <?php if($pd=='JUST FOR INFO'){echo "selected";} ?>>JUST FOR INFO</option>
											</select>
										</td>
									</tr>
									<tr>
										<td><span class="label label-primary">Approved Date</span></td>
										<td><input type="text" class="input-medium date_picker" id="approved_date"  name="approved_date" value="<?php echo $approved_date;?>" /></td>
									</tr>
									
									<tr>
										<td> <span class="label label-primary">Agent Name</span></td>
										<td>
										<input type="text" id="agent_responsible" name="agent_responsable" class="input-medium"  value="<?php echo $agent_responsable;?>" >
									</tr>
									
									<tr>
										<td> <span class="label label-warning">PD Serial No</span></td>
										<td>
										<input type="text" name="pd_sl_no" class="input-medium"  value="<?php echo $pd_sl_no;?>" />
									</tr>
									
									<tr>
										<td> <span class="label label-warning">Article Order Type</span></td>
										<td>
										<select name="article_order_type" class="input-medium">
												<option value="OLD" <?php if($pd=='OLD'){echo "selected";} ?>>OLD</option>
												<option value="NEW" <?php if($pd=='NEW'){echo "selected";} ?>>NEW</option>
												
											</select>
									</tr>
									
									
								</table>
								</div>
							</div>
							
							<div class="col-sm-12">
								<div class="thumbnail">
								   <table>
									<tr>
										<td><span class="label label-primary"> Sample Category </span></td>
										<td><input type="text" name="sample_cat" id="sample_cat" class="input-medium" <?php echo $sample_cat; ?>/></td>
									</tr>
									 <tr>									 
									 <td><span class="label label-primary"> Status</span></td>
									 <td>	
									  <select name="sample_cat_status" class="input-medium">
										  <option value="" <?php if($sample_cat_status=='') echo "selected"; ?> ></option>
										  <option value="Available" <?php if($sample_cat_status=='Available') echo "selected"; ?>>Available</option>
										  <option value="Not Available" <?php if($sample_cat_status=='Not Available') echo "selected"; ?>>Not Available</option>
									  </select>
									 </td>
									</tr>
									
									 <tr>
									<td><span class="label label-primary"> Status Date</span></td>
									<td><input type="text" class="input-medium date_picker" name="sample_cat_status_date" id="sample_cat_status_date"  <?php echo $sample_cat_status_date; ?>/></td>
									</tr>
									</table>
								</div>
							</div>
							
							<div class="col-sm-2 col-md-12">
								<div class="thumbnail">
								  
									<span class="label label-primary"> Remarks</span>
									<textarea type="text" name="remarks"  class="form-control"><?php echo $remarks?></textarea>
									
									<span class="label label-primary"> Remarks2</span>
									<textarea type="text" name="remarks2"  class="form-control"><?php echo $remarks2?></textarea>
									
									<span class="label label-primary"> Remarks3</span>
									<textarea type="text" name="remarks3"  class="form-control"><?php echo $remarks3?></textarea>
									
								</div>
							</div>
							
							</div>
							
						</div>
					</div><!---panel-->
				</div><!---col-sm-4-->
				</div><!---col-sm-4-->
				
				<div class="col-sm-8">
					<div class="panel panel-info">
						<div id="details">
	<?php
	
$bom_no=$BOM_no;

/* table select for change */
 $condition='';
if($bom_status=='copied'){
	$bom_table='tbl_BOM_SAMPLE_TMP';
	$image_table='tbl_bom_img_path_sample_tmp';
	echo '<input type="hidden" name="bom_status" value='.$bom_status.'">';
	$condition="and a.sample_order_id=$sample_order_id";
}else{
	$bom_table='tbl_BOM';	
	echo '<input type="hidden" name="bom_status" value="">';
	$image_table='tbl_bom_img_path';	
}
	
		$sql="select top 1 a.* from
			$bom_table a
			WHERE a.BOM_NO='$bom_no'  $condition";
		
		$rs=odbc_exec($conn_db,$sql);
		if(!$rs)
			{exit("Error in SQL".$rs);}
				while (odbc_fetch_row($rs))
				{
					$BOM_NO=odbc_result($rs,"BOM_NO");
					$APEX_SALES_PART=odbc_result($rs,"APEX_SALES_PART");
					$LAST=odbc_result($rs,"LAST");
					$REVISION=odbc_result($rs,"REVISION");
					$ALTERNATIVENO=odbc_result($rs,"ALTERNATIVENO");
				}								

	?>

	<div class="row-fluid">	
		<div class="col-sm-12">
			<div class="widget">
				<div class="widget-title">
					<div class="row">
					<div class="col-sm-10">
						<strong>ARTICLE : </strong>
						<input type="text" readonly id="hidden_article" class="input-medium" name="hidden_article" value="<?php echo $APEX_SALES_PART; ?>" />
						<strong>LAST : </strong>
						<input type="text" readonly id="hidden_last" name="hidden_last" class="input-small" value="<?php echo $LAST; ?>"/>
						<strong>RIVISION : </strong>
						<input type="text" readonly id="hidden_revision" class="qty" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
						<strong>ALTERNATIVE :</strong>
						<input type="text" readonly id="hidden_alternation" class="qty" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
						
						<input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" >
						
					</div>
					<div class="col-sm-2 pull-right">
						<input type="checkbox"  name="create_copy" id="edit_bom_for_sample"> EDIT</button>
					</div>
				</div>
				</div>
				<div class="padded">
				<span id="load"></span>
	
				<div role="tabpanel">
					<ul class="nav nav-tabs" role="tablist">
								
					<?php
						
						$sql="SELECT * from tbl_element_section
								order by code";
							
							$rs=odbc_exec($conn_db,$sql);
							$i=0;
							if(!$rs)
								{exit("Error in SQL".$rs);}
									$section_array=array();
									while (odbc_fetch_row($rs))
									{
										$i++;
										$cls='';
										if($i==1){
											$cls="class='active'";
										}
										$section=trim(odbc_result($rs,"ELEMENT_SECTION"));
										
										echo '<li '.$cls.'><a href="#'.mb_strtoupper($section).'" data-toggle="tab" >'.mb_strtoupper($section).'</a></li>';
										$section_array[]=mb_strtoupper($section);
									}
						echo '<li><a href="#images" data-toggle="tab" >IMAGES</a></li>';
								
						?>
						
					</ul>
					
					<div class="tab-content">
					
					<!-- for dynamic tab sheet-->
					<?php
					$j=0;
						foreach($section_array as $key=>$sec){
						$j++;
						$act='';
						if($j==1){
						$act="in active";
						}
							echo '
							<div role="tabpanel" class="tab-pane fade '.$act.' " id="'.$sec.'">
									<div class="row-fluid">
									';
							
								$sql=" SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM
									   FROM 
											(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM 
												FROM tbl_part_material  b   
												LEFT OUTER JOIN $bom_table a 
												ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no' $condition
											) AA 
									  WHERE AA.section ='$sec' ORDER BY AA.ELEMENT_TYPE DESC,  AA.CODE ASC";
									  
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
										$section_array=array();
										$total=odbc_num_rows($rs);
										echo '<div class="widget">
												<div class="widget-title">
													<div class="row-fluid">
														<div class="col-xs-1 col-sm-1 " style=" text-align:center;">
															<label>Total:'.$total.'</label>
														</div>
														<div class="col-xs-3 col-sm-3 " style="text-align:right">
															<label>Element</label>
														</div>
														<div class="col-xs-4 col-sm-4">
															<label>Material</label>
														</div>
														<div class="col-xs-2 col-sm-2">
															<label>Quantity</label>
														</div>
														<div class="col-xs-2 col-sm-2">
															<label>UM</label>
														</div>
													</div>
												</div>
											  <div class="padded">	
											<div class="row-fluid section">		
													';
										
										while (odbc_fetch_row($rs))
										{
											$sl=odbc_result($rs,"SL");
											$code=odbc_result($rs,"CODE");
											$element=odbc_result($rs,"ELEMENT");
											$material=odbc_result($rs,"MATERIAL");
											$MATERIALDESC=odbc_result($rs,"MATERIALDESC");
											$um=odbc_result($rs,"UOM");
											$quantity=odbc_result($rs,"QUANTITY");
											$element_type=odbc_result($rs,"ELEMENT_TYPE");
											
											if($element_type=='COMMON'){
												$bgcolor="#645383";
											}else{
												$bgcolor="#5ABB5A";
											}
											
											$style='';
											if(strlen($material)>0)
												$style='style="color:GREEN;"';
											
											echo '
													<div class="row" >
														
														<div class="col-xs-1 col-sm-1 label " style="text-align:right; background-color:'.$bgcolor.';">
															<input type="hidden" name="element_sl[]" value="'.$sl.'" />
															<label>'.$code.'</label>
															<input type="hidden" name="code'.$sl.'" value="'.$code.'" />
															<input type="hidden" name="section'.$sl.'" value="'.$sec.'" />
															<input type="hidden" name="element'.$sl.'" value="'.$element.'" />
														</div>
														<div class="col-xs-3 col-sm-3 label " style="text-align:right; background-color:'.$bgcolor.';">
															<label>'.$element.'</label>
														</div>
														<div class=" col-sm-2">
															<input type="text" class="form-control material clr" '.$style.' id="material_'.$sl.'" name="material'.$sl.'" value="'.$material.'" disabled />
														</div>
														<div class=" col-sm-4">
															  
															  <input type="text" class="form-control MATERIALDESC clr" '.$style.' id="MATERIALDESC_'.$sl.'" name="MATERIALDESC'.$sl.'" value="'.$MATERIALDESC.'" disabled/>
																  
														</div>
													
													
														
														
														<div class="col-sm-1">
															<input type="text" class="form-control input-small clr" name="quantity'.$sl.'" id="quantity'.$sl.'" onkeypress="return isNumberKey(event)" '.$style.' value="'.$quantity.'" disabled />
														</div>
														<div class="col-sm-1">
															<input type="text" class="form-control input-mini clr" '.$style.'  name="um'.$sl.'" id="um'.$sl.'"   value="'.$um.'" disabled />
														</div>
													</div>'
												;
										}
								
							
							echo '</div>
							</div>
							</div>
							</div>
							</div>';
						}
					
					?>
					<!-- for dynamic tab sheet-->
				
<div role="tabpanel" class="tab-pane fade" id="images">
							
<div class="row-fluid">
		
		<div class="col-sm-12">
			<div class="widget">
				<div class="widget-title">
					Uploaded Image
				</div>
				<div class="padded">
				<?php
				
				$cdn="";
				if( $image_table=='tbl_bom_img_path_sample_tmp'){
					
					$cdn= "AND sample_order_id='$sample_order_id' ";
				}
echo			$sql=" SELECT [bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id] FROM $image_table WHERE bom_no='$bom_no' $cdn order by sl";
										
				$rs=odbc_exec($conn_db,$sql);
				if(!$rs)
					{exit("Error in SQL".$rs);}
			
				while(odbc_fetch_row($rs)){
					$field_name=trim(odbc_result($rs,'field_name'));
					$file_name=trim(odbc_result($rs,'file_name'));
					$file_path=trim(odbc_result($rs,'file_path'));
					if($file_path==''){
						$file_path='#';
					}
				?>
				<h3><?php echo $field_name; ?> :</h3><input type='file' name="<?php echo strtolower($field_name); ?>_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this,'<?php echo $field_name; ?>_img');" />
				<br/><input type="checkbox" name="chk_<?php echo $field_name; ?>" <?php if (strlen($file_name)<1) echo "checked='checked'"; ?>/> Check for Remove Image
				<img id="<?php echo $field_name; ?>_img" src="<?php echo $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />
					
				
				<?php
				
				}
				
				?>

				</div>
			</div>
	</div>
</div>

						
						
						</div>
						
				
					</div><!---panel-->
				</div><!---col-sm-4-->
				</div> <!--table-content-->
							<div>
								  
									<span class="alert alert-warning"> Remarks for Technical Sheet</span>
									<textarea type="text" rows="5" class="form-control" name="ts_remarks" id="ts_remarks" placeholder="This data will be saved when the complete option is checked."></textarea>
									
							</div>
				
		
	</div><!--main-area-->
	</form>
<!--
<script type="text/javascript" src="js/tinymce/tinymce.min.js"></script>
-->
<script type="text/javascript">
/* tinymce.init({
    selector: "textarea#ts_remarks",
    plugins: [
        "advlist autolink lists link image charmap print preview anchor",
        "searchreplace visualblocks code fullscreen",
        "insertdatetime media table contextmenu paste"
    ],
    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
}); */
</script>
<script>
	
	$(document).ready(function() {
		
		if($('#chk_complete').is(':checked')){
			$('#ts_remarks').attr('required',true);
		}else{
			$('#ts_remarks').attr('required',false);
		}
		
		 $('body').on('change','#chk_complete',function(){
			 var bom_id=$('#BOM_ID').val();
			 var hash="#";
			if($('#chk_complete').is(':checked')){
				
				 if(bom_id.indexOf(hash)!=-1){
					alert("You must need to check the edit checkbox.");
					$('#edit_bom_for_sample').attr('checked',true);
					
					if($('#edit_bom_for_sample').is(':checked')){
							$('.clr').removeAttr('disabled','disabled');
						}else{
							$('.clr').attr('disabled','disabled');
						}	
				}
			}
		 });
		
		 
		$('body').on('change','#edit_bom_for_sample',function(){
		if($('#edit_bom_for_sample').is(':checked')){
				
			if(confirm("Are you want to create a duplicate copy on this BOM???")==false){
			$(this).attr('checked',false);
			return;	
			}
		}else{
			if(confirm("Are you want to reload for remove your change???")==true){
						var bom=$('#BOM_ID').val();
						var hash="#";
						if(bom.indexOf(hash)!=-1){
							 location.reload(true);
						}else{
						$.ajax({
							url:'ajax/ajax_bom_for_sample.php',
							type:'get',
							data:{BOM_ID:bom},
							beforeSend: function(){
								$('#details').html('<i class="fa fa-spinner"></i>Reloading....');
							},
							success: function(result){
								$('#details').html(result);
								}
						});
						}
			return;	
			}
			
			
		}
		
		// $("#qc_ob_submit").attr('disabled',!$('.chk_qc').is(':checked'));
			
			if($('#edit_bom_for_sample').is(':checked')){
				$('.clr').removeAttr('disabled','disabled');
				
			}else{
				$('.clr').attr('disabled','disabled');
				
			}
			/* $('.clr').each(function(){
			
			}); */ 
		});
		
	
	$('body').on('blur','#apex_sales_part',function(){
					var src = $(this).val();
					$("#last").val(src);

						 $.ajax({                                      
							  url: 'ajax.php',                  //the script to call to get data          
							  type:'POST',
							 data:  { name:src, chk:"last" },          //you can insert url argumnets here to pass to api.php
															   //for example "id=5&parent=6"
							  dataType: 'json',                //data format      
							  success: function(data)          //on recieve of reply
							  {
								var x = data.old;           //get name
								var y = data.rtnlast;           //get name
								$("#old_apex_aritcle").val(x);
								$("#last").val(y);
							  } 
							  
							});	
						
				});
	
	$('#apex_sales_part').keypress(function(event){
				var x= event.which;
				if (x==32){
					
					var v=$(this).val();
					var n=$(this).attr('name');
					var n2=$('#last').attr('name');
					var v2=$('#last').val();
					var fid=$(this).attr('id');
					
					var data_src='<?php echo base64_encode("tbl_article_last"); ?>';
					var cri=  n +" LIKE '"+ v+"%'";
					search_helper(data_src,cri,n,fid);
					 $('#search_val').show();
					return false;
					}
				});
				
			$('#bom_no').keypress(function(event){
				var x= event.which;
				if (x==32){
					
					var v=$(this).val();
					var n=$(this).attr('name');
					var n2=$('#apex_sales_part').attr('name');
					var v2=$('#apex_sales_part').val();
					var fid=$(this).attr('id');
					var data_src='<?php echo base64_encode("tbl_BOM"); ?>';
					
					var cri= n2+"='"+v2+"' AND "+ n +" LIKE '"+ v+"%'";
					search_helper(data_src,cri,n,fid);
					 $('#search_val').show();
					return false;
				}
			});
			
				
		$('body').on('click','#bom_search',function(){
			$( "#bom_search_win" ).dialog({
				width: 400,
				modal: true,
				title: "Search BOM",
				buttons:
				{
					"Ok": function() {
				
						$( this ).dialog( "close" );
						
						var bom=$('#bom_no').val();
						$.ajax({
							url:'ajax/ajax_bom.php',
							type:'get',
							data:{BOM_ID:bom},
							beforeSend: function(){
								$('#details').html('<i class="fa fa-spinner"></i>Loading....');
							},
							success: function(result){
								$('#details').html(result);
								$('#BOM_ID').val(bom);
							}
						
					});
						
					},Cancel: function() {

						$( this ).dialog( "close" );
					
					}
				}
			});
	});
	
	var rdo_bom_no='';
	var rdo_alternate='';
	var str_revision='';
	var str_apex_sales_part='';
	
	
	/* On radio button click get article and revision Start*/
	
	$('body').on('change','.rdo_bom_no', function(){
		
		if($(this).is(':checked')){
			var radio_id=$(this).attr('id');
			rdo_bom_no=$(this).val();
			var part_id='#APEX_SALES_PART'+radio_id;
			
		}
	});
	
/* On radio button click get article and revision END*/


	$('body').on('click','#search_BOM',function(){
			$( "#bom_search_form" ).dialog({
				height: 400,
				width: 530,
				modal: true,
				title: "Search BOM",
				buttons:
				{
					"Ok": function() {
				
						$( this ).dialog( "close" );
							
						var formData = $('#bom_search_form_submit');
							$.ajax({
								url: "ajax/ajax_bom_search.php",
								type: "POST",
								data: formData.serialize(),
								async: false,
								beforeSend: function(){
								$('#win_bom_search_result').dialog({
									modal:true,
									width:900,
									height: 'auto',
								title: "Select One from the list.."});
	
								$('.msg').fadeIn();
								$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
								
							},
							success: function(data){
								$('.msg').fadeOut();
								
								$('#win_bom_search_result').dialog({
									
									buttons:{
										"Ok": function(){
											
											if($('.rdo_bom_no').is(':checked')){
											var bom= rdo_bom_no;
											console.log(bom);	
												$('.clr').val('');
												
												$.ajax({
														url:'ajax/ajax_bom_for_sample.php',
														//url:'ajax/ajax_bom.php',
														type:'get',
														data:{BOM_ID:bom},
														beforeSend: function(){
															$('#details').html('<i class="fa fa-spinner"></i>Loading....');
														},
														success: function(result){
															$('#details').html(result);
															$('#BOM_ID').val(bom);
														}
													
												});

												$( this ).dialog( "close" );
											}else{
												alert("Please any one combination first..");
											}
										},
										"Back": function(){
											$( "#bom_search_form" ).dialog("open");
											
											$( this ).dialog( "close" );
											
										}
									}
								}); 
							$('#data_bom_search_result').html(data);
									
							},
							error: function(){
								$('.msg').html("data loading error");
							}
						});
						
					},Cancel: function() {

						$( this ).dialog( "close" );
					
					}
				}
			});
	});
	
});
</script>

<?php
} 


function pd_sample_info_update_submit(){

include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;

	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	$action=$_POST['action'];
	
	$Return = odbc_autocommit($conn_db, FALSE);
	
	$customer=array();
	if(isset($action)==true && $action=='Update')	{
	
		
	$BOM_no=clean($_POST['BOM_ID']);
		$sample_order_id=clean($_POST['sample_order_id']);
		$sample_order_no=clean($_POST['sample_order_no']);
		$sample_type=clean($_POST['sample_type']);
		
		$season=clean($_POST['season']);
		$season_year=clean($_POST['season_year']);
		
		$cust_code='';
		$cust_name='';
		
		$cust_code=clean($_POST['cust_name']);
		
		if($cust_code<>''){

			$cust_name= mb_strtoupper(ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name"));
		}
		 
		$apex_sales_part=clean($_POST['hidden_article']);
		$old_apex_aritcle=ReturnFieldValue("tbl_article_last","apex_sales_part='$apex_sales_part'","[old_apex_article]");
		$last=clean($_POST['hidden_last']);
		
		$pair=clean($_POST['pair']);
		if($pair=='')
		$pair=0;
		
		$size=clean($_POST['size']);
		if($size=='')
		$size=0;
		
		$sock_label=clean($_POST['sock_label']);
		$sock_design=clean($_POST['sock_design']);
		$request_date=date("Y-m-d", strtotime(clean($_POST['request_date'])));
		$delivery_date=date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
		$awb_no=clean($_POST['awb_no']);
		$awb_no2=clean($_POST['awb_no2']);
		$dispatch_date=date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
		$pd=clean($_POST['pd']);
		$sample_status=clean($_POST['sample_status']);
		$approval=clean($_POST['approval']);
		$approved_date=date("Y-m-d", strtotime(clean($_POST['approved_date'])));
		
		$agent_responsable=clean($_POST['agent_responsable']);
		$pd_sl_no=clean($_POST['pd_sl_no']);
		
		$remarks=clean($_POST['remarks']);
		$remarks2=clean($_POST['remarks2']);
		$remarks3=clean($_POST['remarks3']);
	
		$sample_cat=clean($_POST['sample_cat']);
		$sample_cat_status=clean($_POST['sample_cat_status']);
		$sample_cat_status_date=date("Y-m-d",strtotime(clean($_POST['sample_cat_status_date'])));
			
		$user_name= $_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d');
		$update_date=  date('Y-m-d H:i:s');
		
		/* If material Change then create a bom  */
		
		$ref_no='';
		$bom_status='';
		$release_status='';
		
		if($_SESSION['SESS_AREA']=='PD'){
			$release_status='RELEASED';
		}else{
			$release_status='PLANNED';
		}

	
		$BOM_no=clean($_POST['BOM_ID']);
		$sample_order_no=clean($_POST['sample_order_no']);
		$sample_type=clean($_POST['sample_type']);
		
		
		$bom_status=$_POST['bom_status'];
		
		$user_name= $_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d');
		$update_date=  date('Y-m-d H:i:s');
		
		/* If material Change then create a bom  */
		
		$ref_no='';

		if (strpos($BOM_no,'#') == false) {
		$ref_no='';
		$bom_status='';

			$del_sql="DELETE FROM tbl_BOM_SAMPLE_TMP WHERE sample_order_id= $sample_order_id";
			odbc_exec($conn_db,$del_sql);
			$bom_status='';
			
			$BOM_NO=$BOM_no;
			
		}
		
if(isset($_POST['create_copy'])){
			
			//$ref_no=$BOM_no;
	
			if (strpos($BOM_no,'#') == false) {
			$ref_no=$BOM_no;
			
			$BOM_no=$BOM_no."#";
			
			}

			$bom_status='copied';
			$BOM_NO=$BOM_no;
				
			$del_sql="DELETE FROM tbl_BOM_SAMPLE_TMP WHERE sample_order_id= $sample_order_id";
			
			odbc_exec($conn_db,$del_sql);
			
			$element_sl=$_POST['element_sl'];
			$article=$_POST['hidden_article'];
			$last=$_POST['hidden_last'];
			$revision=$_POST['hidden_revision'];
			$alternate=$_POST['hidden_alternation'];
			
			$entry_date=date('Y-m-d');
			$value='';
			foreach($element_sl as $key => $sl){
				
				$element=$_POST['element'.$sl];
				$section=$_POST['section'.$sl];
				$code=$_POST['code'.$sl];
				$material=$_POST['material'.$sl];
				$MATERIALDESC=$_POST['MATERIALDESC'.$sl];
				$quantity=$_POST['quantity'.$sl];
				$rate=0;
				$apex_part_code='';
				
			//	echo '<br />'. $apex_part_code=ReturnFieldValue("tbl_mapped_material","[MATERIAL]='$material'","[OLD_PART_CODE]");
			
			$rate=0;
			//	echo '<br />'. $rate=ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG","PART_NO='$apex_part_code'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
			
				if($quantity==''){
					$quantity=0;
				}
				$um=$_POST['um'.$sl];
				
				if(strlen($material)>0){
				
				$value.=" ('$BOM_NO','$article','$last','$revision','$alternate',$sl,'$section','$code','$element','$material', '$MATERIALDESC','$um',$quantity,'$entry_date','$user_id',$rate, '$ref_no', '$sample_order_id') ,";
				}
			}
			 $value=rtrim($value,",");
			
			$sql="INSERT INTO [tbl_BOM_SAMPLE_TMP]
				   ([BOM_NO]
				   ,[APEX_SALES_PART]
				   ,[LAST]
				   ,[REVISION]
				   ,[ALTERNATIVENO]
				   ,[ELEMENT_ID]
				   ,[ELEMENT_SECTION]
				   ,[ELEMENT_CODE]
				   ,[ELEMENT]
				   ,[MATERIAL]
				   ,[MATERIALDESC]
				   ,[UOM]
				   ,[QUANTITY]
				   ,[CREATEDATE]
				   ,[user_id]
				   ,[RATE]
				   ,[REF_NO]
				   ,[sample_order_id]
				   )
			 VALUES
					$value";
					
			odbc_exec($conn_db,$sql);
		 
	//	} // create copy file end
				
		/* save data into sample_info table */
		
		$sql="UPDATE
		[tbl_released_sample_info]
        SET [sample_order_no]='$sample_order_no'
		,[sample_type]='$sample_type'					,[cust_code]='$cust_code'
		,[cust_name]='$cust_name'						,[apex_sales_part]='$apex_sales_part'
		,[old_apex_aritcle]='$old_apex_aritcle'			,[last]='$last'
		,[pair]=$pair									,[size]='$size'
		,[sock_label]='$sock_label'        				,[sock_design]='$sock_design'
		,[request_date]='$request_date'					,[delivery_date]='$delivery_date'
		,[awb_no]='$awb_no'								,[awb_no2]='$awb_no2'
        ,[pd]='$pd'										,[dispatch_date]='$dispatch_date'
		,[sample_status]='$sample_status'           	,[approval]='$approval'
		,[approved_date]='$approved_date'		   		,[agent_responsable]='$agent_responsable'
		,[pd_sl_no]='$pd_sl_no'		   					,[remarks]='$remarks'
		,[remarks2]='$remarks2'		   					,[remarks3]='$remarks3'
		,[sample_cat]='$sample_cat'						,[sample_cat_status]='$sample_cat_status'
		,[sample_cat_status_date]='$sample_cat_status_date',[BOM_no]='$BOM_NO'
		,[valid]=1										
		,[entry_date]='$entry_date'						,[bom_status]='$bom_status'
		,[season]='$season'								,[season_year]=$season_year
		WHERE [sample_order_id]=$sample_order_id;
		";
		   
		odbc_exec($conn_db,$sql);
		
		$sql="UPDATE
		[tbl_sample_info]
        SET [sample_order_no]='$sample_order_no'
		,[sample_type]='$sample_type'					,[cust_code]='$cust_code'
		,[cust_name]='$cust_name'						,[apex_sales_part]='$apex_sales_part'
		,[old_apex_aritcle]='$old_apex_aritcle'			,[last]='$last'
		,[pair]=$pair									,[size]='$size'
		,[sock_label]='$sock_label'        				,[sock_design]='$sock_design'
		,[request_date]='$request_date'					,[delivery_date]='$delivery_date'
		,[awb_no]='$awb_no'								,[awb_no2]='$awb_no2'
        ,[pd]='$pd'										,[dispatch_date]='$dispatch_date'
		,[sample_status]='$sample_status'           	,[approval]='$approval'
		,[approved_date]='$approved_date'		   		,[agent_responsable]='$agent_responsable'
		,[pd_sl_no]='$pd_sl_no'		   					,[remarks]='$remarks'
		,[remarks2]='$remarks2'		   					,[remarks3]='$remarks3'
		,[sample_cat]='$sample_cat'						,[sample_cat_status]='$sample_cat_status'
		,[sample_cat_status_date]='$sample_cat_status_date',[BOM_no]='$BOM_NO'
		,[valid]=1										
		,[entry_date]='$entry_date'						,[bom_status]='$bom_status'
		,[season]='$season'								,[season_year]=$season_year
		WHERE [sample_order_id]=$sample_order_id;
		";
		   
		odbc_exec($conn_db,$sql);
		
		/* Update Image Image */
		
			 $path="bom_img_sample_tmp/";
			 
			 
			if(SeekRecord("tbl_bom_img_path_sample_tmp"," sample_order_id=$sample_order_id")==false){
				
			echo $SQL="SELECT [sl]
				  ,[bom_no]
				  ,[field_name]
				  ,[file_name]
				  ,[file_path]
				  ,[entry_date]
				  ,[user_id]
			  FROM [tbl_bom_img_path]
			  WHERE bom_no='$ref_no'";
			  
			  $rs_i=odbc_exec($conn_db,$SQL);
			  $value='';
			
			  WHILE (odbc_fetch_row($rs_i)){
				  $file_name=odbc_result($rs_i,'file_name');
				  if($file_name!=''){
					list($txt, $ext) = explode(".", $file_name);	
					$ext = explode('.', $file_name);
					$file_new_name=uniqid($sample_order_id."_")."_".$txt. "." . $ext[count($ext)-1]; 
					$target_path = $path.$file_new_name;
					
					$field_name 	= odbc_result($rs_i,'field_name');
					$file_path 		= odbc_result($rs_i,'file_path');
					
					copy($file_path,$target_path); // Copy File From Reference BOM
					
					$value.="('$BOM_NO','$sample_order_id','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
				  }else{
					$value.="('$BOM_NO','$sample_order_id','$field_name','','','$entry_date','$user_id') ,";  
				  }
			  } // End WHILE
			  $value=rtrim($value,",");
			  $sql=" INSERT INTO [tbl_bom_img_path_sample_tmp]
					   ([bom_no]
					   ,[sample_order_id]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id])
					VALUES ". $value; 
			 odbc_exec($conn_db,$sql);
			 
		} // create copy file end
		
		if(isset($_POST['chk_SHOE'])){ // if checkbox is check then change the image.
	
		
		/* 	$x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id' AND  [field_name]='SHOE'","file_path");
			
			if($x_files!=''){
				
			unlink($x_files); // remove existing file.
				}
		 */
			if(isset($_FILES['shoe_img'])){
				$name=$_FILES['shoe_img']['name'];
				$target_path='';
				if(strlen($name)>0){
					list($txt, $ext) = explode(".", $name);	
					$ext = explode('.', basename( $_FILES['shoe_img']['name']));
					$file_new_name=uniqid($sample_order_id."_")."_".$txt. "." . $ext[count($ext)-1]; 
					$target_path = $path.$file_new_name;
					if(move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {
					
					image_format_convert($target_path);
					
				    $Query="  UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE  [sample_order_id]='$sample_order_id'
						AND  [field_name]='SHOE'";
					}						
				}
			}else{
				$Query="  UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='SHOE'";
				}
			odbc_exec($conn_db,$Query);	
		}

		/* shoe_img end */
		/* lebel_img */
		if(isset($_POST['chk_LABEL'])){ // if checkbox is check then change the image.
		/* 
			$x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id'AND  [field_name]='label'","file_path");
			
			if($x_files!="")
			unlink($x_files); // remove existing file.
		 */
			if(isset($_FILES['label_img'])){
				$name=$_FILES['label_img']['name'];
				$target_path='';
				if(strlen($name)>0){
					list($txt, $ext) = explode(".", $name);	
					$ext = explode('.', basename( $_FILES['label_img']['name']));
					$file_new_name=uniqid($sample_order_id."_")."_".$txt. "." . $ext[count($ext)-1]; 
					$target_path = $path.$file_new_name;
					if(move_uploaded_file($_FILES['label_img']['tmp_name'], $target_path)) {
					
						image_format_convert($target_path);
						
						$Query=" UPDATE  [tbl_bom_img_path_sample_tmp]
						   SET   [file_name]='$file_new_name'
								,[file_path]='$target_path'
						   WHERE [sample_order_id]='$sample_order_id'
							AND  [field_name]='label'";
					}						
				}
			}else{
					$Query=" UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='label'";
			}
			echo $Query;
			odbc_exec($conn_db,$Query);	
		}
		/* lebel_img end */
		/* socks_img */
		
		if(isset($_POST['chk_SOCKS'])){ // if checkbox is check then change the image.
	
			if(isset($_FILES['socks_img'])){
				$name=$_FILES['socks_img']['name'];
				$target_path='';
				if(strlen($name)>0){
					list($txt, $ext) = explode(".", $name);	
					$ext = explode('.', basename( $_FILES['socks_img']['name']));
					$file_new_name=uniqid($sample_order_id."_")."_socks." . $ext[count($ext)-1]; 
					$target_path = $path.$file_new_name;
					if(move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {
					
					image_format_convert($target_path);
					
					
					$Query=" UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE[sample_order_id]='$sample_order_id'
						AND  [field_name]='SOCKS'";

					}				
				}else{
					$Query=" UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE[sample_order_id]='$sample_order_id'
						AND  [field_name]='SOCKS'";
				}
	
	
				odbc_exec($conn_db,$Query);	
		
			}
			
		}
		/* socks_img end */
		
		/* outsole_img */
		if(isset($_POST['chk_OUTSOLE'])){ // if checkbox is check then change the image.
		
		/* 
			$x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id'AND  [field_name]='OUTSOLE'","file_path");
			
			if($x_files!='')
			unlink($x_files); // remove existing file.
		 */
			if(isset($_FILES['outsole_img'])){
				$name=$_FILES['outsole_img']['name'];
				$target_path='';
				if(strlen($name)>0){
					list($txt, $ext) = explode(".", $name);	
					$ext = explode('.', basename( $_FILES['outsole_img']['name']));
					$file_new_name=uniqid($sample_order_id."_")."_".$txt. "." . $ext[count($ext)-1]; 
					$target_path = $path.$file_new_name;
					if(move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {
					
					image_format_convert($target_path);
					
					$Query=" UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE 
					   [sample_order_id]='$sample_order_id'
						AND  [field_name]='OUTSOLE'";
					}						
				}else{
					$Query=" UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE 
					   [sample_order_id]='$sample_order_id'
						AND  [field_name]='OUTSOLE'";
				}
			}
			odbc_exec($conn_db,$Query);	
		}
		/* outsole_img end */
		/* Pictogram_img */
		
		if(isset($_POST['chk_PICTOGRAM'])){ // if checkbox is check then change the image.
		
			/* $x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id'AND  [field_name]='PICTOGRAM'","file_path");
			
			if($x_files!='')
			unlink($x_files); // remove existing file.
		 */
			if(isset($_FILES['pictogram_img'])){
				$name=$_FILES['pictogram_img']['name'];
				$target_path='';
				if(strlen($name)>0){
					list($txt, $ext) = explode(".", $name);	
					$ext = explode('.', basename( $_FILES['pictogram_img']['name']));
					$file_new_name=uniqid($sample_order_id."_".$BOM_NO."_")."_".$txt. "." . $ext[count($ext)-1]; 
					$target_path = $path.$file_new_name;
					if(move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {
					
					image_format_convert($target_path);
					
					
					$Query=" UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='PICTOGRAM'";

					}						
				}
			}else{
					$Query=" UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='PICTOGRAM'";
				}
			odbc_exec($conn_db,$Query);	
		}

	} // create a copy close	
		
		$new_bom_no=$BOM_NO;
		
		if(isset($_POST['chk_complete']) and $_POST['chk_complete']=='COMPLETE'){
			
			if(isset($_POST['create_copy'])){
			
			$last_bom_no=ReturnFieldValue("[tbl_serial_manage]","","[bom_id]");
			$new_bom_no=$last_bom_no+1;
			
			odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$new_bom_no");
			
			$sql="SELECT [BOM_NO]
			  ,[APEX_SALES_PART]
			  ,[LAST]
			  ,[REVISION]
			  ,[ALTERNATIVENO]
			  ,[ELEMENT_ID]
			  ,[ELEMENT_SECTION]
			  ,[ELEMENT_CODE]
			  ,[ELEMENT]
			  ,[MATERIAL]
			  ,[MATERIALDESC]
			  ,[UOM]
			  ,[QUANTITY]
			  ,[CREATEDATE]
			  ,[RATE]
			  ,[REF_NO]
			  ,[user_id]
		  FROM [tbl_BOM_SAMPLE_TMP]
		  WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
		  $srs=odbc_exec($conn_db,$sql);
		  $val="";
		  while(odbc_fetch_row($srs)){
			  $BOM_NO=$new_bom_no;
			  $APEX_SALES_PART=odbc_result($srs,"APEX_SALES_PART");
			  $LAST=odbc_result($srs,"LAST");
			  $REVISION=odbc_result($srs,"REVISION");
			  $ALTERNATIVENO=odbc_result($srs,"ALTERNATIVENO");
			  $ELEMENT_ID=odbc_result($srs,"ELEMENT_ID");
			  $ELEMENT_SECTION=odbc_result($srs,"ELEMENT_SECTION");
			  $ELEMENT_CODE=odbc_result($srs,"ELEMENT_CODE");
			  $ELEMENT=odbc_result($srs,"ELEMENT");
			  $MATERIAL=odbc_result($srs,"MATERIAL");
			  $MATERIALDESC=odbc_result($srs,"MATERIALDESC");
			  $UOM=odbc_result($srs,"UOM");
			  $QUANTITY=odbc_result($srs,"QUANTITY");
			  $RATE=odbc_result($srs,"RATE");
			  $REF_NO=odbc_result($srs,"REF_NO");
			  $CREATEDATE=$entry_date;

			  $val.="('$BOM_NO','$APEX_SALES_PART','$LAST','$REVISION','$ALTERNATIVENO','$ELEMENT_ID','$ELEMENT_SECTION','$ELEMENT_CODE','$ELEMENT','$MATERIAL','$MATERIALDESC','$UOM',$QUANTITY,'$CREATEDATE','$user_id',$RATE,'$REF_NO') ,";
		  }
		  $val=rtrim($val,",");
		  $query=" INSERT INTO [tbl_BOM]
				   ([BOM_NO]
				   ,[APEX_SALES_PART]
				   ,[LAST]
				   ,[REVISION]
				   ,[ALTERNATIVENO]
				   ,[ELEMENT_ID]
				   ,[ELEMENT_SECTION]
				   ,[ELEMENT_CODE]
				   ,[ELEMENT]
				   ,[MATERIAL]
				   ,[MATERIALDESC]
				   ,[UOM]
				   ,[QUANTITY]
				   ,[CREATEDATE]
				   ,[user_id]
				   ,[RATE]
				   ,[ref_no])
			VALUES $val";
			odbc_exec($conn_db,$query); // Save into Bom Table
			
			/* Copy Image */
			$path = "bom_img/";
			$ref_no=rtrim($REF_NO,"#");
			
			$SQL="SELECT [sl]
				  ,[bom_no]
				  ,[field_name]
				  ,[file_name]
				  ,[file_path]
				  ,[entry_date]
				  ,[user_id]
			  FROM [tbl_bom_img_path_sample_tmp]
			  WHERE [sample_order_id]='$sample_order_id'";
			  
			  $rs_i=odbc_exec($conn_db,$SQL);
			  $value='';
			  WHILE (odbc_fetch_row($rs_i)){
				  $file_name=odbc_result($rs_i,'file_name');
				  if($file_name!=''){
					$ext 			= explode('.', $file_name);
					$file_new_name	= uniqid($BOM_NO."_")."." . $ext[count($ext)-1];
					$target_path 	= $path.$file_new_name;
					$field_name 	= odbc_result($rs_i,'field_name');
					$file_path 		= odbc_result($rs_i,'file_path');
					
					copy($file_path,$target_path); // Copy File From Reference BOM
					
					$value.="('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
				  }else{
					$value.="('$BOM_NO','$field_name','','','$entry_date','$user_id') ,";  
				  }
			  } // End WHILE
			  $value=rtrim($value,",");
			  $sql=" INSERT INTO [tbl_bom_img_path]
					   ([bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id])
					VALUES ". $value; 
				odbc_exec($conn_db,$sql);
			 				
				/* Copy Image end*/
				
				$str="UPDATE tbl_sample_info SET BOM_no='$new_bom_no',bom_status=''
						WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
				odbc_exec($conn_db,$str); // update_sample_bom no
				
				$str="UPDATE tbl_released_sample_info SET BOM_no='$new_bom_no',bom_status=''
						WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
				odbc_exec($conn_db,$str); // update_sample_bom no
				
				$str="DELETE  FROM [tbl_BOM_SAMPLE_TMP] WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
				odbc_exec($conn_db,$str);
			}
			
			$ts_remarks=$_POST['ts_remarks'];
			
			if(SeekRecord("tbl_technical_sheet","REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'")==true){
				//$TS_NO=ReturnFieldValue("tbl_technical_sheet","REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'","TS_NO");
				
				$tsql="UPDATE [tbl_technical_sheet]
						SET [BOM_NO]= '$new_bom_no'
						,[REMARKS]='$ts_remarks'
						,[USER_ID]='$user_id'
						,[ENTRY_DATE]='$entry_date'
					WHERE REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'";
					
				odbc_exec($conn_db,$tsql); // UPDATE technical sheet remarks
				
			}else{
				$ts=ReturnFieldValue("tbl_technical_sheet","","max(sl)");
				$ts++;
				$TS_NO="S-".$ts;
				
				
				$tsql="	INSERT INTO [tbl_technical_sheet]
						   ([TS_NO]
						   ,[CATEGORY]
						   ,[REF_NO]
						   ,[BOM_NO]
						   ,[REMARKS]
						   ,[USER_ID]
						   ,[ENTRY_DATE])
					 VALUES
						   ('$TS_NO'
						   ,'SAMPLE'
						   ,'$sample_order_id'
						   ,'$new_bom_no'
						   ,'$ts_remarks'
						   ,'$user_id'
						   ,'$entry_date')";
						   
				odbc_exec($conn_db,$tsql); // save technical sheet remarks
			}
			odbc_exec($conn_db,"update tbl_sample_info set release_status='COMPLETE' where sample_order_id='$sample_order_id'");
			odbc_exec($conn_db,"update tbl_released_sample_info set release_status='COMPLETE' where sample_order_id='$sample_order_id'");
		} // complete
			
				
		if (!odbc_error()){
			
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("sample '.$sample_order_id.' Update Successfully with BOM '.$BOM_NO.'");	</script>';

		}
		else{
			odbc_rollback($conn_db);	
		}
		
		odbc_close($conn_db);
	
	}
	
}



?>