<?php

if(isset($_GET['token']) && $_GET['token']=='stock'){
	$conn=odbc_connect("odbc_fuel","sa","123456");
	
	$SQL="SELECT a.[TankId]
      ,a.[TankDesc]
      ,sum(a.[InQty]-a.[OutQty]) as stock
      ,b.capacity
  FROM [TankCurrentStockInfo] a, TankInfo b
  where a.TankId=b.TankId
  group by a.[TankId]
      ,a.[TankDesc]
      ,b.capacity";
	$rs=odbc_exec($conn,$SQL);
	$result=array();
	$i=0;
	while(odbc_fetch_row($rs)){
        
					$TankId=odbc_result($rs,"TankId");        
					$TankDesc=odbc_result($rs,"TankDesc");        
					$stock=odbc_result($rs,"stock");        
					$capacity=odbc_result($rs,"capacity");        
					
					$return_val[]['TankId'] = $TankId;
					$return_val[]['TankDesc'] = $TankDesc;
					$return_val[]['stock'] = round($stock);
					$return_val[]['capacity'] = $capacity;
					
				}
					echo json_encode($return_val);
					return json_encode($return_val);


exit;
}


?>