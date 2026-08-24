<?php  
require_once('../admin/auth.php');
	require_once '../admin/connection.php';
	   
		$pd_date_from =$_REQUEST["pd_date_from"]; 
		$pd_date_to =$_REQUEST["pd_date_to"];
		$cd_date_from =$_REQUEST["cd_date_from"]; 
		$cd_date_to =$_REQUEST["cd_date_to"];
       
		$output_file_name="Label Unavailability For OM";



	/*	$sql="Select [Shop Order No]
      ,[Priority]
      ,[Customer Name]
      ,[Last]
      ,[Sales Part]
      ,[Group No]
      ,[Leather 1]
      ,[Order Qty]
      ,CONVERT(VARCHAR(20), cast([Customer Date] as date),6) as 'Customer Date'
      ,CONVERT(VARCHAR(20), cast([PD_Date] as date),6) as 'PD Date'
	   ,CONVERT(VARCHAR(20), cast([RD_Date] as date),6) as 'RD Date'
      ,[Tech Sheet Status]
      ,[Tech Sheet Remarks]
      ,[Sample Status]
      ,CONVERT(VARCHAR(20), cast([Sample Dispatch Date From PD] as date),6) as 'Sample Dispatch Date From PD'
      ,[Sample Approval From Customer]
      ,[Sample Source]
      ,[Knife Status]
      ,[Tech Sheet Submission Date from IB]
      ,[Tech Sheet ETA (DL)]
      ,[user_id]
      ,[Remarks]
       from dbo.view_for_techsheet where [Tech Sheet Status]='pending' and  PD_Date between '$pd_date_from' and '$pd_date_to'  ";   */
	   
	 /*  $sql = " SELECT [Shop Order],
[Priority],
[Customer name],
[Last],
[Apex Sales Part],
[Group],
[Leather 1],
[Quantity],
CONVERT(VARCHAR(20), cast([Customer Date] as date),6) as 'Customer Date',
CONVERT(VARCHAR(20), cast([PD Date] as date),6) as 'PD Date',
CONVERT(VARCHAR(20), cast([RD Date] as date),6) as 'RD Date',
CONVERT(VARCHAR(20), cast([RDA Date] as date),6) as 'RDA Date',
[Box Label],
[Master Box] as 'Master Carton Label',
CONVERT(VARCHAR(20), cast([Label ETA] as date),6) as 'Label ETA',
[Label Remarks],
[IB Member],
[Remarks]

                    FROM 
					
					
					(
							SELECT (s.shop_order_no) AS 'Shop Order'
								,(s.Priority) AS 'Priority'
								,(s.cust_name) AS 'Customer name'
								,(s.last) AS 'Last'
								,(s.apex_sales_part) AS 'Apex Sales Part'
								,(s.group_no) AS 'Group'
								,(s.upper_leather_1) AS 'Leather 1'
								,(s.totalqty) AS 'Quantity'
								,(s.cd_date ) AS 'Customer Date'
								,(s.pd_date) AS 'PD Date'
								,(s.rd_date) AS 'RD Date'
								,(s.rda_date) AS 'RDA Date'
								
								,case when t.SHOE_BOX_BARCODE_LABEL ='Received' then 'Received'
								when t.SHOE_BOX_BARCODE_LABEL='Not Ordered Yet' then 'Not Received'
								else 'Not Received'
								end as 'Box Label'
								,case when t.MASTER_CARTOON_BARCODE_LABEL ='Received' then 'Received'
							
								when t.MASTER_CARTOON_BARCODE_LABEL ='Not Required' then 'Received'
								when t.MASTER_CARTOON_BARCODE_LABEL ='Not Ordered Yet' then 'Not Available' 
								when t.MASTER_CARTOON_BARCODE_LABEL ='Pipe Line' then 'Not Available' 
								
								else 'Not Available'
								end AS 'Master Box'
								,(r.LABELS_ETA) AS 'Label ETA'
								,(r.LABEL_REMARKS) AS 'Label Remarks'
								,(s.user_id) AS 'IB Member'
								,(r.IB_REMARKS) AS 'Remarks'
							FROM view_im_order_with_sample s
							LEFT JOIN tbl_order_ib_recomendation r ON s.shop_order_no = r.SHOP_ORDER_NO
							LEFT JOIN IFS_MASTER_CARTON_INFO t ON s.shop_order_no = t.ORDER_NO
							WHERE (t.SHOE_BOX_BARCODE_LABEL != t.MASTER_CARTOON_BARCODE_LABEL and t.MASTER_CARTOON_BARCODE_LABEL !='Not Required'  and PD_Date between '$pd_date_from' and '$pd_date_to') OR (t.SHOE_BOX_BARCODE_LABEL != t.MASTER_CARTOON_BARCODE_LABEL and t.MASTER_CARTOON_BARCODE_LABEL !='Not Required'  and cd_date between '$cd_date_from' and '$cd_date_to')
							
							) AS P "; */
							
								$sql ="SELECT [Shop Order],
										[Priority],
										[Customer name],
										[Last],
										[Apex Sales Part],
										[Group],
										[Leather 1],
										[Quantity],
										CONVERT(VARCHAR(20), cast([Customer Date] as date),6) as 'Customer Date',
										CONVERT(VARCHAR(20), cast([PD Date] as date),6) as 'PD Date',
										CONVERT(VARCHAR(20), cast([pd_proposed_date] as date),6) as 'Proposed PD Date',
										case when [PD Date] is null then DATENAME(month,pd_proposed_date)
											else
											DATENAME(month, [PD Date])
											end as pd_month,
										
										CONVERT(VARCHAR(20), cast([RD Date] as date),6) as 'RD Date',
										CONVERT(VARCHAR(20), cast([RDA Date] as date),6) as 'RDA Date',
										case when SHOE_BOX_BARCODE_LABEL = 'Received' then 'Received'
										when SHOE_BOX_BARCODE_LABEL='Not Ordered Yet' then 'Not Received'
										else 'Not Received' 
										end as 'Box Label'
										,case when MASTER_CARTOON_BARCODE_LABEL= 'Received' then 'Received'
										when MASTER_CARTOON_BARCODE_LABEL='Not Ordered Yet' then 'Not Received'
										else 'Not Received' 
										end as 'Master Box'
										,CONVERT(VARCHAR(20), cast([Label ETA] as date),6) as 'Label ETA',
										[Label Remarks],
										[IB Member],
										[Remarks]

								   FROM view_label_unavailable where ([PD Date] between '$pd_date_from' and '$pd_date_to' OR pd_proposed_date between '$pd_date_from' and '$pd_date_to' ) OR ([Customer Date] between '$cd_date_from' and '$cd_date_to') order by [Customer name],[Customer Date] ";				

		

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
	$objPHPExcel->getProperties()->setCreator("Sajeeb")
								 ->setLastModifiedBy("sajeeb")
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
