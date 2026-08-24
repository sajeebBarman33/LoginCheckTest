
<?php
if (isset($_GET['BOM_ID']) && strlen($_GET['BOM_ID']) > 0) {

    include('../admin/connection.php');
    include('../include/function_common.php');

    $bom_no = $_GET['BOM_ID'];

        ?>

       <!--  <form method="POST" action="techsheet.php" class="form-horizontal" enctype="multipart/form-data" role="form" name="bom_edit_form"  autocomplete="off" onKeyPress="return disableEnterKey(event)" >
            <input type="hidden" name="sql" value="bom_edit_submit">
            <input type="hidden" name="action" value="bom_update">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
 -->
            <div class="widget">
                <div class="widget-title">

                            
                    <h4><div id="coll" class="btn btn-primary btn-mini" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div> <span class="budget">BOM :<?php echo $bom_no;?></span></h4>
                </div>
                <div class="padded">

                    <?php
//                     New add 14 02 2016 by abid
                    $sql="SELECT * FROM tbl_bom_master WHERE BOM_NO='$bom_no'";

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
                        
                        $revision_remarks       = odbc_result($rs, "revision_remarks");

                        $status=odbc_result($rs,"status_of_bom");
                        $status_comment=odbc_result($rs,"status_comment");
                       
                        $sock_knife_no=odbc_result($rs,"sock_knife_no");

                        $mould_number=odbc_result($rs, "mould_number");
                    }
                    ?>
 
                    <div role="tabpanel">
                        <ul class="nav nav-tabs" role="tablist">
                                            <li><a href="#basic" data-toggle="tab" >BASIC</a></li>
                                              <?php
                            $sql = "SELECT a.ELEMENT_SECTION ,b.code from
                                dbo.tbl_BOM a
                                left join
                                tbl_element_section b
                                on a.ELEMENT_SECTION=b.element_section
                                group by a.ELEMENT_SECTION,b.code
                                order by b.code";

                            $rs = odbc_exec($conn_db, $sql);
                            $i = 0;
                            if (!$rs) {
                                exit("Error in SQL" . $rs);
                            }
                            $section_array = array();
                            while (odbc_fetch_row($rs)) {
                                $i++;

                               $section = trim(odbc_result($rs, "ELEMENT_SECTION"));
                               if($section!=""){
                                echo '<li><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
                                $section_array[] = mb_strtoupper($section);
                               }

                                
                            }
                                echo '<li><a href="#images" data-toggle="tab" >IMAGES</a></li>';
                            ?>
 <li class="pull-right"><input type="checkbox"  name="create_copy" id="edit_bom_for_sample" checked="checked"> Copy</li>
 
                                           
                        </ul>

                        <div class="tab-content">


                                    <div role="tabpanel" class="tab-pane fade in active" id="basic">
                                       
                                        <div class="row">
                                        <div class="col-sm-12 text-center">

                                        <div style='margin:10px; padding:10px;'>
                                            <table width="100%" class="tableborder">
                                                <tr>
                                                    <th><strong>ARTICLE  </strong></th>
                                                    <th><strong>OLD ARTICLE  </strong></th>
                                                    <th><strong>ARTICLE  </strong></th>
                                                    <th><strong>REVISION </strong></th>
                                                    <th><strong>ALTERNATIVE </strong></th>
                                                    
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="text" id="hidden_article" class="input-medium editable" name="hidden_article" value="<?php echo $APEX_SALES_PART; ?>"/>
                                                    </td>
                                                    <td>
                                                    <input type="text" id="old_apex_article" class="input-small editable" name="old_apex_article" value="<?php echo $old_apex_article; ?>"/>
                                                    </td>
                                                    <td>
                                                    <input type="text" id="hidden_last" name="hidden_last" class="input-small editable" value="<?php echo $LAST; ?>"/>
                                                    </td>
                                                    <td>
                                                    <input type="text" id="hidden_revision" class="qty editable" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
                                                    </td>
                                                    <td>
                                                    <input type="text" id="hidden_alternation" class="qty editable" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
                                                    <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" />
                                                    </td>
                                                   
                                                </tr>
                                            </table>
                                            
                                        </div>
                                            <div>
                                            <div class="col-sm-12">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <td  style="text-align:right;">
                                                            
                                                        </td>
                                                        <td>
                                                            
                                                        </td>
                                                        <td  style="text-align:right;">
                                                           <!-- <strong>SITE</strong>: -->
                            <input type="text" readonly id="site" class="input-small" name="site" value="<?php echo $_SESSION['SITE']; ?>"/>
                                                        </td>
                                                        <td>
                                                                
                                                    </td>
                                                    <td  style="text-align:right;">
                                                        <strong>
                                                             Knife No:
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="sock_knife_no" class="input-small" value="<?php echo $sock_knife_no;?>"/>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td rowspan="2"  style="text-align:right;">
                                                        <strong>STATUS : </strong>
                                                    </td>
                                                    <td>
                                                        <select name="status_of_bom" id="status">
                                                        <option value="" <?php if($status=="") echo "selected"; ?>></option>
                                                        
                                                        <option value="Complete"  <?php if($status=="Complete") echo "selected"; ?>>Complete</option>
                                                        
                                                        <option value="Partially Complete"  <?php if($status=="Partially Complete") echo "selected"; ?>>Partially Complete</option>
                                                        
                                                        </select>
                                                    </td>

                                                    <td  style="text-align:right;">
                                                        <strong>
                                                             Mould Number:
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="mould_number" class="input-small" value="<?php echo $mould_number;?>"/>
                                                    </td>
                                                    </tr>
                                                    <tr>
                                                    <td  colspan="5">
                                                        <input type="text" name="status_comment" id="status_comment"  value="<?php echo $status_comment; ?>" placeholder="Comment for Partially Complete"  class="input-big form-control">                            
                                                    </td>
                                                </tr>
                                                <tr >
                                                    <td  style="text-align:right;"><strong>
                                                        NOTE:
                                                    </strong>
                                                    </td>
                                                    <td colspan="5">
                                                        <textarea id="note" name="note" class="form-control" placeholder="Note" rows="5"><?php echo $note;?></textarea>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>                                
                                    </div>
                                </div>
                            </div>
                        </div>
                       
                                        <!-- for dynamic tab sheet-->




                                        <?php
                                        foreach ($section_array as $key => $sec) {
                                            
                                ?>
                                <div role="tabpanel" class="tab-pane fade " id="<?php echo $sec; ?>" style="height:400px; width:auto; overflow:auto;">
                                    <?php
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
                                            <table class="tableborder" width="100%">
                                                <thead>
                                                    <tr style="border:1px solid gray; padding:5px; ">
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:3%;">Sl</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:15%;">Element</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:40%;" colspan="2">Material</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Stampa Code</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Position</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Finish Type</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Quantity</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:3%;">UM</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">OP No</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Grade</th>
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
                                                        $grade = odbc_result($rs, "grade");

                                                        if ($element_type == 'COMMON') {
                                                            $bgcolor = "#645383";
                                                        } else {
                                                            $bgcolor = "#3E3e3e";
                                                        }

                                                        $style = '';
                                                        $clk_chk="";
                                                        if (strlen(trim($material)) > 0)
                                                        {
                                                            $style = 'style="color:GREEN;"';
                                                            $clk_chk="clk_chk";
                                                        }

                                                        ?>
                                                        <tr style="border:1px solid gray; padding:5px; ">
                                                            <td class="elementcell <?php echo $clk_chk;?>">
                                                                <span id="arrow_<?php echo $code; ?>"><?php echo $code; ?>
                                                                    <input type="hidden" name="element_sl[]" value="<?php echo $sl; ?>" />
                                                            </td>
                                                            <td class="elementcell <?php echo $clk_chk;?>" style="background-color:yellow;">
                                                                <input type="hidden" name="code<?php echo $sl; ?>" value="<?php echo $code; ?>" />
                                                                <input type="hidden" name="section<?php echo $sl; ?>" value="<?php echo $sec; ?>" />
                                                                <input type="hidden" name="element<?php echo $sl; ?>" value="<?php echo $element; ?>" />
                                                                <input type="hidden" class="hidden_code" id="startingcode_<?php echo $sl; ?>" value="<?php echo $STARTING_CODE; ?>"/>
                                                                <?php echo $element; ?>
                                                            </td>
                                                            <td style="width:12%">
                                                                <input type="hidden" class="hide_material" value="<?php echo $material; ?>">
                                                                <input type="text"  class="material form-control clr editable" id="material_<?php echo $sl; ?>" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class=" MATERIALDESC form-control clr editable" id="MATERIALDESC_<?php echo $sl; ?>"  name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control stampa_code clr editable" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"/>
                                                            </td>
                                                            
                                                            <td>
                                                                <input type="text" class="form-control position clr editable" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control finish_type clr editable" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $quantity; ?>" onkeypress="return isNumberKey(event)" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  value="<?php echo $um; ?>"/>
                                                            </td>

                                                            <td>
                                                                <input type="text" class="form-control input-mini op_no clr editable"  name="op_no<?php echo $sl; ?>"  id="op_no<?php echo $sl; ?>"  value="<?php echo $op_no; ?>"/>
                                                            </td>

                                                            <td>
                                                                <input type="text" class="form-control input-mini grade clr editable"  name="grade<?php echo $sl; ?>"  id="grade<?php echo $sl; ?>"  value="<?php echo $grade; ?>"/>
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
                                    <div  role="tabpanel" class="tab-pane fade "  id="images">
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
                              
                            <!-- for dynamic tab sheet-->
                            <div class="panel-footer">
                            <textarea id="note" name="revision_remarks" class="form-control" placeholder="Revision Remarks"><?php echo $revision_remarks; ?></textarea>
                            </div>
                     
                        </div>
                    </div>
                </div>
            </div>
<!-- 
    </form> -->

    <?php



exit;

    $sql = "select top 1 a.* from
			dbo.tbl_BOM a
			WHERE a.BOM_NO=$bom_no";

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
        $bom_group=odbc_result($rs,"bom_group");
    }
    ?>

    <div class="row">	
        <div class="col-sm-12">
            <div class="widget">
                <div class="widget-title">
                    <div class="row">
                        <div class="col-sm-11">
                            <div id="coll" class="btn btn-default" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div>
                            <strong>ARTICLE : </strong>
                            <input type="text" readonly id="hidden_article" class="input-small" name="hidden_article" value="<?php echo $APEX_SALES_PART; ?>" />
                            <strong>LAST : </strong>
                            <input type="text" readonly id="hidden_last" name="hidden_last" class="input-small" value="<?php echo $LAST; ?>"/>
                            <strong>RIVISION : </strong>
                            <input type="text" readonly id="hidden_revision" class="qty" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
                            <strong>ALTERNATIVE :</strong>
                            <input type="text" readonly id="hidden_alternation" class="qty" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
                            <strong>BOM GROUP</strong>:
                            <input type="text" readonly id="bom_group" class="input-small" name="bom_group" value="<?php echo $bom_group; ?>"/>
                            
                            <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" >

                        </div>
                        <div class="col-sm-1 pull-right">
                            <input type="checkbox"  name="create_copy" id="edit_bom_for_sample"> EDIT</button>
                        </div>
                    </div>
                </div>
                <div class="padded">
                    <span id="load"></span>

                    <div role="tabpanel">
                        <ul class="nav nav-tabs" role="tablist">

                            <?php
                            $sql = "SELECT a.ELEMENT_SECTION ,b.code from
								dbo.tbl_BOM a
								left join
								tbl_element_section b
								on a.ELEMENT_SECTION=b.element_section
								group by a.ELEMENT_SECTION,b.code
								order by b.code";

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
                                ?>

                                <div role="tabpanel" class="tab-pane fade <?php echo $act; ?> " id="<?php echo $sec; ?>">

                                    <?php
                                    $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code
                                                    FROM 
                                                                 (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                         ,a.position, a.finish_type, a.stampa_code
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
                                    <div class="row-fluid section">
                                        <table class="tableborder" width="100%">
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
                                                    $quantity = odbc_result($rs, "QUANTITY");
                                                    $element_type = odbc_result($rs, "ELEMENT_TYPE");
                                                    $position = odbc_result($rs, "position");
                                                    $finish_type = odbc_result($rs, "finish_type");
                                                    $stampa_code = odbc_result($rs, "stampa_code");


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
                                                            <input type="text"  class="material form-control clr  editable " id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" disabled="disabled"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class=" MATERIALDESC form-control clr editable" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>"  disabled="disabled"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control position clr editable" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"  disabled="disabled"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control finish_type clr editable" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>"  disabled="disabled"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control stampa_code clr editable" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"  disabled="disabled"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control input-mini clr editable" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $quantity; ?>" onkeypress="return isNumberKey(event)"   disabled="disabled"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control input-mini clr editable"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  value="<?php echo $um; ?>"   disabled="disabled"/>
                                                        </td>
                                                    </tr> 
                                                    <?php
//                                                echo '
//													<div class="row" >
//														
//														<div class=" col-sm-1 label " style="text-align:right; background-color:' . $bgcolor . ';"  style="color:#19881B;">
//															<input type="hidden" name="element_sl[]" value="' . $sl . '" />
//															<label>' . $code . '</label>
//															<input type="hidden" name="code' . $sl . '" value="' . $code . '" />
//															<input type="hidden" name="section' . $sl . '" value="' . $sec . '" />
//															<input type="hidden" name="element' . $sl . '" value="' . $element . '" />
//														
//														</div>
//														<div class="col-sm-2 label " style="text-align:right; background-color:' . $bgcolor . '; " >
//															<label  style="color:#19881B;">' . $element . '</label>
//														</div>
//														
//														<div class=" col-sm-2">
//															<div class="input-group">
//															<input type="text" class="material form-control clr" id="material_' . $sl . '" name="material' . $sl . '" value="' . $material . '" disabled/>
//															
//															</div>
//														</div>
//														<div class=" col-sm-4">
//															  
//															  <input type="text" class="form-control MATERIALDESC clr" id="MATERIALDESC_' . $sl . '" name="MATERIALDESC' . $sl . '" value="' . $MATERIALDESC . '" disabled/>
//																  
//														</div>
//													
//													
//														<div class="col-sm-1">
//															<input type="text" class="form-control input-mini clr" name="quantity' . $sl . '" id="quantity' . $sl . '" onkeypress="return isNumberKey(event)" ' . $style . ' value="' . $quantity . '" disabled />
//														</div>
//														<div class="col-sm-1">
//															<input type="text" class="form-control input-mini clr" ' . $style . '  name="um' . $sl . '" id="um' . $sl . '"   value="' . $um . '" disabled />
//														</div>
//													</div>'
//                                                ;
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
                                </form>
                                <?php
                            }
/* BOM EDIT FORM END */
