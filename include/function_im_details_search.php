<?php
function im_details_search_form() {
?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="im_details_search_result" />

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
							<h4>Search Area</h4>
						</div>
						<div class="padded">
							
							C. D. Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
							Season 	<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
							Planned Delivery Date 	<input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
							Shop Order No 	<input class="chkbox" type="checkbox" name="bb" value="bb"  /> <br/>
							IM Status 	<input class="chkbox"  type="checkbox" name="ff" value="ff"  /> <br/>
							
							Order Type 	<input class="chkbox"  type="checkbox" name="ii" value="ii"  /> <br/>
							PO No. 	<input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
							customer Code 	<input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
							Last 	<input class="chkbox"  type="checkbox" name="ll" value="ll"  /> <br/>
							Order ID	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
							Order Status	<input class="chkbox"  type="checkbox" name="pp" value="pp"  /> <br/>
				
						</div>
					</div>
				
				<div class="widget">
					<div class="widget-title">
						<h5>Search</h5>
					</div>
			
					<div class="padded">					
								Search From 
								<select name="field_name" id="field_name" class="input-medium">
									<option value="order_id"> Order ID </option>
									<option value="cust_code"> Customer Code </option>
									<option value="cust_name"> Customer </option>
									<option value="apex_sales_part">Apex Sales Part </option>
									<option value="last">Last </option>
									<option value="cust_po_no">Customer PO No </option>
								</select>	
								Like <input type="text" id="search" class="input-medium" name="search" />
			
					</div>
			

				</div><!--div span3-->
			
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option_im">
						<div class="widget-title">
				
							<div class="row-fluid">
							
							<div class="span8">	
								<button type="submit" id="search_btn" name="om_search_option"> Search </button>
							</div>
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
							
							</div>
				
							
							
						</div>
						
				<div class="padded">
					<div class="container-fluid">
					
						<div class="row-fluid">
							
								
								<div class="span4" id="aa">
									<div class="widget">
									<span class="label">Customer Delivery Date</span>
									<table >
										 
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="cd_date_from" readonly="readonly" required="required"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="cd_date_to" readonly="readonly" required="required"/></td></tr>
									</table>
									</div>
								</div>
								
								
								<div class="span4"  id="bb"> 
									<div class="widget">

										<table>
											<tr><td ><span class="label">Shop Order No</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="shop_order_no" name="shop_order_no" /></td></tr>
										</table>
									</div>
								</div>
								
								
								<div class="span4" id="cc">
									<div class="widget">
									<span class="label">Planned Delivery Date</span>
									<table >
										<tr><td >From</td><td> <input type="text" class="datepicker" id="pd_date_from" name="pd_date_from" readonly="readonly" required="required"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="pd_date_to" name="pd_date_to" readonly="readonly" required="required"/></td></tr>
									</table>
									</div>
								</div>
								
								
								<div class="span4" id="dd">
									<div class="widget">
										<div class="widget-title">
											<span class="label">SEASON</span>
										</div>
										<div class="padded">
											<SELECT name="season">
											<?php
												require("admin/connection.php");
												$SQL="SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";
													
												$rs=odbc_exec($conn_db,$SQL);
												
												while(odbc_fetch_row($rs)){
													$season=odbc_result($rs,'ord_season').odbc_result($rs,'ord_season_year');
													echo '<option value="'.$season.'">'.$season.'</option>';
												}
											?>
											</SELECT>
										</div>
									
									</div>
								</div>

							<div class="span4" id="ff">
							<div class="widget">
							<table>							
								<tr><td ><span class="label">IM Status</span></td></tr>
								<tr><td ><select name="im_status" id="im_status" >
										<option value="PLANNED"> PLANNED </option>
										<option value="RELEASED"> RELEASED </option>
										<option value="RELEASED APPEND"> RELEASED APPEND </option>
										</select>
									</td></tr>			
				
							</table>
							</div>
							</div>
							
							<div class="span4" id="gg"> 
							<div class="widget">
							<table>								
								<tr><td ><span class="label">Packing Information</span><br /></td></tr>
								<tr><td ><select name="packing_status" id="packing_status" >
									<option value="AVAILABLE"> AVAILABLE </option>
									<option value="NOT "> NOT AVAILABLE </option>
								</select></td>
								</tr>
							</table>
							</div>
							</div>
							
							<div class="span4" id="hh">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Cutting Knife </span><br /></td></tr>
									<tr><td ><select name="cutting_knife" id="cutting_knife" >
										<option value="New"> New </option>
										<option value="Old"> Old </option>
									</select></td>
									</tr>
										
									</table>
								</div>
							</div>
						
							
							<div class="span4" id="ii">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Order Type </span><br /></td></tr>
									<tr><td align="left"><select name="order_type" id="order_type" >
										<option value="NEW"> NEW </option>
										<option value="REPEAT"> REPEAT </option>
										<option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
										<option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
									</select></td>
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
									<tr><td> <input type="text" class="" id="cust_code" name="cust_code" /></td></tr>	
										
									</table>
								</div>
							</div>
					
							
							<div class="span4" id="ll">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Last </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="last" name="last" /></td></tr>	
										
									</table>
								</div>
							</div>
							
							
							<div class="span4" id="mm">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Order ID </span><br /></td></tr>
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

function im_details_search_result(){


include('admin/connection.php');
	
	//$sql="Select order_id,cwd_date,shop_order_no,work_status,technical_sheet_status,om_status,packing_status,cutting_knife,order_type,cust_code,cust_po_no, last, apex_sales_part from view_om where order_id is not  null ";
	
	//	$sql="Select * from view_om where order_id is not  null ";

$user_id= $_SESSION['SESS_MEMBER_ID'];

		if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
			$sql="SELECT *  FROM [tbl_order] a INNER JOIN tbl_customer b ON a.cust_code=b.cust_code";
			}else{
			$sql="SELECT *  FROM [tbl_order] a INNER JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE b.im_responsable='$user_id' ";

			
			$sql="SELECT *  FROM [tbl_order] a INNER JOIN tbl_customer_access b ON a.cust_code=b.cust_code"
                                . "  WHERE b.user_id='$user_id' ";
			}
	
	$condition="";
	
	if(isset($_POST['order_status'])){
		
		$order_status= $_POST['order_status'];
		switch ($order_status){
			CASE "0":
			$condition.=" and a.order_status=0";
			BREAK;
			CASE "1":
			$condition.=" and a.order_status=1";
			BREAK;
			CASE "2":
			$condition.="";
			BREAK;
		}
	}
	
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
	
	
	
	if(isset($_POST['cc'])){
		$pd_date_from= "";
		$pd_date_to= "";
		$pd_date_from= $_POST['pd_date_from'];
		$pd_date_to= $_POST['pd_date_to'];
		$condition.=" and a.pd_date between '$pd_date_from' and '$pd_date_to'";
		
	
	}
	
	if(isset($_POST['dd'])){
		$season=$_POST['season'];
		$condition.=" and (a.ord_season+CONVERT(varchar,a.ord_season_year))='$season'";
		
	}
	
	
	if(isset($_POST['ee'])){
		$technical_sheet_status=$_POST['technical_sheet_status'];
		$condition.=" and a.technical_sheet_status='$technical_sheet_status'";
	
	}	
	
	if(isset($_POST['ff'])){
		$im_status=$_POST['im_status'];
		$condition.=" and a.im_status='$im_status'";
	
	}
	
	if(isset($_POST['gg'])){
		$packing_status=$_POST['packing_status'];
		$condition.=" and a.packing_status='$packing_status'";
	
	}
	
	if(isset($_POST['hh'])){
		$cutting_knife=$_POST['cutting_knife'];
		$condition.=" and a.cutting_knife='$cutting_knife'";
	
	}
	
	if(isset($_POST['ii'])){
		$order_type=$_POST['order_type'];
		$condition.=" and a.order_type='$order_type'";
	
	}
		
	if(isset($_POST['jj'])){
		$cust_po_no=$_POST['cust_po_no'];
		$condition.=" and a.cust_po_no in('$cust_po_no')";
	
	}
		
	if(isset($_POST['kk'])){
		$cust_code=$_POST['cust_code'];
		$condition.=" and a.cust_code='$cust_code'";
	
	}
		
	if(isset($_POST['ll'])){
		$last=$_POST['last'];
		$condition.=" and a.last='$last'";
	
	}
	
	if(isset($_POST['mm'])){
		$order_id=$_POST['order_id'];
		$condition.=" and a.order_id in($order_id)";
	
	}
	
	if(isset($_POST['nn'])){
		if(isset($_POST['apex_sales_part'])){
		 message('something'.$_POST['apex_sales_part']);
		}
		$apex_sales_part=$_POST['apex_sales_part'];
		$condition.=" and a.[apex_sales_part]='$apex_sales_part'";
	
	}

	$sql.=$condition;

	
	$table_name="IM_Search_Result";
	
	 $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='OM SEARCH RESULT';
	
	
	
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
			<div class="container-fluid">
				<div class="row-fluid">				
					<div class="span12">
						<div class="widget">
							<div class="widget-title">
							';
							?>
							<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
							<!--
							<a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name;?>', '<?php echo $table_name;?>')"></a>
							-->
							
							<?php
							
							echo '
							<h4>Result </h4> <i> No. of Record/s '.$count /* substr($condition, 4) */.'</i>
			
							</div>
					
							<div class="padded">';
							
						include('admin/connection.php');
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
							
							echo "<table class='table table-condensed' id='order_summary'>";
							echo "<tr><th>Order ID</th>";
							echo "<th>Cust Code</th>";
							echo "<th>Cust. Name</th>";
							echo "<th>Apex Artical</th>";
							echo "<th>Last</th>";
							echo "<th>Customer Item</th>";
							echo "<th>Customer Po.No</th>";
							echo "<th>Shop Order No</th>";
							echo "<th width='70px'>Action</th><tr>";
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$cust_code=odbc_result($rs,"cust_code");
							$cust_name=odbc_result($rs,"cust_name");
							$cust_po_no=odbc_result($rs,"cust_po_no");
							$po_ref_no=odbc_result($rs,"po_ref_no");
							$order_receive_date=odbc_result($rs,"order_receive_date");
							$cd_date=odbc_result($rs,"cd_date");
							$pd_date=odbc_result($rs,"pd_date");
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
						
						echo "<tr><td>".$order_id."</td>";
							echo "<td>".$cust_code."</td>";
							echo "<td>".$cust_name."</td>";
							echo "<td>".$apex_sales_part."</td>";
							echo "<td>".$last."</td>";
							echo "<td>".$cust_item_no."</td>";
							echo "<td>".$cust_po_no."</td>";
							echo "<td>".$shop_order_no."</td>";
						
						echo "<td>";
							
							if(SeekRecord("tbl_om_data","order_id=$order_id AND  technical_sheet_status='Delivered to Floor' ")==false or $_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
							
							echo "<form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>
							<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form>";
							
							}else{
							echo "T.S. in Floor";
							}
							
							echo "</td><tr>";
						//	echo "<td><form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>		<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
							
							}
							
							echo "</table>";

							echo '
							</div>
						</div>
					</div>
				</div>
			</div>';
		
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
 $("#ss").hide();

 }
 hide_opt();
 
 $("#search").focus(function(){
 	$("#search_option_im").fadeIn(100);
 });
 
 $("#search_option_im").hide();
 
		$("input[class='chkbox']").change(function() {
            console.log("changed");
			  $("#search_option_im").fadeIn(200);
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
                $("#ff").fadeIn("slow"); 
			
			if ($("input[name='gg']:checked").val() == 'gg')
                $("#gg").fadeIn("slow");
			
			if ($("input[name='hh']:checked").val() == 'hh')
                $("#hh").fadeIn("slow");
				
			if ($("input[name='ii']:checked").val() == 'ii')
                $("#ii").fadeIn("slow");
				
			if ($("input[name='jj']:checked").val() == 'jj')
                $("#jj").fadeIn("slow");
				
			if ($("input[name='kk']:checked").val() == 'kk')
                $("#kk").fadeIn("slow");
				
			if ($("input[name='ll']:checked").val() == 'll')
                $("#ll").fadeIn("slow");
				
			if ($("input[name='mm']:checked").val() == 'mm')
                $("#mm").fadeIn("slow");
				
			if ($("input[name='nn']:checked").val() == 'nn')
                $("#nn").fadeIn("slow");
			if ($("input[name='ss']:checked").val() == 'ss')
                $("#ss").fadeIn("slow");
	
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
			
			
			
						
						$('#cd_date_from').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#cd_date_from')[0].focus();
							  $(this).datepicker("hide");						 
						});  
			
			
						$('#cd_date_to').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#cd_date_to')[0].focus();
							 $(this).datepicker("hide");
						});  
						
						
						$('#pd_date_from').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#pd_date_from')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
						
						$('#pd_date_to').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#pd_date_to')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
						
						
			
			
			
});

</script>