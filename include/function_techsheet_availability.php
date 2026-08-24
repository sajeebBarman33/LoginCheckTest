<?php 
if(isset($_POST["Submit"]))
{
//$order_status = $_POSt["order_status"];

$pd_date_from =$_POST["pd_date_from"]; 
$pd_date_to =$_POST["pd_date_to"];
$cd_date_from =$_POST["cd_date_from"]; 
$cd_date_to =$_POST["cd_date_to"];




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
function om_ts_availability(){
?>



<form method="POST" action="include/ts_excel.php" id="frm_om_export_excel" name="frm_om_export_excel">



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
						<h5>Download Tech Sheet Availability in Excel</h5>
					</div>
			
					<div class="padded">	
						
						
                    <div class="column">
	                 <div class="form-group">
	                 	<label>PD From</label>
	                 	<input type="date" name="pd_date_from" >
	                 </div>
	                 <div class="form-group">
	                 	<label>CD From</label>
	                 	<input type="date" name="cd_date_from" >
	                 </div> 
                    </div>	
                    <div class="column">
	                 <div class="form-group">
	                 	<label>PD To</label>
	                 	<input type="date" name="pd_date_to" >
	                 </div>
	                 <div class="form-group">
	                 	<label>CD To</label>
	                 	<input type="date" name="cd_date_to" >
	                 </div> 
                    </div>					
	                 <div class="form-group">
	                 	<input type="submit" name="Submit"  >
	                 </div>    
            </div>
                   
	                 
	               </div>
	             </div>
	           </div>
	         </div>
           </div>
         </div>
       </div>
	</form>
					
		

<?php
}


