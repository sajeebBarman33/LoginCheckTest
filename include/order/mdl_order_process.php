<?php


/*
$xml = new SimpleXMLElement('<xml/>');

for ($i = 1; $i <= 8; ++$i) {
    $track = $xml->addChild('track');
    $track->addChild('path', "song$i.mp3");
    $track->addChild('title', "Track $i - Track Title");
}

Header('Content-type: text/xml');
print($xml->asXML());   
                         */    


//                         echo strtoupper(dechex(2096200218));       




if(isset($_GET["token"]) && $_GET["token"]=="show_mdl_order_change_details"){

    
    $PREFISSO=$_GET["PREFISSO"];
    $NORDCLI=$_GET["NORDCLI"];
    $NRIGOCL=$_GET["NRIGOCL"];

    mdl_order_change_details($PREFISSO,$NORDCLI,$NRIGOCL); 

    exit;

}


if(isset($_GET["token"]) && $_GET["token"]=="read_status_read"){

        include("../../admin/connection.php");
        $PREFISSO=$_GET["PREFISSO"];
        $NORDCLI=$_GET["NORDCLI"];
        $NRIGOCL=$_GET["NRIGOCL"];
        $entry_date=date("Y-m-d");

        $q="UPDATE MDL_V_CUSTOMER_ORDER
        SET READ_STATUS=1 WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL";

        odbc_exec($conn_db, $q);

        echo 1;

        exit;

}


if(isset($_GET["token"]) && $_GET["token"]=="read_status_unread"){

    include("../../admin/connection.php");
    $PREFISSO=$_GET["PREFISSO"];
    $NORDCLI=$_GET["NORDCLI"];
    $NRIGOCL=$_GET["NRIGOCL"];
    $entry_date=date("Y-m-d");

   // odbc_exec($conn_db, "DELETE FROM [tbl_mdl_order_read_status] WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL");
    //$q="INSERT INTO [tbl_mdl_order_read_status] (PREFISSO,NORDCLI,NRIGOCL,READ_STATUS,entry_date) VALUES('$PREFISSO',$NORDCLI,$NRIGOCL,1,'$entry_date') ";
        
    $q="UPDATE MDL_V_CUSTOMER_ORDER
    SET READ_STATUS=NULL WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL";

    odbc_exec($conn_db, $q);

    echo 1;

    exit;

}


if(isset($_GET["token"]) && $_GET["token"]=="order_cancel"){

    include("../../admin/connection.php");
    $PREFISSO=$_GET["PREFISSO"];
    $NORDCLI=$_GET["NORDCLI"];
    $NRIGOCL=$_GET["NRIGOCL"];
    $entry_date=date("Y-m-d");

    odbc_exec($conn_db, "DELETE FROM [tbl_mdl_order_cancel_status] WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL");

    $q="INSERT INTO [tbl_mdl_order_cancel_status] (PREFISSO,NORDCLI,NRIGOCL,CANCEL_STATUS,entry_date) VALUES('$PREFISSO',$NORDCLI,$NRIGOCL,1,'$entry_date') ";
    odbc_exec($conn_db, $q);

    echo 1;

    exit;

}

                                    
function new_MDL_customer_order_search(){
    $user_id=$_SESSION["SESS_MEMBER_ID"];

    ?>
    <form method="POST" action="home_ib.php">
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
                            <h4>NEW ORDER</h4>
                        </div>
                    </div>		

                    <input type="hidden" id="sql" name="sql" value="new_MDL_customer_order_search_submit">
                    <input type="hidden" name="action" value="Save">
                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                    
                    <div class="row-fluid">
                        <div class="col-md-3">
                            <div class="widget">
                                <div class="widget-title">
                                    MDL Order Search
                                </div>
                                <div class="padded">
                                    <label>Season</label>
                                    <select name="season" class="input-mini">
                                        <option value="IAPEX">AW</option>
                                        <option value="EAPEX">SS</option>
                                    </select>
                                    
                                    <select name="season_year"  class="input-mini">
                                        <?php

                                            for($i=date("Y")+1; $i>=2018;$i--){
                                                echo '<option value="'.$i.'">'.($i-2000).'</option>';
                                            }
                                        ?>
                                    </select>
                                    <label>Customer</label>
                                     <SELECT class="form-control" name="cust_code">
                                        <option></option>           
                                            <?php
                                            include('admin/connection.php');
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
                                              //  $c_code.='<option value="' . $sl . '">' . $cust_code . '</option>';

                                                $c_name.= '<option value="'. $cust_code .'">' . mb_strtoupper($cust_name) . '</option>';
                                            }
                                            echo $c_name;
                                            ?>
                                        </SELECT>
                                    <label>MDL PO</label>
                                    <input type="text" name="mdl_po" placeholder="MDL PO" class="form-control ">
                                    
                                    <label>Order Receive Date</label>
                                    <input type="text" name="order_date_from" placeholder="From" class="form-control datepicker ">
                                    <input type="text" name="order_date_to" placeholder="To" class="form-control datepicker ">
                                
                                    <label>CD Date</label>
                                    <input type="text" name="cd_date_from" placeholder="From" class="form-control datepicker ">
                                    <input type="text" name="cd_date_to" placeholder="To" class="form-control datepicker ">

                                    <label>Status</label>
                                    <select name="CANCEL_STATUS" class="form-control">
                                        <option value="active">Active</option>
                                        <option value="cancel">Cancel</option>
                                    </select>
                                </div>


                                <div class="panel-footer">
                                    <button type="submit" class="btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>
    <?php	
}


function new_MDL_customer_order_search_submit(){

        include "admin/connection.php";

        $season=$_POST["season"];
        $season_year=$_POST["season_year"];
        $condition="";
        $order_date_from=$_POST["order_date_from"];
        $order_date_to=$_POST["order_date_to"];
        $cd_date_from=$_POST["cd_date_from"];
        $cd_date_to=$_POST["cd_date_to"];

        $CANCEL_STATUS=$_POST["CANCEL_STATUS"];
        $cust_code=$_POST["cust_code"];

        if($cust_code!="")
            $condition.=" AND c.cust_code='$cust_code' ";


        if($order_date_from!="" && $order_date_to!="")
           $condition.=" AND TICK_DATE between '$order_date_from' AND '$order_date_to' ";

        if($cd_date_from!="" && $cd_date_to!="")
            $condition.=" AND DTCONSR between '$cd_date_from' AND '$cd_date_to' ";

        if($CANCEL_STATUS=="active")
            $condition.="AND CANCEL_STATUS IS NULL";

        if($CANCEL_STATUS=="cancel")
            $condition.="AND CANCEL_STATUS=1";



        //LEFT OUTER JOIN [tbl_mdl_order_read_status] s on mo.PREFISSO=s.PREFISSO AND mo.NORDCLI = s.NORDCLI AND mo.NRIGOCL= s.NRIGOCL
            
        $query="SELECT c.cust_code, c.cust_name,mo.RAGSOC, mo.CUSTOMER_ORDER, mo.CODART APEX_SALES_PART, mo.DTCONSR CD_DATE, mo.NORDCLI, mo.NRIGOCL, mo.PREFISSO, mo.READ_STATUS, mo.QTORD, mo.CAMP_PREF, mo.CAMP_NORD, mo.CAMP_NRIG FROM MDL_V_CUSTOMER_ORDER mo 
            LEFT OUTER JOIN tbl_order ord on mo.PREFISSO=ord.PREFISSO AND mo.NORDCLI = ord.NORDCLI AND mo.NRIGOCL= ord.NRIGOCL  and ord.order_status=1
            LEFT OUTER JOIN MDL_CUSTOMER_MAP c on c.CODCF=mo.CLIFOR_CODCF
            LEFT OUTER JOIN [tbl_mdl_order_cancel_status] cn on mo.PREFISSO=cn.PREFISSO AND mo.NORDCLI = cn.NORDCLI AND mo.NRIGOCL= cn.NRIGOCL
            WHERE ord.PREFISSO IS  NULL 

            AND mo.PREFISSO ='".$season_year.$season."'
            $condition
            ";

            
        $r=odbc_exec($conn_db, $query);

        ?>

        <form method="POST" action="home_ib.php">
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
                            <h4>NEW ORDER</h4>
                        </div>
                    </div>      

                    <input type="hidden" id="sql" name="sql" value="new_MDL_customer_order_select_submit">
                    <input type="hidden" name="action" value="Save">
                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                    
                    <div class="row-fluid">
                        <div class="col-md-12">
                            <div class="widget">
                                <div class="widget-title">
                                    <a class="btn" href="home_ib.php?m=new_MDL_customer_order_search">Back to Search</a>
                                    MDL Order Search Result <button type="submit" class="btn pull-right">Submit</button>
                                </div>
                                <div class="padded table-responsive">
                                    <table class="table table-bordered table-condensed table-datatable" id="datatable-4">
                                        <thead>
                                        <tr>
                                            <th><input type="checkbox" class="chkall"></th>
                                            <th>CUSTOMER</th>
                                            <th>CUSOME ORDER</th>
                                            <th>APEX SALES PART</th>
                                            <th>LAST</th>
                                            <th>QUANTITY</th>
                                            <th>CD DATE</th>
                                            <th>PO REF</th>
                                            <th></th>
                                        </tr>        
                                        </thead>
                                        <tbody id="new_order_rows">
                                        <?php
                                        $i=0;
                                           while (odbc_fetch_row($r)) {
                                            $i++;
                                            $s=odbc_result($r,"READ_STATUS");
                                            $read_icon='<button class="read_unread btn btn-primary" type="button"><i class="fa fa-envelope"></i></button>';
                                            if($s==1){
                                                echo '<tr class="alert alert-success">';
                                                $read_icon='<button class="read_unread btn btn-success" type="button"><i class="fa fa-envelope-open"></i></button>';
                                            }else{
                                            echo '<tr>';    
                                            }
                                            
                                                $apex_article=odbc_result($r,"APEX_SALES_PART");
                                                if(odbc_result($r,"cust_name")==""){
                                                    echo'   <td>CUSTOMER NOT MAPPED</td>';
                                                }else if(SeekRecord("tbl_article_last","apex_sales_part='$apex_article'")==false){
                                                        echo'   <td>Article Not Available</td>';
                                                }else{
                                                    echo'   <td><input type="checkbox" class="chkbox" name="checkbox[]" value="'.$i.'">
                                                    <input type="hidden" class="PREFISSO" name="PREFISSO'.$i.'" value="'.odbc_result($r,"PREFISSO").'" disabled>
                                    <input type="hidden" class="NORDCLI" name="NORDCLI'.$i.'" value="'.odbc_result($r,"NORDCLI").'" disabled>
                                    <input type="hidden" class="NRIGOCL" name="NRIGOCL'.$i.'" value="'.odbc_result($r,"NRIGOCL").'" disabled>


                                                     </td>';
                                                }
                                                $CAMP_PREF=odbc_result($r,"CAMP_PREF");
                                                $CAMP_NORD=odbc_result($r,"CAMP_NORD");
                                                $CAMP_NRIG=odbc_result($r,"CAMP_NRIG");

                                                $last = ReturnFieldValue("MDL_V_CUSTOMER_ELEM_ORDER","PREFISSO='$CAMP_PREF' AND NORDCLI=$CAMP_NORD AND NRIGOCL=$CAMP_NRIG AND ID=55","CODART");
                                            
                                            echo'   <td>'.odbc_result($r,"RAGSOC").'</td>
                                                    <td>'.odbc_result($r,"CUSTOMER_ORDER").'</td>
                                                    <td>'.odbc_result($r,"APEX_SALES_PART").'</td>
                                                    <td>'.$last.'</td>
                                                    <td>'.odbc_result($r,"QTORD").'</td>
                                                    <td>'. date("Y-m-d",strtotime(odbc_result($r,"CD_DATE"))).'</td>
                                                    <td><a class="read_status" target="_BLANK" href="mdl_order.php?PREFISSO='.odbc_result($r,"PREFISSO").'&NORDCLI='.odbc_result($r,"NORDCLI").'&NRIGOCL='.odbc_result($r,"NRIGOCL").'">
                                                     '.round(odbc_result($r,"NORDCLI")).'/'.round(odbc_result($r,"NRIGOCL")).'</a></td>

                                                     <td>'.$read_icon.'</td>
                                                     <td><button class="order_cancel btn btn-danger" type="button"><i class="fa fa-times">Cancel</i></button></td>

                                                     
                                                   
                                                </tr>';
                                           }
                                        ?>
                                        </tbody>
                                    </table>
                                    
                                        
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>


    <script type="text/javascript">
        $("document").ready(function(){

      $("body").on("change",".chkall",function(){
            var cb=this.checked;
            if(cb==true){
                $(".chkbox").attr("checked",true);

                   $(".PREFISSO").removeAttr('disabled');
                    $(".NORDCLI").removeAttr('disabled');
                    $(".NRIGOCL").removeAttr('disabled');

                }else{
                    $(".chkbox").attr("checked",false);
                    
                    $(".PREFISSO").attr('disabled','disabled');
                    $(".NORDCLI").attr('disabled','disabled');
                    $(".NRIGOCL").attr('disabled','disabled');
                    
                    }

            });



            $("body").on("change",".chkbox",function(){
                
                if($(this).is(":checked")){
                    $(this).closest("tr").find(".PREFISSO").removeAttr('disabled');
                    $(this).closest("tr").find(".NORDCLI").removeAttr('disabled');
                    $(this).closest("tr").find(".NRIGOCL").removeAttr('disabled');
                }else{
                    $(this).closest("tr").find(".PREFISSO").attr('disabled','disabled');
                    $(this).closest("tr").find(".NORDCLI").attr('disabled','disabled');
                    $(this).closest("tr").find(".NRIGOCL").attr('disabled','disabled');
                }
            });

             $("body").on("click",".order_cancel",function(){
                if(confirm("Do you want to cancel the order??")==true){


                var status= $(this);
                 var PREFISSO=   $(this).closest("tr").find(".PREFISSO").val();
                 var NORDCLI =  $(this).closest("tr").find(".NORDCLI").val();
                 var NRIGOCL=   $(this).closest("tr").find(".NRIGOCL").val();

                 $.ajax({
                    url:"include/order/mdl_order_process.php",
                    data: {token:"order_cancel",PREFISSO:PREFISSO,NORDCLI:NORDCLI,NRIGOCL:NRIGOCL},
                    success:function(result){
                      
                        if(result==1){
                            status.closest("tr").remove();    
                        }
                        
                    }
                 })
             }


             });

             $("body").on("click",".read_unread",function(){
                var status= $(this);
                 var PREFISSO=   $(this).closest("tr").find(".PREFISSO").val();
                 var NORDCLI =  $(this).closest("tr").find(".NORDCLI").val();
                 var NRIGOCL=   $(this).closest("tr").find(".NRIGOCL").val();

                 $.ajax({
                    url:"include/order/mdl_order_process.php",
                    data: {token:"read_status_unread",PREFISSO:PREFISSO,NORDCLI:NORDCLI,NRIGOCL:NRIGOCL},
                    success:function(result){
                       
                        if(result==1){
                            status.closest("tr").removeClass("alert alert-success");
                            status.closest("tr").find(".fa-envelope-open").addClass("fa-envelope").removeClass("fa-envelope-open");  
                            status.closest("tr").find(".read_unread").addClass("btn-primary").removeClass("btn-success"); 

                        }
                        
                    }
                 })


             });

              $("body").on("click",".read_status",function(){
                var status= $(this);
                 var PREFISSO=   $(this).closest("tr").find(".PREFISSO").val();
                 var NORDCLI =  $(this).closest("tr").find(".NORDCLI").val();
                 var NRIGOCL=   $(this).closest("tr").find(".NRIGOCL").val();

                 $.ajax({
                    url:"include/order/mdl_order_process.php",
                    data: {token:"read_status_read",PREFISSO:PREFISSO,NORDCLI:NORDCLI,NRIGOCL:NRIGOCL},
                    success:function(result){

                       
                        if(result==1){
                            status.closest("tr").addClass("alert alert-success");    
                            status.closest("tr").find(".fa-envelope").addClass("fa-envelope-open").removeClass("fa-envelope");    
                            status.closest("tr").find(".read_unread").addClass("btn-success").removeClass("btn-primary");  
                        }
                        
                    }
                 })


             });

        });
    </script>


    <?php

}


