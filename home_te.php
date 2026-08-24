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
		<!--
		<link rel="stylesheet" href="css/producteev.css">
		
		<link rel="stylesheet" href="css/thirdparty.css">
	-->
		<link href="css/bootstrap.css" rel="stylesheet">
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		
		<link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

		<link rel="stylesheet" href="css/style.css">
		
		<script src="js/notifIt.js" type="text/javascript"></script>
        <link href="css/notifIt.css" type="text/css" rel="stylesheet">
		
		<!--
		<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
		-->
		
		<style type="text/css">.dropbox-chooser { width: 152px; height: 25px; cursor: pointer;
  background-image: url('https://www.dropbox.com/static/images/widgets/chooser-button-sprites.png'); }

@-webkit-keyframes rotate {
  from  { -webkit-transform: rotate(0deg); }
  to   { -webkit-transform: rotate(360deg); }
}

@keyframes rotate {
  from  { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

@media
(-webkit-min-device-pixel-ratio: 1.5),
(min-resolution: 144dpi) {
  .dropbox-chooser {
    background-image: url('https://www.dropbox.com/static/images/widgets/chooser-button-sprites-2x.png');
    background-size: 305px auto;
    -webkit-background-size: 305px auto;
  }
  .dropbox-chooser:hover { background-position: 0 -50px; }
  .dropbox-chooser:active { background-position: 0 -100px; }
  .dropbox-chooser-used { background-position: 304px 0; }
  .dropbox-chooser-used:hover { background-position: 304px -50px; }
  .dropbox-chooser-used:active { background-position: 304px -100px; }
}

.dropbox-chooser:hover { background-position: 0 -25px; }
.dropbox-chooser:active { background-position: 0 -50px; }
.dropbox-chooser-used { background-position: 152px 0; }
.dropbox-chooser-used:hover { background-position: 152px -25px; }
.dropbox-chooser-used:active { background-position: 152px -50px; }
.dropbox-chooser-disabled { opacity: 0.4}

.dropbox-saver, .dropbox-saver:link, .dropbox-saver:hover {
  display: inline-block;
  height: 14px;
  font-family: "Open Sans", "Helvetica Neue", "Helvetica", sans-serif;
  font-size: 11px;
  font-weight: 600;
  color: #636363;
  text-decoration: none;
  padding: 2px 7px 4px 3px;
  border: 1px solid #ebebeb;
  border-radius: 2px;
  border-bottom-color: #d4d4d4;
  background: #fcfcfc;
background: -moz-linear-gradient(top, #fcfcfc 0%, #f5f5f5 100%);
background: -webkit-linear-gradient(top, #fcfcfc 0%, #f5f5f5 100%);
background: linear-gradient(to bottom, #fcfcfc 0%, #f5f5f5 100%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#fcfcfc', endColorstr='#f5f5f5',GradientType=0);
}
.dropbox-saver-default:hover, .dropbox-saver-error:hover {
  border-color: #dedede;
  border-bottom-color: #cacaca;
  background: #fdfdfd;
background: -moz-linear-gradient(top, #fdfdfd 0%, #f5f5f5 100%);
background: -webkit-linear-gradient(top, #fdfdfd 0%, #f5f5f5 100%);
background: linear-gradient(to bottom, #fdfdfd 0%, #f5f5f5 100%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#fdfdfd', endColorstr='#f5f5f5',GradientType=0);
}
.dropbox-saver-default:active, .dropbox-saver-error:active {
  border-color: #d1d1d1;
  box-shadow: inset 0 1px 1px rgba(0,0,0,0.1);
}

.dropbox-saver .saver-btn-status {
  display: inline-block;
  width: 15px;
  height: 14px;
  vertical-align: bottom;
  margin: 0 5px 0 2px;
  background: transparent url('https://www.dropbox.com/static/images/widgets/dbx-saver-status.png') no-repeat;
}

.dropbox-saver-default .saver-btn-status {
  background-position: 0px 0px;
}

.dropbox-saver-progress .saver-btn-status {
  width: 18px;
  margin: 0 4px 0 0;
  background: url('https://www.dropbox.com/static/images/widgets/dbx-progress.png') no-repeat center center;
  -webkit-animation-name: rotate;
  -webkit-animation-duration: 1.7s;
  -webkit-animation-iteration-count: infinite;
  -webkit-animation-timing-function: linear;
  animation-name: rotate;
  animation-duration: 1.7s;
  animation-iteration-count: infinite;
  animation-timing-function: linear;
}

.dropbox-saver-success .saver-btn-status {
  background-position: -15px 0px;
}

.dropbox-saver-disabled {
  background: #e0e0e0;
  border: 1px #dadada solid;
  border-bottom: 1px solid #ccc;
  box-shadow: none;
}

.dropbox-saver-disabled .saver-btn-status {
  background-position: -30px 0px;
}

.dropbox-saver-error .saver-btn-status {
  background-position: -45px 0px;
}

@media only screen and (-webkit-min-device-pixel-ratio: 1.4) {
  .dropbox-saver .saver-btn-status {
    background-image: url('https://www.dropbox.com/static/images/widgets/dbx-saver-status-2x.png');
    background-size: 60px 14px;
    -webkit-background-size: 60px 14px;
  }

  .dropbox-saver-progress .saver-btn-status {
    background: url('https://www.dropbox.com/static/images/widgets/dbx-progress-2x.png') no-repeat center center;
    background-size: 20px 20px;
    -webkit-background-size: 20px 20px;
  }
}

.dropbox-saver:hover, .dropbox-chooser:hover {
  text-decoration: none;
  cursor: pointer;
}

.dropbox-chooser, .dropbox-saver {
  line-height: normal !important;
  text-decoration: none !important;
  box-sizing: content-box !important;
  -webkit-box-sizing: content-box !important;
  -moz-box-sizing: content-box !important;
}



.tree {
    min-height:20px;
    padding:19px;
    margin-bottom:20px;
    background-color:#fbfbfb;
    border:1px solid #999;
    -webkit-border-radius:4px;
    -moz-border-radius:4px;
    border-radius:4px;
    -webkit-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);
    -moz-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);
    box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05)
}
.tree li {
    list-style-type:none;
    margin:0;
    padding:10px 5px 0 5px;
    position:relative
}
.tree li::before, .tree li::after {
    content:'';
    left:-20px;
    position:absolute;
    right:auto
}
.tree li::before {
    border-left:1px solid #999;
    bottom:50px;
    height:100%;
    top:0;
    width:1px
}
.tree li::after {
    border-top:1px solid #999;
    height:20px;
    top:25px;
    width:25px
}
.tree li span {
    -moz-border-radius:5px;
    -webkit-border-radius:5px;
    border:1px solid #999;
    border-radius:5px;
    display:inline-block;
    padding:3px 8px;
    text-decoration:none
}
.tree li.parent_li>span {
    cursor:pointer
}
.tree>ul>li::before, .tree>ul>li::after {
    border:0
}
.tree li:last-child::before {
    height:30px
}
.tree li.parent_li>span:hover, .tree li.parent_li>span:hover+ul li span {
    background:#eee;
    border:1px solid #94a0b4;
    color:#000
}



/* for modal */

body .modal {
  width: 100%; /* desired relative width */
  left: 1px; /* (100%-width)/2 */
  /* place center */
  margin-left:auto;
  margin-right:auto; 
}

</style>
		
		
		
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
/* 			
				$('#date_from').datepicker({
                    format: 'yyyy-mm-dd'
                }).on('changeDate', function(ev) {
					 $('#date_from')[0].focus();
					  $(this).datepicker("hide");
					});  
            			
						
				$('#date_from').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#date_from' ).datepicker('hide');
				});			
	
				$('#date_to').datepicker({
                    format: 'yyyy-mm-dd'
                }).on('changeDate', function(ev) {
					 $('#date_to')[0].focus();
					  $(this).datepicker("hide");
				});  
            					
				$('#date_to').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#date_to' ).datepicker('hide');
				});	
			
 */			$('#loading').fadeOut('slow');	
	/* var d=90;
    $("#test").css({
        transform: 'rotate(' + d + 'deg)'
    });  */
				//  $('#test').animate({ marginLeft: "70%"} , 3000);
				  $('#test').fadeOut(2000);
			});

        </script>		
		
		
		
		
	</head>


	
		<?php
		include("admin/connection.php");
		include("include/function_common.php");
		include("include/function_last.php");
		include("include/function_customer_manage.php");
		include("include/function_password.php");
		include("include/function_rpt_cust_last.php");
		include("include/function_rpt_monthwise_summary.php");
		
		include("include/function_rpt_order_summary.php");
		
		include("include/function_rpt_order_summary_fdd_wise.php");
		include("include/function_rpt_fd_date_monthwise_summary.php");
		
		include("include/function_rpt_order_change.php");

		include("include/function_im_pi_update.php");
		
		include("include/function_order_details_search.php");
		
		include("include/function_user_manage.php");
		include("include/function_order.php");
		include("include/function_im_details_search.php");
		include("include/function_im_report.php");
		
		include("include/function_om_report.php");
		include("include/function_rpt_Typewise_materials.php");
		include("include/function_OM.php");
		include("include/function_dashboard.php");
		include("include/function_om_details_search.php");
		
		include("include/function_mrp.php");
		include("include/function_mrp_status.php");
		include("include/function_mrp_details_search.php");
		
		include("include/function_export_excel.php");
		include("include/function_export_excel_mrp.php");
		
		include("include/function_sample.php");
		
		include("include/function_rpt_sample_order.php");
		
		include("include/function_sample_pd_update.php");
		
		include("include/function_sample_details_search.php");
		
		include("include/function_sample_awb_update.php");
		
		include("include/function_sample_approval_update.php");
		
		include("include/function_planned_date_update.php");
		
		include("include/fucntion_simulation_deploy.php");
		
		/***
		* Included functions___
		* 1.search_for_rd_update
		* 2.sql_search_for_rd_update
		* 3.rd_date_from_sql
		***/
		include("include/function_revised_date_update.php");
		
		/****
		PWD Update related file
		***/
		
		include("include/function_im_pwd_date_update.php");
		
		include("include/function_im_report_for_pwd_change.php");
		
		include("include/function_pwd_date_shift.php");
		
		include("include/fuction_report_with_simulation.php");

		/* 
			function pd_order_summary_with_srf
			Included function
				1.pd_order_summary_with_srf
				2.pd_order_summary_with_srf_result
		*/
		include("include/function_rpt_order_summary_with_srf.php");
		
		/* function_order_with_inv_info 
			Included Function
				1.search_inv_wise_order
				2.sql_search_inv_wise_order
		*/
		
		include("include/function_order_with_inv_info.php");
		
		
		/* file: function_order_with_production_status.php
			Included Function
				1.search_production_status_wise_order
				2.sql_production_status_wise_order
		*/
		
		include("include/function_order_with_production_status.php");
		
		
		/* File : fucntion_pd_date_update_from_simulation.php 
		 Included functions:
			1. search_for_pd_update_by_sminulation_date
			2. sql_search_for_pd_update_by_sminulation_date
			3. sumulation_pd_date_from_sql
		*/
		include("include/fucntion_pd_date_update_from_simulation.php");
		
		/* FILE : function_rpt_sample_status_on_pd_plan.php
		Included functions:
			1.rpt_sample_status_on_pd_plan
			2.sql_rpt_sample_status_on_pd_plan
		*/
		include("include/function_rpt_sample_status_on_pd_plan.php");
		
		/* 
			File:order_change_hilight.php
		Included functions:
			1. 
		*/
		include('order_change_hilight.php');

		/* 
		File:function_QC.php
		Included functions:
			1. 
		*/
		include('include/function_QC.php');
		
		
		/* 
		File :function_qc_defect_query.php
		Included functions:
			1.qc_dtls_query_form
			2.qc_dtls_query_form_result
		*/
		include('include/function_qc_defect_query.php');
		
		/* File : qc_inspections.php 
			1. qc_inspection_form
		*/
		include('include/function_instructions.php');
		
		/* File : fnc_date_diff_report.php
			1. 	date_trand

		*/
		include('include/fnc_date_diff_report.php');
		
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
		<!-- 
		<div id="test" style="color:red;">
			<h1>TEST SERVER</h1>
		</div>
		 -->
<!-- Modal -->


							<?php
							
							//qc_defect_explanation_entry_form();
							
							
							//qc_mail_generate_qc_admin('SS15-9');
					/* 	
							$req_code="'SS15-2'";
							$def_code="'A3'";
							qc_mail_generate_qc($req_code,$def_code); */
							
							
							
							$m = @$_GET["m"];	

							  switch ($m) {
								  
								  case "date_trend":
								  date_trend();
								  break;
								  
								  /* Inspection */
								  
								  CASE "qc_inspection_form":
									qc_inspection_form();
								  BREAK;
							  
									/* function_qc_defect_query.php */
									
									CASE MD5("qc_request_form_ib"):
										qc_request_form_ib();
									BREAK;
									
									CASE md5("qc_req_edit_list_for_ib"):
										qc_req_edit_list_for_ib();
									BREAK;
									
									CASE md5("qc_request_list_for_qc_admin"):
										qc_request_list_for_qc_admin();
									BREAK;
									
									CASE md5("qc_admin_edit_list"):
										qc_admin_edit_list();
									BREAK;
									
									
									CASE "qc_dtls_query_form":
										qc_dtls_query_form();
									BREAK;
									
									
									/* function_sample_pd_update.php */
									case("bulk_sample_status_update_pd"):
										bulk_sample_status_update_pd();
									break;
									
									
									/* file: function_rpt_sample_status_on_pd_plan.php */
									case ("rpt_sample_status_on_pd_plan"):
										rpt_sample_status_on_pd_plan();
									break;
									
									
									/* file: function_order_with_production_status.php */
									
									case md5("search_production_status_wise_order"):
										search_production_status_wise_order();
									break;

									/* File : fucntion_pd_date_update_from_simulation.php */
									case md5("search_for_pd_update_by_sminulation_date"):
										search_for_pd_update_by_sminulation_date();
									break;

									case "report_after_simulation_deploy":
									report_after_simulation_deploy();
									break;
									
									case md5("new_order"):
									order_form();
									break;
									
									case md5("im_release"):
									im_order_release();
									break;
									
									case md5("search_order_id_for_pi_update"):
									search_order_id_for_pi_update();
									break;
									
									case md5("change_pass"):
									change_password_form();
									break;
									
									case md5("update_order"):
									search_for_update_order();
									order_edit_list();
									break;
									
		
		
									case md5("order_change_om_table"):
									order_change_report();
									break;

									case md5("order_change_im_table"):
									order_change_report_im_area();
									break;
									
									case "order_summary":
									order_summary();
									break;
									
									case "order_summary_fdd":
									fdd_order_summary();
									break;
									
									case "test":
									//test();
									//report();
									//order_summary();
									size_summary();
									break;
									
									case "size_summary":
									size_summary();
									break;
									
									case "add_customer":
									 customer_entry_form();
									break;
									
									case md5("user_entry"):
									user_entry_form();
									break;

									case md5("user_edit"):
									user_list();
									break;
									
									case "edit_customer":
									 customer_list();
									break;
															
									case "report":
									 //report(); 
									 cust_last_summary();
									 
									break;
									
									case "add_last":
									last_from();
									break;
									
									
									case "search_last":
									last_search();
									
									break;
									
									case "edit_last":

									last_edit_form();
									last_search();
									break;
									
									
									case "edit_mrp_status":
										mrp_status_edit_form();
										mrp_status_search();
									
									break;
									
									case "order_search":
										order_details_search_form();
									break;
									
									
									case md5("customer_wise_im_report"):
									customer_wise_im_report();
									break;
									
									case "monthly_summary":
									order_Monthly_summary();
									break;
									
									case "fd_date_wise_monthly_summary":
									fd_date_wise_monthly_summary();
									break;
									
									case md5("typewise_material"):
									type_wise_material();
									break;
									
									
									case "im_search":
									//order_search_form();
									im_details_search_form();
									break;
									
									
									
									
									case "om_search":
									//om_order_search_form();
									om_details_search_form();
									break;
									
									case md5("customer_po_month"):
									
									customer_po_month();
									break;
									
									
									/*
										OM Part
									*/
									
									case md5("om_entry_form"):
									om_form();
									break;
									
									case md5("shop_order_verify"):
									om_shop_order_process();
									//om_details_search_form();
									break;
									
									case md5("om_update_list"):
									om_data_search();
									//om_details_search_form();
									break;
									
									case md5("om_export_excel"):
									om_export_excel();
									break;
									
									case "om_shop_order_process":
									om_shop_order_process();
									break;
									
									
									case "home":
									//home_s();
									dashboard();
								//	change();
									break;
									
									/* function_mrp.php */
									
									case md5("release_from_mrp"):
									om_order_release();
									break;
									
									case md5("mrp_receive_from"):
									mrp_form();
									break;
									
									case md5("mrp_update_list"):
									
									mrp_data_search();
									
									break;
									
									
									case "mrp_search":
									//om_order_search_form();
									mrp_details_search_form();
									break;
									
									
									case md5("add_mrp_status"):
									mrp_status_from();
									break;
									
									case md5("edit_mrp_status"):
									mrp_status_search();
									break;
									
									
									case md5("mrp_export_excel"):
									mrp_export_excel();
									break;
									
									
									case "abid":
									//om_details_search_form();
									//om_order_release();
									//mrp_form();
									//mrp_status_from();
									//mrp_status_search();
									mrp_data_search();
									break;
									
									
								/* sample	 */
								
										
									case md5("sample"):
									upload_excel();
									break;
									
									case md5("search_sample_order"):
									search_sample_order();
									break;
									case md5("sample_details_search_form"):
									sample_details_search_form();
									break;

									case md5("sample_eport_date_wise"):
									report_sample_order();
									break;
									
									case md5("search_sample_awb_update"):
									search_sample_awb_update();
									break;
									
									/* Approval bulk update */
									case md5("search_sample_approval_update"):
									search_sample_approval_update();
									break;
								
								
									/* 	PWD Date */	
								
									case md5("search_order_id_for_pwd_date_update"):
									search_order_id_for_pwd_date_update();
									break;
									/* 
									case md5("search_for_pwd_shift"):
									search_for_pwd_shift();
									break;
									 */
									case md5("search_for_simulation_deploy"):
									search_for_simulation_deploy();
									break;
									
								/* 	case md5("clear_pwd_temp_table"):
									//clear_pwd_temp_table();
									break;
								 */	
									
									
									case md5("customer_wise_im_report_from_temp"):
									customer_wise_im_report_from_temp();
									break;
									
									case md5("fnc_update_in_simulation"):
										fnc_update_in_simulation();
									break;
									
									case md5("clear_pwd_temp_table"):
									//clear_pwd_temp_table();
									remove_from_simulation();
									break;
									
									
								/* PWD Date End */	
								
								/* planned date update by OM Start
									FILE Name : function_planned_date_update.php
								*/
									case md5("search_for_pd_update"):
										search_for_pd_update();
									break;
									
									
								/* planned date update by OM end */
								
								/* Revised date update by OM Start */
									case md5("search_for_rd_update"):
										search_for_rd_update();
									break;
								/* Revised date update by OM end */
								
									case ("pd_order_summary_with_srf"):
									pd_order_summary_with_srf();
									break;
									
									/*File :function_order_with_inv_info */
									case md5("search_inv_wise_order"):
									search_inv_wise_order();
									break;
									
									case md5("report_after_simulation_deploy"):
									report_after_simulation_deploy();
									break;
									

									/* File: function_QC.php */
									
									
									case md5("qc_defect_group_form"):
										qc_defect_group_form();
									break;
									
									case md5("qc_component_list"):
										qc_component_list();
									break;
									
									
									case MD5("qc_operation_list"):
										qc_operation_list();
									break;
									
									
									case MD5("qc_operation_form"):
									qc_operation_form();
									break;
									
									/* QC */
									case md5("qc_request_form"):
									qc_request_form();
									break;
								
									case MD5("qc_defect_code_entry_form"):
									qc_defect_code_entry_form();
									break;
									
									case ('qc_observation_form'):
										qc_observation_form();
									break;
									
									case ('qc_observation_update_form'):
										qc_observation_update_form();
									break;
									
									case MD5("qc_defect_list"):
									qc_defect_list();
									break;
									
									case md5("qc_request_list_for_update"):
										qc_request_list_for_update();
									break;
									
									case md5("qc_request_list_for_complete"):
										qc_request_list_for_complete();
									break;
									
									CASE ("explanation"):
									qc_defect_explanation_entry_form();
									break;
								
											
									 case "qc_report_group_wise":
										qc_report_group_wise();										
									 break;
									 
									 case md5("season_wise_delivery_status"):
										season_wise_delivery_status();
									 break;
									  
									default:
								//	home();
									
									break;
									}
							?>


							
							<?php
							$sql = @$_POST["sql"];

							
							  switch ($sql) {
							  
							  /* File : fnc_date_diff_report.php */
							  
								case "date_trend_submit":
								date_trend_submit();
								break;
							  
							  
							  
								case "season_wise_delivery_status_submit":
								season_wise_delivery_status_submit();
								break;
							  
							  /* file: function_qc_defect_query */

								case "qc_request_form_ib_submit":
									qc_request_form_ib_submit();
								break;


								CASE "qc_request_edit_form_ib":
									qc_request_edit_form_ib();
								BREAK;
								
								CASE "qc_request_edit_form_ib_submit":
									qc_request_edit_form_ib_submit();
								BREAK;
								
								CASE "qc_admin_entry_form":
									qc_admin_entry_form();
								BREAK;
								
								CASE "qc_admin_entry_form_submit":
									qc_admin_entry_form_submit();
								BREAK;
								
								CASE "qc_admin_edit_form":
									qc_admin_edit_form();
								BREAK;
								
								CASE "qc_admin_edit_form_submit":
									qc_admin_edit_form_submit();
								BREAK;
								
									
							  
							  /* file: function_qc_defect_query */
							  
							  case("qc_dtls_query_form_result"):
							 
								qc_dtls_query_form_result();
							  break;
							  
							  
							  /* file: function_sample_pd_update */
							  
							  case("sample_satatus_update_excel_upload"):
								sample_satatus_update_excel_upload();
							  break;
							  
							  case("sample_satatus_update_pd_submit"):
								sample_satatus_update_pd_submit();
							  break;
							  
							  /* file: function_rpt_sample_status_on_pd_plan.php */
							  
							  case("sql_rpt_sample_status_on_pd_plan"):
								sql_rpt_sample_status_on_pd_plan();
							  break;
							  
							  
							  /* file : function_QC.php */
							  
							  CASE "qc_defect_explanation_entry_form_submit":
								qc_defect_explanation_entry_form_submit();
							  BREAK;
							  
							  
							  case "qc_observation_form_submit":
								qc_observation_form_submit();
								qc_observation_form();
							  break;
							  
							  case "qc_observation_update_form_submit":
								qc_observation_update_form_submit();
								qc_observation_update_form();
							  break;
							  
							  
							  case "qc_request_form_submit":
							//	qc_defect_list();
								qc_request_form_submit();
							  break;
							  
							  
							 case "qc_request_edit_form_submit":
								qc_request_edit_form_submit();
								
							  break;
							 
							  
							 
							   
							  case "qc_defect_code_update_form":
							//	qc_defect_list();
								qc_defect_code_update_form();
							  break;
							 
							 
							 
							 case "qc_defect_code_update_form_submit":
								qc_defect_code_update_form_submit();
								qc_defect_list();
							  break;
							 
							 case "qc_request_complete_submit":
								qc_request_complete_submit();
								qc_request_list_for_complete();
							  break;
							 
							 
							 
							 /* DEFECT GROUP */
							 
							 
							 case "qc_defect_group_form_submit":
								qc_defect_group_form_submit();
								qc_defect_group_form();
							  break;
							   
							  case "qc_defect_group_edit_form":
								qc_defect_group_edit_form();
							
							  break;
							     
							  case "qc_defect_group_edit_form_submit":
								qc_defect_group_edit_form_submit();
								qc_defect_group_form();
							  break;
							   
							   
							   
							 case "qc_defect_code_entry_form_submit":
								qc_defect_code_entry_form_submit();
								qc_defect_code_entry_form();
							  break;
							  
							  case "qc_component_form_submit":
								qc_component_form_submit();
								qc_component_list();
							  break;
							  
							  case "qc_component_edit_form":
								qc_component_edit_form();
							  break;
							  case "qc_component_edit_form_submit":
								qc_component_edit_form_submit();
								qc_component_list();
							  break;
							  
							  case "qc_operation_form_submit":
										qc_operation_form_submit();
							  break;
							  
							  case "qc_operation_edit_form":
										qc_operation_edit_form();
							  break;
									
							  case "qc_request_edit_form":
										qc_request_edit_form();
							  break;
									
							  
							  /* file: function_user_manage.php */
	
							  case("add_user_query"):
										user_save();
										user_entry_form();
									break;
								case("user_edit"):
										user_edit_form();
										user_list();
									break;	
									
									case("update_user_query"):
										user_update();
										user_list();
									break;	
									
									
									case("change_password_query"):
									change_password_query();
									change_password_form();
									break;	
									
									
									
									case ("order_submit"):
										order_form();
										order_submit();
									break;
									
									case ("serch_order"):
										order_update_form();
									break;
									
									case ("order_update"):
										order_update();
										order_search_form();
									//	search_for_update_order();
									//	order_edit_list();	
									break;
									
									
									
									
									case "order_details_search_result":
									order_details_search_form();
									order_details_search_result();
									break;	
									
									case "im_details_search_result":
									im_details_search_form();
									im_details_search_result();
									break;	
									
									
									case "im_pi_update_form_submit":
									im_pi_update_form_submit();
									search_order_id_for_pi_update();
									break;
									
									case "im_pi_update_form":
									search_order_id_for_pi_update();
									im_pi_update_form();
									break;
									
									
									case "sql_add_last":
										last_from();
										last_save();
										
									break;
												
									case("add_cust_query"):
										customer_save();
										customer_entry_form();
									break;
									
									case("cust_edit"):
											customer_list();
										customer_edit_form();
										
									break;
									
									case("cust_update"):
									customer_update();
									customer_list();
									break;
						
									
																		
									case("sql_order_change_report"):
									order_change_report();
									order_change_report_result();
									break;

									case("sql_order_change_report_im_area"):
									order_change_report_im_area();
									order_change_report_result_im_area();
									break;

									
									
									case("sql_order_summary"):
									order_summary();
									order_summary_result();
									break;
									
									case("sql_order_summary_fdd"):
									fdd_order_summary();
									fdd_order_summary_result();
									break;
									
									case("sql_customer_wise_im_report"):
									customer_wise_im_report();
									im_report_costomer_wise_po_qty();
									break;
						
									
									case("sql_size_summary"):
									size_summary();
									size_summary_result();
									break;
									
									
									case("sql_cust_last_summary"):
									cust_last_summary();
									cust_last_summary_result();
									break;
													
									case("sql_edit_last"):
									last_update_qry();
									
									break;
								
									case("sql_monthly_order_summary"):
									//order_Monthly_summary();
									order_Monthly_summary_query();
									
									break;
									
									case("sql_fd_date_wise_monthly_summary"):
										sql_fd_date_wise_monthly_summary();
									break;
									
									case("sql_typewise_material"):
									type_wise_material();
									type_wise_material_result();
									
									break;
									
									// Order Release
									
									case("im_order_release_submit"):
									im_order_release_submit();
									im_order_release();
									
									break;
									
									// om part
									
									case("om_data_submit_for_save"):
									om_data_submit_for_save();
									om_form();
									break;
									
									case("sql_om_shop_order_process_submit"):
									process_shop_order_data_save();
									
									break;
						
									case("om_data_update_form"):
									om_data_update_form();
									
									break;
									
									case("om_data_submit_for_update"):
									om_data_submit_for_update();
									om_data_search();
									break;	
									
									case("om_export_excel_result"):
									om_export_excel();
									om_export_excel_result();
									break;
									
									case("om_details_search_result"):
									om_details_search_form();
									om_details_search_result();
									break;
									
									
									case("om_order_release_submit"):
									om_order_release_submit();
									om_order_release();
									
									break;
									
									
									case("sql_customer_po_month"):
									customer_po_month();
									customer_po_month_result();
									
									break;
									
									
									// MRP
									
									case("sql_mrp_status"):									
										mrp_status_from();
										mrp_status_save();
									break;
									
									case("mrp_data_submit_for_save"):
									
									mrp_data_submit_for_save();
									
									break;
									
									case "rpm_data_update_form":
									mrp_data_update_form();
									break;
									
									case "mrp_update_form_submit":
									mrp_update_form_submit();
									mrp_data_search();
									break;
									
									case "mrp_data_submit_for_update":
									mrp_details_search_form();
									mrp_data_submit_for_update();
									
									break;
									
									
									case "mrp_details_search_result":
									mrp_details_search_form();
									mrp_details_search_result();
									break;
						
									case("mrp_export_excel_result"):
									mrp_export_excel();
									mrp_export_excel_result();
									break;
									
										case("excel_upload"):
									upload_excel_process();
									break;
									
									case("sample_order_submit"):
									sample_order_save();
									break;
									
									case("report_sample_order_result"):
									report_sample_order_result();
									break;
									
								/* 	Sample */
									
									case("sample_update"):
									if($_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_PREVELIGE"]=="IM Admin" || $_SESSION['SESS_AREA']=='IM' ){
									sample_update();
									break;
									}else if($_SESSION['SESS_AREA']=='PD' ){
									sample_update_pd();
									break;
									}
									break;
									
									case("mrp_data_search_SQL"):
									mrp_data_search_result();
									break;
									
									case("sample_order_update_submit"):
									sample_order_update_submit();
									break;
									
									case("sample_details_search_result"):
									sample_details_search_result();
									break;
									
										
									case "sample_awb_update_form_submit":
									sample_awb_update_form_submit();
									search_sample_awb_update();
									break;
									
									case "sample_awb_update_form":
									search_sample_awb_update();
									sample_awb_update_form();
									break;
									
									
									case "sample_order_update_submit_pd":
									sample_order_update_submit_pd();
									sample_awb_update_form();
									break;
									
									/* Sample Approval Status update */
									case "sample_approval_update_form":
									search_sample_approval_update();
									sample_approval_update_form(); //Search result for update
									break;
									
									/* Sample Approval update query execution */
									case "sample_approval_update_form_submit":
										sample_approval_update_form_submit();
										search_sample_approval_update();
									break;
									
									case "sql_search_for_simulation_deploy_submit":
											sql_search_for_simulation_deploy_submit();
									break;
									
									
									case "im_pwd_date_update_form":
									search_order_id_for_pwd_date_update();
									im_pwd_date_update_form();
									break;
									
									case "im_pwd_date_update_form_submit":
									search_order_id_for_pwd_date_update();
									im_pwd_date_update_form_submit();
									break;
									
									case "sql_search_for_pwd_shift":
									search_for_pwd_shift();
									sql_search_for_pwd_shift_form();
									break;
									
									case "sql_search_for_pwd_shift_form_submit":
									search_for_pwd_shift();
									sql_search_for_pwd_shift_form_submit();
									break;
									
									case "sql_customer_wise_im_report_from_temp":
									customer_wise_im_report_from_temp();
									sql_customer_wise_im_report_from_temp();
									break;
									
									case "simulation_update_sql":
									simulation_update_sql();
									fnc_update_in_simulation();
									break;
				
									case "remove_from_simulation_sql":
										remove_from_simulation_sql();
										remove_from_simulation();
									break;
									
									
									case "sql_search_for_fd_update":
									//search_for_pwd_shift();
									search_result_for_fd_update();
									break;
									
									
									
				
									case "fd_date_from_simulation_sql":
										fd_date_from_simulation_sql();
								
									break;
									
									/* Simulation */
									
									CASE "sql_search_for_simulation_deploy":
									sql_search_for_simulation_deploy();
									BREAK;
									
									
									/* Planned Date update by OM SQL Start */
									
									case "sql_search_for_pd_update":
									sql_search_for_pd_update();
									break;
									
									case "pd_date_from_sql":
									pd_date_from_sql();
									break;
									
									/* Planned Date update by OM SQL End */
									
									/* Revised Date update by OM SQL Start */
									case "sql_search_for_rd_update":
									sql_search_for_rd_update();
									break;
									
									case "rd_date_from_sql":
									rd_date_from_sql();
									break;
									
									/* Revised Date update by OM SQL End */
									
									
									case "sql_pd_order_summary_with_srf":
									pd_order_summary_with_srf();
									pd_order_summary_with_srf_result();
									break;
				
									case "sql_search_inv_wise_order":
									//	search_inv_wise_order();
										sql_search_inv_wise_order();
									break;
									
									
									/* file: report_after_simulation_deploy */
									
									case("sql_report_after_simulation_deploy"):
										sql_report_after_simulation_deploy();
									break;
									
									/* file: report_after_simulation_deploy */
									
									case("sql_search_for_pd_update_by_sminulation_date"):
										sql_search_for_pd_update_by_sminulation_date();
									break;
									
									case "sql_pd_date_update_from_simulation":
									sql_pd_date_update_from_simulation();
									break;

									/* file: function_order_with_production_status.php*/
									
									case "sql_production_status_wise_order":
									sql_production_status_wise_order();
									break;

									
									
									default:
								//	home();
									break;
									}
									
/* 	id wise sample show */
							if(isset($_GET['sample_id'])){
								$id=$_GET['sample_id'];
								rpt_sample_order($id);
							}
															
			
									
							?>
							
<!--
		</div>
		</div>end.content-->
		

<div class="modal large fade" id="email_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div id="email_modal_body">
	
	
	</div>
  
</div>
		

		
		<script defer="" src="js/devoops.js"></script>
		<script defer="" src="js/plugins.js"></script>
		<script defer="" src="js/script.js"></script>
		<script src="js/bootstrap-datepicker.js"></script>
		<script src="js/user_defined_js.js"></script>
		<!--
		<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
		-->
		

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
					
					setTimeout(notify, 1000 * 60);

				}
			});
	}
	
