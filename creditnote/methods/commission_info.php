<?php
if (isset ( $_POST ["token"] ) && $_POST ["token"] == "comission_info" && isset ( $_POST ['customer'] )) {
	
	include ("../../admin/connection.php");
	$cust_code = $_POST ["customer"];
	
	$sql = "SELECT [cust_code]
      ,[apex_code]
      ,[cust_name]
      ,[Payment]
      ,[NCD]
      ,[Commission1]
      ,[Commission2]
      ,[sl]
      ,[user_id]
      ,[update_by]
      ,[update_date]
  FROM [tbl_cn_ncd_commission] WHERE cust_code='$cust_code' ";
	
	$rs = odbc_exec ( $conn_db, $sql );
	while ( odbc_fetch_row ( $rs ) ) {
		
		echo '<div class="col-md-3">
  			<span class="label label-primary">PAYMENT </span> 
        <input type="text" name="payment" id="payment" class="form-control input-sm" value="' . odbc_result ( $rs, "payment" ) . '">
  		  </div>
  		  <div class="col-md-3">
  		  	<span class="label  label-primary">NCD </span>
           <div class="input-group"><input type="text" name="ncd" id="ncd" class="form-control input-sm" value="' . round ( odbc_result ( $rs, "NCD" ), 2 ) . '">
  		    <span class="input-group-addon">%</span>
          </div>
        </div>
  		  <div class="col-md-3">
  		  	<span class="label  label-primary">COMMISSION 1 </span>  
          <div class="input-group"><input type="text" name="Commission1" id="Commission1" class="form-control input-sm" value="' . round ( odbc_result ( $rs, "Commission1" ), 2 ) . '">
  		  <span class="input-group-addon">%</span>
          </div>
        </div>
  		  <div class="col-md-3">
  		  	<span class="label  label-primary">COMMISSION 2 </span>
           <div class="input-group"><input type="text" name="Commission2" id="Commission2" class="form-control input-sm" value="' . round ( odbc_result ( $rs, "Commission2" ), 2 ) . '">
  		  <span class="input-group-addon">%</span>
          </div>
        </div>';
	}
	exit ();
}
?>