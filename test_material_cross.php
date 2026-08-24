
<?php
require_once('admin/auth.php');
include('admin/connection.php');
ini_set('memory_limit', '-1');
$sql="SELECT distinct element from tbl_test_request_material where element<>'last' order by element desc";
$r=odbc_exec($conn_db,$sql);

$elements="";
while(odbc_fetch_row($r)){
	$elements.= "[".odbc_result($r,'element').'],';
}

 $elements=rtrim($elements,",");


echo $sqld = "select order_id,shop_order_no, cust_code, cust_name, cd_date, ord_season, ord_season_year,  $elements  
              from (

               select b.order_id, o.shop_order_no, o.cust_code, cust_name, o.cd_date, o.ord_season, o.ord_season_year, b.element, b.MATERIAL
			   from tbl_test_request_material b
			   left outer join tbl_order o
			   on b.order_id=o.order_id
               

              ) as X
            PIVOT (
            		max(MATERIAL)
            		for ELEMENT in ($elements)
            	   ) as PVT GROUP BY order_Id,shop_order_no, cust_code, cust_name, cd_date,ord_season, ord_season_year,  $elements

        	 order by order_id
        		;
            ";
			
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'TEST MATERIAL CROSS';
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sqld;


//$rs=odbc_exec($conn_db,$sqld);

//echo odbc_result_all($rs);

?>
<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
