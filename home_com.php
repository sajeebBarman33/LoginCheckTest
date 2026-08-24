<?php
include "include/header.php";
/**
Shipment Planning Information Input and get Report from this class
**/
include "include/function_common.php";
include "include/fnc_commercial.php";
include "include/fnc_commercial_import_data.php";
include "include/fnc_commercial_inbound_data.php";
include "include/fnc_commercial_outbound_data.php";


include "include/fnc_draft_invoice.php";
include "include/fnc_draft_invoice_outbound.php";

include "include/fnc_carrier_delivery_tracker.php";


$comm= new Commercial();

if(isset($_GET['m'])){
	switch($_GET['m']){


		// draft invoice outbound
		case "draft_inv_ob":
			draft_inv_ob();
		break;

		case "ob_draft_invoice_search":
		ob_draft_invoice_search();
		break;

		case "shoe_box_size_search":
		shoe_box_size_search();
		break;


		// draft invoice pp
		case "invoice_create_form":

			invoice_create_form();
			break;
		// draft invoice pp
		case "invoice_edit_search_form":
			invoice_edit_search_form();
			break;
		

		//draft invoice pp

		case "draft_invoice_process":
		draft_invoice_process();
		break;

		case "draft_invoice_search":
		draft_invoice_search();
		break;

		case "draft_invoice_update_from":
			draft_invoice_update_from($_GET["di_no"]);
		break;

		case "draft_invouce_print":
		draft_invouce_print($_GET["di_no"]);
		break;

		

		case "carton_measurement_list":
		carton_measurement_list();
		break;

		// draft invoice OB

		case "draft_invoice_pending_list":
			draft_invoice_pending_list();
		break;






		
		case "shop_order_search_form":
			$comm->shop_order_search_form();
			break;
			
		case "invoice_create_form":
			invoice_create_form();
			break;
			
		case "invoice_edit_search_form":
			invoice_edit_search_form();
			break;
			
		case "invoice_remove_search_form":
			invoice_remove_search_form();
			break;
			
		case "shop_order_break_down":
			shop_order_break_down();
			break;
		
		case "production_status_upload":
			production_status_upload();
			break;
			
		case "shipment_planning_report":
			report_shop_order_search_form();
			break;
			
		case "drfift_inv_shipment_planning_report":
			drfift_inv_shipment_planning_report();
			break;
			
		case "shipment_plan_status_report":
			shipment_plan_status_search_form();
			break;
			
		case "shipment_booking_status_report":
			shipment_booking_status_search_form();
			break;
			
		case "shipment_documents_status_report":
			shipment_documents_status_search_form();
			break;
			
		case "ship_plan_upload_report":
			ship_plan_upload_report_form();
			break;
			
		case "in_bound_planning_report":
			in_bound_report_search_form();
			break;

			// po reamin : add by Abid; 18072018
		case "po_remain_qty_search":
			po_remain_qty_search();
			break;
		case "po_remain_qty_report_search":
			po_remain_qty_report_search();
			break;

		case "in_bound_po_visibility_report_search_form":
			in_bound_po_visibility_report_search_form();
			break;


//Carrier Tracker

		case "carrier_delivery_tracker":
		carrier_delivery_tracker();
		break;

		case "carrier_delivery_tracker_search":
		carrier_delivery_tracker_search();
		break;

		case "carrier_delivery_tracker_edit":
			carrier_delivery_tracker_edit();
		break;

		case "carrier_delivery_tracker_release":
			carrier_delivery_tracker_release();
			carrier_delivery_tracker_search();
		break;


		
		case "isc_carrier_delivery_tracker_search":
		isc_carrier_delivery_tracker_search();
		break;



		case "isc_carrier_delivery_tracker_edit":
		isc_carrier_delivery_tracker_edit();
		break;

		case "isc_carrier_delivery_tracker_complete":
			isc_carrier_delivery_tracker_complete();
			isc_carrier_delivery_tracker_search();
		break;


	}
}


