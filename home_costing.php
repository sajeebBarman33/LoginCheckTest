<?php
include "include/header.php";
/**
Shipment Planning Information Input and get Report from this class
**/
include "include/function_common.php";

include "costing/basic_setup.php";

include "costing/cost_sheet.php";

include "costing/cost_outsole.php";


if(isset($_GET['m'])){
	switch($_GET['m']){

		case "season_wise_cost_vs_bom_material_change_search":
		season_wise_cost_vs_bom_material_change_search();
		break;

		case "outsole_detail_cost_report":
			outsole_detail_cost_report();
		break;

		case "g1_2_outsole_cost":
		g1_g2_outsole_cost();
		break;

		case "season_wise_outsole_structure_material_with_ifs_price":
		season_wise_outsole_structure_material_with_ifs_price();
		break;

		case "season_wise_material_with_ifs_price":
		season_wise_material_with_ifs_price();
		break;


		case "get_material_list_from_ifs":
		get_material_list_from_ifs();
		break;

		case "outsole_cost_cal":
			outsole_cost_cal();
		break;

		case "search_outsole_cost_list":
		search_outsole_cost_list();
		break;

		case "season_wise_material_with_ifs_price":
			season_wise_material_with_ifs_price();
		break;

		case "group_1_2_material_price_upload":
		group_1_2_material_price_upload();
		break;

		case "cost_summary":
		cost_summary();
		break;

		case "season_wise_tooling_cost_basic":
		season_wise_tooling_cost_basic();
		break;


		case "material_price_update_process":
		material_price_update_process();
		break;

		case "cost_spec_material_price_update_process":
		cost_spec_material_price_update_process();
		break;
		case "order_cost_summary":
			order_cost_summary();
		break;

		case "cost_sheet_order_connect":
		cost_sheet_order_connect();
		break;

		case "order_cost_spec_search":
		order_cost_spec_search();
		break;

		case "edit_connected_order_cost_spec":
		edit_connected_order_cost_spec();
		break;
		
		case "connected_order_cost_spec_remove":
			connected_order_cost_spec_remove();
		break;
		
		case "cost_basic_data":
			cost_basic_data();
		break;

		case "costing_family_common_material":
			costing_family_common_material();
		break;

		case "search_spec_for_article_cost":
			search_spec_for_article_cost();
		break;

		case "cost_sheet_create":
		cost_sheet_create();
		break;


		case "product_family_common_material_upload":
			product_family_common_material_upload();
		break;

		case "supplier_wise_material_price_upload":
			supplier_wise_material_price_upload();
		break;

		case "country_wise_freight_landed_cost":
			country_wise_freight_landed_cost();
		break;
		case "common_material_supplier_price_landed_cost_download":
		common_material_supplier_price_landed_cost_download();
		break;

		case "season_wise_cost_list_search":
				season_wise_cost_list_search();
		break;

		case "cost_spec_edit":
		cost_spec_edit();
		break;

		case "season_wise_group1_2_upload":
			season_wise_group1_2_upload();
		break;

		case "cost_sheet_create_grroup1_2":
			cost_sheet_create_grroup1_2();
		break;

		case "g_1_2_cost_summary":
		g_1_2_cost_summary();
		break;



		case "search_shop_order_for_article_cost":
			search_shop_order_for_article_cost();
		break;

		case "so_cost_sheet_create":
			so_cost_sheet_create();
		break;


		case "shop_order_cost_summary":
		shop_order_cost_summary();
		break;

		case "released_cost_spec_list":
		released_cost_spec_list();
		break;

		case "srf_cost_summary":
		srf_cost_summary();
		break;

	}
}


if(isset($_POST["sql"])){
	switch($_POST['sql']){

		case "season_wise_cost_vs_bom_material_change_search_submit":
		season_wise_cost_vs_bom_material_change_search();
		season_wise_cost_vs_bom_material_change_search_submit();
		break;

		case "outsole_detail_cost_report_result":
		outsole_detail_cost_report_result();
		break;

		case "season_wise_outsole_structure_material_with_ifs_price_submit":
		season_wise_outsole_structure_material_with_ifs_price_submit();
		break;

		case "season_wise_material_with_ifs_price_submit":
		season_wise_material_with_ifs_price_submit();
		break;

		case "outsole_mat_cost_submit":
			outsole_mat_cost_submit();
		break;

		case "search_outsole_cost_list_submit":
		search_outsole_cost_list_submit();
		break;


		case "group_1_2_material_price_upload_submit":
		group_1_2_material_price_upload_submit();
		break;

		case "cost_summary_result":
		cost_summary_result();
		break;

		case "material_price_update_process_submit":
		material_price_update_process_submit();
		break;

		case "cost_spec_material_price_update_process_submit":
		cost_spec_material_price_update_process_submit();
		break;

		case "order_cost_summary_result":
		order_cost_summary_result();
		break;

		case "cost_sheet_order_connect_submit":
			cost_sheet_order_connect_submit();
			cost_sheet_order_connect();
		break;

		case "edit_connected_order_cost_spec_submit":
			edit_connected_order_cost_spec_submit();
			order_cost_spec_search();
		break;

		case "order_cost_spec_search_submit":
			order_cost_spec_search_submit();
		break;



		case "srf_cost_summary_result":
			srf_cost_summary_result();
		break;

		case "released_cost_spec_list_submit":
		released_cost_spec_list_submit();
		break;


		case "shop_order_cost_summary_result":
		shop_order_cost_summary_result();
		break;

				case "search_shop_order_for_article_cost_submit":
			search_shop_order_for_article_cost_submit();
		break;



		case "released_cost_spec_list_submit":
		released_cost_spec_list_submit();
		break;


		case "g_1_2_cost_summary_submit":
		g_1_2_cost_summary_submit();
		break;

		case "cost_basic_data_submit":
			cost_basic_data_submit();
			cost_basic_data();
		break;

		case "costing_family_common_material_submit":
			costing_family_common_material_submit();
			costing_family_common_material();
		break;

		case "search_spec_for_article_cost_submit":
			search_spec_for_article_cost_submit();
		break;

		case "cost_sheet_create_submit":
		 	cost_sheet_create_submit();
		break;

		case "product_family_common_material_upload_submit":
			product_family_common_material_upload_submit();
		break;

		case "supplier_wise_material_price_upload_submit":
			supplier_wise_material_price_upload_submit();
		break;
case "country_wise_freight_landed_cost_submit":
			country_wise_freight_landed_cost_submit();
			country_wise_freight_landed_cost();
		break;
		case "common_material_supplier_price_landed_cost_download_submit":
			common_material_supplier_price_landed_cost_download_submit();
			common_material_supplier_price_landed_cost_download();
		break;

		case "season_wise_cost_list_search_submit":
			season_wise_cost_list_search_submit();
		break;

		case "cost_sheet_edit_submit":
			cost_sheet_edit_submit();
		break;

		case "season_wise_group1_2_upload_submit":
			season_wise_group1_2_upload_submit();
		break;
	}
}
include "include/footer.php";
?>