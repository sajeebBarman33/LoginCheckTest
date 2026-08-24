<?php
  
	if(file_exists("admin/connOracle.php")){
		include("admin/connOracle.php");
		include("admin/connection.php");
	}else{
		include("../admin/connOracle.php");
		include("../admin/connection.php");
	}
   
//OUTSOLE SEARCH
if (isset($_GET["token"]) && $_GET["token"] == 'LIST_SHOP_ORDER_SEARCH') {
  
  
	
    $txtOrdernoOutsole = $_GET["txtOutsole_search"];
	$txtShopOrder= $_GET["txtShopOrder_search"];
    
	if ($txtShopOrder=="")
	{
     $query = "select LINK_ORDER_NO, APPLY_RATE,OUTSOLE_ORDER_NO,ID from JOBCARD_OUTSOLE_IFS where OUTSOLE_ORDER_NO='$txtOrdernoOutsole'";		
	}
	else
    {
		$query = "select LINK_ORDER_NO, APPLY_RATE,OUTSOLE_ORDER_NO,ID from JOBCARD_OUTSOLE_IFS
		where (OUTSOLE_ORDER_NO='$txtOrdernoOutsole' or LINK_ORDER_NO like '%$txtShopOrder%')";		
	}
	
 $rs= odbc_exec($conn_db,$query);

   //echo $query;
    	
    // $stidg = oci_parse($Oconn, $query);
    // oci_execute($stidg);
    
    $g = 0;
	$data=array();
	

	$table='<table id="outsole_search_result" class="table table-bordered table-condensed">
		<thead>
			<tr>
				<th>Link Order</th>
				<th>Rate</th>
				<th>Outsole Order</th>
			</tr>
		</thead>
		<tbody>';
	
   while ($row = odbc_fetch_array($rs)) {
	//while(odbc_fetch_row($rs)){
         $g++;             
        $j = 0;

		$linkOrderNo    = odbc_result($rs, "LINK_ORDER_NO");
    	$applyRate      = odbc_result($rs, "APPLY_RATE");
    	$outsoleOrderNo = odbc_result($rs, "OUTSOLE_ORDER_NO");
    
		$table.='<tr >
				<td class="ord">'.$row['LINK_ORDER_NO'].'</td>
				<td class="rate">'.$row['APPLY_RATE'].'</td>
				<td class="outsole_ord">'.$row['OUTSOLE_ORDER_NO'].'</td>
		</tr>';
		
		 $data["txtOrderno"]=$row['LINK_ORDER_NO'];
		 $data["txtAdvanceRate"]=$row['APPLY_RATE'];
		 $data["txtOutsole"]=$row['OUTSOLE_ORDER_NO'];
    }
	
	$table.='</tbody>
			</table>';
 
 echo $table;
//   echo json_encode($data);
//	return json_encode($data);

	
    odbc_close($conn_db);
  exit;  
}

   

//GET SIZE WISE QUANTITY FOR A GIVEN ORDER_NO

