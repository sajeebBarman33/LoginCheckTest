

<?php

include('admin/connection.php');

$query="select b.cust_Country, sum(a.totalqty) as Quantity from 
tbl_order a,
tbl_customer b
where a.cust_code=b.cust_code
and order_status=1
and cd_date between '2014-10-01' and '2015-03-31'
group by b.cust_Country";

$rs=odbc_exec($conn_db,$query);
$result[]=null;
$ctry=null;
$qty=null;

$var='';

while(odbc_fetch_row($rs)){
 	 $ctry=odbc_result($rs,'cust_Country');
 	$qty=odbc_result($rs,'Quantity');
	
	$var.="['".$ctry."',".$qty."],";	
}
$var=trim($var,",");
//$result['Country']['qty']=[$ctry][$qty];
print_r($var);
?>