/**
 * Javascript
 * Basic Setup:Checking Area
 * file Name: insp_basic_checking_area.js
 */


$("document").ready(function () {
var form;
var	dialog = $( "#dialog-form" ).dialog({
		autoOpen: false,
		height: "auto",
		width: 350,
		modal: true,
		buttons: {
			Submit: checking_area,
			Cancel: function() {
				dialog.dialog( "close" );
			}
		}
		,close: function() {
			$("#name").val("");
		}
	});


function checking_area(){
	var token=$("#token").val();
	var area=$("#area").val();
	var sl=$("#sl").val();

	if(token!="" && area!=""){
			var url=base_url +"inspection/basic/checking_area_store";
		
		$.ajax({
				url: url,
				data:{token:token,sl:sl, area:area},
				success:function(result){
					alert(result);
					location.reload();
					}
				
			})
		}
	
}
/**
 * Add
 */
$( "#add_workmanship_check_area" ).on( "click", function() {
	$("#token").val("workmanship_check_area_add");
	$("#area").val("");
	dialog.dialog({title:"Workmanship Entry Form"} ).dialog("open");
});


$( "#add_material_check_area" ).on( "click", function() {
	$("#token").val("material_check_area_add");
	$("#area").val("");
	dialog.dialog({title:"Material Entry Form"} ).dialog("open");
});

/**
 * Edit
 */
$(".edit_workmanship").on("click",function(){

	var id=$(this).attr("id");
	var sl= id.replace("edit_workmanship_", "");
	var checking_area=$(this).closest("tr").find(".checking_area").html();
	
	$("#token").val("Workmanship_check_area_edit");
	$("#area").val(checking_area);
	$("#sl").val(sl);

	dialog.dialog({title:"Workmanship Edit Form"} ).dialog("open");
	
})

$(".edit_material_check").on("click",function(){

	var id=$(this).attr("id");
	var sl= id.replace("edit_material_check_", "");
	var checking_area=$(this).closest("tr").find(".checking_area").html();
	
	$("#token").val("material_check_area_edit");
	$("#area").val(checking_area);
	$("#sl").val(sl);

	dialog.dialog({title:"Material Edit Form"} ).dialog("open");
	
})

/**
 * Remove
 */
 $(".remove_workmanship").on("click",function(){

		var id=$(this).attr("id");
		var sl= id.replace("remove_workmanship_", "");
		var checking_area=$(this).closest("tr").find(".checking_area").html();

		var url=base_url +"inspection/basic/checking_area_remove";
		var conf= confirm("Do you want to remove checking area "+checking_area+"?");
		if(conf==true){
		$.ajax({
				url:url,
				data:{token:"Workmanship_check_area_remove",sl:sl},
				success:function(result){
					alert(result);
					location.reload();
					}
				

			})
		}
	})

	 $(".remove_material_check").on("click",function(){

		var id=$(this).attr("id");
		var sl= id.replace("remove_material_check_", "");
		var checking_area=$(this).closest("tr").find(".checking_area").html();

		var url=base_url +"inspection/basic/checking_area_remove";
		var conf= confirm("Do you want to remove checking area "+checking_area+"?");
		if(conf==true){
		$.ajax({
				url:url,
				data:{token:"material_check_area_remove",sl:sl},
				success:function(result){
					alert(result);
					location.reload();
					}
			})
		}
	})
})