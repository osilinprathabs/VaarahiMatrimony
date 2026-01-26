<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Add_message extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
	}
	
	public function add_msg()
	{
	     $id = base64_decode($this->uri->segment(3));
	     $data['partnerid'] = $this->db->where('id',$id)->get('free_user')->row()->userid;
	 
		$this->load->view('message',$data);
	}
	
	public function insert()
	{
	    $partnerid = $this->input->post('partnerid');
		$partnername = $this->db->select('name')->where('userid',$partnerid)->get('free_user')->row()->name;
		$web_id = $this->db->select('web_id')->where('userid',$partnerid)->get('free_user')->row()->web_id;
		
		$data = array('date'=>date('Y-m-d'),
		              'userid' => 'Admin',
		              'partnerid' => $partnerid,
		              'partnername' => $partnername,
		              'message' =>$this->input->post('message'),
		              'type'=>'Message',
		              'date_time' => date('Y-m-d H:i:s'),
		              'status' => 1,
		              'view_status' => 1,
		              'nofification_status' => 1
		             );
		             
		  $result = $this->db->insert('message',$data);
		  
		  if($result) {
		      $this->send_push($web_id,$partnername);
		      $this->session->set_flashdata('msg','Message Sent Successfully');
		      redirect('members_list');
		  } else {
		      $this->session->set_flashdata('msg','Message Send Failed');
		      redirect('members_list');
		  }
	}
	
	public function send_push($web_id,$partnername){

		$content = array(
			"en" => ucfirst($partnername).' has a new Message'
		);

		$fields = array(
		'app_id' => "38519c0d-d9a4-4099-a877-b4a732b57e83",
		'include_player_ids' =>array($web_id),
		'url' => "http://indianmatriminy.co/dashboard/message_inbox",
		'contents' => $content
		);

		$fields = json_encode($fields);
		  // 	print("\nJSON sent:\n");
		  // 	print($fields);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
		  'Authorization: Basic ZmQ1ZThmYjQtMTFiYi00NDc1LTk1NWUtMjEwM2FmZDkxNGRk'));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

		$response = curl_exec($ch);
		curl_close($ch);

// 		 print_r($response);
// 		 exit;
		 return true;
	}
	
}