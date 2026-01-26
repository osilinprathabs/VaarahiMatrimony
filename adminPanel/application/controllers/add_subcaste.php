<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Add_subcaste extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}				
		$this->load->model('subcaste_model','person');
	}
	public function index()
	{
		$this->load->view('add_subcaste');
	}
	public function checksubcaste()
	{
		$subcaste=$this->input->post('subcaste');
		$data=$this->db->where('subcaste',$subcaste)->get('subcaste')->result_array();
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
		    $caste = $this->db->where('id',$person->caste)->get('caste')->row()->caste;
			$no++;
			$row = array();
			$row[] = $a++;
			$row[] = $person->religion;
			$row[] = $caste;
			$row[] = $person->subcaste;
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
		$this->_validate();
		$data = array(
			'religion' =>$this->input->post('religion'),
			'caste' =>$this->input->post('caste'),
			'subcaste' =>$this->input->post('subcaste'),
			'status' =>1,
			);
		$insert = $this->person->save($data);
		echo json_encode(array("status" => TRUE));
	}
	public function ajax_update()
	{
		$this->_validate();
		$data = array(
			'religion' =>$this->input->post('religion'),
			'caste' =>$this->input->post('caste'),
			'subcaste' =>$this->input->post('subcaste'),
			'status' =>1,
			);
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

		if($this->input->post('religion') == '')
		{
			$data['inputerror'][] = 'religion';
			$data['error_string'][] = 'religion is required';
			$data['status'] = FALSE;
		}

		if($this->input->post('caste') == '')
		{
			$data['inputerror'][] = 'caste';
			$data['error_string'][] = 'caste is required';
			$data['status'] = FALSE;
		}
		if($this->input->post('subcaste') == '')
		{
			$data['inputerror'][] = 'subcaste';
			$data['error_string'][] = 'subcaste is required';
			$data['status'] = FALSE;
		}

		if($data['status'] === FALSE)
		{
			echo json_encode($data);
			exit();
		}
	}
	public function selectcaste()
	{
		$religion=$this->input->post('religion');
		$caste=$this->db->where('religion',$religion)->get('caste')->result_array();
		if($caste)
		{
			$html='
			<div class="form-group">
			<label class="col-md-3 control-label">Caste <span class="required">*</span></label>
			<div class="col-md-9">
			<span class="help-block"></span>
			<select id="caste" name="caste" class="form-control" required="">
			<option value="">Select Caste</option>';
			foreach ($caste as $row2) 
			{
				$html.='<option value="'.$row2["id"].'">'.$row2["caste"].'</option>';
			}

			$html.='</select>
			<label class="error" for="company"></label>
											</div>
										</div>';																															
		}
		else
		{
			$html='
			<div class="form-group">
			<label class="col-md-3 control-label">Caste </label>
			<div class="col-md-9">
			<select id="caste" name="caste" class="form-control" required="">
			<option value="">Select Caste</option>
			</select>
			<label class="error" for="company"></label>
				</div>
			</div>';
		}
		echo $html;
	}
}	