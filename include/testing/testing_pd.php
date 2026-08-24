<?php
if (isset($_POST['pd_remarks_details']) && isset($_POST['token']) && $_POST['token'] == 'Remarks Update') {
    if (file_exists('admin/connection.php')) {
        include('admin/connection.php');
    } elseif (file_exists('../admin/connection.php')) {
        include('../admin/connection.php');
    } else {
        include('../../admin/connection.php');
    }
    $sample_req_code = $_POST['sample_req_code'];
    $pd_remarks_details = $_POST['pd_remarks_details'];
    $update_time = date("Y-m-d h:i:s A");

    $sql = "UPDATE tbl_testing_sample SET "
            . " pd_remarks_details='$pd_remarks_details'"
            . " WHERE sample_req_code='$sample_req_code' ";
    odbc_exec($conn_db, $sql);

    exit;
}

function tr_sample_request_list() { //mojjammal

    include('admin/connection.php'); // include database connectivity
    ?>

    <style>
        .editableTable { }  .editableTable .cellEditing { padding: 0; } 
        .editableTable .cellEditing input[type=text]{ width:100%; border:0; background-color:rgb(255,253,210); }
        div#pop-up {
            display: none;
            position: absolute;
            width: 280px;
            padding: 10px;
            background: #eeeeee;
            color: #000000;
            border: 1px solid #1a1a1a;
            font-size: 90%;
        }
    </style>

    <div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>TEST SAMPLE REQUEST LIST</h4>
                </div>
            </div>
            <div class="row-fluid">
                <div class="col-sm-12">
                    <div class="" id="result_for_release">
                    </div>
                    <form method="POST" action="home_testing.php">
                        <input type="hidden" name="user_from_id" value=" <?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                        <input type="hidden" name="sql" value="test_request_submit">

                        <div class="widget">

                            <div class="padded">
                                <div class="table-responsive">
                                    <?php
                                    include('admin/connection.php');

                                    /* Get release order data from OM */

                                    //$sql="SELECT tbl_order.*, tz.zone, tz.test_package FROM tbl_order tbl_order LEFT OUTER JOIN tbl_testing_zone tz  ON tz.cust_code=tbl_order.cust_code WHERE order_id is not null $condition ";

                                $sql = "SELECT dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                                                dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part,  dbo.tbl_order.sample_order_no,
                                                                dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                                                                dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                                                                dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date, tts.pd_remarks_details	
                                          FROM dbo.tbl_testing_zone RIGHT OUTER JOIN
                                                                dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                                                                dbo.tbl_test_request LEFT OUTER JOIN
                                                                dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                                                RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
                                          WHERE  (dbo.tbl_order.order_status = 1 AND tts.status='Released to PD')";

                                    $rs2 = odbc_exec($conn_db, $sql);
                                    $rs = odbc_exec($conn_db, $sql);

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                    if (odbc_num_rows($rs2) > 0) {
                                        ?>
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>


                                        <table class="table table-bordered table-condensed table-heading table-datatable editableTable" id="datatable-3">
                                            <thead>
                                                <tr>
                                                    <th>Request Code</th>
                                                    <th>Customer</th>
                                                    <th>TechSheet</th>
                                                    <th>Set Start</th>
                                                    <th  class="alert alert-info" nowrap>PD Remarks</th>
                                                    <th>Set Complete</th>
                                                    <th>PO No</th>
                                                    <th>Article</th>
                                                    <th>Last</th>
                                                    <th>UPPER 1</th>
                                                    <th>Cust. Item</th>
                                                    <th>CD Date</th>
                                                    <th>PD Date</th>
                                                    <th> ABCDE </th>
                                                    <th>Request Date</th>
                                                    <th>Wanted Delivery Date</th>
                                                    <th>Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                while (odbc_fetch_row($rs)) {

                                                    $sl = odbc_result($rs, "sl");
                                                    $sample_req_code = odbc_result($rs, "sample_req_code");
                                                    $order_id = odbc_result($rs, "order_id");
                                                    $cust_name = odbc_result($rs, "apex_code");
                                                    $cust_po_no = odbc_result($rs, "cust_po_no");
                                                    $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                    $last = odbc_result($rs, "last");
                                                    $cust_item_no = odbc_result($rs, "cust_item_no");
                                                    $shop_order_no = odbc_result($rs, "shop_order_no");
                                                    $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                    $cd_date = odbc_result($rs, "cd_date");
                                                    $pd_date = odbc_result($rs, "pd_date");
                                                    $sample_order_no = odbc_result($rs, "sample_order_no");
                                                    $test_package = odbc_result($rs, "test_package");
                                                    $cd_alt_pd_date = '';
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

                                                    $tswd_date = odbc_result($rs, "tswd_date");
                                                    $tswd_remarks = odbc_result($rs, "tswd_remarks");
                                                    $reqest_date = odbc_result($rs, "reqest_date");

                                                    $pd_status = odbc_result($rs, "pd_status");
                                                    $pd_start_date = odbc_result($rs, "pd_start_date");
                                                    $pd_complete_date = odbc_result($rs, "pd_complete_date");


                                                    echo '<tr>
                                                            <td>
                                                            <a id="' . $sample_req_code . '" class="btn tr_td_material_dtls btn-primary">' . $sample_req_code . ' <i class="fa fa-eye"></i></a>
                                                            </td>
                                                            <td>' . $cust_name . '</td>'
                                                    . '<td>';

                                                    if (SeekRecord("tbl_sample_info", " (BOM_NO!='' OR BOM_NO IS not NULL) AND sample_order_no='$sample_order_no' ") == true) {
                                                        // $c++;
                                                        echo "<a href='home_ib.php?CTS_print=print&order=" . $order_id . "' class='btn' target='__blank' ><i class='fa fa-print'></i></a>";
                                                    } else {
                                                        //	file_name
                                                        $attach_techsheet = ReturnFieldValue("tbl_ref_file_path", "[order_id]=$order_id and field_name='TS' and status=1", "file_path");
                                                        if ($attach_techsheet <> "") {
                                                            echo '<a href="' . $attach_techsheet . '" target="_blank">TechSheet</a>';
                                                        }
                                                    }
                                                    ?>
                                                    </td>
                                                <td>
                                                    <?php
                                                    if ($pd_start_date == '' && $pd_complete_date == '') {
                                                        echo '<a id="st_'.$sample_req_code.'" class="btn pd_start btn-primary">Set Start Date</a>';
                                                    } else {
                                                        echo date('Y-m-d', strtotime($pd_start_date));
                                                    }
                                                    ?>
                                                </td>
                                                <td nowrap class="alert alert-info pd_remarks_details" id="r<?php echo $sample_req_code; ?>" alt="Double Click For Edit.">
                                                    <?php echo odbc_result($rs, "pd_remarks_details"); ?>
                                                </td>
                                                <td nowrap>
                                                    <?php
                                                    if ($pd_start_date != '' && $pd_complete_date == '') {
                                                        echo '<a id="cm_'.$sample_req_code.'" class="btn pd_complete btn-success">Set Complete Date</a>';
                                                    } else {
                                                        if ($pd_complete_date != '')
                                                            echo date('Y-m-d', strtotime($pd_complete_date));
                                                    }
													//mj
                                                    ?>
                                                </td>

                                                <?php
                                                echo '<td nowrap>' . $cust_po_no . '</td>
                                                            <td nowrap>' . $apex_sales_part . '</td>
                                                            <td nowrap>' . $last . '</td>
                                                            <td nowrap>' . $upper_leather_1 . '</td>
                                                            <td nowrap>' . $cust_item_no . '</td>
                                                            <td nowrap>' . date("Y-m-d", strtotime($cd_date)) . '</td>
                                                            <td nowrap>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
                                                            <td nowrap>' . $abcde . '<input type="hidden" id="a@' . $sample_req_code . '" name="abcde" value="' . $abcde . '"></td>
                                                            <td nowrap>' . date("Y-m-d", strtotime($reqest_date)) . '</td>
                                                            <td nowrap>' . date("Y-m-d", strtotime($tswd_date)) . '</td>
                                                            <td nowrap>' . $tswd_remarks . '</td>
                                                            
                                                            ';
                                                ?>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            </form> <!--Form close-->
        </div>
    </div>

    <div id="s_r_m_dtls" style="display:none">
        <div id="s_r_m_dtls_data"></div>
    </div>

    <div id="pd_status_dialog_start" style="display:none">

        <form name="" id="tr_pd_start_submit" method="post" action="home_testing.php">
            <input type="hidden" name="sql" value="tr_pd_status_form_submit">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
            <input type="hidden" name="sample_req_code" id="sample_req_code_for_start" value="">


            <input type="hidden" name="pd_status" value="Start">

            Start Date :<input type="text" name="pd_start_date" id="pd_start_date" class="form-control datepicker">
            <!-- Complete Date :<input type="text" name="pd_compete_date" id="pd_compete_date" class="form-control datepicker"> -->
        </form>

    </div>

    <div id="pd_status_dialog_complete" style="display:none">

        <form name="" id="tr_pd_complete_submit" method="post" action="home_testing.php">
            <input type="hidden" name="sql" value="tr_pd_status_form_submit">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
            <input type="hidden" name="sample_req_code" id="sample_req_code_for_comlete" value="">


            <input type="hidden" name="pd_status" value="Complete">

            Complete Date :<input type="text" name="pd_complete_date" id="pd_complete_date" class="form-control datepicker">
            PD Remarks :
            <select name="pd_remarks" id="pd_remarks"  class="form-control">
                <option value=""></option>
                <option value="CAPACITY ISSUE">CAPACITY ISSUE</option>
                <option value="TOOLING ISSUE">TOOLING ISSUE</option>
                <option value="MATERIAL ISSUE">MATERIAL ISSUE</option>
            </select>

        </form>

    </div>



    <script type="text/javascript">
        $(function () {


            $("body").on("click", ".pd_start", function () {

                var val = $(this).attr("id");
                val = val.substring(3, val.length);

                $("#sample_req_code_for_start").val(val);

                $("#pd_status_dialog_start").dialog({
                    modal: true,
                    title: "Set Start Date for : " + val,
                    open: function () {

                    }, buttons: {
                        "Submit": function () {
                            var r = confirm("Do you want Set Start Date?");
                            if (r == false) {
                                return;
                            }
                            $("#tr_pd_start_submit").submit();

                        }, Cancel: function () {
                            $(this).dialog("close");
                        }
                    }
                });
            });


            /* var $datepicker1 =  $( "#pd_start_date" );
             var $datepicker2 =  $( "#a@" );
             $datepicker1.datepicker();
             $datepicker2.datepicker({
             onClose: function() {
             var fromDate = $datepicker1.datepicker('getDate');
             var toDate = $datepicker2.datepicker('getDate');
             // date difference in millisec
             var diff = new Date(toDate - fromDate);
             // date difference in days
             var days = diff/1000/60/60/24;
             
             alert(days);
             }
             });*/

            $("body").on("change", "pd_start_date", function () {


            });


            $("body").on("click", ".pd_complete", function () {

                var val = $(this).attr("id");
                val = val.substring(3, val.length);

                $("#sample_req_code_for_comlete").val(val);



                $("#pd_status_dialog_complete").dialog({
                    modal: true,
                    title: "Set Complete Date for : " + val,
                    open: function () {

                    }, buttons: {
                        "Submit": function (event) {
                            var r = confirm("Do you want Set Complete Date?");
                            if (r === true) {
                                event.preventDefault();
                            } else {
                                return;
                            }
                            $("#tr_pd_complete_submit").submit();

                        }, Cancel: function () {
                            $(this).dialog("close");
                        }
                    }
                });
            });





            $('body').on('click', '.tr_td_material_dtls', function () {
                var sample_req_code = $(this).attr("id");
                console.log(sample_req_code);
                $("#s_r_m_dtls").dialog({
                    modal: true,
                    width: "100%",
                    position: ['center', 20],
                    title: "Release Test Sample Rid: " + sample_req_code,
                    open: function (event) {
                        $.ajax({
                            url: "include/testing/testing_dept_material_details.php",
                            type: "GET",
                            data: {sample_req_code: sample_req_code},
                            success: function (result) {
                                $("#s_r_m_dtls_data").html(result);
                            }
                        });

                    }, buttons: {
                        Cancel: function () {
                            $(this).dialog("close");
                        }
                    }
                });

            });

            $(".pd_remarks_details").dblclick(function () { //mj
                var OriginalContent = $(this).text().trim();

                $(this).addClass("cellEditing");
                $(this).html("<input type='text' value='" + OriginalContent + "' />");
                $(this).children().first().focus();
                $(this).children().first().keypress(function (e) {
                    if (e.which === 13) {
                        var newContent = $(this).val().trim();
                        var str = $(this).closest("td").attr("id");
                        var sample_req_code = str.substring(1);
                        $(this).parent().text(newContent);
                        $(this).parent().removeClass("cellEditing");                            
                        $.post("include/testing/testing_pd.php", {sample_req_code: sample_req_code, pd_remarks_details: newContent, token: 'Remarks Update'});
                    }
                });
                $(this).children().first().blur(function () {
                    $(this).parent().text(OriginalContent);
                    $(this).parent().removeClass("cellEditing");
                });
            });


            $('td.alert').hover(function (e) {
                showInfo(e, this, "Info", "Double Click on cell for Add or Edit remarks. And Press Enter for Save");
                $("#helper").show();

            }, function () {
                $("#helper").hide();

            });
            function showInfo(event, button, title, body)
            {
                var offset = $(button).offset();
                var topOffset = $(button).offset().top - $(window).scrollTop();
                var wdth = $(button).width();
                var leftofset = offset.left + wdth + 30;
                if ((leftofset + 200) > $(window).width()) {
                    leftofset = offset.left - 30 - $("#helper").width();
                }

                $("#helper h4").html(title);
                $("#helper p").html(body);
                var hi = $(window).height() - topOffset - 30;

                if ($("#helper").height() > hi) {
                    $("#helper").css({
                        height: (hi) + "px",
                        overflow: "auto"
                    });
                    $("#helper").prop('scrollHeight');
                }

                $("#helper").css({
                    position: "fixed",
                    top: (topOffset) + "px",
                    left: (leftofset) + "px",
                });

            }

        });


    </script>
    <div id="helper" class="panel panel-primary" style="display: none;">
        <div class="panel-heading">
            <h4></h4>
        </div>
        <div class="panel-body">
            <p>
            </p>
        </div>
    </div>

    <?php
}
?>


<?php
/* PD Status Update */

function tr_pd_status_form_submit() {

    include("admin/connection.php");
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];



    $sample_req_code = $_POST['sample_req_code'];
    $pd_status = $_POST['pd_status'];

    if (isset($pd_status) && $pd_status == 'Start') {

        if (isset($_POST['pd_start_date'])) {
            $pd_start_date = $_POST['pd_start_date'];

            $pd_start_date = date('Y-m-d', strtotime($pd_start_date));

            $sql = "UPDATE tbl_testing_sample SET pd_start_date= '$pd_start_date', pd_status='Start' WHERE sample_req_code='$sample_req_code' ";
            odbc_exec($conn_db, $sql);
        }
    } else {

        if (isset($_POST['pd_complete_date'])) {
            $pd_complete_date = $_POST['pd_complete_date'];
            $pd_remarks = $_POST['pd_remarks'];
            $pd_remarks_details = $_POST['pd_remarks_details'];

            $pd_complete_date = date('Y-m-d', strtotime($pd_complete_date));
            $update_time = date("Y-m-d h:i:s A");

            $sql = "UPDATE tbl_testing_sample SET pd_complete_date= '$pd_complete_date',  status= 'Sample Complete'"
                    . ", pd_status='Complete'"
                    . ", pd_remarks='$pd_remarks'"
                    . " WHERE sample_req_code='$sample_req_code' ";
            odbc_exec($conn_db, $sql);



            $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id=(Select order_id from tbl_testing_sample WHERE sample_req_code='$sample_req_code')";
            odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //


            $sql = "UPDATE [tbl_test_request] SET status= 'Sample Complete', update_time='$update_time', update_by='$user_id' WHERE order_id=(Select order_id from tbl_testing_sample WHERE sample_req_code='$sample_req_code') ";
            odbc_exec($conn_db, $sql); //mj

            pd_sample_complete_email($sample_req_code);
        }
    }



    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript"> alert("Operation Successfully Complete");	</script>';
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);

    tr_sample_request_list(); // Call Request list again
}



