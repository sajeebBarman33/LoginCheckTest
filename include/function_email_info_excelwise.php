<!-- SKB; Date:20-10-2022 --> 
<?php 
function change_management(){
	
?>
   
    <div class="main-area">
	<h2 class="m-auto text-center">Change Notification </h2>
        <div class="table-content">
            <div class="container-fluid">
                <div class="row-fluid">
                            <div class="panel-body">
							  <a href="write_excel.php" id="status_update" ><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                <table class="table table-condensed table-bordered table-heading" id="datatable-5">
                                    <thead>
                                        <tr>
                                            <td><b>Email From</b></td>
                                            <td><b>Order Id</b></td>
                                            <td><b>Shop Order</b></td>
											<td><b>Customer</b></td>
                                            <td><b>Sales Part</b></td>
                                            <td><b>Last</b></td>
											<td><b>CD Date</b></td>
                                            <td><b>PD Date</b></td>
                                            <td><b>Quantity</b></td>
											<td><b>Field </b></td>
                                            <td><b>Previous Data</b></td>
											<td><b>Change Data</b></td>
											
                                            
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        //include("admin/connection.php");
                                       //  $sql = "select top 100 e_from,e_sub,e_body from tbl_email where e_sub like '% RELEASED APPEND%' order by sl desc";
                                       // $rs = odbc_exec($conn_db, $sql);
                                      //  while (odbc_fetch_row($rs)) {
										  
										   include("admin/connection.php");
									//	include("admin/auth.php");
									//	$user_id = $_SESSION['SESS_MEMBER_ID'];
										
                                      /*   $sql = "select top 50 tbl_email.sl,tbl_email.e_from,tbl_email.e_sub,tbl_email.e_body,tbl_email_status.e_code from tbl_email,tbl_email_status where e_sub like '% RELEASED APPEND%'  and tbl_email_status.e_code= tbl_email.e_code and tbl_email_status.e_status=1 and tbl_email_status.e_receiver_id='palash'  order by sl desc"; */
									  
									  $sql = "Select a.sl,a.e_from,a.e_code,a.order_id,a.shop_order,a.sales_part,a.customer,a.last,a.totalqty,a.cd_date,a.pd_date,a.field,a.previous_data,a.change_data from tbl_ib_email_change_data_info a ,tbl_email_status_ib b where a.e_code=b.e_code and b.e_status=1 and a.field !='No changes 'order by sl desc";
									  
                                        $rs = odbc_exec($conn_db, $sql);
                                       $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Change_Management_file' . date("_d_M_Y h_i_s_a");
									$e_code1 ='';
                                        while (odbc_fetch_row($rs)) {
											$e_code1 .= "'".odbc_result($rs, 'e_code')."',";
											$e_code = rtrim($e_code1,",") ;
										//	echo $e_code;
                                            ?>
                                             <tr>
                                             <td><?php echo odbc_result($rs, "e_from"); ?></td>
                                             <td><?php echo odbc_result($rs, "order_id"); ?></td>
                                             <td><?php echo odbc_result($rs, "shop_order"); ?></td>
											 <td><?php echo odbc_result($rs, "customer"); ?></td>
                                             <td><?php echo odbc_result($rs, "sales_part"); ?></td>
                                             <td><?php echo odbc_result($rs, "last"); ?></td>
											 <td><?php echo odbc_result($rs, "cd_date"); ?></td>
                                             <td><?php echo odbc_result($rs, "pd_date"); ?></td>
                                             <td><?php echo odbc_result($rs, "totalqty"); ?></td>
											 <td><?php echo odbc_result($rs, "field"); ?></td>
											 <td><?php echo odbc_result($rs, "previous_data"); ?></td>
											 <td style="background-color:#FFFF00"><?php echo odbc_result($rs, "change_data"); ?></td>
                                             <!--<td><button id="btnRead"  name="btnRead"><a href="function_email_status_change.php?ecode='<?php echo $e_code ?>'">Viewed</a></button> -->
                                             </tr>
                                                 <?php
                                        }
                                       ?>
                                    </tbody>
									 <input type='hidden' id ="e_code" value="<?php echo $e_code ?>">
									 
									 <?php  
									 
									 
									 
									 ?>
                                </table>
                            </div>
						<!--	<script>
							$(document).ready(function(){
								$("#status_update").click(function(){
									alert('It Works');
								});
							});
							
							</script> -->
							<script>
								$(document).ready(function(){
									$("#status_update").click(function(){
									//	location.href="write_excel.php";
											//	 target="_blank";
									
								   var e_code = $("#e_code").val();
								 //var a=  window.location.reload();
								 //  if(a==true){
								 //  	alert('done');
								//   }
								   
								 $.ajax({
												url: 'change_ib_email_update_status.php',
												type: 'POST',
												data: {e_code: e_code},
												
												dataType: 'json',
											   success: function (data) {
												//	alert("DOne");

													console.log(data);
												 //  window.location.reload(true);
												//  var loc =   window.location.href = window.location.href;
										   //     setInterval('location.reload()', 3000);
												//  console.log(loc);

												} 
												

												}); 


							  });
							});
								//This code is runnig successfully
						//	 $(document).ajaxStop(function(){
						//		window.location.reload();
						//	});
    
		
</script>
                        
                 </div>
            </div>
        </div>
    </div>
 
<?php
}