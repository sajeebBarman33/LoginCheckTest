<?php  
require_once('../admin/auth.php');
	require_once '../admin/connection.php';
	// $im_status =$_REQUEST["im_status"];
   //      $cd_date_from =$_REQUEST["cd_date_from"];
	// 	$cd_date_to =$_REQUEST["cd_date_to"];
	// 	$pd_date_from =$_REQUEST["pd_date_from"]; 
	// 	$pd_date_to =$_REQUEST["pd_date_to"];
   //      $ord_sea_year = $_REQUEST['ord_sea_year'];
	// 	$ord_sea_years = implode(",",$ord_sea_year);
		 
	// 	  $parts = explode(',', $ord_sea_years);
   //      // Add single quotes around each part
   //       $quotedParts = array_map(function($part) {
	// 		return "'" . trim($part) . "'";
	// 	}, $parts);
   //      // Join the quoted parts back into a string with commas
   //      $result = implode(', ', $quotedParts);
   //      $date = date("d-M-Y H-i-s");

    $im_status =$_REQUEST["im_status"];
         $cd_date_from =$_REQUEST["cd_date_from"];
	 	$cd_date_to =$_REQUEST["cd_date_to"];
	 	$pd_date_from =$_REQUEST["pd_date_from"]; 
	 	$pd_date_to =$_REQUEST["pd_date_to"];
      $ord_sea_year = $_REQUEST['ord_sea_year'];
	 	$ord_sea_years = implode(",",$ord_sea_year);
		 
	 	  $parts = explode(',', $ord_sea_years);
         // Add single quotes around each part
          $quotedParts = array_map(function($part) {
	 		return "'" . trim($part) . "'";
	 	}, $parts);
   //      // Join the quoted parts back into a string with commas
         $result = implode(', ', $quotedParts);
         $date = date("d-M-Y H-i-s");

         $condition ="";
         if(!empty($cd_date_from) && !(empty($cd_date_to))){
          $condition .= "and cd_date between '$cd_date_from' and '$cd_date_to'"; 
      }

      if(!empty($pd_date_from) && !(empty($pd_date_to))){
          $condition .= "and pd_date between '$pd_date_from' and '$pd_date_to'"; 
      }

      if(!empty($ord_sea_year) ){
         
          $condition .= " and ord_season+convert(varchar(10),ord_season_year) in ($result)"; 
      }
		$pre_output_file_name="Master_Excel";
		$output_file_name =$pre_output_file_name."_".$date;
		if ($im_status <>'RELEASED' && $im_status<>'ALL'){
		$sql="SELECT  [order_id]
      ,[shop_order_no]
      ,[Priority]
      ,[MDL_PO]
      ,[cust_name]
      ,[apex_code]
      ,[cust_code]
      ,[cust_po_no]
      ,[cust_item_no]
      ,REPLACE(CONVERT(VARCHAR, [Order_Released_Date], 6), ' ', '-') as 'Order Released Date'
      ,REPLACE(CONVERT(VARCHAR, [cd_date], 6), ' ', '-') as 'cd_date'
      ,[cd_month]
      ,REPLACE(CONVERT(VARCHAR, [pd_date], 6), ' ', '-') as 'pd_date'
      ,REPLACE(CONVERT(VARCHAR, [pd_proposed_date], 6), ' ', '-') as 'PD_Proposed_Date'
      ,[pd_month]
      ,REPLACE(CONVERT(VARCHAR, [rd_date], 6), ' ', '-') as 'rd_date'
      ,REPLACE(CONVERT(VARCHAR, [rda_date], 6), ' ', '-') as 'rda_date'
      ,[last]
      ,[apex_sales_part]
      ,[group_no]
      ,[Leather 1]
      ,[Leather 2]
      ,[Leather 3]
      ,[Leather 4]
      ,[Leather 5]
      ,[lining]
      ,[outsole_article]
      ,[Import_sole]
      ,[totalqty]
      ,[Size_Range]
      ,[size_region]
	  ,[1/23/15]
      ,[2/24/16]
	  ,[3/25/17]
      ,[3.5/26/18]
	  ,[4/27/19]
      ,[4.5/28/20]
      ,[5/29/21]
      ,[5.5/30/21.5]
      ,[6/31/22]
      ,[6.5/32/22.5]
      ,[7/33/23]
      ,[7.5/34/23.5]
      ,[8/35/24]
      ,[8.5/36/24.5]
      ,[9/37/25]
      ,[9.5/38/25.5]
      ,[10/39/26]
      ,[10.5/40/26.5]
      ,[11/41/27]
      ,[11.5/42/27.5]
      ,[12/43/28]
      ,[13/44/28.5]
      ,[14/45]
      ,[15/46]
      ,[16/47]
      ,[17/48]
      ,[currency]
      ,[price]
      ,[IB_Member]
	  , case when [Qc code] like '%E%' then ''''+[Qc code] else [Qc code] end [Qc code]
      
      ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
	  ,[Perforation]
      ,[Shoe category]
      ,[Construction_category]
      ,[Shipment_quantity]
      ,REPLACE(CONVERT(VARCHAR, [Shipment_date], 6), ' ', '-') as 'Shipment_date'
      ,[ord_season]
      ,[ord_season_year]
	  ,im_status
	  ,[Tech Sheet Status]
	  ,[SpecSheetStatus]
      ,[Sample_cat_status]
	  ,[sample_order_no]
	  ,[sample_cat]
	  ,[approval]
	  
	  ,[lining2]
	  ,[socks]
	  ,[knife_status]
	  ,[delay_remarks]
	  ,[rd_remarks]
  FROM [AFLDB].[dbo].[view_im_order_with_sample_excel]
 

 where  im_status='PLANNED' and $condition Order By order_id asc";
		}
		
		else if($im_status =='RELEASED'){
		$sql="SELECT  [order_id]
      ,[shop_order_no]
      ,[Priority]
      ,[MDL_PO]
      ,[cust_name]
      ,[apex_code]
      ,[cust_code]
      ,[cust_po_no]
      ,[cust_item_no]
      ,REPLACE(CONVERT(VARCHAR, [Order_Released_Date], 6), ' ', '-') as 'Order Released Date'
      ,REPLACE(CONVERT(VARCHAR, [cd_date], 6), ' ', '-') as 'cd_date'
      ,[cd_month]
      ,REPLACE(CONVERT(VARCHAR, [pd_date], 6), ' ', '-') as 'pd_date'
      ,REPLACE(CONVERT(VARCHAR, [pd_proposed_date], 6), ' ', '-') as 'PD_Proposed_Date'
      ,[pd_month]
	 
      ,REPLACE(CONVERT(VARCHAR, [rd_date], 6), ' ', '-') as 'rd_date'
      ,REPLACE(CONVERT(VARCHAR, [rda_date], 6), ' ', '-') as 'rda_date'
      ,[last]
      ,[apex_sales_part]
      ,[group_no]
      ,[Leather 1]
      ,[Leather 2]
      ,[Leather 3]
      ,[Leather 4]
      ,[Leather 5]
      ,[lining]
      ,[outsole_article]
      ,[Import_sole]
      ,[totalqty]
      ,[Size_Range]
      ,[size_region]
	  ,[1/23/15]
      ,[2/24/16]
	  ,[3/25/17]
      ,[3.5/26/18]
	  ,[4/27/19]
      ,[4.5/28/20]
      ,[5/29/21]
      ,[5.5/30/21.5]
      ,[6/31/22]
      ,[6.5/32/22.5]
      ,[7/33/23]
      ,[7.5/34/23.5]
      ,[8/35/24]
      ,[8.5/36/24.5]
      ,[9/37/25]
      ,[9.5/38/25.5]
      ,[10/39/26]
      ,[10.5/40/26.5]
      ,[11/41/27]
      ,[11.5/42/27.5]
      ,[12/43/28]
      ,[13/44/28.5]
      ,[14/45]
      ,[15/46]
      ,[16/47]
      ,[17/48]
      ,[currency]
      ,[price]
      ,[IB_Member]
	  , case when [Qc code] like '%E%' then ''''+[Qc code] else [Qc code] end [Qc code]
      
      ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
	  ,[Perforation]
      ,[Shoe category]
      ,[Construction_category]
      ,[Shipment_quantity]
      ,REPLACE(CONVERT(VARCHAR, [Shipment_date], 6), ' ', '-') as 'Shipment_date'
      ,[ord_season]
      ,[ord_season_year]
	  ,im_status
	  ,[Tech Sheet Status]
	  ,[SpecSheetStatus]
      ,[Sample_cat_status]
	  ,[sample_order_no]
	  ,[sample_cat]
	  ,[approval]
	  
	  ,[lining2]
	  ,[socks]
	  ,[knife_status]
	  ,[delay_remarks]
	  ,[rd_remarks]
  FROM [AFLDB].[dbo].[view_im_order_with_sample_excel]
  where order_id !='' and im_status like'$im_status%' $condition and  Order By order_id asc";
  //where (cd_date between '$cd_date_from'  and '$cd_date_to' and im_status like'$im_status%') OR (pd_date between '$pd_date_from' and '$pd_date_to' and im_status like'$im_status%') OR (ord_season+convert(varchar(10),ord_season_year) in ($result) and im_status like'$im_status%') Order By order_id asc";
		}
		
		else if ($im_status=='ALL'){
			$sql="SELECT  [order_id]
      ,[shop_order_no]
      ,[Priority]
      ,[MDL_PO]
      ,[cust_name]
      ,[apex_code]
      ,[cust_code]
      ,[cust_po_no]
      ,[cust_item_no]
	  ,REPLACE(CONVERT(VARCHAR, [Order_Released_Date], 6), ' ', '-') as 'Order Released Date'
      ,REPLACE(CONVERT(VARCHAR, [cd_date], 6), ' ', '-') as 'cd_date'
      ,[cd_month]
	  ,REPLACE(CONVERT(VARCHAR, [pd_date], 6), ' ', '-') as 'pd_date'
      ,REPLACE(CONVERT(VARCHAR, [pd_proposed_date], 6), ' ', '-') as 'PD_Proposed_Date'
      ,[pd_month]
	  ,REPLACE(CONVERT(VARCHAR, [rd_date], 6), ' ', '-') as 'rd_date'
      ,REPLACE(CONVERT(VARCHAR, [rda_date], 6), ' ', '-') as 'rda_date'
      ,[last]
      ,[apex_sales_part]
      ,[group_no]
      ,[Leather 1]
      ,[Leather 2]
      ,[Leather 3]
      ,[Leather 4]
      ,[Leather 5]
      ,[lining]
      ,[outsole_article]
      ,[Import_sole]
      ,[totalqty]
      ,[Size_Range]
      ,[size_region]
	  ,[1/23/15]
      ,[2/24/16]
	  ,[3/25/17]
      ,[3.5/26/18]
	  ,[4/27/19]
      ,[4.5/28/20]
      ,[5/29/21]
      ,[5.5/30/21.5]
      ,[6/31/22]
      ,[6.5/32/22.5]
      ,[7/33/23]
      ,[7.5/34/23.5]
      ,[8/35/24]
      ,[8.5/36/24.5]
      ,[9/37/25]
      ,[9.5/38/25.5]
      ,[10/39/26]
      ,[10.5/40/26.5]
      ,[11/41/27]
      ,[11.5/42/27.5]
      ,[12/43/28]
      ,[13/44/28.5]
      ,[14/45]
      ,[15/46]
      ,[16/47]
      ,[17/48]
      ,[currency]
      ,[price]
      ,[IB_Member]
	  , case when [Qc code] like '%E%' then ''''+[Qc code] else [Qc code] end [Qc code]
      ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
	  ,[Perforation]
      ,[Shoe category]
      ,[Construction_category]
      ,[Shipment_quantity]
	  ,REPLACE(CONVERT(VARCHAR, [Shipment_date], 6), ' ', '-') as 'Shipment_date'
      ,[ord_season]
      ,[ord_season_year]
	  ,im_status
	  ,[Tech Sheet Status]
	  ,[SpecSheetStatus]
      ,[Sample_cat_status]	  
	  ,[sample_order_no]
	  ,[sample_cat]
	  ,[approval]
	  ,[lining2]
	  ,[socks]
	  ,[knife_status]
	  ,[delay_remarks]
	  ,[rd_remarks]
  FROM [AFLDB].[dbo].[view_im_order_with_sample_excel]
 
	where order_id !='' $condition order by order_id ";		
		}
		

		$rs=odbc_exec($conn_db,$sql);

	//	export_to_xls($output_file_name,$rs);
   echo $sql;
	return $sql;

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
