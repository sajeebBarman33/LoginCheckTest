<?php

function search_order_id_for_pi_update(){

?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="im_pi_update_form" />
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
							<h4>Search For PI </h4>
						</div>
						<div class="padded">
							
							C. D. Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
				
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
							<!--
							<div class="span1">
											<span class="label">Order Status</span>
							</div>
							<div class="span1">
											<input type="radio" name="order_status" value="1" checked /> Active
							</div>
							<div class="span1">
							
							<input type="radio" name="order_status" value="0" /> Cancel	
							</div>
							<div class="span1">
											<input type="radio" name="order_status" value="2" /> All
							</div>
							-->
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
												
												$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
												 /*
                                         * Change by: Abid
                                         * Date: 14/01/2016
                                         * 
                                         */
                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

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



function im_pi_update_form(){
?>
<!-- Temporarily stop for check. 
-->

	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="im_pi_update_form_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title">
							<h4>Order For PI Update</h4>
							<div class="span3">	
								<input type="checkbox" id="checkall" checked>Check/Uncheck All.
							</div>
							<span class="span3">
								PI No. <input type="text" name="PI_no" class="input-medium" required="required"/>
							</span>
								
							<div class="span3">
								<button type="submit" id="pi_save_btn" class="input-small" name="pi_save_btn"> Update PI </button>
							</div>
					</div>
				<div class="padded">	
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

					if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
						$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code WHERE a.order_status=1 ";
						}else{
						$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE a.order_status=1  ";
						}
				
				$condition="";
				
				if(isset($_POST['aa'])){
					$cd_date_from= "";
					$cd_date_to= "";
					$cd_date_from= $_POST['cd_date_from'];
					
					$cd_date_to= $_POST['cd_date_to'];
					$condition.=" and a.cd_date between '$cd_date_from' and '$cd_date_to'";
				}
				
				if(isset($_POST['bb'])){
					$shop_order_no=$_POST['shop_order_no'];
					$condition.=" and a.shop_order_no in('$shop_order_no')";
				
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
								echo "<th>Customer Item</th>";
								echo "<th>Customer Po.No</th>";
								echo "<th>Apex Artical</th>";
								echo "<th>Last</th>";
								echo "<th>Order Type</th>";
								echo "<th>CD Date</th>";
								echo "<th style='background-color:#bcbcbc;'>PI No</th>";
								echo "<th>Quantity</th><tr>";
								$i=0;
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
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
								echo "<td>".$cust_name."</td>
									<td>".$cust_item_no."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$order_type."</td>
									<td>". date('Y-m-d', strtotime($cd_date))."</td>
									<td style='background-color:#bcbcbc;'>".$PI_no."</td>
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


function im_pi_update_form_submit(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		
		$PI_no= $_POST['PI_no'];
		$update_date= date('Y-m-d H:i:s');
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');	
			$complete_id.=','.$order_id;
			 		
		}
		$order_id=substr($complete_id,1);
		$SQL="UPDATE tbl_order SET PI_no='$PI_no', update_date='$update_date' where order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
				
		$sql="INSERT INTO [tbl_order_history] ( [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[cwd_date]
			  ,[shop_order_no]
			  ,[work_status]
			  ,[confirm_status]
			  ,[order_type]
			  ,[Priority]
			  ,[cust_item_no]
			  ,[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
			  ,[upper_leather_1]
			  ,[upper_leather_2]
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[pd_date]
			  ,[sample_order_no]
			  ,[cust_po_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  ,[rd_remarks]
			  ,[update_by]
			  )
		SELECT [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[cwd_date]
			  ,[shop_order_no]
			  ,[work_status]
			  ,[confirm_status]
			  ,[order_type]
			  ,[Priority]
			  ,[cust_item_no]
			  ,[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
			  ,[upper_leather_1]
			  ,[upper_leather_2]
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[pd_date]
			  ,[sample_order_no]
			  ,[cust_po_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  ,[rd_remarks]
			  ,[update_by]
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

			?>
			<script language="javascript">
			
			$(function(){
				alert("PI update Successfully Complete.");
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


function search_for_rda_data_update(){



?>

	<div class="sidebar">

		<form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="rda_date_update_search_form" />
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
							<h4>Search For RDA Date UPdate </h4>
						</div>
						<div class="padded">
							
							CD Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							PD Date 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
							RD Date 	<input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
							PO No. 	 <input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							SEASON 	<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
							Shop Order 	<input class="chkbox" type="checkbox" name="ee" value="ee" > <br/>

							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
				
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
							<!--
							<div class="span1">
											<span class="label">Order Status</span>
							</div>
							<div class="span1">
											<input type="radio" name="order_status" value="1" checked /> Active
							</div>
							<div class="span1">
							
							<input type="radio" name="order_status" value="0" /> Cancel	
							</div>
							<div class="span1">
											<input type="radio" name="order_status" value="2" /> All
							</div>
							-->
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
								<div class="span4" id="cc">
									<div class="widget">
									<span class="label">Revised Delivery Date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="rd_date_from" name="rd_date_from" placeholder="yyyy-mm-dd"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="rd_date_to" name="rd_date_to" placeholder="yyyy-mm-dd" /></td></tr>
									</table>
									</div>
								</div>


								<div class="span4" id="dd">
									<div class="widget">
									<span class="label">SEASON</span>
									<table >
										<tr><td >SEASON</td><td>
										<select name="ord_season">
											<option value="AW">AW</option>
											<option value="SS">SS</option>
										</select>
									</td></tr>
										<tr><td >YEAR</td>
											<td>
												<select name="ord_season_year">
													<?php
														for($i=(date("y")+1); $i>14;$i--){
															echo '<option value="'.$i.'">'.$i.'</option>';
														}
													?>
												</select>
										</td></tr>
									</table>
									</div>
								</div>
							
								<div class="span4" id="ee">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">SHOP ORDER NO</span><br /></td></td></tr>
											<tr><td> <input type="text" class="form-control" id="shop_order_no" name="shop_order_no" /></td></tr>	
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
												
												$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
												 /*
                                         * Change by: Abid
                                         * Date: 14/01/2016
                                         * 
                                         */
                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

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



function rda_date_update_search_form(){
?>
<!-- Temporarily stop for check. 
-->


 <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>
        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">
        <div class="row-fluid">

	<form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="rda_date_update_search_form_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title">
							<h4>Order For RDA Date Update</h4>
							<div class="span3">	
								<input type="checkbox" id="checkall" checked>Check/Uncheck All.
							</div>
							<span class="span3">
								RDA DATE <input type="text" name="rda_date" class="input-medium datepicker" required="required"/>
							</span>
								
							<div class="span3">
								<button type="submit" id="pi_save_btn" class="btn btn-primary" name="pi_save_btn"> Update RDA Date </button>
							</div>
					</div>
				<div class="padded">	
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

					if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
						$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code WHERE a.order_status=1 ";
						}else{
						$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE a.order_status=1  ";
						}
				
				$condition="";
				
				if(isset($_POST['aa'])){
					$cd_date_from= "";
					$cd_date_to= "";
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
					$rd_date_from= "";
					$rd_date_to= "";
					$rd_date_from= $_POST['rd_date_from'];
					
					$rd_date_to= $_POST['rd_date_to'];
					$condition.=" and a.rd_date between '$rd_date_from' and '$rd_date_to'";
				}

				if(isset($_POST['dd'])){
					$ord_season= "";
					$ord_season_year= "";
					$ord_season= $_POST['ord_season'];
					$ord_season_year= $_POST['ord_season_year'];
					$condition.=" and a.ord_season='$ord_season' AND a.ord_season_year=$ord_season_year";
				}
				
				if(isset($_POST['ee'])){
					$shop_order_no= "";
					$shop_order_no= $_POST['shop_order_no'];
					$condition.=" and a.shop_order_no='$shop_order_no' ";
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
								echo "<th>Customer Item</th>";
								echo "<th>Customer Po.No</th>";
								echo "<th>Apex Artical</th>";
								echo "<th>Last</th>";
								echo "<th>Order Type</th>";
								echo "<th>CD Date</th>";
								echo "<th style='background-color:#bcbcbc;'>RDA Date</th>";
								echo "<th>Quantity</th><tr>";
								$i=0;
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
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
								$rda_date=odbc_result($rs,"rda_date");
								if($rda_date!=""){
									$rda_date=date("Y-m-d",strtotime($rda_date));
								}

							
							echo "<tr>";
								
								echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
								echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
								echo "<td>".$cust_name."</td>
									<td>".$cust_item_no."</td>
									<td>".$cust_po_no."</td>
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$order_type."</td>
									<td>". date('Y-m-d', strtotime($cd_date))."</td>
									<td style='background-color:#bcbcbc;'>".$rda_date."</td>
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


function rda_date_update_search_form_submit(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		
		$rda_date= $_POST['rda_date'];
		$update_date= date('Y-m-d H:i:s');
		$user_id	= $_SESSION["SESS_MEMBER_ID"];
		$entry_date	= date('Y-m-d H:i:s');	
			
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id=clean($_POST['order_id'.$i]);
			$complete_id.=','.$order_id;
			 		
		}
		$order_id=substr($complete_id,1);
		$SQL="UPDATE tbl_order SET rda_date='$rda_date', update_date='$update_date' where order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
		$SQL="UPDATE tbl_released_order_om SET rda_date='$rda_date', update_date='$update_date' where order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
				
		$sql="INSERT INTO [tbl_order_history] ( [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[cwd_date]
			  ,[shop_order_no]
			  ,[work_status]
			  ,[confirm_status]
			  ,[order_type]
			  ,[Priority]
			  ,[cust_item_no]
			  ,[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
			  ,[upper_leather_1]
			  ,[upper_leather_2]
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[pd_date]
			  ,[sample_order_no]
			  ,[cust_po_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  ,[rd_remarks]
			  ,[update_by]
			  )
		SELECT [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[cwd_date]
			  ,[shop_order_no]
			  ,[work_status]
			  ,[confirm_status]
			  ,[order_type]
			  ,[Priority]
			  ,[cust_item_no]
			  ,[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
			  ,[upper_leather_1]
			  ,[upper_leather_2]
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[pd_date]
			  ,[sample_order_no]
			  ,[cust_po_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  ,[rd_remarks]
			  ,[update_by]
		FROM tbl_order WHERE order_id in($order_id) ";
			
		odbc_exec($conn_db,$sql);
		
		/* End insert into tbl_order_history */
		
			
	
		if (!odbc_error()){

		RDA_DATE_CHANGE_EMAIL($conn_db,$order_id);
		odbc_commit($conn_db);
		
			/**For excel export
			
			$Query="SELECT * FROM tbl_order where order_id in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;
			*/

			?>
			<script language="javascript">
			
			$(function(){
				alert("RDA Date update Successfully Complete.");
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

function RDA_DATE_CHANGE_EMAIL($conn_db,$order_id){
	$username=$_SESSION["SESS_NAME"];
	$sql="SELECT * FROM tbl_order where order_id in($order_id)";
	$r=odbc_exec($conn_db, $sql);
	$table='<table  border="1" cellpadding="0" cellspacing="0" width="600px" style="border-collapse:collapse;">
				<tr>
					<th>Order Id</th>
					<th>Shop Order No</th>
					<th>Customer</th>
					<th>Order Quantity</th>
					<th>CD Date</th>
					<th>PD Date</th>
					<th>RD Date</th>
					<th  style="background-color:green;">RDA Date</th>
				</tr>';
	while (odbc_fetch_row($r)) {
		$table.='<tr>
					<td>'.odbc_result($r,"order_id").'</td>
					<td>'.odbc_result($r,"shop_order_no").'</td>
					<td>'.odbc_result($r,"cust_name").'</td>
					<td>'.odbc_result($r,"totalqty").'</td>
					<td>'.date("Y-m-d",strtotime(odbc_result($r,"cd_date"))).'</td>
					<td>'.date("Y-m-d",strtotime(odbc_result($r,"pd_date"))).'</td>
					<td>'.date("Y-m-d",strtotime(odbc_result($r,"rd_date"))).'</td>
					<td style="background-color:green;">'.date("Y-m-d",strtotime(odbc_result($r,"rda_date"))).'</td>
				</tr>';
	}

	$table.='</table>';


	$email_body = '<br />' . $username . ' has been updated RDA Date for the following shop order(s)
					<br/>
					';
	
	$email_body .= $table;

	$cc = $_SESSION["SESS_EMAIL"];
	
	$rs = odbc_exec ( $conn_db,"SELECT *  FROM [tbl_user]  WHERE user_area in('OM')  AND user_email is not null  ");
	
	while ( odbc_fetch_row ( $rs ) ) {
		$cc_to [] =odbc_result ( $rs, "user_email" );
	}
	
	$to = implode ( ", ", $cc_to );
	
	
	$subject = "RDA Date Update Notification";
	$email_message = $email_body;

	$email_message;
	
	e_mail ( $to, $cc, $subject, $email_message );
	
	$e_code = uniqid ( $_SESSION ['SESS_MEMBER_ID'] . '_' );
	$user_id = $_SESSION ['SESS_MEMBER_ID'];
	
	$d_time = date ( 'Y-m-d H:i:s' );
	
	 $SQLx = "INSERT INTO [tbl_email]
	([e_from]	,[e_sub]	,[e_body]	,[e_code]	,[entry_date])	VALUES
	('$to','$subject','$email_message','$e_code','$d_time')";
	
	odbc_exec ( $conn_db, $SQLx );
	
	$eml = $to . "','" . $cc;
	$sql2 = "SELECT[sl]	,[user_id],[user_name],[user_pass],[user_email],[user_level],[user_area] FROM [tbl_user]
	WHERE user_email in('$eml')
	";
	
	$rs2 = odbc_exec ( $conn_db, $sql2 );
	
	$value = "";
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$e_user_id = odbc_result ( $rs2, 'user_id' );
		$e_user_email = odbc_result ( $rs2, 'user_email' );
		$value .= " ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
	}
	$value = rtrim ( $value, "," );
	
	$Query = "INSERT INTO [tbl_email_status]
	([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
	VALUES	$value	";
	
	odbc_exec ( $conn_db, $Query );



}


?>

<script type="text/javascript">
            $(document).ready(function(){
                 $("#checkall").click(function(){
                       $("#checkboxes").find(":checkbox").attr("checked",this.checked);
                 });
            })
</script>
