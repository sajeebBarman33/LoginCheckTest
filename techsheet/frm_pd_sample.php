
<?php
/* 
function sample_list_for_update_pd() {

    ECHO '<div id="sample_info_edit" style="display:none">';

    include('admin/connection.php');
    $query = "SELECT * FROM [tbl_released_sample_info]   where release_status='RELEASED'";

    $rs = odbc_exec($conn_db, $query);
    echo '<div class="row-fluid">';
    echo '<div class="widget">';
    echo '<table class="table table-condensed table-datatable" id="datatable-1">
			<thead>
				<tr>
					<td>SAMPLE ID</td>
					<td>SEASON</td>
					<td>SAMPLE ORDER NO</td>
					<td>PD SERIAL NO</td>
					<td>BOM NO</td>
					<td>ARTICLE</td>
					<td>LAST</td>
					<td>ACTION</td>
				</tr>
			</thead>
		  <tbdoy>
		  ';
    while (odbc_fetch_row($rs)) {
        echo '
			<tr>
				<td><a target="_blank" href="mmain.php?m=s_TS&id=' . odbc_result($rs, "sample_order_id") . '">' . odbc_result($rs, "sample_order_id") . '</a></td>
				<td>' . odbc_result($rs, "season") . odbc_result($rs, "season_year") . '</td>
				<td>' . odbc_result($rs, "sample_order_no") . '</td>
				<td>' . odbc_result($rs, "pd_sl_no") . '</td>
				<td>' . odbc_result($rs, "BOM_NO") . '</td>
				<td>' . odbc_result($rs, "apex_sales_part") . '</td>
				<td>' . odbc_result($rs, "last") . '</td>
				<td>
					<form method="POST" name="sample_info_edit" action="techsheet.php">
						<input type="hidden" name="sql" value="pd_sample_info_edit"/>
						<input type="hidden" name="sample_order_id" value="' . odbc_result($rs, "sample_order_id") . '">
						<input type="hidden" name="BOM_no" value="' . odbc_result($rs, "BOM_NO") . '">
						<button type="submit" class="btn btn-small"><i class="fa fa-edit"></i></button>
					</form></td>
			</tr>
		';
    }
    echo '</tbody>
		</table>';

    echo '</div>
		</div>
		</div>
	';
    ?>

    <script>
        $(function () {
            $("#sample_info_edit").dialog({
                height: "auto",
                width: "auto",
                modal: true,
                title: "PENDING SAMPLE LIST",
                position: "top"
            });
        });
    </SCRIPT>
    <?php
} */


function sample_list_for_update_pd() {

    ECHO '<div id="sample_info_edit" style="display:none">';
    
    $user_area=$_SESSION['SESS_AREA'];
	
	/**
	Conditon Close 
	
    if($user_area=='OM'){
        $group="'GROUP 1','GROUP 2'";
    }elseif ($user_area=='PD') {
           $group="'GROUP 2','GROUP 3','GROUP 1',''";
    }
	else{
		   $group="'GROUP 2','GROUP 3','GROUP 1',''";
	}
	*/
	$group="'GROUP 2','GROUP 3','GROUP 1',''";

    include('admin/connection.php');
   // $query = "SELECT * FROM [tbl_released_sample_info]   where release_status='RELEASED'";

    $query="SELECT a.[sample_order_id]
      , a.[sample_order_no]
      , a.[cust_code]
      , a.[cust_name]
      , a.[apex_sales_part]
      , a.[old_apex_aritcle]
      , a.[last]
      , a.[pair]
      , a.[size]
      , a.[sock_label]
      , a.[sock_design]
      , a.[request_date]
      , a.[delivery_date]
      , a.[pd]
      , a.[dispatch_date]
      , a.[sample_status]
      , a.[approval]
      , a.[agent_responsable]
      , a.[remarks]
      , a.[picture]
      , a.[valid]
      , a.[user_name]
      , a.[entry_date]
      , a.[update_date]
      , a.[sample_type]
      , a.[awb_no]
      , a.[approved_date]
      , a.[remarks2]
      , a.[remarks3]
      , a.[awb_no2]
      , a.[sample_cat]
      , a.[sample_cat_status]
      , a.[sample_cat_status_date]
      , a.[pd_sl_no]
      , a.[BOM_no]
      , a.[bom_status]
      , a.[release_status]
      , a.[season]
      , a.[season_year]
      , a.[article_order_type]
      , b.bom_group
  FROM [tbl_released_sample_info] a
  left outer join
  tbl_bom_master b on a.BOM_no=b.bom_no
  where a.release_status='RELEASED' and b.bom_group in($group)";



    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'PENDING SAMPLE LIST';
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;

    
    $rs = odbc_exec($conn_db, $query);
    echo '<div class="row-fluid">';
    echo '<div class="widget">';
     ?>
    <a href="write_excel.php" id="excel" class="btn btn-mini btn-primary" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
    <?php

    echo '<table class="table table-condensed table-datatable" id="datatable-1">
			<thead>
				<tr>
					<td>SAMPLE ID</td>
					<td>SEASON</td>
					<td>SAMPLE ORDER NO</td>
					<td>PD SERIAL NO</td>
					<td>BOM NO</td>
					<td>ARTICLE</td>
					<td>LAST</td>
					<td>ACTION</td>
				</tr>
			</thead>
		  <tbdoy>
		  ';
    while (odbc_fetch_row($rs)) {
        echo '
			<tr>
				<td><a target="_blank" href="mmain.php?m=s_TS&id=' . odbc_result($rs, "sample_order_id") . '">' . odbc_result($rs, "sample_order_id") . '</a></td>
				<td>' . odbc_result($rs, "season") . odbc_result($rs, "season_year") . '</td>
				<td>' . odbc_result($rs, "sample_order_no") . '</td>
				<td>' . odbc_result($rs, "pd_sl_no") . '</td>
				<td>' . odbc_result($rs, "BOM_NO") . '</td>
				<td>' . odbc_result($rs, "apex_sales_part") . '</td>
				<td>' . odbc_result($rs, "last") . '</td>
				<td>
					<form method="POST" name="sample_info_edit" action="techsheet.php">
						<input type="hidden" name="sql" value="pd_sample_info_edit"/>
						<input type="hidden" name="sample_order_id" value="' . odbc_result($rs, "sample_order_id") . '">
						<input type="hidden" name="BOM_no" value="' . odbc_result($rs, "BOM_NO") . '">
						<button type="submit" class="btn btn-small"><i class="fa fa-edit"></i></button>
					</form></td>
			</tr>
		';
    }
    echo '</tbody>
		</table>';

    echo '</div>
		</div>
		</div>
	';
    ?>

    <script>
        $(function () {
            $("#sample_info_edit").dialog({
                height: "auto",
                width: "auto",
                modal: true,
                title: "PENDING SAMPLE LIST",
                position: "top"
            });
        });
    </SCRIPT>
    <?php
}


