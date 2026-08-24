<?php

/* 
	Simulation Date wise Search for P.D date update
 */

function search_for_pd_update_by_sminulation_date(){
?>



	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="sql_search_for_pd_update_by_sminulation_date" />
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
				<div class="span4" style="text-align:right;">
					<div class="widget">
						<div class="widget-title">
							<h4>Search Simulation date wise For  Planned Date Update </i></h4>
						</div>
						<div class="padded">
							<button type="submit" id="search_btn" name="om_search_option"> Search </button>
						<table >
							<tr><td >From</td><td> <input type="text" class="datepicker" id="cd_date_from" name="s_date_from" placeholder="yyyy-mm-dd"/></td></tr>
							<tr><td >To</td><td><input type="text" class="datepicker" id="cd_date_to" name="s_date_to" placeholder="yyyy-mm-dd" /></td></tr>
						</table>
						</div>
					</div>				
				</div>
			</div>
			
			
		<div>
	</form>	

<?php
}
function sql_search_for_pd_update_by_sminulation_date(){
?>

<div class="sidebar">

<form method="POST" action="home.php" id="pd_date_update_form"  class="form-horizontal" enctype="multipart/form-data" role="form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
<input type="hidden" name="sql" value="sql_pd_date_update_from_simulation" >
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
						<input type="checkbox" id="checkall" style="text-align:left;" />Check/Uncheck All.
						<div class="pull-right">
							Planned Delivery Date<input type='text' class='input-medium datepicker' name='pd_date' required="required" >
							<button type="submit" id="submit" class="btn btn-info" disabled > Submit </button>
							<br />
		
						</div>
						</div>
						<div class="padded">
						
						</div>
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
	
	<?php
		
	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);
		$i=1;
		
			$user_id= $_SESSION['SESS_MEMBER_ID'];
			$sql="select a.* from dbo.tbl_om_data_for_mrp b
					left join tbl_order a on a.order_id=b.order_id
					where a.order_status=1 AND a.pd_date is null ";
		
				$condition="";
				
					$s_date_from= "";
					$s_date_to= "";
					$s_date_from= $_POST['s_date_from'];
					$s_date_to= $_POST['s_date_to'];
				
					$condition.="AND a.order_id in(SELECT sim.order_id FROM [temp_tbl_for_pwd_update_history]  sim WHERE sim.order_status=1 and sim.cd_date between '$s_date_from' and '$s_date_to')";
							
			$sql.=$condition;
		
		$rs=odbc_exec($conn_db,$sql);
		echo "<div id='checkboxes'>";
				echo "<table class='table table-condensed' id='list_for_pd_set'>";
				echo "<thead><tr id='row_header'><th>Order ID</th>";
				echo "<th>Cust. Name</th>";
				echo "<th>Customer Po.No</th>";
				echo "<th>Apex Artical</th>";
				echo "<th>Last</th>";
				echo "<th>Shop Order No</th>";
				echo "<th>Order Type</th>";
				echo "<th>CD Date</th>";
				echo "<th>Quantity</th></tr></thead>";
			
					while(odbc_fetch_row($rs)){
					$sl=odbc_result($rs,"sl");
					$order_id=odbc_result($rs,"order_id");
					$apex_code=odbc_result($rs,"apex_code");
					$cust_po_no=odbc_result($rs,"cust_po_no");
					$po_ref_no=odbc_result($rs,"po_ref_no");
					$order_receive_date=odbc_result($rs,"order_receive_date");
					$cd_date=odbc_result($rs,"cd_date");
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
						//echo "<input type='checkbox' name='chk_box[]' value='".$i."' class='chkbox'>";
						echo "<td><input type='checkbox' name='checkbox[]' class='chkbox' id='".$i."' value='".$i."'  ></input>";
						echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
						echo "<td>".$apex_code."</td>
							<td>".$cust_po_no."</td>
							<td>".$apex_sales_part."</td>
							<td>".$last."</td>
							<td>".$shop_order_no."</td>
							<td>".$order_type."</td>
							<td>".date('Y-m-d', strtotime($cd_date))."</td>
							<td>".$totalqty."</td>";
						echo "</tr>";
							$i++;
				}
						echo "</table>";
					
