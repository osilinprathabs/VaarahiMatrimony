<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matchingprofile extends CI_Controller {
    
    public function __construct()
	{

		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}
		

		 date_default_timezone_set('Asia/Kolkata');

	}

	public function index()
	{
	    $id = $this->session->userdata('id');
	    $genders = $this->session->userdata('gender');
	    $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    if($genders == 'Male') {
	        $gender = 'Female';
	    } else {
	        $gender = 'Male';
	    }
	    $data['matching'] = $this->db->where('gender',$gender)->get('free_user')->result_array();
		$this->load->view('includes/header');
		$this->load->view('matching_profile',$data);
		$this->load->view('includes/footer');
	}

	

}
