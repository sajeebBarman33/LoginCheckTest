<?php

function search_sample_awb_update(){
$user_id=$_SESSION["SESS_MEMBER_ID"];
?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sample_awb_update_form" />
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
							<h4>Search </h4>
							<h4>For AWB Update</h4>
						</div>
						<div class="padded">
							
							Delivery Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							Season 	<input class="chkbox" type="checkbox" name="bb" value="bb" > <br/>
							Sample Order No <input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
							PD <input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
							customer <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>

				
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
									<span class="label">Delivery date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="delivery_date_from" placeholder="yyyy-mm-dd" /></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="delivery_date_to" placeholder="yyyy-mm-dd"/></td></tr>
									</table>
									</div>
								</div>


								<div class="span4" id="bb">
								<div class="widget">
									
									 <span class="label label-primary">SEASON : </span>
									 
                                            <select class="input-mini" name="season" >
                                                <option></option>
                                                <option value="SS">SS</option>
                                                <option value="AW">AW</option>
                                            </select>
                                            <select class="input-mini" name="season_year" >
                                                <option></option>
                                               <?php for($i=14;$i<(date("y")+2); $i++){
                										echo '<option>'.$i.'</option>';
                									}
                								?>
                                            </select>

                                 </div>
							</div>
							
							<div class="span4" id="cc">
								<div class="widget">
									<table width=100%>
									<tr>
									 <td><span class="label label-primary">Sample Order No</span></td>
                                        <td>
                                            <input name="sample_order_no" class="input-medium form-control" >
                                                
                                        </td>
                                      </tr>
                                   </table>

                                 </div>
							</div>

							<div class="span4" id="dd">
								<div class="widget">
									<table>
									<tr>
									 <td><span class="label label-primary">PD</span></td>
                                        <td>
                                            <select name="pd" class="input-medium" >
                                                <option value="Apex">Apex</option>
                                                <option value="GDS">GDS</option>
                                            </select>
                                        </td>
                                      </tr>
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
										
										
											<?php
											$user_id=$_SESSION['SESS_MEMBER_ID'];
											require('admin/connection.php');
												if ($_SESSION['SESS_AREA']=="IM"){
											 $sql="SELECT * FROM tbl_customer WHERE cust_code in(select cust_code from tbl_customer_access where user_id in('$user_id')) Order by cust_name";
												
												}else{
												$sql="SELECT * FROM tbl_customer Order by cust_name";
												}
												$rs=odbc_exec($conn_db,$sql);
												if(!$rs)
													{exit("Error in SQL".$rs);}
													?>
													<select name="cust_code">
													<?php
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



function sample_awb_update_form(){
	$user_area=$_SESSION["SESS_AREA"];

?>
<!-- Temporarily stop for check. 
-->

	<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sample_awb_update_form_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title">
							<h4>Sample Order For AWB No. Update</h4>
							
							<span class="span3">
								AWB No. <input type="text" name="awb_no" class="input-medium" required="required"/>
							</span>
							<span class="span3">
								Dispatch Date <input type="text" class="input-small datepicker"   name="dispatch_date"  />
							</span>
								<?php if($user_area=="PD"){ ?>
													 <span class="span4"> Sample Status <select
														name="sample_cat_status" class="input-medium">
															<option value=""></option>
															<option value="Available">Available</option>
															<option value="Not Available">Not Available</option>
													</select>
													</span>
													<?php } ?>

								
							<div class="span1">
								<button type="submit" id="pi_save_btn" class="btn" name="awd_save_btn"> Update </button>
							</div>
					</div>
				<div class="padded">	
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

					if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
						$sql="SELECT *  FROM [VIEW_SAMPLE_ALL] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code";
						}else{
						$sql="SELECT *  FROM [VIEW_SAMPLE_ALL] a LEFT JOIN tbl_customer_access b ON a.cust_code=b.cust_code  WHERE b.user_id='$user_id' and (a.awb_no is null or a.awb_no ='') ";
						}
				
				$sql="SELECT *  FROM [VIEW_SAMPLE_ALL] a where a.valid=1 ";
				
				$condition="";
				
				if(isset($_POST['aa'])){
					$delivery_date_from= "";
					$delivery_date_to= "";
					$delivery_date_from= $_POST['delivery_date_from'];
					
					$delivery_date_to= $_POST['delivery_date_to'];
					$condition.=" and a.delivery_date between '$delivery_date_from' and '$delivery_date_to'";
				}
				if(isset($_POST['bb'])){
					$season=$_POST['season'].$_POST['season_year'];
					$condition.=" and a.sample_order_no like ('$season%')";
				}

				if(isset($_POST['cc'])){
					$sample_order_no=$_POST['sample_order_no'];
					$condition.=" and a.sample_order_no in('$sample_order_no')";
				}

				if(isset($_POST['dd'])){
					$pd=$_POST['pd'];
					$condition.=" and a.pd in('$pd')";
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
								echo '<tr><th><input type="checkbox" id="checkall" checked>Sample Order ID</th>';
								echo "<th>Cust. Name</th>";
								echo "<th>sample order no</th>";
								echo "<th>Apex Artical</th>";
								echo "<th>Last</th>";
								echo "<th>Sample Type</th>";
								echo "<th style='background-color:#cdcdcd;'>Dispatch Date</th>";
								echo "<th style='background-color:#bcbcbc;'>AWB No</th>";
								echo "<th>Quantity</th><tr>";
								$i=0;
								while(odbc_fetch_row($rs)){

									  $sample_order_id=odbc_result($rs,'sample_order_id');
									  $sample_order_no=odbc_result($rs,'sample_order_no');
									  $sample_type=odbc_result($rs,'sample_type');
									  $cust_code1=odbc_result($rs,'cust_code');
									  $cust_name1=odbc_result($rs,'cust_name');
									  $apex_sales_part1=odbc_result($rs,'apex_sales_part');
									  $old_apex_aritcle1=odbc_result($rs,'old_apex_aritcle');
									  $last1=odbc_result($rs,'last');
									  $pair=odbc_result($rs,'pair');
									  $size=odbc_result($rs,'size');
									  $sock_label=odbc_result($rs,'sock_label');
									  $sock_design=odbc_result($rs,'sock_design');
									  $request_date=date('Y-m-d', strtotime(odbc_result($rs,'request_date')));
									  $pd=odbc_result($rs,'pd');
									  $dispatch_date=date('Y-m-d', strtotime(odbc_result($rs,'dispatch_date')));
									  
									  if($dispatch_date=='1970-01-01'){
									  $dispatch_date='';
									  }
									  
									  if(odbc_result($rs,'delivery_date')==''){
									  $delivery_date='';
									  }else{
									  $delivery_date=date('Y-m-d', strtotime(odbc_result($rs,'delivery_date')));
									  }
									  $awb_no=odbc_result($rs,'awb_no');
									  $sample_status=odbc_result($rs,'sample_status');
									  $approval=odbc_result($rs,'approval');
									  $agent_responsable=odbc_result($rs,'agent_responsable');
									  $agent_responsable=odbc_result($rs,'agent_responsable');
									  $remarks=odbc_result($rs,'remarks');
									  $picture=odbc_result($rs,'picture');

									
	
							
							echo "<tr>";
								
								echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' Checked ></input>";
								echo "<input type='hidden' name='sample_order_id".$i."' class='input-small' value='".$sample_order_id."'></input>".$sample_order_id."</td>";
								echo "<td>".$cust_name1."</td>
									<td>".$sample_order_no."</td>
									<td>".$apex_sales_part1."</td>
									<td>".$last1."</td>
									<td>".$sample_type."</td>
									<td style='background-color:#cdcdcd;'>".$dispatch_date."</td>
									<td style='background-color:#bcbcbc;'>".$awb_no."</td>
									<td>".$pair."</td>";
							echo "</tr>";
									$i++;
										}
										echo "</div>";
										echo "</table>";
										echo "</div>";
							}else{
								echo "<div class='alert'><span class='label label-warning'><h3>Sorry, there is no result found..</h3></span></div>";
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


function sample_awb_update_form_submit(){

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		$user_area=$_SESSION["SESS_AREA"];

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		
		$awb_no = $_POST['awb_no'];
		$dispatch_date = $_POST['dispatch_date'];
		//$sample_cat_status=$_POST['sample_cat_status'];
		$update_date= date('Y-m-d H:i:s');
		foreach($_POST['checkbox'] as $i)
		{
			
			$sample_order_id		= clean($_POST['sample_order_id'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');	
			$complete_id.=','.$sample_order_id;
			 		
		}
		$order_id=substr($complete_id,1);


			$availibility="";
	if($user_area=="PD" && isset($_POST ['sample_cat_status']) ){
		$sample_cat_status = $_POST ['sample_cat_status'];
		$availibility=" sample_cat_status='$sample_cat_status', ";
	}


		$SQL="UPDATE tbl_sample_order SET $availibility awb_no='$awb_no',dispatch_date='$dispatch_date', update_date='$update_date' where sample_order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
		$sql_history="INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id in($order_id)";
		odbc_exec($conn_db,$sql_history);

		$SQL="UPDATE tbl_sample_info SET $availibility awb_no='$awb_no',dispatch_date='$dispatch_date', update_date='$update_date' where sample_order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
		$sql_history="INSERT INTO tbl_sample_order_history (sample_order_id, sample_order_no, cust_code, cust_name, apex_sales_part, old_apex_aritcle, last, pair, size, sock_label, sock_design, request_date, delivery_date, pd, dispatch_date, sample_status, approval, agent_responsable, remarks, picture, valid, user_name, entry_date, update_date, sample_type, awb_no, approved_date, remarks2, remarks3, awb_no2, sample_cat, sample_cat_status, sample_cat_status_date, pd_sl_no
) SELECT sample_order_id, sample_order_no, cust_code, cust_name, apex_sales_part, old_apex_aritcle, last, pair, size, sock_label, sock_design, request_date, delivery_date, pd, dispatch_date, sample_status, approval, agent_responsable, remarks, picture, valid, user_name, entry_date, update_date, sample_type, awb_no, approved_date, remarks2, remarks3, awb_no2, sample_cat, sample_cat_status, sample_cat_status_date, pd_sl_no
 FROM tbl_sample_order where sample_order_id in($order_id)";
		odbc_exec($conn_db,$sql_history);

		
		/* End insert into tbl_order_history */
		
			
	
		if (!odbc_error()){
		odbc_commit($conn_db);


if(SeekRecord("tbl_order o, view_sample_all s", "o.sample_order_no=s.sample_order_no 
			AND o.order_status=1 AND NULLIF(o.shop_order_no, '') IS NOT NULL
			AND s.sample_order_id in ($order_id)  ")==true && $user_area=="PD")
			{
				sample_availability_status_email($order_id);
			}
			
			
					
			/**For excel export
			
			$Query="SELECT * FROM tbl_order where order_id in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;
			*/

			?>
			<script language="javascript">
			
			$(function(){
				alert("AWB No. update Successfully Complete.");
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
            })
</script>
