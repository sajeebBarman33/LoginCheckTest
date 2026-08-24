
<?php
if (isset($_POST['sample_order_id'])) {
    include('../admin/connection.php');

    $sample_order_id = $_POST['sample_order_id'];

    $sql = "SELECT 
	[sample_order_id]
      ,[sample_order_no]
      ,[cust_code]
      ,[cust_name]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[pair]
      ,[size]
      ,[sock_label]
      ,[sock_design]
      ,[request_date]
      ,[delivery_date]
      ,[pd]
      ,[dispatch_date]
      ,[sample_status]
      ,[approval]
      ,[agent_responsable]
      ,[remarks]
      ,[picture]
      ,[valid]
      ,[user_name]
      ,[entry_date]
      ,[update_date]
      ,[sample_type]
      ,[awb_no]
      ,[approved_date]
      ,[remarks2]
      ,[remarks3]
      ,[awb_no2]
      ,[sample_cat]
      ,[sample_cat_status]
      ,[sample_cat_status_date]
      ,[pd_sl_no]
      ,[BOM_no]
      ,[bom_status]
	  ,[season]
	  ,[season_year]
	  ,[release_status]
   FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

    $rs = odbc_exec($conn_db, $sql);

    while (odbc_fetch_row($rs)) {

        $sample_order_id = odbc_result($rs, "sample_order_id");
        $sample_order_no = odbc_result($rs, "sample_order_no");
        $cust_code = odbc_result($rs, "cust_code");
        $cust_name = odbc_result($rs, "cust_name");
        $apex_sales_part = odbc_result($rs, "apex_sales_part");
        $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
        $last = odbc_result($rs, "last");
        $pair = odbc_result($rs, "pair");
        $size = odbc_result($rs, "size");
        $sock_label = odbc_result($rs, "sock_label");
        $sock_design = odbc_result($rs, "sock_design");
        $request_date = date("Y-m-d", strtotime(odbc_result($rs, "request_date")));
        if ($request_date == '1970-01-01') {
            $request_date = '';
        }

        $delivery_date = date("Y-m-d", strtotime(odbc_result($rs, "delivery_date")));
        if ($delivery_date == '1970-01-01') {
            $delivery_date = '';
        }
        $pd = odbc_result($rs, "pd");

        $dispatch_date = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date")));
        if ($dispatch_date == '1970-01-01') {
            $dispatch_date = '';
        }

        $sample_status = odbc_result($rs, "sample_status");
        $approval = odbc_result($rs, "approval");
        $agent_responsable = odbc_result($rs, "agent_responsable");
        $remarks = odbc_result($rs, "remarks");
        $picture = odbc_result($rs, "picture");
        $valid = odbc_result($rs, "valid");
        $user_name = odbc_result($rs, "user_name");
        $entry_date = odbc_result($rs, "entry_date");
        $update_date = odbc_result($rs, "update_date");
        $sample_type = odbc_result($rs, "sample_type");
        $awb_no = odbc_result($rs, "awb_no");

        $approved_date = date("Y-m-d", strtotime(odbc_result($rs, "approved_date")));
        if ($approved_date == '1970-01-01') {
            $approved_date = '';
        }

        $remarks2 = odbc_result($rs, "remarks2");
        $remarks3 = odbc_result($rs, "remarks3");
        $awb_no2 = odbc_result($rs, "awb_no2");
        $sample_cat = odbc_result($rs, "sample_cat");
        $sample_cat_status = odbc_result($rs, "sample_cat_status");

        $sample_cat_status_date = date("Y-m-d", strtotime(odbc_result($rs, "sample_cat_status_date")));
        if ($sample_cat_status_date == '1970-01-01') {
            $sample_cat_status_date = '';
        }

        $pd_sl_no = odbc_result($rs, "pd_sl_no");
        $BOM_no = odbc_result($rs, "BOM_no");
        $bom_status = odbc_result($rs, "bom_status");
        $release_status = odbc_result($rs, "release_status");

        $season = odbc_result($rs, "season");
        $season_year = odbc_result($rs, "season_year");

        $season.=$season_year;
    }

    $readonly = "readonly";
    ?>


    <div class="row-fluid">
        <div class="col-sm-4">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <STRONG>Sample : <?php echo $sample_order_id; ?>  </STRONG>
                    <span class="pull-right">

                        Status :<?php echo $release_status; ?>
                        <input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
                    </span>

                </div>
                <div class="panel-body">
                    <div >BOM : <?php echo $BOM_no; ?>
                        <span class="pull-right">SEASON : <?php echo $season; ?>
                    </div>
                    <div class="row-fluid">

                        <div class="col-sm-12">
                            <div class="thumbnail">
                                <table>
                                    <tr>
                                        <td><span class="label label-primary">Sample Order No. </span></td>
                                        <td><?php echo $sample_order_no; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Order Type</span></td>
                                        <td><?php echo $sample_type; ?></td>
                                    </tr>
                                    <tr>
                                        <td>	
                                            <span class="label label-primary">No of Pair</span>
                                        </td>
                                        <td><?php echo $pair; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Size</span></td>
                                        <td><?php echo $size; ?></td>
                                    </tr>

                                    <tr>
                                        <td><span class="label label-primary">Sock Label</span></td>
                                        <td><?php echo $sock_label; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Sock Design</span></td>
                                        <td><?php echo $sock_design; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Request Date</span></td>
                                        <td><?php echo $request_date; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Delivery Date</span></td>
                                        <td><?php echo $delivery_date; ?></td>
                                    </tr>

                                </table>
                            </div>
                        </div>

                        <div class="col-sm-12 ">
                            <div class="thumbnail">
                                <table>
                                    <tr>
                                        <td><span class="label label-primary">AWB No</span></td>
                                        <td><?php echo $awb_no; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Dispatch Date</span></td>
                                        <td><?php echo $dispatch_date; ?></td>
                                    </tr>

                                    <tr>
                                        <td><span class="label label-primary">More AWB No(If any)</span></td>
                                        <td><?php echo $awb_no2; ?></td>
                                    </tr>

                                    <tr>
                                        <td><span class="label label-primary">PD</span></td>
                                        <td><?php echo $pd; ?></td>

                                    <tr>
                                        <td><span class="label label-primary">Sample Status</span></td>	
                                        <td><?php echo $sample_status; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Approval</span></td>	
                                        <td><?php echo $approval; ?></td>
                                    </tr>
                                    <tr>
                                        <td><span class="label label-primary">Approved Date</span></td>
                                        <td><?php echo $approved_date; ?></td>
                                    </tr>

                                    <tr>
                                        <td> <span class="label label-primary">Agent Name</span></td>
                                        <td><?php echo $agent_responsable; ?></td>
                                    </tr>

                                    <tr>
                                        <td> <span class="label label-warning">PD Serial No</span></td>
                                        <td><?php echo $pd_sl_no; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="thumbnail">
                                <table>
                                    <tr>
                                        <td><span class="label label-primary"> Sample Category </span></td>
                                        <td><?php echo $sample_cat; ?></td>
                                    </tr>
                                    <tr>									 
                                        <td><span class="label label-primary"> Status</span></td>
                                        <td>	<?php echo $sample_cat_status; ?></td>
                                    </tr>

                                    <tr>
                                        <td><span class="label label-primary"> Status Date</span></td>
                                        <td><?php echo $sample_cat_status_date; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-sm-2 col-md-12">
                            <div class="thumbnail">

                                <span class="label label-primary"> Remarks</span>
    <?php echo $remarks ?>

                                <span class="label label-primary"> Remarks2</span>
    <?php echo $remarks2 ?>									
                                <span class="label label-primary"> Remarks3</span>
                                <?php echo $remarks3 ?>

                            </div>
                        </div>
                    </div>

                </div>
            </div><!---panel-->
        </div><!---col-sm-4-->

        <div class="col-sm-8">
            <div class="panel panel-info">

    <?php
    $bom_no = $BOM_no;

    /* table select for change */
    $condition = '';
    if ($bom_status == 'copied') {
        $bom_table = 'tbl_BOM_SAMPLE_TMP';
        echo '<input type="hidden" name="bom_status" value=' . $bom_status . '">';
        $condition = "and a.sample_order_id=$sample_order_id";
    } else {
        $bom_table = 'tbl_BOM';
        echo '<input type="hidden" name="bom_status" value="">';
    }
    $sql = "select top 1 a.* from
			$bom_table a
			WHERE a.BOM_NO='$bom_no'  $condition";

    $rs = odbc_exec($conn_db, $sql);
    if (!$rs) {
        exit("Error in SQL" . $rs);
    }
    while (odbc_fetch_row($rs)) {
        $BOM_NO = odbc_result($rs, "BOM_NO");
        $APEX_SALES_PART = odbc_result($rs, "APEX_SALES_PART");
        $LAST = odbc_result($rs, "LAST");
        $REVISION = odbc_result($rs, "REVISION");
        $ALTERNATIVENO = odbc_result($rs, "ALTERNATIVENO");
        $bom_group = odbc_result($rs, "bom_group");
    }
    ?>

                <div class="row-fluid">	
                    <div class="col-sm-12">
                        <div class="widget">
                            <div class="widget-title">
                                <div class="row">
                                    <div class="col-sm-10">
                                        <strong>ARTICLE : </strong><?php echo $APEX_SALES_PART; ?>

                                        <strong>LAST : </strong>
                                            <?php echo $LAST; ?>
                                        <strong>RIVISION : </strong>
                                        <?php echo $REVISION; ?>
                                        <strong>ALTERNATIVE :</strong>
                                        <?php echo $ALTERNATIVENO; ?>
                                        <strong>GROUP :</strong>
                                        <?php echo $bom_group; ?>


                                    </div>

                                </div>
                            </div>
                            <div class="padded">
                                <span id="load"></span>

                                <div role="tabpanel">
                                    <ul class="nav nav-tabs" role="tablist">

    <?php
    $sql = "SELECT * from tbl_element_section
								order by code";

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
        $section = trim(odbc_result($rs, "ELEMENT_SECTION"));

        echo '<li ' . $cls . '><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
        $section_array[] = mb_strtoupper($section);
    }
    echo '<li><a href="#images" data-toggle="tab" >IMAGES</a></li>';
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

                                            $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.position, AA.finish_type, AA.stmapa_code
									   FROM 
											(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, round(a.QUANTITY,2) QUANTITY, a.UOM, a.postion, a.finish_type, a.stampa_code 
												FROM tbl_element  b   
												 JOIN $bom_table a 
												ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no' $condition
											) AA 
									  WHERE AA.section ='$sec' ORDER BY AA.CODE";



                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }
                                            $section_array = array();
                                            $total = odbc_num_rows($rs);
                                            ?>
										<table class="table table-bordered table-hover table-condensed">
											<thead>
												<tr>
													<th>Total:<?php echo $total;?></th>
													<th>Element</th>
													<th>Material</th>
													<th>Material Details</th>
                                                                                                        <th>Position</th>
                                                                                                        <th>Finish Type</th>
                                                                                                        <th>Stmapa Code</th>
													<th>Quantity</th>
													<th>UOM</th>
												</tr>
											</thead>
											<tbody class="row-fluid section">
										<?php

                                            while (odbc_fetch_row($rs)) {
                                                $sl = odbc_result($rs, "SL");
                                                $code = odbc_result($rs, "CODE");
                                                $element = odbc_result($rs, "ELEMENT");
                                                $material = odbc_result($rs, "MATERIAL");
                                                $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                
                                                $position=odbc_result($rs,"position");
                                                $finish_type=odbc_result($rs,"finish_type");
                                                $stmapa_code=odbc_result($rs,"stmapa_code");
                                                
                                                $um = odbc_result($rs, "UOM");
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

                                                ?>
                                                                                            
                                                                                            <tr style="border:1px solid gray; padding:5px; ">
                                                                                    <td style="background-color:#CDCDCD;">
                                                                                        <span id="arrow_<?php echo $code; ?>"><?php echo $code; ?>
                                                                                            <input type="hidden" name="element_sl[]" value="<?php echo $sl; ?>" />
                                                                                    </td>
                                                                                    <td style="background-color:#CDCDCD;">
                                                                                        <input type="hidden" name="code<?php echo $sl; ?>" value="<?php echo $code; ?>" />
                                                                                        <input type="hidden" name="section<?php echo $sl; ?>" value="<?php echo $sec; ?>" />
                                                                                        <input type="hidden" name="element<?php echo $sl; ?>" value="<?php echo $element; ?>" />
                                                                                        <input type="hidden" class="hidden_code" id="startingcode_<?php echo $sl; ?>" value="<?php echo $STARTING_CODE; ?>"/>
                                                                                        <?php echo $element; ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text"  class="material form-control clr" id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class=" MATERIALDESC form-control clr" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>"  disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control position clr" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"  disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control finish_type clr" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>"  disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control stampa_code clr" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"  disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control input-mini clr" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $quantity; ?>" onkeypress="return isNumberKey(event)"   disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control input-mini clr"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  value="<?php echo $um; ?>"   disabled="disabled"/>
                                                                                    </td>
                                                                                </tr>
                                                                                            <?php
                                                echo '
												
												<tr>
													<td style="text-align:right;"><input type="hidden" name="element_sl[]" value="' . $sl . '" />
															' . $code . '
															<input type="hidden" name="code' . $sl . '" value="' . $code . '" />
															<input type="hidden" name="section' . $sl . '" value="' . $sec . '" />
															<input type="hidden" name="element' . $sl . '" value="' . $element . '" />
													</td>
													
													<td style="text-align:right; ">' . $element . '</td>
													<td>' . $material . '</td>
													<td>' . $MATERIALDESC . '</td>
                                                                                                            <td>'.$position.'</td>
                                                                                                            <td>'.$finish_type.'</td>
                                                                                                            <td>'.$stampa_code.'</td>
													<td>' . $quantity . '</td>
													<td>' . $um . '</td>
												</tr>' ;
                                            }

                                            echo '</tbody>
							</table>
							</div>
							</div>
						';
                                        }
                                        ?>
                                        <!-- for dynamic tab sheet-->

                                        <div role="tabpanel" class="tab-pane fade" id="images">

                                            <div class="row-fluid">

                                                <div class="col-sm-12">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            Upload Image
                                                        </div>
                                                        <div class="padded">
    <?php
    $sql = " SELECT [bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id] FROM [tbl_bom_img_path] WHERE BOM_NO='$bom_no' order by sl";

    $rs = odbc_exec($conn_db, $sql);
    if (!$rs) {
        exit("Error in SQL" . $rs);
    }

    while (odbc_fetch_row($rs)) {
        $field_name = trim(odbc_result($rs, 'field_name'));
        $file_name = trim(odbc_result($rs, 'file_name'));
        $file_path = trim(odbc_result($rs, 'file_path'));
        if ($file_path == '') {
            $file_path = '#';
        }
        ?>
                                                                <h3><?php echo $field_name; ?> :</h3><input type='file' name="<?php echo strtolower($field_name); ?>_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, '<?php echo $field_name; ?>_img');" />
                                                                <br/><input type="checkbox" name="chk_<?php echo $field_name; ?>" <?php if (strlen($file_name) < 1) echo "checked='checked'"; ?>/> Check for Remove Image
                                                                <img id="<?php echo $field_name; ?>_img" src="<?php echo '../' . $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />


                                                                <?php
                                                            }
                                                            ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
    <?php }
?>