function new_MDL_customer_order_select_submit(){

        $user_id = $_SESSION ['SESS_MEMBER_ID'];
        
        if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
            $msg = "Form Already Submitted ";
            message ( $msg );
            return false;
        
        endif;

        $_SESSION ['prevFormID'] = $_POST ['user_from_id']; 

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
                            <h4>RECEIVED ORDER</h4>
                        </div>
                    </div>      

                    
                    <div class="row-fluid">
                        <div class="col-md-offset-3 col-md-6">
                             ms-311R03
            15870
            15873

    <?php
        echo '<table class="table table-bordered">
            <tr>
                <th>CUSTOMER</th>
                <th>CUSTOMER PO NO</th>
                <th>APEX SALES PART</th>
                <th>LAST</th>
                <th>ORDER NO</th>
                <th></th>
            </tr>

           
        ';

        if(isset($_POST["checkbox"])){

            foreach($_POST["checkbox"] as $key=>$v){
                    
                    $PREFISSO=$_POST["PREFISSO".$v];
                    $NORDCLI=$_POST["NORDCLI".$v];
                    $NRIGOCL=$_POST["NRIGOCL".$v];
                  $orderid=mdl_order_receive_process($PREFISSO,$NORDCLI,$NRIGOCL);

                  $customer=ReturnFieldValue("tbl_order","order_id=$orderid","cust_name");
                  $apex_sales_part=ReturnFieldValue("tbl_order","order_id=$orderid","apex_sales_part");
                  $last=ReturnFieldValue("tbl_order","order_id=$orderid","last");
                  $cust_po_no=ReturnFieldValue("tbl_order","order_id=$orderid","cust_po_no");

                  echo '<tr>
                  <td>'.$customer.'</td>
                  <td>'.$cust_po_no.'</td>
                  <td>'.$apex_sales_part.'</td>
                  <td>'.$last.'</td>
                  <td>'.$orderid.'</td>
                  <td><form method="POST" action="home_ib.php" name="cust_edit" target="_BLANK"><input type="hidden" name="sql" value="serch_order">
            <input type="hidden" name="action" value="Update"><input type="hidden" class="btn btn-mini" name="order_id" value="'.$orderid.'"><button type="submit" name="submit" value="Edit">Edit</button></form></td></tr>';

            }
        }
        echo "</table>
        </div>
        ";

}


