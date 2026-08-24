<?php
	if(isset($_POST['name']))
	{
	$input=$_POST['name'];
	}else{
	$input='SS15-101 / 3';
	}
	 $result = array();

		include('admin/connection.php');

			//$sql="SELECT * FROM tbl_sample_order where [sample_order_no]='$input'";
			$sql="
			select [sample_order_id],[sample_order_no],[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
				,upper_Leather_1
				,upper_Leather_2
				,upper_Leather_3
				,upper_Leather_4
				,upper_Leather_5
				,Lining_1
				,Lining_2
				,Sock_Material
				,Sole
				,remarks
				,remarks2
				,remarks3
				,approval
					   from ( 
					   SELECT	material,element,sample_order_id,[sample_order_no],[apex_sales_part]
						,[old_apex_aritcle]
						,[last]
						,remarks,remarks2,remarks3,approval
					   FROM [view_sample] 
					   WHERE user_name is not null and valid=1 and sample_order_no='$input') as X 
					   PIVOT ( min(material) for element in (upper_Leather_1
				,upper_Leather_2
				,upper_Leather_3
				,upper_Leather_4
				,upper_Leather_5
				,Lining_1
				,Lining_2
				,Sock_Material
				,Sole
				) ) as PVT order by sample_order_id";

			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
			{exit("Error in SQL".$rs);}
			$count= odbc_num_rows($rs);
			if($count>0){
				
				while(odbc_fetch_row($rs)){
					//$sl=odbc_result($rs,"sl");        
					$sample_order_id=odbc_result($rs,"sample_order_id");
					$sample_order_no=odbc_result($rs,"sample_order_no");
					$approval=odbc_result($rs,"approval");        
					$remarks=odbc_result($rs,"remarks");        
					$remarks2=odbc_result($rs,"remarks2");        
					$remarks3=odbc_result($rs,"remarks3");        
					$upper_Leather_1=odbc_result($rs,"upper_Leather_1");        
					$upper_Leather_2=odbc_result($rs,"upper_Leather_2");        
					$upper_Leather_3=odbc_result($rs,"upper_Leather_3");        
					$upper_Leather_4=odbc_result($rs,"upper_Leather_4");        
					$upper_Leather_5=odbc_result($rs,"upper_Leather_5");        
					$lining_1=odbc_result($rs,"lining_1");        
					$lining_2=odbc_result($rs,"lining_2");        
					$socks=odbc_result($rs,"sock_material");        
					$sole=odbc_result($rs,"sole");        
					
					$return_val['apex_sales_part']=odbc_result($rs,"apex_sales_part");
					$return_val['old_apex_aritcle']=odbc_result($rs,"old_apex_aritcle");
					$return_val['last']=odbc_result($rs,"last");
					
					
					$return_val['sample_order_id'] = $sample_order_id;
					$return_val['approval'] = $approval;
					$return_val['remarks'] = $remarks;
					$return_val['remarks2'] = $remarks2;
					$return_val['remarks3']= $remarks3;
					$return_val['upper_Leather_1']= $upper_Leather_1;
					$return_val['upper_Leather_2']= $upper_Leather_2;
					$return_val['upper_Leather_3']= $upper_Leather_3;
					$return_val['upper_Leather_4']= $upper_Leather_4;
					$return_val['upper_Leather_5']= $upper_Leather_5;
					$return_val['lining_1']= $lining_1;
					$return_val['lining_2']= $lining_2;
					$return_val['socks']= $socks;
					$return_val['sole']= $sole;
				

					echo json_encode($return_val);
					return json_encode($return_val);
	
				}
				}else{
				
					$return_val[] = 'null';
					return json_encode($return_val);
	
				}
				
				
?>