<?php

class Customer extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');

        $this->load->model('inspection/inspection_m');
        $this->load->model('inspection/customer_m');
        $this->load->model('common_m');

        if (!$this->session->userdata('isLoggedIn')) {
            redirect('/login/show_login');
        }
    }

    function inline_insp() { //mj
        $this->load->view('header');
        $data['check_list'] = $this->inspection_m->check_area();
        $data['material_chk_area'] = $this->inspection_m->ins_material_checking_area();
        $data['Workmanship_chk_area'] = $this->inspection_m->ins_Workmanship_checking_area();

        $data['customers'] = $this->customer_m->customer_list();
        $this->load->view('inspection/inline_customer_insp_entry', $data);

        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    function inline_insp_save() { //mojjammal

        
        $user_id = $_SESSION['SESS_MEMBER_ID'];
        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $this->common->message("Form Already Submitted");
          return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];


        $insp_id = $this->inspection_m->next_insp_id();

        $all = array();
        $master = array();
        $details = array();
        
        $shoporders = array();
        $all['orders'] = $shoporders;


        $shop_order_no = trim($this->input->post('shop_order_no'));
        $order_id = trim($this->input->post('order_id'));

        $qc_name = trim($this->input->post('qc_name'));
        $insp_no = trim($this->input->post('insp_no'));
        $insp_date = trim($this->input->post('insp_date'));
        $insp_qty = trim($this->input->post('insp_qty'));
        $report_no = trim($this->input->post('report_no'));
        $aql = trim($this->input->post('aql'));
        $aql_critical = trim($this->input->post('aql_critical'));
        $aql_major = trim($this->input->post('aql_major'));
        $aql_minor = trim($this->input->post('aql_minor'));
        $rslt_critical = trim($this->input->post('rslt_critical'));
        $rslt_major = trim($this->input->post('rslt_major'));
        $rslt_minor = trim($this->input->post('rslt_minor'));

        $insp_result = trim($this->input->post('insp_result'));
        $insp_remarks = trim($this->input->post('insp_remarks'));

        $insp_by = trim($this->input->post('insp_by'));
        $insp_by_dtls = trim($this->input->post('insp_by_dtls'));

        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        $entry_date = date("Y-m-d");

        $path = './inspect_ovservation_file/inline_inhouse';
        $report_path = '';
        if (isset($_FILES['report']) && $_FILES['report']['name'] != "") {
            $report_path = $this->file_upload("report", "", $path);
        }

        $master = array(
            'insp_id' => $insp_id
            , 'insp_type' => 'Inline Customer'
            , 'shop_order_no' => $shop_order_no
            , 'order_id' => $order_id
            , 'qc_name' => $qc_name
            , 'insp_no' => $insp_no
            , 'report_path' => $report_path
            , 'insp_date' => $insp_date
            , 'insp_qty' => $insp_qty
            , 'report_no' => $report_no
            , 'aql' => $aql
            , 'aql_critical' => $aql_critical
            , 'aql_major' => $aql_major
            , 'aql_minor' => $aql_minor
            , 'rslt_critical' => $rslt_critical
            , 'rslt_major' => $rslt_major
            , 'rslt_minor' => $rslt_minor
            , 'insp_result' => $insp_result
            , 'insp_remarks' => $insp_remarks
            , 'insp_by' => $insp_by
            , 'insp_by_dtls' => $insp_by_dtls
            , 'user_id' => $user_id
            , 'entry_date' => $entry_date
        );

        $all['master'] = $master;

        /**
         * Material
         */
        if(isset($_POST['m_sl'])){
        foreach ($_POST['m_sl'] as $v => $i) {
            $checking_area = $_POST['m_check_area' . $i];
            $critical = $_POST['m_critical' . $i];
            $major = $_POST['m_major' . $i];
            $minor = $_POST['m_critical' . $i];

            $file = 'm_input_file' . $i;
            $file_path = '';
            if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                $file_path = $this->file_upload($file, "", $path);
            }

            $m_data = array(
                'insp_id' => $insp_id
                , 'shop_order_no' => $shop_order_no
                , 'order_id' => $order_id
                , 'area' => 'Material'
                , 'checking_area' => $checking_area
                , 'critical' => $critical
                , 'major' => $major
                , 'minor' => $minor
                , 'file_path' => $file_path
                , 'user_id' => $user_id
                , 'entry_date' => $entry_date
            );

            $details[] = $m_data;
        }
        }
        /**
         * Workmanship
         */
        if(isset($_POST['w_sl'])){
        foreach ($_POST['w_sl'] as $v => $i) {
            $checking_area = $_POST['w_check_area' . $i];
            $critical = $_POST['w_critical' . $i];
            $major = $_POST['w_major' . $i];
            $minor = $_POST['w_critical' . $i];

            $file = 'w_input_file' . $i;
            $path = './inspect_ovservation_file/inline_inhouse';
            $file_path = '';
            if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                $file_path = $this->file_upload($file, "", $path);
            }

            $w_data = array(
                'insp_id' => $insp_id
                , 'shop_order_no' => $shop_order_no
                , 'order_id' => $order_id
                , 'area' => 'Workmanship'
                , 'checking_area' => $checking_area
                , 'critical' => $critical
                , 'major' => $major
                , 'minor' => $minor
                , 'file_path' => $file_path
                , 'user_id' => $user_id
                , 'entry_date' => $entry_date
            );
            $details[] = $w_data;
        }
    }
        $all['details'] = $details;
        $result = $this->inspection_m->inline_insp_save($all);

        $this->common->message($result);

         redirect(base_url().'inspection/customer/inline_insp');
    }

    function cust_shop_oreder_list_single_select() { //mojjammal
        $data = array(
            'cust_code' => $cust_code = $this->input->get('cust_code'),
			'cd_date' => $cd_date = $this->input->get('cd_date'),
			'cd_date_to' => $cd_date_to = $this->input->get('cd_date_to'),
			'shop_order_no' => $shop_order_no = $this->input->get('shop_order_no')
        );

		//mojjammal
		if ($this->input->get('cd_date') != Null && $this->input->get('cd_date_to') != Null) {
			if ($this->input->get('shop_order_no') != Null) {
				$data = "cd_date BETWEEN '". $this->input->get('cd_date') ."' AND '". $this->input->get('cd_date_to'). "' AND cust_code = '".$this->input->get('cust_code'). "' AND shop_order_no = '".$this->input->get('shop_order_no')."'";
			} else {
				$data = "cd_date BETWEEN '". $this->input->get('cd_date') ."' AND '". $this->input->get('cd_date_to'). "' AND cust_code = '".$this->input->get('cust_code')."'";
			}

        }



        $rows = $this->customer_m->cust_shop_order_list($data);
        $table = '<table class="table" id="datatable-1"> ';
        $table.='<thead>';
        $table.='<tr>';
        $table.='<th>Select Order</th><th>Shop Order </th><th>CD Date</th><th> Customer Name</th><th> Customer Item </th><th> Customer PO </th><th> Article </th><th>Last</th><th>Order Qty</th>';
        $table.='</tr>';
        $table.='</thead>';
        $table.='<tbody>';

        foreach ($rows as $row) {
            $table.='<tr>';
            $table.='<td><input type="radio" id="rdo_shop" class="rdo_shop" value="' . $row['shop_order_no'] . '">' . $row['order_id'] . '</td>';
            $table.='<td>' . $row['shop_order_no'] . '</td>';
			$table.='<td>' . date('Y-m-d', strtotime($row['cd_date'])) . '</td>';
			$table.='<td>' . $row['cust_name'] . '</td>';
            $table.='<td>' . $row['cust_item_no'] . '</td>';
            $table.='<td>' . $row['cust_po_no'] . '</td>';
            $table.='<td>' . $row['apex_sales_part'] . '</td>';
            $table.='<td>' . $row['last'] . '</td>';
            $table.='<td>' . $row['totalqty'] . '</td>';
            $table.='</tr>';
        }
        $table.='</tbody>';
        $table.='</table>';
        echo $table;
    }

    
    
    
    function cust_shop_oreder_list_multi_select() {//mojjammal //re-inspaction
        $data = array(
            'cust_code' => $cust_code = $this->input->get('cust_code'),
			'cd_date' => $cd_date = $this->input->get('cd_date'),
			'cd_date_to' => $cd_date_to = $this->input->get('cd_date_to'),
			'fin_ins_report_num' => $fin_ins_report_num = $this->input->get('fin_ins_report_num')
        );

		//mojjammal
		if ($this->input->get('cd_date_from') != Null && $this->input->get('cd_date_to') != Null) {
			if ($this->input->get('fin_ins_report_num') != Null) {
				$ins_report_no = $this->input->get('fin_ins_report_num');
				$ins_order_id = $this->customer_m->final_ins_report_no($ins_report_no);
				$data = "cd_date BETWEEN '". $this->input->get('cd_date_from') ."' AND '". $this->input->get('cd_date_to'). "' AND cust_code = '".$this->input->get('cust_code'). "' AND order_id = '".$ins_order_id. "'";
			} else {
				$data = "cd_date BETWEEN '". $this->input->get('cd_date_from') ."' AND '". $this->input->get('cd_date_to'). "' AND cust_code = '".$this->input->get('cust_code')."'";
			}
        }
		
        $rows = $this->customer_m->cust_shop_order_list($data);
        $table = '<table width="875" class="table" id="datatable-1"> ';
        $table.='<thead>';
        $table.='<tr>';
        $table.='<th>Select Order</th><th>Shop Order </th><th>CD Date</th><th> Customer Name</th><th> Customer Item </th><th> Customer PO </th><th> Article </th><th>Last</th><th>Order Qty</th>';
        $table.='</tr>';
        $table.='</thead>';
        $table.='<tbody>';
        $i=0;
        foreach ($rows as $row) {
            $table.='<tr >';
            $table.='<td class="order_id"><input type="checkbox" class="shop_check" id="'.$i.'" value="' . $row['shop_order_no'] . '"> ' . $row['order_id'] . '</td>';
            $table.='<td class="shop_order_no">' . $row['shop_order_no'] . '</td>';
			$table.='<td>' . date('Y-m-d', strtotime($row['cd_date'])) . '</td>';
			$table.='<td>' . $row['cust_name'] . '</td>';
            $table.='<td>' . $row['cust_item_no'] . '</td>';
            $table.='<td class="cust_po_no">' . $row['cust_po_no'] . '</td>';
            $table.='<td>' . $row['apex_sales_part'] . '</td>';
            $table.='<td>' . $row['last'] . '</td>';
            $table.='<td class="totalqty">' . $row['totalqty'] . '</td>';
            $table.='</tr>';
            $i++;
        }
        $table.='</tbody>';
        $table.='</table>';
        echo $table;
    }

    
    
    
    function index() {
        $this->load->view('header');
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    function insp_list() {

        $this->load->view('header');

        $data['inline_inhouse'] = $this->inspection_m->ins_inline_inhouse_list("Inline Customer");
        $data['control'] = "customer";
        $this->load->view('inspection/ins_list', $data);

        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    function insp_update_form() {
        $this->load->view('header');
        $insp_id = $this->uri->segment('5');
        $data['inline_inhouse'] = $this->inspection_m->inline_insp_data($insp_id);
        $data['material_chk_area'] = $this->inspection_m->ins_material_checking_area();
        $data['Workmanship_chk_area'] = $this->inspection_m->ins_Workmanship_checking_area();
        $data['customers'] = $this->customer_m->customer_list();

        $this->load->view('inspection/inline_customer_insp_update', $data);

        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }
	

    function inline_insp_update() {

        
        $user_id = $_SESSION['SESS_MEMBER_ID'];
        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
        $this->common->message("Form Already Submitted");
          return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];

        $all = array();
        $master = array();
        $details = array();
        
        $shoporders = array();
        $all['orders'] = $shoporders;

       

        $insp_id = trim($this->input->post('insp_id'));
        $all['insp_id'] = $insp_id;

        $shop_order_no = trim($this->input->post('shop_order_no'));
        $order_id = trim($this->input->post('order_id'));

        $qc_name = trim($this->input->post('qc_name'));
        $insp_no = trim($this->input->post('insp_no'));
        $insp_date = trim($this->input->post('insp_date'));
        $insp_qty = trim($this->input->post('insp_qty'));
        $report_no = trim($this->input->post('report_no'));
        $report_path = trim($this->input->post('report_path'));

        $aql = trim($this->input->post('aql'));
        $aql_critical = trim($this->input->post('aql_critical'));
        $aql_major = trim($this->input->post('aql_major'));
        $aql_minor = trim($this->input->post('aql_minor'));
        $rslt_critical = trim($this->input->post('rslt_critical'));
        $rslt_major = trim($this->input->post('rslt_major'));
        $rslt_minor = trim($this->input->post('rslt_minor'));

        $insp_result = trim($this->input->post('insp_result'));
        $insp_remarks = trim($this->input->post('insp_remarks'));


        $insp_by = trim($this->input->post('insp_by'));
        $insp_by_dtls = trim($this->input->post('insp_by_dtls'));

        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        $entry_date = date("Y-m-d");

        $path = './inspect_ovservation_file/inline_inhouse';

        if (isset($_FILES['report']) && $_FILES['report']['name'] != "") {
            $report_path = $this->file_upload("report", "", $path);
        }

        $master = array(
            'insp_id' => $insp_id
            , 'shop_order_no' => $shop_order_no
            , 'order_id' => $order_id
            , 'qc_name' => $qc_name
            , 'insp_no' => $insp_no
            , 'report_path' => $report_path
            , 'insp_date' => $insp_date
            , 'insp_qty' => $insp_qty
            , 'report_no' => $report_no
            , 'aql' => $aql
            , 'aql_critical' => $aql_critical
            , 'aql_major' => $aql_major
            , 'aql_minor' => $aql_minor
            , 'rslt_critical' => $rslt_critical
            , 'rslt_major' => $rslt_major
            , 'rslt_minor' => $rslt_minor
            , 'insp_result' => $insp_result
            , 'insp_remarks' => $insp_remarks
            , 'insp_by' => $insp_by
            , 'insp_by_dtls' => $insp_by_dtls
            , 'user_id' => $user_id
            , 'entry_date' => $entry_date
        );

        $all['master'] = $master;

        /**
         * Material
         */
        if(isset($_POST['m_sl'])){
        foreach ($_POST['m_sl'] as $v => $i) {
            $checking_area = $_POST['m_check_area' . $i];
            $critical = $_POST['m_critical' . $i];
            $major = $_POST['m_major' . $i];
            $minor = $_POST['m_minor' . $i];

            $file = 'm_input_file' . $i;
            $file_path = "";

            if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                echo $file_path = $this->file_upload($file, "", $path);
            } elseif (isset($_POST['m_file_path' . $i])) {
                $file_path = $_POST['m_file_path' . $i];
            }

            $m_data = array(
                'insp_id' => $insp_id
                , 'shop_order_no' => $shop_order_no
                , 'order_id' => $order_id
                , 'area' => 'Material'
                , 'checking_area' => $checking_area
                , 'critical' => $critical
                , 'major' => $major
                , 'minor' => $minor
                , 'file_path' => $file_path
                , 'user_id' => $user_id
                , 'entry_date' => $entry_date
            );

            $details[] = $m_data;
        }
        }
        /**
         * Workmanship
         */
        if(isset($_POST['w_sl'])){
        foreach ($_POST['w_sl'] as $v => $i) {
            $checking_area = $_POST['w_check_area' . $i];
            $critical = $_POST['w_critical' . $i];
            $major = $_POST['w_major' . $i];
            $minor = $_POST['w_minor' . $i];

            $file = 'w_input_file' . $i;
            $path = './inspect_ovservation_file/inline_inhouse';
            $file_path = "";
            if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                $file_path = $this->file_upload($file, "", $path);
            } elseif (isset($_POST['w_file_path' . $i])) {
                $file_path = $_POST['w_file_path' . $i];
            }

            $w_data = array(
                'insp_id' => $insp_id
                , 'shop_order_no' => $shop_order_no
                , 'order_id' => $order_id
                , 'area' => 'Workmanship'
                , 'checking_area' => $checking_area
                , 'critical' => $critical
                , 'major' => $major
                , 'minor' => $minor
                , 'file_path' => $file_path
                , 'user_id' => $user_id
                , 'entry_date' => $entry_date
            );
            $details[] = $w_data;
        }
        }
        $all['details'] = $details;

        $this->inspection_m->inline_insp_update($all);

        redirect('inspection/customer/insp_list');
    }

    function file_upload($file, $f_name, $path) {
        unset($config);
        $config['file_name'] = $f_name;
        $config["allowed_types"] = "*";
        $config['encrypt_name'] = false;
        $config['upload_path'] = $path;
        $this->upload->initialize($config);

        if ($this->upload->do_upload($file)) {
            $fdata = $this->upload->data();
            return $file_path = $path . "/" . $fdata['file_name'];
        } else {
            unset($config);
            return $error = array('error' => $this->upload->display_errors());
        }
    }

}