if (isset($_GET["token"]) && $_GET["token"] == 'LIST_SHOP_ORDER') {
  
  
	
    $txtOrderno = $_GET["txtOrderno"];
	$txtAdvanceRate=$_GET["txtAdvanceRate"];
    
	 $orders     = explode(",", $txtOrderno);
    $shop_order = "";
    foreach ($orders as $order) {
        $shop_order .= "'" . $order . "',";
    }
    $shop_order = rtrim($shop_order, ",");
    $link_order = $shop_order;
	
    // $query = "select 
	// 			so.ORDER_NO, 
	// 			(select " . '"CF$_TOTALQTY"' . "  from ifsapp.CUSTOMER_ORDER_cfv where order_no=so.order_no ) LOT_SIZE,
	// 			sod.SHOE_SIZE,
	// 			ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty(sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)  QUANTITY,
	// 			ROUND (ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty (sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)*$txtAdvanceRate/100,2) apply_rate_qty,

	// 			ROUND (ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty (sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)+                
	// 			(ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty (sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)*$txtAdvanceRate/100))
	// 			Planned_qty

	// 			from ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
	// 			where 
	// 			so.order_no=sod.order_no
	// 			and so.release_no= sod.release_no
	// 			and so.sequence_no=sod.sequence_no
	// 			and so.state<>'Cancelled'
	// 			and so.order_no in($link_order) order by  so.ORDER_NO,sod.SHOE_SIZE ";

	$query = "select 
so.ORDER_NO, 
(select " . '"CF$_TOTALQTY"' . "  from ifsapp.CUSTOMER_ORDER_cfv where order_no=so.order_no ) LOT_SIZE,
sod.SHOE_SIZE,
 QUANTITY,
ROUND (QUANTITY*$txtAdvanceRate/100,2) apply_rate_qty,

ROUND (QUANTITY+                
(QUANTITY*$txtAdvanceRate/100))
Planned_qty

from ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
where 
so.order_no=sod.order_no
and so.release_no= sod.release_no
and so.sequence_no=sod.sequence_no
and so.state<>'Cancelled'
and so.order_no in($link_order) order by  so.ORDER_NO,sod.SHOE_SIZE";
    
   // echo $query;
    
	$link_order_lot_size=0;
	$outsole_order_lot_size=0;
	
	
    $stid = odbc_exec($conn_ifs, $query);
   // oci_execute($stid);
    
    
	$table='<table class="table table-bordered ">';
	
    $table.= "<tr><td>Order No</td><td>Lot Size</td><td>Shoe Size</td><td>Quantity</td><td>Apply Rate</td><td>Planned Qty</td>";
    $g = 0;
    while ($row = odbc_fetch_array($stid)) {
        $g++;
        
        
        $table.= "<tr>";
        $j = 0;
        
        $table.= "<td >" . $row['ORDER_NO'] . "</td>
		<td >" . $row['LOT_SIZE'] . "</td>
		<td >" . $row['SHOE_SIZE'] . "</td>
		<td >" . $row['QUANTITY'] . "</td>
		<td >" . $row['APPLY_RATE_QTY'] . "</td>
		<td >" . $row['PLANNED_QTY'] . "</td>
		</tr>";
        $outsole_order_lot_size=$row['PLANNED_QTY']+$outsole_order_lot_size;
		$link_order_lot_size+=$row['QUANTITY'];
        
    }
   $table.= '</table>';
    echo "<table class='table table-bordered' style='width:200px; font-width:bold;'><tr><td><b>Link Order Lot Size: </b></td><td colspan='5'><b>" .$link_order_lot_size. "</b></td></tr><tr><td><b>Outsole Order Lot Size: </b></td><td  colspan='5'><b>" .$outsole_order_lot_size. "</b></td></tr></table>";
	
	echo $table;
	
    odbc_close($conn_ifs);
  exit;  
}


//non budget jobcard query
//item list search
if (isset($_GET["token"]) && $_GET["token"] == 'LIST_OUTSOLE_SHOP_ORDER') {
    
    //require "../admin/connOracle.php";
    
    $txtOrderno = $_GET["txtOrderno"];
    	$txtAdvanceRate=$_GET["txtAdvanceRate"];
     
	 $orders     = explode(",", $txtOrderno);
    $shop_order = "";
    foreach ($orders as $order) {
        $shop_order .= "'" . $order . "',";
    }
    $shop_order = rtrim($shop_order, ",");
    $link_order = $shop_order;
    
//     $query = "select 
// shoe_size,sum(PLANNED_QTY)PLANNED_QTY from(
// select so.ORDER_NO, 
// (select " . '"CF$_TOTALQTY"' . "   from ifsapp.CUSTOMER_ORDER_cfv where order_no=so.order_no ) LOT_SIZE, sod.SHOE_SIZE,
// ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty(sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)  QUANTITY,

// ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty(sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)  QUANTITY,
// ROUND (ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty (sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)*$txtAdvanceRate/100,2) apply_rate_qty,

// ROUND (ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty (sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)+                
// (ifsapp.Shop_Ord_Shoe_Size_Dtl_API.Get_Demand_Qty (sod.ORDER_NO,sod.RELEASE_NO,sod.SEQUENCE_NO,sod.SHOE_SIZE)*$txtAdvanceRate/100))
// Planned_qty
// from ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
// where 
// so.order_no=sod.order_no
// and so.release_no= sod.release_no
// and so.sequence_no=sod.sequence_no
// and so.state<>'Cancelled'
// and so.order_no in($link_order)
// ) group by shoe_size order by shoe_size";

$query="select 
	shoe_size,sum(PLANNED_QTY)PLANNED_QTY from(
	select so.ORDER_NO, 
	(select " . '"CF$_TOTALQTY"' . "   from ifsapp.CUSTOMER_ORDER_cfv where order_no=so.order_no ) LOT_SIZE, sod.SHOE_SIZE,
	QUANTITY,QUANTITY,
	ROUND (QUANTITY*$txtAdvanceRate/100,2) apply_rate_qty,
	ROUND (QUANTITY+(QUANTITY*$txtAdvanceRate/100))
	Planned_qty
	from ifsapp.shop_ord_cfv so, ifsapp.SHOP_ORD_SHOE_SIZE_DTL sod
	where 
	so.order_no=sod.order_no
	and so.release_no= sod.release_no
	and so.sequence_no=sod.sequence_no
	and so.state<>'Cancelled'
	and so.order_no in($link_order)
	) group by shoe_size order by shoe_size";
    
    
    
     //echo $query;
    
    $stid = odbc_exec($conn_ifs, $query);
   // oci_execute($stid);
    
    echo '<table class="table table-bordered">';
    echo "<tr><td>Shoe Size</td><td>Planned Qty</td></tr>";
    $g = 0;
    while ($row = odbc_fetch_array($stid)) {
        $g++;
        
        echo '<td ><input type="hidden" name="SHOE_SIZE[]" value="'. $row['SHOE_SIZE'] .'">' . $row['SHOE_SIZE'] . '</td>';
		echo '<td ><input type="hidden" name="PLANNED_QTY[]" value="'. $row['PLANNED_QTY'] .'">' . $row['PLANNED_QTY'] . '</td>';
        echo "</tr>";
    }
    echo '</table>';
    exit;
    odbc_close($conn_ifs);
    
}



