<?php
/** Ajax request result pass **/
if (isset($_GET["token"]) && $_GET["token"] == "GET_ST_LAB_CODE") {
	include '../../admin/connection.php';
	$lab_name = $_GET["lab_name"];
	$qry = "SELECT lab_short_name FROM [tbl_testing_lab] WHERE lab_name='$lab_name'";
	$r = odbc_exec($conn_db, $qry);
	echo odbc_result($r, 1);
	exit;
}

if (isset($_GET["token"]) && $_GET["token"] == "GET_selftest_result_status") {
	include '../../admin/connection.php';
	$sl = $_GET["sl"];

	$sql = "SELECT * FROM [tbl_test_self_result] where [str_no]=$sl";
	$r = odbc_exec($conn_db, $sql);

	$row = odbc_fetch_array($r);
	array_walk_recursive($row, function (&$item, $key) {
		$item = null === $item ? '' : $item;
	});

	echo json_encode($row);
	exit;
}
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Self test
 *
 * @author abid0_000
 */
class Selftest {

//put your code here
	public function self_test_entry_form() {
		?>
        <form method="POST" action="home_testing.php" enctype="multipart/form-data" >
            <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
            <input type="hidden" name="sql" value="self_test_request_submit">

            <div class="sidebar">
                <ul>
                    <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                    <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li><button type="submit"><i class="fa fa-save"></i></button></li>
                </ul>
            </div>

            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div style="padding:1px;">
                            <h4>SELF TEST REQUEST</h4>
                        </div>
                    </div>

                    <div class="row-fluid">
                        <div class="col-sm-12">
                            <!--<div class="" id="result_for_release"></div>-->

                            <div class="widget">
                                <div class="widget-title">
                                </div>
                                <div class="padded">
                                    <div class="row">
                                        <div class="col-md-1"><span class="label label-inverse">SEASON</span></div>
                                        <div class="col-md-2">
                                            <select class="input-small" name="season" required>
                                                <option></option>
                                                <option value="SS">SS</option>
                                                <option value="AW">AW</option>
                                            </select>
                                            <select class="input-small" name="season_year" required>
                                                <option></option>
                                                <?php
$i = date("y") - 1;
		$j = date("y") + 2;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '">' . $i . '</option>';
		}
		?>
                                            </select>
                                        </div>

                                        <div class="col-md-2"><span class="label label-inverse">YEAR</span></div>
                                        <div class="col-md-3">
                                            <select class="input-small" name="year" required>
                                                <option></option>
                                                <?php
$i = date("Y") - 3;
		$j = date("Y") + 3;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '">' . $i . '</option>';
		}
		?>
                                            </select>
                                        </div>
                                        <div class="col-md-2"></div>
                                        <div class="col-md-2"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-1"><span class="label label-inverse">MATERIAL</span></div>
                                        <div class="col-md-2"><input type="text" name="material" id="material" placeholder="Space for Search.." ></div>
                                        <div class="col-md-2"><span class="label label-inverse">MATERIAL DESC</span></div>
                                        <div class="col-md-3"><input type="text" class="form-control input-big" id="materialdesc" name="materialdesc"  placeholder="Space for Search.."></div>
                                        <div class="col-md-1"><span class="label label-inverse">COLOR</span></div>
                                        <div class="col-md-3"><input type="text" name="color"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-1"><span class="label label-inverse">LOT NO</span></div>
                                        <div class="col-md-2"><input type="text" name="lot_no"></div>
                                        <div class="col-md-2"><span class="label label-inverse">IMP INV NO</span></div>
                                        <div class="col-md-3"><input type="text" class="form-control" name="imp_inv_no"></div>
                                        <div class="col-md-1"><span class="label label-inverse">SUPPLIER</span></div>
                                        <div class="col-md-3"><input type="text" name="supplier" required="required"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-1"><span class="label label-inverse">PAYMENT BY</span></div>
                                        <div class="col-md-2"><select name="payment_by"  required="required">
                                                <option value="Apex">Apex</option>
                                                <option value="Supplier">Supplier</option>
												<option value="Customer">Customer</option>
                                                <option value="Unit-2">Unit-2</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2"><span class="label label-inverse">TESTING REFERENCE</span></div>
                                        <div class="col-md-3"><input type="hidden" name="cust_code" id="cust_code"><input  placeholder="Space for Search.." type="text" class="form-control" name="testing_reference" id="testing_reference"></div>
                                        <div class="col-md-1"><span class="label label-inverse">ADVISED BY</span></div>
                                        <div class="col-md-3">
                                            <select name="advised_by" required>
                                                <option></option>
                                                <option value="Material Planning">Material Planning</option>
                                                <option value="PD">PD</option>
                                                <option value="Production">Production</option>
                                                <option value="Unit-2">Unit-2</option>
                                                <option value="ATL-2">ATL-2</option>
                                                <option value="QA">QA</option>
                                            </select></div>
                                    </div>

<div class="row">
<div class="col-md-1"><span class="label label-inverse">LAB NAME</span></div>
<div class="col-md-2"><input type="text" name="lab_name" id="lab_name" class="test_lab" required="required" ></div>
<div class="col-md-1"><input type="text" name="lab_code" id="lab_code" class="" required="required" readonly="readonly"></div>


<div class="col-md-1"></div>
<div class="col-md-1"></div>

<div class="col-md-1"><span class="label label-inverse">QUANTITY</span></div>
<div class="col-md-1"><input type="text" class="form-control" name="qty" required="required" ></div>
<div class="col-md-1"><span class="label label-inverse">UOM</span></div>
<div class="col-md-1"><select name="uom" id="uom" >
                                                <option value="m">m</option>
                                                <option value="sqf">sqf</option>
                                                <option value="pair">pair</option>
                                                <option value="inch">inch</option>
                                                <option value="ft1">ft1</option>
                                                <option value="ft2">ft2</option>
                                                <option value="sft">sft</option>
                                                <option value="m2">m2</option>
                                                <option value="gm">gm</option>
                                                <option value="pcs">pcs</option>
                                             

                                            </select></div> 
</div>
<div class="row">
<div class="col-md-1"><span class="label label-inverse">PO NO</span></div>
<div class="col-md-2"><input type="text" name="po_no" class="form-control"></div>
<!--<div class="col-md-1"><span class="label label-inverse">Additional File </span></div>-->
<!--<div class="col-md-2"><input type="file" name="additional_file" ></div> -->
<div class="col-md-1"></div>
<div class="col-md-4"></div>
</div>
<div class="row">
<div class="col-md-1"><span class="label label-inverse">REMARKS</span></div>
<div class="col-md-5"><input type="text" name="remarks" class="form-control"></div>
<div class="col-md-1"></div>
<div class="col-md-4"></div>
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <script>
            jQuery(function () {

                	$("body").on("blur","#lab_name",function(event){
					var lab_name=$("#lab_name").val();
					if(lab_name!=""){
						$.ajax({
							url:"include/testing/Selftest.php",
							data:{token:"GET_ST_LAB_CODE", lab_name:lab_name},
							success:function(result){
								$("#lab_code").val(result);
							}
						})
					}
					});


                $('body').on('keypress', '#testing_reference', function (event) {
                    var x = event.which;
                    if (x === 32) {
                        var v2 = $(this).val().trim();
                        var returnfield = "CUST_NAME";
                        var field_id = $(this).attr('id');
                        var dataSource = '<?php echo base64_encode("tbl_customer"); ?>';
                        var condition = "  UPPER(cust_name)  like UPPER('" + v2 + "%')";
                        search_helper(dataSource, condition, returnfield, field_id);
                        $('#search_val').show();
                        return false;
                    }
                });

                $('body').on('blur', '#testing_reference', function (event) {
                    var cust_code = "cust_code";
                    var cust_name = $(this).val();
                    var dataSource = '<?php echo base64_encode("tbl_customer"); ?>';
                    ajax_ReturnField_Value(dataSource, "cust_name='" + cust_name + "'", "cust_code", cust_code);
                });

                $('body').on('keypress', '#material', function (event) {
                    var x = event.which;
                    if (x === 32) {
                        var v2 = $(this).val().trim();
                        var returnfield = "PART_NO,DESCRIPTION";
                        var field_id = $(this).attr('id');
                        var dataSource = '<?php echo base64_encode("material_list"); ?>';
                        var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%')";
                        search_helper_ifs(dataSource, condition, returnfield, field_id);
                        $('#search_val').show();
                        return false;
                    }
                });

                $('body').on('blur', '#material', function (event) {
                    var materialdesc_id = "materialdesc";
                    var uom_id = "uom";
                    var new_val = $(this).val();
                    var dataSource = '<?php echo base64_encode("material_list"); ?>';

                    ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
                    ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);
                });

                $('body').on('keypress', '#materialdesc', function (event) {
                    var x = event.which;
                    if (x === 32) {
                        var v2 = $(this).val().trim();
                        var returnfield = "DESCRIPTION,PART_NO";
                        var field_id = $(this).attr('id');
                        var dataSource = '<?php echo base64_encode("material_list"); ?>';
                        var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%')";
                        search_helper_ifs(dataSource, condition, returnfield, field_id);
                        $('#search_val').show();
                        return false;
                    }
                });

                $('body').on('blur', '#materialdesc', function (event) {
                    var materiald_id = "material";
                    var uom_id = "uom";
                    var new_val = $(this).val();
                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
                    ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                    ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
                });

                function ajax_ReturnField_Value(source, condition, returnfield, fid) {
                    $(function () {
                        $.ajax({
                            url: 'ajax_search.php',
                            type: "POST",
                            data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                            beforeSend: function () {
                                var rtnval = "Searching....";
                                $('#' + fid).val("");
                                $('#' + fid).val(rtnval);
                            },
                            success: function (result) {
                                $('#' + fid).val("");
                                $('#' + fid).val(result);
                            }
                        });
                    });
                }

                function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {
                    $(function () {
                        $.ajax({
                            url: 'ajax_search_ifs.php',
                            type: "POST",
                            data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                            beforeSend: function () {
                                var rtnval = "Searching....";
                                $('#' + fid).val("");
                                $('#' + fid).val(rtnval);
                            },
                            success: function (result) {
                                $('#' + fid).val("");
                                $('#' + fid).val(result);
                            }
                        });
                    });
                }

                function isNumberKey(evt)
                {
                    var charCode = (evt.which) ? evt.which : event.keyCode;
                    if (charCode !== 46 && charCode > 31
                            && (charCode < 48 || charCode > 57))
                        return false;
                    else
                        return true;
                }
            });
        </script>

        <?php
}

	public function self_test_request_submit() {

		include 'admin/connection.php';
		/* if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
			            $msg = "Form Already Submitted ";
			            message($msg);
			            return false;
			        endif;
		*/

		$user_id = $_SESSION['SESS_MEMBER_ID'];
		$season = trim($_POST['season']);
		$season_year = $_POST['season_year'];
		$year = $_POST['year'];
		$material = trim($_POST['material']);
		$materialdesc = trim($_POST['materialdesc']);
		$qty = $_POST['qty'];
		$uom = trim($_POST['uom']);
		$color = trim($_POST['color']);
		$lot_no = trim($_POST['lot_no']);
		$imp_inv_no = trim($_POST['imp_inv_no']);
		$supplier = trim($_POST['supplier']);
		$payment_by = trim($_POST['payment_by']);
		$cust_code = trim($_POST['cust_code']);
		$testing_reference = trim($_POST['testing_reference']);
		$advised_by = trim($_POST['advised_by']);
		$lab_code = trim($_POST['lab_code']);
		$lab_name = trim($_POST['lab_name']);
		$po_no = trim($_POST['po_no']);
		$remarks = trim($_POST['remarks']);
		$entry_date = Date("Y-m-d");
		
		// if (isset($_FILES['additional_file']) && strlen($_FILES['additional_file']['name']) > 0) {
        //    if ($_FILES["additional_file"]["error"] > 0) {
        //        $newName = "";
         //       $pathAndName = "";
        //        echo "Error: " . $_FILES["additional_file"]["error"] . " - No Attachment Include.";
         //   } else {
         //       $file_name = $_FILES["additional_file"]["name"];
         //       $extension = pathinfo($file_name, PATHINFO_EXTENSION);
              //  $newName = 'self_trf_' . uniqid($user_id) . '.' . $extension;
              //  $pathAndName = "upload_test/" . $newName;
        //        $pathAndName = "upload_additional_files/" . $file_name;
         //       move_uploaded_file($_FILES["additional_file"]["tmp_name"], "upload_additional_files/" . $file_name);
        //    }
        //    $additional_filename = $file_name;
         //   $additional_filename_path = $pathAndName;
       // }

		$SQL = "INSERT INTO [tbl_test_self]
            ([season] ,[season_year] ,[year]
           ,[material] ,[materialdesc] ,[qty] ,[uom]
           ,[color] ,[lot_no],[imp_inv_no],[supplier],[payment_by]
           ,[cust_code],[testing_reference]
           ,[advised_by],[lab_code],[lab_name],[po_no]
           ,[remarks],[status],[user_id],[entry_date])
     VALUES
           ('$season',$season_year,$year,'$material' ,'$materialdesc' ,$qty,'$uom','$color','$lot_no','$imp_inv_no','$supplier','$payment_by','$cust_code','$testing_reference','$advised_by','$lab_code','$lab_name','$po_no','$remarks',1,'$user_id','$entry_date')";

		odbc_exec($conn_db, $SQL);

		$str_no = ReturnFieldValue("tbl_test_self", "", " max(sl)");
		$this->seft_test_req_mail($str_no);
		if (!odbc_error()) {

			odbc_commit($conn_db);

			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);
	}

	public function seft_test_req_mail($str_no) {

		require 'admin/connection.php';

		$userid = $_SESSION['SESS_MEMBER_ID'];
		$username = $_SESSION['SESS_NAME'];
		$user_email = $_SESSION['SESS_EMAIL'];

		$email_body = '';
		$r_email = '';
		$r_name = '';
		$r_email = '';
		$rrs = odbc_exec($conn_db, "SELECT user_email FROM tbl_user WHERE user_area in('PD','QC','MRP User') ");
		while (odbc_fetch_row($rrs)) {
			$r_email .= odbc_result($rrs, 1) . ", ";
		}
		$r_email = rtrim($r_email, ", ");

		$email_body .= 'Dear concern,<br />'
			. $username . ' has create self test request with below for details.
			<br/>
			<br/>
			';

		$SQL = "select  self_trf_no, material, materialdesc, qty, uom, color, supplier, advised_by, po_no, remarks  from tbl_test_self where sl=$str_no";

		$trs = odbc_exec($conn_db, $SQL);

		$email_body .= ODBCToHTMLTable($trs, " border=1 width=100% ", "");

		$email_body .= ' <br>
                                To view the change(s) <a href="http://172.16.1.7/oms/"> click here </a>.
                                <br/><br/>
                                Thanks.<br>
                                Order Management System
                                <br/><br/>
                                <i>*** This is system generated notification. Please do not reply. ***</i>';

		$email_body;

		$to = $r_email;
		$cc = $user_email;
		$subject = "Self Test Request";
		$email_message = $email_body;

		//e_mail($to, $cc, $subject, $email_message);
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

			$value .= " ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
		}
		$value = rtrim($value, ",");

		$Query = "INSERT INTO [tbl_email_status]([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
