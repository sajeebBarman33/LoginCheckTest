<?php
//include("home.php");
//include("admin/auth.php");

// if(isset($_POST["submit"])){
// 	$season = $_POST["ord_season"];
// 	$season_year = $_POST["ord_season_year"];
// 	$apex_sales_part = $_POST["article"];
// }
function recap_search(){
?>


 <form method="POST" action="home.php">
     <input type="hidden" name="sql" value="recap_list">


	
		<div class="main-area">


			
		<div class="table-content">
		
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>RECAP CATALOGUE</h4>
			</div>
		</div>		
		<div class="container-fluid">
    
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>PRICE RECAP PDF</h5>
					</div>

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
                                                        $rs = odbc_exec($conn_gsdb, "SELECT distinct season_year FROM tbl_recap where season_year is not null order by season_year");
                                                        while (odbc_fetch_row($rs)) {
                                                            $ord_season_year = odbc_result($rs, "season_year");
                                                            echo '<option value="' . $ord_season_year . '">' . $ord_season_year . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-sm-12 checkbox checkbox-info">
                                                    <input id="chk_sales_part" name="chk_sales_part" value="sales_part" class="styled" type="checkbox">
                                                    <label for="chk_sales_part">
                                                        SALES PART
                                                    </label>
                                                </div>
                                                <div class="col-sm-12">
												<select name="article" class="form-control">
														<option></option>
														<?php
															include ('admin/connection.php');
															
															$sql2 = "SELECT distinct apex_sales_part FROM [tbl_recap] ORDER BY apex_sales_part";
															
															$rs2 = odbc_exec ($conn_gsdb, $sql2 );
															if (! $rs2) {
																exit ( "Error in SQL" . $rs2 );
															}
															
															while ( odbc_fetch_row ( $rs2 ) ) {
																$art = odbc_result ( $rs2, "apex_sales_part" );
																
																echo '<option value="' . $art . '">' . $art . '</option>';
															}
															?>
												</select>
                                                    
                                                </div>

                                                <div class="col-sm-12 checkbox checkbox-info">
                                                    <input id="chk_last" name="chk_last" value="last" class="styled" type="checkbox">
                                                    <label for="chk_last">
                                                        LAST
                                                    </label>
                                                </div>

                                                <div class="col-sm-12">
											     	<select name="last" class="form-control">
																			<option></option>
																			<?php
															include ('admin/connection.php');
															
															$sql = "SELECT distinct last FROM [tbl_recap] ORDER BY last";
															
															$rs = odbc_exec ( $conn_gsdb, $sql );
															if (! $rs) {
																exit ( "Error in SQL" . $rs );
															}
															
															while ( odbc_fetch_row ( $rs ) ) {
																$lst = odbc_result ( $rs, "last" );
																
																echo '<option value="' . $lst . '">' . $lst . '</option>';
															}
															?>
													</select>
                                                </div>
												<div class="col-sm-12 checkbox checkbox-info">
                                                    <input id="chk_sample_order" name="chk_sample_order" value="sample_no" class="styled" type="checkbox">
                                                    <label for="chk_sample_order">
                                                        SAMPLE ORDER NO
                                                    </label>
                                                </div>
												<div class="col-sm-12">
													<input type="text" name="sample_no">
										
												</div>
												<div></div>
												<div class="form-group">
													<input class="btn btn-primary" type="submit" name="Search"  >
												 </div>
                                            </div>

                     </div><!--padded-->



	                 
														</div>
			</div>
		</div>
		</div> </div>
		</div>
</form>

<?php
}
?>	
<?php


// $season = $_REQUEST["ord_season"];
// $season_year = $_REQUEST["ord_season_year"];
// $apex_sales_part =$_REQUEST["article"];
// $last = $_REQUEST["last"];
// $sample_order_no = trim($_REQUEST["sample_no"]);
	
// 	$condition = "";
// 	 if ($apex_sales_part != "")
// 	 	$condition .= " AND r.apex_sales_part='$apex_sales_part'";

// 	if($season !=" " && $season_year !="")
// 	$condition .= " AND r.season='$season' AND r.season_year= $season_year";
	
// 	 if ($last != "")
// 	 	$condition .= " AND r.last='$last'";

// 	if ($sample_order_no !="")
// 	$condition .= " AND r.referance_no like '$sample_order_no%' ";	
	
// 	// if ($group_no != "")
// 	// 	$condition .= " AND r.group_no='$group_no'";
	


// //$sql="SELECT  r.apex_sales_part, r.last, count(r.last) rows FROM tbl_recap r  where r.recap_status='Active' $condition group by r.apex_sales_part, r.last order by r.last, r.apex_sales_part ";
// //  $sql="SELECT  r.apex_sales_part,v.[LEATHER-1], r.last,r.referance_no FROM tbl_recap r ,tbl_bom_master m,view_bom_material_pivot  v   where  r.bom_no=m.bom_no and  v.bom_no=m.bom_no and  r.recap_status='Active' $condition";
// // $rs=odbc_exec($conn_gsdb, $sql);


// echo $query="SELECT r.sl,r.apex_sales_part, r.last, r.size, r.pair, r.price, r.request_date, r.referance_no,
// 				v.[LEATHER-1],v.[LEATHER-2],v.[LEATHER-3],v.[LEATHER-4],v.[LEATHER-5],v.[LEATHER-6],v.[LINING-1],v.[LINING-2],v.[OUT SOLE],case when v.[SOCKS MATERIAL 1] IS null then  v.[SOCKS MATERIAL(PRE-ATTACHED)] 
// 				else v.[SOCKS MATERIAL 1] end [SOCKS]
// 			FROM tbl_recap r inner join tbl_bom_master m on r.bom_no=m.bom_no
// 			inner join view_bom_material_pivot  v on v.bom_no=m.bom_no 
// 			WHERE  r.recap_status='Active' $condition	
// 			order by  r.last,r.apex_sales_part";

// 	$r=odbc_exec($conn_gsdb, $query);

function recap_list(){
	$condition = '';
	if (isset($_POST['chk_season'])) {
		$ord_season = $_POST['ord_season'];
		$ord_season_year = $_POST['ord_season_year'];
		$condition.=" AND r.season='$ord_season' AND r.season_year=$ord_season_year ";
	}
	if (isset($_POST['chk_sales_part'])) {
		$sales_part = $_POST['chk_sales_part'];
		$condition.=" AND r.apex_sales_part='$sales_part' ";
	}
	if (isset($_POST['chk_last'])) {
		$last = $_POST['last'];
		

		$condition.=" AND r.last = '$last'";
	}
	if (isset($_POST['chk_sample_order'])) {
		$sample_order_no = trim($_POST['sample_no']);
		

		$condition.=" AND r.referance_no like '$sample_order_no%'";
	}		
?>
      

                            <div class="main-area">
                                <div class="table-content">
                                    <div class="headerbar">
                                        <div style="padding:1px;">
                                            <h4></h4>
                                        </div>
                                    </div>
                                    <div class="row-fluid">
                                        <div class="col-sm-12">
                                           
                                            <form method="POST" action="home_php.php">
                                                <input type="hidden" name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID']); ?>" >
                                                <input type="hidden" name="sql" value="recap_edit_submit">

                                                <div class="widget">
                                                    <div class="widget-title">

                                                    </div>
                                                </div>

                                                <div class="padded table-responsive">
                                                   <h2 style="text-align:center;">Recap List </h2>
												   <hr>
                                                    <?php
                                                    include('admin/connection.php');
													$query="SELECT r.sl,r.apex_sales_part, r.last, r.size, r.pair, r.price, r.request_date, r.referance_no,r.remarks,
													v.[LEATHER-1],v.[LEATHER-2],v.[LEATHER-3],v.[LEATHER-4],v.[LEATHER-5],v.[LEATHER-6],v.[LINING-1],v.[LINING-2],v.[OUT SOLE],case when v.[SOCKS MATERIAL 1] IS null then  v.[SOCKS MATERIAL(PRE-ATTACHED)] 
												   else v.[SOCKS MATERIAL 1] end [SOCKS]
											   FROM tbl_recap r inner join tbl_bom_master m on r.bom_no=m.bom_no
												inner join view_bom_material_pivot  v on v.bom_no=m.bom_no 
												WHERE  r.recap_status='Active' $condition	
												order by  r.last,r.apex_sales_part";
								   
                                                


                                      //  $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'SEARCH_QUERY'] = $query;
                                     //   $_SESSION[$_SESSION['SESS_MEMBER_ID'] . 'OUTPUT_FILE_NAME'] = 'Recap_list' . date("_d_M_Y h_i_s_a");

                                                    // CONVERT(VARCHAR, @myDateTime, 106)

                                                    $rst = odbc_exec($conn_gsdb, $query);

                                                    $sTable = ' Class="table table-datatable table-bordered table-heading table-condensed" id="datatable-3"';
                                                    $sRow = '';
                                                //    echo '<a href="write_excel.php" id="excel" target="_blank"><img alt="" src="images/excel.png" title="Export ot Excel" ></a>';

                                                    //  echo ODBCToHTMLTable($rst, $sTable, $sRow);
                                                    ?>
                                                    <table  Class="table table-datatable table-bordered table-heading table-condensed" id="recap_datatable">
                                                        <thead  >
                                                            <tr>
															<th>Sales Part</th>
															<th>Last</th>
															<th>Outsole</th>
															<th>Upper 1</th>
															<th>Upper 2</th>
															<th>Lining 1</th>
															<th>Lining 2</th>
															<th>Srf No</th>
															<th>Remarks</th>
															<th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                          

                                                            <?php
                                                            while (odbc_fetch_row($rst)) {
                                                               $sl = odbc_result($rst,"sl");
                                                               $apex_sales_part = odbc_result($rst, "apex_sales_part") ;
															   $last = odbc_result($rst, "last");
                                                               $outsole = odbc_result($rst, "OUT SOLE");
                                                               $leather1 = odbc_result($rst, "LEATHER-1");
                                                               $leather2 = odbc_result($rst, "LEATHER-2");
															   $lining1 = odbc_result($rst, "LINING-1");
                                                               $lining2 = odbc_result($rst, "LINING-2");
                                                               $referance_no = odbc_result($rst, "referance_no");
                                                               $remarks = odbc_result($rst, "remarks") ;
                                                             ?>
															 <tr>
																<td><?php echo $apex_sales_part ?></td>
																<td><?php echo $last ?></td>
																<td><?php echo $outsole ?></td>
																<td><?php echo $leather1 ?></td>
																<td><?php echo $leather2 ?></td>
																<td><?php echo $lining1 ?></td>
																<td><?php echo $lining2 ?></td>
																<td><?php echo $referance_no ?></td>
																<td><?php echo $remarks ?></td>
																 <td><button class="btn btn-secondary"><a href="recap_edit_form.php?&sl=<?php echo $sl ?>">Edit</a></button></td>
																</tr>
															 <?php 
                                                            }
                                                            ?>

                                                        </tbody>
                                                    </table>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                </form> <!--Form close-->
                            </div>
                        </div>
                        <?php
            }
            ?>
 <?php                    
function recap_edit_form(){
     include('admin/connection.php');
    // include("home.php");
    $sl= $_REQUEST['sl'];
    echo $sl;
    $sql = "Select * from tbl_recap where sl ='$sl' ";
    $rs = odbc_exec($conn_gsdb,$sql);

    while(odbc_fetch_row($rs)){
        $sl = odbc_result($rs,"sl");
        $sales_part = odbc_result($rs,"apex_sales_part");
        $leather1 = odbc_result($rs,"leather-1");
    }

?>
    <!-- <div class="container" style="margin-left: 100px;">
	   <h1 align="center">Construction Info Dashboard</h1>
	
        <form action=" function_construction_update.php" method="post">
        <div class="container">
            <div class="row">
            <input type="hidden" name="sl" value="<?php echo $sl ?>">
                <div class="form-group">
                    <label>Apex Sales Part</label>
                    <input type="text" name="sales_part" value="<?php echo $sales_part ?>">
                </div>
                <div class="form-group">
                    <label>Construction Category</label>
                    <input type="text" name="construction_category" value="<?php echo $construction_category ?>">
                </div>
                <input type="submit" value="Update">
                
            </div>
        </div>

        </form>

    </div> -->

    <form method="POST" action="recap_edit_submit.php" >	
<!-- <input type="hidden" id="sql" name="sql" value="construction_edit_form_submit"> -->
        <div class="sidebar">
            <ul>
                <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
                <!-- <li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		 -->
                <!-- <button type="submit"  value="Save"> 
                    <li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
                </button> -->
                <li>
                    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
                </li>
            </ul>
        </div>
        <div class="main-area">
      <div class="table-content">
         <div class="headerbar">
            <div style="padding:1px;">
               <h4>Construction Category Edit</h4>
            </div>
         </div>
         <div class="container-fluid">
            <div class="row-fluid">
               <div class="span4">
                  <div class="widget">
                     <div class="widget-title">
                        <h5>Construction Info Update</h5>
                     </div>
                     <div class="padded">
                     <input type="hidden" name="sl" value="<?php echo $sl ?>">
                     <div class="form-group">
                        <label>Apex Sales Part</label>
                        <input type="text" name="apex_sales_part" value="<?php echo $sales_part ?>">
                    </div>
                    <div class="form-group">
                        <label>Leather 1</label>
                        <textarea row=3 column=8 type="text" name="leather1" ><?php echo $leather1 ?></textarea>
                     </div>
			        <input type="submit" value="Update">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

      
   </form>

<?php
}
?>

<?php
//include("home.php");
//include("admin/auth.php");

if(isset($_POST["search"])){
	$season = $_POST["ord_season"];
	$season_year = $_POST["ord_season_year"];
	$apex_sales_part = $_POST["article"];
	$cust_name = $_POST["cust_name"];
	$referance_no = $_POST["referance_no"];
}
function recap_report_search(){
?>


	 <form method="POST" action="recap_pdf.php" target="_blank">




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
				<h4>RECAP</h4>
			</div>
		</div>		
		<div class="container-fluid">
    
		<div class="row-fluid">
		  
			<div class="span5">
				<div class="widget">
					<div class="widget-title">
						<h5>RECAP PDF</h5>
					</div>
			
					<div class="padded">	
					<div class="form-group">
	                 	<label>SRF NO</label>
						<input type="text" name="referance_no" class="form-control">
	                 </div>
                      <div class="form-group">
	                 	<label>CUSTOMER</label>
						<select name="cust_name" class="form-control">
						<option></option>
						<?php
						include ('admin/connection.php');
							
							$sqlcustName = "SELECT distinct cust_name FROM [tbl_recap] ORDER BY cust_name";
							
							$custrs = odbc_exec ( $conn_gsdb, $sqlcustName );
							if (! $custrs) {
								exit ( "Error in SQL" . $custrs );
							}
							
							while ( odbc_fetch_row ( $custrs ) ) {
								$cust_name = odbc_result ( $custrs, "cust_name" );
								
								echo '<option value="' . $cust_name . '">' . $cust_name . '</option>';
							}
							?>
						</select>
	                 </div>

	                 <div class="form-group">
	                 	<label>Sales Part</label>
	                 	
						 <select name="apex_sales_part" class="form-control">
							<option></option>
							<?php
	include ('admin/connection.php');
	
	$sql2 = "SELECT distinct apex_sales_part FROM [tbl_recap] ORDER BY apex_sales_part";
	
	$rs2 = odbc_exec ( $conn_gsdb, $sql2 );
	if (! $rs2) {
		exit ( "Error in SQL" . $rs2 );
	}
	
	while ( odbc_fetch_row ( $rs2 ) ) {
		$art = odbc_result ( $rs2, "apex_sales_part" );
		
		echo '<option value="' . $art . '">' . $art . '</option>';
	}
	?>
						</select>
	                 </div>
	                 <div class="form-group">
	                 	<label>LAST Name</label>
	                 	<select name="last" class="form-control">
							<option></option>
							<?php
	include ('admin/connection.php');
	
	$sql = "SELECT distinct last FROM [tbl_recap] ORDER BY last";
	
	$rs = odbc_exec ( $conn_gsdb, $sql );
	if (! $rs) {
		exit ( "Error in SQL" . $rs );
	}
	
	while ( odbc_fetch_row ( $rs ) ) {
		$lst = odbc_result ( $rs, "last" );
		
		echo '<option value="' . $lst . '">' . $lst . '</option>';
	}
	?>
						</select>
	                 </div>
					 <tabel>
						<tr><td><label>Order Season</label></td></tr>
	                 <tr><td><div class="form-group">
	                 	
	                 	<select  name="ord_season" >
	                 		<option value=""></option>
	                 		<option value="AW">AW</option>
                            <option value="SS">SS</option>
	                 	</select> 

	                  
                    
                   	
                    </td><td>
	                 <select name="ord_season_year" >
	                 	    <option value=""></option>
	                 		<option value="22">22</option>
	                 		<option value="21">21</option>
	                 		 <option value="23">23</option>
	                 		<option value="24">24</option>                          	         <option value="20">20</option>
                            <option value="19">19</option>
	                 		<option value="18">18</option>
                            <option value="17">17</option>
	                 	</select>
	                 

	                 </div>
					 </td></tr>
	                 </tabel>
                
	                

	                 
	                 <div class="form-group">
	                 	<input type="submit" name="PDF"  >
	                 </div>
						</form>
					</div>
				</div>
			</div>
					</div>
				</div>
			</div>
		</div>
</div>
<?php
}
?>
		





