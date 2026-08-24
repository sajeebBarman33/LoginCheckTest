

<?php 

        if(isset($_GET["token"]) && $_GET["token"]=="bom_dtls" && isset($_GET['id'])){
                include("../admin/connection.php");
                include("../include/function_common.php");

                $bom_no =trim($_GET['id']);

                $sql="SELECT element,material from tbl_bom where element in('upper_Leather_1','LEATHER-1','upper_Leather_2','LEATHER-2','Lining_1','LINING-1','Lining_2','LINING-2','OUT SOLE','Sole','Sock_Material','SOCKS  MATERIAL 1') AND bom_no=$bom_no";

                $rs=odbc_exec($conn_db,$sql);
           

                echo ODBCToHTMLTable($rs,'class="table table-border table-condensed"',"");

               

        
            exit;
        }

	function gds_spec_receive_update(){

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
                                                   
                                                    <div class="main-area">
                                                        <div class="table-content">

                                                            <div class="headerbar">
                                                                <div style="padding:1px;" class="navbar">
                                                                    <h4></h4>
                                                                </div>
                                                            </div>

                                                            <div class="row-fluid">

                                                            <div class="col-md-4">
                                                             <form method="post" action="techsheet.php">
                                                    <input type="hidden" name="sql" value="search_srf_for_gds_spec_receive_update">
                                                                <div class="widget">
                                                                    <div class="widget-title">
                                                                        <h5>GDS SPEC RECEIVE DATE UPDATE </h5>
                                                                    </div>
                                                                <div class="padded">
                                                                <table>
                                                                   <!-- <tr>
                                                                        <td> 
                                                                            SEASON 
                                                                        </td>
                                                                        <td>
                                                                        <select class="input-mini" name="season" required>
                                                                           
                                                                            <option>AW</option>
                                                                            <option>SS</option>
                                                                        </select>
                                                                         <select class="input-mini" name="season_year" required>
                                                                           
                                                                           <?php
                                                                            for($i=14;$i<date('y')+2;$i++){
                                                                                echo '<option value="'.$i.'">'.$i.'</option>';
                                                                            }
                                                                           ?>
                                                                        </select>
                                                                        </td>
                                                                        </tr>
                                                                        -->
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
                                                                        <td> 
                                                                             SAMPLE ORDER NO
                                                                        </td>
                                                                        <td> 
                                                                        <input type="text" class="form-control "  name="sample_order_no">
                                                                        </td>
                                                                        </tr>


                                                                    </table>
                                                                </div>
                                                                <div class="panel-footer">
                                                                <button id="srf_search" type="submit" class="btn btn-primary">SEARCH</button>
                                                                </div>
                                                                </div>
                                                                </form>
                                                            </div>
                                                <?php

                                            }


