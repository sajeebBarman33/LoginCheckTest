<?php  
require_once('../admin/auth.php');
	require_once '../admin/connection.php';
	   
		//include('../admin/connection.php');
$update_from =$_REQUEST['update_from'];
$update_to =$_REQUEST['update_to'];
$change_type = $_REQUEST['change_type'];
// echo $update_from;
// echo '';
// echo $update_to;
$output_file_name='PD_date_change_report';
$date = getdate();


if($change_type=="PD"){
$sql = "select  [order_id]
      ,[cust_name]
	  ,[shop_order_no]
	  ,[po_ref_no]
      ,[apex_sales_part]
      ,[last]
      ,[upper_leather_1]
      ,CONVERT(VARCHAR(20), cast(cd_date as Date ),6) as 'cd_date'
      ,CONVERT(VARCHAR(20), cast(pd_date as Date ),6) as 'pd_date'
      ,CONVERT(VARCHAR(20), cast(rd_date as Date ),6) as 'rd_date'
	 ,CONVERT(VARCHAR(20), cast(rda_date as Date ),6) as 'rda_date'
      ,[totalqty]
	  ,[user_id]
	  from dbo.view_pd_date_change_report where update_date between '$update_from' and '$update_to' ";
$rs = odbc_exec($conn_db,$sql);
}
else{
	$sql = "Select order_id,cust_name,shop_order_no,po_ref_no,apex_sales_part,last,upper_leather_1,
	CONVERT(VARCHAR(20), cast(cd_date as Date ),6) as 'cd_date'
    ,CONVERT(VARCHAR(20), cast(pd_date as Date ),6) as 'pd_date'
    ,CONVERT(VARCHAR(20), cast(rd_date as Date ),6) as 'rd_date'
	,CONVERT(VARCHAR(20), cast(rda_date as Date ),6) as 'rda_date'
	,totalqty
	,rd_remarks
	,user_id
	from tbl_order where rd_sys_update between '$update_from' and '$update_to'";
	$rs = odbc_exec($conn_db,$sql);
}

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
