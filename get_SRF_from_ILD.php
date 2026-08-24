<?php

include("admin/connection.php");
include("include/function_common.php");

odbc_autocommit($conn_db,false);


  $sql="SELECT 
      [sample_order_no]
      ,t.[cust_code]
      ,t.[cust_name]
	  ,b.APEX_SALES_PART
	  ,b.LAST
      ,t.[socks_label]
	  ,[require_date] [delivery_date]
	  ,c.agent_responsible [agent_responsable]
	  ,'1' [valid]
	  ,'Bulk' [user_name]
	  , '' [entry_date]
	  ,[sample_type]
	  ,[season]
      ,[season_year]
      ,t.[size]
      ,t.[pair]
      ,b.[bom_no]
      ,b.bom_group
      ,t.srf_no, t.srf_seq
  FROM [tbl_bom_info_gds] t
  left outer join tbl_bom_master b on b.BOM_NO=t.[bom_no] and b.pno=2
  left outer join tbl_customer c on t.cust_code=c.cust_code
  where  receive_status is null and b.bom_no is not null
  and sample_order_no not in(
  select sample_order_no from VIEW_SAMPLE_ALL);";


$s =  odbc_do($conn_db, $sql); 

//odbc_result_all($s);

while($row=odbc_fetch_array($s)){

	$sample_order_id=ReturnFieldValue("tbl_serial_manage","","sample_order_id");
	$sample_order_id++;
	odbc_exec($conn_db, "UPDATE tbl_serial_manage SET sample_order_id='$sample_order_id'");


	$bom_no='';
	$sample_order_no='';
	$cust_code='';
	$cust_name='';
	$APEX_SALES_PART='';
	$LAST='';
	$socks_label='';
	$delivery_date='';
	$agent_responsable='';
	$valid='';
	$user_name='';
	$entry_date='';
	$sample_type='';
	$season='';
	$season_year='';

	$sample_order_no=$row['sample_order_no'];
$cust_code=$row['cust_code'];
$cust_name=$row['cust_name'];
$APEX_SALES_PART=$row['APEX_SALES_PART'];
$LAST=$row['LAST'];
$socks_label=$row['socks_label'];
$delivery_date=$row['delivery_date'];
$agent_responsable=$row['agent_responsable'];
$valid=$row['valid'];
$user_name=$row['user_name'];
$entry_date=$row['entry_date'];
$sample_type=$row['sample_type'];
$season=$row['season'];
$season_year=$row['season_year'];
$bom_no=$row['bom_no'];
$bom_group=$row['bom_group'];

$srf_no=$row['srf_no'];
$srf_seq=$row['srf_seq'];
$group_no='';
if($APEX_SALES_PART!=""){
$group_no=get_season_wise_article_group($APEX_SALES_PART,$season,$season_year );	
}

if($group_no=='Please Entry Valid "Sales Part"'){
	$group_no="";
}

$pd="";

if($sample_order_no!=""){
	$pd=ReturnFieldValue("view_mdl_sample_with_srf_no","sample_order_no='$sample_order_no'","factory");
}

$size=$row['size'];

if($size=="")
$size=0;

$pair=$row['pair'];
if($pair=="")
	$pair=0;


$sql_sm="INSERT INTO [tbl_sample_order]
				(
				   [sample_order_id]
			      ,[sample_order_no]
			      ,[cust_code]
			      ,[cust_name]
			      ,[apex_sales_part]
			      ,[last]
			      ,[sock_label]
			      ,[delivery_date]
			      ,[agent_responsable]
			      ,[valid]
			      ,[user_name]
			      ,[entry_date]
			      ,[sample_type]
			      ,[season]
			      ,[season_year]
			      ,[group_no]
			      ,[pd]
			      ,s_order, s_seq
			      ,size, pair
				 )
			VALUES(
				 $sample_order_id,
				'$sample_order_no',
				'$cust_code',
				'$cust_name',
				'$APEX_SALES_PART',
				'$LAST',
				'$socks_label',
				'$delivery_date',
				'$agent_responsable',
				'$valid',
				'$user_name',
				'$entry_date',
				'$sample_type',
				'$season',
				'$season_year',
				'$group_no',
				'$pd'
				,'$srf_no'
				,'$srf_seq'
				,$size, $pair
				)";

	 odbc_exec($conn_db, $sql_sm);

	 $sql_sd="DELETE FROM tbl_sample_material_dtls
where sample_order_id =$sample_order_id;";

//odbc_exec($conn_db, $sql_sd);

 $sql_sd="
 INSERT INTO [AFLDB].[dbo].[tbl_sample_material_dtls]
	(
      [sample_order_id]
      ,[element_id]
      ,[element]
      ,[material]
      ,[um]
      ,[entry_date]
  )

  select ".$sample_order_id." [sample_order_id],
  case
     when element='LEATHER-1' then 1
	 when element='LEATHER-2' then 2
	 when element='LEATHER-3' then 3
	 when element='LEATHER-4' then 4
	 when element='LEATHER-5' then 5
	 when element='LINING-1' then 6
	 when element='LINING-2' then 7
	 when element='OUT SOLE' then 8
	 when element='SOCKS' then 9
	else 0 end [element_id]
   ,[element], [material], UOM [um] ,GETDATE() [entry_date] from  tbl_bom  b

  where
   bom_no=$bom_no and b.pno=2
   AND b.ELEMENT in(
  'LEATHER-1','LEATHER-2','LEATHER-3','LEATHER-4','LEATHER-5','LINING-1','LINING-2','OUT SOLE','SOCKS'
  )
  order by sample_order_id, ELEMENT_ID";


  odbc_exec($conn_db, $sql_sd);
}
  if(!odbc_error()){
  	odbc_commit($conn_db);
  }else{
  	odbc_rollback($conn_db);
  }

