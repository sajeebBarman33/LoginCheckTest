
<?php
if (file_exists('../admin/auth.php')) {
	require('../admin/auth.php');
	require('../admin/connection.php');
}


if (isset($_POST['sql']) && $_POST['sql'] == 'new_color_entry_form_submit') { // MDL Partcode SAVE
	require('../admin/connection.php');

	$user_id = $_SESSION['SESS_MEMBER_ID'];

	$Return = odbc_autocommit($conn_db, FALSE);

	$color		= trim($_POST['color']);

	$entry_date = date("Y-m-d");

	if ($color == "" ) {
		echo "Please Form Fillup Properly.";
		exit;
	}

	if (odbc_num_rows(odbc_exec($conn_db, "SELECT * FROM [tbl_material_color] WHERE  color='$color'")) > 0) {
		echo 'color Code "' . $color . '" Already Exists';
		exit;
	}

	$sql = "INSERT INTO [tbl_material_color]
	(  [color]
	,[entry_by]
	,[entry_date]
	
	)
	values('$color','$user_id','$entry_date')";

	odbc_exec($conn_db, $sql);

	if (!odbc_error()) {
		odbc_commit($conn_db);
		echo 1;
	} else {
		odbc_rollback($conn_db);

		echo 'fail';
	}
	odbc_close($conn_db);

	exit;
}  //Color End

if (isset($_GET['token']) && $_GET['token'] == 'new_color_edit_form') {

	require('../admin/connection.php');
	if (isset($_GET['sl'])) {
		$sl = $_GET['sl'];
	}
	$sql = "SELECT * FROM tbl_material_color where  sl=$sl";
	$rs = odbc_exec($conn_db, $sql);

	$sl 		= odbc_result($rs, 'sl');
	$color 	= odbc_result($rs, 'color');
	?>
    <!-- Color Edit Form -->

    <form id="new_color_edit_form">
        <input type="hidden" name="sql" value="new_color_edit_form_submit"/>
        <input type="hidden" name="sl" value="<?php echo $sl; ?>">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <div id="chk_mdl_code_available"></div>
        <div class="row-fluid">
            <table class="table table-condensed">
            
                <tr>
                    <td>COLOR</td>
                    <td><input type="text" name="color" value="<?php echo $color; ?>" id="color" class="form-control" required="required"></td>	
                </tr>

                
            </table>
        </div>
    </form>


    <!-- End Edit Form -->
    <?php
    exit;
}

if (isset($_POST['sql']) && $_POST['sql'] == 'new_color_edit_form_submit') { // COLOR SAVE
    require('../admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $Return = odbc_autocommit($conn_db, FALSE);
    $sl = trim($_POST['sl']);
    $color = trim($_POST['color']);
    

    $entry_date = date("Y-m-d");

    if ($color == "") {
        echo "Please Form Fillup Properly.";
        exit;
    }

    $sql = "UPDATE  tbl_material_color SET
            color='$color'
           WHERE  sl=$sl ";

    odbc_exec($conn_db, $sql);

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo 1;
    } else {
        odbc_rollback($conn_db);

        echo 'fail';
    }
    odbc_close($conn_db);

    exit;
} // MDL Material Save

function color_list() {
    ?>
    <div class="box">
        <div class="box-header">
            <span>COLOR LIST</span>
            <span class="btn btn-primary pull-right color_add" >New Color</span>
        </div>
        <div class="box-content">
    <?php
    require('admin/connection.php');

    $sql = "  SELECT * FROM tbl_material_color ";

    $rs = odbc_exec($conn_db, $sql);
    ?>
            <table class="table table-bordered table-condensed table-heading table-datatable" id="datatable-1">
                <thead>
                    <tr>
                        
                        <th>COLOR CODE</th>
                        <th>EDIT</th>
                    </tr>
                </thead>
                <tbody>
    <?php
    while (odbc_fetch_row($rs)) {
        $sl 		= odbc_result($rs, 'sl');
        $color 	= odbc_result($rs, 'color');
        
        	echo '<tr>
					
					<td>' . $color . '</td>
					<td><span class="btn btn-link color_edit" id="' . $sl . '"><i class="fa fa-edit"></i></span></td>
				 </tr>
				 ';
    }
    ?>
                </tbody>
            </table>
        </div><!--table-content-->
    </div><!--main-area-->

    <?php
}
?>

