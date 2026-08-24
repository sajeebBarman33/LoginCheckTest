<?php
require_once ('admin/auth.php');
require_once 'admin/connection.php';

$output_file_name = $_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'];
$sql = $_SESSION [$_SESSION ['SESS_MEMBER_ID'] . 'SEARCH_QUERY'];

$rs = odbc_exec ( $conn_db, $sql );

export_to_xls ( $output_file_name, $rs );
return $sql;
function export_to_xls($file_name, $rs) {
	// require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
	require_once 'Classes/PHPExcel.php';
	
	error_reporting ( E_ALL );
	ini_set ( 'display_errors', TRUE );
	ini_set ( 'display_startup_errors', TRUE );
	
	
	if (PHP_SAPI == 'cli')
		die ( 'This example should only be run from a Web Browser' );
		
		// Create new PHPExcel object
		$objPHPExcel = new PHPExcel ();
		
		// Set document properties
		$objPHPExcel->getProperties ()->setCreator ( "Abid" )->setLastModifiedBy ( "abid" )->setTitle ( "Office 2007 XLSX" )->setSubject ( "Office 2007 XLSX" );
		
		$objPHPExcel->setActiveSheetIndex ( 0 );
		$rowCount = 1;
		
		$x = "A";
		
		$cFields = odbc_num_fields ( $rs );
		
		for($n = 1; $n <= $cFields; $n ++) {
			
			$objPHPExcel->getActiveSheet ()->SetCellValue ( $x . "1", str_replace ( "_", " ", odbc_field_name ( $rs, $n ) ) );
			$x ++;
		}
		
		
		$cell_no = 2;
		while ( odbc_fetch_row ( $rs ) ) {
			
			$x = "A";
			for($n = 1; $n <= $cFields; $n ++) {
				$cell = odbc_result ( $rs, $n );
				
				if($n == $cFields){
					$cell=trim(ltrim($cell,"./"));
					if(file_exists($cell))
					{
					
					$objDrawing = new PHPExcel_Worksheet_Drawing();
					$objDrawing->setPath($cell);
					$objDrawing->setCoordinates($x . $cell_no);
					$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
					$objDrawing->setWidthAndHeight(148,74);
					$objDrawing->setResizeProportional(true); 
					}
					$objPHPExcel->getActiveSheet()->getRowDimension($cell_no)->setRowHeight(74);
					
				}else{
				
				$objPHPExcel->getActiveSheet ()->SetCellValue ( $x . $cell_no, $cell );
				
				}
				$x ++;
			}
			
			$cell_no ++;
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
}
