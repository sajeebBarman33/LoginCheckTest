<?php
	require_once('admin/auth.php');
?>

<!DOCTYPE html>
<script type="text/javascript">	
	var start = new Date();
</script>
<html class=" js flexbox canvas canvastext webgl no-touch geolocation postmessage websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers applicationcache svg inlinesvg smil svgclippaths" lang="en"><!--<![endif]-->
<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

		<!-- Use the .htaccess and remove these lines to avoid edge case issues -->
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

		    <title>Apex Footwear Limited </title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		
		<link href="css/bootstrap.css" rel="stylesheet">	
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		
		<link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

		<link rel="stylesheet" href="css/build.css" rel="stylesheet" type="text/css">
		 
		<link href="plugins/select2/select2.css" rel="stylesheet">
		
		<link rel="stylesheet" href="css/style.css">
		<link rel="stylesheet" href="css/notifIt.css">
		
		<link rel="stylesheet" href="css/tree_style.css">

				<style type="text/css">
					
		  .dropdown-menu{
		          height: :auto;
		          max-height: 500px;
		          overflow-x: auto; 
		        }
		      .dropdown-submenu > .dropdown-menu{
		          position: relative;
		          left: 0;
		          top: 0;
		          margin: 0;
		      }
		</style>

		<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
		
		<script type="text/javascript" src="js/jquery.js"></script>
		
		<!--script type="text/javascript" src="js/bootstrap-typeahead.js"></script--> 
		
		<script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 
				
		<script type="text/javascript" src="plugins/select2/select2.min.js"></script>

		<script src="js/bootstrap.js"></script>


        <script type="text/javascript">
				
            $(function()
            {
			    $('.nav-tabs').tab();
                $('.tip').tooltip();
				$('#tabs').tab();
			});

        </script>

        <script type="text/javascript">
		$(document).ready(function(){
		    $("#spinner").bind("ajaxSend", function() {
		        $(this).show();
		    }).bind("ajaxStop", function() {
		        $(this).hide();
		    }).bind("ajaxError", function() {
		        $(this).hide();
		    });
		 
		     });
		</script>

	</head>
			
		<?php
		include("admin/connection.php");
		include("include/function_common.php");
		include("include/function_dashboard.php");
		include("function_send_email.php");

		/**
		* 
		**/
		include("include/testing/cust_test_zone.php");
		include("include/testing/test_lab.php");
		include("include/testing/ib_test_request.php");
		include("include/testing/test_fail_parameter.php");
		include("include/testing/testing_department.php");
		include("include/testing/testing_pd.php");


		include("include/testing/ib_pickup_test_request.php");
		
		
    include("include/testing/Selftest.php");
    
    $selftest= new Selftest();
	
	
    include("include/testing/testing_reports.php"); 
    $testreport= new TestReport();
    
    


		?>
	
	
	<body height=100%>
		<nav class="navbar navbar-inverse">
			<div class="navbar-inner">
				<div class="container">
					<a href="#" class="scrollToTop"><i class="fa fa-question fa-lg"></i></a>
				<?php
				//include("include/menu.php");
				include("include/menu_dynamic.php");
				?>
				
				<div id="top_menu_notification">
				</div>

				<ul class="nav">
					<li class="dropdown">
						<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="fa fa-question fa-lg"></i></a>
						<ul class="dropdown-menu">
							<li><a class=" view-pdf" target="_blank" href="manual/qc/QC MANUAL FOR IB AND QC ADMIN.pdf" >QC Manual IB & QC Admin</a></li>
							<li><a class=" view-pdf" target="_blank" href="manual/qc/QC MANUAL FOR PRODUCTION TEAM USERS.pdf" >QC MANUAL FOR PRODUCTION TEAM USERS</a></li>
						
						</ul>
					</li>
				</ul>
				
				<ul class="nav pull-right">
				<li class="dropdown">
				
				  <a data-toggle="dropdown" class="dropdown-toggle" href="#">Hi! <?php echo $_SESSION['SESS_NAME']; ?><b class="caret"></b></a>
				  <ul class="dropdown-menu">
					<li><a href="admin/logout.php" >Log out</a></li>
					<li><a href="home.php?m=<?php echo md5('change_pass') ?>">Change Password</a></li>
					
				  </ul>
				</li>
				</ul>
				
				</div>
			</div>
		</nav>
	
						<?php
							
							$m = @$_GET["m"];

							  switch ($m) {

							  	case "duplicate_ref_article_check":
							  	duplicate_ref_article_check();
							  	break;

							  		// test Ref article modification
							  	case "search_for_ref_article_modification";
							  	search_for_ref_article_modification();
							  	break;


								  
								  case "self_test_entry_form":
									$selftest->self_test_entry_form();
									break;

									case "salf_test_list_for_edit";
										$selftest->salf_test_list_for_edit();
										break;
									case "self_test_edit":
										$selftest->self_test_edit_form($_GET["id"]);
										break;
									
									case "salf_test_list_for_submission":
										$selftest->salf_test_list_for_submission();
										break;
									case "self_test_list_for_result":
										$selftest->self_test_list_for_result();
										break;
									case "str_result":
										$selftest->str_result_entry($_GET["id"]);
										break;
										
										case "selftest_details_report":
										$selftest->selftest_details_report();
									 break;
									 
									
										
										
										 case "test_fail_report":
											$testreport->test_fail_details();
											break;
										
									

							  		/* src: include/testing/cust_test_zone.php */
							  		case "test_zone_entry":
										test_zone_entry(); 
									break;

							  		/* src: include/testing/cust_test_zone.php */
									
									case "cust_test_zone_edit":
									if(isset($_GET['id'])){

										cust_test_zone_edit($_GET['id']);
									}else{
										cust_test_zone_edit(0);
									}
									break;

							  		/* src: include/testing/test_lab.php */
									
								  case "test_lab_entry":
										test_lab_entry();
									break;
									
							  		/* src: include/testing/test_lab.php */
									
									case "test_lab_edit":
									if(isset($_GET['id'])){
										test_lab_edit($_GET['id']);
										}else{
											test_lab_edit(0);
										}
									break;
									
								  /* src: include/testing/ib_test_request.php */
									
									case "search_form_for_test":
										search_form_for_test();
									break;

									 /* src: include/testing/ib_pickup_test_request.php */
									
									 case "search_form_for_pickup_test":
										search_form_for_pickup_test();
									break;
									 /* src: include/testing/test_fail_parameter.php */
									
									case "test_fail_parameter_entry":
										test_fail_parameter_entry();
									break;

									/**/
									case "test_fail_parameter_edit":
										test_fail_parameter_edit($_GET['id']);
									break;
								  
									case "home":
									//dashboard();
									break;

									
										/* src: include/testing/testing_department.php */
							  		case "tr_pending_list":
							  			tr_pending_list();
							  		break;

							  		    case md5("tr_material_entry"):
										tr_material_entry($_GET['id'],$_GET['stage']);
										break;
									
										
									case "retest_list":
										retest_list();
										break;

							  		case "tr_material_entry_edit_list":
							  		tr_material_entry_edit_list();
							  		break;

							  		case md5("tr_material_edit"):
							  		tr_material_edit($_GET['id']);
							  		break;

							  		case "tr_complete_sample_list":
							  		tr_complete_sample_list();
							  		break;

							  		case md5("test_request_form"):
							  			test_request_form($_GET['id']);
							  		break;


							  		case "test_result_pending_list":
							  			test_result_pending_list();
							  		break;

							  		case md5("test_result_entry_form"):
							  			test_result_entry_form($_GET['id']);
							  		break;

							  		/* src: include/testing/testing_pd.php*/
							  		case "tr_sample_request_list":
										tr_sample_request_list();
									break;

									case "test_status_list":
										test_status_list();
									break;

									case "test_payment_approval":
										test_payment_approval();
									break;

									case "test_payment_status":
										test_payment_status();
									break;

									case "test_payment_summary":
									 test_payment_summary();
									 break;


									case "duplicate_ref_article_list":
									duplicate_ref_article_list();
									break;

									case "tr_sample_request_list_for_bulk_update":
									tr_sample_request_list_for_bulk_update();
									break;

									default:

									break;
								}
						
							$sql = @$_POST["sql"];

							  switch ($sql) {

							  	
							  		case "tr_sample_request_list_for_bulk_update_submit":
							  		tr_sample_request_list_for_bulk_update_submit();
							  		break;


							  		// Ref article modification
								  	case "search_test_ref_aticle_submit":
								  	search_test_ref_aticle_submit();
								  	break;
								  	
								  	case "test_ref_aticle_submit_for_update":
								  	test_ref_aticle_submit_for_update();
								  	search_for_ref_article_modification();
								  	break;


								  
							  		case "submit_to_test_request_form":
							  		submit_to_test_request_form();
							  		break;
							  		

								   case "test_result_and_payment_form":
								   test_result_and_payment_form();
								   break;
																  
									case "str_result_bulk_entry_submit":
									$selftest->str_result_bulk_entry_submit();
									break;
														   
									case "self_test_request_submit":
										$selftest->self_test_request_submit();
										break;
									
									case "self_test_edit_submit":
										$selftest->self_test_edit_submit();
										break;
									case "test_submission_sql":
										$selftest->test_submission_sql();
										break;
									
									case "str_result_entry_submit":
										$selftest->str_result_entry_submit();
										break;
										
										case "selftest_details_report_submit":
										$selftest->selftest_details_report_submit();
									break;
								   
								   
							  		
							  		case "test_zone_edit_submit":
							  		test_zone_edit_submit();
							  		test_zone_entry();

							  		break;

							  		case "test_zone_entry_submit":
							  			test_zone_entry_submit();
							  			test_zone_entry();
							  		break;

							  		/* src: include/testing/test_lab.php */

							  		case "test_lab_entry_submit":
							  			test_lab_entry_submit();
							  			test_lab_entry();

									/* src: include/testing/test_lab.php */

							  		case "test_lab_edit_submit":
							  			test_lab_edit_submit();
							  			test_lab_entry();

							  			/* src: include/testing/test_fail_parameter.php*/

							  		case "test_fail_parameter_entry_submit":
							  			test_fail_parameter_entry_submit();
							  		break;

							  		case "test_fail_parameter_edit_submit":
							  			test_fail_parameter_edit_submit();
							  			test_fail_parameter_entry();
							  		break;

							  			/* src: include/testing/ib_test_request.php*/

							  		case "search_form_for_test_submit":
							  			search_form_for_test_submit();

							  		break;

									  case "search_form_for_pickup_test_submit":
										search_form_for_pickup_test_submit();

									break;

							  		case "test_request_submit":
							  			test_request_submit();
							  		break;

							  		case "tr_material_entry_submit":
							  		tr_material_entry_submit();
							  		break;

							  		case "tr_material_eidt_submit":
							  		tr_material_eidt_submit();
							  		break;

							  		case "tr_released_to_pd_submit":
							  		tr_released_to_pd_submit();
							  		break;

							  		case "tr_pd_status_form_submit":
							  			tr_pd_status_form_submit();
							  		break;

							  		case "test_request_form_submit":
							  			test_request_form_submit();
							  		break;

							  		case "test_result_form_submit":
							  			test_result_form_submit();
							  		break;
									
							  		case "search_form_for_test_status_result_submit":
							  			search_form_for_test_status_result_submit();
							  		break;
							  		case "search_test_payment_approval_submit":
							  			search_test_payment_approval_submit();
							  		break;
							  		case "search_test_payment_status_submit":
							  			search_test_payment_status_submit();
							  		break;

							  		case "test_payment_summary_submit":
							  		test_payment_summary_submit();
							  		break;

							  		case "test_result_pending_list_search_result": //mj
											test_result_pending_list_search_result();
											break;

									default:
								//	home();
									break;
									}
										
							?>
			
			
