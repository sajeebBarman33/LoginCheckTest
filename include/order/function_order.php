<?php
if (isset($_GET["token"]) && $_GET["token"] == "check_po_ref") {
    include('../../admin/connection.php');

    $ord_season = trim($_GET['ord_season']);
    $ord_season_year = trim($_GET['ord_season_year']);
    $po_ref_no = trim($_GET['po_ref_no']);

    $sql = "select * from tbl_order WhERE  order_status=1 AND ord_season='$ord_season' AND ord_season_year='$ord_season_year' AND po_ref_no='$po_ref_no'";
    $x = odbc_exec($conn_db, $sql);
    if (odbc_num_rows($x) > 0) {
        echo "This PO Ref No. ".$po_ref_no." already exists in season :".$ord_season.$ord_season_year.".";
    }

    exit;
}



if (isset($_GET["token"]) && $_GET["token"] == "get_customer_comm") {
    include('../../admin/connection.php');

    $season = trim($_GET['season']);
    $season_year = trim($_GET['season_year']);
    $cust_code = trim($_GET['cust_code']);

     $sql = "SELECT [sl]
              ,[season]
              ,[season_year]
              ,[cust_code]
              ,[cust_name]
              ,[priority]
              ,[ncd_comm_desc]
              ,[comm_percent]
              ,[user_id]
              ,[entry_date]
          FROM [tbl_cust_comm_setup] where cust_code='$cust_code' and season='$season' and season_year=$season_year ";
    $x = odbc_exec($conn_db, $sql);
  
  $d=array();
    if(odbc_num_rows($x)>0){


        while (odbc_fetch_row($x)) {
            $r["priority"]=odbc_result($x,"priority");
            $r["ncd_comm_desc"]=odbc_result($x,"ncd_comm_desc");
            $r["comm_percent"]=odbc_result($x,"comm_percent");
            $d[]=$r;
        }
    }
        echo json_encode ($d);

        //return json_encode ($d);
    exit;
}


if (isset($_GET["token"]) && $_GET["token"] == "get_comm_head") {
    include('../../admin/connection.php');
    $q="SELECT * FROM tbl_cust_ncd_commission_head";
    $r=odbc_exec($conn_db, $q);
    $data=array();
    while (odbc_fetch_row($r)) {
        $data[]=odbc_result($r,"ncd_comm_desc");
    }

    echo json_encode($data);
    return json_encode($data);
exit;
}
?>  
<STYLE>
    .input-smallp{
        width:45px;
    }
    .qty{
        width:45px;
    }
    .pcb{
        width:45px;
    }
    .ue{
        width:45px;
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
        padding-right:7px;
        padding-top:-2px;
    }

</style>

<?php

function order_form() {
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    ?>

    <form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="order_form" id="order_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >	

        <div class="sidebar">
            <ul>
                <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
                <button type="submit" id="submit" value="Save">
                    <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                </button>
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
            </ul>
        </div>

        <div class="main-area">	
            <div class="table-content">
                <div class="headerbar">
                    <div style="padding:1px;">
                        <h4>IM Order Entry Form</h4>
                    </div>
                </div>		

                <input type="hidden" id="sql" name="sql" value="order_submit">
                <input type="hidden" name="action" value="Save">
                <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                <div class="navbar-inner">
                    <div style="customer" style="display:table-cell;vertical-align:middle;">

                        <table id="customer_tbl"><tr><td> CUSTOMER CODE</td><td>

                                    <SELECT class="input-medium get_cust_comm_dtls" required="required" id="cust" name="cust_code"><option></option>			
                                        <?php
                                        include('admin/connection.php');
                                        $sql = "SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_name";

                                        /*
                                         * Change by: Abid
                                         * Date: 14/01/2016
                                         * Update By: Mojjammal
                                         */
                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_name";

                                        $rs = odbc_exec($conn_db, $sql);

                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }
                                        $c_code = "";
                                        $c_name = "";

                                        while (odbc_fetch_row($rs)) {
                                            $sl = odbc_result($rs, "sl");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            $c_code.='<option value="' . $sl . '">' . $cust_code . '</option>';

                                            $c_name.= '<option value="' . $sl . '">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_code;
                                        ?>
                                    </SELECT></td>
                                <td> NAME</td>
                                <td>
                                    <SELECT type="text"  style="width:300px	;" required="required" class="get_cust_comm_dtls" id="cust_name" name="cust_name"><option></option>

                                        <?php
                                        echo $c_name;
                                        ?>
                                    </select>
                                </td>

                                <td><input type="checkbox" name="update_status" id="update_status" value="1" checked></td>
                                <td id="eclose">Edit Close</td><td id="eopen">Edit Open</td>

                                <td>IM STATUS</td>
                                <td>
                                    <input type="text" name="im_status"  value="PLANNED" readonly />
                                </td>

                            <div ></div>				

                            </tr>
                        </table>
                    </div>
                </div>

                <div>

                    <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
                        <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
                        <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
                        <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
                       <!--  <li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li> -->
                        <li><a href="#hang" data-src="hang" data-toggle="tab">CUSTOMER DETAILS</a></li>
                        <li><a href="#cost" data-src="cost" data-toggle="tab">PRICE DETAILS</a></li>


                        <li class="pull-right">
                            <div style="clear:both">
                                 SHIPMENT MODE :
                                 <select class="input-small" name="shipment_mode" required id="shipment_mode">
                                    <option value="SEA">SEA</option>
                                    <option value="AIR">AIR</option>
                                </select>
                            </div>
                        </li>
                        <li class="pull-right">


                            <div style="clear:both">
                                SEASON : 
                                <select class="input-small get_cust_comm_dtls" name="ord_season" required id="ord_season">
                                    <option></option>
                                    <option value="SS">SS</option>
                                    <option value="AW">AW</option>
                                    <option value="FW">FW</option>
                                </select>
                                <select class="input-small get_cust_comm_dtls" name="ord_season_year" required id="ord_season_year">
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
                        </li>
                        <li class="pull-right">
                            <div style="clear:both">
                                 SITE :
                                 <select class="input-small" name="site" required id="site">
                                    <option value="UNIT1">UNIT1</option>
                                    <option value="JTUNT">JTUNT</option>
                                </select>
                            </div>
                        </li>
                    </ul>
                    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
                        <div class="tab-pane active" id="BASIC">
                            <div class="table-responsive">
                                <table class="basic" name="basic" >		
                                    <tbody>
                                    <tr>
                                        <td align="right" >SRF NO</td>
                                        <td>
                                            <input class="" id="srf_no"  name="sample_order_no"  type="text">
                                        </td>
                                        <td align="right">SAMPLE ORDER ID</td>
                                        <td><span id="sample_order_id_show" class=" form-control"></span></td>
                                        <td align="right">GROUP</td>
                                        <!-- <td><span id="group_no" class=" form-control"></span></td> -->
                                        <td><input type="text" id="group_no" class=" form-control"></input></td>
                                    </tr>
                                    <tr>
                                        <td align="right">BOM STATUS</td>
                                        <td><span id="bom_info" class=" form-control"></sapn></td>
                                        <td>SAMPLE APPROVAL STATUS</td>

                                        <td><input type="text" id="sample_approval" READONLY /></td>
                                        <td><input type="checkbox" name="material_from_srf" id="material_from_srf"> Get Material From SRF</td>

                                    </tr>
                                    <tr>
                                        <td>SAMPLE REMARKS</td>
                                        <td colspan="3"><input type="text" class="form-control" id="sample_remarks" READONLY /></td>
                                        <td align="right" >CUSTOMER PO DATE</td>
                                        <td align="left"><input type="text" class="" id="cust_po_date" required="required" name="cust_po_date" placeholder="yyyy-mm-dd" /></td>

                                    </tr>
                                    <tr>
                                        <td align="right" >CUSTOMER'S PO NO</td>
                                        <td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no" /></td>
                                        <td align="right">PO REF. NO</td>
                                        <td> <input type="text" class="" id="po_ref_no" name="po_ref_no" /></td>
                                        <td align="right" >ORDER RECEIVE DATE</td>
                                        <td align="left"><input type="text" class="datepicker" id="order_receive_date" required="required" name="order_receive_date" placeholder="yyyy-mm-dd" /></td>
                                    </tr>

                                    <tr>
                                        <td align="right">CUSTOMER <BR/>DELIVERY DATE</td>
                                        <td> <input type="text" class="datepicker" id="cd_date" name="cd_date" required="required" placeholder="yyyy-mm-dd" readonly /></td>
                                        <td align="right">CONFIRMATION STATUS</td>
                                        <td> <select name="confirm_status" id="confirm_status"  >
                                                <option value="PROTOCOL"> PROTOCOL </option>
                                                <option value="CONFIRMED"> CONFIRMED </option>
                                            </select>
                                        </td>
                                        <td rowspan="2">
                                                                    <a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
                                                    <img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 80px; width:auto;" id="article_pic"/>
                                                </a>
                                                                </td>
                                         <input type="hidden" name="order_type" id="order_type">
                                        <!-- <td align="right" >ORDER TYPE</td>
                                        <td align="left"><select name="order_type" id="order_type" >
                                                <option value="NEW"> NEW </option>
                                                <option value="REPEAT"> REPEAT </option>
                                                <option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
                                                <option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
                                            </select></td> -->
                                    </tr>

                                    <tr>

                                        <td align="right">PRIORITY</td>
                                        <td> <select name="Priority" id="priority" >
                                                <option value="NORMAL"> NORMAL </option>
                                                <option value="PUBLICITY"> PUBLICITY </option>
												<option value="TOOLBOX">TOOLBOX</option>
                                            </select></td>
                                        <td align="right" >CUSTOMER ORDER ITEM NO</td>
                                        <td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no" /> </td>

                                    </tr>

                                    <tr>

                                        <td align="right">APEX SALES PART


                                        <td ><SELECT type="text" style="width:100%" required="required" id="apex_sales_part" name="apex_sales_part"><option></option>


                                                <?php
                                                include('admin/connection.php');

                                                $sql = "SELECT * FROM tbl_article_last order by apex_sales_part";

                                                $rs = odbc_exec($conn_db, $sql);
                                                if (!$rs) {
                                                    exit("Error in SQL" . $rs);
                                                }

                                                while (odbc_fetch_row($rs)) {
                                                    $id = odbc_result($rs, "id");
                                                    $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                    $apex_sales_part = mb_strtoupper($apex_sales_part);

                                                    echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </td>



                                        <td align="right">OLD APEX ARTICLE</td>			
                                        <td><input type="text" id="old_apex_aritcle" name="old_apex_aritcle" readonly /></td>
                                        <td align="right">LAST</td>
                                        <td> <input type="text"  id="last" name="last" readonly required/></td>

                                    </tr>
                                    <tr>
                                        <td align="right" >UPPER LEATHER 1</td>
                                        <td align="left">
                                            <input type="text" class="input-medium" id="upper_leather_1" name="upper_leather_1" />
                                            <input type="text" class="input-mini" id="stampa_upper1" name="stampa_upper1" placeholder="Stampa Code" /> 
                                        </td>
                                        <td align="right">UPPER LEATHER 2</td>
                                        <td> <input type="text" class="input-medium" id="upper_leather_2" name="upper_leather_2" />
                                            <input type="text" class="input-mini" id="stampa_upper2" name="stampa_upper2"  placeholder="Stampa Code"/> 
                                        <td align="right" >UPPER LEATHER 3</td>
                                        <td align="left">
                                            <input type="text" class="input-medium" id="upper_leather_3" name="upper_leather_3" />
                                            <input type="text" class="input-mini" id="stampa_upper3" name="stampa_upper3"  placeholder="Stampa Code"/> 

                                        </td>
                                    </tr>

                                    <tr>

                                        <td align="right">UPPER LEATHER 4</td>
                                        <td> <input type="text" class="input-medium" id="upper_leather_4" name="upper_leather_4" />
                                            <input type="text" class="input-mini" id="stampa_upper4" name="stampa_upper4"  placeholder="Stampa Code"/> 

                                        </td>
                                        <td align="right" >UPPER LEATHER 5</td>
                                        <td align="left"><input type="text" class="input-medium" id="upper_leather_5" name="upper_leather_5" />
                                            <input type="text" class="input-mini" id="stampa_upper5" name="stampa_upper5"  placeholder="Stampa Code"/> 

                                        </td>
                                        <td align="right">SOCKS</td>
                                        <td> <input type="text" class="input-medium" id="socks" name="socks" />
                                            <input type="text" class="input-mini" id="stampa_socks" name="stampa_socks"  placeholder="Stampa Code"/> 
                                        </td>
                                    </tr>


                                    <tr>
                                        <td align="right" >LINING 1</td>
                                        <td align="left"><input type="text" class="input-medium" id="lining" name="lining" />
                                            <input type="text" class="input-mini" id="stampa_lining1" name="stampa_lining1"  placeholder="Stampa Code"/> 
                                        </td>
                                        <td align="right" >LINING 2</td>
                                        <td align="left"><input type="text" class="input-medium" id="lining2" name="lining2" />
                                            <input type="text" class="input-mini" id="stampa_lining2" name="stampa_lining2"  placeholder="Stampa Code" /> 
                                        </td>

                                        <td align="right" >OUTSOLE ARTICLE </td>
                                        <td align="left"><input type="text" class="input-medium" id="outsole_article" name="outsole_article" /> 
                                            <input type="text" class="input-mini" id="stampa_sole" name="stampa_sole" placeholder="Stampa Code" /> 


                                        </td>
                                        
                                    </tr>
                                    
                                        

                                    <tr>
                                        <td align="right">PI No.</td>
                                        <td> <input type="text" class="" id="PI_no" name="PI_no" /></td>
                                        <td align="right">AGENT RESPONSIBLE</td>
                                        <td> <input type="text" class="" id="agent_responsible" name="agent_responsible" /></td>
                                        <td align="right">MODEL NAME</td>


                                         <td ><SELECT type="text" style="width:100%" onchange="GetDetail(this.value)"  id="model_name" name="model_name"><option></option>


                                                <?php
                                                include('admin/connection.php');

                                                $sql = "SELECT * FROM tbl_style_basic_setup order by style_name";

                                                $rs = odbc_exec($conn_db, $sql);
                                                if (!$rs) {
                                                    exit("Error in SQL" . $rs);
                                                }

                                                while (odbc_fetch_row($rs)) {
                                                    $id = odbc_result($rs, "id");
                                                    $model_name = odbc_result($rs, "style_name");
                                                    $model_name = mb_strtoupper($model_name);

                                                    echo '<option value="' . $model_name . '">' . $model_name . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </td> 
                                       
                                       
                                    </tr>
                                    <tr>
                                        <td align="right">SHOP ORDER TYPE</td>
                                        <td> 
                                            <Select name="shop_order_type" required>
                                                <option></option>
                                                <option value="Manufacturing">Manufacturing</option>
                                                <option value="Prototype">Prototype</option>

                                            </Select>
                                        </td>
                                        <td align="right">ORDER CREATION DATE</td>
                                            <td><input type="text" class="datepicker" id="order_creation_date" name="order_creation_date"  placeholder="yyyy-mm-dd"></td>
                                            <td align="right">PART COLOR</td>
                                            <td><input type="text" name="part_color" id="part_color"></td>

                                    </tr>
                                    <!-- Invent Part Start -->
<!-- <tr>
    
    <td align="right">STYLE NAME</td>
    <td>
        <select style="width:100%" required id="style_name" onchange="GetDetail(this.value)" name="style_name"><option></option>
            <?php
                include('admin/connection.php');
                $sql = "SELECT * FROM tbl_style_basic_setup ORDER BY style_name";
                $rs = odbc_exec($conn_db, $sql);
                while (odbc_fetch_row($rs)) {
                    echo '<option value="'.mb_strtoupper(odbc_result($rs, "style_name")).'">'.mb_strtoupper(odbc_result($rs, "style_name")).'</option>';
                }
            ?>
        </select>
    </td>
    
</tr> -->
<tr>
    
    <td align="right">CHD DATE</td>
    <td><input type="text" class="datepicker" id="chd_date" name="chd_date"  placeholder="yyyy-mm-dd"></td>
    <td align="right">EHD DATE</td>
    <td><input type="text" class="datepicker" id="ehd_date" name="ehd_date"  placeholder="yyyy-mm-dd"></td>
    <td align="right">CDD</td>
    <td><input type="text" class="datepicker" id="cdd" name="cdd"  placeholder="yyyy-mm-dd"></td>
</tr>

<tr>
    <td align="right">ORDER TYPE</td>
    <td>
        <select name="order_type">
            <option></option>
            <option value="REPLENISHMENT ORDER">REPLENISHMENT ORDER</option>
            <option value="IMPLANTATION ORDER">IMPLANTATION ORDER</option>
        </select>
    </td>
    <td align="right">ORDER CATEGORY</td>
    <td>
        <select name="order_category">
            <option></option>
            <option value="MTO">MTO</option>
            <option value="MTS">MTS</option>
        </select>
    </td>
    <td align="right">DELIVERY PLACE</td>
    <td colspan="3">
    <select style="width:100%"  id="delivery_place" name="delivery_place"><option></option>
            <?php
                $deliveryPlacesql = "SELECT * FROM tbl_delivery_place order by delivery_place";
                $result = odbc_exec($conn_db, $deliveryPlacesql);
                while (odbc_fetch_row($result)) {
                    echo '<option value="'.mb_strtoupper(odbc_result($result, "delivery_place")).'">'.mb_strtoupper(odbc_result($result, "delivery_place")).'</option>';
                } 
            ?>
        </select>
        
    </td>
</tr>

<tr>
    <td align="right">WEEK NUMBER (CHD)</td><td><span id="week_number_chd">0</span></td>
    <td align="right">WEEK NUMBER (EHD)</td><td><span id="week_number">0</span></td>
    <td align="right">REMARKS</td><td colspan="3"><input type="text" name="ib_remarks" id="ib_remarks"></td>
</tr>

<!-- Invent Part End -->

                                    
                  
                                   

                                    </tbody>
                                    
                                </table>
                            </div>

                        </div>
                        <!-- baSIC END -->

                         <!-- Price Details  START -->
                        <div class="tab-pane" id="cost">
                            <div class="row-fluid">
                                <div class="col-md-4">
                                    <div class="panel panel-default" >
                                        <div class="panel-body">
                                            <table class="table table-bordered" >
                                                 <tr>
                                                    <th align="right">CURRENCY</th>
                                                    <td align="left"><select name="currency" id="currency" class="input-currency input-small">
                                                <option value="EURO"> EURO </option>
                                                <option value="USD"> USD </option>
                                            </select></td>
                                        </tr>
                                        <tr>
                                        <th align="right">CUSTOMER PRICE</th>
                                        <td> <input type="text" class="get_cust_comm_dtls  input-small" id="price" name="price" value="0" /></td>
                                        </tr>
                                        <th align="right">NCD & COMMISSION EFFECT %</th>
                                        <td> <input type="text" id="effectiv_percent" class="input-small" name="ncd_effec_percent" value="0" readonly="readonly" /></td>
                                        </tr><tr>
                                          <th align="right">ADJUSTED PRICE</th><td><input type="text" name="adjusted_price" id="adjusted_price" class="form-control  input-small"  value="0" required="required" readonly="readonly"> </td>
                                        </tr>
                                        <tr>
                                           <th align="right">MINIMUM PRICE</th><td><input type="text" name="minimum_price" id="minimum_price" class="form-control  input-small " value="0" required="required"> </td>
                                        <tr>
                                           <th align="right">PRE-COST</th><td><input type="text" name="pre_cost" id="pre_cost" class="form-control  input-small"  value="0" required="required"> </td>
                                                      
                                        </tr>
                                        <tr>
                                        <th align="right">PRICE ADJUSTMENT</th>
                                        <td> <input type="text" class="get_cust_comm_dtls  input-small" id="price_adjustment" name="price_adjustment" value="0" /></td>
                                        </tr>
										 <tr>
                                        <th align="right">SEASON</th>
                                        <td> <select class="input-small get_cust_comm_dtls" name="season"  id="season">
                                    <option></option>
                                    <option value="SS">SS</option>
                                    <option value="AW">AW</option>
                                </select></td>
                                        </tr>
										<th align="right">SEASON YEAR</th>
                                        <td>  <select class="input-small get_cust_comm_dtls" name="season_year"  id="season_year">
                                    <option></option>
                                    <?php
                                    $i = date("y") - 1;
                                    $j = date("y") + 2;
                                    for ($i; $i < ($j); $i++) {
                                        echo '<option value="' . $i . '">' . $i . '</option>';
                                    }
                                    ?>
                                </select></td>
                                        </tr>
										 <tr>
                                        <th align="right">CBD DATE</th>
                                        <td> <input type="text" class="datepicker" id="cbd_date" name="cbd_date"  placeholder="yyyy-mm-dd"  /></td>
                                        </tr>
                                        


                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="panel panel-default" >
                                        <div class="panel-body">
                                            <table class="table table-bordered" >
                                                 <tr>
                                                    <th >NCD DETAILS</th><th>%</th>
                                                </tr>
                                                <tbody id="comm_details" class="table-bordered">
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Price Details  END-->


                        <!-- Referance Attachment-->

                        <div class="tab-pane" id="refAttach">
                            <div class="table-content">
                                <table class="table">	
                                    <tr>
                                        <td align="right">PREV. SHOP ORDER REF.</td>
                                        <td> <input type="text" class="form-control" id="pre_shop_order_ref" name="pre_shop_order_ref" /></td>


                                    </tr>

                                    <tr id="rowid">


                                        <td align="right" >PURCHASE ORDER</td>

                                        <td align="right" > TECHNICAL SHEET</td>			

                                        <td align="right" >PACKING ASSORTMENT</td>

                                        <td align="right" >CUSTOMER INFO</td>

                                        <td align="right" >OTHERS</td>

                                    </tr>
                                    <tr>

                                        <td ><input type="file" name="Upload_File_OP[]" id="Upload_File_OP" class="input-large" />
                                            <a href="#"  id="clean_po" onclick="remove_item('Upload_File_OP', 'clean_po');" title="Double Click for Remove Browsing File">Remove</a></td>
                                        <td  ><input type="file" name="Upload_File_TS[]" id="Upload_File_TS" /><a href="#"  id="clean_ts" onclick="remove_item('Upload_File_TS', 'clean_ts');" title="Double Click for Remove Browsing File">Remove</a></td>

                                        <td ><input type="file" name="Upload_File_PA[]" id="Upload_File_PA" /><a href="#" id="clean_pa" onclick="remove_item('Upload_File_PA', 'clean_pa');" title="Double Click for Remove Browsing File">Remove</a></td>

                                        <td  ><input type="file" name="Upload_File_CI[]" id="Upload_File_CI" /><a href="#" id="clean_ci" onclick="remove_item('Upload_File_CI', 'clean_ci');" title="Double Click for Remove Browsing File">Remove</a></td>

                                        <td ><input type="file" name="Upload_File_other[]" id="Upload_File_other" /><a href="#" id="clean_other" onclick="remove_item('Upload_File_other', 'clean_other');" title="Double Click for Remove Browsing File">Remove</a></td>

                                    </tr>
                                </table>	

                            </div>
                        </div>


                        <!-- end ref attachment-->

                        <!-- SIZE WISE QTY-->		
                        <div class="tab-pane" id="AssQty">

                        <div class="row-fluid">

                            <div class="widget">
                            <div class="widget-title">
                             <h4>Size wise Quantity</h4>
                            </div>
                            <div class="padded">

                            <table align="center" class="Assqty">	
                                <tr><td align="center">
                                    <b>
                                        <label style="background-color:#B3B3B3"><input type="radio" id="size_region1" name="size_region" value="EUR" checked /> EUR</label>
                                        <label style="background-color:#D5E7F8"><input type="radio" id="size_region2" name="size_region" value="US"/> US</label> 
                                        <label style="background-color:#DAF7A6"><input type="radio" id="size_region3" name="size_region" value="JP"/> JP</label>
                                        <label style="background-color:#DAF7A6"><input type="radio" id="size_region4" name="size_region" value="UK"/> UK</label>

                                            <input  style="width:60px" type="text" value="Quantity" disabled></label> 
                                        </b>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >23</label>
                                        <label style="background-color:#D5E7F8">1</label>
                                        <label style="background-color:#DAF7A6">15</label>
                                        <label style="background-color:#ee82ee">1</label>
                                        <input required="required" type=text name="qty23" id="qty_23" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >24</label>
                                        <label style="background-color:#D5E7F8">2</label>
                                        <label style="background-color:#DAF7A6">16</label>
                                        <label style="background-color:#ee82ee">2</label>
                                        <input required="required" type=text name="qty24" id="qty_24" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >25</label>
                                        <label style="background-color:#D5E7F8">3</label>
                                        <label style="background-color:#DAF7A6">17</label>
                                        <label style="background-color:#ee82ee">3</label>
                                        <input required="required" type=text name="qty25" id="qty_25" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >26</label>
                                        <label style="background-color:#D5E7F8">3.5</label>
                                        <label style="background-color:#DAF7A6">18</label>
                                        <label style="background-color:#ee82ee">3.5</label>
                                        <input required="required" type=text name="qty26" id="qty_26" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
									<td align="center" >
                                        <label style="background-color:#B3B3B3" >27</label>
                                        <label style="background-color:#D5E7F8">4</label>
                                        <label style="background-color:#DAF7A6">19</label>
                                        <label style="background-color:#ee82ee">4</label>
                                        <input required="required" type=text name="qty27" id="qty_27" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >28</label>
                                        <label style="background-color:#D5E7F8">4.5</label>
                                        <label style="background-color:#DAF7A6">20</label>
                                        <label style="background-color:#ee82ee">4.5</label>

                                        <input required="required" type=text name="qty28" id="qty_28" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >29</label>
                                        <label style="background-color:#D5E7F8">5</label>
                                        <label style="background-color:#DAF7A6">21</label>
                                        <label style="background-color:#ee82ee">5</label>
                                        <input required="required" type=text name="qty29" id="qty_29" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >30</label>
                                        <label style="background-color:#D5E7F8">5.5</label>
                                        <label style="background-color:#DAF7A6">21.5</label>
                                        <label style="background-color:#ee82ee">5.5</label>

                                        <input required="required" type=text name="qty30" id="qty_30" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    


                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >31</label>
                                        <label style="background-color:#D5E7F8">6</label>
                                        <label style="background-color:#DAF7A6">22</label>
                                        <label style="background-color:#ee82ee">6</label>
                                        <input required="required" type=text name="qty31" id="qty_31" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >32</label>
                                        <label style="background-color:#D5E7F8">6.5</label>
                                        <label style="background-color:#DAF7A6">22.5</label>
                                        <label style="background-color:#ee82ee">6.5</label>

                                        <input required="required" type=text name="qty32" id="qty_32" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >33</label>
                                        <label style="background-color:#D5E7F8">7</label>
                                        <label style="background-color:#DAF7A6">23</label>
                                        <label style="background-color:#ee82ee">7</label>

                                        <input required="required" type=text name="qty33" id="qty_33" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >34</label>
                                        <label style="background-color:#D5E7F8">7.5</label>
                                        <label style="background-color:#DAF7A6">23.5</label>
                                        <label style="background-color:#ee82ee">7.5</label>

                                        <input required="required" type=text name="qty34" id="qty_34" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >35</label>
                                        <label style="background-color:#D5E7F8">8</label>
                                        <label style="background-color:#DAF7A6">24</label>
                                        <label style="background-color:#ee82ee">8</label>

                                        <input required="required" type=text name="qty35" id="qty_35" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >36</label>
                                        <label style="background-color:#D5E7F8">8.5</label>
                                        <label style="background-color:#DAF7A6">24.5</label>
                                        <label style="background-color:#ee82ee">8.5</label>

                                        <input required="required" type=text name="qty36" id="qty_36" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >37</label>
                                        <label style="background-color:#D5E7F8">9</label>
                                        <label style="background-color:#DAF7A6">25</label>
                                        <label style="background-color:#ee82ee">9</label>

                                        <input required="required" type=text name="qty37" id="qty_37" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >38</label>
                                        <label style="background-color:#D5E7F8">9.5</label>
                                        <label style="background-color:#DAF7A6">25.5</label>
                                        <label style="background-color:#ee82ee">9.5</label>

                                        <input required="required" type=text name="qty38" id="qty_38" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >39</label>
                                        <label style="background-color:#D5E7F8">10</label>
                                         <label style="background-color:#DAF7A6">26</label>
                                         <label style="background-color:#ee82ee">10</label>

                                        <input required="required" type=text name="qty39" id="qty_39" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >40</label>
                                        <label style="background-color:#D5E7F8">10.5</label>
                                        <label style="background-color:#DAF7A6">26.5</label>
                                        <label style="background-color:#ee82ee">10.5</label>

                                        <input required="required" type=text name="qty40" id="qty_40" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >41</label>
                                        <label style="background-color:#D5E7F8">11</label>
                                        <label style="background-color:#DAF7A6">27</label>
                                        <label style="background-color:#ee82ee">11</label>

                                        <input required="required" type=text name="qty41" id="qty_41" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >42</label>
                                        <label style="background-color:#D5E7F8">11.5</label>
                                        <label style="background-color:#DAF7A6">27.5</label>
                                        <label style="background-color:#ee82ee">11.5</label>

                                        <input required="required" type=text name="qty42" id="qty_42" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >43</label>
                                        <label style="background-color:#D5E7F8">12</label>
                                        <label style="background-color:#DAF7A6">28</label>
                                        <label style="background-color:#ee82ee">12</label>

                                        <input required="required" type=text name="qty43" id="qty_43" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >44</label>
                                        <label style="background-color:#D5E7F8">13</label>
                                        <label style="background-color:#DAF7A6">28.5</label>
                                        <label style="background-color:#ee82ee">13</label>

                                        <input required="required" type=text name="qty44" id="qty_44" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >45</label>
                                        <label style="background-color:#D5E7F8">14</label>
                                        <label style="background-color:#DAF7A6">29</label>
                                        <label style="background-color:#ee82ee">14</label>

                                        <input required="required" type=text name="qty45" id="qty_45" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >46</label>
                                        <label style="background-color:#D5E7F8">15</label>
                                        <label style="background-color:#DAF7A6">29.5</label>
                                        <label style="background-color:#ee82ee">15</label>

                                        <input required="required" type=text name="qty46" id="qty_46" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >47</label>
                                        <label style="background-color:#D5E7F8">16</label>
                                        <label style="background-color:#DAF7A6">30</label>
                                        <label style="background-color:#ee82ee">16</label>

                                        <input required="required" type=text name="qty47" id="qty_47" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                        <label style="background-color:#B3B3B3" >48</label>
                                        <label style="background-color:#D5E7F8">17</label>
                                        <label style="background-color:#DAF7A6">30.5</label>
                                        <label style="background-color:#ee82ee">17</label>

                                        <input required="required" type=text name="qty48" id="qty_48" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                </tr>
                                </table>
                                </div>

                                <div class="panel-footer text-right">
                                      <!--  <strong>Width</strong>
                                        <input class="input-small" type="text" id="width" name="width" value=" " />  -->
                                       <strong>Total Quantity</strong>
                                        <input class="input-small" type="text" id="total" name="total" value="0" readonly="readonly" />  
                                    
                                </div>
                            </div>
                        


                            <!-- SIZE WISE QTY-->
                         <!--    UE & PCB -->
                         <div class="widget">
                            <div class="widget-title">
                             <h4>PCB & UE</h4>
                            </div>
                            <div class="padded">

                            <table align="center" class="Assqty">	
                                <tr><td align="center">
                                    <b>
                                    <label style="background-color:#D5E7F8"><input type="radio" id="size_region1" name="size_region" value="EUR" checked /> EUR</label>
                                            <input  style="width:45px" type="text" value="PCB" disabled></label> 
                                            <input  style="width:45px" type="text" value="UE" disabled></label> 
                                        </b>
                                    </td>
                                    <td align="center" >

                                        <label  style="background-color:#D5E7F8" >24</label>
                                    <input class="input-smallp" required="required" type=text name="pcb24" id="pcb_24" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue24" id="ue_24" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >25</label>
                                    <input class="input-smallp" required="required" type=text name="pcb25" id="pcb_25" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue25" id="ue_25" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >26</label>
                                    <input class="input-smallp" required="required" type=text name="pcb26" id="pcb_26" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input  class="input-smallp" required="required" type=text name="ue26" id="ue_26" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >27</label>
                                    <input class="input-smallp" required="required" type=text name="pcb27" id="pcb_27" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue27" id="ue_27" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
									<td align="center" >
                                    <label  style="background-color:#D5E7F8" >28</label>
                                    <input class="input-smallp" required="required" type=text name="pcb28" id="pcb_28" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue28" id="ue_28" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >29</label>
                                    <input class="input-smallp" required="required" type=text name="pcb29" id="pcb_249 class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue29" id="ue_29" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >30</label>
                                    <input class="input-smallp" required="required" type=text name="pcb30" id="pcb_30" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue30" id="ue_30" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >31</label>
                                    <input class="input-smallp" required="required" type=text name="pcb31" id="pcb_31" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue31" id="ue_31" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    


                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >32</label>
                                    <input class="input-smallp" required="required" type=text name="pcb32" id="pcb_32" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue32" id="ue_32" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >33</label>
                                    <input class="input-smallp" required="required" type=text name="pcb33" id="pcb_33" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue33" id="ue_33" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >34</label>
                                    <input class="input-smallp" required="required" type=text name="pcb34" id="pcb_34" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue34" id="ue_34" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >35</label>
                                    <input class="input-smallp" required="required" type=text name="pcb35" id="pcb_35" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue35" id="ue_35" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >36</label>
                                    <input class="input-smallp" required="required" type=text name="pcb36" id="pcb_36" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue36" id="ue_36" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >37</label>
                                    <input class="input-smallp" required="required" type=text name="pcb37" id="pcb_37" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue37" id="ue_37" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >38</label>
                                    <input class="input-smallp" required="required" type=text name="pcb38" id="pcb_38" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue38" id="ue_38" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >39</label>
                                    <input class="input-smallp" required="required" type=text name="pcb39" id="pcb_39" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue39" id="ue_39" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >40</label>
                                    <input class="input-smallp" required="required" type=text name="pcb40" id="pcb_40" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue40" id="ue_40" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >41</label>
                                    <input class="input-smallp" required="required" type=text name="pcb41" id="pcb_41" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue41" id="ue_41" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >42</label>
                                    <input class="input-smallp" required="required" type=text name="pcb42" id="pcb_42" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue42" id="ue_42" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label style="background-color:#D5E7F8" >43</label>
                                    <input class="input-smallp" required="required" type=text name="pcb43" id="pcb_43" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue43" id="ue_43" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label style="background-color:#D5E7F8" >44</label>
                                    <input class="input-smallp" required="required" type=text name="pcb44" id="pcb_44" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue44" id="ue_44" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >45</label>
                                    <input class="input-smallp" required="required" type=text name="pcb45" id="pcb_45" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue45" id="ue_45" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >46</label>
                                    <input class="input-smallp" required="required" type=text name="pcb46" id="pcb_46" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue46" id="ue_46" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    <td align="center" >
                                    <label style="background-color:#D5E7F8" >47</label>
                                    <input class="input-smallp" required="required" type=text name="pcb47" id="pcb_47" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue47" id="ue_47" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center">
                                    <label  style="background-color:#D5E7F8" >48</label>
                                    <input class="input-smallp"required="required" type=text name="pcb48" id="pcb_48" class="pcb" value="0" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue48" id="ue_48" class="ue" value="0" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    

                                </tr>
                                </table>
                                </div>
                        </div>

                       
                            
                            <!--UE and PCB End-->


                        <!-- </div>
                        <div class="tab-pane" id="PA"> -->

                            <div class="widget">
                                    <div class="widget-title">
                                    <div class="row">
                                       <div class="col-md-6">
                                        <h4>Packing Assortment</h4>
                                       </div>
                                        <div class="col-md-6 text-right">
                                        PO No. <input type="text" id="PO_No" name="PO_No" />
                                         <input type="hidden" id="Total_quantity" name="Total_quantity"  readonly />
                                       </div>
                                     </div>
                                    </div>

                                    <div class="padded text-center">
                            <table align="center" id="ass_tbl">	


                                <tbody>

                                    <tr style="vartical-align:center;" class="rowtitle" >


                                        <th class="input-small" align="center" style="background-color:#B3B3B3" >
                                            Assort<br />.code
                                        </th>
                                        <th class="input-small" align="center" style="background-color:#D5E7F8" >
                                            Pair/ Carton
                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >23</label>
                                            <label style="background-color:#D5E7F8">1</label>
                                            <label style="background-color:#DAF7A6">15</label>
                                            <label style="background-color:#ee82ee">1</label>

                                        </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >24</label>
                                            <label style="background-color:#D5E7F8">2</label>
                                            <label style="background-color:#DAF7A6">16</label>
                                            <label style="background-color:#ee82ee">2</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >25</label>
                                            <label style="background-color:#D5E7F8">3</label>
                                            <label style="background-color:#DAF7A6">17</label>
                                            <label style="background-color:#ee82ee">3</label>

                                        </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >26</label>
                                            <label style="background-color:#D5E7F8">3.5</label>
                                            <label style="background-color:#DAF7A6">18</label>
                                            <label style="background-color:#ee82ee">3.5</label>

                                        </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >27</label>
                                            <label style="background-color:#D5E7F8">4</label>
                                            <label style="background-color:#DAF7A6">19</label>
                                            <label style="background-color:#ee82ee">4</label>

                                        </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >28</label>
                                            <label style="background-color:#D5E7F8">4.5</label>
                                            <label style="background-color:#DAF7A6">20</label>
                                            <label style="background-color:#ee82ee">4.5</label>

                                        </th>

                                           <th align="center" >
                                            <label style="background-color:#B3B3B3" >29</label>
                                            <label style="background-color:#D5E7F8">5</label>
                                            <label style="background-color:#DAF7A6">21</label>
                                            <label style="background-color:#ee82ee">5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >30</label>
                                            <label style="background-color:#D5E7F8">5.5</label>
                                            <label style="background-color:#DAF7A6">21.5</label>
                                            <label style="background-color:#ee82ee">5.5</label>

                                        </th>


                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >31</label>
                                            <label style="background-color:#D5E7F8">6</label>
                                            <label style="background-color:#DAF7A6">22</label>
                                            <label style="background-color:#ee82ee">6</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >32</label>
                                            <label style="background-color:#D5E7F8">6.5</label>
                                            <label style="background-color:#DAF7A6">22.5</label>
                                            <label style="background-color:#ee82ee">6.5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >33</label>
                                            <label style="background-color:#D5E7F8">7</label>
                                            <label style="background-color:#DAF7A6">23</label>
                                            <label style="background-color:#ee82ee">7</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >34</label>
                                            <label style="background-color:#D5E7F8">7.5</label>
                                            <label style="background-color:#DAF7A6">23.5</label>
                                            <label style="background-color:#ee82ee">7.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >35</label>
                                            <label style="background-color:#D5E7F8">8</label>
                                            <label style="background-color:#DAF7A6">24</label>
                                            <label style="background-color:#ee82ee">8</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >36</label>
                                            <label style="background-color:#D5E7F8">8.5</label>
                                            <label style="background-color:#DAF7A6">24.5</label>
                                            <label style="background-color:#ee82ee">8.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >37</label>
                                            <label style="background-color:#D5E7F8">9</label>
                                            <label style="background-color:#DAF7A6">25</label>
                                            <label style="background-color:#ee82ee">9</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >38</label>
                                            <label style="background-color:#D5E7F8">9.5</label>
                                            <label style="background-color:#DAF7A6">25.5</label>
                                            <label style="background-color:#ee82ee">9.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >39</label>
                                            <label style="background-color:#D5E7F8">10</label>
                                            <label style="background-color:#DAF7A6">26</label>
                                            <label style="background-color:#ee82ee">10</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >40</label>
                                            <label style="background-color:#D5E7F8">10.5</label>
                                            <label style="background-color:#DAF7A6">26.5</label>
                                            <label style="background-color:#ee82ee">10.5</label>


                                        </th>

                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >41</label>
                                            <label style="background-color:#D5E7F8">11</label>
                                            <label style="background-color:#DAF7A6">27</label>
                                            <label style="background-color:#ee82ee">11</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >42</label>
                                            <label style="background-color:#D5E7F8">11.5</label>
                                            <label style="background-color:#DAF7A6">27.5</label>
                                            <label style="background-color:#ee82ee">11.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >43</label>
                                            <label style="background-color:#D5E7F8">12</label>
                                            <label style="background-color:#DAF7A6">28</label>
                                            <label style="background-color:#ee82ee">12</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >44</label>
                                            <label style="background-color:#D5E7F8">13</label>
                                            <label style="background-color:#DAF7A6">28.5</label>
                                            <label style="background-color:#ee82ee">13</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >45</label>
                                            <label style="background-color:#D5E7F8">14</label>
                                            <label style="background-color:#DAF7A6">29</label>
                                            <label style="background-color:#ee82ee">14</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >46</label>
                                            <label style="background-color:#D5E7F8">15</label>
                                            <label style="background-color:#DAF7A6">29.5</label>
                                            <label style="background-color:#ee82ee">15</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >47</label>
                                            <label style="background-color:#D5E7F8">16</label>
                                            <label style="background-color:#DAF7A6">30</label>
                                            <label style="background-color:#ee82ee">16</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >48</label>
                                            <label style="background-color:#D5E7F8">17</label>
                                            <label style="background-color:#DAF7A6">30.5</label>
                                            <label style="background-color:#ee82ee">17</label>

                                        </th>
                                        <th align="center" style="background-color:#B3B3B3" >
                                            No. Of Carton
                                        </th>
                                        <th align="center" style="background-color:#D5E7F8" >
                                            Pair Qty
                                        </th>



                                    </tr>


                                    <tr id="row_add0">
                                        <td class="input-small">		<input type=text name="ass_code[]" id="ass_code" class="input-small" value="" />	</td>
                                        <td class="pair">		
                                        <input required="required" type=text name="pair_per_carton[]" id="pair_per_carton0" class="input-small pair_per_carton" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>        <input required="required" type=text name="qty_pa23[]" id="qty_pa_23" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
										<td>        <input required="required" type=text name="qty_pa24[]" id="qty_pa_24" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
										<td>        <input required="required" type=text name="qty_pa25[]" id="qty_pa_25" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
										<td>        <input required="required" type=text name="qty_pa26[]" id="qty_pa_26" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
										<td>        <input required="required" type=text name="qty_pa27[]" id="qty_pa_27" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
										<td>        <input required="required" type=text name="qty_pa28[]" id="qty_pa_28" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>

                                        <td>        <input required="required" type=text name="qty_pa29[]" id="qty_pa_29" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>

                                        <td>        <input required="required" type=text name="qty_pa30[]" id="qty_pa_30" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                        <td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>

                                        <td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>


                                        <td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty0" class="input-small carton_qty" value="1" onkeypress="return isNumberKey(event)"/>	</td>
                                        <td><input required="required" type=text name="pair_qty[]" id="pair_qty0" class="input-small pair_qty" value="0" onkeypress="return isNumberKey(event)"/>	</td>

                                    </tr>


                                </tbody>
                            </table>
                                 </div>
                                 
                                    <div class="panel-footer">
                                       <div class="row">
                                        <div class="col-md-2 text-center">
                                           <a href="#" id="cmd_add_row"><img alt="" src="images/add.png" title="add"></a>
                                        </div>

                                        <div class="col-md-10 text-right">
                                            Total Quantity 
                                           <input class="input-small" type="text" id="total_qty_pa" name="total_qty_pa" value="0" readonly="readonly" />
                                           
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            
                             <div class="widget">
                                    <div class="widget-title">

                                        <input type='file' name="assort_img"  accept="image/jpeg" onchange="readIMG(this);" />

                                    </div>
                                    <div class="padded text-center">
                                        <a class="fancybox cloud-zoom " rel="gallery1" href="" > 
                                            <img id="blah" src="" alt="" class="thumbnail img-responsive" />
                                        </a>
                                    </div>
                                </div>


                        </div>

                        </div>

                        <div id="hang"  class="tab-pane">
                            <div class="row-fluid">

                                <div class="panel panel-success col-sm-6">

                                    <div class="panel-body">

                                        <table CLASS="table table-bordered table-condensed">
                                            <tr>
                                                <td>
                                                    SOCKS LABEL
                                                </td>
                                                <td><input type="text" id="SOCKS_LABEL" name="SOCKS_LABEL" CLASS="form-control">
                                                    <!-- <select id="SOCKS_LABEL" name="SOCKS_LABEL" CLASS="form-control">
                                                    </select> -->
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    SHOE BOX
                                                </td>
                                                <td>
                                                    <input type="text" id="SHOE_BOX" name="SHOE_BOX" CLASS="form-control">
                                                   <!--  <select id="SHOE_BOX" name="SHOE_BOX" CLASS="form-control">
                                                    </select> -->
                                                </td>
                                            </tr>
                                            <tr>
                                                    <td align="right">SHOE BOX SIZE</td>
                                                    <td>

                                                        <select class="form-control" name="shoe_box_size" id="shoe_box_size" >
                                                        <option value=""></option>

                                                        <?php
                                                            $qry="SELECT distinct MIS FROM tbl_Carton_Dimension";
                                                            $d=odbc_exec($conn_db, $qry);

                                                            while (odbc_fetch_row($d)) {
                                                                echo '<option value="'.odbc_result($d, "MIS").'">'.odbc_result($d, "MIS").'</option>';
                                                            }

                                                        ?>
                                                    </select>



                                                 </td>
                                                </tr>
                                            <tr>
                                                <td>
                                                    HANG TAG
                                                </td>
                                                <td>
                                                    <input type="text" id="HANG_TAG" name="HANG_TAG" CLASS="form-control">
                                                    
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    HANG TAG 2
                                                </td>
                                                <td>
                                                    <input type="text" id="HANG_TAG_2" name="HANG_TAG_2" CLASS="form-control">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    HANG TAG 3
                                                </td>
                                                <td>
                                                    <input type="text" id="HANG_TAG_3" name="HANG_TAG_3" CLASS="form-control">
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td>
                                                    LEAFLET
                                                </td>
                                                <td>
                                                    <select id="LEAFLET" name="LEAFLET"  CLASS="form-control">
                                                        <option value="NO">NO</option>
                                                        <option value="YES">YES</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    ANTIFURTO
                                                </td>
                                                <td>
                                                    <select id="ANTIFURTO" name="ANTIFURTO" CLASS="form-control">
                                                        <option value="NO">NO</option>
                                                        <option value="YES">YES</option>
                                                    </select>
                                                </td>
                                            </tr>
                                             <tr>
                                                <td align="right">WRAPPING PAPER</td>
                                                <td> <input type="text" class="form-control" id="wrapping_paper" name="wrapping_paper" /></td>
                                            </tr>
                                            <tr>
                                                <td align="right">DESTINATION</td>
                                                <td> <input type="text" class="form-control" id="destination" name="destination" /></td>
                                            </tr>

<!-- 
                                            <tr>
                                                <td align="right">SHOE FILLER</td>
                                                <td> <input type="text" class="form-control" id="shoe_filler" name="shoe_filler" VALUE="WHITE" /></td>
                                            </tr>
                                             -->

                                            <input type="hidden" class="form-control" id="shoe_filler" name="shoe_filler" VALUE="" />


                                            <tr>
                                                <td align="right">REVISION REMARKS</td>
                                                <td> <input type="text" class="form-control" id="remarks" name="remarks" /></td>
                                            </tr>
                                            
                                        </table>
                                    </div>
                                </div>


                                <div class="panel panel-success col-sm-6">
                                    <div class="panel-body">
                                        <table CLASS="table table-bordered">
                                            <tr>
                                                <td>
                                                    PICTOGRAM INFO
                                                </td>
                                                <td>
                                                    <INPUT TYPE="TEXT" id="PICTOGRAM_INFO" name="PICTOGRAM_INFO" CLASS="form-control">

                                                </td>
                                            </tr>

                                            <tr>
                                                    <td>
                                                        ANTI-MOULD STICKER
                                                    </td>
                                                    <td>
                                                        <select id="ANTI_MOULD_STICKER" name="ANTI_MOULD_STICKER" CLASS="form-control">
                                                        <option></option>
                                                        <option>Micropak</option>
                                                        <option>Luckyflower</option>
                                                        <option>Sillica Gel</option>
                                                        <option>Super Dry</option>
                                                        </select>

                                                        <!-- REQUEST DELETE FIELD HIDE  logo and others info-->
                                                         <INPUT TYPE="hidden" id="LOGO" name="LOGO" CLASS="form-control" >
                                                          <INPUT TYPE="hidden" id="OTHERS_INFO" name="OTHERS_INFO" CLASS="form-control">


                                                    </td>
                                                </tr>
                                                

                                           <!--  <tr>
                                                <td>
                                                    LOGO
                                                </td>
                                                <td>
                                                    <INPUT TYPE="TEXT" id="LOGO" name="LOGO" CLASS="form-control">

                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    OTHERS INFO
                                                </td>
                                                <td>
                                                    <INPUT TYPE="TEXT" id="OTHERS_INFO" name="OTHERS_INFO" CLASS="form-control">
                                                </td>
                                            </tr> -->

                                            <tr>
                                                <td>
                                                    TS REMARKS
                                                </td>
                                                <td>
                                                    <textarea TYPE="TEXT" id="TS_REMARKS" name="TS_REMARKS" rows=10 CLASS="form-control"></textarea>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>
                                                    PREVIOUS YEAR'S CLAIM QC
                                                </td>
                                                <td>
                                                    <textarea TYPE="TEXT" id="Prev_claim_qc" name="prev_claim_qc" CLASS="form-control"></textarea>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    PREVIOUS YEAR'S CLAIM PACKING
                                                </td>
                                                <td>
                                                    <textarea TYPE="TEXT" id="prev_claim_packing" name="prev_claim_packing" CLASS="form-control"></textarea>
                                                </td>
                                            </tr>


                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    </form>
                </div>


                <?php
            }

            function order_submit() {

                include('admin/connection.php');

                $user_id = $_SESSION['SESS_MEMBER_ID'];

                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                    $msg = "Form Already Submitted ";
                    message($msg);
                    return false;
                endif;
                $_SESSION['prevFormID'] = $_POST['user_from_id'];

                $action = $_POST['action'];
                $prev_order_id = 0;
                $prev_order_id = ReturnFieldValue("[tbl_serial_manage]", "", "order_id");

                $order_id = $prev_order_id + 1;

                $Return = odbc_autocommit($conn_db, FALSE);

                //update order_id in serial_manage table

                odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET order_id=$order_id");

                $customer = array();
                if (isset($action) == true && $action == 'Save') {

                    $cust_code_ID = clean($_POST['cust_code']);

                    $cust_code = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_code"));
                    $cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "cust_name"));

                    $cust_po_date = mb_strtoupper(clean($_POST['cust_po_date']));
                    $cust_po_no = mb_strtoupper(clean($_POST['cust_po_no']));
                    $po_ref_no = str_replace(" ", "", mb_strtoupper(clean($_POST['po_ref_no'])));
                    $order_receive_date = clean($_POST['order_receive_date']);
                    $cd_date = clean($_POST['cd_date']);

                    $sample_order_no = clean($_POST['sample_order_no']);
                    $PI_no = clean($_POST['PI_no']);

                    $agent_responsible = clean($_POST['agent_responsible']);

                    $confirm_status = clean($_POST['confirm_status']);
                    $im_status = clean($_POST['im_status']);

                    $order_type = clean($_POST['order_type']);
                    $Priority = clean($_POST['Priority']);
                    $cust_item_no = mb_strtoupper(clean($_POST['cust_item_no']));
                    $apex_sales_part = mb_strtoupper(clean($_POST['apex_sales_part']));
                    $old_apex_aritcle = mb_strtoupper(clean($_POST['old_apex_aritcle']));
                    $last = mb_strtoupper(clean($_POST['last']));
                    $upper_leather_1 = mb_strtoupper(clean($_POST['upper_leather_1']));
                    $upper_leather_2 = mb_strtoupper(clean($_POST['upper_leather_2']));
                    $upper_leather_3 = mb_strtoupper(clean($_POST['upper_leather_3']));
                    $upper_leather_4 = mb_strtoupper(clean($_POST['upper_leather_4']));
                    $upper_leather_5 = mb_strtoupper(clean($_POST['upper_leather_5']));
                    $lining = mb_strtoupper(clean($_POST['lining']));
                    $lining2 = mb_strtoupper(clean($_POST['lining2']));
                    $socks = mb_strtoupper(clean($_POST['socks']));
                    $outsole_article = mb_strtoupper(clean($_POST['outsole_article']));
                    $pre_shop_order_ref = mb_strtoupper(clean($_POST['pre_shop_order_ref']));
                    $totalqty = clean($_POST['total']);
                    $price = clean($_POST['price'], 2);
                    $currency = clean($_POST['currency']);
                    $apex_code = mb_strtoupper(ReturnFieldValue("tbl_customer", "sl=$cust_code_ID", "apex_code"));
                    $remarks = clean($_POST['remarks']);
                    
                    
                    $stampa_upper1 = $_POST['stampa_upper1'];
                    $stampa_upper2 = $_POST['stampa_upper2'];
                    $stampa_upper3 = $_POST['stampa_upper3'];
                    $stampa_upper4 = $_POST['stampa_upper4'];
                    $stampa_upper5 = $_POST['stampa_upper5'];
                    $stampa_lining1 = $_POST['stampa_lining1'];
                    $stampa_lining2 = $_POST['stampa_lining2'];
                    $stampa_socks = $_POST['stampa_socks'];
                    $stampa_sole = $_POST['stampa_sole'];
                    
                    
                    
                    

                    $ord_season = clean($_POST['ord_season']);
                    $ord_season_year = clean($_POST['ord_season_year']);

                    $shipment_mode=$_POST['shipment_mode'];


                    $SOCKS_LABEL = clean($_POST['SOCKS_LABEL']);
                    $SHOE_BOX = clean($_POST['SHOE_BOX']);
                    $shoe_box_size=clean($_POST['shoe_box_size']);
                    $HANG_TAG = clean($_POST['HANG_TAG']);
                    $LEAFLET = clean($_POST['LEAFLET']);
                    $ANTIFURTO = clean($_POST['ANTIFURTO']);
                    $HANG_TAG_2 = clean($_POST['HANG_TAG_2']);
                    $LOGO = clean($_POST['LOGO']);
                    $PICTOGRAM_INFO = clean($_POST['PICTOGRAM_INFO']);
                    $OTHERS_INFO = clean($_POST['OTHERS_INFO']);
                    $TS_REMARKS = $_POST['TS_REMARKS'];
                     $wrapping_paper = $_POST['wrapping_paper'];
                     $destination = $_POST['destination'];
                     $model_name = $_POST['model_name'];
                     $shop_order_type = $_POST["shop_order_type"];
                    $shoe_filler = $_POST['shoe_filler'];
                    // add field field 9/7/2018
                    $HANG_TAG_3=$_POST["HANG_TAG_3"];
                    $ANTI_MOULD_STICKER=$_POST["ANTI_MOULD_STICKER"];
                    $ncd_effec_percent=$_POST["ncd_effec_percent"];
                    $adjusted_price=$_POST["adjusted_price"];
                    $minimum_price=$_POST["minimum_price"];
                    $pre_cost=$_POST["pre_cost"];

                    //Invent Order Merge
                    $order_creation_date = $_POST["order_creation_date"];
                  //  $style_name = $_POST["style_name"];
                    $part_color = $_POST["part_color"];
                    $chd_date = $_POST["chd_date"];
                    $ehd_date = $_POST["ehd_date"];
                    $cdd = $_POST["cdd"];
                    $order_category = $_POST["order_category"];
                    $delivery_place = $_POST["delivery_place"];
                    $week_number = getWeeks($ehd_date, "friday");
					$week_number_chd = getWeeks($chd_date, "friday");
                    $price_adjustment = $_POST["price_adjustment"];
                    $season = $_POST["season"];
                    $season_year = $_POST["season_year"];
                    $cbd_date = $_POST["cbd_date"];
                    $ib_remarks = $_POST["ib_remarks"];
                    //Invent Order Merge Ends
                    $site = $_POST["site"];


                    $user_id = $_SESSION["SESS_MEMBER_ID"];
                    $entry_date = date('Y-m-d');
                    $update_date = date('Y-m-d H:i:s');

                    if (isset($_POST['update_status'])) {
                        $update_status = clean($_POST['update_status']);
                    } else {
                        $update_status = 0;
                    }
					
                    $prev_claim_qc=$_POST['prev_claim_qc'];
                    $prev_claim_packing=$_POST['prev_claim_packing'];

                    $shop_order_type = $_POST['shop_order_type'];

                  //  Group No update 
                    $sampleGroup = "Select * from  tbl_sample_info where sample_order_id='$sample_order_id'";
                    $Gresult=odbc_exec($conn_db,$sampleGroup);
                    while(odbc_fetch_row($Gresult)){
                        $sample_group = odbc_result($Gresult,"group_no");

                        if($sample_group == $group_no){
                            $updateSql = "Update tbl_sample_info set group_no='$group_no' where sample_order_id='$sample_order_id'";
                          //  echo $updateSql;

                          odbc_exec($conn_db,$updateSql);
                        }
                    }
					
					
                    //Order Status Update

                    $op_id=10;
                    $operation='Order Entry';
                    order_status_update($order_id,$op_id,$operation,$conn_db);





                      $sql = "INSERT INTO [tbl_order]
                               ([order_id]
                               ,[cust_code]
                               ,[cust_name]
                               ,[cust_po_date]
                               ,[cust_po_no]
                               ,[po_ref_no]
                               ,[order_receive_date]
                               ,[cd_date]
                              ,[sample_order_no]
                               ,[PI_no]
                               ,[agent_responsible]
                               ,[confirm_status]
                               ,[im_status]
                               ,[order_type]
                               ,[Priority]
                               ,[cust_item_no]
                               ,[apex_sales_part]
                               ,[old_apex_aritcle]
                               ,[last]
                               ,[upper_leather_1]
                               ,[upper_leather_2]
                               ,[upper_leather_3]
                               ,[upper_leather_4]
                               ,[upper_leather_5]
                               ,[lining]
                               ,[lining2]
                               ,[socks]
                               ,[outsole_article]
                               ,[pre_shop_order_ref]
                               ,[totalqty]
                               ,[actual_price]
                               ,[price]
                               ,[currency]
                               ,[apex_code]
                               ,[remarks]
                               ,[ord_season]
                               ,[ord_season_year]
                               ,[SOCKS_LABEL]
                               ,[SHOE_BOX]
                               ,[shoe_box_size]
                               ,[HANG_TAG]
                               ,[LEAFLET]
                               ,[ANTIFURTO]
                               ,[HANG_TAG_2]
                              ,[LOGO]
                              ,[PICTOGRAM_INFO]
                              ,[OTHERS_INFO]
                              ,[TS_REMARKS]
                               ,[user_id]
                               ,[entry_date]
                               ,[update_date]
                               ,[update_status]
                               ,[stampa_upper1]
                            ,[stampa_upper2]
                            ,[stampa_upper3]
                            ,[stampa_upper4]
                            ,[stampa_upper5]
                            ,[stampa_lining1]
                            ,[stampa_lining2]
                            ,[stampa_socks]
                            ,[stampa_sole]
                            ,[wrapping_paper]
                          ,[shoe_filler]
                          ,[shipment_mode]
                          ,[prev_claim_qc]
                          ,[prev_claim_packing]

                          ,[HANG_TAG_3]
                          ,[ANTI_MOULD_STICKER]
                          ,[ncd_effec_percent]
                          ,[adjusted_price]
                          ,[minimum_price]
                          ,[pre_cost]
                          ,[destination]
                          ,[model_name]
                          ,[shop_order_type]
                          ,[order_creation_date]
                          --,[style_name]
                          ,[part_color]
                          ,[chd_date]
                          ,[ehd_date]
                          ,[cdd]
                          ,[order_category]
                          ,[delivery_place]
                          ,[week_number]
                          ,[week_number_chd]
                          ,[price_adjustment]
                          ,[season]
                          ,[season_year]
                          ,[cbd_date]
                          ,[ib_remarks]
                          ,[site])
                        VALUES
                               ('$order_id'
                               ,'$cust_code'
                               ,'$cust_name'
                               ,'$cust_po_date'
                               ,'$cust_po_no'
                               ,'$po_ref_no'
                               ,'$order_receive_date'
                               ,'$cd_date'
                               ,'$sample_order_no'
                               ,'$PI_no'
                               ,'$agent_responsible'
                               ,'$confirm_status'
                               ,'$im_status'
                               ,'$order_type'
                               ,'$Priority'
                               ,'$cust_item_no'
                               ,'$apex_sales_part'
                               ,'$old_apex_aritcle'
                               ,'$last'
                               ,'$upper_leather_1'
                               ,'$upper_leather_2'
                               ,'$upper_leather_3'
                               ,'$upper_leather_4'
                               ,'$upper_leather_5'
                               ,'$lining'
                               ,'$lining2'
                               ,'$socks'
                               ,'$outsole_article'
                               ,'$pre_shop_order_ref'
                               , $totalqty
                               , $price
                               , $price
                               ,'$currency'
                               ,'$apex_code'
                               ,'$remarks'
                               ,'$ord_season'
                               , $ord_season_year
                               ,'$SOCKS_LABEL'
                               ,'$SHOE_BOX'
                               ,'$shoe_box_size'
                               ,'$HANG_TAG'
                               ,'$LEAFLET'
                               ,'$ANTIFURTO'
                               ,'$HANG_TAG_2'
                               ,'$LOGO'
                               ,'$PICTOGRAM_INFO'
                               ,'$OTHERS_INFO'
                               ,'$TS_REMARKS'
                               ,'$user_id'
                               ,'$entry_date'
                               ,'$update_date'
                               , $update_status
                               ,'$stampa_upper1'
                                ,'$stampa_upper2'
                                ,'$stampa_upper3'
                                ,'$stampa_upper4'
                                ,'$stampa_upper5'
                                ,'$stampa_lining1'
                                ,'$stampa_lining2'
                                ,'$stampa_socks'
                                ,'$stampa_sole'
                                ,'$wrapping_paper'
                                ,'$shoe_filler'
                                ,'$shipment_mode'
                                ,'$prev_claim_qc'
                                ,'$prev_claim_packing'

                                ,'$HANG_TAG_3'
                                ,'$ANTI_MOULD_STICKER'
                                ,$ncd_effec_percent
                                ,$adjusted_price
                                ,$minimum_price
                                ,$pre_cost
                                ,'$destination'
                                ,'$model_name'
                                ,'$shop_order_type'
                                ,'$order_creation_date'
                               -- ,'$style_name'
                                ,'$part_color'
                                ,'$chd_date'
                                ,'$ehd_date'
                                ,'$cdd'
                                ,'$order_category'
                                ,'$delivery_place'
                                ,'$week_number'
                                ,'$week_number_chd'
                                ,'$price_adjustment'
                                ,'$season'
                                ,'$season_year'
                                ,'$cbd_date'
                                ,'$ib_remarks'
                                ,'$site'  
                                )";
                   //  echo $sql;
                    odbc_exec($conn_db, $sql);


                    
                    
                    
                    /**
                     * Packing Assortment Image Process
                     * Start
                     */
                    if (isset($_FILES["assort_img"])) {
                        $dir_dest = "Packing_assortment";
                        $handle = new Upload($_FILES['assort_img']);
                        $assort_name = $order_id . "_assort_" . uniqid();
                        if ($handle->uploaded) {

                            $handle->image_resize = true;
                            $handle->image_ratio_y = true;
                            $handle->image_x = 1350;
                            $handle->file_new_name_body = $assort_name;
                            $EXT = $handle->file_src_name_ext;

                            $handle->Process($dir_dest);

                            // we check if everything went OK
                            if ($handle->processed) {
                                $path = "Packing_assortment/" . $assort_name . "." . $EXT;
                                $query = " UPDATE tbl_order "
                                        . " SET pack_assort='$path'"
                                        . " WHERE order_id=$order_id";
                                odbc_exec($conn_db, $query);
                            }
                        }
                    }

                    /**
                     * Packing Assortment Image Process
                     * End
                     */
                    
                    
                    /* Start insert into tbl_order_history */

                    
                     order_history($order_id);



                    /* End insert into tbl_order_history */


                    $size_region = clean($_POST["size_region"]);

					$size23 = clean($_POST["qty23"]);
                    $size24 = clean($_POST["qty24"]);
                    $size25 = clean($_POST["qty25"]);
                    $size26 = clean($_POST["qty26"]);
					$size27 = clean($_POST["qty27"]);
                    $size28 = clean($_POST["qty28"]);

                    $size29 = clean($_POST["qty29"]);
                    $size30 = clean($_POST["qty30"]);
              

                    $size31 = clean($_POST["qty31"]);
                    $size32 = clean($_POST["qty32"]);
                    $size33 = clean($_POST["qty33"]);
                    $size34 = clean($_POST["qty34"]);
                    $size35 = clean($_POST["qty35"]);
                    $size36 = clean($_POST["qty36"]);
                    $size37 = clean($_POST["qty37"]);
                    $size38 = clean($_POST["qty38"]);
                    $size39 = clean($_POST["qty39"]);
                    $size40 = clean($_POST["qty40"]);
                    $size41 = clean($_POST["qty41"]);
                    $size42 = clean($_POST["qty42"]);
                    $size43 = clean($_POST["qty43"]);
                    $size44 = clean($_POST["qty44"]);
                    $size45 = clean($_POST["qty45"]);
                    $size46 = clean($_POST["qty46"]);
                    $size47 = clean($_POST["qty47"]);
                    $size48 = clean($_POST["qty48"]);
				//	$width  = clean($_POST["width"]);

                    $query = "INSERT INTO tbl_order_quantity (order_id, price,size23,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) VALUES($order_id, $price,$size23,$size24,$size25,$size26,$size27,$size28,$size29, $size30, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,$totalqty,'$size_region')";
                    odbc_exec($conn_db, $query);

                    
                    $size_region = clean($_POST["size_region"]);
                    $size24 = clean($_POST["pcb24"]);
                    $size25 = clean($_POST["pcb25"]);
                    $size26 = clean($_POST["pcb26"]);
                    $size27 = clean($_POST["pcb27"]);
                    $size28 = clean($_POST["pcb28"]);
                    $size29 = clean($_POST["pcb29"]);
                    $size30 = clean($_POST["pcb30"]);
                    $size31 = clean($_POST["pcb31"]);
                    $size32 = clean($_POST["pcb32"]);
                    $size33 = clean($_POST["pcb33"]);
                    $size34 = clean($_POST["pcb34"]);
                    $size35 = clean($_POST["pcb35"]);
                    $size36 = clean($_POST["pcb36"]);
                    $size37 = clean($_POST["pcb37"]);
                    $size38 = clean($_POST["pcb38"]);
                    $size39 = clean($_POST["pcb39"]);
                    $size40 = clean($_POST["pcb40"]);
                    $size41 = clean($_POST["pcb41"]);
                    $size42 = clean($_POST["pcb42"]);
                    $size43 = clean($_POST["pcb43"]);
                    $size44 = clean($_POST["pcb44"]);
                    $size45 = clean($_POST["pcb45"]);
                    $size46 = clean($_POST["pcb46"]);
                    $size47 = clean($_POST["pcb47"]);
                    $size48 = clean($_POST["pcb48"]);

                    $pcb_query = "INSERT INTO tbl_order_pcb_quantity (order_id, price,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) VALUES($order_id, $price,$size24,$size25,$size26,$size27,$size28,$size29, $size30, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,$totalqty,'$size_region')";
                    odbc_exec($conn_db, $pcb_query);


                    $size_region = clean($_POST["size_region"]);
                    $size24 = clean($_POST["ue24"]);
                    $size25 = clean($_POST["ue25"]);
                    $size26 = clean($_POST["ue26"]);
                    $size27 = clean($_POST["ue27"]);
                    $size28 = clean($_POST["ue28"]);
                    $size29 = clean($_POST["ue29"]);
                    $size30 = clean($_POST["ue30"]);
                    $size31 = clean($_POST["ue31"]);
                    $size32 = clean($_POST["ue32"]);
                    $size33 = clean($_POST["ue33"]);
                    $size34 = clean($_POST["ue34"]);
                    $size35 = clean($_POST["ue35"]);
                    $size36 = clean($_POST["ue36"]);
                    $size37 = clean($_POST["ue37"]);
                    $size38 = clean($_POST["ue38"]);
                    $size39 = clean($_POST["ue39"]);
                    $size40 = clean($_POST["ue40"]);
                    $size41 = clean($_POST["ue41"]);
                    $size42 = clean($_POST["ue42"]);
                    $size43 = clean($_POST["ue43"]);
                    $size44 = clean($_POST["ue44"]);
                    $size45 = clean($_POST["ue45"]);
                    $size46 = clean($_POST["ue46"]);
                    $size47 = clean($_POST["ue47"]);
                    $size48 = clean($_POST["ue48"]);

                    $ue_query = "INSERT INTO tbl_order_ue_quantity (order_id, price,size24,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) VALUES($order_id, $price,$size24,$size25,$size26,$size27,$size28,$size29, $size30, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,$totalqty,'$size_region')";
                    odbc_exec($conn_db, $ue_query);




                    /* File Upload Start */

                    /* File Upload Start */

                    // start Purchase ORDER
                    if (isset($_FILES['Upload_File_OP'])) {
                        for ($i = 0; $i < count($_FILES['Upload_File_OP']['name']); $i++) {
                            $name = $_FILES['Upload_File_OP']['name'][$i];
                            echo $name;
                            if (strlen($name) > 0) {
                                list($txt, $ext) = explode(".", $name);

                                $ext = explode('.', basename($_FILES['Upload_File_OP']['name'][$i]));
                                $target_path = "uploads/";
                                $target_path = $target_path . $order_id . "_" . $txt . "." . $ext[count($ext) - 1];

                                if (move_uploaded_file($_FILES['Upload_File_OP']['tmp_name'][$i], $target_path)) {

                                    $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
						           ,[field_name]
								   ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'PO'
						           ,'$name'
						           ,'$target_path')";

                                    odbc_exec($conn_db, $query);
                                }
                            }
                        }
                    }
                    //start Techincal Sheet

                    if (isset($_FILES['Upload_File_TS'])) {
                        for ($i = 0; $i < count($_FILES['Upload_File_TS']['name']); $i++) {
                            $name = $_FILES['Upload_File_TS']['name'][$i];
                            if (strlen($name) > 0) {
                                list($txt, $ext) = explode(".", $name);

                                $ext = explode('.', basename($_FILES['Upload_File_TS']['name'][$i]));
                                $target_path = "uploads/";
                                $target_path = $target_path . $order_id . "_" . $txt . "." . $ext[count($ext) - 1];

                                if (move_uploaded_file($_FILES['Upload_File_TS']['tmp_name'][$i], $target_path)) {

                                    $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'TS'
						           ,'$name'
						           ,'$target_path')";

                                    odbc_exec($conn_db, $query);
                                }
                            }
                        }
                    }
                    // Packing Assortment

                    if (isset($_FILES['Upload_File_PA'])) {
                        for ($i = 0; $i < count($_FILES['Upload_File_PA']['name']); $i++) {
                            $name = $_FILES['Upload_File_PA']['name'][$i];
                            if (strlen($name) > 0) {
                                list($txt, $ext) = explode(".", $name);

                                $ext = explode('.', basename($_FILES['Upload_File_PA']['name'][$i]));
                                $target_path = "uploads/";
                                $target_path = $target_path . $order_id . "_" . $txt . "." . $ext[count($ext) - 1];

                                if (move_uploaded_file($_FILES['Upload_File_PA']['tmp_name'][$i], $target_path)) {

                                    $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'PA'
						           ,'$name'
						           ,'$target_path')";

                                    odbc_exec($conn_db, $query);
                                }
                            }
                        }
                    }
                    // Customer Information
                    if (isset($_FILES['Upload_File_CI'])) {
                        for ($i = 0; $i < count($_FILES['Upload_File_CI']['name']); $i++) {
                            $name = $_FILES['Upload_File_CI']['name'][$i];
                            if (strlen($name) > 0) {
                                list($txt, $ext) = explode(".", $name);

                                $ext = explode('.', basename($_FILES['Upload_File_CI']['name'][$i]));
                                $target_path = "uploads/";
                                $target_path = $target_path . $order_id . "_" . $txt . "." . $ext[count($ext) - 1];

                                if (move_uploaded_file($_FILES['Upload_File_CI']['tmp_name'][$i], $target_path)) {

                                    $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'CI'
						           ,'$name'
						           ,'$target_path')";

                                    odbc_exec($conn_db, $query);
                                }
                            }
                        }
                    }

                    // Others File
                    if (isset($_FILES['Upload_File_other'])) {
                        for ($i = 0; $i < count($_FILES['Upload_File_other']['name']); $i++) {
                            $name = $_FILES['Upload_File_other']['name'][$i];
                            if (strlen($name) > 0) {
                                list($txt, $ext) = explode(".", $name);

                                $ext = explode('.', basename($_FILES['Upload_File_other']['name'][$i]));
                                $target_path = "uploads/";
                                $target_path = $target_path . $order_id . "_" . $txt . "." . $ext[count($ext) - 1];

                                if (move_uploaded_file($_FILES['Upload_File_other']['tmp_name'][$i], $target_path)) {

                                    $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Others'
						           ,'$name'
						           ,'$target_path')";

                                    odbc_exec($conn_db, $query);
                                }
                            }
                        }
                    }


                    /*                     * * Packing Assortment table data update **** */

                    // start Purchase ORDER




                    /*                     * * Packing Assortment table data update **** */


                    //print_r ($_POST); 

                    foreach ($_POST['carton_qty'] as $i => $ass_code) {
                        //echo $i;

                        $ass_code = clean($_POST['ass_code']);
                        $pair_per_carton = clean($_POST["pair_per_carton"][$i]);
                        $carton_qty = clean($_POST["carton_qty"][$i]);
                        $pair_qty = clean($_POST["pair_qty"][$i]);
                        $qty_pa25 = clean($_POST["qty_pa25"][$i]);
                        $qty_pa26 = clean($_POST["qty_pa26"][$i]);
						$qty_pa27 = clean($_POST["qty_pa27"][$i]);
                        $qty_pa28 = clean($_POST["qty_pa28"][$i]);
                        $qty_pa29 = clean($_POST["qty_pa29"][$i]);
                        $qty_pa30 = clean($_POST["qty_pa30"][$i]);                       
                        $qty_pa31 = clean($_POST["qty_pa31"][$i]);
                        $qty_pa32 = clean($_POST["qty_pa32"][$i]);

                        $qty_pa33 = clean($_POST["qty_pa33"][$i]);
                        $qty_pa34 = clean($_POST["qty_pa34"][$i]);
                        $qty_pa35 = clean($_POST["qty_pa35"][$i]);
                        $qty_pa36 = clean($_POST["qty_pa36"][$i]);
                        $qty_pa37 = clean($_POST["qty_pa37"][$i]);
                        $qty_pa38 = clean($_POST["qty_pa38"][$i]);
                        $qty_pa39 = clean($_POST["qty_pa39"][$i]);
                        $qty_pa40 = clean($_POST["qty_pa40"][$i]);
                        $qty_pa41 = clean($_POST["qty_pa41"][$i]);
                        $qty_pa42 = clean($_POST["qty_pa42"][$i]);
                        $qty_pa43 = clean($_POST["qty_pa43"][$i]);
                        $qty_pa44 = clean($_POST["qty_pa44"][$i]);
                        $qty_pa45 = clean($_POST["qty_pa45"][$i]);
                        $qty_pa46 = clean($_POST["qty_pa46"][$i]);
                        $qty_pa47 = clean($_POST["qty_pa47"][$i]);
                        $qty_pa48 = clean($_POST["qty_pa48"][$i]);


                        if ($ass_code != '0') {
                            $query = "INSERT INTO tbl_packing_assortment (order_id, ass_code, pair_per_carton, carton_qty, pair_qty,qty_pa25, qty_pa26,qty_pa27, qty_pa28, qty_pa29, qty_pa30,  qty_pa31, qty_pa32, qty_pa33, qty_pa34, qty_pa35, qty_pa36, qty_pa37, qty_pa38, qty_pa39, qty_pa40, qty_pa41, qty_pa42, qty_pa43, qty_pa44, qty_pa45, qty_pa46, qty_pa47, qty_pa48) VALUES($order_id, '$ass_code', $pair_per_carton,  $carton_qty, $pair_qty,$qty_pa25, $qty_pa26,$qty_pa27,$qty_pa28,$qty_pa29, $qty_pa30, $qty_pa31, $qty_pa32, $qty_pa33, $qty_pa34, $qty_pa35, $qty_pa36, $qty_pa37, $qty_pa38, $qty_pa39, $qty_pa40, $qty_pa41, $qty_pa42, $qty_pa43, $qty_pa44, $qty_pa45, $qty_pa46, $qty_pa47, $qty_pa48)";

                            odbc_exec($conn_db, $query);
                        }
                    }


                    if (!odbc_error()) {
                        odbc_commit($conn_db);
                        echo '<script language="javascript">	alert("Order ' . $order_id . ' Save Successfully");	</script>';


                        $_SESSION["order_save_success"] = "Order ID '.$order_id.' Save Successfully";
                    } else
                        odbc_rollback($conn_db);

                    odbc_close($conn_db);
                } // save
            }

// function order_submit

            function order_history($order_id){

                require('admin/connection.php');

                    $sql = "INSERT INTO [tbl_order_history] ([order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[cwd_date]
      ,[shop_order_no]
      ,[work_status]
      ,[confirm_status]
      ,[order_type]
      ,[Priority]
      ,[cust_item_no]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[upper_leather_1]
      ,[upper_leather_2]
      ,[upper_leather_3]
      ,[upper_leather_4]
      ,[upper_leather_5]
      ,[socks]
      ,[lining]
      ,[lining2]
      ,[outsole_article]
      ,[pre_shop_order_ref]
      ,[apex_code]
      ,[PI_no]
      ,[agent_responsible]
      ,[im_status]
      ,[order_status]
      ,[totalqty]
      ,[price]
      ,[currency]
      ,[update_status]
      ,[remarks]
      ,[user_id]
      ,[entry_date]
      ,[rd_date]
      ,[rd_sys_update]
      ,[update_date]
      ,[pd_date]
      ,[sample_order_no]
      ,[cust_po_date]
      ,[ord_season]
      ,[ord_season_year]
      ,[SOCKS_LABEL]
      ,[SHOE_BOX]
      ,[HANG_TAG]
      ,[LEAFLET]
      ,[ANTIFURTO]
      ,[HANG_TAG_2]
      ,[LOGO]
      ,[PICTOGRAM_INFO]
      ,[OTHERS_INFO]
      ,[TS_REMARKS]
      ,[rd_remarks]
      ,[update_by]
      ,[spec_status]
      ,[wrapping_paper]
      ,[shoe_filler]
      ,[pack_assort]
      ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
      ,[stampa_lining1]
      ,[stampa_lining2]
      ,[stampa_socks]
      ,[stampa_sole]
      ,[revision]
      ,[review_area]
      ,[shipment_mode]
      ,[shoe_box_size]
      ,[spec_status_update_date]
      ,[prev_claim_qc]
      ,[prev_claim_packing]
      ,[rda_date]
      ,[SO_CODE]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL]
      ,[ncd_effec_percent]
      ,[adjusted_price]
      ,[minimum_price]
      ,[pre_cost]
      ,[ANTI_MOULD_STICKER]
      ,[HANG_TAG_3]
      ,[min_price_remarks]
      ,[min_price_season]
      ,[pre_cost_remarks]
      ,[min_price_combination]
      ,[actual_price]
      ,[price_change_remarks]
      ,[destination]
      ,[model_name]
      ,[shop_order_type]
      ,[order_creation_date]
                        --  ,[style_name]
                          ,[part_color]
                          ,[chd_date]
                          ,[ehd_date]
                          ,[cdd]
                          ,[order_category]
                          ,[delivery_place]
                          ,[week_number]
                          ,[week_number_chd]
                          ,[price_adjustment]
                          ,[season]
                          ,[season_year]
                          ,[cbd_date]
                          ,[site]
      )
    SELECT  [order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[cwd_date]
      ,[shop_order_no]
      ,[work_status]
      ,[confirm_status]
      ,[order_type]
      ,[Priority]
      ,[cust_item_no]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[upper_leather_1]
      ,[upper_leather_2]
      ,[upper_leather_3]
      ,[upper_leather_4]
      ,[upper_leather_5]
      ,[socks]
      ,[lining]
      ,[lining2]
      ,[outsole_article]
      ,[pre_shop_order_ref]
      ,[apex_code]
      ,[PI_no]
      ,[agent_responsible]
      ,[im_status]
      ,[order_status]
      ,[totalqty]
      ,[price]
      ,[currency]
      ,[update_status]
      ,[remarks]
      ,[user_id]
      ,[entry_date]
      ,[rd_date]
      ,[rd_sys_update]
      ,[update_date]
      ,[pd_date]
      ,[sample_order_no]
      ,[cust_po_date]
      ,[ord_season]
      ,[ord_season_year]
      ,[SOCKS_LABEL]
      ,[SHOE_BOX]
      ,[HANG_TAG]
      ,[LEAFLET]
      ,[ANTIFURTO]
      ,[HANG_TAG_2]
      ,[LOGO]
      ,[PICTOGRAM_INFO]
      ,[OTHERS_INFO]
      ,[TS_REMARKS]
      ,[rd_remarks]
      ,[update_by]
      ,[spec_status]
      ,[wrapping_paper]
      ,[shoe_filler]
      ,[pack_assort]
      ,[stampa_upper1]
      ,[stampa_upper2]
      ,[stampa_upper3]
      ,[stampa_upper4]
      ,[stampa_upper5]
      ,[stampa_lining1]
      ,[stampa_lining2]
      ,[stampa_socks]
      ,[stampa_sole]
      ,[revision]
      ,[review_area]
      ,[shipment_mode]
      ,[shoe_box_size]
      ,[spec_status_update_date]
      ,[prev_claim_qc]
      ,[prev_claim_packing]
      ,[rda_date]
      ,[SO_CODE]
      ,[PREFISSO]
      ,[NORDCLI]
      ,[NRIGOCL]
      ,[ncd_effec_percent]
      ,[adjusted_price]
      ,[minimum_price]
      ,[pre_cost]
      ,[ANTI_MOULD_STICKER]
      ,[HANG_TAG_3]
      ,[min_price_remarks]
      ,[min_price_season]
      ,[pre_cost_remarks]
      ,[min_price_combination]
       ,[actual_price]
      ,[price_change_remarks]
      ,[destination]
      ,[model_name]
      ,[shop_order_type]
      ,[order_creation_date]
                        --  ,[style_name]
                          ,[part_color]
                          ,[chd_date]
                          ,[ehd_date]
                          ,[cdd]
                          ,[order_category]
                          ,[delivery_place]
                          ,[week_number]
                          ,[week_number_chd]
                          ,[price_adjustment]
                          ,[season]
                          ,[season_year]
                          ,[cbd_date]
                          ,[site]
      
                                FROM tbl_order WHERE order_id in($order_id) ";

                    odbc_exec($conn_db, $sql);
            }



            function getWeeks($date, $rollover)
            {
                $cut = substr($date, 0, 8);
                $daylen = 86400;

                $timestamp = strtotime($date);
                $first = strtotime($cut . "00");
                $elapsed = ($timestamp - $first) / $daylen;

                $weeks_number = 1;

                for ($i = 1; $i <= $elapsed; $i++)
                {
                    $dayfind = $cut . (strlen($i) < 2 ? '0' . $i : $i);
                    $daytimestamp = strtotime($dayfind);

                    $day = strtolower(date("l", $daytimestamp));

                    if($day == strtolower($rollover))  $weeks_number ++;
                }

                return $weeks_number;
            }

            function order_search_form() {

                $user_id = $_SESSION['SESS_MEMBER_ID'];
                ?>

                <div class="sidebar">

                    <ul>

                        <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                        <li>
                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                        </li>
                    </ul>

                </div>

                <div class="main-area">

                    <div class="table-content">

                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4>Order Search Form</h4>
                            </div>
                        </div>		

                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                        <div class="container-fluid">
                            <div class="row-fluid">
                                <div class="span3">
                                    <div class="widget">
                                        <div class="widget-title">
                                            <h5>Search</h5>
                                        </div>

                                        <div class="padded">					
                                            <table>
                                                <tr>
                                                    <td> Search From </td>
                                                    <td>
                                                        <select name="field_name" id="field_name" class="input-medium">
                                                            <option value="order_id"> Order ID </option>
                                                            <option value="cust_code"> Customer Code </option>
                                                            <option value="cust_name"> Customer </option>
                                                            <option value="apex_sales_part">Apex Sales Part </option>
                                                            <option value="last">Last </option>
                                                            <option value="cust_po_no">Customer PO No </option>
                                                        </select>	
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> Like </td>
                                                    <td> <input type="text" required="required" id="search" class="input-medium" name="search" /> </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                </div><!--div span3-->

                                <div class="span9" id="result_order_details">
                                    <div class="widget">
                                        <div class="widget-title">
                                            <h5>Search Result/s</h5>
                                        </div>

                                        <div class="padded">
                                            <div id="search_result" class="search_result">
                                            </div>

                                        </div>
                                    </div>


                                </div><!--span9-->
                            </div><!-- div row fluid-->
                        </div>
                    </div>
                </div>

                <?php
            }

            function search_for_update_order() {
                ?>

                <div class="sidebar">

                    <ul>

                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>

                        <li>
                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                        </li>
                    </ul>

                </div>

                <div class="main-area">

                    <div class="table-content">

                        <div class="headerbar">
                            <div style="padding:1px;">
                                <h4> SEARCH FOR UPDATE </h4>
                            </div>

                        </div>		


                        <?php
                        include('admin/connection.php');
                        $user_id = $_SESSION['SESS_MEMBER_ID'];

                        if ($_SESSION['SESS_PREVELIGE'] == "admin" or $_SESSION['SESS_PREVELIGE'] == "IM Admin") {
                            $sql = "SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE [update_status]=1 AND [order_status]=1 ";
                        } else {
                            $sql = "SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE [update_status]=1 AND [order_status]=1 and b.im_responsable='$user_id' ";
                        }
                        $rs = odbc_exec($conn_db, $sql);
                        if (!$rs) {
                            exit("Error in SQL" . $rs);
                        }

                        $count = odbc_num_rows($rs);
                        echo '<div class="headerbar"><h5> Total ' . $count . ' record/s found.</h5></div>';

                        echo "<table class='table' id='order_summary'>";
                        echo "<tr><th>Order ID</th>";
                        echo "<th>Cust Code</th>";
                        echo "<th>Cust. Name</th>";
                        echo "<th>Apex Artical</th>";
                        echo "<th>Old Artical</th>";
                        echo "<th>Customer Item</th>";
                        echo "<th>Customer Po.No</th>";
                        echo "<th>Last</th>";
                        echo "<th width='70px'>Action</th><tr>";

                        while (odbc_fetch_array($rs)) {

                            $sl = odbc_result($rs, "sl");
                            $order_id = odbc_result($rs, "order_id");
                            $cust_code = odbc_result($rs, "cust_code");
                            $cust_name = odbc_result($rs, "cust_name");
                            $cust_po_no = odbc_result($rs, "cust_po_no");
                            $po_ref_no = odbc_result($rs, "po_ref_no");
                            $order_receive_date = odbc_result($rs, "order_receive_date");
                            $cd_date = odbc_result($rs, "cd_date");
                            $cwd_date = odbc_result($rs, "cwd_date");
                            $shop_order_no = odbc_result($rs, "shop_order_no");
                            $work_status = odbc_result($rs, "work_status");
                            $confirm_status = odbc_result($rs, "confirm_status");
                            $order_type = odbc_result($rs, "order_type");
                            $Priority = odbc_result($rs, "Priority");
                            $cust_item_no = odbc_result($rs, "cust_item_no");
                            $apex_sales_part = odbc_result($rs, "apex_sales_part");
                            $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
                            $last = odbc_result($rs, "last");
                            $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                            $upper_leather_2 = odbc_result($rs, "upper_leather_2");
                            $lining = odbc_result($rs, "lining");
                            $outsole_article = odbc_result($rs, "outsole_article");
                            $socks = odbc_result($rs, "socks");
                            $pre_shop_order_ref = odbc_result($rs, "pre_shop_order_ref");
                            $currency = odbc_result($rs, "currency");
                            $totalqty = odbc_result($rs, "totalqty");
                            $price = odbc_result($rs, "price");
                            $update_status = odbc_result($rs, "update_status");

                            echo "<tr><td>" . $order_id . "</td>";
                            echo "<td>" . $cust_code . "</td>";
                            echo "<td>" . $cust_name . "</td>";
                            echo "<td>" . $apex_sales_part . "</td>";
                            echo "<td>" . $old_apex_aritcle . "</td>";
                            echo "<td>" . $cust_item_no . "</td>";
                            echo "<td>" . $cust_po_no . "</td>";
                            echo "<td>" . $last . "</td>";
                            echo "<td>";
                            echo "abid";
                            if (SeekRecord("tbl_om_data", "order_id=$order_id AND  technical_sheet_status='Delivered to Floor' ") == false) {

                                echo "<form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>
		                    <input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='" . $order_id . "'><button type='submit' name='submit' value='Edit'>Edit</button></form>";
                            }
                            echo "</td><tr>";
                        }

                        echo "</table>";
                        ?>		

                    </div>

                </div>
            </div>

        </div>
        <!--</div>-->


        <?php
    }

    function order_update_form() {
        include('admin/connection.php');

        $action = $_POST['action'];
        $order_id = clean($_POST['order_id']);

        if (isset($action) == true && $action == 'Update') {

            $sql = "SELECT *  FROM [tbl_order]  WHERE [update_status]<>0 AND [order_id]=$order_id";


            $rs = odbc_exec($conn_db, $sql);
            if (!$rs) {
                exit("Error in SQL" . $rs);
            }

            $count = 0;
            $count = odbc_num_rows($rs);
            if ($count < 1) {
                echo '<div class="alert"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Warning!</strong> Sorry this id is not a valid or inactive for update. Try with valid id. </div>';

                search_for_update_order();
            } else {
                $cust_code = odbc_result($rs, "cust_code");
                $cust_name = odbc_result($rs, "cust_name");
                $cust_sl = ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "sl");
                $cust_po_date = date('Y-m-d', strtotime(odbc_result($rs, "cust_po_date")));
                if ($cust_po_date == '1970-01-01') {
                    $cust_po_date = '';
                }


                $cust_po_no = odbc_result($rs, "cust_po_no");
                $po_ref_no = odbc_result($rs, "po_ref_no");
                $order_receive_date = odbc_result($rs, "order_receive_date");
                $cd_date = odbc_result($rs, "cd_date");

                $sample_order_no = odbc_result($rs, "sample_order_no");

                $pd_date = date('Y-m-d', strtotime(odbc_result($rs, "pd_date")));
                if ($pd_date == '1970-01-01') {
                    $pd_date = '';
                }

                $cwd_date = odbc_result($rs, "cwd_date");
                $shop_order_no = odbc_result($rs, "shop_order_no");
                $work_status = odbc_result($rs, "work_status");
                $confirm_status = odbc_result($rs, "confirm_status");
                $im_status = odbc_result($rs, "im_status");
                if ($im_status == "") {
                    $im_status = "PLANNED";
                }

                $PI_no = odbc_result($rs, "PI_no");
                $agent_responsible = odbc_result($rs, "agent_responsible");

                $order_type = odbc_result($rs, "order_type");
                $Priority = mb_strtoupper(odbc_result($rs, "Priority"));
                if (!$Priority) {
                    $Priority = 'NORMAL';
                }
                $cust_item_no = odbc_result($rs, "cust_item_no");
                $apex_sales_part = trim(odbc_result($rs, "apex_sales_part"));
                $old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
                $last = odbc_result($rs, "last");
                $upper_leather_1 = odbc_result($rs, "upper_leather_1");
                $upper_leather_2 = odbc_result($rs, "upper_leather_2");
                $upper_leather_3 = odbc_result($rs, "upper_leather_3");
                $upper_leather_4 = odbc_result($rs, "upper_leather_4");
                $upper_leather_5 = odbc_result($rs, "upper_leather_5");
                $lining = odbc_result($rs, "lining");
                $lining2 = odbc_result($rs, "lining2");
                $outsole_article = odbc_result($rs, "outsole_article");
                $socks = odbc_result($rs, "socks");
                $pre_shop_order_ref = odbc_result($rs, "pre_shop_order_ref");
                $currency = odbc_result($rs, "currency");
                $apex_code = odbc_result($rs, "apex_code");
                $remarks = odbc_result($rs, "remarks");
                $totalqty = odbc_result($rs, "totalqty");
                $price = odbc_result($rs, "price");

                $update_status = odbc_result($rs, "update_status");
                $order_status = odbc_result($rs, "order_status");

                $rd_date = date('Y-m-d', strtotime(odbc_result($rs, "rd_date")));
                $rd_sys_update = odbc_result($rs, "rd_sys_update");

                $ord_season = odbc_result($rs, "ord_season");
                $ord_season_year = odbc_result($rs, "ord_season_year");

                $SOCKS_LABEL = odbc_result($rs, "SOCKS_LABEL");
                $SHOE_BOX = odbc_result($rs, "SHOE_BOX");
                $shoe_box_size= odbc_result($rs,"shoe_box_size");

                $HANG_TAG = odbc_result($rs, "HANG_TAG");
                $LEAFLET = odbc_result($rs, "LEAFLET");
                $ANTIFURTO = odbc_result($rs, "ANTIFURTO");

                $HANG_TAG_2 = odbc_result($rs, "HANG_TAG_2");
                $PICTOGRAM_INFO = odbc_result($rs, "PICTOGRAM_INFO");
                $LOGO = odbc_result($rs, "LOGO");
                $OTHERS_INFO = odbc_result($rs, "OTHERS_INFO");
                $TS_REMARKS = odbc_result($rs, "TS_REMARKS");
                
                $stampa_upper1 = odbc_result($rs, "stampa_upper1");
                $stampa_upper2 = odbc_result($rs, "stampa_upper2");
                $stampa_upper3 = odbc_result($rs, "stampa_upper3");
                $stampa_upper4 = odbc_result($rs, "stampa_upper4");
                $stampa_upper5 = odbc_result($rs, "stampa_upper5");
                $stampa_lining1 = odbc_result($rs, "stampa_lining1");
                $stampa_lining2 = odbc_result($rs, "stampa_lining2");
                $stampa_socks = odbc_result($rs, "stampa_socks");
                $stampa_sole = odbc_result($rs, "stampa_sole");
                
                
                 $wrapping_paper = odbc_result($rs, "wrapping_paper");
                 $destination = odbc_result($rs, "destination");
                 $model_name = odbc_result($rs, "model_name");
                 $shop_order_type = odbc_result($rs,"shop_order_type");

                 // Invent order added
                 $order_creation_date = odbc_result($rs,"order_creation_date");
                // $style_name = odbc_result($rs,"style_name");
                 $part_color = odbc_result($rs,"part_color");
                 $chd_date = odbc_result($rs,"chd_date");
                 $ehd_date = odbc_result($rs,"ehd_date");
                 $cdd = odbc_result($rs,"cdd");
                 $order_type = odbc_result($rs,"order_type");
                 $order_category=odbc_result($rs,"order_category");
                 $delivery_place = odbc_result($rs,"delivery_place");
                 $week_number = odbc_result($rs,"week_number");
                 $week_number_chd = odbc_result($rs,"week_number_chd");
                 $remarks = odbc_result($rs,"remarks");
               //  $price_adjustment = odbc_result($rs,"price_adjustment");
               $price_adjustment1 = odbc_result($rs,"price_adjustment");
                /*Modified by Sajeeb 05112023 10AM */
                $price_adjustment = number_format($price_adjustment1, 2);
                 $season = odbc_result($rs,"season");
                 $season_year = odbc_result($rs,"season_year");
                 $cbd_date = odbc_result($rs,"cbd_date");
                 $ib_remarks = odbc_result($rs,"ib_remarks");


                 //Invent Order ends
                
                $shoe_filler = odbc_result($rs, "shoe_filler");

                $pack_assort = odbc_result($rs, "pack_assort");

                $shipment_mode=odbc_result($rs,"shipment_mode"); 

                $prev_claim_qc=odbc_result($rs, "prev_claim_qc");
                $prev_claim_packing=odbc_result($rs, "prev_claim_packing"); 

                 $ANTI_MOULD_STICKER = odbc_result($rs, "ANTI_MOULD_STICKER"); // new add 9/7/18
                $HANG_TAG_3 = odbc_result($rs, "HANG_TAG_3"); // new add 9/7/18



                $ncd_effec_percent=odbc_result($rs,"ncd_effec_percent");
                if($ncd_effec_percent=="")
                    $ncd_effec_percent=0;

                $adjusted_price=odbc_result($rs,"adjusted_price");
                if($adjusted_price=="")
                    $adjusted_price=0;

                $minimum_price=odbc_result($rs,"minimum_price");
                if($minimum_price=="")
                    $minimum_price=0;


                $actual_price=odbc_result($rs,"actual_price");
                if($actual_price=="")
                    $actual_price=0;
                $price_change_remarks=odbc_result($rs,"price_change_remarks");



                $pre_cost=odbc_result($rs,"pre_cost");
                if($pre_cost=="")
                    $pre_cost=0;
                
                $PREFISSO=odbc_result($rs, "PREFISSO");
                $NORDCLI=odbc_result($rs, "NORDCLI");
                $NRIGOCL=odbc_result($rs, "NRIGOCL");  
                $site = odbc_result($rs,"site");
            }
            ?>




            <div class="sidebar">


                <form method="POST" action="home_ib.php"  class="form-horizontal" role="form" name="order_edit_form" id="order_edit_form" enctype="multipart/form-data" autocomplete="off">


                    <ul>

                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
                        <button type="submit" id="submit" value="Save" onclick="clicked();"  onKeyPress="return disableEnterKey(event)" >
                            <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                        </button>



                        <li>
                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                        </li>
                    </ul>

            </div>

            <div class="main-area">

                <div class="table-content">
                    <div class="container-fluid">


                        <input type="hidden" id="sql" name="sql" value="order_update">
                        <input type="hidden" name="action" value="Update">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <div style="customer" style="display:table-cell;vertical-align:middle;">

                                    <table id="customer_tbl" class="table-condensed">


                                        <tr>

                                            <td class="fa fa-x2 badge">Editing Oreder ID :<span  ><?php echo $order_id; ?></span><input type="hidden" name="order_id" value="<?php echo $order_id; ?>" > </td>
                                            <td><span class="label label-primary"> CUSTOMER CODE</td>
                                            <td>
                                                <input type="hidden" name="cust_sl" id="cust_sl" value="<?php echo $cust_sl; ?>">
                                                <?php echo $cust_code; ?>
                                                <input type="hidden" class="input-medium" required="required" id="cust" name="cust_code" readonly value="<?php echo $cust_code; ?>" /></td>
                                            <td><span class="label label-primary"> NAME</td>
                                            <td><?php echo $cust_name; ?>
                                                <input type="hidden" class="form-control" required="required" id="cust_name" name="cust_name" value="<?php echo $cust_name; ?>" readonly /></td>
                                            <td><span class="label label-primary">APEX CODE</td>
                                            <td>
                                                <?php echo $apex_code; ?>
                                                <input type="hidden"  class="input-small" required="required" id="apex_code" name="apex_code" value="<?php echo $apex_code; ?>" readonly></td>

                                            <td><span class="label label-primary"> Status: </td>
                                            <td>
                                                <select class="input-small" name="order_status" id="order_status" >
                                                    <option value="1" <?php if ($order_status == 1) echo "selected"; ?> > Active </option>
                                                    <option value="0" <?php if ($order_status == 0) echo "selected"; ?> > Cancel </option>
                                                </select>		
                                            </td>

                                            <td><input type="checkbox" name="update_status" id="update_status" value="1" checked></td>
                                            <td id="eclose"><span class="label label-primary">Edit Close</td><td id="eopen"><span class="label label-primary">Edit Open</td>

                                            <td><span class="label label-primary">IM STATUS</td>
                                            <td><?php echo $im_status; ?>
                                                <input type="hidden" name="im_status" class="form-control" id="im_status" value="<?php echo $im_status; ?>" readonly></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="panel-body">
                            </div>


                            <!--
                            <div id="content">
                            -->


                            <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
                                <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
                                <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
                                <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
                               <!--  <li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li> -->
                                <li><a href="#hang" data-src="hang" data-toggle="tab">CUSTOMER DETAILS</a></li>

                                 <li><a href="#cost" data-src="cost" data-toggle="tab">PRICE DETAILS</a></li>

                                <?php if (SeekRecord("tbl_om_data", "order_id=$order_id") == true) { ?>
                                    <li ><a href="#OM" data-src="OM" data-toggle="tab">OM Data</a></li>
                                    <?php
                                }

                                ?>

                                    <li class="pull-right">
                                        <div style="clear:both">
                                             SHIPMENT MODE :
                                             <select class="input-small" name="shipment_mode" required id="shipment_mode">
                                                <option value="SEA" <?php if ($shipment_mode == 'SEA') echo "SELECTED"; ?>>SEA</option>
                                                <option value="AIR" <?php if ($shipment_mode == 'AIR') echo "SELECTED"; ?>>AIR</option>
                                            </select>
                                        </div>
                                    </li>
                                  

                                <?php

                                if ($im_status == 'PLANNED') {
                                    ?>
                                    <li class="pull-right">
                                        <div style="clear:both">
                                            Season : 
                                            <select class="input-small" name="ord_season" id="ord_season">
                                                <option value="SS" <?php if ($ord_season == 'SS') echo "SELECTED"; ?>>SS</option>
                                                <option value="AW" <?php if ($ord_season == 'AW') echo "SELECTED"; ?>>AW</option>
                                            </select>
                                            <select class="input-small" name="ord_season_year" id="ord_season_year" >
                                                <?php
                                                for ($i = 14; $i < 30; $i++) {
                                                    echo '<option value="' . $i . '" ' . ($i == $ord_season_year ? "SELECTED" : "") . '>' . $i . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </li>

                                    <?php
                                } else {
                                    ?>
                                    <li class="pull-right">
                                        <input type="hidden" name="ord_season"  id="ord_season" value="<?php echo $ord_season; ?>" />
                                        <input type="hidden" name="ord_season_year"  id="ord_season_year"  value="<?php echo $ord_season_year; ?>" />
                                        <h4 class="alert alert-info" >Season : <?php echo $ord_season . $ord_season_year; ?></h4>
                                    </li>

                                    <?php
                                }
                                ?>

                                <li class="pull-right">
                                        <div style="clear:both">
                                             SITE  :
                                             <!-- <select class="input-small" name="site" required id="site" readonly>
                                                <option value="UNIT1" <?php if ($site == 'UNIT1') echo "SELECTED"; ?> >UNIT1</option>
                                                <option value="JTUNT" <?php if ($site == 'JTUNT') echo "SELECTED"; ?>>JTUNT</option>
                                            </select> -->
                                            <input type="text" name="site" value="<?php echo $site?>" readonly/>
                                        </div>
                                </li>
                            </ul>
                            <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
                                <div class="tab-pane active" id="BASIC">
                                    <div class="row-fluid">
                                        <div class="span12">
                                            <table class="basic" name="basic" >
                                                <tbody>
                                                <tr>
                                                    <td align="right" >SRF NO</td>
                                                    <td>
                                                        <input value="<?php echo $sample_order_no; ?>" id="srf_no" data-items="10" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder="" data-source="[<?php // echo $type_ahead_data;   ?>]" type="text">
                                                    </td> <?php
                                            $approval = '';
                                            $sampe_remarks = '';
                                            $sample_order_id = '';
                                            $group_no = '';
                                            $bom_status = '';

                                            if ($sample_order_no != '') {
                                                $sql = " select * from view_sample_all where sample_order_no='$sample_order_no'";
                                                $s = odbc_exec($conn_db, $sql);

                                                $approval = odbc_result($s, "approval");
                                                $sample_order_id = odbc_result($s, "sample_order_id");
                                                $group_no = odbc_result($s, "group_no");
                                                $bom_status = odbc_result($s, "release_status");

                                                $sampe_remarks = " (1). " . odbc_result($s, "remarks");
                                                $sampe_remarks.=" (2). " . odbc_result($s, "remarks2");
                                                $sampe_remarks.=" (3). " . odbc_result($s, "remarks3");
                                            } else {
                                                $approval = '';
                                                $sampe_remarks = '';
                                                $sample_order_id = '';
                                                $group_no = '';
                                                $bom_status = '';
                                            }
                                                    ?>


                                                    <td align="right">SAMPLE ORDER ID</td>
                                                    <td><span id="sample_order_id_show" class=" form-control"><?php echo $sample_order_id; ?></span></td>
                                                    <td align="right">GROUP</td>
                                                    <!-- <td><span id="group_no" class=" input-medium form-control"><?php echo $group_no; ?></span></td> -->
                                                    <td><input type="text" id="group_no"  value="<?php echo $group_no; ?>" /></td>
                                                </tr>
                                                <tr>
                                                    <td align="right">BOM STATUS</td>
                                                    <td><span id="bom_info" class=" form-control"><?php echo $bom_status; ?></span></td>
                                                    <td>SAMPLE APPROVAL STATUS</td>

                                                    <td><input type="text" id="sample_approval" READONLY value="<?php echo $approval; ?>" /></td>

                                                    <td><input type="checkbox" name="material_from_srf" id="material_from_srf"> Get Material From SRF</td>
                                                    <TD><?php
                                            if ($rd_date != '1970-01-01') {
                                                echo '<span class="label">RD date Updated at ' . $rd_sys_update . '</span>';
                                            };
                                                    ?></TD>
                                                </tr>


                                                <tr>
                                                    <td>SAMPLE REMARKS</td>
                                                    <td colspan="3"><input type="text" class="form-control" id="sample_remarks" value="<?php echo $sampe_remarks; ?>" READONLY /></td>

                                                    <td align="right" ><span class="label label-primary">CUSTOMER PO DATE</td>
                                                    <td align="left">
                                                        <input type="text" class="datepicker" value="<?php echo $cust_po_date; ?>" <?php if ($im_status == 'PLANNED') echo 'id="cust_po_date" required="required"'; ?> name="cust_po_date" placeholder="yyyy-mm-dd" readonly /></td>

                                                </tr>

                                                <tr>
                                                    <td align="right" ><span class="label label-primary">CUSTOMER'S PO NO</span></td>
                                                    <td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no" value="<?php echo $cust_po_no; ?>" /></td>
                                                    <td align="right"><span class="label label-primary">PO REF. NO</td>
                                                    <td> <input type="text" class="" id="po_ref_no" name="po_ref_no" value="<?php echo $po_ref_no; ?>"/></td>
                                                    <td align="right" ><span class="label label-primary">ORDER RECEIVE DATE</td>
                                                    <td align="left"><input type="text" class="datepicker" id="order_receive_date" required="required" name="order_receive_date" readonly  value="<?php echo date('Y-m-d', strtotime($order_receive_date)); ?>"  /></td>
                                                </tr>

                                                <tr>

                                                    <td align="right"><span class="label label-primary">CUSTOMER <BR/>DELIVERY DATE</td>
                                                    <td> <input type="text" class="datepicker" id="cd_date" name="cd_date" style="background-color:<?php
                                                        if (date('Y-m-d', strtotime($cd_date)) == "1970-01-01") {
                                                            echo "#FFD708";
                                                        }
                                                        ?>"  required="required"  value="<?php echo date('Y-m-d', strtotime($cd_date)); ?>" /></td>
                                                    <td align="right"><span class="label label-primary">CONFIRMATION STATUS</td>
                                                    <td> <select name="confirm_status" id="confirm_status"  >
                                                            <option  value="<?php echo $confirm_status; ?>" > <?php echo $confirm_status; ?></option>
                                                            <option value="PROTOCOL"> PROTOCOL </option>
                                                            <option value="CONFIRMED"> CONFIRMED </option>
                                                        </select></td>

                                                        <td >
                                                                    <a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
                                                    <img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 80px; width:auto;" id="article_pic"/>
                                                </a>
                                                                </td>

                                                     <input type="hidden" name="order_type" id="order_type" value="<?php echo $order_type; ?>">
                                                        <!-- 
                                                    <td align="right" ><span class="label label-primary">ORDER TYPE</td>
                                                    <td align="left"><select name="order_type" id="order_type" >
                                                            <option  value="<?php echo $order_type; ?>" > <?php echo $order_type; ?></option>
                                                            <option value="NEW"> NEW </option>
                                                            <option value="REPEAT"> REPEAT </option>
                                                            <option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
                                                            <option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
                                                        </select></td> -->
                                                </tr>

                                                <tr>

                                                    <td align="right"><span class="label label-primary">PRIORITY</td>
                                                    <td> <select name="Priority" id="Priority" >
                                                            <option  value="<?php echo $Priority; ?>" > <?php echo $Priority; ?> </option>
                                                            <option value="NORMAL"> NORMAL </option>
                                                            <option value="PUBLICITY"> PUBLICITY </option>
															<option value="TOOLBOX">TOOLBOX</option>
                                                        </select></td>
                                                    <td align="right" ><span class="label label-primary">CUSTOMER ORDER ITEM NO</td>
                                                    <td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no"  value="<?php echo $cust_item_no; ?>"  /> </td>

                                                    <td align="right" ><span class="label label-primary">REVISED DELIVERY DATE</td>
                                                    <td> <input type="text" class="" id="rd_date" name="rd_date"  value="<?php
                                                        if ($rd_date == '1970-01-01') {
                                                            echo "";
                                                        } else {
                                                            echo $rd_date;
                                                        }
                                                        ?>" readonly />
                                                                <?php
                                                                if ($rd_date != '1970-01-01') {
                                                                    echo '<span class="label">Updated at ' . $rd_sys_update . '</span>';
                                                                };
                                                                ?>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td align="right"><span class="label label-primary">APEX SALES PART</td>

                                                    <td><SELECT type="text" style="width:100%" required="required" id="apex_sales_part" name="apex_sales_part">
                                                    <!--option value="<?php echo $apex_sales_part; ?>"><?php echo $apex_sales_part; ?>
                                                    </option-->

                                                            <?php
                                                            include('admin/connection.php');

                                                            $sql = "SELECT * FROM tbl_article_last order by apex_sales_part";

                                                            $rs = odbc_exec($conn_db, $sql);
                                                            if (!$rs) {
                                                                exit("Error in SQL" . $rs);
                                                            }

                                                            while (odbc_fetch_row($rs)) {
                                                                $id = odbc_result($rs, "id");
                                                                $apex_sales_part1 = odbc_result($rs, "apex_sales_part");
                                                                $apex_sales_part1 = trim(mb_strtoupper($apex_sales_part1));

                                                                echo '<option value="' . $apex_sales_part1 . '" ' . ($apex_sales_part1 == $apex_sales_part ? "selected" : "") . ' >' . $apex_sales_part1 . '</option>';
                                                            }
                                                            ?>
                                                        </select>

                                                    </td>


                                                    <td align="right"><span class="label label-primary">OLD APEX ARTICLE</td>
                                                    <td><input type="text" id="old_apex_aritcle" name="old_apex_aritcle" readonly  value="<?php echo $old_apex_aritcle; ?>" readonly /></td>
                                                    <td align="right"><span class="label label-primary">LAST</td>
                                                    <td> <input type="text"  id="last" name="last" readonly  value="<?php echo $last; ?>"  /></td>
                                                </tr>

                                                <tr>
                                                    <td align="right" ><span class="label label-primary">UPPER LEATHER 1</td>
                                                    <td align="left">
                                                        <input type="text" class="input-medium" id="upper_leather_1" name="upper_leather_1"  value="<?php echo $upper_leather_1; ?>" /> 
                                                        <input type="text" class="input-mini" id="stampa_upper1" name="stampa_upper1"  value="<?php echo $stampa_upper1; ?>" />          
                                                    </td>
                                                    <td align="right"><span class="label label-primary">UPPER LEATHER 2</td>
                                                    <td align="left">
                                                        <input type="text" class="input-medium" id="upper_leather_2" name="upper_leather_2"  value="<?php echo $upper_leather_2; ?>" /> 
                                                        <input type="text" class="input-mini" id="stampa_upper2" name="stampa_upper2"  value="<?php echo $stampa_upper2; ?>" />          
                                                    </td>
                                                    <td align="right" ><span class="label label-primary">UPPER LEATHER 3</td>
                                                    <td align="left">
                                                        <input type="text" class="input-medium" id="upper_leather_3" name="upper_leather_3"  value="<?php echo $upper_leather_3; ?>" /> 
                                                        <input type="text" class="input-mini" id="stampa_upper3" name="stampa_upper3"  value="<?php echo $stampa_upper3; ?>" />          
                                                    </td>
                                                    
                                                </tr>

                                                <tr>

                                                    <td align="right"><span class="label label-primary">UPPER LEATHER 4</td>
                                                    <td align="left">
                                                        <input type="text" class="input-medium" id="upper_leather_4" name="upper_leather_4"  value="<?php echo $upper_leather_4; ?>" /> 
                                                        <input type="text" class="input-mini" id="stampa_upper4" name="stampa_upper4"  value="<?php echo $stampa_upper4; ?>" />          
                                                    </td>
                                                    <td align="right" ><span class="label label-primary">UPPER LEATHER 5</td>
                                                    <td align="left">
                                                        <input type="text" class="input-medium" id="upper_leather_5" name="upper_leather_5"  value="<?php echo $upper_leather_5; ?>" /> 
                                                        <input type="text" class="input-mini" id="stampa_upper5" name="stampa_upper5"  value="<?php echo $stampa_upper5; ?>" />          
                                                    </td>
                                                    
                                                    <td align="right"><span class="label label-primary">SOCKS</td>
                                                    <td> 
                                                        <input type="text"  class="input-medium" id="socks" name="socks"  value="<?php echo $socks; ?>"  />
                                                         <input type="text" class="input-mini" id="stampa_socks" name="stampa_socks"  value="<?php echo $stampa_socks; ?>"  />
                                                    </td>
                                                </tr>


                                                <tr>
                                                    <td align="right" ><span class="label label-primary">LINING 1</td>
                                                    <td align="left"><input type="text" class="input-medium" id="lining" name="lining"  value="<?php echo $lining; ?>"  /> 
                                                    <input type="text" class="input-mini" id="stampa_lining1" name="stampa_lining1"  value="<?php echo $stampa_lining1; ?>"  />
                                                    </td>
                                                    <td align="right" ><span class="label label-primary">LINING 2</td>
                                                    <td align="left"><input type="text" class="input-medium" id="lining2" name="lining2"  value="<?php echo $lining2; ?>"  /> 
                                                    <input type="text" class="input-mini" id="stampa_lining2" name="stampa_lining2"  value="<?php echo $stampa_lining2; ?>"  />
                                                    </td>

                                                    <td align="right" ><span class="label label-primary">OUTSOLE ARTICLE </td>
                                                    <td align="left"><input type="text" class="input-medium" id="outsole_article" name="outsole_article"  value="<?php echo $outsole_article; ?>"  /> 
                                                    <input type="text" class="input-mini" id="stampa_sole" name="stampa_sole"  value="<?php echo $stampa_sole; ?>"  />
                                                    </td>
                                                    
                                                </tr>

                                                <tr>
                                                    <td align="right"><span class="label label-primary">PI No.</td>
                                                    <td> <input type="text" class="" id="PI_no" name="PI_no"  value="<?php echo $PI_no; ?>"  /></td>
                                                    <td align="right"><span class="label label-primary">AGENT RESPONSIBLE</td>
                                                    <td> <input type="text" class="" id="agent_responsible" name="agent_responsible"  value="<?php echo $agent_responsible; ?>" /></td>
                                                    <td align="right"><span class="label label-primary">Planned Delivery Date</td>
                                                    <td> <input type="text" class="" id="pd_date" name="pd_date"  value="<?php echo $pd_date; ?>" readonly /></td>
                                                </tr>

                                                <tr>
                                                <td align="right"><span class="label label-primary">SHOP ORDER TYPE</td>
                                                     <td> <input type="text" class="" id="shop_order_type" name="shop_order_type"  value="<?php echo $shop_order_type; ?>" readonly /></td>
                                                     <td align="right"><span class="label label-primary">MODEL NAME</td>
                                                     <td> 
                                                        <select style="width:100%"  id="model_name" onchange="GetDetail(this.value)" name="model_name"><option></option>
                                                            <?php
                                                            include('admin/connection.php');
                                                            $sql = "SELECT * FROM tbl_style_basic_setup order by style_name";
                                                            $rs = odbc_exec($conn_db, $sql);
                                                            while (odbc_fetch_row($rs)) {
                                                            $st = mb_strtoupper(odbc_result($rs, "style_name"));
                                                            echo "<option value='$st' ".($st==$model_name?"selected":"").">$st</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </td>
                                                     <td align="right">ORDER CREATION DATE</td>
                                                        <td><input type="text" class="datepicker" id="creation_date" name="order_creation_date" readonly
                                                        value="<?php echo date('Y-m-d', strtotime($order_creation_date)); ?>"></td>
                                                    
                                                </tr>
                                                
                                                <tr>
                                                        

                                                        <!-- <td align="right">STYLE NAME</td>
                                                        <td>
                                                        <select style="width:100%" required id="style_name" onchange="GetDetail(this.value)" name="style_name">
                                                        <?php
                                                        include('admin/connection.php');
                                                        $sql = "SELECT * FROM tbl_style_basic_setup order by style_name";
                                                        $rs = odbc_exec($conn_db, $sql);
                                                        while (odbc_fetch_row($rs)) {
                                                        $st = mb_strtoupper(odbc_result($rs, "style_name"));
                                                        echo "<option value='$st' ".($st==$model_name?"selected":"").">$st</option>";
                                                        }
                                                        ?>
                                                        </select>
                                                        </td> -->

                                                        <td align="right">PART COLOR</td>
                                                        <td><input type="text" id="part_color" name="part_color" value="<?php echo $part_color; ?>"></td>
                                                        <td align="right">CHD DATE</td>
                                                        <td><input type="text" class="datepicker" name="chd_date" id="chd_date"  value="<?php echo date('Y-m-d', strtotime($chd_date)); ?>"></td>

                                                        <td align="right">EHD DATE</td>
                                                        <td><input type="text" class="datepicker" name="ehd_date" id="ehd_date"  value="<?php echo date('Y-m-d', strtotime($ehd_date)); ?>"></td>

                                                </tr>

                                                    <tr>
                                                       
                                                        <td align="right">CDD</td>
                                                        <td><input type="text" class="datepicker" id="cdd" name="cdd"  value="<?php echo date('Y-m-d', strtotime($cdd)); ?>"></td>
                                                        <td align="right">ORDER TYPE</td>
                                                        <td>
                                                        <select class="input-small" name="order_type" required id="order_type">
                                                        <option value="REPLENISHMENT ORDER" <?php if($order_type=="REPLENISHMENT ORDER") echo "selected"; ?>>REPLENISHMENT ORDER</option>
                                                        <option value="IMPLANTATION ORDER" <?php if($order_type=="IMPLANTATION ORDER") echo "selected"; ?>>IMPLANTATION ORDER</option>
                                                        <option value=""></option>
                                                        </select>
                                                        </td>

                                                        <td align="right">ORDER CATEGORY</td>
                                                        <td>
                                                        <select class="input-small" name="order_category" required id="order_category">
                                                        <option value="MTO" <?php if($order_category=="MTO") echo "selected"; ?>>MTO</option>
                                                        <option value="MTS" <?php if($order_category=="MTS") echo "selected"; ?>>MTS</option>
                                                        <option value=""></option>
                                                        </select>
                                                        </td>

                                                    </tr>

                                                        <tr>
                                                        
                                                        <td align="right">DELIVERY PLACE</td>
                                                        <td>
                                                        <select style="width:100%" required id="delivery_place" name="delivery_place">
                                                        <option></option>
                                                        <?php
                                                        $sql = "SELECT * FROM tbl_delivery_place order by sl desc";
                                                        $rs = odbc_exec($conn_db, $sql);
                                                        while (odbc_fetch_row($rs)) {
                                                        $dp = trim(mb_strtoupper(odbc_result($rs, "delivery_place")));
                                                        echo "<option value='$dp' ".($dp==$delivery_place?"selected":"").">$dp</option>";
                                                        }
                                                        ?>
                                                        </select>
                                                        </td>
                                                        
                                                        <td align="right"><span class="label label-primary">WEEK NUMBER (EHD)</span></td>
                                                        <td><span id="week_number"><?php echo $week_number; ?></span></td>

                                                        <td align="right"><span class="label label-primary">WEEK NUMBER (CHD)</span></td>
                                                        <td><span id="week_number_chd"><?php echo $week_number_chd; ?></span></td>

                                                        
                                                </tr>
                                                <tr>
                                                    <td align="right"><span class="label label-primary">REMARKS</span></td>
                                                    <td><input colspan="2" type="text" id="ib_remarks" name="ib_remarks" value="<?php echo $ib_remarks; ?>"></td>
                                                </tr>
                                                                                                        

                                                </tbody>
                                                

                                            </table>
                                        </div> <!-- span12 END -->	
                                    </div> <!-- row-fluid END -->	


                                </div>
                                <!-- baSIC END -->




<!-- Price Details  START -->
                        <div class="tab-pane" id="cost">

                            <?php
                                 $sql="SELECT  [ncd]
                                      ,[ncd_percent]
                                      ,[comm1]
                                      ,[comm1_percent]
                                      ,[comm2]
                                      ,[comm2_percent]
                                      ,[comm3]
                                      ,[comm3_percent]
                                      ,[comm4]
                                      ,[comm4_percent]
                                      ,[comm5]
                                      ,[comm5_percent]
                                      ,[effective_percent]
                                    FROM tbl_customer_ncd_comm WHERE cust_code='$cust_code' AND season='$ord_season' AND season_year=$ord_season_year";
                                    $rp=odbc_exec($conn_db, $sql);

                                    $effective_percent=0;
                                    $ncdrows="";
                                    if(best_odbc_num_rows($rp)>0){
                                        $effective_percent=odbc_result($rp, "effective_percent");
                                        if(odbc_result($rp, "ncd_percent")>0)
                                        $ncdrows.='<tr><th>'.odbc_result($rp, "ncd").'</th><td>'.odbc_result($rp, "ncd_percent").'</td></tr>';
                                        if(odbc_result($rp, "comm1_percent")>0)
                                        $ncdrows.='<tr><th>'.odbc_result($rp, "comm1").'</th><td>'.odbc_result($rp, "comm1_percent").'</td></tr>';
                                        if(odbc_result($rp, "comm2_percent")>0)
                                        $ncdrows.='<tr><th>'.odbc_result($rp, "comm2").'</th><td>'.odbc_result($rp, "comm2_percent").'</td></tr>';
                                        if(odbc_result($rp, "comm3_percent")>0)
                                        $ncdrows.='<tr><th>'.odbc_result($rp, "comm3").'</th><td>'.odbc_result($rp, "comm3_percent").'</td></tr>';
                                        if(odbc_result($rp, "comm4_percent")>0)
                                        $ncdrows.='<tr><th>'.odbc_result($rp, "comm4").'</th><td>'.odbc_result($rp, "comm4_percent").'</td></tr>';
                                        if(odbc_result($rp, "comm5_percent")>0)
                                        $ncdrows.='<tr><th>'.odbc_result($rp, "comm5").'</th><td>'.odbc_result($rp, "comm5_percent").'</td></tr>';

                                    }

                                    if($effective_percent>0){
                                        $adjusted_price= $price-($effective_percent/100)*$price;
                                    }else{
                                        $adjusted_price=$price;
                                    }




                            ?>
                            <div class="row-fluid">
                                <div class="col-md-4">
                                    <div class="panel panel-default" >
                                        <div class="panel-body">
                                            <table class="table table-bordered" >
                                                 <tr>
                                                    
                                            <td align="right" ><span class="label label-primary">CURRENCY</td>
                                                    <td align="left">
                                                        <select name="currency" id="currency" class="input-currency">
                                                            <option  value="<?php echo $currency; ?>" ><?php echo $currency; ?> </option>
                                                            <option value="EURO"> EURO </option>
                                                            <option value="USD"> USD </option>
                                                        </select></td>
                                        </tr>
                                        <tr>
                                        <th align="right">CUSTOMER PRICE</th>
                                        <td> <input type="text" class="get_cust_comm_dtls  input-small" id="price" name="price" value="<?php echo $price;?>" /></td>
                                        </tr>
                                        <th align="right">NCD & COMMISSION EFFECT %</th>
                                        <td> <input type="text" id="effectiv_percent" class="input-small" name="ncd_effec_percent" value="<?php echo $effective_percent;?>" readonly="readonly" /></td>
                                        </tr><tr>
                                          <th align="right">ADJUSTED PRICE</th><td><input type="text" name="adjusted_price" id="adjusted_price" class="form-control  input-small"  value="<?php echo $adjusted_price;?>" required="required" readonly="readonly"> </td>
                                        </tr>
                                        <tr>
                                           <th align="right">MINIMUM PRICE</th><td><input type="text" name="minimum_price" id="minimum_price" class="form-control  input-small " value="<?php echo $minimum_price;?>" required="required"> </td>
                                       </tr>
                                        <tr>
                                           <th align="right">PRE-COST</th><td><input type="text" name="pre_cost" id="pre_cost" class="form-control  input-small"  value="<?php echo $pre_cost;?>" required="required"> </td>
                                         
                                         </tr>
                                    <tr>
                                           <th align="right">ACTUAL PRICE</th><td><?php echo $actual_price;?></td>
                                       </tr>
                                           <tr>
                                           <th align="right">PRICE CHANGE REMARKS</th><td><input type="text" name="price_change_remarks" id="price_change_remarks" class="form-control  input-small " value="<?php echo $price_change_remarks;?>" > </td>
                                       </tr>

                                       <tr>
                                            <th align="right">PRICE ADJUSTMENT</th>
                                            <td> <input type="text" class="get_cust_comm_dtls  input-small" id="price_adjustment" name="price_adjustment" value="<?php echo $price_adjustment;?>" /></td>
                                            </tr>
                                            <tr>
                                            <th align="right">SEASON</th>
                                            <td> 
                                            <!--<td><select id="season" name="season"></select></td> -->
                                                <select class="input-small" name="season" id="season">
                                                    <option></option>
                                                    <option value="SS" <?php if ($season == 'SS') echo "SELECTED"; ?>>SS</option>
                                                    <option value="AW" <?php if ($season == 'AW') echo "SELECTED"; ?>>AW</option>
                                                </select>
                                            </td>								
                                                                            
                                            </tr>
                                            <tr>
                                            <th align="right">SEASON YEAR</th>
                                            <td> <select class="input-small" name="season_year" id="season_year" >
                                            <option></option>
                                                                                <?php
                                                                                for ($i = 24; $i < 30; $i++) {
                                                                                    echo '<option value="' . $i . '" ' . ($i == $season_year ? "SELECTED" : "") . '>' . $i . '</option>';
                                                                                }
                                                                                ?>
                                            </select>
			
                                            </td>
                                            </tr>
                                            <tr>
                                            <th align="right">CBD DATE</th>
                                            <td> <input type="text" class="datepicker" id="cbd_date" name="cbd_date"  placeholder="yyyy-mm-dd" value="<?php echo date('Y-m-d', strtotime($cbd_date)); ?>" /></td>
                                        </tr>

                                        </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="panel panel-default" >
                                        <div class="panel-body">
                                            <table class="table table-bordered" >
                                                 <tr>
                                                    <th >NCD DETAILS</th><th>%</th>
                                                </tr>
                                                <tbody id="comm_details" class="table-bordered">
                                                    <?php echo  $ncdrows; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Price Details  END-->

                                <!-- Referance Attachment-->

                                <div class="tab-pane" id="refAttach">
                                    <div class="table-content">
                                        <table class="table" width=80%>	
                                            <tr>
                                                <td align="right">PREV. SHOP ORDER REF.</td>
                                                <td> <input type="text" class="" id="pre_shop_order_ref" name="pre_shop_order_ref"  value="<?php echo $pre_shop_order_ref; ?>"  /></td>
                                            </tr>

                                            <tr id="rowid">
                                                <td align="right" >PURCHASE ORDER</td>
                                                <td align="right" > TECHNICAL SHEET</td>
                                                <td align="right" >PACKING ASSORTMENT</td>
                                                <td align="right" >CUSTOMER INFO</td>
                                                <td align="right" >OTHERS</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <table width=90%>
                                                        <tbody>
                                                            <?php if($PREFISSO!=""){?>
                                                            <tr>
                                                                <td><a class="read_status" target="_BLANK" href="mdl_order.php?PREFISSO=<?php echo $PREFISSO;?>&NORDCLI=<?php echo $NORDCLI;?>&NRIGOCL=<?php echo $NRIGOCL;?>">MDL PO [Apex Ver]</a></td>
                                                            </tr>
                                                            <?php } // End if ?>
                                                            <tr>
                                                                <td ><input type="file" name="Upload_File_OP[]" id="Upload_File_OP" class="input-large" />
                                                                    <a href="#"  id="clean_po" onclick="remove_item('Upload_File_OP', 'clean_po');" title="Double Click for Remove Browsing File">Remove</a></td>
                                                            </tr>
                                                            <tr>
                                                                <?PHP
                                                                $sql = "SELECT [sl]
                                                                        ,[order_id]
                                                                        ,[field_name]
                                                                    ,[file_name]
                                                                    ,[file_path]
                                                                FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='PO' and status=1";

                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }
                                                                $count = odbc_num_rows($rs);
                                                                if ($count > 0) {
                                                                    $i = 1;
                                                                    while (odbc_fetch_row($rs)) {

                                                                        $sl = odbc_result($rs, "sl");
                                                                        $field_name = odbc_result($rs, "field_name");
                                                                        $file_name = odbc_result($rs, "file_name");
                                                                        $file_name = mb_strtoupper($file_name);
                                                                        $file_path = odbc_result($rs, "file_path");
                                                                        echo '<tr><td><input name="checkbox[]" type="checkbox" value="' . $sl . '" checked><a target = "_blank" href="' . $file_path . '">';
                                                                        echo "  " . $i . ". " . $file_name;
                                                                        echo "</td></tr>";
                                                                        $i++;
                                                                    }
                                                                }
                                                                ?>
                                                            </tr>
                                                        </tbody>

                                                    </table>
                                                </td>
                                                <td>
                                                    <table>


                                                        <tbody>
                                                            <tr><td>
                                                                    <?php
                                                                    if (SeekRecord("tbl_sample_info", " (BOM_NO!='' OR BOM_NO IS not NULL) AND sample_order_no='$sample_order_no' ") == true) {
                                                                        echo "<a href='home_ib.php?CTS_print=print&order=" . $order_id . "' class='btn btn-link' target='__blank' ><i class='fa fa-print'></i>TS</a>";
                                                                    } else {
                                                                        echo "N/A";
                                                                    }
                                                                    ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><input type="file" name="Upload_File_TS[]" id="Upload_File_TS" /><a href="#"  id="clean_ts" onclick="remove_item('Upload_File_TS', 'clean_ts');" title="Double Click for Remove Browsing File">Remove</a></td>
                                                            </tr>
                                                            <tr>
                                                                <?PHP
                                                                $sql = "SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='TS' and status=1";

                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }
                                                                $count = odbc_num_rows($rs);
                                                                if ($count > 0) {
                                                                    $i = 1;
                                                                    while (odbc_fetch_row($rs)) {
                                                                        $sl = odbc_result($rs, "sl");
                                                                        $field_name = odbc_result($rs, "field_name");
                                                                        $file_name = odbc_result($rs, "file_name");
                                                                        $file_name = mb_strtoupper($file_name);
                                                                        $file_path = odbc_result($rs, "file_path");
                                                                        echo '<tr><td><input name="checkbox[]" type="checkbox" value="' . $sl . '" checked><a target = "_blank" href="' . $file_path . '">';
                                                                        echo "  " . $i . ". " . $file_name;
                                                                        echo "</td></tr>";
                                                                        $i++;
                                                                    }
                                                                }
                                                                ?>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                                <td>
                                                    <table>

                                                        <tbody>
                                                            <tr>
                                                                <td ><input type="file" name="Upload_File_PA[]" id="Upload_File_PA" /><a href="#" id="clean_pa" onclick="remove_item('Upload_File_PA', 'clean_pa');" title="Double Click for Remove Browsing File">Remove</a></td>
                                                            </tr>
                                                            <tr>
                                                                <?PHP
                                                                $sql = "SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='PA' and status=1";

                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }
                                                                $count = odbc_num_rows($rs);
                                                                if ($count > 0) {
                                                                    $i = 1;
                                                                    while (odbc_fetch_row($rs)) {

                                                                        $sl = odbc_result($rs, "sl");
                                                                        $field_name = odbc_result($rs, "field_name");
                                                                        $file_name = odbc_result($rs, "file_name");
                                                                        $file_name = mb_strtoupper($file_name);
                                                                        $file_path = odbc_result($rs, "file_path");
                                                                        echo '<tr><td><input name="checkbox[]" type="checkbox" value="' . $sl . '" checked><a target = "_blank" href="' . $file_path . '">';
                                                                        echo "  " . $i . ". " . $file_name;
                                                                        echo "</td></tr>";
                                                                        $i++;
                                                                    }
                                                                }
                                                                ?>
                                                            </tr>
                                                        </tbody>

                                                    </table>
                                                </td>
                                                <td>
                                                    <table>



                                                        <tbody>
                                                            <tr>
                                                                <td  ><input type="file" name="Upload_File_CI[]" id="Upload_File_CI" /><a href="#" id="clean_ci" onclick="remove_item('Upload_File_CI', 'clean_ci');" title="Double Click for Remove Browsing File">Remove</a></td>
                                                            </tr>
                                                            <tr>
                                                                <?PHP
                                                                $sql = "SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='CI' and status=1";

                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }
                                                                $count = odbc_num_rows($rs);
                                                                if ($count > 0) {
                                                                    $i = 1;
                                                                    while (odbc_fetch_row($rs)) {

                                                                        $sl = odbc_result($rs, "sl");
                                                                        $field_name = odbc_result($rs, "field_name");
                                                                        $file_name = odbc_result($rs, "file_name");
                                                                        $file_name = mb_strtoupper($file_name);
                                                                        $file_path = odbc_result($rs, "file_path");
                                                                        echo '<tr><td><input name="checkbox[]" type="checkbox" value="' . $sl . '" checked><a target = "_blank" href="' . $file_path . '">';
                                                                        echo "  " . $i . ". " . $file_name;
                                                                        echo "</td></tr>";
                                                                        $i++;
                                                                    }
                                                                }
                                                                ?>
                                                            </tr>
                                                        </tbody>

                                                    </table>
                                                </td>
                                                <td>
                                                    <table>



                                                        <tbody>
                                                            <tr>
                                                                <td ><input type="file" name="Upload_File_other[]" id="Upload_File_other" /><a href="#" id="clean_other" onclick="remove_item('Upload_File_other', 'clean_other');" title="Double Click for Remove Browsing File">Remove</a></td>
                                                            </tr>

                                                            <?PHP
                                                            $sql = "SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='others' and status=1";

                                                            $rs = odbc_exec($conn_db, $sql);
                                                            if (!$rs) {
                                                                exit("Error in SQL" . $rs);
                                                            }
                                                            $count = odbc_num_rows($rs);
                                                            if ($count > 0) {
                                                                $i = 1;
                                                                while (odbc_fetch_row($rs)) {

                                                                    $sl = odbc_result($rs, "sl");
                                                                    $field_name = odbc_result($rs, "field_name");
                                                                    $file_name = odbc_result($rs, "file_name");
                                                                    $file_name = mb_strtoupper($file_name);
                                                                    $file_path = odbc_result($rs, "file_path");
                                                                    echo '<tr><td><input name="checkbox[]" type="checkbox" value="' . $sl . '" checked><a target = "_blank" href="' . $file_path . '">';
                                                                    echo "  " . $i . ". " . $file_name;
                                                                    echo "</td></tr>";
                                                                    $i++;
                                                                }
                                                            }
                                                            ?>
                                                            </tr>
                                                        </tbody>	

                                                    </table>
                                                </td>


                                            </tr>
                                        </table>	

                                    </div>
                                </div>


                                <!-- end ref attachment-->

                                <!-- SIZE WISE QTY-->		
                         <div class="tab-pane" id="AssQty">

                        <div class="row-fluid">

                            <div class="widget">
                            <div class="widget-title">
                             <h4>Size wise Quantity</h4>
                            </div>
                            <div class="padded">
                                    <?php
                                    $sql = "SELECT * FROM tbl_order_quantity WHERE order_id=$order_id ";

                                    $rs = odbc_exec($conn_db, $sql);
                                    $size_region = 'EUR';
                                    $qty23 = 0;
                                    $qty24 = 0;
									$qty25 = 0;
                                    $qty26 = 0;
									$qty27 = 0;
                                    $qty28 = 0;

                                    $qty29 = 0;
                                    $qty30 = 0;

                                    $qty31 = 0;
                                    $qty32 = 0;
                                    $qty33 = 0;
                                    $qty34 = 0;
                                    $qty35 = 0;
                                    $qty36 = 0;
                                    $qty37 = 0;
                                    $qty38 = 0;
                                    $qty39 = 0;
                                    $qty40 = 0;
                                    $qty41 = 0;
                                    $qty42 = 0;
                                    $qty43 = 0;
                                    $qty44 = 0;
                                    $qty45 = 0;
                                    $qty46 = 0;
                                    $qty47 = 0;
                                    $qty48 = 0;
                                   // $width = "";
                                    while (odbc_fetch_row($rs)) {

                                        $size_region = clean(odbc_result($rs, "size_region"));
                                        $qty23 = clean(odbc_result($rs, "size23"));
										$qty24 = clean(odbc_result($rs, "size24"));
                                        $qty25 = clean(odbc_result($rs, "size25"));
										$qty26 = clean(odbc_result($rs, "size26"));
										$qty27 = clean(odbc_result($rs, "size27"));
										$qty28 = clean(odbc_result($rs, "size28"));
                                        $qty29 = clean(odbc_result($rs, "size29"));
                                        $qty30 = clean(odbc_result($rs, "size30"));
                                        
                                        $qty31 = clean(odbc_result($rs, "size31"));
                                        $qty32 = clean(odbc_result($rs, "size32"));
                                        $qty33 = clean(odbc_result($rs, "size33"));
                                        $qty34 = clean(odbc_result($rs, "size34"));
                                        $qty35 = clean(odbc_result($rs, "size35"));
                                        $qty36 = clean(odbc_result($rs, "size36"));
                                        $qty37 = clean(odbc_result($rs, "size37"));
                                        $qty38 = clean(odbc_result($rs, "size38"));
                                        $qty39 = clean(odbc_result($rs, "size39"));
                                        $qty40 = clean(odbc_result($rs, "size40"));
                                        $qty41 = clean(odbc_result($rs, "size41"));
                                        $qty42 = clean(odbc_result($rs, "size42"));
                                        $qty43 = clean(odbc_result($rs, "size43"));
                                        $qty44 = clean(odbc_result($rs, "size44"));
                                        $qty45 = clean(odbc_result($rs, "size45"));
                                        $qty46 = clean(odbc_result($rs, "size46"));
                                        $qty47 = clean(odbc_result($rs, "size47"));
                                        $qty48 = clean(odbc_result($rs, "size48"));
										//$width = clean(odbc_result($rs, "width"));
                                    }
                                    ?>
                                    <?php
                                    $sql = "SELECT * FROM tbl_order_pcb_quantity WHERE order_id=$order_id ";
									

                                    $rs = odbc_exec($conn_db, $sql);
                                    $size_region = 'EUR';
                                    
                                    $pcb24 = 0;
                                    $pcb25 = 0;
                                    $pcb26 = 0;
                                    $pcb27 = 0;
                                    $pcb28 = 0;
                                    $pcb29 = 0;
                                    $pcb30 = 0;
                                    $pcb31 = 0;
                                    $pcb32 = 0;
                                    $pcb33 = 0;
                                    $pcb34 = 0;
                                    $pcb35 = 0;
                                    $pcb36 = 0;
                                    $pcb37 = 0;
                                    $pcb38 = 0;
                                    $pcb39 = 0;
                                    $pcb40 = 0;
                                    $pcb41 = 0;
                                    $pcb42 = 0;
                                    $pcb43 = 0;
                                    $pcb44 = 0;
                                    $pcb45 = 0;
                                    $pcb46 = 0;
                                    $pcb47 = 0;
                                    $pcb48 = 0;
                                    
                                    while (odbc_fetch_row($rs)) {

                                        $size_region = clean(odbc_result($rs, "size_region"));
                                        $pcb24 = clean(odbc_result($rs, "size24"));
                                        $pcb25 = clean(odbc_result($rs, "size25"));
                                        $pcb26 = clean(odbc_result($rs, "size26"));
                                        $pcb27 = clean(odbc_result($rs, "size27"));
                                        $pcb28 = clean(odbc_result($rs, "size28"));
                                        $pcb29 = clean(odbc_result($rs, "size29"));
                                        $pcb30 = clean(odbc_result($rs, "size30"));
                                        $pcb31 = clean(odbc_result($rs, "size31"));
                                        $pcb32 = clean(odbc_result($rs, "size32"));
                                        $pcb33 = clean(odbc_result($rs, "size33"));
                                        $pcb34 = clean(odbc_result($rs, "size34"));
                                        $pcb35 = clean(odbc_result($rs, "size35"));
                                        $pcb36 = clean(odbc_result($rs, "size36"));
                                        $pcb37 = clean(odbc_result($rs, "size37"));
                                        $pcb38 = clean(odbc_result($rs, "size38"));
                                        $pcb39 = clean(odbc_result($rs, "size39"));
                                        $pcb40 = clean(odbc_result($rs, "size40"));
                                        $pcb41 = clean(odbc_result($rs, "size41"));
                                        $pcb42 = clean(odbc_result($rs, "size42"));
                                        $pcb43 = clean(odbc_result($rs, "size43"));
                                        $pcb44 = clean(odbc_result($rs, "size44"));
                                        $pcb45 = clean(odbc_result($rs, "size45"));
                                        $pcb46 = clean(odbc_result($rs, "size46"));
                                        $pcb47 = clean(odbc_result($rs, "size47"));
                                        $pcb48 = clean(odbc_result($rs, "size48"));
                                        
                                    }
                                    ?>
                                    <?php
                                    $sql = "SELECT * FROM tbl_order_ue_quantity WHERE order_id=$order_id ";
								  
								//  $sql = "SELECT * FROM tbl_style_basic_setup WHERE order_id=$order_id ";

                                    $rs = odbc_exec($conn_db, $sql);
                                    $size_region = 'EUR';
                                    
                                    $ue24 = 0;
                                    $ue25 = 0;
                                    $ue26 = 0;
                                    $ue27 = 0;
                                    $ue28 = 0;
                                    $ue29 = 0;
                                    $ue30 = 0;
                                    $ue31 = 0;
                                    $ue32 = 0;
                                    $ue33 = 0;
                                    $ue34 = 0;
                                    $ue35 = 0;
                                    $ue36 = 0;
                                    $ue37 = 0;
                                    $ue38 = 0;
                                    $ue39 = 0;
                                    $ue40 = 0;
                                    $ue41 = 0;
                                    $ue42 = 0;
                                    $ue43 = 0;
                                    $ue44 = 0;
                                    $ue45 = 0;
                                    $ue46 = 0;
                                    $ue47 = 0;
                                    $ue48 = 0;
                                    
                                    while (odbc_fetch_row($rs)) {

                                        $size_region = clean(odbc_result($rs, "size_region"));
                                        $ue24 = clean(odbc_result($rs, "size24"));
                                        $ue25 = clean(odbc_result($rs, "size25"));
                                        $ue26 = clean(odbc_result($rs, "size26"));
                                        $ue27 = clean(odbc_result($rs, "size27"));
                                        $ue28 = clean(odbc_result($rs, "size28"));
                                        $ue29 = clean(odbc_result($rs, "size29"));
                                        $ue30 = clean(odbc_result($rs, "size30"));
                                        $ue31 = clean(odbc_result($rs, "size31"));
                                        $ue32 = clean(odbc_result($rs, "size32"));
                                        $ue33 = clean(odbc_result($rs, "size33"));
                                        $ue34 = clean(odbc_result($rs, "size34"));
                                        $ue35 = clean(odbc_result($rs, "size35"));
                                        $ue36 = clean(odbc_result($rs, "size36"));
                                        $ue37 = clean(odbc_result($rs, "size37"));
                                        $ue38 = clean(odbc_result($rs, "size38"));
                                        $ue39 = clean(odbc_result($rs, "size39"));
                                        $ue40 = clean(odbc_result($rs, "size40"));
                                        $ue41 = clean(odbc_result($rs, "size41"));
                                        $ue42 = clean(odbc_result($rs, "size42"));
                                        $ue43 = clean(odbc_result($rs, "size43"));
                                        $ue44 = clean(odbc_result($rs, "size44"));
                                        $ue45 = clean(odbc_result($rs, "size45"));
                                        $ue46 = clean(odbc_result($rs, "size46"));
                                        $ue47 = clean(odbc_result($rs, "size47"));
                                        $ue48 = clean(odbc_result($rs, "size48"));
                                        
                                    }
                                    ?>



                                    

                                    <table align="center" class="Assqty" border=1 >	

                                        <tr>	<td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" <?php
                                    if ($size_region == "EUR") {
                                        echo " checked";
                                    }
                                    ?> value="EUR"/> EUR</label>
                                    <label style="background-color:#D5E7F8"><input type="radio" name="size_region"
                                   <?php
                                   if ($size_region == "US") {
                                       echo " checked";
                                   }
                                   ?> value="US"/> US</label>

                                   <label style="background-color:#DAF7A6"><input type="radio" name="size_region"
                                   <?php
                                   if ($size_region == "JP") {
                                       echo " checked";
                                   }
                                   ?> value="JP"/> JP</label>

                                   <label style="background-color:#DAF7A6"><input type="radio" name="size_region"
                                   <?php
                                   if ($size_region == "UK") {
                                       echo " checked";
                                   }
                                   ?> value="UK"/>UK</label>

                                   <label> Quantity</label>
                                                    </b>
                                            </td>
                                            <!--
                                            <tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" value="EUR" checked /> EUR</label>
                                            <label style="background-color:#D5E7F8"><input type="radio" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>
                                            -->
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >23</label>
                                                <label style="background-color:#D5E7F8">1</label>
                                                <label style="background-color:#DAF7A6">15</label>
                                                <label style="background-color:#ee82ee">1</label>
                                                <input required="required" type=text name="qty23" id="qty_23" class="qty"  value="<?php echo $qty23; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >24</label>
                                                <label style="background-color:#D5E7F8">2</label>
                                                <label style="background-color:#DAF7A6">16</label>
                                                <label style="background-color:#ee82ee">2</label>
                                                <input required="required" type=text name="qty24" id="qty_24" class="qty"  value="<?php echo $qty24; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >25</label>
                                                <label style="background-color:#D5E7F8">3</label>
                                                <label style="background-color:#DAF7A6">17</label>
                                                <label style="background-color:#ee82ee">3</label>
                                                <input required="required" type=text name="qty25" id="qty_25" class="qty"  value="<?php echo $qty25; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >26</label>
                                                <label style="background-color:#D5E7F8">3.5</label>
                                                <label style="background-color:#DAF7A6">18</label>
                                                <label style="background-color:#ee82ee">3.5</label>
                                                <input required="required" type=text name="qty26" id="qty_26" class="qty"  value="<?php echo $qty26; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
											<td align="center" >
                                                <label style="background-color:#B3B3B3" >27</label>
                                                <label style="background-color:#D5E7F8">4</label>
                                                <label style="background-color:#DAF7A6">19</label>
                                                <label style="background-color:#ee82ee">4</label>
                                                <input required="required" type=text name="qty27" id="qty_27" class="qty"  value="<?php echo $qty27; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
											<td align="center" >
                                                <label style="background-color:#B3B3B3" >28</label>
                                                <label style="background-color:#D5E7F8">4.5</label>
                                                <label style="background-color:#DAF7A6">20</label>
                                                <label style="background-color:#ee82ee">4.5</label>
                                                <input required="required" type=text name="qty28" id="qty_28" class="qty"  value="<?php echo $qty28; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>

                                             <td align="center" >
                                                <label style="background-color:#B3B3B3" >29</label>
                                                <label style="background-color:#D5E7F8">5</label>
                                                <label style="background-color:#DAF7A6">21</label>
                                                <label style="background-color:#ee82ee">5</label>
                                                <input required="required" type=text name="qty29" id="qty_29" class="qty"  value="<?php echo $qty29; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >30</label>
                                                <label style="background-color:#D5E7F8">5.5</label>
                                                <label style="background-color:#DAF7A6">21.5</label>
                                                <label style="background-color:#ee82ee">5.5</label>

                                                <input required="required" type=text name="qty30" id="qty_30" class="qty"  value="<?php echo $qty30; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                           

                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >31</label>
                                                <label style="background-color:#D5E7F8">6</label>
                                                <label style="background-color:#DAF7A6">22</label>
                                                <label style="background-color:#ee82ee">6</label>
                                                <input required="required" type=text name="qty31" id="qty_31" class="qty"  value="<?php echo $qty31; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >32</label>
                                                <label style="background-color:#D5E7F8">6.5</label>
                                                <label style="background-color:#DAF7A6">22.5</label>
                                                <label style="background-color:#ee82ee">6.5</label>

                                                <input required="required" type=text name="qty32" id="qty_32" class="qty"  value="<?php echo $qty32; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >33</label>
                                                <label style="background-color:#D5E7F8">7</label>
                                                <label style="background-color:#DAF7A6">23</label>
                                                <label style="background-color:#ee82ee">7</label>

                                                <input required="required" type=text name="qty33" id="qty_33" class="qty"  value="<?php echo $qty33; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >34</label>
                                                <label style="background-color:#D5E7F8">7.5</label>
                                                <label style="background-color:#DAF7A6">23.5</label>
                                                <label style="background-color:#ee82ee">7.5</label>

                                                <input required="required" type=text name="qty34" id="qty_34" class="qty"  value="<?php echo $qty34; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >35</label>
                                                <label style="background-color:#D5E7F8">8</label>
                                                <label style="background-color:#DAF7A6">24</label>
                                                <label style="background-color:#ee82ee">8</label>

                                                <input required="required" type=text name="qty35" id="qty_35" class="qty"  value="<?php echo $qty35; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >36</label>
                                                <label style="background-color:#D5E7F8">8.5</label>
                                                <label style="background-color:#DAF7A6">24.5</label>
                                                <label style="background-color:#ee82ee">8.5</label>

                                                <input required="required" type=text name="qty36" id="qty_36" class="qty"  value="<?php echo $qty36; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >37</label>
                                                <label style="background-color:#D5E7F8">9</label>
                                                <label style="background-color:#DAF7A6">25</label>
                                                <label style="background-color:#ee82ee">9</label>

                                                <input required="required" type=text name="qty37" id="qty_37" class="qty"  value="<?php echo $qty37; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >38</label>
                                                <label style="background-color:#D5E7F8">9.5</label>
                                                <label style="background-color:#DAF7A6">25.5</label>
                                                <label style="background-color:#ee82ee">9.5</label>

                                                <input required="required" type=text name="qty38" id="qty_38" class="qty"  value="<?php echo $qty38; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >39</label>
                                                <label style="background-color:#D5E7F8">10</label>
                                                <label style="background-color:#DAF7A6">26</label>
                                                <label style="background-color:#ee82ee">10</label>

                                                <input required="required" type=text name="qty39" id="qty_39" class="qty"  value="<?php echo $qty39; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >40</label>
                                                <label style="background-color:#D5E7F8">10.5</label>
                                                <label style="background-color:#DAF7A6">26.5</label>
                                                <label style="background-color:#ee82ee">10.5</label>

                                                <input required="required" type=text name="qty40" id="qty_40" class="qty"  value="<?php echo $qty40; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>

                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >41</label>
                                                <label style="background-color:#D5E7F8">11</label>
                                                <label style="background-color:#DAF7A6">27</label>
                                                <label style="background-color:#ee82ee">11</label>

                                                <input required="required" type=text name="qty41" id="qty_41" class="qty"  value="<?php echo $qty41; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >42</label>
                                                <label style="background-color:#D5E7F8">11.5</label>
                                                <label style="background-color:#DAF7A6">27.5</label>
                                                <label style="background-color:#ee82ee">11.5</label>

                                                <input required="required" type=text name="qty42" id="qty_42" class="qty"  value="<?php echo $qty42; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >43</label>
                                                <label style="background-color:#D5E7F8">12</label>
                                                <label style="background-color:#DAF7A6">28</label>
                                                <label style="background-color:#ee82ee">12</label>

                                                <input required="required" type=text name="qty43" id="qty_43" class="qty"  value="<?php echo $qty43; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >44</label>
                                                <label style="background-color:#D5E7F8">13</label>
                                                <label style="background-color:#DAF7A6">28.5</label>
                                                <label style="background-color:#ee82ee">13</label>

                                                <input required="required" type=text name="qty44" id="qty_44" class="qty"  value="<?php echo $qty44; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >45</label>
                                                <label style="background-color:#D5E7F8">14</label>
                                                <label style="background-color:#DAF7A6">29</label>
                                                <label style="background-color:#ee82ee">14</label>

                                                <input required="required" type=text name="qty45" id="qty_45" class="qty"  value="<?php echo $qty45; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >46</label>
                                                <label style="background-color:#D5E7F8">15</label>
                                                <label style="background-color:#DAF7A6">29.5</label>
                                                <label style="background-color:#ee82ee">15</label>

                                                <input required="required" type=text name="qty46" id="qty_46" class="qty"  value="<?php echo $qty46; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >47</label>
                                                <label style="background-color:#D5E7F8">16</label>
                                                <label style="background-color:#DAF7A6">30</label>
                                                <label style="background-color:#ee82ee">16</label>

                                                <input required="required" type=text name="qty47" id="qty_47" class="qty"  value="<?php echo $qty47; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>
                                            <td align="center" >
                                                <label style="background-color:#B3B3B3" >48</label>
                                                <label style="background-color:#D5E7F8">17</label>
                                                <label style="background-color:#DAF7A6">30.5</label>
                                                <label style="background-color:#ee82ee">17</label>

                                                <input required="required" type=text name="qty48" id="qty_48" class="qty"  value="<?php echo $qty48; ?>"  onkeypress="return isNumberKey(event)"/>
                                            </td>

                                        </tr></table>

                                         </div>

                                <div class="panel-footer text-right">
							
                                <strong> Total Quantity</strong> 
                                         <input class="input-small" type="text" id="total" name="total"  value="<?php echo $totalqty; ?>"  readonly="readonly" />
                                </div>
                            </div>
                        


                            <!-- SIZE WISE QTY-->

                            <!--    UE & PCB -->
                         <div class="widget">
                            <div class="widget-title">
                             <h4>PCB & UE</h4>
                            </div>
                            <div class="padded">

                            <table align="center" class="Assqty">	
                                <tr><td align="center">
                                    <b>
                                    <label class="input-smallp" style="background-color:#D5E7F8"><input type="radio" id="size_region1" name="size_region" value="EUR" checked /> EUR</label>
                                            <input  style="width:45px" type="text" value="PCB" disabled></label> 
                                            <input  style="width:45px" type="text" value="UE" disabled></label> 
                                        </b>
                                    </td>
                                    <td align="center" >

                                        <label  style="background-color:#D5E7F8" >24</label>
                                        <input class="input-smallp" required="required" type=text name="pcb24" id="pcb_24" class="pcb"  value="<?php echo $pcb24; ?>"  onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue24" id="ue_24" class="ue" value="<?php echo $ue24; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >25</label>
                                    <input class="input-smallp" required="required" type=text name="pcb25" id="pcb_25" class="pcb" value="<?php echo $pcb25; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue25" id="ue_25" class="ue" value="<?php echo $ue25; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >26</label>
                                    <input class="input-smallp" required="required" type=text name="pcb26" id="pcb_26" class="pcb" value="<?php echo $pcb26; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input  class="input-smallp" required="required" type=text name="ue26" id="ue_26" class="ue" value="<?php echo $ue26; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >27</label>
                                    <input class="input-smallp" required="required" type=text name="pcb27" id="pcb_27" class="pcb" value="<?php echo $pcb27; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue27" id="ue_27" class="ue" value="<?php echo $ue27; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
									<td align="center" >
                                    <label  style="background-color:#D5E7F8" >28</label>
                                    <input class="input-smallp" required="required" type=text name="pcb28" id="pcb_28" class="pcb" value="<?php echo $pcb28; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue28" id="ue_28" class="ue" value="<?php echo $ue28; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >29</label>
                                    <input class="input-smallp" required="required" type=text name="pcb29" id="pcb_249 class="pcb" value="<?php echo $pcb29; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue29" id="ue_29" class="ue" value="<?php echo $ue29; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >30</label>
                                    <input class="input-smallp" required="required" type=text name="pcb30" id="pcb_30" class="pcb" value="<?php echo $pcb30; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue30" id="ue_30" class="ue" value="<?php echo $ue30; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >31</label>
                                    <input class="input-smallp" required="required" type=text name="pcb31" id="pcb_31" class="pcb" value="<?php echo $pcb31; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue31" id="ue_31" class="ue" value="<?php echo $ue31; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    


                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >32</label>
                                    <input class="input-smallp" required="required" type=text name="pcb32" id="pcb_32" class="pcb" value="<?php echo $pcb32; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue32" id="ue_32" class="ue" value="<?php echo $ue32; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label style="background-color:#D5E7F8" >33</label>
                                    <input class="input-smallp" required="required" type=text name="pcb33" id="pcb_33" class="pcb" value="<?php echo $pcb33; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue33" id="ue_33" class="ue" value="<?php echo $ue33; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >34</label>
                                    <input class="input-smallp" required="required" type=text name="pcb34" id="pcb_34" class="pcb" value="<?php echo $pcb34; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue34" id="ue_34" class="ue" value="<?php echo $ue34; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >35</label>
                                    <input class="input-smallp" required="required" type=text name="pcb35" id="pcb_35" class="pcb" value="<?php echo $pcb35; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue35" id="ue_35" class="ue" value="<?php echo $ue35; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >36</label>
                                    <input class="input-smallp" required="required" type=text name="pcb36" id="pcb_36" class="pcb" value="<?php echo $pcb36; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue36" id="ue_36" class="ue" value="<?php echo $ue36; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >37</label>
                                    <input class="input-smallp" required="required" type=text name="pcb37" id="pcb_37" class="pcb" value="<?php echo $pcb37; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue37" id="ue_37" class="ue" value="<?php echo $ue37; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label class="input-smallp" style="background-color:#D5E7F8" >38</label>
                                    <input class="input-smallp" required="required" type=text name="pcb38" id="pcb_38" class="pcb" value="<?php echo $pcb38; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue38" id="ue_38" class="ue" value="<?php echo $ue38; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >39</label>
                                    <input class="input-smallp" required="required" type=text name="pcb39" id="pcb_39" class="pcb" value="<?php echo $pcb39; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue39" id="ue_39" class="ue" value="<?php echo $ue39; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >40</label>
                                    <input class="input-smallp" required="required" type=text name="pcb40" id="pcb_40" class="pcb" value="<?php echo $pcb40; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue40" id="ue_40" class="ue" value="<?php echo $ue40; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >41</label>
                                    <input class="input-smallp" required="required" type=text name="pcb41" id="pcb_41" class="pcb" value="<?php echo $pcb41; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue41" id="ue_41" class="ue" value="<?php echo $ue41; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>

                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >42</label>
                                    <input class="input-smallp" required="required" type=text name="pcb42" id="pcb_42" class="pcb" value="<?php echo $pcb42; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue42" id="ue_42" class="ue" value="<?php echo $ue42; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label style="background-color:#D5E7F8" >43</label>
                                    <input class="input-smallp" required="required" type=text name="pcb43" id="pcb_43" class="pcb" value="<?php echo $pcb43; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue43" id="ue_43" class="ue" value="<?php echo $ue43; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >44</label>
                                    <input class="input-smallp" required="required" type=text name="pcb44" id="pcb_44" class="pcb" value="<?php echo $pcb44; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue44" id="ue_44" class="ue" value="<?php echo $ue44; ?>" onkeypress="return isNumberKey(event)"/>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >45</label>
                                    <input class="input-smallp" required="required" type=text name="pcb45" id="pcb_45" class="pcb" value="<?php echo $pcb45; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue45" id="ue_45" class="ue" value="<?php echo $ue45; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >46</label>
                                    <input class="input-smallp" required="required" type=text name="pcb46" id="pcb_46" class="pcb" value="<?php echo $pcb46; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue46" id="ue_46" class="ue" value="<?php echo $ue46; ?>" onkeypress="return isNumberKey(event)"/>
                                    <td align="center" >
                                    <label  style="background-color:#D5E7F8" >47</label>
                                    <input class="input-smallp" required="required" type=text name="pcb47" id="pcb_47" class="pcb" value="<?php echo $pcb47; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue47" id="ue_47" class="ue" value="<?php echo $ue47; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    <td align="center">
                                    <label  style="background-color:#D5E7F8" >48</label>
                                    <input class="input-smallp"required="required" type=text name="pcb48" id="pcb_48" class="pcb" value="<?php echo $pcb48; ?>" onkeypress="return isNumberKey(event)"/>
                                        <input class="input-smallp" required="required" type=text name="ue48" id="ue_48" class="ue" value="<?php echo $ue48; ?>" onkeypress="return isNumberKey(event)"/>
                                    </td>
                                    

                                </tr>
                                </table>
                                </div>
                        </div>

                       
                            
                            <!--UE and PCB End-->


                        <!-- </div>
                        <div class="tab-pane" id="PA"> -->

                            <div class="widget">
                                    <div class="widget-title">
                                    <div class="row">
                                       <div class="col-md-6">
                                        <h4>Packing Assortment</h4>
                                       </div>
                                        <div class="col-md-6 text-right">
                                        PO No. <input type="text" id="PO_No" name="PO_No" />
                                         <input type="hidden" id="Total_quantity" name="Total_quantity"  value="<?php echo $totalqty; ?>" disabled />
                                       </div>
                                </div>

                            
                            <!--        
                            <h3 class="title"> Input Size wise Quantity</h3><a href="#" id="cmd_add_row">Add Row</a>
                            -->
                                    </div>
                                    <div class="padded text-center">
                                   
                                  

                                    <table id="ass_tbl" align="center"> 


                                        <tr style="vartical-align:center;" class="rowtitle" >


                                            <th class="input-small" align="center" style="background-color:#B3B3B3" >
                                                Assort<br />.code
                                            </th>
                                            <th class="input-small" align="center" style="background-color:#D5E7F8" >
                                                Pair/ Carton
                                            </th>
                                            </th>
                                            <th align="center" >
                                            <label style="background-color:#B3B3B3" >23</label>
                                            <label style="background-color:#D5E7F8">1</label>
                                            <label style="background-color:#DAF7A6">15</label>
                                            <label style="background-color:#ee82ee">1</label>

                                            </th>
                                            <th align="center" >
                                            <label style="background-color:#B3B3B3" >24</label>
                                            <label style="background-color:#D5E7F8">2</label>
                                            <label style="background-color:#DAF7A6">16</label>
                                            <label style="background-color:#ee82ee">2</label>

                                            </th>
                                            <th align="center" >
                                            <label style="background-color:#B3B3B3" >25</label>
                                            <label style="background-color:#D5E7F8">3</label>
                                            <label style="background-color:#DAF7A6">17</label>
                                            <label style="background-color:#ee82ee">3</label>

                                            </th>
                                            <th align="center" >
                                            <label style="background-color:#B3B3B3" >26</label>
                                            <label style="background-color:#D5E7F8">3.5</label>
                                            <label style="background-color:#DAF7A6">18</label>
                                            <label style="background-color:#ee82ee">3.5</label>

                                            </th>

											<th align="center" >
                                            <label style="background-color:#B3B3B3" >27</label>
                                            <label style="background-color:#D5E7F8">4</label>
                                            <label style="background-color:#DAF7A6">19</label>
                                            <label style="background-color:#ee82ee">4</label>

                                            </th>
										<th align="center" >
                                            <label style="background-color:#B3B3B3" >28</label>
                                            <label style="background-color:#D5E7F8">4.5</label>
                                            <label style="background-color:#DAF7A6">20</label>
                                            <label style="background-color:#ee82ee">4.5</label>

                                        </th>

                                           <th align="center" >
                                            <label style="background-color:#B3B3B3" >29</label>
                                            <label style="background-color:#D5E7F8">5</label>
                                            <label style="background-color:#DAF7A6">21</label>
                                            <label style="background-color:#ee82ee">5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >30</label>
                                            <label style="background-color:#D5E7F8">5.5</label>
                                            <label style="background-color:#DAF7A6">21.5</label>
                                            <label style="background-color:#ee82ee">5.5</label>

                                        </th>


                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >31</label>
                                            <label style="background-color:#D5E7F8">6</label>
                                            <label style="background-color:#DAF7A6">22</label>
                                            <label style="background-color:#ee82ee">6</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >32</label>
                                            <label style="background-color:#D5E7F8">6.5</label>
                                            <label style="background-color:#DAF7A6">22.5</label>
                                            <label style="background-color:#ee82ee">6.5</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >33</label>
                                            <label style="background-color:#D5E7F8">7</label>
                                            <label style="background-color:#DAF7A6">23</label>
                                            <label style="background-color:#ee82ee">7</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >34</label>
                                            <label style="background-color:#D5E7F8">7.5</label>
                                            <label style="background-color:#DAF7A6">23.5</label>
                                            <label style="background-color:#ee82ee">7.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >35</label>
                                            <label style="background-color:#D5E7F8">8</label>
                                            <label style="background-color:#DAF7A6">24</label>
                                            <label style="background-color:#ee82ee">8</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >36</label>
                                            <label style="background-color:#D5E7F8">8.5</label>
                                            <label style="background-color:#DAF7A6">24.5</label>
                                            <label style="background-color:#ee82ee">8.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >37</label>
                                            <label style="background-color:#D5E7F8">9</label>
                                            <label style="background-color:#DAF7A6">25</label>
                                            <label style="background-color:#ee82ee">9</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >38</label>
                                            <label style="background-color:#D5E7F8">9.5</label>
                                            <label style="background-color:#DAF7A6">25.5</label>
                                            <label style="background-color:#ee82ee">9.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >39</label>
                                            <label style="background-color:#D5E7F8">10</label>
                                            <label style="background-color:#DAF7A6">26</label>
                                            <label style="background-color:#ee82ee">10</label>

                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >40</label>
                                            <label style="background-color:#D5E7F8">10.5</label>
                                            <label style="background-color:#DAF7A6">26.5</label>
                                            <label style="background-color:#ee82ee">10.5</label>


                                        </th>

                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >41</label>
                                            <label style="background-color:#D5E7F8">11</label>
                                            <label style="background-color:#DAF7A6">27</label>
                                            <label style="background-color:#ee82ee">11</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >42</label>
                                            <label style="background-color:#D5E7F8">11.5</label>
                                            <label style="background-color:#DAF7A6">27.5</label>
                                            <label style="background-color:#ee82ee">11.5</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >43</label>
                                            <label style="background-color:#D5E7F8">12</label>
                                            <label style="background-color:#DAF7A6">28</label>
                                            <label style="background-color:#ee82ee">12</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >44</label>
                                            <label style="background-color:#D5E7F8">13</label>
                                            <label style="background-color:#DAF7A6">28.5</label>
                                            <label style="background-color:#ee82ee">13</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >45</label>
                                            <label style="background-color:#D5E7F8">14</label>
                                            <label style="background-color:#DAF7A6">29</label>
                                            <label style="background-color:#ee82ee">14</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >46</label>
                                            <label style="background-color:#D5E7F8">15</label>
                                            <label style="background-color:#DAF7A6">29.5</label>
                                            <label style="background-color:#ee82ee">15</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >47</label>
                                            <label style="background-color:#D5E7F8">16</label>
                                            <label style="background-color:#DAF7A6">30</label>
                                            <label style="background-color:#ee82ee">16</label>


                                        </th>
                                        <th align="center" >
                                            <label style="background-color:#B3B3B3" >48</label>
                                            <label style="background-color:#D5E7F8">17</label>
                                            <label style="background-color:#DAF7A6">30.5</label>
                                            <label style="background-color:#ee82ee">17</label>

                                        </th>
                                            <th align="center" style="background-color:#B3B3B3" >
                                                No. Of Carton
                                            </th>
                                            <th align="center" style="background-color:#D5E7F8" >
                                                Pair Qty
                                            </th>           

                                        </tr>


                                        <?php
                                        $sql = "SELECT * FROM tbl_packing_assortment WHERE order_id=$order_id order by ass_seq";

                                        $rs = odbc_exec($conn_db, $sql);
                                        $pa_id = 0;
                                        while (odbc_fetch_row($rs)) {

                                            $ass_code = clean(odbc_result($rs, "ass_code"));
                                            $ass_seq= odbc_result($rs, "ass_seq");
                                            $pair_per_carton = clean(odbc_result($rs, "pair_per_carton"));
                                            $carton_qty = clean(odbc_result($rs, "carton_qty"));
                                            $pair_qty = clean(odbc_result($rs, "pair_qty"));

                                            $qty_pa23 = clean(odbc_result($rs, "qty_pa23"));
                                            $qty_pa24 = clean(odbc_result($rs, "qty_pa24"));

                                            $qty_pa25 = clean(odbc_result($rs, "qty_pa25"));
                                            $qty_pa26 = clean(odbc_result($rs, "qty_pa26"));
											
											$qty_pa27 = clean(odbc_result($rs, "qty_pa27"));
                                            $qty_pa28 = clean(odbc_result($rs, "qty_pa28"));

                                            $qty_pa29 = clean(odbc_result($rs, "qty_pa29"));
                                            $qty_pa30 = clean(odbc_result($rs, "qty_pa30"));

                                            $qty_pa31 = clean(odbc_result($rs, "qty_pa31"));
                                            $qty_pa32 = clean(odbc_result($rs, "qty_pa32"));
                                            $qty_pa33 = clean(odbc_result($rs, "qty_pa33"));
                                            $qty_pa34 = clean(odbc_result($rs, "qty_pa34"));
                                            $qty_pa35 = clean(odbc_result($rs, "qty_pa35"));
                                            $qty_pa36 = clean(odbc_result($rs, "qty_pa36"));
                                            $qty_pa37 = clean(odbc_result($rs, "qty_pa37"));
                                            $qty_pa38 = clean(odbc_result($rs, "qty_pa38"));
                                            $qty_pa39 = clean(odbc_result($rs, "qty_pa39"));
                                            $qty_pa40 = clean(odbc_result($rs, "qty_pa40"));
                                            $qty_pa41 = clean(odbc_result($rs, "qty_pa41"));
                                            $qty_pa42 = clean(odbc_result($rs, "qty_pa42"));
                                            $qty_pa43 = clean(odbc_result($rs, "qty_pa43"));
                                            $qty_pa44 = clean(odbc_result($rs, "qty_pa44"));
                                            $qty_pa45 = clean(odbc_result($rs, "qty_pa45"));
                                            $qty_pa46 = clean(odbc_result($rs, "qty_pa46"));
                                            $qty_pa47 = clean(odbc_result($rs, "qty_pa47"));
                                            $qty_pa48 = clean(odbc_result($rs, "qty_pa48"));

                                            for($g=23;$g<=48;$g++){
												if(${"qty_pa".$g}=="")
													${"qty_pa".$g}=0;
											}
											
                                            ?>

                                            <tr id="row_add<?php echo $pa_id; ?>" style="background-color:#CDCDCD">
                                                <td class="input-small"><input  type=text name="ass_code[]" id="ass_code<?php echo $pa_id; ?>" class="input-small" value="<?php echo $ass_code; ?>" />
                                                    <input  type="hidden" name="ass_seq[]" id="ass_seq<?php echo $pa_id; ?>" class="input-small" value="<?php echo $ass_seq; ?>" />
                                                </td>
                                                <td class="pair"><input  type=text name="pair_per_carton[]" id="pair_per_carton<?php echo $pa_id; ?>" class="input-small pair_per_carton" value="<?php echo $pair_per_carton; ?>" onkeypress="return isNumberKey(event)"/></td>
                                                <td>        <input required="required" type=text name="qty_pa23[]" id="qty_pa_23<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa23; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa24[]" id="qty_pa_24<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa24; ?>" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa25[]" id="qty_pa_25<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa25; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa26[]" id="qty_pa_26<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa26; ?>" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa27[]" id="qty_pa_27<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa27; ?>" onkeypress="return isNumberKey(event)"/> </td>

                                                <td>        <input required="required" type=text name="qty_pa28[]" id="qty_pa_28<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa28; ?>" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa29[]" id="qty_pa_29<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa29; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa30[]" id="qty_pa_30<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa30; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                

                                                <td>        <input required="required" type=text name="qty_pa31[]" id="qty_pa_31<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa31; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa32[]" id="qty_pa_32<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa32; ?>" onkeypress="return isNumberKey(event)"/> </td>

                                                <td>        <input required="required" type=text name="qty_pa33[]" id="qty_pa_33<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa33; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa34[]" id="qty_pa_33<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa34; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa35[]" id="qty_pa_35<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa35; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa36[]" id="qty_pa_36<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa36; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa37[]" id="qty_pa_37<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa37; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa38[]" id="qty_pa_38<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa38; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa39[]" id="qty_pa_39<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa39; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa40[]" id="qty_pa_40<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa40; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa41[]" id="qty_pa_41<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa41; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa42[]" id="qty_pa_42<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa42; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa43[]" id="qty_pa_43<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa43; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa44[]" id="qty_pa_44<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa44; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa45[]" id="qty_pa_45<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa45; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa46[]" id="qty_pa_46<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa46; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa47[]" id="qty_pa_47<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa47; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa48[]" id="qty_pa_48<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa48; ?>" onkeypress="return isNumberKey(event)"/> </td>
                                                <td class="total">      <input required="required" type=text name="carton_qty[]" id="carton_qty<?php echo $pa_id; ?>" class="input-small" value="<?php echo $carton_qty; ?>" onkeypress="return isNumberKey(event)"/>   </td>
                                                <td><input required="required" type=text name="pair_qty[]" id="pair_qty<?php echo $pa_id; ?>" class="input-small pair_qty" value="<?php echo $pair_qty; ?>" onkeypress="return isNumberKey(event)"/>    </td>

                                            </tr>


                                            <?php
                                            $pa_id++;
                                        } // packing assortment loop end

                                      
                                        $pa_id = 0;
                                        
                                        for ($pa_id; $pa_id <= 5; $pa_id++) {
                                            ?>

                                            <tr id="row_add<?php echo $pa_id; ?>">
                                                <td class="input-small">        <input type=text name="ass_code[]" id="ass_code" class="input-small" value=""> 

                                                     <input  type="hidden" name="ass_seq[]" id="ass_seq<?php echo $pa_id; ?>" class="input-small" value="" />


                                                </td>
                                                <td class="pair">       <input required="required" type=text name="pair_per_carton[]" id="pair_per_carton<?php echo $pa_id; ?>" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>  </td>
                                                <td>        <input required="required" type=text name="qty_pa23[]" id="qty_pa_23" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa24[]" id="qty_pa_24" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa25[]" id="qty_pa_25" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa26[]" id="qty_pa_26" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa27[]" id="qty_pa_27" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
												<td>        <input required="required" type=text name="qty_pa28[]" id="qty_pa_28" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa29[]" id="qty_pa_29" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa30[]" id="qty_pa_30" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                

                                                <td>        <input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td>        <input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>
                                                <td class="total">      <input required="required" type=text name="carton_qty[]" id="carton_qty<?php echo $pa_id; ?>" class="input-small" value="1" onkeypress="return isNumberKey(event)"/>    </td>
                                                <td><input required="required" type=text name="pair_qty[]" id="pair_qty<?php echo $pa_id; ?>" class="input-small pair_qty" value="0" onkeypress="return isNumberKey(event)"/>   </td>

                                            </tr>



            <?php
        }
        ?>
          

                                    </table>

                                </div>
                                    <div class="panel-footer">
                                       <div class="row">
                                        <div class="col-md-2 text-center">
                                            <!-- <a href="#" id="cmd_add_row"><img alt="" src="images/add.png" title="add"></a> -->
                                        </div>

                                        <div class="col-md-10 text-right">
                                            Total Quantity 
                                           <input class="input-small" type="text" id="total_qty_pa" name="total_qty_pa" value="0" readonly="readonly" />
                                           
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            
                                     <div class="widget">
                                        <div class="widget-title">

                                            <input type='file' name="assort_img"  accept="image/jpeg" onchange="readIMG(this);" />

                                        </div>
                                        <div class="padded text-center">
                                            <a class="fancybox cloud-zoom " rel="gallery1" href="" > 
                                                <img id="blah" src="<?php echo $pack_assort; ?>" alt="" class="thumbnail img-responsive" />
                                            </a>
                                        </div>
                                    </div>

                                </div>

                                </div>
                                <!-- Packing Assortment end -->





                                <div class="tab-pane" id="OM" >
                                    <?php
                                    $sql = "SELECT sl, order_id, cwd_date, shop_order_no, work_status, ifs_entry_date, technical_sheet_status,
				 om_status, packing_status, cutting_knife, om_remarks, user_id, entry_date FROM tbl_om_data where  order_id=$order_id ";

                                    $rs = odbc_exec($conn_db, $sql);
                                    if (!$rs) {
                                        exit("Error in SQL" . $rs);
                                    }

                                    $count = odbc_num_rows($rs);

                                    while (odbc_fetch_array($rs)) {
                                        $sl = odbc_result($rs, "sl");
                                        $order_id = odbc_result($rs, "order_id");
                                        $cwd_date = odbc_result($rs, "cwd_date");
                                        $shop_order_no = odbc_result($rs, "shop_order_no");
                                        $work_status = odbc_result($rs, "work_status");
                                        $ifs_entry_date = odbc_result($rs, "ifs_entry_date");
                                        $technical_sheet_status = odbc_result($rs, "technical_sheet_status");
                                        $om_status = odbc_result($rs, "om_status");
                                        $packing_status = odbc_result($rs, "packing_status");
                                        $cutting_knife = odbc_result($rs, "cutting_knife");
                                        $om_remarks = odbc_result($rs, "om_remarks");
                                    }
                                    ?>


                                    <div class="container-fluid">
                                        <div class="row-fluid">
                                            <div class="span4">

                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <table width=100%> <tr><td width=60%><span style="text-align:Center; width:100px;">Field</span></td>
                                                                <td>
                                                                    <span style="text-align:right;">Value</span>
                                                                </td>
                                                            </tr></table>

                                                    </div>
                                                    <div class="padded">

                                                        <table class="table"> 
                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">Confirm Wanted Delivery date</td>
                                                                <td ><?php echo date('Y-m-d', strtotime($cwd_date)); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">Shop Order No</td>
                                                                <td><?php echo $shop_order_no; ?></td>
                                                            </tr>


                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">Work Status</td>
                                                                <td ><?php echo $work_status; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">IFS Entry Date</td>
                                                                <td> <?php echo date('Y-m-d', strtotime($ifs_entry_date)); ?></td>
                                                            </tr>

                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">Technical Sheet Status</td>
                                                                <td >
        <?php echo $technical_sheet_status; ?></td>
                                                            </tr>

                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">OM Status</td>
                                                                <td ><?php echo $om_status; ?></td>
                                                            </tr>

                                                            <tr>
                                                                <td style="text-align:right;"><span class="label">Packing Status</td>
                                                                <td><?php echo $packing_status; ?></td>
                                                            </tr>

                                                            <tr><td style="text-align:right;"><span class="label">Cutting Knife </td><td ><?php echo $cutting_knife; ?> </td>
                                                            </tr>
                                                            <tr><td style="text-align:right;"><span class="label">Remarks</td>
                                                                <td><?php echo $om_remarks; ?>

                                                                </td></tr>

                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>	

        <?php
    }
    ?>
                            <div id="hang"  class="tab-pane">
                                <div class="row">

                                    <div class="panel panel-success col-sm-6">
                                        <div class="panel-body">

                                            <table CLASS="table table-bordered table-condensed">

                                                <?php
                                                $sql_label_box = "SELECT [cust_code]
									  ,[cust_name]
									  ,isnull(socks_label,'') as socks_label
									
								  FROM [tbl_cust_socks_label] WHERE cust_code='$cust_code'";

                                                $rs = odbc_exec($conn_db, $sql_label_box);
                                                $rs2 = odbc_exec($conn_db, $sql_label_box);
                                                if (odbc_num_rows($rs2) > 0) {
                                                    while (odbc_fetch_row($rs)) {
                                                        $socks_label[] = odbc_result($rs, "socks_label");
                                                    }
                                                }

                                                $sql_box = "SELECT [cust_code]
									  ,[cust_name]
									  ,isnull(shoe_box,'') as shoe_box
									 
								  FROM [tbl_cust_shoe_box] WHERE cust_code='$cust_code'";

                                                $rs = odbc_exec($conn_db, $sql_box);
                                                $rs2 = odbc_exec($conn_db, $sql_box);
                                                if (odbc_num_rows($rs2) > 0) {
                                                    while (odbc_fetch_row($rs)) {
                                                        $shoe_box[] = odbc_result($rs, "shoe_box");
                                                    }
                                                }
                                                ?>								

                                                <tr>
                                                    <td>
                                                        SOCKS LABEL
                                                    </td>
                                                    <td>
                                                        <input type="text" id="SOCKS_LABEL" name="SOCKS_LABEL" value="<?php echo $SOCKS_LABEL;?>" CLASS="form-control">
                                                        <!--     
                                                        <select id="SOCKS_LABEL" name="SOCKS_LABEL" CLASS="form-control">
                                                            <?php
                                                            
                                                             echo '<option value="'.$SOCKS_LABEL.'">'.$SOCKS_LABEL.'</option>';
                                                            foreach ($socks_label as $k => $val) {
                                                                echo '<option value="' . $val . '" ' . ($SOCKS_LABEL == $val ? "selected" : "") . '>' . $val . '</option>';
                                                            }
                                                            ?>
                                                        </select> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        SHOE BOX
                                                    </td>
                                                    <td>
                                                        <input type="text" id="SHOE_BOX" name="SHOE_BOX" value="<?php echo $SHOE_BOX;?>" CLASS="form-control">
                                                        
                                                        <!-- 
                                                        <select id="SHOE_BOX" name="SHOE_BOX" CLASS="form-control">
                                                            <?php
                                                            echo '<option value="'.$SHOE_BOX.'">'.$SHOE_BOX.'</option>';
                                                            foreach ($shoe_box as $k => $val) {
                                                                echo '<option value="' . $val . '" ' . ($SHOE_BOX == $val ? "selected" : "") . '>' . $val . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                         -->
                                                    </td>
                                                </tr>
                                                    <tr>
                                                    <td align="right">SHOE BOX SIZE</td>
                                                    <td>

                                                        <select class="form-control" name="shoe_box_size" id="shoe_box_size" >
                                                        <option value="<?php echo $shoe_box_size;?>"><?php echo $shoe_box_size;?></option>

                                                        <?php
                                                            $qry="SELECT distinct MIS FROM tbl_Carton_Dimension";
                                                            $d=odbc_exec($conn_db, $qry);

                                                            while (odbc_fetch_row($d)) {
                                                                echo '<option value="'.odbc_result($d, "MIS").'">'.odbc_result($d, "MIS").'</option>';
                                                            }

                                                        ?>
                                                    </select>



                                                 </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        HANG TAG
                                                    </td>
                                                    <td>
                                                        <input type="text" id="HANG_TAG" name="HANG_TAG" CLASS="form-control" value="<?php echo $HANG_TAG;?>">

                                                        <!-- <select id="HANG_TAG" name="HANG_TAG" CLASS="form-control">
                                                            <?php
                                                            echo '<option value= "" ' . ($HANG_TAG == '' ? "selected" : "") . '></option>';
                                                            $sql_hang = "SELECT [cust_code]
                                  ,[cust_name]
                                  ,isnull(hang_tag,'') as hang_tag
                              FROM [tbl_cust_hang_tag] where (hang_tag is not null) AND (hang_tag!='')  and cust_code='$cust_code'";

                                                            $rs_hang = odbc_exec($conn_db, $sql_hang);
                                                            $rs_hang2 = odbc_exec($conn_db, $sql_hang);

                                                            if (odbc_num_rows($rs_hang2) > 0) {

                                                                while (odbc_fetch_row($rs_hang)) {
                                                                    $hang_tag = odbc_result($rs_hang, "hang_tag");
                                                                    echo '<option value="' . $hang_tag . '" ' . (trim($hang_tag) == trim($HANG_TAG) ? "selected" : "") . '>' . $hang_tag . '</option>';
                                                                }
                                                            }
                                                            ?>                  
                                                        </select> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        HANG TAG 2
                                                    </td>
                                                    <td>
                                                        <input type="text" id="HANG_TAG_2" name="HANG_TAG_2" value="<?php echo $HANG_TAG_2;?>" CLASS="form-control">

                                                        <!-- <select id="HANG_TAG_2" name="HANG_TAG_2" CLASS="form-control">
                                                            <?php
                                                            echo '<option value= "" ' . ($HANG_TAG_2 == '' ? "selected" : "") . '></option>';
                                                            $sql_hang = "SELECT [cust_code]
                                  ,[cust_name]
                                  ,isnull(hang_tag,'') as hang_tag
                              FROM [tbl_cust_hang_tag] where (hang_tag is not null) AND (hang_tag!='')  and cust_code='$cust_code'";

                                                            $rs_hang = odbc_exec($conn_db, $sql_hang);
                                                            $rs_hang2 = odbc_exec($conn_db, $sql_hang);

                                                            if (odbc_num_rows($rs_hang2) > 0) {

                                                                while (odbc_fetch_row($rs_hang)) {
                                                                    $hang_tag = odbc_result($rs_hang, "hang_tag");
                                                                    echo '<option value="' . $hang_tag . '" ' . (trim($hang_tag) == trim($HANG_TAG_2) ? "selected" : "") . '>' . $hang_tag . '</option>';
                                                                }
                                                            }
                                                            ?>                  
                                                        </select> -->
                                                    </td>
                                                </tr>

                                                <!-- hange tag 3 -->

                                                <tr>
                                                    <td>
                                                        HANG TAG 3
                                                    </td>
                                                    <td>
                                                        <input type="text" id="HANG_TAG_3" name="HANG_TAG_3" value="<?php echo $HANG_TAG_3;?>" CLASS="form-control">

                                                        <!-- <select id="HANG_TAG_2" name="HANG_TAG_2" CLASS="form-control">
                                                            <?php
                                                            echo '<option value= "" ' . ($HANG_TAG_2 == '' ? "selected" : "") . '></option>';
                                                            $sql_hang = "SELECT [cust_code]
                                  ,[cust_name]
                                  ,isnull(hang_tag,'') as hang_tag
                              FROM [tbl_cust_hang_tag] where (hang_tag is not null) AND (hang_tag!='')  and cust_code='$cust_code'";

                                                            $rs_hang = odbc_exec($conn_db, $sql_hang);
                                                            $rs_hang2 = odbc_exec($conn_db, $sql_hang);

                                                            if (odbc_num_rows($rs_hang2) > 0) {

                                                                while (odbc_fetch_row($rs_hang)) {
                                                                    $hang_tag = odbc_result($rs_hang, "hang_tag");
                                                                    echo '<option value="' . $hang_tag . '" ' . (trim($hang_tag) == trim($HANG_TAG_2) ? "selected" : "") . '>' . $hang_tag . '</option>';
                                                                }
                                                            }
                                                            ?>                  
                                                        </select> -->
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        LEAFLET
                                                    </td>
                                                    <td>
                                                        <select id="LEAFLET" name="LEAFLET"  CLASS="form-control">
                                                            <option value="NO" <?php if ($LEAFLET == 'NO') echo 'SELECTED'; ?> >NO</option>
                                                            <option value="YES" <?php if ($LEAFLET == 'YES') echo 'SELECTED'; ?> >YES</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        ANTIFURTO
                                                    </td>
                                                    <td>
                                                        <select id="ANTIFURTO" name="ANTIFURTO" CLASS="form-control">
                                                            <option value="NO" <?php if ($ANTIFURTO == 'NO') echo 'SELECTED'; ?> >NO</option>
                                                            <option value="YES" <?php if ($ANTIFURTO == 'YES') echo 'SELECTED'; ?> >YES</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <td align="right">WRAPPING PAPER</td>
                                                    <td> <input type="text" class="form-control" id="wrapping_paper"  value="<?php echo $wrapping_paper; ?>" name="wrapping_paper" /></td>
                                                </tr>
                                                <tr>
                                                    <td align="right">DESTINATION</td>
                                                    <td> <input type="text" class="form-control" id="destination"  value="<?php echo $destination; ?>" name="destination" /></td>
                                                </tr>
                                               <!--  <tr>
                                                    <td align="right">SHOE FILLER</td>
                                                    <td> <input type="text" class="form-control" id="shoe_filler"  value="<?php echo $shoe_filler; ?>"  name="shoe_filler" /></td>
                                                </tr> -->
                                                <input type="hidden" class="form-control" id="shoe_filler" name="shoe_filler" />
                                                <tr>
                                                    <td align="right">REVISION REMARKS</td>
                                                    <td> <input type="text" class="form-control" id="remarks" name="remarks"  value="<?php echo $remarks; ?>"  /></td>
                                                </tr>

                                            </table>
                                        </div>
                                    </div>

                                    <div class="panel panel-success col-sm-6">
                                        <div class="panel-body">
                                            <table CLASS="table table-bordered">
                                                <tr>
                                                    <td>
                                                        PICTOGRAM INFO
                                                    </td>
                                                    <td>
                                                        <INPUT TYPE="TEXT" id="PICTOGRAM_INFO" name="PICTOGRAM_INFO" CLASS="form-control" value="<?php echo $PICTOGRAM_INFO; ?>">

                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        ANTI-MOULD STICKER
                                                    </td>
                                                    <td>
                                                        <select id="ANTI_MOULD_STICKER" name="ANTI_MOULD_STICKER" CLASS="form-control">
                                                        <option value="<?php echo $ANTI_MOULD_STICKER; ?>"><?php echo $ANTI_MOULD_STICKER; ?></option>
                                                        <option>Micropak</option>
                                                        <option>Luckyflower</option>
                                                        <option>Sillica Gel</option>
                                                        <option>Super Dry</option>

                                                        <!-- REQUEST DELETE FIELD HIDE  logo and others info-->
                                                         <INPUT TYPE="hidden" id="LOGO" name="LOGO" CLASS="form-control" value="<?php echo $LOGO; ?>">
                                                          <INPUT TYPE="hidden" id="OTHERS_INFO" name="OTHERS_INFO" CLASS="form-control" value="<?php echo $OTHERS_INFO; ?>">


                                                    </td>
                                                </tr>
                                                

                                                <!-- <tr>
                                                    <td>
                                                        LOGO
                                                    </td>
                                                    <td>
                                                        <INPUT TYPE="TEXT" id="LOGO" name="LOGO" CLASS="form-control" value="<?php echo $LOGO; ?>">

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        OTHERS INFO
                                                    </td>
                                                    <td>
                                                        <INPUT TYPE="TEXT" id="OTHERS_INFO" name="OTHERS_INFO" CLASS="form-control" value="<?php echo $OTHERS_INFO; ?>">
                                                    </td>
                                                </tr> -->

                                                <tr>
                                                    <td>
                                                        TS REMARSK
                                                    </td>
                                                    <td>
                                                        <textarea TYPE="TEXT" id="TS_REMARKS" name="TS_REMARKS" rows=10 CLASS="form-control"><?php echo $TS_REMARKS; ?></textarea>
                                                    </td>
                                                </tr>
                                                 <tr>
                                                <td>
                                                    PREVIOUS YEAR'S CLAIM QC
                                                </td>
                                                <td>
                                                    <textarea TYPE="TEXT" id="prev_claim_qc" name="prev_claim_qc" CLASS="form-control"><?php echo $prev_claim_qc; ?></textarea>
                                                </td>
                                            </tr>
                                               <tr>
                                                <td>
                                                    PREVIOUS YEAR'S CLAIM PACKING
                                                </td>
                                                <td>
                                                    <textarea TYPE="TEXT" id="prev_claim_packing" name="prev_claim_packing" CLASS="form-control" ]><?php echo $prev_claim_packing; ?></textarea>
                                                </td>
                                            </tr>
                                            </table>

                                        </div>
                                    </div>

                                    </form>
                                </div>

                            </div>	
                            <?php
                        }

                        function order_update() {

                            include('admin/connection.php');

                            $Return = odbc_autocommit($conn_db, FALSE);
                            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                $msg = "Form Already Submitted ";
                                message($msg);
                                return false;
                            endif;
                            $_SESSION['prevFormID'] = $_POST['user_from_id'];

                            $action = $_POST['action'];

                            if (isset($action) == true && $action == 'Update') {

                                $order_id = clean($_POST['order_id']);
                                //$cust_code_ID=clean($_POST['cust_code']);
                                //$cust_code= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_code"));
                                // $cust_name= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_name"));

                                $cust_po_date = clean($_POST['cust_po_date']);

                                $cust_po_no = clean($_POST['cust_po_no']);
                                $po_ref_no = clean(str_replace(" ", "",$_POST['po_ref_no']));
                                $order_receive_date = clean($_POST['order_receive_date']);
                                $cd_date = clean($_POST['cd_date']);
                                $pd_date = date('Y-m-d', strtotime(clean($_POST['pd_date'])));
                                if ($pd_date == '1970-01-01') {
                                    $pd_date = '';
                                }

                                //$cwd_date=clean($_POST['cwd_date']);
                                //$shop_order_no=clean($_POST['shop_order_no']);
                                //$work_status=clean($_POST['work_status']);
                                $PI_no = clean($_POST['PI_no']);
                                $agent_responsible = clean($_POST['agent_responsible']);

                                $confirm_status = clean($_POST['confirm_status']);
                                $sample_order_no = clean($_POST['sample_order_no']);

                                $im_status = clean($_POST['im_status']);

                                $order_type = clean($_POST['order_type']);
                                $Priority = clean($_POST['Priority']);
                                $cust_item_no = clean($_POST['cust_item_no']);

                                $apex_sales_part = clean($_POST['apex_sales_part']);

                                $old_apex_aritcle = clean($_POST['old_apex_aritcle']);
                                $last = clean($_POST['last']);
                                $upper_leather_1 = clean($_POST['upper_leather_1']);
                                $upper_leather_2 = clean($_POST['upper_leather_2']);
                                $upper_leather_3 = clean($_POST['upper_leather_3']);
                                $upper_leather_4 = clean($_POST['upper_leather_4']);
                                $upper_leather_5 = clean($_POST['upper_leather_5']);
                                $lining = clean($_POST['lining']);
                                $lining2 = clean($_POST['lining2']);
                                $socks = clean($_POST['socks']);
                                $outsole_article = clean($_POST['outsole_article']);
                                $pre_shop_order_ref = clean($_POST['pre_shop_order_ref']);
                                $totalqty = clean($_POST['total']);
                                $price = clean($_POST['price']);
                                $currency = clean($_POST['currency']);

                                $apex_code = clean($_POST['apex_code']);

                                $remarks = clean($_POST['remarks']);

                                $ord_season = clean($_POST['ord_season']);
                                $ord_season_year = clean($_POST['ord_season_year']);


                                $SOCKS_LABEL = clean($_POST['SOCKS_LABEL']);
                                $SHOE_BOX = clean($_POST['SHOE_BOX']);
                                $shoe_box_size=trim($_POST['shoe_box_size']);
                                $HANG_TAG = clean($_POST['HANG_TAG']);
                                $LEAFLET = clean($_POST['LEAFLET']);
                                $ANTIFURTO = clean($_POST['ANTIFURTO']);


                                $HANG_TAG_2 = clean($_POST['HANG_TAG_2']);
                                $LOGO = clean($_POST['LOGO']);
                                $PICTOGRAM_INFO = clean($_POST['PICTOGRAM_INFO']);
                                $OTHERS_INFO = clean($_POST['OTHERS_INFO']);
                                $TS_REMARKS = $_POST['TS_REMARKS'];

                                
                                
                                $stampa_upper1 = $_POST['stampa_upper1'];
                                $stampa_upper2 = $_POST['stampa_upper2'];
                                $stampa_upper3 = $_POST['stampa_upper3'];
                                $stampa_upper4 = $_POST['stampa_upper4'];
                                $stampa_upper5 = $_POST['stampa_upper5'];
                                $stampa_lining1 = $_POST['stampa_lining1'];
                                $stampa_lining2 = $_POST['stampa_lining2'];
                                $stampa_socks = $_POST['stampa_socks'];
                                $stampa_sole = $_POST['stampa_sole'];


                                $wrapping_paper=$_POST['wrapping_paper'];
                                $destination=$_POST['destination'];
                                $model_name = $_POST['model_name'];
                                $shop_order_type = $_POST['shop_order_type'];

                                //Invent Order Update
                                $order_creation_date = $_POST["order_creation_date"];
                               // $style_name = $_POST["style_name"];
                                $part_color = $_POST["part_color"];
                                $chd_date = $_POST["chd_date"];
                                $ehd_date = $_POST["ehd_date"];
                                $cdd = $_POST["cdd"];
                                $order_category = $_POST["order_category"];
                                $delivery_place = $_POST["delivery_place"];
                                $week_number = getWeeks($ehd_date, "friday");
                                $week_number_chd = getWeeks($chd_date, "friday");
                                $price_adjustment = $_POST["price_adjustment"];
                                $season = $_POST["season"];
                                $season_year = $_POST["season_year"];
                                $cbd_date = $_POST["cbd_date"];
                                $ib_remarks = $_POST["ib_remarks"];

                                //Invent Order Update ends
                            
                                $shoe_filler=$_POST['shoe_filler'];

                                $shipment_mode=$_POST['shipment_mode'];

                                $prev_claim_qc=$_POST["prev_claim_qc"];
                                $prev_claim_packing=$_POST["prev_claim_packing"];

                                $HANG_TAG_3 = clean($_POST['HANG_TAG_3']);
                                $ANTI_MOULD_STICKER = clean($_POST['ANTI_MOULD_STICKER']);

                                $ncd_effec_percent=$_POST["ncd_effec_percent"];
                                $adjusted_price=$_POST["adjusted_price"];
                                $minimum_price=$_POST["minimum_price"];
                                $pre_cost=$_POST["pre_cost"];

                                $price_change_remarks=$_POST["price_change_remarks"];




                                $user_id = clean($_SESSION["SESS_MEMBER_ID"]);
                                $update_date = date('Y-m-d H:i:s');
                                $site = $_POST["site"];

                                if (isset($_POST['update_status'])) {
                                    $update_status = clean($_POST['update_status']);
                                } else {
                                    $update_status = 0;
                                }

                                $pre_tdd_date = '';
                                $rd_date = clean($_POST['rd_date']);
                                $rd_sys_update = date('Y-m-d H:i:s');

                                $pre_tdd_date = ReturnFieldValue("tbl_order", "order_id=$order_id", "rd_date");
                                $tantetive_date = '';
                                if ($pre_tdd_date != $rd_date) {

                                    $tantetive_date.="
                                ,[rd_date]='$rd_date'
                                ,[rd_sys_update]='$rd_sys_update'
                        ";
                                }

                                $order_status = clean($_POST['order_status']);

                                $update_by = $user_id . "#" . date("Y-M-d h:i:s");

                                $sql = "UPDATE [tbl_order]
                                        SET
                                        [cust_po_date]='$cust_po_date'
                                        ,[cust_po_no]='$cust_po_no'
                                        ,[po_ref_no]='$po_ref_no'
                                        ,[order_receive_date]='$order_receive_date'
                                        ,[cd_date]='$cd_date'
                                        ,[PI_no]='$PI_no'
                                        ,[sample_order_no]='$sample_order_no'
                                        ,[agent_responsible]='$agent_responsible'
                                        ,[confirm_status]='$confirm_status'
                                        ,[im_status]='$im_status'
                                        ,[order_type]='$order_type'
                                        ,[Priority]='$Priority'
                                        ,[cust_item_no]='$cust_item_no'
                                        ,[apex_sales_part]='$apex_sales_part'
                                        ,[old_apex_aritcle]='$old_apex_aritcle'
                                        ,[last]='$last'
                                        ,[upper_leather_1]='$upper_leather_1'
                                        ,[upper_leather_2]='$upper_leather_2'
                                        ,[upper_leather_3]='$upper_leather_3'
                                        ,[upper_leather_4]='$upper_leather_4'
                                        ,[upper_leather_5]='$upper_leather_5'
                                        ,[lining]='$lining'
                                        ,[lining2]='$lining2'
                                        ,[socks]='$socks'
                                        ,[outsole_article]='$outsole_article'
                                        ,[pre_shop_order_ref]='$pre_shop_order_ref'
                                        ,[totalqty]= $totalqty
                                        ,[price]= $price
                                        ,[currency]='$currency'
                                        ,[remarks]='$remarks'
                                        ,[update_date]='$update_date'
                                        ,[update_status]=$update_status
                                        ,[order_status]=$order_status
                                        ,[ord_season]='$ord_season'
                                        ,[ord_season_year]=$ord_season_year
                                        ,[SOCKS_LABEL]='$SOCKS_LABEL'
                                        ,[SHOE_BOX]='$SHOE_BOX'
                                        ,[shoe_box_size]='$shoe_box_size'
                                        ,[HANG_TAG]='$HANG_TAG'
                                        ,[LEAFLET]='$LEAFLET'
                                        ,[ANTIFURTO]='$ANTIFURTO'
                                        ,[HANG_TAG_2]='$HANG_TAG_2'
                                        ,[PICTOGRAM_INFO]='$PICTOGRAM_INFO'
                                        ,[LOGO]='$LOGO'
                                        ,[OTHERS_INFO]='$OTHERS_INFO'
                                        ,[TS_REMARKS]='$TS_REMARKS'
                                        ,[update_by]='$update_by'
                                            ,[stampa_upper1]='$stampa_upper1'
                                            ,[stampa_upper2]='$stampa_upper2'
                                            ,[stampa_upper3]='$stampa_upper3'
                                            ,[stampa_upper4]='$stampa_upper4'
                                            ,[stampa_upper5]='$stampa_upper5'
                                            ,[stampa_lining1]='$stampa_lining1'
                                            ,[stampa_lining2]='$stampa_lining2'
                                            ,[stampa_socks]='$stampa_socks'
                                            ,[stampa_sole]='$stampa_sole'
                                            ,[wrapping_paper]='$wrapping_paper'
                                            ,[shoe_filler]='$shoe_filler'
                                            ,[shipment_mode]='$shipment_mode'
                                            ,[prev_claim_qc]='$prev_claim_qc'
                                            ,[prev_claim_packing]='$prev_claim_packing'
                                            ,[HANG_TAG_3]='$HANG_TAG_3'
                                            ,[ANTI_MOULD_STICKER]='$ANTI_MOULD_STICKER'
                                            ,[ncd_effec_percent]=$ncd_effec_percent
                                            ,[adjusted_price]=$adjusted_price
                                            ,[minimum_price]=$minimum_price
                                            ,[pre_cost]=$pre_cost
                                            ,[price_change_remarks]='$price_change_remarks'
                                            ,[destination]='$destination'
                                            ,[model_name]='$model_name'
                                            ,[shop_order_type]='$shop_order_type'
                                            ,[order_creation_date] = '$order_creation_date'
                                           -- ,[style_name] = '$style_name'
                                            ,[part_color] = '$part_color'
                                            ,[chd_date] = '$chd_date'
                                            ,[ehd_date] = '$ehd_date'
                                            ,[cdd] = '$cdd'
                                            ,[order_category] = '$order_category'
                                            ,[delivery_place] = '$delivery_place'
                                            ,[week_number] = '$week_number'
                                            ,[week_number_chd] = '$week_number_chd'
                                            ,[price_adjustment] = '$price_adjustment'
                                            ,[season] = '$season'
                                            ,[season_year] = '$season_year'
                                            ,[cbd_date] = '$cbd_date'
                                            ,[ib_remarks]='$ib_remarks'
                                            ,[site] = '$site'

                                        ";

                                $sql.=$tantetive_date;
                                $sql.="WHERE [order_id]='$order_id'";
                                //echo $sql;
                                odbc_exec($conn_db, $sql);



                                /* update Group No- SKB 11 Sept 2025 */

                                $sampleGroup = "Select * from  tbl_sample_info where sample_order_id='$sample_order_id'";
                                $Gresult=odbc_exec($conn_db,$sampleGroup);
                                while(odbc_fetch_row($Gresult)){
                                    $sample_group = odbc_result($Gresult,"group_no");

                                    if($sample_group == $group_no){
                                        $updateSql = "Update tbl_sample_info set group_no='$group_no' where sample_order_id='$sample_order_id'";
                                    //  echo $updateSql;

                                    odbc_exec($conn_db,$updateSql);
                                    }
                                }

                                /* update Group No Ends */



                                /* Start insert into tbl_order_history */

        /**
                     * Packing Assortment Image Process
                     * Start
                     */
                    if (isset($_FILES["assort_img"])) {
                        $dir_dest = "Packing_assortment";
                        $handle = new Upload($_FILES['assort_img']);
                        $assort_name = $order_id . "_assort_" . uniqid();
                        if ($handle->uploaded) {

                            $handle->image_resize = true;
                            $handle->image_ratio_y = true;
                            $handle->image_x = 1350;
                            $handle->file_new_name_body = $assort_name;
                            $EXT = $handle->file_src_name_ext;

                            $handle->Process($dir_dest);

                            // we check if everything went OK
                            if ($handle->processed) {
                                $path = "Packing_assortment/" . $assort_name . "." . $EXT;
                                $query = " UPDATE tbl_order "
                                        . " SET pack_assort='$path'"
                                        . " WHERE order_id=$order_id";
                                odbc_exec($conn_db, $query);
                            }
                        }
                    }

                    /**
                     * Packing Assortment Image Process
                     * End
                     */
        
                        /** Update history **/
                              
                              order_history($order_id);

                                /* End insert into tbl_order_history */

                                /**
                                 * Size Update
                                 *
                                 * */
                                $size_region = clean($_POST["size_region"]);
								$size23 = clean($_POST["qty23"]);
                                $size24 = clean($_POST["qty24"]);
                                $size25 = clean($_POST["qty25"]);
                                $size26 = clean($_POST["qty26"]);
								$size27 = clean($_POST["qty27"]);
                                $size28 = clean($_POST["qty28"]);

                                $size29 = clean($_POST["qty29"]);
                                $size30 = clean($_POST["qty30"]);

                                $size31 = clean($_POST["qty31"]);
                                $size32 = clean($_POST["qty32"]);
                                $size33 = clean($_POST["qty33"]);
                                $size34 = clean($_POST["qty34"]);
                                $size35 = clean($_POST["qty35"]);
                                $size36 = clean($_POST["qty36"]);
                                $size37 = clean($_POST["qty37"]);
                                $size38 = clean($_POST["qty38"]);
                                $size39 = clean($_POST["qty39"]);
                                $size40 = clean($_POST["qty40"]);
                                $size41 = clean($_POST["qty41"]);
                                $size42 = clean($_POST["qty42"]);
                                $size43 = clean($_POST["qty43"]);
                                $size44 = clean($_POST["qty44"]);
                                $size45 = clean($_POST["qty45"]);
                                $size46 = clean($_POST["qty46"]);
                                $size47 = clean($_POST["qty47"]);
                                $size48 = clean($_POST["qty48"]);
                             //   $width =  clean($_POST["width"]);
                                $query = "UPDATE tbl_order_quantity SET 	price=$price,size23=$size23,size24=$size24,size25=$size25,size26=$size26,size27=$size27,size28=$size28,size29=$size29,size30=$size30, size31=$size31, size32=$size32, size33=$size33, size34=$size34, size35=$size35, size36=$size36, size37=$size37, size38=$size38, size39=$size39, size40=$size40, size41=$size41, size42=$size42, size43=$size43, size44=$size44, size45=$size45, size46=$size46, size47=$size47, size48=$size48, totalqty=$totalqty, size_region='$size_region' WHERE order_id=$order_id";

                                odbc_exec($conn_db, $query);


                                $size_region = clean($_POST["size_region"]);
                                $size24 = clean($_POST["pcb24"]);
                                $size25 = clean($_POST["pcb25"]);
                                $size26 = clean($_POST["pcb26"]);
                                $size27 = clean($_POST["pcb27"]);
                                $size28 = clean($_POST["pcb28"]);
                                $size29 = clean($_POST["pcb29"]);
                                $size30 = clean($_POST["pcb30"]);
                                $size31 = clean($_POST["pcb31"]);
                                $size32 = clean($_POST["pcb32"]);
                                $size33 = clean($_POST["pcb33"]);
                                $size34 = clean($_POST["pcb34"]);
                                $size35 = clean($_POST["pcb35"]);
                                $size36 = clean($_POST["pcb36"]);
                                $size37 = clean($_POST["pcb37"]);
                                $size38 = clean($_POST["pcb38"]);
                                $size39 = clean($_POST["pcb39"]);
                                $size40 = clean($_POST["pcb40"]);
                                $size41 = clean($_POST["pcb41"]);
                                $size42 = clean($_POST["pcb42"]);
                                $size43 = clean($_POST["pcb43"]);
                                $size44 = clean($_POST["pcb44"]);
                                $size45 = clean($_POST["pcb45"]);
                                $size46 = clean($_POST["pcb46"]);
                                $size47 = clean($_POST["pcb47"]);
                                $size48 = clean($_POST["pcb48"]);
                               

                                $query_pcb = "UPDATE tbl_order_pcb_quantity SET price=$price,size24=$size24,size25=$size25,size26=$size26,size27=$size27,size28=$size28,size29=$size29,size30=$size30, size31=$size31, size32=$size32, size33=$size33, size34=$size34, size35=$size35, size36=$size36, size37=$size37, size38=$size38, size39=$size39, size40=$size40, size41=$size41, size42=$size42, size43=$size43, size44=$size44, size45=$size45, size46=$size46, size47=$size47, size48=$size48, totalqty=$totalqty, size_region='$size_region' WHERE order_id=$order_id";

                                odbc_exec($conn_db, $query_pcb);

                                
                                $size_region = clean($_POST["size_region"]);
                                $size24 = clean($_POST["ue24"]);
                                $size25 = clean($_POST["ue25"]);
                                $size26 = clean($_POST["ue26"]);
                                $size27 = clean($_POST["ue27"]);
                                $size28 = clean($_POST["ue28"]);
                                $size29 = clean($_POST["ue29"]);
                                $size30 = clean($_POST["ue30"]);
                                $size31 = clean($_POST["ue31"]);
                                $size32 = clean($_POST["ue32"]);
                                $size33 = clean($_POST["ue33"]);
                                $size34 = clean($_POST["ue34"]);
                                $size35 = clean($_POST["ue35"]);
                                $size36 = clean($_POST["ue36"]);
                                $size37 = clean($_POST["ue37"]);
                                $size38 = clean($_POST["ue38"]);
                                $size39 = clean($_POST["ue39"]);
                                $size40 = clean($_POST["ue40"]);
                                $size41 = clean($_POST["ue41"]);
                                $size42 = clean($_POST["ue42"]);
                                $size43 = clean($_POST["ue43"]);
                                $size44 = clean($_POST["ue44"]);
                                $size45 = clean($_POST["ue45"]);
                                $size46 = clean($_POST["ue46"]);
                                $size47 = clean($_POST["ue47"]);
                                $size48 = clean($_POST["ue48"]);
                               

                                $query_ue = "UPDATE tbl_order_ue_quantity SET 	price=$price,size24=$size24,size25=$size25,size26=$size26,size27=$size27,size28=$size28,size29=$size29,size30=$size30, size31=$size31, size32=$size32, size33=$size33, size34=$size34, size35=$size35, size36=$size36, size37=$size37, size38=$size38, size39=$size39, size40=$size40, size41=$size41, size42=$size42, size43=$size43, size44=$size44, size45=$size45, size46=$size46, size47=$size47, size48=$size48, totalqty=$totalqty, size_region='$size_region' WHERE order_id=$order_id";

                                odbc_exec($conn_db, $query_ue);


                                /**
                                 * 
                                 * @var Add / Remove Attach File START
                                 * 
                                 */
                                /**
                                 * 
                                 * @var Status Change for remove
                                 * 
                                 */
                                if (isset($_POST['checkbox'])) {

                                    $valueArr = array();
                                    $values = "";

                                    foreach ($_POST['checkbox'] as $checkboxpo) {
                                        $id = $checkboxpo;
                                        // echo $file_path= ReturnFieldValue("tbl_ref_file_path","sl=$id","file_path");
                                        //unlink($file_path);
                                        $valueArr[] = $id;
                                    }

                                    $values .= implode(',', $valueArr);
                                    $sql = "UPDATE tbl_ref_file_path SET status=0 where order_id=$order_id and sl not in($values)";
                                } else {
                                    $sql = "UPDATE tbl_ref_file_path SET status=0 where order_id=$order_id";
                                }
                                odbc_exec($conn_db, $sql);

                                // start Purchase ORDER
                                if (isset($_FILES['Upload_File_OP'])) {
                                    for ($i = 0; $i < count($_FILES['Upload_File_OP']['name']); $i++) {
                                        $name = $_FILES['Upload_File_OP']['name'][$i];
                                        echo $name;
                                        if (strlen($name) > 0) {
                                            list($txt, $ext) = explode(".", $name);

                                            $ext = explode('.', basename($_FILES['Upload_File_OP']['name'][$i]));
                                            $target_path = "uploads/";
                                            $file_name_new = $order_id . uniqid('_PO_') . "." . $ext[count($ext) - 1];
                                            $target_path = $target_path . $file_name_new;

                                            if (move_uploaded_file($_FILES['Upload_File_OP']['tmp_name'][$i], $target_path)) {

                                                $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
						           ,[field_name]
								   ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'PO'
						           ,'$file_name_new'
						           ,'$target_path')";

                                                odbc_exec($conn_db, $query);
                                            }
                                        }
                                    }
                                }
                                //start Techincal Sheet

                                if (isset($_FILES['Upload_File_TS'])) {
                                    for ($i = 0; $i < count($_FILES['Upload_File_TS']['name']); $i++) {
                                        $name = $_FILES['Upload_File_TS']['name'][$i];
                                        if (strlen($name) > 0) {
                                            list($txt, $ext) = explode(".", $name);

                                            $ext = explode('.', basename($_FILES['Upload_File_TS']['name'][$i]));
                                            $target_path = "uploads/";
                                            $file_name_new = $order_id . uniqid('_TS_') . "." . $ext[count($ext) - 1];
                                            $target_path = $target_path . $file_name_new;

                                            if (move_uploaded_file($_FILES['Upload_File_TS']['tmp_name'][$i], $target_path)) {

                                                $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'TS'
						           ,'$file_name_new'
						           ,'$target_path')";

                                                odbc_exec($conn_db, $query);
                                            }
                                        }
                                    }
                                }
                                // Packing Assortment

                                if (isset($_FILES['Upload_File_PA'])) {
                                    for ($i = 0; $i < count($_FILES['Upload_File_PA']['name']); $i++) {
                                        $name = $_FILES['Upload_File_PA']['name'][$i];
                                        if (strlen($name) > 0) {
                                            list($txt, $ext) = explode(".", $name);

                                            $ext = explode('.', basename($_FILES['Upload_File_PA']['name'][$i]));
                                            $target_path = "uploads/";
                                            $file_name_new = $order_id . uniqid('_PA_') . "." . $ext[count($ext) - 1];
                                            $target_path = $target_path . $file_name_new;

                                            if (move_uploaded_file($_FILES['Upload_File_PA']['tmp_name'][$i], $target_path)) {

                                                $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'PA'
						           ,'$file_name_new'
						           ,'$target_path')";

                                                odbc_exec($conn_db, $query);
                                            }
                                        }
                                    }
                                }
                                // Customer Information



                                if (isset($_FILES['Upload_File_CI'])) {
                                    for ($i = 0; $i < count($_FILES['Upload_File_CI']['name']); $i++) {
                                        $name = $_FILES['Upload_File_CI']['name'][$i];
                                        if (strlen($name) > 0) {
                                            list($txt, $ext) = explode(".", $name);

                                            $ext = explode('.', basename($_FILES['Upload_File_CI']['name'][$i]));
                                            $target_path = "uploads/";
                                            $file_name_new = $order_id . uniqid('_CI_') . "." . $ext[count($ext) - 1];
                                            $target_path = $target_path . $file_name_new;

                                            if (move_uploaded_file($_FILES['Upload_File_CI']['tmp_name'][$i], $target_path)) {

                                                $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'CI'
						           ,'$file_name_new'
						           ,'$target_path')";

                                                odbc_exec($conn_db, $query);
                                            }
                                        }
                                    }
                                }

                                // Others File

                                if (isset($_FILES['Upload_File_other'])) {
                                    for ($i = 0; $i < count($_FILES['Upload_File_other']['name']); $i++) {
                                        $name = $_FILES['Upload_File_other']['name'][$i];
                                        if (strlen($name) > 0) {
                                            list($txt, $ext) = explode(".", $name);

                                            $ext = explode('.', basename($_FILES['Upload_File_other']['name'][$i]));
                                            $target_path = "uploads/";
                                            $file_name_new = $order_id . uniqid('_Others_') . "." . $ext[count($ext) - 1];
                                            $target_path = $target_path . $file_name_new;

                                            if (move_uploaded_file($_FILES['Upload_File_other']['tmp_name'][$i], $target_path)) {

                                                $query = "INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Others'
						           ,'$file_name_new'
						           ,'$target_path')";

                                                odbc_exec($conn_db, $query);
                                            }
                                        }
                                    }
                                }


                                /**
                                 * 
                                 * @var Add / Remove Attach File END
                                 * 
                                 */
                                /*                                 * *****
                                 * Packing Assortment
                                 * * */

                                $query = "DELETE tbl_packing_assortment WHERE order_id=$order_id";
                                odbc_exec($conn_db, $query);

                                foreach ($_POST['pair_qty'] as $i => $pair_qty) {
                                    //echo $i;

                                    $ass_code = clean($_POST['ass_code'][$i]);
                                    $ass_seq = clean($_POST['ass_seq'][$i]);
                                    if($ass_seq=="")
                                        $ass_seq=0;
                                    
                                    $pair_per_carton = clean($_POST["pair_per_carton"][$i]);
                                    $carton_qty = clean($_POST["carton_qty"][$i]);
                                    $pair_qty = clean($_POST["pair_qty"][$i]);

                                    $qty_pa23 = clean($_POST["qty_pa23"][$i]);
									$qty_pa24 = clean($_POST["qty_pa24"][$i]);
									
                                    $qty_pa25 = clean($_POST["qty_pa25"][$i]);
									$qty_pa26 = clean($_POST["qty_pa26"][$i]);
									$qty_pa27 = clean($_POST["qty_pa27"][$i]);
									$qty_pa28 = clean($_POST["qty_pa28"][$i]);

                                    $qty_pa29 = clean($_POST["qty_pa29"][$i]);
                                    $qty_pa30 = clean($_POST["qty_pa30"][$i]);

                                    $qty_pa31 = clean($_POST["qty_pa31"][$i]);
                                    $qty_pa32 = clean($_POST["qty_pa32"][$i]);
                                    $qty_pa33 = clean($_POST["qty_pa33"][$i]);
                                    $qty_pa34 = clean($_POST["qty_pa34"][$i]);
                                    $qty_pa35 = clean($_POST["qty_pa35"][$i]);
                                    $qty_pa36 = clean($_POST["qty_pa36"][$i]);
                                    $qty_pa37 = clean($_POST["qty_pa37"][$i]);
                                    $qty_pa38 = clean($_POST["qty_pa38"][$i]);
                                    $qty_pa39 = clean($_POST["qty_pa39"][$i]);
                                    $qty_pa40 = clean($_POST["qty_pa40"][$i]);
                                    $qty_pa41 = clean($_POST["qty_pa41"][$i]);
                                    $qty_pa42 = clean($_POST["qty_pa42"][$i]);
                                    $qty_pa43 = clean($_POST["qty_pa43"][$i]);
                                    $qty_pa44 = clean($_POST["qty_pa44"][$i]);
                                    $qty_pa45 = clean($_POST["qty_pa45"][$i]);
                                    $qty_pa46 = clean($_POST["qty_pa46"][$i]);
                                    $qty_pa47 = clean($_POST["qty_pa47"][$i]);
                                    $qty_pa48 = clean($_POST["qty_pa48"][$i]);

                                    if ($pair_qty!='0') {
                                        $query = "INSERT INTO tbl_packing_assortment (order_id, ass_code, ass_seq,pair_per_carton, carton_qty, pair_qty,qty_pa23,qty_pa24,qty_pa25,qty_pa26,qty_pa27,qty_pa28,qty_pa29, qty_pa30, qty_pa31, qty_pa32, qty_pa33, qty_pa34, qty_pa35, qty_pa36, qty_pa37, qty_pa38, qty_pa39, qty_pa40, qty_pa41, qty_pa42, qty_pa43, qty_pa44, qty_pa45, qty_pa46, qty_pa47, qty_pa48, totalQty) 
													VALUES($order_id, '$ass_code', $ass_seq, $pair_per_carton,  $carton_qty, $pair_qty,$qty_pa23,$qty_pa24,$qty_pa25,$qty_pa26,$qty_pa27,$qty_pa28,$qty_pa29, $qty_pa30, $qty_pa31, $qty_pa32, $qty_pa33, $qty_pa34, $qty_pa35, $qty_pa36, $qty_pa37, $qty_pa38, $qty_pa39, $qty_pa40, $qty_pa41, $qty_pa42, $qty_pa43, $qty_pa44, $qty_pa45, $qty_pa46, $qty_pa47, $qty_pa48,$pair_qty )";

                                        odbc_exec($conn_db, $query);
                                    }
                                }

                                if (!odbc_error()) {
                                    odbc_commit($conn_db);
                                    echo '<script language="javascript">alert("Order ' . $order_id . ' Update Successfully");	</script>';
                                } else {
                                    odbc_rollback($conn_db);
                                    echo '<script language="javascript">alert("Operation Fail");	</script>';
                                }
                                odbc_close($conn_db);
                            } // update
                        }

// function order_submit
///************************ Order Release


                        function im_order_release() {
                            $user_id = $_SESSION['SESS_MEMBER_ID'];
                            ?>

                            <div class="sidebar">

                                <form method="POST" action="home_ib.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_order_release" id="im_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

                                    <ul>

                                        <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>

                                        <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>

                                        <button type="submit" id="im_release" value="Save">
                                            <li><a><img alt="" src="images/datatransfer.png" title="Release"></a></li>
                                        </button>
                                        <li>
                                            <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                        </li>
                                    </ul>

                            </div>

                            <div class="main-area">


                                <div class="table-content">

                                    <div class="headerbar">
                                        <div style="padding:1px;">
                                            <h4>IM Order Transfer Form</h4>
                                        </div>
                                    </div>		

                                    <input type="hidden" name="sql" value="im_order_release_submit">

                                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                                    <div class="container-fluid">
                                        <div class="row-fluid">
                                            <div class="span2">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <h5>Select Order ID</h5>
                                                    </div>

                                                    <div class="padded">
                                                    <input type="text" id="ord_id"  name="order_id" class="input-medium" required>				
                                                      <!--
                                                        <select id="ord_id" name="order_id" class="input-medium">
                                                            <option>

                                                            </option>
                                                            <?php
                                                            /*include('admin/connection.php');


                                                            if ($_SESSION['SESS_PREVELIGE'] == "admin" or $_SESSION['SESS_PREVELIGE'] == "IM Admin") {

                                                                $sql = "SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code order by a.order_id";
                                                            } else {
                                                                // change by abid 
                                                                // 14/01/2016

                                                                $sql = "SELECT a.* FROM tbl_order a left join tbl_customer_access b on a.cust_code=b.cust_code WHERE b.user_id='$user_id' order by a.order_id";
                                                            }

                                                            $rs = odbc_exec($conn_db, $sql);
                                                            if (!$rs) {
                                                                exit("Error in SQL" . $rs);
                                                            }

                                                            while (odbc_fetch_row($rs)) {
                                                                $order_id = odbc_result($rs, "order_id");

                                                                echo '<option value="' . $order_id . '">' . $order_id . '</option>';
                                                            }*/
                                                            ?>

                                                        </select>	
                                                        -->
                                                    </div>
                                                </div>

                                            </div><!--div span3-->

                                            <div class="span10" id="order_details">
                                                <div class="widget">
                                                    <div class="widget-title">
                                                        <h5>Order Details</h5>
                                                    </div>

                                                    <div class="padded">
                                                        <div id="result" class="results table-responsive">
                                                        </div>

                                                    </div>
                                                </div>


                                            </div><!--span9-->
                                        </div><!-- div row fluid-->
                                    </div>





                                    <?php
                                }

                                function im_order_release_submit() {


                                    include('admin/connection.php');
                                    $order_id = clean($_POST['order_id']);

                                    $Return = odbc_autocommit($conn_db, FALSE);


                                    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                        $msg = "Form Already Submitted ";
                                        message($msg);
                                        return false;
                                    endif;
                                    $_SESSION['prevFormID'] = $_POST['user_from_id'];



                                    $im_status = ReturnFieldValue("tbl_order", "order_id=$order_id", "im_status");
                                    if ($im_status == "PLANNED") {
                                        $im_status_new = "RELEASED";
										$op_id = 11;
                                    } else {
                                        $im_status_new = "RELEASED APPEND";
										$op_id = 12;
                                    }


                                    $cd_date = ReturnFieldValue("tbl_order", "order_id=$order_id", "cd_date");
                                    if ($cd_date == "" or $cd_date == "1970-01-01 00:00:00" or $cd_date == "1900-01-01 00:00:00") {
                                        $msg = "Please check CUSTOMER DELIVERY DATE.";
                                        message($msg);
                                        return false;
                                    }


                                    // Update IM Status

                                    $sql = "UPDATE tbl_order SET im_status='$im_status_new' WHERE order_id=$order_id";
                                    odbc_exec($conn_db, $sql);
									
									 //order status update for spec status

                                    
                                    $operation= 'ORDER '.$im_status_new;
                                    order_status_update($order_id,$op_id,$operation,$conn_db);




                                    if (SeekRecord("tbl_released_order_om", "order_id=$order_id") == true) {
                                        $sql_del = "DELETE FROM  tbl_released_order_History WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql_del);

                                        $sql = "INSERT INTO tbl_released_order_History SELECT * FROM tbl_released_order_om WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql);

                                        $sql_del = "DELETE FROM  tbl_released_order_om WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql_del);

                                        $sql_del = "DELETE FROM  tbl_released_order_quantity_om_history WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql_del);

                                        $sql = "INSERT INTO tbl_released_order_quantity_om_history SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql);

                                        $sql_del = "DELETE FROM  tbl_released_order_quantity_om WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql_del);

                                        /* attachment */

                                        $sql_del = "DELETE FROM  [tbl_ref_file_path_released_History] WHERE order_id =$order_id";
                                        odbc_exec($conn_db, $sql_del);


                                        $sql = "INSERT INTO [tbl_ref_file_path_released_History] SELECT * FROM tbl_ref_file_path_released WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql);


                                        $sql_del = "DELETE FROM  tbl_ref_file_path_released WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql_del);


                                        /* END attachment */


                                        $sql_del = "DELETE FROM  tbl_packing_assortment_om WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql_del);
                                    } else {

                                        $sql = "INSERT INTO tbl_released_order_History SELECT * FROM tbl_order WHERE order_id=$order_id";
                                        odbc_exec($conn_db, $sql);
                                    }


                                    // Insert Data For OM in 3 table

                                    $sql = "INSERT INTO tbl_released_order_om SELECT * FROM tbl_order WHERE order_id=$order_id";
                                    odbc_exec($conn_db, $sql);



                                    $sql = "INSERT INTO tbl_released_order_quantity_om SELECT * FROM tbl_order_quantity WHERE order_id=$order_id";
                                    odbc_exec($conn_db, $sql);


                                    $sql = "INSERT INTO tbl_packing_assortment_om SELECT * FROM tbl_packing_assortment WHERE order_id=$order_id";
                                    odbc_exec($conn_db, $sql);


                                    $sql = "INSERT INTO [tbl_ref_file_path_released] SELECT * FROM tbl_ref_file_path WHERE order_id=$order_id";
                                    odbc_exec($conn_db, $sql);

                                    // Email Processing .....	
                                  //  for_email($order_id);
									
								//	for_email_ib($order_id);

                                    if (!odbc_error()) {
                                        odbc_commit($conn_db);



                                        //	echo '<script language="javascript">alert("Order '.$order_id.' '. $im_status_new .'Successfully");	</script>';
                                    } else {
                                        odbc_rollback($conn_db);
                                        echo '<script language="javascript">alert("Operation Fail");	</script>';
                                    }
                                    odbc_close($conn_db);
                                }
                                ?>

                                <?php

                                /**
                                  Release Mail
                                 */
                                function for_email($order_id) {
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
                                  //  include('function_phpEmailOrder.php');
                                    $sql = "SELECT[sl]
                                            ,[user_id]
                                            ,[user_name]
                                            ,[user_pass]
                                            ,[user_email]
                                            ,[user_level]
                                            ,[user_area]
                                        FROM [tbl_user]
                                        WHERE user_area in('OM','MRP Admin','MRP User')
                                        AND user_email is not null and user_email !=''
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
                            //     $cc = "sajeeb.kumar@apexfootwearltd.com";

                                    $to = $_SESSION['SESS_EMAIL'];
                              
                                    $to_name = $_SESSION['SESS_NAME'];
								
                                    $im_status = ReturnFieldValue("tbl_order", "order_id=$order_id", "im_status");
                                    $cust_name = ReturnFieldValue("tbl_order", "order_id=$order_id", "cust_name"); 

                                    $change_no = 0;
                                    $table_data = '';
                                    if($cust_name=="DESIPRO PTE LTD"){
                                        $email_message = 'Dear OM/MRP Team,<br/><br/>
                                        User ' . $to_name . ' just <strong>' . $im_status . '</strong> Shop Order with order ID <strong>' . $order_id . '</strong> for Customer <strong>' . $cust_name .'</strong>.<br/>';
                                        }
                                    else{
                                        $email_message = 'Dear OM/MRP Team,<br/><br/>
                                        User ' . $to_name . ' just <strong>' . $im_status . '</strong> order ID <strong>' . $order_id . '</strong>.<br/>';
                                        }

                                   // $email_message = 'Dear OM/MRP Team,<br/><br/>
//User ' . $to_name . ' just <strong>' . $im_status . '</strong> order ID <strong>' . $order_id . '</strong>.<br/>';



                                    if ($im_status == 'RELEASED APPEND') {


                                        $query1 = "SELECT * FROM [tbl_released_order_om] WHERE order_id=$order_id";

                                        $rs = odbc_exec($conn_db, $query1);
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }

                                        while (odbc_fetch_row($rs)) {
                                            $cust_code_om = odbc_result($rs, "cust_code");
                                            $cust_name_om = odbc_result($rs, "cust_name");
                                            $cust_po_no_om = odbc_result($rs, "cust_po_no");
                                            $po_ref_no_om = odbc_result($rs, "po_ref_no");
                                            $order_receive_date_om = odbc_result($rs, "order_receive_date");
                                            $pwd_date_om = odbc_result($rs, "cd_date");
                                            $fd_date_om = odbc_result($rs, "pd_date");
                                            $cwd_date_om = odbc_result($rs, "cwd_date");
                                            $shop_order_no_om = odbc_result($rs, "shop_order_no");
                                            $work_status_om = odbc_result($rs, "work_status");
                                            $confirm_status_om = odbc_result($rs, "confirm_status");
                                            $im_status_om = odbc_result($rs, "im_status");
                                            $PI_no_om = odbc_result($rs, "PI_no");
                                            $agent_responsible_om = odbc_result($rs, "agent_responsible");
                                            $order_type_om = odbc_result($rs, "order_type");
                                            $Priority_om = mb_strtoupper(odbc_result($rs, "Priority"));
                                            $cust_item_no_om = odbc_result($rs, "cust_item_no");
                                            $apex_sales_part_om = odbc_result($rs, "apex_sales_part");
                                            $old_apex_aritcle_om = odbc_result($rs, "old_apex_aritcle");
                                            $last_om = odbc_result($rs, "last");
                                            $upper_leather_1_om = odbc_result($rs, "upper_leather_1");
                                            $upper_leather_2_om = odbc_result($rs, "upper_leather_2");
                                            $upper_leather_3_om = odbc_result($rs, "upper_leather_3");
                                            $upper_leather_4_om = odbc_result($rs, "upper_leather_4");
                                            $upper_leather_5_om = odbc_result($rs, "upper_leather_5");
                                            $lining_om = odbc_result($rs, "lining");
                                            $lining2_om = odbc_result($rs, "lining2");
                                            $outsole_article_om = odbc_result($rs, "outsole_article");
                                            $socks_om = odbc_result($rs, "socks");
                                            $pre_shop_order_ref_om = odbc_result($rs, "pre_shop_order_ref");
                                            $currency_om = odbc_result($rs, "currency");
                                            $apex_code_om = odbc_result($rs, "apex_code");
                                            $remarks_om = odbc_result($rs, "remarks");
                                            $totalqty_om = odbc_result($rs, "totalqty");
                                            $price_om = odbc_result($rs, "price");
                                            $order_status_om = odbc_result($rs, "order_status");

                                            $sample_order_no = odbc_result($rs, "sample_order_no");
                                            $cust_po_date = odbc_result($rs, "cust_po_date");
                                            $ord_season = odbc_result($rs, "ord_season");
                                            $ord_season_year = odbc_result($rs, "ord_season_year");


                                            $SOCKS_LABEL = odbc_result($rs, "SOCKS_LABEL");
                                            $SHOE_BOX = odbc_result($rs, "SHOE_BOX");
                                            $shoe_box_size = odbc_result($rs, "shoe_box_size");

                                            $HANG_TAG = odbc_result($rs, "HANG_TAG");
                                            $LEAFLET = odbc_result($rs, "LEAFLET");
                                            $ANTIFURTO = odbc_result($rs, "ANTIFURTO");

                                            $rda_date=odbc_result($rs, "rda_date");
                                            
                                             
										$stampa_upper1 = odbc_result($rs, "stampa_upper1");
										$stampa_upper2 = odbc_result($rs, "stampa_upper2");
										$stampa_upper3 = odbc_result($rs, "stampa_upper3");
										$stampa_upper4 = odbc_result($rs, "stampa_upper4");
										$stampa_upper5 = odbc_result($rs, "stampa_upper5");
										$stampa_lining1 = odbc_result($rs, "stampa_lining1");
										$stampa_lining2 = odbc_result($rs, "stampa_lining2");
										$stampa_socks = odbc_result($rs, "stampa_socks");
										$stampa_sole = odbc_result($rs, "stampa_sole");
                
                
                                        $wrapping_paper = odbc_result($rs, "wrapping_paper");
                                        $destination = odbc_result($rs, "destination");
                                        $model_name = odbc_result($rs, "model_name");
                                        $shop_order_type = odbc_result($rs,"shop_order_type");
                                        $order_creation_date = odbc_result($rs,"order_creation_date");
                                       // $style_name_om = odbc_result($rs,"style_name");
                                        $part_color_om = odbc_result($rs,"part_color");
                                        $chd_date_om = odbc_result($rs,"chd_date");
                                        $ehd_date_om = odbc_result($rs,"ehd_date");
                                        $cdd = odbc_result($rs,"cdd");
                                        $order_category = odbc_result($rs,"order_category");
                                        $delivery_place = odbc_result($rs,"delivery_place");
                                        $week_number = odbc_result($rs,"week_number");
                                        $week_number_chd = odbc_result($rs,"week_number_chd");
                                        $price_adjustment = odbc_result($rs,"price_adjustment");
                                        $season = odbc_result($rs,"season");
                                        $season_year = odbc_result($rs,"season_year");
                                        $cbd_date = odbc_result($rs,"cbd_date");
                                        $ib_remarks = odbc_result($rs,"ib_remarks");
                                        
                                        $shoe_filler = odbc_result($rs, "shoe_filler");

                                        $shipment_mode=odbc_result($rs,"shipment_mode");

                                        $pack_assort = odbc_result($rs, "pack_assort");

                                        $prev_claim_qc=odbc_result($rs, "prev_claim_qc");
                                        $prev_claim_packing=odbc_result($rs, "prev_claim_packing");


                                        $HANG_TAG_3=odbc_result($rs, "HANG_TAG_3");
                                        $ANTI_MOULD_STICKER=odbc_result($rs, "ANTI_MOULD_STICKER");
                                        $ncd_effec_percent=odbc_result($rs, "ncd_effec_percent");
                                        $adjusted_price=odbc_result($rs, "adjusted_price");
                                        $minimum_price=odbc_result($rs, "minimum_price");
                                        $pre_cost=odbc_result($rs, "pre_cost");
                                        $price_change_remarks=odbc_result($rs,"price_change_remarks");




                                        }


                                        /*
                                          Get Data From History table for compare
                                         */

                                        $query1 = "SELECT * FROM tbl_released_order_History WHERE order_id=$order_id";

                                        $rs = odbc_exec($conn_db, $query1);
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }

                                        while (odbc_fetch_row($rs)) {
                                            $cust_code_h = odbc_result($rs, "cust_code");
                                            $cust_name_h = odbc_result($rs, "cust_name");
                                            $cust_po_no_h = odbc_result($rs, "cust_po_no");
                                            $po_ref_no_h = odbc_result($rs, "po_ref_no");
                                            $order_receive_date_h = odbc_result($rs, "order_receive_date");
                                            $pwd_date_h = odbc_result($rs, "cd_date");
                                            $fd_date_h = odbc_result($rs, "pd_date");
                                            $cwd_date_h = odbc_result($rs, "cwd_date");
                                            $shop_order_no_h = odbc_result($rs, "shop_order_no");
                                            $work_status_h = odbc_result($rs, "work_status");
                                            $confirm_status_h = odbc_result($rs, "confirm_status");
                                            $im_status_h = odbc_result($rs, "im_status");
                                            $PI_no_h = odbc_result($rs, "PI_no");
                                            $agent_responsible_h = odbc_result($rs, "agent_responsible");

                                            $order_type_h = odbc_result($rs, "order_type");
                                            $Priority_h = mb_strtoupper(odbc_result($rs, "Priority"));
                                            $cust_item_no_h = odbc_result($rs, "cust_item_no");
                                            $apex_sales_part_h = odbc_result($rs, "apex_sales_part");
                                            $old_apex_aritcle_h = odbc_result($rs, "old_apex_aritcle");
                                            $last_h = odbc_result($rs, "last");
                                            $upper_leather_1_h = odbc_result($rs, "upper_leather_1");
                                            $upper_leather_2_h = odbc_result($rs, "upper_leather_2");
                                            $upper_leather_3_h = odbc_result($rs, "upper_leather_3");
                                            $upper_leather_4_h = odbc_result($rs, "upper_leather_4");
                                            $upper_leather_5_h = odbc_result($rs, "upper_leather_5");
                                            $lining_h = odbc_result($rs, "lining");
                                            $lining2_h = odbc_result($rs, "lining2");
                                            $outsole_article_h = odbc_result($rs, "outsole_article");
                                            $socks_h = odbc_result($rs, "socks");
                                            $pre_shop_order_ref_h = odbc_result($rs, "pre_shop_order_ref");
                                            $currency_h = odbc_result($rs, "currency");
                                            $apex_code_h = odbc_result($rs, "apex_code");
                                            $remarks_h = odbc_result($rs, "remarks");
                                            $totalqty_h = odbc_result($rs, "totalqty");
                                            $price_h = odbc_result($rs, "price");

                                            $order_status_h = odbc_result($rs, "order_status");


                                            $sample_order_no_h = odbc_result($rs, "sample_order_no");
                                            $cust_po_date_h = odbc_result($rs, "cust_po_date");
                                            $ord_season_h = odbc_result($rs, "ord_season");
                                            $ord_season_year_h = odbc_result($rs, "ord_season_year");


                                            $SOCKS_LABEL_h = odbc_result($rs, "SOCKS_LABEL");
                                            $SHOE_BOX_h = odbc_result($rs, "SHOE_BOX");
                                            $shoe_box_size_h=odbc_result($rs, "shoe_box_size");
                                            $HANG_TAG_h = odbc_result($rs, "HANG_TAG");
                                            $LEAFLET_h = odbc_result($rs, "LEAFLET");
                                            $ANTIFURTO_h = odbc_result($rs, "ANTIFURTO");

                                            $rda_date_h=odbc_result($rs,"rda_date");
                                            
                                                                        
                                            $stampa_upper1_h = odbc_result($rs, "stampa_upper1");
                                            $stampa_upper2_h = odbc_result($rs, "stampa_upper2");
                                            $stampa_upper3_h = odbc_result($rs, "stampa_upper3");
                                            $stampa_upper4_h = odbc_result($rs, "stampa_upper4");
                                            $stampa_upper5_h = odbc_result($rs, "stampa_upper5");
                                            $stampa_lining1_h = odbc_result($rs, "stampa_lining1");
                                            $stampa_lining2_h = odbc_result($rs, "stampa_lining2");
                                            $stampa_socks_h = odbc_result($rs, "stampa_socks");
                                            $stampa_sole_h = odbc_result($rs, "stampa_sole");
                                            
                                            
                                            $wrapping_paper_h = odbc_result($rs, "wrapping_paper");
                                            $destination_h = odbc_result($rs, "destination");
                                            $model_name_h = odbc_result($rs, "model_name");
                                            
                                            $shoe_filler_h = odbc_result($rs, "shoe_filler");

                                            $pack_assort_h = odbc_result($rs, "pack_assort");

                                            $shipment_mode_h=odbc_result($rs, "shipment_mode");
                                            $prev_claim_qc_h=odbc_result($rs, "prev_claim_qc");
                                            $prev_claim_packing_h=odbc_result($rs, "prev_claim_packing");

                                            $HANG_TAG_3_h=odbc_result($rs, "HANG_TAG_3");
                                            $ANTI_MOULD_STICKER_h=odbc_result($rs, "ANTI_MOULD_STICKER");
                                            $ncd_effec_percent_h=odbc_result($rs, "ncd_effec_percent");
                                            $adjusted_price_h=odbc_result($rs, "adjusted_price");
                                            $minimum_price_h=odbc_result($rs, "minimum_price");
                                            $pre_cost_h=odbc_result($rs, "pre_cost");
                                            $price_change_remarks_h=odbc_result($rs, "price_change_remarks");
                                            $order_creation_date_h = odbc_result($rs,"order_creation_date");
                                          //  $style_name_h = odbc_result($rs,"style_name");
                                            $part_color_h = odbc_result($rs,"part_color");
                                            $chd_date_h = odbc_result($rs,"chd_date");
                                            $ehd_date_h = odbc_result($rs,"ehd_date");
                                            $cdd_h = odbc_result($rs,"cdd");
                                            $order_category_h = odbc_result($rs,"order_category");
                                            $delivery_place_h = odbc_result($rs,"delivery_place");
                                            $week_number_h = odbc_result($rs,"week_number");
                                            $week_number_chd_h = odbc_result($rs,"week_number_chd");
                                            $price_adjustment_h = odbc_result($rs,"price_adjustment");
                                            $season_h = odbc_result($rs,"season");
                                            $season_year_h = odbc_result($rs,"season_year");
                                            $cbd_date_h = odbc_result($rs,"cbd_date");
                                            $ib_remarks_h = odbc_result($rs,"ib_remarks"); 
                                        }

                                        /* Size matrix change message start */
                                        $size_h23 = '';
                                        $size_h24 = '';
                                        $size_h25 = '';
                                        $size_h26 = '';
                                        $size_h27 = '';
                                        $size_h28 = '';
                                        $size_h29 = '';
                                        $size_h30 = '';

                                        $size_h31 = '';
                                        $size_h32 = '';
                                        $size_h33 = '';
                                        $size_h34 = '';
                                        $size_h35 = '';
                                        $size_h36 = '';
                                        $size_h37 = '';
                                        $size_h38 = '';
                                        $size_h39 = '';
                                        $size_h40 = '';
                                        $size_h41 = '';
                                        $size_h42 = '';
                                        $size_h43 = '';
                                        $size_h44 = '';
                                        $size_h45 = '';
                                        $size_h46 = '';
                                        $size_h47 = '';
                                        $size_h48 = '';


										
                                        $size23 = '';
                                        $size24 = '';
                                        $size25 = '';
                                        $size26 = '';
										$size27 = '';
                                        $size28 = '';
                                        $size29 = '';
                                        $size30 = '';
                                        
                                        $size31 = '';
                                        $size32 = '';
                                        $size33 = '';
                                        $size34 = '';
                                        $size35 = '';
                                        $size36 = '';
                                        $size37 = '';
                                        $size38 = '';
                                        $size39 = '';
                                        $size40 = '';
                                        $size41 = '';
                                        $size42 = '';
                                        $size43 = '';
                                        $size44 = '';
                                        $size45 = '';
                                        $size46 = '';
                                        $size47 = '';
                                        $size48 = '';

                                        $sql_size = "SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id";
                                        $rs_size = odbc_exec($conn_db, $sql_size);
                                        while (odbc_fetch_row($rs_size)) {
                                            $size_region = odbc_result($rs_size, "size_region");
                                            $size23 = odbc_result($rs_size, "size23");
											$size24 = odbc_result($rs_size, "size24");
                                            $size25 = odbc_result($rs_size, "size25");
											$size26 = odbc_result($rs_size, "size26");
											$size27 = odbc_result($rs_size, "size27");
											$size28 = odbc_result($rs_size, "size28");
                                            $size29 = odbc_result($rs_size, "size29");
                                            $size30 = odbc_result($rs_size, "size30");
                                            
                                            $size31 = odbc_result($rs_size, "size31");
                                            $size32 = odbc_result($rs_size, "size32");
                                            $size33 = odbc_result($rs_size, "size33");
                                            $size34 = odbc_result($rs_size, "size34");
                                            $size35 = odbc_result($rs_size, "size35");
                                            $size36 = odbc_result($rs_size, "size36");
                                            $size37 = odbc_result($rs_size, "size37");
                                            $size38 = odbc_result($rs_size, "size38");
                                            $size39 = odbc_result($rs_size, "size39");
                                            $size40 = odbc_result($rs_size, "size40");
                                            $size41 = odbc_result($rs_size, "size41");
                                            $size42 = odbc_result($rs_size, "size42");
                                            $size43 = odbc_result($rs_size, "size43");
                                            $size44 = odbc_result($rs_size, "size44");
                                            $size45 = odbc_result($rs_size, "size45");
                                            $size46 = odbc_result($rs_size, "size46");
                                            $size47 = odbc_result($rs_size, "size47");
                                            $size48 = odbc_result($rs_size, "size48");
                                        }

                                        $sql_size_h = "SELECT * FROM tbl_released_order_quantity_om_history WHERE order_id=$order_id";
                                        $rs_size_h = odbc_exec($conn_db, $sql_size_h);

                                        while (odbc_fetch_row($rs_size_h)) {
                                            $size_region_h = odbc_result($rs_size_h, "size_region");
                                            $size_h23 = odbc_result($rs_size_h, "size23");
                                            $size_h24 = odbc_result($rs_size_h, "size24");
                                            $size_h25 = odbc_result($rs_size_h, "size25");
                                            $size_h26 = odbc_result($rs_size_h, "size26");
											$size_h27 = odbc_result($rs_size_h, "size27");
                                            $size_h28 = odbc_result($rs_size_h, "size28");
                                            $size_h29 = odbc_result($rs_size_h, "size29");
                                            $size_h30 = odbc_result($rs_size_h, "size30");
                                            $size_h31 = odbc_result($rs_size_h, "size31");
                                            $size_h32 = odbc_result($rs_size_h, "size32");
                                            $size_h33 = odbc_result($rs_size_h, "size33");
                                            $size_h34 = odbc_result($rs_size_h, "size34");
                                            $size_h35 = odbc_result($rs_size_h, "size35");
                                            $size_h36 = odbc_result($rs_size_h, "size36");
                                            $size_h37 = odbc_result($rs_size_h, "size37");
                                            $size_h38 = odbc_result($rs_size_h, "size38");
                                            $size_h39 = odbc_result($rs_size_h, "size39");
                                            $size_h40 = odbc_result($rs_size_h, "size40");
                                            $size_h41 = odbc_result($rs_size_h, "size41");
                                            $size_h42 = odbc_result($rs_size_h, "size42");
                                            $size_h43 = odbc_result($rs_size_h, "size43");
                                            $size_h44 = odbc_result($rs_size_h, "size44");
                                            $size_h45 = odbc_result($rs_size_h, "size45");
                                            $size_h46 = odbc_result($rs_size_h, "size46");
                                            $size_h47 = odbc_result($rs_size_h, "size47");
                                            $size_h48 = odbc_result($rs_size_h, "size48");
                                        }


                                        /* Size matrix change message END */


                                        if ($shop_order_no_om <> '') {
											$tt='<table>
											<tr>
												<td>Shop Order</td>
												<td><strong>' . $shop_order_no_om . '</strong></td>
												<td>Apex Sales Part</td>
												<td>'.$apex_sales_part_om.'</td>
											</tr>
											<tr>
												<td>Customer</td>
												<td>'.$cust_name_om.'</td>
												<td>Last</td>
												<td>'. $last_om .'</td>
											</tr>
											<tr>
												<td>CD Date</td>
												<td>'.date("d-F-y",strtotime($pwd_date_om)).'</td>
												<td>Quantity</td>
												<td>'.$totalqty_om.'</td>
											</tr>
											<tr>
												<td>PD Date</td>
												<td>' . date("d-F-y",strtotime($fd_date_om)) . '</td>
												<td></td>
												<td></td>
											</tr>
											</table>';
                                         //   $email_message.='<br/>Shop Order No. <strong>' . $shop_order_no_om 
										//	. '</strong><br/>Customer:'.$cust_name_om.' <br/>CD Date:'.$pwd_date_om.' <br/> PD Date : <strong>' . $fd_date_om . '</strong><br />';
										
										$email_message.=$tt;
                                       
									   }


                                    $table_data .= "<br/> <table  border=1><tr><th>Field</th><th>Previous Data</th><th>Changed Data</th></tr>";
                                    /*
                                    * if($order_status==0){
                                    * $change_no++;
                                    * $table_data.="<tr><td>Order Status</td><td> Active </td><td>Cancel</td><tr>";
                                    * }
                                    */
                                    if ($order_status_om != $order_status_h) {
                                    $change_no ++;
                                    if ($order_status_om == 1) {
                                    $status_om = 'Active';
                                    } else {
                                    $status_om = 'Cancel';
                                    }
                                    if ($order_status_h == 1) {
                                    $status_h = 'Active';
                                    } else {
                                    $status_h = 'Cancel';
                                    }
                                    $table_data .= "<tr><td>Order Status</td><td> " . $status_h . " </td><td>" . $status_om . "</td></tr>";
                                    }

                                    if ($cust_name_om != $cust_name_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Customer </td><td>" . $cust_name_h . "</td><td>" . $cust_name_om . "</td></tr>";
                                    }

                                    if ($cust_po_no_h != $cust_po_no_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Customer PO No</td><td>" . $cust_po_no_h . "</td><td>" . $cust_po_no_om . "</td></tr>";
                                    }
                                    if ($po_ref_no_h != $po_ref_no_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>PO Ref. NO.</td><td>" . $po_ref_no_h . "</td><td>" . $po_ref_no_om . "</td></tr>";
                                    }
                                    if ($order_receive_date_h != $order_receive_date_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Order Receive Date.</td><td>" . date("d-F-y",strtotime($order_receive_date_h)) . "</td><td>" . date("d-F-y",strtotime($order_receive_date_om)) . "</td></tr>";
                                    }
                                    if ($pwd_date_h != $pwd_date_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>CUSTOMER DELIVERY DATE </td><td>" . date("d-F-y",strtotime($pwd_date_h)) . "</td><td>" . date("d-F-y",strtotime($pwd_date_om)) . "</td></tr>";
                                    }
                                    if ($fd_date_h != $fd_date_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Planned Delivery Date </td><td>" . date("d-F-y",strtotime($fd_date_h)) . "</td><td>" . date("d-F-y",strtotime($fd_date_om)) . "</td></tr>";
                                    }
                                    if ($confirm_status_h != $confirm_status_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Confirmation Status </td><td>" . $confirm_status_h . "</td><td>" . $confirm_status_om . "</td></tr>";
                                    }
                                    if ($PI_no_h != $PI_no_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>PI No. </td><td>" . $PI_no_h . "</td><td>" . $PI_no_om . "</td></tr>";
                                    }

                                    if ($agent_responsible_h != $agent_responsible_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Agent Responsible </td><td>" . $agent_responsible_h . "</td><td>" . $agent_responsible_om . "</td></tr>";
                                    }

                                    if ($order_type_h != $order_type_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Order Type </td><td>" . $order_type_h . "</td><td>" . $order_type_om . "</td></tr>";
                                    }
                                    if ($Priority_h != $Priority_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Priority </td><td>" . $Priority_h . "</td><td>" . $Priority_om . "</td></tr>";
                                    }
                                    if ($cust_item_no_h != $cust_item_no_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Customer Item </td><td>" . $cust_item_no_h . "</td><td>" . $cust_item_no_om . "</td></tr>";
                                    }
                                    if ($apex_sales_part_h != $apex_sales_part_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Apex Sales Paart </td><td>" . $apex_sales_part_h . "</td><td>" . $apex_sales_part_om . "</td></tr>";
                                    }

                                    if ($old_apex_aritcle_h != $old_apex_aritcle_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Old Apex Article </td><td>" . $old_apex_aritcle_h . "</td><td>" . $old_apex_aritcle_om . "</td></tr>";
                                    }
                                    if ($last_h != $last_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Last </td><td>" . $last_h . "</td><td>" . $last_om . "</td></tr>";
                                    }
                                    if ($upper_leather_1_h != $upper_leather_1_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Upper Leather 1 </td><td>" . $upper_leather_1_h . "</td><td>" . $upper_leather_1_om . "</td></tr>";
                                    }
                                    if ($upper_leather_2_h != $upper_leather_2_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Upper Leather 2 </td><td>" . $upper_leather_2_h . "</td><td>" . $upper_leather_2_om . "</td></tr>";
                                    }
                                    if ($upper_leather_3_h != $upper_leather_3_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Upper Leather 3 </td><td>" . $upper_leather_3_h . "</td><td>" . $upper_leather_3_om . "</td></tr>";
                                    }
                                    if ($upper_leather_4_h != $upper_leather_4_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Upper Leather 4 </td><td>" . $upper_leather_4_h . "</td><td>" . $upper_leather_4_om . "</td></tr>";
                                    }
                                    if ($upper_leather_5_h != $upper_leather_5_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Upper Leather 5 </td><td>" . $upper_leather_5_h . "</td><td>" . $upper_leather_5_om . "</td></tr>";
                                    }
                                    if ($lining_h != $lining_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Lining 1 </td><td>" . $lining_h . "</td><td>" . $lining_om . "</td></tr>";
                                    }

                                    if ($lining2_h != $lining2_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Lining 2 </td><td>" . $lining2_h . "</td><td>" . $lining2_om . "</td></tr>";
                                    }

                                    if ($outsole_article_h != $outsole_article_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Outsole Article </td><td>" . $outsole_article_h . "</td><td>" . $outsole_article_om . "</td></tr>";
                                    }
                                    if ($socks_h != $socks_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Socks </td><td>" . $socks_h . "</td><td>" . $socks_om . "</td></tr>";
                                    }
                                    if ($pre_shop_order_ref_h != $pre_shop_order_ref_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Previous Shop order Ref. </td><td>" . $pre_shop_order_ref_h . "</td><td>" . $pre_shop_order_ref_om . "</td></tr>";
                                    }
                                    if ($currency_h != $currency_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Currency </td><td>" . $currency_h . "</td><td>" . $currency_om . "</td></tr>";
                                    }

                                    if ($remarks_h != $remarks_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Remarks </td><td>" . $remarks_h . "</td><td>" . $remarks_om . "</td></tr>";
                                    }
                                    if ($totalqty_h != $totalqty_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Total Quantity </td><td>" . $totalqty_h . "</td><td>" . $totalqty_om . "</td></tr>";
                                    }

                                    if ($price_h != $price_om) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Price </td><td>" . $price_h . "</td><td>" . $price_om . "</td></tr>";
                                    }

                                    if ($sample_order_no_h != $sample_order_no) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> SRF No. </td><td>" . $sample_order_no_h . "</td><td>" . $sample_order_no . "</td></tr>";
                                    }

                                    if ($cust_po_date_h != $cust_po_date) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> PO Date </td><td>" . $cust_po_date_h . "</td><td>" . $cust_po_date . "</td></tr>";
                                    }

                                    $season_h = $ord_season_h . $ord_season_year_h;
                                    $season = $ord_season . $ord_season_year;

                                    if ($season_h != $season) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> SEASON </td><td>" . $season_h . "</td><td>" . $season . "</td></tr>";
                                    }

                                    if ($SOCKS_LABEL_h != $SOCKS_LABEL) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> SOCKS LABEL </td><td>" . $SOCKS_LABEL_h . "</td><td>" . $SOCKS_LABEL . "</td></tr>";
                                    }

                                    if ($SHOE_BOX_h != $SHOE_BOX) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> SHOE BOX </td><td>" . $SHOE_BOX_h . "</td><td>" . $SHOE_BOX . "</td></tr>";
                                    }

                                    if ($shoe_box_size_h != $shoe_box_size) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> SHOE BOX </td><td>" . $shoe_box_size_h . "</td><td>" . $shoe_box_size . "</td></tr>";
                                    }

                                    if ($HANG_TAG_h != $HANG_TAG) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> HANG TAG </td><td>" . $SHOE_BOX_h . "</td><td>" . $SHOE_BOX . "</td></tr>";
                                    }

                                    if ($LEAFLET_h != $LEAFLET) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> LEAFLET </td><td>" . $LEAFLET_h . "</td><td>" . $LEAFLET . "</td></tr>";
                                    }
                                    if ($ANTIFURTO_h != $ANTIFURTO) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> ANTIFURTO </td><td>" . $ANTIFURTO_h . "</td><td>" . $ANTIFURTO . "</td></tr>";
                                    }

                                    if ($size_region != $size_region_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> SIZE REGION </td><td>" . $size_region_h . "</td><td>" . $size_region . "</td></tr>";
                                    }

                                    if ($stampa_lining1 != $stampa_lining1_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Lining Stampa </td><td>" . $stampa_lining1_h . "</td><td>" . $stampa_lining1 . "</td></tr>";
                                    }
                                    if ($stampa_lining2 != $stampa_lining2_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Lining2 Stampa  </td><td>" . $stampa_lining2_h . "</td><td>" . $stampa_lining2 . "</td></tr>";
                                    }
                                    if ($stampa_upper1 != $stampa_upper1_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Upper Stampa </td><td>" . $stampa_upper1_h . "</td><td>" . $stampa_upper1 . "</td></tr>";
                                    }
                                    if ($stampa_upper2 != $stampa_upper2_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Upper2 Stampa </td><td>" . $stampa_upper2_h . "</td><td>" . $stampa_upper2 . "</td></tr>";
                                    }
                                    if ($stampa_upper3 != $stampa_upper3_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Upper 3 Stampa </td><td>" . $stampa_upper3_h . "</td><td>" . $stampa_upper3 . "</td></tr>";
                                    }
                                    if ($stampa_upper4 != $stampa_upper4_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Upper 4 Stampa </td><td>" . $stampa_upper4_h . "</td><td>" . $stampa_upper4 . "</td></tr>";
                                    }
                                    if ($stampa_upper5 != $stampa_upper5_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Upper 5 Stampa </td><td>" . $stampa_upper5_h . "</td><td>" . $stampa_upper5 . "</td></tr>";
                                    }
                                    if ($stampa_socks != $stampa_socks_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Socks Stampa </td><td>" . $stampa_socks_h . "</td><td>" . $stampa_socks . "</td></tr>";
                                    }
                                    if ($stampa_sole != $stampa_sole_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Out Sole Stampa </td><td>" . $stampa_sole_h . "</td><td>" . $stampa_sole . "</td></tr>";
                                    }
                                    if ($wrapping_paper != $wrapping_paper_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Wrapping Paper </td><td>" . $wrapping_paper_h . "</td><td>" . $wrapping_paper . "</td></tr>";
                                    }

                                    if ($destination != $destination_h) {
                                        $change_no ++;
                                        $table_data .= "<tr><td> Destination </td><td>" . $destination_h . "</td><td>" . $destination . "</td></tr>";
                                        }

                                    if ($model_name != $model_name_h) {
                                            $change_no ++;
                                            $table_data .= "<tr><td> MODEL NAME </td><td>" . $model_name_h . "</td><td>" . $model_name . "</td></tr>";
                                        }

                                    if ($shoe_filler != $shoe_filler_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Shoe Filler </td><td>" . $shoe_filler_h . "</td><td>" . $shoe_filler . "</td></tr>";
                                    }

                                    if ($pack_assort != $pack_assort_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Packing Assort Image </td><td>" . $pack_assort_h . "</td><td>" . $pack_assort . "</td></tr>";
                                    }

                                    if ($shipment_mode != $shipment_mode_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Shipment Mode </td><td>" . $shipment_mode_h . "</td><td>" . $shipment_mode . "</td></tr>";
                                    }

                                    /*if ($prev_cust_claim != $prev_cust_claim_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>" . $shop_order_no_om . "</td><td> Shipment Mode </td><td>" . $prev_cust_claim_h . "</td><td>" . $prev_cust_claim . "</td></tr>";
                                    }*/

                                    if ($prev_claim_qc != $prev_claim_qc_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Shipment Mode </td><td>" . $prev_claim_qc_h . "</td><td>" . $prev_claim_qc . "</td></tr>";
                                    }


                                    if ($prev_claim_packing != $prev_claim_packing_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> Shipment Mode </td><td>" . $prev_claim_packing_h . "</td><td>" . $prev_claim_packing . "</td></tr>";
                                    }


                                        


                                    if ($HANG_TAG_3 != $HANG_TAG_3_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> HANG TAG 3 </td><td>" . $HANG_TAG_3_h . "</td><td>" . $HANG_TAG_3 . "</td></tr>";
                                    }
                                    if ($ANTI_MOULD_STICKER != $ANTI_MOULD_STICKER_h) {
                                    $change_no ++;
                                    $table_data .= "<tr><td> ANTI MOULD STICKER </td><td>" . $ANTI_MOULD_STICKER_h . "</td><td>" . $ANTI_MOULD_STICKER . "</td></tr>";
                                    }

                                    if ($price_change_remarks_h != $price_change_remarks) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Price Change Remarks </td><td>" . $price_change_remarks_h . "</td><td>" . $price_change_remarks . "</td></tr>";
                                    }
                                   //Inventory part compare
                                    if ($order_creation_date_h != $order_creation_date) {
                                        $change_no ++;
                                        $table_data .= "<tr><td>Order Creation Date </td><td>" . $order_creation_date_h . "</td><td>" . $order_creation_date . "</td></tr>";
                                    }
                                    // if ($style_name_h != $style_name_om) {
                                    //     $change_no ++;
                                    //     $table_data .= "<tr><td>Style Name </td><td>" . $style_name_h . "</td><td>" . $style_name_om . "</td></tr>";
                                    // }
                                    if ($part_color_h != $part_color_om) {
                                        $change_no ++;
                                        $table_data .= "<tr><td> Part Color </td><td>" . $part_color_h . "</td><td>" . $part_color_om . "</td></tr>";
                                    }
                                    if ($chd_date_h != $chd_date_om) {
                                        $change_no ++;
                                        $table_data .= "<tr><td>CHD Date </td><td>" . date("d-F-y",strtotime($chd_date_h)) . "</td><td>" . date("d-F-y",strtotime($chd_date_om)) . "</td></tr>";
                                        }
                                        //if ($confirm_status_h != $confirm_status_om) {
                                        //$change_no ++;
                                        //$table_data .= "<tr><td>Confirmation Status </td><td>" . $confirm_status_h . "</td><td>" . $confirm_status_om . "</td></tr>";
                                        //}
                                        if ($ehd_date_h != $ehd_date_om) {
                                        $change_no ++;
                                        $table_data .= "<tr><td>EHD Date </td><td>" . date("d-F-y",strtotime($ehd_date_h)) . "</td><td>" . date("d-F-y",strtotime($ehd_date_om)) . "</td></tr>";
                                        }
                                        if ($delivery_place_h != $delivery_place) {
                                            $change_no ++;
                                            $table_data .= "<tr><td>Delivery Place </td><td>" . $delivery_place_h . "</td><td>" . $delivery_place . "</td></tr>";
                                        }
                                        if ($price_adjustment_h != $price_adjustment) {
                                            $change_no ++;
                                            $table_data .= "<tr><td>Price Adjustment </td><td>" . $price_adjustment_h . "</td><td>" . $price_adjustment . "</td></tr>";
                                        }
                                        if ($cbd_date_h != $cbd_date) {
                                            $change_no ++;
                                            $table_data .= "<tr><td>CBD Date </td><td>" .date("d-F-y",strtotime($cbd_date_h)) . "</td><td>" . date("d-F-y",strtotime($cbd_date)). "</td></tr>";
                                            }
                                         
                                        if ($ib_remarks_h != $ib_remarks) {
                                            $change_no ++;
                                            $table_data .= "<tr><td>IB Remarks </td><td>" .$ib_remarks_h . "</td><td>" . $ib_remarks. "</td></tr>";
                                        }    
                                    //Inventory part compare ends


                                    if ($rda_date_h != $rda_date) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>Agent Responsible </td><td>" . $rda_date_h . "</td><td>" . $rda_date . "</td></tr>";
                                    }


                                    /**
                                    * size matrix compare *
                                    */
                                    $size_region = ReturnFieldValue ( "tbl_order_quantity", "order_id=$order_id", "size_region" );

                                    /*
                                    $us_size = 5;
                                    $inc = .5;
                                    for($x = 29; $x <= 48; $x ++) {

                                    if ($x <= 42) {
                                    $inc = .5;
                                    } else {
                                    $inc = 1;
                                    }
                                    if ($size_region == 'US') {
                                    $size = $us_size;
                                    } else {
                                    $size = $x;
                                    }

                                    if (${"size{$x}"} != ${"size_h{$x}"}) {
                                    $change_no ++;
                                    $table_data .= '<tr><td> Size ' . $size . ' </td><td>' . ${"size_h{$x}"} . '</td><td>' . ${"size{$x}"} . '</td><tr>';
                                    }

                                    $us_size = $us_size + $inc;
                                    }
                                    */

                                    $sr=odbc_exec($conn_db, "SELECT cast(eur as int) as range, $size_region as size FROM tbl_size_range ORDER BY eur ");

                                    while (odbc_fetch_row($sr)) {
                                        # code...
                                        $x=odbc_result($sr, "range");
                                        $size=round(odbc_result($sr, "size"),2);

                                        if (${"size{$x}"} != ${"size_h{$x}"}) {
                                        $change_no ++;
                                        //$table_data .= '<tr><td>'.$shop_order_no_om .'</td><td> Size ' . $size . ' </td><td>' . ${"size_h{$x}"} . '</td><td>' . ${"size{$x}"} . '</td></tr>';
                                        $table_data .= '<tr><td> Size ' . $size . ' </td><td>' . ${"size_h{$x}"} . '</td><td>' . ${"size{$x}"} . '</td></tr>';
                                        }
                                    }



                                    /**
                                    * size matrix compare End *
                                    */
                                    /* Attachment Change */

                                    $QUERY_STRING = "SELECT * FROM tbl_ref_file_path_released WHERE order_id=$order_id  order by field_name";

                                    $rrs_2 = odbc_exec ( $conn_db, $QUERY_STRING );

                                    if (odbc_num_rows ( $rrs_2 ) > 0) {
                                    $table_data .= '<tr>
                                    <th>Apex Sales Part</th>
                                    <th alert-warning>Field</th>
                                    <th alert-danger>File Name</th>
                                    <th alert-success>Status</th>
                                    </tr>';
                                    $rrs = odbc_exec ( $conn_db, $QUERY_STRING );
                                    while ( odbc_fetch_row ( $rrs ) ) {
                                    $field_name = odbc_result ( $rrs, 'field_name' );
                                    $file_name = odbc_result ( $rrs, 'file_name' );
                                    $file_status = odbc_result ( $rrs, 'status' );
                                    $SQL = "SELECT * FROM tbl_ref_file_path_released_history
                                    WHERE order_id=$order_id
                                    AND field_name='$field_name'
                                    AND file_name='$file_name'
                                    ";
                                    $h_rs = odbc_exec ( $conn_db, $SQL );

                                    if (odbc_num_rows ( $h_rs ) > 0) {
                                    $hh_rs = odbc_exec ( $conn_db, $SQL );
                                    while ( odbc_fetch_row ( $hh_rs ) ) {
                                    $file_status_h = odbc_result ( $hh_rs, 'status' );
                                    if ($file_status_h != $file_status) {
                                    $change_no ++;
                                    $table_data .= "<tr><td>File: " . $field_name . " </td><td> File :" . $file_name . "</td></td><td>Removed</td></tr>";
                                    }
                                    }
                                    } else {
                                    $change_no ++;
                                    $table_data .= "<tr><td>" . $field_name . " </td><td>New File: " . $file_name . "</td></td><td>Added</td></tr>";
                                    }
                                    }
                                    }


                                        /* Attachment change End */

                                        $table_data.="</table>";
                                    }

                                    if ($change_no > 0) {

                                        $email_message.=$table_data;
                                    } else {
                                        $email_message.="<br /><strong>Without Any Changes.</strong>";
                                    }


                                    $email_message.='
                                        <br>
                                        <br>
                                        To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
                                        <br>
                                        <i> This email does not considered change(s) in Reference Attachment and Size Matrix, but total quantity counted. </i>
                                        <br>
                                        <br>
                                        Thanks.<br>
                                        Order Management System
                                        <br/>

                                        <br/>
                                        <i>*** This is system generated notification. Please do not reply. ***</i>
                                        ';

                                                                            $subject = ' ORDER ID ' . $order_id . ' ' . $im_status . ' BY ' . strtoupper($to_name);

                                        echo $email_message;
                                        $imp_data = $table_data;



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
									
		 //change data in another table for PP notification SKB-02012023
	$skb ="Insert into [tbl_ib_email_change_data] ([e_from]
      ,[e_to]
      ,[e_sub]
      ,[e_body]
      ,[shop_order]
      ,[sales_part]
      ,[customer]
      ,[last]
	  ,[totalqty]
      ,[cd_date]
      ,[pd_date]
      ,[t_data]
      ,[e_code]
      ,[entry_date])
	  values('$to'
	    ,''
        ,'$subject'
        ,'$email_message'
        ,'$shop_order_no_om'
		,'$apex_sales_part_om'
		,'$cust_name_om'
		,'$last_om'
		,'$totalqty_om'
		,'$pwd_date_om'
		,'$fd_date_om'
        ,'$imp_data'
		,'$e_code'
        ,'$d_time')"; 
        odbc_exec($conn_db, $skb);		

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
									
							/*		 $Query = "INSERT INTO [tbl_email_status_ib]
           ([e_code]
           ,[e_receiver]
           ,[e_receiver_id]
           ,[e_status]
           ,[e_update])
     VALUES
           $value
";

                                    odbc_exec($conn_db, $Query); */
                                   // include_once("../../home_ib.php");
                                    sendEmail($to,$cc, $subject, $email_message);
                                   
                                    /* Store email end */
                                    for_email_ib($order_id,$e_code);
                                   // e_mail($cc, $to, $subject, $email_message);                               
                                    
                                }
		//PP change management starts
		function for_email_ib($order_id,$e_code) {
                                    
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
                                   // $e_code = uniqid($_SESSION['SESS_MEMBER_ID']);
                                  
                                    $user_id = $_SESSION['SESS_MEMBER_ID'];

                                    $d_time = date('Y-m-d H:i:s');

                                    $sql = "SELECT[sl]
                                            ,[user_id]
                                            ,[user_name]
                                            ,[user_pass]
                                            ,[user_email]
                                            ,[user_level]
                                            ,[user_area]
                                        FROM [tbl_user]
                                        WHERE user_area in('OM','MRP Admin','MRP User')
                                        AND user_email is not null and user_email !=''
                                        ";

                                    $rs = odbc_exec($conn_db, $sql);
//$cc_to[]='';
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

                                    $im_status = ReturnFieldValue("tbl_order", "order_id=$order_id", "im_status");

                                    $change_no = 0;
                                    $table_data11 = "";

                                    $email_message = 'Dear OM/MRP Team,<br/><br/>
User ' . $to_name . ' just <strong>' . $im_status . '</strong> order ID <strong>' . $order_id . '</strong>.<br/>';



                                    if ($im_status == 'RELEASED APPEND') {


                                        $query1 = "SELECT * FROM [tbl_released_order_om] WHERE order_id=$order_id";

                                        $rs = odbc_exec($conn_db, $query1);
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }

                                        while (odbc_fetch_row($rs)) {
                                            $cust_code_om = odbc_result($rs, "cust_code");
                                            $cust_name_om = odbc_result($rs, "cust_name");
                                            $cust_po_no_om = odbc_result($rs, "cust_po_no");
                                            $po_ref_no_om = odbc_result($rs, "po_ref_no");
                                            $order_receive_date_om = odbc_result($rs, "order_receive_date");
                                            $pwd_date_om = odbc_result($rs, "cd_date");
                                            $fd_date_om = odbc_result($rs, "pd_date");
                                            $cwd_date_om = odbc_result($rs, "cwd_date");
                                            $shop_order_no_om = odbc_result($rs, "shop_order_no");
                                            $work_status_om = odbc_result($rs, "work_status");
                                            $confirm_status_om = odbc_result($rs, "confirm_status");
                                            $im_status_om = odbc_result($rs, "im_status");
                                            $PI_no_om = odbc_result($rs, "PI_no");
                                            $agent_responsible_om = odbc_result($rs, "agent_responsible");
                                            $order_type_om = odbc_result($rs, "order_type");
                                            $Priority_om = mb_strtoupper(odbc_result($rs, "Priority"));
                                            $cust_item_no_om = odbc_result($rs, "cust_item_no");
                                            $apex_sales_part_om = odbc_result($rs, "apex_sales_part");
                                            $old_apex_aritcle_om = odbc_result($rs, "old_apex_aritcle");
                                            $last_om = odbc_result($rs, "last");
                                            $upper_leather_1_om = odbc_result($rs, "upper_leather_1");
                                            $upper_leather_2_om = odbc_result($rs, "upper_leather_2");
                                            $upper_leather_3_om = odbc_result($rs, "upper_leather_3");
                                            $upper_leather_4_om = odbc_result($rs, "upper_leather_4");
                                            $upper_leather_5_om = odbc_result($rs, "upper_leather_5");
                                            $lining_om = odbc_result($rs, "lining");
                                            $lining2_om = odbc_result($rs, "lining2");
                                            $outsole_article_om = odbc_result($rs, "outsole_article");
                                            $socks_om = odbc_result($rs, "socks");
                                            $pre_shop_order_ref_om = odbc_result($rs, "pre_shop_order_ref");
                                            $currency_om = odbc_result($rs, "currency");
                                            $apex_code_om = odbc_result($rs, "apex_code");
                                            $remarks_om = odbc_result($rs, "remarks");
                                            $totalqty_om = odbc_result($rs, "totalqty");
                                            $price_om = odbc_result($rs, "price");
                                            $order_status_om = odbc_result($rs, "order_status");

                                            $sample_order_no = odbc_result($rs, "sample_order_no");
                                            $cust_po_date = odbc_result($rs, "cust_po_date");
                                            $ord_season = odbc_result($rs, "ord_season");
                                            $ord_season_year = odbc_result($rs, "ord_season_year");


                                            $SOCKS_LABEL = odbc_result($rs, "SOCKS_LABEL");
                                            $SHOE_BOX = odbc_result($rs, "SHOE_BOX");
                                            $shoe_box_size = odbc_result($rs, "shoe_box_size");

                                            $HANG_TAG = odbc_result($rs, "HANG_TAG");
                                            $LEAFLET = odbc_result($rs, "LEAFLET");
                                            $ANTIFURTO = odbc_result($rs, "ANTIFURTO");

                                            $rda_date=odbc_result($rs, "rda_date");
                                            
                                             
                $stampa_upper1 = odbc_result($rs, "stampa_upper1");
                $stampa_upper2 = odbc_result($rs, "stampa_upper2");
                $stampa_upper3 = odbc_result($rs, "stampa_upper3");
                $stampa_upper4 = odbc_result($rs, "stampa_upper4");
                $stampa_upper5 = odbc_result($rs, "stampa_upper5");
                $stampa_lining1 = odbc_result($rs, "stampa_lining1");
                $stampa_lining2 = odbc_result($rs, "stampa_lining2");
                $stampa_socks = odbc_result($rs, "stampa_socks");
                $stampa_sole = odbc_result($rs, "stampa_sole");
                
                
                $wrapping_paper = odbc_result($rs, "wrapping_paper");
                $destination = odbc_result($rs, "destination");
                $model_name = odbc_result($rs, "model_name");
                
                $shoe_filler = odbc_result($rs, "shoe_filler");

                $shipment_mode=odbc_result($rs,"shipment_mode");

                $pack_assort = odbc_result($rs, "pack_assort");

                $prev_claim_qc=odbc_result($rs, "prev_claim_qc");
                $prev_claim_packing=odbc_result($rs, "prev_claim_packing");


                $HANG_TAG_3=odbc_result($rs, "HANG_TAG_3");
                $ANTI_MOULD_STICKER=odbc_result($rs, "ANTI_MOULD_STICKER");
                $ncd_effec_percent=odbc_result($rs, "ncd_effec_percent");
                $adjusted_price=odbc_result($rs, "adjusted_price");
                $minimum_price=odbc_result($rs, "minimum_price");
                $pre_cost=odbc_result($rs, "pre_cost");
                $price_change_remarks=odbc_result($rs,"price_change_remarks");




                                        }


                                        /*
                                          Get Data From History table for compare
                                         */

                                        $query1 = "SELECT * FROM tbl_released_order_History WHERE order_id=$order_id";

                                        $rs = odbc_exec($conn_db, $query1);
                                        if (!$rs) {
                                            exit("Error in SQL" . $rs);
                                        }

                                        while (odbc_fetch_row($rs)) {
                                            $cust_code_h = odbc_result($rs, "cust_code");
                                            $cust_name_h = odbc_result($rs, "cust_name");
                                            $cust_po_no_h = odbc_result($rs, "cust_po_no");
                                            $po_ref_no_h = odbc_result($rs, "po_ref_no");
                                            $order_receive_date_h = odbc_result($rs, "order_receive_date");
                                            $pwd_date_h = odbc_result($rs, "cd_date");
                                            $fd_date_h = odbc_result($rs, "pd_date");
                                            $cwd_date_h = odbc_result($rs, "cwd_date");
                                            $shop_order_no_h = odbc_result($rs, "shop_order_no");
                                            $work_status_h = odbc_result($rs, "work_status");
                                            $confirm_status_h = odbc_result($rs, "confirm_status");
                                            $im_status_h = odbc_result($rs, "im_status");
                                            $PI_no_h = odbc_result($rs, "PI_no");
                                            $agent_responsible_h = odbc_result($rs, "agent_responsible");

                                            $order_type_h = odbc_result($rs, "order_type");
                                            $Priority_h = mb_strtoupper(odbc_result($rs, "Priority"));
                                            $cust_item_no_h = odbc_result($rs, "cust_item_no");
                                            $apex_sales_part_h = odbc_result($rs, "apex_sales_part");
                                            $old_apex_aritcle_h = odbc_result($rs, "old_apex_aritcle");
                                            $last_h = odbc_result($rs, "last");
                                            $upper_leather_1_h = odbc_result($rs, "upper_leather_1");
                                            $upper_leather_2_h = odbc_result($rs, "upper_leather_2");
                                            $upper_leather_3_h = odbc_result($rs, "upper_leather_3");
                                            $upper_leather_4_h = odbc_result($rs, "upper_leather_4");
                                            $upper_leather_5_h = odbc_result($rs, "upper_leather_5");
                                            $lining_h = odbc_result($rs, "lining");
                                            $lining2_h = odbc_result($rs, "lining2");
                                            $outsole_article_h = odbc_result($rs, "outsole_article");
                                            $socks_h = odbc_result($rs, "socks");
                                            $pre_shop_order_ref_h = odbc_result($rs, "pre_shop_order_ref");
                                            $currency_h = odbc_result($rs, "currency");
                                            $apex_code_h = odbc_result($rs, "apex_code");
                                            $remarks_h = odbc_result($rs, "remarks");
                                            $totalqty_h = odbc_result($rs, "totalqty");
                                            $price_h = odbc_result($rs, "price");

                                            $order_status_h = odbc_result($rs, "order_status");


                                            $sample_order_no_h = odbc_result($rs, "sample_order_no");
                                            $cust_po_date_h = odbc_result($rs, "cust_po_date");
                                            $ord_season_h = odbc_result($rs, "ord_season");
                                            $ord_season_year_h = odbc_result($rs, "ord_season_year");


                                            $SOCKS_LABEL_h = odbc_result($rs, "SOCKS_LABEL");
                                            $SHOE_BOX_h = odbc_result($rs, "SHOE_BOX");
                                            $shoe_box_size_h=odbc_result($rs, "shoe_box_size");
                                            $HANG_TAG_h = odbc_result($rs, "HANG_TAG");
                                            $LEAFLET_h = odbc_result($rs, "LEAFLET");
                                            $ANTIFURTO_h = odbc_result($rs, "ANTIFURTO");

                                            $rda_date_h=odbc_result($rs,"rda_date");
                                            
                                             
                $stampa_upper1_h = odbc_result($rs, "stampa_upper1");
                $stampa_upper2_h = odbc_result($rs, "stampa_upper2");
                $stampa_upper3_h = odbc_result($rs, "stampa_upper3");
                $stampa_upper4_h = odbc_result($rs, "stampa_upper4");
                $stampa_upper5_h = odbc_result($rs, "stampa_upper5");
                $stampa_lining1_h = odbc_result($rs, "stampa_lining1");
                $stampa_lining2_h = odbc_result($rs, "stampa_lining2");
                $stampa_socks_h = odbc_result($rs, "stampa_socks");
                $stampa_sole_h = odbc_result($rs, "stampa_sole");
                
                
                $wrapping_paper_h = odbc_result($rs, "wrapping_paper");
                $destination_h = odbc_result($rs, "destination");
                $model_name_h = odbc_result($rs, "model_name");
                
                $shoe_filler_h = odbc_result($rs, "shoe_filler");

                $pack_assort_h = odbc_result($rs, "pack_assort");

                $shipment_mode_h=odbc_result($rs, "shipment_mode");
                $prev_claim_qc_h=odbc_result($rs, "prev_claim_qc");
                $prev_claim_packing_h=odbc_result($rs, "prev_claim_packing");

                $HANG_TAG_3_h=odbc_result($rs, "HANG_TAG_3");
                $ANTI_MOULD_STICKER_h=odbc_result($rs, "ANTI_MOULD_STICKER");
                $ncd_effec_percent_h=odbc_result($rs, "ncd_effec_percent");
                $adjusted_price_h=odbc_result($rs, "adjusted_price");
                $minimum_price_h=odbc_result($rs, "minimum_price");
                $pre_cost_h=odbc_result($rs, "pre_cost");
                $price_change_remarks_h=odbc_result($rs, "price_change_remarks");



                                        }

                                        /* Size matrix change message start */
                                        $size_h23 = '';
										$size_h24 = '';
                                        $size_h25 = '';
										$size_h26 = '';
                                        $size_h27 = '';
										$size_h28 = '';
                                        $size_h29 = '';
                                        $size_h30 = '';

                                        $size_h31 = '';
                                        $size_h32 = '';
                                        $size_h33 = '';
                                        $size_h34 = '';
                                        $size_h35 = '';
                                        $size_h36 = '';
                                        $size_h37 = '';
                                        $size_h38 = '';
                                        $size_h39 = '';
                                        $size_h40 = '';
                                        $size_h41 = '';
                                        $size_h42 = '';
                                        $size_h43 = '';
                                        $size_h44 = '';
                                        $size_h45 = '';
                                        $size_h46 = '';
                                        $size_h47 = '';
                                        $size_h48 = '';
    
                                        $size23 = '';
                                        $size24 = '';
                                        $size25 = '';
                                        $size26 = '';
                                        $size27 = '';
                                        $size28 = '';
                                        $size29 = '';
                                        $size30 = '';
                                        
                                        $size31 = '';
                                        $size32 = '';
                                        $size33 = '';
                                        $size34 = '';
                                        $size35 = '';
                                        $size36 = '';
                                        $size37 = '';
                                        $size38 = '';
                                        $size39 = '';
                                        $size40 = '';
                                        $size41 = '';
                                        $size42 = '';
                                        $size43 = '';
                                        $size44 = '';
                                        $size45 = '';
                                        $size46 = '';
                                        $size47 = '';
                                        $size48 = '';
                                       
                                        $sql_size = "SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id";
                                        $rs_size = odbc_exec($conn_db, $sql_size);
                                        while (odbc_fetch_row($rs_size)) {
                                            $size_region = odbc_result($rs_size, "size_region");
                                            $size23 = odbc_result($rs_size, "size23");
											$size24 = odbc_result($rs_size, "size24");
                                            $size25 = odbc_result($rs_size, "size25");
											$size26 = odbc_result($rs_size, "size26");
											$size27 = odbc_result($rs_size, "size27");
											$size28 = odbc_result($rs_size, "size28");
                                            $size29 = odbc_result($rs_size, "size29");
                                            $size30 = odbc_result($rs_size, "size30");
                                            
                                            $size31 = odbc_result($rs_size, "size31");
                                            $size32 = odbc_result($rs_size, "size32");
                                            $size33 = odbc_result($rs_size, "size33");
                                            $size34 = odbc_result($rs_size, "size34");
                                            $size35 = odbc_result($rs_size, "size35");
                                            $size36 = odbc_result($rs_size, "size36");
                                            $size37 = odbc_result($rs_size, "size37");
                                            $size38 = odbc_result($rs_size, "size38");
                                            $size39 = odbc_result($rs_size, "size39");
                                            $size40 = odbc_result($rs_size, "size40");
                                            $size41 = odbc_result($rs_size, "size41");
                                            $size42 = odbc_result($rs_size, "size42");
                                            $size43 = odbc_result($rs_size, "size43");
                                            $size44 = odbc_result($rs_size, "size44");
                                            $size45 = odbc_result($rs_size, "size45");
                                            $size46 = odbc_result($rs_size, "size46");
                                            $size47 = odbc_result($rs_size, "size47");
                                            $size48 = odbc_result($rs_size, "size48");
                                           // $width  = odbc_result($rs_size, "width");
                                        }

                                        $sql_size_h = "SELECT * FROM tbl_released_order_quantity_om_history WHERE order_id=$order_id";
                                        $rs_size_h = odbc_exec($conn_db, $sql_size_h);

                                        while (odbc_fetch_row($rs_size_h)) {
                                            $size_region_h = odbc_result($rs_size_h, "size_region");
                                            $size_h23 = odbc_result($rs_size_h, "size23");
											$size_h24 = odbc_result($rs_size_h, "size24");
                                            $size_h25 = odbc_result($rs_size_h, "size25");
											$size_h26 = odbc_result($rs_size_h, "size26");
											$size_h27 = odbc_result($rs_size_h, "size27");
											$size_h28 = odbc_result($rs_size_h, "size28");
                                            $size_h29 = odbc_result($rs_size_h, "size29");
                                            $size_h30 = odbc_result($rs_size_h, "size30");
                                            $size_h31 = odbc_result($rs_size_h, "size31");
                                            $size_h32 = odbc_result($rs_size_h, "size32");
                                            $size_h33 = odbc_result($rs_size_h, "size33");
                                            $size_h34 = odbc_result($rs_size_h, "size34");
                                            $size_h35 = odbc_result($rs_size_h, "size35");
                                            $size_h36 = odbc_result($rs_size_h, "size36");
                                            $size_h37 = odbc_result($rs_size_h, "size37");
                                            $size_h38 = odbc_result($rs_size_h, "size38");
                                            $size_h39 = odbc_result($rs_size_h, "size39");
                                            $size_h40 = odbc_result($rs_size_h, "size40");
                                            $size_h41 = odbc_result($rs_size_h, "size41");
                                            $size_h42 = odbc_result($rs_size_h, "size42");
                                            $size_h43 = odbc_result($rs_size_h, "size43");
                                            $size_h44 = odbc_result($rs_size_h, "size44");
                                            $size_h45 = odbc_result($rs_size_h, "size45");
                                            $size_h46 = odbc_result($rs_size_h, "size46");
                                            $size_h47 = odbc_result($rs_size_h, "size47");
                                            $size_h48 = odbc_result($rs_size_h, "size48");
                                         //   $h_width  = odbc_result($rs_size_h, "width");
                                         }


                                        /* Size matrix change message END */


                                      /*  if ($shop_order_no_om <> '') {
											$tt='<table>
											<tr>
												<td>Shop Order</td>
												<td><strong>' . $shop_order_no_om . '</strong></td>
												<td>Apex Sales Part</td>
												<td>'.$apex_sales_part_om.'</td>
											</tr>
											<tr>
												<td>Customer</td>
												<td>'.$cust_name_om.'</td>
												<td>Last</td>
												<td>'. $last_om .'</td>
											</tr>
											<tr>
												<td>CD Date</td>
												<td>'.date("d-F-y",strtotime($pwd_date_om)).'</td>
												<td>Quantity</td>
												<td>'.$totalqty_om.'</td>
											</tr>
											<tr>
												<td>PD Date</td>
												<td>' . date("d-F-y",strtotime($fd_date_om)) . '</td>
												<td></td>
											<td></td>
											</tr>
											</table>'; */
                                         //   $email_message.='<br/>Shop Order No. <strong>' . $shop_order_no_om 
										//	. '</strong><br/>Customer:'.$cust_name_om.' <br/>CD Date:'.$pwd_date_om.' <br/> PD Date : <strong>' . $fd_date_om . '</strong><br />';
										
									//	$email_message.=$tt;
                                       
									//   }

                                    $subject = ' ORDER ID ' . $order_id . ' ' . $im_status . ' BY ' . strtoupper($to_name);


                                //    $table_data .="<br><  border=1><tr><th>E From</th><th>Order Id</th><th>Shop Order</th><th>Customer</th><th>Sales Part</th><th>Last</th><th>Cd Date</th><th>PD Date</th><th>Quantity</th><th>Field</th><th>Previous Data</th><th>Changed Data</th></tr>";
/*
 * if($order_status==0){
 * $change_no++;
 * $table_data.="<tr><td>Order Status</td><td> Active </td><td>Cancel</td><tr>";
 * }
 */
if ($order_status_om != $order_status_h) {
$change_no ++;
if ($order_status_om == 1) {
$status_om = 'Active';
} else {
$status_om = 'Cancel';
}
if ($order_status_h == 1) {
$status_h = 'Active';
} else {
$status_h = 'Cancel';
}
//$table_data .= "<tr><td>".$e_from."</td><td>".$order_id."</td><td>".$shop_order_no_om."</td><td>".$cust_name_om."</td><td>".$apex_sales_part_om."</td><td>".$last_om."</td><td>".$pwd_date_om."</td><td>".$fd_date_om."</td><td>".$totalqty_om."</td><td>Order Status</td><td> " . $status_h . " </td><td>" . $status_om . "</td></tr>";
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last','$totalqty','$pwd_date_om','$pd_date','$e_code','Order Status','$status_h','$status_om','$d_time'),";
}

if ($cust_name_om != $cust_name_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Customer','$cust_name_h','$cust_name_om','$d_time'),";
}

if ($cust_po_no_h != $cust_po_no_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Customer PO No','$cust_po_no_h','$cust_po_no_om','$d_time'),";
}
if ($po_ref_no_h != $po_ref_no_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','PO Ref. NO.','$po_ref_no_h','$po_ref_no_om','$d_time'),";
}
if ($order_receive_date_h != $order_receive_date_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Order Receive Date.','$order_receive_date_h','$order_receive_date_OM','$d_time'),";
}
if ($pwd_date_h != $pwd_date_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','CUSTOMER DELIVERY DATE','$pwd_date_h','$pwd_date_om','$d_time'),";
}
if ($fd_date_h != $fd_date_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Planned Delivery Date','$fd_date_h','$fd_date_om','$d_time'),";
}
if ($confirm_status_h != $confirm_status_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Confirmation Status','$confirm_status_h','$confirm_status_om','$d_time'),";
}
if ($PI_no_h != $PI_no_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','PI No.','$PI_no_h','$PI_no_om','$d_time'),";
}

if ($agent_responsible_h != $agent_responsible_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Agent Responsible ','$agent_responsible_h','$agent_responsible_om','$d_time'),";
}

if ($order_type_h != $order_type_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Order Type','$order_type_h','$order_type_om','$d_time'),";
}
if ($Priority_h != $Priority_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Priority','$Priority_h','$Priority_om','$d_time'),";
}
if ($cust_item_no_h != $cust_item_no_om) {
$change_no ++;


$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Customer Item ','$cust_item_no_h','$cust_item_no_om','$d_time'),";
}
if ($apex_sales_part_h != $apex_sales_part_om) {
$change_no ++;



$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Apex Sales Paart','$apex_sales_part_h','$apex_sales_part_om','$d_time'),";
}

if ($old_apex_aritcle_h != $old_apex_aritcle_om) {
$change_no ++;


$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Old Apex Article','$old_apex_aritcle_h','$old_apex_aritcle_om','$d_time'),";
}
if ($last_h != $last_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Last','$last_h','$last_om','$d_time'),";

}
if ($upper_leather_1_h != $upper_leather_1_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper Leather 1','$upper_leather_1_h','$upper_leather_1_om','$d_time'),";

}
if ($upper_leather_2_h != $upper_leather_2_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$sales_part','$cust_name_om','$last','$totalqty','$cd_date','$pd_date','$e_code','Upper Leather 2 ','$upper_leather_2_h','$upper_leather_2_om','$d_time'),";
}
if ($upper_leather_3_h != $upper_leather_3_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','','Upper Leather 3','$upper_leather_3_h','$upper_leather_3_om',''),";

}
if ($upper_leather_4_h != $upper_leather_4_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper Leather 4','$upper_leather_4_h','$upper_leather_4_om','$d_time'),";

}
if ($upper_leather_5_h != $upper_leather_5_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper Leather 5','$upper_leather_5_h','$upper_leather_5_om','$d_time'),";

}
if ($lining_h != $lining_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Lining 1','$lining_h','$lining_om','$d_time'),";

}

if ($lining2_h != $lining2_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Lining 2','$lining2_h','$lining2_om','$d_time'),";

}

if ($outsole_article_h != $outsole_article_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Outsole Article','$outsole_article_h','$outsole_article_om','$d_time'),";


}
if ($socks_h != $socks_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Socks','$socks_h','$socks_om','$d_time'),";

}
if ($pre_shop_order_ref_h != $pre_shop_order_ref_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Previous Shop order Ref.','$pre_shop_order_ref_h','$pre_shop_order_ref_om','$d_time'),";

}
if ($currency_h != $currency_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Currency','$currency_h','$currency_om','$d_time'),";

}

if ($remarks_h != $remarks_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Remarks','$remarks_h','$remarks_om','$d_time'),";

}

if ($totalqty_h != $totalqty_om) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Total Qty','$totalqty_h','$totalqty_om','$d_time'),";

}

if ($price_h != $price_om) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Price','$price_h','$price_om','$d_time'),";

}

if ($sample_order_no_h != $sample_order_no) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SRF No.','$sample_order_no_h','$sample_order_no','$d_time'),";

}

if ($cust_po_date_h != $cust_po_date) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','PO Date','$cust_po_date_h','$cust_po_date','$d_time'),";

}

$season_h = $ord_season_h . $ord_season_year_h;
$season = $ord_season . $ord_season_year;

if ($season_h != $season) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SEASON','$season_h','$season','$d_time'),";

}

if ($SOCKS_LABEL_h != $SOCKS_LABEL) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SOCKS LABEL','$SOCKS_LABEL_h','$SOCKS_LABEL','$d_time'),";

}

if ($SHOE_BOX_h != $SHOE_BOX) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SHOE BOX','$SHOE_BOX_h','$SHOE_BOX','$d_time'),";

}

if ($shoe_box_size_h != $shoe_box_size) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SHOE BOX SIZE','$shoe_box_size_h','$shoe_box_size','$d_time'),";

}

if ($HANG_TAG_h != $HANG_TAG) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','HANG TAG','$HANG_TAG_h','$HANG_TAG','$d_time'),";

}

if ($LEAFLET_h != $LEAFLET) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','LEAFLET','$LEAFLET_h','$LEAFLET','$d_time'),";

}
if ($ANTIFURTO_h != $ANTIFURTO) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','ANTIFURTO ','$ANTIFURTO_h','$ANTIFURTO','$d_time'),";

}

if ($size_region != $size_region_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SIZE REGION ','$size_region_h','$size_region','$d_time'),";


}

if ($stampa_lining1 != $stampa_lining1_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Lining Stampa','$stampa_lining1_h','$stampa_lining1','$d_time'),";

}
if ($stampa_lining2 != $stampa_lining2_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Lining2 Stampa','$stampa_lining2_h','$stampa_lining2','$d_time'),";

}
if ($stampa_upper1 != $stampa_upper1_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper Stampa','$stampa_upper1_h','$stampa_upper1','$d_time'),";

}
if ($stampa_upper2 != $stampa_upper2_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper2 Stampa','$stampa_upper2_h','$stampa_upper2','$d_time'),";

}
if ($stampa_upper3 != $stampa_upper3_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper 3 Stampa','$stampa_upper3_h','$stampa_upper3','$d_time'),";
;
}
if ($stampa_upper4 != $stampa_upper4_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper 4 Stampa','$stampa_upper4_h','$stampa_upper4','$d_time'),";

}
if ($stampa_upper5 != $stampa_upper5_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Upper 5 Stampa ','$stampa_upper5_h','$stampa_upper5','$d_time'),";

}
if ($stampa_socks != $stampa_socks_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Socks Stampa','$stampa_socks_h','$stampa_socks','$d_time'),";

}
if ($stampa_sole != $stampa_sole_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Out Sole Stampa','$stampa_sole_h','$stampa_sole','$d_time'),";

}
if ($wrapping_paper != $wrapping_paper_h) {
$change_no ++;

$table_data11.="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Wrapping Paper','$wrapping_paper_h','$wrapping_paper','$d_time'),";

}

if ($destination != $destination_h) {
    $change_no ++;
    
    $table_data11.="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Destination','$destination_h','$destination','$d_time'),";
    
    }

    if ($model_name != $model_name_h) {
        $change_no ++;
        
        $table_data11.="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Model Name','$model_name_h','$model_name','$d_time'),";
        
    }
    
if ($shoe_filler != $shoe_filler_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Shoe Filler','$shoe_filler_h','$shoe_filler','$d_time'),";

}

if ($pack_assort != $pack_assort_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code',' Packing Assort Image','$pack_assort_h','$pack_assort','$d_time'),";

}

if ($shipment_mode != $shipment_mode_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Shipment Mode','$shipment_mode_h','$shipment_mode','$d_time'),";
}

/*if ($prev_cust_claim != $prev_cust_claim_h) {
$change_no ++;
$table_data .= "<tr><td>" . $shop_order_no_om . "</td><td> Shipment Mode </td><td>" . $prev_cust_claim_h . "</td><td>" . $prev_cust_claim . "</td></tr>";
}*/

if ($prev_claim_qc != $prev_claim_qc_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Previous Claim','$prev_claim_qc_h','$prev_claim_qc','$d_time'),";

}


if ($prev_claim_packing != $prev_claim_packing_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Previous Claim','$prev_claim_packing_h','$prev_claim_packing','$d_time'),";

}

if ($HANG_TAG_3 != $HANG_TAG_3_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','HANG TAG 3','$HANG_TAG_3_h','$HANG_TAG_3','$d_time'),";

}
if ($ANTI_MOULD_STICKER != $ANTI_MOULD_STICKER_h) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','ANTI MOULD STICKER','$ANTI_MOULD_STICKER_h','$ANTI_MOULD_STICKER','$d_time'),";

}

if ($price_change_remarks_h != $price_change_remarks) {
$change_no ++;
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','Price Change Remarks','$price_change_remarks_h','$price_change_remarks','$d_time'),";
}


if ($rda_date_h != $rda_date) {
$change_no ++;

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','RDA Date','$rda_date_h','$rda_date','$d_time'),";

} 


/**
 * size matrix compare *
 */
$size_region = ReturnFieldValue ( "tbl_order_quantity", "order_id=$order_id", "size_region" );

/*
$us_size = 5;
$inc = .5;
for($x = 29; $x <= 48; $x ++) {

if ($x <= 42) {
$inc = .5;
} else {
$inc = 1;
}
if ($size_region == 'US') {
$size = $us_size;
} else {
$size = $x;
}

if (${"size{$x}"} != ${"size_h{$x}"}) {
$change_no ++;
$table_data .= '<tr><td> Size ' . $size . ' </td><td>' . ${"size_h{$x}"} . '</td><td>' . ${"size{$x}"} . '</td><tr>';
}

$us_size = $us_size + $inc;
}
*/

$sr=odbc_exec($conn_db, "SELECT cast(eur as int) as range, $size_region as size FROM tbl_size_range ORDER BY eur");

while (odbc_fetch_row($sr)) {
    # code...
    $x=odbc_result($sr, "range");
    $size=round(odbc_result($sr, "size"),2);

    if (${"size{$x}"} != ${"size_h{$x}"}) {
    $change_no ++;
    //$table_data .= '<tr><td>'.$shop_order_no_om .'</td><td> Size ' . $size . ' </td><td>' . ${"size_h{$x}"} . '</td><td>' . ${"size{$x}"} . '</td></tr>';
  
    $table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','SIZE $size ',' ${"size_h{$x}"} ','${"size{$x}"} ','$d_time'),";
   
    }
}



/**
 * size matrix compare End *
 */
/* Attachment Change */

$QUERY_STRING = "SELECT * FROM tbl_ref_file_path_released WHERE order_id=$order_id  order by field_name";

$rrs_2 = odbc_exec ( $conn_db, $QUERY_STRING );

if (odbc_num_rows ( $rrs_2 ) > 0) {
$table_data .= '<tr>
<th>Apex Sales Part</th>
<th alert-warning>Field</th>
<th alert-danger>File Name</th>
<th alert-success>Status</th>
  </tr>';
$rrs = odbc_exec ( $conn_db, $QUERY_STRING );
while ( odbc_fetch_row ( $rrs ) ) {
$field_name = odbc_result ( $rrs, 'field_name' );
$file_name = odbc_result ( $rrs, 'file_name' );
$file_status = odbc_result ( $rrs, 'status' );
$SQL = "SELECT * FROM tbl_ref_file_path_released_history
WHERE order_id=$order_id
AND field_name='$field_name'
AND file_name='$file_name'
";
$h_rs = odbc_exec ( $conn_db, $SQL );

if (odbc_num_rows ( $h_rs ) > 0) {
$hh_rs = odbc_exec ( $conn_db, $SQL );
while ( odbc_fetch_row ( $hh_rs ) ) {
$file_status_h = odbc_result ( $hh_rs, 'status' );
if ($file_status_h != $file_status) {
$change_no ++;
//$table_data .= "<tr><td>".$e_from."</td><td>".$order_id."</td><td>".$shop_order_no_om."</td><td>".$cust_name_om."</td><td>".$apex_sales_part_om."</td><td>".$last_om."</td><td>".$pwd_date_om."</td><td>".$fd_date_om."</td><td>".$totalqty_om."</td><td>File: " . $field_name . " </td><td> File :" . $file_name . "</td></td><td>Removed</td></tr>";

$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','','File Name','$file_name','Removed','$d_time'),";
}
}
} else {
$change_no ++;
//$table_data .= "<tr><td>".$e_from."</td><td>".$order_id."</td><td>".$shop_order_no_om."</td><td>".$cust_name_om."</td><td>".$apex_sales_part_om."</td><td>".$last_om."</td><td>".$pwd_date_om."</td><td>".$fd_date_om."</td><td>".$totalqty_om."</td><td>" . $field_name . " </td><td>New File: " . $file_name . "</td></td><td>Added</td></tr>";
$table_data11 .="('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','','File Name','$file_name','Added',''),";
}
}

}


                                        /* Attachment change End */

                                    //    $table_data.="</table>"; 
                                     //$table_data11 = $table_data11;
                                    // 
                                    }
                                //$table_data_info = "('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','No Changes','No Changes','No Changes','$d_time')";
                                    if ($change_no > 0) {

                                        $imp_data = rtrim($table_data11,",");

                                    } else {
                                     //   $table_data.="<br /><strong>Without Any Changes.</strong>";

                                     $imp_data = "('$to','$order_id','$subject','$email_message','$shop_order_no_om','$apex_sales_part_om','$cust_name_om','$last_om','$totalqty_om','$pwd_date_om','$fd_date_om','$e_code','No Changes','No Changes','No Changes','$d_time')";

                                    }


                            //        $email_message.='
//  <br>
// <br>
// To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
// <br>
// <i> This email does not considered change(s) in Reference Attachment and Size Matrix, but total quantity counted. </i>
// <br>
// <br>
// Thanks.<br>
// Order Management System
// <br/>

// <br/>
// <i>*** This is system generated notification. Please do not reply. ***</i> 
//'
;

                                

//  $email_message;
                                
  //$imp_data = $table_data11;
  



                                    /* Store email */

                                  

      $SQL = "INSERT INTO [tbl_email_ib]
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

                                    //odbc_exec($conn_db, $SQL);
        
        //change data in another table for PP notification SKB-25102022
     //   $table_data =  rtrim($table_data, ","); 
    //    echo $table_data;  

    

    $skb = "Insert into [tbl_ib_email_change_data_info] ([e_from]
    ,[order_id]
    ,[e_sub]
    ,[e_body]
    ,[shop_order]
    ,[sales_part]
    ,[customer]
    ,[last]
    ,[totalqty]
    ,[cd_date]
    ,[pd_date]
    ,[e_code]
    ,[field]
    ,[previous_data]
    ,[change_data]
    ,[entry_date])
        VALUES
     $imp_data ";
     

        odbc_exec($conn_db, $skb);
        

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
      ,'$d_time')";

                                //    while (odbc_fetch_row($rs)) {
                                 //       $e_user_id = odbc_result($rs, 'user_id');
                                 //      $e_user_email = odbc_result($rs, 'user_email');
                                //    }
                                //        $value.=" (
     //   '$e_code'
    //    ,'$e_user_email'
    //   ,'$e_user_id'
    //   ,1
    //    ,'$d_time'),";
                                   

                                //    $value = rtrim($value, ",");

                                    $Query = "INSERT INTO [tbl_email_status_ib]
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

                                //    e_mail($cc, $to, $subject, $email_message);
                                }
		//PP change management ends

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
                                    //$headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
                                //    $headers .= 'Bcc: girish@apexfootwearltd.com' . "\r\n";
                                    $headers .= 'MIME-Version: 1.0' . "\r\n";
                                    $headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
                                    $ok = @mail($email_to, $email_subject, $email_message, $headers);

                                    if ($ok) {
                                        return true;
                                    } else {
                                        return false;
                                    }
                                }
                                ?>

                                <script type="text/javascript">
                                     function roundNumber(num, scale) {
                                          if(!("" + num).includes("e")) {
                                            return +(Math.round(num + "e+" + scale)  + "e-" + scale);
                                          } else {
                                            var arr = ("" + num).split("e");
                                            var sig = ""
                                            if(+arr[1] + scale > 0) {
                                              sig = "+";
                                            }
                                            return +(Math.round(+arr[0] + "e" + sig + (+arr[1] + scale)) + "e-" + scale);
                                          }
                                        }


                                   $(document).ready(function(){
                                        $("#cust_item_no").on("change",function(){
                                            var cust_item_no = $("#cust_item_no").val();
                                            $.ajax({
                                                url:"autofill.php",
                                                type: "get",
                                                data : {cust_item_no : cust_item_no},
                                              //  datType:"JSON",
                                                success:function(result){
                                                   // alert(result);
                                                  // console.log(result);
                                                   $("#model_name").val(result); // ✅ Access correct key
                                                },
                                                error: function (xhr, status, error) {
                                                    console.error("AJAX Error:", status, error);
                                                }

                                            })
                                        });
                                   });

                                   $(document).ready(function(){
									$("#ehd_date").on("change ",function(){
									var edate  = $("#ehd_date").val();
									var date = new Date(edate);

									//console.log(date);
									var res = $("#week_number").innerHTML =(getWeekOfMonth(date));
									//console.log(res);
									function getWeekOfMonth(date) {
										let adjustedDate = date.getDate()+ date.getDay();
										let prefixes = ['0', '1', '2', '3', '4', '5'];
										return (parseInt(prefixes[0 | adjustedDate / 7])+1);
									}
									$("#week_number").html(res);
									//console.log(res);

									});
									});
									$(document).ready(function(){
									$("#chd_date").on("change ",function(){
									var cdate  = $("#chd_date").val();
									var date = new Date(cdate);

									//console.log(date);
									var res = $("#week_number_chd").innerHTML =(getWeekOfMonth(date));
									//console.log(res);
									function getWeekOfMonth(date) {
										let adjustedDate = date.getDate()+ date.getDay();
										let prefixes = ['0', '1', '2', '3', '4', '5'];
										return (parseInt(prefixes[0 | adjustedDate / 7])+1);
									}
									$("#week_number_chd").html(res);
									//console.log(res);

									});

                                    // $("body").on("change","#cust",function(){
                                    //     var cust_id = $("#cust").val();
                                    //     var cust_name = $("#cust_name").val();

                                    //     if(cust_id==2){
                                    //         alert("Dorchi thik ache");
                                    //     }

                                    //     if(cust_name=="ABC MART KOREA INC"){
                                    //         alert("Dorchi name thik ache");
                                    //     }
                                    // })
									});
                                   
                                   function GetDetail(str) {
                    if (str.length == 0) {
                      //  document.getElementById("apex_sales_part").value = "";
                        document.getElementById("cust_item_no").value = "";
                        document.getElementById("part_color").value = "";
                        document.getElementById("last").value = "";
                        document.getElementById("ue_24").value = "";
                        document.getElementById("ue_25").value = "";
                        document.getElementById("ue_26").value = "";
                        document.getElementById("ue_27").value = "";
                        document.getElementById("ue_28").value ="";
						document.getElementById("ue_29").value = "";
						document.getElementById("ue_30").value = "";
						document.getElementById("ue_31").value = "";
						document.getElementById("ue_32").value = "";
						document.getElementById("ue_33").value = "";
						document.getElementById("ue_34").value = "";
						document.getElementById("ue_35").value = "";
						document.getElementById("ue_36").value = "";
						document.getElementById("ue_37").value = "";
						document.getElementById("ue_38").value = "";
						document.getElementById("ue_39").value = "";
						document.getElementById("ue_40").value = "";
						document.getElementById("ue_41").value = "";
						document.getElementById("ue_42").value = "";
						document.getElementById("ue_43").value = "";
						document.getElementById("ue_44").value = "";
						document.getElementById("ue_45").value = "";
						document.getElementById("ue_46").value = "";
						document.getElementById("ue_47").value = "";
						document.getElementById("ue_48").value = "";
						document.getElementById("pcb_24").value = "";
						document.getElementById("pcb_25").value = "";
						document.getElementById("pcb_26").value = "";
						document.getElementById("pcb_27").value = "";
						document.getElementById("pcb_28").value = "";
						document.getElementById("pcb_29").value = "";
						document.getElementById("pcb_30").value = "";
						document.getElementById("pcb_31").value = "";
						document.getElementById("pcb_32").value = "";
						document.getElementById("pcb_33").value = "";
						document.getElementById("pcb_34").value = "";
						document.getElementById("pcb_35").value = "";
						document.getElementById("pcb_36").value = "";
						document.getElementById("pcb_37").value = "";
						document.getElementById("pcb_38").value = "";
						document.getElementById("pcb_39").value = "";
						document.getElementById("pcb_40").value = "";
						document.getElementById("pcb_41").value = "";
						document.getElementById("pcb_42").value = "";
						document.getElementById("pcb_43").value = "";
						document.getElementById("pcb_44").value = "";
						document.getElementById("pcb_45").value = "";
						document.getElementById("pcb_46").value = "";
						document.getElementById("pcb_47").value = "";
						document.getElementById("pcb_48").value = "";
						document.getElementById("price").value = "";
						
				
						
						
               
                return;
            }
            else {
  
                // Creates a new XMLHttpRequest object
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
  
                    // Defines a function to be called when
                    // the readyState property changes
                    if (this.readyState == 4 && 
                            this.status == 200) {
                          
                        // Typical action to be performed
                        // when the document is ready
                        var myObj = JSON.parse(this.responseText);
                        
  
                        // Returns the response data as a
                        // string and store this array in
                        // a variable assign the value 
                        // received to first name input field
                          
                    //    document.getElementById("apex_sales_part").value = myObj[0];
                          
                        // Assign the value received to
                        // last name input field
                        document.getElementById(
                            "cust_item_no").value = myObj[1];
                       
                        document.getElementById(
                            "part_color").value = myObj[2];
							
						document.getElementById(
                            "last").value = myObj[3];
						
						document.getElementById("ue_24").value = myObj[4];
						document.getElementById("ue_25").value = myObj[5];
						document.getElementById("ue_26").value = myObj[6];
						document.getElementById("ue_27").value = myObj[7];
						document.getElementById("ue_28").value = myObj[8];
						document.getElementById("ue_29").value = myObj[9];
						document.getElementById("ue_30").value = myObj[10];
						document.getElementById("ue_31").value = myObj[11];
						document.getElementById("ue_32").value = myObj[12];
						document.getElementById("ue_33").value = myObj[13];
						document.getElementById("ue_34").value = myObj[14];
						document.getElementById("ue_35").value = myObj[15];
						document.getElementById("ue_36").value = myObj[16];
						document.getElementById("ue_37").value = myObj[17];
						document.getElementById("ue_38").value = myObj[18];
						document.getElementById("ue_39").value = myObj[19];
						document.getElementById("ue_40").value = myObj[20];
						document.getElementById("ue_41").value = myObj[21];
						document.getElementById("ue_42").value = myObj[22];
						document.getElementById("ue_43").value = myObj[23];
						document.getElementById("ue_44").value = myObj[24];
						document.getElementById("ue_45").value = myObj[25];
						document.getElementById("ue_46").value = myObj[26];
						document.getElementById("ue_47").value = myObj[27];
						document.getElementById("ue_48").value = myObj[28];
						document.getElementById("pcb_24").value = myObj[29];
						document.getElementById("pcb_25").value = myObj[30];
						document.getElementById("pcb_26").value = myObj[31];
						document.getElementById("pcb_27").value = myObj[32];
						document.getElementById("pcb_28").value = myObj[33];
						document.getElementById("pcb_29").value = myObj[34];
						document.getElementById("pcb_30").value = myObj[35];
						document.getElementById("pcb_31").value = myObj[36];
						document.getElementById("pcb_32").value = myObj[37];
						document.getElementById("pcb_33").value = myObj[38];
						document.getElementById("pcb_34").value = myObj[39];
						document.getElementById("pcb_35").value = myObj[40];
						document.getElementById("pcb_36").value = myObj[41];
						document.getElementById("pcb_37").value = myObj[42];
						document.getElementById("pcb_38").value = myObj[43];
						document.getElementById("pcb_39").value = myObj[44];
						document.getElementById("pcb_40").value = myObj[45];
						document.getElementById("pcb_41").value = myObj[46];
						document.getElementById("pcb_42").value = myObj[47];
						document.getElementById("pcb_43").value = myObj[48];
						document.getElementById("pcb_44").value = myObj[49];
						document.getElementById("pcb_45").value = myObj[50];
						document.getElementById("pcb_46").value = myObj[51];
						document.getElementById("pcb_47").value = myObj[52];
						document.getElementById("pcb_48").value = myObj[53];
						document.getElementById("price").value = myObj[54]
						
						
						
                      
                    }
                };
  
                // xhttp.open("GET", "filename", true);
                xmlhttp.open("GET", "autofill2.php?style_name=" + str, true);
                  
                // Sends the request to the server
                xmlhttp.send();
            }
        }

                                    $(function ()
                                    {
                             


                                 $("body").on("change",".get_cust_comm_dtls",function(){
                                                var season=$("#ord_season").val();
                                                var season_year=$("#ord_season_year").val();
                                                var cust=$("#cust option:selected").text();

                                                if(cust==""){
                                                   cust=$("#cust").val();
                                                }

                                                var customer_price=$("#price").val();
                                               
                                                var price=parseFloat(customer_price);
                                                $("#customer_price").val(customer_price);
                                                $("#adjusted_price").val(customer_price);

                                                if((season=="") || (season_year=="") || (cust=="")){

                                                }else{
                                                 
                                                $.ajax({
                                                    url:"include/order/commission_setup.php",
                                                    data:{token:"get_cust_commission_ncd",season:season, season_year:season_year, cust_code:cust},
                                                    datType:"JSON",
                                                    success:function(result){

                                                        if(IsJsonString(result)==false){
                                                            console.log(result);
                                                        }else{

                                                            var   ob = JSON.parse(result);
                                                            var obj= ob[0];
                                                            var total=100;
                                                        
                                                            var row="";
                                                            var adjusted=0;
                                                        if(obj["ncd_percent"]>0)
                                                          row+='<tr><th>'+obj["ncd"]+'</th><td>'+obj["ncd_percent"]+'</td></tr>';
                                                        if(obj["comm1_percent"]>0)
                                                          row+='<tr><th>'+obj["comm1"]+'</th><td>'+obj["comm1_percent"]+'</td></tr>';
                                                        if(obj["comm2_percent"]>0)
                                                          row+='<tr><th>'+obj["comm2"]+'</th><td>'+obj["comm2_percent"]+'</td></tr>';
                                                        if(obj["comm3_percent"]>0)
                                                          row+='<tr><th>'+obj["comm3"]+'</th><td>'+obj["comm3_percent"]+'</td></tr>';
                                                        if(obj["comm4_percent"]>0)
                                                          row+='<tr><th>'+obj["comm4"]+'</th><td>'+obj["comm4_percent"]+'</td></tr>';
                                                        if(obj["comm5_percent"]>0)
                                                          row+='<tr><th>'+obj["comm5"]+'</th><td>'+obj["comm5_percent"]+'</td></tr>';
                                                          
                                                                price= price-((obj["effective_percent"]/100)*price);

                                                            $("#comm_details").html(row);
                                                            $("#adjusted_price").val(roundNumber(price,2));
                                                           
                                                            $("#effectiv_percent").val(roundNumber(obj["effective_percent"],2));

                                                        }
                                                    }
                                                })
                                            }

                                            });
                                        // Get Cust Commission End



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



                                        // search order end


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
                                            $('#order_details').hide();

                                            $.ajax({
                                                url: "include/order/im_order.php",
                                                type: "get",
                                                data: {order_id: q, user_id: user_id},
                                                beforeSend:function(){
                                                    $('#order_details').fadeIn('first');
                                                     $(".results").html('<i class="fa fa-spinner fa-spin"></i>Loading....');
                                                },
                                                success: function (data) {
                                                    if (q) {
                                                        $("#order_details").html(data);
                                                        $('#order_details').fadeIn('first');
                                                    } else {
                                                        $(".results").html("");
                                                    }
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

                                            $.get("include/order/order_search_result.php?" + input, function (data) {
                                                if (q) {
                                                    $("#search_result").html(data);
                                                    $('#result_order_details').fadeIn();
                                                } else {

                                                    $("#search_result").html("");

                                                }
                                            });


                                        }, 1500);

            function disableEnterKey(x) {

                                        }


                                        $("#po_ref_no").on("blur", function () {
                                            var po_ref_no = $(this).val();
                                            var ord_season = $("#ord_season").val();
                                            var ord_season_year = $("#ord_season_year").val();
                                            var d = {token: "check_po_ref", po_ref_no: po_ref_no, ord_season: ord_season, ord_season_year: ord_season_year};
                                            console.log(d);
                                            $.ajax({
                                                url: "include/order/function_order.php"
                                                , data: d
                                                , success: function (data) {
                                                    if(data!=""){
                                                        alert(data);
                                                        $(this).focus();
                                                    }
                                                }
                                            });

                                        });


                                        $('#srf_no').change(function () {
                                            //$('body').on('change','#srf_no',function(){	
                                            var input = $(this).val();
                                            //console.log(input);
                                            $('#sample_approval').val('');
                                            $('#sample_remarks').val('');
                                            $('#bom_info').html();
                                            $.ajax({
                                                url: 'ajax_srf_no.php',
                                                type: 'POST',
                                                data: {name: input},
                                                beforeSend: function () {
                                                    // $('#msg').show();
                                                    $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');

                                                },
                                                dataType: 'json',
                                                success: function (data) {
                                                    if (data == 0) {
                                                        alert("SRF No " + input + " is not valid. ");
                                                    } else {



                                                        if (data != null) {

                                                            var sample_order_id = data.sample_order_id;
                                                            var approval_status = data.approval;
                                                            var rremarks = '';
                                                            var rremarks1 = data.remarks;
                                                            var rremarks2 = data.remarks2;
                                                            var rremarks3 = data.remarks3;
                                                            var group_no = data.group_no;
															
															console.log(data);

                                                            if (rremarks1 != null && rremarks1 != '') {
                                                                rremarks = rremarks + " (1) " + rremarks1;
                                                            }
                                                            if (rremarks2 != null && rremarks2 != '') {
                                                                rremarks = rremarks + " (2) " + rremarks2;
                                                            }
                                                            if (rremarks3 != null && rremarks3 != '') {
                                                                rremarks = rremarks + " (3) " + rremarks3;
                                                            }
                                                            if (approval_status == null) {
                                                                approval_status = '';
                                                            }
                                                            $('#sample_approval').val(approval_status);
                                                            $('#sample_remarks').val(rremarks);
                                                            $('#sample_order_id_show').html(sample_order_id);
                                                          //  $('#group_no').html(group_no);
                                                            if (data.bom_status == 'RELEASED') {
                                                                $('#bom_info').html('PENDING');
                                                            } else {
                                                                $('#bom_info').html(data.bom_status);
                                                            }


                                                            var sql = $('#sql').val();

                                                            if (sql== 'order_submit') {

                                                                if ($('#material_from_srf').is(':checked') == true) {

                                                                   $('#upper_leather_1').val(data.upper_Leather_1);
																   
																	
											
										
                                                                    $('#upper_leather_2').val(data.upper_Leather_2);
                                                                    $('#upper_leather_3').val(data.upper_Leather_3);
                                                                    $('#upper_leather_4').val(data.upper_Leather_4);
                                                                    $('#upper_leather_5').val(data.upper_Leather_5);

                                                                    $('#lining').val(data.lining_1);
                                                                    $('#lining2').val(data.lining_2);

                                                                    $('#apex_sales_part').val(data.apex_sales_part);
                                                                    $('#old_apex_aritcle').val(data.old_apex_aritcle);
                                                                    $('#last').val(data.last);

                                                                     var img_src="article_image/"+data.apex_sales_part+".jpg";
                                                                        $('#article_pic').attr('src', img_src);
                                                                        $('#article_pic').closest("a").attr("href",img_src);



                                                                    $('#socks').val(data.socks);
                                                                    $('#outsole_article').val(data.sole);
                                                                } else {
                                                                    $('#sample_approval').val('');
                                                                    $('#sample_remarks').val('');


                                                                    $('#upper_leather_1').val('');
                                                                    $('#upper_leather_2').val('');
                                                                    $('#upper_leather_3').val('');
                                                                    $('#upper_leather_4').val('');
                                                                    $('#upper_leather_5').val('');

                                                                    $('#lining').val('');
                                                                    $('#lining2').val('');

                                                                    $('#socks').val('');
                                                                    $('#outsole_article').val('');


                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            });

                                        });

                                        $('#material_from_srf').change(function () {
                                            if ($(this).is(':checked') == true) {
                                                var input = $('#srf_no').val();
                                                $.ajax({
                                                    url: 'ajax_srf_no.php', // get data from sample
                                                    type: 'POST',
                                                    data: {name: input},
                                                    dataType: 'json',
                                                    beforeSend: function () {
                                                        $('#msg').show();
                                                        $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');

                                                    },
                                                    success: function (data) {
                                                        $('#msg').hide();
                                                        console.log(data);
                                                        if (data != null) {

                                            $('#upper_leather_1').val(data.upper_Leather_1);
											$("#upper_leather_1").ready(function(){
										     var str =$('#upper_leather_1').val();
											//alert(str);
											console.log(str);
											if( (str.indexOf("BLACK")>-1) || (str.indexOf("BLK")>-1)){
												$("#wrapping_paper").val("BLACK");
											}else{
												 $("#wrapping_paper").val("BROWN");
											};
											});
										
											
                                                            $('#upper_leather_2').val(data.upper_Leather_2);
                                                            $('#upper_leather_3').val(data.upper_Leather_3);
                                                            $('#upper_leather_4').val(data.upper_Leather_4);
                                                            $('#upper_leather_5').val(data.upper_Leather_5);

                                                            $('#lining').val(data.lining_1);
                                                            $('#lining2').val(data.lining_2);

                                                            $('#apex_sales_part').val(data.apex_sales_part);

                                                            $.ajax({
                                                                    url: "GroupNo_Automation.php",
                                                                    type: "POST",
                                                                    data: { apex_sales_part: data.apex_sales_part },
                                                                    dataType: "json",
                                                                    success: function(response) {
                                                                        console.log("Response" + response.group);
                                                                        if (response && response.group !== undefined) {
                                                                            if (response.group == "Group") {
                                                                                // fallback to group_no from the first response
                                                                                $('#group_no').val(data.group_no || "");
                                                                            } else {
                                                                                $('#group_no').val(response.group);
                                                                            }
                                                                        } else {
                                                                            // fallback if no group found
                                                                            $('#group_no').val(data.group_no || "");
                                                                        }
                                                                    },
                                                                    error: function(xhr, status, error) {
                                                                        console.error("AJAX Error:", error);
                                                                    }
                                                                });

                                                            
                                                            $('#old_apex_aritcle').val(data.old_apex_aritcle);
                                                            $('#last').val(data.last);

                                                            $('#stampa_upper1').val(data.stampa_upper1);
                                                            $('#stampa_upper2').val(data.stampa_upper2);
                                                            $('#stampa_upper3').val(data.stampa_upper3);
                                                            $('#stampa_upper4').val(data.stampa_upper4);
                                                            $('#stampa_upper5').val(data.stampa_upper5);

                                                            $('#stampa_lining1').val(data.stampa_lining1);
                                                            $('#stampa_lining2').val(data.stampa_lining2);

                                                            $('#stampa_socks').val(data.stampa_socks);
                                                            $('#stampa_sole').val(data.stampa_sole);

                                                            $('#socks').val(data.socks);
                                                            $('#outsole_article').val(data.sole);
                                                        } else {
                                                            $('#upper_leather_1').val('');
                                                            $('#upper_leather_2').val('');
                                                            $('#upper_leather_3').val('');
                                                            $('#upper_leather_4').val('');
                                                            $('#upper_leather_5').val('');

                                                            $('#stampa_upper1').val('');
                                                            $('#stampa_upper2').val('');
                                                            $('#stampa_upper3').val('');
                                                            $('#stampa_upper4').val('');
                                                            $('#stampa_upper5').val('');

                                                            $('#stampa_lining1').val('');
                                                            $('#stampa_lining2').val('');

                                                            $('#stampa_socks').val('');
                                                            $('#stampa_sole').val('');

                                                            $('#lining').val('');
                                                            $('#lining2').val('');

                                                            $('#socks').val('');
                                                            $('#outsole_article').val('');
                                                            

                                                        }
                                                    }
                                                });
                                            } else {

                                                $('#upper_leather_1').val('');
                                                $('#upper_leather_2').val('');
                                                $('#upper_leather_3').val('');
                                                $('#upper_leather_4').val('');
                                                $('#upper_leather_5').val('');

                                                $('#lining').val('');
                                                $('#lining2').val('');

                                                $('#socks').val('');
                                                $('#outsole_article').val('');

                                                $('#stampa_upper1').val('');
                                                $('#stampa_upper2').val('');
                                                $('#stampa_upper3').val('');
                                                $('#stampa_upper4').val('');
                                                $('#stampa_upper5').val('');

                                                $('#stampa_lining1').val('');
                                                $('#stampa_lining2').val('');

                                                $('#stampa_socks').val('');
                                                $('#stampa_sole').val('');
                                                $('#group_no').html('');
                                            }


                                        });


                                        $('#article').change(function () {
                                            var src = $(this).val();
                                            $("#last").val(src);

                                             var img_src="article_image/"+$(this).val()+".jpg";
                                                                        $('#article_pic').attr('src', img_src);
                                                                        $('#article_pic').closest("a").attr("href",img_src);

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

									$('body').on("focusout","#apex_sales_part",function(){
														var src = $(this).val();

														$("#last").val(src);

															 $.ajax({                                      
																  url: 'ajax.php',                  //the script to call to get data          
																  type:'POST',
																 data:  { name:src, chk:"last" },          //you can insert url argumnets here to pass to api.php
																								   //for example "id=5&parent=6"
																  dataType: 'json',                //data format      
																  success: function(data)          //on recieve of reply
																  {
																	  
																	  
																	var x = data.old;           //get name
																	var y = data.rtnlast;           //get name
																	var lseason= data.seasonoflast;
																	$("#old_apex_aritcle").val(x);
																	$("#last").val(y);
																	$("#season_of_last").html(lseason);
																	console.log(lseason);
                                                                    
																	
																  } 
																  
																});	
																
																// Group Check
																
																
															//	var s=$('#current_season').val();
																	
																var season= $("#season").val();
																var season_year= $("#season_year").val();
																var s=season+season_year;
							
																
																$.ajax({
																	url:"include/season.php",
																	type:"POST",
																	data:{token:"article_group_check",article:src, current_season:s},
																	success:function(result){
																		var x= $.trim(result);
																		document.getElementById('group_no').value=x;
																		console.log(x);
																	}
																	
																})
															
													});
													
			


                                        $('#cd_date').datepicker({
                                            format: "yyyy-mm-dd"
                                        }).on('changeDate', function () {
                                            $('#cd_date')[0].focus();
                                            $(this).datepicker("hide");
                                        });


                                        $('#cd_date').keypress(function (event) {
                                            if (event.keyCode == 9 || event.keyCode == 13)
                                                $('#cd_date').datepicker('hide');
                                        });


                                        /* $('#cust_po_date').datepicker({
                                            format: "yyyy-mm-dd"
                                        }).on('changeDate', function () {
                                            $('#cust_po_date')[0].focus();
                                            $(this).datepicker("hide");
                                            $('#cd_date').val($(this).val());

                                            var po_date = $(this).val();

                                            season_cal(po_date)


                                        });
										 */
										
										
										$("#cust_po_date").datepicker( {
										 dateFormat: 'yy-mm-dd',
										 onSelect:function(date) {
											 $('#cd_date').val(date);
											 season_cal(date);

										 }
										});

                                        function season_cal(po_date) {

                                            var year = parseInt((po_date.substr(2, 4)));
                                            var month = parseInt((po_date.substr(5, 2)));
                                            if (month > 3 && month < 10) {
                                                var season = "AW";
                                            } else {
                                                var season = "SS";
                                            }

                                            if (month > 9 && month <= 12) {
                                                year = year + 1;
                                            }
                                            var totalSeason = season + year;

                                            $('#ord_season').val(season);
                                            $('#ord_season_year').val(year);

                                        }



                                        $('#cust_po_date').on('change', function () {
                                            var po_date = $(this).val();
                                        });


                                        $('#cust_po_date').keypress(function (event) {
                                            if (event.keyCode == 9 || event.keyCode == 13)
                                                $('#cust_po_date').datepicker('hide');
                                            $('#cd_date').val($(this).val());
                                        });



                                        $('#cwd_date').datepicker({
                                            format: "yyyy-mm-dd"
                                        }).on('changeDate', function (ev) {
                                            $('#cwd_date')[0].focus();
                                            $(this).datepicker("hide");

                                        });


                                        $('#cwd_date').keypress(function (event) {
                                            if (event.keyCode == 9 || event.keyCode == 13)
                                                $('#cwd_date').datepicker('hide');
                                        });


                                        $('#order_receive_date').datepicker({
                                            format: "yyyy-mm-dd"
                                        }).on('changeDate', function (ev) {
                                            $('#order_receive_date')[0].focus();
                                            $(this).datepicker("hide");
                                        });


                                        $('#order_receive_date').keypress(function (event) {
                                            if (event.keyCode == 9 || event.keyCode == 13)
                                                $('#order_receive_date').datepicker('hide');
                                        });


                                        $('#date_from').datepicker({
                                            format: 'yyyy-mm-dd'
                                        }).on('changeDate', function (ev) {
                                            $('#date_from')[0].focus();
                                            $(this).datepicker("hide");
                                        });


                                        $('#cust').focus();

                                        var cust_sl = $('#cust_sl').val();

                                        //label_tag_info(cust_sl); // get label and hang-tag information

                                        $('#cust').change(function () {
                                            var cust_sl = $(this).val();

                                            $("#cust_name").val(cust_sl);
                                            $("#apex_code").val(cust_sl);

                                            label_tag_info(cust_sl); // get label and hang-tag information

                                            $.ajax({
                                                url: 'ajax_cust.php',
                                                type: 'POST',
                                                data: {name: cust_sl},
                                                dataType: 'json',
                                                success: function (data) {
                                                    if (data) {

                                                        var agent = data.agent_responsible;
                                                        var currency = data.currency;
                                                        var size_region = data.size_region;
                                                        var sample_cat = data.sample_cat;
                                                        $('#agent_responsible').val(agent);
                                                        $('#currency').val(currency);
                                                        $('#sample_cat').val(sample_cat);

                                                        if ($('#size_region1').val() == size_region) {
                                                            $("#size_region1").prop("checked", true)
                                                        }
                                                        if ($('#size_region2').val() == size_region) {
                                                            $("#size_region2").prop("checked", true)
                                                        }
                                                    }
                                                }
                                            });

                                        });
                                        $('#cust_name').change(function () {
                                            var cust_sl = $(this).val();
                                            $("#cust").val(cust_sl);
                                            $("#apex_code").val(cust_sl);
                                            label_tag_info(cust_sl); // get label and hang-tag information
                                            $.ajax({
                                                url: 'ajax_cust.php',
                                                type: 'POST',
                                                data: {name: cust_sl},
                                                dataType: 'json',
                                                success: function (data) {
                                                    if (data) {

                                                        var agent = data.agent_responsible;
                                                        var currency = data.currency;
                                                        var size_region = data.size_region;
                                                        var sample_cat = data.sample_cat;
                                                        $('#agent_responsible').val(agent);
                                                        $('#currency').val(currency);
                                                        $('#sample_cat').val(sample_cat);

                                                        if ($('#size_region1').val() == size_region) {
                                                            $("#size_region1").prop("checked", true)
                                                        }
                                                        if ($('#size_region2').val() == size_region) {
                                                            $("#size_region2").prop("checked", true)
                                                        }
                                                    }
                                                }
                                            });


                                        });
                                        

                                        $('#cust').on('keyup change', function () {
                                            var cust_name = $("#cust_name").val();

                                            console.log("Cust name:", cust_name);
                                            alert("Cust name: " + cust_name);

                                            if (cust_name === '287') {
                                                $("#site").val('JTUNT');
                                            } else {
                                                $("#site").val('UNIT1');
                                            }
                                        });
                                        $('#cust_name').change (function () {
                                            var cust = $("#cust").val();
                                            alert("Dhoreci");
                                            alert(cust)
                                            if (cust === '287') {
                                                $("#site").val('JTUNT');
                                            } else {
                                                $("#site").val('UNIT1');
                                            }
                                        });


                                        



                                        function label_tag_info(cust_sl) {
                                            $('#HANG_TAG').html('');
                                            $('#SOCKS_LABEL').html('');
                                            $('#SHOE_BOX').html('');
                                            $('#HANG_TAG_2').html('');
                                            $("#ANTI_MOULD_STICKER").html('');

                                            $.ajax({
                                                url: 'include/order/ajax_label_packing_info.php',
                                                type: 'GET',
                                                data: {sl: cust_sl, token: 'label_tag_info'},
                                                dataType: 'json',
                                                success: function (result) {

                                                    var socks_label;
                                                    jQuery.each(result.socks_label, function (i, v) {
                                                        socks_label += '<option value="' + v + '">' + v + '</option>';

                                                    });

                                                    var shoe_box;
                                                    jQuery.each(result.shoe_box, function (i, v) {
                                                        shoe_box += '<option value="' + v + '">' + v + '</option>';

                                                    });
                                                    var hang_tag;
													 hang_tag += '<option value="N/A">N/A</option>';
                                                    jQuery.each(result.hang_tag, function (i, v) {
                                                        hang_tag += '<option value="' + v + '">' + v + '</option>';

                                                    });

                                                    var anti_Mould="";

                                                    jQuery.each(result.anit_mould, function (i, v) {
                                                        anti_Mould += '<option value="' + v + '">' + v + '</option>';

                                                    });
                                                    
                                                       /* anti_Mould += '<option value="' + result.anit_mould + '">' + result.anit_mould + '</option>';*/

                                                    anti_Mould += '<option value="N/A">N/A</option>';

                                                    $('#HANG_TAG').append(hang_tag);
                                                    $('#HANG_TAG_2').append(hang_tag);
                                                    $('#SOCKS_LABEL').append(socks_label);
                                                    $('#SHOE_BOX').append(shoe_box);
                                                    $('#ANTI_MOULD_STICKER').append(anti_Mould);

                                                }
                                            });

                                        }
										
										
										$("#upper_leather_1").on('change',function(){
											var str=$("#upper_leather_1").val();

											//alert(str);
											console.log(str);
											if( (str.indexOf("BLACK")>-1) || (str.indexOf("BLK")>-1)){
												$("#wrapping_paper").val("BLACK");
											}else{
												 $("#wrapping_paper").val("BROWN");
											}
											}); 
											
									//Previous wrapping paper by shoe box		
																					
			                    /*     $('#SHOE_BOX').on('change',function(){
                                          var show_box=$(this).val();
                                          var cust_sl = $('#cust_name').val();
                                         
                                            $.ajax({
                                                url: 'include/order/ajax_label_packing_info.php',
                                                type: 'GET',
                                                data: {sl: cust_sl,show_box:show_box , token: 'wrapping_paper_info'},
                                                success: function (result) {
                                                    console.log(result);
                                                    if(result==0){
                                                        var str=$("#upper_leather_1").val();
                                                        console.log(str);
                                                        if( (str.indexOf("BLACK")>-1) || (str.indexOf("BLK")>-1)){
                                                            $("#wrapping_paper").val("BLACK");
                                                        }else{
                                                             $("#wrapping_paper").val("BROWN");
                                                        }
                                                    }else{
                                                        $("#wrapping_paper").val(result);
                                                    }
                                                }
                                            });
                                        });  */


                                        $('#order_type').change(function () {

                                            if ($(this).val() == "REPEAT" || $(this).val() == "REPEAT WITH MODIFICATION") {

                                                $('#pre_shop_order_ref').attr('required', true);
                                                alert("Previous Shop order Ref. No is required.");
                                            } else {
                                                $('#pre_shop_order_ref').attr('required', false);
                                            }
                                        });


                                        $('.qty').on('change', function () {
                                            var total = 0;

                                            $('.qty').each(function () {
                                                $myVal = 0;
                                                var qty_id = $(this).attr('id');
                                                var qty_val = $('#' + qty_id).val();
                                                if (qty_val == '')
                                                    $('#' + qty_id).val(0);

                                                myVal = parseInt($(this).val());
                                                myVal == '' ? 0 : myVal;
                                                //total += parseInt($(this).val());
                                                total += myVal;
                                            });

                                            $('#total').val(total);
                                            $('#Total_quantity').val(total);
                                        });



                                        $('#total').keypress(function (ev) {
                                            if (ev.keyCode == 9) {
                                                $('#submit').focus();
                                            }
                                        });

                                        //packing assortmnet


                                        $('#eclose').hide();

                                        $('#update_status').on('change', function () {

                                            if (this.checked) {
                                                $('#eclose').fadeOut();
                                                $('#eopen').fadeIn();
                                            } else {
                                                $('#eopen').fadeOut();
                                                $('#eclose').fadeIn();
                                            }

                                        });



                                        $("body").on("change",".qty_pa",function(){
                                            var $this=$(this);
                                          packing_calc($this);
                                        })

                                        $("body").on("change",".carton_qty",function(){
                                            var $this=$(this);
										
                                           packing_calc($this);

                                        })

                                        function packing_calc($this){
                                              var total=0;
											 
											 
                                            
                                            $this.closest("tr").find(".qty_pa").each(function(){
                                                var qty=$(this).val();
                                                intQty=parseInt(qty);
                                                total=total+parseInt(intQty);
                                            })
											 //newly added skb 22 jan 2024
											var pcb = $this.closest("tr").find(".pair_per_carton").val();
                                             //ends
                                            var carton_qty= $this.closest("tr").find(".carton_qty").val();
                                            var ctn_qty=parseInt(carton_qty);
                                        //newly added skb 22 jan 2024
										var total_qty =pcb*ctn_qty;
										 //ends
										 
										 //off for newly added
										 //   var total_qty =total*ctn_qty;
                                          //  $this.closest("tr").find(".pair_per_carton").val(total);

                                            $this.closest("tr").find(".pair_qty").val(total_qty);

                                            total_cal();

                                        }

                                        total_cal();

                                        function total_cal(){
                                            var gt=0;
                                            $(".pair_qty").each(function(){
                                                var t= $(this).val();
                                                console.log(t);
                                                gt=gt+parseInt(t);
                                            })
                                            $("#total_qty_pa").val(gt);
                                        }




                                        var rowid = 300;

                                        $('body').on('click', '#cmd_add_row', function () {

                                            var newrow = '<tr id="add_row' + rowid + '"><td class="input-small">		<input  type=text name="ass_code[]" id="ass_code" class="input-small" value="" />	</td>	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton0" class="input-small pair_per_carton" value="0" onkeypress="return isNumberKey(event)"/></td><td>		<input required="required" type=text name="qty_pa23[]" id="qty_pa_23" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa24[]" id="qty_pa_24" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa25[]" id="qty_pa_25" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa26[]" id="qty_pa_26" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa27[]" id="qty_pa_27" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa28[]" id="qty_pa_28" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa29[]" id="qty_pa_29" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa30[]" id="qty_pa_30" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td></td>   <td>        <input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>   <td>        <input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/> </td>	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty0" class="input-small carton_qty" value="1" onkeypress="return isNumberKey(event)"/>	</td>	<td class=""><input required="required" type=text name="pair_qty[]" id="pair_qty0" class="input-small pair_qty" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td><a href="#" id="' + rowid + '"  class="drop"> <img  src="images/b_drop.png"></a></td></tr>';

                                            $("table#ass_tbl tr:last").after(newrow);
                                            rowid++;
                                        });


                                        $('body').on('click', '.drop', function () {
                                            var id = $(this).attr('id');
                                            var r = confirm("Do you want to remove this row?");
                                            if (r == true) {
                                                var row = "#add_row" + id;
                                                $(row).remove();
                                                $('#ass_code0').focus();
                                            }

                                        });
                                        /*
                                         $('#ass_tbl').focusout(function() {
                                         
                                         var abid=0;
                                         var rowid="";
                                         
                                         
                                         $("#ass_tbl tr").each(function() {	
                                         
                                         row_total = 0;
                                         
                                         var x="#carton_qty"+abid;
                                         var y="#pair_per_carton"+abid;
                                         var z="#pair_qty"+abid;
                                         var pair=0;
                                         var t=0;
                                         
                                         pair=$(".total :input:text",this).val();
                                         
                                         $("td:not(.total, .pair, .pair_qty, .input-small) input:text",this).each(function() {
                                         
                                         row_total += Number($(this).val());
                                         
                                         }); 
                                         $(".pair :input:text",this).val(row_total);
                                         
                                         t=pair*row_total;
                                         
                                         $(".pair_qty :input:text",this).val(t);
                                         
                                         abid++;
                                         });
                                         
                                         
                                         
                                         });
                                         
                                         
                                         /// calculate total
                                         */

                                        $("#tabs").tab();
                                        $("#tabs").on("show", function (e) {

                                            var target = "#partialContainer";
                                            var partialViewName = $(e.target).data("src");

                                            //self.SwitchView(partialViewName, target);

                                            $("#tabs").tab();
                                        });
                                        $("#tabs").on("click", function (e) {

                                      //     self.SwitchView($(e.target).data("src"), e.target);
                                        });



                                        $('#toolbar').on('click', '.action-button', function () {

                                            var iGrid = this;

                                            self.agencyId = $(iGrid).data('rowid');
                                            self.currTab = "Details";
                                            self.targeted = $('#tabs a[data-src="' + self.currTab + '"]')

                                            self.SwitchView(self.currTab, self.targeted);

                                            self.targeted.tab('show');

                                            return false;
                                        });

                                        $('#tabs a[data-src="Parameters"]').tab('show');
                                        // tab select show





                                    });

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


                                    function checkSubmit(e)
                                    {
                                        if (e && e.keyCode == 13)
                                        {
                                            document.forms[0].submit();
                                        }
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

           
                

                                </script>


                                <?php
                                /*
                                  function CTS_print($order_id){

                                  include('admin/connection.php');

                                  $sql=" SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no
                                  FROM   (tbl_released_order_om tbl_released_order_om INNER JOIN (tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
                                  WHERE order_id=$order_id
                                  ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";

                                  $title = getcwd().'\\bom_img\\';

                                  $filename='CTS';
                                  $daterange='COMMERCIAL TECHNICAL SHEET';

                                  crystalreport($filename,$sql,$title,$daterange);

                                  }
                                 */
                                ?>



                                <?php
                                /* Bulk Release System for IB */

                                function bulk_release_search_form() {
                                    $user_id = $_SESSION["SESS_MEMBER_ID"];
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
                                                    <h4>BULK RELEASE</h4>
                                                </div>
                                            </div>
                                            <div class="row-fluid">
                                                <form method="POST" action="home_ib.php" id="bulk_release_search_form" >
                                                    <input type="hidden" name="sql" value="bulk_release_search_form_submit">

                                                    <div class="col-sm-3">
                                                        <div class="widget">
                                                            <div class="widget-title">
                                                                SEARCH CRITERIA
                                                            </div><!--"widget-title"-->
                                                            <div class="padded">
                                                                <div class="row-fluid">
                                                                    <div class="col-sm-12 checkbox checkbox-info">
                                                                        <input id="chk_season" name="chk_season" value="season" class="styled" type="checkbox">
                                                                        <label for="chk_season">
                                                                            SEASON
                                                                        </label>
                                                                    </div>
                                                                    <div class="col-sm-12">
                                                                        <select class="input-small" name="ord_season" >
                                                                            <option></option>
                                                                            <option value="SS">SS</option>
                                                                            <option value="AW">AW</option>
                                                                        </select>
                                                                        <select class="input-small" name="ord_season_year" >
                                                                            <option></option>
                                                                            <?php
                                                                            include('admin/connection.php');
                                                                            $rs = odbc_exec($conn_db, "SELECT distinct ord_season_year FROM tbl_order where ord_season_year is not null order by ord_season_year");
                                                                            while (odbc_fetch_row($rs)) {
                                                                                $ord_season_year = odbc_result($rs, "ord_season_year");
                                                                                echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-sm-12 checkbox checkbox-info">
                                                                        <input id="chk_cust_name" name="chk_cust_name" value="season" class="styled" type="checkbox">
                                                                        <label for="chk_cust_name">
                                                                            NAME
                                                                        </label>
                                                                    </div>
                                                                    <div class="col-sm-12">

                                                                        <SELECT type="text" class="form-control" id="cust_name1" name="cust_code"><option></option>
                                                                            <?php
                                                                            $sql = "SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";


                                                                            //$sql="SELECT * FROM tbl_customer  Order by cust_name";

                                                                            /*
                                                                             * Change by: Abid
                                                                             * Date: 14/01/2016
                                                                             * 
                                                                             */
                                                                            $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

                                                                            $rs = odbc_exec($conn_db, $sql);
                                                                            if (!$rs) {
                                                                                exit("Error in SQL" . $rs);
                                                                            }

                                                                            while (odbc_fetch_row($rs)) {
                                                                                $sl = odbc_result($rs, "sl");
                                                                                $cust_code = odbc_result($rs, "cust_code");
                                                                                $cust_name = odbc_result($rs, "cust_name");

                                                                                echo '<option value="' . $cust_code . '">' . mb_strtoupper($cust_name) . '</option>';
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-sm-12 checkbox checkbox-info">
                                                                        <input id="chk_im_status" name="chk_im_status" value="season" class="styled" type="checkbox">
                                                                        <label for="chk_im_status">
                                                                            STATUS
                                                                        </label>
                                                                    </div>

                                                                    <div class="col-sm-12">

                                                                        <SELECT type="text" class="form-control" id="im_status" name="im_status">
                                                                            <option></option>
                                                                            <option value="PLANNED">PLANNED</option>
                                                                            <option value="RELEASED">RELEASED</option>
                                                                            <option value="RELEASED APPEND">RELEASED APPEND</option>
                                                                        </select>
                                                                    </div>


                                                                    <div class="col-sm-12 checkbox checkbox-info">
                                                                        <input id="chk_orders" name="chk_orders" value="season" class="styled" type="checkbox">
                                                                        <label for="chk_orders">
                                                                            Order ID
                                                                        </label>
                                                                    </div>

                                                                    <div class="col-sm-12">

                                                                        <input type="text" class="form-control" id="order_ids" name="order_ids" placeholder="1001,1002">
                                                                    </div>

                                                                </div>

                                                            </div><!--padded-->
                                                            <div class="widget-title">
                                                                <div class="pull-right"><button class="btn btn-primary" type="submit">Search</button></div>
                                                            </div><!--"widget-title"-->
                                                        </div> <!--widget-->
                                                    </div>
                                                </form>


                                                <script>
                                                    $(function () {
                                                        $("#cust_name").select2();



                                                        /* //callback handler for form submit
                                                         $("body").on("submit","#bulk_release_search_form",function(e)
                                                         {
                                                         $("#result_for_release").html("");
                                                             var postData = $(this).serializeArray();
                                                             var formURL = $(this).attr("action");
                                                         console.log(postData);
                                                             $.ajax(
                                                             {
                                                                 url : formURL,
                                                                 type: "POST",
                                                                 data : postData,
                                                                 success:function(data, textStatus, jqXHR) 
                                                                 {
                                                             //data: return data from server
                                                         
                                                         $("#result_for_release").html(data);
                                                                 },
                                                                 error: function(jqXHR, textStatus, errorThrown) 
                                                                 {
                                                                     //if fails      
                                                                 }
                                                             });
                                                             e.preventDefault(); //STOP default action
                                                         });
                                                           */
                                                    });


                                                </script>


                                                <?php
                                            }

                                            function bulk_release_search_form_submit() {


                                                $condition = '';
                                                if (isset($_POST['chk_season'])) {
                                                    $ord_season = $_POST['ord_season'];
                                                    $ord_season_year = $_POST['ord_season_year'];
                                                    $condition.=" AND ord_season='$ord_season' AND ord_season_year=$ord_season_year ";
                                                }
                                                if (isset($_POST['chk_cust_name'])) {
                                                    $cust_code = $_POST['cust_code'];
                                                    $condition.=" AND cust_code='$cust_code' ";
                                                }
                                                if (isset($_POST['chk_im_status'])) {
                                                    $im_status = $_POST['im_status'];
                                                    $condition.=" AND im_status='$im_status' ";
                                                }


                                                if (isset($_POST['chk_orders']) && $_POST['order_ids']!="") {
                                                    $order_ids = $_POST['order_ids'];
                                                    $condition.=" AND order_id in($order_ids)";
                                                }

                                                echo '
	<div class="col-sm-9">
		<div class="" id="result_for_release">
		</div>
				
	<div class="widget">
				<div class="widget-title">
                                   <div class=""><strong class="x">Bulk Released Order From OM</strong></div>
                                   <div class="pull-right"></div>
                                </div>
		
				<div class="padded">
					<form method="POST" action="home_ib.php">
					<input type="hidden" name="user_from_id" value="' . uniqid($_SESSION['SESS_MEMBER_ID']) . '" >
					<input type="hidden" name="sql" value="bulk_releas_submit">
					<div class="row-fluid">
						<div class="col-md-6">
                                <div class="checkbox checkbox-success">
                <input id="checkall" class="styled" type="checkbox">
                <label for="checkall">
                    Check/Uncheck All.
                </label>
            </div>
	                    </div>
	                    <div class="col-md-6">
	                    <div class="pull-right"><button type="submit" class="btn btn-primary">Submit for Release</button></div>
	                    </div>
	                    </div>
	                    ';

                                                include('admin/connection.php');

                                                /* Get release order data from OM */

                                                $sql = "SELECT * FROM tbl_order WHERE order_id is not null $condition ";

                                                $rs2 = odbc_exec($conn_db, $sql);
                                                $rs = odbc_exec($conn_db, $sql);

                                                if (odbc_num_rows($rs2) > 0) {

                                                    echo '
									<table class="table table-condensed table-heading table-datatable" id="datatable-5">
										<thead>
											<tr>
												<th>Order ID</th>
												<th>Customer</th>
												<th>PO No</th>
												<th>Article</th>
												<th>Last</th>
												<th>Status</th>
												<th>Quantity</th>
                                                <th>Image</th>
                                                <th>View</th>
											</tr>
										</thead>
										<tbody>
									';

                                                    while (odbc_fetch_row($rs)) {

                                                        $sl = odbc_result($rs, "sl");
                                                        $order_id = odbc_result($rs, "order_id");
                                                        $cust_name = odbc_result($rs, "cust_name");
                                                        $cust_po_no = odbc_result($rs, "cust_po_no");
                                                        $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                        $last = odbc_result($rs, "last");
                                                        $im_status = odbc_result($rs, "im_status");
                                                        $totalQty = odbc_result($rs, "totalQty");
                                                        echo '<tr>
											<td>
                                                <div class="checkbox checkbox-primary">
                                                    <input id="checkbox' . $sl . '" class="styled chkbox" type="checkbox" name="order_id[]" value="' . $order_id . '">
                                                    <label for="checkbox' . $sl . '">
                                                        ' . $order_id . '
                                                    </label>
                                                </div>
                                            </td>
											<td>' . $cust_name . '</td>
											<td>' . $cust_po_no . '</td>
											<td>' . $apex_sales_part . '</td>
											<td>' . $last . '</td>
											<td>' . $im_status . '</td>
											<td>' . $totalQty . '</td>
                                            <td>';
                                            ?>

                                            <a class="fancybox cloud-zoom" rel="gallery1" href="article_image/<?php echo $apex_sales_part;?>.jpg"> 
                            <img class="img-thumbnail pull-left" src="article_image/<?php echo $apex_sales_part;?>.jpg" onerror="this.src='images/gallery.png';" style="max-height: 50px; width:auto;" id="article_pic"/>
                        </a>

                                            <?php

                                          echo  '</td>
                                            <td><span class="r_o_d" id="' . $order_id . '"><i class="fa fa-eye fa-lg"></i></span></td>
										 </tr>';
                                                    }
                                                    echo '</tbody></table>';
                                                }
                                                echo '</div>
						</div>
						</div>
					</div>
					</form> <!--Form close-->
				</div>
			</div>';
                                                ?>
                                                <script type="text/javascript">
                                                    $(function () {
                                                        $("#checkall").on("change", function () {
                                                            if ($(this).is(':checked')) {
                                                                $(".chkbox").each(function () {
                                                                    jQuery(this).prop("checked", true);
                                                                });
                                                            } else {
                                                                $(".chkbox").each(function () {
                                                                    jQuery(this).prop("checked", false);
                                                                });

                                                            }

                                                        });

                                                        /*$(".x").on("click",function(){
                                                         alert("text");
                                                         $("#datatable-4_filter").find("input[type=text]").val("");
                                                         });*/
                                                        //$("#progress_box").modal();

                                                        $("body").on("click", ".r_o_d", function () {
                                                            var q = $(this).attr("id");
                                                            console.log(q);
                                                            var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
                                                            console.log(user_id);
                                                            $.ajax({
                                                                url: "include/order/im_order.php",
                                                                type: "get",
                                                                data: {order_id: q, user_id: user_id},
                                                                success: function (data) {
                                                                    if (q) {

                                                                        var header = '<div class="panel panel-primary">';
                                                                        header += '<div class="panel-heading"><div class="pull-right"><a class="btn btn-default" data-dismiss="modal"><span class="fa fa-remove"></span></a></div>';
                                                                        header += '<div><h4 class="modal-title">DETAILS OF ORDER ID : ' + q + ' </h4></div>';
                                                                        header += '</div>';
                                                                        header += '<div class="panel-body">';

                                                                        var footer = '</div></div>';
                                                                        $("#email_modal_body").html(header + data + footer);
                                                                        $('#email_Modal').modal('show');
                                                                    } else {
                                                                        $("#email_modal_body").html("");
                                                                    }
                                                                }
                                                            });
                                                        });



                                                    });


                                                </script>




                                                <?php
                                            }

                                            /**
                                              bulk release submit
                                              @parameter order_id array
                                              @parameter user_form_id
                                             * */
                                            function bulk_releas_submit() {

                                                $user_from_id = $_POST['user_from_id'];


                                                if ($_SESSION['prevFormID'] == $user_from_id):
                                                    $msg = "Form Already Submitted ";
                                                    message($msg);
                                                    return false;
                                                endif;
                                                $_SESSION['prevFormID'] = $user_from_id;


                                                $order_ids = $_POST["order_id"];
                                                /* //	$total=count($order_ids);
                                                  echo '
                                                  <!-- Progress information -->
                                                  <div id="information" style="width"></div>
                                                  ';
                                                  $i=0; */

                                                foreach ($order_ids as $key => $order_id) {
                                                    /* 		
                                                      $i++;
                                                      $percent = intval($i/$total * 100)."%";
                                                      // Javascript for updating the progress bar and information
                                                      echo '<script language="javascript">
                                                      document.getElementById("information").innerHTML=" <div class=\"progress-bar\" role=\"progressbar\" aria-valuenow=\"'.$percent.'\" aria-valuemin=\"0\" aria-valuemax=\"100\" style=\"width:'.$percent.'\">'.$percent.'(Processing Order Id: '.$order_id.')</div>";
                                                      </script>';
                                                      // This is for the buffer achieve the minimum size in order to flush data
                                                      echo str_repeat(' ',1024*64);
                                                      // im_order_release_submit($order_id, uniqid());

                                                      // Send output to browser immediately
                                                      flush();
                                                      // Sleep one second so we can see the delay
                                                      sleep(1);

                                                      //usleep(500000); */

                                                    bulk_release_process(trim($order_id));
                                                }
                                                echo '<script language="javascript">
	//	document.getElementById("information").innerHTML="";
		alert("Bulk Release Successfully complete.");
		</script>';
                                            }

                                            function bulk_release_process($order_id) {

                                                include('admin/connection.php');
                                                echo $order_id;
                                                $Return = odbc_autocommit($conn_db, FALSE);

                                                /*
                                                  if($_SESSION['prevFormID'] == $user_from_id):
                                                  $msg= "Form Already Submitted ";
                                                  message($msg);
                                                  return false;
                                                  endif;
                                                  $_SESSION['prevFormID'] = $user_from_id;
                                                 */

/* 
                                                $im_status = ReturnFieldValue("tbl_order", "order_id=$order_id", "im_status");
                                                if ($im_status == "PLANNED") {
                                                    $im_status_new = "RELEASED";
                                                } else {
                                                    $im_status_new = "RELEASED APPEND";
                                                } */

												   $im_status = ReturnFieldValue("tbl_order", "order_id=$order_id", "im_status");
                                                if ($im_status == "PLANNED") {
                                                    $im_status_new = "RELEASED";
                                                    $op_id=11;
                                                } else {
                                                    $im_status_new = "RELEASED APPEND";
                                                    $op_id=12;
                                                }

                                                             //order status update for spec status

                                                    
                                                    $operation= 'ORDER '.$im_status_new;
                                                    order_status_update($order_id,$op_id,$operation,$conn_db);




                                                $cd_date = ReturnFieldValue("tbl_order", "order_id=$order_id", "cd_date");
                                                if ($cd_date == "" or $cd_date == "1970-01-01 00:00:00" or $cd_date == "1900-01-01 00:00:00") {
                                                    $msg = "Please check CUSTOMER DELIVERY DATE.";
                                                    message($msg);
                                                    return false;
                                                }


                                                // Update IM Status

                                                $sql = "UPDATE tbl_order SET im_status='$im_status_new' WHERE order_id=$order_id";
                                                odbc_exec($conn_db, $sql);


                                                if (SeekRecord("tbl_released_order_om", "order_id=$order_id") == true) {
                                                    $sql_del = "DELETE FROM  tbl_released_order_History WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql_del);

                                                    $sql = "INSERT INTO tbl_released_order_History SELECT * FROM tbl_released_order_om WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql);

                                                    $sql_del = "DELETE FROM  tbl_released_order_om WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql_del);

                                                    $sql_del = "DELETE FROM  tbl_released_order_quantity_om_history WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql_del);

                                                    $sql = "INSERT INTO tbl_released_order_quantity_om_history SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql);

                                                    $sql_del = "DELETE FROM  tbl_released_order_quantity_om WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql_del);

                                                    /* attachment */

                                                    $sql_del = "DELETE FROM  [tbl_ref_file_path_released_History] WHERE order_id =$order_id";
                                                    odbc_exec($conn_db, $sql_del);


                                                    $sql = "INSERT INTO [tbl_ref_file_path_released_History] SELECT * FROM tbl_ref_file_path_released WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql);


                                                    $sql_del = "DELETE FROM  tbl_ref_file_path_released WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql_del);


                                                    /* END attachment */


                                                    $sql_del = "DELETE FROM  tbl_packing_assortment_om WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql_del);
                                                } else {

                                                    $sql = "INSERT INTO tbl_released_order_History SELECT * FROM tbl_order WHERE order_id=$order_id";
                                                    odbc_exec($conn_db, $sql);
                                                }


                                                // Insert Data For OM in 3 table

                                                $sql = "INSERT INTO tbl_released_order_om SELECT * FROM tbl_order WHERE order_id=$order_id";
                                                odbc_exec($conn_db, $sql);


                                                $sql = "INSERT INTO tbl_released_order_quantity_om SELECT * FROM tbl_order_quantity WHERE order_id=$order_id";
                                                odbc_exec($conn_db, $sql);


                                                $sql = "INSERT INTO tbl_packing_assortment_om SELECT * FROM tbl_packing_assortment WHERE order_id=$order_id";
                                                odbc_exec($conn_db, $sql);


                                                $sql = "INSERT INTO [tbl_ref_file_path_released] SELECT * FROM tbl_ref_file_path WHERE order_id=$order_id";
                                                odbc_exec($conn_db, $sql);
                                                for_email($order_id);
											//	for_email_ib($order_id);
                                                if (!odbc_error()) {
                                                    odbc_commit($conn_db);
                                                } else {
                                                    odbc_rollback($conn_db);
                                                }

                                                odbc_close($conn_db);
                                            }
                                           




                                            function shoe_box_size_update(){
                                                $user_id=$_SESSION['SESS_MEMBER_ID'];
                                                include('admin/connection.php');

                                                ?>
                                                     <div class="sidebar">

                                                        <ul>

                                                            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                                            <li>
                                                                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                                            </li>

                                                        </ul>

                                                    </div>
                                                    <form id="order_status_details_form" action="home_ib.php" method="POST">
                                                    <input type="hidden" name="sql" value="sql_shoe_box_size_update">
                                                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
                                                    <div class="main-area">
                                                        <div class="table-content">

                                                            <div class="headerbar">
                                                                <div style="padding:1px;" class="navbar">
                                                                    <h4></h4>
                                                                </div>
                                                            </div>

                                                            <div class="row-fluid">

                                                            <div class="col-md-4 col-md-offset-4">
                                                                <div class="widget">
                                                                    <div class="widget-title">
                                                                        <h5>SHOE BOX SIZE UPDATE </h5>
                                                                    </div>
                                                                <div class="padded">
                                                                <table>
                                                                    <tr>
                                                                        <td> 
                                                                            SEASON 
                                                                        </td>
                                                                        <td>
                                                                        <select class="input-mini" name="season" required>
                                                                            <option></option>
                                                                            <option>AW</option>
                                                                            <option>SS</option>
                                                                        </select>
                                                                         <select class="input-mini" name="season_year" required>
                                                                            <option></option>
                                                                           <?php
                                                                            for($i=14;$i<date('y')+2;$i++){
                                                                                echo '<option value="'.$i.'">'.$i.'</option>';
                                                                            }
                                                                           ?>
                                                                        </select>
                                                                        </td>
                                                                        </tr>
                                                                        <tr>
                                                                        <td> 
                                                                             APEX SALES PART
                                                                        </td>
                                                                        <td> 
                                                                        <input type="text" class="form-control" required name="apex_sales_part">
                                                                        </td>
                                                                        </tr>
                                                                        <tr>
                                                                        <td> 
                                                                             CUSTOMER
                                                                        </td>
                                                                        <td> 
                                                                       
                                                                        <select name="cust_code">
                                                                            <option value="all">All Customer</option>
                                                                            <?php
                                                                                $sql="SELECT * FROM tbl_customer
                                                                                WHERE  cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='$user_id')";

                                                                                $rs=odbc_exec($conn_db, $sql);

                                                                                while (odbc_fetch_row($rs)) {
                                                                                    echo '<option value="'.odbc_result($rs,"cust_code").'">'.odbc_result($rs, "cust_name").'</option>';
                                                                                    # code...
                                                                                }
                                                                            ?>

                                                                        </select>
                                                                        </td>
                                                                        </tr>

                                                                         
                                                                         <tr>
                                                                            <td align="right">SHOE BOX SIZE</td>
                                                                            <td>

                                                                                <select class="form-control" name="shoe_box_size" id="shoe_box_size" >

                                                                                <?php
                                                                                    $qry="SELECT distinct MIS FROM tbl_Carton_Dimension";
                                                                                    $d=odbc_exec($conn_db, $qry);

                                                                                    while (odbc_fetch_row($d)) {
                                                                                        echo '<option value="'.odbc_result($d, "MIS").'">'.odbc_result($d, "MIS").'</option>';
                                                                                    }

                                                                                ?>
                                                                            </select>



                                                                         </td>
                                                                        </tr> 
                                                                    


                                                                    </table>
                                                                </div>
                                                                <div class="panel-footer">
                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                                </div>
                                                                </div>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </form>
                                                <?php

                                            }

                                            function sql_shoe_box_size_update(){

                                                require('admin/connection.php');
                                                    $Return = odbc_autocommit($conn_db, FALSE);

                                                    if($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                                        $msg= "Form Already Submitted ";
                                                        message($msg);
                                                        return false;
                                                    endif;
                                                    $_SESSION['prevFormID'] = $_POST['user_from_id'];

                                                $season=trim($_POST['season']);
                                                $season_year=$_POST['season_year'];
                                                $cust_code=$_POST['cust_code'];
                                                $apex_sales_part=trim($_POST['apex_sales_part']);
                                                $shoe_box_size=trim($_POST['shoe_box_size']);
                                                $cust_code=$_POST['cust_code'];
                                                $condition="";

                                                if($cust_code!='all'){
                                                    $condition= " AND cust_code='$cust_code'";
                                                }


                                                $SQL="UPDATE tbl_order SET shoe_box_size='$shoe_box_size' WHERE ord_season= '$season' AND ord_season_year=$season_year AND apex_sales_part='$apex_sales_part' $condition ";
                                                odbc_exec($conn_db,$SQL);

                                                    if (!odbc_error()){
                                                            odbc_commit($conn_db);
                                                                ?>
                                                                <script language="javascript">
                                                                $(function(){
                                                                    alert("Box size update Successfully Complete.");
                                                                });
                                                                </script>
                                                                <?php
                                                            }else{
                                                            see_error:
                                                                odbc_rollback($conn_db);
                                                                echo '<script language="javascript">alert("Operation Fail");    </script>';
                                                            }
                                                            odbc_close($conn_db);
                                            }

                                           

function cust_comission_head_setup(){
?>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>
        </ul>
    </div>

   <form method="POST" action="home_ib.php">
        <input type="hidden" name="sql" value="cust_commission_head_setup_submit">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
    <div class="main-area">
        <div class="table-content">
            <div class="row-fluid">
                <div class="col-md-offset-2 col-md-4">
                    <form method="post" action="home_ib.php">
                        <input type="hidden" name="sql" value="cust_comission_head_setup_submit">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
                        
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                NCD COMMISSION HEAD
                            </div>
                            <div class="panel-body">
                                <input type="text" class="form-control" name="ncd_comm_desc">
                            </div>
                            <div class="panel-footer">
                                <button class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
                 <div class="col-md-4">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            NCD COMMISSION HEAD LIST
                        </div>
                        <div class="panel-body">
                            <?php  cust_ncd_comission_head_list();?>
                        </div>
                        
                    </div>
                </div>
            </div>

            <?php
}

function cust_comission_head_setup_submit(){
      include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;
    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $Return = odbc_autocommit($conn_db, FALSE);

    $entry_date=date("Y-m-d");
    $ncd_comm_desc=$_POST["ncd_comm_desc"];

    $q="INSERT INTO [tbl_cust_ncd_commission_head] (ncd_comm_desc,user_id,entry_date) values('$ncd_comm_desc','$user_id','$entry_date')";
    odbc_exec($conn_db, $q);

    if(!odbc_error()){
        odbc_commit($conn_db);
    }else{
        odbc_rollback($conn_db);
    }
    odbc_close($conn_db);

}

function cust_comission_head_setup_update_form($sl,$ncd_comm_desc){
    ?>
 <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>
        </ul>
    </div>

<div class="main-area">
        <div class="table-content">
            <div class="row-fluid">
                <div class="col-md-offset-2 col-md-4">
                    <form method="post" action="home_ib.php">
                        <input type="hidden" name="sql" value="cust_comission_head_setup_update_submit">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
                        <input type="hidden" name="sl" value="<?php echo $sl;?>">
                        
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                NCD COMMISSION HEAD UPDATE
                            </div>
                            <div class="panel-body">
                                <input type="text" class="form-control" name="ncd_comm_desc" value="<?php echo $ncd_comm_desc;?>">
                            </div>
                            <div class="panel-footer">
                                <button class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                 <div class="col-md-4">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            NCD COMMISSION HEAD LIST
                        </div>
                        <div class="panel-body">
                            <?php  cust_ncd_comission_head_list();?>
                        </div>
                        
                    </div>
                </div>
            </div>

            <?php
}

function cust_comission_head_setup_update_submit(){
      include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

   
    $entry_date=date("Y-m-d");
    $ncd_comm_desc=$_POST["ncd_comm_desc"];
    $sl=$_POST["sl"];

    $q="UPDATE [tbl_cust_ncd_commission_head] 
    SET ncd_comm_desc='$ncd_comm_desc',  user_id='$user_id  $entry_date'
    WHERE sl=$sl";
    odbc_exec($conn_db, $q);

    if(!odbc_error()){
        odbc_commit($conn_db);
    }else{
        odbc_rollback($conn_db);
    }
    odbc_close($conn_db);

}


function cust_ncd_comission_head_list(){
include("admin/connection.php");
$q="SELECT * FROM tbl_cust_ncd_commission_head";
$r=odbc_exec($conn_db, $q);
echo '<table class="table table-bordered">';
while (odbc_fetch_row($r)) {
    echo '<tr>
            <td>'.odbc_result($r,"ncd_comm_desc").'</td>
            <td><a href="home_ib.php?m=cust_ncd_comission_head_edit&sl='.odbc_result($r,"sl").'&ncd_comm_desc='.odbc_result($r,"ncd_comm_desc").'" class="btn btn-mini"><i class="fa fa-edit"></i></a></td>
    </tr>';
}
echo '</table>';
}



function cust_commission_setup(){
?>
    <div class="sidebar">
        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>
        </ul>
    </div>

   <form method="POST" action="home_ib.php">
        <input type="hidden" name="sql" value="cust_commission_setup_submit">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
    <div class="main-area">
        <div class="table-content">

            <div class="headerbar">
                <div style="padding:1px;" class="navbar">
                    <h4>NCD COMMISSION BASIC SETUP</h4>
                </div>
            </div>
            
            <div class="row-fluid">
                <div class="col-md-4">
                    <div class="widget">
                        <div class="widget-title">
                            <button type="submit">SAVE </button>
                        </div>
                        <div class="padded">
                            <table class="table">
                                <thead>
                                <tr>
                                    <td>
                                        SEASON
                                    </td>
                                    <td>
                                        <select name="season" id="season" class="input-small get_cust_comm">
                                            <option value="AW">AW</option>
                                            <option value="SS">SS</option>
                                        </select>
                            
                                        <select name="season_year" id="season_year" class="input-small get_cust_comm">
                                            <?php
                                                for($i=(date("y")+1); $i>14;$i--){
                                                    echo '<option value="'.$i.'">'.$i.'</option>';
                                                }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>CUSTOMER</td>
                                    <td>
                                        <select name="cust_code" id="comm_cust_code"  class="form-control get_cust_comm">
                                            <option></option>
                                            <?php
                                                include("admin/connection.php");
                                                $user_id=$_SESSION["SESS_MEMBER_ID"];
                                                $sql="SELECT * FROM tbl_customer where cust_code in(
                                                    SELECT cust_code from tbl_customer_access where user_id='$user_id') ";
                                                $r=odbc_exec($conn_db, $sql);
                                                while (odbc_fetch_row($r)) {
                                                    echo '<option value="'.odbc_result($r,"cust_code").'">'.odbc_result($r,"cust_name").'</option>';
                                                }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                            </thead>
                        </table>
                      
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                     <div class="widget">
                        <div class="widget-title">
                            <button type="button" class="pull-right btn btn-success" id="add_new_row"><i class="fa fa-plus">Add Row</i></button>
                        </div>
                        <div class="padded">
                      <table class="table table-bordered">
                            <thead>
                                <tr><td width=70%>Description</td><td width=20%>Percent(%)</td><td  width=10%></td></tr>
                            </thead>
                            <tbody id="comm_details">

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Effective Percent </th>
                                    <th><input type="text" name="effectiv_percent" id="effectiv_percent" readonly="readonly"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    </form>
    <script>
        
        $("document").ready(function(){


            $("body").on("change",".get_cust_comm",function(){
                var season=$("#season").val();
                var season_year=$("#season_year").val();
                var cust_code=$("#comm_cust_code").val();

                 var head;
                $.ajax({
                     url:"include/order/function_order.php",
                    data:{token:"get_comm_head"},
                    datType:"JSON",
                    success:function(result){
                        head = JSON.parse(result);
                        
                  },
                  complete:function(){


               
                $.ajax({
                    url:"include/order/function_order.php",
                    data:{token:"get_customer_comm",season:season, season_year:season_year, cust_code:cust_code},
                    datType:"JSON",
                    success:function(result){
                        obj = JSON.parse(result);
                            console.log(obj);
                        
                        if(result==""){
                        }else{
                             var row="";
                            $.each(obj,function(k,v){
                                
                                row+='<tr>';
                                row+='<td>';
                                row+='<select class="form-control" name="ncd_comm_desc[]">';
                                    $.each(head,function(i,j){
                                        if(j==v["ncd_comm_desc"]){
                                            row+='<option selected>'+j+'</option>';    
                                        }else{
                                            row+='<option>'+j+'</option>';    
                                        }
                                        
                                    });
                                row+='</select></td>';
                                row+='<td><input type="text" class="form-control hizibizi" name="comm_percent[]" value="'+v["comm_percent"]+'"></td>';
                                row+='<td><span class="btn btn-denger btn-mini remove_comm"><i class="fa fa-times"></i></span></td>';
                                row+='</tr>'; 
                            })
                            $("#comm_details").html(row);
                        }
                    }
                })

                   }      
                });


            });

            $("body").on("click","#add_new_row",function(){

                var head;
                $.ajax({
                     url:"include/order/function_order.php",
                    data:{token:"get_comm_head"},
                    datType:"JSON",
                    success:function(result){
                        head = JSON.parse(result);
                        
                  },
                  complete:function(){


                
                var row="";
                    row+='<tr>';
                    row+='<td><select class="form-control" name="ncd_comm_desc[]">';
                                    $.each(head,function(i,j){
                                            row+='<option>'+j+'</option>';    
                                        
                                    });
                                row+='</select></td>';row+='<td><input type="text" class="form-control hizibizi" name="comm_percent[]" value=""></td>';
                    row+='<td><span class="btn btn-denger btn-mini remove_comm"><i class="fa fa-times"></i></span></td>';
                    row+='</tr>';

                    $("#comm_details").append(row);

                }
                });
            });

            $("body").on("click",".remove_comm",function(){
                if(confirm("Do you want to remove ??")==true){
                    $(this).closest("tr").remove();

                    ncd_comm_percent_cal();
                }

            });



            $("body").on("change",".hizibizi",function(){
                ncd_comm_percent_cal();
            });

            function ncd_comm_percent_cal(){
                 var total=100;
                
                $(".hizibizi").each(function(){
                    var per=$(this).val();
                    total= total-((per/100)*total);
                });
                var ncom=(100-total);
                $("#effectiv_percent").val(roundNumber(ncom,2));


            }

           
        });

    </script>

<?php
}

function cust_commission_setup_submit(){

    include 'admin/connection.php';

    $season=$_POST["season"];
    $season_year=$_POST["season_year"];
    $cust_code=$_POST["cust_code"];
    $user_id=$_SESSION["SESS_MEMBER_ID"];
    $entry_date=date("Y-m-d");

    $effectiv_percent=$_POST["effectiv_percent"];

    
    if(isset($_POST["ncd_comm_desc"])){

    $q="DELETE FROM [tbl_cust_comm_setup] where season='$season' AND season_year=$season_year AND cust_code='$cust_code'";
    odbc_exec($conn_db, $q);
    $values="";
    $i=0;
        foreach($_POST["ncd_comm_desc"] as $k=>$val){
            $i++;

            $ncd_comm_desc=$_POST["ncd_comm_desc"][$k];
            $comm_percent=$_POST["comm_percent"][$k];
            $values.=" ('$season',$season_year,'$cust_code', $i ,'$ncd_comm_desc',$comm_percent,'$user_id','$entry_date'),";
        }

    $values.=" ('$season',$season_year,'$cust_code', $i ,'Effective %',$effectiv_percent,'$user_id','$entry_date'),";
        
    $values=rtrim($values,",");

   $qry="INSERT INTO [tbl_cust_comm_setup] (
       [season]
      ,[season_year]
      ,[cust_code]
      ,[priority]
      ,[ncd_comm_desc]
      ,[comm_percent]
      ,[user_id]
      ,[entry_date])
     values ".$values;

  odbc_exec($conn_db, $qry);

    }

}

?>


                                                
                                            <link rel="stylesheet" href="plugins/fancybox/jquery.fancybox.css" type="text/css">

                                            <script type="text/javascript">

                                                function readIMG(input) {
                                                    if (input.files && input.files[0]) {
                                                        var reader = new FileReader();

                                                        reader.onload = function (e) {
                                                            $('#blah')
                                                                    .attr('src', e.target.result)
                                                                    .width('auto');


                                                            $('.fancybox').attr('href', e.target.result);

                                                        };

                                                        reader.readAsDataURL(input.files[0]);
                                                    }
                                                }

                                                function DemoGallery() {
                                                    $('.fancybox').fancybox({
                                                        openEffect: 'none',
                                                        closeEffect: 'none'
                                                    });
                                                }
                                                $(document).ready(function () {
                                                    // Load Fancybox2 and make gallery in callback
                                                    LoadFancyboxScript(DemoGallery);
                                                    // Load Datatables and run plugin on tables 
                                                    $("#defect_img").hide();
                                                    $('#img_change').on("change", function () {
                                                        if ($('#img_change').attr('checked')) {
                                                            $("#defect_img").show();
                                                        } else {
                                                            $("#defect_img").hide();
                                                        }
                                                    });

                                                });

                                                function disableEnterKey (){
                                                    
                                                }
                                            </script>

