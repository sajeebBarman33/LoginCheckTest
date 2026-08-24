<?php 
if(isset($_POST["Submit"]))
{
$size_region = $_POST["size_region"];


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
function om_shoporder_excel(){
?>



<form method="POST" action="include/write_excel5.php" id="frm_om_export_excel" name="frm_om_export_excel">
<input type="hidden" name="sql" value="om_shoporder_excel_result" />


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
						<h5>Download Shop order File For IFS</h5>
					</div>
			
					<div class="padded">	
						
        <!--         <div class="form-group">
	                 	<label>Size Region</label>
	                 	<select  name="size_region" >
	                 	
	                 		<option value="EUR">EUR</option>
                            <option value="US">US</option>
                            <option value="JP">JP</option>
	                 	</select> 

	                 </div> 
	                 <div class="form-group">
	                 	
						<input type='submit' name='submit'>
	                 </div>   -->
					 
					 <div>
           	<button ><a href="http://192.168.11.106:8080/U1_OMS/OrderDownloadForIFS" target="_blank"> Click here</a></button>
           </div>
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


