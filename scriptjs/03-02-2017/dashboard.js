
$("document").ready(function () {
var cur_dt = new Date();


$("body").on("change","#ssn",function(){
	console.log($(this).val());
load_data();
});


$("body").on("change","#ssn_year",function(){
	console.log($(this).val());
load_data();
});
function load_data(){

var season=$("#ssn").val();
var season_year=$("#ssn_year").val();

$.ajax({
	type:"GET",
	url: base_url + "dashboard/om_order_summary",
	data:{season:season, season_year:season_year},
	beforeSend:function(){
		$("#om_order_summary").html("Loading - - - ");
	},
	success:function(result){
		
			$("#om_order_summary").html(result);
	}
})

}

});