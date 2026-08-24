<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of structureUpload
 *
 * @author abid0_000
 */
if (isset($_POST["bom_no"]) &&  isset($_POST["token"]) ) {
	if( $_POST["token"] == 'bom_detail'){
    $upload_struc = new structureUpload();
    $bom = trim($_POST["bom_no"]);
    echo $upload_struc->bom_details($bom);
    exit;
	}
}

if (isset($_GET["bom_no"]) &&  isset($_GET["token"]) ) {
    if( $_GET["token"] == 'bom_detail'){
    $upload_struc = new structureUpload();
    $bom = trim($_GET["bom_no"]);
    echo $upload_struc->bom_details_test($bom);
    exit;
    }
}

class structureUpload {

    //put your code here

    public $db_ifs;
    public $db_oms;
    public $qry;

    function __construct() {
                $this->db_ifs ="";
              // $this->db_ifs = odbc_connect('odbc_IFS','ifsapp','ifsapex');
        $this->db_oms = odbc_connect('odbc_afldb','sa','sa217930');
    }

    function revision($article) {
        $this->qry = "select max(ps.ENG_CHG_LEVEL) ENG_CHG_LEVEL  from ifsapp.PROD_STRUCTURE_HEAD ps where ps.PART_NO='$article';";
        $rs = odbc_exec($this->db_ifs, $this->qry);
        return odbc_result($rs, 1);
    }

    function alternation($article, $alter_desc,$site) {

        $revision_no = $this->revision($article);
        $this->qry = " select count(*) alternet from ifsapp.PROD_STRUCTURE  where PART_NO='$article' AND ENG_CHG_LEVEL='$revision_no';";
        $rs = odbc_exec($this->db_ifs, $this->qry);

        if (odbc_result($rs, 1) > 0) {

            $qry2 = "select ALTERNATIVE_NO from ifsapp.PROD_STRUCT_ALTERNATE  where PART_NO='$article'  AND ENG_CHG_LEVEL='$revision_no' ;";
            $rs2 = odbc_exec($this->db_ifs, $qry2);
            while (odbc_fetch_row($rs2)) {
                $ALTERNATIVE_NO = odbc_result($rs2, "ALTERNATIVE_NO");

                $qry3 = " select count(*) data from ifsapp.PROD_STRUCTURE  where PART_NO='$article' AND ENG_CHG_LEVEL='$revision_no' AND ALTERNATIVE_NO='$ALTERNATIVE_NO' ;";
                $rs3 = odbc_exec($this->db_ifs, $qry3);
                if (odbc_result($rs3, 1) == 0) {
                    return $ALTERNATIVE_NO;
                }
            }
            $this->qry = "select NVL(max(to_number(ALTERNATIVE_NO)),0)+1 alternet from ifsapp.PROD_STRUCT_ALTERNATE  where PART_NO='$article'  AND ENG_CHG_LEVEL='$revision_no' AND ALTERNATIVE_NO <>'*';";
            $rs5 = odbc_exec($this->db_ifs, $this->qry);
            $alternate_no = odbc_result($rs5, 1);
            return $this->create_alternete($article, $revision_no, $alternate_no, $alter_desc,$site);
        } else {
            return "*";
        }
    }

