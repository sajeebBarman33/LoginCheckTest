  
<STYLE>
 .qty{
	width:55px;
 }
 
  .qty_pa{
	width:45px;
 }
 
 .Assqty td {
	padding:2px;
 }
 
 #customer_tbl td {
	padding:7px;
 }
 .basic td{
 padding-right:7px;
 padding-top:-2px;
 }
 
</style>






<?php
//include('include/function_common.php');

function order_form(){
	?>
     


<div class="sidebar">

<!--
<form method="POST" action="home.php"  class="form-horizontal" role="form" name="order_form" id="order_form" enctype="multipart/form-data" autocomplete="off" onKeyPress="return disableEnterKey(event)" >
-->
<form method="POST" action="home.php"  class="form-horizontal" role="form" name="order_form" id="order_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
					<li><a><img alt="" src="images/datatransfer.png" title="Save"></a></li>
				<button type="submit" id="submit" value="Save" onclick="clicked();"  onKeyPress="return disableEnterKey(event)" >
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
					</button>
				<!--
				</button>
				-->
				
					
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				<li></li>
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">
	



		<div class="headerbar">
		<div style="padding:1px;">
	<h4>IM Order Entry Form</h4>
	</div>
	
		</div>		

			<input type="hidden" name="sql" value="order_submit">
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		
		<div class="navbar-inner">
		<div style="customer" style="display:table-cell;vertical-align:middle;">
		
		<table id="customer_tbl"><tr><td> CUSTOMER CODE</td><td>
		 <SELECT class="input-medium" required="required" id="cust" name="cust_code"><option></option>
		<?php
		 	
		include('admin/connection.php');

			$sql="SELECT * FROM tbl_customer order by cust_code";
			
			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
				{exit("Error in SQL".$rs);}
				
					while (odbc_fetch_row($rs))
					{
						$sl=odbc_result($rs,"sl");
						$cust_code=odbc_result($rs,"cust_code");
						
						echo '<option value="'.$sl.'">'.$cust_code.'</option>';			
					}
		?>
		</select></td><td> NAME</td><td>
		<SELECT type="text"  style="width:300px	;" required="required" id="cust_name" name="cust_name"><option></option>
		
		<?php
		 	
		include('admin/connection.php');

			$sql="SELECT * FROM tbl_customer Order by cust_name";
			
			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
				{exit("Error in SQL".$rs);}
				
					while (odbc_fetch_row($rs))
					{
						$sl=odbc_result($rs,"sl");
						$cust_code=odbc_result($rs,"cust_code");
						$cust_name=odbc_result($rs,"cust_name");					
						
						echo '<option value="'.$sl.'">'.mb_strtoupper($cust_name).'</option>';
					}
?>
			</select>
		</td><td>
		APEX CODE</td><td><input type="text" class="input-small" id="apex_code" name="apex_code" /> </td>
		<td><input type="checkbox" name="update_status" id="update_status" value="1" checked></td>
		<td id="eclose">Edit Close</td><td id="eopen">Edit Open</td>
				<!--
				<button type="submit" id="submit" value="Save" onclick="clicked();"   onKeyPress="return disableEnterKey(event)" class="alert btn  confirm-toggle" >Save</button></td>
				-->
		<td id="loading" style="color:#ACACAC" >Loading...<img src="images/loading_transparent.gif"> Please wait.</td>
		<div ></div>				

		</tr>
		</table>
</div>
</div>

	
<!--
<div id="content">
-->
<div >

    <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
        <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
        <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
        <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
        <li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li>
        
    </ul>
    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
        <div class="tab-pane active" id="BASIC">
		
        <table class="basic" name="basic" >		
		<tr>
				<td align="right" >CUSTOMER'S PO NO</td>
				<td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no" /></td>
				<td align="right">PO REF. NO</td>
				<td> <input type="text" class="" id="po_ref_no" name="po_ref_no" /></td>
				<td align="right" >ORDER RECEIVE DATE</td>
				<td align="left"><input type="text" class="datepicker" id="order_receive_date" required="required" name="order_receive_date" readonly /></td>
				</tr>
				
				<tr>

				<td align="right">CUSTOMER <BR/>WANTED DELIVERY DATE</td>
				<td> <input type="text" class="datepicker" id="cd_date" name="cd_date"  required="required" readonly /></td>
				<td align="right">CONFIRMATION STATUS</td>
				<td> <select name="confirm_status" id="confirm_status"  >
					<option value="PROTOCOL"> PROTOCOL </option>
					<option value="CONFIRMED ORDER"> CONFIRMED ORDER </option>
				</select></td>
				<td align="right" >ORDER TYEP</td>
				<td align="left"><select name="order_type" id="order_type" >
					<option value="NEW"> NEW </option>
					<option value="REPEAT"> REPEAT </option>
					<option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
					<option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
				</select></td>
			</tr>
			
			<tr>
						
			<td align="right">PRIORITY</td>
				<td> <select name="Priority" id="priority" >
					<option value="NORMAL"> NORMAL </option>
					<option value="PUBLICITY"> PUBLICITY </option>
				</select></td>
				<td align="right" >CUSTOMER ORDER ITEM NO</td>
				<td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no" /> </td>

				
			</tr>
			
			<tr>

				<td align="right">APEX SALES PART</td>

				<td ><SELECT type="text"  required="required" id="apex_sales_part" name="apex_sales_part"><option></option>
		

					<?php
						
					include('admin/connection.php');

					$sql="SELECT * FROM tbl_article_last";

					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
					{exit("Error in SQL".$rs);}

						while (odbc_fetch_row($rs))
						{
							$id=odbc_result($rs,"id");        
							$apex_sales_part=odbc_result($rs,"apex_sales_part");        
							$apex_sales_part=mb_strtoupper($apex_sales_part);						
						
						echo '<option value="'.$id.'">'.$apex_sales_part.'</option>';
						
						}
						
					?>
					</select>
			</td>
				
				
			<td align="right">OLD APEX ARTICLE</td>
								
				<td><input type="text" id="old_apex_aritcle" name="old_apex_aritcle" readonly /></td>

				
				

				<td align="right">LAST</td>
			
			<td> <input type="text"  id="last" name="last" readonly /></td>
				
				
				
			</tr>
		
			<tr>
				<td align="right" >UPPER LEATHER 1</td>
				<td align="left"><input type="text" class="" id="upper_leather_1" name="upper_leather_1" /> </td>
				<td align="right">UPPER LEATHER 2</td>
				<td> <input type="text" class="" id="upper_leather_2" name="upper_leather_2" /></td>
				<td align="right" >UPPER LEATHER 3</td>
				<td align="left"><input type="text" class="" id="upper_leather_3" name="upper_leather_3" /> </td>
			</tr>
			
			<tr>
						
				<td align="right">UPPER LEATHER 4</td>
				<td> <input type="text" class="" id="upper_leather_4" name="upper_leather_4" /></td>
				<td align="right" >UPPER LEATHER 5</td>
				<td align="left"><input type="text" class="" id="upper_leather_5" name="upper_leather_5" /> </td>
				<td align="right">SOCKS</td>
				<td> <input type="text" class="" id="socks" name="socks" /></td>
			</tr>
 			
			
			<tr>
				<td align="right" >LINING 1</td>
				<td align="left"><input type="text" class="" id="lining" name="lining" /> </td>
				<td align="right" >LINING 2</td>
				<td align="left"><input type="text" class="" id="lining2" name="lining2" /> </td>
				
				<td align="right" >OUTLOLE ARTICLE </td>
				<td align="left"><input type="text" class="" id="outsole_article" name="outsole_article" />  </td>
			</tr>
			
			<tr>
				<td align="right">PI No.</td>
				<td> <input type="text" class="" id="PI_no" name="PI_no" /></td>
				<td align="right">AGENT RESPONSIBLE</td>
				<td> <input type="text" class="" id="agent_responsible" name="agent_responsible" /></td>
			</tr>
		
		
		
			<tr>
				<td align="right" >CURRENCY</td>
				<td align="left"><select name="currency" id="currency" class="input-currency">
				<option value="EURO"> EURO </option>
				<option value="USD"> USD </option>
			</select></td>
				<td align="right">PRICE</td>
				<td> <input type="text" class="" id="price" onkeypress="return isNumberKey(event)"  name="price" value="0" /></td>
				<td align="right">REMARKS</td>
				<td> <input type="text" class="" id="remarks" name="remarks" /></td>
			</tr>
			
			</tbody>
		</tr>
		
		
	</table>
	
	</div>
	<!-- baSIC END -->
    
	<!-- Referance Attachment-->
	
	 <div class="tab-pane" id="refAttach">
	 	<div class="table-content">
		<table class="table">	
			<tr>
				<td align="right">PREV. SHOP ORDER REF.</td>
				<td> <input type="text" class="" id="pre_shop_order_ref" name="pre_shop_order_ref" /></td>
			</tr>
		
			<tr id="rowid">
			
				<td align="right" >PURCHASE ORDER</td>
				<td ><input type="file" name="Upload_File_OP[]" id="Upload_File_OP" class="input-large" />
				<a href="#"  id="clean_po" onclick="remove_item('Upload_File_OP','clean_po');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			<tr>
				<td align="right" > TECHNICAL SHEET</td>			
				<td  ><input type="file" name="Upload_File_TS[]" id="Upload_File_TS" /><a href="#"  id="clean_ts" onclick="remove_item('Upload_File_TS','clean_ts');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			
			
			
		<tr id="rowid">
				<td align="right" >PACKING ASSORTMENT</td>
				<td ><input type="file" name="Upload_File_PA[]" id="Upload_File_PA" /><a href="#" id="clean_pa" onclick="remove_item('Upload_File_PA','clean_pa');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			<tr>
				<td align="right" >CUSTOMER INFO</td>
				<td  ><input type="file" name="Upload_File_CI[]" id="Upload_File_CI" /><a href="#" id="clean_ci" onclick="remove_item('Upload_File_CI','clean_ci');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			
			<tr>
				<td align="right" >OTHERS</td>
				<td ><input type="file" name="Upload_File_other[]" id="Upload_File_other" /><a href="#" id="clean_other" onclick="remove_item('Upload_File_other','clean_other');" title="Double Click for Remove Browsing File">Remove</a></td>
				
			</tr>
		</table>	
	 
	 </div>
	 </div>

	
	<!-- end ref attachment-->
	
<!-- SIZE WISE QTY-->		
        <div class="tab-pane" id="AssQty">

	
	<h3 class="title"> Input Size wise Quantity</h3>
	
	<table align="center" class="Assqty" border=1 >	
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" value="EUR" checked /> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>

	
			<td align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				<input required="required" type=text name="qty31" id="qty_31" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			<input required="required" type=text name="qty32" id="qty_32" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
			<td align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
			<input required="required" type=text name="qty33" id="qty_33" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			<input required="required" type=text name="qty34" id="qty_34" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			<input required="required" type=text name="qty35" id="qty_35" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			<input required="required" type=text name="qty36" id="qty_36" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			<input required="required" type=text name="qty37" id="qty_37" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			<input required="required" type=text name="qty38" id="qty_38" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
						
			<input required="required" type=text name="qty39" id="qty_39" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			<input required="required" type=text name="qty40" id="qty_40" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
			
<td align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			<input required="required" type=text name="qty41" id="qty_41" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			<input required="required" type=text name="qty42" id="qty_42" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			<input required="required" type=text name="qty43" id="qty_43" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			<input required="required" type=text name="qty44" id="qty_44" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			<input required="required" type=text name="qty45" id="qty_45" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			<input required="required" type=text name="qty46" id="qty_46" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			<input required="required" type=text name="qty47" id="qty_47" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
						
			<input required="required" type=text name="qty48" id="qty_48" class="qty" value="0" onkeypress="return isNumberKey(event)"/>
			</td>
				
	</tr></table>
	
	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2" style="text-align:right;" ><strong><h4> Total Quantity</h4></strong> </div>
	<div class="span2"> <input class="input-small" type="text" id="total" name="total" value="0" readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>

<!-- SIZE WISE QTY-->

		
    </div>
        <div class="tab-pane" id="PA">
		
  
		PO No. <input type="text" id="PO_No" name="PO_No" />
		Total Quantity <input type="text" id="Total_quantity" name="Total_quantity"  disabled />
	<!--		
	<h3 class="title"> Input Size wise Quantity</h3><a href="#" id="cmd_add_row">Add Row</a>
	-->
	<table align="center" id="ass_tbl">	
	

	<tbody>
	
	
	
	<tr style="vartical-align:center;" >
	
	
			<td align="center" style="background-color:#B3B3B3" >
				Assort.code
			</td>
			<td align="center" style="background-color:#D5E7F8" >
				Pair/ Carton
			</td>
			<td align="center" style="background-color:#B3B3B3" >
				No. Of Carton
			</td>
			
			
	
	
	<td align="center"><b><label style="background-color:#B3B3B3"> EUR</label>
	<label style="background-color:#D5E7F8"> US</label></td>
			
			<td align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			</td>
			<td align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
	
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			
			</td>
			
<td align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
				
			</td>
		
			
		
	</tr>
	

	
	<tr id="row_add">
	<td>		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="carton_qty[]" id="carton_qty" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td></td>
	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<a id="2" onclick="myFunctionRemoveRow(this)" class="drop"><img src="./Apex Footwear Limited_files/b_drop.png"></a> </td></tr>
	
	</tbody>
	</table>
	
	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2"> Total Quantity </div>
	<div class="span2"> <input class="input-small" type="text" id="total_qty_pa" name="total_qty_pa" value="0" readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>

			
			
        </div>
     
    </div>
<!--</div>-->
 
 
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $('#tabs').tab();
    });
