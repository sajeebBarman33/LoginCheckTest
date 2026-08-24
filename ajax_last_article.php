<?php

if(isset($_GET['apex_sales_part'])){
	
	include('admin/connection.php');
	$apex_sales_part=$_GET['apex_sales_part'];
	$SQL="SELECT last FROM tbl_article_last WHERE apex_sales_part='$apex_sales_part'";
	
	$rs=odbc_exec($conn_db,$SQL);
	
	$last=odbc_result($rs,'last');
	
	echo $last;
	exit;

}

?>