    function create_alternete($article, $revision_no, $alternate_no, $alter_desc, $site) {

       $this->qry = "DECLARE "
                . "   a_ VARCHAR2(32000) := NULL; "
                . "   b_ VARCHAR2(32000) := NULL; "
                . "   c_ VARCHAR2(32000) := NULL; "
                . "   d_ VARCHAR2(32000) ; "
                . "   e_ VARCHAR2(32000) := 'DO'; "
                . "BEGIN "
                . " CLIENT_SYS.CLEAR_ATTR(d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('CONTRACT' ,'$site',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('PART_NO' ,'$article',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('ENG_CHG_LEVEL' ,'$revision_no',d_);  "
                . " CLIENT_SYS.ADD_TO_ATTR('BOM_TYPE' ,'Manufacturing',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('ALTERNATIVE_NO' ,'$alternate_no',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('USE_COST_DISTRIBUTION_DB' ,'STANDARD',d_); "
                . " CLIENT_SYS.ADD_TO_ATTR('ALTERNATIVE_DESCRIPTION' ,'$alter_desc',d_);"
                . " ifsapp.PROD_STRUCT_ALTERNATE_API.NEW__( a_ , b_ , c_ , d_ , e_ ); "
                . " EXCEPTION "
                . " WHEN OTHERS THEN "
                . " rollback; "
                . " raise;"
                . "  Dbms_Output.Put_Line('a_=' || a_); "
                . "   Dbms_Output.Put_Line('b_=' || b_); "
                . "   Dbms_Output.Put_Line('c_=' || c_); "
                . "   Dbms_Output.Put_Line('d_=' || d_); "
                . "   Dbms_Output.Put_Line('e_=' || e_); "
                . " END;";

        odbc_exec($this->db_ifs, $this->qry);

        return $alternate_no;
    }

