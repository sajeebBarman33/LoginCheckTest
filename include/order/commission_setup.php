
<?php

if(isset($_GET["token"]) && $_GET["token"]=="get_cust_commission_ncd"){
    
    include('../../admin/connection.php');
    
    $cust_code=$_GET["cust_code"];
    $season=$_GET["season"];
    $season_year=$_GET["season_year"];

    $sql="SELECT * FROM tbl_customer_ncd_comm WHERE cust_code='$cust_code' AND season='$season' AND season_year=$season_year";
    $r=odbc_exec($conn_db, $sql);
    $data=array();
    if(odbc_num_rows($r)>0){
        while ($row=odbc_fetch_array($r)) {
          $data[]=$row;
        }
        
    }
    
    echo json_encode($data);
   
    exit;
}


function commission_setup(){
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
        <input type="hidden" name="sql" value="commission_setup_submit">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
        <input type="hidden" name="operation" value="save" id="operation">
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
                            <button type="button" class="btn" id="comm_download"><i class="fa fa-file-excel-o"></i></button>
                        </div>
                        <div class="padded">
                            <table class="table">
                                <thead>
                                <tr>
                                    <td>
                                        SEASON
                                    </td>
                                    <td>
                                        <select name="season" id="season" class="input-small cust_comm">
                                            <option value="SS">SS</option>
                                            <option value="AW">AW</option>
                                            
                                        </select>
                            
                                        <select name="season_year" id="season_year" class="input-small cust_comm">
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
                                        <select name="cust_code" id="comm_cust_code"  class="form-control cust_comm">
                                            <option></option>
                                            <?php
                                                include("admin/connection.php");
                                                $user_id=$_SESSION["SESS_MEMBER_ID"];
                                                $sql="SELECT * FROM tbl_customer where cust_code in(
                                                    SELECT cust_code from tbl_customer_access where user_id='$user_id') order by cust_name";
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
                            <button type="submit" id="btnSubmit">SAVE </button>
                        </div>
                        <div class="padded">
                      <table width="100%">
                            <thead>
                                <tr><td width=20%>Label</td><td width=60%>Description</td><td width=10%>Percent(%)</td><td  width=10%></td></tr>
                            </thead>
                            <tbody>
                            	<tr>
                            		<th width=20%>NCD</th>
                            		<td width=60%>
                            			<select name="ncd" id="ncd" class="form-control cns">
                                        <option></option> 
                            			<?php
                            				$r=odbc_exec($conn_db,"SELECT * FROM [tbl_cust_ncd_commission_head]");
                            				while (odbc_fetch_row($r)) {
                            					$ncd_comm_desc=trim(odbc_result($r, "ncd_comm_desc"));
                            					echo '<option value="'.$ncd_comm_desc.'">'.$ncd_comm_desc.'</option>';
                            				}
                            			?>
                            			</select>
                            		</td><td width=10%><input type="text" class="form-control nc" id="ncd_percent" value="0" name="ncd_percent"  required="required"></td>
                            		<td  width=10%><input type="text" class="form-control" id="ncd_eff" name="ncd_eff"></td>
                            	</tr>
                            	<!-- Comm1 -->
                            	<tr>
                            		<th width=20%>COMMISSION</th>
                            		<td width=60%>
                            			<select name="comm1"  id="comm1" class="form-control cns">
                                        <option></option>  
                            			<?php
                            				$r=odbc_exec($conn_db,"SELECT * FROM [tbl_cust_ncd_commission_head]");
                            				while (odbc_fetch_row($r)) {
                            					$ncd_comm_desc=trim(odbc_result($r, "ncd_comm_desc"));
                            					echo '<option value="'.$ncd_comm_desc.'">'.$ncd_comm_desc.'</option>';
                            				}
                            			?>
                            			</select>
                            		</td><td width=10%><input type="text" class="form-control nc" id="comm1_percent" value="0" name="comm1_percent" required="required"></td>
                            		<td  width=10%><input type="text" class="form-control" id="comm1_eff"></td>
                            	</tr>
                            	<!-- comm2 -->
                            	<tr>
                            		<th width=20%>COMMISSION 2</th>
                            		<td width=60%>
                            			<select name="comm2"  id="comm2" class="form-control cns">
                                        <option></option>  
                            			<?php
                            				$r=odbc_exec($conn_db,"SELECT * FROM [tbl_cust_ncd_commission_head]");
                            				while (odbc_fetch_row($r)) {
                            					$ncd_comm_desc=trim(odbc_result($r, "ncd_comm_desc"));
                            					echo '<option value="'.$ncd_comm_desc.'">'.$ncd_comm_desc.'</option>';
                            				}
                            			?>
                            			</select>
                            		</td><td width=10%><input type="text" class="form-control nc" id="comm2_percent" value="0" name="comm2_percent" required="required"></td>
                            		<td  width=10%><input type="text" class="form-control" id="comm2_eff"></td>
                            	</tr>
                            	
                            	<!-- comm3 -->
                            		<tr>
                            		<th width=20%>COMMISSION 3</th>
                            		<td width=60%>
                            			<select name="comm3"  id="comm3" class="form-control cns">
                                        <option></option>  
                            			<?php
                            				$r=odbc_exec($conn_db,"SELECT * FROM [tbl_cust_ncd_commission_head]");
                            				while (odbc_fetch_row($r)) {
                            					$ncd_comm_desc=trim(odbc_result($r, "ncd_comm_desc"));
                            					echo '<option value="'.$ncd_comm_desc.'">'.$ncd_comm_desc.'</option>';
                            				}
                            			?>
                            			</select>
                            		</td><td width=10%><input type="text" class="form-control nc" id="comm3_percent" value="0" name="comm3_percent" required="required"></td>
                            		<td  width=10%><input type="text" class="form-control" id="comm3_eff"></td>
                            	</tr>

                            	<!-- comm4 -->
                            		<tr>
                            		<th width=20%>COMMISSION 4</th>
                            		<td width=60%>
                            			<select name="comm4"  id="comm4" class="form-control cns">
                                        <option></option>  
                            			<?php
                            				$r=odbc_exec($conn_db,"SELECT * FROM [tbl_cust_ncd_commission_head]");
                            				while (odbc_fetch_row($r)) {
                            					$ncd_comm_desc=trim(odbc_result($r, "ncd_comm_desc"));
                            					echo '<option value="'.$ncd_comm_desc.'">'.$ncd_comm_desc.'</option>';
                            				}
                            			?>
                            			</select>
                            		</td><td width=10%><input type="text" class="form-control nc" id="comm4_percent" value="0" name="comm4_percent"></td>
                            		<td  width=10%><input type="text" class="form-control" id="comm4_eff"></td>
                            	</tr>

                                <!-- comm5 -->
                                    <tr>
                                    <th width=20%>COMMISSION 5</th>
                                    <td width=60%>
                                        <select name="comm5" id="comm5" class="form-control cns" >
                                        <option></option>  
                                        <?php
                                            $r=odbc_exec($conn_db,"SELECT * FROM [tbl_cust_ncd_commission_head]");
                                            while (odbc_fetch_row($r)) {
                                                $ncd_comm_desc=trim(odbc_result($r, "ncd_comm_desc"));
                                                echo '<option value="'.$ncd_comm_desc.'">'.$ncd_comm_desc.'</option>';
                                            }
                                        ?>
                                        </select>
                                    </td><td width=10%><input type="number" class="form-control nc" id="comm5_percent" value="0" name="comm5_percent"></td>
                                    <td  width=10%><input type="number" class="form-control" id="comm5_eff"></td>
                                </tr>
                            	
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-right">Effective Percent </th>
                                    <th colspan="2"><input type="text" name="effectiv_percent" id="effectiv_percent" readonly="readonly"></th>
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
        $(document).ready(function(){

            $(".cust_comm").focus();
            
            $("body").on("click","#comm_download",function(){

                var season=$("#season").val();
                var season_year=$("#season_year").val();
                var url="home_ib.php?m=cust_ncd_comm_list&season="+season+"&season_year="+season_year;
                //alert(url);
                //$(this).attr("href",url);

                window.location.href = url; //$(this).attr('href') + stringToSend;


            })

            $("body").on("change",".nc",function(){
                effect_rate_calculate();

                $(".nc").each(function(j,k){
                    if($(this).val()>0){
                        $(this).closest("tr").find("select").attr("required","required");
                    }else{
                        $(this).closest("tr").find("select").removeAttr("required");    
                    }
                    
                })                
            });

             $("body").on("change",".cns",function(){
                var id=$(this).attr("id");
                var val=$(this).val();
              
                var i=0;
               $(".cns").each(function(j,k){
                    
                    var nd=$(this).attr("id");
                    var nval=$(this).val();
                    if(val!='' && nd!=id && val==nval){
                      alert("Item already Selected...");
                    }
                    
                })  
            });

            function effect_rate_calculate(){
                Total=100;

                var ncd=$("#ncd_percent").val();
                var comm1=$("#comm1_percent").val();
                var comm2=$("#comm2_percent").val();
                var comm3=$("#comm3_percent").val();
                var comm4=$("#comm4_percent").val();
                var comm5=$("#comm5_percent").val();

                if(ncd>0){
                    Total=Total-(ncd/100)*Total;
                    if(comm1>0){
                        Total=Total-(comm1/100)*Total;
                        if(comm2>0){
                            Total=Total-(comm2/100)*Total;
                            if(comm3>0){
                                Total=Total-(comm3/100)*Total;
                                if(comm4>0){
                                    Total=Total-(comm4/100)*Total;
                                    if(comm5>0){
                                        Total=Total-(comm5/100)*Total;
                                    }//comm5
                                }//comm4
                            }//comm3
                        }//comm2
                    }//comm1

                }//ncd

                $("#effectiv_percent").val(100-Total);

            }// End effect_rate

            $(".cust_comm").on("change",function(){
                cust_comm_retrive();
            });


            function   cust_comm_retrive(){

                var cust_code=$("#comm_cust_code").val();
                var season=$("#season").val();
                var season_year=$("#season_year").val();



                $.ajax({
                    type:"GET",
                    url:"include/order/commission_setup.php",
                    data:{"token":"get_cust_commission_ncd", "cust_code":cust_code, "season":season, "season_year":season_year},
                      dataType:"JSON",
                    success:function(result){
                        if(result!=""){
                             var data=result[0];
                             console.log(data);

                        $("#ncd").val(data.ncd != null ? data.ncd.trim() : '');
                        $("#comm1").val(data.comm1 != null ? data.comm1.trim() : '');
                        $("#comm2").val(data.comm2 != null ? data.comm2.trim() : '');
                        $("#comm3").val(data.comm3 != null ? data.comm3.trim() : '');
                        $("#comm4").val(data.comm4 != null ? data.comm4.trim() : '');
                        $("#comm5").val(data.comm5 != null ? data.comm5.trim() : '');
                        
                        $("#ncd_percent").val(data.ncd_percent);
                        
                        $("#comm1_percent").val(data.comm1_percent);
                        $("#comm2_percent").val(data.comm2_percent);
                        $("#comm3_percent").val(data.comm3_percent);
                        $("#comm4_percent").val(data.comm4_percent);
                        $("#comm5_percent").val(data.comm5_percent);
                        $("#effectiv_percent").val(data.effective_percent);
                       
                        $("#operation").val("update");    
                            $("#btnSubmit").html("Update")
                        }else{

                            $("#ncd").val("");
                            $("#ncd_percent").val(0);
                            
                            $("#comm1").val("");
                            $("#comm2").val("");
                            $("#comm3").val("");
                            $("#comm4").val("");
                            $("#comm5").val("");
                            
                            $("#comm1_percent").val(0);
                            $("#comm2_percent").val(0);
                            $("#comm3_percent").val(0);
                            $("#comm4_percent").val(0);
                            $("#comm5_percent").val(0);
                            $("#effectiv_percent").val(0);
                           


                            $("#btnSubmit").html("Save")
                            $("#operation").val("save"); 
                        }

                       
                           
                    }

                });
            }
        })
    </script>

    <?php
}

