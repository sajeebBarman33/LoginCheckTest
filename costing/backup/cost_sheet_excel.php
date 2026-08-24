<?php

	require_once('../admin/auth.php');
	require_once '../admin/connection.php';



	$cost_spec_no=$_GET["cost_spec_no"];
		
	$m=odbc_exec($conn_db, "SELECT * FROM tbl_cost_spec WHERE  cost_spec_no=$cost_spec_no");


	$apex_sales_part=odbc_result($m,"apex_sales_part");
	$last=odbc_result($m,"last");
	$season=odbc_result($m,"season");
	$season_year=odbc_result($m,"season_year");
	$TotalCost=odbc_result($m,"total_cost");

	$dm_cost_usd=odbc_result($m,"dm_cost_usd");
	$dm_cost_eur=odbc_result($m,"dm_cost_eur");
	$dm_cost_per=round(odbc_result($m,"dm_cost_per"),2)."%";
	$reject_percent=odbc_result($m,"reject_percent");
	$reject_usd=odbc_result($m,"reject_usd");
	$reject_eur=odbc_result($m,"reject_eur");
	$reject_per=round(odbc_result($m,"reject_per"),2)."%";
	$development_cost_usd=odbc_result($m,"development_cost_usd");
	$development_cost_eur=odbc_result($m,"development_cost_eur");
	$development_cost_per=round(odbc_result($m,"development_cost_per"),2)."%";
	$overhead_usd=odbc_result($m,"overhead_usd");
	$overhead_eur=odbc_result($m,"overhead_eur");
	$overhead_per=round(odbc_result($m,"overhead_per"),2)."%";
	$total_prod_cost_usd=odbc_result($m,"total_prod_cost_usd");
	$total_prod_cost_eur=odbc_result($m,"total_prod_cost_eur");
	$total_prod_cost_per=round(odbc_result($m,"total_prod_cost_per"),2)."%";
	$margin_percent=odbc_result($m,"margin_percent");
	$margin_usd=odbc_result($m,"margin_usd");
	$margin_eur=odbc_result($m,"margin_eur");
	$margin_per=round(odbc_result($m,"margin_per"),2)."%";
	$net_price_usd=odbc_result($m,"net_price_usd");
	$net_price_eur=odbc_result($m,"net_price_eur");
	$net_price_per=round(odbc_result($m,"net_price_per"),2)."%";
	$royality_percent=odbc_result($m,"royality_percent");
	$royality_usd=odbc_result($m,"royality_usd");
	$royality_eur=odbc_result($m,"royality_eur");
	$royality_per=round(odbc_result($m,"royality_per"),2)."%";
	$ncd_percent=odbc_result($m,"ncd_percent");
	$ncd_usd=odbc_result($m,"ncd_usd");
	$ncd_eur=odbc_result($m,"ncd_eur");
	$ncd_per=round(odbc_result($m,"ncd_per"),2)."%";
	$lc_int_percent=odbc_result($m,"lc_int_percent");
	$lc_int_usd=odbc_result($m,"lc_int_usd");
	$lc_int_eur=odbc_result($m,"lc_int_eur");
	$lc_int_per=round(odbc_result($m,"lc_int_per"),2)."%";
	$price_usd=odbc_result($m,"price_usd");
	$price_eur=odbc_result($m,"price_eur");
	$price_per=round(odbc_result($m,"price_per"),2)."%";


	$forwarding_usd=odbc_result($m,"forwarding_usd");
	$forwarding_eur=odbc_result($m,"forwarding_eur");
	
	$price_with_forwarding_usd=odbc_result($m,"price_with_forwarding_usd");
	$price_with_forwarding_eur=odbc_result($m,"price_with_forwarding_eur");

	




	$sql="SELECT  [sl]
      ,[cost_spec_no]
      ,[apex_sales_part]
      ,[last]
      ,[element_section]
      ,[element]
      ,[material]
      ,[materialdesc]
      ,[quantity]
      ,[uom]
      ,[supplier]
      ,[unit_price]
      ,[shipment_mode]
      ,[landed_cost]
      ,[cost]
      ,[season]
      ,[season_year]
      ,[entry_date]
      ,[user_id]
  FROM  [tbl_cost_spec_dtls] WHERE cost_spec_no=$cost_spec_no
  ORDER BY  [element_section]
      ,sl";

      $sql="SELECT x.*, pg.seq FROM (
      SELECT  c.[cost_spec_no]
      ,c.[apex_sales_part]
      ,c.[last]
      ,c.[element_section]
      ,c.[element]
      ,c.[material]
      ,c.[materialdesc]
      ,c.[quantity]
      ,c.[uom]
      ,c.[supplier]
      ,c.[unit_price]
      ,c.[shipment_mode]
      ,c.[landed_cost]
      ,c.[cost]
      ,c.[season]
      ,c.[season_year]
      ,c.[entry_date]
      ,c.[user_id]
      ,g.element_code
      , case when pfc.material_component is null then  g.cost_comp_group else pfc.material_component end cost_comp_group
  FROM  [tbl_cost_spec_dtls] c
  left outer join view_cost_component_group g on c.element=g.element and c.element_section=g.element_section 
  left outer join tbl_cost_prod_family_comm_material pfc on c.element='common' 
   and c.material=pfc.material and c.element_section=pfc.element_section and pfc.season=c.season and c.season_year=pfc.season_year
   and c.apex_sales_part like (pfc.prod_family_code+'%') 
   
    WHERE c.cost_spec_no=$cost_spec_no
    ) x 
    left outer join tbl_cost_component_group pg on x.cost_comp_group=pg.cost_comp_group
  ORDER BY  
  pg.seq, x.element_code";

  /*  group by c.[cost_spec_no]
      ,c.[apex_sales_part]
      ,c.[last]
      ,c.[element_section]
      ,c.[element]
      ,c.[material]
      ,c.[materialdesc]
      ,c.[quantity]
      ,c.[uom]
      ,c.[supplier]
      ,c.[unit_price]
      ,c.[shipment_mode]
      ,c.[landed_cost]
      ,c.[cost]
      ,c.[season]
      ,c.[season_year]
      ,c.[entry_date]
      ,c.[user_id]
      ,g.seq
      ,g.cost_comp_group
      ,g.element_code
  */


		$rs=odbc_exec($conn_db,$sql);

		$file_name=$apex_sales_part;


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

	$cFields = odbc_num_fields($rs);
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
					        'name'  => 'Verdana'
					    )
				    );
			   
			$cell_no=2;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "APEX FOOTWEAR LIMITED");
			$objPHPExcel->getActiveSheet()->getStyle("A".$cell_no)->applyFromArray($style2);
			$cell_no++;



			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "Season");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $season.$season_year);


			if(file_exists('article_image/'.$apex_sales_part.'.jpg'))
			{

				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setPath('article_image/'.$apex_sales_part.'.jpg');
				$objDrawing->setCoordinates('H'.$cell_no);
				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				$objDrawing->setWidthAndHeight(148,74);
				$objDrawing->setResizeProportional(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("20");
				
			}

			$objPHPExcel->getActiveSheet()->mergeCells("H".($cell_no-1).":H".($cell_no+2));

			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "Article");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $apex_sales_part);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "Last");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $last);
			$cell_no++;



			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "DM COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $dm_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $dm_cost_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $dm_cost_per);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "REJECTION");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $reject_percent);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $reject_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $reject_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $reject_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "DEVELOPMENT COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $development_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $development_cost_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $development_cost_per);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "TOTAL OVERHEAD COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $overhead_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $overhead_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $overhead_per);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "TOTAL EX FAC. PRICE");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $total_prod_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $total_prod_cost_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $total_prod_cost_per);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PROFIT");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $margin_percent);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $margin_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $margin_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $margin_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "NET PRICE FOB");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $net_price_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $net_price_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $net_price_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "COMMISSION");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $royality_percent);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $royality_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $royality_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $royality_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "NCD");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $ncd_percent);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $ncd_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $ncd_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $ncd_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "LC INT.");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $lc_int_percent);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $lc_int_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $lc_int_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $lc_int_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PRICE-FOB - C");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $price_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $price_eur);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, $price_per);

			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "FORWARDING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $forwarding_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $forwarding_eur);
			

			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PRICE WITH FORWARDING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $price_with_forwarding_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, $price_with_forwarding_eur);
			


			$cell_no++;

			
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PART");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "ELEMENT");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, "COMPONENT");
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, "CONS");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, "UNIT");
			$objPHPExcel->getActiveSheet()->SetCellValue("F".$cell_no, "SUPPLIER");
			$objPHPExcel->getActiveSheet()->SetCellValue("G".$cell_no, "UNIT PRICE");
			$objPHPExcel->getActiveSheet()->SetCellValue("H".$cell_no, "COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("I".$cell_no, "PART TOTAL");
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'I'.$cell_no)->applyFromArray($style1);

			$cell_no++;


			$section_list="";
			$section="";
			$section_cost=0;

		   while(odbc_fetch_row($rs))
		   {
		   	if($section=="" || odbc_result($rs, "cost_comp_group")<>$section ){
		   		if($section<>"" && odbc_result($rs, "cost_comp_group")<>$section ){

		   			$section=odbc_result($rs, "cost_comp_group");
					$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section." Total :");
					$objPHPExcel->getActiveSheet()->SetCellValue("I".$cell_no, $section_cost);
					$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'I'.$cell_no)->applyFromArray(
							array(
								'font'=>array(
											'bold'  => true,
										)
							)
						);
					$cell_no++;
		   			$section_cost=0;
		   		}

		   		
				$section=odbc_result($rs, "cost_comp_group");
				$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section);
				$objPHPExcel->getActiveSheet()->getStyle("A".$cell_no)->applyFromArray(
														array(
														'font'  => array(
															        'bold'  => true,
															        'color' => array('rgb' => '000000'),
															        'size'  => 12,
															        'name'  => 'Verdana'
															    )
															)
													);

				$cell_no++;
			}
				
		        $objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, odbc_result($rs,"element"));
		        $objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, odbc_result($rs,"materialdesc"));
		        
		        $objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, round(odbc_result($rs,"quantity"),4));
		        $objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, odbc_result($rs,"uom"));
		        $objPHPExcel->getActiveSheet()->SetCellValue("F".$cell_no, odbc_result($rs,"supplier"));
		        $objPHPExcel->getActiveSheet()->SetCellValue("G".$cell_no, round(odbc_result($rs,"unit_price"),4));
		        $objPHPExcel->getActiveSheet()->SetCellValue("H".$cell_no, round(odbc_result($rs,"cost"),4));

		        $section_cost=$section_cost+round(odbc_result($rs,"cost"),4);
		        
			 $cell_no++;
			 }

			 $section=odbc_result($rs, "cost_comp_group");
					$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section." Total :");
					$objPHPExcel->getActiveSheet()->SetCellValue("I".$cell_no, $section_cost);
					$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'I'.$cell_no)->applyFromArray(
							array(
								'font'=>array(
											'bold'  => true,
										)
							)
						);


				$cell_no++;

	   			$section_cost=0;

	   		/*	for ($char = 'B'; $char <= 'I'; $char++) {
			    $objPHPExcel->getActiveSheet()->getColumnDimension($char)->setAutoSize(true); 
				}*/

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

