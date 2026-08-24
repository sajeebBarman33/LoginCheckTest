
<!--
 Add by: Abid
  Date : 30042018

-->	

	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="<?php echo base_url(); ?>images/dashboard24x24.png"
					title="Dashboard"></a></li>
			<li><a href="#" id="search_dialog"><i class="fa fa-search fa-2x"></i></a></li>
			
		</ul>
	</div>
	
	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding: 1px;">
					<h4>FINAL INSPECTION SEARCH FORM</h4>
				</div>
			</div>
			<div class="row-fluid">
				<form method="POST"	action="<?php echo base_url(); ?>inspection/final_insp/all_insp_search_result"	enctype="multipart/form-data">
					<div class="col-md-4 col-md-offset-4">
						<div class="widget">
							<div class="padded">


								<h4><input type="checkbox" name="chk_insp_type"> INSPECTION TYPE</h4>
								
								<select class="form-control" name="insp_type">
									<option value="Final">Final</option>
									<option value="IB Inspection">IB Inspection</option>
									<option value="Inline Inhouse">Inline Inhouse</option>
									<option value="Re-Inspection">Re-Inspection</option>
								</select>

								<h4><input type="checkbox" name="chk_season"> SEASON</h4>

								<select class="input-mini" name="season">
									<option value="AW">AW</option>
									<option value="SS">SS</option>									
								</select>

								<select class="input-mini" name="season_year">
									<?php 
										for($i=date("y")+1;$i>14;$i--){
										echo '<option value="'.$i.'">'.$i.'</option>';		
										}
									 ?>

								</select>

								<h4><input type="checkbox" name="chk_cust"> CUSTOMER</h4>
								
								<select class="form-control" name="cust_code">
									 <?php

									  foreach ($customers as $cust): ?>
                                    <option value="<?php echo $cust['cust_code']; ?>"><?php echo $cust['cust_name']; ?></option>
                          		  <?php endforeach; ?>						
								</select>



								<input type="checkbox" name="chk_date"><strong> DATE BASED ON</strong> 
								<input type="radio" checked="checked" name="based_on" value="cd_date">CD DATE 
								<input type="radio" name="based_on" value="pd_date">PD DATE 


								<input type="text" class="input-medium datepicker" name="date_from" placeholder="Date From">

								<input type="text" class="input-medium datepicker" name="date_to" placeholder="Date To">

								<button type="submit"><i class="fa fa-search"></i>Search</button>
								
							</div>
						</div>
					</div>


				</form>
			</div>
		</div>
	</div>