function commission_setup_submit(){

 include('admin/connection.php');
 

    if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $msg = "Form Already Submitted ";
        message($msg);
        return false;
    endif;

    $_SESSION['prevFormID'] = $_POST['user_from_id'];

    $Return = odbc_autocommit($conn_db, FALSE);


    $user_id = $_SESSION['SESS_MEMBER_ID'];
    $entry_date=date("Y-m-d");
    


   $season      = $_POST["season"];
   $season_year = $_POST["season_year"];

   $cust_code   = $_POST["cust_code"];
   $cust_name   =ReturnFieldValue("tbl_customer","cust_code='$cust_code'","cust_name");

   echo $operation=$_POST["operation"];  

   $ncd   = $_POST["ncd"];
   $ncd_percent   = $_POST["ncd_percent"];
   
   $comm1   = $_POST["comm1"];
   $comm1_percent   = $_POST["comm1_percent"];
   
   $comm2   = $_POST["comm2"];
   $comm2_percent   = $_POST["comm2_percent"];
   
   $comm3   = $_POST["comm3"];
   $comm3_percent   = $_POST["comm3_percent"];
   
   $comm4   = $_POST["comm4"];
   $comm4_percent   = $_POST["comm4_percent"];
    
    $comm5   = $_POST["comm5"];
   $comm5_percent   = $_POST["comm5_percent"];

   $effective_percent=$_POST["effectiv_percent"];

   if($operation=='save'){
    $q="INSERT INTO [tbl_customer_ncd_comm] (
        [season]      ,[season_year]
      ,[cust_code]      ,[cust_name]
      ,[ncd]      ,[ncd_percent]
      ,[comm1]      ,[comm1_percent]
      ,[comm2]      ,[comm2_percent]
      ,[comm3]      ,[comm3_percent]
      ,[comm4]      ,[comm4_percent]
      ,[comm5]      ,[comm5_percent]
      ,[effective_percent]
      ,[user_id]      ,[entry_date])
        values(
      '$season'
      ,$season_year
      ,'$cust_code'      ,'$cust_name'
      ,'$ncd'      ,$ncd_percent
      ,'$comm1'      ,$comm1_percent
      ,'$comm2'      ,$comm2_percent
      ,'$comm3'      ,$comm3_percent
      ,'$comm4'      ,$comm4_percent
      ,'$comm5'      ,$comm5_percent
      , $effective_percent
      ,'$user_id'    ,'$entry_date'
        )";

   }else {
    $q="UPDATE tbl_customer_ncd_comm SET 
         ncd='$ncd', ncd_percent=$ncd_percent
        ,comm1='$comm1', comm1_percent=$comm1_percent
        ,comm2='$comm2', comm2_percent=$comm2_percent
        ,comm3='$comm3', comm3_percent=$comm3_percent
        ,comm4='$comm4', comm4_percent=$comm4_percent
        ,comm5='$comm5', comm5_percent=$comm5_percent
        ,effective_percent=$effective_percent
        WHERE
        cust_code='$cust_code' AND season='$season' AND season_year=$season_year ";

   }

    odbc_exec($conn_db, $q);

    if(!odbc_error()){
        odbc_commit($conn_db);
        message("Operation Successfully Completed");
    }else{
        odbc_rollback($conn_db);
    }
    odbc_close($conn_db);


}




