<?php

if(isset($_POST["token"]) && $_POST["token"]=="bom_admin_status_update"){

	if(file_exists("admin/connection.php")){
		include("admin/connection.php");
	}else{
		include("../admin/connection.php");
	}


	$spec_status = 3;
    $operation="Open For PD";

	$sl=$_POST["sl"];
	$admin_status=$_POST["admin_status"];
	$admin_comment=$_POST["admin_comment"];

	$q="SELECT r.*, s.order_id FROM tbl_BOM_open_request r left outer join view_im_order_with_sample s on r.bom_no=s.bom_no WHERE r.sl=$sl";

	$r=odbc_exec($conn_db, $q);

	$order_id=odbc_result($r,"order_id");
	$bom_no=odbc_result($r,"bom_no");
	$entry_date=date("Y-m-d");

	


	if($admin_status=="Approved"){

		if($order_id==""){
		echo "Shop order Not available. please check.";
		exit;
		}

		$q="UPDATE tbl_BOM_open_request SET [admin_status]='$admin_status'
	      ,[admin_comment]='$admin_comment'
	      ,[status_date]=getdate()
	      WHERE sl=$sl";

      odbc_exec($conn_db, $q);


		  $sql = "UPDATE ord SET ord.spec_status=$spec_status, ord.spec_status_update_date='$entry_date'
 FROM tbl_order ord, tbl_om_data om
  WHERE ord.order_id=om.order_id 
      AND om.technical_sheet_status='Delivered to Floor'
      AND  ord.order_id in ($order_id)";
    odbc_exec($conn_db, $sql);

    $sql2 = "UPDATE ord SET ord.spec_status=$spec_status, ord.spec_status_update_date='$entry_date'
 FROM tbl_released_order_om ord, tbl_om_data om
  WHERE ord.order_id=om.order_id 
      AND om.technical_sheet_status='Delivered to Floor'
      AND  ord.order_id in ($order_id)";      
    odbc_exec($conn_db, $sql2);
    
    $sql3 = "UPDATE tbl_om_data SET technical_sheet_status='Under Review' WHERE order_id in($order_id)
			and technical_sheet_status='Delivered to Floor'";
    odbc_exec($conn_db, $sql3);

    echo "approved";


	}else{

			$q="UPDATE tbl_BOM_open_request SET [admin_status]='$admin_status'
      ,[admin_comment]='$admin_comment'
      ,[status_date]=getdate()
      WHERE sl=$sl";

      odbc_exec($conn_db, $q);

      echo "reject";


	}

	exit;
}


if(isset($_GET["token"]) && $_GET["token"]=="bom_open_req_details"){

	if(file_exists("admin/connection.php")){
		include("admin/connection.php");
	}else{
		include("../admin/connection.php");
	}

	 $sl=$_GET["sl"];

	$sql=" SELECT cust_name, apex_sales_part, shop_order_no, totalqty, cd_date, pd_date, last, 
	o.sample_order_no, r.bom_no, r.admin_comment
		  FROM tbl_BOM_open_request r
		  LEFT OUTER JOIN view_im_order_with_sample o 
		  ON r.BOM_NO=o.BOM_NO
		  WHERE r.sl=$sl
		  AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))
                AND order_id in(select order_id from tbl_om_data where technical_sheet_status in ('Delivered To Floor','Under Review'))
		  ";

