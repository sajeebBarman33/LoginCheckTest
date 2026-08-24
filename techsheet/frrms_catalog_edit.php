<?php
	require_once('../admin/auth.php');
	require('../admin/connection.php');
	require('../include/function_common.php');
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	
	$_m=$_GET['_m'];
	
	if(!isset($_m) && !isset($_GET['_id']))
	exit();
	
		$apex_sales_part='';
		$old_apex_aritcle='';
		$last='';
		$season='';
		$customer='';
		$pd='';
		$outsole_article='';
		$upper_leather_1='';
		$upper_leather_2='';
		$socks='';
		$socks_design='';
		$lining='';
		$lining2='';
		$size='';
		$price='';
		$remarks='';
		$user_id='';
	
	$catalog_id=$_GET['_id'];
	$SQL="SELECT sl, catalog_id, apex_sales_part, old_apex_aritcle, last, season, customer, pd,
			outsole_article,upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5, socks,socks_design, 
			lining, lining2, 
			size, qty, price, currency, update_status, remarks, user_id, entry_date, update_date
		FROM tbl_catalog WHERE catalog_id=$catalog_id";
	$rs=odbc_exec($conn_db,$SQL);
	$rs2=$rs;
	
	while(odbc_fetch_row($rs)){
	
		$apex_sales_part=odbc_result($rs,'apex_sales_part');
		$old_apex_aritcle=odbc_result($rs,'old_apex_aritcle');
		$last=odbc_result($rs,'last');
		$season=odbc_result($rs,'season');
		$customer=odbc_result($rs,'customer');
		$pd=odbc_result($rs,'pd');
		
	}
	
?>
<STYLE>
 .label-my{
	background-color:#5985A8;
 }
 .input-small{
	width:100px;
 }
</style>
<form method="POST" action="include/fnc_catelog_save.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="catelog_edit_form" id="catelog_edit_form" autocomplete="off"  >
	<input type="hidden" name="sql" value="catelog_update_submit">
	<input type="hidden" name="action" value="Update">
	<input type="hidden" name="catalog_id" value="<?php echo $catalog_id;?>" />
	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />


<div class="row ">
	<div id="breadcrumb" class="col-md-12">
		<div class="col-md-4">
		<ol class="breadcrumb">
			<li><a href="index.html">Dashboard</a></li>
			<li><a href="#">forms</a></li>
			<li><a href="#"> Catalogue Edit Form</a></li>
		</ol>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-xs-12 col-sm-12">
		<div class="box">
			<div class="box-header">
				<div class="col-sm-10  box-name">
					<span>Edit Catalog ID : <?php echo $catalog_id;?></span>
				</div>
				
				<div class="col-sm-2 pull-right ">
					<button class="btn btn-success" id="catelog_submit" type="submit">Update </button>
				</div>
				<div class=" box-icons pull-right">
					<a class="collapse-link">
						<i class="fa fa-chevron-up"></i>
					</a>
					<a class="expand-link">
						<i class="fa fa-expand"></i>
					</a>
			
					<!--a class="close-link">
						<i class="fa fa-times"></i>
					</a-->
				</div>
				<div class="no-move"></div>
			</div>
			<div class="box-content table-responsive">
			
					<div class="row">
					
					<div class="thumbnail col-md-5">
						<div class="row">
								
								<div class="col-sm-1 " style="text-align:right"><label class="label label-my">LAST</label></div>
								<div class="col-sm-4"><input type="text" class="form-control" id="last" name="last" value="<?php echo $last; ?>" /></div>
							
								<div class="col-sm-3" style="text-align:right">
									<label class="label label-my">APEX SALES PART</label>
								</div>
								<div  class="col-sm-4">
									<INPUT type="text" class="form-control" required="required" id="apex_sales_part" name="apex_sales_part" value="<?php echo $apex_sales_part; ?>"/>
								</div>
								<!--
								<div class="col-sm-2 " style="text-align:right"><label class="label label-my">OLD APEX ARTICLE</label></div>
								<div class="col-sm-2 "></div>
								-->
								<input type="hidden" class="form-control"  id="old_apex_aritcle" name="old_apex_aritcle"  value="<?php echo $old_apex_aritcle; ?>" readonly />
							
								
							</div>
					</div>
				
					<div class="thumbnail col-md-7">
						<div class="row">
						<div class="col-md-1" style="text-align:right"><label class="label label-my">SEASON</label></div>
						<div class="col-sm-2 "><input type="text" class="form-control"  id="season" name="season" value="<?php echo $season; ?>" /></div>
						<div class="col-sm-2 " style="text-align:right"><label class="label label-my">CUSTOMER</label></div>
						<div class="col-sm-3 "><input type="text" class="form-control"  id="customer" name="customer" value="<?php echo $customer; ?>" /></div>
						<div class="col-sm-1 " style="text-align:right"><label class="label label-my">PD</label></div>
						<div class="col-sm-3 ">
							<select type="text" class="form-control"  id="pd" name="pd">
								<option value="Apex" <?php $pd =='Apex' ? 'Selected' : ''; ?> >Apex</option>
								<option value="GDS"  <?php $pd =='GDS' ? 'Selected' : ''; ?>>GDS</option>
							</select>
						</div>
						</div>
							
					</div>
						
					</div>
					<div class="row">
					
					<table align="center" id="tbl_catalog" class="table table-responsive table-bordered">	
					<tr class="label-my" >
						<th><label class="label">OUTSOLE ARTICLE</label></th>
						<th><label class="label">UPPER LEATHER 1</label></th>
						<th><label class="label">UPPER LEATHER 2</label></th>
						<th><label class="label">LINING</label></th>
						<th><label class="label">SOCKS</label></th>
						<th><label class="label">SOCKS DESIGN</label></th>
						<th><label class="label">SIZE</label></th>
						<th><label class="label">QTY</label></th>
						<th><label class="label">PRICE</label></th>
						<th><label class="label">REMARKS</label></th>
						<th><label class="label">REMOVE</label></th>
					</tr>
					<?php
					$i=100;
					$rs2=odbc_exec($conn_db,$SQL);
					while(odbc_fetch_row($rs2)){
	
						$outsole_article=odbc_result($rs2,'outsole_article');
						$upper_leather_1=odbc_result($rs2,'upper_leather_1');
						$upper_leather_2=odbc_result($rs2,'upper_leather_2');
						$lining=odbc_result($rs2,'lining');
						$socks=odbc_result($rs2,'socks');
						$socks_design=odbc_result($rs2,'socks_design');
						$size=odbc_result($rs2,'size');
						$qty=odbc_result($rs2,'qty');
						$price=round(odbc_result($rs2,'price'),2);
						$remarks=odbc_result($rs2,'remarks');
						
				echo '<tr>
						<td><input type="text" class="form-control outsole_article" id="outsole_article'.$i.'" name="outsole_article[]" value="'.$outsole_article.'" required /></td>
						<td><input type="text" class="form-control upper_leather_1" id="upper_leather_1'.$i.'" name="upper_leather_1[]" value="'.$upper_leather_1.'" required /></td>
						<td><input type="text" class="form-control upper_leather_2" id="upper_leather_2'.$i.'" name="upper_leather_2[]" value="'.$upper_leather_2.'"  /></td>
						<td><input type="text" class="form-control lining" id="lining'.$i.'" name="lining[]" value="'.$lining.'"  /></td>
						<td><input type="text" class="form-control socks" id="socks'.$i.'" name="socks[]" value="'.$socks.'"  required /></td>
						<td><input type="text" class="form-control socks_design'.$i.'" id="socks_design" name="socks_design[]" value="'.$socks_design.'"  /></td>
						<td><input type="text" class="form-control size" id="size'.$i.'" onkeypress="return isNumberKey(event)"  name="size[]" value="'.$size.'"  /></td>
						<td><input type="text" class="form-control qty" id="qty'.$i.'" onkeypress="return isNumberKey(event)"  name="qty[]"  value="'.$qty.'"  /></td>
						<td><input type="text" class="form-control price" id="price'.$i.'" onkeypress="return isNumberKey(event)"  name="price[]" value="'.$price.'"  /></td>
						<td><input type="text" class="form-control remarks" id="remarks'.$i.'" name="remarks[]" value="'.$remarks.'"  /></td>
						<td><a class="btn-link"><img src="images/b_drop.png"></a></td>
					</tr>';
				$i++;
						
					}
					?>
					
					</table>
					<div class="col-sm-1 pull-right"><a class="btn btn-info" id="add_cat_row" >Add row</a> </div>

						
					</div> <!-- end row for basic-->
					<div class="row full-uploader">
					<div id="bootstrapped-fine-uploader">
						<div class="col-sm-2 col-md-6">
							<div class="thumbnail">
							<table>							
								<tr>
									<td class="label">	Picture</td>
									<td>
									<?php 
										$path=ReturnFieldValue("tbl_catalog_image","catalog_id=$catalog_id","file_path");
									?>
										<input type='file' name="catalog_img" id="catalog_img"  accept="image/x-png, image/gif, image/jpeg" onchange="readURL(this);" />
										<img id="blah" src="<?php echo $path; ?>" alt="" />
									</td>
								<tr>
							</table>
							</div>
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


	// SetMinBlockHeight($('.full-uploader'));
	//Load and run Uploader
	// LoadFineUploader(FileUpload);
	
	
	LoadDataTablesScripts(AllTables);
	
	LoadSelect2Script(DemoSelect2);
	
	SetMinBlockHeight($('.file-uploader'));
	// Load and run Uploader
	LoadFineUploader(FileUpload);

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
	WinMove();
			
			/*
			* Order Form Submit
			*/
		$('#last').focus();	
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
			


			
				//	$(document).on("click", "#catelog_submit", function (e) {
					 $('#catelog_edit_form').on('submit', function(e) {
						e.preventDefault(); // prevent default form submit
						
						var formData = new FormData($(this)[0]);
							
							$.ajax({
								type: "POST",
								url: "fnc_catalog_entry.php",
								data: formData,
								async: false,
								success: function(html){
								console.log(html);
									if(html!='fail'){
										$( "#dialog-msg").dialog({
												height: 360,
												width: 350,
												modal: true,
												open: function(event, ui){
												 	$('#message').show();
														$('#message').html('<strong><i>Save </i></strong> Successfully.');
														
														$("#catelog_edit_form")[0].reset();
														$('.btn-link').closest('tr').remove();
														
														
												},buttons: {
										
												Cancel: function() {
														$( this ).dialog( "close" );
														location.reload(true);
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
					
					var src='tbl_article_last';
					var cri= n +" LIKE '"+ v+"%'";
					console.log(cri);
					search_helper(src,cri,n,fid);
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