    function create_structure($bom_no) {



        $qry = "select * from tbl_bom_master where bom_no='$bom_no'";
        $r = odbc_exec($this->db_oms, $qry);

        $article = odbc_result($r, "APEX_SALES_PART");
        $site = odbc_result($r,"site");

        if ($article != '') {

            $revision_no = $this->revision($article);
            $altern_no = $this->alternation($article, $bom_no);
            odbc_autocommit($this->db_ifs, FALSE);
            odbc_autocommit($this->db_oms, FALSE);
            $sql = " SELECT [APEX_SALES_PART] as PART_NO
                    ,ltrim(rtrim([MATERIAL])) as COMPONENT_PART
                    ,round([QUANTITY],5) as  [QTY_PER_ASSEMBLY]
                    ,round([basequantity],5) as  [BASE_QTY_PER_ASSEMBLY]
                    ,[element_ifs_code] as 	[INFO1] 
                    ,bom.op_no as 	[OP_NO]
                    ,bom.stampa_code as [NOTE_TEXT]  
                    
                FROM [tbl_BOM] bom
                JOIN tbl_part_material ele on bom.ELEMENT_CODE=ele.code and bom.ELEMENT_SECTION=ele.section
                 where BOM_NO in(
                 '$bom_no'
              ) and bom.[QUANTITY]>0
              order by cast(bom.op_no as int), bom.element_code, bom.QUANTITY";

            $rs = odbc_exec($this->db_oms, $sql);

            while (odbc_fetch_row($rs)) {

                $PART_NO = trim(odbc_result($rs, "PART_NO"));
                $COMPONENT_PART = odbc_result($rs, "COMPONENT_PART");
                $QTY_PER_ASSEMBLY = round(odbc_result($rs, "QTY_PER_ASSEMBLY"), 5);
                $BASE_QTY_PER_ASSEMBLY = round(odbc_result($rs, "BASE_QTY_PER_ASSEMBLY"), 5);
                $INFO1 = odbc_result($rs, "INFO1");
                $NOTE_TEXT = odbc_result($rs, "NOTE_TEXT");
                $OP_NO = odbc_result($rs, "OP_NO");

                if ($BASE_QTY_PER_ASSEMBLY ==0){
                    $BASE_QTY_PER_ASSEMBLY='';
                }

;
            echo    $sql = " DECLARE "
                        . "    a_ VARCHAR2(32000) := NULL;  "
                        . "    b_ VARCHAR2(32000) := NULL;  "
                        . "    c_ VARCHAR2(32000) := NULL;  "
                        . "    d_ VARCHAR2(32000) ;  "
                        . "    e_ VARCHAR2(32000) := 'DO';   "
                        . " BEGIN   "
                        . " CLIENT_SYS.CLEAR_ATTR(d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('PART_NO' ,'$PART_NO',d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('CONTRACT' ,'$site',d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('ENG_CHG_LEVEL' ,'$revision_no',d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('BOM_TYPE' ,'Manufacturing',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('ALTERNATIVE_NO' ,'$altern_no',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('LINE_ITEM_NO' ,'1',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('COMPONENT_PART' ,'$COMPONENT_PART',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('QTY_PER_ASSEMBLY' ,'$QTY_PER_ASSEMBLY',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('COMPONENT_SCRAP' ,'0',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('SHRINKAGE_FACTOR' ,'0',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('CONSUMPTION_ITEM' ,'Consumed',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('LEADTIME_OFFSET' ,'0',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('PROMISE_PLANNED' ,'Promised',d_);    "
                        . " CLIENT_SYS.ADD_TO_ATTR('PHANTOM_CONSUME' ,'Not Phantom Consume',d_);  "
                        . " CLIENT_SYS.ADD_TO_ATTR('CHARGED_ITEM' ,'Item not charged',d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('CREATE_DATE' ,sysdate,d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('LAST_ACTIVITY_DATE' ,sysdate,d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('PURCHASE_COMP_BACKFLUSH_DB' ,'FALSE',d_);      "
                        . " CLIENT_SYS.ADD_TO_ATTR('STD_PLANNED_ITEM' ,'1',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('OPER_COST_DISTRIBUTION' ,'0',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('GEN_OH_COST_DISTRIBUTION' ,'0',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('EXCLUDE_FROM_AS_BUILT_DB' ,'FALSE',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('INFO1' ,'$INFO1',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('INFO2' ,'$BASE_QTY_PER_ASSEMBLY',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('INFO3' ,'',d_);     "
                        . " CLIENT_SYS.ADD_TO_ATTR('OP_NO' ,'$OP_NO',d_);   "
                        . " CLIENT_SYS.ADD_TO_ATTR('NOTE_TEXT' ,'$NOTE_TEXT',d_); "
                        . "   "
                        . " ifsapp.PROD_STRUCTURE_API.NEW__( a_ , b_ , c_ , d_ , e_ );  "
                        . "   "
                        . " EXCEPTION   "
                        . " WHEN OTHERS THEN   "
                        . " rollback;  "
                        . " raise;  "
                        . "    Dbms_Output.Put_Line('a_=' || a_);  "
                        . "    Dbms_Output.Put_Line('b_=' || b_);  "
                        . "    Dbms_Output.Put_Line('c_=' || c_);  "
                        . "    Dbms_Output.Put_Line('d_=' || d_);  "
                        . "    Dbms_Output.Put_Line('e_=' || e_);  "
                        . " END;";

             //   @odbc_exec($this->db_ifs, $sql);
            }

            /**
             * 
             */
            if ($revision_no == "1" && $altern_no == "*") {
                $updateQty = "UPDATE ifsapp.MANUF_STRUCT_ALTERNATE_TAB ms 
                            SET  ms.ALTERNATIVE_DESCRIPTION ='$bom_no' 
                                  WHERE ms.PART_NO='$PART_NO' and ms.ENG_CHG_LEVEL='1' and ms.ALTERNATIVE_NO='*'";
                @odbc_exec($this->db_ifs, $updateQty);
            }

			$update_by = "BOM PUSH BY ".$_SESSION['SESS_MEMBER_ID'];
            $update_date=date("Y-m-d h:i:s");
            
            $SQL = "UPDATE tbl_bom SET REVISION='$revision_no', ALTERNATIVENO='$altern_no' where BOM_No='$bom_no'";
            @odbc_exec($this->db_oms, $SQL);

            $SQL = "UPDATE tbl_bom_master SET REVISION='$revision_no', ALTERNATIVENO='$altern_no',  update_by='$update_by', update_date='$update_date'  where BOM_No='$bom_no'";
           
            @odbc_exec($this->db_oms, $SQL);
        }

        if (!odbc_error()) {

            $o=odbc_exec($this->db_oms, "SELECT COUNT(*) FROM tbl_bom WHERE bom_no=$bom_no");
            $oms_element_number=odbc_result($o, 1);

            $ri=odbc_exec($this->db_ifs, "SELECT count(*) data from ifsapp.PROD_STRUCTURE  where PART_NO='$article' AND ENG_CHG_LEVEL='$revision_no' AND ALTERNATIVE_NO='$altern_no'");
            $ifs_element_number=odbc_result($ri, 1);

             $returndata="";

             $quer="INSERT INTO [tbl_bom_push_log]
                    ([bom_no]           ,[article]           ,[revision_no]           ,[alterative_no]
                    ,[oms_count]           ,[ifs_count]           ,[push_by])
                    VALUES
                    ('$bom_no'           ,'$article'           ,'$revision_no'           ,'$altern_no'
                    ,$oms_element_number           ,$ifs_element_number           ,'$update_by')";
             odbc_exec($this->db_oms, $quer);
            
            
            odbc_commit($this->db_ifs);
            odbc_commit($this->db_oms);
 
            
            if($oms_element_number!=$ifs_element_number)
            {
                 $returndata.="<h1>Total Materil in OMS :".$oms_element_number." But pushed in IFS : ".$ifs_element_number." Please check. </h1>";
            }
            $returndata.= " Upload Successfully Completed. <br/> <table border=1><tr><td>BOM No </td><td>PART NO </td><td>Revision</td><td>ALTERNATIVENO </td></tr><tr><td>" . $bom_no . "</td><td>" . $PART_NO . "  </td><td>" . $revision_no . "</td><td>" . $altern_no . " </td></tr></table>";
            return $returndata;

        } else {
            odbc_rollback($this->db_ifs);
            odbc_rollback($this->db_oms);
            echo $massege="<div class='alert alert-danger'><h4><strong> Sorry!!!</strong><br /> BOM " . $bom_no . " can not upload for the following reason(s)<br />".odbc_errormsg($this->db_ifs)."</h4></div>";
        }
        odbc_close($this->db_ifs);
         odbc_close($this->db_oms);
    }

