<?php


function om_details_search_form() {
?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="om_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="om_details_search_result" />

		<ul>
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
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
												
				<!--
							C. W. D. Date 	<input type="radio" name="rdio" value="a" /> <br/>
							Shop Order No 	<input type="radio" name="rdio" value="b"  /> <br/>
							Work Status	<input type="radio" name="rdio" value="c"  /> <br/>
							IFS Entry Date 	<input type="radio" name="rdio" value="d"  /> <br/>
							Technical Sheet Status 	<input type="radio" name="rdio" value="e"  /> <br/>
							OM Status 	<input type="radio" name="rdio" value="f"  /> <br/>
							Packing Status 	<input type="radio" name="rdio" value="g"  /> <br/>
							Cutting Knife 	<input type="radio" name="rdio" value="h"  /> <br/>
				-->
				
							
							C.D. Date 	<input class="chkbox" type="checkbox" name="a" value="a" > <br/>
							
				
							Shop Order No 	<input class="chkbox" type="checkbox" name="b" value="b"  /> <br/>
							Work Status	<input class="chkbox"  type="checkbox" name="c" value="c"  /> <br/>
						<!--
							IFS Entry Date 	<input class="chkbox"  type="checkbox" name="d" value="d"  /> <br/>
						-->
							Technical Sheet Status 	<input class="chkbox"  type="checkbox" name="e" value="e"  /> <br/>
							OM Status 	<input class="chkbox"  type="checkbox" name="f" value="f"  /> <br/>
							Packing Status 	<input class="chkbox"  type="checkbox" name="g" value="g"  /> <br/>
							Cutting Knife 	<input class="chkbox"  type="checkbox" name="h" value="h"  /> <br/>
							Order Type 	<input class="chkbox"  type="checkbox" name="i" value="i"  /> <br/>
							PO No. 	<input class="chkbox"  type="checkbox" name="j" value="j"  /> <br/>
							customer Code 	<input class="chkbox"  type="checkbox" name="k" value="k"  /> <br/>
							Last 	<input class="chkbox"  type="checkbox" name="l" value="l"  /> <br/>
							Order ID	<input class="chkbox"  type="checkbox" name="m" value="m"  /> <br/>
							Apex Sales Part	<input class="chkbox"  type="checkbox" name="n" value="n"  /> <br/>
							Order Status	<input class="chkbox"  type="checkbox" name="p" value="p"  /> <br/>
				
       
						</div>
					</div>
				</div>
				
		<div class="span10">
			<div class="widget" id="search_option">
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
							
								
								<div class="span4" id="a">
									<div class="widget">
									<span class="label">CD date</span>
									<table >
										 
										<tr><td >From</td><td> <input type="text" class="datepicker" id="cwd_date_from" name="cwd_date_from" readonly="readonly" required="required"/></td></tr>
										<tr><td >To</td><td><input type="text" class="datepicker" id="cwd_date_to" name="cwd_date_to" readonly="readonly" required="required"/></td></tr>
									</table>
									</div>
								</div>
								
								<div class="span4"  id="b"> 
									<div class="widget">

										<table>
											<tr><td ><span class="label">Shop Order No</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="shop_order_no" name="shop_order_no" /></td></tr>
										</table>
									</div>
								</div>
							
								<div class="span4" id="c"> 
									<div class="widget">
									<table>
										<tr><td><span class="label">Work Status</span></td></tr>
										<tr><td><select name="work_status" id="work_status"><option value="Excel"> Excel </option><option value="IFS"> IFS </option></select></td></tr>
									</table>
									</div>
								</div>
								
			<!--				
							<div class="span4" id="d">
								<div class="widget"> 
								 test
								</div>
							</div>
			-->				
							<div class="span4" id="e">
							<div class="widget">
							<table>
								<tr><td ><span class="label">Technical Sheet Status</span><br /></td></tr>
								<tr><td ><select name="technical_sheet_status" id="technical_sheet_status" >
									<option value="Not Started"> Not Started </option>
									<option value="Send to IM"> Send to IM </option>
									<option value="Under Review"> Under Review </option>
									<option value="Delivered to Floor"> Delivered to Floor </option>
								</select></td>
								</tr>
							</table>
							</div>
							</div>
							
							<div class="span4" id="f">
							<div class="widget">
							<table>							
								<tr><td ><span class="label">OM Status</span></td></tr>
								<tr><td ><select name="om_status" id="om_status" ><option value="IN PROCESS"> IN PROCESS </option><option value="COMPLETE"> COMPLETE </option></select></td></tr>								
							</table>
							</div>
							</div>
							
							<div class="span4" id="g"> 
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
							
							<div class="span4" id="h">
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
						
							
							<div class="span4" id="i">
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

							
							<div class="span4" id="j">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Customer PO No</span><br /></td></td></tr>
											<tr><td> <input type="text" class="" id="cust_po_no" name="cust_po_no" /></td></tr>	
									</table>
								</div>
							</div>
							
							<div class="span4" id="k">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Customer Code </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="cust_code" name="cust_code" /></td></tr>	
										
									</table>
								</div>
							</div>
					
							
							<div class="span4" id="l">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Last </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="last" name="last" /></td></tr>	
										
									</table>
								</div>
							</div>
							
							
							<div class="span4" id="m">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Order ID </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="order_id" name="order_id" /></td></tr>	
									
									</table>
								</div>
							</div>
							
							
							<div class="span4" id="n">
								<div class="widget">
									<table>
									
									<tr><td ><span class="label">Apex Sales Part </span><br /></td></tr>
									<tr><td> <input type="text" class="" id="apex_sales_part" name="apex_sales_part" /></td></tr>	
									
									</table>
								</div>
							</div>
						</div>
					</div>					
				</div>
			</div>
			
			
		<div>
	</form>	
<?php
}

