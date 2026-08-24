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
		
		 <span id="load"></span>
	</ul>
</div>

<div class="main-area">
	<div class="table-content">

<form method="POST" action="fnc_catelog_save.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="catelog_entry_form" id="catelog_entry_form" autocomplete="off"  >
	<input type="hidden" name="sql" value="catelog_save_submit">
	<input type="hidden" name="action" value="Save">
	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

<div class="row-fluid">
		
		<div class="col-sm-12">
			<div class="widget">
				<div class="widget-title">

		<div class="box">
			<div class="box-header">
				<div class="col-sm-10  box-name">
					<span>Catalogue Entry From</span>
				</div>
				
				<div class="col-sm-1 pull-right ">
					<button class="btn btn-success" id="catelog_submit" type="submit">Save </button>
				</div>
				
			</div>
		</div>
		</div>
		<div class="padded">
		
			<div class="row-fluid">
			
	<div class="col-sm-12">
			<div class="box-content table-responsive">
			
					<div class="row-fluid ">
					
					<div class="thumbnail col-md-6">
						<div class="row">
						<div class="col-sm-3" style="text-align:right"><label class="label label-my">APEX SALES PART</label></div>
								<div  class="col-sm-4">
									<INPUT type="text" class="form-control" required="required" id="apex_sales_part" name="apex_sales_part" />
								</div>
								<!--
								<div class="col-sm-2 " style="text-align:right"><label class="label label-my">OLD APEX ARTICLE</label></div>
								<div class="col-sm-2 "></div>
								-->
								<input type="hidden" class="form-control"  id="old_apex_aritcle" name="old_apex_aritcle" readonly />
							
								<div class="col-sm-1 " style="text-align:right"><label class="label label-my">LAST</label></div>
								<div class="col-sm-4"><input type="text" class="form-control" id="last" name="last" /></div>
							
							</div>
					</div>
					<div class="thumbnail col-md-6">
						<div class="row">
						<div class="col-md-2" style="text-align:right"><label class="label label-my">SEASON</label></div>
						<div class="col-sm-4 "><input type="text" class="form-control"  id="season" name="season" /></div>
						<div class="col-sm-3 " style="text-align:right"><label class="label label-my">CUSTOMER</label></div>
						<div class="col-sm-3 "><input type="text" class="form-control"  id="customer" name="customer" /></div>
						</div>
							
					</div>
						
					</div>
					
					<div class="row-fluid">
					
					<table align="center" id="tbl_catalog" class="table table-responsive table-bordered">	
					<tr class="label-my" >
						<th><label class="label">OUTSOLE ARTICLE</label></th>
						<th><label class="label">UPPER LEATHER 1</label></th>
						<th><label class="label">UPPER LEATHER 2</label></th>
						<th><label class="label">LINING</label></th>
						<th><label class="label">SOCKS</label></th>
						<th><label class="label">SOCKS DESIGN</label></th>
						<th><label class="label">PRICE</label></th>
						<th><label class="label">REMARKS</label></th>
						<th><label class="label">REMOVE</label></th>
					</tr>
					<tr>
						<td><input type="text" class="form-control outsole_article" id="outsole_article" name="outsole_article[]" required /></td>
						<td><input type="text" class="form-control upper_leather_1" id="upper_leather_1" name="upper_leather_1[]" required /></td>
						<td><input type="text" class="form-control upper_leather_2" id="upper_leather_2" name="upper_leather_2[]" /></td>
						<td><input type="text" class="form-control lining" id="lining" name="lining[]" /></td>
						<td><input type="text" class="form-control socks" id="socks" name="socks[]" required /></td>
						<td><input type="text" class="form-control socks_design" id="socks_design" name="socks_design[]" /></td>
						<td><input type="text" class="form-control price" id="price" onkeypress="return isNumberKey(event)"  name="price[]" value="0" /></td>
						<td><input type="text" class="form-control remarks" id="remarks" name="remarks[]" /></td>
						<td></td>
					</tr>
					</table>
					<div class="col-sm-1 pull-right"><a class="btn btn-info" id="add_cat_row" >Add row</a> </div>

						
					</div> <!-- end row for basic-->
					<div class="row">
						<div class="col-sm-2 col-md-6">
							<div class="thumbnail">
							<table>							
								<tr>
									<td class="label">	Picture</td>
									<td>
										<input type='file' name="catalog_img" id="catalog_img" class="form-control"  accept="image/x-png, image/gif, image/jpeg" onchange="readURL(this);" />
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
	WinMove();
			
			/*
			* Order Form Submit
			*/
			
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
					 $('#catelog_entry_form').on('submit', function(e) {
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

		
		
			$('#apex_sales_part').keypress(function(event){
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
			
			$('#last').keypress(function(event){
				var x= event.which;
				if (x==32){
					var v=$(this).val();
					var n=$(this).attr('name');
					var n2=$('#apex_sales_part').attr('name');
					var v2=$('#apex_sales_part').val();
					var fid=$(this).attr('id');
					
					var src='tbl_article_last';
					var cri= n2+"='"+v2+"' AND "+ n +" LIKE '"+ v+"%'";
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

<?php

}
?>