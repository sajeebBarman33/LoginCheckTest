				<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</a>

		  
		  <!-- menu --->
		<div class="nav-collapse">
		  <ul class="nav">
		  <?php
		  if($_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_PREVELIGE"]=="IM Admin" || $_SESSION["SESS_AREA"]=="IM" ||$_SESSION["SESS_AREA"]=="ALL") {?>
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#"> IM Order Manage <b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="home.php?m=<?php echo md5('new_order') ?>">New Order</a></li>
				<li><a href="home.php?m=<?php echo md5('search_order_id_for_pi_update') ?>">Search For PI Update</a></li>
				<!--
                <li><a href="home.php?m=<?php echo md5('update_order') ?>">Update Order</a></li>
				-->
                <li><a href="home.php?m=<?php echo md5('im_release') ?>">Order Release</a></li>
                	<li class="dropdown-submenu">
						<a tabindex="-1" href="#">IM Reports</a>
						<ul class="dropdown-menu">
							<li><a href="home.php?m=<?php echo md5('customer_wise_im_report') ?>">Customer Order</a></li>
							<!--
							<li><a href="home.php?m=<?php echo md5('edit_mrp_status') ?>">Edit MRP Status</a></li>
							-->
               
						</ul>
					</li>		
              </ul>
            </li>
		    
			<li id="order"></li>
			
			<?php } 
			
			if($_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_PREVELIGE"]=="IM Admin" || $_SESSION["SESS_AREA"]=="IM" || $_SESSION["SESS_AREA"]=="PD" ||$_SESSION["SESS_AREA"]=="ALL") {?>
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#"> Sample Order <b class="caret"></b></a>
            			<ul class="dropdown-menu">
						<?php if($_SESSION["SESS_AREA"]=="IM" || $_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_PREVELIGE"]=="IM Admin" ){ ?>
							<li><a href="home.php?m=<?php echo md5('sample') ?>">Create Sample Order</a></li>
						<?php } ?>
						
							<li><a href="home.php?m=<?php echo md5('search_sample_awb_update') ?>">AWB No Update</a></li>
							<li><a href="home.php?m=<?php echo md5('search_sample_approval_update') ?>">Approval Update</a></li>
							
							
							<li><a href="home.php?m=<?php echo md5('bulk_sample_status_update_pd') ?>">Category Status & PD Sl Update</a></li>
				
							<li class="dropdown-submenu">
							<a tabindex="-1" href="#">Sample Search</a>
								<ul class="dropdown-menu">
									<!--	<li><a href="home.php?m=<?php echo md5('search_sample_order') ?>">Search Sample</a></li> -->
										<li><a href="home.php?m=<?php echo md5('sample_details_search_form') ?>">Search Sample Details</a></li>
								</ul>
							</li>
               
							<li class="dropdown-submenu">
							<a tabindex="-1" href="#">Sample Report</a>
								<ul class="dropdown-menu">
									<li><a href="home.php?m=<?php echo md5('sample_eport_date_wise') ?>">Date wise Sample</a></li>
									<li><a href="home.php?m=<?php echo md5('sample_approval_remarks_info') ?>">Date wise Remarks & Approval</a></li>
								</ul>
							</li>
               
						</ul>
				</li>
			
			
			<?php } 
			



			if($_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_AREA"]=="OM" ||$_SESSION["SESS_AREA"]=="ALL") {?>
			
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">OM Order Manage <b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="home.php?m=<?php echo md5('om_entry_form') ?>">OM Entry Form</a></li>
				<li><a href="home.php?m=<?php echo md5('shop_order_verify') ?>">Create Shop Order</a></li>
				<li><a href="home.php?m=<?php echo md5('om_update_list') ?>">OM Update List</a></li>
				<!--
				<li data-toggle="modal" data-target="#simulation_pd_date"><a>Simulation Date wise PD Update</a></li>
				-->
				<li class="dropdown-submenu">
						<a tabindex="-1" href="#">Planned Date</a>
						<ul class="dropdown-menu">
						<li><a href="home.php?m=<?php echo md5('search_for_pd_update_by_sminulation_date') ?>">Set PD Date</a></li>
						<?php
						if(($_SESSION["SESS_PREVELIGE"]=="OM Admin" && $_SESSION["SESS_AREA"]=="OM") ||$_SESSION["SESS_AREA"]=="ALL") {?>
						<li><a href="home.php?m=<?php echo md5('search_for_pd_update') ?>">Update PD Date</a></li>
						<?php } ?>
						</ul>
					</li>
				
			
				<li><a href="home.php?m=<?php echo md5('search_for_rd_update') ?>">Revised Delivery Date Update</a></li>
				
				<li><a href="home.php?m=<?php echo md5('om_export_excel') ?>">Export To Excel</a></li>
			
				<li><a href="home.php?m=<?php echo md5('release_from_mrp') ?>">Order Release</a></li>
			
					<li class="dropdown-submenu">
						<a tabindex="-1" href="#">OM Reports</a>
						<ul class="dropdown-menu">
							<li><a href="home.php?m=<?php echo md5('customer_po_month') ?>">Month wise Report</a></li>
							<!--
							<li><a href="home.php?m=<?php echo md5('edit_mrp_status') ?>">Edit MRP Status</a></li>
							-->
               
						</ul>
					</li>
			
            
			</ul>
            </li>
			
			
			<?php } ?>
			
			
			<?php 
			
			  if($_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_AREA"]=="MRP User" || $_SESSION["SESS_AREA"]=="MRP Admin" || $_SESSION["SESS_AREA"]=="ALL") {?>
			
			
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">MRP Order Manage <b class="caret"></b></a>
              <ul class="dropdown-menu">
					<?php if($_SESSION["SESS_AREA"]=="MRP Admin" || $_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_AREA"]=="ALL"){ ?>
					<li class="dropdown-submenu">
						<a tabindex="-1" href="#">Basic Setup</a>
						<ul class="dropdown-menu">
							<li><a href="home.php?m=<?php echo md5('add_mrp_status') ?>">Add MPR Status</a></li>
							<li><a href="home.php?m=<?php echo md5('edit_mrp_status') ?>">Edit MRP Status</a></li>
               
						</ul>
					</li>
					<?php } ?>
					
					<li><a href="home.php?m=<?php echo md5('mrp_receive_from') ?>">MRP Entry Form</a></li>	
					<li><a href="home.php?m=<?php echo md5('mrp_update_list') ?>">MRP Update List</a></li>
					<li><a href="home.php?m=<?php echo md5('mrp_export_excel') ?>">Export To Excel</a></li>
              </ul>
            </li>
			
			
			<?php } ?>
			

			<!-- QC Menu-->
			

			
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">QC <b class="caret"></b></a>
              <ul class="dropdown-menu">
			  <?php if($_SESSION["SESS_PREVELIGE"]=="QC Admin" || $_SESSION["SESS_AREA"]=="ALL"){ ?>
					
					<li class="dropdown-submenu">
						<a tabindex="-1" href="#">Basic Setup</a>
						<ul class="dropdown-menu">
							<li><a href="home.php?m=<?php echo md5('qc_defect_group_form') ?>">DEFECT GROUP</a></li>
							<li >
								<a href="home.php?m=<?php echo md5('qc_defect_code_entry_form') ?>">DEFECT</a>
							</li>
							<li >
								<a href="home.php?m=<?php echo 'explanation'; ?>">DEFECT EXPLANATION</a>
							</li>
							
							
						</ul>
					</li>
				<?php }
				 if($_SESSION["SESS_AREA"]=="IM" || $_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_AREA"]=="ALL"){ ?>
			
					
					<li><a href="home.php?m=<?php echo md5('qc_request_form_ib') ?>">QC Claim Request Form</a></li>	
					<li><a href="home.php?m=<?php echo md5('qc_req_edit_list_for_ib') ?>">QC Claim Request List For Update</a></li>	
					<li><a href="home.php?m=<?php echo md5('qc_request_list_for_complete') ?>">QC Claim Request List For Complete</a></li>	
				<?php }
				
				 if($_SESSION["SESS_PREVELIGE"]=="QC Admin" || $_SESSION["SESS_PREVELIGE"]=="admin" || $_SESSION["SESS_AREA"]=="ALL"){ ?>
			
					
					<li><a href="home.php?m=<?php echo md5('qc_request_list_for_qc_admin') ?>">Claim Request List QC Admin</a></li>	
					<li><a href="home.php?m=<?php echo md5('qc_admin_edit_list') ?>">Claim Request Edit List QC Admin</a></li>	
					
				<?php } 
				
				if($_SESSION["SESS_AREA"]=="QC" || $_SESSION["SESS_PREVELIGE"]=="QC Admin" || $_SESSION["SESS_AREA"]=="ALL"){ ?>
					<li><a href="home.php?m=<?php echo 'qc_observation_list'; ?>">Claim Observation Entry List</a></li>
					<li><a href="home.php?m=<?php echo 'qc_observation_update_list' ?>">Claim Observation Update List</a></li>
							
					<?php } ?>
					
				
				<li><a href="home.php?m=qc_dtls_query_form">Search For Analysis </a></li>
              </ul>
            </li>
			
			

			<!-- QC Menu END-->
						
			
			
			
			
			
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">Reports <b class="caret"></b></a>
              <ul class="dropdown-menu">
			    
				<?php if($_SESSION["SESS_AREA"]!="agent"){ ?>
				<li><a href="home.php?m=order_summary">CD date wise Order Summary</a></li>
			    <li><a href="home.php?m=order_summary_fdd">Planned Delivery Date wise Summary</a></li>
				
				<li><a href="home.php?m=pd_order_summary_with_srf">Planned Delivery Date wise order with Sample Info</a></li>
				
				<li><a href="home.php?m=rpt_sample_status_on_pd_plan">Freezing plan with Sample Status</a></li>
				
				
				<li class="dropdown-submenu">
					<a tabindex="-1" href="#">Order Change Info</a>
					<ul class="dropdown-menu">
						<li><a href="home.php?m=<?php echo md5('order_change_im_table') ?>">Change Report 1 (ALL) </a></li>
						<li><a href="home.php?m=<?php echo md5('order_change_om_table') ?>">Change Report 2 (Release Append)</a></li>

					</ul>
				</li>
				
                <li><a href="home.php?m=report">Size wise Report</a></li>
				<li><a href="home.php?m=monthly_summary">CD date wise Month wise Summary</a></li>
				<li><a href="home.php?m=fd_date_wise_monthly_summary">PD date Month wise Summary</a></li>
				
				
				<li class="divider"></li>
                <li class="nav-header">Material</li>
				<li><a href="home.php?m=<?php echo md5('typewise_material') ?>">Order Type wise Material</a></li>
				<li class="divider"></li>
				<li><a href="home.php?m=<?php echo md5('date_trend') ?>">Order Date Trend</a></li>
				<li class="divider"></li>
				<li><a href="home.php?m=article_with_pic">Catalog - Season Wise</a></li>
				<li class="divider"></li>
				<!--
                <li class="nav-header">Material</li>
				-->
				
				<li><a href="home.php?m=<?php echo md5('search_inv_wise_order') ?>">Delivery Status</a></li>
				<li><a href="home.php?m=<?php echo md5('ex_factory_date_wise') ?>">Ex Factory Date Wise Order</a></li>
				<li><a href="home.php?m=<?php echo md5('season_wise_delivery_status') ?>">Season Wise Pending Shipment</a></li>
				
				<li><a href="home.php?m=<?php echo md5('search_production_status_wise_order') ?>">Production Status</a></li>
				
				<?php } else { ?>
				
				<li><a href="home.php?m=<?php echo md5('search_inv_wise_order') ?>">Delivery Status</a></li>
				<li><a href="home.php?m=<?php echo md5('season_wise_delivery_status') ?>">Season Wise Pending Shipment</a></li>
				
				<li><a href="home.php?m=<?php echo md5('search_production_status_wise_order') ?>">Production Status</a></li>
				
				<?php }?>
				
              </ul>
            </li>
			
		
		 </ul>
		 
 <ul class="nav pull-right">
 <?php if ($_SESSION["SESS_PREVELIGE"]=="admin")
 {
 ?>
 			
			 <li class="dropdown">
					<!--<a tabindex="-1" href="#">CD Date Shift Simulation </a>-->
					<a data-toggle="dropdown" class="dropdown-toggle" href="#">Simulation<b class="caret"></b></a>
					<ul class="dropdown-menu">
						<li><a href="home.php?m=<?php echo md5('search_order_id_for_pwd_date_update') ?>">Search For Simulation</a></li>
						<li><a href="home.php?m=<?php echo md5('fnc_update_in_simulation') ?>">Update Simulation Date</a></li>			
						<!--
						<li><a href="home.php?m=<?php echo md5('customer_wise_im_report_from_temp') ?>">CD date Change Report</a></li>
						-->
						<li><a href="home.php?m=<?php echo md5('report_after_simulation_deploy') ?>">Simulation Date wise Report </a></li>
						<li><a href="home.php?m=<?php echo md5('clear_pwd_temp_table') ?>">Remove Simulated Record</a></li>
						
					</ul>
				</li>
			
			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">Live Change <b class="caret"></b></a>
              <ul class="dropdown-menu">
				
					<li><a href="home.php?m=<?php echo md5('search_for_simulation_deploy') ?>">Simulation date Deploy</a></li>
					
					<li><a href="home.php?m=<?php echo md5('search_for_pd_update') ?>">Planned Date Update</a></li>
			
              </ul>
			</li>
			
			
 			<li class="dropdown">
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">Administration<b class="caret"></b></a>
              <ul class="dropdown-menu">
				  <li><a href="home.php?m=add_customer">Add Customer</a></li>
				  <li><a href="home.php?m=edit_customer">Customer List For Edit</a></li>
              
			  	 <li class="divider"></li>
                  <li><a href="home.php?m=add_last">Add Last</a></li>
				  <li><a href="home.php?m=edit_last">Edit Last</a></li>
				  
				<li class="divider"></li>
				<li class="dropdown-submenu">
				<a tabindex="-1" href="#">User Manage </a>
				<!--  <a data-toggle="dropdown" class="dropdown-toggle" href="#">User Manage <b class="caret"></b></a>-->
				  <ul class="dropdown-menu">
					<li><a href="home.php?m=<?php echo md5('user_entry') ?>">Add User</a></li>
					<li><a href="home.php?m=<?php echo md5('user_edit') ?>">Edit User</a></li>
				   
				  </ul>
				</li>
				  
              </ul>
			</li>
			
			
<?php
 }
 ?>
 
			<li class="dropdown">
			
              <a data-toggle="dropdown" class="dropdown-toggle" href="#">Hi! <?php echo $_SESSION['SESS_NAME']; ?><b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="admin/logout.php" >Log out</a></li>
                <li><a href="home.php?m=<?php echo md5('change_pass') ?>">Change Password</a></li>
                
              </ul>
            </li>
 
        
          </ul>
	</div>	  
		  