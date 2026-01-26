<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Common_model extends CI_Model 
{
    
    
public function get_city()
{
    $this->db->select('*');
    $this->db->from('city'); 
    $query=$this->db->get();
    return $query->row_array();
}

public function get_country()
{
    $this->db->select('*');
    $this->db->from('country'); 
    $query=$this->db->get();
    return $query->row_array();
}
    
    
    
}

?>