</script>    

	
	
	<?php
	/*** Stop  dynamic size
	
	include('admin/connection.php');

	$sql="SELECT * FROM tbl_size";
	 
	echo '<table align="center" >';
	echo '<tr ><td align="center"><b><label style="background-color:#B3B3B3"> Eur</label>';
	echo '<label style="background-color:#D5E7F8"> US</label> <label> Quantity</label> </b></td>';
			
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		$count= odbc_num_rows($rs);

            while (odbc_fetch_row($rs))
            {
                $size_code=odbc_result($rs,"size_code");
                $size_eur=odbc_result($rs,"size_eur");
                $size_us=odbc_result($rs,"size_us");        
				
				echo '<td align="center" >';
				echo '<label style="background-color:#B3B3B3" >'.$size_eur.'</label>';
				echo '<label style="background-color:#D5E7F8">'.$size_us.'</label>';
				echo '<input required="required" type="hidden" name="size_eur[]" value="'.$size_eur.'" class="sl"/>';
				echo '<input required="required" type="hidden" name="sl[]" value="'.$size_code.'" class="sl"/>';
				echo '<input required="required" type=text name="qty[]" id="qty_'.$size_code.'" class="qty" value="0" onkeypress="return isNumberKey(event)"/>';
            	echo '</td>';
			}
			
		echo '</tr></table>';
		**/
	?>
	
	
	
	</form>
</div>

	
	<?php

}

