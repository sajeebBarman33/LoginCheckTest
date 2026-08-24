  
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

function order_form_a(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>
     
   
<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="order_form" id="order_form" autocomplete="off" onKeyPress="return disableEnterKey(event)" >	

<div class="sidebar">
	<ul>
		<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
		<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>		
		<button type="submit" id="submit" value="Save">
		<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
		</button>
		<li>
		<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
		</li>
	</ul>
</div>

<div class="main-area">	
	<div class="table-content">
		<div class="headerbar">
			<div style="padding:1px;">
				<h4>IM Order Entry Form</h4>
			</div>
		</div>		
		
		<input type="hidden" id="sql" name="sql" value="order_submit">
		<input type="hidden" name="action" value="Save">
		<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
		
		<div class="navbar-inner">
		<div style="customer" style="display:table-cell;vertical-align:middle;">
		
		<table id="customer_tbl"><tr><td> CUSTOMER CODE</td><td>
		 <SELECT class="input-medium" required="required" id="cust" name="cust_code"><option></option>			
			<?php 	
			include('admin/connection.php');
			$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') order by cust_code";			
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
		</SELECT></td>
		<td> NAME</td>
		<td>
		<SELECT type="text"  style="width:300px	;" required="required" id="cust_name" name="cust_name"><option></option>
		
		<?php
			
		include('admin/connection.php');
			
			$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
			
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
		</td><td>APEX CODE</td>
		<td>
				<SELECT type="text" class="input-small" required="required" id="apex_code" name="apex_code" readonly><option></option>
		
		<?php
			
		include('admin/connection.php');
		
		$sql="SELECT * FROM tbl_customer WHERE IM_responsable in('$user_id') Order by cust_name";
			
			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
				{exit("Error in SQL".$rs);}
				
					while (odbc_fetch_row($rs))
					{
						$sl=odbc_result($rs,"sl");
						$cust_code=odbc_result($rs,"cust_code");
						$cust_name=odbc_result($rs,"cust_name");					
						$apex_code=odbc_result($rs,"apex_code");					
						
						echo '<option value="'.$sl.'">'.mb_strtoupper($apex_code).'</option>';
					}
?>
			</select>
		</td>
		<td><input type="checkbox" name="update_status" id="update_status" value="1" checked></td>
		<td id="eclose">Edit Close</td><td id="eopen">Edit Open</td>
				<!--
				<button type="submit" id="submit" value="Save" onclick="clicked();"   onKeyPress="return disableEnterKey(event)" class="alert btn  confirm-toggle" >Save</button></td>
				-->
		<td>IM STATUS</td>
		<td>
			<input type="text" name="im_status"  value="PLANNED" readonly />
		</td>
		
		<div ></div>				

		</tr>
		</table>
</div>
</div>

<div>

    <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
        <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
        <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
        <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
        <li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li>
        <!--
		<li class="pull-right">
			<div style="clear:both">
			Season : 
				<select class="input-small" name="ord_season" id="ord_season">
					<option></option>
					<option value="SS">SS</option>
					<option value="AW">AW</option>
				</select>
				<select class="input-small" name="ord_season_year" id="ord_season_year">
					<?php 
					$i=date("y");
					for($i;$i<30;$i++){
						echo '<option value="'.$i.'">'.$i.'</option>';
					}
					?>
				</select>
			</div>
		</li>
		-->
		<li class="pull-right">
			<div style="clear:both">
			SEASON : 
				<select class="input-small" name="ord_season" required>
					<option></option>
					<option value="SS">SS</option>
					<option value="AW">AW</option>
				</select>
				<select class="input-small" name="ord_season_year" required>
					<option></option>
					<?php 
					$i=date("y")-1;
					$j=date("y")+2;
					for($i;$i<($j);$i++){
						echo '<option value="'.$i.'">'.$i.'</option>';
					}
					?>
				</select>
			</div>
		</li>
    </ul>
    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
        <div class="tab-pane active" id="BASIC">
		<div class="table-responsive">
        <table class="basic" name="basic" >		
			<tr>
				<td align="right" >SRF NO</td>
					<?php
						$sql="SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1";	
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
							 $type_ahead_data='';
								while (odbc_fetch_row($rs))
								{
									$srf_no=odbc_result($rs,"sample_order_no");					
									$type_ahead_data.="&quot;".$srf_no."&quot;,";
								}
							 $type_ahead_data=rtrim($type_ahead_data,",");
					?>
				<td>
				<input class="" id="srf_no" data-items="10" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder="" data-source="[<?php echo $type_ahead_data;?>]" type="text">

				</td>
				<td>SAMPLE APPROVAL STATUS</td>
				<td><input type="text" id="sample_approval" READONLY /></td>
				<td><input type="checkbox" name="material_from_srf" id="material_from_srf"> Get Material From SRF</td>
				<td><span id="sample_order_id_show" class="label label-warning"></span><span id="#msg"></span></td>
		
				</tr>
				<tr>
				<td>SAMPLE REMARKS</td>
				<td colspan="3"><input type="text" class="form-control" id="sample_remarks" READONLY /></td>
				<td align="right" >CUSTOMER PO DATE</td>
				<td align="left"><input type="text" class="datepicker" id="cust_po_date" required="required" name="cust_po_date" placeholder="yyyy-mm-dd" /></td>
				
				</tr>
				<tr>
				<td align="right" >CUSTOMER'S PO NO</td>
				<td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no" /></td>
				<td align="right">PO REF. NO</td>
				<td> <input type="text" class="" id="po_ref_no" name="po_ref_no" /></td>
				<td align="right" >ORDER RECEIVE DATE</td>
				<td align="left"><input type="text" class="datepicker" id="order_receive_date" required="required" name="order_receive_date" placeholder="yyyy-mm-dd" /></td>
				</tr>
				
				<tr>
				<td align="right">CUSTOMER <BR/>DELIVERY DATE</td>
				<td> <input type="text" class="datepicker" id="cd_date" name="cd_date" required="required" placeholder="yyyy-mm-dd" readonly /></td>
				<td align="right">CONFIRMATION STATUS</td>
				<td> <select name="confirm_status" id="confirm_status"  >
					<option value="PROTOCOL"> PROTOCOL </option>
					<option value="CONFIRMED"> CONFIRMED </option>
				</select></td>
				<td align="right" >ORDER TYPE</td>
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
					<option value="TOOLBOX">TOOLBOX</option>
				</select></td>
				<td align="right" >CUSTOMER ORDER ITEM NO</td>
				<td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no" /> </td>
				
			</tr>
			
			<tr>

				<td align="right">APEX SALES PART
				
			
				<td ><SELECT type="text" style="width:100%" required="required" id="apex_sales_part" name="apex_sales_part"><option></option>
		

					<?php
					
					include('admin/connection.php');

					$sql="SELECT * FROM tbl_article_last order by apex_sales_part";

					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
					{exit("Error in SQL".$rs);}

						while (odbc_fetch_row($rs))
						{
							$id=odbc_result($rs,"id");        
							$apex_sales_part=odbc_result($rs,"apex_sales_part");        
							$apex_sales_part=mb_strtoupper($apex_sales_part);						
						
						echo '<option value="'.$apex_sales_part.'">'.$apex_sales_part.'</option>';
						
						}
					
					?>
					</select>
			</td>
			
				
				
			<td align="right">OLD APEX ARTICLE</td>			
				<td><input type="text" id="old_apex_aritcle" name="old_apex_aritcle" readonly /></td>
				<td align="right">LAST</td>
			<td> <input type="text"  id="last" name="last" readonly required/></td>
				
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
				
				<td align="right" >OUTSOLE ARTICLE </td>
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
	
	</div>
	<!-- baSIC END -->
    
	<!-- Referance Attachment-->
	
	 <div class="tab-pane" id="refAttach">
	 	<div class="table-content">
		<table class="table">	
			<tr>
				<td align="right">PREV. SHOP ORDER REF.</td>
				<td> <input type="text" class="form-control" id="pre_shop_order_ref" name="pre_shop_order_ref" /></td>
				
				
			</tr>
		
			<tr id="rowid">
			
				
				<td align="right" >PURCHASE ORDER</td>
				
				<td align="right" > TECHNICAL SHEET</td>			
				
				<td align="right" >PACKING ASSORTMENT</td>
				
				<td align="right" >CUSTOMER INFO</td>
				
					<td align="right" >OTHERS</td>
				
			</tr>
			<tr>
				
				<td ><input type="file" name="Upload_File_OP[]" id="Upload_File_OP" class="input-large" />
				<a href="#"  id="clean_po" onclick="remove_item('Upload_File_OP','clean_po');" title="Double Click for Remove Browsing File">Remove</a></td>
				<td  ><input type="file" name="Upload_File_TS[]" id="Upload_File_TS" /><a href="#"  id="clean_ts" onclick="remove_item('Upload_File_TS','clean_ts');" title="Double Click for Remove Browsing File">Remove</a></td>
			
			<td ><input type="file" name="Upload_File_PA[]" id="Upload_File_PA" /><a href="#" id="clean_pa" onclick="remove_item('Upload_File_PA','clean_pa');" title="Double Click for Remove Browsing File">Remove</a></td>
		
		<td  ><input type="file" name="Upload_File_CI[]" id="Upload_File_CI" /><a href="#" id="clean_ci" onclick="remove_item('Upload_File_CI','clean_ci');" title="Double Click for Remove Browsing File">Remove</a></td>
			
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
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" id="size_region1" name="size_region" value="EUR" checked /> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" id="size_region2" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>

	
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
		
      <div class="alert alert-info"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Information </strong> Packing Assortment is in under construction. Please attach the assortment file on  <strong> REFERENCE ATTACH  </strong> tab.	</div>
	  
	  
		PO No. <input type="text" id="PO_No" name="PO_No" />
		Size wise Total Quantity <input type="text" id="Total_quantity" name="Total_quantity"  readonly />
	<!--		
	<h3 class="title"> Input Size wise Quantity</h3><a href="#" id="cmd_add_row">Add Row</a>
	-->
	<table align="center" id="ass_tbl">	
	

	<tbody>
	
	
	
	<tr style="vartical-align:center;" class="rowtitle" >
	
	
			<th class="input-small" align="center" style="background-color:#B3B3B3" >
				Assort<br />.code
			</th>
			<th class="input-small" align="center" style="background-color:#D5E7F8" >
				Pair/ Carton
			</th>

			
			<th align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
	
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			
			</th>
			
<th align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
				
			</th>
	<th align="center" style="background-color:#B3B3B3" >
				No. Of Carton
			</th>
		<th align="center" style="background-color:#D5E7F8" >
				Pair Qty
			</th>
							

			
	</tr>
	

	
	<tr id="row_add0">
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton0" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	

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
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty0" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty0" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	
	</tr>
	
	
	
	<tr id="row_add1">
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton1" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>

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
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty1" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty1" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	
	</tr>
	
	
	
	<tr id="row_add2">
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton2" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	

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
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty2" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty2" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	
	
	</tr>
	
	
	
	<tr id="row_add3">
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton3" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	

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
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty3" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty3" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	
	
	</tr>
	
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
    //jQuery(document).ready(function ($) {
   //     $('#tabs').tab();
  //  });
</script>    

	
	
	
	</form>
</div>

	
	<?php

}

function order_submit_a(){

include('admin/connection.php');

	 $user_id=$_SESSION['SESS_MEMBER_ID'];	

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

		$cust_po_date=mb_strtoupper(clean($_POST['cust_po_date']));
		$cust_po_no=mb_strtoupper(clean($_POST['cust_po_no']));
		$po_ref_no=mb_strtoupper(clean($_POST['po_ref_no']));
		$order_receive_date=clean($_POST['order_receive_date']);
		$cd_date=clean($_POST['cd_date']);
		
		
		// This will be entry in OM Form
		//$cwd_date=clean($_POST['cwd_date']);
		//$shop_order_no=mb_strtoupper(clean($_POST['shop_order_no']));
		//$work_status=clean($_POST['work_status']);
		
		
		$sample_order_no= clean($_POST['sample_order_no']);
		$PI_no= clean($_POST['PI_no']);
		
		$agent_responsible= clean($_POST['agent_responsible']);
		
		$confirm_status=clean($_POST['confirm_status']);
		
		$im_status=clean($_POST['im_status']);
		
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
		$apex_code=mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","apex_code"));
		$remarks=clean($_POST['remarks']);
		
		$ord_season=clean($_POST['ord_season']);
		$ord_season_year=clean($_POST['ord_season_year']);
		
		$user_id= $_SESSION["SESS_MEMBER_ID"];
		$entry_date= date('Y-m-d');
		$update_date=  date('Y-m-d H:i:s');

		if (isset($_POST['update_status'])){
		$update_status=	clean($_POST['update_status']);
		}else{
		$update_status=0;
		}
    
		
		$sql="INSERT INTO [tbl_order]
			   ([order_id]
			   ,[cust_code]
			   ,[cust_name]
			   ,[cust_po_date]
			   ,[cust_po_no]
			   ,[po_ref_no]
			   ,[order_receive_date]
			   ,[cd_date]
			  ,[sample_order_no]
			   ,[PI_no]
			   ,[agent_responsible]
			   ,[confirm_status]
			   ,[im_status]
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
			   ,[ord_season]
			   ,[ord_season_year]
			   ,[user_id]
			   ,[entry_date]
			   ,[update_date]
			   ,[update_status])
		 VALUES
			   ('$order_id'
			   ,'$cust_code'
			   ,'$cust_name'
			   ,'$cust_po_date'
			   ,'$cust_po_no'
			   ,'$po_ref_no'
			   ,'$order_receive_date'
			   ,'$cd_date'
			   ,'$sample_order_no'
			   ,'$PI_no'
			   ,'$agent_responsible'
			   ,'$confirm_status'
			   ,'$im_status'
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
			   ,'$ord_season'
			   , $ord_season_year
			   ,'$user_id'
			   ,'$entry_date'
			   ,'$update_date'
			   , $update_status)";
			
		odbc_exec($conn_db,$sql);
		

		/* Start insert into tbl_order_history */
		
		
		
		$sql="INSERT INTO [tbl_order_history] ([order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_date]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[pd_date]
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
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[sample_order_no]
			  ,[ord_season]
			  ,[ord_season_year])
	SELECT [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_date]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[pd_date]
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
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[sample_order_no]
			  ,[ord_season]
			  ,[ord_season_year]
		FROM tbl_order WHERE order_id=$order_id ";
			
		odbc_exec($conn_db,$sql);
		
		/* End insert into tbl_order_history */

		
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
		
		
		/*File Upload Start*/
		
