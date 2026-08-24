<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function shop_order_status_report() {
    ?>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul>

    </div>

    <div class="main-area">
        <form method="POST" action="home.php">
            <input type="hidden" name="sql" value="shop_order_status_report_submit">

            <div class="table-content">
                <div class="container-fluid">
                    <div class="row-fluid">
                        <div class="span3" >
                            <div class="widget">
                                <div class="widget-title">
                                    <h4>Search Area</h4>
                                    <!--<a href="home.php?m=upload_shop_order_receive_date_gds">GDS Rec. Date upload</a>-->
                                </div>
                                <div class="padded">

                                    <table>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="season"> SEASON 
                                            </td>
                                            <td>
                                                <select class="input-small" name="ord_season">
                                                    <option>AW</option>
                                                    <option>SS</option>
                                                </select>
                                                <select class="input-small" name="ord_season_year">
                                                    <?php 
                                                    for($i=date("y")+1;$i>14;$i--){
                                                        echo '<option>'.$i.'</option>';
                                                    }
                                                    ?>
                                                </select>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="po_date"> PO DATE 
                                            </td>
                                            <td>
                                                <input type="text" class="input-small datepicker" placeholder="Date From" name="date_from">
                                                <input type="text" class="input-small datepicker" placeholder="Date To" name="date_to">
                                            </td>
                                        </tr>

                                    </table>


                                </div>
                                <div class="widget-title">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </div>
                        </form>

                        <?php
                    }

                    function shop_order_status_report_submit() {

                        include('admin/connection.php');
                        $title = "";
                        $condition = "";
                        if (isset($_POST['season'])) {
                            $ord_season = $_POST['ord_season'];
                            $ord_season_year = $_POST['ord_season_year'];
                            $condition.=" AND ord.ord_season='$ord_season' AND ord.ord_season_year='$ord_season_year'";

                            $title.= 'SEASON :<span class="badge">' . $ord_season . $ord_season_year . '</span>';
                        }

                        if (isset($_POST['po_date'])) {
                            $date_from = $_POST['date_from'];
                            $date_to = $_POST['date_to'];
                            $condition.=" AND ord.cust_po_date between '$date_from' AND '$date_to'";
                            $title.= 'PO DATE :<span class="badge">' . $date_from . ' AND ' . $date_to . '</span>';
                        }

                    /*    $sql = "select 
                                CONVERT(VARCHAR(12),ord.order_receive_date , 107)  order_receive_date_MDL,
                                CONVERT(VARCHAR(12),e.entry_date , 107)  order_release_date_IB,
                                CONVERT(VARCHAR(12),cr.so_create_date , 107) as shop_order_create_date_IFS,
                                CONVERT(VARCHAR(12),gds.received_from_gds , 107) as spec_receive_date_GDS,
                                CONVERT(VARCHAR(12),sm.bom_connect_date , 107) as bom_connect_date,
                                CONVERT(VARCHAR(12),sm.bom_complete_date , 107) as bom_complete_date,
                                CONVERT(VARCHAR(12),ord.cust_po_date , 107) as cust_po_date_MDL,
                                ord.order_id,
								ord.shop_order_no,
                                ord.cust_name,
                                ord.apex_sales_part,
                                ord.last,
                                ord.totalqty,
                                ord.order_type,
								sm.group_no
                                from tbl_order ord
                                left outer join tbl_email e on ord.order_id= rtrim(ltrim(SUBSTRING(e_sub, 11,5)))
                                and e_sub like '%RELEASED%'
                                and e_sub not like '%RELEASED APPEND%'
                                and e_sub like ' ORDER ID%'
                                left outer join IFS_shop_order_create_date cr on cr.shop_order_no=ord.shop_order_no
                                left outer join tbl_shop_order_receive_from_gds gds on gds.order_id=ord.order_id
                                left outer join view_sample_all sm on sm.sample_order_no=ord.sample_order_no
                                
                                WHERE ord.order_status=1 $condition"; */
/* 								
								
						echo		 $sql = "select 
                                CONVERT(VARCHAR(12),ord.order_receive_date , 107)  order_receive_date_MDL,
                                CONVERT(VARCHAR(12),ord.entry_date , 107)  order_entry_date_IB,
                                CONVERT(VARCHAR(12),ord.update_date , 107)  order_update_date_IB,
                                CONVERT(VARCHAR(12),e.entry_date , 107)  order_release_date_IB,
                                CONVERT(VARCHAR(12),cr.so_create_date , 107) as shop_order_create_date_IFS,
                                CONVERT(VARCHAR(12),sm.gds_spec_receive_date , 107) as spec_receive_date_GDS,
                                CONVERT(VARCHAR(12),sm.bom_connect_date , 107) as bom_connect_date,
                                CONVERT(VARCHAR(12),sm.bom_complete_date , 107) as bom_complete_date,
                                CONVERT(VARCHAR(12),ord.cust_po_date , 107) as cust_po_date_MDL,
                                ord.order_id,
								ord.shop_order_no,
                                ord.cust_name,
                                ord.apex_sales_part,
                                ord.last,
                                ord.totalqty,
                                ord.order_type,
								sm.group_no
                                from tbl_order ord
                                left outer join tbl_email e on ord.order_id= rtrim(ltrim(SUBSTRING(e_sub, 11,5)))
                                and e_sub like '%RELEASED%'
                                and e_sub not like '%RELEASED APPEND%'
                                and e_sub like ' ORDER ID%'
                                left outer join IFS_shop_order_create_date cr on cr.shop_order_no=ord.shop_order_no
                                left outer join view_sample_all sm on sm.sample_order_no=ord.sample_order_no
                                
                                WHERE ord.order_status=1 $condition"; 
								
								
								
                              $sql = "select 
                                CONVERT(VARCHAR(12),ord.order_receive_date , 107)  order_receive_date_MDL,
                                CONVERT(VARCHAR(12),ord.entry_date , 107)  order_entry_date_IB,
                                CONVERT(VARCHAR(12),ord.update_date , 107)  order_update_date_IB,
                                CONVERT(VARCHAR(12),os.Order_Release , 107)  order_release_date_IB,
                                CONVERT(VARCHAR(12),cr.so_create_date , 107) as shop_order_create_date_IFS,
                                CONVERT(VARCHAR(12),gds.received_from_gds , 107) as spec_receive_date_GDS,
                                CONVERT(VARCHAR(12),sm.bom_connect_date , 107) as bom_connect_date,
                                CONVERT(VARCHAR(12),sm.bom_complete_date , 107) as bom_complete_date,
                                CONVERT(VARCHAR(12),os.order_verify_by_IB , 107) as verified_by_IB,
                                CONVERT(VARCHAR(12),ord.cust_po_date , 107) as cust_po_date_MDL,
                                
                                ord.order_id,
                                ord.shop_order_no,
                                ord.cust_name,
                                ord.apex_sales_part,
                                ord.last,
                                ord.totalqty,
                                ord.order_type,
                                sm.group_no
                                from tbl_order ord
                                left outer join IFS_shop_order_create_date cr on cr.shop_order_no=ord.shop_order_no
                                left outer join tbl_shop_order_receive_from_gds gds on gds.order_id=ord.order_id
                                left outer join view_sample_all sm on sm.sample_order_no=ord.sample_order_no
                                left outer join view_order_status_date os on ord.order_id=os.order_id
                                
                                WHERE ord.order_status=1 $condition";
							 */	
								
					$sql="SELECT DISTINCT
									CONVERT(VARCHAR(12),ord.order_receive_date , 107) order_receive_date_MDL,
									CONVERT(VARCHAR(12),ord.entry_date , 107) order_entry_date_IB,
									CONVERT(VARCHAR(12),ord.update_date , 107) order_update_date_IB,
									CONVERT(VARCHAR(12),od.Order_Release , 107) order_release_date_IB,
									CONVERT(VARCHAR(12),od.Order_Release_append, 107) Order_Release_append_date_IB,
									CONVERT(VARCHAR(12),od.order_verify_by_IB , 107) as order_verify_by_IB,
    								CONVERT(VARCHAR(12),cr.so_create_date , 107) as shop_order_create_date_IFS,
									CONVERT(VARCHAR(12),sm.gds_spec_receive_date , 107) as spec_receive_date_GDS,
									CONVERT(VARCHAR(12),sm.bom_connect_date , 107) as bom_connect_date,
									CONVERT(VARCHAR(12),sm.bom_complete_date , 107) as bom_complete_date,
									CONVERT(VARCHAR(12),sm.approved_date , 107) as approved_date,
                                     CONVERT(VARCHAR(12),ord.cust_po_date , 107) as cust_po_date_MDL,
									CONVERT(VARCHAR(12),od.delivered_to_floor , 107) as delivered_to_floor,
									CONVERT(VARCHAR(12),od.open_for_edit_by_PD , 107) as open_for_edit_by_PD,
									CONVERT(VARCHAR(12),od.open_for_edit_by_IB , 107) as open_for_edit_by_IB,
									CONVERT(VARCHAR(12),od.open_for_edit_by_PD_IB , 107) as open_for_edit_by_PD_IB,
									CONVERT(VARCHAR(12),od.reverified_by_IB_pendig_for_OM , 107) as reverified_by_IB_pendig_for_OM,
									CONVERT(VARCHAR(12),od.reverified_by_PD_pendig_for_OM , 107) as reverified_by_PD_pendig_for_OM,
									CONVERT(VARCHAR(12),od.delivered_to_floor_with_revision , 107) as delivered_to_floor_with_revision,

								 ord.order_id, ord.shop_order_no, ord.cust_name, ord.apex_sales_part, ord.last, 
								 ord.totalqty, ord.order_type, ord.user_id, sm.group_no 
						from tbl_order ord 
							left outer join view_order_status_date od
								on od.order_id=ord.order_id
							left outer join IFS_shop_order_create_date cr 
								on cr.shop_order_no=ord.shop_order_no 
							left outer join view_sample_all sm 
								on sm.sample_order_no=ord.sample_order_no 
									WHERE ord.order_status=1 $condition";

                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER PROCESSING LEADTIME REPORT ';
                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                        $rs = odbc_exec($conn_db, $sql);
                        ?>
                        <div class="span9">
                            <div class="widget">
                                <div class="widget-title">
                                    <?php echo $title; ?> <a href="write_excel.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                </div>
                                <div class="padded">

                                </div>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                             <th>Order Receive Date</th>
											 <th>Order Entry Date[IB]</th>
                                             <th>Order Update Date[IB]</th>
                                             <th>Order Release Date[IB]</th><th>Shop Order Creation Date</th><th>Cust PO Date[MDL]</th>
                                            <th>Spec Receive Date</th>
                                            <th>BOM Connection Date</th>
                                            <th>BOM Complete Date</th>
                                            <th>Approved Date</th>
                                            <th>Order ID</th> <th>Shop Order No</th><th>Customer</th><th>Article</th>
                                            <th>Last</th><th>Total Qty</th><th>Order Type </th><th>Group No</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        while (odbc_fetch_row($rs)) {
                                            $order_receive_date = "";
                                            if (odbc_result($rs, "order_receive_date_MDL") == "") {
                                                $order_receive_date = "";
                                            } else {
                                                $order_receive_date = date("Y-m-d", strtotime(odbc_result($rs, "order_receive_date_MDL")));
                                            }
											
											 $order_entry_date = "";
                                            if (odbc_result($rs, "order_entry_date_IB") == "") {
                                                $order_entry_date = "";
                                            } else {
                                                $order_entry_date = date("Y-m-d", strtotime(odbc_result($rs, "order_entry_date_IB")));
                                            }
                                            
                                            $order_update_date = "";
                                            if (odbc_result($rs, "order_update_date_IB") == "") {
                                                $order_update_date = "";
                                            } else {
                                                $order_update_date = date("Y-m-d", strtotime(odbc_result($rs, "order_update_date_IB")));
                                            }
                                            


											
                                            $order_release_date = "";
                                            if (odbc_result($rs, "order_release_date_IB") == "") {
                                                $order_release_date = "";
                                            } else {
                                                $order_release_date = date("Y-m-d", strtotime(odbc_result($rs, "order_release_date_IB")));
                                            }
                                            if (odbc_result($rs, "shop_order_create_date_IFS") == "") {
                                                $shop_order_create_date = "";
                                            } else {
                                                $shop_order_create_date = date("Y-m-d", strtotime(odbc_result($rs, "shop_order_create_date_IFS")));
                                            }
                                            if (odbc_result($rs, "cust_po_date_MDL") == "") {
                                                $cust_po_date = "";
                                            } else {
                                                $cust_po_date = date("Y-m-d", strtotime(odbc_result($rs, "cust_po_date_MDL")));
                                            }
                                            if (odbc_result($rs, "spec_receive_date_GDS") == "") {
                                                $spec_receive_date = "";
                                            } else {
                                                $spec_receive_date = date("Y-m-d", strtotime(odbc_result($rs, "spec_receive_date_GDS")));
                                            }

                                            if (odbc_result($rs, "bom_connect_date") == "") {
                                                $bom_connect_date = "";
                                            } else {
                                                $bom_connect_date = date("Y-m-d", strtotime(odbc_result($rs, "bom_connect_date")));
                                            }
                                            
                                            if (odbc_result($rs, "bom_complete_date") == "") {
                                                $bom_complete_date = "";
                                            } else {
                                                $bom_complete_date = date("Y-m-d", strtotime(odbc_result($rs, "bom_complete_date")));
                                            }

                                         if (odbc_result($rs, "approved_date") == "" ||odbc_result($rs, "approved_date") == "1970-01-01 00:00:00") {
                                                $sample_approved_date = "";
                                            } else {
                                                $sample_approved_date = date("Y-m-d", strtotime(odbc_result($rs, "approved_date")));
                                            }



                                         echo '<tr>'
                                            . '<td>' . $order_receive_date . '</td>'
											. '<td>' . $order_entry_date . '</td>'
                                            . '<td>' . $order_update_date . '</td>'
                                            . '<td>' . $order_release_date . '</td>'
                                            . '<td>' . $shop_order_create_date . '</td>'
                                            . '<td>' . $cust_po_date . '</td>'
                                            . '<td>' . $spec_receive_date . '</td>'
                                            . '<td>' . $bom_connect_date . '</td>'
                                            . '<td>' . $bom_complete_date . '</td>'
                                            . '<td>' . $sample_approved_date . '</td>'
											. '<td>' . odbc_result($rs, "order_id") . '</td>'
                                            . '<td>' . odbc_result($rs, "shop_order_no") . '</td>'
                                            . '<td>' . odbc_result($rs, "cust_name") . '</td>'
                                            . '<td>' . odbc_result($rs, "apex_sales_part") . '</td>'
                                            . '<td>' . odbc_result($rs, "last") . '</td>'
                                            . '<td>' . odbc_result($rs, "totalqty") . '</td>'
                                            . '<td>' . odbc_result($rs, "order_type") . '</td>'
											 . '<td>' . odbc_result($rs, "group_no") . '</td>'
                                            . '</tr>';
                                        }
                                        ?>
                                    </tbdoy>
                                </table>
                            </div>
                        </div>

                        <?php
                    }

                    function upload_shop_order_receive_date_gds() {
                        ?>	

                        <style>
                            .btn-file {
                                position: relative;
                                overflow: hidden;
                            }
                            .btn-file input[type=file] {
                                position: absolute;
                                top: 0;
                                right: 0;
                                min-width: 100%;
                                min-height: 100%;
                                font-size: 100px;
                                text-align: right;
                                filter: alpha(opacity=0);
                                opacity: 0;
                                background: red;
                                cursor: inherit;
                                display: block;
                            }
                            input[readonly] {
                                background-color: white !important;
                                cursor: text !important;
                            }
                        </style>


                        <script>
                            $(document).on('change', '.btn-file :file', function () {
                                var input = $(this),
                                        numFiles = input.get(0).files ? input.get(0).files.length : 1,
                                        label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
                                input.trigger('fileselect', [numFiles, label]);
                            });

                            $(document).ready(function () {
                                $('.btn-file :file').on('fileselect', function (event, numFiles, label) {

                                    var input = $(this).parents('.input-group').find(':text'),
                                            log = numFiles > 1 ? numFiles + ' files selected' : label;

                                    if (input.length) {
                                        input.val(log);
                                    } else {
                                        if (log)
                                            alert(log);
                                    }

                                });
                            });
                        </script>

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
                                <div class="row">
                                    <div class="panel panel-default span6">
                                        <div class="panel-heading">
                                            <h3><i class="fa fa-file"></i> Upload file for GDS Receive date.</h3>
                                        </div>
                                        <div class="panel-body">
                                            <form enctype="multipart/form-data" method="post" role="form" action="home.php">
                                                <input type="hidden" name="sql" value="shop_order_date_gds_upload">

                                                <h4>Choose File</h4>
                                                <div class="input-group box-shadow">
                                                    <span class="input-group-btn">
                                                        <span class="btn btn-default btn-file">
                                                            Browse&hellip; <input type="file" name="file" id="file" required="required">
                                                        </span>
                                                    </span>
                                                    <input type="text" class="form-control" readonly>
                                                </div>

                                        </div>
                                        <button type="submit" class="btn btn-default" name="Import" value="Import">Upload</button>
                                        </form>
                                    </div>
                                    <div class="panel panel-warning span6">
                                        <div class="panel-heading">
                                            <a href="Format/gds_rcvd_date_upload_format.xlsx"><h3><i class="fa fa-file-excel-o"></i> Download File Format</h3></a>

                                        </div>
                                        <div class="panel-body">
                                            <div calss="alert alert-warning">
                                                <span class="label label-info"> <strong><i> Note :</i></strong></span> Please download the system format file. Set your data in this file as per following format and upload it. 

                                                <span class="label label-warning"> <strong><i> Otherwise it will show error!!</i></strong></span>
                                            </div>
                                            <table class="table table-bordered table-condensed" id="upload_file_format_pd">
                                                <thead>
                                                    <tr>
													<td>order_id</td>
                                                        <td>shop_order_no</td>
                                                        <td>received_from_GDS</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
													<td>1008</td>
                                                        <td>1008-14-AW16</td>
                                                        <td>2016-02-03</td>
                                                    </tr>
                                                    <tr>
													<td>1009</td>
                                                        <td>1008-15-AW16</td>
                                                        <td>2016-02-03</td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }

                        function shop_order_date_gds_upload() {


                            if (isset($_POST['Import'])) {

                                $filename = $_FILES["file"]["tmp_name"];

                                require_once 'Classes/PHPExcel.php';

                                $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_sqlite3;  /* here i added */
                                $cacheEnabled = PHPExcel_Settings::setCacheStorageMethod($cacheMethod);
                                if (!$cacheEnabled) {
                                    echo "### WARNING - Sqlite3 not enabled ###" . PHP_EOL;
                                }
                                $objPHPExcel = new PHPExcel();
                                $inputFileType = PHPExcel_IOFactory::identify($filename);
                                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                                $objReader->setReadDataOnly(true);

                                /**  Load $inputFileName to a PHPExcel Object  * */
                                $objPHPExcel = $objReader->load($filename);
                                $total_sheets = $objPHPExcel->getSheetCount();
                                $allSheetName = $objPHPExcel->getSheetNames();
                                $objWorksheet = $objPHPExcel->setActiveSheetIndex(0);
                                $highestRow = $objWorksheet->getHighestRow();
                                $highestColumn = $objWorksheet->getHighestColumn();
                                $highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
                                for ($row = 1; $row <= $highestRow; ++$row) {
                                    for ($col = 0; $col < $highestColumnIndex; ++$col) {


                                        $value = $objWorksheet->getCellByColumnAndRow($col, $row)->getValue();


                                        $arraydata[$row - 1][$col] = $value;
                                    }
                                }
                                ?>
                                <div class="sidebar">
                                    <ul>
                                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                        <li>
                                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                        </li>
                                    </ul>
                                </div>

                                <style type="text/css">
                                    #doublescroll { overflow: auto; overflow-y: hidden; }
                                    #doublescroll table { margin: 0; padding: 1em; white-space: nowrap; }
                                </style>

                                <div class="main-area">

                                    <div class="table-content">


                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <form method="post" action="home.php">
                                                    <input type="hidden" name="sql" value="shop_order_date_gds_upload_submit">

                                                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                                                     

                                                    <input type="hidden" name="get_xls" value="get_xls" />
                                                    <button class="btn btn-primary" type="submit" id="xls_submit" value="Submit" name="xls_submit">Table Update</button>
                                            
                                                    <span class="pull-right"><input type="checkbox" name="update_previous"> Update Previous Upload.</span>
                                            </div>
                                            <div class="panel-body">
                                                <div class="table-responsive">
                                                    <div id="doublescroll">
                                                        <table class="table table-condensed table-bordered">
                                                                <?php
                                                                foreach ($arraydata as $key => $value) {
                                                                    echo '<thead><tr>';
                                                                    if ($key == 0) {
                                                                        foreach ($value as $k => $v) {
                                                                            echo '<th>' . strtoupper(str_replace('_', ' ', $v)) . '</th>';
                                                                        }
                                                                        echo'</tr></thead><tbody>';
                                                                      } else {
                                                                        $d = date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value[2]));
                                                                         $shop_order_no = ReturnFieldValue("tbl_order"," order_id=$value[0]","shop_order_no");
                                                                         $worning="";
                                                                        
                                                                        echo '<tr '.$worning.'><td><input type="hidden" name="order_id[]" value="' . $value[0] . '">' . $value[0] . '</td>';
                                                                        echo '<td><input type="hidden" name="shop_order_no[]" value="' . $shop_order_no . '">' . $shop_order_no . '</td>';
                                                                        echo '<td><input type="hidden" name="received_from_gds[]" value="' . $d . '">' . $d . '</td>';
                                                                    }
                                                                    echo '</tr>';
                                                                }
                                                                echo '<tbody></table>

                                                                                    </form>
                                                                                </div>	
                                                                            </div>';

                                                                if ($key < 1) {
                                                                    echo "<div class='alert alert-warning'>There are not enough information in your uploaded file. Please check...</div>";
                                                                    ?>

                                                                <script type="text/javascript">
                                                                    $(document).ready(function () {
                                                                        $("#xls_submit").attr('disabled', true);
                                                                    });
                                                                </script>
            <?php
        }
    }
}