if(isset($_POST["sql"])){
	switch($_POST['sql']){

		case "isc_carrier_delivery_tracker_edit_submit":
		isc_carrier_delivery_tracker_edit_submit();
		isc_carrier_delivery_tracker_search();
		break;

		case "isc_carrier_delivery_tracker_search_result":
		isc_carrier_delivery_tracker_search_result();
		break;

		case "carrier_delivery_tracker_edit_submit":
		carrier_delivery_tracker_edit_submit();
			carrier_delivery_tracker_search();
		break;

		case "carrier_delivery_tracker_search_result":
		carrier_delivery_tracker_search_result();
		break;

		case "carrier_delivery_tracker_submit":
			carrier_delivery_tracker_submit();
				carrier_delivery_tracker_search();
		break;

		//Carrier Tracker

		case "shoe_box_size_search_submit":
			shoe_box_size_search_submit();
		break;

		case "shoe_box_size_update_submit":
			shoe_box_size_update_submit();
		break;

		//draft invoice ob
		case "draft_invoice_receive":
		draft_invoice_receive();
		break;


		case "draft_invoice_receive_submit":
		draft_invoice_receive_submit();
		break;

		case "release_di_to_ob":
			release_di_to_ob();
		break;

		case "ob_draft_invoice_search_submit":
		ob_draft_invoice_search_submit();
		break;


		case "draft_invoice_process_save":
			draft_invoice_process_save();
		break;

		case "draft_invoice_search_submit":
			draft_invoice_search_submit();
		break;
		
		case "draft_invoice_process_update":
			draft_invoice_process_update();
		break;






		case "invoice_create_form_submit":
			invoice_create_form_submit_form();
			break;

		case "invoice_create_form_submit_form_save":
			invoice_create_form_submit_form_save();
			break;

		case "drf_invoice_edit_form_submit_save":
			drf_invoice_edit_form_submit_save();
			break;

		case "drf_invoice_remove_form_submit_save":
			drf_invoice_remove_form_submit_save();
			break;

		case "invoice_edit_form_submit":
			invoice_edit_form_submit();
			break;

		case "invoice_remove_form_submit":
			invoice_remove_form_submit();
			break;

		case "shop_order_search_form_submit":
			$comm->shipment_planning_info_entry_form();
			break;
		
		case "shipment_plan_entry_form_save":
			$comm->shipment_plan_entry_form_save();
			break;
			
		case "shop_order_break_down_submit":
			shop_order_break_down_entry_form();
			break;
			
		case "shop_order_break_down_save":
			shop_order_break_down_save();
			break;

		case "shipment_plan_entry_form_update":
			$comm->shipment_plan_entry_form_update();
			$comm->shipment_planning_info_entry_form();
			break;
			
		case "production_status_upload_form_save":
			production_status_upload_save();
			break;
		
		case "report_shop_order_search_form_submit":
			shipment_planning_info_report();
			break;
		
		case "drfift_inv_report_shop_order_search_form_submit":
			drfift_inv_shipment_planning_info_report();
			break;
		
		case "shipment_plan_status_search_form_submit":
			shipment_plan_status_info_report();
			break;
		
		case "shipment_booking_status_search_form_submit":
			shipment_booking_status_info_report();
			break;
		
		case "shipment_documents_status_search_form_submit":
			shipment_documents_status_info_report();
			break;
			
		case "shipment_plan_upload_report_form_submit":
			shipment_planupload_info_report();
			break;
			
		case "in_bound_report_search_form_submit":
			in_bound_report_info_report();
			break;


		/** Add by abid
		date : 18072018
		**/
		case "po_remain_qty_search_submit":
			po_remain_qty_search_submit();
			break;
		case "po_remain_qty_date_submit":
			po_remain_qty_date_submit();
			po_remain_qty_search();
		break;

		case "po_remain_qty_report_search_submit":
			po_remain_qty_report_search_submit();
		break;

		case "in_bound_po_visibility_report_search_form_submit":
		in_bound_po_visibility_report_search_form_submit();
		break;
	}
}
include "include/footer.php";
?>