function order_submit(){

include('admin/connection.php');


	if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
	
	
	$action=$_POST['action'];
	$prev_order_id=0;
	$prev_order_id=ReturnFieldValue("[tbl_serial_manage]","","order_id");
	
	$order_id=$prev_order_id+1;
	
	$Return = odbc_autocommit($conn_db, FALSE);
	
	//update order_id in serial_manage table
	
	odbc_exec($conn_db,"UPDATE [tbl_serial_manage] SET order_id=$order_id");
	
	$customer=array();
	if(isset($action)==true && $action=='Save')	{
		
		//$order_id=clean($_POST['order_id']);
		$cust_code_ID=clean($_POST['cust_code']);
		//$cust_name=clean($_POST['cust_name']);
		
		//$customer=(explode('#',$_POST['cust_code']));
		//$cust_code= $customer[0];
		//$cust_name= $customer[1];
		
		
		
		
		 $cust_code= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_code"));
		 $cust_name= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_name"));

		$cust_po_no=mb_strtoupper(clean($_POST['cust_po_no']));
		$po_ref_no=mb_strtoupper(clean($_POST['po_ref_no']));
		$order_receive_date=clean($_POST['order_receive_date']);
		$cd_date=clean($_POST['cd_date']);
		
		
		// This will be entry in OM Form
		//$cwd_date=clean($_POST['cwd_date']);
		//$shop_order_no=mb_strtoupper(clean($_POST['shop_order_no']));
		//$work_status=clean($_POST['work_status']);
		
		$PI_no= clean($_POST['PI_no']);
		$agent_responsible= clean($_POST['agent_responsible']);
		
		$confirm_status=clean($_POST['confirm_status']);
		
		$order_type=clean($_POST['order_type']);
		$Priority=clean($_POST['Priority']);
		$cust_item_no=mb_strtoupper(clean($_POST['cust_item_no']));
		$apex_sales_part=mb_strtoupper(clean($_POST['apex_sales_part']));
		$old_apex_aritcle=mb_strtoupper(clean($_POST['old_apex_aritcle']));
		$last=mb_strtoupper(clean($_POST['last']));
		$upper_leather_1=mb_strtoupper(clean($_POST['upper_leather_1']));
		$upper_leather_2=mb_strtoupper(clean($_POST['upper_leather_2']));
		$upper_leather_3=mb_strtoupper(clean($_POST['upper_leather_3']));
		$upper_leather_4=mb_strtoupper(clean($_POST['upper_leather_4']));
		$upper_leather_5=mb_strtoupper(clean($_POST['upper_leather_5']));
		$lining=mb_strtoupper(clean($_POST['lining']));
		$lining2=mb_strtoupper(clean($_POST['lining2']));
		$socks=mb_strtoupper(clean($_POST['socks']));
		$outsole_article=mb_strtoupper(clean($_POST['outsole_article']));
		$pre_shop_order_ref=mb_strtoupper(clean($_POST['pre_shop_order_ref']));
		$totalqty=clean($_POST['total']);
		$price=clean($_POST['price'],2); 
		$currency=clean($_POST['currency']);
		$apex_code=clean($_POST['apex_code']);
		$remarks=clean($_POST['remarks']);
		$user_id= $_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d H:i:s');

		if (isset($_POST['update_status'])){
		$update_status=	clean($_POST['update_status']);
		}else{
		$update_status=0;
		}
    
		
		$sql="INSERT INTO [tbl_order]
			   ([order_id]
			   ,[cust_code]
			   ,[cust_name]
			   ,[cust_po_no]
			   ,[po_ref_no]
			   ,[order_receive_date]
			   ,[cd_date]
			   ,[PI_no]
			   ,[agent_responsible]
			   ,[confirm_status]
			   ,[order_type]
			   ,[Priority]
			   ,[cust_item_no]
			   ,[apex_sales_part]
			   ,[old_apex_aritcle]
			   ,[last]
			   ,[upper_leather_1]
			   ,[upper_leather_2]
			   ,[upper_leather_3]
			   ,[upper_leather_4]
			   ,[upper_leather_5]
			   ,[lining]
			   ,[lining2]
			   ,[socks]
			   ,[outsole_article]
			   ,[pre_shop_order_ref]
			   ,[totalqty]
			   ,[price]
			   ,[currency]
			   ,[apex_code]
			   ,[remarks]
			   ,[user_id]
			   ,[entry_date]
			   ,[update_status])
		 VALUES
			   ('$order_id'
			   ,'$cust_code'
			   ,'$cust_name'
			   ,'$cust_po_no'
			   ,'$po_ref_no'
			   ,'$order_receive_date'
			   ,'$cd_date'
			   ,'$PI_no'
			   ,'$agent_responsible'
			   ,'$confirm_status'
			   ,'$order_type'
			   ,'$Priority'
			   ,'$cust_item_no'
			   ,'$apex_sales_part'
			   ,'$old_apex_aritcle'
			   ,'$last'
			   ,'$upper_leather_1'
			   ,'$upper_leather_2'
			   ,'$upper_leather_3'
			   ,'$upper_leather_4'
			   ,'$upper_leather_5'
			   ,'$lining'
			   ,'$lining2'
			   ,'$socks'
			   ,'$outsole_article'
			   ,'$pre_shop_order_ref'
			   , $totalqty
			   , $price
			   ,'$currency'
			   ,'$apex_code'
			   ,'$remarks'
			   ,'$user_id'
			   ,'$entry_date'
			   , $update_status)";
			
		odbc_exec($conn_db,$sql);
			
		$size_region= clean($_POST["size_region"]);
		
		
		$size31= clean($_POST["qty31"]);
		$size32= clean($_POST["qty32"]);
		$size33= clean($_POST["qty33"]);
		$size34= clean($_POST["qty34"]);
		$size35= clean($_POST["qty35"]);
		$size36= clean($_POST["qty36"]);
		$size37= clean($_POST["qty37"]);
		$size38= clean($_POST["qty38"]);
		$size39= clean($_POST["qty39"]);
		$size40= clean($_POST["qty40"]);
		$size41= clean($_POST["qty41"]);
		$size42= clean($_POST["qty42"]);
		$size43= clean($_POST["qty43"]);
		$size44= clean($_POST["qty44"]);
		$size45= clean($_POST["qty45"]);
		$size46= clean($_POST["qty46"]);
		$size47= clean($_POST["qty47"]);
		$size48= clean($_POST["qty48"]);
		
		$query="INSERT INTO tbl_order_quantity (order_id, price, size31, size32, size33, size34, size35, size36, size37, size38, size39, size40, size41, size42, size43, size44, size45, size46, size47, size48, totalqty, size_region) VALUES($order_id, $price, $size31, $size32, $size33, $size34, $size35, $size36, $size37, $size38, $size39, $size40, $size41, $size42, $size43, $size44, $size45, $size46, $size47, $size48,$totalqty,'$size_region')";
		odbc_exec($conn_db,$query);
		
		
		/*File Upload Start
		
				// start Purchase ORDER
			if(isset($_FILES['Upload_File_OP'])){
				for($i=0; $i<count($_FILES['Upload_File_OP']['name']); $i++){
					$name=$_FILES['Upload_File_OP']['name'][$i];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File_OP']['name'][$i]));
						$target_path = "uploads/";
						$target_path = $target_path .$order_id."_".$txt. "." . $ext[count($ext)-1]; 
							
						if(move_uploaded_file($_FILES['Upload_File_OP']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
						           ,[field_name]
								   ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Purchse Order'
						           ,'$name'
						           ,'$target_path')";

						   odbc_exec($conn_db,$query);
						} 
					
					}
				}
			}
			//start Techincal Sheet
			
			if(isset($_FILES['Upload_File_TS'])){
				for($i=0; $i<count($_FILES['Upload_File_TS']['name']); $i++){
					$name=$_FILES['Upload_File_TS']['name'][$i];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File_TS']['name'][$i]));
						$target_path = "uploads/";
						$target_path = $target_path .$order_id."_".$txt. "." . $ext[count($ext)-1]; 
							
						if(move_uploaded_file($_FILES['Upload_File_TS']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'TS'
						           ,'$name'
						           ,'$target_path')";

						   odbc_exec($conn_db,$query);
						} 
					
					}
				}
			}
		// Packing Assortment

			if(isset($_FILES['Upload_File_PA'])){
				for($i=0; $i<count($_FILES['Upload_File_PA']['name']); $i++){
					$name=$_FILES['Upload_File_PA']['name'][$i];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File_PA']['name'][$i]));
						$target_path = "uploads/";
						$target_path = $target_path .$order_id."_".$txt. "." . $ext[count($ext)-1]; 
							
						if(move_uploaded_file($_FILES['Upload_File_PA']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Packing Assortment'
						           ,'$name'
						           ,'$target_path')";

						   odbc_exec($conn_db,$query);
						} 
					
					}
				}
			}	
		// Customer Information
			if(isset($_FILES['Upload_File_CI'])){
				for($i=0; $i<count($_FILES['Upload_File_CI']['name']); $i++){
					$name=$_FILES['Upload_File_CI']['name'][$i];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File_CI']['name'][$i]));
						$target_path = "uploads/";
						$target_path = $target_path .$order_id."_".$txt. "." . $ext[count($ext)-1]; 
							
						if(move_uploaded_file($_FILES['Upload_File_CI']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Customer Information'
						           ,'$name'
						           ,'$target_path')";

						   odbc_exec($conn_db,$query);
						} 
					
					}
				}
			}	
			
	// Others File
			if(isset($_FILES['Upload_File_other'])){	
				for($i=0; $i<count($_FILES['Upload_File_other']['name']); $i++){
					$name=$_FILES['Upload_File_other']['name'][$i];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File_other']['name'][$i]));
						$target_path = "uploads/";
						$target_path = $target_path .$order_id."_".$txt. "." . $ext[count($ext)-1]; 
							
						if(move_uploaded_file($_FILES['Upload_File_other']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Others'
						           ,'$name'
						           ,'$target_path')";

						   odbc_exec($conn_db,$query);
						} 
					
					}
				}
			}
		
		
		/*** Packing Assortment table data update *****/
		
		
		//print_r ($_POST); 
		
		
		if(is_array($_POST['ass_code'])){
			print_r($_POST['ass_code']);
		}
		

		
		
		foreach($_POST['ass_code'] as $i=>$ass_code)
		{
			//echo $i;
			
			$ass_code= clean($ass_code);
			$pair_per_carton= clean($_POST["pair_per_carton"][$i]);
			$carton_qty= clean($_POST["carton_qty"][$i]);
			$qty_pa31= clean($_POST["qty_pa31"][$i]);
			//print_r($qty_pa31); exit;
			$qty_pa32= clean($_POST["qty_pa32"][$i]);
			$qty_pa33= clean($_POST["qty_pa33"][$i]);
			$qty_pa34= clean($_POST["qty_pa34"][$i]);
			$qty_pa35= clean($_POST["qty_pa35"][$i]);
			$qty_pa36= clean($_POST["qty_pa36"][$i]);
			$qty_pa37= clean($_POST["qty_pa37"][$i]);
			$qty_pa38= clean($_POST["qty_pa38"][$i]);
			$qty_pa39= clean($_POST["qty_pa39"][$i]);
			$qty_pa40= clean($_POST["qty_pa40"][$i]);
			$qty_pa41= clean($_POST["qty_pa41"][$i]);
			$qty_pa42= clean($_POST["qty_pa42"][$i]);
			$qty_pa43= clean($_POST["qty_pa43"][$i]);
			$qty_pa44= clean($_POST["qty_pa44"][$i]);
			$qty_pa45= clean($_POST["qty_pa45"][$i]);
			$qty_pa46= clean($_POST["qty_pa46"][$i]);
			$qty_pa47= clean($_POST["qty_pa47"][$i]);
			$qty_pa48= clean($_POST["qty_pa48"][$i]);
			
			$query="INSERT INTO tbl_packing_assortment (order_id, ass_code, pair_per_carton, carton_qty, qty_pa31, qty_pa32, qty_pa33, qty_pa34, qty_pa35, qty_pa36, qty_pa37, qty_pa38, qty_pa39, qty_pa40, qty_pa41, qty_pa42, qty_pa43, qty_pa44, qty_pa45, qty_pa46, qty_pa47, qty_pa48) VALUES($order_id, '$ass_code', $pair_per_carton, $carton_qty, $qty_pa31, $qty_pa32, $qty_pa33, $qty_pa34, $qty_pa35, $qty_pa36, $qty_pa37, $qty_pa38, $qty_pa39, $qty_pa40, $qty_pa41, $qty_pa42, $qty_pa43, $qty_pa44, $qty_pa45, $qty_pa46, $qty_pa47, $qty_pa48)";
			
			
			
			odbc_exec($conn_db,$query);
			
			
			}
			
		
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">	alert("Order '.$order_id.' Save Successfully");	</script>';
		
	
		$_SESSION["order_save_success"]="Order ID '.$order_id.' Save Successfully";
		}
		else
		odbc_rollback($conn_db);

		odbc_close($conn_db);
		
	} // save
	
} // function order_submit