<?php
if (file_exists('../admin/auth.php')) {

    require('../admin/connection.php');
} else {

    require('admin/connection.php');
}
?>
<!-- color Entry Form -->
<div id="new_color_entry" style="display:none">
    <form id="new_color_entry_form">
        <input type="hidden" name="sql" value="new_color_entry_form_submit"/>
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <div id="chk_mdl_code_available"></div>
        <div class="row-fluid">
            <table class="table table-condensed">
                
                
                <tr>
                    <td>COLOR CODE</td>
                    <td><input type="text" name="color" id="color" class="form-control" required="required"></td>	
                </tr>
                  
            </table>
        </div>
    </form>
</div>



<div id="new_color_edit" style="display: none;" >
</div>

<script>
    $(function () {

        /****** GDS 
         * Add abid
         * date 27 4 2016
         * ***/

        $('body').on('click', '.color_add', function () {
            $('#new_color_entry').dialog({
                modal: "true",
                height: "auto",
                width: "auto",
                title: "NEW COLOR ENTRY FORM",
                buttons: {
                    "save": function () {
                        new_color_entry_save();
                    },
                    "Reset": function () {
                        $("#new_color_entry_form").each(function () {
                            this.reset();
                        });
                    },
                    "Close": function () {
                        $(this).dialog("close");
                    }

                }
            });
        });


        function new_color_entry_save() {
            var url = "techsheet/color_setup.php"; // the script where you handle the form input.
            var form_data = $("#new_color_entry_form").serialize();
            $.ajax({
                type: "POST",
                url: url,
                data: form_data, // serializes the form's colors.
                success: function (data)
                {
                    var d = parseInt(data);
                    if (d === 1) {
                        alert("Save Successfully");
                        $("#new_color_entry_form").each(function () {
                            
                            this.reset();
                        });
                        location.reload();
                    } else {
                        alert(data);
                    }
                }
            });
            return false; // avoid to execute the actual submit of the form.
        }



        $('body').on('click', '.color_edit', function () {
            var sl = $(this).attr('id');

            var url = "techsheet/color_setup.php"; // the script where you handle the form input.
            $.ajax({
                url: url,
                type: 'get',
                data: {token: "new_color_edit_form", sl: sl},
                success: function (result) {
                    console.log(result);
                    $("#new_color_edit").html(result);
                },
                complete: function () {

                    $('#new_color_edit').dialog({
                        modal: "true",
                        height: "auto",
                        width: "auto",
                        title: "COLOR EDIT FORM",
                        buttons: {
                            "Update": function () {
                                color_update();
                            },
                            "Reset": function () {
                                $("#new_color_edit_form").each(function () {
                                    this.reset();
                                });
                            },
                            "Close": function () {
                                $(this).dialog("close");
                            }
                        }
                    });
                }
            });
        });



        function color_update() {
            var url = "techsheet/color_setup.php"; // the script where you handle the form input.
            var form_data = $("#new_color_edit_form").serialize();
            $.ajax({
                type: "POST",
                url: url,
                data: form_data, // serializes the form's colors.
                success: function (data)
                {
                    var d = parseInt(data);
                    if (d === 1) {
                        alert("Update Successfully");
                        location.reload();
                        $("#new_color_edit_form").each(function () {
                            this.reset();
                        });
                    } else {
                        alert(data);
                    }
                }
            });
            return false; // avoid to execute the actual submit of the form.
        }

        /*** END GDS **/


    });
</script> 