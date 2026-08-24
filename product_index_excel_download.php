<?php
	require_once('admin/auth.php');
	require_once 'admin/connection.php';
	
		$output_file_name=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME'];
		$sql=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY'];

		$rs=odbc_exec($conn_db,$sql);

		export_to_xls_product_index($output_file_name,$rs);
	

function export_to_xls_product_index($file_name,$r)
{

require_once 'Classes/PHPExcel.php';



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


$rowCount = 1;

$x="A";
//$file_name="Order wise Image ".date("Y M d h i A");

 $condition="";


	$styleArray = array(
  'borders' => array(
    'allborders' => array(
      'style' => PHPExcel_Style_Border::BORDER_THIN
    )
  )
);

$sheet=0;

$rowNumber=2;

	$style2 = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ),
        'font'  => array(
	        'bold'  => true,
	        'color' => array('rgb' => '000000'),
	        'size'  => 18,
	        'name'  => 'Verdana'
	    )
    );

			

$rowNumber=$rowNumber+4;


	$heightperrow=60;


			

			$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, 'ORDER ID');
			$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, 'APEX SALES PART');
			$objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, 'LAST');
			$objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber, 'GENDER');
			$objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber, 'CONSTRUCTION');
			$objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber, 'SHOE CATEGORY');		
			$objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber, 'OUTSOLE MATERIAL');
			$objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber, 'SOURCE');
			$objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber, 'ARTICLE IMAGE');
			

$rowNumber++;

	//odbc_result_all($r);

	while(odbc_fetch_row($r)){
		

			$order_id=odbc_result($r,"order_id");
			$sl= odbc_result($r,"sl");
			$apex_sales_part= odbc_result($r,"apex_sales_part");
			$gender= odbc_result($r,"gender");
			$last= odbc_result($r,"last");
			$construction= odbc_result($r,"construction");
			$shoe_category= odbc_result($r,"shoe_category");
			$outsole_material= odbc_result($r,"outsole_material");
			$source= odbc_result($r,"source");


		/*$file_name=$apex_sales_part.".jpg";
		$file_path="article_image/".$file_name;
		if(!file_exists($file_path)){

			$url_ILD="http://192.168.8.100/scheduler/article_test.php?token=get_image&apex_sales_part=".$apex_sales_part;
			$content = file_get_contents($url_ILD);


			if( strlen($content)>1){
				$fp = fopen($file_path, "w");
				fwrite($fp, $content);
				fclose($fp);
			}
		}*/

			

			$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, $order_id);
			$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, $apex_sales_part);
			$objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, $last);
			$objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber, $gender);
			$objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber, $construction);
			$objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber, $shoe_category);
	
			$objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber, $outsole_material);
			$objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber, $source);
			
			if(!file_exists('article_image/'.$apex_sales_part.'.jpg'))
			{

				/*$url_ILD="http://192.168.8.100/scheduler/article_test.php?token=get_image&apex_sales_part=".$apex_sales_part;
				$content = file_get_contents($url_ILD);


				if( strlen($content)>1){
					$fp = fopen($file_path, "w");
					fwrite($fp, $content);
					fclose($fp);
				}*/

			}else{

				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setPath('article_image/'.$apex_sales_part.'.jpg');
				$objDrawing->setCoordinates('I'.$rowNumber);
				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				$objDrawing->setWidthAndHeight(148,74);
				$objDrawing->setResizeProportional(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth("20");
				
			}

			$objPHPExcel->getActiveSheet()->getRowDimension($rowNumber)->setRowHeight($heightperrow);


	$rowNumber++;
	}


$objPHPExcel->getActiveSheet()
    ->getStyle( $objPHPExcel->getActiveSheet()->calculateWorksheetDimension() )
    ->getAlignment()
    //->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


    for ($char = 'B'; $char <= 'I'; $char++) {
    $objPHPExcel->getActiveSheet()->getColumnDimension($char)->setAutoSize(true); 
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
ob_end_clean();
	$objWriter->save('php://output');

}