function shop_order_date_gds_upload_submit() {
    include('admin/connection.php');

    if (isset($_POST['get_xls']) && $_POST['get_xls'] == 'get_xls') {
        $user_id = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date("Y-m-d");
        $x = 0;
        $y=0;
       
        $insert="";
        $update="";
        
                foreach ($_POST['order_id'] as $key => $value) {
            if ($value != '') {
                $order_id = $_POST['order_id'][$key];

                $shop_order_no = $_POST['shop_order_no'][$key];
                $received_from_gds = $_POST['received_from_gds'][$key];

                
                if (SeekRecord("tbl_shop_order_receive_from_gds", "order_id='$order_id'") == false) {
                   $sql = "INSERT INTO tbl_shop_order_receive_from_gds "
                            . " (order_id,shop_order_no,received_from_gds,user_id,entry_date)"
                            . " VALUES "
                            . "($order_id,'$shop_order_no','$received_from_gds','$user_id','$entry_date')";

                    odbc_exec($conn_db, $sql);
                
                $x++;  
                $insert=$x." Upload ";
                }else{
                     if(isset($_POST['update_previous'])){
                         $sql="UPDATE tbl_shop_order_receive_from_gds SET received_from_gds='$received_from_gds' WHERE order_id='$order_id' ";
                            odbc_exec($conn_db,$sql);
                            $y++;
                            $update=$y ." Update ";
                        }
                }
            }
        }

        echo $insert.$update. " Completed.";
    }
    odbc_close($conn_db);
    shop_order_status_report();
}