/*	$sql=" SELECT cust_name, apex_sales_part, shop_order_no, totalqty, cd_date, pd_date, last, o.sample_order_no, r.bom_no, r.admin_comment
		  FROM tbl_BOM_open_request r
		  LEFT OUTER JOIN view_im_order_with_sample o 
		  ON r.BOM_NO=o.BOM_NO
		  WHERE r.sl=$sl
		
		  ";
*/
		 //   AND (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))


		
		$r1=odbc_exec($conn_db, $sql);

		echo "<table width=100%><tr><th>BOM </th><td>".odbc_result($r1, "bom_no");
		echo "</td><th>PD Admin comment</th></tr><tr><th>Apex Sales Part </th><td>".odbc_result($r1, "apex_sales_part");
		echo '</td><td rowspan=3><textarea id="admin_comment" class="form-control">'.odbc_result($r1, "admin_comment").'</textarea></td></tr><tr><th>Last </th><td>'.odbc_result($r1, "last");
		echo '</td></tr><tr><th>Sample Order No </th><td >'.odbc_result($r1, "sample_order_no");
		echo "</td></tr></table>";
		
		$r=odbc_exec($conn_db, $sql);

		echo '<table class="table table-bordered table-condensed">
				<head>
				  <tr>
				  	<th rowspan=2 >Customer</th>
				  	<th rowspan=2 >Shop Order No</th>
				  	<th rowspan=2>CD Date</th>
				  	<th rowspan=2>PD Date</th>
				  	<th rowspan=2>Quantity</th>
				  	<th colspan=3>Production Status</th>
				  </tr>
				  <tr>
				  	<th>Cutting</th>
				  	<th>Sewing</th>
				  	<th>Lasting</th>
				  </tr>
				</thead>
				<tbody>
		';

		while (odbc_fetch_row($r)) {

			$cust_name=odbc_result($r,"cust_name");
			$shop_order_no=odbc_result($r,"shop_order_no");
			$cd_date=date("Y-m-d",strtotime(odbc_result($r,"cd_date")));
			$pd_date=date("Y-m-d",strtotime(odbc_result($r,"pd_date")));
			$totalqty=odbc_result($r,"totalqty");
			
			$Query="SELECT SO.ORDER_NO SHOP_ORDER_NO,
			SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting,
			SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
			SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
			SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
			FROM
			ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
			WHERE SO.ORDER_NO ='$shop_order_no'
			AND SO.OPERATION_NO IN('101','401','402','601')
			GROUP BY SO.ORDER_NO";
						
						
						$ts=odbc_exec($conn_ifs,$Query);
						
						$Upper_cutting=0;
						$Upper_Sewing=0;
						$Lasting=0;

							$Upper_cutting=odbc_result($ts,"Upper_cutting");
							$Upper_Sewing=odbc_result($ts,"Upper_Sewing");
							$Lasting=odbc_result($ts,"Lasting");
						
						echo '
						<tr>
							<td>'.$cust_name.'</td>
							<td>'.$shop_order_no.'</td>
							<td>'.$cd_date.'</td>
							<td>'.$pd_date.'</td>
							<td>'.$totalqty.'</td>
							<td>'.$Upper_cutting.'</td>
							<td>'.$Upper_Sewing.'</td>
							<td>'.$Lasting.'</td>
						</tr>';


		}


		echo '</tbody>
			</table>';

			echo '';






	exit;
}

function season_wise_tooling_knife_analysis(){

?>

	<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		 <span id="load"></span>
	</ul>
	</div><!---sidebar-->
	
	<div class="main-area">
		<div class="table-content">
			
			<div class="row-fluid">
				<div class="col-sm-4">
				<form method="post" action="techsheet.php">
					<input type="hidden" name="sql" value="season_wise_tooling_knife_analysis_submit">

					<div class="panel panel-info">
						<div class="panel-heading">
							<STRONG> SEASON WISE TOOLING & KNIFE ANALYSIS </STRONG>
						</div>
						<div class="panel-body">
								<table>
									<tr>
										<td>SEASON : </td>
										<td><SELECT name="ord_season" class="form-control">
												<option>AW</option>
												<option>SS</option>
											</SELECT>
										</td>
										<td>
											<SELECT name="ord_season_year" class="form-control">
												<?php
													for($i=(date("y")+1); $i>14;$i--)
													{

														echo '<option>'.$i.'</option>';
													}
												?>
											</SELECT>
										</td>
									</tr>
									<tr>
										<td>GROUP</td>
										<td colspan="2"><SELECT name="group_no" class="form-control">
												<option>GROUP 1</option>
												<option>GROUP 2</option>
												<option>GROUP 3</option>
											</SELECT>
										</td>
									</tr>
								</table>
							
						</div>
						<div class="panel-footer">
							<button type="submt" class="btn btn-default">Submit</button>
						</div>
					</div>

					</form>
				</div>
				<div class="col-md-8">
				</div>
			</div>
		</div>
	</div>

<?php

}


