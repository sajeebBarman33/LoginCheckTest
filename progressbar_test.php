
<!DOCTYPE html>

<html  lang="en">
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

		<meta charset="utf-8">
		<link href="css/bootstrap.css" rel="stylesheet">

<script type="text/javascript" src="js/jquery.js"></script>		

		<script src="js/bootstrap.js"></script>

<div class="progress progress-striped" id="progressouter">
   <div class="bar" id="progressbar"></div>
</div>
		


<?php


echo '<div id="progress" class="progress" style=" height:20px;border:1px solid:#000000;">
<div class="bar" style="width: 0%;"></div>
</div>';
		echo '<div id="information" style=" font: bold; color:#c6c6c6; margin-top:-20px;"></div>';
		
		
		$total=500;
		
		
		
	for ($i = 0; $i <=$total;$i++) {
	   	
				$percent = intval(($i*100)/$total)."%";
				echo '<script language="javascript"> document.getElementById("progress").innerHTML="<div style=\"width:'.$percent.';height:20px;background-color:gray;\">&nbsp;</div>";';
				echo 'document.getElementById("information").innerHTML= " '.$i.' ....";	</script>';
				if(usleep(1000)!=0)
				{
				echo "sleep failed script terminating"; 
				break;
				}
				
				?>
					<script type="text/javascript">

						$(function(){
							$("#progressbar").css({ width: "<?php echo $percent; ?>;"});
							
							$('.bar').animate({ width: "<?php echo $percent; ?>;" });
							console.log("<?php echo $percent; ?>");
						});
						
						</script>
				<?php
				
				
			flush();
			ob_flush();
		}

?>