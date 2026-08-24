
<?php

 if(isset($_GET['token']) && $_GET['token']=="order_status_details"){

    include('../admin/connection.php');
    include('../include/function_common.php');
    $fields="";
    $condition='';


$season=$_GET['season'];
$season_year=$_GET['season_year'];

   
if(isset($_GET['chk_order_id'])){
    $order_id=$_GET['order_id'];
    $condition.=" AND order_id in($order_id)";
}

   
if(isset($_GET['chk_season'])){
    $season=$_GET['season'];
    $season_year=$_GET['season_year'];
    $condition.=" AND ord_season='$season' AND ord_season_year=$season_year ";
}
if(isset($_GET['chk_shop_order_on'])){
        $shop_order_no=$_GET['shop_order_no'];
    $condition.=" AND shop_order_no in('$shop_order_no')";
    }
   
if(isset($_GET['chk_sample_order_id'])){
        $sample_order_id=$_GET['sample_order_id'];
    $condition.=" AND sample_order_id in($sample_order_id)";
    }
   
   
if(isset($_GET['chk_sample_order_no'])){
    $sample_order_no=$_GET['sample_order_no'];
    $condition.=" AND sample_order_no in('$sample_order_no')";
}
   

if($condition!=""){
    $condition=" WHERE ". ltrim($condition," AND");
}
    if(isset($_GET['bom_status'])){
        $fields.=" ,release_status as bom_status";
    }

	if(isset($_GET['spec_status'])){
			$fields.=" ,SpecSheetStatus";
		}

		if(isset($_GET['sample_approval'])){
			$fields.=" ,approval";
		}

    if(isset($_GET['major_material'])){
        $fields.=" ,upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5, socks, outsole_article";
    }


    if(isset($_GET['production_status'])){



    $SQL="SELECT  order_id, shop_order_no, sample_order_id, sample_order_no,bom_no, cust_name, apex_sales_part, last $fields FROM view_im_order_with_sample  $condition;";


$rs=odbc_exec($conn_db, $SQL);
                $shop_order_no='';
                
                            $i=0;
                            $j=0;
                            
                            $shop_order_no0='';
                            
                            while(odbc_fetch_row($rs)){
                            $s_o_n=odbc_result($rs,'SHOP_ORDER_NO');
                                if(!empty($s_o_n))
                                ${'shop_order_no'.$j}.="','".$s_o_n;
                                
                                if(($i%999)==0){
                                    $j++;
                                    ${'shop_order_no'.$j}='';
                                }
                                $i++;
                                
                            }
                            
                    $k=0;
                    $ifs_array=array();
                    
                    while($k<=$j){
                    
                    $shop_order_no= substr(${'shop_order_no'.$k},3);
                
                     $Query="
                                SELECT SO.ORDER_NO SHOP_ORDER_NO,
                                    SUM( CASE WHEN  SO.OPERATION_NO='101' THEN   SO.QUANTITY ELSE 0 END) Upper_cutting, 
                                    SUM( CASE WHEN  SO.OPERATION_NO='401' THEN   SO.QUANTITY ELSE 0 END) Upper_Sewing,
                                    SUM( CASE WHEN  SO.OPERATION_NO='402' THEN   SO.QUANTITY ELSE 0 END) Socks_Sewing,
                                    SUM( CASE WHEN  SO.OPERATION_NO='502' THEN   SO.QUANTITY ELSE 0 END) MOCCASIN_FORMING,
                                    SUM( CASE WHEN  SO.OPERATION_NO='601' THEN   SO.QUANTITY ELSE 0 END) Lasting
                                FROM ifsapp.SHP_ORD_OPERATION_SIZE_DTL SO
                                WHERE SO.ORDER_NO in ('$shop_order_no')
                                AND SO.OPERATION_NO IN('101','401','402','502','601')
                                GROUP BY SO.ORDER_NO
                            ";
                        $ts=odbc_exec($conn_ifs,$Query);
                        $k++;
                            
                            ${'ifs_array'.$k}=array();
                            ${'ifs_array'.$k}=fetch2DArray($ts);
                            
                            if(!empty(${'ifs_array'.$k})){
                            $ifs_array=array_merge($ifs_array, ${'ifs_array'.$k});
                            }

                        }
                        
                        $array2=$ifs_array;
                        
                        $blank=array('UPPER_CUTTING'=>''
                                        ,'UPPER_SEWING'=>''
                                        ,'SOCKS_SEWING'=>''
                                        ,'MOCCASIN_FORMING'=>''
                                        ,'LASTING'=>''
                                        );
                        
                    
                $rs2=odbc_exec($conn_db, $SQL);

                $array1=fetch2DArray($rs2);
                
                $shop='';
    
    $i=0;
    $final_array=array();
    
    foreach($array1 as $key => $value){
          $shop=$value['SHOP_ORDER_NO'];
          $i++;
          $nResults = filter_by_value($array2, 'SHOP_ORDER_NO', $shop);
         if(!empty($nResults)){
            foreach($nResults as $k=>$v){
                $final_array[]= array_merge($value, $v);
            }
         }else{
            $final_array[]= array_merge($value, $blank);    
         }
          
        
    }
    

$input= $final_array;


    }else{



    $sql="SELECT  order_id, shop_order_no, sample_order_id, sample_order_no,bom_no, cust_name, apex_sales_part, last $fields FROM view_im_order_with_sample  $condition;";

        $rs=odbc_exec($conn_db,$sql);
       
$input=fetch2DArray($rs);
}

if($_GET['align']=="normal"){


$output=$input;

}else{





$output=flip_row_col_array($input);

}


echo '<div class="table-responsive">';
echo build_table($output,' class="table table-bordered table-condensed table-datatable table-heading" id="datatable-1"',$_GET['align']);
echo '</div>'; 



    exit;
}


/**
 *  order summary Report
 */
