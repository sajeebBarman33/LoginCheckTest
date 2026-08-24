<?php

function search_for_rd_update(){
?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_search_for_rd_update" />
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
							<h4>Search For </br><i>Revised Delivery Date Update </i></h4>
						</div>
						<div class="padded">
							
							C. D. Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
							Last	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>
							P. D. Date 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
							Order ID 	<input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
							Shop Order No 	<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
				
						</div>
					</div>				
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im" style="display:none;">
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
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="cd_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="cd_date_to" placeholder="yyyy-mm-dd" /></td></tr>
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
							
							<div class="span4" id="cc">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Order ID</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="order_id" name="order_id" /></td></tr>	
									</table>
								</div>
							</div>
							
							<div class="span4" id="dd">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Shop Order No</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="shop_order_no" name="shop_order_no" /></td></tr>	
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
						
						<div id="search_result" class="search_result" >
						</div>
					
						
					</div>					
				</div>
			</div>
			
			
		<div>
	</form>	

<?php
}
function sql_search_for_rd_update(){
?>

<div class="sidebar">

<form method="POST" action="home.php" id="rd_date_update_form"  class="form-horizontal" enctype="multipart/form-data" role="form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<input type="hidden" name="sql" value="rd_date_from_sql" >
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>
	
		</div>

<div class="main-area">
	
		<div class="table-content">
		<div class="headerbar">
		<div style="padding:1px;">
		
	</div>
	
		</div>

		<div class="alert alert-info"><h4>Check for Update into Revised Delivery Date</h4></div>	
		<div class="span2 label label-warning">	
			<input type="checkbox" id="checkall" checked>Check/Uncheck All.
		</div>
		<button type="submit" id="rd_date_update_submit" class="btn btn-info pull-right"> Submit </button>
		
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="navbar-inner">
	
	<?php
		
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);
		$i=1;
		
			$user_id= $_SESSION['SESS_MEMBER_ID'];
			$sql="select a.* from dbo.tbl_om_data_for_mrp b
					left join tbl_order a on a.order_id=b.order_id
					where a.order_status=1";
		
				$condition="";
				
				if(isset($_POST['aa'])){
					$cd_date_from= "";
					$c_date_to= "";
					$cd_date_from= $_POST['cd_date_from'];
					$cd_date_to= $_POST['cd_date_to'];
					$condition.=" and a.cd_date between '$cd_date_from' and '$cd_date_to'";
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
				if(isset($_POST['dd'])){
					$shop_order_no= "";
					$shop_order_no= $_POST['shop_order_no'];
					
					if (!empty($_POST['shop_order_no'])) {
							$shop_order_no = "'" . str_replace(",", "','", $_POST['shop_order_no']) . "'";
						}

					$condition.=" and a.shop_order_no in ($shop_order_no)";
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
				
		echo	$sql.=$condition;
		
		$rs=odbc_exec($conn_db,$sql);
		echo "<div id='checkboxes'>";
				echo '<table class="table table-bordered table-condensed table-striped table-hover table-heading table-datatable" id="order_summary">
					<thead>';
				echo "<tr><th>Order ID</th>";
				echo "<th>Cust. Name</th>";
				echo "<th>Customer Po.No</th>";
				echo "<th>Apex Artical</th>";
				echo "<th>Last</th>";
				echo "<th>Shop Order No</th>";
				echo "<th>Order Type</th>";
				echo "<th>Customer Date</th>";
				echo "<th class='alert-info'>Revised Date</th>";
				echo "<th class='alert-info'>RD Remarks</th>";
				echo "<th>Quantity</th></tr>";
				echo "</thead><tbody>";
					while(odbc_fetch_row($rs)){
					$sl=odbc_result($rs,"sl");
					$order_id=odbc_result($rs,"order_id");
					$apex_code=odbc_result($rs,"apex_code");
					$cust_po_no=odbc_result($rs,"cust_po_no");
					$po_ref_no=odbc_result($rs,"po_ref_no");
					$order_receive_date=odbc_result($rs,"order_receive_date");
					$cd_date=odbc_result($rs,"cd_date");
					
					$pd_date=date('Y-m-d',strtotime(odbc_result($rs,"pd_date")));
					if($pd_date=='1970-01-01'){
					$pd_date=$cd_date;
					}
					$rd_date=date('Y-m-d',strtotime(odbc_result($rs,"rd_date")));
					if($rd_date=='1970-01-01'){
					$rd_date='';
					}
					
					$rd_remarks=odbc_result($rs, "rd_remarks");	

					$cwd_date=odbc_result($rs,"cwd_date");
					$shop_order_no=odbc_result($rs,"shop_order_no");
					$work_status=odbc_result($rs,"work_status");
					$confirm_status=odbc_result($rs,"confirm_status");
					$order_type=odbc_result($rs,"order_type");
					$cust_item_no=odbc_result($rs,"cust_item_no");
					$apex_sales_part=odbc_result($rs,"apex_sales_part");
					$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
					$last=odbc_result($rs,"last");
					
					$currency=odbc_result($rs,"currency");
					$totalqty=odbc_result($rs,"totalqty");
					$price=odbc_result($rs,"price");
							
					echo "<tr>";
						echo "<td><input type='checkbox' class='cbk_box' name='checkbox[]' value='".$i."' Checked ></input>";
						echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
						echo "<td>".$apex_code."</td>
							<td>".$cust_po_no."</td>
							<td>".$apex_sales_part."</td>
							<td>".$last."</td>
							<td>".$shop_order_no."</td>
							<td>".$order_type."</td>
							<td>".date('Y-m-d', strtotime($cd_date))."</td>
							<td ><input type='text' class='form-control datepicker input-small text' name='rd_date".$i."' id='pd_date".$i."' value='". $rd_date."' ></td>
							<td ><textarea  class='form-control textarea' style='height: 30px;' name='rd_remarks".$i."' id='rd_remarks".$i."' required>". $rd_remarks."</textarea></td>
							<td>".$totalqty."</td>";
						echo "</tr>";
							$i++;
				}
						echo "</tbody>";
						echo "</table>";
						echo "</div>";

		echo '</form>';

?>

<script type="text/javascript">
	$(function(){
		$("#checkall").on("change",function(){
			if ($(this).attr("checked")) {
		        //do the stuff that you would do when 'checked'
		        $(".cbk_box").each(function(){
 					$(this).closest('tr').find('textarea').attr("required", true);
 					//$(this).closest('tr').find('text').attr("required", true);

		        });
		        
		    
		    }else{

		    	 $(".cbk_box").each(function(){
 					$(this).closest('tr').find('textarea').attr("required", false);
 					//$(this).closest('tr').find('text').attr("required", false);

		        });
		        
		    }
		});

		$('input[type=checkbox]').change(function () {
		    if ($(this).attr("checked")) {
		        //do the stuff that you would do when 'checked'

		         $(this).closest('tr').find('textarea').attr("required", true);
		        // $(this).closest('tr').find('text').attr("required", true);

		    }else{

		    	$(this).closest('tr').find('textarea').attr("required", false);
		    	//$(this).closest('tr').find('text').attr("required", false);
		    }
		    //Here do the stuff you want to do when 'unchecked'
		});

		$("body").on( 'keyup', 'textarea', function (e){
		    $(this).css('height', 'auto' );
		    $(this).height( this.scrollHeight );

		    console.log(this.scrollHeight);
		});
		//$('.textarea').find( 'textarea' ).keyup();

	});
</script>

<style type="text/css">
	.textarea{
		height: 20px;
	}
</style>

<?php

}

function rd_date_from_sql(){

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

		$pre_rd_info=array();
		
		$update_date= date('Y-m-d H:i:s');
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');	
			
		    $rd_date= date('Y-m-d',strtotime($_POST['rd_date'.$i]));
		    $rd_remarks=$_POST['rd_remarks'.$i];

			/*Get previous RD Date */

			$pre_rd_info[$order_id]['date']=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","rd_date");
			$pre_rd_info[$order_id]['remarks']=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","rd_remarks");
		
				$update_by=$user_id."#".date("Y-M-d h:i:s");
			/* tbl_order */
			$SQL="UPDATE tbl_order SET rd_date='$rd_date', rd_sys_update='$update_date', rd_remarks='$rd_remarks', update_by='$update_by' where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);	
			/* tbl_released_order_om */
			
			$SQL="UPDATE tbl_released_order_om SET rd_date='$rd_date', rd_sys_update='$update_date', rd_remarks	='$rd_remarks', update_by='$update_by' where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);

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
		
		/* Mail Generate */
			$sql="SELECT[sl]
				  ,[user_id]
				  ,[user_name]
				  ,[user_pass]
				  ,[user_email]
				  ,[user_level]
				  ,[user_area]
			  FROM [tbl_user]
			  WHERE user_area in('OM','IM','MRP Admin','MRP User')
			  AND (user_email is not null and ltrim(rtrim(user_email)) !='')";
			  
			$rs=odbc_exec($conn_db,$sql);
			//$cc_to[]='';
			if(!$rs)
				{exit("Error in SQL".$rs);}
				
					while (odbc_fetch_row($rs))
					{
						$r_email	= odbc_result($rs,"user_email");
						$c=$r_email;
						$cc_to[] = $c;		
					}

		 $cc = implode(", ", $cc_to); 
        // $cc = "sajeeb.kumar@apexfootwearltd.com";
		 
		 $table_data=''; 
		  $to_name=$_SESSION['SESS_NAME'];

		$email_message='Dear OM/MRP Team,<br/><br/>
		User '.$to_name.' just changed <strong>Revised Delivery Date</strong> of one or more order ID. <br/>';

			$table_data.='<br/> Change/s are as follows <br/><br/> <table width=100% style="font-family: verdana,arial,sans-serif;	font-size:11px;	color:#333333;	border-width: 1px;	border-color: #666666;	border-collapse: collapse;" border=1>'
			.'<tr><th>Order ID </th><th>Shop Order No</th><th>Cust Name</th><th>Last</th><th>Quantity</th><th>CD Date</th><th>PD Date</th><th>Previous RD Date</th><th>New RD Date</th><th>RD Remarks</th></tr>';
		
			foreach($_POST['checkbox'] as $j)
				{
					$order_id	=clean($_POST['order_id'.$j]);
					$rd_date	=clean($_POST['rd_date'.$j]);
					$rd_remarks	=clean($_POST['rd_remarks'.$j]);
					
					$pre_rd_date=date("Y-m-d",strtotime($pre_rd_info[$order_id]['date']));
					$pre_rd_remarks=$pre_rd_info[$order_id]['remarks'];

					$cust_code	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","cust_code");
					$cust_name	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","cust_name");
					$cd_date	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","cd_date");
					$last	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","last");
					$totalqty	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","totalqty");
					
					$pd_date	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","pd_date");
					
					$shop_order_no	=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","shop_order_no");
					
					
					$table_data.="<tr><td>".$order_id."</td><td>".$shop_order_no."</td><td>".$cust_name."</td><td>".$last."</td><td>".$totalqty."</td><td>". date("d-M-Y",strtotime($cd_date))."</td><td>". date("d-M-Y",strtotime($pd_date))."</td><td>". date("d-M-Y",strtotime($pre_rd_date))."</td><td>". date("d-M-Y",strtotime($rd_date))."</td><td>".$rd_remarks	."</td><tr>";
				}
			
		 	$table_data.="</table>";

			$email_message.=$table_data;

		$email_message.='
		<br>
		<br>
		To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
		<br>
		<br>
		Thanks.<br>
		Order Management System
		<br/>
		<br/>
		<i>*** This is system generated notification. Please do not reply. ***</i>
		';

//$subject="Order Update Notification ";

$subject='Revised date changed BY '. strtoupper($to_name);

  $email_message;
 $myEmail=$_SESSION['SESS_EMAIL'];
 $to=$myEmail;
 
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
  WHERE user_area in('OM','MRP Admin','MRP User')
  AND user_email is not null and user_email !=''";
  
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
 
 
 		
	
		if (!odbc_error()){
		odbc_commit($conn_db);
		
		//e_mail($cc,$to,$subject,$email_message);
		
		sendEmail( $to,$cc, $subject, $email_message);

			/**For excel export
			
			$Query="SELECT * FROM tbl_order where order_id in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;
			*/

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

?>

<script type="text/javascript">
            $(document).ready(function(){
                 $("#checkall").click(function(){
                       $("#checkboxes").find(":checkbox").attr("checked",this.checked);
                 });
				 
				 $( "#rd_date_update_form" ).submit(function( event ) {
					var r= confirm("Do you want to update Revised Delivey Date?");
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
