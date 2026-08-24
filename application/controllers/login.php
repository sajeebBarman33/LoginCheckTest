<?php

class login extends CI_Controller {

    function __construct(){
        parent::__construct();
         $this->load->library('session');
         $this->load->model('user_m');

    }

    function index() {
       
        if( $this->session->userdata('isLoggedIn') ) {
            redirect('./inspection/inhouse/');
        } else {
            $this->show_login(false);
        }
    }

    function login_user() {
        // Create an instance of the user model
        $this->load->model('user_m');

        // Grab the email and password from the form POST
        $email = $this->input->post('loginname');
        $pass  = $this->input->post('mypassword');

        //Ensure values exist for email and pass, and validate the user's credentials
        if( $email && $pass && $this->user_m->validate_user($email,$pass)) {
            // If the user is valid, redirect to the main view
            redirect('/inspection/inhouse/');
        } else {
            // Otherwise show the login screen with an error message.
            $this->show_login(true);
        }
    }

    function show_login( $show_error = false ) {
        $data['error'] = $show_error;

        $this->load->helper('form');
        $this->load->view('login',$data);
       
    }
	
		 function login_check() {
    	// Create an instance of the user model
    	$this->load->model('user_m');
    	
    	// Grab the email and password from the form POST
    	$email = $this->input->post('loginname');
    	$pass  = $this->input->post('mypassword');
    	
    	//Ensure values exist for email and pass, and validate the user's credentials
    	if( $email && $pass && $this->user_m->validate_user($email,$pass)) {
    		echo 1;
    	} else {
    		echo 0;
    	}
    }

    function logout_user() {
      $this->session->sess_destroy();
      //Start session
	session_start();
	
	//Unset the variables stored in session
	unset($_SESSION['SESS_MEMBER_ID']);
	unset($_SESSION['SESS_FIRST_NAME']);
	unset($_SESSION['SESS_LAST_NAME']);
	
	unset($_SESSION['SESS_MEMBER_ID']);
	unset($_SESSION['SESS_NAME']);
	unset($_SESSION['SESS_EMAIL']);
	unset($_SESSION['SESS_PREVELIGE']);
	unset($_SESSION['SESS_AREA']);
	unset($_SESSION['prevFormID']);

     // $this->index();
	  
	  redirect('http://'. $_SERVER["SERVER_NAME"].'/oms_login/', 'refresh');
    }

    function showphpinfo() {
        echo phpinfo();
    }


}
