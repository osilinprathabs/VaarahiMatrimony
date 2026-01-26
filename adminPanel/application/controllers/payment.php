<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Payment extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
		$this->load->model('payment_model','person');
	}
	public function index()
	{
		$data['payment']=$this->person->index();
		// print_r($data);exit;
		$this->load->view('payments',$data);
	}
	public function update_paypal()
	{
		$data = array(
			'paypal_activation' =>$this->input->post('paypal_activation'),
			'paypal_email' =>$this->input->post('paypal_email'),
			'paypal_account_type' =>$this->input->post('paypal_account_type'),
			);
		$this->person->paypal($data);
		redirect('payment');
	}
	public function update_stripe()
	{
		$data = array(
			'stripe_activation' =>$this->input->post('stripe_activation'),
			'stripe_secret_key' =>$this->input->post('stripe_secret_key'),
			'stripe_publishable_key' =>$this->input->post('stripe_publishable_key'),
			);
		$this->person->stripe($data);
		redirect('payment');
	}
	public function update_payumoney()
	{
		$data = array(
			'payumoney_activation' =>$this->input->post('payumoney_activation'),
			'payumoney_merchant_key' =>$this->input->post('payumoney_merchant_key'),
			'payumoney_merchant_salt' =>$this->input->post('payumoney_merchant_salt'),
			'payumoney_account_type' =>$this->input->post('payumoney_account_type'),
			);
		$this->person->payumoney($data);
		redirect('payment');
	}
}