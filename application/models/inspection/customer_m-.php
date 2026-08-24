<?php

class Customer_m extends CI_Model {

    //put your code here

    function customer_list() {
        $this->db->select('*');
        $this->db->from('tbl_customer');
        $details = $this->db->get()->result_array();
        return $details;
    }

    function cust_shop_order_list($data) {
        $this->db->select('*');
        $this->db->from('tbl_released_order_om');
        $this->db->where($data);
        $details = $this->db->get()->result_array();
        return $details;
    }

}