function mdl_order_receive_process ($PREFISSO,$NORDCLI,$NRIGOCL){



include('admin/connection.php');


 $qry = "SELECT co.PREFISSO,    co.NORDCLI,    co.NRIGOCL,    co.CLIFOR_CODCF,    co.RAGSOC,    co.LEG_INDIR,    co.LEG_CAP,    co.LOCALITA,    co.COD_INDIR,    co.INDIR_SPED,    co.CODART,    co.RESA,    co.DESCR_PAGAM,    co.CODVAL, 
    co.RIFARTCL,    co.PRZVEND,    co.QTORD,    co.NOTE,    co.DTCONSR,    co.CAMP_PREF,    co.CAMP_NORD,    co.CAMP_NRIG,    co.ART_SOTTOP,    co.TIMBR_FODERA,    co.MARCA_SOTTOP,    co.MARCA_SCATOLA,    co.RIFORDCLI, co.DATAINS, co.DATAUP, co.CUSTOMER_APPROVED,co.APPROVED_DATA,co.MDL_APPROVED, co.TICK_DATE ,co.CUSTOMER_ORDER, c.cust_code, c.cust_name, c.agent_responsible, c.apex_code
    FROM MDL_V_CUSTOMER_ORDER co 
    LEFT OUTER JOIN MDL_CUSTOMER_MAP cm on cm.CODCF=co.CLIFOR_CODCF
    LEFT OUTER JOIN tbl_customer c on c.cust_code=cm.cust_code
    where co.PREFISSO='$PREFISSO' AND co.NORDCLI=$NORDCLI AND co.NRIGOCL=$NRIGOCL";
    

    $r = odbc_exec($conn_db, $qry);

        $cust_code  = odbc_result($r,"cust_code");
        $cust_name  = odbc_result($r,"cust_name");
        $apex_code  = odbc_result($r,"apex_code");
        $agent      = odbc_result($r,"agent_responsible");

        $PREFISSO          = str_replace("'", "", odbc_result($r, "PREFISSO"));         // season
        $NORDCLI           = str_replace("'", "", odbc_result($r, "NORDCLI"));          // order no
        $NRIGOCL           = str_replace("'", "", odbc_result($r, "NRIGOCL"));          // order row no
        $CLIFOR_CODCF      = str_replace("'", "", odbc_result($r, "CLIFOR_CODCF"));     // customer code
        $RAGSOC            = str_replace("'", "", odbc_result($r, "RAGSOC"));           // name
        $LEG_INDIR         = str_replace("'", "", odbc_result($r, "LEG_INDIR"));        
        $LEG_CAP           = str_replace("'", "", odbc_result($r, "LEG_CAP"));
        $LOCALITA          = str_replace("'", "", odbc_result($r, "LOCALITA"));
        $COD_INDIR         = str_replace("'", "", odbc_result($r, "COD_INDIR"));
        $INDIR_SPED        = str_replace("'", "", odbc_result($r, "INDIR_SPED"));
        $CODART            = str_replace("'", "", odbc_result($r, "CODART"));           // apex sales part
        $RESA              = str_replace("'", "", odbc_result($r, "RESA"));
        $DESCR_PAGAM       = str_replace("'", "", odbc_result($r, "DESCR_PAGAM"));
        $CODVAL            = str_replace("'", "", odbc_result($r, "CODVAL"));           // currency
        $RIFARTCL          = str_replace("'", "", odbc_result($r, "RIFARTCL"));         // customer article
        $PRZVEND           = str_replace("'", "", odbc_result($r, "PRZVEND"));          // price
        $QTORD             = str_replace("'", "", odbc_result($r, "QTORD"));            // quantity
        $NOTE              = str_replace("'", "", odbc_result($r, "NOTE"));             // remark [TS remarks]
        $DTCONSR           = str_replace("'", "", odbc_result($r, "DTCONSR"));          // delivery date
        $CAMP_PREF         = str_replace("'", "", odbc_result($r, "CAMP_PREF"));        // sample season
        $CAMP_NORD         = str_replace("'", "", odbc_result($r, "CAMP_NORD"));        // sample order
        $CAMP_NRIG         = str_replace("'", "", odbc_result($r, "CAMP_NRIG"));        // sample row no
        $ART_SOTTOP        = str_replace("'", "", odbc_result($r, "ART_SOTTOP"));       // socks model
        $TIMBR_FODERA      = str_replace("'", "", odbc_result($r, "TIMBR_FODERA"));     // pictogram
        $MARCA_SOTTOP      = str_replace("'", "", odbc_result($r, "MARCA_SOTTOP"));     // socks brand
        $MARCA_SCATOLA     = str_replace("'", "", odbc_result($r, "MARCA_SCATOLA"));    // shoe box
        $RIFORDCLI         = str_replace("'", "", odbc_result($r, "RIFORDCLI"));
        $DATAINS           = str_replace("'", "", odbc_result($r, "DATAINS"));
        $DATAUP            = str_replace("'", "", odbc_result($r, "DATAUP"));
        $CUSTOMER_APPROVED = str_replace("'", "", odbc_result($r, "CUSTOMER_APPROVED"));
        $APPROVED_DATA     = date("Y-m-d H:i:s", strtotime(str_replace("'", "", odbc_result($r, "APPROVED_DATA"))));
        $MDL_APPROVED      = str_replace("'", "", odbc_result($r, "MDL_APPROVED"));
        $TICK_DATE         = str_replace("'", "", odbc_result($r, "TICK_DATE"));
        $CUSTOMER_ORDER    = str_replace("'", "", odbc_result($r, "CUSTOMER_ORDER"));   // customer order
    
        $po_ref_no=round($NORDCLI).'/'.round($NRIGOCL);
        $entry_date=date("Y-m-d");

        $confirm_status='CONFIRMED';
        
        $old_apex_aritcle=ReturnFieldValue("tbl_article_last","apex_sales_part='$CODART'","old_apex_article");

        $outsole = ReturnFieldValue("MDL_V_CUSTOMER_ELEM_ORDER","PREFISSO='$CAMP_PREF' AND NORDCLI=$CAMP_NORD AND NRIGOCL=$CAMP_NRIG AND ID=60","CODART");
        $last =ReturnFieldValue("tbl_article_last","apex_sales_part='$CODART'","last");
        //$SEASON=$rest = substr($PREFISSO, 0,4);
        $season_year= (int)substr($PREFISSO, 0,4)-2000;
        $SEAS= substr($PREFISSO, 4,1);  

            $season="";
            if($SEAS=="I"){
                $season="AW";
            }else if($SEAS=="E"){
                $season="SS";
            }
        
        // Sample order no

        $season_year_sample=(int)substr($CAMP_PREF, 0,4)-2000;
        $SEAS_s = substr($CAMP_PREF, 4,1);  

            $season_s="";
            if($SEAS_s=="I"){
                $season_s="AW";
            }else if($SEAS_s=="E"){
                $season_s="SS";
            }

        $sample_order_no=$season_s.$season_year_sample."-".round($CAMP_NORD)."/".round($CAMP_NRIG);
        
        // Get Sample Inforamtion
        $s_query="SELECT * FROM VIEW_SAMPLE_ALL where sample_order_no='$sample_order_no'";


        $user_id = $_SESSION['SESS_MEMBER_ID'];
        $prev_order_id = 0;
        $prev_order_id = ReturnFieldValue("[tbl_serial_manage]", "", "order_id");
        $order_id = $prev_order_id + 1;
        odbc_exec($conn_db, "UPDATE [tbl_serial_manage] SET order_id=$order_id");

        $Return = odbc_autocommit($conn_db, FALSE);
        

        // Material Details Process
            $upper_leather_1='';
            $upper_leather_2='';
            $upper_leather_3='';
            $upper_leather_4='';
            $upper_leather_5='';
            $lining='';
            $lining2='';
            $outsole_article='';
            $socks='';
            
            $stampa_upper1='';
            $stampa_upper2='';
            $stampa_upper3='';
            $stampa_upper4='';
            $stampa_upper5='';
            $stampa_lining1='';
            $stampa_lining2='';
            $stampa_socks='';
            $stampa_sole='';



           if (SeekRecord("view_sample_all", "[sample_order_no]='$sample_order_no'") == false) {
                // Get material from mdl data
                $q="  SELECT 
                      [LEATHER-1], [LEATHER-2],[LEATHER-3],[LEATHER-4],[LEATHER-5], 
                                    [LINING-1], [LINING-2],
                                    [OUT SOLE], [SOCKS  MATERIAL 1]
                                    FROM (
                      SELECT p.ELEMENT, ceo.CODART MATERIAL   FROM MDL_V_CUSTOMER_ELEM_ORDER ceo LEFT OUTER JOIN tbl_part_material p on ceo.id=p.ELEM_ID_IT 
                      WHERE PREFISSO='$CAMP_PREF' AND NORDCLI=$CAMP_NORD AND NRIGOCL=$CAMP_NRIG
                      )
                      as X 
                      PIVOT ( min([MATERIAL]) for [ELEMENT] in ([LEATHER-1], [LEATHER-2], [LEATHER-3], [LEATHER-4], [LEATHER-5], 
                      [LINING-1], [LINING-2], [OUT SOLE], [SOCKS  MATERIAL 1]) ) as PVT ";

                $rm=odbc_exec($conn_db, $q);

                $upper_leather_1=odbc_result($rm,1);
                $upper_leather_2=odbc_result($rm,2);
                $upper_leather_3=odbc_result($rm,3);
                $upper_leather_4=odbc_result($rm,4);
                $upper_leather_5=odbc_result($rm,5);
                $lining=odbc_result($rm,6);
                $lining2=odbc_result($rm,7);
                $outsole_article=odbc_result($rm,8);
                $socks=odbc_result($rm,9);
                


           }else {
                $BOM_no = ReturnFieldValue("[tbl_sample_info]", "[sample_order_no]='$sample_order_no'", "isnull([BOM_no],0)");
                if ($BOM_no > 0) {

                    $sql = "    SELECT 
                            sample_order_id,sample_order_no,
                            approval,
                            remarks, remarks2, remarks3,group_no,
                            [BOM_no],[APEX_SALES_PART],[LAST],
                            [LEATHER-1], [LEATHER-2],[LEATHER-3],[LEATHER-4],[LEATHER-5], 
                            [LINING-1], [LINING-2],
                            [OUT SOLE], [SOCKS  MATERIAL 1]
                                from ( 
                                SELECT b.sample_order_id, b.sample_order_no, b.approval ,b.remarks, b.remarks2, b.remarks3,b.group_no,  a.[BOM_no],a.[APEX_SALES_PART],a.[LAST],a.[ELEMENT],a.[MATERIAL] 
                                FROM  (select bom.[BOM_no],bom.[APEX_SALES_PART],bom.[LAST],bom.[ELEMENT],bom.[MATERIAL] 
                                    from [tbl_BOM] bom 
                                    union all
                                    select s_bom.[BOM_no],s_bom.[APEX_SALES_PART],s_bom.[LAST],s_bom.[ELEMENT],s_bom.[MATERIAL] 
                                    from tbl_BOM_SAMPLE_TMP s_bom, tbl_sample_info s where s.valid=1 and s.[sample_order_no]='$sample_order_no' and s_bom.BOM_NO=s.BOM_no
                                    ) a , tbl_sample_info b 
                                where a.BOM_NO=b.BOM_no and b.bom_no='$BOM_no' and [sample_order_no]='$sample_order_no'
                                ) as X 
                                PIVOT ( min([MATERIAL]) for [ELEMENT] in ([LEATHER-1], [LEATHER-2], [LEATHER-3], [LEATHER-4], [LEATHER-5], 
                            [LINING-1], [LINING-2], [OUT SOLE], [SOCKS  MATERIAL 1]) ) as PVT ";



                $rs = odbc_exec($conn_db, $sql);
                if (!$rs) {
                    exit("Error in SQL" . $rs);
                }
                $count = odbc_num_rows($rs);
                if ($count > 0) {

                    //$sl=odbc_result($rs,"sl");        
                    $upper_Leather_1 = odbc_result($rs, "LEATHER-1");
                    $upper_Leather_2 = odbc_result($rs, "LEATHER-2");
                    $upper_Leather_3 = odbc_result($rs, "LEATHER-3");
                    $upper_Leather_4 = odbc_result($rs, "LEATHER-4");
                    $upper_Leather_5 = odbc_result($rs, "LEATHER-5");
                    $lining_1 = odbc_result($rs, "LINING-1");
                    $lining_2 = odbc_result($rs, "LINING-2");
                    $socks = odbc_result($rs, "SOCKS  MATERIAL 1");
                    $sole = odbc_result($rs, "OUT SOLE");
                    $group_no = odbc_result($rs, "group_no");

                    $qry = "SELECT  [LEATHER-1] [sLEATHER-1], [LEATHER-2] [sLEATHER-2],[LEATHER-3] [sLEATHER-3],[LEATHER-4] [sLEATHER-4],[LEATHER-5] [sLEATHER-5], 
                            [LINING-1] [sLINING-1], [LINING-2] [sLINING-2],
                            [OUT SOLE] [sOUT SOLE], [SOCKS  MATERIAL 1] [sSOCKS  MATERIAL 1]
                                    from ( 
                                    SELECT a.[ELEMENT],a.[stampa_code] 
                                    from [tbl_BOM] a where a.BOM_NO='$BOM_no'
                                    ) as X 
                                    PIVOT ( min([stampa_code]) for [ELEMENT] in ([LEATHER-1], [LEATHER-2], [LEATHER-3], [LEATHER-4], [LEATHER-5], 
                            [LINING-1], [LINING-2], [OUT SOLE], [SOCKS  MATERIAL 1]) ) as PVT";
                    $r = odbc_exec($conn_db, $qry);
                    if (odbc_num_rows($r) > 0) {
                        $stampa_upper1 = odbc_result($r, "sLEATHER-1");
                        $stampa_upper2 = odbc_result($r, "sLEATHER-2");
                        $stampa_upper3 = odbc_result($r, "sLEATHER-3");
                        $stampa_upper4 = odbc_result($r, "sLEATHER-4");
                        $stampa_upper5 = odbc_result($r, "sLEATHER-5");
                        $stampa_lining1 = odbc_result($r, "sLINING-1");
                        $stampa_lining2 = odbc_result($r, "sLINING-2");
                        $stampa_socks = odbc_result($r, "sSOCKS  MATERIAL 1");
                        $stampa_sole = odbc_result($r, "sOUT SOLE");
                    }

                }

            }
        }

        $ANTI_MOULD_STICKER= ReturnFieldValue("tbl_cust_ANTI_MOULD_STICKER","cust_code='$cust_code'","ANTI_MOULD_STICKER");

        if($CODVAL=="EUR")
            $CODVAL="EURO";

         $o_query="INSERT INTO [dbo].[tbl_order]
           ([order_id]   ,[cust_code]  ,[cust_name]
           ,[cust_po_no]  ,[po_ref_no]
           ,[order_receive_date],[cd_date]
           ,[confirm_status]           ,[cust_item_no]
           ,[apex_sales_part]           ,[old_apex_aritcle]
           ,[last]           ,[apex_code]
           ,[agent_responsible]
           ,[im_status]           ,[order_status]
           ,[totalqty]           ,[price] ,[actual_price]          ,[currency]
           ,[user_id]
           ,[entry_date]           ,[sample_order_no]
           ,[cust_po_date]           ,[ord_season]           ,[ord_season_year]
           ,[SOCKS_LABEL]           ,[SHOE_BOX]
           ,[PICTOGRAM_INFO]           ,[TS_REMARKS]
           ,[shipment_mode]
           ,[ANTI_MOULD_STICKER]
            ,upper_leather_1            ,upper_leather_2
            ,upper_leather_3            ,upper_leather_4
            ,upper_leather_5
            ,socks
            ,lining            ,lining2
            ,outsole_article
            ,stampa_upper1            ,stampa_upper2
            ,stampa_upper3            ,stampa_upper4
            ,stampa_upper5
            ,stampa_lining1            ,stampa_lining2
            ,stampa_socks
            ,stampa_sole
           ,[PREFISSO]           ,[NORDCLI]           ,[NRIGOCL]
           ,[Priority])
     VALUES
            ('$order_id'   ,'$cust_code'  ,'$cust_name'
           ,'$CUSTOMER_ORDER'  ,'$po_ref_no'
           ,'$entry_date','$DTCONSR'
           ,'$confirm_status'           ,'$RIFARTCL'
           ,'$CODART'           ,'$old_apex_aritcle'
           ,'$last'           ,'$apex_code'
           ,'$agent'
           ,'PLANNED'           ,1
           , $QTORD           ,$PRZVEND ,$PRZVEND           ,'$CODVAL'
           ,'$user_id'
           ,'$entry_date'           ,'$sample_order_no'
           ,'$DTCONSR'           ,'$season'           ,$season_year
           ,'$MARCA_SOTTOP'           ,'$MARCA_SCATOLA'
           ,'$TIMBR_FODERA'           ,'$NOTE'
           ,'SEA' 
           ,'$ANTI_MOULD_STICKER'
            ,'$upper_leather_1'            ,'$upper_leather_2'
            ,'$upper_leather_3'            ,'$upper_leather_4'
            ,'$upper_leather_5'
            ,'$socks'
            ,'$lining'
            ,'$lining2'
            ,'$outsole_article'
            ,'$stampa_upper1'            ,'$stampa_upper2'
            ,'$stampa_upper3'            ,'$stampa_upper4'
            ,'$stampa_upper5'
            ,'$stampa_lining1'            ,'$stampa_lining2'
            ,'$stampa_socks'
            ,'$stampa_sole'
           ,'$PREFISSO'           ,'$NORDCLI'           ,'$NRIGOCL'
            ,'NORMAL')";

           odbc_exec($conn_db, $o_query);




           // Size wise quantity

                    $size29 = 0;
                    $size30 = 0;

                    $size31 = 0;
                    $size32 = 0;
                    $size33 = 0;
                    $size34 = 0;
                    $size35 = 0;
                    $size36 = 0;
                    $size37 = 0;
                    $size38 = 0;
                    $size39 = 0;
                    $size40 = 0;
                    $size41 = 0;
                    $size42 = 0;
                    $size43 = 0;
                    $size44 = 0;
                    $size45 = 0;
                    $size46 = 0;
                    $size47 = 0;
                    $size48 = 0;
                    $size49 = 0;

        $Qquery=" SELECT [CODMIS]
      ,[QUANT]
  FROM [AFLDB].[dbo].[View_MDL_V_CUSTOMER_QUANT_ORDER]
  WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL and CODMIS not in(17,49,12.5)
  order by CODMIS";

        $q=odbc_exec($conn_db, $Qquery);
        $size_region = "EUR";
        $s=29;
        $sr=0;
        $fields="";

        while (odbc_fetch_row($q)) {
          $fields.="[".odbc_result($q, "CODMIS")."],";

            $sr=odbc_result($q,1);

            if($sr<18){
               $sr= sizeUS2EUR($sr);
            }
            $sr=round($sr);
   
            ${"size".$sr}=odbc_result($q,2);


        }



        if($sr<18){
            $size_region="US";            
        }


                    $query = "INSERT INTO tbl_order_quantity (order_id, price, size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) VALUES($order_id, $PRZVEND, $size29, $size30, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,$QTORD,'$size_region')";
                    odbc_exec($conn_db, $query);




 $fields=rtrim($fields,",");

 $qty_assort="SELECT 
               [ID_PROGR]
              ,[RIFID]
              ,[NCOLLI]
              ,[TOT]
              ,[TPIMB]
              , $fields
                FROM
                (
                    SELECT     bt.[NCOLLI]
                              ,bt.[ID_PROGR]
                              ,bt.[TOT]
                              ,bt.[RIFID], br.[QUANT],br.[CODMIS], br.[TPIMB]
                      FROM MDL_V_CUSTOMER_IMBT_ORDER bt, [View_MDL_V_CUSTOMER_IMBR_ORDER] br 
                    where bt.PREFISSO='$PREFISSO' AND bt.NORDCLI= $NORDCLI and bt.NRIGOCL=$NRIGOCL 
                    AND bt.ID_PROGR=br.ID_PROGR AND bt.PREFISSO=br.PREFISSO and bt.NORDCLI=br.NORDCLI and bt.NRIGOCL=br.NRIGOCL
                    and br.CODMIS not in(17,49,12.5) 

                ) as SourceTable
                PIVOT
                (
                    MAX(QUANT) FOR CODMIS in($fields)
                ) as PivotTable  ORDER BY [ID_PROGR]";

        $qa=odbc_exec($conn_db, $qty_assort);
        $f=odbc_num_fields($qa);

        $package='';
        $asSize="";
        $values="";
            while (odbc_fetch_row($qa)) {
                $RIFID=odbc_result($qa,"RIFID");
                $ID_PROGR=round(odbc_result($qa,"ID_PROGR"));
                $total_carton=round(odbc_result($qa, "NCOLLI"));
                $ttl_qty=round(odbc_result($qa, "TOT"));
                $assort_type=odbc_result($qa, "TPIMB");
                $prsperqty=ceil($ttl_qty/$total_carton);
                $asSize="";
                for($i=6;$i<=$f;$i++){
                    $fld=odbc_field_name($qa, $i);
                    if($fld<18){
                       $fld= sizeUS2EUR($fld);
                    }
                    $fld=round($fld);

                    $asSize.="[qty_pa".$fld."],";
                    $values.=odbc_result($qa,$i).",";
                }
                $asSize.="[ass_seq],[ass_code],[pair_per_carton],[carton_qty],[pair_qty],[order_id],[assort_type]";
                $values.="$ID_PROGR,'$RIFID',$prsperqty,$total_carton,$ttl_qty,$order_id,'$assort_type'),(";

            }
    $values=rtrim($values,",(");


    $sql_str="INSERT INTO tbl_packing_assortment ($asSize) VALUES (".$values;

    odbc_exec($conn_db,$sql_str);
            


            
        if(!odbc_error()){
            odbc_commit($conn_db);

            return $order_id;

        }else{
            odbc_rollback($conn_db);
        }

        odbc_close($conn_db);
}


