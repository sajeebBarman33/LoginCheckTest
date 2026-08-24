<?php
	require_once('../admin/auth.php');
?>
<form id="user_reg_form" method="post" action="functions.php" class="form-horizontal">

<div class="row">
	<div id="breadcrumb" class="col-md-12">
		<ol class="breadcrumb">
			<li><a href="#">User Manage</a></li>
			
		</ol>
	</div>
</div>


<div class="row">
	
	<div id="message" >
	</div>

</div>
<div class="row">

				
				<input type="hidden" name="user_reg_form_submit" value="true" />
				<input type="hidden" name="action" value="save" />
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($session['user_name'].'_'); ?>" />


	<div class="col-xs-12 col-sm-8">
		<div class="box">
			<div class="box-header">
				<div class="box-name">
					<i class="fa fa-search"></i>
					<span>User Registration form</span>
				</div>
				<div class="box-icons">
					<a class="collapse-link">
						<i class="fa fa-chevron-up"></i>
					</a>
					<a class="expand-link">
						<i class="fa fa-expand"></i>
					</a>
					<!--
					<a class="close-link">
						<i class="fa fa-times"></i>
					</a>
					-->
				</div>
				<div class="no-move"></div>
			</div>

			
			<div class="box-content">
					<fieldset>
						<div class="form-group">
							<label class="col-sm-3 control-label">Full Name</label>
							<div class="col-sm-5">
								<input type="text" class="form-control" name="user_name" placeholder="User Name"  required="required" />
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">User ID</label>
							<div class="col-sm-5">
								<input type="text" class="form-control" id="user_id" name="user_id" placeholder="User ID" required="required" />
								<div id="user_id_check"></div>
							</div>
						</div>
						
						<div class="form-group">
						
							<label class="col-sm-3 control-label">Email address</label>
							<div class="col-sm-5">
								<input type="email" class="form-control" name="user_email" placeholder="Email" required="required" />
							</div>
						</div>
					<fieldset>
					
						<div class="form-group">
							<label class="col-sm-3 control-label">Password</label>
							<div class="col-sm-5">
								<input type="password" class="form-control" name="user_pass" id="user_pass" required="required" placeholder="Password" />
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Retype password</label>
							<div class="col-sm-5">
								<input type="password" class="form-control" name="user_pass_confirm" id="user_pass_confirm" required="required" placeholder="Confirm Password" />
							</div>
						</div>
					</fieldset>
						
						<div class="form-group">
							<label class="col-sm-3 control-label">User Level</label>
							<div class="col-sm-5">
								<select class="populate placeholder" name="user_level" id="user_level" >
									<option value="user">User</option>
									<option value="viewer">Viewer</option>
									<option value="admin">Admin</option>
									<option value="IM Admin">IM Admin</option>
									</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Area</label>
							<div class="col-sm-5">
								<select class="populate placeholder" name="user_area" id="user_area" >
									<option value="IM">IM</option>
									<option value="OM">OM</option>
									<option value="MRP Admin">MRP Admin</option>
									<option value="MRP User">MRP User</option>
									<option value="ALL">ALL</option>
									</select>
							</div>
		
						</div>
					<div class="form-group">
					<div class="col-sm-9 col-sm-offset-3">
						<button id="user_reg"  type="submit" class="btn btn-primary">Submit</button>
					</div>
					
				</div>
				
			</div>
			
		</div>
	</div>
	
	<div class="col-xs-12 col-sm-4">
		<div class="box">
			<div class="box-header">
				<div class="box-name">
					<span>Privilege Menu</span>
					
				</div>
				<div class="box-icons">
					<a class="collapse-link">
						<i class="fa fa-chevron-up"></i>
					</a>
					<a class="expand-link">
						<i class="fa fa-expand"></i>
					</a>
					<!--
					<a class="close-link">
						<i class="fa fa-times"></i>
					</a>
					-->
				</div>
				<div class="no-move"></div>
			</div>
			<div class="box-content">
			
			<ul class="main-menu " style="color:#000000; list-style:none;">
				
				<?PHP
				
				foreach ($menu as $key => $value){
					
					echo '<li >
							
							<input type="checkbox" name="chkmenu[]" value="'.$key.'"/>
							
							'.$key
							.'</a>';
				
						echo '<ul>';
							
								foreach( $value as $submenu){
									echo '<li style="color:#000000; list-style:none;"><input type="checkbox" name="chkmenu[]" value="'.$submenu.'"/>'.$submenu.'</li>';
								}
								
						echo '</ul>';

					echo '<li>';
				}
				?>
			</ul>
			
			<!--
			<table align="center" class="table " id="table_static">
				<tr>
					<td>Menu </td>
					<td>
					<select  class="populate placeholder" id="element_menu" ><option> -- Select Menu -- </option></select>
					</td>
					<td>
						<input id="addButton" type="button" value="AddRow" />
					</td>
				</tr>
			</table>
			
			
					<div class="form-group">
					<table id="table_dynamic" class="table table-condensed"  >
						<thead>
							<tr>
								<th>Privilege Menu</th>
								<th>Remove</th>
							</tr>
						</thead>
					</table>
					</div>
			
			-->
		</fieldset>
				
		</form>
			
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
// Run Select2 plugin on elements
function DemoSelect2(){
	$('#s2_with_tag').select2({placeholder: "Select OS"});
	$('#s2_country').select2();
	$('#element_menu').select2();
	$('#user_area').select2();
	$('#user_level').select2();
}
// Run timepicker
function DemoTimePicker(){
	$('#input_time').timepicker({setDate: new Date()});
}
$(document).ready(function() {
	// Create Wysiwig editor for textare
	TinyMCEStart('#wysiwig_simple', null);
	TinyMCEStart('#wysiwig_full', 'extreme');
	// Add slider for change test input length
	FormLayoutExampleInputLength($( ".slider-style" ));
	// Initialize datepicker
	$('#input_date').datepicker({setDate: new Date()});
	// Load Timepicker plugin
	LoadTimePickerScript(DemoTimePicker);
	// Add tooltip to form-controls
	$('.form-control').tooltip();
	LoadSelect2Script(DemoSelect2);
	// Load example of form validation
	LoadBootstrapValidatorScript(DemoFormValidator);
	// Add drag-n-drop feature to boxes
	WinMove();
	
 	// Get menu name
			$.ajax({
			type: "POST",
			url: "ajax_menu.php",
			cache: false,
			success: function(html)
			{
			$('#element_menu').html(html);
			} 
		});
		
 // add more menu
		var trid=1;
		
		$("#addButton").click(function () {

			var n1 = $("#element_menu").val();
			$("#table_dynamic").append('<tr id="'+trid+'" ><td><input type="hidden" name="approved_menu[]" value="'+ n1 +'"/>' + n1 + '</td><td><img src="images/b_drop.png" class="deleteButton" /></td></tr>');
			$("#element_menu").focus();
		});
    
		/*  update stop
		$(document).on("click", ".updateButton", function (e) {
			var n1 = $("#element_menu").val();
			var target = e.target;
			var cId = $(target).closest('tr').attr('id');
			var hcId="#hidden"+cId;
			
			$(target).closest('tr').html('<td><input type="hidden" name="previlige_menu[]" value="'+ n1 +'"/>' + n1 + '</td><td><img src="images/update_2.png" class="updateButton" /></td><td><img src="images/b_drop.png" class="deleteButton" /></td>');
			
		});
		 */
		
		$(document).on("click", ".deleteButton", function (e) {
			var target = e.target;
			$(target).closest('tr').remove();

		});
		//var currentURL= windows.location.href;
		
		$(document).on("click", "#user_reg", function (e) {
		event.preventDefault();
		// field validation
		
		var error_msg='<alert class="alert alert-dandger">Following fields are required</alert><br /><ol>';
		var i=1;
		$(".form-control").each(function(){
		
			var defaultVal = $(this).attr('required');
				console.log(defaultVal);
		
			if(defaultVal=='required'){
				if($(this).val()==''){
				var getname = $(this).attr('placeholder');
				error_msg=error_msg+'<li>'+getname+' </li>';
				i++;
				}
			}
		
		});
		if( error_msg=='<alert class="alert alert-dandger">Following fields are required</alert><br /><ol>'){
					
		/* 
			if($('#user_id').val()==''){
					$("#message").html('id blank, please check');
					return;
			}
			if($('#user_name').val()==''){
					$("#message").html('Name blank, please check');
					return;
			} */
			
			$.ajax({
				type: "POST",
				url: "fnc_user_manage.php",
				data: $("#user_reg_form").serialize(),
				success: function(html){
					$("#message").html(html);
					$("#user_reg_form")[0].reset();
					$('.deleteButton').closest('tr').remove();
					$("#element_menu").reset();
				},
				error: function(){
					console.log("fail");
				}
				
			});
		
		}else{
			$("#message").html(error_msg);
		return;
		}

		
		});
		
		$('#user_id').change(function(){
		var user_id=$(this).val();
		var check=1;
		var data={
			user_id:user_id,
			user_id_check:check
		};
		$.ajax({
			type:"POST",
			url:"fnc_user_manage.php",
			data:data,
			success:function(html){
			console.log(html);
				$("#user_id_check").html(html);
			}
		})
			
		});
	
});
</script>

