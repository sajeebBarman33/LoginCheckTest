<?php


	require_once 'Classes/PHPExcel.php';
	include "admin/connection.php";

	$condition="";

	$cust_code=$_POST["cust_code"];
	if($cust_code!=""){
		$condition=" ANd  cust_code='$cust_code'";
	}

	$ord_season=$_POST["ord_season"];
	$ord_season_year=$_POST["ord_season_year"];

	$q="SELECT  order_id, cust_name, cust_po_no, po_ref_no, cd_date, shop_order_no, cust_item_no, apex_sales_part, last, upper_leather_1, totalqty, sample_order_no FROM tbl_order WHERE order_status=1  AND ord_season='$ord_season' AND ord_season_year=$ord_season_year $condition ";

	$r=odbc_exec($conn_db, $q);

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
$file_name="Order wise Image ".date("Y M d h i A");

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



//    $objPHPExcel->getActiveSheet()->getStyle($seasS.':'.$seasE)->applyFromArray($style2);
  //  $objPHPExcel->getActiveSheet()->getStyle($seasS.':'.$seasE)->getFont()->setFontSize(18);
			

$rowNumber=$rowNumber+4;


	$heightperrow=60;


			

			$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, 'ORDER ID');
			$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, 'CUSTOMER');
			$objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, 'CUST PO NO');
			$objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber, 'PO REF NO');
			$objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber, 'CD DATE');
			$objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber, 'SHOP ORDER NO');		
			$objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber, 'CUSTOMER ITEM NO');
			$objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber, 'APEX SALES PART');
			$objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber, 'LAST');
			$objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber, 'UPPER LEATHER');
			$objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber, 'TOTAL QTY');
			$objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber, 'SRF NO');
			$objPHPExcel->getActiveSheet()->setCellValue('M'.$rowNumber, 'IMAGE');
			

$rowNumber++;

	//odbc_result_all($r);

//echo '<table>';

	while(odbc_fetch_row($r)){
		


		//$APEX_SALES_PART=odbc_result($r,"article");
		$order_id=odbc_result($r,"order_id");
		$cust_name=odbc_result($r,"cust_name");
		$cust_po_no=odbc_result($r,"cust_po_no");
		$po_ref_no=odbc_result($r,"po_ref_no");
		$cd_date=odbc_result($r,"cd_date");
		$shop_order_no=odbc_result($r,"shop_order_no");
		$cust_item_no=odbc_result($r,"cust_item_no");
		$apex_sales_part=odbc_result($r,"apex_sales_part");
		$last=odbc_result($r,"last");
		$upper_leather_1=odbc_result($r,"upper_leather_1");
		$sample_order_no=odbc_result($r,"sample_order_no");

		$totalqty=round(odbc_result($r,'totalqty'),2);

		/*if(file_exists('article_image/'.$apex_sales_part.'.jpg'))
			{
		echo '<tr>
			<td>'.$shop_order_no.'</td>
			<td>'.$apex_sales_part.'</td>
			<td><img src="article_image/'.$apex_sales_part.'.jpg" style="height:50px;"></td>
		</tr>';
	}*/
		

			//$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, $referance_no);
			//$objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, $last);
			
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, $order_id);
			$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, $cust_name);
			$objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, $cust_po_no);
			$objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber, $po_ref_no);
			$objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber, $cd_date);
			$objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber, $shop_order_no);
	
			$objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber, $cust_item_no);
			$objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber, $apex_sales_part);
			$objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber, $last);

			$objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber, $upper_leather_1);
			$objPHPExcel->getActiveSheet()->setCellValue('K'.$rowNumber, $totalqty);
			$objPHPExcel->getActiveSheet()->setCellValue('L'.$rowNumber, $sample_order_no);
			
			if(file_exists('article_image/'.$apex_sales_part.'.jpg'))
			{
				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setPath('article_image/'.$apex_sales_part.'.jpg');
				$objDrawing->setCoordinates('M'.$rowNumber);
				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				$objDrawing->setWidthAndHeight(148,74);
				$objDrawing->setResizeProportional(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth("20");
				//$objPHPExcel->getActiveSheet()->getStyle($start.':'.$end)->applyFromArray($styleArray);
				
			
		
			}

			$objPHPExcel->getActiveSheet()->getRowDimension($rowNumber)->setRowHeight($heightperrow);
	


	$rowNumber++;
	}

//	echo "</table>";

$objPHPExcel->getActiveSheet()
    ->getStyle( $objPHPExcel->getActiveSheet()->calculateWorksheetDimension() )
    ->getAlignment()
    //->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


    for ($char = 'B'; $char <= 'L'; $char++) {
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

	