function sizeUS2EUR ($number){
        if($number==3.0){
            $number=25;
        }
		else if($number==3.5){
            $number=26;
        }else if($number==4){
            $number=27;
        }else if($number==4.5){
            $number=28;
        }else if($number==5.0){
            $number=29;
        }else if($number==5.5){
            $number=30;
        }else if($number==6.0){
            $number=31;
        }else if($number==6.5){
            $number=32;
        }else if($number==7.0){
            $number=33;
        }else if($number==7.5){
            $number=34;
        }else if($number==8){
            $number=35;
        }else if($number==8.5){
            $number=36;
        }else if($number==9){
            $number=37;
        }else if($number==9.5){
            $number=38;
        }else if($number==10){
            $number=39;
        }else if($number==10.5){
            $number=40;
        }else if($number==11){
            $number=41;
        }else if($number==11.5){
            $number=42;
        }else if($number==12){
            $number=43;
        }else if($number==13){
            $number=44;
        }else if($number==14){
            $number=45;
        }else if($number==15){
            $number=46;
        }else if($number==16){
            $number=47;
        }else if($number==17){
            $number=48;
        }
        /*
        $search_array=array("6.0", "6.5", "7.0", "7.5", "8.0", "8.5", "9.0", "9.5", "10.0", "10.5", "11.0","11.5","12.0","13.0","14.0","15.0","16.0","17.0");
        $replace_array=  array("31", "32", "33", "34", "35", "36", "37", "38", "39", "40","41", "42", "43", "44", "45", "46", "47", "48");
        $en_number = str_replace($search_array, $replace_array, $number);*/
        return $number;
}


function sizeEUR2US ($number){
    if($number==25){
        $number=3.0;
    }else if ($number==26){
        $number=3.5;
    }else if($number==27){
        $number=4.0;
    }else if($number==28){
        $number=4.5;
    }
	else if ($number==29){
        $number=5.0;
    }else if($number==30){
        $number=5.5;
    }else if($number==31){
        $number=6.0;
    }else if($number==32){
        $number=6.5;
    }else if($number==33){
        $number=7.0;
    }else if($number==34){
        $number=7.5;
    }else if($number==35){
        $number=8;
    }else if($number==36){
        $number=8.5;
    }else if($number==37){
        $number=9;
    }else if($number==38){
        $number=9.5;
    }else if($number==39){
        $number=10;
    }else if($number==40){
        $number=10.5;
    }else if($number==41){
        $number=11;
    }else if($number==42){
        $number=11.5;
    }else if($number==43){
        $number=12;
    }else if($number==44){
        $number=13;
    }else if($number==45){
        $number=14;
    }else if($number==46){
        $number=15;
    }else if($number==47){
        $number=16;
    }else if($number==48){
        $number=17;
    }
    /*
    $search_array=array("6.0", "6.5", "7.0", "7.5", "8.0", "8.5", "9.0", "9.5", "10.0", "10.5", "11.0","11.5","12.0","13.0","14.0","15.0","16.0","17.0");
    $replace_array=  array("31", "32", "33", "34", "35", "36", "37", "38", "39", "40","41", "42", "43", "44", "45", "46", "47", "48");
    $en_number = str_replace($search_array, $replace_array, $number);
  */
    return $number;
}

function changed_order_list_from_mdl(){
    ?>


    <div id="mdl_srf_material_change_details" style="display:none">
    </div>        
    <div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
            <li><a href="home_ib.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>      
            <li>
                <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
            </li>
        </ul>
    </div>
 <form method="post" action="home_ib.php">
    <div class="main-area"> 
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>CHANGED ORDER</h4>
                </div>
            </div>      

            <input type="hidden" id="sql" name="sql" value="new_MDL_customer_order_select_submit">
            <input type="hidden" name="action" value="Save">
            <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

            
            <div class="row-fluid">
                <div class="col-md-3">
                    
                           
                    <div class="widget">
                        <div class="widget-title">
                            Search MDL Order Change List
                        </div>
                        <div class="padded table-responsive">
                                <input type="hidden" name="sql" value="changed_order_list_from_mdl_submit">
                                <input type="hidden" name="user_from_id" value="<?php echo uniqid();?>">

                                <label>Season</label>
                                <select name="season" class="input-mini">
                                    <option value="IAPEX">AW</option>
                                    <option value="EAPEX">SS</option>
                                </select>
                                
                                <select name="season_year"  class="input-mini">
                                    <?php

                                        for($i=date("Y")+1; $i>=2018;$i--){
                                            echo '<option value="'.$i.'">'.($i-2000).'</option>';
                                        }
                                    ?>
                                </select>

                          
                        </div>
                        <div class="panel-footer">
                            <button type="submit" class="btn btn-default" >Submit</button>
                        </div>
                    </div>
                    

                   
                </div>
            </div>
        </div>
    </div>
 </form>
    <?php

}

