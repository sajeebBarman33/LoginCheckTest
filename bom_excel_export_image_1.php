<?php
require_once ('admin/auth.php');

require_once 'Classes/PHPExcel.php';
require_once 'admin/connection.php';

/**
 * Error reporting
 */
error_reporting ( E_ALL );
ini_set ( 'display_errors', TRUE );
ini_set ( 'display_startup_errors', TRUE );
date_default_timezone_set ( 'Asia/Dhaka' );

if (PHP_SAPI == 'cli')
	die ( 'This example should only be run from a Web Browser' );

// Create new PHPExcel object
$objPHPExcel = new PHPExcel ();

// Set document properties
$objPHPExcel->getProperties ()->setCreator ( "Abid" )->setLastModifiedBy ( "abid" )->setTitle ( "Office 2007 XLSX" )->setSubject ( "Office 2007 XLSX" );

$objPHPExcel->setActiveSheetIndex ( 0 );
$rowCount = 1;

$x = "A";

/*
 * $query=" select distinct BOM_NO, APEX_SALES_PART, [last] from tbl_bom where bom_no in('410','513')";
 * $query=" select distinct BOM_NO, APEX_SALES_PART, [last] from tbl_bom ";
 */

/*$query = $_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'];
$file_name = $_SESSION ['SESS_MEMBER_ID'];
*/

$query="  select top 10   o.BOM_NO, o.APEX_SALES_PART, o.last, img.file_path from view_im_order_with_sample o
,
  (select BOM_NO,file_path from tbl_bom_img_path
  where field_name='SHOE') img
where o.BOM_NO=img.BOM_NO
AND o.ord_season='AW' and ord_season_year='17'
group by  o.BOM_NO, o.APEX_SALES_PART, o.last, img.file_path";

$r = odbc_exec ( $conn_db, $query );
$total_cost = 0;
$rowNumber = 4;

while ( odbc_fetch_row ( $r ) ) {
	$bom_no = odbc_result ( $r, "BOM_NO" );
	$APEX_SALES_PART = odbc_result ( $r, "APEX_SALES_PART" );
	$file_path=odbc_result($r, "file_path");
	$last = odbc_result ( $r, "last" );
	$part_chk = '';
	
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $rowNumber, 'BOM No.' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, $bom_no );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, 'Article' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, $APEX_SALES_PART );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, 'LAST' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, $last );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, '' );
	$rowNumber ++;
	
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $rowNumber, 'IMAGE' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, 'ELEMENT' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, 'MATERIAL' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, 'MATERIAL DESC' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, 'CONSUMPTION' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, 'RATE' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, 'COST' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, 'UOM' );
	
	$rowNumber ++;
	
	$sql = "select * from tbl_bom  where BOM_NO='$bom_no'";
	
	$rs = odbc_exec ( $conn_db, $sql );
	$rs2 = odbc_exec ( $conn_db, $sql );
	$rows = odbc_num_rows ( $rs2 );
	$part_chk = '';
	$total_cost = 0;
	while ( odbc_fetch_row ( $rs ) ) {
		$sl = odbc_result ( $rs, "SL" );
		$element = odbc_result ( $rs, "ELEMENT" );
		$material = odbc_result ( $rs, "MATERIAL" );
		$MATERIALDESC = odbc_result ( $rs, "MATERIALDESC" );
		$um = odbc_result ( $rs, "UOM" );
		$quantity = round ( odbc_result ( $rs, "QUANTITY" ), 3 );
		$rate = 0;
		// fetch rate from IFS
		// function src: function_common;
		// $rate=latest_purchase_price_ifs($material);
		
		$qry = " SELECT M3.COST, ifsapp.Inventory_Part_API.Get_Unit_Meas('UNIT1',m3.PART_NO) UoM
                      FROM IFSAPP.INVENTORY_TRANSACTION_HIST2 M3
                     WHERE M3.DATE_CREATED <=
                           trunc(sysdate)
                       AND M3.DIRECTION != '0' and 
                          M3.CONTRACT  ='UNIT1'
                          AND m3.TRANSACTION_CODE in( 'ARRTRAN','ARRIVAL')
                       AND M3.TRANSACTION_ID =
                           (SELECT MAX(M4.TRANSACTION_ID)
                              FROM IFSAPP.INVENTORY_TRANSACTION_HIST2 M4
                             WHERE M4.DATE_CREATED <=
                                   trunc(sysdate)
                               AND M3.PART_NO = M4.PART_NO
                               AND M4.DIRECTION != '0' and 
                             M4.CONTRACT ='UNIT1'
                           AND M4.TRANSACTION_CODE in( 'ARRTRAN','ARRIVAL'))
                           and m3.PART_NO='$material'";
		$rr = odbc_exec ( $conn_ifs, $qry );
		$rate = odbc_result ( $rr, "COST" );
		
		if ($rate == '') {
			$rate = 0;
		}
		$cost = $quantity * $rate;
		
		$total_cost += $rate * $quantity;
		if ($part_chk != $APEX_SALES_PART) {
			$start = 'A' . $rowNumber;
			$end = 'A' . (4 + $rowNumber + $rows - 1);
			
			if (file_exists ( $file_path)) {
				
				  $objDrawing = new PHPExcel_Worksheet_Drawing();
				  $objDrawing->setPath($file_path);
				  $objDrawing->setCoordinates('A'.$rowNumber);
				  $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				  $objDrawing->setWidthAndHeight(148,74);
				  $objDrawing->setResizeProportional(true);
				 
				$objPHPExcel->getActiveSheet ()->mergeCells ( $start . ':' . $end );
			}
			
			$part_chk = $APEX_SALES_PART;
		}
		 $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, 'IMAGE');
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, $element );
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, $material );
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, $MATERIALDESC );
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, $quantity );
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, $rate );
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, round ( $cost, 3 ) );
		$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, $um );
		
		$rowNumber ++;
	}
	
