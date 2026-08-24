<?php
  require_once('admin/auth.php');

?>

<!DOCTYPE html>

<html class=" js flexbox canvas canvastext webgl no-touch geolocation postmessage websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers applicationcache svg inlinesvg smil svgclippaths" lang="en"><!--<![endif]--><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

		<meta charset="utf-8">
		
		<!-- Use the .htaccess and remove these lines to avoid edge case issues -->
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

		    <title>Apex Footwear Limited</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		
		<link href="plugins/select2/select2.css" rel="stylesheet">
		<link href="css/bootstrap.css" rel="stylesheet">
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		
		<link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

		<link rel="stylesheet" href="css/style.css">
		<script src="js/notifIt.js" type="text/javascript"></script>
        <link href="css/notifIt.css" type="text/css" rel="stylesheet">
		
		<link href="plugins/fancybox/jquery.fancybox.css" rel="stylesheet">
		
		<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
		
		
	<!--	
		<script src="js/modernizr-2.0.6.js"></script>
	-->	
		<script type="text/javascript" src="js/jquery.js"></script>
		
		<script type="text/javascript" src="js/bootstrap-typeahead.js"></script> 
		
		<script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 

		<script type="text/javascript" src="plugins/select2/select2.min.js"></script>
		
		<script type="text/javascript" src="plugins/morris/morris.js"></script> 
		<script src="js/bootstrap.js"></script>

        <script type="text/javascript">
				
            $(function()
            {
			    $('.nav-tabs').tab();
                $('.tip').tooltip();
				$('#tabs').tab();
			
			$('#loading').fadeOut('slow');	
			$('#test').fadeOut(2000);
			});

        </script>		
		
	</head>


	
		<?php
		include("admin/connection.php");
		include("include/function_common.php");
		include("include/function_last.php");
		
		?>
	
	
	<body height=100%>
		<nav class="navbar navbar-inverse">
			<div class="navbar-inner">
				<div class="container">
				<?php
				include("include/menu.php");
				?>
				
				<div id="top_menu_notification">
				</div>
				
				</div>
			</div>
		</nav>


							<?php
							
include('ajax/frrms_technical_sheet.php');	

include('ajax/frm_sample.php');
include('ajax/frm_pd_sample.php');
	
include('ajax/fnc_bom_basic_setup.php');	
include('ajax/fnc_material_setup.php');	
						
//include('ajax/frrms_catalog_list.php');							
include('ajax/frrms_catalog.php');							

include('ajax/frrms_catalog_report.php');							
//include('ajax/dashboard.php');							
						
//	bom_print(10);
				
//sample_bom_print('2482');			
							
							$m = @$_GET["m"];	

							  switch ($m) {
								  
								 /*  case "parent_ts_prepare":
										parent_ts_prepare();
								  break;
								   */
								    
								  case "sample_entry":
										sample_entry();
								  break;
								   
								  case "parent_ts_prepare":
										parent_ts_prepare();
								  break;
								  case "BOM_SEARCH":
										BOM_SEARCH();
								  break;
								  
								  /* frrms_catalog_list.php */
								   case "calalog_entry_form":
										calalog_entry_form();
								  break;
									
								/* Basic Setup for BOM  */

									case "element_list":
									element_list();
									break;
									
								  case "material_list":
									material_list();
									break;
								  	
								  case "sample_release_to_pd":
									sample_release_to_pd();
									break;
								  
								  
								  
								  /* frm_sample.php */
								  case "sample_list_for_update":
									sample_list_for_update();
									break;
								  
								  /* frm_pd_sample.php */
								  case md5("sample_list_for_update_pd"):
									sample_list_for_update_pd();
									break;
								 

								 case "s_TS":
								  sample_bom_print($_GET['id']);
								  break;
								  
								  case "search_for_sample_ts_print":
								  search_for_sample_ts_print();
								  break;
								  
								  
								  case "P_S_TS":
								  ts_print_for_sample($_GET['id']);
								  break;
								  
								  case "fnc_catalog_report":
								  fnc_catalog_report();
								  break;
								  
								  
								  case "bom_print":
									bom_print($_GET['bom_no']);
								  break;
								  
									default:
									break;
									}
							?>


							
							<?php
							$sql = @$_POST["sql"];
							
							  switch ($sql) {
								
								case "parent_ts_prepare_submit":
									parent_ts_prepare_submit();
								break;
								
				
								case "BOM_EDIT":
								//BOM_for_MRP();
									BOM_EDIT();
								break;
								case "bom_edit_submit":
									bom_edit_submit();
								break;
								
								case "print_bom":
									bom_print($_POST['BOM_NO']);
								break;
								
								case "element_entry_form_submit":
									element_entry_form_submit();
									element_list();
								break;
								
								case "element_update_form_submit":
									element_update_form_submit();
									element_list();
								break;
								
								case "material_entry_form_submit":
									material_entry_form_submit();
									material_list();
								break;
								case "material_update_form_submit":
									material_update_form_submit();
									material_list();
								break;
								
								
								case "sample_save_submit":
								sample_save_submit();
								break;
								
								/* frm_sample.php */
								case "sample_info_edit":
									sample_update_form();
								break;
									
								case "sample_info_update_submit":
									sample_info_update_submit();
								break;
								
								/* frm_pd_sample.php */
								case "pd_sample_info_edit":
									pd_sample_update_form();
								break;
									/* 
								case "sample_info_update_submit":
									sample_info_update_submit();
								break; */
									
								case "sample_release_to_pd_submit":
								sample_release_to_pd_submit();
								break;
								
								case "pd_sample_info_update_submit":
								pd_sample_info_update_submit();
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
		
	<script defer="" src="js/devoops.js"></script>
		<script defer="" src="js/plugins.js"></script>
		<script defer="" src="js/script.js"></script>
		<script src="js/bootstrap-datepicker.js"></script>
		<script src="js/user_defined_js.js"></script>
		<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
		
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
	
setTimeout(notify, 500);
	
		
	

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

	<style>
	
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


	</style>

</html>