function changed_order_list_from_mdl_submit(){

    include "admin/connection.php";
    $user_id=$_SESSION["SESS_MEMBER_ID"];
    $season=$_POST['season'];
    $season_year=$_POST['season_year'];

    $sql="SELECT bi.* FROM [MDL_V_CUSTOMER_ORDER] chk 
    LEFT OUTER JOIN tbl_order bi ON chk.PREFISSO=bi.PREFISSO AND chk.NORDCLI=bi.NORDCLI AND chk.NRIGOCL=bi.NRIGOCL 
    LEFT OUTER JOIN MDL_CUSTOMER_MAP cm
            on chk.CLIFOR_CODCF=cm.CODCF
    WHERE  bi.PREFISSO IS NOT NULL AND isnull(chk.checked,0)=0 AND chk.PREFISSO ='".$season_year.$season."'
    AND cm.cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='$user_id')
    ";

    // and chk.RAGSOC=cm.RAGSOC

    $r=odbc_exec($conn_db, $sql);
    ?>

    <div id="MDL_srf_material_change_details" style="display:none">
    </div>      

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
                            <h4>CHANGED ORDER</h4>
                        </div>
                    </div>      

                    <input type="hidden" id="sql" name="sql" value="new_MDL_customer_order_select_submit">
                    <input type="hidden" name="action" value="Save">
                    <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />

                    
                    <div class="row-fluid">
                        <div class="col-md-12">
                            <div class="widget">
                                <div class="widget-title">
                                    MDL Changed Order 
                                </div>
                                <div class="padded table-responsive">
                                    <form method="post" action="home.php">
                                        <input type="hidden" name="sql" value="new_mdl_srf_list_submit">
                                        <input type="hidden" name="user_from_id" value="<?php echo uniqid();?>">
                                        <table class="table table-bordered table-condensed" >
                                            <thead>
                                                <tr>
                                                    <th>CHANGE INFO</th>
                                                    <th>PO REF NO</th>
                                                    <th>ORDER ID</th>
                                                    <th>CUSTOMER</th>
                                                    <th>PO NO</th>
                                                    <th>APEX SALES PART</th>
                                                    <th>LAST</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i=0;
                                                    while (odbc_fetch_row($r)) {
                                                        $i++;
                                                        $PREFISSO=odbc_result($r,"PREFISSO");
                                                        $NRIGOCL=odbc_result($r,"NRIGOCL");
                                                        $NORDCLI=odbc_result($r,"NORDCLI");
                                                        
                                                        echo '<tr id="'.$i.'">

                                                                
                                                                <td><button type="button" class="btn btn-primary btn_cng_dtls"><i class="fa fa-info"></i></button></td>

                                                                <td>'.odbc_result($r,"PREFISSO").'-'.round(odbc_result($r,"NORDCLI")).'/'.round(odbc_result($r,"NRIGOCL")).'
                                                                    <input type="hidden" class="PREFISSO" name="PREFISSO'.$i.'" value="'.odbc_result($r,"PREFISSO").'" disabled>
                                                                    <input type="hidden" class="NORDCLI" name="NORDCLI'.$i.'" value="'.odbc_result($r,"NORDCLI").'" disabled>
                                                                    <input type="hidden" class="NRIGOCL" name="NRIGOCL'.$i.'" value="'.odbc_result($r,"NRIGOCL").'" disabled>
                                                                    
                                                                </td>
                                                                <td>'.odbc_result($r,"order_id").'</td>
                                                                <td>'.odbc_result($r,"cust_name").'</td>
                                                                <td>'.odbc_result($r,"cust_po_no").'</td>
                                                                <td>'.odbc_result($r,"apex_sales_part").'</td>
                                                                <td>'.odbc_result($r,"last").'</td>                  
                                                                
                                                             </tr>';

                                                    }
                                                ?>
                                            </tbody>
                                        </table>

                                    </form>
                                    </div>
    </div>
    </div>
    <script type="text/javascript">
        $("document").ready(function(){

            $("body").on("click",".btn_cng_dtls",function(){
                var PREFISSO=   $(this).closest("tr").find(".PREFISSO").val();
                var NORDCLI=    $(this).closest("tr").find(".NORDCLI").val();
                var NRIGOCL=    $(this).closest("tr").find(".NRIGOCL").val();

                $.ajax({
                    url:"include/order/mdl_order_process.php",
                    data:{token:"show_mdl_order_change_details",PREFISSO:PREFISSO,NORDCLI:NORDCLI, NRIGOCL:NRIGOCL},
                    success:function(result){

                    
                        var d_height=$(".main-area").height();

                      //  $("#MDL_srf_material_change_details").html(result).show();
                        
                        $("#MDL_srf_material_change_details").html(result).dialog({
                            height: d_height-20,
                            width: 'auto',
                            modal: true,
                            title: "Change Details",
                            potition: "center"
                        });
                    }
                })

                
            })

        $("body").on("click",".user_checked",function(){
                var PREFISSO=   $(this).closest("tr").find(".PREFISSO").val();
                var NORDCLI=    $(this).closest("tr").find(".NORDCLI").val();
                var NRIGOCL=    $(this).closest("tr").find(".NRIGOCL").val();
                var whichtr= $(this).closest("tr");
                if(confirm("Do you have make the change??")==true){
                $.ajax({
                    url:"include/order/mdl_order_process.php",
                    data:{token:"mdl_srf_change_checked",PREFISSO:PREFISSO,NORDCLI:NORDCLI, NRIGOCL:NRIGOCL},
                    success:function(result){
                        result=result.trim();
                        if(result=="1"){
                                whichtr.remove();
                        }
                    
                    }
                })
        
                }
            })
        });
    </script>
    <?php
}


