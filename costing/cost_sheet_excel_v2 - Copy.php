<?php

	require_once('../admin/auth.php');
	require_once '../admin/connection.php';



	$cost_spec_no=$_GET["cost_spec_no"];
		
	$m=odbc_exec($conn_db, "SELECT * FROM tbl_cost_spec WHERE  cost_spec_no=$cost_spec_no");


	$apex_sales_part=odbc_result($m,"apex_sales_part");
	$last=odbc_result($m,"last");
	$season=odbc_result($m,"season");
	$season_year=odbc_result($m,"season_year");
	$TotalCost=round(odbc_result($m,"total_cost"),2);

	$dm_cost_usd=round(odbc_result($m,"dm_cost_usd"),2);
	$dm_cost_eur=round(odbc_result($m,"dm_cost_eur"),2);
	$dm_cost_per=round(odbc_result($m,"dm_cost_per"),2)."%";
	$reject_percent=odbc_result($m,"reject_percent");
	$reject_usd=round(odbc_result($m,"reject_usd"),2);
	$reject_eur=round(odbc_result($m,"reject_eur"),2);
	$reject_per=round(odbc_result($m,"reject_per"),2)."%";
	$development_cost_usd=round(odbc_result($m,"development_cost_usd"),2);
	$development_cost_eur=round(odbc_result($m,"development_cost_eur"),2);
	$development_cost_per=round(odbc_result($m,"development_cost_per"),2)."%";
	$overhead_usd=round(odbc_result($m,"overhead_usd"),2);
	$overhead_eur=round(odbc_result($m,"overhead_eur"),2);
	$overhead_per=round(odbc_result($m,"overhead_per"),2)."%";
	$total_prod_cost_usd=round(odbc_result($m,"total_prod_cost_usd"),2);
	$total_prod_cost_eur=round(odbc_result($m,"total_prod_cost_eur"),2);
	$total_prod_cost_per=round(odbc_result($m,"total_prod_cost_per"),2)."%";
	$margin_percent=odbc_result($m,"margin_percent");
	$margin_usd=round(odbc_result($m,"margin_usd"),2);
	$margin_eur=round(odbc_result($m,"margin_eur"),2);
	$margin_per=round(odbc_result($m,"margin_per"),2)."%";
	$net_price_usd=round(odbc_result($m,"net_price_usd"),2);
	$net_price_eur=round(odbc_result($m,"net_price_eur"),2);
	$net_price_per=round(odbc_result($m,"net_price_per"),2)."%";
	$royality_percent=odbc_result($m,"royality_percent");
	$royality_usd=round(odbc_result($m,"royality_usd"),2);
	$royality_eur=round(odbc_result($m,"royality_eur"),2);
	$royality_per=round(odbc_result($m,"royality_per"),2)."%";
	$ncd_percent=odbc_result($m,"ncd_percent");
	$ncd_usd=round(odbc_result($m,"ncd_usd"),2);
	$ncd_eur=round(odbc_result($m,"ncd_eur"),2);
	$ncd_per=round(odbc_result($m,"ncd_per"),2)."%";
	$lc_int_percent=odbc_result($m,"lc_int_percent");
	$lc_int_usd=round(odbc_result($m,"lc_int_usd"),2);
	$lc_int_eur=round(odbc_result($m,"lc_int_eur"),2);
	$lc_int_per=round(odbc_result($m,"lc_int_per"),2)."%";

	$ild_cost_percent=odbc_result($m,"ild_cost_percent");
	$ild_cost_usd=round(odbc_result($m,"ild_cost_usd"),2);
	$ild_cost_eur=round(odbc_result($m,"ild_cost_eur"),2);
	$ild_cost_per=round(odbc_result($m,"ild_cost_per"),2)."%";


	$price_usd=round(odbc_result($m,"price_usd"),2);
	$price_eur=round(odbc_result($m,"price_eur"),2);
	$price_per=round(odbc_result($m,"price_per"),2)."%";


	$forwarding_usd=round(odbc_result($m,"forwarding_usd"),2);
	$forwarding_eur=round(odbc_result($m,"forwarding_eur"),2);
	
	$price_with_forwarding_usd=round(odbc_result($m,"price_with_forwarding_usd"),2);
	$price_with_forwarding_eur=round(odbc_result($m,"price_with_forwarding_eur"),2);

	$user_id=odbc_result($m, "user_id");

	$material_change=odbc_result($m,"material_change");
	$price_change=	odbc_result($m,"price_change");

	$purpose_of_costing=	odbc_result($m,"purpose_of_costing");
	$purpose_note=	odbc_result($m,"purpose_note");
	

	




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

      $sql="SELECT distinct x.*, pg.seq FROM (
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
      ,s.supplier_code
      ,c.[unit_price]
      ,c.[shipment_mode]
      ,c.[landed_cost]
      ,c.[cost]
      ,c.[season]
      ,c.[season_year]
      ,c.[entry_date]
      ,c.[user_id]
      ,isnull(cast(g.element_code as int),4000) element_code
      , case when pfc.material_component is null then  g.cost_comp_group else pfc.material_component end cost_comp_group
  FROM  [tbl_cost_spec_dtls] c
  left outer join view_cost_component_group g on c.element=g.element and c.element_section=g.element_section 
  left outer join tbl_cost_prod_family_comm_material pfc on c.element='common' 
   and c.material=pfc.material and c.element_section=pfc.element_section and pfc.season=c.season and c.season_year=pfc.season_year
   and c.apex_sales_part like (pfc.prod_family_code+'%') 
   left outer join tbl_cost_supplier_material_price s on s.supplier_name=c.supplier and c.material=s.part_no
   
    WHERE c.cost_spec_no=$cost_spec_no
    ) x 
    left outer join tbl_cost_component_group pg on x.cost_comp_group=pg.cost_comp_group
  ORDER BY  
  pg.seq,x.element_code asc";

  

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
					        'size'  => 8,
					       // 'name'  => 'Verdana'
					    )
				    );

		$fontStyle = [
		    'font' => [
		        'size' => 8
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


			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'G'.$cell_no)->applyFromArray(
							array(
								'font'=>array(
											'bold'  => true,
											'size' => 11,
											'name'  => 'Verdana'
										)
							)
						);

			 

			 $image_path = $_SERVER['DOCUMENT_ROOT'] . '/oms/article_image/'.$apex_sales_part.'.jpg';

			
	
			if(file_exists($image_path))
			{
				
				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setPath($image_path);
				$objDrawing->setCoordinates('G'.$cell_no);
				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				$objDrawing->setWidthAndHeight(130,130);
				//$objDrawing->setHeight(140);
				$objDrawing->setResizeProportional(true);
				//$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("20");
				
				
			}

			
/*
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "DM COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "COST [USD]");
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'I'.$cell_no)->applyFromArray($style2);

*/
			$cell_no++;

			$top_info_row=$cell_no;



		
		
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "DIRECT MATERIAL COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $dm_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $dm_cost_per);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "REJECTION");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $reject_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $reject_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "TOOLING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $development_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $development_cost_per);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "TOTAL OVERHEAD COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $overhead_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $overhead_per);

		

			$cell_no++;
			

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "TOTAL EX FAC. PRICE");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $total_prod_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $total_prod_cost_per);
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'C'.$cell_no)->applyFromArray($style2);
			$cell_no++;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PROFIT");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $margin_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $margin_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "NET PRICE FOB");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $net_price_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $net_price_per);
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'C'.$cell_no)->applyFromArray($style2);




			$cell_no++;

			$Tooling_cell=$cell_no;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "COMMISSION");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $royality_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $royality_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "NCD");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $ncd_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $ncd_per);
		/*	$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "LC INT.");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $lc_int_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $lc_int_per);

*/

			

			$cell_no++;



			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "ILD COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $ild_cost_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $ild_cost_per);
			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PRICE FOB WITHOUT FORWARDING");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $price_usd);
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, $price_per);
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'C'.$cell_no)->applyFromArray($style2);

			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "FORWARDING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $forwarding_usd);
			

			$cell_no++;

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PRICE WITH FORWARDING COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, $price_with_forwarding_usd);
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'C'.$cell_no)->applyFromArray($style2);
			

			 $objPHPExcel->getActiveSheet()->getStyle('A2:'.'C'.$cell_no)->applyFromArray($styleBorder);

			$cell_no++;
			$cell_no++;
		

