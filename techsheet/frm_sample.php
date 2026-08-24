
<?php
/* Fair Sample Entry Form  */

function sample_entry() {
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
                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-5">
                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
                                             <?php
                                            include('admin/connection.php');

                                            $sql = "SELECT distinct b.apex_sales_part, a.old_apex_article FROM [tbl_bom_master] b LEFT OUTER JOIN tbl_article_last a ON b.apex_sales_part=a.apex_sales_part  order by apex_sales_part";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                
                                                $old_apex_article = odbc_result($rs, "old_apex_article");
                                                echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . ' ---'.$old_apex_article.'</option>';
                                            }
                                            ?>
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
                                        <input type="text" name="last" class="populate form-control pull-right" id="last" />

                                    </div>
                                </div>					  
                            </div>

                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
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

                            <div class="input-group">
                                <div class="row-fluid">
                                    <div class="col-sm-4">
                                        <span class="input-group-btn" >
                                            <label ><input type="checkbox" name="chk_bom" value="chk_bom"/> SPEC SHEET NO</label>
                                        </span>		
                                    </div>
                                    <div class="col-sm-8">
                                        <input name="BOM_NO" class="populate form-control pull-right" id="BOM_NO" />
                                    </div>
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


    <form method="POST" name="sample_save" action="techsheet.php"  enctype="multipart/form-data" >
        <input type="hidden" name="sql" value="sample_save_submit">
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
                <li>
                    <a><button class="btn-link"><span><i class="fa fa-save fa-2x text-center"></i></span> </button></a>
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
                                <STRONG> Sample Entry Form </STRONG>
                            </div>
                            <div class="padded panel-body">
                                SPEC SHEET :<input type="text" name="BOM_ID" class="input-mini" readonly required="required" id="BOM_ID" />

                                <div class="pull-right">		
                                    SEASON : 
                                    <select class="input-mini" name="season" id="season" required>
                                        <option></option>
                                        <option value="SS">SS</option>
                                        <option value="AW">AW</option>
                                    </select>
                                    <select class="input-mini" name="season_year" id="season_year" required>
                                        <option></option>
                                        <?php
                                        $i = date("y") - 5;
                                        $j = date("y") + 5;
                                        for ($i; $i < ($j); $i++) {
                                            echo '<option value="' . $i . '">' . $i . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="row">

                                    <div class="col-sm-12">
									
                                        <div class="thumbnail">
											<table>
												<tr>
													<td>
														<span class="label label-primary">GROUP</span>
													</td>
													<td>
														<select  name="group_no" class="input-medium" id="group_no">
															<option></option>
															<option value="GROUP 1" >GROUP 1</option>
															<option value="GROUP 2" >GROUP 2</option>
															<option value="GROUP 3" >GROUP 3</option>
														</select>		
													</td>
												</tr>
												
												<tr>
												<td><span class="label label-primary">CUSTOMER </span>

                                           </td>
										   <td>

                                                <SELECT  type="text"  class="input-large" id="cust_name" name="cust_name">
                                                    <option></option>	
                                                    <?php
                                                    $user_id = $_SESSION["SESS_MEMBER_ID"];

                                                    $sql = "SELECT * FROM tbl_customer Order by cust_name";

                                                    /*
                                                     * Query Modify
                                                     * by: Abid
                                                     * Date: 14/01/2016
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
												</td>
												</tr>
											</table>
										</div>
                                    </div>
                               

                                <div class="col-sm-12">
                                    <div class="thumbnail">
                                        <table>
                                            <tr>
                                                <td><span class="label label-primary">Sample Order No. </span></td>
                                                <td>
                                                    <input type="text" id="srf_no" name="sample_order_no" class="input-medium"/>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Order Type</span></td>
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
                                            </tr>
                                             <tr>
                                                <td><span class="label label-primary">Sample Level</span></td>
                                                <td>
                                                    <select type="text" name="sample_level" id="sample_level" class="input-medium">
                                                        <option value="Primary"> Primary </option>
                                                        <option value="Remake">Remake</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>	
                                                    <span class="label label-primary">No of Pair</span>
                                                </td>
                                                <td>
                                                    <input type="text" name="pair" class="input-medium" required="required"/>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span class="label label-primary">Size</span>
                                                </td>
                                                <td>
                                                    <input type="text" name="size" class="input-medium" required="required"/>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary">Sock Label</span></td>
                                                <td><input type="text" name="sock_label" class="input-medium" />
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Sock Design</span></td>
                                                <td><input type="text" name="sock_design" class="input-medium" /></td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary ">Request Date</span></td>
                                                <td><input type="text" class="input-medium datepicker" id="request_date" name="request_date" /></td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Delivery Date</span></td>
                                                <td><input type="text" class="input-medium datepicker" id="delivery_date" name="delivery_date" /></td>
                                            </tr>

                                        </table>
                                    </div>
                                </div>

                                <div class="col-sm-12 ">
                                    <div class="thumbnail">
                                        <table>
                                            <tr>
                                                <td><span class="label label-primary">AWB No</span></td>
                                                <td><input type="text" id="awb_no" class="input-medium" name="awb_no" /></td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Dispatch Date</span></td>
                                                <td><input type="text" class="input-medium datepicker" id="dispatch_date"  name="dispatch_date" /></td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary">AWB No 2(If any)</span></td>
                                                <td><input type="text" id="awb_no" class="input-medium" name="awb_no2" /></td>
                                            </tr>

                                            <tr>
                                                <td><span class="label label-primary">PD</span></td>
                                                <td>
                                                    <select name="pd" class="input-medium" >
                                                        <option value="APEX">APEX</option>
                                                        <option value="ILD">ILD</option>
                                                    </select>
                                                </td>

                                            <tr>
                                                <td><span class="label label-primary">Sample Status</span></td>	
                                                <td>
                                                    <select name="sample_status" class="input-medium">
                                                        <option value="Not Received" selected >Not Received</option>
                                                        <option value="Received">Received</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Approval</span></td>	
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
                                                <td><input type="text" class="input-medium date_picker" id="approved_date"  name="approved_date" /></td>
                                            </tr>

                                            <tr>
                                                <td> <span class="label label-primary">Agent Name</span></td>
                                                <td>
                                                    <input type="text" id="agent_responsible" name="agent_responsable" class="input-medium">
                                            </tr>

                                            <tr>
                                                <td> <span class="label label-warning">PD Serial No</span></td>
                                                <td>

                                                    <input type="text" name="pd_sl_no" class="input-medium" />
                                            </tr>

                                            <tr>
                                                <td> <span class="label label-warning">Atricle Order Type</span></td>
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
                                                        <option value=""></option>
                                                        <option value="Available">Available</option>
                                                        <option value="Not Available">Not Available</option>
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
                    <div class="col-sm-8"id="details">

                    </div><!---col-sm-4-->

                </div> <!--table-content-->
            </div><!--main-area-->
    </form>

    <script>

        $(document).ready(function () {


                                                            $("#srf_no").on("blur", function () {
                                                    var srf = $(this).val();
                                                    
                                                    $.ajax({url: "include/function_sample.php"
                                                        , data: {token: 'srf_check', sample_order_no: srf}
                                                        , success: function (data) {
                                                            if (data == 1) {
                                                                alert('Sampler Order No: ' + srf + ' already exists.');
                                                                $(this).focus();
                                                            }
                                                        }
                                                    });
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
                            alert(str2 + " found");

                            console.log("# is available");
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
					article_group_check(art);
					console.log(art);

                }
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

function sample_save_submit() {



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

        $cust_code = '';
        $cust_name = '';

        $cust_code = clean($_POST['cust_name']);

        if ($cust_code <> '') {

            $cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name"));
        }
        $apex_sales_part = '';
        $last = '';
        if (isset($_POST['hidden_article']))
            $apex_sales_part = clean($_POST['hidden_article']);

        $old_apex_aritcle = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "[old_apex_article]");

        if (isset($_POST['hidden_last']))
            $last = clean($_POST['hidden_last']);

        $pair = clean($_POST['pair']);
        if ($pair == '')
            $pair = 0;

        $size = clean($_POST['size']);
        if ($size == '')
            $size = 0;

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

        $str = "select MAX(pd_sl_no) as pd_sl_no
			  FROM 
			  (select isnull(pd_sl_no,0) as pd_sl_no, SUBSTRING(sample_order_no,1,2) as season,SUBSTRING(sample_order_no,3,2) as season_year
			  from [tbl_sample_order]
			  union all
			  select isnull(pd_sl_no,0) as pd_sl_no, season, season_year from tbl_sample_info) a
			  WHERE season='$season' and season_year=$season_year";

        $str = "select MAX(pd_sl_no) as pd_sl_no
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


        $sample_level=$_POST['sample_level'];
        $remarks_category=$_POST['remarks_category'];
        $remake_category=$_POST['remake_category'];
        $remake_reason=trim($_POST['remake_reason']);


        $user_name = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d');
        $update_date = date('Y-m-d H:i:s');
		
		$group_no=$_POST['group_no'];

        /* If material Change then create a bom  */

        $ref_no = '';
        $bom_status = '';
        $release_status = '';

        if ($_SESSION['SESS_AREA'] == 'PD') {
            $release_status = 'RELEASED';
        } else {
            $release_status = 'PLANNED';
        }

        if (isset($_POST['create_copy'])) {

            /* $BOM_NO= ReturnFieldValue("tbl_serial_manage", "", "BOM_ID");
              $BOM_NO++;

              odbc_exec($conn_db, "UPDATE tbl_serial_manage SET BOM_ID=$BOM_NO");
             */
            $bom_status = 'copied';
            $release_status = 'PLANNED';

            $ref_no = $BOM_no;
            $BOM_NO = $BOM_no . '#';
            $BOM_no = $BOM_NO;

            $element_sl = $_POST['element_sl'];
            $article = $_POST['hidden_article'];
            $last = $_POST['hidden_last'];
            $revision = $_POST['hidden_revision'];
            $alternate = $_POST['hidden_alternation'];
            $bom_group = $_POST['bom_group'];

            $entry_date = date('Y-m-d');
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

                $quantity = $_POST['quantity' . $sl];
                $rate = 0;
                $apex_part_code = '';
                //	echo '<br />'. $apex_part_code=ReturnFieldValue("tbl_mapped_material","[MATERIAL]='$material'","[OLD_PART_CODE]");

                $rate = 0;
                //	echo '<br />'. $rate=ReturnFieldValueIFS("ifsapp.INVENTORY_PART_CONFIG","PART_NO='$apex_part_code'", "LATEST_PURCHASE_PRICE"); // fetch rate from IFS

                if ($quantity == '') {
                    $quantity = 0;
                }
                $um = $_POST['um' . $sl];

                if (strlen($material) > 0) {

                    $value.=" ('$BOM_NO','$article','$last','$revision','$alternate','$bom_group',$sl,'$section','$code','$element','$material', 
				'$MATERIALDESC','$position', '$finish_type', '$stampa_code', '$um',$quantity,'$entry_date','$user_id',$rate, '$ref_no', '$sample_order_id','$material', 
				'$MATERIALDESC', '$um') ,";
                }
            }
            $value = rtrim($value, ",");

            $sql = "INSERT INTO [tbl_BOM_SAMPLE_TMP]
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
				   ,[CREATEDATE]
				   ,[user_id]
				   ,[RATE]
				   ,[REF_NO]
				   ,[sample_order_id]
				   ,[PART_NO_IFS]
			       ,[DESCRIPTION_IFS]
			       ,[UNIT_MEAS_IFS]
				   )
			 VALUES
					$value";

            odbc_exec($conn_db, $sql);


            $path = "bom_img_sample_tmp/";
            if (SeekRecord("tbl_bom_img_path_sample_tmp", " sample_order_id='$sample_order_id'") == False) {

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
                        list($txt, $ext) = explode(".", $file_name);
                        $ext = explode('.', basename($_FILES['shoe_img']['name']));
                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                        $target_path = $path . $file_new_name;

                        $file_path = odbc_result($rs_i, 'file_path');

                        copy($file_path, $target_path); // Copy File From Reference BOM

                        $value.="('$BOM_NO','$sample_order_id','$field_name','$file_new_name','$target_path','$entry_date','$user_id') ,";
                    } else {
                        $value.="('$BOM_NO','$sample_order_id','$field_name','','','$entry_date','$user_id') ,";
                    }
                } // End WHILE
                $value = rtrim($value, ",");
                $sql = " INSERT INTO [tbl_bom_img_path_sample_tmp]
					   ([bom_no]
					   ,[sample_order_id]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id])
					VALUES " . $value;
                odbc_exec($conn_db, $sql);
            } // create copy file end

            if (isset($_POST['chk_SHOE'])) { // if checkbox is check then change the image.
                $x_files = ReturnFieldValue("tbl_bom_img_path_sample_tmp", "[sample_order_id]='$sample_order_id'AND  [field_name]='SHOE'", "file_path");


                if (file_exists($x_files)) {
                    unlink($x_files); // remove existing file.
                }
                if (isset($_FILES['shoe_img'])) {
                    $name = $_FILES['shoe_img']['name'];
                    $target_path = '';
                    if (strlen($name) > 0) {
                        list($txt, $ext) = explode(".", $name);
                        $ext = explode('.', basename($_FILES['shoe_img']['name']));
                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                        $target_path = $path . $file_new_name;
                        if (move_uploaded_file($_FILES['shoe_img']['tmp_name'], $target_path)) {

                            image_format_convert($target_path);

                            $Query = "  UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE  [sample_order_id]='$sample_order_id'
						AND  [field_name]='SHOE'";
                        }
                    }
                } else {
                    $Query = "  UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='SHOE'";
                }
                odbc_exec($conn_db, $Query);
            }

            /* shoe_img end */
            /* lebel_img */
            if (isset($_POST['chk_LABEL'])) { // if checkbox is check then change the image.
                $x_files = ReturnFieldValue("tbl_bom_img_path_sample_tmp", "[sample_order_id]='$sample_order_id' AND  [field_name]='label'", "file_path");


                if (file_exists($x_files)) {
                    unlink($x_files); // remove existing file.
                }

                if (isset($_FILES['label_img']) && strlen($_FILES['label_img']['name']) > 0) {
                    $name = $_FILES['label_img']['name'];
                    $target_path = '';
                    if (strlen($name) > 0) {
                        list($txt, $ext) = explode(".", $name);
                        $ext = explode('.', basename($_FILES['label_img']['name']));
                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                        $target_path = $path . $file_new_name;
                        if (move_uploaded_file($_FILES['label_img']['tmp_name'], $target_path)) {

                            image_format_convert($target_path);

                            $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
						   SET   [file_name]='$file_new_name'
								,[file_path]='$target_path'
						   WHERE [sample_order_id]='$sample_order_id'
							AND  [field_name]='label'";
                        }
                    }
                } else {
                    $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='label'";
                }
                odbc_exec($conn_db, $Query);
            }
            /* lebel_img end */
            /* socks_img */

            if (isset($_POST['chk_SOCKS'])) { // if checkbox is check then change the image.
                $x_files = ReturnFieldValue("tbl_bom_img_path_sample_tmp", "[sample_order_id]='$sample_order_id'AND  [field_name]='SOCKS'", "file_path");

                if (file_exists($x_files)) {
                    unlink($x_files); // remove existing file.
                }

                if (isset($_FILES['socks_img']) && strlen($_FILES['socks_img']['name']) > 0) {
                    $name = $_FILES['socks_img']['name'];
                    $target_path = '';
                    if (strlen($name) > 0) {
                        list($txt, $ext) = explode(".", $name);
                        $ext = explode('.', basename($_FILES['socks_img']['name']));
                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                        $target_path = $path . $file_new_name;
                        if (move_uploaded_file($_FILES['socks_img']['tmp_name'], $target_path)) {

                            image_format_convert($target_path);


                            $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE[sample_order_id]='$sample_order_id'
						AND  [field_name]='SOCKS'";
                        }
                    } else {
                        $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE[sample_order_id]='$sample_order_id'
						AND  [field_name]='SOCKS'";
                    }
                }
                odbc_exec($conn_db, $Query);
            }
            /* socks_img end */

            /* outsole_img */
            if (isset($_POST['chk_OUTSOLE'])) { // if checkbox is check then change the image.
                $x_files = ReturnFieldValue("tbl_bom_img_path_sample_tmp", "[sample_order_id]='$sample_order_id'AND  [field_name]='OUTSOLE'", "file_path");

                if (file_exists($x_files)) {
                    unlink($x_files); // remove existing file.
                }

                if (isset($_FILES['outsole_img']) && strlen($_FILES['outsole_img']['name']) > 0) {
                    $name = $_FILES['outsole_img']['name'];
                    $target_path = '';
                    if (strlen($name) > 0) {
                        list($txt, $ext) = explode(".", $name);
                        $ext = explode('.', basename($_FILES['outsole_img']['name']));
                        $file_new_name = uniqid($sample_order_id . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                        $target_path = $path . $file_new_name;
                        if (move_uploaded_file($_FILES['outsole_img']['tmp_name'], $target_path)) {

                            image_format_convert($target_path);

                            $Query = " UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE 
					   [sample_order_id]='$sample_order_id'
						AND  [field_name]='OUTSOLE'";
                        }
                    } else {
                        $Query = " UPDATE [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE 
					   [sample_order_id]='$sample_order_id'
						AND  [field_name]='OUTSOLE'";
                    }
                }
                odbc_exec($conn_db, $Query);
            }
            /* outsole_img end */
            /* Pictogram_img */

            if (isset($_POST['chk_PICTOGRAM'])) { // if checkbox is check then change the image.
                $x_files = ReturnFieldValue("tbl_bom_img_path_sample_tmp", "[sample_order_id]='$sample_order_id'AND  [field_name]='PICTOGRAM'", "file_path");

                if (file_exists($x_files)) {
                    unlink($x_files); // remove existing file.
                }

                if (isset($_FILES['pictogram_img']) && strlen($_FILES['pictogram_img']['name']) > 0) {
                    $name = $_FILES['pictogram_img']['name'];
                    $target_path = '';
                    if (strlen($name) > 0) {
                        list($txt, $ext) = explode(".", $name);
                        $ext = explode('.', basename($_FILES['pictogram_img']['name']));
                        $file_new_name = uniqid($sample_order_id . "_" . $BOM_NO . "_") . "_" . $txt . "." . $ext[count($ext) - 1];
                        $target_path = $path . $file_new_name;
                        if (move_uploaded_file($_FILES['pictogram_img']['tmp_name'], $target_path)) {

                            image_format_convert($target_path);


                            $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]='$file_new_name'
							,[file_path]='$target_path'
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='PICTOGRAM'";
                        }
                    }
                } else {
                    $Query = " UPDATE  [tbl_bom_img_path_sample_tmp]
					   SET   [file_name]=''
							,[file_path]=''
					   WHERE [sample_order_id]='$sample_order_id'
						AND  [field_name]='PICTOGRAM'";
                }
                odbc_exec($conn_db, $Query);
            }

            /* outsole_img end */
        } // create copy file end

        /* save data into sample_info table */

        $sql = "INSERT INTO [tbl_sample_info]
           ([sample_order_id],[sample_order_no],[sample_type],[cust_code],[cust_name]
		   ,[apex_sales_part],[old_apex_aritcle],[last],[group_no],[pre_group_no]
           ,[pair],[size],[sock_label]
           ,[sock_design],[request_date],[delivery_date]
           ,[awb_no],[dispatch_date]
           ,[awb_no2],[dispatch_date2]
           ,[awb_no3],[dispatch_date3]
           ,[pd],[sample_status]
           ,[approval],[approved_date],[agent_responsable],[pd_sl_no],[article_order_type]
		   ,[remarks],[remarks2],[remarks3]
		   ,[sample_cat],[sample_cat_status],[sample_cat_status_date]
           , [sample_level],[remarks_category],[remake_category],[remake_reason]
           
           ,[BOM_no],[valid],[user_name],[entry_date],[bom_status],[release_status] 
		   ,[season],[season_year], [bom_connect_date])
			VALUES
           ($sample_order_id,'$sample_order_no','$sample_type','$cust_code','$cust_name',
		   '$apex_sales_part','$old_apex_aritcle','$last','$group_no','$group_no',
		    $pair, '$size','$sock_label',
		   '$sock_design', '$request_date','$delivery_date','$awb_no','$dispatch_date',
           '$awb_no2','$dispatch_date2',
           '$awb_no3','$dispatch_date3',
		   '$pd','$sample_status',
		   '$approval','$approved_date', '$agent_responsable','$pd_sl_no','$article_order_type',
		   '$remarks','$remarks2','$remarks3',
		   '$sample_cat','$sample_cat_status','$sample_cat_status_date',
           '$sample_level','$remarks_category','$remake_category','$remake_reason',
           
           '$BOM_no',1,'$user_name','$entry_date','$bom_status','$release_status',
		   '$season', $season_year,'$entry_date')";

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

