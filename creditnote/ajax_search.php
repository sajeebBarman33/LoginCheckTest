
<?php
	require_once('../admin/auth.php');
	include('../admin/connection.php');
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	
	$table='';
	$condition='';
	$returnfield='';
	$returnfieldval='';
	
	
	if (isset($_POST["token"])  && $_POST["token"]=='ajax_ReturnField_Value'){
	
		$table=$_POST['source'];
		$table= base64_decode($table);
		$condition=$_POST['condition'];
		$returnfieldval=$_POST['returnfieldval'];
		
		$value="";
				if(isset($condition)&&$condition!="")
				{
					$query="SELECT $returnfieldval FROM $table WHERE $condition";
				}
				else
				{
					$query="SELECT $returnfieldval FROM $table";
				}

				$result=odbc_exec($conn_db,$query);
				while(odbc_fetch_row($result)){
					$value=odbc_result($result,1);
				}
			echo $value;
			//return json_encode($value);
			exit;
	}
	
	
	
	if (isset($_POST["token"]) && $_POST["token"]=='search_helper'){	
	
	
	if(isset($_POST['Returnfield']))
	{
		$table=$_POST['view'];
		$table= base64_decode($table);
		$condition=$_POST['Condition'];
		$returnfield=$_POST['Returnfield'];
		
		 $return_val = array();
		 $field_val=array();

			
			if($condition==''){
			$sql="SELECT $returnfield FROM $table GROUP BY $returnfield order by $returnfield ";
			}else{
			$sql="SELECT $returnfield FROM $table WHERE $condition GROUP BY $returnfield order by $returnfield";
			}
			
				$rs=odbc_exec($conn_db,$sql);
				if(!$rs)
				{exit("Error in SQL".$rs);}
				
				if(odbc_num_rows($rs)>0){

					while (odbc_fetch_row($rs))
					{	
						if(odbc_result($rs,$returnfield)!=''){
						$field_val[]=odbc_result($rs,$returnfield);
						}
					}
						$return_val = $field_val;
						echo json_encode($return_val);
						return json_encode($return_val);
				}else{
						$return_val="Null";
						echo json_encode($return_val);
						return json_encode($return_val);

				}
		}else{
						$return_val="Null";
						echo json_encode($return_val);
						return json_encode($return_val);
		
		
		}
	
	exit;
	}

	
	
	if(isset($_POST['token']) && $_POST['token']=="ifsinvno" && isset($_POST['apexinvno'])){
		$apexinvno=$_POST['apexinvno'];
						
			$Table= "ifsapp.CUSTOMER_ORDER_INV_HEAD_UIV COH, ifsapp.SHIPMENT sh";
			$Condition=" SH.SHIPMENT_ID=COH.SHIPMENT_ID AND SH.APEX_INV_NO='$apexinvno'";
			$returnField="COH.INVOICE_NO";

		if(file_exists("admin/connection.php")){
			include('admin/connection.php');		
		}else{
			include('../admin/connection.php');
		}


			if(isset($Table) && isset($returnField))
			{
				if(isset($Condition)&&$Condition!="")
				{
					$query="SELECT $returnField FROM $Table WHERE $Condition";
				}
				else
				{
				$query="SELECT $returnField FROM $Table";
				}

				$result=odbc_exec($conn_ifs,$query);
				
				echo	$value=odbc_result($result,1);
				
			}

		exit;
	}

?>