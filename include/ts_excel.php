<?php  
require_once('../admin/auth.php');
	require_once '../admin/connection.php';
	   
		$pd_date_from =$_REQUEST["pd_date_from"]; 
		$pd_date_to =$_REQUEST["pd_date_to"];
		$cd_date_from =$_REQUEST["cd_date_from"]; 
		$cd_date_to =$_REQUEST["cd_date_to"];
       
		$output_file_name="TS Availability For OM";



		$sql="Select [Shop Order No]
      ,[Priority]
      ,[Customer Name]
      ,[Last]
      ,[Sales Part]
      ,[Group No]
      ,[Leather 1]
      ,[Order Qty]
	  ,REPLACE(CONVERT(VARCHAR, [cd_date], 6), ' ', '-') as 'Customer Date'
      ,REPLACE(CONVERT(VARCHAR, [PD_Date], 6), ' ', '-') as 'PD Date'
      ,REPLACE(CONVERT(VARCHAR, pd_proposed_date, 6), ' ', '-') as 'Proposed PD Date'
	  
	  ,case when PD_Date is null then DATENAME(month, pd_proposed_date)
	     else
	      DATENAME(month,PD_Date)
	    end as pd_month
	  ,REPLACE(CONVERT(VARCHAR, [RD_Date], 6), ' ', '-') as 'RD Date'
	  ,REPLACE(CONVERT(VARCHAR, [RDA_Date], 6), ' ', '-') as 'RDA Date'
      ,[Tech Sheet Status]
      ,[Tech Sheet Remarks]
      ,case when [Sample Status]='Available' then 'Available'
	  when [Sample Status]='Not Available' then 'Not Available'
	  else 'Not Available'
	  End as 'Sample Status'
	  ,REPLACE(CONVERT(VARCHAR, [RDA_Date], 6), ' ', '-') as 'RDA Date'
	  ,REPLACE(CONVERT(VARCHAR, [Sample Dispatch Date From PD], 6), ' ', '-') as 'Sample Dispatch Date From PD'
      ,[Sample Approval From Customer]
	  ,[Sample Cat]
      ,[Sample Source]
      ,[Knife Status]
      ,[Tech Sheet Submission Date from IB]
      ,[Tech Sheet ETA (DL)]
      ,[user_id]
      ,[Remarks]
       from dbo.view_for_techsheet where [Tech Sheet Status]='pending' and  (PD_Date between '$pd_date_from' and '$pd_date_to' OR pd_proposed_date between '$pd_date_from' and '$pd_date_to' ) OR cd_date between '$cd_date_from' and '$cd_date_to' order by [Customer Name],cd_date  ";

		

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
