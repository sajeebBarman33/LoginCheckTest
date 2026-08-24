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
                                <table class="table table-condensed table-bordered table-heading" id="datatable-5">
								<a href="write_excel.php" id="status_update" ><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                    <thead>
									
                                        <tr>
                                            <td><b>Email From</b></td>
                                            <td><b>Email Subject</b></td>
                                            <td><b>Shop Order</b></td>
											<td><b>Customer</b></td>
                                            <td><b>Sales Part</b></td>
                                            <td><b>Last</b></td>
											<td><b>CD Date</b></td>
                                            <td><b>PD Date</b></td>
                                            <td><b>Quantity</b></td>
											<td><b>Changes </b></td>
                                        <!--    <td><b>Action</b></td> -->
                                            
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
										$user_id = $_SESSION['SESS_MEMBER_ID'];
										
										
										
										
                                      /*   $sql = "select top 50 tbl_email.sl,tbl_email.e_from,tbl_email.e_sub,tbl_email.e_body,tbl_email_status.e_code from tbl_email,tbl_email_status where e_sub like '% RELEASED APPEND%'  and tbl_email_status.e_code= tbl_email.e_code and tbl_email_status.e_status=1 and tbl_email_status.e_receiver_id='palash'  order by sl desc"; */
									  
									  $sqlqry = "select tp.sl,tp.e_from,tp.e_sub,tp.e_body,tp.shop_order,tp.sales_part,tp.last,tp.customer,tp.totalqty,tp.cd_date,tp.pd_date,tp.t_data,tp.e_code from tbl_ib_email_change_data tp , tbl_email_status_ib ts  where e_sub like '% RELEASED APPEND%'  and ts.e_code= tp.e_code 
                                       and ts.e_status=1  order by sl desc";
									  
                                        $rs2 = odbc_exec($conn_db, $sqlqry);
                                        $e_code1 ='';
										
									
                                        while (odbc_fetch_row($rs2)) {
											$e_code1 .= "'".odbc_result($rs2, 'e_code')."',";
											
                                            ?>
                                             <tr>
                                             <td><?php echo odbc_result($rs2, "e_from"); ?></td>
                                             <td><?php echo odbc_result($rs2, "e_sub"); ?></td>
                                             <td><?php echo odbc_result($rs2, "shop_order"); ?></td>
											 <td><?php echo odbc_result($rs2, "customer"); ?></td>
                                             <td><?php echo odbc_result($rs2, "sales_part"); ?></td>
                                             <td><?php echo odbc_result($rs2, "last"); ?></td>
											 <td><?php echo odbc_result($rs2, "cd_date"); ?></td>
                                             <td><?php echo odbc_result($rs2, "pd_date"); ?></td>
                                             <td><?php echo odbc_result($rs2, "totalqty"); ?></td>
											 <td><?php echo odbc_result($rs2, "t_data"); ?></td>
                                           <!--  <td><button id="btnRead"  name="btnRead"><a href="function_email_status_change.php?ecode='<?php ?>'">Viewed</a></button> -->
                                             </tr>
                                                 <?php
                                        } 
										
										$e_code = rtrim($e_code1,",") ;
									
									
									//	echo $e_code;
										
										 $sql = "Select a.sl,a.e_from,a.e_code,a.order_id,a.shop_order,a.sales_part,a.customer,a.last,a.totalqty,a.cd_date,a.pd_date,a.field,a.previous_data,a.change_data from tbl_ib_email_change_data_info a ,tbl_email_status_ib b where a.e_code=b.e_code and b.e_status=1 and a.field !='No changes'  and a.e_code in ($e_code)";
									  
                                        $rs = odbc_exec($conn_db, $sql);
                                       $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Change_Management_file' . date("_d_M_Y h_i_s_a"); 
										
                                       ?>
									 
									   
									   
                                    </tbody>
									 <input type='hidden' id ="e_code" value="<?php echo $e_code ?>">
                                </table>
                            </div>
                        <script>
								$(document).ready(function(){
									$("#status_update").click(function(){
									//	location.href="write_excel.php";
											//	 target="_blank";
										//	alert("Done");
									
								   var e_code = $("#e_code").val();
								  // console.log(e_code);
								
								
								   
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