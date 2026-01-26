<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Create_user extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}		
		$this->load->model('user_model','person');
	}	
	public function index()
	{
		$data['action'] = site_url('create_user/addMenu');
		$this->load->view('user',$data);
	}
	public function checkuser()
	{
		$name=$this->input->post('name');
		$id=$this->input->post('id');
		$data=$this->db->where('name',$name)->get('user')->result_array();
		foreach($data as $row)
			if($data){
				if($row['id']!=$id){
					echo 'Yes';
				}
				else
				{
				}
			}
		}
	public function ajax_list()
	{
		$list = $this->person->get_datatables();
		$data = array();
		$no = $_POST['start'];
		$a=1;
		foreach ($list as $person) {
			$no++;
			$row = array();
			$row[] = $a++;
			$row[] = $person->name;
			$row[] = $person->designation;
			$row[] = $person->mobileno;
			$row[] = $person->email;
			$row[] = $person->doj;
			$row[] = $person->username;
			$row[] = $person->password;
			$row[] = '<a  class="mb-xs mt-xs mr-xs btn btn-success" href="javascript:void()" title="Edit" onclick="edit_person('."'".$person->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
			$row[] = '<a class="mb-xs mt-xs mr-xs btn btn-danger" href="javascript:void()" title="Delete" onclick="delete_person('."'".$person->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->person->count_all(),
			"recordsFiltered" => $this->person->count_filtered(),
			"data" => $data,
			);
		//output to json format
		echo json_encode($output);
	}
	public function ajax_edit($id)
	{
		$data = $this->person->get_by_id($id);
		echo json_encode($data);
	}
	public function ajax_add()
	{
		// print_r($_POST);exit;
		$this->_validate();

// $date=str_replace('/', '-', $this->input->post('doj'));
		$data = array(
			'name' =>$this->input->post('name'),
			'designation' =>$this->input->post('designation'),
			'mobileno' =>$this->input->post('mobileno'),
			'email' =>$this->input->post('email'),
			'doj' =>date('Y-m-d',strtotime($this->input->post('doj'))),
			'username' =>$this->input->post('username'),
			'password' =>$this->input->post('password'),
			'status' =>1,
			'sub_menu_link' =>$this->input->post('sub_menu_link'),
			'selectedMainMenu'=>$this->input->post('selectedMainMenu'),
			'selectedSubMenu'=>$this->input->post('selectedSubMenu')
			);
		// print_r($data);exit;
		$insert = $this->person->save($data);

		echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
		$this->_validate();		
		$data = array(
			'name' =>$this->input->post('name'),
			'designation' =>$this->input->post('designation'),
			'mobileno' =>$this->input->post('mobileno'),
			'email' =>$this->input->post('email'),
			'doj' =>date('Y-m-d',strtotime($this->input->post('doj'))),
			'username' =>$this->input->post('username'),
			'password' =>$this->input->post('password'),
			'status' =>1,
			);
		
		// print_r($data);exit;
		$this->person->update(array('id' => $this->input->post('id')), $data);
		echo json_encode(array("status" => TRUE));
	}
	public function ajax_delete($id)
	{
		$this->person->delete_by_id($id);
		echo json_encode(array("status" => TRUE));
	}
	private function _validate()
	{
		$data = array();
		$data['error_string'] = array();
		$data['inputerror'] = array();
		$data['status'] = TRUE;

		if($this->input->post('name') == '')
		{
			$data['inputerror'][] = 'name';
			$data['error_string'][] = 'name is required';
			$data['status'] = FALSE;
		}		
		if($this->input->post('designation') == '')
		{
			$data['inputerror'][] = 'designation';
			$data['error_string'][] = 'designation is required';
			$data['status'] = FALSE;
		}		
		if($this->input->post('mobileno') == '')
		{
			$data['inputerror'][] = 'mobileno';
			$data['error_string'][] = 'mobileno is required';
			$data['status'] = FALSE;
		}		
		if($this->input->post('email') == '')
		{
			$data['inputerror'][] = 'email';
			$data['error_string'][] = 'email is required';
			$data['status'] = FALSE;
		}		
		if($this->input->post('doj') == '')
		{
			$data['inputerror'][] = 'doj';
			$data['error_string'][] = 'doj is required';
			$data['status'] = FALSE;
		}		
		if($this->input->post('username') == '')
		{
			$data['inputerror'][] = 'username';
			$data['error_string'][] = 'username is required';
			$data['status'] = FALSE;
		}		
		if($this->input->post('password') == '')
		{
			$data['inputerror'][] = 'password';
			$data['error_string'][] = 'password is required';
			$data['status'] = FALSE;
		}		
		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}
	public function add_logindetails()
	{
	  /*echo "<pre>";
	  print_r($_POST);
	  exit;*/
	  $id = $_POST['staffid'];
	  $sub_menu_link = $_POST['sub_menu_link'];
	  $selectedMainMenu=$_POST['selectedMainMenu'];
	  $selectedSubMenu=$_POST['selectedSubMenu'];
	  $datas=array('username'=>$_POST['username'],
	  	'password'=>$_POST['password'],
	  	'sub_menu_link'=>$_POST['sub_menu_link'],
	  	'selectedMainMenu'=>$_POST['selectedMainMenu'],
	  	'selectedSubMenu'=>$_POST['selectedSubMenu']
	  	);
	  $result=$this->person->update($datas,$id);
	  if($result)
	  {
	  	$main_menu = explode(",",$_POST['selectedMainMenu']);
	  	$sub_menu = explode(",",$_POST['selectedSubMenu']);
	  	$sub_menu_link = explode(",",$_POST['sub_menu_link']);
	  	$id = $_POST['staffid'];
	  	$mainmenuCount = count($main_menu);
	  	for($i=0;$i<$mainmenuCount;$i++)
	  	{
	  		$data=array('date'=>date('Y-m-d'),
	  			'login_id' => $id,
	  			'main_menu'=>$main_menu[$i],			
	  			'sub_menu'=>$sub_menu[$i],			
	  			'sub_menu_link'=>$sub_menu_link[$i]
	  			);
	  		$result=$this->db->insert('user_menu',$data);
	  	}
	  	$this->session->set_flashdata('msg','Staff Details added Successfully');
	  	redirect('staff');
	  }
	  else
	  {
	  	$this->session->set_flashdata('msg1','Staff Details added Successfully');
	  	redirect('staff');
	  }				  	  
	}
		// validation fields
    function _set_fields(){
        $fields['id'] = '';
        $fields['name'] = '';
        $fields['username'] = '';
        $fields['designation'] = '';
        $fields['password'] = '';
        $fields['mobileno'] = '';
        $fields['email'] = '';
        $fields['doj'] = '';
        $fields['sub_menu_link'] = '';
        $fields['selectedMainMenu'] = '';
        $fields['selectedSubMenu'] = '';
        
      
        $this->validation->set_fields($fields);
    }
}	