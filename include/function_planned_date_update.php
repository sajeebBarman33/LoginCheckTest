<?php

function search_for_pd_update(){
?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_search_for_pd_update" />
		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
		</ul>

	</div>

<div class="main-area">			
	<div class="table-content">
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span2" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search For </br><i>Planned Date Update </i></h4>
						</div>
						<div class="padded">
							
							Simulated Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							
							PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
							Last	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>
							P. D. Date 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
							Order ID 	<input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
				
						</div>
					</div>				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im">
				<div class="widget-title">
					<div class="row-fluid">							
						<div class="span8">	
							<button type="submit" id="search_btn" name="om_search_option"> Search </button>
						</div>
					</div>
				</div>
				
				<div class="padded">
					<div class="container-fluid">
						<div class="row-fluid">
								<div class="span4" id="aa">
									<div class="widget">
									<span class="label">Customer Delivery Date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="s_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="s_date_to" placeholder="yyyy-mm-dd" /></td></tr>
									</table>
									</div>
								</div>
								
								
								<div class="span4" id="bb">
									<div class="widget">
									<span class="label">Planned Delivery Date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="pd_date_from" name="pd_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="pd_date_to" name="pd_date_to" placeholder="yyyy-mm-dd" /></td></tr>
									</table>
									</div>
								</div>
								
							
							<div class="span4" id="jj">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Customer PO No</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="cust_po_no" name="cust_po_no" /></td></tr>	
									</table>
								</div>
							</div>
							
							<div class="span4" id="kk">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Customer Code </span><br /></td></tr>
									<tr><td>
										
										<select name="cust_code">
											<?php
											$user_id=$_SESSION['SESS_MEMBER_ID'];
											require('admin/connection.php');
												
											//	$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
												$sql="SELECT * FROM tbl_customer Order by cust_name";
												
												$rs=odbc_exec($conn_db,$sql);
												if(!$rs)
													{exit("Error in SQL".$rs);}
													
														while (odbc_fetch_row($rs))
														{
															$sl=odbc_result($rs,"sl");
															$cust_code=odbc_result($rs,"cust_code");
															$cust_name=odbc_result($rs,"cust_name");					
															echo '<option value="'.$cust_code.'">'.mb_strtoupper($cust_name).'</option>';
														}
											?>
										
										</select>
										<!--
											<input type="text" class="" id="cust_code" name="cust_code" />
										-->
										</td></tr>	
									</table>
								</div>
							</div>
					<div class="span4" id="cc">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Order ID</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="order_id" name="order_id" /></td></tr>	
									</table>
								</div>
							</div>
							
							
							<div class="span4" id="nn">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Apex Sales Part </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="apex_sales_part" name="apex_sales_part" /></td></tr>	
									
									</table>
								</div>
							</div>
							
							<div class="span4" id="mm">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Last </span><br /></td></tr>
									<tr><td> 
										<select type="text" class="" id="last" name="last">
										<?php
										$sql="SELECT distinct [Last] FROM [tbl_article_last] where status=1 order by last";
												
												$rs=odbc_exec($conn_db,$sql);
												if(!$rs)
													{exit("Error in SQL".$rs);}
													
														while (odbc_fetch_row($rs))
														{
															$last=odbc_result($rs,"Last");
															
															echo '<option value="'.$last.'">'.mb_strtoupper($last).'</option>';
														}
										?>
										</select>
									</td></tr>	
									
									</table>
								</div>
							</div>
							
							
						</div>
						
						<div id="search_result" class="search_result">
						</div>
					
						
					</div>					
				</div>
			</div>
			
			
		<div>
	</form>	

<?php
}
function sql_search_for_pd_update(){
?>

<div class="sidebar">

<form method="POST" action="home.php" id="pd_date_update_form"  class="form-horizontal" enctype="multipart/form-data" role="form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<input type="hidden" name="sql" value="pd_date_from_sql" >
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>
	
		</div>

<div class="main-area">			
	<div class="table-content">
		<div class="container-fluid">
			<div class="row-fluid">
				<div class="span12">
					<div class="widget">
						<div class="widget-title">
							<div class="alert alert-info"><h3>Check for Update into Planned Delivery Date</h3></div>	
											
							<div class="span2 label label-warning">	
								<input type="checkbox" id="checkall" checked>Check/Uncheck All.
							</div>
							<div class="pull-right">
							<button type="submit" id="pd_date_update_submit" class="btn btn-info"> Submit </button>
							</div>
						</div>
						<div class="padded">
						
					
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="navbar-inner">
	
	<?php
		
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);
		$i=1;
		
			$user_id= $_SESSION['SESS_MEMBER_ID'];
			$sql="select a.* from tbl_released_order_om b
					left join tbl_order a on a.order_id=b.order_id
					where a.order_status=1";
		
				$condition="";
				
				if(isset($_POST['aa'])){
					$s_date_from= "";
					$s_date_to= "";
					$s_date_from= $_POST['s_date_from'];
					$s_date_to= $_POST['s_date_to'];
				//	$condition.=" and a.cd_date between '$cd_date_from' and '$cd_date_to'";
					$condition.="AND a.order_id in(SELECT sim.order_id FROM [temp_tbl_for_pwd_update_history]  sim WHERE sim.order_status=1 and sim.cd_date between '$s_date_from' and '$s_date_to')";
				}
				
				if(isset($_POST['bb'])){
					$pd_date_from= "";
					$pd_date_to= "";
					$pd_date_from= $_POST['pd_date_from'];
					
					$pd_date_to= $_POST['pd_date_to'];
					$condition.=" and a.pd_date between '$pd_date_from' and '$pd_date_to'";
				}

				if(isset($_POST['cc'])){
					$order_id= "";
					$order_id= $_POST['order_id'];
					$condition.=" and a.order_id in($order_id)";
				}
									
				if(isset($_POST['jj'])){
					$cust_po_no=$_POST['cust_po_no'];
					$condition.=" and a.cust_po_no in('$cust_po_no')";
				}
					
				if(isset($_POST['kk'])){
					$cust_code=$_POST['cust_code'];
					$condition.=" and a.cust_code='$cust_code'";
				}
				
				if(isset($_POST['nn'])){
					if(isset($_POST['apex_sales_part'])){
					 
					$apex_sales_part=$_POST['apex_sales_part'];
					$condition.=" and a.[apex_sales_part]='$apex_sales_part'";
					}
				}
				if(isset($_POST['mm'])){
					if(isset($_POST['last'])){
					 
					$last=$_POST['last'];
					$condition.=" and a.[last]='$last'";
					}
				}
				
			$sql.=$condition;
		
		$rs=odbc_exec($conn_db,$sql);
		echo "<div id='checkboxes'>";
				echo "<table class='table table-condensed' id='order_summary'>";
				echo "<tr><th>Order ID</th>";
				echo "<th>Cust. Name</th>";
				echo "<th>Customer Po.No</th>";
				echo "<th>Apex Artical</th>";
				echo "<th>Last</th>";
				echo "<th>Shop Order No</th>";
				echo "<th>Order Type</th>";
				echo "<th>CD Date</th>";
				echo "<th class='alert-info'>PD Date</th>";
				echo "<th class='alert-info'>Proposed PD Date</th>";
				echo "<th class='alert-info'>Delay Remarks(PD)</th>";
				echo "<th>Quantity</th><tr>";
			
					while(odbc_fetch_row($rs)){
					$sl=odbc_result($rs,"sl");
					$order_id=odbc_result($rs,"order_id");
					$cust_code=ReturnFieldValue("tbl_order","order_id=$order_id","cust_code");
					$apex_code=odbc_result($rs,"apex_code");
					$cust_po_no=odbc_result($rs,"cust_po_no");
					$po_ref_no=odbc_result($rs,"po_ref_no");
					$order_receive_date=odbc_result($rs,"order_receive_date");
					$cd_date=odbc_result($rs,"cd_date");
					$pd_date=date('Y-m-d',strtotime(odbc_result($rs,"pd_date")));
					if($pd_date=='1970-01-01'){
					$pd_date='';
					}
					$pd_proposed_date=date('Y-m-d',strtotime(odbc_result($rs,"pd_proposed_date")));
					if($pd_proposed_date=='1970-01-01'){
					$pd_proposed_date='';
					}
					
					$delay_remarks= odbc_result($rs,"delay_remarks");
					
					$cwd_date=odbc_result($rs,"cwd_date");
					$shop_order_no=odbc_result($rs,"shop_order_no");
					$work_status=odbc_result($rs,"work_status");
					$confirm_status=odbc_result($rs,"confirm_status");
					$order_type=odbc_result($rs,"order_type");
					$cust_item_no=odbc_result($rs,"cust_item_no");
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
					$last=odbc_result($rs,"last");
					$user_id=odbc_result($rs,"user_id");
					$delay_remarks = odbc_result($rs,"delay_remarks");
					$currency=odbc_result($rs,"currency");
					$totalqty=odbc_result($rs,"totalqty");
					$price=odbc_result($rs,"price");
							
					echo "<tr>";
						echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
						echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
						echo "<input type='hidden' name='cust_code".$i."' class='input-small' value='".$cust_code."'></input>";
						echo "<input type='hidden' name='user_id".$i."' class='input-small' value='".$user_id."'></input>";
						echo "	<td>".$apex_code."</td>
								<td>".$cust_po_no."</td>
								<td>".$apex_sales_part."</td>
								<td>".$last."</td>
								<td>".$shop_order_no."</td>
								<td>".$order_type."</td>
								<td>".date('Y-m-d', strtotime($cd_date))."</td>
								
								<td class='info'><input type='text' class='input-small calender' name='pd_date".$i."' id='pd_date".$i."' value='". $pd_date."'></td>
								<td class='info'><input type='text' class='input-small calender' name='pd_proposed_date".$i."' id='pd_proposed_date".$i."' value='". $pd_proposed_date."'></td>
								<td class='info'><input type='text'  name='delay_remarks".$i."' id='delay_remarks".$i."' value='". $delay_remarks."' ></td>
							<td>".$totalqty."</td>";
						echo "</tr>";
							$i++;
				}
						echo "</div>";
						echo "</table>";
						echo "</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>";

		echo '</form>';

}

