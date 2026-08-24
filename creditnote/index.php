<?php
require_once ('../admin/auth.php');
?>

<!DOCTYPE html>
<!-- saved from url=(0039)http://bootstrapmaster.com/live/genius/ -->
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

<!-- start: Meta -->
<meta charset="utf-8">
<title>Apex Footwear Ltd.</title>
<!-- end: Meta -->

<!-- start: Mobile Specific -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- end: Mobile Specific -->

<!-- start: CSS -->
<link href="../plugins/select2/select2.css" rel="stylesheet">
<link href="../plugins/select2/select2-bootstrap.css" rel="stylesheet">

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.min.css" rel="stylesheet">
<link href="assets/css/retina.min.css" rel="stylesheet">
<link href="assets/css/print.css" rel="stylesheet" type="text/css"
	media="print">
<link href="../plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">


<!-- end: CSS -->

<script src="assets/js/jquery-2.1.0.min.js"></script>

<script src="../plugins/select2/select2.min.js"></script>
<script src="../plugins/jquery-ui/jquery-ui.min.js"></script>


<!-- start: Favicon and Touch Icons -->
<link rel="apple-touch-icon-precomposed" sizes="144x144"
	href="assets/ico/apple-touch-icon-144-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="114x114"
	href="assets/ico/apple-touch-icon-114-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="72x72"
	href="assets/ico/apple-touch-icon-72-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="57x57"
	href="assets/ico/apple-touch-icon-57-precomposed.png">
<link rel="shortcut icon" href="assets/ico/favicon.png">
<!-- end: Favicon and Touch Icons -->

<style type="text/css">
.jqstooltip {
	position: absolute;
	left: 0px;
	top: 0px;
	visibility: hidden;
	background: rgb(0, 0, 0) transparent;
	background-color: rgba(0, 0, 0, 0.6);
	filter: progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000,
		endColorstr=#99000000);
	-ms-filter:
		"progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000)";
	color: white;
	font: 10px arial, san serif;
	text-align: left;
	white-space: nowrap;
	padding: 5px;
	border: 1px solid white;
	z-index: 10000;
}

.jqsfield {
	color: white;
	font: 10px arial, san serif;
	text-align: left;
}
</style>
</head>