function pd_order_summary_with_srf() {


    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    ?>
    <form method="POST" action="home.php" name="pd_order_summary_with_srf">
        <input type="hidden" name="sql" value="sql_pd_order_summary_with_srf">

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
                    <div style="padding:1px;" class="navbar">
                        <h4>Planned Delivery Date Range wise Order List with SRF info </h4>
                    </div>
                </div>

                <div class="container-fluid">
                    <div class="row-fluid">
                        <div class="span12">
                            <div class="widget">
                                <div class="widget-title">
                                    <h4>Select Date Range</h4>
                                </div>

                                <div class="padded">
                                    <table class="report">
                                        <tr>
                                            <td>Date From :</td>
                                            <td><input type="text" name="date_from" id="date_from" placeholder="yyyy-mm-dd" /></td>
                                        </tr>

                                        <tr>
                                            <td>Date To :</td>
                                            <td><input type="text" name="date_to" id="date_to" placeholder="yyyy-mm-dd"  /></td>
                                        </tr>

                                        <tr><td> CUSTOMER</td><td>
                                                <SELECT class="input-big" required="required" id="cust" name="cust_code" >
                                                    <option value="All">All</option> 
                                                    <?php
                                                    if ($_SESSION["SESS_PREVELIGE"] == "admin") {

                                                        $sql = "SELECT * FROM tbl_customer order by cust_code";
                                                    } else {
                                                        $sql = "SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_code";
                                                    }

                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }

                                                    while (odbc_fetch_row($rs)) {
                                                        $sl = odbc_result($rs, "sl");
                                                        $cust_code = odbc_result($rs, "cust_code");
                                                        $cust_name = odbc_result($rs, "cust_name");

                                                        echo '<option value="' . $cust_code . '">' . $cust_name . '</option>';
                                                    }
                                                    ?>

                                                </select></td></tr>

                                        <tr>							
                                            <td>
                                                <button type="submit"> Submit </button>
                                            </td>

                                        </tr>
                                    </table>

                                </div>
                            </div>
                        </div>				
                    </div>		
                    </form>
                    <?php
                }

                function pd_order_summary_with_srf_result() {

                    include('admin/connection.php');

                    $from = $_POST['date_from'];
                    $to = $_POST['date_to'];
                    $cust_code = $_POST["cust_code"];
                    $cust_name = 'All';
                    $condition = '';
                    if ($cust_code == 'All') {
                        $condition = '';
                    } else {
                        $condition = "AND cust_code in('$cust_code')";
                    }
                    $sql = "SELECT *, 
                                                case when spec_status=0 and release_status='Complete' then 'Released'
                                                         when spec_status=1 and release_status='Complete' then 'Submitted'
                                                         when spec_status=2 and release_status='Complete' then 'Delivered to Floor'
                                                end SpecSheetStatus
	  FROM [view_im_order_with_sample]
	  WHERE [pd_date] BETWEEN '$from' AND '$to' ";
                    $sql.=$condition;

                    $table_name = "order_with_smaple_info";

                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                    $rs = odbc_exec($conn_db, $sql);
                    if (!$rs) {
                        exit("Error in SQL" . $rs);
                    }

                    $count = odbc_num_rows($rs);
                    if ($count < 1) {
                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
                    } else {
                        echo '
			
			
		<div class="row-fluid">
		
			<div class="span12">
				<div class="widget">
					<div class="widget-title">';
                        ?>
                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                        <?php
                        echo '
	
					</div>
			
					<div class="padded">
			';
                        echo "<table class='table table-bordered report ' id='order_summary'><tr><h4>Planned Delivery Date between $from and $to </h4></tr>";
                        echo "<tr><th>Order ID</th>";

                        echo "<th>Shop Order</th>";
                        echo "<th>Cust. Code</th>";
                        echo "<th>Cust. Name</th>";
                        echo "<th>Apex Article</th>";
                        echo "<th>Old Article</th>";
                        echo "<th>Customer Item</th>";
                        echo "<th>Customer Po.No</th>";
                        echo "<th>Last</th>";
                        echo "<th>Currency</th>";
                        echo "<th>Price</th>";
                        echo "<th>Quantity</th>";
                        echo "<th width='70px'>CD Date</th>";
                        echo "<th width='70px'>PD Date</th>";
                        echo "<th width='70px'>RD Date</th></tr>";

                        while (odbc_fetch_array($rs)) {

                            $order_id = odbc_result($rs, "order_id");
                            $cust_code = odbc_result($rs, "cust_code");
                            $cust_name = odbc_result($rs, "cust_name");
                            $cust_po_no = odbc_result($rs, "cust_po_no");
                            $po_ref_no = odbc_result($rs, "po_ref_no");
                            $order_receive_date = odbc_result($rs, "order_receive_date");
                            $cd_date = odbc_result($rs, "cd_date");
                            $pd_date = odbc_result($rs, "pd_date");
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
                            $price = round(odbc_result($rs, "price"), 2);
                            $update_status = odbc_result($rs, "update_status");
                            $rd_date = odbc_result($rs, "rd_date");
                            $r = date("d-M-Y", strtotime($rd_date));
                            if ($r == '01-Jan-1970') {
                                $r = '';
                            }
                            $PD = date("d-M-Y", strtotime($pd_date));
                            if ($PD == '01-Jan-1970') {
                                $PD = '';
                            }
                            echo "<tr><td>" . $order_id . "</td>";
                            echo "<td>" . $shop_order_no . "</td>";
                            echo "<td>" . $cust_code . "</td>";
                            echo "<td>" . $cust_name . "</td>";
                            echo "<td>" . $apex_sales_part . "</td>";
                            echo "<td>" . $old_apex_aritcle . "</td>";
                            echo "<td>" . $cust_item_no . "</td>";
                            echo "<td>" . $cust_po_no . "</td>";
                            echo "<td>" . $last . "</td>";
                            echo "<td>" . $currency . "</td>";
                            echo "<td>" . $price . "</td>";
                            echo "<td>" . $totalqty . "</td>";
                            $x = date("d-M-Y", strtotime($cd_date));
                            echo "<td>'" . $x . "</td>";
                            echo "<td>'" . $PD . "</td>";
                            echo "<td>'" . $r . "</td></tr>";
                        }
                        echo "</table>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                        ?> <input type="button" onclick="tableToExcel('order_summary', 'Order Summary')" value="Export to Excel"> <?php
                        }
                        /*
                          else{

                          $query=" SELECT *
                          FROM [view_im_order_with_sample]
                          WHERE [pd_date] BETWEEN '$from' AND '$to' ";";

                          $query.=$condition; //Add condition with query

                          $daterange="PD Date from ".date('d-M-Y', strtotime($from))." to ".date('d-M-Y', strtotime($to));


                          $filename='order_summary';
                          $title="Planned Delivery Date wise Order Summary";
                          crystalreport($filename,$query,$title,$daterange);

                          } // end if
                         */
                    }
                    ?>


                <?php

                /**
                 *  order summary Report
                 */
                function season_wise_order_summary_with_srf() {


                    include('admin/connection.php');
                    $user_id = $_SESSION['SESS_MEMBER_ID'];
                    ?>
                    <form method="POST" action="home.php" name="season_wise_order_summary_with_srf">
                        <input type="hidden" name="sql" value="sql_season_wise_order_summary_with_srf">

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
                                    <div style="padding:1px;" class="navbar">
                                        <h4>Season wise Order List with SRF info </h4>
                                    </div>
                                </div>


                                <div class="row-fluid">
                                    <div class="span2">


                                        <div class="widget">
                                            <div class="widget-title">
                                                <span class="label">SEASON</span>
                                            </div>
                                            <div class="padded">
											Fields : <input type="radio" name="fields" value="all" checked="checked"> All 
                                                <input type="radio" name="fields" value="limit"> Limited

												
												<div class="thumbnail">
						<?php
                                                    require("admin/connection.php");
                                                    $SQL = "SELECT distinct agent_responsible from tbl_customer where agent_responsible<>'' or agent_responsible is not null";

                                                    $rs = odbc_exec($conn_db, $SQL);
                                                    while (odbc_fetch_row($rs)) {
                                                        $agent_responsible = odbc_result($rs, 'agent_responsible');
                                                        echo '<input type="checkbox" name="agent_responsible[]" value="'.$agent_responsible.'" checked>'.$agent_responsible.'<br/>';
                                                    }
                                                    ?>
                                                </div>
												
                                                <SELECT name="season" class="form-control">
                                                    <?php
                                                    require("admin/connection.php");
                                                    $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                                                    $rs = odbc_exec($conn_db, $SQL);

                                                    while (odbc_fetch_row($rs)) {
                                                        $season = odbc_result($rs, 'ord_season') . odbc_result($rs, 'ord_season_year');
                                                        echo '<option value="' . $season . '">' . $season . '</option>';
                                                    }
                                                    ?>
                                                </SELECT>
                                            </div>
                                            <button type="submit"> Submit </button>
                                        </div>

                                        </form>			
                                    </div>

                                    <?php
                                }

                                function sql_season_wise_order_summary_with_srf() {

                                    include('admin/connection.php');

                                    $season = $_POST['season'];
									
									 $field = $_POST['fields'];
									 
									  $condition="";
                                    $agent="";
                                     if(isset($_POST['agent_responsible'])){
                                         $agent_responsible=$_POST['agent_responsible'];
                                         foreach($agent_responsible as $x=>$v){
                                             $agent.="'".trim($v)."',";
                                         }
                                         $agent=rtrim($agent,",");
                                         $condition=" AND agent_responsible in($agent)";
                                     }
                                   
/*
 * 0= Complete by PD
 * 1= verified by IB/ To Be Verified By OM
 * 2= verified by OM
 * 3= Open for Edit by PD
 * 4= Open For Edit by IB
 * 5= Review verified by IB
 * 6= Delivered to Floor with Revision 
 */

                                     
                                     if ($field == "limit") {
                                        $sql = "SELECT order_id, cust_name, sample_order_id, sample_order_no, PD, release_status, po_ref_no, cust_item_no,
                                             po_ref_no,order_receive_date, cust_po_date, cd_date, shop_order_no, order_type, apex_sales_part, old_apex_aritcle,
                                             last,group_no, upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5,
                                              socks, lining, lining2, outsole_article, agent_responsible, im_status, totalqty, price, 
                                              currency, remarks, order_entry_date, pd_date,pd_proposed_date,delay_remarks,rd_date, rd_remarks, sample_cat, approval,  dispatch_date
 ,                                            , Sample_Remarks sample_remarks_1, sample_type, awb_no, approved_date, remarks2 sample_remarks_2
											  , sample_level,remarks_category, remake_category, remake_reason
											  , Bom_no,bom_complete_date, valid,sample_delivery_date, 
                                              spec_status, alternativeno, revision,   
                                               case when spec_status=0 and release_status='Complete' then 'Complete by PD' 
                                               when spec_status=1 and release_status='Complete' then 'To Be Verified By OM' 
                                               when spec_status=2 and release_status='Complete' then 'Delivered to Floor' 
                                               when spec_status=3 and release_status='Complete' then 'Open for Edit by PD' 
                                               when spec_status=4 and release_status='Complete' then 'Open For Edit by IB' 
                                               when spec_status=5 and release_status='Complete' then 'Review verified by IB' 
                                               when spec_status=6 and release_status='Complete' then 'Delivered to Floor with Revision' 
                                               when spec_status=8 and release_status='Complete' then 'Review verified by PD' 
											   when spec_status=7 and release_status='Complete' then 'Open For Edit by PD & IB' 
											   end SpecSheetStatus   ,gds_spec_receive_date , rda_date
											   filler_knife, filler_mold, size_range, sample_dispatch_tantative_date, model_name,destination
                                               
											   FROM [view_im_order_with_sample] 
                                               WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";


                                               $sql="SELECT order_id,cust_name,po_ref_no,cust_po_no, cust_item_no, order_receive_date, cust_po_date,cd_date,shop_order_no,apex_sales_part, old_apex_aritcle,last,upper_leather_1,agent_responsible, im_status,totalqty,price,currency,USER_ID,order_entry_date, pd_date,pd_proposed_date,delay_remarks,rd_date,sample_order_id,sample_order_no,PD, approval,approved_date,sample_delivery_date,dispatch_date, group_no,Bom_no,BOM_COMPLETE_DATE,release_status, status_of_bom PARTIAL_BOM,SpecSheetStatus ,  filler_knife, filler_mold, size_range, sample_dispatch_tantative_date, model_name,destination
                                                FROM [view_im_order_with_sample] 
                                               WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";



                                    } elseif($_SESSION['SESS_AREA']=="agent"){
										 $sql="select 
												order_id,	cust_po_no,	cust_item_no,	cust_name,	apex_code,	po_ref_no,	shop_order_no,	apex_sales_part,	old_apex_aritcle,	group_no
												,case when group_no='GROUP 3' then 'Available' else knife_status end  KNIFE_STATUS
												,	last,	totalqty,	cust_po_date,	cd_date,	rd_date,	pd_date,pd_proposed_date,delay_remarks,	im_status,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	'' [NEW_SOLE_I/O],	pre_shop_order_ref,	work_status,	confirm_status,	order_type,	Priority,	remarks,	ord_season,	ord_season_year,	price,	currency,	shipment_mode,	cust_code,	PI_no,	agent_responsible,	user_id,	order_receive_date,	order_entry_date,	rd_sys_update,	update_date,	pd_sl_no,	Bom_no,	bom_connect_date,	bom_complete_date,	spec_status,	release_status,	stampa_upper1,	stampa_upper2,	stampa_upper3,	stampa_upper4,	stampa_upper5,	stampa_lining1,	stampa_lining2,	stampa_socks,	stampa_sole,	rd_remarks,	alternativeno,	revision,	SOCKS_LABEL,	SHOE_BOX,	SHOE_BOX_SIZE,	HANG_TAG,	HANG_TAG_2,	LEAFLET,	ANTIFURTO,	LOGO,	PICTOGRAM_INFO,	OTHERS_INFO,	TS_REMARKS,
												 case when spec_status=0 and release_status='Complete' then 'Complete by PD'
																									 when spec_status=1 and release_status='Complete' then 'To Be Verified By OM'
																									 when spec_status=2 and release_status='Complete' then 'Delivered to Floor'
																									 when spec_status=3 and release_status='Complete' then 'Open for Edit by PD'
																									 when spec_status=4 and release_status='Complete' then 'Open For Edit by IB'
																									 when spec_status=5 and release_status='Complete' then 'Review verified by IB'
																									 when spec_status=6 and release_status='Complete' then 'Delivered to Floor with Revision'
																									when spec_status=8 and release_status='Complete' then 'Review verified by PD'  
																									when spec_status=7 and release_status='Complete' then 'Open For Edit by PD & IB'
																									when spec_status not In(0,10,11,12) and release_status<>'Complete' then 'SRF has been Changed/Repleased'  
																									 end

													SpecSheetStatus,	gds_spec_receive_date,	remarks_category,	remake_category,	remake_reason,	size_region,size23,size24,size25,size26,size27,size28,size29,  size30,	size31,	size32,	size33,size34,	size35,	size36,	size37,	size38,	size39,	size40,	size41,	size42,	size43,	size44,	size45,	size46,	size47,	size48,	valid,	update_status,	sample_order_no,	sample_cat,	sample_order_id,	pd,	approval, dispatch_date,	Sample_Remarks,	sample_type,	awb_no,	approved_date,	remarks2,	remarks3,	awb_no2,	sample_cat_status,	sample_cat_status_date,	sample_level,	sample_delivery_date, rda_date, sock_knife_no,  filler_knife, filler_mold, size_range, sample_dispatch_tantative_date,
                                                    model_name,destination
													
												from view_im_order_with_sample
												 WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";
									} else {   
                                    $sql="SELECT 
									                                             ord.[order_id]
                                              ,ord.[cust_code]
                                              ,ord.[cust_name]
                                              ,ord.[cust_po_no]
                                              ,ord.[po_ref_no]
                                              ,ord.[order_receive_date]
                                              ,ord.[Order_Released_Date]
                                              ,ord.[cd_date]
                                              ,ord.[cust_po_date]
                                              ,ord.[shop_order_no]
                                              ,ord.[work_status]
                                              ,ord.[confirm_status]
                                              ,ord.[order_type]
                                              ,ord.[Priority]
                                              ,ord.[cust_item_no]
                                              ,ord.[apex_sales_part]
                                              ,ord.[old_apex_aritcle]
                                              ,ord.[last]
                                              ,ord.[upper_leather_1]
                                              ,ord.[upper_leather_2]
                                              ,ord.[upper_leather_3]
                                              ,ord.[upper_leather_4]
                                              ,ord.[upper_leather_5]
                                              ,ord.[socks]
                                              ,ord.[lining]
                                              ,ord.[lining2]
                                              ,ord.[outsole_article]
                                              ,ord.[pre_shop_order_ref]
                                              ,ord.[apex_code]
                                              ,ord.[PI_no]
                                              ,ord.[agent_responsible]
                                              ,ord.[im_status]
                                              ,ord.[totalqty]
                                              ,ord.[price]
                                              ,ord.[currency]
                                              ,ord.[update_status]
                                              ,ord.[remarks]
                                              ,ord.[user_id]
                                              ,ord.[order_entry_date]
                                              ,ord.[rd_date]
                                              ,ord.[rd_sys_update]
                                              ,ord.[pd_date]
											  ,ord.[pd_proposed_date]
											  ,ord.[delay_remarks]
                                              ,ord.[update_date]
                                              ,ord.[sample_order_no]
                                              ,ord.[sample_cat]
                                              ,ord.[ord_season]
                                              ,ord.[ord_season_year]
                                              ,ord.[sample_order_id]
                                              ,ord.[pd]
                                              ,ord.[approval]
                                              ,ord.[dispatch_date]
                                              ,ord.[Sample_Remarks]
                                              ,ord.[sample_type]
                                              ,ord.[awb_no]
                                              ,ord.[approved_date]
                                              ,ord.[remarks2]
                                              ,ord.[remarks3]
                                              ,ord.[awb_no2]
                                              ,ord.[sample_cat_status]
                                              ,ord.[sample_cat_status_date]
                                              ,ord.[pd_sl_no]
                                              ,ord.[Bom_no]
                                              ,ord.[bom_connect_date]
                                              ,ord.[bom_complete_date]
                                              ,ord.[valid]
                                              ,ord.[spec_status]
                                              ,ord.[release_status]
                                              ,ord.[stampa_upper1]
                                              ,ord.[stampa_upper2]
                                              ,ord.[stampa_upper3]
                                              ,ord.[stampa_upper4]
                                              ,ord.[stampa_upper5]
                                              ,ord.[stampa_lining1]
                                              ,ord.[stampa_lining2]
                                              ,ord.[stampa_socks]
                                              ,ord.[stampa_sole]
                                              ,ord.[rd_remarks]
                                              ,ord.[size_region]
											  ,ord.[size23]
                                              ,ord.[size24]
											  ,ord.[size25]
                                              ,ord.[size26]
											  ,ord.[size27]
                                              ,ord.[size28]
                                              ,ord.[size29]
                                              ,ord.[size30]
                                              ,ord.[size31]
                                              ,ord.[size32]
                                              ,ord.[size33]
                                              ,ord.[size34]
                                              ,ord.[size35]
                                              ,ord.[size36]
                                              ,ord.[size37]
                                              ,ord.[size38]
                                              ,ord.[size39]
                                              ,ord.[size40]
                                              ,ord.[size41]
                                              ,ord.[size42]
                                              ,ord.[size43]
                                              ,ord.[size44]
                                              ,ord.[size45]
                                              ,ord.[size46]
                                              ,ord.[size47]
                                              ,ord.[size48]
                                              ,ord.[alternativeno]
                                              ,ord.[revision]
                                              ,ord.[sample_delivery_date]
                                              ,ord.[group_no]
                                              ,ord.[shipment_mode]
                                              ,ord.[SOCKS_LABEL]
                                              ,ord.[SHOE_BOX]
											  ,ord.[SHOE_BOX_SIZE]
											  ,ord.[wrapping_paper]
                                              ,ord.[HANG_TAG]
                                              ,ord.[HANG_TAG_2]
                                              ,ord.[HANG_TAG_3]
                                              ,ord.[LEAFLET]
                                              ,ord.[ANTIFURTO]
                                              ,ord.[LOGO]
                                              ,ord.[PICTOGRAM_INFO]
                                              ,ord.[OTHERS_INFO]
                                              ,ord.[TS_REMARKS]
											  ,status_of_bom [PARTIAL_BOM]
                                            
											  , 
                                            case when spec_status=0 and release_status='Complete' then 'Complete by PD'
                                                     when spec_status=1 and release_status='Complete' then 'To Be Verified By OM'
                                                     when spec_status=2 and release_status='Complete' then 'Delivered to Floor'
                                                     when spec_status=3 and release_status='Complete' then 'Open for Edit by PD'
                                                     when spec_status=4 and release_status='Complete' then 'Open For Edit by IB'
                                                     when spec_status=5 and release_status='Complete' then 'Review verified by IB'
                                                     when spec_status=6 and release_status='Complete' then 'Delivered to Floor with Revision'
													when spec_status=8 and release_status='Complete' then 'Review verified by PD'  
													when spec_status=7 and release_status='Complete' then 'Open For Edit by PD & IB'
                                                    when spec_status not In(0,10,11,12) and release_status<>'Complete' then 'SRF has been Changed/Repleased'  
													 end SpecSheetStatus, gds_spec_receive_date 
                                                     ,ord.sample_level,ord.remarks_category, ord.remake_category, ord.remake_reason
													 ,case when ord.group_no='GROUP 3' then 'Available' else ord.knife_status end knife_status
													 ,sock_knife_no, ord.rda_date
                                                     , case when ord.[SO_CODE] like '%E%' then ''''+ord.[SO_CODE] else ord.[SO_CODE] end SO_CODE
                                                     , ord.projection_status
												     ,ord.filler_knife
                                                     ,ord.filler_mold
                                                     ,ord.size_range
                                                     ,ord.sample_dispatch_tantative_date
                                                     ,ord.model_name
                                                     ,ord.destination
									
                                            FROM [view_im_order_with_sample] ord
                                          
                                              WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";
									}
                                    $table_name = "order_with_smaple_info";

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql; 
									
									//  ,ord.filler_knife
                                        //      ,ord.filler_mold
                                         //     ,ord.size_range
									

									
									
									?>
									<div class="span10">
									<div class="widget">
										<div class="widget-title"id="result_prepare">
														If file for <strong><?php echo  $season . $condition ;?></strong> auto download not started, Click <a href="write_excel.php" id="excel" target="_blank">here</a>.
														<div ></div>
											</div>
									</div>
									</div>
									 
									<script>
										  $(document).ready(function(){
											  $('#excel').get(0).click(); 
											  //$("#result_prepare a").trigger('click');
											  //$("#excel").click();
											/*   $.ajax({
												  url:"write_excel.php",
												  beforeSend:function(){
													  $("#result_prepare").html('<i class="fa fa-spinner fa-spin fa-3x"></i> Preparing excel file. Please wait....');
												  },
												  success:function(data){
													  $("#result_prepare").html("Complete");
													  var $a = $("<a>");
															$a.attr("href",data.file);
															$("body").append($a);
															$a.attr("download","file.xls");
															$a[0].click();
															$a.remove();
													  
													  
												  },
												  complete:function(){
													 // window.location= "write_excel.php";
												  }
											  }) */
											//  window.location("write_excel.php", "_blank"); // will open new tab on document ready
										  //window.location= "write_excel.php";
										  });
										</script>
									<?php


                                /*   //  $rs = odbc_exec($conn_db, $sql);
                                    if (!$rs) {
                                        exit("Error in SQL" . $rs);
                                    }

                                    $count = odbc_num_rows($rs);
                                    if ($count < 1) {
                                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> There is no result in date range between ' . $from . ' and ' . $to . ' </div>';
                                    } else {
                                        echo '
			
			

		
			<div class="span10">
				<div class="widget">
					<div class="widget-title">';
                                        ?>
                                        <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                        <?php
                                        echo '
						<h4 class="pull-right">Season : ' . $season . '</h4>
					</div>
			
					<div class="padded table-responsive">
			';
                                        echo "<table class='table table-bordered report datatable ' id='datatable-1'><thead>";
                                        echo "<tr><th nowrap>Order ID</th>";

                                        echo "<th nowrap>Shop Order</th>";
                                        echo "<th nowrap>Cust. Code</th>";
                                        echo "<th nowrap>Cust. Name</th>";
                                        echo "<th nowrap>Apex Article</th>";
                                        echo "<th nowrap>Old Article</th>";
                                        echo "<th nowrap>Customer Item</th>";
                                        echo "<th nowrap>Customer Po.No</th>";
                                        echo "<th>Last</th>";
                                        echo "<th>Currency</th>";
                                        echo "<th>Price</th>";
                                        echo "<th>Quantity</th>";
                                        echo "<th width='70px'nowrap>CD Date</th>";
                                        echo "<th width='70px'nowrap>PD Date</th>";
                                        echo "<th width='70px' nowrap>RD Date</th></tr>";
                                        echo "</thead><tbody>";
                                        while (odbc_fetch_array($rs)) {

                                            $order_id = odbc_result($rs, "order_id");
                                            $cust_code = odbc_result($rs, "cust_code");
                                            $cust_name = odbc_result($rs, "cust_name");
                                            $cust_po_no = odbc_result($rs, "cust_po_no");
                                            $po_ref_no = odbc_result($rs, "po_ref_no");
                                            $order_receive_date = odbc_result($rs, "order_receive_date");
                                            $cd_date = odbc_result($rs, "cd_date");
                                            $pd_date = odbc_result($rs, "pd_date");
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
                                            $price = round(odbc_result($rs, "price"), 2);
                                            $update_status = odbc_result($rs, "update_status");
                                            $rd_date = odbc_result($rs, "rd_date");
                                            $r = date("d-M-Y", strtotime($rd_date));
                                            if ($r == '01-Jan-1970') {
                                                $r = '';
                                            }
                                            $PD = date("d-M-Y", strtotime($pd_date));
                                            if ($PD == '01-Jan-1970') {
                                                $PD = '';
                                            }
                                            echo "<tr><td>" . $order_id . "</td>";
                                            echo "<td nowrap>" . $shop_order_no . "</td>";
                                            echo "<td>" . $cust_code . "</td>";
                                            echo "<td nowrap>" . $cust_name . "</td>";
                                            echo "<td nowrap>" . $apex_sales_part . "</td>";
                                            echo "<td>" . $old_apex_aritcle . "</td>";
                                            echo "<td nowrap>" . $cust_item_no . "</td>";
                                            echo "<td nowrap>" . $cust_po_no . "</td>";
                                            echo "<td>" . $last . "</td>";
                                            echo "<td>" . $currency . "</td>";
                                            echo "<td>" . $price . "</td>";
                                            echo "<td>" . $totalqty . "</td>";
                                            $x = date("d-M-Y", strtotime($cd_date));
                                            echo "<td nowrap>'" . $x . "</td>";
                                            echo "<td nowrap>'" . $PD . "</td>";
                                            echo "<td nowrap>'" . $r . "</td></tr>";
                                        }
                                        echo "</tbody></table>";
                                        echo "</div>";
                                        echo "</div>"; 
                                        echo "</div>";
                                        echo "</div>";
                                        ?>  
                                        <?php
									}
                                    */
                                }

                                function pd_order_with_smaple() {

                                    include('admin/connection.php');
                                    $user_id = $_SESSION['SESS_MEMBER_ID'];
                                    ?>
                                    <form method="POST" action="home.php" name="season_wise_order_summary_with_srf">
                                        <input type="hidden" name="sql" value="pd_order_with_smaple_submit">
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
                                                    <div style="padding:1px;" class="navbar">
                                                        <h4>Season wise Order List with SRF info </h4>
                                                    </div>
                                                </div>

                                                <div class="row-fluid">
                                                    <div class="span2">
                                                        <div class="widget">
                                                            <div class="widget-title">
                                                                <span class="label">SEASON</span>
                                                            </div>
                                                            <div class="padded">
															<br/>
                                                                <!-- <input type="checkbox" value="AVAILABLE" name="sample_cat_status"> Hide available sample order. -->
																<br/>

                                                                <SELECT name="season" class="form-control">
                                                                    <?php
                                                                    require("admin/connection.php");
                                                                    $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                                                                    $rs = odbc_exec($conn_db, $SQL);

                                                                    while (odbc_fetch_row($rs)) {
                                                                        $season = odbc_result($rs, 'ord_season') . odbc_result($rs, 'ord_season_year');
                                                                        echo '<option value="' . $season . '">' . $season . '</option>';
                                                                    }
                                                                    ?>
                                                                </SELECT>
                                                                <br/>
                                                                <input type="checkbox" value="srf" name="srf"> Sample Order No Like.
                                                                <input type="text" name="sample_order_no" class="form-control">
                                                                 <br/>
                                                                <input type="checkbox" value="so" name="so"> Shop Order No Like.
                                                                <input type="text" name="shop_order_no" class="form-control">



                                                            </div>
                                                            <button type="submit"> Submit </button>
                                                        </div>
                                                        </form>			
                                                    </div>

                                                    <?php
                                                }

                                                function pd_order_with_smaple_submit() {

                                                    pd_order_with_smaple();

                                                    include('admin/connection.php');

                                                    $season = $_POST['season'];



                                                    $condition = '';
                                                    if (isset($_POST['sample_cat_status']) && $_POST['sample_cat_status'] == 'AVAILABLE') {
                                                        $approval = $_POST['sample_cat_status'];
                                                        $condition.=" AND sample_cat_status <> '$approval' ";
                                                    }
													 if (isset($_POST['srf']) && $_POST['srf'] == 'srf') {
                                                        $sample_order_no = $_POST['sample_order_no'];
                                                        $condition.=" AND sample_order_no like '$sample_order_no%' ";
                                                    }

                                                     if (isset($_POST['so']) && $_POST['so'] == 'so') {
                                                        $shop_order_no = $_POST['shop_order_no'];
                                                        $condition.=" AND shop_order_no like '%$shop_order_no%' ";
                                                    }
                                                    

/* 
                                                    $sql = "SELECT ord.*, po.file_name, po.file_path	  FROM [view_im_order_with_sample] ord
                                                            LEFT OUTER JOIN [tbl_ref_file_path] po ON ord.order_id=po.order_id and field_name='PO' and status=1
                                                            WHERE (ord.ord_season+CONVERT(varchar,ord.ord_season_year))='$season'"
                                                            . " AND ord.order_id not in(SELECT order_id from [tbl_pd_order_with_sample_check]) "
                                                            . $condition;
															 */
															
                                                              if($_SESSION['SESS_AREA']=="PD"){
                                                                 $sql = "SELECT ord.*, po.file_name, po.file_path     FROM [view_im_order_with_sample] ord
                                                            LEFT OUTER JOIN [tbl_ref_file_path] po ON ord.order_id=po.order_id and field_name='PO' and status=1
                                                            WHERE (ord.ord_season+CONVERT(varchar,ord.ord_season_year))='$season'"
                                                            . " AND ord.order_id not in(SELECT order_id from [tbl_pd_order_with_sample_check]) "
                                                            . $condition;


                                                              }else{
                                                                 $sql = "SELECT ord.*, po.file_name, po.file_path     FROM [view_im_order_with_sample] ord
                                                            LEFT OUTER JOIN [tbl_ref_file_path] po ON ord.order_id=po.order_id and field_name='PO' and status=1
                                                            WHERE (ord.ord_season+CONVERT(varchar,ord.ord_season_year))='$season'"
                                                            . $condition;
                                                              }





                                                    /*   $sql = "SELECT *	  FROM [view_im_order_with_sample]
                                                      WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'"
                                                      . " AND order_id not in(SELECT order_id from [tbl_pd_order_with_sample_check]) "; */

                                                    $table_name = "order_with_smaple_info";

                                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                                                    $rs = odbc_exec($conn_db, $sql);
                                                    if (!$rs) {
                                                        exit("Error in SQL" . $rs);
                                                    }

                                                    $count = odbc_num_rows($rs);
                                                    if ($count < 1) {
                                                        echo '<div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Sorry!</strong> </div>';
                                                    } else {
                                                        ?>

                                                        <!-- stop by abid 13 08 2018 
                                                        <form method="post" action="home.php">
                                                            -->

                                                           <!--  <input type="hidden" name="sql" value="pd_hide_order_with_sample"> -->
                                                            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />
                                                            <div class="span10">
                                                                <div class="widget">
                                                                    <div class="widget-title ">
                                                                        <div class="row">
                                                                            <div class="col-md-2">
                                                                                <h4 class="pull-center">Season : <?php echo $season; ?> </h4>

                                                                                <a href="write_excel.php" class="btn btn-success" id="excel" target="_blank">Export  <i class="fa fa-file-excel-o" title="Export to Excel" > </i></a>
                                                                            </div>
                                                                              <?php if($_SESSION['SESS_AREA']=="PD"){?>
                                                                            <div class="col-md-10 text-right">
                                                                                    <button type="submit" class="btn btn-link ">Click here </button> for don't Show Checked Order(s) Next time..
                                                                            </div>
                                                                            <?php }?>

                                                                        </div>
                                                                    </div>

                                                                    <div class = "padded table-responsive">

                                                                        <table class = 'table table-bordered report datatable ' id = 'datatable-4'>
                                                                            <tr><th nowrap><!-- <input type = 'checkbox' id = 'checkall' class = 'chk'> -->Order ID</th>
                                                                                <th nowrap>Attached PO</th>
                                                                                <th nowrap>Shop Order</th>
																				
                                                                                <th nowrap>Sample Order Id</th>
                                                                                
                                                                                <th nowrap>Sample Order No</th>
                                                                                <th nowrap>PD SL NO</th>
																				<th nowrap>Sample Type</th>
																				<th nowrap>Sample Category</th>
																				<th nowrap>Sample Status</th>
																				 <th nowrap>Sample Approval</th>
                                                                                <th nowrap>Customer Po.No</th>
                                                                                <th nowrap>Cust. Code</th>
                                                                                <th nowrap>Cust. Name</th>
                                                                                <th nowrap>Apex Article</th>
                                                                                <th nowrap>Old Article</th>
                                                                                <th nowrap>Customer Item</th>
                                                                                
                                                                                <th>Last</th>
                                                                                <th>Currency</th>
                                                                                <th>Price</th>
                                                                                <th>Quantity</th>
                                                                                <th width = '70px'nowrap>CD Date</th>
                                                                                <th width = '70px'nowrap>PD Date</th>
                                                                                <th width = '70px' nowrap>RD Date</th></tr>
                                                                            <thead></thead><tbody>
                                                                                <?php
                                                                                while (odbc_fetch_array($rs)) {

                                                                                    $order_id = odbc_result($rs, "order_id");
                                                                                    $sample_order_id = odbc_result($rs, "sample_order_id");
                                                                                    $sample_order_no = odbc_result($rs, "sample_order_no");
                                                                                    
																					$sample_cat_status=odbc_result($rs,"sample_cat_status");
                                                                                    $approval=odbc_result($rs,"approval");
                                                                                    
																					
																					$cust_code = odbc_result($rs, "cust_code");
                                                                                    $cust_name = odbc_result($rs, "cust_name");
                                                                                    $cust_po_no = odbc_result($rs, "cust_po_no");
                                                                                    $po_ref_no = odbc_result($rs, "po_ref_no");
																					$sample_cat=odbc_result($rs,"sample_cat");
																					$sample_type=odbc_result($rs,"sample_type");
                                                                                    $order_receive_date = odbc_result($rs, "order_receive_date");
                                                                                    $cd_date = odbc_result($rs, "cd_date");
                                                                                    $pd_date = odbc_result($rs, "pd_date");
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
                                                                                    $price = round(odbc_result($rs, "price"), 2);
                                                                                    $update_status = odbc_result($rs, "update_status");
                                                                                    $rd_date = odbc_result($rs, "rd_date");

                                                                                    $file_path = odbc_result($rs, "file_path");
                                                                                    $file_name = odbc_result($rs, "file_name");

                                                                                    $pd_sl_no = odbc_result($rs, "pd_sl_no");

                                                                                    $r = date("d-M-Y", strtotime($rd_date));
                                                                                    if ($r == '01-Jan-1970') {
                                                                                        $r = '';
                                                                                    }
                                                                                    $PD = date("d-M-Y", strtotime($pd_date));
                                                                                    if ($PD == '01-Jan-1970') {
                                                                                        $PD = '';
                                                                                    }



                                                                                    $PREFISSO=odbc_result($rs, "PREFISSO");
                                                                                    $NORDCLI=odbc_result($rs, "NORDCLI");
                                                                                    $NRIGOCL=odbc_result($rs, "NRIGOCL");



                                                                                    //<input type='checkbox' class='chk' name='order_id[]' value='" . $order_id . "'>
                                                                                    echo "<tr><td>  ";
                                                                                    echo  $order_id ;
                                                                                     echo "</td>";
                                                                                     echo '<td>';

                                                                                      if ($file_name != '') {
                                                                                        echo '<a class="btn btn-mini btn-primary" target = "_blank" href="' . $file_path . '">MDL PO</a>';
                                                                                    }

                                                                                        if( $PREFISSO!="" && $NORDCLI!="" && $NRIGOCL!=""){
                    if(SeekRecord("MDL_V_CUSTOMER_ORDER","PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL")==true){
                    echo '<a class="btn btn-mini btn-success" target = "_blank" href="mdl_order.php?PREFISSO='.$PREFISSO.'&NORDCLI='.$NORDCLI.'&NRIGOCL='.$NRIGOCL.'">';
                                    echo " MDL PO [Apex Ver] ";
                                    echo "</a>";    
                    }
                    
                }

                                                                                     echo '</td>';

                                                                                   

                                                                                    echo "<td nowrap>" . $shop_order_no . "</td>";
                                                                                    echo "<td nowrap>" . $sample_order_id . "</td>";
                                                                                    echo "<td nowrap>" . $sample_order_no . "</td>";
                                                                                    echo "<td nowrap>" . $pd_sl_no . "</td>";
                                                                                    echo "<td nowrap>" . $sample_type . "</td>";
                                                                                    echo "<td nowrap>" . $sample_cat . "</td>";
																					
																					 echo "<td nowrap>" . $sample_cat_status . "</td>";
                                                                                    echo "<td nowrap>" . $approval . "</td>";
 echo "<td nowrap>" . $cust_item_no . "</td>";
                                                                                        echo "<td nowrap>" . $cust_po_no . "</td>";
                                              
                                                                                    echo "<td>" . $cust_code . "</td>";
                                                                                    echo "<td nowrap>" . $cust_name . "</td>";
                                                                                    echo "<td nowrap>" . $apex_sales_part . "</td>";
                                                                                    echo "<td>" . $old_apex_aritcle . "</td>";
                                                                                   

                                                                                    echo "<td>" . $last . "</td>";
                                                                                    echo "<td>" . $currency . "</td>";
                                                                                    echo "<td>" . $price . "</td>";
                                                                                    echo "<td>" . $totalqty . "</td>";

                                                                                    $x = date("d-M-Y", strtotime($cd_date));
                                                                                    echo "<td nowrap>'" . $x . "</td>";
                                                                                    echo "<td nowrap>'" . $PD . "</td>";
                                                                                    echo "<td nowrap>'" . $r . "</td></tr>";
                                                                                }
                                                                                ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>


                                                    <script type="text/javascript">
                                                        $(function () {
                                                            $("#checkall").on("change", function () {
                                                                if ($(this).is(":checked")) {
                                                                    $(".chk").prop("checked", true);
                                                                } else {
                                                                    $(".chk").prop("checked", false);

                                                                }
                                                            });
                                                        })
                                                    </script>
                                                    <?php
                                                }
                                            }

                                            function pd_hide_order_with_sample() {

                                                include('admin/connection.php');
                                                $user_id = $_SESSION['SESS_MEMBER_ID'];

                                                if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
                                                    $msg = "Form Already Submitted ";
                                                    message($msg);
                                                    return false;
                                                endif;
                                                $_SESSION['prevFormID'] = $_POST['user_from_id'];
                                                $Return = odbc_autocommit($conn_db, FALSE);

                                                if (isset($_POST['order_id'])) {
                                                    $val = "";
                                                    foreach ($_POST['order_id'] as $value) {
                                                        //$val.="($value,'$user_id'), ";

                                                        $sql = "INSERT INTO tbl_pd_order_with_sample_check(order_id, user_id) values ($value,'$user_id') ";
                                                        odbc_exec($conn_db, $sql);
                                                    }
//                                                    $val=rtrim($val,", ");
//                                                    $sql="INSERT INTO tbl_pd_order_with_sample_check(order_id, user_id) values ".$val;
//                                                    odbc_exec($conn_db,$sql);
                                                }
                                                if (!odbc_error()) {
                                                    odbc_commit($conn_db);
                                                    echo '<script language="javascript"> alert("Operation Successfully Complete"); </script>';
                                                } else
                                                    odbc_rollback($conn_db);
                                                odbc_close($conn_db);


//                                                echo "<pre>";
//                                                print_r($_POST);
//                                                echo "</pre>";
                                            }

                                            function entry_date_wise_order_with_srf() {

                                                include('admin/connection.php');
                                                $user_id = $_SESSION['SESS_MEMBER_ID'];
                                                ?>
                                                <form method="POST" action="home.php" name="entry_date_wise_order_with_srf">
                                                    <input type="hidden" name="sql" value="entry_date_wise_order_with_srf_submit">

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
                                                                <div style="padding:1px;" class="navbar">
                                                                    <h4>Entry Date wise Order List with SRF info</h4>
                                                                </div>
                                                            </div>


                                                            <div class="row-fluid">
                                                                <div class="span2">


                                                                    <div class="widget">
                                                                        <div class="padded">

                                                                            <div class="panel panel-default">
                                                                                <div class="panel-heading"><span class="label">
                                                                                        <input type="checkbox" name="chk_ord_entry" value="Entry Date" checked> ORDER ENTRY DATE</span>
                                                                                </div>
                                                                                Date From:
                                                                                <input type="text" name="e_date_from"  class="datepicker form-control">
                                                                                Date To:
                                                                                <input type="text" name="e_date_to" class="datepicker  form-control">
                                                                            </div>

<!--                                                                            <div class="panel panel-default">
                                                                                <div class="panel-heading"><span class="label">
                                                                                        <input type="checkbox" name="chk_srf_complete" value="Complete Date"> SRF COMPLETE DATE</span>
                                                                                </div>
                                                                                Date From:
                                                                                <input type="text" name="date_from"  class="datepicker form-control">
                                                                                Date To:
                                                                                <input type="text" name="date_to" class="datepicker  form-control">
                                                                            </div>-->

                                                                        </div>
                                                                        <button type="submit"> Submit </button>
                                                                    </div>

                                                                    </form>			
                                                                </div>

                                                                <?php
                                                            }

                                                            function entry_date_wise_order_with_srf_submit() {
                                                                include('admin/connection.php');

                                                                $from = $_POST['e_date_from'];
                                                                $to = $_POST['e_date_to'];


                                                               $sql = "SELECT order_id, 
                                                                    sample_order_id, sample_order_no, 
                                                                    Bom_no, 
                                                                    release_status sample_release_status, cust_name,  cust_po_no, 
                                                                    po_ref_no, order_receive_date, 
                                                                    cd_date, confirm_status, order_type, 
                                                                    Priority, cust_item_no,  apex_sales_part, 
                                                                    old_apex_aritcle, last, 
                                                                    upper_leather_1,upper_leather_2, upper_leather_3, 
                                                                    upper_leather_4,upper_leather_5, 
                                                                    socks,lining,lining2,outsole_article, 
                                                                    agent_responsible,im_status, 
                                                                    totalqty, 
                                                                     order_entry_date
                                                                      FROM [view_im_order_with_sample]
                                                                      WHERE order_entry_date BETWEEN '$from' AND '$to' ";

																	  
																	     
                                                               $sql="SELECT a.order_id, 
                                                                a.sample_order_id, a.sample_order_no, 
                                                                a.Bom_no,  a.group_no,a.pd,
                                                                a.release_status sample_release_status,  a.cust_name,  a.cust_po_no, 
                                                                a.po_ref_no, a.order_receive_date, 
                                                                a.cd_date, a.confirm_status, a.order_type, 
                                                                a.Priority, a.cust_item_no,  a.apex_sales_part, 
                                                                a.old_apex_aritcle, a.last, 
                                                                a.upper_leather_1, a.upper_leather_2, a.upper_leather_3, 
                                                                a.upper_leather_4, a.upper_leather_5, 
                                                                a.socks,a.lining,a.lining2,a.outsole_article, 
                                                                a.agent_responsible,a.im_status, 
                                                                a.totalqty, 
                                                                a.order_entry_date
                                                                FROM [view_im_order_with_sample] a
                                                                left outer join tbl_bom_master b
                                                                on a.Bom_no=b.bom_no  
                                                                WHERE a.order_entry_date BETWEEN '$from' AND '$to'
                                                                ";

                                                                $table_name = "order_with_smaple_info";

                                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                                                                $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;


                                                                $rs = odbc_exec($conn_db, $sql);
                                                                if (!$rs) {
                                                                    exit("Error in SQL" . $rs);
                                                                }
                                                                ?>




                                                                <div class="span10">
                                                                    <div class="widget">
                                                                        <div class="widget-title"> 
                                                                            <a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>
                                                                        </div>
                                                                        <div class="padded table-responsive">
                                                                            <?php
                                                                            echo ODBCToHTMLTable($rs, "class='table table-bordered report datatable ' nowrap id='datatable-1'", "");
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <?php
                                                        }
                                                        
                                        /**
                                         * Order & SRF Status
                                         */

                                        function order_status_details(){
                                            ?>
                                           
                                              <div class="sidebar">

                                                        <ul>

                                                            <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                                                            <li>
                                                                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                                                            </li>

                                                        </ul>

                                                    </div>
                                                    <form id="order_status_details_form">

                                                    <div class="main-area">
                                                        <div class="table-content">

                                                            <div class="headerbar">
                                                                <div style="padding:1px;" class="navbar">
                                                                    <h4></h4>
                                                                </div>
                                                            </div>

                                                            <div class="row-fluid">

                                                            <div class="col-md-3">
                                                                <div class="widget">
                                                                <div class="padded">

                                                                <table>
                                                                    <tr>
                                                                        <td> 
                                                                            <input type="checkbox" name="chk_season"> SEASON 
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
                                                                            <input type="checkbox" name="chk_order_id"> ORDER ID 
                                                                        </td>
                                                                        <td> 
                                                                        <input type="text" class="form-control" name="order_id">
                                                                        </td>
                                                                        </tr>
                                                                        <tr>
                                                                        <td> 
                                                                            <input type="checkbox" name="chk_shop_order_on"> SHOP ORDER NO
                                                                        </td>
                                                                        <td> 
                                                                        <input type="text" class="form-control" name="shop_order_no">
                                                                        </td>
                                                                        </tr>
                                                                        <tr>
                                                                        
                                                                        <td> 
                                                                            <input type="checkbox" name="chk_sample_order_id"> SAMPLE ORDER ID 
                                                                        </td>
                                                                        <td> 
                                                                        <input type="text" class="form-control" name="sample_order_id">
                                                                        </td>
                                                                        </tr>
                                                                        <tr>
                                                                        
                                                                        <td> 
                                                                            <input type="checkbox" name="chk_sample_order_no"> SAMPLE ORDER NO 
                                                                        </td>
                                                                     <td> 
                                                                        <input type="text" class="form-control" name="sample_order_no">
                                                                        </td>
                                                                        </tr>
                                                                        
                                                                </table>


                                                                </div>
                                                                    <div class="panel-footer text-right"><a id="order_status_details_submit" class="btn btn-priamry">Submit</a></div>
                                                            

                                                                </div>
                                                            </div>


                                                                <div class="col-md-9"> 
                                                                <div class="widget">
                                                                    <div class="widget-title">
                                                                     <input type="checkbox" name="bom_status"> BOM Status
                                                                    <input type="checkbox" name="production_status"> Production Status
                                                                    <input type="checkbox" name="spec_status"> spec Status
                                                                    <input type="checkbox" name="major_material"> Major Material
																	<input type="checkbox" name="sample_approval"> Sample Approval
																	

                                                                    <div class="pull-right">

                                                                   

                                                                        <input type="radio" name="align" id="option1" value="normal" autocomplete="off" checked>
                                                                        <i class="fa fa-shield"></i> 
                                                          
                                                                        <input type="radio" name="align" id="option2" value="rotate" autocomplete="off">
                                                                         <i class="fa fa-shield fa-rotate-270 "></i>
                                                                      
                                                                     
                                                                    </div>

                                                                    </div>
                                                                    
                                                                    <div class="padded table-responsive" id="order_status_details_result">
                                                                    </div>

                                                                </div>
                                                            </div>


                                                        </div>
                                            </div>
                                            </div>
                                            <input type="hidden" name="token" value="order_status_details" />
                                            </form>

                                            <script>
                                              jQuery(function(){

                                                        $("#order_status_details_submit").on("click",function(){
                                                            var form= $("#order_status_details_form").serialize();

                                                            console.log(form);
                                                            $.ajax({
                                                                url:"include/function_rpt_order_summary_with_srf.php",
                                                                data:form,
                                                                beforeSend:function(){
                                                                    $("#order_status_details_result").html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Loading...</span> ');
                                                                },
                                                                success:function(result){
                                                                    $("#order_status_details_result").html(result);
                                                                }
                                                            });

                                                        });
                                                })
                                            </script>

                                            <?php
                                        }


										

function season_wise_order_book(){

	?>
	
	<div class="sidebar">
		<ul>				
			<li>
				<a href="dashboard"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
			</li>
			<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>
	</div>

	<div class="main-area">
<!--
	<div style="padding:1px;  border-bottom: 1px solid #ddd;">
	<ol class="breadcrumb" style="margin: 0px 0 0px;">
		  <li><a href="#">Home</a></li>
		  <li><a href="#">Library</a></li>
		  <li class="active">Data</li>
		</ol>
	</div>
-->		

		<div class="table-content">
			<div class="row-fluid">

				<div class="col-md-2">
					<div class="widget">
					<form method ="POST" action="home.php">
						<input type="hidden" name="sql" value="season_wise_order_book_report">
						<div class="widget-title">
							<h4>Season wise</h4>
							<h4> Production Plan</h4>
						</div>
						<div class="padded">
							<select name="ord_season" class="input-mini">
								<option>AW</option>
								<option>SS</option>
							</select>

							<select name="ord_season_year" class="input-mini">
									<?php
										for($i=date("y")+1;$i>=14;$i--){
											echo '<option>'.$i.'</option>';
										}
									?>
							</select>

							
						</div>
						<div class="panel-footer">
							<button type="submit">Submit</button>
						</div>
					</form>
					</div>
				</div>



	<?php 
}

function season_wise_order_book_report(){
	season_wise_order_book();	
	?>
		<div class="col-md-10">
	<?php
	include 'admin/connection.php';
		$ord_season=$_POST['ord_season'];
		$ord_season_year=$_POST['ord_season_year'];

 $sql = " SELECT view_month_wise_product_status_and_plan.season, view_month_wise_product_status_and_plan.po_seq, view_month_wise_product_status_and_plan.PO_MONTH, view_month_wise_product_status_and_plan.totalqty, view_month_wise_product_status_and_plan.Released_qty, view_month_wise_product_status_and_plan.MRP_pending_qty, view_month_wise_product_status_and_plan.pd_seq, view_month_wise_product_status_and_plan.PD_MONTH, view_month_wise_product_status_and_plan.PD_QTY, view_month_wise_product_status_and_plan.SPEC_QTY, view_month_wise_product_status_and_plan.gtotalqty, view_month_wise_product_status_and_plan.gReleased_qty, view_month_wise_product_status_and_plan.gMRP_pending_qty
 FROM   AFLDB.dbo.view_month_wise_product_status_and_plan view_month_wise_product_status_and_plan
WHERE view_month_wise_product_status_and_plan.ord_season='$ord_season' AND view_month_wise_product_status_and_plan.ord_season_year='$ord_season_year'";

                        $filename = 'rpt_orderbook';


    crystalreport($filename, $sql, "ORDER SUMMARY WITH MRP AND SPEC STATUS AGAINST PRODUCTION PLAN", "SEASON WISE", "","show");

?>

	
	</div>

<?php

}


function season_wise_order_summary_with_srf_pp() 
{

        include('admin/connection.php');
        $user_id = $_SESSION['SESS_MEMBER_ID'];
        ?>
        <form method="POST" action="home.php" name="season_wise_order_summary_with_srf_pp">
        <input type="hidden" name="sql" value="sql_season_wise_order_summary_with_srf_pp">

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
                    <div style="padding:1px;" class="navbar">
                        <h4>Season wise Order List with SRF info [PP] </h4>
                    </div>
                </div>


        <div class="row-fluid">
            <div class="span2">


                <div class="widget">
                    <div class="widget-title">
                        <span class="label">SEASON</span>
                    </div>
                    <div class="padded">
                   
                        
                        <div class="thumbnail">
                        <?php
                            require("admin/connection.php");
                            $SQL = "SELECT distinct agent_responsible from tbl_customer where agent_responsible<>'' or agent_responsible is not null";

                            $rs = odbc_exec($conn_db, $SQL);
                            while (odbc_fetch_row($rs)) {
                                $agent_responsible = odbc_result($rs, 'agent_responsible');
                                echo '<input type="checkbox" name="agent_responsible[]" value="'.$agent_responsible.'" checked>'.$agent_responsible.'<br/>';
                            }
                            ?>
                        </div>
                        
                        <SELECT name="season" class="form-control">
                            <?php
                            require("admin/connection.php");
                            $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                            $rs = odbc_exec($conn_db, $SQL);

                            while (odbc_fetch_row($rs)) {
                                $season = odbc_result($rs, 'ord_season') . odbc_result($rs, 'ord_season_year');
                                echo '<option value="' . $season . '">' . $season . '</option>';
                            }
                            ?>
                        </SELECT>
                    </div>
                    <button type="submit"> Submit </button>
                </div>

                </form>         
            </div>

            <?php
}
function season_wise_order_summary_with_srf_v2() {
    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    ?>
    <form method="POST" action="home.php" name="season_wise_order_summary_with_srf_v2">
        <input type="hidden" name="sql" value="sql_season_wise_order_summary_with_srf_v2">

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
                    <div style="padding:1px;" class="navbar">
                        <h4>Season wise Order List with SRF info </h4>
                    </div>
                </div>


                <div class="row-fluid">
                    <div class="span2">


                        <div class="widget">
                            <div class="widget-title">
                                <span class="label">SEASON</span>
                            </div>
                            <div class="padded">
                            Fields : <input type="radio" name="fields" value="all" checked="checked"> All 
                                <input type="radio" name="fields" value="limit"> Limited

                                
                                <div class="thumbnail">
        <?php
                                    require("admin/connection.php");
                                    $SQL = "SELECT distinct agent_responsible from tbl_customer where agent_responsible<>'' or agent_responsible is not null";

                                    $rs = odbc_exec($conn_db, $SQL);
                                    while (odbc_fetch_row($rs)) {
                                        $agent_responsible = odbc_result($rs, 'agent_responsible');
                                        echo '<input type="checkbox" name="agent_responsible[]" value="'.$agent_responsible.'" checked>'.$agent_responsible.'<br/>';
                                    }
                                    ?>
                                </div>
                                
                                <SELECT name="season" class="form-control">
                                    <?php
                                    require("admin/connection.php");
                                    $SQL = "SELECT ord_season,ord_season_year from tbl_order WHERE ord_season is not null GROUP BY ord_season,ord_season_year order by ord_season_year";

                                    $rs = odbc_exec($conn_db, $SQL);

                                    while (odbc_fetch_row($rs)) {
                                        $season = odbc_result($rs, 'ord_season') . odbc_result($rs, 'ord_season_year');
                                        echo '<option value="' . $season . '">' . $season . '</option>';
                                    }
                                    ?>
                                </SELECT>
                            </div>
                            <button type="submit"> Submit </button>
                        </div>

                        </form>			
                    </div>

<?php
}

function sql_season_wise_order_summary_with_srf_v2() {

include('admin/connection.php');

$season = $_POST['season'];

$field = $_POST['fields'];

$condition="";
$agent="";
if(isset($_POST['agent_responsible'])){
 $agent_responsible=$_POST['agent_responsible'];
 foreach($agent_responsible as $x=>$v){
     $agent.="'".trim($v)."',";
 }
 $agent=rtrim($agent,",");
 $condition=" AND agent_responsible in($agent)";
}


if ($field == "limit") {
$sql = "SELECT order_id, cust_name, sample_order_id, sample_order_no, PD, release_status, po_ref_no, cust_item_no,
     po_ref_no,order_receive_date, cust_po_date, cd_date, shop_order_no, order_type, apex_sales_part, old_apex_aritcle,
     last,group_no, upper_leather_1, upper_leather_2, upper_leather_3, upper_leather_4, upper_leather_5,
      socks, lining, lining2, outsole_article, agent_responsible, im_status, totalqty,  
      currency, remarks, order_entry_date, pd_date,pd_proposed_date,delay_remarks,rd_date, rd_remarks, sample_cat, approval,  dispatch_date
,                                            , Sample_Remarks sample_remarks_1, sample_type, awb_no, approved_date, remarks2 sample_remarks_2
      , sample_level,remarks_category, remake_category, remake_reason
      , Bom_no,bom_complete_date, valid,sample_delivery_date, 
      spec_status, alternativeno, revision,   
       case when spec_status=0 and release_status='Complete' then 'Complete by PD' 
       when spec_status=1 and release_status='Complete' then 'To Be Verified By OM' 
       when spec_status=2 and release_status='Complete' then 'Delivered to Floor' 
       when spec_status=3 and release_status='Complete' then 'Open for Edit by PD' 
       when spec_status=4 and release_status='Complete' then 'Open For Edit by IB' 
       when spec_status=5 and release_status='Complete' then 'Review verified by IB' 
       when spec_status=6 and release_status='Complete' then 'Delivered to Floor with Revision' 
       when spec_status=8 and release_status='Complete' then 'Review verified by PD' 
       when spec_status=7 and release_status='Complete' then 'Open For Edit by PD & IB' 
       end SpecSheetStatus   ,gds_spec_receive_date , rda_date
       filler_knife, filler_mold, size_range, sample_dispatch_tantative_date, model_name,destination
       
       FROM [view_im_order_with_sample] 
       WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";


       $sql="SELECT order_id,cust_name,po_ref_no,cust_po_no, cust_item_no, order_receive_date, cust_po_date,cd_date,shop_order_no,apex_sales_part, old_apex_aritcle,last,upper_leather_1,agent_responsible, im_status,totalqty,currency,USER_ID,order_entry_date, pd_date,pd_proposed_date,delay_remarks,rd_date,sample_order_id,sample_order_no,PD, approval,approved_date,sample_delivery_date,dispatch_date, group_no,Bom_no,BOM_COMPLETE_DATE,release_status, status_of_bom PARTIAL_BOM,SpecSheetStatus ,  filler_knife, filler_mold, size_range
        FROM [view_im_order_with_sample] 
       WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";



} elseif($_SESSION['SESS_AREA']=="agent"){
 $sql="select 
        order_id,	cust_po_no,	cust_item_no,	cust_name,	apex_code,	po_ref_no,	shop_order_no,	apex_sales_part,	old_apex_aritcle,	group_no
        ,case when group_no='GROUP 3' then 'Available' else knife_status end  KNIFE_STATUS
        ,	last,	totalqty,	cust_po_date,	cd_date,	rd_date,	pd_date,pd_proposed_date,delay_remarks,	im_status,	upper_leather_1,	upper_leather_2,	upper_leather_3,	upper_leather_4,	upper_leather_5,	socks,	lining,	lining2,	outsole_article,	'' [NEW_SOLE_I/O],	pre_shop_order_ref,	work_status,	confirm_status,	order_type,	Priority,	remarks,	ord_season,	ord_season_year,	currency,	shipment_mode,	cust_code,	PI_no,	agent_responsible,	user_id,	order_receive_date,	order_entry_date,	rd_sys_update,	update_date,	pd_sl_no,	Bom_no,	bom_connect_date,	bom_complete_date,	spec_status,	release_status,	stampa_upper1,	stampa_upper2,	stampa_upper3,	stampa_upper4,	stampa_upper5,	stampa_lining1,	stampa_lining2,	stampa_socks,	stampa_sole,	rd_remarks,	alternativeno,	revision,	SOCKS_LABEL,	SHOE_BOX,	SHOE_BOX_SIZE,	HANG_TAG,	HANG_TAG_2,	LEAFLET,	ANTIFURTO,	LOGO,	PICTOGRAM_INFO,	OTHERS_INFO,	TS_REMARKS,
         case when spec_status=0 and release_status='Complete' then 'Complete by PD'
                                                             when spec_status=1 and release_status='Complete' then 'To Be Verified By OM'
                                                             when spec_status=2 and release_status='Complete' then 'Delivered to Floor'
                                                             when spec_status=3 and release_status='Complete' then 'Open for Edit by PD'
                                                             when spec_status=4 and release_status='Complete' then 'Open For Edit by IB'
                                                             when spec_status=5 and release_status='Complete' then 'Review verified by IB'
                                                             when spec_status=6 and release_status='Complete' then 'Delivered to Floor with Revision'
                                                            when spec_status=8 and release_status='Complete' then 'Review verified by PD'  
                                                            when spec_status=7 and release_status='Complete' then 'Open For Edit by PD & IB'
                                                            when spec_status not In(0,10,11,12) and release_status<>'Complete' then 'SRF has been Changed/Repleased'  
                                                             end

            SpecSheetStatus,	gds_spec_receive_date,	remarks_category,	remake_category,	remake_reason,	size_region,size23,size24,size25,size26,size27,size28,size29,  size30,	size31,	size32,	size33,size34,	size35,	size36,	size37,	size38,	size39,	size40,	size41,	size42,	size43,	size44,	size45,	size46,	size47,	size48,	valid,	update_status,	sample_order_no,	sample_cat,	sample_order_id,	pd,	approval, dispatch_date,	Sample_Remarks,	sample_type,	awb_no,	approved_date,	remarks2,	remarks3,	awb_no2,	sample_cat_status,	sample_cat_status_date,	sample_level,	sample_delivery_date, rda_date, sock_knife_no,  filler_knife, filler_mold, size_range,sample_dispatch_tantative_date,
            model_name,destination
            
        from view_im_order_with_sample
         WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";
} else {   
$sql="SELECT 
                                         ord.[order_id]
      ,ord.[cust_code]
      ,ord.[cust_name]
      ,ord.[cust_po_no]
      ,ord.[po_ref_no]
      ,ord.[order_receive_date]
      ,ord.[cd_date]
      ,ord.[cust_po_date]
      ,ord.[shop_order_no]
      ,ord.[work_status]
      ,ord.[confirm_status]
      ,ord.[order_type]
      ,ord.[Priority]
      ,ord.[cust_item_no]
      ,ord.[apex_sales_part]
      ,ord.[old_apex_aritcle]
      ,ord.[last]
      ,ord.[upper_leather_1]
      ,ord.[upper_leather_2]
      ,ord.[upper_leather_3]
      ,ord.[upper_leather_4]
      ,ord.[upper_leather_5]
      ,ord.[socks]
      ,ord.[lining]
      ,ord.[lining2]
      ,ord.[outsole_article]
      ,ord.[pre_shop_order_ref]
      ,ord.[apex_code]
      ,ord.[PI_no]
      ,ord.[agent_responsible]
      ,ord.[im_status]
      ,ord.[totalqty]
      
      ,ord.[currency]
      ,ord.[update_status]
      ,ord.[remarks]
      ,ord.[user_id]
      ,ord.[order_entry_date]
      ,ord.[rd_date]
      ,ord.[rd_sys_update]
      ,ord.[pd_date]
      ,ord.[pd_proposed_date]
      ,ord.[delay_remarks]
      ,ord.[update_date]
      ,ord.[sample_order_no]
      ,ord.[sample_cat]
      ,ord.[ord_season]
      ,ord.[ord_season_year]
      ,ord.[sample_order_id]
      ,ord.[pd]
      ,ord.[approval]
      ,ord.[dispatch_date]
      ,ord.[Sample_Remarks]
      ,ord.[sample_type]
      ,ord.[awb_no]
      ,ord.[approved_date]
      ,ord.[remarks2]
      ,ord.[remarks3]
      ,ord.[awb_no2]
      ,ord.[sample_cat_status]
      ,ord.[sample_cat_status_date]
      ,ord.[pd_sl_no]
      ,ord.[Bom_no]
      ,ord.[bom_connect_date]
      ,ord.[bom_complete_date]
      ,ord.[valid]
      ,ord.[spec_status]
      ,ord.[release_status]
      ,ord.[stampa_upper1]
      ,ord.[stampa_upper2]
      ,ord.[stampa_upper3]
      ,ord.[stampa_upper4]
      ,ord.[stampa_upper5]
      ,ord.[stampa_lining1]
      ,ord.[stampa_lining2]
      ,ord.[stampa_socks]
      ,ord.[stampa_sole]
      ,ord.[rd_remarks]
      ,ord.[size_region]
      ,ord.[size23]
      ,ord.[size24]
      ,ord.[size25]
      ,ord.[size26]
      ,ord.[size27]
      ,ord.[size28]
      ,ord.[size29]
      ,ord.[size30]
      ,ord.[size31]
      ,ord.[size32]
      ,ord.[size33]
      ,ord.[size34]
      ,ord.[size35]
      ,ord.[size36]
      ,ord.[size37]
      ,ord.[size38]
      ,ord.[size39]
      ,ord.[size40]
      ,ord.[size41]
      ,ord.[size42]
      ,ord.[size43]
      ,ord.[size44]
      ,ord.[size45]
      ,ord.[size46]
      ,ord.[size47]
      ,ord.[size48]
      ,ord.[alternativeno]
      ,ord.[revision]
      ,ord.[sample_delivery_date]
      ,ord.[group_no]
      ,ord.[shipment_mode]
      ,ord.[SOCKS_LABEL]
      ,ord.[SHOE_BOX]
      ,ord.[SHOE_BOX_SIZE]
      ,ord.[wrapping_paper]
      ,ord.[HANG_TAG]
      ,ord.[HANG_TAG_2]
      ,ord.[HANG_TAG_3]
      ,ord.[LEAFLET]
      ,ord.[ANTIFURTO]
      ,ord.[LOGO]
      ,ord.[PICTOGRAM_INFO]
      ,ord.[OTHERS_INFO]
      ,ord.[TS_REMARKS]
      ,status_of_bom [PARTIAL_BOM]
    
      , 
    case when spec_status=0 and release_status='Complete' then 'Complete by PD'
             when spec_status=1 and release_status='Complete' then 'To Be Verified By OM'
             when spec_status=2 and release_status='Complete' then 'Delivered to Floor'
             when spec_status=3 and release_status='Complete' then 'Open for Edit by PD'
             when spec_status=4 and release_status='Complete' then 'Open For Edit by IB'
             when spec_status=5 and release_status='Complete' then 'Review verified by IB'
             when spec_status=6 and release_status='Complete' then 'Delivered to Floor with Revision'
            when spec_status=8 and release_status='Complete' then 'Review verified by PD'  
            when spec_status=7 and release_status='Complete' then 'Open For Edit by PD & IB'
            when spec_status not In(0,10,11,12) and release_status<>'Complete' then 'SRF has been Changed/Repleased'  
             end SpecSheetStatus, gds_spec_receive_date 
             ,ord.sample_level,ord.remarks_category, ord.remake_category, ord.remake_reason
             ,case when ord.group_no='GROUP 3' then 'Available' else ord.knife_status end knife_status
             ,sock_knife_no, ord.rda_date
             , case when ord.[SO_CODE] like '%E%' then ''''+ord.[SO_CODE] else ord.[SO_CODE] end SO_CODE
             , ord.projection_status
             ,ord.filler_knife
             ,ord.filler_mold
             ,ord.size_range
             ,ord.sample_dispatch_tantative_date
             ,ord.model_name
             ,ord.destination

    FROM [view_im_order_with_sample] ord
  
      WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";
}
$table_name = "order_with_smaple_info";

$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
$_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql; 


?>
<div class="span10">
<div class="widget">
<div class="widget-title"id="result_prepare">
                If file for <strong><?php echo  $season . $condition ;?></strong> auto download not started, Click <a href="write_excel.php" id="excel" target="_blank">here</a>.
                <div ></div>
    </div>
</div>
</div>

<script>
  $(document).ready(function(){
      $('#excel').get(0).click(); 
     
  });
</script>
<?php


}
?>
<?php
function season_wise_invent_order_report(){

    include('admin/connection.php');
    $user_id = $_SESSION['SESS_MEMBER_ID'];
    ?>
    <form method="POST" action="home.php" name="season_wise_invent_order_report">
        <input type="hidden" name="sql" value="sql_season_wise_invent_order_submit">

        <!-- Sidebar -->
        <div class="sidebar">
            <ul>
                <li>
                    <a href="home.php?m=home">
                        <img alt="" src="images/dashboard24x24.png" title="Dashboard">
                    </a>
                </li>
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading">
                        <img src="images/loading_transparent.gif"><br /> loading..
                    </div>
                </li>
            </ul>
        </div>

        <!-- Main Area -->
        <div class="main-area">
            <div class="table-content">
                <div class="headerbar">
                    <div class="navbar" style="padding:1px;">
                        <h4>Season wise Invent Order</h4>
                    </div>
                </div>

                <div class="row-fluid">
                    <div class="span2">
                        <div class="widget">
                            <div class="widget-title">
                                <span class="label">SEASON</span>
                            </div>
                            <div class="padded">
                                <label>Season</label>
                                <!-- <input type="text" name="ord_season[]" /> -->
                                <input type="text" name="season"/>
                                <!-- <select name="season" class="form-control">
                                    <?php
                                    // Avoid double-include
                                    // require("admin/connection.php"); // already included above

                                    $SQL = "SELECT season, season_year FROM tbl_invent_order WHERE season IS NOT NULL GROUP BY season, season_year ORDER BY season_year";
                                    $rs = odbc_exec($conn_db, $SQL);

                                    while (odbc_fetch_row($rs)) {
                                        $season = odbc_result($rs, 'season') . odbc_result($rs, 'season_year');
                                        echo '<option value="' . $season . '">' . $season . '</option>';
                                    }
                                    ?>
                                </select> -->
                                <br>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div> <!-- row-fluid -->
            </div> <!-- table-content -->
        </div> <!-- main-area -->
    </form>

        <?php

}

