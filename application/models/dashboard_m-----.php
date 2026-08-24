<?php

class Dashboard_m extends CI_Model
{
	
	function __construct()
	{
		# code...
	}

	function list_for_order_release($user_id){

		

		$this->db->from('view_im_order_with_sample');
		$this->db->join('tbl_customer_access', 'view_im_order_with_sample.cust_code=tbl_customer_access.cust_code');
		$this->db->join('tbl_user','tbl_user.user_id=tbl_customer_access.user_id');
        $this->db->where('spec_status', 0);
        $this->db->where('release_status', 'COMPLETE');
        $this->db->where('im_status', 'PLANNED');
        $this->db->where('tbl_customer_access.user_id', $user_id);
        $this->db->where('tbl_user.user_area', 'im');

          $details = $this->db->get()->result_array();
        return $details;
    

/*select * from view_im_order_with_sample
WHERE spec_status=0 AND release_status='COMPLETE'
AND im_status<>'PLANNED'
AND approval='YES'
AND cust_code in(SELECT cust_code FROM tbl_customer_access WHERE user_id='zakir')*/

	}

	function list_for_spec_submit($user_id){

		$this->db->from('view_im_order_with_sample');
		$this->db->join('tbl_customer_access', 'view_im_order_with_sample.cust_code=tbl_customer_access.cust_code');
		$this->db->join('tbl_user','tbl_user.user_id=tbl_customer_access.user_id');
        $this->db->where('spec_status', 0);
        $this->db->where('release_status', 'COMPLETE');
        $this->db->where('im_status !=', 'PLANNED');
        $this->db->where('approval', 'YES');
        $this->db->where('tbl_customer_access.user_id', $user_id);
        $this->db->where('tbl_user.user_area', 'im');

          $details = $this->db->get()->result_array();
        return $details;
   

	}
}