function outsole_entry_from()
{
?>
 
<form method="post" action="home_jobcard.php">
<div class="sidebar">
  <input type="hidden" name="token" value="LIST_SHOP_ORDER">
    <ul>            
      <li>
        <a href="home.php?m=home">
          <img alt="" src="images/dashboard24x24.png" title="Dashboard">
        </a>
      </li>
     <li>
        <a id="LIST_SHOP_ORDER">
          <i class="fa fa-save fa-2x"></i>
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
        
		<div class="row-fluid">
			<div class="col-md-4">
				<div class="widget">
					<div class="widget-title">
					
					</div>
					<div class="padded">
					
						<table>			
							<tr>
								<td>Link Order no</td>
								<td><input type="text" class="form-control" name="txtOrderno" id="txtOrderno"  autofocus  ></td>
							</tr>
							<tr>
							<td>Apply Rate</td>
							<td><input type="Float"  class="form-control" name="txtAdvanceRate"  id="txtAdvanceRate" value=0></td>
							</tr>  
							<tr><td> SEARCH</td></tr>
							<tr>
								<td> Outsole Order</td>
								<td><input type="text" class="form-control" name="txtOutsole_search" id="txtOutsole_search"></td>
							</tr>	
							<tr>
								<td>Shop Order</td>
								<td><input type="text" class="form-control" name="txtShopOrder_search" id="txtShopOrder_search"></td>
							</tr>						
							<tr>
							<td align="right" colspan=2>
							<button type="button" class="btn btn" id="btnSearch">Search</button>
							<button type="button" class="btn btn" id="btnCalculate">Calculate</button>
							<button type="button" class="btn btn" id="btnPrint">Print</button></td>
							</tr>
						</table>
						
					</div>
					<div class="queryResult" id="queryResultID">
				</div>
				</div>
				
				<div class="widget">
				
				
					<input type="hidden" name="sql" value="outsole_entry_from_submit">
					
					<div class="widget-title">
					<div class="row">
					<div class="col-sm-8">
					
					 <input type="text" name="outsole_order_no" id="outsole_order_no" class="form-control" aria-describedby="basic-addon2" required>
					</div>
					<div class="col-sm-4">
					<button class="btn btn-outline-secondary" type="submit"  id="btnSubmit"  disabled>Push To IFS</button>
					</div>
					
					</div>
				
					</div>
					<div class="padded">
						<div class="detailing" id="JOB_CART_SHOP_ORDER_LIST">
						</div>	
					</div>
				
				</div>
				
			</div>
				
            <div class="col-md-8">
              <div class="widget">
            
                <div class="padded">
                <div class="detailing" id="detailing">
                </div>
               
                </div>
                </div>
            </div>
             
        </div>
	</div>
	
	</div>
</div>
</form>
 
          <script>
          $("document").ready(function(){
			    $
				// Print
				$("body").on("click","#btnPrint",function(){
					 var txtOutsole_search=$("#txtOutsole_search").val();
                  var txtOrderno=$("#txtOrderno").val();
				  var url="jobcard_pdf_outsole_v2.php?order_no="+txtOutsole_search+"&Link_order_no="+txtOrderno;
				  window.open(url, "_blank");
				  });
			  //search button click event
			  
			    
			      $("body").on("click","#btnSearch",function(){
                
                   var txtOutsole_search=$("#txtOutsole_search").val();
                  var txtShopOrder_search=$("#txtShopOrder_search").val();
				  
				  $("#txtOrderno").val("");
					$("#txtAdvanceRate").val("");
					$("#outsole_order_no").val("");
				  
				  if  (txtOutsole_search=="" && txtShopOrder_search=="")
				  {
					    alert("Please enter outsole or shop order no for searching.");
				  }
				
				  else{
                  				 
                        $.ajax({
                            url:"include/outsole_integration.php",
                            data:{"token":"LIST_SHOP_ORDER_SEARCH","txtOutsole_search":txtOutsole_search,"txtShopOrder_search":txtShopOrder_search},
							//dataType:"JSON",
                            success:function(data){
								
								/* var txtOrderno=data["txtOrderno"];
								var txtAdvanceRate=data["txtAdvanceRate"];
								var txtOutsole=data["txtOutsole"];
								*/
								console.log(data); 
								$("#queryResultID").html(data);
								
								/* if(data==0){
									$("#txtOrderno").val(null);
									$("#txtAdvanceRate").val(null);
									$("#outsole_order_no").val(null);
									
									alert("No Data Found");
								}else{
									
									
									$("#queryResultID").html("Link Order: "+data["txtOrderno"]+" rate: "+data["txtAdvanceRate"]+" Outsole: "+data["txtOutsole"]);
									
									
									$("#txtOrderno").val(txtOrderno);
									$("#txtAdvanceRate").val(txtAdvanceRate);
									$("#outsole_order_no").val(txtOutsole);
									
									
									$("#btnSubmit").attr("disabled",true);
									$("#JOB_CART_SHOP_ORDER_LIST").html("");
									$("#detailing").html("");
									
									
									
								} */
								
                            }
                        })
						
					}

						
              });
			  
			  $("body").on("click","#queryResultID tr",function(){
				  var ord=$(this).find(".ord").html();
				  var rate=$(this).find(".rate").html();
				  var outsole_ord=$(this).find(".outsole_ord").html();
				  
				  $(".ord").each(function(){
					 $(this).closest("tr").removeClass("alert alert-success");
					console.log("abid");
				  });
				  
				  $(this).addClass("alert alert-success");
				  
				  
					$("#txtOrderno").val(ord);
					$("#txtAdvanceRate").val(rate);
					$("#outsole_order_no").val(outsole_ord);
				 
			  })
			  
			  //calculate button click event
              
               $("body").on("click","#btnCalculate",function(){
                
                   var txtOrderno=$("#txtOrderno").val();
                  var txtAdvanceRate=$("#txtAdvanceRate").val();
				  
				  if  (txtAdvanceRate=="")
				  {
					   txtAdvanceRate=0;
					  
				  }
				  if (txtOrderno=="" )
				  {
					 
					  alert("Mandatory field is missing.");
					  
					  
				  //}else if(txtAdvanceRate==0||txtAdvanceRate<0)
					  }else if(txtAdvanceRate<0)
				  {
					  alert("Apply rate can't be negative value.");
					  
				  }
				  else{
                  
                        $.ajax({
                            url:"include/outsole_integration.php",
                            data:{"token":"LIST_SHOP_ORDER","txtOrderno":txtOrderno,"txtAdvanceRate":txtAdvanceRate},
                            success:function(data){
                               if (data=='LINK ORDER LOT_SIZE :0<br/>OUTSOLE ORDER LOT SIZE:0<table class="table table-bordered"><tr><td>Order No</td><td>Lot Size</td><td>Shoe Size</td><td>Quantity</td><td>Apply Rate</td><td>Planned Qty</td></table>')
							   {
									alert("Data not found");
									$("#detailing").html("");
							   }
						   else
                                $("#detailing").html(data);
							
							$.ajax({
                            url:"include/outsole_integration.php",
                            data:{"token":"LIST_OUTSOLE_SHOP_ORDER","txtOrderno":txtOrderno,"txtAdvanceRate":txtAdvanceRate},
                            success:function(data){
                               
                                $("body #JOB_CART_SHOP_ORDER_LIST").html(data);
								
								$("#btnSubmit").attr("disabled",false);
								
                            }
                        })
                            }
                        })
                     
						}
              });
              
          
              //save jobcard
              function job_card_save(){
                  
                  var form_data= $("#outsole_entry_from");
                  console.log(form_data.serialize());
                  $.ajax({
                      url:"include/function_jobcard.php",
                      type:"POST",
                      data: form_data.serialize(),
                      beforeSend:function(){
                          $("#show_error_message").html("data pathaichi..");
                      },
                      success:function(data){
                         
                          $("#show_error_message").html(data);
                          
                          alert(data);
                          //get_size_wise_info();
                          
                      },
                      complete:function(){
                          //budget_calculation();
                          get_order_balance_info();
                      },
                      error:function(e){
                          console.log(e);
                      }
                      
                  })
              }
		  });
              
          </script>                  
		  
 <?php
}

