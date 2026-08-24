
$("document").ready(function () {

	$("#knife_status_update_form").modal("show");
	
	
$("body").on("change","#apex_sales_part",function(){
	var article=$(this).val();
	
	$.ajax({
		url:base_url+"basic/apex_sales_part/apex_sales_part_details_json",
		data:{apex_sales_part:article},
		dataType:'json',
		success:function(result){
			console.log(result);
			if(result){
				$("#Last").val(result[0].Last)
				$("#knife_status").val(result[0].knife_status);
			}			
		}
	})
});



});