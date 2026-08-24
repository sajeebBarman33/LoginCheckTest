<?php
if(isset($_POST["token"]) && $_POST["token"]=="get_processed_assort" && isset($_POST["pa_shop_order_no"])){
include("fnc_draft_invoice.php");

	$so=$_POST["pa_shop_order_no"];
	foreach ($so as $key => $shop_order_no) {
		$order_id=$_POST["pa_order_id"][$key];
		$type=$_POST["pa_assort_type"][$key];
		$ass_seq=$_POST["pa_ass_seq"][$key];

		if(isset($_POST[$order_id.$type.$ass_seq]))
			echo assort_process($type,$order_id,$ass_seq,$shop_order_no);

	}

	exit;
}