/*File Upload Start */
		
				// start Purchase ORDER
			if(isset($_FILES['Upload_File_OP'])){
				for($i=0; $i<count($_FILES['Upload_File_OP']['name']); $i++){
					$name=$_FILES['Upload_File_OP']['name'][$i];
					echo $name;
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
								   ,'PO'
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
								   ,'PA'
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
								   ,'CI'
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
				
				// start Purchase ORDER
			
			
			
			
		/*** Packing Assortment table data update *****/
		
		
		//print_r ($_POST); 
		
		foreach($_POST['ass_code'] as $i=>$ass_code)
		{
			//echo $i;
			
			$ass_code= clean($ass_code);
			$pair_per_carton= clean($_POST["pair_per_carton"][$i]);
			$carton_qty= clean($_POST["carton_qty"][$i]);
			$pair_qty= clean($_POST["pair_qty"][$i]);
			
			$qty_pa31= clean($_POST["qty_pa31"][$i]);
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
			
			
		if($ass_code!='0'){
				$query="INSERT INTO tbl_packing_assortment (order_id, ass_code, pair_per_carton, carton_qty, pair_qty, qty_pa31, qty_pa32, qty_pa33, qty_pa34, qty_pa35, qty_pa36, qty_pa37, qty_pa38, qty_pa39, qty_pa40, qty_pa41, qty_pa42, qty_pa43, qty_pa44, qty_pa45, qty_pa46, qty_pa47, qty_pa48) VALUES($order_id, '$ass_code', $pair_per_carton,  $carton_qty, $pair_qty, $qty_pa31, $qty_pa32, $qty_pa33, $qty_pa34, $qty_pa35, $qty_pa36, $qty_pa37, $qty_pa38, $qty_pa39, $qty_pa40, $qty_pa41, $qty_pa42, $qty_pa43, $qty_pa44, $qty_pa45, $qty_pa46, $qty_pa47, $qty_pa48)";
				
				odbc_exec($conn_db,$query);

			}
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


function order_search_form_a(){

	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		
		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>Order Search Form</h4>
			</div>
		</div>		
		
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span3">
				<div class="widget">
					<div class="widget-title">
						<h5>Search</h5>
					</div>
			
					<div class="padded">					
					<table>
						<tr>
							<td> Search From </td>
							<td>
							<select name="field_name" id="field_name" class="input-medium">
								<option value="order_id"> Order ID </option>
								<option value="cust_code"> Customer Code </option>
								<option value="cust_name"> Customer </option>
								<option value="apex_sales_part">Apex Sales Part </option>
								<option value="last">Last </option>
								<option value="cust_po_no">Customer PO No </option>
							</select>	
							</td>
						</tr>
						<tr>
							<td> Like </td>
							<td> <input type="text" required="required" id="search" class="input-medium" name="search" /> </td>
						</tr>
					</table>
		

				
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span9" id="result_order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Search Result/s</h5>
					</div>
			
					<div class="padded">
						<div id="search_result" class="search_result">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
	</div>
</div>

<?php


}
function search_for_update_order_a(){
?>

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
			<h4> SEARCH FOR UPDATE </h4>
		</div>
	
		</div>		


  <?php
	
include('admin/connection.php');
$user_id= $_SESSION['SESS_MEMBER_ID'];

		if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
			$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE [update_status]=1 AND [order_status]=1 ";
		}else{
			$sql="SELECT *  FROM [tbl_order] a LEFT JOIN tbl_customer b ON a.cust_code=b.cust_code  WHERE [update_status]=1 AND [order_status]=1 and b.im_responsable='$user_id' ";
	}
	$rs=odbc_exec($conn_db,$sql);
	if(!$rs)
		{exit("Error in SQL".$rs);}
	
		$count= odbc_num_rows($rs);
		echo '<div class="headerbar"><h5> Total '.$count. ' record/s found.</h5></div>';
		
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
		echo "<td>";
		echo "abid";
		if(SeekRecord("tbl_om_data","order_id=$order_id AND  technical_sheet_status='Delivered to Floor' ")==false){
		
		echo "<form method='POST' action='home.php' name='cust_edit'><input type='hidden' name='sql' value='serch_order'>
		<input type='hidden' name='action' value='Update'><input type='hidden' name='order_id' value='".$order_id."'><button type='submit' name='submit' value='Edit'>Edit</button></form>";
		
		}
		echo "</td><tr>";
		}
		
		echo "</table>";

?>		

        </div>
     
	</div>
</div>

</div>
<!--</div>-->




<?php		
}


function order_update_form_a(){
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
		
		$cust_po_date=date('Y-m-d', strtotime(odbc_result($rs,"cust_po_date")));
		if($cust_po_date=='1970-01-01'){
			$cust_po_date='';
		}
		
		
		$cust_po_no=odbc_result($rs,"cust_po_no");
		$po_ref_no=odbc_result($rs,"po_ref_no");
		$order_receive_date=odbc_result($rs,"order_receive_date");
		$cd_date=odbc_result($rs,"cd_date");
		

		$sample_order_no=odbc_result($rs,"sample_order_no");
		
		$pd_date=date('Y-m-d', strtotime(odbc_result($rs,"pd_date")));
		if($pd_date=='1970-01-01'){
			$pd_date='';
		}
		
		$cwd_date=odbc_result($rs,"cwd_date");
		$shop_order_no=odbc_result($rs,"shop_order_no");
		$work_status=odbc_result($rs,"work_status");
		$confirm_status=odbc_result($rs,"confirm_status");
		$im_status=odbc_result($rs,"im_status");
		if($im_status=="")
		{
		$im_status="PLANNED";
		}
		
		$PI_no=odbc_result($rs,"PI_no");
		$agent_responsible=odbc_result($rs,"agent_responsible");
		
		$order_type=odbc_result($rs,"order_type");
		$Priority= mb_strtoupper(odbc_result($rs,"Priority"));
		if(!$Priority){
		$Priority='NORMAL';
		}
		$cust_item_no=odbc_result($rs,"cust_item_no");
		$apex_sales_part=trim(odbc_result($rs,"apex_sales_part"));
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
		
		$rd_date=date('Y-m-d', strtotime(odbc_result($rs,"rd_date")));
		$rd_sys_update=odbc_result($rs,"rd_sys_update");
		
		$ord_season=odbc_result($rs,"ord_season");
		$ord_season_year=odbc_result($rs,"ord_season_year");

	}

	?>
	
	
	
	
<div class="sidebar">


<form method="POST" action="home.php"  class="form-horizontal" role="form" name="order_edit_form" id="order_edit_form" enctype="multipart/form-data" autocomplete="off">


			<ul>
				
				<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
				<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
				<button type="submit" id="submit" value="Save" onclick="clicked();"  onKeyPress="return disableEnterKey(event)" >
					<li><a  id="save"><img alt="" src="images/save.png" title="Save"></a></li>
				</button>
				
				<!--
				</button>
				<li id="cmd_add_row"><a href="#" ><img alt="" src="images/add.png" title="add"></a></li>
				-->
				<li>
				<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
				</li>
			</ul>

		</div>

<div class="main-area">

			
		<div class="table-content">
	



		<div class="headerbar">
		<div style="padding:1px;">
	<h4>Editing Oreder ID : <?php echo $order_id; ?> </h4> 
	<input type="hidden" name="order_id" value="<?php echo $order_id; ?>" />
	
	</div>
	
		</div>		

			<input type="hidden" id="sql" name="sql" value="order_update">
				<input type="hidden" name="action" value="Update">
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		
	
		<div class="navbar-inner">
		<div style="customer" style="display:table-cell;vertical-align:middle;">
		
		<table id="customer_tbl">

		
		<tr>
		
		<td><span class="label label-primary"> CUSTOMER CODE</td>
		<td><input type="text" class="input-medium" required="required" id="cust" name="cust_code" readonly value="<?php echo $cust_code; ?>" /></td>
		<td><span class="label label-primary"> NAME</td>
		<td><input type="text" class="form-control" required="required" id="cust_name" name="cust_name" value="<?php echo $cust_name; ?>" readonly /></td>
		<td><span class="label label-primary">APEX CODE</td>
		<td><input type="text"  class="input-small" required="required" id="apex_code" name="apex_code" value="<?php echo $apex_code; ?>" readonly></td>
		
		<td><span class="label label-primary"> Status: </td>
		<td>
		<select class="input-small" name="order_status" id="order_status" >
			<option value="1" <?php if($order_status==1) echo "selected"; ?> > Active </option>
			<option value="0" <?php if($order_status==0) echo "selected"; ?> > Cancel </option>
		</select>		
		</td>
			
		<td><input type="checkbox" name="update_status" id="update_status" value="1" checked></td>
		<td id="eclose"><span class="label label-primary">Edit Close</td><td id="eopen"><span class="label label-primary">Edit Open</td>
		
		<td><span class="label label-primary">IM STATUS</td>
		<td><input type="text" name="im_status" class="form-control" id="im_status" value="<?php  echo $im_status;?>" readonly></td>
		</tr>
		</table>
</div>
</div>

	
<!--
<div id="content">
-->
<div class="container-fluid">

    <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
        <li class="active"><a href="#BASIC" data-src="BASIC" data-toggle="tab">BASIC</a></li>
        <li ><a href="#refAttach" data-src="refAttach" data-toggle="tab">REFERANCE ATTACH</a></li>
        <li><a href="#AssQty" data-src="AssQty" data-toggle="tab">SIZE WISE QUANTITY</a></li>
		<li id="pa"><a href="#PA" data-src="PA" data-toggle="tab">PACKING ASSORTMENT</a></li>
		<?php if(SeekRecord("tbl_om_data","order_id=$order_id")==true){?>
        <li ><a href="#OM" data-src="OM" data-toggle="tab">OM Data</a></li>
        <?php 
		} 
		
		if($im_status=='PLANNED'){
		?>
		<li class="pull-right">
			<div style="clear:both">
			Season : 
				<select class="input-small" name="ord_season">
					<option value="SS" <?php if($ord_season=='SS') echo "SELECTED"; ?>>SS</option>
					<option value="AW" <?php if($ord_season=='AW') echo "SELECTED"; ?>>AW</option>
				</select>
				<select class="input-small" name="ord_season_year" >
					<?php for($i=14;$i<30;$i++){
						echo '<option value="'.$i.'" '.($i==$ord_season_year ? "SELECTED": "").'>'.$i.'</option>';
					}?>
				</select>
			</div>
		</li>
		<?php 
		}else{
		?>
		<li class="pull-right">
			<input type="hidden" name="ord_season" value="<?php echo $ord_season;?>" />
			<input type="hidden" name="ord_season_year" value="<?php echo $ord_season_year;?>" />
			<h4 class="alert alert-info" >Season : <?php echo $ord_season.$ord_season_year;?></h4>
		</li>
		
		<?php 
		}
		?>
    </ul>
    <div id="my-tab-content" class="tab-content" style="padding-left:10px; height:auto;">
        <div class="tab-pane active" id="BASIC">
				<div class="row-fluid">
					<div class="span12">
						<table class="basic" name="basic" >
								
						<tr>
						<td align="right" >SRF NO</td>
							<?php
								$sql="SELECT distinct[sample_order_no] FROM tbl_sample_order where valid=1";	
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									 $type_ahead_data='';
									while (odbc_fetch_row($rs))
									{
										$srf_no=odbc_result($rs,"sample_order_no");					
										$type_ahead_data.="&quot;".$srf_no."&quot;,";
									}
								$type_ahead_data=rtrim($type_ahead_data,",");	
							?>
						<td>
						<input value="<?php echo $sample_order_no; ?>" id="srf_no" data-items="10" data-provide="typeahead" autocomplete="off" name="sample_order_no" placeholder="" data-source="[<?php echo $type_ahead_data;?>]" type="text">
						</td>
						<td>SAMPLE APPROVAL STATUS</td>
						<?php
						$approval='';
								$sampe_remarks='';
							if($sample_order_no!=''){
								 $approval=ReturnFieldValue("tbl_sample_order","sample_order_no='$sample_order_no'","approval"); 
								$sampe_remarks= " (1). ".ReturnFieldValue("tbl_sample_order","sample_order_no='$sample_order_no'","remarks"); 
								$sampe_remarks.=" (2). ".ReturnFieldValue("tbl_sample_order","sample_order_no='$sample_order_no'","remarks2"); 
								$sampe_remarks.=" (3). ".ReturnFieldValue("tbl_sample_order","sample_order_no='$sample_order_no'","remarks3");  
							}else{
								$approval='';
								$sampe_remarks='';
							}	
						?>
							
						<td><input type="text" id="sample_approval" READONLY value="<?php echo $approval;?>" /></td>
						
						
						</tr>
						<tr>
						<td>SAMPLE REMARKS</td>
						<td colspan="3"><input type="text" class="form-control" id="sample_remarks" value="<?php echo $sampe_remarks;?>" READONLY /></td>
						
						<td align="right" ><span class="label label-primary">CUSTOMER PO DATE</td>
								<td align="left">
								<input type="text" class="datepicker" value="<?php echo $cust_po_date; ?>" <?php if($im_status=='PLANNED') echo 'id="cust_po_date" required="required"'; ?> name="cust_po_date" placeholder="yyyy-mm-dd" readonly /></td>
				
						</tr>
						
						<tr>
								<td align="right" ><span class="label label-primary">CUSTOMER'S PO NO</td>
								<td align="left"><input type="text" class="" id="cust_po_no" name="cust_po_no" value="<?php echo $cust_po_no; ?>" /></td>
								<td align="right"><span class="label label-primary">PO REF. NO</td>
								<td> <input type="text" class="" id="po_ref_no" name="po_ref_no" value="<?php echo $po_ref_no; ?>"/></td>
								<td align="right" ><span class="label label-primary">ORDER RECEIVE DATE</td>
								<td align="left"><input type="text" class="datepicker" id="order_receive_date" required="required" name="order_receive_date" readonly  value="<?php echo date('Y-m-d', strtotime($order_receive_date)); ?>"  /></td>
								</tr>
								
								<tr>

								<td align="right"><span class="label label-primary">CUSTOMER <BR/>DELIVERY DATE</td>
								<td> <input type="text" class="datepicker" id="cd_date" name="cd_date" style="background-color:<?php if( date('Y-m-d', strtotime($cd_date))=="1970-01-01"){echo "#FFD708";} ?>"  required="required"  value="<?php echo date('Y-m-d', strtotime($cd_date)); ?>" /></td>
								<td align="right"><span class="label label-primary">CONFIRMATION STATUS</td>
								<td> <select name="confirm_status" id="confirm_status"  >
									<option  value="<?php echo $confirm_status; ?>" > <?php echo $confirm_status; ?></option>
									<option value="PROTOCOL"> PROTOCOL </option>
									<option value="CONFIRMED"> CONFIRMED </option>
								</select></td>
								<td align="right" ><span class="label label-primary">ORDER TYPE</td>
								<td align="left"><select name="order_type" id="order_type" >
									<option  value="<?php echo $order_type; ?>" > <?php echo $order_type; ?></option>
									<option value="NEW"> NEW </option>
									<option value="REPEAT"> REPEAT </option>
									<option value="REPEAT ARTICLE"> REPEAT ARTICLE </option>
									<option value="REPEAT WITH MODIFICATION"> REPEAT WITH MODIFICATION </option>
								</select></td>
							</tr>
							
							<tr>
										
							<td align="right"><span class="label label-primary">PRIORITY</td>
								<td> <select name="Priority" id="Priority" >
									<option  value="<?php echo $Priority; ?>" > <?php echo $Priority; ?> </option>
									<option value="NORMAL"> NORMAL </option>
									<option value="PUBLICITY"> PUBLICITY </option>
									<option value="TOOLBOX">TOOLBOX</option>
								</select></td>
								<td align="right" ><span class="label label-primary">CUSTOMER ORDER ITEM NO</td>
								<td align="left"><input type="text" class="" id="cust_item_no" name="cust_item_no"  value="<?php echo $cust_item_no; ?>"  /> </td>
								
								<td align="right" ><span class="label label-primary">REVISED DELIVERY DATE</td>
								<td> <input type="text" class="" id="rd_date" name="rd_date"  value="<?php  if($rd_date=='1970-01-01'){echo "";} else { echo $rd_date;} ?>" readonly />
								<?php if($rd_date !='1970-01-01'){
									echo '<span class="label">Updated at '.$rd_sys_update .'</span>';
								}; ?>
								</td>
	
							</tr>
							
							<tr>

							<td align="right"><span class="label label-primary">APEX SALES PART</td>
										
								<td><SELECT type="text" style="width:100%" required="required" id="apex_sales_part" name="apex_sales_part">
								<!--option value="<?php echo $apex_sales_part; ?>"><?php echo $apex_sales_part; ?>
								</option-->

									<?php
									
									include('admin/connection.php');

									$sql="SELECT * FROM tbl_article_last order by apex_sales_part";

									$rs=odbc_exec($conn_db,$sql);
									if(!$rs)
									{exit("Error in SQL".$rs);}

										while (odbc_fetch_row($rs))
										{
											$id=odbc_result($rs,"id");        
											$apex_sales_part1=odbc_result($rs,"apex_sales_part");        
											$apex_sales_part1=trim(mb_strtoupper($apex_sales_part1));						
										
										echo '<option value="'.$apex_sales_part1.'" '.($apex_sales_part1==$apex_sales_part? "selected":"").' >'.$apex_sales_part1.'</option>';
										
										}
									
									?>
									</select>
									
							</td>
							
								
							<td align="right"><span class="label label-primary">OLD APEX ARTICLE</td>
							<td><input type="text" id="old_apex_aritcle" name="old_apex_aritcle" readonly  value="<?php echo $old_apex_aritcle; ?>" readonly /></td>
							<td align="right"><span class="label label-primary">LAST</td>
							<td> <input type="text"  id="last" name="last" readonly  value="<?php echo $last; ?>"  /></td>
							</tr>
						
							<tr>
								<td align="right" ><span class="label label-primary">UPPER LEATHER 1</td>
								<td align="left"><input type="text" class="" id="upper_leather_1" name="upper_leather_1"  value="<?php echo $upper_leather_1; ?>" /> </td>
								<td align="right"><span class="label label-primary">UPPER LEATHER 2</td>
								<td> <input type="text" class="" id="upper_leather_2" name="upper_leather_2"  value="<?php echo $upper_leather_2; ?>"  /></td>
								<td align="right" ><span class="label label-primary">UPPER LEATHER 3</td>
								<td align="left"><input type="text" class="" id="upper_leather_3" name="upper_leather_3"  value="<?php echo $upper_leather_3; ?>"  /> </td>
							</tr>
							
							<tr>
										
								<td align="right"><span class="label label-primary">UPPER LEATHER 4</td>
								<td> <input type="text" class="" id="upper_leather_4" name="upper_leather_4"  value="<?php echo $upper_leather_4; ?>"  /></td>
								<td align="right" ><span class="label label-primary">UPPER LEATHER 5</td>
								<td align="left"><input type="text" class="" id="upper_leather_5" name="upper_leather_5"  value="<?php echo $upper_leather_5; ?>"  /> </td>
								<td align="right"><span class="label label-primary">SOCKS</td>
								<td> <input type="text" class="" id="socks" name="socks"  value="<?php echo $socks; ?>"  /></td>
							</tr>
							
							
							<tr>
								<td align="right" ><span class="label label-primary">LINING 1</td>
								<td align="left"><input type="text" class="" id="lining" name="lining"  value="<?php echo $lining; ?>"  /> </td>
								<td align="right" ><span class="label label-primary">LINING 2</td>
								<td align="left"><input type="text" class="" id="lining2" name="lining2"  value="<?php echo $lining2; ?>"  /> </td>
								
								<td align="right" ><span class="label label-primary">OUTSOLE ARTICLE </td>
								<td align="left"><input type="text" class="" id="outsole_article" name="outsole_article"  value="<?php echo $outsole_article; ?>"  />  </td>
							</tr>
							
							<tr>
								<td align="right"><span class="label label-primary">PI No.</td>
								<td> <input type="text" class="" id="PI_no" name="PI_no"  value="<?php echo $PI_no; ?>"  /></td>
								<td align="right"><span class="label label-primary">AGENT RESPONSIBLE</td>
								<td> <input type="text" class="" id="agent_responsible" name="agent_responsible"  value="<?php echo $agent_responsible; ?>" /></td>
								<td align="right"><span class="label label-primary">Planned Delivery Date</td>
								<td> <input type="text" class="" id="pd_date" name="pd_date"  value="<?php echo $pd_date; ?>" readonly /></td>
							</tr>
						
						
						
							<tr>
								<td align="right" ><span class="label label-primary">CURRENCY</td>
								<td align="left">
								<select name="currency" id="currency" class="input-currency">
								<option  value="<?php echo $currency; ?>" ><?php echo $currency; ?> </option>
									<option value="EURO"> EURO </option>
									<option value="USD"> USD </option>
								</select></td>
								<td align="right"><span class="label label-primary">PRICE</td>
								<td> <input type="text" class="" id="price" onkeypress="return isNumberKey(event)"  name="price"  value="<?php echo round($price,2); ?>" /></td>
								<td align="right"><span class="label label-primary">REMARKS</td>
								<td> <input type="text" class="" id="remarks" name="remarks"  value="<?php echo $remarks; ?>" /></td>
							</tr>
							
							<tr class="bordered">
								
							</tr>
							
							</tbody>
						</tr>

						</table>
					</div> <!-- span12 END -->	
				</div> <!-- row-fluid END -->	
			
	
	</div>
	<!-- baSIC END -->
    
	<!-- Referance Attachment-->
	
	 <div class="tab-pane" id="refAttach">
	 	<div class="table-content">
		<table class="table" width=80%>	
			<tr>
				<td align="right">PREV. SHOP ORDER REF.</td>
				<td> <input type="text" class="" id="pre_shop_order_ref" name="pre_shop_order_ref"  value="<?php echo $pre_shop_order_ref; ?>"  /></td>
			</tr>
		
			<tr id="rowid">
				<td align="right" >PURCHASE ORDER</td>
				<td align="right" > TECHNICAL SHEET</td>
				<td align="right" >PACKING ASSORTMENT</td>
				<td align="right" >CUSTOMER INFO</td>
				<td align="right" >OTHERS</td>
			</tr>
			<tr>
			<td>
			<table width=90%>
				<tbody>
				<tr>
				<td ><input type="file" name="Upload_File_OP[]" id="Upload_File_OP" class="input-large" />
				<a href="#"  id="clean_po" onclick="remove_item('Upload_File_OP','clean_po');" title="Double Click for Remove Browsing File">Remove</a></td>
				</tr>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='PO' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><input name="checkbox[]" type="checkbox" value="'.$sl.'" checked><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>
				
				</table>
				</td>
				<td>
				<table>
				
				
				<tbody>
				<tr>
				<td><input type="file" name="Upload_File_TS[]" id="Upload_File_TS" /><a href="#"  id="clean_ts" onclick="remove_item('Upload_File_TS','clean_ts');" title="Double Click for Remove Browsing File">Remove</a></td>
				</tr>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='TS' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><input name="checkbox[]" type="checkbox" value="'.$sl.'" checked><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>
				</table>
				</td>
				<td>
				<table>
				
				<tbody>
				<tr>
				<td ><input type="file" name="Upload_File_PA[]" id="Upload_File_PA" /><a href="#" id="clean_pa" onclick="remove_item('Upload_File_PA','clean_pa');" title="Double Click for Remove Browsing File">Remove</a></td>
				</tr>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='PA' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><input name="checkbox[]" type="checkbox" value="'.$sl.'" checked><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>
				
				</table>
				</td>
				<td>
				<table>
				


				<tbody>
				<tr>
				<td  ><input type="file" name="Upload_File_CI[]" id="Upload_File_CI" /><a href="#" id="clean_ci" onclick="remove_item('Upload_File_CI','clean_ci');" title="Double Click for Remove Browsing File">Remove</a></td>
				</tr>
				<tr>
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='CI' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><input name="checkbox[]" type="checkbox" value="'.$sl.'" checked><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
								
							}
					?>
				</tr>
				</tbody>

				</table>
				</td>
				<td>
				<table>
				
				
			
				<tbody>
				<tr>
				<td ><input type="file" name="Upload_File_other[]" id="Upload_File_other" /><a href="#" id="clean_other" onclick="remove_item('Upload_File_other','clean_other');" title="Double Click for Remove Browsing File">Remove</a></td>
				</tr>
				
				<?PHP
				$sql="SELECT [sl]
					  ,[order_id]
					  ,[field_name]
				      ,[file_name]
				      ,[file_path]
				  FROM [tbl_ref_file_path] where [order_id]=$order_id and field_name='others' and status=1";
					
					$rs=odbc_exec($conn_db,$sql);
					if(!$rs)
						{exit("Error in SQL".$rs);}
							$count=odbc_num_rows($rs);
							if($count>0){
							$i=1;
								while (odbc_fetch_row($rs))
								{
								  
									$sl=odbc_result($rs,"sl");        
									$field_name=odbc_result($rs,"field_name");        
									$file_name=odbc_result($rs,"file_name");        
									$file_name=mb_strtoupper($file_name);
									$file_path=odbc_result($rs,"file_path");        
									echo '<tr><td><input name="checkbox[]" type="checkbox" value="'.$sl.'" checked><a target = "_blank" href="'.$file_path.'">';
									echo "  ".$i.". ".$file_name;
									echo "</td></tr>";
								$i++;
								}
							}
					?>
				</tr>
				</tbody>	
				
				</table>
				</td>
				
				
			</tr>
		</table>	
	 
	 </div>
	 </div>

	
	<!-- end ref attachment-->
	
