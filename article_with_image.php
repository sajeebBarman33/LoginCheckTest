<?php


		
require_once('admin/auth.php');

require_once 'Classes/PHPExcel.php';
require_once 'admin/connection.php';


	/** Error reporting */
	error_reporting(E_ALL);
	ini_set('display_errors', TRUE);
	ini_set('display_startup_errors', TRUE);
	date_default_timezone_set('Europe/London');

	if (PHP_SAPI == 'cli')
		die('This example should only be run from a Web Browser');

	// Create new PHPExcel object
	$objPHPExcel = new PHPExcel();

	// Set document properties
	$objPHPExcel->getProperties()->setCreator("Abid")
								 ->setLastModifiedBy("abid")
								 ->setTitle("Office 2007 XLSX")
								 ->setSubject("Office 2007 XLSX");

$objPHPExcel->setActiveSheetIndex(0);
$rowCount = 1;

$x="A";

$query="  select * from tbl_article_last";

$file_name=uniqid("article with iamge");
	$r=odbc_exec($conn_db,$query);
	$total_cost=0;		
	$rowNumber = 4;

$rowNumber++;
$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, 'APEX_SALES_PART');
$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, 'Image');
$heightperrow=74;
	
	while(odbc_fetch_row($r)){
		$APEX_SALES_PART=odbc_result($r,"APEX_SALES_PART");
		$part_chk='';
		$file_path="article_image/".$APEX_SALES_PART.".jpg";
		
			
			if(file_exists($file_path))
			{
				$rowNumber++;
				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setPath($file_path);
				$objDrawing->setCoordinates('A'.$rowNumber);
				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				$objDrawing->setWidthAndHeight(148,74);
				$objDrawing->setResizeProportional(true);
				$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, $APEX_SALES_PART);

				$objPHPExcel->getActiveSheet()->getRowDimension($rowNumber)->setRowHeight($heightperrow);

			}	

	}

	$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
	// Redirect output to a client’s web browser (Excel2007)
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment;filename="'.$file_name.'.xlsx"');
	header('Cache-Control: max-age=0');
	// If you're serving to IE 9, then the following may be needed
	header('Cache-Control: max-age=1');

	// If you're serving to IE over SSL, then the following may be needed
	header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
	header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
	header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
	header ('Pragma: public'); // HTTP/1.0

	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	$objWriter->save('php://output');

	
	
	
function ReturnFieldValue($Table,$Condition,$returnField)
{
	if(file_exists("admin/connection.php")){
		include('admin/connection.php');		
	}else{
		include('../admin/connection.php');
	}
$value="";
	if(isset($Table) && isset($returnField))
	{
		if(isset($Condition)&&$Condition!="")
		{
			$query="SELECT $returnField FROM $Table WHERE $Condition";
		}
		else
		{
		$query="SELECT $returnField FROM $Table";
		}

		$result=odbc_exec($conn_db,$query);
		
		$i=0;
		while (odbc_fetch_array($result))
		{
			$value=odbc_result($result,1);
			$i++;
		}
	
	}
	
	return $value;
	
}