/*	$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, 'Common Material' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, 96 );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, '' );
	
	$rowNumber ++;
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, 'Packing Cost' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, 80 );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, '' );
	
	$rowNumber ++;
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, 'Forwarding Cost' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, 12 );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, '' );
	
	$Accessories = "";
	// $Accessories=ReturnFieldValue("AW16_ACCESORY_COST"," last='$last' and article='$APEX_SALES_PART'","COST");
	if ($Accessories == "") {
		$Accessories = 0;
	}
	$rowNumber ++;
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'B' . $rowNumber, 'Accessories Cost' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'C' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'D' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'E' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'F' . $rowNumber, '' );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, $Accessories );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, '' );
	
	$total_cost += (96 + 80 + 12) + $Accessories;*/
	$rowNumber ++;
	
	$ms = 'A' . $rowNumber;
	$me = 'F' . $rowNumber;
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'A' . $rowNumber, 'Total Cost' );
	$objPHPExcel->getActiveSheet ()->mergeCells ( $ms . ':' . $me );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'G' . $rowNumber, $total_cost );
	$objPHPExcel->getActiveSheet ()->setCellValue ( 'H' . $rowNumber, '' );
	
	$rowNumber ++;
}

// Redirect output to a client’s web browser (Excel2007)
header ( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
header ( 'Content-Disposition: attachment;filename="' . $file_name . '.xlsx"' );
header ( 'Cache-Control: max-age=0' );
// If you're serving to IE 9, then the following may be needed
header ( 'Cache-Control: max-age=1' );

// If you're serving to IE over SSL, then the following may be needed
header ( 'Expires: Mon, 26 Jul 1997 05:00:00 GMT' ); // Date in the past
header ( 'Last-Modified: ' . gmdate ( 'D, d M Y H:i:s' ) . ' GMT' ); // always modified
header ( 'Cache-Control: cache, must-revalidate' ); // HTTP/1.1
header ( 'Pragma: public' ); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter ( $objPHPExcel, 'Excel2007' );
$objWriter->save ( 'php://output' );
function ReturnFieldValue($Table, $Condition, $returnField) {
	if (file_exists ( "admin/connection.php" )) {
		include ('admin/connection.php');
	} else {
		include ('../admin/connection.php');
	}
	$value = "";
	if (isset ( $Table ) && isset ( $returnField )) {
		if (isset ( $Condition ) && $Condition != "") {
			$query = "SELECT $returnField FROM $Table WHERE $Condition";
		} else {
			$query = "SELECT $returnField FROM $Table";
		}
		
		$result = odbc_exec ( $conn_db, $query );
		
		$i = 0;
		while ( odbc_fetch_array ( $result ) ) {
			$value = odbc_result ( $result, 1 );
			$i ++;
		}
	}
	
	return $value;
}