<!-- SIZE WISE QTY-->		
        <div class="tab-pane" id="AssQty"  >
	
	<?php
	
	$sql="SELECT * FROM tbl_order_quantity WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
		$size_region= 'EUR';
		
		$qty31= 0;
		$qty32= 0;
		$qty33= 0;
		$qty34= 0;
		$qty35= 0;
		$qty36= 0;
		$qty37= 0;
		$qty38= 0;
		$qty39= 0;
		$qty40= 0;
		$qty41= 0;
		$qty42= 0;
		$qty43= 0;
		$qty44= 0;
		$qty45= 0;
		$qty46= 0;
		$qty47= 0;
		$qty48= 0;
	
	while (odbc_fetch_row($rs)){
	
		$size_region= clean(odbc_result($rs,"size_region"));
		
		$qty31= clean(odbc_result($rs,"size31"));
		$qty32= clean(odbc_result($rs,"size32"));
		$qty33= clean(odbc_result($rs,"size33"));
		$qty34= clean(odbc_result($rs,"size34"));
		$qty35= clean(odbc_result($rs,"size35"));
		$qty36= clean(odbc_result($rs,"size36"));
		$qty37= clean(odbc_result($rs,"size37"));
		$qty38= clean(odbc_result($rs,"size38"));
		$qty39= clean(odbc_result($rs,"size39"));
		$qty40= clean(odbc_result($rs,"size40"));
		$qty41= clean(odbc_result($rs,"size41"));
		$qty42= clean(odbc_result($rs,"size42"));
		$qty43= clean(odbc_result($rs,"size43"));
		$qty44= clean(odbc_result($rs,"size44"));
		$qty45= clean(odbc_result($rs,"size45"));
		$qty46= clean(odbc_result($rs,"size46"));
		$qty47= clean(odbc_result($rs,"size47"));
		$qty48= clean(odbc_result($rs,"size48"));
		
	}

	?>
	
	
	<h3 class="title"> Input Size wise Quantity</h3>
	
	<table align="center" class="Assqty" border=1 >	
	
		<tr>	<td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" <?php 
                if ($size_region == "EUR") { echo " checked"; } 
                ?> value="EUR"/> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region"
	<?php 
                if ($size_region == "US") { echo " checked"; } 
    ?> value="US"/> US</label> <label> Quantity</label> </b>
		</td>
	<!--
	<tr ><td align="center"><b><label style="background-color:#B3B3B3"><input type="radio" name="size_region" value="EUR" checked /> EUR</label>
	<label style="background-color:#D5E7F8"><input type="radio" name="size_region" value="US"/> US</label> <label><input  style="width:60px" type="text" value="Quantity" disabled></label> </b></td>
	-->
	
			<td align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				<input required="required" type=text name="qty31" id="qty_31" class="qty"  value="<?php echo $qty31; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			<input required="required" type=text name="qty32" id="qty_32" class="qty"  value="<?php echo $qty32; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
			<td align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
			<input required="required" type=text name="qty33" id="qty_33" class="qty"  value="<?php echo $qty33; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			<input required="required" type=text name="qty34" id="qty_34" class="qty"  value="<?php echo $qty34; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			<input required="required" type=text name="qty35" id="qty_35" class="qty"  value="<?php echo $qty35; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			<input required="required" type=text name="qty36" id="qty_36" class="qty"  value="<?php echo $qty36; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			<input required="required" type=text name="qty37" id="qty_37" class="qty"  value="<?php echo $qty37; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			<input required="required" type=text name="qty38" id="qty_38" class="qty"  value="<?php echo $qty38; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
						
			<input required="required" type=text name="qty39" id="qty_39" class="qty"  value="<?php echo $qty39; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			<input required="required" type=text name="qty40" id="qty_40" class="qty"  value="<?php echo $qty40; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
			
