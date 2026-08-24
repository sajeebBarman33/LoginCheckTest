/*!
* View 	: Calendar Event Entry.
* Author 	: Mojjammal Shah
* Create	: 25-10-2016 
*/
$("document").ready(function () {
	var cur_dt = new Date();
	$.ajax({
		url: base_url + "inspection/insp_cale/events",
		dateType:'JSON',
		success:function(result){
			$('#calendar').fullCalendar({
				header: {
					left: 'prev,next today',
					center: 'title',
					right: 'month,basicWeek,basicDay'
				},
				defaultDate: cur_dt,
				navLinks: true,
				editable: false,
				eventLimit: true,
				events: result,
				eventColor: '#378006'
			});
		}
	})
});