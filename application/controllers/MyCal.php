<?php

class MyCal extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->database();
	}

	function display($year = null, $month = null){
		$this->load->model('MyCalendar');
		$data['calendar']=$this->MyCalendar->generate_cal($year, $month);
		$cal_data=array(
				15=>'foo',
				17=>'bar'
			);
		$this->load->view('calendar',$data,$cal_data);
	}

}