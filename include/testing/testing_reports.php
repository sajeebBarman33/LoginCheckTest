<?php 
		if(isset($_GET["token"]) && $_GET["token"]=="test fail result detials"){

			include("../../admin/connection.php");
			include("../../admin/auth.php");

			$condition="";

			if(isset($_GET["chk_season"])){
					$ord_season=$_GET['season'];
					$_ord_season_year=$_GET['season_year'];
				$condition.=" AND o.ord_season='$ord_season' AND o.ord_season_year	=$_ord_season_year";
			}
			if(isset($_GET["chk_cust"])){
					$cust_code=$_GET['customer'];
				$condition.=" AND o.cust_code	='$cust_code' ";
			}
			if(isset($_GET["chk_cd_date"])){
					$date_from=$_GET['date_from'];
					$date_to=$_GET['date_to'];
					
				$condition.=" AND o.cd_date between	'$date_from' AND '$date_to' ";
			}

	 $sql="select  t.trf_no,o.cust_code,o.cust_name,o.shop_order_no ,t.test_name,t.material,trm.SUPPLIER, t.method,t.limit,t.result_test_wise   
        from tbl_order o
                inner join tbl_testing_sample s ON o.order_id=s.order_id
                inner join tbl_test_result_status re ON re.sample_req_code=s.sample_req_code
                left outer join tbl_test_result_details t ON s.sample_req_code=t.sample_req_code
                left outer join tbl_test_request_material trm on t.sample_req_code=trm.sample_req_code AND t.MATERIAL=trm.MATERIAL
        where re.result='Fail' $condition";


         $sql="SELECT  
t.trf_no,
season,
cust_name,
shop_order_no,
test_name,
t.material,
materialdesc,
supplier,
method,
limit,
result_test_wise,
s.test_lab lab_name,
test_result_no,
invoice_no,
invoice_value,
inv_currency,
payment_status,
trf_result_due_date,
result_date,
inv_rec_date,
inv_send_date,
update_time
        from tbl_order o
                inner join tbl_testing_sample s ON o.order_id=s.order_id
                inner join tbl_test_result_status re ON re.sample_req_code=s.sample_req_code
                left outer join tbl_test_result_details t ON s.sample_req_code=t.sample_req_code
                left outer join tbl_test_request_material trm on t.sample_req_code=trm.sample_req_code AND t.MATERIAL=trm.MATERIAL
        where re.result='Fail' $condition";

		
		$rs=odbc_exec($conn_db,$sql);


		 $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'TEST FAIL REPORT DETAILS ';
         $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

         ?>

		
			<div class="widget">
			<div class="padded">
			Download <a href="write_excel.php" id="excel" target="_blank" class=" btn btn-mini btn-primary"><i class="fa fa-file-excel-o" aria-hidden="true"></i> </a>
			<table class="table table-bordered" width=100%>
			<thead>
				<tr>
					<th>TR ID</th>
					<th>Customer</th>
					<th>Shop Order</th>
                    <th>Test Name </th>
					<th>Material</th>
                    <th>Supplier</th>
					<th>Method</th>
					<th>Limit</th>
					<th>Result</th>
				</tr>
			</thead>
			<tbody>

         <?php
         	while(odbc_fetch_row($rs)){
         		echo '<tr>';
         			echo '<td>'.odbc_result($rs, "trf_no").'</td>';
         			echo '<td>'.odbc_result($rs, "cust_name").'</td>';
         			echo '<td>'.odbc_result($rs, "shop_order_no").'</td>';
         			echo '<td>'.odbc_result($rs, "test_name").'</td>';
                    echo '<td>'.odbc_result($rs, "material").'</td>';
                    echo '<td>'.odbc_result($rs, "SUPPLIER").'</td>';
         			echo '<td>'.odbc_result($rs, "method").'</td>';
         			echo '<td>'.odbc_result($rs, "limit").'</td>';
         			echo '<td>'.odbc_result($rs, "result_test_wise").'</td>';

         		echo '</tr>';
         	}

         	echo '<tbody>';
         	echo '</table>
         	</div>
         	</div>
         	';


			exit;
		}


	/**
	 * Test Fail Report Details
	 */