<div class="modal" id="input_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div id="input_modal_body">
	</div>
</div>
<div class="modal large fade" id="email_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div id="email_modal_body">
	</div>
</div>

<div class="modal"></div>


<div id="dialog-form" style="display:none">

<div class="row form-group">
<div class="col-sm-12" style=" vertical-align: middle;">
	<div id="msg" class="text-center" style=" vertical-align: middle;"></div>
	<select multiple id="selection" >
	</select>
</div>
</div>
</div>



		
		<script type="text/javascript" src="js/user_defined_js.js"></script>
		<script type="text/javascript" src="js/devoops.js"></script>
		<script type="text/javascript" src="js/plugins.js"></script>
		<script type="text/javascript" src="js/script.js"></script>
		<script type="text/javascript" src="js/notifIt.js"></script>
		<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
		<script type="text/javascript" src="js/bootstrap-datepicker.js"></script>


	<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>




		<!--[if lt IE 7 ]>
			<script src="http://localhost/fusioninvoice/assets/default/js/dd_belatedpng.js"></script>
			<script type="text/javascript"> DD_belatedPNG.fix('img, .png_bg'); //fix any <img> or .png_bg background-images </script>
		<![endif]-->

		<!-- Prompt IE 6 users to install Chrome Frame. Remove this if you want to support IE 6.
			 chromium.org/developers/how-tos/chrome-frame-getting-started -->
		<!--[if lt IE 7 ]>
		  <script src="//ajax.googleapis.com/ajax/libs/chrome-frame/1.0.3/CFInstall.min.js"></script>
		  <script type="text/javascript">window.attachEvent('onload',function(){CFInstall.check({mode:'overlay'})})</script>
		<![endif]-->