function tr_sample_request_list_for_bulk_update() { 


    include('admin/connection.php'); // include database connectivity
    ?>

    <style>
        .editableTable { }  .editableTable .cellEditing { padding: 0; } 
        .editableTable .cellEditing input[type=text]{ width:100%; border:0; background-color:rgb(255,253,210); }
        div#pop-up {
            display: none;
            position: absolute;
            width: 280px;
            padding: 10px;
            background: #eeeeee;
            color: #000000;
            border: 1px solid #1a1a1a;
            font-size: 90%;
        }
    </style>

    <div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

        </ul>
    </div>
 <form name="" id="tr_pd_start_submit" method="post" action="home_testing.php">

    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>TEST SAMPLE REQUEST LIST FOR BULK UPDATE</h4>
                </div>
            </div>
            <div class="row-fluid">
                                        
                <div class="col-md-3">
                    <div class="widget">
                        <div class="widget-title">
                        </div>
                        <div classs="padded">
                            <input type="hidden" name="sql" value="tr_sample_request_list_for_bulk_update_submit">
                            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                            <input type="checkbox" name="chk_pd_start_date">
                            Start Date :<input type="text" name="pd_start_date" id="pd_start_date" class="form-control datepicker">
                            <input type="checkbox" name="chk_pd_complete_date">
                            Complete Date :<input type="text" name="pd_complete_date" id="pd_complete_date" class="form-control datepicker">
                            <input type="checkbox" name="chk_pd_remarks">
                            PD Remarks :
                            <input type="test" name="pd_remarks" id="pd_remarks"  class="form-control">
                        </div>
                        <div class="panel-footer">
                            <button >Submit</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    
                        <div class="widget">

                            <div class="padded">
                                <div class="table-responsive">
                                    <?php
                                    include('admin/connection.php');

                                    /* Get release order data from OM */

                                    //$sql="SELECT tbl_order.*, tz.zone, tz.test_package FROM tbl_order tbl_order LEFT OUTER JOIN tbl_testing_zone tz  ON tz.cust_code=tbl_order.cust_code WHERE order_id is not null $condition ";

                                    $sql = "SELECT dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                            dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part,  dbo.tbl_order.sample_order_no,
                                            dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                                            dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                                            dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date, tts.pd_remarks_details    
                                        FROM dbo.tbl_testing_zone RIGHT OUTER JOIN
                                            dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                                            dbo.tbl_test_request LEFT OUTER JOIN
                                            dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                            RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
                                          WHERE  (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='Released to PD')";

                                    $rs2 = odbc_exec($conn_db, $sql);
                                    $rs = odbc_exec($conn_db, $sql);

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Testing Request pending List' . date("_d_M_Y h_i_s_a");

                                    if (odbc_num_rows($rs2) > 0) {
                                        ?>
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                        

                                        <table class="table table-bordered table-condensed table-heading table-datatable editableTable" id="datatable-1">
                                            <thead>
                                                <tr>
                                                    <th><input type="checkbox" id="select_all"></th>
                                                    <th>Request Code</th>
                                                    <th>Customer</th>
                                                    <th>Set Start</th>
                                                    <th>PD Remarks</th>
                                                    <th>Set Complete</th>
                                                    <th>PO No</th>
                                                    <th>Article</th>
                                                    <th>Last</th>
                                                    <th>UPPER 1</th>
                                                    <th>Cust. Item</th>
                                                    <th>CD Date</th>
                                                    <th>PD Date</th>
                                                    <th> ABCDE </th>
                                                    <th>Request Date</th>
                                                    <th>Wanted Delivery Date</th>
                                                    <th>Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                while (odbc_fetch_row($rs)) {

                                                    $sl = odbc_result($rs, "sl");
                                                    $sample_req_code = odbc_result($rs, "sample_req_code");
                                                    $order_id = odbc_result($rs, "order_id");
                                                    $cust_name = odbc_result($rs, "apex_code");
                                                    $cust_po_no = odbc_result($rs, "cust_po_no");
                                                    $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                    $last = odbc_result($rs, "last");
                                                    $cust_item_no = odbc_result($rs, "cust_item_no");
                                                    $shop_order_no = odbc_result($rs, "shop_order_no");
                                                    $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                                                    $cd_date = odbc_result($rs, "cd_date");
                                                    $pd_date = odbc_result($rs, "pd_date");
                                                    $sample_order_no = odbc_result($rs, "sample_order_no");
                                                    $test_package = odbc_result($rs, "test_package");
                                                    $cd_alt_pd_date = '';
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

                                                    $tswd_date = odbc_result($rs, "tswd_date");
                                                    $tswd_remarks = odbc_result($rs, "tswd_remarks");
                                                    $reqest_date = odbc_result($rs, "reqest_date");

                                                    $pd_status = odbc_result($rs, "pd_status");
                                                    $pd_start_date = odbc_result($rs, "pd_start_date");
                                                    $pd_complete_date = odbc_result($rs, "pd_complete_date");


                                                    echo '<tr>
                                                            <td>
                                                            <input type="checkbox" class="i_chk" name="checked_sample_req_code[]"
                                                            value="' . $sample_req_code . '">
                                                            </td>
                                                            <td>
                                                            ' . $sample_req_code . '

                                                            </td>
                                                            <td>' . $cust_name . '</td>'
                                                    . '<td nowrap>';

                                                    if ($pd_start_date == '' && $pd_complete_date == '') {
                                                        echo '';
                                                    } else {
                                                        echo date('Y-m-d', strtotime($pd_start_date));
                                                    }
                                                    ?>
                                                </td>
                                                <td nowrap>
                                                    <?php echo odbc_result($rs, "pd_remarks_details"); ?>
                                                </td>
                                                <td nowrap>
                                                    <?php
                                                    if ($pd_start_date != '' && $pd_complete_date == '') {
                                                        echo '';
                                                    } else {
                                                        if ($pd_complete_date != '')
                                                            echo date('Y-m-d', strtotime($pd_complete_date));
                                                    }
                                                    //mj
                                                    ?>
                                                </td>

                                                <?php
                                                echo '<td nowrap>' . $cust_po_no . '</td>
                                                            <td nowrap>' . $apex_sales_part . '</td>
                                                            <td nowrap>' . $last . '</td>
                                                            <td nowrap>' . $upper_leather_1 . '</td>
                                                            <td nowrap>' . $cust_item_no . '</td>
                                                            <td nowrap>' . date("Y-m-d", strtotime($cd_date)) . '</td>
                                                            <td nowrap>' . ($pd_date <> '' ? date("Y-m-d", strtotime($pd_date)) : $pd_date) . '</td>
                                                            <td nowrap>' . $abcde . '<input type="hidden" id="a@' . $sample_req_code . '" name="abcde" value="' . $abcde . '"></td>
                                                            <td nowrap>' . date("Y-m-d", strtotime($reqest_date)) . '</td>
                                                            <td nowrap>' . date("Y-m-d", strtotime($tswd_date)) . '</td>
                                                            <td nowrap>' . $tswd_remarks . '</td>
                                                            
                                                            ';
                                                ?>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            </form> <!--Form close-->
        </div>
    </div>



    <script type="text/javascript">
        $(function () {

                        // On One check box change reflact to all checkbox.
            $('#select_all').click(function() {
                var c = this.checked;
                $(this).closest('table').find(':checkbox').prop('checked',c);
                tr_color();
            });



            // Individual checkbox change
            $(".i_chk").on("change",function(){
                tr_color()
                })

            //Check Earch checkbox and change row color
            function tr_color(){
                $(".i_chk").each(function(){
                     var d = this.checked;
                     
                     if (d==true){
                         $(this).closest('tr').addClass("alert alert-success");
                         }else{
                             $(this).closest('tr').removeClass("alert alert-success");
                             }
                    })
            }



        });


    </script>
  

    <?php
}

function tr_sample_request_list_for_bulk_update_submit(){
    
     include("admin/connection.php");
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];


    if(isset($_POST["checked_sample_req_code"]))
    {
        $sample_req_code="";
        foreach ($_POST["checked_sample_req_code"] as $key => $value) {
            $sample_req_code.="'".$value."',";
        }

        $sample_req_code=rtrim($sample_req_code,",");

        if (isset($_POST["chk_pd_start_date"])) {

            if (isset($_POST['pd_start_date'])) {
                $pd_start_date = $_POST['pd_start_date'];
                $pd_start_date = date('Y-m-d', strtotime($pd_start_date));

                $sql = "UPDATE tbl_testing_sample SET pd_start_date= '$pd_start_date', pd_status='Start' WHERE sample_req_code in($sample_req_code) ";
                odbc_exec($conn_db, $sql);

            }
        }

       
        if (isset($_POST["chk_pd_complete_date"])) {

            if (isset($_POST['pd_complete_date'])) {
                $pd_complete_date = $_POST['pd_complete_date'];
                
                $pd_complete_date = date('Y-m-d', strtotime($pd_complete_date));
                $update_time = date("Y-m-d h:i:s A");

                $sql = "UPDATE tbl_testing_sample SET pd_complete_date= '$pd_complete_date',  status= 'Sample Complete', pd_status='Complete'"
                        . " WHERE sample_req_code in($sample_req_code) ";
                odbc_exec($conn_db, $sql);

                $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id in(Select order_id from tbl_testing_sample WHERE sample_req_code in($sample_req_code))";
                odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //

                $sql = "UPDATE [tbl_test_request] SET status= 'Sample Complete', update_time='$update_time', update_by='$user_id' WHERE order_id in(Select order_id from tbl_testing_sample WHERE sample_req_code in($sample_req_code)) ";
                odbc_exec($conn_db, $sql); //mj

                foreach ($_POST["checked_sample_req_code"] as $key => $value) {
                    pd_sample_complete_email($value,$conn_db);
                }
            }
        }


         if (isset($_POST["chk_pd_remarks"])) {

                if (isset($_POST['pd_remarks'])) {
                    $pd_remarks = $_POST['pd_remarks'];
                    
                    $update_time = date("Y-m-d h:i:s A");

                    $sql = "UPDATE tbl_testing_sample SET pd_remarks='$pd_remarks'"
                            . " WHERE sample_req_code in($sample_req_code) ";
                    odbc_exec($conn_db, $sql);

                    $sql = "INSERT INTO tbl_test_request_history select * from tbl_test_request  WHERE order_id in(Select order_id from tbl_testing_sample WHERE sample_req_code in($sample_req_code))";
                    odbc_exec($conn_db, $sql); // create a history for table tbl_test_request //
                    
                }
            }
        }
    


    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript"> alert("Operation Successfully Complete");  </script>';
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);

   // tr_sample_request_list(); // Call Request list again

}


