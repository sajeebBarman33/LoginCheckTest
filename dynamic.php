<?php
if(isset($_POST)){
echo '<pre>';
print_r($_POST);
echo '</pre>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<script type="text/javascript" src="js/jquery.js"></script>
		<link href="css/bootstrap.css" rel="stylesheet">	
		<link rel="stylesheet" href="css/style.css">
		
<form method="post" >	
<button type="submit">Submit</button>	
		<a href="#" id="cmd_add_row"><img alt="" src="images/add.png" title="add"></a>
		
		
	<table id="ass_tbl" align="center">	
	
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
	require('admin/connection.php');
	require('include/function_common.php');
	$order_id=5437;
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
	<td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code<?php echo $pa_id; ?>" class="input-small" value="<?php echo $ass_code;?>" />	</td>
	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton<?php echo $pa_id; ?>" class="input-small" value="<?php echo $pair_per_carton; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	

	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa31; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa32; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa33; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa34; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa35; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa36; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa37; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa38; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa39; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa40; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa41; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa42; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa43; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa44; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa45; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa46; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa47; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48<?php echo $pa_id; ?>" class="qty_pa" value="<?php echo $qty_pa48; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty<?php echo $pa_id; ?>" class="input-small" value="<?php echo $carton_qty; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty<?php echo $pa_id; ?>" class="input-small" value="<?php echo $pair_qty; ?>" onkeypress="return isNumberKey(event)"/>	</td>
	
	</tr>
		
	<?php	
	$pa_id++;	
	} // packing assortment loop end
		
	?>

	</table>
	
	
	</form>
	
	<script>
	$(function(){
					var rowid=300;
			
		$('body').on('click','#cmd_add_row',function(){
			
		 var newrow='<tr id="add_row'+rowid+'"><td class="input-small">		<input required="required" type=text name="ass_code[]" id="ass_code" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td class="pair">		<input required="required" type=text name="pair_per_carton[]" id="pair_per_carton0" class="input-small" value="0" onkeypress="return isNumberKey(event)"/></td>	<td>		<input required="required" type=text name="qty_pa31[]" id="qty_pa_31" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa32[]" id="qty_pa_32" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa33[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa34[]" id="qty_pa_33" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa35[]" id="qty_pa_35" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa36[]" id="qty_pa_36" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa37[]" id="qty_pa_37" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa38[]" id="qty_pa_38" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa39[]" id="qty_pa_39" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa40[]" id="qty_pa_40" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa41[]" id="qty_pa_41" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa42[]" id="qty_pa_42" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa43[]" id="qty_pa_43" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa44[]" id="qty_pa_44" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td><td>		<input required="required" type=text name="qty_pa45[]" id="qty_pa_45" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa46[]" id="qty_pa_46" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa47[]" id="qty_pa_47" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td>		<input required="required" type=text name="qty_pa48[]" id="qty_pa_48" class="qty_pa" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td class="total">		<input required="required" type=text name="carton_qty[]" id="carton_qty0" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td class="pair_qty"><input required="required" type=text name="pair_qty[]" id="pair_qty0" class="input-small" value="0" onkeypress="return isNumberKey(event)"/>	</td>	<td><a href="#" id="'+rowid+'"  class="drop"> <img  src="images/b_drop.png"></a></td></tr>';
		 
		 $("table#ass_tbl tr:last").after(newrow);
				rowid++;
		});

		
		$('body').on('click','.drop', function(){
			var id = $(this).attr('id');
			var r= confirm("Do you want to remove this row?");
			if(r==true){
				 var row="#add_row"+id;
				 $(row).remove();
				 $('#ass_code0').focus();
			 }
		
		});
	
	$('#ass_tbl').focusout(function() {
	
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
		
	});
	</script>
	
<?
?>