    function upload_form() {
        ?>
        <div class="sidebar">
            <ul>				
                <li>
                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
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
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" class="form-inline">
                        <input type="hidden" name="sql" value="upload_form_submit">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                        <div class="col-md-2">
                            <div class="widget panel-success">
                                <div class="panel-heading">
                                    BOM For Upload
                                </div>
                                <div class="panel-body">
                                    <div class="row-fluid">
                                        <div class="form-group">
                                            <div class="input-group input-big">
                                                <input type="text" class="form-control " placeholder="Enter BOM No. " required name="BOM_No" id="BOM_No">
                                                <div class="input-group-addon show_dtls"><i class="fa fa-search"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sub_mit">

                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="col-md-10">
                        <div class="load" style="display:none;" ><h2><i class='fa fa-refresh fa-spin'></i> Loading...</h2></div>
                        <div class="widget panel-info" style="display:none;"  id="bom_detail">

                            <div class="panel-heading">
                                <table width="100%">
                                    <tr>
                                        <th> BOM NO : <span class="badge badge-success" id="bom_no"></span></th>
                                        <th> GROUP : <span  class="badge badge-success" id="group"></span></th> 
                                        <th> ARTICLE : <span class="badge badge-success" id="article"></span></th> 
                                        <th> LAST : <span class="badge badge-success" id="last"></span></th> 
                                        <th> REVISION NO : <span class="badge badge-success" id="revision"></span></th> 
                                        <th> ALTERNATION NO : <span class="badge badge-success" id="alternation"></span></th> 
                                        <th> SITE : <span class="badge badge-success" id="site"></span></th> 
                                    </tr>
                                </table>
                            </div>
                            <div class="panel-body">
                                <table class="table table-bordered table-condensed" id="bom_dtl">

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            jQuery(function () {

                $("#BOM_No").focus(function () {
                    $(".sub_mit").html("");
                });

                $("body").on("click", ".show_dtls", function () {
                    var bom_no = $("#BOM_No").val();

                    $.ajax({
                        url: "techsheet/structureUpload.php",
                        type: "post",
                        data: {token: "bom_detail", bom_no: bom_no},
                        beforeSend: function () {
                            $("#bom_detail").hide();
                            $(".load").show();

                            $("#bom_no").html("");
                            $("#group").html("");
                            $("#article").html("");
                            $("#last").html("");
                            $("#revision").html("");
                            $("#alternation").html("");
                            $("#bom_dtl").html("");

                        },
                        dataType: "json",
                        success: function (result) {
                            $(".load").hide();
                            console.log(result);
                            $("#bom_detail").show();
                            var master = result[0];
                            var details = result[1];
                            $("#bom_no").html(master['bom_no']);
                            $("#group").html(master['bom_group']);
                            $("#article").html(master['apex_sales_part']);
                            $("#last").html(master['last']);
                            $("#revision").html(master['revision']);
                            $("#alternation").html(master['alternativeno']);
                            $("#site").html(master['site']);

                            var row = '';

                            row += '<tr class="alert-success">';
                            row += '<th>SECTION</th>';
                            row += '<th>ELEMENT</th>';
                            row += '<th>MATERIAL</th>';
                            row += '<th>MATERIALDESC</th>';
                            row += '<th>CONSUMPTION</th>';
                            row += '<th>BASE CONSUMPTION</th>';
                            row += '<th>UOM</th>';
                            row += '<th>STAMPA CODE</th>';
                            row += '<th>OP No</th>';
                            row += '<th>FINISH TYPE</th>';
                            row += '<th>POSITION</th>';

                            row += '</tr>';
                            $("#bom_dtl").append(row);

                            $.each(details, function (idx, obj) {
                                var row = '';

                                row += '<tr>';
                                row += '<td>' + obj.ELEMENT_SECTION + '</td>';
                                row += '<td>' + obj.ELEMENT + '</td>';
                                row += '<td>' + obj.MATERIAL + '</td>';
                                row += '<td>' + obj.MATERIALDESC + '</td>';
                                row += '<td>' + myround(parseFloat(obj.consumption), 5) + '</td>';
                                row += '<td>' + myround(parseFloat(obj.basequantity), 5) + '</td>';
                                row += '<td>' + obj.UOM + '</td>';
                                row += '<td>' + obj.stampa_code + '</td>';
                                row += '<td>' + obj.op_no + '</td>';
                                row += '<td>' + obj.finish_type + '</td>';
                                row += '<td>' + obj.position + '</td>';

                                row += '</tr>';
                                $("#bom_dtl").append(row);
                            });

                            if (master['revision'] == undefined || master['bom_no'] == undefined) {
                                $(".sub_mit").html('<div class="alert alert-danger panel-footer" ><h4>BOM No is not Valid..."'+master['revision']+'"</h4></div>');
                            } else {
                                var btnn = '<button type="submit" class="btn btn-primary"  id="spec_submit">Submit</button>';
                                var message = '<div class="alert alert-warning panel-footer" ><h4><strong>Sorry!!!</storng><br/> This BOM is already available in Product Structure </h4></div>';

                                if (master['alternativeno'].trim() != '' || master['revision'].trim() != '') {
                                    $(".sub_mit").html(message);
                                } else {

                                    $(".sub_mit").html(btnn);
                                }
                            }
                        }
                    });
                });

                function myround(num, to) {
                    return +(Math.round(num + "e+" + to) + "e-" + to);
                }
            }
            );
        </script>

        <?php
    }

