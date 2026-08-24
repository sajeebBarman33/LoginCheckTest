<?php

function Srf_bom_material_search(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

	
		<ul>			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a>
			</li>
			<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

	<div class="main-area">
		<div class="table-content">		
					
			
			<div class="container-fluid">
				<div class="row-fluid">
				
				<!--Start MRP Order Receive -->
					<div class="span3">

						<form method="POST" action="reports.php">
                        <input type="hidden" name="sql" value="Srf_bom_material_search_result">

                        <div class="widget">
                            <div class="widget-title">
                                Search Criteria
                            </div>
                            <div class="padded">

                           
                            <div class="thumbnail">
                            Data Soruce
                            <select name="data_source"  class="form-control">
                                    <option value="OMS">OMS</option>
                                    <option value="ILD">ILD</option>
                                </select>
                            <br/>
                            <input type="checkbox" name="chk_season"> SEASON</br>
                                <select name="season"  class="input-mini">
                                    <option value=""></option>
                                    <option value="AW">AW</option>
                                    <option value="SS">SS</option>
                                </select>
                                <select name="season_year" class=" input-mini">
                                    <option value=""></option>
                                    <?php
                                    $y=date("y")+1;
                                    
                                        for($y;$y>14;$y--){
                                        echo '<option value="'.$y.'">'.$y.'</option>';        
                                        }
                                    ?>
                                </select>
                                <br/>
                            <input type="checkbox" name="chk_id"> Sample No
                                <input type="text" class="form-control" name="sample_order_no">
                            <br/>
                            <input type="checkbox" name="chk_sample_type" checked="checked"> SAMPLE TYPE</br>
                                <select type="text" name="sample_type" class="form-control">
                                    <option value="Sales Sample"> Sales Sample </option>
                                    <option value="Confirmation Sample"> Confirmation Sample </option>
                                    <option value="Publicity Sample"> Publicity Sample </option>
                                    <option value="Fair Sample">Fair Sample </option>
                                    <option value="Fit Test Sample"> Fit Test Sample </option>
                                    <option value="Lab Test Sample"> Lab Test Sample</option>
                                    <option value="Development Sample"> Development Sample</option>
                                </select>
            <br/>
                            <input type="checkbox" name="chk_bom_no">BOM No
                             <input type="text" name="bom_no" class="form-control">  
                            </div>

                                <button type="submit" class="btn btn-default">Search</button>
                            </div>
                        </div>
                    </form>


						
					</div>
	<?php
}

