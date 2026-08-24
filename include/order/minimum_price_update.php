<?php


    if(session_id() == '') {
    session_start();
    }

    if(isset($_POST["token_key"]) && $_POST["token_key"]=="minimum_price_upload"){

    $file = $_FILES ['upload_file'];
    echo minimum_price_file_upload($file);

    exit;
    }


/* Minimum Price format download
	Description: Minimum Prie will be uploaded from excel. This

**/

function minimum_price_download_for_update(){

	?>

	<form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
	<input type="hidden" name="sql" value="minimum_price_download_for_update_submit" />
		
		<div class="sidebar">

			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
				<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
				<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			</ul>

		</div>

		<div class="main-area">			
			<div class="table-content">
				<div class="container-fluid">
					<div class="row-fluid">
						<div class="span2" style="text-align:right;">
							<div class="widget">
								<div class="widget-title">
									<h4>Search For Minimum Price Update </h4>
								</div>
								<div class="padded">							
									Season 		<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
									Customer <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
									Apex Sales Part	<input class="chkbox"  type="checkbox" name="cc" value="cc"  /> <br/>
									Last	<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
									Upper 	<input class="chkbox" type="checkbox" name="ee" value="ee" > <br/>
									Order ID 	<input class="chkbox" type="checkbox" name="ff" value="ff" > <br/>
									
								</div>
							</div>				
						</div>
						<div class="span10">
							<div class="widget" id="search_option_im" style="display: none;">
								<div class="widget-title">
									<div class="row-fluid">
										<div class="span2">	
											<button type="submit" id="search_btn" name="om_search_option"> Search </button>
											
										</div>
										<div class="span10 text-right">	
											<strong>[Please Use Maximum Search Criteria]</strong>
										</div>
									</div>
								</div>
									
								<div class="padded">
									<div class="row">
										<div class="col-md-4" id="aa">
												<div class="widget">
												<span class="label">Season</span>
												<table width="100%">
													<tr><td >Season</td><td>
													<select name="ord_season">
														<option value="AW">AW</option>
														<option value="SS">SS</option>
													</select>
												</td></tr>
													<tr><td >Year</td>
														<td>
															<select name="ord_season_year">
																<?php
																	for($i=(date("y")+1); $i>14;$i--){
																		echo '<option value="'.$i.'">'.$i.'</option>';
																	}
																?>
															</select>
													</td></tr>
												</table>
												</div>
										</div>

										<div class="col-md-4" id="bb">
											<div class="widget">
												<table>
												
												<tr><td ><span class="label">Customer Code </span><br /></td></tr>
												<tr><td>
													
													<select name="cust_code">
														<?php
														$user_id=$_SESSION['SESS_MEMBER_ID'];
														require('admin/connection.php');
															
															$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
															 /*
			                                         * Change by: Abid
			                                         * Date: 14/01/2016
			                                         * 
			                                         */
			                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

															$rs=odbc_exec($conn_db,$sql);
															if(!$rs)
																{exit("Error in SQL".$rs);}
																
																	while (odbc_fetch_row($rs))
																	{
																		$sl=odbc_result($rs,"sl");
																		$cust_code=odbc_result($rs,"cust_code");
																		$cust_name=odbc_result($rs,"cust_name");					
																		
																		echo '<option value="'.$cust_code.'">'.mb_strtoupper($cust_name).'</option>';
																	}
														?>
													
													</select>
													<!--
														<input type="text" class="" id="cust_code" name="cust_code" />
													-->
													</td></tr>	
												</table>
											</div>
										</div>

										<div class="col-md-4" id="cc">
											<div class="widget">
												<span class="label">Apex Sales Part </span>
												<input type="text" class="form-control" id="apex_sales_part" name="apex_sales_part" />
											</div>
										</div>

										<div class="col-md-4" id="dd">
											<div class="widget">
												<span class="label">Last </span>
												<input type="text" class="form-control" id="last" name="last" />
											</div>
										</div>

										<div class="col-md-4" id="ee">
											<div class="widget">
												<span class="label">Upper </span>
												<input type="text" class="form-control" id="upper_leather_1" name="upper_leather_1" />
											</div>
										</div>

										<div class="col-md-4" id="ff">
											<div class="widget">
												<table width="100%">
												
												<tr><td ><span class="label">ORDER ID</span><br /></td></td></tr>
														<tr><td> <input type="text" class="form-control" id="order_id" name="order_id" placeholder="10001,10002,10003" /></td></tr>	
												</table>
											</div>
										</div>
									</div>
									
									<div id="search_result" class="search_result table-responsive">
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


function minimum_price_download_for_update_submit(){

	?>
	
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
                        <h4>Order for Minimum Price Update</h4>
                    </div>
                </div>		
        <div class="row-fluid">

			<div class="col-md-12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title text-right">
						<a href="write_excel.php" class="btn btn-primary"><i class="fa-file-xls-o">Excel for upload</i></a>
					</div>
				<div class="padded table-responsive">

				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

						$sql="SELECT order_id, a.cust_code, a.cust_name, shop_order_no, cd_date, pd_date, apex_sales_part, last, upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5, lining, lining2, socks, outsole_article, totalqty ,price, minimum_price, min_price_season, min_price_remarks,min_price_combination, pre_cost, pre_cost_remarks from tbl_order  a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE a.order_status=1 AND a.cust_code in(select cust_code from tbl_customer_access where user_id='$user_id')  ";
				
				$condition="";

				if(isset($_POST['aa'])){
					$ord_season= "";
					$ord_season_year= "";
					$ord_season= $_POST['ord_season'];
					$ord_season_year= $_POST['ord_season_year'];
					$condition.=" and a.ord_season='$ord_season' AND a.ord_season_year=$ord_season_year";
				}

				if(isset($_POST['bb'])){
					$cust_code=$_POST['cust_code'];
					$condition.=" and a.cust_code='$cust_code'";
				}

				if(isset($_POST['cc'])){
					if(isset($_POST['apex_sales_part'])){
					 
					$apex_sales_part=$_POST['apex_sales_part'];
					$condition.=" and a.[apex_sales_part]='$apex_sales_part'";
					}
				}

				if(isset($_POST['dd'])){
					$last=$_POST['last'];
					$condition.=" and a.last='$last'";
				}

				if(isset($_POST['ee'])){
					$upper_leather_1=$_POST['upper_leather_1'];
					$condition.=" and a.upper_leather_1='$upper_leather_1'";
				}

				if(isset($_POST['ff'])){
					$order_id=$_POST['order_id'];
					if ($order_id!="") {
						$condition.=" and a.order_id in($order_id)";
					}
				}
				
				$sql.=$condition . " ORDER BY a.cust_code, a.last, a.apex_sales_part";
				
				$table_name="IM_Search_Result";

				$customer="";

				$output_file_name=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="ORDER_FOR_MIN_PRICE_PRE_COST_UPDATE";
				
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=strtoupper($sql);

							$rs=odbc_exec($conn_db,$sql);
							if(!$rs)
								{exit("Error in SQL".$rs);}
							
								$count= odbc_num_rows($rs);
						if($count>0){

							echo ODBCToHTMLTable($rs, ' class="table table-bordered table-condensed"', '');

							//	odbc_result_all($rs,' class="table table-bordered table-condensed"');
							}else{
								echo "Sorry, there is no result found..";
							}
							
									?>
									
							</div>
						</div>
					</div>
			</div>
		</div>
		<?php

		}


function minimum_price_upload_form(){


    ?>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt=""
                    src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><div style="color: #ACACAC; text-align: center;" id="loading">
                    <img src="images/loading_transparent.gif" alt=""><br /> loading..
                </div></li>
        </ul>
    </div>
    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <h2></h2>
            </div>
            <div class="container-fluid">
                <div id="upload_form" style="display: none;">
                    <div class="widget">
                        <form id="files" enctype="multipart/form-data" action="">
                            <input type="hidden" name="token" value="so_po_bulk_excel_upload" />
                            <input id="upload_file" type="file" name="upload_file" class="form-control-file"
                                accept=".xls, .xlsx">


                            <p>
                            	<i>Please use exact downloaded format for update.</i>
                            </p>    
                             <strong>Modified column name and data format is not allowed.</strong>

                        <!--     <img alt="" src="images/SO_PO_UPLOAD.PNG" class="img-thumbnail" style="width: 400px;"> -->
                        </form>

                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive"
                        style="display: inline-block" id="uploaded_data">
                        <form method="POST" action="home_ib.php"
                            id="min_price_excel_upload_submit">
                            <input type="hidden" name="sql"
                                value="min_price_excel_upload_submit"> <input type="hidden"
                                name="user_from_id" value="<?php echo uniqid(); ?>" />


                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <span class="btn" id="file_upload_dialog_open"><i
                                        class="fa fa-folder-open-o"></i></span>
                                
                                <?php
						            $user_id = $_SESSION ["SESS_MEMBER_ID"];
						        ?>

                                        <button class="btn" type="submit" id="upload_button" style="display: none;">Upload</button></span>

                                </div>
                                <div class="panel-body" id="min_price_data"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div></div>
    <script type="text/javascript">
                $(function(){

                    min_price_file_upload_dialog();

                    
                    $("#file_upload_dialog_open").on("click",function(){

                        min_price_file_upload_dialog();
                            
                        })

                    
                    function min_price_file_upload_dialog(){
                    $("#upload_form").dialog({
                        modal: true,
                        height: "auto",
                        width: "auto",
                         buttons: [
                                {
                                  text: "Ok",
                                  icon: "fa fa-upload",
                                  click: function() {
                                        min_price_file_upload ();
                                  }
                                }
                              ] 
                            });
                    }

                    function min_price_file_upload (){
                        var f=$('#upload_file')[0].files[0];
                        if(f!=null){
                         var formData = new FormData();
                         formData.append('upload_file', $('#upload_file')[0].files[0]);
                         formData.append('token_key','minimum_price_upload');
                         
                        $.ajax({
                            url:"include/order/minimum_price_update.php",
                            type:"POST",
                            data:formData,
                            //async: false,
                             cache: false,
                                contentType: false,
                               processData: false,
                                beforeSend:function(){
                                    $(".panel-body").html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Loading...</span>');
                                    $("#upload_button").hide();
                                    },
                            success:function(result){
                                
                                $(".panel-body").css("overflow-x","auto");
                                $("body #min_price_data").html(result);
                                $("#upload_button").show();
                                }
                            ,complete:function(){
                                $("#upload_form").dialog( "close" );
                                }

                            })

                        }else{
                            alert("Choose file Please.");
                            }
                    }


                    $("#upload_button").submit(function (event) {

                        var r = confirm("Do you want to Update?");
                        if (r == true) {
                            //checked = $("input[type=checkbox]:checked").length;

                           /* if(!checked) {
                              alert("You must check at least one agent.");
                              event.preventDefault();
                              return false;
                            }else */

                            if($(".panel-body").html()==""){
                                alert("You must have to choose file for update.");
                              event.preventDefault();
                              return false;
                                }
                            
                        }else{
                        	  event.preventDefault();
                              return false;
                        }

                    });

                    });
            </script>

    <?php
}
    


function minimum_price_file_upload($file) {
    
    $filename = $file ["tmp_name"];
    if (file_exists ( 'Classes/PHPExcel.php' )) {
        
        require_once 'Classes/PHPExcel.php';
    } else if(file_exists ( '../Classes/PHPExcel.php' )) {
        require_once '../Classes/PHPExcel.php';
    } else if(file_exists ( '../../Classes/PHPExcel.php' )) {
        require_once '../../Classes/PHPExcel.php';
    }
    $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3; /* here i added */
    $cacheEnabled = PHPExcel_Settings::setCacheStorageMethod ( $cacheMethod );
    if (! $cacheEnabled) {
        echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
    }
    $objPHPExcel = new PHPExcel ();
    $inputFileType = PHPExcel_IOFactory::identify ( $filename );
    $objReader = PHPExcel_IOFactory::createReader ( $inputFileType );
    $objReader->setReadDataOnly ( true );
    
    /**
     * Load $inputFileName to a PHPExcel Object *
     */
    $objPHPExcel = $objReader->load ( $filename );
    $total_sheets = $objPHPExcel->getSheetCount ();
    $allSheetName = $objPHPExcel->getSheetNames ();
    $objWorksheet = $objPHPExcel->setActiveSheetIndex ( 0 );
    $highestRow = $objWorksheet->getHighestRow ();
    $highestColumn = $objWorksheet->getHighestColumn ();
    $highestColumnIndex = PHPExcel_Cell::columnIndexFromString ( $highestColumn );

    $table_body="";

    for($row = 1; $row <= $highestRow; ++ $row) {

    	$table_body.="<tr>";

        for($col = 0; $col < $highestColumnIndex; ++ $col) {
            $value = $objWorksheet->getCellByColumnAndRow ( $col, $row )->getValue ();

            $field=$objWorksheet->getCellByColumnAndRow ( $col, 1 )->getValue ();
            

            if(($row>1) && ($field=='ORDER ID'|| $field=='MINIMUM PRICE'|| $field=='MIN PRICE SEASON'|| $field=='MIN PRICE REMARKS'|| $field=='MIN PRICE COMBINATION' || $field=='PRE COST'|| $field=='PRE COST REMARKS')){
            	$field=strtolower(str_replace(" ", "_", $field));

            	$table_body.='<td><input type="hidden" name="'.$field.'[]" value="'.$value.'">'.$value.'</td>';

            }else{
            	$table_body.='<td>'.$value.'</td>';
            }
      
            
        }

        $table_body.="</tr>";
    }
      $i = 0;

        ?>
      

            <table class="table table-condensed table-bordered table-datatable" id="loaded_data"> 
            	<tbody>
            		<?php echo $table_body ?>
     			<tbody>
     		</table>	
  
<?php
    
}


function min_price_excel_upload_submit(){

	include "admin/connection.php";

	$user_id=$_SESSION["SESS_MEMBER_ID"];
	$date=date("Y-m-d H:i:s");

	odbc_autocommit($conn_db,false);
	$orders="";

	foreach ($_POST["order_id"] as $key => $order_id) {
		
	
		$minimum_price=$_POST["minimum_price"][$key];
		if($minimum_price=='')
			$minimum_price=0;

		$min_price_season=$_POST["min_price_season"][$key];
		$min_price_remarks=$_POST["min_price_remarks"][$key];
		$min_price_combination=$_POST["min_price_combination"][$key];
		
		$pre_cost=$_POST["pre_cost"][$key];
		if($pre_cost=='')
			$pre_cost=0;

		$pre_cost_remarks=$_POST["pre_cost_remarks"][$key];


		if(trim($order_id)!=""){

				order_history($order_id);

				$q="UPDATE tbl_order SET 
					  minimum_price=$minimum_price
					, min_price_season='$min_price_season'
					, min_price_remarks='$min_price_remarks'
					, min_price_combination='$min_price_combination'
					, pre_cost=$pre_cost
					, pre_cost_remarks='$pre_cost_remarks'
					, update_by='".$user_id.$date."'
				WHERE order_id=$order_id";

			odbc_exec($conn_db, $q);
		}



	}




	if(!odbc_error()){
		odbc_commit($conn_db);
		message("Update Successfully completed");

	}else{
		odbc_rollback($conn_db);
		message("Operation fail");
	}

	odbc_close_all();
	
}

// Minimum Price Update


function search_for_minimum_price_update(){


	?>

		<div class="sidebar">

			<form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
			<input type="hidden" name="sql" value="minimum_price_update_search_form" />
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
				<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
				<li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
			</ul>

		</div>

	<div class="main-area">			
		<div class="table-content">
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="span2" style="text-align:right;">
						<div class="widget">
							<div class="widget-title">
								<h4>Search For Minimum Price Update </h4>
							</div>
							<div class="padded">							
								Season 		<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
								Customer <input class="chkbox"  type="checkbox" name="bb" value="bb"  /> <br/>
								Apex Sales Part	<input class="chkbox"  type="checkbox" name="cc" value="cc"  /> <br/>
								Last	<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
								Upper 	<input class="chkbox" type="checkbox" name="ee" value="ee" > <br/>
								Order ID 	<input class="chkbox" type="checkbox" name="ff" value="ff" > <br/>
								
							</div>
						</div>				
					</div>
					
			<div class="span10">
				<div class="widget" id="search_option_im" style="display: none;">
							<div class="widget-title">
								<div class="row-fluid">
								<div class="span2">	
									<button type="submit" id="search_btn" name="om_search_option"> Search </button>
									
								</div>
								<div class="span10 text-right">	
									<strong>[Please Use Maximum Search Criteria]</strong>
								</div>
								</div>
							</div>
							
					<div class="padded">
							<div class="row">

								<div class="col-md-4" id="aa">
										<div class="widget">
										<span class="label">Season</span>
										<table width="100%">
											<tr><td >Season</td><td>
											<select name="ord_season">
												<option value="AW">AW</option>
												<option value="SS">SS</option>
											</select>
										</td></tr>
											<tr><td >Year</td>
												<td>
													<select name="ord_season_year">
														<?php
															for($i=(date("y")+1); $i>14;$i--){
																echo '<option value="'.$i.'">'.$i.'</option>';
															}
														?>
													</select>
											</td></tr>
										</table>
										</div>
								</div>

								<div class="col-md-4" id="bb">
									<div class="widget">
										<table>
										
										<tr><td ><span class="label">Customer Code </span><br /></td></tr>
										<tr><td>
											
											<select name="cust_code">
												<?php
												$user_id=$_SESSION['SESS_MEMBER_ID'];
												require('admin/connection.php');
													
													$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
													 /*
	                                         * Change by: Abid
	                                         * Date: 14/01/2016
	                                         * 
	                                         */
	                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

													$rs=odbc_exec($conn_db,$sql);
													if(!$rs)
														{exit("Error in SQL".$rs);}
														
															while (odbc_fetch_row($rs))
															{
																$sl=odbc_result($rs,"sl");
																$cust_code=odbc_result($rs,"cust_code");
																$cust_name=odbc_result($rs,"cust_name");					
																
																echo '<option value="'.$cust_code.'">'.mb_strtoupper($cust_name).'</option>';
															}
												?>
											
											</select>
											<!--
												<input type="text" class="" id="cust_code" name="cust_code" />
											-->
											</td></tr>	
										</table>
									</div>
								</div>

								<div class="col-md-4" id="cc">
									<div class="widget">
										<span class="label">Apex Sales Part </span>
										<input type="text" class="form-control" id="apex_sales_part" name="apex_sales_part" />
									</div>
								</div>

								<div class="col-md-4" id="dd">
									<div class="widget">
										<span class="label">Last </span>
										<input type="text" class="form-control" id="last" name="last" />
									</div>
								</div>

								<div class="col-md-4" id="ee">
									<div class="widget">
										<span class="label">Upper </span>
										<input type="text" class="form-control" id="upper_leather_1" name="upper_leather_1" />
									</div>
								</div>

								<div class="col-md-4" id="ff">
									<div class="widget">
										<table width="100%">
										
										<tr><td ><span class="label">ORDER ID</span><br /></td></td></tr>
												<tr><td> <input type="text" class="form-control" id="order_id" name="order_id" placeholder="10001,10002,10003" /></td></tr>	
										</table>
									</div>
								</div>

							</div>
							
							<div id="search_result" class="search_result">
							</div>
						
							
						</div>					
					</div>
				</div>
				
			
		<div>
	</form>	
<?php
}

function minimum_price_update_search_form(){
?>
	<!-- Temporarily stop for check. 
	-->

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
                        <h4>Order for Minimum Price Update</h4>
                    </div>
                </div>		
        <div class="row-fluid">

	<form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
		<input type="hidden" name="sql" value="minimum_price_update_search_form_submit">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
			<div class="span12">			
				<div class="widget">
					
					<div class="row-fluid">
					<div class="widget-title text-center">
							<div class="row">
							<div class="col-md-4 text-left">	
								<input type="checkbox" id="checkall">Check/Uncheck All.
							</div>

							<div class="col-md-7">
								<table>
									
									<tr>
										<td><input type="checkbox" name="chk_min_price" value="chk_min_price"  checked="checked">Minimum Price</td>
										<td><input type="checkbox" name="chk_pre_cost" value="chk_pre_cost" checked="checked">Pre Cost</td>
										<td><input type="checkbox" name="chk_remarks" value="chk_remarks" checked="checked">Remarks</td>
									</tr>
									<tr>
								
									<td><input type="text" name="minimum_price" class="input-small" value="0"></td>
									<td><input type="text" name="pre_cost" class="input-small" value="0"></td>
									<td><select  name="min_price_remarks" class="input-medium">
											<option>Catalogue Min Price</option>
											<option	value="Last/Article Missing in Catalogue" >Last/Article Missing in Catalogue</option>
											<option value="Min Price Calculated">Min Price Calculated</option>
											<option value="Not Found in Previous Catalogue">Not Found in Previous Catalogue</option>
											<option value="Previous Season`s Catalogue">Previous Season`s Catalogue</option>

											<option value="Last/Article Available, Combination missing">Last/Article Available, Combination missing</option>
											<option value="Last/Article/Combination available, Price missing">Last/Article/Combination available, Price missing</option>
											<option value="Last Missing">Last Missing</option>
											<option value="Last Found Article Missing">Last Found Article Missing</option>
											<option value=""></option>
										</select></td>
									</tr>
								</table>
							</div>
								
							<div class="col-md-1 text-left">
								<button type="submit" id="pi_save_btn" class="btn btn-primary" name="pi_save_btn"> Submit </button>
							</div>
						</div>
					</div>
				<div class="padded">	
					
				<?php

				include('admin/connection.php');
				$user_id= $_SESSION['SESS_MEMBER_ID'];

						$sql="SELECT *  FROM [view_im_order_with_sample] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE  a.cust_code in(select cust_code from tbl_customer_access where user_id='$user_id')  ";
				
				$condition="";

				if(isset($_POST['aa'])){
					$ord_season= "";
					$ord_season_year= "";
					$ord_season= $_POST['ord_season'];
					$ord_season_year= $_POST['ord_season_year'];
					$condition.=" and a.ord_season='$ord_season' AND a.ord_season_year=$ord_season_year";
				}

				if(isset($_POST['bb'])){
					$cust_code=$_POST['cust_code'];
					$condition.=" and a.cust_code='$cust_code'";
				}

				if(isset($_POST['cc'])){
					if(isset($_POST['apex_sales_part'])){
					 
					$apex_sales_part=$_POST['apex_sales_part'];
					$condition.=" and a.[apex_sales_part]='$apex_sales_part'";
					}
				}

				if(isset($_POST['dd'])){
					$last=$_POST['last'];
					$condition.=" and a.last='$last'";
				}

				if(isset($_POST['ee'])){
					$upper_leather_1=$_POST['upper_leather_1'];
					$condition.=" and a.upper_leather_1='$upper_leather_1'";
				}

				if(isset($_POST['ff'])){
					$order_id=$_POST['order_id'];
					if ($order_id!="") {
						$condition.=" and a.order_id in($order_id)";
					}
				}
				
				$sql.=$condition . " ORDER BY a.cust_code, a.last, a.apex_sales_part";
				
				$table_name="IM_Search_Result";

				$customer="";
				
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;

							$rs=odbc_exec($conn_db,$sql);
							if(!$rs)
								{exit("Error in SQL".$rs);}
							
								$count= odbc_num_rows($rs);
						if($count>0){
								echo "<div id='checkboxes'>";
								echo "<table class='table table-condensed' id='order_summary'>";
								echo "<tr><th>Order ID</th>";
								echo "<th>Apex Sales Part</th>";
								echo "<th>Last</th>";
								echo "<th>Upper 1</th>";
								echo "<th>Upper 2</th>";
								echo "<th>Lining 1</th>";
								echo "<th>Lining 2</th>";
								echo "<th>Socks</th>";
								echo "<th>Group No</th>";
								echo "<th>Currency</th>";
								echo "<th>Price</th>";
								echo "<th>Min Price</th>";
								echo "<th>Pre Cost</th>";
								echo "<th>Min Price Remarks</th><tr>";
								$i=0;
								while (odbc_fetch_array($rs)){
								
								$sl=odbc_result($rs,"sl");
								$order_id=odbc_result($rs,"order_id");
								$cust_code=odbc_result($rs,"cust_code");
								$cust_name=odbc_result($rs,"cust_name");
								$cust_po_no=odbc_result($rs,"cust_po_no");
								$po_ref_no=odbc_result($rs,"po_ref_no");
								$order_receive_date=odbc_result($rs,"order_receive_date");
								$cd_date=odbc_result($rs,"cd_date");
								//$cwd_date=odbc_result($rs,"cwd_date");
								$shop_order_no=odbc_result($rs,"shop_order_no");
								$work_status=odbc_result($rs,"work_status");
								$confirm_status=odbc_result($rs,"confirm_status");
								$order_type=odbc_result($rs,"order_type");
								$Priority=odbc_result($rs,"Priority");
								$cust_item_no=odbc_result($rs,"cust_item_no");
								$apex_sales_part=odbc_result($rs,"apex_sales_part");
								$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
								$last=odbc_result($rs,"last");
								$upper_leather_1=odbc_result($rs,"upper_leather_1");
								$upper_leather_2=odbc_result($rs,"upper_leather_2");
								$lining=odbc_result($rs,"lining");
								$lining2=odbc_result($rs,"lining2");
								$outsole_article=odbc_result($rs,"outsole_article");
								$socks=odbc_result($rs,"socks");
								$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
								$currency=odbc_result($rs,"currency");
								$totalqty=odbc_result($rs,"totalqty");
								$price=odbc_result($rs,"price");
								$update_status=odbc_result($rs,"update_status");
								$PI_no=odbc_result($rs,"PI_no");
								$minimum_price=odbc_result($rs,"minimum_price");
								$pre_cost=odbc_result($rs,"pre_cost");
								$min_price_remarks=odbc_result($rs,"min_price_remarks");
								$group_no=odbc_result($rs,"group_no");

								if($minimum_price=="")
									$minimum_price=0;
								
								if($pre_cost=="")
									$pre_cost=0;

								
								
								if($customer=="" || $customer!=$cust_code){
									echo '<tr  class="alert alert-info"><th>Customer</th><th colspan=13>'.$cust_name.'</th></tr>';
								}
								$customer=$cust_code;

							echo "<tr>";
								
								echo "<td><input type='checkbox' name='checkbox[]' value='".$i."' ></input>";
								echo "<input type='hidden' name='order_id".$i."' class='input-small' value='".$order_id."'></input>".$order_id."</td>";
								echo "
									<td>".$apex_sales_part."</td>
									<td>".$last."</td>
									<td>".$upper_leather_1."</td>
									<td>".$upper_leather_2."</td>
									<td>".$lining."</td>
									<td>".$lining2."</td>
									<td>".$socks."</td>
									<td>".$group_no."</td>
									<td>".$currency."</td>
									<td>".$price."</td>
									";
								echo '<td>'.$minimum_price.'</td>';
								echo '<td>'.$pre_cost.'</td>';
								echo '<td>'.$min_price_remarks.'</td>';
								
							echo "</tr>";
									$i++;
										}
										echo "</div>";
										echo "</table>";
										echo "</div>";
							}else{
								echo "Sorry, there is no result found..";
							}
							
									?>
									
									</div>
								</div>
							</div>
					</div>
				</div>

				</form>		
<?php
}

function minimum_price_update_search_form_submit(){

	/*echo '<pre>';
	print_r($_POST);
	echo '</pre>';*/


	//	exit;

	require('admin/connection.php');
		$Return = odbc_autocommit($conn_db, FALSE);

		if(!isset($_POST['checkbox'])){
			echo "Please select order";
			return false;
		}

		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		$complete_id='';
		
	//	$rda_date= $_POST['rda_date'];
		$update_date= date('Y-m-d H:i:s');
		$user_id	= $_SESSION["SESS_MEMBER_ID"];
		$entry_date	= date('Y-m-d H:i:s');	

		$minimum_price=$_POST["minimum_price"];
			$pre_cost=$_POST["pre_cost"];
			$min_price_remarks=$_POST["min_price_remarks"];

			if($minimum_price=="")
				$minimum_price=0;

			if($pre_cost=="")
				$pre_cost=0;
			
		foreach($_POST['checkbox'] as $i)
		{
			
			$order_id=clean($_POST['order_id'.$i]);
			
			$complete_id.=','.$order_id;
			 		
		}

		$update_area="";

		$order_id=substr($complete_id,1);


		if(isset($_POST["chk_min_price"]) && $_POST["chk_min_price"]=="chk_min_price" ){
			$update_area.=" minimum_price=$minimum_price,";
		}


		if(isset($_POST["chk_pre_cost"]) && $_POST["chk_pre_cost"]=="chk_pre_cost" ){
			$update_area.=" pre_cost=$pre_cost,";
		}


		if(isset($_POST["chk_remarks"]) && $_POST["chk_remarks"]=="chk_remarks" ){
			$update_area.=" min_price_remarks='$min_price_remarks',";
		}




		$SQL="UPDATE tbl_order SET  $update_area update_date='$update_date', update_by='$user_id' where order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
		
		$SQL="UPDATE tbl_released_order_om SET $update_area update_date='$update_date',  update_by='$user_id' where  order_id in($order_id)";
		odbc_exec($conn_db,$SQL);
			
		
		$sql="INSERT INTO [tbl_order_history] ( [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[cwd_date]
			  ,[shop_order_no]
			  ,[work_status]
			  ,[confirm_status]
			  ,[order_type]
			  ,[Priority]
			  ,[cust_item_no]
			  ,[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
			  ,[upper_leather_1]
			  ,[upper_leather_2]
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[pd_date]
			  ,[sample_order_no]
			  ,[cust_po_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  ,[rd_remarks]
			  ,[update_by]
			  ,[minimum_price]
			  ,[pre_cost]
			  ,[min_price_remarks]
			  )
		SELECT [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[cwd_date]
			  ,[shop_order_no]
			  ,[work_status]
			  ,[confirm_status]
			  ,[order_type]
			  ,[Priority]
			  ,[cust_item_no]
			  ,[apex_sales_part]
			  ,[old_apex_aritcle]
			  ,[last]
			  ,[upper_leather_1]
			  ,[upper_leather_2]
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[pd_date]
			  ,[sample_order_no]
			  ,[cust_po_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  ,[rd_remarks]
			  ,[update_by]
			  ,[minimum_price]
			  ,[pre_cost]
			  ,[min_price_remarks]
		FROM tbl_order WHERE order_id in($order_id) ";
			
		odbc_exec($conn_db,$sql);
		
		/* End insert into tbl_order_history */
		
			
	
		if (!odbc_error()){

		RDA_DATE_CHANGE_EMAIL($conn_db,$order_id);
		odbc_commit($conn_db);
		
			/**For excel export
			
			$Query="SELECT * FROM tbl_order where order_id in($order_id)";
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$Query;
				$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']='SHOP ORDER CREATE '.$entry_date;
			*/

			?>
			<script language="javascript">
			
			$(function(){
				alert("Minimum price update Successfully Complete.");
			/*
			var r= confirm("PI Update Successfully.");
					location.href="write_excel.php";
					 target="_blank";
			*/	
			});
			</script>
			
			<?php
			
		
		}else
		{
		see_error:
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);

}