function outsole_entry_from_submit(){
	

	include("admin/connOracle.php");
	include("admin/connection.php");
	include("admin/connOracleIFS.php");
	
	
	$outsole_order_no=$_POST["outsole_order_no"];
	
	$txtOrderno=$_POST["txtOrderno"];
	$txtAdvanceRate=$_POST["txtAdvanceRate"];
	
	$SHOE_SIZE=$_POST["SHOE_SIZE"];
	
 	$PLANNED_QTY=$_POST["PLANNED_QTY"];

	$entry_date = date("Y-m-d H:i:s");
	
	$sql_ifs="";	
	
	if(isset($SHOE_SIZE)){
		foreach($SHOE_SIZE as $k=>$size){
			
			$qty=$PLANNED_QTY[$k];
			
			// ifs insert loop
	
	$qry_insert="DECLARE
   a_ VARCHAR2(32000) := NULL; 
   b_ VARCHAR2(32000) := NULL; 
   c_ VARCHAR2(32000) := NULL; 
   d_ VARCHAR2(32000) := 'ORDER_NO'||chr(31)||'".$outsole_order_no."'||chr(30)||'RELEASE_NO'||chr(31)||'*'||chr(30)||'SEQUENCE_NO'||chr(31)||'*'||chr(30)||'SHOE_SIZE'
   ||chr(31)||'".$size."'||chr(30)||'QUANTITY'||chr(31)||'".$qty."'||chr(30); 
   e_ VARCHAR2(32000) := 'DO'; 
	BEGIN

    
	ifsapp.SHOP_ORD_SHOE_SIZE_DTL_API.NEW__( a_ , b_ , c_ , d_ , e_ );
    
 
	EXCEPTION 
	WHEN OTHERS THEN 
	rollback;
    
	raise;


   Dbms_Output.Put_Line('a_=' || a_);
   Dbms_Output.Put_Line('b_=' || b_);
   Dbms_Output.Put_Line('c_=' || c_);
   Dbms_Output.Put_Line('d_=' || d_);
   Dbms_Output.Put_Line('e_=' || e_);
   

END;";
	
 
	//echo $qry_insert;		
	
		$stmt_ifs = odbc_exec($Oconn_IFS, $qry_insert);
            
        //oci_execute($stmt_ifs);
		
		}
	}

	    $sql = "INSERT INTO JOBCARD_OUTSOLE_IFS VALUES('$outsole_order_no','$txtOrderno','$txtAdvanceRate','$entry_date')";
		odbc_exec($conn_db,$sql);
	
 		//  $sql = 'BEGIN SP_JOBCARD_OUTSOLE_IFS(:P_OUTSOLE_ORDER_NO,:P_LINK_ORDDER_NO,:P_APPLY_RATE); END;';
        
		//  $stmt = oci_parse($Oconn, $sql);
            
        // ////// Bind the input parameter
		//  oci_bind_by_name($stmt, ':P_OUTSOLE_ORDER_NO', $outsole_order_no , 32);
        //  oci_bind_by_name($stmt, ':P_LINK_ORDDER_NO', $txtOrderno, 200);
        //  oci_bind_by_name($stmt, ':P_APPLY_RATE',$txtAdvanceRate, 32);

        //  oci_execute($stmt);
        ?>
		<script>
		alert("Data save successfully");
		</script>
		<?php
        
}