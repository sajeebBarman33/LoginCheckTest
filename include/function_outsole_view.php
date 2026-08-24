<?php 
if(isset($_POST["Submit"])){  
$outsole_shop_order_no = $_POST["outsole_shop_order_no"];
foreach($outsole_shop_order_no as $key => $outsole_shop_order_no){
    $outsole_shop_order_no = "'".$outsole_shop_order_no."'".',';
} 

}

function outsole_integration_report(){
?>

<style>
textarea{
width:400px;
height:100px;
}
</style>
 <div class="sidebar">

<ul>
    
    <li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
    <li>
    <div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
    </li>
    
</ul>

</div>


<div class="table-content">
   <div class="headerbar">
      <div style="padding:1px;">
        <h4>Export Outsole Report</h4>
      </div>
   </div>
   <div class="container-fluid">
      <div style="margin-top: 10px;">
         <button><a href="http://172.16.1.7/oms/function_outsole_integration_report.php" target="_blank"> Schedular for Outsole Integration Report</a></button>
      </div>
	  
	 
      <div class="row-fluid">
         <div class="span5">
            <div class="widget">
               <div class="widget-title">
                  <h5>Download Outsole Integration Report</h5>
               </div>
               <div class="padded">
               <form action="include/function_outsole_excel_report.php" method="POST">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-body">
                                <div>
                                    <label>Shop Order</label>
									<textarea id="outsole_shop_order_no" name="outsole_shop_order_no" rows="6" cols="800"></textarea>
                                  

                                </div>
                                <div>
                                    <input type="submit" name="Submit">
                                </div>
                            </div>
                        </div>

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