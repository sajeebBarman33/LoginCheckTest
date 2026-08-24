
<?php

/* Fair Sample Entry Form  */

function sample_entry(){
	?>
	<!--
<div id="bom_search_win" style="display:none">

	<div style="text-align:right"><label><span class="label" >LAST</span></label></div>
	<div><input type="text" class="form-control" id="last" name="last" /></div>
	<div style="text-align:right"><label><span class="label" >APEX SALES PART</span></label>	</div>
	<div><INPUT type="text" class="form-control" required="required" id="apex_sales_part" name="apex_sales_part" />	</div>
	
	<div style="text-align:right"><label><span class="label" >BOM</span></label></div>
	<div><input type="text" class="form-control" id="bom_no" name="bom_no" /></div>

</div><!---BOM SEARCH Window-->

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

										$sql="SELECT * FROM [tbl_article_last] order by apex_sales_part";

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

<form method="POST" name="sample_save" action="mmain.php">
<input type="hidden" name="sql" value="sample_save_submit">
	<input type="hidden" name="action" value="Save">
	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
	<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<!--<li>
			<a><span id="bom_search"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>-->
		<li>
			<a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>
		<li>
			<a><button class="btn-link"><span><i class="fa fa-save fa-2x text-center"></i></span> </button></a>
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
							<STRONG> Sample Entry Form </STRONG>
						</div>
						<div class="panel-body">
							BOM :<input type="text" name="BOM_ID" class="input-mini" readonly required="required" id="BOM_ID" />
							SEASON : <SELECT></SELECT>
							<div class="row-fluid">
							
							<div class="col-sm-12">
								<div class="thumbnail">
								<table>
									<tr>
										<td><span class="label label-primary">Sample Order No. </span></td>
										<td>
											<input type="text" name="sample_order_no" class="input-medium"/>
										</td>
									</tr>
									<tr>
										<td><span class="label label-primary">Order Type</span></td>
										<td>
											<select type="text" name="sample_type" class="input-medium">
												<option value="Sales Sample"> Sales Sample </option>
												<option value="Confirmation Sample"> Confirmation Sample </option>
												<option value="Publicity Sample"> Publicity Sample </option>
											</select>
										</td>
									</tr>
									<tr>
										<td>	
											<span class="label label-primary">No of Pair</span>
										</td>
										<td>
											<input type="text" name="pair" class="input-medium" required="required"/>
										</td>
									</tr>
									<tr>
										<td>
										<span class="label label-primary">Size</span>
										</td>
										<td>
											<input type="text" name="size" class="input-medium" required="required"/>
										</td>
									</tr>
									
									<tr>
										<td><span class="label label-primary">Sock Label</span></td>
										<td><input type="text" name="sock_label" class="input-medium" />
									</tr>
									<tr>
										<td><span class="label label-primary">Sock Design</span></td>
										<td><input type="text" name="sock_design" class="input-medium" /></td>
									</tr>
									<tr>
										<td><span class="label label-primary">Request Date</span></td>
										<td><input type="text" class="input-medium" id="request_date" name="request_date" /></td>
									</tr>
									<tr>
										<td><span class="label label-primary">Delivery Date</span></td>
										<td><input type="text" class="input-medium" id="delivery_date" name="delivery_date" /></td>
									</tr>
									
								</table>
								</div>
							</div>
							
							<div class="col-sm-12 ">
								<div class="thumbnail">
								<table>
									<tr>
										<td><span class="label label-primary">AWB No</span></td>
										<td><input type="text" id="awb_no" class="input-medium" name="awb_no" /></td>
									</tr>
									<tr>
										<td><span class="label label-primary">Dispatch Date</span></td>
										<td><input type="text" class="input-medium" id="dispatch_date"  name="dispatch_date" /></td>
									</tr>
									
									<tr>
										<td><span class="label label-primary">More AWB No(If any)</span></td>
										<td><input type="text" id="awb_no" class="input-medium" name="awb_no2" /></td>
									</tr>
									
									<tr>
										<td><span class="label label-primary">PD</span></td>
										<td>
											<select name="pd" class="input-medium" >
												<option value="Apex">Apex</option>
												<option value="GDS">GDS</option>
											</select>
										</td>
									
									<tr>
										<td><span class="label label-primary">Sample Status</span></td>	
										<td>
											<select name="sample_status" class="input-medium">
												<option value="Not Received" selected >Not Received</option>
												<option value="Received">Received</option>
											</select>
										</td>
									</tr>
									<tr>
										<td><span class="label label-primary">Approval</span></td>	
										<td>							
											<select name="approval" class="input-medium">
												<option value=""></option>
												<option value="Yes">Yes</option>
												<option value="No">No</option>
												<option value="JUST FOR INFO">JUST FOR INFO</option>
											</select>
										</td>
									</tr>
									<tr>
										<td><span class="label label-primary">Approved Date</span></td>
										<td><input type="text" class="input-medium" id="approved_date"  name="approved_date" /></td>
									</tr>
									
									<tr>
										<td> <span class="label label-primary">Agent Name</span></td>
										<td>
										<input type="text" id="agent_responsible" name="agent_responsable" class="input-medium">
									</tr>
									
									<tr>
										<td> <span class="label label-warning">PD Serial No</span></td>
										<td>
										<input type="text" name="pd_sl_no" class="input-medium"/>
									</tr>
								</table>
								</div>
							</div>
							
							<div class="col-sm-12">
								<div class="thumbnail">
								   <table>
									<tr>
										<td><span class="label label-primary"> Sample Category </span></td>
										<td><input type="text" name="sample_cat" id="sample_cat" class="input-medium" /></td>
									</tr>
									 <tr>									 
									 <td><span class="label label-primary"> Status</span></td>
									 <td>	
									  <select name="sample_cat_status" class="input-medium">
										  <option value=""></option>
										  <option value="Available">Available</option>
										  <option value="Not Available">Not Available</option>
									  </select>
									 </td>
									</tr>
									
									 <tr>
									<td><span class="label label-primary"> Status Date</span></td>
									<td><input type="text" class="input-medium" name="sample_cat_status_date" id="sample_cat_status_date" /></td>
									</tr>
									</table>
								</div>
							</div>
							
							<div class="col-sm-2 col-md-12">
								<div class="thumbnail">
								  
									<span class="label label-primary"> Remarks</span>
									<textarea type="text" name="remarks"  class="form-control"></textarea>
									
									<span class="label label-primary"> Remarks2</span>
									<textarea type="text" name="remarks2"  class="form-control"></textarea>
									
									<span class="label label-primary"> Remarks3</span>
									<textarea type="text" name="remarks3"  class="form-control"></textarea>
									
								</div>
							</div>
							</div>
							
						</div>
					</div><!---panel-->
				</div><!---col-sm-4-->
				
				<div class="col-sm-8">
					<div class="panel panel-info">
						<div id="details">
							</div>
				
					</div><!---panel-->
				</div><!---col-sm-4-->
				
		</div> <!--table-content-->
	</div><!--main-area-->
	</form>
	
<script>
	
	$(document).ready(function() {
		
		$('body').on('click','#edit_bom_for_sample',function(){
		if($('#edit_bom_for_sample').is(':checked')){
				
			if(confirm("Are you want to create a duplicate copy on this BOM???")==false){
			$(this).attr('checked',false);
			return;	
			}
		}else{
			if(confirm("Are you want to reload for remove your change???")==true){
						var bom=$('#BOM_ID').val();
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
				
	/* 		$('#last').keypress(function(event){
				var x= event.which;
				if (x==32){
					var v=$(this).val();
					var n=$(this).attr('name');
					var fid=$(this).attr('id');
					
					var data_src='<?php echo base64_encode("tbl_article_last"); ?>';
					var cri= n +" LIKE '"+ v+"%'";
					search_helper(data_src,cri,n,fid);
					 $('#search_val').show();
					return false;
				}
			});
	 */

			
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
			
				/* $('body').on('click','#bom_details', function(){
					console.log('click lagse');
					var bom=$('#bom_no').val();
					$.ajax({
						url:'ajax/ajax_bom.php',
						type:'get',
						data:{BOM_ID:bom},
						success: function(result){
							$('#details').html(result);
						}
						
					});
					
				});
				 */
				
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


function sample_save_submit(){

	include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;

	$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	$action=$_POST['action'];
	$prev_order_id=0;
	$prev_order_id=ReturnFieldValue("[tbl_serial_manage]","","sample_order_id");
	
	$sample_order_id=$prev_order_id+1;
	
	$Return = odbc_autocommit($conn_db, FALSE);
	
	//goto ABID;
	
	/* Duplicate Entry */
	/* 
		if(isset($_POST['sample_duplicate']) && $_POST['sample_duplicate']=='sample_duplicate' ){
		
			$input=$_POST['sample_order_no'];
			$arr=array();
			$array=explode( '#', $input); 	//parse the string
			$order_no=$array[0]; 			//take 1st part
			$duplicate_no=$array[1]; 		//take 2nd part
			
			$query_sql="INSERT INTO [tbl_sample_duplicate_no_manage]
					   ([sample_order_id]
					   ,[sample_order_no]
					   ,[duplicate_no])
				 VALUES
					   ($sample_order_id
					   ,'$order_no'
					   ,$duplicate_no)
				";
				odbc_exec($conn_db,$query_sql);
		}
	 */
	
	//update order_id in serial_manage table
	
	
	odbc_exec($conn_db,"UPDATE [tbl_serial_manage] SET sample_order_id=$sample_order_id");
	
	$customer=array();
	if(isset($action)==true && $action=='Save')	{
	
		$BOM_no=clean($_POST['BOM_ID']);
		$sample_order_no=clean($_POST['sample_order_no']);
		$sample_type=clean($_POST['sample_type']);
		
		$cust_code_ID='';
		$cust_code='';
		$cust_name='';
		/* 
		$cust_code_ID=clean($_POST['cust_code']);
		$cust_code= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_code"));
		$cust_name= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_name"));
		 */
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
		
		
		$sql="INSERT INTO [tbl_sample_info]
           ([sample_order_id],[sample_order_no],[sample_type],[cust_code],[cust_name]
		   ,[apex_sales_part],[old_apex_aritcle],[last]
           ,[pair],[size],[sock_label]
           ,[sock_design],[request_date],[delivery_date],[awb_no],[awb_no2]
           ,[pd],[dispatch_date],[sample_status]
           ,[approval],[approved_date],[agent_responsable],[pd_sl_no]
		   ,[remarks],[remarks2],[remarks3]
		   ,[sample_cat],[sample_cat_status],[sample_cat_status_date]
           ,[BOM_no],[valid],[user_name],[entry_date])
			VALUES
           ($sample_order_id,'$sample_order_no','$sample_type','$cust_code','$cust_name',
		   '$apex_sales_part','$old_apex_aritcle','$last',
		    $pair, '$size','$sock_label',
		   '$sock_design', '$request_date','$delivery_date','$awb_no','$awb_no2',
		   '$pd','$dispatch_date','$sample_status',
		   '$approval','$approved_date', '$agent_responsable','$pd_sl_no',
		   '$remarks','$remarks2','$remarks3',
		   '$sample_cat','$sample_cat_status','$sample_cat_status_date',
           '$BOM_no',1,'$user_name','$entry_date')";
		   
		odbc_exec($conn_db,$sql);
		
		if (!odbc_error()){
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("sample '.$sample_order_id.' Save Successfully");	</script>';
		}
		else{
			odbc_rollback($conn_db);	
		}
		
		odbc_close($conn_db);
	

	}

	
	
	
	
	}
?>