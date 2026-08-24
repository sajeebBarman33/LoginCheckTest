<?php


	require_once('admin/auth.php');


$user_id=$_SESSION['SESS_MEMBER_ID'];

//$user_id='leena';

	 $orders = array();

		include('admin/connection.php');
		
		$sql="SELECT a.cd_date as cd_date, a.totalqty as totalqty FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code WHERE b.IM_responsable='$user_id' 
		and year(cd_date)=year(GETDATE()) and a.order_status=1 order by a.cd_date";
		

			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
			{exit("Error in SQL".$rs);}
				$i=0;
				while (odbc_fetch_row($rs))
				{
				
			$x=odbc_result($rs,"cd_date");
			//$cd_date=date('Y-m-d',$x );
				$orders[] = array(
						'Date' => $x,
						'Quantity' =>  round(odbc_result($rs,"totalqty"))
					  );	
					
				}
					echo json_encode($orders);
					//echo json_encode($return);
					//return json_encode($return);
					return json_encode($orders);
	
?>