function search_for_update_order(){
?>


<div class="sidebar">
			<ul>
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			</ul>
</div>

<div class="main-area">	
<div id="content">
<div class="headerbar">
</div>
<div class="table-content">
			<form method="POST" action="home.php" name="order_submit">
				<input type="hidden" name="sql" value="serch_order">
				<input type="hidden" name="action" value="Update">

				<div class="span1"> <p>Order ID</p> </div>
				<div class="span2"> <input type="text" required="required" id="order_id" class="input-small" name="order_id" /> </div>
				<div class="span1"> 	<input type="submit" id="submit" value="Search" /> </div>
			
			</form>

<?php
	
include('admin/connection.php');

$sql="SELECT [sl]
      ,[order_id]
      ,[cust_code]
      ,[cust_name]
      ,[cust_po_no]
      ,[po_ref_no]
      ,[order_receive_date]
      ,[cd_date]
      ,[cwd_date]
      ,[shop_order_no]
      ,[work_status]
      ,[confirm_status]
      ,[order_type]
      ,[Priority]
      ,[cust_item_no]
      ,[apex_sales_part]
      ,[old_apex_aritcle]
      ,[last]
      ,[upper_leather_1]
      ,[upper_leather_2]
      ,[lining]
      ,[socks]
      ,[outsole_article]
      ,[pre_shop_order_ref]
      ,[totalqty]
      ,[price]
      ,[currency]
	  ,[update_status]
  FROM [tbl_order]
  WHERE [update_status]=1 AND [order_status]=1";
	
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
	
		$count= odbc_num_rows($rs);
		
		
		echo "<table class='table' id='order_summary'>";
		echo "<tr><th>Order ID</th>";
		echo "<th>Cust Code</th>";
		echo "<th>Cust. Name</th>";
		echo "<th>Apex Artical</th>";
		echo "<th>Old Artical</th>";
		echo "<th>Customer Item</th>";
		echo "<th>Customer Po.No</th>";
		echo "<th>Last</th>";
		echo "<th width='70px'>Action</th><tr>";
		
		while (odbc_fetch_array($rs)){
		
		$sl=odbc_result($rs,"sl");
		$order_id=odbc_result($rs,"order_id");
		$cust_code=odbc_result($rs,"cust_code");
		$cust_name=odbc_result($rs,"cust_name");
		$cust_po_no=odbc_result($rs,"cust_po_no");
		$po_ref_no=odbc_result($rs,"po_ref_no");
		$order_receive_date=odbc_result($rs,"order_receive_date");
		$cd_date=odbc_result($rs,"cd_date");
		$cwd_date=odbc_result($rs,"cwd_date");
		$shop_order_no=odbc_result($rs,"shop_order_no");
		$work_status=odbc_result($rs,"work_status");
		$confirm_status=odbc_result($rs,"confirm_status");
		$order_type=odbc_result($rs,"order_type");
		$Priority=odbc_result($rs,"Priority");
		$cust_item_no=odbc_result($rs,"cust_item_no");
		$apex_sales_part=odbc_result($rs,"apex_sales_part");
		$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
		$last=odbc_result($rs,"last");
		$upper_leather_1=odbc_result($rs,"upper_leather_1");
		$upper_leather_2=odbc_result($rs,"upper_leather_2");
		$lining=odbc_result($rs,"lining");
		$outsole_article=odbc_result($rs,"outsole_article");
		$socks=odbc_result($rs,"socks");
		$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
		$currency=odbc_result($rs,"currency");
		$totalqty=odbc_result($rs,"totalqty");
		$price=odbc_result($rs,"price");
		$update_status=odbc_result($rs,"update_status");
	
	echo "<tr><td>".$order_id."</td>";
		echo "<td>".$cust_code."</td>";
		echo "<td>".$cust_name."</td>";
		echo "<td>".$apex_sales_part."</td>";
		echo "<td>".$old_apex_aritcle."</td>";
		echo "<td>".$cust_item_no."</td>";
		echo "<td>".$cust_po_no."</td>";
		echo "<td>".$last."</td>";
		echo "<td><form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>
		<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form></td><tr>";
		}
		echo "</table>";
	echo "</div>";
	echo "</div>";
	echo "</div>";

}