function sample_order_status_report() {
    ?>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul>

    </div>

    <div class="main-area">
        <form method="POST" action="home.php">
            <input type="hidden" name="sql" value="sample_order_status_report_submit">

            <div class="table-content">
                <div class="container-fluid">
                    <div class="row-fluid">
                        <div class="span3" >
                            <div class="widget">
                                <div class="widget-title">
                                    <h4>Search Area</h4>
                                </div>
                                <div class="padded">
                                    SEASON
                                    <table>
                                        <tr>
                                            <td>
                                                <select class="input-small" name="ord_season">
                                                    <option>AW</option>
                                                    <option>SS</option>
                                                </select> 
                                            </td>
                                            <td>
                                                <select class="input-small" name="ord_season_year">
                                                    <option>14</option>
                                                    <option>15</option>
                                                    <option>16</option>
                                                    <option>17</option>
                                                    <option>18</option>
                                                    <option>19</option>
                                                    <option>20</option>
                                                </select>

                                            </td>
                                        </tr>
                                        

                                    </table>


                                </div>
                                <div class="widget-title">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </div>
                        </form>

                        <?php
                    }

                    function sample_order_status_report_submit() {

                        include('admin/connection.php');
                        $title = "";
                        $condition = "";
                           $ord_season = $_POST['ord_season'];
                            $ord_season_year = $_POST['ord_season_year'];
                            $season=$ord_season.$ord_season_year;
                            $condition.=" where sample_order_no like '$season%'";

                            $title.= 'SEASON :<span class="badge">' . $ord_season . $ord_season_year . '</span>';
                       
                       

                       $sql = "
                            select sample_order_id, sample_order_no, pd,
                            case when request_date='1970-01-01' then null else request_date end request_date,
                            case when entry_date='1970-01-01 00:00:00' then null else entry_date end entry_date,
                            case when delivery_date='1970-01-01 00:00:00' then null else delivery_date end  delivery_date,
                            case when dispatch_date='1970-01-01' then null else dispatch_date  end dispatch_date,
                            case when approved_date='1970-01-01' then null else approved_date  end approved_date,
                            approval, apex_sales_part, last, cust_code, cust_name, user_name
                             from VIEW_SAMPLE_ALL  $condition
                            order by sample_order_id ";

                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SAMPLE PROCESSING LEADTIME REPORT ';
                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                        $rs = odbc_exec($conn_db, $sql);
                        ?>
                        <div class="span9">
                            <div class="widget">
                                <div class="widget-title">
                                    <?php echo $title; ?> <a href="write_excel.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                </div>
                                <div class="padded table-responsive">

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                             <th>Request Date</th><th>Entry Date</th><th>Delivery Date</th><th>Dispatch Date</th>
											 <th>Approval</th><th>Approved Date</th>
                                            <th>Sample Order ID</th><th>Sample Order No</th><th>PD</th><th>Customer</th><th>Article</th>
                                            <th>Last</th>
                                        </tr>
                                    </thead>
                                    <tbdoy>
                                        <?php
                                        while (odbc_fetch_row($rs)) {
                                            $request_date = "";
                                            if (odbc_result($rs, "request_date") == "") {
                                                $request_date = "";
                                            } else {
                                                $request_date = date("Y-m-d", strtotime(odbc_result($rs, "request_date")));
                                            }
                                            $entry_date = "";
                                            if (odbc_result($rs, "entry_date") == "") {
                                                $entry_date = "";
                                            } else {
                                                $entry_date = date("Y-m-d", strtotime(odbc_result($rs, "entry_date")));
                                            }
                                            
                                            if (odbc_result($rs, "delivery_date") == "") {
                                                $delivery_date = "";
                                            } else {
                                                $delivery_date = date("Y-m-d", strtotime(odbc_result($rs, "delivery_date")));
                                            }
                                            if (odbc_result($rs, "dispatch_date") == "") {
                                                $dispatch_date = "";
                                            } else {
                                                $dispatch_date = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date")));
                                            }
                                            
                                            if (odbc_result($rs, "approved_date") == "") {
                                                $approved_date = "";
                                            } else {
                                                $approved_date = date("Y-m-d", strtotime(odbc_result($rs, "approved_date")));
                                            }
                                           



                                            echo '<tr>'
                                            . '<td>' . $request_date . '</td>'
                                            . '<td>' . $entry_date . '</td>'
                                            . '<td>' . $delivery_date . '</td>'
                                            . '<td>' . $dispatch_date . '</td>'
                                             . '<td>' . odbc_result($rs, "approval") . '</td>'
                                            . '<td>' . $approved_date . '</td>'         
                                            . '<td>' . odbc_result($rs, "sample_order_id") . '</td>'
                                            . '<td>' . odbc_result($rs, "sample_order_no") . '</td>'
                                             . '<td>' . odbc_result($rs, "pd") . '</td>'
                                            . '<td>' . odbc_result($rs, "cust_name") . '</td>'
                                            . '<td>' . odbc_result($rs, "apex_sales_part") . '</td>'
                                            . '<td>' . odbc_result($rs, "last") . '</td>'
                                           . '</tr>';
                                        }
                                        ?>
                                    </tbdoy>
                                </table>
                            </div>
                        </div>

                        <?php
                    }
                    