function season_wise_tooling_knife_analysis_submit(){
	include "admin/connection.php";



					$ord_season=$_POST["ord_season"];
					$ord_season_year=$_POST["ord_season_year"];
					$group_no=$_POST["group_no"];
?>

	<div class="sidebar">
	<ul>				
		<li>
			<a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
		</li>
		<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
		 <span id="load"></span>
	</ul>
	</div><!---sidebar-->
	
	<div class="main-area">
		<div class="table-content">
			
			<div class="row-fluid">
				<div class="col-sm-4">
				<form method="post" action="techsheet.php">
					<input type="hidden" name="sql" value="season_wise_tooling_knife_analysis_submit">

					<div class="panel panel-info">
						<div class="panel-heading">
							<STRONG> SEASON WISE TOOLING & KNIFE ANALYSIS </STRONG>
						</div>
						<div class="panel-body">
								<table>
									<tr>
										<td>SEASON : </td>
										<td><SELECT name="ord_season" class="form-control">
												<option>AW</option>
												<option>SS</option>
											</SELECT>
										</td>
										<td>
											<SELECT name="ord_season_year" class="form-control">
												<?php
													for($i=(date("y")+1); $i>14;$i--)
													{

														echo '<option>'.$i.'</option>';
													}
												?>
											</SELECT>
										</td>
									</tr>
									<tr>
										<td>GROUP</td>
										<td colspan="2"><SELECT name="group_no" class="form-control">
												<option>GROUP 1</option>
												<option>GROUP 2</option>
												<option>GROUP 3</option>
											</SELECT>
										</td>
									</tr>
								</table>
							
						</div>
						<div class="panel-footer">
							<button type="submt" class="btn btn-default">Submit</button>
						</div>
					</div>

					</form>
				</div>
				<div class="col-md-8">
					<div class="panel panel-default">
						<div class="panel-heading">
							<button type="button" class="btn btn" onclick='tableToExcel("last_article_qty")'>Excel</button>
							<div class="pull-right"><h3> SEASON :<?php echo $ord_season.$ord_season_year;?> GROUP : <?php echo $group_no;?>
							</h3>
							</div>
						</div>
						<div class="panel-body">

					<table class="table table-bordered" id="last_article_qty">
						<thead>
							<tr>
								<th>LAST</th>
								<th>APEX SALES PART</th>
								<th>QUANTITY</th>
							</tr>
						</thead>
						<tbody>

					<?php


					$query="SELECT [last], apex_sales_part, SUM(totalqty) Quantity from view_im_order_with_sample
							where ord_season='$ord_season' and ord_season_year=$ord_season_year
							and group_no='$group_no'
							group by  apex_sales_part,[last]
							order by  apex_sales_part,[last]";

					$r=odbc_exec($conn_db, $query);

					$l="";
					$qty=0;

					while (odbc_fetch_row($r)) {
						$last=odbc_result($r,"last");
						$apex_sales_part=odbc_result($r,"apex_sales_part");
						$Quantity=odbc_result($r,"Quantity");

						$aColor="";
						if($Quantity<600)
						{
							$aColor='style="background-color:blue; color:white;"';
						}

						if($l!="" && $l!=$last){
							$Lcolor="";
							if($qty<10000){
								$Lcolor='style="background-color:red;  color:white;"';
							}

							echo '<tr>
								<th>'.$l.'</th>
								<td></td>
								<th '.$Lcolor.'>'.$qty.'</th>
							</tr>';
						$qty=0;
							echo '
							<tr>
								<td></td>
								<td>'.$apex_sales_part.'</td>
								<td '.$aColor.'>'.$Quantity.'</td>
							</tr>';
							$qty=$qty+$Quantity;
						}else{
							
							echo '<tr>
								<td></td>
								<td>'.$apex_sales_part.'</td>
								<td '.$aColor.'>'.$Quantity.'</td>
							</tr>';
							$qty=$qty+$Quantity;

						}
						$l=$last;
					}

					?>
				</tbody>
				</table>
				</div>
			</div>
				</div>
			</div>
		</div>
	</div>

<?php

}


