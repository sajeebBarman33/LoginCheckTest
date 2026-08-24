<?php
	if(isset($_POST['name']))
	{
	$input=$_POST['name'];
	}else{
	$input=20;
	}
	 $return = array();

					//$return['old_apex_article'] = '';
					//$return['last']= '';

		include('admin/connection.php');

			$sql="SELECT * FROM tbl_article_last where apex_sales_part='$input'";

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

					echo json_encode($return_val);
					return json_encode($return_val);
	
				}
				}else{
				
					$return_val = 'null';
					return $return_val;
	
				}
				
				
?>