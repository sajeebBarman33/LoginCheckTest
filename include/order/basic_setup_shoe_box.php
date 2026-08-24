<?php
if (isset($_GET['token']) and $_GET['token'] == 'shoe_box_check') {

    include('../../admin/connection.php');
    $box = trim($_GET['box']);
    $cust = trim($_GET['cust']);
    $sql = "SELECT * FROM [tbl_cust_shoe_box] WHERE shoe_box='$box' and cust_code='$cust'";
    $rs = odbc_exec($conn_db, $sql);
    if (odbc_num_rows($rs) > 0) {
        echo "1";
    } else {
        echo "0";
    }
    exit;
}

function shoe_box_entry() {
    ?>
    <form method="post" action="home_ib.php">
        <input type="hidden" id="sql" name="sql" value="shoe_box_entry_submit">
        <input type="hidden" name="action" value="Save">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


        <div class="sidebar">

            <ul>

                <li><a></a></li>

            </ul>
        </div>

        <div class="main-area">
            <div class="content">
                <div class="row-fluid">
                    <div class="col-md-4">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                CUSTOMER SHOE BOX
                            </div>
                            <div class="panel-body">
                                <table>
                                    <tr>
                                        <td>
                                            Customer
                                        </td>
                                        <td>
                                        
                                        <select name="cust_code" id="cust_code" class="form-control" >
                                            <?php
                                            include('admin/connection.php');
                                            $sql = "SELECT * FROM TBL_CUSTOMER";
                                            $rs = ODBC_EXEC($conn_db, $sql);
                                            while (odbc_fetch_row($rs)) {
                                                echo '<option value="' . odbc_result($rs, "cust_code") . '">' . odbc_result($rs, "cust_name") . '</option>';
                                            }
                                            ?>
                                        </select>
                                   </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            SHOE BOX
                                        </td>
                                        <td>
                                            <INPUT TYPE="TEXT" name="SHOE_BOX" id="" class="form-control" >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                        WRAPPING PAPER
                                    </td>
                                    <td>
                                        <INPUT TYPE="TEXT" name="wrapping_paper" id="wrapping_paper" class="form-control" >
                                        
                                    </td>
                                    </tr>
                                  </table>

                                <span id="msg" class="badge badge-warning"></span>
                            </div>
                            <div class="panel-footer">

                                <Button type="Submit" class="btn btn-success" id="Save"  >Save</button>
                            </div>
                        </div>
                    </div>

                    <?php
                    customer_shoe_box_list();
                    ?>

                </div>
            </div>
        </div>
    </form>

    <SCRIPT>
        $(function () {
            $("body").on("blur", "#SHOE_BOX", function () {
                var shoe = $(this).val();
                var cust = $('#cust_code').val();
                $.ajax({
                    url: "include/order/basic_setup_shoe_box.php",
                    type: "GET",
                    data: {token: "shoe_box_check", box: shoe, cust: cust},
                    success: function (result) {
                        if (result == 1) {
                            $("#msg").html("Shoe Box " + shoe + " already exists");
                            $('#Save').attr('disabled', true);
                        } else {
                            $('#Save').attr('disabled', false);
                            $("#msg").html('');
                        }

                    }
                });
            });


        });
    </SCRIPT>

    <?php
}

