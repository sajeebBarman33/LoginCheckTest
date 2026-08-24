<style type="text/css">
        .editable{
                background: #ffffff !important;
                border: 0px solid #ffffff !important;
                box-shadow: inset 0 0px 10px rgba(0, 0, 0, 0.0) !important;
                padding:0 !important;
                margin: 0 !important;
                font-size: 90% !important;

        }
        .tableborder{
            border:1px solid #000;
            background-color: #fff;
            font-size: 90%;
        }
        .tableborder tr{
            border:1px solid #000;
        }
        .tableborder td{
            border:1px solid #000;
            padding-left:5px;
            overflow:hidden;
        }

        .tableborder th{
            border:1px solid #000;
            padding-left:5px;
            overflow:hidden;
        }

         .clr:focus{
                background:#FCFAFA!important;
            }


    </style>

<?php
/* Fair Sample Entry Form  */

function sample_entry_pd() {
	?>
    <!---BOM SEARCH Window-->


    <!---BOM Search with material-->

    <div id="bom_search_form" style="display:none">

        <div class="row-fluid">

            <div class="col-sm-12" style=" vertical-align: middle;">
                <div class="widget">
                    <form id="bom_search_form_submit">
                        <input type="hidden" name="token" value="bom_search_form_submit">
                        <div class="padded">
                                <div class="row">

                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_last" value="chk_last" /> LAST</label>
                                        </span>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input type="text" name="last" class="populate form-control pull-right" id="last" />

                                    </div>

                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
                                             <?php
include 'admin/connection.php';

	$sql = "SELECT distinct b.apex_sales_part, a.old_apex_article FROM [tbl_bom_master] b LEFT OUTER JOIN tbl_article_last a ON b.apex_sales_part=a.apex_sales_part  order by apex_sales_part";

	$rs = odbc_exec($conn_db, $sql);
	if (!$rs) {
		exit("Error in SQL" . $rs);
	}

	while (odbc_fetch_row($rs)) {
		$apex_sales_part = odbc_result($rs, "apex_sales_part");

		$old_apex_article = odbc_result($rs, "old_apex_article");
		echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . ' ---' . $old_apex_article . '</option>';
	}
	?>
                                        </SELECT>
                                    </div>


                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="upper_leather" class="populate form-control pull-right" id="upper_leather" />
                                    </div>

                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_upper_lining" value="chk_upper_lining"/> LINING</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="lining" class="populate form-control pull-right" id="lining" />
                                    </div>
                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_socks" value="chk_socks"/> SOCKS</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="socks" class="populate form-control pull-right" id="socks" />
                                    </div>
                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_bom" value="chk_bom"/> SPEC SHEET NO</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="BOM_NO" class="populate form-control pull-right" id="BOM_NO" />
                                    </div>
                                </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!---BOM Search with material END-->

    <div id="win_bom_search_result" style="display:none">

        <div class="row form-group">
            <div class="col-sm-12" style=" vertical-align: middle;">
                <div class="text-center msg" style=" vertical-align: middle;">
                </div>
                <div id="data_bom_search_result" style="height: 400px; width=100% overflow: scroll; "></div>

            </div>
        </div>
    </div>


    <form method="POST" name="sample_save" id="sample_entry_form" action="techsheet.php"  enctype="multipart/form-data" >
        <input type="hidden" name="sql" value="sample_save_submit_pd">
        <input type="hidden" name="action" value="Save">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

        <div class="sidebar">
            <ul>
                <li>
                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                </li>

                <li>
                    <a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
                </li>
               <!--  <li>
                    <a><button class="btn-link"><span><i class="fa fa-save fa-2x text-center"></i></span> </button></a>
                </li> -->
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
                <span id="load"></span>
            </ul>
        </div><!---sidebar-->

        <div class="main-area">
            <div class="table-content">

                <div class="row-fluid">


                    <div class="col-sm-4" id="sample_info">
                        <div class="widget panel">
                            <div class="widget-title panel-heading">
                                <STRONG> Sample Entry Form </STRONG>
                                 <button class="btn btn-success pull-right">SAVE</button>
                            </div>
                            <div class="padded panel-body">

                                <div class="row">

                                    <div class="col-sm-12">

                                        <div class="thumbnail">
                                            <table width="100%">
                                            <tr>
                                                <td><span class="label label-primary">SEASON </span></td>
                                                <td><span class="label label-primary">YEAR </span></td>
                                                <td><span class="label label-primary">ORDER </span></td>
                                                <td><span class="label label-primary">SEQ </span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <select class="input-mini srf" name="season" id="season" required>
                                                        <option></option>
                                                        <option value="SS">SS</option>
                                                        <option value="AW">AW</option>
                                                        <option value="SS">JSS</option>
                                                        <option value="AW">JFW</option>
                                                        <option value="MD">MD</option>
                                                    </select>
                                                </td>
                                                <td>


                                                    <select class="input-mini srf" name="season_year" id="season_year" required>
                                                        <option></option>
                                                        <?php
$i = date("y") - 5;
	$j = date("y") + 1;
	for ($j; $j > ($i); $j--) {
		echo '<option value="' . $j . '">' . $j . '</option>';
	}
	?>
                                                    </select>
                                                </td>
                                                <td><input type="number" name="order" id="order" class="form-control input-mini srf" required="required"></td>
                                                <td><input type="number" name="seq" id="seq" class="form-control input-mini srf"  required="required"></td>
                                            </tr>

                                            </table>
                                        </div>
                                        <div class="thumbnail">

                                            <table width="100%">
                                                <tr>
                                                    <td><span class="label label-primary">BOM</span></td>
                                                    <td>
                                                            <input type="text" name="BOM_ID" class="form-control input-small" readonly required="required" id="BOM_ID" placeholder="BOM">

                                                    </td>
                                                    <td><span class="label label-primary">GROUP</span></td>
                                                    <td>
                                                        <select  name="group_no" required="required" class="input-small" id="group_no">
                                                            <option></option>
                                                            <option value="GROUP 1" >GROUP 1</option>
                                                            <option value="GROUP 2" >GROUP 2</option>
                                                            <option value="GROUP 3" >GROUP 3</option>
                                                        </select>

                                                    </td>
                                                </tr>
                                            </table>


                                        </div>

                                        <div class="row-fluid">
                                    <div class="col-md-7">

                                    </div>
                                    <div class="col-md-5">


                                    </div>
                                </div>

                                    <div class="thumbnail">
                                        <table width="100%">


                                            <tr>
                                                <td width="50%"><span class="label label-primary">CUSTOMER </span></td>
                                                <td  width="50%"><span class="label label-primary">Sample Order No. </span></td>
                                            </tr>
                                            <tr>
                                           <td>
                                                    <!---->
                                                <SELECT  type="text"  class="input-medium" id="cust_name" name="cust_name">
                                                    <option></option>
                                                    <?php
$user_id = $_SESSION["SESS_MEMBER_ID"];

	$sql = "SELECT * FROM tbl_customer Order by cust_name";

	/*
		                                                     * Query Modify
		                                                     * by: Abid
		                                                     * Date: 14/01/2016
	*/
	$sql = "SELECT * FROM tbl_customer  order by cust_code";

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
                                                </td>
                                                <td>
                                                    <input type="text" id="srf_no" name="sample_order_no" class="input-medium"/>
                                                </td>
                                                </tr>

                                            <tr>
                                                <td><span class="label label-primary">Order Type</span></td>
                                                <td><span class="label label-primary">Sample Level</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <select type="text" name="sample_type" class="input-medium">
                                                        <option value="Sales Sample"> Sales Sample </option>
                                                        <option value="Confirmation Sample"> Confirmation Sample </option>
                                                        <option value="Publicity Sample"> Publicity Sample </option>
                                                        <option value="Fair Sample">Fair Sample </option>
                                                        <option value="Fit Test Sample"> Fit Test Sample </option>
                                                        <option value="Lab Test Sample"> Lab Test Sample</option>
                                                        <option value="Development Sample"> Development Sample</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select type="text" name="sample_level" id="sample_level" class="input-medium">
                                                        <option value="Primary"> Primary </option>
                                                        <option value="Remake">Remake</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Order Pair</span></td>
                                                <td><span class="label label-primary">Production Pair</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" name="pair" class="input-medium" required="required"/></td>
                                                <td><input type="text" name="productionQty" class="input-medium" required="required"/></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span class="label label-primary">Size</span></td>
                                                 <td>   <span class="label label-primary">Project</span></td>
                                            </tr>


                                            <tr>
                                                <td><input type="text" name="size" class="input-medium" required="required"/></td>
                                                 <td><input type="text" name="project" class="input-medium"/></td>
                                            </tr>

                                            <tr>
                                                <td></td>
                                                <td><span class="label label-primary">PD</span></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>
                                                    <select name="pd" class="input-medium" required="required">
                                                        <option value=""></option>
                                                        <option value="APEX">APEX</option>
                                                        <option value="ILD">ILD</option>
                                                    </select>
                                                </td>
                                            </tr>

                                             <tr>
                                                <td colspan=2>
                                                    <span class="label label-primary">Sample Pictogram Info</span></td>

                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <input type="text" name="sample_pictogram_info" class="form-control" />
                                                    </td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary">Sock Label</span></td>
                                                <td><span class="label label-primary">Sock Design</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" name="sock_label" class="input-medium" /></td>
                                                <td><input type="text" name="sock_design" class="input-medium" /></td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary " >Request Date</span></td>
                                                <td><span class="label label-primary">Delivery Date</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" class="input-medium datepicker" id="request_date" name="request_date" required /></td>
                                                <td><input type="text" class="input-medium datepicker" id="delivery_date" name="delivery_date" required /></td>
                                            </tr>

                                        </table>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="thumbnail">
                                        <table width="100%">
                                            <tr>
                                                <td><span class="label label-primary">AWB No</span></td>
                                                <td><span class="label label-primary">Dispatch Date</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" id="awb_no" class="input-medium" name="awb_no" /></td>
                                                <td><input type="text" class="input-medium datepicker" id="dispatch_date"  name="dispatch_date" /></td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary">AWB No 2</span></td>
                                                <td><span class="label label-primary">Dispatch Date 2</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" id="awb_no2" class="input-medium" name="awb_no2" /></td>
                                                <td><input type="text" class="input-medium datepicker" id="dispatch_date2"  name="dispatch_date2" /></td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary">AWB No 3</span></td>
                                                <td><span class="label label-primary">Dispatch Date 3</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" id="awb_no3" class="input-medium" name="awb_no3" /></td>
                                                <td><input type="text" class="input-medium datepicker" id="dispatch_date3"  name="dispatch_date3" /></td>
                                            </tr>



                                            <tr>
                                                <td><span class="label label-primary">Sample Status</span></td>
                                                <td><span class="label label-primary">Approval</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <select name="sample_status" class="input-medium">
                                                        <option value="Not Received" selected >Not Received</option>
                                                        <option value="Received">Received</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="approval" class="input-medium">
                                                        <option value=""></option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                        <option value="JUST FOR INFO">JUST FOR INFO</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Approved Date</span></td>
                                                <td> <span class="label label-primary">Agent Name</span></td>
                                            </tr>
                                            <tr>
                                                <td><input type="text" class="input-medium date_picker" id="approved_date"  name="approved_date" /></td>
                                                <td><input type="text" id="agent_responsible" name="agent_responsable" class="input-medium"></td>
                                            </tr>

                                            <tr>
                                                <td> <span class="label label-warning">PD Serial No</span></td>
                                                <td> <span class="label label-warning">Atricle Order Type</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <input type="text" name="pd_sl_no" class="input-medium" />
                                                <td>
                                                    <select type="text" name="article_order_type" class="input-medium">
                                                        <option value="OLD" selected>OLD</option>
                                                        <option value="NEW">NEW</option>
                                                    </select>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="thumbnail">
                                        <table>
                                            <tr>
                                                <td><span class="label label-primary"> Sample Category </span></td>
                                                <td><input type="text" name="sample_cat" id="sample_cat" class="input-medium" /></td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary"> Status</span></td>
                                                <td>
                                                    <select name="sample_cat_status" class="input-medium">
                                                        <option value="Not Available">Not Available</option>
                                                        <option value="Available">Available</option>

                                                    </select>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary"> Status Date</span></td>
                                                <td><input type="text" class="input-medium date_picker" name="sample_cat_status_date" id="sample_cat_status_date" /></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                 <div class="col-sm-12">
                                        <span class="label label-primary"> Remarks Category</span>

                                        <select name="remarks_category">
                                            <option></option>
                                            <option value="Material">Material</option>
                                            <option value="Workmanship">Workmanship</option>
                                            <option value="Technical">Technical</option>
                                        </select>

                                    </div>

                                <div class="col-sm-2 col-md-12">
                                    <div class="thumbnail">

                                        <span class="label label-primary"> Remarks</span>
                                        <textarea type="text" name="remarks"  class="form-control"></textarea>

                                        <span class="label label-primary"> Remarks2</span>
                                        <textarea type="text" name="remarks2"  class="form-control"></textarea>

                                        <span class="label label-primary"> Remarks3</span>
                                        <textarea type="text" name="remarks3"  class="form-control"></textarea>

                                    </div>
                                </div>

                                            <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <div class="form-group">

                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Category</span>

                                                            <select name="remake_category">
                                                                <option></option>
                                                                <option value="Material">Material</option>
                                                                <option value="Workmanship">Workmanship</option>
                                                                <option value="Technical">Technical</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Reason</span>
                                                            <textarea type="text" name="remake_reason"  class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>


                            </div>
                        </div><!---panel-->
                    </div><!---col-sm-4-->
                    </div>
                    <!-- <div class="btn btn-link" id="coll">[ + ]</div>-->
                    <div class="col-sm-8" id="details">

                    </div><!---col-sm-4-->

                </div> <!--table-content-->
            </div><!--main-area-->
    </form>

    <script>

        $(document).ready(function () {
          //  alert("Check Please");
            var text= $(this).closest('tr').find('span:contains(LEATHER-)').text().trim();
                                        console.log("text is : " + text);
                                        if(text !=""){
                                            leather_finishing_form_add(text);
                                        }
                                        else{
                                            leather_finishing_form_remove(text);
                                        }

            

           // $(".tableborder").stickyTableHeader();

             $("#sample_entry_form").submit(function (event) {

                $bom_status = $("#status").val();

              //  alert($bom_status);

                if (!confirm("Are you sure BOM status is " +$bom_status+ "???")) {
                        event.preventDefault();
                        return false;
                    }


                  var x= ($('.clk_chk').length)/2;

                        if (x>0) {
                            alert( x +" Material you have not checked yet. Pleae check.");
                            event.preventDefault();
                        } else {
                            return;
                        }

                });


              $("body").on("click","tr",function(){

                $(this).find(".clk_chk").css("background-color","yellow");
                $(this).find("td").removeClass("clk_chk");
              

            })


                $("body").on("change",".srf",function(){
                    var season=$("#season").val();
                    var season_year=$("#season_year").val();
                    var order=$("#order").val();
                    var seq=$("#seq").val();

                    var srfno=season+season_year+"-"+order.trim()+"/"+seq.trim();
                    $("#srf_no").val(srfno);
                    SRF_NO_CHECK(srfno);

                });


                $("#srf_no").on("blur", function () {
                    var srf = $(this).val();
                    SRF_NO_CHECK(srf);

                });

            function SRF_NO_CHECK(srf){
                 $.ajax({url: "include/function_sample.php"
                    , data: {token: 'srf_check', sample_order_no: srf}
                    , success: function (data) {
                        if (data == 1) {
                            alert('Sampler Order No: ' + srf + ' already exists.');
                            $(this).focus();
                        }
                    }
                });
            }



            $('body').on('click', '#edit_bom_for_sample', function () {

                if ($('#edit_bom_for_sample').is(':checked')) {

                    if (confirm("Are you want to create a duplicate copy on this BOM???") == false) {
                        $(this).attr('checked', false);
                        return;
                    }
                } else {
                    if (confirm("Are you want to reload for remove your change???") == true) {
                        var bom = $('#BOM_ID').val();
                        var hash = "#";
                        if (bom.indexOf(hash) != -1) {
                            alert(str2 + " found");

                            console.log("# is available");
                            location.reload(true);

                        } else {

                            $.ajax({
                                url: 'techsheet/ajax_bom_for_sample_pd.php',
                                type: 'get',
                                data: {BOM_ID: bom},
                                beforeSend: function () {
                                    $('#details').html('<i class="fa fa-spinner"></i>Reloading....');
                                },
                                success: function (result) {
                                    $('#details').html(result);
                                },
                                complete:function(){
                                     $(".material").each(function(i,j){
                                        var x=$(this).val();
                                       // console.log("x is :" + x);
                                        if(x!=''){
                                            $(this).closest("tr").find(".elementcell").css("background-color", "yellow");
                                             $(this).closest("tr").find(".clk_chk").css("background-color", "red");
                                        }else{
                                           $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
                                        }

                                    });
                                }
                            });
                        }
                        return;
                    }


                }

                // $("#qc_ob_submit").attr('disabled',!$('.chk_qc').is(':checked'));

                if ($('#edit_bom_for_sample').is(':checked')) {
                    $('.clr').removeAttr('disabled', 'disabled');

                } else {
                    $('.clr').attr('disabled', 'disabled');

                }
                /* $('.clr').each(function(){

                 }); */
            });

           



            $('body').on('blur', '#apex_sales_part', function () {
                var src = $(this).val();
                //$("#last").val(src);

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

            $('#apex_sales_part').keypress(function (event) {
                var x = event.which;
                if (x == 32) {

                    var v = $(this).val();
                    var n = $(this).attr('name');
                    var n2 = $('#last').attr('name');
                    var v2 = $('#last').val();
                    var fid = $(this).attr('id');

                    var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                    var cri = n + " LIKE '" + v + "%'";
                    search_helper(data_src, cri, n, fid);
                    $('#search_val').show();
                    return false;
                }
            });




            $('#bom_no').keypress(function (event) {
                var x = event.which;
                if (x == 32) {

                    var v = $(this).val();
                    var n = $(this).attr('name');
                    var n2 = $('#apex_sales_part').attr('name');
                    var v2 = $('#apex_sales_part').val();
                    var fid = $(this).attr('id');
                    var data_src = '<?php echo base64_encode("tbl_BOM"); ?>';

                    var cri = n2 + "='" + v2 + "' AND " + n + " LIKE '" + v + "%'";
                    search_helper(data_src, cri, n, fid);
                    $('#search_val').show();
                    return false;
                }
            });

            /* $('body').on('click','#bom_details', function(){
             console.log('click lagse');
             var bom=$('#bom_no').val();
             $.ajax({
             url:'ajax/ajax_bom.php',
             type:'get',
             data:{BOM_ID:bom},
             success: function(result){
             $('#details').html(result);
             }

             });

             });
             */

            $('body').on('click', '#bom_search', function () {
                $("#bom_search_win").dialog({
                    width: 400,
                    modal: true,
                    title: "Search Spec Sheet",
                    buttons:
                            {
                                "Ok": function () {

                                    $(this).dialog("close");

                                    var bom = $('#bom_no').val();
                                    $.ajax({
                                        url: 'techsheet/ajax_bom.php',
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

                                }, Cancel: function () {

                                    $(this).dialog("close");

                                }
                            }
                });
            });

            var rdo_bom_no = '';
            var rdo_alternate = '';
            var str_revision = '';
            var str_apex_sales_part = '';


            /* On radio button click get article and revision Start*/

            $('body').on('change', '.rdo_bom_no', function () {

                if ($(this).is(':checked')) {
                    var radio_id = $(this).attr('id');
                    rdo_bom_no = $(this).val();
                    var part_id = '#APEX_SALES_PART' + radio_id;
					var art=$(part_id).val();
					//article_group_check(art);
					console.log(art);

                }
            });


            $('body').on('change', '#hidden_article', function () {
                var art=$(this).val();
                //article_group_check(art);
            });



				function article_group_check(article){
										// Group Check
										// Group Check
							//var s= $("#current_season").val();
							var src =article;//=$("#hidden_article").val().trim();


							var season= $("#season").val();
							var season_year= $("#season_year").val();
							var s=season+season_year;

							var src =article;//=$("#hidden_article").val().trim();
								if(s==""){
																alert("To get Group suggestion, please select Season first");
																	}else{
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
																	}

				}



            /* On radio button click get article and revision END*/


            $('body').on('click', '#search_BOM', function () {
                $("#bom_search_form").dialog({
                    height: 400,
                    width: 530,
                    modal: true,
                    title: "SEARCH PSEC SHEET",
                    buttons:
                            {
                                "Ok": function () {

                                    $(this).dialog("close");

                                    var formData = $('#bom_search_form_submit');
                                    $.ajax({
                                        url: "techsheet/ajax_bom_search.php",
                                        type: "POST",
                                        data: formData.serialize(),
                                        async: false,
                                        beforeSend: function () {
                                            $('#win_bom_search_result').dialog({
                                                modal: true,
                                                width: 900,
                                                height: 'auto',
                                                title: "Click on Edit for Edit Mode.."});

                                            $('.msg').fadeIn();
                                            $('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');

                                        },
                                        success: function (data) {
                                            $('.msg').fadeOut();

                                            $('#win_bom_search_result').dialog({
                                                buttons: {
                                                    "Ok": function () {

                                                        if ($('.rdo_bom_no').is(':checked')) {
                                                            var bom = rdo_bom_no;
                                                            console.log(bom);
                                                            $('.clr').val('');

                                                            $.ajax({
                                                                url: 'techsheet/ajax_bom_for_sample_pd.php',
                                                                //url:'ajax/ajax_bom.php',
                                                                type: 'get',
                                                                data: {BOM_ID: bom},
                                                                beforeSend: function () {
                                                                    $('#details').html('<i class="fa fa-spinner"></i>Loading....');
                                                                },
                                                                success: function (result) {
                                                                    $('#details').html(result);
                                                                    $('#BOM_ID').val(bom);
                                                                },
                                                                complete:function(){
                                                                    $(".material").each(function(i,j){
                                                                        var x=$(this).val();
                                                                        console.log("953 : " + x);
                                                                        if(x!=''){
                                                                            $(this).closest("tr").find(".elementcell").css("background-color", "yellow");
                                                                            $(this).closest("tr").find(".clk_chk").css("background-color", "red");
                                                                        }else{
                                                                           $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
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



             $("body").on('change blur',".material",function(){
                var x=$(this).val();
                var id=$(this).attr("id");
                 var inputElem = document.getElementById(id);
                if(x!=''){
                    $(this).closest("tr").find(".elementcell").css("background-color", "yellow");

                     var p_m=$(this).closest("tr").find(".hide_material").val();

                     if(x!=p_m){
                        $(this).css("color","blue");
                     }else{
                         $(this).css("color","black");
                     }

                }else{
                   $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
                }

            });

            $("body").on('change blur',".MATERIALDESC",function(){
                var x=$(this).val();
                if(x!=''){
                    $(this).closest("tr").find(".elementcell").css("background-color", "yellow");
                }else{
                   $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
                }

            });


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
                                      // $(".LEATHER_FINISHING").find("#" + $.escapeSelector(element)).remove();

                                        }



            $('#cust_name').change(function () {
                var src = $(this).val();
                console.log(src);
                $.ajax({
                    url: 'ajax_cust.php',
                    type: 'POST',
                    data: {name: src},
                    beforeSend: function () {
                        console.log("eit");
                    },
                    dataType: 'json',
                    success: function (data) {

                        console.log(src);

                        if (data) {

                            var agent = data.agent_responsible;
                            var currency = data.currency;
                            var size_region = data.size_region;
                            var sample_cat = data.sample_cat;
                            $('#agent_responsible').val(agent);
                            $('#currency').val(currency);
                            $('#sample_cat').val(sample_cat);

                            $("#cust").val(src);
                            $("#apex_code").val(src);


                            console.log(agent);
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


        });
    </script>

    <?php
}

function sample_save_submit_pd() {

	include 'admin/connection.php';

	$user_id = $_SESSION['SESS_MEMBER_ID'];

	if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
		$msg = "Form Already Submitted ";
		message($msg);
		return false;
	endif;

	$_SESSION['prevFormID'] = $_POST['user_from_id'];

	$action = $_POST['action'];
	$prev_order_id = 0;
	$prev_order_id = ReturnFieldValue("[tbl_serial_manage]", "", "sample_order_id");

	$sample_order_id = $prev_order_id + 1;

	$Return = odbc_autocommit($conn_db, FALSE);

	odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET sample_order_id=$sample_order_id");

	$customer = array();
	if (isset($action) == true && $action == 'Save') {

		$BOM_no = clean($_POST['BOM_ID']);
		$sample_order_no = clean($_POST['sample_order_no']);
		$sample_type = clean($_POST['sample_type']);

		$season = clean($_POST['season']);
		$season_year = clean($_POST['season_year']);

		$s_order = $_POST['order'];
		$s_seq = $_POST['seq'];

		$cust_code = '';
		$cust_name = '';

        $filler_knife = $_POST['filler_knife'];
        $filler_mold = $_POST['filler_mold'];
        $size_range = $_POST['size_range'];

		$cust_code = clean($_POST['cust_name']);

		if ($cust_code != '') {

			$cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name"));
		}
		$apex_sales_part = '';
		$last = '';
		if (isset($_POST['hidden_article'])) {
			$apex_sales_part = clean($_POST['hidden_article']);
		}

		$old_apex_aritcle = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "[old_apex_article]");

		if (isset($_POST['hidden_last'])) {
			$last = clean($_POST['hidden_last']);
		}

		$pair = clean($_POST['pair']);
		if ($pair == '') {
			$pair = 0;
		}

		$productionQty = clean($_POST['productionQty']);
		if ($productionQty == '') {
			$productionQty = 0;
		}

		$size = clean($_POST['size']);
		if ($size == '') {
			$size = 0;
		}

		$sock_label = clean($_POST['sock_label']);
		$sock_design = clean($_POST['sock_design']);
		$request_date = date("Y-m-d", strtotime(clean($_POST['request_date'])));
		$delivery_date = date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
		$awb_no = clean($_POST['awb_no']);
		$dispatch_date = date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
		$awb_no2 = clean($_POST['awb_no2']);
		$dispatch_date2 = date("Y-m-d", strtotime(clean($_POST['dispatch_date2'])));
		$awb_no3 = clean($_POST['awb_no3']);
		$dispatch_date3 = date("Y-m-d", strtotime(clean($_POST['dispatch_date3'])));

		$pd = clean($_POST['pd']);
		$sample_status = clean($_POST['sample_status']);
		$approval = clean($_POST['approval']);
		$approved_date = date("Y-m-d", strtotime(clean($_POST['approved_date'])));

		$agent_responsable = clean($_POST['agent_responsable']);
		$pd_sl_no = clean($_POST['pd_sl_no']);

		$project = $_POST["project"];
		$sample_pictogram_info = $_POST["sample_pictogram_info"];

		$str = "SELECT MAX(pd_sl_no) as pd_sl_no
			  FROM
			  (select isnull(pd_sl_no,0) as pd_sl_no, SUBSTRING(sample_order_no,1,2) as season,SUBSTRING(sample_order_no,3,2) as season_year
			  from [tbl_sample_order]
			  union all
			  select isnull(pd_sl_no,0) as pd_sl_no, season, season_year from tbl_sample_info) a
			  WHERE season='$season' and season_year=$season_year";

		$str = "SELECT MAX(pd_sl_no) as pd_sl_no
			  FROM
			  (select isnull(pd_sl_no,0) as pd_sl_no, SUBSTRING(sample_order_no,1,2) as season,SUBSTRING(sample_order_no,3,2) as season_year
			  from [tbl_sample_order]
			  union all
			  select isnull(pd_sl_no,0) as pd_sl_no, season, season_year from tbl_sample_info) a
			  WHERE season='$season' and season_year=$season_year";

		//$rls=odbc_exec($conn_db,$str);
		//$pd_sl_no=odbc_result($rls,"pd_sl_no");

		$pd_sl_no = 1;

		$article_order_type = clean($_POST['article_order_type']);

		$remarks = clean($_POST['remarks']);
		$remarks2 = clean($_POST['remarks2']);
		$remarks3 = clean($_POST['remarks3']);

		$sample_cat = clean($_POST['sample_cat']);
		$sample_cat_status = clean($_POST['sample_cat_status']);
		$sample_cat_status_date = date("Y-m-d", strtotime(clean($_POST['sample_cat_status_date'])));

		$sample_level = $_POST['sample_level'];
		$remarks_category = $_POST['remarks_category'];
		$remake_category = $_POST['remake_category'];
		$remake_reason = trim($_POST['remake_reason']);

		$user_name = $_SESSION["SESS_MEMBER_ID"];
		$entry_date = date('Y-m-d');
		$update_date = date('Y-m-d H:i:s');

		$group_no = $_POST['group_no'];

		/* If material Change then create a bom  */

		$ref_no = '';
		$bom_status = '';
		$release_status = 'COMPLETE';

		/* if ($_SESSION['SESS_AREA'] == 'PD') {
			            $release_status = 'COMPLETE';
			        } else {
			            $release_status = 'PLANNED';
		*/

		$element_sl = $_POST['element_sl'];
		$article = $_POST['hidden_article'];
		$last = $_POST['hidden_last'];
		$revision = $_POST['hidden_revision'];
		$alternate = $_POST['hidden_alternation'];
		$sock_knife_no = $_POST['sock_knife_no'];
		$note = $_POST['note'];
		$pd = $_POST['pd'];
		$revision_remarks = $_POST['revision_remarks'];

		$status_of_bom = $_POST['status_of_bom'];
		$status_comment = $_POST['status_comment'];

		$mould_number = $_POST['mould_number'];

		$entry_date = date('Y-m-d');

		$bmno = $_POST['BOM_NO'];

		$previous_status_of_bom = ReturnFieldValue("tbl_bom_master", "bom_no=$bmno", "status_of_bom");

		if ($previous_status_of_bom == "Partially Complete" && $status_of_bom == "Complete") {
			if (SeekRecord("tbl_sample_info", "bom_no='$bmno' AND release_status='COMPLETE'") == true) {
				odbc_exec($conn_db, "UPDATE tbl_sample_info SET bom_complete_date='" . $entry_date . "' WHERE bom_no='$bmno' AND release_status='COMPLETE'");
			}

		}

		if (isset($_POST['create_copy'])) {

			$BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
			$BOM_NO++;

			$BOM_no = $BOM_NO;

			odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

			$ref_no = $_POST['BOM_NO'];

			//Save data into Master Table
			$qry = "";
			$qry = "INSERT INTO [tbl_bom_master]
           ([bom_no],[apex_sales_part],[last]
           ,[revision],[alternativeno]
           ,[note],[sock_knife_no],[user_id],[status_of_bom],[status_comment]
           ,[entry_date],[mould_number]
           )
     VALUES
            ('$BOM_NO','$article','$last','','',"
				. "'$note','$sock_knife_no','$user_id','$status_of_bom','$status_comment','$entry_date','$mould_number') ";

			odbc_exec($conn_db, $qry);


                     
    //mouldedfiller
//    $qry="INSERT INTO [tbl_bom_master_filler]
//    ([apex_sales_part],[filler_knife]
//    ,[filler_mold],[size_range],[site]
//    ,[user_id],[entry_date],[bom_no]
//    ) VALUES ('$article','$filler_knife','$filler_mold','$size_range','CDUNT','$user_id','$entry_date','$BOM_NO') ";

//    odbc_exec($conn_db,$qry);

//    $qry="UPDATE tbl_bom_master_filler"
//         . " SET"

//         . " filler_knife='$filler_knife'"
//         . ", filler_mold='$filler_mold'"
//         . ", size_range='$size_range'"
//         . " WHERE apex_sales_part='$article'";
//         odbc_exec($conn_db,$qry);

 

		} else {

			$BOM_NO = $_POST['BOM_NO'];

			/* Insert into Bom History */
			$SQL = "INSERT INTO tbl_BOM_history SELECT * FROM tbl_BOM where BOM_NO='$BOM_NO'";
		//	odbc_exec($conn_db, $SQL);

			bom_checkpoint_set($BOM_NO, $conn_db);

			/* Delete form BOM table */
			$SQL = "DELETE FROM tbl_BOM where BOM_NO='$BOM_NO'";

		//	odbc_exec($conn_db, $SQL);
			/**
			 * Create A backup of master data
			 */
			$sql = "INSERT into tbl_bom_master_history select * from tbl_bom_master where bom_no='$BOM_NO'";
		//	odbc_exec($conn_db, $sql);

			/**
			 * Update master table information
			 */
			$qry = "UPDATE tbl_bom_master"
				. " SET"
				. " apex_sales_part='$article'"
				. ", last='$last'"
				. ", revision='$revision'"
				. ", alternativeno='$alternate'"
				. ", sock_knife_no='$sock_knife_no'"
				. ", note='$note'"
				. ", revision_remarks='$revision_remarks'"
				. ", update_by='$user_id'"
				. ", status_of_bom='$status_of_bom'"
				. ", status_comment='$status_comment'"
				. ", mould_number='$mould_number'"
				. " WHERE bom_no='$BOM_NO'";
		//	odbc_exec($conn_db, $qry);

 /**
         * Create A backup of Mould master data
         */
     //   $sql="insert into tbl_bom_master_filler_history select * from tbl_bom_master_filler where apex_sales_part='$article'";
    //    odbc_exec($conn_db,$sql);


        //mouldedfiller

// $qry="UPDATE tbl_bom_master_filler"
// . " SET"

// . " filler_knife='$filler_knife'"
// . ", filler_mold='$filler_mold'"
// . ", size_range='$size_range'"
// . " WHERE apex_sales_part='$article'";
// odbc_exec($conn_db,$qry);


for($i = 0; $i < 15; $i ++) {
    $finishing_field = "LEATHER_" . $i . "_color_finishing";
    if (isset ( $_POST [$finishing_field] )) {
        $element = "LEATHER-" . $i;
        $color = $_POST ["LEATHER_" . $i . "_color"];
        foreach ( $_POST ["LEATHER_" . $i . "_color_finishing"] as $f => $val ) {
            $leather_color_finishing .= "('" . $BOM_NO . "','" . $element . "','" . $color . "','" . $val . "','" . $user_id . "','" . $entry_date . "'," . PNO . "),";
        }
    }
}

if ($leather_color_finishing != "") {
    $leather_color_finishing = rtrim ( $leather_color_finishing, "," );
  echo  $query = "INSERT INTO tbl_BOM_material_color_finishing (bom_no,element,color, color_finishing, user_id, entry_date, pno) VALUES " . $leather_color_finishing;
//odbc_exec ( $conn_db, $query );
}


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
            $basequantity = $_POST['base_quantity' . $sl];
			$grade = $_POST['grade' . $sl];
			$rate = 0;
			$apex_part_code = '';

			$rate = 0;

			if (isset($_POST['get_rate'])) {
				$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
			}
			if ($rate == '') {
				$rate = 0;
			}
			;
			if ($quantity == '') {
				$quantity = 0;
			}
            if ($basequantity == '') {
				$basequantity = 0;
			}
			$um = $_POST['um' . $sl];

			if (strlen(trim($material)) > 0) {

				$value .= " ('$BOM_NO','$article','$last','$revision','$alternate','$group_no',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$op_no','$entry_date','$user_id',$rate, '$ref_no','$material','$MATERIALDESC', '$um', '$grade','$basequantity') ,";
			}
		}
		$value = rtrim($value, ",");

		$sql = "INSERT INTO [tbl_BOM]
                   ([BOM_NO]
                   ,[APEX_SALES_PART],[LAST]
                   ,[REVISION] ,[ALTERNATIVENO],[bom_group]
                   ,[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE]
                   ,[ELEMENT],[MATERIAL],[MATERIALDESC]
                   ,[position],[finish_type],[stampa_code]
                   ,[UOM],[QUANTITY],[op_no]
                   ,[CREATEDATE],[user_id]
                   ,[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS]
                  ,[UNIT_MEAS_IFS],[grade],[basequantity]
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
					$file_new_name = uniqid($BOM_NO . "_" . $field_name . "_") . "." . $ext[count($ext) - 1];
					$target_path = $path . $file_new_name;
					$file_path = odbc_result($rs_i, 'file_path');

					copy($file_path, $target_path); // Copy File From Reference BOM

					$value .= "('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
				} else {
					$value .= "('$BOM_NO','$field_name','','','$entry_date','$user_id') ,";
				}
			} // End WHILE
			$value = rtrim($value, ",");
			$sql = " INSERT INTO [tbl_bom_img_path]
                       ([bom_no]
                       ,[field_name]
                       ,[file_name]
                       ,[file_path]
                       ,[entry_date]
                       ,[user_id])
                    VALUES " . $value;
		//	odbc_exec($conn_db, $sql);
		} // create copy file end

		if (isset($_POST['chk_SHOE'])) {
			// if checkbox is check then change the image.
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
			//	odbc_exec($conn_db, $Query);
			}
		}

		/* shoe_img end */
		/* lebel_img */
		if (isset($_POST['chk_LABEL'])) {
			// if checkbox is check then change the image.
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

		if (isset($_POST['chk_SOCKS'])) {
			// if checkbox is check then change the image.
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
		if (isset($_POST['chk_OUTSOLE'])) {
			// if checkbox is check then change the image.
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

		if (isset($_POST['chk_PICTOGRAM'])) {
			// if checkbox is check then change the image.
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

		///----------------- BOM Information

		/* save data into sample_info table */

		$sql = "INSERT INTO [tbl_sample_info]
           ([sample_order_id],[sample_order_no],[sample_type],[cust_code],[cust_name]
		   ,[apex_sales_part],[old_apex_aritcle],[last],[group_no],[pre_group_no]
           ,[pair],[productionQty],[size],[sock_label]
           ,[sock_design],[request_date],[delivery_date]
           ,[awb_no],[dispatch_date]
           ,[awb_no2],[dispatch_date2]
           ,[awb_no3],[dispatch_date3]
           ,[pd],[sample_status]
           ,[approval],[approved_date],[agent_responsable],[pd_sl_no],[article_order_type]
		   ,[remarks],[remarks2],[remarks3]
		   ,[sample_cat],[sample_cat_status],[sample_cat_status_date]
           ,[sample_level],[remarks_category],[remake_category],[remake_reason]

           ,[BOM_no],[valid],[user_name],[entry_date],[bom_status],[release_status]
		   ,[season],[season_year], [s_order],[s_seq], [bom_connect_date],[project],[sample_pictogram_info])
			VALUES
           ($sample_order_id,'$sample_order_no','$sample_type','$cust_code','$cust_name',
		   '$apex_sales_part','$old_apex_aritcle','$last','$group_no','$group_no',
		    $pair, $productionQty, '$size','$sock_label',
		   '$sock_design', '$request_date','$delivery_date','$awb_no','$dispatch_date',
           '$awb_no2','$dispatch_date2',
           '$awb_no3','$dispatch_date3',
		   '$pd','$sample_status',
		   '$approval','$approved_date', '$agent_responsable','$pd_sl_no','$article_order_type',
		   '$remarks','$remarks2','$remarks3',
		   '$sample_cat','$sample_cat_status','$sample_cat_status_date',
           '$sample_level','$remarks_category','$remake_category','$remake_reason',

           '$BOM_no',1,'$user_name','$entry_date','$bom_status','$release_status',
		   '$season', $season_year,$s_order, $s_seq,'$entry_date','$project','$sample_pictogram_info')";

		odbc_exec($conn_db, $sql);

		if (!odbc_error()) {
			odbc_commit($conn_db);
			echo '<script language="javascript">	alert("sample ' . $sample_order_id . ' Save Successfully with BOM ' . $BOM_no . '");	</script>';

			//	sample_bom_print($sample_order_id);
		} else {
			odbc_rollback($conn_db);
		}

		odbc_close($conn_db);
	}
}

function sample_bom_print($sample_order_id) {

	//$title = getcwd() . '\\bom_img\\';
	$title = getcwd();

	$query = "SELECT *
	 FROM   AFLDB.dbo.tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no
	 WHERE tbl_sample_info.sample_order_id='$sample_order_id'
	 ORDER BY tbl_BOM.BOM_NO";

	/*$query = "
     SELECT tbl_BOM.BOM_NO, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_sample_info.season, tbl_sample_info.season_year, tbl_sample_info.cust_name, tbl_bom_master.apex_sales_part, tbl_bom_master.last, tbl_bom_master.bom_no, tbl_sample_info.pair, tbl_sample_info.size, tbl_sample_info.group_no, tbl_sample_info.remarks, tbl_bom_master.sock_knife_no, tbl_bom_master.status_of_bom, tbl_bom_master.SOCKS_BRANDING, tbl_bom_master.revision_remarks
     FROM   (AFLDB.dbo.tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN AFLDB.dbo.tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no
      WHERE tbl_sample_info.sample_order_id in($sample_order_id)
     ORDER BY tbl_bom_master.bom_no
    ";*/

    $query = "SELECT tbl_BOM.BOM_NO, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_sample_info.season, tbl_sample_info.season_year, tbl_sample_info.cust_name, tbl_bom_master.apex_sales_part, tbl_bom_master.last, tbl_bom_master.bom_no, tbl_sample_info.pair, tbl_sample_info.size, tbl_sample_info.group_no, tbl_sample_info.remarks, tbl_bom_master.sock_knife_no, tbl_bom_master.status_of_bom, tbl_bom_master.SOCKS_BRANDING, tbl_bom_master.revision_remarks, tbl_bom_master_filler.filler_knife, tbl_bom_master_filler.filler_mold, tbl_bom_master_filler.size_range
    FROM  ( (AFLDB.dbo.tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN AFLDB.dbo.tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no)LEFT OUTER JOIN tbl_bom_master_filler tbl_bom_master_filler on tbl_bom_master_filler.bom_no=tbl_bom_master.BOM_NO
     WHERE tbl_sample_info.sample_order_id in($sample_order_id)
    ORDER BY tbl_bom_master.bom_no";




	$filename = 'sample_TS'; // 'sample_with_BOM';

	$daterange = "TECHNICAL SHEET FOR SAMPLE";
	$sample_order_no = "sample_techsheet_";
	ReturnFieldValue("tbl_sample_info", "sample_order_id in($sample_order_id)", "sample_order_no");

	$sample_order_no = str_replace("/", "-", $sample_order_no);

	crystalreport($filename, $query, $title, $daterange, $sample_order_no);
}

function pd_sample_list_for_update() {
	?>
    <div class="sidebar">
        <ul>
            <li><a>abid</a></li>
            <span id="load"></span>
        </ul>
    </div><!---sidebar-->

    <div class="main-area">
        <div class="table-content">
            <div class="row-fluid">
                <div class="col-md-2">
                    <form method="POST" action="techsheet.php">
                        <input type="hidden" name="sql" value="pd_sample_list_for_update_search_result">

                        <div class="widget">
                            <div class="widget-title">
                                Search Criteria
                            </div>
                            <div class="padded">

                            <div class="thumbnail">
                            <input type="checkbox" name="chk_id" checked="checked">
                                Sample <input type="radio" name="search_field" value="sample_order_id" checked>
                                ID <input type="radio" name="search_field" value="sample_order_no">No

                                <input type="text" class="form-control" name="field_value">
                            </div>

                            <div class="thumbnail">
                            <input type="checkbox" name="chk_season"> SEASON</br>
                                <select name="season"  class="input-mini">
                                    <option value=""></option>
                                    <option value="AW">AW</option>
                                    <option value="SS">SS</option>
                                    <option value="MD">MD</option>
                                </select>
                                <select name="season_year" class=" input-mini">
                                    <option value=""></option>
                                    <?php
$y = date("y") + 1;

	for ($y; $y > 14; $y--) {
		echo '<option value="' . $y . '">' . $y . '</option>';
	}
	?>
                                </select>

                            </div>

                           <div class="thumbnail">
                            <input type="checkbox" name="chk_sample_type"> SAMPLE TYPE</br>
                                <select type="text" name="sample_type" class="form-control">
                                    <option value="Sales Sample"> Sales Sample </option>
                                    <option value="Confirmation Sample"> Confirmation Sample </option>
                                    <option value="Publicity Sample"> Publicity Sample </option>
                                    <option value="Fair Sample">Fair Sample </option>
                                    <option value="Fit Test Sample"> Fit Test Sample </option>
                                    <option value="Lab Test Sample"> Lab Test Sample</option>
                                    <option value="Development Sample"> Development Sample</option>
                                </select>

                            </div>

                            <div class="thumbnail">
                            <input type="checkbox" name="chk_group_no">Group No
                             <select type="text" name="group_no" class="form-control" >
                                    <option value=""></option>
                                    <option value="GROUP 1">GROUP 1</option>
                                    <option value="GROUP 2">GROUP 2</option>
                                    <option value="GROUP 3">GROUP 3</option>

                                </select>
                            </div>

                            <div class="thumbnail">
                            <input type="checkbox" name="chk_bom_no">BOM No
                             <input type="text" name="bom_no" class="form-control">
                            </div>

                            <div class="thumbnail">
                            <input type="checkbox" name="chk_article">Article
                             <input type="text" name="apex_sales_part" class="form-control">
                            </div>

                            </div>
                            <div class="widget-title">
                                <button type="submit" class="btn btn-default">Search</button>
                            </div>
                        </div>
                    </form>
                </div>


    <?php
}

function pd_sample_list_for_update_search_result() {
	//ECHO '<div id="sample_info_edit" style="display:none">';

	pd_sample_list_for_update();

	?>
    <div class="col-md-10">
    <?php
include 'admin/connection.php';

	$condition = "";

	$user_id = $_SESSION['SESS_MEMBER_ID'];
	if (isset($_POST["chk_id"])) {
		$field = $_POST['search_field'];
		$value = $_POST['field_value'];
		$condition .= " AND s.$field='$value'";
	}

	if (isset($_POST["chk_season"])) {
		$season = $_POST['season'];
		$season_year = $_POST['season_year'];
		$condition .= " AND s.Season='$season' AND s.season_year=$season_year";
	}

	if (isset($_POST["chk_sample_type"])) {
		$sample_type = $_POST['sample_type'];
		$condition .= " AND s.sample_type='$sample_type'";
	}

	if (isset($_POST["chk_group_no"])) {
		$group_no = $_POST['group_no'];
		$condition .= " AND s.group_no='$group_no'";
	}

	if (isset($_POST["chk_article"])) {
		$apex_sales_part = $_POST['apex_sales_part'];
		$condition .= " AND s.apex_sales_part='$apex_sales_part'";
	}

	if (isset($_POST["chk_bom_no"])) {
		$bom_no = $_POST['bom_no'];
		$condition .= " AND s.bom_no=$bom_no";
	}

	/*** SRF with Mateial START **/
	$columns = '';

	$q = " SELECT distinct element from tbl_bom b, tbl_sample_info s where b.BOM_NO=s.BOM_NO and b.element<>'LAST' and s.valid=1  $condition  GROUP BY b.element order by b.element;";

	$rrs = odbc_exec($conn_db, $q);

	while (odbc_fetch_row($rrs)) {
		$val = odbc_result($rrs, 'element');
		$columns .= "[" . $val . "],";
	}

	$columns = rtrim($columns, ",");

	$sql = "SELECT BOM_NO,sample_order_no,cust_name, group_no, sample_type, LAST,APEX_SALES_PART,sock_knife_no, $columns
    FROM (
    SELECT b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, s.sample_order_no,  s.cust_name, s.group_no, s.sample_type, m.sock_knife_no FROM tbl_bom_master m,
    tbl_BOM b, tbl_sample_info s
    WHERE b.bom_no=s.bom_no AND b.bom_no=m.bom_no $condition
    GROUP BY b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, s.sample_order_no,  s.cust_name,  s.group_no, s.sample_type,m.sock_knife_no
    ) as X
    PIVOT (
    max(MATERIAL)
    for ELEMENT in ($columns)
    ) as PVT GROUP BY BOM_NO,sample_order_no,LAST,APEX_SALES_PART, cust_name, group_no, sample_type,sock_knife_no, $columns;
    ";

	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SRF WHITH MATERIAL DETAILS';
	$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

	/*** SRF with Mateial ENd **/

	$query = "SELECT distinct s.sample_order_id,s.cust_name,s.season,s.season_year,s.sample_order_no,s.pd_sl_no"
		. ", s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article FROM [tbl_sample_info] s LEFT OUTER JOIN  tbl_article_last a on s.apex_sales_part=a.apex_sales_part "
		. " where  s.valid=1 $condition";

	$query = "SELECT distinct s.sample_order_id,s.cust_name,s.season,s.season_year,s.sample_order_no,s.pd_sl_no, s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article, spec_status
 FROM [tbl_sample_info] s
LEFT OUTER JOIN tbl_article_last a on s.apex_sales_part=a.apex_sales_part
LEFT OUTER JOIN (
select top 1 sample_order_no, '' spec_status
case when ord.spec_status in(2,6) then 'TS in Floor' else '' end spec_status, ord.sample_order_no from view_im_order_with_sample ord
LEFT OUTER JOIN  IFS_CUSTOMER_ORDER_INV_JOIN inv on ord.shop_order_no= inv.SHOP_ORDER
WHere inv.SHOP_ORDER is null
and ord.spec_status in(2,6)
and im_status <>'Planned'
) sp on s.sample_order_no=sp.sample_order_no
where  s.valid=1 $condition
order by sample_order_no";

	$query = "SELECT distinct s.sample_order_id,s.cust_name,s.season,s.season_year,s.sample_order_no,s.pd_sl_no, s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article, '' spec_status
 FROM [tbl_sample_info] s
LEFT OUTER JOIN tbl_article_last a on s.apex_sales_part=a.apex_sales_part
where  s.valid=1 $condition
order by sample_order_no";

	$query = "SELECT distinct s.sample_order_id,s.cust_name,s.season,s.season_year,s.sample_order_no,s.pd_sl_no, s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article, isnull(sp.not_floor,100) not_floor ,sp.floor,  s.group_no
 FROM [tbl_sample_info] s
LEFT OUTER JOIN tbl_article_last a on s.apex_sales_part=a.apex_sales_part
LEFT OUTER JOIN (
select sample_order_no, sum(floor) floor, sum(not_floor) not_floor
    from (
    select
    case when ord.spec_status in(2,6) then 1 else 0 end floor,
    case when isnull(ord.spec_status,100) not in(2,6) then 1 else 0 end not_floor, ord.sample_order_no from view_im_order_with_sample ord
    LEFT OUTER JOIN  IFS_CUSTOMER_ORDER_INV_JOIN inv on ord.shop_order_no= inv.SHOP_ORDER
    WHere inv.SHOP_ORDER is null
    and im_status <>'Planned'
    ) x GROUP BY sample_order_no

) sp on s.sample_order_no=sp.sample_order_no
where  s.valid=1 $condition
order by sample_order_no";

	$rs = odbc_exec($conn_db, $query);

	echo '<div class="widget">'
		. '<div class="widget-title">SEARCH RESULT <button type="button" class="btn btn-min" id="btn_srf_print"><i class="fa fa-print">Print All</i></button>';
	?>
    <a href="write_excel.php" id="excel" class="btn btn-mini btn-primary pull-right" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
    <?php
echo '</div>';
	echo '<div class="table-responsive padded">';
	echo '<table class="table table-condensed table-datatable" id="datatable-3">
    <thead>
    <tr>
    <td></td>
    <td>SAMPLE ID</td>
    <td>SEASON</td>
    <td>CUSTOMER</td>
    <td>SAMPLE ORDER NO</td>
    <td>GROUP NO</td>
    <td>BOM NO</td>
    <td>ARTICLE</td>
    
    <td>LAST</td>
    <td>ACTION</td>
    </tr>
    </thead>
    <tbdoy>
    ';
	while (odbc_fetch_row($rs)) {
		$bom = odbc_result($rs, "BOM_NO");

		echo '
    <tr>
    <td>

    <input type="checkbox"  class="samples" name="samples[]" value="' . odbc_result($rs, "sample_order_id") . '">
    </td>
    <td><a target="_blank" class="btn btn-mini" href="techsheet.php?m=s_TS&id=' . odbc_result($rs, "sample_order_id") . '"><i class="fa fa-print"> ' . odbc_result($rs, "sample_order_id") . '</i></a></td>

    <td>' . odbc_result($rs, "season") . odbc_result($rs, "season_year") . '</td>
    <td>' . odbc_result($rs, "sample_order_no") . '</td>
    <td>' . odbc_result($rs, "cust_name") . '</td>
    <td>' . odbc_result($rs, "group_no") . '</td>
    <td>' . odbc_result($rs, "BOM_NO") . '</td>
    <td>' . odbc_result($rs, "apex_sales_part") . '</td>
    

    <td>' . odbc_result($rs, "last") . '</td>
    <td>';

		$bom = odbc_result($rs, "BOM_NO");
		//  $spec_status=odbc_result($rs,"spec_status");
		/*if(SeekRecord("[view_im_order_with_sample] "," spec_status not in(2,6) and  BOM_no='$bom'")==false && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true){*/

		/*
			    if(SeekRecord("tbl_order"," order_status=1 AND sample_order_no='". odbc_result($rs, "sample_order_no") ."' AND spec_status in(2,6)")==false){
		*/
		$not_floor = odbc_result($rs, "not_floor");
		$floor = odbc_result($rs, "floor"); //new 14/09/2019

/*
if(SeekRecord("[view_im_order_with_sample] "," spec_status not in(2,6) and  BOM_no='$bom'")==false && SeekRecord("view_im_order_with_sample","BOM_no='$bom'  and im_status <>'Planned' and (isnull(shop_order_no,'') not in (select shop_order from IFS_CUSTOMER_ORDER_INV_JOIN))")==true)
 */
		//  if($not_floor==0 )
		if ($floor > 0) //new 14/09/2019
		{

			echo "TS in Floor";

		} else {

			?>
                        <form method="POST" name="sample_info_edit" action="techsheet.php">
                            <input type="hidden" name="sql" value="sample_info_update_form_pd"/>
                            <input type="hidden" name="sample_order_id" value="<?php echo odbc_result($rs, "sample_order_id"); ?>">
                            <input type="hidden" name="BOM_no" value="<?php echo odbc_result($rs, "BOM_NO"); ?>">
                            <button type="submit" class="btn btn-small"><i class="fa fa-edit"></i>Edit</button>
                        </form>

                        <!-- <form method="POST" name="sample_info_delete" action="techsheet.php"  onsubmit="return confirm('Are you sure you want to Delete sample order id <?php echo odbc_result($rs, "sample_order_id"); ?>?')">
                            <input type="hidden" name="sql" value="sample_info_delete"/>
                            <input type="hidden" name="sample_order_id" value="<?php echo odbc_result($rs, "sample_order_id"); ?>">
                            <input type="hidden" name="BOM_no" value="<?php echo odbc_result($rs, "BOM_NO"); ?>">

                            <button type="submit" class="btn btn-small btn-danger"><i class="fa fa-trash"></i>Delete</button>
                        </form>-->
 <?php

		}
		echo '</td>
                        </tr>';
	}
	echo '</tbody>
    </table>';
	echo '</div>
    </div>
    </div>
    ';
	?>

    <script>

    $("document").ready(function () {

    $("body").on("click","#btn_srf_print",function(){

        var checkedVals = $('.samples:checkbox:checked').map(function() {
                return this.value;
                    }).get();
        var sample=checkedVals.join(",");

        if(sample!=""){
         var url = "techsheet.php?m=s_TS&id="+sample;
        window.open(url, '_blank');
        }

    });
    /*    $("#sample_info_edit").dialog({
        height: 'auto',
        width: 'auto',
        modal: true,
        title: "SAMPLE LIST FOR UPDATE",
        potition: "top"
    });*/
    });


    </SCRIPT>
    <?php
}

function sample_info_delete_pd() {

	include 'admin/connection.php';

	$Return = odbc_autocommit($conn_db, FALSE);

	if (isset($_POST['sample_order_id'])) {

		$sample_order_id = $_POST['sample_order_id'];
		odbc_exec($conn_db, "INSERT INTO tbl_sample_info_history ([sl]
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
      ,[dispatch_date2]
      ,[awb_no3]
      ,[dispatch_date3]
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
      ,[NRIGOCL]) SELECT [sl]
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
      ,[dispatch_date2]
      ,[awb_no3]
      ,[dispatch_date3]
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
      ,[NRIGOCL] FROM tbl_sample_info WHERE sample_order_id=$sample_order_id");

		odbc_exec($conn_db, "DELETE FROM tbl_sample_info WHERE sample_order_id=$sample_order_id");

		odbc_exec($conn_db, "DELETE FROM tbl_released_sample_info WHERE sample_order_id=$sample_order_id");

	}

	if (!odbc_error()) {

		odbc_commit($conn_db);
		echo '<script language="javascript">	alert("Operation Successfully Complete.");	</script>';
	} else {
		odbc_rollback($conn_db);
	}

	odbc_close($conn_db);

	sample_list_for_update();
}

function sample_info_update_form_pd() {
	include 'admin/connection.php';
	odbc_close($conn_db);

	/*
		                      echo '<pre>';
		                      print_r($_POST);
		                      echo '</pre>';
	*/
	?>
                    <!---BOM Search with material-->
    <div id="bom_search_form" style="display:none">

        <div class="row-fluid">

            <div class="col-sm-12" style=" vertical-align: middle;">
                <div class="widget">
                    <form id="bom_search_form_submit">
                        <input type="hidden" name="token" value="bom_search_form_submit">
                        <div class="padded">
                                <div class="row">

                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_last" value="chk_last" /> LAST</label>
                                        </span>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input type="text" name="last" class="populate form-control pull-right" id="last" />

                                    </div>

                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
                                             <?php
include 'admin/connection.php';

	$sql = "SELECT distinct b.apex_sales_part, a.old_apex_article FROM [tbl_bom_master] b LEFT OUTER JOIN tbl_article_last a ON b.apex_sales_part=a.apex_sales_part  order by apex_sales_part";

	$rs = odbc_exec($conn_db, $sql);
	if (!$rs) {
		exit("Error in SQL" . $rs);
	}

	while (odbc_fetch_row($rs)) {
		$apex_sales_part = odbc_result($rs, "apex_sales_part");

		$old_apex_article = odbc_result($rs, "old_apex_article");
		echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . ' ---' . $old_apex_article . '</option>';
	}
	?>
                                        </SELECT>
                                    </div>


                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="upper_leather" class="populate form-control pull-right" id="upper_leather" />
                                    </div>

                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_upper_lining" value="chk_upper_lining"/> LINING</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="lining" class="populate form-control pull-right" id="lining" />
                                    </div>
                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_socks" value="chk_socks"/> SOCKS</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="socks" class="populate form-control pull-right" id="socks" />
                                    </div>
                                    <div class="col-sm-5">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_bom" value="chk_bom"/> SPEC SHEET NO</label>
                                        </span>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="BOM_NO" class="populate form-control pull-right" id="BOM_NO" />
                                    </div>
                                </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

                    <!---BOM Search with material END-->

                    <div id="win_bom_search_result" style="display:none">

                        <div class="row form-group">
                            <div class="col-sm-12" style=" vertical-align: middle;">
                                <div class="text-center msg" style=" vertical-align: middle;">
                                </div>
                                <div id="data_bom_search_result" style="height: 400px; width=100% overflow: scroll; "></div>

                            </div>
                        </div>
                    </div>

    <?php
if (isset($_POST['sample_order_id'])) {

		$sample_order_id = $_POST['sample_order_id'];

		$sql = "SELECT *   FROM tbl_sample_info WHERE sample_order_id=$sample_order_id";

		$rs = odbc_exec($conn_db, $sql);

		while (odbc_fetch_row($rs)) {

			$sample_order_id = odbc_result($rs, "sample_order_id");
			$sample_order_no = odbc_result($rs, "sample_order_no");
			$cust_code = odbc_result($rs, "cust_code");
			$cust_name = odbc_result($rs, "cust_name");
			$apex_sales_part = odbc_result($rs, "apex_sales_part");
			$old_apex_aritcle = odbc_result($rs, "old_apex_aritcle");
			$last = odbc_result($rs, "last");
			$pair = odbc_result($rs, "pair");
			$productionQty = odbc_result($rs, "productionQty");
			$size = odbc_result($rs, "size");
			$sock_label = odbc_result($rs, "sock_label");
			$sock_design = odbc_result($rs, "sock_design");

			$request_date = date("Y-m-d", strtotime(odbc_result($rs, "request_date")));
			if ($request_date == '1970-01-01') {
				$request_date = '';
			}
			$delivery_date = date("Y-m-d", strtotime(odbc_result($rs, "delivery_date")));
			if ($delivery_date == '1970-01-01') {
				$delivery_date = '';
			}
			$pd = odbc_result($rs, "pd");
			$dispatch_date = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date")));
			if ($dispatch_date == '1970-01-01') {
				$dispatch_date = '';
			}
			$sample_status = odbc_result($rs, "sample_status");
			$approval = odbc_result($rs, "approval");
			$agent_responsable = odbc_result($rs, "agent_responsable");
			$remarks = odbc_result($rs, "remarks");
			$picture = odbc_result($rs, "picture");
			$valid = odbc_result($rs, "valid");
			$user_name = odbc_result($rs, "user_name");
			$entry_date = odbc_result($rs, "entry_date");
			$update_date = odbc_result($rs, "update_date");
			$sample_type = odbc_result($rs, "sample_type");
			$awb_no = odbc_result($rs, "awb_no");
			$approved_date = date("Y-m-d", strtotime(odbc_result($rs, "approved_date")));
			if ($approved_date == '1970-01-01') {
				$approved_date = '';
			}
			$remarks2 = odbc_result($rs, "remarks2");
			$remarks3 = odbc_result($rs, "remarks3");
			$awb_no2 = odbc_result($rs, "awb_no2");
			$dispatch_date2 = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date2")));
			if ($dispatch_date2 == '1970-01-01') {
				$dispatch_date2 = '';
			}
			$awb_no3 = odbc_result($rs, "awb_no3");
			$dispatch_date3 = date("Y-m-d", strtotime(odbc_result($rs, "dispatch_date3")));
			if ($dispatch_date3 == '1970-01-01') {
				$dispatch_date3 = '';
			}
			$sample_cat = odbc_result($rs, "sample_cat");
			$sample_cat_status = odbc_result($rs, "sample_cat_status");
			$sample_cat_status_date = date("Y-m-d", strtotime(odbc_result($rs, "sample_cat_status_date")));
			if ($sample_cat_status_date == '1970-01-01') {
				$sample_cat_status_date = '';
			}
			$pd_sl_no = odbc_result($rs, "pd_sl_no");
			$article_order_type = odbc_result($rs, "article_order_type");

			$project = odbc_result($rs, "project");
			$sample_pictogram_info = odbc_result($rs, "sample_pictogram_info");

			$BOM_no = odbc_result($rs, "BOM_no");
			$bom_status = odbc_result($rs, "bom_status");
			$release_status = odbc_result($rs, "release_status");
			$season = odbc_result($rs, "season");
			$season_year = odbc_result($rs, "season_year");
			$s_order = odbc_result($rs, "s_order");
			$s_seq = odbc_result($rs, "s_seq");

			$group_no = strtoupper(odbc_result($rs, "group_no"));
			$pre_group_no = odbc_result($rs, "pre_group_no");

			$sample_level = odbc_result($rs, "sample_level");
			$remarks_category = odbc_result($rs, "remarks_category");
			$remake_category = odbc_result($rs, "remake_category");
			$remake_reason = trim(odbc_result($rs, "remake_reason"));

		}
	}
	?>

                    <form method="POST" name="sample_info_update_submit" id="sample_info_update_submit" action="techsheet.php"   enctype="multipart/form-data" >
                        <input type="hidden" name="sql" value="sample_info_update_form_pd_submit">
                        <input type="hidden" name="action" value="Update">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                        
                        <!-- <script src="js/bom_new_field.js"></script> -->
                        <div class="sidebar">
                            <ul>
                                <li>
                                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                </li>
                                <li>
                                    <a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
                                </li>

                                <li>
                                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                </li>
                                <span id="load"></span>
                            </ul>
                        </div><!---sidebar-->

                        <div class="main-area">
                            <div class="table-content">

                                <div class="row-fluid">
                                    <div class="col-sm-4" id="sample_info">
                                        <div class="widget panel">
                                            <div class="widget-title panel-heading">

                                                <STRONG> Sample Update Form </STRONG>
                                                <span>
                                                    Sample :<?php echo $sample_order_id; ?>
                                                    <input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
                                                </span>
                                                <button class="btn btn-success pull-right">UPDATE</button>

                                                <input type="hidden" name="bom_status" value="<?php echo $bom_status; ?>">
                                                <input type="hidden" name="REF_NO" value="<?php echo $BOM_no; ?>">

                                            </div>
                                            <div class="padded panel-body">


                                            <div class="thumbnail">
                                            <table width="100%">
                                            <tr>
                                                <td><span class="label label-primary">SEASON </span></td>
                                                <td><span class="label label-primary">YEAR </span></td>
                                                <td><span class="label label-primary">ORDER </span></td>
                                                <td><span class="label label-primary">SEQ </span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <select class="input-mini srf" name="season" id="season" required>
                                                        <option></option>
                                                         <option <?php if ($season == '') {
		echo "selected";
	}
	?>></option>
                                                        <option value="SS" <?php if ($season == 'SS') {
                                                            echo "selected";}?>>SS</option>
                                                        <option value="AW" <?php if ($season == 'AW') {
		echo "selected";
	}
	?>>AW</option>

    <option value="JSS" <?php if ($season == 'JSS') {
                                                            echo "selected";}?>>JSS</option>

                                                            <option value="JFW" <?php if ($season == 'JFW') {
                                                            echo "selected";}?>>JFW</option>
                                                        <option value="MD" <?php if ($season == 'MD') {
		echo "selected";
	}
	?>>MD</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="input-mini srf" name="season_year" id="season_year" required>
                                                        <option></option>
                                                        <?php
                                                        $i = date("y") - 5;
                                                            $j = date("y") + 1;
                                                            for ($j; $j > ($i); $j--) {
                                                                echo '<option value="' . $j . '" ' . ($season_year == $j ? "selected" : "") . '>' . $j . '</option>';
                                                            }
                                                            ?>
                                                    </select>
                                                </td>
                                                <td><input type="number" name="order" id="order" class="form-control input-mini srf" value="<?php echo $s_order; ?>" required="required"></td>
                                                <td><input type="number" name="seq" id="seq" class="form-control input-mini srf" value="<?php echo $s_seq; ?>" required="required"></td>
                                            </tr>

                                            </table>

                                          </div>
                                                <div class="row-fluid">

                                    <div class="col-sm-12">

                                        <div class="thumbnail">
											<table  width="100%">
												<tr>
                                                    <td><span class="label label-primary">BOM</span></td>
													<td><span class="label label-primary">GROUP</span></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="text" name="BOM_ID" class="input-medium" readonly required="required" id="BOM_ID" value="<?php echo $BOM_no; ?>" />
                                                    <input type="hidden" name="pre_group_no" value="<?php echo $pre_group_no; ?>">
                                                    </td>
													<td>

													<select  name="group_no" class="input-medium" id="group_no" required="required">
																		<option></option>
																		<option value="GROUP 1" <?php if ($group_no == 'GROUP 1') {
		echo "Selected";
	}
	?>>GROUP 1</option>
																		<option value="GROUP 2" <?php if ($group_no == 'GROUP 2') {
		echo "Selected";
	}
	?>>GROUP 2</option>
																		<option value="GROUP 3" <?php if ($group_no == 'GROUP 3') {
		echo "Selected";
	}
	?>>GROUP 3</option>
																	</select>
													</td>
												</tr>
												<tr>
													<td><span class="label label-primary">CUSTOMER </span></td>
                                                    <td><span class="label label-primary">Sample Order No. </span></td>
                                                        </tr>
                                                        <tr>

													<td>
														<SELECT  type="text" class="input-medium" id="cust_name" name="cust_name">
															<option <?php if ($cust_code == '') {
		echo "selected";
	}
	?>></option>
															<?php
$sql = "SELECT * FROM tbl_customer Order by cust_name";

	$rs = odbc_exec($conn_db, $sql);
	if (!$rs) {
		exit("Error in SQL" . $rs);
	}

	while (odbc_fetch_row($rs)) {
		$sl = odbc_result($rs, "sl");
		$cust_code1 = odbc_result($rs, "cust_code");
		$cust_name1 = odbc_result($rs, "cust_name");

		echo '<option value="' . $cust_code1 . '"' . ($cust_code1 == $cust_code ? "selected" : "") . ' >' . mb_strtoupper($cust_name1) . '</option>';
	}
	?>
														</select>
													</td>
												                    <td>
                                                                        <input type="text" name="sample_order_no" class="input-medium" value="<?php echo $sample_order_no; ?>" />
                                                                    </td>
                                                                </tr>
                                                                 <tr>
                                                                <td><span class="label label-primary">Sample Level</span></td>
                                                                <td><span class="label label-primary">Order Type</span></td>
                                                            </tr>
                                                                <tr>
                                                                <td>
                                                                    <select type="text" name="sample_level" class="input-medium">
                                                                        <option value="Primary" <?php if ($sample_level == 'Primary') {
		echo "Selected";
	}
	?>> Primary </option>
                                                                        <option value="Remake" <?php if ($sample_level == 'Remake') {
		echo "Selected";
	}
	?>> Remake </option>
                                                                    </select>
                                                                </td>
                                                                    <td>
                                                                        <select type="text" name="sample_type" class="input-medium">
                                                                            <option value="Sales Sample" value="<?php
if ($sample_type == 'Sales Sample') {
		echo "selected";
	}
	?>"> Sales Sample </option>
                                                                             <option value="Confirmation Sample" <?php
if ($sample_type == 'Confirmation Sample') {
		echo "selected";
	}
	?>> Confirmation Sample </option>
                                                                            <option value="Publicity Sample" <?php
if ($sample_type == 'Publicity Sample') {
		echo "selected";
	}
	?>> Publicity Sample </option>
                                                                            <option value="Fair Sample" <?php
if ($sample_type == 'Fair Sample') {
		echo "selected";
	}
	?>> Fair Sample </option>
                                                                            <option value="Fit Test Sample" <?php
if ($sample_type == 'Fit Test Sample') {
		echo "selected";
	}
	?>> Fit Test Sample </option>
                                                                            <option value="Lab Test Sample" <?php
if ($sample_type == 'Lab Test Sample') {
		echo "selected";
	}
	?>> Lab Test Sample </option>
                                                                            <option value="Development Sample" <?php
if ($sample_type == 'Development Sample') {
		echo "selected";
	}
	?>> Development Sample </option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="label label-primary">Order Pair</span>
                                                                    </td>
                                                                    <td>
                                                                        <span class="label label-primary">Production Pair</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <input type="text" name="pair" class="input-medium" required="required" value="<?php echo $pair; ?>"/>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="productionQty" class="input-medium" required="required"  value="<?php echo $productionQty; ?>"/>
                                                                    </td>
                                                                </tr>


                                                                 <tr>
                                                <td>
                                                    <span class="label label-primary">Size</span></td>
                                                 <td>   <span class="label label-primary">Project</span></td>
                                            </tr>


                                            <tr>
                                                <td><input type="text" name="size" class="input-medium" required="required"  value="<?php echo $size; ?>"/></td>
                                                 <td>
                                                 <input type="text" name="project" class="input-medium"  value="<?php echo $project; ?>"/></td>
                                            </tr>

                                             <tr>
                                                <td colspan=2>
                                                    <span class="label label-primary">Sample Pictogram Info</span></td>

                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <input type="text" name="sample_pictogram_info" class="form-control"   value="<?php echo $sample_pictogram_info; ?>" />
                                                    </td>
                                            </tr>


                                                                <tr>
                                                                    <td><span class="label label-primary">Sock Label</span></td>
                                                                    <td><span class="label label-primary">Sock Design</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><input type="text" name="sock_label" class="input-medium"  value="<?php echo $sock_label; ?>" />
                                                                    <td><input type="text" name="sock_design" class="input-medium"  value="<?php echo $sock_design; ?>" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Request Date</span></td>
                                                                    <td><span class="label label-primary">Delivery Date</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><input type="text" class="input-medium datepicker" id="request_date" name="request_date"  value="<?php echo $request_date; ?>" /></td>
                                                                    <td><input type="text" class="input-medium datepicker" id="delivery_date" name="delivery_date"  value="<?php echo $delivery_date; ?>" /></td>
                                                                </tr>

                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 ">
                                                        <div class="thumbnail">
                                                            <table width="100%">
                                                                <tr>
                                                                    <td><span class="label label-primary">AWB No</span></td>
                                                                    <td><span class="label label-primary">Dispatch Date</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><input type="text" id="awb_no" class="input-medium" name="awb_no"  value="<?php echo $awb_no; ?>" /></td>
                                                                    <td><input type="text" class="input-medium date_picker" id="dispatch_date"  name="dispatch_date"  value="<?php echo $dispatch_date; ?>" /></td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="label label-primary">AWB No</span></td>
                                                                    <td><span class="label label-primary">Dispatch Date</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><input type="text" id="awb_no2" class="input-medium" name="awb_no2"  value="<?php echo $awb_no2; ?>" /></td>
                                                                    <td><input type="text" class="input-medium date_picker" id="dispatch_date2"  name="dispatch_date2"  value="<?php echo $dispatch_date2; ?>" /></td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="label label-primary">AWB No 3</span></td>
                                                                    <td><span class="label label-primary">Dispatch Date 3</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><input type="text" id="awb_no3" class="input-medium" name="awb_no3"  value="<?php echo $awb_no3; ?>" /></td>
                                                                    <td><input type="text" class="input-medium date_picker" id="dispatch_date3"  name="dispatch_date3"  value="<?php echo $dispatch_date3; ?>" /></td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="label label-primary">PD</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <select name="pd" class="input-medium" >
                                                                            <option value="APEX" <?php
if ($pd == 'APEX') {
		echo "selected";
	}
	?> >APEX</option>

                                                                             <option value="ILD" <?php
if ($pd == 'ILD') {
		echo "selected";
	}
	?>>ILD</option>
                                                                        </select>
                                                                    </td>

                                                                <tr>
                                                                    <td><span class="label label-primary">Sample Status</span></td>
                                                                    <td><span class="label label-primary">Approval</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <select name="sample_status" class="input-medium">
                                                                            <option value="Not Received" <?php
if ($pd == 'Not Received') {
		echo "selected";
	}
	?> >Not Received</option>
                                                                            <option value="Received" <?php
if ($pd == 'Received') {
		echo "selected";
	}
	?>>Received</option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <select name="approval" class="input-medium">
                                                                            <option value=""  <?php
if ($approval == '') {
		echo "selected";
	}
	?>></option>
                                                                            <option value="Yes" <?php
if ($approval == 'Yes') {
		echo "selected";
	}
	?>>Yes</option>
                                                                            <option value="No" <?php
if ($approval == 'No') {
		echo "selected";
	}
	?>>No</option>
                                                                            <option value="JUST FOR INFO" <?php
if ($approval == 'JUST FOR INFO') {
		echo "selected";
	}
	?>>JUST FOR INFO</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Approved Date</span></td>
                                                                    <td> <span class="label label-primary">Agent Name</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><input type="text" class="input-medium date_picker" id="approved_date"  name="approved_date" value="<?php echo $approved_date; ?>" /></td>
                                                                    <td>
                                                                        <input type="text" id="agent_responsible" name="agent_responsable" class="input-medium"  value="<?php echo $agent_responsable; ?>" >
                                                                </tr>

                                                                <tr>
                                                                    <td> <span class="label label-warning">PD Serial No</span></td>
                                                                    <td> <span class="label label-warning">Article Order Type</span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <input type="text" name="pd_sl_no" class="input-medium"  value="<?php echo $pd_sl_no; ?>" />
                                                                    <td>
                                                                        <select name="article_order_type" class="input-medium">
                                                                            <option value="OLD" <?php
if ($pd == 'OLD') {
		echo "selected";
	}
	?>>OLD</option>
                                                                            <option value="NEW" <?php
if ($pd == 'NEW') {
		echo "selected";
	}
	?>>NEW</option>

                                                                        </select>
                                                                </tr>

                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12">
                                                        <div class="thumbnail">
                                                            <table>
                                                                <tr>
                                                                    <td><span class="label label-primary"> Sample Category </span></td>
                                                                    <td><input type="text" name="sample_cat" id="sample_cat" class="input-medium" <?php echo $sample_cat; ?>/></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary"> Status</span></td>
                                                                    <td>
                                                                        <select name="sample_cat_status" class="input-medium">
                                                                            <option value="" <?php if ($sample_cat_status == '') {
		echo "selected";
	}
	?> ></option>
                                                                            <option value="Available" <?php if ($sample_cat_status == 'Available') {
		echo "selected";
	}
	?>>Available</option>
                                                                            <option value="Not Available" <?php if ($sample_cat_status == 'Not Available') {
		echo "selected";
	}
	?>>Not Available</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="label label-primary"> Status Date</span></td>
                                                                    <td><input type="text" class="input-medium date_picker" name="sample_cat_status_date" id="sample_cat_status_date"  <?php echo $sample_cat_status_date; ?>/></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remarks Category</span>

                                                            <select name="remarks_category">
                                                                <option <?php if ($remarks_category == "") {
		echo "Selected";
	}
	?>></option>
                                                                <option value="Material" <?php if ($remarks_category == "Material") {
		echo "Selected";
	}
	?>>Material</option>
                                                                <option value="Workmanship" <?php if ($remarks_category == "Workmanship") {
		echo "Selected";
	}
	?>>Workmanship</option>
                                                                <option value="Technical" <?php if ($remarks_category == "Technical") {
		echo "Selected";
	}
	?>>Technical</option>
                                                            </select>

                                                        </div>


                                                    <div class="col-sm-2 col-md-12">
                                                        <div class="thumbnail">

                                                            <span class="label label-primary"> Remarks</span>
                                                            <textarea type="text" name="remarks"  class="form-control"><?php echo $remarks ?></textarea>

                                                            <span class="label label-primary"> Remarks2</span>
                                                            <textarea type="text" name="remarks2"  class="form-control"><?php echo $remarks2 ?></textarea>

                                                            <span class="label label-primary"> Remarks3</span>
                                                            <textarea type="text" name="remarks3"  class="form-control"><?php echo $remarks3 ?></textarea>

                                                        </div>
                                                    </div>

                                                                                                          <div class="col-sm-2 col-md-12">
                                                <div class="thumbnail">
                                                    <div class="form-group">

                                                     <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Category</span>

                                                            <select name="remake_category">
                                                                <option <?php if ($remake_category == "") {
		echo "Selected";
	}
	?>></option>
                                                                <option value="Material" <?php if ($remake_category == "Material") {
		echo "Selected";
	}
	?>>Material</option>
                                                                <option value="Workmanship" <?php if ($remake_category == "Workmanship") {
		echo "Selected";
	}
	?>>Workmanship</option>
                                                                <option value="Technical" <?php if ($remake_category == "Technical") {
		echo "Selected";
	}
	?>>Technical</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-sm-12">
                                                            <span class="label label-primary"> Remake Reason</span>
                                                            <textarea type="text" name="remake_reason"  class="form-control">
                                                                <?php echo $remake_reason; ?>
                                                            </textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                                </div>

                                            </div>
                                        </div><!---panel-->
										</div>
                                    </div><!---col-sm-4-->

                                    <div class="col-sm-8"id="details">

    <?php
$bom_no = $BOM_no;
	?>
     <div class="widget">
                <div class="widget-title">


                    <h4><div id="coll" class="btn btn-primary btn-mini" title="Sample Entry Form Hide/Show"><i class="fa fa-expand"></i></div> <span class="budget">BOM :<?php echo $bom_no; ?></span></h4>
                </div>
                <div class="padded">

                    <?php
//                     New add 14 02 2016 by abid
	$sql = "SELECT * FROM tbl_bom_master WHERE BOM_NO='$bom_no'";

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

		$note = odbc_result($rs, "note");

		$revision_remarks = odbc_result($rs, "revision_remarks");

		$status = odbc_result($rs, "status_of_bom");
		$status_comment = odbc_result($rs, "status_comment");

		$sock_knife_no = odbc_result($rs, "sock_knife_no");

		$mould_number = odbc_result($rs, "mould_number");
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
                                on a.ELEMENT_SECTION=b.element_section WHERE b.element_section !='SFG'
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
		if ($section != "") {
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
 <li class="pull-right"><input type="checkbox"  name="create_copy" id="edit_bom_for_sample"> COPY</li>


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
                                                    <th><strong>LAST  </strong></th>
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
                                                        <input type="text" name="sock_knife_no" class="input-small" value="<?php echo $sock_knife_no; ?>"/>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td rowspan="2"  style="text-align:right;">
                                                        <strong>STATUS : </strong>
                                                    </td>
                                                    <td>
                                                        <select name="status_of_bom" id="status">
                                                        <option value="" <?php if ($status == "") {
		echo "selected";
	}
	?>></option>

                                                        <option value="Complete"  <?php if ($status == "Complete") {
		echo "selected";
	}
	?>>Complete</option>

                                                        <option value="Partially Complete"  <?php if ($status == "Partially Complete") {
		echo "selected";
	}
	?>>Partially Complete</option>

                                                        </select>
                                                    </td>
                                                     <td  style="text-align:right;">
                                                        <strong>
                                                            Mould Number:
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="mould_number" class="input-small" value="<?php echo $mould_number; ?>"/>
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
                                            <!--    <tr >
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
                                                </tr> -->
                                            <!--end-->
                                                <tr >
                                                    <td  style="text-align:right;"><strong>
                                                        NOTE:
                                                    </strong>
                                                    </td>
                                                    <td colspan="5">
                                                        <textarea id="note" name="note" class="form-control" placeholder="Note" rows="5"><?php echo $note; ?></textarea>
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
                                                        <!-- <th class="text-center" style="background-color:#CDCDCD; border:1px solid gray; padding:3px; width:5%;">Base Quantity</th> -->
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
			$style2 = 'style="background-color:#CDCDCD;"';
			if (strlen(trim($material)) > 0) {
				$style = 'style="color:GREEN;"';
				$style2 = 'style="background-color:yellow;"';

			}
			?>
                                                        <tr style="border:1px solid gray; padding:5px; ">
                                                            <td class="elementcell" <?php echo $style2; ?>>
                                                                <span id="arrow_<?php echo $code; ?>"><?php echo $code; ?>
                                                                    <input type="hidden" name="element_sl[]" value="<?php echo $sl; ?>" />
                                                            </td>
                                                            <td class="elementcell" <?php echo $style2; ?>>
                                                                <input type="hidden" name="code<?php echo $sl; ?>" value="<?php echo $code; ?>" />
                                                                <input type="hidden" name="section<?php echo $sl; ?>" value="<?php echo $sec; ?>" />
                                                                <input type="hidden" name="element<?php echo $sl; ?>" value="<?php echo $element; ?>" />
                                                                <input type="hidden" class="hidden_code" id="startingcode_<?php echo $sl; ?>" value="<?php echo $STARTING_CODE; ?>"/>
                                                                <?php echo $element; ?>
                                                            </td>
                                                            <td style="width:12%">
                                                                <input type="text"  class="material form-control clr editable" id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class=" MATERIALDESC form-control clr editable" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>" />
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
                                                                <input type="hidden" class="form-control input-mini clr editable" name="base_quantity<?php echo $sl; ?>"  id="base_quantity<?php echo $sl; ?>" value="<?php echo $basequantity; ?>" onkeypress="return isNumberKey(event)" />
                                                            </td>
                                                            <!-- <td>
                                                                <input type="text" class="form-control input-mini clr editable" name="base_quantity<?php echo $sl; ?>"  id="base_quantity<?php echo $sl; ?>" value="<?php echo $basequantity; ?>" onkeypress="return isNumberKey(event)" />
                                                            </td> -->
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
} //End While
		?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php
} //End Section loop
	?>                       
                           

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
                                 <div  role="tabpanel" class="tab-pane fade "  id="sfg">
                                        <div class="widget">
                                            <div class="widget-title">
                                                LAMINATION 2
                                            </div>
                                            <div>
                                               
                                                <?php
                                                include('admin/connection.php');
                                                $elementSql = "SELECT * FROM tbl_part_material WHERE section='SFG' ORDER BY element";
                                                $rs = odbc_exec($conn_db,$elementSql);
                                                $options = "";
                                                while(odbc_fetch_row($rs)){
                                                    $el = odbc_result($rs, "ELEMENT");
                                                    $optCode = odbc_result($rs, "CODE");
                                                    $optSl = odbc_result($rs, "SL");
                                                    $optSection = odbc_result($rs, "SECTION");
                                                    $options .= "<option value='$el' data-code='$optCode' data-sl='$optSl' data-section='$optSection'>$el</option>";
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
                                                        <br/><input type="checkbox" name="chk_<?php echo strtoupper($field_name); ?>" <?php if (strlen($file_name) < 1) {
                                                            echo "checked='checked'";
                                                    }
	                                            	?>/> Check for Remove Image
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
                                                        </div><!---col-sm-4-->

                                                    </div> <!--table-content-->
                                                </div><!--main-area-->
                                                </form>

                                                <script>
                                                    


                                                    $(document).ready(function () {

                                                        $(document).on("change", ".elementDropdown", function () {
                                                            alert("From sample pd page");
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


                                                $("body").on("change",".leather-color",function(){
                                                   // alert("Data is comming");

                                                });



                                                 $("body").on("click","tr",function(){

                                                    $(this).find(".clk_chk").css("background-color","yellow");

                                                    $(this).find("td").removeClass("clk_chk");

                                                   // alert("Again Working?");

                                                });


                                                $("body").on("click", "#new_add_row", function(){
                                                    alert("working of sample pd page");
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
                                                                <input type="hidden" name="element_sl[]" class="element_sl" />
                                                                <input type="hidden" name="code[]" class="code hidden_input" />
                                                                <input type="hidden" name="section[]" class="section hidden_input" />
                                                                <input type="hidden" name="element[]" class="element hidden_input" />
                                                            </td>
                                                            <td><input type="text" class="material form-control clr editable" name="material[]"/></td>
                                                            <td><input type="text" class="MATERIALDESC form-control clr editable" name="MATERIALDESC[]"/></td>
                                                            <td><input type="text" class="form-control stampa clr editable" name="stampa_code[]" id="stampa_code"/></td>
                                                            <td><input type="text" class="form-control position clr editable" name="position[]" id="position"/></td>
                                                            <td><input type="text" class="form-control finish_type clr editable" name="finish_type[]" id="finish_type"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="quantity[]" id="quantity"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="base_quantity[]" id="basequantity"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="um[]" id="um"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="op_no[]" id="op_no"/></td>
                                                            <td><input type="text" class="form-control input-mini clr editable" name="grade[]" id="grade"/></td>
                                                            <td><button type="button" class="btn btn-danger btn-sm remove_row">Remove</button></td>
                                                        </tr>`;
                                                    
                                                    $("#new_row_table").append(new_row);
                                                });

                                                $("body").on("click", ".remove_row", function(){
                                                    $(this).closest("tr").remove();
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
                                            

                                                // $("#leather_color").on("change",function(){
                                                //     var color = $("#leather_color").val();
                                                //     alert(color);

                                                //     $.ajax({
                                                //                 url: 'techsheet/ajax_color_for_sample.php',
                                                //                 type: 'get',
                                                //                 data: {color: color},        
                                                //                 success: function (result) {
                                                //                     console.log(result);
                                                //                     var htmlData = '';
                                                //                 result.forEach(function(item) {
                                                //                     htmlData += '<tr>';
                                                //                     htmlData += '<td><input type="checkbox" value="' + item.color + '"></td>';
                                                                   
                                                //                     htmlData += '<td>' + item.color_finishing + '</td>';
                                                                   
                                                //                     htmlData += '</tr>';
                                                //                 });
                                                //                     $('#colorDesc').html(htmlData);
                                                //                     }
                                                //             });

                                                // });


                                                 $("#sample_info_update_submit").submit(function (event) {
                                                    
                                                    $bom_status = $("#status").val();
                                                //  alert($bom_status);
                                                    if (!confirm("Are you sure BOM status is " +$bom_status+ "???")) {
                                                            event.preventDefault();
                                                            return false;
                                                        }

                                                      var x= ($('.clk_chk').length)/2;

                                                            if (x>0) {
                                                                alert( x +" Material you have not checked yet. Pleae check.");
                                                                event.preventDefault();
                                                            } else {
                                                                return;
                                                            }


                                                    });



                                                        $('body').on('click', '#edit_bom_for_sample', function () {
                                                            if ($('#edit_bom_for_sample').is(':checked')) {

                                                                if (confirm("Are you want to create a duplicate copy on this BOM???") == false) {
                                                                    $(this).attr('checked', false);
                                                                    return;
                                                                }
                                                            } else {
                                                                if (confirm("Are you want to reload for remove your change???") == true) {
                                                                    var bom = $('#BOM_ID').val();
                                                                    var hash = "#";
                                                                    if (bom.indexOf(hash) != -1) {
                                                                        location.reload(true);
                                                                    } else {
                                                                        $.ajax({
                                                                            url: 'techsheet/ajax_bom_for_sample.php',
                                                                            type: 'get',
                                                                            data: {BOM_ID: bom},
                                                                            beforeSend: function () {
                                                                                $('#details').html('<i class="fa fa-spinner"></i>Reloading....');
                                                                            },
                                                                            success: function (result) {
                                                                                $('#details').html(result);
                                                                            }
                                                                        });
                                                                    }
                                                                    return;
                                                                }


                                                            }

                                                            // $("#qc_ob_submit").attr('disabled',!$('.chk_qc').is(':checked'));

                                                            if ($('#edit_bom_for_sample').is(':checked')) {
                                                                $('.clr').removeAttr('disabled', 'disabled');

                                                            } else {
                                                                $('.clr').attr('disabled', 'disabled');

                                                            }
                                                            /* $('.clr').each(function(){

                                                             }); */
                                                        });


                                                        $('body').on('blur', '#apex_sales_part', function () {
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

                                                                    //article_group_check(src);
                                                                }

                                                            });

                                                        });

                                                        $('#apex_sales_part').keypress(function (event) {
                                                            var x = event.which;
                                                            if (x == 32) {

                                                                var v = $(this).val();
                                                                var n = $(this).attr('name');
                                                                var n2 = $('#last').attr('name');
                                                                var v2 = $('#last').val();
                                                                var fid = $(this).attr('id');

                                                                var data_src = '<?php echo base64_encode("tbl_article_last"); ?>';
                                                                var cri = n + " LIKE '" + v + "%'";
                                                                search_helper(data_src, cri, n, fid);
                                                                $('#search_val').show();
                                                                return false;
                                                            }
                                                        });

                                                        $('#bom_no').keypress(function (event) {
                                                            var x = event.which;
                                                            if (x == 32) {

                                                                var v = $(this).val();
                                                                var n = $(this).attr('name');
                                                                var n2 = $('#apex_sales_part').attr('name');
                                                                var v2 = $('#apex_sales_part').val();
                                                                var fid = $(this).attr('id');
                                                                var data_src = '<?php echo base64_encode("tbl_BOM"); ?>';

                                                                var cri = n2 + "='" + v2 + "' AND " + n + " LIKE '" + v + "%'";
                                                                search_helper(data_src, cri, n, fid);
                                                                $('#search_val').show();
                                                                return false;
                                                            }
                                                        });


                                                        $('body').on('click', '#bom_search', function () {
                                                            $("#bom_search_win").dialog({
                                                                width: 400,
                                                                modal: true,
                                                                title: "Search BOM",
                                                                buttons:
                                                                        {
                                                                            "Ok": function () {

                                                                                $(this).dialog("close");

                                                                                var bom = $('#bom_no').val();
                                                                                $.ajax({
                                                                                    url: 'techsheet/ajax_bom.php',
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

                                                                            }, Cancel: function () {

                                                                                $(this).dialog("close");

                                                                            }
                                                                        }
                                                            });
                                                        });

                                                        var rdo_bom_no = '';
                                                        var rdo_alternate = '';
                                                        var str_revision = '';
                                                        var str_apex_sales_part = '';


                                                        /* On radio button click get article and revision Start*/

                                                        $('body').on('change', '.rdo_bom_no', function () {

                                                            if ($(this).is(':checked')) {
                                                                var radio_id = $(this).attr('id');
                                                                rdo_bom_no = $(this).val();
                                                                var part_id = '#APEX_SALES_PART' + radio_id;

																var art=$(part_id).val();
																//article_group_check(art);
																console.log(art);


                                                            }
                                                        });


														 /* On radio button click get article and revision Start*/

           $('body').on('change', '#hidden_article', function () {
                var art=$(this).val();
                //article_group_check(art);
            });


				function article_group_check(article){
										// Group Check
							//var s= $("#current_season").val();
							var src =article;//=$("#hidden_article").val().trim();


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

				}


                                                        /* On radio button click get article and revision END*/


                                                        $('body').on('click', '#search_BOM', function () {
                                                            $("#bom_search_form").dialog({
                                                                height: 400,
                                                                width: 530,
                                                                modal: true,
                                                                title: "Search BOM",
                                                                buttons:
                                                                        {
                                                                            "Ok": function () {

                                                                                $(this).dialog("close");

                                                                                var formData = $('#bom_search_form_submit');
                                                                                $.ajax({
                                                                                    url: "techsheet/ajax_bom_search.php",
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

                                                                                        $('#win_bom_search_result').dialog({
                                                                                            buttons: {
                                                                                                "Ok": function () {

                                                                                                    if ($('.rdo_bom_no').is(':checked')) {
                                                                                                        var bom = rdo_bom_no;
                                                                                                        console.log(bom);
                                                                                                        $('.clr').val('');

                                                                                                        $.ajax({
                                                                                                            url: 'techsheet/ajax_bom_for_sample_pd.php',
                                                                                                            //url:'ajax/ajax_bom.php',
                                                                                                            type: 'get',
                                                                                                            data: {BOM_ID: bom},
                                                                                                            beforeSend: function () {
                                                                                                                $('#details').html('<i class="fa fa-spinner"></i>Loading....');
                                                                                                            },
                                                                                                            success: function (result) {
                                                                                                                $('#details').html(result);
                                                                                                                $('#BOM_ID').val(bom);
                                                                                                            },
                                                                                                            complete:function(){
                                                                                                                $(".material").each(function(){

                                                                                                                    var x=$(this).val();
                                                                                                                    if(x!=''){
                                                                                                                        $(this).closest("tr").find(".elementcell").css("background-color", "yellow");
                                                                                                                         $(this).closest("tr").find(".clk_chk").css("background-color", "red");
                                                                                                                    }else{
                                                                                                                        $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
                                                                                                                    }

                                                                                                                })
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


            $("body").on('change blur',".material",function(){
                var x=$(this).val();
                if(x!=''){
                    $(this).closest("tr").find(".elementcell").css("background-color", "yellow");
                }else{
                   $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
                }

            });

            $("body").on('change blur',".MATERIALDESC",function(){
                var x=$(this).val();
                if(x!=''){
                    $(this).closest("tr").find(".elementcell").css("background-color", "yellow");
                }else{
                   $(this).closest("tr").find(".elementcell").css("background-color", "#CDCDCD");
                }

            });

                                                    });
                                                </script>

    <?php
}

// function sample_info_update_form_pd_submit() {

// 	include 'admin/connection.php';

// 	$user_id = $_SESSION['SESS_MEMBER_ID'];

// 	if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
// 		$msg = "Form Already Submitted ";
// 		message($msg);
// 		return false;
// 	endif;

// 	$_SESSION['prevFormID'] = $_POST['user_from_id'];

// 	$action = $_POST['action'];
    
// 	$Return = odbc_autocommit($conn_db, FALSE);

// 	$customer = array();
// 	if (isset($action) == true && $action == 'Update') {

// 		$sample_order_id = $_POST['sample_order_id'];

// 		$BOM_no = clean($_POST['BOM_ID']);
// 		$sample_order_no = clean($_POST['sample_order_no']);
// 		$sample_type = clean($_POST['sample_type']);

// 		$season = clean($_POST['season']);
// 		$season_year = clean($_POST['season_year']);
// 		$s_order = $_POST['order'];
// 		$s_seq = $_POST['seq'];

// 		$cust_code = '';
// 		$cust_name = '';

// 		$cust_code = clean($_POST['cust_name']);

// 		if ($cust_code != '') {

// 			$cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name"));
// 		}

// 		$apex_sales_part = clean($_POST['hidden_article']);
// 		$old_apex_aritcle = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "[old_apex_article]");
// 		$last = clean($_POST['hidden_last']);

// 		$pair = clean($_POST['pair']);
// 		if ($pair == '') {
// 			$pair = 0;
// 		}

// 		$productionQty = clean($_POST['productionQty']);
// 		if ($productionQty == '') {
// 			$productionQty = 0;
// 		}

// 		$size = clean($_POST['size']);
// 		if ($size == '') {
// 			$size = 0;
// 		}

// 		$sock_label = clean($_POST['sock_label']);
// 		$sock_design = clean($_POST['sock_design']);
// 		$request_date = date("Y-m-d", strtotime(clean($_POST['request_date'])));
// 		$delivery_date = date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
// 		$awb_no = clean($_POST['awb_no']);
// 		$dispatch_date = date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
// 		$awb_no2 = clean($_POST['awb_no2']);
// 		$dispatch_date2 = date("Y-m-d", strtotime(clean($_POST['dispatch_date2'])));

// 		$awb_no3 = clean($_POST['awb_no3']);
// 		$dispatch_date3 = date("Y-m-d", strtotime(clean($_POST['dispatch_date3'])));

// 		$pd = clean($_POST['pd']);
// 		$sample_status = clean($_POST['sample_status']);
// 		$approval = clean($_POST['approval']);
// 		$approved_date = date("Y-m-d", strtotime(clean($_POST['approved_date'])));

// 		$agent_responsable = clean($_POST['agent_responsable']);
// 		$pd_sl_no = clean($_POST['pd_sl_no']);
// 		$article_order_type = clean($_POST['article_order_type']);

// 		$remarks = clean($_POST['remarks']);
// 		$remarks2 = clean($_POST['remarks2']);
// 		$remarks3 = clean($_POST['remarks3']);

// 		$sample_cat = clean($_POST['sample_cat']);
// 		$sample_cat_status = clean($_POST['sample_cat_status']);
// 		$sample_cat_status_date = date("Y-m-d", strtotime(clean($_POST['sample_cat_status_date'])));

// 		$bom_status = $_POST['bom_status'];

// 		$group_no = $_POST['group_no'];
// 		$pre_group_no = $_POST['pre_group_no'];

// 		$gds_spec_receive_date = ReturnFieldValue("tbl_sample_info", "sample_order_id=$sample_order_id", "gds_spec_receive_date");
// 		$gds_rev_spec_receive_date = ReturnFieldValue("tbl_sample_info", "sample_order_id=$sample_order_id", "gds_rev_spec_receive_date");

// 		$sample_level = $_POST['sample_level'];
// 		$remarks_category = $_POST['remarks_category'];
// 		$remake_category = $_POST['remake_category'];
// 		$remake_reason = trim($_POST['remake_reason']);

// 		$user_name = $_SESSION["SESS_MEMBER_ID"];
// 		$entry_date = date('Y-m-d');
// 		$update_date = date('Y-m-d H:i:s');

// 		$BOM_NO = $BOM_no;

// 		$ref_no = '';
// 		$bom_status = '';
// 		$release_status = '';

// 		if ($_SESSION['SESS_AREA'] == 'PD') {
// 			$release_status = 'COMPLETE';
// 		} else {
// 			$release_status = 'PLANNED';
// 		}

// 		$element_sl = $_POST['element_sl'];
// 		$article = $_POST['hidden_article'];
// 		$last = $_POST['hidden_last'];
// 		$revision = $_POST['hidden_revision'];
// 		$alternate = $_POST['hidden_alternation'];

// 		$sock_knife_no = $_POST['sock_knife_no'];
// 		$note = $_POST['note'];
// 		$pd = $_POST['pd'];
// 		$revision_remarks = $_POST['revision_remarks'];

// 		$status_of_bom = $_POST['status_of_bom'];
// 		$status_comment = $_POST['status_comment'];

// 		$mould_number = $_POST['mould_number'];

// 		$entry_date = date('Y-m-d');

// 		$bmno = $_POST['BOM_NO'];

        
//         //Moulded Filler
// //    $filler_knife = $_POST['filler_knife'];
// //    $filler_mold = $_POST['filler_mold'];
// //    $size_range = $_POST['size_range'];

// //end

// 		$project = $_POST['project'];
// 		$sample_pictogram_info = $_POST['sample_pictogram_info'];

// 		$previous_status_of_bom = ReturnFieldValue("tbl_bom_master", "bom_no=$bmno", "status_of_bom");

// 		if ($previous_status_of_bom == "Partially Complete" && $status_of_bom == "Complete") {
// 			if (SeekRecord("tbl_sample_info", "bom_no='$bmno' AND release_status='COMPLETE'") == true) {
// 				odbc_exec($conn_db, "UPDATE tbl_sample_info SET bom_complete_date='" . $entry_date . "' WHERE bom_no='$bmno' AND release_status='COMPLETE'");
// 			}

// 		}

// 		if (isset($_POST['create_copy'])) {

// 			$BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
// 			$BOM_NO++;

// 			$BOM_no = $BOM_NO;

// 			odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

// 			$ref_no = $_POST['BOM_NO'];

// 			//Save data into Master Table
// 			$qry = "";
// 			$qry = "INSERT INTO [tbl_bom_master]
//            ([bom_no],[apex_sales_part],[last]
//            ,[revision],[alternativeno]
//            ,[note],[sock_knife_no],[user_id],[status_of_bom],[status_comment],[mould_number]
//            ,[entry_date]
//            )
//      VALUES
//             ('$BOM_NO','$article','$last','','',"
// 				. "'$note','$sock_knife_no','$user_id','$status_of_bom','$status_comment','$entry_date','$mould_number') ";

// 			odbc_exec($conn_db, $qry);



//                //mouldedfiller
//     // $qry="INSERT INTO [tbl_bom_master_filler]
//     // ([apex_sales_part],[filler_knife]
//     // ,[filler_mold],[size_range],[site]
//     // ,[user_id],[entry_date],[bom_no]
//     // ) VALUES ('$article','$filler_knife','$filler_mold','$size_range','CDUNT','$user_id','$entry_date','$BOM_NO') ";
 
//     // odbc_exec($conn_db,$qry);

// 		} else {

// 			$BOM_NO = $_POST['BOM_NO'];

// 			/* Insert into Bom History */
// 			$SQL = "INSERT INTO tbl_BOM_history SELECT * FROM tbl_BOM where BOM_NO='$BOM_NO'";
// 			odbc_exec($conn_db, $SQL);

// 			bom_checkpoint_set($BOM_NO, $conn_db);

// 			/* Delete form BOM table */
// 			$SQL = "DELETE FROM tbl_BOM where BOM_NO='$BOM_NO'";

// 			odbc_exec($conn_db, $SQL);
// 			/**
// 			 * Create A backup of master data
// 			 */
// 			$sql = "INSERT into tbl_bom_master_history select * from tbl_bom_master where bom_no='$BOM_NO'";
// 			odbc_exec($conn_db,$sql);

// 			/**
// 			 * Update master table information
// 			 */
// 			$qry = "UPDATE tbl_bom_master"
// 				. " SET"
// 				. " apex_sales_part='$article'"
// 				. ", last='$last'"
// 				. ", revision='$revision'"
// 				. ", alternativeno='$alternate'"
// 				. ", sock_knife_no='$sock_knife_no'"
// 				. ", note='$note'"
// 				. ", revision_remarks='$revision_remarks'"
// 				. ", update_by='$user_id'"
// 				. ", status_of_bom='$status_of_bom'"
// 				. ", status_comment='$status_comment'"
// 				. " WHERE bom_no='$BOM_NO'";
// 			odbc_exec($conn_db, $qry);


            
//                 /**
//          * Create A backup of Mould master data
//          */
//      //   $sql="insert into tbl_bom_master_filler_history select * from tbl_bom_master_filler where apex_sales_part='$article'";
//      //   odbc_exec($conn_db,$sql);


//     //mouldedfiller
//  //  $qry= " Update tbl_bom_master_filler SET filler_knife = '$filler_knife',filler_mold = '$filler_mold', size_range = '$size_range' where apex_sales_part = '$article'";
//       //  odbc_exec($conn_db,$qry);
//       $leather_color_finishing="";
//       for($i = 0; $i <15; $i ++) {
//         $finishing_field = "LEATHER_" . $i . "_color_finishing";
//         if (isset ( $_POST [$finishing_field] )) {
//             $element = "LEATHER-" . $i;
//             $color = $_POST ["LEATHER_" . $i . "_color"];
//             foreach ( $_POST ["LEATHER_" . $i . "_color_finishing"] as $f => $val ) {
//                 $leather_color_finishing .= "('" . $BOM_NO . "','" . $element . "','" . $color . "','" . $val . "','" . $user_id . "','" . $entry_date . "'),";
//             }
//         }
//     }
    
//     if ($leather_color_finishing != "") {
//         $leather_color_finishing = rtrim ( $leather_color_finishing, "," );
//      echo   $query = "INSERT INTO tbl_BOM_material_color_finishing (bom_no,element,color, color_finishing, user_id, entry_date) VALUES " . $leather_color_finishing;
//     odbc_exec ( $conn_db, $query );
//     }
// 		}
        
// 		$value = '';
// 		foreach ($element_sl as $key => $sl) {
            
// 			$element = $_POST['element' . $sl];
// 			$section = $_POST['section' . $sl];
// 			$code = $_POST['code' . $sl];
// 			$material = $_POST['material' . $sl];
// 			$MATERIALDESC = $_POST['MATERIALDESC' . $sl];

// 			$position = $_POST['position' . $sl];
// 			$finish_type = $_POST['finish_type' . $sl];
// 			$stampa_code = $_POST['stampa_code' . $sl];
// 			$op_no = $_POST['op_no' . $sl];
// 			$quantity = $_POST['quantity' . $sl];
//             $basequantity = $_POST['base_quantity' . $sl];
// 			$grade = $_POST['grade' . $sl];
// 			$rate = 0;
// 			$apex_part_code = '';

// 			$rate = 0;

// 			if (isset($_POST['get_rate'])) {
// 				$rate = ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG", "PART_NO='$material'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS
// 			}
// 			if ($rate == '') {
// 				$rate = 0;
// 			}
// 			;
// 			if ($quantity == '') {
// 				$quantity = 0;
// 			}
//             if ($basequantity == '') {
// 				$basequantity = 0;
// 			}
// 			$um = $_POST['um' . $sl];

// 			if (strlen(trim($material)) > 0) {

// 				$value .= " ('$BOM_NO','$article','$last','$revision','$alternate','$group_no',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$op_no','$entry_date','$user_id',$rate, '$ref_no','$material','$MATERIALDESC', '$um', '$grade','$basequantity') ,";
// 			}
// 		}
// 		$value = rtrim($value, ",");

// 	echo	$sql = "INSERT INTO [tbl_BOM]
//                    ([BOM_NO]
//                    ,[APEX_SALES_PART],[LAST]
//                    ,[REVISION] ,[ALTERNATIVENO],[bom_group]
//                    ,[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE]
//                    ,[ELEMENT],[MATERIAL],[MATERIALDESC]
//                    ,[position],[finish_type],[stampa_code]
//                    ,[UOM],[QUANTITY],[op_no]
//                    ,[CREATEDATE],[user_id]
//                    ,[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS]
//                   ,[UNIT_MEAS_IFS],[grade],[basequantity]
//                    )
//              VALUES
//                     $value";

// 		odbc_exec($conn_db, $sql);

// 		$val_image = '';

// 		$path = "bom_img/";
// 		/* shoe_img */

// 		if (isset($_POST['create_copy'])) {

// 			$SQL = "SELECT [sl]
//                   ,[bom_no]
//                   ,[field_name]
//                   ,[file_name]
//                   ,[file_path]
//                   ,[entry_date]
//                   ,[user_id]
//               FROM [tbl_bom_img_path]
//               WHERE bom_no='$ref_no'";

// 			$rs_i = odbc_exec($conn_db, $SQL);
// 			$value = '';
// 			WHILE (odbc_fetch_row($rs_i)) {
// 				$file_name = odbc_result($rs_i, 'file_name');
// 				$field_name = odbc_result($rs_i, 'field_name');

// 				if ($file_name != '') {
// 					$ext = explode('.', $file_name);
// 					$file_new_name = uniqid($BOM_NO . "_" . $field_name . "_") . "." . $ext[count($ext) - 1];
// 					$target_path = $path . $file_new_name;
// 					$file_path = odbc_result($rs_i, 'file_path');

// 					copy($file_path, $target_path); // Copy File From Reference BOM

// 					$value .= "('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
// 				} else {
// 					$value .= "('$BOM_NO','$field_name','','','$entry_date','$user_id') ,";
// 				}
// 			} // End WHILE
// 			$value = rtrim($value, ",");
// 			$sql = " INSERT INTO [tbl_bom_img_path]
//                        ([bom_no]
//                        ,[field_name]
//                        ,[file_name]
//                        ,[file_path]
//                        ,[entry_date]
//                        ,[user_id])
//                     VALUES " . $value;
// 			odbc_exec($conn_db, $sql);
// 		} // create copy file end

// 		if (isset($_POST['chk_SHOE'])) {
// 			// if checkbox is check then change the image.
// 			if (isset($_FILES['shoe_img'])) {
// 				$name = $_FILES['shoe_img']['name'];
// 				$target_path = '';
// 				if (strlen($name) > 0) {
// 					list($txt, $ext) = explode(".", $name);
// 					$ext = explode('.', basename($_FILES['shoe_img']['name']));
// 					$file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
// 					$target_path = $path . $file_new_name;
// 					if (move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {

// 						image_format_convert($target_path);

// 						$Query = "  UPDATE [tbl_bom_img_path]
//                        SET   [file_name]='$file_new_name'
//                             ,[file_path]='$target_path'
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='SHOE'";

// 						odbc_exec($conn_db, $Query);
// 					}
// 				}
// 			} else {
// 				$Query = "  UPDATE [tbl_bom_img_path]
//                        SET   [file_name]=''
//                             ,[file_path]=''
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='SHOE'";
// 				odbc_exec($conn_db, $Query);
// 			}
// 		}

// 		/* shoe_img end */
// 		/* lebel_img */
// 		if (isset($_POST['chk_LABEL'])) {
// 			// if checkbox is check then change the image.
// 			if (isset($_FILES['label_img'])) {
// 				$name = $_FILES['label_img']['name'];
// 				$target_path = '';
// 				if (strlen($name) > 0) {
// 					list($txt, $ext) = explode(".", $name);
// 					$ext = explode('.', basename($_FILES['label_img']['name']));
// 					$file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
// 					$target_path = $path . $file_new_name;
// 					if (move_uploaded_file($_FILES['label_img']['tmp_name'], $target_path)) {

// 						image_format_convert($target_path);

// 						$Query = " UPDATE  [tbl_bom_img_path]
//                                 SET   [file_name]='$file_new_name'
//                                              ,[file_path]='$target_path'
//                                 WHERE [bom_no]='$BOM_NO'
//                                      AND  [field_name]='LABEL'";
// 						odbc_exec($conn_db, $Query);
// 					}
// 				}
// 			} else {
// 				$Query = " UPDATE  [tbl_bom_img_path]
//                         SET   [file_name]=''
//                                      ,[file_path]=''
//                         WHERE [bom_no]='$BOM_NO'
//                              AND  [field_name]='LABEL'";
// 				odbc_exec($conn_db, $Query);
// 			}
// 		}
// 		/* lebel_img end */
// 		/* socks_img */

// 		if (isset($_POST['chk_SOCKS'])) {
// 			// if checkbox is check then change the image.
// 			if (isset($_FILES['socks_img'])) {
// 				$name = $_FILES['socks_img']['name'];
// 				$target_path = '';
// 				if (strlen($name) > 0) {
// 					list($txt, $ext) = explode(".", $name);
// 					$ext = explode('.', basename($_FILES['socks_img']['name']));
// 					$file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
// 					$target_path = $path . $file_new_name;
// 					if (move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {

// 						image_format_convert($target_path);

// 						$Query = " UPDATE  [tbl_bom_img_path]
//                        SET   [file_name]='$file_new_name'
//                             ,[file_path]='$target_path'
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='SOCKS'";

// 						odbc_exec($conn_db, $Query);
// 					}
// 				} else {
// 					$Query = " UPDATE  [tbl_bom_img_path]
//                        SET   [file_name]=''
//                             ,[file_path]=''
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='SOCKS'";
// 					odbc_exec($conn_db, $Query);
// 				}
// 			}
// 		}
// 		/* socks_img end */

// 		/* outsole_img */
// 		if (isset($_POST['chk_OUTSOLE'])) {
// 			// if checkbox is check then change the image.
// 			if (isset($_FILES['outsole_img'])) {
// 				$name = $_FILES['outsole_img']['name'];
// 				$target_path = '';
// 				if (strlen($name) > 0) {
// 					list($txt, $ext) = explode(".", $name);
// 					$ext = explode('.', basename($_FILES['outsole_img']['name']));
// 					$file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
// 					$target_path = $path . $file_new_name;
// 					if (move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {

// 						image_format_convert($target_path);

// 						$Query = " UPDATE [tbl_bom_img_path]
//                        SET   [file_name]='$file_new_name'
//                             ,[file_path]='$target_path'
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='OUTSOLE'";

// 						odbc_exec($conn_db, $Query);
// 					}
// 				} else {
// 					$Query = " UPDATE [tbl_bom_img_path]
//                        SET   [file_name]=''
//                             ,[file_path]=''
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='OUTSOLE'";

// 					odbc_exec($conn_db, $Query);
// 				}
// 			}
// 		}
// 		/* outsole_img end */
// 		/* Pictogram_img */

// 		if (isset($_POST['chk_PICTOGRAM'])) {
// 			// if checkbox is check then change the image.
// 			if (isset($_FILES['pictogram_img'])) {
// 				$name = $_FILES['pictogram_img']['name'];
// 				$target_path = '';
// 				if (strlen($name) > 0) {
// 					list($txt, $ext) = explode(".", $name);
// 					$ext = explode('.', basename($_FILES['pictogram_img']['name']));
// 					$file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
// 					$target_path = $path . $file_new_name;
// 					if (move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {

// 						image_format_convert($target_path);

// 						$Query = " UPDATE  [tbl_bom_img_path]
//                        SET   [file_name]='$file_new_name'
//                             ,[file_path]='$target_path'
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='PICTOGRAM'";
// 					}
// 				}
// 			} else {
// 				$Query = " UPDATE  [tbl_bom_img_path]
//                        SET   [file_name]=''
//                             ,[file_path]=''
//                        WHERE [bom_no]='$BOM_NO'
//                         AND  [field_name]='PICTOGRAM'";

// 				odbc_exec($conn_db, $Query);
// 			}
// 		}

// ///----------------- BOM Information

// 		$sql = "UPDATE
//                                                                 [tbl_sample_info]
//                                                         SET [sample_order_no]='$sample_order_no'
//                                                                 ,[sample_type]='$sample_type'					,[cust_code]='$cust_code'
//                                                                 ,[cust_name]='$cust_name'						,[apex_sales_part]='$apex_sales_part'
//                                                                 ,[old_apex_aritcle]='$old_apex_aritcle'			,[last]='$last'
// 																,[group_no]='$group_no'							,[pre_group_no]='$pre_group_no'
//                                                                 ,[pair]=$pair									,[size]='$size'
//                                                                 ,[productionQty]=$productionQty
//                                                                 ,[sock_label]='$sock_label'        				,[sock_design]='$sock_design'
//                                                                 ,[request_date]='$request_date'					,[delivery_date]='$delivery_date'
//                                                                 ,[awb_no]='$awb_no'
//                                                                 ,[dispatch_date]='$dispatch_date'
//                                                                 ,[awb_no2]='$awb_no2'
//                                                                 ,[dispatch_date2]='$dispatch_date2'
//                                                                 ,[awb_no3]='$awb_no3'
//                                                                 ,[dispatch_date3]='$dispatch_date3'
//                                                                 ,[pd]='$pd'
//                                                                 ,[sample_status]='$sample_status'           	,[approval]='$approval'
//                                                                 ,[approved_date]='$approved_date'		   		,[agent_responsable]='$agent_responsable'
//                                                                 ,[pd_sl_no]='$pd_sl_no'		   					,[article_order_type]='$article_order_type'
//                                                                 ,[remarks]='$remarks'
//                                                                 ,[remarks2]='$remarks2'		   					,[remarks3]='$remarks3'
//                                                                 ,[sample_cat]='$sample_cat'						,[sample_cat_status]='$sample_cat_status'
//                                                                 ,[sample_cat_status_date]='$sample_cat_status_date',[BOM_no]='$BOM_NO'
//                                                                 ,[valid]=1										,[user_name]='$user_name'
//                                                                 ,[entry_date]='$entry_date'						,[bom_status]='$bom_status'
//                                                                 ,[season]='$season'								,[season_year]=$season_year
//                                                                 ,[s_order]=$s_order                             ,[s_seq]=$s_seq
//                                                                  ,sample_level='$sample_level',remarks_category='$remarks_category', remake_category='$remake_category', remake_reason='$remake_reason'
//                                                                  ,[project]='$project', [sample_pictogram_info]='$sample_pictogram_info'
//                                                                 WHERE [sample_order_id]=$sample_order_id;
//                                                                 ";

// 		odbc_exec($conn_db, $sql);
// 	}

// 	if (!isset($_POST['create_copy'])) {
// 		if (SeekRecord("tbl_sample_info", "bom_no='$BOM_NO' and release_status='COMPLETE'") == true)
// 		//$om_ts_status=  ReturnFieldValue("tbl_om_data b,  [view_im_order_with_sample]  a", " a.order_id=b.order_id  and b.technical_sheet_status='Delivered to Floor' and  a.BOM_no='$BOM_NO'", "b.technical_sheet_status");
// 		//if($om_ts_status!="Delivered to Floor"){
// 		{
//             bom_change_email($BOM_NO);

//             // $isItPushed = "Select * from tbl_bom_push_log where bom_no= '$BOM_NO'";
// 			// $rs = odbc_exec($conn_db,$isItPushed);			
// 			// if ($rs && odbc_num_rows($rs) > 0) {
// 			// $shop_order_no = "Select * from tbl_sample_info a, tbl_order b where a.sample_order_no = b.sample_order_no and a.bom_no='$BOM_NO'";
// 			// $data = odbc_exec($conn_db,$shop_order_no);
// 			// 	while(odbc_fetch_row($data)){
// 			// 		$shop_order_no = odbc_result($data,"shop_order_no");
// 			// 		$shipmentCheckSql = "Select * from IFS_SHIPMENT_LINE_OVW where order_no='$shop_order_no'";
// 			// 		$shipmentChk = odbc_exec($conn_db,$shipmentCheckSql);
// 			// 		if ($shipmentChk && odbc_num_rows($shipmentChk) > 0)
// 			// 		{

// 			// 		}
// 			// 		else{	
// 			// 			bom_change_email($BOM_NO);
// 			// 		}

// 			// 	}
			
// 			// } 
// 			// else {
// 			// 	/*If bom is not pushed in IFS Only DL user will get email*/
// 			// 	         bom_change_email_dl($v,$conn_db);
// 			// }			

//             //echo "Function is okey.";
// 		}

// 		//}
// 	}

// 	if (!odbc_error()) {
// 		odbc_commit($conn_db);
// 		echo '<script language="javascript">	alert("sample ' . $sample_order_id . ' Update Successfully with BOM ' . $BOM_NO . '");	</script>';

// 		//	sample_bom_print($sample_order_id);
// 	} else {
// 		odbc_rollback($conn_db);
// 	}

// 	odbc_close($conn_db);

// }

/* Formatted on 10/23/2025 4:32:25 PM (QP5 v5.336) */
function sample_info_update_form_pd_submit() {

    include 'admin/connection.php';

    //  Optimization: disable autocommit once, up front (same as original but earlier)
    odbc_autocommit($conn_db, FALSE);

    //  Optimization helpers (do NOT change behavior; only reduce repetition)
    if (!function_exists('nz')) {
        function nz($v, $default = 0) {
            return ($v === '' || $v === null) ? $default : $v;
        }
    }
    if (!function_exists('safe_clean')) {
        function safe_clean($key) {
            return isset($_POST[$key]) ? clean($_POST[$key]) : '';
        }
    }
    if (!function_exists('to_sql_date_same_behavior')) {
        // Keep the SAME behavior as original: empty -> strtotime('') -> 0 -> '1970-01-01'
        function to_sql_date_same_behavior($v) {
            return date('Y-m-d', strtotime($v));
        }
    }

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    //  Guard: avoid undefined index notice
    if (isset($_SESSION['prevFormID']) && isset($_POST['user_from_id']) && $_SESSION['prevFormID'] == $_POST['user_from_id']) {
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    }

    //  Guard: set only if present
    if (isset($_POST['user_from_id'])) {
        $_SESSION['prevFormID'] = $_POST['user_from_id'];
    }

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    $Return = true; // already set autocommit above

    $customer = array();
    if (isset($action) && $action == 'Update') {

        $sample_order_id = $_POST['sample_order_id'];

        $BOM_no = safe_clean('BOM_ID');
        $sample_order_no = safe_clean('sample_order_no');
        $sample_type = safe_clean('sample_type');

        $season = safe_clean('season');
        $season_year = safe_clean('season_year');
        $s_order = isset($_POST['order']) ? $_POST['order'] : 0;
        $s_seq = isset($_POST['seq']) ? $_POST['seq'] : 0;

        $cust_code = '';
        $cust_name = '';

        $cust_code = safe_clean('cust_name');

        if ($cust_code != '') {
            // Cache result locally (single call)
            $cust_name_val = ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name");
            $cust_name = $cust_name_val !== null ? mb_strtoupper($cust_name_val) : '';
        }

        $apex_sales_part = safe_clean('hidden_article');
        $old_apex_aritcle = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "[old_apex_article]");
        $last = safe_clean('hidden_last');

        $pair = nz(safe_clean('pair'), 0);
        $productionQty = nz(safe_clean('productionQty'), 0);
        $size = nz(safe_clean('size'), 0);

        $sock_label = safe_clean('sock_label');
        $sock_design = safe_clean('sock_design');
        $request_date = to_sql_date_same_behavior(safe_clean('request_date'));
        $delivery_date = to_sql_date_same_behavior(safe_clean('delivery_date'));
        $awb_no = safe_clean('awb_no');
        $dispatch_date = to_sql_date_same_behavior(safe_clean('dispatch_date'));
        $awb_no2 = safe_clean('awb_no2');
        $dispatch_date2 = to_sql_date_same_behavior(safe_clean('dispatch_date2'));

        $awb_no3 = safe_clean('awb_no3');
        $dispatch_date3 = to_sql_date_same_behavior(safe_clean('dispatch_date3'));

        $pd = safe_clean('pd');
        $sample_status = safe_clean('sample_status');
        $approval = safe_clean('approval');
        $approved_date = to_sql_date_same_behavior(safe_clean('approved_date'));

        $agent_responsable = safe_clean('agent_responsable');
        $pd_sl_no = safe_clean('pd_sl_no');
        $article_order_type = safe_clean('article_order_type');

        $remarks = safe_clean('remarks');
        $remarks2 = safe_clean('remarks2');
        $remarks3 = safe_clean('remarks3');

        $sample_cat = safe_clean('sample_cat');
        $sample_cat_status = safe_clean('sample_cat_status');
        $sample_cat_status_date = to_sql_date_same_behavior(safe_clean('sample_cat_status_date'));

        $bom_status = isset($_POST['bom_status']) ? $_POST['bom_status'] : '';

        $group_no = isset($_POST['group_no']) ? $_POST['group_no'] : '';
        $pre_group_no = isset($_POST['pre_group_no']) ? $_POST['pre_group_no'] : '';

        //  Avoid duplicate DB roundtrips if unused later (keep as original but single call each)
        $gds_spec_receive_date = ReturnFieldValue("tbl_sample_info", "sample_order_id=$sample_order_id", "gds_spec_receive_date");
        $gds_rev_spec_receive_date = ReturnFieldValue("tbl_sample_info", "sample_order_id=$sample_order_id", "gds_rev_spec_receive_date");

        $sample_level = isset($_POST['sample_level']) ? $_POST['sample_level'] : '';
        $remarks_category = isset($_POST['remarks_category']) ? $_POST['remarks_category'] : '';
        $remake_category = isset($_POST['remake_category']) ? $_POST['remake_category'] : '';
        $remake_reason = isset($_POST['remake_reason']) ? trim($_POST['remake_reason']) : '';
        $cust_art_no = isset($_POST['cust_art_no']) ? $_POST['cust_art_no'] : '';
        $cust_ord_no = isset($_POST['cust_ord_no']) ? $_POST['cust_ord_no'] : '';
        $c_size_range = isset($_POST['c_size_range']) ? $_POST['c_size_range'] : '';

        $user_name = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d');
        $update_date = date('Y-m-d H:i:s');

        $BOM_NO = $BOM_no;

        $ref_no = '';
        $bom_status = '';
        $release_status = '';

        if (isset($_SESSION['SESS_AREA']) && $_SESSION['SESS_AREA'] == 'PD') {
            $release_status = 'COMPLETE';
        } else {
            $release_status = 'PLANNED';
        }

        $element_sl = isset($_POST['element_sl']) ? $_POST['element_sl'] : array();
        $article = isset($_POST['hidden_article']) ? $_POST['hidden_article'] : '';
        $last = isset($_POST['hidden_last']) ? $_POST['hidden_last'] : '';
        $revision = isset($_POST['hidden_revision']) ? $_POST['hidden_revision'] : '';
        $alternate = isset($_POST['hidden_alternation']) ? $_POST['hidden_alternation'] : '';

        $sock_knife_no = isset($_POST['sock_knife_no']) ? $_POST['sock_knife_no'] : '';
        $note = isset($_POST['note']) ? $_POST['note'] : '';
        $pd = isset($_POST['pd']) ? $_POST['pd'] : $pd;
        $revision_remarks = isset($_POST['revision_remarks']) ? $_POST['revision_remarks'] : '';

        $status_of_bom = isset($_POST['status_of_bom']) ? $_POST['status_of_bom'] : '';
        $status_comment = isset($_POST['status_comment']) ? $_POST['status_comment'] : '';

        $mould_number = isset($_POST['mould_number']) ? $_POST['mould_number'] : '';

        $entry_date = date('Y-m-d');

        $bmno = isset($_POST['BOM_NO']) ? $_POST['BOM_NO'] : '';

        //Moulded Filler
        // $filler_knife = isset($_POST['filler_knife']) ? $_POST['filler_knife'] : '';
        // $filler_mold  = isset($_POST['filler_mold'])  ? $_POST['filler_mold']  : '';
        // $size_range   = isset($_POST['size_range'])   ? $_POST['size_range']   : '';
        //end

        $project = isset($_POST['project']) ? $_POST['project'] : '';
        $sample_pictogram_info = isset($_POST['sample_pictogram_info']) ? $_POST['sample_pictogram_info'] : '';

        $previous_status_of_bom = ReturnFieldValue("tbl_bom_master", "bom_no=$bmno", "status_of_bom");

        if ($previous_status_of_bom == "Partially Complete" && $status_of_bom == "Complete") {
            if (SeekRecord("tbl_sample_info", "bom_no='$bmno' AND release_status='COMPLETE'") == true) {
                //  Single concatenation
                odbc_exec($conn_db, "UPDATE tbl_sample_info SET bom_complete_date='" . $entry_date . "' WHERE bom_no='$bmno' AND release_status='COMPLETE'");
            }
        }

        if (isset($_POST['create_copy'])) {

            $BOM_NO = ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
            $BOM_NO++;

            $BOM_no = $BOM_NO;

            odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");

            $ref_no = $_POST['BOM_NO'];

            //Save data into Master Table
            $qry = "INSERT INTO [tbl_bom_master]
           ([bom_no],[apex_sales_part],[last]
           ,[revision],[alternativeno]
           ,[note],[sock_knife_no],[user_id],[status_of_bom],[status_comment],[mould_number]
           ,[entry_date]
           )
     VALUES
            ('$BOM_NO','$article','$last','','','"
                . $note . "','$sock_knife_no','$user_id','$status_of_bom','$status_comment','$entry_date','$mould_number') ";

            odbc_exec($conn_db, $qry);

            //mouldedfiller
    //         $qry="INSERT INTO [tbl_bom_master_filler]
    // ([apex_sales_part],[filler_knife]
    // ,[filler_mold],[size_range],[site]
    // ,[user_id],[entry_date],[bom_no]
    // ) VALUES ('$article','$filler_knife','$filler_mold','$size_range','CDUNT','$user_id','$entry_date','$BOM_NO') ";

            odbc_exec($conn_db,$qry);

            //Leather Finishing
            $leather_rows = array(); //  build array then implode for faster SQL build
            for($i = 0; $i < 15; $i ++) {
                $finishing_field = "LEATHER_" . $i . "_color_finishing";
                if (isset($_POST[$finishing_field])) {
                    $element = "LEATHER-" . $i;
                    $color = $_POST["LEATHER_" . $i . "_color"];
                    foreach ($_POST["LEATHER_" . $i . "_color_finishing"] as $f => $val) {
                        $leather_rows[] = "('".$BOM_NO."','".$element."','".$color."','".$val."','".$user_id."','".$entry_date."')";
                    }
                }
            }

            if (!empty($leather_rows)) {
                $query = "INSERT INTO tbl_leather_color_finishing (bom_no,element,color, color_finishing, user_id, entry_date) VALUES " . implode(",", $leather_rows);
                odbc_exec($conn_db, $query);
            }

        } else {

            $BOM_NO = $_POST['BOM_NO'];

            /* Insert into Bom History */
            $SQL = "INSERT INTO tbl_BOM_history SELECT * FROM tbl_BOM where BOM_NO='$BOM_NO'";
            odbc_exec($conn_db, $SQL);

            bom_checkpoint_set($BOM_NO, $conn_db);

            /* Delete form BOM table */
            $SQL = "DELETE FROM tbl_BOM where BOM_NO='$BOM_NO'";
            odbc_exec($conn_db, $SQL);

            /**
             * Create A backup of master data
             */
            $sql = "INSERT into tbl_bom_master_history select * from tbl_bom_master where bom_no='$BOM_NO'";
            // odbc_exec($conn_db,$sql); // (kept commented as original)

            /**
             * Update master table information
             */
            $qry = "UPDATE tbl_bom_master"
                . " SET"
                . " apex_sales_part='$article'"
                . ", last='$last'"
                . ", revision='$revision'"
                . ", alternativeno='$alternate'"
                . ", sock_knife_no='$sock_knife_no'"
                . ", note='$note'"
                . ", revision_remarks='$revision_remarks'"
                . ", update_by='$user_id'"
                . ", status_of_bom='$status_of_bom'"
                . ", status_comment='$status_comment'"
                . " WHERE bom_no='$BOM_NO'";
            odbc_exec($conn_db, $qry);

            /**
             * Create A backup of Mould master data
             */
         //   $sql="insert into tbl_bom_master_filler_history select * from tbl_bom_master_filler where apex_sales_part='$article'";
          //  odbc_exec($conn_db,$sql);

            //mouldedfiller
         //   $qry= " Update tbl_bom_master_filler SET filler_knife = '$filler_knife',filler_mold = '$filler_mold', size_range = '$size_range' where apex_sales_part = '$article'";
          //  odbc_exec($conn_db,$qry);

            //Leather color finishing
         //   $deleteQuery = "Delete from tbl_leather_color_finishing where bom_no='$BOM_NO'";
        //    odbc_exec($conn_db,$deleteQuery);

            $leather_rows = array();
            for($i = 0; $i < 15; $i ++) {
                $finishing_field = "LEATHER_" . $i . "_color_finishing";
                if (isset($_POST[$finishing_field])) {
                    $element = "LEATHER-" . $i;
                    $color = $_POST["LEATHER_" . $i . "_color"];
                    foreach ($_POST["LEATHER_" . $i . "_color_finishing"] as $f => $val) {
                        $leather_rows[] = "('".$BOM_NO."','".$element."','".$color."','".$val."','".$user_id."','".$entry_date."')";
                    }
                }
            }
            if (!empty($leather_rows)) {
                $query = "INSERT INTO tbl_leather_color_finishing (bom_no,element,color, color_finishing, user_id, entry_date) VALUES " . implode(",", $leather_rows);
                odbc_exec($conn_db, $query);
            }
        }

        //  Build BOM item values using an array then implode (faster than string concat in a loop)
        $rows = array();
        $value = ''; // keep original variable for minimal structure change
        foreach ($element_sl as $key => $sl) {

            $element = isset($_POST['element' . $sl]) ? $_POST['element' . $sl] : '';
            $section = isset($_POST['section' . $sl]) ? $_POST['section' . $sl] : '';
            $code = isset($_POST['code' . $sl]) ? $_POST['code' . $sl] : '';
            $material = isset($_POST['material' . $sl]) ? $_POST['material' . $sl] : '';
            $MATERIALDESC = isset($_POST['MATERIALDESC' . $sl]) ? $_POST['MATERIALDESC' . $sl] : '';
            $position = isset($_POST['position' . $sl]) ? $_POST['position' . $sl] : '';
            $finish_type = isset($_POST['finish_type' . $sl]) ? $_POST['finish_type' . $sl] : '';
            $stampa_code = isset($_POST['stampa_code' . $sl]) ? $_POST['stampa_code' . $sl] : '';
            $op_no = isset($_POST['op_no' . $sl]) ? $_POST['op_no' . $sl] : '';
            $quantity = isset($_POST['quantity' . $sl]) ? $_POST['quantity' . $sl] : 0;
            $basequantity = isset($_POST['base_quantity' . $sl]) ? $_POST['base_quantity' . $sl] : 0;
            $grade = isset($_POST['grade' . $sl]) ? $_POST['grade' . $sl] : '';
            $rate = 0;
            // $apex_part_code = ''; // unused

            if ($rate == '') { $rate = 0; }
            if ($quantity == '') { $quantity = 0; }
            if ($basequantity == '') { $basequantity = 0; }
            $um = isset($_POST['um' . $sl]) ? $_POST['um' . $sl] : '';

            if (strlen(trim($material)) > 0) {
                $rows[] = "('$BOM_NO','$article','$last','$revision','$alternate','$group_no',$sl,'$section','$code','$element','$material','$MATERIALDESC','$position','$finish_type','$stampa_code', '$um',$quantity,'$op_no','$entry_date','$user_id',$rate, '$ref_no','$material','$MATERIALDESC', '$um', '$grade','$basequantity')";
            }
        }
        if (!empty($rows)) {
            $value = implode(",", $rows);
        }

        $sql = "INSERT INTO [tbl_BOM]
                   ([BOM_NO]
                   ,[APEX_SALES_PART],[LAST]
                   ,[REVISION] ,[ALTERNATIVENO],[bom_group]
                   ,[ELEMENT_ID],[ELEMENT_SECTION],[ELEMENT_CODE]
                   ,[ELEMENT],[MATERIAL],[MATERIALDESC]
                   ,[position],[finish_type],[stampa_code]
                   ,[UOM],[QUANTITY],[op_no]
                   ,[CREATEDATE],[user_id]
                   ,[RATE],[ref_no],[PART_NO_IFS],[DESCRIPTION_IFS]
                  ,[UNIT_MEAS_IFS],[grade],[basequantity]
                   )
             VALUES
                    $value";

        if (!empty($value)) {
            odbc_exec($conn_db, $sql);
        }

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
            $img_rows = array();
            while ($rs_i && odbc_fetch_row($rs_i)) {
                $file_name = odbc_result($rs_i, 'file_name');
                $field_name = odbc_result($rs_i, 'field_name');

                if ($file_name != '') {
                    $ext = explode('.', $file_name);
                    $file_new_name = uniqid($BOM_NO . "_" . $field_name . "_") . "." . $ext[count($ext) - 1];
                    $target_path = $path . $file_new_name;
                    $file_path = odbc_result($rs_i, 'file_path');

                    @copy($file_path, $target_path); // Copy File From Reference BOM

                    $img_rows[] = "('$BOM_NO','$field_name','$file_new_name','$target_path','$entry_date','$user_id')";
                } else {
                    $img_rows[] = "('$BOM_NO','$field_name','','','$entry_date','$user_id')";
                }
            } // End WHILE
            if (!empty($img_rows)) {
                $sql = " INSERT INTO [tbl_bom_img_path]
                       ([bom_no]
                       ,[field_name]
                       ,[file_name]
                       ,[file_path]
                       ,[entry_date]
                       ,[user_id])
                    VALUES " . implode(",", $img_rows);
                odbc_exec($conn_db, $sql);
            }
        } // create copy file end

        if (isset($_POST['chk_SHOE'])) {
            // if checkbox is check then change the image.
            if (isset($_FILES['shoe_img'])) {
                $name = $_FILES['shoe_img']['name'];
                $target_path = '';
                if (strlen($name) > 0) {
                    $ext = explode('.', basename($_FILES['shoe_img']['name']));
                    $txt = pathinfo($name, PATHINFO_FILENAME);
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
        if (isset($_POST['chk_LABEL'])) {
            // if checkbox is check then change the image.
            if (isset($_FILES['label_img'])) {
                $name = $_FILES['label_img']['name'];
                $target_path = '';
                if (strlen($name) > 0) {
                    $ext = explode('.', basename($_FILES['label_img']['name']));
                    $txt = pathinfo($name, PATHINFO_FILENAME);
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

        if (isset($_POST['chk_SOCKS'])) {
            // if checkbox is check then change the image.
            if (isset($_FILES['socks_img'])) {
                $name = $_FILES['socks_img']['name'];
                $target_path = '';
                if (strlen($name) > 0) {
                    $ext = explode('.', basename($_FILES['socks_img']['name']));
                    $txt = pathinfo($name, PATHINFO_FILENAME);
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
        if (isset($_POST['chk_OUTSOLE'])) {
            // if checkbox is check then change the image.
            if (isset($_FILES['outsole_img'])) {
                $name = $_FILES['outsole_img']['name'];
                $target_path = '';
                if (strlen($name) > 0) {
                    $ext = explode('.', basename($_FILES['outsole_img']['name']));
                    $txt = pathinfo($name, PATHINFO_FILENAME);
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

        if (isset($_POST['chk_PICTOGRAM'])) {
            // if checkbox is check then change the image.
            if (isset($_FILES['pictogram_img'])) {
                $name = $_FILES['pictogram_img']['name'];
                $target_path = '';
                if (strlen($name) > 0) {
                    $ext = explode('.', basename($_FILES['pictogram_img']['name']));
                    $txt = pathinfo($name, PATHINFO_FILENAME);
                    $file_new_name = uniqid($BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                    $target_path = $path . $file_new_name;
                    if (move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {

                        image_format_convert($target_path);

                        $Query = " UPDATE  [tbl_bom_img_path]
                       SET   [file_name]='$file_new_name'
                            ,[file_path]='$target_path'
                       WHERE [bom_no]='$BOM_NO'
                        AND  [field_name]='PICTOGRAM'";
                        odbc_exec($conn_db, $Query);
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

        ///----------------- BOM Information
        $sql = "UPDATE
                                                                [tbl_sample_info]
                                                        SET [sample_order_no]='$sample_order_no'
                                                                ,[sample_type]='$sample_type'                   ,[cust_code]='$cust_code'
                                                                ,[cust_name]='$cust_name'                       ,[apex_sales_part]='$apex_sales_part'
                                                                ,[old_apex_aritcle]='$old_apex_aritcle'         ,[last]='$last'
                                                                ,[group_no]='$group_no'                         ,[pre_group_no]='$pre_group_no'
                                                                ,[pair]=$pair                                   ,[size]='$size'
                                                                ,[productionQty]=$productionQty
                                                                ,[sock_label]='$sock_label'                     ,[sock_design]='$sock_design'
                                                                ,[request_date]='$request_date'                 ,[delivery_date]='$delivery_date'
                                                                ,[awb_no]='$awb_no'
                                                                ,[dispatch_date]='$dispatch_date'
                                                                ,[awb_no2]='$awb_no2'
                                                                ,[dispatch_date2]='$dispatch_date2'
                                                                ,[awb_no3]='$awb_no3'
                                                                ,[dispatch_date3]='$dispatch_date3'
                                                        ,[pd]='$pd'
                                                                ,[sample_status]='$sample_status'               ,[approval]='$approval'
                                                                ,[approved_date]='$approved_date'               ,[agent_responsable]='$agent_responsable'
                                                                ,[pd_sl_no]='$pd_sl_no'                         ,[article_order_type]='$article_order_type'
                                                                ,[remarks]='$remarks'
                                                                ,[remarks2]='$remarks2'                         ,[remarks3]='$remarks3'
                                                                ,[sample_cat]='$sample_cat'                     ,[sample_cat_status]='$sample_cat_status'
                                                                ,[sample_cat_status_date]='$sample_cat_status_date',[BOM_no]='$BOM_NO'
                                                                ,[valid]=1                                      ,[user_name]='$user_name'
                                                                ,[entry_date]='$entry_date'                     ,[bom_status]='$bom_status'
                                                                ,[season]='$season'                             ,[season_year]=$season_year
                                                                ,[s_order]=$s_order                             ,[s_seq]=$s_seq
                                                                 ,sample_level='$sample_level',remarks_category='$remarks_category', remake_category='$remake_category', remake_reason='$remake_reason'
                                                                 ,[project]='$project', [sample_pictogram_info]='$sample_pictogram_info'
                                                                 --,[cust_ord_no]='$cust_ord_no',[c_size_range]='$c_size_range'
                                                                WHERE [sample_order_id]=$sample_order_id;
                                                                ";

        odbc_exec($conn_db, $sql);
    }

    // if (!isset($_POST['create_copy'])) {
    //     if (SeekRecord("tbl_sample_info", "bom_no='$BOM_NO' and release_status='COMPLETE'") == true)
    //     {
    //         //bom_change_email($BOM_NO);
    //         $isItPushed = "Select * from tbl_bom_push_log where bom_no= $BOM_NO";
    //         $rs = odbc_exec($conn_db,$isItPushed);

    //         if ($rs && odbc_num_rows($rs) > 0) {

    //             $shop_order_no = "Select * from tbl_sample_info a, tbl_order b where a.sample_order_no = b.sample_order_no and a.bom_no=$BOM_NO";
    //             $data = odbc_exec($conn_db,$shop_order_no);
    //             while($data && odbc_fetch_row($data)){
    //                 $shop_order_no = odbc_result($data,"shop_order_no");
    //                 $shipmentCheckSql = "Select * from IFS_SHIPMENT_LINE_OVW where order_no='$shop_order_no'";
    //                 $shipmentChk = odbc_exec($conn_db,$shipmentCheckSql);
    //                 if ($shipmentChk && odbc_num_rows($shipmentChk) > 0)
    //                 {
    //                     // no-op
    //                 }
    //                 else{
    //                     bom_change_email($BOM_NO);
    //                 }
    //             }

    //         }
    //         else {
    //              bom_change_email_dl($BOM_NO);
    //         }
    //     }
    //     else {
    //         bom_change_email_dl($BOM_NO);
    //     }

    // }

    if (!odbc_error()) {
        odbc_commit($conn_db);
        echo '<script language="javascript">    alert("sample ' . $sample_order_id . ' Update Successfully with BOM ' . $BOM_NO . '");  </script>';

        //  sample_bom_print($sample_order_id);
    } else {
        odbc_rollback($conn_db);
    }

    odbc_close($conn_db);

}


function bom_change_email_dl($bom_no) {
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
        WHERE user_area in('PD')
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
    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];
    $table_data = '';

    $email_message = 'Dear DL Team,<br/><br/>
User ' . $to_name . ' has made the following change(s) in  <strong>BOM. ' . $bom_no . '</strong><br/>';


    $change = bom_change_details($bom_no);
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

   // e_mail($cc, $to, $subject, $email_message);
   $res2 = odbc_exec($conn_db, $qry);
   if (odbc_num_rows($res2) > 0) {
   sendEmail( $to,$cc, $subject, $email_message);
   }
}





function check_group_with_system_suggest()
{
    include "admin/connection.php";
    ?>
     <div class="sidebar">
                            <ul>
                                <li>
                                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                </li>
                                <li>
                                    <a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
                                </li>

                                <li>
                                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                </li>
                                <span id="load"></span>
                            </ul>
                        </div><!---sidebar-->

                        <div class="main-area">
                            <div class="table-content">
                                <div class="row-fluid">
                                    <div class="col-sm-3" id="sample_info">
                                        <div class="widget panel">
                                            <div class="widget-title panel-heading">

                                                <STRONG> Sample Group Check </STRONG>
                                               
                                            </div>
                                            <div class="padded panel-body">
                                            <form method="POST" action="techsheet.php">
                                                <input type="hidden" name="sql" value="check_group_with_system_suggest_submit">

                                                 <span>
                                                    Season :<?php 
                                                        $sql="SELECT season+CONVERT(nvarchar(50),season_year) current_season FROM tbl_serial_manage";
                                                                $rs=odbc_exec($conn_db,$sql);
                                                                $season= odbc_result($rs,"current_season");
                                                    ?>
                                                </span>

                                                
                                                  <input type="text" class="form-control" name="season" value="<?php echo $season; ?>" aria-describedby="basic-addon2" required>
                                                  <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" type="Submit">Search</button>
                                                  </div>
                                                </div>

                                                </form>


                                              
                                            </div>
                                        </div>
                                    </div>

    <?php
}

function check_group_with_system_suggest_submit(){

    ?>
<style type="text/css">
            #myProgress {
                  width: 100%;
                  background-color: grey;
                }

                #myBar {
                  width: 1%;
                  height: 30px;
                  background-color: green;
                }
        </style>
        <div class="col-sm-9">

<div class="panel panel-default">
    <div class="panel-heading">
        completed <span id="checked_row"></span> out of <span id="total_row"></span>
<div id="myProgress">
<div id="myBar"></div>
</div>
    </div>
    <div class="panel-body">
<button type="button" id="download_button" onclick="tableToExcel('sample_group_check', 'Sample Group')"><i class="fa fa-spinner fa-spin"></i> Please wait...</button>

<?php

$season=$_POST["season"];

$ord_season=substr($season,0,2);
$ord_season_year=substr($season,2,2);

include "admin/connection.php";

$sql="SELECT  distinct apex_sales_part, last, sample_order_no, group_no, ord_season, ord_season_year FROM view_im_order_with_sample WHERE ord_season='$ord_season' and ord_season_year=$ord_season_year ORDER BY last, apex_sales_part";

$r=odbc_exec($conn_db, $sql);

$table='<table class="table table-bordered" id="sample_group_check">';
$table.='<thead>';
$table.='<tr>
<th>SEASON</th>
<th>SAMPLE ORDER NO</th>
<th>APEX SALES PART</th>
<th>LAST</th>
<th>GROUP NO</th>
<th>SYSTEM SUGGEST</th>
</tr>';

$table.='</thead>';
$table.='<tbody>';

while (odbc_fetch_row($r)){
    $article=odbc_result($r,"apex_sales_part");
    $last=odbc_result($r,"last");
    $sample_order_no=odbc_result($r,"sample_order_no");
    $group_no=odbc_result($r,"group_no");
    $season=odbc_result($r,"ord_season").odbc_result($r,"ord_season_year");


    $table.='<tr>
        <td class="season">'.$season.'</td>
        <td class="sample_order_no">'.$sample_order_no.'</td>
        <td class="article">'.$article.'</td>
        <td class="last">'.$last.'</td>
        <td class="group_no">'.$group_no.'</td>
        <td class="sys_group"></td>
    </tr>';

}

$table.='</tbody>';
$table.='</table>';

echo $table;

?>
</div>
</div>
<script>
    $("document").ready(function(){

        var total_row=0;
        var checked_row=0;

         var elem = document.getElementById("myBar");


        $(".article").each(function(k,v){
            var $this=$(this);
            total_row++;
            $("#total_row").html(total_row);
            season_check($this);
        });


        function season_check($this){

            var article=$this.html();
            var season=$this.closest("tr").find(".season").html();
            var group_no=$this.closest("tr").find(".group_no").html();
            
            $.ajax({
                url:"include/season.php",
                type:"POST",
                beforeSend:function(){
                    $this.closest("tr").css("background-color","yellow");
                },
                data:{token:'article_group_check',article:article, current_season:season},
                success:function(result){

                    checked_row++;
                    $("#checked_row").html(checked_row);

                    var width= (checked_row/total_row)*100;
                    if(width==100)
                        $("#download_button").html("Download");

                    elem.style.width = width + "%";

                    $this.closest("tr").find(".sys_group").html(result);

                    if(result.trim()==group_no.trim()){
                        $this.closest("tr").remove();
                    }else{
                        $this.closest("tr").css("background-color","white");
                        $this.closest("tr").css("color","red");

                    }
                }
            })

        }
    });

   
</script>
<?php

    }



?>

<script>
    $(function () {

        $(".datepicker").datepicker({dateFormat: 'yy-mm-dd'});
        var c = 0;
        $('body').on('click', '#coll', function () {
            if (c == 0) {
               $("#sample_info").hide(1000);
               $("#details").switchClass( "col-md-8", "col-md-12", 1000, "easeInOutQuad" );
                // $('#sample_info').removeClass();
                //$('#sample_info').hide();


               /* $('#details').removeClass("col-sm-8");
                $('#details').addClass("col-sm-12");*/
                $(this).html('<i class="fa fa-compress"></i>');
                c = 1;
            } else {

                 $("#sample_info").show(1000);
                $("#details").switchClass( "col-md-12", "col-md-8", 1000, "easeInOutQuad" );

                //$('#sample_info').addClass("col-sm-4");
                //$('#sample_info').show();

               // $('#details').removeClass("col-sm-12");
               // $('#details').addClass("col-sm-8");
                $(this).html('<i class="fa fa-expand"></i>');
                c = 0;
            }
        });
    });
</script>
