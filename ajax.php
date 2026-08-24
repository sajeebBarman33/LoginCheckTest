<?php
	if(isset($_POST['name']) && isset($_POST["chk"]) && $_POST["chk"]=="article")
	{
	$input=$_POST['name'];
	
	 $return = array();

					//$return['old_apex_article'] = '';
					//$return['last']= '';

		include('admin/connection.php');

			$sql="SELECT * FROM tbl_article_last where apex_sales_part='$input'";
			$season_of_last="";
			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
			{exit("Error in SQL".$rs);}
			$count= odbc_num_rows($rs);
			if($count>0){
				
				while(odbc_fetch_row($rs)){
					$id=odbc_result($rs,"id");        
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$apex_sales_part=mb_strtoupper($apex_sales_part);						
					$old_apex_article=odbc_result($rs,"old_apex_article");
					$old_apex_article=mb_strtoupper($old_apex_article);
					$last=odbc_result($rs,"last");        
					$last=mb_strtoupper($last);		
					$return_val['old'] = $old_apex_article;
					$return_val['rtnlast']= $last;
					$s=odbc_result($rs,"season");
					$y=odbc_result($rs,"season_year");
					$return_val['season']=$s;
					$return_val['season_year']=$y;
					
					$season_of_last= $s.$y;
					$return_val['seasonoflast']= $season_of_last;
					
					
					
					
					echo json_encode($return_val);
					return json_encode($return_val);
	
				}
				}else{
				
					$return_val = 'null';
					return $return_val;
	
				}
		exit;		
		}


	
	if(isset($_POST['name']) && isset($_POST["chk"]) && $_POST["chk"]=="last")
	{
	$input=trim($_POST['name']);
	$input=substr($input,0,8);
	
	 $return = array();

		include('admin/connection.php');

			$sql="SELECT top 1 * FROM tbl_article_last where apex_sales_part like('$input%') ORDER BY id";

			$rs=odbc_exec($conn_db,$sql);
			$rs2=odbc_exec($conn_db,$sql);
			if(!$rs2)
			{exit("Error in SQL".$rs);}
			$count= odbc_num_rows($rs2);
			if($count>0){
				
				//while(odbc_fetch_row($rs)){
					$id=odbc_result($rs,"id");        
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$apex_sales_part=mb_strtoupper($apex_sales_part);						
					$old_apex_article=odbc_result($rs,"old_apex_article");
					$old_apex_article=mb_strtoupper($old_apex_article);
					$last=odbc_result($rs,"last");        
					//$last=mb_strtoupper($last);
					$last_part_code=mb_strtoupper(odbc_result($rs, 'last_part_code'));		
					$return_val['old'] = $old_apex_article;
					$return_val['rtnlast']= $last;
					
					$s=odbc_result($rs,"season");
					$y=odbc_result($rs,"season_year");
					$return_val['season']=$s;
					$return_val['season_year']=$y;
					
					$season_of_last= $s.$y;
					$return_val['seasonoflast']= $season_of_last;
					
					
					
					

					echo json_encode($return_val);
					return json_encode($return_val);
	
				//}
				}else{
				
					$return_val = 'null';
					return $return_val;
	
				}
		exit;		
		}

		

	if(isset($_GET['order_id']) && isset($_GET["token"]) && $_GET["token"]=="order")
	{
	$input=trim($_GET['order_id']);

	 $return = array();

		include('admin/connection.php');

	$sql="SELECT  * FROM tbl_order where order_id=$input";

	$rs=odbc_exec($conn_db,$sql);
	$rs2=odbc_exec($conn_db,$sql);

			
			if(odbc_num_rows($rs2)>0)
			{
				$rows = odbc_fetch_object($rs);
				
				$return["ord_season"]=$rows->ord_season ;
				$return["ord_season_year"]=$rows->ord_season_year ;
				$return["cust_code"]=$rows->cust_code ;
				$return["apex_sales_part"]=$rows->apex_sales_part ;
				$return["last"]=$rows->last;
				$return["totalqty"]=$rows->totalqty ;
				$return["price"]=$rows->price ;
				$return["upper_leather_1"]=$rows->upper_leather_1 ;
				$return["upper_leather_2"]=$rows->upper_leather_2 ;
				$return["upper_leather_3"]=$rows->upper_leather_3 ;
				$return["upper_leather_4"]=$rows->upper_leather_4 ;
				$return["upper_leather_5"]=$rows->upper_leather_5 ;
				$return["lining"]=$rows->lining ;
				$return["lining2"]=$rows->lining2 ;
				$return["socks"]=$rows->socks ;
				$return["outsole_article"]=$rows->outsole_article ;
				$return["currency"]=$rows->currency ;
									
			echo json_encode($return);

			return json_encode($return);

			}else{
			
			echo	$return_val = 'null';
			return $return_val;

			}


	
odbc_close($conn_db);
		exit;		
	}	


?>