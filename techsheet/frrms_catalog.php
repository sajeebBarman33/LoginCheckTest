<?php

function calalog_entry_form(){

	require_once('admin/auth.php');
	$user_id=$_SESSION['SESS_MEMBER_ID'];
?>
<STYLE>
 .label-my{
	background-color:#cdcdcd;
 }
 .input-small{
	width:100px;
 }
</style>


<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		<li>
			<a><span id="search_sample_for_catalog"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>
				
		 <span id="load"></span>
	</ul>
</div>

<form method="POST" name="calalog_entry_form" action="techsheet.php" enctype="multipart/form-data">
<input type="hidden" name="sql" value="calalog_entry_form_submit">
	<input type="hidden" name="action" value="Save">
	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />


<div class="main-area">
	<div class="table-content">
<div class="row-fluid">
		
		<div class="col-sm-12">
			<div class="widget box">
				<div class="widget-title">

		<div class="">
			<div class="box-header">
				<div class="col-sm-10  box-name">
					<span><h3>Catalogue Entry From</h3></span>
				</div>
				
				<div class="col-sm-1 pull-right">
					<button class="btn btn-success pull-right" id="catelog_submit" type="submit">Save </button>
				</div>
				
			</div>
		</div>
		</div>
		<div class="padded">
		
			<div class="row-fluid">
			<div class="box-content table-responsive">
				<div id="ttt"></div>
					<div class="thumbnail col-md-5">
						<div class="row-fluid">
								
								<div class="col-sm-1 " style="text-align:right"><span class="label label-my">LAST</span></div>
								<div class="col-sm-4"><input type="text" class="form-control" id="last" name="last" /></div>
							
								<div class="col-sm-3" style="text-align:right">
									<span class="label label-my">APEX SALES PART</span>
								</div>
								<div  class="col-sm-4">
									<INPUT type="text" class="form-control" required="required" id="str_apex_sales_part" name="apex_sales_part" />
								</div>
								<input type="hidden" class="form-control"  id="old_apex_aritcle" name="old_apex_aritcle" readonly />
								
							</div>
					</div>
				
					<div class="thumbnail col-md-5">
						<div class="row-fluid">
						<div class="col-md-2" style="text-align:right"><span class="label label-my">SEASON</span></div>
						<div class="col-sm-3 "><input type="text" required="required" class="form-control"  id="season" name="season" /></div>
						<div class="col-sm-2 " style="text-align:right"></div>
						<div class="col-sm-5 "></div>
						</div>
					</div>
					<div class="thumbnail col-md-2">
						<div class="row-fluid">
						<div class="col-sm-3 " style="text-align:right"><span class="label label-my">PD</span></div>
						<div class="col-sm-9 ">
							<select type="text" class="form-control"  id="pd" name="pd">
								<option>Apex</option>
								<option>GDS</option>
							</select>
						</div>
						</div>
							
					</div>
						
					</div>
					<div class="row-fluid table-responsive">
					
					<table align="center" id="tbl_catalog" class="table table-responsive table-bordered">	
					<tr class="label-my" >
						<th><span class="label">OUTSOLE ARTICLE</span></th>
						<th><span class="label">UPPER LEATHER 1</span></th>
						<th><span class="label">UPPER LEATHER 2</span></th>
						<th><span class="label">LINING</span></th>
						<th><span class="label">SOCKS</span></th>
						<th><span class="label">SOCKS DESIGN</span></th>
						<th><span class="label">SIZE</span></th>
						<th><span class="label">QTY</span></th>
						<th><span class="label">PRICE</span></th>
						<th><span class="label">REMARKS</span></th>
						<th><span class="label">REMOVE</span></th>
					</tr>
					
					</table>
					<div class="col-sm-1 pull-right"><a class="btn btn-info" id="add_cat_row" >Add row</a> </div>
	
					</div> <!-- end row for basic-->
					<div class="row">
						<div class="col-sm-2 col-md-6">
							<div class="thumbnail">
							<table id="image_table">							
								<tr>
									<td class="label"><input type="radio" name="image_for_catalog" value="upload_image" checked> Upload	Picture</td>
									
									<td>
										<input type='file' name="catalog_img" id="catalog_img"  accept="image/x-png, image/gif, image/jpeg" onchange="readURL(this);" />
										
										<img id="blah" src="#" alt="" />
									</td>
								<tr>
							</table>
							</div>
						</div>
					</div>
			</div>
		</div>
	</div>
</form>
	
</div>

<div id="dialog-form" style="display:none">

<div class="row form-group">
<div class="col-sm-12" >
	<div id="msg" style="display:none" class="alert alert-warning">
	</div>
	<select  id="selection" class="form-control" size="2">
	</select>
</div>
</div>
</div>

<div id="dialog-msg" style="display:none">

<div class="row form-group">
<div class="col-sm-12" >
	<div id="message" style="display:none" class="alert alert-warning">
	</div>
	
	
</div>
</div>
</div>

<div id="sample_search_form" style="display:none">
	<div class="row-fluid">

		<div class="col-sm-12" style=" vertical-align: middle;">
			
			<div class="widget">
					<form id="structure_search_form_submit">
					
					<input type="hidden" name="token" value="structure_search_form_submit">
					
						<div class="padded">
						
						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label > ARTICLE</label>
									</span>		
								</div>
								<div class="col-sm-5">
									<SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
									<option></option>
										<?php
										include('admin/connection.php');

										$sql="SELECT distinct apex_sales_part, last FROM [tbl_sample_info] order by apex_sales_part";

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
								<div class="col-sm-3">	
										<select name="str_revision" class="populate form-control pull-right" id="str_revision" >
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
									<input type="text" name="str_last" class="populate form-control pull-right" id="str_last" />
									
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

	<script type="text/javascript">

function DemoSelect2(){
	$('#currency').select();
	$('#apex_sales_part').select();
}
	
function AllTables(){
	TestTable1();
	TestTable2();
	TestTable3();
	//LoadSelect2Script(MakeSelect2);
}
function MakeSelect2(){
	//$('select').select2();
	$('.dataTables_filter').each(function(){
		$(this).find('label input[type=text]').attr('placeholder', 'Search');
	});
}


$(document).ready(function() {

	LoadDataTablesScripts(AllTables);
	
	LoadSelect2Script(DemoSelect2);

	// Load TimePicker plugin and callback all time and date pickers
	LoadTimePickerScript(AllTimePickers);
	// Create jQuery-UI tabs
	$("#tabs").tabs();
	// Sortable for elements
	$(".sort").sortable({
		items: "div.col-sm-2",
		appendTo: 'div.box-content'
	});
	// Droppable for example of trash
	$(".drop div.col-sm-2").draggable({containment: '.dropbox' });
	$('#trash').droppable({
		drop: function(event, ui) {
			$(ui.draggable).remove();
		}
	});
	var icons = {
		header: "ui-icon-circle-arrow-e",
		activeHeader: "ui-icon-circle-arrow-s"
	};
	// Make accordion feature of jQuery-UI
	$("#accordion").accordion({icons: icons });
	// Create UI spinner
	$("#ui-spinner").spinner();
	// Add Drag-n-Drop to boxes
	
	
	//WinMove();
			
			/*
			* Order Form Submit
			*/
		


/* SEARCH SAMPLE FOR CATALOG */

		$('body').on('click','#search_sample_for_catalog',function(){
			var art=$('#str_apex_sales_part').val();
			console.log(art);
			if(art==''){
					$('#apex_sales_part').find('option').prop('disabled', false);
				} else {
					
					$('#apex_sales_part').find('option').prop('disabled', true);
					   // $("#apex_sales_part").prop("disabled", true); 
						 $("#apex_sales_part option[value*='"+art+"']").prop('disabled',false);
			}
				
	
			
	$( "#sample_search_form" ).dialog({
				height: 400,
				width: 530,
				modal: true,
				title: "Add Criteria For Search..",
				buttons:
				{
					"Ok": function() {
				
						$( this ).dialog( "close" );
							
						var formData = $('#structure_search_form_submit');
							$.ajax({
								url: "techsheet/ajax_sample_for_catalag.php",
								type: "POST",
								data: formData.serialize(),
								async: false,
								beforeSend: function(){
								$('#bom_search_result_form').dialog({
									modal:true,
									resize: "auto",
									width: "90%",
								title: "Select One from the list.."});
	
								$('.msg').fadeIn();
								$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
								
							},
							success: function(data){
								$('.msg').fadeOut();
								
								var article=$('#apex_sales_part').val();
								var last=$('#str_last').val();
								$('#str_apex_sales_part').val(article);
								$('#last').val(last);
								
							$('#bom_search_result_form').dialog({
									
									buttons:{
										"Ok": function(){
											
											if($('.rdo_alternate').is(':checked')){
												
												var SCF_Data = $('#sample_submit_for_catalog');
												$.ajax({
													url: "techsheet/ajax_sample_for_catalag.php",
													type: "POST",
													data: SCF_Data.serialize(),
													async: false,
													beforeSend: function(){
													$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
													
												},
												success: function(data){
													
													$("table#tbl_catalog tr:last").after(data);
													
												}, complete: function(){
													
													var image='';
													$("#tbl_catalog").find(".BOM").each(function(){
														var BOM=$(this).val();
														console.log(BOM);
														var data_source="<?php echo base64_encode("tbl_bom_img_path"); ?>";
														
														$.ajax({
															url:'ajax_search.php',
															type:"POST",
															data:{source:data_source,condition:"[field_name]='shoe' AND BOM_NO='"+BOM+"' ",returnfieldval:"[file_path]",token:'ajax_ReturnField_Value'},
															
															success:function(result){
																img_src='';
																img_src=$.trim(result);
																if(img_src!=''){
																image='<tr><td><input type="radio" name="image_for_catalog" value="'+img_src+'"> '+img_src+'</td><td border=1><img  src="'+img_src+'" alt="" /></td></tr>';
																
																$("table#image_table tr:last").after(image);
																}
															}
															
														});
														
													});
													
													
												}
												});
											
												$( this ).dialog( "close" );
												
											}else{
												alert("Please any one combination first..");
											}
										},
										"Back": function(){
											$( "#sample_search_form" ).dialog("open");
											
											$( this ).dialog( "close" );
											
										}
									}
								}); 
								$('#bom_search_result_data').html(data);
								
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
	






		
			var rowid=3;
				
		$('#add_cat_row').on('click',function(){
					 var newrow='';
					 newrow='<tr id="row_add'+rowid+'">';
						newrow+='<td><input type="text" class="form-control outsole_article" id="outsole_article'+rowid+'" name="outsole_article[]" required /></td>';
						newrow+='<td><input type="text" class="form-control upper_leather_1" id="upper_leather_1'+rowid+'" name="upper_leather_1[]" required /></td>';
						newrow+='<td><input type="text" class="form-control upper_leather_2" id="upper_leather_2'+rowid+'" name="upper_leather_2[]" /></td>';
						newrow+='<td><input type="text" class="form-control lining" id="lining'+rowid+'" name="lining[]" required /></td>';
						newrow+='<td><input type="text" class="form-control socks" id="socks'+rowid+'" name="socks[]" required /></td>';
						newrow+='<td><input type="text" class="form-control socks_design" id="socks_design'+rowid+'" name="socks_design[]" /></td>';
						newrow+='<td><input type="text" class="form-control size" id="size'+rowid+'" onkeypress="return isNumberKey(event)"  name="size[]" value="0" /></td>';
						newrow+='<td><input type="text" class="form-control qty" id="qty'+rowid+'" onkeypress="return isNumberKey(event)"  name="qty[]" value="0" /></td>';
						newrow+='<td><input type="text" class="form-control price" id="price'+rowid+'" onkeypress="return isNumberKey(event)"  name="price[]" value="0" /></td>';
						newrow+='<td><input type="text" class="form-control remarks" id="remarks'+rowid+'" name="remarks[]" /></td>';
						newrow+='<td><a id="'+rowid+'" class="btn-link"><img src="images/b_drop.png"></a></td>';
						newrow+='<tr>';
		 
		 $("table#tbl_catalog tr:last").after(newrow);		
				rowid++;
		});
				
		$('body').on('click', 'a.btn-link', function() {
						
				var id = $(this).attr('id');				 
				 $(this).parents('tr').remove();
		});
			


	/* 		
				//	$(document).on("click", "#catelog_submit", function (e) {
					 $('#catelog_entry_form').on('submit', function(e) {
						e.preventDefault(); // prevent default form submit
						
						var formData = new FormData($(this)[0]);
							
							$.ajax({
								type: "POST",
								url: "fnc_catalog_entry.php",
								data: formData,
								async: false,
								success: function(html){
								
									if(html!='fail'){
										$( "#dialog-msg").dialog({
												height: 360,
												width: 350,
												modal: true,
												open: function(event, ui){
												 	$('#message').show();
														$('#message').html('<strong><i>Save,</i></strong> Successfully.');
														
														$("#catelog_entry_form")[0].reset();
														$('.btn-link').closest('tr').remove();
														
												},buttons: {
										
												Cancel: function() {
														$( this ).dialog( "close" );
												}
											}
										});
										
									}else{
										alert("Save fail.");
									}
									
									
								
								},
								cache: false,
								contentType: false,
								processData: false,
								error: function(){
									console.log("fail");
								}
								
							});
						
						});
 */
		
		
			$('#apex_sales_part').keypress(function(event){
				var x= event.which;
				if (x==32){
					
					var v=$(this).val();
					var n=$(this).attr('name');
					var n2=$('#last').attr('name');
					var v2=$('#last').val();
					var fid=$(this).attr('id');
					
					var src='tbl_article_last';
					var cri= n2+"='"+v2+"' AND "+ n +" LIKE '"+ v+"%'";
					console.log(cri);
					search_helper(src,cri,n,fid);
					 $('#search_val').show();
					return false;
				}
			});
			
			$('#last').keypress(function(event){
				var x= event.which;
				if (x==32){
					
					var v=$(this).val();
					var n=$(this).attr('name');
					var fid=$(this).attr('id');
					
					var tsrc='tbl_article_last';
					var cri= n +" LIKE '"+ v+"%'";
					console.log(cri);
					search_helper(tsrc,cri,n,fid);
					 $('#search_val').show();
					return false;
				}
			});
			
			$('body').on('keypress', '.upper_leather_1', function() {
				
				var x= event.which;
				if (x==32){
				
				var n1=$('#apex_sales_part').attr('name');
				var v1=$('#apex_sales_part').val();
				var v2=$(this).val();
				var returnfield='upper_leather_1';
				var field_id=$(this).attr('id');
				  var table='tbl_order';
				  var condition=n1+"='"+v1+"' AND "+returnfield+" like '"+v2+"%'";
				  console.log(condition);
				  
					search_helper(table,condition,returnfield,field_id);
					 $('#search_val').show();
				return false;
				}
			
			});
				
	
	});	
	
</script>
<?php
}


function calalog_entry_form_submit(){
	


	
require('admin/connection.php');

$Return = odbc_autocommit($conn_db, FALSE);

if($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg= "Form Already Submitted ";
		message($msg);
		return false;
	endif;
$_SESSION['prevFormID'] = $_POST['user_from_id'];


$action=$_POST['action'];
if(isset($action) && $action=='Save'){
	
	$catalog_id=0;
	$pre_catalog_id=ReturnFieldValue("[tbl_serial_manage]","catalog_id<>0","catalog_id");
	$catalog_id=$pre_catalog_id+1;
	/* UPDATE new serial no in serial manage table */
	odbc_exec($conn_db,"UPDATE tbl_serial_manage SET catalog_id=$catalog_id");
	
}elseif(isset($action) && $action=='Update'){
	
	$catalog_id=0;
	$catalog_id=$_POST['catalog_id'];
	/* Remove previous record */
	$sql="DELETE FROM tbl_catalog WHERE catalog_id=$catalog_id";
	odbc_exec($conn_db,$sql);
	
	if(isset($_FILES['catalog_img'])){
		$name=$_FILES['catalog_img']['name'];
			
			if(strlen($name)>0){
				$sql="DELETE FROM tbl_catalog_image WHERE catalog_id=$catalog_id";
				odbc_exec($conn_db,$sql);
			}
	}
	
}


$apex_sales_part		="";
$old_apex_aritcle		="";
$last					="";

$season					="";
$customer				="";
$pd						="";

$upper_leather_1		="";
$upper_leather_2		="";
$socks					="";
$socks_design			="";
$lining					="";
$outsole_article		="";
$currency				="";

$size					="";
$qty					="";
$price					="";

$remarks				="";
$entry_date				="";
$user_id				="";

$sl						="";
$val					="";

$apex_sales_part		=$_POST['apex_sales_part'];
$old_apex_aritcle		=$_POST['old_apex_aritcle'];
$last					=$_POST['last'];

$season					=$_POST['season'];

$pd						=$_POST['pd'];

$entry_date				=date('Y-m-d');
$user_id				=$_SESSION['SESS_MEMBER_ID'];

$sl						=$_POST['upper_leather_1'];

	if(isset($sl)){
			foreach( $sl as $i => $sl1 ) {
			  
				$upper_leather_1		=$_POST['upper_leather_1'][$i];
				$upper_leather_2		=$_POST['upper_leather_2'][$i];
				$socks					=$_POST['socks'][$i];
				$socks_design			=$_POST['socks_design'][$i];
				$lining					=$_POST['lining'][$i];
				$outsole_article		=$_POST['outsole_article'][$i];
				$size					=$_POST['size'][$i];
				$qty					=$_POST['qty'][$i];
				$price					=$_POST['price'][$i];
				$remarks				=$_POST['remarks'][$i];
				
				$val.="($catalog_id,'$customer','$season','$pd','$apex_sales_part','$old_apex_aritcle','$last','$upper_leather_1','$upper_leather_2','$socks','$socks_design','$lining','$outsole_article',$size,$qty,$price,'$remarks','$user_id','$entry_date'),";
			
			}
	 $val=rtrim($val,',');
		 $sql= "INSERT INTO tbl_catalog (catalog_id,customer,season,pd,apex_sales_part,old_apex_aritcle,last,upper_leather_1,upper_leather_2,socks,socks_design,lining,outsole_article,size,qty,price,remarks,user_id,entry_date)
				values $val ";
		 odbc_exec($conn_db,$sql);
		 
		 /* 
		 HISTORY Store
		 */
				
		$SQL="INSERT INTO [tbl_catalog_history]
				   ([catalog_id] ,[apex_sales_part],[old_apex_aritcle],[last]
				   ,[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4],[upper_leather_5]
				   ,[socks],[lining],[lining2],[outsole_article],[price]
				   ,[currency],[update_status],[remarks]
				   ,[user_id],[entry_date],[update_date]
				   ,[socks_design],[season],[customer],[pd],[size],[qty])
			 SELECT
				   [catalog_id] ,[apex_sales_part],[old_apex_aritcle],[last]
				   ,[upper_leather_1],[upper_leather_2],[upper_leather_3],[upper_leather_4],[upper_leather_5]
				   ,[socks],[lining],[lining2],[outsole_article],[price]
				   ,[currency],[update_status],[remarks]
				   ,[user_id],[entry_date],[update_date]
				   ,[socks_design],[season],[customer],[pd],[size],[qty]
			 FROM  [tbl_catalog]
			 WHERE  catalog_id=$catalog_id";
		odbc_exec($conn_db,$SQL);
	 
	}

	// start Catelog Image Upload & Save
	
	if(isset($_POST["image_for_catalog"]) && $_POST["image_for_catalog"]=="upload_image"){
		
		if(isset($_FILES['catalog_img'])){
			
			$name=$_FILES['catalog_img']['name'];
			
				if(strlen($name)>0){
					list($txt, $ext) = explode(".", $name);	
					
					$ext = explode('.', basename( $_FILES['catalog_img']['name']));
					$target_path = "catalog_image/";
					$target_path = $target_path .uniqid($catalog_id)."_".$txt. "." . $ext[count($ext)-1]; 

					if(move_uploaded_file($_FILES['catalog_img']['tmp_name'], $target_path)) {
					   
					$query="INSERT [tbl_catalog_image]
							   ([catalog_id]
							   ,[file_name]
							   ,[file_path])
						 VALUES
							   ($catalog_id
							   ,'$name'
							   ,'$target_path')";

					   odbc_exec($conn_db,$query);
					} 
				
				
			}
		}
	}else{
	 $image_path=$_POST["image_for_catalog"];
		list($txt, $ext) = explode(".", $image_path);

		list($path, $name) = explode("/", $image_path);			
					
					$target_path = "catalog_image/";
					$target_path = $target_path .uniqid($catalog_id)."." . $ext;					
					
					if(copy($image_path,$target_path)) {
					   
					$query="INSERT [tbl_catalog_image]
							   ([catalog_id]
							   ,[file_name]
							   ,[file_path])
						 VALUES
							   ($catalog_id
							   ,'$name'
							   ,'$target_path')";

					   odbc_exec($conn_db,$query);
					} 
				
	}
	
	
	if (!odbc_error()){
			odbc_commit($conn_db);
				message("Save Successfully");
			$return_value='success';
		}else{
		odbc_rollback($conn_db);
		$return_value='fail';
		message("Operation Fail");
		}
	odbc_close($conn_db);
	

}



function catalog_list_for_update(){
	
	?>
	<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		<li>
			<a><span id="search_sample_for_catalog"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>
				
		 <span id="load"></span>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
	<div class="panel panel-default">
		<div class="panel-heading">
			<h3>LIST FOR EDIT CATALOG</h3>
		</div>
		<div class="panel-body">
	<?php
	
	require('admin/connection.php');
	
	$sql="select distinct cat.catalog_id,cat.apex_sales_part,cat.last, cat.season,cat.pd, img.file_path
		FROM [tbl_catalog] cat left join [tbl_catalog_image] img on cat.catalog_id=img.catalog_id";
		
	$rs=odbc_exec($conn_db,$sql);
	echo '<table class="table table-hover table-condensed table-datatable table-heading" id="datatable-3">
		<thead>
			<tr>
				<th>Image</th>
				<th>Catalog Id</th>
				<th>Last</th>
				<th>Article</th>
				<th>Season</th>
				<th>PD</th>
				<th></th>
			</tr>
		</head>
		<tbody>
		';
	while(odbc_fetch_row($rs)){
		
		echo '<tr>
				<td><img  width="50" src="'.odbc_result($rs,"file_path").'"></td>
				<td>'.odbc_result($rs,"catalog_id").'</td>
				<td>'.odbc_result($rs,"last").'</td>
				<td>'.odbc_result($rs,"apex_sales_part").'</td>
				<td>'.odbc_result($rs,"season").'</td>
				<td>'.odbc_result($rs,"pd").'</td>
				<td>
					<form method="POST" action="techsheet.php">
						<input type="hidden" name="sql" value="catalog_edit_form" />
						<input type="hidden" name="catalog_id" value="'.odbc_result($rs,"catalog_id").'" />
						<button type="submit"><i class="fa fa-edit"></i></button>
					</form>
				</td>
		</tr>
		';
		
	}
  echo '</tbody></table>';
 echo '</div></div></div>'; 
}



function catalog_edit_form(){

	require('admin/connection.php');
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	
	$catalog_id=$_POST['catalog_id'];
	
	
	
?>
<STYLE>
 .label-my{
	background-color:#cdcdcd;
 }
 .input-small{
	width:100px;
 }
</style>


<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		<li>
			<a><span id="search_sample_for_catalog"><i class="fa fa-search fa-2x text-center"></i></a></span>
		</li>
				
		 <span id="load"></span>
	</ul>
</div>

<form method="POST" name="calalog_entry_form" action="techsheet.php" enctype="multipart/form-data">
<input type="hidden" name="sql" value="calalog_entry_form_submit">
	<input type="hidden" name="action" value="Update">
	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	<input type="hidden"  name="catalog_id" value="<?php echo $catalog_id; ?>" />

<div class="main-area">
	<div class="table-content">
<div class="row-fluid">
		
		<div class="col-sm-12">
			<div class="widget box">
				<div class="widget-title">

		<div class="">
			<div class="box-header">
				<div class="col-sm-10  box-name">
					<span><h3>Catalogue Update From</h3></span>
				</div>
				
				<div class="col-sm-1 pull-right">
					<button class="btn btn-success pull-right" id="catelog_submit" type="submit">Update </button>
				</div>
				
			</div>
		</div>
		</div>
		<div class="padded">
		<?php
			
	$sql="select distinct cat.catalog_id,cat.apex_sales_part,cat.last, cat.season,cat.pd, img.file_path
		FROM [tbl_catalog] cat left join [tbl_catalog_image] img on cat.catalog_id=img.catalog_id
		where cat.catalog_id=$catalog_id";
		
			$rs=odbc_exec($conn_db,$sql);
			$image=odbc_result($rs,"file_path");
		?>
			<div class="row-fluid">
			<div class="box-content table-responsive">
				<div id="ttt"></div>
					<div class="thumbnail col-md-5">
						<div class="row-fluid">
								
								<div class="col-sm-1 " style="text-align:right"><span class="label label-my">LAST</span></div>
								<div class="col-sm-4"><input type="text" class="form-control" id="last" name="last" value="<?php echo odbc_result($rs,"last"); ?>" /></div>
							
								<div class="col-sm-3" style="text-align:right">
									<span class="label label-my">APEX SALES PART</span>
								</div>
								<div  class="col-sm-4">
									<INPUT type="text" class="form-control" required="required" id="str_apex_sales_part" name="apex_sales_part"  value="<?php echo odbc_result($rs,"apex_sales_part"); ?>" />
								</div>
								<input type="hidden" class="form-control"  id="old_apex_aritcle" name="old_apex_aritcle" readonly />
								
							</div>
					</div>
				
					<div class="thumbnail col-md-5">
						<div class="row-fluid">
						<div class="col-md-2" style="text-align:right"><span class="label label-my">SEASON</span></div>
						<div class="col-sm-3 "><input type="text" class="form-control" required="required" id="season" name="season"  value="<?php echo odbc_result($rs,"season"); ?>" /></div>
						<div class="col-sm-2 " style="text-align:right"></div>
						<div class="col-sm-5 "></div>
						</div>
					</div>
					<div class="thumbnail col-md-2">
						<div class="row-fluid">
						<div class="col-sm-3 " style="text-align:right"><span class="label label-my">PD</span></div>
						<div class="col-sm-9 ">
							<select type="text" class="form-control"  id="pd" name="pd">
								<option value="Apex">Apex</option>
								<option value="GDS">GDS</option>
							</select>
						</div>
						</div>
							
					</div>
						
					</div>
					<div class="row-fluid table-responsive">
					
					<table align="center" id="tbl_catalog" class="table table-responsive table-bordered">	
					<tr class="label-my" >
						<th><span class="label">OUTSOLE ARTICLE</span></th>
						<th><span class="label">UPPER LEATHER 1</span></th>
						<th><span class="label">UPPER LEATHER 2</span></th>
						<th><span class="label">LINING</span></th>
						<th><span class="label">SOCKS</span></th>
						<th><span class="label">SOCKS DESIGN</span></th>
						<th><span class="label">SIZE</span></th>
						<th><span class="label">QTY</span></th>
						<th><span class="label">PRICE</span></th>
						<th><span class="label">REMARKS</span></th>
						<th><span class="label">REMOVE</span></th>
					</tr>
					
					<?php
						 $sql="SELECT * from tbl_catalog where catalog_id=$catalog_id";
						
						$rs=odbc_exec($conn_db,$sql);
						$i=0;
						while (odbc_fetch_row($rs)){
							$i++;
							echo '
									<tr>
										<td><input type="text" class="form-control outsole_article" id="outsole_article" name="outsole_article[]"  value="'.odbc_result($rs,"outsole_article").'" /></td>
										<td><input type="text" class="form-control upper_leather_1" id="upper_leather_1" name="upper_leather_1[]"  value="'.odbc_result($rs,"upper_leather_1").'" /></td>
										<td><input type="text" class="form-control upper_leather_2" id="upper_leather_2" name="upper_leather_2[]" value="'.odbc_result($rs,"upper_leather_2").'" /></td>
										<td><input type="text" class="form-control lining" id="lining" name="lining[]" value="'.odbc_result($rs,"lining").'" /></td>
										<td><input type="text" class="form-control socks" id="socks" name="socks[]"  value="'.odbc_result($rs,"socks").'" /></td>
										<td><input type="text" class="form-control socks_design" id="socks_design" name="socks_design[]" value="'.odbc_result($rs,"socks_design").'" /></td>
										<td><input type="text" class="form-control size" id="size" onkeypress="return isNumberKey(event)"  name="size[]" value="'.odbc_result($rs,"size").'"  /></td>
										<td><input type="text" class="form-control qty" id="qty" onkeypress="return isNumberKey(event)"  name="qty[]" value="'.odbc_result($rs,"qty").'"  /></td>
										<td><input type="text" class="form-control price" id="price" onkeypress="return isNumberKey(event)"  name="price[]" value="'.odbc_result($rs,"price").'"  /></td>
										<td><input type="text" class="form-control remarks" id="remarks" name="remarks[]" /></td>
										<td><a id="'.$i.'" class="btn-link"><img src="images/b_drop.png"></a></td>
									</tr>
							';
							
						}
						
					?>
					
					</table>
					<div class="col-sm-1 pull-right"><a class="btn btn-info" id="add_cat_row" >Add row</a> </div>
	
					</div> <!-- end row for basic-->
					<div class="row">
						<div class="col-sm-2 col-md-6">
							<div class="thumbnail">
							<table id="image_table">							
								<tr>
									<td class="label"><input type="radio" name="image_for_catalog" value="upload_image" checked> Upload	Picture</td>
									
									<td>
										<input type='file' name="catalog_img" id="catalog_img"  accept="image/x-png, image/gif, image/jpeg" onchange="readURL(this);" />
										
										<img id="blah" src="#" alt="" />
										<img  src="<?php echo $image;?>" alt="" />
									</td>
								<tr>
							</table>
							</div>
						</div>
					</div>
			</div>
		</div>
	</div>
</form>
	
</div>

<div id="dialog-form" style="display:none">

<div class="row form-group">
<div class="col-sm-12" >
	<div id="msg" style="display:none" class="alert alert-warning">
	</div>
	<select  id="selection" class="form-control" size="2">
	</select>
</div>
</div>
</div>

<div id="dialog-msg" style="display:none">

<div class="row form-group">
<div class="col-sm-12" >
	<div id="message" style="display:none" class="alert alert-warning">
	</div>
	
	
</div>
</div>
</div>

<div id="sample_search_form" style="display:none">
	<div class="row-fluid">

		<div class="col-sm-12" style=" vertical-align: middle;">
			
			<div class="widget">
					<form id="structure_search_form_submit">
					
					<input type="hidden" name="token" value="structure_search_form_submit">
					
						<div class="padded">
						
						<div class="input-group">
							<div class="row-fluid">
								<div class="col-sm-4">
									<span class="input-group-btn" >
									<label > ARTICLE</label>
									</span>		
								</div>
								<div class="col-sm-5">
									<SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
									<option></option>
										<?php
										include('admin/connection.php');

										$sql="SELECT distinct apex_sales_part, last FROM [tbl_sample_info] order by apex_sales_part";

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
								<div class="col-sm-3">	
										<select name="str_revision" class="populate form-control pull-right" id="str_revision" >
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
									<input type="text" name="str_last" class="populate form-control pull-right" id="str_last" />
									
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

	<script type="text/javascript">

function DemoSelect2(){
	$('#currency').select();
	$('#apex_sales_part').select();
}
	
function AllTables(){
	TestTable1();
	TestTable2();
	TestTable3();
	//LoadSelect2Script(MakeSelect2);
}
function MakeSelect2(){
	//$('select').select2();
	$('.dataTables_filter').each(function(){
		$(this).find('label input[type=text]').attr('placeholder', 'Search');
	});
}


$(document).ready(function() {
	
	$('#datatable-11').dataTable( {
		"aaSorting": [[ 0, "asc" ]],
		"sDom": "T<'box-content'<'col-sm-6'f><'col-sm-6 text-right'l><'clearfix'>>rt<'box-content'<'col-sm-6'i><'col-sm-6 text-right'p><'clearfix'>>",
		"sPaginationType": "bootstrap",
		"aLengthMenu": [
        [5,25, 50, 100, 200, -1],
        [5,25, 50, 100, 200, "All"]
		],
    	"oLanguage": {
			"sSearch": "",
			"sLengthMenu": '_MENU_'
		},
		"oTableTools": {
			"sSwfPath": "plugins/datatables/copy_csv_xls_pdf.swf",
			"aButtons": [
				"copy",
				//"print",
				{
					"sExtends":    "collection",
					"sButtonText": 'Save <span class="caret" />',
					//"aButtons":    [ "csv", "xls", "pdf" ]
					"aButtons":    ["xls"]
				}
			]
		}
	});
	

	LoadDataTablesScripts(AllTables);
	
	
	
	
	LoadSelect2Script(DemoSelect2);

	// Load TimePicker plugin and callback all time and date pickers
	LoadTimePickerScript(AllTimePickers);
	// Create jQuery-UI tabs
	$("#tabs").tabs();
	// Sortable for elements
	$(".sort").sortable({
		items: "div.col-sm-2",
		appendTo: 'div.box-content'
	});
	// Droppable for example of trash
	$(".drop div.col-sm-2").draggable({containment: '.dropbox' });
	$('#trash').droppable({
		drop: function(event, ui) {
			$(ui.draggable).remove();
		}
	});
	var icons = {
		header: "ui-icon-circle-arrow-e",
		activeHeader: "ui-icon-circle-arrow-s"
	};
	// Make accordion feature of jQuery-UI
	$("#accordion").accordion({icons: icons });
	// Create UI spinner
	$("#ui-spinner").spinner();
	// Add Drag-n-Drop to boxes
	
	
	//WinMove();
			
			/*
			* Order Form Submit
			*/
		


/* SEARCH SAMPLE FOR CATALOG */

		$('body').on('click','#search_sample_for_catalog',function(){
			var art=$('#str_apex_sales_part').val();
			console.log(art);
			if(art==''){
					$('#apex_sales_part').find('option').prop('disabled', false);
				} else {
					
					$('#apex_sales_part').find('option').prop('disabled', true);
					   // $("#apex_sales_part").prop("disabled", true); 
						 $("#apex_sales_part option[value*='"+art+"']").prop('disabled',false);
			}
				
	
			
	$( "#sample_search_form" ).dialog({
				height: 400,
				width: 530,
				modal: true,
				title: "Add Criteria For Search..",
				buttons:
				{
					"Ok": function() {
				
						$( this ).dialog( "close" );
							
						var formData = $('#structure_search_form_submit');
							$.ajax({
								url: "techsheet/ajax_sample_for_catalag.php",
								type: "POST",
								data: formData.serialize(),
								async: false,
								beforeSend: function(){
								$('#bom_search_result_form').dialog({
									modal:true,
									resize: "auto",
									width: "90%",
								title: "Select One from the list.."});
	
								$('.msg').fadeIn();
								$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
								
							},
							success: function(data){
								$('.msg').fadeOut();
								
								var article=$('#apex_sales_part').val();
								var last=$('#str_last').val();
								$('#str_apex_sales_part').val(article);
								$('#last').val(last);
								
							$('#bom_search_result_form').dialog({
									
									buttons:{
										"Ok": function(){
											
											if($('.rdo_alternate').is(':checked')){
												
												var SCF_Data = $('#sample_submit_for_catalog');
												$.ajax({
													url: "techsheet/ajax_sample_for_catalag.php",
													type: "POST",
													data: SCF_Data.serialize(),
													async: false,
													beforeSend: function(){
													$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
													
												},
												success: function(data){
													
													$("table#tbl_catalog tr:last").after(data);
													
												}, complete: function(){
													
													var image='';
													$("#tbl_catalog").find(".BOM").each(function(){
														var BOM=$(this).val();
														console.log(BOM);
														var data_source="<?php echo base64_encode("tbl_bom_img_path"); ?>";
														
														$.ajax({
															url:'ajax_search.php',
															type:"POST",
															data:{source:data_source,condition:"[field_name]='shoe' AND BOM_NO='"+BOM+"' ",returnfieldval:"[file_path]",token:'ajax_ReturnField_Value'},
															
															success:function(result){
																img_src='';
																img_src=$.trim(result);
																if(img_src!=''){
																image='<tr><td><input type="radio" name="image_for_catalog" value="'+img_src+'"> '+img_src+'</td><td border=1><img  src="'+img_src+'" alt="" /></td></tr>';
																
																$("table#image_table tr:last").after(image);
																}
															}
															
														});
														
													});
													
													
												}
												});
											
												$( this ).dialog( "close" );
												
											}else{
												alert("Please any one combination first..");
											}
										},
										"Back": function(){
											$( "#sample_search_form" ).dialog("open");
											
											$( this ).dialog( "close" );
											
										}
									}
								}); 
								$('#bom_search_result_data').html(data);
								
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
	

			var rowid=3;
				
		$('#add_cat_row').on('click',function(){
					 var newrow='';
					 newrow='<tr id="row_add'+rowid+'">';
						newrow+='<td><input type="text" class="form-control outsole_article" id="outsole_article'+rowid+'" name="outsole_article[]" required /></td>';
						newrow+='<td><input type="text" class="form-control upper_leather_1" id="upper_leather_1'+rowid+'" name="upper_leather_1[]" required /></td>';
						newrow+='<td><input type="text" class="form-control upper_leather_2" id="upper_leather_2'+rowid+'" name="upper_leather_2[]" /></td>';
						newrow+='<td><input type="text" class="form-control lining" id="lining'+rowid+'" name="lining[]" required /></td>';
						newrow+='<td><input type="text" class="form-control socks" id="socks'+rowid+'" name="socks[]" required /></td>';
						newrow+='<td><input type="text" class="form-control socks_design" id="socks_design'+rowid+'" name="socks_design[]" /></td>';
						newrow+='<td><input type="text" class="form-control size" id="size'+rowid+'" onkeypress="return isNumberKey(event)"  name="size[]" value="0" /></td>';
						newrow+='<td><input type="text" class="form-control qty" id="qty'+rowid+'" onkeypress="return isNumberKey(event)"  name="qty[]" value="0" /></td>';
						newrow+='<td><input type="text" class="form-control price" id="price'+rowid+'" onkeypress="return isNumberKey(event)"  name="price[]" value="0" /></td>';
						newrow+='<td><input type="text" class="form-control remarks" id="remarks'+rowid+'" name="remarks[]" /></td>';
						newrow+='<td><a id="'+rowid+'" class="btn-link"><img src="images/b_drop.png"></a></td>';
						newrow+='<tr>';
		 
		 $("table#tbl_catalog tr:last").after(newrow);		
				rowid++;
		});
				
		$('body').on('click', 'a.btn-link', function() {
						
				var id = $(this).attr('id');				 
				 $(this).parents('tr').remove();
		});
			


		
		
			$('#apex_sales_part').keypress(function(event){
				var x= event.which;
				if (x==32){
					
					var v=$(this).val();
					var n=$(this).attr('name');
					var n2=$('#last').attr('name');
					var v2=$('#last').val();
					var fid=$(this).attr('id');
					
					var src='tbl_article_last';
					var cri= n2+"='"+v2+"' AND "+ n +" LIKE '"+ v+"%'";
					console.log(cri);
					search_helper(src,cri,n,fid);
					 $('#search_val').show();
					return false;
				}
			});
			
			$('#last').keypress(function(event){
				var x= event.which;
				if (x==32){
					
					var v=$(this).val();
					var n=$(this).attr('name');
					var fid=$(this).attr('id');
					
					var tsrc='tbl_article_last';
					var cri= n +" LIKE '"+ v+"%'";
					console.log(cri);
					search_helper(tsrc,cri,n,fid);
					 $('#search_val').show();
					return false;
				}
			});
			
			$('body').on('keypress', '.upper_leather_1', function() {
				
				var x= event.which;
				if (x==32){
				
				var n1=$('#apex_sales_part').attr('name');
				var v1=$('#apex_sales_part').val();
				var v2=$(this).val();
				var returnfield='upper_leather_1';
				var field_id=$(this).attr('id');
				  var table='tbl_order';
				  var condition=n1+"='"+v1+"' AND "+returnfield+" like '"+v2+"%'";
				  console.log(condition);
				  
					search_helper(table,condition,returnfield,field_id);
					 $('#search_val').show();
				return false;
				}
			
			});
				
	
	});	
	
</script>
<?php
}

?>












<script>
$(function(){
	$('.chkbox').attr('checked', false);
			 
	 $("body").on("click","#checkall",function(){
		 
		 
		if($("#checkall").is(":checked")){
			$("#sample_submit_for_catalog").find(":checkbox").attr("checked",this.checked);
			$("#sample_submit_for_catalog table tbody tr").css("background-color","#A1CD5F");
			$("#row_header").css("background-color","#FFFFFF");
		   }else{
			$("#sample_submit_for_catalog").find(":checkbox").attr("checked",this.checked);
			$("#sample_submit_for_catalog table tbody tr").css("background-color","#FFFFFF");
		   }
	 });
	 
	 $("body").on("click",".chkbox",function(){
		 
		 console.log("click lagse");
		 if($(this).is(":checked")){
			 $(this).closest('tr').css("background-color","#A1CD5F");
		 }else{
			  $(this).closest('tr').css("background-color","#FFFFFF");
		 }
		 
	 });
	 
	
});


	function ReturnField_Value(source,condition,returnfield){
		
		$(function(){
			$.ajax({
				url:'ajax_search.php',
				type:"POST",
				data:{source:source,condition:condition,returnfieldval:returnfield,token:'ajax_ReturnField_Value'},
				
				success:function(result){
					return result;
					
					}
				
			});
		});
		
	}
</script>
<!--
<div id="google_translate_element"></div><script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
}
</script><script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
-->