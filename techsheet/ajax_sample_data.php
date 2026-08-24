
<?php



if(isset($_POST['token']) && $_POST['token']=="sample_relase_search_submit"){
	
include('../admin/connection.php');
$condition='';
if(isset($_POST['chk_article'])){
	$apex_sales_part=$_POST['apex_sales_part'];
	$condition.=" AND apex_sales_part='$apex_sales_part'";
}
if(isset($_POST['chk_sample_season'])){
	$season=$_POST['season'];
	$season_year=$_POST['season_year'];
	$condition.=" AND season='$season' AND season_year=$season_year";
}


if(isset($_POST['chk_sample_order_id'])){
	$sample_order_id=$_POST['sample_order_id'];
	$condition.=" AND sample_order_id='$sample_order_id'";
}

if(isset($_POST['chk_sample_order_no'])){
	$sample_order_no=$_POST['sample_order_no'];
	$condition.=" AND sample_order_id='$sample_order_no'";
}

if(isset($_POST['chk_pd_sl_no'])){
	$pd_sl_no=$_POST['pd_sl_no'];
	$condition.=" AND pd_sl_no='$pd_sl_no'";
}

if(isset($_POST['chk_sample_type'])){
	$sample_type=$_POST['sample_type'];
	$condition.=" AND sample_type='$sample_type'";
}

if(isset($_POST['chk_sample_type'])){
	$sample_type=$_POST['sample_type'];
	$condition.=" AND sample_type='$sample_type'";
}


 $sample_order_id=$_POST['sample_order_id'];

 $sql="SELECT 
	[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
      ,[BOM_no]
      ,[bom_status]
	  ,[season]
	  ,[season_year]
	  ,[release_status]
   FROM tbl_sample_info WHERE valid=1 $condition ";

$rs=odbc_exec($conn_db,$sql);

echo '<table class="table table-condensed table-bordered">
<thead>
	<tr>
		<th>SELECT</th>
		<th>SAMPLE ORDER NO</th>
		<th>ORDRE TYPE</th>
		<th>PD SERIAL NO</th>
		<th>ARTICLE</th>
		<th>LAST</th>
		<th>CUST CODE</th>
		<th>CUST NAME</th>
		<th>BOM NO</th>
		<th>SEASON</th>
	</tr>
</thead>
<tbody>
';

   $rid=0;
   
while(odbc_fetch_row($rs)){
	 $rid++;
	$sample_order_id=odbc_result($rs,"sample_order_id");
    $sample_order_no=odbc_result($rs,"sample_order_no");
      $cust_code=odbc_result($rs,"cust_code");
      $cust_name=odbc_result($rs,"cust_name");
      $apex_sales_part=odbc_result($rs,"apex_sales_part");
      $old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
      $last=odbc_result($rs,"last");
      $pair=odbc_result($rs,"pair");
      $size=odbc_result($rs,"size");
      $sock_label=odbc_result($rs,"sock_label");
      $sock_design=odbc_result($rs,"sock_design");
      $request_date=date("Y-m-d",strtotime(odbc_result($rs,"request_date")));
	  if($request_date=='1970-01-01'){
		 $request_date=''; 
	  }

	  $delivery_date=date("Y-m-d",strtotime(odbc_result($rs,"delivery_date")));
	  if($delivery_date=='1970-01-01'){
		 $delivery_date=''; 
	  }
      $pd=odbc_result($rs,"pd");

	  $dispatch_date=date("Y-m-d",strtotime(odbc_result($rs,"dispatch_date")));
	  if($dispatch_date=='1970-01-01'){
		 $dispatch_date=''; 
	  }
	  
      $sample_status=odbc_result($rs,"sample_status");
      $approval=odbc_result($rs,"approval");
      $agent_responsable=odbc_result($rs,"agent_responsable");
      $remarks=odbc_result($rs,"remarks");
      $picture=odbc_result($rs,"picture");
      $valid=odbc_result($rs,"valid");
      $user_name=odbc_result($rs,"user_name");
      $entry_date=odbc_result($rs,"entry_date");
      $update_date=odbc_result($rs,"update_date");
      $sample_type=odbc_result($rs,"sample_type");
      $awb_no=odbc_result($rs,"awb_no");
       
	 $approved_date=date("Y-m-d",strtotime(odbc_result($rs,"approved_date")));
	  if($approved_date=='1970-01-01'){
		 $approved_date=''; 
	  }
	 
      $remarks2=odbc_result($rs,"remarks2");
      $remarks3=odbc_result($rs,"remarks3");
      $awb_no2=odbc_result($rs,"awb_no2");
      $sample_cat=odbc_result($rs,"sample_cat");
      $sample_cat_status=odbc_result($rs,"sample_cat_status");
     
	 $sample_cat_status_date=date("Y-m-d",strtotime(odbc_result($rs,"sample_cat_status_date")));
	  if($sample_cat_status_date=='1970-01-01'){
		 $sample_cat_status_date=''; 
	  }
	  
      $pd_sl_no=odbc_result($rs,"pd_sl_no");
      $BOM_no=odbc_result($rs,"BOM_no");
      $bom_status=odbc_result($rs,"bom_status");
      $release_status=odbc_result($rs,"release_status");
	  
      $season=odbc_result($rs,"season");
      $season_year=odbc_result($rs,"season_year");
	  
	  $season.=$season_year;
	  
	  echo '<tr>
		<td><input type="radio" class="rdo_alternate" id="'.$rid.'" name="rdo_sample_order_id" value="'.$sample_order_id.'"/>'.$sample_order_id.'</td>
		<td>'.$sample_order_no.'</td>
		<td>'.$sample_type.'</td>
		<td>'.$pd_sl_no.'</td>
		<td>'.$apex_sales_part.'</td>
		<td>'.$last.'</td>
		<td>'.$cust_code.'</td>
		<td>'.$cust_name.'</td>
		<td>'.$BOM_no.'</td>
		<td>'.$season.'</td>
		
   </tr>';


	
}
?>
<tbody>
</table>
			
<?php

} ?>