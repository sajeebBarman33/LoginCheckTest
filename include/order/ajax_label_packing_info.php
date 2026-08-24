
<?PHP
/* LABEL AND PACKING INFORMATION */

	require_once('../../admin/auth.php');

if(isset($_GET['sl']) && isset($_GET['token']) && $_GET['token']=='label_tag_info' ){

include('../../admin/connection.php');

$sl=$_GET['sl'];
$cust_code=odbc_result(odbc_exec($conn_db,"select cust_code from tbl_customer where sl=$sl"),"cust_code");

 $sql_label="SELECT [cust_code]
				  ,[cust_name]
				  ,isnull(socks_label,'') as socks_label
			  FROM [tbl_cust_socks_label] WHERE cust_code='$cust_code'";
	
	$r=odbc_exec($conn_db,$sql_label);
	$r2=odbc_exec($conn_db,$sql_label);
	if(odbc_num_rows($r2)>0){
		while(odbc_fetch_row($r)){
			$socks_label[]=odbc_result($r,"socks_label");
			
		}
	}else{
		$socks_label[]="";
		
	}

	$sql_box="SELECT [cust_code]
				  ,[cust_name]
				  ,isnull(shoe_box,'') as shoe_box
			  FROM [tbl_cust_shoe_box] WHERE cust_code='$cust_code'";
	
	$s=odbc_exec($conn_db,$sql_box);
	$s2=odbc_exec($conn_db,$sql_box);
	if(odbc_num_rows($s2)>0){
		while(odbc_fetch_row($s)){
			
			$shoe_box[]=odbc_result($s,"shoe_box");
		}
	}else{
		
		$shoe_box[]="";
	}

	
$sql_hang="SELECT [cust_code]
      ,[cust_name]
      ,isnull(hang_tag,'') as hang_tag
  FROM [tbl_cust_hang_tag] where (hang_tag is not null) AND (hang_tag!='')  and cust_code='$cust_code'";
		
	$rs_hang=odbc_exec($conn_db,$sql_hang);
	$rs_hang2=odbc_exec($conn_db,$sql_hang);
	if(odbc_num_rows($rs_hang2)>0){
		
		while(odbc_fetch_row($rs_hang)){
			$hang_tag[]=odbc_result($rs_hang,"hang_tag");
		}
		
	}else{
		$hang_tag[]="";
	}
	
//ANTI_MOULD_STICKER

$sql_m="SELECT [cust_code]
      ,[cust_name]
      ,isnull(ANTI_MOULD_STICKER,'') as ANTI_MOULD_STICKER
  FROM [tbl_cust_ANTI_MOULD_STICKER] where isnull(ANTI_MOULD_STICKER,'')!=''  and cust_code='$cust_code'";
		
	$rs_m=odbc_exec($conn_db,$sql_m);
	$rs_m2=odbc_exec($conn_db,$sql_m);
	if(odbc_num_rows($rs_m2)>0){
		while(odbc_fetch_row($rs_m)){
			$anit_mould[]=odbc_result($rs_m,"ANTI_MOULD_STICKER");
		}
		
	}else{
		$anit_mould[]="";
	}
	
	
	$result_all['socks_label']=$socks_label;
	$result_all['shoe_box']=$shoe_box;
	$result_all['hang_tag']=$hang_tag;
	$result_all['anit_mould']=$anit_mould;


	echo json_encode($result_all);
	return json_encode($result_all);
	
	
	exit;
}

?>