function mdl_order_change_details($PREFISSO,$NORDCLI,$NRIGOCL) {


    $packing_assortment=0;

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

                $q_param='<input type="hidden" name="PREFISSO" value="'.$PREFISSO.'">';
                $q_param.='<input type="hidden" name="NORDCLI" value="'.$NORDCLI.'">';
                $q_param.='<input type="hidden" name="NRIGOCL" value="'.$NRIGOCL.'">';


                if(file_exists("admin/connection.php")){
                    include("admin/connection.php");
                }else if(file_exists("../admin/connection.php")){
                    include("../admin/connection.php");
                }else{
                    include("../../admin/connection.php");
                }

            $user_id ='';// $_SESSION['SESS_MEMBER_ID'];

            $sql = "SELECT 
            co.PREFISSO,    co.NORDCLI,    co.NRIGOCL,     co.RAGSOC,
            co.CODART, 
            case when co.CODVAL='EUR' then 'EURO' else co.CODVAL end CODVAL,     co.RIFARTCL,
            co.PRZVEND,    co.QTORD,    co.NOTE,    co.DTCONSR,      
                co.TIMBR_FODERA,    co.MARCA_SOTTOP,    
            co.MARCA_SCATOLA,  

           co.CUSTOMER_ORDER, c.cust_code, 
            c.cust_name, c.agent_responsible, c.apex_code
    FROM MDL_V_CUSTOMER_ORDER co 
    LEFT OUTER JOIN MDL_CUSTOMER_MAP cm on cm.CODCF=co.CLIFOR_CODCF
    LEFT OUTER JOIN tbl_customer c on c.cust_code=cm.cust_code
    where co.PREFISSO='$PREFISSO' AND co.NORDCLI=$NORDCLI AND co.NRIGOCL=$NRIGOCL";
    
    $s=odbc_exec($conn_db, $sql);
    $s2=odbc_exec($conn_db, $sql);
 
    
        
    $sql_tbl_order="
                SELECT
                    PREFISSO,    NORDCLI,    NRIGOCL,      cust_name RAGSOC,  
                    apex_sales_part [Apex Sales Part],
                    currency [Currency], cust_item_no [Customer Item No],    
                    price [Price],    totalqty [Quantty],    TS_REMARKS [TS Remarks],   CONVERT(char(10),cd_date,126)  [CD Date],    
                        PICTOGRAM_INFO [Pictogram Info],    SOCKS_LABEL [Socks Brand],    
                    SHOE_BOX [Shoe Box],
                    cust_po_no CUSTOMER_ORDER, cust_code, 
                    cust_name, agent_responsible, apex_code
                FROM tbl_order 
                where PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL
                ";

    $o=odbc_exec($conn_db, $sql_tbl_order);

  echo  $f=odbc_num_fields($s2);
    $row="";
    for($i=1;$i<=$f;$i++){
        
        if(odbc_result($s,$i)!=odbc_result($o,$i)){

            $string_old = odbc_result($o,$i);
            $string_new = odbc_result($s,$i);
            $diff = get_decorated_diff($string_old, $string_new);
            $row.='<tr>
            <tr><td><input type="checkbox" name="defect_change_field[]" value="'.odbc_field_name($s, $i).'"></td>     
                    <th>'.odbc_field_name($o, $i).'</th>
                    <td style="color:green">'.$diff['new'].'</td>
                    <td style="color:red">'.$diff['old'].'</td>
            </tr>';
        }
    }


    /** Start Size Assortment **/


    $qr1="  SELECT distinct [CODMIS] FROM (
                SELECT [CODMIS] FROM
                  MDL_V_CUSTOMER_QUANT_ORDER
                  WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL
                  UNION ALL
                   select [CODMIS] FROM
                  MDL_V_CUSTOMER_QUANT_ORDER_CHK
                  WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL
          ) X ORDER BY [CODMIS]
          ";

 $rs = odbc_exec($conn_db, $qr1);
 $columns="";
    while (odbc_fetch_row($rs)) {
        $val = odbc_result($rs, 'CODMIS');
        $columns.= "[" . $val . "],";
    }


    $columns = rtrim($columns, ",");

  $sq = "SELECT [PREFISSO] ,[NORDCLI],[NRIGOCL],[NCOLLI],[TOT], $columns  
              from (
                      SELECT [PREFISSO]
                      ,[NORDCLI]
                      ,[NRIGOCL]
                      ,[CODMIS]
                      ,[NPOS]
                      ,[NCOLLI]
                      ,[TOT]
                  FROM [MDL_V_CUSTOMER_QUANT_ORDER]
                  WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL 
            ) as X
            PIVOT (
            max(NPOS)
            for CODMIS in ($columns)
            ) as PVT;
        ";

          $sq = "SELECT [PREFISSO] ,[NORDCLI],[NRIGOCL], $columns  
              from (
                      SELECT [PREFISSO]
                      ,[NORDCLI]
                      ,[NRIGOCL]
                      ,[CODMIS]
                      ,[NPOS]
                     
                      
                  FROM [MDL_V_CUSTOMER_QUANT_ORDER]
                  WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL 
            ) as X
            PIVOT (
            max(NPOS)
            for CODMIS in ($columns)
            ) as PVT;
        ";

        $q=odbc_exec($conn_db, $sq);
        $q2=odbc_exec($conn_db, $sq);
    

   $sq2 = "SELECT [PREFISSO] ,[NORDCLI],[NRIGOCL], $columns  
              from (
                      SELECT [PREFISSO]
                      ,[NORDCLI]
                      ,[NRIGOCL]
                      ,[CODMIS]
                      ,[NPOS]
                  FROM [AFLDB].[dbo].[MDL_V_CUSTOMER_QUANT_ORDER_CHK]
                  WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL 
            ) as X
            PIVOT (
            max(NPOS)
            for CODMIS in ($columns)
            ) as PVT;
        ";


    $c=odbc_exec($conn_db, $sq2);

    $f=odbc_num_fields($q2);

    //echo $i;

    /*<input type="checkbox" name="defect_change_field[]" value="'.odbc_field_name($s, $i).'" checked="checked">*/
    $flds='
    
    <table class="table-bordered">
    <tr>
    <td colspan="'.($f+1).'">
        <input type="checkbox" name="size_assort" value="size_assort" checked="checked"> SIZE ASSORTMENT </td></tr>
    <tr><td>SIZE</td>';
    for($ii=1;$ii<=$f;$ii++){
        if(odbc_result($q,$ii)==odbc_result($c,$ii)){
            $flds.= '<td>'.odbc_field_name($q, $ii).'</td>';
        }
    }
    $flds.="</tr>";

    $flds.='<tr><td style="color:green">NEW</td>';
    for($ii=1;$ii<=$f;$ii++){
        if(odbc_result($q,$ii)==odbc_result($c,$ii)){
            $flds.= '<td style="color:green; width:50px"><ins style="background-color:#ccffcc">'.odbc_result($q, $ii).'</ins></td>';
        }
    }
    $flds.="</tr>";

    $flds.='<tr><td style="color:red">OLD</td>';
    for($ii=1;$ii<=$f;$ii++){
        if(odbc_result($q,$ii)==odbc_result($c,$ii)){
            $flds.= '<td style="color:red"><del style="background-color:#ffcccc">'.odbc_result($c, $ii).'</del></td>';
        }
    }
    $flds.="</tr></table>";



 $m_q="SELECT [CODMIS],[QUANT] FROM
              view_MDL_V_CUSTOMER_QUANT_ORDER
              WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL AND CODMIS not in(17,49,12.5)";

    $mr=odbc_exec($conn_db, $m_q);
    $mdl_size_qty=array();

    for($s=25;$s<49;$s++){
       $mdl_size_qty[$s]=0;
    }

    $sizeregion="EUR";

    while (odbc_fetch_row($mr)) {
        $siz=odbc_result($mr,"CODMIS");
         if($siz<18){
                $sizeregion="US";            
            }
        $size=round(sizeUS2EUR($siz));
    $mdl_size_qty[$size]=round(odbc_result($mr,"QUANT"));    
    }

    $q_o="SELECT q.* FROM tbl_order_quantity q, tbl_order o where o.order_id=q.order_id AND o.PREFISSO='$PREFISSO' AND o.NORDCLI=$NORDCLI AND o.NRIGOCL=$NRIGOCL";

    $qr=odbc_exec($conn_db, $q_o);

    $oms_size_qty=array();

    for($s=25;$s<49;$s++){
           $oms_size_qty[$s]=0;
        }

        for($s=29;$s<49;$s++){
           $oms_size_qty[$s]=odbc_result($qr, "size".$s);
        }

    $size_row="";
    $new_ord_data="";
    $old_ord_data="";

    $size_assortment=0;

    for($s=25;$s<49;$s++){

        $sa=$s;

        if($sizeregion=="US")
            $sa=sizeEUR2US($s);

            $size_row.="<th>".$sa."</th>";

            $sm=$mdl_size_qty[$s];
            $om=$oms_size_qty[$s];

                if($sm!=$om){
                    $size_assortment=1;
                    $new_ord_data.='<td style="width:50px"><ins style="background-color:#ccffcc">'.$mdl_size_qty[$s].'</ins></td>';
                    $old_ord_data.='<td style="width:50px"><del style="background-color:#ffcccc">'.$oms_size_qty[$s].'</del></td>';
                }else{
                    $new_ord_data.="<td>".$mdl_size_qty[$s]."</td>";
                    $old_ord_data.="<td>".$oms_size_qty[$s]."</td>";
                }            
    }

    $assort='<input type="checkbox" name="size_assort" checked >Size Assortment
            <table class="table table-bordered">
            <thead>
            <tr><th></th>'.$size_row.'</tr>
            </thead>
            <tbody>
            <tr><td>New Data</td>'.$new_ord_data.'</tr>
            <tr><td>Old Data</td>'.$old_ord_data.'</tr>
            </tbody>
            </table>';


    /**Size Assortment End **/


    ///Packing Assortment start

    $m_pq=" SELECT bt.[NCOLLI]
              ,bt.[ID_PROGR]
              ,bt.[TOT]
              ,bt.[RIFID], br.[QUANT],br.[CODMIS]
          FROM MDL_V_CUSTOMER_IMBT_ORDER bt, [View_MDL_V_CUSTOMER_IMBR_ORDER] br 
            where
            bt.PREFISSO='$PREFISSO' AND bt.NORDCLI= $NORDCLI and bt.NRIGOCL=$NRIGOCL 
            AND bt.ID_PROGR=br.ID_PROGR AND bt.PREFISSO=br.PREFISSO and bt.NORDCLI=br.NORDCLI and bt.NRIGOCL=br.NRIGOCL
            and br.CODMIS not in(17,49,12.5) ";

    $ms=odbc_exec($conn_db, $m_pq);
    $mdl_size_qty=array();

   /* for($s=31;$s<49;$s++){
       $mdl_size_qty[$s]=0;
    }*/

    $sizeregion="EUR";

    $mdl_pack_size_qty=array();

    while (odbc_fetch_row($ms)) {

        $siz=odbc_result($ms,"CODMIS");
         if($siz<18){
                $sizeregion="US";            
            }
        $seq=round(odbc_result($ms, "ID_PROGR"));
        $RIFID=odbc_result($ms, "RIFID");

        $s_row=$seq."#~#".$RIFID;

        $size=round(sizeUS2EUR($siz));
        $mdl_pack_size_qty[$s_row][$size]=round(odbc_result($ms,"QUANT"));
        $mdl_pack_size_qty[$s_row]["CQ"]=round(odbc_result($ms,"NCOLLI"));
        $mdl_pack_size_qty[$s_row]["TQ"]=round(odbc_result($ms,"TOT"));

    }


    $o_pq="SELECT p.* FROM tbl_packing_assortment p, tbl_order o WHERE p.order_id=o.order_id AND o.PREFISSO='$PREFISSO' AND o.NORDCLI=$NORDCLI AND o.NRIGOCL=$NRIGOCL";

    $opq=odbc_exec($conn_db, $o_pq);

    while (odbc_fetch_row($opq)) {
        
         $a_size_qty=array();

        $ass_code=odbc_result($opq, "ass_code");
        $ass_seq=odbc_result($opq, "ass_seq");

        $CQ=odbc_result($opq, "carton_qty");
        $TQ=odbc_result($opq, "pair_qty");

     $s_row=$ass_seq."#~#".$ass_code;

        for($s=25;$s<49;$s++){
               $a_size_qty[$s]=0;
            }

            for($s=25;$s<49;$s++){
                $qt=0;
                if(odbc_result($opq, "qty_pa".$s))
                    $qt=odbc_result($opq, "qty_pa".$s);

               $a_size_qty[$s]=$qt;
            }
     $oms_pack_size_qty[$s_row]=$a_size_qty;

     $oms_pack_size_qty[$s_row]["CQ"]=$CQ;
     $oms_pack_size_qty[$s_row]["TQ"]=$TQ;

    }

     $tbl_p_a="";
    //print_r($mdl_pack_size_qty);
    //print_r($oms_pack_size_qty);
    if(isset($oms_pack_size_qty)){

        $tbl_p_a= '
        <input type="checkbox" name="packing_assort" checked >Packing Assortment
        <table class="table table-bordered">
            <thead>
            <tr><th rowspan=2>Assort</th>
            <th colspan=2>No. of Carton</th>
            <th colspan=2>Total Qty</th>
            ';
            for($s=25;$s<49;$s++){
               $tbl_p_a.='<th colspan=2>'.$s.'</th>';
            }
            $tbl_p_a.= ' </tr><tr>';

               $tbl_p_a.= '<th>O</th>';
               $tbl_p_a.= '<th>M</th>';
               $tbl_p_a.= '<th>O</th>';
               $tbl_p_a.= '<th>M</th>';
             for($s=25;$s<49;$s++){
               $tbl_p_a.= '<th>O</th>';
               $tbl_p_a.= '<th>M</th>';
            }
                
          $tbl_p_a.='  </tr>
            </thead>
            <tbody>';


        $drff_array=array_merge_recursive($oms_pack_size_qty, $mdl_pack_size_qty);
        foreach ($drff_array as $key => $value) {
            
            $o=$oms_pack_size_qty[$key];
            $m=$mdl_pack_size_qty[$key];

            $codes = explode("#~#", $key);

            $tbl_p_a.= '<tr><td>'.$codes[1].'</td>';
            if($o["CQ"]!=$m["CQ"]){
              $tbl_p_a.= '<td><del style="background-color:#ffcccc">'.$o["CQ"].'</del></td>
        <td><ins style="background-color:#ccffcc">'.$m["CQ"].'</ins></td>';
            }else{
               $tbl_p_a.= '<td>'.$o["CQ"].'</td>
            <td>'.$m["CQ"].'</td>';
            }

            if($o["TQ"]!=$m["TQ"]){
              $tbl_p_a.= '<td><del style="background-color:#ffcccc">'.$o["TQ"].'</del></td>
        <td><ins style="background-color:#ccffcc">'.$m["TQ"].'</ins></td>';
            }else{
               $tbl_p_a.= '<td>'.$o["TQ"].'</td>
            <td>'.$m["TQ"].'</td>';
            }

            if($o["CQ"]!=$m["CQ"]){
               $packing_assortment=1; 
            }

            if($o["TQ"]!=$m["TQ"]){
               $packing_assortment=1; 
            }
            
             for($s=25;$s<49;$s++){

                $ld=(isset($m[$s])?$m[$s]:"0");
                $ms=$o[$s];

                if($ld!=$ms){
                    $packing_assortment=1;
                    $tbl_p_a.='<td ><del style="background-color:#ffcccc">'.$ms.'</del></td>
                    <td ><ins style="background-color:#ccffcc">'.$ld.'</ins></td>';
                }else{
                    $tbl_p_a.='<td>'.$ms.'</td><td>'.$ld.'</td>';
                }
            }

            $tbl_p_a.'</tr>';
        }
  

    $tbl_p_a.='
            </tbody>
        </table>';
  }

    //print_r($drff_array);
    /*    echo '<pre>';
    echo '</pre>';
    */
    // packing assortment end

    // echo $tbl_p_a;

        if($row!="" || $size_assortment==1 || $packing_assortment==1){
            echo '<form method="POST" action="home_ib.php">
                    <input type="hidden" name="sql" value="mdl_order_change_submit">
                    <input type="hidden" name="user_from_id" value="'. uniqid().'">
                    <input type="hidden" name="PREFISSO" value="'. $PREFISSO.'">
                    <input type="hidden" name="NORDCLI" value="'. $NORDCLI.'">
                    <input type="hidden" name="NRIGOCL" value="'. $NRIGOCL.'">
                    <button type="submit" class="btn btn-success pull-right">Get Change</button>';

             if($row!=""){
            echo '<table class="table table-bordered table-condensed">
                    <td>Effect</td>
                        <th></th>
                        <th style="color:green">MDL NEW </th>
                        <th style="color:blue">OMS CURRENT DATA </th>
                    </tr>'.$row.'</table>';
            }
            
            //echo $flds;
            
            if($packing_assortment==1){
                echo $tbl_p_a;// $q_param;
            }

            if($size_assortment==1){
                echo $assort;
            }

            echo '</form>';
        }
}


