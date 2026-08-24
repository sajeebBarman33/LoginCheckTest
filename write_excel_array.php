<?php

	require_once('admin/auth.php');
	require_once 'admin/connection.php';
	
		$output_file_name=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME'];
		$array=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'ARRAY'];
		$parameter="";
		if(isset($_SESSION[$_SESSION['SESS_MEMBER_ID'].'PARAMETER']))
			$parameter=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'PARAMETER'];


		export_to_xls($output_file_name,$array);
//	return $sql;

function export_to_xls($file_name,$array,$parameter="")
{
 //require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
require_once 'Classes/PHPExcel.php';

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

        $cFields = $array[0];// odbc_num_fields($rs);
            
            foreach ($cFields as $key=> $value){
			   
			    $objPHPExcel->getActiveSheet()->SetCellValue($x."1", $key);
				$x++;
			}
			   
			$cell_no=2;
            foreach ($array as $k =>$data)
			{
				
				$x="A";
			    foreach ($data as $field=>$cell)
				{
						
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
