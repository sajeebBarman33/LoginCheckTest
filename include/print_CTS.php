<?php
function CTS_search_form() {
?>

<div class="sidebar">

    <form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_details_search_result" id="" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
        <input type="hidden" name="sql" value="CTS_search_form_submit" />

        <ul>
            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>			
            <li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
            <li><div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div></li>
        </ul>

</div>

<div class="main-area">

    <div class="table-content">

        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span2" style="text-align:right;">
                    <div class="widget">
                        <div class="widget-title">
                            <h4>Search TS</h4>
                        </div>
                        <div class="padded">

                            SEASON 	<input class="chkbox" type="checkbox" name="dd" value="dd" > <br/>
                            CUSTOMER <input class="chkbox"  type="checkbox" name="kk" value="kk"  /> <br/>
                            LAST 	<input class="chkbox"  type="checkbox" name="ll" value="ll"  /> <br/>
                            ARTICLE	<input class="chkbox"  type="checkbox" name="nn" value="nn"  /> <br/>
                            CUST PO No. 	<input class="chkbox"  type="checkbox" name="jj" value="jj"  /> <br/>
                            ORDER ID	<input class="chkbox"  type="checkbox" name="mm" value="mm"  /> <br/>
                            SHOP ORDER NO. 	<input class="chkbox" type="checkbox" name="bb" value="bb"  /> <br/>

                            <!--
                            C. D. Date 	<input class="chkbox" type="checkbox" name="aa" value="aa" > <br/>
                            Planned Delivery Date 	<input class="chkbox" type="checkbox" name="cc" value="cc" > <br/>
                            IM Status 	<input class="chkbox"  type="checkbox" name="ff" value="ff"  /> <br/>
                            
                            Order Type 	<input class="chkbox"  type="checkbox" name="ii" value="ii"  /> <br/>
                            Order Status	<input class="chkbox"  type="checkbox" name="pp" value="pp"  /> <br/>
                            -->
                        </div>
                    </div>
                    <!--
                    <div class="widget">
                            <div class="widget-title">
                                    <h5>Search</h5>
                            </div>
            
                            <div class="padded">					
                                                    Search From 
                                                    <select name="field_name" id="field_name" class="input-medium">
                                                            <option value="order_id"> Order ID </option>
                                                            <option value="cust_code"> Customer Code </option>
                                                            <option value="cust_name"> Customer </option>
                                                            <option value="apex_sales_part">Apex Sales Part </option>
                                                            <option value="last">Last </option>
                                                            <option value="cust_po_no">Customer PO No </option>
                                                    </select>	
                                                    Like <input type="text" id="search" class="input-medium" name="search" />
            
                            </div>
            
                            
                    </div>
                    -->
                    <!--div span3-->

                </div>

                <div class="span10">
                    <div class="widget" id="search_option_im">
                        <div class="widget-title">

                            <div class="row-fluid">

                                <div class="span8">	
                                    <button type="submit" id="search_btn" name="om_search_option"> Search </button>
                                </div>

                            </div>

                        </div>

                        <div class="padded">
                            <div class="container-fluid">

                                <div class="row-fluid">



                                    <div class="span4"  id="bb"> 
                                        <div class="widget">

                                            <table>
                                                <tr><td ><span class="label">Shop Order No</span><br /></td></td></tr>
                                                <tr><td> <input type="text" class="" id="shop_order_no" name="shop_order_no" /></td></tr>
                                            </table>
                                        </div>
                                    </div>

                                    <!--
                                    <div class="span4" id="cc">
                                            <div class="widget">
                                            <span class="label">Planned Delivery Date</span>
                                            <table >
                                                    <tr><td >From</td><td> <input type="text" class="datepicker" id="pd_date_from" name="pd_date_from" readonly="readonly" required="required"/></td></tr>
                                                    <tr><td >To</td><td><input type="text" class="datepicker" id="pd_date_to" name="pd_date_to" readonly="readonly" required="required"/></td></tr>
                                            </table>
                                            </div>
                                    </div>
                                    
                                    -->

                                    <div class="span4" id="dd">
                                        <div class="widget">
                                            <div class="widget-title">
                                                <span class="label">SEASON</span>
                                            </div>
                                            <div class="padded">
                                                <SELECT name="season">
                                                    <?php
                                                    require("admin/connection.php");
                                                    $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                                                    $rs = odbc_exec($conn_db, $SQL);

                                                    while(odbc_fetch_row($rs)){
                                                    $season = odbc_result($rs, 'ord_season').odbc_result($rs, 'ord_season_year');
                                                    echo '<option value="'.$season.'">'.$season.'</option>';
                                                    }
                                                    ?>
                                                </SELECT>
                                            </div>

                                        </div>
                                    </div>



                                    <div class="span4" id="jj">
                                        <div class="widget">
                                            <table>

                                                <tr><td ><span class="label">Customer PO No</span><br /></td></td></tr>
                                                <tr><td> <input type="text" class="" id="cust_po_no" name="cust_po_no" /></td></tr>	
                                            </table>
                                        </div>
                                    </div>

                                    <div class="span4" id="kk">
                                        <div class="widget">
                                            <table>

                                                <tr><td ><span class="label">Customer </span><br /></td></tr>
                                                <tr><td>
                                                        <select name="cust_code">
                                                            <?php
                                                            $sql = "select * from tbl_customer order by cust_name";
                                                            $rs = odbc_exec($conn_db, $sql);

                                                            while(odbc_fetch_row($rs)){
                                                            echo '
														<option value="'.odbc_result($rs, 'cust_code').'">'.odbc_result($rs, "cust_name").'</option>
													';
                                                            }
                                                            ?>
                                                        </select>

                                            </table>
                                        </div>
                                    </div>


                                    <div class="span4" id="ll">
                                        <div class="widget">
                                            <table>

                                                <tr><td ><span class="label">Last </span><br /></td></tr>
                                                <tr><td> <input type="text" class="" id="last" name="last" /></td></tr>	

                                            </table>
                                        </div>
                                    </div>


                                    <div class="span4" id="mm">
                                        <div class="widget">
                                            <table>

                                                <tr><td ><span class="label">Order ID </span><br /></td></tr>
                                                <tr><td> <input type="text" class="" id="order_id" name="order_id" /></td></tr>	

                                            </table>
                                        </div>
                                    </div>


                                    <div class="span4" id="nn">
                                        <div class="widget">
                                            <table>

                                                <tr><td ><span class="label">Apex Sales Part </span><br /></td></tr>
                                                <tr><td>

                                                        <SELECT type="text" style="width:100%" id="apex_sales_part" name="apex_sales_part"><option></option>


                                                            <?php
                                                            include('admin/connection.php');

                                                            $sql = "SELECT * FROM tbl_article_last order by apex_sales_part";

                                                            $rs = odbc_exec($conn_db, $sql);
                                                            if(!$rs)
                                                            {exit("Error in SQL".$rs);
                                                            }

                                                            while (odbc_fetch_row($rs))
                                                            {
                                                            $id = odbc_result($rs, "id");
                                                            $apex_sales_part = odbc_result($rs, "apex_sales_part");
                                                            $apex_sales_part = mb_strtoupper($apex_sales_part);

                                                            echo '<option value="'.$apex_sales_part.'">'.$apex_sales_part.'</option>';

                                                            }
                                                            ?>
                                                        </select>




                                                        <!--
                                                                                                                                <input type="text" class="" id="apex_sales_part" name="apex_sales_part" />
                                                        -->								
                                                    </td></tr>	

                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div id="search_result" class="search_result">
                                </div>


                            </div>					
                        </div>
                    </div>


                    <div>
                        </form>	



                        <script>

                            $(function () {

                                function hide_opt() {
                                    $("#aa").hide();
                                    $("#bb").hide();
                                    $("#cc").hide();
                                    $("#dd").hide();
                                    $("#ee").hide();
                                    $("#ff").hide();
                                    $("#gg").hide();
                                    $("#hh").hide();
                                    $("#ii").hide();
                                    $("#jj").hide();
                                    $("#kk").hide();
                                    $("#ll").hide();
                                    $("#mm").hide();
                                    $("#nn").hide();

                                }
                                hide_opt();

                                $("#search").focus(function () {
                                    $("#search_option_im").fadeIn(100);
                                });

                                $("#search_option_im").hide();

                                $("input[class='chkbox']").change(function () {
                                    console.log("changed");
                                    $("#search_option_im").fadeIn(200);
                                    //  $("#a").fadeIn();
                                    hide_opt();

                                    if ($("input[name='aa']:checked").val() == 'aa')
                                        $("#aa").fadeIn(200);

                                    if ($("input[name='bb']:checked").val() == 'bb')
                                        $("#bb").fadeIn("first");

                                    if ($("input[name='cc']:checked").val() == 'cc')
                                        $("#cc").fadeIn("first");

                                    if ($("input[name='dd']:checked").val() == 'dd')
                                        $("#dd").fadeIn("first");

                                    if ($("input[name='ee']:checked").val() == 'ee')
                                        $("#ee").fadeIn("first");

                                    if ($("input[name='ff']:checked").val() == 'ff')
                                        $("#ff").fadeIn("slow");

                                    if ($("input[name='gg']:checked").val() == 'gg')
                                        $("#gg").fadeIn("slow");

                                    if ($("input[name='hh']:checked").val() == 'hh')
                                        $("#hh").fadeIn("slow");

                                    if ($("input[name='ii']:checked").val() == 'ii')
                                        $("#ii").fadeIn("slow");

                                    if ($("input[name='jj']:checked").val() == 'jj')
                                        $("#jj").fadeIn("slow");

                                    if ($("input[name='kk']:checked").val() == 'kk')
                                        $("#kk").fadeIn("slow");

                                    if ($("input[name='ll']:checked").val() == 'll')
                                        $("#ll").fadeIn("slow");

                                    if ($("input[name='mm']:checked").val() == 'mm')
                                        $("#mm").fadeIn("slow");

                                    if ($("input[name='nn']:checked").val() == 'nn')
                                        $("#nn").fadeIn("slow");


                                });



                                $('#order_id').on("change", function () {
                                    var q = $(this).val();
                                    var user_id = "<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
                                    $('#result').fadeOut('first');
                                    $.get("im_order_for_om.php?order_id=" + q + "&user_id=" + user_id, function (data) {
                                        if (q) {

                                            $(".results").html(data);
                                            $('#result').fadeIn('first');
                                        } else {

                                            $(".results").html("");

                                        }
                                    });
                                });




                                $('#cd_date_from').datepicker({
                                    format: 'yyyy-mm-dd'
                                }).on('changeDate', function (ev) {
                                    $('#cd_date_from')[0].focus();
                                    $(this).datepicker("hide");
                                });


                                $('#cd_date_to').datepicker({
                                    format: 'yyyy-mm-dd'
                                }).on('changeDate', function (ev) {
                                    $('#cd_date_to')[0].focus();
                                    $(this).datepicker("hide");
                                });


                                $('#pd_date_from').datepicker({
                                    format: 'yyyy-mm-dd'
                                }).on('changeDate', function (ev) {
                                    $('#pd_date_from')[0].focus();
                                    $(this).datepicker("hide");

                                });

                                $('#pd_date_to').datepicker({
                                    format: 'yyyy-mm-dd'
                                }).on('changeDate', function (ev) {
                                    $('#pd_date_to')[0].focus();
                                    $(this).datepicker("hide");

                                });





                            });

                        </script>


                        <?php
                        }

                        function CTS_search_form_submit(){


                        include('admin/connection.php');



                        $user_id = $_SESSION['SESS_MEMBER_ID'];

                        /* 		if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
                          $sql="SELECT *  FROM [tbl_order] a INNER JOIN tbl_customer b ON a.cust_code=b.cust_code";
                          }else{
                          $sql="SELECT *  FROM [tbl_order] a INNER JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE b.im_responsable='$user_id' ";
                          }
                         */

                        $sql = "SELECT *  FROM [tbl_released_order_om] tbl_released_order_om where tbl_released_order_om.order_status=1 ";


                        $condition = "";


                        if(isset($_POST['aa'])){
                        $cd_date_from = "";
                        $cd_date_to = "";
                        $cd_date_from = $_POST['cd_date_from'];

                        $cd_date_to = $_POST['cd_date_to'];
                        $condition.=" and tbl_released_order_om.cd_date between '$cd_date_from' and '$cd_date_to'";
                        }

                        if(isset($_POST['bb'])){
                        $shop_order_no = $_POST['shop_order_no'];
                        $condition.=" and tbl_released_order_om.shop_order_no in('$shop_order_no')";

                        }



                        if(isset($_POST['cc'])){
                        $pd_date_from = "";
                        $pd_date_to = "";
                        $pd_date_from = $_POST['pd_date_from'];
                        $pd_date_to = $_POST['pd_date_to'];
                        $condition.=" and tbl_released_order_om.pd_date between '$pd_date_from' and '$pd_date_to'";


                        }

                        if(isset($_POST['dd'])){
                        $season = $_POST['season'];
                        $condition.=" and (tbl_released_order_om.ord_season+CONVERT(varchar,tbl_released_order_om.ord_season_year))='$season'";

                        }


                        if(isset($_POST['ee'])){
                        $technical_sheet_status = $_POST['technical_sheet_status'];
                        $condition.=" and tbl_released_order_om.technical_sheet_status='$technical_sheet_status'";

                        }

                        if(isset($_POST['ff'])){
                        $im_status = $_POST['im_status'];
                        $condition.=" and tbl_released_order_om.im_status='$im_status'";

                        }

                        if(isset($_POST['gg'])){
                        $packing_status = $_POST['packing_status'];
                        $condition.=" and tbl_released_order_om.packing_status='$packing_status'";

                        }

                        if(isset($_POST['hh'])){
                        $cutting_knife = $_POST['cutting_knife'];
                        $condition.=" and tbl_released_order_om.cutting_knife='$cutting_knife'";

                        }

                        if(isset($_POST['ii'])){
                        $order_type = $_POST['order_type'];
                        $condition.=" and tbl_released_order_om.order_type='$order_type'";

                        }

                        if(isset($_POST['jj'])){
                        $cust_po_no = $_POST['cust_po_no'];
                        $condition.=" and tbl_released_order_om.cust_po_no in('$cust_po_no')";

                        }

                        if(isset($_POST['kk'])){
                        $cust_code = $_POST['cust_code'];
                        $condition.=" and tbl_released_order_om.cust_code='$cust_code'";

                        }

                        if(isset($_POST['ll'])){
                        $last = $_POST['last'];
                        $condition.=" and tbl_released_order_om.last='$last'";

                        }

                        if(isset($_POST['mm'])){
                        $order_id = $_POST['order_id'];
                        $condition.=" and tbl_released_order_om.order_id in($order_id)";

                        }

                        if(isset($_POST['nn'])){

                        $apex_sales_part = $_POST['apex_sales_part'];
                        $condition.=" and tbl_released_order_om.[apex_sales_part]='$apex_sales_part'";

                        }

                        $sql.=$condition;


                        $table_name = "IM_Search_Result";

                        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY'] = $sql;

                        $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME'] = 'OM SEARCH RESULT';

                        $c = 0;

                        $rs = odbc_exec($conn_db, $sql);
                        if(!$rs)
                        {exit("Error in SQL".$rs);
                        }

                        $count = odbc_num_rows($rs);
                        if($count<1)
                        {
                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result found.</div>';
                        }
                        else{
                        echo '
			<div class="container-fluid">
				<div class="row-fluid">				
					<div class="span12">
						<div class="widget">
							<div class="widget-title">
							';
                        ?>
                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                        <!--
                        <a href="#" ><img alt="" src="images/excel.png" title="Export ot Excel" onclick="tableToExcel('<?php echo $table_name; ?>', '<?php echo $table_name; ?>')"></a>
                        -->

                        <?php
                        echo '
							 <i> No. of Record/s '.$count /* substr($condition, 4) */.'</i>
			
							</div>
					
							<div class="padded">';

                        include('admin/connection.php');

                        $rs = odbc_exec($conn_db, $sql);
                        if(!$rs)
                        {exit("Error in SQL".$rs);
                        }

                        $count = odbc_num_rows($rs);
                        echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';

                        echo "<table class='table table-condensed table-heading table-datatable' id='datatable-1'>";
                        echo "<thead><tr><th>Order ID</th>";
                        echo "<th>Cust Code</th>";
                        echo "<th>Cust. Name</th>";
                        echo "<th>Apex Artical</th>";
                        echo "<th>Last</th>";
                        echo "<th>Customer Item</th>";
                        echo "<th>Customer Po.No</th>";
                        echo "<th>Shop Order No</th>";
                        echo "<th width='70px'>Action</th></tr></thead><tbody>";

                        while (odbc_fetch_array($rs)){

                        $sl = odbc_result($rs, "sl");
                        $order_id = odbc_result($rs, "order_id");
                        $cust_code = odbc_result($rs, "cust_code");
                        $cust_name = odbc_result($rs, "cust_name");
                        $cust_po_no = odbc_result($rs, "cust_po_no");
                        $po_ref_no = odbc_result($rs, "po_ref_no");
                        $order_receive_date = odbc_result($rs, "order_receive_date");
                        $cd_date = odbc_result($rs, "cd_date");
                        $pd_date = odbc_result($rs, "pd_date");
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
                        $sample_order_no = trim(odbc_result($rs, "sample_order_no"));
                        $update_status = odbc_result($rs, "update_status");

                        echo "<tr><td>".$order_id."</td>";
                        echo "<td>".$cust_code."</td>";
                        echo "<td>".$cust_name."</td>";
                        echo "<td>".$apex_sales_part."</td>";
                        echo "<td>".$last."</td>";
                        echo "<td>".$cust_item_no."</td>";
                        echo "<td>".$cust_po_no."</td>";
                        echo "<td>".$shop_order_no."</td>";

                        echo "<td>";
                        //ECHO $sample_order_no;
                        if(SeekRecord("tbl_sample_info", " (BOM_NO!='' OR BOM_NO IS not NULL) AND sample_order_no='$sample_order_no' ")==true){
                        $c++;
                        echo "<a href='home_ib.php?CTS_print=print&order=".$order_id."' class='btn btn-mini' target='__blank' ><i class='fa fa-print'></i></a>";
                       // echo "<a href='home_ib.php?m=CTS_IFS_CODE_print&order=".$order_id."' class='btn btn-info' target='__blank' ><i class='fa fa-print'></i></a>";

                        }else{
                        echo "N/A";
                        }

                        echo "</td></tr>";

                        }

                        echo "</tbody></table>";

                        echo '
							</div>
						</div>
					</div>
				</div>
			</div>';


                        /*
                          if($c>0){

                          $query=" SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no
                          FROM   (AFLDB.dbo.tbl_released_order_om tbl_released_order_om INNER JOIN (AFLDB.dbo.tbl_BOM tbl_BOM INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN AFLDB.dbo.tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
                          WHERE tbl_released_order_om.order_status=1  $condition
                          ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";

                          $title = getcwd().'\\bom_img\\';

                          $filename='CTS';
                          $daterange='COMMERCIAL TECHNICAL SHEET';

                          crystalreport($filename,$query,$title,$daterange);



                          } */
                        }
                        }

                        function CTS_print($order_id) {

                        include('admin/connection.php');

//                        $sql = " SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no
// FROM   (tbl_released_order_om tbl_released_order_om INNER JOIN (tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
// WHERE order_id=$order_id
// ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";
                        /* $sql=" SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note
                            FROM   {oj (tbl_released_order_om tbl_released_order_om INNER JOIN ((tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no and tbl_sample_info.valid=1) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO}
                           WHERE order_id=$order_id
                            ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO"; */

							 
                       /* $sql=" SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_released_order_om.remarks, tbl_released_order_om.wrapping_paper, tbl_released_order_om.shoe_filler, tbl_bom_master.revision_remarks, tbl_released_order_om.order_type, tbl_customer.sample_cat
                            FROM   {oj ((tbl_released_order_om tbl_released_order_om INNER JOIN ((tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_customer tbl_customer ON tbl_released_order_om.cust_code=tbl_customer.cust_code) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO}
                            WHERE order_id=$order_id                           
                            ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";*/

                            $sql="SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_released_order_om.remarks, tbl_released_order_om.wrapping_paper, tbl_released_order_om.shoe_filler, tbl_bom_master.revision_remarks, tbl_released_order_om.order_type, tbl_customer.sample_cat,
                            tbl_bom_master_filler.filler_knife,tbl_bom_master_filler.filler_mold,tbl_bom_master_filler.size_range
                            FROM   {oj ((tbl_released_order_om tbl_released_order_om INNER JOIN 
                            ((tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) 
                            INNER JOIN tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no)
                            ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) 
                            INNER JOIN tbl_customer tbl_customer ON tbl_released_order_om.cust_code=tbl_customer.cust_code) 
                            LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
                            LEFT OUTER JOIN tbl_bom_master_filler tbl_bom_master_filler on tbl_bom_master_filler.bom_no=tbl_bom_master.BOM_NO
                            }
                            WHERE order_id = $order_id                           
                            ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";
                            




							
//                        if (SeekRecord("(tbl_released_order_om tbl_released_order_om INNER JOIN (tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO", "order_id=$order_id") == False) {
//                        $daterange = 'COMMERCIAL TECHNICAL SHEET [NON CONFIRMED]';
//                        } else {
//                        $daterange = 'COMMERCIAL TECHNICAL SHEET';
//                        }

                       /*  if (SeekRecord("tbl_released_order_om", "order_id=$order_id AND spec_status=2") == False) {
                        $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
                        } else {
                        $daterange = 'PRODUCTION TECHNICAL SHEET';
                        } */
						
						
                        $Table="tbl_released_order_om";
                        $Condition="order_id=$order_id";
                        $returnField="spec_status";
                        
                        $spec_status= ReturnFieldValue($Table, $Condition, $returnField);
                        $revision= ReturnFieldValue($Table, $Condition, "revision");
                        switch($spec_status){
							CASE "":
                                 $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
                            BREAK;
							CASE "0":
                                 $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
                            BREAK;
                            CASE "1":
                                 $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
                            BREAK;
                            CASE "2":
                                  $daterange = 'PRODUCTION TECHNICAL SHEET';
                            BREAK;
                            CASE "3":
                                 $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
                            BREAK;
                            CASE "4":
                                 $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
                            BREAK;
                            CASE "5":
                                $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
                            BREAK;
							CASE "7":
                                $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
                            BREAK;
							CASE "8":
                                $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
                            BREAK;
                            CASE "6":
                                 $daterange = 'PRODUCTION TECHNICAL SHEET [REV. '.$revision.']';
                            BREAK;
                                
                        }
                      

                        $title = getcwd();

                        $filename = 'CTS';
                        $shop_order_no = ReturnFieldValue("tbl_order", "order_id=$order_id", "shop_order_no");

                 
                        crystalreport($filename, $sql, $title, $daterange, $shop_order_no);
                        }

