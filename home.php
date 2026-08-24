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
				<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
		<link href="css/bootstrap.css" rel="stylesheet">	
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		
		<link href="plugins/select2/select2.css" rel="stylesheet">

		
		<link rel="stylesheet" href="css/style.css">
		
		<link rel="stylesheet" href="css/tree_style.css">


		
<link href="plugins/datatable/jquery.dataTables.min.css" rel="stylesheet">
<link href="plugins/datatable/buttons.dataTables.min.css" rel="stylesheet">

		<!-- 		<style type="text/css">
					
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
		</style> -->
		
		<link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

		
		<script type="text/javascript" src="js/jquery.js"></script>
		
		<script type="text/javascript" src="js/bootstrap-typeahead.js"></script> 
		
		<script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 
		
		<script src="js/bootstrap-datepicker.js"></script>
		
		<script type="text/javascript" src="plugins/select2/select2.min.js"></script>
		
		<script type="text/javascript" src="plugins/morris/morris.js"></script> 
		<script src="js/bootstrap.js"></script>
		



        <script type="text/javascript">
		    $(function()
            {
			  //  $('.nav-tabs').tab();
               // $('.tip').tooltip();
				//$('#tabs').tab();
				
					$( ".datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });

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
			});

        </script>		
	</head>
			
		<?php
		include("admin/connection.php");
		include("include/function_common.php");
		include("function_send_email.php");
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
		include("include/function_excel2.php");
        include("include/function_import_sole_source_upload.php");
        include("include/function_construction_category.php");
		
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
		
	include("include/function_credit_note_all_status.php"); //mojjammal
		include("include/fucntion_simulation_deploy.php");
		
		/***
		* Included functions___
		* 1.search_for_rd_update
		* 2.sql_search_for_rd_update
		* 3.rd_date_from_sql
		***/
		include("include/function_revised_date_update.php");
		include("include/function_excel_shoporder.php");
		include("include/function_changes_info.php");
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
				3.season_wise_order_summary_with_srf
				4.sql_season_wise_order_summary_with_srf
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
		
		
		/* file: function_order_with_production_status_new.php
					Included Function
						1.search_production_status_wise_order_new
						2.sql_production_status_wise_order_new
				*/
				
				include("include/function_order_with_production_status_new.php");

		/* FILE : function_rpt_sample_status_on_pd_plan.php
		Included functions:
			1.rpt_sample_status_on_pd_plan
			2.sql_rpt_sample_status_on_pd_plan
		*/
		include("include/function_rpt_sample_status_on_pd_plan.php");
		
		
		include("include/function_rpt_test_status_on_frez_plan.php"); //mojjammal
		include("include/function_rpt_cust_sample_test_status.php"); //mojjammal
		include("include/function_rpt_payment_status.php"); //mojjammal
	
		/* File : fucntion_pd_date_update_from_simulation.php 
		 Included functions:
			1. search_for_pd_update_by_sminulation_date
			2. sql_search_for_pd_update_by_sminulation_date
			3. sumulation_pd_date_from_sql
		*/
		include("include/fucntion_pd_date_update_from_simulation.php");

		/* File : function_QC.php
		Included functions:
			1. qc_defect_group_form
			2. qc_defect_group_form_submit
			3. qc_defect_group_list
			4. qc_defect_group_edit_form
			5. qc_defect_group_edit_form_submit
			6. qc_defect_code_entry_form
			7. qc_defect_code_entry_form_submit
			8. qc_defect_list
			9. qc_defect_code_update_form
			10. qc_defect_code_update_form_submit
			11. qc_defect_explanation_entry_form
			12. qc_defect_explanation_entry_form_submit
			13. qc_request_form_ib
			14. qc_request_form_ib_submit
			15. qc_req_edit_list_for_ib
			16. qc_request_edit_form_ib
			17. qc_request_edit_form_ib_submit
			18. qc_mail_generate_ib
			19. qc_mail_generate_qc_admin
			20. qc_request_list_for_qc_admin
			21. qc_admin_entry_form
			22. qc_admin_entry_form_submit
			23. qc_admin_edit_list
			24. qc_admin_edit_form
			25. qc_admin_edit_form_submit
			26. qc_observation_form
			27. qc_observation_form_submit
			28. qc_mail_generate_qc
			29. qc_observation_update_form
			30. qc_observation_update_form_submit
			31. qc_request_list_for_complete
			32. qc_request_complete_submit
			33. qc_report_group_wise
			34. qc_admin_remarks_for_review_submit
			35. qc_request_feedback_list_table

		*/
		
		include('include/function_QC.php');
		
		/* File : function_qc_defect_query.php
			included functions:
			1. QC Defect Query Form
			2. QC Defect Query Form Result
			3. Customer Problem Summary
			4. Cusstmer Problem Summary Result
			5. qc_problem_with_cn_adjust
			6. qc_problem_with_cn_adjust_result
			7. qc_leather_report
			8. qc_leather_report_result
			9. qc_defect_report
			10. qc_defect_report_result
			
		*/
		
		include('include/function_qc_defect_query.php');
		
			include("include/function_aql_report_all.php"); //mojjammal
	include("include/function_non_insp_month_wise.php"); //mojjammal
		
		
		
		/* File : fnc_date_diff_report.php
			1. 	date_trend

		*/
		include('include/fnc_date_diff_report.php');

		
		
		/* File : print_CTS.php
			1. 	CTS_search_form
			1. 	CTS_search_form_submit

		*/
		include('include/print_CTS.php');

		
		/* File: function_on_ts_status_update.php 
			
		*/
		include('include/function_om_ts_status_update.php');
		
		/* File: func_atricle_wise_order_with_pic.php 
			functions: 
				1. article_with_pic
			
		*/
		include('include/func_atricle_wise_order_with_pic.php');
		
		
		
		/* function:
			1. season_wise_order_with_fair_price
			2. season_wise_order_with_fair_price_submit

		*/
		include('include/fnc_order_with_fair_price.php');
		
		
		include('include/fnc_shop_order_leadtime_status_report.php');
		
		
		include('include/function_manu_admin.php');
		
		/** Daily Shipment Tracker **/
		include('include/order/daily_shipment_tracker.php');


				// Sample Tag Reort
		include("include/fnc_sample_tag_report.php");
        /*Techsheet Avaiability 
		author: Sajeeb Kumar Barman
		*/
		include("include/function_techsheet_availability.php");
		/*Sample Availability 
		author: Sajeeb Kumar Barman
		*/
		include("include/function_sample_availability.php");
		
		include("include/function_label_unavailability.php");
		
		include("include/function_email_info.php");
		
		 //construction_list
		include("include/function_construction_list.php");
		include("include/function_production_planning_digitalization.php");
		
		include("include/function_outsole_view.php");
		include("include/catalog_search.php");
		include("recap_search.php");
		include("include/costing_article_wise_data.php");
		include("create_pi.php");
		include("pi_search.php");
		include("techsheet/color_setup.php");
		include("techsheet/color_finishing_setup.php");
		include("function_sample_dispatch_invoice.php");

		include("function_InventOrder_Bulk_upload.php");
		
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
				//include("include/menu.php");
				include("include/menu_dynamic.php");
				?>
				
				<div id="top_menu_notification">
				</div>
				
				<ul class="nav pull-right">
				<li class="dropdown">
				
				  <a data-toggle="dropdown" class="dropdown-toggle" href="#">Hi! <?php echo $_SESSION['SESS_NAME']; ?><b class="caret"></b></a>
				  <ul class="dropdown-menu">
					
					<li><a href="admin/logout.php" >Log out</a></li>
					<li><a href="home.php?m=<?php echo md5('change_pass') ?>">Change Password</a></li>
					
				  </ul>

				</li>
				</ul>
				<ul class="nav pull-right">
					<b style="color:white;">SITE-<?php echo  strtoupper($_SESSION['SITE']) ?></b>
				</ul>
				
				</div>
			</div>
		</nav>
		<div id="abid"></div>

<!-- Modal -->
		<div id="simulation_pd_date" class="modal fade">
			<div class="modal-dialog span5">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title">Confirmation</h4>
					</div>
					<div class="modal-body">
						<p>Do you want to save changes you made to document before closing?</p>
						<p class="text-warning"><small>If you don't save, your changes will be lost.</small></p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary">Save changes</button>
					</div>
				
				</div>
				
			</div>
		</div>

							<?php
														
							$m = @$_GET["m"];

							  switch ($m) {

								case "color_list":
									color_list();
									break;

								case "sample_invoice_add":
									sample_invoice_add();
									break;

							    case "color_finishing_list":
									color_finishing_list();
									break;

							  	/** MDL Sample Info **/
							  	case "mdl_sample_info":
							  	mdl_sample_info();
							  	break;

							  	/** Product Index **/

							  	case "product_index_search":
							  	product_index_search();
							  	break;

							  	case "product_index_edit":
							  	product_index_edit();
							  	break;



							  	/*customer Manual update
							  	file:function_customer_manage*/
							  	case "customer_manual_upload_form":
							  	customer_manual_upload_form();
							  	break;

							  	case "customer_list_with_profile":
							  	customer_list_with_profile();
							  	break;

							  	// sample tag report
							  	case "search_for_sample_tag_report":
							  	search_for_sample_tag_report();
							  	break;

							  	//file:daily_shipment_tracker
							  	case "shipment_tracker_report_search":
							  	shipment_tracker_report_search();
							  	break;

							  	
							  	case "shipment_tracker_upload_form":
							  	shipment_tracker_upload_form();
							  	break;

							  	case "tracker_XF_Month_update":
									tracker_XF_Month_update();
								break;

								  


								  //So Code Print
							  	case "so_code_print":
							  	so_code_print();
							  	break;

							  	case "socodeprint":
									socodeprint($_GET["shop_order_no"]);
							  	break;


							  	case "bulk_CTS_print":
							  	bulk_CTS_print();
							  	break;

								  
								  
								  
								  case "menu_create"://mj
									menu_create_form();
									menu_edit_list();
									break;
									
								   case "menu_edit_list"://mj
									menu_edit_list();
									break; 
								   case "menu_delete_list"://mj
									menu_delete_list();
									break;
								  
								  case "order_status_details":
									order_status_details();
									break;
								     
								  /**
								  *File : fnc_shop_order_leadtime_status_report.php
								  */
														   
									case "shop_order_status_report":
										shop_order_status_report();
										break;
									case "upload_shop_order_receive_date_gds":
										upload_shop_order_receive_date_gds();
										break;
										
									   case "sample_order_status_report":
										sample_order_status_report();
										break;
									
									  
									case "last_wise_order_status_report":
										last_wise_order_status_report();
										break;
            
									
									case "credit_note_all_status": //mojjammal
										credit_note_all_status();
										break;
														  
									case "ins_aql_report_all"://mojjammal
									
										search_ins_aql_all_wise();
										break;
										
								   case "ins_non_cust_all_bymonth": //mojjammal
										ins_non_cust_all_bymonth();
										break;		  
								  /* File: function_on_ts_status_update.php 
			
									*/
									case "article_with_pic":
									  article_with_pic();
									break;
								  
								  
								  /* File: function_on_ts_status_update.php 
			
									*/
									case "upload_for_om_ts_status":
									  upload_for_om_ts_status();
									break;
								  
								 
								/* File : print_CTS.php	
								    case "message":
									  include('page_messages.html');
									break;
								/* File : print_CTS.php	*/ 
								    case "CTS_search_form":
									  CTS_search_form();
									break;
								 
								/* File : fnc_date_diff_report.php	*/ 
								    case MD5("date_trend"):
									  date_trend();
									break;
									  
								  
							  /* file : function_QC.php */
								  case md5("qc_observation_review_list"):
									qc_observation_review_list();
							  break;	
							  
							  /* QC basic Setup  */
									
									case md5("qc_defect_group_form"):
										qc_defect_group_form();
									break;
									
							  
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
									
									
									case md5("qc_request_form"):
										qc_request_form();
									break;
								
									case MD5("qc_defect_code_entry_form"):
										qc_defect_code_entry_form();
									break;
									
									case MD5('qc_observation_form'):
										qc_observation_form($_GET['qc_req_code']); // get qc request code form url
										
									break;
									
									CASE ('qc_observation_update_list'):
										qc_observation_update_list();
									break;
									
									CASE md5('qc_observation_update_form'):
										qc_observation_update_form($_GET['qc_req_code'],$_GET['defect_code']);
									break;
									
									CASE MD5("qc_defect_list"):
										qc_defect_list();
									break;

									CASE md5("qc_request_list_for_update"):
										qc_request_list_for_update();
									break;
									
									CASE md5("qc_request_list_for_complete"):
										qc_request_list_for_complete();
									break;

									CASE ("explanation"):
										qc_defect_explanation_entry_form();
									break;

									case "qc_report_group_wise":
										qc_report_group_wise();										
									break;
									
									
									
									case md5("qc_defect_group_form"):
										qc_defect_group_form();
									break;
									
									
									
									case "qc_observation_list":
										qc_observation_list();
									break;
									
									case md5("qc_request_feedback_list"):
										qc_request_feedback_list();
									break;
									
									case "qc_request_complete_list":
									qc_request_complete_list();
									break;
								/*
									Source: function_qc_defect_query.php
								*/
								
									case "customer_problem_summary":
									  	customer_problem_summary();
									  break;
									 
									 case "qc_problem_with_cn_adjust":
									  	qc_problem_with_cn_adjust();
									 break;
									 
									 case "qc_leather_report":
									  	qc_leather_report();
									 break;
									 

									 case "qc_defect_report":
									  	qc_defect_report();
									 break;
									 
								
								/* file: function_sample_pd_update.php */
									case md5("bulk_sample_status_update_pd"):
										bulk_sample_status_update_pd();
									break;
									
									
								
									/* file: function_rpt_sample_status_on_pd_plan.php */
									case ("rpt_sample_status_on_pd_plan"):
										rpt_sample_status_on_pd_plan();
									break;
									
									/* file: function_rpt_test_status_on_frez_plan.php */
									case ("rpt_test_status_on_frez_plan"): //mojjammal
										rpt_test_status_on_frez_plan();
										break;

									/* file: function_rpt_cust_sample_test_status.php */
									case ("rpt_cust_sample_test_status"): //mojjammal
										rpt_cust_sample_test_status();
										break;
										
									/* file: function_rpt_payment_status.php */
									case ("rpt_payment_status"): //mojjammal
										rpt_payment_status();
										break;
													  
									/* File : fucntion_pd_date_update_from_simulation.php */
									case md5("search_for_pd_update_by_sminulation_date"):
										search_for_pd_update_by_sminulation_date();
									break;
									
								
									/* File : fucntion_pd_date_update_from_simulation.php */
									
									case "upload_excel_for_simulation":
										upload_excel_for_simulation();
									break;
									
									
									
									/* file: function_order_with_production_status.php */
									
									case md5("search_production_status_wise_order"):
										//search_production_status_wise_order();
										search_production_status_wise_order_new();
									break;
									
									
									
									/* file: function_order_with_production_status_new.php */
									
									case "search_production_status_wise_order_new":
										search_production_status_wise_order_new();
									break;
									
									
									
									/* Function_rpt_order_summary_with_srf.php */
									case "season_wise_order_summary_with_srf":
										season_wise_order_summary_with_srf();
									break;

									case "season_wise_invent_order_report":
										season_wise_invent_order_report();
									break;
									

									case "season_wise_order_summary_with_srf_pp":
										season_wise_order_summary_with_srf_pp();
									break;
									
									
							  		case "season_wise_order_book":
							  			season_wise_order_book();
							  		break;
									
									case "order_status_details":
									  order_status_details();
									  break;

									
									
								case "entry_date_wise_order_with_srf":
									entry_date_wise_order_with_srf();
									break;
									
									
									
									 case md5("ex_factory_date_wise"):
										ex_factory_date_wise();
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
									
									//file: function_rpt_order_summary_fdd_wise
									case "ib_planning_recommendation":
									ib_planning_recommendation();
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
									
									case "customer_ins_test_list":
									 customer_list_for_ti();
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
									/* Src file: function_rpt_cust_last.php */						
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

									case "get_article_image":
										article_image_pull_from_idl();
									break;
									
									case "edit_last":

									last_edit_form();
									//last_search();
									break;

									case "artcle_search_for_edit":
									artcle_search_for_edit();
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
									case md5("om_export_excel2"):
										om_export_excel2();
										break;
										case md5("import_sole_source_upload"):
										import_sole_source_upload();	
										break;
										case md5("construction_category_upload"):
										construction_category_upload();	
										break;
																			
									  case md5("email_info_in_excel"):
									  email_info_in_excel();
									  break;
									  
									  case md5("om_shoporder_excel"):
									  om_shoporder_excel();
									  break;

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
									
									/* tech sheet & sample availability */
									   case md5("om_ts_availability"):
			                         om_ts_availability();	
			                         break;
									 
									 case "om_sample_availability":
										om_sample_availability();
										break;
									
									case "om_label_unavailability":
										om_label_unavailability();
										break;
									
                                    case "change_management":
										change_management();
										break;	
										
										
									case "outsole_integration_report":
										outsole_integration_report();
										break;
									
                                    
                                    /*include/function_construction_list.php*/ 

									case"construction_list":
										construction_list();
									break;
                                    case"construction_edit_form":
										construction_edit_form();
									break;	

                                    /*
									file : recap_search.php 
									*/
									case "recap_search":
										recap_search();
									//	recap_list();
									break;									
										
									
									case "home":
									//home_s();
									dashboard();
									break;
									
									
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


									case "rpt_order_with_image":
									rpt_order_with_image();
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
									//upload_excel();
									
									upload_excel_process();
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
									
									  case ("pd_order_with_smaple"):
										pd_order_with_smaple();
									break;

									
									/*File :function_order_with_inv_info */
									case md5("search_inv_wise_order"):
									search_inv_wise_order();
									break;
									
									case "search_inv_wise_order_with_shipment_mode":
									search_inv_wise_order_with_shipment_mode();
									break;
									
									
									 case md5("season_wise_delivery_status"):
										season_wise_delivery_status();
									 break;
									
									 case md5("season_wise_pendding_shipment_summery"):
										season_wise_pendding_shipment_summary();
									 break;
									
									
									case md5("report_after_simulation_deploy"):
									report_after_simulation_deploy();
									break;
									
									
																		
									case md5("sample_approval_remarks_info"):
									sample_approval_remarks_info();
									break;
									
									case "production_planning_digitalization":
									production_planning_digitalization();
									break;
									
									/*
										File Name: fnc_order_with_fair_price.php
									*/
									case "season_wise_order_with_fair_price":
										season_wise_order_with_fair_price();
									break;
									
									case "price_catalog":
									     price_catalog();
										 break;
									/*
										Added 12-03-2024
										By: Sajeeb
									*/	 
								    case "recap_report_search":
									     recap_report_search();
										 break;
									
                                    case "search_sales_part_wise_data":
									     search_sales_part_wise_data();
										 break;	
                                    case "create_pi":
									     create_pi();
										 break;	
                                    case "pi_search":
									     pi_search();
										 break;
										 

									default:
								//	home();
									
									break;
									}
							?>


							
							<?php
							$sql = @$_POST["sql"];

							  switch ($sql) {

								/** MDL Sample Info **/
							  	case "mdl_sample_info_submit":
							  	mdl_sample_info_submit();
							  	break;
							  		/** Product Index **/

							  	case "product_index_search_submit":
							  	product_index_search_submit();
							  	break;

							  	case "product_index_edit_submit":
							  	product_index_edit_submit();
							  	product_index_search();
							  	break;

							  	/*function_customer_manage*/
							  	case "add_cust_profile":
							  	add_cust_profile();
							  	customer_manual_upload_form();
							  	break;


							  	case "submit_search_for_sample_tag_report":
							  	search_for_sample_tag_report();
							  	submit_search_for_sample_tag_report();
							  	break;

							  	case "tag_report_generate":
							  	search_for_sample_tag_report();
							  	tag_report_generate();
							  	break;

							  	//file:daily_shipment_tracker
							  	case "shipment_tracker_report_search_submit":
							  	shipment_tracker_report_search_submit();
							  	break;

							  	case "shipment_tracker_upload_form_submit":
							  	shipment_tracker_upload_form_submit();
							  	break;



									 case "tracker_XF_Month_update_submit":
								  	tracker_XF_Month_update_submit();
								  	tracker_XF_Month_update();
								  	break;
									

							  	 	//SO Code Print

							  	case "so_code_print_submit":
							  	so_code_print();
							  	so_code_print_submit();
							  	break;


								  
								case("new_menu_entry")://mj
										menu_create_form_submit();
										menu_create_form();
										break;
						   case("menu_edit_entry")://mj
										menu_edit_form_submit();
										break;
						   case("menu_edit_entry_update")://mj
										menu_edit_entry_update();
										menu_edit_list();
										break;
						   case("menu_delete_from_list")://mj
										menu_delete_from_list();
										menu_delete_list();
										break;
							case("cust_insp_test_requ")://mj
										cust_insp_test_requ_save();
										//customer_list_for_ti();
										break;
								  
								   /**
								  *File : fnc_shop_order_leadtime_status_report.php
								  */
								  case "shop_order_status_report_submit":
									shop_order_status_report();
									shop_order_status_report_submit();
								 break;
								case "shop_order_date_gds_upload":
									shop_order_date_gds_upload();
									break;
								
								case "shop_order_date_gds_upload_submit":
									shop_order_date_gds_upload_submit();
									break;
									
									
									
								  case "sample_order_status_report_submit":
									sample_order_status_report();
									sample_order_status_report_submit();
									
									break;
							  
								case "last_wise_order_status_report_submit":
									last_wise_order_status_report();
									last_wise_order_status_report_submit();
									break;
         

							 
								case "sql_search_ins_aql_all_status":
									sql_search_ins_aql_all_status();//mojjammal
									break;
										
								case "sql_non_ins_cust_month_status":
									sql_non_ins_cust_month_status();//mojjammal
									break;
								
								case "sql_credit_note_all_status":
									sql_credit_note_all_status();//mojjammal
									break;
								  
								
								case "article_with_pic_submit":
									article_with_pic_submit();
									//article_with_pic_submit_dtls();
								break;
								
							  /* File: function_on_ts_status_update.php */
							  
								    case "ts_satatus_update_excel_upload":
									  ts_satatus_update_excel_upload();
									break;
								 
									case "ts_satatus_update_submit":
									  ts_satatus_update_submit();
									break;
								 
							  
							  
							  /* File : print_CTS.php	*/ 
								    case "CTS_search_form_submit":
									  CTS_search_form_submit();
									break;

							  /* QC Basic Setup */
							  
							 
							  
							   case "qc_admin_direct_comment_submit": // by admin
							  qc_admin_direct_comment_submit();
							  qc_request_list_for_qc_admin();
							  break;
							  
							  
							   case "qc_request_proceed_submit": // by admin
							  qc_request_proceed_submit();
							  qc_request_feedback_list();
							  break;
							  //Add 17 9 17
							  case "qc_request_procced_at_a_time_submit":
							  qc_request_procced_at_a_time_submit();
							  qc_observation_update_list();
							  break;
							  
							  
							  case "qc_admin_remarks_for_review_submit":
							  qc_admin_remarks_for_review_submit();
							  break;
							 
							   case "qc_defect_group_form_submit":
							  qc_defect_group_form_submit();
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
							  
							   case "qc_defect_code_update_form":
							  qc_defect_code_update_form();
							 
							  break;
							  
							 case "qc_defect_code_update_form_submit":
							  qc_defect_code_update_form_submit();
							 qc_defect_code_entry_form();
							  break;
							  
							  case "qc_defect_explanation_entry_form_submit":
							  qc_defect_explanation_entry_form_submit();
							  qc_defect_explanation_entry_form();
							  break;
							  
							  case "qc_observation_update_form_submit":
							  qc_observation_update_form_submit();
							  qc_observation_update_list();
							  
							  break;
							  /*source: function_qc_defect_query.php*/
							  
							   case "qc_dtls_query_form_result":
							  qc_dtls_query_form_result();
													  
							  break;
							  
							   
							 case "customer_problem_summary_result":
							  customer_problem_summary_result();													  
							  break;
							  
							 case "qc_problem_with_cn_adjust_result":
							  	qc_problem_with_cn_adjust_result();
							 break;
									  
							
							  case "qc_leather_report_result":
							  	qc_leather_report_result();
							  break;
							  
							  case "qc_defect_report_result":
							  	qc_defect_report_result();
							  break;
							  
							    
							  /* File : fnc_date_diff_report.php */
							  
								case "date_trend_submit":
								date_trend_submit();
								break;
							  
							  
							  
							  
							  	
								case "ex_factory_date_wise_submit":
								  ex_factory_date_wise_submit();
								
									break;
									
							  
							  case "season_wise_delivery_status_submit":
								season_wise_delivery_status_submit();
								break;
									
							  
							  case "season_wise_pendding_shipment_summary_submit"://mojjammal
								season_wise_pendding_shipment_summary_submit();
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
									qc_request_list_for_qc_admin();
								BREAK;
								
								CASE "qc_admin_edit_form":
									qc_admin_edit_form();
								BREAK;
								
								CASE "qc_admin_edit_form_submit":
									qc_admin_edit_form_submit();
									qc_request_list_for_qc_admin();
								BREAK;
								
								
							  CASE "qc_observation_form_submit":
									qc_observation_form_submit();
									qc_observation_list();
								BREAK;
								
								
								case "qc_request_complete_submit":
										qc_request_complete_submit();
										qc_request_list_for_complete();
									break;
									
							  
							  
							  
							  /* file: function_sample_pd_update */
							  
							  case("sample_satatus_update_excel_upload"):
								sample_satatus_update_excel_upload();
							  break;
							  
							  case("sample_satatus_update_pd_submit"):
								sample_satatus_update_pd_submit();
							  break;
							  
							  
							  
									case "sample_approval_remarks_info_submit":
									sample_approval_remarks_info_submit();
									break;
									
									
							  
							  
							   /* file: function_rpt_sample_status_on_pd_plan.php */
							  
							  case("sql_rpt_sample_status_on_pd_plan"):
								sql_rpt_sample_status_on_pd_plan();
							  break;
							  
								/* file: function_rpt_test_status_on_frez_plan.php */
								case("sql_rpt_test_status_on_frez_plan"): //mojjammal
									sql_rpt_test_status_on_frez_plan();
								break;

								/* file: function_rpt_cust_sample_test_status.php */
								case("sql_rpt_cust_sample_test_status"): //mojjammal
									sql_rpt_cust_sample_test_status();
								break;
								
								/* file: function_rpt_payment_status.php */
								case("sql_rpt_payment_status"): //mojjammal
									sql_rpt_payment_status();
								break;
	
							  case("add_user_query"):
										user_save();
										user_entry_form();
									break;
								case("user_edit"):
										user_edit_form();
									//	user_list();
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
									//	order_update();
									//	order_search_form();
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


									case "sql_article_list":
									sql_article_list();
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
									
									//file: function_rpt_order_summary_fdd_wise
									case "ib_planning_recommendation_result":
									
									ib_planning_recommendation_result();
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
									 
									case("om_shoporder_excel_result"):
									om_shoporder_excel();
									break;
									case("om_export_excel_result2"):
									/* include/function_excel2.php   */
									om_export_excel2();								
									break;
                                     /* include/function_import_sole_source_upload.php */ 
									case "import_sole_source_upload_submit":
									import_sole_source_upload_submit();
									break;
                                    /* include/function_construction_category.php */
									case "construction_category_upload_submit":
									construction_category_upload_submit();
									break;
																		
									case("om_details_search_result"):
									om_details_search_form();
									om_details_search_result();
									break;
									
									
									case("om_order_release_submit"):
									om_order_release_submit();
									om_order_release();
									
									break;
									 case("construction_edit_form_submit"):
								    	construction_edit_form();
									//construction_edit_form_submit();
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
									
									case "mrp_data_submit_for_update":
									mrp_details_search_form();
									mrp_data_submit_for_update();
									
									break;
									
									case "mrp_update_form_submit":
									mrp_update_form_submit();
									mrp_data_search();
									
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

									/*Add by abid; date:19072018;*/
									case "sample_awb_update_excel_upload":
										sample_awb_update_excel_upload();
									break;

									case "sample_awb_update_from_excel_submit":
									sample_awb_update_from_excel_submit();
									search_sample_awb_update();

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


									  case "sample_satatus_single_update":
									  sample_satatus_single_update();
									  bulk_sample_status_update_pd();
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
									
									/* Excel upload for simulation */
									case "uploaded_excel_daata_for_simulation":
									search_order_id_for_pwd_date_update();
									uploaded_excel_daata_for_simulation();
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
									
									
									
									case "entry_date_wise_order_with_srf_submit":
										entry_date_wise_order_with_srf();
										entry_date_wise_order_with_srf_submit();
										break;

				
									case "sql_search_inv_wise_order":
									//	search_inv_wise_order();
										sql_search_inv_wise_order();
									break;
									
									case "search_inv_wise_order_with_shipment_mode_sql":
									search_inv_wise_order_with_shipment_mode_sql();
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
									
									
									case "sql_production_status_wise_order_new":
									sql_production_status_wise_order_new();
									search_production_status_wise_order_new();
									break;
									
									
									/* Src file: function_rpt_cust_last.php */
									case "last_month_summary_submit":
									
									last_month_summary_submit();
									break;
									
									
									case "sql_season_wise_order_summary_with_srf":
									
										season_wise_order_summary_with_srf();
									
										sql_season_wise_order_summary_with_srf();
									break;

									case "sql_season_wise_invent_order_submit":
										sql_season_wise_invent_order_submit();
										season_wise_invent_order_report();
										break;

									case "sql_season_wise_order_summary_with_srf_pp":
										season_wise_order_summary_with_srf_pp();
										sql_season_wise_order_summary_with_srf_pp();
									break;
									
									
							  		case "season_wise_order_book_report":
							  			season_wise_order_book_report();
							  		break;
									
									
									/*
										File Name: fnc_order_with_fair_price.php
									*/
									case "season_wise_order_with_fair_price_submit":
										season_wise_order_with_fair_price();
										season_wise_order_with_fair_price_submit();
									break;
									
									  /*
								 * source file : function_rpt_order_summary_with_srf
								 * 
								 */
								case ("pd_order_with_smaple_submit"):
									pd_order_with_smaple_submit();
									break;

								case ("pd_hide_order_with_sample"):
									pd_hide_order_with_sample();
									break;

                                 case ("recap_list"):
										recap_list();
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
		
		<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
		
		<script src="plugins/datatable/jquery.dataTables.min.js"></script>
		<script src="plugins/datatable/dataTables.buttons.min.js"></script>
		<script src="plugins/datatable/vfs_fonts.js"></script>
		<script src="plugins/datatable/pdfmake.min.js"></script>
		<script src="plugins/datatable/jszip.min.js"></script>
		<script src="plugins/datatable/buttons.html5.min.js"></script>
		<script src="plugins/datatable/buttons.print.min.js"></script>


		
		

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
	
/* stop by abid 27 03 2019 */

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




$(document).ready(function() {
    $('#datatable-3').DataTable( {
        dom: 'Bfrtip',
		
        buttons: [
            'excel'	
        ],
		"paging":   false,
    } );
} );

$(document).ready(function() {
    $('#datatable-4').DataTable(  {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
        
        
    } );
} );
$(document).ready(function() {
    $('#datatable-5').DataTable(  {
       "paging":   false, 
        
        
        
    } );
} );


$(document).ready(function() {
    $('#recap_datatable').DataTable( {
        dom: 'Bfrtip',
		
        buttons: [
            'excel'	
        ],
		"paging":   false,
    } );
} );


$(document).ready(function() {
    $('#datatable_PI').DataTable(  {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "paging":   false,
        
    } );
} );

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

