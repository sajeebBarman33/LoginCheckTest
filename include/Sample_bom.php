<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Sample_bom
 *
 * @author abid0_000
 */
if (isset($_GET['token']) && $_GET['token'] == 'check_article' && isset($_GET['sample_order_id']) && isset($_GET['bom_no'])) {
    require '../include/function_common.php';

    $sample_order_id = trim($_GET['sample_order_id']);
    $bom_no = trim($_GET['bom_no']);
    if (SeekRecord("tbl_sample_order s, tbl_bom_master b", " s.sample_order_id=$sample_order_id AND b.bom_no='$bom_no' AND s.apex_sales_part=b.apex_sales_part ") == true) {
        echo "valid";
    } else {
        echo "Invalid";
    }
    exit;
}


if (isset($_GET['token']) && $_GET['token'] == 'sample_details' && isset($_GET['sample_order_id'])) {
    require '../admin/connection.php';

    $sample_order_id = $_GET['sample_order_id'];

    $sql = "select * from tbl_sample_order where sample_order_id=$sample_order_id";

    $rs = odbc_exec($conn_db, $sql);
    $field = odbc_num_fields($rs);
    ?>
    <div class="row">
        <div class="col-md-5 padded">
            <table class="table table-bordered">
                <?php
                for ($n = 1; $n <= $field; $n++) {
                    echo '<tr>';
                    echo '<th class="alert alert-success"><span class="label label-success">' . strtoupper(str_replace("_", " ", odbc_field_name($rs, $n))) . '</span></th><td>' . odbc_result($rs, $n) . '</td>';
                    echo '</tr>';
                }
                ?>
            </table>    
        </div>
        <div class="col-md-7 ">
            <table class="table  table-bordered">
                <tbody>
                    <?php
                    $sql = "SELECT [element]      ,[material]      ,[um]  FROM [tbl_sample_material_dtls] where sample_order_id=$sample_order_id";

                    $rs = odbc_exec($conn_db, $sql);
                    $field = odbc_num_fields($rs);

                    echo '<thead><tr>';
                    for ($n = 1; $n <= $field; $n++) {

                        echo '<td class="alert alert-success"><span class="label label-success">' . strtoupper(str_replace("_", " ", odbc_field_name($rs, $n))) . '</span></td>';
                    }echo '</tr></thead><tbody>';
                    while (odbc_fetch_row($rs)) {
                        echo '<tr>';
                        for ($n = 1; $n <= $field; $n++) {

                            echo '<td>' . odbc_result($rs, $n) . '</td>';
                        }
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    exit;
}

if (isset($_GET['token']) && $_GET['token'] == "sample_article_without_bom") {

    require '../admin/connection.php';

    $season = $_GET['season'];
    $sql = "select distinct s.apex_sales_part, a.last from VIEW_SAMPLE_ALL s left outer join tbl_article_last  a on s.apex_sales_part=a.apex_sales_part 
			where s.apex_sales_part not in(select apex_sales_part from tbl_bom_master)
			AND s.sample_order_no like '" . $season . "%'";

    $rs = odbc_exec($conn_db, $sql);

    $sql = "select distinct s.sample_order_id, s.sample_order_no, s.apex_sales_part, a.last from VIEW_SAMPLE_ALL s left outer join tbl_article_last  a on s.apex_sales_part=a.apex_sales_part 
			where s.apex_sales_part not in(select apex_sales_part from tbl_bom_master)
			AND s.sample_order_no like '" . $season . "%'";

    $rsd = odbc_exec($conn_db, $sql);

    $x = 0;
    $y = 0;
    ?>


    <div class="panel with-nav-tabs panel-default">
        <div class="panel-heading">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab1default" data-toggle="tab">Article</a></li>
                <li><a href="#tab2default" data-toggle="tab">Article Wise Sample</a></li>
            </ul>
        </div>
        <div class="panel-body">
            <div class="tab-content">
                <div class="tab-pane fade in active" id="tab1default">
                    <table class="table">
                        <thead>
                            <tr><th>Sl</th>
                                <th>Article</th>
                                <th>Last</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while (odbc_fetch_row($rs)) {
                                $x++;
                                echo '<tr><td>' . $x . '</td>
										<td>' . odbc_result($rs, "apex_sales_part") . '</td>
										<td>' . odbc_result($rs, "last") . '</td>
									</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="tab2default">
                    <table class="table">
                        <thead>
                            <tr><th>Sl</th>
                                <th>Sample Order ID</th>
                                <th>Sample Order No</th>
                                <th>Article</th>
                                <th>Last</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while (odbc_fetch_row($rsd)) {
                                $y++;
                                echo '<tr>
									<td>' . $y . '</td>
										<td>' . odbc_result($rsd, "sample_order_id") . '</td>
										<td>' . odbc_result($rsd, "sample_order_no") . '</td>
										<td>' . odbc_result($rsd, "apex_sales_part") . '</td>
										<td>' . odbc_result($rsd, "last") . '</td>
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
    exit;
}

class Sample_bom {

    //put your code here
	public $db;
	public function __construct() {
		include 'admin/connection.php';
		$this->db = $conn_db;
	}

    public function change_request_form() {
        require 'admin/connection.php';
        ?>
        <form method="post" action="techsheet.php" id="change_request_form" onKeyPress="return disableEnterKey(event)">
            <input type="hidden" name="sql" value="change_request_form_submit"/>
            <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                    <!-- <a><button class="btn btn-link" type="submit"> <i class="fa fa-save fa-2x"></i></button></a>  -->
                        <a href="#" onclick="document.forms['change_request_form'].submit();  return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Change Request Form</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-5">
                                <div class="widget">
                                    <div class="widget-title">
                                        Enter Change(s) Here
                                    </div>
                                    <div class="padded">
                                        <label>Sample Order No</label>
                                        <?php
                                        $sql = "SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1
								UNION ALL
							SELECT distinct[sample_order_no] FROM tbl_sample_info where valid=1";
                                        $rs = odbc_exec($conn_db, $sql);
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $type_ahead_data = '';
                                        while (odbc_fetch_row($rs)) {
                                            $srf_no = odbc_result($rs, "sample_order_no");
                                            $type_ahead_data.="&quot;" . $srf_no . "&quot;,";
                                        }
                                        $type_ahead_data = rtrim($type_ahead_data, ",");
                                        ?>
                                        <input class="" id="srf_no" required data-items="15" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder="" data-source="[<?php echo $type_ahead_data; ?>]" type="text">
                                        <table class="text-center" id="sample_material">
                                            <tr>
                                                <th >Element</th>
                                                <th>Material</th>
                                                <th class="text-right" align="right"><a href="#" id="cmd_add_row" class="btn btn-success btn-mini "> <i class="fa fa-plus"> Row</i></a></th>
                                            </tr>
                                            <tr id="row_add1">
                                                <td>
                                                    <input type="hidden" name="sl[]" value="100">
                                                    <select name="element[]" class="input-medium" id="element" >
                                                        <option>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text"  name="material[]" />
                                                </td>
                                                <td>
                                                    <a href="#" id="1"  class="drop btn btn-danger btn-mini" name="drop"> <i class="fa fa-trash-o fa-lg"></i></a>
                                                </td>
                                            </tr>
                                        </table>
                                        <label>Remarks</label>
                                        <textarea class="form-control" name="remarks" rows="8"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="widget">
                                    <div class="widget-title">
                                        Change Request List With Status
                                    </div>
                                    <div class="padded">
                                        <?php
                                        $sql = " select distinct sample_order_no, remarks, isnull(status,'Pending') [status] from tbl_sample_material_change_request "
                                                . " WHERE status <>'complete' or status='Pending'";
												
										
										$sql = " select distinct sample_order_no, remarks, isnull(status,'Pending') [status]

				,case when status='Pending' then '<a href=" . '"techsheet.php?m=remove_srf_change_request&id=' . "'+CONVERT(varchar(100), srf_change_req_code)+'" . '" class="btn btn-danger btn-mini" onclick="return confirm('."''Are you sure?''".')" ><i class="fa fa-times"></i></a>' . "' else '' end Action from tbl_sample_material_change_request " . " WHERE status <>'complete' or status='Pending'";
												
												
                                        $rs = odbc_exec($conn_db, $sql);
                                        echo ODBCToHTMLTable($rs, 'class="table table-bordered"', "");
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
    }

    public function change_request_form_submit() {
        include('admin/connection.php');
        $user_id = $_SESSION['SESS_MEMBER_ID'];

        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $msg = "Form Already Submitted ";
            message($msg);
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        $sample_order_on = $_POST['sample_order_no'];
        $sl = $_POST['sl'];
        $element = $_POST['element'];
        $remarks = $this->Clean($_POST['remarks']);
        $entry_date = date("Y-m-d");
        $val = "";
		
				odbc_autocommit ( $conn_db, false );
		
		
		$srf_change_req_code = ReturnFieldValue ( "tbl_serial_manage", "", "srf_change_req_code+1" );
		
		odbc_exec($this->db,"UPDATE tbl_serial_manage SET srf_change_req_code=$srf_change_req_code ");

		        if(SeekRecord("[view_im_order_with_sample] "," order_id not in(select order_id from tbl_om_data where technical_sheet_status='Delivered to Floor') and  sample_order_no='$sample_order_on' ")==false && SeekRecord("view_im_order_with_sample","sample_order_no='$sample_order_on'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){
        	?>
        	      <script language="javascript">	alert("Sorry, One or More order into floor which is connected with sample order no <?php echo $sample_order_on; ?>> ");</script>
        	<?php
        	
        	$this->change_request_form();
        	
        }else{

        $query = "INSERT INTO [tbl_sample_material_change_request]
			   ([sample_order_no]
			   ,[remarks]
                           ,[user_id]
			   ,[entry_date]
                           ,[status],srf_change_req_code)
				VALUES
			   ('$sample_order_on','$remarks','$user_id','$entry_date','Pending',$srf_change_req_code)";
        odbc_exec($conn_db, $query);
        if (isset($sl)) {
            foreach ($sl as $i => $sl1) {

                $element1 = $element[$i];
                $material1 = trim($this->Clean($_POST['material'][$i]));
                if ($material1 != "") {
                    $val.="('$sample_order_on','$element1','$material1','$user_id','$entry_date','Pending',$srf_change_req_code),";
                }
            }
            $val = rtrim($val, ',');
            if ($val != '') {
                $query = "INSERT INTO [tbl_sample_material_change_request_details]
			   ([sample_order_no]
			   ,[element]
			   ,[material]
			   ,[user_id]
			   ,[entry_date]
                           ,[status],srf_change_req_code)
				VALUES
			   $val";
                odbc_exec($conn_db, $query);
            }

            $this->bom_change_req_email($sample_order_on);

            if (!odbc_error()) {
                odbc_commit($conn_db);
                ?>
                <script language="javascript">	alert("sample change request save Successfully");</script>
                <?php
            } else {
                odbc_rollback($conn_db);
            }

            odbc_close($conn_db);

            $this->change_request_form();
        }
		}
    }

    public function Clean($input = null) {
        return str_replace("'", "", $input);
    }

    public function bom_change_req_email($sample_order_no = null) {

        include("admin/connection.php");
        $email_message = '';
        $to = $_SESSION['SESS_EMAIL'];
        $to_name = $_SESSION['SESS_NAME'];

        $sql = "SELECT *  FROM [tbl_user] WHERE user_area in('PD','OM') AND user_email is not null  ";

        $rs = odbc_exec($conn_db, $sql);

        if (!$rs) {
            exit("Error in SQL" . $rs);
        }

        while (odbc_fetch_row($rs)) {
            $r_email = odbc_result($rs, "user_email");
            $c = $r_email;
            $cc_to[] = $c;
        }

        $cc = implode(", ", $cc_to);

        $bom_no = ReturnFieldValue("tbl_sample_info", "sample_order_no='$sample_order_no'", "bom_no");

        $email_message = 'Dear Sir,<br/><br/>
        User ' . $to_name . ' has been sent a change request for Sample Order No.' . $sample_order_no . ' and BOM No . ' . $bom_no . '<br/>';

        $email_message.= '<br/><br/>';

        $query = "SELECT [element]  ,[material] FROM [tbl_sample_material_change_request_details]
			    WHERE [sample_order_no]='$sample_order_no' and [status]='Pending' ";
        $rs = odbc_exec($conn_db, $query);
        $rs2 = odbc_exec($conn_db, $query);
        if (best_odbc_num_rows($rs) > 0) {
            $email_message.= ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
        }


        $query = "SELECT distinct remarks FROM [tbl_sample_material_change_request]
			    WHERE [sample_order_no]='$sample_order_no' and [status]='Pending' ";
        $rs = odbc_exec($conn_db, $query);
        $rs2 = odbc_exec($conn_db, $query);
        if (best_odbc_num_rows($rs) > 0) {
            $email_message.= ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
        }

        $email_message.='<br>
<br>
Thanks.<br>
Order Management System
<br/>

<br/>
<i>*** This is system generated notification. Please do not reply. ***</i>
';

        $subject = 'Material Change Request.';


        $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
        $user_id = $_SESSION['SESS_MEMBER_ID'];

        $d_time = date('Y-m-d H:i:s');

        $SQL = "INSERT INTO [tbl_email]([e_from],[e_sub],[e_body],[e_code],[entry_date])
     VALUES
           ('$to' ,'$subject','$email_message','$e_code','$d_time')";

        odbc_exec($conn_db, $SQL);

        $sql = "SELECT * FROM [tbl_user]
  WHERE user_area in('OM')  AND user_email is not null ";

        $rs = odbc_exec($conn_db, $sql);

        $value = "('$e_code','$to','$user_id',1,'$d_time'),";

        while (odbc_fetch_row($rs)) {
            $e_user_id = odbc_result($rs, 'user_id');
            $e_user_email = odbc_result($rs, 'user_email');

            $value.=" ('$e_code','$e_user_email','$e_user_id',1,'$d_time'),";
        }
        $value = rtrim($value, ",");

        $Query = "INSERT INTO [tbl_email_status]
        ([e_code],[e_receiver],[e_receiver_id],[e_status],[e_update])
     VALUES
        $value";

        odbc_exec($conn_db, $Query);

        /* Store email end */

        e_mail($cc, $to, $subject, $email_message);
    }
	
	
	/**
	 * @id
	 * Remove change request
	 */
	public function remove_srf_change_request($id) {
		odbc_autocommit ( $this->db, false );
		
		odbc_exec ( $this->db, "INSERT INTO tbl_sample_material_change_request_history SELECT * from tbl_sample_material_change_request where srf_change_req_code=$id" );
		odbc_exec ( $this->db, "Delete from tbl_sample_material_change_request where srf_change_req_code=$id" );
		odbc_exec ( $this->db, "Delete from tbl_sample_material_change_request_details where srf_change_req_code=$id" );
		
		if (! odbc_error ()) {
			odbc_commit ( $this->db );
			echo '<script language="javascript">alert("Operation Successfully Complete");</script>';
		} else {
			odbc_rollback ( $this->db );
			echo '<script language="javascript">alert("Operation Fail");</script>';
		}
		odbc_close ( $this->db );
		
		$this->change_request_form ();
	}

    public function pending_sample_change_request() {
        $user_area = $_SESSION["SESS_AREA"];
        $condition = "";
        if ($user_area == "OM") {
            //$condition = " AND b.bom_group='GROUP 1' ";
			//$condition = " AND group_no='GROUP 1' ";
        }
        ?>
        <div id="sample_info_change" style="display:none">
            <?php
            include('admin/connection.php');
            $query = "SELECT a.* FROM [tbl_sample_info] a "
                    . ", tbl_bom b "
                    . " where a.bom_no=b.bom_no and a.sample_order_no "
                    . " in(select sample_order_no "
                    . "from tbl_sample_material_change_request"
                    . " where  status='pending')  $condition ";
					
			$query="SELECT a.* FROM [tbl_sample_info] a 
					where a.sample_order_no in(select sample_order_no from tbl_sample_material_change_request where status='pending')  $condition ";
       					
			$query="SELECT a.sample_order_id, a.season, a.season_year, a.sample_order_no
					, a.pd_sl_no, a.bom_no, a.apex_sales_part, a.last, a.pd FROM [tbl_sample_info] a 
					where a.sample_order_no in(select sample_order_no from tbl_sample_material_change_request where status='pending') 
			$condition ";
			
			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="CHANGE REQUEST PENDING LIST";
			$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$query;
				

            $rs = odbc_exec($conn_db, $query);
            ?>
            <div class="row-fluid">
                <div class="widget">
                	<div class="widget-title"><a href="write_excel.php" target="_blank" class="btn btn-default btn-mini"><i class="fa fa-file-excel-o fa-x"></i></a> </div>

                    <table class="table table-condensed table-datatable" id="datatable-1">
                        <thead>
                            <tr>
                                <td>SAMPLE ID</td>
                                <td>SEASON</td>
                                <td>SAMPLE ORDER NO</td>
                                <td>PD SERIAL NO</td>
                                <td>BOM NO</td>
                                <td>ARTICLE</td>
                                <td>LAST</td>
								<td>PD</td>
                                <td>ACTION</td>
                            </tr>
                        </thead>
                        <tbdoy>
                            <?php
                            while (odbc_fetch_row($rs)) {
                                 $bom=odbc_result($rs, "BOM_NO");
                                ?>

                                <tr>
                                    <td><?php echo odbc_result($rs, "sample_order_no"); ?></td>
                                    <td><?php echo odbc_result($rs, "season") . odbc_result($rs, "season_year"); ?></td>
                                    <td><?php echo odbc_result($rs, "sample_order_no"); ?></td>
                                    <td><?php echo odbc_result($rs, "pd_sl_no"); ?></td>
                                    <td><?php echo  $bom; ?></td>
                                    <td><?php echo odbc_result($rs, "apex_sales_part"); ?></td>
                                    <td><?php echo odbc_result($rs, "last"); ?></td>
									<td><?php echo odbc_result($rs, "pd"); ?></td>
                                    <td>

                                    <!-- Add: abid, Date: 28 Nov, 2016-->
                                    <?php
                                    if(SeekRecord("[view_im_order_with_sample] "," order_id not in(select order_id from tbl_om_data where technical_sheet_status='Delivered to Floor') and  BOM_no='$bom'")==false && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){
                                        ?>
                                            TS in Floor
                                        <?php
                                    }else{
                                        ?>
                                        <form method="POST" name="pd_bom_update_on_change_req" action="techsheet.php">
                                            <input type="hidden" name="sql" value="pd_bom_update_on_change_req"/>
                                            <input type="hidden" name="sample_order_no" value="<?php echo odbc_result($rs, "sample_order_no"); ?>">
                                            <input type="hidden" name="bom_no" value="<?php echo odbc_result($rs, "bom_no"); ?>">

                                            <button type="submit" class="btn btn-small"><i class="fa fa-edit"></i></button>
                                        </form>

                                        <?php
                                    }
                                    ?>

                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                    </table>

                </div>
            </div>
        </div>

        <script>
            $(function () {
                $("#sample_info_change").dialog({
                    height: "auto",
                    width: "auto",
                    modal: true,
                    title: "PENDING SAMPLE LIST FOR CHANGE INFO",
                    position: "top"
                });
            });
        </SCRIPT>
        <?php
    }

    public function pd_bom_update_on_change_req() {

        include('admin/connection.php');

        $bom_no = $_POST['bom_no'];
        $sample_order_no = $_POST['sample_order_no'];
        ?>

        <form method="POST" action="techsheet.php" class="form-horizontal" enctype="multipart/form-data" role="form" name="bom_edit_form"  autocomplete="off" onKeyPress="return disableEnterKey(event)" >
            <input type="hidden" name="sql" value="Sample_change_request_complete">
            <input type="hidden" name="action" value="bom_update">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

            <div class="sidebar">
                <ul>				
                    <li>
                        <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                    </li>
                    <li>
                        <a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i> </a> </span>
                    </li>
                    <li>
                        <a href="#" onclick="document.forms['bom_edit_form'].submit();
                                        return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li>
                        <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                    </li>

                    <span id="load"></span>
                </ul>
            </div>

            <div class="main-area">
                <div class="table-content">
                    <div class="row-fluid">
                        <div class="col-sm-4" id="sample_info" >
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <STRONG> Requested Change Info  </STRONG>
                                    <span class="pull-right">
                                        Sample :<?php echo $sample_order_no; ?>
                                        <input type="hidden" name="sample_order_no" value="<?php echo $sample_order_no; ?>">
                                    </span>

                                </div>
                                <div class="panel-body">

                                    <?php
                                    $query = "SELECT [element]  ,[material], status FROM [tbl_sample_material_change_request_details]
			    WHERE [sample_order_no]='$sample_order_no'";
                                    $rs = odbc_exec($conn_db, $query);
                                    $rs2 = odbc_exec($conn_db, $query);
                                    if (best_odbc_num_rows($rs) > 0) {
                                        echo ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
                                    }


                                    $query = "SELECT distinct remarks, status,CONVERT(NVARCHAR, entry_date, 106)Entry_Date FROM [tbl_sample_material_change_request]
			    WHERE [sample_order_no]='$sample_order_no'";
                                    $rs = odbc_exec($conn_db, $query);
                                    $rs2 = odbc_exec($conn_db, $query);
                                    if (best_odbc_num_rows($rs) > 0) {
                                        echo ODBCToHTMLTable($rs2, 'class="table table-bordered"', "");
                                    }
                                    ?>


                                </div>
                            </div><!---panel-->
                        </div><!---col-sm-4-->

                        <div class="col-sm-8" id="details">

                            <?php
                            include('admin/connection.php');
//                     Stop 14 02 2016 by abid
//                    $sql = "select top 1 a.* from
//			dbo.tbl_BOM a
//			WHERE a.BOM_NO=$bom_no";
//                     New add 14 02 2016 by abid
                            $sql = "SELECT * FROM tbl_bom_master WHERE BOM_NO=$bom_no";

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
                                $old_apex_article = ReturnFieldValue("tbl_article_last", "APEX_SALES_PART='$APEX_SALES_PART'", "old_apex_article");

                                $bom_group = odbc_result($rs, "bom_group");

                                $note = odbc_result($rs, "note");
                                $sock_knife_no = odbc_result($rs, "sock_knife_no");
                            }
                            ?>

                            <div class="row-fluid">
                                <div class="col-sm-12">
                                    <div class="widget">
                                        <div class="widget-title">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div id="coll" class="btn btn-default" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div>
                                                    <strong>ARTICLE : </strong>
                                                    <input type="text" id="hidden_article" class="input-medium" name="hidden_article" value="<?php echo $APEX_SALES_PART; ?>"/>
                                                    <strong>OLD ARTICLE : </strong>
                                                    <input type="text" id="old_apex_article" class="input-small" name="old_apex_article" value="<?php echo $old_apex_article; ?>"/>
                                                    <strong>LAST : </strong>
                                                    <input type="text" id="hidden_last" name="hidden_last" class="input-small" value="<?php echo $LAST; ?>"/>
                                                    <strong>REVISION : </strong>
                                                    <input type="text" id="hidden_revision" class="qty" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
                                                    <strong>ALTERNATIVE :</strong>
                                                    <input type="text" id="hidden_alternation" class="qty" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
                                                    <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" />
                                                    <strong>GROUP :</strong>
                                                    <select  id="bom_group" name="bom_group" class="input-small">
                                                        <option value=""  <?php
                                                        if ($bom_group == "") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>></option>
                                                        <option value="GROUP 1" <?php
                                                        if ($bom_group == "GROUP 1") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>>GROUP 1</option>
                                                        <option value="GROUP 2" <?php
                                                        if ($bom_group == "GROUP 2") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>>GROUP 2</option>
                                                        <option value="GROUP 3" <?php
                                                        if ($bom_group == "GROUP 3") {
                                                            echo "SELECTED";
                                                        }
                                                        ?>>GROUP 3</option>
                                                    </select>
                                                    Knife No: <input type="text" name="sock_knife_no" class="input-small" value="<?php echo $sock_knife_no; ?>"/>
                                                    <div class="pull-right"><input type="checkbox" name="create_copy"> COPY</div>
                                                    <textarea id="note" name="note" class="form-control" placeholder="Note"><?php echo $note; ?></textarea>


                                                </div>
                                                <!-- <div class="col-sm-1">
                                                    <div class="pull-right"><input type="checkbox"  name="get_rate" value="get_rate" />With Rate</div>
                                                </div>-->

                                            </div>
                                        </div>
                                        <div class="padded">
                                            <span id="load"></span>
                                            <div id="tabs">
                                                <ul>
                                                    <?php
                                                    include('admin/connection.php');
                                                    $sql = " select a.SECTION ,b.code from
                                                    dbo.tbl_part_material a
                                                    left join
                                                    tbl_element_section b
                                                    on a.SECTION=b.element_section
                                                    group by a.SECTION,b.code
                                                    order by b.code";

                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }
                                                    $section_array = array();
                                                    while (odbc_fetch_row($rs)) {
                                                        $section = trim(odbc_result($rs, "SECTION"));

                                                        echo '<li><a href="#' . mb_strtoupper($section) . '">' . mb_strtoupper($section) . '</a></li>';
                                                        $section_array[] = mb_strtoupper($section);
                                                    }
                                                    echo '<li ><a href="#IMAGE">IMAGE</a></li>';
                                                    ?>
                                                </ul>
                                                <!-- for dynamic tab sheet-->
                                                <?php
                                                foreach ($section_array as $key => $sec) {
                                                    echo '<div class ="content" id="' . $sec . '">';
                                                    $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code, AA.op_no, AA.grade
                                                    FROM 
                                                                 (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                         ,a.position, a.finish_type, a.stampa_code, a.op_no, a.grade
                                                                         FROM tbl_part_material  b   
                                                                         LEFT OUTER JOIN tbl_BOM a 
                                                                         ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
                                                                 ) AA 
                                                   WHERE AA.section ='$sec' ORDER BY AA.CODE";

                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }
                                                    $section_array = array();
                                                    $total = odbc_num_rows($rs);
                                                    ?>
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
                                                        <tbody style="padding:5px;">
                                                            <?php
                                                            while (odbc_fetch_row($rs)) {
                                                                $sl = odbc_result($rs, "SL");
                                                                $code = odbc_result($rs, "CODE");
                                                                $element = odbc_result($rs, "ELEMENT");
                                                                $material = odbc_result($rs, "MATERIAL");
                                                                $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
                                                                $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                                $um = odbc_result($rs, "UOM");
                                                                $quantity = round(odbc_result($rs, "QUANTITY"), 3);
                                                                $element_type = odbc_result($rs, "ELEMENT_TYPE");
                                                                $position = odbc_result($rs, "position");
                                                                $finish_type = odbc_result($rs, "finish_type");
                                                                $stampa_code = odbc_result($rs, "stampa_code");
                                                                $op_no = odbc_result($rs, "op_no");
                                                                $grade=odbc_result($rs, "grade");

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
                                                                        <input type="text"  class="material form-control clr" id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class=" MATERIALDESC form-control clr" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control position clr" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"/>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control finish_type clr" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control stampa_code clr" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"/>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control input-mini clr" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $quantity; ?>" onkeypress="return isNumberKey(event)" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control input-mini clr"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  value="<?php echo $um; ?>"/>
                                                                    </td>

                                                                    <td>
                                                                        <input type="text" class="form-control input-mini op_no clr"  name="op_no<?php echo $sl; ?>"  id="op_no<?php echo $sl; ?>"  value="<?php echo $op_no; ?>"/>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control input-mini grade clr"  name="grade<?php echo $sl; ?>"  id="grade<?php echo $sl; ?>"  value="<?php echo $grade; ?>"/>
                                                                    </td>
                                                                </tr>                                                       
                                                                <?php
                                                            }//End While
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <?php
                                            }//End Section loop
                                            ?>
                                            <div id="IMAGE">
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
                                                            ,[user_id] FROM [tbl_bom_img_path] WHERE BOM_NO=$bom_no order by sl";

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
                                                            <h3><?php echo strtoupper($field_name); ?> :</h3><input type='file' name="<?php echo strtolower($field_name); ?>_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, '<?php echo $field_name; ?>_img');" />
                                                            <br/><input type="checkbox" name="chk_<?php echo strtoupper($field_name); ?>" <?php if (strlen($file_name) < 1) echo "checked='checked'"; ?>/> Check for Remove Image
                                                            <img id="<?php echo strtoupper($field_name); ?>_img" src="<?php echo $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />

                                                            <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- for dynamic tab sheet-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
    }

    public function Sample_change_request_complete() {
        include("admin/connection.php");
        odbc_autocommit($conn_db, false);
        $sample_order_no = $_POST['sample_order_no'];

        if (isset($sample_order_no)) {
            $query = "UPDATE [tbl_sample_material_change_request]
               SET status='complete'
             WHERE [sample_order_no]='$sample_order_no' and status='Pending'";
            odbc_exec($conn_db, $query);

            $query = "UPDATE [tbl_sample_material_change_request_details]
               SET status='complete'
             WHERE [sample_order_no]='$sample_order_no' and status='Pending'";
            odbc_exec($conn_db, $query);

            bom_edit_submit();
        }
    }

    public function sample_migrate() {
        require 'admin/connection.php';
        ?>
        <form method="post" action="techsheet.php" id="sample_migrate_form" onKeyPress="return disableEnterKey(event)">
            <input type="hidden" name="sql" value="sample_migrate_submit"/>
            <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                        <a><button class="btn btn-link" type="submit"> <i class="fa fa-save fa-2x"></i></button></a>  
                           <!--<a href="#" onclick="document.forms['sample_migrate_form'].submit();  return false;"><i class="fa fa-save fa-2x text-center"></i></a>-->
                    </li>
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Change Request Form</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-2">
                                <div class="widget">
                                    <div class="widget-title">

                                    </div>
                                    <div class="padded">
                                        <label>Sample Order ID</label>
                                          <input type="test" name="sample_order_id" class="form-control" id="sample_order_id" required/>
                                        <?php
                                        //$sql = "SELECT sample_order_id FROM tbl_sample_order where valid=1";
                                        ?>
                                       <!--  <select name="sample_order_id" class="form-control" id="sample_order_id" required>
                                            <?php
                                          /*  $rs = odbc_exec($conn_db, $sql);
                                            while (odbc_fetch_row($rs)) {
                                                $srf_no = odbc_result($rs, "sample_order_id");
                                                echo '<option value="' . $srf_no . '">' . $srf_no . '</option>';
                                            }*/
                                            ?>        
                                        </select>                                         -->
                                        <!-- <input class="" id="srf_no" required data-items="15" data-provide="typeahead" autocomplete="off" name="sample_order_id" placeholder="" data-source="[<?php echo $type_ahead_data; ?>]" type="text">-->                                       
                                        <label>BOM No</label>
                                        <input type="text" class="form-control" name="BOM_No" id="BOM_No" required/>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-10 hide" id="dtls">
                                <div class="widget">
                                    <div class="widget-title">
                                        Sample Details
                                    </div>
                                    <div class="padded" id="sample_details">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
    }

    function sample_migrate_submit() {

        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $msg = "Form Already Submitted ";
            message($msg);
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        $sample_order_id = $_POST['sample_order_id'];
        $BOM_No = $_POST['BOM_No'];

        $entry_date = date('Y-m-d');

        if ($this->sample_migrate_process($sample_order_id, $BOM_No, $entry_date)) {
            $this->sample_migrate();
        }
    }

    function sample_migrate_process($sample_order_id, $BOM_No, $entry_date) {

        require 'admin/connection.php';
        $Return = odbc_autocommit($conn_db, FALSE);

        $sql = " INSERT INTO tbl_sample_info(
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
                , [release_status]
                ,[season]
                ,[season_year]
                , [article_order_type]
                ,[BOM_No]
                ,bom_status
                ,[bom_connect_date]
				,[group_no]
				,[pre_group_no]
				,[gds_spec_receive_date]
				,[gds_rev_spec_receive_date]
				)

          SELECT [sample_order_id]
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
                ,'PLANNED' as [release_status]
                , left([sample_order_no],2)[season]
                ,cast( ( SUBSTRING([sample_order_no],3,2)) as int)[season_year]
                ,'old' [article_order_type]
                ,'$BOM_No' [BOM_No]
                ,''    bom_status
                ,'$entry_date'
				,[group_no]
				,[pre_group_no]
				,[gds_spec_receive_date]
				,[gds_rev_spec_receive_date]
            FROM tbl_sample_order
            where sample_order_id=$sample_order_id";

        odbc_exec($conn_db, $sql);

        $sql_history = "INSERT INTO tbl_sample_order_history SELECT * FROM tbl_sample_order where sample_order_id=$sample_order_id";
        odbc_exec($conn_db, $sql_history);

        $sql = " DELETE FROM tbl_sample_order  where sample_order_id=$sample_order_id";

        odbc_exec($conn_db, $sql);
		
		
		
        //Sample Release

            $sql = "UPDATE tbl_sample_info 
                    SET release_status='RELEASED' 
                    WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $sql);

            $query = "DELETE FROM [tbl_released_sample_info]
                      WHERE sample_order_id=$sample_order_id";
            odbc_exec($conn_db, $query);

            $query = "INSERT INTO [tbl_released_sample_info] ([sl]
      ,[sample_order_id]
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
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL])
                     SELECT [sl]
      ,[sample_order_id]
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
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL] FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $query);
        //Sample Release end
           


        if (!odbc_error()) {
            odbc_commit($conn_db);
            echo '<script language="javascript">alert("Operation Successfully completed for sample - ' . $sample_order_id . ');	</script>';
			 sample_release_email($sample_order_id);
		} else {
            odbc_rollback($conn_db);
            echo '<script language="javascript">alert("Operation Fail sample - ' . $sample_order_id . '");	</script>';
        }
        odbc_close($conn_db);
    }

    function report_on_sample_change() {
        require 'admin/connection.php';
        ?>
        <form method="post" action="techsheet.php" id="change_request_form" onKeyPress="return disableEnterKey(event)">
            <input type="hidden" name="sql" value="report_on_sample_change_submit"/>
            <input type="hidden" name="user_from_id" value="<?php echo uniqid(); ?>"/>
            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                    <li>
                    <!-- <a><button class="btn btn-link" type="submit"> <i class="fa fa-save fa-2x"></i></button></a>  -->
                        <a href="#" onclick="document.forms['change_request_form'].submit();  return false;"><i class="fa fa-save fa-2x text-center"></i></a>
                    </li>
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Change Request</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-3">
                                <div class="widget">
                                    <div class="widget-title">
                                        Search Parameter
                                    </div>
                                    <div class="padded">

                                        <table>

                                            <tr>
                                                <td>
                                                    <span class="label label-info"><input type="checkbox" name="chk_sample_order_no"> Sample Order No </span>
                                                    <input type="text" name="sample_order_no" >
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <span class="label label-danger"><input type="checkbox" name="chk_cust"> Customer </span>
                                                    <select name="cust_code">
                                                        <?php
                                                        $sql = "SELECT * FroM tbl_customer";
                                                        $rs = odbc_exec($conn_db, $sql);
                                                        while (odbc_fetch_row($rs)) {
                                                            echo '<option value="' . odbc_result($rs, "cust_code") . '">' . odbc_result($rs, "cust_name") . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                            </tr>



                                            <tr>
                                                <td>
                                                    <span class="label label-warning"><input type="checkbox" name="chk_entry_date"> Entry Date </span>
                                                    <input type="text" name="entry_date" class="datepicker">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <span class="label label-success"><input type="checkbox" name="chk_status"> Status </span>
                                                    <select name="status">
                                                        <option value="complete">Complete</option>
                                                        <option value="Pending">Pending</option>
                                                    </select>
                                                </td>
                                            </tr>

                                        </table>

                                    </div>

                                    <div class="panel-footer">
                                        <button type="submit" class=" btn btn-primary">Submit </button>
                                    </div>
                                </div>
                            </div>

                            </form>

                            <?php
                        }

                        function report_on_sample_change_submit() {
                            require("admin/connection.php");
                            $condition = "";
                            $search_crite = "";
                            if (isset($_POST["chk_sample_order_no"])) {
                                $sample_order_no = $_POST['sample_order_no'];
                                $condition.= " AND sc.sample_order_no like ('$sample_order_no%') ";
                                $search_crite.='<span class="label label-info"> Sample Order No : ' . $sample_order_no . '</span>';
                            }
                            if (isset($_POST["chk_entry_date"])) {
                                $entry_date = $_POST['entry_date'];
                                $condition.= " AND sc.entry_date='$entry_date' ";
                                $search_crite.='<span class="label label-warning"> Entry Date : ' . $entry_date . '</span>';
                            }
                            if (isset($_POST["chk_status"])) {
                                $status = $_POST['status'];
                                $condition.= " AND sc.status='$status' ";
                                $search_crite.='<span class="label label-success"> Status : ' . $status . '</span>';
                            }
                            if (isset($_POST["chk_cust"])) {
                                $cust_code = $_POST['cust_code'];
                                $condition.= " AND si.cust_code='$cust_code' ";
                                $search_crite.='<span class="label label-danger"> Customer : ' . $cust_code . '</span>';
                            }
                            $sql = " SELECT sc.sample_order_no, si.cust_code, 
                                        si.cust_name, sc.entry_date, sc.status, sc.remarks, d.element, d.material
                                            FROM tbl_sample_material_change_request sc 
                                            left outer join tbl_sample_info si on sc.sample_order_no=si.sample_order_no
                                            left outer join tbl_sample_material_change_request_details d on d.sample_order_no= sc.sample_order_no
                                        WHERE si.cust_code<>'' $condition";

                           $sql = " SELECT sc.sample_order_no, si.cust_code, 
                                    si.cust_name, sc.entry_date, sc.status, sc.remarks, d.element, d.material
                                    , bm.bom_group, si.BOM_no, si.release_status as bom_status
                                    , ord.shop_order_no, ord.spec_status ,
                                     case when ord.spec_status=0 and si.release_status='Complete' then 'Complete by PD'
                                        when ord.spec_status=1 and si.release_status='Complete' then 'Verified by IB'
                                        when ord.spec_status=2 and si.release_status='Complete' then 'Delivered to Floor'
                                        when ord.spec_status=3 and si.release_status='Complete' then 'Open for Edit by PD'
                                        when ord.spec_status=4 and si.release_status='Complete' then 'Open For Edit by IB'
                                        when ord.spec_status=5 and si.release_status='Complete' then 'Review verified by IB'
                                        when ord.spec_status=6 and si.release_status='Complete' then 'Delivered to Floor with Revision'
                                     end SpecSheetStatus
                                        FROM tbl_sample_material_change_request sc 
                                        left outer join tbl_sample_info si on sc.sample_order_no=si.sample_order_no
                                        left outer join tbl_sample_material_change_request_details d on d.sample_order_no= sc.sample_order_no
                                        left outer join tbl_bom_master bm on si.BOM_no=bm.bom_no
                                        left outer join tbl_released_order_om ord on ord.sample_order_no=si.sample_order_no
                                        WHERE si.cust_code<>'' $condition";



                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Sample Change Request';
                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                            $rs = odbc_exec($conn_db, $sql);
                            ?>
                            <div class="col-md-9">
                                <div class="widget">
                                    <div class="widget-title">
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                        <?php
                                        echo $search_crite;
                                        ?>
                                    </div>
                                    <div class="padded table-responsive">
                                        <?php
                                        echo ODBCToHTMLTable($rs, 'class="table table-bordered datatable table-heading" id="datatable-1"', "");
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }

        function sample_article_without_bom() {
            ?>

            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>Sample Article Where BOM is not available</h4>
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-3">
                                <div class="widget">
                                    <div class="widget-title">
                                        Season
                                    </div>
                                    <div class="padded">
                                        <select class="input-small season" id="ord_season" name="ord_season">
                                            <option>AW</option>
                                            <option>SS</option>
                                        </select>
                                        <select class="input-small season" id="ord_season_year" name="ord_season_year">
                                            <option>14</option>
                                            <option>15</option>
                                            <option>16</option>
                                            <option>17</option>
                                            <option>18</option>
                                            <option>19</option>
                                            <option>20</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-9" id="s_article_w_bom">


                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
        }

        /*         * *
          Method: Previous season article's GROUP update in Ssample and BOM
          Auther: Abid
          Date: 18 July, 2016
         * * */

        function list_of_srf_for_group_update() {

            require("admin/connection.php");

            $sql = "select distinct ord.cust_name, ord.sample_order_no, sam.sample_order_id, ord.apex_sales_part, ord.old_apex_aritcle, ar.last, ar.season_of_last, sam.Bom_no
					from tbl_order ord 
					left outer join
					VIEW_SAMPLE_ALL sam on ord.sample_order_no=sam.sample_order_no
					left outer join 
					tbl_article_last ar on ar.apex_sales_part=ord.apex_sales_part 
					, tbl_serial_manage sm
					where ord.sample_order_no not like( sm.season+ CONVERT(nvarchar(10), sm.season_year)+'%')  
					and ord.ord_season+CONVERT(nvarchar(10), ord.ord_season_year)=sm.season+ CONVERT(nvarchar(10), sm.season_year)
					and (sam.group_no<>'GROUP 3' or sam.group_no is null) 
					and ord.order_status=1
					";
            $rs = odbc_exec($conn_db, $sql);
            ?>

            <div class="sidebar">
                <ul>
                    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
                    <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
                </ul>
            </div>
            <div class="main-area">
                <div class="table-content">
                    <div class="headerbar">
                        <div>
                            <h4>List for Article Group Update</h4> 
                        </div>
                    </div>		
                    <div class="container-fluid">
                        <div class="row-fluid">
                            <div class="col-md-12">
                                <form method="post" action="techsheet.php">
                                    <input type="hidden" name="sql" value="list_of_srf_for_group_update_submit">
                                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                                    <div class="widget">
                                        <div class="widget-title">
                                            Article Group Update <input type="checkbox" id="checkall"> All
                                            <span class="pull-right"><button type="submit" class="btn btn-warning">Change Group </button></span>

                                        </div>
                                        <div class="padded table-responsive">
                                            <table class="table table-bordered table-condensed" id="checkboxes">
                                                <thead>
                                                    <tr>
                                                        <th>Customer</th>
                                                        <th>Sample Order No</th>
                                                        <th>Sample Order ID</th>
                                                        <th>Apex Sales Part</th>
                                                        <th>Old Apex Article</th>
                                                        <th>Last</th>
                                                        <th>BOM</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    while (odbc_fetch_row($rs)) {
                                                        echo '<tr>
                                                                <td><input type="checkbox" name="sample_order_id[]" class="chkbox" value="' . odbc_result($rs, "sample_order_id") . '" checked="checked"> ' . odbc_result($rs, "cust_name") . '</td>
                                                                <td>' . odbc_result($rs, "sample_order_no") . '</td>
                                                                <td>' . odbc_result($rs, "sample_order_id") . '</td>
                                                                <td>' . odbc_result($rs, "apex_sales_part") . '</td>
                                                                <td>' . odbc_result($rs, "old_apex_aritcle") . '</td>
                                                                <td>' . odbc_result($rs, "last") . '</td>
                                                                <td><input type="hidden" name="bom_no' . odbc_result($rs, "sample_order_id") . '" value="' . odbc_result($rs, "bom_no") . '">' . odbc_result($rs, "bom_no") . '
                                                                </td>
                                                        </tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <?php
        }

        function list_of_srf_for_group_update_submit() {
            require('admin/connection.php');
            $Return = odbc_autocommit($conn_db, FALSE);

            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                $msg = "Form Already Submitted ";
                message($msg);
                return false;
            endif;
            $_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		$sample_d = "";
		$bom = "";
		foreach ( $_POST ['sample_order_id'] as $k => $val ) {
			$val=trim($val);
			$sample_d.= $val . "','";
			
			if ($_POST ['bom_no' . $val] != "") {
				$bom .= $_POST ['bom_no' . $val] . ",";
			}
		}
		 $sample_id ="'". rtrim (str_replace("'',", "", $sample_d), ",'")."'";
		
		 $boms = ltrim ( rtrim ($bom, ","),",");
		
            if ($sample_id != "") {
                $sql = "INSERT INTO tbl_sample_info_history([sl]
      ,[sample_order_id]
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
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL]) 
						SELECT [sl]
      ,[sample_order_id]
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
      ,[release_status]
      ,[season]
      ,[season_year]
      ,[article_order_type]
      ,[bom_connect_date]
      ,[bom_complete_date]
      ,[group_no]
      ,[pre_group_no]
      ,[gds_spec_receive_date]
      ,[gds_rev_spec_receive_date]
      ,[sample_level]
      ,[remarks_category]
      ,[remake_category]
      ,[remake_reason]
      ,[s_order]
      ,[s_seq]
      ,[productionQty]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL] FROM tbl_sample_info WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);

                $sql = "INSERT INTO tbl_sample_order_history 
						SELECT * FROM tbl_sample_order WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);

                $sql = "UPDATE tbl_sample_info SET group_no='GROUP 3' WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);

                $sql = "UPDATE tbl_sample_order SET group_no='GROUP 3' WHERE sample_order_id in($sample_id)";
                odbc_exec($conn_db, $sql);
            }


            if ($boms != "") {
                $sql = "INSERT INTO tbl_bom_master_history 
						SELECT * FROM tbl_bom_master WHERE bom_no in($boms)";
                odbc_exec($conn_db, $sql);


                $sql = "UPDATE tbl_bom_master SET bom_group='GROUP 3', pd='APEX' WHERE bom_no in($boms)";
                odbc_exec($conn_db, $sql);
            }



            if (!odbc_error()) {
                odbc_commit($conn_db);
                ?>
                <script language="javascript">	alert("Group changed Successfully");</script>
                <?php
            } else {
                odbc_rollback($conn_db);
            }

            odbc_close($conn_db);
        }

        function bom_connect_pending_list($apex_sales_part, $bom_no) {

            require('admin/connection.php');

            $sql = "SELECT * FROM tbl_sample_order 
					WHERE apex_sales_part='$apex_sales_part' and valid=1
					ORDER BY sample_order_id desc";

            $rs = odbc_exec($conn_db, $sql);
            $rsn = $rs;
            $row = odbc_num_rows($rsn);
            if ($row > 0) {
                ?>
                <form method="POST" action="techsheet.php">
                    <input type="hidden" name="sql" value="auto_sample_migration">
                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                    <input type="hidden" name="bom_no" value="<?php echo $bom_no; ?>" >
                    <div class="modal fade table-responsive" tabindex="-1" style="overflow:auto;" id="bom_srf_conn">

                        <div class="modal-header">

                            <span class="pull-right" >
                                <button type="submit" class="btn btn-primary ">Save changes</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <button type="button" class=" btn btn-danger" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span> Close</button>
                            </span>
                            <h4 class="modal-title">BOM Connect With Sample Order No</h4>
                        </div>
                        <div class=" ">
                            <p  class="alert alert-success">
                            <h4>
                                Sample Order(s) that need to be connected with BOM No. <?php echo $bom_no; ?> 
                                for <strong>Article:<?php echo $apex_sales_part; ?></strong>
                                </strong>
                            </h4>
                            </p>


                            <table class="table table-bordered table-condensed" id="checkboxes" width="90%">
                                <thead>
                                    <tr id="rowheader">
                                        <th ><span class="pull-right">ALL <input type="checkbox" id="checkall" style="margin-top: -3px;"></span></th>
                                        <th>Sample Order No</th>
                                        <th>Sample Order ID</th>
                                        <th>Customer</th>
                                        <th>Apex Sales Part</th>
                                        <th>Old Apex Article</th>
                                        <th>Last</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while (odbc_fetch_row($rs)) {
                                        echo '<tr>
                                                        <td >
                                                            <span class="pull-right">    <input type="checkbox" name="sample_order_id[]" class="chkbox" value="' . odbc_result($rs, "sample_order_id") . '" checked="checked"></span>
                                                                
                                                        </td>
                                                        <td>' . odbc_result($rs, "sample_order_no") . '</td>
                                                        <td>' . odbc_result($rs, "sample_order_id") . '</td>
                                                        <td>' . odbc_result($rs, "cust_name") . '</td>
                                                        <td>' . odbc_result($rs, "apex_sales_part") . '</td>
                                                        <td>' . odbc_result($rs, "old_apex_aritcle") . '</td>
                                                        <td>' . odbc_result($rs, "last") . ' </td>
                                                </tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>   
                    </div><!-- /.modal -->
                </form>

                <?php
            } else {
                parent_ts_prepare();
            }
        }

        function auto_sample_migration() {

            require('admin/connection.php');
            $Return = odbc_autocommit($conn_db, FALSE);

            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                $msg = "Form Already Submitted ";
                message($msg);
                return false;
            endif;
            $_SESSION['prevFormID'] = $_POST['user_from_id'];

            $sample_id = "";
            $bom_no = $_POST['bom_no'];
            $entry_date = date("Y-m-d");
            $srf_no = "";
            foreach ($_POST['sample_order_id'] as $k => $val) {
                $sample_id = $val;
                $this->sample_migrate_process($sample_id, $bom_no, $entry_date);
                $srf = ReturnFieldValue("tbl_sample_info", "sample_order_id='$sample_id'", "sample_order_no");
                $srf_no.="<li>" . $srf . "</li>";
               // $this->release_process($sample_id);
            }

            $msg = "The Sample Order(s)<ul> " . $srf_no . "</ul> has been connected with BOM." . $bom_no . " and released.";
            ?>

            <div class="modal fade table-responsive" tabindex="-1" style="overflow:auto;" id="alert_message">
                <div class="modal-header">
                    <span class="pull-right" >
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </span>
                    <h4 class="modal-title">Modal Header</h4>
                </div>
                <div class="modal-body">
                    <?php echo $msg ?>
                </div>
            </div>


            <script>
                $(function () {

                    $("#alert_message").width(300);
                    $("#alert_message").height(400);
                    

                    
                    $("#alert_message").modal({
                        show: true,
                        backdrop: 'static',
                        keyboard: false,
                         width:'auto', //probably not needed
                         height:'auto', //probably not needed 
                        'max-height':'100%'
                    });
                });

            </script>
            <?php
            parent_ts_prepare();
        }

        function release_process($sample_order_id) {
            require('admin/connection.php');
            $sql = "UPDATE tbl_sample_info 
		SET release_status='RELEASED' 
		WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $sql);

            $query = "delete from [tbl_released_sample_info]
			WHERE sample_order_id=$sample_order_id";
            odbc_exec($conn_db, $query);

            $query = "INSERT INTO [tbl_released_sample_info]
			SELECT * FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

            odbc_exec($conn_db, $query);

            if (!odbc_error()) {

                sample_release_email($sample_order_id);
            }
        }

    
    public  function  sample_change_with_order_report(){
            
        ?>
         <div class="sidebar">
            <ul>
                <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>           
                <li><a href="home.php?m=<?php echo md5('sample_details_search_form'); ?>"><img alt="" src="images/search.png" title="Search"></a></li>
                <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
            </ul>
         </div>
 

                <div class="main-area">
                    <div class="table-content">
                        <div class="container-fluid">
                            <div class="row">
                        <form method="post" action="techsheet.php" id="sample_change_report_submit">
                            <input type="hidden" name="sql" value="sample_change_with_order_report_submit">
                            <div class="col-md-3">
                                <div class="panel panel-default">
                                <div class="panel-heading">
                                SAMPLE CHANGE REPORT
                                </div>
                                <div class="panel-body">
                                    <table class="table borderless">
                                    <tr>
                                        <td> <label class=""><input type="checkbox" name="ssn">
                                        SEASON</label></td>
                                        <td>
                                            <select class="input-mini" name="season" >
                                                    <option></option>
                                                    <option value="SS">SS</option>
                                                    <option value="AW">AW</option>
                                                </select>
                                                <select class="input-mini" name="season_year" >
                                                    <option></option>
                                                    <?php
                                                    $i = date("y") - 5;
                                                    $j = 13;
                                                    for ($i=date("y")+1; $i > ($j); $i--) {
                                                        echo '<option value="' . $i . '">' . $i . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><label class=""><input type="checkbox" name="PD">PD</label></td>
                                        <td>
                                            <select class="form-control" name="pd" >
                                                    <option></option>
                                                    <option value="Apex">APEX</option>
                                                    <option value="ILd">ILD</option>
                                                </select>
                                        </td>

                                    </tr>

                                    <tr>
                                        <td><label class=""><input type="checkbox" name="group">GROUP</label></td>
                                        <td>
                                            <select class="form-control" name="group_no" >
                                                    <option></option>
                                                    <option value="GROUP 1">GROUP 1</option>
                                                    <option value="GROUP 2">GROUP 2</option>
                                                    <option value="GROUP 3">GROUP 3</option>
                                                </select>
                                        </td>

                                    </tr>


                                    </table>
                                </div>
                                <div class="panel-footer text-right">
                                <button name="submit" class="btn btn-primary" id="rpt_submit">Submit</button>
                                </div>

                                </div>
                            </div>
                        </form>
                            


        <script>

        $(function(){

            // $('#rpt_submit').on('click',function(){
            //     var data=$('#sample_change_report_submit').serialize();

            //     $.ajax({
            //         url:'test_gds_material_details.php',
            //         data:data,
            //         type:'post',
            //         success:function(result){
            //             $("#report_result").html(result);
            //             $("#report_result table").addClass("table table-bordered table-condensed ");
            //         }


            //     })
            // });
        });
        </script>

            <?php
        }



     public   function sample_change_with_order_report_submit(){

            include('admin/connection.php');

            $condition="";
            if(isset($_POST['ssn'])){
                    $season=$_POST['season'].$_POST['season_year'];
                    $condition.=" AND s.sample_order_no like '$season%'";
            }
            if(isset($_POST['PD'])){
                    $pd=$_POST['pd'];
                    $condition.=" AND s.pd='$pd'";
                }
            if(isset($_POST['group'])){
                    $group_no=$_POST['group_no'];
                    $condition.=" AND s.group_no ='$group_no'";
                }

            $qry="select s.sample_order_id, s.sample_order_no, group_no, pd,  approval, [sample_level]
          ,[remarks_category]
          ,[remake_category]
          ,[remake_reason]
          , c.remarks as change_request_details, c.status 
          , order_id
          , shop_order_no
          ,o.cust_name
          ,o.cust_item_no
          , cd_date
          , cust_po_date
          , release_status
          , spec_status
                    from tbl_sample_material_change_request c
                    INNER JOIN tbl_sample_info s ON c.sample_order_no=s.sample_order_no
                    LEFT OUTER JOIN tbl_order o ON o.sample_order_no=c.sample_order_no
                    
                    WHERE c.sample_order_no<>'' $condition ";

            $r=odbc_exec($conn_db, $qry);


                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Sample Change Reqest with order';
                            $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $qry;


                          
                           
                                       

            echo '<div class="col-md-9 table-responsive" id="report_result">
                <div class="panel panel-default">
                    <div class="panel-heading">
                         <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                    </div>
                        <div class="panel-body table-responsive" >
                ';


                    echo ODBCToHTMLTable($r,' class="table table-bordered table-condensed"',"");

            
            echo'
            </div> 
            </div>
                       </div>
                        </div>
                    </div>
                </div>';

        }   


    }
    ?>  
    <script>

        $(function () {

            var h = $(window).height() - 100;
            var w = $(window).width() - 200;
            $("#bom_srf_conn").height(h);
            $("#bom_srf_conn");
            $("#bom_srf_conn").width(w);


            $("#bom_srf_conn").modal({
                show: true,
                backdrop: 'static',
                keyboard: false
            });

            var elements;
            $.ajax({
                type: "POST",
                url: "ajax_material_element.php",
                data: {token: "get_element"},
                //cache: false,
                success: function (html)
                {
                    elements = html;
                    $('#element').html(elements);
                }
            });
            var rowid = 500;
            $('body').on('click', '#cmd_add_row', function () {

                var element = '#element' + rowid;
                $.ajax({
                    type: "POST",
                    url: "ajax_material_element.php",
                    data: {token: "get_element"},
                    cache: false,
                    success: function (html)
                    {
                        $(element).html(html);
                    }
                });
                var slVal = 100 + rowid;
                var newrow = '<tr id="row_add' + rowid + '">';
                newrow += '<td><input type="hidden" name="sl[]" value="' + slVal + '" >';
                newrow += '<select name="element[]" id="element' + rowid + '" class="input-medium" ><option></option></select>';
                newrow += '</td>';
                newrow += '<td>';
                newrow += '<input type="text"  name="material[]" />';
                newrow += '</td>';
                newrow += '<td>';
                newrow += '<a href="#" id="' + rowid + '"  class="drop btn btn-danger btn-mini" name="drop"> <i class="fa fa-trash-o fa-lg"></i></a> ';
                newrow += '</td>';
                newrow += '</tr>';
                $("table#sample_material tr:last").after(newrow);
                var aaa = '#ass_code_' + rowid;
                $(aaa).focus();
                rowid++;
            });
            //create a copy of sample and generate a sample order number 
            $('.drop').live('click', function () {
                var id = $(this).attr('id');
                var r = confirm("Do you want to remove this row?");
                if (r == true) {
                    var row = "#row_add" + id;
                    $(row).remove();
                }
            });


            function article_match() {
                var id = $("#sample_order_id").val();
                var bom = $("#BOM_No").val();
                if (id != "" && bom != "") {
                    $.ajax({
                        url: "include/sample_bom.php",
                        data: {token: "check_article", sample_order_id: id, bom_no: bom},
                        success: function (result) {
                            console.log(result);

                            if ($.trim(result) == "Invalid") {
                                alert('"Article" of Sample and BOM is not Same!!! \n Please select Sample and BOM with same "Article".');
                            }
                        }
                    });
                }

                console.log("id:" + id + " bom :" + bom);

            }

            $("#sample_order_id").on("change", function () {
                console.log("abid");
                article_match();
                $.ajax({
                    url: "include/sample_bom.php",
                    data: {token: "sample_details", sample_order_id: $(this).val()},
                    beforeSend: function () {
                        $("#dtls").removeClass("hide");
                    },
                    success: function (result) {
                        $("#sample_details").html(result);
                    }
                });


            });

            /*****
             ** New Addition
             ** Add by	: Abid
             ** Date		: 12 July 2016 
             *****/

            $("#BOM_No").on("change", function () {

                article_match();

            });



            $("#sample_migrate_form").submit(function (event) {
                var id = $("#sample_order_id").val();
                var bom = $("#BOM_No").val();
                var m = "Do you want to Migrate the sample order id : " + id + " with BOM " + bom + "?";
                var r = confirm(m);
                if (r === true) {
                    return;
                }
                event.preventDefault();
            });


            $('body').on('change', '.season', function () {
                var season = $('#ord_season').val();
                season += $('#ord_season_year').val();

                $.ajax({
                    url: "include/sample_bom.php",
                    data: {token: "sample_article_without_bom", season: season},
                    beforeSend: function () {
                        $("#s_article_w_bom").html('<div class=""><h3 class="text-center" ><i class="fa fa-spinner fa-spin"></i> Loading...</h3></div>');
                    },
                    success: function (result) {
                        $("#s_article_w_bom").html(result);
                    }
                })
            });


            $("#checkall").click(function () {
                if ($("#checkall").is(":checked")) {
                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                    $("table tbody tr").css("background-color", "#A1CD5F");

                } else {
                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                    $("table tbody tr").css("background-color", "#FFFFFF");
                }
            });



            $('body').on('click', '.chkbox', function () {

                var id = $(this).attr('id');

                if ($(".chkbox").is(":checked")) {
                    var row = $(this).parents('tr');
                    row.css("background-color", "#A1CD5F");
                } else {
                    var row = $(this).parents('tr');
                    row.css("background-color", "#FFFFFF");
                }

            });

        });




        function disableEnterKey(e) {

        }
    </script>