function order_update_form(){
	include('admin/connection.php');

	$action=$_POST['action'];
	$order_id=clean($_POST['order_id']);
	
	if(isset($action)==true && $action=='Update')	{
	
$sql="SELECT *  FROM [tbl_order]  WHERE [update_status]<>0 AND [order_id]=$order_id";

  
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		
		$count=0;	
		$count= odbc_num_rows($rs);
		if($count<1)
		{
			echo '<div class="alert"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Warning!</strong> Sorry this id is not a valid or inactive for update. Try with valid id. </div>';
			
			search_for_update_order();
			
		}
		else{
		$cust_code=odbc_result($rs,"cust_code");
		$cust_name=odbc_result($rs,"cust_name");
		$cust_po_no=odbc_result($rs,"cust_po_no");
		$po_ref_no=odbc_result($rs,"po_ref_no");
		$order_receive_date=odbc_result($rs,"order_receive_date");
		$cd_date=odbc_result($rs,"cd_date");
		$cwd_date=odbc_result($rs,"cwd_date");
		$shop_order_no=odbc_result($rs,"shop_order_no");
		$work_status=odbc_result($rs,"work_status");
		$confirm_status=odbc_result($rs,"confirm_status");
		$PI_no=odbc_result($rs,"PI_no");
		$agent_responsible=odbc_result($rs,"agent_responsible");
		
		$order_type=odbc_result($rs,"order_type");
		$Priority=odbc_result($rs,"Priority");
		$cust_item_no=odbc_result($rs,"cust_item_no");
		$apex_sales_part=odbc_result($rs,"apex_sales_part");
		$old_apex_aritcle=odbc_result($rs,"old_apex_aritcle");
		$last=odbc_result($rs,"last");
		$upper_leather_1=odbc_result($rs,"upper_leather_1");
		$upper_leather_2=odbc_result($rs,"upper_leather_2");
		$upper_leather_3=odbc_result($rs,"upper_leather_3");
		$upper_leather_4=odbc_result($rs,"upper_leather_4");
		$upper_leather_5=odbc_result($rs,"upper_leather_5");
		$lining=odbc_result($rs,"lining");
		$lining2=odbc_result($rs,"lining2");
		$outsole_article=odbc_result($rs,"outsole_article");
		$socks=odbc_result($rs,"socks");
		$pre_shop_order_ref=odbc_result($rs,"pre_shop_order_ref");
		$currency=odbc_result($rs,"currency");
		$apex_code=odbc_result($rs,"apex_code");
		$remarks=odbc_result($rs,"remarks");
		$totalqty=odbc_result($rs,"totalqty");
		$price=odbc_result($rs,"price");
		
		
		$update_status=odbc_result($rs,"update_status");
		$order_status=odbc_result($rs,"order_status");

	}

	?>
	
	
	
	
<div class="sidebar">


<form method="POST" action="home.php"  class="form-horizontal" role="form" name="order_form" id="order_form" enctype="multipart/form-data" autocomplete="off" onKeyPress="return disableEnterKey(event)" >


			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				
					<li><a><img alt="" src="images/datatransfer.png" title="Save"></a></li>
				<button type="submit" id="submit" value="Save" onclick="clicked();"  onKeyPress="return disableEnterKey(event)" >
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
					</button>
				<!--
				</button>
				-->
				
					
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				<li></li>
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">
	



		<div class="headerbar">
		<div style="padding:1px;">
	<h4>IM Order Edit Form</h4>
	</div>
	
		</div>		

			<input type="hidden" name="sql" value="order_submit">
				<input type="hidden" name="action" value="Save">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		
	
		<div class="navbar-inner">
		<div style="customer" style="display:table-cell;vertical-align:middle;">
		
		<table id="customer_tbl"><tr><td> CUSTOMER CODE</td><td>
		 <SELECT class="input-medium" required="required" id="cust" name="cust_code">
		 <option value="<?php echo ReturnFieldValue("tbl_customer","cust_code='$cust_code'","sl"); ?>"> <?php echo $cust_code; ?>	 </option>
		<?php
		 	
		include('admin/connection.php');

			$sql="SELECT * FROM tbl_customer order by cust_code";
			
			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
				{exit("Error in SQL".$rs);}
				
					while (odbc_fetch_row($rs))
					{
						$sl=odbc_result($rs,"sl");
						$cust_code=odbc_result($rs,"cust_code");
						
						echo '<option value="'.$sl.'">'.$cust_code.'</option>';			
					}
		?>
		</select></td><td> NAME</td><td>
		<SELECT type="text"  style="width:300px	;" required="required" id="cust_name" name="cust_name">
		<option value="<?php echo ReturnFieldValue("tbl_customer","cust_code='$cust_code'","sl"); ?>">
		<?php echo $cust_name; ?>
		</option>
		
		<?php
		 	
		include('admin/connection.php');

			$sql="SELECT * FROM tbl_customer Order by cust_name";
			
			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
				{exit("Error in SQL".$rs);}
				
					while (odbc_fetch_row($rs))
					{
						$sl=odbc_result($rs,"sl");
						$cust_code=odbc_result($rs,"cust_code");
						$cust_name=odbc_result($rs,"cust_name");					
						
						echo '<option value="'.$sl.'">'.mb_strtoupper($cust_name).'</option>';
					}
?>
			</select>
		</td><td>
		APEX CODE</td><td><input type="text" class="input-small" id="apex_code" name="apex_code" value="<?php echo ReturnFieldValue("tbl_customer","cust_code='$cust_code'","apex_code"); ?>" /> </td>
		<td><input type="checkbox" name="update_status" id="update_status" value="1" checked></td>
		<td id="eclose">Edit Close</td><td id="eopen">Edit Open</td>
				<!--
				<button type="submit" id="submit" value="Save" onclick="clicked();"   onKeyPress="return disableEnterKey(event)" class="alert btn  confirm-toggle" >Save</button></td>
				-->
		<td id="loading" style="color:#ACACAC" >Loading...<img src="images/loading_transparent.gif"> Please wait.</td>
		<div ></div>				

		</tr>
		</table>
</div>
</div>

	
<!--
<div id="content">
-->
<div >

    <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
        <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
        <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
        <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
        <li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li>
        
    </ul>
    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
        <div class="tab-pane active" id="BASIC">
		
        <table class="basic" name="basic" >		
		<tr>
				<td align="right" >CUSTOMER'S PO NO</td>
				<td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no" value="<?php echo $cust_po_no; ?>" /></td>
				<td align="right">PO REF. NO</td>
				<td> <input type="text" class="" id="po_ref_no" name="po_ref_no" /></td>
				<td align="right" >ORDER RECEIVE DATE</td>
				<td align="left"><input type="text" class="datepicker" id="order_receive_date" required="required" name="order_receive_date" readonly  value="<?php echo $order_receive_date; ?>"  /></td>
				</tr>
				
				<tr>

				<td align="right">CUSTOMER <BR/>WANTED DELIVERY DATE</td>
				<td> <input type="text" class="datepicker" id="cd_date" name="cd_date"  required="required"  value="<?php echo $cd_date; ?>"  readonly /></td>
				<td align="right">CONFIRMATION STATUS</td>
				<td> <select name="confirm_status" id="confirm_status"  >
					<option  value="<?php echo $confirm_status; ?>" > <?php echo $confirm_status; ?></option>
					<option value="PROTOCOL"> PROTOCOL </option>
					<option value="CONFIRMED ORDER"> CONFIRMED ORDER </option>
				</select></td>
				<td align="right" >ORDER TYEP</td>
				<td align="left"><select name="order_type" id="order_type" >
					<option  value="<?php echo $order_type; ?>" > <?php echo $order_type; ?></option>
					<option value="NEW"> NEW </option>
					<option value="REPEAT"> REPEAT </option>
					<option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
					<option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
				</select></td>
			</tr>
			
			<tr>
						
			<td align="right">PRIORITY</td>
				<td> <select name="Priority" id="priority" >
					<option  value="<?php echo $priority; ?>" > <?php echo $priority; ?> </option>
					<option value="NORMAL"> NORMAL </option>
					<option value="PUBLICITY"> PUBLICITY </option>
				</select></td>
				<td align="right" >CUSTOMER ORDER ITEM NO</td>
				<td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no"  value="<?php echo $cust_item_no; ?>"  /> </td>

				
			</tr>
			
			<tr>

				<td align="right">APEX SALES PART</td>

				<td ><SELECT type="text"  required="required" id="apex_sales_part" name="apex_sales_part">
				<option  value="<?php echo $apex_sales_part; ?>" > <?php echo $apex_sales_part; ?> </option>
		

					<?php
						
					include('admin/connection.php');

					$sql="SELECT * FROM tbl_article_last";

					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
					{exit("Error in SQL".$rs);}

						while (odbc_fetch_row($rs))
						{
							$id=odbc_result($rs,"id");        
							$apex_sales_part=odbc_result($rs,"apex_sales_part");        
							$apex_sales_part=mb_strtoupper($apex_sales_part);						
						
						echo '<option value="'.$id.'">'.$apex_sales_part.'</option>';
						
						}
						
					?>
					</select>
			</td>
				
				
			<td align="right">OLD APEX ARTICLE</td>
								
				<td><input type="text" id="old_apex_aritcle" name="old_apex_aritcle" readonly  value="<?php echo $old_apex_aritcle; ?>"  /></td>

				
				

				<td align="right">LAST</td>
			
			<td> <input type="text"  id="last" name="last" readonly  value="<?php echo $last; ?>"  /></td>
				
				
				
			</tr>
		
			<tr>
				<td align="right" >UPPER LEATHER 1</td>
				<td align="left"><input type="text" class="" id="upper_leather_1" name="upper_leather_1"  value="<?php echo $upper_leather_1; ?>" /> </td>
				<td align="right">UPPER LEATHER 2</td>
				<td> <input type="text" class="" id="upper_leather_2" name="upper_leather_2"  value="<?php echo $upper_leather_2; ?>"  /></td>
				<td align="right" >UPPER LEATHER 3</td>
				<td align="left"><input type="text" class="" id="upper_leather_3" name="upper_leather_3"  value="<?php echo $upper_leather_3; ?>"  /> </td>
			</tr>
			
			<tr>
						
				<td align="right">UPPER LEATHER 4</td>
				<td> <input type="text" class="" id="upper_leather_4" name="upper_leather_4"  value="<?php echo $upper_leather_4; ?>"  /></td>
				<td align="right" >UPPER LEATHER 5</td>
				<td align="left"><input type="text" class="" id="upper_leather_5" name="upper_leather_5"  value="<?php echo $upper_leather_5; ?>"  /> </td>
				<td align="right">SOCKS</td>
				<td> <input type="text" class="" id="socks" name="socks"  value="<?php echo $socks; ?>"  /></td>
			</tr>
 			
			
			<tr>
				<td align="right" >LINING 1</td>
				<td align="left"><input type="text" class="" id="lining" name="lining"  value="<?php echo $lining; ?>"  /> </td>
				<td align="right" >LINING 2</td>
				<td align="left"><input type="text" class="" id="lining2" name="lining2"  value="<?php echo $lining2; ?>"  /> </td>
				
				<td align="right" >OUTLOLE ARTICLE </td>
				<td align="left"><input type="text" class="" id="outsole_article" name="outsole_article"  value="<?php echo $outsole_article; ?>"  />  </td>
			</tr>
			
			<tr>
				<td align="right">PI No.</td>
				<td> <input type="text" class="" id="PI_no" name="PI_no"  value="<?php echo $PI_no; ?>"  /></td>
				<td align="right">AGENT RESPONSIBLE</td>
				<td> <input type="text" class="" id="agent_responsible" name="agent_responsible"  value="<?php echo $agent_responsible; ?>" /></td>
			</tr>
		
		
		
			<tr>
				<td align="right" >CURRENCY</td>
				<td align="left"><select name="currency" id="currency" class="input-currency">
				<option  value="<?php echo $currency; ?>" ><?php echo $currency; ?> </option>
				<option value="EURO"> EURO </option>
				<option value="USD"> USD </option>
			</select></td>
				<td align="right">PRICE</td>
				<td> <input type="text" class="" id="price" onkeypress="return isNumberKey(event)"  name="price"  value="<?php echo $price; ?>" /></td>
				<td align="right">REMARKS</td>
				<td> <input type="text" class="" id="remarks" name="remarks"  value="<?php echo $remarks; ?>" /></td>
			</tr>
			
			</tbody>
		</tr>
		
		
	</table>
	
	</div>
	<!-- baSIC END -->
    
	<!-- Referance Attachment-->
	
	 <div class="tab-pane" id="refAttach">
	 	<div class="table-content">
		<table class="table">	
			<tr>
				<td align="right">PREV. SHOP ORDER REF.</td>
				<td> <input type="text" class="" id="pre_shop_order_ref" name="pre_shop_order_ref"  value="<?php echo $cust_po_no; ?>"  /></td>
			</tr>
		
			<tr id="rowid">
			
				<td align="right" >PURCHASE ORDER</td>
				<td ><input type="file" name="Upload_File_OP[]" id="Upload_File_OP" class="input-large" />
				<a href="#"  id="clean_po" onclick="remove_item('Upload_File_OP','clean_po');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			<tr>
				<td align="right" > TECHNICAL SHEET</td>			
				<td  ><input type="file" name="Upload_File_TS[]" id="Upload_File_TS" /><a href="#"  id="clean_ts" onclick="remove_item('Upload_File_TS','clean_ts');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			
			
			
		<tr id="rowid">
				<td align="right" >PACKING ASSORTMENT</td>
				<td ><input type="file" name="Upload_File_PA[]" id="Upload_File_PA" /><a href="#" id="clean_pa" onclick="remove_item('Upload_File_PA','clean_pa');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			<tr>
				<td align="right" >CUSTOMER INFO</td>
				<td  ><input type="file" name="Upload_File_CI[]" id="Upload_File_CI" /><a href="#" id="clean_ci" onclick="remove_item('Upload_File_CI','clean_ci');" title="Double Click for Remove Browsing File">Remove</a></td>
			</tr>
			
			<tr>
				<td align="right" >OTHERS</td>
				<td ><input type="file" name="Upload_File_other[]" id="Upload_File_other" /><a href="#" id="clean_other" onclick="remove_item('Upload_File_other','clean_other');" title="Double Click for Remove Browsing File">Remove</a></td>
				
			</tr>
		</table>	
	 
	 </div>
	 </div>

	
	<!-- end ref attachment-->
	
<!-- SIZE WISE QTY-->		
        <div class="tab-pane" id="AssQty">

	
	<h3 class="title"> Input Size wise Quantity</h3>
	
	<table align="center" class="Assqty" border=1 >	
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" value="EUR" checked /> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>

	
			<td align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				<input required="required" type=text name="qty31" id="qty_31" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			<input required="required" type=text name="qty32" id="qty_32" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
			<td align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
			<input required="required" type=text name="qty33" id="qty_33" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			<input required="required" type=text name="qty34" id="qty_34" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			<input required="required" type=text name="qty35" id="qty_35" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			<input required="required" type=text name="qty36" id="qty_36" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			<input required="required" type=text name="qty37" id="qty_37" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			<input required="required" type=text name="qty38" id="qty_38" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
						
			<input required="required" type=text name="qty39" id="qty_39" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			<input required="required" type=text name="qty40" id="qty_40" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
			
<td align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			<input required="required" type=text name="qty41" id="qty_41" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			<input required="required" type=text name="qty42" id="qty_42" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			<input required="required" type=text name="qty43" id="qty_43" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			<input required="required" type=text name="qty44" id="qty_44" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			<input required="required" type=text name="qty45" id="qty_45" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			<input required="required" type=text name="qty46" id="qty_46" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			<input required="required" type=text name="qty47" id="qty_47" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
						
			<input required="required" type=text name="qty48" id="qty_48" class="qty"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
				
	</tr></table>
	
	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2" style="text-align:right;" ><strong><h4> Total Quantity</h4></strong> </div>
	<div class="span2"> <input class="input-small" type="text" id="total" name="total"  value="<?php echo $cust_po_no; ?>"  readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>


<!-- SIZE WISE QTY-->

		
    </div>
        <div class="tab-pane" id="PA">
    
		PO No. <input type="text" id="PO_No" name="PO_No" />
		Total Quantity <input type="text" id="Total_quantity" name="Total_quantity"  disabled />
	<!--		
	<h3 class="title"> Input Size wise Quantity</h3><a href="#" id="cmd_add_row">Add Row</a>
	-->
	<table align="center" id="ass_tbl" name="ass_tbl">	
	

	<tbody>
	
	
	
	<tr style="vartical-align:center;" >
	
	
			<td align="center" style="background-color:#B3B3B3" >
				Assort.code
			</td>
			<td align="center" style="background-color:#D5E7F8" >
				Pair/ Carton
			</td>
			<td align="center" style="background-color:#B3B3B3" >
				No. Of Carton
			</td>
			
			
	
	
	<td align="center"><b><label style="background-color:#B3B3B3"> EUR</label>
	<label style="background-color:#D5E7F8"> US</label></td>
			
			<td align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			</td>
			<td align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
	
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			
			</td>
			
<td align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
				
			</td>
		
			
		
	</tr>
	
	<tr id="row_add">
	<td>		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton" class="input-small"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="carton_qty[]" id="carton_qty" class="input-small"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>

	<td></td>
	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_34" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/></td>	
	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa"  value="<?php echo $cust_po_no; ?>"  onkeypress="return isNumberKey(event)"/>	</td>
			

	
	</tr>
	</tbody>
	</table>

	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2"> Total Quantity </div>
	<div class="span2"> <input class="input-small" type="text" id="total_qty_pa" name="total_qty_pa"  value="<?php echo $cust_po_no; ?>"  readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>

			
			
        </div>
     
    </div>



	
	<table width=100% class="table">
		<tr>
			<tbody>
			<tr>

				<td align="right" >Customers PO No</td>
				<td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no"  value="<?php echo $cust_po_no; ?>"/></td>
				<td align="right">PO Ref. NO</td>
				<td> <input type="text" class="" id="po_ref_no" name="po_ref_no" value="<?php echo $po_ref_no; ?>"/></td>
			</tr>
			
			<tr>
				<td align="right" >Order Received Date</td>
				<td align="left"><input type="text" class="" id="order_receive_date" name="order_receive_date" value="<?php echo date('Y-m-d', strtotime($order_receive_date)); ?>"/></td>
				<td align="right">CUSTOMER DELIVERY DATE</td>
				<td> <input type="text" class="" id="cd_date" name="cd_date" value="<?php echo date('Y-m-d', strtotime($cd_date)); ?>" /></td>
			</tr>
			
			<tr>
				<td align="right" >Confirm Wanted Delivery date</td>
				<td align="left"><input type="text" class="" id="cwd_date" name="cwd_date" value="<?php echo date('Y-m-d', strtotime($cd_date)); ?>" /></td>
				<td align="right">Shop Order No</td>
				<td> <input type="text" class="" id="shop_order_no" name="shop_order_no" value="<?php echo $shop_order_no ; ?>" /></td>
			</tr>
			
			
			<tr>
				<td align="right" >Work Status</td>
				<td align="left"><select name="work_status" id="work_status" >
					<option value="<?php echo $work_status ; ?>"> <?php echo $work_status ; ?> </option>
					<option value="Excel"> Excel </option>
					<option value="IFS"> IFS </option>
				</select></td>
				<td align="right">Confirmation Status</td>
				<td> <select name="confirm_status" id="confirm_status"  >
					<option value="<?php echo $confirm_status ; ?>"><?php echo $confirm_status ; ?> </option>
					<option value="PROTOCOL"> PROTOCOL </option>
					<option value="CONFIRMED ORDER"> CONFIRMED ORDER </option>
				</select></td>
			</tr>
			
			<tr>
				<td align="right" >Order Type</td>
				<td align="left"><select name="order_type" id="order_type" >
					<option value="<?php echo $order_type ; ?>"> <?php echo $order_type ; ?> </option>
					<option value="NEW"> NEW </option>
					<option value="REPEAT"> REPEAT </option>
					<option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
					<option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
				</select></td>
				<td align="right">Priority</td>
				<td> <select name="Priority" id="priority" >
					<option value="<?php echo $Priority ; ?>"> <?php echo $Priority ; ?> </option>
					<option value="NORMAL"> NORMAL </option>
					<option value="PUBLICITY"> PUBLICITY </option>
				</select></td>
			</tr>
			
			<tr>
				<td align="right" >Customer Order No</td>
				<td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no" value="<?php echo $cust_item_no; ?>" /> </td>
				<td align="right">Apex Sales Part</td>
				<td> <input type="text" id="apex_sales_part" name="apex_sales_part" value="<?php echo $apex_sales_part ; ?>" /></td>
			</tr>
			
			<tr>
				<td class="al-right" >Old Apex Article</td>
				<td align="left"><input type="text" class="" id="old_apex_aritcle" name="old_apex_aritcle" value="<?php echo $old_apex_aritcle ; ?>"/> </td>
				<td align="right">Last</td>
				
				
				
				
			<!--
				<td> <input type="text"  id="last" name="last" value="<?php echo $last; ?>"/></td>
			-->
				
				<td><SELECT type="text"  required="required" id="last" name="last">
				<option value="<?php echo $last; ?>" ><?php echo $last; ?></option>
		
		
			<?php
						
					include('admin/connection.php');

				$sql="SELECT * FROM tbl_last where status=1 Order by last";
				
				$rs=odbc_exec($conn_db,$sql);
				if(!$rs)
					{exit("Error in SQL".$rs);}
					
						while (odbc_fetch_row($rs))
						{
							$last_1=odbc_result($rs,"last");        
							$last_1=mb_strtoupper($last_1);
						
						//echo '<div id="divid_'.$sl.'" class="row-fluid">';
						
						
						echo '<option value="'.$last_1.'">'.$last_1.'</option>';
						
						
						}
			?>
			</td>
				
				
				
				
				
				
			</tr>
		
			<tr>
				<td align="right" >Upper Leather 1</td>
				<td align="left"><input type="text" class="" id="upper_leather_1" name="upper_leather_1" value="<?php echo $upper_leather_1 ; ?>" /> </td>
				<td align="right">Upper Leather 2</td>
				<td> <input type="text" class="" id="upper_leather_2" name="upper_leather_2" value="<?php echo $upper_leather_2; ?>" /></td>
			</tr>
			
			<tr>
				<td align="right" >Upper Leather 3</td>
				<td align="left"><input type="text" class="" id="upper_leather_3" name="upper_leather_3" value="<?php echo $upper_leather_3 ; ?>" /> </td>
				<td align="right">Upper Leather 4</td>
				<td> <input type="text" class="" id="upper_leather_4" name="upper_leather_4" value="<?php echo $upper_leather_4; ?>" /></td>
			</tr>
			
			<tr>
				<td align="right" >Upper Leather 5</td>
				<td align="left"><input type="text" class="" id="upper_leather_5" name="upper_leather_5" value="<?php echo $upper_leather_5 ; ?>" /> </td>
				<td align="right">Socks</td>
				<td> <input type="text" class="" id="socks" name="socks" value="<?php echo $socks ; ?>"/></td>
			</tr>
			
			<tr>
				<td align="right" >Lining</td>
				<td align="left"><input type="text" class="" id="lining" name="lining" value="<?php echo $lining ; ?>"/> </td>
				<td align="right" >Lining2</td>
				<td align="left"><input type="text" class="" id="lining2" name="lining2" value="<?php echo $lining2 ; ?>"/> </td>
				
			</tr>
			
			<tr>
				<td align="right" >Outsole Article</td>
				<td align="left"><input type="text" class="" id="outsole_article" name="outsole_article" value="<?php echo $outsole_article ; ?>"/>  </td>
				<td align="right">Prev. Shop Order ref</td>
				<td> <input type="text" class="" id="pre_shop_order_ref" name="pre_shop_order_ref" value="<?php echo $pre_shop_order_ref ; ?>"/></td>
			</tr>
			
			<tr id="rowid">
				<td align="right" >Ref. File</td>
				<td align="left"> <input type="file" name="Upload_File[]" id="Upload_File" />  </td>
				<td align="right"><input type="file" name="Upload_File[]" id="Upload_File" /> </td>
				<td><input type="file" name="Upload_File[]" id="Upload_File" /><a href="#" onclick="myFunction()">Add More</a> </td>
			</tr>
			<?PHP
				$sql="SELECT [sl]
				      ,[order_id]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								echo '<tr><td>Uncheck for Remove </td>';
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<td><input name="checkbox[]" type="checkbox" value="'.$sl.'" checked><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									if(($i%3)==0){
										echo "</a></td></tr><tr><td></td>";
									}else{
										echo "</a></td>";
									}
								$i++;
								}
								echo '</tr>';
							}
			?>
		
			
			
			
			<tr>
				<td align="right" >Currency</td>
				<td align="left"><select name="currency" id="currency" class="input-currency">
				<option value="<?php echo $shop_order_no ; ?>"> <?php echo $currency ; ?> </option>
				<option value="EURO"> EURO </option>
				<option value="USD"> USD </option>
			</select></td>
				<td align="right">Price</td>
				<td> <input type="text" class="" onkeypress="return isNumberKey(event)" id="price" name="price" value="<?php echo round($price,2); ?>"/></td>
			</tr>
			
			<tr>
				<td align="right" >Apex Code</td>
				<td align="left"><input type="text" class="" id="apex_code" name="apex_code" value="<?php echo $apex_code ; ?>"/>  </td>
				<td align="right">Ramarks</td>
				<td> <input type="text" class="" id="remarks" name="remarks" value="<?php echo $remarks ; ?>"/></td>
			</tr>
						
			</tbody>
		</tr>
		
	</table>
	<?php 
	}
	?>
	</div>
		
		
	<h3> Input Size wise Quantity</h3>

	<div class="container-fluid navbar" style="background-color:#F2F2F2;"> 
	<?php
	
	$sql="SELECT * FROM tbl_order_quantity WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
	while (odbc_fetch_row($rs)){
	
		$size_region= clean(odbc_result($rs,"size_region"));
		
		$size31= clean(odbc_result($rs,"size31"));
		$size32= clean(odbc_result($rs,"size32"));
		$size33= clean(odbc_result($rs,"size33"));
		$size34= clean(odbc_result($rs,"size34"));
		$size35= clean(odbc_result($rs,"size35"));
		$size36= clean(odbc_result($rs,"size36"));
		$size37= clean(odbc_result($rs,"size37"));
		$size38= clean(odbc_result($rs,"size38"));
		$size39= clean(odbc_result($rs,"size39"));
		$size40= clean(odbc_result($rs,"size40"));
		$size41= clean(odbc_result($rs,"size41"));
		$size42= clean(odbc_result($rs,"size42"));
		$size43= clean(odbc_result($rs,"size43"));
		$size44= clean(odbc_result($rs,"size44"));
		$size45= clean(odbc_result($rs,"size45"));
		$size46= clean(odbc_result($rs,"size46"));
		$size47= clean(odbc_result($rs,"size47"));
		$size48= clean(odbc_result($rs,"size48"));
		
	

	?>
	
	
	<table align="center" >
	<tr >
		<td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" <?php 
                if ($size_region == "EUR") { echo " checked"; } 
                ?> value="EUR"/> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region"
	<?php 
                if ($size_region == "US") { echo " checked"; } 
    ?> value="US"/> US</label> <label> Quantity</label> </b>
		</td>
<!--
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"> Eur</label>
	<label style="background-color:#D5E7F8"> US</label> <label> Quantity</label> </b></td>
-->
	
			<td align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				<input required="required" type=text name="qty31" id="qty_31" class="qty" value="<?php echo $size31 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			<input required="required" type=text name="qty32" id="qty_32" class="qty" value="<?php echo $size32 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
			<td align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
			<input required="required" type=text name="qty33" id="qty_33" class="qty" value="<?php echo $size33 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			<input required="required" type=text name="qty34" id="qty_34" class="qty" value="<?php echo $size34; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			<input required="required" type=text name="qty35" id="qty_35" class="qty" value="<?php echo $size35; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			<input required="required" type=text name="qty36" id="qty_36" class="qty" value="<?php echo $size36 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			<input required="required" type=text name="qty37" id="qty_37" class="qty" value="<?php echo $size37 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			<input required="required" type=text name="qty38" id="qty_38" class="qty" value="<?php echo $size38 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">910</label>
						
			<input required="required" type=text name="qty39" id="qty_39" class="qty" value="<?php echo $size39 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			<input required="required" type=text name="qty40" id="qty_40" class="qty" value="<?php echo $size40 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
			
<td align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			<input required="required" type=text name="qty41" id="qty_41" class="qty" value="<?php echo $size41 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			<input required="required" type=text name="qty42" id="qty_42" class="qty" value="<?php echo $size42 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			<input required="required" type=text name="qty43" id="qty_43" class="qty" value="<?php echo $size43 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			<input required="required" type=text name="qty44" id="qty_44" class="qty" value="<?php echo $size44; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			<input required="required" type=text name="qty45" id="qty_45" class="qty" value="<?php echo $size45 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			<input required="required" type=text name="qty46" id="qty_46" class="qty" value="<?php echo $size46 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			<input required="required" type=text name="qty47" id="qty_47" class="qty" value="<?php echo $size47 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
						
			<input required="required" type=text name="qty48" id="qty_48" class="qty" value="<?php echo $size48 ; ?>" onkeypress="return isNumberKey(event)"/>
			</td>
				
	</tr></table>
	
	<?php
	}
	?>
	
	
	<?php
	/************************************************
	include('admin/connection.php');

		
	$sql2="SELECT TOP 1000 [sl]
      ,a.[id]
      ,a.[order_id]
      ,a.[size]
      ,a.[qty]
      ,b.[size_eur]
      ,b.[size_us]
	  ,b.[size_code]
	FROM [tbl_order_dtls] a INNER JOIN tbl_size b
	ON a.[id]=b.[size_code]
	WHERE [order_id]=$order_id";
 
	echo '<table align="center" >';
	echo '<tr ><td align="center"><b><label style="background-color:#B3B3B3"> Eur</label>';
	echo '<label style="background-color:#D5E7F8"> US</label> <label> Quantity</label> </b></td>';		
	$rs=odbc_exec($conn_db,$sql2);
	if(!$rs)
		{exit("Error in SQL".$rs);}
		$count= odbc_num_rows($rs);
            while (odbc_fetch_row($rs))
            {
                $size_code=odbc_result($rs,"size_code");
                $size_eur=odbc_result($rs,"size_eur");
                $size_us=odbc_result($rs,"size_us");        
                $qty=odbc_result($rs,"qty");        
				
				
				echo '<td align="center" >';
				echo '<label style="background-color:#B3B3B3" >'.$size_eur.'</label>';
				echo '<label style="background-color:#D5E7F8">'.$size_us.'</label>';
				
				echo '<input required="required" type="hidden" name="size_eur[]" value="'.$size_eur.'" class="sl"/>';
				
				echo '<input required="required" type="hidden" name="sl[]" value="'.$size_code.'" class="sl"/>';
				echo '<input required="required" type=text name="qty[]" id="qty_'.$size_code.'" value="'.$qty.'" onblur="calculate()" id="qty" class="qty" value="0" onkeypress="return isNumberKey(event)"/>';
            	echo '</td>';
			}
			
		echo '</tr></table>';
		*****************************************/
	?>
	</div>
	
	
	
	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2"> Total Quantity </div>
	<div class="span2"> <input class="input-small" type="text"   id="total" name="total" value="<?php echo $totalqty; ?>" readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>
	
	
	</form>
