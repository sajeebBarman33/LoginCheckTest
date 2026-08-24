


<?php

include("include/header.php");

include("include/function_common.php");

include("include/function_shop_order_price.php");

include("techsheet/bom_change_history_report.php");

include("techsheet/fnc_srf_bom_material_details.php");


if(isset($_GET["m"])){

	switch ($_GET["m"]) {
		case 'minimum_price_report':
			minimum_price_report();
			break;
		case 'minimum_price_report_new':
			minimum_price_report_new();
			break;

		case 'bom_change_search':
			bom_change_search();
		break;

		case "Srf_bom_material_search":
			Srf_bom_material_search();
		break;
	}
}


if(isset($_POST["sql"])){

	switch ($_POST["sql"]) {
		case 'minimum_price_report_submit':
			minimum_price_report_submit();
			break;
			
		case 'minimum_price_report_new_submit':
			minimum_price_report_new_submit();
			break;

		case 'bom_change_search_submit':
			bom_change_search();
			bom_change_search_submit();
		break;

		case 'Srf_bom_material_search_result':
		Srf_bom_material_search_result();
		break;
	}
}




include("include/footer.php");