function search_srf_for_gds_spec_receive_update(){
	include('admin/connection.php');
	
    $season="";//$_POST['season'].$_POST['season_year'];
    $cust_code=$_POST['cust_code'];
    $sample_order_no=trim($_POST['sample_order_no']);

    $condition="";

    if($cust_code!='all'){
    	$condition.=" AND s.cust_code='$cust_code' ";
    }


    if($sample_order_no!=''){
    	$condition.=" AND s.sample_order_no like '$sample_order_no%' ";
    }


   $sql="select sample_order_id,sample_order_no, cust_name, material as Upper_1, gds_spec_receive_date,gds_rev_spec_receive_date from
	 view_sample_with_all_material
	where element in('upper_Leather_1','LEATHER-1')
	AND sample_order_no like '$season%'
	$condition
	";

     $sql="
        select s.sample_order_id,s.sample_order_no, s.cust_name, 
        s.element, s.material, s.gds_spec_receive_date,s.gds_rev_spec_receive_date
        ,(select COUNT (*) from  view_sample_with_all_material x
        WhERE x.sample_order_id=s.sample_order_id AND x.material<>''
        AND 
        x.element in('upper_Leather_1','LEATHER-1','upper_Leather_2','LEATHER-2','Lining_1','LINING-1','Lining_2','LINING-2','OUT SOLE','Sole','Sock_Material','SOCKS  MATERIAL 1')
        ) c_srf
        from
        view_sample_with_all_material s
        where
        s.material<>''
        AND 
        s.element in('upper_Leather_1','LEATHER-1','upper_Leather_2','LEATHER-2','Lining_1','LINING-1','Lining_2','LINING-2','OUT SOLE','Sole','Sock_Material','SOCKS  MATERIAL 1')
        $condition
        order by s.sample_order_no, s.element
    ";

    $sql="select s.sample_order_id,s.sample_order_no, s.cust_name,
        s.apex_sales_part,s.last, s.bom_no,
        case when  s.bom_no='' then (select MAX(bom_no) from tbl_bom_master where apex_sales_part=s.apex_sales_part) else '' end as suggest_bom,
        s.element, s.material, s.gds_spec_receive_date,s.gds_rev_spec_receive_date
        ,(select COUNT (*) from  view_sample_with_all_material x
        WhERE x.sample_order_id=s.sample_order_id AND x.material<>''
        AND 
        x.element in('upper_Leather_1','LEATHER-1','upper_Leather_2','LEATHER-2','Lining_1','LINING-1','Lining_2','LINING-2','OUT SOLE','Sole','Sock_Material','SOCKS  MATERIAL 1')
        ) c_srf
        from
        view_sample_with_all_material s
        where
        s.material<>''
        AND 
        s.element in('upper_Leather_1','LEATHER-1','upper_Leather_2','LEATHER-2','Lining_1','LINING-1','Lining_2','LINING-2','OUT SOLE','Sole','Sock_Material','SOCKS  MATERIAL 1')
        $condition
        order by s.sample_order_no, s.element";

	$rs=odbc_exec($conn_db,$sql);




	echo '<div class="col-md-8">';
	
        if(odbc_num_rows($rs)>0){
        ?>
        <form method="post" action="techsheet.php">
        <input type="hidden" name="sql" value="gds_spec_receive_update_submit">
        <input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
        <div class="widget">
            <div class="widget-title text-right">
            <button type="submit" class="btn btn-small">UPDATE</button>
            </div>
            <div class="padded">
            
                <table class="table table-condensed table-bordered" id="checkboxes">
                    <tr>
                        <th><input type="checkbox" id="checkall"></th><th>Sample Order No</th><th>Customer</th>
                        <th>Article</th><th>Last</th>
                        <th>BOM No</th><th>Suggest BOM</th>
                        <th>Receive Date</th><th>Revised Receive</th><th>Element</th><th>Material</th>
                    </tr>

                    <?php


$sample_order_no = '';


    while (odbc_fetch_row($rs)) {
          echo "<tr>";

            $gds_spec_receive_date=odbc_result($rs,'gds_spec_receive_date');
                            if( $gds_spec_receive_date=='' ||  date("Y-m-d",strtotime($gds_spec_receive_date))=='1970-01-01'){
                                $gds_spec_receive_date="";
                                }else{
                                 $gds_spec_receive_date=date("Y-m-d",strtotime(odbc_result($rs,'gds_spec_receive_date')));
                                 }
                            

                             $gds_rev_spec_receive_date=odbc_result($rs,'gds_rev_spec_receive_date');
                            if( $gds_rev_spec_receive_date=='' ||  date("Y-m-d",strtotime($gds_rev_spec_receive_date))=='1970-01-01'){
                                $gds_rev_spec_receive_date="";
                                }else{
                                    $gds_rev_spec_receive_date=date("Y-m-d",strtotime(odbc_result($rs,'gds_rev_spec_receive_date')));
                                }

          if(odbc_result($rs,"c_srf") == 1){
            
              
                echo '
                                <td><input type="checkbox" class="chkbox" name="sample_order_id[]" value="'.odbc_result($rs,"sample_order_id").'"></td>
                                <td>'.odbc_result($rs,"sample_order_no").'</td>
                                <td>'.odbc_result($rs,"cust_name").'</td>
                                <td>'.odbc_result($rs,"apex_sales_part").'</td>
                                <td>'.odbc_result($rs,"last").'</td>
                                
                                <td>'.odbc_result($rs,"bom_no").'</td>

                                <td >';

                                if(odbc_result($rs,"suggest_bom")==""){
                                    echo "";
                                    }else{
                                    echo '<input type="hidden" name="suggest_bom'.odbc_result($rs,"sample_order_id").' value="'.trim(odbc_result($rs,"suggest_bom")).'" ><span class="badge badge-green">'.trim(odbc_result($rs,"suggest_bom")).'</span>';
                                    }
                            echo '
                                </td>

                                <td><input type="text" class="datepicker input-small" name="spec_receive_date'.odbc_result($rs,"sample_order_id").'" value="'.$gds_spec_receive_date.'"></td>
                                <td><input type="text" class="datepicker input-small"  name="rev_spec_receive_date'.odbc_result($rs,"sample_order_id").'" value="'.$gds_rev_spec_receive_date.'"></td>

                            ';
              
          }else{
          
               if(odbc_result($rs,"sample_order_no") != $sample_order_no){
                       echo '<td rowspan="'.odbc_result($rs,"c_srf").'">
                       <input type="checkbox" class="chkbox" name="sample_order_id[]" value="'.odbc_result($rs,"sample_order_id").'"></td>
                                <td rowspan="'.odbc_result($rs,"c_srf").'">'.odbc_result($rs,"sample_order_no").'</td>
                                <td rowspan="'.odbc_result($rs,"c_srf").'">'.odbc_result($rs,"cust_name").'</td>
                                <td rowspan="'.odbc_result($rs,"c_srf").'">'.odbc_result($rs,"apex_sales_part").'</td>
                                <td rowspan="'.odbc_result($rs,"c_srf").'">'.odbc_result($rs,"last").'</td>
                                <td rowspan="'.odbc_result($rs,"c_srf").'">'.odbc_result($rs,"bom_no").'</td>

                                <td rowspan="'.odbc_result($rs,"c_srf").'">';

                                if(odbc_result($rs,"suggest_bom")==""){
                                    echo "";
                                    }else{
                                    echo '<input type="hidden" name="suggest_bom'.odbc_result($rs,"sample_order_id").'" value="'.trim(odbc_result($rs,"suggest_bom")).'" >
                                        <a href="#" class="suggestBOM popover2" data-toggle="popover" data-title="BOM Details" data-api-parameter="'.trim(odbc_result($rs,"suggest_bom")).'">
                                    <span class="badge badge-green ">'.trim(odbc_result($rs,"suggest_bom")).'</span>
                                    </a>';
                                }
                            echo '
                                </td>
                                
                                <td rowspan="'.odbc_result($rs,"c_srf").'"><input type="text" class="datepicker input-small" name="spec_receive_date'.odbc_result($rs,"sample_order_id").'" value="'.$gds_spec_receive_date.'"></td>
                                <td rowspan="'.odbc_result($rs,"c_srf").'"><input type="text" class="datepicker input-small"  name="rev_spec_receive_date'.odbc_result($rs,"sample_order_id").'" value="'.$gds_rev_spec_receive_date.'"></td>
                            ';
              
                   

                }
          }

           $sample_order_no=odbc_result($rs,"sample_order_no");
            echo '<th>'. strtoupper(str_replace("_", " ", odbc_result($rs,"element"))).'</th>
                                <td>'.odbc_result($rs,"material").'</td>';
                            

            echo "</tr>";


      }


                       
                    

				/*		while(odbc_fetch_row($rs)){

                             $gds_spec_receive_date=odbc_result($rs,'gds_spec_receive_date');
                            if( $gds_spec_receive_date=='' ||  date("Y-m-d",strtotime($gds_spec_receive_date))=='1970-01-01'){
                                $gds_spec_receive_date="";
                                }else{
                                 $gds_spec_receive_date=date("Y-m-d",strtotime(odbc_result($rs,'gds_spec_receive_date')));
                                 }
                            

                             $gds_rev_spec_receive_date=odbc_result($rs,'gds_rev_spec_receive_date');
                            if( $gds_rev_spec_receive_date=='' ||  date("Y-m-d",strtotime($gds_rev_spec_receive_date))=='1970-01-01'){
                                $gds_rev_spec_receive_date="";
                                }else{
                                    $gds_rev_spec_receive_date=date("Y-m-d",strtotime(odbc_result($rs,'gds_rev_spec_receive_date')));
                                }
                              
                          
							echo '<tr>
								<td><input type="checkbox" class="chkbox" name="sample_order_id[]" value="'.odbc_result($rs,"sample_order_id").'"></td>
								<td>'.odbc_result($rs,"sample_order_no").'</td>
								<td>'.odbc_result($rs,"cust_name").'</td>
								<td>'.odbc_result($rs,"upper_1").'</td>
								<td><input type="text" class="datepicker input-small" name="spec_receive_date'.odbc_result($rs,"sample_order_id").'" value="'.$gds_spec_receive_date.'"></td>
								<td><input type="text" class="datepicker input-small"  name="rev_spec_receive_date'.odbc_result($rs,"sample_order_id").'" value="'.$gds_rev_spec_receive_date.'"></td>
							</tr>';
						}
					?>*/
                    ?>
				</table>
			
			</div>
			</div>
			</form>
		<?php

	}else{
		echo '<div class="alert alert-danger">Sorry, no result found.</div>';
	}

	echo '</div>';

	?>
    <style>
    .popover2{
    display:block !important;
    max-width: 400px!important;
    width:auto;
}    
    </style>

		<script>
			$(function(){


            $("#checkall").click(function () {
                if ($("#checkall").is(":checked")) {
                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                    //$("#checkboxes table tbody tr").css("background-color", "#A1CD5F");

                } else {
                    $("#checkboxes").find(":checkbox").attr("checked", this.checked);
                   // $("table tbody tr").css("background-color", "#FFFFFF");
                }
            });



            $('body').on('click', '.chkbox', function () {

                var id = $(this).attr('id');

                if ($(".chkbox").is(":checked")) {
                    var row = $(this).parents('tr');
                  //  row.css("background-color", "#A1CD5F");
                } else {
                    var row = $(this).parents('tr');
                  //  row.css("background-color", "#FFFFFF");
                }

            });



 $(".suggestBOM").popover({
        trigger: 'hover'

    }).on('shown.bs.popover', function () {

        var popover = $(this);
        var contentEl = popover.next(".popover").find(".popover-content");
        // Show spinner while waiting for data to be fetched
        contentEl.html("<i class='fa fa-spinner fa-pulse fa-2x fa-fw'></i>");

        var myParameter = popover.data('api-parameter');
        // $.getJSON("http://ipinfo.io/" + myParameter)
        // .done(function (data) {
        //   var result = '';
        //   if (data.org) {
        //     result += data.org + '<br>';
        //   }
        //   if (data.city) {
        //     result += data.city + ', ';
        //   }

        //   if (data.region) {
        //     result += data.region + ' ';
        //   }
        //   if (data.country) {
        //     result += data.country;
        //   }
        //   if (result == '') {
        //     result = "No info found.";
        //   }
        //   contentEl.html(result);
        // }).fail(function (data) {
        //   result = "No info found.";
        //   contentEl.html(result);
        // });

        $.get("techsheet/gds_spec_receive.php?token=bom_dtls&id="+ myParameter)
         .done(function(result){
                contentEl.html(result);
         });

    });



			});
		</script>
	<?php
}


