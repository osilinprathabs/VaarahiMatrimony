<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    
    
    public function __construct()
	{
		parent::__construct();

		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('loginmodel', 'model');
		//$this->load->library('email'); 
			
	}

	public function index()
	{
	    if($this->session->userdata('is_logged_in')=="")
		{
		  $this->session->set_flashdata('msg','Login To Continue');
		  	$this->load->view('includes/header');
        	$this->load->view('login');
        	$this->load->view('includes/footer');
        //	$this->load->view('includes/login_footer');
		}
	
	}
	
	function validate()
    { 	 
   // echo "<pre>"; print_r($_POST); exit;
 	 $emailid=$this->input->post('username');	 
 	 $password=$this->input->post('password');
 	// $web_id=$this->input->post('web_id');
 	 
	 $sales  = $this->model->checksales($emailid,$password);
	 $sales1 = $this->model->checkmobile($emailid,$password);
	 
	 if($sales  || $sales1 )
	 {
	     if($sales)
	     {
	         $usersales = $sales;
	     }
	     else
	     {
	         $usersales = $sales1;
	     }
		 foreach ($usersales as $row)
		 {
		   $email=$row['emailid'];
		   $userid=$row['userid'];
		   $password=$row['password'];
		   $mobileno=$row['mobileno'];		   
		   $id=$row['id'];
		   $name=$row['name'];
		   $gender=$row['gender'];
         }
		 $data=array(
		            'emailid' => $email,
		            'userid' => $userid,
		            'id' => $id,
		            'password' => $password,
		            'mobileno' => $mobileno,
					'name'=>$name,
					'gender'=>$gender,
			 		'is_logged_in'=>true);
		 			$this->session->set_userdata($data);
		 			$this->db->where('id',$id);
		 			$this->db->update('free_user',array('lastlogin'=>date('Y-m-d H:i:s')
				  ));
				  //$this->db->where('emailid',$email)->where('password',$password)->update('free_user',array('web_id'=>$web_id));
				  
			 	redirect('mydashboard');
	 }
	 else
	 {
	     $this->session->set_flashdata('msg1','Username and Password Incorrect! ');
		redirect('login');
	 }
    }
    
    function logout()
    {
      	$this->session->sess_destroy();
      	// session_unset();
		redirect('home','refresh');
    }

	

}