function test_CTS_print($order_id) { //mojjammal

include('admin/connection.php');

$sql="SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_released_order_om.remarks, tbl_released_order_om.wrapping_paper, tbl_released_order_om.shoe_filler, tbl_bom_master.revision_remarks, tbl_released_order_om.order_type, tbl_customer.sample_cat, tbl_released_order_om.pack_assort, tbl_sample_info.remarks
 FROM   {oj ((tbl_released_order_om tbl_released_order_om INNER JOIN ((tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_customer tbl_customer ON tbl_released_order_om.cust_code=tbl_customer.cust_code) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO}
WHERE order_id=$order_id                           
ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";

$Table="tbl_released_order_om";
$Condition="order_id=$order_id";
$returnField="spec_status";

$spec_status= ReturnFieldValue($Table, $Condition, $returnField);
$revision= ReturnFieldValue($Table, $Condition, "revision");
switch($spec_status){
	CASE "":
		 $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
	BREAK;
	CASE "0":
		 $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
	BREAK;
	CASE "1":
		 $daterange = 'NON CONFIRMED TECHNICAL SHEET ';
	BREAK;
	CASE "2":
		  $daterange = 'PRODUCTION TECHNICAL SHEET';
	BREAK;
	CASE "3":
		 $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
	BREAK;
	CASE "4":
		 $daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
	BREAK;
	CASE "5":
		$daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
	BREAK;
	CASE "7":
		$daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
	BREAK;
	CASE "8":
		$daterange = 'TECHNICAL SHEET [UNDER REVIEW]';
	BREAK;
	CASE "6":
		 $daterange = 'PRODUCTION TECHNICAL SHEET [REV. '.$revision.']';
	BREAK;
		
}


$title = getcwd();

$filename = 'test_CTS_print';
$shop_order_no = ReturnFieldValue("tbl_order", "order_id=$order_id", "shop_order_no");


crystalreport($filename, $sql, $title, $daterange, $shop_order_no);
}
                        /*
                          > This Function has been created for print Technical Sheet with IFS code.
                          > There are some logic in Crystal Report
                         * If the material is MDL Code and IFS code is not mapped 
                          OR
                          Material Code is mapped but not processed by PD
                          then it will be highlighted.
                         */

                        function CTS_IFS_CODE_print($order_id) {

                        include('admin/connection.php');

                        $sql = " SELECT tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no
                            FROM   (tbl_released_order_om tbl_released_order_om INNER JOIN (tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO
                            WHERE tbl_sample_info.valid=1 AND order_id=$order_id
                            ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";

                        if (SeekRecord("(tbl_released_order_om tbl_released_order_om INNER JOIN (tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO", "order_id=$order_id") == False) {
                        $daterange = 'COMMERCIAL TECHNICAL SHEET [NON CONFIRMED]';
                        } else {
                        $daterange = 'COMMERCIAL TECHNICAL SHEET';
                        }
                        $shop_order_no = ReturnFieldValue("tbl_order", "order_id=$order_id", "shop_order_no");
                        $title = getcwd();

                        $filename = 'CTS_ONLY_IFS_CODE';


                        crystalreport($filename, $sql, $title, $daterange, $shop_order_no);
                        }
                        ?>




                        <?php

                        //Testing Techsheet Print

                        function Testing_TS_print($sample_req_code) {

                        $sql="SELECT tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note, tbl_released_order_om.remarks, tbl_released_order_om.wrapping_paper, tbl_released_order_om.shoe_filler, tbl_bom_master.revision_remarks, tbl_released_order_om.order_type, tbl_released_order_om.pack_assort, tbl_sample_info.remarks, tbl_released_order_om.shoe_box_size, tbl_released_order_om.po_ref_no, tbl_released_order_om.prev_cust_claim, tbl_testing_sample.sample_req_code, tbl_bom_master.bom_no
 FROM   {oj ((((AFLDB.dbo.tbl_released_order_om tbl_released_order_om INNER JOIN AFLDB.dbo.tbl_test_request tbl_test_request ON tbl_released_order_om.order_id=tbl_test_request.order_id) INNER JOIN AFLDB.dbo.tbl_sample_info tbl_sample_info ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN AFLDB.dbo.tbl_testing_sample tbl_testing_sample ON (tbl_test_request.tr_id=tbl_testing_sample.tr_id) AND (tbl_test_request.order_id=tbl_testing_sample.order_id)) LEFT OUTER JOIN AFLDB.dbo.tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO) INNER JOIN AFLDB.dbo.tbl_bom_master tbl_bom_master ON tbl_sample_info.BOM_no=tbl_bom_master.bom_no}
                             WHERE tbl_testing_sample.sample_req_code='$sample_req_code'";
                                                    
                       
                      

                        $title = getcwd();

                        $filename = 'Test_TS';
                        $daterange="LAB TEST TECHNICAL SHEET";
                        
                 
                        crystalreport($filename, $sql, $title, $daterange, $sample_req_code,"show");
                        }


function bulk_CTS_print(){

    include('admin/connection.php');

    $q="SELECT  [order_id]  FROM [abid].[dbo].[bulk_ts_print] WHERE isnull(isPrinted,0)=0";

    $r=odbc_exec($conn_db, $q);
    $i=0;
    while (odbc_fetch_row($r)) {

        $order_id=odbc_result($r, "order_id");
        $x= "</br>".$i." # ".$order_id;
         bulk_CTS_print_proess($order_id);
         $i++;
        // sleep(1);

         odbc_exec($conn_db, "UPDATE [abid].[dbo].[bulk_ts_print] SET isPrinted=1 WHERE order_id=$order_id" );

         ?>
           
         <?php

    }

}


 function bulk_CTS_print_proess($order_id) {

                        include('admin/connection.php');

                        $sql=" SELECT  tbl_BOM.BOM_NO, tbl_technical_sheet.REMARKS, tbl_technical_sheet.TS_NO, tbl_released_order_om.SOCKS_LABEL, tbl_released_order_om.SHOE_BOX, tbl_released_order_om.HANG_TAG, tbl_released_order_om.LEAFLET, tbl_released_order_om.ANTIFURTO, tbl_released_order_om.cust_code, tbl_released_order_om.cust_name, tbl_released_order_om.ord_season, tbl_released_order_om.ord_season_year, tbl_released_order_om.order_id, tbl_released_order_om.shop_order_no, tbl_released_order_om.cust_item_no, tbl_released_order_om.cust_po_no, tbl_released_order_om.TS_REMARKS, tbl_released_order_om.HANG_TAG_2, tbl_released_order_om.PICTOGRAM_INFO, tbl_released_order_om.last, tbl_released_order_om.apex_sales_part, tbl_released_order_om.LOGO, tbl_bom_master.sock_knife_no, tbl_bom_master.note, tbl_sample_info.sample_order_no, tbl_sample_info.BOM_no, tbl_released_order_om.remarks, tbl_released_order_om.wrapping_paper, tbl_released_order_om.shoe_filler, tbl_bom_master.revision_remarks, tbl_released_order_om.order_type, tbl_customer.sample_cat
                            FROM   {oj ((tbl_released_order_om tbl_released_order_om INNER JOIN ((tbl_BOM tbl_BOM INNER JOIN tbl_sample_info tbl_sample_info ON tbl_BOM.BOM_NO=tbl_sample_info.BOM_no) INNER JOIN tbl_bom_master tbl_bom_master ON tbl_BOM.BOM_NO=tbl_bom_master.bom_no) ON tbl_released_order_om.sample_order_no=tbl_sample_info.sample_order_no) INNER JOIN tbl_customer tbl_customer ON tbl_released_order_om.cust_code=tbl_customer.cust_code) LEFT OUTER JOIN tbl_technical_sheet tbl_technical_sheet ON tbl_sample_info.sample_order_id=tbl_technical_sheet.REF_NO}
                            WHERE order_id in($order_id)
                            ORDER BY tbl_released_order_om.order_id, tbl_technical_sheet.TS_NO";

                            

                        $title = getcwd();

                        $filename = 'CTS_range';
                        $daterange="";
                        $shop_order_no = ReturnFieldValue("tbl_order","order_id=$order_id","shop_order_no");

                    
                        crystalreport($filename, $sql, $title, $daterange, $shop_order_no);
                        }
                        ?>