function bom_search_open_request_to_admin(){

 ?>
    <div class="sidebar">
        <ul>
            <li><a></a></li>
            <span id="load"></span>
        </ul>
    </div><!---sidebar-->

    <div class="main-area">
        <div class="table-content">
            <div class="row-fluid">
                <div class="col-md-2">
                    <form method="POST" action="techsheet.php">
                        <input type="hidden" name="sql" value="result_bom_search_open_request_to_admin">

                        <div class="widget">
                            <div class="widget-title">
                                Search Criteria
                            </div>
                            <div class="padded">

                            <input type="checkbox" name="chk_id" checked="checked">
                                Sample <input type="radio" name="search_field" value="sample_order_id" checked>
                                ID <input type="radio" name="search_field" value="sample_order_no">No

                                <input type="text" class="form-control" name="field_value">
                            
                            <input type="checkbox" name="chk_season"> SEASON</br>
                                <select name="season"  class="input-mini">
                                    <option value=""></option>
                                    <option value="AW">AW</option>
                                    <option value="SS">SS</option>
                                </select>
                                <select name="season_year" class=" input-mini">
                                    <option value=""></option>
                                    <?php
                                    $y=date("y")+1;
                                    
                                        for($y;$y>14;$y--){
                                        echo '<option value="'.$y.'">'.$y.'</option>';        
                                        }
                                    ?>
                                </select>
                                <br/>
                            
                             <input type="checkbox" name="chk_sample_type"> SAMPLE TYPE</br>
                                <select type="text" name="sample_type" class="form-control">
                                    <option value="Sales Sample"> Sales Sample </option>
                                    <option value="Confirmation Sample"> Confirmation Sample </option>
                                    <option value="Publicity Sample"> Publicity Sample </option>
                                    <option value="Fair Sample">Fair Sample </option>
                                    <option value="Fit Test Sample"> Fit Test Sample </option>
                                    <option value="Lab Test Sample"> Lab Test Sample</option>
                                    <option value="Development Sample"> Development Sample</option>
                                </select>
            
                            
                            <input type="checkbox" name="chk_group_no">Group No
                             <select type="text" name="group_no" class="form-control">
                                    <option value="GROUP 1">GROUP 1</option>
                                    <option value="GROUP 2">GROUP 2</option>
                                    <option value="GROUP 3">GROUP 3</option>
                                    
                                </select>
                            
                            <input type="checkbox" name="chk_bom_no">BOM No
                             <input type="text" name="bom_no" class="form-control">  
                            </div>

                            <div class="widget-title">
                                <button type="submit" class="btn btn-default">Search</button>
                            </div>
                        </div>
                    </form>
                </div>


    <?php
}