function sample_bom_print2($sample_order_id) {

    $title = getcwd() . '\\bom_img\\';

    $query = "SELECT *
	 FROM   AFLDB.dbo.tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no
	 WHERE tbl_sample_info.sample_order_id='$sample_order_id'
	 ORDER BY tbl_BOM.BOM_NO";

    $filename = 'sample_with_BOM';

    $daterange = "TS";
    crystalreport($filename, $query, $title, $daterange);
}

function sample_list_for_update() {
    ?>
    <div class="sidebar">
        <ul>
            <li><a></a></li>
            <span id="load"></span>
        </ul>
    </div><!---sidebar-->

    <div class="main-area">
        <div class="table-content">
            <div class="row-fluid">
                <div class="col-md-2">
                    <form method="POST" action="techsheet.php">
                        <input type="hidden" name="sql" value="sample_list_for_update_search_result">

                        <div class="widget">
                            <div class="widget-title">
                                Search Criteria
                            </div>
                            <div class="padded">

                                Sample Order <input type="radio" name="search_field" value="sample_order_id" checked>
                                ID <input type="radio" name="search_field" value="sample_order_no">No

                                <input type="text" class="form-control" name="field_value">
                            </div>
                            <div class="widget-title">
                                <button type="submit" class="btn btn-default">Search</button>
                            </div>
                        </div>
                    </form>
                </div>


                <?php
            }

            function sample_list_for_update_search_result() {
                //ECHO '<div id="sample_info_edit" style="display:none">';

                sample_list_for_update();
                ?>
                <div class="col-md-10">
                    <?php
                    include('admin/connection.php');

                    $user_id = $_SESSION['SESS_MEMBER_ID'];

                    $field = $_POST['search_field'];
                    $value = $_POST['field_value'];


                    $query = "SELECT distinct s.sample_order_id,s.season,s.season_year,s.sample_order_no,s.pd_sl_no"
                            . ", s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article FROM [tbl_sample_info] s LEFT OUTER JOIN  tbl_article_last a on s.apex_sales_part=a.apex_sales_part"
                            . " where s.bom_status<>'complete' and s.valid=1 AND s.$field='$value' ";

                    $rs = odbc_exec($conn_db, $query);
                    echo '<div class="widget">'
                    . '<div class="widget-title">SEARCH RESULT</div>';
                    echo '<div class="table-responsive padded">';
                    echo '<table class="table table-condensed table-datatable" id="datatable-1">
			<thead>
				<tr>
					<td>SAMPLE ID</td>
					<td>SEASON</td>
					<td>SAMPLE ORDER NO</td>
					<td>PD SERIAL NO</td>
					<td>BOM NO</td>
					<td>ARTICLE</td>
                                        <td>OLD ARTICLE</td>
					<td>LAST</td>
					<td>ACTION</td>
				</tr>
			</thead>
		  <tbdoy>
		  ';
                    while (odbc_fetch_row($rs)) {
                        echo '
			<tr>
				<td><a target="_blank" href="mmain.php?m=s_TS&id=' . odbc_result($rs, "sample_order_id") . '">' . odbc_result($rs, "sample_order_id") . '</a></td>
				<td>' . odbc_result($rs, "season") . odbc_result($rs, "season_year") . '</td>
				<td>' . odbc_result($rs, "sample_order_no") . '</td>
				<td>' . odbc_result($rs, "pd_sl_no") . '</td>
				<td>' . odbc_result($rs, "BOM_NO") . '</td>
				<td>' . odbc_result($rs, "apex_sales_part") . '</td>
                                <td>' . odbc_result($rs, "old_apex_article") . '</td>
                                    
				<td>' . odbc_result($rs, "last") . '</td>
				<td>';
                        ?>
                        <form method="POST" name="sample_info_edit" action="techsheet.php">
                            <input type="hidden" name="sql" value="sample_info_edit"/>
                            <input type="hidden" name="sample_order_id" value="<?php echo odbc_result($rs, "sample_order_id"); ?>">
                            <input type="hidden" name="BOM_no" value="<?php echo odbc_result($rs, "BOM_NO"); ?>">
                            <button type="submit" class="btn btn-small"><i class="fa fa-edit"></i>Edit</button>
                        </form>
                        <form method="POST" name="sample_info_delete" action="techsheet.php"  onsubmit="return confirm('Are you sure you want to Delete sample order id <?php echo odbc_result($rs, "sample_order_id"); ?>?')">
                            <input type="hidden" name="sql" value="sample_info_delete"/>
                            <input type="hidden" name="sample_order_id" value="<?php echo odbc_result($rs, "sample_order_id"); ?>">
                            <input type="hidden" name="BOM_no" value="<?php echo odbc_result($rs, "BOM_NO"); ?>">
                            <button type="submit" class="btn btn-small btn-danger"><i class="fa fa-trash"></i>Delete</button>
                        </form>


                        </td>
                        </tr>
                        <?php
                    }
                    echo '</tbody>
		</table>';
                    echo '</div>
		</div>
	</div>
	';
                    ?>
                    <!--
                                <script>
                                    $(function () {
                                        $("#sample_info_edit").dialog({
                                            height: 'auto',
                                            width: 'auto',
                                            modal: true,
                                            title: "SAMPLE LIST FOR UPDATE",
                                            potition: "top"
                                        });
                                    });
                    
                    
                                </SCRIPT>-->
                    <?php

                }
                
                
                    function sample_info_delete() {
                        
                        include('admin/connection.php');
                        
                        $Return = odbc_autocommit($conn_db, FALSE);

                        if (isset($_POST['sample_order_id'])) {

                            $sample_order_id = $_POST['sample_order_id'];
                            odbc_exec($conn_db,"INSERT INTO tbl_sample_info_history ([sl]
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
                            
                            odbc_exec($conn_db,"DELETE FROM tbl_sample_info WHERE sample_order_id=$sample_order_id");
							
							odbc_exec($conn_db,"DELETE FROM tbl_released_sample_info WHERE sample_order_id=$sample_order_id");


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


                function sample_update_form() {
                    include('admin/connection.php');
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

                                            <div class="input-group">
                                                <div class="row-fluid">
                                                    <div class="col-sm-4">
                                                        <span class="input-group-btn" >
                                                            <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                                        </span>		
                                                    </div>
                                                    <div class="col-sm-5">
                                                        <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
 <?php
                                            include('admin/connection.php');

                                            $sql = "SELECT distinct b.apex_sales_part, a.old_apex_article FROM [tbl_bom_master] b LEFT OUTER JOIN tbl_article_last a ON b.apex_sales_part=a.apex_sales_part  order by apex_sales_part";

                                            $rs = odbc_exec($conn_db, $sql);
                                            if (!$rs) {
                                                exit("Error in SQL" . $rs);
                                            }

                                            while (odbc_fetch_row($rs)) {
                                                $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                
                                                $old_apex_article = odbc_result($rs, "old_apex_article");
                                                echo '<option value="' . $apex_sales_part . '">' . $apex_sales_part . ' ---'.$old_apex_article.'</option>';
                                            }
                                            ?>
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
                                                        <input type="text" name="last" class="populate form-control pull-right" id="last" />

                                                    </div>
                                                </div>					  
                                            </div>

                                            <div class="input-group">
                                                <div class="row-fluid">
                                                    <div class="col-sm-4">
                                                        <span class="input-group-btn" >
                                                            <label><input type="checkbox" name="chk_upper_leather" value="chk_upper_leather"/> UPPER</label>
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

                                            <div class="input-group">
                                                <div class="row-fluid">
                                                    <div class="col-sm-4">
                                                        <span class="input-group-btn" >
                                                            <label ><input type="checkbox" name="chk_bom" value="chk_bom"/> SPEC SHEET NO</label>
                                                        </span>		
                                                    </div>
                                                    <div class="col-sm-8">
                                                        <input name="BOM_NO" class="populate form-control pull-right" id="BOM_NO" />
                                                    </div>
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
			
			

            $BOM_no = odbc_result($rs, "BOM_no");
            $bom_status = odbc_result($rs, "bom_status");
            $release_status = odbc_result($rs, "release_status");
            $season = odbc_result($rs, "season");
            $season_year = odbc_result($rs, "season_year");
			
			$group_no=strtoupper(odbc_result($rs,"group_no"));
			$pre_group_no=odbc_result($rs,"pre_group_no");

              $sample_level=odbc_result($rs,"sample_level");
                $remarks_category=odbc_result($rs,"remarks_category");
                $remake_category=odbc_result($rs,"remake_category");
                $remake_reason=trim(odbc_result($rs,"remake_reason"));
           


        }
    }
    ?>

                    <form method="POST" name="sample_info_update_submit" action="techsheet.php"   enctype="multipart/form-data" >
                        <input type="hidden" name="sql" value="sample_info_update_submit">
                        <input type="hidden" name="action" value="Update">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                        <div class="sidebar">
                            <ul>				
                                <li>
                                    <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                </li>
                                <li>
                                    <a><span id="search_BOM"><i class="fa fa-search fa-2x text-center"></i></a></span>
                                </li>
                                <li>
                                    <a><button class="btn-link"><span><i class="fa fa-save fa-2x text-center"></i></span> </button></a>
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

                                                <STRONG> Sample Update Form </STRONG><input type="checkbox"  name="create_copy" > Copy</button>
                                                <span class="pull-right">
                                                    Sample :<?php echo $sample_order_id; ?>
                                                    <input type="hidden" name="sample_order_id" value="<?php echo $sample_order_id; ?>">
                                                </span>
                                                <input type="hidden" name="bom_status" value="<?php echo $bom_status; ?>">
                                                <input type="hidden" name="REF_NO" value="<?php echo $BOM_no; ?>">

                                            </div>
                                            <div class="padded panel-body">
                                                BOM :<input type="text" name="BOM_ID" class="input-mini" readonly required="required" id="BOM_ID" value="<?php echo $BOM_no; ?>" />
                                                <div class="pull-right">		
                                                    SEASON : 
                                                    <select class="input-mini" name="season" id="season" required>
                                                        <option <?php if ($season == '') echo "selected"; ?>></option>
                                                        <option value="SS" <?php if ($season == 'SS') echo "selected"; ?>>SS</option>
                                                        <option value="AW" <?php if ($season == 'AW') echo "selected"; ?>>AW</option>
                                                    </select>
                                                    <select class="input-mini" name="season_year" id="season_year" required>
                                                        <option <?php if ($season_year == '') echo "selected"; ?>></option>
														<?php
														$i = date("y") - 5;
														$j = date("y") + 5;
														for ($i; $i < ($j); $i++) {
															echo '<option value="' . $i . '"' . ($season_year == $i ? "selected" : "") . '>' . $i . '</option>';
														}
														?>
                                                    </select>
													<input type="hidden" name="pre_group_no" value="<?php echo $pre_group_no;?>">
                                                </div>
                                                <div class="row-fluid">

                                    <div class="col-sm-12">
									
                                        <div class="thumbnail">
											<table>
												<tr>
													<td>
													<span class="label label-primary">GROUP</span>
													</td>
													<td>
													
													<select  name="group_no" class="input-medium" id="group_no">
																		<option></option>
																		<option value="GROUP 1" <?php if ($group_no == 'GROUP 1') echo "Selected"; ?>>GROUP 1</option>
																		<option value="GROUP 2" <?php if ($group_no == 'GROUP 2') echo "Selected"; ?>>GROUP 2</option>
																		<option value="GROUP 3" <?php if ($group_no == 'GROUP 3') echo "Selected"; ?>>GROUP 3</option>
																	</select>
													</td>
												</tr>
												<tr>
													<td>
														<span class="label label-primary">CUSTOMER </span>
													</td>
													<td>
														<SELECT  type="text" class="input-large" id="cust_name" name="cust_name">
															<option <?php if ($cust_code == '') echo "selected"; ?>></option>	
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
												</tr>
											</table>
											</div>
										</div>

                                                <div class="row-fluid">

                                                    <div class="col-sm-12">
                                                        <div class="thumbnail">
                                                            <table>
                                                                <tr>
                                                                    <td><span class="label label-primary">Sample Order No. </span></td>
                                                                    <td>
                                                                        <input type="text" name="sample_order_no" class="input-medium" value="<?php echo $sample_order_no; ?>" />
                                                                    </td>
                                                                </tr>
                                                                 <tr>
                                                                <td><span class="label label-primary">Sample Level</span></td>
                                                                <td>
                                                                    <select type="text" name="sample_level" class="input-medium">
                                                                        <option value="Primary" <?php if ($sample_level == 'Primary') echo "Selected"; ?>> Primary </option>
                                                                        <option value="Remake" <?php if ($sample_level == 'Remake') echo "Selected"; ?>> Remake </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Order Type</span></td>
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
                                                                        <span class="label label-primary">No of Pair</span>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="pair" class="input-medium" required="required" value="<?php echo $pair; ?>"/>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <span class="label label-primary">Size</span>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" name="size" class="input-medium" required="required"  value="<?php echo $size; ?>"/>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="label label-primary">Sock Label</span></td>
                                                                    <td><input type="text" name="sock_label" class="input-medium"  value="<?php echo $sock_label; ?>" />
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Sock Design</span></td>
                                                                    <td><input type="text" name="sock_design" class="input-medium"  value="<?php echo $sock_design; ?>" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Request Date</span></td>
                                                                    <td><input type="text" class="input-medium datepicker" id="request_date" name="request_date"  value="<?php echo $request_date; ?>" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Delivery Date</span></td>
                                                                    <td><input type="text" class="input-medium datepicker" id="delivery_date" name="delivery_date"  value="<?php echo $delivery_date; ?>" /></td>
                                                                </tr>

                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 ">
                                                        <div class="thumbnail">
                                                            <table>
                                                                <tr>
                                                                    <td><span class="label label-primary">AWB No</span></td>
                                                                    <td><input type="text" id="awb_no" class="input-medium" name="awb_no"  value="<?php echo $awb_no; ?>" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Dispatch Date</span></td>
                                                                    <td><input type="text" class="input-medium date_picker" id="dispatch_date"  name="dispatch_date"  value="<?php echo $dispatch_date; ?>" /></td>
                                                                </tr>

                                                                <tr>
                                                                    <td><span class="label label-primary">AWB No 2</span></td>
                                                                    <td><input type="text" id="awb_no2" class="input-medium" name="awb_no2"  value="<?php echo $awb_no2; ?>" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Dispatch Date 2</span></td>
                                                                    <td><input type="text" class="input-medium date_picker" id="dispatch_date"  name="dispatch_date2"  value="<?php echo $dispatch_date2; ?>" /></td>
                                                                </tr>
<tr>
                                                                    <td><span class="label label-primary">AWB No 3</span></td>
                                                                    <td><input type="text" id="awb_no3" class="input-medium" name="awb_no3"  value="<?php echo $awb_no3; ?>" /></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Dispatch Date 3</span></td>
                                                                    <td><input type="text" class="input-medium date_picker" id="dispatch_date3"  name="dispatch_date3"  value="<?php echo $dispatch_date3; ?>" /></td>
                                                                </tr>


                                                                <tr>
                                                                    <td><span class="label label-primary">PD</span></td>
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
                                                                </tr>
                                                                <tr>
                                                                    <td><span class="label label-primary">Approval</span></td>	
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
                                                                    <td><input type="text" class="input-medium date_picker" id="approved_date"  name="approved_date" value="<?php echo $approved_date; ?>" /></td>
                                                                </tr>

                                                                <tr>
                                                                    <td> <span class="label label-primary">Agent Name</span></td>
                                                                    <td>
                                                                        <input type="text" id="agent_responsible" name="agent_responsable" class="input-medium"  value="<?php echo $agent_responsable; ?>" >
                                                                </tr>

                                                                <tr>
                                                                    <td> <span class="label label-warning">PD Serial No</span></td>
                                                                    <td>
                                                                        <input type="text" name="pd_sl_no" class="input-medium"  value="<?php echo $pd_sl_no; ?>" />
                                                                </tr>

                                                                <tr>
                                                                    <td> <span class="label label-warning">Article Order Type</span></td>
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
                                                                            <option value="" <?php if ($sample_cat_status == '') echo "selected"; ?> ></option>
                                                                            <option value="Available" <?php if ($sample_cat_status == 'Available') echo "selected"; ?>>Available</option>
                                                                            <option value="Not Available" <?php if ($sample_cat_status == 'Not Available') echo "selected"; ?>>Not Available</option>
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
                                                                <option <?php if($remarks_category=="") echo "Selected"?>></option>
                                                                <option value="Material" <?php if($remarks_category=="Material") echo "Selected"?>>Material</option>
                                                                <option value="Workmanship" <?php if($remarks_category=="Workmanship") echo "Selected"?>>Workmanship</option>
                                                                <option value="Technical" <?php if($remarks_category=="Technical") echo "Selected"?>>Technical</option>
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
                                                                <option <?php if($remake_category=="") echo "Selected"?>></option>
                                                                <option value="Material" <?php if($remake_category=="Material") echo "Selected"?>>Material</option>
                                                                <option value="Workmanship" <?php if($remake_category=="Workmanship") echo "Selected"?>>Workmanship</option>
                                                                <option value="Technical" <?php if($remake_category=="Technical") echo "Selected"?>>Technical</option>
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

    /* table select for change */
    $condition = '';
    if ($bom_status == 'copied') {
        $bom_table = 'tbl_BOM_SAMPLE_TMP';
        $image_table = 'tbl_bom_img_path_sample_tmp';
        echo '<input type="hidden" name="bom_status" value=' . $bom_status . '">';
        $condition = "and a.sample_order_id=$sample_order_id";
    } else {
        $bom_table = 'tbl_BOM';
        $image_table = 'tbl_bom_img_path';
        echo '<input type="hidden" name="bom_status" value="">';
    }

    $sql = "select top 1 a.* from
			$bom_table a
			WHERE a.BOM_NO='$bom_no'  $condition";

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
        $bom_group = odbc_result($rs, "bom_group");
    }
    ?>

                                        <div class="row-fluid">	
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
                                                                <strong>REVISION : </strong>
                                                                <input type="text" readonly id="hidden_revision" class="qty" name="hidden_revision" value="<?php echo $REVISION; ?>"/>
                                                                <strong>ALTERNATIVE :</strong>
                                                                <input type="text" readonly id="hidden_alternation" class="qty" name="hidden_alternation" value="<?php echo $ALTERNATIVENO; ?>"/>
                                                                <strong>BOM GROUP</strong>:
                                                                <input type="text" readonly id="bom_group" class="input-small" name="bom_group" value="<?php echo $bom_group; ?>"/>
                                                                <input type="hidden" name="BOM_NO" value="<?php echo $bom_no; ?>" >

                                                            </div>
                                                            <div class="col-sm-1 pull-right">

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="padded">
                                                        <span id="load"></span>

                                                        <div role="tabpanel">
                                                            <ul class="nav nav-tabs" role="tablist">

    <?php
    $sql = "SELECT * from tbl_element_section
								order by code";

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
                                                                    $sql2 = " SELECT AA.SL, AA.CODE, AA.SECTION, AA.ELEMENT, AA.ELEMENT_TYPE, AA.MATERIAL,  AA.MATERIALDESC,AA.STARTING_CODE, AA.QUANTITY, AA.UOM, AA.position, AA.finish_type, AA.stampa_code
														   FROM 
																(SELECT b.SL, b.CODE, b.SECTION , b.ELEMENT, b.ELEMENT_TYPE, a.MATERIAL , a.MATERIALDESC,b.STARTING_CODE, a.QUANTITY, a.UOM, a.position, a.finish_type, a.stampa_code 
																	FROM tbl_part_material  b   
																	LEFT OUTER JOIN $bom_table a 
																	ON b.code=a.ELEMENT_CODE AND a.ELEMENT_SECTION=b.section AND a.BOM_NO='$bom_no' $condition
																) AA 
														  WHERE AA.section ='$sec' ORDER BY AA.ELEMENT_TYPE DESC,  AA.CODE ASC";
//$rs2 = odbc_exec($conn_db, $sql);

                                                                    $rs = odbc_exec($conn_db, $sql2);

                                                                    //echo odbc_result_all($rs);

                                                                    if (!$rs) {
                                                                        exit("Error in SQL" . $rs);
                                                                    }
                                                                    $section_array = array();
                                                                    $total = odbc_num_rows($rs);
                                                                    ?>
                                                                        <div class="row-fluid section">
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
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
        <?php
        while (odbc_fetch_row($rs)) {

            $sl = "";
            $code = "";
            $element = "";
            $material = "";
            $MATERIALDESC = "";
            $STARTING_CODE = "";
            $um = "";
            $consumption = "";
            $element_type = "";
            $position = "";
            $finish_type = "";
            $stampa_code = "";

            $sl = odbc_result($rs, "SL");
            $code = odbc_result($rs, "CODE");
            $element = odbc_result($rs, "ELEMENT");
            $material = odbc_result($rs, "MATERIAL");
            $MATERIALDESC = odbc_result($rs, "MATERIALDESC");
            $STARTING_CODE = odbc_result($rs, "STARTING_CODE");
            $um = odbc_result($rs, "UOM");
            $consumption = round(odbc_result($rs, "QUANTITY"), 5);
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
                                                                                                <input type="text"  class="material form-control clr" id="material_<?php echo $sl; ?>" placeholder="Code" name="material<?php echo $sl; ?>" value="<?php echo $material; ?>" disabled="disabled"/>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="text" class=" MATERIALDESC form-control clr" id="MATERIALDESC_<?php echo $sl; ?>" placeholder="Description" name="MATERIALDESC<?php echo $sl; ?>"  value="<?php echo $MATERIALDESC; ?>"  disabled="disabled"/>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="text" class="form-control position clr" name="position<?php echo $sl; ?>"  id="position<?php echo $sl; ?>" value="<?php echo $position; ?>"  disabled="disabled"/>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="text" class="form-control finish_type clr" name="finish_type<?php echo $sl; ?>"  id="finish_type<?php echo $sl; ?>" value="<?php echo $finish_type; ?>"  disabled="disabled"/>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="text" class="form-control stampa_code clr" name="stampa_code<?php echo $sl; ?>"  id="stampa_code<?php echo $sl; ?>" value="<?php echo $stampa_code; ?>"  disabled="disabled"/>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="text" class="form-control input-mini clr" name="quantity<?php echo $sl; ?>"  id="quantity<?php echo $sl; ?>" value="<?php echo $consumption; ?>" onkeypress="return isNumberKey(event)"   disabled="disabled"/>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="text" class="form-control input-mini clr"  name="um<?php echo $sl; ?>"  id="um<?php echo $sl; ?>"  value="<?php echo $um; ?>"   disabled="disabled"/>
                                                                                            </td>
                                                                                        </tr> 
            <?php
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
    $cdn = "";
    if ($image_table == 'tbl_bom_img_path_sample_tmp') {

        $cdn = "AND sample_order_id='$sample_order_id' ";
    }
    $sql = " SELECT [bom_no]
					   ,[field_name]
					   ,[file_name]
					   ,[file_path]
					   ,[entry_date]
					   ,[user_id] FROM $image_table WHERE bom_no='$bom_no' $cdn order by sl";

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

                                                            </div><!---panel-->
                                                        </div><!---col-sm-4-->

                                                    </div> <!--table-content-->
                                                </div><!--main-area-->
                                                </form>

                                                <script>

                                                    $(document).ready(function () {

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
																article_group_check(art);
																console.log(art);


                                                            }
                                                        });
														
														
														 /* On radio button click get article and revision Start*/

          
			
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

                                                    });
                                                </script>

    <?php
}

