
<?php

include('../../admin/connection.php');
//include('include/function_common.php');

$user_id=trim($_GET["user_id"]);
$order_id=trim($_GET["order_id"]);
	
	if(isset($order_id)==true)	{
	
$sql="SELECT *  FROM [tbl_order]  WHERE [update_status]<>0 AND [order_id]=$order_id";

  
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
		
		$rd_date=odbc_result($rs,"rd_date");
		$rd_sys_update=odbc_result($rs,"rd_sys_update");
		
		
		$sample_order_no=odbc_result($rs,"sample_order_no");
		
		$season=odbc_result($rs,"ord_season").odbc_result($rs,"ord_season_year");
		
		
		$SOCKS_LABEL=odbc_result($rs,"SOCKS_LABEL");
		$SHOE_BOX=odbc_result($rs,"SHOE_BOX");

		$HANG_TAG=odbc_result($rs,"HANG_TAG");
		$LEAFLET=odbc_result($rs,"LEAFLET");
		$ANTIFURTO=odbc_result($rs,"ANTIFURTO");
		
		   $PICTOGRAM_INFO=odbc_result($rs,"PICTOGRAM_INFO");

		   $shoe_box_size=odbc_result($rs, "shoe_box_size");
		 $pack_assort=odbc_result($rs, "pack_assort");
		          
                        $stampa_upper1 = odbc_result($rs, "stampa_upper1");
                $stampa_upper2 = odbc_result($rs, "stampa_upper2");
                $stampa_upper3 = odbc_result($rs, "stampa_upper3");
                $stampa_upper4 = odbc_result($rs, "stampa_upper4");
                $stampa_upper5 = odbc_result($rs, "stampa_upper5");
                $stampa_lining1 = odbc_result($rs, "stampa_lining1");
                $stampa_lining2 = odbc_result($rs, "stampa_lining2");
                $stampa_socks = odbc_result($rs, "stampa_socks");
                $stampa_sole = odbc_result($rs, "stampa_sole");
				
				$ts_remarks=odbc_result($rs,"ts_remarks");


				$PREFISSO=odbc_result($rs, "PREFISSO");
				$NORDCLI=odbc_result($rs, "NORDCLI");
				$NRIGOCL=odbc_result($rs, "NRIGOCL");
                
                    
                
                    
		
		$po_date=date("Y-m-d",strtotime(odbc_result($rs,"cust_po_date")));
		if($po_date=='1970-01-01'){
			$po_date='';
		}
	}

	?>
	
	<div class="panel panel-success">
	
	<div class="panel-heading">
	
	<div class="row">
		<div class="col-md-5">
			<span class="label ">CUSTOMER :</span> <?php echo $cust_code.' - '.$cust_name .' ['.$apex_code.']'; ?>
		</div>
		<div class="col-md-2">
			<span class="label ">SEASON</span> <?php echo $season; ?>
		</div>
		<div class="col-md-2">
			<span class="label ">STATUS</span> <?php if($order_status==1){ echo "ACTIVE";}else{echo "CANCEL";} ?>
		</div>
		
		<div class="col-md-3">
			<span class="label ">IB STATUS</span> <?php echo $im_status; ?>
		</div>
	</div><!-- .row-->
	
</div>

