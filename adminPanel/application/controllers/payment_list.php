<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Payment_list extends CI_Controller {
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
		$this->load->view('payment_list');
	}
	public function ajax_list()
    {
        $list = $this->order_model->get_datatables();
        $data = array();
        $total = array();
        $j=1;
        foreach ($list as $person) {
$where=array('staff_id'=>$person->staff_id);
 $t=$this->db->get_where('addstaff',$where)->result();  
 foreach ($t as $p)                                                       
       { 

        if($person->company_id==$_SESSION['rcbio_company_id']){
            $item_id = explode(",",$person->item_id);
            $item_name = explode(",",$person->item_name);
            $mrp = explode(",",$person->mrp);
            $rate = explode(",",$person->rate);
            $no = explode(",",$person->no);
            $amount = explode(",",$person->amount);
                for($i=0;$i<count($item_id);$i++){


        $code=$person->id;
        // $no++;
        $row = array();
        $row[]=$j++;
        $row[]=date('d-m-Y',strtotime($person->date));
        $row[]=$person->shiftname;
        $row[]=$person->offer_no;
        $row[]=$p->staff_name;
        $row[]=$person->leger_id;
        $row[]=$person->ledger_name;
        $row[]=$person->rate_type;
        $row[]=$item_id[$i];
        $row[]=$item_name[$i];
        $row[]=$mrp[$i];
        $row[]=$rate[$i];
        $row[]=$no[$i];
        $row[]=$amount[$i];

      
        // $row[] = '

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


        $total[] = $amount[$i];
        $data[] = $row;
             } /* for */


            } /* if */
        } /* foreach */
    } /* foreach */


    $over_all_total = array_sum($total);
    $over_all_total = number_format($over_all_total,2);

$output = array(
  "draw" => @$_POST['draw'],
  "recordsTotal" => $this->order_model->count_all(),
  "recordsFiltered" => $this->order_model->count_filtered(),
  // "totalamount" => $this->order_model->amount(),
  "data" => $data,
  "over_all_total" => $over_all_total
  );
$json=$output;
    //output to json format
echo json_encode($json);
}

}