function sample_info_update_submit() {


    include('admin/connection.php');

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;

    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $action = $_POST['action'];

    $Return = odbc_autocommit($conn_db, FALSE);

    $customer = array();
    if (isset($action) == true && $action == 'Update') {

        $sample_order_id = $_POST['sample_order_id'];

        $BOM_no = clean($_POST['BOM_ID']);
        $sample_order_no = clean($_POST['sample_order_no']);
        $sample_type = clean($_POST['sample_type']);


        $season = clean($_POST['season']);
        $season_year = clean($_POST['season_year']);

        $cust_code = '';
        $cust_name = '';

        $cust_code = clean($_POST['cust_name']);

        if ($cust_code <> '') {

            $cust_name = mb_strtoupper(ReturnFieldValue("tbl_customer", "cust_code='$cust_code'", "cust_name"));
        }


        $apex_sales_part = clean($_POST['hidden_article']);
        $old_apex_aritcle = ReturnFieldValue("tbl_article_last", "apex_sales_part='$apex_sales_part'", "[old_apex_article]");
        $last = clean($_POST['hidden_last']);

        $pair = clean($_POST['pair']);
        if ($pair == '')
            $pair = 0;

        $size = clean($_POST['size']);
        if ($size == '')
            $size = 0;

        $sock_label = clean($_POST['sock_label']);
        $sock_design = clean($_POST['sock_design']);
        $request_date = date("Y-m-d", strtotime(clean($_POST['request_date'])));
        $delivery_date = date("Y-m-d", strtotime(clean($_POST['delivery_date'])));
        $awb_no = clean($_POST['awb_no']);
        $awb_no2 = clean($_POST['awb_no2']);
        $dispatch_date = date("Y-m-d", strtotime(clean($_POST['dispatch_date'])));
        $pd = clean($_POST['pd']);
        $sample_status = clean($_POST['sample_status']);
        $approval = clean($_POST['approval']);
        $approved_date = date("Y-m-d", strtotime(clean($_POST['approved_date'])));

        $agent_responsable = clean($_POST['agent_responsable']);
        $pd_sl_no = clean($_POST['pd_sl_no']);
        $article_order_type = clean($_POST['article_order_type']);

        $remarks = clean($_POST['remarks']);
        $remarks2 = clean($_POST['remarks2']);
        $remarks3 = clean($_POST['remarks3']);

        $sample_cat = clean($_POST['sample_cat']);
        $sample_cat_status = clean($_POST['sample_cat_status']);
        $sample_cat_status_date = date("Y-m-d", strtotime(clean($_POST['sample_cat_status_date'])));

        $bom_status = $_POST['bom_status'];
		
		$group_no= $_POST['group_no'];
		$pre_group_no= $_POST['pre_group_no'];
		
		
        $gds_spec_receive_date=ReturnFieldValue("tbl_sample_info","sample_order_id=$sample_order_id","gds_spec_receive_date");
        $gds_rev_spec_receive_date=ReturnFieldValue("tbl_sample_info","sample_order_id=$sample_order_id","gds_rev_spec_receive_date");
       
		

                $sample_level=$_POST['sample_level'];
                $remarks_category=$_POST['remarks_category'];
                $remake_category=$_POST['remake_category'];
                $remake_reason=trim($_POST['remake_reason']);



        $user_name = $_SESSION["SESS_MEMBER_ID"];
        $entry_date = date('Y-m-d');
        $update_date = date('Y-m-d H:i:s');


        $BOM_NO = $BOM_no;



        if (isset($_POST['create_copy'])) {

            $release_status = 'PLANNED';

            $ref_no = $sample_order_id;



            $prev_order_id = 0;
            $prev_order_id = ReturnFieldValue("[tbl_serial_manage]", "", "sample_order_id");

            $sample_order_id = $prev_order_id + 1;
            odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET sample_order_id=$sample_order_id");


           $sql = "INSERT INTO [tbl_sample_info]
                                                                ([sample_order_id],[sample_order_no],[sample_type],[cust_code],[cust_name]
                                                                        ,[apex_sales_part],[old_apex_aritcle],[last],[group_no],[pre_group_no]
                                                                ,[pair],[size],[sock_label]
                                                                ,[sock_design],[request_date],[delivery_date],[awb_no],[awb_no2]
                                                                ,[pd],[dispatch_date],[sample_status]
                                                                ,[approval],[approved_date],[agent_responsable],[pd_sl_no],[article_order_type]
                                                                        ,[remarks],[remarks2],[remarks3]
                                                                        ,[sample_cat],[sample_cat_status],[sample_cat_status_date]
                                                                        ,[sample_level],[remarks_category],[remake_category],[remake_reason]
                                                                ,[BOM_no],[valid],[user_name],[entry_date],[bom_status],[release_status] 
                                                                        ,[season],[season_year],[gds_spec_receive_date],[gds_rev_spec_receive_date], [bom_connect_date])
                                                                             VALUES
                                                                ($sample_order_id,'$sample_order_no','$sample_type','$cust_code','$cust_name',
                                                                        '$apex_sales_part','$old_apex_aritcle','$last','$group_no','$pre_group_no',
                                                                         $pair, '$size','$sock_label',
                                                                        '$sock_design', '$request_date','$delivery_date','$awb_no','$awb_no2',
                                                                        '$pd','$dispatch_date','$sample_status',
                                                                        '$approval','$approved_date', '$agent_responsable','$pd_sl_no','$article_order_type',
                                                                        '$remarks','$remarks2','$remarks3',
                                                                        '$sample_cat','$sample_cat_status','$sample_cat_status_date',
                                                                        '$sample_level','$remarks_category','$remake_category','$remake_reason',
                                                                '$BOM_no',1,'$user_name','$entry_date','$bom_status','$release_status',
                                                                        '$season', $season_year,'$gds_spec_receive_date','$gds_rev_spec_receive_date','$entry_date'	)";

            odbc_exec($conn_db, $sql);
        } else {

            $sql = "UPDATE
                                                                [tbl_sample_info]
                                                        SET [sample_order_no]='$sample_order_no'
                                                                ,[sample_type]='$sample_type'					,[cust_code]='$cust_code'
                                                                ,[cust_name]='$cust_name'						,[apex_sales_part]='$apex_sales_part'
                                                                ,[old_apex_aritcle]='$old_apex_aritcle'			,[last]='$last'
																,[group_no]='$group_no'							,[pre_group_no]='$pre_group_no'
                                                                ,[pair]=$pair									,[size]='$size'
                                                                ,[sock_label]='$sock_label'        				,[sock_design]='$sock_design'
                                                                ,[request_date]='$request_date'					,[delivery_date]='$delivery_date'
                                                                ,[awb_no]='$awb_no'								,[awb_no2]='$awb_no2'
                                                        ,[pd]='$pd'										,[dispatch_date]='$dispatch_date'
                                                                ,[sample_status]='$sample_status'           	,[approval]='$approval'
                                                                ,[approved_date]='$approved_date'		   		,[agent_responsable]='$agent_responsable'
                                                                ,[pd_sl_no]='$pd_sl_no'		   					,[article_order_type]='$article_order_type'
                                                                ,[remarks]='$remarks'
                                                                ,[remarks2]='$remarks2'		   					,[remarks3]='$remarks3'
                                                                ,[sample_cat]='$sample_cat'						,[sample_cat_status]='$sample_cat_status'
                                                                ,[sample_cat_status_date]='$sample_cat_status_date',[BOM_no]='$BOM_NO'
                                                                ,[valid]=1										,[user_name]='$user_name'
                                                                ,[entry_date]='$entry_date'						,[bom_status]='$bom_status'
                                                                ,[season]='$season'								,[season_year]=$season_year
                                                                 ,sample_level='$sample_level',remarks_category='$remarks_category', remake_category='$remake_category', remake_reason='$remake_reason'
                                                                WHERE [sample_order_id]=$sample_order_id;
                                                                ";

            odbc_exec($conn_db, $sql);
        }


        if (!odbc_error()) {
            odbc_commit($conn_db);
            echo '<script language="javascript">	alert("sample ' . $sample_order_id . ' Update Successfully with BOM ' . $BOM_NO . '");	</script>';

            //	sample_bom_print($sample_order_id);
        } else {
            odbc_rollback($conn_db);
        }

        odbc_close($conn_db);
    }
}