odbc_close($conn_db);





set_time_limit(0);

$conn_odb=odbc_connect("odbc_afldb", "sa", "admin@123");

$sql="SELECT  bi.file_name,bi.[bom_no]
      ,[file_path]
  FROM [AFLDB].[dbo].[tbl_bom_img_path] bi
  inner join tbl_bom_info_gds g on bi.bom_no=g.bom_no and g.srf_status='Transferred' and g.pno=bi.pno and g.receive_status is null
  where (file_path<>'')
";

$r=odbc_exec($conn_odb, $sql);

while(odbc_fetch_row($r)){

	$file_path=odbc_result($r, "file_path");
	$file_name=odbc_result($r, "file_name");

	if(!file_exists("bom_img/".$file_name)){

		$local_pd = 'http://172.16.1.7/pd/bom_img/'.$file_name;
		
		if(file_exists($local_pd)){
		

		$copy1 = copy( $local_pd, $file_path );

			if( !$copy1 ) {
			    echo "Doh! failed to copy $file_name ...\n";
			}
			else{
			    echo "WOOT! success to copy $file_name ...\n";
			}

		}else{
			
			$remote_file_url = 'http://192.168.8.100/pd/'.$file_path;
			if(file_exists($remote_file_url))
			{
				
				$copy = copy( $remote_file_url, $file_path );

				if( !$copy ) {
					echo "Doh! failed to copy $file_name ...\n";
				}
				else{
					echo "WOOT! success to copy $file_name ...\n";
				}
			}
		}

	}

}





function get_season_wise_article_group($apex_sales_part,$season,$season_year ){

  //SS19-32/16    SS  19  WS-253R01       GROUP 1

  $s=$season.$season_year;
  $past=substr($apex_sales_part,0,6);

  $gender=substr($apex_sales_part,0,1);
  $last_code=substr($apex_sales_part,3,3);

  if($apex_sales_part==""){
    return 'Please Entry Valid "Sales Part"';
    
  }
  
  
  
  if(SeekRecord("tbl_article_last"," ltrim(rtrim(apex_sales_part))='$apex_sales_part' AND season='$season' AND season_year='$season_year' ")==True){
      return "GROUP 1";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND ltrim(rtrim(o.apex_sales_part))='$apex_sales_part'  AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s') AND o.ord_season_year<=$season_year")==True ){
      return "GROUP 3";
    }elseif(SeekRecord("tbl_order o"," o.order_status=1 AND o.apex_sales_part<>'' AND ltrim(rtrim(o.apex_sales_part)) like '$past%'   AND (o.ord_season+CONVERT(nvarchar, o.ord_season_year)<>'$s') AND o.ord_season_year<=$season_year")==True || SeekRecord("tbl_article_last"," ltrim(rtrim(apex_sales_part))='$apex_sales_part' AND (season+CONVERT(nvarchar, season_year)<>'$s') ")==True){
      return "GROUP 2";
    }else{
        return "";
    }
  
}





?>
<!-- <script type="text/javascript">



function get_idl_sample(){
	$.ajax({
		url:"http://oms.apexfootwearltd.com/oms/get_SRF_from_ILD.php"
	})
}

get_idl_sample();
setInterval(get_idl_sample(), 2*60000);

	
</script>
 -->

