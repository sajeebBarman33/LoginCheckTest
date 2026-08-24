<?php
include "../admin/connection.php";
$order = $_REQUEST["outsole_shop_order_no"];
//print_r($_REQUEST);
//$order = "U1OS1902035,U1OS1902041,U1OS1902062";
$outsole = " ";
$f_order =  explode(",",$order);
foreach($f_order as $item)
{
   	$outsole .="'". trim($item) ."',";
}
    $outsole = rtrim($outsole,",");

	
date_default_timezone_set("Asia/Dhaka");
$date_time = date('Y-m-d H:i:s');
$file_name = "OUTSOLE_INTEGRATION_REPORT".$date_time;

$sql_outsole = "Select SHOP_ORDER_NO,PART_NO,LAST,OUTSOLE_SHOP_ORDER_NO from tbl_outsole_integration_report where SHOP_ORDER_NO in ($outsole)";
$result = odbc_exec($conn_db,$sql_outsole);


export_to_xls($file_name,$result);
return $sql_outsole;


function export_to_xls($file_name,$rs)
{
 //require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
require_once '../Classes/PHPExcel.php';

	/** Error reporting */
	error_reporting(E_ALL);
	ini_set('display_errors', TRUE);
	ini_set('display_startup_errors', TRUE);
	date_default_timezone_set('Europe/London');

	if (PHP_SAPI == 'cli')
		die('This example should only be run from a Web Browser');

	/** Include PHPExcel 
	
	require_once dirname(__FILE__) . 'Classes/PHPExcel.php';
	*/
	//require_once 'Classes/PHPExcel.php';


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

$cFields = odbc_num_fields($rs);
	
for ($n=1; $n<=$cFields; $n++)
			   {
			   
			    $objPHPExcel->getActiveSheet()->SetCellValue($x."1",str_replace("_", " ", odbc_field_name($rs, $n)));
				$x++;
			   }
			   
			$cell_no=2;
			   while(odbc_fetch_row($rs))
			   {
				
				$x="A";
			      for ($n=1; $n<=$cFields; $n++)
					     {
						 $cell = odbc_result($rs, $n);
						 if(is_numeric($cell)){
						 	$cell=round($cell,4);
						 }
						
			            $objPHPExcel->getActiveSheet()->SetCellValue($x.$cell_no, $cell);
			     $x++;					
					}
				
				 $cell_no++;
				 }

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

}

?>