function om_details_search_result(){


include('admin/connection.php');
	
	//$sql="Select order_id,cwd_date,shop_order_no,work_status,technical_sheet_status,om_status,packing_status,cutting_knife,order_type,cust_code,cust_po_no, last, apex_sales_part from view_om where order_id is not  null ";
	
	$sql="Select [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[pd_date]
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
      ,[currency]
      ,[price]
      ,[size31]
      ,[size32]
      ,[size33]
      ,[size34]
      ,[size35]
      ,[size36]
      ,[size37]
      ,[size38]
      ,[size39]
      ,[size40]
      ,[size41]
      ,[size42]
      ,[size43]
      ,[size44]
      ,[size45]
      ,[size46]
      ,[size47]
      ,[size48]
      ,[totalqty]
	  ,[rd_date]
      ,[size_region]
      ,[om_user_id]
      ,[cwd_date]
      ,[shop_order_no]
      ,[work_status]
      ,[ifs_entry_date]
      ,[technical_sheet_status]
      ,[om_status]
      ,[packing_status]
      ,[cutting_knife]
      ,[om_remarks]
      ,[entry_date]
      ,[im_user_id]
	  ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
      ,[stampa_lining1]
      ,[stampa_lining2]
      ,[stampa_socks]
      ,[stampa_sole]
       ,[so_code]
	   ,[group_no]
	   ,[ord_season]
	   ,[ord_season_year]
	  from view_om where order_id is not  null ";
	
	$condition="";
	
	
	
	if(isset($_POST['order_status'])){
		
		$order_status= $_POST['order_status'];
		switch ($order_status){
			CASE "0":
			$condition.=" and order_status=0";
			BREAK;
			CASE "1":
			$condition.=" and order_status=1";
			BREAK;
			CASE "2":
			$condition.="";
			BREAK;
		}
	}
	
	if(isset($_POST['a'])){
		$cd_date_from= "";
		$cd_date_to= "";
		$cd_date_from= $_POST['cwd_date_from'];
		
		$cd_date_to= $_POST['cwd_date_to'];
		$condition.=" and cd_date between '$cd_date_from' and '$cd_date_to'";
	}
	
	if(isset($_POST['b'])){
		$shop_order_no=$_POST['shop_order_no'];
		$condition.=" AND shop_order_no in('$shop_order_no')";
	
	}
	
	if(isset($_POST['c'])){
		$work_status=$_POST['work_status'];
		$condition.=" AND work_status='$work_status'";
	
	}
	
	if(isset($_POST['d'])){
		$work_status=$_POST['work_status'];
		$condition.=" AND work_status='$work_status'";
	
	}
	
	if(isset($_POST['e'])){
		$technical_sheet_status=$_POST['technical_sheet_status'];
		$condition.=" AND technical_sheet_status='$technical_sheet_status'";
	
	}	
	
	if(isset($_POST['f'])){
		$om_status=$_POST['om_status'];
		$condition.=" AND om_status='$om_status'";
	
	}
	
	if(isset($_POST['g'])){
		$packing_status=$_POST['packing_status'];
		$condition.=" AND packing_status='$packing_status'";
	
	}
	
	if(isset($_POST['h'])){
		$cutting_knife=$_POST['cutting_knife'];
		$condition.=" AND cutting_knife='$cutting_knife'";
	
	}
	
	if(isset($_POST['i'])){
		$order_type=$_POST['order_type'];
		$condition.=" AND order_type='$order_type'";
	
	}
		
	if(isset($_POST['j'])){
		$cust_po_no=$_POST['cust_po_no'];
		$condition.=" AND cust_po_no in('$cust_po_no')";
	
	}
		
	if(isset($_POST['k'])){
		$cust_code=$_POST['cust_code'];
		$condition.=" AND cust_code='$cust_code'";
	
	}
		
	if(isset($_POST['l'])){
		$last=$_POST['last'];
		$condition.=" AND last like '$last%'";
	
	}
	
	if(isset($_POST['m'])){
		$order_id=$_POST['order_id'];
		$condition.=" AND order_id in($order_id)";
	
	}
	
	if(isset($_POST['n'])){
		$apex_sales_part=$_POST['apex_sales_part'];
		$condition.=" AND apex_sales_part='$apex_sales_part'";
	
	}
	
	
	$sql.=$condition;
	
	$sql.=" GROUP BY [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[pd_date]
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
      ,[currency]
      ,[price]
      ,[size31]
      ,[size32]
      ,[size33]
      ,[size34]
      ,[size35]
      ,[size36]
      ,[size37]
      ,[size38]
      ,[size39]
      ,[size40]
      ,[size41]
      ,[size42]
      ,[size43]
      ,[size44]
      ,[size45]
      ,[size46]
      ,[size47]
      ,[size48]
      ,[totalqty]
      ,[size_region]
	  ,[rd_date]
      ,[om_user_id]
      ,[cwd_date]
      ,[shop_order_no]
      ,[work_status]
      ,[ifs_entry_date]
      ,[technical_sheet_status]
      ,[om_status]
      ,[packing_status]
      ,[cutting_knife]
      ,[om_remarks]
      ,[entry_date]
      ,[im_user_id]
	       ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
      ,[stampa_lining1]
      ,[stampa_lining2]
      ,[stampa_socks]
      ,[stampa_sole]
      ,[so_code]
	  ,[group_no]
	   ,[ord_season]
	   ,[ord_season_year]
	  ";

	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;
	
	
	$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='OM SEARCH RESULT';
	
	$table_name="OM_Search_Result";
	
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
							
							//echo ODBCToHTML($rs, $table_name,100000);
							echo '<table id="'.$table_name.'" class="table table-condensed table-bordered">';
							echo '<tr>';
								  echo '<th>Action</th>';
								  echo '<th>order id</th>';
								  echo '<th>shop order no</th>';
								   echo '<th>Customer Name</th>';
								  echo '<th>Apex Code</th>';
								  echo '<th>Apex Sales Part</th>';
								  echo '<th>Last</th>';
								  echo '<th>CD Date</th>';
								  echo '<th>PD Date</th>';
								
								  echo '<th>Total Qty</th>';
								  echo '<th>Group</th>';
								  echo '<th>Order Season</th>';
								  echo '<th>Order Season Year</th>';
								/*  echo '<th>work status</th>';
								  echo '<th>ifs entry date</th>';
								  echo '<th>technical sheet status</th>';
								  echo '<th>om status</th>';
								  echo '<th>packing status</th>';
								  echo '<th>cutting knife</th>';
								  echo '<th>om remarks</th>'; */
								  echo '<th>entry date</th>';
								  
								echo '</tr>';
							
							
							while( odbc_fetch_row($rs)){
							
								$order_id=odbc_result($rs,"order_id");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$cust_name = odbc_result($rs,"cust_name");
								$cust_code = odbc_result($rs,"apex_code");
								$apex_sales_part = odbc_result($rs,"apex_sales_part");
								$last = odbc_result($rs,"last");
								$cd_date = odbc_result($rs,"cd_date");
								$pd_date = odbc_result($rs,"pd_date");
								$totalqty = odbc_result($rs,"totalqty");
								$group = odbc_result($rs,"group_no");
								$ord_season = odbc_result($rs,"ord_season");
								$ord_season_year = odbc_result($rs,"ord_season_year");
							/*	$work_status=odbc_result($rs,"work_status");
								$ifs_entry_date=date("Y-m-d",strtotime(odbc_result($rs,"ifs_entry_date")));
								if($ifs_entry_date=='1970-01-01'){
									$ifs_entry_date='';
								}
								$technical_sheet_status=odbc_result($rs,"technical_sheet_status");
								$om_status=odbc_result($rs,"om_status");
								$packing_status=odbc_result($rs,"packing_status");
								$cutting_knife=odbc_result($rs,"cutting_knife");
								$om_remarks=odbc_result($rs,"om_remarks"); */
								$entry_date=odbc_result($rs,"entry_date");
								
								  echo '<tr>';
								  
								  echo "<td><form method='POST' action='home.php' id='om_data_edit' name='om_data_edit'><input type='hidden' name='sql' value='om_data_update_form'><input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' id='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td>";
								  
								  echo '<td>'. $order_id.'</td>';
								  echo '<td>'. $shop_order_no.'</td>';
								  echo '<td>'. $cust_name.'</td>';
								  echo '<td>'. $cust_code.'</td>';
								  echo '<td>'. $apex_sales_part.'</td>';
								  echo '<td>'. $last.'</td>';
								  echo '<td>'. $cd_date.'</td>';
								  echo '<td>'. $pd_date.'</td>';
								  echo '<td>'. $totalqty.'</td>';
								  echo '<td>'. $group.'</td>';
								  echo '<td>'. $ord_season.'</td>';
								  echo '<td>'. $ord_season_year.'</td>';
								  
								/*  echo '<td>'. $work_status.'</td>';
								  echo '<td>'. $ifs_entry_date.'</td>';
								  echo '<td>'. $technical_sheet_status.'</td>';
								  echo '<td>'. $om_status.'</td>';
								  echo '<td>'. $packing_status.'</td>';
								  echo '<td>'. $cutting_knife.'</td>';
								  echo '<td>'. $om_remarks.'</td>';         */
								  echo '<td>'. date("Y-m-d", strtotime($entry_date)).'</td>';
								  echo '</tr>';
							}
							
							echo '</table>';
							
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
 $("#a").hide();
 $("#b").hide();
 $("#c").hide();
 $("#d").hide();
 $("#e").hide();
 $("#f").hide();
 $("#e").hide();
 $("#f").hide();
 $("#g").hide();
 $("#h").hide();
 $("#i").hide();
 $("#j").hide();
 $("#k").hide();
 $("#l").hide();
 $("#m").hide();
 $("#n").hide();

 }
 hide_opt();
  $("#search_option").hide();
		$("input[class='chkbox']").change(function() {
            console.log("changed");
			  $("#search_option").fadeIn(200);
			  $("#a").fadeIn();
			hide_opt();
			
            if ($("input[name='a']:checked").val() == 'a')
                $("#a").fadeIn(200);
			
			if ($("input[name='b']:checked").val() == 'b')
                $("#b").fadeIn("first");
			
			if ($("input[name='c']:checked").val() == 'c')
                $("#c").fadeIn("first");
			
			if ($("input[name='d']:checked").val() == 'd')
                $("#d").fadeIn("first"); 
			
			if ($("input[name='e']:checked").val() == 'e')
                $("#e").fadeIn("first"); 
			
			if ($("input[name='f']:checked").val() == 'f')
                $("#f").fadeIn("slow"); 
			
			if ($("input[name='g']:checked").val() == 'g')
                $("#g").fadeIn("slow");
			
			if ($("input[name='h']:checked").val() == 'h')
                $("#h").fadeIn("slow");
				
			if ($("input[name='i']:checked").val() == 'i')
                $("#i").fadeIn("slow");
				
			if ($("input[name='j']:checked").val() == 'j')
                $("#j").fadeIn("slow");
				
			if ($("input[name='k']:checked").val() == 'k')
                $("#k").fadeIn("slow");
				
			if ($("input[name='l']:checked").val() == 'l')
                $("#l").fadeIn("slow");
				
			if ($("input[name='m']:checked").val() == 'm')
                $("#m").fadeIn("slow");
				
			if ($("input[name='n']:checked").val() == 'n')
                $("#n").fadeIn("slow");
			
	
        });
		
		

			$('#order_id').on("change", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			$('#result').fadeOut('first');
				$.get("im_order_for_om.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".results").html(data);
						$('#result').fadeIn('slow');
					} else {

						$(".results").html("");
						
					}
				});
			});
			
			
			
			$('#order_detail').on("click", function() {
			var q = $('#order_id').val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
			$('#result').fadeOut('first');
				$.get("im_order_for_om.php?order_id="+q +"&user_id="+user_id, function(data){
					if(q){
						
						$(".results").html(data);
						$('#result').fadeIn('slow');
					} else {

						$(".results").html("");
						
					}
				});
			});
			


// search result
		$('#result_order_details').fadeOut('first');
			
		$('#search').on("keyup", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
			var field_name=$('#field_name').val();
			var input="input="+q+"&user_id="+user_id+"&field_name="+field_name;
			
			$('#result_order_details').fadeOut('');
			
				$.get("om_order_search_result.php?"+input, function(data){
					if(q){
						$("#om_search_result").html(data);
						$('#result_order_details').fadeIn();
					} else {

						$("#om_search_result").html("");
						
					}
				});
			});
			
				


		
					$('#ifs_entry_date').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#ifs_entry_date')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
					
					$('#date_from').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#date_from')[0].focus();
							 $(this).datepicker("hide");
						});  					
					$('#date_to').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#date_to')[0].focus();
							 $(this).datepicker("hide");
						});  
						
						
						
						$('#cwd_date_from').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#cwd_date_from')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
			
			
						$('#cwd_date_to').datepicker({
						format: 'yyyy-mm-dd'
						}).on('changeDate', function(ev) {
							 $('#cwd_date_to')[0].focus();
							  $(this).datepicker("hide");
							 
						});  
			
			
			
});

</script>