<!--- 
View 	: Inline inhouse INSPECTION 
author 	:Abid
create	: 19 04 2016 
-->

<form method="POST" action="knife_status_update_submit"
	enctype="multipart/form-data">
	<input type="hidden" name="user_from_id"
		value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<div class="sidebar">
		<ul>
			<li><a href="home.php?m=home"><img alt=""
					src="<?php echo base_url(); ?>images/dashboard24x24.png"
					title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt=""
					src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>
			<li><a id="aa"><button type="submit" value="Save">
						<i class="fa fa-save fa-2x"></i>
					</button></a></li>
		</ul>
	</div>

	<div class="main-area">
		<div class="table-content">
			<div class="headerbar">
				<div style="padding: 1px;">
					
				</div>
			</div>


			<div class="row-fluid">

				<div class="col-md-4">
					<div class="widget panel-primary">
						<div class="widget-title">
							<h4>KNIFE STATUS UPDATE</h4>
						</div>
						<div class="panel-body">
							<div class="input-group">
							<table class="table">
							<tr>
								<th>APEX SALES PART</th>
													<th>
													<input type="text"  id="apex_sales_part" name="apex_sales_part"/>
											<!-- 		<select id="apex_sales_part" name="apex_sales_part">
															<option value="">---Select One---</option>
                                                            <?php //foreach ($apex_sales_part as $article): ?>

                                                                <option
																value="<?php// echo $article["apex_sales_part"]; ?>">
                                                                    <?php //echo $article["apex_sales_part"]; ?>
                                                                </option>

                                                            <?php // endforeach; ?>
															</select>
											 -->
								</tr>
								<tr>
								<th>LAST</th>
											<th>		
													<input type="text"  id="Last" readonly>
								</th>
								</tr>
								<tr>
								<th>KNIFE STATUS</th>
											<th>		
													<select id="knife_status" name="knife_status">
														<option></option>
														<option value="Available">Available</option>
														<option value="Available(Knife Trial Running)">Available(Knife Trial Running)</option>
														<option value="Not Available">Not Available</option>
													</select>
								</th>
								</tr></table>
							</div>
						</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