function gds_spec_receive_update_submit(){

	require('admin/connection.php');
    $Sample_bom = new Sample_bom();
        
            $Return = odbc_autocommit($conn_db, FALSE);
           


	            if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
	                $msg = "Form Already Submitted ";
	                message($msg);
	                return false;
	            endif;
		            $_SESSION['prevFormID'] = $_POST['user_from_id'];

					$sample_order_id=$_POST['sample_order_id']; 
                    $entry_date = date('Y-m-d');
                

				foreach($sample_order_id as $k=>$id){
					$spec_receive_date=date("Y-m-d",strtotime($_POST['spec_receive_date'.$id]));
					$rev_spec_receive_date=date("Y-m-d",strtotime($_POST['rev_spec_receive_date'.$id]))	;


                    if(isset($_POST['suggest_bom'.$id])){
                          $BOM_No = trim($_POST['suggest_bom'.$id]);
                          $Sample_bom->sample_migrate_process($id, $BOM_No, $entry_date);
						  //$Sample_bom->release_process($id);
           
                    }

            				$sql="UPDATE tbl_sample_order SET gds_spec_receive_date='$spec_receive_date' , gds_rev_spec_receive_date='$rev_spec_receive_date' WHERE sample_order_id=$id";
            				odbc_exec($conn_db,$sql);

            				$sql="UPDATE tbl_sample_info SET gds_spec_receive_date='$spec_receive_date' , gds_rev_spec_receive_date='$rev_spec_receive_date' WHERE sample_order_id=$id";
            			 odbc_exec($conn_db,$sql);
					}
			 if (!odbc_error()) {
	                odbc_commit($conn_db);
	                ?>
	                <script language="javascript">	alert("GDS Spec Reveive Date update Successfully");</script>
	                <?php
	            } else {
	                odbc_rollback($conn_db);
	            }

	            odbc_close($conn_db);

}
 ?>

