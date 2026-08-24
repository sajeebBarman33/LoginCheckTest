<?php
if (isset($_POST['token']) && $_POST['token'] == "bom_search_form_submit") {

    require_once('../admin/auth.php');

    require('../admin/connection.php');
    require('../include/function_common.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    echo $SESS_AREA = trim($_SESSION["SESS_AREA"]);
    
    $condition = '';



    if (isset($_POST['chk_last']) && $_POST['chk_last'] == 'chk_last') {
        $LAST = $_POST['last'];
        $condition.=" AND  b.LAST='$LAST' ";
    }


    if (isset($_POST['chk_article']) && $_POST['chk_article'] == 'chk_article') {
        $PART_NO = $_POST['apex_sales_part'];

        $condition.=" AND  b.APEX_SALES_PART='$PART_NO' ";
    }


    if (isset($_POST['chk_upper_leather']) && $_POST['chk_upper_leather'] == 'chk_upper_leather') {
        $upper_leather = $_POST['upper_leather'];
        $condition.=" AND b.element like 'leather%' AND material like '%$upper_leather%' ";
    }

    if (isset($_POST['chk_upper_lining']) && $_POST['chk_upper_lining'] == 'chk_upper_lining') {
        $lining = $_POST['lining'];
        $condition.=" AND b.element like 'lining%' AND material like '%$lining%' ";
    }

    if (isset($_POST['chk_socks']) && $_POST['chk_socks'] == 'chk_socks') {
        $lining = $_POST['lining'];
        $condition.=" AND b.element like '%socks%' AND material like '%$socks%' ";
    }

    if (isset($_POST['chk_bom']) && $_POST['chk_bom'] == 'chk_bom') {
        $BOM_NO = $_POST['BOM_NO'];
        $condition.=" AND b.BOM_NO ='$BOM_NO' ";
    }

if (isset($_POST['chk_srf']) && $_POST['chk_srf'] == 'chk_srf') {
        $sample_order_no = $_POST['sample_order_no'];
        $condition.=" AND s.sample_order_no ='$sample_order_no' ";
    }

     if (isset($_POST['chk_material']) && $_POST['chk_material'] == 'chk_material') {
        $material = $_POST['material'];
        $condition.=" AND material like '%$material%' ";
    }

    $columns = '';
    $query = " select  element from [tbl_BOM] b left outer join tbl_sample_info s on (b.BOM_NO=s.BOM_no and s.release_status='complete') where b.sl<>'' $condition AND (element like '%upp%' OR element like '%lini%' OR element like '%sock%' OR element like '%lea%') GROUP BY element order by element;";

   $query = " select  element from [tbl_BOM] b left outer join tbl_sample_info s on (b.BOM_NO=s.BOM_no and s.release_status='complete') where b.sl<>'' and b.element<>'LAST' $condition  GROUP BY element order by element;";
    $rs = odbc_exec($conn_db, $query);
    while (odbc_fetch_row($rs)) {
        $val = odbc_result($rs, 'element');
        $columns.= "[" . $val . "],";
    }

    $columns = rtrim($columns, ",");

   $sql = "SELECT BOM_NO,sample_order_no, cust_name, LAST,APEX_SALES_PART,bom_group,sock_knife_no, $columns  
	  from (
	  SELECT b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, 
      case when isnull(b.stampa_code,'')='' then b.MATERIAL else (b.MATERIAL+ ' [Stampa code:'+ b.stampa_code+']') end MATERIAL ,
      b.bom_group, m.sock_knife_no,s.sample_order_no, s.cust_name from 
			  tbl_BOM b left outer join tbl_bom_master m on b.bom_no=m.bom_no 
              left outer join tbl_sample_info s on (b.BOM_NO=s.BOM_no and s.release_status='complete')
			  WHERE b.SL<>'' AND (b.pno<>2 or b.pno is null) $condition
			 GROUP BY b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, b.stampa_code,b.bom_group, m.sock_knife_no, s.sample_order_no,s.cust_name
			 
	) as X
	PIVOT (
	max(MATERIAL)
    for ELEMENT in ($columns)
	) as PVT GROUP BY BOM_NO,LAST,APEX_SALES_PART,bom_group,sock_knife_no, sample_order_no, cust_name, $columns;
	";


    $rss = odbc_exec($conn_db, $sql);
    $rs2 = odbc_exec($conn_db, $sql);
    $count = odbc_num_rows($rs2);
    if ($count < 1) {
        echo '<div class="alert alert-warning">Sorry, does not match any data...</div>';
        exit;
    }

    $fields = odbc_num_fields($rss);
    ?>
    Export : <a href="#" class="btn"  title="Export ot Excel" onclick="tableToExcel('datatable-2', 'BOM List')"><i class="fa fa-file-excel-o  "></i> </a>
    <?php
    echo '<div class="table-responsive"><table class="table table-condensed table-hover table-heading table-datatable" id="datatable-2">
				<thead>
					<tr>';
    echo '<th colspan=3>Select</th>';

    for ($x = 1; $x <= $fields; $x++) {

        echo '<th>' . odbc_field_name($rss, $x) . '</th>';
    }
    echo '		</tr>
				</thead>
				<tbody>';
    $rid = 1;
    while (odbc_fetch_row($rss)) {
        $rid++;
        echo '<tr class="r_row"  id="' . $rid . '">';
        $bom=odbc_result($rss, 'BOM_NO');
        
         $om_ts_status=  ReturnFieldValue("tbl_om_data b,  [view_im_order_with_sample]  a", " a.order_id=b.order_id  and b.technical_sheet_status in('Delivered to Floor','Delivered to Floor with Revision') and  a.BOM_no='$bom' ", "b.technical_sheet_status");
         //if(SeekRecord("[view_im_order_with_sample] "," spec_status not in( order_id not in(select order_id from tbl_om_data where technical_sheet_status in('Delivered to Floor','Delivered to Floor with Revision') and  BOM_no='$bom'")==false && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){

		if(SeekRecord("[view_im_order_with_sample] "," BOM_no='$bom'")==true && SeekRecord("[view_im_order_with_sample] "," spec_status not in(2,6) and  BOM_no='$bom'")==false && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){
		//if($om_ts_status=="Delivered to Floor"){
             echo '
			<td class="alert alert-success"> Delivered to Floor</td>
			<td><a target="_BLANK" class="btn" href="techsheet.php?m=bom_print&bom_no=' . odbc_result($rss, 'BOM_NO') . '"><i class="fa fa-print"></i></a></td>
			<td><a target="_BLANK" class="btn" href="write_excel_bom.php?bom_no=' . odbc_result ( $rss, 'BOM_NO' ) . '"><i class="fa fa-file-excel-o"></i></a></td>
			';  
        }   else{
			
			 echo '
			<td><a target="_BLANK" class="btn" href="techsheet.php?m=bom_print&bom_no=' . odbc_result($rss, 'BOM_NO') . '"><i class="fa fa-print"></i></a></td>
			<td><a target="_BLANK" class="btn" href="write_excel_bom.php?bom_no=' . odbc_result ( $rss, 'BOM_NO' ) . '"><i class="fa fa-file-excel-o"></i></a></td>
			<td><FORM method="POST" action="techsheet.php">
				<input type="hidden" name="BOM_ID" value="' . odbc_result($rss, 'BOM_NO') . '">
				<input type="hidden" name="sql" value="BOM_EDIT">
				<button class="btn" type="submit">Edit</button> 	
			</form>
			</td>
			';
        /* 
        if(((strtoupper(odbc_result($rss,'bom_group'))=='GROUP 1') ||(strtoupper(odbc_result($rss,'bom_group'))=='GROUP 2'))&& (($SESS_AREA=='OM')|| ($SESS_AREA=='MRP User'))){
             echo '
			<td><a target="_BLANK" class="btn" href="techsheet.php?m=bom_print&bom_no=' . odbc_result($rss, 'BOM_NO') . '"><i class="fa fa-print"></i></a></td>
			<td><FORM method="POST" action="techsheet.php">
				<input type="hidden" name="BOM_ID" value="' . odbc_result($rss, 'BOM_NO') . '">
				<input type="hidden" name="sql" value="BOM_EDIT">
				<button class="btn" type="submit">Edit</button> 	
			</form>
			</td>
			';  
        }elseif(($SESS_AREA=='PD')){
          echo '
			<td><a target="_BLANK" class="btn" href="techsheet.php?m=bom_print&bom_no=' . odbc_result($rss, 'BOM_NO') . '"><i class="fa fa-print"></i></a></td>
			<td><FORM method="POST" action="techsheet.php">
				<input type="hidden" name="BOM_ID" value="' . odbc_result($rss, 'BOM_NO') . '">
				<input type="hidden" name="sql" value="BOM_EDIT">
				<button class="btn" type="submit">Edit</button> 	
			</form>
			</td>
			';  
        }else
			if( $SESS_AREA=='ALL'){
            echo '
			<td><a target="_BLANK" class="btn" href="techsheet.php?m=bom_print&bom_no=' . odbc_result($rss, 'BOM_NO') . '"><i class="fa fa-print"></i></a></td>
			<td><FORM method="POST" action="techsheet.php">
				<input type="hidden" name="BOM_ID" value="' . odbc_result($rss, 'BOM_NO') . '">
				<input type="hidden" name="sql" value="BOM_EDIT">
				<button class="btn" type="submit">Edit</button> 	
			</form>
			</td>
			';
        }else{
             echo '
			<td><a target="_BLANK" class="btn" href="techsheet.php?m=bom_print&bom_no=' . odbc_result($rss, 'BOM_NO') . '"><i class="fa fa-print"></i></a></td>
			<td><span class="label label-warning">'.odbc_result($rss,'bom_group').'</span></td>';
            
        } */

		}
        /* echo '<td><input type="radio" class="rdo_bom_no" id="'.$rid.'" name="rdo_bom_no" value="'. odbc_result($rss,'BOM_NO'). '"/>
          <input type="hidden" name="APEX_SALES_PART" id="APEX_SALES_PART'.$rid.'" value="'. odbc_result($rss,'APEX_SALES_PART'). '"/>
          </td>'; */
        for ($x = 1; $x <= $fields; $x++) {

            echo '<td nowrap>' . odbc_result($rss, $x) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';

    exit;
}

?>

<STYLE>
    .qty{
        width:47px;
    }

    .label-my{
        background-color:#5985A8;
    }

    .qty_pa{
        width:45px;
    }

    .Assqty td {
        padding:2px;
    }

    #customer_tbl td {
        padding:7px;
    }
    .basic td{
        padding-right:3px;
        padding-top:-2px;
    }


    .section {
        height: 400px;
        padding-left:5px;
        width:100%;
        //overflow: scroll;
        overflow:hidden;
        overflow-y:auto;
        text-align:left;
        border-radius: 10px;
        border:2px;
        border-style: solid;
        border-color: #CDCDCD;
    }

    .section::-webkit-scrollbar{
        width:10px;
        background-color: #CDCDCD;

    }


    .section::-webkit-scrollbar-track {
        -webkit-box-show: inset 0 0 6px rgba(0,0,0,0.3);
        border-radius: 10px;
        background-color: #ededed;
    }
    .section::-webkit-scrollbar-thumb {
        border-radius: 8px;
        -webkit-box-show: inset 0 0 6px rgba(0,0,0,0.5);
        background-color: #5985A8;

    } 

    .vcenter {
        display: inline-block;
        vertical-align: middle;
        float: none;
    }

    /* for modal */

    body .modal {
        width: 100%; /* desired relative width */
        left: 1px; /* (100%-width)/2 */
        /* place center */
        margin-left:auto;
        margin-right:auto; 
    }

    pre {
        width: 100%;
        height: 400px;
        overflow: scroll;
    }


    .my-border{
        -moz-box-shadow: 0 0 2px black;
        -webkit-box-shadow: 0 0 2px black;
        box-shadow: 0 0 2px black;
        margin-bottom:3px;
        padding-bottom:0px;
    }
</style>


<?php

function parent_ts_prepare() {
    ?>

    <div id="bom_search_form" style="display:none">

        <div class="row-fluid">

            <div class="col-sm-12" style=" vertical-align: middle;">

                <div class="widget">
                    <form id="structure_search_form_submit">

                        <input type="hidden" name="token" value="structure_search_form_submit">

                        <div class="padded">

                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label > ARTICLE</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-5">
                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
                                            <?php
                                            include('admin/connection.php');

                                            $sql = "SELECT * FROM [tbl_article_last] order by apex_sales_part";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");

                                                echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">	
                                        <select name="str_revision" class="populate form-control pull-right" id="str_revision" >
                                        </select>
                                    </div>
                                </div>					  
                            </div>

                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label >LAST</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <input type="text" name="str_last" class="populate form-control pull-right" id="str_last" />

                                    </div>
                                </div>					  
                            </div>


                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <input name="upper_leather" class="populate form-control pull-right" id="upper_leather" />
                                    </div>
                                </div>					  
                            </div>

                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_upper_lining" value="chk_upper_lining"/> LINING</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <input name="lining" class="populate form-control pull-right" id="lining" />
                                    </div>
                                </div>					  
                            </div>

                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_socks" value="chk_socks"/> SOCKS</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <input name="socks" class="populate form-control pull-right" id="socks" />
                                    </div>
                                </div>					  
                            </div>


                        </div>

                    </form>	
                </div>

            </div>

        </div>

    </div>

    <form method="POST" action="techsheet.php" class="form-horizontal" enctype="multipart/form-data" role="form" name="tech_sheet_form"  autocomplete="off"  >
        <div class="sidebar">
            <ul>				
                <li  style="text-align:center;">
                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                </li>
                <li  style="text-align:center;">
                    <a title="Search Structure"><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i>  </a> </span>
                </li>

                <li  style="text-align:center;">
                    <a><button class='btn btn-link'><i class="fa fa-save fa-2x text-center"></i></button></a>
                </li>

                <li  style="text-align:center;">
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
                <li style="text-align:center;">
                    <a class="mdl_material_add" title="Add New MDL Code"><i class="fa fa-plus fa-2x"></i></a>
                </li>

                <div id="load" class="table-responsive"></div>
            </ul>
        </div>

        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                       <h4>BOM ENTRY FORM</h4>
                </div>

                <input type="hidden" name="sql" value="parent_ts_prepare_submit">
                <input type="hidden" name="action" value="Save">
                <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                <div class="widget">
                  

                    <div class="padded">

                        <span id="load"></span>
                        <div role="tabpanel">
                            <ul class="nav nav-tabs" role="tablist">
                            <li ><a href="#basic" data-toggle="tab" class="in active">BASIC</a></li>


                                <?php
                                $sql = "SELECT a.SECTION ,b.code
                                            FROM  dbo.tbl_part_material a left join  tbl_element_section b on a.SECTION=b.element_section
                                            Where a.Section<>'SFG'
                                            group by a.SECTION,b.code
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
                                        $cls = "";
                                    }
                                    $section = trim(odbc_result($rs, "SECTION"));

                                    echo '<li ' . $cls . '><a href="#' . mb_strtoupper($section) . '" data-toggle="tab" >' . mb_strtoupper($section) . '</a></li>';
                                    $section_array[] = mb_strtoupper($section);
                                }
                                ?>
                                <li ><a href="#SFG" data-toggle="tab" >LAMINATION</a></li>
                                <li ><a href="#LEATHERFINISHING" data-toggle="tab" >LEATHER FINISHING</a></li>
                                <li ><a href="#IMAGE" data-toggle="tab" >IMAGE</a></li>
                             <!--   <li class="pull-right"> <div ><input type="checkbox" name="create_copy"> CREATE COPY</div></li>
                             -->


                            </ul>

                            <div class="tab-content">

                            <div role="tabpanel" class="tab-pane fade in active " id="basic">
                                    <div class="widget">
                                        
                                        <div class="padded">
                                        <div class="row">
                            <div class="col-sm-12 text-center">
                                <strong>ARTICLE : </strong>
                                <input type="text" id="hidden_article" name="hidden_article" required="required" class="input-medium" />
                                <strong>OLD APEX ARTICLE : </strong>
                                <input type="text" id="old_apex_article" name="old_apex_article" class="input-small" disabled/>

                                <strong>LAST : </strong>
                                <input type="text" id="hidden_last" name="hidden_last" class="input-small" />
                                <strong>REVISION : </strong>
                                <input type="text" id="hidden_revision" class="qty" name="hidden_revision" value="" />
                                <strong>ALTERNATIVE :</strong>
                                <input type="text" id="hidden_alternation" class="qty" name="hidden_alternation" value=""/>

                                <hr>
                            </div>

                            <div class="col-sm-8 col-sm-offset-2">
                                <table class="table table-bordered" >
                                    <tr>
                                        <td class="text-right"><strong class="pull-right">GROUP :</strong></td>
                                        <td>
                                         <select  id="bom_group" name="bom_group" class="input-small">
                                            <option value=""></option>
                                            <option value="GROUP 1">GROUP 1</option>
                                            <option value="GROUP 2">GROUP 2</option>
                                            <option value="GROUP 3">GROUP 3</option>
                                        </select>
                                </td>
                                    
                                        <td class="text-right"><strong class="pull-right">KNIFE NO:</strong></td>
                                        <td>  <input type="text" name="sock_knife_no" class="input-small" /></td>
                                   
                                        <td class="text-right"><strong class="pull-right">PD :</strong></td>
                                        <td>
                                          <select  id="pd" name="pd" class="input-small">
                                            <option value=""></option>
                                            <option value="APEX" <?php if(trim($_SESSION['SESS_AREA'])=='PD') echo 'SELECTED';?>>APEX</option>
                                            <option value="ILD" <?php if(trim($_SESSION['SESS_AREA'])!='ILD') echo 'SELECTED';?>>ILD</option>
                                        </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td  class="text-right" rowspan="2"><strong class="pull-right">STATUS : </strong></td>
                                        <td>
                                            <select name="status_of_bom" id="status">
                                                <option value="Complete">Complete</option>
                                                <option value="Partially Complete">Partially Complete</option>
                                            </select>
                                        </td>
                                        <td class="text-right"><strong class="pull-right">MOULD NUMBER:</strong></td>
                                        <td>  <input type="text" name="mould_number" class="input-small" /></td>
                                   
                                    </tr>
                                    <tr>
                                        
                                        <td  colspan="5"><input type="text" name="status_comment" id="status_comment" placeholder="Comment for Status Partially complete " class="input-big form-control ">  </td>
                                    </tr>

                                    <!--MouldedFiller-->
                                    <tr >
                                                    <td  style="text-align:right;"><strong>
                                                        MOULDED FILLER KNIFE:
                                                    </strong>
                                                    </td>
                                                    
                                                    <td  colspan="5">  <input type="text" name="filler_knife" id="filler_knife" class="input-big form-control">                            
                                                    </td>
                                                </tr>

                                                <tr >
                                                    <td  style="text-align:right;"><strong>
                                                       MOULDED FILLER MOLD
                                                    </strong>
                                                    </td>
                                                   
                                                    <td  colspan="5"> <input type="text" name="filler_mold" id="filler_mold" class="input-big form-control">                            
                                                    </td>
                                                </tr>

                                                <tr >
                                                    <td  style="text-align:right;"><strong>
                                                        SIZE RANGE
                                                    </strong>
                                                    </td>
                                                   
                                                    <td  colspan="5"> <input type="text" name="size_range" id="size_range" class="input-big form-control">                            
                                                    </td>
                                                </tr>

                                                <!--end-->


                                   <tr>
                                        <td  class="text-right"><strong class="pull-right">Note :</strong></td>
                                        <td colspan="5"> <textarea id="note" rows="5" name="note" class="form-control" placeholder="Note"></textarea>
                                         </td>
                                    </tr>
                                </table>
                                
                               
                            
                            
                           
                                <br>    
                                      
                                          
                            </div>
                           
                        </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- for dynamic tab sheet-->
                                <?php
                                $j = 0;
                                foreach ($section_array as $key => $sec) {
                                    $j++;
                                    $act = '';
                                    if ($j == 1) {
                                        $act = "in active";
                                         $act = "";
                                    }
                                    ?>
                                    <div role="tabpanel" class="tab-pane fade <?php echo $act; ?> " id="<?php echo $sec; ?>">

                                        <table class="table table-condensed table-hover">
                                            <?php
                                            $sql = "SELECT * FROM tbl_part_material WHERE section='$sec' order by element_type desc, code asc";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }
                                            $section_array = array();
                                            $total = odbc_num_rows($rs);
                                            ?>

                                            <!--                                            
                                            <div class="row my-border">
                                                <div class="col-xs-1 col-sm-1 " style=" text-align:center">
                                                    <label>Total:<?php echo $total; ?> '</label>
                                                </div>
                                                <div class="col-sm-2 " style="text-align:center">
                                                    <label>Element</label>
                                                </div>
                                                <div class="col-sm-6 " style="text-align:center">
                                                    <label>Material</label>
                                                </div>
                                                <div class="col-sm-1">
                                                    <label>Quantity</label>
                                                </div>
                                                <div class="col-sm-1 ">
                                                    <label>UM</label>
                                                </div>
                                            </div>
                                            <div class="row-fluid section">-->
                                            <thead>
                                                <tr style="border:1px solid gray; padding:5px;  ">
                                                <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;"></th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Sl</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center; ">Element</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center; " colspan="2">Material</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Stampa Code</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Position</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Finish Type</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Quantity</th>
                                                    <!-- <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Base Quantity</th> -->
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">UM</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">OP NO</th>
                                                    <th class="text-center"style="border:1px solid gray; padding:3px; text-align: center;">Grade</th>
                                                </tr>
                                            </thead>
                                            <tbody style="padding:5px;">

                                                <?php
                                                while (odbc_fetch_row($rs)) {
                                                    $sl = odbc_result($rs, "sl");
                                                    $code = odbc_result($rs, "code");
                                                    $element = odbc_result($rs, "element");
                                                    $element_type = odbc_result($rs, "element_type");
                                                    $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
                                                    if ($element_type != 'COMMON') {
                                                        $bgcolor = "#3E3e3e";
                                                    } else {
                                                        $bgcolor = "#645383";
                                                    }
                                                    ?>
                                                    <tr style="border:1px solid gray; padding:5px; ">
                                                    <td style="background-color:#CDCDCD;">
                                                   
                                                                <input type="checkbox" class="requre_element checkbox" name="part_check[]" value="<?php echo $sl; ?>" />
                                                        </td>
                                                        <td style="background-color:#CDCDCD;">
                                                            <span id="arrow_<?php echo $code; ?>"><?php echo $code; ?>
                                                                <input type="hidden" name="element_sl[]" value="<?php echo $sl; ?>" />
                                                        </td>
                                                        <td style="background-color:#CDCDCD;">
                                                            <input type="hidden" name="code<?php echo $sl; ?>" value="<?php echo $code; ?>" />
                                                            <input type="hidden" name="section<?php echo $sl; ?>" value="<?php echo $sec; ?>" />
                                                            <input type="hidden" name="element<?php echo $sl; ?>" value="<?php echo $element; ?>" />
                                                            <input type="hidden" class="hidden_code" id="startingcode_<?php echo $sl; ?>" value="<?php echo $STARTING_CODE; ?>"/>
                                                            <span><?php echo $element; ?></span>
                                                        </td>
                                                        <td>
                                                            <input type="text"  class="material form-control clr" id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" />
                                                        </td>
                                                        <td>
                                                            <input type="text" class=" MATERIALDESC form-control clr" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>" />
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control stampa_code clr" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control position clr" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control finish_type clr" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>"/>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control input-mini clr" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" onkeypress="return isNumberKey(event)" />
                                                        </td>
                                                        <!-- <td> -->
                                                            <input type="hidden" class="form-control input-mini clr" name="basequantity<?php echo $sl; ?>"  id="basequantity<?php echo $sl; ?>" onkeypress="return isNumberKey(event)" />
                                                        <!-- </td> -->
                                                        <td>
                                                            <input type="text" class="form-control input-mini clr"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  />
                                                        </td>

                                                        <td>
                                                            <input type="text" class="form-control input-mini op_no clr"  name="op_no<?php echo $sl; ?>"  id="op_no<?php echo $sl; ?>"  />
                                                        </td>

                                                        <td>
                                                            <input type="text" class="form-control input-mini grade clr"  name="grade<?php echo $sl; ?>"  id="grade<?php echo $sl; ?>"  />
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

                                <div role="tabpanel" class="tab-pane fade" id="SFG">
                                    <div class="conatiner">
                                        <div class="widget">
                                            <div class="widget-title">
                                            LAMINATION
                                            </div>
                                            <div>
                                               
                                                <?php
                                                include('admin/connection.php');
                                                $elementSql = "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element";
                                                $rs = odbc_exec($conn_db,$elementSql);
                                                $options = "";
                                                while(odbc_fetch_row($rs)) {
                                                    $element = odbc_result($rs, "ELEMENT");
                                                    $sl = odbc_result($rs, "SL");
                                                    $code = odbc_result($rs, "CODE");
                                                    $section = odbc_result($rs, "SECTION");
                                                
                                                    // Store multiple values in data attributes for JS
                                                    $options .= "<option value='$element' data-code='$code' data-sl='$sl' data-section='$section'>$element</option>";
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
                                                        <tr>
                                                            <td>1</td>
                                                            <td class="elementcell">
                                                                <select id="elementDropdown" class="form-control elementDropdown">
                                                                    <option value="">-- Select Element --</option>
                                                                    <?php echo $options; ?>
                                                                </select>

                                                                <!-- hidden fields that will auto-fill -->
                                                                <input type="hidden" name="element_sl[]" id="element_sl" class="element_sl" />
                                                                <input type="hidden" name="code" id="code" class="code hidden_input" />
                                                                <input type="hidden" name="section" id="section"  class="section hidden_input" value="SFG"/>
                                                                <input type="hidden" name="element" id="element" class="element hidden_input"/>
                                                            </td>
                                                            
                                                            <td style="width:12%">
                                                                <input type="text" class="material form-control clr editable" name="material" id="material_"/> 
                                                                 
                                                            </td>
                                                            <td>
                                                                <input type="text" class="MATERIALDESC form-control clr editable" name="MATERIALDESC" id="MATERIALDESC_"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control stampa clr editable" name="stampa" id="stampa"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control position clr editable" name="position" id="position"/>
                                                            </td>
                                                            <td>
                                                                <input type="text"class="form-control finish_type clr editable"" name="finish_type" id="finish_type"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="quantity" id="quantity"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="base_quantity" id="base_quantity"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="um" id="um"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="op_no" id="op_no"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="grade" id="grade"/>
                                                            </td>
                                                            <td>
                                                                <button type="button" id="new_add_row" class="btn btn-success btn-sm">Add</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                            </div>
                                            
                                        </div>
                                    </div>
                                            </div>
                                
                                <div role="tabpanel" class="tab-pane fade" id="LEATHERFINISHING">
                                    <div class="conatiner">
                                        <div class="col-sm-12 text-center">
                                            LEATHER FINISHING
                                        </div>
                                        
							         <div class="LEATHER_FINISHING row">
                                        
                                    </div>

                                    <!-- for dynamic tab sheet-->

                                </div>

                                <div id="leather-color-finishing-form" style="display: none">

                                    <select  name="leather-color" class="form-control leather-color">
                                        <option></option>
                                        <?php
                                        include('admin/connection.php');
                                        $c = odbc_exec ( $conn_db, "SELECT color FROM [tbl_material_color]" );
                                        while ( odbc_fetch_row ( $c ) ) {
                                            echo '<option>' . odbc_result ( $c, "color" ) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <ul class="leather_color_finishing">

                                    </ul>
				                </div>
                                    </div>





                                <div role="tabpanel" class="tab-pane fade '.$act.' " id="IMAGE">
                                    <div class="widget">
                                        <div class="widget-title">
                                            Upload Image
                                        </div>
                                        <div class="padded">
                                            <h3>Shoe :</h3><input type='file' name="shoe_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, 'shoe_img');" />
                                            <img id="shoe_img"  class="img-thumbnail img-responsive " width="300px;"  />
                                            <h3>Label :</h3><input type='file' name="lebel_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, 'lebel_img');" />
                                            <img id="lebel_img"  class="img-thumbnail img-responsive "  width="300px;" />
                                            <h3>Socks :</h3><input type='file' name="socks_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, 'socks_img');" />
                                            <img id="socks_img"  class="img-thumbnail img-responsive "  width="300px;"  />
                                            <h3>Out-sole :</h3><input type='file' name="outsole_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, 'outsole_img');" />
                                            <img id="outsole_img"  class="img-thumbnail img-responsive "  width="300px;" />
                                            <h3>Pictogram Info :</h3><input type='file' name="Pictogram_img"  accept="image/x-png, image/gif, image/jpeg" onchange="IMGreadURL(this, 'Pictogram_img');" />
                                            <img id="Pictogram_img" class="img-thumbnail img-responsive " width="300px;"  />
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

    <script>
$('body').on('change', '.requre_element', function () {
alert("hoy ki?");
if ($(this).is(':checked')) {

    $(this).closest('tr').find('td').css('background-color', '#A8A8A8');
    $(this).closest('tr').find('.material').attr('required', 'required');
    $(this).closest('tr').find('.MATERIALDESC').attr('required', 'required');
    $(this).closest('tr').find('input[type=text]').attr('disabled',false);


    var text= $(this).closest('tr').find('span:contains(LEATHER-)').text().trim();
    console.log("text is : " + text);
    if(text !=""){
        leather_finishing_form_add(text);
    }


    // $(this).closest('tr').next('tr').find('td').css('background-color', '#A8A8A8');
    // $(this).closest('tr').next('tr').find('.material').attr('required', 'required');
    // $(this).closest('tr').next('tr').find('.MATERIALDESC').attr('required', 'required');

    // $(this).closest('tr').next('tr').find('input[type=text]').attr('disabled',false);


    

} else {
    $(this).closest('tr').find('td').css('background-color', '#FFFFFF');
    $(this).closest('tr').find('.ele').css('background-color', '#CDCDCD');

    $(this).closest('tr').find('.material').removeAttr('required');
    $(this).closest('tr').find('.MATERIALDESC').removeAttr('required');
    $(this).closest('tr').find('input[type=text]').val('').attr('disabled',true);

    var text= $(this).closest('tr').find('span:contains(LEATHER-)').text().trim();
    if(text!=""){
        leather_finishing_form_remove(text);
    }

    // $(this).closest('tr').next('tr').find('td').css('background-color', '#FFFFFF');
    // $(this).closest('tr').next('tr').find('.ele').css('background-color', '#CDCDCD');

    // $(this).closest('tr').next('tr').find('.material').removeAttr('required');
    // $(this).closest('tr').next('tr').find('.MATERIALDESC').removeAttr('required');
    // $(this).closest('tr').next('tr').find('input[type=text]').val('').attr('disabled',true);


}
});



$("body").on("change",".leather-color",function(){
var color=$(this).val();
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


$("body").on("click", "#new_add_row", function(){
                                                    alert("working of techsheet page");
                                                    var rowCount = $("#new_row_table tr").length + 1; // auto increment SL
                                                    var new_row = `
                                                        <tr>
                                                            <td>${rowCount}</td>
                                                            <td class="elementcell">
                                                                <select class="form-control elementDropdown">
                                                                    <option value="">-- Select Element --</option>
                                                                    <?php echo $options; ?>
                                                                </select>

                                                                <!-- hidden fields that will auto-fill -->
                                                                <input type="hidden" name="element_sl[]" class="element_sl " />
                                                                <input type="hidden" name="code[]" class="code hidden_input" />
                                                                <input type="hidden" name="section[]" class="section hidden_input" />
                                                                <input type="hidden" name="element[]" class="element hidden_input" />
                                                            </td>
                                                            <td><input type="text" class="material form-control clr editable" name="material[]"/></td>
                                                            <td><input type="text" class="MATERIALDESC form-control clr editable" name="MATERIALDESC[]"/></td>
                                                            <td><input type="text" class="form-control stampa clr editable" name="stampa[]"/></td>
                                                            <td><input type="text" class="form-control position clr editable" name="position[]"/></td>
                                                            <td><input type="text" class="form-control finish_type clr editable" name="finish_type[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="quantity[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="base_quantity[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="um[]" id="um"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="op_no[]"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="grade[]"/></td>
                                                            <td><button type="button" class="btn btn-danger btn-sm remove_row">Remove</button></td>
                                                        </tr>`;
                                                    
                                                    $("#new_row_table").append(new_row);
                                                });

                                                $("body").on("click", ".remove_row", function(){
                                                    $(this).closest("tr").remove();
                                                });



$(document).on("change", ".elementDropdown", function () {
    var $opt = $(this).find("option:selected");
    var code = $opt.data("code") || "";
    var sl = $opt.data("sl") || "";
    var section = $opt.data("section") || "";
    var element = $opt.val() || "";
    var $row = $(this).closest("tr");

    // set hidden inputs for this row
    $row.find(".element_sl").val(sl);
    $row.find(".code").val(code);
    $row.find(".section").val(section);
    $row.find(".element").val(element);

    // update the visible SL cell in this row (if you want DB SL shown)
    $row.find(".sl_col").text(sl);
    $row.find("input[type='text'],.hidden_input").each(function () {
        // var baseName = $(this).attr("name").replace("[]", ""); // remove [] if exists
        // $(this).attr("name", baseName + "" + sl);
        // $(this).attr("id", baseName + "" + sl);

        var $input = $(this);
        var baseName = $input.attr("name") || "";
        var baseId = $input.attr("id") || "";

       // Remove [] if it exists
            baseName = baseName.replace(/\[\]$/, "");

        // Remove any numeric suffix
        baseName = baseName.replace(/\d+$/, "");
        baseId = baseId.replace(/\d+$/, "");

        // Append the new SL
        $input.attr("name", baseName + sl);
        $input.attr("id", baseId ? baseId + sl : baseName+"_" + sl);

        
        
        
    });

    // optional: console log for debugging
    console.log("Row updated:", { sl: sl, code: code, section: section, element: element });
});



function leather_finishing_form_add(element){
var data=$("#leather-color-finishing-form").html();

//alert("Kaj ki kore ?");

var form='<div id='+element+' class="col-md-3 l_box" style="margin:15px;">'
        + '<div class="card color_finishing_box">'
        +'	<div class="card-header">'
        +' <h2>'
        + element	
        +'	</h2></div>'
        +'	<div class="card-body">'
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


    // $(this).closest('tr').next('tr').find('td').css('background-color', '#A8A8A8');
    // $(this).closest('tr').next('tr').find('.material').attr('required', 'required');
    // $(this).closest('tr').next('tr').find('.MATERIALDESC').attr('required', 'required');

} else {
    $(this).closest('tr').find('td').css('background-color', '#FFFFFF');
    $(this).closest('tr').find('.ele').css('background-color', '#CDCDCD');

    $(this).closest('tr').find('.material').removeAttr('required');
    $(this).closest('tr').find('.MATERIALDESC').removeAttr('required');
    $(this).closest('tr').find('input[type=text]').val('').attr('disabled',true);


    // $(this).closest('tr').next('tr').find('td').css('background-color', '#FFFFFF');
    // $(this).closest('tr').next('tr').find('.ele').css('background-color', '#CDCDCD');

    // $(this).closest('tr').next('tr').find('.material').removeAttr('required');
    // $(this).closest('tr').next('tr').find('.MATERIALDESC').removeAttr('required');
    // $(this).closest('tr').next('tr').find('input[type=text]').val('').attr('disabled',true);
    
}
});


        $(function () {

            var rdo_alternate = '';
            var str_revision = '';
            var str_apex_sales_part = '';
            //check box added

           
            /* On radio button click get article and revision Start*/

            $('body').on('change', '.rdo_alternate', function () {

                if ($(this).is(':checked')) {
                    var radio_id = $(this).attr('id');
                    rdo_alternate = $(this).val();
                    var part_id = '#APEX_SALES_PART' + radio_id;

                    str_apex_sales_part = $(part_id).val();
                    str_revision = '1'; // this is now fixed but it will be veritable.

                }
            });



            /* On radio button click get article and revision END*/


            $('#status').on('change', function () {
                if ($(this).val()=='Partially Complete') {
                    $("#status_comment").attr("required",true); 
                }else{
                    $("#status_comment").attr("required",false); 
                }
            });


            $('body').on('click', '#bom_structure_search_criteria', function () {
                $("#bom_search_form").dialog({
                    height: 400,
                    width: 530,
                    modal: true,
                    title: "Search BOM",
                    buttons:
                            {
                                "Ok": function () {

                                    $(this).dialog("close");

                                    var formData = $('#structure_search_form_submit');
                                    $.ajax({
                                        url: "techsheet/ajax_structure_search.php",
                                        type: "POST",
                                        data: formData.serialize(),
                                        async: false,
                                        beforeSend: function () {
                                            $('#bom_search_result_form').dialog({
                                                modal: true,
                                                resize: "auto",
                                                width: "90%",
                                                title: "Select One from the list.."});

                                            $('.msg').fadeIn();
                                            $('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');

                                        },
                                        success: function (data) {
                                            $('.msg').fadeOut();

                                            $('#bom_search_result_form').dialog({
                                                buttons: {
                                                    "Ok": function () {

                                                        if ($('.rdo_alternate').is(':checked')) {

                                                            var alternate = rdo_alternate;
                                                            var revision = str_revision;
                                                            var apex_sales_part = str_apex_sales_part;

                                                            $('#article_span').html(str_apex_sales_part);
                                                            $('#revision_span').html(revision);
                                                            $('#alternation_span').html(alternate);

                                                            $('#hidden_article').val(str_apex_sales_part);
                                                            $('#hidden_revision').val(revision);
                                                            $('#hidden_alternation').val(alternate);

                                                            $('.clr').val('');

                                                            $.ajax({
                                                                url: "techsheet/ajax_product_structure.php",
                                                                type: "POST",
                                                                data: {PART_NO: apex_sales_part, ENG_CHG_LEVEL: revision, ALTERNATIVE_NO: alternate, token: "get_material"},
                                                                dataType: 'json',
                                                                beforeSend: function () {
                                                                    $('#load').fadeIn();
                                                                    $('#load').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i>');

                                                                },
                                                                success: function (result) {
                                                                    $('#load').fadeOut('');
                                                                    console.log(result);
                                                                    var sec = ''
                                                                    var mat = '';

                                                                    $.each(result, function (index, element) {

                                                                        var field_id;
                                                                        //	var field_id=element.SECTION+"_"+element.CODE;

                                                                        /* 	if((mat==element.OLD_PART_CODE)){
                                                                         
                                                                         return;
                                                                         } */
                                                                        mat = element.MATERIAL;


                                                                        if (element.INFO1 != '') {
                                                                            switch (element.INFO1) {
                                                                                case '11':
                                                                                    $('#material_1').val(element.MATERIAL);
                                                                                    $('#MATERIALDESC_1').val(element.MATERIALDESC);
                                                                                    $('#quantity1').val(element.QUANTITY);
                                                                                    $('#um1').val(element.UOM);
                                                                                    break;
                                                                                case '12':
                                                                                    $('#material_2').val(element.MATERIAL);
                                                                                    $('#MATERIALDESC_2').val(element.MATERIALDESC);
                                                                                    $('#quantity2').val(element.QUANTITY);
                                                                                    $('#um2').val(element.UOM);
                                                                                    break;
                                                                                case '13':
                                                                                    $('#material_3').val(element.MATERIAL);
                                                                                    $('#MATERIALDESC_3').val(element.MATERIALDESC);
                                                                                    $('#quantity3').val(element.QUANTITY);
                                                                                    $('#um3').val(element.UOM);
                                                                                    break;
                                                                                case '14':
                                                                                    $('#material_4').val(element.MATERIAL);
                                                                                    $('#MATERIALDESC_4').val(element.MATERIALDESC);
                                                                                    $('#quantity4').val(element.QUANTITY);
                                                                                    $('#um4').val(element.UOM);
                                                                                    break;
                                                                                case '21':
                                                                                    $('#material_6').val(element.MATERIAL);
                                                                                    $('#MATERIALDESC_6').val(element.MATERIALDESC);
                                                                                    $('#quantity6').val(element.QUANTITY);
                                                                                    $('#um6').val(element.UOM);
                                                                                    break;
                                                                            }
                                                                        } else {

                                                                            /* var des_id= $(this).attr('id').split("_",2);
                                                                             var	materialdesc_id="MATERIALDESC_"+des_id[1];
                                                                             startingcode
                                                                             */
                                                                            var code = element.STARTING_CODE;
                                                                            var numItems = $('.hidden_code').length;
                                                                            for (i = 0; i < numItems; i++) {
                                                                                var startingcode = $("#startingcode_" + i).val();
                                                                                var desc = $('#MATERIALDESC_' + i).val();
                                                                                if (startingcode == code && desc == '') {
                                                                                    $('#material_' + i).val(element.MATERIAL);
                                                                                    $('#MATERIALDESC_' + i).val(element.MATERIALDESC);
                                                                                    $('#quantity' + i).val(element.QUANTITY);
                                                                                    $('#um' + i).val(element.UOM);
                                                                                    return;
                                                                                }

                                                                            }

                                                                            /* 	
                                                                             $('#'+field_id).val(element.MATERIAL);
                                                                             $('#quantity'+element.SL).val(element.QUANTITY);
                                                                             $('#MATERIALDESC_'+element.SL).val(element.MATERIALDESC);
                                                                             $('#um'+element.SL).val(element.UOM); */
                                                                        }
                                                                    });

                                                                }
                                                            });
                                                            $(this).dialog("close");
                                                        } else {
                                                            alert("Please any one combination first..");
                                                        }
                                                    },
                                                    "Back": function () {
                                                        $("#bom_search_form").dialog("open");

                                                        $(this).dialog("close");

                                                    }
                                                }
                                            });
                                            $('#bom_search_result_data').html(data);

                                        },
                                        error: function () {
                                            $('.msg').html("data loading error");
                                        }
                                    });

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

// END parent_ts_prepare

function parent_ts_prepare_submit() {

    include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $Return = odbc_autocommit($conn_db, FALSE);

    $element_sl = $_POST['element_sl'];
    $article = $_POST['hidden_article'];
    $last = $_POST['hidden_last'];
    $revision = $_POST['hidden_revision'];
    $alternate = $_POST['hidden_alternation'];
    $bom_group = $_POST["bom_group"];
    $note=$_POST["note"];
    $sock_knife_no=$_POST["sock_knife_no"];
	$pd=$_POST['pd'];

    $mould_number=$_POST["mould_number"];

    $status_of_bom=$_POST["status_of_bom"];
    $status_comment=$_POST['status_comment'];

 //MouldedFiller
//  $filler_knife = $_POST['filler_knife'];
//  $filler_mold = $_POST['filler_mold'];
//  $size_range = $_POST['size_range'];
 //end


    $BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");

    $BOM_NO++;

    odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

    $entry_date = date('Y-m-d');
    $value = '';
    $material_list = '';
    
    $qry="";
    $qry="INSERT INTO [tbl_bom_master]
           ([bom_no],[apex_sales_part],[last]
           ,[revision],[alternativeno],[bom_group]
           ,[note],[sock_knife_no],[pd],[user_id]
           ,[entry_date],[status_of_bom],[status_comment],[mould_number]
           )
     VALUES
            ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',"
            . "'$note','$sock_knife_no','$pd','$user_id','$entry_date','$status_of_bom','$status_comment','$mould_number') ";
    
//Save data into Master Table
   odbc_exec($conn_db,$qry);


    //mouldedfiller
//     $qry="INSERT INTO [tbl_bom_master_filler]
//     ([apex_sales_part],[filler_knife]
//     ,[filler_mold],[size_range],[site]
//     ,[user_id],[entry_date],[bom_no]
//    ) VALUES ('$article','$filler_knife','$filler_mold','$size_range','CDUNT','$user_id','$entry_date','$BOM_NO') ";

   //odbc_exec($conn_db,$qry);
  $leather_color_finishing = '';
   for($i = 0; $i < 15; $i ++) {
    $finishing_field = "LEATHER_" . $i . "_color_finishing";
    if (isset ( $_POST [$finishing_field] )) {
        $element = "LEATHER-" . $i;
        $color = $_POST ["LEATHER_" . $i . "_color"];
        foreach ( $_POST ["LEATHER_" . $i . "_color_finishing"] as $f => $val ) {
            $leather_color_finishing .= "('" . $BOM_NO . "','" . $element . "','" . $color . "','" . $val . "','" . $user_id . "','" . $entry_date . "'),";
        }
    }
}

if ($leather_color_finishing != "") {
    $leather_color_finishing = rtrim ( $leather_color_finishing, "," );
    $query = "INSERT INTO tbl_BOM_material_color_finishing (bom_no,element,color, color_finishing, user_id, entry_date) VALUES " . $leather_color_finishing;
odbc_exec ( $conn_db, $query );
}
    
    
    foreach ($element_sl as $key => $sl) {

       
        $element = $_POST['element' . $sl];
        $section = $_POST['section' . $sl];
        $code = $_POST['code' . $sl];
        $material = $_POST['material' . $sl];
        $MATERIALDESC = $_POST['MATERIALDESC' . $sl];

        $position = $_POST['position' . $sl];
        $finish_type = $_POST['finish_type' . $sl];
        $stampa_code = $_POST['stampa_code' . $sl];

        $op_no = $_POST['op_no' . $sl];
        $quantity = $_POST['quantity' . $sl];
        $basequantity = $_POST['base_quantity'.$sl];

        $grade = $_POST['grade' . $sl];
        
        $rate = '';

    
        if (isset($_POST['get_rate'])) {

            $rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
        }

        if ($rate == '') {
            $rate = 0;
        }

        if ($quantity == '') {
            $quantity = 0;
        }
        if($basequantity==''){
            $basequantity = 0;
        }
        $um = $_POST['um' . $sl];
    

        if (strlen(trim($material)) > 0) {

            $value.=" ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$entry_date','$user_id',$rate,'$material','$MATERIALDESC', '$um', '$op_no','$grade','$basequantity') ,";
        }
    }
    $value = rtrim($value, ",");

    echo  $sql = "INSERT INTO [tbl_BOM]
                ([BOM_NO]
                ,[APEX_SALES_PART]
                ,[LAST]
                ,[REVISION]
                ,[ALTERNATIVENO]
                ,[BOM_GROUP]
                ,[ELEMENT_ID]
                ,[ELEMENT_SECTION]
                ,[ELEMENT_CODE]
                ,[ELEMENT]
                ,[MATERIAL]
                ,[MATERIALDESC]
                ,[position]
                ,[finish_type]
                ,[stampa_code]
                ,[UOM]
                ,[QUANTITY]
                ,[CREATEDATE]
                ,[user_id]
                ,[RATE]
                ,[PART_NO_IFS]
            ,[DESCRIPTION_IFS]
            ,[UNIT_MEAS_IFS]
            ,[op_no]
            ,[grade]
            ,[basequantity]
                )
      VALUES
                     $value";

    odbc_exec($conn_db, $sql);

    $val_image = '';


    $path = "bom_img/";
    /* shoe_img */
    if (isset($_FILES['shoe_img']) && strlen($_FILES['shoe_img']['name']) > 0) {
        $name = $_FILES['shoe_img']['name'];
        $target_path = '';
        if (strlen($name) > 0) {
            list($txt, $ext) = explode(".", $name);
            $ext = explode('.', basename($_FILES['shoe_img']['name']));
            $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
            $target_path = $path . $file_new_name;
            if (move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {

                image_format_convert($target_path); // convert image into jpg

                $val_image.="('$BOM_NO','SHOE','$file_new_name','$target_path','$entry_date','$user_id') ,";
            }
        }
    } else {
        $val_image.="('$BOM_NO','SHOE','','','$entry_date','$user_id') ,";
    }

    /* shoe_img end */
    /* lebel_img */
    if (isset($_FILES['lebel_img']) and strlen($_FILES['lebel_img']['name']) > 0) {
        $name = $_FILES['lebel_img']['name'];
        $target_path = '';
        if (strlen($name) > 0) {
            list($txt, $ext) = explode(".", $name);
            $ext = explode('.', basename($_FILES['lebel_img']['name']));
            $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
            $target_path = $path . $file_new_name;
            if (move_uploaded_file($_FILES['lebel_img']['tmp_name'], $target_path)) {

                image_format_convert($target_path); // convert image into jpg

                $val_image.="('$BOM_NO','LABEL','$file_new_name','$target_path','$entry_date','$user_id') ,";
            }
        }
    } else {
        $val_image.="('$BOM_NO','LABEL','','','$entry_date','$user_id') ,";
    }

    /* lebel_img end */
    /* socks_img */
    if (isset($_FILES['socks_img']) && strlen($_FILES['socks_img']['name']) > 0) {
        $name = $_FILES['socks_img']['name'];
        $target_path = '';
        if (strlen($name) > 0) {
            list($txt, $ext) = explode(".", $name);
            $ext = explode('.', basename($_FILES['socks_img']['name']));
            $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
            $target_path = $path . $file_new_name;
            if (move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {

                image_format_convert($target_path); // convert image into jpg

                $val_image.="('$BOM_NO','SOCKS','$file_new_name','$target_path','$entry_date','$user_id') ,";
            }
        }
    } else {
        $val_image.="('$BOM_NO','SOCKS','','','$entry_date','$user_id') ,";
    }


    /* socks_img end */

    /* outsole_img */
    if (isset($_FILES['outsole_img']) && strlen($_FILES['outsole_img']['name']) > 0) {
        $name = $_FILES['outsole_img']['name'];
        $target_path = '';
        if (strlen($name) > 0) {
            list($txt, $ext) = explode(".", $name);
            $ext = explode('.', basename($_FILES['outsole_img']['name']));
            $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
            $target_path = $path . $file_new_name;
            if (move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {

                image_format_convert($target_path); // convert image into jpg

                $val_image.="('$BOM_NO','OUTSOLE','$file_new_name','$target_path','$entry_date','$user_id') ,";
            }
        }
    } else {
        $val_image.="('$BOM_NO','OUTSOLE','','','$entry_date','$user_id') ,";
    }


    /* outsole_img end */
    /* Pictogram_img */
    if (isset($_FILES['Pictogram_img']) && strlen($_FILES['Pictogram_img']['name']) > 0) {
        $name = $_FILES['Pictogram_img']['name'];
        $target_path = '';
        if (strlen($name) > 0) {
            list($txt, $ext) = explode(".", $name);
            $ext = explode('.', basename($_FILES['Pictogram_img']['name']));
            $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
            $target_path = $path . $file_new_name;
            if (move_uploaded_file($_FILES['Pictogram_img']['tmp_name'], $target_path)) {

                image_format_convert($target_path); // convert image into jpg

                $val_image.="('$BOM_NO','PICTOGRAM','$file_new_name','$target_path','$entry_date','$user_id') ,";
            }
        }
    } else {
        $val_image.="('$BOM_NO','PICTOGRAM','','','$entry_date','$user_id') ,";
    }


    /* outsole_img end */

    $img_val = rtrim($val_image, ",");

    $Query = "INSERT INTO [tbl_bom_img_path]
           ([bom_no]
           ,[field_name]
           ,[file_name]
           ,[file_path]
           ,[entry_date]
           ,[user_id])
		VALUES
			$img_val
		   ";

    //odbc_exec($conn_db, $Query);



    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("BOM ' . $BOM_NO . ' save Successfully");	</script>';
        //BOM connection Suggestion
        
       $change= new sample_bom();
        $change->bom_connect_pending_list($article,$BOM_NO);   
        //bom_print($BOM_NO);
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);
} 
?>




<?php

function BOM_SEARCH() {
    ?>
    <!-- Search Criteria -->

    <div id="bom_form" style="display:none">

        <div class="row-fluid">

            <div class="col-sm-12" style=" vertical-align: middle;">

                <div class="widget">
                    <form id="bom_search_form_submit">

                        <input type="hidden" name="token" value="bom_search_form_submit">

                        <div class="padded">
                            <table>
                                <tr>
                                    <td>     <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                    </td>
                                    <td>
                                        <input type="text" class="populate placeholder  form-control "  id="apex_sales_part" name="apex_sales_part">
                                    <!--
                                        <SELECT type="text" class="populate placeholder  form-control choose_select" style="min-width: 200px;" required="required" id="apex_sales_part" name="apex_sales_part">-->
                                            <?php
                                           /* include('admin/connection.php');

                                            $sql = "SELECT apex_sales_part FROM [tbl_BOM] GROUP BY apex_sales_part order by apex_sales_part";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");

                                                echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . '</option>';
                                            }*/
                                            ?>
                                            <!--
                                        </select>
                                        -->

                                    </td>
                                    <td>
                                        <input type="text" id="old_apex_article" name="old_apex_article" class="form-control input-medium" disabled/>
                                    </td>
                                    <td>
                                        <select name="str_revision" class="populate form-control pull-right" id="str_revision" >
                                        </select>
                                    </td>
                                </tr>
                                <!-- <tr>
                                    <td> <label >LAST</label></td>
                                    <td> <input type="text" name="str_last" class="populate form-control pull-right" id="str_last" /></td>
                                </tr> -->
                                <tr>
                                    <td>    <label ><input type="checkbox" name="chk_material" value="chk_material"/> MATERIAL</label>
                                    </td>
                                    <td>   <input name="material" class="populate form-control pull-right" id="material" />
                                    </td>
                                </tr>
                                 <tr>
                                    <td>    <label ><input type="checkbox" name="chk_last" value="chk_last"/> LAST</label>
                                    </td>
                                    <td>   <input name="last" class="populate form-control pull-right" id="last" />
                                    </td>
                                </tr>

                                

                                <tr>
                                    <td>    <label ><input type="checkbox" name="chk_upper_lining" value="chk_upper_lining"/> LINING</label>
                                    </td>
                                    <td>    <input name="lining" class="populate form-control pull-right" id="lining" />
                                    </td>
                                </tr>

                                <tr>
                                    <td>     <label ><input type="checkbox" name="chk_socks" value="chk_socks"/> SOCKS</label>
                                    </td>
                                    <td>    <input name="socks" class="populate form-control pull-right" id="socks" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>       <label ><input type="checkbox" name="chk_bom" value="chk_bom"/> BOM NO</label>
                                    </td>
                                    <td>        <input name="BOM_NO" class="populate form-control pull-right" id="BOM_NO" />
                                    </td>
                                </tr>
 <tr>
                                    <td>       <label ><input type="checkbox" name="chk_srf" value="chk_srf"/> SAMPLE ORDER NO</label>
                                    </td>
                                    <td>        <input name="sample_order_no" class="populate form-control pull-right" id="sample_order_no" />
                                    </td>
                                </tr>

                            </table>
                        </div>

                    </form>	
                </div>

            </div>

        </div>

        <div id="win_bom_search_result" style="display:none">

            <div class="row form-group">
                <div class="col-sm-12" style=" vertical-align: middle;">
                    <div class="text-center msg" style=" vertical-align: middle;">
                    </div>
                    <div id="data_bom_search_result" style="height: 400px; width=100% overflow: scroll; "></div>

                </div>
            </div>
        </div>



        <script>
            $(function () {

                 $('body').on('keypress', '#apex_sales_part', function (event) {
                var x = event.which;
                if (x == 32) {

                    var v = $(this).val();
                    var n = 'apex_sales_part';
                    var fid = $(this).attr('id');

                    var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                    var cri = n + " LIKE '" + v + "%'";
                    search_helper(data_src, cri, n, fid);
                    $('#search_val').show();
                    return false;
                }
            });

                $("#bom_form").dialog({
                    height: 'auto',
                    width: '600',
                    modal: true,
                    title: "SPEC SHEET LIST",
                    buttons:
                            {
                                "Ok": function () {

                                    //$( this ).dialog( "close" );

                                    var formData = $('#bom_search_form_submit');

                                    $.ajax({
                                        url: "techsheet/frrms_technical_sheet.php",
                                        type: "POST",
                                        data: formData.serialize(),
                                        async: false,
                                        beforeSend: function () {
                                            $('#win_bom_search_result').dialog({
                                                modal: true,
                                                width: 900,
                                                height: 'auto',
                                                title: "Select One from the list.."});

                                            $('.msg').fadeIn();
                                            $('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');

                                        },
                                        success: function (data) {
                                            $('.msg').fadeOut();

                                            console.log(data);

                                            $('#win_bom_search_result').dialog({
                                                buttons: {
                                                    "Ok": function () {

                                                        if ($('.rdo_bom_no').is(':checked')) {
                                                            var bom = rdo_bom_no;
                                                            console.log(bom);
                                                            $('.clr').val('');

                                                            $.ajax({
                                                                url: 'techsheet/ajax_bom_for_sample.php',
                                                                //url:'ajax/ajax_bom.php',
                                                                type: 'get',
                                                                data: {BOM_ID: bom},
                                                                beforeSend: function () {
                                                                    $('#details').html('<i class="fa fa-spinner"></i>Loading....');
                                                                },
                                                                success: function (result) {
                                                                    $('#details').html(result);
                                                                    $('#BOM_ID').val(bom);
                                                                }

                                                            });

                                                            $(this).dialog("close");
                                                        } else {
                                                            alert("Please any one combination first..");
                                                        }
                                                    },
                                                    "Back": function () {
                                                        $("#bom_form").dialog("open");

                                                        $(this).dialog("close");

                                                    }
                                                }
                                            });
                                            $('#data_bom_search_result').html(data);

                                        },
                                        error: function () {
                                            $('.msg').html("data loading error");
                                        }
                                    });

                                }, Cancel: function () {

                                    $(this).dialog("close");

                                }
                            }

                });
            });
        </script>					


        <?php
    }

// BOM SEARCH FORM END


    /* BOM EDIT FORM START */

    function BOM_EDIT() {

        include('admin/connection.php');

        $bom_no = $_POST['BOM_ID'];
        ?>

        <form method="POST" action="techsheet.php" class="form-horizontal" enctype="multipart/form-data" role="form" name="bom_edit_form"  autocomplete="off" onKeyPress="return disableEnterKey(event)" >
            <input type="hidden" name="sql" value="bom_edit_submit">
            <input type="hidden" name="action" value="bom_update">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
            <script src="js/bom_new_field.js"></script>
           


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
                    <div class="headerbar">
                        <h4>UPDATE BOM :<?php echo $bom_no;?></h4>
                    </div>
                    <?php
                    include('admin/connection.php');
//                     Stop 14 02 2016 by abid
//                    $sql = "select top 1 a.* from
//			dbo.tbl_BOM a
//			WHERE a.BOM_NO=$bom_no";
                    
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

                    <div class="row-fluid">

                        <div class="col-sm-12">
                            <div class="widget">
                                
                                <div class="padded">
                                    <span id="load"></span>
                                    <div id="tabs">
                                        <ul>
                                            <li><a href="#basic">BASIC</a></li>
                                            <?php
                                            include('admin/connection.php');
                                            $sql = " select a.SECTION ,b.code from
                                                    dbo.tbl_part_material a
                                                    left join
                                                    tbl_element_section b
                                                    on a.SECTION=b.element_section
                                                    where a.Section<>'SFG'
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
                                            echo '<li ><a href="#SFG">LAMINATION</a></li>';
                                            echo '<li ><a href="#IMAGE">IMAGE</a></li>';
                                            ?>
                                            <li class="pull-right"><input type="checkbox" name="create_copy">Copy</li>
                                        </ul>



                                        <div id="basic">
                                       
                                        <div class="row">
                                        <div class="col-sm-12 text-center">
                                        <div style='padding-top:10px;'>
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
                                        </div>
                                            <div>
                                            <hr/>
                                            
                                            <div class="col-sm-8 col-sm-offset-2">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <td  style="text-align:right;">
                                                            <strong>PD :</strong>
                                                        </td>
                                                        <td>
                                                            <select  id="pd" name="pd" class="input-small">
                                                                <option value=""></option>
                                                                <option value="APEX" <?php if(trim($_SESSION['SESS_AREA'])=='PD') echo 'SELECTED';?>>APEX</option>
                                                                <option value="ILD" <?php if(trim($_SESSION['SESS_AREA'])!='ILD') echo 'SELECTED';?>>ILD</option>
                                                            
                                                            </select>
                                                        </td>
                                                        <td  style="text-align:right;">
                                                            <strong>GROUP :</strong>
                                                        </td>
                                                        <td>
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
                                                    </td>
                                                    <td>
                                                        <input type="text" name="site" id="site" value="<?php echo $_SESSION['site']; ?>" />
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

                                                <?php 
                                         include('admin/connection.php');
                                         //$sales_part = $_GET['APEX_SALES_PART'];
                                        //  $sql = "select * from tbl_bom_master_filler WHERE BOM_NO='$bom_no'";
                                        //  $result = odbc_exec($conn_db, $sql);
                                        //  if (!$result) {
                                        //     exit("Error in SQL" . $result);
                                        // }

                                        // while(odbc_fetch_row($result)){
                                        //  $BOM_NO = odbc_result($result,'BOM_NO');
                                        //  $article = odbc_result($result,'apex_sales_part');
                                        //  $filler_knife = odbc_result($result,'filler_knife');
                                        //  $filler_mold = odbc_result($result,'filler_mold');
                                        //  $size_range = odbc_result($result,'size_range');
                                        //  }
                                            
                                            
                                            ?>

                                            <!--MouldedFiller-->
                                                <tr >
                                                    <td  style="text-align:right;"><strong>
                                                        MOULDED FILLER KNIFE:
                                                    </strong>
                                                    </td>
                                                   
                                                    <td  colspan="5"><input type="text" name="filler_knife" id="filler_knife"    placeholder=" " class="input-big form-control" value="<?php echo $filler_knife; ?>">                            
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
                                                </tr>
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
                                            echo '<div class ="content" id="' . $sec . '">';
                                            $sql = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC, AA.QUANTITY,AA.basequantity ,AA.UOM, AA.STARTING_CODE, AA.position, AA.finish_type, AA.stampa_code, AA.op_no, AA.grade
                                                    FROM 
                                                                 (SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC, a.QUANTITY, a.UOM, b.STARTING_CODE
                                                                         ,a.position, a.finish_type, a.stampa_code, a.op_no, a.grade,a.basequantity
                                                                         FROM tbl_part_material  b   
                                                                         LEFT OUTER JOIN tbl_BOM a 
                                                                         ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no'
                                                                 ) AA 
                                                   WHERE AA.section ='$sec' and AA.SECTION<>'SFG' ORDER BY AA.CODE";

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
                                                        <th class="text-center"style="border:1px solid gray; padding:3px; ">Stampa Code</th>
                                                        <th class="text-center"style="border:1px solid gray; padding:3px; ">Position</th>
                                                        <th class="text-center"style="border:1px solid gray; padding:3px; ">Finish Type</th>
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
                                                        $quantity = round(odbc_result($rs, "QUANTITY"), 5);
                                                        $basequantity = round(odbc_result($rs, "basequantity"), 5);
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
                                                        if (strlen(trim($material)) > 0)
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
                                                                <input type="text" class="form-control stampa_code clr" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control position clr" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"/>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control finish_type clr" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control input-mini clr" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $quantity; ?>" onkeypress="return isNumberKey(event)" />
                                                                <input type="hidden" class="form-control input-mini clr" name="basequantity<?php echo $sl; ?>"  id="basequantity<?php echo $sl; ?>" value="<?php echo $basequantity; ?>" onkeypress="return isNumberKey(event)" />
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

                                <div  id="SFG">
                                    <div class="conatiner">
                                        <div class="widget">
                                            <div class="widget-title">
                                            LAMINATION
                                            </div>
                                            <div>
                                               
                                                <?php
                                                include('admin/connection.php');
                                                // $elementSql = "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element";
                                                // $rs = odbc_exec($conn_db,$elementSql);
                                                // $options = "";
                                                // while(odbc_fetch_row($rs)) {
                                                //     $element = odbc_result($rs, "ELEMENT");
                                                //     $sl = odbc_result($rs, "SL");
                                                //     $code = odbc_result($rs, "CODE");
                                                //     $section = odbc_result($rs, "SECTION");
                                                
                                                //     // Store multiple values in data attributes for JS
                                                //     $options .= "<option value='$element' data-code='$code' data-sl='$sl' data-section='$section'>$element</option>";
                                                // }
                                               

                                               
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

                                                    // $elementOptions = "";
                                                    // $rsOptions = odbc_exec($conn_db, "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element");
                                                    // while (odbc_fetch_row($rsOptions)) {
                                                    //     $el = odbc_result($rsOptions, "ELEMENT");
                                                    //     $optCode = odbc_result($rsOptions, "CODE");
                                                    //     $optSl = odbc_result($rsOptions, "SL");
                                                    //     $optSection = odbc_result($rsOptions, "SECTION");
                                                    //     $selected = ($el == $element) ? "selected" : "";
                                                    //                 //     echo "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection' $selected>$el</option>";
                                                    //     $elementOptions .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection' $selected>$el</option>";
                                                    // }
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
                                </div>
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
							<div class="panel-footer">
                            <textarea id="note" name="revision_remarks" class="form-control" placeholder="Revision Remarks"><?php echo $revision_remarks; ?></textarea>
                            </div>
                     
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <script>
        $(document).ready(function(){
            $(".elementDropdown2").on("click",function(){
              //  alert("Dorche??");
            })
        })
    </script>
    </form>
    
    
    <?php
}

/* BOM EDIT FORM END */

/* BOM update */

function bom_edit_submit() {

    include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $Return = odbc_autocommit($conn_db, FALSE);

    $ref_no = '';
    
     $element_sl = $_POST['element_sl'];
    $article = $_POST['hidden_article'];
    $last = $_POST['hidden_last'];
    $revision = $_POST['hidden_revision'];
    $alternate = $_POST['hidden_alternation'];
    $bom_group = $_POST['bom_group'];
    $sock_knife_no=$_POST['sock_knife_no'];
    $note=$_POST['note'];
	$pd=$_POST['pd'];
	$revision_remarks=$_POST['revision_remarks'];

    $status_of_bom=$_POST['status_of_bom'];
    $status_comment=$_POST['status_comment'];

    $mould_number=$_POST['mould_number'];

    $entry_date = date('Y-m-d');
    
    	$bmno=$_POST ['BOM_NO'];
    

        //Moulded Filler
//    $filler_knife = $_POST['filler_knife'];
//    $filler_mold = $_POST['filler_mold'];
//    $size_range = $_POST['size_range'];

//end
	
	$previous_status_of_bom= ReturnFieldValue("tbl_bom_master", "bom_no=$bmno", "status_of_bom");
	
	if($previous_status_of_bom=="Partially Complete" && $status_of_bom=="Complete"){
		if(SeekRecord("tbl_sample_info", "bom_no='$bmno' AND release_status='COMPLETE'")==true){
			odbc_exec($conn_db,"UPDATE tbl_sample_info SET bom_complete_date='".$entry_date."' WHERE bom_no='$bmno' AND release_status='COMPLETE'");
		}
		
	}

    

    if (isset($_POST['create_copy'])) {

        $BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
        $BOM_NO++;

        odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

        $ref_no = $_POST['BOM_NO'];
        
      //Save data into Master Table  
         $qry="";
    $qry="INSERT INTO [tbl_bom_master]
           ([bom_no],[apex_sales_part],[last]
           ,[revision],[alternativeno],[bom_group]
           ,[note],[sock_knife_no],[pd],[user_id],[status_of_bom],[status_comment]
           ,[entry_date],[mould_number]
           )
     VALUES
            ('$BOM_NO','$article','$last','','','$bom_group',"
            . "'$note','$sock_knife_no','$pd','$user_id','$status_of_bom','$status_comment','$entry_date','$mould_number') ";
   
    odbc_exec($conn_db,$qry);

    //mouldedfiller
//    $qry="INSERT INTO [tbl_bom_master_filler]
//    ([apex_sales_part],[filler_knife]
//    ,[filler_mold],[size_range],[site]
//    ,[user_id],[entry_date],[bom_no]
//    ) VALUES ('$article','$filler_knife','$filler_mold','$size_range','CDUNT','$user_id','$entry_date','$BOM_NO') ";

//    odbc_exec($conn_db,$qry);
    
        
    } else {

        $BOM_NO = $_POST['BOM_NO'];

        /* Insert into Bom History */
        $SQL = "INSERT INTO tbl_BOM_history SELECT * FROM tbl_BOM where BOM_NO='$BOM_NO'";
        odbc_exec($conn_db, $SQL);

        
		bom_checkpoint_set($BOM_NO,$conn_db);
		
        /* Delete form BOM table */
        $SQL = "DELETE FROM tbl_BOM where BOM_NO='$BOM_NO'";
        
        odbc_exec($conn_db, $SQL);
        /**
         * Create A backup of master data
         */
        $sql="insert into tbl_bom_master_history select * from tbl_bom_master where bom_no='$BOM_NO'";
        odbc_exec($conn_db,$sql);

  
        /**
         * Update master table information
         */
      $qry="UPDATE tbl_bom_master"
            . " SET"
            . " apex_sales_part='$article'"
                . ", last='$last'"
                . ", revision='$revision'"
                . ", alternativeno='$alternate'"
                . ", bom_group='$bom_group'"
                . ", sock_knife_no='$sock_knife_no'"
				. ", pd='$pd'"
                . ", note='$note'"
				. ", revision_remarks='$revision_remarks'"
                . ", update_by='$user_id'"
                . ", status_of_bom='$status_of_bom'"
                . ", status_comment='$status_comment'"
                . ", mould_number='$mould_number'"
                . " WHERE bom_no='$BOM_NO'";
        odbc_exec($conn_db,$qry);

        
        
         /**
         * Create A backup of Mould master data
         */
        // $sql="insert into tbl_bom_master_filler_history select * from tbl_bom_master_filler where apex_sales_part='$article'";
        // odbc_exec($conn_db,$sql);
		
        //mouldedfiller

    //    $qry="UPDATE tbl_bom_master_filler"
    //    . " SET"
    //    . "  filler_knife='$filler_knife'"
    //    . ", filler_mold='$filler_mold'"
    //    . ", size_range='$size_range'"
    //    . " WHERE apex_sales_part='$article'";
    //     odbc_exec($conn_db,$qry);
    }


    
    $value = '';
    foreach ($element_sl as $key => $sl) {

        $element = $_POST['element' . $sl];
        $section = $_POST['section' . $sl];
        $code = $_POST['code' . $sl];
        $material = $_POST['material' . $sl];
        $MATERIALDESC = $_POST['MATERIALDESC' . $sl];

        $position = $_POST['position' . $sl];
        $finish_type = $_POST['finish_type' . $sl];
        $stampa_code = $_POST['stampa_code' . $sl];
        $op_no = $_POST['op_no' . $sl];
        $quantity = $_POST['quantity' . $sl];
        $basequantity = $_POST["base_quantity". $sl];
         $grade = $_POST['grade' . $sl];
        $rate = 0;
        $apex_part_code = '';

        $rate = 0;

        if (isset($_POST['get_rate'])) {
            $rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
        }
        if ($rate == '') {
            $rate = 0;
        };
        if ($quantity == '') {
            $quantity = 0;
        }
        $um = $_POST['um' . $sl];

        if (strlen(trim($material)) > 0) {

            $value.=" ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$op_no','$entry_date','$user_id',$rate, '$ref_no','$material','$MATERIALDESC', '$um', '$grade','$basequantity') ,";
        }
    }
    $value = rtrim($value, ",");

   echo $sql = "INSERT INTO [tbl_BOM]
				   ([BOM_NO]
				   ,[APEX_SALES_PART]
				   ,[LAST]
				   ,[REVISION]
				   ,[ALTERNATIVENO]
                                   ,[bom_group]
				   ,[ELEMENT_ID]
				   ,[ELEMENT_SECTION]
				   ,[ELEMENT_CODE]
				   ,[ELEMENT]
				   ,[MATERIAL]
				   ,[MATERIALDESC]
                                   ,[position]
                                   ,[finish_type]
                                   ,[stampa_code]
				   ,[UOM]
				   ,[QUANTITY]
                                   ,[op_no]
				   ,[CREATEDATE]
				   ,[user_id]
				   ,[RATE]
				   ,[ref_no]
				   ,[PART_NO_IFS]
			      ,[DESCRIPTION_IFS]
			      ,[UNIT_MEAS_IFS]
                  ,[grade]
                  ,[basequantity]
				   )
			 VALUES
					$value";

    odbc_exec($conn_db, $sql);

    $val_image = '';

    $path = "bom_img/";
    /* shoe_img */

    if (isset($_POST['create_copy'])) {

        $SQL = "SELECT [sl]
				  ,[bom_no]
				  ,[field_name]
				  ,[file_name]
				  ,[file_path]
				  ,[entry_date]
				  ,[user_id]
			  FROM [tbl_bom_img_path]
			  WHERE bom_no='$ref_no'";

        $rs_i = odbc_exec($conn_db, $SQL);
        $value = '';
        WHILE (odbc_fetch_row($rs_i)) {
            $file_name = odbc_result($rs_i, 'file_name');
            $field_name = odbc_result($rs_i, 'field_name');

            if ($file_name != '') {
                $ext = explode('.', $file_name);
                $file_new_name = uniqid($BOM_NO ."_".$field_name. "_") . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                $file_path = odbc_result($rs_i, 'file_path');

                copy($file_path, $target_path); // Copy File From Reference BOM

                $value="('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ";
            } else {
                $value="('$BOM_NO','$field_name','','','$entry_date','$user_id') ";
            }

              $sql = " INSERT INTO [tbl_bom_img_path]
                       ([bom_no]
                       ,[field_name]
                       ,[file_name]
                       ,[file_path]
                       ,[entry_date]
                       ,[user_id])
                    VALUES " . $value;
        odbc_exec($conn_db, $sql);
        } // End WHILE
/*        $value = rtrim($value, ",");
        $sql = " INSERT INTO [tbl_bom_img_path]
					   ([bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id])
					VALUES " . $value;
        odbc_exec($conn_db, $sql);*/
    } // create copy file end

    if (isset($_POST['chk_SHOE'])) { // if checkbox is check then change the image.
        if (isset($_FILES['shoe_img'])) {
            $name = $_FILES['shoe_img']['name'];
            $target_path = '';
            if (strlen($name) > 0) {
                list($txt, $ext) = explode(".", $name);
                $ext = explode('.', basename($_FILES['shoe_img']['name']));
                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                if (move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {

                    image_format_convert($target_path);

                    $Query = "  UPDATE [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SHOE'";

                    odbc_exec($conn_db, $Query);
                }
            }
        } else {
            $Query = "  UPDATE [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SHOE'";
            odbc_exec($conn_db, $Query);
        }
    }

    /* shoe_img end */
    /* lebel_img */
    if (isset($_POST['chk_LABEL'])) { // if checkbox is check then change the image.
        if (isset($_FILES['label_img'])) {
            $name = $_FILES['label_img']['name'];
            $target_path = '';
            if (strlen($name) > 0) {
                list($txt, $ext) = explode(".", $name);
                $ext = explode('.', basename($_FILES['label_img']['name']));
                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                if (move_uploaded_file($_FILES['label_img']['tmp_name'], $target_path)) {

                    image_format_convert($target_path);

                    $Query = " UPDATE  [tbl_bom_img_path]
                                SET   [file_name]='$file_new_name'
                                             ,[file_path]='$target_path'
                                WHERE [bom_no]='$BOM_NO'
                                     AND  [field_name]='LABEL'";
                    odbc_exec($conn_db, $Query);
                }
            }
        } else {
            $Query = " UPDATE  [tbl_bom_img_path]
                        SET   [file_name]=''
                                     ,[file_path]=''
                        WHERE [bom_no]='$BOM_NO'
                             AND  [field_name]='LABEL'";
            odbc_exec($conn_db, $Query);
        }
    }
    /* lebel_img end */
    /* socks_img */

    if (isset($_POST['chk_SOCKS'])) { // if checkbox is check then change the image.
        if (isset($_FILES['socks_img'])) {
            $name = $_FILES['socks_img']['name'];
            $target_path = '';
            if (strlen($name) > 0) {
                list($txt, $ext) = explode(".", $name);
                $ext = explode('.', basename($_FILES['socks_img']['name']));
                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                if (move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {

                    image_format_convert($target_path);

                    $Query = " UPDATE  [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SOCKS'";

                    odbc_exec($conn_db, $Query);
                }
            } else {
                $Query = " UPDATE  [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='SOCKS'";
                odbc_exec($conn_db, $Query);
            }
        }
    }
    /* socks_img end */

    /* outsole_img */
    if (isset($_POST['chk_OUTSOLE'])) { // if checkbox is check then change the image.
        if (isset($_FILES['outsole_img'])) {
            $name = $_FILES['outsole_img']['name'];
            $target_path = '';
            if (strlen($name) > 0) {
                list($txt, $ext) = explode(".", $name);
                $ext = explode('.', basename($_FILES['outsole_img']['name']));
                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                if (move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {

                    image_format_convert($target_path);

                    $Query = " UPDATE [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='OUTSOLE'";

                    odbc_exec($conn_db, $Query);
                }
            } else {
                $Query = " UPDATE [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='OUTSOLE'";

                odbc_exec($conn_db, $Query);
            }
        }
    }
    /* outsole_img end */
    /* Pictogram_img */

    if (isset($_POST['chk_PICTOGRAM'])) { // if checkbox is check then change the image.
        if (isset($_FILES['pictogram_img'])) {
            $name = $_FILES['pictogram_img']['name'];
            $target_path = '';
            if (strlen($name) > 0) {
                list($txt, $ext) = explode(".", $name);
                $ext = explode('.', basename($_FILES['pictogram_img']['name']));
                $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                $target_path = $path . $file_new_name;
                if (move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {

                    image_format_convert($target_path);


                    $Query = " UPDATE  [tbl_bom_img_path]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='PICTOGRAM'";
                }
            }
        } else {
            $Query = " UPDATE  [tbl_bom_img_path]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [bom_no]='$BOM_NO'
						AND  [field_name]='PICTOGRAM'";

            odbc_exec($conn_db, $Query);
        }
    }

   

    /* outsole_img end */

         //Mail Generate
        if (!isset($_POST['create_copy'])){
            if(SeekRecord("tbl_sample_info", "bom_no='$BOM_NO' and release_status='COMPLETE'")==true)
                //$om_ts_status=  ReturnFieldValue("tbl_om_data b,  [view_im_order_with_sample]  a", " a.order_id=b.order_id  and b.technical_sheet_status='Delivered to Floor' and  a.BOM_no='$BOM_NO'", "b.technical_sheet_status");
                //if($om_ts_status!="Delivered to Floor"){
                 bom_change_email($BOM_NO);
            //}
        }


    if (!odbc_error()) {
        odbc_commit($conn_db);
      //      bom_print($BOM_NO);
		
	
		
		  echo '<script language="javascript">	alert("BOM ' . $BOM_NO . ' update Successfully");	</script>';

        
    } else
        odbc_rollback($conn_db);

    odbc_close($conn_db);
}

/* BOM update End */


function bom_checkpoint_set($bom_no, $conn){
			
			// Delete Form Check point
        odbc_exec($conn, "DELETE FROM [tbl_BOM_check_point] where BOM_NO='$bom_no' ");
        // Take a backup into check point
		$q="INSERT INTO tbl_BOM_check_point([sl]
      ,[BOM_NO]
      ,[APEX_SALES_PART]
      ,[LAST]
      ,[REVISION]
      ,[ALTERNATIVENO]
      ,[ELEMENT_ID]
      ,[ELEMENT_SECTION]
      ,[ELEMENT_CODE]
      ,[ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      ,[QUANTITY]
      ,[CREATEDATE]
      ,[user_id]
      ,[RATE]
      ,[ref_no]
      ,[PART_NO_IFS]
      ,[DESCRIPTION_IFS]
      ,[UNIT_MEAS_IFS]
      ,[PART_UPDATE_BY]
      ,[position]
      ,[finish_type]
      ,[stampa_code]
      ,[bom_group]
      ,[OP_NO]
      ,[grade]
      ,[supp_code]
      ,[note]
      ,[pno]
      ,[basequantity]
      )
	  SELECT [sl]
      ,[BOM_NO]
      ,[APEX_SALES_PART]
      ,[LAST]
      ,[REVISION]
      ,[ALTERNATIVENO]
      ,[ELEMENT_ID]
      ,[ELEMENT_SECTION]
      ,[ELEMENT_CODE]
      ,[ELEMENT]
      ,[MATERIAL]
      ,[MATERIALDESC]
      ,[UOM]
      ,[QUANTITY]
      ,[CREATEDATE]
      ,[user_id]
      ,[RATE]
      ,[ref_no]
      ,[PART_NO_IFS]
      ,[DESCRIPTION_IFS]
      ,[UNIT_MEAS_IFS]
      ,[PART_UPDATE_BY]
      ,[position]
      ,[finish_type]
      ,[stampa_code]
      ,[bom_group]
      ,[OP_NO]
      ,[grade]
      ,[supp_code]
      ,[note]
      ,[pno]
      ,[basequantity]
	  FROM tbl_BOM where BOM_NO='$bom_no'";
        odbc_exec($conn, $q);
	}


/* BOM for MRP */

function BOM_for_MRP() {

    include('admin/connection.php');

    $bom_no = $_POST['BOM_ID'];
    ?>


    <div class="sidebar">
        <ul>				
            <li>
                <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
            </li><li>
                <a ><span id="bom_structure_search_criteria"><i class="fa fa-search fa-2x text-center"></i>  </a> </span>
            </li>
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>

            <span id="load"></span>
        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">

            <?php
            include('admin/connection.php');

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
            }
            ?>

            <div class="row-fluid">

                <div class="col-sm-8">
                    <div class="widget">
                        <div class="widget-title">
                            <div class="row">
                                <div class="col-sm-10">
                                    <strong>ARTICLE : </strong>
                                    <?php echo $APEX_SALES_PART; ?>
                                    <strong>LAST : </strong>
                                    <?php echo $LAST; ?>
                                    <strong>RIVISION : </strong>
                                    <?php echo $REVISION; ?>
                                    <strong>ALTERNATIVE :</strong>
                                    <?php echo $ALTERNATIVENO; ?>

                                </div>
                                <div class="col-sm-2">
                                    <form method="POST" action="mmain.php">
                                        <input type="hidden" name="sql" value="print_bom">
                                        <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>">
                                        <button type="submit" class="pull-right" > Printable</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="padded">
                            <span id="load"></span>
                            <div id="tabs">
                                <ul>

                                    <?php
                                    include('admin/connection.php');

                                    $sql = "
							select a.ELEMENT_SECTION ,b.code from
								dbo.tbl_BOM a
								left join
								tbl_element_section b
								on a.ELEMENT_SECTION=b.element_section
								WHERE a.BOM_NO=$bom_no
								group by a.ELEMENT_SECTION,b.code
								order by b.code";

                                    $rs = odbc_exec($conn_db, $sql);
                                    if (!$rs) {
                                        exit("Error in SQL" . $rs);
                                    }
                                    $section_array = array();
                                    while (odbc_fetch_row($rs)) {
                                        $section = trim(odbc_result($rs, "ELEMENT_SECTION"));

                                        echo '<li><a href="#' . mb_strtoupper($section) . '">' . mb_strtoupper($section) . '</a></li>';
                                        $section_array[] = mb_strtoupper($section);
                                    }
                                    ?>


                                </ul>



                                <!-- for dynamic tab sheet-->
                                <?php
                                foreach ($section_array as $key => $sec) {

                                    echo '<div id="' . $sec . '">
									<div class="row-fluid">
									<div class="col-xs-12 col-sm-12">
									';

                                    $sql = "SELECT * FROM tbl_BOM WHERE BOM_NO=$bom_no AND ELEMENT_SECTION='$sec' order by ELEMENT_CODE";

                                    $rs = odbc_exec($conn_db, $sql);
                                    if (!$rs) {
                                        exit("Error in SQL" . $rs);
                                    }
                                    $section_array = array();
                                    $total = odbc_num_rows($rs);
                                    echo '
													<div class="row bordered">
														<div class="col-xs-1 col-sm-1 " style=" text-align:center">
															<label>Total:' . $total . '</label>
														</div>
														<div class="col-xs-3 col-sm-3 " style="text-align:right">
															<label>Element</label>
														</div>
														<div class="col-xs-4 col-sm-4">
															<label>Material</label>
														</div>
														<div class="col-xs-2 col-sm-2">
															<label>Quantity</label>
														</div>
														<div class="col-xs-2 col-sm-2">
															<label>UM</label>
														</div>
													</div>
													
											<div class="row section">		
													';

                                    while (odbc_fetch_row($rs)) {
                                        $sl = odbc_result($rs, "element_id");
                                        $code = odbc_result($rs, "element_code");
                                        $element = odbc_result($rs, "element");
                                        $material = odbc_result($rs, "material");
                                        $um = odbc_result($rs, "uom");
                                        $quantity = odbc_result($rs, "QUANTITY");

                                        echo '
													<div class="row my-border" >
														
														<div class="col-xs-1 col-sm-1 label " style="text-align:right; background-color:#3E3e3e;">
															<input type="hidden" name="element_sl[]" value="' . $sl . '" />
															<label>' . $code . '</label>
															<input type="hidden" name="code' . $sl . '" value="' . $code . '" />
															<input type="hidden" name="section' . $sl . '" value="' . $sec . '" />
															<input type="hidden" name="element' . $sl . '" value="' . $element . '" />
														</div>
														<div class="col-xs-3 col-sm-3 label " style="text-align:right">
															<label>' . $element . '</label>
														</div>
														<div class="col-xs-4 col-sm-4">
														<div class="input-group">
															 ' . $material . '
															  
														</div>
															
														</div>
														<div class="col-xs-2 col-sm-2">
															' . round($quantity, 4) . '
														</div>
														<div class="col-xs-2 col-sm-2">
															' . $um . '
														</div>
													</div>'
                                        ;
                                    }


                                    echo '</div>
							</div>
							</div>
							</div>';
                                }
                                ?>
                                <!-- for dynamic tab sheet-->

                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="widget">
                        <div class="widget-title">
                            Image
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
                                <h3><?php echo $field_name; ?> :</h3>
                                <img id="<?php echo $field_name; ?>_img" src="<?php echo $file_path; ?>" alt=""  class="img-thumbnail img-responsive "   />
                                <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
            </form>
            <?php
        }

        /* BOM for MRP FORM END */

        function bom_print($bom_no) {

            $title = getcwd() . '\\bom_img\\';

            $query = "  SELECT tbl_BOM.BOM_NO, tbl_BOM.APEX_SALES_PART, tbl_BOM.LAST, tbl_bom_master.note, tbl_bom_master.mould_number
 FROM  tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no
 WHERE  tbl_bom_master.bom_no=$bom_no
 ORDER BY tbl_BOM.BOM_NO
 ";

            $filename = 'BOM';

            $daterange = "BOM";
            crystalreport($filename, $query, $title, $daterange);
        }

        function search_for_sample_ts_print() {

            ECHO '<div id="ts_list_for_sample" style="display:none">';

            include('admin/connection.php');
            $query = "SELECT b.TS_NO,b.CATEGORY,a.sample_order_id, a.sample_order_no, a.apex_sales_part, a.cust_name, a.last FROM [tbl_released_sample_info] a
			 ,tbl_technical_sheet b
			 where a.sample_order_id=b.REF_NO and a.BOM_no=b.BOM_NO and
			 a.release_status='COMPLETE'
			 order by b.sl";

            $rs = odbc_exec($conn_db, $query);
            echo '<div class="row-fluid">';
            echo '<div class="widget">';
            echo '<table class="table table-condensed table-datatable" id="datatable-1">
			<thead>
				<tr>
					<td>TS No</td>
					<td>Category</td>
					<td>Article</td>
					<td>Last</td>
					<td>Customer</td>
					<td>Action</td>
				</tr>
			</thead>
		  <tbdoy>
		  ';
            while (odbc_fetch_row($rs)) {
                echo '
			<tr>
				<td><a  href="mmain.php?m=P_S_TS&id=' . odbc_result($rs, "TS_NO") . '">' . odbc_result($rs, "TS_NO") . '</a></td>
				<td>' . odbc_result($rs, "CATEGORY") . '</td>
				<td>' . odbc_result($rs, "apex_sales_part") . '</td>
				<td>' . odbc_result($rs, "last") . '</td>
				<td>' . odbc_result($rs, "cust_name") . '</td>
				<td>
				<!--<a target="_blank" class="btn P_S_TS" id="' . odbc_result($rs, "TS_NO") . '"  href="mmain.php?m=P_S_TS&id=' . odbc_result($rs, "TS_NO") . '"><i class="fa fa-print"></i></a>-->
				<span class="btn P_S_TS" id="' . odbc_result($rs, "TS_NO") . '" ><i class="fa fa-print"></i></span>
					</td>
			</tr>
		';
            }
            echo '</tbody>
		</table>';

            echo '</div>
		</div>
		</div>
	';
            ?>

            <div id="sample_ts_print" style="display:none">
                <div id="result">
                </div>
            </DIV>
            <script>
                $(function () {
                    $("#ts_list_for_sample").dialog({
                        height: 'auto',
                        width: 'auto',
                        modal: true,
                        title: "SAMPLE LIST FOR TS"
                    });

                    $('body').on('click', '.P_S_TS', function () {
                        var id_val = $(this).attr('id');
                        $.ajax({
                            url: "ajax_sample_tech_print.php",
                            type: "POST",
                            data: {token: "sample_ts_print", id: id_val},
                            beforeSend: function () {
                                $("#sample_ts_print").dialog({
                                    height: 'auto',
                                    width: '100%',
                                    modal: true,
                                    title: "SAMPLE TS PRINT"
                                });
                                $("#result").html('<div><span class="pull-center"><i class="fa fa-spin fa-spinner fa-2x"></i>Loading....</span></div>');
                            },
                            success: function (result) {
                                $("#result").html(result);
                            }
                        });
                    });


                });
            </SCRIPT>	
            <?php
        }

        function ts_print_for_sample($TS_NO) {
            $title = getcwd() . '\\bom_img\\';
            $SQL = " SELECT *
            FROM   (tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
            WHERE tbl_technical_sheet.TS_NO='$TS_NO'
            ORDER BY tbl_technical_sheet.TS_NO
            ";

            $filename = 'TECHNICAL_SHEET1';
            $daterange = "TECHNICAL SHEET FOR SAMPLE";

            crystalreport($filename, $SQL, $title, $daterange);
            ?>

            <script>
                $(function () {
                    $("#sample_ts_print").dialog({
                        height: 'auto',
                        width: '100%',
                        modal: true,
                        title: "SAMPLE TS PRINT"
                    });
                });
            </SCRIPT>
            <?php
        }
        ?>



        <div id="bom_search_result_form" style="display:none;  width=100%;">

            <div class="row form-group">
                <div class="col-sm-12" style=" vertical-align: middle;">
                    <div class="text-center msg" style=" vertical-align: middle;">
                    </div>
                    <div id="bom_search_result_data" class="table-responsive" style="height: 400px; "></div>

                </div>
            </div>
        </div>



        <div id="dialog-form" style="display:none">

            <div class="row form-group">
                <div class="col-sm-12" style=" vertical-align: middle;">
                    <div id="msg" class="text-center" style=" vertical-align: middle;"></div>
                    <select multiple id="selection" >
                    </select>
                </div>
            </div>
        </div>

        <script type="text/javascript">

            function DemoSelect2() {
                $('#cust_name').select2();
                $('#confirm_status').select2();
                $('#order_type').select2();
                $('#priority').select2();
                $('#currency').select2();
                //$('#apex_sales_part').select();
            }

            function AllTables() {
                TestTable1();
                TestTable2();
                TestTable3();
                LoadSelect2Script(MakeSelect2);
            }
            function MakeSelect2() {
                //$('select').select2();
                $('.dataTables_filter').each(function () {
                    $(this).find('label input[type=text]').attr('placeholder', 'Search');
                });
            }


            $(document).ready(function () {

                 var site = "<?php echo $_SESSION['SITE']; ?>";
                console.log(site);

                LoadDataTablesScripts(AllTables);

                LoadSelect2Script(DemoSelect2);

                // Load TimePicker plugin and callback all time and date pickers
                LoadTimePickerScript(AllTimePickers);
                // Create jQuery-UI tabs
                $("#tabs").tabs();
                // Sortable for elements
                $(".sort").sortable({
                    items: "div.col-sm-2",
                    appendTo: 'div.box-content'
                });
                // Droppable for example of trash
                $(".drop div.col-sm-2").draggable({containment: '.dropbox'});
                $('#trash').droppable({
                    drop: function (event, ui) {
                        $(ui.draggable).remove();
                    }
                });
                var icons = {
                    header: "ui-icon-circle-arrow-e",
                    activeHeader: "ui-icon-circle-arrow-s"
                };
                // Make accordion feature of jQuery-UI
                $("#accordion").accordion({icons: icons});
                // Create UI spinner
                $("#ui-spinner").spinner();
                // Add Drag-n-Drop to boxes
                WinMove();

                /*
                 * Order Form Submit
                 */

                $("#order_form").submit(function (event) {

                    var r = confirm("Do you want to Save this order id?");
                    if (r == true) {

                        if ($("#apex_sales_part").val() == "") {
                            alert("Apex Sales Part is required");
                            event.preventDefault();
                        } else {
                            return;
                        }
                    }

                });



                // Search Order

                $("#q").keyup(function () {
                    var q = $(this).val();
                    var t = $("#top").val();

                    $.get("results.php?q=" + q + "&field=" + t, function (data) {
                        if (q) {
                            $(".results").html(data);
                        } else {
                            $(".results").html("");
                        }
                    });
                });


                /*
                 *Released form submit
                 */
                $("#im_order_release").submit(function (event) {
                    var id = $("#ord_id").val();
                    var imstatus = $("#im_status").val();
                    if (imstatus == "RELEASED") {
                        var m = "Order id : " + id + " already released. Do you want to release append it?";
                    } else {
                        var m = "Do you want to release the order id : " + id + "?";
                    }
                    var r = confirm(m);
                    if (r == true) {
                        return;
                    }


                    //$( "span" ).text( "Not valid!" ).show().fadeOut( 1000 );
                    event.preventDefault();
                });


                $('#order_details').fadeOut('first');

                $('#ord_id').on("change", function () {
                    var q = $(this).val();
                    var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
                    $('#order_details').fadeOut('first');
                    $.get("im_order.php?order_id=" + q + "&user_id=" + user_id, function (data) {
                        if (q) {

                            $(".results").html(data);
                            $('#order_details').fadeIn('slow');
                        } else {

                            $(".results").html("");

                        }
                    });
                });


                // search result
                $('#result_order_details').fadeOut('first');

                $.fn.delayKeyup = function (callback, ms) {
                    var timer = 0;
                    var el = $(this);
                    $(this).keyup(function () {
                        clearTimeout(timer);
                        timer = setTimeout(function () {
                            callback(el)
                        }, ms);
                    });
                    return $(this);
                };


                $('#search').delayKeyup(function (el) {

                    // alert(el.val());
                    var q = el.val();
                    var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
                    var field_name = $('#field_name').val();
                    var input = "input=" + q + "&user_id=" + user_id + "&field_name=" + field_name;

                    $('#result_order_details').fadeOut('');

                    $.get("order_search_result.php?" + input, function (data) {
                        if (q) {
                            $("#search_result").html(data);
                            $('#result_order_details').fadeIn();
                        } else {
                            $("#search_result").html("");
                        }
                    });
                }, 1500);


                $('#article').change(function () {
                    var src = $(this).val();
                    $("#last").val(src);

                    $.ajax({
                        url: 'ajax.php', //the script to call to get data          
                        type: 'POST',
                        data: {name: src, chk: "last"}, //you can insert url argumnets here to pass to api.php
                        //for example "id=5&parent=6"
                        dataType: 'json', //data format      
                        success: function (data)          //on recieve of reply
                        {
                            var x = data.old;           //get name
                            var y = data.rtnlast;           //get name
                            $("#old_apex_aritcle").val(x);
                            $("#last").val(y);
                        }

                    });

                });

            });

            $('body').on('keypress', '#hidden_article', function (event) {
                var x = event.which;
                if (x == 32) {

                    var v = $(this).val();
                    var n = 'apex_sales_part';
                    var fid = $(this).attr('id');

                    var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                    var cri = n + " LIKE '" + v + "%'";
                    search_helper(data_src, cri, n, fid);
                    $('#search_val').show();
                    return false;
                }
            });

            $('body').on('blur', '#hidden_article', function () {

                var va = $(this).val();
                var na = 'apex_sales_part';

                var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                var cri = na + " = '" + va + "'";
                var trnfield = "last";
                var fid = "hidden_last";
                var result = ajax_ReturnField_Value(data_src, cri, trnfield, fid);

                var old_apex_article = "old_apex_article";
                var old = ajax_ReturnField_Value(data_src, cri, "old_apex_article", old_apex_article);

                console.log(result);

            });





            /* 	
             $('body').on('keypress', '.material', function(event) {
             
             var x= event.which;
             
             if (x==32){
             
             var n1=$('#apex_sales_part').attr('name');
             var v1=$('#apex_sales_part').val();
             var v2=$(this).val();
             var returnfield='material';
             var field_id=$(this).attr('id');
             var dataSource='<?php echo base64_encode("[tbl_mapped_material]"); ?>';
             var condition=" (material+OLD_PART_CODE)  like '%"+v2+"%'";
             
             search_helper(dataSource,condition,returnfield,field_id);
             $('#search_val').show();
             return false;
             }
             
             }); */

            $('body').on('keypress', '.material', function (event) {

                var x = event.which;
               // var site = 'jtunt';
                if (x == 32) {

                    var site = $("#site").val();//'jtunt';

                    var n1 = $('#apex_sales_part').attr('name');
                    var v1 = $('#apex_sales_part').val();
                    var v2 = $(this).val().trim();

                    var returnfield = "PART_NO,DESCRIPTION";

                    var field_id = $(this).attr('id');
                    // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
                    //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                    var condition = "  UPPER(PART_NO)  like UPPER('" + v2 + "%') and site='"+site+"'";

                    search_helper_ifs(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();

                    return false;
                }



                //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

            });



            $('body').on('blur', '.material', function (event) {
                // var site = "<?php echo $_SESSION['SITE']; ?>";
              //   console.log("Site from 3847 - "+ site);
               // var site = 'jtunt';
                var des_id = $(this).attr('id').split("_", 2);
                var materialdesc_id = "MATERIALDESC_" + des_id[1];
                var uom_id = "um" + des_id[1];
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("material_list"); ?>';
                 var condition = "  UPPER(PART_NO)  like UPPER('" + new_val + "%') and site='"+site+"'";
              //  ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "DESCRIPTION", materialdesc_id);
                ajax_ReturnField_Value_ifs(dataSource, condition, "DESCRIPTION", materialdesc_id);
               // ajax_ReturnField_Value_ifs(dataSource, "PART_NO='" + new_val + "'", "UNIT_MEAS", uom_id);
                ajax_ReturnField_Value_ifs(dataSource, condition, "UNIT_MEAS", uom_id);


                if (new_val != "") {
                    $(this).closest('tr').find('input').css("background-color", "#F7F7F6");
                } else {
                    $(this).closest('tr').find('input').css("background-color", "");
                }

            });



            $('body').on('click', '.btn-material', function (event) {
               

                var x = event.which;

                var n1 = $('#apex_sales_part').attr('name');
                var v1 = $('#apex_sales_part').val();
                var v2 = $(this).val();

                var returnfield = "PART_NO,DESCRIPTION";

                var des_id = $(this).attr('id').split("_", 2);
                var field_id = "material_" + des_id[1];

                // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                var dataSource = '<?php echo base64_encode("material_list"); ?>';
                //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                var condition = "";

                search_helper_ifs(dataSource, condition, returnfield, field_id);
                $('#search_val').show();
                $('#' + field_id).focus();

                return false;

            });



            $('body').on('keypress', '.MATERIALDESC', function (event) {
                 var site = $("#site").val();
                var x = event.which;

                if (x == 32) {

                    var n1 = $('#apex_sales_part').attr('name');
                    var v1 = $('#apex_sales_part').val();
                    var v2 = $(this).val().trim();

                    console.log(v2);


                    var returnfield = "DESCRIPTION,PART_NO";

                    var field_id = $(this).attr('id');
                    // var dataSource='<?php echo base64_encode("inventory_part"); ?>';
                    var dataSource = '<?php echo base64_encode("material_list"); ?>';
                    //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                    var condition = "  UPPER(DESCRIPTION)  like UPPER('%" + v2 + "%') and site='"+site+"'";

                    search_helper_ifs(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();

                    return false;
                }



                //ajax_ReturnField_Value_ifs(source,condition,returnfield,fid);

            });

            $('body').on('blur', '.MATERIALDESC', function (event) {
                var mat_id = $(this).attr('id').split("_", 2);
                var materiald_id = "material_" + mat_id[1];
                var uom_id = "um" + mat_id[1];
                var new_val = $(this).val();
                var dataSource = '<?php echo base64_encode("material_list"); ?>';

                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "PART_NO", materiald_id);
                ajax_ReturnField_Value_ifs(dataSource, "DESCRIPTION='" + new_val + "'", "UNIT_MEAS", uom_id);
            });


            // Position Search Helper
            $('body').on('keypress', '.position', function (event) {
                var x = event.which;
                if (x == 32) {
                    var v2 = $(this).val().trim();
                    var returnfield = "position";
                    var field_id = $(this).attr('id');
                    var dataSource = '<?php echo base64_encode("tbl_BOM_material_position"); ?>';
                    var condition = "  UPPER(position)  like UPPER('%" + v2 + "%')";
                    search_helper(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();
                    return false;
                }
            });


            // Finish Type Search Helper
            $('body').on('keypress', '.finish_type', function (event) {
                var x = event.which;
                if (x == 32) {
                    var v2 = $(this).val().trim();
                    var returnfield = "finish_type";
                    var field_id = $(this).attr('id');
                    var dataSource = '<?php echo base64_encode("tbl_BOM_material_finish_type"); ?>';
                    var condition = "  UPPER(finish_type)  like UPPER('%" + v2 + "%')";
                    search_helper(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();
                    return false;
                }
            });


            // Stampa Code Search Helper

            $('body').on('keypress', '.stampa_code', function (event) {
                var x = event.which;
                if (x == 32) {
                    var v2 = $(this).val().trim();
                    var returnfield = "stampa_code";
                    var field_id = $(this).attr('id');
                    var dataSource = '<?php echo base64_encode("tbl_BOM_material_stampa_code"); ?>';
                    var condition = "  UPPER(stampa_code)  like UPPER('%" + v2 + "%')";
                    search_helper(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();
                    return false;
                }
            });



            // OP No Code Search Helper

            $('body').on('keypress', '.op_no', function (event) {
                var x = event.which;
                if (x == 32) {

                    var v2 = $(this).val().trim();

                    var n1 = $('#apex_sales_part').attr('name');
                    var v1 = $('#apex_sales_part').val();
                    var v2 = $(this).val().trim();

                    console.log(v2);


                    var returnfield = "OPERATION_NO,OPERATION_DESCRIPTION";

                    var field_id = $(this).attr('id');
                    var dataSource = '<?php echo base64_encode("tbl_operation_routing"); ?>';
                    //var condition=" CONTRACT='UNIT1' and ACCOUNTING_GROUP in ('RM','SFG') AND  upper(DESCRIPTION)  like upper('%"+v2+"%')";
                    var condition = "  UPPER(OPERATION_DESCRIPTION)  like UPPER('%" + v2 + "%')";

                    search_helper_ifs(dataSource, condition, returnfield, field_id);
                    $('#search_val').show();
                    return false;
                }
            });




            /* GET Rivision no */

            $('body').on('change', '#apex_sales_part', function () {

                $("#str_revision").empty();
                $("#str_last").val('');
                var apex_sales_part = $(this).val();

                $.ajax({
                    url: "ajax_product_structure.php",
                    type: "POST",
                    data: {PART_NO: apex_sales_part, token: "get_revision"},
                    beforeSend: function () {
                        $('#load').fadeIn();
                        $('#load').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i>');
                    },
                    success: function (result) {


                        $('#load').fadeOut('');
                        var x = '<option></option>';
                        //$("#str_revision").append(x);
                        $("#str_revision").append(result);

                    }
                });

                var va = $(this).val();
                var na = 'apex_sales_part';
                var old_apex_article = "old_apex_article";
                var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                var cri = na + " = '" + va + "'";
                var old = ajax_ReturnField_Value(data_src, cri, "old_apex_article", old_apex_article);

                $("#old_apex_article").val(old);


                $.ajax({
                    url: "ajax_last_article.php",
                    type: "GET",
                    data: {apex_sales_part: apex_sales_part, token: "get_revision"},
                    success: function (result) {
                        $("#str_last").val(result);
                        $("#last_span").html(result);
                        $("#hidden_last").val(result);

                    }
                });


            });

            $('body').on('change', '#str_revision', function () {

                $("#str_alternate").empty();
                var revision = $(this).val();
                var apex_sales_part = $('#apex_sales_part').val();
                console.log(revision);
                $.ajax({
                    url: "ajax_product_structure.php",
                    type: "POST",
                    data: {PART_NO: apex_sales_part, ENG_CHG_LEVEL: revision, token: "get_alternet"},
                    beforeSend: function () {
                        $('#load').fadeIn();
                        $('#load').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i>');
                    },
                    success: function (result) {
                        $('#load').fadeOut();

                        var x = '<option></option>';
                        $("#str_alternate").append(x);
                        $("#str_alternate").append(result);

                    }
                });
            });

            $('body').on('change', '#str_alternate', function () {

                var alternate = $(this).val();
                console.log(alternate);
                var revision = $('#str_revision').val();
                var apex_sales_part = $('#apex_sales_part').val();
                $('.clr').val('');

                $.ajax({
                    url: "ajax_product_structure.php",
                    type: "POST",
                    data: {PART_NO: apex_sales_part, ENG_CHG_LEVEL: revision, ALTERNATIVE_NO: alternate, token: "get_material"},
                    dataType: 'json',
                    beforeSend: function () {
                        $('#load').fadeIn();
                        $('#load').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i>');
                    },
                    success: function (result) {
                        $('#load').fadeOut('');

                        $.each(result, function (index, element) {

                            var field_id = element.SECTION + element.CODE;

                            if (element.INFO1 != '') {
                                switch (element.INFO1) {
                                    case 11:
                                        $('#CUTTING1').val(element.MATERIAL);
                                        $('#quantity1').val(element.QUANTITY);
                                        $('#um1').val(element.UOM);
                                        break;
                                    case 12:
                                        $('#CUTTING2').val(element.MATERIAL);
                                        $('#quantity2').val(element.QUANTITY);
                                        $('#um2').val(element.UOM);
                                        break;
                                    case 13:
                                        $('#CUTTING3').val(element.MATERIAL);
                                        $('#quantity3').val(element.QUANTITY);
                                        $('#um3').val(element.UOM);
                                        break;
                                    case 14:
                                        $('#CUTTING4').val(element.MATERIAL);
                                        $('#quantity4').val(element.QUANTITY);
                                        $('#um4').val(element.UOM);
                                        break;
                                    case 21:
                                        $('#CUTTING6').val(element.MATERIAL);
                                        $('#quantity6').val(element.QUANTITY);
                                        $('#um6').val(element.UOM);
                                        break;
                                }
                            } else {
                                $('#' + field_id).val(element.MATERIAL);
                                $('#quantity' + element.SL).val(element.QUANTITY);
                                $('#um' + element.SL).val(element.UOM);
                            }
                        });


                    }
                });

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
                if (charCode != 46 && charCode > 31
                        && (charCode < 48 || charCode > 57))
                    return false;
                else
                    return true;
            }


            // attachment clear			
            function remove_item(control_id, button_id) {

                var control = $("#" + control_id);

                $("#" + button_id).on("click", function () {
                    control.replaceWith(control = control.clone(true));
                    order_submit.submit();
                    $("#" + control_id).focus();

                    //For IE
                    $(control).replaceWith($("#myFile").clone(true));
                    //For other browsers
                    $(control).val("");

                });


            }
            ;
            // end attachment clear

            function IMGreadURL(input, output) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#' + output)
                                .attr('src', e.target.result)

                        // .width('auto')
                        // .height(350);
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }



        </script>
        <?php

        function e_mail($to, $cc, $subject, $body) {

                ini_set('smtp_port', 465);
                                    ini_set('SMTP', 'mail.apexfootwearltd.com');
                                    ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');

            $email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
            $email_subject = $subject;
            $email_message = $body;
            $email_to = $to;
            $headers = "From: " . $email_from . "\r\n";
            $headers .= 'Cc: ' . $cc . "\r\n";
//            $headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
//		$headers .= 'Bcc: qnhossain@apexfootwearltd.com' . "\r\n";
            $headers .= 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
            $ok = @mail($email_to, $email_subject, $email_message, $headers);

            if ($ok) {
                return true;
            } else {
                return false;
            }
        }

 function bom_change_details($bom_no) {



            $style = "<style>
                table, td, th {    
                    border: 1px solid #ddd;
                    text-align: center;
                }

                table {
                    border-collapse: collapse;
                    width: 100%;
                }

                th, td {
                    padding: 5px;
                }
                </style>
                ";


            include("admin/connection.php");

            $user_id = $_SESSION['SESS_MEMBER_ID'];
            $change_date=date("Y-m-d h:i:s");
            $e_message = '';
            $e_message.=$style;


            

            $sql2 = "SELECT DISTINCT(a.ELEMENT) ELEMENT FROM 
                    (SELECT ELEMENT from [tbl_BOM]  where bom_no='$bom_no'
                    UNION ALL
                    SELECT ELEMENT from [tbl_BOM_check_point]  where bom_no='$bom_no') a";
            $r = odbc_exec($conn_db, $sql2);
            $r1 = odbc_exec($conn_db, $sql2);
            while (odbc_fetch_row($r)) {
                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_M"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_M"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_F"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_F"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_P"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_P"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_S"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_S"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_Q"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_Q"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_U"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_U"] = '';
                
                 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_OP"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_OP"] = '';

                 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_G"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_G"] = '';
            }

            $b = "SELECT * from [tbl_BOM]  where bom_no=$bom_no";
            $new = odbc_exec($conn_db, $b);

            while (odbc_fetch_row($new)) {
                $all_element[odbc_result($new, "ELEMENT")]["NEW_M"] = trim(odbc_result($new, "MATERIAL"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_P"] = trim(odbc_result($new, "position"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_F"] = trim(odbc_result($new, "finish_type"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_S"] = trim(odbc_result($new, "stampa_code"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_Q"] = round(odbc_result($new, "QUANTITY"),5);
                $all_element[odbc_result($new, "ELEMENT")]["NEW_U"] = trim(odbc_result($new, "UOM"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_OP"] = trim(odbc_result($new, "op_no"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_G"] = trim(odbc_result($new, "grade"));
            }

      echo      $c = "SELECT * from [tbl_BOM_check_point]  where bom_no=$bom_no";
            $old = odbc_exec($conn_db, $c);

            while (odbc_fetch_row($old)) {
                $all_element[odbc_result($old, "ELEMENT")]["OLD_M"] = trim(odbc_result($old, "MATERIAL"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_P"] = trim(odbc_result($old, "position"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_F"] = trim(odbc_result($old, "finish_type"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_S"] = trim(odbc_result($old, "stampa_code"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_Q"] = round(odbc_result($old, "QUANTITY"),3);
                $all_element[odbc_result($old, "ELEMENT")]["OLD_U"] = trim(odbc_result($old, "UOM"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_OP"] = trim(odbc_result($old, "op_no"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_G"] = trim(odbc_result($old, "grade"));
            }

            $table = '
                    <table style="text-align: center; padding:3px; border:1px; width:100%">
<thead>                    
<tr>
                            <th rowspan="2">Element</th>
                            <th colspan="2">Material</th>
                            <th colspan="2">Position</th>
                            <th colspan="2">Finish Type</th>
                            <th colspan="2">Stampa Code</th>
                            <th colspan="2">Qty</th>
                            <th colspan="2">UOM</th>
                            <th colspan="2">OP NO</th>
                            <th colspan="2">Grade/th>
                    </tr>
                    <tr>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                    </tr>
</thead>
<tbody>
';


            $aa = 0;

            $total_inv_val="";

            $loop_count=0;
foreach ($all_element as $key => $val) {
                $aa++;
                $chk = 0;
                $row = "";
                $INS_VAL="";
                // Material Check
                if ($val["NEW_M"] != $val["OLD_M"]) {
                    $row.= '<tr>
            <th>' . $key . '</td>
            <td style="color:green">' . $val["NEW_M"] . '</td>
            <td style="color:red">' . $val["OLD_M"] . '</td>';
             $INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                    $chk = 1;
                } else if ($val["NEW_M"] == $val["OLD_M"]) {
                    $row.= '<tr>
            <td>' . $key . '</td>
            <td colspan=2>' . $val["NEW_M"] . '</td>';
             $INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                }

                // position
                if ($val["NEW_P"] != $val["OLD_P"]) {
                    $chk = 1;
                    $row.='
            <td style="color:green">' . $val["NEW_P"] . '</td>
            <td style="color:red">' . $val["OLD_P"] . '</td>';

            $INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;

                } else if ($val["NEW_P"] == $val["OLD_P"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_P"] . '</td>';

            $INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;
                }


                // Finish Type
                if ($val["NEW_F"] != $val["OLD_F"]) {
                    $chk = 1;
                    $row.='
            <td style="color:green">' . $val["NEW_F"] . '</td>
            <td style="color:red">' . $val["OLD_F"] . '</td>';

            $INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;

                } else if ($val["NEW_F"] == $val["OLD_F"]) {
                    $row.='
            <td colspan=2>' . $val["NEW_F"] . '</td>';

            $INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;
                }

                // Stampa code
                if ($val["NEW_S"] != $val["OLD_S"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_S"] . '</td>
            <td style="color:red">' . $val["OLD_S"] . '</td>';

            $INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;

                } else if ($val["NEW_S"] == $val["OLD_S"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_S"] . '</td>';

            $INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;
                }

                // Qty
                if ($val["NEW_Q"] != $val["OLD_Q"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_Q"] . '</td>
            <td style="color:red">' . $val["OLD_Q"] . '</td>';

            $INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;

                } else if ($val["NEW_Q"] == $val["OLD_Q"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_Q"] . '</td>';

            $INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;
                }


                // UOM
                if ($val["NEW_U"] != $val["OLD_U"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_U"] . '</td>
            <td style="color:red">' . $val["OLD_U"] . '</td>';

            $INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;

                } else if ($val["NEW_U"] == $val["OLD_U"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_U"] . '</td>';

            $INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;
                }


                // OP
                if ($val["NEW_OP"] != $val["OLD_OP"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_OP"] . '</td>
            <td style="color:red">' . $val["OLD_OP"] . '</td>';

            $INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;

                } else if ($val["NEW_OP"] == $val["OLD_OP"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_OP"] . '</td>';

            $INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;
                }



                // GRADE
                if ($val["NEW_G"] != $val["OLD_G"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_G"] . '</td>
            <td style="color:red">' . $val["OLD_G"] . '</td>';

            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."')," ;


                } else if ($val["NEW_G"] == $val["OLD_G"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_G"] . '</td>';

            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."')," ;

                }

                $row.='</tr>';

                if ($chk == 1) {
                    $table.=$row;
                    $total_inv_val.=$INS_VAL;
                }

                $chk = 0;
            }
            $table.='</tbody></table>';

            if($total_inv_val!=""){
                $total_inv_val=rtrim($total_inv_val,",");
               $qry="INSERT INTO [tbl_BOM_CHANGES](
                        [BOM_NO],[user_id],[CHANGEDATE] ,[ELEMENT]
                      ,[MATERIAL_OLD]
                      ,[MATERIAL_NEW]
                      ,[position_OLD]
                      ,[position_NEW]
                      ,[finish_type_OLD]
                      ,[finish_type_NEW]
                      ,[stampa_code_OLD]
                      ,[stampa_code_NEW]
                      ,[QUANTITY_OLD]
                      ,[QUANTITY_NEW]
                      ,[UOM_OLD]
                      ,[UOM_NEW]
                      ,[OP_NO_OLD]
                      ,[OP_NO_NEW]
                      ,[grade_OLD]
                      ,[grade_NEW]) VALUES ".$total_inv_val;
                odbc_exec($conn_db, $qry);
            }


             $e_message.=$table;
            return $e_message;

        }
        function bom_change_details2($bom_no) {

            $style = "<style>
                table, td, th {    
                    border: 1px solid #ddd;
                    text-align: center;
                }

                table {
                    border-collapse: collapse;
                    width: 100%;
                }

                th, td {
                    padding: 5px;
                }
                </style>
                ";


            include("admin/connection.php");

            $user_id = $_SESSION['SESS_MEMBER_ID'];
            $e_message = '';
            $e_message.=$style;
            $change_date=date("Y-m-d h:i:s");
            

            $sql2 = "SELECT DISTINCT(a.ELEMENT) ELEMENT FROM 
                    (SELECT ELEMENT from [tbl_BOM]  where bom_no='$bom_no'
                    UNION ALL
                    SELECT ELEMENT from [tbl_BOM_check_point]  where bom_no='$bom_no') a";
            $r = odbc_exec($conn_db, $sql2);
            $r1 = odbc_exec($conn_db, $sql2);
            while (odbc_fetch_row($r)) {
                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_M"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_M"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_F"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_F"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_P"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_P"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_S"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_S"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_Q"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_Q"] = '';

                $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_U"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_U"] = '';
				
				 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_OP"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_OP"] = '';

                 $all_element[trim(odbc_result($r, "ELEMENT"))]["NEW_G"] = '';
                $all_element[trim(odbc_result($r, "ELEMENT"))]["OLD_G"] = '';
            }

            $b = "SELECT * from [tbl_BOM]  where bom_no=$bom_no";
            $new = odbc_exec($conn_db, $b);

            while (odbc_fetch_row($new)) {
                $all_element[odbc_result($new, "ELEMENT")]["NEW_M"] = trim(odbc_result($new, "MATERIAL"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_P"] = trim(odbc_result($new, "position"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_F"] = trim(odbc_result($new, "finish_type"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_S"] = trim(odbc_result($new, "stampa_code"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_Q"] = round(odbc_result($new, "QUANTITY"),5);
                $all_element[odbc_result($new, "ELEMENT")]["NEW_U"] = trim(odbc_result($new, "UOM"));
				$all_element[odbc_result($new, "ELEMENT")]["NEW_OP"] = trim(odbc_result($new, "op_no"));
                $all_element[odbc_result($new, "ELEMENT")]["NEW_G"] = trim(odbc_result($new, "grade"));
            }

            $c = "SELECT * from [tbl_BOM_check_point]  where bom_no=$bom_no";
            $old = odbc_exec($conn_db, $c);

            while (odbc_fetch_row($old)) {
                $all_element[odbc_result($old, "ELEMENT")]["OLD_M"] = trim(odbc_result($old, "MATERIAL"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_P"] = trim(odbc_result($old, "position"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_F"] = trim(odbc_result($old, "finish_type"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_S"] = trim(odbc_result($old, "stampa_code"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_Q"] = round(odbc_result($old, "QUANTITY"),3);
                $all_element[odbc_result($old, "ELEMENT")]["OLD_U"] = trim(odbc_result($old, "UOM"));
				$all_element[odbc_result($old, "ELEMENT")]["OLD_OP"] = trim(odbc_result($old, "op_no"));
                $all_element[odbc_result($old, "ELEMENT")]["OLD_G"] = trim(odbc_result($old, "grade"));
            }

            $table = '
                    <table style="text-align: center; padding:3px; border:1px; width:100%">
<thead>                    
<tr>
                            <th rowspan="2">Element</th>
                            <th colspan="2">Material</th>
                            <th colspan="2">Position</th>
                            <th colspan="2">Finish Type</th>
                            <th colspan="2">Stampa Code</th>
                            <th colspan="2">Qty</th>
                            <th colspan="2">UOM</th>
							<th colspan="2">OP NO</th>
                            <th colspan="2">Grade/th>
                    </tr>
                    <tr>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
							<th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                            <th style="color:green">NEW</th>
                            <th style="color:red">OLD</th>
                    </tr>
</thead>
<tbody>
';


            $aa = 0;

             $total_inv_val="";

            foreach ($all_element as $key => $val) {
                $aa++;
                $chk = 0;
                $row = "";
                $INS_VAL="";
                // Material Check
                if ($val["NEW_M"] != $val["OLD_M"]) {
                    $row.= '<tr>
			<th>' . $key . '</td>
			<td style="color:green">' . $val["NEW_M"] . '</td>
			<td style="color:red">' . $val["OLD_M"] . '</td>';
             $INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                    $chk = 1;
                } else if ($val["NEW_M"] == $val["OLD_M"]) {
                    $row.= '<tr>
			<td>' . $key . '</td>
			<td colspan=2>' . $val["NEW_M"] . '</td>';
             $INS_VAL.="('".$bom_no."','".$user_id."','".$change_date."','".$key."','".$val["OLD_M"]."','".$val["NEW_M"]."'," ;
                }

                // position
                if ($val["NEW_P"] != $val["OLD_P"]) {
                    $chk = 1;
                    $row.='
			<td style="color:green">' . $val["NEW_P"] . '</td>
			<td style="color:red">' . $val["OLD_P"] . '</td>';

            $INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;

                } else if ($val["NEW_P"] == $val["OLD_P"]) {
                    $row.= '
			<td colspan=2>' . $val["NEW_P"] . '</td>';

            $INS_VAL.="'".$val["OLD_P"]."','".$val["NEW_P"]."'," ;
                }


                // Finish Type
                if ($val["NEW_F"] != $val["OLD_F"]) {
                    $chk = 1;
                    $row.='
			<td style="color:green">' . $val["NEW_F"] . '</td>
			<td style="color:red">' . $val["OLD_F"] . '</td>';

            $INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;

                } else if ($val["NEW_F"] == $val["OLD_F"]) {
                    $row.='
			<td colspan=2>' . $val["NEW_F"] . '</td>';

            $INS_VAL.="'".$val["OLD_F"]."','".$val["NEW_F"]."'," ;
                }

                // Stampa code
                if ($val["NEW_S"] != $val["OLD_S"]) {
                    $chk = 1;
                    $row.= '
			<td style="color:green">' . $val["NEW_S"] . '</td>
			<td style="color:red">' . $val["OLD_S"] . '</td>';

            $INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;

                } else if ($val["NEW_S"] == $val["OLD_S"]) {
                    $row.= '
			<td colspan=2>' . $val["NEW_S"] . '</td>';

            $INS_VAL.="'".$val["OLD_S"]."','".$val["NEW_S"]."'," ;
                }

                // Qty
                if ($val["NEW_Q"] != $val["OLD_Q"]) {
                    $chk = 1;
                    $row.= '
			<td style="color:green">' . $val["NEW_Q"] . '</td>
			<td style="color:red">' . $val["OLD_Q"] . '</td>';

            $INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;

                } else if ($val["NEW_Q"] == $val["OLD_Q"]) {
                    $row.= '
			<td colspan=2>' . $val["NEW_Q"] . '</td>';

            $INS_VAL.="'".$val["OLD_Q"]."','".$val["NEW_Q"]."'," ;
                }


                // UOM
                if ($val["NEW_U"] != $val["OLD_U"]) {
                    $chk = 1;
                    $row.= '
			<td style="color:green">' . $val["NEW_U"] . '</td>
			<td style="color:red">' . $val["OLD_U"] . '</td>';

            $INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;

                } else if ($val["NEW_U"] == $val["OLD_U"]) {
                    $row.= '
			<td colspan=2>' . $val["NEW_U"] . '</td>';

            $INS_VAL.="'".$val["OLD_U"]."','".$val["NEW_U"]."'," ;
                }


                // OP
                if ($val["NEW_OP"] != $val["OLD_OP"]) {
                    $chk = 1;
                    $row.= '
			<td style="color:green">' . $val["NEW_OP"] . '</td>
			<td style="color:red">' . $val["OLD_OP"] . '</td>';

            $INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;

                } else if ($val["NEW_OP"] == $val["OLD_OP"]) {
                    $row.= '
			<td colspan=2>' . $val["NEW_OP"] . '</td>';

            $INS_VAL.="'".$val["OLD_OP"]."','".$val["NEW_OP"]."'," ;
                }



                // GRADE
                if ($val["NEW_G"] != $val["OLD_G"]) {
                    $chk = 1;
                    $row.= '
            <td style="color:green">' . $val["NEW_G"] . '</td>
            <td style="color:red">' . $val["OLD_G"] . '</td>';

            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."'," ;


                } else if ($val["NEW_G"] == $val["OLD_G"]) {
                    $row.= '
            <td colspan=2>' . $val["NEW_G"] . '</td>';

            $INS_VAL.="'".$val["OLD_G"]."','".$val["NEW_G"]."')," ;

                }

                $row.='</tr>';

                if ($chk == 1) {
                    $table.=$row;
                    $total_inv_val.=$INS_VAL;
                }

                $chk = 0;
            }
            $table.='</tbody></table>';

            if($total_inv_val!=""){
                $total_inv_val=rtrim($total_inv_val,",");
              $qry="INSERT INTO [tbl_BOM_CHANGES](
                        [BOM_NO],[user_id],[CHANGEDATE] ,[ELEMENT]
                      ,[MATERIAL_OLD]
                      ,[MATERIAL_NEW]
                      ,[position_OLD]
                      ,[position_NEW]
                      ,[finish_type_OLD]
                      ,[finish_type_NEW]
                      ,[stampa_code_OLD]
                      ,[stampa_code_NEW]
                      ,[QUANTITY_OLD]
                      ,[QUANTITY_NEW]
                      ,[UOM_OLD]
                      ,[UOM_NEW]
                      ,[OP_NO_OLD]
                      ,[OP_NO_NEW]
                      ,[grade_OLD]
                      ,[grade_NEW]) VALUES ".$total_inv_val;
                odbc_exec($conn_db, $qry);
            }


            $e_message.=$table;
            return $e_message;
        }

        function bom_change_email($bom_no) {
            ?>
            <style type="text/css">
                table.gridtable {
                    font-family: verdana,arial,sans-serif;
                    font-size:11px;
                    color:#333333;
                    border-width: 1px;
                    border-color: #666666;
                    border-collapse: collapse;
                }
                table.gridtable th {
                    border-width: 1px;
                    padding: 8px;
                    border-style: solid;
                    border-color: #666666;
                    background-color: #dedede;
                }
                table.gridtable td {
                    border-width: 1px;
                    padding: 8px;
                    border-style: solid;
                    border-color: #666666;
                    background-color: #ffffff;
                }
            </style>

            <?php
            include('admin/connection.php');

            $sql = "SELECT[sl]
                    ,[user_id]
                    ,[user_name]
                    ,[user_pass]
                    ,[user_email]
                    ,[user_level]
                    ,[user_area]
                FROM [tbl_user]
                WHERE user_area in('OM','MRP Admin','MRP User','IM','PD','Costing')
                AND (user_email is not null and ltrim(rtrim(user_email)) !='')
                ";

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

//$cc	= "abid@apexpharmabd.com, abid06@outlook.com";
//$cc	= "abid@apexpharmabd.com";

            $to = $_SESSION['SESS_EMAIL'];
//$to="abid06@gmail.com";
            $to_name = $_SESSION['SESS_NAME'];
            $table_data = '';

            $email_message = 'Dear OM/MRP Team,<br/><br/>
User ' . $to_name . ' has made the following change(s) in  <strong>BOM. ' . $bom_no . '</strong><br/>';


            $change = bom_change_details($bom_no);

            echo $change;
            $email_message = $email_message . $change;

            $qry = "select order_id,ord.sample_order_no, shop_order_no,ord.apex_sales_part, ord.cust_code, ord.cust_name, ord.cd_date, ord.totalQty as Order_Quantity from tbl_order ord, VIEW_SAMPLE_ALL smp
            where ord.sample_order_no=smp.sample_order_no
            and smp.bom_no in('$bom_no')";

            $res = odbc_exec($conn_db, $qry);

            $res2 = odbc_exec($conn_db, $qry);
            if (odbc_num_rows($res2) > 0) {
                $sTable = "table gridtable table-bordered";
                $sRow = "";
                $table_data = ODBCToHTMLTable($res, $sTable, $sRow);

                $email_message.="Which is connected with following order(s).";
                $email_message.=$table_data;
            }
            $email_message.='<br>
                    <br>
                    To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
                    <br>
                    <br>
                    Thanks.<br>
                    Order Management System
                    <br/>

                    <br/>
                    <i>*** This is system generated notification. Please do not reply. ***</i>
                    ';

            $subject = 'BOM Update BY ' . strtoupper($to_name);

            //echo $email_message;

            /* Store email */

            $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
            $user_id = $_SESSION['SESS_MEMBER_ID'];

            $d_time = date('Y-m-d H:i:s');

            $SQL = "INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
           ,'$d_time')";

            odbc_exec($conn_db, $SQL);

            $sql = "SELECT[sl]
            ,[user_id]
            ,[user_name]
            ,[user_pass]
            ,[user_email]
            ,[user_level]
            ,[user_area]
        FROM [tbl_user]
        WHERE user_area in('OM','MRP Admin','MRP User')
        AND user_email is not null ";

            $rs = odbc_exec($conn_db, $sql);

            $value = "(
      '$e_code'
      ,'$to'
      ,'$user_id'
      ,1
      ,'$d_time'),";

            while (odbc_fetch_row($rs)) {
                $e_user_id = odbc_result($rs, 'user_id');
                $e_user_email = odbc_result($rs, 'user_email');
                $value.=" (
        '$e_code'
        ,'$e_user_email'
        ,'$e_user_id'
        ,1
        ,'$d_time'),";
            }
            $value = rtrim($value, ",");

            $Query = "INSERT INTO [tbl_email_status]
           ([e_code]
           ,[e_receiver]
           ,[e_receiver_id]
           ,[e_status]
           ,[e_update])
     VALUES
           $value
";

            odbc_exec($conn_db, $Query);

            /* Store email end */

           echo $change;
		  // sendEmail( $to,$cc, $subject, $email_message);
        }
