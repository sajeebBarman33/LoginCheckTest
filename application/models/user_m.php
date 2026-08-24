<?php

class user_m extends CI_Model {

    var $details;

    function validate_user($login_id, $password) {
        // Build a query to retrieve the user's details
        // based on the received username and password
        //$qry="SELECT * FROM tbl_user WHERE user_id='$login' AND user_pass='".md5($password)."'";
        $this->db->from('tbl_user');
        $this->db->where('user_id', $login_id);
        $this->db->where('user_pass', md5($password));
        $login = $this->db->get()->result();

        // The results of the query are stored in $login.
        // If a value exists, then the user account exists and is validated
        if (is_array($login) && count($login) == 1) {
            // Set the users details into the $details property of this class
            $this->details = $login[0];
            // Call set_session to set the user's session vars via CodeIgniter
            $this->set_session();
            // Menu Add into an session array
            $this->menu_prive($login_id);
            return true;
        }

        return false;
    }

    function set_session() {
        // session->set_userdata is a CodeIgniter function that
        // stores data in CodeIgniter's session storage.  Some of the values are built in
        // to CodeIgniter, others are added.  See CodeIgniter's documentation for details.
        $this->session->set_userdata(array(
            'SESS_MEMBER_ID' => $this->details->user_id,
            'SESS_NAME' => $this->details->user_name,
            'SESS_EMAIL' => $this->details->user_email,
            'SESS_PREVELIGE' => $this->details->user_level,
            'SESS_AREA' => $this->details->user_area,
            'prevFormID' => 'test',
            'isLoggedIn' => true
                )
        );
      
    }

    function menu_prive($login_id) {
        $ar = array();
        $this->db->select('MENU');
        $this->db->from('tbl_menu_previlize');
        $this->db->where('user_id', $login_id);
        $menu = $this->db->get()->result();

        foreach ($menu as $key) {
            $ar[] = $key->MENU;
        }
        $this->session->set_userdata(array('MENU' => $ar));
        session_write_close();
    }

    function create_new_user($userData) {
        $data['firstName'] = $userData['firstName'];
        $data['lastName'] = $userData['lastName'];
        $data['teamId'] = (int) $userData['teamId'];
        $data['isAdmin'] = (int) $userData['isAdmin'];
        $data['avatar'] = $this->getAvatar();
        $data['email'] = $userData['email'];
        $data['tagline'] = "Click here to edit tagline.";
        $data['password'] = sha1($userData['password1']);

        return $this->db->insert('user', $data);
    }

    public function update_tagline($user_id, $tagline) {
        $data = array('tagline' => $tagline);
        $result = $this->db->update('user', $data, array('id' => $user_id));
        return $result;
    }

    private function getAvatar() {
        $avatar_names = array();

        foreach (glob('assets/img/avatars/*.png') as $avatar_filename) {
            $avatar_filename = str_replace("assets/img/avatars/", "", $avatar_filename);
            array_push($avatar_names, str_replace(".png", "", $avatar_filename));
        }

        return $avatar_names[array_rand($avatar_names)];
    }

    public function users($user_id="",$user_area=""){
        $this->db->from('tbl_user');
        if($user_id!="")
        $this->db->where('user_id', $user_id);
        if($user_area!="")
        $this->db->where('user_area', $user_area);
        
        return $login = $this->db->get ()->result_array ();
        
    }

}
