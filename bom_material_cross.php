
<?php
require_once('admin/auth.php');
include('admin/connection.php');
ini_set('memory_limit', '-1');
$sql="SELECT distinct element from tbl_bom where element<>'last' order by element desc";
$r=odbc_exec($conn_db,$sql);

$elements="";
while(odbc_fetch_row($r)){
	$elements.= "[".odbc_result($r,'element').'],';
}

 $elements=rtrim($elements,",");



/**
echo $sqld = "select shop_order_no, totalqty, bom_no, apex_sales_part, last,  $elements  
              from (

               select b.*, o.order_id, o.shop_order_no, o.totalqty from tbl_bom b
               join tbl_sample_info s on s.bom_no= b.bom_no
               join tbl_order o on o.sample_order_no=s.sample_order_no
               WHERE o.ord_season='SS' AND o.ord_season_year=17



              ) as X
            PIVOT (
            		max(MATERIAL)
            		for ELEMENT in ($elements)
            	   ) as PVT GROUP BY shop_order_no, totalqty, bom_no, apex_sales_part, last, $elements

        	 order by bom_no
        		;
            "; */
$sqld = "select shop_order_no, totalqty, bom_no, apex_sales_part, last,sock_knife_no,  $elements  
              from (

               select b.bom_no, b.apex_sales_part, b.last,b.element, b.MATERIAL,bm.sock_knife_no, o.order_id, o.shop_order_no, o.totalqty 
			   from tbl_bom b
               join tbl_bom_master bm on bm.bom_no= b.bom_no
			   join tbl_sample_info s on s.bom_no= b.bom_no
               join tbl_order o on o.sample_order_no=s.sample_order_no
               WHERE o.order_status=1 AND o.ord_season='SS' AND o.ord_season_year=17

              ) as X
            PIVOT (
            		max(MATERIAL)
            		for ELEMENT in ($elements)
            	   ) as PVT GROUP BY shop_order_no, totalqty, bom_no, apex_sales_part, last,sock_knife_no,  $elements

        	 order by last, apex_sales_part
        		;
            ";
			
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'BOM_INFO_CROSS';
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sqld;


//$rs=odbc_exec($conn_db,$sqld);

//echo odbc_result_all($rs);

?>
<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