setTimeout(notify, 500);
	
	/* 
	function not8(){
		$.ajax({
			url:"include/fnc_notification.php",
			type:"get",
			data:{check:"abid"},
			success: function(result){
				if(x!=result ){
					
				if(x!=0){
				setTimeout(not8, 1000);
				$('#chatAudio')[0].play();	
				
					notif({
						type: "success",
						msg: result + "Test Data",
						position: "right",
						fade: true
					});
				
				}
				x=result;
					setTimeout(notify, 1000);
				}
			}
				setTimeout(not8, 1000);
	
		});
			
		} */
	
	

	$('<audio id="chatAudio"><source src="sms.wav" type="audio/wav"></audio>').appendTo('body');
	
	$('body').on('click', '.email_details', function() {
		var notify_id=$(this).attr('id');
			read_status(notify_id);
		
	});
	
	$('body').on('click', '.email_all', function() {
		var notify_id=$(this).attr('id');
		read_status(notify_id);
		
	});
	
	$('body').on('click', '.e_read', function() {
		var status_id=$(this).attr('id');
		read_status(status_id);
		
					
				//	$('#email_modal_body').slideDown('slow');
				
				
				//	$('#email_Modal').animate({scrollTop: '10'},'100000');
				//	$('#email_modal_body').hide('slow');
					
				
				 ($(this).closest("tr")).addClass("alert alert-danger");
		
		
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

	

	/* --------------------------------------------- */
	
	
	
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


var ExcelfromTable = (function () {
        var uri = 'data:application/vnd.ms-excel;base64,'
        , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
        , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
        , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
        return function (table, name, filename) {
            if (!table.nodeType) table = document.getElementById(table)
            var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

            document.getElementById("dlink").href = uri + base64(format(template, ctx));
            document.getElementById("dlink").download = filename;
            document.getElementById("dlink").click();

        }
    })()
	
</script>


		
	
</body>


</html>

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