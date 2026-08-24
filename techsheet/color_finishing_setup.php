
<?php
if (file_exists('../admin/auth.php')) {
	require('../admin/auth.php');
	require('../admin/connection.php');
}

if(isset($_GET['token']) && $_GET['token']=="color_finishing_list"){
	$color=$_GET['color'];
	
	$sql="SELECT * FROM [tbl_color_finishing] WHERE color='$color' ORDER BY color_finishing";
	$r=odbc_exec($conn_db, $sql);
	while(odbc_fetch_row($r)){
		$color_finishing=odbc_result($r, "color_finishing");
		echo '<option value="'.$color_finishing.'">'.$color_finishing.'</option>';
	}
	
	exit;
}

if(isset($_GET['token']) && $_GET['token']=="color_finishing_li"){
	$color=$_GET['color'];
	
	$sql="SELECT * FROM [tbl_color_finishing] WHERE color='$color' ORDER BY color_finishing";
	$r=odbc_exec($conn_db, $sql);
	while(odbc_fetch_row($r)){
		$color_finishing=odbc_result($r, "color_finishing");
		echo '<li><input type="checkbox"  value="'.$color_finishing.'" />'.$color_finishing.'</li>';
	}
	
	exit;
}
if (isset($_POST['sql']) && $_POST['sql'] == 'new_color_finishing_entry_form_submit') { // MDL Partcode SAVE
	require('../admin/connection.php');

	$user_id = $_SESSION['SESS_MEMBER_ID'];

	$Return = odbc_autocommit($conn_db, FALSE);

	$color		= trim($_POST['color']);
	$color_finishing		= trim($_POST['color_finishing']);

	$entry_date = date("Y-m-d");

	if ($color_finishing == "" || $color == "" ) {
		echo "Please Form Fillup Properly.";
		exit;
	}

	if (odbc_num_rows(odbc_exec($conn_db, "SELECT * FROM [tbl_color_finishing] WHERE color='$color' AND color_finishing='$color_finishing'")) > 0) {
		echo 'color_finishing Code "' . $color_finishing . '" Already Exists';
		exit;
	}

	$sql = "INSERT INTO [tbl_color_finishing]
	(  [color], [color_finishing]
	,[entry_by]
	,[entry_date]
	
	)
	values('$color','$color_finishing','$user_id','$entry_date')";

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

if (isset($_GET['token']) && $_GET['token'] == 'new_color_finishing_edit_form') {

	require('../admin/connection.php');
	if (isset($_GET['sl'])) {
		$sl = $_GET['sl'];
	}
	$sql = "SELECT * FROM tbl_color_finishing where sl=$sl";
	$rs = odbc_exec($conn_db, $sql);

	$sl 		= odbc_result($rs, 'sl');
	$color_finishing 	= odbc_result($rs, 'color_finishing');
	$color 	= odbc_result($rs, 'color');
	?>
    <!-- Material Edit Form -->

    <form id="new_color_finishing_edit_form">
        <input type="hidden" name="sql" value="new_color_finishing_edit_form_submit"/>
        <input type="hidden" name="sl" value="<?php echo $sl; ?>">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <div id="chk_mdl_code_available"></div>
        <div class="row-fluid">
            <table class="table table-condensed">
            
               
                <tr>
                    <td><label>COLOR</label></td>
                    </tr>
                    <tr>
                    <td>
                    	<SELECT  name="color" id="color" class="form-control" required="required">
                    		<option></option>
                    		<?php 
                    			$r=odbc_exec($conn_db, "SELECT * FROM tbl_material_color order by sl");
                    			
                    			while (odbc_fetch_row($r)){
                    				echo '<option value="'.odbc_result($r, "color").'" '.(odbc_result($r, "color")==$color? "SELECTED":"").' >'.odbc_result($r, "color").'</option>';
                    			}
                    			
                    		?>
                    	</SELECT>
                    
                    </td>	
                </tr>
                
                <tr>
                    <td><label>COLOR FINISHING</label></td>
                    </tr>
                    <tr>
                    <td><textarea  name="color_finishing" id="color_finishing" class="form-control" required="required" rows="5"><?php echo $color_finishing; ?></textarea></td>	
                </tr>
                  

                
            </table>
        </div>
    </form>


    <!-- End Edit Form -->
    <?php
    exit;
}

if (isset($_POST['sql']) && $_POST['sql'] == 'new_color_finishing_edit_form_submit') { // MDL Partcode SAVE
    require('../admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    $Return = odbc_autocommit($conn_db, FALSE);
    $sl = trim($_POST['sl']);
    $color_finishing = trim($_POST['color_finishing']);

    $color = trim($_POST['color']);

    $entry_date = date("Y-m-d");

    if ($color_finishing == "") {
        echo "Please Form Fillup Properly.";
        exit;
    }

    $sql = "UPDATE  [tbl_color_finishing] SET
             color_finishing='$color_finishing'
            ,color='$color'
           WHERE sl=$sl ";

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

function color_finishing_list() {
    ?>
    
    <div class="main-area">
        
    <div class="container my-4">
        <div class="card shadow">
             <div class="card-header d-flex justify-content-between align-items-center ">
                    <div class="card-header">
                        <h5 class="mt-6" style="text-align: center;">
                            COLOR WISE FINISHING LIST
                        </h5>
                    </div>
            <div class="mt-3">
                <button class="btn btn-primary btn-sm fw-bold color_finishing_add" title="Add New">
                     Add New
                </button>
                <!-- <button class="btn btn-outline-light btn-sm btn-close ms-2" title="Close">
                    <i class="fa fa-times"></i>
                </button> -->
            </div>
        </div>

        <div class="card-body">
            <?php
            require('admin/connection.php');
            $sql = "SELECT * FROM [tbl_color_finishing]";
            $rs = odbc_exec($conn_db, $sql);
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="datatable-1">
                    <thead class="table-dark">
                        <tr>
                            <th>COLOR</th>
                            <th>FINISHING</th>
                            <th>EDIT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while (odbc_fetch_row($rs)) {
                            $sl = odbc_result($rs, 'sl');
                            $color_finishing = odbc_result($rs, 'color_finishing');
                            $color = odbc_result($rs, 'color');
                            echo '
                            <tr>
                                <td>' . htmlspecialchars($color) . '</td>
                                <td>' . htmlspecialchars($color_finishing) . '</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary color_finishing_edit" id="' . $sl . '" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </button>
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
<!-- color_finishing Entry Form -->
<div id="new_color_finishing_entry" style="display:none">
    <form id="new_color_finishing_entry_form">
        <input type="hidden" name="sql" value="new_color_finishing_entry_form_submit"/>
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
        <div id="chk_mdl_code_available"></div>
        <div class="row-fluid">
            <table class="table table-condensed">
                
                
                <tr>
                    <td><label>COLOR</label></td>
                    </tr>
                    <tr>
                    <td>
                    	<SELECT  name="color" id="color" class="form-control" required="required">
                    		<option></option>
                    		<?php 
                    			$r=odbc_exec($conn_db, "SELECT * FROM tbl_material_color");
                    			
                    			while (odbc_fetch_row($r)){
                    				echo '<option value="'.odbc_result($r, "color").'">'.odbc_result($r, "color").'</option>';
                    			}
                    			
                    		?>
                    	</SELECT>
                    
                    </td>	
                </tr>
                
                <tr>
                    <td><label>COLOR FINISHING</label></td>
                    </tr>
                    <tr>
                    <td><textarea name="color_finishing" id="color_finishing" class="form-control" required="required" rows="5"></textarea></td>	
                </tr>
                  
            </table>
        </div>
    </form>
</div>



<div id="new_color_finishing_edit" style="display: none;" >
</div>

<script>
    $(function () {

        

        $('body').on('click', '.color_finishing_add', function () {
            $('#new_color_finishing_entry').dialog({
                modal: "true",
                height: "auto",
                width: "400px",
                title: "NEW COLOR FINISHING ENTRY FORM",
                buttons: {
                    "save": function () {
                        new_color_finishing_entry_save();
                    },
                    "Reset": function () {
                        $("#new_color_finishing_entry_form").each(function () {
                            this.reset();
                        });
                    },
                    "Close": function () {
                        $(this).dialog("close");
                    }

                }
            });
        });


        function new_color_finishing_entry_save() {
            var url = "techsheet/color_finishing_setup.php"; // the script where you handle the form input.
            var form_data = $("#new_color_finishing_entry_form").serialize();
            $.ajax({
                type: "POST",
                url: url,
                data: form_data, // serializes the form's color_finishings.
                success: function (data)
                {
                    var d = parseInt(data);
                    if (d === 1) {
                        alert("Save Successfully");
                        $("#new_color_finishing_entry_form").each(function () {
                            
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



        $('body').on('click', '.color_finishing_edit', function () {
            var sl = $(this).attr('id');

            var url = "techsheet/color_finishing_setup.php"; // the script where you handle the form input.
            $.ajax({
                url: url,
                type: 'get',
                data: {token: "new_color_finishing_edit_form", sl: sl},
                success: function (result) {
                    console.log(result);
                    $("#new_color_finishing_edit").html(result);
                },
                complete: function () {

                    $('#new_color_finishing_edit').dialog({
                        modal: "true",
                        height: "auto",
                         width: "400px",
                        title: "COLOR FINISHING EDIT FORM",
                        buttons: {
                            "Update": function () {
                                color_finishing_update();
                            },
                            "Reset": function () {
                                $("#new_color_finishing_edit_form").each(function () {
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



        function color_finishing_update() {
            var url = "techsheet/color_finishing_setup.php"; // the script where you handle the form input.
            var form_data = $("#new_color_finishing_edit_form").serialize();
            $.ajax({
                type: "POST",
                url: url,
                data: form_data, // serializes the form's color_finishings.
                success: function (data)
                {
                    var d = parseInt(data);
                    if (d === 1) {
                        alert("Update Successfully");
                        location.reload();
                        $("#new_color_finishing_edit_form").each(function () {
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