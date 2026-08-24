<?php
require_once('admin/auth.php');
/**
	Mojjammal
	Costing
	Date :21 May 2018
**/	
?>
<!DOCTYPE html>
<html class=" js flexbox canvas canvastext webgl no-touch geolocation postmessage websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers applicationcache svg inlinesvg smil svgclippaths" lang="en"><!--<![endif]-->
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta charset="utf-8">
		<!-- Use the .htaccess and remove these lines to avoid edge case issues -->
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
		<title>Apex Footwear Limited - Costing</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		<link href="plugins/select2/select2.css" rel="stylesheet">
		<link href="css/bootstrap.css" rel="stylesheet">
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		<link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="css/style.css">
		<link href="plugins/fancybox/jquery.fancybox.css" rel="stylesheet">
		<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
		<!--	
		<script src="js/modernizr-2.0.6.js"></script>
		<script type="text/javascript" src="js/bootstrap-typeahead.js"></script> 
		<script type="text/javascript" src="plugins/morris/morris.js"></script> 
		<script src="js/notifIt.js" type="text/javascript"></script>
		<link href="css/notifIt.css" type="text/css" rel="stylesheet">
		-->	

		<link href="plugins/datatable/jquery.dataTables.min.css" rel="stylesheet">
<link href="plugins/datatable/buttons.dataTables.min.css" rel="stylesheet">


		<script type="text/javascript" src="js/jquery.js"></script>
		<script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 
		<script type="text/javascript" src="plugins/select2/select2.min.js"></script>
		<script src="js/bootstrap.js"></script>
		<style type="css/style">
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
		<script type="text/javascript">
		$(function(){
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
<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</a>
<?php
include("include/menu_dynamic.php");
?>				
<div id="top_menu_notification"></div>	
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
include('costing/costing_spec.php');
include('costing/costing_outsole.php');
/*
include('techsheet/frrms_technical_sheet.php');
include('techsheet/frm_sample.php');
include('techsheet/frm_sample_pd.php');
include('techsheet/frm_pd_sample.php');
include('techsheet/fnc_bom_basic_setup.php');
include('techsheet/fnc_material_setup.php');
include('techsheet/frrms_catalog.php');
include('techsheet/frrms_catalog_report.php');
include('techsheet/fnc_sample_dtls.php');
include('techsheet/bom_material_excel.php');
include('techsheet/get_bom_detail.php');
$change_req = new Sample_bom();
include('techsheet/structureUpload.php');
$spec_upload= new structureUpload();
include('techsheet/gds_spec_receive.php');
include('techsheet/partcode_update.php');
include("techsheet/fnc_srf_bom_receive_process.php");
include("techsheet/bom_material_modification.php");
*/
if (isset($_REQUEST['bom_id'])) {
	$bom_id = $_REQUEST['bom_id'];
	$bom_token = $_REQUEST['token'];
	calculate_spec_met($bom_id);
}

if (isset($_REQUEST['mdl_bom_id'])) {
	$mdl_bom_id = $_REQUEST['mdl_bom_id'];
	$mdlbom_token = $_REQUEST['token'];

	
	calculate_mdl_spec_met($mdl_bom_id);
}
	
$m = @$_GET["m"];	
switch ($m) {

case "pre_cost_calc_search":
		pre_cost_calc_search();
	break;
	
case "season_wise_material_search":
		season_wise_mat_list_search();
	break;

case "pre_cost_calc_edit":
		pre_cost_calc_edit_result();
	break;
	
case "currency_converter":
		currency_calculation();
	break;
	
case "part_code_price_list_upload":
		part_code_price_list_upload();
	break;
	
case "part_code_price_list_update":
		part_code_price_list_update();
	break;
	
case "part_code_price_list_remove":
		part_code_price_list_remove();
	break;
	
case "precost_completed_list":
		precost_completed_list();
	break;
	
case "product_family_st_costlist":
		product_family_st_costlist();
	break;

case "costing_calculation_view":
		$spec = $_GET['spec'];
		u2_spec_print($spec);
	break;
	
case "all_out_sole_sw":
		out_sole_alllist_search();
	break;
	
case "out_sole_list":
		out_sole_list_search();
	break;
	
case "outsole_cost_cal":
		//$os_part_no = $_REQUEST['os_part_no'];
		outsole_cost_cal();
	break;
	
case "outsole_stnd_cost_insert":
		outsole_stnd_cost_insert();
	break;
	
case "outsole_cost_completed_list":
		outsole_cost_completed_list();
	break;

case "out_sole_costing_view":
		$id = $_GET['out_sole_id'];
		u1_outsole_print($id);
	break;

case "out_sole_detail_cost_report":
		out_sole_detail_cost_report();
	break;

case "mdl_srf_search":
		mdl_srf_search();
	break;
	
case "pre_cost_calc_mdlbom_search":
		pre_cost_calc_mdlbom_search();
	break;

default:
	break;
}
?>
<?php
$sql = @$_POST["sql"];
switch ($sql) {
case "currency_converter_save":
	currency_converter_save();
	currency_calculation();
	break;
	
case "part_code_price_list_upload_save":
	part_code_price_list_upload_save();
	break;
	
case "precost_completed_list_search_result":
	precost_completed_list_search_result();
	break;
	
case "part_code_price_list_update_search_result":
	part_code_price_list_update_search_result();
	break;
	
case "part_code_price_list_remove_all":
	part_code_price_list_remove_all();
	break;
	
case "pre_cost_calc_search_result":
	pre_cost_calc_search_result();
	break;
	
case "product_family_st_costlist_result":
	product_family_st_costlist_result();
	break;
	
case "spec_material_cost_submit":
	spec_material_cost_submit();
	break;
	
case "spec_mat_cost_update":
	spec_mat_cost_update();
	break;
	
case "calculate_bom_met_edit":
	calculate_bom_met_edit();
	break;
	
case "currency_data_remove":
	currency_data_remove();
	break;
	
case "spec_material_search_result":
	spec_material_search_result();
	break;
	
case "outsole_material_search_result":
	outsole_material_search_result();
	break;
	
case "all_outsole_material_search_result":
	all_outsole_material_search_result();
	break;
	
case "outsole_stnd_cost_save":
	outsole_stnd_cost_save();
	break;
	
case "outsole_mat_cost_submit":
	outsole_mat_cost_submit();
	break;
	
case "outsole_complet_list_search_result":
	outsole_cost_compl_search_result();
	break;
	
case "out_sole_costing_edit":
	out_sole_costing_edit();
	break;
	
case "outsole_mat_cost_edit_submit":
	outsole_mat_cost_edit_submit();
	break;
	
case "out_sole_detail_cost_report_result":
	out_sole_detail_cost_report_result();
	break;
	
case "mdl_srf_search_result":
	mdl_srf_search_result();
	break;
	
case "mdl_srf_details":
	mdl_srf_details();
	break;
	
case "spec_material_cost_submit11":
	spec_material_cost_submit11();
	break;
	
case "pre_cost_calc_mdlbom_search_result":
	pre_cost_calc_mdlbom_search_result();
	break;
	
case "mdl_spec_material_cost_submit":
	mdl_spec_material_cost_submit();
	break;

default:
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


<script src="plugins/datatable/jquery.dataTables.min.js"></script>
<script src="plugins/datatable/dataTables.buttons.min.js"></script>
<script src="plugins/datatable/vfs_fonts.js"></script>
<script src="plugins/datatable/pdfmake.min.js"></script>
<script src="plugins/datatable/jszip.min.js"></script>
<script src="plugins/datatable/buttons.html5.min.js"></script>
<script src="plugins/datatable/buttons.print.min.js"></script>


<script type="text/javascript">
	$(document).ready(function() {
    $('#datatable-3').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
    } );
} );

</script>




<script>
$(function(){
$(".date_picker").datepicker({format: 'yyyy-mm-dd'});
});
</script>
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
setTimeout(notify, 50000);
$(".choose_select").select2();	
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
</html>
