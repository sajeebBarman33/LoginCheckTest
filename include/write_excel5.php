<?php  
require_once('../admin/auth.php');
	require_once '../admin/connection.php';
	   $size_region = $_REQUEST['size_region'];
     
	
		$output_file_name="OM_Shop_order_Report";


	if($size_region=='EUR'){
	$sql = "select [shop_order_no] as 'Order No'
      ,[cust_code] as 'Customer'
      ,'UNIT1' as 'Coordinator'
      ,currency as 'Currency'
      ,[upper_leather_1] as 'FIle Ref'
      ,'UNIT1' as 'Site'
      ,[cd_date] as 'Wanted Delivery Date'
      , cust_po_no as 'Customer PO Number'
      ,[apex_code] as 'APEX Code'
      ,SO_CODE as 'SO Code'
      ,[cd_date] as 'PO Date'
      ,[apex_sales_part] as 'Sales Part No'
      ,[cust_item_no] as 'Customer Item  No '
      ,price as 'Price/Currancy'
      ,totalqty as 'Sale Qty'
     
      ,[size]
      ,[size_quantity] from dbo.view_unpivot_tbl_eur where size_region='EUR' "	;
      }
       else if ($size_region=='US'){
    	$sql = "select [shop_order_no] as 'Order No'
      ,[cust_code] as 'Customer'
      ,'UNIT1' as 'Coordinator'
      ,currency as 'Currency'
      ,[upper_leather_1] as 'FIle Ref'
      ,'UNIT1' as 'Site'
      ,[cd_date] as 'Wanted Delivery Date'
      , cust_po_no as 'Customer PO Number'
      ,[apex_code] as 'APEX Code'
      ,SO_CODE as 'SO Code'
      ,[cd_date] as 'PO Date'
      ,[apex_sales_part] as 'Sales Part No'
      ,[cust_item_no] as 'Customer Item  No '
      ,price as 'Price/Currancy'
      ,totalqty as 'Sale Qty'
     
      ,[size]
      ,[size_quantity] from dbo.view_unpivot_tbl_us where size_region='US'";

    }
    else {

    	$sql = "select [shop_order_no] as 'Order No'
      ,[cust_code] as 'Customer'
      ,'UNIT1' as 'Coordinator'
      ,currency as 'Currency'
      ,[upper_leather_1] as 'FIle Ref'
      ,'UNIT1' as 'Site'
      ,[cd_date] as 'Wanted Delivery Date'
      , cust_po_no as 'Customer PO Number'
      ,[apex_code] as 'APEX Code'
      ,SO_CODE as 'SO Code'
      ,[cd_date] as 'PO Date'
      ,[apex_sales_part] as 'Sales Part No'
      ,[cust_item_no] as 'Customer Item  No '
      ,price as 'Price/Currancy'
      ,totalqty as 'Sale Qty'
     
      ,[size]
      ,[size_quantity] from dbo.view_unpivot_tbl_jp where size_region='JP' ";
    }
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