<td align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			<input required="required" type=text name="qty41" id="qty_41" class="qty"  value="<?php echo $qty41; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			<input required="required" type=text name="qty42" id="qty_42" class="qty"  value="<?php echo $qty42; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			<input required="required" type=text name="qty43" id="qty_43" class="qty"  value="<?php echo $qty43; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			<input required="required" type=text name="qty44" id="qty_44" class="qty"  value="<?php echo $qty44; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			<input required="required" type=text name="qty45" id="qty_45" class="qty"  value="<?php echo $qty45; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			<input required="required" type=text name="qty46" id="qty_46" class="qty"  value="<?php echo $qty46; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			<input required="required" type=text name="qty47" id="qty_47" class="qty"  value="<?php echo $qty47; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
<td align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
						
			<input required="required" type=text name="qty48" id="qty_48" class="qty"  value="<?php echo $qty48; ?>"  onkeypress="return isNumberKey(event)"/>
			</td>
				
	</tr></table>
	
	<div id="nav_sum" class="row-fluid">
	<div class="span8"> <p></p> </div>
	<div class="span2" style="text-align:right;" ><strong><h4> Total Quantity</h4></strong> </div>
	<div class="span2"> <input class="input-small" type="text" id="total" name="total"  value="<?php echo $totalqty; ?>"  readonly="readonly" /> </div> 
	<div class="span2"> <p></p> </div>
	</div>


<!-- SIZE WISE QTY-->

		
    </div>
        <div class="tab-pane" id="PA">
    <div class="alert alert-worning"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong>Information </strong> Packing Assortment is in under construction. Please attach the assortment file on  <strong> REFERENCE ATTACH  </strong> tab.	</div>
	
	
		PO No. <input type="text" id="PO_No" name="PO_No" />
		Total Quantity <input type="text" id="Total_quantity" name="Total_quantity"  value="<?php echo $totalqty; ?>" disabled />
	<!--		
	<h3 class="title"> Input Size wise Quantity</h3><a href="#" id="cmd_add_row">Add Row</a>
	-->
	
	
	<table align="center" id="ass_tbl">	
	

	<tbody>
	
	<tr style="vartical-align:center;" class="rowtitle" >
	
	
			<th class="input-small" align="center" style="background-color:#B3B3B3" >
				Assort<br />.code
			</th>
			<th class="input-small" align="center" style="background-color:#D5E7F8" >
				Pair/ Carton
			</th>

			
			<th align="center" >
				<label style="background-color:#B3B3B3" >31</label>
				<label style="background-color:#D5E7F8">6</label>
				
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >32</label>
				<label style="background-color:#D5E7F8">6.5</label>
						
			</th>
			<th align="center" >
				<label style="background-color:#B3B3B3" >33</label>
				<label style="background-color:#D5E7F8">7</label>
						
	
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >34</label>
				<label style="background-color:#D5E7F8">7.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >35</label>
				<label style="background-color:#D5E7F8">8</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >36</label>
				<label style="background-color:#D5E7F8">8.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >37</label>
				<label style="background-color:#D5E7F8">9</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >38</label>
				<label style="background-color:#D5E7F8">9.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >39</label>
				<label style="background-color:#D5E7F8">10</label>
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >40</label>
				<label style="background-color:#D5E7F8">10.5</label>
						
			
			</th>
			
<th align="center" >
				<label style="background-color:#B3B3B3" >41</label>
				<label style="background-color:#D5E7F8">11</label>
			
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >42</label>
				<label style="background-color:#D5E7F8">11.5</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >43</label>
				<label style="background-color:#D5E7F8">12</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >44</label>
				<label style="background-color:#D5E7F8">13</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >45</label>
				<label style="background-color:#D5E7F8">14</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >46</label>
				<label style="background-color:#D5E7F8">15</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >47</label>
				<label style="background-color:#D5E7F8">16</label>
						
			
			</th>
<th align="center" >
				<label style="background-color:#B3B3B3" >48</label>
				<label style="background-color:#D5E7F8">17</label>
				
			</th>
	<th align="center" style="background-color:#B3B3B3" >
				No. Of Carton
			</th>
			<th align="center" style="background-color:#D5E7F8" >
				Pair Qty
			</th>			

			
	</tr>
	

	
	
	
	<?php
	
	$sql="SELECT * FROM tbl_packing_assortment WHERE order_id=$order_id ";
	
	$rs=odbc_exec($conn_db,$sql);
	$pa_id=0;
	while (odbc_fetch_row($rs)){
	
		$ass_code= clean(odbc_result($rs,"ass_code"));
		$pair_per_carton= clean(odbc_result($rs,"pair_per_carton"));
		$carton_qty= clean(odbc_result($rs,"carton_qty"));
		$pair_qty=$pair_per_carton*$carton_qty;
		
		$qty_pa31= clean(odbc_result($rs,"qty_pa31"));
		$qty_pa32= clean(odbc_result($rs,"qty_pa32"));
		$qty_pa33= clean(odbc_result($rs,"qty_pa33"));
		$qty_pa34= clean(odbc_result($rs,"qty_pa34"));
		$qty_pa35= clean(odbc_result($rs,"qty_pa35"));
		$qty_pa36= clean(odbc_result($rs,"qty_pa36"));
		$qty_pa37= clean(odbc_result($rs,"qty_pa37"));
		$qty_pa38= clean(odbc_result($rs,"qty_pa38"));
		$qty_pa39= clean(odbc_result($rs,"qty_pa39"));
		$qty_pa40= clean(odbc_result($rs,"qty_pa40"));
		$qty_pa41= clean(odbc_result($rs,"qty_pa41"));
		$qty_pa42= clean(odbc_result($rs,"qty_pa42"));
		$qty_pa43= clean(odbc_result($rs,"qty_pa43"));
		$qty_pa44= clean(odbc_result($rs,"qty_pa44"));
		$qty_pa45= clean(odbc_result($rs,"qty_pa45"));
		$qty_pa46= clean(odbc_result($rs,"qty_pa46"));
		$qty_pa47= clean(odbc_result($rs,"qty_pa47"));
		$qty_pa48= clean(odbc_result($rs,"qty_pa48"));
		?>
		
<tr id="row_add<?php echo $pa_id; ?>">
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="<?php echo $ass_code;?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton<?php echo $pa_id; ?>" class="input-small" value="<?php echo $pair_per_carton; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	

	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="<?php echo $qty_pa31; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="<?php echo $qty_pa32; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="<?php echo $qty_pa33; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="<?php echo $qty_pa34; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="<?php echo $qty_pa35; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="<?php echo $qty_pa36; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="<?php echo $qty_pa37; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="<?php echo $qty_pa38; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="<?php echo $qty_pa39; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="<?php echo $qty_pa40; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="<?php echo $qty_pa41; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="<?php echo $qty_pa42; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="<?php echo $qty_pa43; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="<?php echo $qty_pa44; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="<?php echo $qty_pa45; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="<?php echo $qty_pa46; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="<?php echo $qty_pa47; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="<?php echo $qty_pa48; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty<?php echo $pa_id; ?>" class="input-small" value="<?php echo $carton_qty; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty<?php echo $pa_id; ?>" class="input-small" value="<?php echo $pair_qty; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	
	</tr>
		
	
	<?php	
	$pa_id++;	
	} // packing assortment loop end

	
	if($pa_id<5){
		for($pa_id;$pa_id<=5;$pa_id++){
	?>

	<tr id="row_add<?php echo $pa_id; ?>">
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton<?php echo $pa_id; ?>" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>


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
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty<?php echo $pa_id; ?>" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty<?php echo $pa_id; ?>" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>
	
	</tr>

	
	
	<?php	
		
		}
	
	}
	?>
	
	
	</tbody>
	</table>

			
        </div>
		
		 <div class="tab-pane" id="OM" >
		 					<?php
								$sql="SELECT sl, order_id, cwd_date, shop_order_no, work_status, ifs_entry_date, technical_sheet_status,
				 om_status, packing_status, cutting_knife, om_remarks,
				 user_id, entry_date FROM tbl_om_data where  order_id=$order_id ";
						
						$rs=odbc_exec($conn_db,$sql);
						if(!$rs)
							{exit("Error in SQL".$rs);}
						
							$count= odbc_num_rows($rs);
							
							while (odbc_fetch_array($rs)){
							
							$sl=odbc_result($rs,"sl");
							$order_id=odbc_result($rs,"order_id");
							$cwd_date=odbc_result($rs,"cwd_date");
							$shop_order_no=odbc_result($rs,"shop_order_no");
							$work_status=odbc_result($rs,"work_status");
							$ifs_entry_date=odbc_result($rs,"ifs_entry_date");
							$technical_sheet_status=odbc_result($rs,"technical_sheet_status");
							$om_status=odbc_result($rs,"om_status");
							$packing_status=odbc_result($rs,"packing_status");
							$cutting_knife=odbc_result($rs,"cutting_knife");
							$om_remarks=odbc_result($rs,"om_remarks");
							}
	?>
     

		
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span4">
								
				<div class="widget">
					<div class="widget-title">
					<table width=100%> <tr><td width=60%><span style="text-align:Center; width:100px;">Field</span></td>
					<td>
					<span style="text-align:right;">Value</span>
					</td>
					</tr></table>
					
					
					</div>
					<div class="padded">
							
							<table class="table"> 
								<tr>
									<td style="text-align:right;"><span class="label">Confirm Wanted Delivery date</td>
									<td ><?php echo date('Y-m-d', strtotime($cwd_date)); ?></td>
								</tr>
								<tr>
									<td style="text-align:right;"><span class="label">Shop Order No</td>
									<td><?php echo $shop_order_no; ?></td>
								</tr>
							
							
								<tr>
									<td style="text-align:right;"><span class="label">Work Status</td>
									<td ><?php echo $work_status; ?></td>
								</tr>
								<tr>
									<td style="text-align:right;"><span class="label">IFS Entry Date</td>
									<td> <?php echo date('Y-m-d', strtotime($ifs_entry_date)); ?></td>
								</tr>

								<tr>
									<td style="text-align:right;"><span class="label">Technical Sheet Status</td>
									<td >
									<?php echo $technical_sheet_status; ?></td>
								</tr>
								
								<tr>
									<td style="text-align:right;"><span class="label">OM Status</td>
									<td ><?php echo $om_status; ?></td>
								</tr>

								<tr>
								<td style="text-align:right;"><span class="label">Packing Status</td>
								<td><?php echo $packing_status; ?></td>
								</tr>
								
								<tr><td style="text-align:right;"><span class="label">Cutting Knife </td><td ><?php echo $cutting_knife; ?> </td>
								</tr>
								<tr><td style="text-align:right;"><span class="label">Remarks</td>
								<td><?php echo $om_remarks; ?>
								
								</td></tr>

							</table>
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
	
	</div>
	</form>