function pd_sample_update_form() {
    ?>
    <!---BOM Search with material-->

    <div id="bom_search_form" style="display:none">

        <div class="row-fluid">

            <div class="col-sm-12" style=" vertical-align: middle;">

                <div class="widget">
                    <form id="bom_search_form_submit">

                        <input type="hidden" name="token" value="bom_search_form_submit">

                        <div class="padded">


                            <table>
                                <tr>
                                    <td>     <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                    </td>
                                    <td>
                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
                                            <?php
                                            include('admin/connection.php');

                                            $sql = "SELECT apex_sales_part FROM [tbl_BOM] GROUP BY apex_sales_part order by apex_sales_part";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");

                                                echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . '</option>';
                                            }
                                            ?>
                                        </select>

                                    </td>
                                    <td>
                                        <input type="text" id="old_apex_article" name="old_apex_article" class="form-control input-medium" disabled/>
                                    </td>
                                    <td>
                                        <select name="str_revision" class="populate form-control pull-right" id="str_revision" >
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td> 
                                        <label >LAST</label>
                                    </td>
                                    <td> 
                                        <input type="text" name="str_last" class="populate form-control pull-right" id="str_last" />
                                    </td>
                                </tr>

                                <tr>
                                    <td>    
                                        <label ><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
                                    </td>
                                    <td>   
                                        <input name="upper_leather" class="populate form-control pull-right" id="upper_leather" />
                                    </td>
                                </tr>

                                <tr>
                                    <td>    
                                        <label ><input type="checkbox" name="chk_upper_lining" value="chk_upper_lining"/> LINING</label>
                                    </td>
                                    <td>    
                                        <input name="lining" class="populate form-control pull-right" id="lining" />
                                    </td>
                                </tr>

                                <tr>
                                    <td>     <label ><input type="checkbox" name="chk_socks" value="chk_socks"/> SOCKS</label>
                                    </td>
                                    <td>    <input name="socks" class="populate form-control pull-right" id="socks" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>       
                                        <label ><input type="checkbox" name="chk_bom" value="chk_bom"/> BOM NO</label>
                                    </td>
                                    <td>        
                                        <input name="BOM_NO" class="populate form-control pull-right" id="BOM_NO" />
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>	
                </div>
            </div>
        </div>
    </div>

    <!---BOM Search with material END-->

    <div id="win_bom_search_result" style="display:none">

        <div class="row form-group">
            <div class="col-sm-12" style=" vertical-align: middle;">
                <div class="text-center msg" style=" vertical-align: middle;">
                </div>
                <div id="data_bom_search_result" style="height: 400px; width:100%; overflow: scroll; "></div>

            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['sample_order_id'])) {

        $sample_order_id = $_POST['sample_order_id'];

        $sql = "SELECT *  FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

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
			
			$group_no= odbc_result($rs, "group_no");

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

             $dispatch_date2 = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date2")));
            if ($dispatch_date2 == '1970-01-01') {
                $dispatch_date2 = '';
            }

            $awb_no3 = odbc_result($rs, "awb_no3");

             $dispatch_date3 = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date3")));
            if ($dispatch_date3 == '1970-01-01') {
                $dispatch_date3 = '';
            }
           



            $sample_cat = odbc_result($rs, "sample_cat");
            $sample_cat_status = odbc_result($rs, "sample_cat_status");
            $sample_cat_status_date = date("Y-m-d", strtotime(odbc_result($rs, "sample_cat_status_date")));
            if ($sample_cat_status_date == '1970-01-01') {
                $sample_cat_status_date = '';
            }
            $pd_sl_no = odbc_result($rs, "pd_sl_no");
            $article_order_type = odbc_result($rs, "article_order_type");

            $BOM_no = odbc_result($rs, "BOM_no");
            $bom_status = odbc_result($rs, "bom_status");
            $release_status = odbc_result($rs, "release_status");
            $season = odbc_result($rs, "season");
            $season_year = odbc_result($rs, "season_year");
        }
    }
    ?>

    <form method="POST" name="pd_sample_info_update_submit" action="techsheet.php" enctype="multipart/form-data" >
        <input type="hidden" name="sql" value="pd_sample_info_update_submit">
        <input type="hidden" name="action" value="Update">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

        <div class="sidebar">
            <ul>				
                <li>
                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                </li>
                <li>
                    <a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
                </li>
                <li>
                    <a><button class="btn-link"><span><i class="fa fa-save fa-2x text-center"></i></span> </button></a>
                </li>
                <li style="text-align:center;">
                    <a class="mdl_material_add" title="Add New MDL Code"><i class="fa fa-plus fa-2x"></i></a>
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
                    <div class="col-sm-4" id="sample_info" >
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <STRONG> Sample Update Form </STRONG>
                                <span class="pull-right">
                                    Sample :<?php echo $sample_order_id; ?>
                                    <input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
                                </span>
                                <input type="hidden" name="bom_status" value="<?php echo $bom_status; ?>">

                            </div>
                            <div class="panel-body">
                                BOM :<input type="text" name="BOM_ID" class="input-mini" readonly required="required" id="BOM_ID" value="<?php echo $BOM_no; ?>" />
                                <div class="pull-right">		
                                    SEASON : 
                                    <select class="input-mini" name="season" required>
                                        <option <?php if ($season == '') echo "selected"; ?>></option>
                                        <option value="SS" <?php if ($season == 'SS') echo "selected"; ?>>SS</option>
                                        <option value="AW" <?php if ($season == 'AW') echo "selected"; ?>>AW</option>
                                    </select>
                                    <select class="input-mini" name="season_year" required>
                                        <option <?php if ($season_year == '') echo "selected"; ?>></option>
                                        <?php
                                        $i = date("y") - 5;
                                        $j = date("y") + 5;
                                        for ($i; $i < ($j); $i++) {
                                            echo '<option value="' . $i . '"' . ($season_year == $i ? "selected" : "") . '>' . $i . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <input type="checkbox" name="chk_complete" id="chk_complete" value="COMPLETE"> Complete
                                </div>
                                <div class="row-fluid">

                                    <div class="col-sm-12">
									
									
									<div class="form-control">
													<span class="label label-primary">GROUP</span>
																
													<select  name="group_no" class="input-medium" id="group_no">
																		<option></option>
																		<option value="GROUP 1" <?php if ($group_no == 'GROUP 1') echo "Selected"; ?>>GROUP 1</option>
																		<option value="GROUP 2" <?php if ($group_no == 'GROUP 2') echo "Selected"; ?>>GROUP 2</option>
																		<option value="GROUP 3" <?php if ($group_no == 'GROUP 3') echo "Selected"; ?>>GROUP 3</option>
																	</select>
													</div>
													<br/>
									
                                        <div class="form-control">

                                            <span class="label label-primary">CUSTOMER </span>

                                            <div class="pull-right">
                                                <?php echo $cust_code; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row-fluid">

                                    <div class="col-sm-12">
                                        <div class="thumbnail">
                                            <table>
                                                <tr>
                                                    <td><span class="label label-primary">Sample Order No. </span></td>
                                                    <td><?php echo $sample_order_no; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><span class="label label-primary">Order Type</span></td>
                                                    <td>
                                                        <?php echo $sample_type; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>	
                                                        <span class="label label-primary">No of Pair</span>
                                                    </td>
                                                    <td>
                                                        <?php echo $pair; ?>

                                                </tr>
                                                <tr>
                                                    <td>
                                                        <span class="label label-primary">Size</span>
                                                    </td>
                                                    <td>
                                                        <?php echo $size; ?>

                                                    </td>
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
                                                    <td><span class="label label-primary">AWB No2</span></td>
                                                    <td><?php echo $awb_no2; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="label label-primary">Dispatch Date2</span></td>
                                                    <td><?php echo $dispatch_date2; ?></td>
                                                </tr>

                                                <tr>
                                                    <td><span class="label label-primary">AWB No 3</span></td>
                                                    <td><?php echo $awb_no3; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="label label-primary">Dispatch Date 3</span></td>
                                                    <td><?php echo $dispatch_date3; ?></td>
                                                </tr>

                                                
                                               <!--  <tr>
                                                    <td><span class="label label-primary">More AWB No(If any)</span></td>
                                                    <td><?php echo $awb_no2; ?></td>
                                                </tr> -->

                                                <tr>
                                                    <td><span class="label label-primary">PD</span></td>
                                                    <td>
                                                        <?php echo $pd; ?>
                                                    </td>

                                                <tr>
                                                    <td><span class="label label-primary">Sample Status</span></td>	
                                                    <td>
                                                        <?php echo $sample_status; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><span class="label label-primary">Approval</span></td>	
                                                    <td>
                                                        <?php echo $approval; ?>							

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><span class="label label-primary">Approved Date</span></td>
                                                    <td><?php echo $approved_date; ?></td>
                                                </tr>

                                                <tr>
                                                    <td> <span class="label label-primary">Agent Name</span></td>
                                                    <td> <?php echo $agent_responsable; ?></td>

                                                </tr>

                                                <tr>
                                                    <td> <span class="label label-warning">PD Serial No</span></td>
                                                    <td><?php echo $pd_sl_no; ?></td>
                                                </tr>

                                                <tr>
                                                    <td> <span class="label label-warning">Article Order Type</span></td>
                                                    <td><?php echo $article_order_type; ?></td>

                                                </tr>


                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="thumbnail">
                                            <table>
                                                <tr>
                                                    <td><span class="label label-primary"> Sample Category </span></td>
                                                    <td> <?php echo $sample_cat; ?></td>
                                                </tr>
                                                <tr>									 
                                                    <td><span class="label label-primary"> Status</span></td>
                                                    <td> <?php echo $sample_cat_status; ?></td>

                                                </tr>

                                                <tr>
                                                    <td><span class="label label-primary"> Status Date</span></td>
                                                    <td> <?php echo $sample_cat_status_date; ?></td>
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
<div id="coll" class="btn btn-default btn-mini" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div>
                    <div class="col-sm-8" id="details">
                        <div class="panel panel-info">
                            <div>
                                <?php
                                $bom_no = $BOM_no;

                                /* table select for change */
                                $condition = '';
                                if ($bom_status == 'copied') {
                                    $bom_table = 'tbl_BOM_SAMPLE_TMP';
                                    $image_table = 'tbl_bom_img_path_sample_tmp';
                                    echo '<input type="hidden" name="bom_status" value=' . $bom_status . '">';
                                    $condition = "and a.sample_order_id=$sample_order_id";
                                } else {
                                    $bom_table = 'tbl_BOM';
                                    echo '<input type="hidden" name="bom_status" value="">';
                                    $image_table = 'tbl_bom_img_path';
                                }
//
//                                $sql = "select top 1 a.* from
//                                        $bom_table a
//                                        WHERE a.BOM_NO='$bom_no'  $condition";
//                                
                                $sql = "SELECT a.* FROM tbl_bom_master a WHERE a.BOM_NO='$bom_no'  $condition";

                                $rs = odbc_exec($conn_db, $sql);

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
                                    $sock_knife_no = odbc_result($rs, "sock_knife_no");
                                    $note = odbc_result($rs, "note");
									 $status_of_bom=odbc_result($rs,"status_of_bom");
                                    $status_comment=odbc_result($rs,"status_comment");
                                }
                                ?>
