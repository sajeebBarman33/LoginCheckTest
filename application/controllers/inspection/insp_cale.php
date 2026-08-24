<?php
/*
View 	: Calendar Event Entry.
Author 	: M.S. Mojjammal Hoque
Create	: 25-10-2016 
*/
class Insp_cale extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('inspection/inspection_m');
        $this->load->model('inspection/calender_model');
        $this->load->model('common_m');
        if (!$this->session->userdata('isLoggedIn')) {
            redirect('/login/show_login');
        }
    }

    function insp_cale_entry() {
        $data['customers'] = $this->calender_model->customer_list_user();
		$script['scripts_to_load'] = array('inspection_cal.js');
		$this->load->view('header');
        $this->load->view('inspection/insp_cale_entry', $data);
        $this->load->view('footer', $script);
    }

	function cale_event_save() { //calendar event entry
		$user_id = $_SESSION['SESS_MEMBER_ID'];
        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $this->common->message("Form Already Submitted");
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];
        $insp_id = $this->inspection_m->next_insp_id();
        
        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        $entry_date = date("Y-m-d");
        $all = array();
        $shoporders = array();
        $id = $this->input->post('order_id');
		$cust_code = $this->input->post('cust_code');
		$cust_name = $this->input->post('cust_name');
        $shop_orders = $this->input->post('shop_order_no');
        $cust_po_no = $this->input->post('cust_po_no');
        $totalqty = $this->input->post('totalqty');
		$ob_qty = $this->input->post('ob_qty');
		$ob_date = $this->input->post('ob_date');
		$date_end = $this->input->post('date_end');
		$date_type = $this->input->post('date_type');
		$status = 1;
        foreach ($id as $key => $val) {
            $shoporders[] = array(
				'order_id' => $val
            	, 'insp_id' => $insp_id
				, 'cust_code' => $cust_code[$key]
				, 'cust_name' => $cust_name[$key]
                , 'shop_order_no' => $shop_orders[$key]
                , 'cust_po_no' => $cust_po_no[$key]
                , 'totalqty' => $totalqty[$key]
				, 'ob_qty' => $ob_qty[$key]
				, 'insp_date' => $ob_date[$key]
                , 'user_id' => $user_id
				, 'date_typ' => $date_type
				, 'insp_date_end' => $date_end[$key]
				, 'entry_date' => $entry_date
				, 'status' => $status
				, 'extra_day' => $date_end[$key]
            	
            );
            $order_id = $val;
            $shop_order_no = $shop_orders[$key];
        }
        $all['orders'] = $shoporders;
		
		//print_r ($all);
		//die();
        $result = $this->calender_model->cal_events_insp_save($all);
        $this->common->message($result);
        redirect(base_url() . 'inspection/insp_cale/insp_cale_entry');
    }
	
	function cale_event_update() {
		$user_id = $_SESSION['SESS_MEMBER_ID'];
		$up_date = date("Y-m-d H:i:s");
		$update_by = $user_id . $up_date;
        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $this->common->message("Form Already Submitted");
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];
        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        
        $all = array();
        $event_update = array();
        $id = $this->input->post('event_id');
		$obs_qty = $this->input->post('obs_qty');
		$event_date = $this->input->post('event_date');
		$insp_date_end = $this->input->post('insp_date_end');
            $event_update [] = array(
                'id' => $id
				, 'ob_qty' => $obs_qty
				, 'insp_date' => $event_date
				, 'insp_date_end' => $insp_date_end
				, 'update_by' => $update_by
            );
        $all['cale_update'] = $event_update;
        $result = $this->calender_model->cal_events_insp_update($all);
        $this->common->message($result);
        redirect(base_url() . 'inspection/insp_cale/event_list');
    }
    
    function cale_event_update_remove() {
    	$event_id = $this->uri->segment('5');
    	$status = 0;
    	$all = array();
    	$event_update = array();
    	$event_update [] = array(
    			'id' => $event_id
    			, 'status' => $status
    	);
    	$all['cale_update'] = $event_update;
    	$result = $this->calender_model->cal_events_insp_remove($all);
    	$this->common->message($result);
    	redirect(base_url() . 'inspection/insp_cale/event_list');
    }

	function events(){
	 echo $this->calender_model->cal_events();
	}
	function insp_events_cale() { //3
	   $this->load->view('header');
		$script['scripts_to_load'] = array('moment.min.js','fullcalendar.min.js','calendar_custom.js');
		$this->load->view('inspection/insp_events_cale');
        $this->load->view('footer', $script);
    }

    function index() {
        $this->load->view('header');
        $script['scripts_to_load'] = array('inspection_cal.js');
        $this->load->view('footer', $script);
    }

	function cal_event_shop_oreder_list_multi_select() { //calender event entry
		$cust_code = $this->input->get('cust_code');
		$prefix = '';
		$custList = '';
		foreach ($cust_code as $code)
		{
			$custList .= $prefix . "'$code'";
			$prefix = ', ';
		}
        $data = array(
            'cust_code' => $cust_code = $custList,
			'date_type' => $date_type = $this->input->get('date_type'),
			'date_from' => $date_from = $this->input->get('date_from'),
			'date_to' => $date_to = $this->input->get('date_to')
        );
		//mojjammal
		if (($this->input->get('date_type') != Null) && ($this->input->get('date_from') != Null && $this->input->get('date_to') != Null)) {
			if ($this->input->get('date_type') == 'pd_date') {
				$data = "".$date_type." BETWEEN '".$date_from."' AND '".$date_to."' AND cust_code in (".$cust_code.") AND order_status = 1";
			} else {
				$data = "".$date_type." BETWEEN '".$date_from."' AND '".$date_to."' AND cust_code in (".$cust_code.") AND order_status = 1";
			}
        }
		//print_r($data);
        $rows = $this->calender_model->cust_shop_order_list($data);
        $table = '<table class="table" id="datatable-1"> ';
        $table.='<thead>';
        $table.='<tr>';
        $table.='<th><input type="checkbox" class="chk_boxes" label="Check All" value="Check_All" />Select All</th><th>Shop Order</th><th>PD Date</th><th>Customer Name</th><th>Customer Code</th><th>Customer Item</th><th>Customer PO</th><th>Article</th><th>Last</th><th>Order Qty</th>';
        $table.='</tr>';
        $table.='</thead>';
        $table.='<tbody>';
        $i=0;
        foreach ($rows as $row) {
            $table.='<tr >';
            $table.='<td class="order_id"><input type="checkbox" class="shop_check" id="'.$i.'" value="' . $row['shop_order_no'] . '"> ' . $row['order_id'] . '</td>';
            $table.='<td class="shop_order_no">' . $row['shop_order_no'] . '</td>';
			$table.='<td>' . date('Y-m-d', strtotime($row['pd_date'])) . '</td>';
			$table.='<td class="cust_name">' . $row['cust_name'] . '</td>';
			$table.='<td class="cust_code">' . $row['cust_code'] . '</td>';
            $table.='<td>' . $row['cust_item_no'] . '</td>';
            $table.='<td class="cust_po_no">' . $row['cust_po_no'] . '</td>';
            $table.='<td>' . $row['apex_sales_part'] . '</td>';
            $table.='<td>' . $row['last'] . '</td>';
            $table.='<td class="totalqty">' . $row['totalqty'] . '</td>';
            $table.='</tr>';
            $i++;
        }
		$table.='<tr></tr>';
        $table.='</tbody>';
        $table.='</table>';
        echo $table;
    }
	
    function event_list() {
        $this->load->view('header');
        $data['cal_event_list'] = $this->calender_model->cal_event_list();
        $this->load->view('inspection/cale_event_list', $data);
        $script['scripts_to_load'] = array('inspection_cal.js');
        $this->load->view('footer', $script);
    }
	
	function details() {
		//$user_id = $_SESSION['SESS_MEMBER_ID'];
		$cust_code = $this->uri->segment('4');
		$event_date = $this->uri->segment('5');
        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        $all = array();
        $event_update = array();
        //$id = $this->input->post('event_id');
		//$obs_qty = $this->input->post('obs_qty');
		//$event_date = $this->input->post('event_date');
            $event_update [] = array(
                'cust_code' => $cust_code
				, 'insp_date' => $event_date
				, 'user_id' => $user_id
                , 'status' =>1
            );
        $all['cale_event_order'] = $event_update;
        //print_r($all);
        $this->load->view('header');
        $data['cale_event_ord_list'] = $this->calender_model->cale_event_ord_list($all);
        $this->load->view('inspection/cale_event_ord_list', $data);
        $script['scripts_to_load'] = array('inspection_cal.js');
        $this->load->view('footer', $script);
    }
	
    function cal_event_update_form() {
        $this->load->view('header');
        $event_id = $this->uri->segment('5');
        $data['cal_event_list'] = $this->calender_model->cal_event_list_update($event_id);
        $this->load->view('inspection/insp_cale_entry_update', $data);
        $script['scripts_to_load'] = array('inspection_cal.js');
        $this->load->view('footer', $script);
		
    }
	
	function cale_event_alldt_update(){
		
        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        
		$up_date = date("Y-m-d H:i:s");
		$update_by = $user_id . $up_date;
        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $this->common->message("Form Already Submitted");
            return false;
        endif;

        $_SESSION['prevFormID'] = $_POST['user_from_id'];
        $all = array();
        $event_update = array();
        $ids = $this->input->post('selectMe');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');
		
		$event_update [] = array(
                'ids' => $ids
				, 'start_date' => $start_date
				, 'end_date' => $end_date
				, 'update_by' => $update_by
            );
        $all['cale_update'] = $event_update;
        $result = $this->calender_model->cal_events_alldt_update($all);
        $this->common->message($result);
        redirect(base_url() . 'inspection/insp_cale/event_list');
		
	}
}
