<?php
function sample_details_search_form() {
?>

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sample_details_search_result" />

	<div class="sidebar">


		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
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
							<h4>Sample </h4><h4>Search Area</h4>
						</div>
						<div class="padded">

							Sample Order No		<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							Sample Order Type 	<input class="chkbox" type="checkbox" name="bb" value="bb"  /> <br/>
							Sample Order ID		<input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
							Remarks Date		<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
							Approved Date 		<input class="chkbox" type="checkbox" name="ee" value="ee"  /> <br/>
							Customer 			<input class="chkbox"  type="checkbox" name="ff" value="ff"  /> <br/>
							Approval status 	<input class="chkbox" type="checkbox" name="gg" value="gg"  /> <br/>
							Dispatch Date		<input class="chkbox" type="checkbox" name="hh" value="hh" > <br/>
							Apex Sales Part 	<input class="chkbox"  type="checkbox" name="ii" value="ii"  /> <br/>
							Season		 		<input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							Order Entry Date	<input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Sample Group No		<input class="chkbox"  type="checkbox" name="ll" value="ll"  /> <br/>
							Sample Level        <input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>

							
						</div>
					</div>
				
			
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_sample_dtls">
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
									<span class="label">Sample Order No</span>
									<table >
										 
										<tr><td><input type="text" name="sample_order_no" /></td></tr>
									</table>
									</div>
								</div>

								<div class="span4" id="cc">
									<div class="widget">
									<span class="label">Sample Order ID</span>
									<table >
										 
										<tr><td><input type="text" name="sample_order_id" /></td></tr>
									</table>
									</div>
								</div>
								
								<div class="span4" id="dd">
									<div class="widget">
									<span class="label">Remarks Update Date</span>
									<table >
										 
										<tr><td>Date From :</td><td><input type="text" name="remarks_date_from" id="remarks_date_from" /></td></tr>
										<tr><td>Date To :</td><td><input type="text" name="remarks_date_to" id="remarks_date_to" /></td></tr>
										
									</table>
									</div>
								</div>
								
								<div class="span4" id="gg">
									<div class="widget">
									<span class="label">Approval Status</span>
										<table >
											<tr>
											<td>							
												
												<select name="approval" class="input-medium">
													<option value=""></option>
													<option value="Yes">Yes</option>
													<option value="No">No</option>
													<option value="JUST FOR INFO">JUST FOR INFO</option>
												</select>
											</td>
										 </tr>
										</table>
									</div>
								</div>
								
								<div class="span4" id="ee">
									<div class="widget">
									<span class="label">Approved Date</span>
									<table >
										 
										<tr><td>Date From :</td><td><input type="text" name="approved_date_from" id="approved_date_from" /></td></tr>
										<tr><td>Date To :</td><td><input type="text" name="approved_date_to" id="approved_date_to" /></td></tr>
										
									</table>
									</div>
								</div>
								
								<div class="span4" id="hh">
									<div class="widget">
									<span class="label">Dispatch Date</span>
									<table >
										 
										<tr><td>Date From :</td><td><input type="text" name="dispatch_date_from" id="dispatch_date_from" /></td></tr>
										<tr><td>Date To :</td><td><input type="text" name="dispatch_date_to" id="dispatch_date_to" /></td></tr>
										
									</table>
									</div>
								</div>
								

							<div class="span4" id="bb">
							<div class="widget">
								<div class="widget-title">
									<span class="label">Sample Order Type</span>
								</div>
								<div class="padded">
									<select type="text" name="sample_type">
									<option value="Sales Sample"> Sales Sample </option>
									<option value="Confirmation Sample"> Confirmation Sample </option>
								</select>
								</div>
							</div>
							</div>
															

								<div class="span4"  id="ff"> 
									<div class="widget">

										<table>
											<tr><td ><span class="label">cust_name</span><br /></td></td></tr>
											<tr><td> <SELECT type="text"  id="cust_name" name="cust_code"><option></option>
												
												<?php
													
												include('admin/connection.php');
													
													$sql="SELECT * FROM tbl_customer  Order by cust_name";
													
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
													
													</td></tr>
										</table>
									</div>
								</div>

							<div class="span4" id="ii"> 
							<div class="widget">
							<table>								
								<tr><td ><span class="label">Apex Sales Part</span><br /></td></tr>
								<tr><td ><SELECT type="text"  id="apex_sales_part" name="apex_sales_part"><option></option>
												<?php
												$sql="SELECT * FROM tbl_article_last order by apex_sales_part";

												$rs=odbc_exec($conn_db,$sql);
												if(!$rs)
												{exit("Error in SQL".$rs);}

													while (odbc_fetch_row($rs))
													{
														$id=odbc_result($rs,"id");        
														$apex_sales_part=odbc_result($rs,"apex_sales_part");        
														$apex_sales_part=mb_strtoupper($apex_sales_part);						
													
													echo '<option value="'.$apex_sales_part.'">'.$apex_sales_part.'</option>';
													
													}
												
												?>
												</select></td>
								</tr>
							</table>
							</div>
							</div>
							
							<div class="span4"  id="jj"> 
									<div class="widget">

										<table>
											<tr><td ><span class="label">SEASON</span><br /></td></td></tr>
											<tr><td> <SELECT type="text"  id="season" name="season"><option></option>
												
												<?php
													

												for($y=13;$y<date("y")+2;$y++){
													echo '<option value="AW'.$y.'">AW'.$y.'</option>';
														echo '<option value="SS'.$y.'">SS'.$y.'</option>';
													

												}
											/*
												include('admin/connection.php');
													
													$sql="SELECT LEFT(sample_order_no,4) as season FROM VIEW_SAMPLE_ALL GROUP BY  LEFT(sample_order_no,4) Order by LEFT(sample_order_no,4)";
													
													$rs=odbc_exec($conn_db,$sql);
													if(!$rs)
														{exit("Error in SQL".$rs);}
														
															while (odbc_fetch_row($rs))
															{
																
																$season=odbc_result($rs,"season");
																
																echo '<option value="'.$season.'">'.mb_strtoupper($season).'</option>';
															}
													
												*/
													?>
													</select>
													
													</td></tr>
										</table>
									</div>
								</div>
								
								
								<div class="span4" id="kk">
									<div class="widget">
									<span class="label">Dispatch Date</span>
									<table >
										 
										<tr><td>Date From :</td><td><input type="text" class="datepicker" name="order_entry_date_from" id="order_entry_date_from" /></td></tr>
										<tr><td>Date To :</td><td><input type="text"  class="datepicker"  name="order_entry_date_to" id="order_entry_date_from" /></td></tr>
										
									</table>
									</div>
								</div>
								
							
								<div class="span4" id="ll">
									<div class="widget">
									<span class="label">Group No</span>
										<select name="group_no">
											<option value="GROUP 1">GROUP 1</option>
											<option value="GROUP 2">GROUP 2</option>
											<option value="GROUP 3">GROUP 3</option>
										</select>
									</div>
								</div>
								
								
                                            <div class="span4"  id="mm"> 
                                                <div class="widget">

                                                    <table>
                                                        <tr><td ><span class="label">SEASON</span><br /></td></td></tr>
                                                        <tr><td> <SELECT type="text"  id="sample_level" name="sample_level">
                                                        <option value="Primary">Primary</option>
                                                        <option value="Remake">Remake</option>

                                                                 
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

function sample_details_search_result(){


include('admin/connection.php');
	
	//$sql="Select order_id,cwd_date,shop_order_no,work_status,technical_sheet_status,om_status,packing_status,cutting_knife,order_type,cust_code,cust_po_no, last, apex_sales_part from view_om where order_id is not  null ";
	
	//	$sql="Select * from view_om where order_id is not  null ";

$user_id= $_SESSION['SESS_MEMBER_ID'];

$sql ="select * from view_sample_all where valid=1";
	$condition="";

	
	if(isset($_POST['aa'])){
		
		$sample_order_no= $_POST['sample_order_no'];
		$condition.=" and sample_order_no in('$sample_order_no')";
	}
	
	if(isset($_POST['bb'])){
		$sample_type=$_POST['sample_type'];
		$condition.=" and sample_type in('$sample_type')";
	
	}
	
	if(isset($_POST['cc'])){
		$sample_order_id=$_POST['sample_order_id'];
		$condition.=" and sample_order_id in($sample_order_id)";
	
	}
	if(isset($_POST['dd'])){
		$remarks_date_from=$_POST['remarks_date_from'];
		$remarks_date_to=$_POST['remarks_date_to'];
		$condition.=" and sample_order_id in(select sample_order_id from tbl_sample_remarks_history where update_date between'$remarks_date_from' and '$remarks_date_to')";
	
	}
	
	if(isset($_POST['ff'])){
		$cust_code=$_POST['cust_code'];
		$condition.=" and cust_code='$cust_code'";
	
	}
	
	if(isset($_POST['ee'])){
		$approved_date_from=$_POST['approved_date_from'];
		$approved_date_to=$_POST['approved_date_to'];
		
		$condition.=" and approved_date between '$approved_date_from' and '$approved_date_to' ";
	
	}
	if(isset($_POST['gg'])){
		$approval=$_POST['approval'];
		$condition.=" and approval ='$approval'";
	
	}
	
	if(isset($_POST['hh'])){
		$dispatch_date_from=$_POST['dispatch_date_from'];
		$dispatch_date_to=$_POST['dispatch_date_to'];
		
		$condition.=" and dispatch_date between '$dispatch_date_from' and '$dispatch_date_to' ";
	
	}
	if(isset($_POST['ii'])){
		$apex_sales_part=$_POST['apex_sales_part'];
		$condition.=" and apex_sales_part='$apex_sales_part'";
	
	}
	if(isset($_POST['jj'])){
		$season=$_POST['season'];
		$condition.=" and sample_order_no like ('$season%')";
	
	}
	
	
	if(isset($_POST['kk'])){
		$order_entry_date_from=$_POST['order_entry_date_from'];
		$order_entry_date_to=$_POST['order_entry_date_to'];
		$condition.=" and sample_order_no in (select sample_order_no from tbl_order where entry_date between  '$order_entry_date_from' and '$order_entry_date_to' and sample_order_no is not null and sample_order_no<>'' )";
	
	}
	
	
	if(isset($_POST['ll'])){
		$group_no=$_POST['group_no'];
		$condition.=" and group_no='$group_no'";
	}
	
	  if (isset($_POST['mm'])) {
                                    $sample_level = $_POST['sample_level'];
                                    $condition.=" and sample_level='$sample_level' ";
                                }


		
 $condition;
	$sql.=$condition;

	
	$table_name="IM_Search_sample_Result";


	/* For Details Export  Start */

/* $columns='';
 $query=" select  element from [view_sample_with_all_material] where valid=1 $condition group by element ;";
$rs=odbc_exec($conn_db,$query);
	while(odbc_fetch_row($rs)){
		$val=odbc_result($rs,'element');
		$columns.= "[".$val."] ,";
	}

$columns=rtrim($columns,","); */

$columns="[LEATHER-1],
[LEATHER-2],
[LEATHER-3],
[LEATHER-4],
[LEATHER-5],
[LEATHER-6],
[LEATHER-7],
[LINING-1],
[LINING-2],
[OUT SOLE],
[SOCKS]
";

	/*
	 $sql_dtls="select [sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[pair],[size],[sock_label],[sock_design],[request_date]
      ,[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[agent_responsable],[user_name],[entry_date],[update_date],[bom_bo]  $columns  
	  from (
     SELECT	 material,element,sample_order_id,[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[pair],[size],[sock_label]
      ,[sock_design],[request_date],[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[agent_responsable],[picture],[valid],[user_name]
	  ,[entry_date],[update_date], bom_no
	FROM [view_sample_all] WHERE user_name is not null  $condition
	) as X
	PIVOT (
    min(material)
    for element in ($columns)
	) as PVT order by sample_order_id;
	";
	*/

	
/*	
	 $sql_dtls="select [sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[pair],[size],[sock_label],[sock_design],convert (varchar,[request_date],103) as request_date ,convert (varchar,[delivery_date],103) as delivery_date, [pd], convert(varchar,[dispatch_date],103) as dispatch_date,[sample_status],[approval],convert(varchar,[approved_date],103) as approved_date ,[sample_type],[awb_no],[awb_no2],[remarks],[remarks2],[remarks3],[agent_responsable],[user_name], convert (varchar,[entry_date],103) as entry_date, convert (varchar,[update_date],103) as update_date,  $columns  
	  from (
     SELECT	 material,element,sample_order_id,[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[old_apex_aritcle],[pair],[size],[sock_label]
      ,[sock_design],[request_date],[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[sample_type],[awb_no], [agent_responsable],[picture],[valid],[user_name]
	  ,[entry_date],[update_date]
	FROM [view_sample] WHERE user_name is not null and valid=1 $condition
	) as X
	PIVOT (
    min(material)
    for element in ($columns)
	) as PVT order by sample_order_id;
	";

	

	   $sql_dtls="select [sample_order_id],[sample_order_no],[cust_code],[cust_name],[apex_sales_part],
				[pair],[size],[sock_label],[sock_design],convert (varchar,[request_date],103) as request_date ,
				convert (varchar,[delivery_date],103) as delivery_date, [pd],
				convert(varchar,[dispatch_date],103) as dispatch_date,[sample_status],[approval],
				convert(varchar,[approved_date],103) as approved_date ,[sample_type] as order_type,[awb_no],[awb_no2] ,
				[remarks],[remarks2] ,[remarks3],
				[sample_cat] as sample_type,[sample_cat_status] as sample_type_status ,convert (varchar,[sample_cat_status_date],103) as sample_type_status_date,
				[agent_responsable],[user_name], convert (varchar,[entry_date],103) as entry_date, 
				convert (varchar,[update_date],103) as update_date,bom_no,  $columns  
	  from (
     SELECT	 material,element,sample_order_id,[sample_order_no],[cust_code],[cust_name],[apex_sales_part]
	  ,[pair],[size],[sock_label]
      ,[sock_design],[request_date],[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[sample_type]
	  ,[awb_no],[agent_responsable],[picture],[valid],[user_name]
	  ,[entry_date],[update_date],bom_no,[remarks],[remarks2] ,[remarks3],[approved_date] ,[awb_no2],[sample_cat],[sample_cat_status],[sample_cat_status_date]
	FROM [view_sample_with_all_material]  WHERE user_name is not null and valid=1 $condition
	) as X
	PIVOT (
	min(material)
    for element in ($columns)
	) as PVT order by sample_order_id;
	"; */
	
	     $sql_dtls = "select [sample_order_id],[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[LAST],
                                				[pair],[size],[sock_label],[sock_design],convert (varchar,[request_date],103) as request_date ,
                                				convert (varchar,[delivery_date],103) as delivery_date, [pd],
                                				convert(varchar,[dispatch_date],103) as dispatch_date,[sample_status],[approval],
                                				convert(varchar,[approved_date],103) as approved_date ,[sample_type] as order_type,[awb_no],[awb_no2] ,
                                				[remarks],[remarks2] ,[remarks3],
                                				[sample_cat] as sample_type,[sample_cat_status] as sample_type_status ,[sample_level] , [bom_status] ,[release_status] ,[group_no], convert (varchar,[sample_cat_status_date],103) as sample_type_status_date,
                                				[agent_responsable],[user_name], convert (varchar,[entry_date],103) as entry_date, 
                                				convert (varchar,[update_date],103) as update_date,bom_no, gds_spec_receive_date, gds_rev_spec_receive_date,  remarks_category, 
                      remake_category, remake_reason,  $columns  
                                	  from (
                                     SELECT	 material,element,sample_order_id,[sample_order_no],[cust_code],[cust_name],[apex_sales_part],[LAST]
                                	  ,[pair],[size],[sock_label], [bom_status] ,[release_status] ,[group_no]
                                      ,[sock_design],[request_date],[delivery_date],[pd],[dispatch_date],[sample_status],[approval],[sample_type],[sample_level]
                                	  ,[awb_no],[agent_responsable],[picture],[valid],[user_name]
                                	  ,[entry_date],[update_date],bom_no,[remarks],[remarks2] ,[remarks3],[approved_date] ,[awb_no2],[sample_cat],[sample_cat_status],[sample_cat_status_date], gds_spec_receive_date, gds_rev_spec_receive_date,  remarks_category, 
                      remake_category, remake_reason
                                	FROM [view_sample_with_all_material]  WHERE user_name is not null and valid=1 $condition
                                	) as X
                                	PIVOT (
                                	min(material)
                                    for element in ($columns)
                                	) as PVT order by sample_order_id;
                                	";



	
	

$table_name="sample_Search_Result";
$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']=$table_name;
$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql_dtls;


	$rs=odbc_exec($conn_db,$sql);
if(!$rs)
	{exit("Error in SQL".$rs);}

	$count= odbc_num_rows($rs);
	if($count<1)
	{
		echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result found.</div>';
	}
	else{
			
			
			echo '
			
				<div class="sidebar">


						<ul>
							<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
							<li><a href="home.php?m='. md5("sample_details_search_form") .'"><img alt="" src="images/search.png"
 title="Search"></a></li>
							<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
						</ul>

					</div>

				<div class="main-area">

			<div class="container-fluid">
				<div class="row-fluid">
				
					<div class="span12">
						<div class="widget">
							<div class="widget-title">
							';
							?>
							
							<?php
							
							echo '
			
							</div>
					
							<div class="padded">';
							
	include('admin/connection.php');
	
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
	
		$count= odbc_num_rows($rs);

		
if($count<1){
		echo '<div class="alert alert-worning"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!! </strong> There is no result found where '.$field_name.' like '.$input.' </div>';
		
		}else{
				echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>	';
		echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
	
		echo "<table class='table' id='order_summary'>";
		echo "<tr><th>SL</th>";
		echo "<th>Order No</th>";
		echo "<th>Cust Code</th>";
		echo "<th>Cust. Name</th>";
		echo "<th>Apex Artical</th>";
		echo "<th>Old Artical</th>";
		echo "<th>Order Type</th>";
		echo "<th>BOM No</th>";
		echo "<th width='70px'>Action</th><tr>";
		
		while (odbc_fetch_array($rs)){
		
		$sl=odbc_result($rs,"sl");
		$sample_order_id=odbc_result($rs,"sample_order_id");
		$sample_order_no=odbc_result($rs,"sample_order_no");
		$sample_type=odbc_result($rs,"sample_type");
		$cust_code=odbc_result($rs,"cust_code");
		$cust_name=odbc_result($rs,"cust_name");
		$bom_no=odbc_result($rs,"bom_no");
	
		$apex_sales_part=odbc_result($rs,"apex_sales_part");
		$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
		$last=odbc_result($rs,"last");
		
		
	
	echo "<tr><td><a href='home.php?sample_id=".$sample_order_id."' target='__Blank'> ".$sample_order_id."</a></td>";
		echo "<td>".$sample_order_no."</td>";
		echo "<td>".$cust_code."</td>";
		echo "<td>".$cust_name."</td>";
		echo "<td>".$apex_sales_part."</td>";
		echo "<td>".$old_apex_aritcle."</td>";
		echo "<td>".$sample_type."</td>";
		echo "<td>".$bom_no."</td>";
	if($bom_no !=""){
		echo "<td>
			
		</td>";
	}else{
		echo "<td>
			<form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='sample_update'>
		<input type='hidden' name='action' value='Update'><input type='hidden' name='sample_order_id' value='".$sample_order_id."'>
		<button type='submit' name='submit' value='Edit'>Edit</button></form>
		</td>";
			
	}
	echo "</tr>";
	}	
	
			
		 
	//	echo "<td><form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>		<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
		
	
		
		echo "</table>";
							echo '
							</div>
						</div>
					</div>
				</div>
			</div>';
		
		}
}
}

?>

<script>

$(function(){

function hide_opt(){
 $("#aa").hide();
 $("#bb").hide();
 $("#cc").hide();
 $("#dd").hide();
 $("#ee").hide();
 $("#ff").hide();
 $("#gg").hide();
 $("#hh").hide();
 $("#ii").hide();
 $("#jj").hide();
 $("#kk").hide();
 $("#ll").hide();
 $("#mm").hide();
 $("#nn").hide();

 }
 hide_opt();
 
 $("#search").focus(function(){
 			  $("#search_option_sample_dtls").fadeIn(100);
 });
 
 //$("#search_option_sample_dtls").hide();
 
		$("input[class='chkbox']").change(function() {
            console.log("changed");
			  $("#search_option_sample_dtls").fadeIn(200);
			//  $("#a").fadeIn();
			hide_opt();
			
            if ($("input[name='aa']:checked").val() == 'aa')
                $("#aa").fadeIn(200);
			
			if ($("input[name='bb']:checked").val() == 'bb')
                $("#bb").fadeIn("first");
			
			if ($("input[name='cc']:checked").val() == 'cc')
                $("#cc").fadeIn("first");
			
			if ($("input[name='dd']:checked").val() == 'dd')
                $("#dd").fadeIn("first"); 
			
			if ($("input[name='ee']:checked").val() == 'ee')
                $("#ee").fadeIn("first"); 
			
			if ($("input[name='ff']:checked").val() == 'ff')
                $("#ff").fadeIn("first"); 
			
			if ($("input[name='gg']:checked").val() == 'gg')
                $("#gg").fadeIn("first");
			
			if ($("input[name='hh']:checked").val() == 'hh')
                $("#hh").fadeIn("first");
				
			if ($("input[name='ii']:checked").val() == 'ii')
                $("#ii").fadeIn("first");
				
			if ($("input[name='jj']:checked").val() == 'jj')
                $("#jj").fadeIn("first");
				
			if ($("input[name='kk']:checked").val() == 'kk')
                $("#kk").fadeIn("first");
				
			if ($("input[name='ll']:checked").val() == 'll')
                $("#ll").fadeIn("first");
				
			if ($("input[name='mm']:checked").val() == 'mm')
                $("#mm").fadeIn("first");
				
			if ($("input[name='nn']:checked").val() == 'nn')
                $("#nn").fadeIn("first");
			
	
        });
		
		

			$('#order_id').on("change", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			$('#result').fadeOut('first');
				$.get("im_order_for_om.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".results").html(data);
						$('#result').fadeIn('first');
					} else {

						$(".results").html("");
						
					}
				});
			});
			
			
			$('#remarks_date_from').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#remarks_date_from')[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('#remarks_date_from').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#remarks_date_from' ).datepicker('hide');
				});	
			
			$('#remarks_date_to').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#remarks_date_to')[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('#remarks_date_to').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#remarks_date_to' ).datepicker('hide');
				});	
			
			$('#approved_date_from').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#approved_date_from')[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('#approved_date_from').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#approved_date_from' ).datepicker('hide');
				});	
			
			$('#approved_date_to').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#approved_date_to')[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('#approved_date_to').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#approved_date_to' ).datepicker('hide');
				});	
			
			$('#dispatch_date_from').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#dispatch_date_from')[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('#dispatch_date_from').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#dispatch_date_from' ).datepicker('hide');
				});	
			
			
			$('#dispatch_date_to').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#dispatch_date_to')[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('#dispatch_date_to').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#dispatch_date_to' ).datepicker('hide');
				});	
			
			$('.datepicker').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $(this)[0].focus();
					 $(this).datepicker("hide");				 
				});

				$('.datepicker').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $(this).datepicker('hide');
				});	
			
			
						
			
});

</script>