<div class="panel-body ">

		<div class="widget">
			<div class="widget-title">
			<h5> Reference Attachment </h5>
			</div>
			<div class="padded table-responsive">

        <table class="basic" name="basic"  width=100%>		
		<tr>
				<td align="right" ><span class="label">CUSTOMER'S PO NO</span></td><td align="left"><?php echo $cust_po_no; ?></td>
				<td align="right" ><span class="label">PO REF. NO</span></td><td align="left"><?php echo $po_ref_no; ?></td>
				<td align="right" ><span class="label">ORDER RECEIVE DATE</span></td><td align="left"><?php echo date('Y-m-d', strtotime($order_receive_date)); ?></td>
				<td rowspan="8">
					<a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
							<img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 150px; width:auto;" id="article_pic"/>
						</a>
				</td>
				</tr>
				
				<tr>

				<td align="right" ><span class="label">CUSTOMER DELIVERY DATE</span></td><td align="left"><?php echo date('Y-m-d', strtotime($cd_date)); ?></td>
				<td align="right" ><span class="label">CONFIRMATION STATUS</span></td><td align="left"><?php echo $confirm_status; ?></td>				
				<td align="right" ><span class="label">ORDER TYEP</span></td><td align="left"><?php echo $order_type; ?></td>
			</tr>
			
			<tr>
						
			<td align="right" ><span class="label">PRIORITY</span></td><td align="left"><?php echo $Priority; ?> </td>
				<td align="right" ><span class="label">CUSTOMER ORDER ITEM NO</span></td><td align="left"><?php echo $cust_item_no; ?></td>
				
				<td align="right" ><span class="label">PO DATE</span></td><td align="left"><?php echo $po_date; ?></td>
				
				
				
								
			</tr>
			
			<tr>
			<td align="right" ><span class="label">APEX SALES PART</span></td><td align="left"><?php echo $apex_sales_part; ?></td>			
			<td align="right" ><span class="label">OLD APEX ARTICLE</span></td><td align="left"><?php echo $old_apex_aritcle; ?></td>
			<td align="right" ><span class="label">LAST</span></td><td align="left"><?php echo $last; ?></td>
			</tr>
		
			<tr>
				<td align="right" ><span class="label">UPPER LEATHER 1</span></td><td align="left"><?php echo $upper_leather_1; ?> <span class="label label-info"><?php echo $stampa_upper1; ?></span></td>
				<td align="right" ><span class="label">UPPER LEATHER 2</span></td><td align="left"><?php echo $upper_leather_2; ?><span class="label label-info"><?php echo $stampa_upper2; ?></span></td>
				<td align="right" ><span class="label">UPPER LEATHER 3</span></td><td align="left"><?php echo $upper_leather_3; ?><span class="label label-info"><?php echo $stampa_upper3; ?></span></td>
			</tr>
			
			<tr>
						
				<td align="right" ><span class="label">UPPER LEATHER 4</span></td><td align="left"><?php echo $upper_leather_4; ?><span class="label label-info"><?php echo $stampa_upper4; ?></span></td>
				<td align="right" ><span class="label">UPPER LEATHER 5</span></td><td align="left"><?php echo $upper_leather_5; ?><span class="label label-info"><?php echo $stampa_upper5; ?></span></td>
				<td align="right" ><span class="label">SOCKS</span></td><td align="left"><?php echo $socks; ?><span class="label label-info"><?php echo $stampa_socks; ?></span></td>
			</tr>
 			
			
			<tr>
				<td align="right" ><span class="label">LINING 1</span></td><td align="left"><?php echo $lining; ?> <span class="label label-info"><?php echo $stampa_lining1; ?></span></td>
				<td align="right" ><span class="label">LINING 2</span></td><td align="left"><?php echo $lining2; ?> <span class="label label-info"><?php echo $stampa_lining2; ?></span></td>
				
				<td align="right" ><span class="label">OUTSOLE ARTICLE</span></td><td align="left"><?php echo $outsole_article; ?>  <span class="label label-info"><?php echo $stampa_sole; ?></span></td>
			</tr>
			
			<tr>
				<td align="right" ><span class="label">PI No.</span></td><td align="left"><?php echo $PI_no; ?></td>
				<td align="right" ><span class="label">AGENT RESPONSIBLE</span></td><td align="left"><?php echo $agent_responsible; ?></td>
			</tr>
		
		
		
			<tr>
				<td align="right" ><span class="label">CURRENCY</span></td><td align="left"><?php echo $currency; ?></td>
				<td align="right" ><span class="label">PRICE</span></td><td align="left"><?php echo round($price,2); ?></td>
				<td align="right" ><span class="label">REMARKS</span></td><td align="left"><?php echo $remarks; ?></td>
			</tr>
			<tr>
			<?php if($rd_date!=''){
									echo '<td align="right" ><span class="label label-info">REVISED DELIVERY DATE</span></td>
								<td> '. date("Y-m-d", strtotime($rd_date)).'<span class="label label-info"> UPDATED AT </span> '.$rd_sys_update.'</td>';
								}; ?>
		
			<td align="right" ><span class="label">SRF NO. </span></td><td align="left"><?php echo $sample_order_no; ?></td>
			</tr>
			
			</tbody>
		</tr>
		
		
	</table>
	</div>
	</div>

	<?php 

	if( $PREFISSO!="" && $NORDCLI!="" && $NRIGOCL!=""){
					if(SeekRecord("MDL_V_CUSTOMER_ORDER","PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL")==true){
					echo '<a target = "_blank" href="mdl_order.php?PREFISSO='.$PREFISSO.'&NORDCLI='.$NORDCLI.'&NRIGOCL='.$NRIGOCL.'">';
									echo " MDL PO [Apex Ver] ";
									echo "</a>";	
					}
					
				}

	if( SeekRecord("tbl_ref_file_path","[order_id]=$order_id")==true)
	{
	?>
		
		<div class="widget">
			<div class="widget-title">
			<h5> <span class="label">PREV. SHOP ORDER REF.</span></td><td align="left"><?php echo $cust_po_no; ?> </h5>
			</div>
			<div class="padded table-responsive">
			
		
		
			
		<table class="table"  width=100%>	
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
	</div>
		
</div>
	 <?php
	 }
	 
	}
	 ?> 

	 

	 
	 
	 <?php
	
	$sql="SELECT * FROM tbl_order_quantity WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
	while (odbc_fetch_row($rs)){
	
		$size_region= clean(odbc_result($rs,"size_region"));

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

	<div class="widget">
		<div class="widget-title">
			<h5 class="title"> Input Size wise Quantity</h5>
		</div>
		
		<div class="padded table-responsive">
			<table align="center" class="Assqty" width=100%>
				<tr>
					<td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" <?php 
                if ($size_region == "EUR") { echo " checked"; } 
                ?> value="EUR"/> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region"
	<?php 
                if ($size_region == "US") { echo " checked"; } 
    ?> value="US"/> US</label>
		</td>
	<!--
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" value="EUR" checked /> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>
	-->
	
		<td align="center" >
			<label style="background-color:#B3B3B3" >31</label>
			<label style="background-color:#D5E7F8">6</label>
			
		<td align="center" >
			<label style="background-color:#B3B3B3" >32</label>
			<label style="background-color:#D5E7F8">6.5</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >33</label>
			<label style="background-color:#D5E7F8">7</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >34</label>
			<label style="background-color:#D5E7F8">7.5</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >35</label>
			<label style="background-color:#D5E7F8">8</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >36</label>
			<label style="background-color:#D5E7F8">8.5</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >37</label>
			<label style="background-color:#D5E7F8">9</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >38</label>
			<label style="background-color:#D5E7F8">9.5</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >39</label>
			<label style="background-color:#D5E7F8">10</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >40</label>
			<label style="background-color:#D5E7F8">10.5</label>

		</td>

		<td align="center" >
			<label style="background-color:#B3B3B3" >41</label>
			<label style="background-color:#D5E7F8">11</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >42</label>
			<label style="background-color:#D5E7F8">11.5</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >43</label>
			<label style="background-color:#D5E7F8">12</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >44</label>
			<label style="background-color:#D5E7F8">13</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >45</label>
			<label style="background-color:#D5E7F8">14</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >46</label>
			<label style="background-color:#D5E7F8">15</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >47</label>
			<label style="background-color:#D5E7F8">16</label>

		</td>
		<td align="center" >
			<label style="background-color:#B3B3B3" >48</label>
			<label style="background-color:#D5E7F8">17</label>
		</td>	
	</tr>
	
	<tr>
	<td>Qty
	</td>
		<?php
		for($r=31;$r<49;$r++){
		$field="size".$r;
		echo "<td align='center' >". odbc_result($rs,$field) ."</td>";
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
	if(SeekRecord("tbl_packing_assortment","order_id=$order_id")==true)
	{
	?>
	

						<h5>Basic</h5>

	<table align="center" id="ass_tbl" width=100%>	
	<tbody>

	<tr style="vartical-align:center;" class="rowtitle" >
	
	
			<th class="input-small" align="center" style="background-color:#B3B3B3" >
				Assort<br />.code
			</th>
			<th class="input-small" align="center" style="background-color:#D5E7F8" >
				Pair/ Carton
			</th>

			
			<th align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				
			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						

			</th>

			<th align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>


			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						

			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
				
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
	
	$sql="SELECT * FROM tbl_packing_assortment WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
	$pa_id=0;
	while (odbc_fetch_row($rs)){
	
		$ass_code= clean(odbc_result($rs,"ass_code"));
		$pair_per_carton= clean(odbc_result($rs,"pair_per_carton"));
		$carton_qty= clean(odbc_result($rs,"carton_qty"));
		$pair_qty=$pair_per_carton*$carton_qty;
		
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

		for($r=31;$r<49;$r++){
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

		echo '<img src="'.$pack_assort.'">';
	
	?>
		 </div>
		</div>
		
	<div class="panel panel-default">
	
	<div class="panel-heading">
	<h5>SOCKS LABEL AND TAG INFO</h5>
	</div>
	
	<div class="panel-body">
		<div class="row-fluid">
				<div class="col-md-2"><span class="label pull-right">SOCKS LABEL</span></div>
				<div class="col-md-4"><?php echo $SOCKS_LABEL;?></div>
				<div class="col-md-2"><span class="label pull-right">SHOE BOX</span></div>
				<div class="col-md-4"><?php echo $SHOE_BOX;?></div>
			</div>
			<div class="row-fluid">
				<div class="col-md-2"><span class="label pull-right">HANG TAG</span></div>
				<div class="col-md-4"><?php echo $HANG_TAG;?></div>
				
				<div class="col-md-2"><span class="label pull-right">LEAFLET</span></div>
				<div class="col-md-1"><?php echo $LEAFLET;?></div>
			
				<div class="col-md-2"><span class="label pull-right">ANTIFURTO</span></div>
				<div class="col-md-1"><?php echo $ANTIFURTO;?></div>
			</div>
			<div class="row-fluid">
										<div class="col-md-2">
											<span class="label pull-right">PICTOGRAM INFO</span>
										</div>
										<div class="col-md-6"><?php echo $PICTOGRAM_INFO;?></div>										
									<div class="col-md-2">
											<span class="label pull-right">Shoe Box Size</span>
										</div>
										<div class="col-md-2"><?php echo $shoe_box_size;?></div>										
									</div>
		</div>
		
		<div class="row-fluid">
				<div class="col-md-12">
					<div class="widget">
						<div class="widget-title">
							TS Remarks :
						</div>
						<div class="padded">
							<?php echo $ts_remarks; ?>
						</div>
					</div>
				
				</div>
			</div>
	
	</div>
	

	</div>
	
	
	<?php
	
function SeekRecord($Table,$Condition)
{
include('../../admin/connection.php');

	if(isset($Table)){
		if(isset($Condition)){
			$query="SELECT * FROM $Table WHERE $Condition";
		}else{
		$query="SELECT * FROM $Table";
		}

		$result=odbc_exec($conn_db,$query);
		$num= best_odbc_num_rows($result);
		if($num>0){
			return true;
		}else{
			return false;
		}
	}
}

	function clean($str) {
		$str = @trim($str);
		if(get_magic_quotes_gpc()) {
			$str = stripslashes($str);
		}
		return mysql_real_escape_string($str);
	}

function best_odbc_num_rows($r1)  {

ob_start(); // block printing table with results

(int)$number=odbc_result_all($r1);

ob_clean(); // block printing table with results

return $number;

}

	?>