//Tooling Cost 

	$objPHPExcel->getActiveSheet()->SetCellValue("D".$Tooling_cell, "Tools");
	$objPHPExcel->getActiveSheet()->SetCellValue("E".$Tooling_cell, "Quantity");
	$objPHPExcel->getActiveSheet()->SetCellValue("F".$Tooling_cell, "Price");
	$objPHPExcel->getActiveSheet()->SetCellValue("G".$Tooling_cell, "Tool Cost");
	$objPHPExcel->getActiveSheet()->SetCellValue("H".$Tooling_cell, "Amortization");
	$objPHPExcel->getActiveSheet()->SetCellValue("I".$Tooling_cell, "Cost");

	$objPHPExcel->getActiveSheet()->getStyle('D'.$Tooling_cell.':'.'I'.$Tooling_cell)->applyFromArray($style2);

	$t=odbc_exec($conn_db, "SELECT * FROM tbl_cost_tooling_cost WHERE cost_spec_no=$cost_spec_no");
	$t_start=$Tooling_cell;

	while (odbc_fetch_row($t)) {
			$tools=odbc_result($t,"tools");
			$tool_quantity=odbc_result($t,"tool_quantity");
			$tool_price=odbc_result($t,"tool_price");
			$tool_total_cost=odbc_result($t,"tool_total_cost");
			$amortization=odbc_result($t,"amortization");
			$tool_cost=odbc_result($t,"tool_cost");

			$Tooling_cell++;

				$objPHPExcel->getActiveSheet()->SetCellValue("D".$Tooling_cell, $tools);
				$objPHPExcel->getActiveSheet()->SetCellValue("E".$Tooling_cell, $tool_quantity);
				$objPHPExcel->getActiveSheet()->SetCellValue("F".$Tooling_cell, $tool_price);
				$objPHPExcel->getActiveSheet()->SetCellValue("G".$Tooling_cell, $tool_total_cost);
				$objPHPExcel->getActiveSheet()->SetCellValue("H".$Tooling_cell, $amortization);
				$objPHPExcel->getActiveSheet()->SetCellValue("I".$Tooling_cell, $tool_cost);
				


		}
		$Tooling_cell++;
		$objPHPExcel->getActiveSheet()->mergeCells('D'.$Tooling_cell.':H'.$Tooling_cell);
		$objPHPExcel->getActiveSheet()->SetCellValue("D".$Tooling_cell, "Total");
		$objPHPExcel->getActiveSheet()->SetCellValue("I".$Tooling_cell, $development_cost_usd);
		$objPHPExcel->getActiveSheet()->getStyle('D'.$Tooling_cell.':'.'I'.$Tooling_cell)->applyFromArray($style2);
		$objPHPExcel->getActiveSheet()->getStyle('D'.$t_start.':'.'I'.$Tooling_cell)->applyFromArray($styleBorder);




			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Price Season ");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $season.$season_year);

			$top_info_row++;
			
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Apex Sales Part");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $apex_sales_part);
			$top_info_row++;
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Last");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $last);
			
			$top_info_row++;
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Cost Purpose");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $purpose_of_costing);
			$top_info_row++;
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Note");
			$objPHPExcel->getActiveSheet()->mergeCells('E'.$top_info_row.':I'.$top_info_row);
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $purpose_note);
			$top_info_row++;
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Last");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $last);
			
			$top_info_row++;
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$top_info_row, "Material Change");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$top_info_row, $material_change);
			
			
			$objPHPExcel->getActiveSheet()->SetCellValue("F".$top_info_row, "Price Change");
			$objPHPExcel->getActiveSheet()->SetCellValue("G".$top_info_row, $price_change);
	