echo "						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>			
";

		echo '</form>';

}

function sql_pd_date_update_from_simulation(){

		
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
		$pd_date= date('Y-m-d',strtotime($_POST['pd_date']));
		$update_date= date('Y-m-d H:i:s');
		
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id				=clean($_POST['order_id'.$i]);
			$user_id				= $_SESSION["SESS_MEMBER_ID"];
			$entry_date				= date('Y-m-d H:i:s');	
		
			$complete_id.=','.$order_id;
			 		
		}
		$order_id=substr($complete_id,1);
		
			
			/* tbl_order */
			$SQL="UPDATE tbl_order SET pd_date='$pd_date', update_date='$update_date' where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);
			
			/* tbl_released_order_om */
			
			$SQL="UPDATE tbl_released_order_om SET pd_date='$pd_date', update_date='$update_date' where order_id in($order_id)";
			odbc_exec($conn_db,$SQL);
		
		
		/* tbl_order update for IM */
		
				
		$sql="INSERT INTO [tbl_order_history]
		([order_id]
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
			  ,[ord_season_year])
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
		User '.$to_name.' just set <strong>Planned Delivery Date</strong> of one or more order ID. <br/>';

			$table_data.="<br/> Change/s are as follows <br/><br/> <table style='font-family: verdana,arial,sans-serif;	font-size:11px;	color:#333333;	border-width: 1px;	border-color: #666666;	border-collapse: collapse;' border=1><tr><th>Order ID </th><th>Customer </th><th>PD Date</th></tr>";
				
			foreach($_POST['checkbox'] as $j)
				{
					$order_id		=clean($_POST['order_id'.$j]);
					$pd_date	=clean($_POST['pd_date']);
					$cust_name	=ReturnFieldValue("tbl_order","order_id=$order_id","cust_name");
					
					$table_data.="<tr><td>".$order_id."</td><td>".$cust_name."</td><td>".$pd_date."</td><tr>";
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

$subject='Planned date changed BY '. strtoupper($to_name);

 $email_message;
 $myEmail=$_SESSION['SESS_EMAIL'];
 $to=$myEmail;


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
			
			
			$('.chkbox').attr('checked', false);
			 
                 $("#checkall").click(function(){
					if($("#checkall").is(":checked")){
						$("#checkboxes").find(":checkbox").attr("checked",this.checked);
						$("table#list_for_pd_set tr").css("background-color","#A1CD5F");
						$("#row_header").css("background-color","#FFFFFF");
					   }else{
						$("#checkboxes").find(":checkbox").attr("checked",this.checked);
						$("table#list_for_pd_set tr").css("background-color","#FFFFFF");
					   }
                 });
				 
				 $( "#pd_date_update_form" ).submit(function( event ) {
						
					var r= confirm("Do you want to update Planned Delivey Date?");
					if(r==true){
						return;
						}else{
						event.preventDefault();		
						}	
					});
				
				
	$('body').on('click', '.chkbox', function() {
			
		//$("input[type='checkbox']:checked").each(function(){
		//});
		
			var id = $(this).attr('id');
			
			if($("#"+id).is(":checked")){
			var row=$(this).parents('tr');
			 	row.css("background-color","#A1CD5F");
				//row.insertBefore($("table tr:first"));
				//$("#row_header").after(row);
				
				
			}else{
			var row=$(this).parents('tr');
				row.css("background-color","#DCDCDC");
			//	$("table#list_for_pd_set tr:last").after(row);
			}
			
			$("#submit").attr('disabled',!$('.chkbox').is(':checked'));
			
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
