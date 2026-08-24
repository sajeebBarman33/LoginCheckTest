<?php 
if(isset($_POST["Submit"]))
{
	$change_type = $_POST["change_type"];
$update_from =$_POST["update_from"];
$update_to =$_POST["update_to"];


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
function pd_date_changes_report(){
?>



<form method="POST" action="include/pddate_changes_excel.php" id="frm_om_export_excel" name="frm_om_export_excel">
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
				<h4>PD/RD DATE CHANGES REPORT</h4>
			</div>
		</div>		
		<div class="container-fluid">
		  <div style="margin-top: 10px;">
           	
           </div>
		<div class="row-fluid">
		
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>Download PD Date Changes Info in Excel</h5>
					</div>
			
					<div class="padded">
                     <div class="form-group">
	                 	<label>Change Type</label>
	                 	<select name="change_type">
						<option value="PD">PD</option>
						<option value="RD">RD</option>
						</select>
	                 </div>					
						

	                 <div class="form-group">
	                 	<label>Update From</label>
	                 	<input type="date" name="update_from" >
	                 </div>
					 	<div class="form-group">
	                 	<label>Update To</label>
	                 	<input type="date" name="update_to" >
	                 </div>
	                 
	                 
	                 
	                 <div class="form-group">
	                 	<input type="submit" name="Submit">
	                 </div>
					 </div>
					 </div>
                    </div>
					</div>
					</div>
					</div>
					</div>

						

							
						</form>
					</div>
				</div>
			</div>
		</div>

<?php
}