function pd_sample_complete_email($sample_req_code) {
//mj
    require('admin/connection.php');
    $userid = $_SESSION['SESS_MEMBER_ID'];
    $username = $_SESSION['SESS_NAME'];
    $user_email = $_SESSION['SESS_EMAIL'];

    $email_body = '';
    $r_email = '';
    $r_name = '';
    $r_email = '';
    $rrs = odbc_exec($conn_db, "SELECT user_email FROM tbl_user WHERE user_area in('testing') ");
    while (odbc_fetch_row($rrs)) {
        $r_email.=odbc_result($rrs, 1) . ", ";
    }
    $r_email = rtrim($r_email, ", ");

    $email_body.='Dear Testing Team,<br />'
            . $username .
			' has complete a sample request. Please see below for details. 
			<br/>
			<br/>
			';
    $email_body.='<table style="border:1px; border-color:gray; border-radius:4px;" class="table table-bordered table-condensed">
			<tr>
                <th>Sample Request Code</th>
				<th>Customer</th>
				<th>Shop Order No</th>
				<th>Article</th>
				<th>Test Sample Wanted Delivery Date</th>
			</tr>
		';
    $SQL = "SELECT dbo.tbl_test_request.sl, dbo.tbl_test_request.tr_id, dbo.tbl_test_request.order_id, dbo.tbl_test_request.status, dbo.tbl_test_request.user_id, tbl_test_request.tswd_date, tbl_test_request.tswd_remarks, tbl_test_request.update_time as reqest_date, dbo.tbl_order.cust_code, dbo.tbl_order.cust_name, 
                                            dbo.tbl_order.cust_po_no, dbo.tbl_order.po_ref_no, dbo.tbl_order.cd_date,dbo.tbl_order.pd_date,dbo.tbl_order.cust_po_date, dbo.tbl_order.shop_order_no, dbo.tbl_order.Priority, dbo.tbl_order.cust_item_no, dbo.tbl_order.apex_sales_part,  dbo.tbl_order.sample_order_no,
                                            dbo.tbl_order.old_apex_aritcle, dbo.tbl_order.last, dbo.tbl_order.upper_leather_1, dbo.tbl_order.upper_leather_2, dbo.tbl_order.upper_leather_3, dbo.tbl_order.upper_leather_4, 
                                            dbo.tbl_order.upper_leather_5, dbo.tbl_order.socks, dbo.tbl_order.lining, dbo.tbl_order.lining2, dbo.tbl_order.outsole_article, dbo.tbl_order.apex_code, dbo.tbl_testing_zone.zone, 
                                            dbo.tbl_testing_zone.test_package, dbo.tbl_testing_lab.lab_code, dbo.tbl_testing_lab.lab_name, dbo.tbl_testing_lab.address, dbo.tbl_testing_lab.contact, tts.sample_req_code, tts.pd_start_date, tts.pd_status, tts.pd_complete_date	
                      FROM dbo.tbl_testing_zone RIGHT OUTER JOIN
                                            dbo.tbl_order ON dbo.tbl_testing_zone.cust_code = dbo.tbl_order.cust_code RIGHT OUTER JOIN
                                            dbo.tbl_test_request LEFT OUTER JOIN
                                            dbo.tbl_testing_lab ON dbo.tbl_test_request.test_lab = dbo.tbl_testing_lab.lab_code ON dbo.tbl_order.order_id = dbo.tbl_test_request.order_id
                                            RIGHT OUTER JOIN tbl_testing_sample tts ON tts.order_id=tbl_test_request.order_id
                      WHERE     (dbo.tbl_order.order_status = 1 AND tbl_test_request.status='Sample Complete' AND tts.sample_req_code='$sample_req_code')";

    $rs = odbc_exec($conn_db, $SQL);

    WHILE (odbc_fetch_row($rs)) {
        $email_body.= '<tr>
                            <td>' . odbc_result($rs, "sample_req_code") . '</td>
                            <td>' . odbc_result($rs, "cust_name") . '</td>
							<td>' . odbc_result($rs, "shop_order_no") . '</td>
							<td>' . odbc_result($rs, "apex_sales_part") . '</td>
							<td>' . odbc_result($rs, "tswd_date") . '</td>
						 </tr>';
    }
    $email_body.='</table>';

    $email_body.=' <br>
                                To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
                                <br/><br/>
                                Thanks.<br>
                                Order Management System
                                <br/><br/>
                                <i>*** This is system generated notification. Please do not reply. ***</i>';

    $email_body;

    $to = $r_email;
    $cc = $user_email;
    $subject = "Testing Sample Request Notification.";
    $email_message = $email_body;

     //    e_mail($to, $cc, $subject, $email_message);
	
	sendEmail( $to,$cc, $subject, $email_message);

    $e_code = $_POST['user_from_id'];
    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $d_time = date('Y-m-d H:i:s');

    $SQL = "INSERT INTO [tbl_email]  ([e_from],[e_sub],[e_body],[e_code],[entry_date]) VALUES('$cc','$subject','$email_message','$e_code','$d_time')";

    odbc_exec($conn_db, $SQL);

    $eml = $to . "','" . $cc;
    $sql = "SELECT [sl],[user_id],[user_name],[user_pass][user_email],[user_level],[user_area] FROM [tbl_user] WHERE user_email in('$eml')";

    $rs = odbc_exec($conn_db, $sql);

    $value = "('$e_code','$to','$user_id',1,'$d_time'),";

    while (odbc_fetch_row($rs)) {
        $e_user_id = odbc_result($rs, 'user_id');
        $e_user_email = odbc_result($rs, 'user_email');

        $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
    }
    $value = rtrim($value, ",");

    $Query = "INSERT INTO [tbl_email_status]([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
VALUES $value
";
    odbc_exec($conn_db, $Query);
}
?>