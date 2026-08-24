

<?php

include('season.php');

$mnu=array();
if(count($_SESSION['MENU'])>0){
	foreach ($_SESSION['MENU'] as $val){ // Get Menu 		
		$mnu[]=$val;	
	}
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
									 $html .= '<li class="dropdown"><a data-toggle="dropdown" class="dropdown-toggle" href="#">'.$menu['items'][$itemId]['label'].'<b class="caret"></b></a>';
									 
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

$query="SELECT id, label, link, parent FROM tbl_menu ORDER BY sort";

$rs=odbc_exec($conn_db,$query);

$menu = array(
    'items' => array(),
    'parents' => array()
);

while(odbc_fetch_row($rs)){
	
	    // Creates entry into items array with current menu item id ie. $menu['items'][1]
    $menu['items'][odbc_result($rs,'id')]['id']=odbc_result($rs,'id');
    $menu['items'][odbc_result($rs,'id')]['label']=strtoupper(odbc_result($rs,'label'));
    $menu['items'][odbc_result($rs,'id')]['link']=odbc_result($rs,'link');
    $menu['items'][odbc_result($rs,'id')]['parent']=odbc_result($rs,'parent');
    // Creates entry into parents array. Parents array contains a list of all items with children
    $menu['parents'][odbc_result($rs,'parent')][] = odbc_result($rs,'id');
	
}

 echo buildMenu(0, $menu, 0, $mnu);

?>