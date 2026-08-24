<?php

	require_once('../admin/auth.php');
	require_once '../admin/connection.php';

	$season=$_POST['season'];
	$season_year=$_POST['season_year'];

	$cost='cost';

	$price_from="Cost Summary Material Price";

	if(isset($_POST["price_src"])){
		if($_POST["price_src"]=="material"){
			$cost='m_unit_price_cost';
			$price_from='Material Price List';
		}
	}
	
	$condition="";

	$last=$_POST['last'];
	if($last!="")
		$condition.=" AND m.last='$last'";

	$article=$_POST['article'];
	if($article!="")
		$condition.=" AND m.apex_sales_part='$article'";



	$q="SELECT * FROM tbl_cost_season_basic WHERE season='$season' AND season_year=$season_year";
	$b=odbc_exec($conn_db, $q);

	$reject_percent=round(odbc_result($b,"reject_percent"),3);
	$royality_percent=round(odbc_result($b,"royality_percent"),3);
	$ncd_percent=round(odbc_result($b,"ncd_percent"),3);
	$lc_int_percent=round(odbc_result($b,"lc_int_percent"),3);
	$development_cost=round(odbc_result($b,"development_cost"),3);

$development_cost=0.35;

	$forwarding_cost=round(odbc_result($b,"forwarding_cost"),3);
	$conversion_factor=round(odbc_result($b,"conversion_factor"),3);
	$overhead_cost=round(odbc_result($b,"overhead_cost"),3);
	$margin_percent=round(odbc_result($b,"margin_percent"),3);
	$ild_cost_percent=round(odbc_result($b,"ild_cost_percent"),3);
	$INSOLE_OTHER_COST=round(odbc_result($b,"INSOLE_OTHER_COST"),3);
	$COMMON_COST=round(odbc_result($b,"COMMON_COST"),3);
	$PACKING_COST=round(odbc_result($b,"PACKING_COST"),3);




 $query="SELECT   [id] ,[collection] ,customer,[last] ,[apex_sales_part] ,[cost_group],[season] ,[season_year] ,[user_id] ,[entry_date],
  sum([ACCESSORY COMPONENT]) [ACCESSORY COMPONENT],
sum([COMMON MATERIAL COMPONENT]) [COMMON MATERIAL COMPONENT],
sum([LINING & SOCK MATERIAL]) [LINING & SOCK MATERIAL],
sum([OUTSOLE]) [OUTSOLE],
sum([UPPER MATERIAL]) [UPPER MATERIAL]

   from 
  (SELECT m.[id] ,m.[collection], m.customer ,m.[last] ,m.[apex_sales_part] ,m.[cost_group] ,sum(m.[cost]) cost ,m.[season] ,m.[season_year] ,m.[user_id] ,m.[entry_date] , g.[element_group],[element_group_sl], sum(m.[CON]*isnull(p.unit_price,0)) m_unit_price_cost
 
   from dbo.tbl_cost_group_1_2_material m left outer join tbl_cost_element_group_1 g on m.element=g.element left outer join tbl_cost_supplier_material_price p on m.season=p.season and m.season_year=p.season_year and m.material=p.part_no 
  WHERE m.season='$season' AND m.season_year=$season_year   $condition
  group by m.[id] ,m.[collection] ,m.customer,m.[last] ,m.[apex_sales_part] ,m.[cost_group] ,m.[season] ,m.[season_year] ,m.[user_id] ,m.[entry_date] , g.[element_group],[element_group_sl] ,m.element) g1
  
  PIVOT(
    sum($cost) 
    FOR element_group IN (
        [ACCESSORY COMPONENT],
[COMMON MATERIAL COMPONENT],
[LINING & SOCK MATERIAL],
[OUTSOLE],
[UPPER MATERIAL]
)
) AS pivot_table
GROUP BY [id] ,[collection] ,customer,[last] ,[apex_sales_part] ,[cost_group],[season] ,[season_year] ,[user_id] ,[entry_date];
  ";

$r=odbc_exec($conn_db, $query);



 //require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
require_once '../Classes/PHPExcel.php';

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

	
		$style1 = array(
				       'alignment' => array(
				            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				            
				        ),
				        'font'  => array(
					        'bold'  => true,
					        'color' => array('rgb' => '000000'),
					        //'size'  => 12,
					        'name'  => 'Verdana'
					    )
				    );
		$style2 = array(
				       /* 'alignment' => array(
				            //'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
				        ),*/
				        'font'  => array(
					        'bold'  => true,
					        'color' => array('rgb' => '000000'),
					       // 'size'  => 13,
					       // 'name'  => 'Verdana'
					    )
				    );

		$fontStyle = [
    'font' => [
        'size' => 12
    ]
];


	$styleBorder = array(
	  'borders' => array(
	    'allborders' => array(
	      'style' => PHPExcel_Style_Border::BORDER_THIN
	    )
	  )
	);

