<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Expired_list extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('is_logged_in')=='')
		{
			$this->session->set_flashdata('msg','Login To Continue');
			redirect('login');
		}		
		$this->load->model('expired_model','person');
	}	
	public function index()
	{
		$this->load->view('expired');
	}
	public function ajax_list()
    {
        $list = $this->person->get_datatables();
        $data = array();
        $total = array();
        $j=1;
        foreach ($list as $person) {
            if($person->plan_validity == "") {
                $date = "";
            } else {
                $date = date('d-m-Y',strtotime($person->plan_validity));
            }

        $code=$person->id;
        // $no++;
        $row = array();
        $row[]=$j++;
        $row[]=$person->userid;
        $row[]=date('d-m-Y',strtotime($person->date));
        $row[]=$person->name;
        $row[]=$person->plan;
        $row[]=$date;
       // $row[]=$person->package;
        

      
        $row[] = '<button class="btn btn-info" onclick="upgrade('."'".$code."'".')" >Upgrade</button>';

        // <div class="btn-group">
        // <button type="button" class="btn
        // btn-info dropdown-toggle waves-effect waves-light"
        // data-toggle="dropdown" aria-expanded="false">Manage <span
        // class="caret"></span></button>
        // <ul class="dropdown-menu"
        // role="menu" style="background: #23BDCF none repeat scroll
        // 0% 0%;width:14px;min-width: 100%;">


        // <li><a class="" style="color:white; font-weight: bold;background-color: #23BDCF;" href="'.base_url('quotation/views/'.$code).'" title="View" >View</a></li>



        // <li><a class="" style="color:white; font-weight: bold;background-color: #23BDCF;" href="'.base_url('quotation/edit/'.$code).'" title="Edit" >Edit</a></li>

        // <li><a class="" target="_blank" style="color:white; font-weight: bold;background-color: #23BDCF;" href="'.base_url('quotation/rebill/'.$code).'" title="Edit" >Print</a></li>

        // <li><a class="" style="color:white; font-weight: bold;background-color: #23BDCF;" href="javascript:void()" title="Hapus" onclick="delete_person('."'".$code."'".')">Delete</a></li>
        // </ul>
        // </div>

        // ';


        $data[] = $row;
             }

    

$output = array(
  "draw" => @$_POST['draw'],
  "recordsTotal" => $this->person->count_all(),
  "recordsFiltered" => $this->person->count_filtered(),
  "data" => $data
  );
$json=$output;
    //output to json format
echo json_encode($json);
}


public function upgrade_plan()
	{
	   // echo "<pre>"; print_r($_POST); exit;
	    $mem_id  = $this->input->post('mem_id');
	    $plan = $this->input->post('plan');
	    $date    = date('Y-m-d',strtotime($this->input->post('start_date'))); 
	    $payment_type = $_POST['payment_type'];
	    
	    $plan_id = $this->db->where('name',$plan)->get('plans')->row()->id;
	 //   echo $this->db->last_query(); exit;
	    $amount = $this->db->where('name',$plan)->get('plans')->row()->amount;
        $validity = $this->db->where('name',$plan)->get('plans')->row()->validity;
        $newDate = date('Y-m-d', strtotime($date . ''.$validity.' days')); 
       
	    
	   $res = $this->db->where('id',$mem_id)->update('free_user',array('plan'=>$plan,'plan_validity'=>$newDate));
	    if($res) {
	        $plan_data = array('date'=>date('Y-m-d'),'member_id'=>$mem_id,'plan_id'=>$plan_id,'amount'=>$amount,'payment_id'=>$payment_type,'plan_validity'=>$newDate,'created_at'=>date('Y-m-d H:i:s'));
	        $this->db->insert('payment_details',$plan_data);
	        redirect('expired_list');
	    } else {
	        redirect('expired_list');
	    }
	}

public function upgrade_plan_old()
{
   // echo '<pre>'; print_r($_POST); exit;
     $amount = $this->db->where('name',$_POST['package'])->get('plans')->row()->amount;
     $dates = date('Y-m-d',strtotime($_POST['start_date']));
     
     $data['package'] = $_POST['package'];
     $data['plan_month'] = $_POST['plan_month'];
     $data['payment_type'] = $_POST['payment_type'];
     $data['start_date'] = $_POST['start_date'];
     $data['amount'] = $amount;
     $data['expire_date'] = date('Y-m-d', strtotime($dates. ' + '.$pack_date.' days'));
     echo "<pre>"; print_r($data);

}

}