</div>

	
	<?php

}


function order_update(){

include('admin/connection.php');


	$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
	$action=$_POST['action'];
	
	if(isset($action)==true && $action=='Update')	{
		
		$order_id=clean($_POST['order_id']);
		$cust_code=clean($_POST['cust_code']);
		$cust_name=clean($_POST['cust_name']);
		$cust_po_no=clean($_POST['cust_po_no']);
		$po_ref_no=clean($_POST['po_ref_no']);
		$order_receive_date=clean($_POST['order_receive_date']);
		$cd_date=clean($_POST['cd_date']);
		$cwd_date=clean($_POST['cwd_date']);
		$shop_order_no=clean($_POST['shop_order_no']);
		$work_status=clean($_POST['work_status']);
		$confirm_status=clean($_POST['confirm_status']);
		$order_type=clean($_POST['order_type']);
		$Priority=clean($_POST['Priority']);
		$cust_item_no=clean($_POST['cust_item_no']);
		$apex_sales_part=clean($_POST['apex_sales_part']);
		$old_apex_aritcle=clean($_POST['old_apex_aritcle']);
		$last=clean($_POST['last']);
		$upper_leather_1=clean($_POST['upper_leather_1']);
		$upper_leather_2=clean($_POST['upper_leather_2']);
		$upper_leather_3=clean($_POST['upper_leather_3']);
		$upper_leather_4=clean($_POST['upper_leather_4']);
		$upper_leather_5=clean($_POST['upper_leather_5']);
		$lining=clean($_POST['lining']);
		$lining2=clean($_POST['lining2']);
		$socks=clean($_POST['socks']);
		$outsole_article=clean($_POST['outsole_article']);
		$pre_shop_order_ref=clean($_POST['pre_shop_order_ref']);
		$totalqty=clean($_POST['total']);
		$price=clean($_POST['price']);
		$currency=clean($_POST['currency']);
		$apex_code=clean($_POST['apex_code']);
		$remarks=clean($_POST['remarks']);
		$user_id= "Update by ".$_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d H:i:s');
		
		if (isset($_POST['update_status'])){
		$update_status=	clean($_POST['update_status']);
		}else{
		$update_status=0;
		}
		
		
		$order_status= clean($_POST['order_status']);
		
		$sql="UPDATE [tbl_order]
			SET
			    [cust_code]='$cust_code'
			   ,[cust_name]='$cust_name'
			   ,[cust_po_no]='$cust_po_no'
			   ,[po_ref_no]='$po_ref_no'
			   ,[order_receive_date]='$order_receive_date'
			   ,[cd_date]='$cd_date'
			   ,[cwd_date]='$cwd_date'
			   ,[shop_order_no]='$shop_order_no'
			   ,[work_status]='$work_status'
			   ,[confirm_status]='$confirm_status'
			   ,[order_type]='$order_type'
			   ,[Priority]='$Priority'
			   ,[cust_item_no]='$cust_item_no'
			   ,[apex_sales_part]='$apex_sales_part'
			   ,[old_apex_aritcle]='$old_apex_aritcle'
			   ,[last]='$last'
			   ,[upper_leather_1]='$upper_leather_1'
			   ,[upper_leather_2]='$upper_leather_2'
			   ,[upper_leather_3]='$upper_leather_3'
			   ,[upper_leather_4]='$upper_leather_4'
			   ,[upper_leather_5]='$upper_leather_5'
			   ,[lining]='$lining'
			   ,[lining2]='$lining2'
			   ,[socks]='$socks'
			   ,[outsole_article]='$outsole_article'
			   ,[pre_shop_order_ref]='$pre_shop_order_ref'
			   ,[totalqty]= $totalqty
			   ,[price]= $price
			    ,[currency]='$currency'
			   ,[apex_code]='$apex_code'
			   ,[remarks]='$remarks'
			   ,[user_id]='$user_id'
			   ,[entry_date]='$entry_date'
			   ,[update_status]=$update_status
			   ,[order_status]=$order_status
			WHERE [order_id]='$order_id'";
			 		
		odbc_exec($conn_db,$sql);
		
		/**
		* Size Update
		*
		**/
		
		$size_region= clean($_POST["size_region"]);
		
		$size31= clean($_POST["qty31"]);
		$size32= clean($_POST["qty32"]);
		$size33= clean($_POST["qty33"]);
		$size34= clean($_POST["qty34"]);
		$size35= clean($_POST["qty35"]);
		$size36= clean($_POST["qty36"]);
		$size37= clean($_POST["qty37"]);
		$size38= clean($_POST["qty38"]);
		$size39= clean($_POST["qty39"]);
		$size40= clean($_POST["qty40"]);
		$size41= clean($_POST["qty41"]);
		$size42= clean($_POST["qty42"]);
		$size43= clean($_POST["qty43"]);
		$size44= clean($_POST["qty44"]);
		$size45= clean($_POST["qty45"]);
		$size46= clean($_POST["qty46"]);
		$size47= clean($_POST["qty47"]);
		$size48= clean($_POST["qty48"]);
		
		
		
	 $query="UPDATE tbl_order_quantity SET 	price=$price, size31=$size31, size32=$size32, size33=$size33, size34=$size34, size35=$size35, size36=$size36, size37=$size37, size38=$size38, size39=$size39, size40=$size40, size41=$size41, size42=$size42, size43=$size43, size44=$size44, size45=$size45, size46=$size46, size47=$size47, size48=$size48, totalqty=$totalqty, size_region='$size_region' WHERE order_id=$order_id";
		
		odbc_exec($conn_db,$query);
		
			
	/**
	* 
	* @var Add / Remove Attach File START
	* 
	*/
	

		
	
	/**
	* 
	* @var Status Change for remove
	* 
	*/
	
	
		if(isset($_POST['checkbox']) && count(isset($_POST['checkbox'])) > 0) {  
		
		$valueArr = array();
		$values="";
		
				foreach($_POST['checkbox'] as $checkbox)  
				{  
				    $id=$checkbox;  
				    //echo $file_path= ReturnFieldValue("tbl_ref_file_path","sl=$id","file_path");
					$valueArr[]=$id;
				}  
				
				$values .= implode(',', $valueArr);
				$sql="UPDATE tbl_ref_file_path SET status=0 where order_id=$order_id and sl not in($values)";
				odbc_exec($conn_db,$sql);
				
			}
		
		
	
				
			if(isset($_FILES['Upload_File'])){
				
				for($i=0; $i<count($_FILES['Upload_File']['name']); $i++){
					$name=$_FILES['Upload_File']['name'][$i];
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File']['name'][$i]));
						$target_path = "uploads/";
						$target_path = $target_path .$order_id."_".$txt. "." . $ext[count($ext)-1]; 
							
						if(move_uploaded_file($_FILES['Upload_File']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
						           ,'$name'
						           ,'$target_path')";

						   odbc_exec($conn_db,$query);
						} 
					
					}
				}
			}
	
	
	/**
	* 
	* @var Add / Remove Attach File END
	* 
	*/
	
	
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' Update Successfully");	</script>';
			
		
		
		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
	} // update
	
} // function order_submit











