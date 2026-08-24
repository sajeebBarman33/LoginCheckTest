H<?php

include("admin/connection.php");

$sql="SELECT * FROM tbl_sample_order where  sample_order_no like 'AW17%'";

$t=odbc_exec($conn_db,$sql);
echo '<table>';
while(odbc_fetch_row($t)){
	$sample_order_no=odbc_result($t,"sample_order_no");
	$apex_sales_part=odbc_result($t,"apex_sales_part");
	$sample_order_no=odbc_result($t,"sample_order_no");
	echo '<tr>
			<td>'.$sample_order_no.'</td>
			<td>'.$apex_sales_part.'</td>
			<td>'. get_season("AW17",$apex_sales_part). '</td>
		</tr>
	';
	$group_no=get_season("AW17",$apex_sales_part);
	$qry="UPDATE tbl_sample_order SET group_no='$group_no' 
		where sample_order_no like 'AW17%'
		AND sample_order_no='$sample_order_no'";
	odbc_exec($conn_db,$qry);
}

echo '</table>'; 


 $sql="SELECT * FROM tbl_sample_info where  sample_order_no like 'AW17%' ";

$t=odbc_exec($conn_db,$sql);
echo '<table>';
while(odbc_fetch_row($t)){
	$sample_order_no=odbc_result($t,"sample_order_no");
	$apex_sales_part=odbc_result($t,"apex_sales_part");
	$sample_order_no=odbc_result($t,"sample_order_no");
	echo '<tr>
			<td>'.$sample_order_no.'</td>
			<td>'.$apex_sales_part.'</td>
			<td>'. get_season("AW17",$apex_sales_part). '</td>
		</tr>
	';
	$group_no=get_season("AW17",$apex_sales_part);
	$qry="UPDATE tbl_sample_info SET group_no='$group_no' 
		where sample_order_no like 'AW17%'
		AND sample_order_no='$sample_order_no'";
	odbc_exec($conn_db,$qry);
}

echo '</table>';




function get_season($current_season,$article)
{
require_once('include/function_common.php');
	
	$s=$current_season;
	$season=substr($s,0,2);
	$season_year=substr($s,2,2);

	$apex_sales_part=trim($article);
	$past=substr($apex_sales_part,0,6);
	if($apex_sales_part==""){
	return "";
	exit;
	}
	
	if(SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND season='$season' AND season_year='$season_year' ")==True){
			return "GROUP 1";
		}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True ){
			return "GROUP 3";
		}elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND o.apex_sales_part like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s')")==True || SeekRecord("tbl_article_last"," apex_sales_part='$apex_sales_part' AND (season+CONVERT(nvarchar, season_year)<>'$s')")==True){
			return "GROUP 2";
		}
}	