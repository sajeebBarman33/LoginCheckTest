<?php
include("admin/connection.php");
include("home.php");
$sl = $_REQUEST["sl"];
 $sql = "Select * from tbl_recap where sl = $sl";

$rs = odbc_exec($conn_gsdb,$sql);
while(odbc_fetch_row($rs)){
    $sl = odbc_result($rs,"sl");
    $sales_part = odbc_result($rs,"apex_sales_part");
    $remarks = odbc_result($rs,"remarks");
}

?>


<form method="POST" action="recap_edit_submit.php" >	
<!-- <input type="hidden" id="sql" name="sql" value="construction_edit_form_submit"> -->
    
    <div class="main-area">
  <div class="table-content">
     <div class="headerbar">
        <div style="padding:1px;">
           <h4>Recap Edit</h4>
        </div>
     </div>
     <div class="container-fluid">
        <div class="row-fluid">
           <div class="span4">
              <div class="widget">
                 <div class="widget-title">
                    <h5>Recap Remarks Update</h5>
                 </div>
                 <div class="padded">
                 <input type="hidden" name="sl" value="<?php echo $sl ?>">
                 <div class="form-group">
                    <label>Apex Sales Part</label>
                    <input type="text" name="sales_part" value="<?php echo $sales_part ?>">
                </div>
                <div class="form-group">
                    <label>Recap Remarks</label>
                    <textarea row=3 column=8 type="text" name="remarks" ><?php echo $remarks ?></textarea>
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

