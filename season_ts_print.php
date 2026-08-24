<?php

	require_once('admin/auth.php');

include 'include/function_common.php';

/*season_ts_print();
function season_ts_print(){
	include "admin/connection.php";

	$start=$_GET["start"];
	$end=$_GET["end"];

	echo $x="SELECT * fROM tbl_order where order_status=1 and ord_season='AW' and ord_season_year=20 and order_id between $start and $end";
	$r=odbc_exec($conn_db, $x);

	while (odbc_fetch_row($r)) {

		$order_id=odbc_result($r, "order_id");

		CTS_print($order_id);
		# code...
	}

}*/
season_ts_print();

 function season_ts_print() {
$fg = $_GET['start'];	 
ini_set('memory_limit', '3512M');  

                        include('admin/connection.php');


							 
                        $sql=" SELECT  tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_released_order_om.remarks, tbl_released_order_om.wrapping_paper, tbl_released_order_om.shoe_filler, tbl_bom_master.revision_remarks, tbl_released_order_om.order_type, tbl_customer.sample_cat
                            FROM   {oj ((tbl_released_order_om tbl_released_order_om INNER JOIN ((tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_customer tbl_customer ON tbl_released_order_om.cust_code=tbl_customer.cust_code) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO}
                            WHERE tbl_released_order_om.ord_season='SS' and tbl_released_order_om.ord_season_year=22 and tbl_released_order_om.order_status=1                                                and tbl_released_order_om.order_id in ($fg)
                            ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";


                        $title = getcwd();

                        $filename = 'CTS';
                       

                 $daterange="PRODUCTION TECHNICAL SHEET";

                        crystalreport($filename, $sql, $title, $daterange, "TechsheetSS22");
                        }