function sample_release_to_pd() {
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    ?>



                                                <div id="sample_search_form_for_release" style="display:none">

                                                    <div class="row-fluid">

                                                        <div class="col-sm-12" style=" vertical-align: middle;">

                                                            <div class="widget">
                                                                <form id="sample_relase_search_submit">

                                                                    <input type="hidden" name="token" value="sample_relase_search_submit">

                                                                    <div class="padded">

                                                                        <div class="input-group">
                                                                            <div class="row-fluid">
                                                                                <div class="col-sm-4">
                                                                                    <span class="input-group-btn" >
                                                                                        <label ><input type="checkbox" name="chk_article" value="chk_article" checked/> ARTICLE</label>
                                                                                    </span>		
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <SELECT type="text" class="populate placeholder  form-control" required="required" id="apex_sales_part" name="apex_sales_part">
    <?php
    include('admin/connection.php');

    $sql = "SELECT distinct apex_sales_part FROM [tbl_bom] order by apex_sales_part";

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
                                                                            </div>					  
                                                                        </div>

                                                                        <div class="input-group">
                                                                            <div class="row-fluid">
                                                                                <div class="col-sm-4">
                                                                                    <span class="input-group-btn" >
                                                                                        <label ><input type="checkbox" name="chk_sample_season" value="chk_sample_season"/> SEASON</label>
                                                                                    </span>		
                                                                                </div>
                                                                                <div class="col-sm-4">
                                                                                    <select class="populate placeholder  form-control" name="season" required>
                                                                                        <option></option>
                                                                                        <option value="SS">SS</option>
                                                                                        <option value="AW">AW</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-sm-4">
                                                                                    <select class="populate placeholder  form-control" name="season_year" required>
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
                                                                            </div>					  
                                                                        </div>


                                                                        <div class="input-group">
                                                                            <div class="row-fluid">
                                                                                <div class="col-sm-4">
                                                                                    <span class="input-group-btn" >
                                                                                        <label ><input type="checkbox" name="chk_sample_order_id" value="chk_sample_order_id"/> SAMPLE ORDER ID</label>
                                                                                    </span>		
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <input name="sample_order_id" class="populate form-control pull-right" id="sample_order_id" />
                                                                                </div>
                                                                            </div>					  
                                                                        </div>

                                                                        <div class="input-group">
                                                                            <div class="row-fluid">
                                                                                <div class="col-sm-4">
                                                                                    <span class="input-group-btn" >
                                                                                        <label ><input type="checkbox" name="chk_sample_order_no" value="chk_sample_order_no"/> SAMPLE ORDER NO</label>
                                                                                    </span>		
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <input name="sample_order_no" class="populate form-control pull-right" id="sample_order_no" />
                                                                                </div>
                                                                            </div>					  
                                                                        </div>

                                                                        <div class="input-group">
                                                                            <div class="row-fluid">
                                                                                <div class="col-sm-4">
                                                                                    <span class="input-group-btn" >
                                                                                        <label ><input type="checkbox" name="chk_pd_sl_no" value="chk_pd_sl_no"/> PD SRRIAL NO</label>
                                                                                    </span>		
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <input name="pd_sl_no" class="populate form-control pull-right" id="pd_sl_no" />
                                                                                </div>
                                                                            </div>					  
                                                                        </div>

                                                                        <div class="input-group">
                                                                            <div class="row-fluid">
                                                                                <div class="col-sm-4">
                                                                                    <span class="input-group-btn" >
                                                                                        <label ><input type="checkbox" name="chk_sample_type" value="chk_sample_type"/> SAMPLE ORDER TYPE</label>
                                                                                    </span>		
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <select type="text" name="sample_type" class=" populate placeholder form-control">
                                                                                        <option value="Sales Sample"> Sales Sample </option>
                                                                                        <option value="Confirmation Sample"> Confirmation Sample </option>
                                                                                        <option value="Publicity Sample"> Publicity Sample </option>
                                                                                        <option value="Fair Sample">Fair Sample </option>
                                                                                        <option value="Fit Test Sample"> Fit Test Sample </option>
                                                                                        <option value="Lab Test Sample"> Lab Test Sample</option>
                                                                                        <option value="Development Sample"> Development Sample</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>					  
                                                                        </div>

                                                                    </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>
                                                </form>	


                                                <form method="post" action="techsheet.php">
                                                    <input type="hidden" name="sql" value="sample_release_to_pd_submit" />
                                                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                                                    <div class="sidebar">

                                                        <ul>				
                                                            <li>
                                                                <a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
                                                            </li>

                                                            <button type="submit" id="im_release" value="Save">
                                                                <li><a><img alt="" src="images/datatransfer.png" title="Release"></a></li>
                                                            </button>
                                                            <li>
                                                                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                                            </li>
                                                            <span id="load"></span>
                                                        </ul>

                                                    </div>


                                                    <div class="main-area">
                                                        <div class="content-table">

                                                            <div class="container-fluid">

                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <div class="panel panel-default">
                                                                            <div class="panel-heading">
                                                                                <STRONG>SELECT SAMPLE :  </STRONG>
    <?php
    require('admin/connection.php');

    $sql = "SELECT * FROM tbl_sample_info ";

    $rs = odbc_exec($conn_db, $sql);
    ECHO '
							<select name="sample_order_id" id="sample_order_id" placeholder="select one">
								<option ></option>	';
    while (odbc_fetch_row($rs)) {
        echo '<option value="' . odbc_result($rs, 'sample_order_id') . '">' . odbc_result($rs, 'sample_order_id') . '</option>';
    }
    ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-8"></div>
                                                                </div>

                                                                <div class="row-fluid" id="sample_details">
                                                                </div>
                                                            </div>
                                                        </div>

                                                </form>
                                                <div id="sample_search_result_window" display="none;" >
                                                    <div id="sample_search_result_data" class="table-responsive">
                                                    </div>
                                                </div>

                                                <script>
                                                    $(function () {


                                                        // $('#sample_search_form_for_release').dialog({

                                                        // 		width: 530,
                                                        // 		modal: true,
                                                        // 		title: "Search Sample for Release",
                                                        // 		buttons:
                                                        // 		{
                                                        // 			"Ok": function() {
                                                        // 				$( this ).dialog( "close" );

                                                        // 				var formData = $('#sample_relase_search_submit');
                                                        // 					$.ajax({
                                                        // 						url: "techsheet/ajax_sample_data.php",
                                                        // 						type: "POST",
                                                        // 						data: formData.serialize(),
                                                        // 						async: false,
                                                        // 						beforeSend: function(){
                                                        // 						$('#sample_search_result_window').dialog({
                                                        // 							modal:true,
                                                        // 							resize: "auto",
                                                        // 							width: "90%",
                                                        // 							position: 'top',
                                                        // 						title: "Select One from the list.."});

                                                        // 						/* $('.msg').fadeIn();
                                                        // 						$('.msg').html('<i class="fa fa-spinner fa-spin fa-2x"> </i> Searching....');
                                                        // 						 */
                                                        // 					},
                                                        // 					success: function(data){
                                                        // 						$('.msg').fadeOut();

                                                        // 						$("#sample_search_result_data").html(data);

                                                        // 						$('#sample_search_result_window').dialog({
                                                        // 							buttons:{
                                                        // 									"Ok": function(){
                                                        // 										if($('.rdo_alternate').is(':checked')){

                                                        // 										var sample_id= $('.rdo_alternate').val();
                                                        // 										$("#sample_order_id").val(sample_id);
                                                        // 										$.ajax({
                                                        // 											url:"techsheet/ajax_sample_readonly.php",
                                                        // 											type:"POST",
                                                        // 											data:{sample_order_id:sample_id},
                                                        // 											success: function(data){
                                                        // 												$('#sample_search_result_window').dialog( "close");
                                                        // 												$('#sample_details').html(data);
                                                        // 											}
                                                        // 										});

                                                        // 									}

                                                        // 								}
                                                        // 							}
                                                        // 						});



                                                        // 					},
                                                        // 					error: function(){
                                                        // 						$('.msg').html("data loading error");

                                                        // 			},Cancel: function() {

                                                        // 				$( this ).dialog( "close" );

                                                        // 			}
                                                        // 		});

                                                        // 		}
                                                        // 		}		
                                                        // });

                                                        $('body').on('change', '#sample_order_id', function () {
                                                            var sid = $(this).val();
                                                            $.ajax({
                                                                url: 'techsheet/ajax_sample_readonly.php',
                                                                type: 'POST',
                                                                data: {sample_order_id: sid},
                                                                beforeSend: function () {
                                                                    $('#sample_details').html('<span><i class="fa fa-spinner fa-spin fa-2x"></i>Loading....</span>');
                                                                },
                                                                success: function (result) {
                                                                    $('#sample_details').html(result);
                                                                }
                                                            });

                                                        });



                                                    });
                                                </script>

    <?php
}

