
<?php
if (isset($_GET['BOM_ID']) && strlen($_GET['BOM_ID']) > 0) {

    include('../admin/connection.php');
    include('../include/function_common.php');

    $bom_no = $_GET['BOM_ID'];

        ?>

            <div class="widget">
                <div class="widget-title">

                            
                    <h4><div id="coll" class="btn btn-primary btn-mini" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div> <span class="budget">BOM :<?php echo $bom_no;?></span></h4>
                </div>
                <script src="js/bom_new_field.js"></script>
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
                        $site = odbc_result($rs,"site");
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
                                on a.ELEMENT_SECTION=b.element_section and b.element_section <> 'SFG'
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
                            echo '<li><a href="#leatherFinishing" data-toggle="tab" >LEATHER FINISHING</a></li>';
                            echo '<li><a href="#sfg" data-toggle="tab" >SFG</a></li>';
                            // echo '<li><a href="#insole" data-toggle="tab" >INSOLE</a></li>';
                            // echo '<li><a href="#stockFit" data-toggle="tab" >STOCK FIT</a></li>';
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
                                                           <strong>
                                                             Site:
                                                        </strong> 
                                                        </td>
                                                        
                                                        <td>
                                                           <Select name="site">
                                                            <option></option>
                                                            <option value="UNIT1" <?php if($site=="UNIT1") echo "selected"; ?>>UNIT1</option>
                                                            <option value="JTUNT" <?php if($site=="JTUNT") echo "selected"; ?>>JTUNT</option>
                                                           </select>
                                                        </td>
                                                        
                                                    <td style="text-align:right;">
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

                                                <?php 
                                       
                                       //$sales_part = $_GET['APEX_SALES_PART'];
                                    //    $sql = "select * from tbl_bom_master_filler WHERE BOM_NO='$bom_no'";
                                    //    $result = odbc_exec($conn_db, $sql);
                                    //    if (!$result) {
                                    //       exit("Error in SQL" . $result);
                                    //   }

                                    //   while(odbc_fetch_row($result)){
                                    //    $BOM_NO = odbc_result($result,'BOM_NO');
                                    //    $article = odbc_result($result,'apex_sales_part');
                                    //    $filler_knife = odbc_result($result,'filler_knife');
                                    //    $filler_mold = odbc_result($result,'filler_mold');
                                    //    $size_range = odbc_result($result,'size_range');
                                    //    }
                                          
                                          
                                          ?>

                                          <!--MouldedFiller-->
                                              <!-- <tr >
                                                  <td  style="text-align:right;"><strong>
                                                      MOULDED FILLER KNIFE:
                                                  </strong>
                                                  </td>
                                                  
                                                  <td  colspan="5"><input type="text" name="filler_knife"  id="filler_knife"    placeholder=" " class="input-big form-control" value="<?php echo $filler_knife; ?>">                            
                                                  </td>
                                              </tr>
                                              <tr >
                                                  <td  style="text-align:right;"><strong>
                                                     MOULDED FILLER MOLD
                                                  </strong>
                                                  </td>
                                                  
                                                  <td  colspan="5"><input type="text" name="filler_mold" id="filler_mold"   placeholder=" " class="input-big form-control" value="<?php echo $filler_mold; ?>">                            
                                                  </td>
                                              </tr>
                                              <tr >
                                                  <td  style="text-align:right;"><strong>
                                                      SIZE RANGE
                                                  </strong>
                                                  </td>
                                                  
                                                  <td  colspan="5"><input type="text" name="size_range" id="size_range"   placeholder=" " class="input-big form-control" value="<?php echo $size_range; ?>">                            
                                                  </td>
                                              </tr> -->
                                          <!--end-->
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
                                            $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY, AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code, AA.op_no, AA.grade,AA.basequantity
                                                    FROM 
                                                                 (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                         ,a.position, a.finish_type, a.stampa_code, a.op_no, a.grade,a.basequantity
                                                                         FROM tbl_part_material  b   
                                                                         LEFT OUTER JOIN tbl_BOM a 
                                                                         ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
                                                                 ) AA 
                                                   WHERE AA.section ='$sec' and AA.SECTION <> 'SFG' ORDER BY AA.CODE";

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

                                    <!-- Leather Finishing -->

                                <!-- <div role="tabpanel" class="tab-pane fade" id="leatherFinishing">
                                    <div class="container">
                                        <div class="col-sm-12 text-center">
                                            <h2>Working ?</h2>
                                           
							            <div class="LEATHER_FINISHING row">

								
								 
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                </div>
                                 Leather Finishing End -->

                                 <!-- <div role="tabpanel" class="tab-pane fade" id="leatherFinishing">
                                    <div class="container">
                                        <div class="col-sm-12 text-center">
                                           
							            <div class="LEATHER_FINISHING row">
								
								 <?php
                                    $qry = "SELECT 
                                            distinct b.element, f.color 
                                            FROM
                                            tbl_bom b LEFT OUTER JOIN
                                            tbl_BOM_material_color_finishing f
                                            on b.BOM_NO=f.bom_no and b.ELEMENT=f.element
                                            WHERE b.ELEMENT like 'LEATHER-%' AND b.bom_no='$bom_no' 
                                            ORDER BY element, color";
                                    $e_c = odbc_exec ( $conn_db, $qry );
                                    
                                    if (odbc_num_rows ( $e_c ) > 0) {
                                        
                                        while ( odbc_fetch_row ( $e_c ) ) {
                                            $e = odbc_result ( $e_c, "element" );
                                            $color = odbc_result ( $e_c, "color" );
                                            $el = str_replace ( "-", "_", $e );
                                            ?>
                                                                                              
								<div id="<?php echo $e;?>" class="col-md-4 l_box">
									<div class="card color_finishing_box">
										<div class="card-header">
											<h2><?php echo odbc_result($e_c,"element");?></h2>
										</div>
										<div class="card-body">
											<strong>Material :</strong><span class="mat_desc">
    	                		<?php echo ReturnFieldValue("tbl_bom", "bom_no='$bom_no' AND element='$e'", "MATERIALDESC");?>
    	                		</span> <select name="<?php echo $el;?>_color" 
												class="form-control leather-color" id="leather_color">
												<option></option>
								<?php
                                $c = odbc_exec ( $conn_db, "SELECT color FROM [tbl_material_color] " );
                                while ( odbc_fetch_row ( $c ) ) {
                                    echo '<option ' . (odbc_result ( $c, "color" ) == $color ? "selected" : "") . '>' . odbc_result ( $c, "color" ) . '</option>';
                                }
                                ?>
														</select>
											<ul class="leather_color_finishing">
														<?php
			                                                $q = "SELECT 
																cf.*, bcf.bom_no
																FROM tbl_color_finishing cf
																LEFT OUTER JOIN 
																tbl_BOM_material_color_finishing bcf 
																on cf.color_finishing= bcf.color_finishing 
																 AND cf.color=bcf.color AND bcf.bom_no='$bom_no' AND bcf.element='$e'
																 WHERE cf.color='$color'";
                                                            $f = odbc_exec ( $conn_db, $q );
                                                            
                                                            while ( odbc_fetch_row ( $f ) ) {
                                                                
                                                                $color_finishing = odbc_result ( $f, "color_finishing" );
                                                                $b = odbc_result ( $f, "bom_no" );
                                                                echo '<li><input type="checkbox" name="' . $el . '_color_finishing[]"  value="' . $color_finishing . '" ' . ($b != "" ? "checked" : "") . ' />' . $color_finishing . '</li>';
                                                            }
                                                            
                                                            ?> 
                                                                            

                                                                            </ul>


                                                                            <ul>
                                                                                <div class="box-content">
                                                                                    <div id="colorDesc"></div>
                                                                                </div>
                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                        
                                                                                        <?php
                                                        }
                                                    }
                                                    
                                                    ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                </div> -->
                                 <!--Leather Finishing End -->



                                 <div role="tabpanel" class="tab-pane fade" id="leatherFinishing">
                                    <div class="container">
                                        <div class="col-sm-12 text-center">
                                           
							            <div class="LEATHER_FINISHING row">
								
								 <?php
                                    $qry = "SELECT 
                                            distinct b.element, f.color 
                                            FROM
                                            tbl_bom b LEFT OUTER JOIN
                                            tbl_BOM_material_color_finishing f
                                            on b.BOM_NO=f.bom_no and b.ELEMENT=f.element
                                            WHERE b.ELEMENT like 'LEATHER-%' AND b.bom_no='$bom_no' 
                                            ORDER BY element, color";
                                    $e_c = odbc_exec ( $conn_db, $qry );
                                    
                                    if (odbc_num_rows ( $e_c ) > 0) {
                                        
                                        while ( odbc_fetch_row ( $e_c ) ) {
                                            $e = odbc_result ( $e_c, "element" );
                                            $color = odbc_result ( $e_c, "color" );
                                            $el = str_replace ( "-", "_", $e );
                                            ?>
                                                                                              
								<div id="<?php echo $e;?>" class="col-md-4 l_box">
									<div class="card color_finishing_box">
										<div class="card-header">
											<h2><?php echo odbc_result($e_c,"element");?></h2>
										</div>
										<div class="card-body">
											<strong>Material :</strong><span class="mat_desc">
    	                		<?php echo ReturnFieldValue("tbl_bom", "bom_no='$bom_no' AND element='$e'", "MATERIALDESC");?>
    	                		</span> <select name="<?php echo $el;?>_color" 
												class="form-control leather-color" id="leather_color">
												<option></option>
								<?php
                                $c = odbc_exec ( $conn_db, "SELECT color FROM [tbl_material_color] " );
                                while ( odbc_fetch_row ( $c ) ) {
                                    echo '<option ' . (odbc_result ( $c, "color" ) == $color ? "selected" : "") . '>' . odbc_result ( $c, "color" ) . '</option>';
                                }
                                ?>
														</select>
											<ul class="leather_color_finishing">
														<?php
			                                                $q = "SELECT 
																cf.*, bcf.bom_no
																FROM tbl_color_finishing cf
																LEFT OUTER JOIN 
																tbl_BOM_material_color_finishing bcf 
																on cf.color_finishing= bcf.color_finishing 
																 AND cf.color=bcf.color AND bcf.bom_no='$bom_no' AND bcf.element='$e'
																 WHERE cf.color='$color'
                                                                 ";
                                                            $f = odbc_exec ( $conn_db, $q );
                                                            
                                                            while ( odbc_fetch_row ( $f ) ) {
                                                                
                                                                $color_finishing = odbc_result ( $f, "color_finishing" );
                                                                $b = odbc_result ( $f, "bom_no" );
                                                                echo '<li><input type="checkbox" name="' . $el . '_color_finishing[]"  value="' . $color_finishing . '" ' . ($b != "" ? "checked" : "") . ' />' . $color_finishing . '</li>';
                                                            }
                                                            
                                                            ?> 
                                                                            

                                                                            </ul>


                                                                            <ul>
                                                                                <div class="box-content">
                                                                                    <div id="colorDesc"></div>
                                                                                </div>
                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                        
                                                                                        <?php
                                                        }
                                                    }
                                                    
                                                    ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                </div>
                                 <!--Leather Finishing End -->

                                 <div  role="tabpanel" class="tab-pane fade "  id="sfg">
                                        <div class="widget">
                                            <div class="widget-title">
                                                LAMINATION 2
                                            </div>
                                            <div>
                                               
                                                <?php
                                                include('../admin/connection.php');
                                                $elementSql = "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element";
                                                $rs = odbc_exec($conn_db,$elementSql);
                                                $options = "";
                                                while(odbc_fetch_row($rs)){
                                                    $element = odbc_result($rs,"element");
                                                    $options .= "<option value='$element'>$element</option>";
                                                }
                                                ?>
                                                
                                                
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                    
                                                    <tr style="border:1px solid gray; padding:5px; ">
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:3%;">Sl</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:15%;">Element</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:40%;" colspan="2">Material</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Stampa Code</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Position</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Finish Type</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Quantity</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Base Quantity</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:3%;">UM</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">OP No</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Grade</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;"><button type="button" id="new_add_row" class="btn btn-success btn-sm">Add</button></th>
                                                    </tr>
                                                    
                                                    </thead>
                                                    <tbody id="new_row_table">
                                                    <?php
                                                    $sfgSql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY,AA.basequantity ,AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code, AA.op_no, AA.grade
                                                     FROM 
                                                                  (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                          ,a.position, a.finish_type, a.stampa_code, a.op_no, a.grade,a.basequantity
                                                                          FROM tbl_part_material  b   
                                                                          LEFT OUTER JOIN tbl_BOM a 
                                                                          ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
                                                                  ) AA 
                                                    WHERE AA.section ='SFG' and AA.MATERIAL IS NOT NULL ORDER BY AA.CODE";
 
                                             $rsfg = odbc_exec($conn_db, $sfgSql);
                                                    while (odbc_fetch_row($rsfg)) {
                                                        $sl = odbc_result($rsfg, "SL");
                                                        $code = odbc_result($rsfg, "CODE");
                                                        $element = odbc_result($rsfg, "ELEMENT");
                                                        $material = odbc_result($rsfg, "MATERIAL");
                                                        $MATERIALDESC = odbc_result($rsfg, "MATERIALDESC");
                                                        $STARTING_CODE = odbc_result($rsfg, "STARTING_CODE");
                                                        $um = odbc_result($rsfg, "UOM");
                                                        $quantity = round(odbc_result($rsfg, "QUANTITY"), 5);
                                                        $basequantity = round(odbc_result($rsfg, "basequantity"), 5);
                                                        $element_type = odbc_result($rsfg, "ELEMENT_TYPE");
                                                        $position = odbc_result($rsfg, "position");
                                                        $finish_type = odbc_result($rsfg, "finish_type");
                                                        $stampa_code = odbc_result($rsfg, "stampa_code");
                                                        $op_no = odbc_result($rsfg, "op_no");
                                                        $grade = odbc_result($rsfg, "grade");

                                                        if ($element_type == 'COMMON') {
                                                            $bgcolor = "#645383";
                                                        } else {
                                                            $bgcolor = "#3E3e3e";
                                                        }

                                                        $style = '';
                                                        if (strlen(trim($material)) > 0)
                                                            $style = 'style="color:GREEN;"';

                                                            $elementOptions = ""; 
                                                            $rsTemp = odbc_exec($conn_db, "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element");
            
                                                            while (odbc_fetch_row($rsTemp)) {
                                                                $el = odbc_result($rsTemp, "ELEMENT");
                                                                $optCode = odbc_result($rsTemp, "CODE");
                                                                $optSl = odbc_result($rsTemp, "SL");
                                                                $optSection = odbc_result($rsTemp, "SECTION");
                                                                $selected = ($el == $element) ? "selected" : "";
                                                               $elementOptions .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection' $selected>$el</option>";
                                                             //  echo $elementOptions;
                                                            }
                                                            
                                                        
                                                        ?>
                                                        <tr>
                                                            <td>1</td>
                                                            <td class="elementcell">
                                                                <select  class="form-control elementDropdown2" style="font-size:10px;">
                                                                    <option value="">-- Select Element --</option>
                                                                    <?php
                                                                    // $elementOptions = ""; 
                                                                    // $rsTemp = odbc_exec($conn_db, "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element");

                                                                    // while (odbc_fetch_row($rsTemp)) {
                                                                    //     $el = odbc_result($rsTemp, "ELEMENT");
                                                                    //     $optCode = odbc_result($rsTemp, "CODE");
                                                                    //     $optSl = odbc_result($rsTemp, "SL");
                                                                    //     $optSection = odbc_result($rsTemp, "SECTION");
                                                                    //     $selected = ($el == $element) ? "selected" : "";
                                                                    //    $elementOptions .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection' $selected>$el</option>";
                                                                    //    echo $elementOptions;
                                                                    // }
                                                                    echo $elementOptions;
                                                                    ?>
                                                                </select>

                                                                <!-- hidden fields that will auto-fill -->
                                                                <input type="hidden" name="element_sl[]" id="element_sl" class="element_sl" value="<?php echo $sl;?>"/>
                                                                <input type="hidden" name="code<?php echo $sl;?>" id="code<?php echo $sl;?>" class="code hidden_input" value="<?php echo $code; ?>"/>
                                                                <input type="hidden" name="section<?php echo $sl;?>" id="section<?php echo $sl;?>"  class="section hidden_input" value="SFG"/>
                                                                <input type="hidden" name="element<?php echo $sl;?>" id="element<?php echo $sl;?>" class="element hidden_input"/ value="<?php echo $element; ?>">
                                                            </td>
                                                            
                                                            <td style="width:12%">
                                                                <input type="text" class="material form-control clr editable" id="material_<?php echo $sl; ?>"" placeholder="Code" name="material<?php echo $sl; ?>"" value="<?php echo $material;?>"/> 
                                                                 
                                                            </td>
                                                            <td>
                                                                <input type="text" class="MATERIALDESC form-control clr editable" name="MATERIALDESC<?php echo $sl; ?>" id="MATERIALDESC_<?php echo $sl; ?>" value="<?php echo $MATERIALDESC;?> "/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control stampa clr editable" name="stampa_code<?php echo $sl;?>" id="stampa_code<?php echo $sl;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control position clr editable" name="position<?php echo $sl;?>" id="position<?php echo $sl;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text"class="form-control finish_type clr editable"" name="finish_type<?php echo $sl;?>" id="finish_type<?php echo $sl;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="quantity<?php echo $sl;?>" id="quantity<?php echo $sl;?>" value="<?php echo $quantity;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="base_quantity<?php echo $sl;?>" id="base_quantity<?php echo $sl;?>" value="<?php echo $basequantity;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="um<?php echo $sl;?>" id="um<?php echo $sl;?>" value="<?php echo $um;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="op_no<?php echo $sl;?>" id="op_no<?php echo $sl;?>" value="<?php echo $op_no;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="grade<?php echo $sl;?>" id="grade<?php echo $sl;?> value="<?php echo $grade;?>""/>
                                                            </td>
                                                            <!-- <td>
                                                                <button type="button" id="new_add_row" class="btn btn-success btn-sm">Add</button>
                                                            </td> -->
                                                        </tr>
                                                        <?php
                                                    }//End While
                                                    ?>
                                                    </tbody>


                                                </table>
                                            </div>
                                            
                                        </div>
                                </div>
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
								on a.ELEMENT_SECTION=b.element_section where a.ELEMENT_SECTION<>'SFG'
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
                            echo '<li><a href="#leatherFinishing" data-toggle="tab" >LEATHER FINISHING</a></li>';
                             echo '<li><a href="#sfg" data-toggle="tab" >LAMINATION</a></li>';
                            // echo '<li><a href="#insole" data-toggle="tab" >INSOLE</a></li>';
                            // echo '<li><a href="#stockFit" data-toggle="tab" >STOCK FIT</a></li>';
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

                            <!-- Leather Finishing -->

                            <div role="tabpanel" class="tab-pane fade" id="leatherFinishing">
                                    <div class="container">
                                        <div class="col-sm-12 text-center">
                                           
							            <div class="LEATHER_FINISHING row">
								
								 <?php
                                    $qry = "SELECT 
                                            distinct b.element, f.color 
                                            FROM
                                            tbl_bom b LEFT OUTER JOIN
                                            tbl_BOM_material_color_finishing f
                                            on b.BOM_NO=f.bom_no and b.ELEMENT=f.element
                                            WHERE b.ELEMENT like 'LEATHER-%' AND b.bom_no='$bom_no' 
                                            ORDER BY element, color";
                                    $e_c = odbc_exec ( $conn_db, $qry );
                                    
                                    if (odbc_num_rows ( $e_c ) > 0) {
                                        
                                        while ( odbc_fetch_row ( $e_c ) ) {
                                            $e = odbc_result ( $e_c, "element" );
                                            $color = odbc_result ( $e_c, "color" );
                                            $el = str_replace ( "-", "_", $e );
                                            ?>
                                                                                              
								<div id="<?php echo $e;?>" class="col-md-4 l_box">
									<div class="card color_finishing_box">
										<div class="card-header">
											<h2><?php echo odbc_result($e_c,"element");?></h2>
										</div>
										<div class="card-body">
											<strong>Material :</strong><span class="mat_desc">
    	                		<?php echo ReturnFieldValue("tbl_bom", "bom_no='$bom_no' AND element='$e'", "MATERIALDESC");?>
    	                		</span> <select name="<?php echo $el;?>_color" 
												class="form-control leather-color" id="leather_color">
												<option></option>
								<?php
                                $c = odbc_exec ( $conn_db, "SELECT color FROM [tbl_material_color] " );
                                while ( odbc_fetch_row ( $c ) ) {
                                    echo '<option ' . (odbc_result ( $c, "color" ) == $color ? "selected" : "") . '>' . odbc_result ( $c, "color" ) . '</option>';
                                }
                                ?>
														</select>
											<ul class="leather_color_finishing">
														<?php
			                                                $q = "SELECT 
																cf.*, bcf.bom_no
																FROM tbl_color_finishing cf
																LEFT OUTER JOIN 
																tbl_BOM_material_color_finishing bcf 
																on cf.color_finishing= bcf.color_finishing 
																 AND cf.color=bcf.color AND bcf.bom_no='$bom_no' AND bcf.element='$e'
																 WHERE cf.color='$color'
                                                                                                                ";
                                                            $f = odbc_exec ( $conn_db, $q );
                                                            
                                                            while ( odbc_fetch_row ( $f ) ) {
                                                                
                                                                $color_finishing = odbc_result ( $f, "color_finishing" );
                                                                $b = odbc_result ( $f, "bom_no" );
                                                                echo '<li><input type="checkbox" name="' . $el . '_color_finishing[]"  value="' . $color_finishing . '" ' . ($b != "" ? "checked" : "") . ' />' . $color_finishing . '</li>';
                                                            }
                                                            
                                                            ?> 
                                                                            

                                                                            </ul>


                                                                            <ul>
                                                                                <div class="box-content">
                                                                                    <div id="colorDesc"></div>
                                                                                </div>
                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                        
                                                                                        <?php
                                                        }
                                                    }
                                                    
                                                    ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                </div>
                                 <!--Leather Finishing End -->

                                 <div  role="tabpanel" class="tab-pane fade "  id="SFG">
                                        <div class="widget">
                                            <div class="widget-title">
                                                Stock Fit
                                            </div>
                                            <div>
                                               
                                                <?php
                                                include('admin/connection.php');
                                                $elementSql = "SELECT * FROM tbl_part_material WHERE section='cutting' ORDER BY element";
                                                $rs = odbc_exec($conn_db,$elementSql);
                                                $options = "";
                                                while(odbc_fetch_row($rs)){
                                                    $element = odbc_result($rs,"element");
                                                    $options .= "<option value='$element'>$element</option>";
                                                }
                                                ?>
                                                
                                                
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                    
                                                    <tr style="border:1px solid gray; padding:5px; ">
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:3%;">Sl</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:15%;">Element</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:40%;" colspan="2">Material</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Stampa Code</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Position</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:7%;">Finish Type</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Quantity</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Base Quantity</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:3%;">UM</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">OP No</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Grade</th>
                                                        <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Action</th>
                                                    </tr>
                                                    
                                                    </thead>
                                                    <tbody id="new_row_table">
                                                        <?php
                                                    $sfgSql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY,AA.basequantity ,AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code, AA.op_no, AA.grade
                                                     FROM 
                                                                  (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                          ,a.position, a.finish_type, a.stampa_code, a.op_no, a.grade,a.basequantity
                                                                          FROM tbl_part_material  b   
                                                                          LEFT OUTER JOIN tbl_BOM a 
                                                                          ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
                                                                  ) AA 
                                                    WHERE AA.section ='SFG' and AA.MATERIAL IS NOT NULL ORDER BY AA.CODE";
 
                                             $rsfg = odbc_exec($conn_db, $sfgSql);
                                                    while (odbc_fetch_row($rsfg)) {
                                                        $sl = odbc_result($rsfg, "SL");
                                                        $code = odbc_result($rsfg, "CODE");
                                                        $element = odbc_result($rsfg, "ELEMENT");
                                                        $material = odbc_result($rsfg, "MATERIAL");
                                                        $MATERIALDESC = odbc_result($rsfg, "MATERIALDESC");
                                                        $STARTING_CODE = odbc_result($rsfg, "STARTING_CODE");
                                                        $um = odbc_result($rsfg, "UOM");
                                                        $quantity = round(odbc_result($rsfg, "QUANTITY"), 5);
                                                        $basequantity = round(odbc_result($rsfg, "basequantity"), 5);
                                                        $element_type = odbc_result($rsfg, "ELEMENT_TYPE");
                                                        $position = odbc_result($rsfg, "position");
                                                        $finish_type = odbc_result($rsfg, "finish_type");
                                                        $stampa_code = odbc_result($rsfg, "stampa_code");
                                                        $op_no = odbc_result($rsfg, "op_no");
                                                        $grade = odbc_result($rsfg, "grade");

                                                        if ($element_type == 'COMMON') {
                                                            $bgcolor = "#645383";
                                                        } else {
                                                            $bgcolor = "#3E3e3e";
                                                        }

                                                        $style = '';
                                                        if (strlen(trim($material)) > 0)
                                                            $style = 'style="color:GREEN;"';

                                                            $elementOptions = ""; 
                                                            $rsTemp = odbc_exec($conn_db, "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element");
            
                                                            while (odbc_fetch_row($rsTemp)) {
                                                                $el = odbc_result($rsTemp, "ELEMENT");
                                                                $optCode = odbc_result($rsTemp, "CODE");
                                                                $optSl = odbc_result($rsTemp, "SL");
                                                                $optSection = odbc_result($rsTemp, "SECTION");
                                                                $selected = ($el == $element) ? "selected" : "";
                                                               $elementOptions .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection' $selected>$el</option>";
                                                             //  echo $elementOptions;
                                                            }
                                                            
                                                        
                                                        ?>
                                                        <tr>
                                                            <td>1</td>
                                                            <td class="elementcell">
                                                                <select  class="form-control elementDropdown2">
                                                                    <option value="">-- Select Element --</option>
                                                                    <?php
                                                                    // $elementOptions = ""; 
                                                                    // $rsTemp = odbc_exec($conn_db, "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element");

                                                                    // while (odbc_fetch_row($rsTemp)) {
                                                                    //     $el = odbc_result($rsTemp, "ELEMENT");
                                                                    //     $optCode = odbc_result($rsTemp, "CODE");
                                                                    //     $optSl = odbc_result($rsTemp, "SL");
                                                                    //     $optSection = odbc_result($rsTemp, "SECTION");
                                                                    //     $selected = ($el == $element) ? "selected" : "";
                                                                    //    $elementOptions .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection' $selected>$el</option>";
                                                                    //    echo $elementOptions;
                                                                    // }
                                                                    echo $elementOptions;
                                                                    ?>
                                                                </select>

                                                                <!-- hidden fields that will auto-fill -->
                                                                <input type="hidden" name="element_sl[]" id="element_sl" class="element_sl" value="<?php echo $sl;?>"/>
                                                                <input type="hidden" name="code<?php echo $sl;?>" id="code<?php echo $sl;?>" class="code hidden_input" value="<?php echo $code; ?>"/>
                                                                <input type="hidden" name="section<?php echo $sl;?>" id="section<?php echo $sl;?>"  class="section hidden_input" value="SFG"/>
                                                                <input type="hidden" name="element<?php echo $sl;?>" id="element<?php echo $sl;?>" class="element hidden_input"/ value="<?php echo $element; ?>">
                                                            </td>
                                                            
                                                            <td style="width:12%">
                                                                <input type="text" class="material form-control clr editable" id="material_<?php echo $sl; ?>"" placeholder="Code" name="material<?php echo $sl; ?>"" value="<?php echo $material;?>"/> 
                                                                 
                                                            </td>
                                                            <td>
                                                                <input type="text" class="MATERIALDESC form-control clr editable" name="MATERIALDESC<?php echo $sl; ?>" id="MATERIALDESC_<?php echo $sl; ?>" value="<?php echo $MATERIALDESC;?> "/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control stampa clr editable" name="stampa_code<?php echo $sl;?>" id="stampa_code<?php echo $sl;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control position clr editable" name="position<?php echo $sl;?>" id="position<?php echo $sl;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text"class="form-control finish_type clr editable"" name="finish_type<?php echo $sl;?>" id="finish_type<?php echo $sl;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="quantity<?php echo $sl;?>" id="quantity<?php echo $sl;?>" value="<?php echo $quantity;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="base_quantity<?php echo $sl;?>" id="base_quantity<?php echo $sl;?>" value="<?php echo $basequantity;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="um<?php echo $sl;?>" id="um<?php echo $sl;?>" value="<?php echo $um;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="op_no<?php echo $sl;?>" id="op_no<?php echo $sl;?>" value="<?php echo $op_no;?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="grade<?php echo $sl;?>" id="grade<?php echo $sl;?> value="<?php echo $grade;?>""/>
                                                            </td>
                                                            <!-- <td>
                                                                <button type="button" id="new_add_row" class="btn btn-success btn-sm">Add</button>
                                                            </td> -->
                                                        </tr>
                                                        <?php
                                                    }//End While
                                                    ?>
                                                    </tbody>

                                                </table>
                                            </div>
                                            
                                        </div>
                                </div>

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
                                <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>


                                <script>

                                      //  $('body').on('l', '.requre_element', function () {

                                       // if ($(this).is(':checked')) {
                                        // $(document).ready(function () {

                                        //     alert ("Test Data");
                                        // });
                                     // $(document).ready(function(){
                                        $("body").on("click", "#new_add_row", function(){
                                            alert("working?");
                                                    var rowCount = $("#new_row_table tr").length + 1; // auto increment SL
                                                    var new_row = `
                                                        <tr>
                                                            <td>${rowCount}</td>
                                                            <td>
                                                                <select><?php echo $options; ?></select>
                                                            </td>
                                                            <td><input type="text" class="material form-control clr editable" name="material[]"/></td>
                                                            <td><input type="text" class="material_desc form-control clr editable" name="material_desc[]"/></td>
                                                            <td><input type="text" class="form-control stampa clr editable" name="stampa[]"/></td>
                                                            <td><input type="text" class="form-control position clr editable" name="position[]"/></td>
                                                            <td><input type="text" class="form-control finish_type clr editable" name="finish_type[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="quantity[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="base_quantity[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="uom[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="op_no[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="grade[]"/></td>
                                                            <td><button type="button" class="btn btn-danger btn-sm remove_row">Remove</button></td>
                                                        </tr>`;
                                                    
                                                    $("#new_row_table").append(new_row);
                                                });

                                                $("body").on("click", ".remove_row", function(){
                                                    $(this).closest("tr").remove();
                                                });
                                    //  })


                                        $("body").on("change",".leather-color",function(){
                                        var color=$(this).val();
                                        alert(color);
                                        var divid=$(this).closest('.l_box').attr("id");
                                        div_id=divid.replace("-", "_");
                                        $(this).attr("name",div_id+"_color");
                                        $.ajax({
                                                url:"techsheet/color_finishing_setup.php",
                                                data:{token:"color_finishing_li", color:color},
                                                beforeSend:function(){
                                                    $("#"+divid).find(".leather_color_finishing").find("li").remove();
                                                    },
                                                success:function(data){
                                                    $("#"+divid).find(".leather_color_finishing").append(data);
                                                            $("#"+divid).find("li").each(function(i) {
                                                                $(this).find('input').attr('name', div_id+'_color_finishing[]');
                                                                });

                                                    
                                                    }
                                            })
                                        })
                                        var text= $(this).closest('tr').find('span:contains(LEATHER-)').text().trim();
                                        console.log("text is : " + text);
                                        if(text !=""){
                                            leather_finishing_form_add(text);
                                        }
                                        else{
                                            leather_finishing_form_remove(text);
                                        }



                                        function leather_finishing_form_add(element){
                                        var data=$("#leather-color-finishing-form").html();

                                        var form='<div id='+element+' class="col-md-4 l_box">'
                                                + '<div class="box color_finishing_box">'
                                                +'	<div class="box-header">'
                                                +' <h2>'
                                                + element	
                                                +'	</h2></div>'
                                                +'	<div class="box-content">'
                                                +'<strong>Material :</strong><span class="mat_code"></span><span class="mat_desc"></span>'
                                                + data	
                                                +'	</div>'
                                                +'	</div>'
                                                +'</div>';

                                        $(".LEATHER_FINISHING").append(form);


                                        }

                                         function leather_finishing_form_remove(element){
                                         $(".LEATHER_FINISHING").find("#"+element).remove();
                                         }

                                        


                                        $(".requre_element").each(function () {
                                        if ($(this).is(':checked')) {

                                            $(this).closest('tr').find('td').css('background-color', '#A8A8A8');
                                            $(this).closest('tr').find('.material').attr('required', 'required');
                                            $(this).closest('tr').find('.MATERIALDESC').attr('required', 'required');


                                            $(this).closest('tr').next('tr').find('td').css('background-color', '#A8A8A8');
                                            $(this).closest('tr').next('tr').find('.material').attr('required', 'required');
                                            $(this).closest('tr').next('tr').find('.MATERIALDESC').attr('required', 'required');

                                        } else {
                                            $(this).closest('tr').find('td').css('background-color', '#FFFFFF');
                                            $(this).closest('tr').find('.ele').css('background-color', '#CDCDCD');

                                            $(this).closest('tr').find('.material').removeAttr('required');
                                            $(this).closest('tr').find('.MATERIALDESC').removeAttr('required');
                                            $(this).closest('tr').find('input[type=text]').val('').attr('disabled',true);


                                            $(this).closest('tr').next('tr').find('td').css('background-color', '#FFFFFF');
                                            $(this).closest('tr').next('tr').find('.ele').css('background-color', '#CDCDCD');

                                            $(this).closest('tr').next('tr').find('.material').removeAttr('required');
                                            $(this).closest('tr').next('tr').find('.MATERIALDESC').removeAttr('required');
                                            $(this).closest('tr').next('tr').find('input[type=text]').val('').attr('disabled',true);
                                            
                                        }
                                        });
                                   // });

                                        
                                    </script>
                                <?php
                            }
/* BOM EDIT FORM END */
