<?php
/*!
View 	: Calendar Event Entry.
Author 	: M.S. Mojjammal Hoque
Create	: 25-10-2016 
*/
class Calender_model extends CI_Model {

    function customer_list() {
        $this->db->select('*');
        $this->db->from('tbl_customer');
		//$this->db->order_by('cust_code');
        $details = $this->db->get()->result_array();
        return $details;
    }
	
	function customer_list_user() { //1
		$user_id = $_SESSION['SESS_MEMBER_ID'];
        $this->db->select('tbl_customer.cust_code,tbl_customer.cust_name,tbl_customer_access.user_id,tbl_customer_access.cust_code');
        $this->db->from('tbl_customer');
		$this->db->join('tbl_customer_access', 'tbl_customer.cust_code = tbl_customer_access.cust_code', 'join'); 
		$this->db->where('tbl_customer_access.user_id', $user_id);
		$this->db->order_by('tbl_customer.cust_name');
        $details = $this->db->get()->result_array();
        return $details;
    }
	
    function cust_shop_order_list($data) { //Event Entry
        $this->db->select('*');
        $this->db->from('tbl_released_order_om');
        $this->db->where($data);
        $details = $this->db->get()->result_array();
        return $details;
    }
	
	function cal_events_insp_save($data) { //Event Entry
        $this->db->trans_begin();
        $orders = $data['orders'];
       // echo $asa = $orders[5]['extra_day'];
       // $date=date_create($asa);
        //date_add($date,date_interval_create_from_date_string("1 days"));
        //echo date_format($date,"Y-m-d");
        if (isset($orders)) {
            foreach ($orders as $order) {
            	//echo "<pre>";
            	//print_r ("'".$order['extra_day']."'");
            	//echo "</pre>";
            	$shah = $order['extra_day'];
            	$date = date_create($shah);
            	date_add($date,date_interval_create_from_date_string("1 days"));
            	$ext_newdt = date_format($date,"Y-m-d");
            	
                $this->db->insert('tbl_event', $order);
                
            	$this->db->where('extra_day',$shah);
            	$this->db->set('extra_day', $ext_newdt);
            	$this->db->update('tbl_event');
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return "Operation Fail.";
        } else {
            $this->db->trans_commit();
            return "Operation Successfully Complete";
        }
    }
	
	function cal_events_insp_update($data) {
        $this->db->trans_begin();
        $updates = $data['cale_update'];
        if (isset($updates)) {
            foreach ($updates as $update) {
				$uid = $update['id'];
				$ob_qty = $update['ob_qty'];
				$insp_date = $update['insp_date'];
				$insp_date_end = $update['insp_date_end'];
				$update_by = $update['update_by'];
				$shah = $update['insp_date_end'];
				
				$date = date_create($shah);
				date_add($date,date_interval_create_from_date_string("1 days"));
				$ext_newdt = date_format($date,"Y-m-d");
				
				$value = array('ob_qty'=>$ob_qty,'insp_date'=>$insp_date,'insp_date_end'=>$insp_date_end,'update_by'=>$update_by,'extra_day'=>$ext_newdt);
				$this->db->where('id',$uid);
				$this->db->update('tbl_event',$value);
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return "Operation Fail.";
        } else {
            $this->db->trans_commit();
            return "Operation Successfully Complete";
        }
    }
    
    
    function cal_events_insp_remove($data) {
    	$this->db->trans_begin();
    	$updates = $data['cale_update'];
    	if (isset($updates)) {
    		foreach ($updates as $update) {
    			$uid = $update['id'];
    			$status = $update['status'];
    
    			$value = array('status'=>$status);
    			$this->db->where('id',$uid);
    			$this->db->update('tbl_event',$value);
    		}
    	}
    	if ($this->db->trans_status() === FALSE) {
    		$this->db->trans_rollback();
    		return "Operation Fail.";
    	} else {
    		$this->db->trans_commit();
    		return "Operation Successfully Complete";
    	}
    }
    
	
	function cal_events(){ //3
		header("Content-Type: application/json");
		$user_id = $_SESSION['SESS_MEMBER_ID'];
		$this->db->select(" (cust_name+' : '+CAST((sum(ob_qty)) as nvarchar(20))) as title, insp_date as start, ('". base_url() ."inspection/insp_cale/details/'+cust_code+'/'+cast(insp_date as nvarchar(30))) as url, extra_day as [end]");
		$this->db->from('tbl_event');
		$this->db->where('status', 1);
		$this->db->group_by('cust_code,cust_name,insp_date,extra_day');
		$query = $this->db->get();
		//print_r($query->result());
		//die();
		return json_encode($query->result());
	}
	
	function cal_event_list() {//2
		$user_id = $_SESSION['SESS_MEMBER_ID'];
        $this->db->select('*');
        $this->db->from('tbl_event');
		$this->db->where('user_id', $user_id);
		$this->db->where('status', 1);
        $cal_event_list = $this->db->get()->result_array();
        return $cal_event_list;
    }
	
	function cale_event_ord_list($data) {  //mojjammal
		$user_area = $_SESSION['SESS_AREA'];
		$custorders = $data['cale_event_order'];
		if (isset($custorders)) {
            foreach ($custorders as $custorder) {
				$cust_code = $custorder['cust_code'];
				$event_date = $custorder['insp_date'];
				$user_id = $custorder['user_id'];

            }
        }
        $this->db->select('*');
        $this->db->from('tbl_event');
		$this->db->join('tbl_order', 'tbl_event.order_id = tbl_order.order_id', 'left outer');
		$this->db->where('tbl_event.cust_code', $cust_code);
        $this->db->where('tbl_event.insp_date', $event_date);
		$this->db->where('tbl_event.status',1);
		if (($user_area != 'Testing Admin') && ($user_area != 'ALL')){
			$this->db->where('tbl_event.user_id', $user_id);
		}
        $cale_event_ord_list = $this->db->get()->result_array();
        return $cale_event_ord_list;
    }
	
	
	function cal_event_list_update($event_id) {
        $this->db->select('*');
        $this->db->from('tbl_event');
        //$this->db->join('tbl_order', 'tbl_order.order_id = tbl_event.order_id', 'left'); 
        $this->db->where('id', $event_id);
        $cal_event_list = $this->db->get()->result_array();
        return $cal_event_list;
    }
	
	
	
	
	function cal_events_alldt_update($data) {
        $this->db->trans_begin();
        $updates = $data['cale_update'];
        if (isset($updates)) {
            foreach ($updates as $update) {
				$ids = $update['ids'];
				$start_date = $update['start_date'];
				$end_date = $update['end_date'];
				$update_by = $update['update_by'];
				
				if(isset($ids)){
					foreach($ids as $key=>$val){
						//echo ",". $val;
						$value = array('insp_date'=>$start_date,'insp_date_end'=>$end_date,'update_by'=>$update_by);
				$this->db->where('id',$val);
				$this->db->update('tbl_event',$value);
					}
				}
				
				
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return "Operation Fail.";
        } else {
            $this->db->trans_commit();
            return "Operation Successfully Complete";
        }
    }
    
	
}