function mdl_order_change_submit(){
    include("admin/connection.php");
    odbc_autocommit($conn_db,false);

  $set_value="";

        if(isset($_POST["defect_change_field"])){

          
            foreach ($_POST["defect_change_field"] as $key => $value) {
             $field=$_POST["defect_change_field"][$key];

             /*if($field== "CODART"){ $set_value.=", ord.apex_sales_part=co.CODART"; }
             if($field== "CODVAL"){ $set_value.=", ord.currency=co.CODVAL"; }
             if($field== "RIFARTCL"){ $set_value.=",ord.cust_item_no= co.RIFARTCL"; }
             if($field== "PRZVEND"){ $set_value.=",ord.price= co.PRZVEND"; }
             if($field== "QTORD"){ $set_value.=", ord.totalqty=co.QTORD"; }
             if($field== "NOTE"){ $set_value.=", ord.ts_remarks=co.NOTE"; }
             if($field== "DTCONSR"){ $set_value.=", ord.cd_date= co.DTCONSR"; }
             if($field== "CUSTOMER_ORDER"){ $set_value.=", ord.cust_po_no= co.CUSTOMER_ORDER"; }*/

            if($field== "PREFISSO"){ $set_value.=", ord.PREFISSO=co.PREFISSO"; }
            if($field== "NORDCLI"){ $set_value.=", ord.NORDCLI=co.NORDCLI"; }
            if($field== "NRIGOCL"){ $set_value.=", ord.NRIGOCL=co.NRIGOCL"; }
            if($field== "RAGSOC"){ $set_value.=", ord.cust_name=co.RAGSOC"; }
            if($field== "CODART"){ $set_value.=", ord.apex_sales_part=co.CODART"; }
            if($field== "CODVAL"){ $set_value.=", ord.currency=co.CODVAL"; }
            if($field== "RIFARTCL"){ $set_value.=", ord.cust_item_no=co.RIFARTCL"; }
            if($field== "PRZVEND"){ $set_value.=", ord.Price=co.PRZVEND"; }
            if($field== "QTORD"){ $set_value.=", ord.totalqty=co.QTORD"; }
            if($field== "NOTE"){ $set_value.=", ord.TS_REMARKS=co.NOTE"; }
            if($field== "DTCONSR"){ $set_value.=", ord.CD_Date=co.DTCONSR"; }
            if($field== "ART_SOTTOP"){ $set_value.=", ord.SOCKS_LABEL=co.ART_SOTTOP"; }
            if($field== "TIMBR_FODERA"){ $set_value.=", ord.PICTOGRAM_INFO=co.TIMBR_FODERA"; }
            if($field== "MARCA_SOTTOP"){ $set_value.=", ord.SOCKS_LABEL=co.MARCA_SOTTOP"; }
            if($field== "MARCA_SCATOLA"){ $set_value.=", ord.SHOE_BOX=co.MARCA_SCATOLA"; }
            if($field== "CUSTOMER_ORDER"){ $set_value.=", ord.cust_po_no=co.CUSTOMER_ORDER"; }



            }
         $set_value=ltrim($set_value,",");
        }


    $PREFISSO=$_POST["PREFISSO"];
    $NORDCLI=$_POST["NORDCLI"];
    $NRIGOCL=$_POST["NRIGOCL"];

    if( $set_value!=""){
        $query_string="UPDATE ord 
                        SET ".$set_value."
                        FROM tbl_order ord, MDL_V_CUSTOMER_ORDER co
                        WHERE ord.PREFISSO=co.PREFISSO AND ord.NORDCLI=co.NORDCLI AND ord.NRIGOCL=co.NRIGOCL
                        AND ord.PREFISSO='$PREFISSO' AND ord.NORDCLI=$NORDCLI AND ord.NRIGOCL=$NRIGOCL";


        odbc_exec($conn_db, $query_string);
    }

    if(isset($_POST["size_assort"]) || isset($_POST["packing_assort"])){ // Size and packing assortment start

   
    $order_id=ReturnFieldValue("tbl_order"," PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL","order_id");
    $price=ReturnFieldValue("tbl_order","order_id=$order_id","price");
    $totalqty=ReturnFieldValue("tbl_order","order_id=$order_id","totalqty");

    odbc_exec($conn_db, "DELETE FROM tbl_order_quantity WHERE order_id=$order_id");

    odbc_exec($conn_db, "DELETE FROM tbl_packing_assortment WHERE order_id=$order_id");
 

               // Size wise quantity
                        $size25 = 0;
                        $size26= 0;
                        $size27 = 0;
                        $size28 = 0;
                        $size29 = 0;
                        $size30 = 0;
          
                        $size31 = 0;
                        $size32 = 0;
                        $size33 = 0;
                        $size34 = 0;
                        $size35 = 0;
                        $size36 = 0;
                        $size37 = 0;
                        $size38 = 0;
                        $size39 = 0;
                        $size40 = 0;
                        $size41 = 0;
                        $size42 = 0;
                        $size43 = 0;
                        $size44 = 0;
                        $size45 = 0;
                        $size46 = 0;
                        $size47 = 0;
                        $size48 = 0;
                        $size49 = 0;

            $Qquery=" SELECT [CODMIS]
          ,[QUANT]
      FROM [AFLDB].[dbo].[View_MDL_V_CUSTOMER_QUANT_ORDER]
      WHERE PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL and CODMIS not in(17,49,12.5)
      order by CODMIS";

            $q=odbc_exec($conn_db, $Qquery);
            $size_region = "EUR";
            $s=25;
            $sr=0;
            $fields="";

            while (odbc_fetch_row($q)) {
              $fields.="[".odbc_result($q, "CODMIS")."],";

                $sr=odbc_result($q,1);

                if($sr<18){
                   $sr= sizeUS2EUR($sr);
                }
                $sr=round($sr);
       
                ${"size".$sr}=odbc_result($q,2);


            }



            if($sr<18){
                $size_region="US";            
            }


        $query = "INSERT INTO tbl_order_quantity (order_id, price,size25,size26,size27,size28,size29, size30, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) VALUES($order_id, $price,$size25, $size26, $size27, $size28,$size29, $size30, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,$totalqty,'$size_region')";
        odbc_exec($conn_db, $query);




     $fields=rtrim($fields,",");

     $qty_assort="SELECT 
                   [ID_PROGR]
                  ,[RIFID]
                  ,[NCOLLI]
                  ,[TOT]
                  ,[TPIMB]
                  , $fields
                    FROM
                    (
                        SELECT     bt.[NCOLLI]
                                  ,bt.[ID_PROGR]
                                  ,bt.[TOT]
                                  ,bt.[RIFID], br.[QUANT],br.[CODMIS], br.[TPIMB]
                          FROM MDL_V_CUSTOMER_IMBT_ORDER bt, [View_MDL_V_CUSTOMER_IMBR_ORDER] br 
                        where bt.PREFISSO='$PREFISSO' AND bt.NORDCLI= $NORDCLI and bt.NRIGOCL=$NRIGOCL 
                        AND bt.ID_PROGR=br.ID_PROGR AND bt.PREFISSO=br.PREFISSO and bt.NORDCLI=br.NORDCLI and bt.NRIGOCL=br.NRIGOCL
                        and br.CODMIS not in(17,49,12.5) 

                    ) as SourceTable
                    PIVOT
                    (
                        MAX(QUANT) FOR CODMIS in($fields)
                    ) as PivotTable  ORDER BY [ID_PROGR]";

            $qa=odbc_exec($conn_db, $qty_assort);
            $f=odbc_num_fields($qa);

            $package='';
            $asSize="";
            $values="";
                while (odbc_fetch_row($qa)) {
                    $TPIMB=odbc_result($qa, "TPIMB");
                    $RIFID=odbc_result($qa,"RIFID");
                    $ID_PROGR=round(odbc_result($qa,"ID_PROGR"));
                    $total_carton=round(odbc_result($qa, "NCOLLI"));
                    $assort_type=odbc_result($qa, "TPIMB");
                    $ttl_qty=round(odbc_result($qa, "TOT"));
                    $prsperqty=ceil($ttl_qty/$total_carton);
                    $asSize="";
                    for($i=6;$i<=$f;$i++){
                        $fld=odbc_field_name($qa, $i);
                        if($fld<18){
                           $fld= sizeUS2EUR($fld);
                        }
                        $fld=round($fld);

                        $asSize.="[qty_pa".$fld."],";
                        $values.=odbc_result($qa,$i).",";
                    }
                    $asSize.="[ass_seq],[ass_code],[assort_type],[pair_per_carton],[carton_qty],[pair_qty],[order_id]";
                    $values.="'$ID_PROGR','$RIFID','$assort_type',$prsperqty,$total_carton,$ttl_qty,$order_id),(";

                }
        $values=rtrim($values,",(");
        $sql_str="INSERT INTO tbl_packing_assortment ($asSize) VALUES (".$values;

        odbc_exec($conn_db,$sql_str);



    } // Size and Packing Assortment End


  $q="UPDATE MDL_V_CUSTOMER_ORDER SET checked=1 where PREFISSO='$PREFISSO' AND NORDCLI=$NORDCLI AND NRIGOCL=$NRIGOCL";

    odbc_exec($conn_db, $q);

    if(!odbc_error()){
        odbc_commit($conn_db);
        message("Selected field successfully updated.");
    }else{
        odbc_rollback($conn_db);
    }

    odbc_close($conn_db);
}


function get_decorated_diff($old, $new){
    $from_start = strspn($old ^ $new, "\0");        
    $from_end = strspn(strrev($old) ^ strrev($new), "\0");

    $old_end = strlen($old) - $from_end;
    $new_end = strlen($new) - $from_end;

    $start = substr($new, 0, $from_start);
    $end = substr($new, $new_end);
    $new_diff = substr($new, $from_start, $new_end - $from_start);  
    $old_diff = substr($old, $from_start, $old_end - $from_start);

    $new = "$start<ins style='background-color:#ccffcc'>$new_diff</ins>$end";
    $old = "$start<del style='background-color:#ffcccc'>$old_diff</del>$end";
    return array("old"=>$old, "new"=>$new);
}




function mdl_order_change_request(){

    ?>


    <div id="mdl_srf_material_change_details" style="display:none">
    </div>        <div class="sidebar">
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
                           <h4>ORDER CHANGE REQUEST</h4>
                        </div>
                    </div>      

                   
                    
                    <div class="row-fluid">
                        <div class="col-md-5">
                            <div class="panel panel-default">
                                 <form method="post" action="home_ib.php">
                                   
                                <div class="panel-heading">
                                    Change Request Form
                                </div>
                                <div class="panel-body table-responsive">
                                    <input type="hidden" name="sql" value="mdl_order_change_request_submit">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid();?>">

                                    <input type="text" name="order_id" class="form-control" placeholder="Order Id" required="required">
                                    <textarea class="form-control" rows="10" name="req_details" required="required"></textarea>
                                   
                                </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn">Save</button>
                                </div>
                            </div>
                             </form>
                        </div>

                        <div class="col-md-7">
                             <div class="panel panel-default">
                                <div class="panel-heading">
                                    Change Request List 
                                </div>
                                <div class="panel-body table-responsive">

                                    <?php mdl_order_change_request_list(); ?>

                                
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>


        <?php

}

function mdl_order_change_request_submit(){
        include("admin/connection.php");

        $user_id = $_SESSION ['SESS_MEMBER_ID'];
        
        if ($_SESSION ['prevFormID'] == $_POST ['user_from_id']) :
            $msg = "Form Already Submitted ";
            message ( $msg );
            return false;
        endif;
        $_SESSION ['prevFormID'] = $_POST ['user_from_id']; 

        $order_id=$_POST["order_id"];
        $req_details=$_POST["req_details"];

        $entry_date=date("Y-m-d");

        $sql="INSERT INTO tbl_mdl_order_change_request 
                (order_id, req_details, status, user_id, entry_date)
             values
                ($order_id, '$req_details',1,'$user_id','$entry_date'); ";
        odbc_exec($conn_db, $sql);

        if(!odbc_error()){
            odbc_commit($conn_db);
            message("Operation successfully Completed");
        }else{
            odbc_rollback($conn_db);
            message("Operation fail");
        }

        odbc_close($conn_db);

}



function mdl_order_change_request_list(){
    include("admin/connection.php");

    $q="SELECT r.order_id, r.req_details, o.cust_name, o.apex_sales_part, o.last from tbl_mdl_order_change_request r left outer join tbl_order o on o.order_id=r.order_id where r.status=1";

    $r=odbc_exec($conn_db, $q);
    echo '<table class="table table-bordered">';
    echo '<thead>
        <tr>
            <th>ORDER ID</th>
            <th>CUSTOMER</th>
            <th>APeX SALES PART</th>
            <th>LAST</th>
            <th>REQUEST DETAILS</th>
            <th>EDIT</th>
            <th>DONE</th>
            
        </tr>
    </thead><tbody>';
    while (odbc_fetch_row($r)) {
        echo '<tr>
                <td>'.odbc_result($r, "order_id").'</td>
                <td>'.odbc_result($r, "cust_name").'</td>
                <td>'.odbc_result($r, "apex_sales_part").'</td>
                <td>'.odbc_result($r, "last").'</td>
                <td>'.odbc_result($r, "req_details").'</td>
                <td><a class="btn btn-primary" href="home_ib.php?m=mdl_order_change_request_edit_form&order_id='.odbc_result($r, "order_id").'" ><i class="fa fa-edit"></i></a></td>
                <td><a class="btn btn-success" href="home_ib.php?m=mdl_order_change_request_status_change&order_id='.odbc_result($r, "order_id").'" ><i class="fa fa-check"></i></a></td>
            </tr>';
    }
    echo "</tbody></table>";
}