<div class="row-fluid">	
                                    <div class="col-sm-12">
                                        <div class="widget">
                                            
                                            <div class="padded">
                                                <span id="load"></span>

                                                <div role="tabpanel" style="text-align: center;">
                                                    <ul class="nav nav-tabs " role="tablist">
                                                   
                                                     <li><a href="#basic" data-toggle="tab" class="active">Basic</a></li>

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
                                                              //  $cls = "class='active'";
                                                            }
                                                            $section = trim(odbc_result($rs, "ELEMENT_SECTION"));

                                                            echo '<li ' . $cls . '><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
                                                            $section_array[] = mb_strtoupper($section);
                                                        }
                                                        echo '<li><a href="#images" data-toggle="tab" >IMAGES</a></li>';
                                                        ?>
                                                        <li class="pull-right"><input type="checkbox"  name="create_copy" id="edit_bom_for_sample"> EDIT </li>
                                                    </ul>

                                                    <div class="tab-content">

                                                     <div role="tabpanel" class="tab-pane fade in active" id="basic">
                                                            <div class="row-fluid">

                                                                <div class="col-sm-12">
                                                                   
                                                                       
                                                        <strong>ARTICLE : </strong>
                                                        <input type="text"  id="hidden_article" disabled class="input-small clr" name="hidden_article" value="<?php echo $APEX_SALES_PART; ?>" />
                                                        <strong>OLD ARTICLE : </strong>
                                                        <input type="text" id="old_apex_article" name="old_apex_article" class="input-small" disabled/>

                                                        <strong>LAST : </strong>
                                                        <input type="text" readonly id="hidden_last" name="hidden_last" class="input-small" value="<?php echo $LAST; ?>"/>
                                                       
                                                        <strong>REVISION : </strong>
                                                        <input type="text" readonly id="hidden_revision" class="qty" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
                                                        <strong>ALTER :</strong>
                                                        <input type="text" readonly id="hidden_alternation" class="qty" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
                                                        
                                                        </div>
                                                        <div class="col-sm-12 ">
                                                            <table class="table table-bordered">

                                                                <tr>
                                                                    <td style="text-align: right;">
                                                                        <strong>GROUP</strong>:
                                                                    </td>
                                                                    <td>
                                                                    <input type="text" readonly id="bom_group" class="input-small" name="bom_group" value="<?php echo $bom_group; ?>"/>
                                                                    <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" >
                                                                        
                                                                    </td>

                                                                   <td style="text-align: right;">
                                                                     Knife No:
                                                                    </td>
                                                                    <td>
                                                                   <input type="text" disabled="disabled" name="sock_knife_no" class="input-small clr" value="<?php echo $sock_knife_no; ?>"/>
                                                                   </td>
                                                                   </tr>
                                                                   <tr>
                                                                    <td rowspan="2" style="text-align: right;">
                                                                    <strong>STATUS : </strong>
                                                                    </td>
                                                                    <td>
                                                                   <select name="status_of_bom" id="status">
                                                                    <option value="" <?php if($status_of_bom=="") echo "selected"; ?>></option>
                                                                    
                                                                    <option value="Complete"  <?php if($status_of_bom=="Complete") echo "selected"; ?>>Complete</option>
                                                                    
                                                                    <option value="Partially Complete"  <?php if($status_of_bom=="Partially Complete") echo "selected"; ?>>Partially Complete</option>
                                                                    
                                                                    </select>
                                                                   </td>
                                                                   </tr>
                                                                   <tr>
                                                                   <td  colspan="3">
                                                                    <input type="text" name="status_comment" id="status_comment"  value="<?php echo $status_comment; ?>"  placeholder="Comment for Status Partially complete " class="input-big form-control"> 

                                                                   </td>
                                                                   </tr>
                                                                   <tr>
                                                                    <td style="text-align: right;">
                                                                     NOTE:
                                                                    </td>
                                                                    <td colspan="3">
                                                                    <textarea id="note" name="note" disabled="disabled" class="form-control clr" placeholder="Note" rows=5 ><?php echo $note; ?> </textarea>
                                                                 
                                                                   </td>

                                                                </tr>

                                                            </table>
                                                        </div>

                                                      </div>

                                              </div>
                                                       
                                                
                                                        <!-- for dynamic tab sheet-->
                                                        <?php
                                                        $j = 0;
                                                        foreach ($section_array as $key => $sec) {
                                                            $j++;
                                                            $act = '';
                                                            if ($j == 1) {
                                                                $act = "";
                                                            }
                                                            ?>
                                                            <div role="tabpanel" class="tab-pane fade <?php echo $act; ?> " id="<?php echo $sec; ?>">

                                                                <?php
                                                                $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL, AA.STARTING_CODE, AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.position, AA.finish_type, AA.stampa_code, AA.op_no, AA.grade
									   FROM 
											(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, b.STARTING_CODE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM ,a.position, a.finish_type, a.stampa_code, a.op_no, a.grade
												FROM tbl_part_material  b   
												LEFT OUTER JOIN $bom_table a 
												ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no' $condition
											) AA 
									  WHERE AA.section ='$sec' ORDER BY AA.ELEMENT_TYPE DESC,  AA.CODE ASC";

                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }
                                                                $section_array = array();
                                                                $total = odbc_num_rows($rs);
                                                                ?>
                                                                <div class="row-fluid section">
                                                                    <table class="table table-condensed table-hover">
                                                                        <thead>
                                                                            <tr style="border:1px solid gray; padding:5px; ">
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Sl</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Element</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; " colspan="2">Material</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Position</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Finish Type</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Stampa Code</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Quantity</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">UM</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">OP No</th>
                                                                                <th class="text-center"style="border:1px solid gray; padding:3px; ">Grade</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            while (odbc_fetch_row($rs)) {
                                                                                $sl = odbc_result($rs, "SL");
                                                                                $code = odbc_result($rs, "CODE");
                                                                                $element = odbc_result($rs, "ELEMENT");
                                                                                $material = odbc_result($rs, "MATERIAL");
                                                                                $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                                                $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                                                $um = odbc_result($rs, "UOM");
                                                                                $quantity = round(odbc_result($rs, "QUANTITY"),5);
                                                                                $element_type = odbc_result($rs, "ELEMENT_TYPE");
                                                                                $position = odbc_result($rs, "position");
                                                                                $finish_type = odbc_result($rs, "finish_type");
                                                                                $stampa_code = odbc_result($rs, "stampa_code");
                                                                                $op_no = odbc_result($rs, "op_no");
                                                                                $grade = odbc_result($rs, "grade");


                                                                                if ($element_type == 'COMMON') {
                                                                                    $bgcolor = "#645383";
                                                                                } else {
                                                                                    $bgcolor = "#D9F2D9";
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
                                                                                    <td>
                                                                                        <input type="text" class="form-control input-mini clr"  name="op_no<?php echo $sl; ?>"  id="op_no<?php echo $sl; ?>"  value="<?php echo $op_no; ?>"   disabled="disabled"/>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control input-mini clr"  name="grade<?php echo $sl; ?>"  id="grade<?php echo $sl; ?>"  value="<?php echo $grade; ?>"   disabled="disabled"/>
                                                                                    </td>
                                                                                </tr> 
                                                                                <?php
                                                                            }
                                                                            ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <?php
                                                        }
                                                        ?>

                                                        <!-- for dynamic tab sheet-->

                                                        <div role="tabpanel" class="tab-pane fade" id="images">
                                                            <div class="row-fluid">

                                                                <div class="col-sm-12">
                                                                    <div class="widget">
                                                                        <div class="widget-title">
                                                                            Uploaded Image
                                                                        </div>
                                                                        <div class="padded">
                                                                            <?php
                                                                            $cdn = "";
                                                                            if ($image_table == 'tbl_bom_img_path_sample_tmp') {

                                                                                $cdn = "AND sample_order_id='$sample_order_id' ";
                                                                            }
                                                                            $sql = " SELECT [bom_no]
                                                                                ,[field_name]
                                                                                ,[file_name]
                                                                                ,[file_path]
                                                                                ,[entry_date]
                                                                                ,[user_id] FROM $image_table WHERE bom_no='$bom_no' $cdn order by sl";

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
                                                                                <img id="<?php echo $field_name; ?>_img" src="<?php echo $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />


                                                                                <?php
                                                                            }
                                                                            ?>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                    </div><!---panel-->
                                                </div><!---col-sm-4-->

                                                <span class="alert alert-warning"> Remarks for Technical Sheet</span>
                                                <textarea type="text" rows="5" class="form-control" name="ts_remarks" id="ts_remarks" placeholder="This data will be saved when the complete option is checked."></textarea>


                                            </div> <!--table-content-->


                                        </div>


                                    </div><!--main-area-->
                                    </form>
                                    <!--
                                    <script type="text/javascript" src="js/tinymce/tinymce.min.js"></script>
                                    -->
                                    <script type="text/javascript">
                                        /* tinymce.init({
                                         selector: "textarea#ts_remarks",
                                         plugins: [
                                         "advlist autolink lists link image charmap print preview anchor",
                                         "searchreplace visualblocks code fullscreen",
                                         "insertdatetime media table contextmenu paste"
                                         ],
                                         toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
                                         }); */
                                    </script>
                                    <script>

                                        $(document).ready(function () {



                                            if ($('#chk_complete').is(':checked')) {
                                                $('#ts_remarks').attr('required', true);
                                            } else {
                                                $('#ts_remarks').attr('required', false);
                                            }

                                            $('body').on('change', '#chk_complete', function () {
                                                var bom_id = $('#BOM_ID').val();
                                                var hash = "#";
                                                if ($('#chk_complete').is(':checked')) {

                                                    $('#edit_bom_for_sample').attr('checked', true);

                                                    if ($('#edit_bom_for_sample').is(':checked')) {
                                                        $('.clr').removeAttr('disabled', 'disabled');
                                                    } else {
                                                        $('.clr').attr('disabled', 'disabled');
                                                    }

                                                    if (bom_id.indexOf(hash) != -1) {
                                                        alert("You must need to check the edit checkbox.");

                                                    }
                                                }
                                            });


                                            $('body').on('change', '#edit_bom_for_sample', function () {
                                                if ($('#edit_bom_for_sample').is(':checked')) {

                                                    $('#chk_complete').attr('checked', true);

                                                    if (confirm("Are you want to create a duplicate copy on this BOM???") == false) {
                                                        $(this).attr('checked', false);

                                                        return;
                                                    }
                                                } else {
                                                    $('#chk_complete').attr('checked', false);
                                                    if (confirm("Are you want to reload for remove your change???") == true) {
                                                        var bom = $('#BOM_ID').val();
                                                        var hash = "#";
                                                        if (bom.indexOf(hash) != -1) {
                                                            console.log(location);
                                                            location.reload(true);
                                                        } else {
                                                            $.ajax({
                                                                url: 'ajax/ajax_bom_for_sample.php',
                                                                type: 'get',
                                                                data: {BOM_ID: bom},
                                                                beforeSend: function () {
                                                                    $('#details').html('<i class="fa fa-spinner"></i>Reloading....');
                                                                },
                                                                success: function (result) {
                                                                    $('#details').html(result);
                                                                }
                                                            });
                                                        }
                                                        return;
                                                    }


                                                }

                                                // $("#qc_ob_submit").attr('disabled',!$('.chk_qc').is(':checked'));

                                                if ($('#edit_bom_for_sample').is(':checked')) {
                                                    $('.clr').removeAttr('disabled', 'disabled');


                                                } else {
                                                    $('.clr').attr('disabled', 'disabled');


                                                }
                                                /* $('.clr').each(function(){
                                                 
                                                 }); */
                                            });


                                            $('body').on('blur', '#apex_sales_part', function () {
                                                var src = $(this).val();
                                                $("#last").val(src);

                                                $.ajax({
                                                    url: 'ajax.php', //the script to call to get data          
                                                    type: 'POST',
                                                    data: {name: src, chk: "last"}, //you can insert url argumnets here to pass to api.php
                                                    //for example "id=5&parent=6"
                                                    dataType: 'json', //data format      
                                                    success: function (data)          //on recieve of reply
                                                    {
                                                        var x = data.old;           //get name
                                                        var y = data.rtnlast;           //get name
                                                        $("#old_apex_aritcle").val(x);
                                                        $("#last").val(y);
                                                    }

                                                });

                                            });

                                            $('#apex_sales_part').keypress(function (event) {
                                                var x = event.which;
                                                if (x == 32) {

                                                    var v = $(this).val();
                                                    var n = $(this).attr('name');
                                                    var n2 = $('#last').attr('name');
                                                    var v2 = $('#last').val();
                                                    var fid = $(this).attr('id');

                                                    var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                                                    var cri = n + " LIKE '" + v + "%'";
                                                    search_helper(data_src, cri, n, fid);
                                                    $('#search_val').show();
                                                    return false;
                                                }
                                            });

                                            $('#bom_no').keypress(function (event) {
                                                var x = event.which;
                                                if (x == 32) {

                                                    var v = $(this).val();
                                                    var n = $(this).attr('name');
                                                    var n2 = $('#apex_sales_part').attr('name');
                                                    var v2 = $('#apex_sales_part').val();
                                                    var fid = $(this).attr('id');
                                                    var data_src = '<?php echo base64_encode("tbl_BOM"); ?>';

                                                    var cri = n2 + "='" + v2 + "' AND " + n + " LIKE '" + v + "%'";
                                                    search_helper(data_src, cri, n, fid);
                                                    $('#search_val').show();
                                                    return false;
                                                }
                                            });


                                            $('body').on('click', '#bom_search', function () {
                                                $("#bom_search_win").dialog({
                                                    width: 400,
                                                    modal: true,
                                                    title: "Search BOM",
                                                    buttons:
                                                            {
                                                                "Ok": function () {

                                                                    $(this).dialog("close");

                                                                    var bom = $('#bom_no').val();
                                                                    $.ajax({
                                                                        url: 'ajax/ajax_bom.php',
                                                                        type: 'get',
                                                                        data: {BOM_ID: bom},
                                                                        beforeSend: function () {
                                                                            $('#details').html('<i class="fa fa-spinner"></i>Loading....');
                                                                        },
                                                                        success: function (result) {
                                                                            $('#details').html(result);
                                                                            $('#BOM_ID').val(bom);
                                                                        }

                                                                    });

                                                                }, Cancel: function () {

                                                                    $(this).dialog("close");

                                                                }
                                                            }
                                                });
                                            });

                                            var rdo_bom_no = '';
                                            var rdo_alternate = '';
                                            var str_revision = '';
                                            var str_apex_sales_part = '';


                                            /* On radio button click get article and revision Start*/

                                            $('body').on('change', '.rdo_bom_no', function () {

                                                if ($(this).is(':checked')) {
                                                    var radio_id = $(this).attr('id');
                                                    rdo_bom_no = $(this).val();
                                                    var part_id = '#APEX_SALES_PART' + radio_id;

                                                }
                                            });

                                            /* On radio button click get article and revision END*/


                                            $('body').on('click', '#search_BOM', function () {
                                                $("#bom_search_form").dialog({
                                                    height: 400,
                                                    width: 530,
                                                    modal: true,
                                                    title: "Search BOM",
                                                    buttons:
                                                            {
                                                                "Ok": function () {

                                                                    $(this).dialog("close");

                                                                    var formData = $('#bom_search_form_submit');
                                                                    $.ajax({
                                                                        url: "ajax/ajax_bom_search.php",
                                                                        type: "POST",
                                                                        data: formData.serialize(),
                                                                        async: false,
                                                                        beforeSend: function () {
                                                                            $('#win_bom_search_result').dialog({
                                                                                modal: true,
                                                                                width: 900,
                                                                                height: 'auto',
                                                                                title: "Select One from the list.."});

                                                                            $('.msg').fadeIn();
                                                                            $('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');

                                                                        },
                                                                        success: function (data) {
                                                                            $('.msg').fadeOut();

                                                                            $('#win_bom_search_result').dialog({
                                                                                buttons: {
                                                                                    "Ok": function () {

                                                                                        if ($('.rdo_bom_no').is(':checked')) {
                                                                                            var bom = rdo_bom_no;
                                                                                            console.log(bom);
                                                                                            $('.clr').val('');

                                                                                            $.ajax({
                                                                                                url: 'ajax/ajax_bom_for_sample.php',
                                                                                                //url:'ajax/ajax_bom.php',
                                                                                                type: 'get',
                                                                                                data: {BOM_ID: bom},
                                                                                                beforeSend: function () {
                                                                                                    $('#details').html('<i class="fa fa-spinner"></i>Loading....');
                                                                                                },
                                                                                                success: function (result) {
                                                                                                    $('#details').html(result);
                                                                                                    $('#BOM_ID').val(bom);
                                                                                                }

                                                                                            });

                                                                                            $(this).dialog("close");
                                                                                        } else {
                                                                                            alert("Please any one combination first..");
                                                                                        }
                                                                                    },
                                                                                    "Back": function () {
                                                                                        $("#bom_search_form").dialog("open");

                                                                                        $(this).dialog("close");

                                                                                    }
                                                                                }
                                                                            });
                                                                            $('#data_bom_search_result').html(data);

                                                                        },
                                                                        error: function () {
                                                                            $('.msg').html("data loading error");
                                                                        }
                                                                    });

                                                                }, Cancel: function () {

                                                                    $(this).dialog("close");

                                                                }
                                                            }
                                                });
                                            });

                                        });
                                    </script>

                                    <?php
                                }

                                function pd_sample_info_update_submit_old() {

                                    include('admin/connection.php');

                                    $user_id = $_SESSION['SESS_MEMBER_ID'];

                                    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                        $msg = "Form Already Submitted ";
                                        message($msg);
                                        return false;
                                    endif;

                                    $_SESSION['prevFormID'] = $_POST['user_from_id'];

                                    $action = $_POST['action'];

                                    $Return = odbc_autocommit($conn_db, FALSE);

                                    $customer = array();
                                    if (isset($action) == true && $action == 'Update') {

                                        $BOM_no = clean($_POST['BOM_ID']);
                                        $BOM_NO = clean($_POST['BOM_ID']);

                                        $sample_order_id = clean($_POST['sample_order_id']);
                                        //	$sample_order_no=clean($_POST['sample_order_no']);
                                        //	$sample_type=clean($_POST['sample_type']);

                                        $season = clean($_POST['season']);
                                        $season_year = clean($_POST['season_year']);

                                        $apex_sales_part = clean($_POST['hidden_article']);
                                        $old_apex_aritcle = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "[old_apex_article]");
                                        $last = clean($_POST['hidden_last']);

                                        $user_name = $_SESSION["SESS_MEMBER_ID"];
                                        $entry_date = date('Y-m-d');
                                        $update_date = date('Y-m-d H:i:s');

                                        /* If material Change then create a bom  */

                                        $ref_no = '';
                                        $bom_status = '';
                                        $release_status = '';

                                        if ($_SESSION['SESS_AREA'] == 'PD') {
                                            $release_status = 'RELEASED';
                                        } else {
                                            $release_status = 'PLANNED';
                                        }


                                        $BOM_no = clean($_POST['BOM_ID']);

                                        $bom_status = $_POST['bom_status'];

                                        $user_name = $_SESSION["SESS_MEMBER_ID"];
                                        $entry_date = date('Y-m-d');
                                        $update_date = date('Y-m-d H:i:s');

                                        /* If material Change then create a bom  */

                                        $ref_no = '';

                                        if (strpos($BOM_no, '#') == false) {
                                            $ref_no = '';
                                            $bom_status = '';

                                            $del_sql = "DELETE FROM tbl_BOM_SAMPLE_TMP WHERE sample_order_id= $sample_order_id";
                                            odbc_exec($conn_db, $del_sql);
                                            $bom_status = '';

                                            $BOM_NO = $BOM_no;
                                        }


//                                        if (isset($_POST['create_copy'])) {
//
//                                            //$ref_no=$BOM_no;
//
//                                            if (strpos($BOM_no, '#') == false) {
//                                                $ref_no = $BOM_no;
//
//                                                $BOM_no = $BOM_no . "#";
//                                            }
//
//                                            $bom_status = 'copied';
//                                            $BOM_NO = $BOM_no;
//
//                                            $del_sql = "DELETE FROM tbl_BOM_SAMPLE_TMP WHERE sample_order_id= $sample_order_id";
//
//                                            odbc_exec($conn_db, $del_sql);
//
//                                            $element_sl = $_POST['element_sl'];
//                                            $article = $_POST['hidden_article'];
//                                            $last = $_POST['hidden_last'];
//                                            $revision = $_POST['hidden_revision'];
//                                            $alternate = $_POST['hidden_alternation'];
//                                            $bom_group = $_POST['bom_group'];
//
//                                            $bom_group = $_POST['bom_group'];
//
//                                            $entry_date = date('Y-m-d');
//                                            $value = '';
//                                            foreach ($element_sl as $key => $sl) {
//
//                                                $element = $_POST['element' . $sl];
//                                                $section = $_POST['section' . $sl];
//                                                $code = $_POST['code' . $sl];
//                                                $material = $_POST['material' . $sl];
//                                                $MATERIALDESC = $_POST['MATERIALDESC' . $sl];
//
//                                                $position = $_POST['position' . $sl];
//                                                $finish_type = $_POST['finish_type' . $sl];
//                                                $stampa_code = $_POST['stampa_code' . $sl];
//
//                                                $quantity = $_POST['quantity' . $sl];
//                                                $rate = 0;
//                                                $apex_part_code = '';
//
//                                                //	echo '<br />'. $apex_part_code=ReturnFieldValue("tbl_mapped_material","[MATERIAL]='$material'","[OLD_PART_CODE]");
//
//                                                $rate = 0;
//                                                //	echo '<br />'. $rate=ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG","PART_NO='$apex_part_code'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
//
//                                                if ($quantity == '') {
//                                                    $quantity = 0;
//                                                }
//                                                $um = $_POST['um' . $sl];
//
//                                                if (strlen($material) > 0) {
//
//                                                    $value.=" ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',$sl,'$section','$code','$element','$material', '$MATERIALDESC','$position','$finish_type','$stampa_code','$um',$quantity,'$entry_date','$user_id',$rate, '$ref_no', '$sample_order_id','$material', '$MATERIALDESC','$um') ,";
//                                                }
//                                            }
//                                            $value = rtrim($value, ",");
//
//                                            $sql = "INSERT INTO [tbl_BOM_SAMPLE_TMP]
//				   ([BOM_NO]
//				   ,[APEX_SALES_PART]
//				   ,[LAST]
//				   ,[REVISION]
//				   ,[ALTERNATIVENO]
//                                   ,[bom_group]
//				   ,[ELEMENT_ID]
//				   ,[ELEMENT_SECTION]
//				   ,[ELEMENT_CODE]
//				   ,[ELEMENT]
//				   ,[MATERIAL]
//				   ,[MATERIALDESC]
//                                   ,[position]
//                                   ,[finish_type]
//                                   ,[stampa_code]
//				   ,[UOM]
//				   ,[QUANTITY]
//				   ,[CREATEDATE]
//				   ,[user_id]
//				   ,[RATE]
//				   ,[REF_NO]
//				   ,[sample_order_id]
//				   ,[PART_NO_IFS]
//			      ,[DESCRIPTION_IFS]
//			      ,[UNIT_MEAS_IFS]
//				   )
//			 VALUES
//					$value";
//
//                                            odbc_exec($conn_db, $sql);
//
//                                            //	} // create copy file end
//
//                                            /* save data into sample_info table */
//
//                                            $sql = "UPDATE
//                                                        [tbl_released_sample_info]
//                                                SET [BOM_no]='$BOM_NO'
//                                                        WHERE [sample_order_id]=$sample_order_id;
//                                                        ";
//
//                                            odbc_exec($conn_db, $sql);
//
//                                            $sql = "UPDATE
//                                                        [tbl_sample_info]
//                                                SET [BOM_no]='$BOM_NO'
//                                                        WHERE [sample_order_id]=$sample_order_id;
//                                                        ";
//
//                                            odbc_exec($conn_db, $sql);
//
//                                            /* Update Image Image */
//
//                                            $path = "bom_img_sample_tmp/";
//
//
//                                            if (SeekRecord("tbl_bom_img_path_sample_tmp", " sample_order_id=$sample_order_id") == false) {
//
//                                                echo $SQL = "SELECT [sl]
//                                                                ,[bom_no]
//                                                                ,[field_name]
//                                                                ,[file_name]
//                                                                ,[file_path]
//                                                                ,[entry_date]
//                                                                ,[user_id]
//                                                        FROM [tbl_bom_img_path]
//                                                        WHERE bom_no='$ref_no'";
//
//                                                $rs_i = odbc_exec($conn_db, $SQL);
//                                                $value = '';
//
//                                                WHILE (odbc_fetch_row($rs_i)) {
//                                                    $file_name = odbc_result($rs_i, 'file_name');
//                                                    $field_name = odbc_result($rs_i, 'field_name');
//
//                                                    if ($file_name != '') {
//                                                        list($txt, $ext) = explode(".", $file_name);
//                                                        $ext = explode('.', $file_name);
//                                                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
//                                                        $target_path = $path . $file_new_name;
//
//
//                                                        $file_path = odbc_result($rs_i, 'file_path');
//
//                                                        copy($file_path, $target_path); // Copy File From Reference BOM
//
//                                                        $value.="('$BOM_NO','$sample_order_id','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
//                                                    } else {
//                                                        $value.="('$BOM_NO','$sample_order_id','$field_name','','','$entry_date','$user_id') ,";
//                                                    }
//                                                } // End WHILE
//                                                $value = rtrim($value, ",");
//                                                $sql = " INSERT INTO [tbl_bom_img_path_sample_tmp]
//					   ([bom_no]
//					   ,[sample_order_id]
//					   ,[field_name]
//					   ,[file_name]
//					   ,[file_path]
//					   ,[entry_date]
//					   ,[user_id])
//					VALUES " . $value;
//                                                odbc_exec($conn_db, $sql);
//                                            } // create copy file end
//
//                                            if (isset($_POST['chk_SHOE'])) { // if checkbox is check then change the image.
//
//
//                                                /* 	$x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id' AND  [field_name]='SHOE'","file_path");
//
//                                                  if($x_files!=''){
//
//                                                  unlink($x_files); // remove existing file.
//                                                  }
//                                                 */
//                                                if (isset($_FILES['shoe_img'])) {
//                                                    $name = $_FILES['shoe_img']['name'];
//                                                    $target_path = '';
//                                                    if (strlen($name) > 0) {
//                                                        list($txt, $ext) = explode(".", $name);
//                                                        $ext = explode('.', basename($_FILES['shoe_img']['name']));
//                                                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
//                                                        $target_path = $path . $file_new_name;
//                                                        if (move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {
//
//                                                            image_format_convert($target_path);
//
//                                                            $Query = "  UPDATE [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]='$file_new_name'
//							,[file_path]='$target_path'
//					   WHERE  [sample_order_id]='$sample_order_id'
//						AND  [field_name]='SHOE'";
//                                                        }
//                                                    }
//                                                } else {
//                                                    $Query = "  UPDATE [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]=''
//							,[file_path]=''
//					   WHERE [sample_order_id]='$sample_order_id'
//						AND  [field_name]='SHOE'";
//                                                }
//                                                odbc_exec($conn_db, $Query);
//                                            }
//
//                                            /* shoe_img end */
//                                            /* lebel_img */
//                                            if (isset($_POST['chk_LABEL'])) { // if checkbox is check then change the image.
//                                                /*
//                                                  $x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id'AND  [field_name]='label'","file_path");
//
//                                                  if($x_files!="")
//                                                  unlink($x_files); // remove existing file.
//                                                 */
//                                                $Query = '';
//
//                                                if (isset($_FILES['label_img'])) {
//                                                    $name = $_FILES['label_img']['name'];
//                                                    $target_path = '';
//                                                    if (strlen($name) > 0) {
//                                                        list($txt, $ext) = explode(".", $name);
//                                                        $ext = explode('.', basename($_FILES['label_img']['name']));
//                                                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
//                                                        $target_path = $path . $file_new_name;
//                                                        if (move_uploaded_file($_FILES['label_img']['tmp_name'], $target_path)) {
//
//                                                            image_format_convert($target_path);
//
//                                                            $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
//						   SET   [file_name]='$file_new_name'
//								,[file_path]='$target_path'
//						   WHERE [sample_order_id]='$sample_order_id'
//							AND  [field_name]='label'";
//                                                        }
//                                                    }
//                                                } else {
//                                                    $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]=''
//							,[file_path]=''
//					   WHERE [sample_order_id]='$sample_order_id'
//						AND  [field_name]='label'";
//                                                }
//                                                odbc_exec($conn_db, $Query);
//                                            }
//                                            /* lebel_img end */
//                                            /* socks_img */
//
//                                            if (isset($_POST['chk_SOCKS'])) { // if checkbox is check then change the image.
//                                                $Query = '';
//                                                if (isset($_FILES['socks_img'])) {
//                                                    $name = $_FILES['socks_img']['name'];
//                                                    $target_path = '';
//                                                    if (strlen($name) > 0) {
//                                                        list($txt, $ext) = explode(".", $name);
//                                                        $ext = explode('.', basename($_FILES['socks_img']['name']));
//                                                        $file_new_name = uniqid($sample_order_id . "_") . "_socks." . $ext[count($ext) - 1];
//                                                        $target_path = $path . $file_new_name;
//                                                        if (move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {
//
//                                                            image_format_convert($target_path);
//
//
//                                                            $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]='$file_new_name'
//							,[file_path]='$target_path'
//					   WHERE[sample_order_id]='$sample_order_id'
//						AND  [field_name]='SOCKS'";
//                                                        }
//                                                    } else {
//                                                        $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]=''
//							,[file_path]=''
//					   WHERE[sample_order_id]='$sample_order_id'
//						AND  [field_name]='SOCKS'";
//                                                    }
//
//
//                                                    odbc_exec($conn_db, $Query);
//                                                }
//                                            }
//                                            /* socks_img end */
//
//                                            /* outsole_img */
//                                            if (isset($_POST['chk_OUTSOLE'])) { // if checkbox is check then change the image.
//                                                $Query = '';
//                                                /*
//                                                  $x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id'AND  [field_name]='OUTSOLE'","file_path");
//
//                                                  if($x_files!='')
//                                                  unlink($x_files); // remove existing file.
//                                                 */
//                                                if (isset($_FILES['outsole_img'])) {
//                                                    $name = $_FILES['outsole_img']['name'];
//                                                    $target_path = '';
//                                                    if (strlen($name) > 0) {
//                                                        list($txt, $ext) = explode(".", $name);
//                                                        $ext = explode('.', basename($_FILES['outsole_img']['name']));
//                                                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
//                                                        $target_path = $path . $file_new_name;
//                                                        if (move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {
//
//                                                            image_format_convert($target_path);
//
//                                                            $Query = " UPDATE [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]='$file_new_name'
//							,[file_path]='$target_path'
//					   WHERE 
//					   [sample_order_id]='$sample_order_id'
//						AND  [field_name]='OUTSOLE'";
//                                                        }
//                                                    } else {
//                                                        $Query = " UPDATE [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]=''
//							,[file_path]=''
//					   WHERE 
//					   [sample_order_id]='$sample_order_id'
//						AND  [field_name]='OUTSOLE'";
//                                                    }
//                                                }
//                                                odbc_exec($conn_db, $Query);
//                                            }
//                                            /* outsole_img end */
//                                            /* Pictogram_img */
//
//                                            if (isset($_POST['chk_PICTOGRAM'])) { // if checkbox is check then change the image.
//                                                $Query = '';
//                                                /* $x_files=ReturnFieldValue("tbl_bom_img_path_sample_tmp","[sample_order_id]='$sample_order_id'AND  [field_name]='PICTOGRAM'","file_path");
//
//                                                  if($x_files!='')
//                                                  unlink($x_files); // remove existing file.
//                                                 */
//                                                if (isset($_FILES['pictogram_img'])) {
//                                                    $name = $_FILES['pictogram_img']['name'];
//                                                    $target_path = '';
//                                                    if (strlen($name) > 0) {
//                                                        list($txt, $ext) = explode(".", $name);
//                                                        $ext = explode('.', basename($_FILES['pictogram_img']['name']));
//                                                        $file_new_name = uniqid($sample_order_id . "_" . $BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
//                                                        $target_path = $path . $file_new_name;
//                                                        if (move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {
//
//                                                            image_format_convert($target_path);
//
//
//                                                            $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]='$file_new_name'
//							,[file_path]='$target_path'
//					   WHERE [sample_order_id]='$sample_order_id'
//						AND  [field_name]='PICTOGRAM'";
//                                                        }
//                                                    }
//                                                } else {
//                                                    $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
//					   SET   [file_name]=''
//							,[file_path]=''
//					   WHERE [sample_order_id]='$sample_order_id'
//						AND  [field_name]='PICTOGRAM'";
//                                                }
//                                                odbc_exec($conn_db, $Query);
//                                            }
//                                        } // create a copy close	

                                        $new_bom_no = $BOM_NO;

                                        if (isset($_POST['chk_complete']) and $_POST['chk_complete'] == 'COMPLETE') {

                                            if (isset($_POST['create_copy'])) {

                                                /**
                                                 * 
                                                  //                                                $last_bom_no = ReturnFieldValue("[tbl_serial_manage]", "", "[bom_id]");
                                                  //                                                $new_bom_no = $last_bom_no + 1;
                                                  //
                                                  //                                                odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$new_bom_no");
                                                  //


                                                  //                                                $sql = "SELECT [BOM_NO]
                                                  //                                                            ,[APEX_SALES_PART]
                                                  //                                                            ,[LAST]
                                                  //                                                            ,[REVISION]
                                                  //                                                            ,[ALTERNATIVENO]
                                                  //                                                            ,[ELEMENT_ID]
                                                  //                                                            ,[ELEMENT_SECTION]
                                                  //                                                            ,[ELEMENT_CODE]
                                                  //                                                            ,[ELEMENT]
                                                  //                                                            ,[MATERIAL]
                                                  //                                                            ,[MATERIALDESC]
                                                  //                                                            ,[UOM]
                                                  //                                                            ,[QUANTITY]
                                                  //                                                            ,[CREATEDATE]
                                                  //                                                            ,[RATE]
                                                  //                                                            ,[REF_NO]
                                                  //                                                            ,[user_id]
                                                  //                                                    FROM [tbl_BOM_SAMPLE_TMP]
                                                  //                                                    WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
                                                  //                                                $srs = odbc_exec($conn_db, $sql);
                                                  //                                                $val = "";
                                                  //                                                while (odbc_fetch_row($srs)) {
                                                  //                                                    $BOM_NO = $new_bom_no;
                                                  //                                                    $APEX_SALES_PART = odbc_result($srs, "APEX_SALES_PART");
                                                  //                                                    $LAST = odbc_result($srs, "LAST");
                                                  //                                                    $REVISION = odbc_result($srs, "REVISION");
                                                  //                                                    $ALTERNATIVENO = odbc_result($srs, "ALTERNATIVENO");
                                                  //                                                    $ELEMENT_ID = odbc_result($srs, "ELEMENT_ID");
                                                  //                                                    $ELEMENT_SECTION = odbc_result($srs, "ELEMENT_SECTION");
                                                  //                                                    $ELEMENT_CODE = odbc_result($srs, "ELEMENT_CODE");
                                                  //                                                    $ELEMENT = odbc_result($srs, "ELEMENT");
                                                  //                                                    $MATERIAL = odbc_result($srs, "MATERIAL");
                                                  //                                                    $MATERIALDESC = odbc_result($srs, "MATERIALDESC");
                                                  //                                                    $UOM = odbc_result($srs, "UOM");
                                                  //                                                    $QUANTITY = odbc_result($srs, "QUANTITY");
                                                  //                                                    $RATE = odbc_result($srs, "RATE");
                                                  //                                                    $REF_NO = odbc_result($srs, "REF_NO");
                                                  //                                                    $CREATEDATE = $entry_date;
                                                  //
                                                  //                                                    $val.="('$BOM_NO','$APEX_SALES_PART','$LAST','$REVISION','$ALTERNATIVENO','$bom_group','$ELEMENT_ID','$ELEMENT_SECTION','$ELEMENT_CODE','$ELEMENT','$MATERIAL','$MATERIALDESC','$position','$finish_type','$stampa_code','$UOM',$QUANTITY,'$CREATEDATE','$user_id',$RATE,'$REF_NO','$MATERIAL','$MATERIALDESC','$UOM') ,";
                                                  //                                                }
                                                  //                                                $val = rtrim($val, ",");
                                                  //                                                $query = " INSERT INTO [tbl_BOM]
                                                  //                                                        ([BOM_NO]
                                                  //                                                        ,[APEX_SALES_PART]
                                                  //                                                        ,[LAST]
                                                  //                                                        ,[REVISION]
                                                  //                                                        ,[ALTERNATIVENO]
                                                  //                                                        ,[bom_group]
                                                  //                                                        ,[ELEMENT_ID]
                                                  //                                                        ,[ELEMENT_SECTION]
                                                  //                                                        ,[ELEMENT_CODE]
                                                  //                                                        ,[ELEMENT]
                                                  //                                                        ,[MATERIAL]
                                                  //                                                        ,[MATERIALDESC]
                                                  //                                                        ,[position]
                                                  //                                                        ,[finish_type]
                                                  //                                                        ,[stampa_code]
                                                  //                                                        ,[UOM]
                                                  //                                                        ,[QUANTITY]
                                                  //                                                        ,[CREATEDATE]
                                                  //                                                        ,[user_id]
                                                  //                                                        ,[RATE]
                                                  //                                                        ,[ref_no]
                                                  //                                                        ,[PART_NO_IFS]
                                                  //                                                ,[DESCRIPTION_IFS]
                                                  //                                                ,[UNIT_MEAS_IFS])
                                                  //                                             VALUES $val";
                                                  //                                                odbc_exec($conn_db, $query); // Save into Bom Table
                                                 */
                                                $element_sl = $_POST['element_sl'];
                                                $article = $_POST['hidden_article'];
                                                $last = $_POST['hidden_last'];
                                                $revision = $_POST['hidden_revision'];
                                                $alternate = $_POST['hidden_alternation'];
                                                $bom_group = $_POST["bom_group"];
                                                $note = $_POST["note"];
                                                $sock_knife_no = $_POST["sock_knife_no"];

                                                $gds_spec_receive_date=$_POST["gds_spec_receive_date"];

                                                $BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
                                                $BOM_NO++;
                                                odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

                                                $entry_date = date('Y-m-d');
                                                $value = '';
                                                $material_list = '';

                                                $qry = "";
                                                $qry = "INSERT INTO [tbl_bom_master]
                                                            ([bom_no],[apex_sales_part],[last]
                                                            ,[revision],[alternativeno],[bom_group]
                                                            ,[note],[sock_knife_no],[user_id]
                                                            ,[entry_date],[gds_spec_receive_date]
                                                            )
                                                      VALUES
                                                             ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',"
                                                        . "'$note','$sock_knife_no','$user_id','$entry_date','$gds_spec_receive_date') ";
//Save data into Master Table
                                                odbc_exec($conn_db, $qry);

                                                foreach ($element_sl as $key => $sl) {

                                                    $element = $_POST['element' . $sl];
                                                    $section = $_POST['section' . $sl];
                                                    $code = $_POST['code' . $sl];
                                                    $material = $_POST['material' . $sl];
                                                    $MATERIALDESC = $_POST['MATERIALDESC' . $sl];

                                                    $position = $_POST['position' . $sl];
                                                    $finish_type = $_POST['finish_type' . $sl];
                                                    $stampa_code = $_POST['stampa_code' . $sl];

                                                    $op_no = $_POST['op_no' . $sl];
                                                    $quantity = $_POST['quantity' . $sl];
                                                     $grade = $_POST['grade' . $sl];

                                                    $rate = '';
                                                    if (isset($_POST['get_rate'])) {

                                                        $rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
                                                    }

                                                    if ($rate == '') {
                                                        $rate = 0;
                                                    }

                                                    if ($quantity == '') {
                                                        $quantity = 0;
                                                    }
                                                    $um = $_POST['um' . $sl];

                                                    if (strlen($material) > 0) {

                                                        $value.=" ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$entry_date','$user_id',$rate,'$material','$MATERIALDESC', '$um', '$op_no', '$grade') ,";
                                                    }
                                                }
                                                $value = rtrim($value, ",");

                                                $sql = "INSERT INTO [tbl_BOM]
                                                        ([BOM_NO]
                                                        ,[APEX_SALES_PART]
                                                        ,[LAST]
                                                        ,[REVISION]
                                                        ,[ALTERNATIVENO]
                                                        ,[BOM_GROUP]
                                                        ,[ELEMENT_ID]
                                                        ,[ELEMENT_SECTION]
                                                        ,[ELEMENT_CODE]
                                                        ,[ELEMENT]
                                                        ,[MATERIAL]
                                                        ,[MATERIALDESC]
                                                        ,[position]
                                                        ,[finish_type]
                                                        ,[stampa_code]
                                                        ,[UOM]
                                                        ,[QUANTITY]
                                                        ,[CREATEDATE]
                                                        ,[user_id]
                                                        ,[RATE]
                                                        ,[PART_NO_IFS]
                                                    ,[DESCRIPTION_IFS]
                                                    ,[UNIT_MEAS_IFS]
                                                    ,[op_no]
                                                    ,[grade]
                                                        )
                                              VALUES
                                                             $value";

                                                odbc_exec($conn_db, $sql);



                                                /* Copy Image */
                                                $path = "bom_img/";
                                                $ref_no = rtrim($REF_NO, "#");

                                                $SQL = "SELECT [sl]
                                                            ,[bom_no]
                                                            ,[field_name]
                                                            ,[file_name]
                                                            ,[file_path]
                                                            ,[entry_date]
                                                            ,[user_id]
                                                    FROM [tbl_bom_img_path_sample_tmp]
                                                    WHERE [sample_order_id]='$sample_order_id'";

                                                $rs_i = odbc_exec($conn_db, $SQL);
                                                $value = '';
                                                WHILE (odbc_fetch_row($rs_i)) {
                                                    $file_name = odbc_result($rs_i, 'file_name');
                                                    $field_name = odbc_result($rs_i, 'field_name');

                                                    if ($file_name != '') {
                                                        $ext = explode('.', $file_name);
                                                        $file_new_name = uniqid($BOM_NO . "_") . "." . $ext[count($ext) - 1];
                                                        $target_path = $path . $file_new_name;
                                                        $field_name = odbc_result($rs_i, 'field_name');
                                                        $file_path = odbc_result($rs_i, 'file_path');

                                                        copy($file_path, $target_path); // Copy File From Reference BOM

                                                        $value.="('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
                                                    } else {


                                                        $value.="('$BOM_NO','$field_name','','','$entry_date','$user_id') ,";
                                                    }
                                                } // End WHILE
                                                $value = rtrim($value, ",");
                                                $sql = " INSERT INTO [tbl_bom_img_path]
                                                            ([bom_no]
                                                            ,[field_name]
                                                            ,[file_name]
                                                            ,[file_path]
                                                            ,[entry_date]
                                                            ,[user_id])
                                                         VALUES " . $value;
                                                odbc_exec($conn_db, $sql);

                                                /* Copy Image end */

                                                $str = "UPDATE tbl_sample_info SET BOM_no='$new_bom_no',bom_status=''
						WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
                                                odbc_exec($conn_db, $str); // update_sample_bom no

                                                $str = "UPDATE tbl_released_sample_info SET BOM_no='$new_bom_no',bom_status=''
						WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
                                                odbc_exec($conn_db, $str); // update_sample_bom no

                                                $str = "DELETE  FROM [tbl_BOM_SAMPLE_TMP] WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
                                                odbc_exec($conn_db, $str);
                                            }

                                            $ts_remarks = $_POST['ts_remarks'];

                                            if (SeekRecord("tbl_technical_sheet", "REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'") == true) {
                                                //$TS_NO=ReturnFieldValue("tbl_technical_sheet","REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'","TS_NO");

                                                $tsql = "UPDATE [tbl_technical_sheet]
                                                    SET [BOM_NO]= '$new_bom_no'
                                                    ,[REMARKS]='$ts_remarks'
                                                    ,[USER_ID]='$user_id'
                                                    ,[ENTRY_DATE]='$entry_date'
                                            WHERE REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'";

                                                odbc_exec($conn_db, $tsql); // UPDATE technical sheet remarks
                                            } else {
                                                $ts = ReturnFieldValue("tbl_technical_sheet", "", "max(sl)");
                                                $ts++;
                                                $TS_NO = "S-" . $ts;


                                                $tsql = "INSERT INTO [tbl_technical_sheet]
                                                                ([TS_NO]
                                                                ,[CATEGORY]
                                                                ,[REF_NO]
                                                                ,[BOM_NO]
                                                                ,[REMARKS]
                                                                ,[USER_ID]
                                                                ,[ENTRY_DATE])
                                                      VALUES
                                                                ('$TS_NO'
                                                                ,'SAMPLE'
                                                                ,'$sample_order_id'
                                                                ,'$new_bom_no'
                                                                ,'$ts_remarks'
                                                                ,'$user_id'
                                                                ,'$entry_date')";

                                                odbc_exec($conn_db, $tsql); // save technical sheet remarks
                                            }
                                            odbc_exec($conn_db, "update tbl_sample_info set release_status='COMPLETE' where sample_order_id='$sample_order_id'");
                                            odbc_exec($conn_db, "update tbl_released_sample_info set release_status='COMPLETE' where sample_order_id='$sample_order_id'");

                                            sample_complete_email($sample_order_id);
                                        } // complete


                                        if (!odbc_error()) {

                                            odbc_commit($conn_db);
                                            echo '<script language="javascript">	alert("sample ' . $sample_order_id . ' Update Successfully with BOM ' . $BOM_NO . '");	</script>';
                                        } else {
                                            odbc_rollback($conn_db);
                                        }

                                        odbc_close($conn_db);
                                    }
                                }

                                function pd_sample_info_update_submit() {

                                    include('admin/connection.php');

                                    $user_id = $_SESSION['SESS_MEMBER_ID'];

                                    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                        $msg = "Form Already Submitted ";
                                        message($msg);
                                        return false;
                                    endif;
                                    $_SESSION['prevFormID'] = $_POST['user_from_id'];

                                    $Return = odbc_autocommit($conn_db, FALSE);

                                    $ref_no = '';

                                    $sample_order_id = $_POST["sample_order_id"];
                                    $ref_no = $_POST["BOM_ID"];

                                    $element_sl = $_POST['element_sl'];
                                    $article = $_POST['hidden_article'];
                                    $last = $_POST['hidden_last'];
                                    $revision = $_POST['hidden_revision'];
                                    $alternate = $_POST['hidden_alternation'];
                                    $bom_group = $_POST['bom_group'];
                                    $sock_knife_no = $_POST['sock_knife_no'];
                                    $note = $_POST['note'];
                                    
                                                $status_of_bom=$_POST['status_of_bom'];
                                                $status_comment=$_POST['status_comment'];

									$group_no=$_POST['group_no'];

                                    $entry_date = date('Y-m-d');

                                    if (isset($_POST['create_copy'])) {

                                        $BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
                                        $BOM_NO++;

                                        odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

                                        $ref_no = $_POST['BOM_NO'];

                                        //Save data into Master Table  
                                        $qry = "";
                                        $qry = "INSERT INTO [tbl_bom_master]
                                                ([bom_no],[apex_sales_part],[last]
                                                ,[revision],[alternativeno],[bom_group]
                                                ,[note],[sock_knife_no],[user_id]
                                                ,[entry_date],[ref_no],[status_of_bom],[status_comment]
                                                )
                                          VALUES
                                                 ('$BOM_NO','$article','$last','','','$group_no',"
                                                . "'$note','$sock_knife_no','$user_id','$entry_date','$ref_no','$status_of_bom','$status_comment') ";

                                        odbc_exec($conn_db, $qry);
                                  

                                    

                                    $value = '';
                                    foreach ($element_sl as $key => $sl) {

                                        $element = $_POST['element' . $sl];
                                        $section = $_POST['section' . $sl];
                                        $code = $_POST['code' . $sl];
                                        $material = $_POST['material' . $sl];
                                        $MATERIALDESC = $_POST['MATERIALDESC' . $sl];

                                        $position = $_POST['position' . $sl];
                                        $finish_type = $_POST['finish_type' . $sl];
                                        $stampa_code = $_POST['stampa_code' . $sl];
                                        $op_no = $_POST['op_no' . $sl];
                                        $quantity = $_POST['quantity' . $sl];

                                        $grade = $_POST['grade' . $sl];


                                        $rate = 0;
                                        $apex_part_code = '';

                                        $rate = 0;


                                        if ($rate == '') {
                                            $rate = 0;
                                        };
                                        if ($quantity == '') {
                                            $quantity = 0;
                                        }
                                        $um = $_POST['um' . $sl];

                                        if (strlen($material) > 0) {

                                            $value.=" ('$BOM_NO','$article','$last','$revision','$alternate','$group_no',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$op_no','$entry_date','$user_id',$rate, '$ref_no','$material','$MATERIALDESC', '$um', '$grade') ,";
                                        }
                                    } // foreach loop end
                                    $value = rtrim($value, ",");

                                    $sql = "INSERT INTO [tbl_BOM]
				   ([BOM_NO]
				   ,[APEX_SALES_PART]
				   ,[LAST]
				   ,[REVISION]
				   ,[ALTERNATIVENO]
                                   ,[bom_group]
				   ,[ELEMENT_ID]
				   ,[ELEMENT_SECTION]
				   ,[ELEMENT_CODE]
				   ,[ELEMENT]
				   ,[MATERIAL]
				   ,[MATERIALDESC]
                                   ,[position]
                                   ,[finish_type]
                                   ,[stampa_code]
				   ,[UOM]
				   ,[QUANTITY]
                                   ,[op_no]
				   ,[CREATEDATE]
				   ,[user_id]
				   ,[RATE]
				   ,[ref_no]
				   ,[PART_NO_IFS]
			      ,[DESCRIPTION_IFS]
			      ,[UNIT_MEAS_IFS]
                  ,[grade]
				   )
			 VALUES
					$value";

                                    odbc_exec($conn_db, $sql);

                                    $val_image = '';

                                    $path = "bom_img/";
                                    /* shoe_img */

                                    if (isset($_POST['create_copy'])) {

                                        $SQL = "SELECT [sl]
                                                    ,[bom_no]
                                                    ,[field_name]
                                                    ,[file_name]
                                                    ,[file_path]
                                                    ,[entry_date]
                                                    ,[user_id]
                                            FROM [tbl_bom_img_path]
                                            WHERE bom_no='$ref_no'";

                                        $rs_i = odbc_exec($conn_db, $SQL);
                                        $value = '';
                                        WHILE (odbc_fetch_row($rs_i)) {
                                            $file_name = odbc_result($rs_i, 'file_name');
                                            $field_name = odbc_result($rs_i, 'field_name');

                                            if ($file_name != '') {
                                                $ext = explode('.', $file_name);
                                                $file_new_name = uniqid($BOM_NO ."_".$field_name. "_") . "." . $ext[count($ext) - 1];
                                                $target_path = $path . $file_new_name;
                                                $file_path = odbc_result($rs_i, 'file_path');

                                                copy($file_path, $target_path); // Copy File From Reference BOM

                                                $value.="('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
                                            } else {
                                                $value.="('$BOM_NO','$field_name','','','$entry_date','$user_id') ,";
                                            }
                                        } // End WHILE
                                        $value = rtrim($value, ",");
                                        $sql = " INSERT INTO [tbl_bom_img_path]
					   ([bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id])
					VALUES " . $value;
                                        odbc_exec($conn_db, $sql);
                                    } // create copy file end

                                    if (isset($_POST['chk_SHOE'])) { // if checkbox is check then change the image.
                                        if (isset($_FILES['shoe_img'])) {
                                            $name = $_FILES['shoe_img']['name'];
                                            $target_path = '';
                                            if (strlen($name) > 0) {
                                                list($txt, $ext) = explode(".", $name);
                                                $ext = explode('.', basename($_FILES['shoe_img']['name']));
                                                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                                                $target_path = $path . $file_new_name;
                                                if (move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {

                                                    image_format_convert($target_path);

                                                    $Query = "  UPDATE [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SHOE'";

                                                    odbc_exec($conn_db, $Query);
                                                }
                                            }
                                        } else {
                                            $Query = "  UPDATE [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SHOE'";
                                            odbc_exec($conn_db, $Query);
                                        }
                                    }

                                    /* shoe_img end */
                                    /* lebel_img */
                                    if (isset($_POST['chk_LABEL'])) { // if checkbox is check then change the image.
                                        if (isset($_FILES['label_img'])) {
                                            $name = $_FILES['label_img']['name'];
                                            $target_path = '';
                                            if (strlen($name) > 0) {
                                                list($txt, $ext) = explode(".", $name);
                                                $ext = explode('.', basename($_FILES['label_img']['name']));
                                                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                                                $target_path = $path . $file_new_name;
                                                if (move_uploaded_file($_FILES['label_img']['tmp_name'], $target_path)) {

                                                    image_format_convert($target_path);

                                                    $Query = " UPDATE  [tbl_bom_img_path]
                                SET   [file_name]='$file_new_name'
                                             ,[file_path]='$target_path'
                                WHERE [bom_no]='$BOM_NO'
                                     AND  [field_name]='LABEL'";
                                                    odbc_exec($conn_db, $Query);
                                                }
                                            }
                                        } else {
                                            $Query = " UPDATE  [tbl_bom_img_path]
                        SET   [file_name]=''
                                     ,[file_path]=''
                        WHERE [bom_no]='$BOM_NO'
                             AND  [field_name]='LABEL'";
                                            odbc_exec($conn_db, $Query);
                                        }
                                    }
                                    /* lebel_img end */
                                    /* socks_img */

                                    if (isset($_POST['chk_SOCKS'])) { // if checkbox is check then change the image.
                                        if (isset($_FILES['socks_img'])) {
                                            $name = $_FILES['socks_img']['name'];
                                            $target_path = '';
                                            if (strlen($name) > 0) {
                                                list($txt, $ext) = explode(".", $name);
                                                $ext = explode('.', basename($_FILES['socks_img']['name']));
                                                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                                                $target_path = $path . $file_new_name;
                                                if (move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {

                                                    image_format_convert($target_path);

                                                    $Query = " UPDATE  [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SOCKS'";

                                                    odbc_exec($conn_db, $Query);
                                                }
                                            } else {
                                                $Query = " UPDATE  [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SOCKS'";
                                                odbc_exec($conn_db, $Query);
                                            }
                                        }
                                    }
                                    /* socks_img end */

                                    /* outsole_img */
                                    if (isset($_POST['chk_OUTSOLE'])) { // if checkbox is check then change the image.
                                        if (isset($_FILES['outsole_img'])) {
                                            $name = $_FILES['outsole_img']['name'];
                                            $target_path = '';
                                            if (strlen($name) > 0) {
                                                list($txt, $ext) = explode(".", $name);
                                                $ext = explode('.', basename($_FILES['outsole_img']['name']));
                                                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                                                $target_path = $path . $file_new_name;
                                                if (move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {

                                                    image_format_convert($target_path);

                                                    $Query = " UPDATE [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='OUTSOLE'";

                                                    odbc_exec($conn_db, $Query);
                                                }
                                            } else {
                                                $Query = " UPDATE [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='OUTSOLE'";

                                                odbc_exec($conn_db, $Query);
                                            }
                                        }
                                    }
                                    /* outsole_img end */
                                    /* Pictogram_img */

                                    if (isset($_POST['chk_PICTOGRAM'])) { // if checkbox is check then change the image.
                                        if (isset($_FILES['pictogram_img'])) {
                                            $name = $_FILES['pictogram_img']['name'];
                                            $target_path = '';
                                            if (strlen($name) > 0) {
                                                list($txt, $ext) = explode(".", $name);
                                                $ext = explode('.', basename($_FILES['pictogram_img']['name']));
                                                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                                                $target_path = $path . $file_new_name;
                                                if (move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {
                                                    image_format_convert($target_path);

                                                    $Query = " UPDATE  [tbl_bom_img_path]
                                                        SET   [file_name]='$file_new_name'
                                                                     ,[file_path]='$target_path'
                                                        WHERE [bom_no]='$BOM_NO'
                                                             AND  [field_name]='PICTOGRAM'";
                                                }
                                            }
                                        } else {
                                            $Query = " UPDATE  [tbl_bom_img_path]
                                               SET   [file_name]=''
                                                            ,[file_path]=''
                                               WHERE [bom_no]='$BOM_NO'
                                                    AND  [field_name]='PICTOGRAM'";

                                            odbc_exec($conn_db, $Query);
                                        }
                                    }

                                    $str = "UPDATE tbl_sample_info SET BOM_no='$BOM_NO',bom_status=''
						WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
                                    odbc_exec($conn_db, $str); // update_sample_bom no

                                    $str = "UPDATE tbl_released_sample_info SET BOM_no='$BOM_NO',bom_status=''
						WHERE [SAMPLE_ORDER_ID]=$sample_order_id";
                                    odbc_exec($conn_db, $str); // update_sample_bom no
                                }

                                $ts_remarks = $_POST['ts_remarks'];

                                if (SeekRecord("tbl_technical_sheet", "REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'") == true) {
                                    //$TS_NO=ReturnFieldValue("tbl_technical_sheet","REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'","TS_NO");

                                    $tsql = "UPDATE [tbl_technical_sheet]
                                                    SET [BOM_NO]= '$BOM_NO'
                                                    ,[REMARKS]='$ts_remarks'
                                                    ,[USER_ID]='$user_id'
                                                    ,[ENTRY_DATE]='$entry_date'
                                            WHERE REF_NO='$sample_order_id' AND CATEGORY='SAMPLE'";

                                    odbc_exec($conn_db, $tsql); // UPDATE technical sheet remarks
                                } else {
                                    $ts = ReturnFieldValue("tbl_technical_sheet", "", "max(sl)");
                                    $ts++;
                                    $TS_NO = "S-" . $ts;


                                    $tsql = "INSERT INTO [tbl_technical_sheet]
                                                                ([TS_NO]
                                                                ,[CATEGORY]
                                                                ,[REF_NO]
                                                                ,[BOM_NO]
                                                                ,[REMARKS]
                                                                ,[USER_ID]
                                                                ,[ENTRY_DATE])
                                                      VALUES
                                                                ('$TS_NO'
                                                                ,'SAMPLE'
                                                                ,'$sample_order_id'
                                                                ,'$BOM_NO'
                                                                ,'$ts_remarks'
                                                                ,'$user_id'
                                                                ,'$entry_date')";

                                    odbc_exec($conn_db, $tsql); // save technical sheet remarks
                                }
                                odbc_exec($conn_db, "update tbl_sample_info set release_status='COMPLETE', bom_complete_date='$entry_date' where sample_order_id='$sample_order_id'");
                                odbc_exec($conn_db, "update tbl_released_sample_info set release_status='COMPLETE',  bom_complete_date='$entry_date' where sample_order_id='$sample_order_id'");


 sample_complete_email($sample_order_id);

                                /* outsole_img end */


                                if (!odbc_error()) {
                                    odbc_commit($conn_db);
                                    echo '<script language="javascript">	alert("Sample Order ID :'.$sample_order_id.'  Completed Successfully with BOM ' . $BOM_NO . '");	</script>';

                                    //      bom_print($BOM_NO);
                                } else
                                odbc_rollback($conn_db);

                                odbc_close($conn_db);
                            }

                            function sample_complete_email($order_id) {
                                ?>
                                <style type="text/css">
                                    table.gridtable {
                                        font-family: verdana,arial,sans-serif;
                                        font-size:11px;
                                        color:#333333;
                                        border-width: 1px;
                                        border-color: #666666;
                                        border-collapse: collapse;
                                    }
                                    table.gridtable th {
                                        border-width: 1px;
                                        padding: 8px;
                                        border-style: solid;
                                        border-color: #666666;
                                        background-color: #dedede;
                                    }
                                    table.gridtable td {
                                        border-width: 1px;
                                        padding: 8px;
                                        border-style: solid;
                                        border-color: #666666;
                                        background-color: #ffffff;
                                    }
                                </style>

                                <?php
                                include('admin/connection.php');

                                $sql = "SELECT[sl]
                                            ,[user_id]
                                            ,[user_name]
                                            ,[user_pass]
                                            ,[user_email]
                                            ,[user_level]
                                            ,[user_area]
                                        FROM [tbl_user]
                                        WHERE user_area in('IM')
                                        AND user_email is not null
                                        ";

                                $rs = odbc_exec($conn_db, $sql);
//$cc_to[]='';
                                if (!$rs) {
                                    exit("Error in SQL" . $rs);
                                }

                                while (odbc_fetch_row($rs)) {
                                    $r_email = odbc_result($rs, "user_email");
                                    $c = $r_email;
                                    $cc_to[] = $c;
                                }

                                $cc = implode(", ", $cc_to);

                                $to = $_SESSION['SESS_EMAIL'];
                                $to_name = $_SESSION['SESS_NAME'];

                                $im_status = ReturnFieldValue("tbl_sample_info", "sample_order_id=$order_id", "release_status");

                                $change_no = 0;
                                $table_data = '';

                                $email_message = 'Dear IB Team,<br/><br/>
User ' . $to_name . ' just <strong>' . $im_status . '</strong> Sample order ID <strong>' . $order_id . '</strong>.<br/>';

                                $email_message.='
                                        <br>
                                            <br>
                                            To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
                                            <br>
                                            <i> This email does not considered change(s) in Reference Attachment and Size Matrix, but total quantity counted. </i>
                                            <br>
                                            <br>
                                            Thanks.<br>
                                            Order Management System
                                            <br/>

                                            <br/>
                                            <i>*** This is system generated notification. Please do not reply. ***</i>
                                            ';

                                $subject = ' SAMPLE ORDER ID ' . $order_id . ' ' . $im_status . ' BY ' . strtoupper($to_name);

//echo $email_message;

                                /* Store email */

                                $e_code = $_POST['user_from_id'];
                                $user_id = $_SESSION['SESS_MEMBER_ID'];

                                $d_time = date('Y-m-d H:i:s');

                                $SQL = "INSERT INTO [tbl_email]
                                                ([e_from]
                                                ,[e_sub]
                                                ,[e_body]
                                                ,[e_code]
                                                ,[entry_date])
                                          VALUES
                                                ('$to'
                                                ,'$subject'
                                                ,'$email_message'
                                                ,'$e_code'
                                                        ,'$d_time')";

                                odbc_exec($conn_db, $SQL);

                                $sql = "SELECT[sl]
                                                ,[user_id]
                                                ,[user_name]
                                                ,[user_pass]
                                                ,[user_email]
                                                ,[user_level]
                                                ,[user_area]
                                            FROM [tbl_user]
                                            WHERE user_area in('OM','MRP Admin','MRP User')
                                            AND user_email is not null
                                            ";

                                $rs = odbc_exec($conn_db, $sql);

                                $value = "(
                                            '$e_code'
                                            ,'$to'
                                            ,'$user_id'
                                            ,1
                                            ,'$d_time'),";

                                while (odbc_fetch_row($rs)) {
                                    $e_user_id = odbc_result($rs, 'user_id');
                                    $e_user_email = odbc_result($rs, 'user_email');

                                    $value.=" (
                                                    '$e_code'
                                                    ,'$e_user_email'
                                                    ,'$e_user_id'
                                                    ,1
                                                    ,'$d_time'),";
                                }
                                $value = rtrim($value, ",");

                                $Query = "INSERT INTO [tbl_email_status]
                                                    ([e_code]
                                                    ,[e_receiver]
                                                    ,[e_receiver_id]
                                                    ,[e_status]
                                                    ,[e_update])
                                              VALUES
                                                    $value
                                         ";

                                odbc_exec($conn_db, $Query);

                                /* Store email end */

                                e_mail($cc, $to, $subject, $email_message);
                            }
                            ?>