<?php  
require_once('../admin/auth.php');
	require_once '../admin/connection.php';
	   
		$pd_date_from =$_REQUEST["pd_date_from"]; 
		$pd_date_to =$_REQUEST["pd_date_to"];
		$cd_date_from =$_REQUEST["cd_date_from"]; 
		$cd_date_to =$_REQUEST["cd_date_to"];
       
       
		$output_file_name="Sample Availability For OM";

		$sql="Select 
		[shop_order_no] as 'Shop Order'
	   ,[Priority] as 'Priority'
	   ,[apex_code] as 'Customer Name'
	   ,[last] as 'Last'
	   ,[apex_sales_part] as 'Sales Part'
	   ,[group_no] as 'Group No'
	   ,[upper_leather_1] as 'Leather 1'
	   ,[totalqty] as 'Order Qty' 
	   ,REPLACE(CONVERT(VARCHAR, [CD_DATE], 6), ' ', '-') as 'Customer Date'
	   ,REPLACE(CONVERT(VARCHAR, [pd_date], 6), ' ', '-') as 'PD_DATE'
	   ,REPLACE(CONVERT(VARCHAR, [pd_proposed_date], 6), ' ', '-') as 'Proposed_PD_Date'
	   ,case when pd_date is null then DATENAME(month, pd_proposed_date)
	    else
	    DATENAME(month, pd_date)
	     end as pd_month
	   ,REPLACE(CONVERT(VARCHAR, [RD_DATE], 6), ' ', '-') as 'RD DATE'
	   ,REPLACE(CONVERT(VARCHAR, [RDA_DATE], 6), ' ', '-') as 'RDA DATE'
	  
	   ,case when [sample_cat_status] != '' then [sample_cat_status]
	   else 'Not Available'
	   end as 'Sample Status (OMS)'
	   ,[sample_order_no] as 'Sample Order'
	   ,[sample_cat] as 'Sample Category'
	   ,[pd] as 'Sample Source'
	   ,REPLACE(CONVERT(VARCHAR, [Sample_delivery_date], 6), ' ', '-') as 'Required Sample Delivery date'
	   ,REPLACE(CONVERT(VARCHAR, [dispatch_date], 6), ' ', '-') as 'Sample Dispatch Date From PD'
	   ,case when approval != '' then approval
	   else 'No'
	   end as 'Sample Approval From Customer'
	   ,[Sample_ETA_DL] as 'Sample ETA '
	   ,[user_id] as 'IB Member'
	   ,[DL_Remarks] as 'Remarks'
		 from view_for_sample_availability  where  (sample_cat_status = 'Not Available' and pd_date between '$pd_date_from' and '$pd_date_to' or pd_proposed_date between '$pd_date_from' and '$pd_date_to' and sample_cat_status = 'Not Available' ) OR cd_date between '$cd_date_from' and '$cd_date_to' and sample_cat_status = 'Not Available'  order by [Customer Name], cd_date"; 
		 
		 

		

		$rs=odbc_exec($conn_db,$sql); 

		export_to_xls($output_file_name,$rs);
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
