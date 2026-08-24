<?php
class Basic extends CI_Controller {
	public function __construct() {
		parent::__construct ();
		$this->load->library ( 'session' );
		$this->load->model ( 'inspection/basic_m' );
		$this->load->model ( 'common_m' );
		if (! $this->session->userdata ( 'isLoggedIn' )) {
			redirect ( '/login/show_login' );
		}
	}
	public function checking_area_setup() {
		$this->load->view ( 'header' );
		
		$data ['material_chk_area'] = $this->basic_m->material_checking_area ();
		$data ['Workmanship_chk_area'] = $this->basic_m->Workmanship_checking_area ();
		
		$this->load->view ( 'inspection/material_checking_area', $data );
		$script ['scripts_to_load'] = array (
				'insp_basic_checking_area.js'
		);
		$this->load->view ( 'footer', $script );
	}
	/**
	 * Checking Area SAVE
	 */
	public function checking_area_store() {
		$token = $_GET ['token'];
		$area = $_GET ['area'];
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$sl=$_GET['sl'];
		$entry_date = date ( "Y-m-d" );
		
		$m = $this->basic_m->material_checking_area ( $area );
		$w = $this->basic_m->Workmanship_checking_area ( $area );
		
		if ($token == "material_check_area_add") {
			if (count ( $m ) == 0) {
				$m_data = array (
						'material_checking_area' => $area,
						'user_id' => $user_id,
						'entry_date' => $entry_date 
				);
				
				echo $result = $this->basic_m->material_checking_area_save ( $m_data );
			} else {
				echo "Area Already Exists.";
			}
		} else if ($token == "workmanship_check_area_add") {
			if (count ( $w ) == 0) {
				$m_data = array (
						'Workmanship_checking_area' => $area,
						'user_id' => $user_id,
						'entry_date' => $entry_date 
				);
				
				echo $result = $this->basic_m->Workmanship_checking_area_save ( $m_data );
			} else {
				echo "Area Already Exists.";
			}
		} else if ($token == "Workmanship_check_area_edit") {
			$m_data = array (
					'Workmanship_checking_area' => $area,
					'user_id' => $user_id,
					'entry_date' => $entry_date 
			);
			$data['m_data']=$m_data;
			$data['sl']=$sl;
			echo $result = $this->basic_m->Workmanship_checking_area_update( $data );
		} else if ($token == "material_check_area_edit") {
			$m_data = array (
					'material_checking_area' => $area,
					'user_id' => $user_id,
					'entry_date' => $entry_date 
			);
			$data['m_data']=$m_data;
			$data['sl']=$sl;
			echo $result = $this->basic_m->material_checking_area_update( $data );
		}
	}
	
	function checking_area_remove(){
		$token = $_GET ['token'];
		$user_id = $this->session->userdata ( 'SESS_MEMBER_ID' );
		$sl=$_GET['sl'];
		
		 if ($token == "Workmanship_check_area_remove") {
			$data['sl']=$sl;
			echo $result = $this->basic_m->Workmanship_checking_area_remove( $data );
		} else if ($token == "material_check_area_remove") {
			$data['sl']=$sl;
			echo $result = $this->basic_m->material_checking_area_remove( $data );
		}
	}
}