$cell_no=1;



			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$cell_no, "SEASON");
			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$cell_no, $season.$season_year);


$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$cell_no, "Price Source");
			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$cell_no, $price_from);
			

$cell_no++;
$cell_no++;
			
			
			$objPHPExcel->getActiveSheet()->SetCellValue('A'.$cell_no, "SL");
			$objPHPExcel->getActiveSheet()->SetCellValue('B'.$cell_no, "COLLECTION");
			$objPHPExcel->getActiveSheet()->SetCellValue('C'.$cell_no, "CUSTOMER");
			$objPHPExcel->getActiveSheet()->SetCellValue('D'.$cell_no, "LAST");
			$objPHPExcel->getActiveSheet()->SetCellValue('E'.$cell_no, "ARTICLE");
			$objPHPExcel->getActiveSheet()->SetCellValue('F'.$cell_no, "GENDER");
			$objPHPExcel->getActiveSheet()->SetCellValue('G'.$cell_no, "OUTSOLE");
			$objPHPExcel->getActiveSheet()->SetCellValue('H'.$cell_no, "OUTSOLE PRICE");
			$objPHPExcel->getActiveSheet()->SetCellValue('I'.$cell_no, "UPPER MATERIAL COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('J'.$cell_no, "LINING & SOCK MATERIAL COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('K'.$cell_no, "COMMON MATERIAL COMPONENT COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('L'.$cell_no, "ACCESSORY COMPONENT COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('M'.$cell_no, "INSOLE OTHER COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('N'.$cell_no, "COMMON COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('O'.$cell_no, "PACKING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('P'.$cell_no, "GROSS MATERIAL COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('Q'.$cell_no, "4% REJECTION");
			$objPHPExcel->getActiveSheet()->SetCellValue('R'.$cell_no, "TOTAL MATERIAL COST AFTER REJECTION %");
			$objPHPExcel->getActiveSheet()->SetCellValue('S'.$cell_no, "OVERHEAD");
			$objPHPExcel->getActiveSheet()->SetCellValue('T'.$cell_no, "DEVELOPMENT COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('U'.$cell_no, "FORWARDING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue('V'.$cell_no, "TOTAL COST IN USD");


			$spec_id="";
			while (odbc_fetch_row($r)) {

				$id=odbc_result($r,"id");
				$collection=odbc_result($r,"collection");
				$customer=odbc_result($r,"customer");
				$last=odbc_result($r,"last");
				$apex_sales_part=odbc_result($r,"apex_sales_part");
				$cost_group=odbc_result($r,"cost_group");
				$season=odbc_result($r,"season");
				$season_year=odbc_result($r,"season_year");
				$user_id=odbc_result($r,"user_id");
				$entry_date=odbc_result($r,"entry_date");

				$acc=round(odbc_result($r,"ACCESSORY COMPONENT"),2);
				$comm=round(odbc_result($r,"COMMON MATERIAL COMPONENT"),2);
				$Lining=round(odbc_result($r,"LINING & SOCK MATERIAL"),2);
				$outsole=round(odbc_result($r,"OUTSOLE"),2);
				$upper=round(odbc_result($r,"UPPER MATERIAL"),2);
				$m=odbc_exec($conn_db, "SELECT material FROM  tbl_cost_group_1_2_material WHERE id=$id AND element='OUTSOLE'");

				$outsole_material= odbc_result($m,"material");

				$gross_material_cost=$acc+$comm+$Lining+$outsole+$upper+$INSOLE_OTHER_COST+$COMMON_COST+$PACKING_COST;

				$rejection=($gross_material_cost*$reject_percent)/100;

				$after_reject=$gross_material_cost+$rejection;

				$total_cost=$after_reject+$overhead_cost+$development_cost+$forwarding_cost;


				//Material in Line
				$dq="  SELECT distinct sl, element, MATERIAL FROM dbo.tbl_cost_group_1_2_material
  WHERE ELEMENT IN(
 'LEATHER1','LEATHER2','LEATHER3','LEATHER4','LEATHER5','LINING 1','LINING 2','SOCKS MATERIAL'
 ) AND ID=$id and season='$season' AND season_year=$season_year order by sl";
				$m_dtls="";
				$d=odbc_exec($conn_db, $dq);

				while (odbc_fetch_row($d)) {
					$m_dtls.= odbc_result($d, "element")."# ".odbc_result($d, "MATERIAL")." ,";
				}

				$dtls=rtrim($m_dtls,",");


					if($id!=$spec_id){
						$cell_no++;
					}


					$objPHPExcel->getActiveSheet()->SetCellValue('A'.$cell_no, $id);
					$objPHPExcel->getActiveSheet()->SetCellValue('B'.$cell_no, $collection);
					$objPHPExcel->getActiveSheet()->SetCellValue('C'.$cell_no, $customer);
					$objPHPExcel->getActiveSheet()->SetCellValue('D'.$cell_no, $last);
					$objPHPExcel->getActiveSheet()->SetCellValue('E'.$cell_no, $apex_sales_part);
					$objPHPExcel->getActiveSheet()->SetCellValue('F'.$cell_no, $cost_group);
					$objPHPExcel->getActiveSheet()->SetCellValue('G'.$cell_no, $outsole_material);
					$objPHPExcel->getActiveSheet()->SetCellValue('H'.$cell_no, $outsole);
					$objPHPExcel->getActiveSheet()->SetCellValue('I'.$cell_no, $upper);
					$objPHPExcel->getActiveSheet()->SetCellValue('J'.$cell_no, $Lining);
					$objPHPExcel->getActiveSheet()->SetCellValue('K'.$cell_no, $comm);
					$objPHPExcel->getActiveSheet()->SetCellValue('L'.$cell_no, $acc);
					$objPHPExcel->getActiveSheet()->SetCellValue('M'.$cell_no, $INSOLE_OTHER_COST);
					$objPHPExcel->getActiveSheet()->SetCellValue('N'.$cell_no, $COMMON_COST);
					$objPHPExcel->getActiveSheet()->SetCellValue('O'.$cell_no, $PACKING_COST);
					$objPHPExcel->getActiveSheet()->SetCellValue('P'.$cell_no, $gross_material_cost);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q'.$cell_no, $rejection);
					$objPHPExcel->getActiveSheet()->SetCellValue('R'.$cell_no, $after_reject);
					$objPHPExcel->getActiveSheet()->SetCellValue('S'.$cell_no, $overhead_cost);
					$objPHPExcel->getActiveSheet()->SetCellValue('T'.$cell_no, $development_cost);
					$objPHPExcel->getActiveSheet()->SetCellValue('U'.$cell_no, $forwarding_cost);
					$objPHPExcel->getActiveSheet()->SetCellValue('V'.$cell_no, $total_cost);
					$objPHPExcel->getActiveSheet()->SetCellValue('W'.$cell_no, $dtls);

					 $image_path = $_SERVER['DOCUMENT_ROOT'] . '/oms/article_image/'.$apex_sales_part.'.jpg';



			
	
					if(file_exists($image_path))
					{

						
						$objDrawing = new PHPExcel_Worksheet_Drawing();
						$objDrawing->setPath($image_path);
						$objDrawing->setCoordinates('X'.$cell_no);
						$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
						$objDrawing->setWidthAndHeight(148,174);
						$objDrawing->setResizeProportional(true);

						//$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("20");

						$objPHPExcel->getActiveSheet()->getRowDimension($cell_no)->setRowHeight("90");
						
						
					}


					

						
						$spec_id=$id;
				}




			//$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'I'.$cell_no)->applyFromArray($style2);

			// $objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'I'.$cell_no)->applyFromArray($styleBorder);

			$cell_no++;


			$section_list="";
			$section="";
			$section_cost=0;


			$user_id="";
			$entry_date="";

		  
		/*	$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section." Total :");
			$objPHPExcel->getActiveSheet()->getStyle("A".$cell_no)->getAlignment()
    			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

   

					$objPHPExcel->getActiveSheet()->SetCellValue("I".$cell_no, $section_cost);
					
				$cell_no++;

	   			$section_cost=0;
	   			
	   			$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(20); 
	   			$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
	   			$objPHPExcel->getActiveSheet()->getStyle('B1:I'.$objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 

	   			$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
	   			
	   			for ($char = 'G'; $char <= 'I'; $char++) {
			    $objPHPExcel->getActiveSheet()->getColumnDimension($char)->setAutoSize(true); 
				}*/


	   		
	   		//$objPHPExcel->getActiveSheet()->getStyle('A1:I'.$cell_no)->applyFromArray($fontStyle);


    		//$objPHPExcel->getActiveSheet()->getHeaderFooter()->setDifferentOddEven(false);
/*
	   		$objPHPExcel->getActiveSheet()->getHeaderFooter()
    		->setOddHeader('&C&H&25 Apex Footwear Limited');
			$objPHPExcel->getActiveSheet()->getHeaderFooter()
			->setOddFooter('Costing By ' .$user_id.'  '.$entry_date.'  Page &P / &N ');*/


			for ($char = 'A'; $char <= 'X'; $char++) {
			    $objPHPExcel->getActiveSheet()->getColumnDimension($char)->setAutoSize(true); 
				}



			$file_name="SUMMARY G1_2";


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

