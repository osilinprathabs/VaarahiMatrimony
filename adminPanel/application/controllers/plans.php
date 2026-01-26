<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Plans extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
		$this->load->model('plans_model','person');
	}
	public function index()
	{
		$this->load->view('plans');
	}
	public function checkname()
	{
		$name=$this->input->post('name');
		$data=$this->db->where('name',$name)->get('plans')->result_array();
		//echo $caste;
		if($data)
		{
			echo 'Yes';
		}
		else
		{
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
			$row[] = $person->amount;
			$row[] = $person->interest;
			$row[] = $person->messages;
			$row[] = $person->gallery;
			$row[] = $person->image;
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
		$data['r'] = $this->person->get_by_id($id);
		$data['id']=$id;
		// echo json_encode($data);
		$this->load->view('edit_package',$data);
	}
	public function ajax_add()
	{
// print_r($_FILES);exit;
		$this->_validate();
        $item=$_FILES['image'];            
        if(empty($item['name']))
        {
            $itemImage = '';
        }else{
            $time = date('d-m-Y',strtotime("now"));
            $config['file_name'] = $time.'_'.$_FILES['image']['name'];
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $this->load->library('upload', $config);
            $image1='image';
            $this->upload->do_upload($image1);           
            $upload_data = $this->upload->data(); 
            $itemImage = $upload_data['file_name'];            
        }
        
		$data = array(
			'name'              => $this->input->post('name'),
			'validity'          => $this->input->post('validity'),
			'amount'            => $this->input->post('amount'),
			'premium_list'      => $this->input->post('premium_list'),
			'mobileno'          => $this->input->post('mobileno'),
			'interest'          => $this->input->post('interest'),
			'star_matching'     => $this->input->post('star_matching'),
			'receive_interest'  => $this->input->post('receive_interest'),
			'shortlist_profile' => $this->input->post('shortlist_profile'),
			'unlimited_profile_access'  => $this->input->post('unlimited_profile_access'),
			'priority_search'   => $this->input->post('priority_search'),
			'image'             => $itemImage,
			'status'            => 1,
			);
		$insert = $this->person->save($data);
		// $this->load->view('admin/plans');
		// echo json_encode(array("status" => TRUE));
		redirect('plans');
	}
	public function ajax_update()
	{
		$this->_validate();
        @$item=$_FILES['image'];            
        if(empty($item['name']))
        {
            $itemImage = $this->input->post('image1');
        }else{
            $time = date('d-m-Y',strtotime("now"));
            $config['file_name'] = $time.'_'.$_FILES['image']['name'];
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $this->load->library('upload', $config);
            $image1='image';
            $this->upload->do_upload($image1);           
            $upload_data = $this->upload->data(); 
            $itemImage = $upload_data['file_name'];            
        }
		$data = array(
			'name'              => $this->input->post('name'),
			'validity'          => $this->input->post('validity'),
			'amount'            => $this->input->post('amount'),
			'premium_list'      => $this->input->post('premium_list'),
			'mobileno'          => $this->input->post('mobileno'),
			'interest'          => $this->input->post('interest'),
			'star_matching'     => $this->input->post('star_matching'),
			'receive_interest'  => $this->input->post('receive_interest'),
			'shortlist_profile' => $this->input->post('shortlist_profile'),
			'unlimited_profile_access'  => $this->input->post('unlimited_profile_access'),
			'priority_search'   => $this->input->post('priority_search'),
			'image'             => $itemImage,
			'status'            => 1,
			);
		$this->person->update(array('id' => $this->input->post('id')), $data);
		// $this->load->view('admin/plans');
		// echo json_encode(array("status" => TRUE));
		redirect('plans');
	}
	public function ajax_delete($id)
	{
		$this->person->delete_by_id($id);
		redirect('plans');
		// echo json_encode(array("status" => TRUE));
		// $this->load->view('admin/plans');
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
			$data['error_string'][] = ' Package Name is required';
			$data['status'] = FALSE;
		}

		if($this->input->post('validity') == '')
		{
			$data['inputerror'][] = 'validity';
			$data['error_string'][] = 'Validity is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('amount') == '')
		{
			$data['inputerror'][] = 'amount';
			$data['error_string'][] = 'Amount is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('premium_list') == '')
		{
			$data['inputerror'][] = 'premium_list';
			$data['error_string'][] = 'Premium List is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('mobileno') == '')
		{
			$data['inputerror'][] = 'mobileno';
			$data['error_string'][] = 'Mobileno is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('interest') == '')
		{
			$data['inputerror'][] = 'interest';
			$data['error_string'][] = 'Interest is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('star_matching') == '')
		{
			$data['inputerror'][] = 'star_matching';
			$data['error_string'][] = 'Star Matching is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('receive_interest') == '')
		{
			$data['inputerror'][] = 'receive_interest';
			$data['error_string'][] = 'Receive Interest is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('interest') == '')
		{
			$data['inputerror'][] = 'interest';
			$data['error_string'][] = 'Express Interest is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('shortlist_profile') == '')
		{
			$data['inputerror'][] = 'shortlist_profile';
			$data['error_string'][] = 'shortlist_profile is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('unlimited_profile_access') == '')
		{
			$data['inputerror'][] = 'unlimited_profile_access';
			$data['error_string'][] = 'unlimited profile_access is required';
			$data['status'] = FALSE;
		}
		
		if($this->input->post('priority_search') == '')
		{
			$data['inputerror'][] = 'priority_search';
			$data['error_string'][] = 'priority_search is required';
			$data['status'] = FALSE;
		}
		

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}
	public function package(){
		$this->load->view('add_package');
	}
}	