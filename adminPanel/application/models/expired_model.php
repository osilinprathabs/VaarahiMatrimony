<?php if( ! defined('BASEPATH')) exit('No direct script access allowed');
class Expired_model extends CI_Model 
{
      var $table = 'free_user';
var $column = array('date','userid','name','plan'); //set column field database for order and search
var $column_search = array('date','userid','name','plan'); //set column field database for datatable searchable 
var $order = array('id' => 'desc'); // default order 

public function __construct()
{
    parent::__construct();
    $this->load->database();
}

    private function _get_datatables_query()
    {
        
        $this->db->from($this->table);
        $i = 0;
        foreach ($this->column_search as $item) // loop column 
        {
        if(@$_POST['search']['value']) // if datatable send POST for search
        {

        if($i===0) // first loop
        {
        //$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
        $this->db->like($item, $_POST['search']['value']);
        }
        else
        {
        $this->db->or_like($item, $_POST['search']['value']);
        }

        // if(count($this->column_search) - 1 == $i) //last loop
        //  $this->db->group_end(); //close bracket
        }
        $i++;
        }
        
        //$this->db->or_like('quotationno',$_POST['search']['value']);
        //$this->db->or_like('customername',$_POST['search']['value']);     
        //$this->db->or_like('grandtotal',$_POST['search']['value']);
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by('id', $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
function get_datatables()
{
    $this->_get_datatables_query();
    //echo $this->_get_datatables_query();
    //exit;
    if(@$_POST['length'] != -1)
        @$this->db->limit($_POST['length'], $_POST['start']);
    $query = $this->db->get();
    return $query->result();
}

function count_filtered()
{
    if($this->input->post('fromdate'))
    {
        //echo "inside";
        $this->db->where('date >=',date('Y-m-d',strtotime($this->input->post('fromdate'))));
    }
    if($this->input->post('todate'))
    {
        //echo "inside todate";
        $this->db->where('date <=',date('Y-m-d',strtotime($this->input->post('todate'))));
    }
    $this->_get_datatables_query();
    $query = $this->db->get();
    $this->db->order_by('id','desc');
    return $query->num_rows();
}
public function count_all()
{
    if($this->input->post('fromdate'))
    {
        //echo "inside";
        $this->db->where('date >=',date('Y-m-d',strtotime($this->input->post('fromdate'))));
    }
    if($this->input->post('todate'))
    {
        //echo "inside todate";
        $this->db->where('date <=',date('Y-m-d',strtotime($this->input->post('todate'))));
    }
    $this->db->from($this->table);
    return $this->db->count_all_results();
}

     public function search_reports()
    {
        if($this->input->post('fromdate')==''){ $fromdate=''; } else { $fromdate=date('Y-m-d',strtotime($this->input->post('fromdate')));   }
        if($this->input->post('todate')=='') { $todate=''; } else { $todate=date('Y-m-d',strtotime($this->input->post('todate')));  }
        if($fromdate!='' && $todate!='')
        {
            $this->db->where('company_id',$_SESSION['rcbio_company_id']);
            // $this->db->where('balance >',0);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $query=$this->db->order_by('date','desc')->get('order_report');    
        }
        else if($fromdate!='' && $todate=='')
        {
            $this->db->where('company_id',$_SESSION['rcbio_company_id']);
            $this->db->where('date >=',$fromdate);   
            $query=$this->db->order_by('date','desc')->get('order_report');
        }
        else if($fromdate=='' && $todate!='')
        {
            $this->db->where('company_id',$_SESSION['rcbio_company_id']);
            $this->db->where('date <=',$todate);
            $query=$this->db->order_by('date','desc')->get('order_report');
        }
        else
        {
            $this->db->where('company_id',$_SESSION['rcbio_company_id']);
            $query=$this->db->order_by('date','desc')->get('order_report');
        }
        return $query->result_array();

    }
    public function add($data)
    {
        $this->db->insert(profile_ex_status, $data);
		return $this->db->insert_id();
//print_r($data);exit;
    }

}