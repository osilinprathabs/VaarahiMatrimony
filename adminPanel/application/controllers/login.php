<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class login extends CI_Controller 
{
	public $loginmodel;
	public $email;	
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('loginmodel');
		$this->load->library('email'); 
	}

	public function index()
	{
		if($this->session->userdata('is_logged_in')=="")
		{
		  $this->session->set_flashdata('msg','Login To Continue');
		  $data['base_url'] = base_url(); // Pass base_url to the view
		  $this->load->view('login', $data);
		}
		else
		{
		  redirect('dashboard');							
		}		
	}

	function validate()
	{ 	 
    	$username=$this->input->post('username');
		$password=$this->input->post('password');
		$admin=$this->loginmodel->checkadmin($username,$password);	 
		if($admin)
		{
		 foreach ($admin as $row)
		 {
			$username=$row['user_id'];
			$password=$row['password'];
			$id=$row['admin_id'];
			$lastlogin=$row['last_activity'];
		 }
		 $data=array(
				'user_id' => $username,
				'password' => $password,
                'lastlogin'=>$lastlogin, 				
				'is_logged_in'=>true);
				$this->session->set_userdata($data);
				$this->db->where('admin_id',$id);
				$this->db->update('admin',array('last_activity'=>date('Y-m-d H:i:s')));
				redirect('dashboard');
		}
		else
		{
			$this->session->set_flashdata('msg1','Username or Password Incorrect!');
			redirect('login');			  
		} 	 		
	}
    function logout()
    {
      	$this->session->sess_destroy();      	
		redirect('login','refresh');
    }
    
    public function passwordUpdate(){
        
        $this->load->view('change_password');
    }
     public function updatepass(){
        
        $id=$this->input->post('id');
       	$username=$this->input->post('username');
		$password=$this->input->post('password');
		$datas=$this->db->where('admin_id',$id)->update('admin',array('user_id'=>$username,'password'=>$password));
		if($datas){
		    $this->session->set_flashdata('alert','Password update successfully');
               redirect('login/passwordUpdate');
		}
		else{
		    $this->session->set_flashdata('alert1','Password update failed');
               redirect('login/passwordUpdate');
		}
    }
    

    /*public function ForgotPassword()
    {
         $email = $this->input->post('forgotemail');      
         $findemail = $this->loginmodel->ForgotPassword($email);  
         if($findemail){
           $this->loginmodel->sendpassword($findemail);        
         }else{
           $this->session->set_flashdata('msg1',' Email not found!');
           redirect('login');
         }
    }*/
}

