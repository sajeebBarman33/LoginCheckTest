<?php

function search_for_simulation_deploy(){

?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_search_for_simulation_deploy" />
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
							<h4>Search For </br><i>Simulated Date Deploy </i></h4>
						</div>
						<div class="padded">
							
							C. D. Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
							Last	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>
							P. D. Date 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
				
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
									<span class="label">Customer Delivery date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="cd_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="cd_date_to" placeholder="yyyy-mm-dd" /></td></tr>
									</table>
									</div>
								</div>
								<div class="span4" id="bb">
									<div class="widget">
									<span class="label">Planned Delivery date</span>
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



function sql_search_for_simulation_deploy(){
?>

	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_search_for_simulation_deploy_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />

		
<div class="main-area">			
	<div class="table-content">
	
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title">
							<h4 class="alert alert-info">Order For Planned Delivery Date Update</h4>
							<div class="span3">	
								<input type="checkbox" id="checkall" checked><label class="label label-info">Check/Uncheck All.</label>
							</div>
								
							<div class="span2">
								<button type="submit" id="pwd_save_btn" class="btn btn-danger btn-xs" name="pd_save_btn" onclick="return confirm('Are you sure you want to Deploy Planned Date for selected order id?');" > Deploy P.D Date </button>

							</div>
					</div>
				<div class="padded">
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

					//if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
						$sql="SELECT *  FROM [temp_tbl_for_pwd_update] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code where a.order_status=1 ";
					//	}
				
				$condition="";
				
				if(isset($_POST['aa'])){
					$cd_date_from= "";
					$cd_date_to= "";
					$cd_date_from= $_POST['cd_date_from'];
					
					$cd_date_to= $_POST['cd_date_to'];
					$condition.=" and a.pwd_date_pre between '$cd_date_from' and '$cd_date_to'";
				}
				
				if(isset($_POST['bb'])){
					$pd_date_from= "";
					$pd_date_to= "";
					$pd_date_from= $_POST['pd_date_from'];
					
					$pd_date_to= $_POST['pd_date_to'];
					$condition.=" and a.cd_date between '$pd_date_from' and '$pd_date_to'";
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
				
				$table_name="IM_Search_Result";
				
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

							$rs=odbc_exec($conn_db,$sql);
							if(!$rs)
								{exit("Error in SQL".$rs);}
							
								$count= odbc_num_rows($rs);
						if($count>0){
								echo "<div id='checkboxes'>";
								echo "<table class='table table-condensed' id='order_summary'>";
								echo "<tr><th>Order ID</th>";
								echo "<th>Cust. Name</th>";
								echo "<th>Customer Po.No</th>";
								echo "<th>Apex Artical</th>";
								echo "<th>Last</th>";
								echo "<th>Shop Order No</th>";
								echo "<th>Order Type</th>";
								echo "<th class='alert-success'>CD Date</th>";
								echo "<th class='alert-info'>Simulated Date</th>";
								echo "<th>Quantity</th><tr>";
								$i=0;
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
								$apex_code=odbc_result($rs,"apex_code");
								$cust_code=odbc_result($rs,"cust_code");
								$cust_name=odbc_result($rs,"cust_name");
								$cust_po_no=odbc_result($rs,"cust_po_no");
								$po_ref_no=odbc_result($rs,"po_ref_no");
								$order_receive_date=odbc_result($rs,"order_receive_date");
								$pwd_date_pre=odbc_result($rs,"pwd_date_pre");
								$cd_date=odbc_result($rs,"cd_date");
								$cwd_date=odbc_result($rs,"cwd_date");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$work_status=odbc_result($rs,"work_status");
								$confirm_status=odbc_result($rs,"confirm_status");
								$order_type=odbc_result($rs,"order_type");
								$Priority=odbc_result($rs,"Priority");
								$cust_item_no=odbc_result($rs,"cust_item_no");
								$apex_sales_part=odbc_result($rs,"apex_sales_part");
								$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
								$last=odbc_result($rs,"last");
								
								$upper_leather_1=odbc_result($rs,"upper_leather_1");
								$upper_leather_2=odbc_result($rs,"upper_leather_2");
								$lining=odbc_result($rs,"lining");
								$outsole_article=odbc_result($rs,"outsole_article");
								$socks=odbc_result($rs,"socks");
								$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
								$currency=odbc_result($rs,"currency");
								$totalqty=odbc_result($rs,"totalqty");
								$price=odbc_result($rs,"price");
								$update_status=odbc_result($rs,"update_status");
								$PI_no=odbc_result($rs,"PI_no");
							
							echo "<tr>";
								
								echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
								echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
								echo "<td>".$apex_code."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$shop_order_no."</td>
									<td>".$order_type."</td>
									<td class='alert alert-success'>". date('Y-m-d', strtotime($pwd_date_pre))."</td>
									<td class='info'><input type='hidden' name='simulated_date".$i."' value='". date('Y-m-d', strtotime($cd_date))."'>". date('Y-m-d', strtotime($cd_date))."</td>
									<td>".$totalqty."</td>";
							echo "</tr>";
									$i++;
										}
										echo "</div>";
										echo "</table>";
										echo "</div>";
							}else{
								echo "Sorry, there is no result found..";
							}
							
									?>

									
									</div>
								</div>
							</div>
					</div>
				</div>

				</form>
							

			
<?php

}


function sql_search_for_simulation_deploy_submit(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		
		
		
		$update_date= date('Y-m-d H:i:s');
		
		//IM+OM table update
		
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');	
			
			$simulated_date= $_POST['simulated_date'.$i];
		/* 	
			$SQL="UPDATE tbl_order SET pd_date='$simulated_date', update_date='$update_date' where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);
		
			$SQL="UPDATE tbl_released_order_om SET pd_date='$simulated_date', update_date='$update_date' where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);
		
		 */	
			$complete_id.=','.$order_id; 		
		}
		/* tbl_order update for IM */
		
		$order_id=substr($complete_id,1);
		
		/* End insert into tbl_order_history */
		
		$SQL="Delete from temp_tbl_for_pwd_update_history WHERE order_id in($order_id)";
		odbc_exec($conn_db,$SQL);

		
		$SQL="INSERT INTO temp_tbl_for_pwd_update_history SELECT * FROM temp_tbl_for_pwd_update WHERE order_id in($order_id)";
		
		
		odbc_exec($conn_db,$SQL);
		
		$SQL="Delete from temp_tbl_for_pwd_update WHERE order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
		
		/* Mail Generate */
			$sql="SELECT[sl]
				  ,[user_id]
				  ,[user_name]
				  ,[user_pass]
				  ,[user_email]
				  ,[user_level]
				  ,[user_area]
			  FROM [tbl_user]
			  WHERE user_area in('IM','OM','MRP Admin','MRP User')
			  AND user_email is not null
			  ";
			  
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

		 $table_data=''; 
		  $to_name=$_SESSION['SESS_NAME'];

		$email_message='Dear OM/MRP Team,<br/><br/>
		User '.$to_name.' just changed <strong>Planned Delivery Date</strong> of one or more order ID. <br/>';

			$table_data.="<br/> Change/s are as follows <br/><br/> <table style='font-family: verdana,arial,sans-serif;	font-size:11px;	color:#333333;	border-width: 1px;	border-color: #666666;	border-collapse: collapse;'  border=1><tr><th>Order ID </th><th>Planned Date</th></tr>";
			
			foreach($_POST['checkbox'] as $j)
				{
		
					$order_id				=clean($_POST['order_id'.$j]);
					$simulated_date			=clean($_POST['simulated_date'.$j]);
					$table_data.="<tr><td>".$order_id."</td><td>".$simulated_date."</td><tr>";
				}
			
		 	$table_data.="</table>";

			$email_message.=$table_data;

	echo	$email_message.='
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

$subject=' ORDER ID '. $order_id .'PWD date changed BY '. strtoupper($to_name);

 $email_message;
 $myEmail=$_SESSION['SESS_EMAIL'];
 $to=$myEmail;

e_mail($cc,$to,$subject,$email_message);

		if (!odbc_error()){
		odbc_commit($conn_db);
		
			/**For excel export
			
			$Query="SELECT * FROM tbl_order where order_id in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;
			*/

			?>
			<script language="javascript">
			
			$(function(){
				alert("Planned Date deploy Successfully Complete.");
			});
			</script>
			
			<?php
			
		
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");</script>';
		}
		odbc_close($conn_db);


}

?>

<script type="text/javascript">
            $(document).ready(function(){
                 $("#checkall").click(function(){
                       $("#checkboxes").find(":checkbox").attr("checked",this.checked);
                 });
			
            });
</script>
