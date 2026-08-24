

<?php 
function dashboard(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	$area=$_SESSION['SESS_AREA'];
	
	if($area=="IM")
	{				
	?>

	<div class="sidebar">

		<form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Dashboard</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="im_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5>Today you are in touch with following id/s </h5>
					</div>	
			
					<div class="padded">					
							<?php
							$today = date("Y-m-d");
							
							include('admin/connection.php');

								$sql="SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code WHERE b.IM_responsable='$user_id' and year(entry_date)=year(GETDATE()) and  month(entry_date)=month(GETDATE()) and day(entry_date)=day(GETDATE()) order by a.order_id";
								
								echo '<table width=100% class="table">';
								echo '<tr><th>Order ID</th><th>Customer PO No</th></tr>';
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									
										while (odbc_fetch_row($rs))
										{
											
											$order_id=odbc_result($rs,"order_id");
											$cust_po_no=odbc_result($rs,"cust_po_no");
											
											echo '<tr><td>'.$order_id  .'</td><td>'. $cust_po_no .'</td></tr>';			
										}
								echo '</table>';
							?>
							
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span4" id="order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Order Details</h5>
					</div>
			
					<div class="padded">
						
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
		

	
		

<?php
}
elseif($area=="OM"){

?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=om_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Dashboard</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="im_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5></h5>
					</div>	
			
					<div class="padded">					
							
					</div>
				</div>

			</div><!--div span3-->
			
		</div><!-- div row fluid-->
		</div>
		

<?php



}elseif($area=="ALL"){

order_details_search_form();

}elseif($area=="MRP Admin" || $area=="MRP User"){

?>
	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=mrp_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Dashboard</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="im_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5></h5>
					</div>	
			
					<div class="padded">					
							
					</div>
				</div>

			</div><!--div span3-->
			
		</div><!-- div row fluid-->
		</div>
		
<?php
}else{


}
}
?>
