<?php

	require('../admin/auth.php');
	
	require('../include/function_common.php');
	
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	
	$session='';
	$customer='';
	$pd='';
	$condition='';
	
	$season=$_POST['season'];
	$customer=$_POST['customer'];
	$pd=$_POST['pd'];
	
	$condition="WHERE tbl_catalog.season='$season' ";
	
/* 	if($customer!='All'){
		$condition.="AND tbl_catalog.customer='$customer'";
	} */
	if($pd!='All'){
		$condition.="AND tbl_catalog.pd='$pd'";
	}

	$title = getcwd().'\\';
		
	 $query="SELECT tbl_catalog_image.file_path, tbl_catalog.catalog_id, tbl_catalog.season, tbl_catalog.customer, tbl_catalog.apex_sales_part
				 FROM   AFLDB.dbo.tbl_catalog tbl_catalog INNER JOIN AFLDB.dbo.tbl_catalog_image tbl_catalog_image ON tbl_catalog.catalog_id=tbl_catalog_image.catalog_id
				 $condition 
				 ORDER BY tbl_catalog.season, tbl_catalog.customer, tbl_catalog.apex_sales_part, tbl_catalog.catalog_id	";
		
		$filename='catalog'; 
		$daterange=$pd;	
		crystalreport($filename,$query,$title,$daterange);

?>