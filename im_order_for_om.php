<?php
include('admin/connection.php');
include('include/function_common.php');
$user_id=trim($_GET["user_id"]);
$order_id=trim($_GET["order_id"]);

		$cust_code="";
		$cust_name="";
		$cust_po_no="";
		$po_ref_no="";
		$order_receive_date="";
		$cd_date="";
		$cwd_date="";
		$shop_order_no="";
		$work_status="";
		$confirm_status="";
		$im_status="";
		$PI_no="";
		$agent_responsible="";		
		$order_type="";
		$Priority= "";
		$cust_item_no="";
		$apex_sales_part="";
		$old_apex_aritcle="";
		$last="";
		$upper_leather_1="";
		$upper_leather_2="";
		$upper_leather_3="";
		$upper_leather_4="";
		$upper_leather_5="";
		$lining="";
		$lining2="";
		$outsole_article="";
		$socks="";
		$pre_shop_order_ref="";
		$currency="";
		$apex_code="";
		$remarks="";
		$totalqty="";
		$price="";
		$update_status="";
		$order_status="";

	if(isset($order_id)==true)	{
	
	$sql="SELECT *  FROM [tbl_released_order_om]  WHERE [order_id]=$order_id";

	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		
		$count=0;	
		$count= odbc_num_rows($rs);
		if($count<1)
		{
			echo '<div class="alert"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Warning!</strong> Sorry this id is not a valid or inactive for update. Try with valid id. </div>';

			
		}
		else{
		$cust_code=odbc_result($rs,"cust_code");
		$cust_name=odbc_result($rs,"cust_name");
		$cust_po_no=odbc_result($rs,"cust_po_no");
		$po_ref_no=odbc_result($rs,"po_ref_no");
		$order_receive_date=odbc_result($rs,"order_receive_date");
		$cd_date=odbc_result($rs,"cd_date");
		$cwd_date=odbc_result($rs,"cwd_date");
		$shop_order_no=odbc_result($rs,"shop_order_no");
		$work_status=odbc_result($rs,"work_status");
		$confirm_status=odbc_result($rs,"confirm_status");
		$im_status=odbc_result($rs,"im_status");
		$PI_no=odbc_result($rs,"PI_no");
		$agent_responsible=odbc_result($rs,"agent_responsible");
		
		$order_type=odbc_result($rs,"order_type");
		$Priority= mb_strtoupper(odbc_result($rs,"Priority"));
		if(!$Priority){
		$Priority='NORMAL';
		}
		$cust_item_no=odbc_result($rs,"cust_item_no");
		$apex_sales_part=odbc_result($rs,"apex_sales_part");
		$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
		$last=odbc_result($rs,"last");
		$upper_leather_1=odbc_result($rs,"upper_leather_1");
		$upper_leather_2=odbc_result($rs,"upper_leather_2");
		$upper_leather_3=odbc_result($rs,"upper_leather_3");
		$upper_leather_4=odbc_result($rs,"upper_leather_4");
		$upper_leather_5=odbc_result($rs,"upper_leather_5");
		$lining=odbc_result($rs,"lining");
		$lining2=odbc_result($rs,"lining2");
		$outsole_article=odbc_result($rs,"outsole_article");
		$socks=odbc_result($rs,"socks");
		$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
		$currency=odbc_result($rs,"currency");
		$apex_code=odbc_result($rs,"apex_code");
		$remarks=odbc_result($rs,"remarks");
		$totalqty=odbc_result($rs,"totalqty");
		$price=odbc_result($rs,"price");
		
		$update_status=odbc_result($rs,"update_status");
		$order_status=odbc_result($rs,"order_status");
		
		$rd_date=date('Y-m-d', strtotime(odbc_result($rs,"rd_date")));
	 	$rd_sys_update=odbc_result($rs,"rd_sys_update");
		
		$season=odbc_result($rs,"ord_season").odbc_result($rs,"ord_season_year");
		$po_date=date("Y-m-d",strtotime(odbc_result($rs,"cust_po_date")));
		if($po_date=='1970-01-01'){
			$po_date='';
		}


	}

	?>
	
						
		<table id="customer_tbl"><tr>
		
		<td> <span class="label"> CUSTOMER CODE</span></td><td><?php echo $cust_code; ?></td>
		<td> <span class="label">NAME </span></td><td>		<?php echo $cust_name; ?></td>
		<td><span class="label">APEX CODE</span></td>
		<td><?php echo $apex_code;?></td>
		<td><span class="label"> Status </label> </td>
		<td><?php if($order_status==1){ echo "ACTIVE";}else{echo "CANCEL";} ?></td>
		<td><span class="label">SEASON</label></td>
		<td><?php echo $season ?></td>
			
			
		<td><span class="label">IM STATUS</span></td>
		<td><?php echo $im_status;?>
		<input type="hidden" name="im_status" id="im_status" value="<?php echo $im_status;?>" />	
	</td>
		
		</tr>
		</table>
</div>
</div>

	
<!--
<div id="content">
-->
<div >

    <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
	<!-- 
        <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
        <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
      
	   <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
        <li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li>
  -->      
    </ul>
<!--
    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
	
	
		<div class="container-fluid">
			<div class="row-fluid">
			<div class="span12">
				
				<div class="widget">
					<div class="widget-title">
						BASIC
					</div>
					<div class="planned">
									
					</div>
				</div>
			</div>
			</div>
-->		

  <div class="tab-pane active" id="BASIC">
	


<table class="basic" name="basic"  width=100%>		
		<tr>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.cust_po_no=b.cust_po_no) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($cust_po_no=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">CUSTOMER'S PO NO</span></td><td align="left"><?php echo $cust_po_no; ?></td>
				
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.po_ref_no=b.po_ref_no) AND a.order_id=$order_id " )==false){ echo " background-color:#F0C869; ";} elseif($po_ref_no=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">PO REF. NO</span></td><td align="left"><?php echo $po_ref_no; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.order_receive_date=b.order_receive_date AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($order_receive_date=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">ORDER RECEIVE DATE</span></td><td align="left"><?php echo date('Y-m-d', strtotime($order_receive_date)); ?></td>
				
				</tr>
				
				<tr>

				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.cd_date=b.cd_date AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} else{ echo "background-color : #999999;";} ?>">CD DATE</span></td><td align="left"><?php echo date('Y-m-d', strtotime($cd_date)); ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","(a.confirm_status=b.confirm_status) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($confirm_status=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">CONFIRMATION STATUS</span></td><td align="left"><?php echo $confirm_status; ?></td>				
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.order_type=b.order_type AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} else{ echo "background-color : #999999;";} ?>">ORDER TYEP</span></td><td align="left"><?php echo $order_type; ?></td>
			</tr>
			
			<tr>
						
			<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.Priority=b.Priority AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($Priority=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">PRIORITY</span></td><td align="left"><?php echo $Priority; ?> </td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( AND a.cust_item_no=b.cust_item_no) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($cust_item_no=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">CUSTOMER ORDER ITEM NO</span></td><td align="left"><?php echo $cust_item_no; ?></td>
			
				<td  align="right"><span class="label">PO DATE</span></td><td><?php echo $po_date; ?></td>
				
			</tr>
			
			<tr>
			<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.apex_sales_part=b.apex_sales_part) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} else{ echo "background-color : #999999;";} ?>">APEX SALES PART</span></td><td align="left"><?php echo $apex_sales_part; ?></td>			
			<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.old_apex_aritcle=b.old_apex_aritcle AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";}elseif($old_apex_aritcle=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >OLD APEX ARTICLE</span></td><td align="left"><?php echo $old_apex_aritcle; ?></td>
			<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.last=b.last AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} else{ echo "background-color : #999999;";} ?>" >LAST</span></td><td align="left"><?php echo $last; ?></td>
			</tr>
		
			<tr>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.upper_leather_1=b.upper_leather_1) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($upper_leather_1=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>">UPPER LEATHER 1</span></td><td align="left"><?php echo $upper_leather_1; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.upper_leather_2=b.upper_leather_2) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($upper_leather_2=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >UPPER LEATHER 2</span></td><td align="left"><?php echo $upper_leather_2; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( AND a.upper_leather_3=b.upper_leather_3) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($upper_leather_3=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >UPPER LEATHER 3</span></td><td align="left"><?php echo $upper_leather_3; ?></td>
			</tr>
			
			<tr>
						
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","(a.upper_leather_4=b.upper_leather_4) AND a.order_id=$order_id")==false){ echo "background-color:#F0C869;";} elseif($upper_leather_4=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color:#999999;";} ?>">UPPER LEATHER 4</span></td><td align="left"><?php echo $upper_leather_4; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","(  a.upper_leather_5=b.upper_leather_5) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($upper_leather_5=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >UPPER LEATHER 5</span></td><td align="left"><?php echo $upper_leather_5; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.socks=b.socks) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($socks=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >SOCKS</span></td><td align="left"><?php echo $socks; ?></td>
			</tr>
 			
			
			<tr>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.lining=b.lining) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($lining=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >LINING 1</span></td><td align="left"><?php echo $lining; ?> </td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.lining2=b.lining2) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($lining2=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >LINING 2</span></td><td align="left"><?php echo $lining2; ?> </td>
				
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.outsole_article=b.outsole_article) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($outsole_article=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >OUTSOLE ARTICLE</span></td><td align="left"><?php echo $outsole_article; ?>  </td>
			</tr>
			
			<tr>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.PI_no=b.PI_no) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($PI_no=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >PI No.</span></td><td align="left"><?php echo $PI_no; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.agent_responsible=b.agent_responsible) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($agent_responsible=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >AGENT RESPONSIBLE</span></td><td align="left"><?php echo $agent_responsible; ?></td>
			</tr>

			<tr>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","a.currency=b.currency AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($currency=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >CURRENCY</span></td><td align="left"><?php echo $currency; ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.price=b.price) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($price=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >PRICE</span></td><td align="left"><?php echo round($price,2); ?></td>
				<td align="right" ><span class="label" style="<?php if(SeekRecord("tbl_released_order_om a left join tbl_released_order_History b on a.order_id=b.order_id","( a.remarks=b.remarks) AND a.order_id=$order_id")==false){ echo " background-color:#F0C869; ";} elseif($remarks=='' ) { echo "background-color : #F0C869;";} else{ echo "background-color : #999999;";} ?>" >REMARKS</span></td><td align="left"><?php echo $remarks; ?></td>
			</tr>
			
				<tr>
			<?php if($rd_date!='1970-01-01'){
									echo '<td align="right" ><span class="label label-info">REVISED DELIVERY DATE</span></td>
								<td> '. date("Y-m-d", strtotime($rd_date)).'<span class="label label-info"> UPDATED AT </span> '.$rd_sys_update.'</td>';
								}; ?>		
			</tr>	
			
			</tbody>
		</tr>
	
			
	</table>
			
	
	<?php 
	if( SeekRecord("tbl_ref_file_path","[order_id]=$order_id")==true)
	{
	?>
	
			</div>
			</div>
			</div>
					<div class="widget-title">
						<h5> Reference Attachment </h5>
					</div>
				<div class="padded">	
	
			<hr />
			
		<table  width=100%>	
			
			
			<tr>
				<td align="right" ><span class="label">PREV. SHOP ORDER REF.</span></td><td align="left"><?php echo $pre_shop_order_ref; ?></td>
			</tr>
		
			<tr id="rowid">
			
				<td align="center" >PURCHASE ORDER</td>
				<td align="center" > TECHNICAL SHEET</td>
				<td align="center" >PACKING ASSORTMENT</td>
				<td align="center" >CUSTOMER INFO</td>
				<td align="center" >OTHERS</td>
				
				
			</tr>
			<tr>
			<td>
			<table width=90%>
				<tbody>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='PO' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>
				
				</table>
				</td>
				<td>
				<table>
				
				
				<tbody>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='TS' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>
				</table>
				</td>
				<td>
				<table>
				
				
				<tbody>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='PA' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>
				
				</table>
				</td>
				<td>
				<table>
				


				<tbody>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='CI' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>

				</table>
				</td>
				<td>
				<table>
				
				
			
				<tbody>
				<tr>
				
				
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='others' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>	
				
				</table>
				</td>
				
				
			</tr>
		</table>	

		 <?php
	 }
	 
	}
	 ?> 

	 

	 
	 
	 <?php
	
	$sql="SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
	while (odbc_fetch_row($rs)){
	
		$size_region= clean(odbc_result($rs,"size_region"));
		
	    $qty23= clean(odbc_result($rs,"size23"));
		$qty24= clean(odbc_result($rs,"size24"));
		$qty25= clean(odbc_result($rs,"size25"));
		$qty26= clean(odbc_result($rs,"size26"));
		$qty27= clean(odbc_result($rs,"size27"));
		$qty28= clean(odbc_result($rs,"size28"));
		$qty29= clean(odbc_result($rs,"size29"));
		$qty30= clean(odbc_result($rs,"size30"));
		$qty31= clean(odbc_result($rs,"size31"));
		$qty32= clean(odbc_result($rs,"size32"));
		$qty33= clean(odbc_result($rs,"size33"));
		$qty34= clean(odbc_result($rs,"size34"));
		$qty35= clean(odbc_result($rs,"size35"));
		$qty36= clean(odbc_result($rs,"size36"));
		$qty37= clean(odbc_result($rs,"size37"));
		$qty38= clean(odbc_result($rs,"size38"));
		$qty39= clean(odbc_result($rs,"size39"));
		$qty40= clean(odbc_result($rs,"size40"));
		$qty41= clean(odbc_result($rs,"size41"));
		$qty42= clean(odbc_result($rs,"size42"));
		$qty43= clean(odbc_result($rs,"size43"));
		$qty44= clean(odbc_result($rs,"size44"));
		$qty45= clean(odbc_result($rs,"size45"));
		$qty46= clean(odbc_result($rs,"size46"));
		$qty47= clean(odbc_result($rs,"size47"));
		$qty48= clean(odbc_result($rs,"size48"));
		
	}

	?>
<hr />

</div>
</div>
</div>
					<div class="widget-title">
						<h5 class="title"> Input Size wise Quantity</h5>
					</div>
				<div class="padded">	
	

	
	<table align="center" class="Assqty" width=100%>	
	
		<tr>	<td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" <?php 
                if ($size_region == "EUR") { echo " checked"; } 
                ?> value="EUR"/> EUR</label>

	<label style="background-color:#D5E7F8"><input type="radio" name="size_region"
	<?php 
                if ($size_region == "US") { echo " checked"; } 
    ?> value="US"/> US</label>
    	<label style="background-color:#D5E7F8"><input type="radio" name="size_region"
	<?php 
                if ($size_region == "JP") { echo " checked"; } 
    ?> value="JP"/> JP</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region"
	<?php 
                if ($size_region == "UK") { echo " checked"; } 
    ?> value="UK"/> UK</label>
		</td>
	<!--
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" value="EUR" checked /> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>
	-->
	
	<th align="center" >
                                            <label style="background-color:#B3B3B3" >23</label>
                                            <label style="background-color:#D5E7F8">1</label>
                                            <label style="background-color:#DAF7A6">15</label>
											 <label style="background-color:#D5E7F8">1</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >24</label>
                                            <label style="background-color:#D5E7F8">2</label>
                                            <label style="background-color:#DAF7A6">16</label>
											<label style="background-color:#D5E7F8">2</label>

                                        </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >25</label>
                                            <label style="background-color:#D5E7F8">3</label>
                                            <label style="background-color:#DAF7A6">17</label>
											 <label style="background-color:#D5E7F8">3</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >26</label>
                                            <label style="background-color:#D5E7F8">3.5</label>
                                            <label style="background-color:#DAF7A6">18</label>
											<label style="background-color:#D5E7F8">3.5</label>

                                        </th>

										<th align="center" >
                                            <label style="background-color:#B3B3B3" >27</label>
                                            <label style="background-color:#D5E7F8">4</label>
                                            <label style="background-color:#DAF7A6">19</label>
											 <label style="background-color:#D5E7F8">4</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >28</label>
                                            <label style="background-color:#D5E7F8">4.5</label>
                                            <label style="background-color:#DAF7A6">20</label>
											<label style="background-color:#D5E7F8">4.5</label>

                                        </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >29</label>
                                            <label style="background-color:#D5E7F8">5</label>
                                            <label style="background-color:#DAF7A6">21</label>
											<label style="background-color:#D5E7F8">5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >30</label>
                                            <label style="background-color:#D5E7F8">5.5</label>
                                            <label style="background-color:#DAF7A6">21.5</label>
											 <label style="background-color:#D5E7F8">5.5</label>

                                        </th>


                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >31</label>
                                            <label style="background-color:#D5E7F8">6</label>
                                            <label style="background-color:#DAF7A6">22</label>
											<label style="background-color:#D5E7F8">6</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >32</label>
                                            <label style="background-color:#D5E7F8">6.5</label>
                                            <label style="background-color:#DAF7A6">22.5</label>
											<label style="background-color:#D5E7F8">6.5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >33</label>
                                            <label style="background-color:#D5E7F8">7</label>
                                            <label style="background-color:#DAF7A6">23</label>
											 <label style="background-color:#D5E7F8">7</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >34</label>
                                            <label style="background-color:#D5E7F8">7.5</label>
                                            <label style="background-color:#DAF7A6">23.5</label>
											 <label style="background-color:#D5E7F8">7.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >35</label>
                                            <label style="background-color:#D5E7F8">8</label>
                                            <label style="background-color:#DAF7A6">24</label>
											<label style="background-color:#D5E7F8">8</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >36</label>
                                            <label style="background-color:#D5E7F8">8.5</label>
                                            <label style="background-color:#DAF7A6">24.5</label>
											<label style="background-color:#D5E7F8">8.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >37</label>
                                            <label style="background-color:#D5E7F8">9</label>
                                            <label style="background-color:#DAF7A6">25</label>
											<label style="background-color:#D5E7F8">9</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >38</label>
                                            <label style="background-color:#D5E7F8">9.5</label>
                                            <label style="background-color:#DAF7A6">25.5</label>
											<label style="background-color:#D5E7F8">9.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >39</label>
                                            <label style="background-color:#D5E7F8">10</label>
                                            <label style="background-color:#DAF7A6">26</label>
											<label style="background-color:#D5E7F8">10</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >40</label>
                                            <label style="background-color:#D5E7F8">10.5</label>
                                            <label style="background-color:#DAF7A6">26.5</label>
											<label style="background-color:#D5E7F8">10.5</label>


                                        </th>

                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >41</label>
                                            <label style="background-color:#D5E7F8">11</label>
                                            <label style="background-color:#DAF7A6">27</label>
											<label style="background-color:#D5E7F8">11</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >42</label>
                                            <label style="background-color:#D5E7F8">11.5</label>
                                            <label style="background-color:#DAF7A6">27.5</label>
											<label style="background-color:#D5E7F8">11.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >43</label>
                                            <label style="background-color:#D5E7F8">12</label>
                                            <label style="background-color:#DAF7A6">28</label>
											<label style="background-color:#D5E7F8">12</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >44</label>
                                            <label style="background-color:#D5E7F8">13</label>
                                            <label style="background-color:#DAF7A6">28.5</label>
											<label style="background-color:#D5E7F8">13</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >45</label>
                                            <label style="background-color:#D5E7F8">14</label>
                                            <label style="background-color:#DAF7A6">29</label>
											<label style="background-color:#D5E7F8">14</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >46</label>
                                            <label style="background-color:#D5E7F8">15</label>
                                            <label style="background-color:#DAF7A6">29.5</label>
											<label style="background-color:#D5E7F8">15</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >47</label>
                                            <label style="background-color:#D5E7F8">16</label>
                                            <label style="background-color:#DAF7A6">30</label>
											 <label style="background-color:#D5E7F8">16</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >48</label>
                                            <label style="background-color:#D5E7F8">17</label>
                                            <label style="background-color:#DAF7A6">30.5</label>
											<label style="background-color:#D5E7F8">17</label>

                                        </th>
				
	</tr>
	
	<tr>
	<td>Qty
	</td>
		<?php
		for($r=23;$r<49;$r++){
		$field="size".$r;
		echo "<td >". odbc_result($rs,$field) ."</td>";
		}
		
		?>
	</tr>
	
	
	</table>
	
	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2" style="text-align:right;" ><strong><h4> Total Quantity</h4></strong> </div>
	<div class="span2"> <input class="input-small" type="text" id="total" name="total"  value="<?php echo $totalqty; ?>"  readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>


	<?php
	if(SeekRecord("tbl_packing_assortment_om","order_id=$order_id")==true)
	{
	?>
	
	</div>
	</div>
	</div>
					<div class="widget-title">
						<h5>Basic</h5>
					</div>
				<div class="padded">	
	<table align="center" id="ass_tbl" width=100%>	
	

	<tbody>
	
	
	
	<tr style="vartical-align:center;" class="rowtitle" >
	
	
			<th class="input-small" align="center" style="background-color:#B3B3B3" >
				Assort<br />.code
			</th>
			<th class="input-small" align="center" style="background-color:#D5E7F8" >
				Pair/ Carton
			</th>
			                            <th align="center">
                                            <label style="background-color:#B3B3B3" >23</label>
                                            <label style="background-color:#D5E7F8">1</label>
                                            <label style="background-color:#DAF7A6">15</label>

                                        </th>
                                        <th align="center">
                                            <label style="background-color:#B3B3B3" >24</label>
                                            <label style="background-color:#D5E7F8">2</label>
                                            <label style="background-color:#DAF7A6">16</label>

                                        </th>
				                          <th align="center">
                                            <label style="background-color:#B3B3B3" >25</label>
                                            <label style="background-color:#D5E7F8">3</label>
                                            <label style="background-color:#DAF7A6">17</label>

                                        </th>
                                        <th align="center">
                                            <label style="background-color:#B3B3B3" >26</label>
                                            <label style="background-color:#D5E7F8">3.5</label>
                                            <label style="background-color:#DAF7A6">18</label>

                                        </th>
			                          <th align="center">
                                            <label style="background-color:#B3B3B3" >27</label>
                                            <label style="background-color:#D5E7F8">4</label>
                                            <label style="background-color:#DAF7A6">19</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >28</label>
                                            <label style="background-color:#D5E7F8">4.5</label>
                                            <label style="background-color:#DAF7A6">20</label>

                                        </th>
				                          <th align="center" >
                                            <label style="background-color:#B3B3B3" >29</label>
                                            <label style="background-color:#D5E7F8">5</label>
                                            <label style="background-color:#DAF7A6">21</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >30</label>
                                            <label style="background-color:#D5E7F8">5.5</label>
                                            <label style="background-color:#DAF7A6">21.5</label>

                                        </th>
                                       <th align="center" >
                                            <label style="background-color:#B3B3B3" >27</label>
                                            <label style="background-color:#D5E7F8">4</label>
                                            <label style="background-color:#DAF7A6">19</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >28</label>
                                            <label style="background-color:#D5E7F8">4.5</label>
                                            <label style="background-color:#DAF7A6">20</label>

                                        </th>
				                          <th align="center" >
                                            <label style="background-color:#B3B3B3" >29</label>
                                            <label style="background-color:#D5E7F8">5</label>
                                            <label style="background-color:#DAF7A6">21</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >30</label>
                                            <label style="background-color:#D5E7F8">5.5</label>
                                            <label style="background-color:#DAF7A6">21.5</label>

                                        </th>

			                            <th align="center" >
                                            <label style="background-color:#B3B3B3" >27</label>
                                            <label style="background-color:#D5E7F8">4</label>
                                            <label style="background-color:#DAF7A6">19</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >28</label>
                                            <label style="background-color:#D5E7F8">4.5</label>
                                            <label style="background-color:#DAF7A6">20</label>

                                        </th>
				                          <th align="center" >
                                            <label style="background-color:#B3B3B3" >29</label>
                                            <label style="background-color:#D5E7F8">5</label>
                                            <label style="background-color:#DAF7A6">21</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >30</label>
                                            <label style="background-color:#D5E7F8">5.5</label>
                                            <label style="background-color:#DAF7A6">21.5</label>

                                        </th>


                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >31</label>
                                            <label style="background-color:#D5E7F8">6</label>
                                            <label style="background-color:#DAF7A6">22</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >32</label>
                                            <label style="background-color:#D5E7F8">6.5</label>
                                            <label style="background-color:#DAF7A6">22.5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >33</label>
                                            <label style="background-color:#D5E7F8">7</label>
                                            <label style="background-color:#DAF7A6">23</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >34</label>
                                            <label style="background-color:#D5E7F8">7.5</label>
                                            <label style="background-color:#DAF7A6">23.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >35</label>
                                            <label style="background-color:#D5E7F8">8</label>
                                            <label style="background-color:#DAF7A6">24</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >36</label>
                                            <label style="background-color:#D5E7F8">8.5</label>
                                            <label style="background-color:#DAF7A6">24.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >37</label>
                                            <label style="background-color:#D5E7F8">9</label>
                                            <label style="background-color:#DAF7A6">25</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >38</label>
                                            <label style="background-color:#D5E7F8">9.5</label>
                                            <label style="background-color:#DAF7A6">25.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >39</label>
                                            <label style="background-color:#D5E7F8">10</label>
                                            <label style="background-color:#DAF7A6">26</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >40</label>
                                            <label style="background-color:#D5E7F8">10.5</label>
                                            <label style="background-color:#DAF7A6">26.5</label>


                                        </th>

                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >41</label>
                                            <label style="background-color:#D5E7F8">11</label>
                                            <label style="background-color:#DAF7A6">27</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >42</label>
                                            <label style="background-color:#D5E7F8">11.5</label>
                                            <label style="background-color:#DAF7A6">27.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >43</label>
                                            <label style="background-color:#D5E7F8">12</label>
                                            <label style="background-color:#DAF7A6">28</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >44</label>
                                            <label style="background-color:#D5E7F8">13</label>
                                            <label style="background-color:#DAF7A6">28.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >45</label>
                                            <label style="background-color:#D5E7F8">14</label>
                                            <label style="background-color:#DAF7A6">29</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >46</label>
                                            <label style="background-color:#D5E7F8">15</label>
                                            <label style="background-color:#DAF7A6">29.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >47</label>
                                            <label style="background-color:#D5E7F8">16</label>
                                            <label style="background-color:#DAF7A6">30</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >48</label>
                                            <label style="background-color:#D5E7F8">17</label>
                                            <label style="background-color:#DAF7A6">30.5</label>

                                        </th>
	<th align="center" style="background-color:#B3B3B3" >
				No. Of Carton
			</th>
			<th align="center" style="background-color:#D5E7F8" >
				Pair Qty
			</th>			

			
	</tr>
	
	
	<tr>

	
	<?php
	
	$sql="SELECT * FROM tbl_packing_assortment_om WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
	$pa_id=0;
	while (odbc_fetch_row($rs)){
	
		$ass_code= clean(odbc_result($rs,"ass_code"));
		$pair_per_carton= clean(odbc_result($rs,"pair_per_carton"));
		$carton_qty= clean(odbc_result($rs,"carton_qty"));
		$pair_qty=$pair_per_carton*$carton_qty;

		$qty_pa23= clean(odbc_result($rs,"qty_pa23"));
		$qty_pa24= clean(odbc_result($rs,"qty_pa24"));
		$qty_pa25= clean(odbc_result($rs,"qty_pa25"));
		$qty_pa26= clean(odbc_result($rs,"qty_pa26"));
		
		$qty_pa27= clean(odbc_result($rs,"qty_pa27"));
		$qty_pa28= clean(odbc_result($rs,"qty_pa28"));
		$qty_pa29= clean(odbc_result($rs,"qty_pa29"));
		$qty_pa30= clean(odbc_result($rs,"qty_pa30"));
		

		$qty_pa31= clean(odbc_result($rs,"qty_pa31"));
		$qty_pa32= clean(odbc_result($rs,"qty_pa32"));
		$qty_pa33= clean(odbc_result($rs,"qty_pa33"));
		$qty_pa34= clean(odbc_result($rs,"qty_pa34"));
		$qty_pa35= clean(odbc_result($rs,"qty_pa35"));
		$qty_pa36= clean(odbc_result($rs,"qty_pa36"));
		$qty_pa37= clean(odbc_result($rs,"qty_pa37"));
		$qty_pa38= clean(odbc_result($rs,"qty_pa38"));
		$qty_pa39= clean(odbc_result($rs,"qty_pa39"));
		$qty_pa40= clean(odbc_result($rs,"qty_pa40"));
		$qty_pa41= clean(odbc_result($rs,"qty_pa41"));
		$qty_pa42= clean(odbc_result($rs,"qty_pa42"));
		$qty_pa43= clean(odbc_result($rs,"qty_pa43"));
		$qty_pa44= clean(odbc_result($rs,"qty_pa44"));
		$qty_pa45= clean(odbc_result($rs,"qty_pa45"));
		$qty_pa46= clean(odbc_result($rs,"qty_pa46"));
		$qty_pa47= clean(odbc_result($rs,"qty_pa47"));
		$qty_pa48= clean(odbc_result($rs,"qty_pa48"));

		echo "<td align='center' >". $ass_code ."</td>";
		echo "<td align='center' >". $pair_per_carton ."</td>";

		for($r=23;$r<49;$r++){
		$field="qty_pa".$r;
		echo "<td align='center' >". odbc_result($rs,$field) ."</td>";
		}
		echo "<td align='center' >". $carton_qty ."</td>";
		echo "<td align='center' >". $pair_qty ."</td>";
		echo '</tr></tr>';
		
		
	$pa_id++;	
	} // packing assortment loop end
	echo "</tr></table>";
	}
	?>
		 </div>
	

	</div>
	