function sql_season_wise_invent_order_submit(){
    include("admin/connection.php");
    $season = $_POST["season"];
   // $condition = "";
    $sql = "Select * from view_invent_order_with_info where (season+CONVERT(varchar,season_year))='$season'";

    $table_name = "invent_order_info";

    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'INVENT ORDER INFO';
    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
    
    
    ?>                             
                                    <div class="sidebar">
                                        <ul>
                                            <li>
                                                <a href="home.php?m=home">
                                                    <img alt="" src="images/dashboard24x24.png" title="Dashboard">
                                                </a>
                                            </li>
                                            <li>
                                                <div style="color:#ACACAC; text-align:center;" id="loading">
                                                    <img src="images/loading_transparent.gif"><br /> loading..
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="span10">
                                    <div class="widget">
                                        <div class="widget-title"id="result_prepare">
                                                        If file for <strong><?php echo  $season  ;?></strong> auto download not started, Click <a href="write_excel.php" id="excel" target="_blank">here</a>.
                                                        <div ></div>
                                            </div>
                                    </div>
                                    </div>
                            
     
    <script>
          $(document).ready(function(){
              $('#excel').get(0).click(); 
            
          });
        </script>
    <?php

}
?>
<?php

function sql_season_wise_order_summary_with_srf_pp(){

     include('admin/connection.php');

                                    $season = $_POST['season'];
                                     
                                      $condition="";
                                    $agent="";
                                     if(isset($_POST['agent_responsible'])){
                                         $agent_responsible=$_POST['agent_responsible'];
                                         foreach($agent_responsible as $x=>$v){
                                             $agent.="'".trim($v)."',";
                                         }
                                         $agent=rtrim($agent,",");
                                         $condition=" AND agent_responsible in($agent)";
                                     }

                                       
                                     $sql=" SELECT order_id,	po_ref_no,	cust_name,	Priority,	order_receive_date,	cd_date,	order_entry_date,	last,	apex_sales_part,	upper_leather_1,	lining,	outsole_article,	totalqty,	Group_No,	sample_cat_status,	im_status,	confirm_status,
                                        shop_order_no, pd_date, rd_date, apex_code, user_id ib_member

										 from view_im_order_with_sample
										      WHERE (ord_season+CONVERT(varchar,ord_season_year))='$season'  $condition";
                                    
                                    $table_name = "order_with_smaple_info";

                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'ORDER WITH SAMPLE INFO';
                                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;
                                    
                                    
                                    ?>
                                    <div class="span10">
                                    <div class="widget">
                                        <div class="widget-title"id="result_prepare">
                                                        If file for <strong><?php echo  $season . $condition ;?></strong> auto download not started, Click <a href="write_excel.php" id="excel" target="_blank">here</a>.
                                                        <div ></div>
                                            </div>
                                    </div>
                                    </div>
                                     
                                    <script>
                                          $(document).ready(function(){
                                              $('#excel').get(0).click(); 
                                            
                                          });
                                        </script>
                                    <?php


}