VALUES $value ";

		odbc_exec($conn_db, $Query);
	}

	public function salf_test_list_for_edit() {
		include "admin/connection.php";
		$sql = "SELECT * FROM tbl_test_self where status=1";

		$rs = odbc_exec($conn_db, $sql);
		?>
        <div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                <li><button type="submit"><i class="fa fa-save"></i></button></li>
            </ul>
        </div>

        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <div style="padding:1px;">
                        <h4>SELF TEST EDIT LIST</h4>
                    </div>
                </div>

                <div class="row-fluid">
                    <div class="col-sm-12">
                        <!--<div class="" id="result_for_release"></div>-->

                        <div class="widget">
                            <div class="widget-title">
                            </div>
                            <div class="padded">
                                <table class="table table-condensed table-bordered" id="datatable-300">
                                    <thead>
                                        <tr>
                                            <th>STR No</th>
                                            <th>TRF No</th>
                                            <th>ADVISED BY</th>
                                            <th>MATERIAL</th>
                                            <th>MATERIALDESC</th>
                                            <th>COLOR</th>
											<th>PO NO </th>
											<!--<th>ADDITIONAL FILE</th> -->
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
while (odbc_fetch_row($rs)) {
			?>
                                            <tr>
                                                <td><?php echo odbc_result($rs, "season") . odbc_result($rs, "season_year") . "/" . odbc_result($rs, "year") . "-" . odbc_result($rs, "sl"); ?></td>
                                                <td><?php echo odbc_result($rs, "self_trf_no"); ?></td>
                                                <td><?php echo odbc_result($rs, "advised_by"); ?></td>
                                                <td><?php echo odbc_result($rs, "material"); ?></td>
                                                <td><?php echo odbc_result($rs, "MATERIALDESC"); ?></td>
                                                <td><?php echo odbc_result($rs, "COLOR"); ?></td>
												<td><?php echo odbc_result($rs, "po_no"); ?></td>
												
                                                <td><a href="home_testing.php?m=self_test_edit&id=<?php echo odbc_result($rs, 'sl'); ?>"><i class="fa fa-edit"></i></a> </td>

                                            </tr>
                                            <?php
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

	//put your code here
	public function self_test_edit_form($sl) {
		include "admin/connection.php";
		$sql = "SELECT * FROM tbl_test_self where sl=$sl";
		$rs = odbc_exec($conn_db, $sql);
		?>
                <form method="POST" action="home_testing.php">
                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                    <input type="hidden" name="sql" value="self_test_edit_submit">
                    <input type="hidden" name="sl" value="<?php echo $sl; ?>" />
                    <div class="sidebar">
                        <ul>
                            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                            <li><button type="submit"><i class="fa fa-save"></i></button></li>
                        </ul>
                    </div>

                    <div class="main-area">
                        <div class="table-content">
                            <div class="headerbar">
                                <div style="padding:1px;">
                                    <h4>SELF TEST REQUEST EDIT FORM</h4>
                                </div>
                            </div>

                            <div class="row-fluid">
                                <div class="col-sm-12">
                                    <!--<div class="" id="result_for_release"></div>-->

                                    <div class="widget">

                                        <div class="padded">
                                            <div class="row">
                                                <div class="col-md-1"><span class="label label-inverse">SEASON</span></div>
                                                <div class="col-md-2">
                                                    <select class="input-small" name="season" required>
                                                        <option value="<?php echo odbc_result($rs, "season"); ?>"><?php echo odbc_result($rs, "season"); ?></option>
                                                        <option value="SS">SS</option>
                                                        <option value="AW">AW</option>
                                                    </select>
                                                    <select class="input-small" name="season_year" required>

                                                        <?php
$sy = odbc_result($rs, "season_year");
		$i = date("y") - 1;
		$j = date("y") + 2;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '" ' . ($i == $sy ? "Selected" : "") . '>' . $i . '</option>';
		}
		?>
                                                    </select>
                                                </div>

                                                <div class="col-md-2"><span class="label label-inverse">YEAR</span></div>
                                                <div class="col-md-3">
                                                    <select class="input-small" name="year" required>
                                                        <?php
$year = odbc_result($rs, "year");
		$i = date("Y") - 3;
		$j = date("Y") + 3;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '"  ' . ($i == $year ? "Selected" : "") . '>' . $i . '</option>';
		}
		?>
                                                    </select>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div class="col-md-2"></div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-1"><span class="label label-inverse">MATERIAL</span></div>
                                                <div class="col-md-2"><input type="text" name="material" id="material" value="<?php echo odbc_result($rs, "material"); ?>" placeholder="Space for Search.." ></div>
                                                <div class="col-md-2"><span class="label label-inverse">MATERIAL DESC</span></div>
                                                <div class="col-md-3"><input type="text" class="form-control input-big" id="materialdesc"  value="<?php echo odbc_result($rs, "materialdesc"); ?>"  name="materialdesc"  placeholder="Space for Search.."></div>
                                                <div class="col-md-1"><span class="label label-inverse">COLOR</span></div>
                                                <div class="col-md-3"><input type="text" name="color"  value="<?php echo odbc_result($rs, "color"); ?>" ></div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-1"><span class="label label-inverse">LOT NO</span></div>
                                                <div class="col-md-2"><input type="text" name="lot_no"  value="<?php echo odbc_result($rs, "lot_no"); ?>" ></div>
                                                <div class="col-md-2"><span class="label label-inverse">IMP INV NO</span></div>
                                                <div class="col-md-3"><input type="text" class="form-control" name="imp_inv_no"  value="<?php echo odbc_result($rs, "imp_inv_no"); ?>" ></div>
                                                <div class="col-md-1"><span class="label label-inverse">SUPPLIER</span></div>
                                                <div class="col-md-3"><input type="text" name="supplier" required="required"  value="<?php echo odbc_result($rs, "supplier"); ?>" ></div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-1"><span class="label label-inverse">PAYMENT BY</span></div>
                                                <div class="col-md-2"><select name="payment_by"  required="required">
                                                        <option value="<?php echo odbc_result($rs, "payment_by"); ?>"><?php echo odbc_result($rs, "payment_by"); ?></option>
                                                        <option value="Apex">Apex</option>
                                                        <option value="Supplier">Supplier</option>
                                                        <option value="Unit-2">Unit-2</option>
														<option value="Unit-2">Customer</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-2"><span class="label label-inverse">TESTING REFERENCE</span></div>
                                                <div class="col-md-3"><input type="hidden" name="cust_code" id="cust_code"  value="<?php echo odbc_result($rs, "cust_code"); ?>"><input  placeholder="Space for Search.." type="text" class="form-control" name="testing_reference"  value="<?php echo odbc_result($rs, "testing_reference"); ?>"  id="testing_reference"></div>
                                                <div class="col-md-1"><span class="label label-inverse">ADVISED BY</span></div>
                                                <div class="col-md-3">
                                                    <select name="advised_by" required>
                                                        <option value="<?php echo odbc_result($rs, "advised_by"); ?>"><?php echo odbc_result($rs, "advised_by"); ?></option>
                                                        <option value="Material Planning">Material Planning</option>
                                                        <option value="PD">PD</option>
                                                        <option value="Production">Production</option>
                                                        <option value="Unit-2">Unit-2</option>
                                                        <option value="ATL-2">ATL-2</option>
                                                        <option value="QA">QA</option>
                                                    </select></div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-1"><span class="label label-inverse">LAB NAME</span></div>
                                                <div class="col-md-2"><input type="text" name="lab_name" class="test_lab"  value="<?php echo odbc_result($rs, "lab_name"); ?>" ><input type="hidden" name="lab_code" id="lab_code">></div>
                                                <div class="col-md-2"><span class="label label-inverse">QUANTITY</span></div>
                                                <div class="col-md-3"><input type="text" class="form-control" name="qty"  value="<?php echo odbc_result($rs, "qty"); ?>" onkeypress="return isNumberKey()"></div>
                                                <div class="col-md-1"><span class="label label-inverse">UOM</span></div>
                                                <div class="col-md-3"><select name="uom" id="uom" value="<?php echo odbc_result($rs, "uom"); ?>" >
                                                <option value="m">m</option>
                                                <option value="sqf">sqf</option>
                                                <option value="pair">pair</option>
                                                <option value="inch">inch</option>
                                                <option value="ft1">ft1</option>
                                                <option value="ft2">ft2</option>
                                                <option value="sft">sft</option>
                                                <option value="m2">m2</option>
                                                <option value="gm">gm</option>
                                                <option value="pcs">pcs</option>
                                             

                                            </select></div>
                                            </div>
                                            <div class="row">
											<div class="col-md-1"><span class="label label-inverse">PO NO</span></div>
                                                <div class="col-md-2"><input type="text" name="po_no" value="<?php echo odbc_result($rs, "po_no"); ?>" class="form-control"></div>
												
                                                <div class="col-md-1"><span class="label label-inverse">REMARKS</span></div>
                                                <div class="col-md-11"><textarea  name="remarks" class="form-control"> <?php echo odbc_result($rs, "remarks"); ?></textarea></div>
												<table cellpadding="4" cellspacing="4">
								<tbody>

								<tr>
									<td><span class="label label-default">CURRENT TRF # </span></td>
									<td><span class="label label-default"><?php echo odbc_result($rs, "self_trf_no"); ?></span></td>
								</tr>
                                <!--
								<tr>
									<td><span class="label label-default">LAB NAME</span></td>
									<td><span class="label label-default">SEASON</span></td>
									<td><span class="label label-default">YEAR</span></td>
									<td><span class="label label-default">SERIAL</span></td>
								</tr>
								<tr>
									<td>
										<select class="form-control input-small" name="trf_lab_code" id="trf_lab_code" required>
										<option></option>
											<?php
$sql = "SELECT lab_name,lab_short_name FROM tbl_testing_lab WHERE lab_short_name !='' ORDER BY lab_name ASC";
		$rs = odbc_exec($conn_db, $sql);
		while (odbc_fetch_row($rs)) {
			$lab_name = odbc_result($rs, "lab_name");
			$lab_short_name = odbc_result($rs, "lab_short_name");
			echo '<option value="' . $lab_short_name . '" >' . $lab_short_name . '</option>';
		}
		?>
										</select>
									</td>
									<td>
										<select class="form-control input-small" name="season" id="trf_season" required>
											<option></option>
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>
									</td>
									<td>
										<select class="form-control input-small" name="season_year" id="trfseason_year" required>
											<option></option>
											<?php
$i = date("y") - 1;
		$j = date("y") + 2;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '">' . $i . '</option>';
		}
		?>
										</select>
									</td>
									<td>
										<select class="form-control input-small" name="trf_lab_serial" id="trf_lab_serial" required>
											<option></option>
											<?php