    function upload_form_submit() {

       $user_id = $_SESSION['SESS_MEMBER_ID'];

        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $msg = "Form Already Submitted ";
            message($msg);
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        if (isset($_POST["BOM_No"])) {
            $bom = trim($_POST["BOM_No"]);
            if ($bom == '') {
                message("Invalid BOM No. Please Try with valid BOM.");
                return;
            }
            $revision = ReturnFieldValue("tbl_bom_master", "bom_no='$bom'", "revision");
            $alternativeno = ReturnFieldValue("tbl_bom_master", "bom_no='$bom'", "alternativeno");
            if ($revision != "" || $alternativeno != "") {
                message("BOM :" . $bom . " is already available in Product Structure.");
                return;
            }
            
            $upload_struc = new structureUpload();
            echo $upload_struc->create_structure($bom);
        }
    }

    function bom_details($bom_no) {
        $bom_no = trim($_POST['bom_no']);
        $bom_master = array();
        $bom_details_info = array();
        $data = array();
        $QRY = "SELECT * FROM tbl_bom_master where bom_no='$bom_no'";
        $rm = odbc_exec($this->db_oms, $QRY);
        $bom_master = odbc_fetch_array($rm);

        $QRY = "SELECT ELEMENT_SECTION, ELEMENT, MATERIAL, MATERIALDESC, position,finish_type,stampa_code, round(Quantity,5) as consumption,round(basequantity,5) as basequantity, UOM,op_no  FROM tbl_bom where bom_no='$bom_no'";
        $rd = odbc_exec($this->db_oms, $QRY);
        $i = 0;
        while ($row = odbc_fetch_array($rd)) {

            $bom_details_info[$i] = $row;
            $i++;
        }
        $data = array($bom_master, $bom_details_info);
        return json_encode($data);
    }

