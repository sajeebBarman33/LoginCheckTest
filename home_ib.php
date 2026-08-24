<?php
	require_once('admin/auth.php');
	include("classes/class.upload.php");
?>

<!DOCTYPE html>
<script>	
	var start = new Date();
</script>
<html class=" js flexbox canvas canvastext webgl no-touch geolocation postmessage websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers applicationcache svg inlinesvg smil svgclippaths" lang="en"><!--<![endif]--><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

		<meta charset="utf-8">

		<!-- Use the .htaccess and remove these lines to avoid edge case issues -->
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

		    <title>Apex Footwear Limited </title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width,initial-scale=1">
				<link href="plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet">
		
		<link href="css/bootstrap.css" rel="stylesheet">	
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		
		<link href="plugins/select2/select2.css" rel="stylesheet">
		
		<link rel="stylesheet" href="css/style.css">
		<link rel="stylesheet" href="css/notifIt.css">
		
		<link rel="stylesheet" href="css/tree_style.css">

			<!-- 	<style type="text/css">
					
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
		
		<!-- <link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">-->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


		<link href="plugins/datatable/jquery.dataTables.min.css" rel="stylesheet">
<link href="plugins/datatable/buttons.dataTables.min.css" rel="stylesheet">

		
		<script type="text/javascript" src="js/jquery.js"></script>
		
		<script type="text/javascript" src="js/bootstrap-typeahead.js"></script> 
		
		<script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 
		
				
		<script type="text/javascript" src="plugins/select2/select2.min.js"></script>
		
		<script src="js/bootstrap.js"></script>

        <script type="text/javascript">
				
            $(function()
            {
			    $('.nav-tabs').tab();
                $('.tip').tooltip();
				$('#tabs').tab();
				$('#loading').fadeOut('slow');	

				$( ".datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });				
			});

        </script>		
	</head>
			
		<?php
		include("admin/connection.php");
		include("include/function_common.php");
		include("function_send_email.php");
		include("include/function_im_pi_update.php");
		include("include/function_order_details_search.php");
		include("include/order/basic_setup_shoe_box.php");
		
		include("include/order/basic_setup_socks_label.php");
		include("include/order/basic_setup_hang_tag.php");
		include("include/order/function_order.php");
		include("include/order/function_im_details_search.php");
		include("include/function_dashboard.php");
		 include("include/print_CTS.php");
		
		include("include/order/basic_setup_margin_report.php"); 
		  /**
     * Functions
     * 1.
     * 2.ib_spec_status_submit
     */
    include("include/function_spec_status_update.php");
	
	
	 /**
     * Include Date: 8 March, 2017
     * by : Abid Hasan
     * file: label_integration.php
     * source: include folder
     */
    
    include 'include/label_integration.php';
    $label= new label_integration();
	
	/*
		 * Include DAte: 23 July, 2017
		 * File: function_order_update_bulk.php
		 */
		
		include 'include/order/function_order_update_bulk.php';
		$order_bulk= new order_bulk();
		
	/**
		 * Inlude data: 08-08-2017
		 * file: fnc_ib_planning_monthly_delivery_plan.php
		 */
		include 'include/fnc_ib_planning_and_monthly_delivery_plan.php';
		$ib_plan= new recomendation_delivery_plan();


		/**
		 inclde date: 29052018
		 Desc: MDL order search receive and modification change will show here
		 **/

		 include 'include/order/mdl_order_process.php';


		 /**
		  Comission Setup
		  DATE: 4 17 2018
		  **/

		  include("include/order/commission_setup.php");

		  include("include/order/minimum_price_update.php");



		  include "include/order/shop_order_po_inclusion.php";
		  include "include/order/shop_order_po_inclusion_pp.php";
		  
		  include "include/function_pd_date_changes_report.php";

		  include("function_invoice_create.php");
		  include("function_sample_dispatch_invoice.php");
		  include("include/function_mdl_code_for_PI.php");
		  include("shoporder_bulk_upload.php");
		  include("jatarea_Dashboard.php");
		  include("function_deliveryPlan_upload.php");
    
    
		?>
	
	
	<body height=100%>
		<nav class="navbar navbar-inverse">
			<div class="navbar-inner">
				<div class="container">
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
				
				</div>
			</div>
		</nav>
	
							<?php
							
							if(isset($_GET['CTS_print']) and $_GET['CTS_print']='print' and isset($_GET['order'])){
								CTS_print($_GET['order']);
							}
							
							if(isset($_GET['test_CTS_print']) and $_GET['test_CTS_print']='t_CTS_print' and isset($_GET['order'])){
								test_CTS_print($_GET['order']);
							}

							if(isset($_GET['Test_TS_print']) and $_GET['Test_TS_print']='Test_TS_print' and isset($_GET['sample_req_code'])){
								Testing_TS_print($_GET['sample_req_code']);
							}

							if(isset($_GET['Sample_invoice']) and $_GET['Sample_invoice']='print' and isset($_GET['invoice_no'])){
								Sample_invoice($_GET['invoice_no']);
							}
				 
							$m = @$_GET["m"];

							  switch ($m) {

								case "invoice_create":
									sample_invoice_create();
							   break;
							   
							   case "jatarea_Dashboard":
									jatarea_Dashboard();
								break;

								case "deliveryPlan_upload":
									deliveryPlan_upload();
								break;

								case "modelDetails_upload":
									modelDetails_upload();
								break;

								case "bomDetailsReport":
									bomDetailsReport();
								break;

							  	case "margin_setup_edit":
							  	margin_setup_edit();
							  	break;

							  	case "margin_setup_entry_form":
							  	margin_setup_entry_form();
							  	break;

							  	case "month_wise_co_vs_ps_qty":
							  	month_wise_co_vs_ps_qty();
							  	break;

							  	//shop order po inclusion report
							  	 case "co_vs_ps_qty":
							  	 	co_vs_ps_qty();
							  	 break;


							  	//shop order po inclusion report
							  	 case "allocated_po_so_qty":
							  	 	allocated_po_so_qty();
							  	 break;

							  	 case "po_without_co":
							  	 po_without_co();
							  	 break;


							  	 case "co_vs_rm_qty_dtls":
							  	 	co_vs_rm_qty_dtls();
							  	 break;


							  	 case "PO_vs_CO_Summary_for_In_Transit":
							  	 PO_vs_CO_Summary_for_In_Transit();
							  	 break;

							  	 case "PO_vs_CO_Summary_for_Balance_Qty":
							  	 PO_vs_CO_Summary_for_Balance_Qty();
							  	 break;

							  	//[End] shop order po inclution report


							  	//Shop order PO Inclusion

							  	case "so_po_bulk_excel_upload":
							  	so_po_bulk_excel_upload();
							  	break;


							  	case "po_search":
							  		po_search();
							  	break;
							  	
							  	case "po_search_pp":
							  		po_search_pp();
							  	break;

							  	case "shop_order_po_visibility_report":
									shop_order_po_visibility();
								break;

								case "shop_order_major_material_po":
							  	shop_order_major_material_po();
							  	break;

		
							  	 


							  	/**
							  	Minimum price
							  	**/
							  	case "search_for_minimum_price_update":
							  	search_for_minimum_price_update();
							  	break;
							  	//New 18-08-2019
							  	case "minimum_price_download_for_update":
							  	minimum_price_download_for_update();
							  	break;

							  	case "minimum_price_upload_form":
							  	minimum_price_upload_form();
							  	break;


							  	/**
							  	Commission Setup
							  	**/

							  	case "commission_setup":
							  	commission_setup();
							  	break;

							  	case "cust_ncd_comm_list":
								cust_ncd_comm_list();
								commission_setup();
								break;

								// mdl order satatus

							  	case "mdl_sample_approval_search":
							  	mdl_sample_approval_search();
							  	break;

							  	case "mdl_order_receive_status_search":
							  	mdl_order_receive_status_search();
							  	break;


							  	/**
							  	MDL order Process
							  	**/
							  	case "new_MDL_customer_order_search":
							  	new_MDL_customer_order_search();
							  	break;

							  	case "changed_order_list_from_mdl":
							  	changed_order_list_from_mdl();
							  	break;

							  	case "mdl_order_change_request":
							  	mdl_order_change_request();
							  	break;

							  	case "mdl_order_change_request_status_change":
							  	mdl_order_change_request_status_change();
							  	mdl_order_change_request();
							  	break;

							  	case "mdl_order_change_request_edit_form":
							  	mdl_order_change_request_edit_form();

							  	break;

							  		/**
							  	** Commission
							  	**/
							  	case "cust_commission_setup":
							  	cust_commission_setup();
							  	break;

							  	case "cust_comission_head_setup":
							  	cust_comission_head_setup();
							  	break;
							  	case "cust_ncd_comission_head_edit":
							  	cust_comission_head_setup_update_form($_GET["sl"],$_GET["ncd_comm_desc"]);

							  	break;

							  	case "season_wise_cust_comm":
							  	season_wise_cust_comm();
							  	break;


								case "cust_ncd_comm_list":
								cust_ncd_comm_list();
								commission_setup();
								break;


								  
								/**
								 * $ib_plan
								 */
								case "recomendation_upload_form":
									$ib_plan->recomendation_upload_form();
									break;
								
								case "search_status_update_delivery_plan":
									$ib_plan->search_status_update_delivery_plan();
									break;
									
								case "order_delivery_planning_report":
									$ib_plan->order_delivery_planning_report();
								break;

									/**
							  	** RDA Date
							  	**/

							  	case "search_for_rda_data_update":
							  	search_for_rda_data_update();
							  	break;

								  	
								/*
								 * Order Bulk
								 */
								case "search_for_bulk_update":
									$order_bulk->search_for_bulk_update();
								break;
								
								case "order_search_bulk_get_material":
									$order_bulk->order_search_bulk_get_material();
								break;
								
								  
								  	/**
							  	 * Label_integration
							  	 */
							  	
							  	case "customer_wise_label_info_setup":
							  		$label->customer_wise_label_info_setup();
							  	break;
							  	
							  	case "shop_order_search_for_label":
							  		$label->search_shop_order_for_label();
							  	break;
							  	
								
							  	case "label_summary_report":
							  		$label->label_summary_report();
							  	break;

							  	// Label Details

							  	case "label_detail_report":
							  	$label->label_detail_report();
							  	break;
								
								case "label_emtry_date_wise_shop_order_search":
								$label->label_emtry_date_wise_shop_order_search();
								break;
							  	
							  	
															  /**
								 * include/function_spec_status_update.php
								 */
								case "complete_sample_order_list":
									complete_sample_order_list();
									break;
								case "om_spec_verify_pending_list":
									om_spec_verify_pending_list();
									break;
									
									 case "open_edit_list":
										open_edit_list();
										break;
										
																		
									case "open_edit_list_for_pd":
										open_edit_list_for_pd();
										break;

									
									case "OM_order_open_for_edit":
										OM_order_open_for_edit();
										break;

									case "socks_label_entry":
									socks_label_entry();
									break;
									
									case "cust_socks_label_edit":
									cust_socks_label_edit($_GET['id']);
									break;
									
									case "shoe_box_entry":
									shoe_box_entry();
									break;
									
									case "cust_shoe_box_edit":
									cust_shoe_box_edit($_GET['id']);
									break;
									
									
									case "hang_tag_entry":
									hang_tag_entry();
									break;
									
									case "cust_hang_tag_edit":
									cust_hang_tag_edit($_GET['id']);
									break;
									
									  case "shoe_box_size_update":
										shoe_box_size_update();
										break;

									
									
									/* file: function_rpt_sample_status_on_pd_plan.php */
									case ("rpt_sample_status_on_pd_plan"):
										rpt_sample_status_on_pd_plan();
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
									
									case md5("update_order"):
									search_for_update_order();
									order_edit_list();
									break;
									
									case "im_search":
									im_details_search_form();
									break;
									

									case "shop_order_bulk_upload":
										shop_order_bulk_upload();
										break;
									case "home":
									dashboard();
									break;
									
									 /* Source: include/order/function_order.php */
									case "bulk_release_search_form":
										bulk_release_search_form();
									break;
									
									/* Source : include/function_pd_date_changes_report.php */
									case "pd_date_changes_report":
										pd_date_changes_report();
									break;

									case "sample_invoice_add":
										sample_invoice_add();
									break;

									case "sample_invoice_list":
										sample_invoice_list();
									break;

									case"sample_invoice_edit_form":
										sample_invoice_edit_form();
									break;
									
									case "mdl_code_upload_for_PI":
										mdl_code_upload_for_PI();
										break;

									case "pi_weight_upload":
										pi_weight_upload();
										break;
									  
								  
									
									default:
									break;
								}
							?>


							
							<?php
							$sql = @$_POST["sql"];

							  switch ($sql) {

								case "sample_invoice_submit":
									sample_invoice_submit();
									//sample_invoice_create();
								break;

							  	case "margin_setup_entry_form_submit":
							  		margin_setup_entry_form_submit();
							  		margin_setup_entry_form();
							  	break;
							  	case "margin_setup_edit_submit":
							  		margin_setup_edit_submit();
							  		margin_setup_entry_form();
							  	break;

							  	

							  	case "month_wise_co_vs_ps_qty_submit":
							  	month_wise_co_vs_ps_qty_submit();
							  	break;


							  	//co_vs_ps_qty_submit
							  	case "co_vs_ps_qty_submit":
							  	 	co_vs_ps_qty_submit();
							  	 break;

							  	//Shop order PO inclustion Report

							  	case "allocated_po_so_qty_submit":
							  	allocated_po_so_qty_submit();
							  	break;

							  	 case "po_without_co_submit":
							  	 po_without_co_submit();
							  	 break;

							  	 case "co_vs_rm_qty_dtls_submit":
							  	 	co_vs_rm_qty_dtls_submit();
							  	 break;

							  	 case "PO_vs_CO_Summary_for_In_Transit_Submit":
							  	 PO_vs_CO_Summary_for_In_Transit_Submit();
							  	 break;

							  	 case "PO_vs_CO_Summary_for_Balance_Qty_Submit":
							  	 PO_vs_CO_Summary_for_Balance_Qty_Submit();
							  	 break;


							  	//End Shop order PO inclution Report


							  	//Shop Order PO inclusion

							  	case "so_po_bulk_excel_upload_submit":
							  	so_po_bulk_excel_upload_submit();
							  	break;

							  		case "shop_order_major_material_po_submit":
							  	shop_order_major_material_po_submit();
							  	break;



							  	case "po_search_submit":
							  	po_search_submit();
							  	break;

								case "po_search_pp_submit":
							  	po_search_pp_submit();
							  	break;

							  	case "shop_order_po_visibility_submit":
							  	shop_order_po_visibility_submit();
							  	break;


							  		case "changed_order_list_from_mdl_submit":
							  	changed_order_list_from_mdl_submit();
							  	break;


							  	case "minimum_price_update_search_form":
							  	minimum_price_update_search_form();
							  	break;

							  	case "minimum_price_update_search_form_submit":
							  	minimum_price_update_search_form_submit();
							  	search_for_minimum_price_update();
							  	break;
							  	

							  		//new 11-08-2019
							  	case "minimum_price_uownload_for_update":
							  	minimum_price_uownload_for_update();
							  	break;

							  	case "minimum_price_update_search_form":
							  	minimum_price_update_search_form();
							  	break;

							  	case "minimum_price_update_search_form_submit":
							  	minimum_price_update_search_form_submit();
							  	search_for_minimum_price_update();
							  	break;

							  	case "minimum_price_download_for_update_submit":
							  	minimum_price_download_for_update_submit();
							  	break;

							  	case "min_price_excel_upload_submit":
							  	min_price_excel_upload_submit();
							  	minimum_price_download_for_update();
							  	break;


							  	// MDL order status

							  	case "mdl_sample_approval_search_submit":
							  	mdl_sample_approval_search_submit();
							  	break;

							  	case "mdl_order_receive_status_search_submit":
							  	mdl_order_receive_status_search_submit();
							  	break;


							  	/**MDL order Receive Process **/

							  	case "new_MDL_customer_order_search_submit":
							  	new_MDL_customer_order_search_submit();
							  	break;

							  	case "new_MDL_customer_order_select_submit":
							  	new_MDL_customer_order_select_submit();
							  	break;


							  	case "mdl_order_change_submit":
							  	mdl_order_change_submit();
							  	changed_order_list_from_mdl();
							  	break;

							  	case "mdl_order_change_request_submit":
							  	mdl_order_change_request_submit();
							  	mdl_order_change_request();
							  	break;

							  	case "mdl_order_change_request_edit_form_submit":
							  	mdl_order_change_request_edit_form_submit();
							  	mdl_order_change_request();
							  	break;

							  	 /**
								Customer Commission
							  	 **/

								case "cust_commission_setup_submit":
								cust_commission_setup_submit();
								break;

								case "cust_comission_head_setup_submit":
								cust_comission_head_setup_submit();
								cust_comission_head_setup();
								break;

								case "cust_comission_head_setup_update_submit":
								cust_comission_head_setup_update_submit();
								cust_comission_head_setup();
								break;


								case "commission_setup_submit":
								commission_setup_submit();
								commission_setup();

								break;
								  
								/**
								 * $ib_plan
								 */
								case "recomendation_upload_form_submit":
									$ib_plan->recomendation_upload_form_submit();
									$ib_plan->recomendation_upload_form();
									break;

									case "search_status_update_delivery_plan_submit":
									$ib_plan->search_status_update_delivery_plan_submit();
									break;
									
								case "form_order_status_update_for_delivery_submit":
									$ib_plan->form_order_status_update_for_delivery_submit();
									$ib_plan->search_status_update_delivery_plan();
									break;
									
								case "order_delivery_planning_report_submit":
									$ib_plan->order_delivery_planning_report_submit();
									break;


									 	/**
							  	RDA DATE
							  	**/

							  	case "rda_date_update_search_form":
							  	 rda_date_update_search_form();
							  	 break;

							  	 case "rda_date_update_search_form_submit":
							  	 rda_date_update_search_form_submit();
							  	 search_for_rda_data_update();
							  	 break;


								
									
								  
									/*
									 * Order Bulk
									 */
								case "search_for_bulk_update_submit":
									$order_bulk->search_for_bulk_update_submit();
									break;
								case "order_bulk_update_submit":
									$order_bulk->order_bulk_update_submit();
									break;
									
								case "order_search_bulk_get_material_submit":
									$order_bulk->order_search_bulk_get_material_submit();
								break;
								
								case "bulk_get_material_update_submit":
									$order_bulk->bulk_get_material_update_submit();
									$order_bulk->order_search_bulk_get_material();
									break;
									
									
							  	/**
							  	 * Label Integration
							  	 */
							  	
							  	case "customer_wise_label_info_setup_submit":
							  		$label->customer_wise_label_info_setup_submit();
							  	break;
							  	
							  	case "search_shop_order_for_label_submit":
							  		$label->search_shop_order_for_label_submit();		
							  		
							  	break;
							  	
							  	case "label_process_submit":
							  		$label->label_process_submit();
							  		$label->search_shop_order_for_label();
							  	break;
								
								
							  	
							  	case "label_summary_report_submit":
							  	$label->label_summary_report_submit();
							  		break;
								
								// Label Details

								case "label_detail_report_submit":
							  	$label->label_detail_report_submit();
							  		break;
									
									
									case "label_emtry_date_wise_shop_order_search_submit":
									$label->label_emtry_date_wise_shop_order_search_submit();
									break;
							  	
							  	
									/**
									 * include/function_spec_status_update.php
									 */
									case "ts_release_search_form_submit":
									ts_release_search_form_submit();
									break;
									case "ib_spec_status_submit":
										ib_spec_status_submit();
										break;
									case "OM_spec_status_submit":
										OM_spec_status_submit();
										break;
										
										  case "OM_order_open_for_edit_submit":
											OM_order_open_for_edit_submit();
											break;
										
										case "open_edit_list_submit":
											open_edit_list_submit();
										break;
										
										case "edit_spec_status_submit":
											edit_spec_status_submit();
											break;


										
										case "edit_spec_status_submit_pd":
										edit_spec_status_submit_pd();
										break;	
											
											 case "sql_shoe_box_size_update":
												sql_shoe_box_size_update();
												shoe_box_size_update();
											break;




									
									case ("order_submit"):
										order_form();
										order_submit();
									break;

									case ("shop_order_bulk_upload_submit"):
										shop_order_bulk_upload_submit();
									break;
									
									case ("serch_order"):
										order_update_form();
									break;


									case ("sample_invoice_edit_form"):
										sample_invoice_edit_form();
									break;

									

										
									
									case ("order_update"):
										order_update();
										order_search_form();
									//	search_for_update_order();
									//	order_edit_list();	
									break;
									
									case ("im_order_release_submit"):
									im_order_release_submit();
									im_order_release();
									break;
									
									case "order_details_search_result":
									order_details_search_form();
									order_details_search_result();
									break;	
									
									case "im_details_search_result":
									im_details_search_form();
									im_details_search_result();
									break;

									case "cust_shoe_box_edit_submit":
										cust_shoe_box_edit_submit();
										shoe_box_entry();
									case "shoe_box_entry_submit":
										shoe_box_entry_submit();
										shoe_box_entry();
									break;
									
									case "cust_socks_label_edit_submit":
										cust_socks_label_edit_submit();
										socks_label_entry();
									case "socks_label_entry_submit":
										socks_label_entry_submit();
										socks_label_entry();
									break;
									
									case "cust_hang_tag_edit_submit":
										cust_hang_tag_edit_submit();
										hang_tag_entry();
									case "hang_tag_entry_submit":
										hang_tag_entry_submit();
										hang_tag_entry();
									break;
									
									/* Source: include/order/function_order.php */
									case "bulk_release_search_form_submit":
										bulk_release_search_form();
										bulk_release_search_form_submit();
									break;


									case "bulk_releas_submit":
										bulk_releas_submit();
										bulk_release_search_form();
										
									break;

									case "mdl_code_upload_for_PI_submit":
										mdl_code_upload_for_PI_submit();
										mdl_code_upload_for_PI();
									break;

									case "pi_weight_upload_submit":
										pi_weight_upload_submit();
										pi_weight_upload();
									break;

									case "deliveryPlan_upload_submit":
										deliveryPlan_upload_submit();
										deliveryPlan_upload();
									break;

									case "modelDetail_upload_submit":
										modelDetail_upload_submit();
										modelDetails_upload();
									break;


									
									default:
								//	home();
									break;
									}
							

	// CTS_print(5432);
										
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
		<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
		<script type="text/javascript" src="js/notifIt.js"></script>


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

			$('#datatable-4').DataTable( {
		        dom: 'Bfrtip',
				"paging":   true,
        		"ordering": true,
        		//"info":     true,
        		 "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
		        buttons: [
		            'excel'
		        ]
		    } );


		    $('#datatable-5').DataTable( {
		        //dom: 'Bfrtip',
				"paging":   false,
        		"ordering": true,
        		"info":     true,
				"fixedColumns": {
            		"leftColumns": 3
                }
				
        		//"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
		        //buttons: ['excel']
		    } );
		} );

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


	.sticky {
    position: fixed;
    top: 75px;
}
	</style>
	
</html>


<script>
$(window).load(function() {
 
var diff=(new Date() - start)/1000;
	 notif({ type: "info",
			width: 200,
			height: 30,
			position: "bottom",
			autohide: 1,
			msg: "Page Loading Time :"+diff + "Sec",
			opacity: 30,
			multiline: 0,
			fade: 0,
			bgcolor: "gray",
			color: "",
			timeout: 3000,
			zindex: null,
			offset: 0,
			callback: null,
			clickable: false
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



</script>