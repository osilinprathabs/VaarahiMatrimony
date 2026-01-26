<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Loginmodel extends CI_Model 
{
	public function checksales($emailid,$password)
	{
		
		$this->db->where('password',$password);
		$this->db->where('emailid',$emailid);
		$this->db->where('status',1);
		return $this->db->get('free_user')->result_array(); 
	}
	public function checkmobile($emailid,$password)
	{
		
		$this->db->where('password',$password);
		$this->db->where('mobileno',$emailid);
		$this->db->where('status',1);
		return $this->db->get('free_user')->result_array(); 
	}
    public function addfreeuser($data)
	{
		$this->db->insert('free_user',$data);
		return $this->db->affected_rows() !=1 ? false:true;
	}
    public function ForgotPassword($email)
    {
        $this->db->select('email');
        $this->db->from('salesperson'); 
        $this->db->where('email', $email); 
        $query=$this->db->get();
        return $query->row_array();
    }
    public function sendpassword($data)
    {
        $email = $data['email'];
        $query1=$this->db->query("SELECT *  from salesperson where email = '".$email."' ");
        $row=$query1->result_array();
        if ($query1->num_rows()>0)      
        {			
			$passwordplain  = random_string('alnum',20);
			$data=array(							
            'password'=>$passwordplain,			            			
			'last_update'=>date('Y-m-d H:i:s'),
			'status'=>1);
			$this->db->where('email', $email);
			$this->db->update('salesperson', $data);
			$config['protocol'] = 'sendmail';
            $config['mailpath'] = '/usr/sbin/sendmail';
            $config['charset'] = 'iso-8859-1';
            $config['wordwrap'] = TRUE;
			$this->email->initialize($config);
            $this->load->library('email'); 			
			$this->email->from('admin@mysite.com', 'My Site'); 
			$address = $email;
			$subject="CRM Forgot Password";			
			$message='Dear '.$row[0]['name'].','. "\r\n";
			$message.='Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
			$message.='<br>Please Update your password.';
            $this->email->from('testidreams007@gmail.com');			
            $this->email->to($address);
			$this->email->subject($subject);
			$this->email->message($message);
			$this->email->send();						
			if (!$mail->send()) {
				 $this->session->set_flashdata('msg','Failed to send password, please try again!');
			} 
			else {
			   $this->session->set_flashdata('msg','Password sent to your email!');
			}
			redirect('login');        
		}
        else
        {  
          $this->session->set_flashdata('msg','Email not found try again!');
          redirect('login'); 
	    }
	}
	public function multiple_images($image = array()){
     return $this->db->insert_batch('profile_images',$image);
    }
}

	