    function bom_details_test($bom_no) {
        $bom_no = trim($_GET['bom_no']);
        $bom_master = array();
        $bom_details_info = array();
        $data = array();
   $QRY = "SELECT * FROM tbl_bom_master where bom_no='$bom_no'";
        $rm = odbc_exec($this->db_oms, $QRY);
        $bom_master = odbc_fetch_array($rm);
        
        print_r($bom_master);
        json_encode($bom_master);

       $QRY = "SELECT TOP 1 ELEMENT_SECTION, ELEMENT, MATERIAL, MATERIALDESC, position,finish_type,stampa_code, round(Quantity,3) as consumption,round(basequantity,5) as basequantity, UOM,op_no  FROM tbl_bom where bom_no='$bom_no'  order by sl";
        $rd = odbc_exec($this->db_oms, $QRY);
        $i = 0;
        while ($row = odbc_fetch_array($rd)) {

            $bom_details_info[$i] = $row;
            $i++;
        }
        //print_r($bom_details_info);
        $data = array($bom_master, $bom_details_info);
        //echo json_encode($bom_master);
        return json_encode($data);
    }

    

    function ODBC_2_HTML($res, $sTable, $sRow) {
        $cFields = odbc_num_fields($res);
        $strTable = "<table $sTable ><thead><tr>";
        for ($n = 1; $n <= $cFields; $n++) {
            $strTable .= "<th $sRow><b>" . strtoupper(str_replace("_", " ", odbc_field_name($res, $n))) . "</b></th>";
        }
        $strTable .= "</tr></thead><tbody>";
        while (odbc_fetch_row($res)) {
            $strTable .= "<tr>";
            for ($n = 1; $n <= $cFields; $n++) {
                $cell = odbc_result($res, $n);
                if ($cell == '') {
                    $strTable .= "<td $sRow>&nbsp;</td>";
                } else if ($cell == '') {
                    
                } else {

                    $strTable .= "<td $sRow>" . $cell . "</td>";
                }
            }
            $strTable .= "</tr>";
        }
        $strTable .= "</tbody></table>";
        Return $strTable;
    }

}
?>


<!--<html>
    <body>
        <form method="POST">
            BOM No : <input type="text" name="bom_no" />
            <button type="submit">Submit</button>
        </form>
    </body>
</html>-->

