<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class settings extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}		
		$this->load->model('settings_model','person');
	}	
	public function index()
	{
		$this->load->view('settings');
	}
   
    public function add()
	{
     //  print_r($_POST);exit;
      $expireStatus = $this->input->post('dosham');
      $count = $this->input->post('fromdate');
    $recordId = 1; 
    $datas=$this->db->where('id',$recordId)->update('profile_ex_status',array('expire_status'=>$expireStatus,'count'=>$count));
	redirect('settings','$datas');
	}
   

}