function pd_date_from_sql(){


	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		$cd_date='';
		$user_id				= $_SESSION["SESS_MEMBER_ID"];
		$entry_date				= date('Y-m-d H:i:s');	
		$update_date= date('Y-m-d H:i:s');
		$update_by=$user_id."#".date('Y-m-d H:i:s');
		
		$x=0;
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			
			/* Insert into array for mail */
			$cust_code				=clean($_POST['cust_code'.$i]);
			$user_id				=clean($_POST['user_id'.$i]);
			
			$array[$x]['order_id']	=$order_id;
			$array[$x]['cust_code']	=$cust_code;
			$array[$x]['order_id']	=$user_id;
			$x++;	
			
		if($_POST['pd_date'.$i]!=""){
				$pd_date="'". date('Y-m-d',strtotime($_POST['pd_date'.$i]))."'";
			}else{
				$pd_date="NULL";
			}
			if($_POST['pd_proposed_date'.$i]!=""){
				$pd_proposed_date="'". date('Y-m-d',strtotime($_POST['pd_proposed_date'.$i]))."'";
			}else{
				$pd_proposed_date="NULL";
			}
			
			if($_POST['delay_remarks'.$i]!=""){
				$delay_remarks=$_POST['delay_remarks'.$i];
			}else{
				$delay_remarks=" ";
			}
			
			
			
			
			/* tbl_order */
			$SQL="UPDATE tbl_order SET pd_date=$pd_date, update_date='$update_date', update_by='$update_by',delay_remarks='$delay_remarks',
			pd_proposed_date=$pd_proposed_date where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);
				
			/* tbl_released_order_om */
				
			$SQL="UPDATE tbl_released_order_om SET pd_date=$pd_date, update_date='$update_date',  update_by='$update_by',delay_remarks='$delay_remarks',pd_proposed_date=$pd_proposed_date where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);


			$hSQL="INSERT INTO [tbl_pd_date_change_dtls]
           ([order_id],[pd_date],[update_date],[update_by],[delay_remarks],[pd_proposed_date])
     		VALUES
           ($order_id,$pd_date,'$update_date','$update_by','$delay_remarks',$pd_proposed_date)";

           odbc_exec($conn_db,$hSQL);
			
			$complete_id.=','.$order_id;
			 		
		}
		/* tbl_order update for IM */
		
		$order_id=substr($complete_id,1);
				
		$sql="INSERT INTO [tbl_order_history] ([order_id],
			[cust_code],
			[cust_name],
			[cust_po_no],
			[po_ref_no],
			[order_receive_date],
			[cd_date],
			[cwd_date],
			[shop_order_no],
			[work_status],
			[confirm_status],
			[order_type],
			[Priority],
			[cust_item_no],
			[apex_sales_part],
			[old_apex_aritcle],
			[last],
			[upper_leather_1],
			[upper_leather_2],
			[upper_leather_3],
			[upper_leather_4],
			[upper_leather_5],
			[socks],
			[lining],
			[lining2],
			[outsole_article],
			[pre_shop_order_ref],
			[apex_code],
			[PI_no],
			[agent_responsible],
			[im_status],
			[order_status],
			[totalqty],
			[price],
			[currency],
			[update_status],
			[remarks],
			[user_id],
			[entry_date],
			[rd_date],
			[rd_sys_update],
			[update_date],
			[pd_date],
			[sample_order_no],
			[cust_po_date],
			[ord_season],
			[ord_season_year],
			[SOCKS_LABEL],
			[SHOE_BOX],
			[HANG_TAG],
			[LEAFLET],
			[ANTIFURTO],
			[HANG_TAG_2],
			[LOGO],
			[PICTOGRAM_INFO],
			[OTHERS_INFO],
			[TS_REMARKS],
			[rd_remarks],
			[update_by],
			[spec_status],
			[wrapping_paper],
			[shoe_filler],
			[pack_assort],
			[stampa_upper1],
			[stampa_upper2],
			[stampa_upper3],
			[stampa_upper4],
			[stampa_upper5],
			[stampa_lining1],
			[stampa_lining2],
			[stampa_socks],
			[stampa_sole],
			[revision],
			[review_area],
			[shipment_mode],
			[shoe_box_size],
			[spec_status_update_date],
			[prev_cust_claim],
			[prev_claim_qc],
			[prev_claim_packing],
			[rda_date],
			[SO_CODE],
			[PREFISSO],
			[NORDCLI],
			[NRIGOCL],
			[ncd_effec_percent],
			[adjusted_price],
			[minimum_price],
			[pre_cost],
			[ANTI_MOULD_STICKER],
			[HANG_TAG_3],
			[min_price_remarks],
			[min_price_season],
			[pre_cost_remarks],
			[min_price_combination],
			[actual_price],
			[price_change_remarks],
			[projection_status],
			[delay_remarks],
			[pd_proposed_date]
			)
		SELECT [order_id],
			[cust_code],
			[cust_name],
			[cust_po_no],
			[po_ref_no],
			[order_receive_date],
			[cd_date],
			[cwd_date],
			[shop_order_no],
			[work_status],
			[confirm_status],
			[order_type],
			[Priority],
			[cust_item_no],
			[apex_sales_part],
			[old_apex_aritcle],
			[last],
			[upper_leather_1],
			[upper_leather_2],
			[upper_leather_3],
			[upper_leather_4],
			[upper_leather_5],
			[socks],
			[lining],
			[lining2],
			[outsole_article],
			[pre_shop_order_ref],
			[apex_code],
			[PI_no],
			[agent_responsible],
			[im_status],
			[order_status],
			[totalqty],
			[price],
			[currency],
			[update_status],
			[remarks],
			[user_id],
			[entry_date],
			[rd_date],
			[rd_sys_update],
			[update_date],
			[pd_date],
			[sample_order_no],
			[cust_po_date],
			[ord_season],
			[ord_season_year],
			[SOCKS_LABEL],
			[SHOE_BOX],
			[HANG_TAG],
			[LEAFLET],
			[ANTIFURTO],
			[HANG_TAG_2],
			[LOGO],
			[PICTOGRAM_INFO],
			[OTHERS_INFO],
			[TS_REMARKS],
			[rd_remarks],
			[update_by],
			[spec_status],
			[wrapping_paper],
			[shoe_filler],
			[pack_assort],
			[stampa_upper1],
			[stampa_upper2],
			[stampa_upper3],
			[stampa_upper4],
			[stampa_upper5],
			[stampa_lining1],
			[stampa_lining2],
			[stampa_socks],
			[stampa_sole],
			[revision],
			[review_area],
			[shipment_mode],
			[shoe_box_size],
			[spec_status_update_date],
			[prev_cust_claim],
			[prev_claim_qc],
			[prev_claim_packing],
			[rda_date],
			[SO_CODE],
			[PREFISSO],
			[NORDCLI],
			[NRIGOCL],
			[ncd_effec_percent],
			[adjusted_price],
			[minimum_price],
			[pre_cost],
			[ANTI_MOULD_STICKER],
			[HANG_TAG_3],
			[min_price_remarks],
			[min_price_season],
			[pre_cost_remarks],
			[min_price_combination],
			[actual_price],
			[price_change_remarks],
			[projection_status],
			[delay_remarks],
			[pd_proposed_date]

		FROM tbl_order WHERE order_id in($order_id) ";
			
		odbc_exec($conn_db,$sql);
		
		/* End insert into tbl_order_history */
	
		if (!odbc_error()){
		odbc_commit($conn_db);
		
			/**For excel export
			
			$Query="SELECT * FROM tbl_order where order_id in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;
			*/

			/* Generate Mail */
			
			planned_date_update_mail_process($order_id);
			
			
			?>
			<script language="javascript">
			
			$(function(){
				alert("Planned Delivery Date update Successfully Complete.");
			/*
			var r= confirm("PI Update Successfully.");
					location.href="write_excel.php";
					 target="_blank";
			*/	
			});
			</script>
			
			<?php
			
		
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}



