<!DOCTYPE HTML>
<html>
<head>

<link href="css/bootstrap.min.css" rel="stylesheet">


<script src="js/jquery.js"></script>
</head>
<style>
.i {
    width: 500px;
    height: 150px;
    overflow: scroll;
}
</style>
<body>
<div class="container">
 <div class="hero-unit i" id="my-area" >
 <h2>test abid</h2>
 <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p> <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p> <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p> <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p> <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p> <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p> <p>
	ajs;dfjadskl asdlfj;lsadj flassldf asdjflkasddfkj;asdjfwopieur.vxznsaeoriwu
	lashfdsfflkhaslkfjasd
	a;jasdlkjals
	sdf;a'dsf asdofh as;dfask jfashpqwyr oasjasdh
 </p>
 </div>
 </div>
 <DIV class="Classname" id="top">a </div>
 
</body>


<script type="text/javascript">
		 $(function(){	

    var height = 0;
    function scroll(height, ele) {
        this.stop().animate({ scrollTop: height }, 1000, function () {            
            var dir = height ? "top" : "bottom";
            $(ele).html("scroll to "+ dir).attr({ id: dir });
        });
    };
    var wtf = ('#my-area');
	
	height = height < wtf[0].scrollHeight ? wtf[0].scrollHeight : 0;
	scroll.call(wtf, height, this);
	
    $("#bottom, #top").click(function () {
		// apply effects and animations
			 height = height < wtf[0].scrollHeight ? wtf[0].scrollHeight : 0;
			scroll.call(wtf, height, this);
		
		 });   
    
  </script>


<?php

$start=0;
$end=10;

$i=0;

/* for($i=0;$i<=$end;$i++){
	echo $i;
	if($i==$end){
		echo "<hr />";
		for($i;$i>=$start;$i--){
			echo $i;	
		}
	}
} */

?>