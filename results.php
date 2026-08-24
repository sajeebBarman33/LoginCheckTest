<?php 

//SEPARATES THE ENTIRE SEARCH TERM INTO KEYWORDS
//$t = trim(eregi_replace(" +", " ", $_GET["q"]));
//$x = explode(" ", $t);

$t=trim($_GET["top"]);
$emp=trim($_GET["q"]);

if(strlen($emp)<4){
$limit=10;
}else{
$limit=30;
}


require("include/connection.php");
	// Select Data From Table
$query="SELECT * FROM contact where status=1 and (CONCAT(name,department,desig) LIKE '%$emp%') ORDER BY id asc limit 0,$limit";
	
	$result = mysql_query($query);
	
     		if (mysql_num_rows($result) > 0) {
			
				echo '<div style="width:auto; height: 400px; overflow-y: scroll;" class="hero-unit">';
				echo '<div class="row-fluid">';
				echo '<h4 align="right">Search Result</h4>';
        		while ($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
		   		  $nid = $row['id'];
				  $sl=$nid;
				  $sl=$sl+1;
				  
				  $employeecode=stripslashes($row['employeecode']);
				  $name=stripslashes($row['name']);
				  $desig=stripslashes($row['desig']);
				  $department=stripslashes($row['department']);
				  $email=stripslashes($row['email']);
				  $intercom=stripslashes($row['intercom']);
				  $mobile=stripslashes($row['mobile']);
				  $status=stripslashes($row['status']);
       			  				  
				  $stus=($status > 0 ? 'Active' : 'inactive');
				  
		         // $bgcolor = ($tr++ %2 ? "#2564d8" : "#1b763a");
                  echo '<div class="table">';
				  
				  echo '<h2>'.$name.'</h2>';
				  echo '<p>'.$desig.'</p>';
				  			   
				  //echo '<br />Employee Code: '.$employeecode;
				  echo 'Department: '.$department;
				  echo '<br />Email: '.$email;
				  echo '<br /> Intercom :'.$intercom;
				  echo '<br /> mobile: '.$mobile. '<br />';
				  echo '</div>';
				
		        }
	

    //SHOWS PAGINATION IN HTML
}else{
echo'<div class="alert alert-alert"><button type="button" class="close" data-dismiss="alert">&times;</button> <strong><i>Sorry!! </i></strong> No result found in name like <strong><i>'.$emp.'</i></strong>. </div>';

}

		echo "</div>";
?>