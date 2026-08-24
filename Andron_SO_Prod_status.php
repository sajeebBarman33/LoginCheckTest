

<?php 
include('admin/connection.php');

$ord_season=$_GET['ord_season'];
$ord_season_year=$_GET['ord_season_year'];
$user=$_GET['user'];

$season=$ord_season+$ord_season_year;

odbc_exec($conn_db, "DELETE FROM [temp_ifs_shop_order_production_report] WHERE report_by='$user'");

$SqlCmd = "select S.ORDER_NO SHOP_ORDER_NO, "
                        . " SUM( CASE WHEN  SOD.OPERATION_NO='101'   THEN   SOD.QUANTITY ELSE 0 END) Upper_cutting,"
                        . " SUM( CASE WHEN  SOD.OPERATION_NO='401' THEN   SOD.QUANTITY ELSE 0 END)	Upper_Sewing, "
                        . " SUM( CASE WHEN  SOD.OPERATION_NO='402' THEN   SOD.QUANTITY ELSE 0 END) Socks_Sewing, "
                        . " SUM( CASE WHEN  SOD.OPERATION_NO='601' THEN   SOD.QUANTITY ELSE 0 END) Lasting, "
                         . " DECODE(d.CATALOG_TYPE_DB, 'INV', d.QTY_SHIPPED, NULL) INVOICED_QTY "
                        . " FROM   ifsapp.SHOP_ORD s "
                        . " left outer join ifsapp.CUSTOMER_ORDER_LINE d on s.ORDER_NO=d.ORDER_NO  AND s.Contract=d.Contract   and d.STATE <>'Cancelled' "
                        . " left outer join ifsapp.SHP_ORD_OPERATION_SIZE_DTL sod on s.ORDER_NO=sod.ORDER_NO  "
                        . " where  s.Contract='UNIT1' AND  s.ORDER_NO LIKE ('%" . $season . "') AND s.STATE in('Started','Closed') "
                        . " group by S.ORDER_NO,d.CATALOG_TYPE_DB,d.QTY_SHIPPED ";
						
	
$rs=odbc_exec($conn_ifs,$SqlCmd);

$x=0;
$arr=array();
$value='';
while(odbc_fetch_row($rs)){
$x++;
$SHOP_ORDER_NO=odbc_result($rs,'SHOP_ORDER_NO');
$Upper_cutting=odbc_result($rs,'Upper_cutting');
$Upper_Sewing=odbc_result($rs,'Upper_Sewing');
$Socks_Sewing=odbc_result($rs,'Socks_Sewing');
$Lasting=odbc_result($rs,'Lasting');
$INVOICED_QTY=odbc_result($rs,'INVOICED_QTY');
if($INVOICED_QTY==''){
	$INVOICED_QTY=0;
}
$report_by=$user;

$value.= "(  '$SHOP_ORDER_NO',$Upper_cutting, $Upper_Sewing, $Socks_Sewing, $Lasting,$INVOICED_QTY,'$report_by'),";

if($x>999){
	$arr[]=$value;
	$x=0;
	$value="";
	
}
}
$arr[]=$value;

foreach($arr as $r=>$v){
	
	$v=rtrim($v,",");
	
	if($v!="" ){
		
		$sql="   INSERT INTO [temp_ifs_shop_order_production_report]([SHOP_ORDER_NO] ,[Upper_cutting],[Upper_Sewing],[Socks_Sewing],[Lasting],[INVOICED_QTY],[report_by])
		VALUES $v;";
		
		odbc_exec($conn_db,$sql);
		}
	
}

echo json_encode('hoiche');


	
	





?>