function season_wise_cust_comm1(){
    include "admin/connection.php";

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
                <div style="padding:1px;" class="navbar">
                    <h4>NCD COMMISSION </h4>
                </div>
            </div>
            
            <div class="row-fluid">
                <div class="col-md-4">
                        <form method="POST" action="home_ib.php">
                        <input type="hidden" name="sql" value="commission_setup_submit">
                        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
                        <input type="hidden" name="operation" value="save" id="operation">
                    <div class="widget">
                        <div class="widget-title">
                            <button type="button" class="btn" id="comm_download"><i class="fa fa-file-excel-o"></i></button>
                        </div>
                        <div class="padded">
                            <table class="table">
                                <thead>
                                <tr>
                                    <td>
                                        SEASON
                                    </td>
                                    <td>
                                        <select name="season" id="season" class="input-small cust_comm">
                                            <option value="SS">SS</option>
                                            <option value="AW">AW</option>
                                            
                                        </select>
                            
                                        <select name="season_year" id="season_year" class="input-small cust_comm">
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
                                        <select name="cust_code" id="comm_cust_code"  class="form-control cust_comm">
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
                    </form>
                </div>

                <div class="col-md-8">
                     <div class="widget">
                        <div class="widget-title">
                            <button type="submit" id="btnSubmit">SAVE </button>
                        </div>
                        <div class="padded">
   
    <?php  
}

function cust_ncd_comm_list(){

    include "admin/connection.php";

    $season=$_GET["season"];
    $season_year=$_GET["season_year"];

    $sql="SELECT * FROM tbl_customer_ncd_comm where season='$season' and season_year=$season_year ";
    $r=odbc_exec($conn_db, $sql);


    $_SESSION[$_SESSION['SESS_MEMBER_ID'].'OUTPUT_FILE_NAME']="cust_ncd_comm_list_".$season.$season_year;
    $sql=$_SESSION[$_SESSION['SESS_MEMBER_ID'].'SEARCH_QUERY']=$sql;


echo '<script type="text/javascript">';
    echo 'window.open("write_excel.php", "_blank" )';
echo '</script>';

 
}