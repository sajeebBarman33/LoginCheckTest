<?php

/*
 * Dynmic_menu.php
 */

class Dynamic_menu {

    private $ci;            // para CodeIgniter Super Global Referencias o variables globales
    public $menus = array();
    public $prev=array();
    public $m;
    
    function __construct() {
        $this->ci = & get_instance();    // get a reference to CodeIgniter.
        
        $this->m = $this->ci->session->userdata('MENU');

        if (count($this->m) > 0) {
            foreach ($this->m as $val) { // Get Menu 		
                $this->prev[] = $val;
            }
            
   
        }
    }

    function cmenu() {

        $sql = "SELECT id, label,parent, link, sort  FROM tbl_menu";

        $query = $this->ci->db->query($sql);

        foreach ($query->result_array() as $row) {
            // Creates entry into items array with current menu item id ie. $menu['items'][1]
            $menu['items'][$row['id']]['id'] = $row['id'];
            $menu['items'][$row['id']]['label'] = strtoupper($row['label']);
            $menu['items'][$row['id']]['link'] = base_url().$row['link'];
            $menu['items'][$row['id']]['parent'] = $row['parent'];
            // Creates entry into parents array. Parents array contains a list of all items with children
            $menu['parents'][$row['parent']][] = $row['id'];
        }
        echo $this->buildMenu(0, $menu, 0, $this->prev);
        
            
    }

    function buildMenu($parent, $menu, $position, $mnu) {

        $html = "";
//        echo '<pre>';
//        print_r($menu);   
//        print_r($mnu);
//        echo '</pre>';
        if (isset($menu['parents'][$parent])) {

            if ($position == 0) {
                $html .= '<div class="nav-collapse">';
                $html .= '<ul class="nav">';
            } else {
                $html .='<ul class="dropdown-menu">';
            }
            foreach ($menu['parents'][$parent] as $itemId) {
                if (!isset($menu['parents'][$itemId])) {
                      //  $html .= "<li ><a href='" . $menu['items'][$itemId]['link'] . "'>" . $menu['items'][$itemId]['label'] . "</a></li> ";
                
                    if (in_array($menu['items'][$itemId]['id'], $mnu)) //privilege check
                        $html .= "<li ><a href='" . $menu['items'][$itemId]['link'] . "'>" . $menu['items'][$itemId]['label'] . "</a></li> ";
                }
                if (isset($menu['parents'][$itemId])) {
                    if ($position == 0) {
                        if (in_array($menu['items'][$itemId]['id'], $mnu)) //privilege check
                            $html .= '<li class="dropdown"><a data-toggle="dropdown" class="dropdown-toggle" href="#">' . $menu['items'][$itemId]['label'] . '<b class="caret"></b></a>';
                    }else {
                        
                        if (in_array($menu['items'][$itemId]['id'], $mnu)) //privilege check
                            $html .= '<li class="dropdown-submenu"><a tabindex="-1" href="#">' . $menu['items'][$itemId]['label'] . '</a> ';
                    }

                    $html .= $this->buildMenu($itemId, $menu, 1, $this->prev);

                    if (in_array($menu['items'][$itemId]['id'], $mnu)) //privilege check
                        $html .= "</li>";
                }
            }
            $html .= "</ul> ";
        }
        return $html;
    }

}

// ------------------------------------------------------------------------
// End of Dynamic_menu Library Class.
// ------------------------------------------------------------------------
/* End of file Dynamic_menu.php */
/* Location: ../application/libraries/Dynamic_menu.php */
?>
