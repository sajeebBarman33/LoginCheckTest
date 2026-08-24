<!DOCTYPE HTML>
<html>

<script src="js/jquery.js"></script>
<body >
current date: <span id="cd"></span><br />
time to Alarm: <span id="al1"></span><br />
alarm Triggered: <span id="al1stat"> false</span><br />
<input type="time" value="12:59:01" name="time" id="time" />

</body>
<script language='javascript'>

var date1= $("#time").val();
var d= new Date(date1)
var  date2 = new Date();
//return (date1.getTime() < date2.getTime());

alert(date2.getTime());
alert(d);

var setAlarm1 = "14"; //14:00, 2:00 PM
var setAlramMin="31" // 1 - 59
var int1 = setInterval(function(){
    var currentHour = new Date().getHours();
    var currentMin = new Date().getMinutes();
    var currentSec = new Date().getSeconds();
    $('#cd').html(currentHour + ":" + currentMin + ":" +currentSec );
    $('#al1').html(setAlarm1 - currentHour + " hours");

    if(currentHour == setAlarm1 && setAlramMin==currentMin){
        $('#al1stat').html(" true");
        //clearInterval(int1);
        //call to function to trigger : triggerFunction();
		
		
		
    }
    
    },1000) //check time on 1s

	</script>