function customer_shoe_box_list() {
    ?>
    <div class="row-fluid">
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    CUSTOMER SHOE BOX
                </div>
                <div class="panel-body">
                    <div class="row-fluid">
                        <table class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1">
                            <thead>
                                <tr>
                                    <td>CUSTOMER CODE</th>
                                    <td>NAME</th>
                                    <td>SHOE BOX</th>
                                    <td>WRAPPING PAPER </th>
                                    <td>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                require('admin/connection.php');
                                $sql = "SELECT * FROM [tbl_cust_shoe_box]";
                                $rs = odbc_exec($conn_db, $sql);
                                while (odbc_fetch_row($rs)) {
                                    echo '
                                <tr>
                                        <td>' . odbc_result($rs, "cust_code") . '</td>
                                        <td>' . odbc_result($rs, "cust_name") . '</td>
                                        <td>' . odbc_result($rs, "shoe_box") . '</td>
                                        <td>' . odbc_result($rs, "wrapping_paper") . '</td>

                                        <td><a href=home_ib.php?m=cust_shoe_box_edit&id=' . odbc_result($rs, "sl") . ' class="btn box_edit"><i class="fa fa-edit"></i></a></td>
                                </tr> 
                                ';
                                }
                                ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>



        <?php
    }

    function cust_shoe_box_edit($sl) {

        require('admin/connection.php');
        $sql = "SELECT * FROM tbl_cust_shoe_box	where sl=$sl";
        $rs = odbc_exec($conn_db, $sql);
        $cust_code = odbc_result($rs, 'cust_code');
        $shoe_box = odbc_result($rs, 'shoe_box');
        $wrapping_paper = odbc_result($rs, 'wrapping_paper');
        ?>
        <form method="post" action="home_ib.php">

            <input type="hidden" id="sql" name="sql" value="cust_shoe_box_edit_submit">
            <input type="hidden" name="sl" value="<?php echo $sl; ?>">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


            <div class="sidebar">

                <ul>

                    <li><a></a></li>

                </ul>
            </div>

            <div class="main-area">
                <div class="content">
                    <div class="row-fluid">
                        <div class="col-md-4">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    CUSTOMER SHOE BOX EDIT FORM
                                </div>
                                <div class="panel-body">
                                    <table>
                                        <tr>
                                            <td>
                                                CUSTOMER
                                            </td>
                                            <td>
                                                <select name="cust_code" id="cust_code" class="form-control" >
                                                    <?php
                                                    include('admin/connection.php');
                                                    $sql = "SELECT * FROM TBL_CUSTOMER";
                                                    $rs = ODBC_EXEC($conn_db, $sql);
                                                    while (odbc_fetch_row($rs)) {
                                                        echo '<option value="' . odbc_result($rs, "cust_code") . '" ' . (odbc_result($rs, "cust_code") == $cust_code ? "SELECTED" : "") . '>' . odbc_result($rs, "cust_name") . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                SHOE BOX
                                            </td>
                                            <td>
                                                <INPUT TYPE="TEXT" name="SHOE_BOX"  class="form-control" value="<?php echo $shoe_box; ?>">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                WRAPPING PAPER
                                            </td>
                                            <td>
                                                <INPUT TYPE="TEXT" name="wrapping_paper" id="wrapping_paper" class="form-control" value="<?php echo $wrapping_paper; ?>">
                                            </td>
                                        </tr>
                                        </table>
                                </div>

                                <span id="msg" class="badge badge-warning"></span>
                            </div>
                            <div class="panel-footer">

                                <Button type="Submit" class="btn btn-success" id="Save" disabled >Save Change</button>
                            </div>
                        </div>
                    </div>

                    <?php
                    customer_shoe_box_list();
                    ?>

                </div>
            </div>
    </div>
    </form>

    <SCRIPT>
        $(function () {
            $('#Save').attr('disabled', false);

            //                $("body").on("blur", "#SHOE_BOX", function () {
            //                    var shoe = $(this).val();
            //                    var cust = $('#cust_code').val();
            //                    $.ajax({
            //                        url: "include/order/basic_setup_shoe_box.php",
            //                        type: "GET",
            //                        data: {token: "shoe_box_check", box: shoe, cust: cust},
            //                        success: function (result) {
            //                            if (result == 1) {
            //                                $("#msg").html("Shoe Box " + shoe + " already exists");
            //                                $('#Save').attr('disabled', true);
            //                            } else {
            //                                $('#Save').attr('disabled', false);
            //                                $("#msg").html('');
            //                            }
            //
            //                        }
            //                    });
            //                });


        });
    </SCRIPT>

    <?php
}

function shoe_box_entry_submit() {

    include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $cust_code = $_POST['cust_code'];
    $cust_name = ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name");
    $shoe_box = strtoupper($_POST['SHOE_BOX']);
    $wrapping_paper = $_POST['wrapping_paper'];

    $sql = "INSERT INTO tbl_cust_shoe_box(cust_code,cust_name,shoe_box,wrapping_paper)
				VALUES ('$cust_code','$cust_name','$shoe_box','$wrapping_paper')";
    odbc_exec($conn_db, $sql);
    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);
}

function cust_shoe_box_edit_submit() {


    include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $cust_code = $_POST['cust_code'];
    $cust_name = ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name");
    $shoe_box = strtoupper($_POST['SHOE_BOX']);
    $wrapping_paper = $_POST['wrapping_paper'];
    $sl = $_POST['sl'];

    $sql = "UPDATE tbl_cust_shoe_box
				SET  cust_code='$cust_code'
					,cust_name='$cust_name'
					,shoe_box ='$shoe_box'
                                            ,wrapping_paper='$wrapping_paper'
				WHERE sl=$sl
			";
    odbc_exec($conn_db, $sql);

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);
}
?>


<script type="text/javascript">
    // Run Datables plugin and create 3 variants of settings
    function AllTables() {
        TestTable1();
        TestTable2();
        TestTable3();
        TestTable4();
        //	LoadSelect2Script(MakeSelect2);
    }
    $(document).ready(function () {
        // Load Datatables and run plugin on tables 
        LoadDataTablesScripts(AllTables);
        // Add Drag-n-Drop feature
        //WinMove();

    });
</script>