<?php
/* * *
 * User  Manage
 *
 * * */

function user_list() {
include('admin/connection.php');

$sql = "SELECT * FROM tbl_user";

$rs = odbc_exec($conn_db, $sql);
if (!$rs) {
exit("Error in SQL" . $rs);
}
$count = odbc_num_rows($rs);
?>

<div class="main-area">
    <div class="table-content"><div  class="row-fluid">
            <div class="span12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4>USER LIST</h4>
                    </div>
                    <div class="panel-body">

                        <table class="table table-condensed table-datatable table-hover table-heading" id="datatable-1">
                            <thead>
                                <tr>
                                    <th>SL.</th>
                                    <th>User ID</th>
                                    <th>User Name</th>
                                    <th>email Address</th>
                                    <th>Privilege</th>
                                    <th>Working Area</th>
                                    <th>Action</th></tr>	</thead>
                            <tbody>
                                <?php
                                while (odbc_fetch_row($rs)) {
                                $sl = odbc_result($rs, "sl");
                                $user_id = odbc_result($rs, "user_id");
                                $user_name = odbc_result($rs, "user_name");
                                $user_email = odbc_result($rs, "user_email");
                                $user_level = odbc_result($rs, "user_level");
                                $user_area = odbc_result($rs, "user_area");

                                //	echo '<div id="divid_'.$sl.'" class="row-fluid">';

                                echo '<tr><td>' . $sl;
                                echo '</td><td>' . $user_id;
                                echo '</td><td>' . mb_strtoupper($user_name);
                                echo '</td><td>' . $user_email;
                                echo '</td><td>' . $user_level;
                                echo '</td><td>' . $user_area;
                                echo '</td><td><form method="POST" action="home.php" name="user_edit"><input type="hidden" name="sql" value="user_edit" ><input type="hidden" name="sl" value="' . $sl . '"><input type="submit" name="submit" value="Edit"></form></tr>';
                                }
                                echo '</tbody></table></div>';
                                }

                                function user_entry_form() {
                                require("admin/connection.php");
                                ?>	
                            <div class="sidebar">

                                <ul>				
                                    <li>
                                        <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                    </li>
                                    <li>
                                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                    </li>


                                </ul>
                            </div>
                            <div class="main-area">
                                <div class="table-content">
                                    <div class="row-fluid">
                                        <div class="col-md-6" id="add_user">
                                            <div class="widget">
                                                <div class="widget-title">
                                                    <h5>User Entry Form</h5>
                                                </div>

                                                <div class="padded">					

                                                    <table ><tr>
                                                        <form id="user_entry" method="POST" action="home.php" name="add_user_query">
                                                            <input type="hidden"  name="sql" value="add_user_query">
                                                            <input type="hidden"  name="action" value="save_user">
                                                            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                                                            <td>User ID</td>
                                                            <td><input type="text" class="input-large" name="user_id" required="required" ></td></tr>
                                                            <tr><td>User Name</td>
                                                                <td><input type="text" class="input-large" name="user_name" required="required" ></td></tr>
                                                            <tr><td>Email</td>
                                                                <td><input type="email" style="margin-top: 8px; height:30px;" class="input-large" name="user_email" email="email" ><td></tr>
                                                            <tr><td>Password</td>
                                                                <td><input type="password" style="margin-top: 8px; height:30px;" class="input-large" name="user_pass" id="password"  ><td></tr>
                                                            <tr><td>Confirm Password</td>
                                                                <td><input type="password" style="margin-top: 8px; height:30px;" class="input-large" name="user_pass_confirm" id="confirm_password" ><td></tr>
                                                            <tr><td>Level</td>
                                                                <td><select name="user_level" >
                                                                        <option value="user">User</option>
                                                                        <option value="viewer">Viewer</option>
                                                                        <option value="admin">Admin</option>
                                                                        <option value="IM Admin">IM Admin</option>
                                                                        <option value="OM Admin">OM Admin</option>
                                                                        <option value="QC Admin">QC Admin</option>

                                                                    </select>
                                                                </td></tr><tr><td>Area</td><td><select name="user_area" required id="user_area">
                                                                        <option></option>
                                                                        <option value="IM">IM</option>
                                                                        <option value="OM">OM</option>
                                                                        <option value="PD">PD</option>
                                                                        <option value="Costing">Costing</option>
                                                                        <option value="QC">QC</option>
                                                                        <option value="MRP Admin">MRP Admin</option>
                                                                        <option value="MRP User">MRP User</option>
                                                                        <option value="agent">Agent</option>
                                                                        <option value="ALL">ALL</option>
                                                                        <option value="Commercial">Commercial</option>
                                                                        <option value="Testing">Testing</option>

                                                                    </select>
                                                                </td></tr><tr><td></td><td><button type="submit" name="submit" value="save">add </button></td></tr></table></div>';
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="privilege_setup">
                                            <div class="widget">
                                                <div class="widget-title">
                                                    MENU PRIVILEGE
                                                </div>
                                                <div class="padded">
                                                    <div class="menu_box" style="overflow:auto;">
                                                        <?php
                                                        privilege_setup();
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4" style="display:none;" id="cust">
                                        <div class="widget">
                                            <div class="widget-title">
                                                Customer List 
                                            </div>
                                            <div class="padded">
                                                <div class="menu_box" style="overflow:auto;">
                                                    <?php
                                                    $sql = "select distinct agent_responsible from tbl_customer";
                                                    $sql = "select cust_code, cust_name, agent_responsible from tbl_customer where agent_responsible is not null and agent_responsible!=''";
                                                    $ra = odbc_exec($conn_db, $sql);

                                                    $cust = array(
                                                    'customer' => array(),
                                                    'agent' => array()
                                                    );

                                                    while (odbc_fetch_row($ra)) {

                                                    $cust['customer'][odbc_result($ra, 'cust_code')]['cust_code'] = odbc_result($ra, 'cust_code');
                                                    $cust['customer'][odbc_result($ra, 'cust_code')]['cust_name'] = odbc_result($ra, 'cust_name');
                                                    $cust['agent'][odbc_result($ra, 'agent_responsible')][] = odbc_result($ra, 'cust_code');
                                                    }


                                                    $x = array_keys($cust['agent']);
                                                    ?>
                                                    <table class="table table-condensed table-datatable table-heading" >
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 0;
                                                            foreach ($x as $agent_responsible) {
                                                            echo '<tr><td><h4 ><input type="checkbox" id="' . $i . '" class="agent_chk"><span  id="' . $agent_responsible . '">' . $agent_responsible . '</span></h4></td></tr>';
                                                            foreach ($cust['agent'][$agent_responsible] as $ag) {
                                                            echo "<tr><td style='padding-left: 20px;'><input type='checkbox'  class='" . $i . "'  name='cust_code[]' value='" . $cust['customer'][$ag]['cust_code'] . "'>
						 " . ($cust['customer'][$ag]['cust_code']) . " - " . ($cust['customer'][$ag]['cust_name']) . "</td></tr>";
                                                            }
                                                            $i++;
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

                            </form>

                            <script type="text/javascript">
                                $(function () {

                                    $("#cust").show("slow");
                                    $("#add_user").addClass("col-md-4");
                                    $("#add_user").removeClass("col-md-6");
                                    $("#privilege_setup").addClass("col-md-4");
                                    $("#privilege_setup").removeClass("col-md-6");

//                                        $("body").on("change", "#user_area", function () {
//                                            if ($(this).val() == "IM") {
//                                                $("#cust").show("slow");
//                                                $("#add_user").addClass("col-md-4");
//                                                $("#add_user").removeClass("col-md-6");
//                                                $("#privilege_setup").addClass("col-md-4");
//                                                $("#privilege_setup").removeClass("col-md-6");
//                                            } else {
//                                                $("#cust").hide("slow");
//                                                $("#add_user").addClass("col-md-6");
//                                                $("#add_user").removeClass("col-md-4");
//                                                $("#privilege_setup").addClass("col-md-6");
//                                                $("#privilege_setup").removeClass("col-md-4");
//                                            }
//                                        });

                                    $(".agent_chk").on("click", function () {

                                        if ($(this).is(":checked")) {
                                            var className = $(this).attr('id');
                                            console.log(className);
                                            $("." + className).prop('checked', true);

                                        } else {
                                            var className = $(this).attr('id');
                                            console.log(className);
                                            $("." + className).prop('checked', false);

                                        }

                                    })
                                });
                            </script>

                            <?php
                            }

                            function user_save() {
                            include('admin/connection.php');
                            $user_id = $_SESSION['SESS_MEMBER_ID'];

                            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                            $msg = "Form Already Submitted ";
                            message($msg);
                            return false;
                            endif;
                            $_SESSION['prevFormID'] = $_POST['user_from_id'];
                            $Return = odbc_autocommit($conn_db, FALSE);

                            $action = $_POST['action'];
                            $user_id = $_POST['user_id'];
                            $user_name = $_POST['user_name'];
                            $user_pass = md5($_POST['user_pass']);
                            $user_email = $_POST['user_email'];
                            $user_level = $_POST['user_level'];
                            $user_area = $_POST['user_area'];
                            $entry_date = date("Y-m-d");
                            if (isset($action) && $action == 'save_user') {

                            $sql = "INSERT INTO [tbl_user]
                                       ([user_id],[user_name],[user_email],[user_pass],[user_level],[user_area])
                                    VALUES('$user_id','$user_name','$user_email','$user_pass','$user_level','$user_area') ";
                            odbc_exec($conn_db, $sql);


                            if (isset($_POST['menu'])) {
                            $menu_val = '';
                            foreach ($_POST['menu'] as $menus => $menu) {
                            $menu = TRIM($menu);
                            $menu_val.="('$user_id',$menu,'$entry_date') ,";
                            }
                            $menu_val = rtrim($menu_val, ",");

                            $SQL = "INSERT INTO [tbl_menu_previlize]
                                                ([user_id],[menu],[entry_date])
                                            VALUES
                                                $menu_val";

                            odbc_exec($conn_db, $SQL);
                            }


                            //Customer Access 
                            if (isset($_POST['cust_code'])) {
                            $user = filter_input(INPUT_POST, 'user_id');
                            $customer = $_POST['cust_code'];
                            $val = '';

                            foreach ($customer as $k => $v) {
                            $val.="('$user','$v','$user_id'), ";
                            }
                            $val = rtrim($val, ", ");
                            $sql = "INSERT INTO tbl_customer_access([user_id],[cust_code],[entry_by]) values" . $val;

                            odbc_exec($conn_db, $sql);
                            }
                            // End customer access part

                            if (!odbc_error()) {
                            odbc_commit($conn_db);
                            echo '<script language="javascript">	alert("User ' . $user_name . ' Save Successfully");	</script>';
                            } else
                            odbc_rollback($conn_db);
                            odbc_close($conn_db);
                            }

                            exit;
                            }

                            function user_edit_form() {

                            include('admin/connection.php');

                            $sl = $_POST['sl'];
                            if (isset($sl)) {

                            $sql = "SELECT * FROM tbl_user where sl=$sl";

                            $rs = odbc_exec($conn_db, $sql);
                            if (!$rs) {
                            exit("Error in SQL" . $rs);
                            }

                            $count = odbc_num_rows($rs);
                            ?>

                            <div class="sidebar">

                                <ul>				
                                    <li>
                                        <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                    </li>
                                    <li>
                                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                    </li>


                                </ul>
                            </div>


                            <div class="main-area">
                                <div class="table-content">
                                    <div class="container-fluid">
                                        <div class="row-fluid">
                                            <div class="col-md-4">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <h5>User Update Form</h5>
                                                    </div>

                                                    <div class="padded">					
                                                        <?php
                                                        while (odbc_fetch_row($rs)) {
                                                        $sl = odbc_result($rs, "sl");
                                                        $user_id = odbc_result($rs, "user_id");
                                                        $user_name = odbc_result($rs, "user_name");
                                                        $user_email = odbc_result($rs, "user_email");
                                                        $user_level = odbc_result($rs, "user_level");
                                                        $user_area = odbc_result($rs, "user_area");
                                                        ?>

                                                        <table ><tr>
                                                            <form id="user_update_form" method="POST" action="home.php" name="update_user_query">
                                                                <input type="hidden"  name="sql" value="update_user_query">
                                                                <input type="hidden"  name="action" value="update_user">
                                                                <input type="hidden"  name="sl" value="<?php echo $sl; ?>">

                                                                <td>User ID</td>
                                                                <td><input type="text" class="input-150" name="user_id" required="required" value="<?php echo $user_id; ?>" ></td></tr>
                                                                <tr><td>User Name</td>
                                                                    <td><input type="text" class="input-300" name="user_name" required="required" value="<?php echo $user_name; ?>"></td></tr>
                                                                <tr><td>Email</td>
                                                                    <td><input type="email" style="margin-top: 8px; height:30px;" class="input-500" name="user_email"  value="<?php echo $user_email; ?>"><td></tr>
                                                                <tr><td>Password</td>
                                                                    <td><input type="password" style="margin-top: 8px; height:30px;" class="input-500" name="user_pass" id="password"   ><td></tr>
                                                                <tr><td>Confirm Password</td>
                                                                    <td><input type="password"style="margin-top: 8px; height:30px;" class="input-500" name="user_pass_confirm"  id="confirm_password" ><td></tr>
                                                                <tr><td>Contact</td>
                                                                    <td><select name="user_level" >
                                                                            <option value="<?php echo $user_level; ?>"><?php echo $user_level; ?></option>
                                                                            <option value="user">User</option>
                                                                            <option value="viewer">Viewer</option>
                                                                            <option value="admin">Admin</option>
                                                                            <option value="IM Admin">IM Admin</option>
                                                                            <option value="OM Admin">OM Admin</option>
                                                                            <option value="QC Admin">QC Admin</option>
                                                                        </select>
                                                                    </td></tr>

                                                                <tr><td>Area</td>
                                                                    <td><select name="user_area" >
                                                                            <option value="<?php echo $user_area; ?>"><?php echo $user_area; ?></option>
                                                                            <option value="IM">IM</option>
                                                                            <option value="OM">OM</option>
                                                                            <option value="PD">PD</option>
                                                                            <option value="Costing">Costing</option>
                                                                            <option value="MRP Admin">MRP Admin</option>
                                                                            <option value="MRP User">MRP User</option>
                                                                            <option value="ALL">ALL</option>
                                                                            <option value="QC">QC</option>
                                                                            <option value="agent">Agent</option>
                                                                            <option value="Commercial">Commercial</option>
                                                                            <option value="Testing">Testing</option>
                                                                        </select>
                                                                    </td></tr>

                                                                <tr><td></td><td><button type="submit" name="submit" value="Update"> Update </button></td></tr></table>

                                                        <?php } ?>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        MENU PRIVILEGE
                                                    </div>

                                                    <div class="padded menu_box" style="overflow:auto;">
                                                        <?PHP
                                                        $sql = "select menu FROM [tbl_menu_previlize] where user_id='$user_id'";

                                                        $mnu_pre = odbc_exec($conn_db, $sql);

                                                        $privi = array();
                                                        while (odbc_fetch_row($mnu_pre)) {
                                                        $privi[] = odbc_result($mnu_pre, "menu");
                                                        }

                                                        $query = "SELECT id, label, link, parent FROM tbl_menu ORDER BY parent, sort, label";
                                                        $rs = odbc_exec($conn_db, $query);
                                                        $menu = array(
                                                        'items' => array(),
                                                        'parents' => array()
                                                        );

                                                        while (odbc_fetch_row($rs)) {

                                                        // Creates entry into items array with current menu item id ie. $menu['items'][1]
                                                        $menu['items'][odbc_result($rs, 'id')]['id'] = odbc_result($rs, 'id');
                                                        $menu['items'][odbc_result($rs, 'id')]['label'] = odbc_result($rs, 'label');
                                                        $menu['items'][odbc_result($rs, 'id')]['link'] = odbc_result($rs, 'link');
                                                        $menu['items'][odbc_result($rs, 'id')]['parent'] = odbc_result($rs, 'parent');
                                                        // Creates entry into parents array. Parents array contains a list of all items with children
                                                        $menu['parents'][odbc_result($rs, 'parent')][] = odbc_result($rs, 'id');
                                                        }

                                                        function buildMenuList($parent, $menu, $privi) {
                                                        $html = "";

                                                        if (isset($menu['parents'][$parent])) {

                                                        $html .= '<ul>';

                                                        foreach ($menu['parents'][$parent] as $itemId) {
                                                        if (!isset($menu['parents'][$itemId])) {
                                                        $html .= "<li><input type='checkbox' " . (in_array($menu['items'][$itemId]['id'], $privi) ? "checked" : "") . "  class='child' name='menu[]' value='" . $menu['items'][$itemId]['id'] . "'>" . $menu['items'][$itemId]['label'] . "</li> ";
                                                        }
                                                        if (isset($menu['parents'][$itemId])) {
                                                        $html .= '<li ><input type="checkbox" class="parent" name="menu[]"  ' . (in_array($menu['items'][$itemId]['id'], $privi) ? "checked" : "") . '  value="' . $menu['items'][$itemId]['id'] . '">' . $menu['items'][$itemId]['label'] . '';

                                                        $html .= buildMenuList($itemId, $menu, $privi);

                                                        $html .= "</li>";
                                                        }
                                                        }
                                                        $html .= "</ul> ";
                                                        }
                                                        return $html;
                                                        }
                                                        ?>

                                                        <script>
                                                            $(function () {
                                                                var name = '';

                                                                $("input.child[type=checkbox]").click(function () {
                                                                    $(this).closest('ul').prev().prop("checked", this.checked);

                                                                });

                                                            });
                                                        </script>

                                                        <div class="tree well">
                                                            <?php
                                                            echo buildMenuList(0, $menu, $privi);
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        CUSTOMER PRIVILEGE
                                                    </div>

                                                    <div class="padded menu_box" style="overflow:auto;">
                                                        <?php
                                                        $privilige_customer = array();
                                                        $psql = "SELECT * FROM tbl_customer_access WHERE user_id='$user_id'";
                                                        $pr = odbc_exec($conn_db, $psql);
                                                        while (odbc_fetch_row($pr)) {
                                                        $privilige_customer[] = odbc_result($pr, "cust_code");
                                                        }
                                                        $sql = "select cust_code, cust_name, agent_responsible from tbl_customer where agent_responsible is not null and agent_responsible!=''";
                                                        $ra = odbc_exec($conn_db, $sql);

                                                        $cust = array(
                                                        'customer' => array(),
                                                        'agent' => array()
                                                        );

                                                        while (odbc_fetch_row($ra)) {

                                                        $cust['customer'][odbc_result($ra, 'cust_code')]['cust_code'] = odbc_result($ra, 'cust_code');
                                                        $cust['customer'][odbc_result($ra, 'cust_code')]['cust_name'] = odbc_result($ra, 'cust_name');
                                                        $cust['agent'][odbc_result($ra, 'agent_responsible')][] = odbc_result($ra, 'cust_code');
                                                        }

                                                        $x = array_keys($cust['agent']);
                                                        ?>
                                                        <table class="table table-condensed table-datatable table-heading" >
                                                            <thead>
                                                                <tr>
                                                                    <th></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $i = 0;
                                                                foreach ($x as $agent_responsible) {
                                                                echo '<tr><td><h4 ><input type="checkbox" id="' . $i . '" class="agent_chk"><span  id="' . $agent_responsible . '">' . $agent_responsible . '</span></h4></td></tr>';
                                                                foreach ($cust['agent'][$agent_responsible] as $ag) {
                                                                echo "<tr><td style='padding-left: 20px;'><input type='checkbox'  class='" . $i . "'  name='cust_code[]' value='" . $cust['customer'][$ag]['cust_code'] . "' " . (in_array($cust['customer'][$ag]['cust_code'], $privilige_customer) ? 'checked' : '') . ">
                                                                                         " . ($cust['customer'][$ag]['cust_code']) . " - " . ($cust['customer'][$ag]['cust_name']) . "</td></tr>";
                                                                }
                                                                $i++;
                                                                }
                                                                ?>
                                                            </tbody></table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script type="text/javascript">
                                $(function () {

                                    $("body").on("change", "#user_area", function () {
                                        if ($(this).val() == "IM") {
                                            $("#cust").show("slow");
                                            $("#add_user").addClass("col-md-4");
                                            $("#add_user").removeClass("col-md-6");
                                            $("#privilege_setup").addClass("col-md-4");
                                            $("#privilege_setup").removeClass("col-md-6");
                                        } else {
                                            $("#cust").hide("slow");
                                            $("#add_user").addClass("col-md-6");
                                            $("#add_user").removeClass("col-md-4");
                                            $("#privilege_setup").addClass("col-md-6");
                                            $("#privilege_setup").removeClass("col-md-4");
                                        }
                                    });

                                    $(".agent_chk").on("click", function () {

                                        if ($(this).is(":checked")) {
                                            var className = $(this).attr('id');
                                            console.log(className);
                                            $("." + className).prop('checked', true);

                                        } else {
                                            var className = $(this).attr('id');
                                            console.log(className);
                                            $("." + className).prop('checked', false);

                                        }

                                    })
                                });
                            </script>

                            <?php
                            echo '</div>';


                            echo '</form>';
                            }
                            }

                            function user_update() {

                            include('admin/connection.php');
                            $Return = odbc_autocommit($conn_db, FALSE);

                            $action = $_POST['action'];
                            $sl = $_POST['sl'];
                            $user_id = $_POST['user_id'];
                            $user_email = $_POST['user_email'];
                            $user_name = $_POST['user_name'];
                            $user_pass = md5($_POST['user_pass']);
                            $user_level = $_POST['user_level'];
                            $user_area = $_POST['user_area'];
                            $entry_date = DATE("Y-m-d");
                            if (isset($action) && $action == 'update_user') {
                            /*       $sql = "UPDATE tbl_user
                              SET
                              user_id='$user_id'
                              ,user_name='$user_name'
                              ,user_email='$user_email'
                              ,user_pass='$user_pass'
                              ,user_level='$user_level'
                              ,user_area='$user_area'
                              WHERE sl=$sl
                              ";
*/
                              $sql = "UPDATE tbl_user 
                            SET
                            user_id = '$user_id'
                            , user_name = '$user_name'
                            , user_email = '$user_email'
                            , user_level = '$user_level'
                            , user_area = '$user_area'
                            WHERE sl = $sl
                            ";

                                    odbc_exec($conn_db, $sql);


                                    if (isset($_POST['menu'])) {
                                        odbc_exec($conn_db, "DELETE FROM tbl_menu_previlize WHERE user_id = '$user_id'");

                                        $menu_val = '';
                                        foreach ($_POST['menu'] as $menus => $menu) {
                                            $menu = TRIM($menu);
                                            $menu_val.="('$user_id', $menu, '$entry_date'), ";
                                        }
                                        $menu_val = rtrim($menu_val, ", ");

                                        $SQL = "INSERT INTO [tbl_menu_previlize]
                            ([user_id]
                            , [menu]
                            , [entry_date])
                            VALUES
                            $menu_val";

                                        $SQL;
                                        odbc_exec($conn_db, $SQL);
                                    }

                                    //Customer Access 
                                    if (isset($_POST['cust_code'])) {
                                        $sql = "DELETE FROM tbl_customer_access WHERE user_id = '$user_id'";
                                        odbc_exec($conn_db, $sql);
                                        $user = filter_input(INPUT_POST, 'user_id');
                                        $customer = $_POST['cust_code'];
                                        $val = '';

                                        foreach ($customer as $k => $v) {
                                            $val.="('$user', '$v', '$user_id'), ";
                                        }
                                        $val = rtrim($val, ", ");
                                        $sql = "INSERT INTO tbl_customer_access([user_id], [cust_code], [entry_by]) values" . $val;

                                        odbc_exec($conn_db, $sql);
                                    }
                                    // End customer access part




                                    if (!odbc_error()) {
                                        odbc_commit($conn_db);
                                        echo '<script language="javascript">	alert("User ' . $user_name . ' Update Successfully");	</script>';
                                    } else
                                        odbc_rollback($conn_db);

                                    odbc_close($conn_db);
                                }
                            }

                            /* Privilege Setup */

                            function privilege_setup() {

                                require('admin/connection.php');

                                $query = "SELECT id, label, link, parent FROM tbl_menu ORDER BY parent, sort, label";

                                $rs = odbc_exec($conn_db, $query);

                                $menu = array(
                                    'items' => array(),
                                    'parents' => array()
                                );

                                while (odbc_fetch_row($rs)) {

                                    // Creates entry into items array with current menu item id ie. $menu['items'][1]
                                    $menu['items'][odbc_result($rs, 'id')]['id'] = odbc_result($rs, 'id');
                                    $menu['items'][odbc_result($rs, 'id')]['label'] = odbc_result($rs, 'label');
                                    $menu['items'][odbc_result($rs, 'id')]['link'] = odbc_result($rs, 'link');
                                    $menu['items'][odbc_result($rs, 'id')]['parent'] = odbc_result($rs, 'parent');
                                    // Creates entry into parents array. Parents array contains a list of all items with children
                                    $menu['parents'][odbc_result($rs, 'parent')][] = odbc_result($rs, 'id');
                                }

                                function buildMenuList($parent, $menu) {
                                    $html = "";

                                    if (isset($menu['parents'][$parent])) {

                                        $html .= '<ul>';

                                        foreach ($menu['parents'][$parent] as $itemId) {
                                            if (!isset($menu['parents'][$itemId])) {
                                                $html .= "<li><input type = 'checkbox' class = 'child' name = 'menu[]' value = '" . $menu['items'][$itemId]['id'] . "'>" . $menu['items'][$itemId]['label'] . "</li> ";
                                            }
                                            if (isset($menu['parents'][$itemId])) {
                                                $html .= '<li ><input type="checkbox" class="parent" name="menu[]" value="' . $menu['items'][$itemId]['id'] . '">' . $menu['items'][$itemId]['label'] . '';

                                                $html .= buildMenuList($itemId, $menu);

                                                $html .= "</li>";
                                            }
                                        }
                                        $html .= "</ul> ";
                                    }
                                    return $html;
                                }

                                echo '<div class="tree well">';
                                echo buildMenuList(0, $menu);
                                echo'</div>';
                            }

                            /*                             * *
                             * User  Manage
                             *
                             * * */
                            ?>


                            <script>
                                $(document).ready(function () {
                                    var name = '';

                                    $("input.child[type = checkbox]").click(function () {
                                        $(this).closest('ul').prev().prop("checked", this.checked);

                                    });

                                    resizeDiv();

                                    window.onresize = function (event) {
                                        resizeDiv();
                                    }

                                    function resizeDiv() {
                                        vpw = $(window).width();
                                        vph = $(window).height() - 200;
                                        $(".menu_box").css({"height": vph});

                                    }

                                });

                            </script>
							

<?php							
/* * *
* Customer Inspection and Testing Manage.
* mojjammal
* * */
function customer_list_for_ti() {
	include('admin/connection.php');
	$sql = "SELECT tc.sl, tc.cust_code, tc.cust_name, tc.apex_code, tc.cust_Country, tc.currency, tcrs.insp_required, tcrs.test_required, tcrs.season, tcrs.season_year
	FROM tbl_customer tc
	LEFT OUTER JOIN tbl_customer_required_status tcrs ON tc.cust_code = tcrs.cust_code
	WHERE tc.cust_code IS NOT NULL 
	ORDER BY tc.cust_code ASC";
	$rs = odbc_exec($conn_db, $sql);
	if (!$rs) {
		exit("Error in SQL" . $rs);
	}
	$count = odbc_num_rows($rs);
	?>
	<form method="POST" action="home.php" name="cust_insp_test_requ">
	<input type="hidden" name="sql" value="cust_insp_test_requ" >
	<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
	<div class="sidebar">
		<ul>
			<li style="text-align: center;"><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li style="text-align: center;"><a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a></li>
			<li style="text-align: center;">
				<div style="color: #ACACAC; text-align: center;" id="loading">
					<img src="images/loading_transparent.gif"><br /> loading..
				</div>
			</li>
			<div id="load" class="table-responsive"></div>
		</ul>
	</div>
	<div class="main-area">
	<div class="table-content"><div  class="row-fluid">
	<div class="span12">
	<div class="panel panel-default">
	<div class="panel-heading"><h4>CUSTOMER LIST</h4></div>
	<div class="panel-body">
	<div>
		<div class="pull-right">		
			SELECT SEASON FOR INSPECTION AND TESTING: 
			<select class="input-mini" name="season" id="season" required>
				<option value="SS">SS</option>
				<option value="AW">AW</option>
			</select>
			<select class="input-mini" name="season_year" id="season_year" required>
				<?php
				$i = date("y") - 1;
				$j = date("y") + 3;
				for ($i; $i < ($j); $i++) {
					echo '<option value="' . $i . '">' . $i . '</option>';
				}
				?>
			</select>
		</div>
	</div>
	<table class="table table-condensed table-datatable table-hover table-heading" id="datatable-4">
	<thead>
	<tr>
	<th>CUSTOMER CODE</th>
	<th>CUSTOMER NAME</th>
	<th>APEX CODE</th>
	<th>COUNTRY</th>
	<th>CURRENCY</th>
	<th>INSP. REQUIRED</th>
	<th>TEST REQUIRED</th>
	<th>SEASON</th>
	</tr>
	</thead>
	<tbody>
	<?php
	/* $sql = "SELECT tc.sl, tc.cust_code, tc.cust_name, tc.apex_code, tc.cust_Country, tc.currency, tcrs.insp_required, tcrs.test_required, tcrs.season, tcrs.season_year
	FROM tbl_customer tc
	LEFT OUTER JOIN tbl_customer_required_status tcrs ON tc.cust_code = tcrs.cust_code
	WHERE tc.cust_code IS NOT NULL 
	ORDER BY tc.cust_code ASC";
	$rs = odbc_exec($conn_db, $sql);
	if (!$rs) {
		exit("Error in SQL" . $rs);
	}
	$count = odbc_num_rows($rs); */
	while (odbc_fetch_row($rs)) {
		$sl = odbc_result($rs, "sl");
		$cust_code = odbc_result($rs, "cust_code");
		$cust_name = odbc_result($rs, "cust_name");
		$apex_code = odbc_result($rs, "apex_code");
		$cust_Country = odbc_result($rs, "cust_Country");
		$currency = odbc_result($rs, "currency");
		$insp_required = odbc_result($rs, "insp_required");
		$test_required = odbc_result($rs, "test_required");
		$season = odbc_result($rs, "season");
		$season_year = odbc_result($rs, "season_year");
/* 		echo '<tr><input type="hidden" name="sl[]" value="'.$sl.'">';
			echo '<td><input type="hidden" name="cust_code_'.$sl.'" value="'.$cust_code.'">' . $cust_code.'</td>';
			echo '<td><input type="hidden" name="cust_name_'.$sl.'" value="'.$cust_name.'">' . mb_strtoupper($cust_name).'</td>';
			echo '<td><input type="hidden" name="apex_code_'.$sl.'" value="'.$apex_code.'">' . $apex_code.'</td>';
			echo '<td><input type="hidden" name="cust_country_'.$sl.'" value="'.$cust_Country.'">' . $cust_Country.'</td>';
			echo '<td><input type="hidden" name="currency_'.$sl.'" value="'.$currency.'">' . $currency.'</td>';
			echo '<td><input type="checkbox" name="chk_insp_req_'.$sl.'">' .' INSPECTION'.'</td>';
			echo '<td><input type="checkbox" name="chk_test_req_'.$sl.'">' .' TESTING'.'</td>';
		echo '</tr>'; */
		
		echo '<tr><input type="hidden" name="sl[]" value="'.$sl.'">';
			echo '<td><input type="hidden" name="cust_code[]" value="'.$cust_code.'">' . $cust_code.'</td>';
			echo '<td><input type="hidden" name="cust_name_'.$cust_code.'" value="'.$cust_name.'">' . mb_strtoupper($cust_name).'</td>';
			echo '<td><input type="hidden" name="apex_code_'.$cust_code.'" value="'.$apex_code.'">' . $apex_code.'</td>';
			echo '<td><input type="hidden" name="cust_country_'.$cust_code.'" value="'.$cust_Country.'">' . $cust_Country.'</td>';
			echo '<td><input type="hidden" name="currency_'.$cust_code.'" value="'.$currency.'">' . $currency.'</td>';
			if ($insp_required != 'REQUIRED'){
				echo '<td><input type="checkbox" name="chk_insp_req[]" value="'.$cust_code.'">' .' INSPECTION'.'</td>';
			} else {
				echo '<td><input type="checkbox" name="chk_insp_req[]" value="'.$cust_code.'" checked >' .' INSPECTION'.'</td>';
			}
			if ($test_required != 'REQUIRED'){
				echo '<td><input type="checkbox" name="chk_test_req[]" value="'.$cust_code.'">' .' TESTING'.'</td>';
			} else {
				echo '<td><input type="checkbox" name="chk_test_req[]" value="'.$cust_code.'" checked >' .' TESTING'.'</td>';
			}
			echo '<td>'.$season.' '.$season_year.'</td>';
		echo '</tr>';
	}
	echo '</tbody></table></div></form>';
}


function cust_insp_test_requ_save(){
	//echo '<pre>';
	//print_r($_POST);
	//echo '<pre>';
	//die();
	$update_user = $_SESSION ['SESS_MEMBER_ID'];
	
	include("admin/connection.php");
	
	if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
		$msg = "Form Already Submitted ";
		echo '<script>alert("Form Already submited")</script>';
		return false;
    endif;
	$_SESSION ['prevFormID'] = $_POST ['user_from_id'];
	
	$user_id = "'".$_SESSION["SESS_MEMBER_ID"]."'";
	$entry_date = "'".date("Y-m-d")."'";
	$update_date = date('Y-m-d H:i:s');
	//$sl = $_POST['sl'];
	$val = "";
	$season=$_POST["season"];
	$season_year=$_POST["season_year"];
	
if((isset($_POST["chk_insp_req"])) || (isset($_POST["chk_test_req"]))){
	//$sql_COPY="INSERT INTO tbl_customer_required_status_history SELECT * FROM tbl_customer_required_status WHERE [season] = '$season' AND [season_year] = '$season_year'";
	$sql_COPY="INSERT INTO tbl_customer_required_status_history SELECT * FROM tbl_customer_required_status";
	odbc_exec($conn_db,$sql_COPY);
	
	//$sql_DEL="DELETE FROM tbl_customer_required_status WHERE [season] = '$season' AND [season_year] = '$season_year'";
	$sql_DEL="DELETE FROM tbl_customer_required_status";
	odbc_exec($conn_db,$sql_DEL);

	
	$ins_values="";
	if(isset($_POST["chk_insp_req"])){
		$chk_insp_req=$_POST["chk_insp_req"];
		foreach($chk_insp_req as $k=>$v){
			$cust_code=$v;
			$cust_name=$_POST["cust_name_".$cust_code];
			$apex_code=$_POST["apex_code_".$cust_code];
			$cust_country=$_POST["cust_country_".$cust_code];
			$currency=$_POST["currency_".$cust_code];
			$ins_values.="('$cust_code','$cust_name','$apex_code','$cust_country','$currency','REQUIRED',NULL,'$season','$season_year',$user_id,$entry_date),";
		}
	}
	
	if($ins_values!=""){
		$ins_values=rtrim($ins_values,",");
		$query="INSERT INTO tbl_customer_required_status ([cust_code], [cust_name], [apex_code], [cust_Country], [currency], [insp_required], [test_required], [season], [season_year], [user_id], [entry_date])
		VALUES ".$ins_values;
		odbc_exec($conn_db, $query);
	}
	
	$test_values="";
	$update_test_value="";
	if(isset($_POST["chk_test_req"])){
		$chk_test_req=$_POST["chk_test_req"];
		foreach($chk_test_req as $k=>$v){
			$cust_code=$v;
			$cust_name=$_POST["cust_name_".$cust_code];
			$apex_code=$_POST["apex_code_".$cust_code];
			$cust_country=$_POST["cust_country_".$cust_code];
			$currency=$_POST["currency_".$cust_code];
			
			if(SeekRecord("tbl_customer_required_status", "cust_code='$cust_code'")==false){
				$test_values.="('$cust_code','$cust_name','$apex_code','$cust_country','$currency',NULL,'REQUIRED','$season','$season_year',$user_id,$entry_date),";
			}else{
				$update_test_value.="UPDATE tbl_customer_required_status SET [test_required] = 'REQUIRED' WHERE cust_code='$cust_code';";
			}
			
		}
	}
	
	if($test_values!=""){
		$test_values=rtrim($test_values,",");
		$query1="INSERT INTO tbl_customer_required_status ([cust_code], [cust_name], [apex_code], [cust_Country], [currency], [insp_required], [test_required], [season], [season_year], [user_id], [entry_date])
		VALUES ".$test_values;
		odbc_exec($conn_db, $query1);
	}
	
	if($update_test_value!=""){
		$update_test_value;
		odbc_exec($conn_db, $update_test_value);
	}

	
	
	
	if(!odbc_error()){
		odbc_commit($conn_db);
		echo '<script>alert("Save Successfully Complete")</script>';
	}else{
		odbc_rollback($conn_db);
		echo '<script>alert("Operation Fail")</script>';
	} 
} else {
	echo '<script>alert("You Not Select Any Check Box.")</script>';
}
customer_list_for_ti();
}
?>