if (isset ( $_POST ['key'] ) && $_POST ['key'] == "deviation_check" && isset ( $_POST ["order_id"] )) {
    
    $rpt = new TestReport ();
    $order_id = $_POST ['order_id'] [0];
    $sample_req_code = $_POST ['sample_req_code'];
    
    $rpt->bom_deviated_material_details ( $order_id, $sample_req_code );
    
    exit ();
}



	/**
	* 
	*/
	class TestReport 
	{
		
		

	function test_fail_details(){
		include("admin/connection.php");
		?>
	 <div class="sidebar">
        <ul>
            <li><a href="home_ib.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
        </ul>
    </div>

    <div class="main-area">
        <div class="table-content">
            <div class="headerbar">
                <div style="padding:1px;">
                    <h4>TEST FAIL RESULT DETAILS</h4>
                </div>
            </div>
            <div class="row-fluid">
                <div class="col-md-3">
                	<div class="widget">
                		<div class="padded">
                			<form id="fail_report_form">
                					<input type="hidden" name="token" value="test fail result detials">
                			<table width=100% >
                					<tr>
                							<th colspan=2><input type="checkbox" name="chk_season"> SEASON</th>
                							</tr>
                					<tr>
                							<td  colspan=2>
                							<select class="input-mini" name="season">
                								<option>SS</option>
                								<option>AW</option>
                							</select>
                							<select  class="input-mini" name="season_year">
                									<?php for($i=14;$i<(date("y")+2); $i++){
                										echo '<option>'.$i.'</option>';
                									}
                								?>
                							</select>
                									
                							</td>
                					</tr>
                					<tr>
                							<th  colspan=2><input type="checkbox" name="chk_cust"> CUSTOMER</th>
                							</tr>
                					<tr>
                							<td  colspan=2>
                								<select class="form-control	" name="customer">
                									<option><-- Customer --></option>
                									<?php
                										$sql="SELECT * FROM tbl_customer";
                										$rs=odbc_exec($conn_db, $sql);
                										while(odbc_fetch_row($rs)){
                											echo '<option value="'.odbc_result($rs, "cust_code").'">'.odbc_result($rs, "cust_name").'</option>';
                										}
                									?>
                								</select>
                							</td>
                					</tr>
                					<tr class="text-center">
                							<th colspan=2><input type="checkbox" name="chk_cd_date"> CD DATE</th>
                					</tr>
                					<tr>
                							<th> FROM</th>
                							<td>
                							<input type="text" class="form-control datepicker" name="date_from">
                							</td>
                					</tr>
                					<tr>
                							<th> TO</th>
                							<td><input type="text" class="form-control datepicker" name="date_to"></td>
                					</tr>
                					
                					<tr>
                							<th><a  class="btn btn-success form-control" name="date_to" id="test_fail_param_sub">SUBMIT</a> </th>
                							<td></td>
                					</tr>
                					
                					
                			</table>
                			</form>
                		</div>
                	</div>
                </div>
                <div class="col-md-9" id="fail_details">
                </div>
                <div class="" id="sysaid">
                <!--<IFRAME id="EndUserP" SRC="http://172.16.1.10:8080/EndUserPortal.jsp?noframe=YES" ></IFRAME>-->
                </div>
                
            </div>
            <script>

            		$(function(){
            			$("#test_fail_param_sub").on("click",function(){
            				var form= $("#fail_report_form").serialize();
            				console.log(form);
            				$.ajax({
            					url:"include/testing/testing_reports.php",
            					data:form,
            					beforeSend:function(){
            						$("#fail_details").html('<i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i><span class="sr-only">Loading...</span> ');
            					},
            					success:function(result){
            						$("#fail_details").html(result);
            					}
            				});

            			});
                       

                        function resize()
                        {
                            var heights = window.innerHeight-50;
                            document.getElementById("EndUserP").style.height = heights + "px";
                            
                            var sidebar= document.getElementsByClassName("sidebar")[0].clientWidth;
                            console.log(sidebar);
                             var width = window.innerWidth-sidebar;
                            document.getElementById("EndUserP").style.width = width + "px";
                        }
                        resize();
                        window.onresize = function() {
                            resize();
                        };

            		});
            </script>
		<?php

	}

   function bom_deviated_material_details($order_id, $sample_req_code) {
        if (file_exists ( "admin/connection.php" )) {
            include ("admin/connection.php");
        } else {
            include ("../../admin/connection.php");
            include ("../../admin/auth.php");
        }
        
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
        
        $user_id = $_SESSION ['SESS_MEMBER_ID'];
        $e_message = '';
        $e_message .= $style;
        
        $sql = "select bom_no from view_im_order_with_sample where order_id in($order_id) ";
        $x = odbc_exec ( $conn_db, $sql );
        $bom_no = odbc_result ( $x, "bom_no" );
        
        $sql2 = "SELECT DISTINCT(a.ELEMENT) ELEMENT FROM
        (SELECT ELEMENT from [tbl_BOM]  where bom_no='$bom_no'
        UNION ALL
        SELECT ELEMENT from [tbl_test_request_material] where [sample_req_code]='$order_id') a";
        
        $r = odbc_exec ( $conn_db, $sql2 );
        $r1 = odbc_exec ( $conn_db, $sql2 );
        while ( odbc_fetch_row ( $r ) ) {
            $all_element [trim ( odbc_result ( $r, "ELEMENT" ) )] ["NEW_M"] = "";
            $all_element [trim ( odbc_result ( $r, "ELEMENT" ) )] ["OLD_M"] = "";
        }
        
        $b = "SELECT * from [tbl_BOM]  where bom_no=$bom_no";
        $new = odbc_exec ( $conn_db, $b );
        
        $bom_row = 0;
        while ( odbc_fetch_row ( $new ) ) {
            $all_element [trim(odbc_result ( $new, "ELEMENT" ))] ["NEW_M"] = trim ( odbc_result ( $new, "MATERIAL" ) );
            $bom_row ++;
        }
        
        /*
         * echo $bom_row;
         * if($bom_row==0)
         * goto x;
         */
        
        $c = "SELECT * from [tbl_test_request_material]  where [sample_req_code]='$sample_req_code'";
        $old = odbc_exec ( $conn_db, $c );
        
        while ( odbc_fetch_row ( $old ) ) {
            $all_element [trim(odbc_result ( $old, "ELEMENT" ))] ["OLD_M"] = trim ( odbc_result ( $old, "MATERIAL" ) );
        }
        
        $table = '
                    <table style="text-align: center; padding:3px; border:1px; width:100%">
<thead>
<tr>
                            <th rowspan="2">Element</th>
                            <th colspan="2">Material</th>
                            
                           
                    </tr>
                    <tr>    
                            <th style="color:green">BOM Material</th>
                            <th style="color:red">Test Sample Material</th>
                            
                    </tr>
</thead>
<tbody>
';
        
        $aa = 0;
        // print_r($all_element);
        
        foreach ( $all_element as $key => $val ) {
            $aa ++;
            $chk = 0;
            $row = "";
            // Material Check
            $m_new="";
            if(array_key_exists("NEW_M",$val)){
                $m_new=$val["NEW_M"];
            }
            $m_old="";
            if(array_key_exists("NEW_M",$val)){
                $m_old=$val["OLD_M"];
            }
            
            if ($m_new != $m_old) {
                $row .= '<tr><th>' . $key . '</td><td style="color:green">' . $m_new . '</td><td style="color:red">' . $m_old . '</td>';
                $chk = 1;
            } else {
                $row .= '<tr><td>' . $key . '</td><td colspan=2>' . $m_new . '</td>';
                
            }
            
            $row .= '</tr>';
            
            if ($chk == 1) {
                $table .= $row;
            }
            $chk = 0;
        }
        
        if ($aa > 1) {
            $table .= '</tbody></table>';
        } else {
            $table = "<h2>There is no deviation found...</h2>";
        }
        
        $e_message .= $table;
        echo $e_message;
    }
}

?>

<script>


$(function(){
    $(".sample_req_number").on("click",function(){
        var srn=$(this).html();
        var regex = /(\d+)/g;
        var order_id=srn.match(regex);
        
        $.ajax({
            url:"include/testing/testing_reports.php",
            type:"POST",
            data:{key:"deviation_check", order_id:order_id, sample_req_code:srn},
            beforeSend:function(){
            },
            success:function(result){
                var tt='<div class="modal-dialog">';
                tt+='<div class="modal-content">';
                tt+='<div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button>';
                    tt+='      <h4 class="modal-title">'+srn+'</h4>';
                tt+='</div>';
                tt+='<div class="modal-body">';
                tt+=result;
                
                tt+='</div>';
                tt+='</div>';
                tt+='</div>';
                $('#email_modal_body').html(tt);
                
                $('#email_Modal').modal({show:true});
                
            }
        });

    });
});

</script>