//Tooling Cost End


			
			//$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "PART");
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, "ELEMENT");
			$objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, "COMPONENT");
			$objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, "CONS");
			$objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, "UNIT");
			$objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, "SUPPLIER");
			$objPHPExcel->getActiveSheet()->SetCellValue("F".$cell_no, "UNIT PRICE");
			$objPHPExcel->getActiveSheet()->SetCellValue("G".$cell_no, "COST");
			$objPHPExcel->getActiveSheet()->SetCellValue("H".$cell_no, "PART TOTAL");
			$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'H'.$cell_no)->applyFromArray($style2);

			 $objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'H'.$cell_no)->applyFromArray($styleBorder);


		






			$cell_no++;


			$section_list="";
			$section="";
			$section_cost=0;


			$user_id="";
			$entry_date="";

		   while(odbc_fetch_row($rs))
		   {
		   	$user_id=odbc_result($rs, "user_id");
		   	$entry_date=odbc_result($rs, "entry_date");

		   	if($section=="" || odbc_result($rs, "cost_comp_group")<>$section ){
		   		if($section<>"" && odbc_result($rs, "cost_comp_group")<>$section ){

		   			//$section=odbc_result($rs, "cost_comp_group");

		   			$objPHPExcel->getActiveSheet()->mergeCells('A'.$cell_no.':G'.$cell_no);

					$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section." Total :");
					$objPHPExcel->getActiveSheet()->getStyle("A".$cell_no)->getAlignment()
    			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

					$objPHPExcel->getActiveSheet()->SetCellValue("H".$cell_no, $section_cost);
					$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'H'.$cell_no)->applyFromArray(
							array(
								'font'=>array(
											'bold'  => true,
										),
								'borders' => array(
								    'allborders' => array(
								      'style' => PHPExcel_Style_Border::BORDER_THIN
								    )
								  )
							)
						);

					$cell_no++;
		   			$section_cost=0;
		   			$section=odbc_result($rs, "cost_comp_group");

		   		}

		   		if(odbc_result($rs,"element")!="COMMON"){
					$section=odbc_result($rs, "cost_comp_group");
					$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section);
					$objPHPExcel->getActiveSheet()->getStyle("A".$cell_no)->applyFromArray(
															array(
															'font'  => array(
																        'bold'  => true,
																        'color' => array('rgb' => '000000'),
																        //'size'  => 12,
																        'name'  => 'Verdana'
																    ),

														'borders' => array(
														    'allborders' => array(
														      'style' => PHPExcel_Style_Border::BORDER_THIN
														    )
														  )
																						)
														);


					$cell_no++;
				}

			}
				
				if(odbc_result($rs,"element")!="COMMON"){
		        $objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, odbc_result($rs,"element"));
		        $objPHPExcel->getActiveSheet()->SetCellValue("B".$cell_no, odbc_result($rs,"material"));
		        
		        $objPHPExcel->getActiveSheet()->SetCellValue("C".$cell_no, round(odbc_result($rs,"quantity"),4));
		        $objPHPExcel->getActiveSheet()->SetCellValue("D".$cell_no, odbc_result($rs,"uom"));
		        $objPHPExcel->getActiveSheet()->SetCellValue("E".$cell_no, odbc_result($rs,"supplier_code"));
		        $objPHPExcel->getActiveSheet()->SetCellValue("F".$cell_no, round(odbc_result($rs,"unit_price"),4));
		        $objPHPExcel->getActiveSheet()->SetCellValue("G".$cell_no, round(odbc_result($rs,"cost"),2));

		        $objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'G'.$cell_no)->applyFromArray($styleBorder);

		        	$cell_no++;
		    	}

		        $section_cost=$section_cost+round(odbc_result($rs,"cost"),2);
		        
			 
			 }

			 $section=odbc_result($rs, "cost_comp_group");
			$objPHPExcel->getActiveSheet()->mergeCells('A'.$cell_no.':G'.$cell_no);

			$objPHPExcel->getActiveSheet()->SetCellValue("A".$cell_no, $section." Total :");
			$objPHPExcel->getActiveSheet()->getStyle("A".$cell_no)->getAlignment()
    			->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

   

					$objPHPExcel->getActiveSheet()->SetCellValue("H".$cell_no, $section_cost);
					$objPHPExcel->getActiveSheet()->getStyle('A'.$cell_no.':'.'H'.$cell_no)->applyFromArray(
							array(
								'font'=>array(
											'bold'  => true,
										),
								'borders' => array(
														    'allborders' => array(
														      'style' => PHPExcel_Style_Border::BORDER_THIN
														    )
														  )
							)
						);


				$cell_no++;

	   			$section_cost=0;
	   			//$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(10); 
	   			$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20); 
	   			$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);

	   			$objPHPExcel->getActiveSheet()->getStyle('B1:I'.$objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true); 

	   			
	   			for ($char = 'C'; $char <= 'I'; $char++) {
			    $objPHPExcel->getActiveSheet()->getColumnDimension($char)->setAutoSize(true); 
				}

/*$workbook->getActiveSheet()
    ->getStyle("A1:I")
    ->applyFromArray($fontStyle);*/
	   		
	   		$objPHPExcel->getActiveSheet()->getStyle('A1:I'.$cell_no)->applyFromArray($fontStyle);


    		//$objPHPExcel->getActiveSheet()->getHeaderFooter()->setDifferentOddEven(false);

	   		$objPHPExcel->getActiveSheet()->getHeaderFooter()
    		->setOddHeader('&C&H&25 Apex Footwear Limited');
			$objPHPExcel->getActiveSheet()->getHeaderFooter()
			->setOddFooter('Costing By ' .$user_id.'  '.$entry_date.'  Page &P / &N ');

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

