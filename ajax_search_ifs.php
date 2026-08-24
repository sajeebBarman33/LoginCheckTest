<?php
	require_once('admin/auth.php');
	include('admin/connection.php');
	include('include/function_common.php');
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	
	$table='';
	$condition='';
	$returnfield='';
		
	
 	if (isset($_POST["token"])  && $_POST["token"]=='ajax_ReturnField_Value'){
	
		$table=$_POST['source'];
		$table= base64_decode($table);
		//$table="ifsapp.".$table;
		$condition=$_POST['condition'];
		$returnfieldval=$_POST['returnfieldval'];
		$chk_db=substr($table,0,6);
		
		
		$value="";
				if(isset($condition)&& ($condition!=""))
				{
					$query="SELECT $returnfieldval FROM $table WHERE $condition";
				}
				else
				{
					$query="SELECT $returnfieldval FROM $table";
				}

				if($chk_db == "ifsapp"){
					$result=odbc_exec($conn_ifs,$query);
				} else {
					$result=odbc_exec($conn_db,$query);
				}
				while(odbc_fetch_row($result)){
				echo $value=trim(odbc_result($result,1));
				}
			//return json_encode($value);
			exit;
	}
	 
	
	
	
	if(isset($_POST['Returnfield']))
	{
	$table= base64_decode($_POST['view']);
	//$table='ifsapp.'.$table;
	$condition=$_POST['Condition'];
	$returnfield=$_POST['Returnfield'];
	$chk_db=substr($table,0,6);
	 $return_val = array();
	 $field_val=array();

		if($condition==''){
		$sql="SELECT $returnfield FROM $table  ";
		}else{
		$sql="SELECT $returnfield FROM $table WHERE $condition ";
		}
		/* 
			$rs2=odbc_exec($conn_ifs,$sql);
			$rs=odbc_exec($conn_ifs,$sql);
			 
			$rs3	=odbc_exec($conn_db,$sql);
			$rs2	=odbc_exec($conn_db,$sql);
			$rs		=odbc_exec($conn_db,$sql);
			*/
			if($chk_db == "ifsapp"){
				$rs3	=odbc_exec($conn_ifs,$sql);
				$rs2	=odbc_exec($conn_ifs,$sql);
				$rs		=odbc_exec($conn_ifs,$sql);
			} else {
				$rs3	=odbc_exec($conn_db,$sql);
				$rs2	=odbc_exec($conn_db,$sql);
				$rs		=odbc_exec($conn_db,$sql);
			}
			
			
			$num_field= odbc_num_fields($rs3);
			
			if(best_odbc_num_rows($rs2)>0)
			{		
				while (odbc_fetch_row($rs))
				{	
					for($i=1;$i<=$num_field;$i++){
						if(odbc_result($rs,$i)!=''){
						 $field_val[$i]=odbc_result($rs,$i);
						}
					}
					$return_v[] = $field_val;
				}
					$return_val = $return_v;
					echo json_encode($return_val);
					return json_encode($return_val);
			}else{
					$field_val="Null";
					$return_v[] = $field_val;
					$return_val = $return_v;
					echo json_encode($return_val);
					return json_encode($return_val);
			
			}
exit;
		}else{
					$field_val="Null";
					$return_v[] = $field_val;
					$return_val = $return_v;
					echo json_encode($return_val);
					return json_encode($return_val);
				exit;	
			}
	

?>