function result_bom_search_open_request_to_admin() {
                //ECHO '<div id="sample_info_edit" style="display:none">';

                bom_search_open_request_to_admin();
                ?>
                <div class="col-md-10">
                    <?php
                    include('admin/connection.php');

                    $condition="";

                    $user_id = $_SESSION['SESS_MEMBER_ID'];
                    if(isset($_POST["chk_id"])){
                        $field = $_POST['search_field'];
                        $value = $_POST['field_value'];
                        $condition.=" AND s.$field='$value'";
                    }

                    if(isset($_POST["chk_season"])){
                        $season = $_POST['season'];
                        $season_year = $_POST['season_year'];
                        $condition.=" AND s.Season='$season' AND s.season_year=$season_year";
                    }

                    if(isset($_POST["chk_sample_type"])){
                        $sample_type = $_POST['sample_type'];
                        $condition.=" AND s.sample_type='$sample_type'";
                    }

                    if(isset($_POST["chk_group_no"])){
                        $group_no = $_POST['group_no'];
                        $condition.=" AND s.group_no='$group_no'";
                    }


                    if(isset($_POST["chk_bom_no"])){
                        $bom_no = $_POST['bom_no'];
                        $condition.=" AND s.bom_no=$bom_no";
                    }


                    

                    $query = "SELECT distinct s.sample_order_id,s.season,s.season_year,s.sample_order_no,s.pd_sl_no"
                            . ", s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article FROM [tbl_sample_info] s LEFT OUTER JOIN  tbl_article_last a on s.apex_sales_part=a.apex_sales_part"
                            . " where  s.valid=1 $condition";

                    $rs = odbc_exec($conn_db, $query);
                     ?>

                     <form method="post" action="techsheet.php" id="bom_open_request_form">
                     	<input type="hidden" name="sql" value="bom_open_request_form_submit">
                     	<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                    <div class="widget">'
                    <div class="widget-title">
                    	<div class="row">
                    		<div class="col-md-2">
		                    	<span class="label"> Mistake By :</span>
		                    	<input type="text" name="request_from" class="form-control" required="required">
		                    	<!-- <select name="request_from" id="request_from" required="required" class="form-control">
		                    		<option></option>
		                    		<option>PD</option>
		                    		<option>MRP</option>
		                    		<option>SAMPLE</option>
		                    		<option>ILD</option>
		                    		<option>IB</option>
		                    		<option>USER</option>
		                    		<option>MDL</option>
		                    	</select> -->
		                    </div>
		                    <div class="col-md-4">

                    	<span class="label">Revision Reason :</span>
                    	<input type="text" name="revision_reason" id="revision_reason" required="required" class="form-control">
		                    </div>
		                    <div class="col-md-2">

                    	<span class="label">Imapct Department:</span>
                    	<input type="text" name="impact_department" id="impact_department" required="required" class="form-control">
                    		<!-- 
                    	<select name="impact_department" id="impact_department" required="required" class="form-control">
                    		<option></option>
                    		<option>CUTTING</option>
                    		<option>SEWING</option>
                    		<option>LASTING</option>
                    	</select> -->
		                    </div>
		                    <div class="col-md-2">

                    	<span class="label">Notify By :</span>
                    	<input type="text" name="notify_to" id="notify_to" required="required" class="form-control">

                    	<!-- <select name="notify_to" id="notify_to" required="required" class="form-control">
                    		<option></option>
		                    		<option>PD</option>
		                    		<option>MRP</option>
		                    		<option>SAMPLE</option>
		                    		<option>ILD</option>
		                    		<option>IB</option>
		                    		<option>USER</option>
		                    		<option>MDL</option>

                    	</select> -->
		                    </div>

		                    <div class="col-md-2">
		                    	<button type="button" id="bom_open_request_form_submit_button" class="btn btn-primary btn-large">Submit</button>
		                    </div>
						</div>
    				
    				<?php
                    echo '</div>';
                    echo '<div class="table-responsive padded">';
                    echo '<table class="table table-condensed table-bordered">
						<thead>
							<tr>
			                <td></td>
								<td>SAMPLE ID</td>
								<td>SEASON</td>
								<td>SAMPLE ORDER NO</td>
								<td>PD SERIAL NO</td>
								<td>BOM NO</td>
								<td>ARTICLE</td>
			                    <td>OLD ARTICLE</td>
								<td>LAST</td>
								<td>ACTION</td>
							</tr>
						</thead>
					  <tbdoy>
					  ';
                    while (odbc_fetch_row($rs)) {
                        echo '
						<tr>
			            <td>

			            <input type="checkbox"  class="boM" name="bom[]" value="' . odbc_result($rs, "BOM_NO") . '">
			                </td>
			            <td><a target="_blank" class="btn btn-mini" href="techsheet.php?m=s_TS&id=' . odbc_result($rs, "sample_order_id") . '"><i class="fa fa-print"> ' . odbc_result($rs, "sample_order_id") . '</i></a></td>
			                
							<td>' . odbc_result($rs, "season") . odbc_result($rs, "season_year") . '</td>
							<td>' . odbc_result($rs, "sample_order_no") . '</td>
							<td>' . odbc_result($rs, "pd_sl_no") . '</td>
							<td>' . odbc_result($rs, "BOM_NO") . '</td>
							<td>' . odbc_result($rs, "apex_sales_part") . '</td>
			                                <td>' . odbc_result($rs, "old_apex_article") . '</td>
			                                    
							<td>' . odbc_result($rs, "last") . '</td>
							<td>';
			                $bom=odbc_result($rs, "BOM_NO");
			                if(SeekRecord("[view_im_order_with_sample] "," spec_status not in(2,6) and  BOM_no='$bom'")==true && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){
										echo "TS in Floor";
			                        
			                    }
			   						echo '</td>
			                        </tr>';
			                }

				                    echo '</tbody>
						</table>';
				                    echo '</div>
						</div>
					</div>
					</form>
					';
                    ?>
                    
                                <script>

                                    $("document").ready(function () {

                                        $("body").on("click","#bom_open_request_form_submit_button",function(){

                                            var checkedVals = $('.boM:checkbox:checked').map(function() {
                                                    return this.value;
                                                        }).get();
                                            var sample=checkedVals.join(",");

                                            var request_from=$("#request_from").val();
                                            var revision_reason=$("#revision_reason").val();
                                            var impact_department =$("#impact_department").val();
                                            var notify_to=$("#notify_to").val();

                                            if(sample!="" ){
                                            	if(request_from==""||revision_reason=="" || impact_department=="" || notify_to==""){
                                            		alert("Please fillup Request From, Revision Reason, Impact Department & Notify To properly..");
                                            	}else{
                                            	$("#bom_open_request_form").submit();		
                                            	}
                                             
                                            }else{
                                            	alert("BOM is not selected..");
                                            }

                                        });
                                    });
                    
                    
                                </SCRIPT>
                    <?php

                }


                function bom_open_request_form_submit(){

                	include("admin/connection.php");

                	 if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                            $msg = "Form Already Submitted ";
                            message($msg);
                            return false;
                        endif;

                        $_SESSION['prevFormID'] = $_POST['user_from_id'];

                        $Return = odbc_autocommit($conn_db, FALSE);


                		$request_from=$_POST["request_from"];
                		$revision_reason=$_POST["revision_reason"];
                		$impact_department=$_POST["impact_department"];
                		$notify_to=$_POST["notify_to"];
                		$user_id=$_SESSION["SESS_MEMBER_ID"];
                		$date=date("Y-m-d");

                	foreach($_POST["bom"] as $key =>$BOM_NO) {
                		$sample_order_no=ReturnFieldValue("tbl_sample_info","bom_no='$BOM_NO'","sample_order_no");
                		 $query="INSERT INTO [tbl_BOM_open_request]
                		([BOM_NO]
                		,[sample_order_no]
                		,[request_from] 
                		,[revision_reason]
                		,[impact_department]
                		,[notify_to] 
                		,[user_id]
                		,[req_date])
                		VALUES ($BOM_NO,'$sample_order_no', '$request_from','$revision_reason','$impact_department','$notify_to','$user_id','$date')";

                		odbc_exec($conn_db, $query);
                	}


                    if (!odbc_error()) {

                        odbc_commit($conn_db);
                        echo '<script language="javascript">	alert("Open request for BOM ' . $BOM_NO . ' bas been completed.");	</script>';
                    } else {
                        odbc_rollback($conn_db);
                    }

                    odbc_close($conn_db);
                }


    function bom_open_req_pending_list(){

    	include "admin/connection.php";
    	$q="SELECT * FROM tbl_BOM_open_request WHERE admin_status is null";
    	$r=odbc_exec($conn_db, $q);

    	?>

    	<div class="sidebar">
	        <ul>
	            <li><a></a></li>
	            <span id="load"></span>
	        </ul>
	    </div><!---sidebar-->

	    <div class="main-area">
	        <div class="table-content">
	            <div class="row-fluid">
	                <div class="col-md-11">
                        <div class="widget">
                            <div class="widget-title">
                                BOM OPEN REQUEST PENDING LIST
                            </div>
                            <div class="padded">
                            	<table class="table table-bordered table-condensed">
                            		<thead>
                            			<tr>
                            				<th>BOM NO</th>
                            				<th>MISTAKE BY</th>
                            				<th>REVISION REASON</th>
                            				<th>IMPACT DEPARTMENT</th>
                            				<th>NOTIFY BY</th>
                            				<th>ACTION</th>
                            			</tr>
                            		</thead>
                            		<tbody>
                            			<?php
                            				while (odbc_fetch_row($r)) {
                            					$sl=odbc_result($r, "sl");
                            					$BOM_NO=odbc_result($r, "bom_no");
                            					$request_from=odbc_result($r, "request_from");
                            					$revision_reason=odbc_result($r, "revision_reason");
                            					$impact_department=odbc_result($r, "impact_department");
                            					$notify_to=odbc_result($r, "notify_to");

                            					echo '
                            					<tr>
                            						<td>'.$BOM_NO.'</td>
                            						<td>'.$request_from.'</td>
                            						<td>'.$revision_reason.'</td>
                            						<td>'.$impact_department.'</td>
                            						<td>'.$notify_to.'</td>
                            						<td>
                            							<button type="button" class="bom_open_req_details" id="'.$sl.'">Details</button>
                            						</td>
                            					</tr>';
                            				}
                            			?>
                            		</tbody>
                            	</table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



	    <div id="bom_open_req_details" style="display:none">

	        <div class="row form-group">
	            <div class="col-sm-12" style=" vertical-align: middle;">
	                <div class="text-center msg" style=" vertical-align: middle;">
	                </div>
	                <div id="bom_open_req_details_result" style="height: 400px; width:100%; overflow: scroll; "></div>

	            </div>
	        </div>
	    </div>





        <script type="text/javascript">

        	$("document").ready(function(){

        		$("body").on("click",".bom_open_req_details",function(){
        			var sl=$(this).attr("id");

        			$.ajax({
        				url:"techsheet/pd_bom_revision_handle.php",
        				type:"GET",
        				data:{token:"bom_open_req_details", sl:sl},
        				beforeSend:function(){
							$('#bom_open_req_details').dialog({
                                                    modal: true,
                                                    width: 900,
                                                    height: 'auto',
                                                    title: "Connected shop order details"
                                                    
                                                });

							$('#bom_open_req_details_result').html("");

                            $('.msg').fadeIn();
                            $('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
        				},
        				success:function(result){
        					$('.msg').fadeOut();
        					$('#bom_open_req_details_result').html(result);

        					$('#bom_open_req_details').dialog({
    						 buttons: {
                                    Approved: function () {

                                    	var admin_comment=$("#admin_comment").val();

                                    	admin_status_update(sl, "Approved",admin_comment);

                                    },
                                    Reject: function () {
                                    	var admin_comment=$("#admin_comment").val();

                                    	admin_status_update(sl, "Reject",admin_comment);

                                        $(this).dialog("close");

                                    }
                                }
        					});
                            
        				}
        			})

        		});

        		function admin_status_update(sl, status, admin_comment){

        			$.ajax({
        				url:"techsheet/pd_bom_revision_handle.php",
        				type:"POST",
        				data:{"token":"bom_admin_status_update",sl:sl, admin_status:status, admin_comment:admin_comment},
        				success:function(result){

        					alert(result);
        					location.reload();

        				}
        			})

        		}

        	});
        </script>
              
    	<?php
    }           


function  bom_open_request_list(){


 ?>
    <div class="sidebar">
        <ul>
            <li><a></a></li>
            <span id="load"></span>
        </ul>
    </div><!---sidebar-->

    <div class="main-area">
        <div class="table-content">
            <div class="row-fluid">
                <div class="col-md-2">
                    <form method="POST" action="techsheet.php">
                        <input type="hidden" name="sql" value="bom_open_request_list_submit">

                        <div class="widget">
                            <div class="widget-title">
                                Search Criteria
                            </div>
                            <div class="padded">

                            	<!--
                            	<span class="label"> Mistake By:</span>
                            	<input type="text" name="request_from" id="request_from" class="form-control">
                            	 
		                    	<select name="request_from" id="request_from" class="form-control">
		                    		<option></option>
		                    		<option>PD</option>
		                    		<option>MRP</option>
		                    		<option>SAMPLE</option>
		                    		<option>ILD</option>
		                    		<option>IB</option>
		                    		<option>USER</option>
		                    		<option>MDL</option>
		                    	</select> 
		                   
                    	
                    	<span class="label">Imapct Department:</span>
                    	<select name="impact_department" id="impact_department"  class="form-control">
                    		<option></option>
                    		<option>CUTTING</option>
                    		<option>SEWING</option>
                    		<option>LASTING</option>
                    	</select>
		                   
                    	<span class="label">Notify By :</span>
                    	<select name="notify_to" id="notify_to"  class="form-control">
                    		<option></option>
		                    		<option>PD</option>
		                    		<option>MRP</option>
		                    		<option>SAMPLE</option>
		                    		<option>ILD</option>
		                    		<option>IB</option>
		                    		<option>USER</option>
		                    		<option>MDL</option>
                    	</select>
                    	-->
		                   
                            <span class="label">BOM No</span>
                             <input type="text" name="bom_no" class="form-control">  
                            </div>

                            <div class="widget-title">
                                <button type="submit" class="btn btn-default">Search</button>
                            </div>
                        </div>
                    </form>
                </div>


    <?php
}

function bom_open_request_list_submit() {
	bom_open_request_list();
	include('admin/connection.php');
	$bom_no=$_POST["bom_no"];
	//$notify_to=$_POST["notify_to"];
	//$impact_department=$_POST["impact_department"];
	/*$request_from=$_POST["request_from"];*/

	$condition="";
	if($bom_no!=""){
		$condition.="and r.bom_no='$bom_no' ";
	}

	/*if($notify_to!=""){
		$condition.="and r.notify_to='$notify_to' ";
	}
	
	
	if($impact_department!=""){
		$condition.="and r.impact_department='$impact_department' ";
	}*/
	
	
	/*if($request_from!=""){
		$condition.="and r.request_from='$request_from' ";
	}*/

	if($condition!=""){
		$condition= "WHERE ".ltrim($condition,"and");
	}
	
	
/*	$sql="SELECT r.BOM_NO, r.sample_order_no
	  ,r.request_from mistake_by
      ,r.revision_reason
      ,r.impact_department
      ,r.notify_to notify_by
      ,r.user_id
      ,r.req_date
      ,r.admin_status
      ,r.admin_comment
      ,r.status_date  FROM tbl_BOM_open_request r ".$condition;*/

      $sql="SELECT r.BOM_NO, r.sample_order_no
	  ,s.cust_name, s.apex_sales_part, s.last, s.upper_leather_1, sum(s.totalqty) totalqty
	  ,r.request_from mistake_by
      ,r.revision_reason
      ,r.impact_department
      ,r.notify_to notify_by
      ,r.user_id
      ,r.req_date
      ,r.admin_status
      ,r.admin_comment
      ,r.status_date  FROM tbl_BOM_open_request r 
      left outer join view_im_order_with_sample s
      on r.BOM_NO=s.Bom_no and r.sample_order_no=s.sample_order_no
      group by 
      r.BOM_NO, r.sample_order_no
		, s.cust_name, s.apex_sales_part, s.last, s.upper_leather_1
	  ,r.request_from       ,r.revision_reason      ,r.impact_department
      ,r.notify_to       ,r.user_id      ,r.req_date
      ,r.admin_status      ,r.admin_comment      ,r.status_date ".$condition;


	 $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SRF WHITH MATERIAL DETAILS';
     $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


	$r=odbc_exec($conn_db, strtoupper($sql));
                ?>
                <div class="col-md-10">
                    <div class="widget">
                    	<div class="widget-title">
                    		Search Reasult
                    		<a href="write_excel.php">Excel</a>
                    	</div>				
    				<div class="table-responsive padded">
    					<table class="table table-bordered table-condensed" id="datatable-1">
    						<thead>
    							<tr>
    								<th rowspan="2">BOM NO</th>
    								<th rowspan="2">SAMPLE ORDER NO</th>
    								<th rowspan="2">MISTAKE BY</th>
    								<th rowspan="2">REASON</th>
    								<th rowspan="2">IMPACT</th>
    								<th rowspan="2">NOTIFY BY</th>
    								<th rowspan="2">REQ BY</th>
    								<th rowspan="2">REQ DATE</th>
    								<th colspan="3">ADMIN</th>
    							</tr>
    							<tr>
    								<th>STATUS</th>
    								<th>COMMENT</th>
    								<th>STATUS DATE</th>
    							</tr>
    						</thead>
    						<tbody>
    							<?php
    							while (odbc_fetch_row($r)) {
    								$status_date=odbc_result($r, "status_date");
    								if($status_date!="")
    									$status_date=date("Y-m-d",strtotime($status_date));

    								echo '<tr>
    									<td>'.odbc_result($r, "BOM_NO").'</td>
    									<td>'.odbc_result($r, "sample_order_no").'</td>
    									<td>'.odbc_result($r, "mistake_by").'</td>
    									<td>'.odbc_result($r, "revision_reason").'</td>
    									<td>'.odbc_result($r, "impact_department").'</td>
    									<td>'.odbc_result($r, "notify_by").'</td>
    									<td>'.odbc_result($r, "user_id").'</td>
    									<td>'.date("Y-m-d",strtotime(odbc_result($r, "req_date"))).'</td>
    									<td>'.odbc_result($r, "admin_status").'</td>
    									<td>'.odbc_result($r, "admin_comment").'</td>
    									<td>'.$status_date.'</td>
    								</tr>';
    							}
    							?>
    						</tbody>
    					</table>
					</div>
							</div>
						</div>
                  <?php
       }