<body>
	<!-- start: Header -->
	<header class="navbar ">
		<div class="container">
			<button class="navbar-toggle" type="button" data-toggle="collapse"
				data-target=".sidebar-nav.nav-collapse">
				<span class="icon-bar"></span> <span class="icon-bar"></span> <span
					class="icon-bar"></span>
			</button>
			<a id="main-menu-toggle" class="hidden-xs open"><i class="fa fa-bars"></i></a>
			<a class="navbar-brand col-md-2 col-sm-1 col-xs-2" href="#"><span>OMS</span></a>
			<!--
			<div id="search" class="col-sm-4 col-xs-8 col-lg-3">
				<select>
					<option>everything</option>
					<option>messages</option>
					<option>comments</option>
					<option>users</option>
			  	</select>
				<input type="text" placeholder="search">
				<i class="fa fa-search"></i>
			</div>
			<!-- start: Header Menu -->
			<div class="nav-no-collapse header-nav">
				<ul class="nav navbar-nav pull-right">
					<!-- start: Message Dropdown -->
					<li class="dropdown hidden-xs" id="message_notification"></li>
					<!-- end: Message Dropdown -->


					<li class="dropdown hidden-xs"></li>
					<!-- start: Notifications Dropdown -->
					<li class="dropdown hidden-xs"><a class="btn dropdown-toggle"
						data-toggle="dropdown" href="#"> </a></li>
					<li class="dropdown hidden-xs"><a class="btn dropdown-toggle"
						data-toggle="dropdown" href="#"> </a></li>
					<!-- end: Notifications Dropdown -->


					<!-- start: User Dropdown -->
					<li class="dropdown"><a class="btn account dropdown-toggle"
						data-toggle="dropdown">
							<div class="avatar">
								<img
									src="../images/<?php echo $_SESSION['SESS_MEMBER_ID'];?>.jpg"
									alt="Avatar">
							</div>
							<div class="user">
								<span class="hello">Welcome!</span> <span class="name"><?php echo $_SESSION['SESS_NAME'];?></span>
							</div>
					</a>
						<ul class="dropdown-menu">
							<!--
							<li><a href="http://bootstrapmaster.com/live/genius/index.html#"><i class="fa fa-user"></i> Profile</a></li>
							<li><a href="http://bootstrapmaster.com/live/genius/index.html#"><i class="fa fa-cog"></i> Settings</a></li>
							<li><a href="http://bootstrapmaster.com/live/genius/index.html#"><i class="fa fa-envelope"></i> Messages</a></li>
							-->
							<li><a href="#" id="UserImageChange"><i class="fa fa-user"></i>
									Change Image</a></li>

							<li><a href="../home.php?m=<?php echo md5('change_pass') ?>">Change
									Password</a></li>
							<li><a href="../admin/logout.php"> <i class="fa fa-off"></i>Log
									out
							</a></li>

						</ul></li>
					<!-- end: User Dropdown -->
				</ul>
			</div>
			<!-- end: Header Menu -->

		</div>
	</header>
	<!-- end: Header -->
	<?php
	include ("methods/func_credit_note.php");
	include ("methods/func_credit_note_quality_ncd.php");
	include ("methods/func_credit_note_quality.php");
	include ("methods/func_cn_discount_charge.php");
	include ("methods/func_credit_note_release_and_approval.php");
	include ("methods/func_credit_note_commercial.php");
	include ("methods/func_credit_note_print.php");
	include ("methods/func_credit_note_search_action.php");
	
	include ("../include/function_common.php");
	
	?>
		<div class="container">
		<div class="row">

			<!-- start: Main Menu -->
			<div id="sidebar-left" class="col-lg-2 col-sm-1 "
				style="overflow: wrap;">
				<div class="sidebar-nav nav-collapse collapse navbar-collapse">
				<?php
				
				include ('methods/menu_dynamic.php');
				?>
				
				</div>


				<a href="#" id="main-menu-min" class="full visible-md visible-lg"><i
					class="fa fa-angle-double-left"></i></a>
			</div>
			<!-- end: Main Menu -->

			<!-- start: Content -->
			<div id="content" class="col-lg-10 col-sm-11 ">


				<div class="row">

					<div class="col-sm-12 col-md-12">
						<ol class="breadcrumb">
							<li><a href="#">OMS</a></li>
							<li class="active">Credit Note</li>
							<!--
						<div class="form-group choose-date hidden-xs">
						  	<div class="controls">
								<div class="input-group">
									<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
									<input type="text" class="form-control" id="daterange" value="09/09/2013 - 09/28/2013">
									<span class="input-group-addon"><i class="fa fa-chevron-down"></i></span>
								</div>
						  	</div>
						</div>
					-->
						</ol>



						<div class="row">

							<div class="col-lg-12">
								<?php
								
								if (isset ( $_GET ['token'] )) {
									
									switch ($_GET ['token']) {
										
										case md5 ( "comission_update" ) :
											cust_discount_commission_upate_form ( $_GET ['sl'] );
											break;
										
										case md5 ( "CN List for Edit" ) :
											cn_credit_note_list ();
											break;
										
										case md5 ( "comission_entry" ) :
											cust_discount_commission_setup ();
											break;
										
										case md5 ( "cn_delay_discount_form" ) :
											cn_delay_discount_form ();
											break;
											
										case md5 ( "credit_note_remove" ) :
											credit_note_remove ( $_GET ['sl'] );
											break;
											
										case "delete_credit_notes" :
											all_delete_credit_note_list ();
											break;
										
										case md5 ( "DELAY DISCOUNT_edit" ) :
											cn_discount_update_form ( $_GET ['sl'] );
											break;
										
										case md5 ( "QUALITY NCD DISCOUNT_edit" ) :
											cn_qc_ncd_discount_update_form ( $_GET ['sl'] );
											break;
										
										case md5 ( "QUALITY DISCOUNT_edit" ) :
											cn_qc_discount_update_form ( $_GET ['sl'] );
											break;
										
										case md5 ( "cn_qc_ncd_discount_form" ) :
											cn_qc_ncd_discount_form ();
											break;
										
										case md5 ( "cn_qc_discount_form" ) :
											cn_qc_discount_form ();
											break;
										
										case md5 ( "list_for_release" ) :
											cn_credit_note_list_for_release ();
											break;
										
										case md5 ( "cn_release" ) :
											cn_release ( $_GET ['sl'] );
											cn_credit_note_list_for_release ();
											break;
										
										case md5 ( "cn_credit_note_approval_pending_list" ) :
											cn_credit_note_approval_pending_list ();
											break;
										
										case md5 ( "approval" ) :
											approval_process ( $_GET ['status'], $_GET ['sl'] );
											break;
										
										case md5 ( "cn_commercial_pending_list" ) :
											cn_commercial_pending_list ();
											break;
										
										case md5 ( "cn_adjust_commercial" ) :
											cn_adjust_form ( $_GET ['sl'] );
											break;
										
										case md5 ( "cn_commercial_edit_list" ) :
											cn_commercial_edit_list ();
											break;
										
										case md5 ( "cn_adjust_commercial_edit" ) :
											cn_adjust_edit_form ( $_GET ['sl'] );
											break;
										
										case md5 ( "cn_adjust_commercial_complete" ) :
											cn_adjust_commercial_complete ( $_GET ['sl'] );
											break;
										
										case md5 ( "cn_complete_list" ) :
											cn_complete_list ();
											break;
										
										case ("cn_credit_note_list_for_print") :
											cn_credit_note_list_for_print ();
											break;
										
										case md5 ( "cn_print" ) :
											cn_print ( $_GET ['sl'], $_GET ['cn_type'] );
											break;
											
										case "cn_discount_charge_form" :
											cn_discount_charge_form ();
											break;
											
										case "search_form_for_credit_note" :
											search_form_for_credit_note();
											break;
											
										case "search_credit_note_export" :
											search_credit_note_export();
											break;
											
										case "credit_note_hold_action" :
											credit_note_hold_action_search_form();
											break;	
											
										case "search_credit_note_report" :
											search_credit_note_report();
											break;
											
										case "search_credit_note_om" :
											search_credit_note_om();
											break;
										
										case md5 ( "CHARGE_edit" ) :
											cn_discount_charge_update_form ( $_GET ['sl'] );
											break;
									}
								}
								
								if (isset ( $_POST ["sql"] )) {
									
									switch ($_POST ['sql']) {
										
										CASE "credit_note_search_form_submit" :
											search_form_for_credit_note_submit();
											break;
										
										CASE "credit_note_hold_action_form_submit" :
											credit_note_hold_action_search_form_submit();
											break;
											
										CASE "search_credit_note_export_submit" :
											search_credit_note_export_submit();
											break;
											
										CASE "search_credit_note_report_form_submit" :
											search_credit_note_report_form_submit();
											
											break;
										
										CASE "cust_discount_commission_setup_submit" :
											cust_discount_commission_setup_submit ();
											cust_discount_commission_setup ();
											
											break;
										CASE "cust_discount_commission_upate_form_submit" :
											cust_discount_commission_upate_form_submit ();
											cust_discount_commission_setup ();
											break;
										
										CASE "cn_delay_discount_form_submit" :
											cn_delay_discount_form_submit ();
											break;
										
										CASE "cn_delay_discount_update_form_submit" :
											cn_delay_discount_update_form_submit ();
											break;
										
										CASE "cn_qc_ncd_discount_form_submit" :
											cn_qc_ncd_discount_form_submit ();
											break;
										
										CASE "cn_qc_ncd_discount_update_form_submit" :
											cn_qc_ncd_discount_update_form_submit ();
											break;
										
										CASE "cn_qc_discount_form_submit" :
											cn_qc_discount_form_submit ();
											break;
										
										CASE "cn_qc_discount_update_form_submit" :
											cn_qc_discount_update_form_submit ();
											break;

											case "cn_discount_charge_update_form_submit":
											cn_discount_charge_update_form_submit();
											break;
										
										CASE "cn_adjust_form_submit" :
											cn_adjust_form_submit ();
											cn_commercial_pending_list ();
											break;
										
										CASE "cn_adjust_edit_form_submit" :
											cn_adjust_edit_form_submit ();
											cn_commercial_edit_list ();
											break;
										
										CASE "user_image_change" :
											image_change ();
											break;
											
										CASE "cn_discount_charge_form_submit" :
											cn_discount_charge_form_submit ();
											break;
											
										CASE "search_credit_note_om_submit" :
											search_credit_note_om_submit();
											break;
									}
								}
								
								?>
									
								</div>
							<!--/col-->
						</div>
						<!--/row-->




					</div>
					<!--/row-->






				</div>
				<!--/col-->


			</div>
			<!--/row-->



		</div>
		<!--/row-->



	</div>
	<!--/container-->

	<div id="mail_list"></div>

	<div class="modal fade" id="myModal1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"
						aria-hidden="true">×</button>
					<h4 class="modal-title">Modal title</h4>
				</div>
				<div class="modal-body">
					<p>Here settings can be configured...</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="button" class="btn btn-primary">Save changes</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
	<!-- /.modal -->

	<div class="clearfix"></div>

	<div class="modal fade" id="ImageChange">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"
						aria-hidden="true">×</button>
					<h3 class="modal-title">Change Picture</h3>
				</div>
				<div class="modal-body">
					<form method="POST" action="index.php"
						enctype="multipart/form-data">
						<input type="hidden" name="sql" value="user_image_change">
						<div class="row-fluid">
							<div class="col-md-3">
								<h4>Picture :</h4>
							</div>
							<div class="col-md-9">

								<input type='file' name="user_img" accept="image/jpeg"
									onchange="readIMG(this);" />
							</div>
						</div>

						<div class="row" align="center">
							<div class="col-md-12">
								<?php
								$user_id = $_SESSION ["SESS_MEMBER_ID"];
								if (file_exists ( "../images/" . $user_id . ".jpg" )) {
									
									echo '<img id="blah" src="../images/' . $user_id . '.jpg" alt="" class="thumbnail img-responsive" />';
								} else {
									echo '<img id="blah" src="../qc_defect_image/no_img.jpg" alt="" class="thumbnail img-responsive" />';
								}
								?>
								
								</div>
						</div>
				
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Save changes</button>
				</div>
			</div>
			<!-- /.modal-content -->
			</form>
		</div>
		<!-- /.modal-dialog -->
	</div>
	<!-- /.modal -->

	<div class="clearfix"></div>



	<div class="modal" id="input_modal" tabindex="-1" role="dialog"
		aria-labelledby="myModalLabel" aria-hidden="true">
		<div id="input_modal_body"></div>
	</div>
	<div class="modal large fade" id="email_Modal" tabindex="-1"
		role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div id="email_modal_body"></div>
	</div>



	<script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- page scripts -->
	<script src="assets/js/jquery-ui-1.10.3.custom.min.js"></script>
	<script src="assets/js/jquery.ui.touch-punch.min.js"></script>