function home(){
echo '
<div class="container-fluid" >
  <div class="row-fluid " align="center">
    
	 <div id="images" >
		<ul>
	
		<li>
		<img src="http://www.apexadelchi.com/apex_footwear/images/frontImages/news/page_thumb/slide.jpg" />
		</li>
		<li>
		<img src="http://www.apexadelchi.com/apex_footwear/images/frontImages/news/page_thumb/slide9.jpg" />
		</li>
		
		<li>
		<img src="http://www.apexadelchi.com/apex_footwear/images/frontImages/news/page_thumb/slide5.jpg" height="300px" />
		</li>
		
		</ul>
	 </div>
	</div>
  ';

}

/****


	
	<td align="right" >Confirm Wanted Delivery date</td>
				<td align="left"><input type="text" class="datepicker" id="cwd_date" name="cwd_date" readonly="readonly" required="required"/></td>
				<td align="right">Shop Order No</td>
				<td> <input type="text" class="" id="shop_order_no" name="shop_order_no" /></td>
			</tr>
			
			<tr>
				<td align="right" >Work Status</td>
				<td align="left"><select name="work_status" id="work_status" >
					<option value="Excel"> Excel </option>
					<option value="IFS"> IFS </option>
				</select></td>
				

**/

?>


 <script type="text/javascript">
		
            $(function()
            {


				$('#cd_date').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#cd_date')[0].focus();
					 $(this).datepicker("hide");
					 
				});

				
				$('#cd_date').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#cd_date' ).datepicker('hide');
				});	
				
				
				$('#cwd_date').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function(ev) {
					 $('#cwd_date')[0].focus();
					  $(this).datepicker("hide");
					 
				});  
				
					$('#cwd_date').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#cwd_date' ).datepicker('hide');
				});		
				
            
				$('#order_receive_date').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function(ev) {
					 $('#order_receive_date')[0].focus();
					  $(this).datepicker("hide");
				});  
            					
				
				$('#order_receive_date').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#order_receive_date' ).datepicker('hide');
				});	
				
				$('#date_from').datepicker({
                    format: 'yyyy-mm-dd'
                }).on('changeDate', function(ev) {
					 $('#date_from')[0].focus();
					  $(this).datepicker("hide");
					 
				});  
            			
					
				$('#cust').focus();
				
				$('#cust').change(function(){
						 var src = $(this).val();
 
						$("#cust_name").val(src);
						
						});
				$('#cust_name').change(function(){
						 var src = $(this).val();
						$("#cust").val(src);
				 
						});
						
				$('#apex_sales_part').change(function(){
					 var src = $(this).val();


						 $.ajax({                                      
							  url: 'ajax.php',                  //the script to call to get data          
							  type:'POST',
							 data:  { name:src, chk:"last" },          //you can insert url argumnets here to pass to api.php
															   //for example "id=5&parent=6"
							  dataType: 'json',                //data format      
							  success: function(data)          //on recieve of reply
							  {
								var x = data.old;           //get name
								var y = data.rtnlast;           //get name
								$("#old_apex_aritcle").val(x);
								$("#last").val(y);
							  } 
							  
							});	
							
				});
				
				
	// ajax for customer app			
				
				
				
				
				
