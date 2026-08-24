
<?php

if(isset($_GET["token"]) && $_GET["token"]=="bom_material_excel"){
	
	require_once('../admin/auth.php');
	
	$condition="";
	if(isset($_GET["BOM_NO"]) && $_GET["BOM_NO"]!=""){
		$BOM_NO=$_GET["BOM_NO"];
		$condition.=" AND bom_no=$BOM_NO ";
	}
	if(isset($_GET["Last"]) && $_GET["Last"]!=""){
		$Last=$_GET["Last"];
		$condition.=" AND Last='$Last' ";
	}
	if(isset($_GET["APEX_SALES_PART"]) && $_GET["APEX_SALES_PART"]!=""){
		$APEX_SALES_PART=$_GET["APEX_SALES_PART"];
		$condition.=" AND APEX_SALES_PART like('$APEX_SALES_PART%') ";
	}
	
	
	
$sec='all';
		include('../admin/connection.php');
		include('../include/function_common.php');
	
	
	$query=" select distinct BOM_NO, APEX_SALES_PART, [last] from tbl_bom where sl is not null  ".$condition;
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query;
	
	$r=odbc_exec($conn_db,$query);
	
	?>
		<a class="btn btn-success" href="bom_excel_export_image.php" target="_Blank" >Export To Excel</a>
	<?php
	$table='';
	$table= '<table class="table table-bordered table-condensed" id="bom_with_price_dtls">';
	$total_cost=0;		
	while(odbc_fetch_row($r)){
		$bom_no=odbc_result($r,"BOM_NO");
		$APEX_SALES_PART=odbc_result($r,"APEX_SALES_PART");
		$last=odbc_result($r,"last");
		$part_chk='';
		
		$table.= '
				<tr><td>BOM NO :</td><td>'.$bom_no.'</td><td></td><td>ARTICLE :</td><td>'.$APEX_SALES_PART.'</td><td> LAST : </td><td>'.$last.'</td><td></td></tr>';
		
		$table.= '<tr>
					<th>IMAGE</th>
					<th>ELEMENT</th>
					<th>MATERIAL</th>
					<th>MATERIAL DESC</th>
					<th>CONSUMPTION</th>
					<th>RATE</th>
					<th>COST</th>
					<th>UOM</th>
					
				</tr>
			
			
			';
		
		$sql="select * from tbl_bom  where BOM_NO='$bom_no'";
		$total_cost=0;	  
		$rs=odbc_exec($conn_db, $sql);
		$rs2=odbc_exec($conn_db, $sql);
		$rows=best_odbc_num_rows($rs2);	
		while (odbc_fetch_row($rs))
		{
			$sl=odbc_result($rs,"SL");
			//$code=odbc_result($rs,"CODE");
			$element=odbc_result($rs,"ELEMENT");
			$material=trim(odbc_result($rs,"MATERIAL"));
			$MATERIALDESC=odbc_result($rs,"MATERIALDESC");
			//$STARTING_CODE=odbc_result($rs,"STARTING_CODE");
			$um=odbc_result($rs,"UOM");
			$quantity=round(odbc_result($rs,"QUANTITY"),3);
			//$element_type=odbc_result($rs,"ELEMENT_TYPE");
			$rate='';
			// fetch rate from IFS 
			//function src: function_common;
			//$rate=get_latest_purchase_price_ifs($material); 
			
			$qry=" SELECT M3.COST, ifsapp.Inventory_Part_API.Get_Unit_Meas('UNIT1',m3.PART_NO) UoM
                      FROM IFSAPP.INVENTORY_TRANSACTION_HIST2 M3
                     WHERE M3.DATE_CREATED <=
                           trunc(sysdate)
                       AND M3.DIRECTION != '0' and 
                          M3.CONTRACT  ='UNIT1'
                          AND m3.TRANSACTION_CODE in( 'ARRTRAN','ARRIVAL')
                       AND M3.TRANSACTION_ID =
                           (SELECT MAX(M4.TRANSACTION_ID)
                              FROM IFSAPP.INVENTORY_TRANSACTION_HIST2 M4
                             WHERE M4.DATE_CREATED <=
                                   trunc(sysdate)
                               AND M3.PART_NO = M4.PART_NO
                               AND M4.DIRECTION != '0' and 
                             M4.CONTRACT ='UNIT1'
                           AND M4.TRANSACTION_CODE in( 'ARRTRAN','ARRIVAL'))
                           and m3.PART_NO='$material'";
			$rr=odbc_exec($conn_ifs,$qry);
			$rate= odbc_result($rr,"COST");
			
			
			
			
			if($rate==''){
			$rate=0;
			}
			$total_cost+=$rate*$quantity;
			$table.= '<tr>';
			if($part_chk!=$APEX_SALES_PART){
				$table.= '	<td rowspan='.$rows.'><img class="image-responsive" style="width:150px; height:auto;" src="AW16_article_image/'.$APEX_SALES_PART.'.jpg" /></td>';
				$part_chk=$APEX_SALES_PART;
			}
			$table.= '<td>'.$element.'</td>
					<td>'.$material.'</td>
					<td>'.$MATERIALDESC.'</td>
					<td>'.$quantity.'</td>
					<td>'.round($rate,3).'</td>
					<td>'.round($rate*$quantity,3).'</td>
					<td>'.$um.'</td>';
			
			$table.= '		
				</tr>
			';
			
		}

	$table.=  '<tr>
					<td colspan=6>Total Cost</td>
					<td>'.round($total_cost,3).'</td>
					<td></td>
					
				</tr>
			
			';
		
	}

		$table.= '</table>';
		
		
	echo '<div class="widget">'. $table.'</div>';
exit;	
}