function mdl_order_change_request_status_change(){
    include("admin/connection.php");

    $order_id=$_GET["order_id"];

    $sql="UPDATE tbl_mdl_order_change_request 
           SET status=2 where order_id=$order_id";

    odbc_exec($conn_db, $sql);

    if(!odbc_error()){
        odbc_commit($conn_db);
        message("Operation successfully Completed");
    }else{
        odbc_rollback($conn_db);
        message("Operation fail");
    }

    odbc_close($conn_db);

}




function mdl_order_change_request_edit_form(){

    $order_id=$_GET["order_id"];
    $req_details=ReturnFieldValue("tbl_mdl_order_change_request","order_id=$order_id","req_details");

    ?>


    <div id="mdl_srf_material_change_details" style="display:none">
    </div>        <div class="sidebar">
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
                            <h4>ORDER CHANGE REQUEST</h4>
                        </div>
                    </div>      

                   
                    
                    <div class="row-fluid">
                        <div class="col-md-5">
                            <div class="panel panel-default">
                                 <form method="post" action="home_ib.php">
                                   
                                <div class="panel-heading">
                                   Order Change Request Edit Form
                                </div>
                                <div class="panel-body table-responsive">
                                    <input type="hidden" name="sql" value="mdl_order_change_request_edit_form_submit">
                                    <input type="hidden" name="user_from_id" value="<?php echo uniqid();?>">

                                    <input type="text" name="order_id" class="form-control" placeholder="Order Id" required="required" value="<?php echo $order_id;?>">
                                    <textarea class="form-control" rows="10" name="req_details" required="required"><?php echo $req_details;?></textarea>
                                   
                                </div>
                                <div class="panel-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                             </form>
                        </div>

                        <div class="col-md-7">
                             <div class="panel panel-default">
                                <div class="panel-heading">
                                    Change Request List 
                                </div>
                                <div class="panel-body table-responsive">

                                    <?php mdl_order_change_request_list(); ?>

                                
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>


        <?php

}

function mdl_order_change_request_edit_form_submit(){

    include("admin/connection.php");

    $order_id=$_POST["order_id"];
    $req_details=$_POST["req_details"];

    $sql="UPDATE tbl_mdl_order_change_request 
           SET req_details='$req_details' where order_id=$order_id";

    odbc_exec($conn_db, $sql);

    if(!odbc_error()){
        odbc_commit($conn_db);
        message("Operation successfully Completed");
    }else{
        odbc_rollback($conn_db);
        message("Operation fail");
    }

    odbc_close($conn_db);


}




                                    
function mdl_sample_approval_search(){
    $user_id=$_SESSION["SESS_MEMBER_ID"];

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
                        <h4>ORDER APPROVAL STATUS</h4>
                    </div>
                </div>      


                
                <div class="row-fluid">
                    <form method="POST" action="home_ib.php">
                       <input type="hidden" id="sql" name="sql" value="mdl_sample_approval_search_submit">
                        <input type="hidden" name="action" value="Save">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                    <div class="col-md-3">
                        <div class="widget">
                            <div class="widget-title">
                                MDL Order Search
                            </div>
                            <div class="padded">
                                <label>Season</label>
                                <select name="season" class="input-mini">
                                    <option value="IAPEX">AW</option>
                                    <option value="EAPEX">SS</option>
                                </select>
                                
                                <select name="season_year"  class="input-mini">
                                    <?php

                                        for($i=date("Y")+1; $i>=2018;$i--){
                                            echo '<option value="'.$i.'">'.($i-2000).'</option>';
                                        }
                                    ?>
                                </select>
                                <label>Customer</label>
                                 <SELECT class="form-control" name="cust_code">
                                    <option></option>           
                                        <?php
                                        include('admin/connection.php');
                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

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
                                          //  $c_code.='<option value="' . $sl . '">' . $cust_code . '</option>';

                                            $c_name.= '<option value="'. $cust_code .'">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_name;
                                        ?>
                                    </SELECT>
                                <label>CD Date</label>
                                <input type="text" name="cd_date_from" placeholder="From" class="form-control datepicker ">
                                <input type="text" name="cd_date_to" placeholder="To" class="form-control datepicker ">
                            </div>


                            <div class="panel-footer">
                                <button type="submit" class="btn">Submit</button>
                            </div>
                        </div>
                    </div>
                    </form>
                

<?php   
}

function mdl_sample_approval_search_submit(){
    mdl_sample_approval_search();
    ?>
    <div class="col-md-9">
    <div class="panel panel-default">
        <div class="panel-heading">
            <a href="write_excel.php" class="btn"><i class="fa fa-file-excel-o"></i></a>
        </div>
        <div class="panel-body table-responsive" style="overflow:hidden">
            <?php
 include "admin/connection.php";

    $season=$_POST["season"];
    $season_year=$_POST["season_year"];
    $condition="";
    $cd_date_from=$_POST["cd_date_from"];
    $cd_date_to=$_POST["cd_date_to"];

    $cust_code=$_POST["cust_code"];

    if($cust_code!="")
        $condition.=" AND c.cust_code='$cust_code' ";

    if($cd_date_from!="" && $cd_date_to!="")
        $condition.=" AND DTCONSR between '$cd_date_from' AND '$cd_date_to' ";


  $q="SELECT mo.PREFISSO, convert(nvarchar(10), cast(mo.NORDCLI as int))+'/'+  convert( nvarchar(10),cast(mo.NRIGOCL as int)) Order_NO, mo.CODART
    ,(SELECT CODART FROM MDL_V_CUSTOMER_ELEM_ORDER WHERE PREFISSO=CAMP_PREF AND NORDCLI=CAMP_NORD AND NRIGOCL=CAMP_NRIG
    AND ID in(55) ) LAST
    ,(SELECT CODART FROM MDL_V_CUSTOMER_ELEM_ORDER WHERE PREFISSO=CAMP_PREF AND NORDCLI=CAMP_NORD AND NRIGOCL=CAMP_NRIG
    AND ID in(1) ) [LEATHER-1]
    , mo.CUSTOMER_ORDER,mo.QTORD, mo.DTCONSR, CAMP_PREF+'-'+ convert(nvarchar(10), cast(CAMP_NORD as int))+'/'
    +  convert( nvarchar(10),cast(CAMP_NRIG as int))  sample_order
    , mo.CUSTOMER_APPROVED  
    from MDL_V_CUSTOMER_ORDER mo
    LEFT OUTER JOIN MDL_CUSTOMER_MAP c on c.CODCF=mo.CLIFOR_CODCF
    WHERE mo.PREFISSO ='".$season_year.$season."'
     $condition
    ";

    $r=odbc_exec($conn_db, $q);

    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="MDL SAMPLE APPROVAL STATUS ";
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;


    odbc_result_all($r,' class="table table-bordered table-condensed table-datatable" id="datatable-1"');


    echo '</div></div>
        </div></div>
</div></div>';

}








                                    
function mdl_order_receive_status_search(){
    $user_id=$_SESSION["SESS_MEMBER_ID"];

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
                        <h4>ORDER RECEIVE STATUS</h4>
                    </div>
                </div>      


                
                <div class="row-fluid">
                    <form method="POST" action="home_ib.php">
                       <input type="hidden" id="sql" name="sql" value="mdl_order_receive_status_search_submit">
                        <input type="hidden" name="action" value="Save">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'] . '_'); ?>" />


                    <div class="col-md-3">
                        <div class="widget">
                            <div class="widget-title">
                                MDL Order Search
                            </div>
                            <div class="padded">
                                <label>Season</label>
                                <select name="season" class="input-mini">
                                    <option value="IAPEX">AW</option>
                                    <option value="EAPEX">SS</option>
                                </select>
                                
                                <select name="season_year"  class="input-mini">
                                    <?php

                                        for($i=date("Y")+1; $i>=2018;$i--){
                                            echo '<option value="'.$i.'">'.($i-2000).'</option>';
                                        }
                                    ?>
                                </select>
                                <label>Customer</label>
                                 <SELECT class="form-control" name="cust_code">
                                    <option></option>           
                                        <?php
                                        include('admin/connection.php');
                                        $sql = "SELECT * FROM tbl_customer WHERE cust_code in( select cust_code from tbl_customer_access where user_id='$user_id') order by cust_code";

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
                                          //  $c_code.='<option value="' . $sl . '">' . $cust_code . '</option>';

                                            $c_name.= '<option value="'. $cust_code .'">' . mb_strtoupper($cust_name) . '</option>';
                                        }
                                        echo $c_name;
                                        ?>
                                    </SELECT>
                                <label>CD Date</label>
                                <input type="text" name="cd_date_from" placeholder="From" class="form-control datepicker ">
                                <input type="text" name="cd_date_to" placeholder="To" class="form-control datepicker ">
                            </div>


                            <div class="panel-footer">
                                <button type="submit" class="btn">Submit</button>
                            </div>
                        </div>
                    </div>
                    </form>
                

<?php   
}

function mdl_order_receive_status_search_submit(){
    mdl_order_receive_status_search();
    ?>
    <div class="col-md-9">
    <div class="panel panel-default">
        <div class="panel-heading">
            <a href="write_excel.php" class="btn"><i class="fa fa-file-excel-o"></i></a>
        </div>
        <div class="panel-body table-responsive" style="overflow:hidden">
            <?php
     include "admin/connection.php";

    $season=$_POST["season"];
    $season_year=$_POST["season_year"];
    $condition="";
    $cd_date_from=$_POST["cd_date_from"];
    $cd_date_to=$_POST["cd_date_to"];

    $cust_code=$_POST["cust_code"];

    if($cust_code!="")
        $condition.=" AND c.cust_code='$cust_code' ";

    if($cd_date_from!="" && $cd_date_to!="")
        $condition.=" AND m.DTCONSR between '$cd_date_from' AND '$cd_date_to' ";


  $q="SELECT o.order_id,
        case when o.cust_name is null then m.RAGSOC else o.cust_name end Customer,
         m.PREFISSO, CONVERT(nvarchar(20), m.NORDCLI)+'/'+CONVERT(nvarchar(20), m.NRIGOCL) op_ref_no, m.CUSTOMER_ORDER
        ,  RIFARTCL , CODART
        ,(SELECT CODART FROM MDL_V_CUSTOMER_ELEM_ORDER WHERE PREFISSO=CAMP_PREF AND NORDCLI=CAMP_NORD AND NRIGOCL=CAMP_NRIG
        AND ID in(55) ) LAST
        ,(SELECT CODART FROM MDL_V_CUSTOMER_ELEM_ORDER WHERE PREFISSO=CAMP_PREF AND NORDCLI=CAMP_NORD AND NRIGOCL=CAMP_NRIG
        AND ID in(1) ) [LEATHER-1]
        , CUSTOMER_ORDER,QTORD, DTCONSR, 
        case when o.order_id is null AND cs.CANCEL_STATUS IS null  then  'NOT RCECIVED' 
         when  cs.CANCEL_STATUS =1 then 'CANCELED'  
         when  o.order_id IS NOT null then 'RECEIVED'   ELSE '' END Order_Status 
         
         from MDL_V_CUSTOMER_ORDER m
        LEFT OUTER JOIN tbl_order o ON m.PREFISSO=o.PREFISSO AND m.NORDCLI=o.NORDCLI AND m.NRIGOCL=o.NRIGOCL
         LEFT OUTER JOIN MDL_CUSTOMER_MAP c on c.CODCF=m.CLIFOR_CODCF
         LEFT OUTER JOIN tbl_mdl_order_cancel_status cs
        ON cs.prefisso=m.PREFISSO and cs.nordcli=m.NORDCLI and cs.nrigocl=m.NRIGOCL

    WHERE m.PREFISSO ='".$season_year.$season."'
    $condition    ";

    $r=odbc_exec($conn_db, $q);

    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="MDL ORDER RECEIVE STATUS ";
    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$q;


    odbc_result_all($r,' class="table table-bordered table-condensed table-datatable" id="datatable-1"');


    echo '</div></div>
        </div></div>
</div></div>';

}



?>