function sample_release_to_pd_submit() {
//sample_release_to_pd();
    require('admin/connection.php');

    $sample_order_id = $_POST['sample_order_id'];

    $user_id = $_SESSION['SESS_MEMBER_ID'];

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;

    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $sql = "UPDATE tbl_sample_info 
		SET release_status='RELEASED' 
		WHERE sample_order_id=$sample_order_id";

    odbc_exec($conn_db, $sql);

    $query = "delete from [tbl_released_sample_info]
			WHERE sample_order_id=$sample_order_id";
    odbc_exec($conn_db, $query);

     $query = "INSERT INTO [tbl_released_sample_info] ( [sl]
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
			SELECT  [sl]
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



    if (!odbc_error()) {

        sample_release_email($sample_order_id);

        odbc_commit($conn_db);
        echo '<script language="javascript">	alert("sample ' . $sample_order_id . ' has been released Successfully.");	</script>';
    } else {
        odbc_rollback($conn_db);
    }

    odbc_close($conn_db);
}

function sample_release_email($order_id) {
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
  AND user_email is not null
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

    $to = $_SESSION['SESS_EMAIL'];
    $to_name = $_SESSION['SESS_NAME'];

    $im_status = ReturnFieldValue("tbl_sample_info", "sample_order_id=$order_id", "release_status");
    $sample_order_no = ReturnFieldValue("tbl_sample_info", "sample_order_id=$order_id", "sample_order_no");

    $bom_no = ReturnFieldValue("tbl_sample_info", "sample_order_id=$order_id", "BOM_NO");

    $change_no = 0;
    $table_data = '';

    $email_message = 'Dear PD Team,<br/><br/>
User ' . $to_name . ' just <strong>' . $im_status . '</strong> Sample order ID <strong>' . $order_id . '</strong>.<br/>';
    $email_message.='Where Sample Order No ' . $sample_order_no . ' and Bom no ' . $bom_no;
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

    $subject = 'SAMPLE ORDER ID ' . $order_id . ' ' . $im_status . ' BY ' . strtoupper($to_name);

//echo $email_message;

    /* Store email */

    $e_code = $_POST['user_from_id'];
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
  AND user_email is not null
  ";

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
   sendEmail( $to,$cc, $subject, $email_message);
}
?>

                                            <script>
                                                $(function () {

                                                    $(".datepicker").datepicker({dateFormat: 'yy-mm-dd'});
                                                    //var c = 0;
                                                    /*$('body').on('click', '#coll', function () {
                                                        if (c == 0) {
                                                            $('#sample_info').removeClass();
                                                            $('#sample_info').hide();

                                                            $('#details').removeClass("col-sm-8");
                                                            $('#details').addClass("col-sm-12");
                                                            $(this).html('<i class="fa fa-compress"></i>');
                                                            c = 1;
                                                        } else {
                                                            $('#sample_info').addClass("col-sm-4");
                                                            $('#sample_info').show();

                                                            $('#details').removeClass("col-sm-12");
                                                            $('#details').addClass("col-sm-8");
                                                            $(this).html('<i class="fa fa-expand"></i>');
                                                            c = 0;
                                                        }
                                                    });*/
                                                });
                                            </script>