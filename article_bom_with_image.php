
<?php
require_once('admin/auth.php');

$conn_db=odbc_connect("ODBC_AFLDB", "sa", "admin@123");

$file_name="article_aw_16_17";

$file_path="";
$rowNumber=5;

require_once 'Classes/PHPExcel.php';

ini_set('display_errors', TRUE);
      ini_set('display_startup_errors', TRUE);
      date_default_timezone_set('Asia/Dhaka');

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


$objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, 'IMAGE');
$objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, 'BOM_NO');
$objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, 'LAST');
$objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber, 'APEX SALES PART');
$objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber, 'SECTION');
$objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber, 'ELEMENT');
$objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber, 'MATERIAL');
$objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber, 'MATERIAL DESC');
$objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber, 'UOM');
$objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber, 'CONSUMPTION');

$rowNumber++;


$sql1="  select 
  apex_sales_part  FroM tbl_order where order_status=1 AND ord_season='AW' and ord_season_year in(16,17)
 group by  apex_sales_part";
$r1=odbc_exec($conn_db, $sql1);
while(odbc_fetch_row($r1)){

$article=odbc_result($r1, "apex_sales_part");

$sql2="
SELECT db.[LEATHER-1]
      ,db.[LEATHER-2]
      ,db.[LEATHER-3]
      ,db.[LEATHER-4]
      ,db.[LEATHER-5]
      ,db.[LEATHER-6]
      ,db.[LEATHER-7]
      ,db.[LINING-1]
      ,db.[LINING-2]
      ,db.[LINING-3] 
      ,db.bom_no
      
      from 
      [view_bom_material_pivot] db
      where (isnull(db.pno,0)<>2) and db.apex_sales_part='$article'
      order by 
      db.[LEATHER-1]
      ,db.[LEATHER-2]
      ,db.[LEATHER-3]
      ,db.[LEATHER-4]
      ,db.[LEATHER-5]
      ,db.[LEATHER-6]
      ,db.[LEATHER-7]
      ,db.[LINING-1]
      ,db.[LINING-2]
      ,db.[LINING-3] 
      ";
$r2=odbc_exec($conn_db, $sql2);

$lea1="";
$lea2="";
$lea3="";
$lea4="";
$lea5="";
$lea6="";
$lea7="";
$lin1="";
$lin2="";
$lin3="";
$i=0;
while (odbc_fetch_row($r2)) {
	$le1=odbc_result($r2, 1);
	$le2=odbc_result($r2, 2);
	$le3=odbc_result($r2, 3);
	$le4=odbc_result($r2, 4);
	$le5=odbc_result($r2, 5);
	$le6=odbc_result($r2, 6);
	$le7=odbc_result($r2, 7);
	$li1=odbc_result($r2, 8);
	$li2=odbc_result($r2, 9);
	$li3=odbc_result($r2, 10);

if($i==1 || (($lea1!=$le1) && ($lea2!=$le2) && ($lea3!=$le3) && ($lea4!=$le4) && ($lea5!=$le5) && ($lea6!=$le6) && ($lea7!=$le7) && ($lin1!=$li1) && ($lin2!=$li2) && ($lin3!=$li3))){


	$bom= odbc_result($r2,'bom_no');

		$sql3="SELECT BOM_NO, last, apex_sales_part, element_section, element, material, materialdesc, uom, quantity from tbl_bom where bom_no='$bom' AND ELEMENT in('LEATHER-1','LEATHER-2','LEATHER-3','LEATHER-4','LEATHER-5','LINING-1','LINING-2','LINING-3')
			ORDER BY ELEMENT;  ";
		$r3=odbc_exec($conn_db, $sql3);
            $rows=0;//odbc_num_rows($r2);

      $part_chk="";
            
		while(odbc_fetch_row($r3)){

            $APEX_SALES_PART=odbc_result($r3, "apex_sales_part");

            $file_path="article_image/".$APEX_SALES_PART.".jpg";

                  if($part_chk!=$APEX_SALES_PART){
                              $start='A'.$rowNumber;
                              $end='A'.($rowNumber+$rows);
                        
                        if(file_exists($file_path))
                        {
                              $objDrawing = new PHPExcel_Worksheet_Drawing();
                              $objDrawing->setPath($file_path);
                              $objDrawing->setCoordinates('A'.$rowNumber);
                              $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
                              $objDrawing->setWidthAndHeight(148,74);
                              $objDrawing->setResizeProportional(true);
                              //$objPHPExcel->getActiveSheet()->mergeCells(cellsToMergeByColsRow(1,1,$rows));
                              $objPHPExcel->getActiveSheet()->mergeCells($start.':'.$end);
                        }
                              $part_chk=$APEX_SALES_PART;
                  }
                  
                 $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, odbc_result($r3, 1));
                  $objPHPExcel->getActiveSheet()->setCellValue('C'.$rowNumber, odbc_result($r3, 2));
                  $objPHPExcel->getActiveSheet()->setCellValue('D'.$rowNumber, odbc_result($r3, 3));
                  $objPHPExcel->getActiveSheet()->setCellValue('E'.$rowNumber, odbc_result($r3, 4));
                  $objPHPExcel->getActiveSheet()->setCellValue('F'.$rowNumber, odbc_result($r3, 5));

                  $objPHPExcel->getActiveSheet()->setCellValue('G'.$rowNumber, odbc_result($r3, 6));
                  $objPHPExcel->getActiveSheet()->setCellValue('H'.$rowNumber, odbc_result($r3, 7));
                  $objPHPExcel->getActiveSheet()->setCellValue('I'.$rowNumber, odbc_result($r3, 8));
                  $objPHPExcel->getActiveSheet()->setCellValue('J'.$rowNumber, round(odbc_result($r3, 9),3));

                  
                  $rowNumber++;
                  /*
			echo '<tr>';
				for($j=1; $j<=8;$j++){
					echo '<td>'.odbc_result($r3, $j).'</td>';
				}	
				echo '<td>'.round(odbc_result($r3, 9),3).'</td>';
			echo '</tr>';*/
		}

$rowNumber++;
}


$lea1=$le1 ; $lea2=$le2 ; $lea3=$le3 ; $lea4=$le4 ; $lea5=$le5 ; $lea6=$le6 ; $lea7=$le7 ; $lin1=$li1 ;$lin2=$li2; $lin3=$li3;
$i++;
}

}

$objPHPExcel->getActiveSheet()
    ->getStyle( $objPHPExcel->getActiveSheet()->calculateWorksheetDimension() )
    ->getAlignment()
    //->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


    for ($char = 'A'; $char <= 'J'; $char++) {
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
ob_end_clean();
      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter->save('php://output');


?>