<script src="assets/js/moment.min.js"></script>
	<script src="assets/js/daterangepicker.min.js"></script>

	<script src="assets/js/jquery.dataTables.min.js"></script>
	<script src="assets/js/dataTables.bootstrap.min.js"></script>

	<!-- theme scripts -->
	<script src="assets/js/custom.min.js"></script>
	<script src="assets/js/core.min.js"></script>

	<script src="../js/user_defined_js.js"></script>

	<script src="assets/js/jquery.knob.modified.min.js"></script>


	<script>

$("document").ready(function(){

    $( ".datepicker" ).datepicker({dateFormat:"yy-mm-dd"});
  
});

function readIMG(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
				
                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result)
						.width(350);
                       
						
					$('.fancybox').attr('href',e.target.result);

                };
			
			reader.readAsDataURL(input.files[0]);
            }
        }	

	$(function(){

		$("#UserImageChange").on("click", function(){
			$("#ImageChange").modal('show');
		});
	});


	function notify(){
		$.ajax({
				url:"methods/fnc_notification.php",
				type:"get",
				data:{notify_menu:"notify_menu"},
				success: function(result){
					$('#message_notification').html(result);
					
					setTimeout(notify, 1000 * 60 * 15);

				}
			});
	}
	
//setTimeout(notify, 500);
setTimeout(notify, 700);