$i = 1;
		$j = 101;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '" >' . $i . '</option>';
		}
		?>
										</select>
									</td>
								</tr>
								 <tr>
									<td colspan="4">TRF # &nbsp; SELF_<span id="DisplayValueLab"></span>-<span id="DisplayValueSea"></span>-<span id="DisplayValueyear"></span>-<span id="DisplayValueSerial"></span></td>
								</tr> -->
								<tr>
									<td colspan="2"><span class="label label-default">ATTACHED</span></td>
									<td colspan="2"><input type="file" name="self_trf_file" id="self_trf_file" /></td>
								</tr>
								</tbody>
								</table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <script>
                    jQuery(function () {

						$(document).on('change', '#trf_lab_code', function(){
							$('#DisplayValueLab').html($('#trf_lab_code').val());
						});
						$(document).on('change', '#trf_season', function(){
							$('#DisplayValueSea').html($('#trf_season').val());
						});
						$(document).on('change', '#trfseason_year', function(){
							$('#DisplayValueyear').html($('#trfseason_year').val());
						});
						$(document).on('change', '#trf_lab_serial', function(){
							$('#DisplayValueSerial').html($('#trf_lab_serial').val());
						});

                        $('body').on('keypress', '#testing_reference', function (event) {
                            var x = event.which;
                            if (x === 32) {
                                var v2 = $(this).val().trim();
                                var returnfield = "CUST_NAME";
                                var field_id = $(this).attr('id');
                                var dataSource = '<?php echo base64_encode("tbl_customer"); ?>';
                                var condition = "  UPPER(cust_name)  like UPPER('" + v2 + "%')";
                                search_helper(dataSource, condition, returnfield, field_id);
                                $('#search_val').show();
                                return false;
                            }
                        });

                        $('body').on('blur', '#testing_reference', function (event) {
                            var cust_code = "cust_code";
                            var cust_name = $(this).val();
                            var dataSource = '<?php echo base64_encode("tbl_customer"); ?>';
                            ajax_ReturnField_Value(dataSource, "cust_name='" + cust_name + "'", "cust_code", cust_code);
                        });

                        $('body').on('keypress', '#material', function (event) {
                            var x = event.which;
                            if (x === 32) {
                                var v2 = $(this).val().trim();
                                var returnfield = "PART_NO,DESCRIPTION";
                                var field_id = $(this).attr('id');
                                var dataSource = '<?php echo base64_encode("material_list"); ?>';
                                var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%')";
                                search_helper_ifs(dataSource, condition, returnfield, field_id);
                                $('#search_val').show();
                                return false;
                            }
                        });

                        $('body').on('blur', '#material', function (event) {
                            var materialdesc_id = "materialdesc";
                            var uom_id = "uom";
                            var new_val = $(this).val();
                            var dataSource = '<?php echo base64_encode("material_list"); ?>';

                            ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
                            ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);
                        });

                        $('body').on('keypress', '#materialdesc', function (event) {
                            var x = event.which;
                            if (x === 32) {
                                var v2 = $(this).val().trim();
                                var returnfield = "DESCRIPTION,PART_NO";
                                var field_id = $(this).attr('id');
                                var dataSource = '<?php echo base64_encode("material_list"); ?>';
                                var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%')";
                                search_helper_ifs(dataSource, condition, returnfield, field_id);
                                $('#search_val').show();
                                return false;
                            }
                        });

                        $('body').on('blur', '#materialdesc', function (event) {
                            var materiald_id = "material";
                            var uom_id = "uom";
                            var new_val = $(this).val();
                            var dataSource = '<?php echo base64_encode("material_list"); ?>';
                            ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                            ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
                        });

                        function ajax_ReturnField_Value(source, condition, returnfield, fid) {
                            $(function () {
                                $.ajax({
                                    url: 'ajax_search.php',
                                    type: "POST",
                                    data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                                    beforeSend: function () {
                                        var rtnval = "Searching....";
                                        $('#' + fid).val("");
                                        $('#' + fid).val(rtnval);
                                    },
                                    success: function (result) {
                                        $('#' + fid).val("");
                                        $('#' + fid).val(result);
                                    }
                                });
                            });
                        }

                        function ajax_ReturnField_Value_ifs(source, condition, returnfield, fid) {
                            $(function () {
                                $.ajax({
                                    url: 'ajax_search_ifs.php',
                                    type: "POST",
                                    data: {source: source, condition: condition, returnfieldval: returnfield, token: 'ajax_ReturnField_Value'},
                                    beforeSend: function () {
                                        var rtnval = "Searching....";
                                        $('#' + fid).val("");
                                        $('#' + fid).val(rtnval);
                                    },
                                    success: function (result) {
                                        $('#' + fid).val("");
                                        $('#' + fid).val(result);
                                    }
                                });
                            });
                        }

                        function isNumberKey(evt)
                        {
                            var charCode = (evt.which) ? evt.which : event.keyCode;
                            if (charCode !== 46 && charCode > 31
                                    && (charCode < 48 || charCode > 57))
                                return false;
                            else
                                return true;
                        }
                    });
                </script>

                <?php
}

	public function self_test_edit_submit() {

		include 'admin/connection.php';
		if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg = "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$user_id = $_SESSION['SESS_MEMBER_ID'];

		$sl = trim($_POST['sl']);
		$season = trim($_POST['season']);

		$season_year = $_POST['season_year'];
		$year = $_POST['year'];
		$material = trim($_POST['material']);
		$materialdesc = trim($_POST['materialdesc']);
		$qty = $_POST['qty'];
		$uom = trim($_POST['uom']);
		$color = trim($_POST['color']);
		$lot_no = trim($_POST['lot_no']);
		$imp_inv_no = trim($_POST['imp_inv_no']);
		$supplier = trim($_POST['supplier']);
		$payment_by = trim($_POST['payment_by']);
		$cust_code = trim($_POST['cust_code']);
		$testing_reference = trim($_POST['testing_reference']);
		$advised_by = trim($_POST['advised_by']);
		$lab_code = trim($_POST['lab_code']);
		$lab_name = trim($_POST['lab_name']);
		$po_no = trim($_POST['po_no']);
		$remarks = trim($_POST['remarks']);
		$entry_date = Date("Y-m-d");
		$update_by = $user_id . "_" . Date("Y-m-d H:i:s a");

		$SQL = "UPDATE [tbl_test_self]
                SET [season]='$season' ,[season_year]=$season_year ,[year]=$year
                    ,[material]='$material' ,[materialdesc]='$materialdesc' ,[qty]=$qty ,[uom]='$uom'
                    ,[color]='$color' ,[lot_no]='$lot_no',[imp_inv_no]='$imp_inv_no',[supplier]='$supplier',[payment_by]='$payment_by'
                    ,[cust_code]='$cust_code',[testing_reference]='$testing_reference'
                    ,[advised_by]='$advised_by',[lab_name]='$lab_name',[po_no] ='$po_no'
                    ,[remarks]='$remarks',update_by='$$update_by'"
			. " WHERE sl=$sl";

		odbc_exec($conn_db, $SQL);

		if (!odbc_error()) {
			odbc_commit($conn_db);

			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		} else {
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);
	}

	public function salf_test_list_for_submission() {
		include "admin/connection.php";
		$sql = "SELECT * FROM tbl_test_self trs where status=1";

		//st left outer join [tbl_test_self_result] trs on st.sl=trs.str_no where isnull(trs.payment_approval_status,0)=0
		$table_name = "Self Test";

		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

		$rs = odbc_exec($conn_db, $sql);
		?>
                <div class="sidebar">
                    <ul>
                        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                        <li><button type="submit"><i class="fa fa-save"></i></button></li>
                    </ul>
                </div>

                <div class="main-area">
                    <div class="table-content">
                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4>SELF TEST LIST FOR SUBMISSION</h4>
                            </div>
                        </div>

                        <div class="row-fluid">
                            <div class="col-sm-12">
                                <!--<div class="" id="result_for_release"></div>-->

                                <div class="widget">
                                    <div class="widget-title">
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>

                                    </div>
                                    <div class="padded">
                                        <table class="table table-condensed table-bordered" id="datatable-3">
                                            <thead>
                                                <tr>
                                                    <th>STR No</th>
                                                    <th>TRF No</th>
                                                    <th>ADVISED BY</th>
                                                    <th>MATERIAL</th>
                                                    <th>MATERIALDESC</th>
                                                    <th>COLOR</th>
													<th>PO NO</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
while (odbc_fetch_row($rs)) {
			?>
                                                    <tr>
                                                        <td class="tdn"><?php echo trim(odbc_result($rs, "season")) . trim(odbc_result($rs, "season_year")) . "/" . trim(odbc_result($rs, "year")) . "-" . trim(odbc_result($rs, "sl")); ?></td>
                                                        <td><?php echo odbc_result($rs, "self_trf_no"); ?></td>
                                                        <td><?php echo odbc_result($rs, "advised_by"); ?></td>
                                                        <td><?php echo odbc_result($rs, "material"); ?></td>
                                                        <td><?php echo odbc_result($rs, "MATERIALDESC"); ?></td>
                                                        <td><?php echo odbc_result($rs, "COLOR"); ?></td>
														<td><?php echo odbc_result($rs, "po_no"); ?></td>
                                                        <td><button class="str_sub" id="<?php echo odbc_result($rs, 'sl'); ?>"><i class="fa fa-edit"></i></button> </td>

                                                    </tr>
                                                    <?php
}
		?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div id="test_submission" style="display:none">

                            <form name="" id="str_test_submit" method="post" action="home_testing.php" enctype="multipart/form-data" >
                                <input type="hidden" name="sql" value="test_submission_sql">
                                <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                                <input type="hidden" name="sl" id="sl" value="">



								<table cellpadding="4" cellspacing="4">
								<tbody>

                                    <!--
								<tr>
									<td><span class="label label-default">LAB NAME</span></td>
									<td><span class="label label-default">SEASON</span></td>
									<td><span class="label label-default">YEAR</span></td>
									<td><span class="label label-default">SERIAL</span></td>
								</tr>
								<tr>
									<td>
										<select class="form-control input-small" name="trf_lab_code" id="trf_lab_code" required>
											<option></option>
											<?php
$sql = "SELECT lab_name,lab_short_name FROM tbl_testing_lab WHERE lab_short_name !='' ORDER BY lab_name ASC";
		$rs = odbc_exec($conn_db, $sql);
		while (odbc_fetch_row($rs)) {
			$lab_name = odbc_result($rs, "lab_name");
			$lab_short_name = odbc_result($rs, "lab_short_name");
			echo '<option value="' . $lab_short_name . '" >' . $lab_short_name . '</option>';
		}
		?>
										</select>
									</td>
									<td>
										<select class="form-control input-small" name="season" id="trf_season"  required>
											<option></option>
											<option value="SS">SS</option>
											<option value="AW">AW</option>
										</select>
									</td>
									<td>
										<select class="form-control input-small" name="season_year" id="trfseason_year" required>
											<option></option>
											<?php
$i = date("y") - 1;
		$j = date("y") + 2;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '">' . $i . '</option>';
		}
		?>
										</select>
									</td>
									<td>
										<select class="form-control input-small" name="trf_lab_serial" id="trf_lab_serial" required>
											<option></option>
											<?php