</div>

</div>	
	<?php

}


function order_update_a(){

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
		//$cust_code_ID=clean($_POST['cust_code']);
		
		 //$cust_code= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_code"));
		// $cust_name= mb_strtoupper(ReturnFieldValue("tbl_customer","sl=$cust_code_ID","cust_name"));

		$cust_po_date=clean($_POST['cust_po_date']);
		
		$cust_po_no=clean($_POST['cust_po_no']);
		$po_ref_no=clean($_POST['po_ref_no']);
		$order_receive_date=clean($_POST['order_receive_date']);
		$cd_date=clean($_POST['cd_date']);
		$pd_date=date('Y-m-d',strtotime(clean($_POST['pd_date'])));
		if($pd_date=='1970-01-01'){
		   $pd_date='';
		}
		
		//$cwd_date=clean($_POST['cwd_date']);
		//$shop_order_no=clean($_POST['shop_order_no']);
		//$work_status=clean($_POST['work_status']);
		$PI_no=clean($_POST['PI_no']);
		$agent_responsible=clean($_POST['agent_responsible']);
		
		$confirm_status=clean($_POST['confirm_status']);
		$sample_order_no=clean($_POST['sample_order_no']);
				
		
		
		$im_status=clean($_POST['im_status']);
		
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
		
		$ord_season =clean($_POST['ord_season']);
		$ord_season_year =clean($_POST['ord_season_year']);
		
		
		
		$user_id=clean($_SESSION["SESS_MEMBER_ID"]);
		$update_date= date('Y-m-d H:i:s');
		
		if (isset($_POST['update_status'])){
		$update_status=	clean($_POST['update_status']);
		}else{
		$update_status=0;
		}
		
		$pre_tdd_date='';
		$rd_date=clean($_POST['rd_date']);
		$rd_sys_update = date('Y-m-d H:i:s');
			
		$pre_tdd_date=ReturnFieldValue("tbl_order","order_id=$order_id","rd_date");
		$tantetive_date='';
		if($pre_tdd_date!=$rd_date){
			
			$tantetive_date.="
					,[rd_date]='$rd_date'
					,[rd_sys_update]='$rd_sys_update'
			";
		}
		
		$order_status= clean($_POST['order_status']);
		
		$sql="UPDATE [tbl_order]
			SET
			   [cust_po_date]='$cust_po_date'
			   ,[cust_po_no]='$cust_po_no'
			   ,[po_ref_no]='$po_ref_no'
			   ,[order_receive_date]='$order_receive_date'
			   ,[cd_date]='$cd_date'
			   ,[PI_no]='$PI_no'
			   ,[sample_order_no]='$sample_order_no'
			   ,[agent_responsible]='$agent_responsible'
			   ,[confirm_status]='$confirm_status'
			   ,[im_status]='$im_status'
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
			   ,[remarks]='$remarks'
			   ,[user_id]='$user_id'
			   ,[update_date]='$update_date'
			   ,[update_status]=$update_status
			   ,[order_status]=$order_status
			   ,[ord_season]='$ord_season'
			   ,[ord_season_year]=$ord_season_year
			   ";
			   
		$sql.=$tantetive_date;	   
		$sql.="WHERE [order_id]='$order_id'";
			 		
		odbc_exec($conn_db,$sql);
		
		
		
		/* Start insert into tbl_order_history */
		
		
		$sql="INSERT INTO [tbl_order_history] ([order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_date]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[pd_date]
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
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[ord_season]
			  ,[ord_season_year]
			  )
	SELECT [order_id]
			  ,[cust_code]
			  ,[cust_name]
			  ,[cust_po_date]
			  ,[cust_po_no]
			  ,[po_ref_no]
			  ,[order_receive_date]
			  ,[cd_date]
			  ,[pd_date]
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
			  ,[upper_leather_3]
			  ,[upper_leather_4]
			  ,[upper_leather_5]
			  ,[socks]
			  ,[lining]
			  ,[lining2]
			  ,[outsole_article]
			  ,[pre_shop_order_ref]
			  ,[apex_code]
			  ,[PI_no]
			  ,[agent_responsible]
			  ,[im_status]
			  ,[order_status]
			  ,[totalqty]
			  ,[price]
			  ,[currency]
			  ,[update_status]
			  ,[remarks]
			  ,[user_id]
			  ,[entry_date]
			  ,[rd_date]
			  ,[rd_sys_update]
			  ,[update_date]
			  ,[ord_season]
			  ,[ord_season_year]
		FROM tbl_order WHERE order_id=$order_id ";
			
		odbc_exec($conn_db,$sql);
		
		/* End insert into tbl_order_history */
		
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
	
	
	
		if(isset($_POST['checkbox'])) {  
		
		$valueArr = array();
		$values="";
		
				foreach($_POST['checkbox'] as $checkboxpo)  
				{  
				    $id=$checkboxpo;  
				   // echo $file_path= ReturnFieldValue("tbl_ref_file_path","sl=$id","file_path");
					//unlink($file_path);
					$valueArr[]=$id;
				}  
				
				$values .= implode(',', $valueArr);
				$sql="UPDATE tbl_ref_file_path SET status=0 where order_id=$order_id and sl not in($values)";
					
			}else{
				$sql="UPDATE tbl_ref_file_path SET status=0 where order_id=$order_id";

			}
				odbc_exec($conn_db,$sql);
		
		// start Purchase ORDER
			if(isset($_FILES['Upload_File_OP'])){
				for($i=0; $i<count($_FILES['Upload_File_OP']['name']); $i++){
					$name=$_FILES['Upload_File_OP']['name'][$i];
					echo $name;
					if(strlen($name)>0){
						list($txt, $ext) = explode(".", $name);	
						
						$ext = explode('.', basename( $_FILES['Upload_File_OP']['name'][$i]));
						$target_path = "uploads/";
						$file_name_new=$order_id.uniqid('_PO_').".". $ext[count($ext)-1]; 
						$target_path = $target_path.$file_name_new;
							
						if(move_uploaded_file($_FILES['Upload_File_OP']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
						           ,[field_name]
								   ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'PO'
						           ,'$file_name_new'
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
						$file_name_new=$order_id.uniqid('_TS_').".". $ext[count($ext)-1]; 
						$target_path = $target_path.$file_name_new;
							
						if(move_uploaded_file($_FILES['Upload_File_TS']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'TS'
						           ,'$file_name_new'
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
						$file_name_new=$order_id.uniqid('_PA_').".". $ext[count($ext)-1]; 
						$target_path = $target_path.$file_name_new;
							
						if(move_uploaded_file($_FILES['Upload_File_PA']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'PA'
						           ,'$file_name_new'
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
						$file_name_new=$order_id.uniqid('_CI_').".". $ext[count($ext)-1]; 
						$target_path = $target_path.$file_name_new;
							
						if(move_uploaded_file($_FILES['Upload_File_CI']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'CI'
						           ,'$file_name_new'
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
						$file_name_new=$order_id.uniqid('_Others_').".". $ext[count($ext)-1]; 
						$target_path = $target_path.$file_name_new;
							
						if(move_uploaded_file($_FILES['Upload_File_other']['tmp_name'][$i], $target_path)) {
						   
						   $query="INSERT [tbl_ref_file_path]
						           ([order_id]
								   ,[field_name]
						           ,[file_name]
						           ,[file_path])
						     VALUES
						           ($order_id
								   ,'Others'
						           ,'$file_name_new'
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
	
	
	/*******
	* Packing Assortment
	***/
	
		$query="DELETE tbl_packing_assortment WHERE order_id=$order_id";
			odbc_exec($conn_db,$query);		
	
	
		foreach($_POST['ass_code'] as $i=>$ass_code)
		{
			//echo $i;
			
			$ass_code= clean($ass_code);
			$pair_per_carton= clean($_POST["pair_per_carton"][$i]);
			$carton_qty= clean($_POST["carton_qty"][$i]);
			$pair_qty= clean($_POST["pair_qty"][$i]);
			
			$qty_pa31= clean($_POST["qty_pa31"][$i]);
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
			
			
		if($ass_code!='0'){
				$query="INSERT INTO tbl_packing_assortment (order_id, ass_code, pair_per_carton, carton_qty, pair_qty, qty_pa31, qty_pa32, qty_pa33, qty_pa34, qty_pa35, qty_pa36, qty_pa37, qty_pa38, qty_pa39, qty_pa40, qty_pa41, qty_pa42, qty_pa43, qty_pa44, qty_pa45, qty_pa46, qty_pa47, qty_pa48) VALUES($order_id, '$ass_code', $pair_per_carton,  $carton_qty, $pair_qty, $qty_pa31, $qty_pa32, $qty_pa33, $qty_pa34, $qty_pa35, $qty_pa36, $qty_pa37, $qty_pa38, $qty_pa39, $qty_pa40, $qty_pa41, $qty_pa42, $qty_pa43, $qty_pa44, $qty_pa45, $qty_pa46, $qty_pa47, $qty_pa48)";
				
				odbc_exec($conn_db,$query);

			}
		}
			
		if (!odbc_error()){
		odbc_commit($conn_db);
			echo '<script language="javascript">alert("Order '.$order_id.' Update Successfully");	</script>';
		}else{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
	} // update
	
} // function order_submit



///************************ Order Release


function im_order_release_a(){
	$user_id=$_SESSION['SESS_MEMBER_ID'];
	?>

	<div class="sidebar">

		<form method="POST" action="home.php"  class="form-horizontal" enctype="multipart/form-data" role="form" name="im_order_release" id="im_order_release" autocomplete="off" onKeyPress="return disableEnterKey(event)" >

		<ul>
			
			<li><a href="home.php?m=home"><img alt="" src="images/dashboard24x24.png" title="Dashboard"></a></li>
			
			<li><a href="home.php?m=im_search"><img alt="" src="images/search.png" title="Search"></a></li>
			
			<button type="submit" id="im_release" value="Save">
				<li><a><img alt="" src="images/datatransfer.png" title="Release"></a></li>
			</button>
			<li>
			<div style="color:#ACACAC; text-align:center;" id="loading" ><img src="images/loading_transparent.gif"><br /> loading..</div>
			</li>
		</ul>

	</div>

<div class="main-area">

			
	<div class="table-content">

		<div class="headerbar">
			<div style="padding:1px;">
				<h4>IM Order Transfer Form</h4>
			</div>
		</div>		
		
				<input type="hidden" name="sql" value="im_order_release_submit">
				
				<input type="hidden"  name="user_from_id" value="<?php echo uniqid($_SESSION['SESS_MEMBER_ID'].'_'); ?>" />
				
		
		<div class="container-fluid">
		<div class="row-fluid">
			<div class="span2">
				<div class="widget">
					<div class="widget-title">
						<h5>Select Order ID</h5>
					</div>
			
					<div class="padded">					
							<select id="ord_id" name="order_id" class="input-medium">
							<option>
								
							</option>
							<?php
					
							include('admin/connection.php');

							
						if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
								
								$sql="SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code order by a.order_id";
								
								}else{
								
								$sql="SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code WHERE b.IM_responsable='$user_id' order by a.order_id";
								}
								
							/* 	
								if ($_SESSION['SESS_PREVELIGE']=="admin" or $_SESSION['SESS_PREVELIGE']=="IM Admin"){
								
								$sql="SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code 
								where a.shop_order_no not in(select [SHOP_ORDER] from [IFS_CUSTOMER_ORDER_INV_JOIN])
								order by a.order_id";
								
								}else{
								
								$sql="SELECT a.* FROM tbl_order a left join tbl_customer b on a.cust_code=b.cust_code WHERE b.IM_responsable='$user_id' AND  a.shop_order_no not in(select [SHOP_ORDER] from [IFS_CUSTOMER_ORDER_INV_JOIN]) order by a.order_id";
								}
								 */
								
								$rs=odbc_exec($conn_db,$sql);
								if(!$rs)
									{exit("Error in SQL".$rs);}
									
										while (odbc_fetch_row($rs))
										{
											$order_id=odbc_result($rs,"order_id");
											
											echo '<option value="'.$order_id.'">'.$order_id.'</option>';			
										}
										
							?>
							
						</select>	
					</div>
				</div>

			</div><!--div span3-->
			
			<div class="span10" id="order_details">
				<div class="widget">
					<div class="widget-title">
						<h5>Order Details</h5>
					</div>
			
					<div class="padded">
						<div id="result" class="results table-responsive">
						</div>
					
					</div>
				</div>
			
			
			</div><!--span9-->
		</div><!-- div row fluid-->
		</div>
		

	
		

<?php

}

function im_order_release_submit_a(){


include('admin/connection.php');

	$order_id=clean($_POST['order_id']);
	
	$Return = odbc_autocommit($conn_db, FALSE);


		if($_SESSION['prevFormID'] == $_POST['user_from_id']):
			$msg= "Form Already Submitted ";
			message($msg);
			return false;
		endif;
		$_SESSION['prevFormID'] = $_POST['user_from_id'];
		
		
		
		$im_status= ReturnFieldValue("tbl_order","order_id=$order_id","im_status");
		if($im_status=="PLANNED"){
			$im_status_new="RELEASED";
		}else{
			$im_status_new="RELEASED APPEND";
		}
		
		
		$cd_date= ReturnFieldValue("tbl_order","order_id=$order_id","cd_date");
		if($cd_date=="" or $cd_date=="1970-01-01 00:00:00" or $cd_date=="1900-01-01 00:00:00"){
			$msg= "Please check CUSTOMER DELIVERY DATE.";
			message($msg);
			return false;
			}
		
		
		// Update IM Status
		
		$sql="UPDATE tbl_order SET im_status='$im_status_new' WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
		
		
		
		
		if(SeekRecord("tbl_released_order_om","order_id=$order_id")==true)
		{
			$sql_del="DELETE FROM  tbl_released_order_History WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del); 
			
				
			
			$sql="INSERT INTO tbl_released_order_History SELECT * FROM tbl_released_order_om WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql); 
			
			
			$sql_del="DELETE FROM  tbl_released_order_om WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
			
			$sql_del="DELETE FROM  tbl_released_order_quantity_om_history WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
			$sql="INSERT INTO tbl_released_order_quantity_om_history SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql); 
						
			
			$sql_del="DELETE FROM  tbl_released_order_quantity_om WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
			
			/* attachment */
			
			$sql_del="DELETE FROM  [tbl_ref_file_path_released_History] WHERE order_id =$order_id";
			odbc_exec($conn_db,$sql_del); 
				
			
			$sql="INSERT INTO [tbl_ref_file_path_released_History] SELECT * FROM tbl_ref_file_path_released WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql); 
			
			
			$sql_del="DELETE FROM  tbl_ref_file_path_released WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
			
			/* END attachment */
			
			
			$sql_del="DELETE FROM  tbl_packing_assortment_om WHERE order_id=$order_id";
			odbc_exec($conn_db,$sql_del);
			
		}else{
		
		$sql="INSERT INTO tbl_released_order_History SELECT * FROM tbl_order WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
			
		}
		
		
		// Insert Data For OM in 3 table
		
		$sql="INSERT INTO tbl_released_order_om SELECT * FROM tbl_order WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
	
		
	
		$sql="INSERT INTO tbl_released_order_quantity_om SELECT * FROM tbl_order_quantity WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);

		
		$sql="INSERT INTO tbl_packing_assortment_om SELECT * FROM tbl_packing_assortment WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql);
		
		
		$sql="INSERT INTO [tbl_ref_file_path_released] SELECT * FROM tbl_ref_file_path WHERE order_id=$order_id";
		odbc_exec($conn_db,$sql); 
	
	for_email($order_id);

		if (!odbc_error()){
		odbc_commit($conn_db);
		
		
	
		echo '<script language="javascript">alert("Order '.$order_id.' '. $im_status_new .'Successfully");	</script>';

		}else
		{
			odbc_rollback($conn_db);
			echo '<script language="javascript">alert("Operation Fail");	</script>';
		}
		odbc_close($conn_db);
	
}


?>

<?php
/**
Release Mail
*/
function for_email($order_id){
?>
<style type="text/css">
table.gridtable {
	font-family: verdana,arial,sans-serif;
	font-size:11px;
	color:#333333;
	border-width: 1px;
	border-color: #666666;
	border-collapse: collapse;
}
table.gridtable th {
	border-width: 1px;
	padding: 8px;
	border-style: solid;
	border-color: #666666;
	background-color: #dedede;
}
table.gridtable td {
	border-width: 1px;
	padding: 8px;
	border-style: solid;
	border-color: #666666;
	background-color: #ffffff;
}
</style>

<?php


include('admin/connection.php');

$sql="SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_area in('OM','MRP Admin','MRP User')
  AND user_email is not null
  ";
  
$rs=odbc_exec($conn_db,$sql);
//$cc_to[]='';
if(!$rs)
	{exit("Error in SQL".$rs);}
	
		while (odbc_fetch_row($rs))
		{
			$r_email	= odbc_result($rs,"user_email");
			$c=$r_email;
			$cc_to[] = $c;		
		}

$cc = implode(", ", $cc_to);

//$cc	= "abid@apexpharmabd.com, abid06@outlook.com";
//$cc	= "abid@apexpharmabd.com";
 
 $to=$_SESSION['SESS_EMAIL'];
 //$to="abid06@gmail.com";
 $to_name=$_SESSION['SESS_NAME'];
 
 $im_status= ReturnFieldValue("tbl_order","order_id=$order_id","im_status");
 
 $change_no=0;
 $table_data=''; 

$email_message='Dear OM/MRP Team,<br/><br/>
User '.$to_name.' just <strong>'.$im_status.'</strong> order ID <strong>'. $order_id .'</strong>.<br/>';



if($im_status=='RELEASED APPEND'){


$query1="SELECT * FROM [tbl_released_order_om] WHERE order_id=$order_id";

$rs=odbc_exec($conn_db,$query1);
if(!$rs)
	{exit("Error in SQL".$rs);}
	
		while (odbc_fetch_row($rs))
		{
		$cust_code_om=odbc_result($rs,"cust_code");
		$cust_name_om=odbc_result($rs,"cust_name");
		$cust_po_no_om=odbc_result($rs,"cust_po_no");
		$po_ref_no_om=odbc_result($rs,"po_ref_no");
		$order_receive_date_om=odbc_result($rs,"order_receive_date");
		$pwd_date_om=odbc_result($rs,"cd_date");
		$fd_date_om=odbc_result($rs,"pd_date");
		$cwd_date_om=odbc_result($rs,"cwd_date");
		$shop_order_no_om=odbc_result($rs,"shop_order_no");
		$work_status_om=odbc_result($rs,"work_status");
		$confirm_status_om=odbc_result($rs,"confirm_status");
		$im_status_om=odbc_result($rs,"im_status");
		$PI_no_om=odbc_result($rs,"PI_no");
		$agent_responsible_om=odbc_result($rs,"agent_responsible");
		$order_type_om=odbc_result($rs,"order_type");
		$Priority_om= mb_strtoupper(odbc_result($rs,"Priority"));
		$cust_item_no_om=odbc_result($rs,"cust_item_no");
		$apex_sales_part_om=odbc_result($rs,"apex_sales_part");
		$old_apex_aritcle_om=odbc_result($rs,"old_apex_aritcle");
		$last_om=odbc_result($rs,"last");
		$upper_leather_1_om=odbc_result($rs,"upper_leather_1");
		$upper_leather_2_om=odbc_result($rs,"upper_leather_2");
		$upper_leather_3_om=odbc_result($rs,"upper_leather_3");
		$upper_leather_4_om=odbc_result($rs,"upper_leather_4");
		$upper_leather_5_om=odbc_result($rs,"upper_leather_5");
		$lining_om=odbc_result($rs,"lining");
		$lining2_om=odbc_result($rs,"lining2");
		$outsole_article_om=odbc_result($rs,"outsole_article");
		$socks_om=odbc_result($rs,"socks");
		$pre_shop_order_ref_om=odbc_result($rs,"pre_shop_order_ref");
		$currency_om=odbc_result($rs,"currency");
		$apex_code_om=odbc_result($rs,"apex_code");
		$remarks_om=odbc_result($rs,"remarks");
		$totalqty_om=odbc_result($rs,"totalqty");
		$price_om=odbc_result($rs,"price");
		$order_status_om=odbc_result($rs,"order_status");
		
		$sample_order_no=odbc_result($rs,"sample_order_no");
		$cust_po_date=odbc_result($rs,"cust_po_date");
		$ord_season=odbc_result($rs,"ord_season");
		$ord_season_year=odbc_result($rs,"ord_season_year");

		
		}

		
/*
Get Data From History table for compare
*/	

$query1="SELECT * FROM tbl_released_order_History WHERE order_id=$order_id";

$rs=odbc_exec($conn_db,$query1);
if(!$rs)
	{exit("Error in SQL".$rs);}
	
		while (odbc_fetch_row($rs))
		{
			$cust_code_h=odbc_result($rs,"cust_code");
			$cust_name_h=odbc_result($rs,"cust_name");
			$cust_po_no_h=odbc_result($rs,"cust_po_no");
			$po_ref_no_h=odbc_result($rs,"po_ref_no");
			$order_receive_date_h=odbc_result($rs,"order_receive_date");
			$pwd_date_h=odbc_result($rs,"cd_date");
			$fd_date_h=odbc_result($rs,"pd_date");
			$cwd_date_h=odbc_result($rs,"cwd_date");
			$shop_order_no_h=odbc_result($rs,"shop_order_no");
			$work_status_h=odbc_result($rs,"work_status");
			$confirm_status_h=odbc_result($rs,"confirm_status");
			$im_status_h=odbc_result($rs,"im_status");
			$PI_no_h=odbc_result($rs,"PI_no");
			$agent_responsible_h=odbc_result($rs,"agent_responsible");
			
			$order_type_h=odbc_result($rs,"order_type");
			$Priority_h= mb_strtoupper(odbc_result($rs,"Priority"));
			$cust_item_no_h=odbc_result($rs,"cust_item_no");
			$apex_sales_part_h=odbc_result($rs,"apex_sales_part");
			$old_apex_aritcle_h=odbc_result($rs,"old_apex_aritcle");
			$last_h=odbc_result($rs,"last");
			$upper_leather_1_h=odbc_result($rs,"upper_leather_1");
			$upper_leather_2_h=odbc_result($rs,"upper_leather_2");
			$upper_leather_3_h=odbc_result($rs,"upper_leather_3");
			$upper_leather_4_h=odbc_result($rs,"upper_leather_4");
			$upper_leather_5_h=odbc_result($rs,"upper_leather_5");
			$lining_h=odbc_result($rs,"lining");
			$lining2_h=odbc_result($rs,"lining2");
			$outsole_article_h=odbc_result($rs,"outsole_article");
			$socks_h=odbc_result($rs,"socks");
			$pre_shop_order_ref_h=odbc_result($rs,"pre_shop_order_ref");
			$currency_h=odbc_result($rs,"currency");
			$apex_code_h=odbc_result($rs,"apex_code");
			$remarks_h=odbc_result($rs,"remarks");
			$totalqty_h=odbc_result($rs,"totalqty");
			$price_h=odbc_result($rs,"price");
			
			$order_status_h=odbc_result($rs,"order_status");
			
			
			$sample_order_no_h=odbc_result($rs,"sample_order_no");
			$cust_po_date_h=odbc_result($rs,"cust_po_date");
			$ord_season_h=odbc_result($rs,"ord_season");
			$ord_season_year_h=odbc_result($rs,"ord_season_year");

		
		
		}
	
		/* Size matrix change message start */
		
		$size_h31='';
		$size_h32='';
		$size_h33='';
		$size_h34='';
		$size_h35='';
		$size_h36='';
		$size_h37='';
		$size_h38='';
		$size_h39='';
		$size_h40='';
		$size_h41='';
		$size_h42='';
		$size_h43='';
		$size_h44='';
		$size_h45='';
		$size_h46='';
		$size_h47='';
		$size_h48='';
		$size31='';
		$size32='';
		$size33='';
		$size34='';
		$size35='';
		$size36='';
		$size37='';
		$size38='';
		$size39='';
		$size40='';
		$size41='';
		$size42='';
		$size43='';
		$size44='';
		$size45='';
		$size46='';
		$size47='';
		$size48='';
	
	
	
	$sql_size="SELECT * FROM tbl_released_order_quantity_om WHERE order_id=$order_id";
	$rs_size=odbc_exec($conn_db,$sql_size);
	while(odbc_fetch_row($rs_size)){
		
		$size31=odbc_result($rs_size,"size31");
		$size32=odbc_result($rs_size,"size32");
		$size33=odbc_result($rs_size,"size33");
		$size34=odbc_result($rs_size,"size34");
		$size35=odbc_result($rs_size,"size35");
		$size36=odbc_result($rs_size,"size36");
		$size37=odbc_result($rs_size,"size37");
		$size38=odbc_result($rs_size,"size38");
		$size39=odbc_result($rs_size,"size39");
		$size40=odbc_result($rs_size,"size40");
		$size41=odbc_result($rs_size,"size41");
		$size42=odbc_result($rs_size,"size42");
		$size43=odbc_result($rs_size,"size43");
		$size44=odbc_result($rs_size,"size44");
		$size45=odbc_result($rs_size,"size45");
		$size46=odbc_result($rs_size,"size46");
		$size47=odbc_result($rs_size,"size47");
		$size48=odbc_result($rs_size,"size48");
	
	}
	
	$sql_size_h="SELECT * FROM tbl_released_order_quantity_om_history WHERE order_id=$order_id";
	$rs_size_h=odbc_exec($conn_db,$sql_size_h);
	
	while(odbc_fetch_row($rs_size_h)){
	
		$size_h31=odbc_result($rs_size_h,"size31");
		$size_h32=odbc_result($rs_size_h,"size32");
		$size_h33=odbc_result($rs_size_h,"size33");
		$size_h34=odbc_result($rs_size_h,"size34");
		$size_h35=odbc_result($rs_size_h,"size35");
		$size_h36=odbc_result($rs_size_h,"size36");
		$size_h37=odbc_result($rs_size_h,"size37");
		$size_h38=odbc_result($rs_size_h,"size38");
		$size_h39=odbc_result($rs_size_h,"size39");
		$size_h40=odbc_result($rs_size_h,"size40");
		$size_h41=odbc_result($rs_size_h,"size41");
		$size_h42=odbc_result($rs_size_h,"size42");
		$size_h43=odbc_result($rs_size_h,"size43");
		$size_h44=odbc_result($rs_size_h,"size44");
		$size_h45=odbc_result($rs_size_h,"size45");
		$size_h46=odbc_result($rs_size_h,"size46");
		$size_h47=odbc_result($rs_size_h,"size47");
		$size_h48=odbc_result($rs_size_h,"size48");
	
	}
	
		
	/* Size matrix change message END */
	
	
	


	if($shop_order_no_om<>''){
	$email_message.='<br/>Shop Order No. <strong>'.$shop_order_no_om. '</strong><br/> PD Date : <strong>'.$fd_date_om .'</strong><br />';
	}

	
	$table_data.="<br/> Change/s are as follows <br/><br/> <table  border=1><tr><th>Field</th><th>Previous Data</th><th>Changed Data</th></tr>";
	/*
	if($order_status==0){
		$change_no++;
		$table_data.="<tr><td>Order Status</td><td> Active </td><td>Cancel</td><tr>";
	}
	*/
	if($order_status_om!=$order_status_h){
		$change_no++;
		if($order_status_om==1){$status_om='Active';}else{$status_om='Cancel';}
		if($order_status_h==1){$status_h='Active';}else{$status_h='Cancel';}
		$table_data.="<tr><td>Order Status</td><td> ".$status_h." </td><td>".$status_om."</td><tr>";
	}
	
		if($cust_name_om!=$cust_name_h){
		$change_no++;
		$table_data.="<tr><td>Customer </td><td>".$cust_name_h ."</td><td>".$cust_name_om."</td><tr>";
	}
	
	if($cust_po_no_h!=$cust_po_no_om){
		$change_no++;
		$table_data.="<tr><td>Customer PO No</td><td>".$cust_po_no_h ."</td><td>".$cust_po_no_om."</td><tr>";
	}
	if($po_ref_no_h!=$po_ref_no_om){
		$change_no++;
		$table_data.="<tr><td>PO Ref. NO.</td><td>".$po_ref_no_h ."</td><td>".$po_ref_no_om."</td><tr>";
	}
	if($order_receive_date_h!=$order_receive_date_om){
		$change_no++;
		$table_data.="<tr><td>Order Receive Date.</td><td>".$order_receive_date_h ."</td><td>".$order_receive_date_om."</td><tr>";
	}
	if($pwd_date_h!=$pwd_date_om){
		$change_no++;
		$table_data.="<tr><td>CUSTOMER DELIVERY DATE </td><td>".$pwd_date_h ."</td><td>".$pwd_date_om."</td><tr>";
	}	
	if($fd_date_h!=$fd_date_om){
		$change_no++;
		$table_data.="<tr><td>Planned Delivery Date </td><td>".$fd_date_h ."</td><td>".$fd_date_om."</td><tr>";
	}	
	if($confirm_status_h!=$confirm_status_om){
		$change_no++;
		$table_data.="<tr><td>Confirmation Status </td><td>".$confirm_status_h ."</td><td>".$confirm_status_om."</td><tr>";
	}
	if($PI_no_h!=$PI_no_om){
		$change_no++;
		$table_data.="<tr><td>PI No. </td><td>".$PI_no_h ."</td><td>".$PI_no_om."</td><tr>";
	}
	
	if($agent_responsible_h!=$agent_responsible_om){
		$change_no++;
		$table_data.="<tr><td>Agent Responsible </td><td>".$agent_responsible_h ."</td><td>".$agent_responsible_om."</td><tr>";
	}
	
	if($order_type_h!=$order_type_om){
		$change_no++;
		$table_data.="<tr><td>Order Type </td><td>".$order_type_h ."</td><td>".$order_type_om."</td><tr>";
	}
	if($Priority_h!=$Priority_om){
		$change_no++;
		$table_data.="<tr><td>Priority </td><td>".$Priority_h ."</td><td>".$Priority_om."</td><tr>";
	}
	if($cust_item_no_h!=$cust_item_no_om){
		$change_no++;
		$table_data.="<tr><td>Customer Item </td><td>".$cust_item_no_h ."</td><td>".$cust_item_no_om."</td><tr>";
	}
	if($apex_sales_part_h!=$apex_sales_part_om){
		$change_no++;
		$table_data.="<tr><td>Apex Sales Paart </td><td>".$apex_sales_part_h ."</td><td>".$apex_sales_part_om."</td><tr>";
	}
	
	if($old_apex_aritcle_h!=$old_apex_aritcle_om){
		$change_no++;
		$table_data.="<tr><td>Old Apex Article </td><td>".$old_apex_aritcle_h ."</td><td>".$old_apex_aritcle_om."</td><tr>";
	}
	if($last_h!=$last_om){
		$change_no++;
		$table_data.="<tr><td>Last </td><td>".$last_h ."</td><td>".$last_om."</td><tr>";
	}
	if($upper_leather_1_h!=$upper_leather_1_om){
		$change_no++;
		$table_data.="<tr><td>Upper Leather 1 </td><td>".$upper_leather_1_h ."</td><td>".$upper_leather_1_om."</td><tr>";
	}
	if($upper_leather_2_h!=$upper_leather_2_om){
		$change_no++;
		$table_data.="<tr><td>Upper Leather 2 </td><td>".$upper_leather_2_h ."</td><td>".$upper_leather_2_om."</td><tr>";
	}
	if($upper_leather_3_h!=$upper_leather_3_om){
		$change_no++;
		$table_data.="<tr><td>Upper Leather 3 </td><td>".$upper_leather_3_h ."</td><td>".$upper_leather_3_om."</td><tr>";
	}
	if($upper_leather_4_h!=$upper_leather_4_om){
		$change_no++;
		$table_data.="<tr><td>Upper Leather 4 </td><td>".$upper_leather_4_h ."</td><td>".$upper_leather_4_om."</td><tr>";
	}
	if($upper_leather_5_h!=$upper_leather_5_om){
		$change_no++;
		$table_data.="<tr><td>Upper Leather 5 </td><td>".$upper_leather_5_h ."</td><td>".$upper_leather_5_om."</td><tr>";
	}
	if($lining_h!=$lining_om){
		$change_no++;
		$table_data.="<tr><td>Lining 1 </td><td>".$lining_h ."</td><td>".$lining_om."</td><tr>";
	}
	
	if($lining2_h!=$lining2_om){
		$change_no++;
		$table_data.="<tr><td>Lining 2 </td><td>".$lining2_h ."</td><td>".$lining2_om."</td><tr>";
	}
	
	if($outsole_article_h!=$outsole_article_om){
		$change_no++;
		$table_data.="<tr><td> Outsole Article </td><td>".$outsole_article_h ."</td><td>".$outsole_article_om."</td><tr>";
	}
	if($socks_h!=$socks_om){
		$change_no++;
		$table_data.="<tr><td> Socks </td><td>".$socks_h ."</td><td>".$socks_om."</td><tr>";
	}
	if($pre_shop_order_ref_h!=$pre_shop_order_ref_om){
		$change_no++;
		$table_data.="<tr><td> Previous Shop order Ref. </td><td>".$pre_shop_order_ref_h ."</td><td>".$pre_shop_order_ref_om."</td><tr>";
	}
	if($currency_h!=$currency_om){
		$change_no++;
		$table_data.="<tr><td> Currency </td><td>".$currency_h ."</td><td>".$currency_om."</td><tr>";
	}

	if($remarks_h!=$remarks_om){
		$change_no++;
		$table_data.="<tr><td> Remarks </td><td>".$remarks_h ."</td><td>".$remarks_om."</td><tr>";
	}
	if($totalqty_h!=$totalqty_om){
		$change_no++;
		$table_data.="<tr><td> Total Quantity </td><td>".$totalqty_h ."</td><td>".$totalqty_om."</td><tr>";
	}
	
	if($price_h!=$price_om){
		$change_no++;
		$table_data.="<tr><td> Price </td><td>".$price_h ."</td><td>".$price_om."</td><tr>";
	}
	
	
	if($sample_order_no_h!=$sample_order_no){
		$change_no++;
		$table_data.="<tr><td> SRF No. </td><td>".$sample_order_no_h ."</td><td>".$sample_order_no."</td><tr>";
	}
	
	if($cust_po_date_h!=$cust_po_date){
		$change_no++;
		$table_data.="<tr><td> PO Date </td><td>".$cust_po_date_h ."</td><td>".$cust_po_date."</td><tr>";
	}
	
	$season_h=$ord_season_h.$ord_season_year_h;
	$season=$ord_season.$ord_season_year;
	
	if($season_h!=$season){
		$change_no++;
		$table_data.="<tr><td> SEASON </td><td>".$season_h ."</td><td>".$season."</td><tr>";
	}
	
	/** size matrix compare **/
	
	$size_region=ReturnFieldValue("tbl_order_quantity","order_id=$order_id", "size_region");
	
	$us_size=6;
	$inc=.5;
	for($x=31;$x<=48;$x++){
		
		if($x<=42){
			$inc=.5;
		}else{
			$inc=1;
		}
		if($size_region=='US'){
			$size=$us_size;
		}else{
			$size=$x;
		}
		
		if(${"size{$x}"} != ${"size_h{$x}"}){
			$change_no++;
			$table_data.='<tr><td> Size '.$size.' </td><td>'.${"size_h{$x}"} .'</td><td>'.${"size{$x}"}.'</td></tr>';
		}
		
		$us_size=$us_size+$inc;
		
	}
	/** size matrix compare End **/
	
	
	
	/* Attachment Change */
	
	
	$QUERY_STRING="SELECT * FROM tbl_ref_file_path_released WHERE order_id=$order_id  order by field_name";
		
	
	$rrs_2=odbc_exec($conn_db,$QUERY_STRING);
	
	if(odbc_num_rows($rrs_2)>0){
		$table_data.='<tr>	<th alert-warning>Field</th>
						<th alert-danger>File Name</th>
						<th alert-success>Status</th>
				  </tr>';	
		$rrs=odbc_exec($conn_db,$QUERY_STRING);				
		while(odbc_fetch_row($rrs)){
			$field_name=odbc_result($rrs,'field_name');
			$file_name=odbc_result($rrs,'file_name');
			$file_status=odbc_result($rrs,'status');
				$SQL="SELECT * FROM tbl_ref_file_path_released_history 
						WHERE 	order_id	=$order_id
						AND 	field_name	='$field_name'
						AND		file_name	='$file_name'
						"; 
				$h_rs=odbc_exec($conn_db,$SQL);
				
				if(odbc_num_rows($h_rs)>0){
				$hh_rs=odbc_exec($conn_db,$SQL);
					while(odbc_fetch_row($hh_rs)){
						$file_status_h=odbc_result($hh_rs,'status');
						if($file_status_h!=$file_status){
							$change_no++;
							$table_data.= "<tr><td>File: ".$field_name." </td><td> File :".$file_name."</td></td><td>Removed</td></tr>";
						}
					}
					
				}else{
					$change_no++;
				 $table_data.= "<tr><td>".$field_name." </td><td>New File: ".$file_name."</td></td><td>Added</td></tr>";
				}
		}
	}
	
	/* Attachment change End */
		
	
	
		$table_data.="</table>";

}

if($change_no>0){

		$email_message.=$table_data;
		}else{
			echo $email_message.="<br /><strong>Without Any Changes.</strong>";
		}


$email_message.='
<br>
<br>
To view the change(s) <a href="http://172.16.1.7/order_manage/"> click here </a>.
<br>
<i> This email does not considered change(s) in Reference Attachment and Size Matrix, but total quantity counted. </i>
<br>
<br>
Thanks.<br>
Order Management System
<br/>

<br/>
<i>*** This is system generated notification. Please do not reply. ***</i>
';

$subject=' ORDER ID '. $order_id .' '.$im_status.' BY '. strtoupper($to_name);

//echo $email_message;

/* Store email */

$e_code=$_POST['user_from_id'];
$user_id=$_SESSION['SESS_MEMBER_ID'];	

$d_time= date('Y-m-d H:i:s');

$SQL="INSERT INTO [tbl_email]
           ([e_from]
           ,[e_sub]
           ,[e_body]
           ,[e_code]
           ,[entry_date])
     VALUES
           ('$to'
           ,'$subject'
           ,'$email_message'
           ,'$e_code'
		   ,'$d_time')";

odbc_exec($conn_db,$SQL);

$sql="SELECT[sl]
      ,[user_id]
      ,[user_name]
      ,[user_pass]
      ,[user_email]
      ,[user_level]
      ,[user_area]
  FROM [tbl_user]
  WHERE user_area in('OM','MRP Admin','MRP User')
  AND user_email is not null
  ";
  
$rs=odbc_exec($conn_db,$sql);

$value="(
      '$e_code'
      ,'$to'
      ,'$user_id'
      ,1
      ,'$d_time'),";

while (odbc_fetch_row($rs)){
	$e_user_id=odbc_result($rs,'user_id');
	$e_user_email=odbc_result($rs,'user_email');
	
	$value.=" (
      '$e_code'
      ,'$e_user_email'
      ,'$e_user_id'
      ,1
      ,'$d_time'),";
	
}
$value= rtrim($value,",");

$Query="INSERT INTO [tbl_email_status]
           ([e_code]
           ,[e_receiver]
           ,[e_receiver_id]
           ,[e_status]
           ,[e_update])
     VALUES
           $value
";

odbc_exec($conn_db,$Query);

/* Store email end */

e_mail($cc,$to,$subject,$email_message);

}

function e_mail($to,$cc,$subject,$body){

		     ini_set('smtp_port', 465);
                                    ini_set('SMTP', 'mail.apexfootwearltd.com');
                                    ini_set('sendmail_from', 'ordermanage@apexfootwearltd.com');
		
		$email_from = "Order Management System <ordermanage@apexfootwearltd.com>";
		$email_subject = $subject;
		$email_message = $body;
		$email_to = $to;
		$headers = "From: ".$email_from . "\r\n";
		$headers .= 'Cc: '.$cc . "\r\n";
//		$headers .= 'Bcc: nizam@apexfootwearltd.com' . "\r\n";
		$headers .= 'Bcc: abid@apexfootwearltd.com' . "\r\n";
		$headers .= 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-Type: text/html; charset=ISO-8859-1' . "\r\n";
		$ok = @mail($email_to, $email_subject, $email_message, $headers);

		if($ok)
			{
				return true;
			}
		else
			{
				return false;
			}
		}

?>


 <script type="text/javascript">
		
            $(function()
            {
			
			/*
			* Order Form Submit
			*/
			
			$( "#order_form" ).submit(function( event ) {
				
				var r= confirm("Do you want to Save this order id?");
				if(r==true){
				
				if ($("#apex_sales_part").val()==""){
							alert("Apex Sales Part is required");
							event.preventDefault();
							}else{
							return;
						}
				}	
				
			});
			
			
			
			// Search Order
			
			$("#q").keyup(function(){
			var q = $(this).val();
			var t=$("#top").val();

				$.get("results.php?q="+q +"&field="+t, function(data){
					if(q){
						$(".results").html(data);
					} else {
						$(".results").html("");
					}
				});
			});
			
			/*
			$(".page").live("click", function(){
			var q = $("#q").val();
			var page = $(this).attr("id");

			$(".results").load("results.php?q="+q+"&page="+page);
			});
			});
			**/

			
			
			// search order end
			
			
				/*
			*Released form submit
			*/
			$( "#im_order_release" ).submit(function( event ) {
				var id= $("#ord_id").val();
				var imstatus=$("#im_status").val();
				if(imstatus=="RELEASED"){
					var m="Order id : "+id+" already released. Do you want to release append it?";
				} else{
					var m="Do you want to release the order id : "+id+"?";
				}
				var r= confirm(m);
				if(r==true){
				return;
				}
				
				
				//$( "span" ).text( "Not valid!" ).show().fadeOut( 1000 );
				event.preventDefault();
			});
			
			
			$('#order_details').fadeOut('first');
			
					$('#ord_id').on("change", function() {
						var q = $(this).val();
						
						var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>"
						$('#order_details').hide();
						
						$.ajax({
							url:"im_order.php",
							type:"get",
							data:{order_id:q,user_id:user_id},
							
							success:function(data){
								
								if(q){
									
									$("#order_details").html(data);
									$('#order_details').fadeIn('first');
									
								} else {

									$(".results").html("");
									
								}
							}
						});

			});
			
			
	// search result
		$('#result_order_details').fadeOut('first');
			/*
		$('#search').on("keyup", function() {
			var q = $(this).val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
			var field_name=$('#field_name').val();
			var input="input="+q+"&user_id="+user_id+"&field_name="+field_name;
			
			$('#result_order_details').fadeOut('');
			
				$.get("order_search_result.php?"+input, function(data){
					if(q){
						$("#search_result").html(data);
						$('#result_order_details').fadeIn();
					} else {

						$("#search_result").html("");
						
					}
				});
			});
			
			*/
			
			
		$.fn.delayKeyup = function(callback, ms){
				 var timer = 0;
				 var el = $(this);
				 $(this).keyup(function(){                   
					 clearTimeout (timer);
					 timer = setTimeout(function(){
						 callback(el)
							 }, ms);
				 });
				 return $(this);
			 };

$('#search').delayKeyup(function(el){
     
	// alert(el.val());
	 var q = el.val();
			var user_id="<?php echo $_SESSION['SESS_MEMBER_ID']; ?>";
			var field_name=$('#field_name').val();
			var input="input="+q+"&user_id="+user_id+"&field_name="+field_name;
			
			$('#result_order_details').fadeOut('');
			
				$.get("order_search_result.php?"+input, function(data){
					if(q){
						$("#search_result").html(data);
						$('#result_order_details').fadeIn();
					} else {

						$("#search_result").html("");
						
					}
				});
	 
	 
	  },1500);
			
			$('#srf_no').change(function(){
			//$('body').on('change','#srf_no',function(){	
				var input=$(this).val();
				console.log(input);
						$('#sample_approval').val('');
					$('#sample_remarks').val('');
					$.ajax({
						url:'ajax_srf_no.php',
						type:'POST',
						data: {name:input},
						 beforeSend:function(){
									 $('#msg').show();
									 $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');
									 
								 },
						dataType:'json',
						success:function(data){
						 if(data!=null){
						
							var sample_order_id= data.sample_order_id;
							var approval_status= data.approval;
							var rremarks='';
							var rremarks1=data.remarks;
							var rremarks2=data.remarks2;
							var rremarks3=data.remarks3;
							if(rremarks1!=null && rremarks1!='' ){
								rremarks=rremarks+" (1) "+rremarks1;
							}
							if(rremarks2!=null && rremarks2!='' ){
								rremarks=rremarks+" (2) "+rremarks2;
							}
							if(rremarks3!=null && rremarks3!='' ){
								rremarks=rremarks+" (3) "+rremarks3;
							}
							if(approval_status==null){
								approval_status='';
							}
							$('#sample_approval').val(approval_status);
							$('#sample_remarks').val(rremarks);
							$('#sample_order_id_show').html(sample_order_id);
						
						var sql=$('#sql').val();
						console.log(sql);
						if($('#sql').val()=='order_submit'){
					
							if($('#material_from_srf').is(':checked')==true){
										
									$('#upper_leather_1').val(data.upper_Leather_1);
									$('#upper_leather_2').val(data.upper_Leather_2);
									$('#upper_leather_3').val(data.upper_Leather_3);
									$('#upper_leather_4').val(data.upper_Leather_4);
									$('#upper_leather_5').val(data.upper_Leather_5);
									
									$('#lining').val(data.lining_1);
									$('#lining2').val(data.lining_2);
									
									$('#apex_sales_part').val(data.apex_sales_part);
									$('#old_apex_aritcle').val(data.old_apex_aritcle);
									$('#last').val(data.last);
									
									
									$('#socks').val(data.socks);
									$('#outsole_article').val(data.sole);
								}
							
						else{
							$('#sample_approval').val('');
							$('#sample_remarks').val('');
							
							
							$('#upper_leather_1').val('');
								$('#upper_leather_2').val('');
								$('#upper_leather_3').val('');
								$('#upper_leather_4').val('');
								$('#upper_leather_5').val('');
								
								$('#lining').val('');
								$('#lining2').val('');
								
								$('#socks').val('');
								$('#outsole_article').val('');
							

						}
						}
						}
					}
					});
				
			});
			
			$('#material_from_srf').change(function(){
				if($(this).is(':checked')==true){
					var input=$('#srf_no').val();
					$.ajax({
						url:'ajax_srf_no.php', // get data from sample
						type:'POST',
						data: {name:input},
						dataType:'json',
						 beforeSend:function(){
									 $('#msg').show();
									 $('#msg').html('<i class="fa fa-spinner fa-spin fa-2x text-center"></i> Loading....');
									 
								 },
						success:function(data){
							 $('#msg').hide();
						 if(data!=null){
						
							$('#upper_leather_1').val(data.upper_Leather_1);
							$('#upper_leather_2').val(data.upper_Leather_2);
							$('#upper_leather_3').val(data.upper_Leather_3);
							$('#upper_leather_4').val(data.upper_Leather_4);
							$('#upper_leather_5').val(data.upper_Leather_5);
							
							$('#lining').val(data.lining_1);
							$('#lining2').val(data.lining_2);
							
							$('#apex_sales_part').val(data.apex_sales_part);
							$('#old_apex_aritcle').val(data.old_apex_aritcle);
							$('#last').val(data.last);
							
									
							$('#socks').val(data.socks);
							$('#outsole_article').val(data.sole);
						}else{
							$('#upper_leather_1').val('');
							$('#upper_leather_2').val('');
							$('#upper_leather_3').val('');
							$('#upper_leather_4').val('');
							$('#upper_leather_5').val('');
							
							$('#lining').val('');
							$('#lining2').val('');
							
							$('#socks').val('');
							$('#outsole_article').val('');
						
						}
						}
					});
				}else{
				
					$('#upper_leather_1').val('');
							$('#upper_leather_2').val('');
							$('#upper_leather_3').val('');
							$('#upper_leather_4').val('');
							$('#upper_leather_5').val('');
							
							$('#lining').val('');
							$('#lining2').val('');
							
							$('#socks').val('');
							$('#outsole_article').val('');
				}
				
			
			});

			
			$('#article').change(function(){
					var src = $(this).val();
					$("#last").val(src);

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
				

			
			$('body').on("focusout","#apex_sales_part",function(){
					var src = $(this).val();
					$("#last").val(src);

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
								var lseason= data.seasonoflast;
								$("#old_apex_aritcle").val(x);
								$("#last").val(y);
								$("#season_of_last").val(lseason);
								//console.log(lseason);
								
							  } 
							  
							});	
							
							// Group Check
							
							var season= $("#season").val();
							var season_year= $("#season_year").val();
							var s=season+season_year;
							
							//var s=$('#current_season').val();
								if(s==""){
																alert("To get Group suggestion, please select Season first");
																	}else{
							$.ajax({
								url:"include/season.php",
								type:"POST",
								data:{token:"article_group_check",article:src, current_season:s},
								success:function(result){
									var x= $.trim(result);
									document.getElementById('group_no').value=x;
									console.log(x);
								}
								
							})
																	}
						
				});
				
			

			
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
				
				
				$('#cust_po_date').datepicker({
                    format: "yyyy-mm-dd"
                }).on('changeDate', function() {
					 $('#cust_po_date')[0].focus();
					 $(this).datepicker("hide");
					 $('#cd_date').val($(this).val());
					 
					 var po_date=$(this).val();
					 
					season_cal(po_date)	
		
					 
				});

			function season_cal(po_date){
				
					var year = parseInt((po_date.substr(2,4)));
					var month = parseInt((po_date.substr(5,2)));
						if(month>3 && month<10){
							var season="AW";
						}else{
							var season="SS";
						}
						
						if(month>9 && month<=12){
							year=year+1;
						}
					var totalSeason=season+year;
					
					$('#ord_season').val(season);
					$('#ord_season_year').val(year);
					
			}
				

	
	$('#cust_po_date').on('change',function(){
		var po_date=$(this).val();
		console.log(po_date);
		
		//var year = po_date.substr(0,4);
		//var month = po_date.substr(5,2);
		//console.log(year);
		//console.log(month);
		
	});
				
				
				
				$('#cust_po_date').keypress(function(event){
				if(event.keyCode == 9 || event.keyCode==13)
				  $( '#cust_po_date' ).datepicker('hide');
				$('#cd_date').val($(this).val());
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
						$("#apex_code").val(src);
						$.ajax({
							url:'ajax_cust.php',
							type:'POST',
							data:{name:src},
							dataType:'json',
							success:function(data){
								if(data){
						
									var agent=data.agent_responsible;
									var currency=data.currency;
									var size_region=data.size_region;
									var sample_cat=data.sample_cat;
									$('#agent_responsible').val(agent);
									$('#currency').val(currency);
									$('#sample_cat').val(sample_cat);
									
									if($('#size_region1').val()==size_region){
										$("#size_region1").prop("checked", true)
									}
									if($('#size_region2').val()==size_region){
										$("#size_region2").prop("checked", true)
									}
								}
							}
						});
						
						});
				$('#cust_name').change(function(){
						 var src = $(this).val();
						$("#cust").val(src);
						$("#apex_code").val(src);
						
						$.ajax({
							url:'ajax_cust.php',
							type:'POST',
							data:{name:src},
							dataType:'json',
							success:function(data){
								if(data){
						
									var agent=data.agent_responsible;
									var currency=data.currency;
									var size_region=data.size_region;
									var sample_cat=data.sample_cat;
									$('#agent_responsible').val(agent);
									$('#currency').val(currency);
									$('#sample_cat').val(sample_cat);
									
									if($('#size_region1').val()==size_region){
										$("#size_region1").prop("checked", true)
									}
									if($('#size_region2').val()==size_region){
										$("#size_region2").prop("checked", true)
									}
								}
							}
						});
						
						
						});
				
				
				$('#order_type').change(function(){
					 var src = $(this).val();
						
						if($(this).val() =="REPEAT" || $(this).val() =="REPEAT WITH MODIFICATION"){
							
						$('#pre_shop_order_ref').attr('required', true);	
							alert("Previous Shop order Ref. No is required.");
						  }else{
						  $('#pre_shop_order_ref').attr('required', false);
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
					
				var rowid=3;
				
					$('#cmd_add_row').on('click',function(){
		
		 var newrow='<tr id="row_add'+rowid+'">	<td>		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="carton_qty[]" id="carton_qty" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td></td>	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<a id="'+rowid+'" onclick="myFunctionRemoveRow(this)" class="drop"><img src="images/b_drop.png"></a> </td></tr>';
		 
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
			 alert(row);
			 $(row).remove();
			 $('#ass_code0').focus();
			 }
		
		});
		
		
		
		$('#ass_tbl').focusout(function() {
	//	$('#ass_tbl').on('change', function() {
	//	$('.qty_pa').on('change', function() {
					
					var abid=0;
					var rowid="";
					 
					
					$("#ass_tbl tr").each(function() {	
						
							row_total = 0;
						
							var x="#carton_qty"+abid;
							var y="#pair_per_carton"+abid;
							var z="#pair_qty"+abid;
							var pair=0;
							var t=0;

							pair=$(".total :input:text",this).val();
							
							$("td:not(.total, .pair, .pair_qty, .input-small) input:text",this).each(function() {
								
								row_total += Number($(this).val());
							  
							}); 
							$(".pair :input:text",this).val(row_total);
							
							t=pair*row_total;

							$(".pair_qty :input:text",this).val(t);
	
							 abid++;
						});
					
					
				
				});
		
		
		/// calculate total
/* 		
		$('#openBtn').click(function(){
			$('.modal-body').load('/render/62805',function(result){
				$('#myModal').modal({show:true});
			});
		});
 */
		
		
		/*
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
*/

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

	/**
function myFunctionRemoveRow(ele)
{
	var r= confirm("Do you want to remove this row?");
	if(r==true){
	 var id = ele.id;
	 //id=id-1;
	 var row="#add_row"+id;
	 $(row).remove();
	 $('#ass_code0').focus();
	 }
}
**/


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
			
				


	
	-->
	
	
	</script>
	
	