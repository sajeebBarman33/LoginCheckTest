<!--SKB 03-11-2022 -->
<?php
function  construction_list(){
?>

<div>
	<div class="sidebar">

			<ul>

				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>

			</ul>

		</div>
	<div class="container-fluid" style="margin-left:90px ; margin-right:90px;">
		<h1 align="center">Construction Info Dashboard</h1>

		<table class="table table-striped table-bordered" id="datatable-4">

			<thead>
				<th>Sales Part</th>
				<th>Construction Category</th>
				<th>Action</th>
			</thead>

			<tbody>
				<?php
					include 'admin/connection.php';
					$sql = "select  * from tbl_construction_category order by sl asc";
					$rs = odbc_exec($conn_db, $sql);

					while (odbc_fetch_row($rs))
					 {
						$sl = odbc_result($rs, 'sl');
						$sales_part = odbc_result($rs, "sales_part");
						$construction_category = odbc_result($rs, "construction_category");

				?>
					<tr>
					<td><?php echo $sales_part ?></td>
					<td><?php echo $construction_category ?></td>
					<td><button class="btn btn-secondary"><a href="home.php?m=construction_edit_form&sl=<?php echo $sl ?>">Edit</a></button></td>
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
<?php
function construction_edit_form(){
     include('admin/connection.php');
    // include("home.php");
    $sl= $_REQUEST['sl'];

    $sql = "Select * from tbl_construction_category where sl ='$sl' ";
    $rs = odbc_exec($conn_db,$sql);

    while(odbc_fetch_row($rs)){
        $sl = odbc_result($rs,"sl");
        $sales_part = odbc_result($rs,"sales_part");
        $construction_category = odbc_result($rs,"construction_category");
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

    <form method="POST" action="function_construction_update.php" >	
    <input type="hidden" id="sql" name="sql" value="construction_edit_form_submit">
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
                        <input type="text" name="sales_part" value="<?php echo $sales_part ?>">
                    </div>
                    <div class="form-group">
                        <label>Construction Category</label>
                        <textarea row=3 column=8 type="text" name="construction_category" ><?php echo $construction_category ?></textarea>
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
// function construction_edit_form_submit(){

// include 'admin/connection.php';

// $id = $_POST['sl'];
// $sales_part = $_POST['sales_part'];
// $construction_category = $_POST['construction_category'];
// // echo $sales_part;
// // echo $id;
// // echo $construction_category;

// // $sql = "Insert into tbl_construction_category2 (sales_part, construction_category) values ('$sales_part', '$construction_category' ";

// $sql = "Update tbl_construction_category2 set sales_part='$sales_part',construction_category = '$construction_category' where sl= $id";
//  odbc_exec($conn_db, $sql);

// if (!odbc_error()) {
//     header("Location:home.php?m=construction_list");

// } else {
//     odbc_rollback($conn_db);
//     echo '<script language="javascript">alert("Operation Fail");	</script>';
// }
// odbc_close($conn_db);


//} // update

// function construction_edit_form_submit(){
//

// include 'admin/connection.php';

// $id = $_POST['sl'];
// $sales_part = $_POST['sales_part'];
// $construction_category = $_POST['construction_category'];
// echo $sales_part;
// echo $id;
// echo $construction_category;

// // $sql = "Insert into tbl_construction_category2 (sales_part, construction_category) values ('$sales_part', '$construction_category' ";

// $sql = "Update tbl_construction_category2 set sales_part='$sales_part',construction_category = '$construction_category' where sl= $id";
//  odbc_exec($conn_db, $sql);

// header("Location:home.php?m=construction_list");
// }
?> 
