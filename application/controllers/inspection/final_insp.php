<?php
class Final_insp extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('inspection/inspection_m');
        $this->load->model('inspection/customer_m');
        $this->load->model('common_m');
        if (!$this->session->userdata('isLoggedIn')) {
            redirect('/login/show_login');
        }
    }

    function final_insp_entry() {
        $this->load->view('header');
        $data['check_list'] = $this->inspection_m->check_area();
        $data['material_chk_area'] = $this->inspection_m->ins_material_checking_area();
        $data['Workmanship_chk_area'] = $this->inspection_m->ins_Workmanship_checking_area();
        $data['customers'] = $this->customer_m->customer_list();
        $data['ins_party'] = $this->customer_m->ins_party_list();
        $data['third_party'] = $this->customer_m->third_party_list();
        $this->load->view('inspection/final_insp_entry', $data);
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    function final_insp_save() {//mojjammal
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
        $master = array();
        $details = array();
        $shoporders = array();
        $id = $this->input->post('order_id');
        $shop_orders = $this->input->post('shop_order_no');
        $cust_po_no = $this->input->post('cust_po_no');
        $so_ins_qty = $this->input->post('so_ins_qty');
        $totalqty = $this->input->post('totalqty');
        foreach ($id as $key => $val) {
            $shoporders[] = array(
                'insp_id' => $insp_id
                , 'order_id' => $val
                , 'shop_order_no' => $shop_orders[$key]
                , 'cust_po_no' => $cust_po_no[$key]
                , 'so_ins_qty' => $so_ins_qty[$key]
                , 'totalqty' => $totalqty[$key]
                , 'entry_date' => $entry_date
            );
            $order_id = $val;
            $shop_order_no = $shop_orders[$key];
        }
        $all['orders'] = $shoporders;
        //print_r($all);
        $qc_name = trim($this->input->post('qc_name'));
        $insp_no = trim($this->input->post('insp_no'));
        $insp_date = trim($this->input->post('insp_date'));
        $insp_qty = trim($this->input->post('insp_qty'));
        $insp_end_date = trim($this->input->post('insp_end_date'));
        $insp_sample_qty = trim($this->input->post('insp_sample_qty'));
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
        // new add 11 Oct 2018
        $draft_inv=trim($this->input->post('draft_inv'));

        $insp_by = trim($this->input->post('insp_by'));
        $insp_by_dtls = "";
        if ($insp_by == '1ST'){
        	$insp_by_dtls = trim($this->input->post('insp_by_dtls_first'));
        } else if ($insp_by == '3RD') {
        	$insp_by_dtls = trim($this->input->post('insp_by_dtls_third'));
        }
        //echo $insp_by_dtls;
        $insp_charge = trim($this->input->post('insp_charge'));
        $inv_no = trim($this->input->post('inv_no'));
        $inv_amount = trim($this->input->post('inv_amount'));
        $path = './inspect_ovservation_file/inline_inhouse';
        $report_path = '';
        $active = 1;
        if (isset($_FILES['report']) && $_FILES['report']['name'] != "") {
            $file_name = uniqid($insp_id . "_");
            $report_path = $this->file_upload("report", $file_name, $path);
        }
        $master = array(
            'insp_id' => $insp_id
            , 'insp_type' => 'Final'
            , 'order_id' => $order_id
            , 'shop_order_no' => $shop_order_no
            , 'qc_name' => $qc_name
            , 'insp_no' => $insp_no
            , 'report_path' => $report_path
            , 'insp_date' => $insp_date
        	, 'insp_date_end' => $insp_end_date
            , 'insp_qty' => $insp_qty
        	, 'insp_sam_qty' => $insp_sample_qty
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
            , 'insp_charge' => $insp_charge
            , 'inv_no' => $inv_no
            , 'inv_amount' => $inv_amount
            , 'user_id' => $user_id
            , 'entry_date' => $entry_date
            , 'active' => $active
            , 'draft_inv'=>$draft_inv
        );
        $all['master'] = $master;
        //Material
        if (isset($_POST['m_sl'])) {
            foreach ($_POST['m_sl'] as $v => $i) {
                $checking_area = $_POST['m_check_area' . $i];
                $critical = $_POST['m_critical' . $i];
                $major = $_POST['m_major' . $i];
                $minor = $_POST['m_minor' . $i];
                $file = 'm_input_file' . $i;
                $file_path = '';
                if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                    $file_name = uniqid($insp_id . "_M_" . $i . "_");
                    $file_path = $this->file_upload($file, $file_name, $path);
                }
                $m_data = array(
                    'insp_id' => $insp_id
                    , 'order_id' => $order_id
                    , 'shop_order_no' => $shop_order_no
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
        if (isset($_POST['w_sl'])) {
            foreach ($_POST['w_sl'] as $v => $i) {
                $checking_area = $_POST['w_check_area' . $i];
                $critical = $_POST['w_critical' . $i];
                $major = $_POST['w_major' . $i];
                $minor = $_POST['w_minor' . $i];
                $file = 'w_input_file' . $i;
                $path = './inspect_ovservation_file/inline_inhouse';
                $file_path = '';
                if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                    $file_name = uniqid($insp_id . "_W_" . $i . "_");
                    $file_path = $this->file_upload($file, $file_name, $path);
                }
                $w_data = array(
                    'insp_id' => $insp_id
                    , 'order_id' => $order_id
                    , 'shop_order_no' => $shop_order_no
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
        /*echo "<pre>";
        print_r($_POST);
        echo "</pre>";
        die();*/
        $result = $this->inspection_m->inline_insp_save($all);
        $this->common->message($result);
        redirect(base_url() . 'inspection/final_insp/insp_list');
    }

    function index() {
        $this->load->view('header');
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    // Abid  // midify // 30-04-2018

    function all_insp_search() {
        $this->load->view('header');
         $data['customers'] = $this->customer_m->customer_list();
        $data['control'] = "final_insp";
        $this->load->view('inspection/final_insp_search', $data);
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
 
    }

        function build_table($array){
    // start table
    $html = '<table class="table table-datatable table-bordered table-condensed" id="datatable-1">';
    // header row
    $html .= '<thead><tr>';
    foreach($array[0] as $key=>$value){
            $html .= '<th>' . htmlspecialchars($key) . '</th>';
        }
    $html .= '</tr></thead><tbody>';

    // data rows
    foreach( $array as $key=>$value){
        $html .= '<tr>';
        foreach($value as $key2=>$value2){
            $html .= '<td nowrap>' . htmlspecialchars($value2) . '</td>';
        }
        $html .= '</tr>';
    }

    // finish table and return it

    $html .= '</tbody></table>';
    return $html;
}



    function all_insp_search_result() {
        $this->load->view('header');

        
        $season = trim($this->input->post('season'));
        $season_year = trim($this->input->post('season_year'));
        $chk_cust = trim($this->input->post('chk_cust'));
        $cust_code = trim($this->input->post('cust_code'));
        $chk_insp_type = trim($this->input->post('chk_insp_type'));
        $insp_type = trim($this->input->post('insp_type'));
        $based_on = trim($this->input->post('based_on'));
        $date_from = trim($this->input->post('date_from'));
        $date_to = trim($this->input->post('date_to'));

        $condition=array();
        if($this->input->post('chk_season')){
            $condition["ord_season"]=$season;
            $condition["ord_season_year"]=$season_year;
        }
        if($this->input->post('chk_cust')){
            $condition["cust_code"]=$cust_code;
        }
        if($this->input->post('chk_insp_type')){
            $condition["insp_type"]=$insp_type;
        }

        if($this->input->post('chk_insp_type')){
            $condition["insp_type"]=$insp_type;
        }
        if($this->input->post('chk_date')){
            $condition[$based_on." >"]=$date_from;
            $condition[$based_on." <"]=$date_to;
        }

        $result_array = $this->inspection_m->all_inspection_list($condition);
        $data['inspection_data']=$this->build_table($result_array);
        $data['control'] = "final_insp";
        $this->load->view('inspection/all_ins_list', $data);
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    // Abid  // midify // 30-04-2018

    function insp_list() {
        $this->load->view('header');
        $data['inline_inhouse'] = $this->inspection_m->ins_inline_inhouse_list("Final");
        $data['control'] = "final_insp";
        $this->load->view('inspection/ins_list', $data);
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }
    
    function insp_list_remove() {
    	$insp_id = $this->uri->segment('5');
    	$active = 0;
    	$all = array();
    	$insp_id_update = array();
    	$insp_id_update [] = array(
    			'insp_id' => $insp_id
    			, 'active' => $active
    	);
    	$all['insp_id_remove'] = $insp_id_update;
    	$result = $this->inspection_m->insp_id_remove($all);
    	$this->common->message($result);
    	redirect(base_url() . 'inspection/final_insp/insp_list');
    }

    function insp_update_form() {
        $this->load->view('header');
        $insp_id = $this->uri->segment('5');
        $data['inline_inhouse'] = $this->inspection_m->inline_insp_data($insp_id);
        $data['material_chk_area'] = $this->inspection_m->ins_material_checking_area();
        $data['Workmanship_chk_area'] = $this->inspection_m->ins_Workmanship_checking_area();
        $data['customers'] = $this->customer_m->customer_list();
        $data['ins_party'] = $this->customer_m->ins_party_list();
        $data['third_party'] = $this->customer_m->third_party_list();
        $this->load->view('inspection/final_insp_update', $data);
        $script['scripts_to_load'] = array('inspection.js');
        $this->load->view('footer', $script);
    }

    function final_insp_update() {
        $user_id = $_SESSION['SESS_MEMBER_ID'];
        $update_by = $user_id . date("Y-m-d h:i:s");
        $user_id = $this->session->userdata('SESS_MEMBER_ID');
        $entry_date = date("Y-m-d");
        if ($_SESSION['prevFormID'] == $_POST['user_from_id']):
            $this->common->message("Form Already Submitted");
            return false;
        endif;
        $_SESSION['prevFormID'] = $_POST['user_from_id'];
        $insp_id = trim($this->input->post('insp_id'));
        $all = array();
        $master = array();
        $details = array();
        $shoporders = array();
        $all['insp_id'] = $insp_id;
        $id = $this->input->post('order_id');
        $shop_orders = $this->input->post('shop_order_no');
        $cust_po_no = $this->input->post('cust_po_no');
        $totalqty = $this->input->post('totalqty');
        $so_ins_qty = $this->input->post('so_ins_qty');
        foreach ($id as $key => $val) {
            $shoporders[] = array(
                'insp_id' => $insp_id
                , 'order_id' => $val
                , 'shop_order_no' => $shop_orders[$key]
                , 'cust_po_no' => $cust_po_no[$key]
                , 'totalqty' => $totalqty[$key]
                , 'so_ins_qty' => $so_ins_qty[$key]
                , 'entry_date' => $entry_date
            );
            $order_id = $val;
            $shop_order_no = $shop_orders[$key];
        }
        $all['orders'] = $shoporders;
        $qc_name = trim($this->input->post('qc_name'));
        $insp_no = trim($this->input->post('insp_no'));
        $insp_date = trim($this->input->post('insp_date'));
        $insp_qty = trim($this->input->post('insp_qty'));
        $insp_end_date = trim($this->input->post('insp_end_date'));
        $insp_sample_qty = trim($this->input->post('insp_sample_qty'));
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

        $draft_inv=trim($this->input->post('draft_inv'));

        $insp_by_dtls = "";
        if ($insp_by == '1ST'){
        	$insp_by_dtls = trim($this->input->post('insp_by_dtls_first'));
        } else if ($insp_by == '3RD') {
        	$insp_by_dtls = trim($this->input->post('insp_by_dtls_third'));
        }
        //$insp_by_dtls = trim($this->input->post('insp_by_dtls'));
        $insp_charge = trim($this->input->post('insp_charge'));
        $inv_no = trim($this->input->post('inv_no'));
        $inv_amount = trim($this->input->post('inv_amount'));
        $path = './inspect_ovservation_file/inline_inhouse';
        if (isset($_FILES['report']) && $_FILES['report']['name'] != "") {
            $file_name = uniqid($insp_id . "_R_");
            $report_path = $this->file_upload("report", $file_name, $path);
        }
        $master = array(
            'insp_id' => $insp_id
            , 'shop_order_no' => $shop_order_no
            , 'order_id' => $order_id
            , 'qc_name' => $qc_name
            , 'insp_no' => $insp_no
            , 'report_path' => $report_path
            , 'insp_date' => $insp_date
        	, 'insp_date_end' => $insp_end_date
            , 'insp_qty' => $insp_qty
        	, 'insp_sam_qty' => $insp_sample_qty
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
            , 'insp_charge' => $insp_charge
            , 'inv_no' => $inv_no
            , 'inv_amount' => $inv_amount
            , 'update_by' => $update_by
            , 'draft_inv' => $draft_inv
        );
        $all['master'] = $master;
        // Material //
        foreach ($_POST['m_sl'] as $v => $i) {
            $checking_area = $_POST['m_check_area' . $i];
            $critical = $_POST['m_critical' . $i];
            $major = $_POST['m_major' . $i];
            $minor = $_POST['m_minor' . $i];
            $file = 'm_input_file' . $i;
            $file_path = "";
            if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                $file_name = uniqid($insp_id . "_M_" . $i . "_");
                $file_path = $this->file_upload($file, $file_name, $path);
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
        //  Workmanship //
        foreach ($_POST['w_sl'] as $v => $i) {
            $checking_area = $_POST['w_check_area' . $i];
            $critical = $_POST['w_critical' . $i];
            $major = $_POST['w_major' . $i];
            $minor = $_POST['w_minor' . $i];
            $file = 'w_input_file' . $i;
            $path = './inspect_ovservation_file/inline_inhouse';
            $file_path = "";
            if (isset($_FILES[$file]) && $_FILES[$file]['name'] != "") {
                $file_name = uniqid($insp_id . "_W_" . $i . "_");
                $file_path = $this->file_upload($file, $file_name, $path);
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
        $all['details'] = $details;
        $result = $this->inspection_m->inline_insp_update($all);
        $this->common->message($result);
        redirect(base_url() . 'inspection/final_insp/insp_list');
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
