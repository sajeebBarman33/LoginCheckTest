<?php
	require_once('admin/auth.php');
?>

<!DOCTYPE html>

<html class=" js flexbox canvas canvastext webgl no-touch geolocation postmessage websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers applicationcache svg inlinesvg smil svgclippaths" lang="en"><!--<![endif]--><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

		<meta charset="utf-8">

		<!-- Use the .htaccess and remove these lines to avoid edge case issues -->
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

		    <title>Apex Footwear Limited</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		
		<link href="css/bootstrap.css" rel="stylesheet">	
		<link href="css/bootstrap-responsive.css" rel="stylesheet">
		
		<link href="plugins/select2/select2.css" rel="stylesheet">
		
		<link rel="stylesheet" href="css/style.css">
		
		<link rel="stylesheet" href="css/tree_style.css">
		
		<link href="font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">

		
		<script type="text/javascript" src="js/jquery.js"></script>
		
		<script type="text/javascript" src="js/bootstrap-typeahead.js"></script> 
		
		<script type="text/javascript" src="js/jquery.battatech.excelexport.js"></script> 
		
				
		<script type="text/javascript" src="plugins/select2/select2.min.js"></script>
		
		<script type="text/javascript" src="plugins/morris/morris.js"></script> 
		<script src="js/bootstrap.js"></script>

<?php
/* 
$conn = mysql_connect("localhost", "root", "");

if (!$conn) {
    echo "Unable to connect to DB: " . mysql_error();
    exit;
}

if (!mysql_select_db("project1")) {
    echo "Unable to select mydbname: " . mysql_error();
    exit;
}
// Select all entries from the menu table
$result=mysql_query("SELECT id, label, link, parent FROM menu ORDER BY parent, sort, label");
// Create a multidimensional array to conatin a list of items and parents
$menu = array(
    'items' => array(),
    'parents' => array()
);
// Builds the array lists with data from the menu table
while ($items = mysql_fetch_assoc($result))
{
    // Creates entry into items array with current menu item id ie. $menu['items'][1]
    $menu['items'][$items['id']] = $items;
    // Creates entry into parents array. Parents array contains a list of all items with children
    $menu['parents'][$items['parent']][] = $items['id'];
} */

 
 // Menu builder function, parentId 0 is the root
 //print_r($_SESSION['MENU']);
$mnu=array();
	foreach ($_SESSION['MENU'] as $val){ // Get Menu 
		
		$mnu[]=$val;
	
	}

 
function buildMenu($parent, $menu,$position,$mnu)
{
   $html = "";
   
   if (isset($menu['parents'][$parent]))
   {
	   
				if($position==0)
				{
					$html .= '<div class="nav-collapse">';
					$html .= '<ul class="nav">';
				}else{
					$html .='<ul class="dropdown-menu">';
				} 				
				   foreach ($menu['parents'][$parent] as $itemId)
				   {
					  if(!isset($menu['parents'][$itemId]))
					  {
						  if(in_array($menu['items'][$itemId]['id'],$mnu)) //privilege check
						 $html .= "<li ><a href='".$menu['items'][$itemId]['link']."'>".$menu['items'][$itemId]['label']."</a></li> ";
					  }
					  if(isset($menu['parents'][$itemId]))
					  {
						 if($position==0)
								{
									if(in_array($menu['items'][$itemId]['id'],$mnu)) //privilege check
									 $html .= '<li class="dropdown"><a data-toggle="dropdown" class="dropdown-toggle" href="#">'.$menu['items'][$itemId]['label'].'</a> ';
									 
								}else{
									 if(in_array($menu['items'][$itemId]['id'],$mnu)) //privilege check
									 $html .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">'.$menu['items'][$itemId]['label'].'</a> ';									
								} 		 
													
						 $html .= buildMenu($itemId, $menu,1, $mnu);
						 
						  if(in_array($menu['items'][$itemId]['id'],$mnu)) //privilege check
						 $html .= "</li>";
						 
						
					  }
				   }
       $html .= "</ul> ";
	 
   }
   return $html;
}




 require('admin/connection.php');

$query="SELECT id, label, link, parent FROM tbl_menu ORDER BY parent, sort, label";

$rs=odbc_exec($conn_db,$query);

$menu = array(
    'items' => array(),
    'parents' => array()
);

while(odbc_fetch_row($rs)){
	
	    // Creates entry into items array with current menu item id ie. $menu['items'][1]
    $menu['items'][odbc_result($rs,'id')]['id']=odbc_result($rs,'id');
    $menu['items'][odbc_result($rs,'id')]['label']=odbc_result($rs,'label');
    $menu['items'][odbc_result($rs,'id')]['link']=odbc_result($rs,'link');
    $menu['items'][odbc_result($rs,'id')]['parent']=odbc_result($rs,'parent');
    // Creates entry into parents array. Parents array contains a list of all items with children
    $menu['parents'][odbc_result($rs,'parent')][] = odbc_result($rs,'id');
	
}

/*   echo '<pre>';
print_r($menu);

echo '</pre>'; */
 ?>
 		<nav class="navbar navbar-inverse">
			<div class="navbar-inner">
				<div class="container">
				<?php
				 echo buildMenu(0, $menu, 0, $mnu);
				?>
				
				<div id="top_menu_notification">
				</div>
				
				</div>
			</div>
		</nav>
		

		
<?php

/* echo '<div class="menu_list">';
echo buildMenuList(0,$menu);
echo '</div>';

function buildMenuList($parent, $menu)
{
   $html = "";
   
   if (isset($menu['parents'][$parent]))
   {
	   
					$html .= '<ul id="group">';
				
					foreach ($menu['parents'][$parent] as $itemId)
				   {
					  if(!isset($menu['parents'][$itemId]))
					  {
						 $html .= "<li ><input type='checkbox' name='child[]'><a href='#' >".$menu['items'][$itemId]['label']."</li> ";
					  }
					  if(isset($menu['parents'][$itemId]))
					  {	 $html .= '<li><a href="#" ><input type="checkbox" name="parent[]">'.$menu['items'][$itemId]['label'].'</a>';									
													
						 $html .= buildMenuList($itemId, $menu);
						 
						 $html .= "</li>";
						 
						
					  }
				   }
       $html .= "</ul> ";
	 
   }
   return $html;
} */


?>