function bom_search_excel(){
	include('admin/connection.php');
	$sql="select distinct last from tbl_bom";
	$rs=odbc_exec($conn_db,$sql);
	?>
	<div class="sidebar">
		<ul>				
			<li  style="text-align:center;">
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
			</li>

			<div id="load" class="table-responsive"></div>
		</ul>
	</div>

	<div class="main-area">
		<div class="table-content">
			<div class="row-fluid">
				<div class="col-md-3">
					<div class="widget">
						<div class="widget-title">
							Search
						</div>
						<div class="padded">
							<table class="table">
								<tr>
									<td>Last</td>
									<td>

										<select name="Last" id="Last">
											<option></option>
											<?php
												
												while(odbc_fetch_row($rs)){
													echo '<option value="'.odbc_result($rs,"last").'">'.odbc_result($rs,"last").'</option>';
												}
											?>
										</select>
									</td>
								</tr>
								
								<tr>
									<td>Article</td>
									<td>
										<input type="text" id="APEX_SALES_PART" name="APEX_SALES_PART" />
									</td>
								</tr>
								
								<tr>
									<td>BOM No</td>
									<td>
										<input type="text" id="BOM_NO" name="BOM_NO" />
									</td>
								</tr>
							</table>
						</div>
						<div class="widget-title">
							<button name="search" id="bom_dtls_search">Search</button>
						</div>
						<a class="btn btn-link" href="bom_material_latest_price.php" target="_Blank" >Bom Material Latest Purchase Price</a>
					</div>
				</div>
				
				<div class="col-md-9">
					
					<div class=" table-responsive" id="bom_dtls_search_result"></div>
				</div>
				
			</div>
		
		</div>
		
	</div>
	
<script type="text/javascript">
		$(function(){
			
			$('body').on('click','#bom_dtls_search',function(){
				console.log("lagche");
				
				var Last=$("#Last").val();
				var APEX_SALES_PART=$("#APEX_SALES_PART").val();
				var BOM_NO=$("#BOM_NO").val();
				
				$.ajax({
					url:"techsheet/bom_material_excel.php",
					data:{token:'bom_material_excel',Last:Last,APEX_SALES_PART:APEX_SALES_PART,BOM_NO:BOM_NO},
					
					beforeSend:function(){
						$("#bom_dtls_search_result").html('<i class="fa fa-spinner fa-spin fa-2x"></i>Loading.....');
					},
					success:function(result){
						$("#bom_dtls_search_result").html(result);
					},
					error:function(){
						$("#bom_dtls_search_result").html("fail");
					}
				});
				
			});
			
		});
	</script>
	
	<?php
	
	
}


function bom_material_excel(){
	bom_search_excel();
}

?>