function planned_date_update_mail_process($orders){

require('admin/connection.php');

$sql="SELECT distinct ord.user_id
		FROM tbl_released_order_om ord 
		WHERE order_id in($orders) 
 ";
 
 $rsss=odbc_exec($conn_db,$sql);
 
 while (odbc_fetch_row($rsss)){
	
    $user_id=odbc_result($rsss,'user_id');
	$im_name=ReturnFieldValue("tbl_user","user_id='$user_id'","user_name");
	$im_email=ReturnFieldValue("tbl_user","user_id='$user_id'","user_email");
	
	 $Query="SELECT ord_om.* 
			FROM tbl_released_order_om ord_om
			WHERE ord_om.user_id='$user_id'
			AND ord_om.order_id in($orders)
			";
	
	$r=odbc_exec($conn_db,$Query);
		$table_data=''; 

		$to_name=$_SESSION['SESS_NAME'];
		$email_message='';
		$email_message='Dear '.$im_name.',<br/><br/>
		User '.$to_name.' just changed <strong>Planned Delivery Date</strong> of one or more order ID. <br/><br/> Change/s are as follows <br/><br/> ';

			$table_data.='<table style="font-family: verdana,arial,sans-serif;	font-size:11px;	color:#333333;	border-width: 1px;	border-color: #666666;	border-collapse: collapse;" border=1><tr><th >Order ID </th><th >Shop Order No </th><th>Name</th><th bgcolor="#C0D138">CD Date</th><th bgcolor="#F5D0CF">PD Date</th><th bgcolor="#edb3eb">Proposed PD Date</th><th bgcolor="#00FFFF">Delay Remarks(PD)</th></tr>';
		
	
	while (odbc_fetch_row($r)){
	
			$order_id		=odbc_result($r,'order_id');
			//$cust_code		=odbc_result($r,'cust_code');
			$cust_name		=odbc_result($r,'cust_name');
			$shop_order_no	=odbc_result($r, "shop_order_no");
			$cd_date		=date('d-M-Y',strtotime(odbc_result($r,'cd_date')));
			$pd_date		=date('d-M-Y',strtotime(odbc_result($r,'pd_date')));
			if($pd_date=='1970-01-01'){
				$pd_date='';
			}
			$pd_proposed_date		=date('d-M-Y',strtotime(odbc_result($r,'pd_proposed_date')));
			if($pd_proposed_date=='1970-01-01'){
				$pd_proposed_date='';
			}
			$delay_remarks	=odbc_result($r, "delay_remarks");
			
			$table_data.='<tr>
							<td>'.$order_id.'</td>
							<td>'.$shop_order_no.'</td>
							<td>'.$cust_name.'</td>
							<td bgcolor="#C0D138">'.$cd_date.'</td>
							<td bgcolor="#F5D0CF">'.$pd_date.'</td>
							<td bgcolor="#edb3eb">'.$pd_proposed_date.'</td>
							<td bgcolor="#00FFFF">'.$delay_remarks.'</td>
						</tr>';
	
	}
	$table_data.='</table>';
		$email_message.=$table_data;

		$email_message.='
		<br />
		<br />
		To view the change(s) <a href="http://172.16.1.7/oms/" target="_blank"> click here </a>.
		<br>
		<br>
		Thanks.<br>
		Order Management System
		<br/>
		<br/>
		<i>*** This is system generated notification. Please do not reply. ***</i><br /><hr />
		';

	 $email_message;
	
	$subject='Planned date changed BY '. strtoupper($to_name);
	
	//$om_admin_email=ReturnFieldValue("tbl_user","user_level='OM Admin' AND user_area='OM'","user_email");

	$cc = "";
		
		$qry = "SELECT user_email FROM tbl_user WHERE user_area in('IM','OM','PD','MRP User','MRP Admin') and (user_email is not null and ltrim(rtrim(user_email)) !='') and user_email not in('" . $im_email . "','')";
		$r = odbc_exec ( $conn_db, $qry );
		while ( odbc_fetch_row( $r ) ) {
			$cc .= odbc_result ( $r, 'user_email' ) . " , ";
		}
		
		$cc = rtrim ( $cc, " , " ); 
	
	 $email_message;
	 $myEmail=$_SESSION['SESS_EMAIL'];
	 $to=$im_email;
	// $cc=$myEmail.' , '.$om_admin_email;
	
	/* 
		echo 'To: '.$to.'<hr />
		CC: '.$cc.'<hr />
		Subject: '.$subject.'<hr />
		'.$email_message;
	 */	
	 
	
	//e_mail($to,$cc,$subject,$email_message);
	sendEmail( $to,$cc, $subject, $email_message);
  
$e_code=$_POST['user_from_id'];
$user_id=$_SESSION['SESS_MEMBER_ID'];	

$d_time= date('Y-m-d H:i:s');

 $SQL="INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";

odbc_exec($conn_db,$SQL);

$sql="SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_email in('$cc')
  ";
  
$rs=odbc_exec($conn_db,$sql);

$value="(
      '$e_code'
      ,'$to'
      ,'$user_id'
      ,1
      ,'$d_time'),";

while (odbc_fetch_row($rs)){
	$e_user_id=odbc_result($rs,'user_id');
	$e_user_email=odbc_result($rs,'user_email');
	
	$value.=" (
      '$e_code'
      ,'$e_user_email'
      ,'$e_user_id'
      ,1
      ,'$d_time'),";
	
}
$value= rtrim($value,",");

$Query="INSERT INTO [tbl_email_status]
           ([e_code]
           ,[e_receiver]
           ,[e_receiver_id]
           ,[e_status]
           ,[e_update])
     VALUES
           $value
";

odbc_exec($conn_db,$Query);

/* Store email end */
	 
 }

}




?>

<script type="text/javascript">
            $(document).ready(function(){
                 $("#checkall").click(function(){
                       $("#checkboxes").find(":checkbox").attr("checked",this.checked);
                 });
				 
				 $( "#pd_date_update_form" ).submit(function( event ) {
					var r= confirm("Do you want to update Planned Delivey Date?");
					if(r==true){
						return;
						}else{
						event.preventDefault();		
						}	
					});
					
					
			$('button[name="remove_levels"]').on('click', function(e){
				var $form=$(this).closest('form'); 
				e.preventDefault();
				$('#confirm').modal({ backdrop: 'static', keyboard: false })
					.one('click', '#delete', function() {
						$form.trigger('submit'); // submit the form
					});
			});
			
            });
</script>