$i = 1;
		$j = 101;
		for ($i; $i < ($j); $i++) {
			echo '<option value="' . $i . '" >' . $i . '</option>';
		}
		?>
										</select>
									</td>
								</tr>
								<tr>
									<td colspan="4" bgcolor="#c2c2c2">TRF # &nbsp; SELF_<span id="DisplayValueLab"></span>-<span id="DisplayValueSea"></span>-<span id="DisplayValueyear"></span>-<span id="DisplayValueSerial"></span></td>
								</tr>
                            -->
								<tr>
									<td colspan="2"><span class="label label-default">RESULT DUE DATE</span></td>
									<td colspan="2"><input type="text" name="result_due_date" id="result_due_date" class="form-control input-medium datepicker"></td>
								</tr>
								<tr>
									<td colspan="2"><span class="label label-default">ATTACHED</span></td>
									<td colspan="2"><input type="file" name="self_trf_file" id="self_trf_file" /></td>
								</tr>
								</tbody>
								</table>
                            </form>

                        </div>

                        <script>
                            $(function () {

								$(document).on('change', '#trf_lab_code', function(){
									$('#DisplayValueLab').html($('#trf_lab_code').val());
								});
								$(document).on('change', '#trf_season', function(){
									$('#DisplayValueSea').html($('#trf_season').val());
								});
								$(document).on('change', '#trfseason_year', function(){
									$('#DisplayValueyear').html($('#trfseason_year').val());
								});
								$(document).on('change', '#trf_lab_serial', function(){
									$('#DisplayValueSerial').html($('#trf_lab_serial').val());
								});


                                $("body").on("click", ".str_sub", function () {

                                    var val = $(this).attr("id");
                                    var no = $("#" + val).closest("tr").children(".tdn").html();
                                    //alert(no);
                                    $("#sl").val(val);

                                    $("#test_submission").dialog({
                                        modal: true,
                                        title: "Self Test : " + no,
										width: 450,
										height: 300,
										scroll: false,
                                        open: function () {

                                        }, buttons: {
                                            "Submit": function () {
                                                var r = confirm("Do you want Set Start Date?");
                                                if (r == false) {
                                                    return;
                                                }
                                                $("#str_test_submit").submit();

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

	public function test_submission_sql() {
		//mojjammal

		include 'admin/connection.php';
		if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg = "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$user_id = $_SESSION['SESS_MEMBER_ID'];

		$sl = trim($_POST['sl']);
		$result_due_date = $_POST['result_due_date'];
		$test_submit_date = Date("Y-m-d");
		$update_by = $user_id . "_" . Date("Y-m-d H:i:s a");

		/*

						$trf_serial = trim($_POST['trf_lab_serial']);
						$trf_lab_code = $_POST['trf_lab_code'];
						$season_year = $_POST['season_year'];
						$season = $_POST['season'];
*/

		$season = ReturnFieldValue("tbl_test_self", "sl=$sl", "season");
		$season_year = ReturnFieldValue("tbl_test_self", "sl=$sl", "season_year");
		$lab_code = ReturnFieldValue("tbl_test_self", "sl=$sl", "lab_code");
		$trf_serial = ReturnFieldValue("tbl_test_self", "[season]='$season' AND [season_year] = $season_year AND lab_code='$lab_code'", "isnull(MAX(self_trf_no_serial),0)+1");

		//$trf_season_serial = ReturnFieldValue ( "tbl_test_self", "[season]='$season' AND [season_year] = $season_year", "MAX(self_trf_no_serial)" );

		$self_trf_no = "SELF_" . $lab_code . "-" . $season . "-" . trim($season_year) . "-" . $trf_serial;

		$trf_attachment = "";
		$trf_attachment_path = "";

		if (isset($_FILES['self_trf_file']) && strlen($_FILES['self_trf_file']['name']) > 0) {
			if ($_FILES["self_trf_file"]["error"] > 0) {
				$newName = "";
				$pathAndName = "";
				echo "Error: " . $_FILES["self_trf_file"]["error"] . " - No Attachment Include.";
			} else {
				$file_name = $_FILES["self_trf_file"]["name"];
				$extension = pathinfo($file_name, PATHINFO_EXTENSION);
				$newName = 'self_trf_' . uniqid($user_id) . '.' . $extension;
				$pathAndName = "upload_test/" . $newName;
				move_uploaded_file($_FILES["self_trf_file"]["tmp_name"], "upload_test/" . $newName);
			}
			$trf_attachment = $newName;
			$trf_attachment_path = $pathAndName;
		}
		//echo $self_trf_no;
		//die();

		$SQL = "UPDATE [tbl_test_self]"
			. " SET [test_submit_date]='$test_submit_date' ,[result_due_date]='$result_due_date' "
			. " ,[self_trf_no]='$self_trf_no' ,[self_trf_no_serial]='$trf_serial' "
			. " ,[strf_file_name]='$trf_attachment' ,[strf_file_path]='$trf_attachment_path' "
			. " ,status=2,[test_submit_by]='$user_id', update_by='$update_by'"
			. " WHERE sl=$sl";

		odbc_exec($conn_db, $SQL);

		if (!odbc_error()) {
			odbc_commit($conn_db);

			echo '<script language="javascript">	alert("Operation Successfully Complete with SELF TRF NO :' . $self_trf_no . '");	</script>';
		} else {
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);
	}

	public function self_test_list_for_result() {
		//mj

		include "admin/connection.php";
		$sql = "SELECT a.*, b.* FROM tbl_test_self a  left outer join [tbl_test_self_result] b on a.sl=b.str_no where a.status=2 and  isnull(b.payment_status,'')<>'Paid' and isnull(b.payment_approval_status,'')=''";
		$table_name = "Self Test";

		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

		$rs = odbc_exec($conn_db, $sql);
		?>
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
                                        <h4>SELF TEST LIST FOR RESULT</h4>
                                    </div>
                                </div>
                                <form method="POST" action="home_testing.php" enctype="multipart/form-data">
                                    <input type="hidden" name="sql" value="str_result_bulk_entry_submit">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]); ?>" />
                                <div class="row-fluid">
                                    <div id="table_details"  class="col-sm-12">
                                        <!--<div class="" id="result_for_release"></div>-->

                                        <div class="widget">
                                            <div class="widget-title">
                                                <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>

                                            </div>
                                            <div class="padded table-responsive">
                                                <table id="datatable-3" class="table table-condensed table-bordered">
                                                   <thead> 
                                                        <tr><th></th>
                                                            <th>STR No</th>
                                                            <th>SELF TRF NO</th>
                                                            <th>MATERIAL</th>
                                                            <th>MATERIAL DESC</th>
															<th>LAB NAME</th>
															<th>RESULT NO</th>
															<th>RESULT</th>
															<th>INVOICE NO</th>
                                                            <th>INV. AMOUNT</th>
                                                            <th>INV. SEND DT</th>
                                                            <th>INV. RECE DT</th>
                                                            <th>COLOR</th>
															<th>REMARKS</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody> 
                                                        <?php
while (odbc_fetch_row($rs)) {
			?>
                                                            <tr>
                                                                <td><input type="checkbox" class="srcode" name="str_no[]" value="<?php echo odbc_result($rs, 'sl'); ?>"></td>
                                                                <td class="tdn"><?php echo trim(odbc_result($rs, "season")) . trim(odbc_result($rs, "season_year")) . "/" . trim(odbc_result($rs, "year")) . "-" . trim(odbc_result($rs, "sl")); ?></td>
                                                                <td><?php echo '<a target="_blank" href="' . odbc_result($rs, "strf_file_path") . '">' . odbc_result($rs, "self_trf_no") . '</a>'; ?></td>
                                                                <td><?php echo odbc_result($rs, "material"); ?></td>
                                                                <td><?php echo odbc_result($rs, "materialdesc"); ?></td>
																<td><?php echo odbc_result($rs, "lab_name"); ?></td>
																<td><?php echo '<a target="_blank" href="' . odbc_result($rs, "file_path") . '">' . odbc_result($rs, "test_result_no") . '</a>'; ?></td>
																<td><?php echo odbc_result($rs, "result"); ?></td>
                                                                <td><?php echo '<a target="_blank" href="' . odbc_result($rs, "inv_file_path") . '">' . odbc_result($rs, "invoice_no") . '</a>'; ?></td>
																<td><?php echo odbc_result($rs, "invoice_value"); ?></td>
																<td><?php echo odbc_result($rs, "inv_send_date"); ?></td>
																<td><?php echo odbc_result($rs, "inv_rec_date"); ?></td>
                                                                <td><?php echo odbc_result($rs, "color"); ?></td>
																<td><?php echo odbc_result($rs, "remarks"); ?></td>
                                                                <td><a href="home_testing.php?m=str_result&id=<?php echo odbc_result($rs, 'sl'); ?>"><i class="fa fa-edit"></i></a> </td>

                                                            </tr>
                                                            <?php
}
		?>
                                                  </tbody> 
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="frm" class="col-md-3" style="display:none;" >
                                        <div class="widget">
                                            <div class="widget-title">
                                                TEST REQUEST <button type="submit" class="btn btn-primary pull-right" >Submit</button>
                                            </div>
                                            <div class="padded">

                                               <?php
$sql = "SELECT * FROM [tbl_test_self_result] where [str_no]=226; ";
		$r = odbc_exec($conn_db, $sql);
		?>

                                                                 <span class="label">Result No:</span>
                                                                 <input type="text" name="test_result_no" id="test_result_no" class="form-control "  >
                                                                 <span class="label">Attach Result:</span>

                                                                            <span id="file_path">Result File</span>
                                                                            <br/>
                                                                            <input type="file" name="file"  class="" />

                                                                            <span class="label">Test Result:</span>
                                                                            <Select name="test_result" id="result" class="form-control " id="test_result">
                                                                                <option value="Pass">Pass</option>
                                                                                <option value="Fail">Fail</option>
                                                                                <option value="Need">Need</option>
																				<option value="Not Applicable">Not Applicable</option>
                                                                            </select>

                                                                        <span class="label">Result Date: </span>
                                                                        <input type="text" name="result_date" id="result_date" class="datepicker form-control "   />

                                                                        <span class="label">Invoice No:</span>
                                                                        <input type="text" id="invoice_no" name="invoice_no" class="form-control "/>
                                                                         <span class="label">Invoice Value</span>
                                                                         <input type="text" name="invoice_value" id="invoice_value" class="form-control"  />
                                                                         <span class="label">Currency</span>
                                                                         <Select name="inv_currency" id="inv_currency" class="form-control">
                                                                                <option value="EUR"  >EUR</option>
                                                                                <option value="USD" >USD</option>
                                                                                <option value="BDT" >BDT</option>
                                                                            </select>
                                                                            <span class="label">Attach Invoice:</span>
                                                                            <span id="inv_file_path">Invoice File</span>
                                                                            <br/>
                                                                            <input type="file" name="invoice_file" >
                                                                            <span class="label">Inv. Receive Date</span>
                                                                            <input type="text" id="inv_rec_date" name="inv_rec_date" class="form-control datepicker"/>
                                                                            <span class="label">Inv. Send Date</span>

                                                                            <input type="text" id="inv_send_date" name="inv_send_date" class="form-control datepicker"/>
                                                                            <span class="label">Inv. Payment Date</span>

                                                                            <input type="text" id="inv_payment_date"  name="inv_payment_date" class="form-control datepicker" />

                                                                        <span class="label">Payment Approval Need:</span>

                                                                                <Select name="payment_status" id="payment_status" class="form-control" >

                                                                                <option value=""></option>
                                                                                <option value="1" >YES</option>
                                                                                <option value="2" >NO</option>
                                                                                </select>


                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                 <script type="text/javascript">
                                    jQuery(function(){

                                        $('.srcode').change(function() {
                                            if ($('.srcode:checked').length) {
                                                $("#table_details").switchClass( "col-md-12", "col-md-9", 1000, "easeInOutQuad" );
                                                $("#frm").show( 1000 );
                                                //$('#form_submit_btn').removeAttr('disabled');

                                                var sl=$(this).val();
                                                //if($(this).checked() == true){

                                                $.ajax({
                                                        url: "include/testing/Selftest.php",
                                                        type: "GET",
                                                        data: {token:"GET_selftest_result_status",sl: sl},
                                                        dataType:"json",
                                                        success: function (result) {
                                                            console.log(result);

                                                            $("#test_result_no").val(result["test_result_no"]);
                                                            $("#result").val(result["result"]);
                                                            var result_date='';
                                                            if(result["result_date"].substring(0, 10)!='1970-01-01')
                                                                result_date=result["result_date"].substring(0, 10);


                                                            $("#result_date").val(result_date);

                                                            $("#invoice_no").val(result["invoice_no"]);
                                                            $("#inv_currency").val(result["inv_currency"]);

                                                            $("#invoice_value").val(result["invoice_value"]);

                                                            var inv_rec_date='';
                                                            if((result["inv_rec_date"].substring(0, 10)!='1970-01-01')){
                                                                inv_rec_date=result["inv_rec_date"].substring(0, 10);
                                                            }

                                                            $("#inv_rec_date").val(inv_rec_date);

                                                            var inv_send_date='';
                                                            if((result["inv_send_date"].substring(0, 10)!='1970-01-01')){
                                                                inv_send_date=result["inv_send_date"].substring(0, 10);
                                                            }

                                                            $("#inv_send_date").val(inv_send_date);

                                                            var inv_payment_date='';
                                                            if((result["inv_payment_date"].substring(0, 10)!='1970-01-01')){
                                                                inv_payment_date=result["inv_payment_date"].substring(0, 10);
                                                            }

                                                            $("#inv_payment_date").val(inv_payment_date);
                                                            $("#payment_status").val(result["payment_status"]);



                                                            if(result["inv_file_path"]!=''){
                                                              var inv_file_path='<a  target="_blank" href="'+result["inv_file_path"]+'">Invoice File</a>';
                                                                $("#inv_file_path").html(inv_file_path);
                                                            }


                                                            if(result["file_path"]!=''){
                                                              var file_path='<a  target="_blank" href="'+result["file_path"]+'">Result File</a>';
                                                                $("#file_path").html(file_path);
                                                            }



                                                        }
                                                    });





                                            } else {
                                                //$('#form_submit_btn').attr('disabled', 'disabled');
                                                $("#frm").hide(1000);
                                                 $("#table_details").switchClass( "col-md-9", "col-md-12", 1000, "easeInOutQuad" );
                                            }
                                        });

                                    })

                                </script>

                                <?php
}

	public function str_result_bulk_entry_submit() {

		include "admin/connection.php";
		$user_id = $_SESSION['SESS_MEMBER_ID'];

		if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg = "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$sl = $_POST['str_no'];

		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$test_result = $_POST['test_result'];
		$result_date = $_POST['result_date'];
		$invoice_no = $_POST['invoice_no'];
		$invoice_value = $_POST['invoice_value'];
		if ($invoice_value == '') {
			$invoice_value = 0;
		}
		$test_result_no = $_POST['test_result_no'];
		$inv_currency = $_POST['inv_currency'];

		$inv_rec_date = $_POST["inv_rec_date"];
		$inv_send_date = $_POST["inv_send_date"];
		$inv_payment_date = $_POST["inv_payment_date"];

		$entry_date = date("Y-m-d");
		$entry_time = date("Y-m-d h:i:s A");
		$update_time = date("Y-m-d h:i:s A");
		$payment_status = $_POST["payment_status"];

		$target_path = '';
		$target_path = ReturnFieldValue("[tbl_test_self_result]", "test_result_no='$test_result_no'", "file_path");
		if (isset($_FILES['file']) && $_FILES['file']['name'] != '') {
			// If File selected then the following operation will be happen.
			$_FILES['file']['name'];
			$target_path = "test_result_attachment/" . $test_result_no . "~" . $_FILES['file']['name'];
			move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
		}

		$inv_target_path = '';
		$inv_target_path = ReturnFieldValue("[tbl_test_self_result]", "test_result_no='$test_result_no'", "inv_file_path");
		if (isset($_FILES['invoice_file']) && $_FILES['invoice_file']['name'] != '') {
			// If File selected then the following operation will be happen.
			$_FILES['invoice_file']['name'];
			$inv_target_path = "test_result_inv_attachment/" . $test_result_no . "~" . $_FILES['invoice_file']['name'];
			move_uploaded_file($_FILES['invoice_file']['tmp_name'], $inv_target_path);
		}

		foreach ($sl as $key => $value) {

			if (SeekRecord("tbl_test_self_result", "str_no=$value") == FALSE) {
				odbc_exec($conn_db, "INSERT INTO tbl_test_self_result(str_no)values($value) ");
			}

			$SQL = " UPDATE [tbl_test_self_result]
                                                SET
                                                 result='$test_result'
                                                ,result_date='$result_date'
                                                ,invoice_no='$invoice_no'
                                                ,invoice_value=$invoice_value
                                                ,inv_currency='$inv_currency'
                                                ,payment_approval_status='$payment_status'
                                                ,payment_status='Not Paid'
                                                ,inv_rec_date='$inv_rec_date'
                                                ,inv_send_date='$inv_send_date'
                                                ,inv_payment_date='$inv_payment_date'
                                                ,file_path='$target_path'
                                                ,test_result_no='$test_result_no'
                                                ,inv_file_path='$inv_target_path'
                                                ,update_by='$user_id'
                                                ,update_time='$update_time'
                                                WHERE
                                                str_no=$value";

			odbc_exec($conn_db, $SQL);

		}

		if (!odbc_error()) {
			odbc_commit($conn_db);
			echo '<script language="javascript">    alert("Operation Successfully Complete");   </script>';
		} else {

		}
		odbc_rollback($conn_db);
		odbc_close($conn_db);
	}

	public function str_result_entry($sl) {

		include "admin/connection.php";
		$str_no = $sl;

		$sql = "SELECT   * FROM tbl_test_self  WHERE sl=$sl";
		$rs = odbc_exec($conn_db, $sql);
		$f_no = odbc_num_fields($rs);
		?>
                                <form method="POST" action="home_testing.php" enctype="multipart/form-data"  role="form" >
                                    <input type="hidden" name="sql" value="str_result_entry_submit">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]); ?>">
                                    <input type="hidden" name="str_no" value="<?php echo $sl ?>" />
                                    <div class="sidebar">
                                        <ul>
                                            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                            <button type="submit" id="submit" value="Save">
                                                <li><a ><i class="fa fa-save fa-2x"></i></a></li>
                                            </button>
                                        </ul>
                                    </div>

                                    <div class="main-area">
                                        <div class="table-content">
                                            <div class="headerbar">
                                                <div style="padding:1px;">
                                                    <h4></h4>
                                                </div>
                                            </div>
                                            <div class="row-fluid">
                                                <div class="col-md-4" id="part_info">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            SELF TEST REQUEST INFORMATION
                                                        </div>
                                                        <div class="padded ">
                                                            <table class="table table-bordered table-condensed">
                                                                <?php
while (odbc_fetch_row($rs)) {
			$x = 1;

			for ($x; $x < $f_no; $x++) {
				echo "<tr>";
				if (($x % 2) == 0) {
					// echo "</tr><tr>";
				}
				echo "<th class='alert alert-success'><span class='label label-success'><a class='label label-warning'>" . $x . '</a> ' . strtoupper(str_replace("_", " ", odbc_field_name($rs, $x))) . "</span></th><td>" . odbc_result($rs, $x) . "</td>";

				echo "</tr>";
			}
		}
		?>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-8" id="part_dtls">
                                                    <div class="widget">
                                                        <div class="widget-title">
                                                            <h4>  <div id="col" class="btn btn-default btn-mini" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div>
                                                                RESULT ENTRY FORM</h4>

                                                        </div>

                                                        <?php
$sql = "SELECT * FROM [tbl_test_self_result] where [str_no]=$sl; ";
		$r = odbc_exec($conn_db, $sql);
		?>

                                                        <div class="row-fluid">

                                                            <div class=" box_part widget">
                                                                <table class="table table-condensed table-bordered">
                                                                    <tr>
                                                                        <td> <span class="label">Result No:</span></td>
                                                                        <td><input type="text" name="test_result_no" class="form-control " value="<?php echo odbc_result($r, 'test_result_no'); ?>" ></td>

                                                                        <td><span class="label">Attach Result:</span> </td>
                                                                        <td>
                                                                            <?php
$file_path = odbc_result($r, 'file_path');
		if ($file_path != '') {
			echo '<a  target="_blank" href="' . $file_path . '">Result File</a>';
		}
		?>
                                                                            <br/>
                                                                            <input type="file" name="file"  class="" />	</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><span class="label">Test Result:</span> </td>
                                                                        <td>   <Select name="test_result" class="form-control " id="test_result">
                                                                                <option value="Pass" <?php
if (odbc_result($r, "result") == "Pass") {
			echo "selected";
		}
		?> >Pass</option>
                                                                                <option value="Fail" <?php
if (odbc_result($r, "result") == "Fail") {
			echo "selected";
		}
		?>>Fail</option>
                                                                                <option value="Need" <?php
if (odbc_result($r, "result") == "Need") {
			echo "selected";
		}
		?>>Need</option>
                                                                            </select>
                                                                        </td>

                                                                        <td><span class="label">Result Date: </span></td>
                                                                        <td><input type="text" name="result_date" class="datepicker form-control "   value="<?php
if (odbc_result($r, 'result_date') != '') {
			echo date('Y-m-d', strtotime(odbc_result($r, 'result_date')));
		}
		?>" />
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="result_detail" style="<?php
if (odbc_result($r, "result") != "Fail") {
			echo "display:none; margin-top:10px;";
		}
		?>" >
                                                                        <td colspan="4" style="height:200px; overflow:auto; ">

                                                                            <table id="table_dynamic" class="table table-fixed table-condensed table-bordered table-hover"  >
                                                                                <thead>
                                                                                    <tr>
                                                                                            <!-- <th>MATERIAL</th><th>ITEM</th><th>TEST</th><th>METHOD</th><th>LIMIT</th><th>Result</th><th></th> -->
                                                                                        <th>MATERIAL</th><th>TEST </th><th>METHOD</th><th>LIMIT</th><th>RESULT</th><th>REMARKS</th><th></th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>

                                                                                    <?php
$trid = 100;
		if (odbc_result($r, "result") == "Fail") {

			$dtlQry = "SELECT * FROM [tbl_self_test_result_details] where str_no=$str_no";
			$rd = odbc_exec($conn_db, $dtlQry);
			while (odbc_fetch_row($rd)) {

				echo '<tr id="' . $trid . '"><td><input type="hidden" class="test_dup" name="sl[]" value="' . $trid . '"/>';
				echo '<input type="hidden" name="material[]" value="' . odbc_result($rd, "MATERIAL") . '"/>' . odbc_result($rd, "MATERIAL") . '</td>';

				echo '<td><input type="hidden" name="test[]" value="' . odbc_result($rd, "test_name") . '"/>' . odbc_result($rd, "test_name") . '</td>';
				echo '<td><input type="hidden" name="method[]" value="' . odbc_result($rd, "method") . '"/>' . odbc_result($rd, "method") . '</td>';
				echo '<td><input type="hidden" name="limit[]" value="' . odbc_result($rd, "limit") . '"/>' . odbc_result($rd, "limit") . '</td>';
				echo '<td><input type="hidden" name="result_test_wise[]" value="' . odbc_result($rd, "result_test_wise") . '"/>' . odbc_result($rd, "result_test_wise") . '</td>';
				echo '<td><input type="hidden" name="remarks[]" value="' . odbc_result($rd, "remarks") . '"/>' . odbc_result($rd, "remarks") . '</td>';
				echo '<td><i class="deleteButton fa fa-close"><i/></td></tr>';

				$trid++;
			}
		}
		?>


                                                                                    <tr id="trid_0">
                                                                                    <tr>
                                                                                </tbody>
                                                                            </table>
                                                                    </tr>
                                                                    <tr class="result_detail" style="<?php
if (odbc_result($r, "result") != "Fail") {
			echo "display:none; margin-top:10px;";
		}
		?>" >
                                                                        <td colspan="4">

                                                                            <table class="table alert-worning">
                                                                                <tr>
                                                                                    <td>
                                                                                        <span class="label label-primary">Material</span><br/>
                                                                                        <?php
$query_string = " select  MATERIAL, MATERIALDESC, SUPPLIER from	  dbo.tbl_test_self where sl=$sl ";
		$mrs = odbc_exec($conn_db, $query_string);
		?>
                                                                                        <select class="form-control" id="material" >
                                                                                            <option value=""></option>
                                                                                            <?php
while (odbc_fetch_row($mrs)) {
			$MATERIAL = odbc_result($mrs, "MATERIAL");
			$MATERIALDESC = odbc_result($mrs, "MATERIALDESC");
			$SUPPLIER = odbc_result($mrs, "SUPPLIER");
			ECHO '<option VALUE="' . $MATERIAL . '">' . $MATERIALDESC . ' [' . $SUPPLIER . ']</option>';
		}
		?>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span class="label label-primary">TEST</span><br/>
                                                                                        <select id="test"  class=" form-control"   placeholder="TEST">
                                                                                            <?php
$sql = "SELECT DISTINCT test_name FROM [tbl_testing_fail_parameter]";
		$rs = odbc_exec($conn_db, $sql);
		echo '<option value=""></option>';
		while (odbc_fetch_row($rs)) {
			echo '<option value="' . odbc_result($rs, "test_name") . '">' . odbc_result($rs, "test_name") . '</option>';
		}
		?>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span class="label label-primary">METHOD</span><br/> <span id="method" ></span>
                                                                                        <input id="h_method" type="hidden" class="form-control"  placeholder="Article" />
                                                                                    </td>
                                                                                    <td><span class="label label-primary">LIMIT</span><br/><!--<span id="limit" ></span>-->
                                                                                        <input id="h_limit" type="text" class=" form-control" placeholder="Limit" name="Limit" />
                                                                                        <input type="hidden"  id="sl" >
                                                                                    </td>
                                                                                    <td>
                                                                                        <span class="label label-primary">RESULT</span><br/>
                                                                                        <input type="text" name="test_wise_result"  id="test_wise_result" class=" form-control" />
                                                                                    </td>
                                                                                    <td>
                                                                                        <span class="label label-primary">Remarks</span><br/>

                                                                                        <input type="text" id="remarks" >

                                                                                    </td>
                                                                                    <td>
                                                                                        <button id="addButton" type="button" class="btn btn-primary btn-sm" ><i class="fa fa-plus"></i></button>
                                                                                    </td>

                                                                                </tr>
                                                                            </table>

                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><span class="label">Invoice No:</span></td>
                                                                        <td> <input type="text" name="invoice_no" class="form-control "  value="<?php echo odbc_result($r, 'invoice_no'); ?>" />
                                                                        </td>

                                                                        <td> <span class="label">Invoice Value</span> </td>
                                                                        <td> <input type="text" name="invoice_value" class="form-control"  value="<?php echo odbc_result($r, 'invoice_value'); ?>" /></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><span class="label">Currency</span></td>
                                                                        <td><Select name="inv_currency" class="form-control">
                                                                                <option value="EUR" <?php
if (odbc_result($r, "result") == "EUR") {
			echo "selected";
		}
		?> >EUR</option>
                                                                                <option value="USD" <?php
if (odbc_result($r, "result") == "USD") {
			echo "selected";
		}
		?>>USD</option>
                                                                                <option value="BDT" <?php
if (odbc_result($r, "result") == "BDT") {
			echo "selected";
		}
		?>>BDT</option>
                                                                            </select>
                                                                        </td>

                                                                        <td> <span class="label">Attach Invoice:</span></td>
                                                                        <td>
                                                                            <?php
$inv_file_path = odbc_result($r, 'inv_file_path');
		if ($inv_file_path != '') {
			echo '<a target="_blank" href="' . $inv_file_path . '">Invoice File</a>';
		}
		?>
                                                                            <br/>
                                                                            <input type="file" name="invoice_file" >
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><span class="label">Inv. Receive Date</span></td>
                                                                        <td> <input type="text" id="inv_rec_date" name="inv_rec_date" class="form-control datepicker"  value="<?php
if (odbc_result($r, 'inv_rec_date') != '') {
			echo date('Y-m-d', strtotime(odbc_result($r, 'inv_rec_date')));
		}
		?>"/>
                                                                        </td>

                                                                        <td> <span class="label">Inv. Send Date</span></td>
                                                                        <td>
                                                                            <input type="text" id="inv_send_date" name="inv_send_date" class="form-control datepicker"  value="<?php
if (odbc_result($r, 'inv_send_date') != '') {
			echo date('Y-m-d', strtotime(odbc_result($r, 'inv_send_date')));
		}
		?>"/>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><span class="label">Inv. Payment Date</span></td>
                                                                        <td>
                                                                            <input type="text" id="inv_payment_date"  name="inv_payment_date" class="form-control datepicker"  value="<?php
if (odbc_result($r, 'inv_payment_date') != '') {
			echo date('Y-m-d', strtotime(odbc_result($r, 'inv_payment_date')));
		}
		?>"/>
                                                                        </td>

                                                                        <td><span class="label">Payment Approval Need:</span> </td>
                                                                        <td>
                                                                            <!-- <input type="radio" name="payment_status" checked value="Not Paid" >No
                                                                            <input type="radio" name="payment_status" <?php //if (isset($payment_by) && $payment_by == "Customer" && odbc_result($r, "payment_status") == "") echo "checked"; ?>  value="Paid">Yes -->


																		<Select name="payment_status" class="form-control"  >
<option value=""></option>
<option value="1" <?php if (odbc_result($r, "payment_approval_status") == 1) {echo "selected";}?> >YES</option>
<option value="2" <?php if (odbc_result($r, "payment_approval_status") == 2) {echo "selected";}?>>NO</option>
</select>
																		</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </form>
                                <script type="text/javascript">

                                    $(function () {

                                        //$("#result_parameter").fadeOut();



                                        var test_result = $("#test_result").val();
                                        if (test_result == "Fail") {
                                            $(".result_detail").fadeIn();

                                        } else {
                                            $(".result_detail").fadeOut();

                                        }

                                        $("body").on("change", "#test_result", function () {
                                            var test_result = $("#test_result").val();
                                            if (test_result == "Fail") {
                                                $(".result_detail").fadeIn();

                                            } else {
                                                $(".result_detail").fadeOut();

                                            }
                                        });

                                        $("body").on("change", "#item", function () {
                                            var item = $(this).val();
                                            $("#test").html("");
                                            $.ajax({
                                                url: "include/testing/ajax_test_list.php",
                                                type: "GET",
                                                data: {item: item, token: "get_test"},
                                                success: function (data) {
                                                    $("#test").append(data);
                                                }
                                            });
                                        }); //end item


                                        $("body").on("change", "#test", function () {
                                            var test = $(this).val();
                                            var item = $("#item").val();

                                            $.ajax({
                                                url: "include/testing/ajax_test_list.php",
                                                type: "GET",
                                                beforeSend: function () {
                                                    $("#addButton").prop('disabled', true);
                                                },
                                                /*data:{item:item, test:test, token:"get_method_limit"},*/
                                                data: {test: test, token: "get_method_limit"},
                                                dataType: "json",
                                                success: function (dtl_data) {

                                                    $("#method").html(dtl_data.method);
                                                    $("#h_method").val(dtl_data.method);
                                                    $("#limit").html(dtl_data.limit);
                                                    $("#h_limit").val(dtl_data.limit);
                                                    $("#sl").val(dtl_data.sl);

                                                    $("#addButton").prop('disabled', false);

                                                }
                                            });
                                        }); //end item


                                        var c = 0;
                                        $('body').on('click', '#col', function () {
                                            if (c == 0) {
                                                $('#part_info').removeClass();
                                                $('#part_info').hide();

                                                $('#part_dtls').removeClass("col-md-8");
                                                $('#part_dtls').addClass("col-md-12");
                                                $(this).html('<i class="fa fa-compress"></i>');
                                                c = 1;
                                            } else {
                                                $('#part_info').addClass("col-md-4");
                                                $('#part_info').show();

                                                $('#part_dtls').removeClass("col-md-12");
                                                $('#part_dtls').addClass("col-md-8");
                                                $(this).html('<i class="fa fa-expand"></i>');
                                                c = 0;
                                            }
                                        });

                                        function clear_text() {
                                            $("#method").html("");
                                            $("#h_method").val("");
                                            $("#limit").html("");
                                            $("#h_limit").val("");
                                            $("#sl").val("");
                                            $("#addButton").prop('disabled', true);

                                        }

                                        var trid = 10;

                                        $("#addButton").click(function () {

                                            //var item = $("#item").val();
                                            var sl = $("#sl").val();
                                            var method = $("#h_method").val();
                                            var limit = $("#h_limit").val();
                                            var material = $("#material").val();

                                            var test_wise_result = $("#test_wise_result").val();
                                            var remarks = $("#remarks").val();
                                            var r = "0";

                                            var test = $("#test").val();
                                            if (test == '') {
                                                alert("Sorry!!! Please Select Item.");
                                                $("#test").focus();
                                                return;
                                            }


                                            if (test_wise_result == '') {
                                                alert("Sorry!!! Result Field is blank.");
                                                $("#test_wise_result").focus();
                                                return;
                                            }



                                            var new_row;
                                            new_row = '<tr id="' + trid + '"><td><input type="hidden" class="test_dup" name="sl[]" value="' + sl + '"/>';
                                            new_row += '<input type="hidden" name="material[]" value="' + material + '"/>' + material + '</td>';

                                            new_row += '<td><input type="hidden" name="test[]" value="' + test + '"/>' + test + '</td>';
                                            new_row += '<td><input type="hidden" name="method[]" value="' + method + '"/>' + method + '</td>';
                                            new_row += '<td><input type="hidden" name="limit[]" value="' + limit + '"/>' + limit + '</td>';
                                            new_row += '<td><input type="hidden" name="result_test_wise[]" value="' + test_wise_result + '"/>' + test_wise_result + '</td>';
                                            new_row += '<td><input type="hidden" name="remarks[]" value="' + remarks + '"/>' + remarks + '</td>';
                                            new_row += '<td><i class="deleteButton fa fa-close"><i/></td></tr>';

                                            $("#table_dynamic").append(new_row);
                                            clear_text();

                                            $("#test").focus();
                                            trid++;

                                        });


                                        function Remove_all_row() {
                                            $('.deleteButton').each(function () {
                                                $(this).closest('tr').remove();
                                            });

                                        }

                                        $('body').on("click", ".deleteButton", function (e) {
                                            var target = e.target;
                                            $(target).closest('tr').remove();
                                            //total_cal();
                                        });

                                    });

                                </script>



                                <?php
}

	public function str_result_entry_submit() {

		include "admin/connection.php";
		$user_id = $_SESSION['SESS_MEMBER_ID'];

		if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg = "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$str_no = $_POST['str_no'];

		if (SeekRecord("tbl_test_self_result", "str_no=$str_no") == FALSE) {
			odbc_exec($conn_db, "INSERT INTO tbl_test_self_result(str_no)values($str_no) ");
		}

		$_SESSION['prevFormID'] = $_POST['user_from_id'];

		$test_result = $_POST['test_result'];
		$result_date = $_POST['result_date'];
		$invoice_no = $_POST['invoice_no'];
		$invoice_value = $_POST['invoice_value'];
		if ($invoice_value == '') {
			$invoice_value = 0;
		}
		$test_result_no = $_POST['test_result_no'];
		$inv_currency = $_POST['inv_currency'];

		$inv_rec_date = $_POST["inv_rec_date"];
		$inv_send_date = $_POST["inv_send_date"];
		$inv_payment_date = $_POST["inv_payment_date"];

		$entry_date = date("Y-m-d");
		$entry_time = date("Y-m-d h:i:s A");
		$update_time = date("Y-m-d h:i:s A");
		$payment_status = $_POST["payment_status"];

		$target_path = '';
		$target_path = ReturnFieldValue("[tbl_test_self_result]", "str_no=$str_no", "file_path");
		if (isset($_FILES['file']) && $_FILES['file']['name'] != '') {
			// If File selected then the following operation will be happen.
			$_FILES['file']['name'];
			$target_path = "test_result_attachment/" . $str_no . "~" . $_FILES['file']['name'];
			move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
		}

		$inv_target_path = '';
		$inv_target_path = ReturnFieldValue("[tbl_test_self_result]", "str_no=$str_no", "inv_file_path");
		if (isset($_FILES['invoice_file']) && $_FILES['invoice_file']['name'] != '') {
			// If File selected then the following operation will be happen.
			$_FILES['invoice_file']['name'];
			$inv_target_path = "test_result_inv_attachment/" . $str_no . "~" . $_FILES['invoice_file']['name'];
			move_uploaded_file($_FILES['invoice_file']['tmp_name'], $inv_target_path);
		}

		$SQL = " UPDATE [tbl_test_self_result]
                                                SET
                                                 result='$test_result'
                                                ,result_date='$result_date'
                                                ,invoice_no='$invoice_no'
                                                ,invoice_value=$invoice_value
                                                ,inv_currency='$inv_currency'
                                                ,payment_approval_status='$payment_status'
                                                ,payment_status='Not Paid'
                                                ,inv_rec_date='$inv_rec_date'
                                                ,inv_send_date='$inv_send_date'
                                                ,inv_payment_date='$inv_payment_date'
                                                ,file_path='$target_path'
                                                ,test_result_no='$test_result_no'
                                                ,inv_file_path='$inv_target_path'
                                                ,update_by='$user_id'
                                                ,update_time='$update_time'
                                                WHERE
                                                str_no=$str_no";

		odbc_exec($conn_db, $SQL);

		/**
		 * Details Data Insert Process
		 *
		 */
		odbc_exec($conn_db, "DELETE FROM [tbl_self_test_result_details] WHERE str_no=$str_no");
		if ($test_result == 'Fail') {
			$value = '';
			if (isset($_POST["sl"])) {

				$sl = $_POST["sl"];

				foreach ($sl as $key => $val) {

					$t_sl = $val;
					$material = $_POST['material'][$key];
					//	$item=$_POST['item'][$key];
					$test = $_POST['test'][$key];
					$method = $_POST['method'][$key];
					$limit = $_POST['limit'][$key];
					$result_test_wise = $_POST['result_test_wise'][$key];
					$remarks = $_POST['remarks'][$key];

					$value .= "($str_no, $t_sl,'$material','$test','$method','$limit','$result_test_wise','$remarks','$user_id','$entry_date','$entry_time') ,";
				}
			}
			$value = rtrim($value, " ,");

			$SQL = "INSERT INTO [tbl_self_test_result_details]
                                                                    ([str_no]
                                                                    ,[t_sl]
                                                                    ,[MATERIAL]
                                                                    ,[test_name]
                                                                    ,[method]
                                                                    ,[limit]
                                                                    ,[result_test_wise]
                                                                    ,[remarks]
                                                                    ,[user_id]
                                                                    ,[entry_date]
                                                                    ,[entry_time])
                                                              VALUES
                                                              $value ";

			odbc_exec($conn_db, $SQL);

			odbc_exec($conn_db, "INSERT INTO tbl_self_test_result_details_history select * from tbl_self_test_result_details where str_no=$str_no");
		}

		if (!odbc_error()) {
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Operation Successfully Complete");	</script>';
		} else {

		}
		odbc_rollback($conn_db);
		odbc_close($conn_db);
	}

	function selftest_details_report() {
		?>
<form method="POST" action="home_testing.php" enctype="multipart/form-data" role="form">
<input type="hidden" name="sql" value="selftest_details_report_submit">
<input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION["SESS_MEMBER_ID"]); ?>">
<input type="hidden" name="str_no" value="" />
<div class="sidebar">
<ul>
<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
</ul>
</div>
<div class="main-area">
<div class="table-content">
<div class="headerbar">
<div style="padding: 1px;"><h4></h4></div>
</div>
<div class="row-fluid">
<div class="col-md-4" id="part_info">
<div class="widget">
<div class="widget-title">SELF TEST DETAILS</div>
<div class="padded ">
<table class="table table-noborder">
<tr>
<td>SEASON</td>
<td>
<div class="row">
<div class="col-md-6">
<select class="form-control" name="season">
<option></option>
<option>AW</option>
<option>SS</option>
</select>
</div>
<div class="col-md-6">
<select class="form-control" name="season_year">
<option></option>
<?php
for ($i = date("y") + 1; $i >= 12; $i--) {
			echo "<option value='" . $i . "'>" . $i . "</option>";
		}
		?>
</select>
</div>
</div>
</td>
</tr>
<tr>
<th>Entry</th>
<td>
<div class="row">
<div class="col-md-6">
<select name="month" class="form-control">
<option></option>
<?php
for ($i = 1; $i <= 12; $i++) {
			$m = date("F", strtotime(date("Y") . "-" . $i . "-01"));
			echo "<option value='" . $i . "'>" . $m . "</option>";
		}
		?>
</select>
</div>
<div class="col-md-6">
<select name="year" class="form-control">
<option></option>
<?php
for ($i = date("Y"); $i >= 2012; $i--) {
			echo "<option value='" . $i . "'>" . $i . "</option>";
		}
		?>
</select>
</div>
</div>
</td>
</tr>
<tr>
<th>STR No</th>
<td><input type="text" name="str_no" class="form-control"></td>
</tr>
<tr>
<th>Material</th>
<td><input type="text" name="material" id="material"
class="form-control material"></td>
</tr>
<tr>
<th>Result No</th>
<td><input type="text" name="result_no"
class="form-control"></td>
</tr>
</table>
</div>
<div class="panel-footer">
<button type="submit" class="btn">Submit</button>
</div>
</div>
</div>
</div>
</div>
</div>
</form>
<?php
}
	function selftest_details_report_submit() {
		include "admin/connection.php";
		$str_no = $_POST["str_no"];
		$season = $_POST["season"];
		$season_year = $_POST["season_year"];
		$month = $_POST["month"];
		$year = $_POST["year"];
		$material = $_POST["material"];
		$result_no = $_POST["result_no"];
		$condition = "";
		if ($str_no != "") {
			$condition = " AND ts.sl=$str_no";
		}
		if ($season != "" && $season_year != "") {
			$condition = " AND season='$season' AND season_year=$season_year";
		}
		if ($month != "" && $year != "") {
			$condition .= " AND month(ts.[entry_date])= $month AND year(ts.[entry_date])=$year";
		}
		if ($material != "") {
			$condition .= " AND material='$material'";
		}
		if ($month != "" && $year != "") {
			$condition .= " AND month(ts.[entry_date])= $month AND year(ts.[entry_date])=$year";
		}
		if ($result_no != "") {
			$condition .= " AND test_result_no='$result_no'";
		}

		$sql = "SELECT
ts.sl str_no
,self_trf_no
,[season]
,[season_year],[year]
,[material],[materialdesc]
,[qty],[uom],[color],[lot_no]
,[imp_inv_no],[supplier]
,[payment_by],[cust_code]
,[testing_reference],[advised_by]
,[lab_name],[remarks]
,ts.[status] ts_status
,ts.[entry_date] ts_entry_date
,[test_submit_date],[result_due_date]
,[test_submit_by],tsr.[status] result_status
,[invoice_no],[invoice_value]
,[payment_status],[payment_status_date],[result]
,[result_date],[file_path]
,[inv_file_path],[test_result_no]
,[inv_currency],[inv_rec_date]
,[inv_send_date],[inv_payment_date]
,tsr.[entry_date] resut_entry_date
,[update_time]
FROM [tbl_test_self] ts
left outer join dbo.tbl_test_self_result tsr on ts.sl=tsr.str_no
WHERE ts.sl<> 0 $condition";

		$sql = "SELECT
ts.sl str_no
,self_trf_no
,[season]
,[season_year],[year]
,ts.[material],[materialdesc]
,[qty],[uom]
,[color]
,[supplier]
,[lot_no]
,[imp_inv_no]
,[testing_reference]
,trd.test_name
,[lab_name]
,trd.method
, trd.limit
, trd.result_test_wise
,[result]
,[test_result_no]
,[invoice_no]
,[invoice_value]
,[inv_currency]
,[payment_by]
,[payment_status]
,[advised_by]
,ts.[remarks]
,ts.[entry_date] ts_entry_date
,[test_submit_date]
,[result_due_date]
,[result_date]
,[inv_rec_date]
,[inv_send_date]
,[update_time]
,[test_submit_by]
,[cust_code]
,ts.[status] ts_status
,[payment_status_date]
,[file_path]
,[inv_file_path]
,[inv_payment_date]
,tsr.[entry_date] resut_entry_date
,tsr.[status] result_status
FROM [tbl_test_self] ts
left outer join dbo.tbl_test_self_result tsr on ts.sl=tsr.str_no
left outer join tbl_self_test_result_details trd on trd.str_no=tsr.str_no
WHERE ts.sl<> 0 $condition";

		$sql1 = "SELECT
ts.sl str_no,self_trf_no,season,season_year,year,strf_file_path
,[material],[materialdesc],inv_file_path
,[lab_name],[test_result_no],[result],[invoice_no]
,[invoice_value],file_path
,[inv_send_date],[inv_rec_date]
FROM [tbl_test_self] ts
left outer join dbo.tbl_test_self_result tsr on ts.sl=tsr.str_no
WHERE ts.sl<> 0 $condition";

		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SELFTEST DETAILS';
		$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
		$rs = odbc_exec($conn_db, $sql1);
		?>
<div class="sidebar">
	<ul>
		<li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
	</ul>
</div>
<div class="main-area">
	<div class="table-content">
		<div class="headerbar">
			<div style="padding: 1px;"><h4></h4></div>
		</div>
		<div class="row-fluid">
			<div class="col-md-12" id="part_info">
				<div class="widget">
					<div class="widget-title">
						<a href="write_excel.php" target="__blank" class="btn">Excel</a>
					</div>
					<div class="padded">
						<?php //echo odbc_result_all ( $rs, ' class="table table-bordered"' ); ?>
						<?php //echo '<a href="#">'.odbc_result($rs, "self_trf_no").'</a>'; ?>
						<table id="datatable-3" class="table table-condensed table-bordered">
						<thead>
							<tr>
								<th>STR No</th>
								<th>SELF TRF NO</th>
								<th>MATERIAL</th>
								<th>MATERIAL DESC</th>
								<th>LAB NAME</th>
								<th>TEST NO</th>
								<th>RESULT</th>
								<th>INVOICE NO</th>
								<th>INV. AMOUNT</th>
								<th>INV. SEND DT</th>
								<th>INV. RECE DT</th>
							</tr>
						</thead>
						<tbody>
							<?php
while (odbc_fetch_row($rs)) {
			?>
							<tr>
								<td class="tdn"><?php echo trim(odbc_result($rs, "str_no")); ?></td>
								<td><?php echo '<a href="' . odbc_result($rs, "strf_file_path") . '">' . odbc_result($rs, "self_trf_no") . '</a>'; ?></td>
								<td><?php echo odbc_result($rs, "material"); ?></td>
								<td><?php echo odbc_result($rs, "materialdesc"); ?></td>
								<td><?php echo odbc_result($rs, "lab_name"); ?></td>
								<td><?php echo '<a href="' . odbc_result($rs, "file_path") . '">' . odbc_result($rs, "test_result_no") . '</a>'; ?></td>
								<td><?php echo odbc_result($rs, "result"); ?></td>
								<td><?php echo '<a href="' . odbc_result($rs, "inv_file_path") . '">' . odbc_result($rs, "invoice_no") . '</a>'; ?></td>
								<td><?php echo odbc_result($rs, "invoice_value"); ?></td>
								<td><?php echo date('Y-m-d', strtotime(odbc_result($rs, "inv_send_date"))); ?></td>
								<td><?php echo date('Y-m-d', strtotime(odbc_result($rs, "inv_rec_date"))); ?></td>
							</tr>
							<?php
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
<?php
}

} // self test class end.