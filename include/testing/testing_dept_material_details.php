<?php

function getAdvertEndDate($ad_startdate, $ad_duration) {
    return date("Y-m-d", strtotime($ad_startdate) + ($ad_duration * 86400));
}

if (isset($_GET['sample_req_code'])) {
    $sample_req_code = $_GET['sample_req_code'];
    include('../../admin/connection.php');
    require_once('../../admin/auth.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];


    $sql = "SELECT     dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name,  dbo.tbl_order.ord_season,  dbo.tbl_order.ord_season_year,
		                      dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part, 
		                      dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
		                      dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
		                      dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.materialRemarks
		FROM         dbo.tbl_testing_zone RIGHT OUTER JOIN
		                      dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
		                      dbo.tbl_test_request LEFT OUTER JOIN
		                      dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
		                       RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
		WHERE     (dbo.tbl_order.order_status = 1 AND tts.sample_req_code='$sample_req_code')";

    $rs = odbc_exec($conn_db, $sql);

    $cd_date = odbc_result($rs, "cd_date");
    $pd_date = odbc_result($rs, "pd_date");
    $order_id = odbc_result($rs, "order_id");
    $materialRemarks = odbc_result($rs, "materialRemarks");

    //$pd_date='2015-10-12';
    if ($pd_date == '') {
        $cd_alt_pd_date = $cd_date;
    } else {
        $cd_alt_pd_date = $pd_date;
    }
    $cd_alt_pd_date = date("Y-m-d", strtotime($cd_alt_pd_date));
    $date = new DateTime($cd_alt_pd_date);
    $date->add(new DateInterval('P45D'));
    $abcde = $date->format('Y-m-d');

    $abcde = getAdvertEndDate($cd_alt_pd_date, -45);

    $date_in_hend = '';
    $date1 = new DateTime();
    $date2 = new DateTime($abcde);
    $diff = $date1->diff($date2);
    if ($diff->y > 0) {
        $date_in_hend.= $diff->y . " years, ";
    }
    if ($diff->m > 0) {
        $date_in_hend.= $diff->m . " month, ";
    }
    if ($diff->d > 0) {
        $date_in_hend.= $diff->d . " days ";
    }
    if ($date1 > $date2) {
        $date_in_hend.= " over ";
        $style = "label label-warning";
    } else {
        $date_in_hend.= " left ";
        $style = "label label-success";
    }
    ?>

    <div class="row-fluid">
        <div class="col-sm-3">
            <div class="widget">
                <div class="widget-title">
                    ORDER INFORMATION
                </div>
                <div class="padded section">
                    <table class="table table-condensed">
                        <tr>
                            <th>REQUEST ID</th><td> <?php echo odbc_result($rs, "ord_season") . odbc_result($rs, "ord_season_year") . "/" . odbc_result($rs, "order_id") . "/" . odbc_result($rs, "order_id"); ?> </td>
                        </tr>
                        <tr>
                            <th>Order ID</th><td><input type="hidden" name="order_id" value="<?php echo odbc_result($rs, "order_id"); ?>"> <?php echo odbc_result($rs, "order_id"); ?> </td>
                        </tr>
                        <tr>
                            <th>SHOP ORDER NO.</th><td> <?php echo odbc_result($rs, "shop_order_no"); ?> </td>
                        </tr>
                        <tr>
                            <th>CUSTOMER</th><td> <?php echo odbc_result($rs, "apex_code"); ?> </td>
                        </tr>
                        <tr>
                            <th>CD Date</th><td> <?php echo date("Y-m-d", strtotime(odbc_result($rs, "cd_date"))); ?> </td>
                        </tr>
                        <tr>
                            <th>PD Date</th><td> <?php if (odbc_result($rs, "pd_date") <> "") echo date("Y-m-d", strtotime(odbc_result($rs, "pd_date"))); ?> </td>
                        </tr>
                        <tr>
                            <th>ABCDE</th><td> <?php echo $abcde; ?> </td>
                        </tr>
                        <tr>
                            <th>Status</th><td> <?php echo $date_in_hend; ?> </td>
                        </tr>
                        <tr>
                            <th>ARTICLE</td><td> <?php echo odbc_result($rs, "apex_sales_part"); ?> </td>
                        </tr>
                        <tr>
                            <th>LAST</td><td> <?php echo odbc_result($rs, "last"); ?> </td>
                        </tr>
                        <tr>
                            <th>SOCKS</td><td> <?php echo odbc_result($rs, "socks"); ?> </td>
                        </tr>
                        <tr>
                            <th>OUTSOLE</td><td> <?php echo odbc_result($rs, "outsole_article"); ?> </td>
                        </tr>
                        <tr>
                            <th>LINING</th><td> <?php echo odbc_result($rs, "lining"); ?> </td>
                        </tr>
                        <tr>
                            <th>LINING 2</th><td> <?php echo odbc_result($rs, "lining2"); ?> </td>
                        </tr>

                        <tr>
                            <th colspan=2 text-align="center">UPPER MATERIAL</th>
                        </tr>

                        <tr>
                            <td><span class="badge">1</span></td>
                            <td> <?php echo odbc_result($rs, "upper_leather_1"); ?> </td>
                        </tr>

                        <tr>
                            <td><span class="badge">2</span></td>
                            <td> <?php echo odbc_result($rs, "upper_leather_2"); ?> </td>
                        </tr>

                        <tr>
                            <td><span class="badge">3</span></td>
                            <td> <?php echo odbc_result($rs, "upper_leather_3"); ?> </td>
                        </tr>

                        <tr>
                            <td><span class="badge">4</span></td>
                            <td> <?php echo odbc_result($rs, "upper_leather_4"); ?> </td>
                        </tr>
                        <tr>
                            <td><span class="badge">5</span></td>
                            <td> <?php echo odbc_result($rs, "upper_leather_5"); ?> </td>
                        </tr>

                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="widget">
                <div class="widget-title">
                </div>
                <div class="padded">


                    <span id="load"></span>
                    <div role="tabpanel">
                        <ul class="nav nav-tabs" role="tablist">

    <?php
    $sql = "SELECT a.SECTION ,b.code from
								dbo.tbl_part_material a
								left join
								tbl_element_section b
								on a.SECTION=b.element_section
								group by a.SECTION,b.code
								order by b.code";

    $rs = odbc_exec($conn_db, $sql);
    $i = 0;
    if (!$rs) {
        exit("Error in SQL" . $rs);
    }
    $section_array = array();
    while (odbc_fetch_row($rs)) {
        $i++;
        $cls = '';
        if ($i == 1) {
            $cls = "class='active'";
        }
        $section = trim(odbc_result($rs, "SECTION"));

        echo '<li ' . $cls . '><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
        $section_array[] = mb_strtoupper($section);
    }
    ?>

                        </ul>


                        <div class="tab-content">

                            <!-- for dynamic tab sheet-->
    <?php
    $j = 0;
    foreach ($section_array as $key => $sec) {
        $j++;
        $act = '';
        if ($j == 1) {
            $act = "in active";
        }
        echo '
							<div role="tabpanel" class="tab-pane fade ' . $act . ' " id="' . $sec . '">
									<div class="row-fluid">
									';

        $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.SUPPLIER
									   FROM 
											(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE , a.SUPPLIER
												FROM  tbl_test_request_material a ,tbl_part_material  b   
												where  b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.sample_req_code='$sample_req_code'
											) AA 
									  WHERE AA.section ='$sec' ORDER BY AA.CODE";


        $rs = odbc_exec($conn_db, $sql);
        if (!$rs) {
            exit("Error in SQL" . $rs);
        }
        $section_array = array();
        $total = odbc_num_rows($rs);
        echo '
												<div class="row my-border">
													<div class="col-xs-1 col-sm-1 " style=" text-align:center">
														<label>Total:' . $total . '</label>
													</div>
													<div class="col-sm-2 " style="text-align:center">
														<label>Element</label>
													</div>
													<div class="col-sm-6 " style="text-align:center">
														<label>Material</label>
													</div>
													<div class="col-sm-2 ">
														<label>SUPPLIER</label>
													</div>
												</div>
													
											<div class="row-fluid section">		
											';

        while (odbc_fetch_row($rs)) {
            $sl = odbc_result($rs, "SL");
            $code = odbc_result($rs, "CODE");
            $element = odbc_result($rs, "ELEMENT");
            $material = odbc_result($rs, "MATERIAL");
            $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
            $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
            $um = odbc_result($rs, "UOM");
            $supplier = odbc_result($rs, "SUPPLIER");
            $quantity = round(odbc_result($rs, "QUANTITY"), 2);
            $element_type = odbc_result($rs, "ELEMENT_TYPE");

            if ($element_type == 'COMMON') {
                $bgcolor = "#645383";
            } else {
                $bgcolor = "#3E3e3e";
            }

            $style = '';
            if (strlen($material) > 0)
                $style = 'style="color:GREEN;"';

            echo '
													<div class="row" style=" border: 1px solid; border-color:gray; border-top:0 ;" >
														
														<div class="col-sm-1 label " style="text-align:right; background-color:' . $bgcolor . ';">
															<input type="hidden" name="element_sl[]" value="' . $sl . '" />
															<label>' . $code . '</label>
															<input type="hidden" name="code' . $sl . '" value="' . $code . '" />
															<input type="hidden" name="section' . $sl . '" value="' . $sec . '" />
															<input type="hidden" name="element' . $sl . '" value="' . $element . '" />
															<input type="hidden" class="hidden_code" id="startingcode_' . $sl . '" value="' . $STARTING_CODE . '">
														</div>
														
														<div class="col-sm-2 label " style="text-align:right; background-color:' . $bgcolor . ';">
															<label>' . $element . '</label>
														</div>
														
														<div class=" col-sm-2">
														' . $material . '

														</div>
														<div class=" col-sm-4">
														' . $MATERIALDESC . '
														</div>
															<div class="col-sm-2">
															' . $supplier . '
														</div>
													</div>'
            ;
        }

        echo "</div>
										</div>";
        echo '</div>';
    }
    echo 'Remarks: ' . $materialRemarks;
    echo '</div></div>';


    exit;
}
?>
