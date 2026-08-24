<?php

if(isset($_GET["token"]) && $_GET["token"]=='jobcard_balance'){
	
require_once('../admin/auth.php');

require "../admin/connOracle.php";

require "../admin/connection.php";

$shop_order=$_GET['txtOrderno'];

$query="select so.ORDER_NO,so.SHOE_SIZE, so.quantity ORGINAL_QUANTITY,
nvl(rp.jobcard_quantity,0) JOBCARD_QUANTITY,so.quantity -nvl(rp.jobcard_quantity,0) BALANCE_QUANTITY
from SHOP_ORD_SHOE_SIZE_DTL@rdb so
left join (SELECT jo.ORDER_NO, JS.SHOE_SIZE, sum(js.ORDER_QTY) jobcard_quantity FROM JOBCARD jo, JOBCARD_SIZE js
 WHERE     jo.order_no = js.order_no AND jo.seq_no = js.seq_no AND JO.ORDER_NO='$shop_order' group by jo.ORDER_NO,JS.SHOE_SIZE ) rp
  on so.order_no= rp.order_no and so.shoe_size=rp.shoe_size  where so.order_no='$shop_order' order by so.shoe_size";
 
$stid = oci_parse($Oconn, $query);
oci_execute($stid);

echo '<table class="table table-bordered">';
echo '<th>Order No</th><th>SHOE SIZE</th><th>ORIGINAL QTY</th><th>JOB CARD QTY</th><th>BALANCE QTY</th>';

while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS)) {
	   
	{
		echo '	<tr>
				<td>'.$row['ORDER_NO'].'</td>
				<td>'.$row['SHOE_SIZE'].'</td>
				<td>'.$row['ORGINAL_QUANTITY'].'</td>
				<td>'.$row['JOBCARD_QUANTITY'].'</td>
				<td>'.$row['BALANCE_QUANTITY'].'</td>
			 </tr>';

	}
}
		

echo '</table>';

	exit;	
	oci_close($Oconn);


}
function jobcard_balance_form(){
?>
<form id="jobcard_balance_form">
<div class="sidebar">
  <input type="hidden" name="token" value="jobcard_balance">
    <ul>			
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
      <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>JOB CARD
          </h4>
        </div>
      </div>	
	  
      <div class="container-fluid"> 

        <div class="row">
        
            <div class="col-md-3">
              <div class="widget">
                <div class="widget-title">
                </div>
                <div class="padded">
				<table>
				<tr>
                      <td>
                        Order No
                      </td>
                      <td>
                        <input type="text"  class="form-control" name="txtOrderno" id="txtOrderno" >
                      </td>
                    </tr>
                  </table>  
                  <button type="button" class="btn pull-right" id="bln_query_button">Query</button>
                 <br/>
				</div>
            </div>
            </div>
           
            <div class="col-md-6">
              <div class="widget">
                <div class="widget-title" >
					
                </div>
              
				<div class="table-bordered" id="JOB_CART_SHOP_ORDER_LIST">
				</div>
				   
                </div>
            </div>
		</div>
		</div>
                 </div>
			</div>
			
          <script>
		  
		  $("document").ready(function(){
			  $("#bln_query_button").on("click",function(){
				  var txtOrderno=$("#txtOrderno").val();
				  
				$.ajax({
					url:"include/function_jobcard_balance.php",
					data:{"token":"jobcard_balance","txtOrderno":txtOrderno},
					success:function(data){
						$("#JOB_CART_SHOP_ORDER_LIST").html("");
						$("body #JOB_CART_SHOP_ORDER_LIST").append(data);
					}
				})
			  })
        })

		  </script>				  

   </form>
		  <?php
}


 function function_jobcard_balance(){
	 ?>
	 <div class="sidebar">
  <input type="hidden" name="token" value="jobcard_balance">
    <ul>			
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     
	 <li>
        <div style="color:#ACACAC; text-align:center;" id="loading" >
          <img src="images/loading_transparent.gif">
          <br /> loading..
        </div>
      </li>
    </ul>
    </div>
  <div class="main-area">
    <div class="table-content">
      <div class="headerbar">
        <div style="padding:1px;">
          <h4>JOB CARD
          </h4>
        </div>
      </div>	
	
	</div>
</div>
	 <?php
 }
 ?>