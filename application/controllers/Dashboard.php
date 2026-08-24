<?php

class Dashboard extends CI_Controller {
    //put your code here

	  public function __construct() {
        parent::__construct();
        $this->load->library('session');

        $this->load->model('dashboard_m');

        if (!$this->session->userdata('isLoggedIn')) {
            redirect('/login/show_login');
        }       
    }


	function index(){
        $this->load->view('header');

        $user_id=$this->session->userdata('SESS_MEMBER_ID');
        $data['area']=$this->session->userdata('SESS_AREA');
        $data['user_id']=$user_id;
        
        $data['release_list']=$this->dashboard_m->list_for_order_release($user_id);
        $data['spec_submit_list']=$this->dashboard_m->list_for_spec_submit($user_id);
        //$data ['srf_pending_for_receive']=$this->dashboard_m->srf_pending_for_receive();
		$data['changed_mdl_order_list']="";//$this->dashboard_m->changed_mdl_order_list($user_id);
        $season=$this->dashboard_m->current_season();
        $data['current_season']=$season[0];

        $data ['om_srf_receive_pending_form_others']=$this->dashboard_m->om_srf_receive_pending_form_others();
           
        $data['om_order_summary']= $this->dashboard_m->OM_summary($season[0]['season'],$season[0]['season_year']);
        $data['partial_bom_complete_list'] = $this->dashboard_m->partial_bom_complete_list();
         $this->load->view('Dashboard', $data);

        $script['scripts_to_load'] = array('Dashboard.js');
        $this->load->view('footer', $script);
    }
    function om_order_summary(){
        $season="SS";
        $season_year=17;
        if(isset($_GET['season']) && isset($_GET['season_year'])){
            $season=$_GET['season'];
            $season_year=$_GET['season_year'];
        }
        $this->load->library('table');
        $tmpl = array ( 'table_open'  => '<table class="table table-bordered table-condensed table-splited">' );
        $this->table->set_template($tmpl);
        $this->table->set_heading('Year', 'Month', 'Total Order', 'Spec Qty', 'Spec Pending', 'Sample Appr','Sample Appr Pending', 'Spec with IB', 'Spec with OM', 'BOM Pending', 'Planned', 'Released');
        $result=$this->dashboard_m->OM_summary($season,$season_year,"test");
       echo  $this->table->generate($result);
        
    }


    
    function srf_receive(){

         $this->load->view('header');

        $user_id=$this->session->userdata('SESS_MEMBER_ID');
        $data['area']=$this->session->userdata('SESS_AREA');
        $data['user_id']=$user_id;
        
        $season=$this->dashboard_m->current_season();
        $data['current_season']=$season[0];

        $data ['om_srf_receive_pending_form_others']=$this->dashboard_m->om_srf_receive_pending_form_others();
        
       //  $this->load->view('srf_receive', $data);
       

    // ✅ Now load one combined view
       // $this->load->view('dashboard', $data);
       $this->load->view('srf_receive', $data);

        $script['scripts_to_load'] = array('Dashboard.js');
        $this->load->view('footer', $script);

    }

//     function partial_bom_complete_list(){

//         $this->load->view('header');

//        $user_id=$this->session->userdata('SESS_MEMBER_ID');
//        $data['area']=$this->session->userdata('SESS_AREA');
//        $data['user_id']=$user_id;
       
//        $season=$this->dashboard_m->current_season();
//        $data['current_season']=$season[0];
//        $data['partial_bom_complete_list'] = $this->dashboard_m->partial_bom_complete_list();
//       // $data['partial_bom_complete_list'] = $this->dashboard_m->partial_bom_complete_list();
//        $this->load->view('Dashboard', $data);

//        // $script['scripts_to_load'] = array('Dashboard.js');
//         //$this->load->view('footer', $script);

//    }

   
}
