<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Email_setup extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
		$this->load->model('email_model','person');
	}
	public function index()
	{
		$data['email']=$this->person->index();
		
		// echo'<pre>';print_r($data);exit;
		$this->load->view('email',$data);
	}
	public function password_reset_email()
	{
		$data = array(
			'pwd_reset_sub' =>$this->input->post('pwd_reset_sub'),
			'pwd_reset_body' =>$this->input->post('pwd_reset_body'),
			);
		$this->person->password_reset_email($data);
		redirect('email_setup');
	}
	public function package_purchase_email()
	{
		$data = array(
			'package_sub' =>$this->input->post('package_sub'),
			'package_body' =>$this->input->post('package_body'),
			);
		$this->person->package_purchase_email($data);
		redirect('email_setup');
	}
	public function account_opening_email()
	{
		$data = array(
			'acc_sub' =>$this->input->post('acc_sub'),
			'acc_body' =>$this->input->post('acc_body'),
			);
		$this->person->account_opening_email($data);
		redirect('email_setup');
	}
	public function account_opening_from_admin_email()
	{
		$data = array(
			'acc_byadmin_sub' =>$this->input->post('acc_byadmin_sub'),
			'acc_byadmin_body' =>$this->input->post('acc_byadmin_body'),
			);
		$this->person->account_opening_from_admin_email($data);
		redirect('email_setup');
	}
	public function member_registration_email_to_admin()
	{
		$data = array(
			'member_sub' =>$this->input->post('member_sub'),
			'member_body' =>$this->input->post('member_body'),
			);
		$this->person->member_registration_email_to_admin($data);
		redirect('email_setup');
	}
	public function staff_add_email()
	{
		$data = array(
			'staff_sub' =>$this->input->post('staff_sub'),
			'staff_body' =>$this->input->post('staff_body'),
			);
		$this->person->staff_add_email($data);
		redirect('email_setup');
	}
	public function member_approval_email()
	{
		$data = array(
			'member_approve_sub' =>$this->input->post('member_approve_sub'),
			'member_approve_body' =>$this->input->post('member_approve_body'),
			);
		$this->person->member_approval_email($data);
		redirect('email_setup');
	}
}