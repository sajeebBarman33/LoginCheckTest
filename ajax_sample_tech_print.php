<?php
if(!isset($_SESSION)){
	 require_once('admin/auth.php');
}
if(isset($_POST['token']) && $_POST['token']=='sample_ts_print' && isset($_POST['id'])){
	$TS_NO=$_POST['id'];
	require('include\function_common.php');
	$title = getcwd().'\\bom_img\\';
	 $SQL=" SELECT *
 FROM   (tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
 WHERE tbl_technical_sheet.TS_NO='$TS_NO'
 ORDER BY tbl_technical_sheet.TS_NO
 ";
	
	$filename='TECHNICAL_SHEET1'; 
	$daterange="TECHNICAL SHEET FOR SAMPLE";
	
	crystalreport($filename,$SQL,$title,$daterange);
		

}

?>