<script type="text/javascript" language="javascript" >

$(document).ready(function() {
	var x="";
	var y="";
	
	function notify(){
		$.ajax({
				url:"include/fnc_notification.php",
				type:"get",
				data:{notify_menu:"notify_menu"},
				success: function(result){
					$('#top_menu_notification').html(result);
					
					setTimeout(notify, 1000 * 60 * 15);

				}
			});
	}
	
//setTimeout(notify, 500);
setTimeout(notify, 7000);
	
	$('<audio id="chatAudio"><source src="sms.wav" type="audio/wav"></audio>').appendTo('body');
	
	$('body').on('click', '#read_all', function() {
			console.log("test");
			$.ajax({
				url:"include/fnc_notification.php",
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
				url:"include/fnc_notification.php",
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
				url:"include/fnc_notification.php",
				type:"get",
				data:{key:"details", email_id:status_id, status_change:"email_status_change"},
				beforeSend:function(){
					$('#email_Modal').animate({scrollTop: '10'},'100000');
						},
				success: function(result){

					$('#email_modal_body').html(result);
					
					$('#email_Modal').modal({show:true});
					
				}
				
			});
			// setTimeout(notify, 500); // call notify menu refresh
	}
	
});
		

	var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()	
</script>



	
</body>

<style type="text/css">


	/*
	Add by abid for loading image
	*/
/* Start by setting display:none to make this hidden.
   Then we position it in relation to the viewport window
   with position:fixed. Width, height, top and left speak
   speak for themselves. Background we set to 80% white with
   our animation centered, and no-repeating */
.scrollToTop{
	padding:10px; 
	text-align:center; 
	font-weight: bold;
	color: #444;
	text-decoration: none;
	position:fixed;
	right:0px;
	bottom:0px;
    height:50px;
    margin-bottom:0px;
    width:40px;
	/*display:none;
	top:75px;
	background: whiteSmoke;
	
	background: url('arrow_up.png') no-repeat 0px 20px;*/
}
.scrollToTop:hover{
	text-decoration:none;
}
/* When the body has the loading class, we turn
   the scrollbar off with overflow:hidden */
body.loading {
    overflow: hidden;   
}

/* Anytime the body has the loading class, our
   modal element will be visible */
body.loading .modal {
    display: block;
}

	/*
	Close Loading Image

	*/
	
	.dd-menu{
		max-height:400px;
		width:300px;
		overflow:hidden;
		overflow-y:auto;
		text-align:left;
	}
	
/* 	.dd-menu li{
		text-decoration: overline;
	} */
	
	.dd-menu .row-fluid{
		background-color:#4e4e4e;
	}
	
	a.dd-toggle{
		position: relative;
	}
	.dd-menu::-webkit-scrollbar{
		width:8px;
		background-color: #FFD777;
		
	}
	a.dd-toggle:: before{
		content:'';
		display: inline-block;
		border-left: 7px solid transparent;
		border-right: 7px solid transparent;
		border-bottom: 7px solid #CCC;
		border-bottom-color: rgba(0,0,0,0.2);
		position: absolute;
		bottom: -2px;
		right: 7px;
		display: none;
	}
		
	a.dd-toggle:: after{
		content:'';
		display: inline-block;
		border-left: 6px solid transparent;
		border-right: 6px solid transparent;
		border-bottom: 6px solid white;
		position: absolute;
		bottom: -2px;
		right: 8px;
		z-index: 1001;
		display: none;
	}
	
 .open > a.dd-toggle:: before,
	.open > a.dd-toggle:: after{
			display: block;
	}
	

	.dd-menu::-webkit-scrollbar-track {
		-webkit-box-show: inset 0 0 6px rgba(0,0,0,0.3);
		border-radius: 10px;
		background-color: #F5F6F7;
	}
	.dd-menu::-webkit-scrollbar-thumb {
		border-radius: 8px;
		-webkit-box-show: inset 0 0 6px rgba(0,0,0,0.5);
		background-color: #939393;
		
	} 

	
	  .modal-content {
        position: relative;
        background-color: #fff;
        border: 1px solid #999;
        border: 1px solid rgba(0,0,0,0.2);
        border-radius: 6px;
        outline: 0;
        -webkit-box-shadow: 0 3px 9px rgba(0,0,0,0.5);
        box-shadow: 0 3px 9px rgba(0,0,0,0.5);
        background-clip: padding-box;
        width: 900px; /* SET THE WIDTH OF THE MODAL */
        margin: 50px 0 0 -150px; /* CHANGE MARGINS TO ACCOMMODATE THE NEW WIDTH */
    }


	.sticky {
    position: fixed;
    top: 75px;
}


    .iframe-container {    
    padding-bottom: 60%;
    padding-top: 30px; height: 0; overflow: hidden;
}
 
.iframe-container iframe,
.iframe-container object,
.iframe-container embed {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
	</style>
	
</html>



<script type="text/javascript">
$(window).load(function() {


var diff=(new Date() - start)/1000;
	 notif({ type: "danger",
			width: 200,
			height: 30,
			position: "bottom",
			autohide: 1,
			msg: "Page Loading Time :"+diff + "Sec",
			opacity: 30,
			multiline: 0,
			fade: 0,
			//bgcolor: "blue",
			color: "",
			timeout: 3000,
			zindex: null,
			offset: 0,
			callback: null,
			clickable: false
	 });

	 $('#loading').fadeOut('slow');

		$('.datepicker').datepicker({
		    format: 'yyyy-mm-dd',
		    startDate: '-3d'
		}).on('changeDate', function(ev) {
					 $(this)[0].focus();
					  $(this).datepicker("hide");
					});

   });



		
		// Prevent the backspace key from navigating back.
$(document).unbind('keydown').bind('keydown', function (event) {
    var doPrevent = false;
    if (event.keyCode === 8) {
        var d = event.srcElement || event.target;
        if ((d.tagName.toUpperCase() === 'INPUT' && 
             (
                 d.type.toUpperCase() === 'TEXT' ||
                 d.type.toUpperCase() === 'PASSWORD' || 
                 d.type.toUpperCase() === 'FILE' || 
                 d.type.toUpperCase() === 'EMAIL' || 
                 d.type.toUpperCase() === 'SEARCH' || 
                 d.type.toUpperCase() === 'DATE' )
             ) || 
             d.tagName.toUpperCase() === 'TEXTAREA') {
            doPrevent = d.readOnly || d.disabled;
        }
        else {
            doPrevent = true;
        }
    }

    if (doPrevent) {
        event.preventDefault();
    }
});


/*
* This is the plugin
*/
(function(a){a.createModal=function(b){defaults={title:"",message:"Your Message Goes Here!",closeButton:true,scrollable:false};var b=a.extend({},defaults,b);var c=(b.scrollable===true)?'style="max-height: 420px;overflow-y: auto;"':"";html='<div class="modal fade" id="myModal">';html+='<div class="modal-dialog">';html+='<div class="modal-content">';html+='<div class="modal-header">';html+='<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>';if(b.title.length>0){html+='<h4 class="modal-title">'+b.title+"</h4>"}html+="</div>";html+='<div class="modal-body" '+c+">";html+=b.message;html+="</div>";html+='<div class="modal-footer">';if(b.closeButton===true){html+='<button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>'}html+="</div>";html+="</div>";html+="</div>";html+="</div>";a("body").prepend(html);a("#myModal").modal().on("hidden.bs.modal",function(){a(this).remove()})}})(jQuery);

/*
* Here is how you use it
*/
$(function(){    
    $('.view-pdf').on('click',function(){
        var pdf_link = $(this).attr('href');
        var iframe = '<div class="iframe-container"><iframe src="'+pdf_link+'"></iframe></div>'
        $.createModal({
        title:'My Title',
        message: iframe,
        closeButton:true,
        scrollable:false
        });
        return false;        
    });    
})




$(document).ready(function() {
    $('#datatable-3').DataTable( {
		dom: 'Bfrtip',
        buttons: [
            'excel'
       ],
	  //  "scrollY":'300px',
		"paging": false,
		"searching": true,
		//
		//scrollX:true,
      //  scrollCollapse:true,
       
		
		
   } );
} );


$(document).ready(function() {
    $('#datatable-300').DataTable( {
		paging: false,
		searching: true,
		
       // scrollCollapse:true,
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
		
		
    } );
} );

</script>