$('select#animal').change(function() {
       var animal = $("select option:selected").attr('value');
       $.ajax({
        type: "POST",
        url: "ajax.php",
        data: { animal: animal,  }
    });
    });

			
				
				
				$('#order_type').change(function(){
					 var src = $(this).val();
						
						if($(this).val() =="REPEAT ARTICLE" || $(this).val() =="REPEAT WITH MODIFICATION"){
							
							$('#pre_shop_order_ref').attr('required', 'ture');
							
						  }else{
						  $('#pre_shop_order_ref').attr('required', 'false');
						  }
				});
				
				
			

			

				$('.qty').on('change', function() {
					var total = 0;
					
					$('.qty').each(function () {
					$myVal=0;
					var qty_id = $(this).attr('id');
					var qty_val= $('#'+qty_id).val();
					 if(qty_val=='')
					 $('#'+qty_id).val(0);
				
					myVal=parseInt($(this).val());
					myVal == '' ? 0 : myVal;
						//total += parseInt($(this).val());
						total += myVal;
					});
					
					$('#total').val(total);
					$('#Total_quantity').val(total);
				});
				
				
				
				$('#total').keypress(function(ev){
					if(ev.keyCode==9){
						$('#submit').focus();
					}
				});

		//packing assortmnet
		
				
				$('#eclose').hide();
				$('#update_status').on('change',function(){
					
					if (this.checked) {
						$('#eclose').fadeOut();
						 $('#eopen').fadeIn();
						}
						else {
						$('#eopen').fadeOut();		
						$('#eclose').fadeIn();
						}                   
					
				});
				
				var rowid=0;
				
					$('#cmd_add_row').on('click',function(){
		
		 var newrow='<tr id="row_add">	<td>		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="carton_qty[]" id="carton_qty" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td></td>	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<a id="2" onclick="myFunctionRemoveRow(this)" class="drop"><img src="./Apex Footwear Limited_files/b_drop.png"></a> </td></tr>';
		 
		 $("table#ass_tbl tr:last").after(newrow);
				
				rowid++;
		});

		
		$('.drop').on('click', function(){
			var id = $(this).attr('id');
			var r= confirm("Do you want to remove this row?");
			if(r==true){
			// var id = ele.id;
			 //id=id-1;
			 var row="#add_row"+id;
			 $(row).remove();
			 $('#ass_code').focus();
			 }
		
		});
		
		
		
		$('#ass_tbl').focusin(function() {
	//	$('#ass_tbl').on('change', function() {
	//	$('.qty_pa').on('change', function() {
					var total = 0;
					
					$('.qty_pa').each(function () {
					$myVal=0;
					var qty_id = $(this).attr('id');
					var qty_val= $('#'+qty_id).val();
					 if(qty_val=='')
					 $('#'+qty_id).val(0);
				
					myVal=parseInt($(this).val());
					myVal == '' ? 0 : myVal;
						//total += parseInt($(this).val());
						total += myVal;
					});
					
					$('#total_qty_pa').val(total);
				
					var tq=0;
					
					tq=	$('#Total_quantity').val();
					if(total>tq){
						alert ("Sorry entered Quantiy is Greater then Quantity");
						exit;
					}
				
				});
		
						$("#cmd_add_row").hide();
						$("#submit").hide();
						
			// add button show for packing Assortment
			
					var self = this;

						self.agencyId = -1;

						self.SwitchView = function(partialViewName, targetDiv) {
							//alert('Switching To ' + partialViewName)
							if(partialViewName=="PA")
							{
						
								$("#cmd_add_row").fadeIn("slow");
								$("#submit").fadeIn("slow");
								//$('#myform input:button').attr('disabled',true);
							
							}else{
								$("#cmd_add_row").fadeOut("slow");
								$("#submit").fadeOut("slow");
								//$('#myform input:button').attr('disabled',false);
							}
						};

						$("#tabs").tab();
						$("#tabs").on("show", function(e) {

							var target = "#partialContainer";
							var partialViewName = $(e.target).data("src");

							//self.SwitchView(partialViewName, target);

							$("#tabs").tab();
						});
						$("#tabs").on("click", function(e) {

							self.SwitchView($(e.target).data("src"), e.target);
						});



						$('#toolbar').on('click', '.action-button', function() {

							var iGrid = this;

							self.agencyId = $(iGrid).data('rowid');
							self.currTab = "Details";
							self.targeted = $('#tabs a[data-src="' + self.currTab + '"]')
							
							self.SwitchView(self.currTab, self.targeted);

							self.targeted.tab('show');

							return false;
						});


						$('#tabs a[data-src="Parameters"]').tab('show');
		// tab select show
		
		// when submit check required
		
		$("#submit").on('click',function(){
		
			
			$( "required" ).attr( "id", function( arr ) {
					return "div-id" + arr;
				  })
				  .each(function() {
					//$( "span", this ).html( "(id = '<b>" + this.id + "</b>')" );
					alert(this.id);
				});
		
		
		});
		
		// check required
		
	
		
        });
			
// attachment clear			
function remove_item(control_id, button_id){	

var control = $("#"+control_id);

	$("#"+button_id).on("click", function () {
		control.replaceWith( control = control.clone( true ) );
		order_submit.submit();
		$("#"+control_id).focus();
		
				//For IE
		$(control).replaceWith($("#myFile").clone(true));
		//For other browsers
		$(control).val(""); 
		
	});
};
// end attachment clear





			function checkSubmit(e)
			{
				if(e && e.keyCode == 13)
				{
				document.forms[0].submit();
				}
			}
	
	<!--
       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : event.keyCode;
          if (charCode != 46 && charCode > 31 
        &&(charCode < 48 || charCode > 57))
             return false;
			else
          return true;
       }
       //-->

	
function myFunctionRemoveRow(ele)
{
	var r= confirm("Do you want to remove this row?");
	if(r==true){
	 var id = ele.id;
	 //id=id-1;
	 var row="#add_row"+id;
	 $(row).remove();
	 $('#ass_code').focus();
	 }
}


	
	-->
	
	
	</script>
	
	