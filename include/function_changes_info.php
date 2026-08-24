<?php 
if(isset($_POST["Submit"]))
{
$entry_date_from =$_POST["entry_date_from"];
$entry_date_to =$_POST["entry_date_to"];



}
?>

</style>

<?php 
function email_info_in_excel(){
?>



<!--<form method="POST" action="include/write_excel3.php" id="frm_om_export_excel" name="frm_om_export_excel">
<input type="hidden" name="sql" value="email_info_in_excel_result" />  -->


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
		
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Export</h4>
			</div>
		</div>		
		<div class="container-fluid">
		<div class="row-fluid">
		
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>Download Change Info File in Excel</h5>
					</div>
			
					<div class="padded">	
				

	             <!-- <div class="form-group">
	                 	<label>Entry Date From</label>
	                 	<input type="date" name="entry_date_from" >
	                 </div>
	                 <div class="form-group">
	                 	<label>Entry Date To</label>
	                 	<input type="date" name="entry_date_to" >
	                 </div> 
					  <div class="form-group">
	                 	<input type="submit" name="Submit">
	                 </div>
	                -->
					<div>
               	    <button><a href="http://192.168.11.106:8080/U1_OMS/OmsEmailNotification" target="_blank"> Click here</a></button>
                    </div>
	                 
							
						<!-- </form> -->
					</div>
				</div>
			</div>
					</div>
				</div>
			</div>
		</div>

<?php
}


?>
