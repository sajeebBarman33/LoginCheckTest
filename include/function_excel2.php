<?php 
if(isset($_POST["Submit"]))
{
//$order_status = $_POSt["order_status"];
$cd_date_from =$_POST["cd_date_from"];
$cd_date_to =$_POST["cd_date_to"];
$pd_date_from =$_POST["pd_date_from"]; 
$pd_date_to =$_POST["pd_date_to"];
//$ord_season=$_POST["ord_season"] ;
//$ord_season_year=$_POST["ord_season_year"] ;
$im_status =$_POST['im_status'];
$ord_sea_year = $_POST['ord_sea_year'];


}

?>

<style>
	.column {

    float: left;
     width: 50%;
    column-gap: 20px;
} 

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
</style>

<?php 
function om_export_excel2(){
?>



<form method="POST" action="include/write_excel2.php" id="frm_om_export_excel" name="frm_om_export_excel">
<input type="hidden" name="sql" value="om_export_excel_result" />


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
    <div style="margin-top: 10px;">
           	<button><a href="http://172.16.1.7/OMS/live_size.php" target="_blank"> Schedular for size and shipment info</a></button>
           </div>
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>Download Master File in Excel</h5>
					</div>
			
					<div class="padded">	
					<div class="form-group">
	                 	<label>IM Status</label>
	                 	<select name="im_status">
						    <option value="ALL">All</option>
							<option value="RELEASED">RELEASED</option>
							<!--<option value="Released Append">RELEASED APPEND</option> -->
							<option value="PLANNED">PLANNED</option>

						</select>
	                 </div>
					  <div class="form-group">
					 <label>Season </label>
						<input type="text" name="ord_sea_year[]">
							
					 </div>
						<div class="column">

	                 <div class="form-group">
	                 	<label>CD From</label>
	                 	<input type="date" name="cd_date_from" >
	                 </div>
	                 <div class="form-group">
	                 	<label>PD From</label>
	                 	<input type="date" name="pd_date_from" >
	                 </div>
	                <!-- <div class="form-group">
	                 	<label>Order Season</label>
	                 	<input type="text" name="ord_sea_year[]" >

	                 </div> -->
	                 
                     </div>
                   <div class="column">
                   	<div class="form-group">
	                 	<label>CD To</label>
	                 	<input type="date" name="cd_date_to" >
	                 </div>
	                 <div class="form-group">
	                 	<label>PD TO</label>
	                 	<input type="date" name="pd_date_to" >
	                 </div>
	                 
	              <!--   <div class="form-group">
	                 	<label>Order Season Year</label>
	                 <select name="ord_season_year" >
	                 	    <option value=""></option>
	                 		<option value="22">22</option>
	                 		<option value="21">21</option>
	                 		 <option value="23">23</option>
	                 		<option value="24">24</option>                    
							<option value="20">20</option>
                            <option value="19">19</option>
	                 		<option value="18">18</option>
                            <option value="17">17</option>
	                 	</select>
	                 

	                 </div> -->
	                 
                    </div>
	                

	                 
	                 <div class="form-group">
	                 	<input type="submit" name="Submit"  >
	                 </div>
						</form>
					</div>
				</div>
			</div>
					</div>
				</div>
			</div>
		</div>

		

<?php
}