$('<audio id="chatAudio"><source src="../sms.wav" type="audio/wav"></audio>').appendTo('body');
	
	$('body').on('click', '#read_all', function() {
			console.log("test");
			$.ajax({
				url:"methods/fnc_notification.php",
				type:"get",
				data:{key:"read_all", status_change:"email_status_change"},
				beforeSend:function(){
					$('#read_all').hide();
					$('#read_all').html('<i class="fa fa-spinner fa-spin fa-2x text-center">Please wait ....</i>');
					$('#read_all').fadeIn(1000);
				},
				success: function(){
					console.log('process complete');
					$('#read_all').html("Complete");
					  $('#myModal').modal('hide');	
					  
					  setTimeout(notify, 500); // call notify menu refresh
				}
			});
	});
	
	
$('body').on('click', '#all_email_list', function() {
			console.log("test");
			$.ajax({
				url:"methods/fnc_notification.php",
				type:"get",
				data:{all_email_list:"all_email_list"},
				beforeSend:function(){
					
				},
				success: function(result){
						
					  $('#mail_list').html(result);
					  
					  $('#myModal').modal('show');	
					  
					 
				}
			});
	});
	
	
	$('body').on('click', '.email_details', function() {
		var notify_id=$(this).attr('id');
			read_status(notify_id);
		 setTimeout(notify, 500); // call notify menu refresh
	});
	
	$('body').on('click', '.email_all', function() {
		var notify_id=$(this).attr('id');
		read_status(notify_id,600);
		 setTimeout(notify, 15*60*1000); // call notify menu refresh
		 clearTimeout(notify);
		
	});
	$('body').on('click', '#all_mail_close', function() {

		 setTimeout(notify, 10); // call notify menu refresh
		
	});
	
	$('body').on('click', '.e_read', function() {
		var status_id=$(this).attr('id');
		read_status(status_id);
		
				 ($(this).closest("tr")).addClass("alert alert-danger");
		 setTimeout(notify, 500); // call notify menu refresh
	});
	
	function read_status(status_id){
		
			$.ajax({
				url:"methods/fnc_notification.php",
				type:"get",
				data:{key:"details", email_id:status_id, status_change:"email_status_change"},
				beforeSend:function(){
					$('#email_Modal').animate({scrollTop: '10'},'100000');
						},
				success: function(result){

					$('#email_modal_body').html(result);
					
					$('#email_Modal').modal({
						show:true,
						width:'80%'
					});
					
				}
				
			});
			// setTimeout(notify, 500); // call notify menu refresh
	}
	



	/*
		var g1;
		$(function(){
			 var abid = new JustGage({
			  id: "abid", 
			  value: getRandomInt(1000, 6900), 
			  min: 100,
			  max: 10000,
			  title: "Empty Tank",
			  label: "Test Data"
			});
	 var g1 = new JustGage({
							  id: "g1", 
							  value: 12,
							  min: 1,
							  max: 123,
							  title: "",
							  label: ""
							});
		});
		
		setInterval(function() {
			
			$.ajax({
				url:"methods/live_stock.php",
				type:"get",
				data:{token:"stock"},
				dataType: 'json',   
				success:function(data){
					$.each(data,function(i,o){
						console.log(o.stock);
						var stock;
						var capacity;
						var tankid;
						var tankdesc;
						stack=o.stock;
						capacity=o.capacity;
						tankid=o.TankId;
						tankdesc=o.TankDesc;
						
						//g1.refresh(getRandomInt(350, 3245));
						
					});
					
				//	g1.refresh(getRandomInt(350, result));
				//	abid.refresh(result);          
				//	g3.refresh(getRandomInt(101, result));
				//	var per=(result/50000)*100;
					
				}
			});
         
        }, 2500);
		 */
		
	</script>


	<div id="dialog-form" style="display: none">

		<div class="row form-group">
			<div class="col-sm-12" style="vertical-align: middle;">
				<div id="msg" class="text-center" style="vertical-align: middle;"></div>
				<select multiple id="selection">
				</select>
			</div>
		</div>
	</div>


	<div id="shop_order_dtls" style="display: none">

		<div class="row form-group">
			<div class="col-sm-12" style="vertical-align: middle;">
				<div id="msg" class="text-center" style="vertical-align: middle;"></div>
				<div id="modal_body"></div>
			</div>
		</div>
	</div>

</body>
</html>


<?php
function image_change() {
	$user_id = $_SESSION ["SESS_MEMBER_ID"];
	
	$name = $_FILES ['user_img'] ['name'];
	if (strlen ( $name ) > 0) {
		
		list ( $txt, $ext ) = explode ( ".", $name );
		
		$ext = explode ( '.', basename ( $_FILES ['user_img'] ['name'] ) );
		$target_path = "../images/";
		$target_path = $target_path . $user_id . "." . $ext [count ( $ext ) - 1];
		
		if (move_uploaded_file ( $_FILES ['user_img'] ['tmp_name'], $target_path )) {
			
			$img_name = $txt . "." . $ext [count ( $ext ) - 1];
			;
		}
	}
}

?>