function Srf_bom_material_search_result(){

 			Srf_bom_material_search();
                ?>
                <div class="col-md-9">
                    <?php
                    include('admin/connection.php');

                    $condition="";

                    $user_id = $_SESSION['SESS_MEMBER_ID'];
                    if(isset($_POST["chk_id"])){
                    	$srf=$_POST["sample_order_no"];
                        $condition.=" AND s.sample_order_no='$srf'";
                    }

                    if(isset($_POST["chk_season"])){
                        $season = $_POST['season'];
                        $season_year = $_POST['season_year'];
                        $condition.=" AND s.Season='$season' AND s.season_year=$season_year";
                    }

                   

                    if(isset($_POST["chk_group_no"])){
                        $group_no = $_POST['group_no'];
                        $condition.=" AND s.group_no='$group_no'";
                    }


                    if(isset($_POST["chk_bom_no"])){
                        $bom_no = $_POST['bom_no'];
                        $condition.=" AND s.bom_no=$bom_no";
                    }

                    if(isset($_POST["chk_sample_type"])){
                        $sample_type = $_POST['sample_type'];
                        $condition.=" AND s.sample_type='$sample_type'";
                    }

                    

                    if($_POST["data_source"]=="OMS"){

                    

/*** SRF with Mateial START **/
                 $columns='';
                    
                    $q = " select  element from tbl_bom b, tbl_sample_info s where b.BOM_NO=s.BOM_NO and s.valid=1  $condition  GROUP BY b.element order by b.element;";
                  
                    $rrs=odbc_exec($conn_db,$q);

                        while(odbc_fetch_row($rrs)){
                            $val=odbc_result($rrs,'element');
                            $columns.= "[".$val."],";
                        }

                 $columns=rtrim($columns,",");

                     $sql="select BOM_NO,sample_order_no, cust_code, cust_name, sample_type, pair sampleQty, productionQty, LAST,APEX_SALES_PART, $columns  
                          FROM (
                            SELECT b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, s.sample_order_no, s.cust_code, s.cust_name, s.sample_type, s.pair, s.productionQty FROM 
                                  tbl_BOM b, tbl_sample_info s
                                  WHERE b.bom_no=s.bom_no $condition
                                 GROUP BY b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, s.sample_order_no,s.cust_code, s.cust_name, s.sample_type, s.pair, s.productionQty
                        ) as X
                        PIVOT (
                        max(MATERIAL)
                        for ELEMENT in ($columns)
                        ) as PVT GROUP BY BOM_NO,sample_order_no,LAST,APEX_SALES_PART,cust_code, cust_name, sample_type,pair, productionQty, $columns;
                        ";  


                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SRF WHITH MATERIAL DETAILS';
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

                    $query = "SELECT distinct s.sample_order_id,s.season,s.season_year,s.sample_order_no,s.pd_sl_no"
                            . ", s.BOM_NO,s.apex_sales_part,s.last,a.old_apex_article FROM [tbl_sample_info] s LEFT OUTER JOIN  tbl_article_last a on s.apex_sales_part=a.apex_sales_part"
                            . " where  s.valid=1 $condition";

                    $rs = odbc_exec($conn_db, $query);
                     echo '<div class="widget">'
                    . '<div class="widget-title">SEARCH RESULT';
                     ?>
    <a href="write_excel.php" id="excel" class="btn btn-mini btn-primary pull-right" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
    <?php
                    echo '</div>';
                    echo '<div class="table-responsive padded">';
                    echo '<table class="table table-condensed table-datatable" id="datatable-3">
			<thead>
				<tr>
                	<td>SEASON</td>
					<td>SAMPLE ORDER NO</td>
					<td>PD SERIAL NO</td>
					<td>BOM NO</td>
					<td>ARTICLE</td>
                    <td>OLD ARTICLE</td>
					<td>LAST</td>
				</tr>
			</thead>
		  <tbdoy>
		  ';
                    while (odbc_fetch_row($rs)) {
                        echo '
			<tr>
                
				<td>' . odbc_result($rs, "season") . odbc_result($rs, "season_year") . '</td>
				<td>' . odbc_result($rs, "sample_order_no") . '</td>
				<td>' . odbc_result($rs, "pd_sl_no") . '</td>
				<td>' . odbc_result($rs, "BOM_NO") . '</td>
				<td>' . odbc_result($rs, "apex_sales_part") . '</td>
                                <td>' . odbc_result($rs, "old_apex_article") . '</td>
                                    
				<td>' . odbc_result($rs, "last") . '</td>
				';
                        ?>
                      
                        </tr>
                        <?php
                    }
                    echo '</tbody>
		</table>';
                    echo '</div>
		</div>
	
	';
// OMS DATA 
}else{
	//start ILD DATA


 $columns='';
            
            $q = "SELECT  element from tbl_bom b, tbl_bom_info_gds s where b.BOM_NO=s.BOM_NO and isnull(b.element,'') not in('','last')  $condition  GROUP BY b.element order by b.element;";
          
            $rrs=odbc_exec($conn_db,$q);

                while(odbc_fetch_row($rrs)){
                    $val=odbc_result($rrs,'element');
                    $columns.= "[".$val."],";
                }

         $columns=rtrim($columns,",");

             $sql="SELECT BOM_NO,sample_order_no,cust_code, cust_name, sample_type, pair sampleQty, productionQty, brand, logo,LAST,APEX_SALES_PART, $columns  
                  FROM (
                    SELECT b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, s.sample_order_no, s.cust_code, s.cust_name, 
                     s.sample_type, s.pair, s.productionQty, s.brand, s.logo FROM 
                          tbl_BOM b, tbl_bom_info_gds s
                          WHERE b.bom_no=s.bom_no $condition
                         GROUP BY b.BOM_NO,b.LAST,b.APEX_SALES_PART,b.ELEMENT, b.MATERIAL, s.sample_order_no,s.cust_code, s.cust_name, s.sample_type, s.pair, s.productionQty,s.brand, s.logo
                ) as X
                PIVOT (
                max(MATERIAL)
                for ELEMENT in ($columns)
                ) as PVT GROUP BY BOM_NO,sample_order_no,LAST,APEX_SALES_PART,cust_code, cust_name, sample_type,pair, productionQty, brand, logo, $columns;
                ";  


                 $sql2="
                    SELECT s.sample_order_no, s.cust_code, s.cust_name, 
                     s.sample_type, s.brand, s.logo FROM 
                           tbl_bom_info_gds s
                          WHERE pno=2 $condition
                ";  

	$r = odbc_exec ( $conn_db, $sql2 );
	
	 $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'SRF WHITH MATERIAL DETAILS';
                    $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $sql;

	?>
		 
		 	<div class="widget">
                            <div class="widget-title">
                                  <a href="write_excel.php" id="excel" class="btn btn-mini btn-primary pull-right" target="_blank"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
                            </div>
                            <div class="padded">

				
						<?php
					echo ODBCToHTMLTable($r, ' class="table table-bordered table-condensed table-datatable" id="datatable-1"', " nowrap");
					?>
					</div>
				</div>
		</div>
				<!-- box -->
<?php
	}

?>
</div>
</div>
</div>
<?php

}


?>