//               
                    
                    
                    
function last_wise_order_status_report() {
    ?>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul>

    </div>

    <div class="main-area">
        <form method="POST" action="home.php">
            <input type="hidden" name="sql" value="last_wise_order_status_report_submit">

            <div class="table-content">
                <div class="container-fluid">
                    <div class="row-fluid">
                        <div class="span3" >
                            <div class="widget">
                                <div class="widget-title">
                                    <h4>Search Area</h4>
                                </div>
                                <div class="padded">
                                    Date Field
                                    <table class="table">
                                        <tr>
                                            <td colspan="2">
                                                <select class="form-control" name="date_field">
                                                    <option value="order_receive_date">Order Receive Date</option>
                                                    <option value="entry_date">Order Entry Date</option>
                                                    <option value="cust_po_date">PO Date</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                             <td>
                                                Date From
                                            </td>
                                            <td>
                                                <input type="text" class="form-control datepicker" name="date_from">
                                            </td>
                                            </tr>
                                        <tr>
                                             <td>
                                                Date To
                                            </td>
                                            <td>
                                                <input type="text" class="form-control datepicker" name="date_to">
                                            </td>
                                        </tr>
                                        

                                    </table>


                                </div>
                                <div class="widget-title">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </div>
                        </form>

                        <?php
                    }

                    function last_wise_order_status_report_submit() {

                        include('admin/connection.php');
                        $title = "";
                        $condition = "";
                            $date_field = $_POST['date_field'];
                            $date_from = $_POST['date_from'];
                            $date_to = $_POST['date_to'];
                            
                            $condition.=" where order_status=1 AND $date_field between '$date_from' AND '$date_to' ";

                            $title.= 'SEASON :<span class="badge">' . strtoupper($date_field .'between' .$date_from. ' AND '.$date_to) . '</span>';
                       
                       

                      $sql = "
                                 select  cust_code, cust_name, last, sum(totalqty) as totalqty, order_receive_date, entry_date, cust_po_date
                            ,DATEDIFF(DAY,order_receive_date, cust_po_date) as leadtime
                             from tbl_order 
                            $condition 
                            group by cust_code, cust_name, last, order_receive_date, entry_date, cust_po_date
                            order by last, cust_code ";

                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'LAST WISE ORDER ';
                        $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                        $rs = odbc_exec($conn_db, $sql);
                        ?>
                        <div class="span9">
                            <div class="widget">
                                <div class="widget-title">
                                    <?php echo $title; ?> <a href="write_excel.php" id="excel" target="_blank" class="pull-right"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                </div>
                                <div class="padded">

                                </div>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                             <th>Customer</th><th>Last</th><th>Quantity</th>
                                             <th>Order Receive Date</th><th>Entry Date</th><th>Customer PO Date</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbdoy>
                                        <?php
                                        while (odbc_fetch_row($rs)) {
                                            $order_receive_date = "";
                                            if (odbc_result($rs, "order_receive_date") == "") {
                                                $order_receive_date = "";
                                            } else {
                                                $order_receive_date = date("Y-m-d", strtotime(odbc_result($rs, "order_receive_date")));
                                            }
                                            $entry_date = "";
                                            if (odbc_result($rs, "entry_date") == "") {
                                                $entry_date = "";
                                            } else {
                                                $entry_date = date("Y-m-d", strtotime(odbc_result($rs, "entry_date")));
                                            }
                                            
                                            if (odbc_result($rs, "cust_po_date") == "") {
                                                $cust_po_date = "";
                                            } else {
                                                $cust_po_date = date("Y-m-d", strtotime(odbc_result($rs, "cust_po_date")));
                                            }
                                           



                                            echo '<tr>'
                                            . '<td>' . odbc_result($rs, "cust_name") . '</td>'
                                            . '<td>' . odbc_result($rs, "last") . '</td>'
                                            . '<td>' . odbc_result($rs, "totalqty") . '</td>'
                                            . '<td>' . $order_receive_date . '</td>'
                                            . '<td>' . $entry_date . '</td>'
                                            . '<td>' . $cust_po_date . '</td>'
                                            . '</tr>';
                                        }
                                        ?>
                                    </tbdoy>
                                </table>
                            </div>
                        </div>

                        <?php
                    }
                    
